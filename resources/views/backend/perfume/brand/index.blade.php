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
            <div class="m-b-5">{{ __('perfume.metric_total_brands') }}</div>
            <i class="fa fa-tag widget-stat-icon"></i>
            <div><small>Semua Brand & Produsen</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-manufacturers">{{ $metrics['manufacturers'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_manufacturers') }}</div>
            <i class="fa fa-industry widget-stat-icon"></i>
            <div><small>Luzi, Mane, Iberchem, dll.</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-inspirations">{{ $metrics['inspirations'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.metric_inspirations') }}</div>
            <i class="fa fa-sparkles widget-stat-icon"></i>
            <div><small>Dior, Chanel, MFK, dll.</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-active">{{ $metrics['active'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.text_active') }}</div>
            <i class="fa fa-check-circle widget-stat-icon"></i>
            <div><small>Status Operasional Aktif</small></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Table Container -->
    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ml-auto d-flex align-items-center flex-wrap" style="gap: 8px;">
              <select id="input-type" class="form-control form-control-sm" style="width: auto; min-width: 170px;">
                <option value="">{{ __('perfume.text_all') }} {{ __('perfume.entry_brand_type') }}</option>
                <option value="manufacturer">{{ __('perfume.brand_type_manufacturer') }}</option>
                <option value="inspiration">{{ __('perfume.brand_type_inspiration') }}</option>
                <option value="both">{{ __('perfume.brand_type_both') }}</option>
              </select>

              <select id="input-status" class="form-control form-control-sm" style="width: auto; min-width: 130px;">
                <option value="all">{{ __('perfume.text_all') }} Status</option>
                <option value="1">{{ __('perfume.text_active') }}</option>
                <option value="0">{{ __('perfume.text_inactive') }}</option>
              </select>

              <a href="{{ route('brands.add') }}" class="btn btn-primary px-3 py-2" title="{{ __('perfume.text_add') }}" style="font-size: 14px; font-weight: 600;">
                <i class="fa fa-plus me-1"></i> {{ __('perfume.text_add') }}
              </a>

              <button type="button" id="button-delete" class="btn btn-danger px-3 py-2" title="Hapus Data Terpilih" style="font-size: 14px; font-weight: 600;">
                <i class="fa fa-trash me-1"></i> Hapus
              </button>
            </div>
          </div>

          <div class="ibox-body">
            <div class="table-responsive">
              <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
                <div class="col-sm-4 col-12 text-end px-0">
                  <div class="input-group-icon">
                    <div class="input-icon"><i class="fa fa-search"></i></div>
                    <input type="text" id="input-search" placeholder="{{ __('perfume.text_search') }}" class="form-control form-control-sm"/>
                  </div>
                </div>
              </div>

              <table id="table-brands" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="30" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th width="60" class="text-center">Logo</th>
                    <th>Nama Brand</th>
                    <th>Tipe Kategori</th>
                    <th>Negara Asal</th>
                    <th width="100" class="text-center">Status</th>
                    <th width="120" class="text-center">Aksi</th>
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

  const table = $('#table-brands').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[2, 'asc']],
    ajax: {
      url: "{{ route('brands.datatables') }}",
      type: "GET",
      data: function (d) {
        d.type = $('#input-type').val();
        d.status = $('#input-status').val();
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
          return '<input type="checkbox" name="selected[]" class="form-check-input item-check" value="' + data + '">';
        }
      },
      {
        data: 'logo_url',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data) {
          return '<img src="' + data + '" class="rounded border p-1" style="width: 44px; height: 44px; object-fit: contain; background: #fff;" alt="Logo" onerror="this.onerror=null;this.src=\'{{ Storage::url('uploads/images/no-image.png') }}\';">';
        }
      },
      {
        data: 'name',
        className: 'align-middle',
        render: function(data, type, row) {
          return '<a href="' + row.edit_url + '" class="font-weight-bold text-primary text-decoration-none">' + escapeHtml(data) + '</a>';
        }
      },
      {
        data: 'type_badge',
        orderable: false,
        className: 'align-middle',
        render: function(data) {
          return data;
        }
      },
      {
        data: 'country',
        className: 'align-middle',
        render: function(data) {
          return '<i class="fa fa-globe text-muted me-1"></i> ' + escapeHtml(data);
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
          return '<button type="button" class="btn btn-xs ' + badgeClass + ' btn-toggle-status" data-key="' + row.primary_key + '"><i class="fa ' + icon + ' me-1"></i> ' + label + '</button>';
        }
      },
      {
        data: 'edit_url',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<a href="' + data + '" class="btn btn-sm btn-outline-primary py-1 px-2" title="Ubah Data"><i class="fa fa-pencil"></i> Ubah</a>';
        }
      }
    ],
    language: {
      processing: "Memuat data...",
      emptyTable: "Belum ada data brand / produsen.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
      infoEmpty: "Menampilkan 0 data",
      paginate: {
        first: "Awal",
        previous: "&laquo;",
        next: "&raquo;",
        last: "Akhir"
      }
    }
  });

  $('#input-type, #input-status').on('change', function() {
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
      url: "{{ route('brands.toggle.status') }}",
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
      swal('Pemberitahuan', 'Silakan pilih data yang ingin dihapus dengan mencentang kotak.', 'info');
      return;
    }

    swal({
      title: 'Hapus Brand Terpilih?',
      text: 'Anda akan menghapus ' + selected.length + ' data brand. Tindakan ini tidak dapat dibatalkan!',
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then(function(result) {
      if (result.value) {
        $.ajax({
          url: "{{ route('brands.delete') }}",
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
    $.get("{{ route('brands.metrics') }}", function(data) {
      $('#metric-total').text(data.total);
      $('#metric-manufacturers').text(data.manufacturers);
      $('#metric-inspirations').text(data.inspirations);
      $('#metric-active').text(data.active);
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
