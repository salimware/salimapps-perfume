@if(!empty($config_announcement_status) && $config_announcement_status == '1' && !empty($config_announcement_text))
<div id="site-announcement-bar" class="py-2 px-3 position-relative" style="background-color: {{ $config_announcement_bg ?? '#0d6efd' }}; color: {{ $config_announcement_color ?? '#ffffff' }}; font-size: 14px; z-index: 1030; display: none;">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center flex-grow-1 justify-content-center text-center pe-3">
      <i class="bi bi-megaphone-fill me-2 d-none d-sm-inline-block"></i>
      <span>{{ $config_announcement_text }}</span>
      @if(!empty($config_announcement_link))
      <a href="{{ $config_announcement_link }}" class="btn btn-sm btn-light ms-3 px-3 py-0 fw-bold rounded-pill text-decoration-none shadow-sm" style="font-size: 12px; line-height: 24px;">
        {{ $config_announcement_link_text ?: __('config.entry_announcement_link_text') }} <i class="bi bi-arrow-right"></i>
      </a>
      @endif
    </div>
    <button type="button" class="btn btn-link p-0 text-reset text-decoration-none opacity-75 opacity-100-hover" id="btn-close-announcement" aria-label="Close" style="line-height: 1;">
      <i class="bi bi-x-lg font-14"></i>
    </button>
  </div>
</div>

<script>
  (function() {
    try {
      if (!sessionStorage.getItem('announcement_closed')) {
        var bar = document.getElementById('site-announcement-bar');
        if (bar) bar.style.display = 'block';
      }
    } catch (e) {
      var bar = document.getElementById('site-announcement-bar');
      if (bar) bar.style.display = 'block';
    }

    document.addEventListener('DOMContentLoaded', function() {
      var closeBtn = document.getElementById('btn-close-announcement');
      if (closeBtn) {
        closeBtn.addEventListener('click', function() {
          var bar = document.getElementById('site-announcement-bar');
          if (bar) bar.style.display = 'none';
          try {
            sessionStorage.setItem('announcement_closed', '1');
          } catch(e) {}
        });
      }
    });
  })();
</script>
@endif

