<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Product;
use App\Services\LocationContext;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
        private readonly LocationContext $locations,
    ) {}

    public function profitLoss(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $channel = $request->input('channel', 'all');
        $locationId = $this->reportLocationFilter($request);

        $data = $this->reportService->getProfitAndLossReport($startDate, $endDate, $channel, $locationId);

        return view('backend.perfume.reports.profit_loss', [
            'title' => __('perfume.text_report_profit_loss_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_reports'), 'url' => '#'],
                ['name' => __('sidebar.text_report_profit_loss'), 'url' => route('perfume.reports.profit_loss')],
            ],
            'startDate' => $startDate,
            'endDate' => $endDate,
            'channel' => $channel,
            'summary' => $data['summary'],
            'channels' => $data['channels'],
            'daily' => $data['daily'],
            'paymentMethods' => $data['payment_methods'],
            'orders' => $data['orders'],
            'locationId' => $locationId,
            'selectedLocationId' => is_array($locationId) ? null : $locationId,
            'locations' => $this->visibleLocations(),
            'isGlobal' => $this->locations->isGlobal(),
        ]);
    }

    public function bestSellers(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $limit = max(5, min(50, (int) $request->input('limit', 15)));
        $locationId = $this->reportLocationFilter($request);

        $data = $this->reportService->getTopSellingFragrancesReport($startDate, $endDate, $limit, $locationId);

        return view('backend.perfume.reports.best_sellers', [
            'title' => __('perfume.text_report_best_sellers_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_reports'), 'url' => '#'],
                ['name' => __('sidebar.text_report_best_sellers'), 'url' => route('perfume.reports.best_sellers')],
            ],
            'startDate' => $startDate,
            'endDate' => $endDate,
            'limit' => $limit,
            'rankings' => $data['rankings'],
            'olfactoryDistribution' => $data['olfactory_distribution'],
            'locationId' => $locationId,
            'selectedLocationId' => is_array($locationId) ? null : $locationId,
            'locations' => $this->visibleLocations(),
            'isGlobal' => $this->locations->isGlobal(),
        ]);
    }

    public function cashFlow(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $locationId = $this->reportLocationFilter($request);
        $data = $this->reportService->getCashFlowReport($startDate, $endDate, $locationId);

        return view('backend.perfume.reports.cash_flow', [
            'title' => __('perfume.text_report_cash_flow_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_reports'), 'url' => '#'],
                ['name' => __('sidebar.text_report_cash_flow'), 'url' => route('perfume.reports.cash_flow')],
            ],
            'startDate' => $startDate,
            'endDate' => $endDate,
            'data' => $data,
            'locationId' => $locationId,
            'selectedLocationId' => is_array($locationId) ? null : $locationId,
            'locations' => $this->visibleLocations(),
            'isGlobal' => $this->locations->isGlobal(),
        ]);
    }

    public function stockAudit(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $productId = !empty($request->input('product_id')) ? (int) $request->input('product_id') : null;

        $locationId = $this->reportLocationFilter($request);
        $products = Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'product_code', 'name']);
        $data = $this->reportService->getStockMovementAuditReport($startDate, $endDate, $productId, $locationId);

        return view('backend.perfume.reports.stock_audit', [
            'title' => __('perfume.text_report_stock_audit_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_reports'), 'url' => '#'],
                ['name' => __('sidebar.text_report_stock_audit'), 'url' => route('perfume.reports.stock_audit')],
            ],
            'startDate' => $startDate,
            'endDate' => $endDate,
            'productId' => $productId,
            'products' => $products,
            'summary' => $data['summary'],
            'byType' => $data['by_type'],
            'records' => $data['records'],
            'locationId' => $locationId,
            'selectedLocationId' => is_array($locationId) ? null : $locationId,
            'locations' => $this->visibleLocations(),
            'isGlobal' => $this->locations->isGlobal(),
        ]);
    }

    public function export(Request $request, string $type): StreamedResponse
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $locationId = $this->reportLocationFilter($request);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"report-{$type}-{$startDate}-to-{$endDate}.csv\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($type, $startDate, $endDate, $locationId) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            if ($type === 'profit-loss') {
                fputcsv($handle, ['No. Order', 'Tipe', 'Tanggal', 'Pelanggan', 'Penjualan Kotor', 'Diskon', 'Pajak', 'Total Bersih', 'Total HPP', 'Laba Kotor']);
                $report = $this->reportService->getProfitAndLossReport($startDate, $endDate, 'all', $locationId);
                foreach ($report['orders'] as $ord) {
                    $orderCogs = 0.0;
                    foreach ($ord->items as $it) {
                        $orderCogs += $it->getEffectiveCogs();
                    }
                    $profit = (float) $ord->grand_total - $orderCogs;
                    fputcsv($handle, [
                        $ord->order_no,
                        $ord->order_type === 'retail_pos' ? 'Retail POS' : 'Grosir B2B',
                        $ord->order_date ? $ord->order_date->format('Y-m-d') : '-',
                        $ord->customer_name ?: 'Pelanggan Umum',
                        $ord->subtotal,
                        $ord->discount_amount,
                        $ord->tax_amount,
                        $ord->grand_total,
                        round($orderCogs, 2),
                        round($profit, 2),
                    ]);
                }
            } elseif ($type === 'best-sellers') {
                fputcsv($handle, ['Kode Produk', 'Nama Aroma / Produk', 'Brand Bibit', 'Profil Wangi', 'Volume / Qty Terjual', 'Satuan', 'Estimasi Omset (Rp)']);
                $report = $this->reportService->getTopSellingFragrancesReport($startDate, $endDate, 100, $locationId);
                foreach ($report['rankings'] as $item) {
                    fputcsv($handle, [
                        $item['product_code'],
                        $item['product_name'],
                        $item['brand_name'],
                        $item['profile_name'],
                        $item['total_qty'],
                        $item['unit_symbol'],
                        $item['total_revenue'],
                    ]);
                }
            } elseif ($type === 'cash-flow') {
                fputcsv($handle, ['Tanggal', 'Arus Kas Masuk (Inflow)', 'Arus Kas Keluar (Outflow)', 'Net Arus Kas']);
                $report = $this->reportService->getCashFlowReport($startDate, $endDate, $locationId);
                foreach ($report['daily'] as $d) {
                    fputcsv($handle, [
                        $d['date'],
                        $d['inflow'],
                        $d['outflow'],
                        $d['net'],
                    ]);
                }
            } else {
                fputcsv($handle, ['ID', 'Waktu', 'Kode Produk', 'Nama Produk', 'Tipe Mutasi', 'Qty Masuk', 'Qty Keluar', 'Saldo Akhir', 'Catatan']);
                $report = $this->reportService->getStockMovementAuditReport($startDate, $endDate, null, $locationId);
                foreach ($report['records'] as $rec) {
                    fputcsv($handle, [
                        $rec->id,
                        $rec->created_at ? $rec->created_at->format('Y-m-d H:i') : '-',
                        $rec->product?->product_code,
                        $rec->product?->name,
                        $rec->reference_type,
                        $rec->qty_in,
                        $rec->qty_out,
                        $rec->balance_after,
                        $rec->notes,
                    ]);
                }
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Lokasi untuk filter laporan: array id untuk user multi-lokasi, null untuk
     * konsolidasi (user global), atau satu id saat filter dipilih.
     *
     * @return int|list<int>|null
     */
    private function reportLocationFilter(Request $request): int|array|null
    {
        $requested = $request->filled('location_id') ? (int) $request->input('location_id') : null;

        $ids = $this->locations->optionalLocationIds($requested);

        if ($ids === null || count($ids) <= 1) {
            return $ids === null ? null : ($ids[0] ?? null);
        }

        return $ids;
    }

    /**
     * Lokasi yang boleh dipilih user: semua lokasi untuk admin/owner, hanya
     * lokasi sendiri untuk staf outlet/gudang yang terikat lokasi.
     */
    private function visibleLocations(): Collection
    {
        return Location::query()
            ->active()
            ->when(!$this->locations->isGlobal(), fn ($q) => $q->whereIn('id', $this->locations->accessibleLocationIds()))
            ->orderBy('name')
            ->get();
    }
}
