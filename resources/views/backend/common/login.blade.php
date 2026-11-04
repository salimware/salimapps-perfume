@extends('backend.common.main')

@section('title', __('login.text_login'))

@push('styles')
<style type="text/css">
  .input-group-icon .input-icon {
    z-index: 4 !important;
  }
  .brand {
    font-size: 44px;
    text-align: center;
    margin: 20px 0;
  }
  .brand img {
    max-height: 70px;
    max-width: 250px;
    object-fit: contain;
  }
  .login-title {
    margin-bottom: 25px;
    margin-top: 20px;
    text-align: center;
  }
  hr.style8 {
    border: 0;
    height: 1px;
    background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.15), rgba(0, 0, 0, 0));
    margin: 20px 0;
  }
  .input-password-hide, .input-password-show {
    cursor: pointer;
  }
</style>
@endpush

@section('content')
<div class="container">
  <div class="row align-items-center" style="min-height: 100vh;">
    <div class="col-md-6 d-none d-md-block pt-5 text-center">
      <img src="{{ asset('assets/img/security.svg') }}" class="img-fluid mt-5" alt="Security">
    </div>
    <div class="col-md-6 py-5">
      <div class="brand">
        <a class="link" href="{{ url('/') }}">
          @if (!empty($config_image) && !str_contains($config_image, 'no-image.png'))
            <img src="{{ $config_image }}" alt="{{ $config_company ?: 'SalimApps' }}">
          @else
            <h2 class="font-weight-bold text-dark">{{ $config_company ?: 'SalimApps' }}</h2>
          @endif
        </a>
      </div>

      <form action="{{ route('login') }}" method="post" id="form-login" enctype="multipart/form-data">
        @csrf
        <h2 class="login-title">{{ __('login.text_login') }}</h2>

        <div class="form-group mb-3">
          <div class="input-group-icon left">
            <div class="input-icon">
              <i class="fa fa-envelope"></i>
            </div>
            <input class="form-control" type="text" id="input-username" name="username" value="" placeholder="{{ __('login.entry_email') }}" autocomplete="off"/>
          </div>
        </div>

        <div class="form-group mb-3">
          <div class="input-group-icon input-group">
            <div class="input-icon">
              <i class="fa fa-lock font-16"></i>
            </div>
            <input class="form-control" type="password" id="input-password" name="password" value="" placeholder="{{ __('login.entry_password') }}" data-toggle="password"/>
            <span class="input-group-addon input-group-text"><i class="fa fa-eye"></i></span>
          </div>
        </div>

        <div class="form-group d-flex justify-content-between mb-3">
          <!-- <a href="#">{{ __('login.text_forgotten') }}</a> -->
        </div>

        <div class="form-group mb-3">
          <button id="button-login" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-info btn-block w-100" type="submit">{{ __('login.button_login') }}</button>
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
$(document).ready(function() {
  function doLogin() {
    var button = $('#button-login');
    var last = button.html();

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
        $('.text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json['status'] === 'error') {
          if (json['message']) {
            $.toast({
              heading: '{{ __("login.text_caution") }}',
              text: json['message'],
              position: 'bottom-center',
              stack: false,
              showHideTransition: 'slide',
              icon: 'warning'
            });
          }

          if (json['error']) {
            for (var i in json['error']) {
              var element = $('#input-' + i.replace('_', '-'));
              if (element.length) {
                element.closest('.form-group').addClass('has-error');
                element.closest('.input-group-icon').after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
              }
            }
          }
        } else if (json['status'] === 'success') {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1000
          }).then(function() {
            window.location.href = json['redirect'];
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $.toast({
          heading: '{{ __("login.text_caution") }}',
          text: thrownError || 'Terjadi kesalahan pada sistem.',
          position: 'bottom-center',
          stack: false,
          showHideTransition: 'slide',
          icon: 'error'
        });
      }
    });
  }

  $('#form-login').on('submit', function(e) {
    e.preventDefault();
    doLogin();
  });

  $('#button-login').on('click', function(e) {
    e.preventDefault();
    doLogin();
  });
});
</script>
@endpush
