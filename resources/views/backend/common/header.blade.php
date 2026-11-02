<style>
  .header .dropdown-language > .dropdown-menu {
    min-width: 200px !important;
    border: 1px solid rgba(0, 0, 0, 0.08);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    border-radius: 6px;
    padding: 6px 0;
  }
  .header .dropdown-language > .dropdown-menu .dropdown-item {
    padding: 9px 16px;
    font-size: 13.5px;
    color: #495057;
    white-space: nowrap;
    display: flex;
    align-items: center;
    transition: background 0.15s ease, color 0.15s ease;
  }
  .header .dropdown-language > .dropdown-menu .dropdown-item:hover {
    background-color: #f4f6f9;
    color: #212529;
  }
  .header .dropdown-language > .dropdown-menu .dropdown-item.active {
    background-color: #e8f0fe;
    color: #1a73e8;
    font-weight: 600;
  }
</style>

<header class="header">
  <div class="page-brand">
    <a class="link" href="{{ route('dashboard.index') }}">
      <img src="{{ Storage::url('uploads/images/navbar-logo.png') }}" width="200px" alt="navbar brand" class="navbar-brand">
      <span class="brand-mini text-center"><i class="fa fa-user-circle-o"></i></span>
    </a>
  </div>
  <div class="flexbox flex-1">
    <ul class="nav navbar-toolbar">
      <li>
        <a class="nav-link sidebar-toggler js-sidebar-toggler"><i class="ti-menu"></i></a>
      </li>
    </ul>
    <ul class="nav navbar-toolbar">
      <li class="dropdown dropdown-language">
        <a class="nav-link dropdown-toggle link" data-bs-toggle="dropdown" href="javascript:;" role="button" aria-expanded="false">
          <i class="fa fa-globe"></i> <span class="fw-bold ms-1">{{ strtoupper(app()->getLocale()) }}</span> <i class="fa fa-angle-down m-l-5"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-right" style="min-width: 200px;">
          <li>
            <a class="dropdown-item justify-content-between {{ app()->getLocale() == 'id' ? 'active' : '' }}" href="{{ route('lang.switch', 'id') }}">
              <span><span class="me-2" style="font-size: 15px;">🇮🇩</span> Bahasa Indonesia</span>
              @if(app()->getLocale() == 'id')
              <i class="fa fa-check text-primary font-12 ms-2"></i>
              @endif
            </a>
          </li>
          <li>
            <a class="dropdown-item justify-content-between {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">
              <span><span class="me-2" style="font-size: 15px;">🇬🇧</span> English</span>
              @if(app()->getLocale() == 'en')
              <i class="fa fa-check text-primary font-12 ms-2"></i>
              @endif
            </a>
          </li>
        </ul>
      </li>
      <li class="dropdown dropdown-user">
        <a class="nav-link dropdown-toggle link" data-bs-toggle="dropdown">
          @if(session('user')['image'] != '')
          <img src="{{ Storage::url(session('user')['image']) }}" alt="User Avatar" class="rounded-circle">
          @else
          <img src="{{ Storage::url('uploads/images/user.png') }}" alt="Default Avatar" class="rounded-circle">
          @endif
          <span></span>{{ session('user')['full_name'] }}<i class="fa fa-angle-down m-l-5"></i></a>
          <ul class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="{{ route('profile') }}"><i class="fa fa-user"></i>Profile</a>
            <li class="dropdown-divider"></li>
            <a class="dropdown-item" href="{{ route('logout') }}"><i class="fa fa-power-off"></i>Logout</a>
          </ul>
        </a>
      </li>
    </ul>
  </div>
</header>
