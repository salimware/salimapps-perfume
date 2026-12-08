<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\InterEntityPayment;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Penyelesaian piutang/hutang antar-entitas untuk penjualan internal
 * gudang -> outlet dengan settlement_status = unpaid.
 *
 * Setiap pembayaran:
 * - Mencatat baris pada `inter_entity_payments` (append-only).
 * - Menambah `paid_amount` pada sales_order internal.
 * - Menggeser `payment_status` unpaid -> partial -> paid dan
 *   `settlement_status` unpaid -> paid bila lunas.
 */
class InterEntitySettlementService
{
    public function recordPayment(array $payload, ?int $userId = null): InterEntityPayment
    {
        return DB::transaction(function () use ($payload, $userId): InterEntityPayment {
            $orderId = (int) ($payload['sales_order_id'] ?? 0);
            if ($orderId <= 0) {
                throw new RuntimeException('Faktur penjualan internal wajib disertakan.');
            }

            /** @var SalesOrder|null $order */
            $order = SalesOrder::query()->lockForUpdate()->find($orderId);
            if (!$order) {
                throw new RuntimeException("Faktur #{$orderId} tidak ditemukan.");
            }

            if (!$order->isInternalSale()) {
                throw new RuntimeException('Penyelesaian antar-entitas hanya berlaku untuk penjualan internal.');
            }

            if ($order->status === SalesOrder::STATUS_VOID) {
                throw new RuntimeException("Faktur yang dibatalkan tidak dapat menerima pembayaran ({$order->order_no}).");
            }

            if ($order->settlement_status === SalesOrder::SETTLEMENT_PAID) {
                throw new RuntimeException("Faktur {$order->order_no} sudah lunas (kliring internal).");
            }

            $remaining = max(0.0, round((float) $order->grand_total - (float) $order->paid_amount, 2));
            if ($remaining <= 0.0) {
                throw new RuntimeException("Faktur {$order->order_no} sudah lunas sepenuhnya.");
            }

            $amount = round((float) ($payload['amount'] ?? 0.0), 2);
            if ($amount <= 0.0) {
                throw new RuntimeException('Nominal pembayaran harus lebih besar dari Rp 0.');
            }

            if ($amount > $remaining) {
                throw new RuntimeException(
                    'Nominal pembayaran (Rp ' . number_format($amount, 0, ',', '.') .
                    ') melebihi sisa tagihan faktur (Rp ' . number_format($remaining, 0, ',', '.') . ').'
                );
            }

            $receiverId = (int) ($payload['receiver_location_id'] ?? $order->location_id ?? 0);
            $payerId = (int) ($payload['payer_location_id'] ?? $order->buyer_location_id ?? 0);
            if ($receiverId <= 0 || $payerId <= 0) {
                throw new RuntimeException('Lokasi kreditur (gudang) dan debitur (outlet) wajib valid.');
            }

            $method = (string) ($payload['payment_method'] ?? InterEntityPayment::METHOD_CLEARING);
            if (!array_key_exists($method, InterEntityPayment::METHODS)) {
                throw new RuntimeException('Metode pembayaran antar-entitas tidak valid.');
            }

            $paymentDate = !empty($payload['payment_date'])
                ? (string) $payload['payment_date']
                : now()->toDateString();

            $payment = InterEntityPayment::create([
                'payment_no' => $this->generatePaymentNo(),
                'sales_order_id' => (int) $order->id,
                'receiver_location_id' => $receiverId,
                'payer_location_id' => $payerId,
                'payment_date' => $paymentDate,
                'amount' => $amount,
                'payment_method' => $method,
                'reference_no' => $payload['reference_no'] ?? null,
                'notes' => $payload['notes'] ?? null,
                'created_by' => $userId ?? auth()->id(),
            ]);

            // Geser saldo & status faktur internal.
            $newPaid = round((float) $order->paid_amount + $amount, 2);
            $order->paid_amount = $newPaid;

            if ($newPaid >= (float) $order->grand_total) {
                $order->payment_status = SalesOrder::PAYMENT_PAID;
                $order->settlement_status = SalesOrder::SETTLEMENT_PAID;
            } elseif ($newPaid > 0.0) {
                $order->payment_status = SalesOrder::PAYMENT_PARTIAL;
            } else {
                $order->payment_status = SalesOrder::PAYMENT_UNPAID;
            }
            $order->save();

            return $payment->load(['salesOrder', 'receiver', 'payer', 'creator']);
        });
    }

    /**
     * Total piutang internal yang belum diselesaikan oleh sebuah outlet
     * (debitur) — termasuk seluruh faktur internal unpaid.
     */
    public function outletBalance(int $outletId): float
    {
        return (float) SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)
            ->where('buyer_location_id', $outletId)
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->where('settlement_status', '!=', SalesOrder::SETTLEMENT_PAID)
            ->selectRaw('COALESCE(SUM(grand_total - paid_amount), 0) as balance')
            ->value('balance');
    }

    /**
     * Total hutang internal yang harus dibayar gudang (kreditur) oleh seluruh outlet.
     */
    public function warehouseBalance(int $warehouseId): float
    {
        return (float) SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_INTERNAL_SALE)
            ->where('location_id', $warehouseId)
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->where('settlement_status', '!=', SalesOrder::SETTLEMENT_PAID)
            ->selectRaw('COALESCE(SUM(grand_total - paid_amount), 0) as balance')
            ->value('balance');
    }

    private function generatePaymentNo(): string
    {
        do {
            $candidate = 'IEP-' . now()->format('YmdHis') . '-'
                . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (InterEntityPayment::query()->where('payment_no', $candidate)->exists());

        return $candidate;
    }
}
