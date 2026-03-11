<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            $table->string('vehicle_drivable', 10)->nullable()->after('vehicle_license_plate'); // yes / no
            $table->string('rims_on_vehicle',  10)->nullable()->after('vehicle_drivable');      // on / off
        });
    }

    public function down(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            $table->dropColumn(['vehicle_drivable', 'rims_on_vehicle']);
        });
    }
};
