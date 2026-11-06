@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .stat-card {
    border-radius: 8px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: none;
  }
  .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
  }
  .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
  }
  #table-login-history {
    border-collapse: separate !important;
    border-spacing: 0;
  }
  #table-login-history thead th {
    background-color: #f8fafc;
    color: #334155;
    font-weight: 600;
    vertical-align: middle;
    border-bottom: 2px solid #e2e8f0;
  }
  #table-login-history tbody td {
    vertical-align: middle !important;
  }
  .dataTables_wrapper .dataTables_length {
    display: inline-flex;
    align-items: center;
  }
  .dataTables_wrapper .dataTables_length label {
    display: inline-flex;
    align-items: center;
    font-weight: 500;
    color: #475569;
    margin-bottom: 0;
    gap: 8px;
  }
  .dataTables_wrapper .dataTables_length select {
    margin: 0 4px;
    min-width: 75px;
    height: 34px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    padding: 2px 8px;
    outline: none;
    font-size: 13px;
  }
  .dataTables_wrapper .dataTables_filter {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
  }
  .dataTables_wrapper .dataTables_filter label {
    display: inline-flex;
    align-items: center;
    font-weight: 500;
    color: #475569;
    margin-bottom: 0;
    gap: 8px;
  }
  .dataTables_wrapper .dataTables_filter input {
    margin-left: 0;
    width: 220px;
    height: 34px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    padding: 4px 10px;
    outline: none;
    font-size: 13px;
  }
  .dataTables_wrapper .dataTables_filter input:focus,
  .dataTables_wrapper .dataTables_length select:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
  }
  .dataTables_wrapper .dataTables_info {
    color: #64748b;
    font-size: 13px;
    padding-top: 8px;
  }
  .dataTables_wrapper .dataTables_paginate {
    padding-top: 4px;
  }
  .cursor-pointer {
    cursor: pointer !important;
  }
  .bootstrap-datetimepicker-widget.dropdown-menu {
    z-index: 1060 !important;
  }
  .input-group .datetimepicker-input {
    background-color: #fff;
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card mb-3">
      <div class="card-body py-2">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            @foreach ($breadcrumbs as $breadcrumb)
            @if ($breadcrumb['href'] !== '#')
            <li class="breadcrumb-item">
              <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
            </li>
            @else
            <li class="breadcrumb-item text-muted"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</li>
            @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <!-- Summary Cards -->
    <div class="row mb-4">
      <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card stat-card shadow-sm border-left-primary bg-white h-100">
          <div class="card-body d-flex align-items-center justify-content-between p-3">
            <div>
              <div class="text-muted small font-weight-bold text-uppercase mb-1">{{ __('login_history.card_total_attempts') }}</div>
              <div class="h4 mb-0 font-weight-bold text-dark" id="stat-total">{{ number_format($totalAttempts) }}</div>
            </div>
            <div class="stat-icon bg-light text-primary">
              <i class="fa fa-history"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card stat-card shadow-sm border-left-success bg-white h-100">
          <div class="card-body d-flex align-items-center justify-content-between p-3">
            <div>
              <div class="text-muted small font-weight-bold text-uppercase mb-1">{{ __('login_history.card_successful') }}</div>
              <div class="h4 mb-0 font-weight-bold text-success" id="stat-success">{{ number_format($successfulLogins) }}</div>
            </div>
            <div class="stat-icon bg-light text-success">
              <i class="fa fa-check-circle"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card stat-card shadow-sm border-left-danger bg-white h-100">
          <div class="card-body d-flex align-items-center justify-content-between p-3">
            <div>
              <div class="text-muted small font-weight-bold text-uppercase mb-1">{{ __('login_history.card_failed') }}</div>
              <div class="h4 mb-0 font-weight-bold text-danger" id="stat-failed">{{ number_format($failedLogins) }}</div>
            </div>
            <div class="stat-icon bg-light text-danger">
              <i class="fa fa-exclamation-triangle"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card stat-card shadow-sm border-left-info bg-white h-100">
          <div class="card-body d-flex align-items-center justify-content-between p-3">
            <div>
              <div class="text-muted small font-weight-bold text-uppercase mb-1">{{ __('login_history.card_today') }}</div>
              <div class="h4 mb-0 font-weight-bold text-info" id="stat-today">{{ number_format($loginsToday) }}</div>
            </div>
            <div class="stat-icon bg-light text-info">
              <i class="fa fa-calendar-check-o"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4">
      <div class="card-body p-3">
        <div class="row align-items-center g-2">
          <div class="col-md-3 mb-2 mb-md-0">
            <label class="form-label small text-muted font-weight-bold mb-1"><i class="fa fa-filter mr-1"></i> Status</label>
            <select id="filter-status" class="form-control form-control-sm form-select">
              <option value="">{{ __('login_history.filter_all_status') }}</option>
              <option value="success">{{ __('login_history.status_success') }}</option>
              <option value="failed">{{ __('login_history.status_failed') }}</option>
              <option value="logout">{{ __('login_history.status_logout') }}</option>
            </select>
          </div>
          <div class="col-md-3 mb-2 mb-md-0">
            <label class="form-label small text-muted font-weight-bold mb-1"><i class="fa fa-laptop mr-1"></i> Perangkat</label>
            <select id="filter-device" class="form-control form-control-sm form-select">
              <option value="">{{ __('login_history.filter_all_devices') }}</option>
              <option value="Desktop">Desktop</option>
              <option value="Mobile">Mobile</option>
              <option value="Tablet">Tablet</option>
            </select>
          </div>
          <div class="col-md-4 mb-2 mb-md-0">
            <label class="form-label small text-muted font-weight-bold mb-1"><i class="fa fa-calendar mr-1"></i> Rentang Tanggal</label>
            <div class="d-flex align-items-center" style="gap: 6px;">
              <div class="input-group input-group-sm date flex-fill" id="dtp-date-start" data-target-input="nearest">
                <input type="text" id="filter-date-start" class="form-control form-control-sm datetimepicker-input" data-target="#dtp-date-start" placeholder="YYYY-MM-DD" title="{{ __('login_history.filter_date_start') }}" autocomplete="off" />
                <div class="input-group-text cursor-pointer" data-target="#dtp-date-start" data-toggle="datetimepicker">
                  <i class="fa fa-calendar font-14"></i>
                </div>
              </div>
              <span class="text-muted small">-</span>
              <div class="input-group input-group-sm date flex-fill" id="dtp-date-end" data-target-input="nearest">
                <input type="text" id="filter-date-end" class="form-control form-control-sm datetimepicker-input" data-target="#dtp-date-end" placeholder="YYYY-MM-DD" title="{{ __('login_history.filter_date_end') }}" autocomplete="off" />
                <div class="input-group-text cursor-pointer" data-target="#dtp-date-end" data-toggle="datetimepicker">
                  <i class="fa fa-calendar font-14"></i>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-2 d-flex align-items-end" style="gap: 6px; margin-top: 22px;">
            <button type="button" id="btn-filter" class="btn btn-sm btn-primary flex-fill">
              <i class="fa fa-search"></i> {{ __('login_history.btn_filter') }}
            </button>
            <button type="button" id="btn-reset" class="btn btn-sm btn-outline-secondary" title="{{ __('login_history.btn_reset') }}">
              <i class="fa fa-refresh"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Data Table -->
    <div class="ibox">
      <div class="ibox-head flex-wrap">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ml-auto d-flex align-items-center flex-wrap" style="gap: 8px;">
          <!-- Refresh -->
          <button type="button" id="btn-refresh" class="btn btn-sm btn-outline-primary" data-toggle="tooltip" title="{{ __('login_history.btn_refresh') }}">
            <i class="fa fa-refresh"></i> {{ __('login_history.btn_refresh') }}
          </button>

          <!-- Bulk Delete -->
          <button type="button" id="btn-bulk-delete" class="btn btn-sm btn-outline-danger" data-toggle="tooltip" title="{{ __('login_history.btn_delete_selected') }}">
            <i class="fa fa-trash"></i> {{ __('login_history.btn_delete_selected') }}
          </button>

          <!-- Clear All (SuperAdmin) -->
          @if (session('user.user_group.user_group_id') == 1 || session('user.user_group_id') == 1)
          <button type="button" id="btn-clear-all" class="btn btn-sm btn-danger" data-toggle="tooltip" title="{{ __('login_history.btn_clear_all') }}">
            <i class="fa fa-trash-o"></i> {{ __('login_history.btn_clear_all') }}
          </button>
          @endif
        </div>
      </div>
      <div class="ibox-body">
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-hover" id="table-login-history" style="width:100%">
            <thead>
              <tr>
                <th width="30" class="text-center">
                  <input type="checkbox" id="check-all" class="form-check-input">
                </th>
                <th width="60">{{ __('login_history.column_id') }}</th>
                <th width="150">{{ __('login_history.column_date') }}</th>
                <th width="160">{{ __('login_history.column_user') }}</th>
                <th width="100" class="text-center">{{ __('login_history.column_status') }}</th>
                <th width="180">{{ __('login_history.column_device') }}</th>
                <th width="120" class="text-center">{{ __('login_history.column_ip') }}</th>
                <th>{{ __('login_history.column_message') }}</th>
                <th width="80" class="text-center">{{ __('login_history.column_actions') }}</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Histori Login -->
<div class="modal fade" id="modal-login-detail" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <div class="modal-header bg-light">
        <h5 class="modal-title font-weight-bold" id="loginModalLabel">
          <i class="fa fa-shield text-primary mr-2"></i> {{ __('login_history.modal_detail_title') }} <span id="modal-log-id" class="badge badge-secondary ml-2"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <table class="table table-sm table-borderless mb-0">
              <tr>
                <th width="140" class="text-muted">{{ __('login_history.detail_time') }}:</th>
                <td id="modal-time" class="font-weight-bold"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_username') }}:</th>
                <td id="modal-user" class="font-weight-bold text-dark"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_fullname') }}:</th>
                <td id="modal-fullname"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_email') }}:</th>
                <td id="modal-email"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_status') }}:</th>
                <td id="modal-status"></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless mb-0">
              <tr>
                <th width="130" class="text-muted">{{ __('login_history.detail_ip') }}:</th>
                <td><code id="modal-ip" class="px-2 py-1 bg-light border rounded"></code></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_platform') }}:</th>
                <td id="modal-platform"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_browser') }}:</th>
                <td id="modal-browser"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_device') }}:</th>
                <td id="modal-device"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('login_history.detail_message') }}:</th>
                <td id="modal-message" class="text-muted"></td>
              </tr>
            </table>
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label font-weight-bold text-muted small mb-1">{{ __('login_history.detail_user_agent') }}</label>
          <pre id="modal-ua" class="bg-light p-3 rounded border text-muted" style="font-size: 12px; white-space: pre-wrap; word-break: break-all; max-height: 120px; overflow-y: auto;"></pre>
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('login_history.btn_close') }}</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  var table = $('#table-login-history').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('login-history.datatables') }}",
      type: "POST",
      data: function(d) {
        d.filter_status = $('#filter-status').val();
        d.filter_device = $('#filter-device').val();
        d.filter_date_start = $('#filter-date-start').val();
        d.filter_date_end = $('#filter-date-end').val();
      }
    },
    columns: [
      { data: 'checkbox', orderable: false, searchable: false, className: 'text-center' },
      { data: 'log_id', name: 'log_id', className: 'text-center' },
      { data: 'created_at', name: 'created_at' },
      { data: 'username', name: 'username' },
      { data: 'status', name: 'status', className: 'text-center' },
      { data: 'device_browser', orderable: false, searchable: false },
      { data: 'ip_address', name: 'ip_address', className: 'text-center' },
      { data: 'message', name: 'message' },
      { data: 'actions', orderable: false, searchable: false, className: 'text-center' }
    ],
    order: [[1, 'desc']],
    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
    pageLength: 10,
    language: {
      lengthMenu: "_MENU_ data per halaman",
      zeroRecords: "Tidak ada data histori login yang ditemukan",
      info: "Menampilkan halaman _PAGE_ dari _PAGES_ (_TOTAL_ total data)",
      infoEmpty: "Tidak ada data tersedia",
      infoFiltered: "(disaring dari _MAX_ total data)",
      search: "Cari:",
      searchPlaceholder: "Pengguna, IP, OS...",
      paginate: {
        first: "Awal",
        last: "Akhir",
        next: "›",
        previous: "‹"
      }
    }
  });

  // Tempus Dominus DateTimePicker setup
  var dtpIcons = {
    time: 'fa fa-clock',
    date: 'fa fa-calendar',
    up: 'fa fa-chevron-up',
    down: 'fa fa-chevron-down',
    previous: 'fa fa-chevron-left',
    next: 'fa fa-chevron-right',
    today: 'fa fa-calendar-check',
    clear: 'fa fa-trash',
    close: 'fa fa-times'
  };

  $('#dtp-date-start').datetimepicker({
    format: 'YYYY-MM-DD',
    allowInputToggle: true,
    icons: dtpIcons,
    buttons: {
      showToday: true,
      showClear: true,
      showClose: true
    }
  });

  $('#dtp-date-end').datetimepicker({
    format: 'YYYY-MM-DD',
    allowInputToggle: true,
    useCurrent: false,
    icons: dtpIcons,
    buttons: {
      showToday: true,
      showClear: true,
      showClose: true
    }
  });

  $('#dtp-date-start').on('change.datetimepicker', function(e) {
    $('#dtp-date-end').datetimepicker('minDate', e.date);
  });

  $('#dtp-date-end').on('change.datetimepicker', function(e) {
    $('#dtp-date-start').datetimepicker('maxDate', e.date);
  });

  // Filter handlers
  $('#btn-filter').on('click', function() {
    table.draw();
  });

  $('#filter-date-start, #filter-date-end').on('keypress', function(e) {
    if (e.which === 13) {
      table.draw();
    }
  });

  $('#btn-reset').on('click', function() {
    $('#filter-status').val('');
    $('#filter-device').val('');
    $('#dtp-date-start').datetimepicker('clear');
    $('#dtp-date-end').datetimepicker('clear');
    try {
      $('#dtp-date-start').datetimepicker('maxDate', false);
      $('#dtp-date-end').datetimepicker('minDate', false);
    } catch (err) {}
    $('#filter-date-start').val('');
    $('#filter-date-end').val('');
    table.draw();
  });

  $('#filter-status, #filter-device').on('change', function() {
    table.draw();
  });

  $('#btn-refresh').on('click', function() {
    table.ajax.reload(null, false);
    $.toast({
      heading: 'Info',
      text: 'Data histori login diperbarui.',
      icon: 'info',
      loader: false,
      position: 'top-right'
    });
  });

  // Check all functionality
  $('#check-all').on('click', function() {
    $('.checkbox-row').prop('checked', this.checked);
  });

  $(document).on('click', '.checkbox-row', function() {
    if (!this.checked) {
      $('#check-all').prop('checked', false);
    } else if ($('.checkbox-row:checked').length === $('.checkbox-row').length) {
      $('#check-all').prop('checked', true);
    }
  });

  // Show detail modal
  $(document).on('click', '.btn-detail', function() {
    var id = $(this).data('id');
    $.ajax({
      url: "{{ url('admin/login-history') }}/" + id,
      type: "GET",
      success: function(res) {
        if (res.status === 'success') {
          var data = res.data;
          $('#modal-log-id').text('#' + data.log_id);
          $('#modal-time').text(data.created_at);
          $('#modal-user').text(data.username);
          $('#modal-fullname').text(data.user_fullname);
          $('#modal-email').text(data.user_email);
          $('#modal-status').html(data.status_badge);
          $('#modal-ip').text(data.ip_address || '-');
          $('#modal-platform').text(data.platform || '-');
          $('#modal-browser').text(data.browser || '-');
          $('#modal-device').text(data.device || '-');
          $('#modal-message').text(data.message || '-');
          $('#modal-ua').text(data.user_agent || '-');

          $('#modal-login-detail').modal('show');
        }
      },
      error: function() {
        $.toast({
          heading: 'Gagal',
          text: 'Gagal mengambil data detail histori login.',
          icon: 'error',
          position: 'top-right'
        });
      }
    });
  });

  // Delete single item
  $(document).on('click', '.btn-delete-single', function() {
    var id = $(this).data('id');
    Swal.fire({
      title: "{{ __('login_history.confirm_delete_title') }}",
      text: "{{ __('login_history.confirm_delete_text') }}",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#64748b',
      confirmButtonText: "{{ __('login_history.confirm_btn_yes') }}",
      cancelButtonText: "{{ __('login_history.confirm_btn_cancel') }}"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        $.ajax({
          url: "{{ route('login-history.delete') }}",
          type: "POST",
          data: { selected: [id] },
          success: function(res) {
            if (res.status === 'success') {
              table.ajax.reload(null, false);
              $.toast({
                heading: 'Sukses',
                text: res.message,
                icon: 'success',
                position: 'top-right'
              });
            }
          },
          error: function(xhr) {
            var msg = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
            $.toast({
              heading: 'Gagal',
              text: msg,
              icon: 'error',
              position: 'top-right'
            });
          }
        });
      }
    });
  });

  // Bulk delete selected
  $('#btn-bulk-delete').on('click', function() {
    var selected = [];
    $('.checkbox-row:checked').each(function() {
      selected.push($(this).val());
    });

    if (selected.length === 0) {
      $.toast({
        heading: 'Peringatan',
        text: "{{ __('login_history.error_no_selection') }}",
        icon: 'warning',
        position: 'top-right'
      });
      return;
    }

    Swal.fire({
      title: "{{ __('login_history.confirm_delete_title') }}",
      text: "{{ __('login_history.confirm_delete_text') }}",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#64748b',
      confirmButtonText: "{{ __('login_history.confirm_btn_yes') }}",
      cancelButtonText: "{{ __('login_history.confirm_btn_cancel') }}"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        $.ajax({
          url: "{{ route('login-history.delete') }}",
          type: "POST",
          data: { selected: selected },
          success: function(res) {
            if (res.status === 'success') {
              $('#check-all').prop('checked', false);
              table.ajax.reload(null, false);
              $.toast({
                heading: 'Sukses',
                text: res.message,
                icon: 'success',
                position: 'top-right'
              });
            }
          },
          error: function(xhr) {
            var msg = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
            $.toast({
              heading: 'Gagal',
              text: msg,
              icon: 'error',
              position: 'top-right'
            });
          }
        });
      }
    });
  });

  // Clear all logs (SuperAdmin)
  $('#btn-clear-all').on('click', function() {
    Swal.fire({
      title: "{{ __('login_history.confirm_clear_title') }}",
      text: "{{ __('login_history.confirm_clear_text') }}",
      icon: 'error',
      showCancelButton: true,
      confirmButtonColor: '#b91c1c',
      cancelButtonColor: '#64748b',
      confirmButtonText: "{{ __('login_history.confirm_btn_yes') }}",
      cancelButtonText: "{{ __('login_history.confirm_btn_cancel') }}"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        $.ajax({
          url: "{{ route('login-history.clear') }}",
          type: "POST",
          success: function(res) {
            if (res.status === 'success') {
              $('#check-all').prop('checked', false);
              table.ajax.reload(null, false);
              $('#stat-total').text('0');
              $('#stat-success').text('0');
              $('#stat-failed').text('0');
              $('#stat-today').text('0');
              $.toast({
                heading: 'Sukses',
                text: res.message,
                icon: 'success',
                position: 'top-right'
              });
            }
          },
          error: function(xhr) {
            var msg = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal membersihkan data.';
            $.toast({
              heading: 'Gagal',
              text: msg,
              icon: 'error',
              position: 'top-right'
            });
          }
        });
      }
    });
  });
});
</script>
@endpush

