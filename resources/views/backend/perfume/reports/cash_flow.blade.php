@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .cash-flow-page { padding-top: 14px; padding-bottom: 24px; }
    .cash-flow-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .cash-flow-page .page-heading .card-body { padding: 12px 16px; }
    .cash-flow-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .cash-flow-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .cash-flow-page .breadcrumb-item a:hover { color: #2563eb; }
    .cash-flow-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .cash-flow-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .cash-flow-page .report-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .cash-flow-page .report-toolbar label { display: block; min-height: 18px; margin-bottom: 4px; color: #64748b; font-size: 11.5px; font-weight: 700; }
    .cash-flow-page .report-toolbar .form-control, .cash-flow-page .report-toolbar .input-group-text { min-height: 38px; border-color: #cbd5e1; font-size: 13px; }
    .cash-flow-page .report-toolbar .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .15); }
    .cash-flow-page .report-toolbar .input-group-text { background: #fff; color: #64748b; }
    .cash-flow-page .report-toolbar .btn { min-height: 38px; border-radius: 7px; }
    .cash-flow-page .report-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; }
    .cash-flow-page .report-date-picker .input-group-text { min-width: 42px; justify-content: center; cursor: pointer; }
    .cash-flow-page .cash-metrics { margin-left: -6px; margin-right: -6px; }
    .cash-flow-page .cash-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .cash-flow-page .cash-metrics .card { height: 100%; min-height: 108px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .cash-flow-page .cash-metrics .card-body { display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .cash-flow-page .cash-metrics .icon-big { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px; }
    .cash-flow-page .metric-inflow .icon-big { background: #ecfdf5; color: #059669; }
    .cash-flow-page .metric-outflow .icon-big { background: #fef2f2; color: #dc2626; }
    .cash-flow-page .metric-net .icon-big { background: #eef2ff; color: #4f46e5; }
    .cash-flow-page .cash-metrics .card-category { color: #64748b; font-size: 11.5px; font-weight: 600; text-transform: uppercase; }
    .cash-flow-page .cash-metrics .card-title { margin: 0; color: #0f172a; font-size: 19px; white-space: nowrap; }
    .cash-flow-page .report-card { overflow: hidden; height: 100%; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .cash-flow-page .report-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .cash-flow-page .report-card .card-header h6 { margin: 0; color: #1e293b; font-size: 13px; font-weight: 700; }
    .cash-flow-page .report-card .card-header h6 i { width: 20px; color: #6366f1; text-align: center; }
    .cash-flow-page .report-card .table { margin-bottom: 0; font-size: 12.5px; }
    .cash-flow-page .report-card .table thead th { padding: 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .cash-flow-page .report-card .table tbody td { padding: 10px; border-color: #eef2f6; vertical-align: middle; }
    .cash-flow-page .report-card .table tbody tr:hover { background: #f8fafc; }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    @media (max-width: 767.98px) { .cash-flow-page .cash-metrics .card-body { min-height: 96px; padding: 14px 12px; } .cash-flow-page .cash-metrics .icon-big { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; } .cash-flow-page .cash-metrics .card-title { font-size: 16px; } }
    @media print { .cash-flow-page .page-heading .card, .cash-flow-page .report-toolbar { display: none !important; } .cash-flow-page { padding-top: 0; } }
</style>
@endpush

@section('content')
<div class="content-wrapper cash-flow-page fade-in-up">
    <div class="page-heading">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="card"><div class="card-body"><nav aria-label="breadcrumb"><ol class="breadcrumb">
            @foreach ($breadcrumbs as $breadcrumb)
                @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                    <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}"><i class="fa {{ $loop->first ? 'fa-home' : 'fa-money-bill-wave' }}"></i> {{ $breadcrumb['name'] }}</a></li>
                @else
                    <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                @endif
            @endforeach
        </ol></nav></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3 mb-3" style="gap: 10px;">
        <p class="text-muted font-13 mb-0">{{ __('perfume.text_report_cash_flow_subtitle') }}</p>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="{{ route('perfume.reports.export', ['type' => 'cash-flow', 'start_date' => $startDate, 'end_date' => $endDate, 'location_id' => is_array($locationId) ? null : $locationId]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
                <i class="fas fa-file-excel me-1"></i> Ekspor CSV
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm font-weight-bold">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="report-toolbar mb-3">
        <div class="report-toolbar-title mb-2"><i class="fas fa-sliders-h text-primary me-1"></i> Filter Laporan</div>
        <form method="GET" action="{{ route('perfume.reports.cash_flow') }}" class="row align-items-end">
            <div class="col-lg-4 col-md-4 col-sm-6 mb-2"><label for="cash-flow-start-date">Tanggal Mulai</label><div class="input-group date report-date-picker" id="dtp-cash-flow-start" data-target-input="nearest">
                <input type="text" id="cash-flow-start-date" name="start_date" class="form-control datetimepicker-input" data-target="#dtp-cash-flow-start" value="{{ $startDate }}" autocomplete="off"><div class="input-group-text" data-target="#dtp-cash-flow-start" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
            </div></div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2"><label for="cash-flow-end-date">Tanggal Selesai</label><div class="input-group date report-date-picker" id="dtp-cash-flow-end" data-target-input="nearest">
                <input type="text" id="cash-flow-end-date" name="end_date" class="form-control datetimepicker-input" data-target="#dtp-cash-flow-end" value="{{ $endDate }}" autocomplete="off"><div class="input-group-text" data-target="#dtp-cash-flow-end" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
            </div></div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2"><label for="cash-flow-location">Lokasi</label>
                <select id="cash-flow-location" name="location_id" class="form-control report-location-select" {{ $locations->count() > 1 ? '' : 'disabled' }}>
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
            <div class="col-lg-3 col-md-4 col-sm-12 mb-2"><button type="submit" class="btn btn-primary font-weight-bold w-100"><i class="fas fa-filter me-1"></i> Tampilkan</button></div>
        </form>
    </div>

    <!-- 3 Cash Flow Summary Cards -->
    <div class="row cash-metrics mb-3">
        <div class="col-md-4">
            <div class="card card-stats card-round metric-inflow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-success">
                                <i class="fas fa-arrow-circle-down"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0 text-muted">Total Kas Masuk (Inflow)</p>
                                <h4 class="card-title font-weight-bold text-success">Rp {{ number_format($data['total_inflow'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Kasir POS + Pelunasan Piutang</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round metric-outflow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-danger">
                                <i class="fas fa-arrow-circle-up"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0 text-muted">Total Kas Keluar (Outflow)</p>
                                <h4 class="card-title font-weight-bold text-danger">Rp {{ number_format($data['total_outflow'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Pembayaran Hutang Supplier</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round metric-net">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-primary">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0 text-muted">Net Arus Kas Operasional</p>
                                <h4 class="card-title font-weight-bold {{ $data['net_cash_flow'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                    Rp {{ number_format($data['net_cash_flow'], 0, ',', '.') }}
                                </h4>
                                <span class="font-10 text-muted">Surplus / Defisit Kas</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rincian Sumber Arus Kas Masuk & Keluar -->
    <div class="row mb-3">
        <div class="col-md-6 mb-3">
            <div class="card report-card">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-sign-in-alt text-success me-1"></i> Rincian Sumber Kas Masuk</h6>
                </div>
                <div class="card-body font-12">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Penerimaan Kasir POS Retail (Tunai, QRIS, Transfer):</td>
                            <td class="text-right font-weight-bold font-13">Rp {{ number_format($data['inflow_breakdown']['pos_retail'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Penerimaan Pembayaran Piutang Grosir B2B:</td>
                            <td class="text-right font-weight-bold font-13">Rp {{ number_format($data['inflow_breakdown']['wholesale_receivables'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="font-weight-bold">TOTAL ARUS KAS MASUK:</td>
                            <td class="text-right font-weight-bold font-14 text-success">Rp {{ number_format($data['total_inflow'], 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card report-card">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-sign-out-alt text-danger me-1"></i> Rincian Pengeluaran Kas</h6>
                </div>
                <div class="card-body font-12">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Pelunasan Hutang Dagang Pemasok / Supplier:</td>
                            <td class="text-right font-weight-bold font-13">Rp {{ number_format($data['outflow_breakdown']['supplier_payables'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="font-weight-bold">TOTAL ARUS KAS KELUAR:</td>
                            <td class="text-right font-weight-bold font-14 text-danger">Rp {{ number_format($data['total_outflow'], 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Pergerakan Kas Harian -->
    <div class="card report-card mb-3">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-calendar-check me-1"></i> Pergerakan Kas Harian (Daily Cash Movement)</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-right">Arus Kas Masuk</th>
                            <th class="text-right">Arus Kas Keluar</th>
                            <th class="text-right">Net Perubahan Kas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['daily'] as $day)
                            <tr>
                                <td><strong>{{ \Carbon\Carbon::parse($day['date'])->translatedFormat('d F Y') }}</strong></td>
                                <td class="text-right text-success font-weight-bold">Rp {{ number_format($day['inflow'], 0, ',', '.') }}</td>
                                <td class="text-right text-danger font-weight-bold">Rp {{ number_format($day['outflow'], 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold {{ $day['net'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                    Rp {{ number_format($day['net'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada mutasi arus kas tercatat pada rentang tanggal ini.</td>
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
    const cashFlowDatePickerIcons = {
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

    $('#dtp-cash-flow-start, #dtp-cash-flow-end').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: cashFlowDatePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });
});
</script>
@endpush
