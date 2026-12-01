@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_po_subtitle') }}</p>
        </div>
        <a href="{{ route('purchasing.order.add') }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> {{ __('perfume.text_add_po') }}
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
                                <i class="fas fa-file-contract"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total Purchase Order</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-po">{{ $metrics['total_po'] }}</h4>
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
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total Nilai Pembelian</p>
                                <h4 class="card-title font-weight-bold" id="metric-total-amount">Rp {{ number_format($metrics['total_amount'], 0, ',', '.') }}</h4>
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
                                <i class="fas fa-paper-plane"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">PO Diajukan (Pending)</p>
                                <h4 class="card-title font-weight-bold text-warning" id="metric-submitted">{{ $metrics['submitted_count'] }}</h4>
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
                            <div class="icon-big text-center text-info">
                                <i class="fas fa-box-check"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">PO Selesai Diterima</p>
                                <h4 class="card-title font-weight-bold text-info" id="metric-received">{{ $metrics['received_count'] }}</h4>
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
            <h5 class="card-title font-weight-bold mb-0">Daftar Purchase Order (PO) Supplier</h5>
            <div class="d-flex align-items-center gap-2">
                <select id="filter-status" class="form-control form-control-sm" style="width: 160px;">
                    <option value="all">Semua Status</option>
                    <option value="submitted">Diajukan</option>
                    <option value="partial_received">Diterima Sebagian</option>
                    <option value="received">Selesai Diterima</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
            </div>
        </div>
        <div class="card-body">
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
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let table = $('#table-po').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("purchasing.orders.datatables") }}',
            data: function(d) {
                d.status = $('#filter-status').val();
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
            search: "_INPUT_",
            searchPlaceholder: "Cari No PO / Supplier...",
            processing: "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
            emptyTable: "Belum ada pesanan pembelian (PO).",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        }
    });

    $('#filter-status').on('change', function() {
        table.ajax.reload();
    });

    $(document).on('click', '.btn-cancel-po', function() {
        let id = $(this).data('id');
        let no = $(this).data('no');

        swal({
            title: `Batalkan PO ${no}?`,
            text: 'Masukkan alasan pembatalan purchase order:',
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
                    url: '{{ route("purchasing.order.cancel") }}',
                    type: 'POST',
                    data: {
                        po_id: id,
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
                        swal('Gagal', xhr.responseJSON?.error || 'Gagal membatalkan PO.', 'error');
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
