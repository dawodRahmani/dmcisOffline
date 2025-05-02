<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\Authcontroller;

Route::get('/', function () {
    return redirect()->route('login');
}); 

// Route::Post('/register', [\App\Http\Controllers\Authcontroller::class, 'register'])
//     ->name('register');

    // Route::Post('/login', [\App\Http\Controllers\Authcontroller::class, 'login'])
    // ->name('login');

 
Route::middleware(['auth:sanctum','loc',config('jetstream.auth_session'),'verified',
])->group(function () {
    Route::get('/dashboard', function () {return view('admin.dashboard');})->name('dashboard');
//    Route::get('/register', [PatientController::class, 'register'])->name('register');
// Route::get('/Patient', function () {return view('admin.patient.index');})->name('Patient');

Route::get('/patients', [PatientController::class , 'index'])->name('patients.index'); // Add this line



    Route::get('lang/{locale}', function ($locale) {
        if (!in_array($locale, ['en', 'fa', 'pa'])) {
            abort(400);
        }
        Session()->put('locale', $locale);
        App()->setLocale($locale);
    
        return redirect()->back();
    })->name('setLocale');
});

