from functools import lru_cache
from typing import List
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    model_config = SettingsConfigDict(env_file=".env", env_file_encoding="utf-8", extra="ignore")

    app_env: str = "production"
    cors_allowed_origins: str = "https://sarentcar.ma,http://localhost:5173"
    active_tenant_ids: str = ""

    mongodb_uri: str = "mongodb://localhost:27017"
    mongodb_db: str = "sarentcar_ai_inspection"

    s3_endpoint_url: str = ""
    s3_region: str = "us-east-1"
    s3_bucket: str = "sarentcar-inspections"
    s3_access_key_id: str = ""
    s3_secret_access_key: str = ""
    s3_public_base_url: str = ""

    # Model selection trade-off:
    # - "maskrcnn" (Option B, default): Naiscorp/car-damage-maskrcnn-r101-dc5 outputs pixel-level masks
    #   and 7 specific damage categories (scratch, dent, crack, etc.) needed for accurate IoU comparison,
    #   at higher GPU/RAM cost (~81ms on RTX 4090).
    # - "yolov8" (Option A): lighter/faster inference for CPU or rapid prototyping, but typically outputs
    #   coarser severity labels (Light/Moderate/Severe) rather than fine-grained damage categories.
    model_backend: str = "maskrcnn"
    maskrcnn_model_id: str = "Naiscorp/car-damage-maskrcnn-r101-dc5"
    yolov8_model_path: str = "nezahatkorkmaz/car-damage-level-detection-yolov8"

    confidence_threshold: float = 0.50
    iou_existing_threshold: float = 0.50
    iou_new_threshold: float = 0.30
    max_image_size_mb: int = 12

    @property
    def cors_origins_list(self) -> List[str]:
        return [o.strip().rstrip("/") for o in self.cors_allowed_origins.split(",") if o.strip()]

    @property
    def fallback_active_tenants(self) -> set[str]:
        return {t.strip() for t in self.active_tenant_ids.split(",") if t.strip()}

    @property
    def resolved_s3_secret(self) -> str:
        return self.s3_secret_access_key


@lru_cache(maxsize=1)
def get_settings() -> Settings:
    return Settings()
