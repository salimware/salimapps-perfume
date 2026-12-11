<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosCart extends Model
{
    protected $table = 'pos_carts';

    protected $fillable = [
        'user_id',
        'location_id',
        'customer_id',
        'discount_amount',
        'notes',
        'items',
        'held_items',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'location_id' => 'integer',
            'customer_id' => 'integer',
            'discount_amount' => 'float',
            'items' => 'array',
            'held_items' => 'array',
        ];
    }
}
