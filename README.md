# PhilHealth Claims Document Tracker

An internal web application built with **Laravel 13**, **PHP 8.4**, **MySQL 8.4**, and **Tailwind CSS** to track PhilHealth claim lifecycles (`For Filing` → `For Transmittal` → `For Scanning` → `Transmitted`), monitor the 60-day filing window, import Excel/CSV records, log field-level audit histories, and generate filtered reports for transmitted claims.

---

## Prerequisites

- **Docker Desktop** (installed and running)
- Stop any local **XAMPP** (Apache/MySQL) services before starting the containers to avoid port conflicts.

---

## First-Time Setup (New Computer)

### 1. Copy the Project Files
Copy the `philhealth-tracker` folder to the target machine (via Git or archive). Ensure the following files are present:
- `compose.yaml`
- `Dockerfile`
- `docker/entrypoint.sh` *(must use Unix `LF` line endings)*
- `docker/nginx/default.conf`
- `.env.example`

*(You do not need to copy `vendor/` or `node_modules/`—Composer installs dependencies automatically during the Docker build.)*

### 2. Configure Environment Variables
In the project root, copy `.env.example` to `.env`:

```bash
cp .env.example .env

Confirm .env has the following database settings to match compose.yaml:
APP_NAME="PhilHealth Claims Tracker"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=philhealth_tracker
DB_USERNAME=philhealth
DB_PASSWORD=secret

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

---

### 3. Build and Start the Containers

Open PowerShell or Terminal inside the philhealth-tracker folder and run:
docker compose up -d --build

On first startup, the app container automatically:

1. Waits for MySQL (db:3306) to become ready.

2. Generates an APP_KEY if missing.

3. Runs php artisan migrate --force and php artisan db:seed --force.

---

### 4. Open the Application

Web App: http://localhost:8080

Everyday Docker Commands:

Start containers: docker compose up -d
Stop containers (keeps database data): docker compose stop
Check container status: docker compose ps
View application logs: docker compose logs -f app
Run an Artisan command: docker compose exec app php artisan migrate
Reset database from scratch (deletes data): docker compose down -v && docker compose up -d --build