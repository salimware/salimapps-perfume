@php
  $count = !empty($data['post_count']) ? (int) $data['post_count'] : 3;
  $posts = \App\Models\Post::where('status', '1')->orderBy('created_at', 'desc')->take($count)->get();
  $placeholder = \Illuminate\Support\Facades\Storage::url('uploads/images/no-image.png');
@endphp
<section class="section-latest-posts">
  <div class="container">
    <div class="section-title text-center mb-5" data-aos="fade-up">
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

    @if($posts->isNotEmpty())
    <div class="row g-4">
      @foreach($posts as $index => $post)
      @php
        $image = !empty($post->image) && \Illuminate\Support\Facades\Storage::disk('public')->exists($post->image) 
          ? \Illuminate\Support\Facades\Storage::url($post->image) 
          : $placeholder;
        $rawContent = html_entity_decode(strip_tags($post->content ?? ''));
        $cleanContent = trim(preg_replace('/\s+/', ' ', $rawContent));
        $excerpt = !empty($post->excerpt) ? $post->excerpt : \Illuminate\Support\Str::words($cleanContent, 20, '...');
      @endphp
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
        <div class="post-card">
          <div class="post-thumb-wrapper">
            <a href="{{ '/post/' . $post->slug }}">
              <img src="{{ $image }}" class="post-thumb" alt="{{ $post->title }}" loading="lazy" decoding="async" onerror="this.onerror=null; this.src='{{ $placeholder }}';">
            </a>
            <div class="post-date-badge">
              <i class="fa fa-calendar-alt"></i> {{ date('d M Y', strtotime($post->created_at)) }}
            </div>
          </div>
          <div class="post-body">
            <h5 class="post-title">
              <a href="{{ '/post/' . $post->slug }}">
                {{ Str::limit($post->title, 60) }}
              </a>
            </h5>
            @if(!empty($excerpt))
            <p class="post-excerpt">
              {{ $excerpt }}
            </p>
            @endif
            <div class="post-footer">
              <a href="{{ '/post/' . $post->slug }}" class="read-more-link">
                <span>Baca Selengkapnya</span>
                <i class="fa fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
      <a href="{{ route('front.posts') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill fw-bold d-inline-flex align-items-center gap-2 btn-all-posts">
        <span>{{ __('post.text_view_all_posts') }}</span>
        <i class="fa fa-arrow-right"></i>
      </a>
    </div>
    @else
    <div class="text-center text-muted py-5" data-aos="fade-up">
      <i class="fa fa-newspaper fa-3x mb-3 text-secondary opacity-50"></i>
      <p class="mb-0">Belum ada artikel yang dipublikasikan.</p>
    </div>
    @endif
  </div>
</section>
