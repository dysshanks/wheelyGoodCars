"""
One-time script: fetch 30 image IDs from picsum.photos API,
download at 640x480, save to image-service/storage/ with UUID names.
"""

import uuid
from pathlib import Path
import httpx

API_URL = "https://picsum.photos/v2/list?page=1&limit=30"
STORAGE = Path(__file__).resolve().parent.parent / "image-service" / "storage"
STORAGE.mkdir(parents=True, exist_ok=True)
SIZE = "640/480"

def main():
    print(f"Fetching image list from {API_URL} ...")
    resp = httpx.get(API_URL, timeout=10)
    resp.raise_for_status()
    images = resp.json()
    print(f"Got {len(images)} images")

    results = []
    for i, img in enumerate(images, 1):
        img_id = img["id"]
        url = f"https://picsum.photos/id/{img_id}/{SIZE}"
        print(f"[{i}/{len(images)}] id={img_id} ...", end=" ", flush=True)
        try:
            d = httpx.get(url, follow_redirects=True, timeout=10)
            d.raise_for_status()
            name = f"{uuid.uuid4().hex}.jpg"
            (STORAGE / name).write_bytes(d.content)
            results.append(name)
            print(f"{name}")
        except Exception as e:
            print(f"FAILED: {e}")

    print(f"\nDownloaded {len(results)} images to {STORAGE}")
    print("Filenames:", results)
    (STORAGE.parent / "_seed_filenames.txt").write_text("\n".join(results))
    print(f"List saved to {STORAGE.parent / '_seed_filenames.txt'}")

if __name__ == "__main__":
    main()
