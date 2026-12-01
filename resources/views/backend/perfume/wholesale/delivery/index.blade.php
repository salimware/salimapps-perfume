@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_delivery_orders_subtitle') }}</p>
        </div>
        <a href="{{ route('wholesale.orders') }}" class="btn btn-secondary font-weight-bold px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> Ke Daftar Pesanan Grosir
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-2">
            <h5 class="card-title font-weight-bold mb-0">Daftar Surat Jalan (Delivery Order)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100" id="table-delivery-orders">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>No. Surat Jalan</th>
                            <th>No. Faktur SO</th>
                            <th>Tanggal Kirim</th>
                            <th>Penerima</th>
                            <th>Ekspedisi / Kurir</th>
                            <th>No. Resi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="90">Aksi</th>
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
    $('#table-delivery-orders').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("wholesale.delivery.datatables") }}',
        columns: [
            { data: 'id', name: 'delivery_orders.id' },
            { 
                data: 'do_no', 
                name: 'delivery_orders.do_no',
                render: function(data, type, row) {
                    return `<strong>${data}</strong>`;
                }
            },
            { data: 'order_no', name: 'sales_orders.order_no' },
            { data: 'delivery_date', name: 'delivery_orders.delivery_date' },
            { data: 'recipient_name', name: 'delivery_orders.recipient_name' },
            { data: 'expedition', name: 'delivery_orders.expedition' },
            { data: 'tracking_no', name: 'delivery_orders.tracking_no' },
            { 
                data: 'status', 
                name: 'delivery_orders.status',
                className: 'text-center',
                render: function(data) {
                    if (data === 'delivered') return '<span class="badge badge-success font-11">Sampai</span>';
                    if (data === 'shipped') return '<span class="badge badge-primary font-11">Dikirim</span>';
                    if (data === 'cancelled') return '<span class="badge badge-danger font-11">Batal</span>';
                    return '<span class="badge badge-secondary font-11">Draft</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    return `<a href="${row.print_url}" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2" title="Cetak Surat Jalan"><i class="fas fa-print"></i> Cetak</a>`;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari No DO / Faktur / Kurir...",
            processing: "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
            emptyTable: "Belum ada surat jalan yang diterbitkan.",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        }
    });
});
</script>
@endpush
