<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur ulang kata sandi</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                <tr>
                    <td style="background:#0b1b3a;padding:22px 28px;">
                        <span style="font-size:22px;font-weight:800;color:#ffffff;letter-spacing:-0.3px;">Ven<span style="color:#60a5fa;">You</span></span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px;">
                        <h1 style="margin:0 0 6px;font-size:20px;line-height:1.3;">Atur ulang kata sandi</h1>
                        <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">Halo, {{ $name }}. Kami menerima permintaan untuk mengatur ulang kata sandi akun VenYou kamu. Klik tombol di bawah untuk membuat kata sandi baru.</p>

                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 20px;">
                            <tr>
                                <td style="background:#2563eb;border-radius:10px;">
                                    <a href="{{ $url }}" style="display:inline-block;padding:12px 22px;font-size:14px;font-weight:700;color:#ffffff;text-decoration:none;">Atur Ulang Kata Sandi</a>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0 0 8px;font-size:13px;line-height:1.6;color:#475569;">Tautan berlaku {{ $minutes }} menit dan hanya bisa dipakai sekali.</p>
                        <p style="margin:0 0 20px;font-size:13px;line-height:1.6;color:#475569;">Tidak merasa meminta ini? Abaikan saja email ini, kata sandi kamu tidak akan berubah.</p>

                        <p style="margin:0;padding-top:16px;border-top:1px solid #e2e8f0;font-size:12px;line-height:1.6;color:#64748b;">Jika tombol tidak berfungsi, salin tautan ini ke browser:<br><a href="{{ $url }}" style="color:#2563eb;word-break:break-all;">{{ $url }}</a></p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#f8fafc;padding:16px 28px;text-align:center;font-size:12px;color:#94a3b8;">© {{ date('Y') }} VenYou — Venue For You</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
