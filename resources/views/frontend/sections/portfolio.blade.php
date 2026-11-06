<section id="portfolio-{{ $section->section_id }}" class="section-portfolio py-5">
  <style>
    .section-portfolio .pf-filter-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 8px;
      margin-bottom: 30px;
    }
    .section-portfolio .pf-filter-btn {
      border: 1px solid #dee2e6;
      background: #fff;
      color: #495057;
      font-size: 13px;
      font-weight: 600;
      padding: 6px 16px;
      border-radius: 30px;
      transition: all .2s ease;
    }
    .section-portfolio .pf-filter-btn:hover,
    .section-portfolio .pf-filter-btn.pf-active {
      background: #0d6efd;
      border-color: #0d6efd;
      color: #fff;
    }
    .section-portfolio .pf-card {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 12px rgba(0,0,0,.07);
      transition: transform .25s ease, box-shadow .25s ease;
      height: 100%;
    }
    .section-portfolio .pf-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,.13);
    }
    .section-portfolio .pf-thumb {
      position: relative;
      display: block;
      overflow: hidden;
      aspect-ratio: 4 / 3;
      background: #f1f3f5;
      cursor: pointer;
    }
    .section-portfolio .pf-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .35s ease;
    }
    .section-portfolio .pf-card:hover .pf-thumb img {
      transform: scale(1.06);
    }
    .section-portfolio .pf-thumb-overlay {
      position: absolute;
      inset: 0;
      background: rgba(13, 110, 253, 0.85);
      color: #fff;
      opacity: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-align: center;
      padding: 16px;
      transition: opacity .25s ease;
    }
    .section-portfolio .pf-thumb:hover .pf-thumb-overlay { opacity: 1; }
    .section-portfolio .pf-cat-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: rgba(0,0,0,.65);
      color: #fff;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
    }
    .section-portfolio .pf-body { padding: 14px 16px 16px; }
    .section-portfolio .pf-title {
      font-size: 15px;
      font-weight: 700;
      color: #212529;
      margin: 0 0 4px;
    }
    .section-portfolio .pf-desc {
      font-size: 12.5px;
      color: #6c757d;
      margin: 0;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    /* Lightbox */
    .pf-lightbox {
      position: fixed;
      inset: 0;
      z-index: 10800;
      background: rgba(15, 18, 25, .92);
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: 30px;
    }
    .pf-lightbox.pf-open { display: flex; }
    .pf-lightbox img {
      max-width: min(90vw, 1100px);
      max-height: 78vh;
      object-fit: contain;
      border-radius: 8px;
      box-shadow: 0 20px 60px rgba(0,0,0,.5);
    }
    .pf-lightbox .pf-lightbox-caption {
      color: #fff;
      text-align: center;
      margin-top: 16px;
    }
    .pf-lightbox .pf-lightbox-title { font-weight: 700; font-size: 16px; }
    .pf-lightbox .pf-lightbox-desc { color: #adb5bd; font-size: 13px; margin: 4px 0 0; }
    .pf-lightbox-close {
      position: absolute;
      top: 18px;
      right: 22px;
      background: transparent;
      border: none;
      color: #fff;
      font-size: 34px;
      line-height: 1;
      cursor: pointer;
      opacity: .8;
    }
    .pf-lightbox-close:hover { opacity: 1; }
  </style>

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
        $categories = collect($items)->pluck('category')->filter()->unique()->values();
      @endphp

      @if($categories->count() > 1)
        <div class="pf-filter-bar" data-aos="fade-up" data-aos-delay="100">
          <button type="button" class="pf-filter-btn pf-active" data-target="#portfolio-{{ $section->section_id }}" data-filter="*">Semua</button>
          @foreach($categories as $category)
            <button type="button" class="pf-filter-btn" data-target="#portfolio-{{ $section->section_id }}" data-filter="{{ $category }}">{{ $category }}</button>
          @endforeach
        </div>
      @endif

      <div class="row g-4" data-aos="fade-up" data-aos-delay="200">
        @foreach($items as $index => $item)
          @php
            $pfImg = null;
            if (!empty($item['image'])) {
              if (\Illuminate\Support\Str::startsWith($item['image'], ['http://', 'https://'])) {
                $pfImg = $item['image'];
              } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($item['image'])) {
                $pfImg = \Illuminate\Support\Facades\Storage::url($item['image']);
              } elseif (file_exists(public_path($item['image']))) {
                $pfImg = asset($item['image']);
              }
            }
            $pfUrl = (!empty($item['url']) && $item['url'] !== '#' && preg_match('#^https?://#i', $item['url'])) ? $item['url'] : null;
          @endphp
          <div class="col-12 col-sm-6 col-lg-4 pf-item" data-category="{{ $item['category'] ?? '' }}">
            <div class="pf-card">
              <div class="pf-thumb" {{ $pfImg ? 'data-lightbox-title="'.e($item['title'] ?? '').'" data-lightbox-desc="'.e($item['description'] ?? '').'"' : '' }}>
                @if($pfImg)
                  <img src="{{ $pfImg }}" alt="{{ $item['title'] ?? 'Portofolio' }}" loading="lazy">
                @else
                  <div class="d-flex align-items-center justify-content-center h-100 text-secondary opacity-75">
                    <i class="fa fa-image fa-3x"></i>
                  </div>
                @endif
                @if(!empty($item['category']))
                  <span class="pf-cat-badge">{{ $item['category'] }}</span>
                @endif
                <div class="pf-thumb-overlay">
                  <i class="fa fa-search-plus fa-2x mb-2"></i>
                  <span class="fw-semibold">{{ $item['title'] ?? '' }}</span>
                  @if($pfUrl)
                    <small>Lihat Detail &rarr;</small>
                  @endif
                </div>
              </div>
              <div class="pf-body">
                <h6 class="pf-title">
                  @if($pfUrl)
                    <a href="{{ $pfUrl }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-dark">{{ $item['title'] ?? '' }} <i class="fa fa-external-link-alt fa-xs text-primary ms-1"></i></a>
                  @else
                    {{ $item['title'] ?? '' }}
                  @endif
                </h6>
                <p class="pf-desc">{{ $item['description'] ?? '' }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

<script>
  (function() {
    // Filter kategori (terpasang per-section, aman utk multiple section portfolio)
    document.querySelectorAll('.section-portfolio .pf-filter-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var root = document.querySelector(btn.dataset.target);
        if (!root) return;
        root.querySelectorAll('.pf-filter-btn').forEach(function(b) { b.classList.remove('pf-active'); });
        btn.classList.add('pf-active');
        var filter = btn.dataset.filter;
        root.querySelectorAll('.pf-item').forEach(function(item) {
          item.style.display = (filter === '*' || item.dataset.category === filter) ? '' : 'none';
        });
      });
    });

    // Lightbox sederhana (satu instance global)
    var lightbox = document.querySelector('.pf-lightbox');
    if (!lightbox) {
      lightbox = document.createElement('div');
      lightbox.className = 'pf-lightbox';
      lightbox.innerHTML = '<button type="button" class="pf-lightbox-close" aria-label="Tutup">&times;</button>' +
        '<img src="" alt="">' +
        '<div class="pf-lightbox-caption"><div class="pf-lightbox-title"></div><p class="pf-lightbox-desc"></p></div>';
      document.body.appendChild(lightbox);

      lightbox.querySelector('.pf-lightbox-close').addEventListener('click', function() {
        lightbox.classList.remove('pf-open');
      });
      lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) lightbox.classList.remove('pf-open');
      });
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') lightbox.classList.remove('pf-open');
      });
    }

    document.querySelectorAll('.section-portfolio .pf-thumb').forEach(function(thumb) {
      thumb.addEventListener('click', function() {
        var img = thumb.querySelector('img');
        if (!img || !img.getAttribute('src')) return;
        lightbox.querySelector('img').src = img.getAttribute('src');
        lightbox.querySelector('.pf-lightbox-title').textContent = thumb.dataset.lightboxTitle || '';
        lightbox.querySelector('.pf-lightbox-desc').textContent = thumb.dataset.lightboxDesc || '';
        lightbox.classList.add('pf-open');
      });
    });
  })();
</script>
