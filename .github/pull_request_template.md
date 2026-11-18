## Apa yang berubah?
- ...

## Modul / PIC
- [ ] Orang 1 — Auth, Role, Profil & Dashboard
- [ ] Orang 2 — Master Data Venue & Lapangan
- [ ] Orang 3 — Reservasi, Slot Jadwal & Riwayat Booking
- [ ] Orang 4 — Pembayaran, Verifikasi Admin, Tiket & Laporan

## Checklist Standar Kode
- [ ] Sudah menjalankan `./vendor/bin/pint --dirty`
- [ ] Sudah menjalankan `php artisan test` dan semua lolos
- [ ] Sudah menjalankan `npm run build` tanpa error
- [ ] Controller tipis (validasi di FormRequest, business logic di Service)
- [ ] Tidak ada query di dalam loop (N+1) & tidak ada credential/secret hardcoded
- [ ] Tampilan Blade memakai `@extends('layouts.app' / 'layouts.admin' / 'layouts.guest')` dan token tema (`bg-brand`, `bg-surface`, `border-line`, `text-ink`, `text-muted`)

