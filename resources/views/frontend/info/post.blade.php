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
            <a href="{{ $url }}">{{ $title }}</a>
          </h1>
          <div class="entry-meta">
            <ul>
              <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a href="{{ $url }}">{{ $author }}</a></li>
              <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a href="{{ $url }}"><time datetime="{{ $date }}">{{ $date }}</time></a></li>
              <li class="d-flex align-items-center"><i class="bi bi-eye"></i> <span>{{ number_format($views ?? 0) }} {{ __('post.column_views') }}</span></li>
            </ul>
          </div>
          @if ($share == 1)
          <div class="mt-50">
            <a href="#" id="facebook-share-btt" rel="nofollow" target="_blank" class="facebook-share-button"></a>
            <a href="#" id="twitter-share-btt" rel="nofollow" target="_blank" class="twitter-share-button"></a>
            <a href="#" id="whatsapp-share-btt" rel="nofollow" target="_blank" class="whatsapp-share-button"></a>
            <a href="#" id="telegram-share-btt" rel="nofollow" target="_blank" class="telegram-share-button"></a>
          </div>
          @endif
          <div class="entry-content">
            {!! $content !!}
          </div>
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

@push('styles')

<link type="text/css" href="{{ asset('assets/vendors/social-share/social-share.css') }}" rel="stylesheet" />

@endpush

@push('scripts')

<script type="text/javascript">

  document.addEventListener("DOMContentLoaded", function() {
    var url = encodeURIComponent(window.location.href);
    var title = encodeURIComponent(document.title);
    var telegramLink = "https://telegram.me/share/url?url=" + url + "&text=" + title;

    var fb = document.getElementById("facebook-share-btt");
    if (fb) fb.href = "https://www.facebook.com/sharer/sharer.php?u=" + url;
    var tw = document.getElementById("twitter-share-btt");
    if (tw) tw.href = "https://twitter.com/intent/tweet?url=" + url + "&text=" + title;
    var wa = document.getElementById("whatsapp-share-btt");
    if (wa) wa.href = "https://api.whatsapp.com/send?text=" + url;
    var tg = document.getElementById("telegram-share-btt");
    if (tg) tg.href = telegramLink;

  }, false);

</script>

@endpush