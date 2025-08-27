<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FollowUpSeeder extends Seeder
{
    public function run(): void
    {
        $followUps = [
            [
                'patient_id' => 1,
                'appointment_id' => 1,
                'follow_up_date' => '1403-06-22',
                'reason' => 'بررسی بهبودی بعد از درمان عفونت',
                'status' => 'scheduled',
                'notes' => 'کنترل وضعیت التهاب و درد',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'appointment_id' => 2,
                'follow_up_date' => '1403-07-16',
                'reason' => 'جرم‌گیری دوره‌ای بعدی',
                'status' => 'completed',
                'notes' => 'جلسه تمیزکاری منظم انجام شد',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'appointment_id' => 3,
                'follow_up_date' => '1403-06-24',
                'reason' => 'کنترل پرکردن و پولیش نهایی',
                'status' => 'pending',
                'notes' => 'بررسی تطبیق پرکردن با دندان',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'appointment_id' => 5,
                'follow_up_date' => '1403-06-26',
                'reason' => 'بررسی نتیجه سفیدکردن',
                'status' => 'scheduled',
                'notes' => 'ارزیابی رضایت بیمار از نتیجه',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 1,
                'follow_up_date' => '1403-08-15',
                'reason' => 'معاینه دوره‌ای شش ماهه',
                'status' => 'scheduled',
                'notes' => 'بررسی کلی وضعیت دهان و دندان',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($followUps as $followUp) {
            DB::table('follow_ups')->insert($followUp);
        }
    }
}