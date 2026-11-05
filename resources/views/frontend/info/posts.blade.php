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

    <!-- Articles Grid (Matches Exactly with Template category-postst Design) -->
    <section id="category-postst" class="category-postst">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        @if ($posts->isNotEmpty())
        <div class="row gy-4">
          @foreach ($posts as $post)
          <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <article class="d-flex flex-column justify-content-between h-100">
              <div>
                <div class="post-img">
                  <a href="{{ $post['url'] }}">
                    <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="img-fluid">
                  </a>
                </div>
                <p class="post-category">
                  @if(!empty($post['category_url']))
                    <a href="{{ $post['category_url'] }}" class="text-decoration-none text-muted">{{ $post['category'] }}</a>
                  @else
                    {{ $post['category'] }}
                  @endif
                </p>
                <h2 class="title">
                  <a href="{{ $post['url'] }}">{{ $post['title'] }}</a>
                </h2>
                @if(!empty($post['excerpt']))
                <p class="post-excerpt">
                  {{ $post['excerpt'] }}
                </p>
                @endif
              </div>
              <div class="d-flex align-items-center mt-3">
                <img src="{{ $post['photo'] }}" alt="{{ $post['author'] }}" class="img-fluid post-author-img flex-shrink-0">
                <div class="post-meta">
                  <p class="post-author mb-1">{{ $post['author'] }}</p>
                  <p class="post-date mb-0 d-flex align-items-center gap-2">
                    <time datetime="{{ $post['date'] }}">{{ $post['date'] }}</time>
                    <span class="text-muted">•</span>
                    <span class="text-secondary small"><i class="bi bi-eye"></i> {{ number_format($post['views'] ?? 0) }}</span>
                  </p>
                </div>
              </div>
            </article>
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

  </div>
</section>

@endsection
