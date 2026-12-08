<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasTable('customer_segments') || !DB::getSchemaBuilder()->hasTable('price_lists')) {
            return;
        }

        // 1. Petakan segmen pelanggan lama berdasarkan customer_type.
        $segmentMap = [
            'retail' => 'RETAIL',
            'reseller' => 'RESELLER',
            'distributor' => 'DISTRIBUTOR',
            'grosir' => 'GROSIR',
            'wholesale' => 'GROSIR',
        ];

        foreach ($segmentMap as $customerType => $code) {
            $segmentId = DB::table('customer_segments')->where('code', $code)->value('id');
            if ($segmentId) {
                DB::table('customers')
                    ->whereNull('segment_id')
                    ->where('customer_type', $customerType)
                    ->update(['segment_id' => $segmentId, 'updated_at' => now()]);
            }
        }

        // 2. Buat price list baseline per segmen.
        $segments = DB::table('customer_segments')->get();
        $today = now()->toDateString();

        foreach ($segments as $segment) {
            $code = 'PL-' . strtoupper((string) $segment->code);
            $priceListId = DB::table('price_lists')->where('code', $code)->value('id');

            if (!$priceListId) {
                $priceListId = DB::table('price_lists')->insertGetId([
                    'code' => $code,
                    'name' => 'Price List ' . $segment->name,
                    'segment_id' => $segment->id,
                    'location_id' => null,
                    'valid_from' => $today,
                    'valid_to' => null,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $products = DB::table('products')->where('is_active', true)->get();

            foreach ($products as $product) {
                $retail = (float) $product->retail_price;
                $cost = (float) $product->cost_price;

                $price = match ($segment->type) {
                    'internal_outlet' => $cost,
                    'distributor' => $this->tierPrice((int) $product->id, ['distributor', 'all']) ?? round($retail * 0.92, 2),
                    'reseller' => $this->tierPrice((int) $product->id, ['reseller', 'all']) ?? round($retail * 0.97, 2),
                    'wholesale' => $this->tierPrice((int) $product->id, ['grosir', 'wholesale', 'all']) ?? round($retail * 0.95, 2),
                    default => $retail,
                };

                DB::table('price_list_items')->updateOrInsert(
                    [
                        'price_list_id' => $priceListId,
                        'product_id' => $product->id,
                        'min_qty' => 1,
                    ],
                    [
                        'unit_price' => round((float) $price, 2),
                        'discount_percent' => 0,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        // 3. Tandai lokasi outlet default memakai segmen retail jika belum diisi.
        $retailSegmentId = DB::table('customer_segments')->where('code', 'RETAIL')->value('id');
        if ($retailSegmentId) {
            DB::table('locations')->where('type', 'outlet')->whereNull('segment_id')->update([
                'segment_id' => $retailSegmentId,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Seed data tidak dihapus otomatis agar aman terhadap data operasional.
    }

    private function tierPrice(int $productId, array $types): ?float
    {
        $price = DB::table('product_tier_prices')
            ->where('product_id', $productId)
            ->whereIn('customer_type', $types)
            ->orderBy('min_quantity')
            ->value('price');

        return $price !== null ? (float) $price : null;
    }
};
