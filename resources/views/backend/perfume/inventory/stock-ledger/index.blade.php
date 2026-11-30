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
            <div class="m-b-5">{{ __('perfume.metric_total_ledger') }}</div>
            <i class="fa fa-list-check widget-stat-icon"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-in-today">{{ number_format((float) ($metrics['in_today'] ?? 0), 2) }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_in_today') }}</div>
            <i class="fa fa-arrow-down widget-stat-icon"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-out-today">{{ number_format((float) ($metrics['out_today'] ?? 0), 2) }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_out_today') }}</div>
            <i class="fa fa-arrow-up widget-stat-icon"></i>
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

@if (($metrics['low_stock'] ?? 0) > 0)
    <div class="alert alert-danger d-flex justify-content-between align-items-center" id="low-stock-alert">
      <div><i class="fa fa-triangle-exclamation me-2"></i> <strong>{{ __('perfume.text_low_stock') }}:</strong> {{ $metrics['low_stock'] }} produk di bawah batas minimum.</div>
    </div>
@endif

    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
          </div>
          <div class="ibox-body">
            <div class="table-responsive">
              <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
                <div class="col-lg-4 col-md-6 col-12 text-end px-0">
                  <div class="input-group-icon">
                    <div class="input-icon"><i class="fa fa-search"></i></div>
                    <input type="text" id="input-search" placeholder="Cari produk, referensi, atau catatan..." class="form-control form-control-sm"/>
                  </div>
                </div>
              </div>

              <table id="table-ledgers" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="50" class="text-center">#</th>
                    <th width="130">Tanggal</th>
                    <th>Produk</th>
                    <th width="120">Referensi</th>
                    <th width="90" class="text-end">Masuk</th>
                    <th width="90" class="text-end">Keluar</th>
                    <th width="100" class="text-end">Saldo</th>
                    <th>Catatan</th>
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
  const table = $('#table-ledgers').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[0, 'desc']],
    ajax: {
      url: "{{ route('inventory.stock-ledger.datatables') }}",
      type: "GET",
      data: function (d) {
        d.search.value = $('#input-search').val();
      }
    },
    columns: [
      { data: 'id', className: 'align-middle text-center' },
      { data: 'created_at', className: 'align-middle text-nowrap' },
      {
        data: 'product_name',
        className: 'align-middle',
        render: function(data, type, row) {
          return '<span class="font-weight-bold">' + escapeHtml(data) + '</span><div class="small text-muted"><code>' + escapeHtml(row.product_code) + '</code></div>';
        }
      },
      {
        data: 'reference_label',
        className: 'align-middle',
        render: function(data, type, row) {
          const map = {
            pos_sale: 'warning', wholesale_invoice: 'primary', purchase_receive: 'success',
            adjustment: 'dark', loss: 'danger', opname: 'info'
          };
          return '<span class="badge badge-' + (map[row.reference_type] || 'secondary') + '">' + escapeHtml(data) + '</span>';
        }
      },
      { data: 'qty_in', className: 'align-middle text-end' },
      { data: 'qty_out', className: 'align-middle text-end' },
      { data: 'balance_after', className: 'align-middle text-end font-weight-bold' },
      { data: 'notes', className: 'align-middle small text-muted' }
    ],
    language: {
      processing: "Memuat kartu stok...",
      emptyTable: "Belum ada pergerakan stok.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ mutasi",
      paginate: {
        first: "Awal",
        previous: "&laquo;",
        next: "&raquo;",
        last: "Akhir"
      }
    }
  });

  let searchTimeout;
  $('#input-search').on('keyup', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function() {
      table.ajax.reload();
    }, 350);
  });

  function escapeHtml(string) {
    if (!string) return '';
    return String(string).replace(/[&<>"'`=\/]/g, function (s) {
      return {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
        '/': '&#x2F;',
        '`': '&#x60;',
        '=': '&#x3D;'
      }[s];
    });
  }
});
</script>
@endpush
