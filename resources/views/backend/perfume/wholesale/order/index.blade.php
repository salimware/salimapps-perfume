@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .wholesale-orders-page {
        padding-top: 14px;
        padding-bottom: 24px;
    }
    .orders-metrics {
        margin-left: -6px;
        margin-right: -6px;
    }
    .orders-metrics > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
        margin-bottom: 12px;
    }
    .order-metric-card {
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
    .order-metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(15, 23, 42, .1);
    }
    .order-metric-card::after {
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
    .order-metric-card .card-body {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        min-height: 108px;
        padding: 17px 16px;
    }
    .order-metric-card .metric-icon {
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
    .order-metric-card .metric-icon.primary {
        background: #eef2ff;
        color: #4f46e5;
    }
    .order-metric-card .metric-icon.success {
        background: #ecfdf5;
        color: #059669;
    }
    .order-metric-card .metric-icon.warning {
        background: #fffbeb;
        color: #d97706;
    }
    .order-metric-card .metric-icon.danger {
        background: #fef2f2;
        color: #dc2626;
    }
    .order-metric-card .metric-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .02em;
        line-height: 1.25;
        text-transform: uppercase;
    }
    .order-metric-card .metric-value {
        margin: 0;
        color: #0f172a;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.15;
        white-space: nowrap;
    }
    .order-metric-card .metric-value.currency {
        font-size: 17px;
    }
    .order-metric-card .metric-note {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.2;
    }
    @media (max-width: 575.98px) {
        .order-metric-card .card-body {
            min-height: 96px;
            padding: 14px 12px;
        }
        .order-metric-card .metric-icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
            margin-right: 10px;
            font-size: 17px;
        }
        .order-metric-card .metric-value {
            font-size: 17px;
        }
        .order-metric-card .metric-value.currency {
            font-size: 14px;
        }
    }
    .orders-toolbar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
    }
    .orders-toolbar-title {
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
    .orders-toolbar .bootstrap-select > .dropdown-toggle {
        min-height: 38px;
        padding: 7px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 13.5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .orders-toolbar .bootstrap-select > .dropdown-toggle:focus,
    .orders-toolbar .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
        outline: none !important;
    }
    .orders-search .input-group-text {
        background: #fff;
        border-color: #cbd5e1;
        border-right: 0;
        border-radius: 6px 0 0 6px;
        color: #64748b;
    }
    .orders-search .form-control {
        min-height: 38px;
        border-color: #cbd5e1;
        border-left: 0;
        font-size: 13.5px;
    }
    .orders-search .form-control:focus {
        border-color: #cbd5e1;
        box-shadow: none;
    }
    .orders-search .input-group:focus-within {
        border-radius: 6px;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    }
    .orders-search .input-group:focus-within .input-group-text,
    .orders-search .input-group:focus-within .form-control,
    .orders-search .input-group:focus-within .btn {
        border-color: #6366f1;
    }
    .orders-search #button-clear-search {
        border-color: #cbd5e1;
        border-radius: 0 6px 6px 0;
        background: #fff;
        color: #64748b;
    }
    .orders-toolbar .row > [class*="col-"] > label { display: block; min-height: 18px; line-height: 18px; }
    .orders-toolbar .orders-search,
    .orders-toolbar .orders-search .input-group { height: 38px; }
    .orders-date-filter .input-group-text {
        min-width: 38px;
        justify-content: center;
        border-color: #cbd5e1;
        background: #fff;
        color: #64748b;
    }
    .orders-date-filter .form-control {
        min-height: 38px;
        border-color: #cbd5e1;
        font-size: 13.5px;
    }
    .orders-date-filter .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    #table-wholesale-orders_filter {
        display: none !important;
    }
    #table-wholesale-orders_length label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #475569;
        font-size: 13px;
    }
    #table-wholesale-orders_length select {
        min-width: 72px;
        height: 34px;
        padding: 4px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 13px;
    }
    #table-wholesale-orders thead th {
        padding: 11px 10px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .02em;
        text-transform: uppercase;
        white-space: nowrap;
        vertical-align: middle;
    }
    #table-wholesale-orders tbody td {
        padding: 10px;
        font-size: 13.5px;
        vertical-align: middle;
    }
    #table-wholesale-orders .badge {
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
    #table-wholesale-orders .order-number {
        color: #2563eb;
        font-weight: 700;
    }
    #table-wholesale-orders .order-number:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }
    #table-wholesale-orders .btn-group .btn {
        min-width: 30px;
        height: 30px;
        padding: 4px 7px;
    }
    .order-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
    }
    .order-actions .btn {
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
    .order-actions .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, .18);
    }
    @media (max-width: 575.98px) {
        .order-actions {
            width: 100%;
            justify-content: flex-start;
            margin-top: 8px;
        }
        .order-actions .btn {
            flex: 1 1 auto;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">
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
                                        <i class="fa {{ $loop->first ? 'fa-home' : ($loop->last ? 'fa-file-invoice' : 'fa-folder') }}"></i>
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

    <div class="page-content wholesale-orders-page fade-in-up">
      <p class="text-muted font-13 mb-3">{{ __('perfume.text_wholesale_orders_subtitle') }}</p>

    <!-- Metric Widgets Summary -->
    <div class="row orders-metrics mb-2">
        <div class="col-sm-6 col-md-3">
            <div class="card order-metric-card text-primary">
                <div class="card-body">
                    <div class="metric-icon primary"><i class="fas fa-file-invoice"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_so_total_orders') }}</div>
                        <h4 class="metric-value" id="metric-total-orders">{{ $metrics['total_orders'] }}</h4>
                        <div class="metric-note">{{ __('perfume.metric_so_total_orders_note') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card order-metric-card text-success">
                <div class="card-body">
                    <div class="metric-icon success"><i class="fas fa-hand-holding-usd"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_so_total_sales') }}</div>
                        <h4 class="metric-value currency" id="metric-total-sales">Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}</h4>
                        <div class="metric-note">{{ __('perfume.metric_so_total_sales_note') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card order-metric-card text-warning">
                <div class="card-body">
                    <div class="metric-icon warning"><i class="fas fa-hourglass-half"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_so_receivables') }}</div>
                        <h4 class="metric-value currency" id="metric-total-receivables">Rp {{ number_format($metrics['total_receivables'], 0, ',', '.') }}</h4>
                        <div class="metric-note">{{ __('perfume.metric_so_receivables_note') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card order-metric-card text-danger">
                <div class="card-body">
                    <div class="metric-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
                    <div>
                        <div class="metric-label">{{ __('perfume.metric_so_overdue') }}</div>
                        <h4 class="metric-value" id="metric-overdue">{{ $metrics['overdue_count'] }}</h4>
                        <div class="metric-note text-danger" id="metric-overdue-amount">(Rp {{ number_format($metrics['overdue_amount'], 0, ',', '.') }})</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card shadow-sm">
        <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="card-title font-weight-bold mb-0">{{ __('perfume.text_wholesale_orders_list') }}</h5>
            <div class="order-actions">
                <a href="{{ route('wholesale.order.add') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> {{ __('perfume.text_add_wholesale_order') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="orders-toolbar mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                    <div class="orders-toolbar-title">
                        <i class="fas fa-sliders text-primary me-1"></i> {{ __('perfume.text_wholesale_orders_filter') }}
                    </div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <span id="selected-period-info"><i class="fas fa-calendar-day"></i><span></span></span>
                        <span class="small text-muted"><i class="fas fa-database me-1"></i><span id="search-result-count">0</span> {{ __('perfume.text_wholesale_orders_found') }}</span>
                        <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
                        </button>
                    </div>
                </div>
                <div class="row align-items-end mb-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-date-range" class="small font-weight-bold text-muted mb-1">Periode SO</label>
                        <select id="filter-date-range" class="selectpicker form-control" data-width="100%">
                            <option value="today">Hari Ini</option>
                            <option value="week">Seminggu Terakhir</option>
                            <option value="month">Sebulan Terakhir</option>
                            <option value="custom">Pilih Tanggal</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 so-custom-date-field">
                        <label for="input-start-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_start_date') }}</label>
                        <div class="input-group orders-date-filter" id="dtp-start-date" data-target-input="nearest">
                            <input type="text" id="input-start-date" class="form-control datetimepicker-input" data-target="#dtp-start-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-start-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 so-custom-date-field">
                        <label for="input-end-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_end_date') }}</label>
                        <div class="input-group orders-date-filter" id="dtp-end-date" data-target-input="nearest">
                            <input type="text" id="input-end-date" class="form-control datetimepicker-input" data-target="#dtp-end-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-end-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-status" class="small font-weight-bold text-muted mb-1">{{ __('perfume.label_order_status') }}</label>
                        <select id="filter-status" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all_status') }}">
                            <option value="all">{{ __('perfume.text_all_status') }}</option>
                            <option value="confirmed">{{ __('perfume.text_status_confirmed') }}</option>
                            <option value="shipped">{{ __('perfume.text_status_shipped') }}</option>
                            <option value="completed">{{ __('perfume.text_status_completed') }}</option>
                            <option value="void">{{ __('perfume.text_status_cancelled') }}</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-payment" class="small font-weight-bold text-muted mb-1">{{ __('perfume.label_payment_status') }}</label>
                        <select id="filter-payment" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all_payments') }}">
                            <option value="all">{{ __('perfume.text_all_payments') }}</option>
                            <option value="unpaid">{{ __('perfume.text_payment_unpaid') }}</option>
                            <option value="partial">{{ __('perfume.text_payment_partial') }}</option>
                            <option value="paid">{{ __('perfume.text_payment_paid') }}</option>
                        </select>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 mb-2">
                        <label for="input-search" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
                        <div class="orders-search">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" id="input-search" class="form-control" autocomplete="off" placeholder="{{ __('perfume.text_wholesale_search_placeholder') }}">
                                <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="{{ __('perfume.text_clear_search') }}"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100" id="table-wholesale-orders">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>{{ __('perfume.col_order_no') }}</th>
                            <th>{{ __('perfume.col_date') }}</th>
                            <th>{{ __('perfume.col_customer') }}</th>
                            <th>{{ __('perfume.col_due_date') }}</th>
                            <th class="text-right">{{ __('perfume.col_total') }}</th>
                            <th class="text-right">{{ __('perfume.col_remaining') }}</th>
                            <th class="text-center">{{ __('perfume.col_payment') }}</th>
                            <th class="text-center">{{ __('perfume.col_status') }}</th>
                            <th class="text-center" width="130">{{ __('perfume.text_action') }}</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let table = $('#table-wholesale-orders').DataTable({
        processing: true,
        serverSide: true,
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"l>rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
        ajax: {
            url: '{{ route("wholesale.orders.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val();
                d.payment_status = $('#filter-payment').val();
                d.start_date = $('#input-start-date').val();
                d.end_date = $('#input-end-date').val();
                d.search.value = $('#input-search').val();
            }
        },
        columns: [
            { data: 'id', name: 'sales_orders.id', orderable: true },
            { 
                data: 'order_no', 
                name: 'sales_orders.order_no',
                render: function(data, type, row) {
                    let ref = row.reference_no && row.reference_no !== '-' ? `<div class="font-11 text-muted">Ref: ${row.reference_no}</div>` : '';
                    return `<a href="${row.detail_url}" class="order-number">${data}</a>${ref}`;
                }
            },
            { data: 'order_date', name: 'sales_orders.order_date' },
            { data: 'customer_name', name: 'customers.customer_name' },
            { 
                data: 'due_date', 
                name: 'sales_orders.due_date',
                render: function(data) {
                    return data ? `<span class="badge badge-light text-dark">${data}</span>` : '-';
                }
            },
            { data: 'grand_total', name: 'sales_orders.grand_total', className: 'text-right font-weight-bold' },
            { data: 'remaining', name: 'sales_orders.paid_amount', className: 'text-right font-weight-bold text-danger' },
            { 
                data: 'payment_status', 
                name: 'sales_orders.payment_status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'paid') return '<span class="badge badge-success font-11">{{ __('perfume.text_payment_paid') }}</span>';
                    if (data === 'partial') return '<span class="badge badge-warning font-11 text-dark">{{ __('perfume.text_payment_partial') }}</span>';
                    return '<span class="badge badge-danger font-11">{{ __('perfume.text_payment_unpaid') }}</span>';
                }
            },
            { 
                data: 'status', 
                name: 'sales_orders.status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'confirmed') return '<span class="badge badge-info font-11">{{ __('perfume.text_status_confirmed') }}</span>';
                    if (data === 'shipped') return '<span class="badge badge-primary font-11">{{ __('perfume.text_status_shipped') }}</span>';
                    if (data === 'completed') return '<span class="badge badge-success font-11">{{ __('perfume.text_status_completed') }}</span>';
                    return '<span class="badge badge-danger font-11">{{ __('perfume.text_status_cancelled') }}</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    let actions = `
                        <div class="btn-group btn-group-sm">
                            <a href="${row.detail_url}" class="btn btn-outline-info" title="{{ __('perfume.text_view_detail') }}"><i class="fas fa-eye"></i></a>
                            <a href="${row.invoice_url}" target="_blank" class="btn btn-outline-primary" title="{{ __('perfume.text_print_invoice_a4') }}"><i class="fas fa-print"></i></a>
                    `;

                    if (row.can_edit) {
                        actions += `<a href="${row.edit_url}" class="btn btn-outline-warning" title="{{ __('perfume.text_edit_invoice') }}"><i class="fas fa-pen"></i></a>`;
                    }

                    if (row.status !== 'void' && row.status !== 'shipped' && row.status !== 'completed') {
                        actions += `<a href="${row.delivery_url}" class="btn btn-outline-success" title="{{ __('perfume.text_issue_do') }}"><i class="fas fa-truck"></i></a>`;
                        actions += `<button type="button" class="btn btn-outline-danger btn-cancel-order" data-id="${row.encrypted_id}" data-no="${row.order_no}" title="{{ __('perfume.text_cancel_invoice') }}"><i class="fas fa-ban"></i></button>`;
                    }

                    actions += `</div>`;
                    return actions;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            processing: "<i class='fa fa-spinner fa-spin'></i> {{ __('perfume.text_loading') }}",
            lengthMenu: "{{ __('perfume.text_show') }} _MENU_ {{ __('perfume.text_so_unit') }}",
            info: "{{ __('perfume.text_so_showing_range') }}",
            infoEmpty: "{{ __('perfume.text_so_showing_none') }}",
            emptyTable: "{{ __('perfume.text_so_empty') }}",
            zeroRecords: "{{ __('perfume.text_so_no_match') }}",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        },
        drawCallback: function(settings) {
            const total = settings._iRecordsTotal || 0;
            const filtered = settings._iRecordsDisplay || 0;
            $('#search-result-count').text(
                filtered !== total
                    ? filtered.toLocaleString('id-ID') + ' / ' + total.toLocaleString('id-ID')
                    : total.toLocaleString('id-ID')
            );
        }
    });

    $('.selectpicker').each(function() {
        const $select = $(this);
        if (!$select.data('selectpicker')) {
            $select.selectpicker();
        }
    });

    $('#filter-status, #filter-payment').on('changed.bs.select', function() {
        table.ajax.reload();
    });

    const datePickerIcons = {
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

    $('#dtp-start-date, #dtp-end-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: datePickerIcons,
        buttons: {
            showToday: true,
            showClear: true,
            showClose: true
        }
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
            $('.so-custom-date-field').removeClass('d-none');
        } else {
            $('.so-custom-date-field').addClass('d-none');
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
        $('#filter-date-range').selectpicker('val', 'today');
        $('#filter-status').selectpicker('val', 'all');
        $('#filter-payment').selectpicker('val', 'all');
        applyDateRange('today');
    });

    $(document).on('click', '.btn-cancel-order', function() {
        let id = $(this).data('id');
        let orderNo = $(this).data('no');

        Swal.fire({
            title: @json(__('perfume.text_cancel_order_title')).replace(':no', orderNo),
            text: @json(__('perfume.text_cancel_order_confirm')),
            input: 'text',
            inputPlaceholder: @json(__('perfume.text_cancel_reason_placeholder')),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: @json(__('perfume.button_yes_cancel')),
            cancelButtonText: @json(__('perfume.button_cancel')),
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            inputValidator: function(value) {
                if (!value || !value.trim()) {
                    return @json(__('perfume.error_cancel_reason_required'));
                }
            }
        }).then(function(result) {
            if (result && result.isConfirmed && result.value) {
                $.ajax({
                    url: '{{ route("wholesale.order.cancel") }}',
                    type: 'POST',
                    data: {
                        order_id: id,
                        reason: result.value.trim(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        Swal.fire({ icon: 'success', title: @json(__('perfume.success_title')), text: res.success }).then(() => {
                            table.ajax.reload();
                            refreshMetrics();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: @json(__('perfume.text_failed')),
                            text: xhr.responseJSON?.error || @json(__('perfume.text_cancel_failed'))
                        });
                    }
                });
            }
        });
    });

    function refreshMetrics() {
        $.get('{{ route("wholesale.orders.metrics") }}', function(data) {
            $('#metric-total-orders').text(data.total_orders);
            $('#metric-total-sales').text('Rp ' + Number(data.total_sales).toLocaleString('id-ID'));
            $('#metric-total-receivables').text('Rp ' + Number(data.total_receivables).toLocaleString('id-ID'));
            $('#metric-overdue').text(data.overdue_count);
            $('#metric-overdue-amount').text('(Rp ' + Number(data.overdue_amount).toLocaleString('id-ID') + ')');
        });
    }
});
</script>
@endpush
