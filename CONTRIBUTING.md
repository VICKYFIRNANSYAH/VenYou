# Panduan Standar Engineering Tim VenYou

Dokumen ini menjadi aturan wajib bagi seluruh anggota tim di repository VenYou agar kode tetap konsisten, mudah direview, dan sesuai standar industri.

---

## 1. Pembagian Role

### A. Role Aplikasi (Sistem)
- `customer`: Pengguna umum yang dapat melihat katalog venue, melakukan booking, upload bukti bayar, melihat riwayat booking, dan mencetak tiket.
- `admin`: Pengelola sistem yang dapat mengakses `/admin/*` untuk mengelola venue, lapangan, booking, verifikasi pembayaran, dan laporan transaksi.
- Semua route admin wajib dibungkus middleware `auth` dan pengecekan `role === 'admin'`.

### B. Role Tim & Ownership Modul
| PIC | Modul | Ruang Lingkup Utama |
|---|---|---|
| **Orang 1** | Auth, Role, Profil & Dashboard | Login, Register, Profil, Middleware Role, Dashboard User & Admin |
| **Orang 2** | Master Data Venue & Lapangan | CRUD Venue & Court (Admin), Katalog & Detail Venue (Publik) |
| **Orang 3** | Reservasi & Jadwal | Form Booking, Cek Bentrok Slot Jam, Riwayat Booking, Kelola Booking (Admin) |
| **Orang 4** | Pembayaran, Tiket & Laporan | Upload Bukti Bayar, Verifikasi Admin, Tiket Booking, Rekap Transaksi |

---

## 2. Arsitektur Kode (Laravel MVC + Service)

- **Route (`routes/web.php`)**: Hanya mendaftarkan URL, middleware, dan controller. Jangan taruh closure/logika bisnis di file route.
- **Form Request (`app/Http/Requests/`)**: Semua validasi input form wajib dipisah ke FormRequest.
- **Controller (`app/Http/Controllers/`)**: Tipis — hanya menerima request tervalidasi, memanggil Service/Model, lalu return `view()` atau `redirect()`.
- **Service (`app/Services/`)**: Menyimpan business logic kompleks (contoh: hitung durasi & total harga, cek bentrok jadwal, verifikasi pembayaran).
- **Model (`app/Models/`)**: Definisi `$fillable`, `$casts`, dan Eloquent relationship (`hasMany`, `belongsTo`, `hasOne`).

---

## 3. Naming Convention

| Elemen | Format | Contoh |
|---|---|---|
| Class / Model / Controller | `PascalCase` | `BookingService`, `VenueController` |
| Method & Variable | `camelCase` | `checkAvailability()`, `$totalAmount` |
| Constant | `UPPER_SNAKE_CASE` | `STATUS_CONFIRMED` |
| Tabel & Kolom DB | `snake_case` | `booking_date`, `price_per_hour` |
| Route Name | `dot.case` jamak | `venues.index`, `admin.bookings.index` |
| Folder View Blade | `kebab-case` / jamak | `resources/views/admin/venues/index.blade.php` |

---

## 4. Standar UI & Blade

- **Wajib extend layout bersama** (jangan bikin tag `<html>` baru di halaman fitur):
  - Halaman publik/customer: `@extends('layouts.app')`
  - Halaman admin: `@extends('layouts.admin')`
  - Halaman login/register: `@extends('layouts.guest')`
- **Wajib gunakan token Tailwind proyek**, bukan warna/hex langsung (diatur di `resources/css/theme.css` & `tokens.css` — Tailwind 4, otomatis mendukung **mode gelap**):
  - Aksen utama: `bg-brand`, `hover:bg-brand-hover`, `text-brand`, `text-brand-ink`, `bg-brand-soft`
  - Permukaan & teks: `bg-canvas`, `bg-surface`, `bg-raised`, `border-line`, `text-ink`, `text-muted`
  - Status: `<x-admin.status :value="'confirmed'" />` atau `<span class="status-dot bg-status-completed">`
  - Komponen: `.card`, `.btn .btn-primary`, `.input`, `.badge`, `.data-table`; ikon `<x-icon name="..." />`
- **Font, tema, dan favicon hanya diatur di `resources/views/partials/head.blade.php`.** Jangan menambah `<link>` font/CDN di view lain.
- **Panduan lengkap (palet, tipografi, animasi, komponen, checklist PR): [`docs/DESIGN-SYSTEM.md`](docs/DESIGN-SYSTEM.md).**
- Menu admin hanya didefinisikan di `config/admin_menu.php`. **Peta folder & cara menambah menu: [`docs/STRUCTURE.md`](docs/STRUCTURE.md)** (satu menu = satu controller + satu folder view + satu blok route di `routes/admin.php`).
- Jangan menyalin ulang navbar/sidebar/alert; gunakan `@include('partials.alerts')` yang sudah tersedia di layout.

---

## 5. Aturan Database & Keamanan

- Gunakan **Eloquent** atau **Query Builder**; hindari raw SQL (`DB::raw`) kecuali benar-benar perlu.
- Hindari **N+1 Query** dengan eager loading (`Venue::with('courts')->get()`).
- **Jangan pernah mengubah file migration lama** yang sudah di-merge ke `main`. Jika perlu ubah kolom, buat migration baru.
- **Jangan commit file `.env`**, API key, atau password ke repository.
- Validasi file upload (tipe gambar & ukuran maksimal) dan simpan di disk `public` (`storage/app/public`).

---

## 6. Alur Git & Pull Request

1. Selalu buat branch baru dari `main` terbaru dengan format **`nama/tipe/deskripsi`**:
   ```bash
   git checkout main
   git pull origin main
   git checkout -b wahyu/feature/tambah-halaman-login
   ```
   **Tipe Branch yang Umum:**
   - `feature/` — Pengembangan fitur baru.
   - `bugfix/` — Perbaikan bug standar.
   - `hotfix/` — Perbaikan darurat pada versi produksi.
   - `chore/` — Tugas pemeliharaan, konfigurasi, atau dependency tanpa mengubah logika fitur.
   - `release/` — Persiapan rilis versi baru.
   - `docs/` — Perubahan dokumentasi.
2. Gunakan **Conventional Commits**:
   - `feat(modul): ...` untuk fitur baru
   - `fix(modul): ...` untuk perbaikan bug
   - `refactor(modul): ...` untuk perapian kode tanpa ubah perilaku
3. **Wajib jalankan pemeriksaan lokal sebelum push & buka PR:**
   ```bash
   ./vendor/bin/pint --dirty
   npm run build
   php artisan test
   ```
4. **Dilarang push langsung ke `main`.** Semua perubahan masuk lewat Pull Request dan minimal 1 approval review dari anggota tim.
