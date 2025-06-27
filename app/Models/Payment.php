<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Treatement_plan;

class Payment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'treatment_plan_id',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'notes'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2'
    ];

    public function treatmentPlan()
    {
        return $this->belongsTo(Treatement_plan::class, 'treatment_plan_id');
    }

    public function paymentItems()
    {
        return $this->hasMany(PaymentItem::class);
    }

    // Helper method to update payment status
    public function updatePaymentStatus()
    {
        if ($this->paid_amount >= $this->total_amount) {
            $this->status = 'completed';
        } elseif ($this->paid_amount > 0) {
            $this->status = 'partial';
        } else {
            $this->status = 'pending';
        }
        $this->save();
    }
}
