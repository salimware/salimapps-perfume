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
            <div class="m-b-5">{{ __('email.metric_total') }}</div>
            <i class="fa-solid fa-envelope-open-text widget-stat-icon"></i>
            <div><small>{{ __('email.text_email_list') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-recipients">{{ $metrics['recipients'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('email.metric_recipients') }}</div>
            <i class="fa-solid fa-users-viewfinder widget-stat-icon"></i>
            <div><small>Email Valid &amp; Aktif</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-broadcasts">{{ $metrics['broadcasts'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('email.metric_broadcast_sent') }}</div>
            <i class="fa-solid fa-paper-plane widget-stat-icon"></i>
            <div><small>Riwayat Siaran</small></div>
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
              {{-- Direct Broadcast Button --}}
              <a href="{{ route('mail.broadcast') }}" id="button-broadcast-page" class="btn btn-info btn-sm">
                <i class="fa-solid fa-paper-plane me-1"></i> {{ __('email.text_broadcast') }}
              </a>

              {{-- Add Template --}}
              <a href="{{ route('template.add') }}" id="button-add" data-toggle="tooltip" title="{{ __('email.button_add') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus me-1"></i> {{ __('email.button_add') }}
              </a>

              {{-- Bulk Delete --}}
              <button type="button" id="button-delete" data-toggle="tooltip" title="{{ __('email.button_delete') }}" class="btn btn-danger btn-sm">
                <i class="fa-solid fa-trash-can me-1"></i> {{ __('email.button_delete') }}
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
                      <input type="text" name="search" id="input-search" placeholder="Cari templat surel..." class="form-control form-control-sm"/>
                    </div>
                  </div>
                </div>
              </div>

              <table id="table-template" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th style="width: 35px;" class="text-center">
                      <input type="checkbox" id="check-all" class="form-check-input" />
                    </th>
                    <th>{{ __('email.column_name') }}</th>
                    <th style="width: 170px;">{{ __('email.column_created_at') }}</th>
                    <th style="width: 160px;">{{ __('email.column_created_by') }}</th>
                    <th style="width: 130px;" class="text-center">{{ __('email.column_action') }}</th>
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

<!-- Modal Quick Preview Email -->
<div class="modal fade" id="modal-preview-email" tabindex="-1" aria-labelledby="modalPreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-light py-2">
        <h6 class="modal-title fw-bold" id="modalPreviewLabel">
          <i class="fa-solid fa-envelope-open text-primary me-2"></i> {{ __('email.preview_modal_title') }}
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <!-- Mock Email Header -->
        <div class="card bg-light border mb-3">
          <div class="card-body p-3">
            <div class="mb-1 text-muted small">
              <strong>{{ __('email.preview_mock_subject') }}:</strong> <span id="preview-subject" class="fw-bold text-dark">-</span>
            </div>
            <div class="mb-1 text-muted small">
              <strong>{{ __('email.preview_mock_sender') }}:</strong> {{ config('mail.from.name', 'SalimApps') }} &lt;{{ config('mail.from.address', 'noreply@salimapps.com') }}&gt;
            </div>
            <div class="text-muted small">
              <strong>{{ __('email.preview_mock_recipient') }}:</strong> Budi Santoso &lt;budisantoso@example.com&gt;
            </div>
          </div>
        </div>

        <!-- Rendered Email Body -->
        <div class="p-3 bg-white border rounded shadow-sm" id="preview-body" style="min-height: 200px;">
          <div class="text-center py-5 text-muted">
            <i class="fa fa-spinner fa-spin font-20 mb-2"></i> Memuat konten email...
          </div>
        </div>
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  const token = $('meta[name="csrf-token"]').attr('content');

  const table = $('#table-template').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    searching: false,
    pageLength: 10,
    order: [[1, 'asc']],
    ajax: {
      url: "{{ route('template.datatables') }}",
      type: "GET",
      data: function(d) {
        d.search = { value: $('#input-search').val() };
      }
    },
    columns: [
      {
        data: 'template_id',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<input type="checkbox" class="form-check-input item-check" value="' + row.template_id + '">';
        }
      },
      {
        data: 'template_name',
        className: 'align-middle',
        render: function(data, type, row) {
          return '<div class="fw-bold text-dark"><i class="fa-solid fa-file-lines text-primary me-2"></i>' + escapeHtml(data) + '</div>';
        }
      },
      {
        data: 'created_at',
        className: 'align-middle small text-muted',
        render: function(data) {
          return '<i class="fa-regular fa-clock me-1"></i>' + (data ? escapeHtml(data) : '-');
        }
      },
      {
        data: 'full_name',
        className: 'align-middle small',
        render: function(data) {
          return '<span class="badge bg-light text-dark border"><i class="fa fa-user me-1 text-primary"></i>' + escapeHtml(data || 'Admin') + '</span>';
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          return '<div class="btn-group btn-group-sm">' +
                 '<button type="button" class="btn btn-outline-info btn-preview-modal" data-id="' + row.template_id + '" title="Pratinjau Surel"><i class="fa-solid fa-eye"></i></button>' +
                 '<a href="' + row.edit + '" class="btn btn-outline-primary" title="Edit"><i class="fa fa-pencil"></i></a>' +
                 '<button type="button" class="btn btn-outline-danger btn-delete-one" data-id="' + row.template_id + '" data-name="' + escapeHtml(row.template_name) + '" title="Hapus"><i class="fa-solid fa-trash-can"></i></button>' +
                 '</div>';
        }
      }
    ]
  });

  // Search input with debounce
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

  // Quick Preview Modal Trigger
  $(document).on('click', '.btn-preview-modal', function() {
    const templateId = $(this).data('id');
    const modalEl = document.getElementById('modal-preview-email');
    const modal = new bootstrap.Modal(modalEl);

    $('#preview-subject').text('Memuat...');
    $('#preview-body').html('<div class="text-center py-5 text-muted"><i class="fa fa-spinner fa-spin font-20 mb-2"></i> Memuat konten email...</div>');
    modal.show();

    $.ajax({
      url: "{{ url('/admin/mailtemplate/preview') }}/" + templateId,
      type: "GET",
      dataType: "json",
      success: function(res) {
        if (res.status === 'success') {
          $('#preview-subject').text(res.template_name);
          $('#preview-body').html(res.rendered_html);
        } else {
          $('#preview-body').html('<div class="text-danger p-3">Gagal memuat pratinjau.</div>');
        }
      },
      error: function() {
        $('#preview-body').html('<div class="text-danger p-3">Terjadi kesalahan saat memuat pratinjau email.</div>');
      }
    });
  });

  // Delete Single
  $(document).on('click', '.btn-delete-one', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');

    Swal.fire({
      title: "Konfirmasi Hapus",
      html: "Apakah Anda yakin ingin menghapus templat surel <strong>" + escapeHtml(name) + "</strong>?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: "Hapus",
      cancelButtonText: "Batal"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteTemplates([id]);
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
        text: "{{ __('email.error_selected') }}"
      });
      return;
    }

    Swal.fire({
      title: "Konfirmasi Hapus",
      text: "Apakah Anda yakin ingin menghapus " + selected.length + " templat surel terpilih?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: "Hapus",
      cancelButtonText: "Batal"
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteTemplates(selected);
      }
    });
  });

  function deleteTemplates(selectedIds) {
    $.ajax({
      url: "{{ route('template.delete') }}",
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
          Swal.fire({ icon: 'error', title: 'Perhatian', html: res.message });
        }
      },
      error: function(xhr) {
        const err = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus templat.';
        Swal.fire({ icon: 'error', title: 'Gagal', html: err });
      }
    });
  }

  function updateMetricsUI(metrics) {
    if (metrics.total !== undefined) $('#metric-total').text(metrics.total);
    if (metrics.recipients !== undefined) $('#metric-recipients').text(metrics.recipients);
    if (metrics.broadcasts !== undefined) $('#metric-broadcasts').text(metrics.broadcasts);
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
