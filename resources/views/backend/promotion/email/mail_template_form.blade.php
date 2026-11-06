@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card">
      <div class="card-body">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            @foreach ($breadcrumbs as $breadcrumb)
            @if ($breadcrumb['href'] !== '')
            <li class="breadcrumb-item">
              <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
            </li>
            @else
            <li class="breadcrumb-item active">{{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}</li>
            @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ml-auto d-flex align-items-center gap-2">
              <button type="button" id="button-preview-top" class="btn btn-outline-info btn-sm">
                <i class="fa-solid fa-eye me-1"></i> {{ __('email.button_preview') }}
              </button>
              <button type="button" id="button-back" data-toggle="tooltip" title="{{ __('email.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i>" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-reply me-1"></i> {{ __('email.text_email_list') }}
              </button>
            </div>
          </div>

          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-template">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="row">
                {{-- KOLOM KIRI (7-8 col): Subjek & Konten Editor --}}
                <div class="col-lg-8 col-12 mb-3">
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-tag text-primary me-2"></i> {{ __('email.entry_template') }} <span class="text-danger">*</span>
                      </h6>
                    </div>
                    <div class="card-body">
                      <div class="form-group mb-0">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa-solid fa-heading font-16 text-muted"></i>
                          </div>
                          <input type="text" name="template_name" value="{{ $data['template_name'] }}" placeholder="contoh: Selamat Datang di SalimApps / Promo Spesial Akhir Pekan" id="input-name" class="form-control" autocomplete="off" required/>
                        </div>
                        <small class="text-muted mt-1 d-block">Nama templat ini juga akan menjadi Subjek email penerima secara default.</small>
                      </div>
                    </div>
                  </div>

                  {{-- Card Editor Konten dengan Bilah Pintasan Merge Tags --}}
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-file-pen text-success me-2"></i> {{ __('email.entry_content') }} <span class="text-danger">*</span>
                      </h6>
                    </div>
                    <div class="card-body p-3">
                      {{-- Bilah Pintasan Merge Tags --}}
                      <div class="mb-2 p-2 bg-light border rounded">
                        <div class="small fw-bold text-dark mb-1">
                          <i class="fa-solid fa-wand-magic-sparkles text-warning me-1"></i> {{ __('email.shortcodes_title') }}:
                        </div>
                        <div class="d-flex flex-wrap gap-1">
                          <button type="button" class="btn btn-xs btn-outline-primary btn-tag" data-tag="{customer_name}">
                            <i class="fa-solid fa-user me-1"></i> {customer_name}
                          </button>
                          <button type="button" class="btn btn-xs btn-outline-info btn-tag" data-tag="{email}">
                            <i class="fa-solid fa-envelope me-1"></i> {email}
                          </button>
                          <button type="button" class="btn btn-xs btn-outline-success btn-tag" data-tag="{app_name}">
                            <i class="fa-solid fa-building me-1"></i> {app_name}
                          </button>
                          <button type="button" class="btn btn-xs btn-outline-secondary btn-tag" data-tag="{date}">
                            <i class="fa-solid fa-calendar-day me-1"></i> {date}
                          </button>
                        </div>
                      </div>

                      {{-- Summernote Editor --}}
                      <div class="form-group mb-0">
                        <textarea class="summernote" name="content" data-toggle="summernote" data-lang="id-ID" id="input-content">{{ $data['content'] }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- KOLOM KANAN (4-5 col): Aksi & Panduan Merge Tags --}}
                <div class="col-lg-4 col-12 mb-3">
                  {{-- Card Aksi --}}
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-sliders text-info me-2"></i> Aksi
                      </h6>
                    </div>
                    <div class="card-body">
                      <div class="d-grid gap-2 mb-3">
                        <button id="button-save" data-toggle="tooltip" title="{{ __('email.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Menyimpan..." class="btn btn-primary fw-bold py-2" type="button">
                          <i class="fa fa-save me-1"></i> {{ __('email.button_save') }}
                        </button>
                        <button id="button-preview-modal" class="btn btn-outline-info" type="button">
                          <i class="fa-solid fa-eye me-1"></i> {{ __('email.button_preview') }}
                        </button>
                        <button id="button-cancel" data-toggle="tooltip" title="{{ __('email.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Memuat..." class="btn btn-outline-secondary" type="button">
                          <i class="fa fa-times me-1"></i> {{ __('email.button_cancel') }}
                        </button>
                      </div>
                    </div>
                  </div>

                  {{-- Card Panduan Variabel Dinamis --}}
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-circle-question text-warning me-2"></i> Panduan Variabel Surel
                      </h6>
                    </div>
                    <div class="card-body p-3">
                      <p class="small text-muted mb-2">
                        Gunakan tag variabel di bawah ini agar surel yang dikirim lebih personal dan relevan untuk setiap penerima:
                      </p>
                      <ul class="list-unstyled small mb-0">
                        <li class="mb-2 pb-2 border-bottom">
                          <code class="text-primary fw-bold">{customer_name}</code>
                          <div class="text-muted">Nama lengkap pelanggan penerima (contoh: <em>Budi Santoso</em>).</div>
                        </li>
                        <li class="mb-2 pb-2 border-bottom">
                          <code class="text-info fw-bold">{email}</code>
                          <div class="text-muted">Alamat email pelanggan tujuan (contoh: <em>budi@example.com</em>).</div>
                        </li>
                        <li class="mb-2 pb-2 border-bottom">
                          <code class="text-success fw-bold">{app_name}</code>
                          <div class="text-muted">Nama aplikasi atau perusahaan website (contoh: <em>{{ config('app.name', 'SalimApps') }}</em>).</div>
                        </li>
                        <li>
                          <code class="text-secondary fw-bold">{date}</code>
                          <div class="text-muted">Tanggal pengiriman saat siaran dijalankan (contoh: <em>{{ date('d M Y') }}</em>).</div>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Live Preview Email -->
<div class="modal fade" id="modal-preview-email" tabindex="-1" aria-labelledby="modalPreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-light py-2">
        <h6 class="modal-title fw-bold" id="modalPreviewLabel">
          <i class="fa-solid fa-envelope-open text-primary me-2"></i> {{ __('email.preview_modal_title') }}
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <!-- Mock Email Header -->
        <div class="card bg-light border mb-3">
          <div class="card-body p-3">
            <div class="mb-1 text-muted small">
              <strong>{{ __('email.preview_mock_subject') }}:</strong> <span id="preview-modal-subject" class="fw-bold text-dark">-</span>
            </div>
            <div class="mb-1 text-muted small">
              <strong>{{ __('email.preview_mock_sender') }}:</strong> {{ config('mail.from.name', 'SalimApps') }} &lt;{{ config('mail.from.address', 'noreply@salimapps.com') }}&gt;
            </div>
            <div class="text-muted small">
              <strong>{{ __('email.preview_mock_recipient') }}:</strong> Budi Santoso &lt;budisantoso@example.com&gt;
            </div>
          </div>
        </div>

        <!-- Rendered Email Body -->
        <div class="p-3 bg-white border rounded shadow-sm" id="preview-modal-body" style="min-height: 200px;">
        </div>
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote.min.css') }}" rel="stylesheet" />
<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote-lite.min.css') }}" rel="stylesheet" />
<style>
.btn-tag {
  font-size: 11px;
  padding: 2px 7px;
  border-radius: 4px;
}
</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/vendors/summernote/summernote-lite.min.js') }}"></script>
<script src="{{ asset('assets/vendors/summernote/salimwaresolution.js') }}"></script>

<script type="text/javascript">
$(document).ready(function() {
  const token = $('meta[name="csrf-token"]').attr('content');

  // Initialize Summernote
  $("#input-content").summernote({
    height: 340,
    focus: true,
    callbacks: {
      onImageUpload: function(files) {
        for (var i = 0; i < files.length; i++) {
          uploadTemplateImage(files[i]);
        }
      }
    }
  });

  function uploadTemplateImage(file) {
    var data = new FormData();
    data.append("image", file);
    data.append("_token", token);

    $.ajax({
      url: "{{ route('template.upload.image') }}",
      cache: false,
      contentType: false,
      processData: false,
      data: data,
      type: "POST",
      success: function(response) {
        if (response.status === 'success') {
          $('#input-content').summernote('insertImage', response.url);
        } else {
          Swal.fire({ icon: 'error', title: 'Upload Gagal', text: response.message });
        }
      },
      error: function() {
        Swal.fire({ icon: 'error', title: 'Upload Gagal', text: 'Gagal mengunggah gambar ke server.' });
      }
    });
  }

  // Insert Merge Tag at cursor position
  $('.btn-tag').on('click', function(e) {
    e.preventDefault();
    const tag = $(this).data('tag');
    $('#input-content').summernote('insertText', tag);
  });

  // Live Preview Modal
  $('#button-preview-modal, #button-preview-top').on('click', function() {
    const subject = $('#input-name').val() || '(Tanpa Subjek)';
    let rawContent = $('#input-content').summernote('code');

    // Replace merge tags with sample values
    const appName = "{{ config('app.name', 'SalimApps') }}";
    const today = "{{ date('d M Y') }}";
    let rendered = rawContent
      .replace(/{customer_name}/g, '<strong>Budi Santoso</strong>')
      .replace(/{email}/g, '<strong>budisantoso@example.com</strong>')
      .replace(/{app_name}/g, '<strong>' + appName + '</strong>')
      .replace(/{date}/g, today);

    $('#preview-modal-subject').text(subject);
    $('#preview-modal-body').html(rendered);

    const modalEl = document.getElementById('modal-preview-email');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  });
});

// In-place AJAX Save
$('#button-save').on('click', function() {
  var button = $(this);
  var last = button.html();

  $.ajax({
    url: '{{ route("template.save") }}',
    type: 'post',
    data: $('#form-template').serialize(),
    dataType: 'json',
    beforeSend: function() {
      button.html(button.attr("data-loading-text"));
      button.prop('disabled', true);
    },
    complete: function() {
      button.html(last);
      button.prop('disabled', false);
    },
    success: function(json) {
      $('#div-warning').remove();
      $('.alert-dismissible, .text-danger').remove();
      $('.form-group').removeClass('has-error');

      if (json['status'] == 'error') {
        if (json['message']) {
          $('#form-template').prepend(`
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
              <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          `);
        }

        for (i in json['error']) {
          var element = $('#input-' + i.replace('_', '-'));

          if ($(element).parent().hasClass('input-group-icon')) {
            $(element).parent().after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
          } else {
            $(element).after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
          }
        }

        $('.text-danger').parent().parent().addClass('has-error');
        $('#form-template').removeClass('has-error');
      } else {
        // Success in-place update
        if (json['primary_key']) {
          $('input[name="primary_key"]').val(json['primary_key']);
          var newUrl = "{{ route('template.edit') }}?primary_key=" + encodeURIComponent(json['primary_key']);
          window.history.replaceState({ path: newUrl }, '', newUrl);
        }

        $('.ibox-title').text("{{ __('email.text_edit') }}");

        Swal.fire({
          icon: "success",
          title: json['message'],
          showConfirmButton: false,
          timer: 1500
        });
      }
    },
    error: function(xhr) {
      $('#div-warning').remove();
      $('#form-template').prepend(`
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + (xhr.responseJSON?.message || xhr.responseText) + `</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      `);
    }
  });
});

$('#button-back, #button-cancel').on('click', function(event) {
  var button = $(this);
  var last = button.html();

  button.html(button.attr("data-loading-text"));
  button.prop('disabled', true);

  setTimeout(function () { 
    location = "{{ route('email') }}";
    button.html(last);
    button.prop('disabled', false);
  }, 200);
});
</script>
@endpush
