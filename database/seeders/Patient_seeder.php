<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Patient_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = [
            [
                'full_name' => 'Ali',
                'surname' => 'Rahimi',
                'age' => 28,
                'sex' => 'M',
                'marital_status' => 'Single',
                'phone' => '0789001122',
                'blood_type' => 'A+',
                'address' => 'Kabul, Afghanistan',
                'patient_code' => 'PAT001',
            ],
            [
                'full_name' => 'Zahra',
                'surname' => 'Ahmadi',
                'age' => 34,
                'sex' => 'F',
                'marital_status' => 'Married',
                'phone' => '0789334455',
                'blood_type' => 'B+',
                'address' => 'Herat, Afghanistan',
                'patient_code' => 'PAT002',
            ],
            [
                'full_name' => 'Mohammad',
                'surname' => 'Safi',
                'age' => 41,
                'sex' => 'M',
                'marital_status' => 'Married',
                'phone' => '0799887766',
                'blood_type' => 'O+',
                'address' => 'Mazar-i-Sharif, Afghanistan',
                'patient_code' => 'PAT003',
            ],
            [
                'full_name' => 'Laila',
                'surname' => 'Hosseini',
                'age' => 22,
                'sex' => 'F',
                'marital_status' => 'Single',
                'phone' => '0777665544',
                'blood_type' => 'AB-',
                'address' => 'Kandahar, Afghanistan',
                'patient_code' => 'PAT004',
            ],
            [
                'full_name' => 'Sami',
                'surname' => 'Noori',
                'age' => 30,
                'sex' => 'M',
                'marital_status' => 'Single',
                'phone' => '0700123456',
                'blood_type' => 'O-',
                'address' => 'Jalalabad, Afghanistan',
                'patient_code' => 'PAT005',
            ],
        ];

        foreach ($patients as $patient) {
            DB::table('patients')->insert([
                'full_name' => $patient['full_name'],
                'surname' => $patient['surname'],
                'age' => $patient['age'],
                'sex' => $patient['sex'],
                'marital_status' => $patient['marital_status'],
                'phone' => $patient['phone'],
                'blood_type' => $patient['blood_type'],
                'address' => $patient['address'],
                'patient_code' => $patient['patient_code'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
