<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Config;
use App\Models\Customer;
use App\Models\ReceivablePayment;
use App\Models\SalesOrder;
use App\Services\ReceivableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class ReceivableController extends Controller
{
    public function __construct(
        private readonly ReceivableService $receivableService,
    ) {
    }

    public function index()
    {
        $agingData = $this->receivableService->getAgingReport();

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

    public function customerLedger(int $customerId)
    {
        $summary = $this->receivableService->getCustomerReceivableSummary($customerId);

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
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $payment = $this->receivableService->recordPayment($request->all(), $userId);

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

    public function reminder(int $id): JsonResponse
    {
        $order = SalesOrder::query()->with('customer')->findOrFail($id);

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
