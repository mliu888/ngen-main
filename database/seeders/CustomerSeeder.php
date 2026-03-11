<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'email' => 'jane.doe@example.com',
                'phone' => '901-234-5678',
                'mobile' => '901-234-5679',
                'password' => Hash::make('password'),
                'address' => '123 Main Street',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38127',
                'customer_type' => 'individual',
                'customer_level' => 'vip',
                'preferred_contact_method' => 'mobile',
                'marketing_consent' => true,
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Smith',
                'email' => 'robert.smith@example.com',
                'phone' => '901-345-6789',
                'mobile' => '901-345-6790',
                'password' => Hash::make('password'),
                'address' => '456 Oak Avenue',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38128',
                'customer_type' => 'individual',
                'customer_level' => 'preferred',
                'preferred_contact_method' => 'email',
                'marketing_consent' => true,
            ],
            [
                'first_name' => 'Maria',
                'last_name' => 'Garcia',
                'email' => 'maria.garcia@example.com',
                'phone' => '901-456-7890',
                'mobile' => '901-456-7891',
                'password' => Hash::make('password'),
                'address' => '789 Pine Road',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38115',
                'customer_type' => 'individual',
                'customer_level' => 'regular',
                'preferred_contact_method' => 'phone',
                'marketing_consent' => false,
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Johnson',
                'email' => 'david.johnson@example.com',
                'phone' => '901-567-8901',
                'mobile' => '901-567-8902',
                'password' => Hash::make('password'),
                'address' => '321 Elm Street',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38116',
                'customer_type' => 'individual',
                'customer_level' => 'preferred',
                'preferred_contact_method' => 'mobile',
                'marketing_consent' => true,
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Williams',
                'email' => 'sarah.williams@example.com',
                'phone' => '901-678-9012',
                'mobile' => '901-678-9013',
                'password' => Hash::make('password'),
                'address' => '654 Maple Drive',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38117',
                'customer_type' => 'individual',
                'customer_level' => 'regular',
                'preferred_contact_method' => 'email',
                'marketing_consent' => true,
            ],
            [
                'first_name' => 'ABC Delivery',
                'last_name' => 'Services',
                'email' => 'fleet@abcdelivery.com',
                'phone' => '901-789-0123',
                'mobile' => '901-789-0124',
                'password' => Hash::make('password'),
                'address' => '999 Commerce Blvd',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38118',
                'customer_type' => 'business',
                'customer_level' => 'commercial',
                'preferred_contact_method' => 'email',
                'marketing_consent' => true,
                'notes' => 'Fleet account - 10 vehicles',
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Brown',
                'email' => 'michael.brown@example.com',
                'phone' => '901-890-1234',
                'mobile' => '901-890-1235',
                'password' => Hash::make('password'),
                'address' => '147 Cedar Lane',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38119',
                'customer_type' => 'individual',
                'customer_level' => 'regular',
                'preferred_contact_method' => 'mobile',
                'marketing_consent' => false,
            ],
            [
                'first_name' => 'Jennifer',
                'last_name' => 'Taylor',
                'email' => 'jennifer.taylor@example.com',
                'phone' => '901-901-2345',
                'mobile' => '901-901-2346',
                'password' => Hash::make('password'),
                'address' => '258 Birch Court',
                'city' => 'Memphis',
                'state' => 'TN',
                'zip_code' => '38120',
                'customer_type' => 'individual',
                'customer_level' => 'vip',
                'preferred_contact_method' => 'email',
                'marketing_consent' => true,
            ],
        ];

        foreach ($customers as $customerData) {
            Customer::create($customerData);
        }

        $this->command->info('Created ' . count($customers) . ' customers');
        $this->command->info('Customer login: email / password');
    }
}
