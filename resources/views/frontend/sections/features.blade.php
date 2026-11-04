<section class="section-features">
  <div class="container">
    <div class="section-title text-center mb-5" data-aos="fade-up">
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
    <div class="row g-4 justify-content-center">
      @foreach($data['items'] as $index => $item)
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
        <div class="feature-card">
          <div class="feature-icon-wrapper">
            <i class="{{ $item['icon'] ?? 'fa-solid fa-star' }}"></i>
          </div>
          <h4 class="feature-title">{{ $item['title'] ?? '' }}</h4>
          <p class="feature-desc">{{ $item['description'] ?? '' }}</p>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>
