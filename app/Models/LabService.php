<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LabService extends Model
{
    use HasFactory;

    protected $fillable = [
        'laboratory_id',
        'service_name',
        'service_code',
        'description',
        'unit_price',
        'estimated_days',
        'is_active',
    ];

    public function laboratory()
    {
        return $this->belongsTo(Laboratory::class);
    }
}
