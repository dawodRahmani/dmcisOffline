<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\BackupService;
use ZipArchive;

class BackupRestore extends Component
{
    use WithFileUploads;

    public $backupFile;
    public $backups = [];

    public function mount()
    {
        abort_unless(auth()->user()->can('backup.view'), 403);
        $this->loadBackups();
    }

    private function loadBackups(): void
    {
        $files = File::files(storage_path('app/backups'));
    
        $this->backups = collect($files)
            ->filter(fn($file) => str_ends_with($file->getFilename(), '.zip'))
            ->map(fn($file) => [
                'path' => 'backups/' . $file->getFilename(), // <- RELATIVE path only
                'name' => $file->getFilename(),
                'date' => $file->getMTime(),
            ])
            ->sortByDesc('date')
            ->values()
            ->all();
    }

    protected function rules()
    {
        return [
            'backupFile' => 'nullable|file|mimes:zip',
        ];
    }

    public function runBackup()
    {
        $service = new BackupService();
        $service->createBackup();

        $this->loadBackups();

        session()->flash('message', __('settings.backup_created'));
    }

    public function restore()
    {
        $this->validate([
            'backupFile' => 'required|file|mimes:zip',
        ]);
    
        if (!$this->backupFile) {
            session()->flash('message', __('settings.please_select_backup'));
            return;
        }
    
        $path = $this->backupFile->store('uploaded-backups');
        $fullPath = Storage::disk('local')->path($path);
        $zip = new ZipArchive();
    
        if ($zip->open($fullPath) === true) {
            $extractPath = storage_path('app/restore-temp');
    
            if (File::exists($extractPath)) {
                File::deleteDirectory($extractPath);
            }
    
            $zip->extractTo($extractPath);
            $zip->close();
    
            // Restore database
            $sqlFiles = File::allFiles($extractPath);
            $sqlFile = collect($sqlFiles)->first(fn($file) => str_ends_with($file->getFilename(), '.sql'));
    
            if ($sqlFile) {
                try {
                    DB::unprepared(File::get($sqlFile->getRealPath()));
                } catch (\Exception $e) {
                    Log::error('SQL Restore Failed: ' . $e->getMessage());
                    session()->flash('message', __('settings.database_restore_failed'));
                    return;
                }
            }
    
            // // Restore storage files
            // $sourceStorage = $extractPath . '/storage/app';
            // $targetStorage = storage_path('app');
    
            // Restore storage files from zip
            $sourceStorage = $extractPath . '/storage';
            $targetStorage = storage_path('app/public');
            if (File::isDirectory($sourceStorage)) {
                File::copyDirectory($sourceStorage, $targetStorage);
            }
    
            // Cleanup
            File::delete($fullPath);
            File::deleteDirectory($extractPath);
    
            session()->flash('message', __('settings.backup_restored'));
        } else {
            Log::error('Restore failed: unable to open zip ' . $fullPath);
            session()->flash('message', __('settings.unable_to_open_backup'));
        }
    }
    

    public function downloadBackup(string $path)
    {
        return redirect()->route('backups.download', ['file' => $path]);
    }
    
    
public function deleteBackup(string $path)
{
    // Convert relative path to full path in storage
    $fullPath = storage_path('app/' . $path);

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
