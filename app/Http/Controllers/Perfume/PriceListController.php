<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CustomerSegment;
use App\Models\Location;
use App\Models\PriceList;
use App\Models\Product;
use App\Services\LocationContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PriceListController extends Controller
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

        return view('backend.perfume.multi_entity.price_lists.index', [
            'title' => __('perfume.text_price_lists'),
            'subtitle' => __('perfume.text_price_list_list'),
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_price_lists')),
            'metrics' => $this->metrics(),
        ]);
    }

    public function getPriceLists(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $search = trim((string) $request->input('search.value', ''));
        $segmentId = $request->filled('segment_id') ? (int) $request->input('segment_id') : null;
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));

        $total = DB::table('price_lists')->count();

        $query = DB::table('price_lists as pl')
            ->leftJoin('customer_segments as s', 's.id', '=', 'pl.segment_id')
            ->leftJoin('locations as l', 'l.id', '=', 'pl.location_id')
            ->select(
                'pl.*',
                's.name as segment_name',
                's.type as segment_type',
                'l.name as location_name',
                DB::raw('(SELECT COUNT(*) FROM ' . DB::getTablePrefix() . 'price_list_items i WHERE i.price_list_id = ' . DB::getTablePrefix() . 'pl.id) as items_count')
            )
            ->when($segmentId, fn ($q) => $q->where('pl.segment_id', $segmentId))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($w) use ($search): void {
                    $w->where('pl.name', 'like', "%{$search}%")->orWhere('pl.code', 'like', "%{$search}%");
                });
            });

        $filtered = (clone $query)->count();
        $rows = $query->orderByDesc('pl.id')->offset($start)->limit($length)->get();

        $data = $rows->map(fn ($row): array => [
            'id' => $row->id,
            'primary_key' => Crypt::encryptString((string) $row->id),
            'code' => e($row->code),
            'name' => e($row->name),
            'segment_name' => e((string) ($row->segment_name ?? '-')),
            'segment_type' => e((string) ($row->segment_type ?? '-')),
            'location_name' => e((string) ($row->location_name ?? 'Semua Lokasi')),
            'items_count' => (int) $row->items_count,
            'valid_from' => $row->valid_from ? date('d M Y', strtotime((string) $row->valid_from)) : '-',
            'valid_to' => $row->valid_to ? date('d M Y', strtotime((string) $row->valid_to)) : '-',
            'is_active' => (bool) $row->is_active,
            'active_badge' => $row->is_active
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>',
            'edit_url' => route('price-lists.edit', ['primary_key' => Crypt::encryptString((string) $row->id)]),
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
        $priceList = null;
        $items = collect();
        $subtitle = __('perfume.text_price_list_add');

        if (!empty($primaryKey)) {
            try {
                $priceList = PriceList::with('items.product')->findOrFail((int) Crypt::decryptString($primaryKey));
                $items = $priceList->items;
                $subtitle = __('perfume.text_price_list_edit');
            } catch (\Throwable) {
                $priceList = null;
            }
        }

        return view('backend.perfume.multi_entity.price_lists.form', [
            'title' => __('perfume.text_price_lists'),
            'subtitle' => $subtitle,
            'breadcrumbs' => $this->breadcrumbs($subtitle),
            'data' => [
                'primary_key' => $primaryKey ?? '',
                'code' => $priceList->code ?? '',
                'name' => $priceList->name ?? '',
                'segment_id' => $priceList->segment_id ?? '',
                'location_id' => $priceList->location_id ?? '',
                'valid_from' => $priceList?->valid_from?->format('Y-m-d') ?? now()->toDateString(),
                'valid_to' => $priceList?->valid_to?->format('Y-m-d') ?? '',
                'is_active' => $priceList ? (int) $priceList->is_active : 1,
            ],
            'items' => $items,
            'segments' => CustomerSegment::query()->active()->orderBy('sort_order')->get(),
            'locations' => Location::query()->active()->orderBy('name')->get(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'product_code', 'name', 'retail_price']),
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
        $segmentId = (int) $request->input('segment_id', 0);

        if ($code === '') {
            $json['error']['code'] = 'Kode price list wajib diisi.';
        }
        if ($name === '') {
            $json['error']['name'] = 'Nama price list wajib diisi.';
        }
        if ($segmentId <= 0 || !CustomerSegment::query()->whereKey($segmentId)->exists()) {
            $json['error']['segment_id'] = 'Segmen pelanggan wajib dipilih.';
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

        $existing = PriceList::query()->where('code', $code);
        if ($id) {
            $existing->where('id', '!=', $id);
        }
        if ($code !== '' && $existing->exists()) {
            $json['error']['code'] = 'Kode price list sudah digunakan.';
        }

        $items = json_decode((string) $request->input('items_json', '[]'), true);
        if (!is_array($items) || $items === []) {
            $json['error']['items_json'] = 'Minimal satu item harga wajib diisi.';
        }

        if ($json['error'] === []) {
            DB::transaction(function () use ($request, $id, $code, $name, $segmentId, $items): void {
                $payload = [
                    'code' => $code,
                    'name' => $name,
                    'segment_id' => $segmentId,
                    'location_id' => $request->filled('location_id') ? (int) $request->input('location_id') : null,
                    'valid_from' => $request->filled('valid_from') ? $request->input('valid_from') : null,
                    'valid_to' => $request->filled('valid_to') ? $request->input('valid_to') : null,
                    'is_active' => (bool) $request->input('is_active', 1),
                ];

                if ($id) {
                    $priceList = PriceList::findOrFail($id);
                    $priceList->update($payload);
                    $priceList->items()->delete();
                } else {
                    $priceList = PriceList::create($payload);
                }

                foreach ($items as $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $unitPrice = (float) ($item['unit_price'] ?? 0);
                    if ($productId <= 0 || $unitPrice < 0) {
                        continue;
                    }

                    $priceList->items()->create([
                        'product_id' => $productId,
                        'min_qty' => max(0.0001, (float) ($item['min_qty'] ?? 1)),
                        'unit_price' => $unitPrice,
                        'discount_percent' => max(0.0, min(100.0, (float) ($item['discount_percent'] ?? 0))),
                        'is_active' => true,
                    ]);
                }

                ActivityLog::record($id ? 'update' : 'create', 'price_list', "Menyimpan price list {$priceList->name}", null, $priceList->toArray());
            });

            $json['success'] = __('perfume.success_save');
            $json['redirect'] = route('price-lists');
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
                $priceList = PriceList::findOrFail((int) Crypt::decryptString($key));
                if (DB::table('sales_orders')->where('price_list_id', $priceList->id)->exists()) {
                    continue;
                }
                $priceList->items()->delete();
                $name = $priceList->name;
                $priceList->delete();
                $deleted++;
                ActivityLog::record('delete', 'price_list', "Menghapus price list {$name}");
            } catch (\Throwable) {
                continue;
            }
        }

        return response()->json(['success' => "{$deleted} price list berhasil dihapus.", 'metrics' => $this->metrics()]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        try {
            $priceList = PriceList::findOrFail((int) Crypt::decryptString((string) $request->input('primary_key')));
            $priceList->is_active = !$priceList->is_active;
            $priceList->save();

            return response()->json(['success' => __('perfume.success_status'), 'is_active' => $priceList->is_active, 'metrics' => $this->metrics()]);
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
     * Tolak user non-gudang pada endpoint JSON master price list.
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
            'total' => PriceList::query()->count(),
            'active' => PriceList::query()->where('is_active', true)->count(),
            'items' => DB::table('price_list_items')->count(),
            'segments' => DB::table('price_lists')->distinct()->count('segment_id'),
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
