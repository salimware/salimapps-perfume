@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .grn-page { padding-top: 14px; padding-bottom: 24px; }
    .grn-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .grn-page .page-heading .card-body { padding: 12px 16px; }
    .grn-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .grn-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .grn-page .breadcrumb-item a:hover { color: #2563eb; }
    .grn-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .grn-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .grn-page .grn-metrics { margin-left: -6px; margin-right: -6px; }
    .grn-page .grn-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .grn-page .grn-metrics .card {
        height: 100%; min-height: 108px; border: 1px solid #e2e8f0;
        border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .grn-page .grn-metrics .card-body { display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .grn-page .grn-metrics .icon-big {
        display: inline-flex; align-items: center; justify-content: center;
        flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px;
        border-radius: 12px; background: #eef2ff; font-size: 20px;
    }
    .grn-page .grn-metrics .numbers { min-width: 0; }
    .grn-page .grn-metrics .card-category { color: #64748b; font-size: 11.5px; font-weight: 600; text-transform: uppercase; }
    .grn-page .grn-metrics .card-title { margin: 0; color: #0f172a; font-size: 20px; white-space: nowrap; }
    .grn-page .grn-card { overflow: hidden; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .grn-page .grn-card > .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .grn-page .grn-card .card-title { color: #1e293b; font-size: 14px; }
    .grn-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .grn-actions .btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;
        border-radius: 8px; font-size: 14px; font-weight: 600; line-height: 1.2;
        white-space: nowrap; box-shadow: 0 2px 6px rgba(15, 23, 42, .12);
    }
    .grn-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .18); }
    .grn-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .grn-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; }
    #selected-period-info {
        display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px;
        border: 1px solid #c7d2fe; border-radius: 999px; background: #eef2ff;
        color: #4338ca; font-size: 11.5px; font-weight: 700; white-space: nowrap;
    }
    .grn-toolbar .row > [class*="col-"] > label { display: block; min-height: 18px; line-height: 18px; }
    .grn-toolbar .bootstrap-select > .dropdown-toggle {
        display: flex; align-items: center; justify-content: space-between; min-height: 38px;
        padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
        background: #fff; color: #1e293b; font-size: 13.5px;
    }
    .grn-toolbar .grn-search, .grn-toolbar .grn-search .input-group { height: 38px; }
    .grn-search .input-group-text { border-color: #cbd5e1; border-right: 0; background: #fff; color: #64748b; }
    .grn-search .form-control { min-height: 38px; border-color: #cbd5e1; border-left: 0; font-size: 13.5px; }
    .grn-search #button-clear-search { border-color: #cbd5e1; border-radius: 0 6px 6px 0; background: #fff; color: #64748b; }
    .grn-date-filter .input-group-text { border-color: #cbd5e1; background: #fff; color: #64748b; }
    #table-grn_filter { display: none !important; }
    #table-grn thead th { padding: 11px 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 12px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    #table-grn tbody td { padding: 10px; border-color: #eef2f6; font-size: 13.5px; vertical-align: middle; }
    #table-grn tbody tr:hover { background: #f8fafc; }
    #table-grn .badge { padding: 5px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
    #table-grn .btn-group .btn { min-width: 30px; height: 30px; padding: 4px 7px; }
    @media (max-width: 767.98px) {
        .grn-page .grn-metrics .card-body { min-height: 96px; padding: 14px 12px; }
        .grn-page .grn-metrics .icon-big { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .grn-page .grn-metrics .card-title { font-size: 17px; }
        .grn-actions { width: 100%; justify-content: flex-start; margin-top: 8px; }
        .grn-actions .btn { flex: 1 1 auto; }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper grn-page fade-in-up">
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

    <p class="text-muted font-13 mt-3 mb-3">{{ __('perfume.text_grn_subtitle') }}</p>

    <div class="row grn-metrics mb-2">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-primary">
                                <i class="fas fa-dolly-flatbed"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total Penerimaan (GRN)</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-grn">{{ $metrics['total_receipts'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-success">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total Nilai Tagihan</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-invoice">Rp {{ number_format($metrics['total_invoice_amount'], 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-warning">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Hutang Berjalan</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-payables">Rp {{ number_format($metrics['total_payables'], 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Hutang Jatuh Tempo</p>
                                <h4 class="card-title font-weight-bold" id="metric-overdue">{{ $metrics['overdue_count'] }} <span class="font-12 text-danger">(Rp {{ number_format($metrics['overdue_amount'], 0, ',', '.') }})</span></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card grn-card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
            <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-file-invoice-dollar me-1 text-primary"></i> Daftar Bukti Penerimaan Barang (GRN)</h5>
            <div class="grn-actions">
                <a href="{{ route('purchasing.receipt.add') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> {{ __('perfume.text_add_grn') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="grn-toolbar mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                    <div class="grn-toolbar-title"><i class="fas fa-sliders text-primary me-1"></i> Filter GRN</div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <span id="selected-period-info"><i class="fas fa-calendar-day"></i><span></span></span>
                        <span class="small text-muted"><i class="fas fa-database me-1"></i><span id="search-result-count">0</span> data</span>
                        <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
                        </button>
                    </div>
                </div>
                <div class="row align-items-end mb-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-date-range" class="small font-weight-bold text-muted mb-1">Periode GRN</label>
                        <select id="filter-date-range" class="selectpicker form-control" data-width="100%">
                            <option value="today">Hari Ini</option>
                            <option value="week">Seminggu Terakhir</option>
                            <option value="month">Sebulan Terakhir</option>
                            <option value="custom">Pilih Tanggal</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 grn-custom-date-field">
                        <label for="input-start-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_start_date') }}</label>
                        <div class="input-group grn-date-filter" id="dtp-start-date" data-target-input="nearest">
                            <input type="text" id="input-start-date" class="form-control datetimepicker-input" data-target="#dtp-start-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-start-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2 grn-custom-date-field">
                        <label for="input-end-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_end_date') }}</label>
                        <div class="input-group grn-date-filter" id="dtp-end-date" data-target-input="nearest">
                            <input type="text" id="input-end-date" class="form-control datetimepicker-input" data-target="#dtp-end-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            <div class="input-group-text cursor-pointer" data-target="#dtp-end-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-status" class="small font-weight-bold text-muted mb-1">Status GRN</label>
                        <select id="filter-status" class="selectpicker form-control" data-width="100%">
                            <option value="all">Semua Status</option>
                            <option value="pending">{{ __('perfume.status_pending') }}</option>
                            <option value="received">Diterima</option>
                            <option value="rejected">{{ __('perfume.status_rejected') }}</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                        <label for="filter-payment" class="small font-weight-bold text-muted mb-1">Status Pembayaran</label>
                        <select id="filter-payment" class="selectpicker form-control" data-width="100%">
                            <option value="all">Semua Pembayaran</option>
                            <option value="unpaid">Belum Lunas</option>
                            <option value="partial">Sebagian (Cicilan)</option>
                            <option value="paid">Lunas</option>
                        </select>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 mb-2">
                        <label for="input-search" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
                        <div class="grn-search">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" id="input-search" class="form-control" autocomplete="off" placeholder="Cari No GRN / PO / Supplier / No SJ...">
                                <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="{{ __('perfume.text_clear_search') }}"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100" id="table-grn">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>No. GRN</th>
                            <th>No. PO</th>
                            <th>Tanggal Masuk</th>
                            <th>Pemasok</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-right">Total Tagihan</th>
                            <th class="text-right">Sisa Hutang</th>
                            <th class="text-center">Bayar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="120">Aksi</th>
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
    let table = $('#table-grn').DataTable({
        processing: true,
        serverSide: true,
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"l>rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
        ajax: {
            url: '{{ route("purchasing.receipts.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val();
                d.payment_status = $('#filter-payment').val();
                d.start_date = $('#input-start-date').val();
                d.end_date = $('#input-end-date').val();
                d.search.value = $('#input-search').val();
            }
        },
        columns: [
            { data: 'id', name: 'goods_receipts.id' },
            { 
                data: 'grn_no', 
                name: 'goods_receipts.grn_no',
                render: function(data, type, row) {
                    let sj = row.supplier_delivery_note && row.supplier_delivery_note !== '-' ? `<div class="font-11 text-muted">SJ: ${row.supplier_delivery_note}</div>` : '';
                    return `<strong><a href="${row.detail_url}">${data}</a></strong>${sj}`;
                }
            },
            { data: 'po_no', name: 'purchase_orders.po_no' },
            { data: 'receipt_date', name: 'goods_receipts.receipt_date' },
            { data: 'supplier_name', name: 'suppliers.name' },
            { 
                data: 'due_date', 
                name: 'goods_receipts.due_date',
                render: function(data) {
                    return data && data !== '-' ? `<span class="badge badge-light text-dark font-11">${data}</span>` : '-';
                }
            },
            { data: 'invoice_amount', name: 'goods_receipts.invoice_amount', className: 'text-right font-weight-bold' },
            { data: 'remaining', name: 'goods_receipts.paid_amount', className: 'text-right font-weight-bold text-danger' },
            { 
                data: 'payment_status', 
                name: 'goods_receipts.payment_status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'paid') return '<span class="badge badge-success font-11">Lunas</span>';
                    if (data === 'partial') return '<span class="badge badge-warning text-dark font-11">Sebagian</span>';
                    return '<span class="badge badge-danger font-11">Belum Lunas</span>';
                }
            },
            { 
                data: 'status', 
                name: 'goods_receipts.status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'received') return '<span class="badge badge-success font-11">Diterima</span>';
                    if (data === 'pending') return '<span class="badge badge-warning text-dark font-11">{{ __('perfume.status_pending') }}</span>';
                    if (data === 'rejected') return '<span class="badge badge-danger font-11">{{ __('perfume.status_rejected') }}</span>';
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
                            <a href="${row.print_url}" target="_blank" class="btn btn-outline-primary" title="Cetak Bukti GRN"><i class="fas fa-print"></i></a>
                    `;

                    if (row.status !== 'cancelled') {
                        actions += `<button type="button" class="btn btn-outline-danger btn-cancel-grn" data-id="${row.id}" data-no="${row.grn_no}" title="Batalkan Penerimaan"><i class="fas fa-ban"></i></button>`;
                    }

                    actions += `</div>`;
                    return actions;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari No GRN / PO / Supplier / No SJ...",
            processing: "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
            emptyTable: "Belum ada bukti penerimaan barang fisik.",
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

    $('#filter-status, #filter-payment').on('changed.bs.select', function() {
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
            const startValue = $('#input-start-date').val();
            const endValue = $('#input-end-date').val();
            const start = moment(startValue, 'YYYY-MM-DD', true);
            const end = moment(endValue, 'YYYY-MM-DD', true);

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
            $('.grn-custom-date-field').removeClass('d-none');
        } else {
            $('.grn-custom-date-field').addClass('d-none');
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
        $('#filter-status, #filter-payment').selectpicker('val', 'all');
        $('#filter-date-range').selectpicker('val', 'today');
        applyDateRange('today');
    });

    $(document).on('click', '.btn-cancel-grn', function() {
        let id = $(this).data('id');
        let no = $(this).data('no');

        Swal.fire({
            title: `Batalkan Penerimaan ${no}?`,
            text: 'Stok barang akan dikembalikan ke kondisi semula (kartu stok reversal append-only) dan saldo hutang supplier akan disesuaikan. Masukkan alasan pembatalan:',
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
                    url: '{{ route("purchasing.receipt.cancel") }}',
                    type: 'POST',
                    data: {
                        grn_id: id,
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
                            text: xhr.responseJSON?.error || 'Gagal membatalkan penerimaan barang.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });

    function refreshMetrics() {
        $.get('{{ route("purchasing.receipts.metrics") }}', function(data) {
            $('#metric-total-grn').text(data.total_receipts);
            $('#metric-total-invoice').text('Rp ' + Number(data.total_invoice_amount).toLocaleString('id-ID'));
            $('#metric-total-payables').text('Rp ' + Number(data.total_payables).toLocaleString('id-ID'));
            $('#metric-overdue').html(`${data.overdue_count} <span class="font-12 text-danger">(Rp ${Number(data.overdue_amount).toLocaleString('id-ID')})</span>`);
        });
    }
});
</script>
@endpush
