@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .payables-page { padding-top: 14px; padding-bottom: 24px; }
    .payables-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .payables-page .page-heading .card-body { padding: 12px 16px; }
    .payables-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .payables-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .payables-page .breadcrumb-item a:hover { color: #2563eb; }
    .payables-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .payables-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .payables-page .payables-metrics { margin-left: -6px; margin-right: -6px; }
    .payables-page .payables-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .payables-page .payables-metrics .card {
        height: 100%; min-height: 108px; border: 1px solid #e2e8f0;
        border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .payables-page .payables-metrics .card-body { display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .payables-page .payables-metrics .icon-big {
        display: inline-flex; align-items: center; justify-content: center;
        flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px;
        border-radius: 12px; font-size: 20px;
    }
    .payables-page .payables-metrics .metric-current .icon-big { background: #ecfdf5; color: #059669; }
    .payables-page .payables-metrics .metric-130 .icon-big { background: #fffbeb; color: #d97706; }
    .payables-page .payables-metrics .metric-3160 .icon-big { background: #fff7ed; color: #ea580c; }
    .payables-page .payables-metrics .metric-over .icon-big { background: #fef2f2; color: #dc2626; }
    .payables-page .payables-metrics .numbers { min-width: 0; }
    .payables-page .payables-metrics .card-category { color: #64748b; font-size: 11.5px; font-weight: 600; text-transform: uppercase; }
    .payables-page .payables-metrics .card-title { margin: 0; color: #0f172a; font-size: 19px; white-space: nowrap; }
    .payables-total-banner {
        position: relative; overflow: hidden; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
        gap: 12px; margin-bottom: 16px; padding: 18px 20px;
        border-radius: 12px; color: #fff;
        background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
        box-shadow: 0 6px 18px rgba(79, 70, 229, .28);
    }
    .payables-total-banner::after { position: absolute; right: -40px; top: -60px; width: 200px; height: 200px; border-radius: 50%; background: #fff; content: ""; opacity: .08; }
    .payables-total-banner > div { position: relative; z-index: 1; }
    .payables-total-banner .banner-eyebrow { margin-bottom: 2px; color: rgba(255, 255, 255, .75); font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .payables-total-banner .banner-value { margin: 0; color: #fff; font-size: 28px; font-weight: 800; }
    .payables-total-banner .banner-desc { margin: 6px 0 0; max-width: 60ch; color: rgba(255, 255, 255, .7); font-size: 12px; }
    .payables-card { overflow: hidden; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .payables-card > .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .payables-card .card-title { color: #1e293b; font-size: 14px; }
    .payables-toolbar {
        padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px;
        background: #f8fafc;
    }
    .payables-toolbar label { display: block; min-height: 18px; margin-bottom: 4px; color: #64748b; font-size: 11.5px; font-weight: 700; }
    .payables-toolbar .bootstrap-select > .dropdown-toggle {
        display: flex; align-items: center; justify-content: space-between; min-height: 38px;
        padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
        background: #fff; color: #1e293b; font-size: 13px;
    }
    .payables-toolbar .filter-heading { color: #334155; font-size: 13px; font-weight: 700; }
    .payables-toolbar .btn-reset-filter { min-height: 36px; border-radius: 7px; }
    .payables-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .payables-actions .btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px;
        border-radius: 8px; font-size: 13px; font-weight: 600; line-height: 1.2;
        white-space: nowrap; box-shadow: 0 2px 6px rgba(15, 23, 42, .1);
    }
    .payables-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .16); }
    #table-payables thead th { padding: 11px 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 12px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    #table-payables.dataTable thead th:not(.sorting_disabled) {
        padding-right: 30px; cursor: pointer; position: relative;
    }
    #table-payables.dataTable thead th:not(.sorting_disabled)::after {
        color: #94a3b8; opacity: .8;
    }
    #table-payables.dataTable thead th.sorting_asc::after,
    #table-payables.dataTable thead th.sorting_desc::after {
        color: #4f46e5; opacity: 1;
    }
    #table-payables tbody td { padding: 10px; border-color: #eef2f6; font-size: 13.5px; vertical-align: middle; }
    #table-payables tbody tr:hover { background: #f8fafc; }
    #table-payables .badge { padding: 5px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
    #table-payables_wrapper .dataTables_filter { flex: 1 1 auto; }
    #table-payables_wrapper .dataTables_filter input[type="search"] {
        min-height: 38px; margin-left: 8px; padding: 7px 12px;
        border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;
    }
    #table-payables_wrapper .dataTables_filter input[type="search"]:focus {
        border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .15);
    }
    #table-payables_wrapper .dataTables_info { color: #64748b; font-size: 12.5px; }
    #table-payables_wrapper .dataTables_paginate .pagination { border: 1px solid #e2e8f0; border-radius: 8px; margin: 0; overflow: hidden; box-shadow: none; }
    #table-payables_wrapper .dataTables_paginate .pagination li a { color: #475569; }
    #table-payables_wrapper .dataTables_paginate .pagination li a:hover { background: #f1f5f9; }
    #table-payables_wrapper .dataTables_paginate .pagination li.active a { background: #4f46e5; border-color: #4f46e5; }
    @media (max-width: 767.98px) {
        .payables-page .payables-metrics .card-body { min-height: 96px; padding: 14px 12px; }
        .payables-page .payables-metrics .icon-big { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .payables-page .payables-metrics .card-title { font-size: 16px; }
        .payables-total-banner { padding: 15px; }
        .payables-total-banner .banner-value { font-size: 23px; }
        .payables-actions { width: 100%; justify-content: flex-start; margin-top: 8px; }
        .payables-actions .btn { flex: 1 1 auto; }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper payables-page fade-in-up">
    <div class="page-heading">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="card">
            <div class="card-body">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @foreach ($breadcrumbs as $breadcrumb)
                            @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                                <li class="breadcrumb-item">
                                    <a href="{{ $breadcrumb['url'] }}">
                                        <i class="fa {{ $loop->first ? 'fa-home' : 'fa-file-invoice' }}"></i>
                                        {{ $breadcrumb['name'] }}
                                    </a>
                                </li>
                            @else
                                <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <p class="text-muted font-13 mt-3 mb-3">{{ __('perfume.text_payables_subtitle') }}</p>

    <!-- Ringkasan Aging Hutang -->
    <div class="row payables-metrics mb-3">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-current">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center"><i class="fas fa-clock"></i></div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">{{ __('perfume.text_aging_current_title') }}</p>
                                <h4 class="card-title font-weight-bold">Rp {{ number_format($summary['current'], 0, ',', '.') }}</h4>
                                <span class="font-11 text-muted d-block">{{ __('perfume.text_aging_current_note') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-130">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center"><i class="fas fa-hourglass-start"></i></div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">{{ __('perfume.text_aging_1_30_title') }}</p>
                                <h4 class="card-title font-weight-bold">Rp {{ number_format($summary['bracket_1_30'], 0, ',', '.') }}</h4>
                                <span class="font-11 text-muted d-block">{{ __('perfume.text_aging_1_30_note') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-3160">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center"><i class="fas fa-hourglass-half"></i></div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">{{ __('perfume.text_aging_31_60_title') }}</p>
                                <h4 class="card-title font-weight-bold">Rp {{ number_format($summary['bracket_31_60'], 0, ',', '.') }}</h4>
                                <span class="font-11 text-muted d-block">{{ __('perfume.text_aging_31_60_note') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round metric-over">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center"><i class="fas fa-exclamation-triangle"></i></div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">{{ __('perfume.text_aging_over_60_title') }}</p>
                                <h4 class="card-title font-weight-bold">Rp {{ number_format($summary['bracket_over_60'], 0, ',', '.') }}</h4>
                                <span class="font-11 text-danger font-weight-bold d-block">{{ __('perfume.text_aging_over_60_note') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Hutang Berjalan -->
    <div class="payables-total-banner mb-3">
        <div>
            <div class="banner-eyebrow"><i class="fas fa-file-invoice-dollar me-1"></i> {{ __('perfume.text_total_payables_banner') }}</div>
            <h2 class="banner-value">Rp {{ number_format($summary['total_payable'], 0, ',', '.') }}</h2>
            <p class="banner-desc">{{ __('perfume.text_total_payables_banner_desc') }}</p>
        </div>
        <div>
            <span class="badge badge-light text-primary font-11"><i class="fas fa-truck-loading me-1"></i> {{ count($suppliers) }} Supplier</span>
        </div>
    </div>

    <!-- Tabel Aging Hutang Berdasarkan Pemasok -->
    <div class="card payables-card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
            <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-file-invoice-dollar me-1 text-primary"></i> {{ __('perfume.text_payables_table_title') }}</h5>
            <div class="payables-actions">
                <a href="{{ route('purchasing.receipts') }}" class="btn btn-light border">
                    <i class="fas fa-dolly-flatbed me-1"></i> {{ __('perfume.text_grn_title') }}
                </a>
                <a href="{{ route('purchasing.suppliers') }}" class="btn btn-primary">
                    <i class="fas fa-truck-loading me-1"></i> {{ __('perfume.text_suppliers_title') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="payables-toolbar mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                    <div class="filter-heading"><i class="fas fa-sliders-h text-primary me-1"></i> Filter Hutang</div>
                    <button type="button" id="button-reset-payables-filter" class="btn btn-outline-secondary btn-sm btn-reset-filter">
                        <i class="fas fa-rotate-left me-1"></i> Reset Filter
                    </button>
                </div>
                <div class="row align-items-end">
                    <div class="col-md-4 col-sm-6 mb-2 mb-md-0">
                        <label for="filter-payable-supplier">Supplier</label>
                        <select id="filter-payable-supplier" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" title="Semua Supplier">
                            <option value="">Semua Supplier</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup['supplier_id'] }}">{{ $sup['supplier_name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-2 mb-md-0">
                        <label for="filter-payable-aging">Status Aging</label>
                        <select id="filter-payable-aging" class="selectpicker form-control" data-width="100%" title="Semua Status Aging">
                            <option value="">Semua Status Aging</option>
                            <option value="current">Belum Jatuh Tempo (Lancar)</option>
                            <option value="1_30">Menunggak 1 - 30 Hari</option>
                            <option value="31_60">Menunggak 31 - 60 Hari</option>
                            <option value="over_60">Menunggak &gt; 60 Hari</option>
                        </select>
                    </div>
                    <div class="col-md-4 col-sm-12 text-muted font-12 mb-2 mb-md-0">
                        <i class="fas fa-info-circle me-1 text-primary"></i>
                        Filter aging berdasarkan saldo hutang supplier saat ini.
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100" id="table-payables">
                    <thead>
                        <tr>
                            <th>{{ __('perfume.col_code') }}</th>
                            <th>{{ __('perfume.col_supplier') }}</th>
                            <th>{{ __('perfume.col_payment_account') }}</th>
                            <th class="text-right">{{ __('perfume.col_current') }}</th>
                            <th class="text-right">{{ __('perfume.col_days_1_30') }}</th>
                            <th class="text-right">{{ __('perfume.col_days_31_60') }}</th>
                            <th class="text-right">{{ __('perfume.col_over_60_days') }}</th>
                            <th class="text-right font-weight-bold">{{ __('perfume.col_total_payable') }}</th>
                            <th class="text-center" width="100">{{ __('perfume.text_action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $sup)
                            <tr class="payable-row"
                                data-supplier-id="{{ $sup['supplier_id'] }}"
                                data-aging-current="{{ (float) $sup['current'] }}"
                                data-aging-1-30="{{ (float) $sup['bracket_1_30'] }}"
                                data-aging-31-60="{{ (float) $sup['bracket_31_60'] }}"
                                data-aging-over-60="{{ (float) $sup['bracket_over_60'] }}">
                                <td><code>{{ $sup['supplier_code'] }}</code></td>
                                <td>
                                    <strong><a href="{{ route('purchasing.payable.supplier', ['supplierToken' => $sup['supplier_token']]) }}">{{ $sup['supplier_name'] }}</a></strong>
                                    <div class="font-11 text-muted">{{ __('perfume.text_supplier_term_line', ['term' => $sup['payment_terms_days'] > 0 ? $sup['payment_terms_days'] . ' ' . __('perfume.text_days_suffix') : 'COD', 'phone' => $sup['phone'] ?: '-']) }}</div>
                                </td>
                                <td>{{ $sup['bank_info'] ?: '-' }}</td>
                                <td class="text-right" data-order="{{ (float) $sup['current'] }}">{{ $sup['current'] > 0 ? 'Rp ' . number_format($sup['current'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right text-warning font-weight-bold" data-order="{{ (float) $sup['bracket_1_30'] }}">{{ $sup['bracket_1_30'] > 0 ? 'Rp ' . number_format($sup['bracket_1_30'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right text-danger font-weight-bold" data-order="{{ (float) $sup['bracket_31_60'] }}">{{ $sup['bracket_31_60'] > 0 ? 'Rp ' . number_format($sup['bracket_31_60'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right font-weight-bold" data-order="{{ (float) $sup['bracket_over_60'] }}">{{ $sup['bracket_over_60'] > 0 ? 'Rp ' . number_format($sup['bracket_over_60'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right font-weight-bold text-primary font-14" data-order="{{ (float) $sup['total_payable'] }}">
                                    Rp {{ number_format($sup['total_payable'], 0, ',', '.') }}
                                    <div class="font-10 text-muted">({{ __('perfume.text_receipts_count', ['count' => $sup['receipts_count']]) }})</div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('purchasing.payable.supplier', ['supplierToken' => $sup['supplier_token']]) }}" class="btn btn-outline-primary btn-sm py-1 font-11 font-weight-bold">
                                        <i class="fas fa-book me-1"></i> {{ __('perfume.text_detail_short') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            {{-- DataTables renders the empty-state row from language.emptyTable. --}}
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
    $('.payables-toolbar .selectpicker').selectpicker();

    $.fn.dataTable.ext.search.push(function(settings, searchData, index) {
        if (settings.nTable.id !== 'table-payables') return true;

        const supplier = String($('#filter-payable-supplier').val() || '');
        const aging = String($('#filter-payable-aging').val() || '');
        const row = settings.aoData[index]?.nTr;
        if (!row) return true;

        if (supplier && String($(row).data('supplier-id')) !== supplier) {
            return false;
        }

        if (aging) {
            const agingValue = parseFloat($(row).attr('data-aging-' + aging.replace('_', '-'))) || 0;
            if (agingValue <= 0) return false;
        }

        return true;
    });

    const table = $('#table-payables').DataTable({
        pageLength: 25,
        order: [[7, 'desc']],
        columns: [
            { type: 'string' },
            { type: 'string' },
            { orderable: false },
            { type: 'num' },
            { type: 'num' },
            { type: 'num' },
            { type: 'num' },
            { type: 'num' },
            { orderable: false }
        ],
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-3"lf>rt<"row align-items-center mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
        language: {
            search: "",
            searchPlaceholder: "{{ __('perfume.text_search_supplier_placeholder') }}",
            emptyTable: "{{ __('perfume.text_no_payables_data') }}",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        }
    });

    $('#filter-payable-supplier, #filter-payable-aging').on('changed.bs.select', function() {
        table.draw();
    });

    $('#button-reset-payables-filter').on('click', function() {
        $('#filter-payable-supplier, #filter-payable-aging')
            .val('')
            .selectpicker('refresh');
        table.draw();
    });
});
</script>
@endpush
