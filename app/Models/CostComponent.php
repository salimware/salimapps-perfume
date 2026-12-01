<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CostComponent extends Model
{
    use HasFactory;

    public const TYPE_MATERIAL = 'material';
    public const TYPE_PACKAGING = 'packaging';
    public const TYPE_LABOR = 'labor';
    public const TYPE_OVERHEAD = 'overhead';

    public const TYPES = [
        self::TYPE_MATERIAL,
        self::TYPE_PACKAGING,
        self::TYPE_LABOR,
        self::TYPE_OVERHEAD,
    ];

    protected $table = 'cost_components';

    protected $fillable = [
        'code',
        'name',
        'type',
        'unit_id',
        'default_cost',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unit_id' => 'integer',
            'default_cost' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function productLines(): HasMany
    {
        return $this->hasMany(ProductCostComponent::class, 'cost_component_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_cost_components', 'cost_component_id', 'product_id')
            ->withPivot(['quantity', 'unit_cost', 'subtotal', 'notes'])
            ->withTimestamps();
    }
}
