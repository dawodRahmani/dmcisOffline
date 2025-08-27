<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabOrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $labOrderItems = [
            // Items for Order 1
            [
                'lab_order_id' => 1,
                'lab_service_id' => 1,
                'quantity' => 1,
                'unit_price' => 150.00,
                'total_price' => 150.00,
                'notes' => 'کراون دندان شماره ۱۱',
                'tooth_number' => '11',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lab_order_id' => 1,
                'lab_service_id' => 3,
                'quantity' => 1,
                'unit_price' => 120.00,
                'total_price' => 120.00,
                'notes' => 'ونیر دندان شماره ۲۱',
                'tooth_number' => '21',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Order 2
            [
                'lab_order_id' => 2,
                'lab_service_id' => 5,
                'quantity' => 1,
                'unit_price' => 250.00,
                'total_price' => 250.00,
                'notes' => 'پروتز جزئی فک بالا',
                'tooth_number' => 'multiple',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Order 3
            [
                'lab_order_id' => 3,
                'lab_service_id' => 7,
                'quantity' => 1,
                'unit_price' => 200.00,
                'total_price' => 200.00,
                'notes' => 'طراحی دیجیتال برای ایمپلنت',
                'tooth_number' => '46',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lab_order_id' => 3,
                'lab_service_id' => 8,
                'quantity' => 1,
                'unit_price' => 50.00,
                'total_price' => 50.00,
                'notes' => 'چاپ مدل جراحی',
                'tooth_number' => '46',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Order 4
            [
                'lab_order_id' => 4,
                'lab_service_id' => 2,
                'quantity' => 1,
                'unit_price' => 400.00,
                'total_price' => 400.00,
                'notes' => 'پروتز کامل هر دو فک',
                'tooth_number' => 'full_mouth',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Order 5
            [
                'lab_order_id' => 5,
                'lab_service_id' => 6,
                'quantity' => 1,
                'unit_price' => 80.00,
                'total_price' => 80.00,
                'notes' => 'گارد شبانه فک بالا',
                'tooth_number' => 'upper_arch',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($labOrderItems as $item) {
            DB::table('lab_order_items')->insert($item);
        }
    }
}