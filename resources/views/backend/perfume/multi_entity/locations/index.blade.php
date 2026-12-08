@extends('backend.common.main')

@section('title', $title)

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

  <div class="page-content fade-in-up">
    <div class="row mb-3">
      <div class="col-lg-3 col-md-6 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0"><div class="ibox-body">
          <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2>
          <div>{{ __('perfume.metric_total_locations') }}</div>
          <i class="fa fa-building widget-stat-icon"></i>
        </div></div>
      </div>
      <div class="col-lg-3 col-md-6 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0"><div class="ibox-body">
          <h2 class="m-b-5 font-strong" id="metric-warehouses">{{ $metrics['warehouses'] ?? 0 }}</h2>
          <div>{{ __('perfume.metric_warehouses') }}</div>
          <i class="fa fa-warehouse widget-stat-icon"></i>
        </div></div>
      </div>
      <div class="col-lg-3 col-md-6 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0"><div class="ibox-body">
          <h2 class="m-b-5 font-strong" id="metric-outlets">{{ $metrics['outlets'] ?? 0 }}</h2>
          <div>{{ __('perfume.metric_outlets') }}</div>
          <i class="fa fa-store widget-stat-icon"></i>
        </div></div>
      </div>
      <div class="col-lg-3 col-md-6 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0"><div class="ibox-body">
          <h2 class="m-b-5 font-strong" id="metric-active">{{ $metrics['active'] ?? 0 }}</h2>
          <div>{{ __('perfume.metric_active_locations') }}</div>
          <i class="fa fa-toggle-on widget-stat-icon"></i>
        </div></div>
      </div>
    </div>

    <div class="ibox">
      <div class="ibox-head">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ibox-tools">
          <a href="{{ route('locations.add') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_location_add') }}</a>
          <button type="button" id="button-delete" class="btn btn-danger"><i class="fa fa-trash"></i> {{ __('perfume.text_delete') }}</button>
        </div>
      </div>
      <div class="ibox-body">
        <div class="filter-toolbar mb-3 p-3 rounded bg-light border">
          <div class="row align-items-end">
            <div class="col-lg-3 col-md-4 mb-2 mb-md-0">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_location_type') }}</label>
              <select id="input-type" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="all">{{ __('perfume.text_all') }}</option>
                <option value="warehouse">{{ __('perfume.text_warehouse') }}</option>
                <option value="outlet">{{ __('perfume.text_outlet') }}</option>
              </select>
            </div>
            <div class="col-lg-3 col-md-4 mb-2 mb-md-0">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_status') }}</label>
              <select id="input-status" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="all">{{ __('perfume.text_all') }}</option>
                <option value="1">{{ __('perfume.text_active') }}</option>
                <option value="0">{{ __('perfume.text_inactive') }}</option>
              </select>
            </div>
            <div class="col-lg-6 col-md-4">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
              <input type="text" id="input-search" class="form-control" placeholder="{{ __('perfume.text_search_location_placeholder') }}" autocomplete="off">
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table id="table-locations" class="table table-striped table-bordered table-hover w-100">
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
  $('.filter-toolbar .selectpicker').selectpicker();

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
