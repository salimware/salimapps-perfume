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
                <a href="/">{{ __('page.text_home_page') }}</a>
              </li>
              <li class="breadcrumb-item fw-bold active" aria-current="page">
                {{ __('page.text_page') }}
              </li>
            </ol>
          </nav>
          <a href="{{ $url }}" class="text-white"><h1>{{ $title }}</h1></a>
        </div>
      </div>
    </section>
    <div class="row">
      <div class="col-lg-12 entries">
        <article class="entry entry-single">
          <h1 class="entry-title">
            <a href="#">{{ $title }}</a>
          </h1>
          <div class="entry-content">
            {!! $content !!}
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

@endsection
