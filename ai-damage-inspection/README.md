# AI Vehicle Damage Inspection Service

## 1. Environment Variables
Copy `backend/.env.example` to `backend/.env` and set:
- `CORS_ALLOWED_ORIGINS` (comma-separated tenant frontend origins)
- `MONGODB_URI`, `MONGODB_DB`
- `S3_ENDPOINT_URL`, `S3_REGION`, `S3_BUCKET`, `S3_ACCESS_KEY_ID`, `S3_SECRET_ACCESS_KEY`, `S3_PUBLIC_BASE_URL`
- `MODEL_BACKEND=maskrcnn` (default, Option B) or `yolov8` (lighter Option A)
- `CONFIDENCE_THRESHOLD=0.50`

Seed an active tenant in MongoDB (or set `ACTIVE_TENANT_IDS` in `.env`):
```bash
mongosh sarentcar_ai_inspection --eval 'db.tenants.insertOne({ tenant_id: "tenant_1", is_active: true })'
```

## 2. Backend Setup & Model Download
```bash
cd backend
python -m venv .venv
# Windows: .venv\Scripts\activate  |  Linux/macOS: source .venv/bin/activate
pip install -r requirements.txt
```
Pre-download model weights (Option B — Mask R-CNN R-101-DC5):
```bash
python -c "from transformers import AutoModel; AutoModel.from_pretrained('Naiscorp/car-damage-maskrcnn-r101-dc5', trust_remote_code=True)"
```
Start FastAPI server:
```bash
uvicorn main:app --host 0.0.0.0 --port 8000 --workers 2
```

## 3. Frontend Setup (`/inspect`)
```bash
cd frontend
npm install
npm run dev
# Production build: npm run build
```
Open `http://localhost:5173/inspect`.
