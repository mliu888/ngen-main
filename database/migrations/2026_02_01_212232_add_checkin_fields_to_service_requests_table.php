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
        Schema::table('service_requests', function (Blueprint $table) {
            $table->foreignId('vehicle_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->nullable()->after('vehicle_id')->constrained()->onDelete('cascade');

            // Make name, email, phone nullable when using customer_id
            $table->string('name')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('phone')->nullable()->change();

            $table->text('description')->nullable()->after('message');
            $table->text('customer_notes')->nullable()->after('description');
            $table->timestamp('checked_in_at')->nullable()->after('customer_notes');
            $table->foreignId('checked_in_by')->nullable()->after('checked_in_at')->constrained('users')->onDelete('set null');
            $table->foreignId('assigned_technician_id')->nullable()->after('checked_in_by')->constrained('users')->onDelete('set null');

            // Update status enum to include new statuses
            $table->enum('status', ['pending', 'contacted', 'scheduled', 'assigned', 'in_progress', 'completed', 'cancelled'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['checked_in_by']);
            $table->dropForeign(['assigned_technician_id']);
            $table->dropColumn([
                'vehicle_id',
                'customer_id',
                'description',
                'customer_notes',
                'checked_in_at',
                'checked_in_by',
                'assigned_technician_id',
            ]);
        });
    }
};
