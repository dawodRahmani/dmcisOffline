<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupRestore extends Component
{
    use WithFileUploads;

    public $backupFile;
    public $backups = [];

    public function mount()
    {
        $this->loadBackups();
    }

    private function loadBackups(): void
    {
        $files = Storage::disk('local')->allFiles();

        $this->backups = collect($files)
            ->filter(fn($file) => str_ends_with($file, '.zip'))
            ->map(fn($file) => [
                'path' => $file,
                'name' => basename($file),
                'date' => Storage::disk('local')->lastModified($file),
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
        logger('Livewire backup:run triggered'); // ✅ confirm it runs

        Artisan::call('backup:run');
        $output = Artisan::output();
        logger('Artisan output: ' . $output); // ✅ capture output in log
    
        $this->loadBackups();
    
        session()->flash('message', 'Backup created successfully.');
    }

    public function restore()
    {
        $this->validate();

        if (!$this->backupFile) {
            session()->flash('message', 'Please select a backup file.');
            return;
        }

        $path = $this->backupFile->store('uploaded-backups');
        $zip = new ZipArchive;
        $fullPath = storage_path('app/' . $path);
        if ($zip->open($fullPath) === true) {
            $extractPath = storage_path('app/restore-temp');
            if (File::exists($extractPath)) {
                File::deleteDirectory($extractPath);
            }
            $zip->extractTo($extractPath);
            $zip->close();

            // restore database from first sql file if present
            $sqlFiles = File::glob($extractPath.'/**/*.sql');
            if (count($sqlFiles) > 0) {
                DB::unprepared(File::get($sqlFiles[0]));
            }

            // restore storage files
            if (File::isDirectory($extractPath.'/storage')) {
                File::copyDirectory($extractPath.'/storage', storage_path());
            }

            File::delete($fullPath);
            File::deleteDirectory($extractPath);
            session()->flash('message', 'Backup restored successfully.');
        } else {
            session()->flash('message', 'Unable to open the backup file.');
        }
    }

    public function downloadBackup(string $path)
    {
        return Storage::disk('local')->download($path);
    }

    public function deleteBackup(string $path)
    {
        Storage::disk('local')->delete($path);
        $this->loadBackups();
        session()->flash('message', 'Backup deleted successfully.');
    }

    public function render()
    {
        return view('livewire.backup-restore');
    }
}
