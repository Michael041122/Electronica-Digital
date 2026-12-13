<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    public const STATUS_BORRADOR = 'borrador';

    public const STATUS_ENVIADA = 'enviada';

    public const STATUS_ACEPTADA = 'aceptada';

    public const STATUS_RECHAZADA = 'rechazada';

    public const STATUS_VENCIDA = 'vencida';

    public const STATUS_CANCELADA = 'cancelada';

    protected $fillable = [
        'folio',
        'quote_lead_id',
        'customer_id',
        'assigned_user_id',
        'status',
        'currency',
        'subtotal',
        'iva_rate',
        'iva_amount',
        'total',
        'valid_until',
        'pdf_path',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'iva_rate' => 'decimal:2',
        'iva_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'valid_until' => 'date',
    ];

    public function quoteLead()
    {
        return $this->belongsTo(QuoteLead::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }

    public function recalculateTotals(): void
    {
        $subtotal = (float) $this->items()->sum('line_total');
        $ivaRate = (float) ($this->iva_rate ?? 16.00);
        $ivaAmount = round($subtotal * $ivaRate / 100, 2);

        $this->forceFill([
            'subtotal' => round($subtotal, 2),
            'iva_amount' => $ivaAmount,
            'total' => round($subtotal + $ivaAmount, 2),
        ])->save();
    }
}
