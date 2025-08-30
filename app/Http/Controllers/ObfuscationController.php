<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class ObfuscationController extends Controller
{
    private $backupPath;
    private $excludedFiles;
    
    private $obfuscatedFiles = [];
    
    public function __construct()
    {
        $this->backupPath = config('obfuscation.backup_path', storage_path('app/obfuscation_backup'));
        $this->excludedFiles = config('obfuscation.excluded_files', []);
    }
    
    public function index()
    {
        // Check if obfuscation is enabled
        if (!config('obfuscation.enabled', true)) {
            abort(404, 'Obfuscation system is disabled');
        }
        
        // Check if already obfuscated
        $isObfuscated = $this->isAlreadyObfuscated();
        $backupExists = File::exists($this->backupPath);
        
        return view('admin.obfuscation', [
            'isObfuscated' => $isObfuscated,
            'backupExists' => $backupExists,
            'obfuscatedCount' => count($this->getObfuscatedFiles())
        ]);
    }
    
    public function obfuscate(Request $request)
    {
        try {
            set_time_limit(0); // Remove time limit for large codebases
            
            // Create backup first
            $this->createBackup();
            
            // Get PHP files to obfuscate
            $phpFiles = $this->getPhpFilesToObfuscate();
            
            $obfuscatedCount = 0;
            $errors = [];
            
            foreach ($phpFiles as $file) {
                try {
                    if ($this->obfuscateFile($file)) {
                        $obfuscatedCount++;
                        $this->obfuscatedFiles[] = $file;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Error obfuscating {$file}: " . $e->getMessage();
                    Log::error("Obfuscation error for {$file}: " . $e->getMessage());
                }
            }
            
            // Clear all caches after obfuscation
            $this->clearCaches();
            
            $message = "Obfuscation completed! {$obfuscatedCount} files obfuscated.";
            if (!empty($errors)) {
                $message .= " Some errors occurred - check logs for details.";
            }
            
            return redirect()->back()->with('success', $message);
            
        } catch (\Exception $e) {
            Log::error('Obfuscation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Obfuscation failed: ' . $e->getMessage());
        }
    }
    
    public function restore(Request $request)
    {
        try {
            if (!File::exists($this->backupPath)) {
                return redirect()->back()->with('error', 'No backup found to restore from.');
            }
            
            $this->restoreFromBackup();
            $this->clearCaches();
            
            return redirect()->back()->with('success', 'Files restored from backup successfully!');
            
        } catch (\Exception $e) {
            Log::error('Restore failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }
    
    private function createBackup()
    {
        if (File::exists($this->backupPath)) {
            File::deleteDirectory($this->backupPath);
        }
        
        File::makeDirectory($this->backupPath, 0755, true);
        
        // Backup only the files we plan to obfuscate
        $phpFiles = $this->getPhpFilesToObfuscate();
        
        foreach ($phpFiles as $file) {
            $backupFile = $this->backupPath . '/' . str_replace(['/', '\\'], '_', $file);
            File::copy(base_path($file), $backupFile);
        }
        
        Log::info('Backup created with ' . count($phpFiles) . ' files');
    }
    
    private function restoreFromBackup()
    {
        $backupFiles = File::files($this->backupPath);
        
        foreach ($backupFiles as $backupFile) {
            $originalPath = str_replace('_', '/', basename($backupFile->getFilename()));
            $originalFile = base_path($originalPath);
            
            if (File::exists($originalFile)) {
                File::copy($backupFile->getPathname(), $originalFile);
            }
        }
        
        Log::info('Files restored from backup');
    }
    
    private function getPhpFilesToObfuscate()
    {
        $phpFiles = [];
        
        // Get all PHP files from app directory
        $appFiles = File::allFiles(app_path());
        foreach ($appFiles as $file) {
            if ($file->getExtension() === 'php') {
                $relativePath = 'app/' . str_replace(app_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
                $relativePath = str_replace('\\', '/', $relativePath);
                
                if (!$this->isExcluded($relativePath)) {
                    $phpFiles[] = $relativePath;
                }
            }
        }
        
        return $phpFiles;
    }
    
    private function isExcluded($filePath)
    {
        foreach ($this->excludedFiles as $excludedPattern) {
            if (str_contains($excludedPattern, '*')) {
                // Handle wildcard patterns
                $pattern = str_replace(['*', '/'], ['.*', '\/'], $excludedPattern);
                if (preg_match('/^' . $pattern . '$/i', $filePath)) {
                    return true;
                }
            } else {
                // Exact match
                if ($filePath === $excludedPattern) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    private function obfuscateFile($filePath)
    {
        $fullPath = base_path($filePath);
        
        if (!File::exists($fullPath)) {
            return false;
        }
        
        $content = File::get($fullPath);
        
        // Skip if file is already obfuscated
        if (str_contains($content, 'Obfuscated by YAK Pro') || 
            str_contains($content, '__________________________________________________')) {
            return false;
        }
        
        // Simple obfuscation - remove comments and compress whitespace
        $obfuscatedContent = $this->simpleObfuscate($content);
        
        // Write obfuscated content
        File::put($fullPath, $obfuscatedContent);
        
        return true;
    }
    
    private function simpleObfuscate($content)
    {
        // Add obfuscation header
        $header = "<?php\n/*   __________________________________________________\n";
        $header .= "    |  Obfuscated by DCMIS Pro - Obfuscator  " . date('Y-m-d H:i:s') . "  |\n";
        $header .= "    |              Confidential Source Code              |\n";
        $header .= "    |__________________________________________________|*/\n";
        
        // Remove existing PHP opening tag
        $content = preg_replace('/^<\?php\s*/', '', $content);
        
        // Remove single line comments (but preserve URLs and important comments)
        $content = preg_replace('/^\s*\/\/(?!.*http).*$/m', '', $content);
        
        // Remove multi-line comments (but preserve license headers)
        $content = preg_replace('/\/\*(?!.*license|.*copyright).*?\*\//s', '', $content);
        
        // Remove extra whitespace and empty lines
        $content = preg_replace('/\n\s*\n/', "\n", $content);
        $content = preg_replace('/^\s+/m', '', $content);
        
        // Combine header with content
        return $header . ' ' . trim($content);
    }
    
    private function isAlreadyObfuscated()
    {
        $sampleFile = app_path('Http/Controllers/DashboardController.php');
        
        if (File::exists($sampleFile)) {
            $content = File::get($sampleFile);
            return str_contains($content, 'Obfuscated by');
        }
        
        return false;
    }
    
    private function getObfuscatedFiles()
    {
        return $this->obfuscatedFiles;
    }
    
    private function clearCaches()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
        } catch (\Exception $e) {
            Log::warning('Cache clearing failed: ' . $e->getMessage());
        }
    }
}