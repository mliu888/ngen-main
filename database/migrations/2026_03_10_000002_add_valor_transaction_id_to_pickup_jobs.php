<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('valor_transaction_id')->nullable()->after('payment_notes');
            $table->foreign('valor_transaction_id')->references('id')->on('valor_transactions')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pickup_jobs', function (Blueprint $table) {
            $table->dropForeign(['valor_transaction_id']);
            $table->dropColumn('valor_transaction_id');
        });
    }
};
