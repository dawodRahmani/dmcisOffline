<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $appointments = [
            [
                'patient_id' => 1,
                'dentist_id' => 1, // assuming admin user is dentist
                'appointment_date' => '1403-06-15',
                'appointment_time' => '09:00',
                'status' => 'scheduled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'dentist_id' => 1,
                'appointment_date' => '1403-06-16',
                'appointment_time' => '10:30',
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'dentist_id' => 1,
                'appointment_date' => '1403-06-17',
                'appointment_time' => '14:00',
                'status' => 'scheduled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'dentist_id' => 1,
                'appointment_date' => '1403-06-18',
                'appointment_time' => '11:15',
                'status' => 'cancelled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'dentist_id' => 1,
                'appointment_date' => '1403-06-19',
                'appointment_time' => '15:30',
                'status' => 'scheduled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($appointments as $appointment) {
            DB::table('appointments')->insert($appointment);
        }
    }
}