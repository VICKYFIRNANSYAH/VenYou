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
# pastikan database MySQL `venyou` sudah dibuat di lokal (DB_HOST, DB_USERNAME, DB_PASSWORD di .env)
php artisan migrate --seed   # --seed mengisi data venue & lapangan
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
- ⚠️ Karena deploy otomatis, **hati-hati saat push ke `main`** — perubahan langsung tayang di produksi.

### Aturan akses `main`

Branch `main` **diproteksi**. Hak push langsung dibagi dua:

| Hak | Siapa | Cara |
| --- | --- | --- |
| Owner | `@VICKYFIRNANSYAH` + Hermes (PAT owner) | push langsung ke `main` (lewat *bypass actors* ruleset) |
| Semua kolaborator lain | termasuk `aldiokhasy`, `el-mas-dev`, dan tim lainnya | wajib buat branch + **Pull Request**, lalu merge — **CI wajib lolos** |

> Catatan: repo ini adalah **user repository** (bukan Organization), sehingga tidak tersedia *Team / custom role "developer"*. Akses push langsung diatur lewat **bypass actors** pada Ruleset (`Settings → Rules → Protect main`). Saat ini hanya owner + Hermes yang masuk bypass. Owner menentukan sendiri siapa yang boleh ditambahkan kemudian.

Aturan proteksi yang aktif:
- Push langsung hanya untuk owner + Hermes (bypass actors ruleset).
- **Pull Request wajib** untuk semua kolaborator lain; **tidak perlu approval**, tapi **status check `CI / checks` wajib lolos** sebelum merge.
- Branch tidak bisa dihapus dan tidak bisa di-force-push.
- Aturan juga berlaku untuk admin (kecuali owner/Hermes lewat bypass).
- CI menjalankan: Composer install, NPM build, Pint (file PHP yang berubah), migrate + PHPUnit.

### Workflow GitHub Actions

| Workflow | Trigger | Isi |
| --- | --- | --- |
| `CI` | Pull request ke `main` | Composer, NPM build, Pint, migrate + PHPUnit. **Check `checks` wajib lolos sebelum merge.** |
| `Security` | PR + push `main` + jadwal Senin 03:00 UTC | `composer audit`, `npm audit --omit=dev`, gitleaks secret scan, hygiene (tidak ada `.env`/key ter-commit). |
| `Quality` | Pull request ke `main` | Pint + PHP syntax lint pada file yang berubah, verifikasi build artifact. |
| `Deploy to Production` | Push `main` | Deploy ke server produksi (lihat atas). |

> `Security` dan `Quality` saat ini **informasional** (belum jadi required check). Jika ingin keduanya ikut mengunci merge, tambahkan context job-nya ke *Required status checks* pada ruleset.

## Keamanan

- Deploy key Actions dibatasi `forced-command`: kunci hanya bisa menjalankan `/usr/local/bin/venyou-deploy`, bukan shell bebas.
- Secret (`SSH_KEY`, `SSH_HOST`, `SSH_USER`, `SSH_PORT`) disimpan di GitHub Actions Secrets, tidak di repo.
- `.env` sudah di-`.gitignore`, di-`chmod 600`, dan **tidak pernah** ditimpa saat deploy (script menyimpan & memulihkannya tiap run).
- Dependabot aktif untuk dependency updates.
- Lapor kerentanan: `/.well-known/security.txt`.

## Environment
- Production (`main`): https://venyou.codea25.my.id
- Staging (`staging`): https://stagging-venyou.codea25.my.id — auto-deploy on push to `staging`. Sandbox payment via VINSIA PAY.

## Server: penjadwal & variabel wajib
- **Cron wajib aktif** agar pesanan yang lewat batas bayar dibatalkan otomatis (`bookings:expire-pending`, tiap 5 menit):
  `* * * * * cd /path/ke/venyou && php artisan schedule:run >> /dev/null 2>&1`
- Variabel `.env` pembayaran (staging **dan** produksi): `VINSIA_PAY_BASE_URL`, `VINSIA_PAY_CLIENT_KEY`, `VINSIA_PAY_SERVER_KEY`, `VINSIA_PAY_CLIENT_SECRET`. Tanpa `VINSIA_PAY_CLIENT_SECRET` semua webhook ditolak. Setelah mengubah `.env`: `php artisan config:clear`.
- Hanya ada **satu** webhook pembayaran: `POST /payment/webhook` (diverifikasi tanda tangan). Jangan menambah endpoint yang mengubah status pembayaran tanpa verifikasi.
- Hak akses admin per izin (`booking-list`, `venue-edit`, `report-export`, dst.) dipaksakan di `routes/admin.php` dan controller.
