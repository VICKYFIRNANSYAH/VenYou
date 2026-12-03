<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun bawaan untuk pengembangan: 1 admin dan 1 customer.
 * Kata sandi diambil dari SEED_DEFAULT_PASSWORD (lihat .env.example). Tidak dijalankan di production.
 */
class DefaultUsersSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('DefaultUsersSeeder dilewati di production: buat akun admin secara manual.');

            return;
        }

        $this->call(RoleSeeder::class);

        $password = (string) config('venyou.seed_password');

        $accounts = [
            ['name' => 'Admin VenYou', 'email' => 'admin@venyou.id', 'role' => User::ROLE_ADMIN],
            ['name' => 'Customer VenYou', 'email' => 'customer@venyou.id', 'role' => User::ROLE_CUSTOMER],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);
            $user->fill([
                'name' => $account['name'],
                'role' => $account['role'],
                'status' => User::STATUS_ACTIVE,
            ]);
            $user->email_verified_at ??= now();

            // Kata sandi hanya diisi saat akun dibuat, supaya seeder ulang tidak menimpa sandi yang sudah diganti.
            if (! $user->exists) {
                $user->password = $password;
            }

            $user->save();
        }
    }
}
