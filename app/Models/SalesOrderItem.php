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
        'discount_amount',
        'subtotal',
        'bottle_label',
    ];

    protected function casts(): array
    {
        return [
            'sales_order_id' => 'integer',
            'product_id' => 'integer',
            'quantity' => 'float',
            'unit_price' => 'float',
            'discount_amount' => 'float',
            'subtotal' => 'float',
        ];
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
