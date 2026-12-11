<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Helpers\Menu;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CustomerSegment;
use App\Models\InterEntityPayment;
use App\Models\InternalSaleDraft;
use App\Models\InternalSaleDraftItem;
use App\Models\Location;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Services\InterEntitySettlementService;
use App\Services\InternalSaleService;
use App\Services\LocationContext;
use App\Services\PricingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class InternalSaleController extends Controller
{
    public function __construct(
        private readonly InternalSaleService $internalSales,
        private readonly LocationContext $locations,
        private readonly PricingService $pricing,
    ) {
    }

    /**
     * Jalur tulis penjualan internal (terbit, pelunasan, batal) hanya untuk gudang.
     *
     * Middleware permission sudah memisahkan route baca vs tulis; guard ini adalah
     * lapis kedua agar outlet tidak pernah bisa menerbitkan/mengubah dokumen
     * meskipun permission-nya salah dikonfigurasi.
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

    public function index()
    {
        $isOutletUser = $this->locations->isOutletUser();

        return view('backend.perfume.multi_entity.internal_sales.index', [
            'title' => __('perfume.text_internal_sales'),
            'subtitle' => $isOutletUser
                ? __('perfume.text_internal_sales_list_outlet')
                : __('perfume.text_internal_sales_list'),
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_internal_sales')),
            'metrics' => $this->metrics(),
            'outlets' => Location::query()->active()->outlets()->orderBy('name')->get(),
            'warehouses' => Location::query()->active()->warehouses()->orderBy('name')->get(),
            'isOutletUser' => $isOutletUser,
        ]);
    }

    public function getSales(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('search.value', ''));
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));
        $outletId = $request->filled('outlet_id') ? (int) $request->input('outlet_id') : null;
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));

        $base = SalesOrder::query()->where('order_type', SalesOrder::TYPE_INTERNAL_SALE);

        $user = $this->locations->user();
        if ($this->locations->isOutletUser() && $user) {
            $base->whereIn('buyer_location_id', $this->locations->accessibleLocationIds());
        } else {
            $this->locations->scope($base);
        }

        $total = (clone $base)->count();

        $query = (clone $base)
            ->with(['buyerLocation', 'location', 'stockTransfer'])
            ->when($outletId, fn ($q) => $q->where('buyer_location_id', $outletId))
            ->when($this->isValidDateFilter($startDate), fn ($q) => $q->whereDate('order_date', '>=', $startDate))
            ->when($this->isValidDateFilter($endDate), fn ($q) => $q->whereDate('order_date', '<=', $endDate))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($w) use ($search): void {
                    $w->where('order_no', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('tax_invoice_no', 'like', "%{$search}%");
                });
            });

        $filtered = (clone $query)->count();

        $rows = $query->orderByDesc('order_date')->orderByDesc('id')
            ->offset($start)->limit($length)->get();

        $canViewTransfers = Menu::hasPermission('menu-stock-transfers') || Menu::hasPermission('menu-inventory');

        $data = $rows->map(function (SalesOrder $order) use ($canViewTransfers): array {
            $statusBadge = $order->status === SalesOrder::STATUS_VOID
                ? '<span class="badge badge-danger">Dibatalkan</span>'
                : '<span class="badge badge-success">' . e(ucfirst((string) $order->status)) . '</span>';

            $settlementBadge = $order->settlement_status === SalesOrder::SETTLEMENT_PAID
                ? '<span class="badge badge-success">Lunas / Kliring</span>'
                : '<span class="badge badge-warning">Belum Lunas<br><small>Rp ' . number_format(max(0.0, (float) $order->grand_total - (float) $order->paid_amount), 0, ',', '.') . '</small></span>';

            $transfer = $order->stockTransfer->first();

            return [
                'id' => (int) $order->id,
                'primary_key' => Crypt::encryptString((string) $order->id),
                'order_no' => e((string) $order->order_no),
                'order_date' => $order->order_date?->format('d M Y') ?? '-',
                'warehouse' => e((string) ($order->location?->name ?? '-')),
                'outlet' => e((string) ($order->buyerLocation?->name ?? $order->customer_name)),
                'tax_invoice_no' => e((string) ($order->tax_invoice_no ?? '-')),
                'tax_rate' => number_format((float) $order->tax_rate, 2, ',', '.') . '%',
                'grand_total' => number_format((float) $order->grand_total, 0, ',', '.'),
                'settlement_badge' => $settlementBadge,
                'status_badge' => $statusBadge,
                'is_void' => $order->status === SalesOrder::STATUS_VOID,
                'invoice_url' => route('internal-sales.invoice', ['primary_key' => Crypt::encryptString((string) $order->id)]),
                'stock_transfer_no' => e((string) ($transfer?->transfer_no ?? '-')),
                'stock_transfer_url' => ($canViewTransfers && $transfer)
                    ? route('stock-transfers.show', ['primary_key' => Crypt::encryptString((string) $transfer->id)])
                    : null,
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function showForm(Request $request)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $warehouseId = $this->locations->isOutletUser()
            ? Location::defaultWarehouseId()
            : $this->locations->locationId();

        return view('backend.perfume.multi_entity.internal_sales.form', [
            'title' => __('perfume.text_internal_sales'),
            'subtitle' => __('perfume.text_internal_sale_add'),
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_internal_sale_add')),
            'warehouse' => Location::query()->find($warehouseId),
            'outlets' => Location::query()->active()->outlets()->orderBy('name')->get(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')
                ->get(['id', 'product_code', 'name', 'cost_price', 'retail_price', 'type']),
            'typeLabels' => [
                'fragrance_oil' => __('perfume.type_fragrance_oil'),
                'solvent' => __('perfume.type_solvent'),
                'bottle' => __('perfume.type_bottle'),
                'accessory' => __('perfume.type_accessory'),
                'finished_perfume' => __('perfume.type_finished_perfume'),
            ],
            'taxRate' => (float) (Location::query()->find($warehouseId)?->default_tax_rate ?? 0),
            'draft' => $this->draftPayload(
                InternalSaleDraft::query()->with('items')->where('user_id', (int) (auth()->id() ?? 0))->first()
            ),
        ]);
    }

    /**
     * Harga internal per outlet (HPP / price list segmen internal).
     */
    public function prices(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $outletId = (int) $request->input('buyer_location_id', 0);
        $segmentId = CustomerSegment::idForType(CustomerSegment::TYPE_INTERNAL_OUTLET);

        if ($outletId <= 0 || !Location::query()->whereKey($outletId)->where('type', Location::TYPE_OUTLET)->exists()) {
            return response()->json(['error' => 'Outlet tidak valid.'], 422);
        }

        $items = [];
        foreach (Product::query()->where('is_active', true)->get() as $product) {
            $resolved = $this->pricing->resolveWithSource($product, $segmentId, $outletId, 1);
            $items[] = [
                'product_id' => (int) $product->id,
                'unit_price' => round((float) $resolved['price'], 2),
                'source' => $resolved['source'],
            ];
        }

        return response()->json(['items' => $items]);
    }

    /**
     * Ambil draft/keranjang temporer penjualan internal milik user saat ini.
     */
    public function draft(): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        return response()->json($this->draftPayload(
            InternalSaleDraft::query()->with('items')->where('user_id', (int) (auth()->id() ?? 0))->first()
        ));
    }

    /**
     * Simpan (upsert) draft/keranjang temporer. Seluruh state form dikirim ulang
     * sehingga refresh halaman dapat memulihkan transaksi yang belum selesai.
     */
    public function saveDraft(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $userId = (int) (auth()->id() ?? 0);
        if ($userId <= 0) {
            return response()->json(['error' => 'Sesi pengguna tidak valid.'], 401);
        }

        $draft = InternalSaleDraft::query()->firstOrNew(['user_id' => $userId]);
        $draft->buyer_location_id = $request->filled('buyer_location_id') ? (int) $request->input('buyer_location_id') : null;
        $draft->settlement_status = (string) $request->input('settlement_status', SalesOrder::SETTLEMENT_PAID);
        $draft->discount_amount = max(0.0, (float) $request->input('discount_amount', 0));
        $draft->tax_rate = max(0.0, (float) $request->input('tax_rate', 0));
        $draft->shipping_cost = max(0.0, (float) $request->input('shipping_cost', 0));
        $draft->notes = $request->input('notes') ?: null;
        $draft->fulfill = (bool) $request->input('fulfill', 1);
        $draft->save();

        $draft->items()->delete();
        foreach ($this->parseDraftItems($request) as $item) {
            $draft->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
            ]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Hapus draft/keranjang temporer user saat ini (mis. saat tombol reset draft).
     */
    public function clearDraft(): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        InternalSaleDraft::query()->where('user_id', (int) (auth()->id() ?? 0))->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Parse item dari field flat yang dikirim form (product_id[], quantity[], unit_price[]).
     *
     * @return list<array{product_id:int, quantity:float, unit_price:float|null}>
     */
    private function parseItems(Request $request): array
    {
        $items = [];
        $productIds = (array) $request->input('product_id', []);
        $quantities = (array) $request->input('quantity', []);
        $unitPrices = (array) $request->input('unit_price', []);

        foreach ($productIds as $idx => $productId) {
            $productId = (int) $productId;
            $qty = (float) ($quantities[$idx] ?? 0);
            if ($productId <= 0 || $qty <= 0) {
                continue;
            }
            $items[] = [
                'product_id' => $productId,
                'quantity' => $qty,
                'unit_price' => isset($unitPrices[$idx]) && is_numeric($unitPrices[$idx]) ? (float) $unitPrices[$idx] : null,
            ];
        }

        return $items;
    }

    /**
     * Parse item draft dari array bersarang items[][product_id|quantity|unit_price].
     *
     * @return list<array{product_id:int, quantity:float, unit_price:float}>
     */
    private function parseDraftItems(Request $request): array
    {
        $items = [];
        foreach ((array) $request->input('items', []) as $line) {
            if (!is_array($line)) {
                continue;
            }
            $productId = (int) ($line['product_id'] ?? 0);
            $qty = round((float) ($line['quantity'] ?? 0), 4);
            if ($productId <= 0 || $qty <= 0) {
                continue;
            }
            $items[] = [
                'product_id' => $productId,
                'quantity' => $qty,
                'unit_price' => max(0.0, (float) ($line['unit_price'] ?? 0)),
            ];
        }

        return $items;
    }

    /**
     * Bentuk payload draft untuk dikirim ke view / client.
     *
     * @return array{exists:bool, buyer_location_id:int|null, settlement_status:string,
     *               discount_amount:float, tax_rate:float, shipping_cost:float,
     *               notes:string|null, fulfill:bool, items:list<array{product_id:int, quantity:float, unit_price:float}>}
     */
    private function draftPayload(?InternalSaleDraft $draft): array
    {
        if (!$draft) {
            return [
                'exists' => false,
                'buyer_location_id' => null,
                'settlement_status' => SalesOrder::SETTLEMENT_PAID,
                'discount_amount' => 0.0,
                'tax_rate' => 0.0,
                'shipping_cost' => 0.0,
                'notes' => null,
                'fulfill' => true,
                'items' => [],
            ];
        }

        return [
            'exists' => true,
            'buyer_location_id' => $draft->buyer_location_id,
            'settlement_status' => (string) $draft->settlement_status,
            'discount_amount' => (float) $draft->discount_amount,
            'tax_rate' => (float) $draft->tax_rate,
            'shipping_cost' => (float) $draft->shipping_cost,
            'notes' => $draft->notes,
            'fulfill' => (bool) $draft->fulfill,
            'items' => $draft->items->map(fn (InternalSaleDraftItem $item): array => [
                'product_id' => (int) $item->product_id,
                'quantity' => (float) $item->quantity,
                'unit_price' => (float) $item->unit_price,
            ])->values()->all(),
        ];
    }

    public function save(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $json = ['error' => []];

        $outletId = (int) $request->input('buyer_location_id', 0);
        if ($outletId <= 0) {
            $json['error']['buyer_location_id'] = 'Outlet tujuan wajib dipilih.';
        }

        $items = $this->parseItems($request);

        if ($items === []) {
            $json['error']['items'] = 'Minimal satu item produk dengan kuantitas valid wajib diisi.';
        }

        if ($json['error'] === []) {
            try {
                $order = $this->internalSales->create([
                    'buyer_location_id' => $outletId,
                    'location_id' => $this->locations->isOutletUser() ? null : $this->locations->locationId(),
                    'items' => $items,
                    'discount_amount' => (float) $request->input('discount_amount', 0),
                    'shipping_cost' => (float) $request->input('shipping_cost', 0),
                    'tax_rate' => (float) $request->input('tax_rate', 0),
                    'tax_mode' => (float) $request->input('tax_rate', 0) > 0 ? SalesOrder::TAX_MODE_TAX : SalesOrder::TAX_MODE_NON_TAX,
                    'settlement_status' => (string) $request->input('settlement_status', SalesOrder::SETTLEMENT_PAID),
                    'notes' => $request->input('notes'),
                    'fulfill' => (bool) $request->input('fulfill', 1),
                ], (int) (auth()->id() ?? 0) ?: null);

                // Draft/keranjang temporer sudah diterbitkan: bersihkan agar tidak
                // dipulihkan kembali saat halaman entry dibuka.
                InternalSaleDraft::query()->where('user_id', (int) (auth()->id() ?? 0))->delete();

                ActivityLog::record('create', 'internal_sale', "Menerbitkan penjualan internal {$order->order_no}", null, $order->toArray());

                $json['success'] = __('perfume.success_save');
                $json['redirect'] = route('internal-sales.invoice', ['primary_key' => Crypt::encryptString((string) $order->id)]);
            } catch (\Throwable $e) {
                $json['error']['general'] = $e->getMessage();
            }
        }

        return response()->json($json);
    }

    public function invoice(Request $request)
    {
        try {
            $order = $this->resolveOrder($request);
        } catch (ModelNotFoundException) {
            return redirect()->route('internal-sales')->with('error', 'Faktur penjualan internal tidak ditemukan.');
        } catch (Throwable $e) {
            // Token tidak valid atau faktur milik entitas lain: jangan bocorkan detail.
            return redirect()->route('internal-sales')->with('error', 'Anda tidak memiliki akses ke dokumen ini.');
        }

        return view('backend.perfume.multi_entity.internal_sales.invoice', [
            'title' => __('perfume.text_internal_sale_invoice'),
            'subtitle' => 'Faktur Penjualan Internal ' . $order->order_no,
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_internal_sale_invoice')),
            'order' => $order,
            'isOutletUser' => $this->locations->isOutletUser(),
            'canViewTransfers' => Menu::hasPermission('menu-stock-transfers') || Menu::hasPermission('menu-inventory'),
            'payments' => $order->interEntityPayments()
                ->with(['receiver', 'payer', 'creator'])
                ->orderByDesc('payment_date')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function pay(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        try {
            $order = $this->resolveOrder($request);
            if ($this->locations->isOutletUser()) {
                throw new RuntimeException('Pencatatan pelunasan piutang internal hanya dapat dilakukan gudang.');
            }

            $payment = app(InterEntitySettlementService::class)->recordPayment([
                'sales_order_id' => (int) $order->id,
                'amount' => (float) $request->input('amount', 0),
                'payment_method' => (string) $request->input('payment_method', InterEntityPayment::METHOD_CLEARING),
                'payment_date' => (string) $request->input('payment_date', now()->toDateString()),
                'reference_no' => $request->input('reference_no'),
                'notes' => $request->input('notes'),
            ], (int) (auth()->id() ?? 0) ?: null);

            ActivityLog::record('payment', 'internal_sale', "Mencatat pelunasan internal {$order->order_no} sebesar Rp " . number_format((float) $payment->amount, 0, ',', '.'));

            return response()->json([
                'success' => 'Pelunasan piutang internal berhasil dicatat.',
                'metrics' => $this->metrics(),
                'payment_no' => $payment->payment_no,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function void(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        try {
            $order = $this->resolveOrder($request);
            if ($this->locations->isOutletUser()) {
                throw new RuntimeException('Pembatalan penjualan internal hanya dapat dilakukan gudang.');
            }

            $reason = trim((string) $request->input('reason', ''));
            if ($reason === '') {
                throw new RuntimeException('Alasan pembatalan wajib diisi.');
            }

            $this->internalSales->void($order, $reason);
            ActivityLog::record('void', 'internal_sale', "Membatalkan penjualan internal {$order->order_no}: {$reason}");

            return response()->json(['success' => 'Penjualan internal berhasil dibatalkan.', 'metrics' => $this->metrics()]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function getMetrics(Request $request): JsonResponse
    {
        return response()->json($this->metrics(
            trim((string) $request->input('start_date', '')),
            trim((string) $request->input('end_date', ''))
        ));
    }

    private function resolveOrder(Request $request): SalesOrder
    {
        $primaryKey = (string) ($request->query('primary_key') ?? $request->input('primary_key'));
        $id = (int) Crypt::decryptString($primaryKey);

        /** @var SalesOrder $order */
        $order = SalesOrder::query()
            ->with(['items', 'location', 'buyerLocation', 'stockTransfer.items', 'user'])
            ->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)
            ->findOrFail($id);

        $user = $this->locations->user();
        if ($this->locations->isOutletUser() && $user) {
            if (!in_array((int) $order->buyer_location_id, $this->locations->accessibleLocationIds(), true)) {
                throw new \RuntimeException('Anda tidak memiliki akses ke dokumen ini.');
            }
        } else {
            $this->locations->assertLocationAccess($order->location_id);
        }

        return $order;
    }

    private function metrics(?string $startDate = null, ?string $endDate = null): array
    {
        $query = SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)
            ->where('status', '!=', SalesOrder::STATUS_VOID);

        $user = $this->locations->user();
        if ($this->locations->isOutletUser() && $user) {
            $query->whereIn('buyer_location_id', $this->locations->accessibleLocationIds());
        } else {
            $this->locations->scope($query);
        }

        $query
            ->when($this->isValidDateFilter((string) $startDate), fn ($q) => $q->whereDate('order_date', '>=', $startDate))
            ->when($this->isValidDateFilter((string) $endDate), fn ($q) => $q->whereDate('order_date', '<=', $endDate));

        $total = (float) (clone $query)->sum('grand_total');

        $receivable = (float) (clone $query)
            ->where('settlement_status', SalesOrder::SETTLEMENT_UNPAID)
            ->selectRaw('COALESCE(SUM(grand_total - paid_amount), 0) as balance')
            ->value('balance');

        return [
            'count' => (clone $query)->count(),
            'total_value' => round($total, 2),
            'unpaid' => (clone $query)->where('settlement_status', SalesOrder::SETTLEMENT_UNPAID)->count(),
            'receivable' => round($receivable, 2),
            'outlets' => (int) DB::table('locations')->where('type', Location::TYPE_OUTLET)->where('is_active', true)->count(),
        ];
    }

    private function isValidDateFilter(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }

        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    private function breadcrumbs(string $current): array
    {
        return [
            ['text' => __('perfume.text_home'), 'href' => route('dashboard.index'), 'icon' => 'fa-home'],
            ['text' => __('perfume.text_multi_entity'), 'href' => '#', 'icon' => ''],
            ['text' => $current, 'href' => '', 'icon' => ''],
        ];
    }
}
