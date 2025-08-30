<?php
// app/Services/LicenseService.php
namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Encryption\Encrypter;

class LicenseService
{
    protected $licensePath;
    protected $customEncrypter;
    
    public function __construct()
    {
        $this->licensePath = storage_path('app/license/dcmis.lic');
        
        // Use a custom encryption key derived from multiple sources
        $customKey = $this->generateEncryptionKey();
        $this->customEncrypter = new Encrypter($customKey, 'AES-256-CBC');
    }
    
    protected function generateEncryptionKey()
    {
        // Create a unique key based on multiple factors
        $baseKey = config('app.key');
        $serverSalt = php_uname('n') . php_uname('m'); // Server identifier
        $appSalt = config('app.name') . config('app.env');
        
        return hash('sha256', $baseKey . $serverSalt . $appSalt, true);
    }
    
    public function getCpuId()
    {
        // Get multiple system identifiers for stronger fingerprinting
        $identifiers = [];
        
        // 1. CPU/Motherboard ID
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $identifiers['cpu'] = trim(shell_exec('wmic csproduct get uuid 2>&1'));
        } else {
            if (File::exists('/etc/machine-id')) {
                $identifiers['cpu'] = trim(File::get('/etc/machine-id'));
            } elseif (File::exists('/var/lib/dbus/machine-id')) {
                $identifiers['cpu'] = trim(File::get('/var/lib/dbus/machine-id'));
            }
        }
        
        // 2. Disk serial number (if accessible)
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $identifiers['disk'] = trim(shell_exec('wmic diskdrive get serialnumber 2>&1'));
        }
        
        // 3. Network MAC address
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $identifiers['mac'] = trim(shell_exec('getmac 2>&1'));
        } else {
            $identifiers['mac'] = trim(shell_exec("ip link show | awk '/ether/ {print $2}' | head -1 2>&1"));
        }
        
        // 4. System information
        $identifiers['system'] = php_uname('m') . php_uname('n') . php_uname('r');
        
        // Create a unique, reproducible fingerprint
        $fingerprint = implode('|', $identifiers);
        return hash('sha256', $fingerprint);
    }
    
    public function createLicenseFile($licenseData)
    {
        try {
            // Add additional security data
            $licenseData['installation_date'] = now()->toDateTimeString();
            $licenseData['server_fingerprint'] = $this->getCpuId();
            $licenseData['app_version'] = config('app.version', '1.0');
            
            // Create signature for verification
            $dataToSign = $licenseData['cpu_id'] . 
                         $licenseData['start_date'] . 
                         $licenseData['end_date'] . 
                         $licenseData['server_fingerprint'];
            
            $licenseData['signature'] = hash_hmac('sha256', $dataToSign, $this->generateEncryptionKey());
            
            // Encrypt the license data
            $encryptedData = $this->customEncrypter->encrypt($licenseData);
            
            // Add integrity check
            $integrityHash = hash('sha256', $encryptedData);
            $fileContent = $integrityHash . '|' . $encryptedData;
            
            // Save to file
            File::put($this->licensePath, $fileContent);
            
            return true;
        } catch (\Exception $e) {
            Log::error('License file creation failed: ' . $e->getMessage());
            return false;
        }
    }
    
    public function validateLicenseFile()
    {
        try {
            // Check if file exists
            if (!File::exists($this->licensePath)) {
                return ['valid' => false, 'message' => 'License file not found'];
            }
            
            // Read and parse file
            $fileContent = File::get($this->licensePath);
            list($storedHash, $encryptedData) = explode('|', $fileContent, 2);
            
            // Verify integrity
            $calculatedHash = hash('sha256', $encryptedData);
            if (!hash_equals($storedHash, $calculatedHash)) {
                return ['valid' => false, 'message' => 'License file corrupted'];
            }
            
            // Decrypt data
            $licenseData = $this->customEncrypter->decrypt($encryptedData);
            
            // Verify signature
            $dataToVerify = $licenseData['cpu_id'] . 
                           $licenseData['start_date'] . 
                           $licenseData['end_date'] . 
                           $licenseData['server_fingerprint'];
            
            $expectedSignature = hash_hmac('sha256', $dataToVerify, $this->generateEncryptionKey());
            
            if (!hash_equals($licenseData['signature'], $expectedSignature)) {
                return ['valid' => false, 'message' => 'Invalid license signature'];
            }
            
            // Verify current server matches license
            $currentFingerprint = $this->getCpuId();
            if (!hash_equals($licenseData['server_fingerprint'], $currentFingerprint)) {
                return ['valid' => false, 'message' => 'License not valid for this server'];
            }
            
            // Check dates
            $now = now();
            $startDate = \Carbon\Carbon::parse($licenseData['start_date']);
            $endDate = \Carbon\Carbon::parse($licenseData['end_date']);
            
            if ($now->lt($startDate)) {
                return ['valid' => false, 'message' => 'License not yet active'];
            }
            
            if ($now->gt($endDate)) {
                $gracePeriod = config('license.grace_period_days', 7);
                $graceEnd = $endDate->addDays($gracePeriod);
                
                if ($now->gt($graceEnd)) {
                    return ['valid' => false, 'message' => 'License expired'];
                }
                
                return [
                    'valid' => true, 
                    'message' => 'License in grace period',
                    'grace_period' => true,
                    'days_remaining' => $now->diffInDays($graceEnd, false)
                ];
            }
            
            return [
                'valid' => true, 
                'message' => 'License valid',
                'data' => $licenseData,
                'days_remaining' => $now->diffInDays($endDate, false)
            ];
            
        } catch (\Exception $e) {
            Log::error('License validation failed: ' . $e->getMessage());
            return ['valid' => false, 'message' => 'License validation error'];
        }
    }
    
    public function getLicenseData()
    {
        $validation = $this->validateLicenseFile();
        
        if ($validation['valid']) {
            return $validation['data'] ?? null;
        }
        
        return null;
    }
    
    public function isLicenseValid()
    {
        $validation = $this->validateLicenseFile();
        return $validation['valid'];
    }
}