<nav class="page-sidebar" id="sidebar">
  <div id="sidebar-collapse">
    <div class="admin-block d-flex">
      <div>
        @if(session('user')['image'] != '')
          <img style="border-radius: 50px;" src="{{ Storage::url(session('user')['image']) }}" width="45px" />
        @else
          <img style="border-radius: 50px;" src="{{ Storage::url('uploads/images/user.png') }}" width="45px" />
        @endif
      </div>
      <div class="admin-info">
        <div class="font-strong">{{ session('user')['full_name'] }}</div>
        <small>{{ session('user')['user_group']['user_group_name'] }}</small>
      </div>
    </div>
    <ul id="menu" class="side-menu metismenu">
      @foreach ($menus as $menu)
        <li id="{{ $menu['id'] }}">
          @if ($menu['href'] !== '#')
            <a href="{{ $menu['href'] }}">
              <i class="sidebar-item-icon fa {{ $menu['icon'] }}"></i>
              <span class="nav-label">{{ $menu['name'] }}</span>
            </a>
          @else
            <a href="javascript:;" data-toggle="collapse" class="parent collapsed">
              <i class="sidebar-item-icon fa {{ $menu['icon'] }}"></i>
              <span class="nav-label">{{ $menu['name'] }}</span>
              <i class="fa fa-angle-left arrow"></i>
            </a>
            @if (!empty($menu['children']))
              @include('backend.common.partials.sidebar_menu', [
                  'menus' => $menu['children'],
                  'levelClass' => 'nav-2-level collapse'
              ])
            @endif
          @endif
        </li>
      @endforeach
    </ul>
  </div>
</nav>