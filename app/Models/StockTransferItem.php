<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransferItem extends Model
{
    use HasFactory;

    protected $table = 'stock_transfer_items';

    protected $fillable = [
        'stock_transfer_id',
        'product_id',
        'unit_id',
        'qty_requested',
        'qty_approved',
        'qty_shipped',
        'qty_received',
        'unit_price',
        'unit_cost',
        'subtotal',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'stock_transfer_id' => 'integer',
            'product_id' => 'integer',
            'unit_id' => 'integer',
            'qty_requested' => 'float',
            'qty_approved' => 'float',
            'qty_shipped' => 'float',
            'qty_received' => 'float',
            'unit_price' => 'float',
            'unit_cost' => 'float',
            'subtotal' => 'float',
        ];
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(StockTransfer::class, 'stock_transfer_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
