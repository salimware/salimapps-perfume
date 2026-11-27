<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class UnitController extends Controller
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
                'text' => __('perfume.text_units'),
                'href' => route('units'),
                'icon' => '',
            ],
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.perfume.unit.index', [
            'title' => __('perfume.text_units'),
            'subtitle' => __('perfume.text_unit_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $metrics,
        ]);
    }

    public function getUnits(Request $request): JsonResponse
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

        $result = Unit::getDataTable($params);

        $formattedData = $result['records']->map(function ($unit) {
            $typeBadge = match ($unit->type) {
                'volume' => '<span class="badge badge-info"><i class="fa fa-flask me-1"></i> ' . __('perfume.type_volume') . '</span>',
                'weight' => '<span class="badge badge-primary"><i class="fa fa-weight-hanging me-1"></i> ' . __('perfume.type_weight') . '</span>',
                'piece' => '<span class="badge badge-success"><i class="fa fa-box me-1"></i> ' . __('perfume.type_piece') . '</span>',
                default => '<span class="badge badge-warning"><i class="fa fa-boxes-stacked me-1"></i> ' . __('perfume.type_package') . '</span>',
            };

            return [
                'id' => $unit->id,
                'primary_key' => Crypt::encryptString((string) $unit->id),
                'name' => e($unit->name),
                'symbol' => e($unit->symbol),
                'type' => $unit->type,
                'type_badge' => $typeBadge,
                'is_active' => (bool) $unit->is_active,
                'created_at' => $unit->created_at ? date('d M Y, H:i', strtotime($unit->created_at)) : '-',
                'edit_url' => route('units.edit', ['primary_key' => Crypt::encryptString((string) $unit->id)]),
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
        $unit = null;

        if (!empty($primaryKey)) {
            try {
                $id = (int) Crypt::decryptString($primaryKey);
                $unit = Unit::find($id);
            } catch (\Throwable) {
                $unit = null;
            }
            $subtitle = __('perfume.text_unit_edit');
        } else {
            $subtitle = __('perfume.text_unit_add');
        }

        $breadcrumbs = [
            [
                'text' => __('perfume.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('perfume.text_units'),
                'href' => route('units'),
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
            'name' => $unit->name ?? '',
            'symbol' => $unit->symbol ?? '',
            'type' => $unit->type ?? 'volume',
            'is_active' => $unit ? (int) $unit->is_active : 1,
        ];

        return view('backend.perfume.unit.form', [
            'title' => __('perfume.text_units'),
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
            $json['error']['name'] = 'Nama satuan wajib diisi.';
        } elseif (mb_strlen($name) > 50) {
            $json['error']['name'] = 'Nama maksimal 50 karakter.';
        }

        $symbol = trim((string) $request->input('symbol', ''));
        if (empty($symbol)) {
            $json['error']['symbol'] = 'Simbol satuan wajib diisi (contoh: ml, gr, pcs).';
        } elseif (mb_strlen($symbol) > 20) {
            $json['error']['symbol'] = 'Simbol maksimal 20 karakter.';
        }

        $type = trim((string) $request->input('type', 'volume'));
        if (!in_array($type, ['volume', 'weight', 'piece', 'package'], true)) {
            $json['error']['type'] = 'Tipe satuan tidak valid.';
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

        $symbolCheck = Unit::where('symbol', $symbol);
        if ($id) {
            $symbolCheck->where('id', '!=', $id);
        }
        if ($symbolCheck->exists()) {
            $json['error']['symbol'] = 'Simbol satuan ini sudah digunakan.';
        }

        if (empty($json['error'])) {
            $unitData = [
                'name' => $name,
                'symbol' => $symbol,
                'type' => $type,
                'is_active' => (bool) $request->input('is_active', 1),
            ];

            if ($id) {
                $unit = Unit::findOrFail($id);
                $oldValues = $unit->toArray();
                $unit->update($unitData);

                ActivityLog::record(
                    'update',
                    'unit',
                    "Memperbarui satuan: {$unit->name} ({$unit->symbol})",
                    $oldValues,
                    $unit->toArray()
                );
            } else {
                $unit = Unit::create($unitData);

                ActivityLog::record(
                    'create',
                    'unit',
                    "Menambahkan satuan baru: {$unit->name} ({$unit->symbol})",
                    null,
                    $unit->toArray()
                );
            }

            $json['success'] = __('perfume.success_save');
            $json['redirect'] = route('units');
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
                $unit = Unit::find($id);
                if ($unit) {
                    $unitName = "{$unit->name} ({$unit->symbol})";
                    $unit->delete();
                    $deletedCount++;

                    ActivityLog::record(
                        'delete',
                        'unit',
                        "Menghapus satuan: {$unitName}"
                    );
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return response()->json([
            'success' => "{$deletedCount} satuan berhasil dihapus.",
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $primaryKey = $request->input('primary_key');
        try {
            $id = (int) Crypt::decryptString($primaryKey);
            $unit = Unit::findOrFail($id);
            $unit->is_active = !$unit->is_active;
            $unit->save();

            ActivityLog::record(
                'update',
                'unit',
                "Mengubah status satuan {$unit->name} menjadi: " . ($unit->is_active ? 'Aktif' : 'Nonaktif')
            );

            return response()->json([
                'success' => __('perfume.success_status'),
                'is_active' => $unit->is_active,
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
        $total = DB::table('units')->count();
        $volume = DB::table('units')->where('type', 'volume')->count();
        $weight = DB::table('units')->where('type', 'weight')->count();
        $package = DB::table('units')->whereIn('type', ['piece', 'package'])->count();
        $active = DB::table('units')->where('is_active', 1)->count();

        return [
            'total' => $total,
            'volume' => $volume,
            'weight' => $weight,
            'package' => $package,
            'active' => $active,
        ];
    }
}
