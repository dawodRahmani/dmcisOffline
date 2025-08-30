@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>License Management</span>
                    <a href="{{ route('license.create.form') }}" class="btn btn-success btn-sm">
                        🔑 Create New License
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    
                    <!-- System Information -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6><strong>System Information</strong></h6>
                                <p class="mb-2"><strong>Current CPU ID:</strong> <code id="cpu-id">{{ $cpuId }}</code></p>
                                <p class="mb-0 small text-muted">This unique identifier is used to bind licenses to this specific system.</p>
                            </div>
                            <button onclick="copyCpuId()" class="btn btn-outline-primary btn-sm" title="Copy CPU ID">
                                📋 Copy
                            </button>
                        </div>
                    </div>
                    
                    @if($validation['valid'] && isset($licenseData))
                        <div class="alert alert-success">
                            <h5>✅ License Active</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Customer:</strong> {{ $licenseData['customer_id'] ?? 'N/A' }}</p>
                                    <p><strong>Licensed CPU ID:</strong> <code>{{ $licenseData['cpu_id'] ?? 'N/A' }}</code></p>
                                    <p><strong>App Version:</strong> {{ $licenseData['app_version'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($licenseData['start_date'])->format('Y-m-d H:i') }}</p>
                                    <p><strong>End Date:</strong> {{ \Carbon\Carbon::parse($licenseData['end_date'])->format('Y-m-d H:i') }}</p>
                                    <p><strong>Days Remaining:</strong> <span class="badge badge-success">{{ floor($validation['days_remaining']) }} days</span></p>
                                </div>
                            </div>
                            @if($licenseData['cpu_id'] !== $cpuId)
                                <div class="alert alert-warning mt-2 mb-0">
                                    <small><strong>⚠️ Warning:</strong> This license was issued for a different system (CPU ID mismatch).</small>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <h5>License Required</h5>
                            <p>Please upload a valid license file to continue using the system.</p>
                        </div>
                    @endif
                    
                    <form action="{{ route('license.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="license_file">License File (.lic)</label>
                            <input type="file" class="form-control-file" id="license_file" name="license_file" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Upload License</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyCpuId() {
    const cpuId = document.getElementById('cpu-id').textContent;
    
    if (navigator.clipboard && window.isSecureContext) {
        // Use modern clipboard API
        navigator.clipboard.writeText(cpuId).then(() => {
            showCopySuccess();
        }).catch(err => {
            fallbackCopyTextToClipboard(cpuId);
        });
    } else {
        // Fallback for older browsers
        fallbackCopyTextToClipboard(cpuId);
    }
}

function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.top = "0";
    textArea.style.left = "0";
    textArea.style.position = "fixed";
    
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand('copy');
        if (successful) {
            showCopySuccess();
        }
    } catch (err) {
        console.error('Fallback: Oops, unable to copy', err);
    }
    
    document.body.removeChild(textArea);
}

function showCopySuccess() {
    const button = event.target;
    const originalText = button.innerHTML;
    
    button.innerHTML = '✅ Copied!';
    button.classList.remove('btn-outline-primary');
    button.classList.add('btn-success');
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-primary');
    }, 2000);
}
</script>
@endsection