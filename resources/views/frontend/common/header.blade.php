<section id="topbar" class="d-flex align-items-center">
  <div class="container d-flex justify-content-center justify-content-md-between">
    <div class="contact-info d-flex align-items-center">
      <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:{{ $config_email }}">{{ $config_email }}</a></i>
      <i class="bi bi-whatsapp d-flex align-items-center ms-4"><span>{{ $config_phone }}</span></i>
    </div>
    <div class="cta d-none d-md-flex align-items-center">
      <a href="{{ route('index') }}" class="scrollto">{{ __('home.text_order') }}</a>
    </div>
  </div>
</section>
<header id="header" class="d-flex align-items-center">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="logo">
      <a href="{{ route('index') }}"><img src="{{ $config_image }}" alt="{{ $config_company }}" class="img-fluid"></a>
    </div>
    <nav id="navbar" class="navbar">
      <ul>
        @foreach($frontmenus as $item)
        <li>
          <a class="nav-link scrollto" href="{{ $item['href'] }}">{{ $item['text'] }}</a>
        </li>
        @endforeach
      </ul>
      <i class="bi bi-list mobile-nav-toggle"></i>
    </nav>
  </div>
</header>