<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // Body shop / partner name
            $table->string('contact_name')->nullable();
            $table->string('email')->nullable();            // Where to send notifications
            $table->string('phone')->nullable();
            $table->string('slug')->unique();               // URL slug: /refer/{slug}
            $table->text('notes')->nullable();              // Internal notes
            $table->boolean('is_active')->default(true);
            $table->boolean('requires_approval')->default(false); // Jobs need admin OK before dispatch
            $table->boolean('notify_on_updates')->default(true);  // Email when status changes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_sources');
    }
};
