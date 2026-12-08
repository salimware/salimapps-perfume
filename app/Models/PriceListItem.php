<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceListItem extends Model
{
    use HasFactory;

    protected $table = 'price_list_items';

    protected $fillable = [
        'price_list_id',
        'product_id',
        'min_qty',
        'unit_price',
        'discount_percent',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_list_id' => 'integer',
            'product_id' => 'integer',
            'min_qty' => 'float',
            'unit_price' => 'float',
            'discount_percent' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(PriceList::class, 'price_list_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function getFinalPriceAttribute(): float
    {
        return round((float) $this->unit_price * (1 - ((float) $this->discount_percent / 100)), 4);
    }
}
