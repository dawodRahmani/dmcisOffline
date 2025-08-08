<?php

namespace App\Console\Commands;

use App\Models\Patient;
use Illuminate\Console\Command;

class CreateTestPatients extends Command
{
    protected $signature = 'test:patients';
    protected $description = 'Create 15 test patients for testing';

    public function handle()
    {
        $this->info('Creating 15 test patients...');

        $patients = [
            [
                'full_name' => 'احمد علی',
                'surname' => 'احمدی',
                'age' => 35,
                'sex' => 'M',
                'marital_status' => 'married',
                'phone' => '0701234567',
                'blood_type' => 'O+',
                'address' => 'کابل، افغانستان',
            ],
            [
                'full_name' => 'فاطمه',
                'surname' => 'حسینی',
                'age' => 28,
                'sex' => 'F',
                'marital_status' => 'single',
                'phone' => '0709876543',
                'blood_type' => 'A+',
                'address' => 'هرات، افغانستان',
            ],
            [
                'full_name' => 'محمد رضا',
                'surname' => 'کریمی',
                'age' => 42,
                'sex' => 'M',
                'marital_status' => 'married',
                'phone' => '0705551234',
                'blood_type' => 'B+',
                'address' => 'مزار شریف، افغانستان',
            ],
            [
                'full_name' => 'عائشه',
                'surname' => 'نوری',
                'age' => 25,
                'sex' => 'F',
                'marital_status' => 'single',
                'phone' => '0707778888',
                'blood_type' => 'AB+',
                'address' => 'کندهار، افغانستان',
            ],
            [
                'full_name' => 'علی رضا',
                'surname' => 'صادقی',
                'age' => 50,
                'sex' => 'M',
                'marital_status' => 'married',
                'phone' => '0701112233',
                'blood_type' => 'O-',
                'address' => 'جلال آباد، افغانستان',
            ],
            [
                'full_name' => 'مریم',
                'surname' => 'رحیمی',
                'age' => 33,
                'sex' => 'F',
                'marital_status' => 'married',
                'phone' => '0704445566',
                'blood_type' => 'A-',
                'address' => 'بامیان، افغانستان',
            ],
            [
                'full_name' => 'حسن',
                'surname' => 'محمدی',
                'age' => 38,
                'sex' => 'M',
                'marital_status' => 'divorced',
                'phone' => '0708889999',
                'blood_type' => 'B-',
                'address' => 'پروان، افغانستان',
            ],
            [
                'full_name' => 'زهرا',
                'surname' => 'احمدی',
                'age' => 29,
                'sex' => 'F',
                'marital_status' => 'single',
                'phone' => '0702223344',
                'blood_type' => 'AB-',
                'address' => 'غزنی، افغانستان',
            ],
            [
                'full_name' => 'عبدالله',
                'surname' => 'خان',
                'age' => 45,
                'sex' => 'M',
                'marital_status' => 'married',
                'phone' => '0706667788',
                'blood_type' => 'O+',
                'address' => 'لغمان، افغانستان',
            ],
            [
                'full_name' => 'خدیجه',
                'surname' => 'اسماعیلی',
                'age' => 31,
                'sex' => 'F',
                'marital_status' => 'married',
                'phone' => '0703334455',
                'blood_type' => 'A+',
                'address' => 'تخار، افغانستان',
            ],
            [
                'full_name' => 'یوسف',
                'surname' => 'حکیمی',
                'age' => 22,
                'sex' => 'M',
                'marital_status' => 'single',
                'phone' => '0705556677',
                'blood_type' => 'B+',
                'address' => 'کاپیسا، افغانستان',
            ],
            [
                'full_name' => 'سکینه',
                'surname' => 'فیضی',
                'age' => 27,
                'sex' => 'F',
                'marital_status' => 'single',
                'phone' => '0708887799',
                'blood_type' => 'AB+',
                'address' => 'پنجشیر، افغانستان',
            ],
            [
                'full_name' => 'عمر',
                'surname' => 'ناصری',
                'age' => 55,
                'sex' => 'M',
                'marital_status' => 'widowed',
                'phone' => '0701119922',
                'blood_type' => 'O-',
                'address' => 'وردک، افغانستان',
            ],
            [
                'full_name' => 'رقیه',
                'surname' => 'قادری',
                'age' => 40,
                'sex' => 'F',
                'marital_status' => 'divorced',
                'phone' => '0704448822',
                'blood_type' => 'A-',
                'address' => 'بلخ، افغانستان',
            ],
            [
                'full_name' => 'طارق',
                'surname' => 'عبدی',
                'age' => 36,
                'sex' => 'M',
                'marital_status' => 'married',
                'phone' => '0707773366',
                'blood_type' => 'B-',
                'address' => 'فراه، افغانستان',
            ],
        ];

        foreach ($patients as $index => $patientData) {
            $patientData['patient_code'] = 'P' . uniqid();
            
            try {
                Patient::create($patientData);
                $this->info(($index + 1) . '. Created patient: ' . $patientData['full_name'] . ' ' . $patientData['surname']);
            } catch (\Exception $e) {
                $this->error('Failed to create patient: ' . $patientData['full_name'] . ' - ' . $e->getMessage());
            }
        }

        $this->info('✅ Finished creating test patients!');
        $this->info('Total patients in database: ' . Patient::count());
        
        return 0;
    }
}