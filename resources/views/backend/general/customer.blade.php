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
            <div class="ml-auto d-flex align-items-center flex-wrap" style="gap: 8px;">
              <select name="filter" id="input-filter" class="form-control form-select form-control-sm" style="width: auto; min-width: 140px;">
                <option value="0">{{ __('customer.text_show_all') }}</option>
                <option value="1">{{ __('customer.text_active') }}</option>
                <option value="2">{{ __('customer.text_not_active') }}</option>
              </select>
              <button type="button" id="button-export" class="btn btn-success btn-sm" data-toggle="tooltip" title="{{ __('customer.button_export') }}">
                <i class="fa-solid fa-file-csv me-1"></i> {{ __('customer.button_export') }}
              </button>
              <a href="{{ route('customers.add') }}" id="button-add" data-toggle="tooltip" title="{{ __('customer.button_add') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus me-1"></i> {{ __('customer.button_add') }}
              </a>
              <button type="button" id="button-delete" data-toggle="tooltip" title="{{ __('customer.button_delete') }}" class="btn btn-danger btn-sm">
                <i class="fa-solid fa-trash-can me-1"></i> {{ __('customer.button_delete') }}
              </button>
            </div>
          </div>

          <div class="ibox-body" id="form-body">
            <div class="table-responsive">
              <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;" class="container-fluid px-0">
                <div class="col-sm-4 col-12 text-end">
                  <div class="form-group mb-0">
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                      </div>
                      <input type="text" name="search" id="input-search" placeholder="{{ __('customer.text_search') }}" class="form-control form-control-sm"/>
                    </div>
                  </div>
                </div>
              </div>

              <table id="table-customers" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="30" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th width="50" class="text-center">{{ __('customer.column_image') }}</th>
                    <th>{{ __('customer.column_name') }}</th>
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
    dom: 'rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
    language: {
      emptyTable: "Belum ada data pelanggan yang terdaftar.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pelanggan",
      infoEmpty: "Menampilkan 0 sampai 0 dari 0 pelanggan",
      infoFiltered: "(disaring dari _MAX_ total pelanggan)",
      paginate: {
        previous: '<i class="fa fa-angle-left"></i>',
        next: '<i class="fa fa-angle-right"></i>'
      }
    }
  });

  // Filter change
  $('#input-filter').on('change', function() {
    table.ajax.reload();
  });

  // Live search
  let searchTimer;
  $('#input-search').on('keyup', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
      table.ajax.reload();
    }, 350);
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
