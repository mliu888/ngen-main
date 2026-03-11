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
        Schema::table('appointments', function (Blueprint $table) {
            $table->timestamp('reminder_sent_at')->nullable()->after('notes');
            $table->timestamp('sms_reminder_sent_at')->nullable()->after('reminder_sent_at');
            $table->timestamp('email_reminder_sent_at')->nullable()->after('sms_reminder_sent_at');
            $table->boolean('reminder_enabled')->default(true)->after('email_reminder_sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['reminder_sent_at', 'sms_reminder_sent_at', 'email_reminder_sent_at', 'reminder_enabled']);
        });
    }
};
