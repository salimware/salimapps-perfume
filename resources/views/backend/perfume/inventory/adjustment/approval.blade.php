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
              @if (!empty($breadcrumb['href']) && $breadcrumb['href'] !== '#')
                <li class="breadcrumb-item">
                  <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
                </li>
              @else
                <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row mb-3">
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
            <div class="row mb-3 bg-light p-3 rounded mx-0 border align-items-center">
              <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_filter_status') }}</label>
                <select id="filter-status" class="form-control form-control-sm">
                  @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                  <option value="all" {{ $status === 'all' ? 'selected' : '' }}>{{ __('perfume.text_all') }}</option>
                </select>
              </div>
              <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_location_type') }}</label>
                <select id="filter-location-type" class="form-control form-control-sm" {{ ($canFilterLocation ?? $isGlobal) ? '' : 'disabled' }}>
                  <option value="all">{{ __('perfume.text_all_location_types') }}</option>
                  <option value="warehouse" {{ $locationType === 'warehouse' ? 'selected' : '' }}>{{ __('perfume.text_warehouse') }}</option>
                  <option value="outlet" {{ $locationType === 'outlet' ? 'selected' : '' }}>{{ __('perfume.text_store') }}</option>
                </select>
              </div>
              <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.entry_adjustment_type') }}</label>
                <select id="filter-type" class="form-control form-control-sm">
                  <option value="">{{ __('perfume.text_all') }} {{ __('perfume.entry_adjustment_type') }}</option>
                  @foreach ($types as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-lg-3 col-md-6">
                <label class="form-label small font-weight-bold mb-1">{{ __('perfume.text_location') }}</label>
                <select id="filter-location" class="form-control form-control-sm" {{ $locations->count() > 1 ? '' : 'disabled' }}>
                  @if ($isGlobal || $locations->count() > 1)
                    <option value="" {{ empty($locationId) ? 'selected' : '' }}>{{ __('perfume.text_all_locations') }}</option>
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
              <table id="table-approvals" class="table table-striped table-bordered table-hover w-100">
                <thead>
                  <tr>
                    <th width="50" class="text-center">#</th>
                    <th width="170">{{ __('perfume.text_adjustment_no') }}</th>
                    <th width="130">{{ __('perfume.text_date') }}</th>
                    <th width="160">{{ __('perfume.text_location') }}</th>
                    <th width="150">{{ __('perfume.entry_adjustment_type') }}</th>
                    <th width="110" class="text-end">{{ __('perfume.text_total_qty') }}</th>
                    <th width="140" class="text-center">{{ __('perfume.text_status') }}</th>
                    <th width="150">{{ __('perfume.text_submitted_by') }}</th>
                    <th width="120" class="text-center">{{ __('perfume.text_action') }}</th>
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
            <div class="small text-muted">{{ __('perfume.text_adjustment_no') }}</div>
            <div class="font-weight-bold" id="detail-no">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_status') }}</div>
            <div id="detail-status">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.entry_adjustment_date') }}</div>
            <div class="font-weight-bold" id="detail-date">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.text_location') }}</div>
            <div class="font-weight-bold" id="detail-location">-</div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="small text-muted">{{ __('perfume.entry_adjustment_type') }}</div>
            <div class="font-weight-bold" id="detail-type">-</div>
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
              <tr>
                <th>{{ __('perfume.entry_product') }}</th>
                <th width="120" class="text-end">{{ __('perfume.entry_system_qty') }}</th>
                <th width="120" class="text-end">{{ __('perfume.entry_physical_qty') }}</th>
                <th width="110" class="text-end">{{ __('perfume.entry_diff_qty') }}</th>
              </tr>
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

  const scopeValue = "{{ $scope ?? '' }}";
  const csrfToken = "{{ csrf_token() }}";
  const detailUrl = "{{ route('inventory.adjustments.approvals.detail', ['adjustment' => '__ID__']) }}";
  const approveUrl = "{{ route('inventory.adjustments.approvals.approve', ['adjustment' => '__ID__']) }}";
  const rejectUrl = "{{ route('inventory.adjustments.approvals.reject', ['adjustment' => '__ID__']) }}";
  const statusPending = "{{ \App\Models\StockAdjustment::STATUS_PENDING }}";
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

  let currentId = null;
  let currentStatus = null;
  const modalEl = document.getElementById('modal-approval');
  const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

  // Opsi "Semua Lokasi" hanya ada untuk pengguna yang boleh memfilter lokasi
  // (server tidak mengirimnya untuk pengguna satu lokasi).
  const canFilterLocationOptions = $('#filter-location option[value=""]').length > 0;
  const allLocationsText = "{{ __('perfume.text_all_locations') }}";

  function updateApprovalMetrics(metrics) {
    if (!metrics) return;

    $('#metric-pending').text(metrics.pending ?? 0);
    $('#metric-approved-today').text(metrics.approved_today ?? 0);
    $('#metric-rejected').text(metrics.rejected ?? 0);
  }

  // Bangun ulang opsi filter lokasi dari respons datatables, mempertahankan
  // lokasi terpilih selama masih ada pada daftar baru.
  function rebuildApprovalLocationOptions(locations) {
    if (!Array.isArray(locations)) return;

    const $select = $('#filter-location');
    if (!$select.length) return;

    const currentValue = $select.val();

    $select.empty();
    if (canFilterLocationOptions) {
      $select.append($('<option>').val('').text(allLocationsText));
    }
    locations.forEach(function (location) {
      $select.append(
        $('<option>').val(location.id).text(location.name + ' (' + (location.type_label || '') + ')')
      );
    });

    const values = $select.find('option').map(function () { return this.value; }).get();
    if (currentValue && values.includes(String(currentValue))) {
      $select.val(currentValue);
    } else {
      $select.val(canFilterLocationOptions ? '' : (values[0] || ''));
    }
    $select.prop('disabled', values.length <= 1);
  }

  const table = $('#table-approvals').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[0, 'desc']],
    ajax: {
      url: "{{ route('inventory.adjustments.approvals.datatables') }}",
      type: 'GET',
      data: function (d) {
        d.status = $('#filter-status').val();
        d.type = $('#filter-type').val();
        d.location_type = $('#filter-location-type').val() === 'all' ? '' : $('#filter-location-type').val();
        d.location_id = $('#filter-location').val();
        d.scope = scopeValue;
      },
      dataSrc: function (json) {
        // Metrik & daftar lokasi mengikuti filter aktif; keduanya diperbarui
        // dari respons ini pada setiap pemuatan tabel (murni AJAX).
        updateApprovalMetrics(json.metrics);
        rebuildApprovalLocationOptions(json.locations);
        return json.data;
      }
    },
    columns: [
      { data: 'id', className: 'align-middle text-center' },
      { data: 'adjustment_no', className: 'align-middle font-weight-bold' },
      { data: 'adjustment_date', className: 'align-middle text-nowrap' },
      { data: 'location_name', className: 'align-middle' },
      { data: 'type_label', className: 'align-middle' },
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
      { data: 'created_by', className: 'align-middle' },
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
      processing: "{{ __('perfume.text_loading') }}",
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

  $('#filter-status, #filter-type, #filter-location').on('change', function () {
    table.ajax.reload();
  });

  // Filter jenis lokasi cukup memuat ulang tabel (AJAX) seperti filter lain;
  // daftar lokasi & metrik ikut diperbarui dari respons datatables.
  // Lokasi terpilih direset karena mungkin tidak sesuai dengan jenis baru.
  $('#filter-location-type').on('change', function () {
    if ($('#filter-location option[value=""]').length) {
      $('#filter-location').val('');
    }
    table.ajax.reload();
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
    $('#detail-items').html('<tr><td colspan="4" class="text-center text-muted">' + "{{ __('perfume.text_loading') }}" + '</td></tr>');

    $.getJSON(detailUrl.replace('__ID__', id), { scope: scopeValue })
      .done(function (res) {
        currentStatus = res.status;
        $('#detail-no').text(res.adjustment_no);
        $('#detail-status').html(statusBadge(res.status, res.status_label));
        $('#detail-date').text(res.adjustment_date);
        $('#detail-location').text(res.location_name);
        $('#detail-type').text(res.type_label);
        $('#detail-submitted-by').text(res.created_by);
        $('#detail-notes').text(res.notes || '-');

        const $tbody = $('#detail-items').empty();
        if (!res.items || !res.items.length) {
          $tbody.append('<tr><td colspan="4" class="text-center text-muted">' + noItemsText + '</td></tr>');
        } else {
          res.items.forEach(function (item) {
            $tbody.append(
              '<tr>' +
                '<td><span class="font-weight-bold">' + escapeHtml(item.product_code) + '</span> - ' + escapeHtml(item.product_name) + '</td>' +
                '<td class="text-end">' + escapeHtml(item.system_qty) + '</td>' +
                '<td class="text-end">' + escapeHtml(item.physical_qty) + '</td>' +
                '<td class="text-end">' + escapeHtml(item.diff_qty) + '</td>' +
              '</tr>'
            );
          });
        }

        const isPending = res.status === statusPending;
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
          approval_notes: notes,
          scope: scopeValue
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
