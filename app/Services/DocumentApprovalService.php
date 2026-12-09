<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\DeliveryOrder;
use App\Models\DocumentApproval;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockAdjustment;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Orkestrator Approval Dokumen lintas modul.
 *
 * Tabel `document_approvals` adalah inbox tunggal. Efek samping tiap dokumen
 * (mutasi stok, hutang, status pesanan) baru dijalankan saat approve sehingga
 * rejection tidak pernah mengubah data operasional.
 */
class DocumentApprovalService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly PurchasingService $purchasing,
        private readonly WholesaleService $wholesale,
        private readonly StockTransferService $transfers,
    ) {
    }

    /**
     * Daftarkan dokumen ke inbox approval. Dokumen yang sudah punya baris
     * (mis. diedit ulang) tidak direset statusnya.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function register(string $type, int $documentId, array $attributes = []): DocumentApproval
    {
        $approval = DocumentApproval::query()->firstOrNew([
            'document_type' => $type,
            'document_id' => $documentId,
        ]);

        if (!$approval->exists) {
            $approval->fill(array_merge([
                'status' => DocumentApproval::STATUS_PENDING,
                'requested_by' => Auth::id(),
                'total_amount' => 0,
                'total_qty' => 0,
            ], $attributes));
        } else {
            unset($attributes['status']);
            $approval->fill($attributes);
        }

        $approval->save();

        return $approval;
    }

    /**
     * Sinkronkan status inbox saat dokumen diproses dari halaman modulnya
     * (mis. approve lama penyesuaian stok atau aksi transfer).
     */
    public function syncStatus(
        string $type,
        int $documentId,
        string $status,
        ?int $userId = null,
        ?string $notes = null,
    ): void {
        DocumentApproval::query()
            ->where('document_type', $type)
            ->where('document_id', $documentId)
            ->update([
                'status' => $status,
                'approved_by' => $status === DocumentApproval::STATUS_PENDING ? null : ($userId ?? Auth::id()),
                'approved_at' => $status === DocumentApproval::STATUS_PENDING ? null : now(),
                'approval_notes' => $notes,
                'updated_at' => now(),
            ]);
    }

    public function approve(DocumentApproval $approval, ?int $userId = null, ?string $notes = null): DocumentApproval
    {
        return DB::transaction(function () use ($approval, $userId, $notes): DocumentApproval {
            $locked = DocumentApproval::query()->lockForUpdate()->find($approval->id);

            if (!$locked) {
                throw new RuntimeException(__('perfume.error_approval_not_found'));
            }

            if (!$locked->isPending()) {
                throw new RuntimeException(__('perfume.error_document_not_pending'));
            }

            $userId = $userId ?: (int) (Auth::id() ?? 0) ?: null;

            switch ($locked->document_type) {
                case DocumentApproval::TYPE_STOCK_ADJUSTMENT:
                    $this->approveStockAdjustment($locked->document_id, $userId);
                    break;
                case DocumentApproval::TYPE_GOODS_RECEIPT:
                    $this->purchasing->approveGoodsReceipt($locked->document_id, $userId);
                    break;
                case DocumentApproval::TYPE_DELIVERY_ORDER:
                    $this->wholesale->approveDeliveryOrder($locked->document_id, $userId);
                    break;
                case DocumentApproval::TYPE_STOCK_TRANSFER:
                    $this->approveStockTransfer($locked->document_id, $userId);
                    break;
                case DocumentApproval::TYPE_PURCHASE_ORDER:
                    $this->purchasing->approvePurchaseOrder($locked->document_id, $userId);
                    break;
                default:
                    throw new RuntimeException(__('perfume.error_document_type_unknown'));
            }

            $locked->update([
                'status' => DocumentApproval::STATUS_APPROVED,
                'approved_by' => $userId,
                'approved_at' => now(),
                'approval_notes' => $notes !== null && trim($notes) !== '' ? trim($notes) : null,
            ]);

            ActivityLog::record(
                'approve',
                $locked->document_type,
                "Menyetujui dokumen {$locked->document_no}",
                null,
                $locked->toArray()
            );

            return $locked->refresh();
        });
    }

    public function reject(DocumentApproval $approval, ?int $userId = null, ?string $notes = null): DocumentApproval
    {
        $notes = trim((string) $notes);

        if ($notes === '') {
            throw new RuntimeException(__('perfume.error_rejection_reason_required'));
        }

        return DB::transaction(function () use ($approval, $userId, $notes): DocumentApproval {
            $locked = DocumentApproval::query()->lockForUpdate()->find($approval->id);

            if (!$locked) {
                throw new RuntimeException(__('perfume.error_approval_not_found'));
            }

            if (!$locked->isPending()) {
                throw new RuntimeException(__('perfume.error_document_not_pending'));
            }

            $userId = $userId ?: (int) (Auth::id() ?? 0) ?: null;

            switch ($locked->document_type) {
                case DocumentApproval::TYPE_STOCK_ADJUSTMENT:
                    $this->rejectStockAdjustment($locked->document_id, $userId, $notes);
                    break;
                case DocumentApproval::TYPE_GOODS_RECEIPT:
                    $this->purchasing->rejectGoodsReceipt($locked->document_id, $notes);
                    break;
                case DocumentApproval::TYPE_DELIVERY_ORDER:
                    $this->wholesale->rejectDeliveryOrder($locked->document_id, $notes);
                    break;
                case DocumentApproval::TYPE_STOCK_TRANSFER:
                    $this->rejectStockTransfer($locked->document_id, $userId, $notes);
                    break;
                case DocumentApproval::TYPE_PURCHASE_ORDER:
                    $this->purchasing->rejectPurchaseOrder($locked->document_id, $notes);
                    break;
                default:
                    throw new RuntimeException(__('perfume.error_document_type_unknown'));
            };

            $locked->update([
                'status' => DocumentApproval::STATUS_REJECTED,
                'approved_by' => $userId,
                'approved_at' => now(),
                'approval_notes' => $notes,
            ]);

            ActivityLog::record(
                'reject',
                $locked->document_type,
                "Menolak dokumen {$locked->document_no}: {$notes}",
                null,
                $locked->toArray()
            );

            return $locked->refresh();
        });
    }

    /**
     * Detail dokumen yang sudah dinormalisasi untuk modal generik.
     *
     * @return array<string, mixed>
     */
    public function detail(DocumentApproval $approval): array
    {
        $approval->loadMissing(['location', 'requester', 'approver']);

        $header = [
            'id' => $approval->id,
            'document_type' => $approval->document_type,
            'document_type_label' => $approval->typeLabel(),
            'document_no' => $approval->document_no,
            'document_date' => $approval->document_date?->format('d M Y') ?? '-',
            'location_name' => $approval->location?->name ?? '-',
            'requested_by' => $this->userName($approval->requester),
            'total_amount' => $this->formatMoney((float) $approval->total_amount),
            'total_qty' => $this->formatQty((float) $approval->total_qty),
            'status' => $approval->status,
            'status_label' => $approval->statusLabel(),
            'approved_by' => $this->userName($approval->approver),
            'approved_at' => $approval->approved_at?->format('d M Y, H:i') ?? '-',
            'approval_notes' => $approval->approval_notes ?? '',
        ];

        [$columns, $rows, $notes] = match ($approval->document_type) {
            DocumentApproval::TYPE_STOCK_ADJUSTMENT => $this->adjustmentDetail((int) $approval->document_id),
            DocumentApproval::TYPE_GOODS_RECEIPT => $this->goodsReceiptDetail((int) $approval->document_id),
            DocumentApproval::TYPE_DELIVERY_ORDER => $this->deliveryOrderDetail((int) $approval->document_id),
            DocumentApproval::TYPE_STOCK_TRANSFER => $this->stockTransferDetail((int) $approval->document_id),
            DocumentApproval::TYPE_PURCHASE_ORDER => $this->purchaseOrderDetail((int) $approval->document_id),
            default => [[], [], ''],
        };

        $header['notes'] = $notes;

        return [
            ...$header,
            'item_columns' => $columns,
            'items' => $rows,
        ];
    }

    /**
     * @return array{0: list<array{label: string, align: string}>, 1: list<list<string>>, 2: string}
     */
    private function adjustmentDetail(int $id): array
    {
        $document = StockAdjustment::query()
            ->with(['items.product'])
            ->find($id);

        if (!$document) {
            return [[], [], ''];
        }

        // Pastikan semua items memiliki product yang di-load
        if ($document->relationLoaded('items')) {
            foreach ($document->items as $item) {
                $item->loadMissing('product');
            }
        }

        return [
            [
                ['label' => __('perfume.entry_product'), 'align' => 'start'],
                ['label' => __('perfume.entry_system_qty'), 'align' => 'end'],
                ['label' => __('perfume.entry_physical_qty'), 'align' => 'end'],
                ['label' => __('perfume.entry_diff_qty'), 'align' => 'end'],
            ],
            $document->items->map(fn ($item): array => [
                $this->productLabel($item->product),
                $this->formatQty((float) $item->system_qty),
                $this->formatQty((float) $item->physical_qty),
                $this->formatQty((float) $item->diff_qty),
            ])->values()->all(),
            (string) ($document->notes ?? ''),
        ];
    }

    /**
     * @return array{0: list<array{label: string, align: string}>, 1: list<list<string>>, 2: string}
     */
    private function goodsReceiptDetail(int $id): array
    {
        $document = GoodsReceipt::query()->with(['items.product'])->find($id);

        if (!$document) {
            return [[], [], ''];
        }

        return [
            [
                ['label' => __('perfume.entry_product'), 'align' => 'start'],
                ['label' => __('perfume.entry_qty'), 'align' => 'end'],
                ['label' => __('perfume.entry_unit_cost'), 'align' => 'end'],
                ['label' => __('perfume.entry_subtotal'), 'align' => 'end'],
            ],
            $document->items->map(fn ($item): array => [
                $this->productLabel($item->product),
                $this->formatQty((float) $item->quantity),
                $this->formatMoney((float) $item->unit_cost),
                $this->formatMoney((float) $item->subtotal),
            ])->values()->all(),
            (string) ($document->notes ?? ''),
        ];
    }

    /**
     * @return array{0: list<array{label: string, align: string}>, 1: list<list<string>>, 2: string}
     */
    private function deliveryOrderDetail(int $id): array
    {
        $document = DeliveryOrder::query()->with(['items'])->find($id);

        if (!$document) {
            return [[], [], ''];
        }

        return [
            [
                ['label' => __('perfume.entry_product'), 'align' => 'start'],
                ['label' => __('perfume.entry_qty'), 'align' => 'end'],
                ['label' => __('perfume.text_unit'), 'align' => 'end'],
            ],
            $document->items->map(fn ($item): array => [
                e((string) $item->product_name),
                $this->formatQty((float) $item->quantity),
                e((string) ($item->unit_symbol ?? '-')),
            ])->values()->all(),
            (string) ($document->notes ?? ''),
        ];
    }

    /**
     * @return array{0: list<array{label: string, align: string}>, 1: list<list<string>>, 2: string}
     */
    private function stockTransferDetail(int $id): array
    {
        $document = StockTransfer::query()->with(['items.product'])->find($id);

        if (!$document) {
            return [[], [], ''];
        }

        return [
            [
                ['label' => __('perfume.entry_product'), 'align' => 'start'],
                ['label' => __('perfume.text_qty_requested'), 'align' => 'end'],
                ['label' => __('perfume.text_qty_approved'), 'align' => 'end'],
                ['label' => __('perfume.text_qty_shipped'), 'align' => 'end'],
            ],
            $document->items->map(fn ($item): array => [
                $this->productLabel($item->product),
                $this->formatQty((float) $item->qty_requested),
                $this->formatQty((float) $item->qty_approved),
                $this->formatQty((float) $item->qty_shipped),
            ])->values()->all(),
            (string) ($document->notes ?? ''),
        ];
    }

    /**
     * @return array{0: list<array{label: string, align: string}>, 1: list<list<string>>, 2: string}
     */
    private function purchaseOrderDetail(int $id): array
    {
        $document = PurchaseOrder::query()->with(['items.product'])->find($id);

        if (!$document) {
            return [[], [], ''];
        }

        return [
            [
                ['label' => __('perfume.entry_product'), 'align' => 'start'],
                ['label' => __('perfume.entry_qty'), 'align' => 'end'],
                ['label' => __('perfume.entry_unit_cost'), 'align' => 'end'],
                ['label' => __('perfume.entry_subtotal'), 'align' => 'end'],
            ],
            $document->items->map(fn ($item): array => [
                $this->productLabel($item->product),
                $this->formatQty((float) $item->quantity),
                $this->formatMoney((float) $item->unit_cost),
                $this->formatMoney((float) $item->subtotal),
            ])->values()->all(),
            (string) ($document->notes ?? ''),
        ];
    }

    private function approveStockAdjustment(int $id, ?int $userId): void
    {
        $document = StockAdjustment::query()->lockForUpdate()->find($id);

        if (!$document) {
            throw new RuntimeException(__('perfume.error_adjustment_not_found'));
        }

        if (!$document->isPending()) {
            throw new RuntimeException(__('perfume.error_adjustment_not_pending'));
        }

        $document->load('items');

        foreach ($document->items as $item) {
            $product = Product::query()->lockForUpdate()->find((int) $item->product_id);

            if (!$product) {
                continue;
            }

            $physicalQty = (float) $item->physical_qty;
            $systemQty = $this->inventory->availableQty($product, (int) $document->location_id);

            $item->update([
                'system_qty' => $systemQty,
                'diff_qty' => round($physicalQty - $systemQty, 4),
                'unit_cost' => (float) $product->cost_price,
            ]);

            $this->inventory->adjustStock(
                adjustmentId: (int) $document->id,
                adjustmentType: (string) $document->type,
                item: [
                    'product_id' => (int) $product->id,
                    'physical_qty' => $physicalQty,
                    'unit_cost' => (float) $product->cost_price,
                ],
                createdBy: $userId,
                locationId: (int) $document->location_id,
            );
        }

        $document->update([
            'status' => StockAdjustment::STATUS_APPROVED,
            'approved_by' => $userId,
            'approved_at' => now(),
        ]);
    }

    private function rejectStockAdjustment(int $id, ?int $userId, string $notes): void
    {
        $document = StockAdjustment::query()->lockForUpdate()->find($id);

        if (!$document) {
            throw new RuntimeException(__('perfume.error_adjustment_not_found'));
        }

        if (!$document->isPending()) {
            throw new RuntimeException(__('perfume.error_adjustment_not_pending'));
        }

        $document->update([
            'status' => StockAdjustment::STATUS_REJECTED,
            'approved_by' => $userId,
            'approved_at' => now(),
            'approval_notes' => $notes,
        ]);
    }

    private function approveStockTransfer(int $id, ?int $userId): void
    {
        $transfer = StockTransfer::query()->find($id);

        if (!$transfer) {
            throw new RuntimeException(__('perfume.error_transfer_not_found'));
        }

        $this->transfers->approve($transfer, $userId);
    }

    private function rejectStockTransfer(int $id, ?int $userId, string $notes): void
    {
        $transfer = StockTransfer::query()->find($id);

        if (!$transfer) {
            throw new RuntimeException(__('perfume.error_transfer_not_found'));
        }

        $this->transfers->reject($transfer, $userId, $notes);
    }

    private function productLabel(?Product $product): string
    {
        if (!$product) {
            return '-';
        }

        $code = trim((string) $product->product_code);

        return $code !== ''
            ? e($code) . ' - ' . e((string) $product->name)
            : e((string) $product->name);
    }

    private function userName(mixed $user): string
    {
        if (!$user) {
            return '-';
        }

        return (string) ($user->full_name ?: $user->user_name ?: '-');
    }

    private function formatQty(float $value): string
    {
        $formatted = rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');

        return $formatted === '' || $formatted === '-0' ? '0' : $formatted;
    }

    private function formatMoney(float $value): string
    {
        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}
