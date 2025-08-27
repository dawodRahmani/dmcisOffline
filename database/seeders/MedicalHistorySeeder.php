<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalHistorySeeder extends Seeder
{
    public function run(): void
    {
        $medicalHistories = [
            [
                'patient_id' => 1,
                'condition' => 'آلرژی به پنی‌سیلین',
                'description' => 'بیمار آلرژی شدید به پنی‌سیلین دارد و در صورت مصرف دچار واکنش می‌شود',
                'diagnosis_date' => '1395-03-15',
                'treatment' => 'اجتناب از مصرف پنی‌سیلین',
                'status' => 'active',
                'notes' => 'در طول درمان‌های دندانی از آنتی‌بیوتیک‌های جایگزین استفاده شود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 1,
                'condition' => 'فشار خون بالا',
                'description' => 'هیپرتنشن کنترل شده با دارو',
                'diagnosis_date' => '1398-05-20',
                'treatment' => 'ACE inhibitor روزانه',
                'status' => 'active',
                'notes' => 'قبل از هر درمان دندانی فشار خون اندازه‌گیری شود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'condition' => 'آسم خفیف',
                'description' => 'آسم آلرژیک فصلی',
                'diagnosis_date' => '1385-08-10',
                'treatment' => 'اسپری سالبوتامول در صورت نیاز',
                'status' => 'active',
                'notes' => 'در فصل بهار شدت بیشتری دارد',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'condition' => 'دیابت نوع ۲',
                'description' => 'دیابت کنترل شده با رژیم غذایی و دارو',
                'diagnosis_date' => '1392-11-05',
                'treatment' => 'متفورمین و رژیم غذایی',
                'status' => 'active',
                'notes' => 'قند خون باید قبل از درمان‌های طولانی کنترل شود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'condition' => 'میگرن',
                'description' => 'سردردهای میگرنی متناوب',
                'diagnosis_date' => '1396-02-18',
                'treatment' => 'ایبوپروفن در صورت نیاز',
                'status' => 'active',
                'notes' => 'استرس و نور شدید محرک حمله میگرن است',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'condition' => 'اضطراب',
                'description' => 'اختلال اضطراب عمومی',
                'diagnosis_date' => '1400-07-12',
                'treatment' => 'درمان دارویی و روان‌درمانی',
                'status' => 'active',
                'notes' => 'نیاز به محیط آرام در طول درمان دندانی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($medicalHistories as $history) {
            DB::table('medical_histories')->insert($history);
        }
    }
}