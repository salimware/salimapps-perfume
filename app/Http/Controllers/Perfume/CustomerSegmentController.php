<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CustomerSegment;
use App\Services\LocationContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CustomerSegmentController extends Controller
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

        return view('backend.perfume.multi_entity.segments.index', [
            'title' => __('perfume.text_customer_segments'),
            'subtitle' => __('perfume.text_customer_segment_list'),
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_customer_segments')),
            'metrics' => $this->metrics(),
        ]);
    }

    public function getSegments(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $search = trim((string) $request->input('search.value', ''));
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));

        $total = DB::table('customer_segments')->count();

        $query = DB::table('customer_segments as s')
            ->select('s.*', DB::raw('(SELECT COUNT(*) FROM ' . DB::getTablePrefix() . 'customers c WHERE c.segment_id = ' . DB::getTablePrefix() . 's.id) as customers_count'))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($w) use ($search): void {
                    $w->where('s.name', 'like', "%{$search}%")->orWhere('s.code', 'like', "%{$search}%");
                });
            });

        $filtered = (clone $query)->count();
        $rows = $query->orderBy('s.sort_order')->orderBy('s.id')->offset($start)->limit($length)->get();

        $data = $rows->map(fn ($row): array => [
            'id' => $row->id,
            'primary_key' => Crypt::encryptString((string) $row->id),
            'code' => e($row->code),
            'name' => e($row->name),
            'type' => e($row->type),
            'type_badge' => '<span class="badge badge-info">' . e($row->type) . '</span>',
            'default_discount' => number_format((float) $row->default_discount, 2, ',', '.') . '%',
            'customers_count' => (int) $row->customers_count,
            'is_active' => (bool) $row->is_active,
            'active_badge' => $row->is_active
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>',
            'edit_url' => route('customer-segments.edit', ['primary_key' => Crypt::encryptString((string) $row->id)]),
        ]);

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
        $segment = null;
        $subtitle = __('perfume.text_customer_segment_add');

        if (!empty($primaryKey)) {
            try {
                $segment = CustomerSegment::findOrFail((int) Crypt::decryptString($primaryKey));
                $subtitle = __('perfume.text_customer_segment_edit');
            } catch (\Throwable) {
                $segment = null;
            }
        }

        return view('backend.perfume.multi_entity.segments.form', [
            'title' => __('perfume.text_customer_segments'),
            'subtitle' => $subtitle,
            'breadcrumbs' => $this->breadcrumbs($subtitle),
            'data' => [
                'primary_key' => $primaryKey ?? '',
                'code' => $segment->code ?? '',
                'name' => $segment->name ?? '',
                'type' => $segment->type ?? CustomerSegment::TYPE_RETAIL,
                'default_discount' => $segment->default_discount ?? 0,
                'sort_order' => $segment->sort_order ?? 0,
                'is_active' => $segment ? (int) $segment->is_active : 1,
            ],
            'types' => CustomerSegment::TYPES,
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
        $type = (string) $request->input('type', CustomerSegment::TYPE_RETAIL);

        if ($code === '') {
            $json['error']['code'] = 'Kode segmen wajib diisi.';
        }
        if ($name === '') {
            $json['error']['name'] = 'Nama segmen wajib diisi.';
        }
        if (!in_array($type, CustomerSegment::TYPES, true)) {
            $json['error']['type'] = 'Tipe segmen tidak valid.';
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

        $existing = CustomerSegment::query()->where('code', $code);
        if ($id) {
            $existing->where('id', '!=', $id);
        }
        if ($code !== '' && $existing->exists()) {
            $json['error']['code'] = 'Kode segmen sudah digunakan.';
        }

        if ($json['error'] === []) {
            $payload = [
                'code' => $code,
                'name' => $name,
                'type' => $type,
                'default_discount' => max(0.0, min(100.0, (float) $request->input('default_discount', 0))),
                'sort_order' => max(0, (int) $request->input('sort_order', 0)),
                'is_active' => (bool) $request->input('is_active', 1),
            ];

            if ($id) {
                $segment = CustomerSegment::findOrFail($id);
                $old = $segment->toArray();
                $segment->update($payload);
                ActivityLog::record('update', 'customer_segment', "Memperbarui segmen {$segment->name}", $old, $segment->toArray());
            } else {
                $segment = CustomerSegment::create($payload);
                ActivityLog::record('create', 'customer_segment', "Menambahkan segmen {$segment->name}", null, $segment->toArray());
            }

            $json['success'] = __('perfume.success_save');
            $json['redirect'] = route('customer-segments');
        }

        return response()->json($json);
    }

    public function delete(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $selected = (array) $request->input('selected', []);
        $deleted = 0;

        foreach ($selected as $key) {
            try {
                $segment = CustomerSegment::findOrFail((int) Crypt::decryptString($key));
                if (DB::table('customers')->where('segment_id', $segment->id)->exists()) {
                    continue;
                }
                if (DB::table('price_lists')->where('segment_id', $segment->id)->exists()) {
                    continue;
                }
                $name = $segment->name;
                $segment->delete();
                $deleted++;
                ActivityLog::record('delete', 'customer_segment', "Menghapus segmen {$name}");
            } catch (\Throwable) {
                continue;
            }
        }

        return response()->json(['success' => "{$deleted} segmen berhasil dihapus.", 'metrics' => $this->metrics()]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        try {
            $segment = CustomerSegment::findOrFail((int) Crypt::decryptString((string) $request->input('primary_key')));
            $segment->is_active = !$segment->is_active;
            $segment->save();

            return response()->json(['success' => __('perfume.success_status'), 'is_active' => $segment->is_active, 'metrics' => $this->metrics()]);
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
     * Tolak user non-gudang pada endpoint JSON master segmen pelanggan.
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
            'total' => CustomerSegment::query()->count(),
            'active' => CustomerSegment::query()->active()->count(),
            'internal' => CustomerSegment::query()->where('type', CustomerSegment::TYPE_INTERNAL_OUTLET)->count(),
            'wholesale' => CustomerSegment::query()->whereIn('type', [CustomerSegment::TYPE_WHOLESALE, CustomerSegment::TYPE_RESELLER, CustomerSegment::TYPE_DISTRIBUTOR])->count(),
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
