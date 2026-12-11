@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  #table-users-length-wrapper .dataTables_length,
  .dataTables_length {
    margin-bottom: 0 !important;
  }
  #table-users-length-wrapper .dataTables_length label,
  .dataTables_length label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 0;
    font-size: 13px;
    color: #495057;
    font-weight: 500;
  }
  #table-users-length-wrapper .dataTables_length select,
  .dataTables_length select {
    display: inline-block;
    width: auto !important;
    min-width: 65px;
    height: 32px;
    padding: 2px 8px;
    font-size: 13px;
    color: #495057;
    border: 1px solid #ced4da;
    border-radius: 4px;
    background-color: #fff;
    cursor: pointer;
  }
  #table-users-length-wrapper .dataTables_length select:focus,
  .dataTables_length select:focus {
    border-color: #3b82f6;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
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
            <div class="m-b-5">{{ __('user.metric_total') }}</div>
            <i class="fa-solid fa-users-gear widget-stat-icon"></i>
            <div><small>{{ __('user.user_list') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-active">{{ $metrics['active'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('user.metric_active') }}</div>
            <i class="fa-solid fa-user-check widget-stat-icon"></i>
            <div><small>{{ __('user.entry_active') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-inactive">{{ $metrics['inactive'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('user.metric_inactive') }}</div>
            <i class="fa-solid fa-user-lock widget-stat-icon"></i>
            <div><small>{{ __('user.entry_not_active') }}</small></div>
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
              {{-- Filter Status --}}
              <select name="status" id="input-filter-status" class="form-control form-select form-control-sm" style="width: auto; min-width: 130px;">
                <option value="0">{{ __('user.text_show_all') }}</option>
                <option value="1">{{ __('user.entry_active') }}</option>
                <option value="2">{{ __('user.entry_not_active') }}</option>
              </select>

              {{-- Filter Group --}}
              <select name="group" id="input-filter-group" class="form-control form-select form-control-sm" style="width: auto; min-width: 150px;">
                <option value="0">{{ __('user.text_all_groups') }}</option>
                @foreach ($usergroups as $ug)
                <option value="{{ $ug->user_group_id }}">{{ $ug->user_group_name }}</option>
                @endforeach
              </select>

              {{-- Export CSV --}}
              <button type="button" id="button-export" class="btn btn-success btn-sm" data-toggle="tooltip" title="{{ __('user.button_export') }}">
                <i class="fa-solid fa-file-csv me-1"></i> {{ __('user.button_export') }}
              </button>

              {{-- Add User --}}
              <a href="{{ route('users.add') }}" id="button-add" data-toggle="tooltip" title="{{ __('user.button_add') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus me-1"></i> {{ __('user.button_add') }}
              </a>

              {{-- Bulk Delete --}}
              <button type="button" id="button-delete" data-toggle="tooltip" title="{{ __('user.button_delete') }}" class="btn btn-danger btn-sm">
                <i class="fa-solid fa-trash-can me-1"></i> {{ __('user.button_delete') }}
              </button>
            </div>
          </div>

          <div class="ibox-body" id="form-body">
            <!-- Table Controls: dataTables_length and Search on single line -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div id="table-users-length-wrapper" class="d-flex align-items-center"></div>
              <div class="d-flex align-items-center" style="min-width: 250px; max-width: 320px;">
                <div class="input-group-icon w-100">
                  <div class="input-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                  </div>
                  <input type="text" name="search" id="input-search" placeholder="{{ __('user.text_search') }}" class="form-control form-control-sm" autocomplete="off"/>
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table id="table-users" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th style="width: 35px;" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th style="width: 50px;">{{ __('user.column_image') }}</th>
                    <th>{{ __('user.column_username') }}</th>
                    <th>{{ __('user.column_email') }}</th>
                    <th>{{ __('user.column_phone') }}</th>
                    <th>{{ __('user.column_usergroup') }}</th>
                    <th>{{ __('perfume.text_location') }}</th>
                    <th style="width: 90px;" class="text-center">{{ __('user.column_status') }}</th>
                    <th style="width: 130px;" class="text-center">{{ __('user.column_action') }}</th>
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
  const globalLabel = @json(__('user.location_all_short'));
  const emailLabel = @json(__('user.text_send_email'));
  const chatLabel = @json(__('user.text_chat'));
  const activeLabel = @json(__('user.entry_active'));
  const inactiveLabel = @json(__('user.entry_not_active'));
  const toggleStatusLabel = @json(__('user.text_toggle_status'));
  const editLabel = @json(__('user.button_edit'));
  const deleteLabel = @json(__('user.button_delete'));
  const deleteConfirmLabel = @json(__('user.confirm_delete'));
  const impersonateLabel = @json(__('user.text_impersonate'));
  const impersonateConfirmTitle = @json(__('user.text_impersonate_confirm_title'));
  const impersonateConfirmTemplate = @json(__('user.text_impersonate_confirm'));

  const table = $('#table-users').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    searching: false,
    pageLength: 10,
    order: [[2, 'asc']],
    initComplete: function() {
      moveLengthToToolbar();
    },
    ajax: {
      url: "{{ route('users.datatables') }}",
      type: "GET",
      data: function(d) {
        d.search = { value: $('#input-search').val() };
        d.status = $('#input-filter-status').val();
        d.group  = $('#input-filter-group').val();
      }
    },
    columns: [
      {
        data: 'user_id',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<input type="checkbox" class="form-check-input item-check" value="' + row.primary_key + '">';
        }
      },
      {
        data: 'image',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<img src="' + escapeHtml(data) + '" class="rounded-circle border shadow-sm" style="width: 42px; height: 42px; object-fit: cover;" alt="Avatar">';
        }
      },
      {
        data: 'user_name',
        className: 'align-middle',
        render: function(data, type, row) {
          let html = '<div class="fw-bold text-dark">' + escapeHtml(data) + '</div>';
          if (row.full_name) {
            html += '<small class="text-muted"><i class="fa fa-id-card me-1"></i>' + escapeHtml(row.full_name) + '</small>';
          }
          return html;
        }
      },
      {
        data: 'email',
        className: 'align-middle',
        render: function(data, type, row) {
          if (!data) return '<span class="text-muted">-</span>';
          return '<a href="mailto:' + escapeHtml(data) + '" class="text-primary text-decoration-none" title="' + escapeHtml(emailLabel) + '"><i class="fa-solid fa-envelope me-1 text-muted"></i>' + escapeHtml(data) + '</a>';
        }
      },
      {
        data: 'phone',
        className: 'align-middle',
        render: function(data, type, row) {
          if (!data) return '<span class="text-muted">-</span>';
          
          let cleanPhone = data.replace(/[^0-9]/g, '');
          if (cleanPhone.startsWith('0')) {
            cleanPhone = '62' + cleanPhone.substring(1);
          } else if (!cleanPhone.startsWith('62')) {
            cleanPhone = '62' + cleanPhone;
          }

          const waUrl = 'https://wa.me/' + cleanPhone + '?text=' + encodeURIComponent('Halo ' + (row.full_name || row.user_name) + ',');
          return '<div class="d-flex align-items-center gap-2">' +
                 '<span>' + escapeHtml(data) + '</span>' +
                 '<a href="' + waUrl + '" target="_blank" class="badge bg-success text-white text-decoration-none px-2 py-1" title="' + escapeHtml(chatLabel) + '">' +
                 '<i class="fa-brands fa-whatsapp"></i> ' + escapeHtml(chatLabel) + '</a>' +
                 '</div>';
        }
      },
      {
        data: 'user_group_name',
        className: 'align-middle',
        render: function(data, type, row) {
          return '<span class="badge bg-secondary px-2 py-1"><i class="fa-solid fa-shield-halved me-1"></i>' + escapeHtml(data) + '</span>';
        }
      },
      {
        data: 'location_name',
        className: 'align-middle',
        render: function(data, type, row) {
          const names = Array.isArray(row.location_names) ? row.location_names : (data ? [data] : []);
          if (names.length === 0) {
            return '<span class="badge bg-light text-dark border px-2 py-1"><i class="fa-solid fa-globe me-1"></i>' + escapeHtml(globalLabel) + ' (' + escapeHtml(row.role || 'admin') + ')</span>';
          }
          const label = names.map(escapeHtml).join(', ');
          const extra = names.length > 1 ? ' <span class="badge bg-primary text-white ms-1">' + names.length + '</span>' : '';
          return '<span class="badge bg-info text-white px-2 py-1"><i class="fa-solid fa-location-dot me-1"></i>' + label + '</span>' + extra;
        }
      },
      {
        data: 'status',
        className: 'text-center align-middle',
        render: function(data, type, row) {
          const isActive = parseInt(data) === 1;
          const badgeClass = isActive ? 'btn-success' : 'btn-outline-danger';
          const icon = isActive ? 'fa-check' : 'fa-xmark';
          const text = isActive ? activeLabel : inactiveLabel;
          return '<button type="button" class="btn btn-sm status-toggle ' + badgeClass + ' py-0 px-2" data-key="' + row.primary_key + '" data-name="' + escapeHtml(row.user_name) + '" title="' + escapeHtml(toggleStatusLabel) + '">' +
                 '<i class="fa-solid ' + icon + ' me-1"></i>' + text +
                 '</button>';
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          const impersonateButton = row.can_impersonate
            ? '<button type="button" class="btn btn-outline-warning btn-impersonate" data-key="' + row.primary_key + '" data-name="' + escapeHtml(row.full_name || row.user_name) + '" title="' + escapeHtml(impersonateLabel) + '"><i class="fa-solid fa-user-secret"></i></button>'
            : '';
          return '<div class="btn-group btn-group-sm">' +
                 impersonateButton +
                 '<a href="' + row.edit + '" class="btn btn-outline-primary" title="' + escapeHtml(editLabel) + '"><i class="fa fa-pencil"></i></a>' +
                 '<button type="button" class="btn btn-outline-danger btn-delete-one" data-key="' + row.primary_key + '" data-name="' + escapeHtml(row.user_name) + '" title="' + escapeHtml(deleteLabel) + '"><i class="fa-solid fa-trash-can"></i></button>' +
                 '</div>';
        }
      }
    ]
  });

  // Move DataTables length select into the custom toolbar row
  function moveLengthToToolbar() {
    if ($('#table-users_length').length && $('#table-users-length-wrapper').length) {
      const $firstRow = $('#table-users_wrapper > .row:first-child');
      $('#table-users_length').appendTo('#table-users-length-wrapper');
      if ($firstRow.find('#table-users_length').length === 0 && $firstRow.text().trim() === '') {
        $firstRow.remove();
      }
    }
  }
  moveLengthToToolbar();

  // Search input with debounce
  let searchTimer;
  $('#input-search').on('keyup', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
      table.ajax.reload();
    }, 400);
  });

  // Filter change
  $('#input-filter-status, #input-filter-group').on('change', function() {
    table.ajax.reload();
  });

  // Check all
  $('#check-all').on('change', function() {
    $('.item-check').prop('checked', $(this).is(':checked'));
  });

  $(document).on('change', '.item-check', function() {
    if (!$(this).is(':checked')) {
      $('#check-all').prop('checked', false);
    } else if ($('.item-check:checked').length === $('.item-check').length) {
      $('#check-all').prop('checked', true);
    }
  });

  // Quick Status Toggle
  $(document).on('click', '.status-toggle', function() {
    const $btn = $(this);
    const key = $btn.data('key');
    $btn.prop('disabled', true);

    $.ajax({
      url: "{{ route('users.toggle.status') }}",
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
        } else {
          Swal.fire({ icon: 'warning', title: @json(__('user.text_warning')), text: res.message });
        }
      },
      error: function(xhr) {
        $btn.prop('disabled', false);
        const err = xhr.responseJSON?.message || @json(__('user.text_status_error'));
        Swal.fire({ icon: 'error', title: @json(__('user.text_delete_failed')), text: err });
      }
    });
  });

  // Impersonasi: masuk sebagai pengguna lain (khusus admin)
  $(document).on('click', '.btn-impersonate', function() {
    const key = $(this).data('key');
    const name = $(this).data('name');

    Swal.fire({
      icon: 'question',
      title: impersonateConfirmTitle,
      text: impersonateConfirmTemplate.replace(':name', name),
      showCancelButton: true,
      confirmButtonColor: '#f0ad4e',
      cancelButtonColor: '#3085d6',
      confirmButtonText: impersonateLabel,
      cancelButtonText: @json(__('user.button_cancel'))
    }).then((result) => {
      if (!(result && (result.isConfirmed || result.value))) {
        return;
      }

      $.ajax({
        url: "{{ route('users.impersonate') }}",
        type: "POST",
        data: {
          _token: token,
          primary_key: key
        },
        dataType: "json",
        success: function(res) {
          if (res.status === 'success') {
            window.location.href = res.redirect || "{{ route('dashboard.index') }}";
          } else {
            Swal.fire({ icon: 'error', title: @json(__('user.text_warning')), text: res.message });
          }
        },
        error: function(xhr) {
          const err = xhr.responseJSON?.message || @json(__('user.error_impersonate_failed'));
          Swal.fire({ icon: 'error', title: @json(__('user.text_warning')), text: err });
        }
      });
    });
  });

  // Delete Single
  $(document).on('click', '.btn-delete-one', function() {
    const key = $(this).data('key');
    const name = $(this).data('name');

    Swal.fire({
      title: @json(__('user.confirm_delete_title')),
      html: deleteConfirmLabel.replace(':name', '<strong>' + escapeHtml(name) + '</strong>'),
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: @json(__('user.text_delete_yes')),
      cancelButtonText: @json(__('user.button_cancel'))
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteUsers([key]);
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
        title: @json(__('user.text_warning')),
        text: @json(__('user.delete_choice'))
      });
      return;
    }

    Swal.fire({
      title: @json(__('user.confirm_delete_title')),
      text: @json(__('user.confirm_delete_selected')).replace(':count', selected.length),
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: @json(__('user.text_delete_yes')),
      cancelButtonText: @json(__('user.button_cancel'))
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteUsers(selected);
      }
    });
  });

  function deleteUsers(selectedKeys) {
    $.ajax({
      url: "{{ route('users.delete') }}",
      type: "POST",
      data: {
        _token: token,
        selected: selectedKeys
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
        } else if (res.status === 'warning') {
          Swal.fire({
            icon: 'warning',
            title: @json(__('user.text_delete_partial')),
            html: res.message
          });
          table.ajax.reload();
          if (res.metrics) updateMetricsUI(res.metrics);
        } else {
          Swal.fire({ icon: 'error', title: @json(__('user.text_warning')), html: res.message });
        }
      },
      error: function(xhr) {
        const err = xhr.responseJSON?.message || @json(__('user.text_delete_error'));
        Swal.fire({ icon: 'error', title: @json(__('user.text_delete_failed')), html: err });
      }
    });
  }

  // Export CSV
  $('#button-export').on('click', function() {
    const status = $('#input-filter-status').val();
    const group  = $('#input-filter-group').val();
    let url = "{{ route('users.export') }}?status=" + encodeURIComponent(status) + "&group=" + encodeURIComponent(group);
    window.location.href = url;
  });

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
