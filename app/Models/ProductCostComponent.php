<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCostComponent extends Model
{
    use HasFactory;

    protected $table = 'product_cost_components';

    protected $fillable = [
        'product_id',
        'cost_component_id',
        'quantity',
        'unit_cost',
        'subtotal',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'cost_component_id' => 'integer',
            'quantity' => 'float',
            'unit_cost' => 'float',
            'subtotal' => 'float',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function costComponent(): BelongsTo
    {
        return $this->belongsTo(CostComponent::class, 'cost_component_id');
    }
}
