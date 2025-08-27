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
        // Prevent session invalidation by wrapping in try-catch and avoiding fatal errors
        $originalErrorReporting = error_reporting();
        error_reporting(E_ERROR | E_PARSE); // Only report fatal errors during this operation
        
        try {
            $linkPath = public_path('storage');
            $linkExists = file_exists($linkPath);
            
            \Log::info('Storage link deletion attempt', [
                'path' => $linkPath,
                'exists' => $linkExists,
                'is_link' => $linkExists ? is_link($linkPath) : false,
                'is_dir' => $linkExists ? is_dir($linkPath) : false,
                'is_readable' => $linkExists ? is_readable($linkPath) : false,
                'is_writable' => $linkExists ? is_writable($linkPath) : false,
                'user' => function_exists('get_current_user') ? get_current_user() : 'unknown',
            ]);

            if (!$linkExists) {
                session()->flash('message', 'Storage link does not exist or was already deleted.');
                return;
            }

            $deleted = false;
            $errorMessage = '';
            $skipDeletion = false;

            // Pre-check: If it's not writable and we can't change permissions, skip deletion
            if (is_dir($linkPath) && !is_writable($linkPath)) {
                $canChangePerms = @chmod($linkPath, 0755);
                if (!$canChangePerms || !is_writable($linkPath)) {
                    $skipDeletion = true;
                    $errorMessage = 'Directory is not writable and permissions cannot be changed. Contact your hosting provider.';
                }
            }

            if (!$skipDeletion) {
                if (PHP_OS_FAMILY === 'Windows') {
                    // Windows handling
                    if (function_exists('shell_exec')) {
                        $windowsPath = str_replace('/', '\\', $linkPath);
                        $commands = [
                            'rmdir /S /Q "'.$windowsPath.'"',
                            'rd /S /Q "'.$windowsPath.'"',
                        ];

                        foreach ($commands as $command) {
                            $result = @shell_exec($command.' 2>&1');
                            if (!file_exists($linkPath)) {
                                $deleted = true;
                                break;
                            }
                        }
                    }
                } else {
                    // Enhanced Unix/Linux handling for shared hosting
                    if (is_link($linkPath)) {
                        // It's a symbolic link
                        $deleted = @unlink($linkPath);
                        if (!$deleted) {
                            $errorMessage = 'Failed to unlink symbolic link - permission denied';
                        }
                    } elseif (is_dir($linkPath)) {
                        // Try approaches in order of safety
                        $approaches = [
                            'simple_rmdir_if_empty',
                            'laravel_file_facade',
                            'native_recursive_safe',
                            'system_command_safe'
                        ];

                        foreach ($approaches as $approach) {
                            try {
                                switch ($approach) {
                                    case 'simple_rmdir_if_empty':
                                        // Try simple rmdir first (for empty directories)
                                        $files = @scandir($linkPath);
                                        if ($files && count($files) <= 2) { // Only . and ..
                                            $deleted = @rmdir($linkPath);
                                            if ($deleted) break;
                                        }
                                        continue 2;
                                        
                                    case 'laravel_file_facade':
                                        File::deleteDirectory($linkPath);
                                        break;
                                        
                                    case 'native_recursive_safe':
                                        $this->deleteDirectoryNativeWithPermissions($linkPath);
                                        break;
                                        
                                    case 'system_command_safe':
                                        // Only try if shell functions are available and we're confident
                                        if (function_exists('shell_exec') && is_readable($linkPath)) {
                                            $escapedPath = escapeshellarg($linkPath);
                                            $result = @shell_exec("rm -rf $escapedPath 2>&1");
                                            // Don't throw exception, just check result
                                            if (file_exists($linkPath)) {
                                                continue 2; // Try next approach
                                            }
                                        } else {
                                            continue 2;
                                        }
                                        break;
                                }
                                
                                // Check if deletion was successful
                                if (!file_exists($linkPath)) {
                                    $deleted = true;
                                    \Log::info("Storage directory deleted using: $approach");
                                    break;
                                }
                            } catch (\Throwable $e) {
                                // Use \Throwable to catch any error without crashing
                                \Log::warning("Storage deletion approach '$approach' failed: " . $e->getMessage());
                                $errorMessage = $e->getMessage();
                                continue; // Try next approach
                            }
                        }
                    } elseif (file_exists($linkPath)) {
                        // It's a file
                        $deleted = @unlink($linkPath);
                        if (!$deleted) {
                            $errorMessage = 'Failed to delete file - permission denied';
                        }
                    }
                }
            }

            // Final verification and user feedback
            $stillExists = file_exists($linkPath);
            
            if ($deleted && !$stillExists) {
                session()->flash('message', 'Storage link deleted successfully!');
                \Log::info('Storage link deletion successful');
            } elseif ($skipDeletion) {
                session()->flash('error', 'Cannot delete storage link: ' . $errorMessage);
                \Log::warning('Storage link deletion skipped due to permissions');
            } else {
                // Provide helpful message for manual intervention
                $errorMsg = 'Storage link deletion failed.';
                if ($stillExists) {
                    if (is_dir($linkPath)) {
                        $errorMsg .= ' The storage directory still exists and may need to be removed manually by your hosting provider.';
                    } else {
                        $errorMsg .= ' The storage link still exists.';
                    }
                }
                if ($errorMessage && !str_contains($errorMessage, 'Directory not empty')) {
                    $errorMsg .= ' Error: ' . $errorMessage;
                }
                
                session()->flash('error', $errorMsg);
                \Log::error('Storage link deletion failed', [
                    'still_exists' => $stillExists,
                    'error' => $errorMessage,
                    'skipped' => $skipDeletion
                ]);
            }
            
        } catch (\Throwable $e) {
            // Use \Throwable to prevent any uncaught errors from killing the session
            \Log::error('Storage link deletion critical error: ' . $e->getMessage());
            session()->flash('error', 'Storage link deletion encountered an error. Check the logs for details.');
        } finally {
            // Always restore error reporting and update stats
            error_reporting($originalErrorReporting);
            
            // Always try to refresh stats, even if deletion failed
            try {
                $this->loadStorageStats();
            } catch (\Throwable $e) {
                \Log::warning('Failed to reload storage stats after deletion attempt: ' . $e->getMessage());
            }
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

    private function deleteDirectoryNativeWithPermissions(string $dirPath): void
    {
        if (!is_dir($dirPath)) {
            return;
        }

        // Try to make directory writable first
        @chmod($dirPath, 0755);

        $files = @scandir($dirPath);
        if ($files === false) {
            throw new \Exception("Cannot read directory: $dirPath");
        }

        $files = array_diff($files, ['.', '..']);
        
        foreach ($files as $file) {
            $filePath = $dirPath . DIRECTORY_SEPARATOR . $file;
            
            // Try to fix permissions on each item
            @chmod($filePath, 0755);
            
            if (is_dir($filePath)) {
                $this->deleteDirectoryNativeWithPermissions($filePath);
            } else {
                if (!@unlink($filePath)) {
                    // Try to change permissions and try again
                    @chmod($filePath, 0666);
                    if (!@unlink($filePath)) {
                        throw new \Exception("Cannot delete file: $filePath");
                    }
                }
            }
        }
        
        if (!@rmdir($dirPath)) {
            // Try to change permissions and try again
            @chmod($dirPath, 0755);
            if (!@rmdir($dirPath)) {
                throw new \Exception("Cannot remove directory: $dirPath");
            }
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
