<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $allKeys = Role::allPermissionKeys();

        Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Akses penuh ke semua modul dan konfigurasi sistem',
                'permissions' => $allKeys,
                'is_system' => true,
            ]
        );

        Role::updateOrCreate(
            ['slug' => 'operator'],
            [
                'name' => 'Operator',
                'description' => 'Pengelolaan operasional harian: venue, jadwal lapangan, dan reservasi',
                'permissions' => [
                    'venue-list', 'venue-edit',
                    'booking-list', 'booking-create', 'booking-edit', 'booking-cancel', 'booking-checkin',
                    'customer-list',
                ],
                'is_system' => false,
            ]
        );

        Role::updateOrCreate(
            ['slug' => 'viewer'],
            [
                'name' => 'Viewer',
                'description' => 'Hak akses melihat laporan dan ringkasan data tanpa izin modifikasi',
                'permissions' => [
                    'venue-list',
                    'booking-list',
                    'customer-list',
                    'accounting-list',
                ],
                'is_system' => false,
            ]
        );

        Role::updateOrCreate(
            ['slug' => 'customer'],
            [
                'name' => 'Customer',
                'description' => 'Pelanggan umum yang melakukan reservasi lapangan',
                'permissions' => [],
                'is_system' => true,
            ]
        );
    }
}
