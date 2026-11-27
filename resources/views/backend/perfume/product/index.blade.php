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
              <a href="{{ route('products.add') }}" class="btn btn-primary btn-sm" title="{{ __('perfume.text_add') }}">
                <i class="fa fa-plus me-1"></i> {{ __('perfume.text_product_add') }}
              </a>
              <button type="button" id="button-delete" class="btn btn-danger btn-sm" title="Hapus Produk Terpilih">
                <i class="fa fa-trash me-1"></i> Hapus
              </button>
            </div>
          </div>

          <div class="ibox-body">
            <!-- Filter Bar -->
            <div class="row mb-3 bg-light p-3 rounded mx-0 border align-items-center" style="gap: 10px 0;">
              <div class="col-lg-2 col-md-4 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">Tipe Produk</label>
                <select id="filter-type" class="form-control form-control-sm">
                  <option value="">{{ __('perfume.text_all') }} Tipe</option>
                  <option value="fragrance_oil">{{ __('perfume.type_fragrance_oil') }}</option>
                  <option value="solvent">{{ __('perfume.type_solvent') }}</option>
                  <option value="bottle">{{ __('perfume.type_bottle') }}</option>
                  <option value="accessory">{{ __('perfume.type_accessory') }}</option>
                  <option value="finished_perfume">{{ __('perfume.type_finished_perfume') }}</option>
                </select>
              </div>

              <div class="col-lg-2 col-md-4 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">Produsen / Brand</label>
                <select id="filter-brand" class="form-control form-control-sm">
                  <option value="">{{ __('perfume.text_all') }} Brand</option>
                  @foreach ($brands as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-lg-2 col-md-4 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">Karakter Aroma</label>
                <select id="filter-profile" class="form-control form-control-sm">
                  <option value="">{{ __('perfume.text_all') }} Profil</option>
                  @foreach ($profiles as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-lg-2 col-md-4 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">Target Gender</label>
                <select id="filter-gender" class="form-control form-control-sm">
                  <option value="">{{ __('perfume.text_all') }} Gender</option>
                  <option value="unisex">Unisex</option>
                  <option value="male">Pria</option>
                  <option value="female">Wanita</option>
                </select>
              </div>

              <div class="col-lg-2 col-md-4 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">Status Stok</label>
                <select id="filter-stock" class="form-control form-control-sm">
                  <option value="">{{ __('perfume.text_all') }} Stok</option>
                  <option value="available">Tersedia Aman</option>
                  <option value="low">Menipis (Alert)</option>
                  <option value="out">Habis (0)</option>
                </select>
              </div>

              <div class="col-lg-2 col-md-4 col-sm-6">
                <label class="form-label small font-weight-bold mb-1">Status Aktif</label>
                <select id="filter-status" class="form-control form-control-sm">
                  <option value="all">{{ __('perfume.text_all') }} Status</option>
                  <option value="1">{{ __('perfume.text_active') }}</option>
                  <option value="0">{{ __('perfume.text_inactive') }}</option>
                </select>
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
                <div class="col-lg-4 col-md-6 col-12 text-end px-0">
                  <div class="input-group-icon">
                    <div class="input-icon"><i class="fa fa-search"></i></div>
                    <input type="text" id="input-search" placeholder="Cari nama parfum, kode SKU, notes aroma..." class="form-control form-control-sm"/>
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
          return '<img src=\"' + data + '\" class=\"rounded border p-1\" style=\"width: 44px; height: 44px; object-fit: contain; background: #fff;\" alt=\"Product\" onerror=\"this.onerror=null;this.src=\\'{{ Storage::url('uploads/images/no-image.png') }}\\';\">';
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
          let res = data;
          if (row.profile_badge) {
            res += '<div class=\"mt-1\">' + row.profile_badge + '</div>';
          }
          return res;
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
          return '<span class=\"text-success\">' + data + '</span><div class=\"small text-muted font-weight-normal\">/' + escapeHtml(row.unit_symbol) + '</div>';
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
      paginate: {
        first: "Awal",
        previous: "&laquo;",
        next: "&raquo;",
        last: "Akhir"
      }
    }
  });

  $('#filter-type, #filter-brand, #filter-profile, #filter-gender, #filter-stock, #filter-status').on('change', function() {
    table.ajax.reload();
  });

  let searchTimeout;
  $('#input-search').on('keyup', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function() {
      table.ajax.reload();
    }, 350);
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
          swal('Gagal', res.error || 'Terjadi kesalahan.', 'error');
        }
      },
      error: function() {
        swal('Error', 'Gagal menghubungi server.', 'error');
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
      swal('Pemberitahuan', 'Silakan pilih produk yang ingin dihapus dengan mencentang kotak.', 'info');
      return;
    }

    swal({
      title: 'Hapus Produk Terpilih?',
      text: 'Anda akan menghapus ' + selected.length + ' produk/bahan parfum. Data yang terkait tidak dapat dikembalikan!',
      type: 'warning',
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
              swal('Berhasil!', res.success, 'success');
              $('#check-all').prop('checked', false);
              table.ajax.reload(null, false);
              updateMetrics();
            } else {
              swal('Gagal', res.error || 'Terjadi kesalahan.', 'error');
            }
          },
          error: function() {
            swal('Error', 'Gagal menghapus data.', 'error');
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
