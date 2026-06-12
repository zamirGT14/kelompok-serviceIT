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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number', 30)->unique();
            $table->string('payable_type', 100);
            $table->unsignedBigInteger('payable_id');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['transfer_bank', 'qris', 'cash']);
            $table->enum('status', ['pending', 'uploaded', 'confirmed', 'rejected', 'refunded'])->default('pending');
            $table->string('proof_path', 255)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('sender_name', 100)->nullable();
            $table->string('transaction_ref', 100)->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('confirmed_at')->nullable();
            $table->text('reject_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['payable_type', 'payable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
