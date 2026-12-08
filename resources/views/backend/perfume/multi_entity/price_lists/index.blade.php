@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .price-lists-page { padding-top: 14px; padding-bottom: 24px; }
    .pricelist-metrics { margin-left: -6px; margin-right: -6px; }
    .pricelist-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
    .pricelist-metric-card {
        position: relative; height: 100%; min-height: 108px; overflow: hidden;
        border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .pricelist-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
    .pricelist-metric-card::after { position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px; border-radius: 50%; background: currentColor; content: ""; opacity: .045; }
    .pricelist-metric-card .card-body { position: relative; z-index: 1; display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .pricelist-metric-card .metric-icon { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px; }
    .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
    .metric-icon.success { background: #ecfdf5; color: #059669; }
    .metric-icon.info { background: #eff6ff; color: #2563eb; }
    .metric-icon.warning { background: #fffbeb; color: #d97706; }
    .pricelist-metric-card .metric-label { margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600; letter-spacing: .02em; line-height: 1.25; text-transform: uppercase; }
    .pricelist-metric-card .metric-value { margin: 0; color: #0f172a; font-size: 20px; font-weight: 800; line-height: 1.15; white-space: nowrap; }
    .pricelist-metric-card .metric-note { margin-top: 4px; color: #94a3b8; font-size: 11px; }
    .pricelists-toolbar { padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .pricelists-toolbar-title { color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; }
    .pricelists-toolbar .bootstrap-select > .dropdown-toggle {
        min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
        background: #fff; color: #1e293b; font-size: 13.5px;
    }
    .pricelists-toolbar .bootstrap-select > .dropdown-toggle:focus,
    .pricelists-toolbar .bootstrap-select.show > .dropdown-toggle { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .pricelists-toolbar .bootstrap-select .dropdown-menu { border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px rgba(15, 23, 42, .12); }
    .pricelists-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .pricelists-actions .btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;
        border-radius: 8px; font-size: 14px; font-weight: 600; line-height: 1.2;
        white-space: nowrap; box-shadow: 0 2px 6px rgba(15, 23, 42, .12);
    }
    .pricelists-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .18); }
    #table-price-lists thead th { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; color: #334155; font-size: 11.5px; text-transform: uppercase; white-space: nowrap; }
    #table-price-lists tbody td { padding: 10px 12px; border-color: #eef2f6; vertical-align: middle; }
    #table-price-lists tbody tr:hover { background: #f8fafc; }
    @media (max-width: 575.98px) {
        .pricelists-actions { width: 100%; justify-content: flex-start; margin-top: 8px; }
        .pricelists-actions .btn { flex: 1 1 auto; justify-content: center; }
        .pricelist-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
        .pricelist-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .pricelist-metric-card .metric-value { font-size: 17px; }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card"><div class="card-body">
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        @foreach ($breadcrumbs as $breadcrumb)
          @if (!empty($breadcrumb['href']) && $breadcrumb['href'] !== '#')
            <li class="breadcrumb-item"><a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a></li>
          @else
            <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
          @endif
        @endforeach
      </ol></nav>
    </div></div>
  </div>

  <div class="page-content pricelists-page fade-in-up">
    <p class="text-muted font-13 mb-3">{{ $subtitle }}</p>

    <div class="row pricelist-metrics mb-2">
      <div class="col-sm-6 col-md-3"><div class="card pricelist-metric-card text-primary"><div class="card-body"><div class="metric-icon primary"><i class="fa fa-list"></i></div><div><div class="metric-label">{{ __('perfume.metric_total_price_lists') }}</div><h4 class="metric-value" id="metric-total">{{ $metrics['total'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_price_lists') }}</div></div></div></div></div>
      <div class="col-sm-6 col-md-3"><div class="card pricelist-metric-card text-success"><div class="card-body"><div class="metric-icon success"><i class="fa fa-check-circle"></i></div><div><div class="metric-label">{{ __('perfume.metric_active_price_lists') }}</div><h4 class="metric-value" id="metric-active">{{ $metrics['active'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_active') }}</div></div></div></div></div>
      <div class="col-sm-6 col-md-3"><div class="card pricelist-metric-card text-info"><div class="card-body"><div class="metric-icon info"><i class="fa fa-tags"></i></div><div><div class="metric-label">{{ __('perfume.metric_price_items') }}</div><h4 class="metric-value" id="metric-items">{{ $metrics['items'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_items') }}</div></div></div></div></div>
      <div class="col-sm-6 col-md-3"><div class="card pricelist-metric-card text-warning"><div class="card-body"><div class="metric-icon warning"><i class="fa fa-users"></i></div><div><div class="metric-label">{{ __('perfume.metric_segments_with_price') }}</div><h4 class="metric-value" id="metric-segments">{{ $metrics['segments'] ?? 0 }}</h4><div class="metric-note">{{ __('perfume.text_customer_segments') }}</div></div></div></div></div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
        <h5 class="card-title font-weight-bold mb-0">{{ $subtitle }}</h5>
        <div class="pricelists-actions">
          <a href="{{ route('price-lists.add') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_price_list_add') }}</a>
          <button type="button" id="button-delete" class="btn btn-danger"><i class="fa fa-trash"></i> {{ __('perfume.text_delete') }}</button>
        </div>
      </div>
      <div class="card-body">
        <div class="pricelists-toolbar mb-3">
          <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
            <div class="pricelists-toolbar-title"><i class="fa fa-sliders text-primary me-1"></i>{{ __('perfume.text_search') }}</div>
            <div class="d-flex align-items-center" style="gap: 10px;">
              <span class="small text-muted"><i class="fa fa-database me-1"></i><span id="search-result-count">0</span> {{ __('perfume.text_price_lists') }}</span>
              <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm"><i class="fa fa-rotate-left me-1"></i>{{ __('perfume.text_reset_filter') }}</button>
            </div>
          </div>
          <div class="row align-items-end">
            <div class="col-lg-4 col-md-5 col-sm-12 mb-2 mb-lg-0">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_customer_segment') }}</label>
              <select id="input-segment" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="">{{ __('perfume.text_all') }}</option>
                @foreach (\App\Models\CustomerSegment::query()->orderBy('sort_order')->get() as $segment)
                  <option value="{{ $segment->id }}">{{ $segment->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-lg-8 col-md-7 col-sm-12">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" id="input-search" class="form-control" placeholder="{{ __('perfume.text_search_price_list_placeholder') }}" autocomplete="off">
                <button type="button" id="button-clear-search" class="btn btn-outline-secondary"><i class="fa fa-times"></i></button>
              </div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table id="table-price-lists" class="table table-hover table-striped w-100">
            <thead><tr>
              <th width="30" class="text-center"><input type="checkbox" id="check-all" class="form-check-input"></th>
              <th>{{ __('perfume.text_code') }}</th><th>{{ __('perfume.text_name') }}</th><th>{{ __('perfume.text_customer_segment') }}</th><th>{{ __('perfume.text_location') }}</th>
              <th class="text-center">{{ __('perfume.text_items') }}</th><th class="text-center">{{ __('perfume.text_effective') }}</th>
              <th class="text-center">{{ __('perfume.text_status') }}</th><th class="text-center">{{ __('perfume.text_action') }}</th>
            </tr></thead>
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

  // Inisialisasi select filter dengan bootstrap-select
  $('.pricelists-toolbar .selectpicker').selectpicker();

  const table = $('#table-price-lists').DataTable({
    processing: true, serverSide: true, responsive: true, autoWidth: false, order: [[1, 'asc']],
    ajax: {
      url: "{{ route('price-lists.datatables') }}", type: 'GET',
      data: function (d) { d.segment_id = $('#input-segment').val(); d.search.value = $('#input-search').val(); }
    },
    columns: [
      { data: 'primary_key', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<input type="checkbox" class="form-check-input item-check" value="' + data + '">'; } },
      { data: 'code', className: 'align-middle' },
      { data: 'name', className: 'align-middle',
        render: function (data, type, row) { return '<a href="' + row.edit_url + '" class="font-weight-bold text-primary text-decoration-none">' + data + '</a>'; } },
      { data: 'segment_name', className: 'align-middle' },
      { data: 'location_name', className: 'align-middle' },
      { data: 'items_count', className: 'text-center align-middle' },
      { data: 'valid_from', orderable: false, className: 'text-center align-middle',
        render: function (data, type, row) { return data + ' s/d ' + row.valid_to; } },
      { data: 'is_active', className: 'text-center align-middle',
        render: function (data, type, row) {
          const cls = data ? 'btn-success' : 'btn-secondary';
          return '<button type="button" class="btn btn-xs ' + cls + ' btn-toggle-status" data-key="' + row.primary_key + '">' + (data ? '{{ __('perfume.text_active') }}' : '{{ __('perfume.text_inactive') }}') + '</button>';
        } },
      { data: 'edit_url', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<a href="' + data + '" class="btn btn-sm btn-outline-primary py-1 px-2"><i class="fa fa-pencil"></i> {{ __('perfume.text_edit') }}</a>'; } }
    ],
    language: {
      processing: '{{ __('perfume.text_loading') }}', emptyTable: '{{ __('perfume.text_price_lists_empty') }}',
      info: '{{ __('perfume.text_showing_range_generic') }}', zeroRecords: '{{ __('perfume.text_price_lists_no_match') }}',
      lengthMenu: '{{ __('perfume.text_show_menu_items') }}', paginate: { first: '{{ __('perfume.text_first') }}', previous: '&laquo;', next: '&raquo;', last: '{{ __('perfume.text_last') }}' }
    }
  });

  // Bootstrap-select menembak event 'changed.bs.select'
  $('#input-segment').on('changed.bs.select', function () { table.ajax.reload(); });
  let timer;
  $('#input-search').on('keyup input', function () { clearTimeout(timer); timer = setTimeout(() => table.ajax.reload(), 350); });
  $('#check-all').on('change', function () { $('.item-check').prop('checked', $(this).is(':checked')); });

  // Clear search button
  $('#button-clear-search').on('click', function () {
    $('#input-search').val('').trigger('focus');
    table.ajax.reload();
  });

  // Reset filter button
  $('#button-reset-filter').on('click', function () {
    $('#input-segment').val('').selectpicker('refresh');
    $('#input-search').val('');
    table.ajax.reload();
  });

  $(document).on('click', '.btn-toggle-status', function () {
    const btn = $(this);
    btn.prop('disabled', true);
    $.post("{{ route('price-lists.toggle.status') }}", { _token: token, primary_key: btn.data('key') })
      .done(function (res) {
        if (res.success) { table.ajax.reload(null, false); refreshMetrics(); }
        else swal('{{ __('perfume.text_failed') }}', res.error || '{{ __('perfume.text_general_error') }}', 'error');
      })
      .fail(function () { swal('{{ __('perfume.text_error') }}', '{{ __('perfume.text_failed_server') }}', 'error'); })
      .always(function () { btn.prop('disabled', false); });
  });

  $('#button-delete').on('click', function () {
    const selected = $('.item-check:checked').map(function () { return $(this).val(); }).get();
    if (!selected.length) { swal('{{ __('perfume.text_notification') }}', '{{ __('perfume.text_select_price_list_to_delete') }}', 'info'); return; }
    swal({ title: '{{ __('perfume.text_delete_price_list_confirm') }}', text: '{{ __('perfume.text_delete_price_list_note') }}', type: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: '{{ __('perfume.text_yes_delete') }}', cancelButtonText: '{{ __('perfume.text_cancel') }}' })
      .then(function (result) {
        if (!result.value) return;
        $.post("{{ route('price-lists.delete') }}", { _token: token, selected: selected })
          .done(function (res) {
            if (res.success) { swal('{{ __('perfume.text_success') }}', res.success, 'success'); table.ajax.reload(null, false); refreshMetrics(); }
            else swal('{{ __('perfume.text_failed') }}', res.error || '{{ __('perfume.text_general_error') }}', 'error');
          })
          .fail(function () { swal('{{ __('perfume.text_error') }}', '{{ __('perfume.text_failed_to_delete') }}', 'error'); });
      });
  });

  function refreshMetrics() {
    $.get("{{ route('price-lists.metrics') }}", function (data) {
      $('#metric-total').text(data.total);
      $('#metric-active').text(data.active);
      $('#metric-items').text(data.items);
      $('#metric-segments').text(data.segments);
    });
  }
});
</script>
@endpush
