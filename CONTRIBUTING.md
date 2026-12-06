# Panduan Kontribusi VenYou

Terima kasih sudah ikut mengembangkan VenYou. Dokumen ini menjelaskan standar kode, alur Git, dan proses Pull Request agar kode tetap konsisten dan mudah direview. Baca juga [`CODE_OF_CONDUCT.md`](CODE_OF_CONDUCT.md). Untuk celah keamanan, ikuti [`SECURITY.md`](SECURITY.md) dan jangan membuka isu publik.

---

## 1. Menyiapkan Lingkungan

Ikuti langkah di [`README.md`](README.md#instalasi--menjalankan-proyek) (PHP 8.3, Composer, Node 20, MySQL). Setelah itu:

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
php artisan queue:work     # untuk email dan tugas antrean
```

Gunakan kunci **sandbox** untuk VINSIA Pay dan `MAIL_MAILER=log` untuk email. Jangan memakai kredensial production di lingkungan lokal.

---

## 2. Role Aplikasi

- `customer`: pengguna umum yang melihat katalog, memesan, membayar, melihat riwayat, dan memakai E-Tiket.
- `admin` (beserta peran *operator* dan *viewer* berbasis permission): mengakses `/admin/*` sesuai izin yang diberikan di menu Pengaturan → Peran.
- Semua rute admin dibungkus middleware `auth` dan pengecekan izin (`admin:<permission>`). Rute baru wajib mengikuti pola ini.

---

## 3. Arsitektur Kode (Laravel MVC + Service)

- **Route** (`routes/*.php`): hanya mendaftarkan URL, middleware, dan controller. Tanpa closure berisi logika bisnis.
- **Form Request** (`app/Http/Requests/`): validasi input dipisah dari controller.
- **Controller** (`app/Http/Controllers/`): tipis; menerima request tervalidasi, memanggil Service atau Model, lalu mengembalikan `view()` atau `redirect()`.
- **Service** (`app/Services/`): logika bisnis kompleks (booking, pembayaran, ulasan, kompresi gambar).
- **Model** (`app/Models/`): `$fillable`, `$casts`, dan relasi Eloquent. Efek samping lintas-jalur (mis. mengirim invoice) ditaruh di Observer (`app/Observers/`).
- **Mail dan Notification** (`app/Mail/`, `app/Notifications/`): email dikirim lewat antrean (`ShouldQueue`).

Peta folder dan cara menambah menu admin: [`docs/STRUCTURE.md`](docs/STRUCTURE.md).

---

## 4. Konvensi Penamaan

| Elemen | Format | Contoh |
|---|---|---|
| Class / Model / Controller | `PascalCase` | `BookingService`, `VenueController` |
| Method dan variabel | `camelCase` | `checkAvailability()`, `$totalAmount` |
| Konstanta | `UPPER_SNAKE_CASE` | `STATUS_CONFIRMED` |
| Tabel dan kolom DB | `snake_case` | `booking_date`, `price_per_hour` |
| Nama route | `dot.case` | `venues.index`, `admin.bookings.index` |
| Folder view Blade | `kebab-case` | `resources/views/admin/venues/index.blade.php` |

---

## 5. Standar UI dan Blade

- Wajib memakai layout bersama: `layouts.app` (publik), `layouts.admin` (admin), `layouts.guest` (login/daftar). Jangan membuat tag `<html>` baru di halaman fitur.
- Wajib memakai token Tailwind proyek, bukan warna hex langsung (`resources/css/theme.css` dan `tokens.css`; mendukung mode gelap): `bg-brand`, `bg-surface`, `bg-canvas`, `border-line`, `text-ink`, `text-muted`, dan komponen `.card`, `.btn`, `.input`, `.badge`, `.data-table`, ikon `<x-icon name="..." />`.
- Font, tema, dan favicon hanya diatur di `resources/views/partials/head.blade.php`.
- Menu admin hanya didefinisikan di `config/admin_menu.php`.
- Panduan lengkap: [`docs/DESIGN-SYSTEM.md`](docs/DESIGN-SYSTEM.md).
- Setiap halaman baru harus tampil benar di mode terang dan gelap serta di layar ponsel.

---

## 6. Database dan Keamanan

- Gunakan Eloquent atau Query Builder; hindari `DB::raw` kecuali benar-benar perlu.
- Cegah N+1 query dengan eager loading (`Venue::with('courts')`).
- **Jangan mengubah migration lama** yang sudah di-merge ke `main`. Buat migration baru.
- **Jangan commit** `.env`, API key, password, atau data pribadi pelanggan. Pemindaian rahasia (gitleaks) berjalan di CI.
- Validasi unggahan file (tipe dan ukuran) dan proses lewat `ImageCompressionService` bila berupa gambar.
- Endpoint publik yang menerima aksi tulis memakai CSRF dan pembatasan laju (`throttle`).
- Jangan menaruh kredensial pembayaran atau email di kode; gunakan `config()` dan `.env`.

---

## 7. Alur Git dan Pull Request

Branch utama: `main` (production) dan `staging` (pengujian). Keduanya dideploy otomatis saat ada push.

1. Buat branch dari `staging` terbaru dengan format `nama/tipe/deskripsi`:
   ```bash
   git fetch origin
   git checkout -b nama/feature/tambah-filter-venue origin/staging
   ```
   Tipe branch: `feature/`, `fix/` atau `bugfix/`, `hotfix/`, `chore/`, `docs/`, `release/`.
2. Gunakan **Conventional Commits** dalam Bahasa Indonesia:
   - `feat(modul): ...` fitur baru
   - `fix(modul): ...` perbaikan bug
   - `refactor(modul): ...` perapian tanpa mengubah perilaku
   - `docs`, `test`, `chore`, `style` sesuai kebutuhan
3. Sebelum push, jalankan pemeriksaan lokal:
   ```bash
   ./vendor/bin/pint --dirty
   php artisan test
   npm run build
   ```
4. Buka Pull Request ke **`staging`**, isi templat PR, dan uji di [staging](https://stagging.venyou.or.id).
5. Setelah lolos uji, rilis dilakukan lewat Pull Request `staging` → `main`. PR ke `main` wajib lolos CI (tes, Pint, build, dan pemindaian keamanan).
6. **Dilarang push langsung ke `main`.** Perubahan masuk lewat Pull Request.

---

## 8. Menulis Tes

- Tambahkan tes `Feature` untuk setiap alur baru dan `Unit` untuk logika terisolasi. Tes memakai SQLite di memori (lihat `phpunit.xml`).
- Perbaikan bug sebaiknya disertai tes yang gagal sebelum perbaikan.
- Jangan memanggil layanan eksternal di tes; gunakan `Http::fake()`, `Mail::fake()`, atau `Notification::fake()`.

---

## 9. Dokumentasi

Perbarui dokumen yang terdampak dalam PR yang sama: [`README.md`](README.md), [`docs/menu/`](docs/menu/README.md), [`docs/MAIL.md`](docs/MAIL.md), dan [`CHANGELOG.md`](CHANGELOG.md). Tangkapan layar pada README diambil dari data contoh dalam **mode terang**.
