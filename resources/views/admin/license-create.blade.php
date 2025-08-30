@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>🔑 Create License File</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    
                    <div class="alert alert-info">
                        <h6>System Information</h6>
                        <p><strong>Current CPU ID:</strong> <code>{{ $cpuId }}</code></p>
                        <p class="small text-muted">This license will only work on the current system</p>
                    </div>
                    
                    <form action="{{ route('license.create') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cpu_id">CPU/System ID</label>
                                    <input type="text" class="form-control" id="cpu_id" name="cpu_id" 
                                           value="{{ $cpuId }}" readonly>
                                    <small class="form-text text-muted">Auto-detected system identifier</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="customer_id">Customer/Client ID</label>
                                    <input type="text" class="form-control" id="customer_id" name="customer_id" 
                                           placeholder="Customer Name or ID">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="start_date">License Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" 
                                           value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="end_date">License End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" 
                                           value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning">
                            <h6>⚠️ Important Notes:</h6>
                            <ul class="mb-0">
                                <li>The license file will be downloaded automatically after creation</li>
                                <li>Keep the license file secure - it contains encrypted system data</li>
                                <li>The license will only work on this specific system</li>
                                <li>End date should be after start date</li>
                            </ul>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('license.show') }}" class="btn btn-secondary">
                                ← Back to License Management
                            </a>
                            <button type="submit" class="btn btn-primary">
                                🔐 Create & Download License
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    startDate.addEventListener('change', function() {
        if (endDate.value <= startDate.value) {
            const newEndDate = new Date(startDate.value);
            newEndDate.setFullYear(newEndDate.getFullYear() + 1);
            endDate.value = newEndDate.toISOString().split('T')[0];
        }
    });
});
</script>
@endsection