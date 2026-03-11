<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('vin', 17)->unique();
            $table->integer('year');
            $table->string('make');
            $table->string('model');
            $table->string('trim')->nullable();
            $table->string('color')->nullable();
            $table->string('license_plate')->nullable();
            $table->integer('mileage')->default(0);
            $table->string('tire_size_front')->nullable();
            $table->string('tire_size_rear')->nullable();
            $table->text('notes')->nullable();
            $table->date('last_service_date')->nullable();
            $table->string('last_service_type')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('vin');
            $table->index('license_plate');
            $table->index(['customer_id', 'year']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
};
