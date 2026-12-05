# VenYou — Venue For You
### **Platform Reservasi Venue & Lapangan Olahraga Online**

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.0-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-6.0-646CFF?logo=vite&logoColor=white)
![Status](https://img.shields.io/badge/Status-Active%20%7C%20Production-success)

<p align="center">
  <a href="https://www.unesa.ac.id/" title="Universitas Negeri Surabaya">
    <img
      src="./docs/preview/logo_unesa.png"
      alt="Logo Universitas Negeri Surabaya (UNESA)"
      width="130"
    />
  </a>
</p>

<p align="center">
  <strong>Pemrograman Berbasis Platform — Project Akhir</strong><br />
  <a href="https://www.unesa.ac.id/">Universitas Negeri Surabaya (UNESA)</a>
</p>

---

**VenYou** adalah platform reservasi dan penyewaan venue olahraga (*futsal, badminton, basket, mini soccer*) modern, transparan, dan terpercaya. Platform ini dirancang untuk mengatasi permasalahan pencatatan jadwal manual di buku konvensional yang rentan terhadap jadwal ganda (*double booking*), keterlambatan rekonsiliasi pembayaran, serta proses verifikasi tiket yang memakan waktu.

Dibangun dengan arsitektur **Laravel 12**, antarmuka terkurasi **Tailwind CSS**, dan alur pemrosesan pesanan berbasis *Service Pattern*, VenYou menghadirkan pengalaman sewa instan mulai dari pencarian jadwal waktu nyata (*real-time*), sistem penguncian slot otomatis anti-bentrok, penerbitan E-Tiket ber-QR code dinamis, hingga panel kontrol manajemen operasional staf/admin yang lengkap.

---

## Tautan Lingkungan & Akses Cepat

| Lingkungan | URL Akses | Keterangan |
|---|---|---|
| **Production** | [https://venyou.codea25.my.id](https://venyou.codea25.my.id) | Server produksi aktif (otomatis dideploy via push ke `main`) |
| **Staging** | [https://stagging-venyou.codea25.my.id](https://stagging-venyou.codea25.my.id) | Server pengujian dan integrasi fitur baru |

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
- **Multi-Metode Pembayaran**: Mendukung pembayaran simulasi instan serta integrasi gateway pembayaran (QRIS / Midtrans).
- **Verifikasi Webhook Bersignature**: Webhook pembayaran diamankan dengan verifikasi tanda tangan kriptografi (`signature_key`) untuk mencegah manipulasi status transaksi.
- **E-Tiket Ber-QR Code Dinamis**: Setiap pesanan yang terkonfirmasi menerbitkan kode booking alfanumerik unik dan QR Code dinamis yang memuat payload terverifikasi untuk proses *check-in* di pintu masuk venue.

### 4. Scanner QR Code Terintegrasi
- **Kamera Scanner Bawaan**: Panel staf/admin dilengkapi pemindai kamera QR interaktif berbasis HTML5 untuk memvalidasi tiket pemain secara langsung di lokasi.
- **Pencegahan Tiket Ganda**: Sistem secara otomatis menandai tiket yang telah dipakai (*checked-in*) dan memblokir upaya scan ulang pada tiket yang sama.

### 5. Panel Administrasi Komprehensif (RBAC)
- **Role & Permission Granular**: Pengaturan hak akses staf bertingkat (*Admin*, *Operator*, *Viewer*) menggunakan model permission granular (`booking-list`, `venue-edit`, `message-delete`, `report-export`, dll.).
- **Manajemen Venue & Lapangan**: Pembuatan profil venue, pengelolaan beberapa lapangan (*courts*) dalam satu venue, penetapan tarif per jam, koordinat peta lokasi, dan unggah galeri foto dengan *client-side crop*.
- **Kotak Pesan Kontak**: Pengelolaan pesan kontak masuk dengan penyaringan status (*Semua*, *Belum Dibaca*, *Sudah Dibaca*), penandaan otomatis saat dibuka, dan fitur aksi massal (*bulk action*).
- **Audit Trail (Activity Log)**: Pencatatan otomatis riwayat aktivitas administratif krusial (pembatalan booking, pembaruan venue, perubahan role) lengkap dengan pencatat waktu dan pengguna penanggung jawab.
- **Laporan & Ekspor CSV**: Rekapitulasi transaksi dan pendapatan berkala yang dapat diekspor langsung ke spreadsheet, dilengkapi pembersihan karakter formula (*CSV injection protection*).

### 6. Performa, Keamanan & Aksesibilitas Web
- **Optimasi Mobile Core Web Vitals**: LCP (*Largest Contentful Paint*) di bawah 2.5 detik dengan *preload tag*, kompresi format WebP (penghematan aset > 90%), dan *browser caching* 1 tahun melalui konfigurasi `.htaccess`.
- **Standar Aksesibilitas (WCAG AA)**: Seluruh kontrol formulir terikat dengan atribut label & aria yang valid, serta rasio kontras warna teks di atas 4.5:1.
- **Keamanan Berlapis**: Proteksi bawaan terhadap SQL Injection melalui Eloquent ORM, pencegahan Cross-Site Scripting (XSS), token CSRF pada seluruh transaksi POST/PATCH/DELETE, serta validasi hak akses middleware `auth` dan `role`.

---

## Struktur Proyek

```
VenYou/
├── app/
│   ├── Console/Commands/       # Scheduler perintah (mis. release pending booking)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controller panel admin (Booking, Venue, Message, User, Report)
│   │   │   ├── Auth/           # Controller autentikasi (Login, Register, Logout)
│   │   │   └── ...             # Controller publik (Catalog, Booking, Contact, FAQ)
│   │   ├── Middleware/         # Filter otentikasi, otorisasi RBAC, & proteksi sesi
│   │   └── Requests/           # Validasi formulir HTTP request
│   ├── Models/                 # Eloquent ORM (Booking, Venue, Court, ContactMessage, Role, User)
│   ├── Services/               # Logika bisnis terisolasi (BookingService, PaymentService)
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

- **PHP**: Versi **8.2** atau **8.3** (Disarankan 8.3)
- **Composer**: Versi **2.6+**
- **Node.js**: Versi **18.x** atau **20.x LTS** & **NPM**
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
```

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
2. Isi **Authorized redirect URI** persis `{APP_URL}/auth/google/callback` (satu URI per lingkungan: lokal, staging, production).
3. Salin Client ID dan Client Secret ke `.env`, lalu `php artisan config:clear`.

Aturan: hanya email Google yang terverifikasi yang diterima; akun baru otomatis berperan *customer*; akun lama dengan email sama ditautkan (kata sandi akun yang emailnya belum terverifikasi dibuang demi keamanan); akun nonaktif ditolak.

---

## Pengujian & Jaminan Kualitas (QA)

Aplikasi ini dilengkapi dengan suite pengujian otomatis komprehensif yang memvalidasi integritas logika bisnis, izin otorisasi, keamanan webhook, dan konsistensi status transaksi:

```bash
# Menjalankan seluruh rangkaian tes otomatis (179 tests, 805 assertions)
php artisan test

# Menjalankan standarisasi gaya kode PHP (PSR-12 / Laravel Preset)
composer pint --dirty
```

---

## Kredit & Referensi

| Aset / Pustaka | Sumber / Keterangan |
|---|---|
| **Framework Utama** | [Laravel 12](https://laravel.com/) |
| **CSS Framework** | [Tailwind CSS 4](https://tailwindcss.com/) |
| **Bundler & Build Tool** | [Vite](https://vitejs.dev/) |
| **Ikon Antarmuka** | [Lucide Icons](https://lucide.dev/) |
| **Logo UNESA** | [Universitas Negeri Surabaya](https://www.unesa.ac.id/) (Aset resmi lokal `docs/preview/logo_unesa.png`) |

---

## Tim Pengembang & Penulis

Proyek ini dikembangkan oleh tim mahasiswa **S1 Teknik Informatika — Universitas Negeri Surabaya (UNESA)**:

| No | Nama Anggota | Peran / Kontribusi | Akun GitHub | Tautan Tambahan |
|:--:|---|---|---|---|
| 1 | **Muhammad Vicky Firnansyah** | Fullstack & Lead Developer | [@VICKYFIRNANSYAH](https://github.com/VICKYFIRNANSYAH) | [firnansyah.web.id](https://www.firnansyah.web.id) |
| 2 | **Ahmad Syaifulloh** | Developer | [@el-mas-dev](https://github.com/el-mas-dev) | — |
| 3 | **Aldio** | Developer | — | — |
| 4 | **Wahyu** | Developer | — | — |

<br />

### Profil Rincian Anggota

**Muhammad Vicky Firnansyah**
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025
- **Institusi**: Universitas Negeri Surabaya (UNESA)
- **GitHub**: [@VICKYFIRNANSYAH](https://github.com/VICKYFIRNANSYAH)
- **Website / Portofolio**: [firnansyah.web.id](https://www.firnansyah.web.id)

**Ahmad Syaifulloh**
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025
- **Institusi**: Universitas Negeri Surabaya (UNESA)
- **GitHub**: [@el-mas-dev](https://github.com/el-mas-dev)
- **Website / Portofolio**: —

**Aldio**
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025
- **Institusi**: Universitas Negeri Surabaya (UNESA)
- **GitHub**: —
- **Website / Portofolio**: —

**Wahyu**
- **Program Studi**: S1 Teknik Informatika — Angkatan 2025
- **Institusi**: Universitas Negeri Surabaya (UNESA)
- **GitHub**: —
- **Website / Portofolio**: —

---

> Dibuat untuk pemenuhan tugas Project Akhir mata kuliah **Pemrograman Berbasis Platform (PBP)** — Universitas Negeri Surabaya.
