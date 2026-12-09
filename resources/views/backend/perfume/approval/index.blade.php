@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  /* Kartu metrik approval: sudut membulat, bayangan halus, dan ikon
     yang selalu berada tepat di tengah blok kanan. */
  .approval-metrics .widget-stat {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(15, 23, 42, .12);
  }

  .approval-metrics .widget-stat .ibox-body {
    min-height: 96px;
    padding: 18px 80px 18px 20px;
  }

  .approval-metrics .widget-stat h2 {
    font-size: 30px;
    line-height: 1.1;
  }

  .approval-metrics .widget-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 64px;
    height: 100%;
    line-height: 1;
    font-size: 26px;
  }

  /* Select filter memakai caret kustom agar tetap terlihat saat
     appearance bawaan browser dinonaktifkan oleh tema. */
  .approval-filter .approval-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    padding-right: 2rem;
    background-color: #fff;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%236c757d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right .7rem center;
    background-size: 12px 12px;
    cursor: pointer;
  }

  .approval-filter .approval-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
  }

  .approval-filter .approval-select:disabled {
    background-color: #e9ecef;
    cursor: not-allowed;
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
            <li class="breadcrumb-item">
              <a href="{{ route('dashboard.index') }}"><i class="fa fa-home"></i> {{ __('sidebar.text_dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
              <a href="#"><i class="fa fa-clipboard-check"></i> {{ __('sidebar.text_management') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ $title }}</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row mb-3 approval-metrics">
      <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-pending">{{ $metrics['pending'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.text_approval_pending') }}</div>
            <i class="fa fa-hourglass-half widget-stat-icon"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-approved-today">{{ $metrics['approved_today'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.text_approval_approved_today') }}</div>
            <i class="fa fa-circle-check widget-stat-icon"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="ibox bg-danger color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-rejected">{{ $metrics['rejected'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('perfume.text_approval_rejected') }}</div>
            <i class="fa fa-circle-xmark widget-stat-icon"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
          </div>

          <div class="ibox-body">
            <div class="row g-3 mb-3 bg-light p-3 rounded mx-0 border align-items-end approval-filter">
              <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_document_type') }}</label>
                <select id="filter-document-type" class="form-control form-control-sm approval-select">
                  <option value="">{{ __('perfume.text_all_document_types') }}</option>
                  @foreach ($types as $value => $label)
                    <option value="{{ $value }}" {{ $type === $value ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_filter_status') }}</label>
                <select id="filter-status" class="form-control form-control-sm approval-select">
                  @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                  <option value="all" {{ $status === 'all' ? 'selected' : '' }}>{{ __('perfume.text_all') }}</option>
                </select>
              </div>
              <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_location_type') }}</label>
                <select id="filter-location-type" class="form-control form-control-sm approval-select" {{ $isGlobal ? '' : 'disabled' }}>
                  <option value="all">{{ __('perfume.text_all_location_types') }}</option>
                  <option value="warehouse" {{ $locationType === 'warehouse' ? 'selected' : '' }}>{{ __('perfume.text_warehouse') }}</option>
                  <option value="outlet" {{ $locationType === 'outlet' ? 'selected' : '' }}>{{ __('perfume.text_store') }}</option>
                </select>
              </div>
              <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_location') }}</label>
                <select id="filter-location" class="form-control form-control-sm approval-select" {{ $isGlobal ? '' : 'disabled' }}>
                  @if ($isGlobal)
                    <option value="">{{ __('perfume.text_all') }}</option>
                  @endif
                  @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ (string) $locationId === (string) $location->id ? 'selected' : '' }}>
                      {{ $location->name }} ({{ $location->type === 'warehouse' ? __('perfume.text_warehouse') : __('perfume.text_store') }})
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="table-responsive">
              <table id="table-document-approvals" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="50" class="text-center">#</th>
                    <th width="150">{{ __('perfume.text_document_type') }}</th>
                    <th width="160">{{ __('perfume.text_document_no') }}</th>
                    <th width="120">{{ __('perfume.text_date') }}</th>
                    <th width="150">{{ __('perfume.text_location') }}</th>
                    <th width="130" class="text-end">{{ __('perfume.text_total_amount') }}</th>
                    <th width="100" class="text-end">{{ __('perfume.text_total_qty') }}</th>
                    <th width="120" class="text-center">{{ __('perfume.text_status') }}</th>
                    <th width="140">{{ __('perfume.text_submitted_by') }}</th>
                    <th width="110" class="text-center">{{ __('perfume.text_action') }}</th>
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

<!-- Modal review / approval -->
<div class="modal fade" id="modal-approval" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ __('perfume.text_approval_detail') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('perfume.text_close') }}"></button>
      </div>
      <div class="modal-body">
        <div class="row mb-3">
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_document_type') }}</div>
            <div class="font-weight-bold" id="detail-type">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_document_no') }}</div>
            <div class="font-weight-bold" id="detail-no">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_date') }}</div>
            <div class="font-weight-bold" id="detail-date">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_status') }}</div>
            <div id="detail-status">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_location') }}</div>
            <div class="font-weight-bold" id="detail-location">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_total_amount') }} / {{ __('perfume.text_total_qty') }}</div>
            <div class="font-weight-bold"><span id="detail-total-amount">-</span> / <span id="detail-total-qty">-</span></div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_submitted_by') }}</div>
            <div class="font-weight-bold" id="detail-submitted-by">-</div>
          </div>
          <div class="col-md-12 mb-2">
            <div class="small text-muted">{{ __('perfume.entry_notes') }}</div>
            <div class="font-weight-bold" id="detail-notes">-</div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-sm table-bordered mb-3">
            <thead>
              <tr id="detail-items-head"></tr>
            </thead>
            <tbody id="detail-items"></tbody>
          </table>
        </div>

        <div class="mb-2 d-none" id="detail-decision-info">
          <div class="row">
            <div class="col-md-6">
              <div class="small text-muted">{{ __('perfume.text_approver') }}</div>
              <div class="font-weight-bold" id="detail-approver">-</div>
            </div>
            <div class="col-md-6">
              <div class="small text-muted">{{ __('perfume.text_approved_at') }}</div>
              <div class="font-weight-bold" id="detail-approved-at">-</div>
            </div>
            <div class="col-md-12 mt-2">
              <div class="small text-muted">{{ __('perfume.text_approval_notes') }}</div>
              <div class="font-weight-bold" id="detail-approval-notes">-</div>
            </div>
          </div>
        </div>

        <div class="form-group d-none" id="detail-decision-form">
          <label class="font-weight-bold">{{ __('perfume.text_approval_notes') }}</label>
          <textarea id="input-approval-notes" rows="3" class="form-control" placeholder="{{ __('perfume.text_approval_notes_placeholder') }}"></textarea>
        </div>

        <div class="invalid-feedback d-block" id="approval-error"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('perfume.text_close') }}</button>
        <button type="button" class="btn btn-danger d-none" id="button-reject">
          <i class="fa fa-circle-xmark me-1"></i> {{ __('perfume.text_reject') }}
        </button>
        <button type="button" class="btn btn-success d-none" id="button-approve">
          <i class="fa fa-circle-check me-1"></i> {{ __('perfume.text_approve') }}
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  const csrfToken = "{{ csrf_token() }}";
  const detailUrl = "{{ route('document-approvals.detail', ['approval' => '__ID__']) }}";
  const approveUrl = "{{ route('document-approvals.approve', ['approval' => '__ID__']) }}";
  const rejectUrl = "{{ route('document-approvals.reject', ['approval' => '__ID__']) }}";
  const statusPending = "{{ \App\Models\DocumentApproval::STATUS_PENDING }}";
  const warningTitle = "{{ __('perfume.text_warning') }}";
  const successTitle = "{{ __('perfume.text_success') }}";
  const errorTitle = "{{ __('perfume.text_error') }}";
  const rejectionRequired = "{{ __('perfume.error_rejection_reason_required') }}";
  const confirmApproveText = "{{ __('perfume.text_confirm_approve') }}";
  const confirmRejectText = "{{ __('perfume.text_confirm_reject') }}";
  const approveLabel = "{{ __('perfume.text_approve') }}";
  const rejectLabel = "{{ __('perfume.text_reject') }}";
  const cancelLabel = "{{ __('perfume.text_cancel') }}";
  const noItemsText = "{{ __('perfume.text_no_items') }}";
  const loadingText = "{{ __('perfume.text_loading') }}";

  let currentId = null;
  const modalEl = document.getElementById('modal-approval');
  const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

  const table = $('#table-document-approvals').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[0, 'desc']],
    ajax: {
      url: "{{ route('document-approvals.datatables') }}",
      type: 'GET',
      data: function (d) {
        d.document_type = $('#filter-document-type').val();
        d.status = $('#filter-status').val();
        d.location_type = $('#filter-location-type').val() === 'all' ? '' : $('#filter-location-type').val();
        d.location_id = $('#filter-location').val();
      }
    },
    columns: [
      { data: 'id', className: 'align-middle text-center' },
      { data: 'document_type_label', className: 'align-middle' },
      { data: 'document_no', className: 'align-middle font-weight-bold' },
      { data: 'document_date', className: 'align-middle text-nowrap' },
      { data: 'location_name', className: 'align-middle' },
      { data: 'total_amount', className: 'align-middle text-end' },
      { data: 'total_qty', className: 'align-middle text-end' },
      {
        data: 'status_label',
        className: 'align-middle text-center',
        render: function (data, type, row) {
          const badge = row.status === 'pending' ? 'badge-warning'
            : (row.status === 'rejected' ? 'badge-danger' : 'badge-success');
          return '<span class="badge ' + badge + '">' + data + '</span>';
        }
      },
      { data: 'requested_by', className: 'align-middle' },
      {
        data: 'id',
        className: 'align-middle text-center',
        orderable: false,
        searchable: false,
        render: function (data) {
          return '<button type="button" class="btn btn-sm btn-primary btn-review" data-id="' + data + '">' +
            '<i class="fa fa-search me-1"></i> {{ __('perfume.text_approval_review') }}</button>';
        }
      }
    ],
    language: {
      processing: loadingText,
      emptyTable: "{{ __('perfume.text_no_data') }}",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ dokumen",
      paginate: {
        first: 'Awal',
        previous: '&laquo;',
        next: '&raquo;',
        last: 'Akhir'
      }
    }
  });

  // Filter dokumen/status/lokasi cukup memuat ulang tabel.
  $('#filter-document-type, #filter-status, #filter-location').on('change', function () {
    table.ajax.reload();
  });

  // Filter jenis lokasi memuat ulang halaman agar metrik & daftar lokasi ikut
  // menyesuaikan (Gudang / Outlet / Semua).
  $('#filter-location-type').on('change', function () {
    const params = new URLSearchParams(window.location.search);
    const value = $(this).val();

    if (!value || value === 'all') {
      params.delete('location_type');
    } else {
      params.set('location_type', value);
    }

    params.delete('location_id');
    const query = params.toString();
    window.location.href = "{{ route('document-approvals') }}" + (query ? '?' + query : '');
  });

  function escapeHtml(string) {
    return String(string == null ? '' : string).replace(/[&<>"'`=\/]/g, function (s) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;', '=': '&#61;', '/': '&#47;' })[s];
    });
  }

  function statusBadge(status, label) {
    const badge = status === 'pending' ? 'badge-warning'
      : (status === 'rejected' ? 'badge-danger' : 'badge-success');
    return '<span class="badge ' + badge + '">' + escapeHtml(label) + '</span>';
  }

  function openDetail(id) {
    currentId = id;
    $('#approval-error').text('');
    $('#input-approval-notes').val('');
    $('#detail-items-head').empty();
    $('#detail-items').html('<tr><td colspan="10" class="text-center text-muted">' + escapeHtml(loadingText) + '</td></tr>');

    $.getJSON(detailUrl.replace('__ID__', id))
      .done(function (res) {
        $('#detail-type').text(res.document_type_label || '-');
        $('#detail-no').text(res.document_no || '-');
        $('#detail-status').html(statusBadge(res.status, res.status_label));
        $('#detail-date').text(res.document_date || '-');
        $('#detail-location').text(res.location_name || '-');
        $('#detail-total-amount').text(res.total_amount || '-');
        $('#detail-total-qty').text(res.total_qty || '-');
        $('#detail-submitted-by').text(res.requested_by || '-');
        $('#detail-notes').text(res.notes || '-');

        const $head = $('#detail-items-head').empty();
        const columns = res.item_columns || [];
        if (!columns.length) {
          $head.append('<th>{{ __('perfume.entry_product') }}</th>');
        } else {
          columns.forEach(function (column) {
            const align = column.align === 'end' ? ' text-end' : '';
            $head.append('<th class="' + align.trim() + '">' + escapeHtml(column.label) + '</th>');
          });
        }

        const $tbody = $('#detail-items').empty();
        const rows = res.items || [];
        if (!rows.length) {
          $tbody.append('<tr><td colspan="' + Math.max(1, columns.length) + '" class="text-center text-muted">' + escapeHtml(noItemsText) + '</td></tr>');
        } else {
          rows.forEach(function (row) {
            const $tr = $('<tr>');
            row.forEach(function (cell, index) {
              const column = columns[index] || {};
              const align = column.align === 'end' ? 'text-end' : '';
              $tr.append($('<td>').addClass(align).html(cell == null ? '' : String(cell)));
            });
            $tbody.append($tr);
          });
        }

        const isPending = res.status === statusPending && res.can_approve !== false;
        $('#detail-decision-form, #button-approve, #button-reject').toggleClass('d-none', !isPending);
        $('#detail-decision-info').toggleClass('d-none', isPending);
        $('#detail-approver').text(res.approved_by || '-');
        $('#detail-approved-at').text(res.approved_at || '-');
        $('#detail-approval-notes').text(res.approval_notes || '-');

        if (modal) modal.show();
      })
      .fail(function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.error
          ? xhr.responseJSON.error
          : "{{ __('perfume.text_general_error') }}";
        showAlert(errorTitle, msg, 'error');
      });
  }

  $(document).on('click', '.btn-review', function () {
    openDetail($(this).data('id'));
  });

  function submitDecision(action) {
    if (!currentId) return;

    const notes = String($('#input-approval-notes').val() || '').trim();
    if (action === 'reject' && notes === '') {
      $('#approval-error').text(rejectionRequired);
      return;
    }

    const doSubmit = function () {
      const url = (action === 'approve' ? approveUrl : rejectUrl).replace('__ID__', currentId);
      const $buttons = $('#button-approve, #button-reject');
      $buttons.prop('disabled', true);
      $('#approval-error').text('');

      $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        data: {
          _token: csrfToken,
          approval_notes: notes
        }
      }).done(function (res) {
        if (modal) modal.hide();
        showAlert(successTitle, res.success, 'success');

        const pending = Math.max(0, parseInt($('#metric-pending').text() || '0', 10) - 1);
        $('#metric-pending').text(pending);

        const counter = action === 'approve' ? '#metric-approved-today' : '#metric-rejected';
        $(counter).text(parseInt($(counter).text() || '0', 10) + 1);

        table.ajax.reload(null, false);
      }).fail(function (xhr) {
        const payload = xhr.responseJSON || {};
        let msg = payload.error;
        if (typeof msg === 'object' && msg !== null) {
          msg = msg.approval_notes || Object.values(msg)[0];
        }
        $('#approval-error').text(msg || "{{ __('perfume.text_general_error') }}");
      }).always(function () {
        $buttons.prop('disabled', false);
      });
    };

    const confirmText = action === 'approve' ? confirmApproveText : confirmRejectText;
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({
        icon: 'question',
        title: warningTitle,
        text: confirmText,
        showCancelButton: true,
        confirmButtonText: action === 'approve' ? approveLabel : rejectLabel,
        cancelButtonText: cancelLabel
      }).then(function (result) { if (result.isConfirmed) doSubmit(); });
    } else if (confirm(confirmText)) {
      doSubmit();
    }
  }

  $('#button-approve').on('click', function () { submitDecision('approve'); });
  $('#button-reject').on('click', function () { submitDecision('reject'); });
});
</script>
@endpush
