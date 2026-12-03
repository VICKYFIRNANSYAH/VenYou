<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database: peran, akun bawaan (admin & customer, bukan di production), dan data venue.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DefaultUsersSeeder::class,
            VenueSeeder::class,
        ]);
    }
}
