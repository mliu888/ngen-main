<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MaintenanceRecord;

class MaintenanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $maintenanceRecords = [
            // Jane Doe's Honda Accord history
            [
                'vehicle_id' => 1,
                'service_date' => now()->subDays(30),
                'mileage' => 44500,
                'service_type' => 'oil_change',
                'description' => 'Oil and filter change - 5W-30 synthetic',
                'cost' => 65.99,
                'technician' => 'John Technician',
                'notes' => 'Used synthetic oil as requested',
            ],
            [
                'vehicle_id' => 1,
                'service_date' => now()->subDays(90),
                'mileage' => 41000,
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation and balance',
                'cost' => 45.00,
                'technician' => 'Mike Mechanic',
                'notes' => 'Tires in good condition',
            ],
            // Robert Smith's F-150 history
            [
                'vehicle_id' => 2,
                'service_date' => now()->subDays(45),
                'mileage' => 61200,
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation',
                'cost' => 50.00,
                'technician' => 'Tom Tire Specialist',
                'notes' => 'Rear tires showing wear',
            ],
            [
                'vehicle_id' => 2,
                'service_date' => now()->subDays(120),
                'mileage' => 58000,
                'service_type' => 'brake_pads',
                'description' => 'Replaced front brake pads and rotors',
                'cost' => 325.00,
                'technician' => 'Mike Mechanic',
                'notes' => 'Used OEM parts',
            ],
            // Maria Garcia's Corolla history
            [
                'vehicle_id' => 3,
                'service_date' => now()->subDays(60),
                'mileage' => 76500,
                'service_type' => 'oil_change',
                'description' => 'Oil and filter change',
                'cost' => 45.99,
                'technician' => 'John Technician',
            ],
            [
                'vehicle_id' => 3,
                'service_date' => now()->subDays(180),
                'mileage' => 72000,
                'service_type' => 'alignment',
                'description' => 'Four-wheel alignment',
                'cost' => 89.99,
                'technician' => 'Mike Mechanic',
                'notes' => 'Alignment was significantly off',
            ],
            // David Johnson's Grand Cherokee
            [
                'vehicle_id' => 4,
                'service_date' => now()->subDays(15),
                'mileage' => 37800,
                'service_type' => 'brake_pads',
                'description' => 'Replaced rear brake pads',
                'cost' => 195.00,
                'technician' => 'Mike Mechanic',
            ],
            // Fleet vehicles maintenance
            [
                'vehicle_id' => 7,
                'service_date' => now()->subDays(10),
                'mileage' => 144500,
                'service_type' => 'oil_change',
                'description' => 'Fleet oil change - diesel',
                'cost' => 89.99,
                'technician' => 'Tom Tire Specialist',
                'notes' => 'Fleet vehicle - regular maintenance',
            ],
            [
                'vehicle_id' => 8,
                'service_date' => now()->subDays(12),
                'mileage' => 131700,
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation',
                'cost' => 50.00,
                'technician' => 'Tom Tire Specialist',
                'notes' => 'Fleet vehicle',
            ],
            [
                'vehicle_id' => 9,
                'service_date' => now()->subDays(8),
                'mileage' => 97800,
                'service_type' => 'brake_inspection',
                'description' => 'Brake system inspection',
                'cost' => 0.00,
                'technician' => 'Mike Mechanic',
                'notes' => 'Brakes in good condition',
            ],
            // Jennifer Taylor's BMW
            [
                'vehicle_id' => 11,
                'service_date' => now()->subDays(20),
                'mileage' => 41800,
                'service_type' => 'oil_change',
                'description' => 'Synthetic oil change - BMW spec',
                'cost' => 125.00,
                'technician' => 'John Technician',
                'notes' => 'Used BMW-approved synthetic oil',
            ],
            [
                'vehicle_id' => 11,
                'service_date' => now()->subDays(100),
                'mileage' => 38000,
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation and balance',
                'cost' => 75.00,
                'technician' => 'Tom Tire Specialist',
                'notes' => 'Staggered tire sizes',
            ],
        ];

        foreach ($maintenanceRecords as $recordData) {
            MaintenanceRecord::create($recordData);
        }

        $this->command->info('Created ' . count($maintenanceRecords) . ' maintenance records');
    }
}
