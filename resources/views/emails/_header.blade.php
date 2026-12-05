{{-- Header email: gradasi biru VenYou + logo resmi (gambar absolut dari APP_URL). $badge opsional. --}}
<tr>
    <td bgcolor="#1d4ed8" style="background:#1d4ed8;background-image:linear-gradient(135deg,#1e3a8a 0%,#2563eb 55%,#38bdf8 100%);padding:24px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td width="56" valign="middle">
                    <img src="{{ asset('images/venyou-mark.png') }}" width="48" height="48" alt="VenYou" style="display:block;width:48px;height:48px;border-radius:12px;background:#ffffff;border:0;">
                </td>
                <td valign="middle" style="padding-left:12px;">
                    <div style="font-size:22px;font-weight:800;line-height:1.1;color:#ffffff;letter-spacing:-0.3px;">Ven<span style="color:#bae6fd;">You</span></div>
                    <div style="margin-top:3px;font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;color:#bfdbfe;">Venue For You</div>
                </td>
                @isset($badge)
                    <td align="right" valign="middle">
                        <span style="display:inline-block;font-size:12px;font-weight:800;letter-spacing:.5px;color:#14532d;background:#bbf7d0;border-radius:999px;padding:6px 12px;">{{ $badge }}</span>
                    </td>
                @endisset
            </tr>
        </table>
    </td>
</tr>
