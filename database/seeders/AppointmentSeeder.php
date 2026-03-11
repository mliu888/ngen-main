<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Appointment;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $appointments = [
            // Today's appointments
            [
                'customer_id' => 1,
                'vehicle_id' => 1,
                'appointment_date' => now()->toDateString(),
                'appointment_time' => '09:00',
                'service_type' => 'oil_change',
                'description' => 'Regular oil change',
                'status' => 'confirmed',
                'technician' => 'John Technician',
                'estimated_duration' => 60,
            ],
            [
                'customer_id' => 5,
                'vehicle_id' => 6,
                'appointment_date' => now()->toDateString(),
                'appointment_time' => '14:00',
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation',
                'status' => 'confirmed',
                'technician' => 'Tom Tire Specialist',
                'estimated_duration' => 45,
            ],
            // Tomorrow's appointments
            [
                'customer_id' => 2,
                'vehicle_id' => 2,
                'appointment_date' => now()->addDay()->toDateString(),
                'appointment_time' => '10:00',
                'service_type' => 'alignment',
                'description' => 'Four-wheel alignment',
                'status' => 'scheduled',
                'estimated_duration' => 90,
            ],
            [
                'customer_id' => 3,
                'vehicle_id' => 3,
                'appointment_date' => now()->addDay()->toDateString(),
                'appointment_time' => '13:00',
                'service_type' => 'brake_inspection',
                'description' => 'Brake system inspection',
                'status' => 'scheduled',
                'estimated_duration' => 60,
            ],
            // This week
            [
                'customer_id' => 4,
                'vehicle_id' => 5,
                'appointment_date' => now()->addDays(3)->toDateString(),
                'appointment_time' => '11:00',
                'service_type' => 'tire_replacement',
                'description' => 'Replace all four tires',
                'status' => 'scheduled',
                'estimated_duration' => 120,
                'notes' => 'Customer wants performance tires',
            ],
            [
                'customer_id' => 7,
                'vehicle_id' => 10,
                'appointment_date' => now()->addDays(5)->toDateString(),
                'appointment_time' => '09:00',
                'service_type' => 'oil_change',
                'description' => 'Oil change',
                'status' => 'scheduled',
                'estimated_duration' => 45,
            ],
            // Next week
            [
                'customer_id' => 8,
                'vehicle_id' => 11,
                'appointment_date' => now()->addDays(7)->toDateString(),
                'appointment_time' => '10:00',
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation and balance',
                'status' => 'scheduled',
                'estimated_duration' => 60,
            ],
            [
                'customer_id' => 6,
                'vehicle_id' => 7,
                'appointment_date' => now()->addDays(10)->toDateString(),
                'appointment_time' => '08:00',
                'service_type' => 'brake_pads',
                'description' => 'Replace brake pads - fleet vehicle',
                'status' => 'scheduled',
                'estimated_duration' => 90,
                'notes' => 'Fleet maintenance',
            ],
            // Past completed appointments
            [
                'customer_id' => 1,
                'vehicle_id' => 1,
                'appointment_date' => now()->subDays(30)->toDateString(),
                'appointment_time' => '10:00',
                'service_type' => 'oil_change',
                'description' => 'Oil change',
                'status' => 'completed',
                'technician' => 'John Technician',
                'estimated_duration' => 45,
            ],
            [
                'customer_id' => 2,
                'vehicle_id' => 2,
                'appointment_date' => now()->subDays(45)->toDateString(),
                'appointment_time' => '14:00',
                'service_type' => 'tire_rotation',
                'description' => 'Tire rotation',
                'status' => 'completed',
                'technician' => 'Tom Tire Specialist',
                'estimated_duration' => 45,
            ],
            // Cancelled appointment
            [
                'customer_id' => 3,
                'vehicle_id' => 3,
                'appointment_date' => now()->addDays(2)->toDateString(),
                'appointment_time' => '15:00',
                'service_type' => 'oil_change',
                'description' => 'Oil change',
                'status' => 'cancelled',
                'estimated_duration' => 45,
                'notes' => 'Customer rescheduled',
            ],
        ];

        foreach ($appointments as $appointmentData) {
            Appointment::create($appointmentData);
        }

        $this->command->info('Created ' . count($appointments) . ' appointments');
    }
}
