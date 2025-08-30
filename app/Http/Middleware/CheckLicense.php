<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\LicenseService;

class CheckLicense
{
    protected $licenseService;
    
    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }
    
    public function handle(Request $request, Closure $next)
    {
        // Skip license check for license-related routes and authentication
        if ($request->is('license*') || 
            $request->is('admin/license*') || 
            $request->routeIs('license.*') ||
            $request->routeIs('login') ||
            $request->routeIs('logout') ||
            $request->is('login') ||
            $request->is('logout')) {
            return $next($request);
        }
        
        // Validate license
        $validation = $this->licenseService->validateLicenseFile();
        
        if (!$validation['valid']) {
            session()->flash('license_error', $validation['message']);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'License violation',
                    'message' => $validation['message']
                ], 402);
            }
            
            return redirect()->route('license.violation');
        }
        
        // Check grace period
        if (isset($validation['grace_period']) && $validation['grace_period']) {
            session()->flash('license_warning', 
                'Your license has expired. Grace period ends in ' . 
                $validation['days_remaining'] . ' days.');
        }
        
        return $next($request);
    }
}