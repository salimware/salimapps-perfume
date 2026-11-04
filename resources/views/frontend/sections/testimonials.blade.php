<section id="testimonials-{{ $section->section_id }}" class="testimonials bg-white">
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

    <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
      <div class="swiper-wrapper">
        @foreach($data['items'] ?? [] as $item)
        <div class="swiper-slide">
          <div class="testimonial-item">
            <div class="avatar-wrapper">
              <div class="avatar-circle">
                <i class="fa fa-user"></i>
              </div>
            </div>
            <h3>{{ $item['name'] }}</h3>
            <h4>{{ $item['role'] }}</h4>
            @if(!empty($item['rating']))
            <div class="stars">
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
