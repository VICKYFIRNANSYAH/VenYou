<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // null = pemesan tamu
            $table->foreignId('court_id')->constrained()->restrictOnDelete();

            $table->string('customer_name', 80);
            $table->string('customer_phone', 20)->index();
            $table->string('customer_email', 120)->index();

            $table->date('booking_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedTinyInteger('duration_hours');
            $table->unsignedInteger('total_amount');

            // pending | confirmed | checked | completed | noshow | cancelled
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('expires_at')->nullable(); // batas bayar; slot ditahan sampai waktu ini
            $table->timestamp('cancelled_at')->nullable();
            $table->string('notes', 300)->nullable();
            $table->timestamps();

            $table->index(['court_id', 'booking_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
