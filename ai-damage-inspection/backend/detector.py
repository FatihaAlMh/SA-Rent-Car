import io
from typing import Any, Dict, List, Optional
import cv2
import numpy as np
from PIL import Image

from config import get_settings
from storage import get_storage

# 7 canonical categories for Mask R-CNN R-101-DC5 (Option B)
DEFAULT_DAMAGE_LABELS = {
    0: "dent",
    1: "scratch",
    2: "crack",
    3: "glass_shatter",
    4: "lamp_broken",
    5: "tire_flat",
    6: "bumper_damage",
}


class VehicleDamageDetector:
    """
    Model Selection Rationale:
    - Option B (`cardamage` / Naiscorp/car-damage-maskrcnn-r101-dc5) is selected as primary default
      because rental damage comparison requires specific damage categories (scratch, dent, crack, etc.)
      and tight instance bounding boxes/masks so IoU matching between before/after photos is reliable.
    - Option A (`ultralytics` YOLOv8) is supported as a lighter fallback (`MODEL_BACKEND=yolov8`)
      when running on CPU-only hosts or rapid prototypes where latency matters more than 7-class granularity.
    """

    def __init__(self) -> None:
        self.settings = get_settings()
        self.backend = self.settings.model_backend.lower().strip()
        self._model: Any = None
        self._load_model()

    def _load_model(self) -> None:
        if self.backend == "maskrcnn":
            # Option B: Mask R-CNN R-101-DC5 via `cardamage` / transformers AutoModel
            from transformers import AutoModel

            self._model = AutoModel.from_pretrained(
                self.settings.maskrcnn_model_id,
                trust_remote_code=True,
            )
            if hasattr(self._model, "eval"):
                self._model.eval()
        elif self.backend == "yolov8":
            # Option A: Ultralytics YOLOv8 lightweight model
            from ultralytics import YOLO

            self._model = YOLO(self.settings.yolov8_model_path)
        else:
            raise ValueError(f"Unsupported MODEL_BACKEND: {self.backend}")

    def _encode_mask_png(self, mask: np.ndarray) -> bytes:
        mask_u8 = (mask.astype(np.uint8) > 0).astype(np.uint8) * 255
        ok, buf = cv2.imencode(".png", mask_u8)
        return buf.tobytes() if ok else b""

    def predict(
        self,
        image_bytes: bytes,
        tenant_id: str,
        rental_order_id: str,
        phase: str,
        confidence_threshold: Optional[float] = None,
    ) -> List[Dict[str, Any]]:
        threshold = confidence_threshold if confidence_threshold is not None else self.settings.confidence_threshold
        pil_img = Image.open(io.BytesIO(image_bytes)).convert("RGB")
        detections: List[Dict[str, Any]] = []

        if self.backend == "maskrcnn":
            raw = self._model.predict(pil_img)
            boxes = raw.get("boxes", []) if isinstance(raw, dict) else getattr(raw, "boxes", [])
            scores = raw.get("scores", []) if isinstance(raw, dict) else getattr(raw, "scores", [])
            classes = raw.get("classes", []) if isinstance(raw, dict) else getattr(raw, "classes", [])
            masks = raw.get("masks", None) if isinstance(raw, dict) else getattr(raw, "masks", None)

            storage = get_storage()
            for idx, (box, score, cls) in enumerate(zip(boxes, scores, classes)):
                conf = float(score)
                if conf < threshold:
                    continue
                x1, y1, x2, y2 = [round(float(v), 2) for v in box]
                label = str(cls) if isinstance(cls, str) else DEFAULT_DAMAGE_LABELS.get(int(cls), f"damage_{int(cls)}")

                mask_url: Optional[str] = None
                if masks is not None and idx < len(masks):
                    m_arr = np.asarray(masks[idx])
                    png_bytes = self._encode_mask_png(m_arr)
                    if png_bytes:
                        mask_url = storage.upload_bytes(
                            data=png_bytes,
                            tenant_id=tenant_id,
                            rental_order_id=rental_order_id,
                            phase=f"{phase}_mask_{idx}",
                            ext="png",
                            content_type="image/png",
                            folder="masks",
                        )

                detections.append(
                    {
                        "box": [x1, y1, x2, y2],
                        "label": label.lower().strip(),
                        "score": round(conf, 4),
                        "mask_url": mask_url,
                    }
                )
        else:
            results = self._model.predict(source=pil_img, conf=threshold, verbose=False)
            if results:
                r0 = results[0]
                names = r0.names or {}
                if r0.boxes is not None:
                    for b in r0.boxes:
                        conf = float(b.conf[0])
                        if conf < threshold:
                            continue
                        x1, y1, x2, y2 = [round(float(v), 2) for v in b.xyxy[0].tolist()]
                        cls_id = int(b.cls[0])
                        label = str(names.get(cls_id, f"damage_{cls_id}")).lower().strip()
                        detections.append(
                            {
                                "box": [x1, y1, x2, y2],
                                "label": label,
                                "score": round(conf, 4),
                                "mask_url": None,
                            }
                        )

        return detections


_detector: Optional[VehicleDamageDetector] = None


def get_detector() -> VehicleDamageDetector:
    global _detector
    if _detector is None:
        _detector = VehicleDamageDetector()
    return _detector
