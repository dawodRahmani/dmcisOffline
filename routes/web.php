<?php

use App\Http\Controllers\Appointment;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LicenseController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/about', 'about')->name('about');

// Route::Post('/register', [\App\Http\Controllers\Authcontroller::class, 'register'])
//     ->name('register');

// Route::Post('/login', [\App\Http\Controllers\Authcontroller::class, 'login'])
// ->name('login');

Route::middleware(['auth:sanctum', 'loc','check.license', config('jetstream.auth_session'), 'verified',
])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    //    Route::get('/register', [PatientController::class, 'register'])->name('register');
    // Route::get('/Patient', function () {return view('admin.patient.index');})->name('Patient');

    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index'); // Add this line
    Route::get('/patientsShow/{id}', [PatientController::class, 'patientsShow'])->name('patients.show'); // Add this line

    Route::get('/Appointment', [Appointment::class, 'index'])->name('Appointment.index'); // Add this line
    Route::get('/Services', [Appointment::class, 'Services'])->name('Services.index'); // Add this line

    Route::get('/Users', [Appointment::class, 'Users'])->name('Users.index'); // Add this line
    Route::view('/profile', 'admin.profile')->name('profile');
    Route::get('/roles', function () {
        return view('admin.Roles');
    })->name('roles.index');
    Route::get('/permissions', function () {
        return view('admin.Permissions');
    })->name('permissions.index');
    Route::get('/role-permissions', function () {
        return view('admin.RolePermissions');
    })->name('role-permissions.index');
    Route::get('/treatment-plan/{id}', [Appointment::class, 'treatmentPlan'])->name('treatment-plan.create'); // Add this line
    Route::get('/treatment-plan/{plan}/edit', [Appointment::class, 'editTreatmentPlan'])->name('treatment-plan.edit');
    Route::get('/patients/{patient}/treatment-show/{treatmentPlan?}', [PatientController::class, 'treatmentShow'])
        ->where('patient', '[0-9]+')
        ->where('treatmentPlan', '[0-9]+')
        ->name('treatment.show');
    Route::get('/expense', [Appointment::class, 'expense'])->name('expense.index'); // Add this line
    Route::get('/laboratories', [Appointment::class, 'laboratories'])->name('Laboratories.index');
    Route::get('/laboratories/{laboratory}/services', [Appointment::class, 'labServices'])->name('Laboratories.services');
    Route::get('/laboratories/{laboratory}/orders', [Appointment::class, 'labOrders'])->name('Laboratories.orders');
    Route::get('/laboratories/{laboratory}/orders/{order}', [Appointment::class, 'labOrderShow'])->name('LabOrders.show');
    Route::get('/laboratories/{laboratory}/orders/{order}/edit', [Appointment::class, 'labOrderEdit'])->name('LabOrders.edit');

    Route::get('/settings', function () {
        return view('admin.Settings');
    })->name('settings.index');


    Route::get('/backups/download/{file}', function ($file) {
        $path = storage_path('app/'.$file);

        if (! File::exists($path)) {
            abort(404, 'Backup file not found.');
        }

        return response()->download($path);
    })->where('file', '.*')->name('backups.download');

    // Notification routes
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/{id}/delete', [\App\Http\Controllers\NotificationController::class, 'deleteNotification'])->name('notifications.delete');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    // Appointment Reminder routes
    Route::get('/appointment-reminders', function () {
        return view('admin.appointment-reminders');
    })->name('appointment-reminders.index');

    Route::get('lang/{locale}', function ($locale) {
        if (! in_array($locale, ['en', 'fa', 'pa'])) {
            abort(400);
        }
        Session()->put('locale', $locale);
        App()->setLocale($locale);

        return redirect()->back();
    })->name('setLocale');




});
    // 

    // License routes
Route::middleware(['web', 'auth'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/license', [LicenseController::class, 'show'])->name('license.show');
        Route::post('/license/upload', [LicenseController::class, 'upload'])->name('license.upload');
        Route::get('/license/create', [LicenseController::class, 'createForm'])->name('license.create.form');
        Route::post('/license/create', [LicenseController::class, 'create'])->name('license.create');
    });
    
    Route::get('/license-required', [LicenseController::class, 'required'])->name('license.required');
    Route::get('/license-violation', [LicenseController::class, 'violation'])->name('license.violation');
});

// Hidden obfuscation routes - only for development/distribution preparation
Route::middleware(['web', 'auth'])->group(function () {
    // Hidden route: /admin/secret-obfuscation-dcmis-2024
    Route::prefix('admin')->group(function () {
        Route::get('/secret-obfuscation-dcmis-2024', [\App\Http\Controllers\ObfuscationController::class, 'index'])
            ->name('admin.obfuscate.index');
        Route::post('/secret-obfuscation-dcmis-2024/process', [\App\Http\Controllers\ObfuscationController::class, 'obfuscate'])
            ->name('admin.obfuscate.process');
        Route::post('/secret-obfuscation-dcmis-2024/restore', [\App\Http\Controllers\ObfuscationController::class, 'restore'])
            ->name('admin.obfuscate.restore');
    });
});














