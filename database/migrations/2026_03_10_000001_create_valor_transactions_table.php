<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('valor_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('req_txn_id')->unique();
            $table->string('epi');
            $table->decimal('amount', 10, 2);

            // Valor response fields
            $table->string('valor_txn_id')->nullable();
            $table->string('rrn')->nullable();
            $table->string('auth_code')->nullable();
            $table->string('valor_state')->nullable();
            $table->string('valor_status')->nullable();
            $table->text('valor_error_msg')->nullable();

            // MX Merchant fields
            $table->string('mx_transaction_id')->nullable();
            $table->string('mx_payment_token')->nullable();
            $table->string('mx_reference')->nullable();
            $table->string('mx_batch')->nullable();

            // Card details
            $table->string('card_type')->nullable();
            $table->string('card_last4')->nullable();
            $table->string('card_entry_mode')->nullable();
            $table->string('masked_pan')->nullable();

            // Status
            $table->enum('status', ['approved', 'declined', 'error', 'voided', 'refunded'])->default('error');
            $table->enum('transaction_type', ['sale', 'void', 'refund'])->default('sale');

            // Raw responses
            $table->json('valor_response')->nullable();
            $table->json('mx_response')->nullable();

            // Void/refund linking
            $table->unsignedBigInteger('original_transaction_id')->nullable();
            $table->foreign('original_transaction_id')->references('id')->on('valor_transactions')->nullOnDelete();

            // Timestamps for operations
            $table->dateTime('voided_at')->nullable();
            $table->dateTime('refunded_at')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->string('refund_transaction_id')->nullable();

            // Relations
            $table->string('merchant_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->unsignedBigInteger('pickup_job_id')->nullable();
            $table->foreign('pickup_job_id')->references('id')->on('pickup_jobs')->nullOnDelete();

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valor_transactions');
    }
};
