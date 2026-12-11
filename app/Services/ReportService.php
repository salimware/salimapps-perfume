<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\FragranceProfile;
use App\Models\PayablePayment;
use App\Models\PosPayment;
use App\Models\Product;
use App\Models\ReceivablePayment;
use App\Models\SalesItemComponent;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\StockLedger;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Laporan Laba Rugi Komprehensif (Profit & Loss / Gross Margin).
     *
     * @return array{
     *     start_date: string,
     *     end_date: string,
     *     summary: array{
     *         total_orders: int,
     *         gross_sales: float,
     *         total_discounts: float,
     *         total_tax: float,
     *         total_shipping: float,
     *         net_sales: float,
     *         total_cogs: float,
     *         gross_profit: float,
     *         gross_margin_pct: float
     *     },
     *     channels: array<string, array{label: string, count: int, net_sales: float, cogs: float, gross_profit: float, margin_pct: float}>,
     *     daily: list<array{date: string, orders_count: int, net_sales: float, cogs: float, gross_profit: float}>,
     *     payment_methods: array<string, float>,
     *     orders: Collection
     * }
     */
    public function getProfitAndLossReport(
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $channel = null,
        int|array|null $locationId = null,
        bool $excludeInternal = true,
    ): array {
        // Laporan kanal internal harus menampilkan penjualan internal, bukan mengeliminasinya.
        if ($channel === 'internal') {
            $excludeInternal = false;
        }

        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now()->endOfDay();

        $query = SalesOrder::query()
            ->with(['items.components.product', 'items.product.costComponentLines', 'payments'])
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->whereBetween('order_date', [$start->toDateString(), $end->toDateString()]);

        if (is_array($locationId)) {
            $query->whereIn('location_id', array_values(array_filter($locationId, fn ($id) => (int) $id > 0)));
        } elseif ($locationId !== null) {
            $query->where('location_id', $locationId);
        }

        // Laporan konsolidasi menghilangkan penjualan internal agar tidak ada laba fiktif.
        if ($excludeInternal) {
            $query->where('order_type', '!=', SalesOrder::TYPE_INTERNAL_SALE);
        }

        if ($channel === 'retail') {
            $query->where('order_type', SalesOrder::TYPE_RETAIL);
        } elseif ($channel === 'wholesale') {
            $query->where('order_type', SalesOrder::TYPE_WHOLESALE);
        } elseif ($channel === 'internal') {
            $query->where('order_type', SalesOrder::TYPE_INTERNAL_SALE);
        }

        $orders = $query->orderBy('order_date', 'asc')->orderBy('id', 'asc')->get();

        $grossSales = 0.0;
        $totalDiscounts = 0.0;
        $totalTax = 0.0;
        $totalShipping = 0.0;
        $netSales = 0.0;
        $totalCogs = 0.0;

        $channels = [
            'retail_pos' => ['label' => 'Kasir Retail POS', 'count' => 0, 'net_sales' => 0.0, 'cogs' => 0.0, 'gross_profit' => 0.0, 'margin_pct' => 0.0],
            'wholesale_b2b' => ['label' => 'Grosir B2B', 'count' => 0, 'net_sales' => 0.0, 'cogs' => 0.0, 'gross_profit' => 0.0, 'margin_pct' => 0.0],
        ];

        if (!$excludeInternal) {
            $channels['internal_sale'] = ['label' => 'Penjualan Internal (Eliminasi)', 'count' => 0, 'net_sales' => 0.0, 'cogs' => 0.0, 'gross_profit' => 0.0, 'margin_pct' => 0.0];
        }

        $dailyMap = [];
        $paymentMethodsMap = [];

        foreach ($orders as $order) {
            $orderNetSales = (float) $order->grand_total;
            $orderDiscounts = (float) $order->discount_amount;
            $orderTax = (float) $order->tax_amount;
            $orderShipping = (float) $order->shipping_cost;
            $orderGross = (float) $order->subtotal;

            $grossSales += $orderGross;
            $totalDiscounts += $orderDiscounts;
            $totalTax += $orderTax;
            $totalShipping += $orderShipping;
            $netSales += $orderNetSales;

            // Hitung HPP (COGS) riil bahan order ini dari snapshot HPP historis
            $orderCogs = 0.0;
            foreach ($order->items as $item) {
                $orderCogs += $item->getEffectiveCogs();
            }

            $totalCogs += $orderCogs;
            $orderProfit = $orderNetSales - $orderCogs;

            // Channel aggregation
            $cType = $order->order_type ?? 'retail_pos';
            if (isset($channels[$cType])) {
                $channels[$cType]['count']++;
                $channels[$cType]['net_sales'] += $orderNetSales;
                $channels[$cType]['cogs'] += $orderCogs;
                $channels[$cType]['gross_profit'] += $orderProfit;
            }

            // Daily aggregation
            $dKey = $order->order_date ? $order->order_date->format('Y-m-d') : $order->created_at->format('Y-m-d');
            if (!isset($dailyMap[$dKey])) {
                $dailyMap[$dKey] = [
                    'date' => $dKey,
                    'orders_count' => 0,
                    'net_sales' => 0.0,
                    'cogs' => 0.0,
                    'gross_profit' => 0.0,
                ];
            }
            $dailyMap[$dKey]['orders_count']++;
            $dailyMap[$dKey]['net_sales'] += $orderNetSales;
            $dailyMap[$dKey]['cogs'] += $orderCogs;
            $dailyMap[$dKey]['gross_profit'] += $orderProfit;

            // Payment methods from POS payments
            foreach ($order->payments as $pay) {
                $m = $pay->method ?? 'cash';
                $paymentMethodsMap[$m] = ($paymentMethodsMap[$m] ?? 0.0) + (float) $pay->amount;
            }
            if ($order->order_type === SalesOrder::TYPE_WHOLESALE && (float) $order->paid_amount > 0 && $order->payments->isEmpty()) {
                $paymentMethodsMap['transfer'] = ($paymentMethodsMap['transfer'] ?? 0.0) + (float) $order->paid_amount;
            }
        }

        // Hitung margin persentase channels
        foreach ($channels as $k => $c) {
            $channels[$k]['margin_pct'] = $c['net_sales'] > 0
                ? round(($c['gross_profit'] / $c['net_sales']) * 100, 2)
                : 0.0;
        }

        $grossProfit = $netSales - $totalCogs;
        $grossMarginPct = $netSales > 0 ? round(($grossProfit / $netSales) * 100, 2) : 0.0;

        ksort($dailyMap);

        return [
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'summary' => [
                'total_orders' => $orders->count(),
                'gross_sales' => round($grossSales, 2),
                'total_discounts' => round($totalDiscounts, 2),
                'total_tax' => round($totalTax, 2),
                'total_shipping' => round($totalShipping, 2),
                'net_sales' => round($netSales, 2),
                'total_cogs' => round($totalCogs, 2),
                'gross_profit' => round($grossProfit, 2),
                'gross_margin_pct' => $grossMarginPct,
            ],
            'channels' => $channels,
            'daily' => array_values($dailyMap),
            'payment_methods' => $paymentMethodsMap,
            'orders' => $orders,
        ];
    }

    /**
     * Laporan Aroma Terlaris & Analisis Olfactory Family.
     *
     * @return array{
     *     rankings: list<array{
     *         product_id: int,
     *         product_code: string,
     *         product_name: string,
     *         brand_name: string,
     *         profile_name: string,
     *         total_qty: float,
     *         unit_symbol: string,
     *         total_revenue: float
     *     }>,
     *     olfactory_distribution: list<array{
     *         profile_id: int,
     *         name: string,
     *         badge_color: string,
     *         total_volume: float,
     *         percentage: float
     *     }>
     * }
     */
    public function getTopSellingFragrancesReport(
        ?string $startDate = null,
        ?string $endDate = null,
        int $limit = 15,
        int|array|null $locationId = null,
        bool $excludeInternal = true,
    ): array {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now()->endOfDay();

        $pfx = DB::getTablePrefix();

        // 1. Direct products in sales order items
        $itemRows = DB::table('sales_order_items')
            ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
            ->join('products', 'sales_order_items.product_id', '=', 'products.id')
            ->leftJoin('perfume_brands', 'products.brand_id', '=', 'perfume_brands.id')
            ->leftJoin('fragrance_profiles', 'products.fragrance_profile_id', '=', 'fragrance_profiles.id')
            ->leftJoin('units', 'products.base_unit_id', '=', 'units.id')
            ->where('sales_orders.status', '!=', SalesOrder::STATUS_VOID)
            ->when($excludeInternal, fn ($q) => $q->where('sales_orders.order_type', '!=', SalesOrder::TYPE_INTERNAL_SALE))
            ->when($locationId !== null, fn ($q) => is_array($locationId)
                ? $q->whereIn('sales_orders.location_id', $locationId)
                : $q->where('sales_orders.location_id', $locationId))
            ->whereBetween('sales_orders.order_date', [$start->toDateString(), $end->toDateString()])
            ->select([
                'products.id as product_id',
                'products.product_code',
                'products.name as product_name',
                'perfume_brands.name as brand_name',
                'fragrance_profiles.id as profile_id',
                'fragrance_profiles.name as profile_name',
                'fragrance_profiles.color_badge as badge_color',
                'units.symbol as unit_symbol',
                DB::raw("SUM({$pfx}sales_order_items.quantity) as total_qty"),
                DB::raw("SUM({$pfx}sales_order_items.subtotal) as total_revenue"),
            ])
            ->groupBy([
                'products.id',
                'products.product_code',
                'products.name',
                'perfume_brands.name',
                'fragrance_profiles.id',
                'fragrance_profiles.name',
                'fragrance_profiles.color_badge',
                'units.symbol',
            ])
            ->get();

        // 2. Custom blend oil components
        $componentRows = DB::table('sales_item_components')
            ->join('sales_order_items', 'sales_item_components.sales_order_item_id', '=', 'sales_order_items.id')
            ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
            ->join('products', 'sales_item_components.component_product_id', '=', 'products.id')
            ->leftJoin('perfume_brands', 'products.brand_id', '=', 'perfume_brands.id')
            ->leftJoin('fragrance_profiles', 'products.fragrance_profile_id', '=', 'fragrance_profiles.id')
            ->leftJoin('units', 'products.base_unit_id', '=', 'units.id')
            ->where('sales_item_components.component_type', 'fragrance_oil')
            ->where('sales_orders.status', '!=', SalesOrder::STATUS_VOID)
            ->when($excludeInternal, fn ($q) => $q->where('sales_orders.order_type', '!=', SalesOrder::TYPE_INTERNAL_SALE))
            ->when($locationId !== null, fn ($q) => is_array($locationId)
                ? $q->whereIn('sales_orders.location_id', $locationId)
                : $q->where('sales_orders.location_id', $locationId))
            ->whereBetween('sales_orders.order_date', [$start->toDateString(), $end->toDateString()])
            ->select([
                'products.id as product_id',
                'products.product_code',
                'products.name as product_name',
                'perfume_brands.name as brand_name',
                'fragrance_profiles.id as profile_id',
                'fragrance_profiles.name as profile_name',
                'fragrance_profiles.color_badge as badge_color',
                'units.symbol as unit_symbol',
                DB::raw("SUM({$pfx}sales_item_components.qty_used) as total_qty"),
                DB::raw("SUM({$pfx}sales_item_components.subtotal_cost) as total_revenue"),
            ])
            ->groupBy([
                'products.id',
                'products.product_code',
                'products.name',
                'perfume_brands.name',
                'fragrance_profiles.id',
                'fragrance_profiles.name',
                'fragrance_profiles.color_badge',
                'units.symbol',
            ])
            ->get();

        // Gabungkan kedua data (Direct & Racikan)
        $productMap = [];
        $profileMap = [];
        $totalAllVolume = 0.0;

        foreach ($itemRows->concat($componentRows) as $row) {
            $pId = (int) $row->product_id;
            $qty = (float) $row->total_qty;
            $rev = (float) $row->total_revenue;

            if (!isset($productMap[$pId])) {
                $productMap[$pId] = [
                    'product_id' => $pId,
                    'product_code' => (string) $row->product_code,
                    'product_name' => (string) $row->product_name,
                    'brand_name' => (string) ($row->brand_name ?? 'In-House'),
                    'profile_name' => (string) ($row->profile_name ?? 'Umum'),
                    'total_qty' => 0.0,
                    'unit_symbol' => (string) ($row->unit_symbol ?? 'ml'),
                    'total_revenue' => 0.0,
                ];
            }
            $productMap[$pId]['total_qty'] += $qty;
            $productMap[$pId]['total_revenue'] += $rev;

            // Olfactory family distribution
            $profId = (int) ($row->profile_id ?? 0);
            $profName = (string) ($row->profile_name ?? 'Lainnya / Non-Fragrance');
            $profColor = (string) ($row->badge_color ?? '#6c757d');

            if (!isset($profileMap[$profId])) {
                $profileMap[$profId] = [
                    'profile_id' => $profId,
                    'name' => $profName,
                    'badge_color' => $profColor,
                    'total_volume' => 0.0,
                    'percentage' => 0.0,
                ];
            }
            $profileMap[$profId]['total_volume'] += $qty;
            $totalAllVolume += $qty;
        }

        // Urutkan produk terlaris berdasarkan total kuantitas volume
        uasort($productMap, static fn ($a, $b) => $b['total_qty'] <=> $a['total_qty']);
        $rankings = array_slice(array_values($productMap), 0, $limit);

        // Hitung persentase profil aroma
        foreach ($profileMap as $k => $prof) {
            $profileMap[$k]['percentage'] = $totalAllVolume > 0
                ? round(($prof['total_volume'] / $totalAllVolume) * 100, 1)
                : 0.0;
        }
        uasort($profileMap, static fn ($a, $b) => $b['total_volume'] <=> $a['total_volume']);

        return [
            'rankings' => $rankings,
            'olfactory_distribution' => array_values($profileMap),
        ];
    }

    /**
     * Laporan Arus Kas Operasional (Operational Cash Flow Summary).
     *
     * @return array{
     *     start_date: string,
     *     end_date: string,
     *     total_inflow: float,
     *     total_outflow: float,
     *     net_cash_flow: float,
     *     inflow_breakdown: array{pos_retail: float, wholesale_receivables: float},
     *     outflow_breakdown: array{supplier_payables: float},
     *     daily: list<array{date: string, inflow: float, outflow: float, net: float}>
     * }
     */
    public function getCashFlowReport(?string $startDate = null, ?string $endDate = null, int|array|null $locationId = null): array
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now()->endOfDay();

        // 1. Inflows from POS Retail Payments
        $posPayments = PosPayment::query()
            ->join('sales_orders', 'pos_payments.sales_order_id', '=', 'sales_orders.id')
            ->where('sales_orders.order_type', '!=', SalesOrder::TYPE_INTERNAL_SALE)
            ->when($locationId !== null, fn ($q) => is_array($locationId)
                ? $q->whereIn('sales_orders.location_id', $locationId)
                : $q->where('sales_orders.location_id', $locationId))
            ->whereBetween('pos_payments.created_at', [$start, $end])
            ->select('pos_payments.*')
            ->get();

        $posInflow = (float) $posPayments->sum('amount');

        // 2. Inflows from Wholesale Receivables Payments
        $receivablePayments = ReceivablePayment::query()
            ->join('sales_orders', 'receivable_payments.sales_order_id', '=', 'sales_orders.id')
            ->where('sales_orders.order_type', '!=', SalesOrder::TYPE_INTERNAL_SALE)
            ->when($locationId !== null, fn ($q) => is_array($locationId)
                ? $q->whereIn('sales_orders.location_id', $locationId)
                : $q->where('sales_orders.location_id', $locationId))
            ->whereBetween('receivable_payments.payment_date', [$start->toDateString(), $end->toDateString()])
            ->select('receivable_payments.*')
            ->get();

        $receivableInflow = (float) $receivablePayments->sum('amount');

        // 3. Outflows to Supplier Accounts Payable Payments
        $payablePayments = PayablePayment::query()
            ->join('goods_receipts', 'payable_payments.goods_receipt_id', '=', 'goods_receipts.id')
            ->when($locationId !== null, fn ($q) => is_array($locationId)
                ? $q->whereIn('goods_receipts.location_id', $locationId)
                : $q->where('goods_receipts.location_id', $locationId))
            ->whereBetween('payable_payments.payment_date', [$start->toDateString(), $end->toDateString()])
            ->select('payable_payments.*')
            ->get();

        $payableOutflow = (float) $payablePayments->sum('amount');

        $totalInflow = $posInflow + $receivableInflow;
        $totalOutflow = $payableOutflow;
        $netCashFlow = $totalInflow - $totalOutflow;

        // Daily grouping
        $dailyMap = [];

        foreach ($posPayments as $p) {
            $d = $p->created_at ? $p->created_at->format('Y-m-d') : Carbon::today()->format('Y-m-d');
            $dailyMap[$d]['inflow'] = ($dailyMap[$d]['inflow'] ?? 0.0) + (float) $p->amount;
        }

        foreach ($receivablePayments as $r) {
            $d = $r->payment_date ? $r->payment_date->format('Y-m-d') : Carbon::today()->format('Y-m-d');
            $dailyMap[$d]['inflow'] = ($dailyMap[$d]['inflow'] ?? 0.0) + (float) $r->amount;
        }

        foreach ($payablePayments as $pay) {
            $d = $pay->payment_date ? $pay->payment_date->format('Y-m-d') : Carbon::today()->format('Y-m-d');
            $dailyMap[$d]['outflow'] = ($dailyMap[$d]['outflow'] ?? 0.0) + (float) $pay->amount;
        }

        $dailyList = [];
        foreach ($dailyMap as $date => $vals) {
            $in = (float) ($vals['inflow'] ?? 0.0);
            $out = (float) ($vals['outflow'] ?? 0.0);
            $dailyList[] = [
                'date' => $date,
                'inflow' => $in,
                'outflow' => $out,
                'net' => $in - $out,
            ];
        }

        usort($dailyList, static fn ($a, $b) => strcmp($a['date'], $b['date']));

        return [
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'total_inflow' => $totalInflow,
            'total_outflow' => $totalOutflow,
            'net_cash_flow' => $netCashFlow,
            'inflow_breakdown' => [
                'pos_retail' => $posInflow,
                'wholesale_receivables' => $receivableInflow,
            ],
            'outflow_breakdown' => [
                'supplier_payables' => $payableOutflow,
            ],
            'daily' => $dailyList,
        ];
    }

    /**
     * Laporan Audit Mutasi Kartu Stok (Stock Movement Audit).
     *
     * @return array{
     *     summary: array{total_qty_in: float, total_qty_out: float, net_change: float},
     *     by_type: array<string, array{label: string, qty_in: float, qty_out: float, net: float}>,
     *     records: Collection
     * }
     */
    public function getStockMovementAuditReport(
        ?string $startDate = null,
        ?string $endDate = null,
        ?int $productId = null,
        int|array|null $locationId = null,
    ): array {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now()->endOfDay();

        $query = StockLedger::query()
            ->with(['product.baseUnit', 'creator', 'location'])
            ->whereBetween('created_at', [$start, $end]);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if (is_array($locationId)) {
            $query->whereIn('location_id', array_values(array_filter($locationId, fn ($id) => (int) $id > 0)));
        } elseif ($locationId !== null) {
            $query->where('location_id', $locationId);
        }

        $records = $query->orderBy('id', 'desc')->take(200)->get();

        $types = [
            'pos_sale' => ['label' => 'Penjualan Retail POS', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'wholesale_invoice' => ['label' => 'Penjualan Grosir B2B', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'purchase_receive' => ['label' => 'Penerimaan Supplier (GRN)', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'stock_adjustment' => ['label' => 'Penyesuaian / Opname Stok', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'stock_transfer_out' => ['label' => 'Transfer Keluar', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'stock_transfer_in' => ['label' => 'Transfer Masuk', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'internal_sale' => ['label' => 'Penjualan Internal', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'internal_purchase' => ['label' => 'Pembelian Internal Outlet', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'reversal' => ['label' => 'Reversal / Pembatalan Transaksi', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
            'other' => ['label' => 'Lainnya', 'qty_in' => 0.0, 'qty_out' => 0.0, 'net' => 0.0],
        ];

        $totalIn = 0.0;
        $totalOut = 0.0;

        foreach ($records as $r) {
            $in = (float) $r->qty_in;
            $out = (float) $r->qty_out;
            $totalIn += $in;
            $totalOut += $out;

            $refType = $r->reference_type;
            if (!isset($types[$refType])) {
                $refType = 'other';
            }

            $types[$refType]['qty_in'] += $in;
            $types[$refType]['qty_out'] += $out;
            $types[$refType]['net'] += ($in - $out);
        }

        return [
            'summary' => [
                'total_qty_in' => round($totalIn, 4),
                'total_qty_out' => round($totalOut, 4),
                'net_change' => round($totalIn - $totalOut, 4),
            ],
            'by_type' => $types,
            'records' => $records,
        ];
    }
}
