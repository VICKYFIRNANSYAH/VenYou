# Admin: Customer

Data pelanggan beserta ringkasan pemesanannya.

## Akses dan izin
| Aksi | Endpoint | Izin |
|---|---|---|
| Lihat daftar | `GET /admin/customer` | `customer-list` |
| Ekspor Excel | `GET /admin/customer/export` | `customer-export` |

## Fitur
- Daftar pelanggan (akun berperan customer) dengan kontak, jumlah pesanan, dan total belanja.
- Pencarian dan filter tabel di sisi klien.
- Ekspor ke file XLSX yang rapi.

## File terkait
- Controller: `app/Http/Controllers/Admin/CustomerController.php`
- Export: `app/Services/Export/SimpleXlsxExporter.php`
- View: `resources/views/admin/customers/index.blade.php`
