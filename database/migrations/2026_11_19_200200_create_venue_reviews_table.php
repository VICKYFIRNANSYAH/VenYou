<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venue_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            // Satu booking selesai hanya boleh menghasilkan satu ulasan.
            $table->foreignId('booking_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('reviewer_name', 60);
            $table->unsignedTinyInteger('rating'); // 1-5
            $table->text('comment');
            // Moderasi admin: ulasan tersembunyi tidak tampil dan tidak dihitung ke rating.
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['venue_id', 'is_visible', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venue_reviews');
    }
};
