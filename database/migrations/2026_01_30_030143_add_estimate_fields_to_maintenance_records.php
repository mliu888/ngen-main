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
        Schema::table('maintenance_records', function (Blueprint $table) {
            // Change status enum to include estimate workflow states
            $table->dropColumn('status');
        });

        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->enum('status', [
                'draft',              // Being created/edited
                'estimate',           // Estimate sent to customer
                'pending_approval',   // Waiting for customer approval
                'approved',           // Customer approved, ready to work
                'in_progress',        // Work in progress
                'completed',          // Work completed
                'invoiced'            // Converted to invoice
            ])->default('draft')->after('service_type');

            // Estimate and approval tracking
            $table->timestamp('estimate_sent_at')->nullable()->after('notes');
            $table->timestamp('estimate_approved_at')->nullable()->after('estimate_sent_at');
            $table->string('estimate_approved_by')->nullable()->after('estimate_approved_at');
            $table->text('estimate_notes')->nullable()->after('estimate_approved_by');
            $table->string('approval_token')->nullable()->unique()->after('estimate_notes');

            // Invoice tracking
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete()->after('approval_token');

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropForeign(['invoice_id']);
            $table->dropColumn([
                'estimate_sent_at',
                'estimate_approved_at',
                'estimate_approved_by',
                'estimate_notes',
                'approval_token',
                'invoice_id'
            ]);

            $table->dropColumn('status');
        });

        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->enum('status', ['pending', 'in_progress', 'completed', 'invoiced'])->default('pending')->after('service_type');
        });
    }
};
