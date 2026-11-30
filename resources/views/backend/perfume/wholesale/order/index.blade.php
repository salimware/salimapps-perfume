@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_wholesale_orders_subtitle') }}</p>
        </div>
        <a href="{{ route('wholesale.order.add') }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> {{ __('perfume.text_add_wholesale_order') }}
        </a>
    </div>

    <!-- Metric Widgets Summary -->
    <div class="row row-card-no-pd mb-3 shadow-sm rounded bg-white">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-primary">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total Pesanan Grosir</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-orders">{{ $metrics['total_orders'] }}</h4>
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
                                <p class="card-category font-12 mb-0">Total Omset Grosir</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-sales">Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}</h4>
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
                                <p class="card-category font-12 mb-0">Piutang Berjalan</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-receivables">Rp {{ number_format($metrics['total_receivables'], 0, ',', '.') }}</h4>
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
                                <p class="card-category font-12 mb-0">Tagihan Jatuh Tempo</p>
                                <h4 class="card-title font-weight-bold" id="metric-overdue">{{ $metrics['overdue_count'] }} <span class="font-12 text-danger">(Rp {{ number_format($metrics['overdue_amount'], 0, ',', '.') }})</span></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card shadow-sm">
        <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title font-weight-bold mb-0">Daftar Faktur Penjualan Grosir B2B</h5>
            <div class="d-flex align-items-center gap-2">
                <select id="filter-status" class="form-control form-control-sm" style="width: 140px;">
                    <option value="all">Semua Status</option>
                    <option value="confirmed">Dikonfirmasi</option>
                    <option value="shipped">Dikirim</option>
                    <option value="completed">Selesai</option>
                    <option value="void">Dibatalkan</option>
                </select>
                <select id="filter-payment" class="form-control form-control-sm" style="width: 140px;">
                    <option value="all">Semua Pembayaran</option>
                    <option value="unpaid">Belum Lunas</option>
                    <option value="partial">Cicilan (Sebagian)</option>
                    <option value="paid">Lunas</option>
                </select>
            </div>
        </div>
        <div class="card-body">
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
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let table = $('#table-wholesale-orders').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("wholesale.orders.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val();
                d.payment_status = $('#filter-payment').val();
            }
        },
        columns: [
            { data: 'id', name: 'sales_orders.id', orderable: true },
            { 
                data: 'order_no', 
                name: 'sales_orders.order_no',
                render: function(data, type, row) {
                    let ref = row.reference_no && row.reference_no !== '-' ? `<div class="font-11 text-muted">Ref: ${row.reference_no}</div>` : '';
                    return `<strong><a href="${row.detail_url}">${data}</a></strong>${ref}`;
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

                    if (row.status !== 'void') {
                        actions += `<a href="${row.delivery_url}" class="btn btn-outline-success" title="Terbitkan Surat Jalan"><i class="fas fa-truck"></i></a>`;
                        actions += `<button type="button" class="btn btn-outline-danger btn-cancel-order" data-id="${row.id}" data-no="${row.order_no}" title="Batalkan Faktur"><i class="fas fa-ban"></i></button>`;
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
            searchPlaceholder: "Cari No. Faktur / Reseller / Resi...",
            processing: "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
            lengthMenu: "Tampil _MENU_ baris",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ faktur",
            emptyTable: "Belum ada pesanan penjualan grosir.",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        }
    });

    $('#filter-status, #filter-payment').on('change', function() {
        table.ajax.reload();
    });

    $(document).on('click', '.btn-cancel-order', function() {
        let id = $(this).data('id');
        let orderNo = $(this).data('no');

        swal({
            title: `Batalkan Faktur Grosir ${orderNo}?`,
            text: 'Seluruh stok barang akan dikembalikan ke gudang (reversal ledger) dan surat jalan akan dibatalkan. Masukkan alasan pembatalan:',
            content: {
                element: 'input',
                attributes: {
                    placeholder: 'Alasan pembatalan...',
                    type: 'text',
                },
            },
            icon: 'warning',
            buttons: ['Batal', 'Ya, Batalkan'],
            dangerMode: true,
        }).then(function(reason) {
            if (reason) {
                $.ajax({
                    url: '{{ route("wholesale.order.cancel") }}',
                    type: 'POST',
                    data: {
                        order_id: id,
                        reason: reason,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        swal('Berhasil!', res.success, 'success').then(() => {
                            table.ajax.reload();
                            refreshMetrics();
                        });
                    },
                    error: function(xhr) {
                        swal('Gagal', xhr.responseJSON?.error || 'Gagal membatalkan pesanan.', 'error');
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
            $('#metric-overdue').html(`${data.overdue_count} <span class="font-12 text-danger">(Rp ${Number(data.overdue_amount).toLocaleString('id-ID')})</span>`);
        });
    }
});
</script>
@endpush
