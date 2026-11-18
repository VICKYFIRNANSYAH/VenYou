# VenYou

Platform reservasi venue/lapangan berbasis Laravel 12 + Blade.

> Status: **tahap awal (Laravel 12 + Blade)**. Siap dikembangkan dari awal sesuai materi PBP.

## Akses

- Production / preview: https://venyou.codea25.my.id
- GitHub: https://github.com/VICKYFIRNANSYAH/VenYou (private)

## Stack

- PHP 8.2+ / Laravel 12 (sama dengan versi materi Tugas 6)
- Blade + Tailwind CSS 4 (Vite, konfigurasi berbasis CSS di `resources/css/app.css`)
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

Buka `http://localhost:8000`.

## Panduan Tim

- Aturan engineering & Git: [`CONTRIBUTING.md`](CONTRIBUTING.md)
- Struktur folder & cara menambah menu admin: [`docs/STRUCTURE.md`](docs/STRUCTURE.md)
- Design system (warna terang/gelap, font, animasi, komponen): [`docs/DESIGN-SYSTEM.md`](docs/DESIGN-SYSTEM.md)
- Pratinjau panel admin dengan data contoh: set `VENYOU_DEMO_DATA=true` di `.env` lokal, lalu buka `/admin`.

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
