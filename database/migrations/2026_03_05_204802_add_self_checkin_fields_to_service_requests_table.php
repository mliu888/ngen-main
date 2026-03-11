<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            // Track whether submission came from website form or kiosk self check-in
            $table->string('source')->default('website')->after('admin_notes');

            // Update status enum to add 'queued' for walk-in self check-ins
            $table->enum('status', [
                'queued',
                'pending',
                'contacted',
                'scheduled',
                'assigned',
                'in_progress',
                'completed',
                'cancelled',
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn('source');

            $table->enum('status', [
                'pending',
                'contacted',
                'scheduled',
                'assigned',
                'in_progress',
                'completed',
                'cancelled',
            ])->default('pending')->change();
        });
    }
};
