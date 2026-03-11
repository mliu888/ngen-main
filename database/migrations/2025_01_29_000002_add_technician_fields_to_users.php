<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'manager', 'technician', 'service_advisor'])->default('technician')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->decimal('hourly_rate', 8, 2)->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('hourly_rate');

            $table->index('role');
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'hourly_rate', 'is_active']);
        });
    }
};
