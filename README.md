# VenYou — Venue For You
### **Platform Reservasi Venue & Lapangan Olahraga Online**

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.3-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-6.0-646CFF?logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-PHPUnit-success)
![Status](https://img.shields.io/badge/Status-Active%20%7C%20Production-success)

<p align="center">
  <a href="https://venyou.or.id" title="VenYou — Venue For You">
    <img
      src="./public/images/venyou-mark.png"
      alt="Logo VenYou"
      width="120"
    />
  </a>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <a href="https://www.unesa.ac.id/" title="Universitas Negeri Surabaya">
    <img
      src="./docs/preview/logo_unesa.png"
      alt="Logo Universitas Negeri Surabaya (UNESA)"
      width="120"
    />
  </a>
</p>

<p align="center">
  <strong>Pemrograman Berbasis Platform — Project Akhir</strong><br />
  <a href="https://www.unesa.ac.id/">Universitas Negeri Surabaya (UNESA)</a>
</p>

---

**VenYou** adalah platform reservasi dan penyewaan venue olahraga (*futsal, badminton, basket, mini soccer*) modern, transparan, dan terpercaya. Platform ini dirancang untuk mengatasi permasalahan pencatatan jadwal manual di buku konvensional yang rentan terhadap jadwal ganda (*double booking*), keterlambatan rekonsiliasi pembayaran, serta proses verifikasi tiket yang memakan waktu.

Dibangun dengan arsitektur **Laravel 13**, antarmuka **Tailwind CSS 4**, dan alur pemrosesan pesanan berbasis *Service Pattern*, VenYou menghadirkan pengalaman sewa instan mulai dari pencarian jadwal waktu nyata (*real-time*), sistem penguncian slot otomatis anti-bentrok, penerbitan E-Tiket ber-QR code, email invoice otomatis, hingga panel kontrol operasional staf/admin yang lengkap.

---

## Daftar Isi

- [Tautan Lingkungan](#tautan-lingkungan)
- [Pratinjau Antarmuka](#pratinjau-antarmuka)
- [Fitur Unggulan](#fitur-unggulan)
- [Performa](#performa-pagespeed-insights)
- [Struktur Proyek](#struktur-proyek)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi & Menjalankan Proyek](#instalasi--menjalankan-proyek)
- [Akun Pengguna Bawaan](#akun-pengguna-bawaan)
- [Login dengan Google](#login-dengan-google-oauth-20)
- [Email (Lupa Password & Invoice)](#email-lupa-password--invoice)
- [Pengujian & Kualitas Kode](#pengujian--kualitas-kode)
- [Dokumentasi Lanjutan](#dokumentasi-lanjutan)
- [Kontribusi & Keamanan](#kontribusi--keamanan)
- [Kredit & Referensi](#kredit--referensi)
- [Tim Pengembang](#tim-pengembang--penulis)

---

## Tautan Lingkungan

| Lingkungan | URL Akses | Keterangan |
|---|---|---|
| **Production** | [https://venyou.or.id](https://venyou.or.id) | Server produksi aktif (otomatis dideploy via push ke `main`) |
| **Staging** | [https://stagging.venyou.or.id](https://stagging.venyou.or.id) | Server pengujian dan integrasi fitur baru (otomatis dideploy via push ke `staging`) |

---

## Pratinjau Antarmuka

Semua tangkapan layar diambil dari data contoh pada mode terang (*light mode*).

### 1. Beranda & Pencarian Cepat
Halaman muka publik dengan judul ringkas, form pencarian (*lokasi, tanggal, cabang olahraga, dan durasi*) beserta tombol lokasi terdekat, kurasi venue dengan rating tertinggi, serta panduan alur reservasi.

<p align="center">
  <img src="./docs/preview/preview_beranda.webp" alt="VenYou — Halaman Beranda" width="840" />
</p>

### 2. Katalog Venue & Filter Interaktif
Penjelajahan seluruh fasilitas olahraga dengan filter dinamis, kartu venue berisi tarif per jam, rating, fasilitas, dan jarak dari lokasi pengguna.

<p align="center">
  <img src="./docs/preview/preview_katalog.webp" alt="VenYou — Katalog dan Filter Venue" width="840" />
</p>

### 3. Jadwal Lapangan & Pemilihan Slot
Matriks ketersediaan jam main per lapangan secara langsung. Pengguna memilih jam mulai dan jam selesai (maksimal 4 jam), total biaya terhitung otomatis.

<p align="center">
  <img src="./docs/preview/preview_jadwal.webp" alt="VenYou — Jadwal Lapangan dan Pemilihan Slot" width="840" />
</p>

### 4. Data Pemesan & Pembayaran
Langkah pengisian data pemesan dengan ringkasan pesanan. Slot ditahan 30 menit sambil menunggu pembayaran lewat VINSIA Pay.

<p align="center">
  <img src="./docs/preview/preview_checkout.webp" alt="VenYou — Data Pemesan dan Ringkasan Pesanan" width="840" />
</p>

### 5. E-Tiket Ber-QR Code
Setelah pembayaran lunas, pesanan menerbitkan E-Tiket dengan kode booking dan QR Code untuk *check-in* di venue.

<p align="center">
  <img src="./docs/preview/preview_etiket.webp" alt="VenYou — E-Tiket dengan QR Code" width="840" />
</p>

### 6. Reservasi & Tiket (Admin)
Panel terproteksi RBAC untuk memantau reservasi, status pembayaran dan kehadiran, filter, serta pemindaian QR.

<p align="center">
  <img src="./docs/preview/preview_admin_reservasi.webp" alt="VenYou — Panel Admin Reservasi" width="840" />
</p>

### 7. Venue, Lapangan & Galeri Foto (Admin)
Pengelolaan venue dan lapangan beserta tarif, jam operasional, dan fasilitas. Galeri foto mendukung unggah banyak file sekaligus, keterangan, pengaturan urutan, dan kompresi otomatis.

<p align="center">
  <img src="./docs/preview/preview_admin_venue.webp" alt="VenYou — Admin Venue dan Lapangan" width="840" />
</p>

<p align="center">
  <img src="./docs/preview/preview_admin_galeri.webp" alt="VenYou — Galeri Foto Venue" width="840" />
</p>

### 8. Kotak Pesan (Admin)
Pesan dari formulir kontak dengan penandaan baca otomatis dan pintasan balasan lewat WhatsApp atau email.

<p align="center">
  <img src="./docs/preview/preview_admin_pesan.webp" alt="VenYou — Detail Pesan Masuk" width="840" />
</p>

### 9. Accounting (Admin)
Buku transaksi berisi pemasukan, pengeluaran, saldo bersih, dan pembayaran yang menunggu verifikasi, dengan ekspor ke spreadsheet.

<p align="center">
  <img src="./docs/preview/preview_admin_accounting.webp" alt="VenYou — Accounting" width="840" />
</p>

### 10. Email Transaksional
Invoice & E-Tiket dikirim otomatis saat pembayaran terkonfirmasi, dan tautan atur ulang kata sandi dikirim pada alur lupa password.

<p align="center">
  <img src="./docs/preview/preview_email_invoice.webp" alt="VenYou — Email Invoice dan E-Tiket" width="380" />
  &nbsp;&nbsp;
  <img src="./docs/preview/preview_email_reset.webp" alt="VenYou — Email Atur Ulang Kata Sandi" width="380" />
</p>

### 11. Tampilan Seluler
Antarmuka responsif untuk layar ponsel.

<p align="center">
  <img src="./docs/preview/preview_mobile_beranda.webp" alt="VenYou — Tampilan Seluler" width="260" />
</p>

---

## Fitur Unggulan

### 1. Katalog & Pencarian Multi-Kriteria
- **Filter Cerdas**: Cari berdasarkan nama venue, kota/wilayah, tanggal main, cabang olahraga (*Futsal, Badminton, Basket, Mini Soccer*), dan durasi bermain (1 hingga 4 jam).
- **Venue Terdekat**: Tombol *Terdekat* memakai lokasi perangkat (dengan izin) untuk mengurutkan venue berdasarkan jarak.
- **Jadwal Real-Time**: Matriks ketersediaan slot jam main dengan penanda kosong, penuh, dan lewat/tutup.

### 2. Penguncian Slot Anti-Bentrok
- **Slot Holding**: Slot dikunci selama 30 menit (`BOOKING_HOLD_MINUTES`) sejak pesanan dibuat agar tidak diambil pengguna lain.
- **Auto-Release**: Perintah `php artisan bookings:expire-pending` (dijalankan scheduler) membatalkan pesanan yang melewati batas waktu pembayaran dan mengembalikan slot.
- **Anti-Hoarding**: Jumlah pesanan tertunda per nomor WhatsApp/email dibatasi.
- **Aman terhadap Race Condition**: Pembuatan pesanan memakai penguncian baris database.

### 3. Pembayaran & E-Tiket
- **VINSIA Pay**: Popup pembayaran (Snap) dengan QRIS, Virtual Account (BCA, BNI, BRI, Mandiri, Permata, CIMB), dan Indomaret. Tersedia lingkungan **sandbox** (staging) dan **production**.
- **Penjaga Lingkungan Kredensial**: Kunci sandbox tidak bisa dipakai di production dan sebaliknya; ketidaksesuaian `APP_ENV` dengan `VINSIA_PAY_ENV` memblokir pemanggilan gateway dan webhook.
- **Webhook Bersignature**: Diverifikasi dengan HMAC-SHA256 (V2: `timestamp.body` dengan Client Secret), batas umur timestamp untuk mencegah *replay*, pengecekan nominal, dan penolakan pengiriman ganda.
- **E-Tiket Ber-QR Code**: Setiap pesanan lunas menerbitkan kode booking unik dan QR Code untuk *check-in*. Halaman tiket diakses lewat tautan bertanda tangan (*signed URL*).

### 4. Scanner QR Code
- **Kamera Scanner Bawaan**: Panel admin memiliki pemindai QR berbasis HTML5 untuk memvalidasi tiket di lokasi.
- **Pencegahan Tiket Ganda**: Tiket yang sudah dipakai (*checked-in*) ditandai dan scan ulang diblokir.

### 5. Akun, Login Google & Ulasan
- **Masuk/Daftar dengan Google (OAuth 2.0)**: Hanya email Google terverifikasi yang diterima; akun lama dengan email sama otomatis ditautkan.
- **Lupa Password**: Tautan atur ulang dikirim lewat email, berlaku terbatas dan sekali pakai; semua sesi lama dicabut setelah kata sandi diganti.
- **Rating & Ulasan**: Pelanggan menilai venue (1–5 bintang) setelah booking selesai, satu ulasan per booking, dengan moderasi admin.

### 6. Email Transaksional
- **Invoice & E-Tiket** dikirim sekali per pesanan saat pembayaran terkonfirmasi (dari jalur webhook, sinkronisasi status, maupun admin).
- **Antrean**: Seluruh email dikirim lewat *queue* sehingga tidak memperlambat respons.
- **Penyedia SMTP** dapat diganti lewat `.env`; panduan ada di [`docs/MAIL.md`](docs/MAIL.md).

### 7. Optimasi Media Otomatis
- **Kompresi Saat Unggah**: Foto venue dan foto profil dikoreksi orientasinya (EXIF), dibersihkan metadatanya, dikecilkan, diubah ke **WebP**, dan dibuatkan thumbnail.
- **Galeri Foto Multi-File**: Admin mengunggah beberapa foto sekaligus per venue (maks. 12 foto) dengan keterangan, urutan, dan hapus.
- **Perintah `media:optimize`**: Mengoptimasi file lama (mode simulasi secara default, `--force` untuk menerapkan).

### 8. Asisten Chatbot
- **Asisten VenYou**: Asisten percakapan yang membantu mencari venue, jadwal, dan lokasi terdekat, serta mengarahkan ke pemesanan.

### 9. Panel Administrasi (RBAC)
- **Role & Permission Granular**: Hak akses bertingkat (*Admin*, *Operator*, *Viewer*) dengan permission seperti `booking-list`, `venue-edit`, `message-delete`, `report-export`.
- **Manajemen Venue & Lapangan**: Profil venue, banyak lapangan per venue, tarif per jam, koordinat peta, dan galeri foto.
- **Kotak Pesan**: Penyaringan status, penandaan otomatis saat dibuka, dan aksi massal.
- **Audit Trail (Activity Log)**: Riwayat aktivitas administratif lengkap dengan waktu dan pengguna.
- **Laporan & Ekspor**: Rekap transaksi dan pendapatan yang dapat diekspor (CSV/XLSX) dengan perlindungan *CSV injection*.

### 10. Keamanan & Aksesibilitas
- Proteksi SQL Injection lewat Eloquent, pencegahan XSS, token CSRF pada seluruh transaksi, serta middleware `auth` dan `role`.
- Header keamanan (HSTS, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`) dan pembatasan laju (*rate limit*) pada login serta lupa password.
- Kontrol formulir memakai label dan atribut ARIA yang valid.

---

## Performa (PageSpeed Insights)

Diukur pada domain production `https://venyou.or.id` lewat [PageSpeed Insights](https://pagespeed.web.dev/) (profil seluler), 15 Desember 2026.

| Halaman | Performa | Aksesibilitas | Praktik Terbaik | SEO |
|---|:-:|:-:|:-:|:-:|
| Beranda | 100 | 96 | 100 | 100 |
| Katalog venue | 100 | 94 | 100 | 100 |
| Detail venue | 100 | 97 | 100 | 100 |
| Kontak | 100 | 96 | 100 | 100 |
| FAQ | 100 | 91 | 100 | 100 |
| Masuk | 100 | 96 | 100 | 100 |

---

## Struktur Proyek

```
VenYou/
├── app/
│   ├── Console/Commands/       # Perintah terjadwal (bookings:expire-pending, media:optimize, bersihkan chatbot)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controller panel admin
│   │   │   ├── Auth/           # Login, register, logout, lupa/atur ulang password, Google OAuth
│   │   │   └── ...             # Controller publik (katalog, booking, kontak, FAQ, pembayaran)
│   │   ├── Middleware/         # Otentikasi, otorisasi RBAC, header keamanan
│   │   └── Requests/           # Validasi formulir
│   ├── Mail/                   # Mailable (BookingInvoiceMail)
│   ├── Models/                 # Eloquent (Booking, Venue, VenuePhoto, VenueReview, Court, Payment, Role, User, ...)
│   ├── Notifications/          # Notifikasi (ResetPasswordNotification)
│   ├── Observers/              # Observer model (BookingObserver: kirim invoice sekali)
│   ├── Services/               # Logika bisnis (Booking, VinsiaPay, Review, ImageCompression, VenueCatalog, Chatbot)
│   └── Support/                # Helper format, pembaca pin Google Maps, data demo
├── config/                     # Konfigurasi (venyou.php, admin_menu.php, auth, cache, mail)
├── database/
│   ├── factories/              # Factory data uji
│   ├── migrations/             # Skema tabel
│   └── seeders/                # Peran, akun bawaan, dan data venue
├── docs/                       # Dokumentasi (lihat bagian Dokumentasi Lanjutan)
│   ├── menu/                   # Dokumentasi tiap menu (publik & admin)
│   └── preview/                # Tangkapan layar untuk README
├── public/images/              # Logo dan aset grafis venue
├── resources/
│   ├── css/                    # Tailwind CSS 4 dan token desain
│   ├── js/                     # Skrip interaktif (scanner QR, toast, slider, chatbot)
│   └── views/                  # Template Blade (layout, halaman, email, komponen)
├── routes/                     # web.php, admin.php, auth.php
└── tests/
    ├── Feature/                # Pengujian alur sistem
    └── Unit/                   # Pengujian unit
```

---

## Persyaratan Sistem

- **PHP**: 8.3 atau lebih baru
- **Composer**: 2.6+
- **Node.js**: 20.x LTS atau lebih baru dan NPM
- **Database**: MySQL 8.0+ atau MariaDB 10.4+
- **Ekstensi PHP**: `pdo_mysql`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `gd`, `fileinfo`

---

## Instalasi & Menjalankan Proyek

### 1. Kloning Repositori

```bash
git clone https://github.com/VICKYFIRNANSYAH/VenYou.git
cd VenYou
```

### 2. Pasang Dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan

```bash
cp .env.example .env
```

Sesuaikan nilai penting berikut di `.env`:

```env
APP_NAME=VenYou
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=venyou
DB_USERNAME=root
DB_PASSWORD=

# Fitur VenYou
VENYOU_DEMO_DATA=false
BOOKING_HOLD_MINUTES=30
BOOKING_WINDOW_DAYS=7

# Pembayaran VINSIA Pay (sandbox untuk lokal/staging)
VINSIA_PAY_ENV=sandbox
VINSIA_PAY_CLIENT_KEY=
VINSIA_PAY_SERVER_KEY=
VINSIA_PAY_CLIENT_SECRET=
VINSIA_PAY_WEBHOOK_URL=http://localhost:8000/payment/webhook

# Login Google (opsional)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

# Email (lokal cukup "log"; lihat docs/MAIL.md untuk SMTP)
MAIL_MAILER=log
```

> Daftar lengkap variabel ada di `.env.example`. Jangan memakai kunci production di lingkungan lokal atau staging, dan jangan pernah mengunggah file `.env`.

### 4. Kunci Aplikasi & Database

Buat database `venyou` di MySQL, lalu:

```bash
php artisan key:generate
php artisan migrate --seed
```

### 5. Aset Frontend

```bash
npm run dev      # pengembangan (hot reload)
npm run build    # produksi
```

### 6. Jalankan Aplikasi

```bash
php artisan serve
```

Email dan beberapa tugas lain berjalan lewat antrean, jadi jalankan pekerja di terminal terpisah:

```bash
php artisan queue:work
```

Aplikasi dapat dibuka di **`http://localhost:8000`**.

---

## Akun Pengguna Bawaan

Setelah `php artisan migrate --seed`, akun berikut tersedia untuk pengujian. Kata sandi dapat diubah lewat `SEED_DEFAULT_PASSWORD` di `.env`; seeder akun ini dilewati otomatis saat `APP_ENV=production`.

| Peran | Email | Kata Sandi | Akses Utama |
|---|---|---|---|
| **Super Admin** | `admin@venyou.id` | `password` | Dashboard `/admin`, pengaturan role, kotak pesan, laporan |
| **Customer** | `customer@venyou.id` | `password` | Pemesanan venue, riwayat reservasi, E-Tiket |

---

## Login dengan Google (OAuth 2.0)

Tombol **Masuk/Daftar dengan Google** muncul otomatis bila `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` terisi.

1. Buka Google Cloud Console → APIs & Services → Credentials → *Create OAuth client ID* (Web application).
2. Isi **Authorized redirect URI** persis `{APP_URL}/auth/google/callback` (satu per lingkungan: `http://localhost:8000`, `https://stagging.venyou.or.id`, `https://venyou.or.id`).
3. Salin Client ID dan Client Secret ke `.env`, lalu jalankan `php artisan config:clear`.

Aturan: hanya email Google terverifikasi yang diterima; akun baru berperan *customer*; akun lama dengan email sama ditautkan; akun nonaktif ditolak.

---

## Email (Lupa Password & Invoice)

Dua email transaksional dikirim lewat antrean:

| Email | Pemicu |
|---|---|
| Atur ulang kata sandi | Pengguna mengisi formulir *Lupa kata sandi* |
| Invoice & E-Tiket | Pesanan terkonfirmasi (pembayaran lunas), dikirim sekali per pesanan |

Untuk pengembangan lokal biarkan `MAIL_MAILER=log` agar isi email tertulis di `storage/logs`. Konfigurasi SMTP, DNS (SPF, DKIM, DMARC), dan cara uji kirim ada di [`docs/MAIL.md`](docs/MAIL.md).

---

## Pengujian & Kualitas Kode

```bash
php artisan test          # seluruh tes otomatis (PHPUnit)
composer pint --dirty     # gaya kode (Laravel Pint)
npm run build             # pastikan aset terkompilasi
```

Setiap Pull Request ke `main` menjalankan CI (tes, Pint, build) serta pemindaian keamanan (audit dependensi dan deteksi rahasia).

---

## Dokumentasi Lanjutan

| Dokumen | Isi |
|---|---|
| [`CONTRIBUTING.md`](CONTRIBUTING.md) | Standar engineering, alur Git, dan Pull Request |
| [`SECURITY.md`](SECURITY.md) | Kebijakan pelaporan celah keamanan |
| [`CODE_OF_CONDUCT.md`](CODE_OF_CONDUCT.md) | Tata perilaku kolaborasi |
| [`CHANGELOG.md`](CHANGELOG.md) | Riwayat perubahan |
| [`docs/STRUCTURE.md`](docs/STRUCTURE.md) | Peta folder dan cara menambah menu admin |
| [`docs/DESIGN-SYSTEM.md`](docs/DESIGN-SYSTEM.md) | Token warna, tipografi, dan komponen |
| [`docs/MAIL.md`](docs/MAIL.md) | Konfigurasi dan operasional email |
| [`docs/DOMAIN-MIGRASI.md`](docs/DOMAIN-MIGRASI.md) | Catatan perpindahan domain |
| [`docs/menu/`](docs/menu/README.md) | Dokumentasi setiap menu publik dan admin |

---

## Kontribusi & Keamanan

Kontribusi disambut. Baca [`CONTRIBUTING.md`](CONTRIBUTING.md) sebelum membuka Pull Request. Untuk melaporkan celah keamanan, ikuti [`SECURITY.md`](SECURITY.md) dan jangan membuka isu publik.

---

## Kredit & Referensi

| Aset / Pustaka | Sumber / Keterangan |
|---|---|
| **Framework Utama** | [Laravel 13](https://laravel.com/) |
| **Login Sosial** | [Laravel Socialite](https://laravel.com/docs/socialite) (Google OAuth 2.0) |
| **Gateway Pembayaran** | [VINSIA Pay](https://pay.vinsia.web.id/) |
| **Layanan Email** | [Resend](https://resend.com/) (SMTP) |
| **CSS Framework** | [Tailwind CSS 4](https://tailwindcss.com/) |
| **Bundler** | [Vite](https://vitejs.dev/) |
| **Ikon Antarmuka** | [Lucide Icons](https://lucide.dev/) |
| **Logo UNESA** | [Universitas Negeri Surabaya](https://www.unesa.ac.id/) (aset lokal `docs/preview/logo_unesa.png`) |

---

## Tim Pengembang & Penulis

Proyek ini dikembangkan oleh tim mahasiswa **S1 Teknik Informatika — Universitas Negeri Surabaya (UNESA)**:

| | Nama Anggota | Peran | Akun GitHub | Profil & Tautan |
|:--:|---|---|---|---|
| <a href="https://github.com/VICKYFIRNANSYAH"><img src="https://github.com/VICKYFIRNANSYAH.png?size=72" width="56" alt="Foto profil GitHub Muhammad Vicky Firnansyah" /></a> | **Muhammad Vicky Firnansyah** | Fullstack Developer | [@VICKYFIRNANSYAH](https://github.com/VICKYFIRNANSYAH) | [Profil GitHub](https://github.com/VICKYFIRNANSYAH) · [firnansyah.web.id](https://www.firnansyah.web.id) |
| <a href="https://github.com/el-mas-dev"><img src="https://github.com/el-mas-dev.png?size=72" width="56" alt="Foto profil GitHub Ahmad Syaifulloh" /></a> | **Ahmad Syaifulloh** | Fullstack Developer | [@el-mas-dev](https://github.com/el-mas-dev) | [Profil GitHub](https://github.com/el-mas-dev) · [el-mas.web.id](https://el-mas.web.id/) |
| <a href="https://github.com/aldiokhasy"><img src="https://github.com/aldiokhasy.png?size=72" width="56" alt="Foto profil GitHub Aldio" /></a> | **Aldio** | Fullstack Developer | [@aldiokhasy](https://github.com/aldiokhasy) | [Profil GitHub](https://github.com/aldiokhasy) |
| <a href="https://github.com/24wahyus-creator"><img src="https://github.com/24wahyus-creator.png?size=72" width="56" alt="Foto profil GitHub Wahyu" /></a> | **Wahyu** | Fullstack Developer | [@24wahyus-creator](https://github.com/24wahyus-creator) | [Profil GitHub](https://github.com/24wahyus-creator) |

<br />

### Profil Rincian Anggota

**Muhammad Vicky Firnansyah**
- **Peran**: Fullstack Developer
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025, Universitas Negeri Surabaya (UNESA)
- **GitHub**: [@VICKYFIRNANSYAH](https://github.com/VICKYFIRNANSYAH)
- **Website / Portofolio**: [firnansyah.web.id](https://www.firnansyah.web.id)

**Ahmad Syaifulloh**
- **Peran**: Fullstack Developer
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025, Universitas Negeri Surabaya (UNESA)
- **GitHub**: [@el-mas-dev](https://github.com/el-mas-dev)
- **Website / Portofolio**: [el-mas.web.id](https://el-mas.web.id/)

**Aldio**
- **Peran**: Fullstack Developer
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025, Universitas Negeri Surabaya (UNESA)
- **GitHub**: [@aldiokhasy](https://github.com/aldiokhasy)
- **Website / Portofolio**: —

**Wahyu**
- **Peran**: Fullstack Developer
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025, Universitas Negeri Surabaya (UNESA)
- **GitHub**: [@24wahyus-creator](https://github.com/24wahyus-creator)
- **Website / Portofolio**: [www.linkedin.com/in/wahyusetya/](https://www.linkedin.com/in/wahyusetya/)

---

> Dibuat untuk pemenuhan tugas Project Akhir mata kuliah **Pemrograman Berbasis Platform (PBP)**<br />
> Universitas Negeri Surabaya.
