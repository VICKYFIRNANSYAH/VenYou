<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->index('booking_date');
            $table->index('customer_phone');
            $table->index('customer_email');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['booking_date']);
            $table->dropIndex(['customer_phone']);
            $table->dropIndex(['customer_email']);
        });
    }
};
