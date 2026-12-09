<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Item draft penjualan internal.
 */
class InternalSaleDraftItem extends Model
{
    protected $table = 'internal_sale_draft_items';

    protected $fillable = [
        'draft_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    protected $casts = [
        'draft_id' => 'integer',
        'product_id' => 'integer',
        'quantity' => 'float',
        'unit_price' => 'float',
    ];

    public function draft(): BelongsTo
    {
        return $this->belongsTo(InternalSaleDraft::class, 'draft_id');
    }
}
