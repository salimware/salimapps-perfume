<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Supplier;
use App\Services\LocationContext;
use App\Services\PayableService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PayableController extends Controller
{
    public function __construct(
        private readonly PayableService $payableService,
        private readonly LocationContext $locations,
    ) {}

    public function index(): View|RedirectResponse
    {
        // Hutang dagang hanya untuk gudang/owner, bukan outlet.
        try {
            $this->locations->assertWarehouseAccess();
        } catch (RuntimeException $e) {
            return redirect()->route('dashboard.index')->with('error', $e->getMessage());
        }

        $agingData = $this->payableService->getAgingReport();
        $agingData['suppliers'] = array_map(function (array $supplier): array {
            $supplier['supplier_token'] = Crypt::encryptString((string) $supplier['supplier_id']);

            return $supplier;
        }, $agingData['suppliers']);

        return view('backend.perfume.purchasing.payable.index', [
            'title' => __('perfume.text_payables_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_payables'), 'url' => route('purchasing.payables')],
            ],
            'summary' => $agingData['summary'],
            'suppliers' => $agingData['suppliers'],
        ]);
    }

    public function supplier(string $supplierToken): View|RedirectResponse
    {
        // Buku pembantu hutang hanya untuk gudang/owner.
        try {
            $this->locations->assertWarehouseAccess();
        } catch (RuntimeException $e) {
            return redirect()->route('dashboard.index')->with('error', $e->getMessage());
        }

        try {
            $plainId = Crypt::decryptString(urldecode($supplierToken));
        } catch (Throwable) {
            throw (new ModelNotFoundException())->setModel(Supplier::class);
        }

        if (!ctype_digit($plainId) || (int) $plainId < 1) {
            throw (new ModelNotFoundException())->setModel(Supplier::class);
        }

        $supplierId = (int) $plainId;
        $summary = $this->payableService->getSupplierPayableSummary($supplierId);

        return view('backend.perfume.purchasing.payable.supplier', [
            'title' => "Buku Pembantu Hutang - {$summary['supplier']->name}",
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_payables'), 'url' => route('purchasing.payables')],
                ['name' => $summary['supplier']->name, 'url' => '#'],
            ],
            'supplier' => $summary['supplier'],
            'summary' => $summary,
            'methods' => [
                'transfer' => 'Transfer Bank',
                'cash' => 'Tunai / Kas Kecil',
                'giro' => 'Cek / Bilyet Giro',
                'other' => 'Lainnya',
            ],
        ]);
    }

    public function pay(Request $request): JsonResponse
    {
        $userId = (int) (Auth::id() ?? session('user.user_id') ?? 1);

        try {
            $payment = $this->payableService->recordPayment([
                'goods_receipt_id' => (int) $request->input('goods_receipt_id'),
                'amount' => (float) $request->input('amount'),
                'payment_date' => $request->input('payment_date'),
                'payment_method' => (string) $request->input('payment_method', 'transfer'),
                'source_account' => $request->input('source_account'),
                'reference_no' => $request->input('reference_no'),
                'notes' => $request->input('notes'),
            ], $userId);

            ActivityLog::record(
                'create',
                'payable_payment',
                "Mencatat pembayaran hutang supplier #{$payment->payment_no} sebesar Rp " . number_format((float) $payment->amount, 0, ',', '.')
            );

            return response()->json([
                'success' => __('perfume.success_payable_payment_recorded'),
                'payment_no' => $payment->payment_no,
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
