<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Treatement_plan_item extends Model
{
    use HasFactory;
    protected $fillable = [
        'treatment_plan_id',
        'tooth_number',
        'service_id',
        'services_price',
        'quadrant',
        'note',
        'is_general_service'
    ];

    public function treatmentPlan()
    {
        return $this->belongsTo(TreatmentPlan::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

}
