{{-- Header email: gradasi biru VenYou + logo resmi (gambar absolut dari APP_URL). $badge opsional. --}}
<tr>
    <td bgcolor="#c2410c" style="background:#c2410c;background-image:linear-gradient(135deg,#7c2d12 0%,#ea580c 55%,#fb923c 100%);padding:24px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td width="56" valign="middle">
                    <img src="{{ asset('images/venyou-mark.png') }}" width="48" height="48" alt="VenYou" style="display:block;width:48px;height:48px;border-radius:12px;background:#ffffff;border:0;">
                </td>
                <td valign="middle" style="padding-left:12px;">
                    <div style="font-size:22px;font-weight:800;line-height:1.1;color:#ffffff;letter-spacing:-0.3px;">Ven<span style="color:#fed7aa;">You</span></div>
                    <div style="margin-top:3px;font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;color:#fed7aa;">Venue For You</div>
                </td>
                @isset($badge)
                    <td align="right" valign="middle">
                        <span style="display:inline-block;font-size:12px;font-weight:800;letter-spacing:.5px;color:#134e4a;background:#99f6e4;border-radius:999px;padding:6px 12px;">{{ $badge }}</span>
                    </td>
                @endisset
            </tr>
        </table>
    </td>
</tr>
