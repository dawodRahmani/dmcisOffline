@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">🔒 Code Obfuscation Manager</h4>
                    <small>Protect source code before distribution</small>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>✅ Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>❌ Error!</strong> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <!-- System Status -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-{{ $isObfuscated ? 'success' : 'warning' }}">
                                <div class="card-body text-center text-white">
                                    <h5>{{ $isObfuscated ? '🔒 Obfuscated' : '🔓 Not Obfuscated' }}</h5>
                                    <p class="mb-0">Current Status</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-{{ $backupExists ? 'info' : 'secondary' }}">
                                <div class="card-body text-center text-white">
                                    <h5>{{ $backupExists ? '💾 Available' : '❌ None' }}</h5>
                                    <p class="mb-0">Backup Status</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-primary">
                                <div class="card-body text-center text-white">
                                    <h5>{{ $obfuscatedCount }} Files</h5>
                                    <p class="mb-0">Previously Processed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Important Warnings -->
                    <div class="alert alert-warning">
                        <h6><strong>⚠️ Important Notes:</strong></h6>
                        <ul class="mb-0">
                            <li>This process will modify PHP source files to protect intellectual property</li>
                            <li>A backup will be created automatically before obfuscation</li>
                            <li>Critical system files (license system, routes, config) are excluded</li>
                            <li>Views and language files are preserved to maintain functionality</li>
                            <li>Only use this before distributing the application offline</li>
                        </ul>
                    </div>
                    
                    <!-- Excluded Files Info -->
                    <div class="alert alert-info">
                        <h6><strong>🛡️ Protected Files (Not Obfuscated):</strong></h6>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="small">
                                    <li>Configuration files (.env, config/*)</li>
                                    <li>Routes and bootstrap files</li>
                                    <li>Database migrations and seeders</li>
                                    <li>Blade templates and language files</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="small">
                                    <li>License system files</li>
                                    <li>Storage and cache directories</li>
                                    <li>Vendor and node_modules</li>
                                    <li>This obfuscation tool itself</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5>🔒 Obfuscate Code</h5>
                                </div>
                                <div class="card-body">
                                    <p>Obfuscate PHP source code to protect intellectual property before distribution.</p>
                                    
                                    @if($isObfuscated)
                                        <div class="alert alert-success">
                                            <small>✅ Code is already obfuscated</small>
                                        </div>
                                    @endif
                                    
                                    <form action="{{ route('admin.obfuscate.process') }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to obfuscate the code? This will modify source files.')">
                                        @csrf
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="confirm-obfuscate" required>
                                            <label class="form-check-label" for="confirm-obfuscate">
                                                I understand this will modify source code files
                                            </label>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-lg w-100" 
                                                {{ $isObfuscated ? 'disabled' : '' }}>
                                            <div class="spinner-border spinner-border-sm d-none" role="status" id="obfuscate-spinner">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            🔒 Start Obfuscation
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h5>🔄 Restore Original Code</h5>
                                </div>
                                <div class="card-body">
                                    <p>Restore original PHP source code from backup for development.</p>
                                    
                                    @if(!$backupExists)
                                        <div class="alert alert-warning">
                                            <small>⚠️ No backup available for restoration</small>
                                        </div>
                                    @endif
                                    
                                    <form action="{{ route('admin.obfuscate.restore') }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to restore from backup? This will overwrite current files.')">
                                        @csrf
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="confirm-restore" 
                                                   {{ !$backupExists ? 'disabled' : 'required' }}>
                                            <label class="form-check-label" for="confirm-restore">
                                                I understand this will restore from backup
                                            </label>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-lg w-100" 
                                                {{ !$backupExists ? 'disabled' : '' }}>
                                            <div class="spinner-border spinner-border-sm d-none" role="status" id="restore-spinner">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            🔄 Restore from Backup
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Technical Information -->
                    <div class="mt-4">
                        <div class="card">
                            <div class="card-header">
                                <h6>🔧 Technical Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Obfuscation Method:</strong>
                                        <ul class="small">
                                            <li>Removes comments and documentation</li>
                                            <li>Compresses whitespace</li>
                                            <li>Adds obfuscation headers</li>
                                            <li>Preserves functionality</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Safety Features:</strong>
                                        <ul class="small">
                                            <li>Automatic backup creation</li>
                                            <li>Critical files excluded</li>
                                            <li>Restore functionality</li>
                                            <li>Cache clearing after changes</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show loading spinner on form submission
    const obfuscateForm = document.querySelector('form[action*="process"]');
    const restoreForm = document.querySelector('form[action*="restore"]');
    
    if (obfuscateForm) {
        obfuscateForm.addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            const spinner = document.getElementById('obfuscate-spinner');
            button.disabled = true;
            spinner.classList.remove('d-none');
            button.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div> Processing...';
        });
    }
    
    if (restoreForm) {
        restoreForm.addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            const spinner = document.getElementById('restore-spinner');
            button.disabled = true;
            spinner.classList.remove('d-none');
            button.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div> Restoring...';
        });
    }
});
</script>
@endsection