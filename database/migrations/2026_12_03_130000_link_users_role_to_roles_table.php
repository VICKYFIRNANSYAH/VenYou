<?php

use Database\Seeders\RoleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menghubungkan users.role ke roles.slug agar relasi peran jelas dan tidak bisa menunjuk peran yang tidak ada.
 * Aman dijalankan di database yang sudah berisi data: peran bawaan dibuat dulu, dan nilai role pengguna
 * yang belum punya baris di tabel roles dibuatkan peran kosong (bukan system) sebelum kunci asing dipasang.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Peran bawaan dibuat bila belum ada; peran yang sudah ada (dan kustomisasi hak aksesnya) dikembalikan apa adanya.
        $existing = DB::table('roles')->get()->keyBy('slug');
        (new RoleSeeder)->run();
        foreach ($existing as $slug => $row) {
            DB::table('roles')->where('slug', $slug)->update([
                'name' => $row->name,
                'description' => $row->description,
                'permissions' => $row->permissions,
                'is_system' => $row->is_system,
            ]);
        }

        $known = DB::table('roles')->pluck('slug')->all();
        $missing = DB::table('users')->whereNotNull('role')->whereNotIn('role', $known)->distinct()->pluck('role');

        foreach ($missing as $slug) {
            DB::table('roles')->insert([
                'name' => ucfirst((string) $slug),
                'slug' => $slug,
                'description' => 'Dibuat otomatis dari peran pengguna yang sudah ada',
                'permissions' => json_encode([]),
                'is_system' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('role', 'users_role_foreign')->references('slug')->on('roles')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_role_foreign');
        });
    }
};
