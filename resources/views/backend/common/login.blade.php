@extends('backend.common.main')

@section('title', __('login.text_login'))

@push('styles')
<style type="text/css">
  body {
    background-color: #f8fafc;
    overflow-x: hidden;
  }

  .login-wrapper {
    min-height: 100vh;
    margin: 0;
  }

  .login-left-panel {
    position: relative;
    background-image: url('{{ asset("assets/img/erp.webp") }}');
    background-size: cover;
    background-position: center;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .login-left-panel::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.82);
  }

  .login-left-content {
    position: relative;
    z-index: 2;
    padding: 3rem 2.5rem;
    color: #fff;
    text-align: center;
    width: 100%;
    max-width: 620px;
  }

  .login-left-content h1 {
    color: #fff;
    font-size: 2.3rem;
    font-weight: 800;
    text-shadow: 0 2px 8px rgba(0,0,0,0.8);
    letter-spacing: 0.5px;
  }

  .login-left-content p {
    color: rgba(255,255,255,0.92);
    font-size: 1.1rem;
    line-height: 1.8;
    text-shadow: 0 1px 4px rgba(0,0,0,0.7);
  }

  .login-left-content ul {
    display: inline-block;
    text-align: left;
    padding-left: 0;
    list-style: none;
  }

  .login-left-content ul li {
    color: rgba(255,255,255,0.92);
    font-size: 1.05rem;
    text-shadow: 0 1px 4px rgba(0,0,0,0.7);
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
  }

  .login-left-content ul li i {
    font-size: 16px;
    margin-right: 12px;
  }

  .login-left-logo {
    height: 52px;
    width: 52px;
    object-fit: contain;
    margin-right: 15px;
    background-color: #000;
    padding: 5px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    vertical-align: middle;
  }

  .login-right-panel {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8fafc;
    padding: 2.5rem 1.5rem;
  }

  .login-form-box {
    width: 100%;
    max-width: 380px;
  }

  .brand-logo-right {
    height: 64px;
    width: 64px;
    object-fit: contain;
    border-radius: 8px;
    background-color: #000;
    padding: 6px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  }

  .login-title {
    font-size: 26px;
    font-weight: 600;
    color: #334155;
    margin-top: 15px;
    margin-bottom: 25px;
    text-align: center;
  }

  .input-group-icon {
    position: relative;
  }

  .input-group-icon .input-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 4 !important;
    color: #64748b;
    pointer-events: none;
    line-height: 1;
  }

  .input-group-icon .form-control {
    padding-left: 36px;
    height: 42px;
    border-radius: 4px;
    border: 1px solid #cbd5e1;
    font-size: 13.5px;
    color: #334155;
  }

  .input-group-icon .form-control:focus {
    border-color: #29b6f6;
    box-shadow: 0 0 0 2px rgba(41, 182, 246, 0.2);
  }

  .input-group-text {
    border: 1px solid #cbd5e1;
    border-left: none;
    background-color: #fff;
    cursor: pointer;
    color: #64748b;
    border-top-right-radius: 4px;
    border-bottom-right-radius: 4px;
  }

  .btn-login-action {
    background-color: #29b6f6 !important;
    border-color: #29b6f6 !important;
    color: #fff !important;
    font-weight: 600;
    font-size: 15px;
    height: 42px;
    border-radius: 4px;
    letter-spacing: 0.3px;
    transition: all 0.2s ease-in-out;
  }

  .btn-login-action:hover, .btn-login-action:focus {
    background-color: #0288d1 !important;
    border-color: #0288d1 !important;
    box-shadow: 0 4px 12px rgba(41, 182, 246, 0.4);
  }

  hr.style8 {
    border: 0;
    height: 1px;
    background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.15), rgba(0, 0, 0, 0));
    margin: 22px 0 15px 0;
  }

  .login-footer-text {
    font-size: 12px;
    color: #64748b;
    line-height: 1.6;
    text-align: center;
  }

  .login-footer-text a {
    color: #0288d1;
    text-decoration: none;
    font-weight: 500;
  }

  .login-footer-text a:hover {
    text-decoration: underline;
  }

  .has-error .form-control {
    border-color: #e74c3c !important;
  }
  .has-error .input-icon {
    color: #e74c3c !important;
  }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
  <div class="row no-gutters g-0 login-wrapper">
    <!-- Panel Kiri: Informasi ERP & Ilustrasi -->
    <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center login-left-panel">
      <div class="login-left-content">
        <h1 class="mb-4 d-flex align-items-center justify-content-center">
          <img src="{{ (!empty($config_image) && !str_contains($config_image, 'no-image.png')) ? $config_image : asset('assets/img/logo-today88.jpg') }}" alt="Logo" class="login-left-logo">
          <span>{{ $config_company ? $config_company . ' ERP' : 'Today 88 ERP' }}</span>
        </h1>
        <p class="mb-4">Sistem Enterprise Resource Planning (ERP) terintegrasi untuk mengelola operasional bisnis Anda dengan lebih efisien. Mulai dari Manajemen Inventaris, Penjualan, HRIS, hingga Keuangan, semuanya terkelola secara praktis dalam 1 sistem terpusat.</p>
        <ul class="list-unstyled">
          <li class="mb-3"><i class="fa fa-check-circle text-success"></i> Real-time Monitoring &amp; Inventory</li>
          <li class="mb-3"><i class="fa fa-check-circle text-success"></i> Manajemen Multi Outlet Terpusat</li>
          <li class="mb-3"><i class="fa fa-check-circle text-success"></i> Laporan &amp; Analisis Data Akurat</li>
        </ul>
      </div>
    </div>

    <!-- Panel Kanan: Form Login -->
    <div class="col-lg-6 col-12 d-flex align-items-center justify-content-center login-right-panel">
      <div class="login-form-box">
        <div class="brand text-center mb-4">
          <a class="link" href="{{ url('/') }}">
            <img src="{{ (!empty($config_image) && !str_contains($config_image, 'no-image.png')) ? $config_image : asset('assets/img/logo-today88.jpg') }}" alt="{{ $config_company ?: 'Today 88' }}" class="brand-logo-right">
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

          <div class="form-group mb-4">
            <div class="input-group-icon input-group">
              <div class="input-icon">
                <i class="fa fa-lock font-16"></i>
              </div>
              <input class="form-control" type="password" id="input-password" name="password" value="" placeholder="{{ __('login.entry_password') }}" data-toggle="password"/>
              <span class="input-group-addon input-group-text"><i class="fa fa-eye"></i></span>
            </div>
          </div>

          <div class="form-group mb-3">
            <button id="button-login" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-login-action btn-block w-100" type="submit">{{ __('login.button_login') }}</button>
          </div>

          <div class="pr-3 pl-3">
            <hr class="style8">
          </div>

          <div class="login-footer-text">
            {!! $powered !!}
          </div>
        </form>
      </div>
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
