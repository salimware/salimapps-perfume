<section id="testimonials-{{ $section->section_id }}" class="testimonials py-5">
  <div class="container" data-aos="fade-up">

    <div class="section-title text-center text-white mb-5" style="position: relative; z-index: 2;">
      <h2 class="text-white">{{ $section->section_name }}</h2>
      @if(!empty($data['subtitle']))
        <p class="text-white-50">{{ $data['subtitle'] }}</p>
      @endif
    </div>

    <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100" style="position: relative; z-index: 2;">
      <div class="swiper-wrapper">
        @foreach($data['items'] ?? [] as $item)
        <div class="swiper-slide">
          <div class="testimonial-item">
            <div class="avatar-wrapper mb-3">
              <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px; font-size: 26px; border: 3px solid rgba(255,255,255,0.3);">
                <i class="fa fa-user"></i>
              </div>
            </div>
            <h3>{{ $item['name'] }}</h3>
            <h4>{{ $item['role'] }}</h4>
            @if(!empty($item['rating']))
            <div class="stars mb-3" style="color: #ffc107;">
              @for($i = 1; $i <= 5; $i++)
                <i class="fa fa-star{{ $i <= (int)$item['rating'] ? '' : '-o' }}"></i>
              @endfor
            </div>
            @endif
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
              {{ $item['quote'] }}
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
          </div>
        </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>

  </div>
</section>
