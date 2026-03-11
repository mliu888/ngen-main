<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add commission config to referral_sources
        Schema::table('referral_sources', function (Blueprint $table) {
            $table->string('company_address')->nullable()->after('phone');
            $table->string('company_website')->nullable()->after('company_address');
            $table->string('logo_path')->nullable()->after('company_website');   // uploaded partner logo
            $table->enum('commission_type', ['none', 'percentage', 'flat'])->default('none')->after('notify_on_updates');
            $table->decimal('commission_rate', 8, 2)->default(0)->after('commission_type'); // % or $ per completed+paid job
            $table->text('commission_notes')->nullable()->after('commission_rate');
        });

        // Commission ledger
        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referral_source_id')->constrained('referral_sources')->cascadeOnDelete();
            $table->foreignId('pickup_job_id')->constrained('pickup_jobs')->cascadeOnDelete();
            $table->decimal('job_revenue', 10, 2)->default(0);   // total_amount on the job
            $table->decimal('amount', 10, 2)->default(0);         // commission amount
            $table->enum('status', ['pending', 'approved', 'paid'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
        Schema::table('referral_sources', function (Blueprint $table) {
            $table->dropColumn([
                'company_address', 'company_website', 'logo_path',
                'commission_type', 'commission_rate', 'commission_notes',
            ]);
        });
    }
};
