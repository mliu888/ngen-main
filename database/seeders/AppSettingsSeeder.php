<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Ensures all required app_settings keys exist with Ngen defaults.
 * Uses upsert so it is safe to run on both fresh installs and upgrades.
 */
class AppSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // General
            'shop_name'                    => 'Ngen',
            'shop_phone'                   => '',
            'admin_notification_email'     => '',
            'default_requires_approval'    => '0',
            // Referral notifications
            'referral_notify_on_dispatch'  => '1',
            'referral_notify_on_pickup'    => '1',
            'referral_notify_on_in_shop'   => '1',
            'referral_notify_on_completed' => '1',
            // Valor EMV (disabled by default — fill in Settings)
            'valor_enabled'                => '0',
            'valor_sandbox'                => '1',
            'valor_app_id'                 => '',
            'valor_app_key'                => '',
            'valor_default_epi'            => '',
            // MX Merchant (disabled by default)
            'mx_enabled'                   => '0',
            'mx_merchant_id'               => '',
            'mx_consumer_key'              => '',
            'mx_consumer_secret'           => '',
        ];

        foreach ($defaults as $key => $value) {
            DB::table('app_settings')->upsert(
                [['key' => $key, 'value' => $value, 'created_at' => now(), 'updated_at' => now()]],
                ['key'],          // unique key
                ['value', 'updated_at']  // only update value if key already exists
            );
        }

        $this->command->info('App settings seeded (' . count($defaults) . ' keys)');
    }
}
