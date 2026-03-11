<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Invoice;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invoices = [
            // Paid invoices
            [
                'invoice_number' => 'INV-2026-001',
                'customer_id' => 1,
                'vehicle_id' => 1,
                'subtotal' => 65.99,
                'tax' => 6.10,
                'discount' => 0,
                'total' => 72.09,
                'paid' => 72.09,
                'payment_method' => 'credit_card',
                'payment_status' => 'paid',
                'invoice_date' => now()->subDays(30),
                'due_date' => now()->subDays(30),
                'paid_date' => now()->subDays(30),
                'notes' => 'Oil change - synthetic',
            ],
            [
                'invoice_number' => 'INV-2026-002',
                'customer_id' => 2,
                'vehicle_id' => 2,
                'subtotal' => 325.00,
                'tax' => 30.06,
                'discount' => 0,
                'total' => 355.06,
                'paid' => 355.06,
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'invoice_date' => now()->subDays(120),
                'due_date' => now()->subDays(120),
                'paid_date' => now()->subDays(120),
                'notes' => 'Brake pads replacement',
            ],
            [
                'invoice_number' => 'INV-2026-003',
                'customer_id' => 3,
                'vehicle_id' => 3,
                'subtotal' => 45.99,
                'tax' => 4.25,
                'discount' => 0,
                'total' => 50.24,
                'paid' => 50.24,
                'payment_method' => 'debit_card',
                'payment_status' => 'paid',
                'invoice_date' => now()->subDays(60),
                'due_date' => now()->subDays(60),
                'paid_date' => now()->subDays(60),
                'notes' => 'Oil change',
            ],
            [
                'invoice_number' => 'INV-2026-004',
                'customer_id' => 4,
                'vehicle_id' => 4,
                'subtotal' => 195.00,
                'tax' => 18.04,
                'discount' => 9.75,
                'total' => 203.29,
                'paid' => 203.29,
                'payment_method' => 'credit_card',
                'payment_status' => 'paid',
                'invoice_date' => now()->subDays(15),
                'due_date' => now()->subDays(15),
                'paid_date' => now()->subDays(15),
                'notes' => 'Brake pads - preferred customer discount',
            ],
            [
                'invoice_number' => 'INV-2026-005',
                'customer_id' => 8,
                'vehicle_id' => 11,
                'subtotal' => 125.00,
                'tax' => 11.56,
                'discount' => 12.50,
                'total' => 124.06,
                'paid' => 124.06,
                'payment_method' => 'credit_card',
                'payment_status' => 'paid',
                'invoice_date' => now()->subDays(20),
                'due_date' => now()->subDays(20),
                'paid_date' => now()->subDays(20),
                'notes' => 'BMW oil change - VIP customer discount',
            ],
            // Unpaid invoices
            [
                'invoice_number' => 'INV-2026-006',
                'customer_id' => 5,
                'vehicle_id' => 6,
                'subtotal' => 89.99,
                'tax' => 8.32,
                'discount' => 0,
                'total' => 98.31,
                'paid' => 0,
                'payment_method' => null,
                'payment_status' => 'unpaid',
                'invoice_date' => now()->subDays(5),
                'due_date' => now()->addDays(25),
                'paid_date' => null,
                'notes' => 'Alignment',
            ],
            [
                'invoice_number' => 'INV-2026-007',
                'customer_id' => 7,
                'vehicle_id' => 10,
                'subtotal' => 45.99,
                'tax' => 4.25,
                'discount' => 0,
                'total' => 50.24,
                'paid' => 0,
                'payment_method' => null,
                'payment_status' => 'unpaid',
                'invoice_date' => now()->subDays(2),
                'due_date' => now()->addDays(28),
                'paid_date' => null,
                'notes' => 'Oil change',
            ],
            // Partial payment
            [
                'invoice_number' => 'INV-2026-008',
                'customer_id' => 6,
                'vehicle_id' => 7,
                'subtotal' => 650.00,
                'tax' => 60.13,
                'discount' => 65.00,
                'total' => 645.13,
                'paid' => 300.00,
                'payment_method' => 'check',
                'payment_status' => 'partial',
                'invoice_date' => now()->subDays(10),
                'due_date' => now()->addDays(20),
                'paid_date' => null,
                'notes' => 'Fleet tire replacement - 4 tires',
            ],
            // Overdue invoice
            [
                'invoice_number' => 'INV-2026-009',
                'customer_id' => 3,
                'vehicle_id' => 3,
                'subtotal' => 75.00,
                'tax' => 6.94,
                'discount' => 0,
                'total' => 81.94,
                'paid' => 0,
                'payment_method' => null,
                'payment_status' => 'unpaid',
                'invoice_date' => now()->subDays(45),
                'due_date' => now()->subDays(15),
                'paid_date' => null,
                'notes' => 'Tire rotation and balance',
            ],
            // Recent paid
            [
                'invoice_number' => 'INV-2026-010',
                'customer_id' => 1,
                'vehicle_id' => 1,
                'subtotal' => 45.00,
                'tax' => 4.16,
                'discount' => 4.50,
                'total' => 44.66,
                'paid' => 44.66,
                'payment_method' => 'credit_card',
                'payment_status' => 'paid',
                'invoice_date' => now()->subDays(90),
                'due_date' => now()->subDays(90),
                'paid_date' => now()->subDays(90),
                'notes' => 'Tire rotation - VIP discount',
            ],
        ];

        foreach ($invoices as $invoiceData) {
            Invoice::create($invoiceData);
        }

        $this->command->info('Created ' . count($invoices) . ' invoices');
    }
}
