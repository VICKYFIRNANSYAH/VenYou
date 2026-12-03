# Admin: Log Viewer

Membaca log aplikasi Laravel dari browser, untuk developer.

## Akses
| | |
|---|---|
| URL | `/admin/log-viewer` (sengaja tidak ada di sidebar) |
| Siapa | Hanya peran `admin`; tamu hanya di lingkungan `local` |

## Fitur
- Daftar file log, filter level (error, warning, info), pencarian, dan detail konteks tiap entri.
- Log ditulis harian dan disimpan 7 hari (`LOG_STACK=daily`, `LOG_DAILY_DAYS=7`).

## Catatan
- Jangan menjalankan tes otomatis di server produksi; entri tes akan ikut masuk ke log produksi.

## File terkait
- Paket: `opcodes/log-viewer`; konfigurasi `config/log-viewer.php`
- Gerbang akses: `app/Providers/AppServiceProvider.php` (`viewLogViewer`)

## Pengujian
- `tests/Feature/Admin/LogViewerTest.php`
