<div class="col-lg-4">
  <div class="sidebar">
    <h3 class="sidebar-title">{{ __('post.text_search_title') }}</h3>
    <div class="sidebar-item search-form">
      <div id="content">
        <input type="text" name="search" value="{{ request('query') }}" placeholder="{{ __('post.text_search') }}">
        <button type="button" id="button-search"><i class="bi bi-search"></i></button>
      </div>
    </div>
    <h3 class="sidebar-title">{{ __('post.text_recent_post') }}</h3>
    <div class="sidebar-item recent-posts">
      @php
      $placeholder = Storage::url('uploads/images/no-image.png');
      $recents = [];
      $recentPosts = App\Models\Post::orderBy('created_at', 'desc')->limit(10)->get();

      foreach ($recentPosts as $recent) {
        $image = !empty($recent['image']) ? Storage::url($recent['image']) : $placeholder;

        $recents[] = array(
          'title' => $recent->title,
          'url' => '/post/' . $recent->slug,
          'date'  => date('d-m-Y', strtotime($recent->created_at)),
          'image' => $image
        );
      }
      @endphp

      @foreach ($recents as $recent)
      <div class="post-item clearfix">
        <a href="{{ $recent['url'] }}">
          <img class="img-thumbnail" src="{{ $recent['image'] }}" alt="{{ $recent['title'] }}">
        </a>
        <h4><a href="{{ $recent['url'] }}">{{ $recent['title'] }}</a></h4>
        <time><i class="bi bi-clock"></i> {{ $recent['date'] }}</time>
      </div>
      <hr>
      @endforeach
      <div class="mt-2 text-end">
        <a href="{{ route('front.posts') }}" class="small text-decoration-none fw-semibold" style="color: #ff5821;">
          {{ __('post.text_view_all_posts') }} <i class="fa fa-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </div>
</div>

@push('scripts')

<script type="text/javascript">

  $('#button-search').bind('click', function() {
    let url = "{{ route('post.search') }}";

    let search = $('#content input[name="search"]').val();

    if (search) {
      url += '?query=' + encodeURIComponent(search);
    }

    window.location.href = url;
  });


  $('input[name=\'search\']').keypress(function(event){
    var keycode = (event.keyCode ? event.keyCode : event.which);
    if(keycode == '13'){
      $('#button-search').trigger('click');
    }
  });

</script>

@endpush