<?php

namespace App\Livewire;

use App\Services\BackupService;
use App\Services\RestoreService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class BackupRestore extends Component
{
    use WithFileUploads;

    public $backupFile;
    public $backupFileError = '';

    public $backups = [];

    public function mount()
    {
        abort_unless(auth()->user()->can('backup.view'), 403);
        $this->loadBackups();
    }

    private function loadBackups(): void
    {
        $backupDir = storage_path('app/backups');
        
        if (!is_dir($backupDir)) {
            $this->backups = [];
            return;
        }
        
        $files = File::files($backupDir);

        $this->backups = collect($files)
            ->filter(fn ($file) => str_ends_with($file->getFilename(), '.zip'))
            ->map(function ($file) {
                $size = $file->getSize();
                return [
                    'path' => 'backups/'.$file->getFilename(),
                    'name' => $file->getFilename(),
                    'date' => $file->getMTime(),
                    'size' => $size,
                    'size_formatted' => $this->formatBytes($size),
                    'created_date' => date('Y-m-d H:i:s', $file->getMTime()),
                ];
            })
            ->sortByDesc('date')
            ->values()
            ->all();
    }
    
    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    protected function rules()
    {
        return [
            'backupFile' => 'nullable|file|mimes:zip',
        ];
    }

    public function updatedBackupFile()
    {
        $this->backupFileError = '';
    }

    public function runBackup()
    {
        try {
            $service = new BackupService();
            $result = $service->createBackup();
            
            $this->loadBackups();
            
            session()->flash('message', 
                __('settings.backup_created') . ' (' . $result['size_formatted'] . ')'
            );
            
            Log::info('Backup created via UI', $result);
            
        } catch (\Exception $e) {
            Log::error('Backup creation failed via UI: ' . $e->getMessage());
            session()->flash('error', __('settings.backup_failed') . ': ' . $e->getMessage());
        }
    }

    public function restore()
    {
        $this->backupFileError = '';
        
        if (!$this->backupFile) {
            $this->backupFileError = __('settings.please_select_backup');
            return;
        }

        try {
            $this->validate([
                'backupFile' => 'required|file|mimes:zip',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->backupFileError = $e->validator->errors()->first('backupFile');
            return;
        }

        try {
            // Store uploaded backup temporarily
            $path = $this->backupFile->store('uploaded-backups');
            $fullPath = Storage::disk('local')->path($path);
            
            Log::info('Starting restore process with file: ' . $fullPath);
            
            // Use the new RestoreService for robust restoration
            $restoreService = new RestoreService();
            $result = $restoreService->validateAndRestore($fullPath);
            
            // Cleanup uploaded file
            File::delete($fullPath);
            
            if ($result['success']) {
                session()->flash('message', 
                    __('settings.backup_restored') . ' (' . 
                    $result['tables_restored'] . ' tables restored)'
                );
                
                Log::info('Restore completed via UI', $result);
            } else {
                session()->flash('error', 
                    __('settings.restore_failed') . ': ' . $result['message']
                );
                
                Log::error('Restore failed via UI', $result);
            }
            
        } catch (\Exception $e) {
            Log::error('Restore process failed via UI: ' . $e->getMessage());
            session()->flash('error', 
                __('settings.restore_process_failed') . ': ' . $e->getMessage()
            );
            
            // Cleanup uploaded file if it exists
            if (isset($fullPath) && File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    public function validateBackup()
    {
        $this->backupFileError = '';
        
        if (!$this->backupFile) {
            $this->backupFileError = __('settings.please_select_backup');
            return;
        }

        try {
            $this->validate([
                'backupFile' => 'required|file|mimes:zip',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->backupFileError = $e->validator->errors()->first('backupFile');
            return;
        }

        try {
            $path = $this->backupFile->store('temp-validation');
            $fullPath = Storage::disk('local')->path($path);
            
            $backupService = new BackupService();
            $validation = $backupService->validateBackup($fullPath);
            
            File::delete($fullPath);
            
            if ($validation['valid']) {
                session()->flash('message', 
                    'Backup is valid. Version: ' . $validation['version'] . 
                    ', Created: ' . $validation['created_at'] . 
                    ', Tables: ' . $validation['tables_count']
                );
            } else {
                session()->flash('error', 'Backup validation failed');
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Validation failed: ' . $e->getMessage());
            
            if (isset($fullPath) && File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    public function downloadBackup(string $path)
    {
        return redirect()->route('backups.download', ['file' => $path]);
    }

    public function deleteBackup(string $path)
    {
        // Convert relative path to full path in storage
        $fullPath = storage_path('app/'.$path);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
            $this->loadBackups();
            session()->flash('message', __('settings.backup_deleted'));
        } else {
            session()->flash('error', __('settings.backup_file_not_found'));
        }
    }

    public function render()
    {
        return view('livewire.backup-restore');
    }
}
