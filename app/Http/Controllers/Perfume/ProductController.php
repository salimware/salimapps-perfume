<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\ProductTierPrice;
use App\Models\PerfumeBrand;
use App\Models\FragranceProfile;
use App\Models\Unit;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text' => __('perfume.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
                'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>',
            ],
            [
                'text' => __('perfume.text_catalog'),
                'href' => '#',
                'icon' => '',
                'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>',
            ],
            [
                'text' => __('perfume.text_products'),
                'href' => route('products'),
                'icon' => '',
            ],
        ];

        $brands = PerfumeBrand::where('is_active', true)->orderBy('name')->get();
        $profiles = FragranceProfile::where('is_active', true)->orderBy('sort_order')->get();
        $metrics = $this->calculateMetrics();

        return view('backend.perfume.product.index', [
            'title' => __('perfume.text_products'),
            'subtitle' => __('perfume.text_product_list'),
            'breadcrumbs' => $breadcrumbs,
            'brands' => $brands,
            'profiles' => $profiles,
            'metrics' => $metrics,
        ]);
    }

    public function getProducts(Request $request): JsonResponse
    {
        $params = [
            'search' => $request->input('search.value'),
            'type' => $request->input('type', ''),
            'brand_id' => $request->input('brand_id', ''),
            'profile_id' => $request->input('profile_id', ''),
            'gender' => $request->input('gender', ''),
            'stock_status' => $request->input('stock_status', ''),
            'status' => $request->input('status', ''),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = Product::getDataTable($params);

        $placeholder = Storage::url('uploads/images/no-image.png');

        $formattedData = $result['records']->map(function ($product) use ($placeholder) {
            $imageUrl = !empty($product->image) && Storage::disk('public')->exists($product->image)
                ? Storage::url($product->image)
                : (!empty($product->image) && file_exists(public_path($product->image)) ? asset($product->image) : $placeholder);

            $typeBadge = match ($product->type) {
                'fragrance_oil' => '<span class="badge badge-primary"><i class="fa fa-spray-can me-1"></i> ' . __('perfume.type_fragrance_oil') . '</span>',
                'solvent' => '<span class="badge badge-info"><i class="fa fa-flask me-1"></i> ' . __('perfume.type_solvent') . '</span>',
                'bottle' => '<span class="badge badge-success"><i class="fa fa-wine-bottle me-1"></i> ' . __('perfume.type_bottle') . '</span>',
                'accessory' => '<span class="badge badge-warning"><i class="fa fa-vial me-1"></i> ' . __('perfume.type_accessory') . '</span>',
                default => '<span class="badge badge-secondary">' . __('perfume.type_finished_perfume') . '</span>',
            };

            $profileBadge = '';
            if (!empty($product->profile_name)) {
                $profileBadge = sprintf(
                    '<span class="badge" style="background-color: %s; color: #fff;">%s</span>',
                    e($product->profile_color ?? '#6366f1'),
                    e($product->profile_name)
                );
            }

            // Status stok
            $stockQty = (float) $product->stock_quantity;
            $minAlert = (float) $product->min_stock_alert;
            if ($stockQty <= 0) {
                $stockBadge = '<span class="badge badge-danger font-12"><i class="fa fa-times-circle me-1"></i> Habis (0 ' . e($product->unit_symbol ?? '') . ')</span>';
            } elseif ($stockQty <= $minAlert) {
                $stockBadge = '<span class="badge badge-warning text-dark font-12"><i class="fa fa-exclamation-triangle me-1"></i> ' . number_format($stockQty, 0, ',', '.') . ' ' . e($product->unit_symbol ?? '') . ' (Menipis)</span>';
            } else {
                $stockBadge = '<span class="badge badge-success font-12">' . number_format($stockQty, 0, ',', '.') . ' ' . e($product->unit_symbol ?? '') . '</span>';
            }

            return [
                'id' => $product->id,
                'primary_key' => Crypt::encryptString((string) $product->id),
                'product_code' => e($product->product_code),
                'name' => e($product->name),
                'slug' => e($product->slug),
                'type' => $product->type,
                'type_badge' => $typeBadge,
                'brand_name' => e($product->brand_name ?? '-'),
                'inspiration_brand_name' => e($product->inspiration_brand_name ?? '-'),
                'profile_badge' => $profileBadge,
                'gender' => $product->gender,
                'cost_price' => (float) $product->cost_price,
                'cost_price_formatted' => 'Rp ' . number_format((float) $product->cost_price, 0, ',', '.'),
                'retail_price' => (float) $product->retail_price,
                'retail_price_formatted' => 'Rp ' . number_format((float) $product->retail_price, 0, ',', '.'),
                'unit_symbol' => e($product->unit_symbol ?? ''),
                'stock_quantity' => $stockQty,
                'stock_badge' => $stockBadge,
                'image_url' => $imageUrl,
                'is_active' => (bool) $product->is_active,
                'created_at' => $product->created_at ? date('d M Y', strtotime($product->created_at)) : '-',
                'edit_url' => route('products.edit', ['primary_key' => Crypt::encryptString((string) $product->id)]),
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $result['totalRecords'],
            'recordsFiltered' => $result['filteredRecords'],
            'data' => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $primaryKey = $request->query('primary_key');
        $product = null;

        if (!empty($primaryKey)) {
            try {
                $id = (int) Crypt::decryptString($primaryKey);
                $product = Product::with(['productUnits', 'tierPrices'])->find($id);
            } catch (\Throwable) {
                $product = null;
            }
            $subtitle = __('perfume.text_product_edit');
        } else {
            $subtitle = __('perfume.text_product_add');
        }

        $breadcrumbs = [
            [
                'text' => __('perfume.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('perfume.text_products'),
                'href' => route('products'),
                'icon' => '',
            ],
            [
                'text' => $subtitle,
                'href' => '',
                'icon' => '',
            ],
        ];

        $placeholder = Storage::url('uploads/images/no-image.png');

        $brands = PerfumeBrand::where('is_active', true)->orderBy('name')->get();
        $profiles = FragranceProfile::where('is_active', true)->orderBy('sort_order')->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();

        $data = [
            'primary_key' => $primaryKey ?? '',
            'product_code' => $product->product_code ?? '',
            'name' => $product->name ?? '',
            'slug' => $product->slug ?? '',
            'type' => $product->type ?? 'fragrance_oil',
            'brand_id' => $product->brand_id ?? '',
            'inspiration_brand_id' => $product->inspiration_brand_id ?? '',
            'fragrance_profile_id' => $product->fragrance_profile_id ?? '',
            'gender' => $product->gender ?? 'unisex',
            'top_notes' => $product->top_notes ?? '',
            'middle_notes' => $product->middle_notes ?? '',
            'base_notes' => $product->base_notes ?? '',
            'base_unit_id' => $product->base_unit_id ?? '',
            'cost_price' => $product ? (float) $product->cost_price : 0,
            'retail_price' => $product ? (float) $product->retail_price : 0,
            'stock_quantity' => $product ? (float) $product->stock_quantity : 0,
            'min_stock_alert' => $product ? (float) $product->min_stock_alert : 10,
            'image' => $product->image ?? '',
            'thumb' => !empty($product->image) && Storage::disk('public')->exists($product->image) ? Storage::url($product->image) : $placeholder,
            'placeholder' => $placeholder,
            'description' => $product->description ?? '',
            'is_active' => $product ? (int) $product->is_active : 1,
            'product_units' => $product ? $product->productUnits : collect(),
            'tier_prices' => $product ? $product->tierPrices : collect(),
        ];

        return view('backend.perfume.product.form', [
            'title' => __('perfume.text_products'),
            'subtitle' => $subtitle,
            'breadcrumbs' => $breadcrumbs,
            'data' => $data,
            'brands' => $brands,
            'profiles' => $profiles,
            'units' => $units,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $productCode = trim((string) $request->input('product_code', ''));
        if (empty($productCode)) {
            $json['error']['product_code'] = 'Kode produk / SKU wajib diisi.';
        } elseif (mb_strlen($productCode) > 50) {
            $json['error']['product_code'] = 'Kode produk maksimal 50 karakter.';
        }

        $name = trim((string) $request->input('name', ''));
        if (empty($name)) {
            $json['error']['name'] = 'Nama produk / varian aroma wajib diisi.';
        } elseif (mb_strlen($name) > 200) {
            $json['error']['name'] = 'Nama produk maksimal 200 karakter.';
        }

        $baseUnitId = (int) $request->input('base_unit_id', 0);
        if ($baseUnitId <= 0) {
            $json['error']['base_unit_id'] = 'Satuan dasar produk wajib dipilih.';
        }

        $primaryKey = $request->input('primary_key');
        $id = null;
        if (!empty($primaryKey)) {
            try {
                $id = (int) Crypt::decryptString($primaryKey);
            } catch (\Throwable) {
                $json['error']['general'] = __('perfume.error_notfound');
            }
        }

        // Cek unik kode produk
        $codeCheck = Product::where('product_code', $productCode);
        if ($id) {
            $codeCheck->where('id', '!=', $id);
        }
        if ($codeCheck->exists()) {
            $json['error']['product_code'] = __('perfume.error_product_code_exists');
        }

        // Slug
        $slug = trim((string) $request->input('slug', ''));
        if (empty($slug)) {
            $slug = Str::slug($name);
        } else {
            $slug = Str::slug($slug);
        }

        $slugCheck = Product::where('slug', $slug);
        if ($id) {
            $slugCheck->where('id', '!=', $id);
        }
        if ($slugCheck->exists()) {
            $slug .= '-' . Str::random(4);
        }

        if (empty($json['error'])) {
            DB::beginTransaction();
            try {
                $productData = [
                    'product_code' => $productCode,
                    'name' => $name,
                    'slug' => $slug,
                    'type' => $request->input('type', 'fragrance_oil'),
                    'brand_id' => $request->input('brand_id') ? (int) $request->input('brand_id') : null,
                    'inspiration_brand_id' => $request->input('inspiration_brand_id') ? (int) $request->input('inspiration_brand_id') : null,
                    'fragrance_profile_id' => $request->input('fragrance_profile_id') ? (int) $request->input('fragrance_profile_id') : null,
                    'gender' => $request->input('gender', 'unisex'),
                    'top_notes' => trim((string) $request->input('top_notes', '')) ?: null,
                    'middle_notes' => trim((string) $request->input('middle_notes', '')) ?: null,
                    'base_notes' => trim((string) $request->input('base_notes', '')) ?: null,
                    'base_unit_id' => $baseUnitId,
                    'cost_price' => (float) $request->input('cost_price', 0),
                    'retail_price' => (float) $request->input('retail_price', 0),
                    'stock_quantity' => (float) $request->input('stock_quantity', 0),
                    'min_stock_alert' => (float) $request->input('min_stock_alert', 10),
                    'image' => $request->input('image') ?: null,
                    'description' => trim((string) $request->input('description', '')) ?: null,
                    'is_active' => (bool) $request->input('is_active', 1),
                ];

                if ($id) {
                    $product = Product::findOrFail($id);
                    $oldValues = $product->toArray();
                    $product->update($productData);

                    ActivityLog::record(
                        'update',
                        'product',
                        "Memperbarui produk parfum: {$product->name} ({$product->product_code})",
                        $oldValues,
                        $product->toArray()
                    );
                } else {
                    $product = Product::create($productData);

                    ActivityLog::record(
                        'create',
                        'product',
                        "Menambahkan produk parfum baru: {$product->name} ({$product->product_code})",
                        null,
                        $product->toArray()
                    );
                }

                // Sync Konversi Satuan Sekunder (Product Units)
                ProductUnit::where('product_id', $product->id)->delete();
                $unitsData = $request->input('product_units', []);
                if (is_array($unitsData)) {
                    foreach ($unitsData as $u) {
                        if (!empty($u['unit_id']) && !empty($u['multiplier'])) {
                            ProductUnit::create([
                                'product_id' => $product->id,
                                'unit_id' => (int) $u['unit_id'],
                                'multiplier' => (float) $u['multiplier'],
                                'barcode' => !empty($u['barcode']) ? trim((string) $u['barcode']) : null,
                                'cost_price' => isset($u['cost_price']) && $u['cost_price'] !== '' ? (float) $u['cost_price'] : null,
                                'retail_price' => isset($u['retail_price']) && $u['retail_price'] !== '' ? (float) $u['retail_price'] : null,
                            ]);
                        }
                    }
                }

                // Sync Skema Harga Bertingkat Grosir (Tier Prices)
                ProductTierPrice::where('product_id', $product->id)->delete();
                $tiersData = $request->input('tier_prices', []);
                if (is_array($tiersData)) {
                    foreach ($tiersData as $t) {
                        if (!empty($t['min_quantity']) && isset($t['price']) && $t['price'] !== '') {
                            ProductTierPrice::create([
                                'product_id' => $product->id,
                                'unit_id' => !empty($t['unit_id']) ? (int) $t['unit_id'] : null,
                                'customer_type' => !empty($t['customer_type']) ? $t['customer_type'] : 'all',
                                'min_quantity' => (float) $t['min_quantity'],
                                'max_quantity' => !empty($t['max_quantity']) ? (float) $t['max_quantity'] : null,
                                'price' => (float) $t['price'],
                            ]);
                        }
                    }
                }

                DB::commit();

                $json['success'] = __('perfume.success_save');
                $json['redirect'] = route('products');
            } catch (\Throwable $e) {
                DB::rollBack();
                $json['error']['general'] = 'Gagal menyimpan produk: ' . $e->getMessage();
            }
        }

        return response()->json($json);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected', []);
        if (empty($selected) || !is_array($selected)) {
            return response()->json(['error' => 'Pilih minimal satu produk untuk dihapus.']);
        }

        $deletedCount = 0;
        foreach ($selected as $key) {
            try {
                $id = (int) Crypt::decryptString($key);
                $product = Product::find($id);
                if ($product) {
                    $productName = $product->name;
                    $product->delete();
                    $deletedCount++;

                    ActivityLog::record(
                        'delete',
                        'product',
                        "Menghapus produk: {$productName}"
                    );
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return response()->json([
            'success' => "{$deletedCount} produk berhasil dihapus.",
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $primaryKey = $request->input('primary_key');
        try {
            $id = (int) Crypt::decryptString($primaryKey);
            $product = Product::findOrFail($id);
            $product->is_active = !$product->is_active;
            $product->save();

            ActivityLog::record(
                'update',
                'product',
                "Mengubah status produk {$product->name} menjadi: " . ($product->is_active ? 'Aktif' : 'Nonaktif')
            );

            return response()->json([
                'success' => __('perfume.success_status'),
                'is_active' => $product->is_active,
                'metrics' => $this->calculateMetrics(),
            ]);
        } catch (\Throwable) {
            return response()->json(['error' => __('perfume.error_notfound')], 404);
        }
    }

    public function quickSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $type = trim((string) $request->input('type', ''));

        $query = DB::table('products')
            ->leftJoin('units', 'units.id', '=', 'products.base_unit_id')
            ->leftJoin('perfume_brands', 'perfume_brands.id', '=', 'products.brand_id')
            ->where('products.is_active', true)
            ->select(
                'products.id',
                'products.product_code',
                'products.name',
                'products.type',
                'products.cost_price',
                'products.retail_price',
                'products.stock_quantity',
                'units.symbol as unit_symbol',
                'perfume_brands.name as brand_name'
            );

        if (!empty($type)) {
            $query->where('products.type', $type);
        }

        if (!empty($q)) {
            $query->where(function ($w) use ($q) {
                $w->where('products.name', 'like', "%{$q}%")
                  ->orWhere('products.product_code', 'like', "%{$q}%")
                  ->orWhere('perfume_brands.name', 'like', "%{$q}%");
            });
        }

        $items = $query->limit(20)->get();

        return response()->json([
            'results' => $items,
        ]);
    }

    public function getMetrics(): JsonResponse
    {
        return response()->json($this->calculateMetrics());
    }

    private function calculateMetrics(): array
    {
        $total = DB::table('products')->count();
        $fragranceOils = DB::table('products')->where('type', 'fragrance_oil')->count();
        $bottles = DB::table('products')->where('type', 'bottle')->count();
        $solvents = DB::table('products')->where('type', 'solvent')->count();
        $lowStock = DB::table('products')
            ->whereColumn('stock_quantity', '<=', 'min_stock_alert')
            ->count();

        return [
            'total' => $total,
            'fragrance_oils' => $fragranceOils,
            'bottles' => $bottles,
            'solvents' => $solvents,
            'low_stock' => $lowStock,
        ];
    }
}
