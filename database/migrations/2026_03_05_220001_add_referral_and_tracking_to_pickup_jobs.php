<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            // Public tracking token (UUID) — used for /track/{token}
            $table->string('tracking_token')->unique()->nullable()->after('service_request_id');

            // Referring body shop / partner
            $table->foreignId('referral_source_id')->nullable()->after('tracking_token')
                  ->constrained('referral_sources')->nullOnDelete();

            // Approval workflow (used when referral source has requires_approval=true)
            $table->enum('approval_status', ['pending_approval', 'approved'])->nullable()->after('referral_source_id');
        });
    }

    public function down(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            $table->dropForeign(['referral_source_id']);
            $table->dropColumn(['tracking_token', 'referral_source_id', 'approval_status']);
        });
    }
};
