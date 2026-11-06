@extends('backend.common.main')

@section('title', $title)

@push('styles')
<link href="{{ asset('assets/vendors/summernote/summernote-lite.min.css') }}" rel="stylesheet" />
<style>
  .card-section-header {
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    font-weight: 600;
    font-size: 13px;
  }
  .serp-preview-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 14px;
    font-family: Arial, sans-serif;
  }
  .serp-url {
    color: #202124;
    font-size: 12px;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .serp-title {
    color: #1a0dab;
    font-size: 16px;
    line-height: 1.3;
    font-weight: 400;
    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
  }
  .serp-title:hover {
    text-decoration: underline;
  }
  .serp-desc {
    color: #4d5156;
    font-size: 13px;
    line-height: 1.4;
    margin-top: 3px;
    word-wrap: break-word;
  }
  .cover-preview-wrapper {
    position: relative;
    border: 2px dashed #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .cover-preview-wrapper:hover {
    border-color: #3b82f6;
    background: #eff6ff;
  }
  .cover-preview-img {
    max-height: 220px;
    width: 100%;
    object-fit: cover;
    border-radius: 8px;
    display: block;
  }

  /* Summernote custom styling */
  .note-editor.note-frame {
    border: 1px solid #e2e8f0 !important;
    border-radius: 8px !important;
    overflow: hidden;
  }
  .note-editor .note-toolbar {
    background: #f8fafc !important;
    border-bottom: 1px solid #e2e8f0 !important;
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
  .note-color .note-dropdown-menu .note-palette .note-color-select {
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
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  {{-- Executive Page Heading --}}
  <div class="page-heading">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-3">
      <div>
        <h1 class="page-title mb-1 fw-bold text-dark font-22">
          <i class="fa-solid fa-file-pen text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          {{ $subtitle }} &bull; Editor Konten &amp; Optimasi Publikasi Artikel Blog
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <button type="button" id="button-preview-head" data-bs-toggle="tooltip" title="{{ __('post.tooltip_preview') }}" class="btn btn-outline-info btn-sm">
          <i class="fa-solid fa-eye me-1"></i> {{ __('post.button_preview') }}
        </button>
        <button type="button" id="button-header-save" class="btn btn-primary btn-sm" onclick="$('#button-save').trigger('click');">
          <i class="fa fa-save me-1"></i> {{ __('post.button_save') }}
        </button>
        <button type="button" id="button-back" data-bs-toggle="tooltip" title="{{ __('post.button_cancel') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-reply me-1"></i> {{ __('post.button_cancel') }}
        </button>
      </div>
    </div>

    {{-- Breadcrumb Navigation --}}
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body py-2 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            @foreach ($breadcrumbs as $breadcrumb)
              @if ($breadcrumb['href'] !== '')
                <li class="breadcrumb-item">
                  <a href="{{ $breadcrumb['href'] }}" class="text-decoration-none">
                    <i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}
                  </a>
                </li>
              @else
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
                  {{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}
                </li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <form action="#" method="post" enctype="multipart/form-data" id="form-post">
      @csrf
      <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

      <div class="row g-3">
        {{-- KOLOM KIRI (65%): Title, Slug, Content, Custom Excerpt --}}
        <div class="col-lg-7 col-12 col-post-main">
          {{-- Card Judul & Slug --}}
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body p-3 p-md-4">
              {{-- Title --}}
              <div class="form-group mb-3">
                <label class="control-label mb-2 fw-bold text-dark font-14" for="input-title">
                  {{ __('post.entry_title') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i class="fa fa-tag"></i></span>
                  <input type="text" name="title" value="{{ $data['title'] }}" placeholder="{{ __('post.entry_title') }}" id="input-title" class="form-control form-control-lg fw-bold" autocomplete="off"/>
                </div>
              </div>

              {{-- Slug / URL --}}
              <div class="form-group mb-0">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="control-label fw-bold small text-dark mb-0" for="input-slug">
                    {{ __('post.entry_slug') }}
                    <small class="text-muted fw-normal ms-1">({{ __('post.help_slug') }})</small>
                  </label>
                  <button type="button" class="btn btn-link text-decoration-none p-0 small text-primary" id="button-generate-slug" title="{{ __('post.button_generate_slug') }}">
                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> {{ __('post.button_generate_slug') }}
                  </button>
                </div>
                <div class="input-group input-group-sm">
                  <span class="input-group-text bg-light text-muted small">{{ url('/post') }}/</span>
                  <input type="text" name="slug" value="{{ $data['slug'] ?? '' }}" placeholder="judul-artikel" id="input-slug" class="form-control" autocomplete="off"/>
                </div>
                <div class="form-text text-muted small mt-1">
                  <i class="fa-solid fa-link me-1 text-info"></i> {{ __('post.preview_url') }}: 
                  <a id="slug-preview-link" href="{{ url('/post') }}/{{ $data['slug'] ?: 'judul-artikel' }}" target="_blank" class="text-primary fw-semibold text-decoration-underline" title="{{ __('post.tooltip_preview') }}">
                    <span id="slug-preview">{{ url('/post') }}/{{ $data['slug'] ?: 'judul-artikel' }}</span>
                    <i class="fa-solid fa-arrow-up-right-from-square font-11 ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

          {{-- Card Konten Editor Summernote --}}
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body p-3 p-md-4">
              <div class="form-group mb-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="control-label mb-0 fw-bold font-14 text-dark" for="input-content">
                    {{ __('post.entry_content') }}
                  </label>
                  <div id="reading-time-indicator" class="badge bg-light text-dark border px-2 py-1">
                    <i class="fa-solid fa-clock text-primary me-1"></i> <span id="reading-time-text">0 {{ __('post.text_reading_time') }}</span> 
                    <span class="text-muted ms-1">(<span id="word-count-text">0</span> {{ __('post.text_words') }})</span>
                  </div>
                </div>
                <textarea class="summernote" name="content" data-toggle="summernote" data-lang="id-ID" id="input-content">{{ $data['content'] }}</textarea>
              </div>
            </div>
          </div>

          {{-- Card Custom Excerpt --}}
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body p-3 p-md-4">
              <div class="form-group mb-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="control-label mb-0 fw-bold font-14 text-dark" for="input-excerpt">
                    {{ __('post.entry_excerpt') }}
                    <small class="text-muted fw-normal ms-1">({{ __('post.help_excerpt') }})</small>
                  </label>
                  <small class="text-muted"><span id="excerpt-count">0</span> / 200 karakter</small>
                </div>
                <textarea name="excerpt" id="input-excerpt" rows="3" maxlength="300" class="form-control" placeholder="{{ __('post.placeholder_excerpt') }}">{{ $data['excerpt'] ?? '' }}</textarea>
              </div>
            </div>
          </div>
        </div>

        {{-- KOLOM KANAN (35%): Sidebar Info & SEO --}}
        <div class="col-lg-5 col-12 col-post-sidebar">
          {{-- Card Aksi & Status --}}
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-header card-section-header py-2 px-3 d-flex justify-content-between align-items-center">
              <span><i class="fa-solid fa-floppy-disk me-1 text-primary"></i> Aksi &amp; Publikasi</span>
            </div>
            <div class="card-body p-3">
              <div class="d-grid gap-2 mb-3">
                <button id="button-save" data-bs-toggle="tooltip" title="{{ __('post.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-primary fw-bold py-2" type="button">
                  <i class="fa fa-save me-1"></i> {{ __('post.button_save') }}
                </button>
                <div class="row g-2">
                  <div class="col-6">
                    <button id="button-preview" data-bs-toggle="tooltip" title="{{ __('post.tooltip_preview') }}" class="btn btn-outline-info w-100 py-1" type="button">
                      <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> {{ __('post.button_preview') }}
                    </button>
                  </div>
                  <div class="col-6">
                    <button id="button-cancel" data-bs-toggle="tooltip" title="{{ __('post.button_cancel') }}" class="btn btn-outline-danger w-100 py-1" type="button">
                      <i class="fa fa-times me-1"></i> {{ __('post.button_cancel') }}
                    </button>
                  </div>
                </div>
              </div>
              <hr class="my-2">
              <div class="d-flex align-items-start gap-2 pt-2 px-1">
                <div class="form-check form-switch ps-0 m-0">
                  <input class="form-check-input ms-0" type="checkbox" role="switch" name="is_featured" value="1" id="input-is-featured" {{ !empty($data['is_featured']) ? 'checked' : '' }} style="width: 2.4em; height: 1.3em; cursor: pointer;">
                </div>
                <div class="flex-grow-1">
                  <label class="form-check-label fw-bold d-block mb-1 text-dark" for="input-is-featured" style="cursor: pointer;">
                    <i class="fa-solid fa-star text-warning me-1"></i> {{ __('post.entry_featured') }}
                  </label>
                  <div class="form-text text-muted small m-0">{{ __('post.help_featured') }}</div>
                </div>
              </div>
            </div>
          </div>

          {{-- Card Kategori --}}
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-header card-section-header py-2 px-3 d-flex justify-content-between align-items-center">
              <span><i class="fa-solid fa-folder me-1 text-info"></i> {{ __('post.entry_category') }}</span>
              <button type="button" class="btn btn-outline-primary btn-xs py-0 px-2 popover-page" title="{{ __('post.text_add_category') }}">
                <i class="fa fa-plus me-1"></i> Tambah
              </button>
            </div>
            <div class="card-body p-3">
              <select name="category_id[]" id="input-category" class="selectpicker form-control" data-live-search="true" multiple data-selected-text-format="count" data-actions-box="true" data-width="100%">
                @php
                  $selectedTags = collect($data['tags'])->pluck('post_category_id')->toArray();
                @endphp

                @foreach ($data['categories'] as $category)
                  <option value="{{ $category->post_category_id }}" 
                    {{ in_array($category->post_category_id, $selectedTags) ? 'selected' : '' }}>
                    {{ $category->post_category_title }}
                  </option>
                @endforeach
              </select>
              <div class="form-text text-muted small mt-2">Pilih satu atau beberapa kategori artikel.</div>
            </div>
          </div>

          {{-- Card Gambar Sampul --}}
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-header card-section-header py-2 px-3 d-flex justify-content-between align-items-center">
              <span><i class="fa-solid fa-image me-1 text-success"></i> {{ __('post.entry_image') }}</span>
              @if(!empty($data['image']))
                <button type="button" class="btn btn-outline-danger btn-xs py-0 px-2" id="button-clear-cover" title="Hapus Gambar">
                  <i class="fa fa-trash me-1"></i> Hapus
                </button>
              @endif
            </div>
            <div class="card-body p-3 text-center">
              <a href="javascript:void(0);" id="thumb-image" data-bs-toggle="image" title="Klik untuk pilih gambar dari File Manager" class="d-block cover-preview-wrapper p-2">
                <img src="{{ $data['thumb'] }}" class="img-fluid cover-preview-img" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" onerror="this.onerror=null;this.src='{{ $data['placeholder'] }}';" />
              </a>
              <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
              <div class="d-flex justify-content-center gap-2 mt-2">
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="$('#thumb-image').trigger('click');">
                  <i class="fa-solid fa-folder-open me-1"></i> Pilih dari File Manager
                </button>
              </div>
            </div>
          </div>

          {{-- Card Optimasi Mesin Pencari (SEO) & SERP Preview --}}
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-header card-section-header py-2 px-3 d-flex align-items-center">
              <i class="fa fa-search text-primary me-2"></i>
              <span class="fw-bold">{{ __('post.tab_seo') }} &amp; Google Preview</span>
            </div>
            <div class="card-body p-3">
              {{-- SERP Snippet Box --}}
              <div class="mb-3">
                <label class="form-label small fw-bold text-muted mb-1">Pratinjau Hasil Google:</label>
                <div class="serp-preview-box">
                  <div class="serp-url" id="serp-preview-url">{{ url('/post') }}/{{ $data['slug'] ?: 'judul-artikel' }}</div>
                  <a href="javascript:void(0);" class="serp-title" id="serp-preview-title">{{ $data['meta_title'] ?: ($data['title'] ?: 'Judul Artikel Menarik') }}</a>
                  <div class="serp-desc" id="serp-preview-desc">{{ $data['meta_description'] ?: ($data['excerpt'] ?: 'Deskripsi ringkas artikel untuk mesin pencari Google...') }}</div>
                </div>
              </div>

              <div class="form-group mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="control-label small fw-bold text-dark mb-0" for="input-meta-title">{{ __('post.entry_meta_title') }}</label>
                  <small class="text-muted"><span id="meta-title-count">0</span> / 60</small>
                </div>
                <input type="text" name="meta_title" value="{{ $data['meta_title'] }}" placeholder="{{ __('post.entry_meta_title') }}" id="input-meta-title" class="form-control form-control-sm" maxlength="100"/>
                <small class="text-muted font-11">{{ __('post.help_meta_title') }}</small>
              </div>

              <div class="form-group mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="control-label small fw-bold text-dark mb-0" for="input-meta-desc">{{ __('post.entry_meta_desc') }}</label>
                  <small class="text-muted"><span id="meta-desc-count">0</span> / 160</small>
                </div>
                <textarea name="meta_description" rows="3" placeholder="{{ __('post.entry_meta_desc') }}" id="input-meta-desc" class="form-control form-control-sm" maxlength="250">{{ $data['meta_description'] }}</textarea>
                <small class="text-muted font-11">{{ __('post.help_meta_desc') }}</small>
              </div>

              <div class="form-group mb-3">
                <label class="control-label mb-1 small fw-bold text-dark" for="input-meta-keywords">{{ __('post.entry_meta_keywords') }}</label>
                <input type="text" name="meta_keywords" value="{{ $data['meta_keywords'] }}" placeholder="cms, artikel, teknologi" id="input-meta-keywords" class="form-control form-control-sm"/>
                <small class="text-muted font-11">{{ __('post.help_meta_keywords') }}</small>
              </div>

              <div class="form-group mb-0">
                <label class="control-label mb-1 small fw-bold text-dark" for="input-og-image">{{ __('post.entry_og_image') }}</label>
                <div class="text-center p-2 border rounded-3 bg-light">
                  <a href="javascript:void(0);" id="thumb-og-image" data-bs-toggle="image" title="Klik untuk pilih gambar OG">
                    <img src="{{ $data['thumb_og'] }}" class="img-fluid rounded border" style="max-height: 100px; object-fit: cover;" alt="OG Image" title="OG Image" data-placeholder="{{ $data['placeholder'] }}" onerror="this.onerror=null;this.src='{{ $data['placeholder'] }}';" />
                  </a>
                  <input type="hidden" name="og_image" value="{{ $data['og_image'] }}" id="input-og-image"/>
                  <small class="text-muted d-block mt-1 font-11">Ukuran optimal 1200 × 630 px untuk preview WhatsApp & Facebook</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Popover Content for Quick Category Addition --}}
<div hidden>
  <div id="mypopover-content" class="row" style="min-width: 300px; padding: 4px;">
    <form method="post" enctype="multipart/form-data" id="form-category">
      <div class="form-group col-12 mb-0">
        <label class="form-label small fw-bold mb-1">Nama Kategori Baru:</label>
        <div class="input-group input-group-sm">
          <input type="text" name="category_name" id="input-catname" value="" placeholder="Contoh: Berita Teknologi" class="form-control" autocomplete="off"/>
          <button type="button" title="{{ __('post.button_category') }}" id="button-category" data-loading-text="<i class='fa fa-spinner fa-spin'></i>" class="btn btn-primary">
            <i class="fa fa-plus-circle"></i>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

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
    var rawSlug = $('#input-slug').val().trim();
    var rawTitle = $('#input-title').val().trim();
    var currentSlug = slugify(rawSlug) || slugify(rawTitle) || 'judul-artikel';
    var fullUrl = "{{ url('/post') }}/" + currentSlug;
    $('#slug-preview').text(fullUrl);
    $('#slug-preview-link').attr('href', fullUrl);
    $('#serp-preview-url').text(fullUrl);
  }

  function updateReadingTime() {
    var contentHtml = $('#input-content').val() || '';
    var textOnly = $('<div>').html(contentHtml).text();
    var words = textOnly.trim().split(/\s+/).filter(function(word) {
      return word.length > 0;
    });
    var wordCount = words.length;
    var minutes = Math.ceil(wordCount / 200);

    $('#word-count-text').text(wordCount);
    $('#reading-time-text').text(minutes + " {{ __('post.text_reading_time') }}");
  }

  function updateSerpPreview() {
    var title = $('#input-meta-title').val().trim() || $('#input-title').val().trim() || 'Judul Artikel Menarik';
    var desc = $('#input-meta-desc').val().trim() || $('#input-excerpt').val().trim() || 'Deskripsi ringkas artikel untuk mesin pencari Google...';

    $('#serp-preview-title').text(title);
    $('#serp-preview-desc').text(desc);

    $('#meta-title-count').text($('#input-meta-title').val().length);
    $('#meta-desc-count').text($('#input-meta-desc').val().length);
    $('#excerpt-count').text($('#input-excerpt').val().length);
  }

  $(document).ready(function() {
    updateSlugPreview();
    updateReadingTime();
    updateSerpPreview();

    $('#input-title').on('keyup change', function() {
      if (!$('#input-slug').data('manually-edited')) {
        $('#input-slug').val(slugify($(this).val()));
      }
      updateSlugPreview();
      updateSerpPreview();
    });

    $('#input-slug').on('input', function() {
      $(this).data('manually-edited', true);
      updateSlugPreview();
    });

    $('#button-generate-slug').on('click', function() {
      var generated = slugify($('#input-title').val());
      $('#input-slug').val(generated).data('manually-edited', false);
      updateSlugPreview();
    });

    $('#input-excerpt').on('input', function() {
      $('#excerpt-count').text($(this).val().length);
      updateSerpPreview();
    });

    $('#input-meta-title, #input-meta-desc').on('input', function() {
      updateSerpPreview();
    });

    // Clear cover image
    $('#button-clear-cover').on('click', function(e) {
      e.preventDefault();
      var placeholder = $('#thumb-image img').data('placeholder');
      $('#thumb-image img').attr('src', placeholder);
      $('#input-image').val('');
      $(this).remove();
    });

    // Popover quick category
    $('.popover-page').popover({
      html: true,
      placement: 'left',
      trigger: 'click',
      content: function() {
        return $('#mypopover-content').html();
      }
    });

    // Summernote editor init
    $('#input-content').summernote({
      height: 380,
      lang: 'id-ID',
      callbacks: {
        onChange: function(contents, $editable) {
          $('#input-content').val(contents);
          updateReadingTime();
        },
        onImageUpload: function(files) {
          uploadSummernoteImage(files[0]);
        }
      }
    });
  });

  function uploadSummernoteImage(file) {
    var data = new FormData();
    data.append("image", file);
    data.append("_token", "{{ csrf_token() }}");

    $.ajax({
      url: "{{ route('posts.upload.image') }}",
      cache: false,
      contentType: false,
      processData: false,
      data: data,
      type: "post",
      success: function(json) {
        if (json.status === 'success' && json.url) {
          $('#input-content').summernote("insertImage", json.url);
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal Unggah Gambar',
            text: json.message || 'Terjadi kesalahan saat mengunggah gambar'
          });
        }
      },
      error: function(data) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Gagal menghubungi server untuk mengunggah gambar'
        });
      }
    });
  }

  function executePostSave(callback) {
    var button = $('#button-save');
    var last = button.html();

    $.ajax({
      url: '{{ route("posts.save") }}',
      type: 'post',
      data: $('#form-post').serialize(),
      dataType: 'json',
      beforeSend: function() {
        button.html(button.attr("data-loading-text") || '<i class="fa fa-spinner fa-spin"></i> Loading...');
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
            $('#form-post').prepend(`
              <div class="alert alert-warning alert-dismissible fade show rounded-3 mb-3" role="alert">
                <div><i class="fa fa-exclamation-triangle me-1"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().hasClass('input-group')) {
              $(element).parent().after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            } else if (element.next().hasClass('note-editor')) {
              $(element).next().addClass('is-invalid');
              $(element).next().after('<div class="invalid-feedback d-block">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            }
          }

          if (typeof callback === 'function') {
            callback(false, json);
          }
        } else {
          if (json['primary_key']) {
            $('input[name="primary_key"]').val(json['primary_key']);
            var newUrl = "{{ route('posts.edit') }}?primary_key=" + encodeURIComponent(json['primary_key']);
            window.history.replaceState({ path: newUrl }, '', newUrl);
          }
          if (json['slug']) {
            $('#input-slug').val(json['slug']);
            updateSlugPreview();
          }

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
        $('#form-post').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissible fade show rounded-3 mb-3">
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button><strong>
          Warning!</strong> ` + thrownError + `</div>`);

        if (typeof callback === 'function') {
          callback(false, null);
        }
      }
    });
  }

  function openPostPreview() {
    var title = $('#input-title').val().trim();
    var rawSlug = $('#input-slug').val().trim();
    var slugVal = slugify(rawSlug) || slugify(title);

    if (!title && !slugVal) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: "{{ __('post.error_title') }}"
      });
      $('#input-title').focus();
      return;
    }

    var previewWin = window.open('about:blank', '_blank');

    executePostSave(function(success, json) {
      if (success) {
        var finalSlug = (json && json.slug) ? json.slug : slugVal;
        var previewUrl = "{{ url('/post') }}/" + encodeURIComponent(finalSlug);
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
    executePostSave();
  });

  $('#button-preview, #button-preview-head').on('click', function(e) {
    e.preventDefault();
    openPostPreview();
  });

  $('#slug-preview-link').on('click', function(e) {
    e.preventDefault();
    openPostPreview();
  });

  $(document).on('click', '#button-category', function() {
    var button = $(this);
    var last = button.html();

    $.ajax({
      url: '{{ route("posts.category") }}',
      type: 'post',
      data: $(this).closest('form').serialize() + '&_token={{ csrf_token() }}',
      dataType: 'json',
      beforeSend: function() {
        button.html(button.attr("data-loading-text") || '<i class="fa fa-spinner fa-spin"></i>');
        button.prop('disabled', true);
      },
      complete: function() {
        button.html(last);
        button.prop('disabled', false);
      },
      success: function(json) {
        if (json['status'] == 'error') {
          alert(json['error'] ? Object.values(json['error']).join('\n') : 'Gagal menambah kategori');
        } else {
          $('.popover-page').popover('hide');
          $('#input-catname').val('');
          $('#input-category').val('');

          var html = '';
          if (json['categories'] && json['categories'] != '') { 
            for (var i = 0; i < json['categories'].length; i++) {
              html += '<option value="' + json['categories'][i]['post_category_id'] + '">' + json['categories'][i]['post_category_title'] + '</option>';
            }
          }

          $('#input-category').html(html);
          $('#input-category').selectpicker('refresh');
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        alert(thrownError || 'Gagal menambah kategori');
      }
    });
  });

  $('#button-back, #button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('posts') }}";
    }, 200);
  });

</script>
@endpush
