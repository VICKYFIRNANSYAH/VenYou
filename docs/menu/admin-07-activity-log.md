# Admin: Activity Log

Catatan siapa melakukan apa di sistem, untuk audit dan penelusuran masalah.

## Akses
| Aksi | Endpoint | Siapa |
|---|---|---|
| Lihat | `GET /admin/activity-log` | Admin dan staf panel admin |
| Ekspor Excel | `GET /admin/activity-log/export` | Admin dan staf panel admin |

## Yang dicatat (contoh)
- Reservasi dibuat, dikonfirmasi, di-check-in, dibatalkan.
- Pembayaran lunas, pembayaran terlambat yang diterima, pembayaran yang perlu refund, refund dari gateway.
- Pesan bantuan dari halaman Kontak dan perubahan data oleh admin.

## File terkait
- Controller: `app/Http/Controllers/Admin/ActivityLogController.php`
- Model: `app/Models/ActivityLog.php` (fungsi `ActivityLog::log()`)
- Notifikasi: `app/Services/Admin/AdminNotificationService.php`
- View: `resources/views/admin/activity-logs/index.blade.php`

## Pengujian
- `tests/Feature/Admin/AdminSystemEnhancementTest.php`, `AdminNotificationTest.php`
