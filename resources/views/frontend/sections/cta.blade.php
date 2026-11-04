@php
  $bgColor = $data['bg_color'] ?? 'primary';
  $themeClasses = [
    'primary' => 'cta-bg-primary',
    'dark'    => 'cta-bg-dark',
    'success' => 'cta-bg-success',
    'light'   => 'cta-bg-light',
  ];
  $ctaClass = $themeClasses[$bgColor] ?? 'cta-bg-primary';
  $btnClass = in_array($bgColor, ['primary', 'dark', 'success']) ? 'btn-light text-dark' : 'btn-primary text-white';
@endphp
<section class="section-cta {{ $ctaClass }}">
  <div class="container text-center">
    <div class="row justify-content-center">
      <div class="col-lg-8" data-aos="zoom-in">
        <h2 class="cta-title">{{ $section->section_name }}</h2>
        @if(!empty($data['subtitle']))
        <p class="cta-subtitle">{{ $data['subtitle'] }}</p>
        @endif
        @if(!empty($data['button_text']) && !empty($data['button_url']))
        <a href="{{ $data['button_url'] }}" class="btn {{ $btnClass }} cta-btn">
          <span>{{ $data['button_text'] }}</span>
          <i class="fa fa-arrow-right ms-1"></i>
        </a>
        @endif
      </div>
    </div>
  </div>
</section>
