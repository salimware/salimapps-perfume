<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\DocumentApproval;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\DocumentApprovalService;
use App\Services\LocationContext;
use App\Services\PurchasingService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class GoodsReceiptController extends Controller
{
    public function __construct(
        private readonly PurchasingService $purchasingService,
        private readonly LocationContext $locations,
        private readonly DocumentApprovalService $approvals,
    ) {}

    public function index(): View
    {
        return view('backend.perfume.purchasing.grn.index', [
            'title' => __('perfume.text_grn_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_goods_receipts'), 'url' => route('purchasing.receipts')],
            ],
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function getReceipts(Request $request): JsonResponse
    {
        $status = $request->input('status', 'all');
        $paymentStatus = $request->input('payment_status', 'all');
        $search = trim((string) $request->input('search.value', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));

        $query = GoodsReceipt::query()
            ->join('suppliers', 'goods_receipts.supplier_id', '=', 'suppliers.id')
            ->leftJoin('purchase_orders', 'goods_receipts.purchase_order_id', '=', 'purchase_orders.id')
            ->select([
                'goods_receipts.*',
                'suppliers.name as supplier_name',
                'purchase_orders.po_no',
            ]);

        $this->locations->scope($query, 'goods_receipts.location_id');

        if ($status !== 'all' && $status !== '') {
            $query->where('goods_receipts.status', $status);
        }

        if ($paymentStatus !== 'all' && $paymentStatus !== '') {
            $query->where('goods_receipts.payment_status', $paymentStatus);
        }

        if ($this->isValidDateFilter($startDate)) {
            $query->whereDate('goods_receipts.receipt_date', '>=', $startDate);
        }

        if ($this->isValidDateFilter($endDate)) {
            $query->whereDate('goods_receipts.receipt_date', '<=', $endDate);
        }

        $recordsTotal = (clone $query)->count();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('goods_receipts.grn_no', 'like', "%{$search}%")
                    ->orWhere('suppliers.name', 'like', "%{$search}%")
                    ->orWhere('purchase_orders.po_no', 'like', "%{$search}%")
                    ->orWhere('goods_receipts.supplier_delivery_note', 'like', "%{$search}%")
                    ->orWhere('goods_receipts.supplier_invoice_no', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        $rows = $query->orderBy('goods_receipts.id', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        $data = [];
        foreach ($rows as $row) {
            $rem = max(0.0, (float) $row->invoice_amount - (float) $row->paid_amount);
            $data[] = [
                'id' => $row->id,
                'grn_no' => $row->grn_no,
                'po_no' => $row->po_no ?: '-',
                'receipt_date' => $row->receipt_date ? $row->receipt_date->format('d/m/Y') : '-',
                'supplier_name' => $row->supplier_name,
                'supplier_delivery_note' => $row->supplier_delivery_note ?: '-',
                'due_date' => $row->due_date ? $row->due_date->format('d/m/Y') : '-',
                'invoice_amount' => 'Rp ' . number_format((float) $row->invoice_amount, 0, ',', '.'),
                'remaining' => 'Rp ' . number_format($rem, 0, ',', '.'),
                'payment_status' => $row->payment_status,
                'status' => $row->status,
                'detail_url' => route('purchasing.receipt.show', ['id' => $this->publicId((int) $row->id)]),
                'print_url' => route('purchasing.receipt.print', ['id' => $this->publicId((int) $row->id)]),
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
        $today = Carbon::today();

        $base = GoodsReceipt::query();
        $this->locations->scope($base);

        // Hanya GRN yang sudah disetujui yang dihitung sebagai penerimaan,
        // piutang, dan nilai invoice. Dokumen pending/rejected belum
        // mengubah stok maupun hutang supplier.
        $received = (clone $base)->where('status', GoodsReceipt::STATUS_RECEIVED);

        $totalDebt = (float) (clone $received)
            ->whereIn('payment_status', [GoodsReceipt::PAYMENT_UNPAID, GoodsReceipt::PAYMENT_PARTIAL])
            ->selectRaw('SUM(invoice_amount - paid_amount) as total')
            ->value('total') ?? 0.0;

        $overdueQuery = (clone $received)
            ->whereIn('payment_status', [GoodsReceipt::PAYMENT_UNPAID, GoodsReceipt::PAYMENT_PARTIAL])
            ->whereNotNull('due_date')
            ->where('due_date', '<', $today);

        return [
            'total_receipts' => (clone $received)->count(),
            'total_invoice_amount' => (float) (clone $received)->sum('invoice_amount'),
            'total_payables' => $totalDebt,
            'overdue_count' => (clone $overdueQuery)->count(),
            'overdue_amount' => (float) (clone $overdueQuery)->selectRaw('SUM(invoice_amount - paid_amount) as total')->value('total') ?? 0.0,
        ];
    }

    public function showForm(?int $purchaseOrderId = null): View|RedirectResponse
    {
        // Guard gudang: penerimaan barang hanya untuk user gudang/global (bukan outlet).
        try {
            $this->locations->assertWarehouseAccess();
        } catch (RuntimeException $e) {
            return redirect()->route('purchasing.receipts')->with('error', $e->getMessage());
        }

        $suppliers = Supplier::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'supplier_code', 'name', 'payment_terms_days', 'phone', 'address']);

        $products = Product::query()
            ->with(['baseUnit', 'productUnits.unit'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'product_code', 'name', 'cost_price', 'stock_quantity', 'base_unit_id']);

        $sourcePo = null;
        if ($purchaseOrderId) {
            $sourcePo = PurchaseOrder::with(['supplier', 'items.product', 'items.unit'])->find($purchaseOrderId);
        }

        $purchaseOrders = PurchaseOrder::query()
            ->with(['supplier', 'items.product', 'items.unit'])
            ->whereIn('status', [PurchaseOrder::STATUS_SUBMITTED, PurchaseOrder::STATUS_PARTIAL])
            ->orderByDesc('po_date')
            ->orderByDesc('id')
            ->get()
            ->filter(fn (PurchaseOrder $po): bool => $po->items->contains(
                fn ($item): bool => (float) $item->received_quantity < (float) $item->quantity
            ))
            ->values();

        return view('backend.perfume.purchasing.grn.form', [
            'title' => __('perfume.text_add_grn'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_goods_receipts'), 'url' => route('purchasing.receipts')],
                ['name' => __('perfume.text_add_grn'), 'url' => '#'],
            ],
            'suppliers' => $suppliers,
            'products' => $products,
            'sourcePo' => $sourcePo,
            'purchaseOrders' => $purchaseOrders,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            if (!$request->filled('purchase_order_id')) {
                throw new \RuntimeException('Pilih Purchase Order terlebih dahulu sebelum membuat GRN.');
            }

            $payload = $request->except(['paid_amount', 'payment_method', 'payment_reference']);
            $grn = $this->purchasingService->submitGoodsReceipt($payload, $userId);

            $this->approvals->register(DocumentApproval::TYPE_GOODS_RECEIPT, (int) $grn->id, [
                'document_no' => $grn->grn_no,
                'location_id' => (int) $grn->location_id,
                'document_date' => $grn->receipt_date?->toDateString(),
                'total_amount' => (float) $grn->invoice_amount,
                'total_qty' => (float) $grn->items()->sum('base_quantity'),
                'status' => DocumentApproval::STATUS_PENDING,
                'requested_by' => $userId,
            ]);

            ActivityLog::record(
                'create',
                'goods_receipt',
                "Mengajukan GRN #{$grn->grn_no} dari {$grn->supplier->name} senilai Rp " . number_format((float) $grn->invoice_amount, 0, ',', '.')
            );

            return response()->json([
                'success' => __('perfume.success_grn_submitted'),
                'grn_id' => $grn->id,
                'grn_no' => $grn->grn_no,
                'print_url' => route('purchasing.receipt.print', ['id' => $this->publicId((int) $grn->id)]),
                'redirect_url' => route('purchasing.receipts'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    private function publicId(int $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    private function resolveId(string $token): int
    {
        if ($token === '') {
            throw (new ModelNotFoundException())->setModel(GoodsReceipt::class);
        }

        try {
            $plainId = Crypt::decryptString(urldecode($token));
        } catch (Throwable) {
            throw (new ModelNotFoundException())->setModel(GoodsReceipt::class);
        }

        if (!ctype_digit($plainId) || (int) $plainId < 1) {
            throw (new ModelNotFoundException())->setModel(GoodsReceipt::class);
        }

        return (int) $plainId;
    }

    public function show(string $id): View|RedirectResponse
    {
        $grn = GoodsReceipt::with(['supplier', 'purchaseOrder', 'items.product', 'items.unit', 'payablePayments.creator', 'receiver'])->findOrFail($this->resolveId($id));

        try {
            $this->locations->assertLocationAccess($grn->location_id);
        } catch (RuntimeException $e) {
            return redirect()->route('purchasing.receipts')->with('error', $e->getMessage());
        }

        return view('backend.perfume.purchasing.grn.show', [
            'title' => "Rincian Bukti Penerimaan Barang #{$grn->grn_no}",
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_goods_receipts'), 'url' => route('purchasing.receipts')],
                ['name' => $grn->grn_no, 'url' => '#'],
            ],
            'grn' => $grn,
            'publicId' => $this->publicId((int) $grn->id),
        ]);
    }

    public function print(string $id): View|RedirectResponse
    {
        $grn = GoodsReceipt::with(['supplier', 'purchaseOrder', 'items.product', 'items.unit', 'receiver'])->findOrFail($this->resolveId($id));

        try {
            $this->locations->assertLocationAccess($grn->location_id);
        } catch (RuntimeException $e) {
            return redirect()->route('purchasing.receipts')->with('error', $e->getMessage());
        }

        $company = Config::getConfig('web_name') ?: 'Salim Perfume Official';
        $address = Config::getConfig('address') ?: 'Pusat Grosir & Retail Parfum';
        $phone = Config::getConfig('phone') ?: '0812-3456-7890';

        return view('backend.perfume.purchasing.grn.print', [
            'grn' => $grn,
            'company' => $company,
            'address' => $address,
            'phone' => $phone,
        ]);
    }

    public function cancel(Request $request): JsonResponse
    {
        $grnId = (int) $request->input('grn_id');
        $reason = trim((string) $request->input('reason', 'Pembatalan barang masuk'));
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $grn = $this->purchasingService->cancelGoodsReceipt($grnId, $reason, $userId);

            // Jika GRN masih menunggu approval, tutup juga inbox-nya agar tidak
            // ada dokumen pending yang tidak bisa diproses lagi.
            $pending = DocumentApproval::query()
                ->where('document_type', DocumentApproval::TYPE_GOODS_RECEIPT)
                ->where('document_id', (int) $grn->id)
                ->where('status', DocumentApproval::STATUS_PENDING)
                ->exists();

            if ($pending) {
                $this->approvals->syncStatus(
                    DocumentApproval::TYPE_GOODS_RECEIPT,
                    (int) $grn->id,
                    DocumentApproval::STATUS_REJECTED,
                    $userId,
                    "Dibatalkan dari menu GRN: {$reason}"
                );
            }

            ActivityLog::record(
                'cancel',
                'goods_receipt',
                "Membatalkan GRN #{$grn->grn_no} - Stok dikembalikan: {$reason}"
            );

            return response()->json([
                'success' => __('perfume.success_grn_cancelled'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
