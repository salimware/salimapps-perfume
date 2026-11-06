@extends('main')

@section('title', $config_company)

@section('meta')
  {!! SEO::generate() !!}
@endsection

@section('content')

<section id="hero">
  <div id="heroCarousel" data-bs-interval="{{ $data['interval'] }}" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>
    <div class="carousel-inner" role="listbox">
      @foreach($sliders as $slider)
      <div class="carousel-item {{ $slider['style'] }}" style="background-image: url({{ $slider['image'] }})">
        <div class="carousel-container">
          <div class="container">
            <h2 class="animate__animated animate__fadeInDown">{{ $slider['title'] }}</h2>
            <p class="animate__animated animate__fadeInUp">{{ $slider['description'] }}</p>
            <a href="{{ $slider['url'] }}" class="btn-get-started animate__animated animate__fadeInUp scrollto">{{ __('home.text_readmore') }}</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
      <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
    </a>
    <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
      <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
    </a>
  </div>
</section>

@if ($data['sections']) 
  @foreach ($data['sections'] as $section)
    @php
      $type = $section->section_type ?? 'html';
      $sectionData = in_array($type, ['cta', 'features', 'latest_posts', 'faq', 'testimonials', 'clients', 'portfolio']) ? (json_decode($section->content, true) ?: []) : [];
    @endphp

    @if ($type === 'cta')
      @include('frontend.sections.cta', ['section' => $section, 'data' => $sectionData])
    @elseif ($type === 'features')
      @include('frontend.sections.features', ['section' => $section, 'data' => $sectionData])
    @elseif ($type === 'latest_posts')
      @include('frontend.sections.latest_posts', ['section' => $section, 'data' => $sectionData])
    @elseif ($type === 'faq')
      @include('frontend.sections.faq', ['section' => $section, 'data' => $sectionData])
    @elseif ($type === 'testimonials')
      @include('frontend.sections.testimonials', ['section' => $section, 'data' => $sectionData])
    @elseif ($type === 'clients')
      @include('frontend.sections.clients', ['section' => $section, 'data' => $sectionData])
    @elseif ($type === 'portfolio')
      @include('frontend.sections.portfolio', ['section' => $section, 'data' => $sectionData])
    @else
      {!! $section->content !!}
    @endif
  @endforeach
@endif

@endsection
