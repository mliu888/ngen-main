<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('time_clock_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('maintenance_record_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamp('clock_in');
            $table->timestamp('clock_out')->nullable();
            $table->integer('total_minutes')->nullable(); // Calculated on clock out
            $table->decimal('pay_amount', 10, 2)->nullable(); // Calculated based on hourly rate
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'clock_in']);
            $table->index('maintenance_record_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('time_clock_entries');
    }
};
