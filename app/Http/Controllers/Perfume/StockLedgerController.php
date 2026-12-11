<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Product;
use App\Models\StockLedger;
use App\Services\InventoryService;
use App\Services\LocationContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class StockLedgerController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly LocationContext $locations,
    ) {
    }

    public function index(Request $request)
    {
        $breadcrumbs = [
            ['text' => __('perfume.text_home'), 'href' => route('dashboard.index'), 'icon' => 'fa-home', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => __('perfume.text_inventory'), 'href' => '#', 'icon' => '', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => __('perfume.text_stock_ledger'), 'href' => route('inventory.stock-ledger'), 'icon' => ''],
        ];

        $products = Product::query()
            ->select(['id', 'product_code', 'name'])
            ->orderBy('name')
            ->get();

        $referenceTypes = $this->referenceTypes();
        $locationIds = $this->locations->optionalLocationIds(
            $request->filled('location_id') ? (int) $request->input('location_id') : null
        );
        $locationId = ($locationIds !== null && count($locationIds) === 1) ? $locationIds[0] : null;

        return view('backend.perfume.inventory.stock-ledger.index', [
            'title' => __('perfume.text_stock_ledger'),
            'subtitle' => __('perfume.text_stock_ledger_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $this->calculateMetrics($locationIds),
            'products' => $products,
            'referenceTypes' => $referenceTypes,
            'locations' => $this->visibleLocations(),
            'locationId' => $locationId,
            'isGlobal' => $this->locations->isGlobal(),
        ]);
    }

    private function referenceTypes(): array
    {
        return [
            InventoryService::REF_POS_SALE => __('perfume.ref_pos_sale'),
            InventoryService::REF_WHOLESALE_INVOICE => __('perfume.ref_wholesale_invoice'),
            InventoryService::REF_PURCHASE_RECEIVE => __('perfume.ref_purchase_receive'),
            InventoryService::REF_INTERNAL_SALE => __('perfume.ref_internal_sale'),
            InventoryService::REF_INTERNAL_PURCHASE => __('perfume.ref_internal_purchase'),
            InventoryService::REF_STOCK_TRANSFER_OUT => __('perfume.ref_stock_transfer_out'),
            InventoryService::REF_STOCK_TRANSFER_IN => __('perfume.ref_stock_transfer_in'),
            InventoryService::REF_ADJUSTMENT => __('perfume.ref_adjustment'),
            InventoryService::REF_LOSS => __('perfume.ref_loss'),
            InventoryService::REF_OPNAME => __('perfume.ref_opname'),
            InventoryService::REF_REVERSAL => __('perfume.ref_reversal'),
        ];
    }

    public function getLedgers(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('search.value', ''));
        $productId = (int) $request->input('product_id', 0);
        $referenceType = trim((string) $request->input('reference_type', ''));
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));
        $orderColumnIndex = is_numeric($request->input('order.0.column')) ? (int) $request->input('order.0.column') : 0;
        $orderDirection = strtolower((string) $request->input('order.0.dir')) === 'asc' ? 'asc' : 'desc';
        $locationIds = $this->locations->optionalLocationIds(
            $request->filled('location_id') ? (int) $request->input('location_id') : null
        );

        $columns = [
            'stock_ledgers.id',
            'stock_ledgers.created_at',
            'products.name',
            'locations.name',
            'stock_ledgers.reference_type',
            'stock_ledgers.qty_in',
            'stock_ledgers.qty_out',
            'stock_ledgers.balance_after',
            'stock_ledgers.notes',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'stock_ledgers.id';

        $base = DB::table('stock_ledgers')
            ->leftJoin('products', 'products.id', '=', 'stock_ledgers.product_id')
            ->leftJoin('locations', 'locations.id', '=', 'stock_ledgers.location_id')
            ->when($locationIds !== null, fn ($q) => $q->whereIn('stock_ledgers.location_id', $locationIds))
            ->when($productId > 0, fn ($q) => $q->where('stock_ledgers.product_id', $productId))
            ->when($referenceType !== '', fn ($q) => $q->where('stock_ledgers.reference_type', $referenceType));

        $totalRecords = (clone $base)->count();

        $query = (clone $base)
            ->leftJoin('units', 'units.id', '=', 'products.base_unit_id')
            ->select(
                'stock_ledgers.id',
                'stock_ledgers.product_id',
                'stock_ledgers.reference_type',
                'stock_ledgers.reference_id',
                'stock_ledgers.qty_in',
                'stock_ledgers.qty_out',
                'stock_ledgers.balance_after',
                'stock_ledgers.unit_cost',
                'stock_ledgers.notes',
                'stock_ledgers.created_at',
                'products.name as product_name',
                'products.product_code',
                'locations.name as location_name',
                'units.symbol as unit_symbol'
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.product_code', 'like', "%{$search}%")
                  ->orWhere('locations.name', 'like', "%{$search}%")
                  ->orWhere('stock_ledgers.notes', 'like', "%{$search}%")
                  ->orWhere('stock_ledgers.reference_type', 'like', "%{$search}%");
            });
        }

        $filteredRecords = $query->count();

        $records = $query->orderBy($orderColumn, $orderDirection)
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $records->map(fn ($r): array => [
            'id' => $r->id,
            'primary_key' => Crypt::encryptString((string) $r->id),
            'created_at' => $r->created_at ? date('d M Y, H:i', strtotime((string) $r->created_at)) : '-',
            'product_name' => e((string) ($r->product_name ?? '-')),
            'product_code' => e((string) ($r->product_code ?? '-')),
            'location_name' => e((string) ($r->location_name ?? '-')),
            'unit_symbol' => e((string) ($r->unit_symbol ?? '')),
            'reference_type' => $r->reference_type,
            'reference_label' => __('perfume.ref_' . $r->reference_type),
            'qty_in' => (float) $r->qty_in,
            'qty_out' => (float) $r->qty_out,
            'balance_after' => (float) $r->balance_after,
            'unit_cost' => (float) $r->unit_cost,
            'notes' => e((string) ($r->notes ?? '-')),
        ]);

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    public function getLowStock(Request $request): JsonResponse
    {
        $locationIds = $this->locations->optionalLocationIds(
            $request->filled('location_id') ? (int) $request->input('location_id') : null
        );
        $items = $this->inventory->getLowStockProducts(20, $locationIds);

        return response()->json([
            'count' => $this->inventory->getLowStockCount($locationIds),
            'items' => $items,
        ]);
    }

    public function getMetrics(Request $request): JsonResponse
    {
        $locationIds = $this->locations->optionalLocationIds(
            $request->filled('location_id') ? (int) $request->input('location_id') : null
        );

        return response()->json($this->calculateMetrics($locationIds));
    }

    private function calculateMetrics(int|array|null $locationId = null): array
    {
        $today = now()->toDateString();
        $scoped = fn () => DB::table('stock_ledgers')
            ->when($locationId !== null, fn ($q) => is_array($locationId)
                ? $q->whereIn('location_id', $locationId)
                : $q->where('location_id', $locationId));

        return [
            'total' => (int) $scoped()->count(),
            'in_today' => (float) $scoped()->whereDate('created_at', $today)->sum('qty_in'),
            'out_today' => (float) $scoped()->whereDate('created_at', $today)->sum('qty_out'),
            'low_stock' => $this->inventory->getLowStockCount($locationId),
            'products' => Product::query()->where('is_active', true)->count(),
        ];
    }

    /**
     * Lokasi yang boleh dipilih user: semua lokasi untuk admin/owner, hanya
     * lokasi sendiri untuk staf outlet/gudang yang terikat lokasi.
     */
    private function visibleLocations()
    {
        return Location::query()
            ->active()
            ->when(!$this->locations->isGlobal(), fn ($q) => $q->whereIn('id', $this->locations->accessibleLocationIds()))
            ->orderBy('name')
            ->get();
    }
}
