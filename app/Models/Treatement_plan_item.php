<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Treatement_plan_item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'treatment_plan_id',
        'tooth_number',
        'service_id',
        'services_price',
        'discount_percentage',
        'discount_amount',
        'final_price',
        'quadrant',
        'note',
        'is_general_service',
    ];

    public function treatmentPlan()
    {
        return $this->belongsTo(Treatement_plan::class, 'treatment_plan_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
