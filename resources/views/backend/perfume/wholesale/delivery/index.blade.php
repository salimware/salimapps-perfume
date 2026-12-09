@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .delivery-orders-page {
        padding-top: 14px;
        padding-bottom: 24px;
    }
    .do-metrics {
        margin-left: -6px;
        margin-right: -6px;
    }
    .do-metrics > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
        margin-bottom: 12px;
    }
    .do-metric-card {
        position: relative;
        height: 100%;
        min-height: 108px;
        margin: 0;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .do-metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(15, 23, 42, .1);
    }
    .do-metric-card::after {
        position: absolute;
        right: -24px;
        bottom: -34px;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: currentColor;
        content: "";
        opacity: .045;
    }
    .do-metric-card .card-body {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        min-height: 108px;
        padding: 17px 16px;
    }
    .do-metric-card .metric-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        margin-right: 13px;
        border-radius: 12px;
        font-size: 20px;
    }
    .do-metric-card .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
    .do-metric-card .metric-icon.info { background: #eff6ff; color: #0284c7; }
    .do-metric-card .metric-icon.success { background: #ecfdf5; color: #059669; }
    .do-metric-card .metric-icon.secondary { background: #f1f5f9; color: #475569; }
    .do-metric-card .metric-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .02em;
        line-height: 1.25;
        text-transform: uppercase;
    }
    .do-metric-card .metric-value {
        margin: 0;
        color: #0f172a;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.15;
        white-space: nowrap;
    }
    .do-metric-card .metric-note {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.2;
    }
    @media (max-width: 575.98px) {
        .do-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
        .do-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .do-metric-card .metric-value { font-size: 18px; }
    }

    .do-toolbar {
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
    }
    .do-toolbar-title {
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .02em;
        text-transform: uppercase;
    }
    #selected-period-info {
        display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px;
        border: 1px solid #c7d2fe; border-radius: 999px; background: #eef2ff;
        color: #4338ca; font-size: 11.5px; font-weight: 700; white-space: nowrap;
    }
    .do-toolbar .bootstrap-select > .dropdown-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 38px;
        padding: 7px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 13.5px;
    }
    .do-toolbar .bootstrap-select > .dropdown-toggle:focus,
    .do-toolbar .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
        outline: none !important;
    }
    .do-search .input-group-text {
        border-color: #cbd5e1;
        border-right: 0;
        border-radius: 6px 0 0 6px;
        background: #fff;
        color: #64748b;
    }
    .do-search .form-control {
        min-height: 38px;
        border-color: #cbd5e1;
        border-left: 0;
        font-size: 13.5px;
    }
    .do-search .form-control:focus { border-color: #cbd5e1; box-shadow: none; }
    .do-search .input-group:focus-within {
        border-radius: 6px;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    }
    .do-search .input-group:focus-within .input-group-text,
    .do-search .input-group:focus-within .form-control,
    .do-search .input-group:focus-within .btn {
        border-color: #6366f1;
    }
    .do-search #button-clear-search {
        border-color: #cbd5e1;
        border-radius: 0 6px 6px 0;
        background: #fff;
        color: #64748b;
    }
    .do-toolbar .row > [class*="col-"] > label { display: block; min-height: 18px; line-height: 18px; }
    .do-toolbar .do-search,
    .do-toolbar .do-search .input-group { height: 38px; }
    #table-delivery-orders_filter { display: none !important; }
    #table-delivery-orders_length label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #475569;
        font-size: 13px;
    }
    #table-delivery-orders_length select {
        min-width: 72px;
        height: 34px;
        padding: 4px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 13px;
    }
    #table-delivery-orders thead th {
        padding: 11px 10px;
        background: #f8fafc;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .02em;
        text-transform: uppercase;
        white-space: nowrap;
        vertical-align: middle;
    }
    #table-delivery-orders tbody td {
        padding: 10px;
        font-size: 13.5px;
        vertical-align: middle;
    }
    #table-delivery-orders .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 72px;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.25;
        white-space: nowrap;
    }
    #table-delivery-orders .do-number { color: #0f172a; font-weight: 700; }
    #table-delivery-orders .order-link {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
    }
    #table-delivery-orders .order-link:hover { color: #1d4ed8; text-decoration: underline; }
    #table-delivery-orders .muted-dash { color: #94a3b8; }
    #table-delivery-orders .btn-group .btn {
        min-width: 30px;
        height: 30px;
        padding: 4px 7px;
    }
    .do-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .do-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .12);
    }
    .do-actions .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, .18);
    }
</style>
@endpush

@section('content')
<div class="content-wrapper delivery-orders-page fade-in-up">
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
                                        <i class="fa {{ $loop->first ? 'fa-home' : ($loop->last ? 'fa-truck' : 'fa-folder') }}"></i>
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

    <p class="text-muted font-13 mb-3">{{ __('perfume.text_delivery_orders_subtitle') }}</p>

    <!-- Kartu metrik surat jalan -->
    <div class="row do-metrics mb-2">
        <div class="col-sm-6 col-md-3">
            <div class="card do-metric-card text-primary">
                <div class="card-body">
                    <div class="metric-icon primary"><i class="fas fa-file-alt"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_do_total') }}</div>
                        <h4 class="metric-value">{{ number_format($metrics['total'], 0, ',', '.') }}</h4>
                        <div class="metric-note">{{ __('perfume.metric_do_total_note') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card do-metric-card text-info">
                <div class="card-body">
                    <div class="metric-icon info"><i class="fas fa-truck"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_do_shipped') }}</div>
                        <h4 class="metric-value">{{ number_format($metrics['shipped'], 0, ',', '.') }}</h4>
                        <div class="metric-note">{{ __('perfume.metric_do_shipped_note') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card do-metric-card text-success">
                <div class="card-body">
                    <div class="metric-icon success"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_do_delivered') }}</div>
                        <h4 class="metric-value">{{ number_format($metrics['delivered'], 0, ',', '.') }}</h4>
                        <div class="metric-note">{{ __('perfume.metric_do_delivered_note') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card do-metric-card text-secondary">
                <div class="card-body">
                    <div class="metric-icon secondary"><i class="fas fa-calendar-day"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_do_today') }}</div>
                        <h4 class="metric-value">{{ number_format($metrics['today'], 0, ',', '.') }}</h4>
                        <div class="metric-note">{{ now()->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel surat jalan -->
    <div class="card shadow-sm">
        <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="card-title font-weight-bold mb-0">{{ __('perfume.text_delivery_orders_list') }}</h5>
            <div class="do-actions">
                <a href="{{ route('wholesale.orders') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('perfume.text_back_to_wholesale_orders') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="do-toolbar mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                    <div class="do-toolbar-title">
                        <i class="fas fa-sliders text-primary me-1"></i> {{ __('perfume.text_delivery_orders_filter') }}
                    </div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <span id="selected-period-info"><i class="fas fa-calendar-day"></i><span></span></span>
                        <span class="small text-muted"><i class="fas fa-database me-1"></i><span id="search-result-count">0</span> {{ __('perfume.text_delivery_orders_found') }}</span>
                        <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
                        </button>
                    </div>
                </div>
                <div class="row align-items-end mb-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-date-range" class="small font-weight-bold text-muted mb-1">Periode DO</label>
                        <select id="filter-date-range" class="selectpicker form-control" data-width="100%">
                            <option value="today">Hari Ini</option>
                            <option value="week">Seminggu Terakhir</option>
                            <option value="month">Sebulan Terakhir</option>
                            <option value="custom">Pilih Tanggal</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 do-custom-date-field">
                        <label for="input-start-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_start_date') }}</label>
                        <div class="input-group do-date-filter" id="dtp-start-date" data-target-input="nearest">
                            <input type="text" id="input-start-date" class="form-control datetimepicker-input" data-target="#dtp-start-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-start-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 do-custom-date-field">
                        <label for="input-end-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_end_date') }}</label>
                        <div class="input-group do-date-filter" id="dtp-end-date" data-target-input="nearest">
                            <input type="text" id="input-end-date" class="form-control datetimepicker-input" data-target="#dtp-end-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-end-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-status" class="small font-weight-bold text-muted mb-1">{{ __('perfume.col_status') }}</label>
                        <select id="filter-status" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all') }}">
                            <option value="all">{{ __('perfume.text_all') }}</option>
                            <option value="pending">{{ __('perfume.status_pending') }}</option>
                            <option value="draft">{{ __('perfume.text_status_draft') }}</option>
                            <option value="shipped">{{ __('perfume.text_status_shipped') }}</option>
                            <option value="delivered">{{ __('perfume.text_status_delivered') }}</option>
                            <option value="rejected">{{ __('perfume.status_rejected') }}</option>
                            <option value="cancelled">{{ __('perfume.text_status_cancelled') }}</option>
                        </select>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 mb-2">
                        <label for="input-search" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
                        <div class="do-search">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" id="input-search" class="form-control" autocomplete="off" placeholder="{{ __('perfume.text_delivery_search_placeholder') }}">
                                <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="{{ __('perfume.text_reset_filter') }}"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover w-100" id="table-delivery-orders">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>{{ __('perfume.col_do_no') }}</th>
                            <th>{{ __('perfume.col_so_no') }}</th>
                            <th>{{ __('perfume.col_delivery_date') }}</th>
                            <th>{{ __('perfume.col_recipient') }}</th>
                            <th>{{ __('perfume.col_courier_expedition') }}</th>
                            <th>{{ __('perfume.col_tracking_no') }}</th>
                            <th class="text-center">{{ __('perfume.col_status') }}</th>
                            <th class="text-center" width="90">{{ __('perfume.text_action') }}</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let table = $('#table-delivery-orders').DataTable({
        processing: true,
        serverSide: true,
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"l>rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
        ajax: {
            url: '{{ route("wholesale.delivery.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val() || 'all';
                d.start_date = $('#input-start-date').val();
                d.end_date = $('#input-end-date').val();
            }
        },
        columns: [
            { data: 'id', name: 'delivery_orders.id' },
            {
                data: 'do_no',
                name: 'delivery_orders.do_no',
                render: function(data) {
                    return `<span class="do-number">${data}</span>`;
                }
            },
            {
                data: 'order_no',
                name: 'sales_orders.order_no',
                render: function(data, type, row) {
                    if (!data || data === '-') return '<span class="muted-dash">-</span>';
                    if (!row.order_url) return data;
                    return `<a href="${row.order_url}" class="order-link" title="{{ __('perfume.text_view_invoice') }}">${data}</a>`;
                }
            },
            { data: 'delivery_date', name: 'delivery_orders.delivery_date' },
            { data: 'recipient_name', name: 'delivery_orders.recipient_name' },
            { data: 'expedition', name: 'delivery_orders.expedition' },
            {
                data: 'tracking_no',
                name: 'delivery_orders.tracking_no',
                render: function(data) {
                    if (!data || data === '-') return '<span class="muted-dash">-</span>';
                    return data;
                }
            },
            {
                data: 'status',
                name: 'delivery_orders.status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'delivered') return '<span class="badge badge-success font-11">{{ __('perfume.text_status_delivered') }}</span>';
                    if (data === 'shipped') return '<span class="badge badge-primary font-11">{{ __('perfume.text_status_shipped') }}</span>';
                    if (data === 'pending') return '<span class="badge badge-warning text-dark font-11">{{ __('perfume.status_pending') }}</span>';
                    if (data === 'rejected') return '<span class="badge badge-danger font-11">{{ __('perfume.status_rejected') }}</span>';
                    if (data === 'cancelled') return '<span class="badge badge-danger font-11">{{ __('perfume.text_status_cancelled') }}</span>';
                    return '<span class="badge badge-secondary font-11">{{ __('perfume.text_status_draft') }}</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    return `
                        <div class="btn-group btn-group-sm">
                            <a href="${row.print_url}" target="_blank" class="btn btn-outline-primary" title="{{ __('perfume.button_print_do') }}"><i class="fas fa-print"></i></a>
                        </div>
                    `;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            processing: "<i class='fa fa-spinner fa-spin'></i> {{ __('perfume.text_loading') }}",
            lengthMenu: "{{ __('perfume.text_show') }} _MENU_ {{ __('perfume.text_do_unit') }}",
            info: "{{ __('perfume.text_showing_range') }}",
            infoEmpty: "{{ __('perfume.text_showing_none') }}",
            emptyTable: "{{ __('perfume.text_do_empty') }}",
            zeroRecords: "{{ __('perfume.text_do_no_match') }}",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        },
        drawCallback: function(settings) {
            const total = settings._iRecordsTotal || 0;
            const filtered = settings._iRecordsDisplay || 0;
            $('#search-result-count').text(
                filtered !== total
                    ? filtered.toLocaleString('id-ID') + ' dari ' + total.toLocaleString('id-ID')
                    : total.toLocaleString('id-ID')
            );
        }
    });

    $('.selectpicker').selectpicker();

    $('#filter-status').on('changed.bs.select', function() {
        table.ajax.reload();
    });

    $('#dtp-start-date, #dtp-end-date').datetimepicker({
        format: 'YYYY-MM-DD',
        useCurrent: false
    }).on('change.datetimepicker', function() {
        if ($('#filter-date-range').val() === 'custom') {
            updateSelectedPeriod('custom');
        }
        table.ajax.reload();
    });

    function updateSelectedPeriod(range) {
        const today = moment().startOf('day');
        let label = '';

        if (range === 'custom') {
            const start = moment($('#input-start-date').val(), 'YYYY-MM-DD', true);
            const end = moment($('#input-end-date').val(), 'YYYY-MM-DD', true);
            label = start.isValid() && end.isValid()
                ? `${start.format('DD/MM/YYYY')} s/d ${end.format('DD/MM/YYYY')}`
                : 'Pilih tanggal';
        } else if (range === 'week') {
            label = `${today.clone().subtract(6, 'days').format('DD/MM/YYYY')} s/d ${today.format('DD/MM/YYYY')}`;
        } else if (range === 'month') {
            label = `${today.clone().subtract(1, 'month').format('DD/MM/YYYY')} s/d ${today.format('DD/MM/YYYY')}`;
        } else {
            label = `Hari Ini (${today.format('DD/MM/YYYY')})`;
        }

        if (range === 'week') label = `Seminggu Terakhir (${label})`;
        if (range === 'month') label = `Sebulan Terakhir (${label})`;
        if (range === 'custom') label = `Custom (${label})`;
        $('#selected-period-info > span').text(`Periode: ${label}`);
    }

    function applyDateRange(range, reload = true) {
        const end = moment().startOf('day');
        let start = end.clone();

        if (range === 'week') {
            start = end.clone().subtract(6, 'days');
        } else if (range === 'month') {
            start = end.clone().subtract(1, 'month');
        }

        if (range === 'custom') {
            $('.do-custom-date-field').removeClass('d-none');
        } else {
            $('.do-custom-date-field').addClass('d-none');
            $('#dtp-start-date').datetimepicker('date', start);
            $('#dtp-end-date').datetimepicker('date', end);
        }

        updateSelectedPeriod(range);

        if (reload) table.ajax.reload();
    }

    applyDateRange($('#filter-date-range').val(), false);

    $('#filter-date-range').on('changed.bs.select', function() {
        applyDateRange($(this).val());
    });

    let searchTimer;
    $('#input-search').on('keyup input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            table.ajax.reload();
        }, 350);
    });

    $('#button-clear-search').on('click', function() {
        if ($('#input-search').val() === '') return;
        $('#input-search').val('').trigger('focus');
        table.ajax.reload();
    });

    $('#button-reset-filter').on('click', function() {
        $('#input-search').val('');
        $('#filter-status').val('all').selectpicker('refresh');
        $('#filter-date-range').selectpicker('val', 'today');
        applyDateRange('today');
    });
});
</script>
@endpush
