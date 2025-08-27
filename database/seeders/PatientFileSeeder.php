<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientFileSeeder extends Seeder
{
    public function run(): void
    {
        $patientFiles = [
            [
                'patient_id' => 1,
                'file_name' => 'رادیوگرافی_پانورامیک.jpg',
                'file_path' => 'patient_files/1/radiography/panoramic_1403_06_15.jpg',
                'file_type' => 'image',
                'file_size' => 2048000, // 2MB
                'description' => 'رادیوگرافی پانورامیک قبل از شروع درمان',
                'upload_date' => '1403-06-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 1,
                'file_name' => 'فرم_رضایت_نامه.pdf',
                'file_path' => 'patient_files/1/documents/consent_form.pdf',
                'file_type' => 'document',
                'file_size' => 512000, // 512KB
                'description' => 'فرم رضایت‌نامه امضا شده توسط بیمار',
                'upload_date' => '1403-06-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'file_name' => 'عکس_قبل_درمان.jpg',
                'file_path' => 'patient_files/2/photos/before_treatment.jpg',
                'file_type' => 'image',
                'file_size' => 1536000, // 1.5MB
                'description' => 'عکس دهان و دندان قبل از تمیزکاری',
                'upload_date' => '1403-06-16',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'file_name' => 'عکس_بعد_درمان.jpg',
                'file_path' => 'patient_files/2/photos/after_treatment.jpg',
                'file_type' => 'image',
                'file_size' => 1600000, // 1.6MB
                'description' => 'عکس دهان و دندان بعد از تمیزکاری',
                'upload_date' => '1403-06-16',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'file_name' => 'گزارش_آزمایش_خون.pdf',
                'file_path' => 'patient_files/3/reports/blood_test_report.pdf',
                'file_type' => 'document',
                'file_size' => 300000, // 300KB
                'description' => 'نتایج آزمایش خون قبل از درمان',
                'upload_date' => '1403-06-17',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'file_name' => 'قالب‌گیری_دندان.jpg',
                'file_path' => 'patient_files/4/impressions/dental_impression.jpg',
                'file_type' => 'image',
                'file_size' => 1200000, // 1.2MB
                'description' => 'عکس قالب‌گیری برای ساخت پروتز',
                'upload_date' => '1403-06-18',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'file_name' => 'رنگ‌سنجی_دندان.jpg',
                'file_path' => 'patient_files/5/color_matching/shade_guide.jpg',
                'file_type' => 'image',
                'file_size' => 800000, // 800KB
                'description' => 'تعیین رنگ دندان برای سفیدکردن',
                'upload_date' => '1403-06-19',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($patientFiles as $file) {
            DB::table('patient_files')->insert($file);
        }
    }
}