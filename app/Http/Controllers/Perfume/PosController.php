<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\Customer;
use App\Models\CustomerSegment;
use App\Models\Location;
use App\Models\PosCart;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\SalesOrder;
use App\Services\FormulationService;
use App\Services\InventoryService;
use App\Services\LocationContext;
use App\Services\PosShiftService;
use App\Services\SalesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PosController extends Controller
{
    public function __construct(
        private readonly SalesService $salesService,
        private readonly PosShiftService $shiftService,
        private readonly FormulationService $formulationService,
        private readonly InventoryService $inventoryService,
        private readonly LocationContext $locations,
    ) {
    }

    /**
     * Tampilan utama Terminal Kasir POS Retail.
     */
    public function index()
    {
        $userId = $this->currentUserId();
        $locationId = $this->locations->locationId();
        $currentLocation = Location::query()->find($locationId);
        $activeShift = $this->shiftService->getActiveShift($userId);

        // Subset pelanggan terbaru saja: memuat SEMUA pelanggan ke dropdown
        // membuat halaman POS berat (DOM + HTML raksasa). Pencarian lengkap
        // dilakukan server-side via pos.customers.search.
        $customers = Customer::query()
            ->where('status', 1)
            ->orderByDesc('customer_id')
            ->limit(100)
            ->get(['customer_id', 'customer_name', 'phone', 'image']);

        $bottles = $this->applyLocationStock(
            Product::query()
                ->where('is_active', true)
                ->where('type', 'bottle')
                ->orderBy('name')
                ->get(['id', 'product_code', 'name', 'cost_price', 'retail_price', 'stock_quantity', 'capacity_ml']),
            $locationId
        );

        $bibits = $this->applyLocationStock(
            Product::query()
                ->where('is_active', true)
                ->where('type', 'fragrance_oil')
                ->orderBy('name')
                ->get(['id', 'product_code', 'name', 'cost_price', 'stock_quantity']),
            $locationId
        );

        $solvents = $this->applyLocationStock(
            Product::query()
                ->where('is_active', true)
                ->where('type', 'solvent')
                ->orderBy('name')
                ->get(['id', 'product_code', 'name', 'cost_price', 'stock_quantity']),
            $locationId
        );

        $popularProducts = Product::query()
            ->leftJoin('units', 'units.id', '=', 'products.base_unit_id')
            ->where('products.is_active', true)
            ->whereIn('products.type', ['fragrance_oil', 'bottle', 'finished_perfume', 'solvent', 'accessory'])
            ->select(
                'products.id',
                'products.product_code',
                'products.name',
                'products.type',
                'products.retail_price',
                'products.stock_quantity',
                'products.image',
                'units.symbol as unit_symbol'
            )
            ->orderBy('products.type')
            ->orderBy('products.name')
            ->limit(36)
            ->get();

        $popularProducts = $this->applyLocationStock($popularProducts, $locationId);

        return view('backend.perfume.pos.index', [
            'title' => __('perfume.text_pos_title'),
            'activeShift' => $activeShift,
            'customers' => $customers,
            'bottles' => $bottles,
            'bibits' => $bibits,
            'solvents' => $solvents,
            'ratios' => FormulationService::presetRatios(),
            'popularProducts' => $popularProducts,
            'storeName' => Config::getConfig('config_company') ?: 'SalimApps Perfume',
            'storeAddress' => Config::getConfig('config_address') ?: '',
            'storePhone' => Config::getConfig('config_phone') ?: '',
            'currentLocation' => $currentLocation,
            'locationId' => $locationId,
        ]);
    }

    /**
     * Tambah pelanggan cepat dari terminal POS tanpa berpindah halaman.
     */
    public function storeCustomer(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('customer_name', ''));
        $phone = trim((string) $request->input('phone', ''));
        $email = trim((string) $request->input('email', ''));
        $address = trim((string) $request->input('address', ''));

        $errors = [];
        if ($name === '') {
            $errors['customer_name'] = __('customer.error_name');
        } elseif (mb_strlen($name) > 90) {
            $errors['customer_name'] = __('perfume.error_pos_customer_name_length');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = __('perfume.error_pos_customer_email');
        }

        if ($errors !== []) {
            return response()->json([
                'status' => 'error',
                'message' => __('customer.error_warning'),
                'error' => $errors,
            ], 422);
        }

        $customer = Customer::create([
            'customer_name' => $name,
            'customer_type' => 'retail',
            'segment_id' => CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL),
            'address' => $address !== '' ? $address : null,
            'phone' => $phone !== '' ? $phone : null,
            'email' => $email !== '' ? $email : null,
            'status' => 1,
            'user_id' => $this->currentUserId(),
        ]);

        ActivityLog::record('create', 'customer', 'Menambahkan pelanggan baru "' . $name . '" dari POS', [
            'id' => $customer->customer_id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => __('perfume.success_pos_customer_saved'),
            'customer' => [
                'customer_id' => (int) $customer->customer_id,
                'customer_name' => $customer->customer_name,
                'phone' => $customer->phone,
            ],
        ]);
    }

    /**
     * Pencarian pelanggan server-side (AJAX) untuk terminal POS.
     * Dipanggil dari kotak pencarian pemilih pelanggan POS saat kasir mengetik,
     * sehingga tidak perlu memuat semua pelanggan ke halaman.
     */
    public function searchCustomers(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $page = max(1, (int) $request->input('page', 1));
        $pageSize = min(50, max(1, (int) $request->input('page_size', 30)));
        $explicitId = (int) $request->input('customer_id', 0);

        $query = Customer::query();

        if ($explicitId > 0) {
            // Muat pelanggan spesifik (mis. tersimpan di draft keranjang POS)
            // tanpa filter status, agar opsi draft tetap dapat dipulihkan.
            $rows = $query
                ->where('customer_id', $explicitId)
                ->get(['customer_id', 'customer_name', 'phone', 'email', 'image']);
            $total = $rows->count();
            $more = false;
        } else {
            $query->where('status', 1);

            if ($q !== '') {
                $query->where(function ($w) use ($q): void {
                    $w->where('customer_name', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            }

            $total = (clone $query)->count();
            $rows = $query
                ->orderBy('customer_name')
                ->offset(($page - 1) * $pageSize)
                ->limit($pageSize)
                ->get(['customer_id', 'customer_name', 'phone', 'email', 'image']);
            $more = ($page * $pageSize) < $total;
        }

        $results = $rows->map(function (Customer $c): array {
            $image = null;
            if (!empty($c->image)) {
                if (Storage::disk('public')->exists($c->image)) {
                    $image = Storage::url($c->image);
                } elseif (file_exists(public_path((string) $c->image))) {
                    $image = asset((string) $c->image);
                }
            }

            $phone = trim((string) ($c->phone ?? ''));
            $initial = mb_strtoupper(mb_substr(trim((string) $c->customer_name), 0, 1));
            $content = '<span class="pos-customer-option">'
                . ($image
                    ? '<img src="' . e($image) . '" alt="" class="pos-customer-avatar">'
                    : '<span class="pos-customer-avatar pos-customer-avatar-initial">' . e($initial) . '</span>')
                . '<span class="pos-customer-name">' . e((string) $c->customer_name) . '</span>'
                . ($phone !== '' ? '<span class="pos-customer-phone">' . e($phone) . '</span>' : '')
                . '</span>';

            return [
                'id' => (int) $c->customer_id,
                'value' => (string) $c->customer_id,
                'text' => $c->customer_name . ($phone !== '' ? " ({$phone})" : ''),
                'content' => $content,
                'customer_name' => (string) $c->customer_name,
                'phone' => $phone,
                'email' => trim((string) ($c->email ?? '')),
            ];
        });

        return response()->json([
            'status' => 'success',
            'results' => $results,
            'total' => $total,
            'more' => $more,
            'page' => $page,
        ]);
    }

    /**
     * Muat draft keranjang POS milik kasir pada lokasi aktif.
     */
    public function cartState(): JsonResponse
    {
        $cart = PosCart::query()
            ->where('user_id', $this->currentUserId())
            ->where('location_id', (int) $this->locations->locationId())
            ->first();

        return response()->json([
            'status' => 'success',
            'items' => $cart?->items ?? [],
            'held_items' => $cart?->held_items ?? [],
            'customer_id' => $cart?->customer_id,
            'discount_amount' => (float) ($cart?->discount_amount ?? 0),
            'notes' => $cart?->notes,
            'updated_at' => $cart?->updated_at?->toIso8601String(),
        ]);
    }

    /**
     * Simpan draft keranjang POS agar tidak hilang saat halaman di-refresh.
     */
    public function saveCart(Request $request): JsonResponse
    {
        $itemRules = [
            'item_type' => ['required', 'string', 'in:direct_product,custom_blend'],
            'product_id' => ['nullable', 'integer'],
            'product_code' => ['nullable', 'string', 'max:50'],
            'product_name' => ['required', 'string', 'max:200'],
            'unit_symbol' => ['nullable', 'string', 'max:20'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'bottle_label' => ['nullable', 'string', 'max:100'],
            'bibit_id' => ['nullable', 'integer'],
            'bottle_id' => ['nullable', 'integer'],
            'solvent_id' => ['nullable', 'integer'],
            'bottle_capacity' => ['nullable', 'numeric', 'min:0'],
            'ratio' => ['nullable', 'string', 'max:30'],
        ];

        $rules = [
            'items' => ['present', 'array', 'max:200'],
            'held_items' => ['nullable', 'array', 'max:200'],
            'customer_id' => ['nullable', 'integer'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        foreach ($itemRules as $field => $fieldRules) {
            $rules['items.*.' . $field] = $fieldRules;
            $rules['held_items.*.' . $field] = $fieldRules;
        }

        $data = $request->validate($rules);

        $userId = $this->currentUserId();
        $locationId = (int) $this->locations->locationId();
        $items = array_values($data['items'] ?? []);
        $heldItems = array_values($data['held_items'] ?? []);
        $notes = trim((string) ($data['notes'] ?? ''));

        if ($items === [] && $heldItems === []) {
            PosCart::query()
                ->where('user_id', $userId)
                ->where('location_id', $locationId)
                ->delete();

            return response()->json([
                'status' => 'success',
                'item_count' => 0,
                'held_count' => 0,
            ]);
        }

        $cart = PosCart::query()->updateOrCreate(
            ['user_id' => $userId, 'location_id' => $locationId],
            [
                'customer_id' => $data['customer_id'] ?? null,
                'discount_amount' => (float) ($data['discount_amount'] ?? 0),
                'notes' => $notes !== '' ? $notes : null,
                'items' => $items,
                'held_items' => $heldItems !== [] ? $heldItems : null,
            ]
        );

        return response()->json([
            'status' => 'success',
            'item_count' => count($items),
            'held_count' => count($heldItems),
            'updated_at' => $cart->updated_at?->toIso8601String(),
        ]);
    }

    private function currentUserId(): int
    {
        return (int) (Auth::id() ?? session('user.user_id') ?? 1);
    }

    /**
     * Pencarian cepat produk kasir (search wangi, kode wangi, nama, barcode, atau brand).
     */
    public function searchProducts(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $type = trim((string) $request->input('type', ''));
        $itemClass = trim((string) $request->input('item_class', ''));

        $query = DB::table('products')
            ->leftJoin('units', 'units.id', '=', 'products.base_unit_id')
            ->leftJoin('perfume_brands as b', 'b.id', '=', 'products.brand_id')
            ->leftJoin('perfume_brands as ib', 'ib.id', '=', 'products.inspiration_brand_id')
            ->leftJoin('fragrance_profiles as fp', 'fp.id', '=', 'products.fragrance_profile_id')
            ->where('products.is_active', true)
            ->select(
                'products.id',
                'products.product_code',
                'products.name',
                'products.type',
                'products.item_class',
                'products.retail_price',
                'products.cost_price',
                'products.stock_quantity',
                'products.image',
                'units.symbol as unit_symbol',
                'b.name as brand_name',
                'ib.name as inspiration_name',
                'fp.name as profile_name',
                'fp.color_badge as profile_color'
            );

        if ($type !== '' && $type !== 'all') {
            $query->where('products.type', $type);
        }

        if ($itemClass !== '' && $itemClass !== 'all') {
            $query->where('products.item_class', $itemClass);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('products.name', 'like', "%{$q}%")
                    ->orWhere('products.product_code', 'like', "%{$q}%")
                    ->orWhere('b.name', 'like', "%{$q}%")
                    ->orWhere('ib.name', 'like', "%{$q}%")
                    ->orWhere('fp.name', 'like', "%{$q}%")
                    ->orWhere('products.top_notes', 'like', "%{$q}%")
                    ->orWhere('products.middle_notes', 'like', "%{$q}%");
            });
        }

        $items = $query->orderBy('products.name')->limit(30)->get();
        $items = $this->applyLocationStock($items, $this->locations->locationId());

        $placeholder = Storage::url('uploads/images/no-image.png');
        $formatted = $items->map(function ($p) use ($placeholder): array {
            $img = !empty($p->image) && Storage::disk('public')->exists($p->image)
                ? Storage::url($p->image)
                : $placeholder;

            return [
                'id' => $p->id,
                'product_code' => (string) $p->product_code,
                'name' => (string) $p->name,
                'type' => $p->type,
                'item_class' => $p->item_class ?? Product::itemClassForType((string) $p->type),
                'retail_price' => (float) $p->retail_price,
                'retail_price_formatted' => 'Rp ' . number_format((float) $p->retail_price, 0, ',', '.'),
                'stock_quantity' => (float) $p->stock_quantity,
                'unit_symbol' => (string) ($p->unit_symbol ?? 'pcs'),
                'brand_name' => (string) ($p->brand_name ?? ''),
                'inspiration_name' => (string) ($p->inspiration_name ?? ''),
                'profile_name' => (string) ($p->profile_name ?? ''),
                'profile_color' => (string) ($p->profile_color ?? '#6366f1'),
                'image' => $img,
            ];
        });

        return response()->json([
            'results' => $formatted,
        ]);
    }

    /**
     * Hitung preview racikan parfum sebelum dimasukkan ke keranjang kasir.
     */
    public function simulateBlend(Request $request): JsonResponse
    {
        $bibitId = (int) $request->input('bibit_id', 0);
        $bottleId = (int) $request->input('bottle_id', 0);
        $solventId = (int) $request->input('solvent_id', 0);
        $capacity = (float) $request->input('bottle_capacity', 30);
        $ratio = (string) $request->input('ratio', FormulationService::RATIO_STANDARD);
        $qty = (float) $request->input('quantity', 1);
        $markup = (float) $request->input('markup', 2.0);

        try {
            $bibit = Product::query()->findOrFail($bibitId);
            $bottle = Product::query()->findOrFail($bottleId);
            $solvent = $solventId > 0 ? Product::query()->find($solventId) : null;

            $result = $this->formulationService->simulateBlend(
                bibit: $bibit,
                solvent: $solvent,
                bottle: $bottle,
                bottleCapacityMl: $capacity,
                ratio: $ratio,
                qtyBottles: $qty,
                markupMultiplier: $markup,
                bibitRatio: $request->filled('bibit_ratio') ? (float) $request->input('bibit_ratio') : null,
                solventRatio: $request->filled('solvent_ratio') ? (float) $request->input('solvent_ratio') : null,
                locationId: $this->locations->locationId(),
            );

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Checkout transaksi penjualan kasir (POS Retail).
     */
    public function checkout(Request $request): JsonResponse
    {
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);
        $activeShift = $this->shiftService->getActiveShift($userId);

        if (!$activeShift) {
            return response()->json([
                'error' => 'Shift kasir belum dibuka. Silakan buka shift terlebih dahulu sebelum bertransaksi.',
                'require_shift' => true,
            ], 422);
        }

        $items = $request->input('items', []);
        if (!is_array($items) || count($items) === 0) {
            return response()->json(['error' => 'Keranjang transaksi tidak boleh kosong.'], 422);
        }

        $payments = $request->input('payments', []);
        if (!is_array($payments) || count($payments) === 0) {
            return response()->json(['error' => 'Metode pembayaran wajib dipilih.'], 422);
        }

        $payload = [
            'order_type' => SalesOrder::TYPE_RETAIL_POS,
            'customer_id' => $request->filled('customer_id') ? (int) $request->input('customer_id') : null,
            'customer_name' => $request->input('customer_name'),
            'shift_id' => (int) $activeShift->id,
            'location_id' => $this->locations->locationId(),
            'segment_id' => CustomerSegment::idForType(CustomerSegment::TYPE_RETAIL),
            'discount_amount' => (float) $request->input('discount_amount', 0),
            'tax_amount' => (float) $request->input('tax_amount', 0),
            'tax_mode' => (float) $request->input('tax_amount', 0) > 0 ? SalesOrder::TAX_MODE_TAX : SalesOrder::TAX_MODE_NON_TAX,
            'notes' => $request->input('notes'),
            'items' => $items,
            'payments' => $payments,
            // Sementara: izinkan kasir menyimpan transaksi walau stok sistem 0/kurang.
            'allow_negative_stock' => true,
        ];

        try {
            $order = $this->salesService->createSale($payload, $userId);

            ActivityLog::record(
                'create_pos_sale',
                'pos_sale',
                "Transaksi kasir berhasil #{$order->order_no} total Rp " . number_format((float) $order->grand_total, 0, ',', '.'),
                null,
                $order->toArray()
            );

            return response()->json([
                'success' => __('perfume.success_pos_sale'),
                'order_id' => $order->id,
                'order_no' => $order->order_no,
                'grand_total' => (float) $order->grand_total,
                'paid_amount' => (float) $order->paid_amount,
                'change_amount' => (float) $order->change_amount,
                'receipt_url' => route('pos.receipt', ['id' => $order->id]),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Riwayat transaksi penjualan kasir hari ini.
     */
    public function orders(Request $request): JsonResponse
    {
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);
        $activeShift = $this->shiftService->getActiveShift($userId);
        $shiftId = $activeShift ? (int) $activeShift->id : null;

        $query = SalesOrder::query()
            ->with(['items', 'payments', 'customer', 'user'])
            ->where('order_type', SalesOrder::TYPE_RETAIL_POS);

        $this->locations->scope($query);

        if ($shiftId) {
            $query->where('shift_id', $shiftId);
        } else {
            $query->whereDate('order_date', now()->toDateString());
        }

        $orders = $query->orderByDesc('id')->limit(50)->get();

        $formatted = $orders->map(function (SalesOrder $o): array {
            return [
                'id' => $o->id,
                'order_no' => $o->order_no,
                'customer_name' => (string) ($o->customer_name ?: ($o->customer?->customer_name ?? 'Pelanggan Umum')),
                'grand_total' => (float) $o->grand_total,
                'grand_total_formatted' => 'Rp ' . number_format((float) $o->grand_total, 0, ',', '.'),
                'paid_amount' => (float) $o->paid_amount,
                'change_amount' => (float) $o->change_amount,
                'payment_status' => $o->payment_status,
                'status' => $o->status,
                'items_count' => $o->items->count(),
                'created_at' => $o->created_at ? date('H:i:s', strtotime((string) $o->created_at)) : '-',
                'receipt_url' => route('pos.receipt', ['id' => $o->id]),
            ];
        });

        return response()->json([
            'orders' => $formatted,
        ]);
    }

    /**
     * Ambil rincian nota untuk modal review atau reprint.
     */
    public function getOrder(int $id): JsonResponse
    {
        $order = SalesOrder::query()
            ->with(['items.components.product', 'payments', 'customer', 'user'])
            ->find($id);

        if (!$order) {
            return response()->json(['error' => 'Nota penjualan tidak ditemukan.'], 404);
        }

        $this->locations->assertLocationAccess($order->location_id);

        return response()->json([
            'order' => $order,
        ]);
    }

    /**
     * Batalkan nota kasir (void) dan kembalikan stok.
     */
    public function voidOrder(Request $request): JsonResponse
    {
        $orderId = (int) $request->input('order_id', 0);
        $reason = trim((string) $request->input('reason', 'Pembatalan transaksi oleh kasir'));
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        if ($orderId <= 0) {
            return response()->json(['error' => 'ID nota tidak valid.'], 422);
        }

        if ($reason === '') {
            return response()->json(['error' => 'Alasan pembatalan wajib diisi.'], 422);
        }

        $existing = SalesOrder::query()->find($orderId);
        if ($existing) {
            $this->locations->assertLocationAccess($existing->location_id);
        }

        try {
            $order = $this->salesService->voidSale($orderId, $reason, $userId);

            ActivityLog::record(
                'void_pos_sale',
                'pos_sale',
                "Membatalkan nota kasir #{$order->order_no}. Alasan: {$reason}",
                null,
                $order->toArray()
            );

            return response()->json([
                'success' => __('perfume.success_order_voided'),
                'order' => $order,
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Halaman cetak struk nota kasir thermal (58mm / 80mm).
     */
    public function receipt(int $id)
    {
        $order = SalesOrder::query()
            ->with(['items.components.product', 'payments', 'customer', 'user', 'shift'])
            ->findOrFail($id);

        return view('backend.perfume.pos.receipt', [
            'order' => $order,
            'company' => Config::getConfig('config_company') ?: 'SalimApps Perfume',
            'address' => Config::getConfig('config_address') ?: '',
            'phone' => Config::getConfig('config_phone') ?: '',
            'footerNote' => 'Terima kasih atas kunjungan Anda! Wangi tahan lama bersama SalimApps Perfume.',
        ]);
    }

    /**
     * Ganti saldo stok produk dengan saldo pada lokasi aktif (bukan konsolidasi).
     */
    private function applyLocationStock($items, int $locationId)
    {
        if (count($items) === 0) {
            return $items;
        }

        $ids = collect($items)->pluck('id')->filter()->all();

        $stocks = ProductStock::query()
            ->where('location_id', $locationId)
            ->whereIn('product_id', $ids)
            ->pluck('quantity', 'product_id');

        $isWarehouse = $locationId === Location::defaultWarehouseId();

        foreach ($items as $item) {
            if ($stocks->has($item->id)) {
                $item->stock_quantity = (float) $stocks->get($item->id);
            } elseif (!$isWarehouse) {
                $item->stock_quantity = 0.0;
            }
        }

        return $items;
    }
}
