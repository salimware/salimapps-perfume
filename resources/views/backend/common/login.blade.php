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
    background-color: #ea580c;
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
    background: linear-gradient(135deg, rgba(249, 115, 22, 0.90) 0%, rgba(194, 65, 12, 0.94) 100%);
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
    text-shadow: 0 2px 6px rgba(0,0,0,0.25);
    letter-spacing: 0.5px;
  }

  .login-left-content p {
    color: rgba(255,255,255,0.96);
    font-size: 1.1rem;
    line-height: 1.8;
    text-shadow: 0 1px 3px rgba(0,0,0,0.2);
  }

  .login-left-content ul {
    display: inline-block;
    text-align: left;
    padding-left: 0;
    list-style: none;
  }

  .login-left-content ul li {
    color: #ffffff;
    font-size: 1.05rem;
    text-shadow: 0 1px 3px rgba(0,0,0,0.2);
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
  }

  .login-left-content ul li i {
    font-size: 17px;
    margin-right: 12px;
    color: #ffffff;
    filter: drop-shadow(0 1px 2px rgba(0,0,0,0.25));
  }

  .login-left-logo {
    max-height: 52px;
    max-width: 160px;
    width: auto;
    object-fit: contain;
    margin-right: 15px;
    background-color: #ffffff;
    padding: 5px 10px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.4);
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
    max-height: 65px;
    max-width: 260px;
    width: auto;
    object-fit: contain;
    display: inline-block;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.08));
  }

  .login-title {
    font-size: 26px;
    font-weight: 600;
    color: #334155;
    margin-top: 15px;
    margin-bottom: 25px;
    text-align: center;
  }

  /* Form Elements & Icons (Tidy, non-overlapping) */
  .login-input-group {
    position: relative !important;
    display: flex !important;
    align-items: stretch !important;
    width: 100% !important;
  }

  .login-input-icon {
    position: absolute !important;
    left: 14px !important;
    top: 0 !important;
    bottom: 0 !important;
    width: 20px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    z-index: 10 !important;
    color: #64748b !important;
    pointer-events: none !important;
    font-size: 15px !important;
    line-height: 1 !important;
  }

  .login-input-group .form-control {
    padding-left: 45px !important;
    padding-right: 14px !important;
    height: 44px !important;
    border-radius: 4px !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 14px !important;
    color: #1e293b !important;
    background-color: #ffffff !important;
    box-shadow: none !important;
    line-height: 1.5 !important;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }

  .login-input-group .form-control:focus {
    border-color: #29b6f6 !important;
    box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.2) !important;
    outline: none !important;
  }

  .login-input-group.has-toggle .form-control {
    border-top-left-radius: 4px !important;
    border-bottom-left-radius: 4px !important;
    border-top-right-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
    border-right: none !important;
  }

  .eye-toggle-addon {
    height: 44px !important;
    border: 1px solid #cbd5e1 !important;
    border-left: none !important;
    background-color: #ffffff !important;
    color: #64748b !important;
    cursor: pointer !important;
    padding: 0 14px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-top-right-radius: 4px !important;
    border-bottom-right-radius: 4px !important;
    font-size: 15px !important;
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out;
  }

  .eye-toggle-addon:hover {
    background-color: #f1f5f9 !important;
    color: #334155 !important;
  }

  .btn-login-action {
    background-color: #29b6f6 !important;
    border-color: #29b6f6 !important;
    color: #fff !important;
    font-weight: 600;
    font-size: 15px;
    height: 44px;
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
    border-color: #ef4444 !important;
  }
  .has-error .eye-toggle-addon {
    border-color: #ef4444 !important;
  }
  .has-error .login-input-icon {
    color: #ef4444 !important;
  }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
  <div class="row no-gutters g-0 login-wrapper">
    <!-- Panel Kiri: Informasi ERP & Ilustrasi -->
    <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center login-left-panel">
      <div class="login-left-content">
        <h1 class="mb-4 d-flex align-items-center justify-content-center flex-wrap">
          <img src="{{ $config_image }}" onerror="this.onerror=null;this.src='{{ \Illuminate\Support\Facades\Storage::url('uploads/images/navbar-logo.png') }}';" alt="{{ $config_company ?: 'SalimApps Perfume' }}" class="login-left-logo">
          <span>{{ $config_company ? $config_company : 'SalimApps Perfume' }}</span>
        </h1>
        <p class="mb-4">Sistem Terpadu Penjualan Toko &amp; Grosir Parfum. Kelola inventaris bibit aroma (ml/gram/kg), formulasi racikan custom, kemasan botol &amp; pelarut, transaksi kasir POS cepat, hingga pesanan grosir B2B dalam satu sistem terpusat.</p>
        <ul class="list-unstyled">
          <li class="mb-3"><i class="fa fa-check-circle"></i> Manajemen Bibit Murni, Pelarut &amp; Botol Kemasan</li>
          <li class="mb-3"><i class="fa fa-check-circle"></i> Kasir POS Retail &amp; Grosir Tiered Pricing</li>
          <li class="mb-3"><i class="fa fa-check-circle"></i> Formula Racikan Custom &amp; Potong Stok Otomatis</li>
          <li class="mb-3"><i class="fa fa-check-circle"></i> Laporan Laba Rugi &amp; Fragrance Fast-Moving</li>
        </ul>
      </div>
    </div>

    <!-- Panel Kanan: Form Login -->
    <div class="col-lg-6 col-12 d-flex align-items-center justify-content-center login-right-panel">
      <div class="login-form-box">
        <div class="brand text-center mb-4">
          <a class="link d-inline-block" href="{{ url('/') }}" title="{{ $config_company ?: 'SalimApps' }}">
            <img src="{{ $config_image }}" onerror="this.onerror=null;this.src='{{ \Illuminate\Support\Facades\Storage::url('uploads/images/navbar-logo.png') }}';" alt="{{ $config_company ?: 'SalimApps' }}" class="brand-logo-right">
          </a>
        </div>

        <form action="{{ route('login') }}" method="post" id="form-login" enctype="multipart/form-data">
          @csrf
          <h2 class="login-title">{{ __('login.text_login') }}</h2>

          <div class="form-group mb-3">
            <div class="login-input-group">
              <span class="login-input-icon">
                <i class="fa fa-envelope"></i>
              </span>
              <input class="form-control" type="text" id="input-username" name="username" value="" placeholder="{{ __('login.entry_email') }}" autocomplete="off"/>
            </div>
          </div>

          <div class="form-group mb-4">
            <div class="login-input-group has-toggle input-group">
              <span class="login-input-icon">
                <i class="fa fa-lock font-16"></i>
              </span>
              <input class="form-control" type="password" id="input-password" name="password" value="" placeholder="{{ __('login.entry_password') }}" data-toggle="password"/>
              <span class="input-group-addon input-group-text eye-toggle-addon" title="Toggle Password"><i class="fa fa-eye"></i></span>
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
        $('.form-group, .login-input-group').removeClass('has-error');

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
                element.closest('.login-input-group').addClass('has-error');
                element.closest('.login-input-group').after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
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
