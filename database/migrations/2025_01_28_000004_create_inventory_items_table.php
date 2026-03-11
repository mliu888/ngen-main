<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_number')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category');
            $table->string('brand')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('reorder_point')->default(5);
            $table->decimal('cost_price', 10, 2);
            $table->decimal('sell_price', 10, 2);
            $table->string('location')->nullable();
            $table->string('supplier')->nullable();
            $table->string('supplier_part_number')->nullable();
            $table->timestamps();

            $table->index('item_number');
            $table->index('category');
            $table->index(['quantity', 'reorder_point']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventory_items');
    }
};
