<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesItemComponent extends Model
{
    use HasFactory;

    protected $table = 'sales_item_components';

    protected $fillable = [
        'sales_order_item_id',
        'component_product_id',
        'component_type',
        'qty_used',
        'unit_cost',
        'subtotal_cost',
    ];

    protected function casts(): array
    {
        return [
            'sales_order_item_id' => 'integer',
            'component_product_id' => 'integer',
            'qty_used' => 'float',
            'unit_cost' => 'float',
            'subtotal_cost' => 'float',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(SalesOrderItem::class, 'sales_order_item_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'component_product_id');
    }
}
