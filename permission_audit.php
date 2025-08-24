<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;

$app = Application::configure(basePath: __DIR__)
    ->withRouting(
        web: __DIR__.'/routes/web.php',
        api: __DIR__.'/routes/api.php',
        commands: __DIR__.'/routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (\Illuminate\Foundation\Configuration\Middleware $middleware) {
        $middleware->alias([
            'loc' => \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (\Illuminate\Foundation\Configuration\Exceptions $exceptions) {})
    ->create();

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get all permissions from seeder
$seederPermissions = [
    'dashboard.view',
    
    // Patient Management
    'patient.view', 'patient.create', 'patient.edit', 'patient.delete',
    'patient.files.view', 'patient.files.create', 'patient.files.delete',
    'patient.medical_history.view', 'patient.medical_history.create', 'patient.medical_history.edit', 'patient.medical_history.delete',
    'patient.follow_ups.view', 'patient.follow_ups.create', 'patient.follow_ups.edit', 'patient.follow_ups.delete',
    
    // Prescriptions
    'prescription.view', 'prescription.create', 'prescription.edit', 'prescription.delete',
    
    // Appointments
    'appointment.view', 'appointment.create', 'appointment.edit', 'appointment.delete',
    'appointment.reminders.view', 'appointment.notifications.view', 'appointment.notifications.create', 'appointment.notifications.delete',
    
    // Treatment Plans
    'treatment_plan.view', 'treatment_plan.create', 'treatment_plan.edit', 'treatment_plan.delete',
    
    // Payments
    'payment.view', 'payment.create', 'payment.edit', 'payment.delete',
    
    // Expenses
    'expense.view', 'expense.create', 'expense.edit', 'expense.delete', 'expense.reports.view', 'expense.reports.export',
    
    // Services
    'service.view', 'service.create', 'service.edit', 'service.delete',
    
    // Laboratory
    'lab.view', 'lab.create', 'lab.edit', 'lab.delete',
    'lab.services.view', 'lab.services.create', 'lab.services.edit', 'lab.services.delete',
    'lab.orders.view', 'lab.orders.create', 'lab.orders.edit', 'lab.orders.delete',
    'lab.orders.payments.view', 'lab.orders.payments.create', 'lab.orders.payments.edit',
    
    // Users
    'user.view', 'user.create', 'user.edit', 'user.delete',
    
    // Roles & Permissions
    'role.view', 'role.create', 'role.edit', 'role.delete',
    'permission.view', 'permission.edit',
    'role.permissions.view', 'role.permissions.assign',
    
    // Settings
    'setting.view', 'setting.edit',
    'shamsi.config.view', 'shamsi.config.edit',
    
    // Backup
    'backup.view', 'backup.create', 'backup.download', 'backup.delete', 'backup.restore',
    
    // Notifications
    'notification.view', 'notification.create', 'notification.read', 'notification.delete', 'notification.mark_all_read',
    'realtime.notifications.view',
    
    // Reports
    'reports.view', 'reports.export', 'reports.patient.view', 'reports.financial.view', 'reports.treatment.view',
    
    // Profile
    'profile.view', 'profile.edit',
];

$foundPermissions = [];
$searchDirs = ['app/', 'resources/views/', 'routes/'];

echo "=== PERMISSION AUDIT REPORT ===\n\n";

// Function to search for permission usage in files
function searchInFiles($directory, $permissions, &$found) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    
    foreach ($iterator as $file) {
        if ($file->isFile() && (
            $file->getExtension() === 'php' || 
            $file->getExtension() === 'blade'
        )) {
            $content = file_get_contents($file->getPathname());
            
            foreach ($permissions as $permission) {
                // Search for various permission check patterns
                $patterns = [
                    "/->can\s*\(\s*['\"]" . preg_quote($permission, '/') . "['\"]\s*\)/",
                    "/auth\(\)->user\(\)->can\s*\(\s*['\"]" . preg_quote($permission, '/') . "['\"]\s*\)/",
                    "/@can\s*\(\s*['\"]" . preg_quote($permission, '/') . "['\"]\s*\)/",
                    "/Gate::allows\s*\(\s*['\"]" . preg_quote($permission, '/') . "['\"]\s*\)/",
                    "/\\\$this->authorize\s*\(\s*['\"]" . preg_quote($permission, '/') . "['\"]\s*\)/",
                    "/abort_unless.*can\s*\(\s*['\"]" . preg_quote($permission, '/') . "['\"]\s*\)/",
                    "/hasPermissionTo\s*\(\s*['\"]" . preg_quote($permission, '/') . "['\"]\s*\)/",
                ];
                
                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $content)) {
                        if (!isset($found[$permission])) {
                            $found[$permission] = [];
                        }
                        $found[$permission][] = $file->getPathname();
                        break; // Found in this file, no need to check other patterns
                    }
                }
            }
        }
    }
}

// Search in all directories
foreach ($searchDirs as $dir) {
    if (is_dir($dir)) {
        echo "Searching in $dir...\n";
        searchInFiles($dir, $seederPermissions, $foundPermissions);
    }
}

echo "\n=== RESULTS ===\n\n";

$implementedCount = count($foundPermissions);
$totalCount = count($seederPermissions);
$unimplementedCount = $totalCount - $implementedCount;

echo "SUMMARY:\n";
echo "- Total permissions in seeder: $totalCount\n";
echo "- Permissions found in code: $implementedCount\n";
echo "- Unimplemented permissions: $unimplementedCount\n\n";

echo "IMPLEMENTED PERMISSIONS:\n";
echo str_repeat("=", 50) . "\n";
foreach ($foundPermissions as $permission => $files) {
    echo "✓ $permission\n";
    foreach ($files as $file) {
        echo "  - " . str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $file) . "\n";
    }
    echo "\n";
}

echo "\nUNIMPLEMENTED PERMISSIONS:\n";
echo str_repeat("=", 50) . "\n";
$unimplemented = array_diff($seederPermissions, array_keys($foundPermissions));
foreach ($unimplemented as $permission) {
    echo "✗ $permission\n";
}

echo "\n=== RECOMMENDATIONS ===\n";
echo "1. Review unimplemented permissions and add appropriate checks\n";
echo "2. Consider if some permissions are intentionally unused\n";
echo "3. Add middleware or gate checks for missing permissions\n";
echo "4. Update controllers and Livewire components with proper authorization\n";