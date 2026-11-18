# VenYou

Platform reservasi venue/lapangan berbasis Laravel 11 + Blade.

> Status: **tahap awal (fresh Laravel 11 + Blade)**. Siap dikembangkan dari awal sesuai materi PBP.

## Akses

- Production / preview: https://venyou.codea25.my.id
- GitHub: https://github.com/VICKYFIRNANSYAH/VenYou (private)

## Stack

- PHP 8.2+ / Laravel 11
- Blade + Tailwind CSS (Vite)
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

## Alur Kontribusi & Deploy

- Setiap **push / merge ke `main`** otomatis men-deploy ke produksi lewat GitHub Actions (`.github/workflows/deploy.yml`).
- Deploy juga bisa dipicu manual: tab **Actions → Deploy to Production → Run workflow**.
- ⚠️ Karena deploy otomatis, **hati-hati saat push ke `main`** — perubahan langsung tayang di produksi.

### Aturan akses `main`

Branch `main` **diproteksi**. Hak push langsung dibagi dua:

| Hak | Siapa | Cara |
| --- | --- | --- |
| Owner | `@VICKYFIRNANSYAH` + Hermes (PAT owner) | push langsung ke `main` (lewat *bypass actors* ruleset) |
| Semua kolaborator lain | termasuk `aldiokhasy`, `el-mas-dev`, dan tim lainnya | wajib buat branch + **Pull Request**, lalu owner yang approve & merge |

> Catatan: repo ini adalah **user repository** (bukan Organization), sehingga tidak tersedia *Team / custom role "developer"*. Akses push langsung diatur lewat **bypass actors** pada Ruleset (`Settings → Rules → Protect main`). Saat ini hanya owner + Hermes yang masuk bypass. Owner menentukan sendiri siapa yang boleh ditambahkan kemudian.

Aturan proteksi yang aktif:
- Push langsung hanya untuk owner + Hermes (bypass actors ruleset).
- **Pull Request wajib** untuk semua kolaborator lain, minimal **1 approval** dari owner.
- **Wajib up-to-date dengan `main`** sebelum merge (strict).
- Branch tidak bisa dihapus dan tidak bisa di-force-push.
- Aturan juga berlaku untuk admin (kecuali owner/Hermes lewat bypass).

## Keamanan

- Deploy key Actions dibatasi `forced-command`: kunci hanya bisa menjalankan `/usr/local/bin/venyou-deploy`, bukan shell bebas.
- Secret (`SSH_KEY`, `SSH_HOST`, `SSH_USER`, `SSH_PORT`) disimpan di GitHub Actions Secrets, tidak di repo.
- `.env` sudah di-`.gitignore`, di-`chmod 600`, dan **tidak pernah** ditimpa saat deploy (script menyimpan & memulihkannya tiap run).
- Dependabot aktif untuk dependency updates.
- Lapor kerentanan: `/.well-known/security.txt`.
