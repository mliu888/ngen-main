<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TechnicianSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Shop Manager',
            'email' => 'manager@russelltire.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '901-357-2348',
            'hourly_rate' => 35.00,
            'is_active' => true,
        ]);

        // Create technicians
        $technicians = [
            [
                'name' => 'Mike Rodriguez',
                'email' => 'mike@russelltire.com',
                'role' => 'technician',
                'phone' => '901-555-0101',
                'hourly_rate' => 28.50,
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah@russelltire.com',
                'role' => 'technician',
                'phone' => '901-555-0102',
                'hourly_rate' => 30.00,
            ],
            [
                'name' => 'David Chen',
                'email' => 'david@russelltire.com',
                'role' => 'technician',
                'phone' => '901-555-0103',
                'hourly_rate' => 26.00,
            ],
            [
                'name' => 'Lisa Martinez',
                'email' => 'lisa@russelltire.com',
                'role' => 'service_advisor',
                'phone' => '901-555-0104',
                'hourly_rate' => 22.00,
            ],
        ];

        foreach ($technicians as $tech) {
            User::create(array_merge($tech, [
                'password' => Hash::make('password'),
                'is_active' => true,
            ]));
        }
    }
}
