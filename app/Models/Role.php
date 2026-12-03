<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'permissions',
        'is_system',
    ];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
            'is_system' => 'boolean',
        ];
    }

    /**
     * Daftar grup permission standar sistem
     *
     * @return array<string, array<string, string>>
     */
    public static function availablePermissionGroups(): array
    {
        return [
            'Menu role' => [
                'role-list' => 'Lihat daftar peran & hak akses',
                'role-create' => 'Tambah peran baru',
                'role-edit' => 'Ubah peran & hak akses',
                'role-delete' => 'Hapus peran kustom',
                'role-column-name' => 'Kustomisasi kolom nama peran',
                'role-column-action' => 'Kustomisasi kolom aksi peran',
            ],
            'Menu user' => [
                'user-list' => 'Lihat daftar pengguna',
                'user-create' => 'Tambah pengguna baru',
                'user-edit' => 'Ubah profil & status pengguna',
                'user-delete' => 'Hapus pengguna',
            ],
            'Menu venue' => [
                'venue-list' => 'Lihat daftar & detail venue',
                'venue-create' => 'Tambah venue baru',
                'venue-edit' => 'Ubah data venue & lapangan',
                'venue-delete' => 'Hapus venue',
                'venue-column-action' => 'Kustomisasi aksi venue',
            ],
            'Menu reservasi' => [
                'booking-list' => 'Lihat daftar reservasi',
                'booking-create' => 'Buat reservasi baru',
                'booking-edit' => 'Ubah data reservasi',
                'booking-cancel' => 'Batalkan reservasi',
                'booking-checkin' => 'Check-in reservasi QR',
            ],
            'Menu customer' => [
                'customer-list' => 'Lihat data pelanggan',
                'customer-export' => 'Ekspor data pelanggan',
            ],
            'Menu kotak pesan' => [
                'message-list' => 'Lihat daftar & detail pesan masuk',
                'message-delete' => 'Hapus pesan masuk',
            ],
            'Menu ulasan' => [
                'review-list' => 'Lihat daftar ulasan venue',
                'review-moderate' => 'Sembunyikan, tampilkan, dan hapus ulasan',
            ],
            'Menu accounting' => [
                'accounting-list' => 'Lihat ringkasan accounting',
                'payment-verify' => 'Verifikasi pembayaran',
                'report-export' => 'Ekspor laporan transaksi',
            ],
            'Menu log-viewer' => [
                'log-viewer' => 'Akses Log Viewer sistem',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function allPermissionKeys(): array
    {
        $keys = [];
        foreach (self::availablePermissionGroups() as $items) {
            foreach (array_keys($items) as $k) {
                $keys[] = $k;
            }
        }

        return $keys;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->slug === 'admin') {
            return true;
        }

        return in_array($permission, $this->permissions ?? [], true);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role', 'slug');
    }
}
