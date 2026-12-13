<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    use HasFactory;

    public const TYPE_PRODUCTO = 'producto';

    public const TYPE_SERVICIO = 'servicio';

    protected $fillable = [
        'quotation_id',
        'type',
        'product_kit_id',
        'service_id',
        'description',
        'quantity',
        'unit_price',
        'line_total',
        'sort_order',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function productKit()
    {
        return $this->belongsTo(ProductKit::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
