<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate([], [
            'clinic_name' => 'My Clinic',
            'clinic_address' => '123 Main St',
            'phone_number' => '555-555-5555',
            'email' => 'info@example.com',
        ]);
    }
}
