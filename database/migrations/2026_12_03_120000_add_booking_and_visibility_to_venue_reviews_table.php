<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('venue_reviews', function (Blueprint $table) {
            // Satu booking selesai hanya boleh menghasilkan satu ulasan.
            $table->foreignId('booking_id')->nullable()->unique()->after('user_id')->constrained()->nullOnDelete();
            // Moderasi admin: ulasan tersembunyi tidak tampil dan tidak dihitung ke rating.
            $table->boolean('is_visible')->default(true)->after('comment');
            $table->index(['venue_id', 'is_visible', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('venue_reviews', function (Blueprint $table) {
            $table->dropIndex(['venue_id', 'is_visible', 'created_at']);
            $table->dropConstrainedForeignId('booking_id');
            $table->dropColumn('is_visible');
        });
    }
};
