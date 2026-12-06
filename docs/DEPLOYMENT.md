# 🚀 SaniaTrace — Deployment & Environment Setup Guide

Dokumentasi ini menjelaskan langkah-langkah deployment aplikasi **SaniaTrace** untuk berbagai lingkungan: **Local Environment**, **Containerized (Docker)**, dan **Cloud / VPS Production**.

---

## 1. Spesifikasi Tech Stack
- **Bahasa & Runtime:** PHP 8.2+ / PHP 8.3 (Production Recommended)
- **Framework:** Laravel 12.x
- **Database:** MySQL 8.0+
- **Frontend:** Blade Templates + Tailwind CSS (via Vite) + Vanilla JavaScript
- **Peta & Visualisasi:** Leaflet.js + OpenStreetMap & Chart.js
- **API External:** Open-Meteo Weather & Geocoding API (HTTP Client)
- **Authentication:** Laravel Breeze (Session/Web) & Laravel Sanctum (Bearer Token/API)

---

## 2. Opsi A: Deployment Menggunakan Docker (Rekomendasi Kontainer)

SaniaTrace telah dilengkapi dengan konfigurasi multi-container Docker:
- `app`: PHP 8.3 FPM
- `web`: Nginx Alpine
- `db`: MySQL 8.0

### Langkah Menjalankan Docker:
```bash
# 1. Copy environment template
cp .env.example .env

# Sesuaikan koneksi DB di .env untuk Docker:
# DB_HOST=db
# DB_DATABASE=cargotrace
# DB_USERNAME=cargouser
# DB_PASSWORD=secretpassword

# 2. Build dan jalankan container
docker compose up -d --build

# 3. Jalankan migrasi dan seeder di dalam container app
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app npm install
docker compose exec app npm run build

# 4. Akses aplikasi
# Buka http://localhost:8000 di browser
```

---

## 3. Opsi B: Deployment pada Cloud PaaS (Railway / Render / Fly.io)

### Langkah Deploy ke Railway / Render:
1. **Push Repository ke GitHub:**
   ```bash
   git add .
   git commit -m "feat: complete uas cargo trace final project"
   git push origin main
   ```
2. **Buat Database MySQL di Railway/Render:**
   - Tambahkan service **MySQL Database**.
   - Catat `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, dan `MYSQLPASSWORD`.
3. **Tambahkan Web Service Baru (Connect GitHub Repo):**
   - Environment variables:
     - `APP_NAME`: `SaniaTrace`
     - `APP_ENV`: `production`
     - `APP_DEBUG`: `false`
     - `APP_KEY`: `base64:...` (generate dengan `php artisan key:generate --show`)
     - `APP_URL`: `https://your-app-domain.up.railway.app`
     - `DB_CONNECTION`: `mysql`
     - `DB_HOST`: `${{MySQL.MYSQLHOST}}`
     - `DB_PORT`: `${{MySQL.MYSQLPORT}}`
     - `DB_DATABASE`: `${{MySQL.MYSQLDATABASE}}`
     - `DB_USERNAME`: `${{MySQL.MYSQLUSER}}`
     - `DB_PASSWORD`: `${{MySQL.MYSQLPASSWORD}}`
4. **Build & Start Command:**
   - **Build Command:** `composer install --no-dev --optimize-autoloader && npm ci && npm run build`
   - **Start Command:** `php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=$PORT`

---

## 4. Opsi C: Deployment pada Cloud VPS (Ubuntu 22.04 / 24.04 LTS)

### Persiapan Server:
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server php8.3-fpm php8.3-mysql php8.3-mbstring php8.3-xml php8.3-bcmath php8.3-curl php8.3-intl git unzip
```

### Setup Aplikasi:
```bash
cd /var/www
git clone <URL_REPOSITORY_ANDA> cargotrace
cd cargotrace
composer install --no-dev --optimize-autoloader
npm ci && npm run build

cp .env.example .env
nano .env # Atur kredensial MySQL dan APP_URL
php artisan key:generate
php artisan migrate --force --seed
php artisan storage:link

sudo chown -R www-data:www-data /var/www/cargotrace/storage /var/www/cargotrace/bootstrap/cache
```

### Konfigurasi Nginx:
Buat file konfigurasi `/etc/nginx/sites-available/saniatrace`:
```nginx
server {
    listen 80;
    server_name your-domain-or-ip.com;
    root /var/www/cargotrace/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
    }

    location ~ /\.ht {
        deny all;
    }
}
```
Aktifkan dan restart:
```bash
sudo ln -s /etc/nginx/sites-available/saniatrace /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

---

## 5. Continuous Integration (GitHub Actions)

Alur CI telah diotomatisasi melalui [`.github/workflows/ci.yml`](../.github/workflows/ci.yml):
- **Trigger:** Setiap `push` atau `pull_request` ke branch `main`/`master`.
- **Eksekusi:**
  1. Setup PHP 8.3 dan Node.js 20.
  2. Install dependencies Composer & NPM.
  3. Compile assets Vite (`npm run build`).
  4. Jalankan automated test suite `php artisan test` (82 tests, 842 assertions) dengan database in-memory.
