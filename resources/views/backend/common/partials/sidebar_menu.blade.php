@php
  $levelClass = $levelClass ?? 'nav-2-level collapse';
@endphp

<ul class="{{ $levelClass }}">
  @foreach ($menus as $menu)
    <li id="{{ $menu['id'] }}">
      @if ($menu['href'] !== '#')
        <a href="{{ $menu['href'] }}">
          @if(!empty($menu['icon'])) <i class="sidebar-item-icon fa {{ $menu['icon'] }}"></i>@endif
          <span class="nav-label">{{ $menu['name'] }}</span>
        </a>

      @else
        <a href="javascript:;" data-toggle="collapse" class="parent collapsed">
          @if(!empty($menu['icon'])) <i class="sidebar-item-icon fa {{ $menu['icon'] }}"></i>@endif
          <span class="nav-label">{{ $menu['name'] }}</span>
          <i class="fa fa-angle-left arrow"></i>
        </a>

        @if (!empty($menu['children']))
          @php
            $nextLevel = 'nav-' . (intval(preg_replace('/\D/', '', $levelClass)) + 1) . '-level collapse';
          @endphp
          @include('backend.common.partials.sidebar_menu', [
              'menus' => $menu['children'],
              'levelClass' => $nextLevel
          ])
        @endif
      @endif
    </li>
  @endforeach
</ul>