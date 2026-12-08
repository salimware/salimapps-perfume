<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Services\LocationContext;
use App\Services\WholesaleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class WholesaleOrderController extends Controller
{
    public function __construct(
        private readonly WholesaleService $wholesaleService,
        private readonly LocationContext $locations,
    ) {
    }

    /**
     * Penjualan grosir B2B hanya milik gudang pusat; outlet bersifat retail-only.
     * Guard ini adalah lapis kedua setelah middleware permission.
     */
    private function denyNonWarehouse(): ?RedirectResponse
    {
        try {
            $this->locations->assertWarehouseAccess();
        } catch (RuntimeException $e) {
            return redirect()->route('dashboard.index')->with('error', $e->getMessage());
        }

        return null;
    }

    private function denyNonWarehouseJson(): ?JsonResponse
    {
        try {
            $this->locations->assertWarehouseAccess();
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }

        return null;
    }

    /**
     * Ubah ID mentah menjadi token terenkripsi (hashid) untuk dipakai pada URL.
     */
    private function publicId(int $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    /**
     * Dekode token URL kembali menjadi ID mentah.
     * Melempar ModelNotFoundException bila token tidak valid.
     */
    private function resolveId(?string $token): int
    {
        if ($token === null || $token === '') {
            throw (new ModelNotFoundException())->setModel(SalesOrder::class);
        }

        try {
            $plain = Crypt::decryptString(urldecode($token));
        } catch (Throwable) {
            throw (new ModelNotFoundException())->setModel(SalesOrder::class);
        }

        if (!ctype_digit($plain)) {
            throw (new ModelNotFoundException())->setModel(SalesOrder::class);
        }

        return (int) $plain;
    }

    public function index()
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        return view('backend.perfume.wholesale.order.index', [
            'title' => __('perfume.text_wholesale_orders_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_wholesale_orders'), 'url' => route('wholesale.orders')],
            ],
            'metrics' => $this->wholesaleService->getWholesaleMetrics(),
        ]);
    }

    public function getOrders(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));
        $search = trim((string) $request->input('search.value', ''));
        $statusFilter = trim((string) $request->input('status', ''));
        $paymentFilter = trim((string) $request->input('payment_status', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));

        $orderColumnIndex = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            0 => 'sales_orders.id',
            1 => 'sales_orders.order_no',
            2 => 'sales_orders.order_date',
            3 => 'customers.customer_name',
            4 => 'sales_orders.due_date',
            5 => 'sales_orders.grand_total',
            6 => 'sales_orders.paid_amount',
            7 => 'sales_orders.payment_status',
            8 => 'sales_orders.status',
        ];

        $sortColumn = $columns[$orderColumnIndex] ?? 'sales_orders.id';

        $base = DB::table('sales_orders')
            ->leftJoin('customers', 'customers.customer_id', '=', 'sales_orders.customer_id')
            ->where('sales_orders.order_type', SalesOrder::TYPE_WHOLESALE);

        $totalRecords = (clone $base)->count();

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $base->where('sales_orders.status', $statusFilter);
        }

        if ($paymentFilter !== '' && $paymentFilter !== 'all') {
            $base->where('sales_orders.payment_status', $paymentFilter);
        }

        if ($this->isValidDateFilter($startDate)) {
            $base->whereDate('sales_orders.order_date', '>=', $startDate);
        }

        if ($this->isValidDateFilter($endDate)) {
            $base->whereDate('sales_orders.order_date', '<=', $endDate);
        }

        if ($search !== '') {
            $base->where(function ($q) use ($search): void {
                $q->where('sales_orders.order_no', 'like', "%{$search}%")
                    ->orWhere('sales_orders.reference_no', 'like', "%{$search}%")
                    ->orWhere('customers.customer_name', 'like', "%{$search}%")
                    ->orWhere('sales_orders.tracking_no', 'like', "%{$search}%");
            });
        }

        $filteredCount = (clone $base)->count();

        $rows = $base->select([
            'sales_orders.id',
            'sales_orders.order_no',
            'sales_orders.reference_no',
            'sales_orders.order_date',
            'sales_orders.due_date',
            'sales_orders.grand_total',
            'sales_orders.paid_amount',
            'sales_orders.payment_status',
            'sales_orders.status',
            'customers.customer_name',
        ])
            ->orderBy($sortColumn, $orderDir)
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $rows->map(function ($row): array {
            $remaining = max(0.0, (float) $row->grand_total - (float) $row->paid_amount);
            $publicId = $this->publicId((int) $row->id);

            return [
                'id' => $row->id,
                'encrypted_id' => $publicId,
                'order_no' => e($row->order_no),
                'reference_no' => e((string) ($row->reference_no ?? '-')),
                'order_date' => $row->order_date ? date('d/m/Y', strtotime((string) $row->order_date)) : '-',
                'due_date' => $row->due_date ? date('d/m/Y', strtotime((string) $row->due_date)) : '-',
                'customer_name' => e((string) ($row->customer_name ?? 'Pelanggan Umum')),
                'grand_total' => 'Rp ' . number_format((float) $row->grand_total, 0, ',', '.'),
                'paid_amount' => 'Rp ' . number_format((float) $row->paid_amount, 0, ',', '.'),
                'remaining' => 'Rp ' . number_format($remaining, 0, ',', '.'),
                'payment_status' => $row->payment_status,
                'status' => $row->status,
                'invoice_url' => route('wholesale.order.invoice', ['id' => $publicId]),
                'detail_url' => route('wholesale.order.show', ['id' => $publicId]),
                'delivery_url' => route('wholesale.delivery.create', ['salesOrderId' => $publicId]),
                'edit_url' => route('wholesale.order.edit', ['id' => $publicId]),
                // Dapat diedit selama belum dibatalkan/selesai (surat jalan & cicilan divalidasi di server).
                'can_edit' => !in_array($row->status, [SalesOrder::STATUS_VOID, SalesOrder::STATUS_COMPLETED], true),
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredCount,
            'data' => $data,
        ]);
    }

    private function isValidDateFilter(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }

        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    public function getMetrics(): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        return response()->json($this->wholesaleService->getWholesaleMetrics());
    }

    public function showForm(?string $id = null)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $customers = Customer::query()
            ->where('status', 1)
            ->orderBy('customer_name')
            ->get(['customer_id', 'customer_name', 'customer_type', 'credit_limit', 'payment_terms_days', 'address', 'phone']);

        $products = Product::query()
            ->with(['baseUnit', 'tierPrices'])
            ->where('is_active', true)
            ->whereIn('type', ['fragrance_oil', 'bottle', 'solvent', 'finished_perfume', 'accessory'])
            ->orderBy('name')
            ->get(['id', 'product_code', 'name', 'type', 'cost_price', 'retail_price', 'stock_quantity', 'base_unit_id']);

        return view('backend.perfume.wholesale.order.form', [
            'title' => __('perfume.text_add_wholesale_order'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_wholesale_orders'), 'url' => route('wholesale.orders')],
                ['name' => __('perfume.text_add_wholesale_order'), 'url' => '#'],
            ],
            'customers' => $customers,
            'products' => $products,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $order = $this->wholesaleService->createWholesaleOrder($request->all(), $userId);

            ActivityLog::record(
                'create_wholesale_order',
                'wholesale_order',
                "Penerbitan pesanan grosir #{$order->order_no} ({$order->customer_name}) total Rp " . number_format((float) $order->grand_total, 0, ',', '.'),
                null,
                $order->toArray()
            );

            $publicId = $this->publicId((int) $order->id);

            return response()->json([
                'success' => __('perfume.success_wholesale_order_created'),
                'order_id' => $publicId,
                'order_no' => $order->order_no,
                'invoice_url' => route('wholesale.order.invoice', ['id' => $publicId]),
                'detail_url' => route('wholesale.order.show', ['id' => $publicId]),
                'redirect_url' => route('wholesale.orders'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function edit(string $id)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $order = SalesOrder::query()
            ->with(['items.product.baseUnit', 'customer'])
            ->where('order_type', SalesOrder::TYPE_WHOLESALE)
            ->findOrFail($this->resolveId($id));

        try {
            $this->wholesaleService->assertOrderEditable($order);
        } catch (Throwable $e) {
            return redirect()
                ->route('wholesale.order.show', ['id' => $this->publicId((int) $order->id)])
                ->with('error', $e->getMessage());
        }

        $customers = Customer::query()
            ->where('status', 1)
            ->orderBy('customer_name')
            ->get(['customer_id', 'customer_name', 'customer_type', 'credit_limit', 'payment_terms_days', 'address', 'phone']);

        $products = Product::query()
            ->with(['baseUnit', 'tierPrices'])
            ->where('is_active', true)
            ->whereIn('type', ['fragrance_oil', 'bottle', 'solvent', 'finished_perfume', 'accessory'])
            ->orderBy('name')
            ->get(['id', 'product_code', 'name', 'type', 'cost_price', 'retail_price', 'stock_quantity', 'base_unit_id']);

        $initialPayment = $order->receivablePayments()->orderBy('id')->first();

        return view('backend.perfume.wholesale.order.form', [
            'title' => __('perfume.text_edit_wholesale_order'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_wholesale_orders'), 'url' => route('wholesale.orders')],
                ['name' => $order->order_no, 'url' => route('wholesale.order.show', ['id' => $this->publicId((int) $order->id)])],
                ['name' => __('perfume.text_edit_wholesale_order'), 'url' => '#'],
            ],
            'customers' => $customers,
            'products' => $products,
            'order' => $order,
            'initialPayment' => $initialPayment,
            'editPublicId' => $this->publicId((int) $order->id),
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $orderId = $this->resolveId($id);
        } catch (ModelNotFoundException) {
            return response()->json(['error' => __('perfume.text_wholesale_order_not_found')], 404);
        }

        $order = SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_WHOLESALE)
            ->find($orderId);

        if (!$order) {
            return response()->json(['error' => __('perfume.text_wholesale_order_not_found')], 404);
        }

        try {
            $updated = $this->wholesaleService->updateWholesaleOrder($order, $request->all(), $userId);

            ActivityLog::record(
                'update_wholesale_order',
                'wholesale_order',
                "Perubahan pesanan grosir #{$updated->order_no} ({$updated->customer_name}) total Rp " . number_format((float) $updated->grand_total, 0, ',', '.'),
                null,
                $updated->toArray()
            );

            $publicId = $this->publicId((int) $updated->id);

            return response()->json([
                'success' => __('perfume.success_wholesale_order_updated'),
                'order_id' => $publicId,
                'order_no' => $updated->order_no,
                'invoice_url' => route('wholesale.order.invoice', ['id' => $publicId]),
                'detail_url' => route('wholesale.order.show', ['id' => $publicId]),
                'redirect_url' => route('wholesale.order.show', ['id' => $publicId]),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function show(string $id)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $order = SalesOrder::query()
            ->with(['items.product.baseUnit', 'customer', 'user', 'deliveryOrders.items', 'receivablePayments.creator'])
            ->findOrFail($this->resolveId($id));

        $order->setAttribute('public_id', $this->publicId((int) $order->id));

        // Set public_id pada setiap Delivery Order agar link cetak di halaman detail valid.
        $order->deliveryOrders->each(function ($do) {
            $do->setAttribute('public_id', $this->publicId((int) $do->id));
        });

        return view('backend.perfume.wholesale.order.show', [
            'title' => __('perfume.text_wholesale_order_detail', ['no' => $order->order_no]),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_wholesale_orders'), 'url' => route('wholesale.orders')],
                ['name' => $order->order_no, 'url' => '#'],
            ],
            'order' => $order,
        ]);
    }

    public function invoice(string $id)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $order = SalesOrder::query()
            ->with(['items.product.baseUnit', 'customer', 'user', 'receivablePayments'])
            ->findOrFail($this->resolveId($id));

        return view('backend.perfume.wholesale.order.invoice', [
            'order' => $order,
            'company' => Config::getConfig('config_company') ?: 'SalimApps Perfume',
            'address' => Config::getConfig('config_address') ?: 'Kawasan Niaga Parfum Grosir, Jawa Timur',
            'phone' => Config::getConfig('config_phone') ?: '0812-3456-7890',
            'email' => Config::getConfig('config_email') ?: 'grosir@salimapps.com',
            'bankInfo' => Config::getConfig('config_bank_info') ?: 'BCA 1234567890 a.n Toko Salim Perfume',
        ]);
    }

    public function cancel(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $reason = trim((string) $request->input('reason', 'Pembatalan pesanan grosir'));
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $orderId = $this->resolveId((string) $request->input('order_id', ''));
        } catch (ModelNotFoundException) {
            return response()->json(['error' => __('perfume.error_invalid_order_id')], 422);
        }

        if ($reason === '') {
            return response()->json(['error' => __('perfume.error_cancel_reason_required')], 422);
        }

        try {
            $order = $this->wholesaleService->cancelWholesaleOrder($orderId, $reason, $userId);

            ActivityLog::record(
                'cancel_wholesale_order',
                'wholesale_order',
                "Pembatalan pesanan grosir #{$order->order_no}. Alasan: {$reason}",
                null,
                $order->toArray()
            );

            return response()->json([
                'success' => __('perfume.success_order_cancelled'),
                'order' => $order,
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
