<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            // Expected job completion / delivery back to customer
            $table->dateTime('expected_completion_at')->nullable()->after('in_shop_at');

            // Per-wheel detail array: [{position,size,condition,notes}, ...]
            $table->json('wheel_details')->nullable()->after('rim_damage_notes');
        });
    }

    public function down(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            $table->dropColumn(['expected_completion_at', 'wheel_details']);
        });
    }
};
