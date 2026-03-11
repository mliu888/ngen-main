<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            // Jane Doe's vehicles
            [
                'customer_id' => 1,
                'vin' => '1HGBH41JXMN109186',
                'year' => 2021,
                'make' => 'Honda',
                'model' => 'Accord',
                'trim' => 'EX-L',
                'color' => 'Silver',
                'license_plate' => 'TN-ABC123',
                'mileage' => 45000,
                'tire_size_front' => '225/50R17',
                'tire_size_rear' => '225/50R17',
                'last_service_date' => now()->subDays(30),
                'last_service_type' => 'oil_change',
            ],
            // Robert Smith's vehicles
            [
                'customer_id' => 2,
                'vin' => '1FTFW1ET5DFC10312',
                'year' => 2019,
                'make' => 'Ford',
                'model' => 'F-150',
                'trim' => 'XLT',
                'color' => 'Blue',
                'license_plate' => 'TN-XYZ789',
                'mileage' => 62000,
                'tire_size_front' => '275/65R18',
                'tire_size_rear' => '275/65R18',
                'last_service_date' => now()->subDays(45),
                'last_service_type' => 'tire_rotation',
            ],
            // Maria Garcia's vehicles
            [
                'customer_id' => 3,
                'vin' => '2T1BURHE0JC123456',
                'year' => 2018,
                'make' => 'Toyota',
                'model' => 'Corolla',
                'trim' => 'LE',
                'color' => 'White',
                'license_plate' => 'TN-DEF456',
                'mileage' => 78000,
                'tire_size_front' => '205/55R16',
                'tire_size_rear' => '205/55R16',
                'last_service_date' => now()->subDays(60),
                'last_service_type' => 'oil_change',
            ],
            // David Johnson's vehicles
            [
                'customer_id' => 4,
                'vin' => '1C4RJFAG8FC123789',
                'year' => 2020,
                'make' => 'Jeep',
                'model' => 'Grand Cherokee',
                'trim' => 'Limited',
                'color' => 'Black',
                'license_plate' => 'TN-GHI789',
                'mileage' => 38000,
                'tire_size_front' => '265/50R20',
                'tire_size_rear' => '265/50R20',
                'last_service_date' => now()->subDays(15),
                'last_service_type' => 'brake_pads',
            ],
            [
                'customer_id' => 4,
                'vin' => '5YJSA1E22HF123456',
                'year' => 2017,
                'make' => 'Tesla',
                'model' => 'Model S',
                'trim' => '75D',
                'color' => 'Red',
                'license_plate' => 'TN-TESLA1',
                'mileage' => 55000,
                'tire_size_front' => '245/45R19',
                'tire_size_rear' => '245/45R19',
                'last_service_date' => now()->subDays(90),
                'last_service_type' => 'tire_rotation',
            ],
            // Sarah Williams's vehicles
            [
                'customer_id' => 5,
                'vin' => '3VW217AU9HM123456',
                'year' => 2017,
                'make' => 'Volkswagen',
                'model' => 'Jetta',
                'trim' => 'SE',
                'color' => 'Gray',
                'license_plate' => 'TN-JKL012',
                'mileage' => 92000,
                'tire_size_front' => '205/55R16',
                'tire_size_rear' => '205/55R16',
                'last_service_date' => now()->subDays(120),
                'last_service_type' => 'alignment',
            ],
            // ABC Delivery Services fleet
            [
                'customer_id' => 6,
                'vin' => '1FTBF2B69HEB12345',
                'year' => 2017,
                'make' => 'Ford',
                'model' => 'E-350',
                'trim' => 'Base',
                'color' => 'White',
                'license_plate' => 'TN-FLT001',
                'mileage' => 145000,
                'tire_size_front' => '245/75R16',
                'tire_size_rear' => '245/75R16',
                'last_service_date' => now()->subDays(10),
                'last_service_type' => 'oil_change',
                'notes' => 'Fleet vehicle #1',
            ],
            [
                'customer_id' => 6,
                'vin' => '1FTBF2B69HEB12346',
                'year' => 2018,
                'make' => 'Ford',
                'model' => 'E-350',
                'trim' => 'Base',
                'color' => 'White',
                'license_plate' => 'TN-FLT002',
                'mileage' => 132000,
                'tire_size_front' => '245/75R16',
                'tire_size_rear' => '245/75R16',
                'last_service_date' => now()->subDays(12),
                'last_service_type' => 'tire_rotation',
                'notes' => 'Fleet vehicle #2',
            ],
            [
                'customer_id' => 6,
                'vin' => '1FTBF2B69HEB12347',
                'year' => 2019,
                'make' => 'Ford',
                'model' => 'Transit',
                'trim' => '250',
                'color' => 'White',
                'license_plate' => 'TN-FLT003',
                'mileage' => 98000,
                'tire_size_front' => '235/65R16',
                'tire_size_rear' => '235/65R16',
                'last_service_date' => now()->subDays(8),
                'last_service_type' => 'brake_inspection',
                'notes' => 'Fleet vehicle #3',
            ],
            // Michael Brown's vehicles
            [
                'customer_id' => 7,
                'vin' => '5NPD84LF3JH123456',
                'year' => 2018,
                'make' => 'Hyundai',
                'model' => 'Elantra',
                'trim' => 'SEL',
                'color' => 'Blue',
                'license_plate' => 'TN-MNO345',
                'mileage' => 67000,
                'tire_size_front' => '205/55R16',
                'tire_size_rear' => '205/55R16',
                'last_service_date' => now()->subDays(50),
                'last_service_type' => 'oil_change',
            ],
            // Jennifer Taylor's vehicles
            [
                'customer_id' => 8,
                'vin' => 'WBAJA5C59JB123456',
                'year' => 2018,
                'make' => 'BMW',
                'model' => '328i',
                'trim' => 'xDrive',
                'color' => 'White',
                'license_plate' => 'TN-BMW328',
                'mileage' => 42000,
                'tire_size_front' => '225/45R18',
                'tire_size_rear' => '255/40R18',
                'last_service_date' => now()->subDays(20),
                'last_service_type' => 'oil_change',
            ],
            [
                'customer_id' => 8,
                'vin' => '1G1BE5SM3H7123456',
                'year' => 2017,
                'make' => 'Chevrolet',
                'model' => 'Cruze',
                'trim' => 'LT',
                'color' => 'Silver',
                'license_plate' => 'TN-PQR678',
                'mileage' => 71000,
                'tire_size_front' => '215/50R17',
                'tire_size_rear' => '215/50R17',
                'last_service_date' => now()->subDays(75),
                'last_service_type' => 'tire_rotation',
            ],
        ];

        foreach ($vehicles as $vehicleData) {
            Vehicle::create($vehicleData);
        }

        $this->command->info('Created ' . count($vehicles) . ' vehicles');
    }
}
