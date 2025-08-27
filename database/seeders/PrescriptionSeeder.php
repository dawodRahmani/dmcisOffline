<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $prescriptions = [
            [
                'patient_id' => 1,
                'appointment_id' => 1,
                'prescription_date' => '1403-06-15',
                'notes' => 'بعد از معاینه و تشخیص عفونت دندان',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'appointment_id' => 2,
                'prescription_date' => '1403-06-16',
                'notes' => 'برای کاهش التهاب بعد از جرم‌گیری',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'appointment_id' => 3,
                'prescription_date' => '1403-06-17',
                'notes' => 'قبل از شروع درمان پرکردن دندان',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'appointment_id' => 5,
                'prescription_date' => '1403-06-19',
                'notes' => 'برای کاهش حساسیت قبل از بلیچینگ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($prescriptions as $prescription) {
            DB::table('prescriptions')->insert($prescription);
        }
    }
}