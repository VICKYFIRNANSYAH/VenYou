<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Perbaikan drift skema produksi: tabel venue_reviews dibuat oleh versi migrasi lama
 * (tanpa booking_id & is_visible) sementara baris migrasinya tetap tercatat "Ran".
 * Karena tabel masih kosong saat perbaikan, tabel dibangun ulang persis sesuai
 * definisi migrasi 2026_11_19_200200 yang berlaku.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('venue_reviews')) {
            return;
        }

        if (Schema::hasColumn('venue_reviews', 'is_visible') && Schema::hasColumn('venue_reviews', 'booking_id')) {
            return;
        }

        // Nol baris pada saat perbaikan (diverifikasi), jadi rebuild aman.
        Schema::drop('venue_reviews');

        Schema::create('venue_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('booking_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('reviewer_name', 60);
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['venue_id', 'is_visible', 'created_at']);
        });
    }

    public function down(): void
    {
        // Tidak ada rollback: struktur lama adalah bug skema, bukan keadaan yang dituju.
    }
};
