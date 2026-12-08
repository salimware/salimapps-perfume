<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerSegment;
use App\Models\Location;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Product;
use App\Models\ProductTierPrice;

/**
 * Resolusi harga berbasis master segmen & price list.
 *
 * Prioritas:
 * 1. Price list spesifik lokasi untuk segmen (jika ada).
 * 2. Price list global segmen.
 * 3. product_tier_prices (fallback kompatibilitas).
 * 4. HPP untuk segmen internal, atau retail_price untuk segmen lain.
 */
class PricingService
{
    public const PRICE_SOURCE_PRICE_LIST = 'price_list';
    public const PRICE_SOURCE_TIER = 'tier_price';
    public const PRICE_SOURCE_INTERNAL_COST = 'internal_cost';
    public const PRICE_SOURCE_RETAIL = 'retail_price';

    public function resolve(
        Product $product,
        ?int $segmentId = null,
        ?int $locationId = null,
        float $qty = 1.0,
    ): float {
        return $this->resolveWithSource($product, $segmentId, $locationId, $qty)['price'];
    }

    /**
     * @return array{price:float, source:string, price_list_id:int|null}
     */
    public function resolveWithSource(
        Product $product,
        ?int $segmentId = null,
        ?int $locationId = null,
        float $qty = 1.0,
    ): array {
        $qty = max(0.0001, $qty);
        $segment = $segmentId ? CustomerSegment::query()->find($segmentId) : null;

        $priceListId = null;
        if ($segmentId) {
            $priceLists = PriceList::query()
                ->active()
                ->where('segment_id', $segmentId)
                ->where(function ($q) use ($locationId): void {
                    $q->whereNull('location_id');
                    if ($locationId !== null) {
                        $q->orWhere('location_id', $locationId);
                    }
                })
                ->orderByRaw('CASE WHEN location_id IS NULL THEN 1 ELSE 0 END ASC')
                ->orderByDesc('valid_from')
                ->orderBy('id')
                ->get();

            foreach ($priceLists as $priceList) {
                $item = PriceListItem::query()
                    ->where('price_list_id', $priceList->id)
                    ->where('product_id', (int) $product->id)
                    ->where('is_active', true)
                    ->where('min_qty', '<=', $qty)
                    ->orderByDesc('min_qty')
                    ->orderBy('id')
                    ->first();

                if ($item) {
                    return [
                        'price' => round((float) $item->final_price, 2),
                        'source' => self::PRICE_SOURCE_PRICE_LIST,
                        'price_list_id' => (int) $priceList->id,
                    ];
                }
            }
        }

        // Fallback tier price legacy.
        $tierPrice = $this->resolveTierPrice($product, $segment, $qty);
        if ($tierPrice !== null) {
            return [
                'price' => round($tierPrice, 2),
                'source' => self::PRICE_SOURCE_TIER,
                'price_list_id' => $priceListId,
            ];
        }

        if ($segment && $segment->type === CustomerSegment::TYPE_INTERNAL_OUTLET) {
            return [
                'price' => round((float) ($product->cost_price ?: $product->retail_price), 2),
                'source' => self::PRICE_SOURCE_INTERNAL_COST,
                'price_list_id' => $priceListId,
            ];
        }

        return [
            'price' => round((float) $product->retail_price, 2),
            'source' => self::PRICE_SOURCE_RETAIL,
            'price_list_id' => $priceListId,
        ];
    }

    public function resolveForCustomer(
        Product $product,
        ?Customer $customer,
        ?int $locationId = null,
        float $qty = 1.0,
    ): float {
        $segmentId = $this->segmentIdForCustomer($customer);

        return $this->resolve($product, $segmentId, $locationId, $qty);
    }

    public function segmentIdForCustomer(?Customer $customer): ?int
    {
        if (!$customer) {
            return CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL);
        }

        if (!empty($customer->segment_id)) {
            return (int) $customer->segment_id;
        }

        $type = strtolower((string) ($customer->customer_type ?? 'retail'));

        $mapped = match ($type) {
            'distributor' => CustomerSegment::TYPE_DISTRIBUTOR,
            'reseller' => CustomerSegment::TYPE_RESELLER,
            'grosir', 'wholesale', 'grosir_b2b' => CustomerSegment::TYPE_WHOLESALE,
            default => CustomerSegment::TYPE_RETAIL,
        };

        return CustomerSegment::idForType($mapped) ?? CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL);
    }

    public function findPriceList(int $segmentId, ?int $locationId = null): ?PriceList
    {
        return PriceList::query()
            ->active()
            ->where('segment_id', $segmentId)
            ->where(function ($q) use ($locationId): void {
                $q->whereNull('location_id');
                if ($locationId !== null) {
                    $q->orWhere('location_id', $locationId);
                }
            })
            ->orderByRaw(
                'CASE WHEN location_id IS NULL THEN 1 ELSE 0 END ASC'
            )
            ->orderByDesc('valid_from')
            ->orderBy('id')
            ->first();
    }

    private function resolveTierPrice(Product $product, ?CustomerSegment $segment, float $qty): ?float
    {
        $types = ['all'];

        if ($segment) {
            $types = match ($segment->type) {
                CustomerSegment::TYPE_DISTRIBUTOR => ['distributor', 'all'],
                CustomerSegment::TYPE_RESELLER => ['reseller', 'all'],
                CustomerSegment::TYPE_WHOLESALE => ['grosir', 'wholesale', 'all'],
                CustomerSegment::TYPE_RETAIL => ['retail', 'all'],
                default => ['all'],
            };
        }

        $price = ProductTierPrice::query()
            ->where('product_id', (int) $product->id)
            ->whereIn('customer_type', $types)
            ->where('min_quantity', '<=', $qty)
            ->where(function ($q) use ($qty): void {
                $q->whereNull('max_quantity')->orWhere('max_quantity', '>=', $qty);
            })
            ->orderByRaw("CASE customer_type WHEN 'distributor' THEN 1 WHEN 'reseller' THEN 2 WHEN 'grosir' THEN 3 WHEN 'wholesale' THEN 4 ELSE 5 END")
            ->orderByDesc('min_quantity')
            ->value('price');

        return $price !== null ? (float) $price : null;
    }

    public function currentLocationId(): int
    {
        $user = auth()->user();
        if ($user && !empty($user->location_id)) {
            return (int) $user->location_id;
        }

        return Location::defaultWarehouseId();
    }
}
