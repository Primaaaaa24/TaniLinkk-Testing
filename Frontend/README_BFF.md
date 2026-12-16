# TaniLink — Frontend (UI / BFF client)

This folder contains the UI application for TaniLink. It acts as the BFF client that calls the API service available in `../Backend`.

## Quick Run (development)

Prerequisites: PHP 8.x, Composer, a database (MySQL) if you plan to migrate the DB.

1. Install dependencies:

```powershell
cd c:\laragon\www\TaniLink\Frontend
composer install
```

2. Prepare environment and set backend URL:

```powershell
copy .env.example .env
# Edit .env and set API_BASE_URL to your backend, e.g. API_BASE_URL=http://127.0.0.1:8001
php artisan key:generate
```

3. Run Frontend and Backend in separate shells:

Frontend (port 8001):
```powershell
php artisan serve --port=8001
```

Backend (port 8001):
```powershell
cd ..\Backend
composer install
copy .env.example .env
php artisan key:generate
php artisan serve --port=8001
```

4. Open `http://127.0.0.1:8000` — the home view includes a simple connectivity check that calls `GET {API_BASE_URL}/api/ping`.

## Notes about BFF and cleanup

- `Backend/` holds the API endpoints and API documentation; I removed duplicate Postman/README files from `Frontend/` to reduce confusion.
- For development I enabled permissive CORS in `Backend/config/cors.php`; remember to restrict origins and credentials before production.
- If you prefer, I can add a PowerShell script to start both services together or add a top-level `README.md` describing the full dev workflow.

---

If you'd like, saya bisa melanjutkan dengan:
- menambahkan `README` di root repo yang merangkum kedua layanan, atau
- membuat skrip `start-dev.ps1` untuk menyalakan kedua service sekaligus.
