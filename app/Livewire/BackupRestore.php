<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class BackupRestore extends Component
{
    use WithFileUploads;

    public $backupFile;

    protected function rules()
    {
        return [
            'backupFile' => 'nullable|file|mimes:zip',
        ];
    }

    public function runBackup()
    {
        Artisan::call('backup:run');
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

    public function render()
    {
        return view('livewire.backup-restore');
    }
}
