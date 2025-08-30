<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>License Required - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0">License Required</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h5>System Not Activated</h5>
                            <p>Please upload a valid license file to activate the system.</p>
                        </div>
                        
                        <a href="{{ route('license.show') }}" class="btn btn-primary">
                            Go to License Upload
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>