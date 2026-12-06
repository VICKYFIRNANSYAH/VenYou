# Admin: Venue dan Lapangan

Mengelola data venue, lapangan, harga, jam buka, foto, dan lokasi.

## Akses dan izin
| Aksi | Endpoint | Izin |
|---|---|---|
| Lihat daftar | `GET /admin/venue` | `venue-list` |
| Tambah venue | `POST /admin/venue` | `venue-create` |
| Baca lokasi dari link Maps | `POST /admin/venue/resolve-location` | `venue-create` |
| Ubah venue / status | `PUT /admin/venue/{id}`, `PATCH /admin/venue/{id}/status` | `venue-edit` |
| Hapus venue | `DELETE /admin/venue/{id}` | `venue-delete` |
| Tambah / ubah / status lapangan | `/admin/venue/{id}/courts`, `/admin/courts/{id}` | `venue-edit` |
| Hapus lapangan | `DELETE /admin/courts/{id}` | `venue-delete` |
| Unggah foto galeri | `POST /admin/venue/{id}/photos` | `venue-edit` |
| Ubah keterangan / urutan foto galeri | `PUT /admin/venue/{id}/photos/{photo}`, `PATCH /admin/venue/{id}/photos/{photo}/move` | `venue-edit` |
| Hapus foto galeri | `DELETE /admin/venue/{id}/photos/{photo}` | `venue-edit` |
| Aksi massal (aktifkan, nonaktifkan, hapus) | `POST /admin/venue/bulk-action` | `venue-edit` atau `venue-delete` |

## Fitur
- Data venue: nama, cabang olahraga, kota, area, alamat, deskripsi, fasilitas, aturan, jam buka-tutup, foto utama.
- Lapangan per venue: nama, jenis permukaan, ukuran, harga per jam, status aktif.
- **Foto** otomatis dikecilkan dan diubah ke WebP saat diunggah (JPG, PNG, WebP, maks. 5 MB).
- **Galeri foto**: tombol ikon gambar pada baris venue membuka modal galeri. Admin dapat mengunggah banyak foto sekaligus (maks. 12 foto per venue, 10 per unggahan, JPG/PNG/WebP maks. 5 MB), memberi keterangan, menaikkan atau menurunkan urutan, dan menghapus foto. Foto pertama tampil paling awal di halaman venue. File dan thumbnail ikut terhapus saat foto atau venue dihapus.
- **Lokasi**: tempel link Google Maps, shortlink `maps.app.goo.gl`, koordinat desimal, atau format derajat. Sistem mengambil titik pin tempat (bukan titik kamera), menukar koordinat yang terbalik, dan menolak koordinat mustahil.

## Aturan
- Server hanya membuka link https milik Google saat mengikuti shortlink.
- Venue atau lapangan nonaktif tidak tampil dan tidak bisa dipesan.

## File terkait
- Controller: `app/Http/Controllers/Admin/VenueController.php`, `CourtController.php`- Controller: `app/Http/Controllers/Admin/VenueController.php`, `CourtController.php`, `VenuePhotoController.php`
- Support: `app/Support/GoogleMapsLocation.php`
- Service: `app/Services/ImageCompressionService.php`
- View: `resources/views/admin/venues/index.blade.php`- View: `resources/views/admin/venues/index.blade.php`, `admin/venues/_gallery-modal.blade.php`

## Pengujian
- `tests/Feature/Admin/AdminVenueManagementTest.php`, `VenueLocationResolveTest.php`, `tests/Unit/GoogleMapsLocationTest.php``tests/Unit/GoogleMapsLocationTest.php`, `tests/Feature/VenueGalleryTest.php`
