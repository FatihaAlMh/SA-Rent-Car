from datetime import datetime, timezone
from typing import Any, Dict, List, Optional
from bson import ObjectId
from pymongo import ASCENDING, DESCENDING, MongoClient
from pymongo.collection import Collection

from config import get_settings


class MongoStore:
    def __init__(self) -> None:
        settings = get_settings()
        self._client = MongoClient(settings.mongodb_uri, serverSelectionTimeoutMS=5000)
        self._db = self._client[settings.mongodb_db]
        self.inspections: Collection = self._db["inspections"]
        self.comparisons: Collection = self._db["comparisons"]
        self.tenants: Collection = self._db["tenants"]
        self._ensure_indexes()

    def _ensure_indexes(self) -> None:
        self.inspections.create_index([("tenant_id", ASCENDING), ("rental_order_id", ASCENDING)])
        self.inspections.create_index([("tenant_id", ASCENDING), ("created_at", DESCENDING)])
        self.comparisons.create_index([("tenant_id", ASCENDING), ("created_at", DESCENDING)])
        self.tenants.create_index([("tenant_id", ASCENDING)], unique=True)

    def is_tenant_active(self, tenant_id: str) -> bool:
        tid = tenant_id.strip()
        if not tid:
            return False
        doc = self.tenants.find_one({"tenant_id": tid, "is_active": True}, {"_id": 1})
        if doc is not None:
            return True
        return tid in get_settings().fallback_active_tenants

    def create_inspection(
        self,
        tenant_id: str,
        rental_order_id: str,
        vehicle_model: str,
        area: str,
        phase: str,
        image_url: str,
        image_width: int,
        image_height: int,
    ) -> str:
        doc = {
            "tenant_id": tenant_id,
            "rental_order_id": rental_order_id,
            "vehicle_model": vehicle_model,
            "area": area,
            "phase": phase,
            "status": "processing",
            "image_url": image_url,
            "image_width": image_width,
            "image_height": image_height,
            "detections": [],
            "error": None,
            "created_at": datetime.now(timezone.utc).isoformat(),
        }
        res = self.inspections.insert_one(doc)
        return str(res.inserted_id)

    def complete_inspection(self, inspection_id: str, detections: List[Dict[str, Any]]) -> None:
        self.inspections.update_one(
            {"_id": ObjectId(inspection_id)},
            {
                "$set": {
                    "status": "completed",
                    "detections": detections,
                    "completed_at": datetime.now(timezone.utc).isoformat(),
                }
            },
        )

    def fail_inspection(self, inspection_id: str, message: str) -> None:
        self.inspections.update_one(
            {"_id": ObjectId(inspection_id)},
            {
                "$set": {
                    "status": "failed",
                    "error": message[:500],
                    "completed_at": datetime.now(timezone.utc).isoformat(),
                }
            },
        )

    def get_inspection(self, inspection_id: str, tenant_id: str) -> Optional[Dict[str, Any]]:
        if not ObjectId.is_valid(inspection_id):
            return None
        doc = self.inspections.find_one({"_id": ObjectId(inspection_id), "tenant_id": tenant_id})
        if not doc:
            return None
        doc["inspection_id"] = str(doc.pop("_id"))
        return doc

    def save_comparison(self, payload: Dict[str, Any]) -> str:
        payload["created_at"] = datetime.now(timezone.utc).isoformat()
        res = self.comparisons.insert_one(payload)
        return str(res.inserted_id)


_store: Optional[MongoStore] = None


def get_store() -> MongoStore:
    global _store
    if _store is None:
        _store = MongoStore()
    return _store
