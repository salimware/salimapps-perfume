<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Entitas operasional: gudang pusat atau outlet.
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $type warehouse|outlet
 * @property int|null $parent_location_id
 * @property int|null $segment_id
 * @property bool $is_active
 */
class Location extends Model
{
    use HasFactory;

    public const TYPE_WAREHOUSE = 'warehouse';
    public const TYPE_OUTLET = 'outlet';

    public const TAX_MODE_NON_TAX = 'non_tax';
    public const TAX_MODE_TAX = 'tax';

    protected $table = 'locations';

    protected $fillable = [
        'code',
        'name',
        'type',
        'parent_location_id',
        'segment_id',
        'address',
        'phone',
        'city',
        'tax_mode',
        'default_tax_rate',
        'receipt_footer',
        'is_active',
        'opened_at',
    ];

    protected function casts(): array
    {
        return [
            'parent_location_id' => 'integer',
            'segment_id' => 'integer',
            'default_tax_rate' => 'float',
            'is_active' => 'boolean',
            'opened_at' => 'date',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_location_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_location_id');
    }

    public function segment(): BelongsTo
    {
        return $this->belongsTo(CustomerSegment::class, 'segment_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'location_id', 'id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(ProductStock::class, 'location_id');
    }

    public function salesOrders(): HasMany
    {
        return $this->hasMany(SalesOrder::class, 'location_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'location_id');
    }

    public function goodsReceipts(): HasMany
    {
        return $this->hasMany(GoodsReceipt::class, 'location_id');
    }

    public function transfersOut(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'from_location_id');
    }

    public function transfersIn(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'to_location_id');
    }

    public function isWarehouse(): bool
    {
        return $this->type === self::TYPE_WAREHOUSE;
    }

    public function isOutlet(): bool
    {
        return $this->type === self::TYPE_OUTLET;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWarehouses($query)
    {
        return $query->where('type', self::TYPE_WAREHOUSE);
    }

    public function scopeOutlets($query)
    {
        return $query->where('type', self::TYPE_OUTLET);
    }

    /**
     * Lokasi gudang pusat default yang dipakai untuk seluruh transaksi legacy.
     */
    public static function defaultWarehouseId(): int
    {
        static $cachedId = null;

        if ($cachedId !== null) {
            return $cachedId;
        }

        $id = (int) self::query()->warehouses()->orderBy('id')->value('id');

        if ($id <= 0) {
            $id = (int) self::query()->orderBy('id')->value('id');
        }

        return $cachedId = $id;
    }

    public static function defaultWarehouse(): ?self
    {
        $id = self::defaultWarehouseId();

        return $id > 0 ? self::query()->find($id) : null;
    }

    public function outletCustomerSegmentId(): ?int
    {
        if ($this->segment_id) {
            return (int) $this->segment_id;
        }

        return CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL);
    }
}
