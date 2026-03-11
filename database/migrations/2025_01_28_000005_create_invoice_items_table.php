<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->foreignId('inventory_item_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('item_type', ['part', 'tire', 'service', 'labor', 'other'])->default('part');
            $table->string('description');
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total', 10, 2);
            $table->integer('warranty_months')->nullable();
            $table->integer('warranty_miles')->nullable();
            $table->timestamps();

            $table->index('invoice_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoice_items');
    }
};
