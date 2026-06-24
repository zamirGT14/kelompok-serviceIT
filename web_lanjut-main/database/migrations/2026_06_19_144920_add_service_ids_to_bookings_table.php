<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->json('service_ids')->nullable()->after('service_id');
        });

        // Cleanup Duplicate Printer Category (ID 7 to ID 4)
        DB::table('services')->where('category_id', 7)->update(['category_id' => 4]);
        DB::table('service_categories')->where('id', 7)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('service_ids');
        });
    }
};
