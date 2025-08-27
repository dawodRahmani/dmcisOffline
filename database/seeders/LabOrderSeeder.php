<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabOrderSeeder extends Seeder
{
    public function run(): void
    {
        $labOrders = [
            [
                'patient_id' => 1,
                'laboratory_id' => 1,
                'order_number' => 'ORD001',
                'order_date' => '1403-06-15',
                'delivery_date' => '1403-06-20',
                'status' => 'completed',
                'total_amount' => 270.00,
                'notes' => 'سفارش کراون و ونیر برای دندان‌های جلو',
                'instructions' => 'رنگ A2 برای تطبیق با دندان‌های طبیعی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'laboratory_id' => 2,
                'order_number' => 'ORD002',
                'order_date' => '1403-06-16',
                'delivery_date' => '1403-06-24',
                'status' => 'in_progress',
                'total_amount' => 250.00,
                'notes' => 'سفارش پروتز جزئی برای فک بالا',
                'instructions' => 'استفاده از کلاسپ فلزی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'laboratory_id' => 3,
                'order_number' => 'ORD003',
                'order_date' => '1403-06-17',
                'delivery_date' => '1403-06-18',
                'status' => 'completed',
                'total_amount' => 250.00,
                'notes' => 'طراحی دیجیتال و چاپ مدل',
                'instructions' => 'مدل برای برنامه‌ریزی جراحی ایمپلنت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'laboratory_id' => 1,
                'order_number' => 'ORD004',
                'order_date' => '1403-06-18',
                'delivery_date' => '1403-06-28',
                'status' => 'pending',
                'total_amount' => 400.00,
                'notes' => 'سفارش پروتز کامل برای هر دو فک',
                'instructions' => 'استفاده از دندان‌های آکریلی با کیفیت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'laboratory_id' => 2,
                'order_number' => 'ORD005',
                'order_date' => '1403-06-19',
                'delivery_date' => '1403-06-21',
                'status' => 'ready',
                'total_amount' => 80.00,
                'notes' => 'سفارش گارد شبانه',
                'instructions' => 'ضخامت متوسط برای راحتی بیمار',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($labOrders as $order) {
            DB::table('lab_orders')->insert($order);
        }
    }
}