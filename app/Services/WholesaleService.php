<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerSegment;
use App\Models\DeliveryOrder;
use App\Models\DeliveryOrderItem;
use App\Models\Location;
use App\Models\PosPayment;
use App\Models\Product;
use App\Models\ReceivablePayment;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Layanan operasional penjualan grosir B2B, surat jalan (DO), dan tempo.
 */
class WholesaleService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly SalesService $salesService,
        private readonly PricingService $pricing,
        private readonly LocationContext $locations,
    ) {
    }

    /**
     * Buat Pesanan Penjualan Grosir B2B (Sales Order).
     *
     * @param  array<string, mixed>  $payload
     */
    public function createWholesaleOrder(array $payload, ?int $userId = null): SalesOrder
    {
        return DB::transaction(function () use ($payload, $userId): SalesOrder {
            $customerId = (int) ($payload['customer_id'] ?? 0);
            if ($customerId <= 0) {
                throw new RuntimeException('Pelanggan grosir B2B wajib dipilih.');
            }

            /** @var Customer|null $customer */
            $customer = Customer::query()->lockForUpdate()->find($customerId);
            if (!$customer) {
                throw new RuntimeException("Data pelanggan #{$customerId} tidak ditemukan.");
            }

            $locationId = $this->resolveWholesaleLocation($payload, $customer);
            $segmentId = $this->pricing->segmentIdForCustomer($customer);

            $itemsData = (array) ($payload['items'] ?? []);
            if (count($itemsData) === 0) {
                throw new RuntimeException('Pesanan grosir harus memiliki minimal 1 item produk.');
            }

            $orderDate = !empty($payload['order_date']) ? (string) $payload['order_date'] : now()->toDateString();
            $dueDate = !empty($payload['due_date']) ? (string) $payload['due_date'] : null;

            // Jika due_date kosong tapi customer punya default terms days, hitung otomatis
            if ($dueDate === null && (int) $customer->payment_terms_days > 0) {
                $dueDate = now()->parse($orderDate)->addDays((int) $customer->payment_terms_days)->toDateString();
            }

            $orderNo = $this->generateOrderNo();

            // Hitung subtotal dan siapkan baris item
            $lines = [];
            $subtotal = 0.0;
            $requirements = [];

            foreach ($itemsData as $idx => $line) {
                $productId = (int) ($line['product_id'] ?? 0);
                if ($productId <= 0) {
                    throw new RuntimeException("Item baris ke-" . ($idx + 1) . " tidak memiliki produk valid.");
                }

                /** @var Product|null $product */
                $product = Product::query()->with(['baseUnit', 'costComponentLines'])->lockForUpdate()->find($productId);
                if (!$product) {
                    throw new RuntimeException("Produk ID #{$productId} tidak ditemukan.");
                }

                $qty = max(0.0001, (float) ($line['quantity'] ?? 1.0));
                $unitPrice = isset($line['unit_price']) && is_numeric($line['unit_price'])
                    ? max(0.0, (float) $line['unit_price'])
                    : $this->pricing->resolve($product, $segmentId, $locationId, $qty);

                $lineDiscount = max(0.0, (float) ($line['discount_amount'] ?? 0.0));
                $lineSubtotal = max(0.0, round(($qty * $unitPrice) - $lineDiscount, 2));

                $subtotal += $lineSubtotal;

                $lines[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $lineDiscount,
                    'subtotal' => $lineSubtotal,
                    'bottle_label' => $line['bottle_label'] ?? null,
                ];

                $requirements[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                ];
            }

            // Validasi ketersediaan stok
            $shortages = $this->inventory->checkAvailability($requirements, $locationId);
            if (count($shortages) > 0) {
                $names = [];
                foreach ($shortages as $s) {
                    $names[] = "Produk #{$s['product_id']} (butuh {$s['required']}, sisa {$s['available']}, kurang {$s['shortage']})";
                }
                throw new RuntimeException('Stok gudang tidak mencukupi untuk pesanan grosir: ' . implode('; ', $names));
            }

            $orderDiscount = max(0.0, (float) ($payload['discount_amount'] ?? 0.0));
            $taxAmount = max(0.0, (float) ($payload['tax_amount'] ?? 0.0));
            $shippingCost = max(0.0, (float) ($payload['shipping_cost'] ?? 0.0));
            $grandTotal = max(0.0, round($subtotal - $orderDiscount + $taxAmount + $shippingCost, 2));

            // Cek pembayaran awal / DP jika ada
            $paidAmount = max(0.0, (float) ($payload['paid_amount'] ?? 0.0));
            if ($paidAmount > $grandTotal) {
                $paidAmount = $grandTotal;
            }

            $unpaidAmount = max(0.0, round($grandTotal - $paidAmount, 2));

            // Validasi limit kredit pelanggan grosir
            $creditLimit = (float) $customer->credit_limit;
            if ($creditLimit > 0.0 && $unpaidAmount > 0.0) {
                $currentDebt = $customer->getTotalReceivable();
                $totalProjectedDebt = round($currentDebt + $unpaidAmount, 2);

                $allowOverlimit = !empty($payload['allow_overlimit']);
                if ($totalProjectedDebt > $creditLimit && !$allowOverlimit) {
                    $over = round($totalProjectedDebt - $creditLimit, 2);
                    throw new RuntimeException(
                        "Pesanan melebihi limit plafon piutang pelanggan! Plafon: Rp " . number_format($creditLimit, 0, ',', '.') .
                        ", Piutang Berjalan: Rp " . number_format($currentDebt, 0, ',', '.') .
                        ", Tagihan Baru: Rp " . number_format($unpaidAmount, 0, ',', '.') .
                        " (Kelebihan Plafon: Rp " . number_format($over, 0, ',', '.') . "). Aktifkan opsi override plafon bila disetujui manajemen."
                    );
                }
            }

            $paymentStatus = SalesOrder::PAYMENT_UNPAID;
            if ($paidAmount >= $grandTotal && $grandTotal > 0.0) {
                $paymentStatus = SalesOrder::PAYMENT_PAID;
            } elseif ($paidAmount > 0.0) {
                $paymentStatus = SalesOrder::PAYMENT_PARTIAL;
            }

            // Buat master SalesOrder
            $order = SalesOrder::create([
                'order_no' => $orderNo,
                'reference_no' => $payload['reference_no'] ?? null,
                'order_type' => SalesOrder::TYPE_WHOLESALE,
                'customer_id' => $customer->customer_id,
                'segment_id' => $segmentId,
                'customer_name' => $customer->customer_name,
                'location_id' => $locationId,
                'user_id' => $userId ?? auth()->id(),
                'order_date' => $orderDate,
                'due_date' => $dueDate,
                'subtotal' => round($subtotal, 2),
                'discount_amount' => round($orderDiscount, 2),
                'tax_amount' => round($taxAmount, 2),
                'shipping_cost' => round($shippingCost, 2),
                'grand_total' => $grandTotal,
                'paid_amount' => $paidAmount,
                'change_amount' => 0.00,
                'payment_status' => $paymentStatus,
                'status' => SalesOrder::STATUS_CONFIRMED,
                'notes' => $payload['notes'] ?? null,
                'shipping_address' => $payload['shipping_address'] ?? $customer->address,
                'expedition' => $payload['expedition'] ?? null,
                'tracking_no' => $payload['tracking_no'] ?? null,
            ]);

            // Buat baris order item & potong stok via InventoryService
            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $unitCost = $product->full_cost;
                $lineQty = (float) $line['quantity'];

                SalesOrderItem::create([
                    'sales_order_id' => $order->id,
                    'product_id' => $product->id,
                    'item_type' => SalesOrderItem::TYPE_DIRECT,
                    'product_code' => $product->product_code,
                    'product_name' => $product->name,
                    'unit_symbol' => $product->baseUnit?->symbol ?? 'pcs',
                    'quantity' => $lineQty,
                    'unit_price' => $line['unit_price'],
                    'unit_cost' => round($unitCost, 2),
                    'discount_amount' => $line['discount_amount'],
                    'subtotal' => $line['subtotal'],
                    'subtotal_cost' => round($lineQty * $unitCost, 2),
                    'bottle_label' => $line['bottle_label'],
                ]);

                // Pengurangan stok inventaris append-only
                $this->inventory->stockOut(
                    productId: (int) $product->id,
                    qty: $lineQty,
                    referenceType: InventoryService::REF_WHOLESALE_INVOICE,
                    referenceId: (int) $order->id,
                    note: "Faktur Penjualan Grosir #{$order->order_no} - {$customer->customer_name}",
                    unitCost: $unitCost,
                    createdBy: $userId,
                    locationId: $locationId,
                );
            }

            // Catat pembayaran DP / awal jika ada
            if ($paidAmount > 0.0) {
                $payMethod = (string) ($payload['payment_method'] ?? ReceivablePayment::METHOD_TRANSFER);
                $this->recordInitialPayment($order, $paidAmount, $payMethod, $payload['payment_reference'] ?? null, $userId);
            }

            return $order->refresh();
        });
    }

    /**
     * Periksa apakah pesanan grosir boleh diedit.
     *
     * Aturan: status belum dibatalkan/selesai, belum ada surat jalan aktif,
     * dan belum ada pembayaran piutang (cicilan) selain DP awal saat order.
     */
    public function assertOrderEditable(SalesOrder $order): void
    {
        if ($order->status === SalesOrder::STATUS_VOID) {
            throw new RuntimeException("Faktur {$order->order_no} sudah dibatalkan dan tidak dapat diedit.");
        }

        if ($order->status === SalesOrder::STATUS_COMPLETED) {
            throw new RuntimeException("Faktur {$order->order_no} sudah selesai dan tidak dapat diedit.");
        }

        $activeDo = DeliveryOrder::query()
            ->where('sales_order_id', $order->id)
            ->where('status', '!=', DeliveryOrder::STATUS_CANCELLED)
            ->exists();

        if ($activeDo) {
            throw new RuntimeException("Faktur {$order->order_no} sudah memiliki Surat Jalan aktif. Batalkan surat jalan terlebih dahulu sebelum mengedit.");
        }

        // Jenis pembayaran hanya ada dua: DP awal (dibuat saat order) dan cicilan piutang.
        $hasInstalment = ReceivablePayment::query()
            ->where('sales_order_id', $order->id)
            ->where(function ($q): void {
                $q->where('notes', 'not like', '%Uang Muka%')
                    ->orWhereNull('notes');
            })
            ->exists();

        if ($hasInstalment) {
            throw new RuntimeException("Faktur {$order->order_no} sudah memiliki pembayaran piutang. Pembayaran harus dibatalkan terlebih dahulu sebelum mengedit.");
        }
    }

    /**
     * Perbarui pesanan grosir: stok lama dikembalikan (reversal append-only)
     * lalu item baru dipotong ulang, sesuai alur edit yang aman.
     *
     * @param  array<string, mixed>  $payload
     */
    public function updateWholesaleOrder(SalesOrder $order, array $payload, ?int $userId = null): SalesOrder
    {
        return DB::transaction(function () use ($order, $payload, $userId): SalesOrder {
            /** @var SalesOrder $order */
            $order = SalesOrder::query()->with('items')->lockForUpdate()->findOrFail($order->id);

            if ($order->order_type !== SalesOrder::TYPE_WHOLESALE) {
                throw new RuntimeException('Hanya faktur penjualan grosir yang dapat diedit.');
            }

            $this->assertOrderEditable($order);

            $customerId = (int) ($payload['customer_id'] ?? 0);
            if ($customerId <= 0) {
                throw new RuntimeException('Pelanggan grosir B2B wajib dipilih.');
            }

            /** @var Customer|null $customer */
            $customer = Customer::query()->lockForUpdate()->find($customerId);
            if (!$customer) {
                throw new RuntimeException("Data pelanggan #{$customerId} tidak ditemukan.");
            }

            $locationId = $this->resolveWholesaleLocation($payload, $customer);
            $segmentId = $this->pricing->segmentIdForCustomer($customer);

            $itemsData = (array) ($payload['items'] ?? []);
            if (count($itemsData) === 0) {
                throw new RuntimeException('Pesanan grosir harus memiliki minimal 1 item produk.');
            }

            // Saat edit, komposisi produk terkunci: setiap baris wajib memakai produk yang sudah ada di faktur.
            $originalProductIds = $order->items->pluck('product_id')->map(fn ($id) => (int) $id)->sort()->values()->all();
            $submittedProductIds = collect($itemsData)
                ->map(fn ($line) => (int) ($line['product_id'] ?? 0))
                ->sort()
                ->values()
                ->all();

            if ($originalProductIds !== $submittedProductIds) {
                throw new RuntimeException('Produk pada faktur yang sudah terbit tidak dapat diganti atau ditambah saat edit. Hanya jumlah (qty) dan harga satuan yang dapat diubah.');
            }

            // 1) Kembalikan stok & hapus item lama agar dihitung ulang dari nol.
            $this->inventory->reverseReference(
                referenceType: InventoryService::REF_WHOLESALE_INVOICE,
                referenceId: (int) $order->id,
                note: "Edit Faktur Grosir {$order->order_no}: pemulihan stok sebelum perubahan item",
            );

            SalesOrderItem::query()->where('sales_order_id', $order->id)->delete();

            $orderDate = !empty($payload['order_date']) ? (string) $payload['order_date'] : now()->toDateString();
            $dueDate = !empty($payload['due_date']) ? (string) $payload['due_date'] : null;

            if ($dueDate === null && (int) $customer->payment_terms_days > 0) {
                $dueDate = now()->parse($orderDate)->addDays((int) $customer->payment_terms_days)->toDateString();
            }

            // 2) Susun ulang baris item.
            $lines = [];
            $subtotal = 0.0;
            $requirements = [];

            foreach ($itemsData as $idx => $line) {
                $productId = (int) ($line['product_id'] ?? 0);
                if ($productId <= 0) {
                    throw new RuntimeException('Item baris ke-' . ($idx + 1) . ' tidak memiliki produk valid.');
                }

                /** @var Product|null $product */
                $product = Product::query()->with(['baseUnit', 'costComponentLines'])->lockForUpdate()->find($productId);
                if (!$product) {
                    throw new RuntimeException("Produk ID #{$productId} tidak ditemukan.");
                }

                $qty = max(0.0001, (float) ($line['quantity'] ?? 1.0));
                $unitPrice = isset($line['unit_price']) && is_numeric($line['unit_price'])
                    ? max(0.0, (float) $line['unit_price'])
                    : $this->pricing->resolve($product, $segmentId, $locationId, $qty);

                $lineDiscount = max(0.0, (float) ($line['discount_amount'] ?? 0.0));
                $lineSubtotal = max(0.0, round(($qty * $unitPrice) - $lineDiscount, 2));

                $subtotal += $lineSubtotal;

                $lines[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $lineDiscount,
                    'subtotal' => $lineSubtotal,
                    'bottle_label' => $line['bottle_label'] ?? null,
                ];

                $requirements[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                ];
            }

            // 3) Validasi ketersediaan stok di atas saldo setelah reversal.
            $shortages = $this->inventory->checkAvailability($requirements, $locationId);
            if (count($shortages) > 0) {
                $names = [];
                foreach ($shortages as $s) {
                    $names[] = "Produk #{$s['product_id']} (butuh {$s['required']}, sisa {$s['available']}, kurang {$s['shortage']})";
                }
                throw new RuntimeException('Stok gudang tidak mencukupi untuk perubahan pesanan grosir: ' . implode('; ', $names));
            }

            $orderDiscount = max(0.0, (float) ($payload['discount_amount'] ?? 0.0));
            $taxAmount = max(0.0, (float) ($payload['tax_amount'] ?? 0.0));
            $shippingCost = max(0.0, (float) ($payload['shipping_cost'] ?? 0.0));
            $grandTotal = max(0.0, round($subtotal - $orderDiscount + $taxAmount + $shippingCost, 2));

            // 4) DP awal: total pembayaran DP existing tidak boleh melebihi grand total baru.
            $existingDp = (float) ReceivablePayment::query()
                ->where('sales_order_id', $order->id)
                ->where(function ($q): void {
                    $q->where('notes', 'like', '%Uang Muka%')
                        ->orWhereNull('notes');
                })
                ->sum('amount');

            // Nominal DP pada form edit menggantikan DP lama (naik/turun) agar sinkron dengan layar.
            $requestedDp = $payload['paid_amount'] ?? null;
            $paidAmount = is_numeric($requestedDp)
                ? min(max(0.0, (float) $requestedDp), $grandTotal)
                : min($existingDp, $grandTotal);
            $unpaidAmount = max(0.0, round($grandTotal - $paidAmount, 2));

            $creditLimit = (float) $customer->credit_limit;
            if ($creditLimit > 0.0 && $unpaidAmount > 0.0) {
                // Piutang pelanggan saat ini sudah termasuk SO ini; kurangi sebelum ditambah tagihan baru.
                $currentDebt = round($customer->getTotalReceivable() - max(0.0, (float) $order->grand_total - (float) $order->paid_amount), 2);
                $totalProjectedDebt = round($currentDebt + $unpaidAmount, 2);

                $allowOverlimit = !empty($payload['allow_overlimit']);
                if ($totalProjectedDebt > $creditLimit && !$allowOverlimit) {
                    $over = round($totalProjectedDebt - $creditLimit, 2);
                    throw new RuntimeException(
                        "Perubahan pesanan melebihi limit plafon piutang pelanggan! Plafon: Rp " . number_format($creditLimit, 0, ',', '.') .
                        ", Piutang Berjalan: Rp " . number_format($currentDebt, 0, ',', '.') .
                        ", Tagihan Baru: Rp " . number_format($unpaidAmount, 0, ',', '.') .
                        " (Kelebihan Plafon: Rp " . number_format($over, 0, ',', '.') . "). Aktifkan opsi override plafon bila disetujui manajemen."
                    );
                }
            }

            $paymentStatus = SalesOrder::PAYMENT_UNPAID;
            if ($paidAmount >= $grandTotal && $grandTotal > 0.0) {
                $paymentStatus = SalesOrder::PAYMENT_PAID;
            } elseif ($paidAmount > 0.0) {
                $paymentStatus = SalesOrder::PAYMENT_PARTIAL;
            }

            $order->fill([
                'reference_no' => $payload['reference_no'] ?? null,
                'customer_id' => $customer->customer_id,
                'segment_id' => $segmentId,
                'location_id' => $locationId,
                'customer_name' => $customer->customer_name,
                'order_date' => $orderDate,
                'due_date' => $dueDate,
                'subtotal' => round($subtotal, 2),
                'discount_amount' => round($orderDiscount, 2),
                'tax_amount' => round($taxAmount, 2),
                'shipping_cost' => round($shippingCost, 2),
                'grand_total' => $grandTotal,
                'paid_amount' => $paidAmount,
                'payment_status' => $paymentStatus,
                'notes' => $payload['notes'] ?? null,
                'shipping_address' => $payload['shipping_address'] ?? $customer->address,
                'expedition' => $payload['expedition'] ?? null,
                'tracking_no' => $payload['tracking_no'] ?? null,
            ]);
            $order->save();

            // 5) Tulis ulang baris item & potong stok kembali.
            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $unitCost = $product->full_cost;
                $lineQty = (float) $line['quantity'];

                SalesOrderItem::create([
                    'sales_order_id' => $order->id,
                    'product_id' => $product->id,
                    'item_type' => SalesOrderItem::TYPE_DIRECT,
                    'product_code' => $product->product_code,
                    'product_name' => $product->name,
                    'unit_symbol' => $product->baseUnit?->symbol ?? 'pcs',
                    'quantity' => $lineQty,
                    'unit_price' => $line['unit_price'],
                    'unit_cost' => round($unitCost, 2),
                    'discount_amount' => $line['discount_amount'],
                    'subtotal' => $line['subtotal'],
                    'subtotal_cost' => round($lineQty * $unitCost, 2),
                    'bottle_label' => $line['bottle_label'],
                ]);

                $this->inventory->stockOut(
                    productId: (int) $product->id,
                    qty: $lineQty,
                    referenceType: InventoryService::REF_WHOLESALE_INVOICE,
                    referenceId: (int) $order->id,
                    note: "Perubahan Faktur Penjualan Grosir #{$order->order_no} - {$customer->customer_name}",
                    unitCost: $unitCost,
                    createdBy: $userId,
                    locationId: $locationId,
                );
            }

            // 6) Sinkronkan DP awal: kurangi/hapus pembayaran bila DP melebihi total baru.
            $this->syncInitialPayment($order, $paidAmount, (string) ($payload['payment_method'] ?? ReceivablePayment::METHOD_TRANSFER), $payload['payment_reference'] ?? null, $userId);

            return $order->refresh();
        });
    }

    /**
     * Selaraskan total pembayaran DP awal dengan nominal terbaru.
     */
    private function syncInitialPayment(SalesOrder $order, float $targetAmount, string $method, ?string $ref, ?int $userId): void
    {
        $payments = ReceivablePayment::query()
            ->where('sales_order_id', $order->id)
            ->orderBy('id')
            ->get();

        $currentTotal = (float) $payments->sum('amount');
        $diff = round($targetAmount - $currentTotal, 2);

        if (abs($diff) < 0.01) {
            return;
        }

        if ($diff < 0) {
            // Kurangi pembayaran paling akhir (LIFO) dan hapus bila menjadi nol.
            $remaining = abs($diff);
            foreach ($payments->reverse() as $payment) {
                if ($remaining <= 0.0) {
                    break;
                }
                $take = min((float) $payment->amount, $remaining);
                $newAmount = round((float) $payment->amount - $take, 2);
                $remaining = round($remaining - $take, 2);

                if ($newAmount <= 0.0) {
                    PosPayment::query()
                        ->where('sales_order_id', $order->id)
                        ->where('amount', (float) $payment->amount)
                        ->delete();
                    $payment->delete();
                } else {
                    $payment->amount = $newAmount;
                    $payment->notes = trim((string) $payment->notes . ' (disesuaikan saat edit faktur)');
                    $payment->save();
                    PosPayment::query()
                        ->where('sales_order_id', $order->id)
                        ->update(['amount' => $newAmount]);
                }
            }

            return;
        }

        // Tambah pembayaran baru bila DP dinaikkan.
        $this->recordInitialPayment($order, $diff, $method, $ref, $userId);
    }

    /**
     * Terbitkan Surat Jalan (Delivery Order) untuk Sales Order.
     *
     * @param  array<string, mixed>  $payload
     */
    public function createDeliveryOrder(int $salesOrderId, array $payload, ?int $userId = null): DeliveryOrder
    {
        return DB::transaction(function () use ($salesOrderId, $payload, $userId): DeliveryOrder {
            $order = $this->lockOrderForDelivery($salesOrderId);

            return $this->persistDeliveryOrder(
                $order,
                $payload,
                $userId,
                DeliveryOrder::STATUS_SHIPPED,
                true
            );
        });
    }

    /**
     * Ajukan surat jalan sebagai dokumen menunggu approval.
     *
     * Status pesanan belum diubah menjadi shipped dan barang belum dianggap
     * dikirim sampai dokumen disetujui.
     */
    public function submitDeliveryOrder(int $salesOrderId, array $payload, ?int $userId = null): DeliveryOrder
    {
        return DB::transaction(function () use ($salesOrderId, $payload, $userId): DeliveryOrder {
            $order = $this->lockOrderForDelivery($salesOrderId);

            return $this->persistDeliveryOrder(
                $order,
                $payload,
                $userId,
                DeliveryOrder::STATUS_PENDING,
                false
            );
        });
    }

    public function approveDeliveryOrder(int $deliveryOrderId, ?int $userId = null): DeliveryOrder
    {
        return DB::transaction(function () use ($deliveryOrderId, $userId): DeliveryOrder {
            $do = DeliveryOrder::query()->lockForUpdate()->find($deliveryOrderId);

            if (!$do) {
                throw new RuntimeException('Surat jalan tidak ditemukan.');
            }

            if ($do->status !== DeliveryOrder::STATUS_PENDING) {
                throw new RuntimeException('Surat jalan tidak berada pada status menunggu persetujuan.');
            }

            $do->status = DeliveryOrder::STATUS_SHIPPED;
            $do->save();

            $order = SalesOrder::query()->lockForUpdate()->find($do->sales_order_id);
            if ($order && $order->status !== SalesOrder::STATUS_COMPLETED) {
                $order->status = SalesOrder::STATUS_SHIPPED;
                $order->save();
            }

            return $do->refresh();
        });
    }

    public function rejectDeliveryOrder(int $deliveryOrderId, string $reason): DeliveryOrder
    {
        return DB::transaction(function () use ($deliveryOrderId, $reason): DeliveryOrder {
            $do = DeliveryOrder::query()->lockForUpdate()->find($deliveryOrderId);

            if (!$do) {
                throw new RuntimeException('Surat jalan tidak ditemukan.');
            }

            if ($do->status !== DeliveryOrder::STATUS_PENDING) {
                throw new RuntimeException('Surat jalan tidak berada pada status menunggu persetujuan.');
            }

            $do->status = DeliveryOrder::STATUS_REJECTED;
            $do->notes = trim(($do->notes ?? '') . " [Ditolak: {$reason}]");
            $do->save();

            return $do->refresh();
        });
    }

    private function lockOrderForDelivery(int $salesOrderId): SalesOrder
    {
        /** @var SalesOrder|null $order */
        $order = SalesOrder::query()->with('items')->lockForUpdate()->find($salesOrderId);

        if (!$order) {
            throw new RuntimeException("Faktur Grosir #{$salesOrderId} tidak ditemukan.");
        }

        if ($order->status === SalesOrder::STATUS_VOID) {
            throw new RuntimeException("Tidak dapat membuat Surat Jalan untuk nota yang telah dibatalkan ({$order->order_no}).");
        }

        return $order;
    }

    private function persistDeliveryOrder(
        SalesOrder $order,
        array $payload,
        ?int $userId,
        string $status,
        bool $syncOrderStatus,
    ): DeliveryOrder {
        $doNo = 'DO-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
        $deliveryDate = !empty($payload['delivery_date']) ? (string) $payload['delivery_date'] : now()->toDateString();

        $do = DeliveryOrder::create([
            'do_no' => $doNo,
            'sales_order_id' => $order->id,
            'location_id' => $order->location_id ?? Location::defaultWarehouseId(),
            'delivery_date' => $deliveryDate,
            'driver_name' => $payload['driver_name'] ?? null,
            'vehicle_plate' => $payload['vehicle_plate'] ?? null,
            'expedition' => $payload['expedition'] ?? $order->expedition,
            'tracking_no' => $payload['tracking_no'] ?? $order->tracking_no,
            'recipient_name' => $payload['recipient_name'] ?? $order->customer_name,
            'status' => $status,
            'notes' => $payload['notes'] ?? null,
            'created_by' => $userId ?? auth()->id(),
        ]);

        $customItems = (array) ($payload['items'] ?? []);

        if (count($customItems) > 0) {
            foreach ($customItems as $cItem) {
                $soItemId = (int) ($cItem['sales_order_item_id'] ?? 0);
                $soItem = $order->items->firstWhere('id', $soItemId);
                if ($soItem) {
                    $qty = max(0.0, (float) ($cItem['quantity'] ?? $soItem->quantity));
                    DeliveryOrderItem::create([
                        'delivery_order_id' => $do->id,
                        'sales_order_item_id' => $soItem->id,
                        'product_id' => $soItem->product_id,
                        'product_name' => $soItem->product_name,
                        'quantity' => $qty,
                        'unit_symbol' => $soItem->unit_symbol,
                        'notes' => $cItem['notes'] ?? null,
                    ]);
                }
            }
        } else {
            foreach ($order->items as $soItem) {
                DeliveryOrderItem::create([
                    'delivery_order_id' => $do->id,
                    'sales_order_item_id' => $soItem->id,
                    'product_id' => $soItem->product_id,
                    'product_name' => $soItem->product_name,
                    'quantity' => (float) $soItem->quantity,
                    'unit_symbol' => $soItem->unit_symbol,
                    'notes' => null,
                ]);
            }
        }

        // Status pesanan hanya berubah saat surat jalan benar-benar disetujui.
        if ($syncOrderStatus && $order->status !== SalesOrder::STATUS_COMPLETED) {
            $order->status = SalesOrder::STATUS_SHIPPED;
            $order->save();
        }

        return $do->refresh();
    }

    /**
     * Batalkan pesanan grosir dan kembalikan stok secara atomik melalui reversal ledger.
     */
    public function cancelWholesaleOrder(int $salesOrderId, string $reason, ?int $userId = null): SalesOrder
    {
        return DB::transaction(function () use ($salesOrderId, $reason, $userId): SalesOrder {
            /** @var SalesOrder|null $order */
            $order = SalesOrder::query()->lockForUpdate()->find($salesOrderId);
            if (!$order) {
                throw new RuntimeException("Faktur Grosir #{$salesOrderId} tidak ditemukan.");
            }

            if ($order->status === SalesOrder::STATUS_VOID) {
                throw new RuntimeException("Faktur Grosir {$order->order_no} sudah dibatalkan sebelumnya.");
            }

            if ($order->status === SalesOrder::STATUS_SHIPPED) {
                throw new RuntimeException("Faktur Grosir {$order->order_no} sudah dikirim (Surat Jalan aktif) dan tidak dapat dibatalkan.");
            }

            if ($order->status === SalesOrder::STATUS_COMPLETED) {
                throw new RuntimeException("Faktur Grosir {$order->order_no} sudah selesai dan tidak dapat dibatalkan.");
            }

            // Kembalikan seluruh stok barang lewat mutasi reversal append-only
            $this->inventory->reverseReference(
                referenceType: InventoryService::REF_WHOLESALE_INVOICE,
                referenceId: (int) $order->id,
                note: "Pembatalan Faktur Grosir {$order->order_no}: {$reason}",
            );

            $order->status = SalesOrder::STATUS_VOID;
            $order->voided_by = $userId ?? auth()->id();
            $order->voided_at = now();
            $order->void_reason = $reason;
            $order->save();

            // Batalkan juga surat jalan yang terkait
            DeliveryOrder::query()
                ->where('sales_order_id', $order->id)
                ->update(['status' => DeliveryOrder::STATUS_CANCELLED]);

            return $order->refresh();
        });
    }

    /**
     * Hitung metrik penjualan grosir B2B untuk widget kartu ringkasan.
     *
     * @return array{
     *   total_orders: int,
     *   total_sales: float,
     *   total_receivables: float,
     *   overdue_count: int,
     *   overdue_amount: float
     * }
     */
    public function getWholesaleMetrics(): array
    {
        $base = SalesOrder::query()
            ->where('order_type', SalesOrder::TYPE_WHOLESALE)
            ->where('status', '!=', SalesOrder::STATUS_VOID);

        $totalOrders = (int) (clone $base)->count();
        $totalSales = (float) (clone $base)->sum('grand_total');

        $unpaidOrders = (clone $base)
            ->where('payment_status', '!=', SalesOrder::PAYMENT_PAID)
            ->get(['grand_total', 'paid_amount', 'due_date']);

        $totalReceivables = 0.0;
        $overdueCount = 0;
        $overdueAmount = 0.0;
        $today = now()->toDateString();

        foreach ($unpaidOrders as $uo) {
            $remaining = max(0.0, (float) $uo->grand_total - (float) $uo->paid_amount);
            $totalReceivables += $remaining;

            if ($uo->due_date && $uo->due_date->format('Y-m-d') < $today) {
                $overdueCount++;
                $overdueAmount += $remaining;
            }
        }

        return [
            'total_orders' => $totalOrders,
            'total_sales' => round($totalSales, 2),
            'total_receivables' => round($totalReceivables, 2),
            'overdue_count' => $overdueCount,
            'overdue_amount' => round($overdueAmount, 2),
        ];
    }

    /**
     * Grosir hanya boleh dilakukan gudang, dan pelanggan internal/outlet tidak boleh
     * menjadi pembeli grosir (outlet retail-only).
     */
    private function resolveWholesaleLocation(array $payload, Customer $customer): int
    {
        $requested = isset($payload['location_id']) ? (int) $payload['location_id'] : null;
        $locationId = $this->locations->assertWarehouseAccess($requested);

        $segmentType = null;
        if (!empty($customer->segment_id)) {
            $segmentType = CustomerSegment::query()->whereKey((int) $customer->segment_id)->value('type');
        }

        if ($segmentType === CustomerSegment::TYPE_INTERNAL_OUTLET || (string) $customer->customer_type === 'internal_outlet') {
            throw new RuntimeException('Pelanggan internal/outlet tidak dapat bertransaksi pada kanal grosir B2B.');
        }

        if (!empty($customer->location_id)) {
            throw new RuntimeException('Pelanggan yang terhubung ke outlet tidak dapat bertransaksi pada kanal grosir B2B.');
        }

        return $locationId;
    }

    /**
     * Catat pembayaran DP / awal penjualan grosir.
     */
    private function recordInitialPayment(SalesOrder $order, float $amount, string $method, ?string $ref = null, ?int $userId = null): void
    {
        $payNo = 'PAY-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);

        ReceivablePayment::create([
            'payment_no' => $payNo,
            'sales_order_id' => $order->id,
            'customer_id' => (int) $order->customer_id,
            'payment_date' => $order->order_date ? $order->order_date->toDateString() : now()->toDateString(),
            'amount' => $amount,
            'payment_method' => $method,
            'reference_no' => $ref,
            'destination_account' => 'Kas / Bank Utama',
            'notes' => 'Pembayaran Uang Muka (DP) saat order diterbitkan.',
            'created_by' => $userId ?? auth()->id(),
        ]);

        // Catat juga ke pos_payments agar konsisten dengan audit payment per order
        PosPayment::create([
            'sales_order_id' => $order->id,
            'method' => $method,
            'amount' => $amount,
            'reference_no' => $ref,
        ]);
    }

    /**
     * Generate nomor faktur penjualan grosir unik: SO-YYYYMMDDHHMMSS-RRR.
     */
    private function generateOrderNo(): string
    {
        return 'SO-' . now()->format('YmdHis') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
    }
}
