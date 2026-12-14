# Admin: Kotak Pesan

Membaca dan mengelola pesan yang dikirim pengunjung lewat halaman Kontak.

## Akses dan izin
| Aksi | Endpoint | Izin |
|---|---|---|
| Lihat daftar dan detail | `GET /admin/pesan-masuk`, `GET /admin/pesan-masuk/{id}` | `message-list` |
| Tandai dibaca / belum | `PATCH /admin/pesan-masuk/{id}/toggle-read` | `message-list` |
| Aksi massal (dibaca, belum dibaca, hapus) | `POST /admin/pesan-masuk/bulk-action` | `message-list` (hapus juga butuh `message-delete`) |
| Hapus | `DELETE /admin/pesan-masuk/{id}` | `message-delete` |

## Fitur
- Tab **Semua**, **Belum dibaca**, dan **Sudah dibaca**, serta filter topik.
- Pesan otomatis ditandai dibaca saat detailnya dibuka.
- Detail menampilkan nama, email, telepon, topik, waktu, dan isi pesan.

## File terkait
- Controller: `app/Http/Controllers/Admin/MessageController.php`
- Model: `app/Models/ContactMessage.php`
- View: `resources/views/admin/messages/index.blade.php`

## Pengujian
- `tests/Feature/Admin/MessageTest.php`
