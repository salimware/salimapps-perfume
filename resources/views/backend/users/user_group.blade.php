@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  #table-usergroups-length-wrapper .dataTables_length,
  .dataTables_length {
    margin-bottom: 0 !important;
  }
  #table-usergroups-length-wrapper .dataTables_length label,
  .dataTables_length label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 0;
    font-size: 13px;
    color: #495057;
    font-weight: 500;
  }
  #table-usergroups-length-wrapper .dataTables_length select,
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
  #table-usergroups-length-wrapper .dataTables_length select:focus,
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
      <div class="col-lg-6 col-md-6 col-12 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total-groups">{{ $metrics['total_groups'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('usergroup.metric_total_groups') }}</div>
            <i class="fa-solid fa-users-gear widget-stat-icon"></i>
            <div><small>{{ __('usergroup.text_group') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total-members">{{ $metrics['total_members'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('usergroup.metric_total_members') }}</div>
            <i class="fa-solid fa-user-group widget-stat-icon"></i>
            <div><small>{{ __('user.user_list') }}</small></div>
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
            <div class="ml-auto d-flex align-items-center gap-2">
              <a href="{{ route('usergroup.add') }}" id="button-add" data-toggle="tooltip" title="{{ __('usergroup.button_add') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus me-1"></i> {{ __('usergroup.button_add') }}
              </a>
              <button type="button" id="button-delete" data-toggle="tooltip" title="{{ __('usergroup.button_delete') }}" class="btn btn-danger btn-sm">
                <i class="fa-solid fa-trash-can me-1"></i> {{ __('usergroup.button_delete') }}
              </button>
            </div>
          </div>

          <div class="ibox-body" id="form-body">
            <!-- Table Controls: dataTables_length and Search on single line -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div id="table-usergroups-length-wrapper" class="d-flex align-items-center"></div>
              <div class="d-flex align-items-center" style="min-width: 250px; max-width: 320px;">
                <div class="input-group-icon w-100">
                  <div class="input-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                  </div>
                  <input type="text" name="search" id="input-search" placeholder="{{ __('usergroup.text_search') }}" class="form-control form-control-sm" autocomplete="off"/>
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table id="table-usergroups" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th style="width: 35px;" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th>{{ __('usergroup.column_group') }}</th>
                    <th style="width: 150px;" class="text-center">{{ __('usergroup.column_members') }}</th>
                    <th style="width: 100px;" class="text-center">{{ __('usergroup.column_action') }}</th>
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

  const table = $('#table-usergroups').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    searching: false,
    pageLength: 10,
    order: [[1, 'asc']],
    initComplete: function() {
      moveLengthToToolbar();
    },
    ajax: {
      url: "{{ route('usergroup.datatables') }}",
      type: "GET",
      data: function(d) {
        d.search = { value: $('#input-search').val() };
      }
    },
    columns: [
      {
        data: 'user_group_id',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<input type="checkbox" class="form-check-input item-check" value="' + row.primary_key + '">';
        }
      },
      {
        data: 'user_group_name',
        className: 'align-middle fw-bold',
        render: function(data, type, row) {
          let badge = '';
          if (row.user_group_id === 1) {
            badge = ' <span class="badge bg-danger text-white ms-1"><i class="fa-solid fa-lock me-1"></i>Utama</span>';
          }
          return '<i class="fa-solid fa-shield-halved text-primary me-2"></i>' + escapeHtml(data) + badge;
        }
      },
      {
        data: 'users_count',
        className: 'text-center align-middle',
        render: function(data, type, row) {
          const count = parseInt(data) || 0;
          const bg = count > 0 ? 'bg-primary' : 'bg-light text-muted border';
          return '<span class="badge ' + bg + ' px-2 py-1"><i class="fa fa-user me-1"></i>' + count + ' Pengguna</span>';
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          let deleteBtn = '';
          if (row.user_group_id !== 1) {
            deleteBtn = '<button type="button" class="btn btn-outline-danger btn-delete-one" data-key="' + row.primary_key + '" data-name="' + escapeHtml(row.user_group_name) + '" title="Hapus"><i class="fa-solid fa-trash-can"></i></button>';
          } else {
            deleteBtn = '<button type="button" class="btn btn-outline-secondary" disabled title="Grup Administrator tidak dapat dihapus"><i class="fa-solid fa-lock"></i></button>';
          }

          return '<div class="btn-group btn-group-sm">' +
                 '<a href="' + row.edit + '" class="btn btn-outline-primary" title="Edit"><i class="fa fa-pencil"></i></a>' +
                 deleteBtn +
                 '</div>';
        }
      }
    ]
  });

  // Move DataTables length select into the custom toolbar row
  function moveLengthToToolbar() {
    if ($('#table-usergroups_length').length && $('#table-usergroups-length-wrapper').length) {
      const $firstRow = $('#table-usergroups_wrapper > .row:first-child');
      $('#table-usergroups_length').appendTo('#table-usergroups-length-wrapper');
      if ($firstRow.find('#table-usergroups_length').length === 0 && $firstRow.text().trim() === '') {
        $firstRow.remove();
      }
    }
  }
  moveLengthToToolbar();

  // Instant Search with debounce
  let searchTimer;
  $('#input-search').on('keyup', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
      table.ajax.reload();
    }, 400);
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

  // Delete Single
  $(document).on('click', '.btn-delete-one', function() {
    const key = $(this).data('key');
    const name = $(this).data('name');

    Swal.fire({
      title: "Konfirmasi Hapus",
      html: "Apakah Anda yakin ingin menghapus grup <strong>" + escapeHtml(name) + "</strong>?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: "Hapus",
      cancelButtonText: "Batal"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteUserGroups([key]);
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
        text: "{{ __('usergroup.delete_choice') }}"
      });
      return;
    }

    Swal.fire({
      title: "Konfirmasi Hapus",
      text: "Apakah Anda yakin ingin menghapus " + selected.length + " grup yang dipilih?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: "Hapus",
      cancelButtonText: "Batal"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteUserGroups(selected);
      }
    });
  });

  function deleteUserGroups(selectedKeys) {
    $.ajax({
      url: "{{ route('usergroup.delete') }}",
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
            title: 'Sebagian Data Tidak Terhapus',
            html: res.message
          });
          table.ajax.reload();
          if (res.metrics) updateMetricsUI(res.metrics);
        } else {
          Swal.fire({ icon: 'error', title: 'Perhatian', html: res.message });
        }
      },
      error: function(xhr) {
        const err = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus grup.';
        Swal.fire({ icon: 'error', title: 'Gagal', html: err });
      }
    });
  }

  function updateMetricsUI(metrics) {
    if (metrics.total_groups !== undefined) $('#metric-total-groups').text(metrics.total_groups);
    if (metrics.total_members !== undefined) $('#metric-total-members').text(metrics.total_members);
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
