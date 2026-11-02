@extends('backend.common.main')

@section('title', 'Login')

@section('content')
<div class="container">
  <div class="row align-items-center min-vh-100">
    <div class="col-md-6 d-none d-md-block text-center">
      <img src="{{ asset('assets/img/security.svg') }}" class="img-fluid mt-5">
    </div>
    <div class="col-md-6 py-5">
      <div class="brand">
        <a class="link" href="{{ route('login') }}">
          <h3>{{ __('login.text_login') }}</h3>
        </a>
      </div>
      @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      @endif
      <form action="#" method="post" id="form-login" enctype="multipart/form-data">
        @csrf
        <h2 class="login-title"></h2>
        <div class="form-group mb-3">
          <div class="input-group-icon input-group left">
            <div class="input-icon">
              <i class="fa fa-envelope"></i>
            </div>
            <input class="form-control" type="text" id="input-username" name="username" value="" placeholder="{{ __('login.entry_email') }}" autocomplete="off"/>
          </div>
        </div>
        <div class="form-group mb-2">
          <div class="input-group-icon input-group">
            <div class="input-icon">
              <i class="fa fa-lock font-16"></i>
            </div>
            <input class="form-control" type="password" id="input-password" name="password" value="" placeholder="{{ __('login.entry_password') }}" data-toggle="password"/>
            <span class="input-group-addon input-group-text"><i class="fa fa-eye"></i></span>
          </div>
        </div>
        <div class="form-group d-flex justify-content-between mb-2">
          <a href="#">{{ __('login.text_forgotten') }}</a>
        </div>
        <div class="form-group d-grid gap-2">
          <button id="button-login" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." data-toggle="tooltip" title="{{ __('login.button_login') }}" class="btn btn-info" type="button">{{ __('login.button_login') }}</button>
        </div>
        <div class="pr-3 pl-3">
          <hr class="style8">
        </div>

        <div class="small text-center mb-3">
          {!! $powered !!}
        </div>
      </form>
    </div>
  </div>
</div>

<script src="{{ asset('assets/vendors/show-password/bootstrap-show-password.js') }}"></script>

@endsection

@push('scripts')

<script type="text/javascript">

  $('#button-login').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("login") }}',
      type: 'post',
      data: $('#form-login').serialize(),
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
            $('#form-login').prepend(`
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().addClass('has-error');
          $('#form-login').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            window.location.href = json['redirect'];
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-login').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + xhr.responseText + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

  $('#form-login').on('keypress', function(e) {
    var keyCode = e.keyCode || e.which;
    if (keyCode === 13) { 
      $('#button-login').trigger('click');
    }
  });

</script>

@endpush