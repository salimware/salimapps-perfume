@php
  $count = !empty($data['post_count']) ? (int) $data['post_count'] : 3;
  $posts = \App\Models\Post::where('status', '1')->orderBy('created_at', 'desc')->take($count)->get();
  $placeholder = \Illuminate\Support\Facades\Storage::url('uploads/images/no-image.png');
@endphp
<section class="section-latest-posts py-5">
  <div class="container py-3">
    <div class="section-title text-center mb-5">
      <h2 class="fw-bold mb-2">{{ $section->section_name }}</h2>
      @if(!empty($data['subtitle']))
      <p class="text-muted lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>

    @if($posts->isNotEmpty())
    <div class="row g-4">
      @foreach($posts as $post)
      @php
        $image = !empty($post->image) && \Illuminate\Support\Facades\Storage::disk('public')->exists($post->image) 
          ? \Illuminate\Support\Facades\Storage::url($post->image) 
          : $placeholder;
        $rawContent = html_entity_decode(strip_tags($post->content ?? ''));
        $cleanContent = trim(preg_replace('/\s+/', ' ', $rawContent));
        $excerpt = \Illuminate\Support\Str::words($cleanContent, 20, '...');
      @endphp
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
          <a href="{{ '/post/' . $post->slug }}">
            <img src="{{ $image }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
          </a>
          <div class="card-body d-flex flex-column p-4">
            <div class="small text-muted mb-2">
              <i class="fa fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($post->created_at)) }}
            </div>
            <h5 class="card-title fw-bold mb-2">
              <a href="{{ '/post/' . $post->slug }}" class="text-dark text-decoration-none">
                {{ Str::limit($post->title, 60) }}
              </a>
            </h5>
            @if(!empty($excerpt))
            <p class="card-text text-muted mb-4" style="font-size: 14px; line-height: 1.6;">
              {{ $excerpt }}
            </p>
            @endif
            <div class="mt-auto pt-2 border-top">
              <a href="{{ '/post/' . $post->slug }}" class="fw-semibold text-primary text-decoration-none d-inline-flex align-items-center">
                Baca Selengkapnya <i class="fa fa-arrow-right ms-1" style="font-size: 13px;"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="text-center text-muted py-4">
      <p>Belum ada artikel yang dipublikasikan.</p>
    </div>
    @endif
  </div>
</section>

