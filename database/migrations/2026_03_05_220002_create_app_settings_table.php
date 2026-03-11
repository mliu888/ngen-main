<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed default settings
        DB::table('app_settings')->insert([
            // General
            ['key' => 'shop_name',                    'value' => 'Ngen',            'created_at' => now(), 'updated_at' => now()],
            ['key' => 'shop_phone',                   'value' => '',                'created_at' => now(), 'updated_at' => now()],
            ['key' => 'admin_notification_email',     'value' => null,              'created_at' => now(), 'updated_at' => now()],
            ['key' => 'default_requires_approval',    'value' => '0',               'created_at' => now(), 'updated_at' => now()],
            // Referral notifications
            ['key' => 'referral_notify_on_dispatch',  'value' => '1',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'referral_notify_on_pickup',    'value' => '1',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'referral_notify_on_in_shop',   'value' => '1',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'referral_notify_on_completed', 'value' => '1',               'created_at' => now(), 'updated_at' => now()],
            // Valor EMV
            ['key' => 'valor_enabled',                'value' => '0',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'valor_sandbox',                'value' => '1',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'valor_app_id',                 'value' => '',                'created_at' => now(), 'updated_at' => now()],
            ['key' => 'valor_app_key',                'value' => '',                'created_at' => now(), 'updated_at' => now()],
            ['key' => 'valor_default_epi',            'value' => '',                'created_at' => now(), 'updated_at' => now()],
            // MX Merchant
            ['key' => 'mx_enabled',                   'value' => '0',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'mx_merchant_id',               'value' => '',                'created_at' => now(), 'updated_at' => now()],
            ['key' => 'mx_consumer_key',              'value' => '',                'created_at' => now(), 'updated_at' => now()],
            ['key' => 'mx_consumer_secret',           'value' => '',                'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
