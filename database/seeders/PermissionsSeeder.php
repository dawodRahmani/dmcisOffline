<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()["cache"]->forget("spatie.permission.cache");

        // Create Permissions
        $permissions = [
            'dashboard.view',

            'patient.view',
            'patient.create',
            'patient.edit',
            'patient.delete',

            'patient.files.view',
            'patient.files.create',
            'patient.files.delete',

            'patient.medical_history.view',
            'patient.medical_history.create',
            'patient.medical_history.edit',
            'patient.medical_history.delete',

            'patient.follow_ups.view',
            'patient.follow_ups.create',
            'patient.follow_ups.edit',
            'patient.follow_ups.delete',

            'appointment.view',
            'appointment.create',
            'appointment.edit',
            'appointment.delete',

            'treatment_plan.view',
            'treatment_plan.create',
            'treatment_plan.edit',
            'treatment_plan.delete',

            'prescription.view',
            'prescription.create',
            'prescription.edit',
            'prescription.delete',

            'payment.view',
            'payment.create',
            'payment.edit',
            'payment.delete',

            'expense.view',
            'expense.create',
            'expense.edit',
            'expense.delete',

            'service.view',
            'service.create',
            'service.edit',
            'service.delete',

            'lab.view',
            'lab.create',
            'lab.edit',
            'lab.delete',
            'lab.services.view',
            'lab.services.create',
            'lab.services.edit',
            'lab.services.delete',
            'lab.orders.view',
            'lab.orders.create',
            'lab.orders.edit',
            'lab.orders.delete',

            'user.view',
            'user.create',
            'user.edit',
            'user.delete',

            'setting.view',
            'setting.edit',

            'role.view',
            'role.create',
            'role.edit',
            'role.delete',

            'permission.view',
            'permission.edit',

            'backup.view',
            'backup.create',
            'backup.download',
            'backup.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles and Assign Permissions

        // Admin Role - Super User
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

     

        // │   php artisan db:seed --class=PermissionsSeeder                                                                                          │
    }
}
