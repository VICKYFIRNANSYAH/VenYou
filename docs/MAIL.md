# Email VenYou (Lupa Password & Invoice)

Dua email transaksional, keduanya dikirim lewat **antrean** (`QUEUE_CONNECTION=database`), jadi worker harus berjalan.

| Email | Pemicu | Catatan |
|---|---|---|
| Atur ulang kata sandi | `POST /lupa-password` | Respons selalu sama (tidak membocorkan apakah email terdaftar). Akun nonaktif tidak dikirimi. Tautan berlaku sesuai `auth.passwords.users.expire`, sekali pakai, dan semua sesi lama akun dicabut setelah reset. |
| Invoice & E-Tiket | Status booking menjadi `confirmed` | Dikirim sekali per booking (penanda `bookings.invoice_sent_at`), ke `customer_email`. Berisi tautan E-Tiket bertanda tangan (signed URL). |

## Konfigurasi `.env`

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_SCHEME=null            # STARTTLS pada 587; isi "smtps" untuk 465
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS="noreply@venyou.or.id"   # staging: noreply@stagging.venyou.or.id
MAIL_FROM_NAME="VenYou"
VENYOU_SUPPORT_EMAIL=                       # opsional, jadi Reply-To
```

Setelah mengubah `.env` di server: `php artisan config:cache` lalu `php artisan queue:restart`.

## Pengiriman ke inbox (bukan spam)

Port 25 keluar diblokir di server, gunakan SMTP relay lewat port 587/465 (Gmail app password atau layanan transaksional seperti Brevo/Resend). Agar tidak masuk spam, tambahkan di DNS `venyou.or.id`:

- **SPF**: sertakan penyedia relay, mis. `v=spf1 include:<penyedia> ~all`
- **DKIM**: kunci yang diberikan penyedia (CNAME/TXT)
- **DMARC**: `_dmarc` TXT `v=DMARC1; p=none; rua=mailto:<alamat>` (naikkan ke `quarantine` setelah stabil)

Jika memakai Gmail, `MAIL_FROM_ADDRESS` akan ditulis ulang Gmail ke akun pengirim kecuali alias "Send mail as" sudah ditambahkan.

## Uji manual

```
php artisan tinker --execute="Mail::raw('tes', fn(\$m)=>\$m->to('alamat@anda')->subject('Tes VenYou'));"
```
