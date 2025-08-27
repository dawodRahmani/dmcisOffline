<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShamsiConfigSeeder extends Seeder
{
    public function run(): void
    {
        $shamsiConfigs = [
            [
                'key' => 'calendar_type',
                'value' => 'shamsi',
                'description' => 'نوع تقویم پیش‌فرض سیستم',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'date_format',
                'value' => 'Y/m/d',
                'description' => 'فرمت نمایش تاریخ در سیستم',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'working_days',
                'value' => '["saturday","sunday","monday","tuesday","wednesday"]',
                'description' => 'روزهای کاری کلینیک',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'working_hours_start',
                'value' => '08:00',
                'description' => 'ساعت شروع کار روزانه',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'working_hours_end',
                'value' => '18:00',
                'description' => 'ساعت پایان کار روزانه',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'appointment_duration',
                'value' => '30',
                'description' => 'مدت زمان پیش‌فرض قرار ملاقات (دقیقه)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'holidays',
                'value' => '["1403-01-01","1403-01-02","1403-01-03","1403-01-04"]',
                'description' => 'لیست تعطیلات رسمی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($shamsiConfigs as $config) {
            DB::table('shamsi_configs')->insert($config);
        }
    }
}