# Akun dan Profil

Pendaftaran, masuk, dan pusat akun pelanggan.

## Akses
| Halaman | URL | Siapa |
|---|---|---|
| Daftar | `/register` | Tamu, maks. 10 percobaan/menit |
| Masuk | `/login` | Tamu, maks. 30 permintaan/menit |
| Keluar | `POST /logout` | Pengguna login |
| Lupa kata sandi | `/lupa-password` | Tamu, maks. 5 permintaan/menit |
| Atur ulang kata sandi | `/reset-password/{token}` | Tamu dengan tautan dari email, maks. 10 permintaan/menit |
| Profil | `/profil` (tab `profil` dan `pesanan`) | Pengguna login |
| Alias | `/pesanan` dan `/dashboard` dialihkan ke Profil | Pengguna login |

## Fitur
- **Daftar**: nama, email, nomor WhatsApp, sandi minimal 8 karakter dengan konfirmasi, dan persetujuan syarat. Akun baru berperan `customer`.
- **Masuk**: memakai email atau username (nama). Setelah 5 percobaan gagal per akun dan IP, harus menunggu 1 menit. Admin dan staf diarahkan ke panel admin.
- **Lupa kata sandi**: pengguna mengisi email, lalu tautan atur ulang dikirim lewat email (antrean). Respons selalu sama, baik email terdaftar maupun tidak, sehingga keberadaan akun tidak bocor. Tautan sekali pakai dan berlaku sesuai `auth.passwords.users.expire` (60 menit). Setelah sandi baru disimpan, semua sesi lama akun dicabut dan pengguna diminta masuk kembali.
- **Profil**: ubah nama, email, nomor HP, foto profil (dengan pemotong gambar), dan sandi (wajib sandi lama).
- **Riwayat pesanan**: daftar pesanan milik pengguna beserta status, dengan tautan aman ke halaman status tiap pesanan.

## Aturan
- Akun nonaktif tidak bisa masuk.
- Akun nonaktif tidak bisa masuk dan tidak dikirimi tautan atur ulang.
- Login dengan nama hanya berhasil bila nama itu dipakai tepat satu pengguna.
- Pesanan tamu tidak otomatis ditautkan ke akun berdasarkan email, karena email belum diverifikasi.

## File terkait
- Controller: `app/Http/Controllers/Auth/RegisterController.php`, `LoginController.php`, `ProfileController.php``LoginController.php`, `ProfileController.php`, `ForgotPasswordController.php`, `ResetPasswordController.php`
- Notifikasi: `app/Notifications/ResetPasswordNotification.php` (panduan email: `docs/MAIL.md`)
- Request: `app/Http/Requests/Auth/RegisterRequest.php`, `app/Http/Requests/ProfileUpdateRequest.php`
- View: `resources/views/auth/login.blade.php`, `auth/register.blade.php`,`auth/register.blade.php`, `auth/forgot-password.blade.php`, `auth/reset-password.blade.php`, `emails/reset-password.blade.php`, `profile/edit.blade.php`, `layouts/guest.blade.php`, `components/avatar-cropper.blade.php`

## Pengujian
- `tests/Feature/Auth/LoginTest.php`, `RegisterTest.php`, `NavbarAuthTest.php`,`NavbarAuthTest.php`, `tests/Feature/PasswordResetTest.php`, `tests/Feature/UserDashboardTest.php`
