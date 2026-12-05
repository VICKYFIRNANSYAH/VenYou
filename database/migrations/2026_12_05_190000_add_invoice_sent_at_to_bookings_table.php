<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Penanda invoice sudah dikirim agar webhook/konfirmasi berulang tidak mengirim email ganda. */
    public function up(): void
    {
        if (Schema::hasColumn('bookings', 'invoice_sent_at')) {
            return;
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('invoice_sent_at')->nullable()->after('cancelled_at');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('bookings', 'invoice_sent_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('invoice_sent_at');
            });
        }
    }
};
