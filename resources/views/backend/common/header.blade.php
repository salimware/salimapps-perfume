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
        <a class="nav-link dropdown-toggle link" data-bs-toggle="dropdown">
          <i class="fa fa-globe"></i> <span class="fw-bold">{{ strtoupper(app()->getLocale()) }}</span> <i class="fa fa-angle-down m-l-5"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-right">
          <a class="dropdown-item {{ app()->getLocale() == 'id' ? 'active' : '' }}" href="{{ route('lang.switch', 'id') }}">
            <span class="me-2">🇮🇩</span> Bahasa Indonesia
          </a>
          <a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">
            <span class="me-2">🇬🇧</span> English
          </a>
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
