<?php

namespace Database\Seeders;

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
        app()['cache']->forget('spatie.permission.cache');

        // Create Permissions - Organized by Sections/Pages
        $permissions = [
            // ============================================================================
            // DASHBOARD SECTION
            // ============================================================================
            'dashboard.view',

            // ============================================================================
            // PATIENT MANAGEMENT SECTION
            // Location: /patients, /patientsShow/{id}
            // ============================================================================
            'patient.view',
            'patient.create',
            'patient.edit',
            'patient.delete',

            // Patient Files Management
            'patient.files.view',
            'patient.files.create',
            'patient.files.delete',

            // Patient Medical History
            'patient.medical_history.view',
            'patient.medical_history.create',
            'patient.medical_history.edit',
            'patient.medical_history.delete',

            // Patient Follow-ups
            'patient.follow_ups.view',
            'patient.follow_ups.create',
            'patient.follow_ups.edit',
            'patient.follow_ups.delete',

            // Patient Prescriptions
            'prescription.view',
            'prescription.create',
            'prescription.edit',
            'prescription.delete',

            // Patient Payments
            'payment.view',
            'payment.create',
            'payment.edit',
            'payment.delete',

            // ============================================================================
            // APPOINTMENT MANAGEMENT SECTION
            // Location: /Appointment, /appointment-reminders
            // ============================================================================
            'appointment.view',
            'appointment.create',
            'appointment.edit',
            'appointment.delete',

            // Appointment Reminders
            'appointment.reminders.view',
            'appointment.notifications.view',
            'appointment.notifications.create',
            'appointment.notifications.delete',

            // ============================================================================
            // TREATMENT PLAN SECTION
            // Location: /treatment-plan/{id}, /patients/{patient}/treatment-show
            // ============================================================================
            'treatment_plan.view',
            'treatment_plan.create',
            'treatment_plan.edit',
            'treatment_plan.delete',

            // ============================================================================
            // FINANCIAL MANAGEMENT SECTION
            // Location: /expense
            // ============================================================================
            'expense.view',
            'expense.create',
            'expense.edit',
            'expense.delete',
            'expense.reports.view',
            'expense.reports.export',

            // ============================================================================
            // SERVICES MANAGEMENT SECTION
            // Location: /Services
            // ============================================================================
            'service.view',
            'service.create',
            'service.edit',
            'service.delete',

            // ============================================================================
            // LABORATORY MANAGEMENT SECTION
            // Location: /laboratories, /laboratories/{laboratory}/services, /laboratories/{laboratory}/orders
            // ============================================================================
            'lab.view',
            'lab.create',
            'lab.edit',
            'lab.delete',

            // Laboratory Services
            'lab.services.view',
            'lab.services.create',
            'lab.services.edit',
            'lab.services.delete',

            // Laboratory Orders
            'lab.orders.view',
            'lab.orders.create',
            'lab.orders.edit',
            'lab.orders.delete',
            'lab.orders.payments.view',
            'lab.orders.payments.create',
            'lab.orders.payments.edit',

            // ============================================================================
            // USER MANAGEMENT SECTION
            // Location: /Users
            // ============================================================================
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',

            // ============================================================================
            // ROLES & PERMISSIONS SECTION
            // Location: /roles, /permissions, /role-permissions
            // ============================================================================
            'role.view',
            'role.create',
            'role.edit',
            'role.delete',

            'permission.view',
            'permission.edit',

            'role.permissions.view',
            'role.permissions.assign',

            // ============================================================================
            // SYSTEM ADMINISTRATION SECTION
            // Location: /settings, /shamsi-config, /backups
            // ============================================================================

            // General Settings
            'setting.view',
            'setting.edit',

            // Shamsi Calendar Configuration
            'shamsi.config.view',
            'shamsi.config.edit',

            // Backup & Restore
            'backup.view',
            'backup.create',
            'backup.download',
            'backup.delete',
            'backup.restore',

            // ============================================================================
            // NOTIFICATION SYSTEM SECTION
            // Location: /notifications
            // ============================================================================
            'notification.view',
            'notification.create',
            'notification.read',
            'notification.delete',
            'notification.mark_all_read',

            // Real-time notifications
            'realtime.notifications.view',

            // ============================================================================
            // REPORTS & ANALYTICS SECTION
            // ============================================================================
            'reports.view',
            'reports.export',
            'reports.patient.view',
            'reports.financial.view',
            'reports.treatment.view',

            // ============================================================================
            // PROFILE & PERSONAL SECTION
            // Location: /profile
            // ============================================================================
            'profile.view',
            'profile.edit',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ============================================================================
        // CREATE ROLES AND ASSIGN PERMISSIONS
        // ============================================================================

        // 1. SUPER ADMIN ROLE - Full System Access
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        // 2. ADMIN ROLE - Administrative Access (No System Settings)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminPermissions = [
            'dashboard.view',

            // Patient Management
            'patient.view', 'patient.create', 'patient.edit', 'patient.delete',
            'patient.files.view', 'patient.files.create', 'patient.files.delete',
            'patient.medical_history.view', 'patient.medical_history.create',
            'patient.medical_history.edit', 'patient.medical_history.delete',
            'patient.follow_ups.view', 'patient.follow_ups.create',
            'patient.follow_ups.edit', 'patient.follow_ups.delete',

            // Appointments & Reminders
            'appointment.view', 'appointment.create', 'appointment.edit', 'appointment.delete',
            'appointment.reminders.view', 'appointment.notifications.view',

            // Treatments & Prescriptions
            'treatment_plan.view', 'treatment_plan.create', 'treatment_plan.edit', 'treatment_plan.delete',
            'prescription.view', 'prescription.create', 'prescription.edit', 'prescription.delete',

            // Financial Management
            'payment.view', 'payment.create', 'payment.edit', 'payment.delete',
            'expense.view', 'expense.create', 'expense.edit', 'expense.delete',
            'expense.reports.view', 'expense.reports.export',

            // Services & Lab
            'service.view', 'service.create', 'service.edit', 'service.delete',
            'lab.view', 'lab.create', 'lab.edit', 'lab.delete',
            'lab.services.view', 'lab.services.create', 'lab.services.edit', 'lab.services.delete',
            'lab.orders.view', 'lab.orders.create', 'lab.orders.edit', 'lab.orders.delete',
            'lab.orders.payments.view', 'lab.orders.payments.create', 'lab.orders.payments.edit',

            // Users & Roles (Limited)
            'user.view', 'user.create', 'user.edit',
            'role.view', 'permission.view',

            // Reports & Notifications
            'reports.view', 'reports.export', 'reports.patient.view', 'reports.financial.view', 'reports.treatment.view',
            'notification.view', 'notification.read', 'notification.delete',
            'realtime.notifications.view',

            // Profile
            'profile.view', 'profile.edit',
        ];
        $adminRole->givePermissionTo($adminPermissions);

        // 3. DOCTOR ROLE - Medical Staff Access
        $doctorRole = Role::firstOrCreate(['name' => 'doctor']);
        $doctorPermissions = [
            'dashboard.view',

            // Patient Management (Full access for medical care)
            'patient.view', 'patient.create', 'patient.edit',
            'patient.files.view', 'patient.files.create',
            'patient.medical_history.view', 'patient.medical_history.create',
            'patient.medical_history.edit', 'patient.medical_history.delete',
            'patient.follow_ups.view', 'patient.follow_ups.create',
            'patient.follow_ups.edit', 'patient.follow_ups.delete',

            // Appointments
            'appointment.view', 'appointment.create', 'appointment.edit',
            'appointment.reminders.view', 'appointment.notifications.view',

            // Treatment Plans & Prescriptions (Full medical access)
            'treatment_plan.view', 'treatment_plan.create', 'treatment_plan.edit', 'treatment_plan.delete',
            'prescription.view', 'prescription.create', 'prescription.edit', 'prescription.delete',

            // Payments (View only)
            'payment.view',

            // Lab Orders (Medical staff can manage)
            'lab.orders.view', 'lab.orders.create', 'lab.orders.edit',
            'lab.services.view',

            // Reports (Medical)
            'reports.patient.view', 'reports.treatment.view',

            // Notifications
            'notification.view', 'notification.read', 'realtime.notifications.view',

            // Profile
            'profile.view', 'profile.edit',
        ];
        $doctorRole->givePermissionTo($doctorPermissions);

        // 4. RECEPTIONIST ROLE - Front Desk Operations
        $receptionistRole = Role::firstOrCreate(['name' => 'receptionist']);
        $receptionistPermissions = [
            'dashboard.view',

            // Patient Management (Limited - no medical history editing)
            'patient.view', 'patient.create', 'patient.edit',
            'patient.files.view', 'patient.files.create',
            'patient.medical_history.view',
            'patient.follow_ups.view',

            // Appointments (Full scheduling access)
            'appointment.view', 'appointment.create', 'appointment.edit', 'appointment.delete',
            'appointment.reminders.view', 'appointment.notifications.view',
            'appointment.notifications.create',

            // Payments (Full financial transactions)
            'payment.view', 'payment.create', 'payment.edit', 'payment.delete',

            // Lab Orders (Administrative)
            'lab.orders.view', 'lab.orders.create',
            'lab.orders.payments.view', 'lab.orders.payments.create',

            // Notifications
            'notification.view', 'notification.read', 'realtime.notifications.view',

            // Profile
            'profile.view', 'profile.edit',
        ];
        $receptionistRole->givePermissionTo($receptionistPermissions);

        // 5. ACCOUNTANT ROLE - Financial Management
        $accountantRole = Role::firstOrCreate(['name' => 'accountant']);
        $accountantPermissions = [
            'dashboard.view',

            // Patient Management (View only for billing)
            'patient.view',

            // Appointments (View for billing purposes)
            'appointment.view',

            // Financial Management (Full access)
            'payment.view', 'payment.create', 'payment.edit', 'payment.delete',
            'expense.view', 'expense.create', 'expense.edit', 'expense.delete',
            'expense.reports.view', 'expense.reports.export',

            // Lab Payments
            'lab.orders.payments.view', 'lab.orders.payments.create', 'lab.orders.payments.edit',

            // Financial Reports
            'reports.financial.view', 'reports.export',

            // Profile
            'profile.view', 'profile.edit',
        ];
        $accountantRole->givePermissionTo($accountantPermissions);

        // 6. TECHNICIAN ROLE - Technical Support
        $technicianRole = Role::firstOrCreate(['name' => 'technician']);
        $technicianPermissions = [
            'dashboard.view',

            // System Settings (Limited)
            'setting.view',
            'shamsi.config.view',

            // Backup & Restore
            'backup.view', 'backup.create', 'backup.download',

            // Profile
            'profile.view', 'profile.edit',
        ];
        $technicianRole->givePermissionTo($technicianPermissions);

        // 7. READ ONLY ROLE - View Only Access
        $readOnlyRole = Role::firstOrCreate(['name' => 'read_only']);
        $readOnlyPermissions = [
            'dashboard.view',
            'patient.view',
            'patient.files.view',
            'patient.medical_history.view',
            'patient.follow_ups.view',
            'appointment.view',
            'appointment.reminders.view',
            'treatment_plan.view',
            'prescription.view',
            'payment.view',
            'expense.view',
            'service.view',
            'lab.view', 'lab.services.view', 'lab.orders.view',
            'reports.view', 'reports.patient.view', 'reports.financial.view', 'reports.treatment.view',
            'notification.view', 'notification.read',
            'profile.view',
        ];
        $readOnlyRole->givePermissionTo($readOnlyPermissions);
    }
}
