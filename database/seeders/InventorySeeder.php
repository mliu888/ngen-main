<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\InventoryItem;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inventoryItems = [
            // Oil & Filters
            [
                'item_number' => 'OIL-5W30-SYN',
                'name' => 'Synthetic Motor Oil 5W-30',
                'description' => 'Full synthetic 5W-30 motor oil - 5 quart jug',
                'category' => 'oil',
                'brand' => 'Mobil 1',
                'quantity' => 48,
                'reorder_point' => 20,
                'cost_price' => 24.99,
                'sell_price' => 45.99,
                'location' => 'Shelf A1',
                'supplier' => 'Auto Parts Warehouse',
            ],
            [
                'item_number' => 'OIL-10W30-CONV',
                'name' => 'Conventional Motor Oil 10W-30',
                'description' => 'Conventional 10W-30 motor oil - 5 quart jug',
                'category' => 'oil',
                'brand' => 'Valvoline',
                'quantity' => 32,
                'reorder_point' => 15,
                'cost_price' => 14.99,
                'sell_price' => 29.99,
                'location' => 'Shelf A2',
                'supplier' => 'Auto Parts Warehouse',
            ],
            [
                'item_number' => 'FILTER-OIL-STD',
                'name' => 'Standard Oil Filter',
                'description' => 'Standard oil filter - fits most vehicles',
                'category' => 'filter',
                'brand' => 'Fram',
                'quantity' => 125,
                'reorder_point' => 50,
                'cost_price' => 4.99,
                'sell_price' => 12.99,
                'location' => 'Shelf B1',
                'supplier' => 'Auto Parts Warehouse',
            ],
            // Tires - Popular Sizes
            [
                'item_number' => 'TIRE-225-50R17',
                'name' => 'All-Season Tire 225/50R17',
                'description' => 'All-season passenger tire 225/50R17',
                'category' => 'tire',
                'brand' => 'Michelin',
                'quantity' => 16,
                'reorder_point' => 8,
                'cost_price' => 110.00,
                'sell_price' => 165.00,
                'location' => 'Tire Rack A',
                'supplier' => 'Tire Distributors Inc',
            ],
            [
                'item_number' => 'TIRE-205-55R16',
                'name' => 'All-Season Tire 205/55R16',
                'description' => 'All-season compact car tire 205/55R16',
                'category' => 'tire',
                'brand' => 'Goodyear',
                'quantity' => 24,
                'reorder_point' => 12,
                'cost_price' => 85.00,
                'sell_price' => 130.00,
                'location' => 'Tire Rack B',
                'supplier' => 'Tire Distributors Inc',
            ],
            [
                'item_number' => 'TIRE-275-65R18',
                'name' => 'All-Terrain Tire 275/65R18',
                'description' => 'All-terrain truck tire 275/65R18',
                'category' => 'tire',
                'brand' => 'BFGoodrich',
                'quantity' => 12,
                'reorder_point' => 8,
                'cost_price' => 175.00,
                'sell_price' => 250.00,
                'location' => 'Tire Rack C',
                'supplier' => 'Tire Distributors Inc',
            ],
            [
                'item_number' => 'TIRE-245-75R16',
                'name' => 'Commercial Tire 245/75R16',
                'description' => 'Heavy-duty commercial tire 245/75R16',
                'category' => 'tire',
                'brand' => 'Bridgestone',
                'quantity' => 8,
                'reorder_point' => 4,
                'cost_price' => 145.00,
                'sell_price' => 210.00,
                'location' => 'Tire Rack D',
                'supplier' => 'Commercial Tire Supply',
            ],
            // Brake Parts
            [
                'item_number' => 'BRAKE-PAD-FRONT',
                'name' => 'Front Brake Pads - Standard',
                'description' => 'Ceramic front brake pads - fits most sedans',
                'category' => 'brake',
                'brand' => 'Wagner',
                'quantity' => 35,
                'reorder_point' => 15,
                'cost_price' => 32.00,
                'sell_price' => 65.00,
                'location' => 'Shelf C1',
                'supplier' => 'Brake Supply Co',
            ],
            [
                'item_number' => 'BRAKE-PAD-REAR',
                'name' => 'Rear Brake Pads - Standard',
                'description' => 'Ceramic rear brake pads - fits most sedans',
                'category' => 'brake',
                'brand' => 'Wagner',
                'quantity' => 28,
                'reorder_point' => 12,
                'cost_price' => 28.00,
                'sell_price' => 55.00,
                'location' => 'Shelf C2',
                'supplier' => 'Brake Supply Co',
            ],
            [
                'item_number' => 'BRAKE-ROTOR-FRONT',
                'name' => 'Front Brake Rotor',
                'description' => 'Front disc brake rotor - standard size',
                'category' => 'brake',
                'brand' => 'AC Delco',
                'quantity' => 18,
                'reorder_point' => 8,
                'cost_price' => 45.00,
                'sell_price' => 85.00,
                'location' => 'Shelf C3',
                'supplier' => 'Brake Supply Co',
            ],
            // Batteries
            [
                'item_number' => 'BATT-12V-STD',
                'name' => '12V Car Battery - Standard',
                'description' => '12V 650 CCA automotive battery',
                'category' => 'battery',
                'brand' => 'Interstate',
                'quantity' => 12,
                'reorder_point' => 6,
                'cost_price' => 89.99,
                'sell_price' => 149.99,
                'location' => 'Battery Cabinet',
                'supplier' => 'Battery Wholesale',
            ],
            [
                'item_number' => 'BATT-12V-TRUCK',
                'name' => '12V Truck Battery - Heavy Duty',
                'description' => '12V 850 CCA truck battery',
                'category' => 'battery',
                'brand' => 'Interstate',
                'quantity' => 8,
                'reorder_point' => 4,
                'cost_price' => 125.00,
                'sell_price' => 199.99,
                'location' => 'Battery Cabinet',
                'supplier' => 'Battery Wholesale',
            ],
            // Fluids
            [
                'item_number' => 'FLUID-COOLANT',
                'name' => 'Antifreeze Coolant',
                'description' => 'Universal antifreeze coolant - 1 gallon',
                'category' => 'fluid',
                'brand' => 'Prestone',
                'quantity' => 45,
                'reorder_point' => 20,
                'cost_price' => 8.99,
                'sell_price' => 16.99,
                'location' => 'Shelf D1',
                'supplier' => 'Auto Parts Warehouse',
            ],
            [
                'item_number' => 'FLUID-BRAKE',
                'name' => 'Brake Fluid DOT 3',
                'description' => 'DOT 3 brake fluid - 32 oz',
                'category' => 'fluid',
                'brand' => 'Valvoline',
                'quantity' => 38,
                'reorder_point' => 15,
                'cost_price' => 5.99,
                'sell_price' => 11.99,
                'location' => 'Shelf D2',
                'supplier' => 'Auto Parts Warehouse',
            ],
            // Low stock items (triggers reorder alerts)
            [
                'item_number' => 'WIPER-BLADE-22',
                'name' => 'Wiper Blade 22 inch',
                'description' => 'Premium wiper blade 22 inch',
                'category' => 'accessory',
                'brand' => 'Bosch',
                'quantity' => 5,
                'reorder_point' => 10,
                'cost_price' => 12.99,
                'sell_price' => 24.99,
                'location' => 'Shelf E1',
                'supplier' => 'Auto Parts Warehouse',
            ],
            [
                'item_number' => 'FILTER-AIR-CABIN',
                'name' => 'Cabin Air Filter',
                'description' => 'Universal cabin air filter',
                'category' => 'filter',
                'brand' => 'Fram',
                'quantity' => 3,
                'reorder_point' => 12,
                'cost_price' => 8.99,
                'sell_price' => 19.99,
                'location' => 'Shelf B2',
                'supplier' => 'Auto Parts Warehouse',
            ],
        ];

        foreach ($inventoryItems as $itemData) {
            InventoryItem::create($itemData);
        }

        $this->command->info('Created ' . count($inventoryItems) . ' inventory items');
        $this->command->info('Note: Some items are below reorder point for testing');
    }
}
