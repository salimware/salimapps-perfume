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
    <!-- Summary Metric Cards -->
    <div class="row mb-3">
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('page.metric_total') }}</div>
            <i class="fa-solid fa-file-lines widget-stat-icon"></i>
            <div><small>{{ __('page.metric_total_desc') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-published">{{ $metrics['published'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('page.metric_published') }}</div>
            <i class="fa-solid fa-circle-check widget-stat-icon"></i>
            <div><small>{{ __('page.metric_published_desc') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-draft">{{ $metrics['draft'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('page.metric_draft') }}</div>
            <i class="fa-solid fa-file-pen widget-stat-icon"></i>
            <div><small>{{ __('page.metric_draft_desc') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <div class="ibox bg-danger color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-trash">{{ $metrics['trash'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('page.metric_trash') }}</div>
            <i class="fa-solid fa-trash-can widget-stat-icon"></i>
            <div><small>{{ __('page.metric_trash_desc') }}</small></div>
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
            <div class="ml-auto">
              <a href="{{ route('pages.add') }}" id="button-add" data-toggle="tooltip" title="{{ __('page.button_add') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-plus"></i> {{ __('page.button_add') }}</a>
              <button type="button" id="button-delete" data-toggle="tooltip" title="{{ __('page.button_delete') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger"><i class="fa-solid fa-trash-can"></i> {{ __('page.button_delete') }}</button>
            </div>
          </div>
          <div class="ibox-body" id="form-body">
            <div class="table-responsive">
              <div style="display: flex; justify-content: space-between; margin-bottom: 10px;" class="container-fluid">
                <div class="col-sm-6 col-12">
                  <div class="col row">
                    <div class="form-group col-sm-4">
                      <div class="input-group-icon">
                        <div class="input-icon">
                          <i class="fa-solid fa-filter"></i>
                        </div>
                        <select name="filter" id="input-filter" class="form-select form-select-filter">
                          <option value="0">{{ __('page.text_show_all') }}</option>
                          <option value="1">{{ __('page.text_published') }}</option>
                          <option value="2">{{ __('page.text_draft') }}</option>
                          <option value="3">{{ __('page.text_trash') }}</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group col-sm-6">
                      <div class="input-group-icon">
                        <div class="input-icon">
                          <i class="fa-solid fa-tag"></i>
                        </div>
                        <select name="bulk" id="input-bulk" class="form-select form-select-filter">
                          <option value="0">{{ __('page.text_bulk_action') }}</option>
                          <option value="1">{{ __('page.text_published') }}</option>
                          <option value="2">{{ __('page.text_draft') }}</option>
                          <option value="3">{{ __('page.text_trash') }}</option>
                        </select>
                      </div>
                    </div>
                    <button type="button" id="button-apply" data-toggle="tooltip" title="{{ __('page.button_app') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading" class="btn btn-secondary btn-sm col-sm-2"><i class="fa-solid fa-circle-check"></i> {{ __('page.button_app') }}</button>
                  </div>
                </div>
                <div class="col-sm-6 col-12">
                  <div class="form-group ms-5">
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                      </div>
                      <input type="text" name="search" id="input-search" placeholder="{{ __('page.text_search') }}" class="form-control"/>
                    </div>
                  </div>
                </div>
              </div>
              <table id="table-pages" class="table table-bordered table-hover dataTable">
                <thead>
                  <tr>
                    <th>
                      <input type="checkbox" onclick="$('input[name*=\'selected\']').prop('checked', this.checked);" />
                    </th>
                    <th>{{ __('page.column_date') }}</th>
                    <th>{{ __('page.column_title') }}</th>
                    <th>{{ __('page.column_user') }}</th>
                    <th>{{ __('page.column_status') }}</th>
                    <th>{{ __('page.column_action') }}</th>
                  </tr>
                </thead>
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
          return '<input type="checkbox" name="selected[]" value="' + row.page_id + '">';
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
            return '<span class="badge badge-danger" style="border-radius: 12px; padding: 4px 10px; font-size: 11px;"><i class="fa-solid fa-trash-can me-1"></i> {{ __("page.text_trash") }}</span>';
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
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
              <li><a class="dropdown-item" href="` + row.edit + `"><i class='fa-solid fa-pen-to-square me-1'></i> {{ __('page.text_edit') }}</a></li>
              <li><a class="dropdown-item" href="javascript:duplicatePage('` + row.encrypt_id + `')"><i class='fa-solid fa-clone me-1'></i> {{ __('page.text_duplicate') }}</a></li>
              <li><a class="dropdown-item" href="javascript:trashPage('` + row.encrypt_id + `')"><i class='fa-solid fa-trash-can me-1'></i> {{ __('page.text_delete') }}</a></li>
              <li><a class="dropdown-item" href="` + row.view + `" target="_blank"><i class='fa-solid fa-eye me-1'></i> {{ __('page.text_view') }}</a></li>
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
        success: function(response) {
          if (response.status === 'success') {
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'success',
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });

            if (response.new_status === 1) {
              btn.removeClass('btn-warning text-white').addClass('btn-success')
                 .attr('title', '{{ __("page.tooltip_toggle_draft") }}')
                 .html('<i class="fa-solid fa-circle-check me-1"></i> {{ __("page.text_published") }}');
            } else {
              btn.removeClass('btn-success').addClass('btn-warning text-white')
                 .attr('title', '{{ __("page.tooltip_toggle_publish") }}')
                 .html('<i class="fa-solid fa-file-pen me-1"></i> {{ __("page.text_draft") }}');
            }

            if (response.metrics) {
              updateMetricCards(response.metrics);
            }
          } else {
            btn.html(originalHtml);
          }
        },
        error: function() {
          btn.html(originalHtml);
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal memperbarui status halaman.'
          });
        },
        complete: function() {
          btn.prop('disabled', false);
        }
      });
    });
  }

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
        });
        if (json['metrics']) {
          updateMetricCards(json['metrics']);
        }
        populateData();
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-body').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>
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
        });
        if (json['metrics']) {
          updateMetricCards(json['metrics']);
        }
        populateData();
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-body').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>
          Warning!</strong>` + thrownError + `</div>`);
      }
    });
  }

  $('#input-filter').on('change', function() {
    populateData();
  });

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
        data: '_token={{ csrf_token() }}&bulk=' + bulk + "&" + selected,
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
            });
            if (json['metrics']) {
              updateMetricCards(json['metrics']);
            }
            populateData();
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
            data: '_token={{ csrf_token() }}&' + selected,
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
                });
                if (json['metrics']) {
                  updateMetricCards(json['metrics']);
                }
                populateData();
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
