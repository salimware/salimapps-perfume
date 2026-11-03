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
      <div class="ibox-head">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ml-auto d-flex align-items-center" style="gap: 10px;">
          <select id="filter-status" class="form-control form-select form-control-sm" style="width: auto;">
            <option value="">{{ __('contact.text_all_status') }}</option>
            <option value="0">{{ __('contact.text_status_unread') }}</option>
            <option value="1">{{ __('contact.text_status_read') }}</option>
            <option value="2">{{ __('contact.text_status_replied') }}</option>
          </select>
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
                <th>{{ __('contact.column_date') }}</th>
                <th>{{ __('contact.column_sender') }}</th>
                <th>{{ __('contact.column_email') }}</th>
                <th>{{ __('contact.column_phone') }}</th>
                <th>{{ __('contact.column_subject') }}</th>
                <th>{{ __('contact.column_status') }}</th>
                <th width="120" class="text-center">{{ __('contact.column_action') }}</th>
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
        <h5 class="modal-title fw-bold" id="contactModalLabel"><i class="fa fa-envelope-open me-2 text-primary"></i> <span id="modal-subject"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
          <div id="modal-message" class="p-3 bg-light rounded border" style="max-height: 300px; overflow-y: auto; line-height: 1.6;"></div>
        </div>
      </div>
      <div class="modal-footer">
        <a href="#" id="modal-btn-reply" class="btn btn-primary" target="_blank">
          <i class="fa fa-reply me-1"></i> {{ __('contact.text_reply') }}
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
          className: 'text-center',
          render: function(data) {
            return `<input type="checkbox" class="form-check-input item-check" value="${data}">`;
          }
        },
        { data: 'date' },
        { data: 'name' },
        { data: 'email' },
        { data: 'phone' },
        { data: 'subject' },
        { data: 'status', className: 'text-center' },
        {
          data: 'contact_id',
          orderable: false,
          searchable: false,
          className: 'text-center',
          render: function(data) {
            return `
              <button type="button" class="btn btn-sm btn-info btn-view-detail" data-id="${data}" title="Detail">
                <i class="fa fa-eye"></i>
              </button>
              <button type="button" class="btn btn-sm btn-danger btn-delete-one" data-id="${data}" title="Hapus">
                <i class="fa fa-trash"></i>
              </button>
            `;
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
      }
    });

    // View detail modal
    $(document).on('click', '.btn-view-detail', function() {
      var id = $(this).data('id');
      activeContactId = id;

      $.ajax({
        url: "{{ route('contacts.detail') }}",
        type: 'POST',
        data: { contact_id: id },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            var c = res.contact;
            $('#modal-subject').text(c.subject);
            $('#modal-name').text(c.name);
            $('#modal-email').html(`<a href="mailto:${c.email}">${c.email}</a>`);
            $('#modal-phone').text(c.phone);
            $('#modal-date').text(c.date);
            $('#modal-ip').text(c.ip_address || '-');
            $('#modal-message').html(c.message);
            $('#modal-status-select').val(c.status);
            $('#modal-btn-reply').attr('href', c.reply_url);

            var myModal = new bootstrap.Modal(document.getElementById('modal-contact-detail'));
            myModal.show();

            table.ajax.reload(null, false);
          }
        }
      });
    });

    // Update status from modal
    $('#modal-status-select').on('change', function() {
      if (!activeContactId) return;
      var newStatus = $(this).val();

      $.ajax({
        url: "{{ route('contacts.status') }}",
        type: 'POST',
        data: { contact_id: activeContactId, status: newStatus },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            table.ajax.reload(null, false);
          }
        }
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
        if (result.isConfirmed) {
          $.ajax({
            url: "{{ route('contacts.delete') }}",
            type: 'POST',
            data: { selected: [id] },
            dataType: 'json',
            success: function(res) {
              Swal.fire({
                icon: 'success',
                title: res.message,
                timer: 1500,
                showConfirmButton: false
              });
              table.ajax.reload();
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
        if (result.isConfirmed) {
          $.ajax({
            url: "{{ route('contacts.delete') }}",
            type: 'POST',
            data: { selected: selected },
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
            }
          });
        }
      });
    });
  });
</script>
@endpush

