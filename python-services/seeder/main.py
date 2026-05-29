from pathlib import Path
from uuid import uuid4
from fastapi import FastAPI, HTTPException
from fastapi.responses import FileResponse
from fastapi.middleware.cors import CORSMiddleware
import httpx

app = FastAPI(title="Seeder Service")

app.add_middleware(CORSMiddleware, allow_origins=["*"], allow_methods=["*"], allow_headers=["*"])

STORAGE = Path(__file__).parent / "storage"
STORAGE.mkdir(exist_ok=True)

@app.get("/health")
async def health():
    return {"status": "ok", "service": "seeder-service"}

@app.get("/seed-image")
async def seed_image(make: str = "unknown", model: str = "unknown", index: int = 0):
    seed = f"{make.replace(' ', '-')}-{model.replace(' ', '-')}-{index}"
    url = f"https://picsum.photos/seed/{seed}/640/480"

    async with httpx.AsyncClient() as client:
        try:
            resp = await client.get(url, follow_redirects=True, timeout=10)
            resp.raise_for_status()
        except Exception as e:
            raise HTTPException(502, f"Failed to fetch image: {e}")

    filename = f"{uuid4().hex}.jpg"
    (STORAGE / filename).write_bytes(resp.content)

    return {
        "filename": filename,
        "size": len(resp.content),
        "make": make,
        "model": model,
        "source": "picsum.photos",
    }

@app.get("/seed-images/{filename}")
async def serve(filename: str):
    path = STORAGE / filename
    if not path.exists():
        raise HTTPException(404, "Seed image not found")
    return FileResponse(path)
