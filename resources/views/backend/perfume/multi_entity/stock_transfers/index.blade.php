@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  /* Toolbar filter transfer stok: gaya select & periode mengikuti template
     halaman Penjualan Internal (selectpicker, badge periode, datetimepicker). */
  .stock-transfer-toolbar {
    background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;
  }
  .stock-transfer-toolbar-title {
    color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase;
  }
  #transfer-selected-period-info {
    display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px;
    border: 1px solid #c7d2fe; border-radius: 999px; background: #eef2ff;
    color: #4338ca; font-size: 11.5px; font-weight: 700; white-space: nowrap;
  }
  .stock-transfer-toolbar .bootstrap-select > .dropdown-toggle {
    min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1;
    border-radius: 6px; background: #fff; color: #1e293b; font-size: 13.5px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .stock-transfer-toolbar .bootstrap-select > .dropdown-toggle:focus,
  .stock-transfer-toolbar .bootstrap-select.show > .dropdown-toggle {
    border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    outline: none !important;
  }
  .stock-transfer-toolbar .bootstrap-select .dropdown-menu {
    z-index: 1060; border: 1px solid #e2e8f0; border-radius: 8px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 13px;
  }
  .stock-transfer-toolbar .bootstrap-select .dropdown-menu li a.dropdown-item { padding: 7px 12px; }
  .stock-transfer-toolbar .bootstrap-select .dropdown-menu li.selected a { background: #eef2ff; color: #4338ca; }
  .stock-transfer-search .input-group-text {
    background: #fff; border-color: #cbd5e1; border-right: 0; border-radius: 6px 0 0 6px; color: #64748b;
  }
  .stock-transfer-search .form-control { min-height: 38px; border-color: #cbd5e1; font-size: 13.5px; }
  .stock-transfer-search .input-group:focus-within { border-radius: 6px; box-shadow: none; }
  .stock-transfer-search .input-group:focus-within .input-group-text,
  .stock-transfer-search .input-group:focus-within .form-control { border-color: #6366f1; }
  .stock-transfer-toolbar .row > [class*="col-"] > label { display: block; min-height: 18px; line-height: 18px; }
  .stock-transfer-toolbar .stock-transfer-search,
  .stock-transfer-toolbar .stock-transfer-search .input-group { height: 38px; }
  .stock-transfer-date-filter .input-group-text {
    min-width: 38px; justify-content: center; border-color: #cbd5e1; background: #fff; color: #64748b;
  }
  .stock-transfer-date-filter .input-group-text {
    min-width: 38px; justify-content: center; border-color: #cbd5e1; background: #fff; color: #64748b;
  }
  .stock-transfer-date-filter .form-control { min-height: 38px; border-color: #cbd5e1; font-size: 13.5px; }
  .stock-transfer-date-filter .input-group:focus-within { border-radius: 6px; box-shadow: none; }
  .stock-transfer-date-filter .input-group:focus-within .input-group-text,
  .stock-transfer-date-filter .input-group:focus-within .form-control { border-color: #6366f1; }
  .bootstrap-datetimepicker-widget { z-index: 1060 !important; }

  /* Kartu metrik transfer stok mengikuti template Penjualan Internal. */
  .stock-transfer-metrics { margin-left: -6px; margin-right: -6px; }
  .stock-transfer-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
  .stock-transfer-metric-card {
    position: relative; height: 100%; min-height: 96px; margin: 0; overflow: hidden;
    border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .stock-transfer-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
  .stock-transfer-metric-card::after {
    position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px;
    border-radius: 50%; background: currentColor; content: ""; opacity: .045;
  }
  .stock-transfer-metric-card .card-body {
    position: relative; z-index: 1; display: flex; align-items: center;
    min-height: 96px; padding: 17px 16px;
  }
  .stock-transfer-metric-card .metric-icon {
    display: inline-flex; align-items: center; justify-content: center;
    flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px;
    border-radius: 12px; font-size: 20px;
  }
  .stock-transfer-metric-card .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
  .stock-transfer-metric-card .metric-icon.success { background: #ecfdf5; color: #059669; }
  .stock-transfer-metric-card .metric-icon.warning { background: #fffbeb; color: #d97706; }
  .stock-transfer-metric-card .metric-icon.info { background: #eff6ff; color: #0284c7; }
  .stock-transfer-metric-card .metric-label {
    margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600;
    letter-spacing: .02em; line-height: 1.25; white-space: nowrap;
  }
  .stock-transfer-metric-card .metric-value {
    margin: 0; color: #0f172a; font-size: 20px; font-weight: 800; line-height: 1.15; white-space: nowrap;
  }
  @media (max-width: 575.98px) {
    .stock-transfer-metric-card .card-body { min-height: 84px; padding: 14px 12px; }
    .stock-transfer-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
    .stock-transfer-metric-card .metric-value { font-size: 17px; }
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

  <div class="page-content fade-in-up">
    <div class="row stock-transfer-metrics mb-2">
      <div class="col-sm-6 col-md">
        <div class="card stock-transfer-metric-card text-primary">
          <div class="card-body">
            <div class="metric-icon primary"><i class="fas fa-truck"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_transfers') }}</div>
              <h4 class="metric-value" id="metric-total">{{ $metrics['total'] ?? 0 }}</h4>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md">
        <div class="card stock-transfer-metric-card text-warning">
          <div class="card-body">
            <div class="metric-icon warning"><i class="fas fa-shipping-fast"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_in_transit') }}</div>
              <h4 class="metric-value" id="metric-in-transit">{{ $metrics['in_transit'] ?? 0 }}</h4>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md">
        <div class="card stock-transfer-metric-card text-success">
          <div class="card-body">
            <div class="metric-icon success"><i class="fas fa-check-circle"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_received_transfers') }}</div>
              <h4 class="metric-value" id="metric-received">{{ $metrics['received'] ?? 0 }}</h4>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md">
        <div class="card stock-transfer-metric-card text-info">
          <div class="card-body">
            <div class="metric-icon info"><i class="fas fa-hourglass-half"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_pending_transfers') }}</div>
              <h4 class="metric-value" id="metric-pending">{{ $metrics['draft'] ?? 0 }}</h4>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="alert alert-info">
      <i class="fa fa-info-circle"></i>
      {{ !empty($isOutletUser) ? __('perfume.text_flow_guide_transfers_outlet') : __('perfume.text_flow_guide_transfers_warehouse') }}
    </div>

    <div class="ibox">
      <div class="ibox-head">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ibox-tools">
          <a href="{{ route('stock-transfers.add') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ !empty($isOutletUser) ? __('perfume.text_stock_transfer_request') : __('perfume.text_stock_transfer_add') }}</a>
        </div>
      </div>
      <div class="ibox-body">
        <div class="filter-toolbar stock-transfer-toolbar mb-3">
          <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
            <div class="stock-transfer-toolbar-title">
              <i class="fas fa-sliders text-primary me-1"></i> {{ __('perfume.text_filter') }}
            </div>
            <div class="d-flex align-items-center" style="gap: 10px;">
              <span id="transfer-selected-period-info"><i class="fas fa-calendar-day"></i><span></span></span>
              <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
              </button>
            </div>
          </div>
          <div class="row align-items-end mb-1">
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2">
              <label for="filter-date-range" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_period') }}</label>
              <select id="filter-date-range" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="all" selected>{{ __('perfume.text_all_period') }}</option>
                <option value="today">{{ __('perfume.text_today') }}</option>
                <option value="week">{{ __('perfume.text_last_week') }}</option>
                <option value="month">{{ __('perfume.text_last_month') }}</option>
                <option value="custom">{{ __('perfume.text_custom_date') }}</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2 is-custom-date-field d-none">
              <label for="input-start-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_start_date') }}</label>
              <div class="input-group stock-transfer-date-filter" id="dtp-start-date" data-target-input="nearest">
                <input type="text" id="input-start-date" class="form-control datetimepicker-input" data-target="#dtp-start-date" placeholder="YYYY-MM-DD" autocomplete="off">
                <div class="input-group-text cursor-pointer" data-target="#dtp-start-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
              </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2 is-custom-date-field d-none">
              <label for="input-end-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_end_date') }}</label>
              <div class="input-group stock-transfer-date-filter" id="dtp-end-date" data-target-input="nearest">
                <input type="text" id="input-end-date" class="form-control datetimepicker-input" data-target="#dtp-end-date" placeholder="YYYY-MM-DD" autocomplete="off">
                <div class="input-group-text cursor-pointer" data-target="#dtp-end-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
              </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_status') }}</label>
              <select id="input-status" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="all">{{ __('perfume.text_all') }}</option>
                <option value="draft">{{ __('perfume.text_stock_transfer_status_draft') }}</option>
                <option value="submitted">{{ __('perfume.text_stock_transfer_status_submitted') }}</option>
                <option value="approved">{{ __('perfume.text_stock_transfer_status_approved') }}</option>
                <option value="in_transit">{{ __('perfume.text_stock_transfer_status_in_transit') }}</option>
                <option value="received">{{ __('perfume.text_stock_transfer_status_received') }}</option>
                <option value="cancelled">{{ __('perfume.text_stock_transfer_status_cancelled') }}</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_transfer_origin') }}</label>
              <select id="input-origin" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="">{{ __('perfume.text_all') }}</option>
                <option value="outlet_request">{{ __('perfume.text_transfer_origin_outlet_request') }}</option>
                <option value="internal_sale">{{ __('perfume.text_transfer_origin_internal_sale') }}</option>
                <option value="warehouse">{{ __('perfume.text_transfer_origin_warehouse') }}</option>
                <option value="location">{{ __('perfume.text_transfer_origin_location') }}</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_outlet_destination') }}</label>
              <select id="input-outlet" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="">{{ __('perfume.text_all') }}</option>
                @foreach ($outlets as $outlet)
                  <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4 col-md-6 mb-2">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
              <div class="stock-transfer-search">
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-search"></i></span>
                  <input type="text" id="input-search" class="form-control" placeholder="{{ __('perfume.text_search_transfer_placeholder') }}" autocomplete="off">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table id="table-transfers" class="table table-striped table-bordered table-hover w-100">
            <thead><tr>
              <th>{{ __('perfume.text_transfer_no') }}</th><th>{{ __('perfume.text_date') }}</th><th>{{ __('perfume.text_stock_transfer_from') }}</th><th>{{ __('perfume.text_stock_transfer_to') }}</th><th class="text-center">{{ __('perfume.text_transfer_origin') }}</th>
              <th>{{ __('perfume.text_internal_sales_ref') }}</th><th class="text-end">{{ __('perfume.text_value') }}</th>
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
  const table = $('#table-transfers').DataTable({
    processing: true, serverSide: true, responsive: true, autoWidth: false, order: [[1, 'desc']],
    ajax: {
      url: "{{ route('stock-transfers.datatables') }}", type: 'GET',
      data: function (d) { d.status = $('#input-status').val(); d.origin = $('#input-origin').val(); d.outlet_id = $('#input-outlet').val(); d.start_date = $('#input-start-date').val(); d.end_date = $('#input-end-date').val(); d.search.value = $('#input-search').val(); }
    },
    columns: [
      { data: 'transfer_no', className: 'align-middle',
        render: function (data, type, row) { return '<a href="' + row.show_url + '" class="font-weight-bold text-primary text-decoration-none">' + data + '</a>'; } },
      { data: 'request_date', className: 'align-middle' },
      { data: 'from_location', className: 'align-middle' },
      { data: 'to_location', className: 'align-middle' },
      { data: 'origin_badge', orderable: false, searchable: false, className: 'text-center align-middle' },
      { data: 'internal_sale', className: 'align-middle',
        render: function (data, type, row) { return row.internal_sale_url ? '<a href="' + row.internal_sale_url + '">' + data + '</a>' : data; } },
      { data: 'total_value', className: 'text-end align-middle' },
      { data: 'status_badge', orderable: false, className: 'text-center align-middle' },
      { data: 'show_url', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<a href="' + data + '" class="btn btn-sm btn-outline-primary py-1 px-2"><i class="fa fa-eye"></i> {{ __('perfume.text_detail') }}</a>'; } }
    ],
    language: {
      processing: '{{ __('perfume.text_loading') }}', emptyTable: '{{ __('perfume.text_stock_transfers_empty') }}',
      info: '{{ __('perfume.text_showing_range_generic') }}', zeroRecords: '{{ __('perfume.text_stock_transfers_no_match') }}',
      lengthMenu: '{{ __('perfume.text_show_menu_items') }}', paginate: { first: '{{ __('perfume.text_first') }}', previous: '&laquo;', next: '&raquo;', last: '{{ __('perfume.text_last') }}' }
    }
  });

  // Inisialisasi semua select filter dengan bootstrap-select (gaya template).
  $('#filter-date-range').selectpicker();
  $('#input-status, #input-origin, #input-outlet').selectpicker();

  const datePickerIcons = {
    time: 'fa fa-clock', date: 'fa fa-calendar', up: 'fa fa-chevron-up', down: 'fa fa-chevron-down',
    previous: 'fa fa-chevron-left', next: 'fa fa-chevron-right', today: 'fa fa-calendar-check',
    clear: 'fa fa-trash', close: 'fa fa-times'
  };

  $('#dtp-start-date, #dtp-end-date').datetimepicker({
    format: 'YYYY-MM-DD', allowInputToggle: true, icons: datePickerIcons,
    buttons: { showToday: true, showClear: true, showClose: true }
  }).on('change.datetimepicker', function () {
    if ($('#filter-date-range').val() === 'custom') {
      table.ajax.reload();
      refreshMetrics();
    }
  });

  function updateSelectedPeriod(range) {
    const today = moment().startOf('day');
    let label = '';
    if (range === 'week') {
      label = today.clone().subtract(6, 'days').format('DD/MM/YYYY') + ' s/d ' + today.format('DD/MM/YYYY');
    } else if (range === 'month') {
      label = today.clone().subtract(1, 'month').format('DD/MM/YYYY') + ' s/d ' + today.format('DD/MM/YYYY');
    } else if (range === 'custom') {
      const start = moment($('#input-start-date').val(), 'YYYY-MM-DD', true);
      const end = moment($('#input-end-date').val(), 'YYYY-MM-DD', true);
      label = start.isValid() && end.isValid()
        ? start.format('DD/MM/YYYY') + ' s/d ' + end.format('DD/MM/YYYY')
        : @json(__('perfume.text_custom_date'));
    } else if (range === 'today') {
      label = today.format('DD/MM/YYYY');
    }
    let prefix = @json(__('perfume.text_all_period'));
    if (range === 'today') prefix = @json(__('perfume.text_today'));
    if (range === 'week') prefix = @json(__('perfume.text_last_week'));
    if (range === 'month') prefix = @json(__('perfume.text_last_month'));
    if (range === 'custom') prefix = @json(__('perfume.text_custom_date'));
    $('#transfer-selected-period-info > span').text(@json(__('perfume.text_period')) + ': ' + prefix + (label ? ' (' + label + ')' : ''));
  }

  function applyDateRange(range, reload = true) {
    const end = moment().startOf('day');
    let start = end.clone();
    if (range === 'week') {
      start = end.clone().subtract(6, 'days');
    } else if (range === 'month') {
      start = end.clone().subtract(1, 'month');
    }
    if (range === 'custom') {
      $('.is-custom-date-field').removeClass('d-none');
    } else {
      $('.is-custom-date-field').addClass('d-none');
      if (range === 'all') {
        $('#input-start-date').val('');
        $('#input-end-date').val('');
      } else {
        $('#dtp-start-date').datetimepicker('date', start);
        $('#dtp-end-date').datetimepicker('date', end);
      }
    }
    updateSelectedPeriod(range);
    if (reload) {
      table.ajax.reload();
      refreshMetrics();
    }
  }

  applyDateRange($('#filter-date-range').val(), false);
  refreshMetrics();

  $('#filter-date-range').on('changed.bs.select', function () {
    applyDateRange($(this).val());
  });

  $('#input-status, #input-origin, #input-outlet').on('changed.bs.select', () => table.ajax.reload());
  let timer;
  $('#input-search').on('keyup input', function () { clearTimeout(timer); timer = setTimeout(() => table.ajax.reload(), 350); });

  $('#button-reset-filter').on('click', function () {
    $('#input-search').val('');
    $('#input-status').selectpicker('val', 'all');
    $('#input-origin').selectpicker('val', '');
    $('#input-outlet').selectpicker('val', '');
    $('#filter-date-range').selectpicker('val', 'all');
    applyDateRange('all');
  });

  function refreshMetrics() {
    $.get("{{ route('stock-transfers.metrics') }}", {
      start_date: $('#input-start-date').val(),
      end_date: $('#input-end-date').val()
    }, function (data) {
      $('#metric-total').text(data.total ?? 0);
      $('#metric-in-transit').text(data.in_transit ?? 0);
      $('#metric-received').text(data.received ?? 0);
      $('#metric-pending').text(data.draft ?? 0);
    });
  }
});
</script>
@endpush
