<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $booking->code }}</title>
</head>
<body style="margin:0;padding:0;background:#f7f5f2;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1c1917;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f5f2;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e5e0da;">
                @include('emails._header', ['badge' => 'LUNAS'])
                <tr>
                    <td style="padding:28px;">
                        <h1 style="margin:0 0 6px;font-size:20px;line-height:1.3;">Pembayaran berhasil, {{ $booking->customer_name }}!</h1>
                        <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#57534e;">Terima kasih sudah memesan lewat VenYou. Berikut invoice dan detail E-Tiket kamu.</p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ed;border:1px solid #fed7aa;border-left:4px solid #ea580c;border-radius:12px;margin-bottom:20px;">
                            <tr>
                                <td style="padding:14px 18px;font-size:12px;color:#c2410c;font-weight:700;letter-spacing:1px;">KODE BOOKING</td>
                                <td align="right" style="padding:14px 18px;font-size:18px;font-weight:800;letter-spacing:1px;color:#7c2d12;">{{ $booking->code }}</td>
                            </tr>
                        </table>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.5;">
                            <tr>
                                <td style="padding:8px 0;color:#78716c;width:38%;">Venue</td>
                                <td style="padding:8px 0;font-weight:600;">{{ $venue?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:8px 0;color:#78716c;">Lapangan</td>
                                <td style="padding:8px 0;font-weight:600;">{{ $court?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:8px 0;color:#78716c;">Tanggal</td>
                                <td style="padding:8px 0;font-weight:600;">{{ $dateLabel }}</td>
                            </tr>
                            <tr>
                                <td style="padding:8px 0;color:#78716c;">Jam main</td>
                                <td style="padding:8px 0;font-weight:600;">{{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)</td>
                            </tr>
                            @if ($venue?->address)
                                <tr>
                                    <td style="padding:8px 0;color:#78716c;">Alamat</td>
                                    <td style="padding:8px 0;">{{ $venue->address }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td style="padding:8px 0;color:#78716c;">Metode bayar</td>
                                <td style="padding:8px 0;">{{ $paymentLabel }}</td>
                            </tr>
                            <tr>
                                <td style="padding:8px 0;color:#78716c;">Dibayar pada</td>
                                <td style="padding:8px 0;">{{ $paidAt->locale('id')->isoFormat('D MMM YYYY, HH:mm') }} {{ $paidAt->format('T') }}</td>
                            </tr>
                            <tr>
                                <td colspan="2" style="padding-top:10px;"><div style="border-top:1px dashed #d6d3d1;"></div></td>
                            </tr>
                            <tr>
                                <td style="padding:12px 0;font-weight:700;">Total dibayar</td>
                                <td style="padding:12px 0;font-size:18px;font-weight:800;color:#c2410c;">Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </table>

                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:8px 0 22px;">
                            <tr>
                                <td style="background:#ea580c;border-radius:10px;">
                                    <a href="{{ $ticketUrl }}" style="display:inline-block;padding:13px 24px;font-size:14px;font-weight:700;color:#ffffff;text-decoration:none;">Lihat E-Tiket &amp; QR Code</a>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0 0 6px;font-size:13px;line-height:1.6;color:#57534e;">Tunjukkan QR Code di halaman E-Tiket kepada petugas venue saat check-in. Datanglah 10–15 menit sebelum jam main.</p>
                        <p style="margin:0;font-size:13px;line-height:1.6;color:#57534e;">Simpan email ini sebagai bukti pembayaran. Ada kendala? Balas email ini atau hubungi kami lewat halaman Kontak.</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px;background:#fff7ed;border-top:1px solid #ffedd5;font-size:12px;color:#78716c;text-align:center;">
                        &copy; {{ now()->year }} VenYou — Venue For You · <a href="{{ config('app.url') }}" style="color:#ea580c;">{{ parse_url(config('app.url'), PHP_URL_HOST) }}</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@if (app()->environment('production') && config('vinsiapay.environment') === 'sandbox')
<p style="text-align:center;font-size:12px;color:#777">Simulasi: tidak ada uang yang ditagih dan pesanan tidak diteruskan ke venue.</p>
@endif
</body>
</html>
