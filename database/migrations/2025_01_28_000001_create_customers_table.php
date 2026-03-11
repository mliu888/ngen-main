<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable()->unique();
            $table->string('phone');
            $table->string('mobile')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state', 2)->default('TN');
            $table->string('zip_code', 10)->nullable();
            $table->enum('customer_type', ['individual', 'business'])->default('individual');
            $table->enum('customer_level', ['regular', 'preferred', 'vip', 'commercial'])->default('regular');
            $table->enum('preferred_contact_method', ['phone', 'email', 'mobile'])->default('phone');
            $table->text('notes')->nullable();
            $table->boolean('marketing_consent')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['last_name', 'first_name']);
            $table->index('email');
            $table->index('phone');
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
