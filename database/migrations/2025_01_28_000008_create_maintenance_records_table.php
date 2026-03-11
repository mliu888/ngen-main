<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->date('service_date');
            $table->integer('mileage');
            $table->string('service_type');
            $table->text('description');
            $table->decimal('cost', 10, 2);
            $table->date('next_service_date')->nullable();
            $table->integer('next_service_mileage')->nullable();
            $table->string('technician')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'service_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('maintenance_records');
    }
};
