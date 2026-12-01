@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_suppliers_subtitle') }}</p>
        </div>
        <a href="{{ route('purchasing.supplier.add') }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> {{ __('perfume.text_add_supplier') }}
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
                                <i class="fas fa-truck-loading"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total Pemasok</p>
                                <h4 class="card-title font-weight-bold">{{ $metrics['total_suppliers'] }}</h4>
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
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Supplier Aktif</p>
                                <h4 class="card-title font-weight-bold">{{ $metrics['active_suppliers'] }}</h4>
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
                                <i class="fas fa-globe"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Importir Bibit</p>
                                <h4 class="card-title font-weight-bold">{{ $metrics['importers'] }}</h4>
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
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total Hutang Usaha</p>
                                <h4 class="card-title font-weight-bold text-danger">Rp {{ number_format($metrics['total_debt'], 0, ',', '.') }}</h4>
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
            <h5 class="card-title font-weight-bold mb-0">Daftar Pemasok (Suppliers & Vendors)</h5>
            <div class="d-flex align-items-center gap-2">
                <select id="filter-category" class="form-control form-control-sm" style="width: 170px;">
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                <select id="filter-status" class="form-control form-control-sm" style="width: 130px;">
                    <option value="all">Semua Status</option>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100" id="table-suppliers">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>Kode</th>
                            <th>Nama Supplier</th>
                            <th>Kategori</th>
                            <th>Kontak / WA</th>
                            <th>Termin Tempo</th>
                            <th class="text-right">Hutang Berjalan</th>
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
    let table = $('#table-suppliers').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("purchasing.suppliers.datatables") }}',
            data: function(d) {
                d.category = $('#filter-category').val();
                d.status = $('#filter-status').val();
            }
        },
        columns: [
            { data: 'id', name: 'suppliers.id' },
            { 
                data: 'supplier_code', 
                name: 'suppliers.supplier_code',
                render: function(data) {
                    return `<code>${data}</code>`;
                }
            },
            { 
                data: 'name', 
                name: 'suppliers.name',
                render: function(data, type, row) {
                    return `<strong>${data}</strong><div class="font-11 text-muted">PIC: ${row.contact_person}</div>`;
                }
            },
            { 
                data: 'category', 
                name: 'suppliers.category',
                render: function(data) {
                    if (data === 'importer') return '<span class="badge badge-primary font-11">Importir Bibit</span>';
                    if (data === 'distributor') return '<span class="badge badge-info font-11">Distributor</span>';
                    if (data === 'manufacturer') return '<span class="badge badge-secondary font-11">Pabrik Kemasan</span>';
                    return '<span class="badge badge-light font-11">Lainnya</span>';
                }
            },
            { data: 'phone', name: 'suppliers.phone' },
            { 
                data: 'payment_terms_days', 
                name: 'suppliers.payment_terms_days',
                render: function(data) {
                    return `<span class="badge badge-light text-dark font-11">${data}</span>`;
                }
            },
            { 
                data: 'current_debt', 
                name: 'suppliers.current_debt', 
                className: 'text-right font-weight-bold text-danger' 
            },
            { 
                data: 'is_active', 
                name: 'suppliers.is_active',
                className: 'text-center',
                render: function(data, type, row) {
                    let checked = data ? 'checked' : '';
                    return `
                        <div class="form-check form-switch d-inline-block p-0">
                            <input class="form-check-input btn-toggle-status" type="checkbox" data-id="${row.encrypted_id}" ${checked}>
                        </div>
                    `;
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
                            <a href="${row.payable_url}" class="btn btn-outline-info" title="Buku Hutang Supplier"><i class="fas fa-book"></i></a>
                            <a href="{{ url('/admin/purchasing/suppliers/edit') }}/${row.encrypted_id}" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <button type="button" class="btn btn-outline-danger btn-delete-supplier" data-id="${row.encrypted_id}" data-name="${row.name}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    `;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari Kode / Nama Supplier / Kontak...",
            processing: "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
            emptyTable: "Belum ada pemasok terdaftar.",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        }
    });

    $('#filter-category, #filter-status').on('change', function() {
        table.ajax.reload();
    });

    $(document).on('change', '.btn-toggle-status', function() {
        let id = $(this).data('id');
        $.post(`{{ url('/admin/purchasing/suppliers/toggle') }}/${id}`, { _token: '{{ csrf_token() }}' }, function(res) {
            swal('Sukses', res.success, 'success');
        }).fail(function() {
            table.ajax.reload();
        });
    });

    $(document).on('click', '.btn-delete-supplier', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');

        swal({
            title: `Hapus Supplier ${name}?`,
            text: "Data pemasok akan dihapus bila belum ada transaksi PO/GRN.",
            icon: "warning",
            buttons: ["Batal", "Ya, Hapus!"],
            dangerMode: true,
        }).then(function(willDelete) {
            if (willDelete) {
                $.ajax({
                    url: `{{ url('/admin/purchasing/suppliers/delete') }}/${id}`,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        swal('Berhasil!', res.success, 'success');
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        swal('Gagal', xhr.responseJSON?.error || 'Gagal menghapus supplier.', 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
