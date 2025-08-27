<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrescriptionItemSeeder extends Seeder
{
    public function run(): void
    {
        $prescriptionItems = [
            // Items for Prescription 1
            [
                'prescription_id' => 1,
                'medication_name' => 'آموکسی‌سیلین',
                'dosage' => '۵۰۰ میلی‌گرم',
                'frequency' => 'سه بار در روز',
                'duration' => '۷ روز',
                'instructions' => 'بعد از غذا مصرف شود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prescription_id' => 1,
                'medication_name' => 'ایبوپروفن',
                'dosage' => '۴۰۰ میلی‌گرم',
                'frequency' => 'دو بار در روز',
                'duration' => '۳ روز',
                'instructions' => 'هنگام درد مصرف شود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Prescription 2
            [
                'prescription_id' => 2,
                'medication_name' => 'دهان‌شویه کلروهگزیدین',
                'dosage' => '۱۵ میلی‌لیتر',
                'frequency' => 'دو بار در روز',
                'duration' => '۵ روز',
                'instructions' => 'بعد از مسواک زدن استفاده شود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prescription_id' => 2,
                'medication_name' => 'ژل ضد التهاب',
                'dosage' => 'مقدار کم',
                'frequency' => 'سه بار در روز',
                'duration' => '۳ روز',
                'instructions' => 'روی لثه‌های ملتهب بمالید',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Prescription 3
            [
                'prescription_id' => 3,
                'medication_name' => 'استامینوفن',
                'dosage' => '۳۲۵ میلی‌گرم',
                'frequency' => 'هر ۴ ساعت',
                'duration' => '۲ روز',
                'instructions' => 'در صورت نیاز برای درد',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Items for Prescription 4
            [
                'prescription_id' => 4,
                'medication_name' => 'ژل فلوراید',
                'dosage' => 'مقدار کم',
                'frequency' => 'یک بار در روز',
                'duration' => '۱۰ روز',
                'instructions' => 'قبل از خواب روی دندان‌ها بمالید',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prescription_id' => 4,
                'medication_name' => 'خمیر دندان حساس',
                'dosage' => 'مقدار معمول',
                'frequency' => 'دو بار در روز',
                'duration' => '۳۰ روز',
                'instructions' => 'برای کاهش حساسیت استفاده شود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($prescriptionItems as $item) {
            DB::table('prescription_items')->insert($item);
        }
    }
}