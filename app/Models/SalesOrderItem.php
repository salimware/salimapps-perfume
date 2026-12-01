<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrderItem extends Model
{
    use HasFactory;

    public const TYPE_DIRECT = 'direct_product';
    public const TYPE_BLEND = 'custom_blend';

    protected $table = 'sales_order_items';

    protected $fillable = [
        'sales_order_id',
        'product_id',
        'item_type',
        'product_code',
        'product_name',
        'unit_symbol',
        'quantity',
        'unit_price',
        'unit_cost',
        'discount_amount',
        'subtotal',
        'subtotal_cost',
        'bottle_label',
    ];

    protected function casts(): array
    {
        return [
            'sales_order_id' => 'integer',
            'product_id' => 'integer',
            'quantity' => 'float',
            'unit_price' => 'float',
            'unit_cost' => 'float',
            'discount_amount' => 'float',
            'subtotal' => 'float',
            'subtotal_cost' => 'float',
        ];
    }

    /**
     * Hitung HPP (COGS) efektif baris transaksi ini secara konsisten:
     * 1. Racikan BOM -> jumlah subtotal_cost komponen.
     * 2. Snapshot subtotal_cost / unit_cost saat transaksi terjadi.
     * 3. Fallback legacy ke HPP penuh produk saat ini jika data lama belum memiliki snapshot.
     */
    public function getEffectiveCogs(): float
    {
        if ($this->relationLoaded('components') ? $this->components->isNotEmpty() : $this->components()->exists()) {
            return round((float) $this->components->sum(
                fn (SalesItemComponent $comp): float => (float) $comp->subtotal_cost
            ), 2);
        }

        if ($this->subtotal_cost !== null) {
            return round((float) $this->subtotal_cost, 2);
        }

        if ($this->unit_cost !== null) {
            return round((float) $this->quantity * (float) $this->unit_cost, 2);
        }

        return round((float) $this->quantity * (float) ($this->product?->full_cost ?? 0), 2);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function components(): HasMany
    {
        return $this->hasMany(SalesItemComponent::class, 'sales_order_item_id');
    }
}
