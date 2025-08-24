<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'full_name',
        'surname',
        'age',
        'date_of_birth',
        'sex',
        'marital_status',
        'phone',
        'blood_type',
        'address',
        'patient_code',
        'national_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date', // Automatically cast to Carbon instance
    ];

    /**
     * Generate a unique patient code.
     *
     * @return string
     */
    public function generatePatientCode()
    {
        // Generate a unique code based on the current timestamp and a random number
        return 'P'.time().rand(1000, 9999);
    }

    public function medicalHistories()
    {
        return $this->hasMany(MedicalHistory::class);
    }

    public function treatement_plans()
    {
        return $this->hasMany(Treatement_plan::class);
    }

    public function payments()
    {
        return $this->hasManyThrough(
            Payment::class,
            Treatement_plan::class,
            'patient_id', // Foreign key on treatement_plans table
            'treatment_plan_id', // Foreign key on payments table
            'id', // Local key on patients table
            'id' // Local key on treatement_plans table
        );
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
