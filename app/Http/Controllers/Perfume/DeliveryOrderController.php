<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\DeliveryOrder;
use App\Models\DocumentApproval;
use App\Models\SalesOrder;
use App\Services\DocumentApprovalService;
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

class DeliveryOrderController extends Controller
{
    public function __construct(
        private readonly WholesaleService $wholesaleService,
        private readonly LocationContext $locations,
        private readonly DocumentApprovalService $approvals,
    ) {
    }

    /**
     * Surat jalan hanya untuk pengiriman grosir dari gudang pusat.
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
     * Ubah ID mentah menjadi token terenkripsi (hashid) untuk URL.
     */
    private function publicId(int $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    /**
     * Dekode token URL kembali menjadi ID mentah; token tidak valid dianggap 404.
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

        return view('backend.perfume.wholesale.delivery.index', [
            'title' => __('perfume.text_delivery_orders_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_wholesale_orders'), 'url' => route('wholesale.orders')],
                ['name' => __('sidebar.text_delivery_orders'), 'url' => route('wholesale.delivery-orders')],
            ],
            'metrics' => $this->deliveryMetrics(),
        ]);
    }

    /**
     * Ringkasan surat jalan untuk kartu metrik di halaman daftar.
     */
    private function deliveryMetrics(): array
    {
        $base = DB::table('delivery_orders');

        $byStatus = (clone $base)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'total' => (int) (clone $base)->count(),
            'shipped' => (int) ($byStatus['shipped'] ?? 0),
            'delivered' => (int) ($byStatus['delivered'] ?? 0),
            'draft' => (int) ($byStatus['draft'] ?? 0),
            'cancelled' => (int) ($byStatus['cancelled'] ?? 0),
            'today' => (int) (clone $base)->whereDate('delivery_date', now()->toDateString())->count(),
        ];
    }

    public function getDeliveryOrders(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));
        $search = trim((string) $request->input('search.value', ''));
        $status = trim((string) $request->input('status', 'all'));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));

        $orderColumnIndex = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            0 => 'delivery_orders.id',
            1 => 'delivery_orders.do_no',
            2 => 'sales_orders.order_no',
            3 => 'delivery_orders.delivery_date',
            4 => 'delivery_orders.recipient_name',
            5 => 'delivery_orders.expedition',
            6 => 'delivery_orders.tracking_no',
            7 => 'delivery_orders.status',
        ];

        $sortColumn = $columns[$orderColumnIndex] ?? 'delivery_orders.id';

        $base = DB::table('delivery_orders')
            ->leftJoin('sales_orders', 'sales_orders.id', '=', 'delivery_orders.sales_order_id')
            ->leftJoin('customers', 'customers.customer_id', '=', 'sales_orders.customer_id');

        $totalRecords = (clone $base)->count();

        if ($status !== '' && $status !== 'all') {
            $base->where('delivery_orders.status', $status);
        }

        if ($this->isValidDateFilter($startDate)) {
            $base->whereDate('delivery_orders.delivery_date', '>=', $startDate);
        }

        if ($this->isValidDateFilter($endDate)) {
            $base->whereDate('delivery_orders.delivery_date', '<=', $endDate);
        }

        if ($search !== '') {
            $base->where(function ($q) use ($search): void {
                $q->where('delivery_orders.do_no', 'like', "%{$search}%")
                    ->orWhere('sales_orders.order_no', 'like', "%{$search}%")
                    ->orWhere('delivery_orders.recipient_name', 'like', "%{$search}%")
                    ->orWhere('delivery_orders.driver_name', 'like', "%{$search}%")
                    ->orWhere('delivery_orders.expedition', 'like', "%{$search}%")
                    ->orWhere('delivery_orders.tracking_no', 'like', "%{$search}%");
            });
        }

        $filteredCount = (clone $base)->count();

        $rows = $base->select([
            'delivery_orders.id',
            'delivery_orders.do_no',
            'delivery_orders.delivery_date',
            'delivery_orders.recipient_name',
            'delivery_orders.driver_name',
            'delivery_orders.vehicle_plate',
            'delivery_orders.expedition',
            'delivery_orders.tracking_no',
            'delivery_orders.status',
            'sales_orders.id as sales_order_id',
            'sales_orders.order_no',
        ])
            ->orderBy($sortColumn, $orderDir)
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $rows->map(function ($row): array {
            $salesOrderPublicId = $row->sales_order_id
                ? $this->publicId((int) $row->sales_order_id)
                : null;

            return [
                'id' => $row->id,
                'encrypted_id' => Crypt::encrypt($row->id),
                'do_no' => e($row->do_no),
                'order_no' => e((string) ($row->order_no ?? '-')),
                'order_url' => $salesOrderPublicId
                    ? route('wholesale.order.show', ['id' => $salesOrderPublicId])
                    : null,
                'delivery_date' => $row->delivery_date ? date('d/m/Y', strtotime((string) $row->delivery_date)) : '-',
                'recipient_name' => e((string) ($row->recipient_name ?? '-')),
                'expedition' => e((string) ($row->expedition ?: ($row->driver_name ? "Kurir: {$row->driver_name} ({$row->vehicle_plate})" : '-'))),
                'tracking_no' => e((string) ($row->tracking_no ?? '-')),
                'status' => $row->status,
                'print_url' => route('wholesale.delivery.print', ['id' => $this->publicId((int) $row->id)]),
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

    public function create(string $salesOrderId)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $order = SalesOrder::query()
            ->with(['items.product.baseUnit', 'customer'])
            ->findOrFail($this->resolveId($salesOrderId));

        $order->setAttribute('public_id', $this->publicId((int) $order->id));

        return view('backend.perfume.wholesale.delivery.form', [
            'title' => __('perfume.text_delivery_order_create_title', ['no' => $order->order_no]),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_wholesale_orders'), 'url' => route('wholesale.orders')],
                ['name' => __('perfume.text_delivery_order_breadcrumb', ['no' => $order->order_no]), 'url' => '#'],
            ],
            'order' => $order,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $salesOrderId = $this->resolveId((string) $request->input('sales_order_id', ''));
            $do = $this->wholesaleService->submitDeliveryOrder($salesOrderId, $request->all(), $userId);

            $this->approvals->register(DocumentApproval::TYPE_DELIVERY_ORDER, (int) $do->id, [
                'document_no' => $do->do_no,
                'location_id' => (int) $do->location_id,
                'document_date' => $do->delivery_date?->toDateString(),
                'total_qty' => (float) $do->items()->sum('quantity'),
                'status' => DocumentApproval::STATUS_PENDING,
                'requested_by' => $userId,
            ]);

            ActivityLog::record(
                'create_delivery_order',
                'delivery_order',
                "Mengajukan Surat Jalan #{$do->do_no} untuk pesanan #{$do->salesOrder?->order_no}",
                null,
                $do->toArray()
            );

            return response()->json([
                'success' => __('perfume.success_delivery_order_submitted'),
                'do_id' => $this->publicId((int) $do->id),
                'do_no' => $do->do_no,
                'print_url' => route('wholesale.delivery.print', ['id' => $this->publicId((int) $do->id)]),
                'redirect_url' => route('wholesale.delivery-orders'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function print(string $id)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $do = DeliveryOrder::query()
            ->with(['salesOrder.customer', 'items.product.baseUnit', 'creator'])
            ->findOrFail($this->resolveId($id));

        $do->setAttribute('public_id', $this->publicId((int) $do->id));

        return view('backend.perfume.wholesale.delivery.print', [
            'do' => $do,
            'order' => $do->salesOrder,
            'company' => Config::getConfig('config_company') ?: 'SalimApps Perfume',
            'address' => Config::getConfig('config_address') ?: 'Kawasan Niaga Parfum Grosir, Jawa Timur',
            'phone' => Config::getConfig('config_phone') ?: '0812-3456-7890',
        ]);
    }
}
