<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_person',
        'email',
        'phone',
        'address',
        'payment_terms',
        'discount_percentage',
        'is_active',
        'notes',
    ];

    public function services()
    {
        return $this->hasMany(LabService::class);
    }

    public function orders()
    {
        return $this->hasMany(LabOrder::class);
    }

    public function payments()
    {
        return $this->hasMany(LabPayment::class);
    }
}
