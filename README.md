# PhilHealth Claims Document Tracker

An internal web application for tracking PhilHealth claim lifecycles (`For Filing` → `For Transmittal` → `For Scanning` → `Transmitted`), monitoring the 60-day filing window, importing Excel/CSV records, logging field-level audit histories, and generating filtered transmittal reports.

**Tech Stack:** Laravel 13 • PHP 8.4 • MySQL 8.4 • Tailwind CSS • Docker

---

## Key Features

- **Claim Lifecycle Tracking:** Move claims across `For Filing`, `For Transmittal`, `For Scanning`, and `Transmitted` stages.
- **60-Day Filing Window Monitoring:** Track remaining filing days to help prevent late-filing denials.
- **Excel/CSV Bulk Import:** Import claim records directly from spreadsheets, including `transmitted_at` dates.
- **Field-Level Audit History:** Automatically record who changed what and when across every claim field.
- **Transmitted Claim Reports:** Generate and filter reports specifically for transmitted claims.

---

## Prerequisites

- **Docker Desktop** installed and running.
- **Free Local Ports:** Stop any local **XAMPP** (Apache and MySQL) services before starting Docker to avoid conflicts on ports `8080` and `3306`.

---

## First-Time Setup (New Computer)

### 1. Copy the Project Files
Clone the repository or copy the `philhealth-tracker` folder to the target machine. Confirm these required files are present:

- `compose.yaml`
- `Dockerfile`
- `docker/entrypoint.sh` *(must use Unix `LF` line endings, not Windows `CRLF`)*
- `docker/nginx/default.conf`
- `.env.example`

> **Note:** Skip `vendor/` and `node_modules/` when copying—Composer and asset dependencies are installed automatically during the Docker build.

### 2. Configure Environment Variables
In the project root, copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Open `.env` and confirm these settings match `compose.yaml`:

```env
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
```

### 3. Build and Start the Containers
Open **PowerShell** or **Terminal** inside the `philhealth-tracker` folder and run:

```bash
docker compose up -d --build
```

On first startup, the `app` container automatically:
1. Waits for MySQL (`db:3306`) to become ready.
2. Generates an `APP_KEY` if one is missing.
3. Runs `php artisan migrate --force` and `php artisan db:seed --force`.

### 4. Open the Application & Log In
Once the containers are running, open your browser and go to:

👉 **[http://localhost:8080](http://localhost:8080)**

Use the seeded administrator account to sign in:

| Field | Value |
| :--- | :--- |
| **Username** | `admin` |
| **Password** | `Admin123!` |


---

## Everyday Docker Commands

| Task | Command |
| :--- | :--- |
| **Start containers** | `docker compose up -d` |
| **Stop containers** *(keeps database data)* | `docker compose stop` |
| **Check container status** | `docker compose ps` |
| **View live application logs** | `docker compose logs -f app` |
| **Run an Artisan command** | `docker compose exec app php artisan <command>` |
| **Reset database from scratch** *(deletes all data)* | `docker compose down -v && docker compose up -d --build` |
