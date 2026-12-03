# Asisten Chatbot (VenYou Asistance)

Asisten percakapan untuk mencari venue, mengecek jadwal, dan menyiapkan pemesanan lewat chat.

## Akses
| | |
|---|---|
| Tampilan | Tombol mengambang di halaman publik, hanya untuk pengguna login |
| Endpoint | `GET /chatbot/history`, `POST /chatbot/message`, `POST /chatbot/nearest`, `POST /chatbot/book`, `DELETE /chatbot/history` |
| Batas | Pesan dan lokasi terdekat 30 permintaan/menit, pemesanan 10/menit |

## Kemampuan (alat MCP internal)
| Alat | Fungsi |
|---|---|
| `search_venues` | Cari venue berdasarkan olahraga, kota/area, fasilitas, harga, rating |
| `find_nearest_venues` | Venue terdekat dari koordinat atau nama area |
| `get_venue_availability` | Lapangan, tarif, dan slot kosong pada tanggal dan durasi tertentu |
| `prepare_booking` | Validasi slot dan siapkan formulir data pemesan |
| `get_my_recent_bookings` | Pesanan terakhir milik pengguna yang login |

## Aturan
- Model AI diatur lewat `AI_PROVIDER`, `AI_API_KEY`, `AI_BASE_URL`, `AI_MODEL`, dan `AI_TIMEOUT` di `.env`.
- Pemesanan dari chatbot tetap melewati aturan yang sama dengan pemesanan biasa (slot dikunci, batas pesanan menunggu bayar).
- Riwayat percakapan dihapus otomatis setelah `CHATBOT_RETENTION_DAYS` hari (perintah `chatbot:prune-messages`, dijadwalkan harian).

## File terkait
- Controller: `app/Http/Controllers/ChatbotController.php`
- Service: `app/Services/Chatbot/ChatbotService.php`, `AiClientService.php`, `McpToolRegistry.php`
- Model: `app/Models/ChatbotMessage.php`
- Command: `app/Console/Commands/PruneChatbotMessagesCommand.php`
- View: `resources/views/partials/chatbot.blade.php`; script `resources/js/modules/chatbot.js`

## Pengujian
- `tests/Feature/ChatbotTest.php`
