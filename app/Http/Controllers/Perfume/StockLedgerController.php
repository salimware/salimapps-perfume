<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockLedger;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class StockLedgerController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventory,
    ) {
    }

    public function index()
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

        $referenceTypes = [
            'pos_sale' => __('perfume.ref_pos_sale'),
            'wholesale_invoice' => __('perfume.ref_wholesale_invoice'),
            'purchase_receive' => __('perfume.ref_purchase_receive'),
            'adjustment' => __('perfume.ref_adjustment'),
            'loss' => __('perfume.ref_loss'),
            'opname' => __('perfume.ref_opname'),
        ];

        return view('backend.perfume.inventory.stock-ledger.index', [
            'title' => __('perfume.text_stock_ledger'),
            'subtitle' => __('perfume.text_stock_ledger_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $this->calculateMetrics(),
            'products' => $products,
            'referenceTypes' => $referenceTypes,
        ]);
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

        $columns = [
            'stock_ledgers.id',
            'stock_ledgers.created_at',
            'products.name',
            'stock_ledgers.reference_type',
            'stock_ledgers.qty_in',
            'stock_ledgers.qty_out',
            'stock_ledgers.balance_after',
            'stock_ledgers.notes',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'stock_ledgers.id';

        $totalRecords = DB::table('stock_ledgers')->count();

        $query = DB::table('stock_ledgers')
            ->leftJoin('products', 'products.id', '=', 'stock_ledgers.product_id')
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
                'units.symbol as unit_symbol'
            );

        if ($productId > 0) {
            $query->where('stock_ledgers.product_id', $productId);
        }

        if ($referenceType !== '') {
            $query->where('stock_ledgers.reference_type', $referenceType);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.product_code', 'like', "%{$search}%")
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

    public function getLowStock(): JsonResponse
    {
        $items = $this->inventory->getLowStockProducts(20);

        return response()->json([
            'count' => $this->inventory->getLowStockCount(),
            'items' => $items,
        ]);
    }

    public function getMetrics(): JsonResponse
    {
        return response()->json($this->calculateMetrics());
    }

    private function calculateMetrics(): array
    {
        $today = now()->toDateString();

        return [
            'total' => (int) DB::table('stock_ledgers')->count(),
            'in_today' => (float) DB::table('stock_ledgers')->whereDate('created_at', $today)->sum('qty_in'),
            'out_today' => (float) DB::table('stock_ledgers')->whereDate('created_at', $today)->sum('qty_out'),
            'low_stock' => $this->inventory->getLowStockCount(),
            'products' => Product::query()->where('is_active', true)->count(),
        ];
    }
}
