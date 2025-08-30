<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>License Violation - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">License Violation</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <h5>System Access Limited</h5>
                            <p>{{ $error ?? 'License validation failed' }}</p>
                            <p>Please contact support to resolve this issue.</p>
                        </div>
                        
                        <div class="mt-4">
                            <h6>Contact Support:</h6>
                            <p>Email: dawodrahmani45@gmail.com<br>
                            Phone: 0789409014</p>
                        </div>
                        
                        <div class="mt-4">
                            <p class="text-muted"><small>Your data is safe and will not be affected.</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>