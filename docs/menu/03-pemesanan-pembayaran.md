# Pemesanan dan Pembayaran

Alur dari memilih jam sampai pesanan lunas dan siap dipakai di venue.

## Akses
| Langkah | URL | Siapa |
|---|---|---|
| Checkout | `GET /booking/checkout` | Semua (tamu boleh) |
| Buat pesanan | `POST /booking` | Semua, maks. 10 permintaan/menit |
| Status pesanan | `GET /booking/{kode}` | Hanya lewat tautan bertanda tangan (signed URL) |
| Batalkan | `POST /booking/{kode}/cancel` | Tautan bertanda tangan |
| Mulai bayar | `POST /payment/{kode}/create` | Tautan bertanda tangan |
| Webhook gateway | `POST /payment/webhook` | Server VINSIA Pay, diverifikasi tanda tangan |

## Alur
1. Pengunjung memilih jam di halaman detail venue, lalu masuk ke **checkout** dan mengisi nama, nomor WhatsApp, email, catatan, dan persetujuan syarat.
2. Sistem mengecek ulang slot di dalam transaksi database yang mengunci baris lapangan, lalu membuat pesanan berstatus **Menunggu Pembayaran**. Slot ditahan 30 menit.
3. Halaman status menampilkan hitung mundur, rincian, tombol **Bayar Sekarang**, dan tombol batal.
4. Tombol bayar membuat transaksi di VINSIA Pay (Midtrans Snap) dan membuka popup pembayaran (virtual account, QRIS, e-wallet).
5. VINSIA Pay mengirim webhook bertanda tangan. Bila valid dan nominalnya sesuai, pesanan menjadi **Terkonfirmasi**.
6. Di venue, petugas melakukan check-in dari menu Reservasi admin. Setelah jam main berakhir, status otomatis menjadi **Selesai**.

## Status pesanan
| Status | Arti |
|---|---|
| pending | Menunggu pembayaran, slot ditahan |
| confirmed | Lunas, siap main |
| checked | Sudah check-in di venue |
| completed | Jam main sudah berakhir |
| cancelled | Dibatalkan pemesan, admin, atau otomatis karena lewat batas bayar |

## Aturan
- Satu nomor WhatsApp/email maksimal 3 pesanan menunggu bayar sekaligus (`MAX_PENDING_PER_CUSTOMER`).
- Pesanan yang tidak dibayar dalam 30 menit dibatalkan otomatis oleh penjadwal `bookings:expire-pending` (tiap 5 menit; butuh cron `schedule:run` di server).
- Webhook wajib tanda tangan V2 (HMAC-SHA256 dengan Client Secret dan timestamp maksimal 5 menit). Kiriman ganda diabaikan.
- Pembayaran yang masuk setelah batas waktu hanya mengonfirmasi pesanan bila slotnya masih kosong; selain itu ditandai perlu refund di Activity Log.
- Tamu tidak perlu akun. Bila tautan status hilang, tamu cukup menyebut nama atau nomor HP ke petugas; petugas mencarinya lewat modal scan di menu Reservasi.
- Pemesan yang sedang login otomatis mendapat pesanannya di riwayat Profil.
- Saat pesanan menjadi `confirmed`, **email Invoice dan E-Tiket** dikirim otomatis ke email pemesan, sekali per pesanan (penanda `bookings.invoice_sent_at`), lewat antrean. Berlaku untuk jalur webhook, sinkronisasi status, maupun konfirmasi admin. Email memuat rincian pesanan dan tautan tiket bertanda tangan.
- Pembayaran dengan `fraud_status` `deny` dianggap gagal dan `challenge` tidak dilunasi sampai ditinjau.

## File terkait
- Controller: `app/Http/Controllers/BookingController.php`, `app/Http/Controllers/PaymentController.php`
- Service: `app/Services/BookingService.php`, `app/Services/VinsiaPayService.php`
- Request: `app/Http/Requests/CheckoutRequest.php`, `StoreBookingRequest.php`
- Email: `app/Mail/BookingInvoiceMail.php`, `app/Observers/BookingObserver.php`, `resources/views/emails/booking-invoice.blade.php` (panduan: `docs/MAIL.md`)
- Command: `app/Console/Commands/ExpirePendingBookingsCommand.php`
- Konfigurasi: `config/venyou.php`, `config/vinsiapay.php`
- View: `resources/views/booking/checkout.blade.php`, `booking/show.blade.php`
- Script: `resources/js/modules/countdown.js`

## Pengujian
- `tests/Feature/BookingFlowTest.php`, `PaymentTest.php`, `BookingPaymentCheckinEndToEndTest.php`, `SecurityHardeningTest.php``SecurityHardeningTest.php`, `BookingInvoiceTest.php`
