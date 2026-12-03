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
                        <div class="metric-label">Total Pesanan Grosir</div>
                        <h4 class="metric-value" id="metric-total-orders">{{ $metrics['total_orders'] }}</h4>
                        <div class="metric-note">Seluruh faktur B2B</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card order-metric-card text-success">
                <div class="card-body">
                    <div class="metric-icon success"><i class="fas fa-hand-holding-usd"></i></div>
                    <div>
                        <div class="metric-label">Total Omset Grosir</div>
                        <h4 class="metric-value currency" id="metric-total-sales">Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}</h4>
                        <div class="metric-note">Nilai penjualan terkonfirmasi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card order-metric-card text-warning">
                <div class="card-body">
                    <div class="metric-icon warning"><i class="fas fa-hourglass-half"></i></div>
                    <div>
                        <div class="metric-label">Piutang Berjalan</div>
                        <h4 class="metric-value currency" id="metric-total-receivables">Rp {{ number_format($metrics['total_receivables'], 0, ',', '.') }}</h4>
                        <div class="metric-note">Tagihan belum lunas</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card order-metric-card text-danger">
                <div class="card-body">
                    <div class="metric-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
                    <div>
                        <div class="metric-label">Tagihan Jatuh Tempo</div>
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
            <h5 class="card-title font-weight-bold mb-0">Daftar Faktur Penjualan Grosir B2B</h5>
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
                        <i class="fas fa-sliders text-primary me-1"></i> Filter &amp; Pencarian Pesanan
                    </div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <span class="small text-muted"><i class="fas fa-database me-1"></i><span id="search-result-count">0</span> faktur ditemukan</span>
                        <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-rotate-left me-1"></i> Reset Filter
                        </button>
                    </div>
                </div>
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-md-0">
                        <label for="filter-status" class="small font-weight-bold text-muted mb-1">Status Pesanan</label>
                        <select id="filter-status" class="selectpicker form-control" data-width="100%" title="Semua Status">
                    <option value="all">Semua Status</option>
                    <option value="confirmed">Dikonfirmasi</option>
                    <option value="shipped">Dikirim</option>
                    <option value="completed">Selesai</option>
                    <option value="void">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-md-0">
                        <label for="filter-payment" class="small font-weight-bold text-muted mb-1">Status Pembayaran</label>
                        <select id="filter-payment" class="selectpicker form-control" data-width="100%" title="Semua Pembayaran">
                    <option value="all">Semua Pembayaran</option>
                    <option value="unpaid">Belum Lunas</option>
                    <option value="partial">Cicilan (Sebagian)</option>
                    <option value="paid">Lunas</option>
                        </select>
                    </div>
                    <div class="col-lg-6 col-md-4 col-sm-12">
                        <label for="input-search" class="small font-weight-bold text-muted mb-1">Pencarian</label>
                        <div class="orders-search">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" id="input-search" class="form-control" autocomplete="off" placeholder="Cari no. faktur, reseller, referensi, atau resi...">
                                <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="Bersihkan pencarian"><i class="fas fa-times"></i></button>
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
                            <th>No. Faktur</th>
                            <th>Tanggal</th>
                            <th>Pelanggan Reseller</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-right">Total Faktur</th>
                            <th class="text-right">Sisa Tagihan</th>
                            <th class="text-center">Bayar</th>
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
    let table = $('#table-wholesale-orders').DataTable({
        processing: true,
        serverSide: true,
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"l>rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
        ajax: {
            url: '{{ route("wholesale.orders.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val();
                d.payment_status = $('#filter-payment').val();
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
                    if (data === 'paid') return '<span class="badge badge-success font-11">Lunas</span>';
                    if (data === 'partial') return '<span class="badge badge-warning font-11 text-dark">Sebagian</span>';
                    return '<span class="badge badge-danger font-11">Belum Lunas</span>';
                }
            },
            { 
                data: 'status', 
                name: 'sales_orders.status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'confirmed') return '<span class="badge badge-info font-11">Dikonfirmasi</span>';
                    if (data === 'shipped') return '<span class="badge badge-primary font-11">Dikirim</span>';
                    if (data === 'completed') return '<span class="badge badge-success font-11">Selesai</span>';
                    return '<span class="badge badge-danger font-11">Dibatalkan</span>';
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
                            <a href="${row.invoice_url}" target="_blank" class="btn btn-outline-primary" title="Cetak Faktur A4"><i class="fas fa-print"></i></a>
                    `;

                    if (row.can_edit) {
                        actions += `<a href="${row.edit_url}" class="btn btn-outline-warning" title="Ubah Faktur"><i class="fas fa-pen"></i></a>`;
                    }

                    if (row.status !== 'void') {
                        actions += `<a href="${row.delivery_url}" class="btn btn-outline-success" title="Terbitkan Surat Jalan"><i class="fas fa-truck"></i></a>`;
                        actions += `<button type="button" class="btn btn-outline-danger btn-cancel-order" data-id="${row.encrypted_id}" data-no="${row.order_no}" title="Batalkan Faktur"><i class="fas fa-ban"></i></button>`;
                    }

                    actions += `</div>`;
                    return actions;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            processing: "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
            lengthMenu: "Tampilkan _MENU_ faktur",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ faktur",
            infoEmpty: "Menampilkan 0 faktur",
            emptyTable: "Belum ada pesanan penjualan grosir.",
            zeroRecords: "Tidak ada faktur yang cocok dengan filter/pencarian Anda.",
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
        $('#filter-payment').val('all').selectpicker('refresh');
        table.ajax.reload();
    });

    $(document).on('click', '.btn-cancel-order', function() {
        let id = $(this).data('id');
        let orderNo = $(this).data('no');

        Swal.fire({
            title: `Batalkan Faktur Grosir ${orderNo}?`,
            text: 'Seluruh stok barang akan dikembalikan ke gudang (reversal ledger) dan surat jalan akan dibatalkan. Masukkan alasan pembatalan:',
            input: 'text',
            inputPlaceholder: 'Alasan pembatalan...',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            inputValidator: function(value) {
                if (!value || !value.trim()) {
                    return 'Alasan pembatalan wajib diisi.';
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
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.success }).then(() => {
                            table.ajax.reload();
                            refreshMetrics();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.error || 'Gagal membatalkan pesanan.'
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
