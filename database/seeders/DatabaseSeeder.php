<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Ngen — Deploy Seeder
 *
 * Minimal seed for a fresh installation.
 * Creates only the required admin users and default app settings.
 * No demo data (customers, vehicles, appointments, etc.)
 *
 * Usage:
 *   php artisan migrate --seed
 *   -- or --
 *   php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('╔══════════════════════════════════════╗');
        $this->command->info('║   NGEN — Fresh Install Seed          ║');
        $this->command->info('╚══════════════════════════════════════╝');
        $this->command->info('');

        $this->call([
            UserSeeder::class,
            AppSettingsSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('╔══════════════════════════════════════════════════════╗');
        $this->command->info('║   NGEN — Install Complete                            ║');
        $this->command->info('╠══════════════════════════════════════════════════════╣');
        $this->command->info('║                                                      ║');
        $this->command->info('║   LOGIN CREDENTIALS (change after first login!)      ║');
        $this->command->info('║   Admin:    admin@ngen.app   / password              ║');
        $this->command->info('║   Manager:  manager@ngen.app / password              ║');
        $this->command->info('║   Driver:   driver@ngen.app  / password              ║');
        $this->command->info('║                                                      ║');
        $this->command->info('║   NEXT STEPS                                         ║');
        $this->command->info('║   1. Log in as admin                                 ║');
        $this->command->info('║   2. Go to Settings → General: set shop name/phone  ║');
        $this->command->info('║   3. Go to Settings → Payment Gateways:             ║');
        $this->command->info('║      Enter Valor EMV + MX Merchant credentials      ║');
        $this->command->info('║   4. Enable gateways and toggle Sandbox → Production ║');
        $this->command->info('║   5. Create referral partners under Settings →       ║');
        $this->command->info('║      Referral Partners                               ║');
        $this->command->info('║                                                      ║');
        $this->command->info('╚══════════════════════════════════════════════════════╝');
        $this->command->info('');
    }
}
