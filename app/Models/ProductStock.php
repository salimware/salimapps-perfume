<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Saldo stok operasional per (produk, lokasi). Sumber kebenaran stok per lokasi.
 */
class ProductStock extends Model
{
    use HasFactory;

    protected $table = 'product_stocks';

    protected $fillable = [
        'product_id',
        'location_id',
        'quantity',
        'avg_cost',
        'min_stock_alert',
        'last_movement_at',
    ];

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'location_id' => 'integer',
            'quantity' => 'float',
            'avg_cost' => 'float',
            'min_stock_alert' => 'float',
            'last_movement_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
