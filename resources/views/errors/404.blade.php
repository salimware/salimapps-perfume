@extends('main')

@section('title', __('home.text_notfound'))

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
          <a href="{{ route('index') }}" class="text-white"><h1>{{ __('home.text_notfound') }}</h1></a>
        </div>
      </div>
    </section>
    <div class="row">
      <div class="col-lg-12 entries">
        <article class="entry entry-single">
          <div class="entry-content">
          	<h6 class="text-center mb-5">{{ __('home.error_notfound') }}</h6>
            <div class="text-center">
              <a href="/" class="btn btn-primary" data-toggle="tooltip" title="{{ __('home.button_back') }}"><i class="fa fa-home"></i> {{ __('home.button_back') }}</a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

@endsection