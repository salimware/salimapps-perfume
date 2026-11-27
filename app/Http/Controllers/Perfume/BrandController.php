<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\PerfumeBrand;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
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
                'text' => __('perfume.text_brands'),
                'href' => route('brands'),
                'icon' => '',
            ],
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.perfume.brand.index', [
            'title' => __('perfume.text_brands'),
            'subtitle' => __('perfume.text_brand_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $metrics,
        ]);
    }

    public function getBrands(Request $request): JsonResponse
    {
        $params = [
            'search' => $request->input('search.value'),
            'type' => $request->input('type', ''),
            'status' => $request->input('status', ''),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = PerfumeBrand::getDataTable($params);

        $placeholder = Storage::url('uploads/images/no-image.png');

        $formattedData = $result['records']->map(function ($brand) use ($placeholder) {
            $logoUrl = !empty($brand->logo) && Storage::disk('public')->exists($brand->logo)
                ? Storage::url($brand->logo)
                : (!empty($brand->logo) && file_exists(public_path($brand->logo)) ? asset($brand->logo) : $placeholder);

            $typeBadge = match ($brand->type) {
                'manufacturer' => '<span class="badge badge-primary"><i class="fa fa-industry me-1"></i> ' . __('perfume.brand_type_manufacturer') . '</span>',
                'inspiration' => '<span class="badge badge-info"><i class="fa fa-sparkles me-1"></i> ' . __('perfume.brand_type_inspiration') . '</span>',
                default => '<span class="badge badge-secondary">' . __('perfume.brand_type_both') . '</span>',
            };

            return [
                'id' => $brand->id,
                'primary_key' => Crypt::encryptString((string) $brand->id),
                'name' => e($brand->name),
                'slug' => e($brand->slug),
                'type' => $brand->type,
                'type_badge' => $typeBadge,
                'country' => e($brand->country ?? '-'),
                'logo_url' => $logoUrl,
                'is_active' => (bool) $brand->is_active,
                'created_at' => $brand->created_at ? date('d M Y, H:i', strtotime($brand->created_at)) : '-',
                'edit_url' => route('brands.edit', ['primary_key' => Crypt::encryptString((string) $brand->id)]),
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
        $brand = null;

        if (!empty($primaryKey)) {
            try {
                $id = (int) Crypt::decryptString($primaryKey);
                $brand = PerfumeBrand::find($id);
            } catch (\Throwable) {
                $brand = null;
            }
            $subtitle = __('perfume.text_brand_edit');
        } else {
            $subtitle = __('perfume.text_brand_add');
        }

        $breadcrumbs = [
            [
                'text' => __('perfume.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('perfume.text_brands'),
                'href' => route('brands'),
                'icon' => '',
            ],
            [
                'text' => $subtitle,
                'href' => '',
                'icon' => '',
            ],
        ];

        $placeholder = Storage::url('uploads/images/no-image.png');

        $data = [
            'primary_key' => $primaryKey ?? '',
            'name' => $brand->name ?? '',
            'slug' => $brand->slug ?? '',
            'type' => $brand->type ?? 'manufacturer',
            'country' => $brand->country ?? '',
            'description' => $brand->description ?? '',
            'logo' => $brand->logo ?? '',
            'thumb' => !empty($brand->logo) && Storage::disk('public')->exists($brand->logo) ? Storage::url($brand->logo) : $placeholder,
            'placeholder' => $placeholder,
            'is_active' => $brand ? (int) $brand->is_active : 1,
        ];

        return view('backend.perfume.brand.form', [
            'title' => __('perfume.text_brands'),
            'subtitle' => $subtitle,
            'breadcrumbs' => $breadcrumbs,
            'data' => $data,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $name = trim((string) $request->input('name', ''));
        if (empty($name)) {
            $json['error']['name'] = 'Nama brand / produsen wajib diisi.';
        } elseif (mb_strlen($name) > 100) {
            $json['error']['name'] = 'Nama maksimal 100 karakter.';
        }

        $type = trim((string) $request->input('type', 'manufacturer'));
        if (!in_array($type, ['manufacturer', 'inspiration', 'both'], true)) {
            $json['error']['type'] = 'Pilihan tipe brand tidak valid.';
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

        $slug = trim((string) $request->input('slug', ''));
        if (empty($slug)) {
            $slug = Str::slug($name);
        } else {
            $slug = Str::slug($slug);
        }

        // Cek duplikasi slug
        $slugCheck = PerfumeBrand::where('slug', $slug);
        if ($id) {
            $slugCheck->where('id', '!=', $id);
        }
        if ($slugCheck->exists()) {
            $json['error']['slug'] = __('perfume.error_slug_exists');
        }

        if (empty($json['error'])) {
            $brandData = [
                'name' => $name,
                'slug' => $slug,
                'type' => $type,
                'country' => trim((string) $request->input('country', '')) ?: null,
                'description' => trim((string) $request->input('description', '')) ?: null,
                'logo' => $request->input('logo') ?: null,
                'is_active' => (bool) $request->input('is_active', 1),
            ];

            if ($id) {
                $brand = PerfumeBrand::findOrFail($id);
                $oldValues = $brand->toArray();
                $brand->update($brandData);

                ActivityLog::record(
                    'update',
                    'brand',
                    "Memperbarui brand perfume: {$brand->name}",
                    $oldValues,
                    $brand->toArray()
                );
            } else {
                $brand = PerfumeBrand::create($brandData);

                ActivityLog::record(
                    'create',
                    'brand',
                    "Menambahkan brand perfume baru: {$brand->name}",
                    null,
                    $brand->toArray()
                );
            }

            $json['success'] = __('perfume.success_save');
            $json['redirect'] = route('brands');
        }

        return response()->json($json);
    }

    public function delete(Request $request): JsonResponse
    {
        $json = ['error' => ''];
        $selected = $request->input('selected', []);

        if (empty($selected) || !is_array($selected)) {
            return response()->json(['error' => 'Pilih minimal satu data untuk dihapus.']);
        }

        $deletedCount = 0;
        foreach ($selected as $key) {
            try {
                $id = (int) Crypt::decryptString($key);
                $brand = PerfumeBrand::find($id);
                if ($brand) {
                    $brandName = $brand->name;
                    $brand->delete();
                    $deletedCount++;

                    ActivityLog::record(
                        'delete',
                        'brand',
                        "Menghapus brand perfume: {$brandName}"
                    );
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return response()->json([
            'success' => "{$deletedCount} brand berhasil dihapus.",
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $primaryKey = $request->input('primary_key');
        try {
            $id = (int) Crypt::decryptString($primaryKey);
            $brand = PerfumeBrand::findOrFail($id);
            $brand->is_active = !$brand->is_active;
            $brand->save();

            ActivityLog::record(
                'update',
                'brand',
                "Mengubah status brand {$brand->name} menjadi: " . ($brand->is_active ? 'Aktif' : 'Nonaktif')
            );

            return response()->json([
                'success' => __('perfume.success_status'),
                'is_active' => $brand->is_active,
                'metrics' => $this->calculateMetrics(),
            ]);
        } catch (\Throwable) {
            return response()->json(['error' => __('perfume.error_notfound')], 404);
        }
    }

    public function getMetrics(): JsonResponse
    {
        return response()->json($this->calculateMetrics());
    }

    private function calculateMetrics(): array
    {
        $total = DB::table('perfume_brands')->count();
        $manufacturers = DB::table('perfume_brands')->where('type', 'manufacturer')->count();
        $inspirations = DB::table('perfume_brands')->where('type', 'inspiration')->count();
        $active = DB::table('perfume_brands')->where('is_active', 1)->count();

        return [
            'total' => $total,
            'manufacturers' => $manufacturers,
            'inspirations' => $inspirations,
            'active' => $active,
        ];
    }
}
