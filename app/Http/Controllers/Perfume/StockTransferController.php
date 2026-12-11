<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Helpers\Menu;
use App\Models\ActivityLog;
use App\Models\DocumentApproval;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\StockTransfer;
use App\Models\User;
use App\Services\DocumentApprovalService;
use App\Services\LocationContext;
use App\Services\StockTransferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
    public function __construct(
        private readonly StockTransferService $transfers,
        private readonly LocationContext $locations,
        private readonly DocumentApprovalService $approvals,
    ) {
    }

    public function index()
    {
        $isOutletUser = $this->locations->isOutletUser();

        return view('backend.perfume.multi_entity.stock_transfers.index', [
            'title' => __('perfume.text_stock_transfers'),
            'subtitle' => $isOutletUser
                ? __('perfume.text_stock_transfer_list_outlet')
                : __('perfume.text_stock_transfer_list'),
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_stock_transfers')),
            'metrics' => $this->metrics(),
            'isOutletUser' => $isOutletUser,
            'outlets' => Location::query()->active()->outlets()
                ->when($isOutletUser, fn ($q) => $q->whereIn('id', $this->locations->accessibleLocationIds()))
                ->orderBy('name')->get(),
        ]);
    }

    public function getTransfers(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('search.value', ''));
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));
        $status = trim((string) $request->input('status', ''));
        $origin = trim((string) $request->input('origin', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));
        $outletId = $request->filled('outlet_id') ? (int) $request->input('outlet_id') : null;

        $outletRequesterIds = $this->outletRequesterIds();
        $canViewInternalInvoices = Menu::hasPermission('menu-internal-sales')
            || Menu::hasPermission('menu-internal-sale-invoices');

        $base = StockTransfer::query();
        $user = $this->locations->user();

        if ($this->locations->isOutletUser() && $user) {
            $base->whereIn('to_location_id', $this->locations->accessibleLocationIds());
        } else {
            $this->locations->scope($base, 'from_location_id');
        }

        $total = (clone $base)->count();

        $query = (clone $base)
            ->with(['fromLocation', 'toLocation', 'internalSale'])
            ->when($status !== '' && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($origin === 'internal_sale', fn ($q) => $q->whereNotNull('internal_sale_id'))
            ->when($origin === 'outlet_request', function ($q) use ($outletRequesterIds): void {
                $q->whereNull('internal_sale_id')
                    ->whereIn('requested_by', $outletRequesterIds !== [] ? $outletRequesterIds : [-1]);
            })
            ->when($origin === 'warehouse', function ($q) use ($outletRequesterIds): void {
                $q->whereNull('internal_sale_id')
                    ->where(function ($w) use ($outletRequesterIds): void {
                        $w->whereNull('requested_by');
                        if ($outletRequesterIds !== []) {
                            $w->orWhereNotIn('requested_by', $outletRequesterIds);
                        }
                    });
            })
            ->when($outletId, fn ($q) => $q->where('to_location_id', $outletId))
            ->when($this->isValidDateFilter($startDate), fn ($q) => $q->whereDate('request_date', '>=', $startDate))
            ->when($this->isValidDateFilter($endDate), fn ($q) => $q->whereDate('request_date', '<=', $endDate))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($w) use ($search): void {
                    $w->where('transfer_no', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            });

        $filtered = (clone $query)->count();

        $rows = $query->orderByDesc('id')->offset($start)->limit($length)->get();

        $badges = [
            StockTransfer::STATUS_DRAFT => 'badge-secondary',
            StockTransfer::STATUS_SUBMITTED => 'badge-info',
            StockTransfer::STATUS_APPROVED => 'badge-primary',
            StockTransfer::STATUS_IN_TRANSIT => 'badge-warning',
            StockTransfer::STATUS_RECEIVED => 'badge-success',
            StockTransfer::STATUS_CANCELLED => 'badge-danger',
        ];

        $labels = [
            StockTransfer::STATUS_DRAFT => 'Draft',
            StockTransfer::STATUS_SUBMITTED => 'Diajukan',
            StockTransfer::STATUS_APPROVED => 'Disetujui',
            StockTransfer::STATUS_IN_TRANSIT => 'Dalam Perjalanan',
            StockTransfer::STATUS_RECEIVED => 'Diterima',
            StockTransfer::STATUS_CANCELLED => 'Dibatalkan',
        ];

        $originBadges = [
            'outlet_request' => 'badge-info',
            'internal_sale' => 'badge-primary',
            'warehouse' => 'badge-secondary',
        ];

        $originLabels = [
            'outlet_request' => __('perfume.text_transfer_origin_outlet_request'),
            'internal_sale' => __('perfume.text_transfer_origin_internal_sale'),
            'warehouse' => __('perfume.text_transfer_origin_warehouse'),
        ];

        $data = $rows->map(function (StockTransfer $t) use ($outletRequesterIds, $canViewInternalInvoices, $originBadges, $originLabels): array {
            $origin = $t->internal_sale_id
                ? 'internal_sale'
                : (in_array((int) $t->requested_by, $outletRequesterIds, true) ? 'outlet_request' : 'warehouse');

            return [
                'id' => (int) $t->id,
                'primary_key' => Crypt::encryptString((string) $t->id),
                'transfer_no' => e((string) $t->transfer_no),
                'request_date' => $t->request_date?->format('d M Y') ?? '-',
                'from_location' => e((string) ($t->fromLocation?->name ?? '-')),
                'to_location' => e((string) ($t->toLocation?->name ?? '-')),
                'internal_sale' => e((string) ($t->internalSale?->order_no ?? '-')),
                'internal_sale_url' => ($canViewInternalInvoices && $t->internal_sale_id)
                    ? route('internal-sales.invoice', ['primary_key' => Crypt::encryptString((string) $t->internal_sale_id)])
                    : null,
                'origin' => $origin,
                'origin_badge' => '<span class="badge ' . $originBadges[$origin] . '">' . e($originLabels[$origin]) . '</span>',
                'total_value' => number_format((float) $t->total_value, 0, ',', '.'),
                'status' => $t->status,
                'status_badge' => '<span class="badge ' . ($badges[$t->status] ?? 'badge-secondary') . '">' . ($labels[$t->status] ?? e($t->status)) . '</span>',
                'show_url' => route('stock-transfers.show', ['primary_key' => Crypt::encryptString((string) $t->id)]),
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function showForm()
    {
        $fromId = $this->locations->isOutletUser()
            ? Location::defaultWarehouseId()
            : $this->locations->locationId();

        $products = Product::query()->where('is_active', true)->orderBy('name')
            ->get(['id', 'product_code', 'name', 'cost_price', 'retail_price']);

        $stocks = ProductStock::query()
            ->where('location_id', $fromId)
            ->pluck('quantity', 'product_id');

        return view('backend.perfume.multi_entity.stock_transfers.form', [
            'title' => __('perfume.text_stock_transfers'),
            'subtitle' => $this->locations->isOutletUser()
                ? __('perfume.text_stock_transfer_request')
                : __('perfume.text_stock_transfer_add'),
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_stock_transfer_add')),
            'fromLocation' => Location::query()->find($fromId),
            'isOutletUser' => $this->locations->isOutletUser(),
            'selectedOutletId' => $this->locations->isOutletUser()
                ? $this->locations->locationId()
                : null,
            'outlets' => Location::query()->active()->outlets()
                ->when($this->locations->isOutletUser(), fn ($q) => $q->whereIn('id', $this->locations->accessibleLocationIds()))
                ->orderBy('name')->get(),
            'products' => $products,
            'stocks' => $stocks,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];
        $isOutletUser = $this->locations->isOutletUser();

        $accessibleIds = $this->locations->accessibleLocationIds();
        $requestedToId = (int) $request->input('to_location_id', 0);

        if ($isOutletUser) {
            // Supervisor multi-toko boleh memilih salah satu tokonya; staf biasa
            // otomatis memakai lokasi utamanya.
            $toId = ($requestedToId > 0 && in_array($requestedToId, $accessibleIds, true))
                ? $requestedToId
                : (int) $this->locations->locationId();
        } else {
            $toId = $requestedToId;
        }

        if ($toId <= 0) {
            $json['error']['to_location_id'] = __('perfume.text_outlet_destination_required');
        } else {
            try {
                $this->locations->assertOutletAccess($toId);
            } catch (\RuntimeException $e) {
                $json['error']['to_location_id'] = $e->getMessage();
            }
        }

        $items = [];
        $productIds = (array) $request->input('product_id', []);
        $quantities = (array) $request->input('quantity', []);

        foreach ($productIds as $idx => $productId) {
            $qty = (float) ($quantities[$idx] ?? 0);
            if ((int) $productId <= 0 || $qty <= 0) {
                continue;
            }
            $items[] = ['product_id' => (int) $productId, 'quantity' => $qty];
        }

        if ($items === []) {
            $json['error']['items'] = __('perfume.text_items_required');
        }

        if ($json['error'] === []) {
            try {
                $payload = [
                    'from_location_id' => $isOutletUser ? null : $this->locations->locationId(),
                    'to_location_id' => $toId,
                    'request_date' => $request->input('request_date', now()->toDateString()),
                    'notes' => $request->input('notes'),
                    'items' => $items,
                ];

                $userId = (int) (auth()->id() ?? 0) ?: null;

                if ($isOutletUser) {
                    // Outlet hanya boleh membuat permintaan; gudang yang menyetujui & mengirim.
                    $transfer = $this->transfers->createOutletRequest($payload, $userId);
                } elseif (filter_var($request->input('complete', false), FILTER_VALIDATE_BOOLEAN)) {
                    $transfer = $this->transfers->createAndComplete($payload, $userId);
                } else {
                    $transfer = $this->transfers->create($payload, $userId);
                }

                ActivityLog::record('create', 'stock_transfer', "Membuat transfer stok {$transfer->transfer_no}", null, $transfer->toArray());

                $json['success'] = $isOutletUser
                    ? 'Permintaan barang berhasil dibuat dan menunggu persetujuan gudang.'
                    : __('perfume.success_save');
                $json['redirect'] = route('stock-transfers.show', ['primary_key' => Crypt::encryptString((string) $transfer->id)]);
            } catch (\Throwable $e) {
                $json['error']['general'] = $e->getMessage();
            }
        }

        return response()->json($json);
    }

    public function show(Request $request)
    {
        $transfer = $this->resolveTransfer($request);

        $origin = $transfer->internal_sale_id
            ? 'internal_sale'
            : (in_array((int) $transfer->requested_by, $this->outletRequesterIds(), true) ? 'outlet_request' : 'warehouse');

        return view('backend.perfume.multi_entity.stock_transfers.show', [
            'title' => __('perfume.text_stock_transfers'),
            'subtitle' => 'Detail Transfer ' . $transfer->transfer_no,
            'breadcrumbs' => $this->breadcrumbs(__('perfume.text_stock_transfer_detail')),
            'transfer' => $transfer,
            'origin' => $origin,
        ]);
    }

    public function action(Request $request): JsonResponse
    {
        try {
            $transfer = $this->resolveTransfer($request);
            $action = (string) $request->input('action');
            $userId = (int) (auth()->id() ?? 0) ?: null;

            $transfer = match ($action) {
                'submit' => $this->transfers->submit($transfer, $userId),
                'approve' => $this->transfers->approve($transfer, $userId),
                'ship' => $this->transfers->ship($transfer, $userId),
                'receive' => $this->transfers->receive($transfer, $userId),
                'cancel' => $this->transfers->cancel($transfer, $userId),
                default => throw new \RuntimeException('Aksi transfer tidak dikenal.'),
            };

            if ($action === 'submit') {
                $this->approvals->register(DocumentApproval::TYPE_STOCK_TRANSFER, (int) $transfer->id, [
                    'document_no' => $transfer->transfer_no,
                    'location_id' => (int) $transfer->to_location_id,
                    'document_date' => $transfer->request_date?->toDateString(),
                    'total_amount' => (float) $transfer->total_value,
                    'total_qty' => (float) $transfer->items()->sum('qty_requested'),
                    'status' => DocumentApproval::STATUS_PENDING,
                    'requested_by' => $userId,
                ]);
            } elseif ($action === 'approve') {
                $this->approvals->syncStatus(
                    DocumentApproval::TYPE_STOCK_TRANSFER,
                    (int) $transfer->id,
                    DocumentApproval::STATUS_APPROVED,
                    $userId
                );
            } elseif ($action === 'cancel') {
                $this->rejectPendingApproval(DocumentApproval::TYPE_STOCK_TRANSFER, (int) $transfer->id, $userId);
            }

            ActivityLog::record($action, 'stock_transfer', "Aksi {$action} transfer {$transfer->transfer_no}");

            return response()->json([
                'success' => 'Status transfer berhasil diperbarui.',
                'status' => $transfer->status,
                'metrics' => $this->metrics(),
            ]);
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

    private function rejectPendingApproval(string $type, int $documentId, ?int $userId): void
    {
        DocumentApproval::query()
            ->where('document_type', $type)
            ->where('document_id', $documentId)
            ->where('status', DocumentApproval::STATUS_PENDING)
            ->update([
                'status' => DocumentApproval::STATUS_REJECTED,
                'approved_by' => $userId,
                'approved_at' => now(),
                'approval_notes' => 'Dibatalkan dari menu transfer stok',
                'updated_at' => now(),
            ]);
    }

    private function resolveTransfer(Request $request): StockTransfer
    {
        $id = (int) Crypt::decryptString((string) ($request->query('primary_key') ?? $request->input('primary_key')));

        /** @var StockTransfer $transfer */
        $transfer = StockTransfer::query()
            ->with(['items.product.baseUnit', 'fromLocation', 'toLocation', 'internalSale', 'requester'])
            ->findOrFail($id);

        $user = $this->locations->user();
        if ($this->locations->isOutletUser() && $user) {
            if (!in_array((int) $transfer->to_location_id, $this->locations->accessibleLocationIds(), true)) {
                throw new \RuntimeException('Anda tidak memiliki akses ke transfer ini.');
            }
        } else {
            $this->locations->assertLocationAccess($transfer->from_location_id);
        }

        return $transfer;
    }

    private function metrics(?string $startDate = null, ?string $endDate = null): array
    {
        $query = StockTransfer::query();
        $user = $this->locations->user();

        if ($this->locations->isOutletUser() && $user) {
            $query->whereIn('to_location_id', $this->locations->accessibleLocationIds());
        } else {
            $this->locations->scope($query, 'from_location_id');
        }

        $query
            ->when($this->isValidDateFilter((string) $startDate), fn ($q) => $q->whereDate('request_date', '>=', $startDate))
            ->when($this->isValidDateFilter((string) $endDate), fn ($q) => $q->whereDate('request_date', '<=', $endDate));

        return [
            'total' => (clone $query)->count(),
            'in_transit' => (clone $query)->where('status', StockTransfer::STATUS_IN_TRANSIT)->count(),
            'received' => (clone $query)->where('status', StockTransfer::STATUS_RECEIVED)->count(),
            'draft' => (clone $query)->whereIn('status', [StockTransfer::STATUS_DRAFT, StockTransfer::STATUS_SUBMITTED, StockTransfer::STATUS_APPROVED])->count(),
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

    /**
     * ID user yang seluruh lokasi tertautnya adalah outlet (pemohon permintaan
     * transfer dari sisi outlet), mengikuti definisi LocationContext::isOutletUser().
     *
     * @return list<int>
     */
    private function outletRequesterIds(): array
    {
        $outletIds = Location::query()->where('type', Location::TYPE_OUTLET)->pluck('id')->all();

        if ($outletIds === []) {
            return [];
        }

        $warehouseIds = Location::query()->where('type', Location::TYPE_WAREHOUSE)->pluck('id')->all();

        $ids = User::query()
            ->where(function ($q) use ($outletIds): void {
                $q->whereIn('location_id', $outletIds)
                    ->orWhereIn('user_id', DB::table('user_locations')->whereIn('location_id', $outletIds)->select('user_id'));
            })
            ->where(function ($q) use ($warehouseIds): void {
                $q->whereNull('location_id');
                if ($warehouseIds !== []) {
                    $q->orWhereNotIn('location_id', $warehouseIds);
                }
            })
            ->whereNotIn('user_id', DB::table('user_locations')->whereIn('location_id', $warehouseIds)->select('user_id'))
            ->pluck('user_id')
            ->all();

        return array_map('intval', $ids);
    }

    private function breadcrumbs(string $current): array
    {
        // Menu Transfer Stok berada di grup Toko (menu-general) bersama Kasir
        // POS & Penyesuaian Stok Toko, sehingga breadcrumb mengikuti grup itu.
        $crumbs = [
            ['text' => __('perfume.text_home'), 'href' => route('dashboard.index'), 'icon' => 'fa-home'],
            ['text' => __('sidebar.text_general'), 'href' => '#', 'icon' => ''],
        ];

        if ($current !== __('perfume.text_stock_transfers')) {
            $crumbs[] = ['text' => __('perfume.text_stock_transfers'), 'href' => route('stock-transfers'), 'icon' => ''];
        }

        $crumbs[] = ['text' => $current, 'href' => '', 'icon' => ''];

        return $crumbs;
    }
}
