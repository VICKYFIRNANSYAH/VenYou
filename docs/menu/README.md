# Dokumentasi Menu VenYou

Satu file untuk setiap menu. Tiap file berisi tujuan, cara akses (URL dan izin), fitur, aturan, file kode terkait, dan tes yang menjaganya.

## Menu publik
| Menu | File |
|---|---|
| Beranda | [01-beranda.md](01-beranda.md) |
| Venue (katalog, detail, jadwal) | [02-venue.md](02-venue.md) |
| Pemesanan dan Pembayaran | [03-pemesanan-pembayaran.md](03-pemesanan-pembayaran.md) |
| Akun dan Profil | [04-akun-dan-profil.md](04-akun-dan-profil.md) |
| Asisten Chatbot | [05-asisten-chatbot.md](05-asisten-chatbot.md) |
| FAQ, Kontak, Syarat Ketentuan | [06-faq-kontak-syarat.md](06-faq-kontak-syarat.md) |

## Panel admin (`/admin`)
| Menu | File |
|---|---|
| Overview | [admin-01-overview.md](admin-01-overview.md) |
| Reservasi | [admin-02-reservasi.md](admin-02-reservasi.md) |
| Venue dan Lapangan | [admin-03-venue-lapangan.md](admin-03-venue-lapangan.md) |
| Customer | [admin-04-customer.md](admin-04-customer.md) |
| Kotak Pesan | [admin-05-kotak-pesan.md](admin-05-kotak-pesan.md) |
| Accounting (Ringkasan, Pembayaran, Laporan) | [admin-06-accounting.md](admin-06-accounting.md) |
| Activity Log | [admin-07-activity-log.md](admin-07-activity-log.md) |
| Pengaturan (Profil, Pengguna, Peran) | [admin-08-pengaturan.md](admin-08-pengaturan.md) |
| Log Viewer | [admin-09-log-viewer.md](admin-09-log-viewer.md) |

Struktur menu admin didefinisikan di `config/admin_menu.php`, dan daftar izin di `app/Models/Role.php`.
