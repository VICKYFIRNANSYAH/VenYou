<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** venues.badge tidak pernah ditampilkan; contact_messages.read_at menduplikasi is_read. */
    public function up(): void
    {
        Schema::table('venues', fn (Blueprint $table) => $table->dropColumn('badge'));
        Schema::table('contact_messages', fn (Blueprint $table) => $table->dropColumn('read_at'));
    }

    /** Struktur dikembalikan; isi lama tidak ikut kembali. */
    public function down(): void
    {
        Schema::table('venues', fn (Blueprint $table) => $table->string('badge', 60)->nullable());
        Schema::table('contact_messages', fn (Blueprint $table) => $table->timestamp('read_at')->nullable());
    }
};
