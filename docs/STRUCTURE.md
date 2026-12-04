# Struktur Folder VenYou

Prinsip: **satu menu = satu controller + satu folder view + satu blok route**, sehingga tiap PIC modul bekerja di berkasnya sendiri dan jarang bentrok saat merge.

## Peta cepat: "mau ubah X, buka di mana?"

| Mau ubah… | Buka |
|---|---|
| Menu sidebar admin (tambah/hapus/urutan) | `config/admin_menu.php` |
| URL & nama route admin | `routes/admin.php` (satu blok per menu) |
| Logika halaman sebuah menu | `app/Http/Controllers/Admin/<Menu>Controller.php` |
| Tampilan halaman sebuah menu | `resources/views/admin/<menu>/index.blade.php` |
| Rangka admin (sidebar, topbar) | `resources/views/admin/partials/` + `resources/views/layouts/admin.blade.php` |
| `<head>`, font, tema, favicon | `resources/views/partials/head.blade.php` |
| Warna, font, animasi | `resources/css/theme.css` + `tokens.css` (lihat `docs/DESIGN-SYSTEM.md`) |
| Gaya komponen (tombol, kartu, tabel) | `resources/css/components.css` |
| Perilaku JavaScript | `resources/js/modules/*.js` |
| Format Rp/angka | `app/Support/Format.php` |
| Data contoh pratinjau | `app/Support/Demo/DemoData.php` (`VENYOU_DEMO_DATA=true`) |

## Pohon folder (bagian yang dikembangkan tim)

```text
app/
├── Http/Controllers/
│   ├── Controller.php
│   └── Admin/
│       ├── DashboardController.php       # Overview
│       ├── BookingController.php         # Reservasi
│       ├── VenueController.php           # Venue & Lapangan
│       ├── CustomerController.php        # Customer
│       ├── AccountingController.php      # Accounting › Ringkasan
│       ├── PaymentController.php         # Accounting › Verifikasi Pembayaran
│       ├── ReportController.php          # Accounting › Laporan Transaksi
│       ├── ActivityLogController.php     # Activity Log
│       └── Settings/
│           ├── ProfileController.php     # Pengaturan › Profil
│           ├── UserController.php        # Pengaturan › Pengguna
│           └── RoleController.php        # Pengaturan › Peran & Akses
├── Models/                               # User · Venue · Court · Booking
├── Services/
│   ├── BookingService.php                # ketersediaan slot, buat/batalkan booking (anti dobel-pesan)
│   ├── VenueCatalogService.php           # pencarian & filter katalog
│   └── Admin/DashboardService.php        # logika bisnis Overview (CONTRIBUTING §2)
└── Support/
    ├── Format.php                        # helper format tampilan
    └── Demo/DemoData.php                 # data contoh (hanya lokal)

config/
├── admin_menu.php                        # satu-satunya definisi menu admin
├── venyou.php                            # flag aplikasi (demo_data)
└── log-viewer.php                        # /admin/log-viewer (khusus developer)

routes/
├── web.php                               # route publik
└── admin.php                             # semua route /admin/*

resources/
├── css/
│   ├── app.css                           # pintu masuk: hanya @import
│   ├── theme.css                         # token -> Tailwind (@theme)
│   ├── tokens.css                        # nilai warna terang/gelap + reset
│   ├── components.css                    # .card .btn .input .badge .data-table ...
│   ├── admin.css                         # layout sidebar/konten admin
│   └── utilities.css                     # .stagger .tabular .bg-brand-gradient
├── js/
│   ├── app.js                            # pintu masuk: font + impor modul
│   └── modules/
│       ├── theme.js                      # mode terang/gelap
│       ├── admin-shell.js                # sidebar, dropdown, pintasan keyboard
│       ├── table-filter.js               # pencarian, filter, & urutan tabel
│       ├── landing.js                    # scroll halus, animasi reveal, menu mobile
│       ├── auto-submit.js                # filter katalog terkirim otomatis
│       ├── countdown.js                  # hitung mundur batas bayar
│       ├── timetable.js                  # jadwal & pemilihan rentang jam
│       ├── gallery.js                    # galeri foto venue
│       ├── notify.js                     # toast & dialog konfirmasi
│       └── chatbot.js                    # asisten chatbot (pengguna login)
└── views/
    ├── layouts/        app · admin · guest
    ├── partials/       head · navbar · alerts          (dipakai semua layout)
    ├── components/     icon · brand-logo · theme-toggle
    │   ├── admin/      page-header · empty-state · status · toolbar
    │   └── chart/      area · donut · spark
    ├── admin/
    │   ├── partials/   sidebar · topbar
    │   ├── dashboard/  index
    │   ├── bookings/   index
    │   ├── venues/     index
    │   ├── customers/  index
    │   ├── accounting/ index
    │   ├── payments/   index
    │   ├── reports/    index
    │   ├── activity-logs/ index
    │   └── settings/   profile · users · roles · _tabs
    └── welcome.blade.php

tests/Feature/Admin/    DashboardTest · PagesTest · LogViewerTest
docs/                   DESIGN-SYSTEM.md · STRUCTURE.md
```

## Kepemilikan modul (sesuai `CONTRIBUTING.md`)

| Controller | Modul / PIC |
|---|---|
| `DashboardController`, `Settings/*`, `CustomerController` | Auth, Role & Profil (Orang 1) |
| `VenueController` | Master Data Venue & Lapangan (Orang 2) |
| `BookingController` | Reservasi & Jadwal (Orang 3) |
| `PaymentController`, `AccountingController`, `ReportController` | Pembayaran, Tiket & Laporan (Orang 4) |
| `ActivityLogController` | Belum ada PIC |

## Menambah menu baru (4 langkah)

1. Buat `app/Http/Controllers/Admin/<Menu>Controller.php`.
2. Buat view `resources/views/admin/<menu>/index.blade.php` (`@extends('layouts.admin')`).
3. Tambah route di `routes/admin.php` dengan nama `admin.<menu>.index`.
4. Tambah item di `config/admin_menu.php`, lalu tambah satu baris di `tests/Feature/Admin/PagesTest.php`.

> Controller yang ada sekarang adalah **kerangka sementara** (membaca `DemoData::preview(...)`). PIC modul mengganti isinya dengan logika asli; route dan menu tidak perlu diubah.
