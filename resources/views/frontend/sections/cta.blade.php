@php
  $bgColor = $data['bg_color'] ?? 'primary';
  $bgClasses = [
    'primary' => 'bg-primary text-white',
    'dark'    => 'bg-dark text-white',
    'success' => 'text-white',
    'light'   => 'bg-light text-dark border',
  ];
  $bgClass = $bgClasses[$bgColor] ?? 'bg-primary text-white';
  $customStyle = $bgColor === 'success' ? 'background: linear-gradient(135deg, #128c7e 0%, #25d366 100%);' : '';
  $btnClass = in_array($bgColor, ['primary', 'dark', 'success']) ? 'btn-light text-dark' : 'btn-primary text-white';
@endphp
<section class="section-cta py-5 {{ $bgClass }}" style="{{ $customStyle }}">
  <div class="container text-center py-3">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h2 class="fw-bold mb-3">{{ $section->section_name }}</h2>
        @if(!empty($data['subtitle']))
        <p class="lead mb-4 opacity-90">{{ $data['subtitle'] }}</p>
        @endif
        @if(!empty($data['button_text']) && !empty($data['button_url']))
        <a href="{{ $data['button_url'] }}" class="btn {{ $btnClass }} btn-lg px-4 py-2 fw-bold shadow-sm rounded-pill">
          {{ $data['button_text'] }}
        </a>
        @endif
      </div>
    </div>
  </div>
</section>

