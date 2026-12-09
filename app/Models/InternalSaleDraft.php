<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Header draft penjualan internal per user (satu baris per user).
 */
class InternalSaleDraft extends Model
{
    protected $table = 'internal_sale_drafts';

    protected $fillable = [
        'user_id',
        'buyer_location_id',
        'settlement_status',
        'discount_amount',
        'tax_rate',
        'shipping_cost',
        'notes',
        'fulfill',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'buyer_location_id' => 'integer',
        'discount_amount' => 'float',
        'tax_rate' => 'float',
        'shipping_cost' => 'float',
        'fulfill' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::deleting(function (InternalSaleDraft $draft): void {
            $draft->items()->delete();
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(InternalSaleDraftItem::class, 'draft_id');
    }
}
