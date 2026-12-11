@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .filter-toolbar {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
  }
  .filter-toolbar-title {
    font-weight: 700;
    font-size: 13px;
    letter-spacing: .02em;
    color: #334155;
    text-transform: uppercase;
  }
  .filter-toolbar .bootstrap-select > .dropdown-toggle {
    background-color: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    min-height: 38px;
    padding: 7px 12px;
    font-size: 13.5px;
    color: #1e293b;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .filter-toolbar .bootstrap-select > .dropdown-toggle:focus,
  .filter-toolbar .bootstrap-select.show > .dropdown-toggle {
    border-color: #6366f1;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    outline: none !important;
  }
  .filter-toolbar .bootstrap-select .filter-option-inner-inner {
    color: #1e293b;
  }
  .filter-toolbar .bootstrap-select .dropdown-menu {
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 25px rgba(15, 23, 42, .12);
    font-size: 13.5px;
  }
  .filter-toolbar .bootstrap-select .dropdown-menu .bs-searchbox .form-control {
    font-size: 13px;
  }
  .ledger-search-box .input-group-text {
    background-color: #fff;
    border-color: #cbd5e1;
    border-right: 0;
    border-radius: 6px 0 0 6px;
    color: #64748b;
  }
  .ledger-search-box .form-control {
    min-height: 38px;
    border-color: #cbd5e1;
    border-left: 0;
    font-size: 13.5px;
  }
  .ledger-search-box .form-control:focus {
    box-shadow: none;
    border-color: #cbd5e1;
  }
  .ledger-search-box .input-group:focus-within {
    border-radius: 6px;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
  }
  .ledger-search-box .input-group:focus-within .input-group-text,
  .ledger-search-box .input-group:focus-within .form-control,
  .ledger-search-box .input-group:focus-within .btn {
    border-color: #6366f1;
  }
  .ledger-search-box #button-clear-search {
    border-color: #cbd5e1;
    border-radius: 0 6px 6px 0;
    background-color: #fff;
    color: #64748b;
  }
  .ledger-search-box #button-clear-search:hover {
    background-color: #f1f5f9;
    color: #0f172a;
  }
  /* Sembunyikan kotak pencarian bawaan DataTables agar tidak duplikat */
  #table-ledgers_filter {
    display: none !important;
  }
  #table-ledgers_length label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #475569;
    margin-bottom: 10px;
  }
  #table-ledgers_length select {
    min-width: 72px;
    height: 34px;
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    background-color: #fff;
    color: #1e293b;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  #table-ledgers_length select:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    outline: none;
  }
  /* Perapian tabel & badge */
  #table-ledgers thead th {
    background-color: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .02em;
    vertical-align: middle;
    white-space: nowrap;
  }
  #table-ledgers tbody td {
    vertical-align: middle;
    font-size: 13.5px;
  }
  #table-ledgers .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.25;
    white-space: nowrap;
  }
  #table-ledgers code {
    background: #f1f5f9;
    color: #be123c;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 11.5px;
  }
  .low-stock-banner {
    border-radius: 10px;
    border-left: 4px solid #dc2626;
  }
  /* Tombol aksi pada header kartu */
  .ibox-head .ledger-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px;
  }
  .ledger-actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.2;
    padding: 9px 16px;
    border-radius: 8px;
    white-space: nowrap;
    box-shadow: 0 2px 6px rgba(15, 23, 42, .12);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .ledger-actions .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, .18);
  }
  @media (max-width: 575.98px) {
    .ibox-head .ledger-actions {
      width: 100%;
      justify-content: flex-start;
      margin-top: 8px;
    }
    .ledger-actions .btn {
      flex: 1 1 auto;
    }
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
            <div><small>Total riwayat kartu stok abadi</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-in-today">{{ number_format((float) ($metrics['in_today'] ?? 0), 2) }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_in_today') }}</div>
            <i class="fa fa-arrow-down widget-stat-icon"></i>
            <div><small>Pemasukan stok hari ini</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-out-today">{{ number_format((float) ($metrics['out_today'] ?? 0), 2) }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_out_today') }}</div>
            <i class="fa fa-arrow-up widget-stat-icon"></i>
            <div><small>Pengeluaran stok hari ini</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-danger color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-low-stock">{{ $metrics['low_stock'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_low_stock') }}</div>
            <i class="fa fa-triangle-exclamation widget-stat-icon"></i>
            <div><small>Produk di bawah batas minimum</small></div>
          </div>
        </div>
      </div>
    </div>

@if (($metrics['low_stock'] ?? 0) > 0)
    <div class="alert alert-danger low-stock-banner d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;" id="low-stock-alert">
      <div>
        <i class="fa fa-triangle-exclamation me-2"></i>
        <strong>{{ __('perfume.text_low_stock') }}:</strong> {{ $metrics['low_stock'] }} produk di bawah batas minimum.
      </div>
      <a href="{{ route('products') }}" class="btn btn-sm btn-outline-danger font-weight-bold">
        <i class="fa fa-box-open me-1"></i> Cek Katalog Produk
      </a>
    </div>
@endif

    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools">
              <div class="ledger-actions">
                <a href="{{ route('inventory.adjustments.add') }}" class="btn btn-primary" title="{{ __('perfume.text_stock_adjustment_add') }}">
                  <i class="fa fa-sliders"></i> {{ __('perfume.text_stock_adjustment_add') }}
                </a>
              </div>
            </div>
          </div>
          <div class="ibox-body">
            <!-- Filter & Search Toolbar -->
            <div class="filter-toolbar mb-3">
              <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                <div class="filter-toolbar-title">
                  <i class="fa fa-sliders text-primary me-1"></i>
                  Filter &amp; Pencarian Kartu Stok
                </div>
                <div class="d-flex align-items-center" style="gap: 10px;">
                  <span id="search-result-info" class="small text-muted">
                    <i class="fa fa-database me-1"></i> <span id="search-result-count">0</span> mutasi ditemukan
                  </span>
                  <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-rotate-left me-1"></i> Reset Filter
                  </button>
                </div>
              </div>

              <div class="row align-items-end">
                <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-md-0">
                  <label for="filter-product" class="small font-weight-bold text-muted mb-1">Produk</label>
                  <select id="filter-product" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="{{ __('perfume.text_search_product_placeholder') }}" title="{{ __('perfume.text_all_products') }}">
                    <option value="">{{ __('perfume.text_all_products') }}</option>
                    @foreach ($products as $p)
                      <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->product_code }})</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-md-0">
                  <label for="filter-location" class="small font-weight-bold text-muted mb-1">Lokasi</label>
                  <select id="filter-location" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="{{ __('perfume.text_search_location_placeholder') }}" title="{{ __('perfume.text_all_locations') }}" {{ $locations->count() > 1 ? '' : 'disabled' }}>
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

                <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-md-0">
                  <label for="filter-reference-type" class="small font-weight-bold text-muted mb-1">Jenis Referensi</label>
                  <select id="filter-reference-type" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all_references') }}">
                    <option value="">{{ __('perfume.text_all_references') }}</option>
                    @foreach ($referenceTypes as $value => $label)
                      <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 mb-0">
                  <label for="input-search" class="small font-weight-bold text-muted mb-1">Pencarian</label>
                  <div class="ledger-search-box">
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-search"></i></span>
                      <input type="text" id="input-search" placeholder="{{ __('perfume.text_ledger_search_placeholder') }}" class="form-control" autocomplete="off" />
                      <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="Bersihkan pencarian">
                        <i class="fa fa-times"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table id="table-ledgers" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="50" class="text-center">#</th>
                    <th width="130">Tanggal</th>
                    <th>Produk</th>
                    <th width="140">Lokasi</th>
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
        d.product_id = $('#filter-product').val();
        d.location_id = $('#filter-location').val();
        d.reference_type = $('#filter-reference-type').val();
        d.search.value = $('#input-search').val();
      }
    },
    columns: [
      { data: 'id', className: 'align-middle text-center text-muted' },
      { data: 'created_at', className: 'align-middle text-nowrap' },
      {
        data: 'product_name',
        className: 'align-middle',
        render: function(data, type, row) {
          return '<span class="font-weight-bold text-dark">' + escapeHtml(data) + '</span><div class="small text-muted mt-1"><code>' + escapeHtml(row.product_code) + '</code></div>';
        }
      },
      { data: 'location_name', className: 'align-middle' },
      {
        data: 'reference_label',
        className: 'align-middle',
        render: function(data, type, row) {
          const map = {
            pos_sale: 'warning', wholesale_invoice: 'primary', purchase_receive: 'success',
            internal_sale: 'info', internal_purchase: 'secondary', stock_transfer_out: 'dark',
            stock_transfer_in: 'success', adjustment: 'dark', loss: 'danger', opname: 'info', reversal: 'secondary'
          };
          return '<span class="badge badge-' + (map[row.reference_type] || 'secondary') + '">' + escapeHtml(data) + '</span>';
        }
      },
      {
        data: 'qty_in',
        className: 'align-middle text-end text-nowrap',
        render: function(data, type, row) {
          const val = parseFloat(data) || 0;
          if (val <= 0) {
            return '<span class="text-muted">-</span>';
          }
          const unit = row.unit_symbol ? ' ' + escapeHtml(row.unit_symbol) : '';
          return '<span class="text-success font-weight-bold">+' + formatQty(val) + unit + '</span>';
        }
      },
      {
        data: 'qty_out',
        className: 'align-middle text-end text-nowrap',
        render: function(data, type, row) {
          const val = parseFloat(data) || 0;
          if (val <= 0) {
            return '<span class="text-muted">-</span>';
          }
          const unit = row.unit_symbol ? ' ' + escapeHtml(row.unit_symbol) : '';
          return '<span class="text-danger font-weight-bold">-' + formatQty(val) + unit + '</span>';
        }
      },
      {
        data: 'balance_after',
        className: 'align-middle text-end text-nowrap font-weight-bold',
        render: function(data, type, row) {
          const val = parseFloat(data) || 0;
          const unit = row.unit_symbol ? ' <span class="small text-muted font-weight-normal">' + escapeHtml(row.unit_symbol) + '</span>' : '';
          return formatQty(val) + unit;
        }
      },
      { data: 'notes', className: 'align-middle small text-muted' }
    ],
    language: {
      processing: "Memuat kartu stok...",
      emptyTable: "Belum ada pergerakan stok.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ mutasi",
      infoEmpty: "Menampilkan 0 mutasi",
      zeroRecords: "Tidak ada mutasi stok yang cocok dengan filter/pencarian Anda.",
      lengthMenu: "Tampilkan _MENU_ mutasi",
      paginate: {
        first: "Awal",
        previous: "&laquo;",
        next: "&raquo;",
        last: "Akhir"
      }
    },
    drawCallback: function (settings) {
      const total = settings._iRecordsTotal || 0;
      const filtered = settings._iRecordsDisplay || 0;
      const isFiltered = filtered !== total;
      $('#search-result-count').text(
        isFiltered
          ? filtered.toLocaleString('id-ID') + ' dari ' + total.toLocaleString('id-ID')
          : total.toLocaleString('id-ID')
      );
    }
  });

  // Inisialisasi select filter dengan bootstrap-select (selectpicker)
  $('.filter-toolbar .selectpicker').selectpicker();

  $('#filter-product, #filter-location, #filter-reference-type').on('changed.bs.select', function() {
    table.ajax.reload();
  });

  let searchTimeout;
  $('#input-search').on('keyup input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function() {
      table.ajax.reload();
    }, 350);
  });

  $('#button-clear-search').on('click', function() {
    if ($('#input-search').val() === '') {
      return;
    }
    $('#input-search').val('').trigger('focus');
    table.ajax.reload();
  });

  $('#button-reset-filter').on('click', function() {
    $('#input-search').val('');
    $('.filter-toolbar .selectpicker').each(function() {
      const $el = $(this);
      $el.val($el.find('option').first().val() || '');
      $el.selectpicker('refresh');
    });
    table.ajax.reload();
  });

  function formatQty(value) {
    return Number(value).toLocaleString('id-ID', {
      minimumFractionDigits: 0,
      maximumFractionDigits: 4
    });
  }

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
