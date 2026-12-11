@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  /* Approval page: metrik, tabel, dan filter seperti PO page */
  .approval-page { padding-top: 14px; padding-bottom: 24px; }
  .approval-metrics { margin-left: -6px; margin-right: -6px; }
  .approval-metrics > [class*="col-"] { padding: 0 6px; margin-bottom: 12px; }
  .approval-metric-card {
    position: relative; height: 100%; min-height: 96px; overflow: hidden;
    border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .approval-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
  .approval-metric-card::after {
    position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px;
    border-radius: 50%; background: currentColor; content: ""; opacity: .045;
  }
  .approval-metric-card .card-body {
    position: relative; z-index: 1; display: flex; align-items: center;
    min-height: 96px; padding: 18px 80px 18px 20px;
  }
  .approval-metric-card .metric-icon {
    display: inline-flex; align-items: center; justify-content: center;
    flex: 0 0 46px; width: 46px; height: 46px; margin-right: 13px;
    border-radius: 12px; font-size: 20px;
  }
  .approval-metric-card .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
  .approval-metric-card .metric-icon.success { background: #ecfdf5; color: #059669; }
  .approval-metric-card .metric-icon.warning { background: #fffbeb; color: #d97706; }
  .approval-metric-card .metric-icon.danger { background: #fee2e2; color: #dc2626; }
  .approval-metric-card .metric-label {
    margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600;
    letter-spacing: .02em; line-height: 1.25; text-transform: uppercase;
  }
  .approval-metric-card .metric-value {
    margin: 0; color: #0f172a; font-size: 28px; font-weight: 800; line-height: 1.1;
  }

  .approval-table-card {
    overflow: hidden; border: 1px solid #e2e8f0; border-radius: 12px;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
  }
  .approval-table-card .card-header {
    padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;
  }
  .approval-table-card .card-title { color: #1e293b; font-size: 14px; }
  .approval-table-card .card-title i { color: #6366f1; }
  .approval-table-card .table thead th {
    padding: 11px 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;
    color: #334155; font-size: 12px; font-weight: 700; letter-spacing: .02em;
    text-transform: uppercase; white-space: nowrap; vertical-align: middle;
  }
  .approval-table-card .table tbody td {
    padding: 10px; border-color: #eef2f6; font-size: 13.5px; vertical-align: middle;
  }
  .approval-table-card .table tbody tr:hover { background: #f8fafc; }
  .approval-table-card .badge {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 72px; padding: 5px 8px; border-radius: 5px; font-size: 11px;
    font-weight: 600; line-height: 1.25; white-space: nowrap;
  }
  .approval-actions {
    display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px;
  }
  .approval-actions .btn {
    display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;
    border-radius: 8px; font-size: 14px; font-weight: 600; line-height: 1.2;
    white-space: nowrap; box-shadow: 0 2px 6px rgba(15, 23, 42, .12);
  }
  .approval-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .18); }
  .approval-table-card .btn-group .btn { min-width: 30px; height: 30px; padding: 4px 7px; }

  /* Toolbar filter: warna dan tata letak seperti PO page */
  .approval-filter-section {
    min-height: 36px; margin-top: 16px;
    border: 1px solid #e2e8f0; border-radius: 10px;
    padding: 14px 16px; background: #f8fafc;
    font-size: 13px; position: relative; z-index: 2;
  }
  .approval-filter-section > [class*="col-"] > label { display: block; min-height: 18px; line-height: 18px; }
  .approval-filter-title { color: #334155; font-size: 13px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; }
  .approval-filter-section .bootstrap-select > .dropdown-toggle {
    min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1;
    border-radius: 6px; background: #fff; color: #1e293b; font-size: 13.5px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .approval-filter-section .bootstrap-select > .dropdown-toggle:focus,
  .approval-filter-section .bootstrap-select.show > .dropdown-toggle {
    border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    outline: none !important;
  }
  .approval-filter-section .bootstrap-select .dropdown-menu {
    z-index: 1060; border: 1px solid #e2e8f0; border-radius: 8px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 13px;
  }
  .approval-filter-section .bootstrap-select .dropdown-menu li a.dropdown-item { padding: 7px 12px; }
  .approval-filter-section .bootstrap-select .dropdown-menu li.selected a { background: #eef2ff; color: #4338ca; }
  .approval-filter-section .bootstrap-select.form-control {
    height: auto; min-height: 0; padding: 0; border: 0; background: transparent; box-shadow: none;
  }
  .approval-filter-section .selectpicker {
    -webkit-appearance: none; -moz-appearance: none; appearance: none;
    padding-right: 2rem; background-color: #fff;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%236c757d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right .7rem center; background-size: 12px 12px;
    cursor: pointer;
  }
  .approval-filter-section .selectpicker:focus {
    border-color: #86b7fe; box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
  }

  /* Kotak pencarian tabel: dibuat jelas terlihat (ikon, border, placeholder) */
  .approval-table-card .dataTables_filter { text-align: right; }
  .approval-table-card .dataTables_filter label { display: inline-flex; align-items: center; margin-bottom: 0; }
  .approval-table-card .dataTables_filter input[type="search"] {
    width: 330px; max-width: 100%; height: 38px;
    padding: 7px 12px 7px 34px;
    border: 1px solid #cbd5e1; border-radius: 6px;
    background-color: #fff; color: #1e293b; font-size: 13.5px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: left .75rem center; background-size: 14px 14px;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .approval-table-card .dataTables_filter input[type="search"]::placeholder { color: #94a3b8; opacity: 1; }
  .approval-table-card .dataTables_filter input[type="search"]:focus {
    border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    outline: none;
  }

  .modal-dialog { max-width: 900px; }
  .modal-header { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; }
  .modal-body { padding: 20px; }
  .modal-footer { padding: 16px 20px; border-top: 1px solid #e2e8f0; }
  .detail-badge {
    display: inline-block; padding: 5px 10px; border-radius: 999px; font-size: 12px;
    font-weight: 600; line-height: 1.25; white-space: nowrap;
  }
  .detail-badge.pending { background: #fef3c7; color: #92400e; }
  .detail-badge.approved { background: #dcfce7; color: #166534; }
  .detail-badge.rejected { background: #fee2e2; color: #991b1b; }

  @media (max-width: 575.98px) {
    .approval-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
    .approval-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
    .approval-metric-card .metric-value { font-size: 22px; }
    .approval-table-card .dataTables_filter { width: 100%; text-align: left; margin-bottom: 8px; }
    .approval-table-card .dataTables_filter input[type="search"] { width: 100%; }
  }
</style>
@endpush

@section('content')
<div class="content-wrapper approval-page">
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
    <p class="text-muted font-13 mb-3">{{ $subtitle }}</p>

    <div class="row approval-metrics mb-2">
      <div class="col-sm-6 col-md-3">
        <div class="card approval-metric-card text-warning">
          <div class="card-body">
            <div class="metric-icon warning"><i class="fas fa-hourglass-half"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.text_approval_pending') }}</div>
              <h4 class="metric-value" id="metric-pending">{{ $metrics['pending'] ?? 0 }}</h4>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md-3">
        <div class="card approval-metric-card text-success">
          <div class="card-body">
            <div class="metric-icon success"><i class="fas fa-certificate"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.text_approval_approved_today') }}</div>
              <h4 class="metric-value" id="metric-approved-today">{{ $metrics['approved_today'] ?? 0 }}</h4>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md-3">
        <div class="card approval-metric-card text-danger">
          <div class="card-body">
            <div class="metric-icon danger"><i class="fas fa-ban"></i></div>
            <div>
              <div class="metric-label">{{ __('perfume.text_approval_rejected') }}</div>
              <h4 class="metric-value" id="metric-rejected">{{ $metrics['rejected'] ?? 0 }}</h4>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card approval-table-card">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-clipboard-check me-1"></i> {{ $title }}</h5>
        <div class="approval-actions">
          <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="mb-3 d-none" id="detail-decision-info"></div>

        <div class="row g-3 mb-3 mx-0 approval-filter-section">
          <div class="col-12 d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
            <div class="approval-filter-title"><i class="fas fa-sliders text-primary me-1"></i> {{ __('perfume.text_filter') }}</div>
            <button type="button" id="button-reset-approval-filter" class="btn btn-outline-secondary btn-sm">
              <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
            </button>
          </div>
          <div class="col-12 col-md-6 col-xl-3">
            <label class="small font-weight-bold mb-1">{{ __('perfume.text_document_type') }}</label>
            <select id="filter-document-type" class="selectpicker form-control po-filter w-100" data-width="100%">
              <option value="">{{ __('perfume.text_all_document_types') }}</option>
              @foreach ($types as $value => $label)
                <option value="{{ $value }}" {{ $type === $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12 col-md-6 col-xl-3">
            <label class="small font-weight-bold mb-1">{{ __('perfume.text_filter_status') }}</label>
            <select id="filter-status" class="selectpicker form-control po-filter w-100" data-width="100%">
              @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
              <option value="all" {{ $status === 'all' ? 'selected' : '' }}>{{ __('perfume.text_all') }}</option>
            </select>
          </div>
          <div class="col-12 col-md-6 col-xl-3">
            <label class="small font-weight-bold mb-1">{{ __('perfume.text_location_type') }}</label>
            <select id="filter-location-type" class="selectpicker form-control po-filter w-100" data-width="100%" {{ $canFilterLocation ? '' : 'disabled' }}>
              <option value="all">{{ __('perfume.text_all_location_types') }}</option>
              <option value="warehouse" {{ $locationType === 'warehouse' ? 'selected' : '' }}>{{ __('perfume.text_warehouse') }}</option>
              <option value="outlet" {{ $locationType === 'outlet' ? 'selected' : '' }}>{{ __('perfume.text_store') }}</option>
            </select>
          </div>
          <div class="col-12 col-md-6 col-xl-3">
            <label class="small font-weight-bold mb-1">{{ __('perfume.text_location') }}</label>
            <select id="filter-location" class="selectpicker form-control po-filter w-100" data-width="100%" {{ $canFilterLocation ? '' : 'disabled' }}>
              @if ($canFilterLocation)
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
            <span id="detail-status" class="detail-badge pending">-</span>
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

        <div class="mb-3 d-none" id="detail-decision-info">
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
  const searchPlaceholderText = "{{ __('perfume.text_approval_search_placeholder') }}";

  let currentId = null;
  const modalEl = document.getElementById('modal-approval');
  const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

  // Opsi "Semua" pada filter lokasi hanya ada untuk pengguna yang boleh
  // memfilter lokasi (server tidak mengirimnya untuk pengguna satu lokasi).
  const canFilterLocationOptions = $('#filter-location option[value=""]').length > 0;
  const allLocationsText = "{{ __('perfume.text_all') }}";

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
    $select.selectpicker('refresh');
  }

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
      search: '',
      searchPlaceholder: searchPlaceholderText,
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

  // Pastikan kotak pencarian tabel punya placeholder & label aksesibilitas
  // (label bawaan DataTables dikosongkan agar kotak terlihat bersih).
  $('#table-document-approvals_filter input')
    .attr('placeholder', searchPlaceholderText)
    .attr('aria-label', searchPlaceholderText);

  // Inisialisasi bootstrap-select untuk semua dropdown filter
  $('.selectpicker').each(function() {
    const $select = $(this);
    if (!$select.data('selectpicker')) {
      $select.selectpicker();
    }
  });

  // Filter dokumen/status/lokasi cukup memuat ulang tabel.
  $('#filter-document-type, #filter-status').on('changed.bs.select', function () {
    table.ajax.reload();
  });

  // Filter jenis lokasi cukup memuat ulang tabel (AJAX) seperti filter lain;
  // daftar lokasi & metrik ikut diperbarui dari respons datatables.
  // Lokasi terpilih direset karena mungkin tidak sesuai dengan jenis baru.
  $('#filter-location-type').on('changed.bs.select', function () {
    $('#filter-location').selectpicker('val', '');
    table.ajax.reload();
  });

  // Reset filter lokasi jika jenis lokasi berubah
  $('#filter-location').on('changed.bs.select', function () {
    table.ajax.reload();
  });

  // Tombol reset: kembalikan semua filter ke default (semua jenis dokumen,
  // status Pending, semua jenis lokasi & lokasi) lalu muat ulang tabel.
  $('#button-reset-approval-filter').on('click', function () {
    $('#filter-document-type').selectpicker('val', '');
    $('#filter-status').selectpicker('val', 'pending');
    $('#filter-location-type').selectpicker('val', 'all');
    $('#filter-location').selectpicker('val', '');
    $('#table-document-approvals_filter input').val('');
    table.search('').draw();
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
        // Update status badge with appropriate class
        const statusEl = $('#detail-status');
        const badgeClasses = {
          'pending': 'badge pending',
          'approved': 'badge approved',
          'rejected': 'badge rejected'
        };
        const badgeClass = badgeClasses[res.status] || 'badge pending';
        statusEl.attr('class', badgeClass).text(res.status_label || '-');
        $('#detail-date').text(res.document_date || '-');
        $('#detail-location').text(res.location_name || '-');
        $('#detail-total-amount').text(res.total_amount || '-');
        $('#detail-total-qty').text(res.total_qty || '-');
        $('#detail-submitted-by').text(res.requested_by || '-');
        $('#detail-notes').text(res.notes || '-');

        const $head = $('#detail-items-head').empty();
        const columns = res.item_columns || [];
        const productLabel = "{{ __('perfume.entry_product') }}";
        const noItemsText = "{{ __('perfume.text_no_items') }}";
        if (!columns.length) {
          $head.append('<th>' + escapeHtml(productLabel) + '</th>');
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
