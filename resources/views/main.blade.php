<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  @hasSection('meta')
    @yield('meta')
  @else
    {!! SEO::generate() !!}
  @endif
  <title>@yield('title', env('VENDOR_TITLE'))</title>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="index, follow"/>
  <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
  <meta name="bingbot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <link href="{{ $config_favicon }}" rel="icon" />
  
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <link type="text/css" href="{{ asset('assets/vendors/aos/aos.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/animate.css/animate.min.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/remixicon/remixicon.css') }}" rel="stylesheet">
  <link type="text/css" href="{{ asset('assets/vendors/font-awesome/css/all.css') }}" rel="stylesheet" />
  <link type="text/css" href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  
  @stack('styles')

  <script src="{{ asset('assets/vendors/jquery/jquery.min.js') }}" type="text/javascript"></script>

  @if(!empty($config_ga_id))
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $config_ga_id }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ $config_ga_id }}');
    </script>
  @endif

  @if(!empty($config_custom_head))
    {!! $config_custom_head !!}
  @endif
</head>
<body>
  @include('frontend.common.announcement_bar')
  @include('frontend.common.header')

  <main>
    @yield('content')
  </main>

  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <hr>
        <div class="row mt-5">
          <div class="col-lg-4 col-md-6 footer-contact">
            <div class="logo">
              <a href="{{ route('index') }}"><img src="{{ $config_image }}" alt="{{ $config_company }}" class="img-fluid" loading="lazy" decoding="async"></a>
            </div>
            <h3><a href="/">{{ $config_company }}</a></h3>
            <p class="identity">
              <i class="fa-solid fa-location-dot"></i> {{ $config_address }}<br>
              <i class="fa-solid fa-phone"></i> {{ $config_phone }}<br>
              <i class="fa-solid fa-envelope"></i> {{ $config_email }}<br>
            </p>
          </div>
          <div class="col-lg-2 col-md-6 footer-links">
            <h4>{{ __('home.text_footer_menu') }}</h4>
            <ul>
              @foreach($frontmenus as $item)
              @php
                $href = $item['href'];
                if (($href === '#' || empty($href)) && in_array(strtolower(trim($item['text'])), ['artikel', 'posts', 'blog'])) {
                  $href = route('front.posts');
                }
              @endphp
              <li>
                <i class="bx bx-chevron-right"></i>
                <a href="{{ $href }}">{{ $item['text'] }}</a>
              </li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-3 col-md-6 footer-links">
            <h4>{{ __('home.text_service_menu') }}</h4>
            <ul>
              @foreach($service_menu as $item)
              <li>
                <i class="bx bx-chevron-right"></i> 
                <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
              </li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-3 col-md-6 footer-links blog" style="padding:0px;">
            <h4>{{ __('post.text_recent_post') }}</h4>
            <div class="sidebar" style="padding: 0px; margin: 0px; box-shadow: 0 0px 0px rgba(0, 0, 0, 0.1);">
              <div class="sidebar-item recent-posts">
                @php
                $placeholder = Storage::url('uploads/images/no-image.png');
                $recentPosts = App\Models\Post::where('status', 1)->orderBy('created_at', 'desc')->limit(3)->get();
                $recents = [];
                $socmeds = [];
                
                foreach ($recentPosts as $recent) {
                  $image = !empty($recent['image']) ? Storage::url($recent['image']) : $placeholder;

                  $recents[] = array(
                    'title' => $recent->title,
                    'url' => '/post/' . $recent->slug,
                    'date'  => date('d-m-Y', strtotime($recent->created_at)),
                    'image' => $image
                  );
                }

                $socmedsource = App\Models\Config::getConfig('design_socmed');

                if (!empty($socmedsource)) {
                    foreach ($socmedsource as $socmed) {
                        $socmeds[] = array(
                            'title'         => $socmed['title'],
                            'icon'          => $socmed['icon'],
                            'url'           => $socmed['url']
                        );
                    }
                }
                @endphp
                @foreach ($recents as $recent)
                <div class="post-item clearfix">
                  <a href="{{ $recent['url'] }}">
                    <img class="img-thumbnail" src="{{ $recent['image'] }}" alt="{{ $recent['title'] }}" loading="lazy" decoding="async">
                  </a>
                  <h4><a href="{{ $recent['url'] }}">{{ $recent['title'] }}</a></h4>
                  <time><i class="bi bi-clock"></i> {{ $recent['date'] }}</time>
                </div>
                @endforeach
                <div class="mt-3">
                  <a href="{{ route('front.posts') }}" class="small text-decoration-none fw-semibold" style="color: #ff5821;">
                    {{ __('post.text_view_all_posts') }} <i class="fa fa-arrow-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-bottom-bar py-3">
      <div class="container d-md-flex justify-content-between align-items-center">
        <div class="text-center text-md-start font-13 mb-2 mb-md-0" style="color: #94a3b8;">
          {{ date('Y') }} &copy; <b class="text-white">{{ $config_company ?: 'SalimApps' }}</b>. All rights reserved.
        </div>
        <div class="social-links text-center text-md-end">
          @foreach ($socmeds as $socmed)
          <a href="{{ $socmed['url'] }}" target="_blank"><i class="{{ $socmed['icon'] }}" title="{{ $socmed['title'] }}"></i></a>
          @endforeach
        </div>
      </div>
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  @include('frontend.common.whatsapp_popup')
  @include('frontend.common.cookie_consent')

  <script src="{{ asset('assets/vendors/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendors/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/waypoints/noframework.waypoints.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>

  @stack('scripts')

  @if(!empty($config_custom_body))
    {!! $config_custom_body !!}
  @endif
</body>
</html>
