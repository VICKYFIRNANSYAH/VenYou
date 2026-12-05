# Migrasi Domain ke `venyou.or.id`

Panduan memindahkan VenYou dari `*.codea25.my.id` ke domain `.or.id`. Prinsipnya: **domain lama tetap hidup** sampai
domain baru terbukti berfungsi, lalu domain lama dialihkan (301) ke domain baru.

| Lingkungan | Domain lama | Domain baru | Folder server |
|---|---|---|---|
| Production | `venyou.codea25.my.id` | `venyou.or.id` | `/www/wwwroot/venyou` |
| Staging | `stagging-venyou.codea25.my.id` | `stagging.venyou.or.id` | `/www/wwwroot/venyou-staging` |

## 0. Prasyarat
1. Domain `venyou.or.id` sudah aktif (verifikasi PANDI/registrar selesai).
2. Di DNS domain baru, buat record **A** ke IP server untuk `venyou.or.id`, `www.venyou.or.id`, dan `stagging.venyou.or.id`.
3. Pastikan sudah terselesaikan: `nslookup venyou.or.id` dan `nslookup stagging.venyou.or.id` menghasilkan IP server.

## 1. Sertifikat SSL (Let's Encrypt)
Lakukan per domain setelah DNS menyelesaikan (aaPanel: Website → SSL, atau certbot):

```bash
sudo certbot certonly --webroot -w /www/wwwroot/venyou/public -d venyou.or.id -d www.venyou.or.id
sudo certbot certonly --webroot -w /www/wwwroot/venyou-staging/public -d stagging.venyou.or.id
```

## 2. Nginx (tambah domain baru, jangan hapus yang lama)
Tambahkan `venyou.or.id www.venyou.or.id` ke `server_name` vhost produksi dan `stagging.venyou.or.id` ke vhost staging,
dengan `ssl_certificate` yang sesuai untuk domain baru (blok `server` terpisah untuk sertifikat berbeda).
Lalu `sudo nginx -t && sudo systemctl reload nginx`. Uji kedua domain (lama dan baru) membuka aplikasi.

## 3. `.env` server (per lingkungan)
Cadangkan dulu: `sudo cp -p .env /home/ubuntu/backup-env/<nama>.env.bak-$(date +%Y%m%d%H%M)`.

| Kunci | Production | Staging |
|---|---|---|
| `APP_URL` | `https://venyou.or.id` | `https://stagging.venyou.or.id` |
| `VINSIA_PAY_WEBHOOK_URL` | `https://venyou.or.id/payment/webhook` | `https://stagging.venyou.or.id/payment/webhook` |
| `GOOGLE_REDIRECT_URI` | `https://venyou.or.id/auth/google/callback` | `https://stagging.venyou.or.id/auth/google/callback` |
| `MAIL_FROM_ADDRESS` | `noreply@venyou.or.id` | `noreply@stagging.venyou.or.id` |

Setelah itu: `sudo -u www php artisan config:clear` (lalu `config:cache` bila sebelumnya dipakai).

## 4. Layanan eksternal (dikerjakan pemilik akun)
- **Google Cloud Console** (client production dan client staging masing-masing):
  - *Authorized redirect URIs*: **tambahkan** `https://<domain-baru>/auth/google/callback`; pertahankan yang lama sampai langkah 6.
  - *Branding → Authorized domains*: tambahkan `venyou.or.id`; homepage, kebijakan privasi, dan ketentuan layanan memakai domain baru.
- **VINSIA Pay** (dashboard → Merchant → Webhook, per merchant): ganti URL webhook ke `https://<domain-baru>/payment/webhook`.
  Client ID, Client Key, Server Key, dan Client Secret tidak berubah. Production dan staging tetap memakai kredensial yang berbeda.
- **GitHub**: periksa Secrets deploy (`*_SSH_HOST`); bila berisi nama domain lama, ganti ke IP atau domain baru.

## 5. Uji
- Buka kedua domain baru, login biasa dan login Google, buat booking uji di **staging** sampai pembayaran sandbox selesai.
- Pastikan webhook VINSIA Pay tiba di domain baru (log `laravel-*.log`, tidak ada `invalid_signature`).

## 6. Alihkan domain lama
Setelah semuanya stabil, ubah vhost domain lama menjadi `return 301 https://<domain-baru>$request_uri;`,
lalu hapus URI/URL lama di Google Console dan dashboard VINSIA Pay.

## Catatan
- `SESSION_DOMAIN=null`, jadi cookie sesi mengikuti domain yang dibuka; pengguna perlu login ulang setelah berpindah domain.
- Tautan lama yang sudah dibagikan tetap bekerja lewat pengalihan 301.
