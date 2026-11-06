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
          <i class="fa-solid fa-newspaper text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          Manajemen Artikel & Wawasan &bull; Publikasikan berita, tutorial, dan artikel blog website
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-home me-1"></i> {{ __('post.text_home') }}
        </a>
        <a href="{{ route('categories') }}" id="button-categories" data-bs-toggle="tooltip" title="{{ __('category.text_category') }}" class="btn btn-outline-info btn-sm">
          <i class="fa-solid fa-tags me-1"></i> {{ __('category.text_category') }}
        </a>
        <a href="{{ route('posts.add') }}" id="button-add" data-bs-toggle="tooltip" title="{{ __('post.button_add') }}" class="btn btn-primary btn-sm">
          <i class="fa fa-plus me-1"></i> {{ __('post.button_add') }}
        </a>
        <button type="button" id="button-delete" data-bs-toggle="tooltip" title="{{ __('post.button_delete') }}" class="btn btn-outline-danger btn-sm">
          <i class="fa-solid fa-trash-can me-1"></i> {{ __('post.button_delete') }}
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
    {{-- Executive Summary Metric Cards --}}
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #e0f2fe; color: #0284c7;">
              <i class="fa-solid fa-newspaper"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('post.metric_total') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-total">{{ $metrics['total'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('post.metric_total_desc') }}</small>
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
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('post.metric_published') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-published">{{ $metrics['published'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('post.metric_published_desc') }}</small>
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
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('post.metric_draft') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-draft">{{ $metrics['draft'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('post.metric_draft_desc') }}</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #f3e8ff; color: #9333ea;">
              <i class="fa-solid fa-eye"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('post.metric_views') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-views">{{ number_format($metrics['views'] ?? 0) }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('post.metric_views_desc') }}</small>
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
          <div class="row g-2 align-items-center">
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="fa-solid fa-filter text-muted"></i></span>
                <select name="filter" id="input-filter" class="form-select form-select-sm">
                  <option value="0">{{ __('post.text_show_all') }}</option>
                  <option value="1">{{ __('post.text_published') }}</option>
                  <option value="2">{{ __('post.text_draft') }}</option>
                  <option value="3">{{ __('post.text_trash') }}</option>
                </select>
              </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="fa-solid fa-folder text-muted"></i></span>
                <select name="category_id" id="input-category-filter" class="form-select form-select-sm">
                  <option value="0">{{ __('post.text_all_categories') }}</option>
                  @if (!empty($categories))
                    @foreach ($categories as $cat)
                      <option value="{{ $cat->post_category_id }}">{{ $cat->post_category_title }}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 col-12">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="fa-solid fa-user-pen text-muted"></i></span>
                <select name="user_id" id="input-user-filter" class="form-select form-select-sm">
                  <option value="0">{{ __('post.text_all_authors') }}</option>
                  @if (!empty($authors))
                    @foreach ($authors as $author)
                      <option value="{{ $author->user_id }}">{{ $author->full_name }}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-lg-4 col-md-12 col-12">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" id="input-search" placeholder="{{ __('post.text_search') }}" class="form-control form-control-sm" autocomplete="off"/>
                <button type="button" class="btn btn-outline-secondary" id="button-reset-filter" title="Reset Filter">
                  <i class="fa-solid fa-rotate-left"></i>
                </button>
              </div>
            </div>
          </div>
          <hr class="my-2">
          <div class="row g-2 align-items-center">
            <div class="col-auto">
              <span class="small text-muted fw-bold me-1"><i class="fa-solid fa-check-double text-primary"></i> {{ __('post.text_bulk_action') }}:</span>
            </div>
            <div class="col-auto">
              <select name="bulk" id="input-bulk" class="form-select form-select-sm">
                <option value="0">{{ __('post.text_bulk_action') }}</option>
                <option value="1">{{ __('post.text_published') }}</option>
                <option value="2">{{ __('post.text_draft') }}</option>
                <option value="3">{{ __('post.text_trash') }}</option>
              </select>
            </div>
            <div class="col-auto">
              <button type="button" id="button-apply" data-toggle="tooltip" title="{{ __('post.button_app') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-circle-check me-1"></i> {{ __('post.button_app') }}
              </button>
            </div>
          </div>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
          <table id="table-posts" class="table table-bordered table-hover dataTable align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 1%; text-align: center;">
                  <input type="checkbox" class="form-check-input" onclick="$('input[name*=\'selected\']').prop('checked', this.checked);" />
                </th>
                <th style="width: 60px; text-align: center;">{{ __('post.column_image') }}</th>
                <th style="width: 100px;">{{ __('post.column_date') }}</th>
                <th>{{ __('post.column_title') }}</th>
                <th>{{ __('post.column_categories') }}</th>
                <th style="width: 130px;">{{ __('post.column_user') }}</th>
                <th style="text-align: center; width: 90px;">{{ __('post.column_views') }}</th>
                <th style="text-align: center; width: 120px;">{{ __('post.column_status') }}</th>
                <th style="text-align: center; width: 80px;">{{ __('post.column_action') }}</th>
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
    return $('<div>').text(text).html();
  }

  function updateMetricCards(m) {
    if (!m) return;
    if ($('#metric-total').length) $('#metric-total').text(m.total ?? 0);
    if ($('#metric-published').length) $('#metric-published').text(m.published ?? 0);
    if ($('#metric-draft').length) $('#metric-draft').text(m.draft ?? 0);
    if ($('#metric-views').length) $('#metric-views').text(Number(m.views ?? 0).toLocaleString());
  }

  $(document).ready(function() {
    populateData();
  });

  function populateData() {
    var filter = $('#input-filter').val();
    var categoryId = $('#input-category-filter').val() || 0;
    var userId = $('#input-user-filter').val() || 0;

    var table = $('#table-posts').DataTable({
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
        url: "{{ route('posts.datatables') }}",
        type: "get",
        data: function (d) {
          d.filter = filter;
          d.category_id = categoryId;
          d.user_id = userId;
        }
      },
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      columns: [
        { data: 'post_id', name: 'posts.post_id'},
        { data: 'image', name: 'posts.image'},
        { data: 'date_added', name: 'posts.created_at'},
        { data: 'title', name: 'posts.title'},
        { data: 'categories', name: 'categories'},
        { data: 'full_name', name: 'users.full_name'},
        { data: 'views', name: 'posts.views'},
        { data: 'status', name: 'posts.status'},
        { data: null, name: 'action'}
      ],
      columnDefs: [ 
      {
        'targets': 0,
        'searchable': false,
        'orderable': false,
        'width': '1%',
        'className': 'text-center',
        'render': function (data, type, row, meta){
          return '<input type="checkbox" name="selected[]" value="' + row.post_id + '" class="form-check-input">';
        }
      },
      {
        'targets': 1,
        'searchable': false,
        'orderable': false,
        'width': '60px',
        'className': 'text-center',
        'render': function (data, type, row, meta){
          return '<img src="' + row.image + '" class="img-thumbnail" style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px;" alt="thumbnail"/>';
        }
      },
      {
        'targets': 2,
        'width': '100px',
        'render': function (data, type, row, meta){
          return '<small class="text-muted"><i class="fa-regular fa-calendar me-1"></i>' + row.date_added + '</small>';
        }
      },
      {
        'targets': 3,
        'render': function (data, type, row, meta){
          var safeTitle = escapeHtml(row.title);
          var featuredBadge = (row.is_featured == 1) ? '<span class="badge bg-warning text-dark me-1" title="{{ __("post.text_featured") }}"><i class="fa-solid fa-star"></i></span>' : '';
          var viewLink = row.view ? '<a href="' + row.view + '" target="_blank" class="text-muted ms-1" title="{{ __("post.text_view") }}"><i class="fa-solid fa-arrow-up-right-from-square font-10"></i></a>' : '';
          return featuredBadge + '<a href="' + row.edit + '" class="fw-bold text-dark text-decoration-none" title="{{ __("post.text_edit") }}">' + safeTitle + '</a> ' + viewLink;
        }
      },
      {
        'targets': 4,
        'searchable': false,
        'orderable': false,
        'render': function (data, type, row, meta){
          if (row.categories && row.categories.length > 0) {
            return row.categories.map(function(c) {
              return '<span class="badge bg-light text-dark border me-1 mb-1" style="font-weight: 500; font-size: 11px;"><i class="fa-solid fa-tag text-muted me-1 font-10"></i>' + escapeHtml(c.title) + '</span>';
            }).join('');
          }
          return '<span class="text-muted fst-italic" style="font-size: 11px;">-</span>';
        }
      },
      {
        'targets': 5,
        'width': '130px',
        'render': function (data, type, row, meta){
          return '<span class="small text-secondary"><i class="fa-solid fa-user-circle text-muted me-1"></i>' + escapeHtml(row.full_name) + '</span>';
        }
      },
      {
        'targets': 6,
        'className': 'text-center',
        'width': '90px',
        'render': function (data, type, row, meta){
          return '<span class="badge bg-light text-dark border px-2 py-1" style="font-weight: 600; font-size: 11px;"><i class="fa-solid fa-eye text-primary me-1"></i>' + row.views_formatted + '</span>';
        }
      },
      {
        'targets': 7,
        'className': 'text-center',
        'width': '120px',
        'render': function ( data, type, row, meta) {
          if (row.status == 1) {
            return '<button type="button" class="btn btn-xs btn-success status-toggle" data-id="' + row.encrypt_id + '" data-current="1" title="{{ __("post.tooltip_toggle_draft") }}" style="border-radius: 12px; padding: 2px 10px; font-size: 11px;"><i class="fa-solid fa-circle-check me-1"></i> {{ __("post.text_published") }}</button>';
          } else if (row.status == 2) {
            return '<button type="button" class="btn btn-xs btn-warning text-white status-toggle" data-id="' + row.encrypt_id + '" data-current="2" title="{{ __("post.tooltip_toggle_publish") }}" style="border-radius: 12px; padding: 2px 10px; font-size: 11px;"><i class="fa-solid fa-file-pen me-1"></i> {{ __("post.text_draft") }}</button>';
          } else {
            return '<span class="badge bg-danger" style="border-radius: 12px; padding: 4px 10px; font-size: 11px;"><i class="fa-solid fa-trash-can me-1"></i> {{ __("post.text_trash") }}</span>';
          }
        }
      },
      {
        'targets': 8,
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
              <li><a class="dropdown-item" href="` + row.edit + `"><i class='fa-solid fa-pen-to-square me-2 text-primary'></i> {{ __('post.text_edit') }}</a></li>
              <li><a class="dropdown-item" href="javascript:duplicatePost('` + row.encrypt_id + `')"><i class='fa-solid fa-clone me-2 text-info'></i> {{ __('post.text_duplicate') }}</a></li>
              <li><a class="dropdown-item text-danger" href="javascript:trashPost('` + row.encrypt_id + `')"><i class='fa-solid fa-trash-can me-2'></i> {{ __('post.text_delete') }}</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="` + row.view + `" target="_blank"><i class='fa-solid fa-arrow-up-right-from-square me-2 text-secondary'></i> {{ __('post.text_view') }}</a></li>
            </ul>
          </div>`;
        }
      }],
      order: [[2, 'desc']],
      initComplete: function(settings) {
        $('#input-search').off('keyup change').on('keyup', function(e) {
          var value = $('#input-search').val();
          if (e.keyCode == 13 || value.length == 0) {
            table.search(value).draw();
          }
        });
      }
    });
  }

  // Filter change handlers
  $('#input-filter, #input-category-filter, #input-user-filter').on('change', function() {
    populateData();
  });

  // Reset filter button
  $('#button-reset-filter').on('click', function() {
    $('#input-filter').val('0');
    $('#input-category-filter').val('0');
    $('#input-user-filter').val('0');
    $('#input-search').val('');
    populateData();
  });

  // Status Quick-Toggle Handler
  $(document).on('click', '.status-toggle', function(e) {
    e.preventDefault();
    var button = $(this);
    var postId = button.attr('data-id');
    var originalHtml = button.html();

    button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

    $.ajax({
      url: '{{ route("posts.toggle.status") }}',
      type: 'post',
      data: {
        _token: '{{ csrf_token() }}',
        primary_key: postId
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
          button.prop('disabled', false).html(originalHtml);
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: json.message || '{{ __("post.error_warning") }}'
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        button.prop('disabled', false).html(originalHtml);
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: thrownError || '{{ __("post.error_warning") }}'
        });
      }
    });
  });

  function duplicatePost(post_id) {
    $.ajax({
      url: '{{ route("posts.duplicate") }}',
      type: 'post',
      data: {
        _token: '{{ csrf_token() }}',
        primary_key: post_id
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

  function trashPost(post_id) {
    $.ajax({
      url: '{{ route("posts.trash") }}',
      type: 'post',
      data: {
        _token: '{{ csrf_token() }}',
        primary_key: post_id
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
        text: "{{ __('post.error_bulk') }}",
        icon: 'warning',
      });
    } else if (selected != '') {
      $.ajax({
        url: '{{ route("posts.bulk") }}',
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
      title: "{{ __('post.text_confirm') }}",
      text: "{{ __('post.text_confirm_delete') }}",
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
            url: '{{ route("posts.delete") }}',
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
