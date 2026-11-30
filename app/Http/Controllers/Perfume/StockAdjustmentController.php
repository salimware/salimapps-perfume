<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class StockAdjustmentController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventory,
    ) {
    }

    public function index()
    {
        $breadcrumbs = $this->breadcrumbs(__('perfume.text_stock_adjustment_list'), route('inventory.adjustments'));

        return view('backend.perfume.inventory.adjustment.index', [
            'title' => __('perfume.text_stock_adjustments'),
            'subtitle' => __('perfume.text_stock_adjustment_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics' => $this->calculateMetrics(),
            'types' => $this->typeOptions(),
        ]);
    }

    public function getAdjustments(Request $request): JsonResponse
    {
        $params = [
            'search' => $request->input('search.value'),
            'type' => $request->input('type', ''),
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

    public function showForm()
    {
        $breadcrumbs = $this->breadcrumbs(__('perfume.text_stock_adjustment_add'), route('inventory.adjustments.add'));

        return view('backend.perfume.inventory.adjustment.form', [
            'title' => __('perfume.text_stock_adjustments'),
            'subtitle' => __('perfume.text_stock_adjustment_add'),
            'breadcrumbs' => $breadcrumbs,
            'types' => $this->typeOptions(),
            'products' => Product::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'product_code', 'name', 'base_unit_id', 'stock_quantity', 'cost_price']),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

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
            DB::transaction(function () use ($request, $type, $date, $items): void {
                $adjustment = StockAdjustment::create([
                    'adjustment_no' => 'ADJ-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT),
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

                    $systemQty = (float) $product->stock_quantity;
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
            'redirect' => route('inventory.adjustments'),
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function getMetrics(): JsonResponse
    {
        return response()->json($this->calculateMetrics());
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

    private function calculateMetrics(): array
    {
        $today = now()->toDateString();

        return [
            'total' => DB::table('stock_adjustments')->count(),
            'today' => DB::table('stock_adjustments')->whereDate('adjustment_date', $today)->count(),
            'items' => (int) DB::table('stock_adjustment_items')->sum('diff_qty'),
            'low_stock' => $this->inventory->getLowStockCount(),
        ];
    }

    private function breadcrumbs(string $text, string $href): array
    {
        return [
            ['text' => __('perfume.text_home'), 'href' => route('dashboard.index'), 'icon' => 'fa-home', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => __('perfume.text_inventory'), 'href' => '#', 'icon' => '', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => $text, 'href' => $href, 'icon' => ''],
        ];
    }
}
