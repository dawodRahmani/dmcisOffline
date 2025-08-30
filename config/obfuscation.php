<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Obfuscation Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the code obfuscation system used to protect source
    | code before distribution.
    |
    */

    'enabled' => env('OBFUSCATION_ENABLED', true),
    
    'backup_path' => storage_path('app/obfuscation_backup'),
    
    'obfuscation_method' => 'simple', // simple, advanced
    
    /*
    |--------------------------------------------------------------------------
    | Excluded Files and Directories
    |--------------------------------------------------------------------------
    |
    | Files and directories that should never be obfuscated to maintain
    | system functionality and security.
    |
    */

    'excluded_files' => [
        // Core system files
        'bootstrap/app.php',
        'bootstrap/providers.php',
        'config/**/*.php',
        'routes/**/*.php',
        '.env*',
        'composer.json',
        'composer.lock',
        'package.json',
        'artisan',
        
        // Database
        'database/**/*.php',
        'database/database.sqlite',
        
        // Storage and cache
        'storage/**/*',
        'bootstrap/cache/**/*',
        'public/**/*',
        
        // Frontend files
        'resources/views/**/*.blade.php',
        'resources/js/**/*',
        'resources/css/**/*',
        'resources/sass/**/*',
        
        // Language files
        'lang/**/*.php',
        
        // Dependencies
        'vendor/**/*',
        'node_modules/**/*',
        
        // Critical system components
        'app/Services/LicenseService.php',
        'app/Http/Middleware/CheckLicense.php',
        'app/Http/Controllers/LicenseController.php',
        'app/Http/Controllers/ObfuscationController.php',
        
        // Models that might be referenced in migrations
        'app/Models/User.php',
        'app/Models/Patient.php',
        'app/Models/Appointment.php',
        'app/Models/Setting.php',
        'app/Models/SystemLicense.php',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Obfuscation Settings
    |--------------------------------------------------------------------------
    */

    'remove_comments' => true,
    'compress_whitespace' => true,
    'add_headers' => true,
    'preserve_line_numbers' => false,
    
    /*
    |--------------------------------------------------------------------------
    | Safety Settings
    |--------------------------------------------------------------------------
    */

    'create_backup' => true,
    'test_after_obfuscation' => true,
    'clear_caches' => true,
    'log_operations' => true,
];