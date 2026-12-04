<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\Customer;
use App\Models\PosPayment;
use App\Models\ReceivablePayment;
use App\Models\SalesOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Layanan manajemen piutang usaha (Accounts Receivable), pembayaran cicilan, dan laporan umur piutang (Aging).
 */
class ReceivableService
{
    /**
     * Catat pembayaran piutang / cicilan faktur grosir.
     *
     * @param  array<string, mixed>  $payload
     */
    public function recordPayment(array $payload, ?int $userId = null): ReceivablePayment
    {
        return DB::transaction(function () use ($payload, $userId): ReceivablePayment {
            $salesOrderId = (int) ($payload['sales_order_id'] ?? 0);
            if ($salesOrderId <= 0) {
                throw new RuntimeException('ID Faktur Penjualan wajib disertakan.');
            }

            /** @var SalesOrder|null $order */
            $order = SalesOrder::query()->lockForUpdate()->find($salesOrderId);
            if (!$order) {
                throw new RuntimeException("Faktur ID #{$salesOrderId} tidak ditemukan.");
            }

            if ($order->status === SalesOrder::STATUS_VOID) {
                throw new RuntimeException("Tidak dapat menerima pembayaran untuk faktur yang telah dibatalkan ({$order->order_no}).");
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
                    "Nominal pembayaran (Rp " . number_format($amount, 0, ',', '.') .
                    ") melebihi sisa tagihan faktur (Rp " . number_format($remaining, 0, ',', '.') . ")."
                );
            }

            $payDate = !empty($payload['payment_date']) ? (string) $payload['payment_date'] : now()->toDateString();
            $method = (string) ($payload['payment_method'] ?? ReceivablePayment::METHOD_TRANSFER);
            $payNo = 'PAY-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);

            // Cegah duplikasi submit: tolak bila dalam 5 detik terakhir sudah tercatat
            // pembayaran identik (faktur, tanggal, nominal, metode, referensi) yang sama.
            $duplicate = ReceivablePayment::query()
                ->where('sales_order_id', $order->id)
                ->where('payment_date', $payDate)
                ->where('amount', $amount)
                ->where('payment_method', $method)
                ->where('reference_no', $payload['reference_no'] ?? null)
                ->where('created_at', '>=', now()->subSeconds(5))
                ->exists();

            if ($duplicate) {
                throw new RuntimeException(
                    "Pembayaran cicilan faktur {$order->order_no} baru saja disimpan. Menunggu penyimpanan sebelumnya selesai; jangan tekan tombol simpan berulang kali."
                );
            }

            $payment = ReceivablePayment::create([
                'payment_no' => $payNo,
                'sales_order_id' => $order->id,
                'customer_id' => (int) $order->customer_id,
                'payment_date' => $payDate,
                'amount' => $amount,
                'payment_method' => $method,
                'reference_no' => $payload['reference_no'] ?? null,
                'destination_account' => $payload['destination_account'] ?? 'Kas / Rekening Toko',
                'notes' => $payload['notes'] ?? null,
                'created_by' => $userId ?? auth()->id(),
            ]);

            // Sinkronkan juga ke pos_payments
            PosPayment::create([
                'sales_order_id' => $order->id,
                'method' => $method,
                'amount' => $amount,
                'reference_no' => $payload['reference_no'] ?? null,
            ]);

            // Update status dan paid_amount pada faktur
            $newPaid = round((float) $order->paid_amount + $amount, 2);
            $order->paid_amount = $newPaid;

            if ($newPaid >= (float) $order->grand_total) {
                $order->payment_status = SalesOrder::PAYMENT_PAID;
            } else {
                $order->payment_status = SalesOrder::PAYMENT_PARTIAL;
            }

            $order->save();

            ActivityLog::record(
                'receivable_payment',
                'wholesale_receivable',
                "Penerimaan pembayaran piutang faktur #{$order->order_no} sebesar Rp " . number_format($amount, 0, ',', '.') . " via {$method}",
                null,
                $payment->toArray()
            );

            return $payment->refresh();
        });
    }

    /**
     * Dapatkan ringkasan piutang pelanggan tertentu (Buku Pembantu Piutang Reseller).
     *
     * @return array<string, mixed>
     */
    public function getCustomerReceivableSummary(int $customerId): array
    {
        /** @var Customer $customer */
        $customer = Customer::query()->findOrFail($customerId);

        $orders = SalesOrder::query()
            ->with(['payments', 'receivablePayments'])
            ->where('customer_id', $customerId)
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->orderByDesc('order_date')
            ->get();

        $totalInvoiced = 0.0;
        $totalPaid = 0.0;
        $currentDebt = 0.0;
        $overdueDebt = 0.0;
        $today = now()->toDateString();

        $openInvoices = [];

        foreach ($orders as $o) {
            $gt = (float) $o->grand_total;
            $pd = (float) $o->paid_amount;
            $rem = max(0.0, round($gt - $pd, 2));

            $totalInvoiced += $gt;
            $totalPaid += $pd;
            $currentDebt += $rem;

            $isOverdue = false;
            if ($rem > 0 && $o->due_date && $o->due_date->format('Y-m-d') < $today) {
                $overdueDebt += $rem;
                $isOverdue = true;
            }

            if ($rem > 0) {
                $openInvoices[] = [
                    'id' => $o->id,
                    'order_no' => $o->order_no,
                    'order_date' => $o->order_date?->format('d/m/Y') ?? '-',
                    'due_date' => $o->due_date?->format('d/m/Y') ?? '-',
                    'grand_total' => $gt,
                    'paid_amount' => $pd,
                    'remaining' => $rem,
                    'payment_status' => $o->payment_status,
                    'is_overdue' => $isOverdue,
                    'days_overdue' => $isOverdue && $o->due_date ? Carbon::parse($today)->diffInDays($o->due_date) : 0,
                ];
            }
        }

        $creditLimit = (float) $customer->credit_limit;
        $remainingCredit = $creditLimit > 0 ? max(0.0, round($creditLimit - $currentDebt, 2)) : 0.0;

        return [
            'customer' => $customer,
            'total_invoiced' => round($totalInvoiced, 2),
            'total_paid' => round($totalPaid, 2),
            'current_debt' => round($currentDebt, 2),
            'overdue_debt' => round($overdueDebt, 2),
            'credit_limit' => $creditLimit,
            'remaining_credit' => $remainingCredit,
            'open_invoices' => $openInvoices,
            'all_orders' => $orders,
        ];
    }

    /**
     * Hitung laporan umur piutang usaha (Aging Receivables Report).
     *
     * @return array{
     *   summary: array{
     *     total_receivable: float,
     *     current: float,
     *     bracket_1_30: float,
     *     bracket_31_60: float,
     *     bracket_over_60: float
     *   },
     *   customers: list<array<string, mixed>>
     * }
     */
    public function getAgingReport(): array
    {
        $today = Carbon::today();

        $openOrders = SalesOrder::query()
            ->with('customer')
            ->where('status', '!=', SalesOrder::STATUS_VOID)
            ->where('payment_status', '!=', SalesOrder::PAYMENT_PAID)
            ->whereNotNull('customer_id')
            ->get();

        $totalReceivable = 0.0;
        $totalCurrent = 0.0;
        $total1to30 = 0.0;
        $total31to60 = 0.0;
        $totalOver60 = 0.0;

        $byCustomer = [];

        foreach ($openOrders as $order) {
            $rem = max(0.0, round((float) $order->grand_total - (float) $order->paid_amount, 2));
            if ($rem <= 0.0) {
                continue;
            }

            $cid = (int) $order->customer_id;
            if (!isset($byCustomer[$cid])) {
                $c = $order->customer;
                $byCustomer[$cid] = [
                    'customer_id' => $cid,
                    'customer_name' => $c?->customer_name ?? $order->customer_name ?? "Pelanggan #{$cid}",
                    'phone' => $c?->phone ?? '',
                    'credit_limit' => (float) ($c?->credit_limit ?? 0.0),
                    'total_receivable' => 0.0,
                    'current' => 0.0,
                    'bracket_1_30' => 0.0,
                    'bracket_31_60' => 0.0,
                    'bracket_over_60' => 0.0,
                    'invoices_count' => 0,
                ];
            }

            $byCustomer[$cid]['total_receivable'] += $rem;
            $byCustomer[$cid]['invoices_count']++;
            $totalReceivable += $rem;

            $dueDate = $order->due_date ? Carbon::parse($order->due_date) : null;

            if (!$dueDate || $dueDate->gte($today)) {
                // Belum jatuh tempo / Lancar
                $byCustomer[$cid]['current'] += $rem;
                $totalCurrent += $rem;
            } else {
                $daysOverdue = $dueDate->diffInDays($today);

                if ($daysOverdue <= 30) {
                    $byCustomer[$cid]['bracket_1_30'] += $rem;
                    $total1to30 += $rem;
                } elseif ($daysOverdue <= 60) {
                    $byCustomer[$cid]['bracket_31_60'] += $rem;
                    $total31to60 += $rem;
                } else {
                    $byCustomer[$cid]['bracket_over_60'] += $rem;
                    $totalOver60 += $rem;
                }
            }
        }

        // Bulatkan semua nominal
        foreach ($byCustomer as &$row) {
            $row['total_receivable'] = round((float) $row['total_receivable'], 2);
            $row['current'] = round((float) $row['current'], 2);
            $row['bracket_1_30'] = round((float) $row['bracket_1_30'], 2);
            $row['bracket_31_60'] = round((float) $row['bracket_31_60'], 2);
            $row['bracket_over_60'] = round((float) $row['bracket_over_60'], 2);
        }
        unset($row);

        // Urutkan dari yang piutangnya paling besar
        usort($byCustomer, fn($a, $b) => $b['total_receivable'] <=> $a['total_receivable']);

        return [
            'summary' => [
                'total_receivable' => round($totalReceivable, 2),
                'current' => round($totalCurrent, 2),
                'bracket_1_30' => round($total1to30, 2),
                'bracket_31_60' => round($total31to60, 2),
                'bracket_over_60' => round($totalOver60, 2),
            ],
            'customers' => array_values($byCustomer),
        ];
    }

    /**
     * Buat format template pesan pengingat tagihan via WhatsApp.
     */
    public function generateWhatsAppReminderMessage(SalesOrder $order, ?string $storeName = null, ?string $bankInfo = null): string
    {
        $store = $storeName ?: (Config::getConfig('config_company') ?: 'SalimApps Perfume');
        $bank = $bankInfo ?: (Config::getConfig('config_bank_info') ?: 'BCA 1234567890 a.n Toko Salim');
        $customerName = $order->customer_name ?: ($order->customer?->customer_name ?? 'Pelanggan');

        $remaining = max(0.0, round((float) $order->grand_total - (float) $order->paid_amount, 2));
        $formattedRemaining = 'Rp ' . number_format($remaining, 0, ',', '.');
        $dueDateStr = $order->due_date ? $order->due_date->format('d/m/Y') : 'Segera';

        $msg = "Halo Yth. {$customerName},\n\n";
        $msg .= "Kami dari *{$store}* menginformasikan tagihan faktur pesanan grosir Anda:\n";
        $msg .= "• No. Faktur: *{$order->order_no}*\n";
        $msg .= "• Tanggal Order: " . ($order->order_date ? $order->order_date->format('d/m/Y') : '-') . "\n";
        $msg .= "• Jatuh Tempo: *{$dueDateStr}*\n";
        $msg .= "• Sisa Tagihan: *{$formattedRemaining}*\n\n";
        $msg .= "Pembayaran dapat ditransfer melalui:\n*{$bank}*\n\n";
        $msg .= "Mohon kirimkan bukti transfer setelah pembayaran dilakukan. Terima kasih atas kerja sama dan kemitraannya bersama {$store}.";

        return $msg;
    }
}
