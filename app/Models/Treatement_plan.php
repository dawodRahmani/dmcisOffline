<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Treatement_plan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'start_date',
        'end_date',
        'doctor_id',
        'patient_id',
        'status',
        'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function treatement_plan_items()
    {
        return $this->hasMany(Treatement_plan_item::class, 'treatment_plan_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'treatment_plan_id');
    }

    public function getTotalAmountAttribute()
    {
        return $this->treatement_plan_items->sum('services_price');
    }
}
