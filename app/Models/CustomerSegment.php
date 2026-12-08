<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Segmen pelanggan & dasar penetapan price list.
 */
class CustomerSegment extends Model
{
    use HasFactory;

    public const TYPE_INTERNAL_OUTLET = 'internal_outlet';
    public const TYPE_WHOLESALE = 'wholesale';
    public const TYPE_RESELLER = 'reseller';
    public const TYPE_DISTRIBUTOR = 'distributor';
    public const TYPE_RETAIL = 'retail';

    public const TYPES = [
        self::TYPE_INTERNAL_OUTLET,
        self::TYPE_WHOLESALE,
        self::TYPE_RESELLER,
        self::TYPE_DISTRIBUTOR,
        self::TYPE_RETAIL,
    ];

    protected $table = 'customer_segments';

    protected $fillable = [
        'code',
        'name',
        'type',
        'default_discount',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_discount' => 'float',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function priceLists(): HasMany
    {
        return $this->hasMany(PriceList::class, 'segment_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'segment_id', 'id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'segment_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function idForCode(string $code): ?int
    {
        $id = static::query()->where('code', $code)->value('id');

        return $id !== null ? (int) $id : null;
    }

    public static function idForType(string $type): ?int
    {
        $id = static::query()->where('type', $type)->orderBy('sort_order')->value('id');

        return $id !== null ? (int) $id : null;
    }
}
