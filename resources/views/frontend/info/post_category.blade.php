@extends('main')

@section('title', $title)

@section('meta')
  {!! SEO::generate() !!}
@endsection

@section('content')

<section id="blog" class="blog">
  <div class="container" data-aos="fade-up">
    <section class="featured-page">
      <div class="container-fluid">
        <div class="row mt-5 ms-2 me-2 text-center">
          <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item fw-bold " >
                <a href="/">{{ __('post.text_home_post') }}</a>
              </li>
              <li class="breadcrumb-item fw-bold active" aria-current="page">
                {{ __('post.text_post') }}
              </li>
            </ol>
          </nav>
          <a href="{{ $url }}" class="text-white"><h1>{{ $title }}</h1></a>
        </div>
      </div>
    </section>
    <div class="row">
      <div class="col-lg-8 entries">
        <article class="entry entry-single">
          <h1 class="entry-title">
            <a href="#">{{ $result }}</a>
          </h1>
            <section id="category-postst" class="category-postst">
            <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
              <div class="row gy-4">
                @foreach ($posts as $post)
                <div class="col-lg-6">
                  <article>
                    <div class="post-img">
                      <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="img-fluid">
                    </div>
                    <p class="post-category">{{ $post['category'] }}</p>
                    <h2 class="title">
                      <a href="{{ $post['url'] }}">{{ $post['title'] }}</a>
                    </h2>
                    @if(!empty($post['excerpt']))
                    <p class="post-excerpt text-muted mb-3" style="font-size: 14px; line-height: 1.6;">
                      {{ $post['excerpt'] }}
                    </p>
                    @endif
                    <div class="d-flex align-items-center">
                      <img src="{{ $post['photo'] }}" alt="{{ $post['author'] }}" class="img-fluid post-author-img flex-shrink-0">
                      <div class="post-meta">
                        <p class="post-author">{{ $post['author'] }}</p>
                        <p class="post-date">
                          <time datetime="2022-01-01">{{ $post['date'] }}</time>
                        </p>
                      </div>
                    </div>
                  </article>
                </div>
                @endforeach
                @if ($posts->isEmpty())
                <div class="col-12 text-center py-5 text-muted">
                  <i class="fa fa-newspaper fa-3x mb-3 opacity-50"></i>
                  <p class="mb-0">Belum ada artikel yang dipublikasikan.</p>
                </div>
                @endif
              </div>
            </div>
          </section>
          @if ($posts->hasPages())
            {!! $posts->links('frontend.common.pagination') !!}
          @endif
          <div class="entry-footer">
            @if ($tags)
            <i class="bi bi-tags"></i>
            <ul class="tags">
              @foreach ($tags as $tag)
              <li><a href="{{ $tag['url'] }}">{{ $tag['title'] }}</a></li>
              @endforeach
            </ul>
            @endif
          </div>
        </article>
      </div>
      @include('frontend.common.side_right')
    </div>
  </div>
</section>
@endsection