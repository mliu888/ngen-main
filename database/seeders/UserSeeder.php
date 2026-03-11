<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'        => 'Admin',
                'email'       => 'admin@ngen.app',
                'password'    => Hash::make('password'),
                'role'        => 'admin',
                'phone'       => '',
                'hourly_rate' => 0,
                'is_active'   => true,
            ],
            [
                'name'        => 'Manager',
                'email'       => 'manager@ngen.app',
                'password'    => Hash::make('password'),
                'role'        => 'manager',
                'phone'       => '',
                'hourly_rate' => 0,
                'is_active'   => true,
            ],
            [
                'name'        => 'Driver',
                'email'       => 'driver@ngen.app',
                'password'    => Hash::make('password'),
                'role'        => 'technician',
                'phone'       => '',
                'hourly_rate' => 0,
                'is_active'   => true,
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(['email' => $userData['email']], $userData);
        }

        $this->command->info('Created ' . count($users) . ' users');
    }
}
