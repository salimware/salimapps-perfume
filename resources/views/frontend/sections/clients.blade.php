<section id="clients-{{ $section->section_id }}" class="clients section-bg py-5">
  <div class="container" data-aos="fade-up">

    <div class="section-title text-center mb-5">
      <h2>{{ $section->section_name }}</h2>
      <div class="section-divider">
        <span class="line"></span>
        <span class="dot"></span>
        <span class="line"></span>
      </div>
      @if(!empty($data['subtitle']))
        <p>{{ $data['subtitle'] }}</p>
      @endif
    </div>

    @if(!empty($data['items']) && is_array($data['items']))
      @php
        $items = $data['items'];
        // Pastikan jumlah slide cukup untuk infinite loop carousel yang mulus
        if (count($items) > 0 && count($items) < 6) {
          $multiplier = (int) ceil(6 / count($items));
          $sliderItems = [];
          for ($k = 0; $k < $multiplier; $k++) {
            foreach ($items as $it) {
              $sliderItems[] = $it;
            }
          }
        } else {
          $sliderItems = $items;
        }
      @endphp

      <div class="clients-slider swiper" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper-wrapper align-items-center">
          @foreach($sliderItems as $index => $item)
            @php
              $clientImg = null;
              if (!empty($item['image'])) {
                if (\Illuminate\Support\Str::startsWith($item['image'], ['http://', 'https://'])) {
                  $clientImg = $item['image'];
                } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($item['image'])) {
                  $clientImg = \Illuminate\Support\Facades\Storage::url($item['image']);
                } elseif (file_exists(public_path($item['image']))) {
                  $clientImg = asset($item['image']);
                }
              }
              $clientUrl = (!empty($item['url']) && $item['url'] !== '#') ? $item['url'] : null;
            @endphp
            <div class="swiper-slide text-center">
              @if($clientUrl)
                <a href="{{ $clientUrl }}" target="_blank" rel="noopener noreferrer" title="{{ $item['name'] ?? 'Klien' }}" class="client-logo-link">
              @endif

              @if($clientImg)
                <img src="{{ $clientImg }}" class="img-fluid client-logo-img" alt="{{ $item['name'] ?? 'Klien' }}" loading="lazy" decoding="async" onerror="this.onerror=null; this.src='{{ asset('assets/img/no-image.png') }}';">
              @else
                <div class="client-logo-fallback">
                  <i class="fa fa-building fa-2x mb-1 text-secondary opacity-50"></i>
                  <span class="fw-bold d-block text-dark small">{{ $item['name'] ?? 'Klien' }}</span>
                </div>
              @endif

              @if($clientUrl)
                </a>
              @endif
            </div>
          @endforeach
        </div>
        <div class="swiper-pagination"></div>
      </div>
    @endif

  </div>
</section>
