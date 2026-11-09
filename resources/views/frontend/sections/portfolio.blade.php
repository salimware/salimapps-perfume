<section id="portfolio-{{ $section->section_id }}" class="section-portfolio py-5">
  <style>
    .section-portfolio {
      position: relative;
    }
    /* Filter Bar */
    .section-portfolio .pf-filter-wrapper {
      position: relative;
      margin-bottom: 36px;
    }
    .section-portfolio .pf-filter-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 0;
      padding: 6px 4px 12px;
    }
    /* Mobile-first horizontal scroll */
    @media (max-width: 576px) {
      .section-portfolio .pf-filter-bar {
        overflow-x: auto;
        flex-wrap: nowrap;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE 10+ */
        justify-content: flex-start;
        padding-left: 12px;
        padding-right: 12px;
      }
      .section-portfolio .pf-filter-bar::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Edge */
      }
    }
    @media (min-width: 577px) {
      .section-portfolio .pf-filter-bar {
        flex-wrap: wrap;
        justify-content: center;
      }
    }
    .section-portfolio .pf-filter-btn {
      white-space: nowrap;
      flex-shrink: 0;
      border: 1px solid #e2e8f0;
      background: #ffffff;
      color: #475569;
      font-size: 13.5px;
      font-weight: 600;
      padding: 7px 18px;
      border-radius: 999px;
      box-shadow: 0 1px 3px rgba(0,0,0,.04);
      transition: all .25s cubic-bezier(0.16, 1, 0.3, 1);
      cursor: pointer;
      user-select: none;
    }
    .section-portfolio .pf-filter-btn:hover {
      color: #ff5821;
      border-color: rgba(255, 88, 33, 0.4);
      background: #fff9f6;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(255, 88, 33, 0.12);
    }
    .section-portfolio .pf-filter-btn.pf-active {
      background: linear-gradient(135deg, #ff5821 0%, #ee3a14 100%);
      border-color: #ff5821;
      color: #ffffff;
      box-shadow: 0 4px 14px rgba(255, 88, 33, 0.35);
      transform: translateY(-1px);
    }
    /* Portfolio Card */
    .section-portfolio .pf-grid {
      transition: opacity .25s ease;
    }
    .section-portfolio .pf-item {
      transition: transform .3s cubic-bezier(0.16, 1, 0.3, 1), opacity .25s ease;
    }
    .section-portfolio .pf-item.pf-hidden {
      display: none !important;
    }
    .section-portfolio .pf-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
      transition: transform .35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .35s ease, border-color .35s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .section-portfolio .pf-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.13);
      border-color: rgba(255, 88, 33, 0.3);
    }
    /* Thumbnail */
    .section-portfolio .pf-thumb {
      position: relative;
      display: block;
      overflow: hidden;
      aspect-ratio: 16 / 10;
      background: #f1f5f9;
      cursor: pointer;
    }
    .section-portfolio .pf-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .5s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: transform;
    }
    .section-portfolio .pf-card:hover .pf-thumb img {
      transform: scale(1.08);
    }
    /* Category Badge */
    .section-portfolio .pf-cat-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      z-index: 2;
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      background: rgba(15, 23, 42, 0.72);
      color: #ffffff;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .3px;
      padding: 4px 12px;
      border-radius: 999px;
      box-shadow: 0 2px 8px rgba(0,0,0,.2);
      transition: background-color .2s ease;
    }
    /* Overlay on hover */
    .section-portfolio .pf-thumb-overlay {
      position: absolute;
      inset: 0;
      z-index: 3;
      background: linear-gradient(180deg, rgba(15, 23, 42, 0.2) 0%, rgba(15, 23, 42, 0.8) 100%);
      backdrop-filter: blur(3px);
      -webkit-backdrop-filter: blur(3px);
      opacity: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 12px;
      padding: 20px;
      transition: opacity .3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .section-portfolio .pf-thumb:hover .pf-thumb-overlay {
      opacity: 1;
    }
    .section-portfolio .pf-action-btns {
      display: flex;
      align-items: center;
      gap: 10px;
      transform: translateY(8px);
      transition: transform .3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .section-portfolio .pf-thumb:hover .pf-action-btns {
      transform: translateY(0);
    }
    .section-portfolio .pf-action-btn {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #ffffff;
      color: #1e293b;
      border: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      box-shadow: 0 4px 14px rgba(0,0,0,.2);
      transition: all .25s ease;
      text-decoration: none;
    }
    .section-portfolio .pf-action-btn:hover {
      background: #ff5821;
      color: #ffffff;
      transform: scale(1.12);
      box-shadow: 0 6px 20px rgba(255, 88, 33, 0.4);
    }
    /* Card Body */
    .section-portfolio .pf-body {
      padding: 18px 20px 20px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }
    .section-portfolio .pf-title {
      font-size: 16px;
      font-weight: 700;
      color: #1e293b;
      margin: 0 0 8px;
      line-height: 1.4;
      transition: color .2s ease;
    }
    .section-portfolio .pf-title a {
      color: #1e293b;
      text-decoration: none;
      transition: color .2s ease;
    }
    .section-portfolio .pf-title a:hover {
      color: #ff5821;
    }
    .section-portfolio .pf-desc {
      font-size: 13.5px;
      color: #64748b;
      line-height: 1.6;
      margin: 0 0 14px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      flex-grow: 1;
    }
    .section-portfolio .pf-footer-link {
      font-size: 13px;
      font-weight: 600;
      color: #ff5821;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: auto;
      transition: gap .2s ease;
    }
    .section-portfolio .pf-footer-link:hover {
      color: #e04410;
      gap: 10px;
    }
    /* Lightbox Modal */
    .pf-lightbox {
      position: fixed;
      inset: 0;
      z-index: 10800;
      background: rgba(10, 15, 29, 0.94);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 24px;
      opacity: 0;
      transition: opacity .25s ease;
    }
    .pf-lightbox.pf-open {
      display: flex;
      opacity: 1;
    }
    .pf-lightbox-content {
      position: relative;
      max-width: min(92vw, 1150px);
      max-height: 90vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      animation: pfZoomIn .3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes pfZoomIn {
      from { transform: scale(0.92); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .pf-lightbox-img-wrapper {
      position: relative;
      display: inline-block;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 25px 60px rgba(0,0,0,.6);
      background: #000;
    }
    .pf-lightbox img {
      max-width: min(90vw, 1100px);
      max-height: 72vh;
      display: block;
      object-fit: contain;
    }
    .pf-lightbox .pf-lightbox-caption {
      color: #ffffff;
      text-align: center;
      margin-top: 16px;
      max-width: 780px;
    }
    .pf-lightbox .pf-lightbox-badge {
      display: inline-block;
      background: rgba(255, 88, 33, 0.2);
      border: 1px solid rgba(255, 88, 33, 0.4);
      color: #ff916b;
      font-size: 11px;
      font-weight: 600;
      padding: 2px 10px;
      border-radius: 999px;
      margin-bottom: 6px;
    }
    .pf-lightbox .pf-lightbox-title {
      font-weight: 700;
      font-size: 18px;
      color: #ffffff;
      margin: 0;
    }
    .pf-lightbox .pf-lightbox-desc {
      color: #cbd5e1;
      font-size: 13.5px;
      margin: 6px 0 0;
      line-height: 1.5;
    }
    .pf-lightbox .pf-lightbox-url {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 10px;
      background: #ff5821;
      color: #ffffff;
      font-size: 13px;
      font-weight: 600;
      padding: 6px 18px;
      border-radius: 999px;
      text-decoration: none;
      transition: all .2s ease;
    }
    .pf-lightbox .pf-lightbox-url:hover {
      background: #ee3a14;
      transform: translateY(-2px);
      color: #ffffff;
    }
    .pf-lightbox-close {
      position: absolute;
      top: 20px;
      right: 24px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.15);
      color: #ffffff;
      font-size: 26px;
      line-height: 1;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all .25s ease;
      z-index: 10810;
    }
    .pf-lightbox-close:hover {
      background: #ff5821;
      border-color: #ff5821;
      transform: rotate(90deg);
    }
    .pf-lightbox-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.15);
      color: #ffffff;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 20px;
      transition: all .25s ease;
      z-index: 10810;
    }
    .pf-lightbox-nav:hover {
      background: #ff5821;
      border-color: #ff5821;
      transform: translateY(-50%) scale(1.1);
    }
    .pf-lightbox-prev { left: 20px; }
    .pf-lightbox-next { right: 20px; }
    @media (max-width: 768px) {
      .pf-lightbox-nav { display: none; }
      .pf-lightbox { padding: 16px; }
      .pf-lightbox-close { top: 12px; right: 14px; width: 38px; height: 38px; font-size: 22px; }
    }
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
        <div class="pf-filter-wrapper" data-aos="fade-up" data-aos-delay="100">
          <div class="pf-filter-bar">
            <button type="button" class="pf-filter-btn pf-active" data-target="#portfolio-{{ $section->section_id }}" data-filter="*">Semua</button>
            @foreach($categories as $category)
              <button type="button" class="pf-filter-btn" data-target="#portfolio-{{ $section->section_id }}" data-filter="{{ $category }}">{{ $category }}</button>
            @endforeach
          </div>
        </div>
      @endif

      <div class="row g-4 pf-grid" data-aos="fade-up" data-aos-delay="200">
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
              } else {
                $pfImg = \Illuminate\Support\Facades\Storage::url($item['image']);
              }
            }
            $pfUrl = (!empty($item['url']) && $item['url'] !== '#' && preg_match('#^https?://#i', $item['url'])) ? $item['url'] : null;
          @endphp
          <div class="col-12 col-sm-6 col-lg-4 pf-item" data-category="{{ $item['category'] ?? '' }}">
            <div class="pf-card">
              <div class="pf-thumb"
                   tabindex="0"
                   role="button"
                   aria-label="{{ $item['title'] ?? 'Lihat Detail Portofolio' }}"
                   {{ $pfImg ? 'data-pf-img="'.e($pfImg).'" data-lightbox-title="'.e($item['title'] ?? '').'" data-lightbox-category="'.e($item['category'] ?? '').'" data-lightbox-desc="'.e($item['description'] ?? '').'" data-lightbox-url="'.e($pfUrl ?? '').'"' : '' }}>
                @if($pfImg)
                  <img src="{{ $pfImg }}"
                       alt="{{ $item['title'] ?? 'Portofolio' }}"
                       loading="lazy"
                       decoding="async"
                       onerror="this.onerror=null; this.src='{{ asset('assets/img/no-image.png') }}';">
                @else
                  <div class="d-flex align-items-center justify-content-center h-100 text-secondary opacity-75">
                    <i class="fa fa-image fa-3x"></i>
                  </div>
                @endif

                @if(!empty($item['category']))
                  <span class="pf-cat-badge">{{ $item['category'] }}</span>
                @endif

                <div class="pf-thumb-overlay">
                  <div class="pf-action-btns">
                    @if($pfImg)
                      <button type="button" class="pf-action-btn pf-action-zoom" title="Perbesar Gambar" aria-label="Perbesar Gambar">
                        <i class="fa fa-search-plus"></i>
                      </button>
                    @endif
                    @if($pfUrl)
                      <a href="{{ $pfUrl }}" target="_blank" rel="noopener noreferrer" class="pf-action-btn pf-action-link" title="Buka Tautan Proyek" aria-label="Buka Tautan Proyek" onclick="event.stopPropagation();">
                        <i class="fa fa-arrow-up-right-from-square"></i>
                      </a>
                    @endif
                  </div>
                </div>
              </div>

              <div class="pf-body">
                <h3 class="pf-title">
                  @if($pfUrl)
                    <a href="{{ $pfUrl }}" target="_blank" rel="noopener noreferrer">
                      {{ $item['title'] ?? '' }}
                      <i class="fa fa-external-link-alt fa-xs text-primary ms-1"></i>
                    </a>
                  @else
                    {{ $item['title'] ?? '' }}
                  @endif
                </h3>
                <p class="pf-desc">{{ $item['description'] ?? '' }}</p>

                @if($pfUrl)
                  <a href="{{ $pfUrl }}" target="_blank" rel="noopener noreferrer" class="pf-footer-link">
                    <span>Lihat Proyek</span>
                    <i class="fa fa-arrow-right"></i>
                  </a>
                @endif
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
    // 1. Filter kategori per-section (mendukung multiple section di 1 halaman)
    document.querySelectorAll('.section-portfolio .pf-filter-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var targetSelector = btn.getAttribute('data-target');
        var root = targetSelector ? document.querySelector(targetSelector) : btn.closest('.section-portfolio');
        if (!root) return;

        root.querySelectorAll('.pf-filter-btn').forEach(function(b) { b.classList.remove('pf-active'); });
        btn.classList.add('pf-active');

        var filter = btn.getAttribute('data-filter');
        root.querySelectorAll('.pf-item').forEach(function(item) {
          var match = (filter === '*' || item.getAttribute('data-category') === filter);
          if (match) {
            item.classList.remove('pf-hidden');
            item.style.display = '';
          } else {
            item.classList.add('pf-hidden');
            item.style.display = 'none';
          }
        });

        // Trigger AOS refresh jika ada animasi
        if (typeof AOS !== 'undefined' && AOS.refresh) {
          AOS.refresh();
        }
      });
    });

    // 2. Lightbox interaktif dengan navigasi Next, Prev, Touch Swipe, dan Keyboard ESC
    var lightbox = document.getElementById('pf-global-lightbox');
    if (!lightbox) {
      lightbox = document.createElement('div');
      lightbox.id = 'pf-global-lightbox';
      lightbox.className = 'pf-lightbox';
      lightbox.setAttribute('role', 'dialog');
      lightbox.setAttribute('aria-modal', 'true');
      lightbox.setAttribute('aria-label', 'Pratinjau Gambar Portofolio');
      lightbox.innerHTML =
        '<button type="button" class="pf-lightbox-close" aria-label="Tutup Pratinjau">&times;</button>' +
        '<button type="button" class="pf-lightbox-nav pf-lightbox-prev" aria-label="Gambar Sebelumnya"><i class="fa fa-chevron-left"></i></button>' +
        '<button type="button" class="pf-lightbox-nav pf-lightbox-next" aria-label="Gambar Berikutnya"><i class="fa fa-chevron-right"></i></button>' +
        '<div class="pf-lightbox-content">' +
          '<div class="pf-lightbox-img-wrapper">' +
            '<img src="" alt="Pratinjau Portofolio">' +
          '</div>' +
          '<div class="pf-lightbox-caption">' +
            '<span class="pf-lightbox-badge" style="display:none;"></span>' +
            '<div class="pf-lightbox-title"></div>' +
            '<p class="pf-lightbox-desc"></p>' +
            '<a href="#" target="_blank" rel="noopener noreferrer" class="pf-lightbox-url" style="display:none;">' +
              '<span>Kunjungi Proyek</span> <i class="fa fa-arrow-right ms-1"></i>' +
            '</a>' +
          '</div>' +
        '</div>';
      document.body.appendChild(lightbox);

      var currentIndex = -1;
      var activeThumbs = [];

      function updateLightboxItem(index) {
        if (!activeThumbs.length || index < 0 || index >= activeThumbs.length) return;
        currentIndex = index;
        var thumb = activeThumbs[currentIndex];
        var imgUrl = thumb.getAttribute('data-pf-img') || (thumb.querySelector('img') ? thumb.querySelector('img').getAttribute('src') : '');
        var title = thumb.getAttribute('data-lightbox-title') || '';
        var category = thumb.getAttribute('data-lightbox-category') || '';
        var desc = thumb.getAttribute('data-lightbox-desc') || '';
        var url = thumb.getAttribute('data-lightbox-url') || '';

        var imgEl = lightbox.querySelector('img');
        imgEl.src = imgUrl;
        imgEl.alt = title;

        lightbox.querySelector('.pf-lightbox-title').textContent = title;
        lightbox.querySelector('.pf-lightbox-desc').textContent = desc;

        var badgeEl = lightbox.querySelector('.pf-lightbox-badge');
        if (category) {
          badgeEl.textContent = category;
          badgeEl.style.display = 'inline-block';
        } else {
          badgeEl.style.display = 'none';
        }

        var urlEl = lightbox.querySelector('.pf-lightbox-url');
        if (url) {
          urlEl.href = url;
          urlEl.style.display = 'inline-flex';
        } else {
          urlEl.style.display = 'none';
        }

        // Sembunyikan panah jika hanya 1 item
        var showNav = activeThumbs.length > 1;
        lightbox.querySelector('.pf-lightbox-prev').style.display = showNav ? '' : 'none';
        lightbox.querySelector('.pf-lightbox-next').style.display = showNav ? '' : 'none';
      }

      function openLightbox(thumb) {
        // Kumpulkan thumb yang terlihat pada section bersangkutan
        var section = thumb.closest('.section-portfolio') || document;
        activeThumbs = Array.from(section.querySelectorAll('.pf-thumb')).filter(function(t) {
          var item = t.closest('.pf-item');
          return (!item || item.style.display !== 'none') && (t.getAttribute('data-pf-img') || t.querySelector('img'));
        });

        var idx = activeThumbs.indexOf(thumb);
        if (idx === -1) idx = 0;
        updateLightboxItem(idx);
        lightbox.classList.add('pf-open');
        document.body.style.overflow = 'hidden';
      }

      function closeLightbox() {
        lightbox.classList.remove('pf-open');
        document.body.style.overflow = '';
      }

      function nextLightbox() {
        if (!activeThumbs.length) return;
        var nextIdx = (currentIndex + 1) % activeThumbs.length;
        updateLightboxItem(nextIdx);
      }

      function prevLightbox() {
        if (!activeThumbs.length) return;
        var prevIdx = (currentIndex - 1 + activeThumbs.length) % activeThumbs.length;
        updateLightboxItem(prevIdx);
      }

      lightbox.querySelector('.pf-lightbox-close').addEventListener('click', closeLightbox);
      lightbox.querySelector('.pf-lightbox-next').addEventListener('click', function(e) {
        e.stopPropagation();
        nextLightbox();
      });
      lightbox.querySelector('.pf-lightbox-prev').addEventListener('click', function(e) {
        e.stopPropagation();
        prevLightbox();
      });

      lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
          closeLightbox();
        }
      });

      // Keyboard Controls
      document.addEventListener('keydown', function(e) {
        if (!lightbox.classList.contains('pf-open')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') nextLightbox();
        if (e.key === 'ArrowLeft') prevLightbox();
      });

      // Touch swipe gestures untuk perangkat mobile
      var touchStartX = 0;
      var touchEndX = 0;
      lightbox.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
      }, { passive: true });
      lightbox.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        var diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 50) {
          if (diff > 0) nextLightbox(); // Swipe ke kiri -> Next
          else prevLightbox(); // Swipe ke kanan -> Prev
        }
      }, { passive: true });

      // Simpan fungsi opener di window agar bisa diakses per thumb
      window.__salimPortfolioOpenLightbox = openLightbox;
    }

    // Pasang click listener pada setiap pf-thumb
    document.querySelectorAll('.section-portfolio .pf-thumb').forEach(function(thumb) {
      thumb.addEventListener('click', function(e) {
        // Jangan buka lightbox jika tombol tautan eksternal diklik
        if (e.target.closest('.pf-action-link')) return;
        if (window.__salimPortfolioOpenLightbox) {
          window.__salimPortfolioOpenLightbox(thumb);
        }
      });
      thumb.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          if (window.__salimPortfolioOpenLightbox) {
            window.__salimPortfolioOpenLightbox(thumb);
          }
        }
      });
    });
  })();
</script>
