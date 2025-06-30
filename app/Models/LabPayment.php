<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LabPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'laboratory_id',
        'lab_order_id',
        'payment_date',
        'amount',
        'payment_method',
        'reference_number',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function laboratory()
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function order()
    {
        return $this->belongsTo(LabOrder::class, 'lab_order_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function booted()
    {
        static::created(function (LabPayment $payment) {
            $order = $payment->order;
            if ($order) {
                $order->paid_amount += $payment->amount;
                $order->balance_due = max(0, $order->total_amount - $order->paid_amount);
                $order->save();

                if ($order->balance_due <= 0 && $order->status !== LabOrder::STATUS_COMPLETED) {
                    $order->status = LabOrder::STATUS_COMPLETED;
                    $order->save();
                }
            }
        });
    }
}
