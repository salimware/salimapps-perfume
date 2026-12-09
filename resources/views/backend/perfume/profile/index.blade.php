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
  .profile-search-box .input-group-text {
    background-color: #fff;
    border-color: #cbd5e1;
    border-right: 0;
    border-radius: 6px 0 0 6px;
    color: #64748b;
  }
  .profile-search-box .form-control {
    min-height: 38px;
    border-color: #cbd5e1;
    border-left: 0;
    font-size: 13.5px;
  }
  .profile-search-box .form-control:focus {
    box-shadow: none;
    border-color: #cbd5e1;
  }
  .profile-search-box .input-group:focus-within {
    border-radius: 6px;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
  }
  .profile-search-box .input-group:focus-within .input-group-text,
  .profile-search-box .input-group:focus-within .form-control,
  .profile-search-box .input-group:focus-within .btn {
    border-color: #6366f1;
  }
  .profile-search-box #button-clear-search {
    border-color: #cbd5e1;
    border-radius: 0 6px 6px 0;
    background-color: #fff;
    color: #64748b;
  }
  .profile-search-box #button-clear-search:hover {
    background-color: #f1f5f9;
    color: #0f172a;
  }
  /* Sembunyikan kotak pencarian bawaan DataTables agar tidak duplikat */
  #table-profiles_filter {
    display: none !important;
  }
  #table-profiles_length label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #475569;
    margin-bottom: 10px;
  }
  #table-profiles_length select {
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
  #table-profiles_length select:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    outline: none;
  }
  /* Perapian tabel & badge */
  #table-profiles thead th {
    background-color: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .02em;
    vertical-align: middle;
    white-space: nowrap;
  }
  #table-profiles tbody td {
    vertical-align: middle;
    font-size: 13.5px;
  }
  #table-profiles .badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.25;
    white-space: nowrap;
  }
  #table-profiles code {
    background: #f1f5f9;
    color: #be123c;
    padding: 3px 7px;
    border-radius: 4px;
    font-size: 12px;
  }
  /* Tombol aksi pada header kartu */
  .ibox-head .profile-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px;
  }
  .profile-actions .btn {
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
  .profile-actions .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, .18);
  }
  @media (max-width: 575.98px) {
    .ibox-head .profile-actions {
      width: 100%;
      justify-content: flex-start;
      margin-top: 8px;
    }
    .profile-actions .btn {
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
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2>
            <div class="m-b-5">Total Profil Aroma</div>
            <i class="fa fa-sparkles widget-stat-icon"></i>
            <div><small>Woody, Floral, Fresh, Oriental, dll.</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-active">{{ $metrics['active'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.text_active') }}</div>
            <i class="fa fa-check-circle widget-stat-icon"></i>
            <div><small>Aktif digunakan dalam katalog</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-inactive">{{ $metrics['inactive'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.text_inactive') }}</div>
            <i class="fa fa-pause-circle widget-stat-icon"></i>
            <div><small>Tidak aktif / Diarsipkan</small></div>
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
            <div class="ibox-tools">
              <div class="profile-actions">
                <a href="{{ route('fragrance-profiles.add') }}" class="btn btn-primary" title="{{ __('perfume.text_add') }}">
                  <i class="fa fa-plus"></i> {{ __('perfume.text_profile_add') }}
                </a>
                <button type="button" id="button-delete" class="btn btn-danger" title="Hapus Data Terpilih">
                  <i class="fa fa-trash"></i> Hapus
                </button>
              </div>
            </div>
          </div>

          <div class="ibox-body">
            <!-- Filter & Search Toolbar -->
            <div class="filter-toolbar mb-3">
              <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                <div class="filter-toolbar-title">
                  <i class="fa fa-sliders text-primary me-1"></i>
                  Filter &amp; Pencarian Profil Aroma
                </div>
                <div class="d-flex align-items-center" style="gap: 10px;">
                  <span id="search-result-info" class="small text-muted">
                    <i class="fa fa-database me-1"></i> <span id="search-result-count">0</span> profil ditemukan
                  </span>
                  <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-rotate-left me-1"></i> Reset Filter
                  </button>
                </div>
              </div>

              <div class="row align-items-end">
                <div class="col-lg-4 col-md-5 col-sm-12 mb-2 mb-md-0">
                  <label for="input-status" class="small font-weight-bold text-muted mb-1">Status Aktif</label>
                  <select id="input-status" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_all') }} Status">
                    <option value="all">{{ __('perfume.text_all') }} Status</option>
                    <option value="1">{{ __('perfume.text_active') }}</option>
                    <option value="0">{{ __('perfume.text_inactive') }}</option>
                  </select>
                </div>

                <div class="col-lg-8 col-md-7 col-sm-12 mb-0">
                  <label for="input-search" class="small font-weight-bold text-muted mb-1">Pencarian</label>
                  <div class="profile-search-box">
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-search"></i></span>
                      <input type="text" id="input-search" placeholder="Cari nama karakter aroma, slug, atau deskripsi..." class="form-control" autocomplete="off" />
                      <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="Bersihkan pencarian">
                        <i class="fa fa-times"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table id="table-profiles" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="30" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th width="60" class="text-center">Urutan</th>
                    <th>Nama Karakter Aroma</th>
                    <th>Badge Tampilan</th>
                    <th>Slug URL</th>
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

  // SweetAlert2: gunakan Swal.fire() (swal() global tidak tersedia di v9+), fallback ke alert()
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  const table = $('#table-profiles').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[1, 'asc']],
    ajax: {
      url: "{{ route('fragrance-profiles.datatables') }}",
      type: "GET",
      data: function (d) {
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
        data: 'sort_order',
        className: 'text-center align-middle font-weight-bold',
        render: function(data) {
          return data;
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
        data: 'badge',
        orderable: false,
        className: 'align-middle',
        render: function(data) {
          return data;
        }
      },
      {
        data: 'slug',
        className: 'align-middle text-muted',
        render: function(data) {
          return '<code>' + escapeHtml(data) + '</code>';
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
      emptyTable: "Belum ada data profil aroma.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
      infoEmpty: "Menampilkan 0 data",
      zeroRecords: "Tidak ada profil aroma yang cocok dengan filter/pencarian Anda.",
      lengthMenu: "Tampilkan _MENU_ data",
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
      $('#check-all').prop('checked', false);
    }
  });

  // Inisialisasi select filter dengan bootstrap-select (selectpicker)
  $('.filter-toolbar .selectpicker').selectpicker();

  $('#input-status').on('changed.bs.select', function() {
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

  $('#check-all').on('change', function() {
    $('.item-check').prop('checked', $(this).is(':checked'));
  });

  $(document).on('click', '.btn-toggle-status', function() {
    const btn = $(this);
    const key = btn.data('key');
    btn.prop('disabled', true);

    $.ajax({
      url: "{{ route('fragrance-profiles.toggle.status') }}",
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
      showAlert('Pemberitahuan', 'Silakan centang profil aroma yang ingin dihapus.', 'info');
      return;
    }

    Swal.fire({
      title: 'Hapus Profil Aroma Terpilih?',
      text: 'Anda akan menghapus ' + selected.length + ' data profil aroma.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then(function(result) {
      if (result.value) {
        $.ajax({
          url: "{{ route('fragrance-profiles.delete') }}",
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
    $.get("{{ route('fragrance-profiles.metrics') }}", function(data) {
      $('#metric-total').text(data.total);
      $('#metric-active').text(data.active);
      $('#metric-inactive').text(data.inactive);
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
