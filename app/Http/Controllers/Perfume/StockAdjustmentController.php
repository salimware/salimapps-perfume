<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Services\InventoryService;
use App\Services\LocationContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use stdClass;

class StockAdjustmentController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly LocationContext $locations,
    ) {
    }

    public function index(Request $request)
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return redirect()->route('error.denied');
        }

        $breadcrumbs = $this->breadcrumbs($this->scopeListTitle($scope), route('inventory.adjustments', $scope ? ['scope' => $scope] : []), $scope);
        $locationId = $this->locations->optionalLocationId(
            $request->filled('location_id') ? (int) $request->input('location_id') : null
        );
        $locationId = $this->applyScopeToLocationId($locationId, $scope);

        return view('backend.perfume.inventory.adjustment.index', [
            'title' => $this->scopeTitle($scope),
            'subtitle' => $this->scopeListTitle($scope),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $this->calculateMetrics($locationId, $scope),
            'types' => $this->typeOptions(),
            'locations' => $this->visibleLocations($scope),
            'locationId' => $locationId,
            'isGlobal' => $this->locations->isGlobal(),
            'scope' => $scope,
        ]);
    }

    public function getAdjustments(Request $request): JsonResponse
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke menu ini.'], 403);
        }

        $locationId = $this->locations->optionalLocationId(
            $request->filled('location_id') ? (int) $request->input('location_id') : null
        );
        $locationId = $this->applyScopeToLocationId($locationId, $scope);

        $params = [
            'search' => $request->input('search.value'),
            'type' => $request->input('type', ''),
            'location_id' => $locationId,
            'location_ids' => $locationId === null ? $this->scopeLocationIds($scope) : null,
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = StockAdjustment::getDataTable($params);
        $typeLabels = $this->typeOptions();

        $totals = StockAdjustmentItem::query()
            ->whereIn('adjustment_id', $result['records']->pluck('id')->all())
            ->groupBy('adjustment_id')
            ->selectRaw('adjustment_id, SUM(ABS(diff_qty)) as total_qty')
            ->pluck('total_qty', 'adjustment_id');

        $formatted = $result['records']->map(function (stdClass $row) use ($typeLabels, $totals): array {
            return [
                'id' => $row->id,
                'adjustment_no' => e($row->adjustment_no),
                'type' => $row->type,
                'type_label' => $typeLabels[$row->type] ?? e($row->type),
                'adjustment_date' => $row->adjustment_date ? date('d M Y', strtotime((string) $row->adjustment_date)) : '-',
                'location_name' => e((string) ($row->location_name ?? '-')),
                'total_qty' => number_format((float) ($totals[$row->id] ?? 0), 4),
                'notes' => e((string) ($row->notes ?? '-')),
                'created_by' => e((string) ($row->user_name ?? '-')),
                'created_at' => $row->created_at ? date('d M Y, H:i', strtotime((string) $row->created_at)) : '-',
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $result['totalRecords'],
            'recordsFiltered' => $result['filteredRecords'],
            'data' => $formatted,
        ]);
    }

    public function showForm(Request $request)
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return redirect()->route('error.denied');
        }

        $breadcrumbs = $this->breadcrumbs(
            __('perfume.text_stock_adjustment_add'),
            route('inventory.adjustments.add', $scope ? ['scope' => $scope] : []),
            $scope
        );

        try {
            $locationId = $this->resolveScopedLocation($request, $scope);
        } catch (RuntimeException $e) {
            return redirect()->route('error.denied');
        }

        $location = Location::query()->find($locationId);
        $warehouseId = Location::defaultWarehouseId();

        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'product_code', 'name', 'base_unit_id', 'stock_quantity', 'cost_price', 'type']);

        $stockMap = ProductStock::query()
            ->where('location_id', $locationId)
            ->pluck('quantity', 'product_id');

        foreach ($products as $product) {
            $product->available_stock = $stockMap->has($product->id)
                ? (float) $stockMap[$product->id]
                : ($locationId === $warehouseId ? (float) $product->stock_quantity : 0.0);
        }

        return view('backend.perfume.inventory.adjustment.form', [
            'title' => $this->scopeTitle($scope),
            'subtitle' => __('perfume.text_stock_adjustment_add'),
            'breadcrumbs' => $breadcrumbs,
            'types' => $this->typeOptions(),
            'products' => $products,
            'locations' => $this->visibleLocations($scope),
            'location' => $location,
            'locationId' => $locationId,
            'isGlobal' => $this->locations->isGlobal(),
            'scope' => $scope,
            'typeLabels' => [
                'fragrance_oil' => __('perfume.type_fragrance_oil'),
                'solvent' => __('perfume.type_solvent'),
                'bottle' => __('perfume.type_bottle'),
                'accessory' => __('perfume.type_accessory'),
                'finished_perfume' => __('perfume.type_finished_perfume'),
            ],
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke menu ini.'], 403);
        }

        try {
            $locationId = $this->resolveScopedLocation($request, $scope);
        } catch (RuntimeException $e) {
            return response()->json(['error' => ['location_id' => $e->getMessage()]], 422);
        }

        if (!Location::query()->whereKey($locationId)->exists()) {
            return response()->json(['error' => ['location_id' => 'Lokasi penyesuaian tidak valid.']], 422);
        }

        $type = (string) $request->input('type', 'opname');
        if (!in_array($type, InventoryService::ADJUSTMENT_TYPES, true)) {
            $json['error']['type'] = 'Jenis penyesuaian tidak valid.';
        }

        $date = (string) $request->input('adjustment_date', '');
        if ($date === '' || strtotime($date) === false) {
            $json['error']['adjustment_date'] = 'Tanggal penyesuaian wajib valid.';
        }

        $items = $request->input('items', []);
        if (!is_array($items) || $items === []) {
            $json['error']['items'] = 'Minimal satu produk harus diisi.';
        } else {
            $seen = [];
            foreach ($items as $i => $item) {
                $pid = (int) ($item['product_id'] ?? 0);
                if ($pid <= 0) {
                    $json['error']["items.{$i}.product_id"] = 'Produk wajib dipilih.';
                } elseif (isset($seen[$pid])) {
                    $json['error']["items.{$i}.product_id"] = 'Produk tidak boleh duplikat.';
                } else {
                    $seen[$pid] = true;
                }

                if (!isset($item['physical_qty']) || !is_numeric($item['physical_qty']) || (float) $item['physical_qty'] < 0) {
                    $json['error']["items.{$i}.physical_qty"] = 'Stok fisik wajib diisi (minimal 0).';
                }
            }
        }

        if ($json['error'] !== []) {
            return response()->json($json);
        }

        try {
            DB::transaction(function () use ($request, $type, $date, $items, $locationId): void {
                $adjustment = StockAdjustment::create([
                    'adjustment_no' => 'ADJ-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT),
                    'location_id' => $locationId,
                    'type' => $type,
                    'adjustment_date' => $date,
                    'notes' => $request->input('notes'),
                    'status' => StockAdjustment::STATUS_POSTED,
                    'created_by' => Auth::id(),
                ]);

                foreach ($items as $item) {
                    $product = Product::query()->lockForUpdate()->find((int) $item['product_id']);

                    if (!$product) {
                        continue;
                    }

                    $systemQty = $this->inventory->availableQty($product, $locationId);
                    $physicalQty = (float) $item['physical_qty'];

                    StockAdjustmentItem::create([
                        'adjustment_id' => $adjustment->id,
                        'product_id' => $product->id,
                        'system_qty' => $systemQty,
                        'physical_qty' => $physicalQty,
                        'diff_qty' => round($physicalQty - $systemQty, 4),
                        'unit_cost' => (float) $product->cost_price,
                    ]);

                    $this->inventory->adjustStock(
                        adjustmentId: (int) $adjustment->id,
                        adjustmentType: $type,
                        item: [
                            'product_id' => (int) $product->id,
                            'physical_qty' => $physicalQty,
                            'unit_cost' => (float) $product->cost_price,
                        ],
                        createdBy: Auth::id(),
                        locationId: $locationId,
                    );
                }

                ActivityLog::record(
                    'create',
                    'stock_adjustment',
                    "Membuat penyesuaian stok {$adjustment->adjustment_no} ({$type})",
                    null,
                    $adjustment->toArray()
                );
            });
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => __('perfume.success_adjustment'),
            'redirect' => route('inventory.adjustments', $scope ? ['scope' => $scope] : []),
            'metrics' => $this->calculateMetrics($locationId, $scope),
        ]);
    }

    public function getMetrics(Request $request): JsonResponse
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke menu ini.'], 403);
        }

        $locationId = $this->locations->optionalLocationId(
            $request->filled('location_id') ? (int) $request->input('location_id') : null
        );
        $locationId = $this->applyScopeToLocationId($locationId, $scope);

        return response()->json($this->calculateMetrics($locationId, $scope));
    }

    /**
     * @return array<string, string>
     */
    private function typeOptions(): array
    {
        return [
            InventoryService::TYPE_OPNAME => __('perfume.type_opname'),
            InventoryService::TYPE_EVAPORATION => __('perfume.type_evaporation'),
            InventoryService::TYPE_SPILLAGE => __('perfume.type_spillage'),
            InventoryService::TYPE_TESTER => __('perfume.type_tester'),
            InventoryService::TYPE_DAMAGE => __('perfume.type_damage'),
            InventoryService::TYPE_CORRECTION => __('perfume.type_correction'),
            InventoryService::TYPE_ADJUSTMENT => __('perfume.type_adjustment'),
        ];
    }

    private function calculateMetrics(?int $locationId = null, ?string $scope = null): array
    {
        $today = now()->toDateString();
        $scopeLocationIds = $locationId === null ? $this->scopeLocationIds($scope) : null;

        $scoped = fn () => DB::table('stock_adjustments')
            ->when($locationId !== null, fn ($q) => $q->where('location_id', $locationId))
            ->when(
                $locationId === null && $scopeLocationIds !== null,
                fn ($q) => $q->whereIn('location_id', $scopeLocationIds)
            );

        return [
            'total' => $scoped()->count(),
            'today' => $scoped()->whereDate('adjustment_date', $today)->count(),
            'items' => (int) DB::table('stock_adjustment_items')
                ->join('stock_adjustments', 'stock_adjustments.id', '=', 'stock_adjustment_items.adjustment_id')
                ->when($locationId !== null, fn ($q) => $q->where('stock_adjustments.location_id', $locationId))
                ->when(
                    $locationId === null && $scopeLocationIds !== null,
                    fn ($q) => $q->whereIn('stock_adjustments.location_id', $scopeLocationIds)
                )
                ->sum('stock_adjustment_items.diff_qty'),
            'low_stock' => $this->inventory->getLowStockCount($locationId),
        ];
    }

    /**
     * Lokasi yang boleh dipilih user: semua lokasi untuk admin/owner, hanya
     * lokasi sendiri untuk staf outlet/gudang yang terikat lokasi. Bila menu
     * dipisah (gudang/toko), hasil dibatasi ke tipe lokasi terkait.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Location>
     */
    private function visibleLocations(?string $scope = null)
    {
        $type = $this->scopeLocationType($scope);

        return Location::query()
            ->active()
            ->when(!$this->locations->isGlobal(), fn ($q) => $q->whereKey($this->locations->locationId()))
            ->when($type !== null, fn ($q) => $q->where('type', $type))
            ->orderBy('name')
            ->get();
    }

    /**
     * Scope menu penyesuaian: `warehouse` (gudang) atau `outlet` (toko).
     */
    private function resolveScope(Request $request): ?string
    {
        $scope = (string) $request->input('scope', '');

        return in_array($scope, ['warehouse', 'outlet'], true) ? $scope : null;
    }

    private function scopeLocationType(?string $scope): ?string
    {
        return match ($scope) {
            'warehouse' => Location::TYPE_WAREHOUSE,
            'outlet' => Location::TYPE_OUTLET,
            default => null,
        };
    }

    /**
     * ID lokasi yang termasuk dalam scope (dipakai saat admin memilih
     * "semua lokasi" pada menu gudang/toko).
     *
     * @return list<int>|null
     */
    private function scopeLocationIds(?string $scope): ?array
    {
        $type = $this->scopeLocationType($scope);

        if ($type === null) {
            return null;
        }

        return Location::query()
            ->where('type', $type)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Pastikan user non-global hanya membuka scope yang sesuai tipe lokasinya.
     */
    private function scopeDenied(?string $scope): bool
    {
        $type = $this->scopeLocationType($scope);

        if ($type === null || $this->locations->isGlobal()) {
            return false;
        }

        $location = Location::query()->find($this->locations->locationId());

        return !$location || $location->type !== $type;
    }

    /**
     * Filter ID lokasi dari query string agar hanya lolos bila tipenya cocok
     * dengan scope menu. Nilai yang tidak cocok diabaikan (menjadi null).
     */
    private function applyScopeToLocationId(?int $locationId, ?string $scope): ?int
    {
        $type = $this->scopeLocationType($scope);

        if ($type === null || $locationId === null) {
            return $locationId;
        }

        $location = Location::query()->find($locationId);

        return $location && $location->type === $type ? (int) $location->id : null;
    }

    /**
     * Tentukan lokasi untuk form entry sesuai scope. Untuk admin global,
     * gunakan lokasi pertama bertipe scope; untuk user terikat lokasi, gunakan
     * lokasinya sendiri (sudah divalidasi scopeDenied()).
     */
    private function resolveScopedLocation(Request $request, ?string $scope): int
    {
        $requested = $request->filled('location_id') ? (int) $request->input('location_id') : null;

        if ($this->scopeLocationType($scope) === null) {
            return $this->locations->locationId($requested);
        }

        $type = $this->scopeLocationType($scope);

        if ($requested !== null && $requested > 0) {
            $this->locations->assertLocationAccess($requested);
            $location = Location::query()->find($requested);

            if (!$location || $location->type !== $type) {
                throw new RuntimeException('Lokasi tidak sesuai dengan jenis menu penyesuaian.');
            }

            return (int) $location->id;
        }

        $own = Location::query()->find($this->locations->locationId());
        if ($own && $own->type === $type) {
            return (int) $own->id;
        }

        $fallbackId = Location::query()->where('type', $type)->orderBy('name')->value('id');
        if (!$fallbackId) {
            throw new RuntimeException('Belum ada lokasi untuk menu ini.');
        }

        return (int) $fallbackId;
    }

    /**
     * Judul halaman sesuai scope menu.
     */
    private function scopeTitle(?string $scope): string
    {
        return match ($scope) {
            'warehouse' => __('perfume.text_stock_adjustment_warehouse'),
            'outlet' => __('perfume.text_stock_adjustment_store'),
            default => __('perfume.text_stock_adjustments'),
        };
    }

    private function scopeListTitle(?string $scope): string
    {
        return match ($scope) {
            'warehouse' => __('perfume.text_stock_adjustment_warehouse_list'),
            'outlet' => __('perfume.text_stock_adjustment_store_list'),
            default => __('perfume.text_stock_adjustment_list'),
        };
    }

    private function scopeBreadcrumbLabel(?string $scope): string
    {
        return match ($scope) {
            'warehouse' => __('perfume.text_warehouse'),
            'outlet' => __('perfume.text_store'),
            default => __('perfume.text_inventory'),
        };
    }

    private function breadcrumbs(string $text, string $href, ?string $scope = null): array
    {
        return [
            ['text' => __('perfume.text_home'), 'href' => route('dashboard.index'), 'icon' => 'fa-home', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => $this->scopeBreadcrumbLabel($scope), 'href' => '#', 'icon' => '', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => $text, 'href' => $href, 'icon' => ''],
        ];
    }
}
