# Admin: Accounting

Keuangan: ringkasan pendapatan, daftar pembayaran, dan laporan transaksi.

## Akses dan izin
| Halaman | Endpoint | Izin |
|---|---|---|
| Ringkasan | `GET /admin/accounting` | `accounting-list` |
| Pembayaran | `GET /admin/accounting/pembayaran` (alias `/admin/pembayaran`) | `accounting-list` |
| Laporan Transaksi | `GET /admin/accounting/laporan` | `accounting-list` |
| Ekspor ringkasan | `GET /admin/accounting/export` | `report-export` |
| Ekspor laporan | `/admin/accounting/laporan/export`, `export-xlsx`, `export-csv` | `report-export` |

## Fitur
- **Ringkasan**: arus pemasukan dari pembayaran reservasi, total per periode.
- **Pembayaran**: daftar transaksi gateway dengan pencarian dan filter status; saluran pembayaran (VA, QRIS, e-wallet) terbaca otomatis.
- **Laporan Transaksi**: filter periode (bulan ini, bulan lalu, 3 bulan terakhir, atau rentang tanggal sendiri) dan venue; ekspor XLSX atau CSV.

## Aturan
- Sel CSV yang diawali `=`, `+`, `-`, atau `@` dinetralkan agar tidak dijalankan sebagai rumus oleh Excel.

## File terkait
- Controller: `app/Http/Controllers/Admin/AccountingController.php`, `PaymentController.php`, `ReportController.php`
- Export: `app/Services/Export/SimpleXlsxExporter.php`
- View: `resources/views/admin/accounting/index.blade.php`, `admin/payments/index.blade.php`, `admin/reports/index.blade.php`
