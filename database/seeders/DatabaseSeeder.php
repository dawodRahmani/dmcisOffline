<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionsSeeder::class,
            UserSeeder::class,
            Services_seeder::class,
            Patient_seeder::class,
            SettingsSeeder::class,
            
            // Medical and treatment data
            MedicalHistorySeeder::class,
            AppointmentSeeder::class,
            TreatmentPlanSeeder::class,
            // TreatmentPlanItemSeeder::class, // TODO: Fix structure
            
            // Financial data
            // PaymentSeeder::class,  // TODO: Fix structure
            // PaymentItemSeeder::class,  // TODO: Fix structure
            ExpenseSeeder::class,
            
            // Laboratory data
            LaboratorySeeder::class,
            // LabServiceSeeder::class,  // TODO: Fix structure
            // LabOrderSeeder::class,  // TODO: Fix structure  
            // LabOrderItemSeeder::class,  // TODO: Fix structure
            // LabPaymentSeeder::class,  // TODO: Fix structure
            
            // Prescription data
            // PrescriptionSeeder::class,  // TODO: Fix structure
            // PrescriptionItemSeeder::class,  // TODO: Fix structure
            
            // Follow-up and files
            // FollowUpSeeder::class,  // TODO: Fix structure
            // PatientFileSeeder::class,  // TODO: Fix structure
            
            // Configuration
            // ShamsiConfigSeeder::class,  // TODO: Fix structure
        ]);
    }
}
