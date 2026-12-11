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
        <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2><div>{{ __('perfume.metric_transfers') }}</div><i class="fa fa-truck widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-warning color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-in-transit">{{ $metrics['in_transit'] ?? 0 }}</h2><div>{{ __('perfume.metric_in_transit') }}</div><i class="fa fa-shipping-fast widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-success color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-received">{{ $metrics['received'] ?? 0 }}</h2><div>{{ __('perfume.metric_received_transfers') }}</div><i class="fa fa-check-circle widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-info color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-pending">{{ $metrics['draft'] ?? 0 }}</h2><div>{{ __('perfume.metric_pending_transfers') }}</div><i class="fa fa-hourglass-half widget-stat-icon"></i>
      </div></div></div>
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
        <div class="filter-toolbar mb-3 p-3 rounded bg-light border"><div class="row align-items-end">
          <div class="col-lg-2 col-md-4 mb-2 mb-md-0">
            <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_status') }}</label>
            <select id="input-status" class="form-control">
              <option value="all">{{ __('perfume.text_all') }}</option>
              <option value="draft">{{ __('perfume.text_stock_transfer_status_draft') }}</option>
              <option value="submitted">{{ __('perfume.text_stock_transfer_status_submitted') }}</option>
              <option value="approved">{{ __('perfume.text_stock_transfer_status_approved') }}</option>
              <option value="in_transit">{{ __('perfume.text_stock_transfer_status_in_transit') }}</option>
              <option value="received">{{ __('perfume.text_stock_transfer_status_received') }}</option>
              <option value="cancelled">{{ __('perfume.text_stock_transfer_status_cancelled') }}</option>
            </select>
          </div>
          <div class="col-lg-2 col-md-4 mb-2 mb-md-0">
            <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_transfer_origin') }}</label>
            <select id="input-origin" class="form-control">
              <option value="">{{ __('perfume.text_all') }}</option>
              <option value="outlet_request">{{ __('perfume.text_transfer_origin_outlet_request') }}</option>
              <option value="internal_sale">{{ __('perfume.text_transfer_origin_internal_sale') }}</option>
              <option value="warehouse">{{ __('perfume.text_transfer_origin_warehouse') }}</option>
            </select>
          </div>
          <div class="col-lg-3 col-md-4 mb-2 mb-md-0">
            <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_outlet_destination') }}</label>
            <select id="input-outlet" class="form-control">
              <option value="">{{ __('perfume.text_all') }}</option>
              @foreach ($outlets as $outlet)
                <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-lg-5 col-md-4">
            <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
            <input type="text" id="input-search" class="form-control" placeholder="{{ __('perfume.text_search_transfer_placeholder') }}" autocomplete="off">
          </div>
        </div></div>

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
      data: function (d) { d.status = $('#input-status').val(); d.origin = $('#input-origin').val(); d.outlet_id = $('#input-outlet').val(); d.search.value = $('#input-search').val(); }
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

  $('#input-status, #input-origin, #input-outlet').on('change', () => table.ajax.reload());
  let timer;
  $('#input-search').on('keyup input', function () { clearTimeout(timer); timer = setTimeout(() => table.ajax.reload(), 350); });
});
</script>
@endpush
