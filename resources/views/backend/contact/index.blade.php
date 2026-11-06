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
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('contact.metric_total') }}</div>
            <i class="fa-solid fa-inbox widget-stat-icon"></i>
            <div><small>{{ __('contact.text_contact_list') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-unread">{{ $metrics['unread'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('contact.metric_unread') }}</div>
            <i class="fa-solid fa-envelope widget-stat-icon"></i>
            <div><small>{{ __('contact.text_status_unread') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-info color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-read">{{ $metrics['read'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('contact.metric_read') }}</div>
            <i class="fa-solid fa-envelope-open widget-stat-icon"></i>
            <div><small>{{ __('contact.text_status_read') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-replied">{{ $metrics['replied'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('contact.metric_replied') }}</div>
            <i class="fa-solid fa-reply-all widget-stat-icon"></i>
            <div><small>{{ __('contact.text_status_replied') }}</small></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Table Container -->
    <div class="ibox">
      <div class="ibox-head">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ml-auto d-flex align-items-center flex-wrap" style="gap: 8px;">
          <select id="filter-status" class="form-control form-select form-control-sm" style="width: auto; min-width: 140px;">
            <option value="">{{ __('contact.text_all_status') }}</option>
            <option value="0">{{ __('contact.text_status_unread') }}</option>
            <option value="1">{{ __('contact.text_status_read') }}</option>
            <option value="2">{{ __('contact.text_status_replied') }}</option>
          </select>
          <button type="button" id="btn-export-csv" class="btn btn-sm btn-success" data-toggle="tooltip" title="{{ __('contact.button_export') }}">
            <i class="fa-solid fa-file-csv me-1"></i> {{ __('contact.button_export') }}
          </button>
          <button type="button" id="btn-mark-all-read" class="btn btn-sm btn-outline-primary" data-toggle="tooltip" title="{{ __('contact.button_mark_all_read') }}">
            <i class="fa-solid fa-check-double me-1"></i> {{ __('contact.button_mark_all_read') }}
          </button>
          <button type="button" id="btn-bulk-delete" class="btn btn-sm btn-danger" data-toggle="tooltip" title="{{ __('contact.text_confirm_delete') }}">
            <i class="fa fa-trash"></i> {{ __('page.button_delete') }}
          </button>
        </div>
      </div>
      <div class="ibox-body">
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-hover" id="table-contacts" style="width:100%">
            <thead>
              <tr>
                <th width="30" class="text-center">
                  <input type="checkbox" id="check-all" class="form-check-input">
                </th>
                <th width="120">{{ __('contact.column_date') }}</th>
                <th>{{ __('contact.column_sender') }}</th>
                <th>{{ __('contact.column_email') }}</th>
                <th>{{ __('contact.column_phone') }}</th>
                <th>{{ __('contact.column_subject') }}</th>
                <th width="110" class="text-center">{{ __('contact.column_status') }}</th>
                <th width="140" class="text-center">{{ __('contact.column_action') }}</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Kontak -->
<div class="modal fade" id="modal-contact-detail" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold" id="contactModalLabel">
          <i class="fa fa-envelope-open me-2 text-primary"></i> <span id="modal-subject"></span>
        </h5>
        <button type="button" class="btn-close close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="d-none">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <p class="mb-1"><strong>{{ __('contact.column_sender') }}:</strong> <span id="modal-name"></span></p>
            <p class="mb-1"><strong>{{ __('contact.column_email') }}:</strong> <span id="modal-email"></span></p>
            <p class="mb-1"><strong>{{ __('contact.column_phone') }}:</strong> <span id="modal-phone"></span></p>
          </div>
          <div class="col-md-6 text-md-end">
            <p class="mb-1"><strong>{{ __('contact.column_date') }}:</strong> <span id="modal-date"></span></p>
            <p class="mb-1"><strong>IP:</strong> <span id="modal-ip"></span></p>
            <div class="mt-2 d-inline-flex align-items-center" style="gap: 8px;">
              <label class="mb-0 small fw-bold">Status:</label>
              <select id="modal-status-select" class="form-control form-select form-select-sm" style="width: auto;">
                <option value="0">{{ __('contact.text_status_unread') }}</option>
                <option value="1">{{ __('contact.text_status_read') }}</option>
                <option value="2">{{ __('contact.text_status_replied') }}</option>
              </select>
            </div>
          </div>
        </div>
        <hr>
        <div>
          <h6 class="fw-bold">{{ __('contact.entry_message') }}:</h6>
          <div id="modal-message" class="p-3 bg-light rounded border" style="max-height: 280px; overflow-y: auto; line-height: 1.6;"></div>
        </div>
      </div>
      <div class="modal-footer bg-light d-flex justify-content-between flex-wrap" style="gap: 8px;">
        <div class="d-flex align-items-center" style="gap: 8px;">
          <!-- Quick Reply Actions -->
          <a href="#" id="modal-btn-reply-email" class="btn btn-primary btn-sm" target="_blank" data-toggle="tooltip" title="{{ __('contact.text_reply_email') }}">
            <i class="fa fa-envelope me-1"></i> {{ __('contact.text_reply_email') }}
          </a>
          <a href="#" id="modal-btn-reply-wa" class="btn btn-success btn-sm" target="_blank" data-toggle="tooltip" title="{{ __('contact.text_reply_wa') }}">
            <i class="fa-brands fa-whatsapp me-1"></i> {{ __('contact.text_reply_wa') }}
          </a>
          <button type="button" id="modal-btn-mark-replied" class="btn btn-outline-success btn-sm" data-toggle="tooltip" title="{{ __('contact.text_mark_as_replied') }}">
            <i class="fa fa-check-double me-1"></i> {{ __('contact.text_mark_as_replied') }}
          </button>
        </div>
        <div>
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    var activeContactId = null;

    var table = $('#table-contacts').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('contacts.datatables') }}",
        data: function(d) {
          d.filter_status = $('#filter-status').val();
        }
      },
      order: [[1, 'desc']],
      columns: [
        {
          data: 'contact_id',
          orderable: false,
          searchable: false,
          className: 'text-center align-middle',
          render: function(data) {
            return `<input type="checkbox" class="form-check-input item-check" value="${data}">`;
          }
        },
        { data: 'date', className: 'align-middle small' },
        { data: 'name', className: 'align-middle font-weight-bold' },
        {
          data: 'email',
          className: 'align-middle',
          render: function(data) {
            return `<a href="mailto:${data}" class="text-primary text-decoration-none"><i class="fa-regular fa-envelope me-1"></i>${data}</a>`;
          }
        },
        {
          data: 'phone',
          className: 'align-middle',
          render: function(data, type, row) {
            if (row.wa_url) {
              return `<a href="${row.wa_url}" target="_blank" class="badge bg-success text-white text-decoration-none" title="Chat WhatsApp"><i class="fa-brands fa-whatsapp me-1"></i>${data}</a>`;
            }
            return `<span class="text-muted">${data}</span>`;
          }
        },
        { data: 'subject', className: 'align-middle' },
        { data: 'status', className: 'text-center align-middle' },
        {
          data: null,
          orderable: false,
          searchable: false,
          className: 'text-center align-middle',
          render: function(data, type, row) {
            let actions = '<div class="btn-group btn-group-sm" role="group">';
            actions += `<button type="button" class="btn btn-outline-info btn-view-detail" data-id="${row.contact_id}" title="Detail"><i class="fa fa-eye"></i></button>`;
            if (row.wa_url) {
              actions += `<a href="${row.wa_url}" target="_blank" class="btn btn-outline-success" title="{{ __('contact.text_reply_wa') }}"><i class="fa-brands fa-whatsapp"></i></a>`;
            }
            actions += `<a href="mailto:${row.email}?subject=Re:%20${encodeURIComponent(row.subject)}" target="_blank" class="btn btn-outline-primary" title="{{ __('contact.text_reply_email') }}"><i class="fa-solid fa-reply"></i></a>`;
            actions += `<button type="button" class="btn btn-outline-danger btn-delete-one" data-id="${row.contact_id}" title="Hapus"><i class="fa fa-trash"></i></button>`;
            actions += '</div>';
            return actions;
          }
        }
      ]
    });

    $('#filter-status').on('change', function() {
      table.ajax.reload();
    });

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
    $('#btn-export-csv').on('click', function() {
      const status = $('#filter-status').val();
      window.location.href = "{{ route('contacts.export') }}?filter_status=" + encodeURIComponent(status);
    });

    // Mark all read button
    $('#btn-mark-all-read').on('click', function() {
      const $btn = $(this);
      $btn.prop('disabled', true);

      $.ajax({
        url: "{{ route('contacts.mark-all-read') }}",
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
        dataType: 'json',
        success: function(res) {
          $btn.prop('disabled', false);
          if (res.status === 'success') {
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'success',
              title: res.message,
              showConfirmButton: false,
              timer: 1800
            });
            table.ajax.reload(null, false);
            if (res.metrics) {
              updateMetricsUI(res.metrics);
            } else {
              reloadMetrics();
            }
          }
        },
        error: function() {
          $btn.prop('disabled', false);
        }
      });
    });

    // View detail modal
    $(document).on('click', '.btn-view-detail', function() {
      var id = $(this).data('id');
      activeContactId = id;

      $.ajax({
        url: "{{ route('contacts.detail') }}",
        type: 'POST',
        data: { contact_id: id, _token: $('meta[name="csrf-token"]').attr('content') },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            var c = res.contact;
            $('#modal-subject').text(c.subject);
            $('#modal-name').text(c.name);
            $('#modal-email').html(`<a href="mailto:${c.email}" class="text-primary text-decoration-none">${c.email}</a>`);
            $('#modal-phone').text(c.phone);
            $('#modal-date').text(c.date);
            $('#modal-ip').text(c.ip_address || '-');
            $('#modal-message').html(c.message);
            $('#modal-status-select').val(c.status);

            // Setup Quick Reply Links
            $('#modal-btn-reply-email').attr('href', c.reply_url);

            if (c.wa_url) {
              $('#modal-btn-reply-wa').attr('href', c.wa_url).removeClass('disabled').attr('title', "{{ __('contact.text_reply_wa') }}");
            } else {
              $('#modal-btn-reply-wa').attr('href', '#').addClass('disabled').attr('title', "{{ __('contact.text_no_phone') }}");
            }

            var myModal = new bootstrap.Modal(document.getElementById('modal-contact-detail'));
            myModal.show();

            table.ajax.reload(null, false);
            if (res.metrics) {
              updateMetricsUI(res.metrics);
            } else {
              reloadMetrics();
            }
          }
        }
      });
    });

    // Update status from modal dropdown
    $('#modal-status-select').on('change', function() {
      if (!activeContactId) return;
      var newStatus = $(this).val();

      $.ajax({
        url: "{{ route('contacts.status') }}",
        type: 'POST',
        data: { contact_id: activeContactId, status: newStatus, _token: $('meta[name="csrf-token"]').attr('content') },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            table.ajax.reload(null, false);
            if (res.metrics) updateMetricsUI(res.metrics);
          }
        }
      });
    });

    // Mark as Replied button in modal
    $('#modal-btn-mark-replied').on('click', function() {
      if (!activeContactId) return;
      $('#modal-status-select').val(2).trigger('change');
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "{{ __('contact.text_status_replied') }}",
        showConfirmButton: false,
        timer: 1500
      });
    });

    // Delete single
    $(document).on('click', '.btn-delete-one', function() {
      var id = $(this).data('id');
      Swal.fire({
        title: "{{ __('contact.text_confirm_delete') }}",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: "{{ __('page.button_delete') }}",
        cancelButtonText: "{{ __('page.button_cancel') }}"
      }).then((result) => {
        if (result && (result.isConfirmed || result.value)) {
          $.ajax({
            url: "{{ route('contacts.delete') }}",
            type: 'POST',
            data: { selected: [id], _token: $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function(res) {
              Swal.fire({
                icon: 'success',
                title: res.message,
                timer: 1500,
                showConfirmButton: false
              });
              table.ajax.reload();
              if (res.metrics) updateMetricsUI(res.metrics);
            }
          });
        }
      });
    });

    // Bulk delete
    $('#btn-bulk-delete').on('click', function() {
      var selected = [];
      $('.item-check:checked').each(function() {
        selected.push($(this).val());
      });

      if (selected.length === 0) {
        Swal.fire({
          icon: 'warning',
          title: "{{ __('page.error_selected') }}"
        });
        return;
      }

      Swal.fire({
        title: "{{ __('contact.text_confirm_delete') }}",
        text: selected.length + " pesan dipilih.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: "{{ __('page.button_delete') }}",
        cancelButtonText: "{{ __('page.button_cancel') }}"
      }).then((result) => {
        if (result && (result.isConfirmed || result.value)) {
          $.ajax({
            url: "{{ route('contacts.delete') }}",
            type: 'POST',
            data: { selected: selected, _token: $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function(res) {
              Swal.fire({
                icon: 'success',
                title: res.message,
                timer: 1500,
                showConfirmButton: false
              });
              $('#check-all').prop('checked', false);
              table.ajax.reload();
              if (res.metrics) updateMetricsUI(res.metrics);
            }
          });
        }
      });
    });

    function reloadMetrics() {
      $.ajax({
        url: "{{ route('contacts.metrics') }}",
        type: "GET",
        dataType: "json",
        success: function(res) {
          updateMetricsUI(res);
        }
      });
    }

    function updateMetricsUI(metrics) {
      if (metrics.total !== undefined) $('#metric-total').text(metrics.total);
      if (metrics.unread !== undefined) $('#metric-unread').text(metrics.unread);
      if (metrics.read !== undefined) $('#metric-read').text(metrics.read);
      if (metrics.replied !== undefined) $('#metric-replied').text(metrics.replied);
    }
  });
</script>
@endpush
