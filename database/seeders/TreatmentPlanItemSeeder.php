<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TreatmentPlanItemSeeder extends Seeder
{
    public function run(): void
    {
        $treatmentPlanItems = [
            // Items for Treatment Plan 1
            [
                'treatement_plan_id' => 1,
                'service_id' => 1,
                'quantity' => 1,
                'unit_price' => 20.00,
                'total_price' => 20.00,
                'status' => 'completed',
                'notes' => 'معاینه کامل انجام شد',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'treatement_plan_id' => 1,
                'service_id' => 2,
                'quantity' => 1,
                'unit_price' => 50.00,
                'total_price' => 50.00,
                'status' => 'completed',
                'notes' => 'جرم‌گیری کامل انجام شد',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'treatement_plan_id' => 1,
                'service_id' => 3,
                'quantity' => 5,
                'unit_price' => 75.00,
                'total_price' => 375.00,
                'status' => 'in_progress',
                'notes' => 'پرکردن ۵ دندان',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Treatment Plan 2
            [
                'treatement_plan_id' => 2,
                'service_id' => 1,
                'quantity' => 1,
                'unit_price' => 20.00,
                'total_price' => 20.00,
                'status' => 'completed',
                'notes' => 'بررسی دوره‌ای',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'treatement_plan_id' => 2,
                'service_id' => 2,
                'quantity' => 2,
                'unit_price' => 50.00,
                'total_price' => 100.00,
                'status' => 'completed',
                'notes' => 'تمیزکاری دوره‌ای',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Treatment Plan 3
            [
                'treatement_plan_id' => 3,
                'service_id' => 2,
                'quantity' => 4,
                'unit_price' => 75.00,
                'total_price' => 300.00,
                'status' => 'pending',
                'notes' => 'درمان عمیق لثه',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Treatment Plan 4
            [
                'treatement_plan_id' => 4,
                'service_id' => 1,
                'quantity' => 10,
                'unit_price' => 80.00,
                'total_price' => 800.00,
                'status' => 'in_progress',
                'notes' => 'جلسات ارتودنسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Treatment Plan 5
            [
                'treatement_plan_id' => 5,
                'service_id' => 5,
                'quantity' => 2,
                'unit_price' => 120.00,
                'total_price' => 240.00,
                'status' => 'pending',
                'notes' => 'سفیدکردن فک بالا و پایین',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'treatement_plan_id' => 5,
                'service_id' => 3,
                'quantity' => 6,
                'unit_price' => 60.00,
                'total_price' => 360.00,
                'status' => 'pending',
                'notes' => 'لمینت دندان‌های جلو',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($treatmentPlanItems as $item) {
            DB::table('treatement_plan_items')->insert($item);
        }
    }
}