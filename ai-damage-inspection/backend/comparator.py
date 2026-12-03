from typing import Any, Dict, List, Tuple

from config import get_settings

# Vehicle-class spatial tolerance profiles:
# Different vehicle geometries (sedan vs SUV vs van) exhibit slight camera parallax differences
# across before/after captures; scaling box coordinates into normalized [0, 1] vehicle-frame space
# with a small model-specific spatial expansion compensates without falling back to noisy pixel diff.
VEHICLE_MODEL_PROFILES: Dict[str, Dict[str, float]] = {
    "suv": {"pad": 0.015},
    "4x4": {"pad": 0.015},
    "van": {"pad": 0.018},
    "pickup": {"pad": 0.018},
    "hatchback": {"pad": 0.008},
    "sedan": {"pad": 0.010},
}


def _resolve_model_padding(vehicle_model: str) -> float:
    lower = (vehicle_model or "").lower()
    for key, profile in VEHICLE_MODEL_PROFILES.items():
        if key in lower:
            return profile["pad"]
    # Common SUV/crossover keywords
    if any(k in lower for k in ("duster", "tucson", "rav4", "tiguan", "qashqai", "touareg", "range", "kodiaq")):
        return VEHICLE_MODEL_PROFILES["suv"]["pad"]
    if any(k in lower for k in ("clio", "208", "polo", "yaris", "sandero", "c3", "i10", "picanto")):
        return VEHICLE_MODEL_PROFILES["hatchback"]["pad"]
    return VEHICLE_MODEL_PROFILES["sedan"]["pad"]


def normalize_box(box: List[float], width: int, height: int, pad: float = 0.0) -> Tuple[float, float, float, float]:
    w = max(float(width), 1.0)
    h = max(float(height), 1.0)
    x1 = max(0.0, (box[0] / w) - pad)
    y1 = max(0.0, (box[1] / h) - pad)
    x2 = min(1.0, (box[2] / w) + pad)
    y2 = min(1.0, (box[3] / h) + pad)
    return (x1, y1, x2, y2)


def compute_iou(box_a: Tuple[float, float, float, float], box_b: Tuple[float, float, float, float]) -> float:
    ix1 = max(box_a[0], box_b[0])
    iy1 = max(box_a[1], box_b[1])
    ix2 = min(box_a[2], box_b[2])
    iy2 = min(box_a[3], box_b[3])

    inter_w = max(0.0, ix2 - ix1)
    inter_h = max(0.0, iy2 - iy1)
    inter_area = inter_w * inter_h
    if inter_area <= 0.0:
        return 0.0

    area_a = max(0.0, box_a[2] - box_a[0]) * max(0.0, box_a[3] - box_a[1])
    area_b = max(0.0, box_b[2] - box_b[0]) * max(0.0, box_b[3] - box_b[1])
    union = area_a + area_b - inter_area
    return inter_area / union if union > 0.0 else 0.0


def compare_inspections(
    before_doc: Dict[str, Any],
    after_doc: Dict[str, Any],
    confidence_threshold: float | None = None,
) -> Dict[str, Any]:
    settings = get_settings()
    conf_min = confidence_threshold if confidence_threshold is not None else settings.confidence_threshold
    iou_existing = settings.iou_existing_threshold  # default 0.50
    iou_new = settings.iou_new_threshold            # default 0.30

    pad = _resolve_model_padding(after_doc.get("vehicle_model", ""))
    bw, bh = int(before_doc.get("image_width") or 1000), int(before_doc.get("image_height") or 1000)
    aw, ah = int(after_doc.get("image_width") or 1000), int(after_doc.get("image_height") or 1000)

    before_dets = [d for d in before_doc.get("detections", []) if float(d.get("score", 0.0)) >= conf_min]
    after_dets = [d for d in after_doc.get("detections", []) if float(d.get("score", 0.0)) >= conf_min]

    norm_before = [
        (d, normalize_box(d["box"], bw, bh, pad=pad))
        for d in before_dets
    ]

    new_damages: List[Dict[str, Any]] = []
    uncertain: List[Dict[str, Any]] = []
    existing: List[Dict[str, Any]] = []

    for det_b in after_dets:
        box_b_norm = normalize_box(det_b["box"], aw, ah, pad=pad)
        label_b = str(det_b.get("label", "")).lower().strip()

        best_iou = 0.0
        best_match: Dict[str, Any] | None = None
        same_label_match = False

        for det_a, box_a_norm in norm_before:
            iou = compute_iou(box_a_norm, box_b_norm)
            if iou > best_iou:
                best_iou = iou
                best_match = det_a
                same_label_match = (str(det_a.get("label", "")).lower().strip() == label_b)

        item = {
            "box": det_b["box"],
            "label": label_b,
            "after_score": round(float(det_b["score"]), 4),
            "before_score": round(float(best_match["score"]), 4) if best_match and best_iou >= iou_new else None,
            "before_box": best_match["box"] if best_match and best_iou >= iou_new else None,
            "iou": round(best_iou, 4),
            "mask_url": det_b.get("mask_url"),
        }

        if best_iou > iou_existing and same_label_match:
            item["status"] = "existing"
            existing.append(item)
        elif best_iou < iou_new:
            item["status"] = "new_damage"
            new_damages.append(item)
        else:
            item["status"] = "uncertain"
            uncertain.append(item)

    return {
        "vehicle_model": after_doc.get("vehicle_model"),
        "area": after_doc.get("area"),
        "disclaimer": "AI detection results are advisory only. Final damage assessment and billing decisions must be made by an administrator.",
        "new_damages": new_damages,
        "uncertain": uncertain,
        "existing": existing,
    }
