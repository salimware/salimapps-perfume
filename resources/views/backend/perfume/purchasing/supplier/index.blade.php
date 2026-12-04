@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .suppliers-page { padding-top: 14px; padding-bottom: 24px; }
    .supplier-metrics { margin-left: -6px; margin-right: -6px; }
    .supplier-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .supplier-metric-card {
        position: relative; height: 100%; min-height: 108px; overflow: hidden;
        border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .supplier-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
    .supplier-metric-card::after { position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px; border-radius: 50%; background: currentColor; content: ""; opacity: .045; }
    .supplier-metric-card .card-body { position: relative; z-index: 1; display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .supplier-metric-card .metric-icon { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px; }
    .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
    .metric-icon.success { background: #ecfdf5; color: #059669; }
    .metric-icon.info { background: #eff6ff; color: #2563eb; }
    .metric-icon.danger { background: #fef2f2; color: #dc2626; }
    .supplier-metric-card .metric-label { margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600; letter-spacing: .02em; line-height: 1.25; text-transform: uppercase; }
    .supplier-metric-card .metric-value { margin: 0; color: #0f172a; font-size: 20px; font-weight: 800; line-height: 1.15; white-space: nowrap; }
    .supplier-metric-card .metric-value.currency { font-size: 17px; }
    .supplier-metric-card .metric-note { margin-top: 4px; color: #94a3b8; font-size: 11px; }
    .suppliers-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .suppliers-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; }
    .suppliers-toolbar .bootstrap-select > .dropdown-toggle {
        min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
        background: #fff; color: #1e293b; font-size: 13.5px;
    }
    .suppliers-toolbar .bootstrap-select > .dropdown-toggle:focus,
    .suppliers-toolbar .bootstrap-select.show > .dropdown-toggle { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .suppliers-toolbar .bootstrap-select .dropdown-menu { border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px rgba(15, 23, 42, .12); }
    .supplier-search .input-group-text { border-color: #cbd5e1; border-right: 0; border-radius: 6px 0 0 6px; background: #fff; color: #64748b; }
    .supplier-search .form-control { min-height: 38px; border-color: #cbd5e1; border-left: 0; font-size: 13.5px; }
    .supplier-search .form-control:focus { box-shadow: none; border-color: #cbd5e1; }
    .supplier-search .input-group:focus-within { border-radius: 6px; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .supplier-search .input-group:focus-within * { border-color: #6366f1; }
    .supplier-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .supplier-actions .btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;
        border-radius: 8px; font-size: 14px; font-weight: 600; line-height: 1.2;
        white-space: nowrap; box-shadow: 0 2px 6px rgba(15, 23, 42, .12);
    }
    .supplier-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .18); }
    .supplier-status-badge {
        display: inline-flex; align-items: center; gap: 5px; padding: 4px 9px;
        border-radius: 999px; font-size: 10.5px; font-weight: 700; white-space: nowrap;
    }
    .supplier-status-badge.active { background: #ecfdf5; color: #059669; }
    .supplier-status-badge.inactive { background: #f1f5f9; color: #64748b; }
    #table-suppliers .form-switch .form-check-input { margin-left: 0; cursor: pointer; }
    #table-suppliers thead th { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; color: #334155; font-size: 11.5px; text-transform: uppercase; white-space: nowrap; }
    #table-suppliers tbody td { padding: 10px 12px; border-color: #eef2f6; vertical-align: middle; }
    #table-suppliers tbody tr:hover { background: #f8fafc; }
    #table-suppliers .btn-group .btn { min-width: 30px; }
    @media (max-width: 575.98px) {
        .supplier-actions { width: 100%; justify-content: flex-start; margin-top: 8px; }
        .supplier-actions .btn { flex: 1 1 auto; justify-content: center; }
        .supplier-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
        .supplier-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .supplier-metric-card .metric-value { font-size: 17px; }
        .supplier-metric-card .metric-value.currency { font-size: 14px; }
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
                                <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}"><i class="fa {{ $loop->first ? 'fa-home' : 'fa-truck-field' }}"></i> {{ $breadcrumb['name'] }}</a></li>
                            @else
                                <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content suppliers-page fade-in-up">
        <p class="text-muted font-13 mb-3">{{ __('perfume.text_suppliers_subtitle') }}</p>

        <div class="row supplier-metrics mb-2">
            <div class="col-sm-6 col-md-3"><div class="card supplier-metric-card text-primary"><div class="card-body"><div class="metric-icon primary"><i class="fas fa-truck-loading"></i></div><div><div class="metric-label">{{ __('perfume.text_supplier_total') }}</div><h4 class="metric-value">{{ $metrics['total_suppliers'] }}</h4><div class="metric-note">{{ __('perfume.text_supplier_list') }}</div></div></div></div></div>
            <div class="col-sm-6 col-md-3"><div class="card supplier-metric-card text-success"><div class="card-body"><div class="metric-icon success"><i class="fas fa-check-circle"></i></div><div><div class="metric-label">{{ __('perfume.text_supplier_active') }}</div><h4 class="metric-value">{{ $metrics['active_suppliers'] }}</h4><div class="metric-note">{{ __('perfume.text_active') }}</div></div></div></div></div>
            <div class="col-sm-6 col-md-3"><div class="card supplier-metric-card text-info"><div class="card-body"><div class="metric-icon info"><i class="fas fa-globe"></i></div><div><div class="metric-label">{{ __('perfume.text_supplier_importers') }}</div><h4 class="metric-value">{{ $metrics['importers'] }}</h4><div class="metric-note">{{ __('perfume.text_supplier_category') }}</div></div></div></div></div>
            <div class="col-sm-6 col-md-3"><div class="card supplier-metric-card text-danger"><div class="card-body"><div class="metric-icon danger"><i class="fas fa-file-invoice-dollar"></i></div><div><div class="metric-label">{{ __('perfume.text_supplier_total_debt') }}</div><h4 class="metric-value currency text-danger">Rp {{ number_format($metrics['total_debt'], 0, ',', '.') }}</h4><div class="metric-note">{{ __('perfume.text_supplier_debt') }}</div></div></div></div></div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                <h5 class="card-title font-weight-bold mb-0">{{ __('perfume.text_supplier_list') }}</h5>
                <div class="supplier-actions"><a href="{{ route('purchasing.supplier.add') }}" class="btn btn-primary"><i class="fas fa-plus-circle"></i>{{ __('perfume.text_add_supplier') }}</a></div>
            </div>
            <div class="card-body">
                <div class="suppliers-toolbar mb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                        <div class="suppliers-toolbar-title"><i class="fas fa-sliders text-primary me-1"></i>{{ __('perfume.text_supplier_filter') }}</div>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="small text-muted"><i class="fas fa-database me-1"></i><span id="search-result-count">0</span> {{ __('perfume.text_supplier_found') }}</span>
                            <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm"><i class="fas fa-rotate-left me-1"></i>{{ __('perfume.text_reset_filter') }}</button>
                        </div>
                    </div>
                    <div class="row align-items-end">
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-lg-0">
                            <label for="filter-category" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_supplier_category') }}</label>
                            <select id="filter-category" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_supplier_all_categories') }}">
                                @foreach($categories as $key => $label)<option value="{{ $key }}">{{ $key === 'all' ? __('perfume.text_supplier_all_categories') : ($key === 'importer' ? __('perfume.text_supplier_importer') : ($key === 'distributor' ? __('perfume.text_supplier_distributor') : ($key === 'manufacturer' ? __('perfume.text_supplier_manufacturer') : __('perfume.text_supplier_other')))) }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-lg-0">
                            <label for="filter-status" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_supplier_status') }}</label>
                            <select id="filter-status" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all_status') }}">
                                <option value="all">{{ __('perfume.text_all_status') }}</option><option value="1">{{ __('perfume.text_active') }}</option><option value="0">{{ __('perfume.text_inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-lg-6 col-md-4 col-sm-12">
                            <label for="input-search" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
                            <div class="supplier-search"><div class="input-group"><span class="input-group-text"><i class="fas fa-search"></i></span><input type="text" id="input-search" class="form-control" autocomplete="off" placeholder="{{ __('perfume.text_supplier_search_placeholder') }}"><button type="button" id="button-clear-search" class="btn btn-outline-secondary"><i class="fas fa-times"></i></button></div></div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="table-suppliers">
                        <thead><tr><th width="40">#</th><th>{{ __('perfume.text_supplier_code') }}</th><th>{{ __('perfume.text_supplier_name') }}</th><th>{{ __('perfume.text_supplier_category') }}</th><th>{{ __('perfume.text_supplier_contact') }}</th><th>{{ __('perfume.text_supplier_terms') }}</th><th class="text-right">{{ __('perfume.text_supplier_debt') }}</th><th class="text-center">{{ __('perfume.text_supplier_status') }}</th><th class="text-center" width="130">{{ __('perfume.text_action') }}</th></tr></thead>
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
    $('.selectpicker').selectpicker();
    const categoryLabels = {
        importer: @json(__('perfume.text_supplier_importer')),
        distributor: @json(__('perfume.text_supplier_distributor')),
        manufacturer: @json(__('perfume.text_supplier_manufacturer')),
        other: @json(__('perfume.text_supplier_other'))
    };
    const activeLabel = @json(__('perfume.text_active'));
    const inactiveLabel = @json(__('perfume.text_inactive'));
    const table = $('#table-suppliers').DataTable({
        processing: true, serverSide: true,
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"l>rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
        ajax: { url: '{{ route("purchasing.suppliers.datatables") }}', data: function(d) { d.category = $('#filter-category').val(); d.status = $('#filter-status').val(); d.search.value = $('#input-search').val(); } },
        columns: [
            { data: 'id', name: 'suppliers.id' },
            { data: 'supplier_code', name: 'suppliers.supplier_code', render: data => `<code>${data}</code>` },
            { data: 'name', name: 'suppliers.name', render: (data, type, row) => `<strong>${data}</strong><div class="font-11 text-muted">PIC: ${row.contact_person}</div>` },
            { data: 'category', name: 'suppliers.category', render: data => `<span class="badge badge-info font-11">${categoryLabels[data] || data}</span>` },
            { data: 'phone', name: 'suppliers.phone', render: data => data && data !== '-' ? `<span><i class="fas fa-phone text-muted me-1"></i>${data}</span>` : '-' },
            { data: 'payment_terms_days', name: 'suppliers.payment_terms_days', render: data => `<span class="badge badge-light text-dark font-11">${data}</span>` },
            { data: 'current_debt', name: 'suppliers.current_debt', className: 'text-right font-weight-bold text-danger' },
            { data: 'is_active', name: 'suppliers.is_active', className: 'text-center', render: (data, type, row) => `<div class="d-flex flex-column align-items-center" style="gap: 4px;"><span class="supplier-status-badge ${data ? 'active' : 'inactive'}"><i class="fas ${data ? 'fa-check-circle' : 'fa-minus-circle'}"></i>${data ? @json(__('perfume.text_active')) : @json(__('perfume.text_inactive'))}</span><div class="form-check form-switch d-inline-block p-0"><input class="form-check-input btn-toggle-status" type="checkbox" data-id="${row.encrypted_id}" title="${data ? @json(__('perfume.text_inactive')) : @json(__('perfume.text_active'))}" ${data ? 'checked' : ''}></div></div>` },
            { data: null, orderable: false, searchable: false, className: 'text-center', render: (data, type, row) => `<div class="btn-group btn-group-sm"><a href="${row.payable_url}" class="btn btn-outline-info" title="{{ __('perfume.text_supplier_ledger') }}"><i class="fas fa-book"></i></a><a href="{{ url('/admin/purchasing/suppliers/edit') }}/${row.encrypted_id}" class="btn btn-outline-primary" title="{{ __('perfume.text_edit') }}"><i class="fas fa-pen"></i></a><button type="button" class="btn btn-outline-danger btn-delete-supplier" data-id="${row.encrypted_id}" data-name="${row.name}" title="{{ __('perfume.text_supplier_delete') }}"><i class="fas fa-trash"></i></button></div>` }
        ],
        order: [[0, 'desc']], pageLength: 10,
        language: { processing: "<i class='fa fa-spinner fa-spin'></i> {{ __('perfume.text_loading') }}", lengthMenu: "{{ __('perfume.text_show') }} _MENU_", info: "{{ __('perfume.text_supplier_showing_range') }}", infoEmpty: "{{ __('perfume.text_supplier_showing_none') }}", emptyTable: "{{ __('perfume.text_supplier_empty') }}", zeroRecords: "{{ __('perfume.text_supplier_empty') }}", paginate: { first: "«", previous: "‹", next: "›", last: "»" } }
    });
    $('#filter-category, #filter-status').on('changed.bs.select', () => table.ajax.reload());
    let searchTimer;
    $('#input-search').on('input', function() { clearTimeout(searchTimer); searchTimer = setTimeout(() => table.ajax.reload(), 250); });
    $('#button-clear-search, #button-reset-filter').on('click', function() { $('#input-search').val(''); $('#filter-category').val('all').selectpicker('refresh'); $('#filter-status').val('all').selectpicker('refresh'); table.ajax.reload(); });
    table.on('draw', function() { $('#search-result-count').text(table.page.info().recordsDisplay); });

    $(document).on('change', '.btn-toggle-status', function() {
        const $toggle = $(this); $toggle.prop('disabled', true);
        $.post(`{{ url('/admin/purchasing/suppliers/toggle') }}/${$toggle.data('id')}`, { _token: '{{ csrf_token() }}' })
            .done(res => {
                const isActive = Boolean(res.is_active);
                const $cell = $toggle.closest('td');
                const $badge = $cell.find('.supplier-status-badge');
                $toggle.prop('checked', isActive).attr('title', isActive ? inactiveLabel : activeLabel);
                $badge.toggleClass('active', isActive).toggleClass('inactive', !isActive)
                    .html(`<i class="fas ${isActive ? 'fa-check-circle' : 'fa-minus-circle'}"></i>${isActive ? activeLabel : inactiveLabel}`);
                Swal.fire({ icon: 'success', title: @json(__('perfume.success_title')), text: res.success, timer: 1400, showConfirmButton: false });
            })
            .fail(() => { $toggle.prop('checked', !$toggle.prop('checked')); Swal.fire({ icon: 'error', title: @json(__('perfume.text_failed')), text: @json(__('perfume.text_supplier_delete_failed')) }); })
            .always(() => $toggle.prop('disabled', false));
    });
    $(document).on('click', '.btn-delete-supplier', function() {
        const id = $(this).data('id'), name = $(this).data('name');
        Swal.fire({ title: @json(__('perfume.text_supplier_delete')) + ` ${name}?`, text: @json(__('perfume.text_supplier_delete_confirm')), icon: 'warning', showCancelButton: true, confirmButtonText: @json(__('perfume.text_supplier_delete')), cancelButtonText: @json(__('perfume.button_cancel')), confirmButtonColor: '#dc2626' }).then(result => {
            if (!result.isConfirmed) return;
            $.ajax({ url: `{{ url('/admin/purchasing/suppliers/delete') }}/${id}`, type: 'DELETE', data: { _token: '{{ csrf_token() }}' }, success: res => { Swal.fire({ icon: 'success', title: @json(__('perfume.success_title')), text: res.success }).then(() => table.ajax.reload()); }, error: xhr => Swal.fire({ icon: 'error', title: @json(__('perfume.text_failed')), text: xhr.responseJSON?.error || @json(__('perfume.text_supplier_delete_failed')) }) });
        });
    });
});
</script>
@endpush
