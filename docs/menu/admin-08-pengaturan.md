# Admin: Pengaturan (Profil, Pengguna, Peran dan Akses)

Pengaturan akun admin, manajemen pengguna, dan hak akses berbasis peran (RBAC).

## Akses dan izin
| Aksi | Endpoint | Izin |
|---|---|---|
| Profil sendiri | `GET/POST /admin/pengaturan/profil` | Semua staf panel admin |
| Lihat pengguna | `GET /admin/pengaturan/pengguna` | `user-list` |
| Tambah pengguna | `POST /admin/pengaturan/pengguna` | `user-create` |
| Ubah pengguna, peran, status | `PUT /pengguna/{id}`, `PATCH /pengguna/{id}/role`, `PATCH /pengguna/{id}/status` | `user-edit` |
| Hapus pengguna | `DELETE /admin/pengaturan/pengguna/{id}` | `user-delete` |
| Lihat peran | `GET /admin/pengaturan/peran` | `role-list` |
| Tambah / duplikasi peran | `POST /peran`, `POST /peran/duplicate` | `role-create` |
| Ubah peran | `PUT /admin/pengaturan/peran/{id}` | `role-edit` |
| Hapus peran | `DELETE /admin/pengaturan/peran/{id}` | `role-delete` |

## Fitur
- **Profil**: nama, email, telepon, foto, dan ganti sandi (wajib sandi saat ini).
- **Pengguna**: tambah, ubah, aktifkan/nonaktifkan, ganti peran, hapus, dan aksi massal.
- **Peran dan Akses**: peran bawaan `admin`, `operator`, `viewer`, `customer`, serta peran kustom dengan izin per menu (role, user, venue, reservasi, customer, kotak pesan, accounting, log viewer).

## Aturan keamanan
- Izin dicek per aksi; melihat daftar tidak berarti boleh mengubah atau menghapus.
- Hanya admin penuh yang boleh memberi peran admin atau mengubah, menonaktifkan, dan menghapus akun admin.
- Mengedit akun sendiri tidak bisa mengubah peran atau status (mencegah terkunci dan naik pangkat sendiri).
- Staf hanya boleh memberi izin yang ia miliki dan tidak boleh mengubah peran sistem atau perannya sendiri.
- Sandi pengguna minimal 8 karakter.

## File terkait
- Controller: `app/Http/Controllers/Admin/Settings/ProfileController.php`, `UserController.php`, `RoleController.php`
- Model: `app/Models/Role.php` (daftar izin), `app/Models/User.php`
- Middleware: `app/Http/Middleware/EnsureUserIsAdmin.php` (alias `admin:<izin>`)
- Seeder: `database/seeders/RoleSeeder.php`
- View: `resources/views/admin/settings/*.blade.php`

## Pengujian
- `tests/Feature/Admin/AdminAuthTest.php`, `tests/Feature/SecurityHardeningTest.php`
