@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .metric-stat-card {
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    border: 1px solid #e2e8f0;
  }
  .metric-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
    border-color: #cbd5e1;
  }
  .metric-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  .status-toggle {
    transition: all 0.2s ease;
  }
  .status-toggle:hover {
    transform: scale(1.05);
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  {{-- Executive Page Heading --}}
  <div class="page-heading">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-3">
      <div>
        <h1 class="page-title mb-1 fw-bold text-dark font-22">
          <i class="fa-solid fa-file-lines text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          Manajemen Halaman Statis &bull; Kelola halaman informasi, kebijakan privasi, syarat ketentuan, dan profil
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-home me-1"></i> {{ __('page.text_home') }}
        </a>
        <a href="{{ route('pages.add') }}" id="button-add" data-bs-toggle="tooltip" title="{{ __('page.button_add') }}" class="btn btn-primary btn-sm">
          <i class="fa fa-plus me-1"></i> {{ __('page.button_add') }}
        </a>
        <button type="button" id="button-delete" data-bs-toggle="tooltip" title="{{ __('page.button_delete') }}" class="btn btn-outline-danger btn-sm">
          <i class="fa-solid fa-trash-can me-1"></i> {{ __('page.button_delete') }}
        </button>
      </div>
    </div>

    {{-- Breadcrumb Navigation --}}
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body py-2 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            @foreach ($breadcrumbs as $breadcrumb)
              @if ($breadcrumb['href'] !== '')
                <li class="breadcrumb-item">
                  <a href="{{ $breadcrumb['href'] }}" class="text-decoration-none">
                    <i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}
                  </a>
                </li>
              @else
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
                  {{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}
                </li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    {{-- Summary Metric Cards --}}
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #e0f2fe; color: #0284c7;">
              <i class="fa-solid fa-file-lines"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('page.metric_total') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-total">{{ $metrics['total'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('page.metric_total_desc') }}</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #dcfce7; color: #16a34a;">
              <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('page.metric_published') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-published">{{ $metrics['published'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('page.metric_published_desc') }}</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #fef3c7; color: #d97706;">
              <i class="fa-solid fa-file-pen"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('page.metric_draft') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-draft">{{ $metrics['draft'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('page.metric_draft_desc') }}</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #fee2e2; color: #dc2626;">
              <i class="fa-solid fa-trash-can"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('page.metric_trash') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-trash">{{ $metrics['trash'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('page.metric_trash_desc') }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Main Table Container --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <div class="fw-bold text-dark d-flex align-items-center">
          <i class="fa-solid fa-list-check text-primary me-2"></i> {{ $subtitle }}
        </div>
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="populateData();" title="Muat Ulang Data">
            <i class="fa-solid fa-arrows-rotate"></i>
          </button>
        </div>
      </div>

      <div class="card-body p-3 p-md-4" id="form-body">
        {{-- Filter Toolbar --}}
        <div class="p-3 mb-3 bg-light rounded-3 border">
          <div class="row g-2 align-items-center justify-content-between">
            <div class="col-12 col-md-7 d-flex flex-wrap align-items-center gap-2">
              <div class="input-group input-group-sm" style="max-width: 170px;">
                <span class="input-group-text bg-white"><i class="fa-solid fa-filter text-muted"></i></span>
                <select name="filter" id="input-filter" class="form-select form-select-sm">
                  <option value="0">{{ __('page.text_show_all') }}</option>
                  <option value="1">{{ __('page.text_published') }}</option>
                  <option value="2">{{ __('page.text_draft') }}</option>
                  <option value="3">{{ __('page.text_trash') }}</option>
                </select>
              </div>

              <div class="input-group input-group-sm" style="max-width: 180px;">
                <span class="input-group-text bg-white"><i class="fa-solid fa-tag text-muted"></i></span>
                <select name="bulk" id="input-bulk" class="form-select form-select-sm">
                  <option value="0">{{ __('page.text_bulk_action') }}</option>
                  <option value="1">{{ __('page.text_published') }}</option>
                  <option value="2">{{ __('page.text_draft') }}</option>
                  <option value="3">{{ __('page.text_trash') }}</option>
                </select>
              </div>

              <button type="button" id="button-apply" data-toggle="tooltip" title="{{ __('page.button_app') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-circle-check me-1"></i> {{ __('page.button_app') }}
              </button>
            </div>

            <div class="col-12 col-md-5">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" id="input-search" placeholder="{{ __('page.text_search') }}" class="form-control form-control-sm" autocomplete="off"/>
              </div>
            </div>
          </div>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
          <table id="table-pages" class="table table-bordered table-hover dataTable align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 1%; text-align: center;">
                  <input type="checkbox" class="form-check-input" onclick="$('input[name*=\'selected\']').prop('checked', this.checked);" />
                </th>
                <th style="width: 120px;">{{ __('page.column_date') }}</th>
                <th>{{ __('page.column_title') }}</th>
                <th style="width: 150px;">{{ __('page.column_user') }}</th>
                <th style="text-align: center; width: 120px;">{{ __('page.column_status') }}</th>
                <th style="text-align: center; width: 80px;">{{ __('page.column_action') }}</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')

<script type="text/javascript">

  function escapeHtml(text) {
    if (!text) return '';
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function updateMetricCards(metrics) {
    if (!metrics) return;
    if (metrics.total !== undefined) $('#metric-total').text(metrics.total);
    if (metrics.published !== undefined) $('#metric-published').text(metrics.published);
    if (metrics.draft !== undefined) $('#metric-draft').text(metrics.draft);
    if (metrics.trash !== undefined) $('#metric-trash').text(metrics.trash);
  }

  $(document).ready(function() {
    populateData();
  });

  function populateData() {
    var filter = $('#input-filter').val();

    var table = $('#table-pages').DataTable({
      destroy: true,
      pageResize: true,
      processing: true,
      serverSide: true,
      lengthChange: false,
      responsive: true, 
      autoWidth: false,
      searching: true,
      info: false,
      dom: "lrtp",
      ajax: {
        url: "{{ route('pages.datatables') }}",
        type: "get",
        data: function (d) {
          d.filter = filter;
        }
      },
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      columns: [
        { data: 'page_id', name: 'page_id'},
        { data: 'date_added', name: 'date_added'},
        { data: 'title', name: 'title'},
        { data: 'full_name', name: 'full_name'},
        { data: 'status', name: 'status'},
        { data: null, name: 'edit' }
      ],
      columnDefs: [ 
      {
        'targets': 0,
        'searchable': false,
        'orderable': false,
        'width': '1%',
        'className': 'text-center',
        'render': function (data, type, row, meta){
          return '<input type="checkbox" name="selected[]" value="' + row.page_id + '" class="form-check-input">';
        }
      },
      {
        'targets': 1,
        'className': 'text-nowrap',
        'render': function (data, type, row, meta){
          return '<small class="text-muted"><i class="fa-regular fa-calendar me-1"></i>' + row.date_added + '</small>';
        }
      },
      {
        'targets': 2,
        'render': function (data, type, row, meta){
          var safeTitle = escapeHtml(row.title);
          var viewLink = row.view ? '<a href="' + row.view + '" target="_blank" class="text-muted ms-1" title="{{ __("page.text_view") }}"><i class="fa-solid fa-arrow-up-right-from-square font-10"></i></a>' : '';
          return '<a href="' + row.edit + '" class="fw-bold text-dark text-decoration-none" title="{{ __("page.text_edit") }}">' + safeTitle + '</a> ' + viewLink;
        }
      },
      {
        'targets': 3,
        'render': function (data, type, row, meta){
          return '<span class="small text-secondary"><i class="fa-solid fa-user-circle text-muted me-1"></i>' + escapeHtml(row.full_name) + '</span>';
        }
      },
      {
        'targets': 4,
        'className': 'text-center',
        'render': function ( data, type, row, meta) {
          if (row.status == 1) {
            return '<button type="button" class="btn btn-xs btn-success status-toggle" data-id="' + row.encrypt_id + '" data-current="1" title="{{ __("page.tooltip_toggle_draft") }}" style="border-radius: 12px; padding: 2px 10px; font-size: 11px;"><i class="fa-solid fa-circle-check me-1"></i> {{ __("page.text_published") }}</button>';
          } else if (row.status == 2) {
            return '<button type="button" class="btn btn-xs btn-warning text-white status-toggle" data-id="' + row.encrypt_id + '" data-current="2" title="{{ __("page.tooltip_toggle_publish") }}" style="border-radius: 12px; padding: 2px 10px; font-size: 11px;"><i class="fa-solid fa-file-pen me-1"></i> {{ __("page.text_draft") }}</button>';
          } else {
            return '<span class="badge bg-danger" style="border-radius: 12px; padding: 4px 10px; font-size: 11px;"><i class="fa-solid fa-trash-can me-1"></i> {{ __("page.text_trash") }}</span>';
          }
        }
      },
      {
        'targets': 5,
        'searchable': false,
        'orderable': false,
        'className': 'text-center',
        'width': '80px',
        'render': function ( data, type, row, meta) {
          return `<div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-ellipsis"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="dropdownMenuButton1">
              <li><a class="dropdown-item" href="` + row.edit + `"><i class='fa-solid fa-pen-to-square me-2 text-primary'></i> {{ __('page.text_edit') }}</a></li>
              <li><a class="dropdown-item" href="javascript:duplicatePage('` + row.encrypt_id + `')"><i class='fa-solid fa-clone me-2 text-info'></i> {{ __('page.text_duplicate') }}</a></li>
              <li><a class="dropdown-item text-danger" href="javascript:trashPage('` + row.encrypt_id + `')"><i class='fa-solid fa-trash-can me-2'></i> {{ __('page.text_delete') }}</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="` + row.view + `" target="_blank"><i class='fa-solid fa-arrow-up-right-from-square me-2 text-secondary'></i> {{ __('page.text_view') }}</a></li>
            </ul>
          </div>`;
        }
      }],
      order: [[1, 'desc']],
      initComplete: function(settings) {
        $('#input-search').off('keyup change').on('keyup', function(e) {
          var value = $('#input-search').val();
          if (e.keyCode == 13 || value.length == 0) {
            table.search(value).draw();
          }
        });
      }
    });

    // Quick Status Toggle Event
    $('#table-pages').off('click', '.status-toggle').on('click', '.status-toggle', function() {
      var btn = $(this);
      var encryptId = btn.data('id');
      var originalHtml = btn.html();

      btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

      $.ajax({
        url: '{{ route("pages.toggle.status") }}',
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          primary_key: encryptId
        },
        dataType: 'json',
        success: function(json) {
          if (json.status === 'success') {
            const Toast = Swal.mixin({
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 1800,
              timerProgressBar: true
            });
            Toast.fire({
              icon: 'success',
              title: json.message
            });

            if (json.metrics) {
              updateMetricCards(json.metrics);
            }
            populateData();
          } else {
            btn.prop('disabled', false).html(originalHtml);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: json.message || 'Gagal mengubah status.'
            });
          }
        },
        error: function(xhr, ajaxOptions, thrownError) {
          btn.prop('disabled', false).html(originalHtml);
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: thrownError || 'Gagal menghubungi server.'
          });
        }
      });
    });
  }

  $('#input-filter').on('change', function() {
    populateData();
  });

  function duplicatePage(page_id) {
    $.ajax({
      url: '{{ route("pages.duplicate") }}',
      type: 'post',
      data: {
        _token: '{{ csrf_token() }}',
        primary_key: page_id
      },
      dataType: 'json',
      success: function(json) {
        Swal.fire({
          icon: "success",
          title: json['message'],
          showConfirmButton: false,
          timer: 1500
        }).then((result) => {
          if (json.metrics) updateMetricCards(json.metrics);
          populateData();
        });
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-body').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button><strong>
          Warning!</strong>` + thrownError + `</div>`);
      }
    });
  }

  function trashPage(page_id) {
    $.ajax({
      url: '{{ route("pages.trash") }}',
      type: 'post',
      data: {
        _token: '{{ csrf_token() }}',
        primary_key: page_id
      },
      dataType: 'json',
      success: function(json) {
        Swal.fire({
          icon: "success",
          title: json['message'],
          showConfirmButton: false,
          timer: 1500
        }).then((result) => {
          if (json.metrics) updateMetricCards(json.metrics);
          populateData();
        });
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-body').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button><strong>
          Warning!</strong>` + thrownError + `</div>`);
      }
    });
  }

  $('#button-apply').on('click', function() {
    var button = $(this);
    var last = button.html();

    var selected = $('input[name="selected[]"]:checked').serialize();
    var bulk = $('#input-bulk').val();

    if (bulk == 0) {
      swal.fire({
        title: "{{ __('user.text_warning') }}",
        text: "{{ __('page.error_bulk') }}",
        icon: 'warning',
      });
    } else if (selected != '') {
      $.ajax({
        url: '{{ route("pages.bulk") }}',
        type: 'post',
        data: 'bulk=' + bulk + "&" + selected + '&_token={{ csrf_token() }}',
        dataType: 'json',
        beforeSend: function() {
          button.html(button.attr("data-loading-text"));
          button.prop('disabled', true);
        },
        complete: function() {
          button.html(last);
          button.prop('disabled', false);
        },
        success: function(json) {
          $('#div-warning').remove();
          
          if (json['status'] == 'error') {
            if (json['message']) {
              $('#form-body').prepend(`
                <div id="div-warning" class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                `);
            }
          } else {
            Swal.fire({
              icon: "success",
              title: json['message'],
              showConfirmButton: false,
              timer: 1500
            }).then((result) => {
              if (json.metrics) updateMetricCards(json.metrics);
              populateData();
            });
          }
        },
        error: function(xhr, ajaxOptions, thrownError) {
          $('#div-warning').remove();
          $('#form-body').prepend(`
            <div id="div-warning" class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + thrownError + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            `);
        }
      });
    } else {
      swal.fire({
        title: "{{ __('user.text_warning') }}",
        text: "{{ __('user.delete_choice') }}",
        icon: 'warning',
      });
    }
  });

  $('#button-delete').on('click', function() {
    var button = $(this);
    var last = button.html();

    swal.fire({
      title: "{{ __('page.text_confirm') }}",
      text: "{{ __('page.text_confirm_delete') }}",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes'
    }).then((result) => {
      if (result.value) {
        var selected = $('input[name="selected[]"]:checked').serialize();

        if (selected != '') {
          $.ajax({
            url: '{{ route("pages.delete") }}',
            type: 'post',
            data: selected + '&_token={{ csrf_token() }}',
            dataType: 'json',
            beforeSend: function() {
              button.html(button.attr("data-loading-text"));
              button.prop('disabled', true);
            },
            complete: function() {
              button.html(last);
              button.prop('disabled', false);
            },
            success: function(json) {
              $('#div-warning').remove();
              
              if (json['status'] == 'error') {
                if (json['message']) {
                  $('#form-body').prepend(`
                    <div id="div-warning" class="alert alert-warning alert-dismissible fade show" role="alert">
                      <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                  `);
                }
              } else {
                Swal.fire({
                  icon: "success",
                  title: json['message'],
                  showConfirmButton: false,
                  timer: 1500
                }).then((result) => {
                  if (json.metrics) updateMetricCards(json.metrics);
                  populateData();
                });
              }
            },
            error: function(xhr, ajaxOptions, thrownError) {
              $('#div-warning').remove();
              $('#form-body').prepend(`
                <div id="div-warning" class="alert alert-danger alert-dismissible fade show" role="alert">
                  <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + thrownError + `</div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              `);
            }
          });
        } else {
          swal.fire({
            title: "{{ __('user.text_warning') }}",
            text: "{{ __('user.delete_choice') }}",
            icon: 'warning',
          });
        }
      }
    });
  });

</script>

@endpush
