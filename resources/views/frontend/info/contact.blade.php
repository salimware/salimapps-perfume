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
              <li class="breadcrumb-item fw-bold">
                <a href="/">{{ __('page.text_home_page') }}</a>
              </li>
              <li class="breadcrumb-item fw-bold active" aria-current="page">
                {{ __('contact.text_frontend_title') }}
              </li>
            </ol>
          </nav>
          <a href="{{ route('contact') }}" class="text-white"><h1>{{ $title }}</h1></a>
        </div>
      </div>
    </section>

    <div class="row">
      <div class="col-lg-12 entries">
        <article class="entry entry-single">
          <h1 class="entry-title">
            <a href="{{ route('contact') }}">{{ $title }}</a>
          </h1>
          <div class="entry-content">
            <p class="text-muted mb-4">{{ __('contact.text_frontend_desc') }}</p>

            <div class="contact">
              <div class="row g-4">
                <div class="col-lg-5">
                  <div class="info-box mb-4">
                    <i class="bx bx-map"></i>
                    <h3>{{ __('contact.text_address') }}</h3>
                    <p>{{ $data['address'] ?: 'Alamat belum diatur' }}</p>
                  </div>

                  <div class="info-box mb-4">
                    <i class="bx bx-phone-call"></i>
                    <h3>{{ __('contact.text_phone') }}</h3>
                    <p>{{ $data['phone'] ?: '-' }}</p>
                  </div>

                  <div class="info-box mb-4">
                    <i class="bx bx-envelope"></i>
                    <h3>{{ __('contact.text_email') }}</h3>
                    <p>{{ $data['email'] ?: '-' }}</p>
                  </div>
                </div>

                <div class="col-lg-7">
                  <div class="php-email-form">
                    <div id="contact-alert" style="display: none;"></div>

                    <form id="form-contact" action="{{ route('contact.send') }}" method="POST">
                      @csrf
                      {{-- Honeypot anti-spam field --}}
                      <div style="display: none;">
                        <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                      </div>

                      <div class="row g-3">
                        <div class="col-md-6 form-group">
                          <label for="contact-name" class="form-label fw-semibold">{{ __('contact.entry_name') }} <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" name="name" id="contact-name" placeholder="{{ __('contact.entry_name') }}" required>
                          <div class="invalid-feedback" id="error-name"></div>
                        </div>

                        <div class="col-md-6 form-group">
                          <label for="contact-email" class="form-label fw-semibold">{{ __('contact.entry_email') }} <span class="text-danger">*</span></label>
                          <input type="email" class="form-control" name="email" id="contact-email" placeholder="name@example.com" required>
                          <div class="invalid-feedback" id="error-email"></div>
                        </div>

                        <div class="col-md-6 form-group">
                          <label for="contact-phone" class="form-label fw-semibold">{{ __('contact.entry_phone') }}</label>
                          <input type="text" class="form-control" name="phone" id="contact-phone" placeholder="08xxxxxxxxxx">
                          <div class="invalid-feedback" id="error-phone"></div>
                        </div>

                        <div class="col-md-6 form-group">
                          <label for="contact-subject" class="form-label fw-semibold">{{ __('contact.entry_subject') }} <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" name="subject" id="contact-subject" placeholder="{{ __('contact.entry_subject') }}" required>
                          <div class="invalid-feedback" id="error-subject"></div>
                        </div>

                        <div class="col-12 form-group">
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

                        <div class="col-12 text-center text-md-end mt-4">
                          <button type="submit" id="btn-submit-contact" class="btn btn-primary px-4 py-2 fw-semibold">
                            <i class="bi bi-send-fill me-1"></i> {{ __('contact.text_send_message') }}
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </article>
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
