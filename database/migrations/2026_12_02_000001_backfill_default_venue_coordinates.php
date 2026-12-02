<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Mengisi koordinat default untuk venue bawaan yang sudah ter-seed sebelum kolom koordinat ditambahkan. */
    public function up(): void
    {
        $coordinates = [
            'arena-futsal-pro-surabaya' => [-7.2912450, 112.7115800],
            'gor-badminton-jaya-sidoarjo' => [-7.3568100, 112.7429500],
            'hoops-basketball-arena-surabaya' => [-7.3210400, 112.7812600],
            'kenjeran-mini-soccer-park' => [-7.2465200, 112.7963400],
            'viva-sport-hall-malang' => [-7.9438500, 112.6152900],
            'smash-badminton-center-surabaya' => [-7.3227900, 112.7484200],
        ];

        foreach ($coordinates as $slug => [$lat, $lng]) {
            DB::table('venues')
                ->where('slug', $slug)
                ->whereNull('latitude')
                ->whereNull('longitude')
                ->update([
                    'latitude' => $lat,
                    'longitude' => $lng,
                ]);
        }
    }

    public function down(): void
    {
        // Dikosongkan agar koordinat yang sudah diperbarui pengelola tidak terhapus saat rollback.
    }
};
