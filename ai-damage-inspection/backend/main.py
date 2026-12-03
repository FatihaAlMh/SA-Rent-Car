import io
from typing import Literal, Optional
from fastapi import BackgroundTasks, FastAPI, File, Form, HTTPException, Query, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from PIL import Image
from pydantic import BaseModel, Field

from comparator import compare_inspections
from config import get_settings
from database import get_store
from detector import get_detector
from storage import get_storage

settings = get_settings()

app = FastAPI(
    title="Vehicle Damage Inspection AI API",
    version="1.0.0",
    docs_url="/docs" if settings.app_env != "production" else None,
    redoc_url=None,
)

# Strict CORS whitelist (only deployed tenant frontend domains)
app.add_middleware(
    CORSMiddleware,
    allow_origins=settings.cors_origins_list,
    allow_credentials=True,
    allow_methods=["GET", "POST", "OPTIONS"],
    allow_headers=["Authorization", "Content-Type", "X-Tenant-ID"],
)

ALLOWED_CONTENT_TYPES = {"image/jpeg": "jpg", "image/png": "png", "image/webp": "webp"}


class CompareRequest(BaseModel):
    tenant_id: str = Field(..., min_length=1)
    before_inspection_id: str = Field(..., min_length=1)
    after_inspection_id: str = Field(..., min_length=1)
    confidence_threshold: Optional[float] = Field(default=None, ge=0.05, le=0.99)


def _require_active_tenant(tenant_id: str) -> str:
    tid = tenant_id.strip()
    if not get_store().is_tenant_active(tid):
        raise HTTPException(status_code=403, detail="Invalid or inactive tenant_id")
    return tid


def _run_inference_job(
    inspection_id: str,
    image_bytes: bytes,
    tenant_id: str,
    rental_order_id: str,
    phase: str,
    confidence_threshold: Optional[float],
) -> None:
    store = get_store()
    try:
        detections = get_detector().predict(
            image_bytes=image_bytes,
            tenant_id=tenant_id,
            rental_order_id=rental_order_id,
            phase=phase,
            confidence_threshold=confidence_threshold,
        )
        store.complete_inspection(inspection_id, detections)
    except Exception as exc:
        store.fail_inspection(inspection_id, f"Inference error: {type(exc).__name__}")


@app.get("/health")
def health() -> dict:
    return {"status": "ok", "model_backend": settings.model_backend}


@app.post("/api/inspect/upload")
async def upload_inspection_image(
    background_tasks: BackgroundTasks,
    tenant_id: str = Form(...),
    rental_order_id: str = Form(...),
    vehicle_model: str = Form(...),
    phase: Literal["before", "after"] = Form(...),
    area: str = Form("front_bumper"),
    confidence_threshold: Optional[float] = Form(default=None),
    image: UploadFile = File(...),
) -> dict:
    tid = _require_active_tenant(tenant_id)

    if image.content_type not in ALLOWED_CONTENT_TYPES:
        raise HTTPException(status_code=400, detail="Unsupported image format. Use JPEG, PNG, or WEBP.")

    image_bytes = await image.read()
    max_bytes = settings.max_image_size_mb * 1024 * 1024
    if not image_bytes or len(image_bytes) > max_bytes:
        raise HTTPException(status_code=400, detail=f"Image size must be between 1 byte and {settings.max_image_size_mb}MB.")

    try:
        with Image.open(io.BytesIO(image_bytes)) as im:
            im.verify()
        with Image.open(io.BytesIO(image_bytes)) as im:
            width, height = im.size
    except Exception:
        raise HTTPException(status_code=400, detail="Corrupted or unreadable image file.")

    ext = ALLOWED_CONTENT_TYPES[image.content_type]
    image_url = get_storage().upload_bytes(
        data=image_bytes,
        tenant_id=tid,
        rental_order_id=rental_order_id.strip(),
        phase=phase,
        ext=ext,
        content_type=image.content_type,
    )

    inspection_id = get_store().create_inspection(
        tenant_id=tid,
        rental_order_id=rental_order_id.strip(),
        vehicle_model=vehicle_model.strip(),
        area=area.strip().lower(),
        phase=phase,
        image_url=image_url,
        image_width=width,
        image_height=height,
    )

    background_tasks.add_task(
        _run_inference_job,
        inspection_id,
        image_bytes,
        tid,
        rental_order_id.strip(),
        phase,
        confidence_threshold,
    )

    return {
        "inspection_id": inspection_id,
        "status": "processing",
        "image_url": image_url,
        "detections": [],
    }


@app.get("/api/inspect/{inspection_id}")
def get_inspection_status(
    inspection_id: str,
    tenant_id: str = Query(..., min_length=1),
) -> dict:
    tid = _require_active_tenant(tenant_id)
    doc = get_store().get_inspection(inspection_id, tid)
    if not doc:
        raise HTTPException(status_code=404, detail="Inspection not found")
    return {
        "inspection_id": doc["inspection_id"],
        "tenant_id": doc["tenant_id"],
        "rental_order_id": doc["rental_order_id"],
        "vehicle_model": doc["vehicle_model"],
        "area": doc["area"],
        "phase": doc["phase"],
        "status": doc["status"],
        "image_url": doc["image_url"],
        "image_width": doc.get("image_width"),
        "image_height": doc.get("image_height"),
        "detections": doc.get("detections", []),
        "error": doc.get("error"),
        "created_at": doc["created_at"],
    }


@app.post("/api/inspect/compare")
def compare_before_after(req: CompareRequest) -> dict:
    tid = _require_active_tenant(req.tenant_id)
    store = get_store()

    before_doc = store.get_inspection(req.before_inspection_id, tid)
    after_doc = store.get_inspection(req.after_inspection_id, tid)
    if not before_doc or not after_doc:
        raise HTTPException(status_code=404, detail="Before or after inspection not found for this tenant")

    if before_doc["status"] != "completed" or after_doc["status"] != "completed":
        raise HTTPException(
            status_code=409,
            detail=f"Inspections must be completed before comparison (before={before_doc['status']}, after={after_doc['status']})",
        )

    if before_doc["vehicle_model"].strip().lower() != after_doc["vehicle_model"].strip().lower():
        raise HTTPException(status_code=400, detail="vehicle_model mismatch between before and after inspections")

    if before_doc.get("area") != after_doc.get("area"):
        raise HTTPException(status_code=400, detail="Vehicle area mismatch; capture the same area before and after rental")

    result = compare_inspections(before_doc, after_doc, confidence_threshold=req.confidence_threshold)

    comparison_id = store.save_comparison(
        {
            "tenant_id": tid,
            "rental_order_id": after_doc["rental_order_id"],
            "vehicle_model": after_doc["vehicle_model"],
            "area": after_doc.get("area"),
            "before_inspection_id": req.before_inspection_id,
            "after_inspection_id": req.after_inspection_id,
            "result": result,
        }
    )

    return {
        "comparison_id": comparison_id,
        "before_image_url": before_doc["image_url"],
        "after_image_url": after_doc["image_url"],
        "before_detections": before_doc.get("detections", []),
        **result,
    }
