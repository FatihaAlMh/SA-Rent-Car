import uuid
from typing import Optional
import boto3
from botocore.config import Config

from config import get_settings


class ObjectStorageClient:
    def __init__(self) -> None:
        self.settings = get_settings()
        self._client = boto3.client(
            "s3",
            endpoint_url=self.settings.s3_endpoint_url or None,
            region_name=self.settings.s3_region,
            aws_access_key_id=self.settings.s3_access_key_id or None,
            aws_secret_access_key=self.settings.resolved_s3_secret or None,
            config=Config(signature_version="s3v4", retries={"max_attempts": 3, "mode": "standard"}),
        )

    def upload_bytes(
        self,
        data: bytes,
        tenant_id: str,
        rental_order_id: str,
        phase: str,
        ext: str = "jpg",
        content_type: str = "image/jpeg",
        folder: str = "inspections",
    ) -> str:
        safe_tenant = "".join(c for c in tenant_id if c.isalnum() or c in ("-", "_"))
        safe_order = "".join(c for c in rental_order_id if c.isalnum() or c in ("-", "_"))
        key = f"{folder}/{safe_tenant}/{safe_order}/{phase}_{uuid.uuid4().hex}.{ext.lstrip('.')}"

        self._client.put_object(
            Bucket=self.settings.s3_bucket,
            Key=key,
            Body=data,
            ContentType=content_type,
        )

        if self.settings.s3_public_base_url:
            return f"{self.settings.s3_public_base_url.rstrip('/')}/{key}"

        return self._client.generate_presigned_url(
            "get_object",
            Params={"Bucket": self.settings.s3_bucket, "Key": key},
            ExpiresIn=86400,
        )


_storage: Optional[ObjectStorageClient] = None


def get_storage() -> ObjectStorageClient:
    global _storage
    if _storage is None:
        _storage = ObjectStorageClient()
    return _storage
