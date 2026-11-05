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
    <div class="row g-4 justify-content-center align-items-center">
      @foreach($data['items'] as $index => $item)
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
        <div class="col-lg-3 col-md-4 col-6 text-center" data-aos="zoom-in" data-aos-delay="{{ 80 * (($index % 6) + 1) }}">
          <div class="client-logo-card">
            @if($clientUrl)
              <a href="{{ $clientUrl }}" target="_blank" rel="noopener noreferrer" title="{{ $item['name'] ?? 'Klien' }}" class="client-logo-link">
            @endif

            @if($clientImg)
              <img src="{{ $clientImg }}" class="img-fluid client-logo-img" alt="{{ $item['name'] ?? 'Klien' }}">
            @else
              <div class="client-logo-fallback">
                <i class="fa fa-building fa-2x mb-2 text-secondary opacity-50"></i>
                <span class="fw-bold d-block text-dark small">{{ $item['name'] ?? 'Klien' }}</span>
              </div>
            @endif

            @if(!empty($item['name']) && $clientImg)
              <span class="client-logo-name">{{ $item['name'] }}</span>
            @endif

            @if($clientUrl)
              </a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
    @endif

  </div>
</section>
