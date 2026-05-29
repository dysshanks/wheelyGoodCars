from pathlib import Path
from uuid import uuid4
from fastapi import FastAPI, UploadFile, File, HTTPException
from fastapi.responses import FileResponse
from fastapi.middleware.cors import CORSMiddleware

app = FastAPI(title="Image Service")

app.add_middleware(CORSMiddleware, allow_origins=["*"], allow_methods=["*"], allow_headers=["*"])

STORAGE = Path(__file__).parent / "storage"
STORAGE.mkdir(exist_ok=True)

ALLOWED = {".jpg", ".jpeg", ".png", ".webp"}
MAX_SIZE = 10 * 1024 * 1024  # 10 MB

@app.get("/health")
async def health():
    return {"status": "ok", "service": "image-service"}

@app.post("/upload")
async def upload(file: UploadFile = File(...)):
    if file.size and file.size > MAX_SIZE:
        raise HTTPException(413, "Bestand te groot (max 10MB)")

    ext = Path(file.filename or "image.jpg").suffix.lower()
    if ext not in ALLOWED:
        raise HTTPException(400, f"Ongeldig formaat: {ext}. Toegestaan: {', '.join(ALLOWED)}")

    filename = f"{uuid4().hex}{ext}"
    path = STORAGE / filename

    content = await file.read()
    path.write_bytes(content)

    return {"filename": filename, "url": f"/images/{filename}", "size": len(content)}

@app.get("/images/{filename}")
async def serve(filename: str):
    path = STORAGE / filename
    if not path.exists():
        raise HTTPException(404, "Afbeelding niet gevonden")
    return FileResponse(path)

@app.delete("/images/{filename}")
async def delete(filename: str):
    path = STORAGE / filename
    if not path.exists():
        raise HTTPException(404, "Afbeelding niet gevonden")
    path.unlink()
    return {"status": "deleted", "filename": filename}
