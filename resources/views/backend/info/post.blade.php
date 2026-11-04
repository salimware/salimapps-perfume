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
    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ml-auto">
              <a href="{{ route('posts.add') }}" id="button-add" data-toggle="tooltip" title="{{ __('post.button_add') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-plus"></i> {{ __('post.button_add') }}</a>
              <button type="button" id="button-delete" data-toggle="tooltip" title="{{ __('post.button_delete') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger"><i class="fa-solid fa-trash-can"></i> {{ __('post.button_delete') }}</button>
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
                          <option value="0">{{ __('post.text_show_all') }}</option>
                          <option value="1">{{ __('post.text_published') }}</option>
                          <option value="2">{{ __('post.text_draft') }}</option>
                          <option value="3">{{ __('post.text_trash') }}</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group col-sm-6">
                      <div class="input-group-icon">
                        <div class="input-icon">
                          <i class="fa-solid fa-tag"></i>
                        </div>
                        <select name="bulk" id="input-bulk" class="form-select form-select-filter">
                          <option value="0">{{ __('post.text_bulk_action') }}</option>
                          <option value="1">{{ __('post.text_published') }}</option>
                          <option value="2">{{ __('post.text_draft') }}</option>
                          <option value="3">{{ __('post.text_trash') }}</option>
                        </select>
                      </div>
                    </div>
                    <button type="button" id="button-apply" data-toggle="tooltip" title="{{ __('post.button_app') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading" class="btn btn-secondary btn-sm col-sm-2"><i class="fa-solid fa-circle-check"></i> {{ __('post.button_app') }}</button>
                  </div>
                </div>
                <div class="col-sm-6 col-12">
                  <div class="form-group ms-5">
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                      </div>
                      <input type="text" name="search" id="input-search" placeholder="{{ __('post.text_search') }}" class="form-control"/>
                    </div>
                  </div>
                </div>
              </div>
              <table id="table-posts" class="table table-bordered table-hover dataTable">
                <thead>
                  <tr>
                    <th>
                      <input type="checkbox" onclick="$('input[name*=\'selected\']').prop('checked', this.checked);" />
                    </th>
                    <th>{{ __('post.column_image') }}</th>
                    <th>{{ __('post.column_date') }}</th>
                    <th>{{ __('post.column_title') }}</th>
                    <th>{{ __('post.column_user') }}</th>
                    <th>{{ __('post.column_status') }}</th>
                    <th>{{ __('post.column_action') }}</th>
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

  $(document).ready(function() {
    populateData();
  });

  function populateData() {
    var filter = $('#input-filter').val();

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
        }
      },
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      columns: [
      { data: 'post_id', name: 'post_id'},
      { data: 'image', name: 'image'},
      { data: 'date_added', name: 'date_added'},
      { data: 'title', name: 'title'},
      { data: 'full_name', name: 'full_name'},
      { data: 'status', name: 'status'},
      { data: null, name: 'edit' }],
      columnDefs: [ 
      {
        'targets': 0,
        'searchable': false,
        'orderable': false,
        'width': '1%',
        'className': 'text-center',
        'render': function (data, type, row, meta){
          return '<input type="checkbox" name="selected[]" value="' + row.post_id + '">';
        }
      },
      {
        'targets': 1,
        'searchable': false,
        'orderable': false,
        'width': '70px',
        'className': 'text-center',
        'render': function (data, type, row, meta){
          return '<img src="' + row.image + '" class="img-thumbnail" style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px;" alt="thumbnail"/>';
        }
      },
      {
        'targets': 5,
        'className': 'text-center',
        'render': function ( data, type, row, meta) {
          if (row.status == 1) {
            return `<span class="badge badge-success">{{ __('post.text_published') }}</span>`;
          } else if (row.status == 2) {
            return `<span class="badge badge-warning">{{ __('post.text_draft') }}</span>`;
          } else {
            return `<span class="badge badge-danger">{{ __('post.text_trash') }}</span>`;
          }
        }
      },
      {
        'targets': 6,
        'searchable': false,
        'orderable': false,
        'className': 'text-center',
        'render': function ( data, type, row, meta) {
          return `<div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-ellipsis"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
              <li><a class="dropdown-item" href="` + row.edit + `"><i class='fa-solid fa-pen-to-square'></i> {{ __('post.text_edit') }}</a></li>
              <li><a class="dropdown-item" href="javascript:duplicatePost('` + row.encrypt_id + `')"><i class='fa-solid fa-clone'></i> {{ __('post.text_duplicate') }}</a></li>
              <li><a class="dropdown-item" href="javascript:trashPost('` + row.encrypt_id + `')"><i class='fa-solid fa-trash-can'></i> {{ __('post.text_delete') }}</a></li>
              <li><a class="dropdown-item" href="` + row.view + `" target="_blank"><i class='fa-solid fa-eye'></i> {{ __('page.text_view') }}</a></li>
            </ul>
          </div>`;
        }
      }],
      order: [[2, 'desc']],
      initComplete: function(settings) {
        $('#input-search').keyup(function(e) {
          var value = $('#input-search').val();
          
          if (e.keyCode == 13) {
            table.search(value).draw();
          } else {
            if (value.length == 0) table.search(value).draw();
          }
        });
      }
    });
  }

  function duplicatePost(post_id) {
    $.ajax({
      url: '{{ route("posts.duplicate") }}',
      type: 'post',
      data: 'primary_key=' + post_id,
      dataType: 'json',
      success: function(json) {
        Swal.fire({
          icon: "success",
          title: json['message'],
          showConfirmButton: false,
          timer: 1500
        }).then((result) => {
          populateData();
        });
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

  function trashPost(post_id) {
    $.ajax({
      url: '{{ route("posts.trash") }}',
      type: 'post',
      data: 'primary_key=' + post_id,
      dataType: 'json',
      success: function(json) {
        Swal.fire({
          icon: "success",
          title: json['message'],
          showConfirmButton: false,
          timer: 1500
        }).then((result) => {
          populateData();
        });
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
        text: "{{ __('post.error_bulk') }}",
        icon: 'warning',
      });
    } else if (selected != '') {
      $.ajax({
        url: '{{ route("posts.bulk") }}',
        type: 'post',
        data: 'bulk=' + bulk + "&" + selected,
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
            data: selected,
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
