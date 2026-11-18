# VenYou

Platform reservasi venue/lapangan berbasis Laravel 11 + Filament 3 + Inertia/Vue.

> Status: **tahap persiapan / scaffold**. Belum ada fitur bisnis (reservasi, QR check-in, payment).

## Akses

- Production / preview: https://venyou.codea25.my.id
- GitHub: https://github.com/VICKYFIRNANSYAH/VenYou (private)

## Stack

- PHP 8.4 / Laravel 11
- Filament 3 — admin panel di `/admin`
- Inertia + Vue 3 (Breeze starter kit)
- Spatie permission / activitylog / sluggable / tags
- simple-qrcode + dompdf (disiapkan untuk fitur check-in & tiket)
- MySQL

## Setup lokal (tim)

```bash
git clone git@github.com:VICKYFIRNANSYAH/VenYou.git
cd VenYou
composer install
cp .env.example .env
php artisan key:generate
# edit .env: DB_CONNECTION, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka `http://localhost:8000` dan `/admin` untuk panel admin.
Seeder admin: `php artisan db:seed --class=AdminUserSeeder` (baca `ADMIN_SEED_PASSWORD` dari `.env`).

## Alur Kontribusi & Deploy

- Setiap **push / merge ke `main`** otomatis men-deploy ke produksi lewat GitHub Actions (`.github/workflows/deploy.yml`).
- Deploy juga bisa dipicu manual: tab **Actions → Deploy to Production → Run workflow**.
- **Branch protection TIDAK diaktifkan** (sesuai keputusan owner). Tim tetap disarankan kerja di branch + Pull Request agar perubahan bisa ditinjau, tetapi tidak ada paksaan mekanis dari GitHub.
- ⚠️ Karena deploy otomatis, **hati-hati saat push ke `main`** — perubahan langsung tayang di produksi.

## Keamanan

- Deploy key Actions dibatasi `forced-command`: kunci hanya bisa menjalankan `/usr/local/bin/venyou-deploy`, bukan shell bebas.
- Secret (`SSH_KEY`, `SSH_HOST`, `SSH_USER`, `SSH_PORT`) disimpan di GitHub Actions Secrets, tidak di repo.
- `.env` sudah di-`.gitignore`, di-`chmod 600`, dan **tidak pernah** ditimpa saat deploy (script menyimpan & memulihkannya tiap run).
- Dependabot aktif untuk dependency updates.
- Lapor kerentanan: `/.well-known/security.txt`.
