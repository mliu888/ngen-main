<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ServiceRequest;

class ServiceRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceRequests = [
            // Pending work orders (just checked in)
            [
                'vehicle_id' => 1,
                'customer_id' => 1,
                'service_type' => 'oil_change',
                'description' => 'Routine oil change - customer prefers synthetic',
                'customer_notes' => 'Please use full synthetic 5W-30',
                'status' => 'pending',
                'checked_in_at' => now()->subHours(2),
                'checked_in_by' => 5,
            ],
            [
                'vehicle_id' => 3,
                'customer_id' => 3,
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation and balance',
                'customer_notes' => 'Customer mentioned vibration at highway speeds',
                'status' => 'pending',
                'checked_in_at' => now()->subHours(1),
                'checked_in_by' => 5,
            ],
            // Assigned work orders
            [
                'vehicle_id' => 2,
                'customer_id' => 2,
                'service_type' => 'brake_pads',
                'description' => 'Replace front brake pads',
                'customer_notes' => 'Squeaking noise when braking',
                'status' => 'assigned',
                'checked_in_at' => now()->subHours(3),
                'checked_in_by' => 5,
                'assigned_technician_id' => 3,
            ],
            // In progress work orders
            [
                'vehicle_id' => 4,
                'customer_id' => 4,
                'service_type' => 'alignment',
                'description' => 'Four-wheel alignment',
                'customer_notes' => 'Car pulls to the right',
                'status' => 'in_progress',
                'checked_in_at' => now()->subHours(4),
                'checked_in_by' => 5,
                'assigned_technician_id' => 4,
            ],
            [
                'vehicle_id' => 7,
                'customer_id' => 6,
                'service_type' => 'tire_replacement',
                'description' => 'Replace all four tires - fleet vehicle',
                'customer_notes' => 'Use commercial grade tires',
                'status' => 'in_progress',
                'checked_in_at' => now()->subHours(5),
                'checked_in_by' => 5,
                'assigned_technician_id' => 6,
            ],
            // Completed today
            [
                'vehicle_id' => 10,
                'customer_id' => 7,
                'service_type' => 'oil_change',
                'description' => 'Standard oil change',
                'customer_notes' => null,
                'status' => 'completed',
                'checked_in_at' => now()->subHours(7),
                'checked_in_by' => 5,
                'assigned_technician_id' => 3,
            ],
            // Old completed work orders
            [
                'vehicle_id' => 11,
                'customer_id' => 8,
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation and inspection',
                'customer_notes' => null,
                'status' => 'completed',
                'checked_in_at' => now()->subDays(7),
                'checked_in_by' => 5,
                'assigned_technician_id' => 4,
            ],
            [
                'vehicle_id' => 6,
                'customer_id' => 5,
                'service_type' => 'brake_inspection',
                'description' => 'Brake system inspection',
                'customer_notes' => 'Brake light came on',
                'status' => 'completed',
                'checked_in_at' => now()->subDays(14),
                'checked_in_by' => 5,
                'assigned_technician_id' => 3,
            ],
        ];

        foreach ($serviceRequests as $requestData) {
            ServiceRequest::create($requestData);
        }

        $this->command->info('Created ' . count($serviceRequests) . ' service requests/work orders');
    }
}
