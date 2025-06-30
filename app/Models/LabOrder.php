<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LabOrder extends Model
{
    use HasFactory;

    /**
     * Available order statuses.
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_SENT_FOR_CONFIRMATION = 'sent_for_confirmation';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_DELIVERED = 'delivered';

    /**
     * Return all available statuses.
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_SENT_FOR_CONFIRMATION,
            self::STATUS_IN_PROGRESS,
            self::STATUS_COMPLETED,
            self::STATUS_DELIVERED,
        ];
    }

    protected $fillable = [
        'order_number',
        'patient_id',
        'laboratory_id',
        'order_date',
        'due_date',
        'delivery_date',
        'status',
        'priority',
        'special_instructions',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'balance_due',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'due_date' => 'date',
        'delivery_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_due' => 'decimal:2',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function laboratory()
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(LabOrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(LabPayment::class);
    }

    public function invoices()
    {
        return $this->hasMany(LabInvoice::class);
    }

    /**
     * Mark order as delivered and generate invoice if needed.
     */
    public function markDelivered(): void
    {
        $this->update(['status' => self::STATUS_DELIVERED, 'delivery_date' => now()]);

        if ($this->invoices()->count() === 0) {
            $this->generateInvoice();
        }
    }

    /**
     * Simple invoice generator based on order items.
     */
    protected function generateInvoice(): void
    {
        $invoice = $this->invoices()->create([
            'invoice_number' => 'LI-' . now()->format('YmdHis'),
            'invoice_date'   => now(),
            'due_date'       => now()->addDays(30),
            'status'         => 'unpaid',
            'subtotal'       => $this->subtotal,
            'tax_amount'     => 0,
            'discount_amount'=> 0,
            'total_amount'   => $this->total_amount,
            'paid_amount'    => 0,
            'balance_due'    => $this->total_amount,
            'created_by'     => $this->created_by,
        ]);

        foreach ($this->items as $item) {
            $invoice->items()->create([
                'description' => $item->service->service_name ?? '',
                'quantity'    => $item->quantity,
                'unit_price'  => $item->unit_price,
                'total_price' => $item->total_price,
                'notes'       => $item->notes,
            ]);
        }
    }
}
