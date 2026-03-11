<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            // Pricing (line items stored as JSON array: [{desc, qty, unit_price, total}])
            $table->json('line_items')->nullable()->after('wheel_details');
            $table->decimal('subtotal', 10, 2)->default(0)->after('line_items');
            $table->decimal('tax_rate', 5, 2)->default(0)->after('subtotal');    // percent
            $table->decimal('tax_amount', 10, 2)->default(0)->after('tax_rate');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('tax_amount');
            $table->decimal('total_amount', 10, 2)->default(0)->after('discount_amount');

            // Payment
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid')->after('total_amount');
            $table->enum('payment_method', ['cash', 'credit_card', 'debit_card', 'check', 'ach', 'other'])->nullable()->after('payment_status');
            $table->decimal('amount_paid', 10, 2)->default(0)->after('payment_method');
            $table->text('payment_notes')->nullable()->after('amount_paid');

            // Signatures (base64 stored as file paths in storage/app/public/signatures/)
            $table->string('pickup_signature')->nullable()->after('payment_notes');   // customer signs at pickup
            $table->string('dropoff_signature')->nullable()->after('pickup_signature'); // customer signs on delivery back
        });
    }

    public function down(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            $table->dropColumn([
                'line_items', 'subtotal', 'tax_rate', 'tax_amount',
                'discount_amount', 'total_amount',
                'payment_status', 'payment_method', 'amount_paid', 'payment_notes',
                'pickup_signature', 'dropoff_signature',
            ]);
        });
    }
};
