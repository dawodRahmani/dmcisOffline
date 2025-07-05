<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate([], [
            'clinic_name' => 'My Clinic',
            'clinic_address' => '123 Main St',
            'phone_number' => '555-555-5555',
            'email' => 'info@example.com',
            'website' => 'https://example.com',
            'working_hours' => 'Mon-Fri: 9am-5pm',
            'time_zone' => 'UTC',
        ]);
    }
}
