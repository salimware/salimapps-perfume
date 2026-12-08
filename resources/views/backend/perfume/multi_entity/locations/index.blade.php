@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .locations-page { padding-top: 14px; padding-bottom: 24px; }
    .location-metrics { margin-left: -6px; margin-right: -6px; }
    .location-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .location-metric-card {
        position: relative; height: 100%; min-height: 108px; overflow: hidden;
        border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .location-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
    .location-metric-card::after { position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px; border-radius: 50%; background: currentColor; content: ""; opacity: .045; }
    .location-metric-card .card-body { position: relative; z-index: 1; display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .location-metric-card .metric-icon { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px; }
    .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
    .metric-icon.success { background: #ecfdf5; color: #059669; }
    .metric-icon.info { background: #eff6ff; color: #2563eb; }
    .metric-icon.warning { background: #fffbeb; color: #d97706; }
    .location-metric-card .metric-label { margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600; letter-spacing: .02em; line-height: 1.25; text-transform: uppercase; }
    .location-metric-card .metric-value { margin: 0; color: #0f172a; font-size: 20px; font-weight: 800; line-height: 1.15; white-space: nowrap; }
    .location-metric-card .metric-note { margin-top: 4px; color: #94a3b8; font-size: 11px; }
    .locations-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .locations-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; }
    .locations-toolbar .bootstrap-select > .dropdown-toggle {
        min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
        background: #fff; color: #1e293b; font-size: 13.5px;
    }
    .locations-toolbar .bootstrap-select > .dropdown-toggle:focus,
    .locations-toolbar .bootstrap-select.show > .dropdown-toggle { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .locations-toolbar .bootstrap-select .dropdown-menu { border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px rgba(15, 23, 42, .12); }
    .locations-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .locations-actions .btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;
        border-radius: 8px; font-size: 14px; font-weight: 600; line-height: 1.2;
        white-space: nowrap; box-shadow: 0 2px 6px rgba(15, 23, 42, .12);
    }
    .locations-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .18); }
    #table-locations thead th { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; color: #334155; font-size: 11.5px; text-transform: uppercase; white-space: nowrap; }
    #table-locations tbody td { padding: 10px 12px; border-color: #eef2f6; vertical-align: middle; }
    #table-locations tbody tr:hover { background: #f8fafc; }
    @media (max-width: 575.98px) {
        .locations-actions { width: 100%; justify-content: flex-start; margin-top: 8px; }
        .locations-actions .btn { flex: 1 1 auto; justify-content: center; }
        .location-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
        .location-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .location-metric-card .metric-value { font-size: 17px; }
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
              @if (!empty($breadcrumb['href']) && $breadcrumb['href'] !== '#')
                <li class="breadcrumb-item"><a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a></li>
              @else
                <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content locations-page fade-in-up">
    <p class="text-muted font-13 mb-3">{{ $subtitle }}</p>

    <div class="row location-metrics mb-2">
      <div class="col-sm-6 col-md-3"><div class="card location-metric-card text-primary"><div class="card-body"><div class="metric-icon primary"><i class="fa fa-building"></i></div><div><div class="metric-label">{{ __('perfume.metric_total_locations') }}</div><h4 class="metric-value" id="metric-total">{{ $metrics['total'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_locations') }}</div></div></div></div></div>
      <div class="col-sm-6 col-md-3"><div class="card location-metric-card text-info"><div class="card-body"><div class="metric-icon info"><i class="fa fa-warehouse"></i></div><div><div class="metric-label">{{ __('perfume.metric_warehouses') }}</div><h4 class="metric-value" id="metric-warehouses">{{ $metrics['warehouses'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_warehouse') }}</div></div></div></div></div>
      <div class="col-sm-6 col-md-3"><div class="card location-metric-card text-success"><div class="card-body"><div class="metric-icon success"><i class="fa fa-store"></i></div><div><div class="metric-label">{{ __('perfume.metric_outlets') }}</div><h4 class="metric-value" id="metric-outlets">{{ $metrics['outlets'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_outlet') }}</div></div></div></div></div>
      <div class="col-sm-6 col-md-3"><div class="card location-metric-card text-warning"><div class="card-body"><div class="metric-icon warning"><i class="fa fa-toggle-on"></i></div><div><div class="metric-label">{{ __('perfume.metric_active_locations') }}</div><h4 class="metric-value" id="metric-active">{{ $metrics['active'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_active') }}</div></div></div></div></div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
        <h5 class="card-title font-weight-bold mb-0">{{ $subtitle }}</h5>
        <div class="locations-actions">
          <a href="{{ route('locations.add') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_location_add') }}</a>
          <button type="button" id="button-delete" class="btn btn-danger"><i class="fa fa-trash"></i> {{ __('perfume.text_delete') }}</button>
        </div>
      </div>
      <div class="card-body">
        <div class="locations-toolbar mb-3">
          <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
            <div class="locations-toolbar-title"><i class="fa fa-sliders text-primary me-1"></i>{{ __('perfume.text_search') }}</div>
            <div class="d-flex align-items-center" style="gap: 10px;">
              <span class="small text-muted"><i class="fa fa-database me-1"></i><span id="search-result-count">0</span> {{ __('perfume.text_locations') }}</span>
              <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm"><i class="fa fa-rotate-left me-1"></i>{{ __('perfume.text_reset_filter') }}</button>
            </div>
          </div>
          <div class="row align-items-end">
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-lg-0">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_location_type') }}</label>
              <select id="input-type" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="all">{{ __('perfume.text_all') }}</option>
                <option value="warehouse">{{ __('perfume.text_warehouse') }}</option>
                <option value="outlet">{{ __('perfume.text_outlet') }}</option>
              </select>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-lg-0">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_status') }}</label>
              <select id="input-status" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="all">{{ __('perfume.text_all') }}</option>
                <option value="1">{{ __('perfume.text_active') }}</option>
                <option value="0">{{ __('perfume.text_inactive') }}</option>
              </select>
            </div>
            <div class="col-lg-6 col-md-4 col-sm-12">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" id="input-search" class="form-control" autocomplete="off" placeholder="{{ __('perfume.text_search_location_placeholder') }}">
                <button type="button" id="button-clear-search" class="btn btn-outline-secondary"><i class="fa fa-times"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table id="table-locations" class="table table-hover table-striped w-100">
            <thead>
              <tr>
                <th width="30" class="text-center"><input type="checkbox" id="check-all" class="form-check-input"></th>
                <th>{{ __('perfume.text_location') }}</th>
                <th>{{ __('perfume.text_type') }}</th>
                <th>{{ __('perfume.text_parent') }}</th>
                <th>{{ __('perfume.text_customer_segment') }}</th>
                <th>{{ __('perfume.text_city') }}</th>
                <th class="text-center">{{ __('perfume.text_tax_rate') }}</th>
                <th class="text-center">{{ __('perfume.text_status') }}</th>
                <th class="text-center">{{ __('perfume.text_action') }}</th>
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
<script type="text/javascript">
$(document).ready(function () {
  const token = $('meta[name="csrf-token"]').attr('content');

  // Inisialisasi semua select filter dengan bootstrap-select
  $('.locations-toolbar .selectpicker').selectpicker();

  const table = $('#table-locations').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[1, 'asc']],
    ajax: {
      url: "{{ route('locations.datatables') }}",
      type: 'GET',
      data: function (d) {
        d.type = $('#input-type').val();
        d.status = $('#input-status').val();
        d.search.value = $('#input-search').val();
      }
    },
    columns: [
      { data: 'primary_key', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<input type="checkbox" name="selected[]" class="form-check-input item-check" value="' + data + '">'; } },
      { data: 'name', className: 'align-middle',
        render: function (data, type, row) { return '<a href="' + row.edit_url + '" class="font-weight-bold text-primary text-decoration-none"><i class="fa fa-building me-1"></i>' + data + '</a><div class="small text-muted">' + row.code + '</div>'; } },
      { data: 'type_badge', orderable: false, className: 'align-middle' },
      { data: 'parent_name', className: 'align-middle' },
      { data: 'segment_name', className: 'align-middle' },
      { data: 'city', className: 'align-middle' },
      { data: 'tax_rate', className: 'text-center align-middle' },
      { data: 'is_active', className: 'text-center align-middle',
        render: function (data, type, row) {
          const cls = data ? 'btn-success' : 'btn-secondary';
          const icon = data ? 'fa-check' : 'fa-times';
          return '<button type="button" class="btn btn-xs ' + cls + ' btn-toggle-status" data-key="' + row.primary_key + '"><i class="fa ' + icon + ' me-1"></i> ' + (data ? '{{ __('perfume.text_active') }}' : '{{ __('perfume.text_inactive') }}') + '</button>';
        } },
      { data: 'edit_url', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<a href="' + data + '" class="btn btn-sm btn-outline-primary py-1 px-2"><i class="fa fa-pencil"></i> {{ __('perfume.text_edit') }}</a>'; } }
    ],
    language: {
      processing: '{{ __('perfume.text_loading') }}',
      emptyTable: '{{ __('perfume.text_locations_empty') }}',
      info: '{{ __('perfume.text_showing_range_generic') }}',
      zeroRecords: '{{ __('perfume.text_locations_no_match') }}',
      lengthMenu: '{{ __('perfume.text_show_menu_items') }}',
      paginate: { first: '{{ __('perfume.text_first') }}', previous: '&laquo;', next: '&raquo;', last: '{{ __('perfume.text_last') }}' }
    }
  });

  // Bootstrap-select menembak event 'changed.bs.select' pada select mentah
  $('#input-type, #input-status').on('changed.bs.select', function () { table.ajax.reload(); });
  let timer;
  $('#input-search').on('keyup input', function () {
    clearTimeout(timer);
    timer = setTimeout(() => table.ajax.reload(), 350);
  });
  $('#check-all').on('change', function () { $('.item-check').prop('checked', $(this).is(':checked')); });

  // Clear search button
  $('#button-clear-search').on('click', function () {
    $('#input-search').val('').trigger('focus');
    table.ajax.reload();
  });

  // Reset filter button
  $('#button-reset-filter').on('click', function () {
    $('#input-type').val('all').selectpicker('refresh');
    $('#input-status').val('all').selectpicker('refresh');
    $('#input-search').val('');
    table.ajax.reload();
  });

  $(document).on('click', '.btn-toggle-status', function () {
    const btn = $(this);
    btn.prop('disabled', true);
    $.post("{{ route('locations.toggle.status') }}", { _token: token, primary_key: btn.data('key') })
      .done(function (res) {
        if (res.success) { table.ajax.reload(null, false); refreshMetrics(); }
        else { swal('{{ __('perfume.text_failed') }}', res.error || '{{ __('perfume.text_general_error') }}', 'error'); }
      })
      .fail(function () { swal('{{ __('perfume.text_error') }}', '{{ __('perfume.text_failed_server') }}', 'error'); })
      .always(function () { btn.prop('disabled', false); });
  });

  $('#button-delete').on('click', function () {
    const selected = $('.item-check:checked').map(function () { return $(this).val(); }).get();
    if (!selected.length) { swal('{{ __('perfume.text_notification') }}', '{{ __('perfume.text_select_location_to_delete') }}', 'info'); return; }

    swal({ title: '{{ __('perfume.text_delete_location_confirm') }}', text: '{{ __('perfume.text_delete_location_confirm_desc') }}', type: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: '{{ __('perfume.text_yes_delete') }}', cancelButtonText: '{{ __('perfume.text_cancel') }}' })
      .then(function (result) {
        if (!result.value) return;
        $.post("{{ route('locations.delete') }}", { _token: token, selected: selected })
          .done(function (res) {
            if (res.success) { swal('{{ __('perfume.text_success') }}', res.success, 'success'); table.ajax.reload(null, false); refreshMetrics(); }
            else { swal('{{ __('perfume.text_failed') }}', res.error || '{{ __('perfume.text_general_error') }}', 'error'); }
          })
          .fail(function () { swal('{{ __('perfume.text_error') }}', '{{ __('perfume.text_failed_to_delete') }}', 'error'); });
      });
  });

  function refreshMetrics() {
    $.get("{{ route('locations.metrics') }}", function (data) {
      $('#metric-total').text(data.total);
      $('#metric-warehouses').text(data.warehouses);
      $('#metric-outlets').text(data.outlets);
      $('#metric-active').text(data.active);
    });
  }
});
</script>
@endpush
