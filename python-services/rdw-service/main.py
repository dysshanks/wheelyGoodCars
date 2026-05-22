from fastapi import FastAPI, HTTPException, Path
from fastapi.middleware.cors import CORSMiddleware
import httpx

app = FastAPI(title="RDW Voertuig Service", version="1.0.0")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

RDW_URL = "https://opendata.rdw.nl/resource/m9d7-ebf2.json"


@app.get("/health")
def health():
    return {"status": "ok", "service": "rdw-vehicle-lookup"}


@app.get("/lookup/{license_plate}")
async def lookup(license_plate: str = Path(min_length=1, max_length=10)):
    plate = license_plate.upper().replace("-", "")

    if not plate:
        raise HTTPException(status_code=400, detail="Ongeldig kenteken")

    async with httpx.AsyncClient(timeout=5.0) as client:
        resp = await client.get(RDW_URL, params={
            "$where": f"kenteken='{plate}'",
            "$limit": 1,
        })

    if resp.status_code != 200 or not resp.json():
        raise HTTPException(status_code=404, detail="Kenteken niet gevonden in RDW-register")

    d = resp.json()[0]

    def safe(val, transform=None):
        if val is None:
            return None
        return transform(val) if transform else val

    return {
        "license_plate":   plate,
        "make":            safe(d.get("merk"), lambda v: v.capitalize()),
        "model":           safe(d.get("handelsbenaming"), lambda v: v.capitalize()),
        "production_year": safe(d.get("datum_eerste_toelating"), lambda v: int(v[:4])),
        "color":           safe(d.get("eerste_kleur"), lambda v: v.capitalize()),
        "seats":           safe(d.get("aantal_zitplaatsen"), int),
        "doors":           safe(d.get("aantal_deuren"), int),
        "weight":          safe(d.get("massa_ledig_voertuig"), int),
    }
