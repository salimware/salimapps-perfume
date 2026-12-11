<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <title>@yield('title', 'Default Title')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8" />
  
  <link href="{{ $config_favicon }}" rel="icon" />
  
  <link type="text/css" href="{{ asset('assets/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />
  <link type="text/css" href="{{ asset('assets/vendors/font-awesome/css/all.css') }}" rel="stylesheet" />
  <link type="text/css" href="{{ asset('assets/vendors/themify-icons/css/themify-icons.css') }}" rel="stylesheet" />
  <link type="text/css" href="{{ asset('assets/vendors/jquery-toast/jquery.toast.min.css') }}" rel="stylesheet" />
  <link type="text/css" href="{{ asset('assets/vendors/sweetalert/sweetalert2.min.css') }}" rel="stylesheet" />
  <link type="text/css" href="{{ asset('assets/vendors/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" />
  <!-- THEME STYLES-->
  <link href="{{ asset('assets/css/main.css') }}?v={{ filemtime(public_path('assets/css/main.css')) }}" rel="stylesheet" />
  <!-- PAGE LEVEL STYLES-->
  <link href="{{ asset('assets/css/pages/auth-light.css') }}" rel="stylesheet" />
  
  <!-- jQuery -->
  <script src="{{ asset('assets/vendors/jquery/jquery.min.js') }}"></script>
  
  <!-- Datatables -->
  <link href="{{ asset('assets/vendors/datatables/dataTables.min.css') }}" rel="stylesheet" />
  <script src="{{ asset('assets/vendors/datatables/dataTables.min.js') }}"></script>

  <script src="{{ asset('assets/js/common.js') }}" type="text/javascript"></script>
  <!-- DateTimePicker -->
  <script src="{{ asset('assets/vendors/datetimepicker/moment/moment.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/datetimepicker/moment/moment-with-locales.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/datetimepicker-bootstrap-4/tempusdominus-bootstrap-4.min.js') }}"></script>
  <link type="text/css" rel="stylesheet" href="{{ asset('assets/vendors/datetimepicker-bootstrap-4/tempusdominus-bootstrap-4.min.css') }}">
  
  @stack('styles')

  <script type="text/javascript">
    
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

  </script>
</head>
<body class="{{ Route::currentRouteName() == 'login.form' ? 'empty-layout' : 'fixed-navbar' }}">
  <div class="page-wrapper">
    @if (Route::currentRouteName() != 'login.form')

    @include('backend.common.header')
    @include('backend.common.sidebar_left')
    
    @endif

    <main class="{{ session()->has('impersonator_id') ? 'has-impersonation-banner' : '' }}">
      @if (Route::currentRouteName() != 'login.form' && session()->has('impersonator_id'))
      <div class="impersonation-banner">
        <div class="container-fluid pt-3">
          <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between shadow-sm mb-0" role="alert">
            <div class="me-3">
              <i class="fa-solid fa-user-secret me-2"></i>
              <strong>{{ __('user.text_impersonation_mode') }}</strong>
              {{ __('user.text_impersonation_as', ['name' => session('user.full_name') ?? session('user.user_name') ?? '-']) }}
            </div>
            <form method="POST" action="{{ route('users.impersonate.stop') }}" class="mb-0">
              @csrf
              <button type="submit" class="btn btn-sm btn-warning fw-bold">
                <i class="fa-solid fa-right-from-bracket me-1"></i> {{ __('user.text_stop_impersonate') }}
              </button>
            </form>
          </div>
        </div>
      </div>
      @endif
      @yield('content')
    </main>

    @if (Route::currentRouteName() != 'login.form')
    @include('backend.common.footer')
    @endif
  </div>

  @if (Route::currentRouteName() != 'login.form')
  <div class="theme-config">
    <div class="theme-config-toggle"><i class="fa fa-cog theme-config-show"></i><i class="ti-close theme-config-close"></i></div>
    <div class="theme-config-box">
      <div class="text-center font-18 m-b-20">Pengaturan</div>
      <div class="font-strong">Tampilan Layar</div>
      <div class="check-list m-b-20 m-t-10">
        <label class="ui-checkbox ui-checkbox-gray">
          <input id="_fixedNavbar" type="checkbox">
          <span class="input-span"></span>Fixed navbar
        </label>
        <label class="ui-checkbox ui-checkbox-gray">
          <input id="_fixedlayout" type="checkbox">
          <span class="input-span"></span>Fixed layout
        </label>
        <label class="ui-checkbox ui-checkbox-gray">
          <input id="sidebarToggler" class="js-sidebar-toggler" type="checkbox">
          <span class="input-span"></span>Collapse sidebar
        </label>
      </div>
      <div class="font-strong">Style Tampilan</div>
      <div class="m-t-10">
        <label class="ui-radio ui-radio-gray">
          <input type="radio" id="radio-boxed" name="layout-style" value="1">
          <span class="input-span"></span>Boxed
        </label>
        <label class="ui-radio ui-radio-gray m-r-10">
          <input type="radio" id="radio-fluid" name="layout-style" value="0">
          <span class="input-span"></span>Fluid
        </label>
      </div>
      <div class="m-t-10 m-b-10 font-strong">Warna Tema</div>
      <div class="d-flex m-b-20">
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Default">
          <label>
            <input type="radio" id="radio-default" name="setting-theme" value="default">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-white"></div>
            <div class="color-small bg-ebony"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Blue">
          <label>
            <input type="radio" id="radio-blue" name="setting-theme" value="blue">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-blue"></div>
            <div class="color-small bg-ebony"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Green">
          <label>
            <input type="radio" id="radio-green" name="setting-theme" value="green">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-green"></div>
            <div class="color-small bg-ebony"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Purple">
          <label>
            <input type="radio" id="radio-purple" name="setting-theme" value="purple">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-purple"></div>
            <div class="color-small bg-ebony"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Orange">
          <label>
            <input type="radio" id="radio-orange" name="setting-theme" value="orange">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-orange"></div>
            <div class="color-small bg-ebony"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Pink">
          <label>
            <input type="radio" id="radio-pink" name="setting-theme" value="pink">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-pink"></div>
            <div class="color-small bg-ebony"></div>
          </label>
        </div>
      </div>
      <div class="d-flex">
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="White">
          <label>
            <input type="radio" id="radio-white" name="setting-theme" value="white">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color"></div>
            <div class="color-small bg-silver-100"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Blue light">
          <label>
            <input type="radio" id="radio-blue-light" name="setting-theme" value="blue-light">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-blue"></div>
            <div class="color-small bg-silver-100"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Green light">
          <label>
            <input type="radio" id="radio-green-light" name="setting-theme" value="green-light">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-green"></div>
            <div class="color-small bg-silver-100"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Purple light">
          <label>
            <input type="radio" id="radio-purple-light" name="setting-theme" value="purple-light">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-purple"></div>
            <div class="color-small bg-silver-100"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Orange light">
          <label>
            <input type="radio" id="radio-orange-light" name="setting-theme" value="orange-light">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-orange"></div>
            <div class="color-small bg-silver-100"></div>
          </label>
        </div>
        <div class="color-skin-box" data-toggle="tooltip" data-original-title="Pink light">
          <label>
            <input type="radio" id="radio-pink-light" name="setting-theme" value="pink-light">
            <span class="color-check-icon"><i class="fa fa-check"></i></span>
            <div class="color bg-pink"></div>
            <div class="color-small bg-silver-100"></div>
          </label>
        </div>
      </div>
    </div>
  </div>
  @endif

  <div class="sidenav-backdrop backdrop"></div>
  <div class="preloader-backdrop">
    <div class="page-preloader">Loading</div>
  </div>

  <!-- CORE PLUGINS-->
  <script src="{{ asset('assets/vendors/bootstrap/js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>
  {{-- <script src="{{ asset('assets/vendors/popper.js/umd/popper.min.js') }}" type="text/javascript"></script> --}}
  <script src="{{ asset('assets/vendors/metisMenu/metisMenu.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('assets/vendors/jquery-slimscroll/jquery.slimscroll.min.js') }}" type="text/javascript"></script>

  <!-- PAGE LEVEL PLUGINS-->
  <script src="{{ asset('assets/vendors/chart.js/Chart.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('assets/vendors/chart.js/Chartjs.plugin.labels.js') }}" type="text/javascript"></script>
  <script src="{{ asset('assets/vendors/jquery-toast/jquery.toast.min.js') }}" type="text/javascript"></script>
  
  <!-- CORE SCRIPTS-->
  <script src="{{ asset('assets/js/app.js') }}" type="text/javascript"></script>

  <!-- Datatables Buttons JS -->
  <script src="{{ asset('assets/vendors/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/jszip/jszip.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/pdfmake/pdfmake.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/pdfmake/vfs_fonts.js') }}"></script>
  <script src="{{ asset('assets/vendors/datatables-buttons/js/buttons.html5.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/datatables-buttons/js/buttons.print.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

  <!-- Sweet Alert -->
  <script src="{{ asset('assets/vendors/sweetalert/sweetalert2.min.js') }}"></script>
  <script>
    // SweetAlert2 v9 -> v10+ compatibility polyfill for isConfirmed / isDismissed
    if (window.Swal && typeof window.Swal.fire === 'function') {
      var _origSwalFire = window.Swal.fire;
      window.Swal.fire = function() {
        return _origSwalFire.apply(this, arguments).then(function(result) {
          if (result && typeof result.isConfirmed === 'undefined') {
            result.isConfirmed = (result.value !== undefined && !result.dismiss);
            result.isDismissed = (result.dismiss !== undefined);
            result.isDenied = false;
          }
          return result;
        });
      };
    }
  </script>

  <!-- Avatar Datatables -->
  <script src="{{ asset('assets/vendors/jquery-avatar/jquery.letterpic.min.js') }}"></script>

  <!-- Bootstrap Select -->
  <script src="{{ asset('assets/vendors/bootstrap-select/js/bootstrap-select.min.js') }}"></script>
  <script>
    // Bootstrap-select 1.14.0-beta3 menambahkan ulang seluruh opsi setiap kali
    // refresh() dipanggil pada select biasa (bukan source.data), sehingga daftar
    // opsi tampil ganda. Reset cache internal sebelum render ulang.
    (function ($) {
      if (!$ || !$.fn.selectpicker || !$.fn.selectpicker.Constructor) return;

      var proto = $.fn.selectpicker.Constructor.prototype;
      var originalRefresh = proto.refresh;

      proto.refresh = function () {
        if (!this.options.source || !this.options.source.data) {
          this.selectpicker.main.data = [];
          this.selectpicker.main.elements = [];
          this.selectpicker.search.data = [];
          this.selectpicker.search.elements = [];
        }

        return originalRefresh.apply(this, arguments);
      };
    })(jQuery);
  </script>

  @stack('scripts')
  
</body>
</html>