<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'clinic_name',
        'logo_path',
        'clinic_address',
        'phone_number',
        'email',
        'website',
        'working_hours',
        'time_zone',
    ];
}
