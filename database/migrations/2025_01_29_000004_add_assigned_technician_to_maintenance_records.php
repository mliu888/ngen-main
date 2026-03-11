<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->foreignId('assigned_technician_id')->nullable()->after('technician')->constrained('users')->onDelete('set null');
            $table->timestamp('started_at')->nullable()->after('assigned_technician_id');
            $table->timestamp('completed_at')->nullable()->after('started_at');

            $table->index('assigned_technician_id');
            $table->index('started_at');
        });
    }

    public function down()
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropForeign(['assigned_technician_id']);
            $table->dropColumn(['assigned_technician_id', 'started_at', 'completed_at']);
        });
    }
};
