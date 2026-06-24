<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Biaya diagnosa yang ditentukan oleh teknisi
            $table->decimal('diagnosis_fee', 12, 2)->default(0)->after('diagnosis');
            // Jenis pembayaran saat pembatalan (full / diagnosis_only)
            $table->string('cancellation_payment_type', 30)->nullable()->after('cancelled_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['diagnosis_fee', 'cancellation_payment_type']);
        });
    }
};
