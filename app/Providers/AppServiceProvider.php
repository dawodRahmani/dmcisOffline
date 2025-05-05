<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::component('patient-files', \App\Livewire\PatientFiles::class);
        Livewire::component('patient-medical-history', \App\Livewire\PatientMedicalHistory::class);
    }
}
