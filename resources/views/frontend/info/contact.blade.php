@extends('main')

@section('title', $title)

@section('meta')
  {!! SEO::generate() !!}
@endsection

@section('content')

<section id="contact" class="contact py-5">
  <div class="container" data-aos="fade-up">

    <div class="section-title text-center mb-5">
      <h2>{{ __('contact.text_frontend_title') }}</h2>
      <p class="text-muted">{{ __('contact.text_frontend_desc') }}</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 h-100 p-4">
          <div class="d-flex align-items-start mb-4">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 48px; height: 48px; font-size: 20px;">
              <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div>
              <h5 class="fw-bold mb-1">{{ __('contact.text_address') }}</h5>
              <p class="text-muted mb-0">{{ $data['address'] ?: 'Alamat belum diatur' }}</p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-4">
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 48px; height: 48px; font-size: 20px;">
              <i class="bi bi-telephone-fill"></i>
            </div>
            <div>
              <h5 class="fw-bold mb-1">{{ __('contact.text_phone') }}</h5>
              <p class="text-muted mb-0">{{ $data['phone'] ?: '-' }}</p>
            </div>
          </div>

          <div class="d-flex align-items-start">
            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 48px; height: 48px; font-size: 20px;">
              <i class="bi bi-envelope-fill"></i>
            </div>
            <div>
              <h5 class="fw-bold mb-1">{{ __('contact.text_email') }}</h5>
              <p class="text-muted mb-0">{{ $data['email'] ?: '-' }}</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 p-4">
          <div id="contact-alert" style="display: none;"></div>

          <form id="form-contact" action="{{ route('contact.send') }}" method="POST">
            @csrf
            {{-- Honeypot anti-spam field --}}
            <div style="display: none;">
              <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label for="contact-name" class="form-label fw-semibold">{{ __('contact.entry_name') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="contact-name" placeholder="{{ __('contact.entry_name') }}" required>
                <div class="invalid-feedback" id="error-name"></div>
              </div>

              <div class="col-md-6">
                <label for="contact-email" class="form-label fw-semibold">{{ __('contact.entry_email') }} <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" id="contact-email" placeholder="name@example.com" required>
                <div class="invalid-feedback" id="error-email"></div>
              </div>

              <div class="col-md-6">
                <label for="contact-phone" class="form-label fw-semibold">{{ __('contact.entry_phone') }}</label>
                <input type="text" class="form-control" name="phone" id="contact-phone" placeholder="08xxxxxxxxxx">
                <div class="invalid-feedback" id="error-phone"></div>
              </div>

              <div class="col-md-6">
                <label for="contact-subject" class="form-label fw-semibold">{{ __('contact.entry_subject') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="subject" id="contact-subject" placeholder="{{ __('contact.entry_subject') }}" required>
                <div class="invalid-feedback" id="error-subject"></div>
              </div>

              <div class="col-12">
                <label for="contact-message" class="form-label fw-semibold">{{ __('contact.entry_message') }} <span class="text-danger">*</span></label>
                <textarea class="form-control" name="message" id="contact-message" rows="5" placeholder="{{ __('contact.entry_message') }}" required></textarea>
                <div class="invalid-feedback" id="error-message"></div>
              </div>

              @if(!empty($config_turnstile_status) && $config_turnstile_status == '1' && !empty($config_turnstile_site_key))
              <div class="col-12">
                <div class="cf-turnstile mb-2" data-sitekey="{{ $config_turnstile_site_key }}" data-theme="auto" id="cf-turnstile-widget"></div>
                <div class="text-danger small" id="error-cf-turnstile-response" style="display: none;"></div>
              </div>
              @endif

              <div class="col-12 text-end">
                <button type="submit" id="btn-submit-contact" class="btn btn-primary px-4 py-2 fw-semibold rounded-pill">
                  <i class="bi bi-send-fill me-1"></i> {{ __('contact.text_send_message') }}
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</section>

@endsection

@push('scripts')
@if(!empty($config_turnstile_status) && $config_turnstile_status == '1' && !empty($config_turnstile_site_key))
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
<script>
  $(document).ready(function() {
    $('#form-contact').on('submit', function(e) {
      e.preventDefault();
      var form = $(this);
      var btn = $('#btn-submit-contact');
      var originalBtnHtml = btn.html();

      // Reset errors
      $('.invalid-feedback').text('').hide();
      $('#error-cf-turnstile-response').text('').hide();
      $('.form-control').removeClass('is-invalid');
      $('#contact-alert').hide().html('');

      btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mengirim...');

      $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(response) {
          btn.prop('disabled', false).html(originalBtnHtml);
          if (response.status === 'success') {
            form[0].reset();
            if (typeof turnstile !== 'undefined') {
              turnstile.reset();
            }
            $('#contact-alert').html(`
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> ${response.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `).fadeIn();
          }
        },
        error: function(xhr) {
          btn.prop('disabled', false).html(originalBtnHtml);
          if (typeof turnstile !== 'undefined') {
            turnstile.reset();
          }
          if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            var errors = xhr.responseJSON.errors;
            $.each(errors, function(field, messages) {
              if (field === 'cf-turnstile-response') {
                $('#error-cf-turnstile-response').text(messages[0]).show();
              } else {
                var input = $('#contact-' + field);
                var feedback = $('#error-' + field);
                if (input.length) input.addClass('is-invalid');
                if (feedback.length) feedback.text(messages[0]).show();
              }
            });
          } else {
            $('#contact-alert').html(`
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> Terjadi kesalahan. Silakan coba beberapa saat lagi.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `).fadeIn();
          }
        }
      });
    });
  });
</script>
@endpush

