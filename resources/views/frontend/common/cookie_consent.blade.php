@if(!empty($config_cookie_consent_status) && $config_cookie_consent_status == '1')
<div id="cookie-consent-banner" class="position-fixed bottom-0 start-0 end-0 p-3" style="z-index: 9998; display: none;">
  <div class="container">
    <div class="card border-0 shadow-lg bg-dark text-white rounded-3">
      <div class="card-body p-3 p-md-4">
        <div class="row align-items-center g-3">
          <div class="col-lg-9 col-md-8">
            <div class="d-flex align-items-start">
              <i class="bi bi-cookie fs-2 text-warning me-3 flex-shrink-0"></i>
              <div>
                <p class="mb-1 text-light" style="font-size: 14px; line-height: 1.5;">
                  {{ $config_cookie_consent_text ?? 'Kami menggunakan cookie untuk memastikan Anda mendapatkan pengalaman terbaik di situs web kami.' }}
                </p>
                @if(!empty($config_cookie_consent_policy_url))
                <a href="{{ $config_cookie_consent_policy_url }}" class="text-info text-decoration-underline small" target="_blank">
                  {{ $config_cookie_consent_policy_text ?: 'Kebijakan Privasi' }} <i class="bi bi-box-arrow-up-right font-10"></i>
                </a>
                @endif
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 text-md-end text-center">
            <button type="button" id="btn-accept-cookie" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm">
              <i class="bi bi-check-circle-fill me-1"></i> {{ $config_cookie_consent_btn ?: 'Saya Setuju' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function() {
    try {
      if (localStorage.getItem('salimapps_cookie_consent') !== 'accepted') {
        var banner = document.getElementById('cookie-consent-banner');
        if (banner) banner.style.display = 'block';
      }
    } catch(e) {
      var banner = document.getElementById('cookie-consent-banner');
      if (banner) banner.style.display = 'block';
    }

    document.addEventListener('DOMContentLoaded', function() {
      var acceptBtn = document.getElementById('btn-accept-cookie');
      if (acceptBtn) {
        acceptBtn.addEventListener('click', function() {
          var banner = document.getElementById('cookie-consent-banner');
          if (banner) {
            banner.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            banner.style.opacity = '0';
            banner.style.transform = 'translateY(20px)';
            setTimeout(function() {
              banner.style.display = 'none';
            }, 400);
          }
          try {
            localStorage.setItem('salimapps_cookie_consent', 'accepted');
          } catch(e) {}
        });
      }
    });
  })();
</script>
@endif

