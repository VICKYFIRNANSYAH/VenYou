# Admin: Reservasi dan Tiket

Memantau semua pesanan, memverifikasi tiket, dan melakukan check-in di venue.

## Akses dan izin
| Aksi | Endpoint | Izin |
|---|---|---|
| Lihat daftar | `GET /admin/reservasi` | `booking-list` |
| Scan / cari tiket | `POST /admin/reservasi/scan` | `booking-checkin` |
| Ubah status satu pesanan | `PATCH /admin/reservasi/{id}/status` | check-in: `booking-checkin`, selesai: `booking-edit`, batal: `booking-cancel`, konfirmasi lunas: `payment-verify` |
| Aksi massal | `POST /admin/reservasi/bulk-action` | sesuai aksi (check-in, selesai, batal) |

## Fitur
- Kartu ringkasan: total pesanan, terkonfirmasi, sudah check-in, jadwal hari ini.
- Tabel dengan pencarian (kode, nama, email, HP), filter venue, status, dan tanggal, tanpa memuat ulang halaman. Kolom bisa diurutkan.
- **Modal scan**: pindai QR dengan kamera, tempel link tiket, atau ketik kode, nama pemesan, atau nomor HP. Bila hasilnya lebih dari satu, tampil daftar pilihan (pesanan hari ini didahulukan).
- **Modal verifikasi**: menampilkan data pemesan dan jadwal sebelum check-in.

## Aturan
- Hanya pesanan terkonfirmasi yang bisa di-check-in. Pesanan menunggu bayar atau batal ditolak.
- Tamu tanpa akun cukup menyebut nama atau nomor HP; petugas mencarinya lewat modal scan.

## File terkait
- Controller: `app/Http/Controllers/Admin/BookingController.php`
- Service: `app/Services/BookingService.php`
- View: `resources/views/admin/bookings/index.blade.php`

## Pengujian
- `tests/Feature/Admin/AdminBookingManagementTest.php`, `tests/Feature/BookingPaymentCheckinEndToEndTest.php`
