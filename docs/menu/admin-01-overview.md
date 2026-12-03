# Admin: Overview

Ringkasan kondisi bisnis untuk pengelola, dibuka pertama kali setelah masuk.

## Akses
| | |
|---|---|
| URL | `/admin` (alias `/admin/overview`) |
| Siapa | Admin dan semua staf yang bisa masuk panel admin |

## Isi
- **Kartu KPI**: Pendapatan, Reservasi Hari Ini, Venue Aktif, Total Customer, masing-masing dengan perubahan dan grafik kecil.
- **Grafik pendapatan** per hari dan **komposisi status** reservasi.
- **Jam ramai** dan **tingkat keterisian** lapangan.
- **Reservasi terbaru**, **pembayaran tertunda**, dan **aktivitas terbaru**.
- Pilihan rentang waktu lewat parameter `range` (bawaan 30 hari).

## File terkait
- Controller: `app/Http/Controllers/Admin/DashboardController.php`
- Service: `app/Services/Admin/DashboardService.php`
- View: `resources/views/admin/dashboard/index.blade.php`, komponen `components/chart/*`

## Pengujian
- `tests/Feature/Admin/DashboardTest.php`
