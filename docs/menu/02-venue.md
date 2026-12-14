# Venue (katalog, detail, dan jadwal)

Tempat pengunjung mencari venue, membandingkan, lalu memilih jam main.

## Akses
| | |
|---|---|
| URL | `/venues` (katalog), `/venues/{slug}` (detail) |
| Siapa | Semua pengunjung |
| Alias | `/venue` dan `/venue/{slug}` dialihkan permanen (301) |

## Katalog (`/venues`)
- Filter: cabang olahraga, kota, kata kunci, tanggal, jam mulai, dan durasi 1-4 jam. Filter terkirim otomatis saat diubah.
- Kartu venue menampilkan foto, rating, harga mulai per jam, dan ketersediaan untuk tanggal/jam yang dipilih.

## Detail venue (`/venues/{slug}`)
- Galeri foto, deskripsi, fasilitas, aturan venue, ulasan, dan peta Google Maps (dari koordinat venue).
- **Jadwal lapangan**: tabel jam per lapangan untuk 7 hari ke depan. Klik jam mulai lalu jam selesai untuk memilih rentang (maksimal 4 jam).
- Status sel: kosong, dipilih, penuh, atau lewat/tutup. Ringkasan pilihan dan total harga tampil sebelum lanjut ke checkout.

## Aturan
- Hanya 7 hari ke depan yang bisa dipesan (`BOOKING_WINDOW_DAYS`).
- Slot dianggap penuh bila dipakai pesanan terkonfirmasi, sedang main, selesai, atau menunggu bayar yang belum kedaluwarsa.
- Jam di luar jam buka venue atau jam yang sudah lewat tidak bisa dipilih.

## File terkait
- Controller: `app/Http/Controllers/VenueCatalogController.php`
- Service: `app/Services/VenueCatalogService.php`, `app/Services/BookingService.php` (jam terpakai dan status slot)
- Request: `app/Http/Requests/VenueCatalogRequest.php`
- View: `resources/views/venues/index.blade.php`, `venues/_card.blade.php`, `venues/show.blade.php`
- Script: `resources/js/modules/timetable.js`, `gallery.js`, `auto-submit.js`

## Pengujian
- `tests/Feature/VenueCatalogTest.php`
