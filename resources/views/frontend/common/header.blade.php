<section id="topbar" class="d-flex align-items-center">
  <div class="container d-flex justify-content-center justify-content-md-between">
    <div class="contact-info d-flex align-items-center">
      <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:{{ $config_email }}">{{ $config_email }}</a></i>
      <i class="bi bi-whatsapp d-flex align-items-center ms-4"><span>{{ $config_phone }}</span></i>
    </div>
    <div class="d-flex align-items-center">
      <div class="cta d-none d-md-flex align-items-center me-3">
        <a href="{{ route('index') }}" class="scrollto">{{ __('home.text_order') }}</a>
      </div>
      <div class="lang-switch d-inline-flex align-items-center ms-2 bg-light px-2 py-1 rounded border" style="font-size: 13px;">
        <a href="{{ route('lang.switch', 'id') }}" class="text-decoration-none fw-bold {{ app()->getLocale() == 'id' ? 'text-primary' : 'text-muted' }}" title="Bahasa Indonesia">ID</a>
        <span class="text-muted mx-1">|</span>
        <a href="{{ route('lang.switch', 'en') }}" class="text-decoration-none fw-bold {{ app()->getLocale() == 'en' ? 'text-primary' : 'text-muted' }}" title="English">EN</a>
      </div>
    </div>
  </div>
</section>
<header id="header" class="d-flex align-items-center">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="logo">
      <a href="{{ route('index') }}"><img src="{{ $config_image }}" alt="{{ $config_company }}" class="img-fluid" loading="eager" fetchpriority="high"></a>
    </div>
    <nav id="navbar" class="navbar">
      <ul>
        @foreach($frontmenus as $item)
        @php
          $href = $item['href'];
          if (($href === '#' || empty($href)) && in_array(strtolower(trim($item['text'])), ['artikel', 'posts', 'blog'])) {
            $href = route('front.posts');
          }
        @endphp
        <li>
          <a class="nav-link scrollto" href="{{ $href }}">{{ $item['text'] }}</a>
        </li>
        @endforeach
      </ul>
      <i class="bi bi-list mobile-nav-toggle"></i>
    </nav>
  </div>
</header>
