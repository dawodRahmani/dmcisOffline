<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LicenseService;
use Illuminate\Support\Facades\Storage;

class LicenseController extends Controller
{
    protected $licenseService;
    
    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }
    
    public function show()
    {
        $licenseData = $this->licenseService->getLicenseData();
        $validation = $this->licenseService->validateLicenseFile();
        $cpuId = $this->licenseService->getCpuId();
        
        return view('admin.license', [
            'licenseData' => $licenseData,
            'validation' => $validation,
            'cpuId' => $cpuId
        ]);
    }
    
    public function upload(Request $request)
    {
        $request->validate([
            'license_file' => 'required|file|mimes:txt,lic,enc'
        ]);
        
        try {
            $uploadedContent = file_get_contents($request->file('license_file')->getRealPath());
            list($storedHash, $encryptedData) = explode('|', $uploadedContent, 2);
            
            // Verify integrity
            $calculatedHash = hash('sha256', $encryptedData);
            if (!hash_equals($storedHash, $calculatedHash)) {
                return redirect()->back()->with('error', 'Uploaded file is corrupted');
            }
            
            // Save file
            Storage::put('license/dcmis.lic', $uploadedContent);
            
            // Verify license
            $validation = $this->licenseService->validateLicenseFile();
            
            if (!$validation['valid']) {
                Storage::delete('license/dcmis.lic');
                return redirect()->back()->with('error', 'Invalid license: ' . $validation['message']);
            }
            
            return redirect()->back()->with('success', 'License uploaded successfully!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    
    public function required()
    {
        return view('license.required');
    }
    
    public function violation()
    {
        $validation = $this->licenseService->validateLicenseFile();
        return view('license.violation', ['error' => $validation['message'] ?? 'Unknown error']);
    }
    
    public function createForm()
    {
        $cpuId = $this->licenseService->getCpuId();
        return view('admin.license-create', ['cpuId' => $cpuId]);
    }
    
    public function create(Request $request)
    {
        $request->validate([
            'cpu_id' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'customer_id' => 'nullable|string'
        ]);
        
        try {
            $licenseData = [
                'cpu_id' => $request->cpu_id,
                'start_date' => $request->start_date . ' 00:00:00',
                'end_date' => $request->end_date . ' 23:59:59',
                'customer_id' => $request->customer_id ?? 'Default Customer',
                'app_name' => config('app.name', 'DCMIS')
            ];
            
            $result = $this->licenseService->createLicenseFile($licenseData);
            
            if ($result) {
                $licensePath = storage_path('app/license/dcmis.lic');
                return response()->download($licensePath, 'dcmis.lic')->deleteFileAfterSend(false);
            } else {
                return redirect()->back()->with('error', 'Failed to create license file');
            }
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}