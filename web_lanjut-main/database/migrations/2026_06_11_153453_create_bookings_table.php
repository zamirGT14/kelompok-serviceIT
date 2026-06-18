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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number', 30)->unique();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('service_category_id')->constrained('service_categories')->onDelete('cascade');
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
            $table->enum('status', ['pending', 'confirmed', 'assigned', 'in_progress', 'diagnosing', 'waiting_parts', 'repairing', 'testing', 'completed', 'closed', 'cancelled'])->default('pending');
            $table->string('device_type', 100);
            $table->string('device_brand', 100)->nullable();
            $table->string('device_model', 100)->nullable();
            $table->text('problem_description');
            $table->enum('location_type', ['in_store', 'on_site']);
            $table->string('district', 100)->nullable();
            $table->string('village', 100)->nullable();
            $table->text('service_address')->nullable();
            $table->date('scheduled_date')->nullable();
            $table->string('scheduled_time', 50)->nullable();
            $table->timestamp('actual_start_at')->nullable();
            $table->timestamp('actual_end_at')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('solution_applied')->nullable();
            $table->decimal('parts_cost', 12, 2)->default(0);
            $table->decimal('service_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->enum('payment_status', ['unpaid', 'uploaded', 'confirmed', 'failed', 'waiting_verification', 'partial', 'paid'])->default('unpaid');
            $table->text('admin_notes')->nullable();
            $table->text('cancelled_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
