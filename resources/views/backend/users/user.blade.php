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
              <a href="{{ route('users.add') }}" id="button-add" data-toggle="tooltip" title="Add New" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-plus"></i></a>
              <button type="button" id="btn-delete" data-toggle="tooltip" title="Delete Data" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger"><i class="fa fa-trash"></i></button>
            </div>
          </div>
          <div class="ibox-body" id="form-body">
            <div class="table-responsive">
              <table id="table-users" class="table table-bordered table-hover dataTable">
                <thead>
                  <tr>
                    <th>
                      <input type="checkbox" onclick="$('input[name*=\'selected\']').prop('checked', this.checked);" />
                    </th>
                    <th>{{ __('user.column_image') }}</th>
                    <th>{{ __('user.column_username') }}</th>
                    <th>{{ __('user.column_email') }}</th>
                    <th>{{ __('user.column_phone') }}</th>
                    <th>{{ __('user.column_usergroup') }}</th>
                    <th>{{ __('user.column_status') }}</th>
                    <th>{{ __('user.column_action') }}</th>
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
    var table = $('#table-users').DataTable({
      destroy: true,
      pageResize: true,
      processing: true,
      serverSide: true,
      lengthChange: false,
      responsive: true, 
      autoWidth: false,
      ajax: "{{ route('users.datatables') }}",
      columns: [
      { data: 'user_id', name: 'user_id'},
      { data: 'image', name: 'image'},
      { data: 'user_name', name: 'user_name'},
      { data: 'email', name: 'email'},
      { data: 'phone', name: 'phone'},
      { data: 'user_group_name', name: 'user_group_name' },
      { data: 'status', name: 'status' },
      { data: null, name: 'edit' }],
      columnDefs: [ 
      {
        'targets': 0,
        'searchable': false,
        'orderable': false,
        'width': '1%',
        'className': 'text-center',
        'render': function (data, type, row, meta){
          return '<input type="checkbox" name="selected[]" value="' + row.user_id + '">';
        }
      },
      {
        'targets': 1,
        'searchable': false,
        'orderable': false,
        'className': 'text-nowrap',
        'render': function ( data, type, row, meta) {
          return '<img src="' + row.image + '" class="img-thumbnail" style="width: 50px;"/>';
        }
      },
      {
        'targets': 6,
        'className': 'text-center',
        'render': function ( data, type, row, meta) {
          if (row.status == 1) {
            return `<span class="badge badge-success">Aktif</span>`;
          } else {
            return `<span class="badge badge-danger">Non Aktif</span>`;
          }
        }
      },
      {
        'targets': 7,
        'searchable': false,
        'orderable': false,
        'className': 'text-center',
        'render': function ( data, type, row, meta) {
          return '<a href="' + row.edit + '" data-toggle="tooltip" title="Edit Data" class="btn btn-round btn-sm btn-info"><i class="fa fa-pencil"></i></a>';
        }
      }],
      order: [[1, 'asc']],
      initComplete: function(settings) {
        $('#'+settings.nTable.id+'_filter input').unbind().keyup(function(e) {
          var value = $(this).val();

          if (e.keyCode == 13) {
            table.search(value).draw();
          } else {
            if (value.length == 0) table.search(value).draw();
          }
        });

        $(document).on('click', '#'+settings.nTable.id+'_filter button', function(){
          var value = $('#'+settings.nTable.id+'_filter input').val('');
          $('#'+settings.nTable.id).DataTable({
           "retrieve": true,
         }).search('').draw();
        });
      },
      drawCallback: function () {
        $( '#table-users thead tr th' ).css('font-weight', 'bold');
      }
    });

    new $.fn.dataTable.Buttons( table, {
      name: 'commands',
      buttons: [
      {
        extend:    'copyHtml5',
        text:      '<i class="fas fa-clone"></i>',
        titleAttr: 'Copy'
      },
      {
        extend:    'excelHtml5',
        text:      '<i class="fa-solid fa-file-excel"></i>',
        titleAttr: 'Excel'
      },
      {
        extend:    'csvHtml5',
        text:      '<i class="fa-solid fa-file"></i>',
        titleAttr: 'CSV'
      },
      {
        extend:    'pdfHtml5',
        text:      '<i class="fa-solid fa-file-pdf"></i>',
        titleAttr: 'PDF'
      },
      {
        extend:    'print',
        text:      '<i class="fas fa-print"></i>',
        titleAttr: 'Print'
      }]
    });

    table.buttons().containers().appendTo('#table-users_wrapper .col-md-6:eq(0)');
    $("#table-users_wrapper > div > div > div").removeClass("btn-group");
  }

  $('#btn-delete').on('click', function() {
    var button = $(this);
    var last = button.html();

    swal.fire({
      title: 'Konfirmasi',
      text: 'Yakin akan menghapus data tersebut?',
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
            url: '{{ route("users.delete") }}',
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
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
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
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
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