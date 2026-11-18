<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@venyou.vinsia.web.id'],
            [
                'name' => 'VenYou Admin',
                'password' => Hash::make(env('ADMIN_SEED_PASSWORD', 'VenYouAdmin2026!!')),
                'email_verified_at' => now(),
            ]
        );
    }
}
