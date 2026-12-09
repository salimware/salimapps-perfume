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
    border-color: #cbd5e1;
    font-size: 13px;
    color: #1e293b;
  }
  .filter-toolbar .bootstrap-select > .dropdown-toggle:focus,
  .filter-toolbar .bootstrap-select.show > .dropdown-toggle {
    border-color: #6366f1;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
  }
  .filter-toolbar .bootstrap-select .filter-option-inner-inner {
    color: #1e293b;
  }
  .product-search-box {
    width: 340px;
    max-width: 100%;
  }
  .product-search-box .input-group-text {
    border-right: 0;
  }
  .product-search-box .form-control:focus {
    box-shadow: none;
    border-color: #cbd5e1;
  }
  .bootstrap-select .dropdown-menu .bs-searchbox .form-control {
    font-size: 13px;
  }
  /* Sembunyikan search bawaan DataTables (sudah digantikan kotak pencarian kustom) */
  #table-products_filter {
    display: none !important;
  }
  #table-products_length select {
    border-radius: .25rem;
    border: 1px solid #cbd5e1;
    padding: 2px 6px;
  }
  /* Perapian tabel & badge produk */
  #table-products thead th {
    background-color: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .02em;
    vertical-align: middle;
    white-space: nowrap;
  }
  #table-products tbody td {
    vertical-align: middle;
    font-size: 13px;
  }
  #table-products .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.25;
    white-space: nowrap;
  }
  #table-products .product-badge-group {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    align-items: center;
  }
  #table-products code {
    background: #f1f5f9;
    color: #be123c;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 12px;
  }
  /* Tombol aksi pada header kartu */
  .ibox-head .product-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px;
  }
  .product-actions .btn {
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
  .product-actions .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, .18);
  }
  .product-actions .btn i {
    font-size: 13px;
  }
  @media (max-width: 575.98px) {
    .ibox-head .product-actions {
      width: 100%;
      justify-content: flex-start;
      margin-top: 8px;
    }
    .product-actions .btn {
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
    <!-- Metric Cards -->
    <div class="row mb-3">
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_total_products') }}</div>
            <i class="fa fa-boxes-stacked widget-stat-icon"></i>
            <div><small>Semua Katalog Produk & Bahan</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-fragrance-oils">{{ $metrics['fragrance_oils'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_fragrance_oils') }}</div>
            <i class="fa fa-spray-can widget-stat-icon"></i>
            <div><small>Luzi, Mane, Iberchem, CPL</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-bottles">{{ $metrics['bottles'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_bottles') }}</div>
            <i class="fa fa-wine-bottle widget-stat-icon"></i>
            <div><small>Botol Spray, Roll-On & Pompa</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-danger color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-low-stock">{{ $metrics['low_stock'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_low_stock') }}</div>
            <i class="fa fa-triangle-exclamation widget-stat-icon"></i>
            <div><small>Perlu Restock / Reorder Segera</small></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools">
              <div class="product-actions">
                <a href="{{ route('products.add') }}" class="btn btn-primary" title="{{ __('perfume.text_add') }}">
                  <i class="fa fa-plus"></i> {{ __('perfume.text_product_add') }}
                </a>
                <button type="button" id="button-delete" class="btn btn-danger" title="Hapus Produk Terpilih">
                  <i class="fa fa-trash"></i> Hapus
                </button>
              </div>
            </div>
          </div>

          <div class="ibox-body">
            <!-- Filter Bar -->
            <div class="filter-toolbar mb-3">
              <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                <div class="filter-toolbar-title">
                  <i class="fa fa-sliders text-primary me-1"></i>
                  Filter &amp; Pencarian Katalog
                </div>
                <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                  <i class="fa fa-rotate-left me-1"></i> Reset Filter
                </button>
              </div>

              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                  <label for="filter-item-class" class="small font-weight-bold text-muted mb-1">{{ __('perfume.entry_item_class') }}</label>
                  <select id="filter-item-class" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all') }} Klasifikasi">
                    <option value="">{{ __('perfume.text_all') }} Klasifikasi</option>
                    <option value="raw_material">{{ __('perfume.item_class_raw_material') }}</option>
                    <option value="finished_good">{{ __('perfume.item_class_finished_good') }}</option>
                    <option value="service">{{ __('perfume.item_class_service') }}</option>
                  </select>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                  <label for="filter-type" class="small font-weight-bold text-muted mb-1">Tipe Produk</label>
                  <select id="filter-type" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" title="{{ __('perfume.text_all') }} Tipe">
                    <option value="">{{ __('perfume.text_all') }} Tipe</option>
                    <option value="fragrance_oil">{{ __('perfume.type_fragrance_oil') }}</option>
                    <option value="solvent">{{ __('perfume.type_solvent') }}</option>
                    <option value="bottle">{{ __('perfume.type_bottle') }}</option>
                    <option value="accessory">{{ __('perfume.type_accessory') }}</option>
                    <option value="finished_perfume">{{ __('perfume.type_finished_perfume') }}</option>
                  </select>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                  <label for="filter-brand" class="small font-weight-bold text-muted mb-1">Produsen / Brand</label>
                  <select id="filter-brand" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari brand..." title="{{ __('perfume.text_all') }} Brand">
                    <option value="">{{ __('perfume.text_all') }} Brand</option>
                    @foreach ($brands as $b)
                      <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                  <label for="filter-profile" class="small font-weight-bold text-muted mb-1">Karakter Aroma</label>
                  <select id="filter-profile" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari karakter aroma..." title="{{ __('perfume.text_all') }} Profil">
                    <option value="">{{ __('perfume.text_all') }} Profil</option>
                    @foreach ($profiles as $p)
                      <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-6 mb-2 mb-lg-0">
                  <label for="filter-gender" class="small font-weight-bold text-muted mb-1">Target Gender</label>
                  <select id="filter-gender" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all') }} Gender">
                    <option value="">{{ __('perfume.text_all') }} Gender</option>
                    <option value="unisex">Unisex</option>
                    <option value="male">Pria</option>
                    <option value="female">Wanita</option>
                  </select>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-6 mb-2 mb-lg-0">
                  <label for="filter-stock" class="small font-weight-bold text-muted mb-1">Status Stok</label>
                  <select id="filter-stock" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all') }} Stok">
                    <option value="">{{ __('perfume.text_all') }} Stok</option>
                    <option value="available">Tersedia Aman</option>
                    <option value="low">Menipis (Alert)</option>
                    <option value="out">Habis (0)</option>
                  </select>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-12 mb-0">
                  <label for="filter-status" class="small font-weight-bold text-muted mb-1">Status Aktif</label>
                  <select id="filter-status" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all') }} Status">
                    <option value="all">{{ __('perfume.text_all') }} Status</option>
                    <option value="1">{{ __('perfume.text_active') }}</option>
                    <option value="0">{{ __('perfume.text_inactive') }}</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div id="search-result-info" class="small text-muted">
                  <i class="fa fa-database me-1"></i> <span id="search-result-count">0</span> produk ditemukan
                </div>
                <div class="product-search-box">
                  <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" id="input-search" placeholder="Cari nama parfum, kode SKU, notes aroma..." class="form-control" autocomplete="off" />
                    <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="Bersihkan pencarian">
                      <i class="fa fa-times"></i>
                    </button>
                  </div>
                </div>
              </div>

              <table id="table-products" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="30" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th width="50" class="text-center">Foto</th>
                    <th>Kode / SKU</th>
                    <th>Nama Produk / Varian</th>
                    <th>Tipe & Karakter</th>
                    <th>Brand Produsen</th>
                    <th width="110" class="text-end">Harga Jual</th>
                    <th width="120" class="text-center">Sisa Stok</th>
                    <th width="90" class="text-center">Status</th>
                    <th width="110" class="text-center">Aksi</th>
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
  const token = $('meta[name="csrf-token"]').attr('content');

  // SweetAlert2: gunakan Swal.fire() (swal() global tidak tersedia di v9+), fallback ke alert()
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  const table = $('#table-products').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[3, 'asc']],
    ajax: {
      url: "{{ route('products.datatables') }}",
      type: "GET",
      data: function (d) {
        d.item_class = $('#filter-item-class').val();
        d.type = $('#filter-type').val();
        d.brand_id = $('#filter-brand').val();
        d.profile_id = $('#filter-profile').val();
        d.gender = $('#filter-gender').val();
        d.stock_status = $('#filter-stock').val();
        d.status = $('#filter-status').val();
        d.search.value = $('#input-search').val();
      }
    },
    columns: [
      {
        data: 'primary_key',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data) {
          return '<input type=\"checkbox\" name=\"selected[]\" class=\"form-check-input item-check\" value=\"' + data + '\">';
        }
      },
      {
        data: 'image_url',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data) {
          return `<img src="${data}" class="rounded border p-1" style="width: 44px; height: 44px; object-fit: contain; background: #fff;" alt="Product" onerror="this.onerror=null;this.src='{{ Storage::url('uploads/images/no-image.png') }}';">`;
        }
      },
      {
        data: 'product_code',
        className: 'align-middle font-weight-bold text-nowrap',
        render: function(data, type, row) {
          return '<code>' + escapeHtml(data) + '</code>';
        }
      },
      {
        data: 'name',
        className: 'align-middle',
        render: function(data, type, row) {
          let html = '<a href=\"' + row.edit_url + '\" class=\"font-weight-bold text-primary text-decoration-none\">' + escapeHtml(data) + '</a>';
          if (row.inspiration_brand_name && row.inspiration_brand_name !== '-') {
            html += '<div class=\"small text-muted\"><i class=\"fa fa-sparkles text-warning me-1\"></i> Insp: ' + escapeHtml(row.inspiration_brand_name) + '</div>';
          }
          return html;
        }
      },
      {
        data: 'type_badge',
        orderable: false,
        className: 'align-middle',
        render: function(data, type, row) {
          let badges = [];
          if (data) badges.push(data);
          if (row.item_class_badge) badges.push(row.item_class_badge);
          if (row.profile_badge) badges.push(row.profile_badge);
          return '<div class=\"product-badge-group\">' + badges.join('') + '</div>';
        }
      },
      {
        data: 'brand_name',
        orderable: false,
        className: 'align-middle',
        render: function(data) {
          return escapeHtml(data);
        }
      },
      {
        data: 'retail_price_formatted',
        className: 'text-end align-middle font-weight-bold',
        render: function(data, type, row) {
          let html = '<span class=\"text-success\">' + data + '</span><div class=\"small text-muted font-weight-normal\">/' + escapeHtml(row.unit_symbol) + '</div>';
          if (row.component_cost && Number(row.component_cost) > 0) {
            html += '<div class=\"small text-info font-weight-normal\" title=\"HPP Beli + Komponen HPP\">HPP: ' + escapeHtml(row.full_cost_formatted) + '</div>';
          }
          return html;
        }
      },
      {
        data: 'stock_badge',
        orderable: false,
        className: 'text-center align-middle',
        render: function(data) {
          return data;
        }
      },
      {
        data: 'is_active',
        className: 'text-center align-middle',
        render: function(data, type, row) {
          const isActive = Boolean(data);
          const badgeClass = isActive ? 'btn-success' : 'btn-secondary';
          const icon = isActive ? 'fa-check' : 'fa-times';
          const label = isActive ? 'Aktif' : 'Nonaktif';
          return '<button type=\"button\" class=\"btn btn-xs ' + badgeClass + ' btn-toggle-status\" data-key=\"' + row.primary_key + '\"><i class=\"fa ' + icon + ' me-1\"></i> ' + label + '</button>';
        }
      },
      {
        data: 'edit_url',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<a href=\"' + data + '\" class=\"btn btn-sm btn-outline-primary py-1 px-2\" title=\"Ubah Produk\"><i class=\"fa fa-pencil\"></i> Ubah</a>';
        }
      }
    ],
    language: {
      processing: "Memuat data katalog...",
      emptyTable: "Belum ada produk atau bahan parfum yang terdaftar.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ produk",
      infoEmpty: "Menampilkan 0 produk",
      zeroRecords: "Tidak ada produk yang cocok dengan filter/pencarian Anda.",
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

  // Inisialisasi seluruh select filter dengan bootstrap-select (selectpicker)
  $('.filter-toolbar .selectpicker').selectpicker();

  // Reload datatable saat filter berubah
  $('#filter-item-class, #filter-type, #filter-brand, #filter-profile, #filter-gender, #filter-stock, #filter-status').on('changed.bs.select', function () {
    table.ajax.reload();
  });

  // Fitur pencarian kata kunci (debounce)
  let searchTimeout;
  $('#input-search').on('keyup input', function () {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function () {
      table.ajax.reload();
    }, 350);
  });

  // Bersihkan pencarian
  $('#button-clear-search').on('click', function () {
    if ($('#input-search').val() === '') {
      return;
    }
    $('#input-search').val('').trigger('focus');
    table.ajax.reload();
  });

  // Reset seluruh filter & pencarian
  $('#button-reset-filter').on('click', function () {
    $('#input-search').val('');
    $('.filter-toolbar .selectpicker').each(function () {
      const $el = $(this);
      $el.val($el.find('option').first().val() || '');
      $el.selectpicker('refresh');
    });
    table.ajax.reload();
  });

  $('#check-all').on('change', function() {
    $('.item-check').prop('checked', $(this).is(':checked'));
  });

  $(document).on('click', '.btn-toggle-status', function() {
    const btn = $(this);
    const key = btn.data('key');
    btn.prop('disabled', true);

    $.ajax({
      url: "{{ route('products.toggle.status') }}",
      type: "POST",
      data: {
        _token: token,
        primary_key: key
      },
      success: function(res) {
        if (res.success) {
          table.ajax.reload(null, false);
          updateMetrics();
        } else {
          showAlert('Gagal', res.error || 'Terjadi kesalahan.', 'error');
        }
      },
      error: function() {
        showAlert('Error', 'Gagal menghubungi server.', 'error');
      },
      complete: function() {
        btn.prop('disabled', false);
      }
    });
  });

  $('#button-delete').on('click', function() {
    const selected = $('.item-check:checked').map(function() {
      return $(this).val();
    }).get();

    if (selected.length === 0) {
      showAlert('Pemberitahuan', 'Silakan pilih produk yang ingin dihapus dengan mencentang kotak.', 'info');
      return;
    }

    Swal.fire({
      title: 'Hapus Produk Terpilih?',
      text: 'Anda akan menghapus ' + selected.length + ' produk/bahan parfum. Data yang terkait tidak dapat dikembalikan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then(function(result) {
      if (result.value) {
        $.ajax({
          url: "{{ route('products.delete') }}",
          type: "POST",
          data: {
            _token: token,
            selected: selected
          },
          success: function(res) {
            if (res.success) {
              showAlert('Berhasil!', res.success, 'success');
              $('#check-all').prop('checked', false);
              table.ajax.reload(null, false);
              updateMetrics();
            } else {
              showAlert('Gagal', res.error || 'Terjadi kesalahan.', 'error');
            }
          },
          error: function() {
            showAlert('Error', 'Gagal menghapus data.', 'error');
          }
        });
      }
    });
  });

  function updateMetrics() {
    $.get("{{ route('products.metrics') }}", function(data) {
      $('#metric-total').text(data.total);
      $('#metric-fragrance-oils').text(data.fragrance_oils);
      $('#metric-bottles').text(data.bottles);
      $('#metric-low-stock').text(data.low_stock);
    });
  }

  function escapeHtml(string) {
    if (!string) return '';
    return String(string).replace(/[&<>"'`=\\/]/g, function (s) {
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
