<?php

namespace App\Livewire;

use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public $clinic_name;

    public $logo;

    public $clinic_address;

    public $phone_number;

    public $email;

    public $current_logo_path;

    public $calendar_type;

    // Storage and system management properties
    public $storageStats = [];
    public $systemInfo = [];

    public function mount()
    {
        abort_unless(auth()->user()->can('setting.view'), 403);
        $setting = Setting::first();
        if ($setting) {
            $this->clinic_name = $setting->clinic_name;
            $this->clinic_address = $setting->clinic_address;
            $this->phone_number = $setting->phone_number;
            $this->email = $setting->email;
            $this->current_logo_path = $setting->logo_path;
            $this->calendar_type = $setting->calendar_type;
        }
        
        $this->loadStorageStats();
        $this->loadSystemInfo();
    }

    protected function rules()
    {
        return [
            'clinic_name' => 'required|string|max:255',
            'logo' => 'nullable|image',
            'clinic_address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'calendar_type' => 'required|in:AD,shamsi',
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->logo) {
            $validated['logo_path'] = $this->logo->store('logos', 'public');
        }

        $setting = Setting::first();
        if ($setting) {
            $setting->update($validated);
        } else {
            $setting = Setting::create($validated);
        }

        $this->current_logo_path = $setting->logo_path;
        session()->flash('message', __('settings.settings_updated'));
    }

    public function loadStorageStats()
    {
        try {
            $storagePath = storage_path('app/public');
            $this->storageStats = [
                'total_size' => $this->getDirectorySize($storagePath),
                'total_files' => $this->countFiles($storagePath),
                'logos_size' => $this->getDirectorySize($storagePath . '/logos'),
                'logos_count' => $this->countFiles($storagePath . '/logos'),
                'patient_files_size' => $this->getDirectorySize($storagePath . '/patient-files'),
                'patient_files_count' => $this->countFiles($storagePath . '/patient-files'),
                'backups_size' => $this->getDirectorySize(storage_path('app/backups')),
                'backups_count' => $this->countFiles(storage_path('app/backups')),
            ];
        } catch (\Exception $e) {
            $this->storageStats = ['error' => 'Unable to load storage statistics'];
        }
    }

    public function loadSystemInfo()
    {
        try {
            $this->systemInfo = [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'environment' => app()->environment(),
                'debug_mode' => config('app.debug') ? 'Enabled' : 'Disabled',
                'timezone' => config('app.timezone'),
                'locale' => app()->getLocale(),
                'maintenance_mode' => app()->isDownForMaintenance() ? 'Yes' : 'No',
            ];
        } catch (\Exception $e) {
            $this->systemInfo = ['error' => 'Unable to load system information'];
        }
    }

    private function getDirectorySize($path)
    {
        if (!is_dir($path)) {
            return '0 B';
        }

        $size = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }

        return $this->formatBytes($size);
    }

    private function countFiles($path)
    {
        if (!is_dir($path)) {
            return 0;
        }

        $count = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $count++;
            }
        }

        return $count;
    }

    private function formatBytes($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = $bytes > 0 ? floor(log($bytes, 1024)) : 0;
        return number_format($bytes / pow(1024, $power), 2) . ' ' . $units[$power];
    }

    // Storage Management Actions
    public function createStorageLink()
    {
        try {
            Artisan::call('storage:link');
            session()->flash('message', 'Storage link created successfully!');
            $this->loadStorageStats();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create storage link: ' . $e->getMessage());
        }
    }

    public function clearLogos()
    {
        try {
            $logoPath = storage_path('app/public/logos');
            if (is_dir($logoPath)) {
                File::cleanDirectory($logoPath);
                session()->flash('message', 'Logo storage cleared successfully!');
                $this->loadStorageStats();
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear logos: ' . $e->getMessage());
        }
    }

    public function clearPatientFiles()
    {
        try {
            $patientFilesPath = storage_path('app/public/patient-files');
            if (is_dir($patientFilesPath)) {
                File::cleanDirectory($patientFilesPath);
                session()->flash('message', 'Patient files storage cleared successfully!');
                $this->loadStorageStats();
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear patient files: ' . $e->getMessage());
        }
    }

    public function clearOldBackups()
    {
        try {
            $backupPath = storage_path('app/backups');
            if (is_dir($backupPath)) {
                $files = File::files($backupPath);
                $deletedCount = 0;
                
                foreach ($files as $file) {
                    // Delete backups older than 30 days
                    if ($file->getMTime() < time() - (30 * 24 * 60 * 60)) {
                        File::delete($file->getPathname());
                        $deletedCount++;
                    }
                }
                
                session()->flash('message', "Cleared $deletedCount old backup(s) successfully!");
                $this->loadStorageStats();
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear old backups: ' . $e->getMessage());
        }
    }

    // Cache Management Actions
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            session()->flash('message', 'Application cache cleared successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    public function clearConfigCache()
    {
        try {
            Artisan::call('config:clear');
            session()->flash('message', 'Configuration cache cleared successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear config cache: ' . $e->getMessage());
        }
    }

    public function clearRouteCache()
    {
        try {
            Artisan::call('route:clear');
            session()->flash('message', 'Route cache cleared successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear route cache: ' . $e->getMessage());
        }
    }

    public function clearViewCache()
    {
        try {
            Artisan::call('view:clear');
            session()->flash('message', 'View cache cleared successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear view cache: ' . $e->getMessage());
        }
    }

    public function optimizeApplication()
    {
        try {
            Artisan::call('optimize');
            session()->flash('message', 'Application optimized successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to optimize application: ' . $e->getMessage());
        }
    }

    public function clearAllCaches()
    {
        try {
            Artisan::call('optimize:clear');
            session()->flash('message', 'All caches cleared successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to clear all caches: ' . $e->getMessage());
        }
    }

    // System Maintenance Actions
    public function runMigrations()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            session()->flash('message', 'Database migrations completed successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to run migrations: ' . $e->getMessage());
        }
    }

    public function generateAppKey()
    {
        try {
            Artisan::call('key:generate');
            session()->flash('message', 'Application key generated successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to generate app key: ' . $e->getMessage());
        }
    }

    public function refreshSystemStats()
    {
        $this->loadStorageStats();
        $this->loadSystemInfo();
        session()->flash('message', 'System statistics refreshed!');
    }

    public function render()
    {
        return view('livewire.settings');
    }
}
