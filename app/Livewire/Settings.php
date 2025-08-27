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
                'logos_size' => $this->getDirectorySize($storagePath.'/logos'),
                'logos_count' => $this->countFiles($storagePath.'/logos'),
                'patient_files_size' => $this->getDirectorySize($storagePath.'/patient-files'),
                'patient_files_count' => $this->countFiles($storagePath.'/patient-files'),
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
        if (! is_dir($path)) {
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
        if (! is_dir($path)) {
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

        return number_format($bytes / pow(1024, $power), 2).' '.$units[$power];
    }

    // Storage Management Actions
    public function createStorageLink()
    {
        try {
            Artisan::call('storage:link');
            session()->flash('message', 'Storage link created successfully!');
            $this->loadStorageStats();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create storage link: '.$e->getMessage());
        }
    }

    public function deleteStorageLink()
    {
        try {
            $linkPath = public_path('storage');

            if (file_exists($linkPath)) {
                if (PHP_OS_FAMILY === 'Windows') {
                    // On Windows, use system command to remove directory junction
                    $windowsPath = str_replace('/', '\\', $linkPath);

                    // Try multiple methods to remove the junction
                    $commands = [
                        'rmdir /S /Q "'.$windowsPath.'"',  // Force remove with subdirectories
                        'rd /S /Q "'.$windowsPath.'"',     // Alternative command
                        'del /F /Q "'.$windowsPath.'"',     // Force delete as file
                    ];

                    $success = false;
                    $lastError = '';

                    foreach ($commands as $command) {
                        $result = shell_exec($command.' 2>&1');
                        $lastError = $result;

                        // Check if deletion was successful
                        if (! file_exists($linkPath)) {
                            $success = true;
                            break;
                        }

                        // Small delay before trying next command
                        usleep(100000); // 0.1 seconds
                    }

                    if ($success) {
                        session()->flash('message', 'Storage link deleted successfully!');
                    } else {
                        session()->flash('error', 'Failed to delete storage link. Error: '.($lastError ?: 'Directory junction could not be removed'));
                    }
                } else {
                    // On Unix-like systems
                    if (is_link($linkPath)) {
                        // It's a symbolic link, safe to unlink
                        unlink($linkPath);
                        session()->flash('message', 'Storage link deleted successfully!');
                    } elseif (is_dir($linkPath)) {
                        // It's a directory, need to remove recursively
                        $this->removeDirectoryRecursively($linkPath);
                        session()->flash('message', 'Storage directory deleted successfully!');
                    } elseif (file_exists($linkPath)) {
                        // It's a file, remove it
                        unlink($linkPath);
                        session()->flash('message', 'Storage link deleted successfully!');
                    } else {
                        session()->flash('error', 'Storage link path exists but type is unknown.');
                    }
                }

                $this->loadStorageStats();
            } else {
                session()->flash('error', 'Storage link does not exist.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete storage link: '.$e->getMessage());
        }
    }

    private function removeDirectoryRecursively(string $dirPath): void
    {
        if (!is_dir($dirPath)) {
            return;
        }

        try {
            // Use Laravel's File facade for safe recursive directory removal
            File::deleteDirectory($dirPath);
        } catch (\Exception $e) {
            // If Laravel's method fails, try native PHP approach
            $this->deleteDirectoryNative($dirPath);
        }
    }

    private function deleteDirectoryNative(string $dirPath): void
    {
        if (!is_dir($dirPath)) {
            return;
        }

        $files = array_diff(scandir($dirPath), ['.', '..']);
        
        foreach ($files as $file) {
            $filePath = $dirPath . DIRECTORY_SEPARATOR . $file;
            
            if (is_dir($filePath)) {
                $this->deleteDirectoryNative($filePath);
            } else {
                unlink($filePath);
            }
        }
        
        rmdir($dirPath);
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
