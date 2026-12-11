@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .best-sellers-page { padding-top: 14px; padding-bottom: 24px; }
    .best-sellers-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .best-sellers-page .page-heading .card-body { padding: 12px 16px; }
    .best-sellers-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .best-sellers-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .best-sellers-page .breadcrumb-item a:hover { color: #2563eb; }
    .best-sellers-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .best-sellers-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .best-sellers-page .report-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .best-sellers-page .report-toolbar label { display: block; min-height: 18px; margin-bottom: 4px; color: #64748b; font-size: 11.5px; font-weight: 700; }
    .best-sellers-page .report-toolbar .form-control, .best-sellers-page .report-toolbar .input-group-text { min-height: 38px; border-color: #cbd5e1; font-size: 13px; }
    .best-sellers-page .report-toolbar .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .15); }
    .best-sellers-page .report-toolbar .input-group-text { background: #fff; color: #64748b; }
    .best-sellers-page .report-toolbar .btn { min-height: 38px; border-radius: 7px; }
    .best-sellers-page .report-toolbar .report-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; }
    .best-sellers-page .report-date-picker .input-group-text { min-width: 42px; justify-content: center; cursor: pointer; }
    .best-sellers-page .report-limit-select { appearance: none; -webkit-appearance: none; -moz-appearance: none; padding-right: 34px !important; cursor: pointer; background-color: #fff !important; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364758b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important; background-position: right 11px center !important; background-repeat: no-repeat !important; background-size: 12px 12px !important; }
    .best-sellers-page .report-card { overflow: hidden; height: 100%; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .best-sellers-page .report-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .best-sellers-page .report-card .card-header h5, .best-sellers-page .report-card .card-header h6 { margin: 0; color: #1e293b; font-size: 14px; font-weight: 700; }
    .best-sellers-page .report-card .card-header i { color: #6366f1; }
    .best-sellers-page .olfactory-item { min-height: 132px; padding: 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; text-align: center; box-shadow: 0 2px 6px rgba(15, 23, 42, .04); }
    .best-sellers-page .olfactory-item .percentage { color: #0f172a; font-size: 25px; font-weight: 800; line-height: 1.1; }
    .best-sellers-page .olfactory-item .volume { color: #64748b; font-size: 11px; }
    .best-sellers-page .report-card .table { margin-bottom: 0; font-size: 12.5px; }
    .best-sellers-page .report-card .table thead th { padding: 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .best-sellers-page .report-card .table tbody td { padding: 10px; border-color: #eef2f6; vertical-align: middle; }
    .best-sellers-page .report-card .table tbody tr:hover { background: #f8fafc; }
    .best-sellers-page .report-card .badge { padding: 5px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    @media (max-width: 767.98px) { .best-sellers-page .olfactory-item { min-height: 116px; padding: 11px; } .best-sellers-page .olfactory-item .percentage { font-size: 21px; } }
    @media print { .best-sellers-page .page-heading .card, .best-sellers-page .report-toolbar { display: none !important; } .best-sellers-page { padding-top: 0; } }
</style>
@endpush

@section('content')
<div class="content-wrapper best-sellers-page fade-in-up">
    <div class="page-heading">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="card"><div class="card-body"><nav aria-label="breadcrumb"><ol class="breadcrumb">
            @foreach ($breadcrumbs as $breadcrumb)
                @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                    <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}"><i class="fa {{ $loop->first ? 'fa-home' : 'fa-trophy' }}"></i> {{ $breadcrumb['name'] }}</a></li>
                @else
                    <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                @endif
            @endforeach
        </ol></nav></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3 mb-3" style="gap: 10px;">
        <p class="text-muted font-13 mb-0">{{ __('perfume.text_report_best_sellers_subtitle') }}</p>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="{{ route('perfume.reports.export', ['type' => 'best-sellers', 'start_date' => $startDate, 'end_date' => $endDate, 'location_id' => is_array($locationId) ? null : $locationId]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
                <i class="fas fa-file-excel me-1"></i> Ekspor CSV
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm font-weight-bold">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="report-toolbar mb-3">
        <div class="report-toolbar-title mb-2"><i class="fas fa-sliders-h text-primary me-1"></i> Filter Laporan</div>
        <form method="GET" action="{{ route('perfume.reports.best_sellers') }}" class="row align-items-end">
                <div class="col-lg-3 col-md-4 col-sm-6 mb-2"><label for="best-sellers-start-date">Tanggal Mulai</label><div class="input-group date report-date-picker" id="dtp-best-sellers-start" data-target-input="nearest">
                    <input type="text" id="best-sellers-start-date" name="start_date" class="form-control datetimepicker-input" data-target="#dtp-best-sellers-start" value="{{ $startDate }}" autocomplete="off"><div class="input-group-text" data-target="#dtp-best-sellers-start" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                </div></div>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-2"><label for="best-sellers-end-date">Tanggal Selesai</label><div class="input-group date report-date-picker" id="dtp-best-sellers-end" data-target-input="nearest">
                    <input type="text" id="best-sellers-end-date" name="end_date" class="form-control datetimepicker-input" data-target="#dtp-best-sellers-end" value="{{ $endDate }}" autocomplete="off"><div class="input-group-text" data-target="#dtp-best-sellers-end" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                </div></div>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-2"><label for="best-sellers-limit">Jumlah Peringkat</label>
                    <select id="best-sellers-limit" name="limit" class="form-control report-limit-select">
                        <option value="10" {{ $limit == 10 ? 'selected' : '' }}>Top 10 Aroma</option>
                        <option value="15" {{ $limit == 15 ? 'selected' : '' }}>Top 15 Aroma</option>
                        <option value="25" {{ $limit == 25 ? 'selected' : '' }}>Top 25 Aroma</option>
                        <option value="50" {{ $limit == 50 ? 'selected' : '' }}>Top 50 Aroma</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-2"><label for="best-sellers-location">Lokasi</label>
                    <select id="best-sellers-location" name="location_id" class="form-control report-location-select" {{ $locations->count() > 1 ? '' : 'disabled' }}>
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
                <div class="col-lg-1 col-md-4 col-sm-6 mb-2"><button type="submit" class="btn btn-primary font-weight-bold w-100"><i class="fas fa-filter me-1"></i> Tampilkan</button></div>
        </form>
    </div>

    <!-- Distribusi Keluarga Aroma (Olfactory Families) -->
    <div class="card report-card mb-3">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-chart-pie me-1"></i> Distribusi Preferensi Keluarga Aroma Pelanggan</h6>
        </div>
        <div class="card-body font-12">
            <div class="row g-3">
                @forelse($olfactoryDistribution as $dist)
                    <div class="col-sm-6 col-md-3">
                        <div class="olfactory-item h-100 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge mb-2 font-11 text-white" style="background-color: {{ $dist['badge_color'] }};">
                                    {{ $dist['name'] }}
                                </span>
                                <h3 class="percentage mb-0">{{ $dist['percentage'] }}%</h3>
                            </div>
                            <div class="volume mt-2">
                                Volume: <strong>{{ number_format($dist['total_volume'], 0, ',', '.') }}</strong> ml/pcs
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-3">Belum ada data penjualan aroma pada periode ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tabel Peringkat Aroma & Produk Terlaris -->
    <div class="card report-card mb-3">
        <div class="card-header">
            <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-trophy text-warning me-1"></i> Peringkat Bibit Parfum & Produk Terlaris (Fast-Moving)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th width="60" class="text-center">Rank</th>
                            <th>Kode</th>
                            <th>Nama Aroma / Produk</th>
                            <th>Brand Produsen Bibit</th>
                            <th>Keluarga Aroma</th>
                            <th class="text-center">Total Volume Terjual</th>
                            <th class="text-right">Total Nilai Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rankings as $idx => $r)
                            <tr>
                                <td class="text-center align-middle font-weight-bold">
                                    @if($idx === 0)
                                        <span class="badge badge-warning text-dark font-12"><i class="fas fa-crown me-1"></i> #1</span>
                                    @elseif($idx === 1)
                                        <span class="badge badge-light border text-dark font-12">#2</span>
                                    @elseif($idx === 2)
                                        <span class="badge badge-light border text-dark font-12">#3</span>
                                    @else
                                        <span class="text-muted font-12">#{{ $idx + 1 }}</span>
                                    @endif
                                </td>
                                <td class="align-middle"><code>{{ $r['product_code'] }}</code></td>
                                <td class="align-middle font-weight-bold font-13 text-dark">{{ $r['product_name'] }}</td>
                                <td class="align-middle"><span class="badge badge-light border">{{ $r['brand_name'] }}</span></td>
                                <td class="align-middle"><span class="badge badge-light text-muted">{{ $r['profile_name'] }}</span></td>
                                <td class="text-center align-middle font-weight-bold text-primary font-14">
                                    {{ number_format($r['total_qty'], 0, ',', '.') }} <span class="font-11 text-muted">{{ $r['unit_symbol'] }}</span>
                                </td>
                                <td class="text-right align-middle font-weight-bold font-13 text-success">
                                    Rp {{ number_format($r['total_revenue'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat penjualan produk pada rentang tanggal ini.</td>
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
    const bestSellersDatePickerIcons = {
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

    $('#dtp-best-sellers-start, #dtp-best-sellers-end').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: bestSellersDatePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });
});
</script>
@endpush
