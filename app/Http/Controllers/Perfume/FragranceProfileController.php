<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\FragranceProfile;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FragranceProfileController extends Controller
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
                'text' => __('perfume.text_profiles'),
                'href' => route('fragrance-profiles'),
                'icon' => '',
            ],
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.perfume.profile.index', [
            'title' => __('perfume.text_profiles'),
            'subtitle' => __('perfume.text_profile_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $metrics,
        ]);
    }

    public function getProfiles(Request $request): JsonResponse
    {
        $params = [
            'search' => $request->input('search.value'),
            'status' => $request->input('status', ''),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = FragranceProfile::getDataTable($params);

        $formattedData = $result['records']->map(function ($profile) {
            $badge = sprintf(
                '<span class="badge" style="background-color: %s; color: #ffffff;"><i class="fa %s me-1 mr-1"></i> %s</span>',
                e($profile->color_badge),
                e($profile->icon ?: 'fa-sparkles'),
                e($profile->name)
            );

            return [
                'id' => $profile->id,
                'primary_key' => Crypt::encryptString((string) $profile->id),
                'name' => e($profile->name),
                'slug' => e($profile->slug),
                'badge' => $badge,
                'color_badge' => e($profile->color_badge),
                'icon' => e($profile->icon ?? 'fa-sparkles'),
                'sort_order' => (int) $profile->sort_order,
                'is_active' => (bool) $profile->is_active,
                'created_at' => $profile->created_at ? date('d M Y, H:i', strtotime($profile->created_at)) : '-',
                'edit_url' => route('fragrance-profiles.edit', ['primary_key' => Crypt::encryptString((string) $profile->id)]),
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
        $profile = null;

        if (!empty($primaryKey)) {
            try {
                $id = (int) Crypt::decryptString($primaryKey);
                $profile = FragranceProfile::find($id);
            } catch (\Throwable) {
                $profile = null;
            }
            $subtitle = __('perfume.text_profile_edit');
        } else {
            $subtitle = __('perfume.text_profile_add');
        }

        $breadcrumbs = [
            [
                'text' => __('perfume.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('perfume.text_profiles'),
                'href' => route('fragrance-profiles'),
                'icon' => '',
            ],
            [
                'text' => $subtitle,
                'href' => '',
                'icon' => '',
            ],
        ];

        $data = [
            'primary_key' => $primaryKey ?? '',
            'name' => $profile->name ?? '',
            'slug' => $profile->slug ?? '',
            'color_badge' => $profile->color_badge ?? '#4f46e5',
            'icon' => $profile->icon ?? 'fa-sparkles',
            'sort_order' => $profile->sort_order ?? 0,
            'description' => $profile->description ?? '',
            'is_active' => $profile ? (int) $profile->is_active : 1,
        ];

        return view('backend.perfume.profile.form', [
            'title' => __('perfume.text_profiles'),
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
            $json['error']['name'] = 'Nama profil wangi wajib diisi.';
        } elseif (mb_strlen($name) > 100) {
            $json['error']['name'] = 'Nama maksimal 100 karakter.';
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

        $slugCheck = FragranceProfile::where('slug', $slug);
        if ($id) {
            $slugCheck->where('id', '!=', $id);
        }
        if ($slugCheck->exists()) {
            $json['error']['slug'] = __('perfume.error_slug_exists');
        }

        if (empty($json['error'])) {
            $profileData = [
                'name' => $name,
                'slug' => $slug,
                'color_badge' => trim((string) $request->input('color_badge', '#4f46e5')),
                'icon' => trim((string) $request->input('icon', 'fa-sparkles')),
                'sort_order' => (int) $request->input('sort_order', 0),
                'description' => trim((string) $request->input('description', '')) ?: null,
                'is_active' => (bool) $request->input('is_active', 1),
            ];

            if ($id) {
                $profile = FragranceProfile::findOrFail($id);
                $oldValues = $profile->toArray();
                $profile->update($profileData);

                ActivityLog::record(
                    'update',
                    'fragrance_profile',
                    "Memperbarui profil aroma: {$profile->name}",
                    $oldValues,
                    $profile->toArray()
                );
            } else {
                $profile = FragranceProfile::create($profileData);

                ActivityLog::record(
                    'create',
                    'fragrance_profile',
                    "Menambahkan profil aroma baru: {$profile->name}",
                    null,
                    $profile->toArray()
                );
            }

            $json['success'] = __('perfume.success_save');
            $json['redirect'] = route('fragrance-profiles');
        }

        return response()->json($json);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected', []);
        if (empty($selected) || !is_array($selected)) {
            return response()->json(['error' => 'Pilih minimal satu data untuk dihapus.']);
        }

        $deletedCount = 0;
        foreach ($selected as $key) {
            try {
                $id = (int) Crypt::decryptString($key);
                $profile = FragranceProfile::find($id);
                if ($profile) {
                    $profileName = $profile->name;
                    $profile->delete();
                    $deletedCount++;

                    ActivityLog::record(
                        'delete',
                        'fragrance_profile',
                        "Menghapus profil aroma: {$profileName}"
                    );
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return response()->json([
            'success' => "{$deletedCount} profil aroma berhasil dihapus.",
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $primaryKey = $request->input('primary_key');
        try {
            $id = (int) Crypt::decryptString($primaryKey);
            $profile = FragranceProfile::findOrFail($id);
            $profile->is_active = !$profile->is_active;
            $profile->save();

            ActivityLog::record(
                'update',
                'fragrance_profile',
                "Mengubah status profil aroma {$profile->name} menjadi: " . ($profile->is_active ? 'Aktif' : 'Nonaktif')
            );

            return response()->json([
                'success' => __('perfume.success_status'),
                'is_active' => $profile->is_active,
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
        $total = DB::table('fragrance_profiles')->count();
        $active = DB::table('fragrance_profiles')->where('is_active', 1)->count();
        $inactive = $total - $active;

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
        ];
    }
}
