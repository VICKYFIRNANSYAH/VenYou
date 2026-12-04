# FAQ, Kontak, dan Syarat Ketentuan

Halaman informasi dan bantuan untuk pengunjung.

## Akses
| Halaman | URL |
|---|---|
| FAQ | `/faq` |
| Kontak | `/kontak` (kirim pesan: `POST /kontak`, maks. 5/menit) |
| Syarat dan Ketentuan | `/syarat-ketentuan` (alias `/syarat-dan-ketentuan`) |

## Fitur
- **FAQ**: pertanyaan umum seputar pemesanan, pembayaran, dan pembatalan.
- **Kontak**: formulir nama, email, telepon, topik (booking, pembayaran, kemitraan, umum), dan pesan 10-1000 karakter. Pesan tersimpan dan dibaca admin di menu **Kotak Pesan**. Tersedia juga nomor WhatsApp resmi.
- **Syarat dan Ketentuan**: aturan layanan pemesanan.

## Aturan
- Nomor WhatsApp resmi diatur lewat `VENYOU_WHATSAPP_NUMBER`, `VENYOU_WHATSAPP_DISPLAY`, dan `VENYOU_WHATSAPP_URL`.

## File terkait
- Controller: `app/Http/Controllers/ContactController.php`
- Model: `app/Models/ContactMessage.php`
- View: `resources/views/faq.blade.php`, `contact.blade.php`, `terms.blade.php`

## Pengujian
- `tests/Feature/FaqPageTest.php`, `ContactPageTest.php`, `TermsPageTest.php`
