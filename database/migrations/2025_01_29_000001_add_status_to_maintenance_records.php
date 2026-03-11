<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->enum('status', ['pending', 'in_progress', 'completed', 'invoiced'])->default('pending')->after('service_type');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
