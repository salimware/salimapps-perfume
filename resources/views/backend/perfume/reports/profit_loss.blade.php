@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .profit-loss-page { padding-top: 14px; padding-bottom: 24px; }
    .profit-loss-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .profit-loss-page .page-heading .card-body { padding: 12px 16px; }
    .profit-loss-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .profit-loss-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .profit-loss-page .breadcrumb-item a:hover { color: #2563eb; }
    .profit-loss-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .profit-loss-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .profit-loss-page .report-toolbar {
        padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc;
    }
    .profit-loss-page .report-toolbar label { display: block; min-height: 18px; margin-bottom: 4px; color: #64748b; font-size: 11.5px; font-weight: 700; }
    .profit-loss-page .report-toolbar .form-control,
    .profit-loss-page .report-toolbar .input-group-text { min-height: 38px; border-color: #cbd5e1; font-size: 13px; }
    .profit-loss-page .report-toolbar .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .15); }
    .profit-loss-page .report-toolbar .input-group-text { background: #fff; color: #64748b; }
    .profit-loss-page .report-date-picker .input-group-text { min-width: 42px; justify-content: center; cursor: pointer; }
    .profit-loss-page .report-channel-select {
        appearance: none; -webkit-appearance: none; -moz-appearance: none;
        padding-right: 34px !important; cursor: pointer; background-color: #fff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364758b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important;
        background-position: right 11px center !important; background-repeat: no-repeat !important; background-size: 12px 12px !important;
    }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    .profit-loss-page .report-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; }
    .profit-loss-page .report-toolbar .btn { min-height: 38px; border-radius: 7px; }
    .profit-loss-page .report-metrics { margin-left: -6px; margin-right: -6px; }
    .profit-loss-page .report-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .profit-loss-page .report-metrics .card { height: 100%; min-height: 108px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .profit-loss-page .report-metrics .card-body { display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .profit-loss-page .report-metrics .icon-big { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px; }
    .profit-loss-page .metric-sales .icon-big { background: #eef2ff; color: #4f46e5; }
    .profit-loss-page .metric-cogs .icon-big { background: #fef2f2; color: #dc2626; }
    .profit-loss-page .metric-profit .icon-big { background: #ecfdf5; color: #059669; }
    .profit-loss-page .metric-margin .icon-big { background: #fffbeb; color: #d97706; }
    .profit-loss-page .report-metrics .card-category { color: #64748b; font-size: 11.5px; font-weight: 600; text-transform: uppercase; }
    .profit-loss-page .report-metrics .card-title { margin: 0; color: #0f172a; font-size: 19px; white-space: nowrap; }
    .profit-loss-page .report-card { overflow: hidden; height: 100%; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .profit-loss-page .report-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .profit-loss-page .report-card .card-header h6 { margin: 0; color: #1e293b; font-size: 13px; font-weight: 700; }
    .profit-loss-page .report-card .card-header h6 i { width: 20px; color: #6366f1; text-align: center; }
    .profit-loss-page .report-card .table { margin-bottom: 0; font-size: 12.5px; }
    .profit-loss-page .report-card .table thead th { padding: 10px 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .profit-loss-page .report-card .table tbody td { padding: 10px; border-color: #eef2f6; vertical-align: middle; }
    .profit-loss-page .report-card .table tbody tr:hover { background: #f8fafc; }
    .profit-loss-page .report-card .badge { padding: 5px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
    .profit-loss-page .payment-item { min-height: 68px; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; }
    .profit-loss-page .payment-item .payment-label { color: #64748b; font-size: 10px; font-weight: 700; text-transform: uppercase; }
    .profit-loss-page .payment-item .payment-value { color: #0f172a; font-size: 14px; font-weight: 800; }
    .profit-loss-page .profit-banner { margin-bottom: 16px; padding: 15px 18px; border: 1px solid #bbf7d0; border-radius: 12px; background: linear-gradient(135deg, #f0fdf4, #ecfdf5); box-shadow: 0 3px 10px rgba(15, 23, 42, .04); }
    .profit-loss-page .profit-banner .banner-label { color: #166534; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .profit-loss-page .profit-banner .banner-value { color: #047857; font-size: 22px; font-weight: 800; }
    @media (max-width: 767.98px) {
        .profit-loss-page .report-metrics .card-body { min-height: 96px; padding: 14px 12px; }
        .profit-loss-page .report-metrics .icon-big { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .profit-loss-page .report-metrics .card-title { font-size: 16px; }
    }
    @media print {
        .profit-loss-page .page-heading .card, .profit-loss-page .report-toolbar { display: none !important; }
        .profit-loss-page { padding-top: 0; }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper profit-loss-page fade-in-up">
    <div class="page-heading">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="card">
            <div class="card-body">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @foreach ($breadcrumbs as $breadcrumb)
                            @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                                <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}"><i class="fa {{ $loop->first ? 'fa-home' : 'fa-chart-line' }}"></i> {{ $breadcrumb['name'] }}</a></li>
                            @else
                                <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3 mb-3" style="gap: 10px;">
        <p class="text-muted font-13 mb-0">{{ __('perfume.text_report_profit_loss_subtitle') }}</p>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="{{ route('perfume.reports.export', ['type' => 'profit-loss', 'start_date' => $startDate, 'end_date' => $endDate, 'location_id' => is_array($locationId) ? null : $locationId]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
                <i class="fas fa-file-excel me-1"></i> Ekspor CSV
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm font-weight-bold">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="report-toolbar mb-3">
        <div class="report-toolbar-title mb-2"><i class="fas fa-sliders-h text-primary me-1"></i> Filter Laporan</div>
        <form method="GET" action="{{ route('perfume.reports.profit_loss') }}" class="row align-items-end">
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
                <label for="profit-loss-start-date">Tanggal Mulai</label>
                <div class="input-group">
                    <div class="input-group date report-date-picker" id="dtp-profit-loss-start" data-target-input="nearest">
                        <input type="text" id="profit-loss-start-date" name="start_date" class="form-control datetimepicker-input" data-target="#dtp-profit-loss-start" value="{{ $startDate }}" autocomplete="off">
                        <div class="input-group-text" data-target="#dtp-profit-loss-start" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
                <label for="profit-loss-end-date">Tanggal Selesai</label>
                <div class="input-group">
                    <div class="input-group date report-date-picker" id="dtp-profit-loss-end" data-target-input="nearest">
                        <input type="text" id="profit-loss-end-date" name="end_date" class="form-control datetimepicker-input" data-target="#dtp-profit-loss-end" value="{{ $endDate }}" autocomplete="off">
                        <div class="input-group-text" data-target="#dtp-profit-loss-end" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
                <label for="profit-loss-channel">Kanal Penjualan</label>
                <select id="profit-loss-channel" name="channel" class="form-control report-channel-select">
                    <option value="all" {{ $channel === 'all' ? 'selected' : '' }}>Semua Kanal Penjualan</option>
                    <option value="retail" {{ $channel === 'retail' ? 'selected' : '' }}>Hanya Kasir POS Retail</option>
                    <option value="wholesale" {{ $channel === 'wholesale' ? 'selected' : '' }}>Hanya Grosir B2B</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                <label for="profit-loss-location">Lokasi</label>
                <select id="profit-loss-location" name="location_id" class="form-control report-location-select" {{ $locations->count() > 1 ? '' : 'disabled' }}>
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
            <div class="col-lg-1 col-md-4 col-sm-6 mb-2">
                <button type="submit" class="btn btn-primary font-weight-bold w-100">
                    <i class="fas fa-filter me-1"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- 4 Main Financial Metrics -->
    <div class="row report-metrics mb-3">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-sales">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-primary">
                                <i class="fas fa-cash-register"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Penjualan Bersih (Omset)</p>
                                <h4 class="card-title font-weight-bold text-primary">Rp {{ number_format($summary['net_sales'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">{{ $summary['total_orders'] }} Transaksi Berhasil</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-cogs">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-danger">
                                <i class="fas fa-calculator"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total HPP Bahan (COGS)</p>
                                <h4 class="card-title font-weight-bold text-danger">Rp {{ number_format($summary['total_cogs'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Bibit + Pelarut + Botol</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-profit">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-success">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Laba Kotor (Gross Profit)</p>
                                <h4 class="card-title font-weight-bold text-success">Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Keuntungan Sebelum Beban Ops</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-margin">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-warning">
                                <i class="fas fa-percentage"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Margin Keuntungan</p>
                                <h4 class="card-title font-weight-bold text-warning">{{ $summary['gross_margin_pct'] }}%</h4>
                                <span class="font-10 text-muted">Rata-rata Margin Bersih</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analisis Kanal Penjualan & Metode Pembayaran -->
    <div class="profit-banner d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <div class="banner-label"><i class="fas fa-chart-line me-1"></i> Ringkasan Profit & Loss</div>
            <div class="font-12 text-muted mt-1">Periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
        </div>
        <div class="banner-value">Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</div>
    </div>

    <div class="row mb-3">
        <!-- Performa Kanal: Retail vs Grosir -->
        <div class="col-lg-6 mb-3">
            <div class="card report-card">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-store me-1"></i> Performa Berdasarkan Kanal Penjualan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>Kanal</th>
                                    <th class="text-center">Order</th>
                                    <th class="text-right">Penjualan</th>
                                    <th class="text-right">HPP</th>
                                    <th class="text-right">Laba Kotor</th>
                                    <th class="text-center">Margin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($channels as $c)
                                    <tr>
                                        <td><strong>{{ $c['label'] }}</strong></td>
                                        <td class="text-center">{{ $c['count'] }}</td>
                                        <td class="text-right font-weight-bold">Rp {{ number_format($c['net_sales'], 0, ',', '.') }}</td>
                                        <td class="text-right text-muted">Rp {{ number_format($c['cogs'], 0, ',', '.') }}</td>
                                        <td class="text-right text-success font-weight-bold">Rp {{ number_format($c['gross_profit'], 0, ',', '.') }}</td>
                                        <td class="text-center"><span class="badge badge-success font-11">{{ $c['margin_pct'] }}%</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekap Metode Pembayaran -->
        <div class="col-lg-6 mb-3">
            <div class="card report-card">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-wallet me-1"></i> Realisasi Kas Berdasarkan Metode Bayar</h6>
                </div>
                <div class="card-body font-12">
                    <div class="row g-2">
                        @forelse($paymentMethods as $method => $amount)
                            <div class="col-6">
                                <div class="payment-item">
                                    <span class="payment-label">{{ $method }}</span>
                                    <h5 class="payment-value mb-0">Rp {{ number_format((float) $amount, 0, ',', '.') }}</h5>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted py-3">Belum ada realisasi pembayaran pada periode ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trend Penjualan & Laba Harian -->
    <div class="card report-card mb-3">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-calendar-alt me-1"></i> Rekap Penjualan & Laba Harian</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-center">Jml Transaksi</th>
                            <th class="text-right">Penjualan Bersih</th>
                            <th class="text-right">HPP Bahan Baku</th>
                            <th class="text-right">Laba Kotor</th>
                            <th class="text-center">Margin %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daily as $d)
                            @php
                                $dMargin = $d['net_sales'] > 0 ? round(($d['gross_profit'] / $d['net_sales']) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td><strong>{{ \Carbon\Carbon::parse($d['date'])->translatedFormat('d F Y') }}</strong></td>
                                <td class="text-center">{{ $d['orders_count'] }}</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($d['net_sales'], 0, ',', '.') }}</td>
                                <td class="text-right text-muted">Rp {{ number_format($d['cogs'], 0, ',', '.') }}</td>
                                <td class="text-right text-success font-weight-bold">Rp {{ number_format($d['gross_profit'], 0, ',', '.') }}</td>
                                <td class="text-center"><span class="badge badge-light font-11">{{ $dMargin }}%</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Tidak ada transaksi pada periode yang dipilih.</td>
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
    const reportDatePickerIcons = {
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

    $('#dtp-profit-loss-start, #dtp-profit-loss-end').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: reportDatePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });
});
</script>
@endpush
