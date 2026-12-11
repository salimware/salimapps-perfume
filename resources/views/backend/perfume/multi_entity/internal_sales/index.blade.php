@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .internal-sales-page { padding-top: 14px; padding-bottom: 24px; }
  .internal-sales-metrics { margin-left: -6px; margin-right: -6px; }
  .internal-sales-metrics > [class*="col-"] { padding-left: 6px; padding-right: 6px; margin-bottom: 12px; }
  .internal-sale-metric-card {
    position: relative; height: 100%; min-height: 108px; margin: 0; overflow: hidden;
    border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .internal-sale-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
  .internal-sale-metric-card::after {
    position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px;
    border-radius: 50%; background: currentColor; content: ""; opacity: .045;
  }
  .internal-sale-metric-card .card-body {
    position: relative; z-index: 1; display: flex; align-items: center;
    min-height: 108px; padding: 17px 16px;
  }
  .internal-sale-metric-card .metric-icon {
    display: inline-flex; align-items: center; justify-content: center;
    flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px;
    border-radius: 12px; font-size: 20px;
  }
  .internal-sale-metric-card .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
  .internal-sale-metric-card .metric-icon.success { background: #ecfdf5; color: #059669; }
  .internal-sale-metric-card .metric-icon.warning { background: #fffbeb; color: #d97706; }
  .internal-sale-metric-card .metric-icon.danger { background: #fef2f2; color: #dc2626; }
  .internal-sale-metric-card .metric-icon.info { background: #eff6ff; color: #0284c7; }
  .internal-sale-metric-card .metric-label {
    margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600;
    letter-spacing: .02em; line-height: 1.25; text-transform: uppercase;
  }
  .internal-sale-metric-card .metric-value {
    margin: 0; color: #0f172a; font-size: 20px; font-weight: 800; line-height: 1.15; white-space: nowrap;
  }
  .internal-sale-metric-card .metric-value.currency { font-size: 17px; }
  .internal-sale-metric-card .metric-note { margin-top: 4px; color: #94a3b8; font-size: 11px; line-height: 1.2; }
  @media (max-width: 575.98px) {
    .internal-sale-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
    .internal-sale-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
    .internal-sale-metric-card .metric-value { font-size: 17px; }
    .internal-sale-metric-card .metric-value.currency { font-size: 14px; }
  }
  .internal-sales-toolbar {
    background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;
  }
  .internal-sales-toolbar-title {
    color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase;
  }
  #internal-selected-period-info {
    display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px;
    border: 1px solid #c7d2fe; border-radius: 999px; background: #eef2ff;
    color: #4338ca; font-size: 11.5px; font-weight: 700; white-space: nowrap;
  }
  .internal-sales-toolbar .bootstrap-select > .dropdown-toggle {
    min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
    background: #fff; color: #1e293b; font-size: 13.5px; display: flex; align-items: center; justify-content: space-between;
  }
  .internal-sales-toolbar .bootstrap-select > .dropdown-toggle:focus,
  .internal-sales-toolbar .bootstrap-select.show > .dropdown-toggle {
    border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); outline: none !important;
  }
  .internal-sales-search .input-group-text {
    background: #fff; border-color: #cbd5e1; border-right: 0; border-radius: 6px 0 0 6px; color: #64748b;
  }
  .internal-sales-search .form-control { min-height: 38px; border-color: #cbd5e1; border-left: 0; font-size: 13.5px; }
  .internal-sales-search .form-control:focus { border-color: #cbd5e1; box-shadow: none; }
  .internal-sales-search .input-group:focus-within { border-radius: 6px; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
  .internal-sales-search .input-group:focus-within .input-group-text,
  .internal-sales-search .input-group:focus-within .form-control { border-color: #6366f1; }
  .internal-sales-toolbar .row > [class*="col-"] > label { display: block; min-height: 18px; line-height: 18px; }
  .internal-sales-toolbar .internal-sales-search,
  .internal-sales-toolbar .internal-sales-search .input-group { height: 38px; }
  .internal-sales-date-filter .input-group-text {
    min-width: 38px; justify-content: center; border-color: #cbd5e1; background: #fff; color: #64748b;
  }
  .internal-sales-date-filter .form-control { min-height: 38px; border-color: #cbd5e1; font-size: 13.5px; }
  .internal-sales-date-filter .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
  .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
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

  <div class="page-content internal-sales-page fade-in-up">
    <div class="row internal-sales-metrics mb-2">
      <div class="col-sm-6 col-md">
        <div class="card internal-sale-metric-card text-primary">
          <div class="card-body">
            <div class="metric-icon primary"><i class="fas fa-file-invoice"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_internal_sales') }}</div>
              <h4 class="metric-value" id="metric-count">{{ $metrics['count'] ?? 0 }}</h4>
              <div class="metric-note">{{ __('perfume.metric_internal_sales_note') }}</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md">
        <div class="card internal-sale-metric-card text-success">
          <div class="card-body">
            <div class="metric-icon success"><i class="fas fa-money-bill-wave"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_internal_value') }}</div>
              <h4 class="metric-value currency" id="metric-value">Rp {{ number_format($metrics['total_value'] ?? 0, 0, ',', '.') }}</h4>
              <div class="metric-note">{{ __('perfume.metric_internal_value_note') }}</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md">
        <div class="card internal-sale-metric-card text-warning">
          <div class="card-body">
            <div class="metric-icon warning"><i class="fas fa-hourglass-half"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_internal_unpaid') }}</div>
              <h4 class="metric-value" id="metric-unpaid">{{ $metrics['unpaid'] ?? 0 }}</h4>
              <div class="metric-note">{{ __('perfume.metric_internal_unpaid_note') }}</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md">
        <div class="card internal-sale-metric-card text-danger">
          <div class="card-body">
            <div class="metric-icon danger"><i class="fas fa-hand-holding-usd"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_internal_receivable') }}</div>
              <h4 class="metric-value currency" id="metric-receivable">Rp {{ number_format($metrics['receivable'] ?? 0, 0, ',', '.') }}</h4>
              <div class="metric-note">{{ __('perfume.metric_internal_receivable_note') }}</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md">
        <div class="card internal-sale-metric-card text-info">
          <div class="card-body">
            <div class="metric-icon info"><i class="fas fa-store"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.metric_outlet_count') }}</div>
              <h4 class="metric-value" id="metric-outlets">{{ $metrics['outlets'] ?? 0 }}</h4>
              <div class="metric-note">{{ __('perfume.metric_outlet_count_note') }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="alert alert-info"><i class="fa fa-info-circle"></i> {{ __('perfume.text_flow_guide_internal_sales') }}</div>

    <div class="ibox">
      <div class="ibox-head">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ibox-tools">
          {{-- Outlet hanya membaca faktur internal miliknya; penerbitan wewenang gudang. --}}
          @unless ($isOutletUser)
            <a href="{{ route('internal-sales.add') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_internal_sale_add') }}</a>
          @endunless
        </div>
      </div>
      <div class="ibox-body">
        <div class="internal-sales-toolbar mb-3">
          <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
            <div class="internal-sales-toolbar-title">
              <i class="fas fa-sliders text-primary me-1"></i> {{ __('perfume.text_internal_sales_filter') }}
            </div>
            <div class="d-flex align-items-center" style="gap: 10px;">
              <span id="internal-selected-period-info"><i class="fas fa-calendar-day"></i><span></span></span>
              <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
              </button>
            </div>
          </div>
          <div class="row align-items-end mb-1">
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2">
              <label for="filter-date-range" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_internal_sales_period') }}</label>
              <select id="filter-date-range" class="selectpicker form-control" data-width="100%">
                <option value="today">{{ __('perfume.text_today') }}</option>
                <option value="week">{{ __('perfume.text_last_week') }}</option>
                <option value="month">{{ __('perfume.text_last_month') }}</option>
                <option value="custom">{{ __('perfume.text_custom_date') }}</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2 is-custom-date-field">
              <label for="input-start-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_start_date') }}</label>
              <div class="input-group internal-sales-date-filter" id="dtp-start-date" data-target-input="nearest">
                <input type="text" id="input-start-date" class="form-control datetimepicker-input" data-target="#dtp-start-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                <div class="input-group-text cursor-pointer" data-target="#dtp-start-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
              </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2 is-custom-date-field">
              <label for="input-end-date" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_end_date') }}</label>
              <div class="input-group internal-sales-date-filter" id="dtp-end-date" data-target-input="nearest">
                <input type="text" id="input-end-date" class="form-control datetimepicker-input" data-target="#dtp-end-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                <div class="input-group-text cursor-pointer" data-target="#dtp-end-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
              </div>
            </div>
            @unless ($isOutletUser)
              <div class="col-lg-2 col-md-6 col-sm-6 mb-2">
                <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_outlet_destination') }}</label>
                <select id="input-outlet" class="selectpicker form-control" data-width="100%" data-container="body">
                  <option value="">{{ __('perfume.text_all') }}</option>
                  @foreach ($outlets as $outlet)
                    <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                  @endforeach
                </select>
              </div>
            @endunless
            <div class="{{ $isOutletUser ? 'col-lg-6' : 'col-lg-4' }} col-md-6 col-sm-6 mb-2">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
              <div class="internal-sales-search">
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-search"></i></span>
                  <input type="text" id="input-search" class="form-control" placeholder="{{ __('perfume.text_search_internal_sale_placeholder') }}" autocomplete="off">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table id="table-internal-sales" class="table table-striped table-bordered table-hover w-100">
            <thead><tr>
              <th>{{ __('perfume.text_invoice_no') }}</th><th>{{ __('perfume.text_date') }}</th><th>{{ __('perfume.text_warehouse') }}</th><th>{{ __('perfume.text_outlet') }}</th>
              <th>{{ __('perfume.text_tax_invoice') }}</th><th class="text-center">{{ __('perfume.text_ppn') }}</th><th>{{ __('perfume.text_linked_stock_transfer') }}</th>
              <th class="text-end">{{ __('perfume.text_grand_total') }}</th><th class="text-center">{{ __('perfume.text_settlement') }}</th>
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
  const table = $('#table-internal-sales').DataTable({
    processing: true, serverSide: true, responsive: true, autoWidth: false, order: [[1, 'desc']],
    ajax: {
      url: "{{ route('internal-sales.datatables') }}", type: 'GET',
      data: function (d) {
        d.outlet_id = $('#input-outlet').val();
        d.start_date = $('#input-start-date').val();
        d.end_date = $('#input-end-date').val();
        d.search.value = $('#input-search').val();
      }
    },
    columns: [
      { data: 'order_no', className: 'align-middle',
        render: function (data, type, row) { return '<a href="' + row.invoice_url + '" class="font-weight-bold text-primary text-decoration-none">' + data + '</a>'; } },
      { data: 'order_date', className: 'align-middle' },
      { data: 'warehouse', className: 'align-middle' },
      { data: 'outlet', className: 'align-middle' },
      { data: 'tax_invoice_no', className: 'align-middle' },
      { data: 'tax_rate', className: 'text-center align-middle' },
      { data: 'stock_transfer_no', orderable: false, searchable: false, className: 'align-middle',
        render: function (data, type, row) { return row.stock_transfer_url ? '<a href="' + row.stock_transfer_url + '">' + data + '</a>' : data; } },
      { data: 'grand_total', className: 'text-end align-middle' },
      { data: 'settlement_badge', orderable: false, className: 'text-center align-middle' },
      { data: 'status_badge', orderable: false, className: 'text-center align-middle' },
      { data: 'invoice_url', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<a href="' + data + '" class="btn btn-sm btn-outline-primary py-1 px-2"><i class="fa fa-eye"></i> {{ __('perfume.text_invoice') }}</a>'; } }
    ],
    language: {
      processing: '{{ __('perfume.text_loading') }}', emptyTable: '{{ __('perfume.text_internal_sales_empty') }}',
      info: '{{ __('perfume.text_showing_range_generic') }}', zeroRecords: '{{ __('perfume.text_internal_sales_no_match') }}',
      lengthMenu: '{{ __('perfume.text_show_menu_items') }}', paginate: { first: '{{ __('perfume.text_first') }}', previous: '&laquo;', next: '&raquo;', last: '{{ __('perfume.text_last') }}' }
    }
  });

  // Inisialisasi semua select dengan bootstrap-select (ikon caret)
  $('#filter-date-range').selectpicker();
  if ($('#input-outlet').length) {
    $('#input-outlet').selectpicker();
  }

  const datePickerIcons = {
    time: 'fa fa-clock', date: 'fa fa-calendar', up: 'fa fa-chevron-up', down: 'fa fa-chevron-down',
    previous: 'fa fa-chevron-left', next: 'fa fa-chevron-right', today: 'fa fa-calendar-check',
    clear: 'fa fa-trash', close: 'fa fa-times'
  };

  $('#dtp-start-date, #dtp-end-date').datetimepicker({
    format: 'YYYY-MM-DD',
    allowInputToggle: true,
    icons: datePickerIcons,
    buttons: { showToday: true, showClear: true, showClose: true }
  }).on('change.datetimepicker', function () {
    if ($('#filter-date-range').val() === 'custom') {
      updateSelectedPeriod('custom');
    }
    table.ajax.reload();
    refreshMetrics();
  });

  function updateSelectedPeriod(range) {
    const today = moment().startOf('day');
    let label = '';
    if (range === 'custom') {
      const start = moment($('#input-start-date').val(), 'YYYY-MM-DD', true);
      const end = moment($('#input-end-date').val(), 'YYYY-MM-DD', true);
      label = start.isValid() && end.isValid()
        ? start.format('DD/MM/YYYY') + ' s/d ' + end.format('DD/MM/YYYY')
        : @json(__('perfume.text_custom_date'));
    } else if (range === 'week') {
      label = today.clone().subtract(6, 'days').format('DD/MM/YYYY') + ' s/d ' + today.format('DD/MM/YYYY');
    } else if (range === 'month') {
      label = today.clone().subtract(1, 'month').format('DD/MM/YYYY') + ' s/d ' + today.format('DD/MM/YYYY');
    } else {
      label = today.format('DD/MM/YYYY');
    }
    let prefix = @json(__('perfume.text_today'));
    if (range === 'week') prefix = @json(__('perfume.text_last_week'));
    if (range === 'month') prefix = @json(__('perfume.text_last_month'));
    if (range === 'custom') prefix = @json(__('perfume.text_custom_date'));
    $('#internal-selected-period-info > span').text(@json(__('perfume.text_period')) + ': ' + prefix + ' (' + label + ')');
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
      $('#dtp-start-date').datetimepicker('date', start);
      $('#dtp-end-date').datetimepicker('date', end);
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

  $('#input-outlet').on('changed.bs.select', () => table.ajax.reload());
  let timer;
  $('#input-search').on('keyup input', function () { clearTimeout(timer); timer = setTimeout(() => table.ajax.reload(), 350); });

  $('#button-reset-filter').on('click', function () {
    $('#input-search').val('');
    $('#filter-date-range').selectpicker('val', 'today');
    applyDateRange('today');
  });

  function refreshMetrics() {
    $.get("{{ route('internal-sales.metrics') }}", {
      start_date: $('#input-start-date').val(),
      end_date: $('#input-end-date').val()
    }, function (data) {
      $('#metric-count').text(data.count);
      $('#metric-value').text('Rp ' + Number(data.total_value).toLocaleString('id-ID'));
      $('#metric-unpaid').text(data.unpaid);
      $('#metric-receivable').text('Rp ' + Number(data.receivable || 0).toLocaleString('id-ID'));
      $('#metric-outlets').text(data.outlets);
    });
  }

  window.refreshInternalSaleMetrics = refreshMetrics;
});
</script>
@endpush
