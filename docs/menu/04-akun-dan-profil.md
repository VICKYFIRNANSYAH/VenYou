# Akun dan Profil

Pendaftaran, masuk, dan pusat akun pelanggan.

## Akses
| Halaman | URL | Siapa |
|---|---|---|
| Daftar | `/register` | Tamu, maks. 10 percobaan/menit |
| Masuk | `/login` | Tamu, maks. 30 permintaan/menit |
| Keluar | `POST /logout` | Pengguna login |
| Profil | `/profil` (tab `profil` dan `pesanan`) | Pengguna login |
| Alias | `/pesanan` dan `/dashboard` dialihkan ke Profil | Pengguna login |

## Fitur
- **Daftar**: nama, email, nomor WhatsApp, sandi minimal 8 karakter dengan konfirmasi, dan persetujuan syarat. Akun baru berperan `customer`.
- **Masuk**: memakai email atau username (nama). Setelah 5 percobaan gagal per akun dan IP, harus menunggu 1 menit. Admin dan staf diarahkan ke panel admin.
- **Profil**: ubah nama, email, nomor HP, foto profil (dengan pemotong gambar), dan sandi (wajib sandi lama).
- **Riwayat pesanan**: daftar pesanan milik pengguna beserta status, dengan tautan aman ke halaman status tiap pesanan.

## Aturan
- Akun nonaktif tidak bisa masuk.
- Login dengan nama hanya berhasil bila nama itu dipakai tepat satu pengguna.
- Pesanan tamu tidak otomatis ditautkan ke akun berdasarkan email, karena email belum diverifikasi.

## File terkait
- Controller: `app/Http/Controllers/Auth/RegisterController.php`, `LoginController.php`, `ProfileController.php`
- Request: `app/Http/Requests/Auth/RegisterRequest.php`, `app/Http/Requests/ProfileUpdateRequest.php`
- View: `resources/views/auth/login.blade.php`, `auth/register.blade.php`, `profile/edit.blade.php`, `layouts/guest.blade.php`, `components/avatar-cropper.blade.php`

## Pengujian
- `tests/Feature/Auth/LoginTest.php`, `RegisterTest.php`, `NavbarAuthTest.php`, `tests/Feature/UserDashboardTest.php`
