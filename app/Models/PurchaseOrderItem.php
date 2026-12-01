<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderItem extends Model
{
    use HasFactory;

    protected $table = 'purchase_order_items';

    protected $fillable = [
        'purchase_order_id',
        'product_id',
        'unit_id',
        'multiplier',
        'quantity',
        'base_quantity',
        'unit_cost',
        'base_unit_cost',
        'subtotal',
        'received_quantity',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_order_id' => 'integer',
            'product_id' => 'integer',
            'unit_id' => 'integer',
            'multiplier' => 'float',
            'quantity' => 'float',
            'base_quantity' => 'float',
            'unit_cost' => 'float',
            'base_unit_cost' => 'float',
            'subtotal' => 'float',
            'received_quantity' => 'float',
        ];
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function getRemainingQuantityAttribute(): float
    {
        return max(0.0, (float) $this->quantity - (float) $this->received_quantity);
    }
}
