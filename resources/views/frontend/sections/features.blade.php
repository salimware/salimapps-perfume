<section class="section-features py-5 bg-light">
  <div class="container py-3">
    <div class="section-title text-center mb-5">
      <h2 class="fw-bold mb-2">{{ $section->section_name }}</h2>
      @if(!empty($data['subtitle']))
      <p class="text-muted lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>

    @if(!empty($data['items']) && is_array($data['items']))
    <div class="row g-4 justify-content-center">
      @foreach($data['items'] as $item)
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-3 transition-hover" style="transition: transform 0.25s ease, box-shadow 0.25s ease;">
          <div class="feature-icon mb-3">
            <span class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle" style="width: 64px; height: 64px;">
              <i class="{{ $item['icon'] ?? 'fa-solid fa-star' }} fs-3"></i>
            </span>
          </div>
          <h4 class="card-title fw-bold mb-2">{{ $item['title'] ?? '' }}</h4>
          <p class="card-text text-muted mb-0">{{ $item['description'] ?? '' }}</p>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>

