@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .purchase-orders-page { padding-top: 14px; padding-bottom: 24px; }
    .po-metrics { margin-left: -6px; margin-right: -6px; }
    .po-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .po-metric-card {
        position: relative; height: 100%; min-height: 108px; overflow: hidden;
        border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .po-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
    .po-metric-card::after { position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px; border-radius: 50%; background: currentColor; content: ""; opacity: .045; }
    .po-metric-card .card-body { position: relative; z-index: 1; display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .po-metric-card .metric-icon { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px; }
    .po-metric-card .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
    .po-metric-card .metric-icon.success { background: #ecfdf5; color: #059669; }
    .po-metric-card .metric-icon.warning { background: #fffbeb; color: #d97706; }
    .po-metric-card .metric-icon.info { background: #eff6ff; color: #2563eb; }
    .po-metric-card .metric-label { margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600; letter-spacing: .02em; line-height: 1.25; text-transform: uppercase; }
    .po-metric-card .metric-value { margin: 0; color: #0f172a; font-size: 19px; font-weight: 800; line-height: 1.15; white-space: nowrap; }
    .po-metric-card .metric-value.currency { font-size: 17px; }
    .po-table-card { overflow: hidden; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .po-table-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .po-table-card .card-title { color: #1e293b; font-size: 14px; }
    .po-table-card .card-title i { color: #6366f1; }
    .po-table-card .table thead th { padding: 11px 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 12px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .po-table-card .table tbody td { padding: 10px; border-color: #eef2f6; font-size: 13.5px; vertical-align: middle; }
    .po-table-card .table tbody tr:hover { background: #f8fafc; }
    .po-table-card .badge { display: inline-flex; align-items: center; justify-content: center; min-width: 72px; padding: 5px 8px; border-radius: 5px; font-size: 11px; font-weight: 600; line-height: 1.25; white-space: nowrap; }
    .po-filter { min-height: 36px; border-color: #cbd5e1; border-radius: 6px; font-size: 13px; }
    .po-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .po-actions .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; line-height: 1.2; white-space: nowrap; box-shadow: 0 2px 6px rgba(15, 23, 42, .12); }
    .po-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .18); }
    .po-table-card .btn-group .btn { min-width: 30px; height: 30px; padding: 4px 7px; }
    .po-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .po-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; }
    #selected-period-info {
        display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px;
        border: 1px solid #c7d2fe; border-radius: 999px; background: #eef2ff;
        color: #4338ca; font-size: 11.5px; font-weight: 700; white-space: nowrap;
    }
    .po-toolbar .bootstrap-select > .dropdown-toggle {
        min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #fff; color: #1e293b; font-size: 13.5px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .po-toolbar .bootstrap-select > .dropdown-toggle:focus,
    .po-toolbar .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
        outline: none !important;
    }
    .po-toolbar .bootstrap-select .dropdown-menu {
        z-index: 1060; border: 1px solid #e2e8f0; border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 13px;
    }
    .po-toolbar .bootstrap-select .dropdown-menu li a.dropdown-item { padding: 7px 12px; }
    .po-toolbar .bootstrap-select .dropdown-menu li.selected a { background: #eef2ff; color: #4338ca; }
    .po-toolbar .bootstrap-select.form-control { height: auto; min-height: 0; padding: 0; border: 0; background: transparent; box-shadow: none; }
    .po-search .input-group-text { border-color: #cbd5e1; border-right: 0; border-radius: 6px 0 0 6px; background: #fff; color: #64748b; }
    .po-search .form-control { min-height: 38px; border-color: #cbd5e1; border-left: 0; font-size: 13.5px; }
    .po-search .form-control:focus { border-color: #cbd5e1; box-shadow: none; }
    .po-search .input-group:focus-within { border-radius: 6px; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .po-search .input-group:focus-within .input-group-text,
    .po-search .input-group:focus-within .form-control,
    .po-search .input-group:focus-within .btn { border-color: #6366f1; }
    .po-search #button-clear-po-search { border-color: #cbd5e1; border-radius: 0 6px 6px 0; background: #fff; color: #64748b; }
    .po-toolbar .row > [class*="col-"] > label { display: block; min-height: 18px; line-height: 18px; }
    .po-toolbar .po-search,
    .po-toolbar .po-search .input-group { height: 38px; }
    .po-toolbar .po-search .input-group { width: 100%; }
    .po-date-filter .input-group-text { min-width: 38px; justify-content: center; border-color: #cbd5e1; background: #fff; color: #64748b; }
    .po-date-filter .form-control { min-height: 38px; border-color: #cbd5e1; font-size: 13.5px; }
    .po-date-filter .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    #table-po_filter { display: none !important; }
    #table-po_length label { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #475569; font-size: 13px; }
    #table-po_filter input { min-height: 34px; margin-left: 6px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; }
    #table-po_length select { min-height: 34px; margin: 0 5px; border: 1px solid #cbd5e1; border-radius: 6px; }
    @media (max-width: 575.98px) {
        .po-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
        .po-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .po-metric-card .metric-value { font-size: 16px; }
        .po-metric-card .metric-value.currency { font-size: 13px; }
        .po-toolbar { padding: 12px; }
        .po-actions { width: 100%; justify-content: flex-start; margin-top: 8px; }
        .po-actions .btn { flex: 1 1 auto; }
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
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}"><i class="fa fa-home"></i> {{ __('sidebar.text_dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-truck-field"></i> {{ __('sidebar.text_purchasing') }}</a></li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content purchase-orders-page fade-in-up">
    <p class="text-muted font-13 mb-3">{{ __('perfume.text_po_subtitle') }}</p>

    <div class="row po-metrics mb-2">
        <div class="col-sm-6 col-md-3">
            <div class="card po-metric-card text-primary">
                <div class="card-body">
                    <div class="metric-icon primary"><i class="fas fa-file-contract"></i></div>
                    <div><div class="metric-label">Total Purchase Order</div><h4 class="metric-value" id="metric-total-po">{{ $metrics['total_po'] }}</h4></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card po-metric-card text-success">
                <div class="card-body">
                    <div class="metric-icon success"><i class="fas fa-money-bill-wave"></i></div>
                    <div><div class="metric-label">Total Nilai Pembelian</div><h4 class="metric-value currency" id="metric-total-amount">Rp {{ number_format($metrics['total_amount'], 0, ',', '.') }}</h4></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card po-metric-card text-warning">
                <div class="card-body">
                    <div class="metric-icon warning"><i class="fas fa-paper-plane"></i></div>
                    <div><div class="metric-label">PO Diajukan (Pending)</div><h4 class="metric-value text-warning" id="metric-submitted">{{ $metrics['submitted_count'] }}</h4></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card po-metric-card text-info">
                <div class="card-body">
                    <div class="metric-icon info"><i class="fas fa-box-check"></i></div>
                    <div><div class="metric-label">PO Selesai Diterima</div><h4 class="metric-value text-info" id="metric-received">{{ $metrics['received_count'] }}</h4></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card po-table-card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
            <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-file-invoice-dollar me-1"></i> Daftar Purchase Order (PO) Supplier</h5>
            <div class="po-actions">
                <a href="{{ route('purchasing.order.add') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> {{ __('perfume.text_add_po') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="po-toolbar mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                    <div class="po-toolbar-title"><i class="fas fa-sliders text-primary me-1"></i> Filter Purchase Order</div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <span id="selected-period-info"><i class="fas fa-calendar-day"></i><span></span></span>
                        <span class="small text-muted"><i class="fas fa-database me-1"></i><span id="po-result-count">0</span> data</span>
                        <button type="button" id="button-reset-po-filter" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
                        </button>
                    </div>
                </div>
                <div class="row align-items-end mb-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-date-range" class="small font-weight-bold text-muted mb-1">Periode PO</label>
                        <select id="filter-date-range" class="selectpicker form-control po-filter w-100" data-width="100%">
                            <option value="today">Hari Ini</option>
                            <option value="week">Seminggu Terakhir</option>
                            <option value="month">Sebulan Terakhir</option>
                            <option value="custom">Pilih Tanggal</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 po-custom-date-field">
                        <label for="input-po-start-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_start_date') }}</label>
                        <div class="input-group po-date-filter" id="dtp-po-start-date" data-target-input="nearest">
                            <input type="text" id="input-po-start-date" class="form-control datetimepicker-input" data-target="#dtp-po-start-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-po-start-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 po-custom-date-field">
                        <label for="input-po-end-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_end_date') }}</label>
                        <div class="input-group po-date-filter" id="dtp-po-end-date" data-target-input="nearest">
                            <input type="text" id="input-po-end-date" class="form-control datetimepicker-input" data-target="#dtp-po-end-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-po-end-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-status" class="small font-weight-bold text-muted mb-1">Status PO</label>
                        <select id="filter-status" class="selectpicker form-control po-filter w-100" data-width="100%">
                            <option value="all">Semua Status</option>
                            <option value="pending">{{ __('perfume.status_pending') }}</option>
                            <option value="submitted">Diajukan</option>
                            <option value="partial_received">Diterima Sebagian</option>
                            <option value="received">Selesai Diterima</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 mb-2">
                        <label for="input-po-search" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
                        <div class="po-search">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" id="input-po-search" class="form-control" autocomplete="off" placeholder="Cari No PO / Supplier...">
                                <button type="button" id="button-clear-po-search" class="btn btn-outline-secondary" title="{{ __('perfume.text_clear_search') }}"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100" id="table-po">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>No. PO</th>
                            <th>Tanggal PO</th>
                            <th>Pemasok (Supplier)</th>
                            <th>Est. Tgl Kirim</th>
                            <th class="text-right">Grand Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="130">Aksi</th>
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
    let table = $('#table-po').DataTable({
        processing: true,
        serverSide: true,
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"l>rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
        ajax: {
            url: '{{ route("purchasing.orders.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val();
                d.start_date = $('#input-po-start-date').val();
                d.end_date = $('#input-po-end-date').val();
                d.search.value = $('#input-po-search').val();
            }
        },
        columns: [
            { data: 'id', name: 'purchase_orders.id' },
            { 
                data: 'po_no', 
                name: 'purchase_orders.po_no',
                render: function(data, type, row) {
                    return `<strong><a href="${row.detail_url}">${data}</a></strong>`;
                }
            },
            { data: 'po_date', name: 'purchase_orders.po_date' },
            { data: 'supplier_name', name: 'suppliers.name' },
            { 
                data: 'expected_delivery_date', 
                name: 'purchase_orders.expected_delivery_date',
                render: function(data) {
                    return data && data !== '-' ? `<span class="badge badge-light text-dark font-11">${data}</span>` : '-';
                }
            },
            { data: 'grand_total', name: 'purchase_orders.grand_total', className: 'text-right font-weight-bold text-primary' },
            { 
                data: 'status', 
                name: 'purchase_orders.status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'pending') return '<span class="badge badge-warning text-dark font-11">{{ __('perfume.status_pending') }}</span>';
                    if (data === 'submitted') return '<span class="badge badge-warning text-dark font-11">Diajukan</span>';
                    if (data === 'partial_received') return '<span class="badge badge-info font-11">Sebagian</span>';
                    if (data === 'received') return '<span class="badge badge-success font-11">Selesai</span>';
                    return '<span class="badge badge-danger font-11">Batal</span>';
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
                            <a href="${row.detail_url}" class="btn btn-outline-info" title="Lihat Rincian"><i class="fas fa-eye"></i></a>
                            <a href="${row.print_url}" target="_blank" class="btn btn-outline-primary" title="Cetak PO A4"><i class="fas fa-print"></i></a>
                    `;

                    if (row.can_edit) {
                        actions += `<a href="${row.edit_url}" class="btn btn-outline-warning" title="Edit PO"><i class="fas fa-pen"></i></a>`;
                    }

                    if (row.status !== 'received' && row.status !== 'cancelled') {
                        actions += `<a href="${row.receive_url}" class="btn btn-outline-success" title="Terima Barang Fisik (GRN)"><i class="fas fa-boxes"></i></a>`;
                        actions += `<button type="button" class="btn btn-outline-danger btn-cancel-po" data-id="${row.id}" data-no="${row.po_no}" title="Batalkan PO"><i class="fas fa-ban"></i></button>`;
                    }

                    actions += `</div>`;
                    return actions;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            lengthMenu: "Tampilkan _MENU_ PO",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ PO",
            infoEmpty: "Menampilkan 0 PO",
            processing: "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
            emptyTable: "Belum ada pesanan pembelian (PO).",
            zeroRecords: "PO tidak ditemukan.",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        },
        drawCallback: function(settings) {
            $('#po-result-count').text((settings._iRecordsDisplay || 0).toLocaleString('id-ID'));
        }
    });

    $('.selectpicker').each(function() {
        const $select = $(this);
        if (!$select.data('selectpicker')) {
            $select.selectpicker();
        }
    });

    $('#filter-status').on('changed.bs.select', function() {
        table.ajax.reload();
    });

    const poDatePickerIcons = {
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

    $('#dtp-po-start-date, #dtp-po-end-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: poDatePickerIcons,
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
            const start = moment($('#input-po-start-date').val(), 'YYYY-MM-DD', true);
            const end = moment($('#input-po-end-date').val(), 'YYYY-MM-DD', true);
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
            $('.po-custom-date-field').removeClass('d-none');
        } else {
            $('.po-custom-date-field').addClass('d-none');
            $('#dtp-po-start-date').datetimepicker('date', start);
            $('#dtp-po-end-date').datetimepicker('date', end);
        }

        updateSelectedPeriod(range);

        if (reload) table.ajax.reload();
    }

    applyDateRange($('#filter-date-range').val(), false);

    $('#filter-date-range').on('changed.bs.select', function() {
        applyDateRange($(this).val());
    });

    let searchTimer;
    $('#input-po-search').on('keyup input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            table.ajax.reload();
        }, 350);
    });

    $('#button-clear-po-search').on('click', function() {
        if ($('#input-po-search').val() === '') return;
        $('#input-po-search').val('').trigger('focus');
        table.ajax.reload();
    });

    $('#button-reset-po-filter').on('click', function() {
        $('#input-po-search').val('');
        $('#filter-date-range').selectpicker('val', 'today');
        $('#filter-status').selectpicker('val', 'all');
        applyDateRange('today');
    });

    $(document).on('click', '.btn-cancel-po', function() {
        let id = $(this).data('id');
        let no = $(this).data('no');

        Swal.fire({
            title: `Batalkan PO ${no}?`,
            text: 'Masukkan alasan pembatalan purchase order:',
            input: 'text',
            inputPlaceholder: 'Alasan pembatalan...',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            inputValidator: function(value) {
                if (!value || !value.trim()) return 'Alasan pembatalan wajib diisi.';
            }
        }).then(function(result) {
            if (result.isConfirmed && result.value) {
                $.ajax({
                    url: '{{ route("purchasing.order.cancel") }}',
                    type: 'POST',
                    data: {
                        po_id: id,
                        reason: result.value.trim(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: res.success,
                            icon: 'success'
                        }).then(() => {
                            table.ajax.reload();
                            refreshMetrics();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Gagal',
                            text: xhr.responseJSON?.error || 'Gagal membatalkan PO.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });

    function refreshMetrics() {
        $.get('{{ route("purchasing.orders.metrics") }}', function(data) {
            $('#metric-total-po').text(data.total_po);
            $('#metric-total-amount').text('Rp ' + Number(data.total_amount).toLocaleString('id-ID'));
            $('#metric-submitted').text(data.submitted_count);
            $('#metric-received').text(data.received_count);
        });
    }
});
</script>
@endpush
