@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  #table-activity-logs {
    border-collapse: separate !important;
    border-spacing: 0;
  }
  #table-activity-logs thead th {
    background-color: #f8fafc;
    color: #334155;
    font-weight: 600;
    vertical-align: middle;
    border-bottom: 2px solid #e2e8f0;
  }
  #table-activity-logs tbody td {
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
            <li class="breadcrumb-item">{{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}</li>
            @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="ibox">
      <div class="ibox-head flex-wrap">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ml-auto d-flex align-items-center flex-wrap" style="gap: 10px;">
          <!-- Filter Modul -->
          <select id="filter-module" class="form-control form-select form-control-sm" style="width: auto;">
            <option value="">{{ __('activity_log.filter_all_modules') }}</option>
            @foreach($modules as $mod)
              <option value="{{ $mod }}">{{ ucfirst($mod) }}</option>
            @endforeach
          </select>

          <!-- Filter Aksi -->
          <select id="filter-action" class="form-control form-select form-control-sm" style="width: auto;">
            <option value="">{{ __('activity_log.filter_all_actions') }}</option>
            @foreach($actions as $act)
              <option value="{{ $act }}">{{ ucfirst($act) }}</option>
            @endforeach
          </select>

          <!-- Bulk Delete -->
          <button type="button" id="btn-bulk-delete" class="btn btn-sm btn-outline-danger" data-toggle="tooltip" title="{{ __('activity_log.btn_delete_selected') }}">
            <i class="fa fa-trash"></i> {{ __('activity_log.btn_delete_selected') }}
          </button>

          <!-- Clear All -->
          <button type="button" id="btn-clear-all" class="btn btn-sm btn-danger" data-toggle="tooltip" title="{{ __('activity_log.btn_clear_all') }}">
            <i class="fa fa-broom"></i> {{ __('activity_log.btn_clear_all') }}
          </button>
        </div>
      </div>
      <div class="ibox-body">
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-hover" id="table-activity-logs" style="width:100%">
            <thead>
              <tr>
                <th width="30" class="text-center">
                  <input type="checkbox" id="check-all" class="form-check-input">
                </th>
                <th width="60">{{ __('activity_log.column_id') }}</th>
                <th width="150">{{ __('activity_log.column_date') }}</th>
                <th width="140">{{ __('activity_log.column_user') }}</th>
                <th width="100" class="text-center">{{ __('activity_log.column_module') }}</th>
                <th width="100" class="text-center">{{ __('activity_log.column_action') }}</th>
                <th>{{ __('activity_log.column_description') }}</th>
                <th width="120" class="text-center">{{ __('activity_log.column_ip') }}</th>
                <th width="90" class="text-center">{{ __('activity_log.column_actions') }}</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Log Aktivitas -->
<div class="modal fade" id="modal-log-detail" tabindex="-1" aria-labelledby="logModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold" id="logModalLabel">
          <i class="fa fa-history text-info me-2"></i> {{ __('activity_log.modal_detail_title') }} <span id="modal-log-id" class="badge badge-secondary"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <table class="table table-sm table-borderless mb-0">
              <tr>
                <th width="140" class="text-muted">{{ __('activity_log.detail_time') }}:</th>
                <td id="modal-time" class="fw-bold"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('activity_log.detail_user') }}:</th>
                <td id="modal-user"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('activity_log.detail_module') }}:</th>
                <td id="modal-module"></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('activity_log.detail_action') }}:</th>
                <td id="modal-action"></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless mb-0">
              <tr>
                <th width="120" class="text-muted">{{ __('activity_log.detail_ip') }}:</th>
                <td><code id="modal-ip"></code></td>
              </tr>
              <tr>
                <th class="text-muted">{{ __('activity_log.detail_ua') }}:</th>
                <td id="modal-ua" class="small text-break"></td>
              </tr>
            </table>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-muted">{{ __('activity_log.detail_desc') }}:</label>
          <div id="modal-desc" class="p-3 bg-light border rounded" style="line-height: 1.6;"></div>
        </div>

        <div id="wrapper-payloads" style="display: none;">
          <hr>
          <label class="form-label fw-bold text-muted"><i class="fa fa-code"></i> {{ __('activity_log.detail_changes') }}:</label>
          <div class="row">
            <div class="col-12" id="wrapper-new-values" style="display: none;">
              <small class="fw-bold text-success">{{ __('activity_log.detail_new_values') }}</small>
              <pre class="bg-dark text-light p-2 rounded small" style="max-height: 200px; overflow-y: auto;"><code id="modal-new-values"></code></pre>
            </div>
            <div class="col-12" id="wrapper-old-values" style="display: none;">
              <small class="fw-bold text-danger">{{ __('activity_log.detail_old_values') }}</small>
              <pre class="bg-dark text-light p-2 rounded small" style="max-height: 200px; overflow-y: auto;"><code id="modal-old-values"></code></pre>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
  $(document).ready(function() {
    var table = $('#table-activity-logs').DataTable({
      processing: true,
      serverSide: true,
      pageLength: 20,
      order: [[1, 'desc']], // Order by log_id desc
      dom: "<'row mb-3 align-items-center'<'col-sm-12 col-md-6 d-flex align-items-center'l><'col-sm-12 col-md-6 d-flex justify-content-md-end align-items-center'f>>" +
           "<'row'<'col-sm-12'tr>>" +
           "<'row mt-3 align-items-center'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-md-end'p>>",
      ajax: {
        url: "{{ route('activity-log.datatable') }}",
        type: "POST",
        data: function(d) {
          d._token = "{{ csrf_token() }}";
          d.filter_module = $('#filter-module').val();
          d.filter_action = $('#filter-action').val();
        }
      },
      columns: [
        { data: 'checkbox', orderable: false, searchable: false, className: 'text-center' },
        { data: 'log_id', className: 'text-center' },
        { data: 'created_at' },
        { data: 'username' },
        { data: 'module', className: 'text-center' },
        { data: 'action', className: 'text-center' },
        { data: 'description' },
        { data: 'ip_address', className: 'text-center' },
        { data: 'actions', orderable: false, searchable: false, className: 'text-center' }
      ],
      language: {
        search: "{{ __('activity_log.dt_search') }}",
        searchPlaceholder: "{{ __('activity_log.dt_search_placeholder') }}",
        lengthMenu: "{{ __('activity_log.dt_length_menu') }}",
        info: "{{ __('activity_log.dt_info') }}",
        infoEmpty: "{{ __('activity_log.dt_info_empty') }}",
        zeroRecords: "{{ __('activity_log.dt_zero_records') }}",
        emptyTable: "{{ __('activity_log.dt_empty_table') }}",
        paginate: {
          previous: "<i class='fa fa-angle-left'></i>",
          next: "<i class='fa fa-angle-right'></i>"
        }
      }
    });

    // Check all checkbox
    $('#check-all').on('click', function() {
      $('.checkbox-row').prop('checked', this.checked);
    });

    $(document).on('change', '.checkbox-row', function() {
      if (!this.checked) {
        $('#check-all').prop('checked', false);
      }
    });

    // Filter change
    $('#filter-module, #filter-action').on('change', function() {
      table.ajax.reload();
    });

    // Detail Button
    $(document).on('click', '.btn-detail', function() {
      var id = $(this).data('id');
      $.ajax({
        url: "{{ url('/admin/activity-log') }}/" + id,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            var data = res.data;
            $('#modal-log-id').text('#' + data.log_id);
            $('#modal-time').text(data.created_at);
            $('#modal-user').html('<div class="d-inline-flex align-items-center"><i class="fa fa-user-circle text-primary me-2 mr-2 font-16"></i> <strong>' + data.username + '</strong></div>');
            $('#modal-module').html(data.module_badge || ('<span class="badge badge-dark">' + data.module + '</span>'));
            $('#modal-action').html(data.action_badge || ('<span class="badge badge-info">' + data.action + '</span>'));
            $('#modal-ip').text(data.ip_address || '-');
            $('#modal-ua').text(data.user_agent || '-');
            $('#modal-desc').text(data.description);

            var hasPayload = false;
            if (data.new_values && Object.keys(data.new_values).length > 0) {
              $('#modal-new-values').text(JSON.stringify(data.new_values, null, 2));
              $('#wrapper-new-values').show();
              hasPayload = true;
            } else {
              $('#wrapper-new-values').hide();
            }

            if (data.old_values && Object.keys(data.old_values).length > 0) {
              $('#modal-old-values').text(JSON.stringify(data.old_values, null, 2));
              $('#wrapper-old-values').show();
              hasPayload = true;
            } else {
              $('#wrapper-old-values').hide();
            }

            if (hasPayload) {
              $('#wrapper-payloads').show();
            } else {
              $('#wrapper-payloads').hide();
            }

            var modal = new bootstrap.Modal(document.getElementById('modal-log-detail'));
            modal.show();
          }
        },
        error: function() {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal memuat rincian log aktivitas.'
          });
        }
      });
    });

    // Bulk Delete
    $('#btn-bulk-delete').on('click', function() {
      var selected = [];
      $('.checkbox-row:checked').each(function() {
        selected.push($(this).val());
      });

      if (selected.length === 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Perhatian',
          text: "{{ __('activity_log.error_no_selection') }}"
        });
        return;
      }

      Swal.fire({
        title: "{{ __('activity_log.confirm_delete') }}",
        text: selected.length + " log aktivitas akan dihapus.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result && (result.isConfirmed || result.value)) {
          $.ajax({
            url: "{{ route('activity-log.delete') }}",
            type: 'POST',
            data: {
              _token: "{{ csrf_token() }}",
              selected: selected
            },
            dataType: 'json',
            success: function(res) {
              if (res.status === 'success') {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: res.message,
                  timer: 1500,
                  showConfirmButton: false
                });
                $('#check-all').prop('checked', false);
                table.ajax.reload();
              }
            },
            error: function(xhr) {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Gagal menghapus log.'
              });
            }
          });
        }
      });
    });

    // Clear All
    $('#btn-clear-all').on('click', function() {
      Swal.fire({
        title: "{{ __('activity_log.confirm_clear_all') }}",
        text: 'Semua data log riwayat akan dihapus dan tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Bersihkan Semua!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result && (result.isConfirmed || result.value)) {
          $.ajax({
            url: "{{ route('activity-log.clear') }}",
            type: 'POST',
            data: {
              _token: "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(res) {
              if (res.status === 'success') {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: res.message,
                  timer: 1500,
                  showConfirmButton: false
                });
                table.ajax.reload();
              }
            },
            error: function(xhr) {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Gagal membersihkan log.'
              });
            }
          });
        }
      });
    });
  });
</script>
@endpush
