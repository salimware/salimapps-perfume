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
  .customer-search-box .input-group-text {
    background-color: #fff;
    border-color: #cbd5e1;
    border-right: 0;
    border-radius: 6px 0 0 6px;
    color: #64748b;
  }
  .customer-search-box .form-control {
    min-height: 38px;
    border-color: #cbd5e1;
    border-left: 0;
    font-size: 13.5px;
  }
  .customer-search-box .form-control:focus {
    box-shadow: none;
    border-color: #cbd5e1;
  }
  .customer-search-box .input-group:focus-within {
    border-radius: 6px;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
  }
  .customer-search-box .input-group:focus-within .input-group-text,
  .customer-search-box .input-group:focus-within .form-control,
  .customer-search-box .input-group:focus-within .btn {
    border-color: #6366f1;
  }
  .customer-search-box #button-clear-search {
    border-color: #cbd5e1;
    border-radius: 0 6px 6px 0;
    background-color: #fff;
    color: #64748b;
  }
  .customer-search-box #button-clear-search:hover {
    background-color: #f1f5f9;
    color: #0f172a;
  }
  /* Sembunyikan kotak pencarian bawaan DataTables agar tidak duplikat */
  #table-customers_filter {
    display: none !important;
  }
  #table-customers_length label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #475569;
    margin-bottom: 10px;
  }
  #table-customers_length select {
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
  #table-customers_length select:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    outline: none;
  }
  /* Perapian tabel & badge */
  #table-customers thead th {
    background-color: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .02em;
    vertical-align: middle;
    white-space: nowrap;
  }
  #table-customers tbody td {
    vertical-align: middle;
    font-size: 13.5px;
  }
  #table-customers .badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 9px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.25;
    white-space: nowrap;
  }
  /* Tombol aksi pada header kartu */
  .ibox-head .customer-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px;
  }
  .customer-actions .btn {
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
  .customer-actions .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, .18);
  }
  @media (max-width: 575.98px) {
    .ibox-head .customer-actions {
      width: 100%;
      justify-content: flex-start;
      margin-top: 8px;
    }
    .customer-actions .btn {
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
            @if ($breadcrumb['href'] !== '')
            <li class="breadcrumb-item">
              <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
            </li>
            @else
            <li class="breadcrumb-item active">{{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}</li>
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
            <div class="m-b-5">{{ __('customer.metric_total') }}</div>
            <i class="fa-solid fa-users widget-stat-icon"></i>
            <div><small>{{ __('customer.text_customer_list') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-active">{{ $metrics['active'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('customer.metric_active') }}</div>
            <i class="fa-solid fa-user-check widget-stat-icon"></i>
            <div><small>{{ __('customer.entry_active') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-inactive">{{ $metrics['inactive'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('customer.metric_inactive') }}</div>
            <i class="fa-solid fa-user-xmark widget-stat-icon"></i>
            <div><small>{{ __('customer.entry_not_active') }}</small></div>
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
              <div class="customer-actions">
                <button type="button" id="button-export" class="btn btn-success" title="{{ __('customer.button_export') }}">
                  <i class="fa-solid fa-file-csv"></i> {{ __('customer.button_export') }}
                </button>
                <a href="{{ route('customers.add') }}" id="button-add" class="btn btn-primary" title="{{ __('customer.button_add') }}">
                  <i class="fa fa-plus"></i> {{ __('customer.button_add') }}
                </a>
                <button type="button" id="button-delete" class="btn btn-danger" title="{{ __('customer.button_delete') }}">
                  <i class="fa-solid fa-trash-can"></i> {{ __('customer.button_delete') }}
                </button>
              </div>
            </div>
          </div>

          <div class="ibox-body" id="form-body">
            <!-- Filter & Search Toolbar -->
            <div class="filter-toolbar mb-3">
              <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                <div class="filter-toolbar-title">
                  <i class="fa fa-sliders text-primary me-1"></i>
                  Filter &amp; Pencarian Pelanggan
                </div>
                <div class="d-flex align-items-center" style="gap: 10px;">
                  <span id="search-result-info" class="small text-muted">
                    <i class="fa fa-database me-1"></i> <span id="search-result-count">0</span> pelanggan ditemukan
                  </span>
                  <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-rotate-left me-1"></i> Reset Filter
                  </button>
                </div>
              </div>

              <div class="row align-items-end">
                <div class="col-lg-4 col-md-5 col-sm-12 mb-2 mb-md-0">
                  <label for="input-filter" class="small font-weight-bold text-muted mb-1">Status Pelanggan</label>
                  <select name="filter" id="input-filter" class="selectpicker form-control" data-width="100%" title="{{ __('customer.text_show_all') }}">
                    <option value="0">{{ __('customer.text_show_all') }}</option>
                    <option value="1">{{ __('customer.text_active') }}</option>
                    <option value="2">{{ __('customer.text_not_active') }}</option>
                  </select>
                </div>

                <div class="col-lg-8 col-md-7 col-sm-12 mb-0">
                  <label for="input-search" class="small font-weight-bold text-muted mb-1">Pencarian</label>
                  <div class="customer-search-box">
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                      <input type="text" name="search" id="input-search" placeholder="Cari nama pelanggan, email, atau nomor telepon..." class="form-control" autocomplete="off" />
                      <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="Bersihkan pencarian">
                        <i class="fa fa-times"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table id="table-customers" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="30" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th width="50" class="text-center">{{ __('customer.column_image') }}</th>
                    <th>{{ __('customer.column_name') }}</th>
                    <th>{{ __('customer.column_segment') }}</th>
                    <th>{{ __('customer.column_email') }}</th>
                    <th>{{ __('customer.column_phone') }}</th>
                    <th width="110" class="text-center">{{ __('customer.column_status') }}</th>
                    <th width="130" class="text-center">{{ __('customer.column_action') }}</th>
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

  const table = $('#table-customers').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[2, 'asc']],
    ajax: {
      url: "{{ route('customers.datatables') }}",
      type: "GET",
      data: function (d) {
        d.filter = $('#input-filter').val();
        d.search.value = $('#input-search').val();
      }
    },
    columns: [
      {
        data: 'customer_id',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<input type="checkbox" name="selected[]" class="form-check-input item-check" value="' + row.customer_id + '">';
        }
      },
      {
        data: 'image',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<img src="' + data + '" class="rounded-circle border" style="width: 38px; height: 38px; object-fit: cover;" alt="Avatar" onerror="this.onerror=null;this.src=\'{{ Storage::url('uploads/images/no-image.png') }}\';">';
        }
      },
      {
        data: 'customer_name',
        name: 'customers.customer_name',
        className: 'align-middle',
        render: function(data, type, row) {
          return '<a href="' + row.edit + '" class="font-weight-bold text-dark text-decoration-none">' + escapeHtml(data) + '</a>';
        }
      },
      {
        data: 'segment_name',
        name: 'customer_segments.name',
        className: 'align-middle',
        render: function(data, type, row) {
          if (!data || data === '-') return '<span class="text-muted">-</span>';
          return '<span class="badge bg-primary-subtle text-primary-emphasis">' + escapeHtml(data) + '</span>';
        }
      },
      {
        data: 'email',
        name: 'customers.email',
        className: 'align-middle',
        render: function(data) {
          if (!data || data === '-') return '<span class="text-muted">-</span>';
          return '<a href="mailto:' + data + '" class="text-primary text-decoration-none"><i class="fa-regular fa-envelope me-1"></i>' + escapeHtml(data) + '</a>';
        }
      },
      {
        data: 'phone',
        name: 'customers.phone',
        className: 'align-middle',
        render: function(data, type, row) {
          if (!data || data === '-') return '<span class="text-muted">-</span>';
          if (row.wa_url) {
            return '<a href="' + row.wa_url + '" target="_blank" class="badge bg-success text-white text-decoration-none" title="Chat via WhatsApp"><i class="fa-brands fa-whatsapp me-1"></i>' + escapeHtml(data) + '</a>';
          }
          return '<span class="text-muted">' + escapeHtml(data) + '</span>';
        }
      },
      {
        data: 'status',
        name: 'customers.status',
        className: 'text-center align-middle',
        render: function(data, type, row) {
          const isActive = parseInt(data) === 1;
          const badgeClass = isActive ? 'btn-success' : 'btn-secondary';
          const icon = isActive ? 'fa-check' : 'fa-pause';
          const label = isActive ? "{{ __('customer.text_active') }}" : "{{ __('customer.text_not_active') }}";
          const tooltip = isActive ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan';

          return '<button type="button" class="btn btn-sm ' + badgeClass + ' status-toggle" data-key="' + row.primary_key + '" data-name="' + escapeHtml(row.customer_name) + '" title="' + tooltip + '" style="font-size: 11px; padding: 3px 8px; border-radius: 12px;">' +
                 '<i class="fa ' + icon + ' me-1"></i> ' + label +
                 '</button>';
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          let buttons = '<div class="btn-group btn-group-sm" role="group">';
          buttons += '<a href="' + row.edit + '" class="btn btn-outline-primary" title="{{ __('customer.text_edit') }}"><i class="fa fa-pen"></i></a>';
          if (row.wa_url) {
            buttons += '<a href="' + row.wa_url + '" target="_blank" class="btn btn-outline-success" title="{{ __('customer.text_reply_wa') }}"><i class="fa-brands fa-whatsapp"></i></a>';
          }
          if (row.email && row.email !== '-') {
            buttons += '<a href="mailto:' + row.email + '" class="btn btn-outline-info" title="{{ __('customer.text_reply_email') }}"><i class="fa fa-envelope"></i></a>';
          }
          buttons += '<button type="button" class="btn btn-outline-danger btn-delete-one" data-id="' + row.customer_id + '" data-name="' + escapeHtml(row.customer_name) + '" title="{{ __('customer.button_delete') }}"><i class="fa fa-trash"></i></button>';
          buttons += '</div>';
          return buttons;
        }
      }
    ],
    dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"l>rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
    language: {
      processing: "Memuat data pelanggan...",
      emptyTable: "Belum ada data pelanggan yang terdaftar.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pelanggan",
      infoEmpty: "Menampilkan 0 sampai 0 dari 0 pelanggan",
      infoFiltered: "(disaring dari _MAX_ total pelanggan)",
      zeroRecords: "Tidak ada pelanggan yang cocok dengan filter/pencarian Anda.",
      lengthMenu: "Tampilkan _MENU_ pelanggan",
      paginate: {
        previous: '<i class="fa fa-angle-left"></i>',
        next: '<i class="fa fa-angle-right"></i>'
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

  // Filter change
  $('#input-filter').on('changed.bs.select', function() {
    table.ajax.reload();
  });

  // Live search
  let searchTimer;
  $('#input-search').on('keyup input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
      table.ajax.reload();
    }, 350);
  });

  // Clear search
  $('#button-clear-search').on('click', function() {
    if ($('#input-search').val() === '') {
      return;
    }
    $('#input-search').val('').trigger('focus');
    table.ajax.reload();
  });

  // Reset filter & search
  $('#button-reset-filter').on('click', function() {
    $('#input-search').val('');
    $('.filter-toolbar .selectpicker').each(function() {
      const $el = $(this);
      $el.val($el.find('option').first().val() || '0');
      $el.selectpicker('refresh');
    });
    table.ajax.reload();
  });

  // Check all
  $('#check-all').on('change', function() {
    $('.item-check').prop('checked', $(this).is(':checked'));
  });

  $(document).on('change', '.item-check', function() {
    if (!$(this).is(':checked')) {
      $('#check-all').prop('checked', false);
    } else {
      const allChecked = $('.item-check:checked').length === $('.item-check').length;
      $('#check-all').prop('checked', allChecked);
    }
  });

  // Export CSV
  $('#button-export').on('click', function() {
    const filter = $('#input-filter').val();
    window.location.href = "{{ route('customers.export') }}?filter=" + encodeURIComponent(filter);
  });

  // Quick Status Toggle
  $(document).on('click', '.status-toggle', function() {
    const $btn = $(this);
    const key = $btn.data('key');
    const name = $btn.data('name');
    $btn.prop('disabled', true);

    $.ajax({
      url: "{{ route('customers.toggle.status') }}",
      type: "POST",
      data: {
        _token: token,
        primary_key: key
      },
      dataType: "json",
      success: function(res) {
        $btn.prop('disabled', false);
        if (res.status === 'success') {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: res.message,
            showConfirmButton: false,
            timer: 1500
          });
          table.ajax.reload(null, false);
          if (res.metrics) updateMetricsUI(res.metrics);
        }
      },
      error: function() {
        $btn.prop('disabled', false);
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memperbarui status pelanggan.' });
      }
    });
  });

  // Delete Single
  $(document).on('click', '.btn-delete-one', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');

    Swal.fire({
      title: "{{ __('customer.text_confirm') }}",
      html: "Apakah Anda yakin ingin menghapus pelanggan <strong>" + escapeHtml(name) + "</strong>?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: "{{ __('customer.button_delete') }}",
      cancelButtonText: "{{ __('customer.button_cancel') }}"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteCustomers([id]);
      }
    });
  });

  // Bulk Delete
  $('#button-delete').on('click', function() {
    const selected = [];
    $('.item-check:checked').each(function() {
      selected.push($(this).val());
    });

    if (selected.length === 0) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: "{{ __('customer.error_selected') }}"
      });
      return;
    }

    Swal.fire({
      title: "{{ __('customer.text_confirm') }}",
      text: "{{ __('customer.text_confirm_delete') }} (" + selected.length + " data)",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: "{{ __('customer.button_delete') }}",
      cancelButtonText: "{{ __('customer.button_cancel') }}"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteCustomers(selected);
      }
    });
  });

  function deleteCustomers(selectedIds) {
    $.ajax({
      url: "{{ route('customers.delete') }}",
      type: "POST",
      data: {
        _token: token,
        selected: selectedIds
      },
      dataType: "json",
      success: function(res) {
        if (res.status === 'success') {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: res.message,
            showConfirmButton: false,
            timer: 1500
          });
          $('#check-all').prop('checked', false);
          table.ajax.reload();
          if (res.metrics) updateMetricsUI(res.metrics);
        } else {
          Swal.fire({ icon: 'error', title: 'Oops...', text: res.message });
        }
      },
      error: function() {
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menghapus data.' });
      }
    });
  }

  function updateMetricsUI(metrics) {
    if (metrics.total !== undefined) $('#metric-total').text(metrics.total);
    if (metrics.active !== undefined) $('#metric-active').text(metrics.active);
    if (metrics.inactive !== undefined) $('#metric-inactive').text(metrics.inactive);
  }

  function escapeHtml(text) {
    if (!text) return '';
    const map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
  }
});
</script>
@endpush
