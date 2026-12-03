<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('sport', 30)->index(); // futsal | badminton | basket | mini-soccer
            $table->string('city', 60)->index();
            $table->string('area', 80);
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description');
            $table->string('image');
            $table->string('badge', 60)->nullable();
            $table->unsignedTinyInteger('open_hour')->default(7);
            $table->unsignedTinyInteger('close_hour')->default(23); // 24 = tutup tengah malam
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->json('facilities');
            $table->json('rules')->nullable(); // daftar aturan venue (teks)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
