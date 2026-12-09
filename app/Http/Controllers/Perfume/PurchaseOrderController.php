<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\DocumentApproval;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\DocumentApprovalService;
use App\Services\LocationContext;
use App\Services\PurchasingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PurchaseOrderController extends Controller
{
    public function __construct(
        private readonly PurchasingService $purchasingService,
        private readonly LocationContext $locations,
        private readonly DocumentApprovalService $approvals,
    ) {}

    public function index(): View
    {
        return view('backend.perfume.purchasing.po.index', [
            'title' => __('perfume.text_po_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_purchase_orders'), 'url' => route('purchasing.orders')],
            ],
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function getOrders(Request $request): JsonResponse
    {
        $status = $request->input('status', 'all');
        $search = trim((string) $request->input('search.value', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));

        $query = PurchaseOrder::query()
            ->join('suppliers', 'purchase_orders.supplier_id', '=', 'suppliers.id')
            ->select([
                'purchase_orders.*',
                'suppliers.name as supplier_name',
                'suppliers.phone as supplier_phone',
            ]);

        $this->locations->scope($query, 'purchase_orders.location_id');

        if ($status !== 'all' && $status !== '') {
            $query->where('purchase_orders.status', $status);
        }

        if ($this->isValidDateFilter($startDate)) {
            $query->whereDate('purchase_orders.po_date', '>=', $startDate);
        }

        if ($this->isValidDateFilter($endDate)) {
            $query->whereDate('purchase_orders.po_date', '<=', $endDate);
        }

        $recordsTotal = (clone $query)->count();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('purchase_orders.po_no', 'like', "%{$search}%")
                    ->orWhere('suppliers.name', 'like', "%{$search}%")
                    ->orWhere('purchase_orders.notes', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        $rows = $query->orderBy('purchase_orders.id', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        $data = [];
        foreach ($rows as $row) {
            $publicId = $this->publicId((int) $row->id);
            $data[] = [
                'id' => $row->id,
                'po_no' => $row->po_no,
                'po_date' => $row->po_date ? $row->po_date->format('d/m/Y') : '-',
                'expected_delivery_date' => $row->expected_delivery_date ? $row->expected_delivery_date->format('d/m/Y') : '-',
                'supplier_name' => $row->supplier_name,
                'grand_total' => 'Rp ' . number_format((float) $row->grand_total, 0, ',', '.'),
                'status' => $row->status,
                'detail_url' => route('purchasing.order.show', ['id' => $publicId]),
                'print_url' => route('purchasing.order.print', ['id' => $publicId]),
                'receive_url' => route('purchasing.receipt.add', ['purchaseOrderId' => $row->id]),
                'can_edit' => $row->status === PurchaseOrder::STATUS_SUBMITTED,
                'edit_url' => route('purchasing.order.edit', ['id' => $publicId]),
            ];
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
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
        return response()->json($this->calculateMetrics());
    }

    private function calculateMetrics(): array
    {
        $base = PurchaseOrder::query();
        $this->locations->scope($base);

        return [
            'total_po' => (clone $base)->count(),
            'total_amount' => (float) (clone $base)->where('status', '!=', PurchaseOrder::STATUS_CANCELLED)->sum('grand_total'),
            'submitted_count' => (clone $base)->where('status', PurchaseOrder::STATUS_SUBMITTED)->count(),
            'received_count' => (clone $base)->where('status', PurchaseOrder::STATUS_RECEIVED)->count(),
        ];
    }

    public function showForm(?string $id = null): View|RedirectResponse
    {
        // Guard gudang: form PO hanya untuk user gudang/global (bukan outlet).
        try {
            $warehouseId = $this->locations->assertWarehouseAccess();
        } catch (RuntimeException $e) {
            return redirect()->route('purchasing.orders')->with('error', $e->getMessage());
        }

        $po = null;
        $publicId = null;
        if ($id !== null) {
            $po = PurchaseOrder::with(['items.product', 'items.unit'])->findOrFail($this->resolveId($id));
            if (!in_array($po->status, [PurchaseOrder::STATUS_SUBMITTED, PurchaseOrder::STATUS_PENDING], true) || $po->goodsReceipts()->exists()) {
                return redirect()
                    ->route('purchasing.order.show', ['id' => $this->publicId((int) $po->id)])
                    ->with('error', 'Purchase order yang sudah diproses tidak dapat diedit.');
            }
            $publicId = $this->publicId((int) $po->id);
        }

        $suppliers = Supplier::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'supplier_code', 'name', 'category', 'payment_terms_days', 'phone', 'address']);

        $products = Product::query()
            ->with(['baseUnit', 'productUnits.unit'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'product_code', 'name', 'type', 'cost_price', 'stock_quantity', 'min_stock_alert', 'base_unit_id']);

        $warehouses = \App\Models\Location::query()->active()->warehouses()->orderBy('name')->get(['id', 'code', 'name']);

        return view('backend.perfume.purchasing.po.form', [
            'title' => $po ? 'Edit Purchase Order' : __('perfume.text_add_po'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_purchase_orders'), 'url' => route('purchasing.orders')],
                ['name' => $po?->po_no ?? __('perfume.text_add_po'), 'url' => $po ? route('purchasing.order.show', ['id' => $publicId]) : '#'],
                ...($po ? [['name' => 'Edit Purchase Order', 'url' => '#']] : []),
            ],
            'suppliers' => $suppliers,
            'products' => $products,
            'po' => $po,
            'publicId' => $publicId,
            'warehouses' => $warehouses,
            'warehouseId' => $warehouseId,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $po = PurchaseOrder::query()->findOrFail($this->resolveId($id));
            $updated = $this->purchasingService->updatePurchaseOrder($po, $request->all());

            $this->approvals->register(DocumentApproval::TYPE_PURCHASE_ORDER, (int) $updated->id, [
                'document_no' => $updated->po_no,
                'location_id' => (int) $updated->location_id,
                'document_date' => $updated->po_date?->toDateString(),
                'total_amount' => (float) $updated->grand_total,
                'total_qty' => (float) $updated->items()->sum('quantity'),
            ]);

            $publicId = $this->publicId((int) $updated->id);

            return response()->json([
                'success' => 'Purchase order berhasil diperbarui.',
                'po_no' => $updated->po_no,
                'redirect_url' => route('purchasing.order.show', ['id' => $publicId]),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function save(Request $request): JsonResponse
    {
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $po = $this->purchasingService->submitPurchaseOrderForApproval($request->all(), $userId);

            $this->approvals->register(DocumentApproval::TYPE_PURCHASE_ORDER, (int) $po->id, [
                'document_no' => $po->po_no,
                'location_id' => (int) $po->location_id,
                'document_date' => $po->po_date?->toDateString(),
                'total_amount' => (float) $po->grand_total,
                'total_qty' => (float) $po->items()->sum('quantity'),
                'status' => DocumentApproval::STATUS_PENDING,
                'requested_by' => $userId,
            ]);

            ActivityLog::record(
                'create',
                'purchase_order',
                "Mengajukan PO Baru #{$po->po_no} kepada supplier {$po->supplier->name} senilai Rp " . number_format((float) $po->grand_total, 0, ',', '.')
            );

            return response()->json([
                'success' => __('perfume.success_po_submitted'),
                'po_id' => $po->id,
                'po_no' => $po->po_no,
                'print_url' => route('purchasing.order.print', ['id' => $this->publicId((int) $po->id)]),
                'redirect_url' => route('purchasing.orders'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    private function publicId(int $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    private function resolveId(?string $token): int
    {
        if ($token === null || $token === '') {
            throw (new ModelNotFoundException())->setModel(PurchaseOrder::class);
        }

        try {
            $plainId = Crypt::decryptString(urldecode($token));
        } catch (Throwable) {
            throw (new ModelNotFoundException())->setModel(PurchaseOrder::class);
        }

        if (!ctype_digit($plainId) || (int) $plainId < 1) {
            throw (new ModelNotFoundException())->setModel(PurchaseOrder::class);
        }

        return (int) $plainId;
    }

    public function show(string $id): View|RedirectResponse
    {
        $po = PurchaseOrder::with(['supplier', 'items.product', 'items.unit', 'goodsReceipts.items', 'creator'])->findOrFail($this->resolveId($id));

        try {
            $this->locations->assertLocationAccess($po->location_id);
        } catch (RuntimeException $e) {
            return redirect()->route('purchasing.orders')->with('error', $e->getMessage());
        }

        $publicId = $this->publicId((int) $po->id);

        return view('backend.perfume.purchasing.po.show', [
            'title' => "Rincian Purchase Order #{$po->po_no}",
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_purchase_orders'), 'url' => route('purchasing.orders')],
                ['name' => $po->po_no, 'url' => '#'],
            ],
            'po' => $po,
            'publicId' => $publicId,
        ]);
    }

    public function print(string $id): View|RedirectResponse
    {
        $po = PurchaseOrder::with(['supplier', 'items.product', 'items.unit', 'creator'])->findOrFail($this->resolveId($id));

        try {
            $this->locations->assertLocationAccess($po->location_id);
        } catch (RuntimeException $e) {
            return redirect()->route('purchasing.orders')->with('error', $e->getMessage());
        }

        $company = Config::getConfig('web_name') ?: 'Salim Perfume Official';
        $address = Config::getConfig('address') ?: 'Pusat Grosir & Retail Parfum';
        $phone = Config::getConfig('phone') ?: '0812-3456-7890';
        $email = Config::getConfig('email') ?: 'purchasing@salimapps.test';

        return view('backend.perfume.purchasing.po.print', [
            'po' => $po,
            'company' => $company,
            'address' => $address,
            'phone' => $phone,
            'email' => $email,
        ]);
    }

    public function cancel(Request $request): JsonResponse
    {
        $poId = (int) $request->input('po_id');
        $reason = trim((string) $request->input('reason', 'Pembatalan pesanan'));
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $po = $this->purchasingService->cancelPurchaseOrder($poId, $reason, $userId);

            $pending = DocumentApproval::query()
                ->where('document_type', DocumentApproval::TYPE_PURCHASE_ORDER)
                ->where('document_id', (int) $po->id)
                ->where('status', DocumentApproval::STATUS_PENDING)
                ->exists();

            if ($pending) {
                $this->approvals->syncStatus(
                    DocumentApproval::TYPE_PURCHASE_ORDER,
                    (int) $po->id,
                    DocumentApproval::STATUS_REJECTED,
                    $userId,
                    "Dibatalkan dari menu PO: {$reason}"
                );
            }

            ActivityLog::record(
                'cancel',
                'purchase_order',
                "Membatalkan PO #{$po->po_no} - Alasan: {$reason}"
            );

            return response()->json([
                'success' => __('perfume.success_po_cancelled'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function getLowStockSuggestions(): JsonResponse
    {
        try {
            $products = $this->purchasingService->getLowStockSuggestions();
        } catch (RuntimeException $e) {
            // Outlet tidak boleh melihat saran restock gudang; kembalikan daftar kosong
            // agar UI tetap stabil (bukan halaman error 500).
            return response()->json(['products' => [], 'message' => $e->getMessage()]);
        }

        return response()->json(['products' => $products]);
    }
}
