<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    public const ITEM_CLASS_RAW_MATERIAL = 'raw_material';
    public const ITEM_CLASS_FINISHED_GOOD = 'finished_good';
    public const ITEM_CLASS_SERVICE = 'service';

    public const ITEM_CLASSES = [
        self::ITEM_CLASS_RAW_MATERIAL,
        self::ITEM_CLASS_FINISHED_GOOD,
        self::ITEM_CLASS_SERVICE,
    ];

    protected $table = 'products';

    protected $fillable = [
        'product_code',
        'name',
        'slug',
        'type',
        'item_class',
        'brand_id',
        'inspiration_brand_id',
        'fragrance_profile_id',
        'gender',
        'top_notes',
        'middle_notes',
        'base_notes',
        'base_unit_id',
        'cost_price',
        'retail_price',
        'stock_quantity',
        'min_stock_alert',
        'capacity_ml',
        'image',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'brand_id' => 'integer',
            'inspiration_brand_id' => 'integer',
            'fragrance_profile_id' => 'integer',
            'base_unit_id' => 'integer',
            'cost_price' => 'float',
            'retail_price' => 'float',
            'stock_quantity' => 'float',
            'min_stock_alert' => 'float',
            'capacity_ml' => 'float',
            'is_active' => 'boolean',
            'item_class' => 'string',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if (empty($product->item_class)) {
                $product->item_class = self::itemClassForType((string) $product->type);
            }
        });
    }

    public static function itemClassForType(string $type): string
    {
        return $type === 'finished_perfume'
            ? self::ITEM_CLASS_FINISHED_GOOD
            : self::ITEM_CLASS_RAW_MATERIAL;
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(PerfumeBrand::class, 'brand_id');
    }

    public function inspirationBrand(): BelongsTo
    {
        return $this->belongsTo(PerfumeBrand::class, 'inspiration_brand_id');
    }

    public function fragranceProfile(): BelongsTo
    {
        return $this->belongsTo(FragranceProfile::class, 'fragrance_profile_id');
    }

    public function baseUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function productUnits(): HasMany
    {
        return $this->hasMany(ProductUnit::class, 'product_id');
    }

    public function tierPrices(): HasMany
    {
        return $this->hasMany(ProductTierPrice::class, 'product_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(ProductStock::class, 'product_id');
    }

    public function priceListItems(): HasMany
    {
        return $this->hasMany(PriceListItem::class, 'product_id');
    }

    /**
     * Saldo stok pada lokasi tertentu. Null = gudang pusat default.
     */
    public function stockAt(?int $locationId = null): float
    {
        $locationId ??= Location::defaultWarehouseId();

        $stock = $this->stocks()->where('location_id', $locationId)->value('quantity');

        return $stock !== null ? (float) $stock : 0.0;
    }

    public function costComponentLines(): HasMany
    {
        return $this->hasMany(ProductCostComponent::class, 'product_id');
    }

    public function costComponents(): BelongsToMany
    {
        return $this->belongsToMany(CostComponent::class, 'product_cost_components', 'product_id', 'cost_component_id')
            ->withPivot(['quantity', 'unit_cost', 'subtotal', 'notes'])
            ->withTimestamps();
    }

    /**
     * Total biaya komponen HPP tambahan (selain harga pokok pembelian).
     */
    public function getComponentCostAttribute(): float
    {
        if ($this->relationLoaded('costComponentLines')) {
            return (float) $this->costComponentLines->sum(
                fn (ProductCostComponent $line): float => (float) $line->subtotal
            );
        }

        return (float) $this->costComponentLines()->sum('subtotal');
    }

    /**
     * HPP penuh = harga pokok pembelian + seluruh komponen biaya.
     */
    public function getFullCostAttribute(): float
    {
        return round((float) $this->cost_price + $this->component_cost, 2);
    }

    public static function getDataTable(array $params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $type = trim((string) ($params['type'] ?? ''));
        $itemClass = trim((string) ($params['item_class'] ?? ''));
        $brandId = !empty($params['brand_id']) ? (int) $params['brand_id'] : null;
        $profileId = !empty($params['profile_id']) ? (int) $params['profile_id'] : null;
        $gender = trim((string) ($params['gender'] ?? ''));
        $stockStatus = trim((string) ($params['stock_status'] ?? ''));
        $status = $params['status'] ?? '';
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'products.id',
            'products.product_code',
            'products.name',
            'products.type',
            'products.retail_price',
            'products.stock_quantity',
            'products.is_active',
            'products.created_at',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'products.id';

        $totalRecords = DB::table('products')->count();

        $query = DB::table('products')
            ->leftJoin('perfume_brands as b', 'b.id', '=', 'products.brand_id')
            ->leftJoin('perfume_brands as ib', 'ib.id', '=', 'products.inspiration_brand_id')
            ->leftJoin('fragrance_profiles as fp', 'fp.id', '=', 'products.fragrance_profile_id')
            ->leftJoin('units as u', 'u.id', '=', 'products.base_unit_id')
            ->select(
                'products.id',
                'products.product_code',
                'products.name',
                'products.slug',
                'products.type',
                'products.item_class',
                'products.gender',
                'products.cost_price',
                'products.retail_price',
                'products.stock_quantity',
                'products.min_stock_alert',
                'products.image',
                'products.is_active',
                'products.created_at',
                'b.name as brand_name',
                'ib.name as inspiration_brand_name',
                'fp.name as profile_name',
                'fp.color_badge as profile_color',
                'u.symbol as unit_symbol',
                'u.name as unit_name',
                DB::raw('(SELECT COALESCE(SUM(pcc.subtotal), 0) FROM ' . DB::getTablePrefix() . 'product_cost_components pcc WHERE pcc.product_id = ' . DB::getTablePrefix() . 'products.id) as component_cost_total')
            );

        if ($type !== '' && $type !== 'all') {
            $query->where('products.type', $type);
        }

        if ($itemClass !== '' && $itemClass !== 'all') {
            $query->where('products.item_class', $itemClass);
        }

        if ($brandId) {
            $query->where('products.brand_id', $brandId);
        }

        if ($profileId) {
            $query->where('products.fragrance_profile_id', $profileId);
        }

        if ($gender !== '' && $gender !== 'all') {
            $query->where('products.gender', $gender);
        }

        if ($status !== '' && $status !== 'all') {
            $query->where('products.is_active', (int) $status);
        }

        if ($stockStatus === 'low') {
            $query->whereColumn('products.stock_quantity', '<=', 'products.min_stock_alert')
                  ->where('products.stock_quantity', '>', 0);
        } elseif ($stockStatus === 'out') {
            $query->where('products.stock_quantity', '<=', 0);
        } elseif ($stockStatus === 'available') {
            $query->whereColumn('products.stock_quantity', '>', 'products.min_stock_alert');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.product_code', 'like', "%{$search}%")
                  ->orWhere('b.name', 'like', "%{$search}%")
                  ->orWhere('ib.name', 'like', "%{$search}%")
                  ->orWhere('fp.name', 'like', "%{$search}%")
                  ->orWhere('products.top_notes', 'like', "%{$search}%")
                  ->orWhere('products.middle_notes', 'like', "%{$search}%")
                  ->orWhere('products.base_notes', 'like', "%{$search}%");
            });
        }

        $filteredRecords = $query->count();

        $records = $query->orderBy($orderColumn, $orderDirection)
            ->offset($start)
            ->limit($length)
            ->get();

        return [
            'totalRecords' => $totalRecords,
            'filteredRecords' => $filteredRecords,
            'records' => $records,
        ];
    }
}
