# Kebijakan Keamanan

Keamanan data pelanggan dan integritas pembayaran adalah prioritas VenYou. Terima kasih sudah membantu menjaganya.

## Versi yang Didukung

Perbaikan keamanan diterapkan pada versi yang berjalan di **production** (`main`) dan **staging** (`staging`). Versi lain tidak didukung.

## Melaporkan Celah Keamanan

**Jangan membuka isu publik** untuk celah keamanan. Laporkan secara privat lewat salah satu cara berikut:

1. **GitHub Security Advisories**: tab *Security* → *Report a vulnerability* pada repositori ini.
2. **Email** ke kontak yang tercantum di [`public/.well-known/security.txt`](public/.well-known/security.txt) (juga tersedia di `https://venyou.or.id/.well-known/security.txt`).

Sertakan sebisa mungkin:
- ringkasan celah dan dampaknya,
- langkah untuk mereproduksi (URL, parameter, langkah-langkah),
- bukti (tangkapan layar atau log) tanpa data pribadi pihak lain,
- saran perbaikan bila ada.

## Yang Bisa Anda Harapkan

| Tahap | Target |
|---|---|
| Konfirmasi laporan diterima | 3 hari kerja |
| Penilaian awal dan tingkat keparahan | 7 hari kerja |
| Perbaikan untuk celah berdampak tinggi | secepat mungkin, sesuai kompleksitas |

Kami akan mengabari perkembangan dan menyebut pelapor pada catatan rilis bila diizinkan.

## Ruang Lingkup

Termasuk: aplikasi web VenYou (`venyou.or.id` dan `stagging.venyou.or.id`), alur autentikasi, pembayaran dan webhook, unggahan file, serta kontrol akses admin.

Di luar lingkup: serangan *denial of service* atau uji beban, rekayasa sosial, kerentanan pada layanan pihak ketiga (VINSIA Pay, Google, Resend), dan temuan yang hanya berupa praktik terbaik tanpa dampak nyata.

## Pedoman Pengujian yang Aman

- Gunakan akun milik sendiri dan jangan mengakses, mengubah, atau menghapus data pengguna lain.
- Jangan melakukan transaksi pembayaran nyata untuk pengujian; gunakan lingkungan staging dan sandbox.
- Hentikan pengujian dan laporkan segera bila menemukan data pribadi yang terbuka.

## Kontrol Keamanan yang Sudah Ada

Verifikasi webhook bertanda tangan HMAC dengan batas umur timestamp, penjaga lingkungan kredensial pembayaran, proteksi CSRF, pembatasan laju, header keamanan, kontrol akses berbasis izin (RBAC), tautan tiket bertanda tangan, serta audit dependensi dan pemindaian rahasia otomatis di CI.
