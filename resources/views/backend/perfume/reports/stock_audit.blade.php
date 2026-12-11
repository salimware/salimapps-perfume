@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .stock-audit-page { padding-top: 14px; padding-bottom: 24px; }
    .stock-audit-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .stock-audit-page .page-heading .card-body { padding: 12px 16px; }
    .stock-audit-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .stock-audit-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .stock-audit-page .breadcrumb-item a:hover { color: #2563eb; }
    .stock-audit-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .stock-audit-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .stock-audit-page .report-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .stock-audit-page .report-toolbar label { display: block; min-height: 18px; margin-bottom: 4px; color: #64748b; font-size: 11.5px; font-weight: 700; }
    .stock-audit-page .report-toolbar .form-control, .stock-audit-page .report-toolbar .input-group-text { min-height: 38px; border-color: #cbd5e1; font-size: 13px; }
    .stock-audit-page .report-toolbar .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .15); }
    .stock-audit-page .report-toolbar .input-group-text { background: #fff; color: #64748b; }
    .stock-audit-page .report-toolbar .btn { min-height: 38px; border-radius: 7px; }
    .stock-audit-page .report-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; }
    .stock-audit-page .report-date-picker .input-group-text { min-width: 42px; justify-content: center; cursor: pointer; }
    .stock-audit-page .report-product-select { appearance: none; -webkit-appearance: none; -moz-appearance: none; padding-right: 34px !important; cursor: pointer; background-color: #fff !important; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364758b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important; background-position: right 11px center !important; background-repeat: no-repeat !important; background-size: 12px 12px !important; }
    .stock-audit-page .stock-metrics { margin-left: -6px; margin-right: -6px; }
    .stock-audit-page .stock-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .stock-audit-page .stock-metrics .card { height: 100%; min-height: 108px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .stock-audit-page .stock-metrics .card-body { display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .stock-audit-page .stock-metrics .icon-big { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px; }
    .stock-audit-page .metric-in .icon-big { background: #ecfdf5; color: #059669; }
    .stock-audit-page .metric-out .icon-big { background: #fef2f2; color: #dc2626; }
    .stock-audit-page .metric-net .icon-big { background: #eef2ff; color: #4f46e5; }
    .stock-audit-page .stock-metrics .card-category { color: #64748b; font-size: 11.5px; font-weight: 600; text-transform: uppercase; }
    .stock-audit-page .stock-metrics .card-title { margin: 0; color: #0f172a; font-size: 19px; white-space: nowrap; }
    .stock-audit-page .report-card { overflow: hidden; height: 100%; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .stock-audit-page .report-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .stock-audit-page .report-card .card-header h6 { margin: 0; color: #1e293b; font-size: 13px; font-weight: 700; }
    .stock-audit-page .report-card .card-header h6 i { width: 20px; color: #6366f1; text-align: center; }
    .stock-audit-page .report-card .table { margin-bottom: 0; font-size: 12.5px; }
    .stock-audit-page .report-card .table thead th { padding: 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .stock-audit-page .report-card .table tbody td { padding: 10px; border-color: #eef2f6; vertical-align: middle; }
    .stock-audit-page .report-card .table tbody tr:hover { background: #f8fafc; }
    .stock-audit-page .report-card .badge { padding: 5px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    @media (max-width: 767.98px) { .stock-audit-page .stock-metrics .card-body { min-height: 96px; padding: 14px 12px; } .stock-audit-page .stock-metrics .icon-big { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; } .stock-audit-page .stock-metrics .card-title { font-size: 16px; } }
    @media print { .stock-audit-page .page-heading .card, .stock-audit-page .report-toolbar { display: none !important; } .stock-audit-page { padding-top: 0; } }
</style>
@endpush

@section('content')
<div class="content-wrapper stock-audit-page fade-in-up">
    <div class="page-heading">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="card"><div class="card-body"><nav aria-label="breadcrumb"><ol class="breadcrumb">
            @foreach ($breadcrumbs as $breadcrumb)
                @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                    <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}"><i class="fa {{ $loop->first ? 'fa-home' : 'fa-boxes' }}"></i> {{ $breadcrumb['name'] }}</a></li>
                @else
                    <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                @endif
            @endforeach
        </ol></nav></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3 mb-3" style="gap: 10px;">
        <p class="text-muted font-13 mb-0">{{ __('perfume.text_report_stock_audit_subtitle') }}</p>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="{{ route('perfume.reports.export', ['type' => 'stock-audit', 'start_date' => $startDate, 'end_date' => $endDate, 'location_id' => is_array($locationId) ? null : $locationId]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
                <i class="fas fa-file-excel me-1"></i> Ekspor CSV
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm font-weight-bold">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="report-toolbar mb-3">
        <div class="report-toolbar-title mb-2"><i class="fas fa-sliders-h text-primary me-1"></i> Filter Laporan</div>
        <form method="GET" action="{{ route('perfume.reports.stock_audit') }}" class="row align-items-end">
                <div class="col-lg-3 col-md-4 col-sm-6 mb-2"><label for="stock-audit-start-date">Tanggal Mulai</label><div class="input-group date report-date-picker" id="dtp-stock-audit-start" data-target-input="nearest">
                    <input type="text" id="stock-audit-start-date" name="start_date" class="form-control datetimepicker-input" data-target="#dtp-stock-audit-start" value="{{ $startDate }}" autocomplete="off"><div class="input-group-text" data-target="#dtp-stock-audit-start" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                </div></div>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-2"><label for="stock-audit-end-date">Tanggal Selesai</label><div class="input-group date report-date-picker" id="dtp-stock-audit-end" data-target-input="nearest">
                    <input type="text" id="stock-audit-end-date" name="end_date" class="form-control datetimepicker-input" data-target="#dtp-stock-audit-end" value="{{ $endDate }}" autocomplete="off"><div class="input-group-text" data-target="#dtp-stock-audit-end" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                </div></div>
                <div class="col-lg-3 col-md-4 col-sm-8 mb-2"><label for="stock-audit-product">Produk / Bahan</label>
                    <select id="stock-audit-product" name="product_id" class="form-control report-product-select">
                        <option value="">-- Semua Produk & Bahan --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ $productId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ $p->product_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-2"><label for="stock-audit-location">Lokasi</label>
                    <select id="stock-audit-location" name="location_id" class="form-control report-location-select" {{ $locations->count() > 1 ? '' : 'disabled' }}>
                        @if ($isGlobal || $locations->count() > 1)
                            <option value="" {{ empty($selectedLocationId) ? 'selected' : '' }}>{{ __('perfume.text_all_locations') }}</option>
                        @endif
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" {{ (string) $selectedLocationId === (string) $location->id ? 'selected' : '' }}>
                                {{ $location->name }} ({{ $location->type === 'warehouse' ? __('perfume.text_warehouse') : __('perfume.text_store') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-2"><button type="submit" class="btn btn-primary font-weight-bold w-100"><i class="fas fa-filter me-1"></i> Filter</button></div>
        </form>
    </div>

    <!-- Summary Widgets -->
    <div class="row stock-metrics mb-3">
        <div class="col-md-4">
            <div class="card card-stats card-round metric-in">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Total Stok Masuk (In)</p>
                        <h4 class="card-title font-weight-bold text-success">+ {{ number_format($summary['total_qty_in'], 0, ',', '.') }}</h4>
                        <span class="font-10 text-muted">Pengadaan GRN & Penyesuaian</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round metric-out">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Total Stok Keluar (Out)</p>
                        <h4 class="card-title font-weight-bold text-danger">- {{ number_format($summary['total_qty_out'], 0, ',', '.') }}</h4>
                        <span class="font-10 text-muted">Penjualan Retail & Grosir B2B</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round metric-net">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Net Perubahan Fisik Stok</p>
                        <h4 class="card-title font-weight-bold {{ $summary['net_change'] >= 0 ? 'text-primary' : 'text-danger' }}">
                            {{ $summary['net_change'] >= 0 ? '+' : '' }}{{ number_format($summary['net_change'], 0, ',', '.') }}
                        </h4>
                        <span class="font-10 text-muted">Selisih Mutasi Periode Ini</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Berdasarkan Tipe Mutasi -->
    <div class="card report-card mb-3">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-layer-group me-1"></i> Rekap Mutasi Berdasarkan Tipe Aktivitas</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>Tipe Aktivitas Mutasi</th>
                            <th class="text-center">Kuantitas Masuk</th>
                            <th class="text-center">Kuantitas Keluar</th>
                            <th class="text-center">Perubahan Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($byType as $type => $t)
                            <tr>
                                <td><strong>{{ $t['label'] }}</strong></td>
                                <td class="text-center text-success font-weight-bold">{{ $t['qty_in'] > 0 ? '+' . number_format($t['qty_in'], 0, ',', '.') : '-' }}</td>
                                <td class="text-center text-danger font-weight-bold">{{ $t['qty_out'] > 0 ? '-' . number_format($t['qty_out'], 0, ',', '.') : '-' }}</td>
                                <td class="text-center font-weight-bold {{ $t['net'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                    {{ $t['net'] > 0 ? '+' : '' }}{{ number_format($t['net'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Log Audit Kartu Stok -->
    <div class="card report-card mb-3">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-clipboard-list me-1"></i> Log Mutasi Kartu Stok Terakhir</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th width="40">#</th>
                            <th>Waktu</th>
                            <th>Produk / Bahan</th>
                            <th>Tipe Transaksi</th>
                            <th class="text-right">Qty Masuk</th>
                            <th class="text-right">Qty Keluar</th>
                            <th class="text-right">Saldo Akhir</th>
                            <th>Catatan Mutasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $rec)
                            <tr>
                                <td>{{ $rec->id }}</td>
                                <td>{{ $rec->created_at ? $rec->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <strong>{{ $rec->product?->name }}</strong>
                                    <div class="font-11 text-muted">{{ $rec->product?->product_code }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-light text-uppercase font-10">{{ $rec->reference_type }}</span>
                                </td>
                                <td class="text-right text-success font-weight-bold">
                                    {{ (float) $rec->qty_in > 0 ? '+' . number_format((float) $rec->qty_in, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-right text-danger font-weight-bold">
                                    {{ (float) $rec->qty_out > 0 ? '-' . number_format((float) $rec->qty_out, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-right font-weight-bold text-dark">
                                    {{ number_format((float) $rec->balance_after, 0, ',', '.') }} {{ $rec->product?->baseUnit?->symbol ?? 'pcs' }}
                                </td>
                                <td>{{ $rec->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada mutasi stok pada rentang tanggal dan produk yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const stockAuditDatePickerIcons = {
        time: 'fa fa-clock',
        date: 'fa fa-calendar',
        up: 'fa fa-chevron-up',
        down: 'fa fa-chevron-down',
        previous: 'fa fa-chevron-left',
        next: 'fa fa-chevron-right',
        today: 'fa fa-calendar-check',
        clear: 'fa fa-trash',
        close: 'fa fa-times'
    };

    $('#dtp-stock-audit-start, #dtp-stock-audit-end').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: stockAuditDatePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });
});
</script>
@endpush
