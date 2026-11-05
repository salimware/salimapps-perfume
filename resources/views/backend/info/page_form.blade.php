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
            <li class="breadcrumb-item">{{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}</li>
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
              <button type="button" id="button-preview-head" data-toggle="tooltip" data-bs-toggle="tooltip" title="{{ __('page.tooltip_preview') }}" class="btn btn-outline-info">
                <i class="fa-solid fa-eye me-1"></i> {{ __('page.button_preview') }}
              </button>
              <button type="button" id="button-back" data-toggle="tooltip" data-bs-toggle="tooltip" title="{{ __('page.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-reply"></i></button>
            </div>
          </div>
          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-page">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="row">
                {{-- KOLOM KIRI (60%): Title, Slug, Content --}}
                <div class="col-lg-7 col-12 col-page-main">
                  {{-- Card Judul & Slug --}}
                  <div class="card mb-3 border shadow-sm">
                    <div class="card-body">
                      {{-- Title --}}
                      <div class="form-group mb-3">
                        <label class="control-label mb-2 fw-bold font-14" for="input-title">{{ __('page.entry_title') }} <span class="text-danger">*</span></label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-tag font-16"></i>
                          </div>
                          <input type="text" name="title" value="{{ $data['title'] }}" placeholder="{{ __('page.entry_title') }}" id="input-title" class="form-control form-control-lg fw-bold" autocomplete="off"/>
                        </div>
                      </div>

                      {{-- Slug / URL --}}
                      <div class="form-group mb-0">
                        <label class="control-label mb-1 fw-bold small" for="input-slug">
                          {{ __('page.entry_slug') }}
                          <small class="text-muted fw-normal ms-1">({{ __('page.help_slug') }})</small>
                        </label>
                        <div class="input-group input-group-sm">
                          <span class="input-group-text bg-light text-muted small">{{ url('/page') }}/</span>
                          <input type="text" name="slug" value="{{ $data['slug'] ?? '' }}" placeholder="judul-halaman" id="input-slug" class="form-control" autocomplete="off"/>
                          <button type="button" class="btn btn-outline-secondary" id="button-generate-slug" title="{{ __('page.button_generate_slug') }}">
                            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> {{ __('page.button_generate_slug') }}
                          </button>
                        </div>
                        <div class="form-text text-muted small mt-1">
                          <i class="fa-solid fa-link me-1 text-info"></i> {{ __('page.preview_url') }}: 
                          <a id="slug-preview-link" href="{{ url('/page') }}/{{ $data['slug'] ?: 'judul-halaman' }}" target="_blank" class="text-primary fw-semibold text-decoration-underline" title="{{ __('page.tooltip_preview') }}">
                            <span id="slug-preview">{{ url('/page') }}/{{ $data['slug'] ?: 'judul-halaman' }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square font-11 ms-1"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>

                  {{-- Card Konten Editor Summernote --}}
                  <div class="card mb-3 border shadow-sm">
                    <div class="card-body p-3">
                      <div class="form-group mb-0">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                          <label class="control-label mb-0 fw-bold font-14" for="input-content">{{ __('page.entry_content') }}</label>
                          <div id="reading-time-indicator" class="badge bg-light text-dark border px-2 py-1">
                            <i class="fa-solid fa-clock text-primary me-1"></i> <span id="reading-time-text">0 {{ __('page.text_reading_time') }}</span> 
                            <span class="text-muted ms-1">(<span id="word-count-text">0</span> {{ __('page.text_words') }})</span>
                          </div>
                        </div>
                        <textarea class="summernote" name="content" data-toggle="summernote" data-lang="id-ID" id="input-content">{{ $data['content'] }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- KOLOM KANAN (40%): Sidebar Kontrol & Metadata --}}
                <div class="col-lg-5 col-12 col-page-sidebar">
                  {{-- Card Aksi & Status --}}
                  <div class="card mb-3 border shadow-sm">
                    <div class="card-header card-section-header py-2 d-flex justify-content-between align-items-center">
                      <span><i class="fa-solid fa-floppy-disk me-1 text-primary"></i> Aksi &amp; Status</span>
                    </div>
                    <div class="card-body">
                      <div class="d-grid gap-2 mb-3">
                        <button id="button-save" data-toggle="tooltip" data-bs-toggle="tooltip" title="{{ __('page.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-primary fw-bold py-2" type="button">
                          <i class="fa fa-save me-1"></i> {{ __('page.button_save') }}
                        </button>
                        <button id="button-preview" data-toggle="tooltip" data-bs-toggle="tooltip" title="{{ __('page.tooltip_preview') }}" class="btn btn-outline-info fw-bold py-2" type="button">
                          <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> {{ __('page.button_preview') }}
                        </button>
                        <button id="button-cancel" data-toggle="tooltip" data-bs-toggle="tooltip" title="{{ __('page.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-outline-danger" type="button">
                          <i class="fa fa-times me-1"></i> {{ __('page.button_cancel') }}
                        </button>
                      </div>
                      <hr class="my-2">
                      <div class="form-group mb-2">
                        <label class="control-label mb-1 fw-bold small" for="input-status">{{ __('page.column_status') }}</label>
                        <select name="status" id="input-status" class="form-select form-select-sm">
                          <option value="1" {{ ($data['status'] ?? 1) == 1 ? 'selected' : '' }}>{{ __('page.text_published') }}</option>
                          <option value="2" {{ ($data['status'] ?? 1) == 2 ? 'selected' : '' }}>{{ __('page.text_draft') }}</option>
                        </select>
                      </div>
                      <div class="form-group mb-0">
                        <label class="control-label mb-1 fw-bold small" for="input-category">{{ __('page.entry_category') }}</label>
                        <select name="category_id" id="input-category" class="form-select form-select-sm">
                          <option value="1" {{ ($data['is_page'] ?? 1) == 1 ? 'selected' : '' }}>{{ __('page.text_page') }}</option>
                          <option value="2" {{ ($data['is_page'] ?? 1) == 2 ? 'selected' : '' }}>{{ __('page.text_application') }}</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  {{-- Card Gambar Sampul --}}
                  <div class="card mb-3 border shadow-sm">
                    <div class="card-header card-section-header py-2">
                      <span><i class="fa-solid fa-image me-1 text-success"></i> {{ __('page.entry_image') }}</span>
                    </div>
                    <div class="card-body text-center">
                      <a href="javascript:void(0);" id="thumb-image" data-bs-toggle="image" title="Klik untuk pilih gambar dari File Manager">
                        <img src="{{ $data['thumb'] }}" class="img-fluid img-thumbnail" style="max-height: 200px; width: 100%; object-fit: cover; border-radius: 6px; cursor: pointer;" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" />
                      </a>
                      <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
                      <small class="text-muted d-block mt-2"><i class="fa-solid fa-circle-info me-1"></i> Klik thumbnail untuk memilih dari File Manager</small>
                    </div>
                  </div>

                  {{-- Card Optimasi Mesin Pencari (SEO) --}}
                  <div class="card mb-3 border border-info shadow-sm">
                    <div class="card-header bg-light py-2 d-flex align-items-center">
                      <i class="fa fa-search text-info me-2"></i>
                      <span class="fw-bold">{{ __('page.tab_seo') }}</span>
                    </div>
                    <div class="card-body">
                      <div class="form-group mb-3">
                        <label class="control-label mb-1 small fw-bold" for="input-meta-title">{{ __('page.entry_meta_title') }}</label>
                        <input type="text" name="meta_title" value="{{ $data['meta_title'] }}" placeholder="{{ __('page.entry_meta_title') }}" id="input-meta-title" class="form-control form-control-sm"/>
                        <small class="text-muted font-11">{{ __('page.help_meta_title') }}</small>
                      </div>

                      <div class="form-group mb-3">
                        <label class="control-label mb-1 small fw-bold" for="input-meta-desc">{{ __('page.entry_meta_desc') }}</label>
                        <textarea name="meta_description" rows="3" placeholder="{{ __('page.entry_meta_desc') }}" id="input-meta-desc" class="form-control form-control-sm">{{ $data['meta_description'] }}</textarea>
                        <small class="text-muted font-11">{{ __('page.help_meta_desc') }}</small>
                      </div>

                      <div class="form-group mb-3">
                        <label class="control-label mb-1 small fw-bold" for="input-meta-keywords">{{ __('page.entry_meta_keywords') }}</label>
                        <input type="text" name="meta_keywords" value="{{ $data['meta_keywords'] }}" placeholder="cms, starterkit, laravel" id="input-meta-keywords" class="form-control form-control-sm"/>
                        <small class="text-muted font-11">{{ __('page.help_meta_keywords') }}</small>
                      </div>

                      <div class="form-group mb-0">
                        <label class="control-label mb-1 small fw-bold" for="input-og-image">{{ __('page.entry_og_image') }}</label>
                        <div class="text-center">
                          <a href="javascript:void(0);" id="thumb-og-image" data-bs-toggle="image" title="Klik untuk pilih gambar">
                            <img src="{{ $data['thumb_og'] }}" class="img-fluid img-thumbnail" style="max-height: 120px; object-fit: cover;" alt="OG Image" title="OG Image" data-placeholder="{{ $data['placeholder'] }}" />
                          </a>
                          <input type="hidden" name="og_image" value="{{ $data['og_image'] }}" id="input-og-image"/>
                        </div>
                      </div>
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
@endsection

@push('styles')

<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote.min.css') }}" rel="stylesheet" />
<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote-lite.min.css') }}" rel="stylesheet" />

<style>
  @media (min-width: 992px) {
    .col-page-main {
      flex: 0 0 60% !important;
      max-width: 60% !important;
    }
    .col-page-sidebar {
      flex: 0 0 40% !important;
      max-width: 40% !important;
    }
  }
  .card-section-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #495057;
  }
  /* Summernote Toolbar Dropdown Caret Styling */
  .note-editor .note-toolbar .dropdown-toggle::after {
    display: inline-block !important;
    content: "" !important;
    vertical-align: 0.15em !important;
    border-top: 4px solid #495057 !important;
    border-right: 3.5px solid transparent !important;
    border-bottom: 0 !important;
    border-left: 3.5px solid transparent !important;
    margin-left: 4px !important;
  }
  /* Summernote More Color Split Button in Toolbar */
  .note-editor .note-toolbar .note-color.note-btn-group {
    display: inline-flex !important;
    vertical-align: middle !important;
    margin-right: 8px !important;
  }
  .note-editor .note-toolbar .note-color .note-current-color-button {
    padding: 4px 7px !important;
    border-top-right-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
    border-right: 0 !important;
  }
  .note-editor .note-toolbar .note-color .dropdown-toggle {
    width: 20px !important;
    min-width: 20px !important;
    padding: 4px 2px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-top-left-radius: 0 !important;
    border-bottom-left-radius: 0 !important;
    margin-left: -1px !important;
  }
  .note-editor .note-toolbar .note-color .dropdown-toggle::after {
    margin-left: 0 !important;
  }
  .note-editor .note-toolbar .note-color .dropdown-toggle:hover,
  .note-editor .note-toolbar .note-color.open .dropdown-toggle {
    background-color: #e9ecef !important;
  }
  /* Summernote Color Palette: Side-by-Side Left (Background) & Right (Text) */
  .note-color .note-dropdown-menu,
  .note-editor .note-toolbar .note-color .note-dropdown-menu,
  .note-popover .popover-content .note-color .note-dropdown-menu {
    min-width: 350px !important;
    width: max-content !important;
    box-sizing: content-box !important;
    white-space: nowrap !important;
    padding: 10px !important;
  }
  .note-color.open .note-dropdown-menu,
  .note-btn-group.open > .note-dropdown-menu,
  .note-color .note-dropdown-menu.show,
  .note-editor .note-toolbar .note-color.open .note-dropdown-menu {
    display: flex !important;
    flex-direction: row !important;
    align-items: flex-start !important;
    gap: 12px !important;
  }
  .note-color .note-dropdown-menu .note-palette,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette {
    display: inline-block !important;
    vertical-align: top !important;
    width: 160px !important;
    margin: 0 !important;
    white-space: normal !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-palette-title,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-palette-title {
    font-size: 12px !important;
    font-weight: 600 !important;
    margin: 2px 0 6px 0 !important;
    text-align: center !important;
    border-bottom: 1px solid #eee !important;
    padding-bottom: 4px !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-color-reset,
  .note-color .note-dropdown-menu .note-palette .note-color-select,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-color-reset,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-color-select {
    width: 100% !important;
    margin: 4px 0 !important;
    padding: 4px 8px !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    color: #495057 !important;
    background-color: #f8f9fa !important;
    border: 1px solid #ced4da !important;
    border-radius: 4px !important;
    box-sizing: border-box !important;
    text-align: center !important;
    cursor: pointer !important;
    transition: all 0.15s ease-in-out !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-color-reset:hover,
  .note-color .note-dropdown-menu .note-palette .note-color-select:hover,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-color-reset:hover,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-color-select:hover {
    background-color: #e2e6ea !important;
    border-color: #adb5bd !important;
    color: #212529 !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-holder-custom,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-holder-custom {
    margin-top: 4px !important;
    border: 1px solid #ced4da !important;
    border-radius: 4px !important;
    overflow: hidden !important;
    display: flex !important;
    width: 160px !important;
    box-sizing: border-box !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-holder-custom .note-color-btn,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-holder-custom .note-color-btn {
    border: 0 !important;
    border-right: 1px solid #eee !important;
    width: 20px !important;
    height: 20px !important;
    box-sizing: border-box !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-holder-custom .note-color-btn:last-child,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-holder-custom .note-color-btn:last-child {
    border-right: 0 !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-color-row,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-color-row {
    height: 20px !important;
    display: flex !important;
  }
  .note-color .note-dropdown-menu .note-palette .note-color-btn,
  .note-editor .note-toolbar .note-color .note-dropdown-menu .note-palette .note-color-btn {
    width: 20px !important;
    height: 20px !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-sizing: border-box !important;
  }
</style>

@endpush

@push('scripts')

<script src="{{ asset('assets/vendors/summernote/summernote-lite.min.js') }}"></script>
<script src="{{ asset('assets/vendors/summernote/salimwaresolution.js') }}"></script>

<script type="text/javascript">

  function slugify(text) {
    return text.toString().toLowerCase().trim()
      .replace(/\s+/g, '-')           // Replace spaces with -
      .replace(/[^\w\-]+/g, '')       // Remove all non-word chars
      .replace(/\-\-+/g, '-')         // Replace multiple - with single -
      .replace(/^-+/, '')             // Trim - from start of text
      .replace(/-+$/, '');            // Trim - from end of text
  }

  function updateSlugPreview() {
    var raw = $('#input-slug').val();
    var slugVal = slugify(raw);
    var baseUrl = "{{ url('/page') }}/";
    var finalUrl = baseUrl + (slugVal || 'judul-halaman');
    $('#slug-preview').text(finalUrl);
    $('#slug-preview-link').attr('href', finalUrl);
  }

  function updateReadingTime() {
    var rawText = '';
    try {
      if ($('#input-content').summernote) {
        rawText = $('<div>').html($('#input-content').summernote('code')).text().trim();
      } else {
        rawText = $('<div>').html($('#input-content').val()).text().trim();
      }
    } catch (e) {
      rawText = $('<div>').html($('#input-content').val()).text().trim();
    }
    
    var words = rawText ? rawText.split(/\s+/).filter(Boolean).length : 0;
    var minutes = Math.max(1, Math.ceil(words / 200));
    
    $('#word-count-text').text(words);
    if (words === 0) {
      $('#reading-time-text').text('0 {{ __("page.text_reading_time") }}');
    } else {
      $('#reading-time-text').text('~' + minutes + ' {{ __("page.text_reading_time") }}');
    }
  }

  $(document).ready(function() {
    $("#input-content").summernote({
      height: 320,
      focus: false,
      callbacks: {
        onImageUpload: function(files) {
          for (var i = 0; i < files.length; i++) {
            uploadPageImage(files[i]);
          }
        },
        onChange: function(contents, $editable) {
          updateReadingTime();
        },
        onKeyup: function(e) {
          updateReadingTime();
        }
      }
    });

    function uploadPageImage(file) {
      var data = new FormData();
      data.append("image", file);
      data.append("_token", "{{ csrf_token() }}");

      $.ajax({
        url: "{{ route('pages.upload.image') }}",
        type: "POST",
        data: data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(response) {
          if (response.status === 'success') {
            $('#input-content').summernote('insertImage', response.url);
            updateReadingTime();
          }
        },
        error: function(xhr) {
          Swal.fire({
            icon: 'error',
            title: 'Upload Gagal',
            text: 'Gagal mengunggah gambar. Pastikan format valid (jpg, png, webp) dan ukuran maks 5MB.'
          });
        }
      });
    }

    $('.dropdown-toggle').dropdown();
    $('span.note-icon-caret').remove();

    // Initial triggers
    updateSlugPreview();
    updateReadingTime();

    // Auto-slug sync for new pages
    var slugManuallyChanged = $('#input-slug').val().trim() !== '';
    $('#input-slug').on('input', function() {
      slugManuallyChanged = true;
      updateSlugPreview();
    });

    $('#button-generate-slug').on('click', function() {
      var title = $('#input-title').val();
      if (title) {
        var slug = slugify(title);
        $('#input-slug').val(slug);
        updateSlugPreview();
      }
    });

    $('#input-title').on('input', function() {
      if (!slugManuallyChanged && $('input[name="primary_key"]').val() === '') {
        var slug = slugify($(this).val());
        $('#input-slug').val(slug);
        updateSlugPreview();
      }
    });
  });

  function executePageSave(callback) {
    var button = $('#button-save');
    var last = button.html();

    if ($('#input-content').summernote) {
      $('#input-content').val($('#input-content').summernote('code'));
    }

    $.ajax({
      url: '{{ route("pages.save") }}',
      type: 'post',
      data: $('#form-page').serialize(),
      dataType: 'json',
      beforeSend: function() {
        button.html(button.attr("data-loading-text"));
        button.prop('disabled', true);
        $('#button-preview, #button-preview-head').prop('disabled', true);
      },
      complete: function() {
        button.html(last);
        button.prop('disabled', false);
        $('#button-preview, #button-preview-head').prop('disabled', false);
      },
      success: function(json) {
        $('#div-warning').remove();
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json['status'] == 'error') {
          if (json['message']) {
            $('#form-page').prepend(`
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else if (element.next().hasClass('note-editor')) {
              $(element).next().addClass('is-invalid');
              $(element).next().find('.note-editing-area').addClass('form-control is-invalid');
              $(element).next().after('<div class="invalid-feedback">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-page').removeClass('has-error');

          if (typeof callback === 'function') {
            callback(false, json);
          }
        } else {
          if (json['primary_key']) {
            $('input[name="primary_key"]').val(json['primary_key']);
            var newUrl = "{{ route('pages.edit') }}?primary_key=" + encodeURIComponent(json['primary_key']);
            window.history.replaceState({ path: newUrl }, '', newUrl);
          }
          if (json['slug']) {
            $('#input-slug').val(json['slug']);
            updateSlugPreview();
          }

          $('.ibox-title').text("{{ __('page.text_edit') }}");

          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          });

          if (typeof callback === 'function') {
            callback(true, json);
          }
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-page').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>
          Warning!</strong>` + thrownError + `</div>`);

        if (typeof callback === 'function') {
          callback(false, null);
        }
      }
    });
  }

  function openPagePreview() {
    var title = $('#input-title').val().trim();
    var rawSlug = $('#input-slug').val().trim();
    var slugVal = slugify(rawSlug) || slugify(title);

    if (!title && !slugVal) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: "{{ __('page.error_title') }}"
      });
      $('#input-title').focus();
      return;
    }

    var previewWin = window.open('about:blank', '_blank');

    executePageSave(function(success, json) {
      if (success) {
        var finalSlug = (json && json.slug) ? json.slug : slugVal;
        var previewUrl = "{{ url('/page') }}/" + encodeURIComponent(finalSlug);
        if (previewWin && !previewWin.closed) {
          previewWin.location.href = previewUrl;
        } else {
          window.open(previewUrl, '_blank');
        }
      } else {
        if (previewWin && !previewWin.closed) {
          previewWin.close();
        }
      }
    });
  }

  $('#button-save').on('click', function() {
    executePageSave();
  });

  $('#button-preview, #button-preview-head').on('click', function(e) {
    e.preventDefault();
    openPagePreview();
  });

  $('#slug-preview-link').on('click', function(e) {
    var primaryKey = $('input[name="primary_key"]').val();
    if (!primaryKey) {
      e.preventDefault();
      openPagePreview();
    }
  });

  $('#button-back, #button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('pages') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

</script>

@endpush
