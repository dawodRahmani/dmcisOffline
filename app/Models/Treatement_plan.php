<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Treatement_plan extends Model
{
    use HasFactory;
    protected $fillable = [
        'start_date',
        'end_date',
        'doctor_id',
        'patient_id',
        'status',
        'description'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
    public function Patient()
    {
        return $this->belongsTo(patient::class, 'patient_id');
    }
    public function items()
    {
        return $this->hasMany(TreatmentPlanItem::class);
    }
}
