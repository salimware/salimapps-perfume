<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Mengisi 10 baris data dummy produk parfum untuk keperluan demo / pengujian UI.
 *
 * Jalankan dengan:
 *   php artisan db:seed --class=DummyProductSeeder
 *
 * Seeder ini idempoten (memakai product_code sebagai kunci), sehingga aman
 * dijalankan berulang kali tanpa menghasilkan duplikat.
 */
class DummyProductSeeder extends Seeder
{
    public function run(): void
    {
        $unitIds = $this->resolveUnits();
        $brandIds = $this->resolveBrands();
        $profileIds = $this->resolveProfiles();

        $products = [
            [
                'product_code' => 'DUM-LUZ-OMBRE',
                'name' => 'Ombre Nomade Inspired (Luzi)',
                'slug' => 'ombre-nomade-inspired-luzi',
                'type' => 'fragrance_oil',
                'brand' => 'luzi',
                'inspiration' => 'tom-ford',
                'profile' => 'woody',
                'gender' => 'unisex',
                'top_notes' => 'Raspberry, Bergamot, Saffron',
                'middle_notes' => 'Oud, Rose, Geranium',
                'base_notes' => 'Leather, Amberwood, Benzoin',
                'unit' => 'gr',
                'cost_price' => 1750.00,
                'retail_price' => 3500.00,
                'stock_quantity' => 1450.00,
                'min_stock_alert' => 150.00,
                'description' => 'Dummy: bibit oud smoky mewah dengan sentuhan raspberry manis, projection sangat kuat.',
            ],
            [
                'product_code' => 'DUM-MAN-LIBRE',
                'name' => 'Libre Intense (Mane)',
                'slug' => 'libre-intense-mane',
                'type' => 'fragrance_oil',
                'brand' => 'mane',
                'inspiration' => 'yves-saint-laurent',
                'profile' => 'floral',
                'gender' => 'female',
                'top_notes' => 'Lavender, Mandarin, Blackcurrant',
                'middle_notes' => 'Orange Blossom, Jasmine Sambac',
                'base_notes' => 'Vanilla, Cedar, Ambergris',
                'unit' => 'gr',
                'cost_price' => 1350.00,
                'retail_price' => 2700.00,
                'stock_quantity' => 980.00,
                'min_stock_alert' => 120.00,
                'description' => 'Dummy: floral lavender Perancis yang tegas, segar, dan feminin modern.',
            ],
            [
                'product_code' => 'DUM-IBE-EROS',
                'name' => 'Eros Flame (Iberchem)',
                'slug' => 'eros-flame-iberchem',
                'type' => 'fragrance_oil',
                'brand' => 'iberchem',
                'inspiration' => null,
                'profile' => 'fresh-citrus',
                'gender' => 'male',
                'top_notes' => 'Lemon, Black Pepper, Mandarin',
                'middle_notes' => 'Geranium, Rosemary, Rose',
                'base_notes' => 'Vanilla, Cedarwood, Tonka Bean',
                'unit' => 'gr',
                'cost_price' => 1250.00,
                'retail_price' => 2500.00,
                'stock_quantity' => 1120.00,
                'min_stock_alert' => 100.00,
                'description' => 'Dummy: citrus segar berenergi dengan jejak vanilla hangat, cocok untuk pria aktif.',
            ],
            [
                'product_code' => 'DUM-CPL-TOBACCO',
                'name' => 'Tobacco Vanille (CPL Aromas)',
                'slug' => 'tobacco-vanille-cpl-aromas',
                'type' => 'fragrance_oil',
                'brand' => 'cpl-aromas',
                'inspiration' => 'tom-ford',
                'profile' => 'gourmand-sweet',
                'gender' => 'unisex',
                'top_notes' => 'Tobacco Leaf, Spicy Notes',
                'middle_notes' => 'Vanilla, Cocoa, Tonka Bean',
                'base_notes' => 'Dried Fruits, Woody Notes',
                'unit' => 'gr',
                'cost_price' => 1650.00,
                'retail_price' => 3300.00,
                'stock_quantity' => 85.00,
                'min_stock_alert' => 100.00,
                'description' => 'Dummy: gourmand tembakau-manis mewah. Stok sengaja di bawah minimum untuk uji badge "Menipis".',
            ],
            [
                'product_code' => 'DUM-PFX-ELIXIR',
                'name' => 'Sauvage Elixir (Parfex)',
                'slug' => 'sauvage-elixir-parfex',
                'type' => 'fragrance_oil',
                'brand' => 'parfex',
                'inspiration' => 'christian-dior',
                'profile' => 'aromatic-fougere',
                'gender' => 'male',
                'top_notes' => 'Cinnamon, Nutmeg, Grapefruit',
                'middle_notes' => 'Lavender, Cardamom',
                'base_notes' => 'Licorice, Sandalwood, Patchouli',
                'unit' => 'gr',
                'cost_price' => 1700.00,
                'retail_price' => 3400.00,
                'stock_quantity' => 1320.00,
                'min_stock_alert' => 120.00,
                'description' => 'Dummy: versi elixir yang lebih pekat, rempah hangat dan kayu maskulin tahan lama.',
            ],
            [
                'product_code' => 'DUM-BEL-BLEU',
                'name' => 'Bleu de Chanel Parfum (Bell)',
                'slug' => 'bleu-de-chanel-parfum-bell',
                'type' => 'fragrance_oil',
                'brand' => 'bell-flavors-fragrances',
                'inspiration' => 'chanel',
                'profile' => 'woody',
                'gender' => 'male',
                'top_notes' => 'Grapefruit, Lemon, Mint',
                'middle_notes' => 'Ginger, Nutmeg, Jasmine',
                'base_notes' => 'Incense, Sandalwood, Cedar',
                'unit' => 'gr',
                'cost_price' => 1500.00,
                'retail_price' => 3000.00,
                'stock_quantity' => 0.00,
                'min_stock_alert' => 100.00,
                'description' => 'Dummy: aroma kayu segar ikonik pria. Stok sengaja 0 untuk uji badge "Habis".',
            ],
            [
                'product_code' => 'DUM-LUZ-DELINA',
                'name' => 'Delina Exclusif (Luzi)',
                'slug' => 'delina-exclusif-luzi',
                'type' => 'fragrance_oil',
                'brand' => 'luzi',
                'inspiration' => null,
                'profile' => 'floral',
                'gender' => 'female',
                'top_notes' => 'Lychee, Rhubarb, Bergamot',
                'middle_notes' => 'Turkish Rose, Peony, Vanilla',
                'base_notes' => 'Cashmeran, Musk, Amber',
                'unit' => 'gr',
                'cost_price' => 1600.00,
                'retail_price' => 3200.00,
                'stock_quantity' => 760.00,
                'min_stock_alert' => 100.00,
                'description' => 'Dummy: rose mewah berpadu lychee manis, sangat digemari segmen wanita premium.',
            ],
            [
                'product_code' => 'DUM-MAN-PROFONDO',
                'name' => 'Acqua di Gio Profondo (Mane)',
                'slug' => 'acqua-di-gio-profondo-mane',
                'type' => 'fragrance_oil',
                'brand' => 'mane',
                'inspiration' => null,
                'profile' => 'aquatic-marine',
                'gender' => 'male',
                'top_notes' => 'Sea Notes, Aquozone, Bergamot',
                'middle_notes' => 'Rosemary, Lavender, Cypress',
                'base_notes' => 'Musk, Patchouli, Mineral Amber',
                'unit' => 'gr',
                'cost_price' => 1300.00,
                'retail_price' => 2600.00,
                'stock_quantity' => 1040.00,
                'min_stock_alert' => 100.00,
                'description' => 'Dummy: segar laut yang bersih dan dingin, favorit untuk cuaca tropis.',
            ],
            [
                'product_code' => 'DUM-IBE-GOODGIRL',
                'name' => 'Good Girl (Iberchem)',
                'slug' => 'good-girl-iberchem',
                'type' => 'fragrance_oil',
                'brand' => 'iberchem',
                'inspiration' => null,
                'profile' => 'oriental-amber',
                'gender' => 'female',
                'top_notes' => 'Almond, Coffee, Lemon',
                'middle_notes' => 'Tuberose, Jasmine Sambac, Orris',
                'base_notes' => 'Tonka Bean, Cocoa, Patchouli',
                'unit' => 'gr',
                'cost_price' => 1400.00,
                'retail_price' => 2800.00,
                'stock_quantity' => 615.00,
                'min_stock_alert' => 100.00,
                'description' => 'Dummy: oriental gourmand sensual dengan kopi-almond, cocok untuk malam hari.',
            ],
            [
                'product_code' => 'DUM-CPL-LAYTON',
                'name' => 'Layton Inspired (CPL Aromas)',
                'slug' => 'layton-inspired-cpl-aromas',
                'type' => 'fragrance_oil',
                'brand' => 'cpl-aromas',
                'inspiration' => null,
                'profile' => 'fruity',
                'gender' => 'unisex',
                'top_notes' => 'Apple, Bergamot, Lavender',
                'middle_notes' => 'Geranium, Violet, Jasmine',
                'base_notes' => 'Vanilla, Sandalwood, Guaiac Wood',
                'unit' => 'gr',
                'cost_price' => 1550.00,
                'retail_price' => 3100.00,
                'stock_quantity' => 890.00,
                'min_stock_alert' => 100.00,
                'description' => 'Dummy: buah apel segar berpadu vanilla-kayu, aroma serbaguna pria dan wanita.',
            ],
        ];

        $now = now();

        foreach ($products as $p) {
            $payload = [
                'product_code' => $p['product_code'],
                'name' => $p['name'],
                'slug' => $p['slug'],
                'type' => $p['type'],
                'brand_id' => $brandIds[$p['brand']] ?? null,
                'inspiration_brand_id' => $p['inspiration'] !== null ? ($brandIds[$p['inspiration']] ?? null) : null,
                'fragrance_profile_id' => $profileIds[$p['profile']] ?? null,
                'gender' => $p['gender'],
                'top_notes' => $p['top_notes'],
                'middle_notes' => $p['middle_notes'],
                'base_notes' => $p['base_notes'],
                'base_unit_id' => $unitIds[$p['unit']] ?? null,
                'cost_price' => $p['cost_price'],
                'retail_price' => $p['retail_price'],
                'stock_quantity' => $p['stock_quantity'],
                'min_stock_alert' => $p['min_stock_alert'],
                'description' => $p['description'],
                'is_active' => true,
                'updated_at' => $now,
            ];

            $existing = DB::table('products')->where('product_code', $p['product_code'])->first();

            if ($existing) {
                DB::table('products')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('products')->insert(array_merge($payload, [
                    'created_at' => $now,
                ]));
            }
        }

        $this->command?->info('DummyProductSeeder: 10 baris produk dummy berhasil dimasukkan/diperbarui.');
    }

    /**
     * @return array<string, int>
     */
    private function resolveUnits(): array
    {
        $symbols = ['gr', 'ml', 'pcs'];
        $map = [];

        foreach ($symbols as $symbol) {
            $row = DB::table('units')->where('symbol', $symbol)->first();
            if ($row) {
                $map[$symbol] = (int) $row->id;
            }
        }

        return $map;
    }

    /**
     * @return array<string, int>
     */
    private function resolveBrands(): array
    {
        $slugs = [
            'luzi', 'mane', 'iberchem', 'cpl-aromas', 'parfex', 'bell-flavors-fragrances',
            'maison-francis-kurkdjian', 'christian-dior', 'yves-saint-laurent', 'creed',
            'jo-malone-london', 'tom-ford', 'chanel',
        ];
        $map = [];

        foreach ($slugs as $slug) {
            $row = DB::table('perfume_brands')->where('slug', $slug)->first();
            if ($row) {
                $map[$slug] = (int) $row->id;
            }
        }

        return $map;
    }

    /**
     * @return array<string, int>
     */
    private function resolveProfiles(): array
    {
        $map = [];

        foreach (DB::table('fragrance_profiles')->get(['id', 'name']) as $row) {
            $map[Str::slug((string) $row->name)] = (int) $row->id;
        }

        return $map;
    }
}
