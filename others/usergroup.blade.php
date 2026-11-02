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
              <button type="button" id="button-back" data-toggle="tooltip" title="Back" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-reply"></i></button>
            </div>
          </div>
          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-usergroup">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">
              <div class="form-group row align-items-center">
                <label class="col-sm-2 control-label" for="input-name">Nama Grup</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-user-o font-16"></i>
                    </div>
                    <input type="text" name="user_group_name" value="{{ $data['user_group_name'] }}" placeholder="Nama Grup" id="input-name" class="form-control"/>
                  </div>
                </div>
              </div>
              <hr>
              <div class="card">
                <div id="input-permissions" class="ul-list card-body">
                  <legend>Akses Menu</legend>
                  <ul class="main">
                    <li>
                      <input type="checkbox" name="main" id="input-permission" onclick="$('input[name*=\'permissions\']').prop('checked', this.checked);">
                      <label for="input-permission">List Menu</label>
                      <ul class="submain">
                        @foreach ($permissions as $permission)
                        <li>
                          <input type="checkbox" id="input-{{ $permission['id'] }}" name="permissions[]" value="{{ $permission['id'] }}" onclick="$('input[lang*=\'{{ $permission['permission'] }}\']').prop('checked', this.checked);" {{ $permission['checked'] ? 'checked' : '' }}>
                          <label for="input-{{ $permission['id'] }}">{{ $permission['name'] }}</label>
                          @if ($permission['children'])
                          <ul class="submain">
                            @foreach ($permission['children'] as $child_1)
                            <li>
                              <input type="checkbox" id="input-{{ $child_1['id'] }}" name="permissions[]" value="{{ $child_1['id'] }}" onclick="$('input[lang*=\'{{ $child_1['permission'] }}\']').prop('checked', this.checked);" lang="{{ $permission['permission'] }}" {{ $child_1['checked'] ? 'checked' : '' }}>
                              <label for="input-{{ $child_1['id'] }}">{{ $child_1['name'] }}</label>
                            </li>
                            @endforeach
                          </ul>
                          @endif
                        </li>
                        @endforeach
                      </ul>
                    </li>
                  </ul>
                </div>
              </div>
            </form>
            <hr>
            <div class="form-group row">
              <div class="col-sm-12 ml-sm-auto">
                <button id="button-save" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-info" type="button">Simpan</button>
                <button id="button-cancel" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger" type="button">Batal</button>
              </div>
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

  });

  $('#button-save').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("usergroup.save") }}',
      type: 'post',
      data: $('#form-usergroup').serialize(),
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
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json['status'] == 'error') {
          if (json['message']) {
            $('#form-usergroup').prepend(
              '<div id="div-warning" class="alert alert-warning alert-dismissable fade show">' +
              '<button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>' +
              'Warning!</strong> ' + json['message'] + '</div>');
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else if (element.hasClass('ul-list')) {
              $(element).after('<div class="text-danger pl-2 pb-2">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-usergroup').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            window.location.href = "{{ route('usergroup') }}";
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-usergroup').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>
          Warning!</strong>` + thrownError + `</div>`);
      }
    });
  });

  $('#button-back').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('usergroup') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

  $('#button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('usergroup') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

</script>

@endpush