<?php
return [
    'file_path' => env('LICENSE_FILE_PATH', storage_path('app/license/dcmis.lic')),
    'grace_period_days' => env('LICENSE_GRACE_DAYS', 7),
    'check_interval_hours' => env('LICENSE_CHECK_HOURS', 24),
];