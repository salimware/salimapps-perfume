<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CustomerSegment;
use App\Models\Location;
use App\Services\LocationContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LocationController extends Controller
{
    public function __construct(
        private readonly LocationContext $locations,
    ) {
    }

    public function index()
    {
        try {
            $this->locations->assertMasterDataAccess();
        } catch (RuntimeException $e) {
            return redirect()->route('dashboard.index')->with('error', $e->getMessage());
        }

        $breadcrumbs = $this->breadcrumbs(__('perfume.text_locations'));

        return view('backend.perfume.multi_entity.locations.index', [
            'title' => __('perfume.text_locations'),
            'subtitle' => __('perfume.text_location_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $this->metrics(),
        ]);
    }

    public function getLocations(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $search = trim((string) $request->input('search.value', ''));
        $type = trim((string) $request->input('type', ''));
        $status = $request->input('status', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));

        $total = DB::table('locations')->count();

        $query = DB::table('locations as l')
            ->leftJoin('locations as p', 'p.id', '=', 'l.parent_location_id')
            ->leftJoin('customer_segments as s', 's.id', '=', 'l.segment_id')
            ->select('l.*', 'p.name as parent_name', 's.name as segment_name');

        if ($type !== '' && $type !== 'all') {
            $query->where('l.type', $type);
        }

        if ($status !== '' && $status !== 'all') {
            $query->where('l.is_active', (int) $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('l.name', 'like', "%{$search}%")
                    ->orWhere('l.code', 'like', "%{$search}%")
                    ->orWhere('l.city', 'like', "%{$search}%");
            });
        }

        $filtered = (clone $query)->count();
        $rows = $query->orderBy('l.type')->orderBy('l.name')->offset($start)->limit($length)->get();

        $data = $rows->map(function ($row): array {
            $typeBadge = $row->type === Location::TYPE_WAREHOUSE
                ? '<span class="badge badge-primary"><i class="fa fa-warehouse me-1"></i> Gudang</span>'
                : '<span class="badge badge-success"><i class="fa fa-store me-1"></i> Outlet</span>';

            $activeBadge = $row->is_active
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>';

            return [
                'id' => $row->id,
                'primary_key' => Crypt::encryptString((string) $row->id),
                'code' => e($row->code),
                'name' => e($row->name),
                'type' => $row->type,
                'type_badge' => $typeBadge,
                'parent_name' => e((string) ($row->parent_name ?? '-')),
                'segment_name' => e((string) ($row->segment_name ?? '-')),
                'city' => e((string) ($row->city ?? '-')),
                'tax_rate' => number_format((float) $row->default_tax_rate, 2, ',', '.') . '%',
                'is_active' => (bool) $row->is_active,
                'active_badge' => $activeBadge,
                'edit_url' => route('locations.edit', ['primary_key' => Crypt::encryptString((string) $row->id)]),
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function showForm(Request $request)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $primaryKey = $request->query('primary_key');
        $location = null;
        $subtitle = __('perfume.text_location_add');

        if (!empty($primaryKey)) {
            try {
                $location = Location::findOrFail((int) Crypt::decryptString($primaryKey));
                $subtitle = __('perfume.text_location_edit');
            } catch (\Throwable) {
                $location = null;
            }
        }

        return view('backend.perfume.multi_entity.locations.form', [
            'title' => __('perfume.text_locations'),
            'subtitle' => $subtitle,
            'breadcrumbs' => $this->breadcrumbs($subtitle),
            'data' => [
                'primary_key' => $primaryKey ?? '',
                'code' => $location->code ?? '',
                'name' => $location->name ?? '',
                'type' => $location->type ?? Location::TYPE_OUTLET,
                'parent_location_id' => $location->parent_location_id ?? '',
                'segment_id' => $location->segment_id ?? '',
                'address' => $location->address ?? '',
                'phone' => $location->phone ?? '',
                'city' => $location->city ?? '',
                'tax_mode' => $location->tax_mode ?? Location::TAX_MODE_NON_TAX,
                'default_tax_rate' => $location->default_tax_rate ?? 0,
                'receipt_footer' => $location->receipt_footer ?? '',
                'is_active' => $location ? (int) $location->is_active : 1,
                'opened_at' => $location?->opened_at?->format('Y-m-d') ?? '',
            ],
            'parents' => Location::query()->where('id', '!=', $location?->id ?? 0)->orderBy('name')->get(),
            'segments' => CustomerSegment::query()->active()->orderBy('sort_order')->get(),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $json = ['error' => []];

        $code = strtoupper(trim((string) $request->input('code', '')));
        $name = trim((string) $request->input('name', ''));
        $type = (string) $request->input('type', Location::TYPE_OUTLET);

        if ($code === '') {
            $json['error']['code'] = 'Kode lokasi wajib diisi.';
        }
        if ($name === '') {
            $json['error']['name'] = 'Nama lokasi wajib diisi.';
        }
        if (!in_array($type, [Location::TYPE_WAREHOUSE, Location::TYPE_OUTLET], true)) {
            $json['error']['type'] = 'Tipe lokasi tidak valid.';
        }

        $id = null;
        $primaryKey = $request->input('primary_key');
        if (!empty($primaryKey)) {
            try {
                $id = (int) Crypt::decryptString($primaryKey);
            } catch (\Throwable) {
                $json['error']['general'] = __('perfume.error_notfound');
            }
        }

        $existing = Location::query()->where('code', $code);
        if ($id) {
            $existing->where('id', '!=', $id);
        }
        if ($code !== '' && $existing->exists()) {
            $json['error']['code'] = 'Kode lokasi sudah digunakan.';
        }

        $taxRate = max(0.0, min(100.0, (float) $request->input('default_tax_rate', 0)));

        if ($json['error'] === []) {
            $payload = [
                'code' => $code,
                'name' => $name,
                'type' => $type,
                'parent_location_id' => $request->filled('parent_location_id') ? (int) $request->input('parent_location_id') : null,
                'segment_id' => $request->filled('segment_id') ? (int) $request->input('segment_id') : null,
                'address' => $request->input('address'),
                'phone' => $request->input('phone'),
                'city' => $request->input('city'),
                'tax_mode' => (string) $request->input('tax_mode', Location::TAX_MODE_NON_TAX),
                'default_tax_rate' => $taxRate,
                'receipt_footer' => $request->input('receipt_footer'),
                'is_active' => (bool) $request->input('is_active', 1),
                'opened_at' => $request->filled('opened_at') ? $request->input('opened_at') : null,
            ];

            if ($id) {
                $location = Location::findOrFail($id);
                $old = $location->toArray();
                $location->update($payload);
                ActivityLog::record('update', 'location', "Memperbarui lokasi {$location->name}", $old, $location->toArray());
            } else {
                $location = Location::create($payload);
                ActivityLog::record('create', 'location', "Menambahkan lokasi {$location->name}", null, $location->toArray());
            }

            $json['success'] = __('perfume.success_save');
            $json['redirect'] = route('locations');
        }

        return response()->json($json);
    }

    public function delete(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $selected = (array) $request->input('selected', []);
        if ($selected === []) {
            return response()->json(['error' => 'Pilih minimal satu lokasi untuk dihapus.']);
        }

        $deleted = 0;
        foreach ($selected as $key) {
            try {
                $location = Location::findOrFail((int) Crypt::decryptString($key));

                if ($location->type === Location::TYPE_WAREHOUSE && Location::query()->warehouses()->count() <= 1) {
                    continue;
                }

                if (DB::table('product_stocks')->where('location_id', $location->id)->where('quantity', '>', 0)->exists()) {
                    continue;
                }

                if (DB::table('sales_orders')->where('location_id', $location->id)->exists()) {
                    continue;
                }

                $name = $location->name;
                $location->delete();
                $deleted++;
                ActivityLog::record('delete', 'location', "Menghapus lokasi {$name}");
            } catch (\Throwable) {
                continue;
            }
        }

        return response()->json([
            'success' => "{$deleted} lokasi berhasil dihapus.",
            'metrics' => $this->metrics(),
        ]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        try {
            $location = Location::findOrFail((int) Crypt::decryptString((string) $request->input('primary_key')));
            $location->is_active = !$location->is_active;
            $location->save();
            ActivityLog::record('update', 'location', "Mengubah status lokasi {$location->name}");

            return response()->json([
                'success' => __('perfume.success_status'),
                'is_active' => $location->is_active,
                'metrics' => $this->metrics(),
            ]);
        } catch (\Throwable) {
            return response()->json(['error' => __('perfume.error_notfound')], 404);
        }
    }

    public function getMetrics(): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        return response()->json($this->metrics());
    }

    /**
     * Tolak user non-gudang pada endpoint JSON master lokasi.
     */
    private function denyNonWarehouse(): ?JsonResponse
    {
        try {
            $this->locations->assertMasterDataAccess();
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }

        return null;
    }

    private function metrics(): array
    {
        return [
            'total' => Location::query()->count(),
            'warehouses' => Location::query()->warehouses()->count(),
            'outlets' => Location::query()->outlets()->count(),
            'active' => Location::query()->active()->count(),
        ];
    }

    private function breadcrumbs(string $current): array
    {
        return [
            ['text' => __('perfume.text_home'), 'href' => route('dashboard.index'), 'icon' => 'fa-home'],
            ['text' => __('perfume.text_multi_entity'), 'href' => '#', 'icon' => ''],
            ['text' => $current, 'href' => '', 'icon' => ''],
        ];
    }
}
