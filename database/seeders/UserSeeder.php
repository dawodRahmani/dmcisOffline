<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456789'),
            'rolename' => 'admin',
        ]);
        $admin->assignRole('admin');

        $doctor = User::factory()->create([
            'name' => 'doctor',
            'email' => 'doctor@gmail.com',
            'password' => bcrypt('123456789'),
            'rolename' => 'doctor',
        ]);
        $doctor->assignRole('doctor');

        User::factory(10)->create([
            'rolename' => 'doctor',
        ])->each(function (User $user) {
            $user->assignRole('doctor');
        });
    }
}
