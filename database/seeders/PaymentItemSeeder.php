<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentItemSeeder extends Seeder
{
    public function run(): void
    {
        $paymentItems = [
            // Items for Payment 1
            [
                'payment_id' => 1,
                'service_id' => 1,
                'quantity' => 1,
                'unit_price' => 20.00,
                'total_price' => 20.00,
                'description' => 'معاینه عمومی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'payment_id' => 1,
                'service_id' => 2,
                'quantity' => 1,
                'unit_price' => 50.00,
                'total_price' => 50.00,
                'description' => 'جرم‌گیری دندان',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Payment 2
            [
                'payment_id' => 2,
                'service_id' => 2,
                'quantity' => 2,
                'unit_price' => 50.00,
                'total_price' => 100.00,
                'description' => 'تمیزکاری عمقی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'payment_id' => 2,
                'service_id' => 1,
                'quantity' => 1,
                'unit_price' => 20.00,
                'total_price' => 20.00,
                'description' => 'بررسی و مشاوره',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Payment 3
            [
                'payment_id' => 3,
                'service_id' => 2,
                'quantity' => 3,
                'unit_price' => 50.00,
                'total_price' => 150.00,
                'description' => 'درمان لثه پیشرفته',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Payment 4
            [
                'payment_id' => 4,
                'service_id' => 1,
                'quantity' => 5,
                'unit_price' => 40.00,
                'total_price' => 200.00,
                'description' => 'جلسات اولیه ارتودنسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Payment 5
            [
                'payment_id' => 5,
                'service_id' => 5,
                'quantity' => 1,
                'unit_price' => 120.00,
                'total_price' => 120.00,
                'description' => 'بلیچینگ دندان',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Payment 6
            [
                'payment_id' => 6,
                'service_id' => 3,
                'quantity' => 3,
                'unit_price' => 75.00,
                'total_price' => 225.00,
                'description' => 'پرکردن کامپوزیت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($paymentItems as $item) {
            DB::table('payment_items')->insert($item);
        }
    }
}