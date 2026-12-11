<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DocumentApproval;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Services\DocumentApprovalService;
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
        private readonly DocumentApprovalService $approvals,
    ) {
    }

    public function index(Request $request)
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return redirect()->route('error.denied');
        }

        $breadcrumbs = $this->breadcrumbs($this->scopeListTitle($scope), route('inventory.adjustments', $scope ? ['scope' => $scope] : []), $scope);
        $locationId = $this->listLocationFilter($request, $scope);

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
            'approvalUrl' => $this->approvalUrl($scope),
        ]);
    }

    public function getAdjustments(Request $request): JsonResponse
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke menu ini.'], 403);
        }

        $locationId = $this->listLocationFilter($request, $scope);

        $params = [
            'search' => $request->input('search.value'),
            'type' => $request->input('type', ''),
            'status' => $request->input('status', ''),
            'location_type' => $request->input('location_type', ''),
            'location_id' => $locationId,
            'location_ids' => $locationId === null ? $this->scopeLocationIds($scope) : null,
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        // User dengan beberapa lokasi (supervisor) melihat dokumen seluruh
        // lokasi yang ditautkan, dibatasi pada tipe lokasi menu (gudang/outlet).
        // Filter lokasi yang dipilih eksplisit tetap dihormati.
        $accessibleIds = $this->locations->visibleLocationIds();
        if ($accessibleIds !== null && !$request->filled('location_id')) {
            $scopeIds = $this->scopeLocationIds($scope);
            if ($scopeIds !== null) {
                $accessibleIds = array_values(array_intersect($accessibleIds, $scopeIds));
            }

            if (count($accessibleIds) === 1) {
                $params['location_id'] = $accessibleIds[0];
                $params['location_ids'] = null;
            } else {
                $params['location_id'] = null;
                $params['location_ids'] = $accessibleIds !== [] ? $accessibleIds : [-1];
            }
        }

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
                'total_qty' => $this->formatQty((float) ($totals[$row->id] ?? 0)),
                'notes' => e((string) ($row->notes ?? '-')),
                'status' => $row->status,
                'status_label' => $this->statusLabel((string) $row->status),
                'created_by' => e((string) ($row->user_name ?? '-')),
                'created_at' => $row->created_at ? date('d M Y, H:i', strtotime((string) $row->created_at)) : '-',
                'approver' => e((string) ($row->approver_name ?? '-')),
                'approved_at' => $row->approved_at ? date('d M Y, H:i', strtotime((string) $row->approved_at)) : '-',
                'approval_notes' => e((string) ($row->approval_notes ?? '')),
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
            $adjustment = DB::transaction(function () use ($request, $type, $date, $items, $locationId): StockAdjustment {
                $adjustment = StockAdjustment::create([
                    'adjustment_no' => 'ADJ-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT),
                    'location_id' => $locationId,
                    'type' => $type,
                    'adjustment_date' => $date,
                    'notes' => $request->input('notes'),
                    'status' => StockAdjustment::STATUS_PENDING,
                    'created_by' => Auth::id(),
                ]);

                foreach ($items as $item) {
                    $product = Product::query()->lockForUpdate()->find((int) $item['product_id']);

                    if (!$product) {
                        continue;
                    }

                    // Simpan snapshot stok sistem saat pengajuan. Nilai ini akan
                    // dihitung ulang saat approval agar selisih mencerminkan stok
                    // terkini pada saat dokumen disetujui.
                    $systemQty = $this->inventory->availableQty($product, $locationId);
                    $physicalQty = (float) $item['physical_qty'];

                    StockAdjustmentItem::create([
                        'adjustment_id' => $adjustment->id,
                        'product_id' => $product->id,
                        'product_code' => $product->product_code,
                        'product_name' => $product->name,
                        'system_qty' => $systemQty,
                        'physical_qty' => $physicalQty,
                        'diff_qty' => round($physicalQty - $systemQty, 4),
                        'unit_cost' => (float) $product->cost_price,
                    ]);
                }

                ActivityLog::record(
                    'create',
                    'stock_adjustment',
                    "Mengajukan penyesuaian stok {$adjustment->adjustment_no} ({$type})",
                    null,
                    $adjustment->toArray()
                );

                return $adjustment;
            });

            $this->approvals->register(DocumentApproval::TYPE_STOCK_ADJUSTMENT, (int) $adjustment->id, [
                'document_no' => $adjustment->adjustment_no,
                'location_id' => (int) $adjustment->location_id,
                'document_date' => $adjustment->adjustment_date?->toDateString(),
                'total_qty' => (float) $adjustment->items()->sum(DB::raw('ABS(diff_qty)')),
                'status' => DocumentApproval::STATUS_PENDING,
                'requested_by' => Auth::id(),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => __('perfume.success_adjustment_submitted'),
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

        $locationId = $this->listLocationFilter($request, $scope);

        return response()->json($this->calculateMetrics($locationId, $scope));
    }

    /**
     * Halaman dokumen persetujuan penyesuaian stok (terpisah dari entry).
     */
    public function approvals(Request $request)
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return redirect()->route('error.denied');
        }

        $locationType = $this->resolveLocationTypeFilter($request, $scope);
        $locationId = $this->listLocationFilter($request, $scope);

        // User terikat lokasi (termasuk supervisor multi-toko) hanya melihat
        // lokasi yang ditautkan; filter jenis lokasi tetap dihormati selama
        // tipenya tersedia pada lokasi yang boleh diakses.
        $accessibleIds = $this->locations->visibleLocationIds();

        if ($accessibleIds !== null) {
            if ($locationType !== null) {
                $hasType = Location::query()
                    ->whereIn('id', $accessibleIds)
                    ->where('type', $locationType)
                    ->exists();

                if (!$hasType) {
                    $locationType = null;
                }
            }

            if (count($accessibleIds) === 1) {
                $locationId = $accessibleIds[0];
            }
        } elseif ($locationType !== null && $locationId !== null) {
            $selected = Location::query()->find($locationId);
            if (!$selected || $selected->type !== $locationType) {
                $locationId = null;
            }
        }

        $status = (string) $request->input('status', StockAdjustment::STATUS_PENDING);
        if (!array_key_exists($status, $this->statusOptions())) {
            $status = StockAdjustment::STATUS_PENDING;
        }

        $title = $this->scopeApprovalTitle($scope);

        $locations = $this->visibleLocations($scope);
        if ($locationType !== null) {
            $locations = $locations->filter(fn ($location) => $location->type === $locationType)->values();
        }

        return view('backend.perfume.inventory.adjustment.approval', [
            'title' => $title,
            'subtitle' => $title,
            'breadcrumbs' => $this->breadcrumbs(
                $title,
                route('inventory.adjustments.approvals', $scope ? ['scope' => $scope] : []),
                $scope
            ),
            'metrics' => $this->calculateApprovalMetrics($locationId, $scope, $locationType),
            'types' => $this->typeOptions(),
            'statuses' => $this->statusOptions(),
            'status' => $status,
            'locationType' => $locationType,
            'locations' => $locations,
            'locationId' => $locationId,
            'isGlobal' => $this->locations->isGlobal(),
            'canFilterLocation' => $this->locations->isGlobal() || count($this->locations->accessibleLocationIds()) > 1,
            'scope' => $scope,
        ]);
    }

    public function getApprovals(Request $request): JsonResponse
    {
        $response = $this->getAdjustments($request);

        $payload = json_decode((string) $response->getContent(), true);
        if (!is_array($payload) || isset($payload['error'])) {
            return $response;
        }

        // Metrik & daftar lokasi dikirim bersama respons agar filter jenis
        // lokasi dapat diperbarui murni via AJAX tanpa memuat ulang halaman.
        $scope = $this->resolveScope($request);
        $locationType = $this->resolveLocationTypeFilter($request, $scope);
        $locationId = $this->listLocationFilter($request, $scope);

        // Cerminkan resolusi filter approvals().
        $accessibleIds = $this->locations->visibleLocationIds();

        if ($accessibleIds !== null) {
            if ($locationType !== null) {
                $hasType = Location::query()
                    ->whereIn('id', $accessibleIds)
                    ->where('type', $locationType)
                    ->exists();

                if (!$hasType) {
                    $locationType = null;
                }
            }

            if (count($accessibleIds) === 1) {
                $locationId = $accessibleIds[0];
            }
        } elseif ($locationType !== null && $locationId !== null) {
            $selected = Location::query()->find($locationId);
            if (!$selected || $selected->type !== $locationType) {
                $locationId = null;
            }
        }

        $locations = $this->visibleLocations($scope);
        if ($locationType !== null) {
            $locations = $locations->filter(fn ($location) => $location->type === $locationType)->values();
        }

        $payload['metrics'] = $this->calculateApprovalMetrics($locationId, $scope, $locationType);
        $payload['locations'] = $locations->map(fn ($location) => [
            'id' => (int) $location->id,
            'name' => (string) $location->name,
            'type_label' => $location->type === Location::TYPE_WAREHOUSE
                ? __('perfume.text_warehouse')
                : __('perfume.text_store'),
        ])->values()->all();

        return response()->json($payload);
    }

    /**
     * Detail dokumen + item untuk modal review approval.
     */
    public function approvalDetail(Request $request, int $adjustment): JsonResponse
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke menu ini.'], 403);
        }

        $document = StockAdjustment::query()
            ->with(['items.product', 'location', 'user', 'approver'])
            ->find($adjustment);

        if (!$document) {
            return response()->json(['error' => __('perfume.error_adjustment_not_found')], 404);
        }

        if ($denied = $this->approvalDenied($document, $scope)) {
            return $denied;
        }

        return response()->json([
            'id' => $document->id,
            'adjustment_no' => $document->adjustment_no,
            'type_label' => $this->typeOptions()[$document->type] ?? $document->type,
            'adjustment_date' => $document->adjustment_date?->format('d M Y') ?? '-',
            'location_name' => $document->location?->name ?? '-',
            'notes' => $document->notes ?? '',
            'status' => $document->status,
            'status_label' => $this->statusLabel((string) $document->status),
            'created_by' => $document->user?->full_name ?? $document->user?->user_name ?? '-',
            'approved_by' => $document->approver?->full_name ?? $document->approver?->user_name ?? '-',
            'approved_at' => $document->approved_at?->format('d M Y, H:i') ?? '-',
            'approval_notes' => $document->approval_notes ?? '',
            'items' => $document->items->map(fn ($item) => [
                'product_code' => $item->product?->product_code ?? $item->product_code ?? '-',
                'product_name' => $item->product?->name ?? $item->product_name ?? '-',
                'system_qty' => $this->formatQty((float) $item->system_qty),
                'physical_qty' => $this->formatQty((float) $item->physical_qty),
                'diff_qty' => $this->formatQty((float) $item->diff_qty),
            ])->values()->all(),
        ]);
    }

    /**
     * Setujui dokumen: hitung ulang selisih dari stok terkini, tulis ke kartu
     * stok, lalu tandai dokumen sebagai approved.
     */
    public function approve(Request $request, int $adjustment): JsonResponse
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke menu ini.'], 403);
        }

        $document = StockAdjustment::query()->find($adjustment);
        if (!$document) {
            return response()->json(['error' => __('perfume.error_adjustment_not_found')], 404);
        }

        if ($denied = $this->approvalDenied($document, $scope)) {
            return $denied;
        }

        $notes = trim((string) $request->input('approval_notes', ''));

        try {
            DB::transaction(function () use ($document, $notes): void {
                $locked = StockAdjustment::query()->lockForUpdate()->find($document->id);

                if (!$locked) {
                    throw new RuntimeException(__('perfume.error_adjustment_not_found'));
                }

                if (!$locked->isPending()) {
                    throw new RuntimeException(__('perfume.error_adjustment_not_pending'));
                }

                $locked->load('items');

                foreach ($locked->items as $item) {
                    $product = Product::query()->lockForUpdate()->find((int) $item->product_id);

                    if (!$product) {
                        continue;
                    }

                    $physicalQty = (float) $item->physical_qty;
                    $systemQty = $this->inventory->availableQty($product, (int) $locked->location_id);

                    // Snapshot & selisih diperbarui saat approval agar sesuai
                    // dengan kondisi stok terkini.
                    $item->update([
                        'system_qty' => $systemQty,
                        'diff_qty' => round($physicalQty - $systemQty, 4),
                        'unit_cost' => (float) $product->cost_price,
                    ]);

                    $this->inventory->adjustStock(
                        adjustmentId: (int) $locked->id,
                        adjustmentType: (string) $locked->type,
                        item: [
                            'product_id' => (int) $product->id,
                            'physical_qty' => $physicalQty,
                            'unit_cost' => (float) $product->cost_price,
                        ],
                        createdBy: Auth::id(),
                        locationId: (int) $locked->location_id,
                    );
                }

                $locked->update([
                    'status' => StockAdjustment::STATUS_APPROVED,
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'approval_notes' => $notes !== '' ? $notes : null,
                ]);

                ActivityLog::record(
                    'approve',
                    'stock_adjustment',
                    "Menyetujui penyesuaian stok {$locked->adjustment_no}",
                    null,
                    $locked->toArray()
                );
            });
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        $this->approvals->syncStatus(
            DocumentApproval::TYPE_STOCK_ADJUSTMENT,
            (int) $document->id,
            DocumentApproval::STATUS_APPROVED,
            Auth::id(),
            $notes !== '' ? $notes : null
        );

        return response()->json([
            'success' => __('perfume.success_adjustment_approved'),
            'status' => StockAdjustment::STATUS_APPROVED,
            'status_label' => $this->statusLabel(StockAdjustment::STATUS_APPROVED),
        ]);
    }

    /**
     * Tolak dokumen: tidak ada mutasi stok, hanya perubahan status + catatan.
     */
    public function reject(Request $request, int $adjustment): JsonResponse
    {
        $scope = $this->resolveScope($request);
        if ($this->scopeDenied($scope)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke menu ini.'], 403);
        }

        $document = StockAdjustment::query()->find($adjustment);
        if (!$document) {
            return response()->json(['error' => __('perfume.error_adjustment_not_found')], 404);
        }

        if ($denied = $this->approvalDenied($document, $scope)) {
            return $denied;
        }

        $notes = trim((string) $request->input('approval_notes', ''));
        if ($notes === '') {
            return response()->json([
                'error' => ['approval_notes' => __('perfume.error_rejection_reason_required')],
            ], 422);
        }

        try {
            DB::transaction(function () use ($document, $notes): void {
                $locked = StockAdjustment::query()->lockForUpdate()->find($document->id);

                if (!$locked) {
                    throw new RuntimeException(__('perfume.error_adjustment_not_found'));
                }

                if (!$locked->isPending()) {
                    throw new RuntimeException(__('perfume.error_adjustment_not_pending'));
                }

                $locked->update([
                    'status' => StockAdjustment::STATUS_REJECTED,
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'approval_notes' => $notes,
                ]);

                ActivityLog::record(
                    'reject',
                    'stock_adjustment',
                    "Menolak penyesuaian stok {$locked->adjustment_no}",
                    null,
                    $locked->toArray()
                );
            });
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        $this->approvals->syncStatus(
            DocumentApproval::TYPE_STOCK_ADJUSTMENT,
            (int) $document->id,
            DocumentApproval::STATUS_REJECTED,
            Auth::id(),
            $notes
        );

        return response()->json([
            'success' => __('perfume.success_adjustment_rejected'),
            'status' => StockAdjustment::STATUS_REJECTED,
            'status_label' => $this->statusLabel(StockAdjustment::STATUS_REJECTED),
        ]);
    }

    /**
     * Filter jenis lokasi halaman approval: warehouse / outlet / null (semua).
     * Parameter lama `scope` tetap dipakai agar tautan lama tidak rusak.
     */
    private function resolveLocationTypeFilter(Request $request, ?string $scope): ?string
    {
        $type = (string) $request->input('location_type', '');

        if (in_array($type, [Location::TYPE_WAREHOUSE, Location::TYPE_OUTLET], true)) {
            return $type;
        }

        return $scope;
    }

    /**
     * Metrik untuk halaman approval (pending, disetujui hari ini, ditolak).
     */
    private function calculateApprovalMetrics(?int $locationId = null, ?string $scope = null, ?string $locationType = null): array
    {
        $today = now()->toDateString();
        $scopeLocationIds = $locationId === null ? $this->scopeLocationIds($scope) : null;
        $typeLocationIds = $locationId === null && $scopeLocationIds === null && $locationType !== null
            ? Location::query()->where('type', $locationType)->pluck('id')->map(fn ($id) => (int) $id)->all()
            : null;

        $scoped = fn () => DB::table('stock_adjustments')
            ->when($locationId !== null, fn ($q) => $q->where('location_id', $locationId))
            ->when(
                $locationId === null && $scopeLocationIds !== null,
                fn ($q) => $q->whereIn('location_id', $scopeLocationIds)
            )
            ->when(
                $locationId === null && $typeLocationIds !== null,
                fn ($q) => $q->whereIn('location_id', $typeLocationIds)
            );

        return [
            'pending' => $scoped()->where('status', StockAdjustment::STATUS_PENDING)->count(),
            'approved_today' => $scoped()
                ->where('status', StockAdjustment::STATUS_APPROVED)
                ->whereDate('approved_at', $today)
                ->count(),
            'rejected' => $scoped()->where('status', StockAdjustment::STATUS_REJECTED)->count(),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return [
            StockAdjustment::STATUS_PENDING => __('perfume.status_pending'),
            StockAdjustment::STATUS_APPROVED => __('perfume.status_approved'),
            StockAdjustment::STATUS_REJECTED => __('perfume.status_rejected'),
        ];
    }

    private function statusLabel(string $status): string
    {
        if ($status === StockAdjustment::STATUS_POSTED) {
            return __('perfume.status_approved');
        }

        return $this->statusOptions()[$status] ?? $status;
    }

    /**
     * Format kuantitas tanpa nol desimal di belakang (1800.0000 -> 1800).
     */
    private function formatQty(float $value): string
    {
        $formatted = rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }

    /**
     * Filter lokasi halaman daftar: null berarti seluruh lokasi dalam wewenang
     * user (konsolidasi), selain itu ID lokasi yang dipilih bila masih sesuai
     * dengan scope menu gudang/toko.
     */
    private function listLocationFilter(Request $request, ?string $scope): ?int
    {
        if (!$request->filled('location_id')) {
            return null;
        }

        $requested = (int) $request->input('location_id');

        if ($requested <= 0) {
            return null;
        }

        // Abaikan filter lokasi di luar wewenang user (jangan sampai error 500).
        $visibleIds = $this->locations->visibleLocationIds();

        if ($visibleIds !== null && !in_array($requested, $visibleIds, true)) {
            return null;
        }

        return $this->applyScopeToLocationId($requested, $scope);
    }

    /**
     * Pastikan dokumen memang berada dalam scope menu approval user.
     */
    private function approvalDenied(StockAdjustment $adjustment, ?string $scope): ?JsonResponse
    {
        $type = $this->scopeLocationType($scope);
        $location = Location::query()->find($adjustment->location_id);

        if ($type !== null && (!$location || $location->type !== $type)) {
            return response()->json(['error' => __('perfume.error_adjustment_scope_denied')], 403);
        }

        if (!$this->locations->isGlobal()) {
            $ownLocationId = (int) $adjustment->location_id;
            if (!$this->locations->accessibleLocationIds() || !in_array($ownLocationId, $this->locations->accessibleLocationIds(), true)) {
                return response()->json(['error' => __('perfume.error_adjustment_scope_denied')], 403);
            }
        }

        return null;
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
            ->when(!$this->locations->isGlobal(), fn ($q) => $q->whereIn('id', $this->locations->accessibleLocationIds()))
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

        $ids = Location::query()
            ->where('type', $type)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        // User terikat lokasi (termasuk supervisor multi-toko) hanya boleh
        // melihat lokasi yang ditautkan, meski scope menu mencakup semua lokasi
        // bertipe sama.
        if (!$this->locations->isGlobal()) {
            $accessible = $this->locations->accessibleLocationIds();

            return array_values(array_intersect($ids, $accessible));
        }

        return $ids;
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

        return !Location::query()
            ->whereIn('id', $this->locations->accessibleLocationIds())
            ->where('type', $type)
            ->exists();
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

        // Supervisor bisa memiliki beberapa lokasi; pilih salah satu yang
        // tipenya sesuai scope menu.
        $ownIds = $this->locations->accessibleLocationIds();
        $fallbackId = Location::query()
            ->whereIn('id', $ownIds !== [] ? $ownIds : [0])
            ->where('type', $type)
            ->orderBy('name')
            ->value('id');

        if (!$fallbackId) {
            $fallbackId = Location::query()->where('type', $type)->orderBy('name')->value('id');
        }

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

    private function scopeApprovalTitle(?string $scope): string
    {
        return match ($scope) {
            'warehouse' => __('perfume.text_stock_adjustment_approval_warehouse'),
            'outlet' => __('perfume.text_stock_adjustment_approval_store'),
            default => __('perfume.text_stock_adjustment_approval'),
        };
    }

    /**
     * URL menu approval bila user berhak; null bila tidak (tombol disembunyikan).
     */
    private function approvalUrl(?string $scope): ?string
    {
        $groupId = session('user.user_group.user_group_id') ?? session('user.user_group_id');
        $url = route('inventory.adjustments.approvals', $scope ? ['scope' => $scope] : []);

        if ((int) $groupId === 1) {
            return $url;
        }

        $permissions = json_decode((string) session('user.user_group.permissions'), true);

        if (!is_array($permissions)) {
            return null;
        }

        $menuIds = [
            'menu-stock-adjustment-approval',
            'menu-stock-adjustment-approval-warehouse',
            'menu-stock-adjustment-approval-store',
        ];

        foreach ($menuIds as $menuId) {
            if (in_array($menuId, $permissions, true)) {
                return $url;
            }
        }

        return null;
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
