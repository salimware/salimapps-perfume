<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PosPayment;
use App\Models\PosShift;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Layanan manajemen sesi kasir (Shift) dan rekonsiliasi laci kas (Cash Drawer).
 */
class PosShiftService
{
    /**
     * Buka shift kasir baru. Kasir tidak boleh memiliki 2 shift aktif sekaligus.
     */
    public function openShift(int $userId, float $openingCash = 0.0, ?string $notes = null, ?int $locationId = null): PosShift
    {
        $existing = $this->getActiveShift($userId);
        if ($existing) {
            throw new RuntimeException("Kasir masih memiliki shift aktif ({$existing->shift_no}). Tutup shift lama terlebih dahulu.");
        }

        if ($openingCash < 0) {
            throw new RuntimeException('Modal awal kasir tidak boleh negatif.');
        }

        $shiftNo = 'SFT-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);

        return PosShift::create([
            'shift_no' => $shiftNo,
            'user_id' => $userId,
            'location_id' => $locationId ?? \App\Models\Location::defaultWarehouseId(),
            'opening_cash' => round($openingCash, 2),
            'closing_cash' => 0.00,
            'closing_cash_actual' => null,
            'cash_difference' => 0.00,
            'total_sales' => 0.00,
            'total_transactions' => 0,
            'status' => PosShift::STATUS_OPEN,
            'opened_at' => now(),
            'notes' => $notes,
        ]);
    }

    /**
     * Ambil shift aktif milik user tertentu.
     */
    public function getActiveShift(int $userId): ?PosShift
    {
        return PosShift::query()
            ->where('user_id', $userId)
            ->where('status', PosShift::STATUS_OPEN)
            ->latest('id')
            ->first();
    }

    /**
     * Tutup shift dan hitung rekonsiliasi kas.
     */
    public function closeShift(int $shiftId, float $actualCash, ?string $notes = null): PosShift
    {
        return DB::transaction(function () use ($shiftId, $actualCash, $notes): PosShift {
            $shift = PosShift::query()->lockForUpdate()->find($shiftId);

            if (!$shift) {
                throw new RuntimeException("Shift ID {$shiftId} tidak ditemukan.");
            }

            if ($shift->status === PosShift::STATUS_CLOSED) {
                throw new RuntimeException("Shift {$shift->shift_no} sudah ditutup sebelumnya.");
            }

            $summary = $this->getShiftSummary($shiftId);

            // Total kas sistem = modal awal + penjualan tunai (dikurangi kembalian)
            $expectedCash = round((float) $shift->opening_cash + $summary['cash_in'], 2);
            $actualCashRounded = round($actualCash, 2);
            $cashDifference = round($actualCashRounded - $expectedCash, 2); // positif = lebih, negatif = kurang

            $shift->closing_cash = $expectedCash;
            $shift->closing_cash_actual = $actualCashRounded;
            $shift->cash_difference = $cashDifference;
            $shift->total_sales = $summary['total_sales'];
            $shift->total_transactions = $summary['total_transactions'];
            $shift->status = PosShift::STATUS_CLOSED;
            $shift->closed_at = now();

            if ($notes !== null && $notes !== '') {
                $shift->notes = trim((string) $shift->notes . "\n[Tutup]: " . $notes);
            }

            $shift->save();

            return $shift->refresh();
        });
    }

    /**
     * Ringkasan performa finansial shift.
     *
     * @return array{
     *   total_sales: float,
     *   total_transactions: int,
     *   cash_in: float,
     *   qris_in: float,
     *   transfer_in: float,
     *   card_in: float,
     *   expected_cash: float,
     *   opening_cash: float
     * }
     */
    public function getShiftSummary(int $shiftId): array
    {
        $shift = PosShift::query()->findOrFail($shiftId);

        $orderIds = SalesOrder::query()
            ->where('shift_id', $shiftId)
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->pluck('id')
            ->all();

        $totalSales = (float) SalesOrder::query()
            ->whereIn('id', $orderIds)
            ->sum('grand_total');

        $totalTransactions = count($orderIds);

        $payments = PosPayment::query()
            ->whereIn('sales_order_id', $orderIds)
            ->selectRaw('method, SUM(amount) as total')
            ->groupBy('method')
            ->pluck('total', 'method')
            ->all();

        $totalChange = (float) SalesOrder::query()
            ->whereIn('id', $orderIds)
            ->sum('change_amount');

        $grossCash = (float) ($payments[PosPayment::METHOD_CASH] ?? 0.0);
        $netCashIn = max(0.0, round($grossCash - $totalChange, 2));

        $expectedCash = round((float) $shift->opening_cash + $netCashIn, 2);

        return [
            'total_sales' => round($totalSales, 2),
            'total_transactions' => $totalTransactions,
            'cash_in' => $netCashIn,
            'qris_in' => round((float) ($payments[PosPayment::METHOD_QRIS] ?? 0.0), 2),
            'transfer_in' => round((float) ($payments[PosPayment::METHOD_TRANSFER] ?? 0.0), 2),
            'card_in' => round((float) ($payments[PosPayment::METHOD_CARD] ?? 0.0), 2),
            'expected_cash' => $expectedCash,
            'opening_cash' => round((float) $shift->opening_cash, 2),
        ];
    }
}
