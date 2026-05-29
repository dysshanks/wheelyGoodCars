# WheelyGoodCars — AutoMarkt

## Installatie

1. Fork de repo.
2. Clone jouw kopie van de repository (naar je `C:/laragon/www` map).
3. Ga naar de map van je repository. Kopieer en hernoem de file `.env.example` naar `.env`.
4. Open je hele map in Visual Studio Code. Open de `.env`-file.
5. Controleer de waarden voor `DB_DATABASE`, `DB_USERNAME` en `DB_PASSWORD`. Bij `DB_DATABASE` vul je in ieder geval de naam in van de database die je net hebt gemaakt.
6. Open een terminal in VS Code en voer achter elkaar de volgende commando's uit:

```bash
composer install
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm install
npm run build
```

7. Start de Python RDW microservice (zie [Python Microservices](#python-microservices) voor installatie):

```bash
cd python-services/rdw-service
python -m uvicorn main:app --host 127.0.0.1 --port 8001
```

8. Zorg dat Laragon aan staat (Apache + MySQL), reload Apache, en ga naar `wheelygoodcars-tailwind.test`.

## Test account

| Rol | Email | Wachtwoord |
|-----|-------|------------|
| Admin | test@example.com | password |

## Features

### Front-end (gast)
- **F2** — Publiek aanbod overzicht met grid layout
- **F3** — Detailpagina per auto met alle specificaties
- **F4** — Toast popup na 10 seconden ("N mensen bekijken deze auto")
- **F5** — Playful grid: random auto's worden uitgelicht (groter)
- **F7** — Livewire search zonder page-reload
- **F8** — Paginatie (12 per pagina)
- **F9** — Filteren op tags via dropdown
- **F12** — Tags zichtbaar op overzichtskaarten

### Front-end (aanbieder)
- **A1** — Multi-step form: kenteken → RDW gegevens → foto's → prijs & opslaan
- **A2** — Overzicht van eigen auto's in tabel met status badges
- **A3** — Foto uploaden (JPEG/PNG/WebP, max 10, UUID-filenames) en verwijderen

### Backend
- **B1** — RDW API lookup via Python microservice (FastAPI) met Laravel fallback
- **B2** — Seeders: 250+ auto's, 150 aanbieders, 20 tags, 30 seed afbeeldingen
- **B3** — PDF generatie van voertuiggegevens
- **B4** — Tag statistieken (uitgesplitst actief/verkocht)
- **B5** — Opvallende aanbieders detectie (6 signalen)
- **B6** — Live dashboard met Chart.js, 10s refresh, fullscreen
- **B8** — Views per auto
- **SC1** — Database indexes: composite keys op `sold_at+created_at`, `make+model`, price, etc.
- **SC2** — Query optimalisatie: aggregatie in Admin dashboard (14→3 queries), N+1 fix in sellers, eager loading
- **SC3** — Rate limiting: login (5/min), register (3/h), car creation (10/min), lookup (30/min), listings (60/min)
- **SC4** — N+1 detectie: `Model::preventLazyLoading()` in non-production
- **SC5** — Read/write database splitsing: `DB_HOST_READ` / `DB_HOST_WRITE` ondersteund

## Styling

- **DaisyUI** — Component library (cards, buttons, badges, tabs, tables, alerts, etc.)
- **Angular Material** — Design tokens (elevation, shadow utility classes)
- **anime.js** — Animaties (toast popup, validation feedback)
- **Design tokens** — 0 magic numbers, alle waardes via CSS custom properties
- **Dark theme** — Full dark mode met `data-theme="dark"`

## Zero-trust Validatie

- **Frontend**: `data-validate` attribute activeert JS validation met anime.js errors
- **Backend**: Laravel form requests met strict validation rules

## E2E Tests (Playwright)

Automatische browser tests voor alle user stories.

### Tests uitvoeren

Zorg dat de Python RDW service **niet** draait (Playwright start hem automatisch):

```bash
# Alle tests (headless)
npm test

# Tests met zichtbare browser
npm run test:headed

# Test rapport openen
npm run test:report
```

### Test bestanden

| Bestand | Stories |
|---------|---------|
| `tests/e2e/public-listings.spec.js` | F2, F3, F4, F5, F12 |
| `tests/e2e/auth.spec.js` | Login, register |
| `tests/e2e/seller-cars.spec.js` | A1, A2, A3 (incl. image upload/delete) |
| `tests/e2e/admin.spec.js` | B4, B5, B6 |
| `tests/e2e/python-rdw.spec.js` | B1 (direct op Python service) |

Playwright start automatisch:
- Laravel dev server op `:8000`
- Python RDW microservice op `:8001`

> **Let op**: De Python Image Service en Seeder Service zijn niet meer nodig. Afbeeldingen worden lokaal opgeslagen in `storage/app/public/car-images/` en geserveerd via de `GET /images/cars/{filename}` route.

## Python Microservices

### RDW Service (poort 8001)

De RDW lookup draait in een aparte **FastAPI** service. Als deze niet beschikbaar is, valt Laravel terug op een directe RDW API call.

#### Vereisten

- Python 3.13+

#### Installatie (eenmalig)

```bash
cd python-services/rdw-service
python -m venv .venv
.venv\Scripts\activate     # Windows
# source .venv/bin/activate  # macOS/Linux
pip install -r requirements.txt
```

#### Handmatig starten

```bash
cd python-services/rdw-service
python -m uvicorn main:app --host 127.0.0.1 --port 8001 --reload
```

De service draait dan op `http://127.0.0.1:8001`.

#### Endpoints

| Endpoint | Beschrijving |
|----------|-------------|
| `GET /health` | Health check |
| `GET /lookup/{kenteken}` | Voertuiggegevens ophalen |

#### Testen of de service werkt

```bash
curl http://127.0.0.1:8001/health
# {"status":"ok"}

curl http://127.0.0.1:8001/lookup/XX-999-X
# {"license_plate":"XX-999-X","make":"...",...}
```

### Afbeeldingen

Afbeeldingen worden **lokaal** verwerkt — geen aparte image service nodig:

| Stap | Beschrijving |
|------|-------------|
| Upload | `ImageService` slaat bestanden op in `storage/app/public/car-images/` met UUID-filename |
| Serveren | Route `GET /images/cars/{filename}` serveert via Laravel |
| Seed | 30 vooraf geladen afbeeldingen in `python-services/image-service/storage/`, ook via Laravel geserveerd |

> De Python Image Service (`python-services/image-service/`) is optioneel — alleen nodig als je de FastAPI variant wilt gebruiken.

## ERD

De _schuingedrukte_ velden zijn `nullable` omdat ze later vanuit de RDW API opgehaald kunnen worden.
![ERD](ERD.png)
