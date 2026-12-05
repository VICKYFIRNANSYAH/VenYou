# VenYou — Venue For You
### **Platform Reservasi Venue & Lapangan Olahraga Online**

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.0-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-6.0-646CFF?logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-263%20passed-success)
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

Dibangun dengan arsitektur **Laravel 13**, antarmuka terkurasi **Tailwind CSS**, dan alur pemrosesan pesanan berbasis *Service Pattern*, VenYou menghadirkan pengalaman sewa instan mulai dari pencarian jadwal waktu nyata (*real-time*), sistem penguncian slot otomatis anti-bentrok, penerbitan E-Tiket ber-QR code dinamis, hingga panel kontrol manajemen operasional staf/admin yang lengkap.

---

## Tautan Lingkungan & Akses Cepat

| Lingkungan | URL Akses | Keterangan |
|---|---|---|
| **Production** | [https://venyou.or.id](https://venyou.or.id) | Server produksi aktif (otomatis dideploy via push ke `main`) |
| **Staging** | [https://stagging.venyou.or.id](https://stagging.venyou.or.id) | Server pengujian dan integrasi fitur baru |

---

## Pratinjau Antarmuka

### 1. Beranda (Landing Page & Pencarian Cepat)
Halaman muka publik yang menyajikan hero visual modern, form pencarian pintar (*olahraga, lokasi, tanggal, jam mulai, dan durasi*), statistik ringkas platform, kurasi venue terpopuler, serta panduan alur reservasi.

<p align="center">
  <img
    src="./docs/preview/preview_beranda.png"
    alt="VenYou — Halaman Beranda Utama"
    width="840"
    style="border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);"
  />
</p>

### 2. Katalog Venue & Filter Interaktif
Katalog penjelajahan seluruh fasilitas olahraga dengan filter dinamis instan tanpa reload, kartu venue yang memuat tarif per jam, ulasan rating, fasilitas lapangan, badge ketersediaan, dan navigasi langsung ke jadwal.

<p align="center">
  <img
    src="./docs/preview/preview_katalog.png"
    alt="VenYou — Katalog & Filter Venue Olahraga"
    width="840"
    style="border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);"
  />
</p>

### 3. Alur Pemesanan & Matriks Jadwal Slot Lapangan
Halaman detail venue yang menampilkan galeri foto, aturan tempat, peta lokasi, ulasan pengguna, serta matriks ketersediaan jam main per lapangan secara real-time lengkap dengan sistem penguncian slot otomatis (*slot holding* 30 menit).

<p align="center">
  <img
    src="./docs/preview/preview_pemesanan.png"
    alt="VenYou — Matriks Jadwal & Pemesanan Slot Lapangan"
    width="840"
    style="border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);"
  />
</p>

### 4. Panel Administrasi & Pengelolaan Operasional
Panel terproteksi RBAC untuk staf dan pengelola venue: memantau reservasi, verifikasi pembayaran, manajemen inventaris lapangan, rekapitulasi data pelanggan, dan kotak pesan masuk lengkap dengan seleksi massal (*bulk actions*).

<p align="center">
  <img
    src="./docs/preview/preview_admin_table.png"
    alt="VenYou — Panel Administrasi & Operasional"
    width="840"
    style="border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);"
  />
</p>

### 5. Dialog Detail Interaktif (Portal-Style Modal)
Tampilan dialog modal responsif bergaya portal dengan pemisahan 2 kolom kontak dan metadata, pembacaan pesan yang terstruktur, status audit, serta pintasan tindak lanjut cepat langsung ke nomor WhatsApp dan email pelanggan.

<p align="center">
  <img
    src="./docs/preview/preview_admin_modal.png"
    alt="VenYou — Dialog Detail Interaktif Portal Style"
    width="580"
    style="border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);"
  />
</p>

### 6. Audit Kinerja & Kecepatan Mobile (PageSpeed Insights 90+)
Hasil pengujian performa Google PageSpeed Insights pada perangkat seluler (mobile) yang mencatat performa optimal 90+ berkat kompresi format WebP, caching browser jangka panjang, dan optimasi CSS non-blocking.

<p align="center">
  <img
    src="./docs/preview/preview_pagespeed.png"
    alt="VenYou — Hasil Audit PageSpeed Insights Mobile 90+"
    width="680"
    style="border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);"
  />
</p>

---

## Fitur Unggulan

### 1. Katalog & Pencarian Multi-Kriteria
- **Filter Cerdas**: Pengguna dapat mencari lapangan berdasarkan nama venue, kota/wilayah (Surabaya), tanggal main, cabang olahraga (*Futsal, Badminton, Basket*), dan durasi bermain (1 hingga 4 jam).
- **Jadwal Real-Time**: Matriks ketersediaan slot jam main ditampilkan secara dinamis dengan penanda status kosong, dipesan, maupun sedang berlangsung.

### 2. Sistem Penguncian Slot Anti-Bentrok (Race-Condition Safe)
- **Automatic Slot Holding**: Saat pengguna memilih jam dan masuk ke tahap reservasi, sistem secara otomatis mengunci slot tersebut selama 30 menit (`booking_hold_minutes`) guna mencegah pengguna lain mengambil jam yang sama secara bersamaan.
- **Auto-Release Scheduler**: Perintah bawaan `php artisan bookings:expire-pending` yang dijalankan oleh cron scheduler setiap menit akan secara otomatis membatalkan pesanan yang melewati batas waktu pembayaran dan mengembalikan ketersediaan slot ke publik.
- **Anti-Hoarding Protection**: Pembatasan maksimal transaksi tertunda (*pending*) per nomor WhatsApp/email untuk mencegah penimbunan slot sepihak.

### 3. Alur Pembayaran & E-Tiket Digital
- **Pembayaran via VINSIA Pay**: Popup pembayaran (Snap) dengan QRIS, Virtual Account (BCA, BNI, BRI, Mandiri, Permata, CIMB), dan Indomaret. Tersedia lingkungan **sandbox** (staging) dan **production**.
- **Penjaga Lingkungan Kredensial**: Kunci sandbox tidak bisa dipakai di production dan sebaliknya; ketidaksesuaian `APP_ENV` dengan `VINSIA_PAY_ENV` memblokir pemanggilan gateway dan webhook.
- **Verifikasi Webhook Bersignature**: Webhook diverifikasi dengan HMAC-SHA256 (V2: `timestamp.body` dengan Client Secret) serta batas umur timestamp untuk mencegah manipulasi dan replay.
- **E-Tiket Ber-QR Code Dinamis**: Setiap pesanan yang terkonfirmasi menerbitkan kode booking alfanumerik unik dan QR Code dinamis yang memuat payload terverifikasi untuk proses *check-in* di pintu masuk venue.

### 4. Scanner QR Code Terintegrasi
- **Kamera Scanner Bawaan**: Panel staf/admin dilengkapi pemindai kamera QR interaktif berbasis HTML5 untuk memvalidasi tiket pemain secara langsung di lokasi.
- **Pencegahan Tiket Ganda**: Sistem secara otomatis menandai tiket yang telah dipakai (*checked-in*) dan memblokir upaya scan ulang pada tiket yang sama.

### 5. Akun, Login Google & Ulasan Venue
- **Masuk/Daftar dengan Google (OAuth 2.0)**: Hanya email Google terverifikasi yang diterima; akun lama dengan email sama otomatis ditautkan.
- **Rating & Ulasan**: Pelanggan dapat menilai venue (1-5 bintang) dan menulis ulasan **setelah booking selesai**, satu ulasan per booking. Rating venue dihitung ulang otomatis dan admin dapat memoderasi ulasan.

### 6. Optimasi Media Otomatis
- **Kompresi Saat Unggah**: Foto venue dan foto profil dikoreksi orientasinya (EXIF), dibersihkan metadatanya, dikecilkan, diubah ke **WebP**, dan dibuatkan thumbnail. Foto profil dipotong persegi 400px.
- **Galeri Foto Multi-File**: Admin mengunggah beberapa foto sekaligus per venue (maks. 12 foto), lengkap dengan keterangan, pengaturan urutan, dan hapus. File dan thumbnail ikut terhapus saat foto atau venue dihapus.
- **Perintah `media:optimize`**: Mengoptimasi file lama yang sudah terunggah (mode simulasi secara default, `--force` untuk menerapkan).

### 7. Panel Administrasi Komprehensif (RBAC)
- **Role & Permission Granular**: Pengaturan hak akses staf bertingkat (*Admin*, *Operator*, *Viewer*) menggunakan model permission granular (`booking-list`, `venue-edit`, `message-delete`, `report-export`, dll.).
- **Manajemen Venue & Lapangan**: Pembuatan profil venue, pengelolaan beberapa lapangan (*courts*) dalam satu venue, penetapan tarif per jam, koordinat peta lokasi, dan galeri foto multi-file yang dikompres otomatis.
- **Kotak Pesan Kontak**: Pengelolaan pesan kontak masuk dengan penyaringan status (*Semua*, *Belum Dibaca*, *Sudah Dibaca*), penandaan otomatis saat dibuka, dan fitur aksi massal (*bulk action*).
- **Audit Trail (Activity Log)**: Pencatatan otomatis riwayat aktivitas administratif krusial (pembatalan booking, pembaruan venue, perubahan role) lengkap dengan pencatat waktu dan pengguna penanggung jawab.
- **Laporan & Ekspor CSV**: Rekapitulasi transaksi dan pendapatan berkala yang dapat diekspor langsung ke spreadsheet, dilengkapi pembersihan karakter formula (*CSV injection protection*).

### 8. Performa, Keamanan & Aksesibilitas Web
- **Optimasi Mobile Core Web Vitals**: LCP (*Largest Contentful Paint*) di bawah 2.5 detik dengan *preload tag*, kompresi format WebP (penghematan aset > 90%), dan *browser caching* 1 tahun melalui konfigurasi `.htaccess`.
- **Standar Aksesibilitas (WCAG AA)**: Seluruh kontrol formulir terikat dengan atribut label & aria yang valid, serta rasio kontras warna teks di atas 4.5:1.
- **Keamanan Berlapis**: Proteksi bawaan terhadap SQL Injection melalui Eloquent ORM, pencegahan Cross-Site Scripting (XSS), token CSRF pada seluruh transaksi POST/PATCH/DELETE, serta validasi hak akses middleware `auth` dan `role`.

---

## Struktur Proyek

```
VenYou/
├── app/
│   ├── Console/Commands/       # Perintah terjadwal (bookings:expire-pending, media:optimize, bersihkan chatbot)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controller panel admin (Booking, Venue, Message, User, Report)
│   │   │   ├── Auth/           # Controller autentikasi (Login, Register, Logout, Google OAuth)
│   │   │   └── ...             # Controller publik (Catalog, Booking, Contact, FAQ)
│   │   ├── Middleware/         # Filter otentikasi, otorisasi RBAC, & proteksi sesi
│   │   └── Requests/           # Validasi formulir HTTP request
│   ├── Models/                 # Eloquent ORM (Booking, Venue, VenuePhoto, VenueReview, Court, Role, User)
│   ├── Services/               # Logika bisnis terisolasi (Booking, VinsiaPay, Review, ImageCompression, VenueCatalog)
│   └── Support/                # Helper pemformatan mata uang, tanggal, & utilitas
├── config/                     # Konfigurasi sistem (venyou.php, database, cache, auth)
├── database/
│   ├── factories/              # Factory data dummy untuk testing
│   ├── migrations/             # Skema tabel database MySQL
│   └── seeders/                # Data awal venue, lapangan, dan konfigurasi role
├── docs/                       # Dokumentasi arsitektur, pedoman kontribusi, & pratinjau visual
│   ├── menu/                   # Dokumentasi tiap menu (publik & admin)
│   ├── preview/                # Tangkapan layar antarmuka untuk dokumentasi
│   ├── DESIGN-SYSTEM.md        # Panduan token warna, tipografi, & komponen
│   └── STRUCTURE.md            # Konvensi modul dan penambahan menu admin
├── public/
│   ├── images/                 # Aset grafis resmi (logo, hero slider WebP, foto venue)
│   └── .htaccess               # Aturan rewrite server & caching aset statis
├── resources/
│   ├── css/                    # Tailwind CSS 4 & styling kustom
│   ├── js/                     # Skrip interaktif (scanner QR, modul notifikasi toast, slider)
│   └── views/                  # Template Blade (layout publik, panel admin, komponen)
├── routes/
│   ├── admin.php               # Rute panel administrasi terproteksi RBAC
│   ├── auth.php                # Rute alur masuk & pendaftaran akun
│   └── web.php                 # Rute utama katalog publik & reservasi
└── tests/
    ├── Feature/                # Pengujian alur sistem (Admin, Booking, Security, Venue, Catalog)
    └── Unit/                   # Pengujian logika unit terisolasi
```

---

## Persyaratan Sistem

- **PHP**: Versi **8.3** atau lebih baru (dibutuhkan Laravel 13)
- **Composer**: Versi **2.6+**
- **Node.js**: Versi **20.x LTS** atau lebih baru & **NPM**
- **Database**: **MySQL 8.0+** atau **MariaDB 10.4+**
- **Ekstensi PHP Wajib**:
  - `pdo_mysql`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `gd`, `fileinfo`

---

## Panduan Instalasi & Menjalankan Proyek

### 1. Kloning Repositori

```bash
git clone https://github.com/VICKYFIRNANSYAH/VenYou.git
cd VenYou
```

### 2. Pasang Dependensi Backend & Frontend

```bash
# Pasang paket PHP via Composer
composer install

# Pasang dependensi JavaScript & CSS
npm install
```

### 3. Konfigurasi Lingkungan (.env)

Salin template konfigurasi `.env.example` ke file `.env` baru:

```bash
cp .env.example .env
```

Buka file `.env` dan sesuaikan koneksi database MySQL lokal Anda:

```env
APP_NAME=VenYou
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=venyou
DB_USERNAME=root
DB_PASSWORD=

# Konfigurasi Fitur VenYou
VENYOU_DEMO_DATA=false
BOOKING_HOLD_MINUTES=30
BOOKING_WINDOW_DAYS=7
VENYOU_WHATSAPP_NUMBER=6285936577552
VENYOU_WHATSAPP_DISPLAY="+62 859-3657-7552"
VENYOU_WHATSAPP_URL="https://wa.me/6285936577552"

# Pembayaran VINSIA Pay (sandbox untuk lokal/staging, production hanya di server produksi)
VINSIA_PAY_ENV=sandbox
VINSIA_PAY_CLIENT_KEY=
VINSIA_PAY_SERVER_KEY=
VINSIA_PAY_CLIENT_SECRET=
VINSIA_PAY_WEBHOOK_URL=http://localhost:8000/payment/webhook

# Login Google (opsional)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

> Daftar lengkap variabel ada di `.env.example`. Jangan memakai kunci production di lingkungan lokal atau staging, dan jangan pernah commit file `.env`.

### 4. Generate Kunci Enkripsi & Migrasi Database

Pastikan basis data dengan nama `venyou` telah dibuat di MySQL, lalu jalankan:

```bash
# Generate application key
php artisan key:generate

# Migrasi tabel dan isi data awal venue & role
php artisan migrate --seed
```

### 5. Kompilasi Aset Frontend

```bash
# Untuk mode pengembangan (hot reload):
npm run dev

# Atau kompilasi produksi siap pakai:
npm run build
```

### 6. Jalankan Server Lokal

```bash
php artisan serve
```

Aplikasi siap diakses melalui peramban di alamat: **`http://localhost:8000`**

---

## Akun Pengguna Bawaan (Default Credentials)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat menggunakan akun bawaan berikut untuk menguji sistem. Kata sandi dapat diubah lewat `SEED_DEFAULT_PASSWORD` di `.env`; seeder akun ini otomatis dilewati di `APP_ENV=production`:

| Peran (Role) | Email | Kata Sandi | Akses Utama |
|---|---|---|---|
| **Super Admin** | `admin@venyou.id` | `password` | Akses penuh dashboard `/admin`, pengaturan role, kotak pesan, & laporan |
| **Customer / User** | `customer@venyou.id` | `password` | Pemesanan venue publik, histori reservasi, & E-Tiket profil |

---

## Login dengan Google (OAuth 2.0)

Tombol **Masuk/Daftar dengan Google** muncul otomatis bila `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` terisi di `.env`.

1. Buka Google Cloud Console → APIs & Services → Credentials → *Create OAuth client ID* (Web application).
2. Isi **Authorized redirect URI** persis `{APP_URL}/auth/google/callback` (satu URI per lingkungan: `http://localhost:8000`, `https://stagging.venyou.or.id`, dan `https://venyou.or.id`).
3. Salin Client ID dan Client Secret ke `.env`, lalu `php artisan config:clear`.

Aturan: hanya email Google yang terverifikasi yang diterima; akun baru otomatis berperan *customer*; akun lama dengan email sama ditautkan (kata sandi akun yang emailnya belum terverifikasi dibuang demi keamanan); akun nonaktif ditolak.

---

## Pengujian & Jaminan Kualitas (QA)

Aplikasi ini dilengkapi dengan suite pengujian otomatis komprehensif yang memvalidasi integritas logika bisnis, izin otorisasi, keamanan webhook, dan konsistensi status transaksi:

```bash
# Menjalankan seluruh rangkaian tes otomatis (263 tests, 1216 assertions)
php artisan test

# Menjalankan standarisasi gaya kode PHP (PSR-12 / Laravel Preset)
composer pint --dirty
```

---

## Kredit & Referensi

| Aset / Pustaka | Sumber / Keterangan |
|---|---|
| **Framework Utama** | [Laravel 13](https://laravel.com/) |
| **Login Sosial** | [Laravel Socialite](https://laravel.com/docs/socialite) (Google OAuth 2.0) |
| **Gateway Pembayaran** | [VINSIA Pay](https://pay.vinsia.web.id/) |
| **CSS Framework** | [Tailwind CSS 4](https://tailwindcss.com/) |
| **Bundler & Build Tool** | [Vite](https://vitejs.dev/) |
| **Ikon Antarmuka** | [Lucide Icons](https://lucide.dev/) |
| **Logo UNESA** | [Universitas Negeri Surabaya](https://www.unesa.ac.id/) (Aset resmi lokal `docs/preview/logo_unesa.png`) |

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
- **Website / Portofolio**: —

---

> Dibuat untuk pemenuhan tugas Project Akhir mata kuliah **Pemrograman Berbasis Platform (PBP)**<br />
> Universitas Negeri Surabaya.
