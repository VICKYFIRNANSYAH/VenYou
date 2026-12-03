# Beranda

Halaman pertama yang dilihat pengunjung: memperkenalkan VenYou dan mengarahkan ke pencarian venue.

## Akses
| | |
|---|---|
| URL | `/` |
| Siapa | Semua pengunjung (tanpa login) |

## Isi halaman
- **Hero** dengan foto lapangan dan tombol *Mulai Booking* serta *Daftar Akun*.
- **Pencarian cepat**: lokasi/nama venue, tanggal main, cabang olahraga, dan durasi. Hasilnya dibuka di menu Venue dengan filter terisi.
- **Rating Tertinggi**: satu venue dengan rating terbaik untuk tiap cabang (futsal, badminton, basket).
- **Cara booking** dan **FAQ ringkas**, dengan tautan ke halaman FAQ lengkap.
- Tombol mode terang/gelap dan menu navigasi responsif (menu ponsel).

## Aturan
- Hanya venue aktif yang tampil. Harga yang ditampilkan adalah harga per jam termurah dari lapangan aktif.

## File terkait
- Route: `routes/web.php` (closure `/`)
- View: `resources/views/welcome.blade.php`, `partials/navbar.blade.php`, `partials/footer.blade.php`
- Script: `resources/js/modules/landing.js`, `theme.js`

## Pengujian
- `tests/Feature/LandingPageTest.php`
