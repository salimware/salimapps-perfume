@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_grn_subtitle') }}</p>
        </div>
        <a href="{{ route('purchasing.receipt.add') }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> {{ __('perfume.text_add_grn') }}
        </a>
    </div>

    <!-- 4 Metrics Widgets -->
    <div class="row row-card-no-pd mb-3 shadow-sm rounded bg-white">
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

    <!-- Main Table Card -->
    <div class="card shadow-sm">
        <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title font-weight-bold mb-0">Daftar Bukti Penerimaan Barang (GRN)</h5>
            <div class="d-flex align-items-center gap-2">
                <select id="filter-status" class="form-control form-control-sm" style="width: 140px;">
                    <option value="all">Semua Status</option>
                    <option value="received">Diterima</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
                <select id="filter-payment" class="form-control form-control-sm" style="width: 150px;">
                    <option value="all">Semua Pembayaran</option>
                    <option value="unpaid">Belum Lunas</option>
                    <option value="partial">Sebagian (Cicilan)</option>
                    <option value="paid">Lunas</option>
                </select>
            </div>
        </div>
        <div class="card-body">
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
        ajax: {
            url: '{{ route("purchasing.receipts.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val();
                d.payment_status = $('#filter-payment').val();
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
        }
    });

    $('#filter-status, #filter-payment').on('change', function() {
        table.ajax.reload();
    });

    $(document).on('click', '.btn-cancel-grn', function() {
        let id = $(this).data('id');
        let no = $(this).data('no');

        swal({
            title: `Batalkan Penerimaan ${no}?`,
            text: 'Stok barang akan dikembalikan ke kondisi semula (kartu stok reversal append-only) dan saldo hutang supplier akan disesuaikan. Masukkan alasan pembatalan:',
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
                    url: '{{ route("purchasing.receipt.cancel") }}',
                    type: 'POST',
                    data: {
                        grn_id: id,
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
                        swal('Gagal', xhr.responseJSON?.error || 'Gagal membatalkan penerimaan barang.', 'error');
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
