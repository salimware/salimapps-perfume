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
                <li class="breadcrumb-item">
                  <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
                </li>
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
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_total_adjustments') }}</div>
            <i class="fa fa-sliders widget-stat-icon"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-today">{{ $metrics['today'] ?? 0 }}</h2>
            <div class="m-b-5">Penyesuaian Hari Ini</div>
            <i class="fa fa-calendar-day widget-stat-icon"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-items">{{ $metrics['items'] ?? 0 }}</h2>
            <div class="m-b-5">Total Selisih Qty</div>
            <i class="fa fa-scale-balanced widget-stat-icon"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-danger color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-low-stock">{{ $metrics['low_stock'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_low_stock') }}</div>
            <i class="fa fa-triangle-exclamation widget-stat-icon"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools">
              @if (!empty($approvalUrl))
                <a href="{{ $approvalUrl }}" class="btn btn-outline-primary me-1">
                  <i class="fa fa-circle-check"></i> {{ __('perfume.text_stock_adjustment_approval') }}
                </a>
              @endif
              <a href="{{ route('inventory.adjustments.add', $scope ? ['scope' => $scope] : []) }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> {{ __('perfume.text_stock_adjustment_add') }}
              </a>
            </div>
          </div>

          <div class="ibox-body">
            <div class="row mb-3 bg-light p-3 rounded mx-0 border align-items-center">
              <div class="col-lg-3 col-md-6 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.entry_adjustment_type') }}</label>
                <select id="filter-type" class="form-control form-control-sm">
                  <option value="">{{ __('perfume.text_all') }} Jenis</option>
                  @foreach ($types as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_location') }}</label>
                <select id="filter-location" class="form-control form-control-sm" {{ $locations->count() <= 1 ? 'disabled' : '' }}>
                  @if ($locations->count() > 1)
                    <option value="">{{ __('perfume.text_all_locations') }}</option>
                  @endif
                  @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ (string) $locationId === (string) $location->id ? 'selected' : '' }}>
                      {{ $location->name }} ({{ $location->type === 'warehouse' ? __('perfume.text_warehouse') : __('perfume.text_store') }})
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="table-responsive">
              <table id="table-adjustments" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="50" class="text-center">#</th>
                    <th width="170">No. Penyesuaian</th>
                    <th width="150">Jenis</th>
                    <th width="130">Tanggal</th>
                    <th width="160">Lokasi</th>
                    <th width="110" class="text-end">Total Qty</th>
                    <th width="130">{{ __('perfume.text_status') }}</th>
                    <th>Catatan</th>
                    <th width="140">Oleh</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  const table = $('#table-adjustments').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[0, 'desc']],
    ajax: {
      url: "{{ route('inventory.adjustments.datatables') }}",
      type: "GET",
      data: function (d) {
        d.type = $('#filter-type').val();
        d.location_id = $('#filter-location').val();
        d.scope = "{{ $scope ?? '' }}";
      }
    },
    columns: [
      { data: 'id', className: 'align-middle text-center' },
      { data: 'adjustment_no', className: 'align-middle font-weight-bold' },
      { data: 'type_label', className: 'align-middle' },
      { data: 'adjustment_date', className: 'align-middle text-nowrap' },
      { data: 'location_name', className: 'align-middle' },
      { data: 'total_qty', className: 'align-middle text-end' },
      {
        data: 'status_label',
        className: 'align-middle text-center',
        render: function (data, type, row) {
          const badge = row.status === 'pending' ? 'badge-warning'
            : (row.status === 'rejected' ? 'badge-danger' : 'badge-success');
          return '<span class="badge ' + badge + '">' + data + '</span>';
        }
      },
      { data: 'notes', className: 'align-middle small text-muted' },
      { data: 'created_by', className: 'align-middle' }
    ],
    language: {
      processing: "Memuat penyesuaian stok...",
      emptyTable: "Belum ada data penyesuaian stok.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ penyesuaian",
      paginate: {
        first: "Awal",
        previous: "&laquo;",
        next: "&raquo;",
        last: "Akhir"
      }
    }
  });

  $('#filter-type, #filter-location').on('change', function() {
    table.ajax.reload();
  });
});
</script>
@endpush
