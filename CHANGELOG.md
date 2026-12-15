# Catatan Perubahan

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id-ID/1.1.0/). Entri terbaru di paling atas.

## [Belum Dirilis]

### Ditambahkan
- Alur lupa dan atur ulang kata sandi lewat email (respons generik, sekali pakai, sesi lama dicabut).
- Email invoice dan E-Tiket otomatis saat pembayaran terkonfirmasi (sekali per pesanan, via antrean).
- Dokumentasi: `docs/MAIL.md`, `CONTRIBUTING.md`, `SECURITY.md`, `CODE_OF_CONDUCT.md`, dan tangkapan layar README mode terang.

### Diubah
- Tombol Asisten VenYou hanya tampil di beranda supaya tidak menutupi tombol Hapus dan Lanjut di detail venue.
- Pembayaran dengan `fraud_status` `deny` dianggap gagal dan `challenge` tidak dilunasi; pengiriman webhook ganda dicatat di log.

## 2026-12 — Galeri, Laravel 13, dan Domain Baru

### Ditambahkan
- Galeri foto multi-file per venue (maks. 12) dengan kompresi otomatis, keterangan, urutan, dan hapus.
- Login dan daftar dengan akun Google (OAuth 2.0).
- Rating dan ulasan venue setelah booking selesai, dengan moderasi admin.
- Optimasi unggahan gambar ke WebP dengan thumbnail dan perintah `media:optimize`.
- VenYou Asistance (chatbot) dengan lokasi terdekat dan arahan ke pemesanan.

### Diubah
- Framework ditingkatkan ke Laravel 13.
- Domain berpindah ke `venyou.or.id` (production) dan `stagging.venyou.or.id` (staging); domain lama dialihkan 301.
- Navbar tamu di ponsel dirapikan agar logo tidak tertutup.

### Keamanan
- Penjaga lingkungan kredensial VINSIA Pay (sandbox vs production).
- Webhook VINSIA Pay mewajibkan tanda tangan V2 bertimestamp.
- Riwayat pesanan memakai tautan bertanda tangan.
- Pembaruan dependensi (Laravel, Symfony) untuk menutup advisory keamanan.

## 2026-11 — Fondasi Platform

### Ditambahkan
- Landing page, katalog venue, detail venue, dan jadwal slot per jam.
- Sistem booking dengan penguncian slot, batas waktu bayar, dan pembatalan otomatis.
- Integrasi pembayaran VINSIA Pay (Snap, webhook, sinkronisasi status) dan E-Tiket ber-QR dengan pemindai check-in.
- Autentikasi (daftar, masuk dengan email atau username), profil dengan foto, dan dashboard customer.
- Panel admin: overview, reservasi, venue dan lapangan, customer, kotak pesan, accounting, laporan dan ekspor XLSX/CSV, activity log, peran dan izin, notifikasi.
- Halaman kontak, FAQ, serta syarat dan ketentuan.
- Design system, komponen Blade, mode gelap, dan CI/CD (CI, Security, Quality, deploy otomatis).

### Keamanan
- Penutupan celah pada webhook, login, izin admin, dan alur pembayaran.
