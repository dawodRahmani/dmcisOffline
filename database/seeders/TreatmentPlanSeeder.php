<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TreatmentPlanSeeder extends Seeder
{
    public function run(): void
    {
        $treatmentPlans = [
            [
                'patient_id' => 1,
                'doctor_id' => 1,
                'start_date' => '1403-06-15',
                'end_date' => '1403-07-15',
                'description' => 'برنامه درمانی کامل شامل تمیزکاری، پرکردن و ترمیم دندان‌ها',
                'status' => 'in_progress',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'doctor_id' => 1,
                'start_date' => '1403-06-16',
                'end_date' => '1403-06-30',
                'description' => 'برنامه پیشگیری و نگهداری منظم دندان‌ها',
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'doctor_id' => 1,
                'start_date' => '1403-06-17',
                'end_date' => '1403-08-17',
                'description' => 'درمان بیماری‌های لثه و بافت‌های اطراف دندان',
                'status' => 'in_progress',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'doctor_id' => 1,
                'start_date' => '1403-06-18',
                'end_date' => '1404-06-18',
                'description' => 'درمان ناهنجاری‌های دندانی و فکی با ارتودنسی',
                'status' => 'in_progress',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'doctor_id' => 1,
                'start_date' => '1403-06-19',
                'end_date' => '1403-07-19',
                'description' => 'درمان‌های زیبایی شامل سفیدکردن و لمینت دندان‌ها',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($treatmentPlans as $plan) {
            DB::table('treatement_plans')->insert($plan);
        }
    }
}