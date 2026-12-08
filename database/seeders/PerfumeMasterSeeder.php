<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerfumeMasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Units
        $units = [
            ['name' => 'Gram', 'symbol' => 'gr', 'type' => 'weight'],
            ['name' => 'Mililiter', 'symbol' => 'ml', 'type' => 'volume'],
            ['name' => 'Kilogram', 'symbol' => 'kg', 'type' => 'weight'],
            ['name' => 'Liter', 'symbol' => 'ltr', 'type' => 'volume'],
            ['name' => 'Pieces', 'symbol' => 'pcs', 'type' => 'piece'],
            ['name' => 'Lusin', 'symbol' => 'lsn', 'type' => 'package'],
            ['name' => 'Karton', 'symbol' => 'ktn', 'type' => 'package'],
            ['name' => 'Kaleng Segel', 'symbol' => 'klg', 'type' => 'package'],
            ['name' => 'Jerigen', 'symbol' => 'jrg', 'type' => 'package'],
        ];

        $unitMap = [];
        foreach ($units as $u) {
            $existing = DB::table('units')->where('symbol', $u['symbol'])->first();
            if ($existing) {
                $unitMap[$u['symbol']] = $existing->id;
            } else {
                $id = DB::table('units')->insertGetId([
                    'name' => $u['name'],
                    'symbol' => $u['symbol'],
                    'type' => $u['type'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $unitMap[$u['symbol']] = $id;
            }
        }

        // 2. Seed Fragrance Profiles (Olfactory Families)
        $profiles = [
            ['name' => 'Woody', 'description' => 'Aroma kayu hangat yang elegan dan maskulin (Cedarwood, Sandalwood, Agarwood/Oud, Vetiver)', 'color_badge' => '#854d0e', 'icon' => 'fa-tree', 'sort_order' => 1],
            ['name' => 'Floral', 'description' => 'Aroma bunga mekar segar nan feminin memikat (Rose, Jasmine, Lavender, Peony, Lily)', 'color_badge' => '#db2777', 'icon' => 'fa-spa', 'sort_order' => 2],
            ['name' => 'Fresh / Citrus', 'description' => 'Kesegaran buah sitrun berenergi dan membangkitkan semangat (Bergamot, Lemon, Orange, Grapefruit)', 'color_badge' => '#ca8a04', 'icon' => 'fa-lemon', 'sort_order' => 3],
            ['name' => 'Oriental / Amber', 'description' => 'Wangi eksotis sensual dengan sentuhan rempah hangat (Amber, Spices, Resin, Balsamic)', 'color_badge' => '#ea580c', 'icon' => 'fa-fire-flame-curved', 'sort_order' => 4],
            ['name' => 'Gourmand / Sweet', 'description' => 'Aroma manis menggoda laksana dessert lezat (Vanilla, Caramel, Chocolate, Coffee, Honey)', 'color_badge' => '#d97706', 'icon' => 'fa-cake-candles', 'sort_order' => 5],
            ['name' => 'Aquatic / Marine', 'description' => 'Sensasi hembusan udara laut yang bersih, dingin, dan menenangkan (Sea Salt, Oceanic Breeze)', 'color_badge' => '#0284c7', 'icon' => 'fa-water', 'sort_order' => 6],
            ['name' => 'Fruity', 'description' => 'Aroma manis buah-buahan ranum yang ceria dan segar (Apple, Peach, Berries, Pear)', 'color_badge' => '#e11d48', 'icon' => 'fa-apple-whole', 'sort_order' => 7],
            ['name' => 'Aromatic / Fougere', 'description' => 'Kombinasi klasik aroma herba dan lumut yang berwibawa (Sage, Rosemary, Lavender, Oakmoss)', 'color_badge' => '#059669', 'icon' => 'fa-leaf', 'sort_order' => 8],
        ];

        $profileMap = [];
        foreach ($profiles as $p) {
            $slug = Str::slug($p['name']);
            $existing = DB::table('fragrance_profiles')->where('slug', $slug)->first();
            if ($existing) {
                $profileMap[$slug] = $existing->id;
            } else {
                $id = DB::table('fragrance_profiles')->insertGetId([
                    'name' => $p['name'],
                    'slug' => $slug,
                    'description' => $p['description'],
                    'color_badge' => $p['color_badge'],
                    'icon' => $p['icon'],
                    'sort_order' => $p['sort_order'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $profileMap[$slug] = $id;
            }
        }

        // 3. Seed Perfume Brands (Manufacturers & Inspirations)
        $brands = [
            // Manufacturers (Produsen Bibit Murni)
            ['name' => 'Luzi', 'type' => 'manufacturer', 'country' => 'Swiss', 'description' => 'Produsen bibit wangi legendaris asal Swiss berstandar IFRA dunia dengan konsentrasi murni kualitas ultra premium.'],
            ['name' => 'Mane', 'type' => 'manufacturer', 'country' => 'Prancis', 'description' => 'Fragrance house terkemuka asal Prancis dengan formulasi aroma alami berteknologi distilasi tinggi.'],
            ['name' => 'Iberchem', 'type' => 'manufacturer', 'country' => 'Spanyol', 'description' => 'Pabrikan minyak wangi ternama Spanyol yang terkenal dengan karakter wangi oriental dan fresh projection kuat.'],
            ['name' => 'CPL Aromas', 'type' => 'manufacturer', 'country' => 'Inggris', 'description' => 'Rumah fragrance independen terbesar di Inggris spesialis inovasi AromaFusion tahan lama.'],
            ['name' => 'Parfex', 'type' => 'manufacturer', 'country' => 'Prancis', 'description' => 'Produsen minyak wangi dari Grasse, ibu kota parfum dunia di Prancis.'],
            ['name' => 'Bell Flavors & Fragrances', 'type' => 'manufacturer', 'country' => 'Jerman', 'description' => 'Produsen aroma dan bahan baku parfum berstandar presisi industri Jerman.'],

            // Inspirations (Brand Desainer Dunia)
            ['name' => 'Maison Francis Kurkdjian', 'type' => 'inspiration', 'country' => 'Prancis', 'description' => 'Brand haute parfumerie mewah pencipta aroma ikonik Baccarat Rouge 540.'],
            ['name' => 'Christian Dior', 'type' => 'inspiration', 'country' => 'Prancis', 'description' => 'Rumah mode legendaris pencipta mahakarya aroma Sauvage, Miss Dior, dan J’adore.'],
            ['name' => 'Yves Saint Laurent', 'type' => 'inspiration', 'country' => 'Prancis', 'description' => 'Brand luxury dunia pencetus Black Opium, Libre, dan Y Eau de Parfum.'],
            ['name' => 'Creed', 'type' => 'inspiration', 'country' => 'Prancis', 'description' => 'Rumah parfum kerajaan bersejarah pencipta mahakarya Creed Aventus dan Silver Mountain Water.'],
            ['name' => 'Jo Malone London', 'type' => 'inspiration', 'country' => 'Inggris', 'description' => 'Pencipta keanggunan aroma khas Inggris seperti English Pear & Freesia dan Wood Sage.'],
            ['name' => 'Tom Ford', 'type' => 'inspiration', 'country' => 'USA', 'description' => 'Pencetus wangi berani, eksotis, dan berkelas tinggi seperti Oud Wood dan Tobacco Vanille.'],
            ['name' => 'Chanel', 'type' => 'inspiration', 'country' => 'Prancis', 'description' => 'Ikon abadi parfum dunia pencipta Bleu de Chanel dan Coco Mademoiselle.'],
        ];

        $brandMap = [];
        foreach ($brands as $b) {
            $slug = Str::slug($b['name']);
            $existing = DB::table('perfume_brands')->where('slug', $slug)->first();
            if ($existing) {
                $brandMap[$slug] = $existing->id;
            } else {
                $id = DB::table('perfume_brands')->insertGetId([
                    'name' => $b['name'],
                    'slug' => $slug,
                    'type' => $b['type'],
                    'country' => $b['country'],
                    'description' => $b['description'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $brandMap[$slug] = $id;
            }
        }

        // 4. Seed Products
        $products = [
            // Bibit Parfum (Fragrance Oil)
            [
                'product_code' => 'BBT-LUZ-BC540',
                'name' => 'Baccarat Rouge 540 (Luzi)',
                'slug' => 'baccarat-rouge-540-luzi',
                'type' => 'fragrance_oil',
                'brand_id' => $brandMap['luzi'] ?? null,
                'inspiration_brand_id' => $brandMap['maison-francis-kurkdjian'] ?? null,
                'fragrance_profile_id' => $profileMap['oriental-amber'] ?? null,
                'gender' => 'unisex',
                'top_notes' => 'Saffron, Jasmine Grandiflorum',
                'middle_notes' => 'Amberwood, Ambergris Accord',
                'base_notes' => 'Fir Resin, Cedarwood',
                'base_unit_id' => $unitMap['gr'] ?? null,
                'cost_price' => 1500.00,
                'retail_price' => 3000.00,
                'stock_quantity' => 2500.00,
                'min_stock_alert' => 200.00,
                'description' => 'Bibit murni Luzi Swiss karakter manis amberwood mewah, projection tahan lama hingga 24 jam.',
            ],
            [
                'product_code' => 'BBT-MAN-SVG',
                'name' => 'Sauvage Men (Mane)',
                'slug' => 'sauvage-men-mane',
                'type' => 'fragrance_oil',
                'brand_id' => $brandMap['mane'] ?? null,
                'inspiration_brand_id' => $brandMap['christian-dior'] ?? null,
                'fragrance_profile_id' => $profileMap['aromatic-fougere'] ?? null,
                'gender' => 'male',
                'top_notes' => 'Calabrian Bergamot, Black Pepper',
                'middle_notes' => 'Sichuan Pepper, Lavender, Pink Pepper',
                'base_notes' => 'Ambroxan, Cedar, Labdanum',
                'base_unit_id' => $unitMap['gr'] ?? null,
                'cost_price' => 1400.00,
                'retail_price' => 2800.00,
                'stock_quantity' => 3000.00,
                'min_stock_alert' => 200.00,
                'description' => 'Bibit parfum pria paling ikonik dan dicari. Segar pedas berkarakter maskulin elegan.',
            ],
            [
                'product_code' => 'BBT-IBE-BLKOPM',
                'name' => 'Black Opium (Iberchem)',
                'slug' => 'black-opium-iberchem',
                'type' => 'fragrance_oil',
                'brand_id' => $brandMap['iberchem'] ?? null,
                'inspiration_brand_id' => $brandMap['yves-saint-laurent'] ?? null,
                'fragrance_profile_id' => $profileMap['gourmand-sweet'] ?? null,
                'gender' => 'female',
                'top_notes' => 'Pear, Pink Pepper, Orange Blossom',
                'middle_notes' => 'Coffee, Jasmine, Bitter Almond, Licorice',
                'base_notes' => 'Vanilla, Patchouli, Cashmere Wood, Cedar',
                'base_unit_id' => $unitMap['gr'] ?? null,
                'cost_price' => 1300.00,
                'retail_price' => 2600.00,
                'stock_quantity' => 2000.00,
                'min_stock_alert' => 150.00,
                'description' => 'Aroma gourmand kopi vanilla sensual yang sangat memikat untuk malam hari dan acara formal.',
            ],
            [
                'product_code' => 'BBT-CPL-AVNT',
                'name' => 'Aventus King (CPL Aromas)',
                'slug' => 'aventus-king-cpl-aromas',
                'type' => 'fragrance_oil',
                'brand_id' => $brandMap['cpl-aromas'] ?? null,
                'inspiration_brand_id' => $brandMap['creed'] ?? null,
                'fragrance_profile_id' => $profileMap['fruity'] ?? null,
                'gender' => 'male',
                'top_notes' => 'Pineapple, Bergamot, Blackcurrant, Apple',
                'middle_notes' => 'Birch, Patchouli, Moroccan Jasmine, Rose',
                'base_notes' => 'Musk, Oakmoss, Ambergris, Vanille',
                'base_unit_id' => $unitMap['gr'] ?? null,
                'cost_price' => 1600.00,
                'retail_price' => 3200.00,
                'stock_quantity' => 2200.00,
                'min_stock_alert' => 150.00,
                'description' => 'Aroma nanas asap maskulin simbol kesuksesan dan kemewahan. Best-seller di seluruh outlet.',
            ],
            [
                'product_code' => 'BBT-LUZ-ENGP',
                'name' => 'English Pear & Freesia (Luzi)',
                'slug' => 'english-pear-freesia-luzi',
                'type' => 'fragrance_oil',
                'brand_id' => $brandMap['luzi'] ?? null,
                'inspiration_brand_id' => $brandMap['jo-malone-london'] ?? null,
                'fragrance_profile_id' => $profileMap['floral'] ?? null,
                'gender' => 'female',
                'top_notes' => 'King William Pear, Melon',
                'middle_notes' => 'Freesia, Rose',
                'base_notes' => 'Musk, Patchouli, Rhuburb, Amber',
                'base_unit_id' => $unitMap['gr'] ?? null,
                'cost_price' => 1450.00,
                'retail_price' => 2900.00,
                'stock_quantity' => 1800.00,
                'min_stock_alert' => 150.00,
                'description' => 'Keharuman buah pir matang berpadu bunga freesia putih lembut khas putri bangsawan Inggris.',
            ],

            // Pelarut & Campuran (Solvents)
            [
                'product_code' => 'PLR-ABS-PRIMA',
                'name' => 'Absolute Prima 99.9%',
                'slug' => 'absolute-prima-99-9',
                'type' => 'solvent',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['ml'] ?? null,
                'cost_price' => 45.00,
                'retail_price' => 80.00,
                'stock_quantity' => 15000.00,
                'min_stock_alert' => 1000.00,
                'description' => 'Pelarut bibit wangi kualitas tertinggi, tidak berbau tajam, mengunci bibit parfum lebih merata.',
            ],
            [
                'product_code' => 'PLR-ETN-96',
                'name' => 'Etanol / Alkohol Murni 96%',
                'slug' => 'etanol-alkohol-murni-96',
                'type' => 'solvent',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['ml'] ?? null,
                'cost_price' => 25.00,
                'retail_price' => 50.00,
                'stock_quantity' => 25000.00,
                'min_stock_alert' => 2000.00,
                'description' => 'Bahan campuran standar parfum semprot (EDT/EDP), cepat kering dan menyebarkan partikel wangi.',
            ],
            [
                'product_code' => 'PLR-FIX-LONG',
                'name' => 'Fixative Booster Long Lasting',
                'slug' => 'fixative-booster-long-lasting',
                'type' => 'solvent',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['ml'] ?? null,
                'cost_price' => 120.00,
                'retail_price' => 220.00,
                'stock_quantity' => 2500.00,
                'min_stock_alert' => 200.00,
                'description' => 'Zat aditif pengikat molekul aroma agar tidak cepat menguap pada serat pakaian dan kulit.',
            ],

            // Botol & Kemasan (Bottles)
            [
                'product_code' => 'BTL-SP-SQR30',
                'name' => 'Botol Spray Square Kaca 30ml Clear',
                'slug' => 'botol-spray-square-kaca-30ml-clear',
                'type' => 'bottle',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['pcs'] ?? null,
                'cost_price' => 3500.00,
                'retail_price' => 7000.00,
                'stock_quantity' => 350.00,
                'min_stock_alert' => 30.00,
                'description' => 'Botol kaca tebal kotak transparan 30ml dengan kepala semprotan aluminium silver halus.',
            ],
            [
                'product_code' => 'BTL-SP-SQR50',
                'name' => 'Botol Spray Square Kaca 50ml Clear',
                'slug' => 'botol-spray-square-kaca-50ml-clear',
                'type' => 'bottle',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['pcs'] ?? null,
                'cost_price' => 4500.00,
                'retail_price' => 9000.00,
                'stock_quantity' => 300.00,
                'min_stock_alert' => 30.00,
                'description' => 'Ukuran paling favorit untuk racikan 50ml. Kaca bening kristal dengan tutup eksklusif gold/silver.',
            ],
            [
                'product_code' => 'BTL-SP-BLK100',
                'name' => 'Botol Spray Silinder Kaca 100ml Black Matte',
                'slug' => 'botol-spray-silinder-kaca-100ml-black-matte',
                'type' => 'bottle',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['pcs'] ?? null,
                'cost_price' => 7000.00,
                'retail_price' => 14000.00,
                'stock_quantity' => 180.00,
                'min_stock_alert' => 20.00,
                'description' => 'Kemasan 100ml warna hitam doff premium pelindung aroma dari paparan sinar UV matahari.',
            ],
            [
                'product_code' => 'BTL-ROL-HEX6',
                'name' => 'Botol Roll-On 6ml Hexagonal Kaca',
                'slug' => 'botol-roll-on-6ml-hexagonal-kaca',
                'type' => 'bottle',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['pcs'] ?? null,
                'cost_price' => 1800.00,
                'retail_price' => 4000.00,
                'stock_quantity' => 600.00,
                'min_stock_alert' => 50.00,
                'description' => 'Botol roll-on segi enam 6ml khusus minyak wangi murni non-alkohol / parfum saku.',
            ],

            // Aksesoris (Accessories)
            [
                'product_code' => 'AKS-SPT-10ML',
                'name' => 'Spuit Injektor Ukur 10ml',
                'slug' => 'spuit-injektor-ukur-10ml',
                'type' => 'accessory',
                'brand_id' => null,
                'inspiration_brand_id' => null,
                'fragrance_profile_id' => null,
                'gender' => 'not_applicable',
                'top_notes' => null,
                'middle_notes' => null,
                'base_notes' => null,
                'base_unit_id' => $unitMap['pcs'] ?? null,
                'cost_price' => 2000.00,
                'retail_price' => 5000.00,
                'stock_quantity' => 150.00,
                'min_stock_alert' => 15.00,
                'description' => 'Alat suntik takaran presisi untuk meracik bibit parfum ke dalam botol.',
            ],
        ];

        foreach ($products as $p) {
            $existing = DB::table('products')->where('product_code', $p['product_code'])->first();
            $productId = null;
            if ($existing) {
                $productId = $existing->id;
                DB::table('products')->where('id', $productId)->update(array_merge($p, ['updated_at' => now()]));
            } else {
                $productId = DB::table('products')->insertGetId(array_merge($p, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }

            // Seed Product Units (Secondary Wholesale Units)
            if ($p['product_code'] === 'BBT-LUZ-BC540' && isset($unitMap['klg'])) {
                DB::table('product_units')->updateOrInsert(
                    ['product_id' => $productId, 'unit_id' => $unitMap['klg']],
                    [
                        'multiplier' => 1000.00, // 1 kaleng = 1.000 gram
                        'barcode' => 'KLG-LUZ-BC1000',
                        'cost_price' => 1350000.00,
                        'retail_price' => 2500000.00,
                        'updated_at' => now(),
                    ]
                );

                // Tiered pricing for wholesale
                DB::table('product_tier_prices')->updateOrInsert(
                    ['product_id' => $productId, 'customer_type' => 'all', 'min_quantity' => 50.00],
                    [
                        'unit_id' => $unitMap['gr'],
                        'max_quantity' => 249.00,
                        'price' => 2800.00,
                        'updated_at' => now(),
                    ]
                );
                DB::table('product_tier_prices')->updateOrInsert(
                    ['product_id' => $productId, 'customer_type' => 'all', 'min_quantity' => 250.00],
                    [
                        'unit_id' => $unitMap['gr'],
                        'max_quantity' => 999.00,
                        'price' => 2600.00,
                        'updated_at' => now(),
                    ]
                );
                DB::table('product_tier_prices')->updateOrInsert(
                    ['product_id' => $productId, 'customer_type' => 'all', 'min_quantity' => 1000.00],
                    [
                        'unit_id' => $unitMap['gr'],
                        'max_quantity' => null,
                        'price' => 2500.00,
                        'updated_at' => now(),
                    ]
                );
            }

            // Seed Secondary Units for Bottle Spray 50ml
            if ($p['product_code'] === 'BTL-SP-SQR50') {
                if (isset($unitMap['lsn'])) {
                    DB::table('product_units')->updateOrInsert(
                        ['product_id' => $productId, 'unit_id' => $unitMap['lsn']],
                        [
                            'multiplier' => 12.00, // 1 lusin = 12 pcs
                            'barcode' => 'LSN-SP-SQR50',
                            'cost_price' => 50000.00,
                            'retail_price' => 96000.00, // 8.000 / pcs
                            'updated_at' => now(),
                        ]
                    );
                }
                if (isset($unitMap['ktn'])) {
                    DB::table('product_units')->updateOrInsert(
                        ['product_id' => $productId, 'unit_id' => $unitMap['ktn']],
                        [
                            'multiplier' => 144.00, // 1 karton = 144 pcs
                            'barcode' => 'KTN-SP-SQR50',
                            'cost_price' => 580000.00,
                            'retail_price' => 1036800.00, // 7.200 / pcs
                            'updated_at' => now(),
                        ]
                    );
                }

                // Tier pricing for bottle
                DB::table('product_tier_prices')->updateOrInsert(
                    ['product_id' => $productId, 'customer_type' => 'all', 'min_quantity' => 12.00],
                    [
                        'unit_id' => $unitMap['pcs'],
                        'max_quantity' => 71.00,
                        'price' => 8000.00,
                        'updated_at' => now(),
                    ]
                );
                DB::table('product_tier_prices')->updateOrInsert(
                    ['product_id' => $productId, 'customer_type' => 'all', 'min_quantity' => 72.00],
                    [
                        'unit_id' => $unitMap['pcs'],
                        'max_quantity' => null,
                        'price' => 7200.00,
                        'updated_at' => now(),
                    ]
                );
            }
        }

        // 5. Update Admin UserGroup permissions to include new perfume catalog menus
        $adminGroup = DB::table('user_groups')->where('user_group_id', 1)->first();
        if ($adminGroup) {
            $perms = json_decode((string) $adminGroup->permissions, true) ?: [];
            foreach (['menu-catalog', 'menu-product', 'menu-brand', 'menu-fragrance-profile', 'menu-unit', 'menu-inventory', 'menu-pos', 'menu-wholesale', 'menu-purchasing', 'menu-multi-entity', 'menu-reports'] as $perm) {
                if (!in_array($perm, $perms, true)) {
                    $perms[] = $perm;
                }
            }
            DB::table('user_groups')->where('user_group_id', 1)->update([
                'permissions' => json_encode($perms),
                'updated_at' => now(),
            ]);
        }
    }
}
