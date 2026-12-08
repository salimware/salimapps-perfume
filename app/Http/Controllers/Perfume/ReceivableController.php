<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\Customer;
use App\Models\ReceivablePayment;
use App\Models\SalesOrder;
use App\Services\LocationContext;
use App\Services\ReceivableService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use RuntimeException;
use Throwable;

class ReceivableController extends Controller
{
    public function __construct(
        private readonly ReceivableService $receivableService,
        private readonly LocationContext $locations,
    ) {
    }

    /**
     * Piutang pelanggan grosir hanya milik gudang pusat; outlet bersifat retail-only
     * dan tidak boleh melihat data keuangan pelanggan lintas entitas.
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

    /**
     * Token terenkripsi (hashid) untuk ID faktur pada URL / data-attribute.
     */
    private function publicOrderId(int $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    /**
     * Dekode token ID faktur; token tidak valid dianggap 404.
     */
    private function resolveOrderId(?string $token): int
    {
        if ($token === null || $token === '') {
            throw (new ModelNotFoundException())->setModel(SalesOrder::class);
        }

        try {
            $plain = Crypt::decryptString(urldecode($token));
        } catch (Throwable) {
            throw (new ModelNotFoundException())->setModel(SalesOrder::class);
        }

        if (!ctype_digit($plain)) {
            throw (new ModelNotFoundException())->setModel(SalesOrder::class);
        }

        return (int) $plain;
    }

    /**
     * Token terenkripsi untuk ID customer pada URL buku piutang.
     */
    private function publicCustomerId(int $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    /**
     * Dekode token customer; token tidak valid dianggap 404.
     */
    private function resolveCustomerId(?string $token): int
    {
        if ($token === null || $token === '') {
            throw (new ModelNotFoundException())->setModel(Customer::class);
        }

        try {
            $plain = Crypt::decryptString(urldecode($token));
        } catch (Throwable) {
            throw (new ModelNotFoundException())->setModel(Customer::class);
        }

        if (!ctype_digit($plain)) {
            throw (new ModelNotFoundException())->setModel(Customer::class);
        }

        return (int) $plain;
    }

    public function index()
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $agingData = $this->receivableService->getAgingReport();
        $agingData['customers'] = array_map(function (array $customer): array {
            $customer['public_id'] = $this->publicCustomerId((int) $customer['customer_id']);

            return $customer;
        }, $agingData['customers']);

        return view('backend.perfume.wholesale.receivable.index', [
            'title' => __('perfume.text_receivables_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_receivables'), 'url' => route('wholesale.receivables')],
            ],
            'summary' => $agingData['summary'],
            'customers' => $agingData['customers'],
            'methods' => ReceivablePayment::METHODS,
        ]);
    }

    public function customerLedger(string $customerId)
    {
        if ($denied = $this->denyNonWarehouse()) {
            return $denied;
        }

        $summary = $this->receivableService->getCustomerReceivableSummary($this->resolveCustomerId($customerId));

        // Sembunyikan ID mentah: lampirkan token publik untuk URL & data pembayaran.
        $summary['open_invoices'] = array_map(function (array $inv): array {
            $inv['public_id'] = $this->publicOrderId((int) $inv['id']);

            return $inv;
        }, $summary['open_invoices']);
        $summary['all_orders'] = $summary['all_orders']->map(function ($order) {
            $order->setAttribute('public_id', $this->publicOrderId((int) $order->id));

            return $order;
        });

        return view('backend.perfume.wholesale.receivable.customer', [
            'title' => "Buku Pembantu Piutang: {$summary['customer']->customer_name}",
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_wholesale'), 'url' => '#'],
                ['name' => __('sidebar.text_receivables'), 'url' => route('wholesale.receivables')],
                ['name' => $summary['customer']->customer_name, 'url' => '#'],
            ],
            'summary' => $summary,
            'customer' => $summary['customer'],
            'methods' => ReceivablePayment::METHODS,
        ]);
    }

    public function pay(Request $request): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $orderId = $this->resolveOrderId((string) $request->input('sales_order_id', ''));
            $payload = $request->all();
            $payload['sales_order_id'] = $orderId;
            $payment = $this->receivableService->recordPayment($payload, $userId);

            return response()->json([
                'success' => __('perfume.success_receivable_payment_recorded'),
                'payment' => $payment,
                'remaining' => $payment->salesOrder ? (float) $payment->salesOrder->remaining_balance : 0.0,
                'payment_status' => $payment->salesOrder?->payment_status,
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function reminder(string $id): JsonResponse
    {
        if ($denied = $this->denyNonWarehouseJson()) {
            return $denied;
        }

        $order = SalesOrder::query()->with('customer')->findOrFail($this->resolveOrderId($id));

        $storeName = Config::getConfig('config_company') ?: 'SalimApps Perfume';
        $bankInfo = Config::getConfig('config_bank_info') ?: 'BCA 1234567890 a.n Toko Salim Perfume';

        $msg = $this->receivableService->generateWhatsAppReminderMessage($order, $storeName, $bankInfo);
        $phone = preg_replace('/[^0-9]/', '', (string) ($order->customer?->phone ?? ''));

        if ($phone !== '' && str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $waUrl = $phone !== ''
            ? "https://api.whatsapp.com/send?phone={$phone}&text=" . urlencode($msg)
            : null;

        return response()->json([
            'order_no' => $order->order_no,
            'customer_name' => $order->customer_name ?: ($order->customer?->customer_name ?? 'Pelanggan'),
            'phone' => $order->customer?->phone,
            'message' => $msg,
            'wa_url' => $waUrl,
        ]);
    }
}
