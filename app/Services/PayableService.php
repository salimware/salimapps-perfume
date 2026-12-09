<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\GoodsReceipt;
use App\Models\PayablePayment;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PayableService
{
    public function __construct(
        private readonly LocationContext $locations,
    ) {
    }

    /**
     * Mencatat pembayaran hutang dagang atas faktur penerimaan barang (GRN).
     *
     * @param array{
     *     goods_receipt_id: int,
     *     amount: float,
     *     payment_date?: string,
     *     payment_method: string,
     *     source_account?: string|null,
     *     reference_no?: string|null,
     *     notes?: string|null
     * } $data
     */
    public function recordPayment(array $data, int $userId): PayablePayment
    {
        $amount = (float) ($data['amount'] ?? 0);
        if ($amount <= 0) {
            throw new RuntimeException('Nominal pembayaran harus lebih besar dari nol.');
        }

        return DB::transaction(function () use ($data, $amount, $userId): PayablePayment {
            $grn = GoodsReceipt::query()->lockForUpdate()->find($data['goods_receipt_id']);

            if (!$grn) {
                throw new RuntimeException('Faktur penerimaan barang tidak ditemukan.');
            }

            // Guard gudang: hutang dagang milik entitas gudang, bukan outlet.
            $this->locations->assertWarehouseAccess(
                $grn->location_id !== null ? (int) $grn->location_id : null
            );

            if ($grn->status === GoodsReceipt::STATUS_CANCELLED) {
                throw new RuntimeException('Tidak dapat mencatat pembayaran pada penerimaan yang telah dibatalkan.');
            }

            if ($grn->status !== GoodsReceipt::STATUS_RECEIVED) {
                throw new RuntimeException('Pembayaran hanya dapat dicatat setelah GRN disetujui.');
            }

            $remaining = (float) $grn->remaining_debt;
            if ($amount > ($remaining + 0.01)) {
                throw new RuntimeException(
                    "Nominal pembayaran (Rp " . number_format($amount, 0, ',', '.') . ") " .
                    "melebihi sisa hutang faktur (Rp " . number_format($remaining, 0, ',', '.') . ")."
                );
            }

            $paymentNo = $this->generatePaymentNo();
            $paymentDate = !empty($data['payment_date']) ? Carbon::parse($data['payment_date']) : Carbon::today();

            $payment = PayablePayment::create([
                'payment_no' => $paymentNo,
                'goods_receipt_id' => $grn->id,
                'supplier_id' => $grn->supplier_id,
                'payment_date' => $paymentDate,
                'amount' => $amount,
                'payment_method' => $data['payment_method'] ?? 'transfer',
                'source_account' => $data['source_account'] ?? null,
                'reference_no' => $data['reference_no'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            // Update status & saldo faktur GRN
            $newPaid = round((float) $grn->paid_amount + $amount, 2);
            $grn->paid_amount = $newPaid;
            $grn->payment_status = ($newPaid >= (float) $grn->invoice_amount)
                ? GoodsReceipt::PAYMENT_PAID
                : GoodsReceipt::PAYMENT_PARTIAL;
            $grn->save();

            // Kurangi saldo hutang berjalan pada supplier
            $supplier = Supplier::query()->lockForUpdate()->find($grn->supplier_id);
            if ($supplier) {
                $supplier->decrement('current_debt', min($amount, (float) $supplier->current_debt));
            }

            return $payment;
        });
    }

    /**
     * Menghasilkan Laporan Umur Hutang (Aging Report) 4 kelompok standar akuntansi.
     */
    public function getAgingReport(): array
    {
        $today = Carbon::today();

        $openReceipts = GoodsReceipt::query()
            ->with('supplier')
            ->where('status', GoodsReceipt::STATUS_RECEIVED)
            ->whereIn('payment_status', [GoodsReceipt::PAYMENT_UNPAID, GoodsReceipt::PAYMENT_PARTIAL])
            ->tap(fn ($q) => $this->locations->scope($q))
            ->get();

        $summary = [
            'current' => 0.0,
            'bracket_1_30' => 0.0,
            'bracket_31_60' => 0.0,
            'bracket_over_60' => 0.0,
            'total_payable' => 0.0,
        ];

        $supplierMap = [];

        foreach ($openReceipts as $rec) {
            $rem = (float) $rec->remaining_debt;
            if ($rem <= 0) {
                continue;
            }

            $supId = (int) $rec->supplier_id;
            if (!isset($supplierMap[$supId])) {
                $supplierMap[$supId] = [
                    'supplier_id' => $supId,
                    'supplier_code' => $rec->supplier?->supplier_code ?? '-',
                    'supplier_name' => $rec->supplier?->name ?? 'Pemasok #' . $supId,
                    'phone' => $rec->supplier?->phone ?? '',
                    'payment_terms_days' => (int) ($rec->supplier?->payment_terms_days ?? 0),
                    'bank_info' => trim(($rec->supplier?->bank_name ?? '') . ' ' . ($rec->supplier?->bank_account_no ?? '')),
                    'total_payable' => 0.0,
                    'current' => 0.0,
                    'bracket_1_30' => 0.0,
                    'bracket_31_60' => 0.0,
                    'bracket_over_60' => 0.0,
                    'receipts_count' => 0,
                ];
            }

            $supplierMap[$supId]['receipts_count']++;
            $supplierMap[$supId]['total_payable'] += $rem;
            $summary['total_payable'] += $rem;

            if (!$rec->due_date || $rec->due_date->gte($today)) {
                $supplierMap[$supId]['current'] += $rem;
                $summary['current'] += $rem;
            } else {
                $days = (int) $rec->due_date->diffInDays($today);
                if ($days <= 30) {
                    $supplierMap[$supId]['bracket_1_30'] += $rem;
                    $summary['bracket_1_30'] += $rem;
                } elseif ($days <= 60) {
                    $supplierMap[$supId]['bracket_31_60'] += $rem;
                    $summary['bracket_31_60'] += $rem;
                } else {
                    $supplierMap[$supId]['bracket_over_60'] += $rem;
                    $summary['bracket_over_60'] += $rem;
                }
            }
        }

        return [
            'summary' => $summary,
            'suppliers' => array_values($supplierMap),
        ];
    }

    /**
     * Ringkasan Buku Pembantu Hutang Supplier (Statement of Account).
     */
    public function getSupplierPayableSummary(int $supplierId): array
    {
        $supplier = Supplier::query()->findOrFail($supplierId);
        $today = Carbon::today();

        $openReceipts = GoodsReceipt::query()
            ->with(['items.product', 'items.unit'])
            ->where('supplier_id', $supplierId)
            ->where('status', GoodsReceipt::STATUS_RECEIVED)
            ->whereIn('payment_status', [GoodsReceipt::PAYMENT_UNPAID, GoodsReceipt::PAYMENT_PARTIAL])
            ->tap(fn ($q) => $this->locations->scope($q))
            ->orderBy('due_date', 'asc')
            ->get();

        $allReceipts = GoodsReceipt::query()
            ->where('supplier_id', $supplierId)
            ->tap(fn ($q) => $this->locations->scope($q))
            ->orderBy('receipt_date', 'desc')
            ->take(20)
            ->get();

        $payments = PayablePayment::query()
            ->with('goodsReceipt')
            ->where('supplier_id', $supplierId)
            ->whereIn('goods_receipt_id', GoodsReceipt::query()
                ->select('id')
                ->tap(fn ($q) => $this->locations->scope($q)))
            ->orderBy('payment_date', 'desc')
            ->take(20)
            ->get();

        $totalDebt = 0.0;
        $overdueDebt = 0.0;
        $openInvoicesData = [];

        foreach ($openReceipts as $rec) {
            $rem = (float) $rec->remaining_debt;
            $totalDebt += $rem;

            $isOverdue = $rec->isOverdue();
            if ($isOverdue) {
                $overdueDebt += $rem;
            }

            $openInvoicesData[] = [
                'id' => $rec->id,
                'grn_no' => $rec->grn_no,
                'supplier_delivery_note' => $rec->supplier_delivery_note,
                'supplier_invoice_no' => $rec->supplier_invoice_no,
                'receipt_date' => $rec->receipt_date ? $rec->receipt_date->format('d/m/Y') : '-',
                'due_date' => $rec->due_date ? $rec->due_date->format('d/m/Y') : 'Tunai Langsung',
                'invoice_amount' => (float) $rec->invoice_amount,
                'paid_amount' => (float) $rec->paid_amount,
                'remaining' => $rem,
                'payment_status' => $rec->payment_status,
                'is_overdue' => $isOverdue,
                'days_overdue' => $rec->getDaysOverdue(),
            ];
        }

        return [
            'supplier' => $supplier,
            'current_debt' => $totalDebt,
            'overdue_debt' => $overdueDebt,
            'open_receipts' => $openInvoicesData,
            'all_receipts' => $allReceipts,
            'payments' => $payments,
        ];
    }

    public function generatePaymentNo(): string
    {
        $prefix = 'PAY-AP-' . date('YmdHis') . '-';
        return $prefix . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
    }
}
