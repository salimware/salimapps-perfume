@extends('backend.common.main')

@section('title', $title)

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
    <div class="row mb-3">
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-primary color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-count">{{ $metrics['count'] ?? 0 }}</h2><div>{{ __('perfume.metric_internal_sales') }}</div><i class="fa fa-file-invoice widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-success color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-value">Rp {{ number_format($metrics['total_value'] ?? 0, 0, ',', '.') }}</h2><div>{{ __('perfume.metric_internal_value') }}</div><i class="fa fa-money-bill-wave widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-warning color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-unpaid">{{ $metrics['unpaid'] ?? 0 }}</h2><div>{{ __('perfume.metric_internal_unpaid') }}</div><i class="fa fa-clock widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-danger color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-receivable">Rp {{ number_format($metrics['receivable'] ?? 0, 0, ',', '.') }}</h2><div>{{ __('perfume.metric_internal_receivable') }}</div><i class="fa fa-hand-holding-dollar widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-info color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-outlets">{{ $metrics['outlets'] ?? 0 }}</h2><div>{{ __('perfume.metric_outlet_count') }}</div><i class="fa fa-store widget-stat-icon"></i>
      </div></div></div>
    </div>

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
        <div class="filter-toolbar mb-3 p-3 rounded bg-light border"><div class="row align-items-end">
          @unless ($isOutletUser)
            <div class="col-lg-4 col-md-5 mb-2 mb-md-0">
              <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_outlet_destination') }}</label>
              <select id="input-outlet" class="selectpicker form-control" data-width="100%" data-container="body">
                <option value="">{{ __('perfume.text_all') }}</option>
                @foreach ($outlets as $outlet)
                  <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                @endforeach
              </select>
            </div>
          @endunless
          <div class="{{ $isOutletUser ? 'col-12' : 'col-lg-8 col-md-7' }}">
            <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
            <input type="text" id="input-search" class="form-control" placeholder="{{ __('perfume.text_search_internal_sale_placeholder') }}" autocomplete="off">
          </div>
        </div></div>

        <div class="table-responsive">
          <table id="table-internal-sales" class="table table-striped table-bordered table-hover w-100">
            <thead><tr>
              <th>{{ __('perfume.text_invoice_no') }}</th><th>{{ __('perfume.text_date') }}</th><th>{{ __('perfume.text_warehouse') }}</th><th>{{ __('perfume.text_outlet') }}</th>
              <th>{{ __('perfume.text_tax_invoice') }}</th><th class="text-center">{{ __('perfume.text_ppn') }}</th>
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
      data: function (d) { d.outlet_id = $('#input-outlet').val(); d.search.value = $('#input-search').val(); }
    },
    columns: [
      { data: 'order_no', className: 'align-middle',
        render: function (data, type, row) { return '<a href="' + row.invoice_url + '" class="font-weight-bold text-primary text-decoration-none">' + data + '</a>'; } },
      { data: 'order_date', className: 'align-middle' },
      { data: 'warehouse', className: 'align-middle' },
      { data: 'outlet', className: 'align-middle' },
      { data: 'tax_invoice_no', className: 'align-middle' },
      { data: 'tax_rate', className: 'text-center align-middle' },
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

  // Inisialisasi select filter outlet dengan bootstrap-select (ikon caret)
  if ($('#input-outlet').length) {
    $('#input-outlet').selectpicker();
  }

  $('#input-outlet').on('changed.bs.select', () => table.ajax.reload());
  let timer;
  $('#input-search').on('keyup input', function () { clearTimeout(timer); timer = setTimeout(() => table.ajax.reload(), 350); });

  function refreshMetrics() {
    $.get("{{ route('internal-sales.metrics') }}", function (data) {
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
