@extends('main')

@section('title', $title)

@section('meta')
  {!! SEO::generate() !!}
@endsection

@section('content')

<section id="blog-all" class="blog-all py-5">
  <div class="container" data-aos="fade-up">

    <!-- Page Header & Breadcrumbs -->
    <section class="featured-page mb-5">
      <div class="container-fluid">
        <div class="row pt-5 pb-3 ms-2 me-2 text-center">
          <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%23ffffff'/%3E%3C/svg%3E&#34;);" aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
              <li class="breadcrumb-item fw-bold">
                <a href="/" class="text-white text-decoration-none">{{ __('post.text_home_post') }}</a>
              </li>
              <li class="breadcrumb-item fw-bold text-white opacity-75 active" aria-current="page">
                {{ $title }}
              </li>
            </ol>
          </nav>
          <h1 class="text-white fw-bold mb-2">{{ $title }}</h1>
          <p class="text-white opacity-90 lead mb-0">Temukan seluruh artikel, wawasan teknologi, dan informasi terbaru dari kami</p>
        </div>
      </div>
    </section>

    <!-- Articles Grid (Full Width, No Sidebar Search Element) -->
    @if ($posts->isNotEmpty())
    <div class="row g-4">
      @foreach ($posts as $post)
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="post-card h-100">
          <div class="post-thumb-wrapper">
            <a href="{{ $post['url'] }}">
              <img src="{{ $post['image'] }}" class="post-thumb" alt="{{ $post['title'] }}">
            </a>
            <div class="post-date-badge">
              <i class="fa fa-calendar-alt"></i> {{ $post['date'] }}
            </div>
          </div>
          <div class="post-body">
            @if(!empty($post['category']))
            <div class="mb-2">
              <span class="badge bg-light border" style="color: #ff5821 !important; font-size: 11px;">
                {{ $post['category'] }}
              </span>
            </div>
            @endif
            <h5 class="post-title">
              <a href="{{ $post['url'] }}">
                {{ Str::limit($post['title'], 65) }}
              </a>
            </h5>
            @if(!empty($post['excerpt']))
            <p class="post-excerpt">
              {{ $post['excerpt'] }}
            </p>
            @endif
            <div class="post-footer d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-2 small text-muted">
                <img src="{{ $post['photo'] }}" alt="{{ $post['author'] }}" class="rounded-circle" style="width: 26px; height: 26px; object-fit: cover;">
                <span>{{ $post['author'] }}</span>
              </div>
              <a href="{{ $post['url'] }}" class="read-more-link">
                <span>Baca</span>
                <i class="fa fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Centered Pagination -->
    <div class="mt-5 d-flex justify-content-center">
      {!! $posts->links('frontend.common.pagination') !!}
    </div>

    @else
    <div class="text-center py-5 my-5 text-muted" data-aos="fade-up">
      <i class="fa fa-newspaper fa-4x mb-3 text-secondary opacity-50"></i>
      <h4>Belum Ada Artikel</h4>
      <p class="text-muted">Saat ini belum ada artikel yang dipublikasikan.</p>
      <a href="/" class="btn btn-outline-primary rounded-pill px-4 mt-2" style="border-color: #ff5821; color: #ff5821;">
        Kembali ke Beranda
      </a>
    </div>
    @endif

  </div>
</section>

@endsection
