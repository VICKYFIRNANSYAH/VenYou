Pembayaran berhasil, {{ $booking->customer_name }}!

Invoice VenYou
Kode booking : {{ $booking->code }}
Venue        : {{ $venue?->name ?? '-' }}
Lapangan     : {{ $court?->name ?? '-' }}
Tanggal      : {{ $dateLabel }}
Jam main     : {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)
Metode bayar : {{ $paymentLabel }}
Total dibayar: Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}

Lihat E-Tiket dan QR Code:
{{ $ticketUrl }}

Tunjukkan QR Code kepada petugas venue saat check-in. Datang 10-15 menit sebelum jam main.

Salam, Tim VenYou

@if (app()->environment('production') && config('vinsiapay.environment') === 'sandbox')
Simulasi: tidak ada uang yang ditagih dan pesanan tidak diteruskan ke venue.
@endif
