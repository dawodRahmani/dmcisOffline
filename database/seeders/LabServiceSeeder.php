<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabServiceSeeder extends Seeder
{
    public function run(): void
    {
        $labServices = [
            // Services for Lab 1
            [
                'laboratory_id' => 1,
                'name' => 'کراون سرامیکی',
                'description' => 'ساخت کراون سرامیکی با کیفیت بالا',
                'price' => 150.00,
                'duration_days' => 5,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'laboratory_id' => 1,
                'name' => 'پروتز کامل',
                'description' => 'ساخت پروتز کامل دندانی',
                'price' => 400.00,
                'duration_days' => 10,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'laboratory_id' => 1,
                'name' => 'ونیر سرامیکی',
                'description' => 'لمینت ونیر برای زیبایی دندان',
                'price' => 120.00,
                'duration_days' => 7,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Services for Lab 2
            [
                'laboratory_id' => 2,
                'name' => 'اینله و انله',
                'description' => 'ساخت اینله و انله سرامیکی',
                'price' => 100.00,
                'duration_days' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'laboratory_id' => 2,
                'name' => 'پروتز جزئی',
                'description' => 'ساخت پروتز جزئی متحرک',
                'price' => 250.00,
                'duration_days' => 8,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'laboratory_id' => 2,
                'name' => 'گارد شبانه',
                'description' => 'ساخت محافظ دندان برای شب',
                'price' => 80.00,
                'duration_days' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Services for Lab 3
            [
                'laboratory_id' => 3,
                'name' => 'طراحی دیجیتال',
                'description' => 'طراحی سه‌بعدی دندان با فناوری CAD/CAM',
                'price' => 200.00,
                'duration_days' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'laboratory_id' => 3,
                'name' => 'پرینت سه‌بعدی',
                'description' => 'چاپ سه‌بعدی مدل دندانی',
                'price' => 50.00,
                'duration_days' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($labServices as $service) {
            DB::table('lab_services')->insert($service);
        }
    }
}