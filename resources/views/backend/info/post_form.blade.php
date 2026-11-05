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
            <div class="ml-auto">
              <button type="button" id="button-back" data-toggle="tooltip" title="Back" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-reply"></i></button>
            </div>
          </div>
          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-post">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              {{-- Title --}}
              <div class="form-group row mb-3">
                <label class="col-sm-12 control-label mb-2 fw-bold" for="input-title">{{ __('post.entry_title') }} <span class="text-danger">*</span></label>
                <div class="col-sm-12">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-tag font-16"></i>
                    </div>
                    <input type="text" name="title" value="{{ $data['title'] }}" placeholder="{{ __('post.entry_title') }}" id="input-title" class="form-control" autocomplete="off"/>
                  </div>
                </div>
              </div>

              {{-- Slug / URL --}}
              <div class="form-group row mb-3">
                <label class="col-sm-12 control-label mb-1 fw-bold" for="input-slug">
                  {{ __('post.entry_slug') }}
                  <small class="text-muted fw-normal ms-1">({{ __('post.help_slug') }})</small>
                </label>
                <div class="col-sm-12">
                  <div class="input-group">
                    <span class="input-group-text bg-light text-muted small">{{ url('/post') }}/</span>
                    <input type="text" name="slug" value="{{ $data['slug'] ?? '' }}" placeholder="judul-artikel" id="input-slug" class="form-control" autocomplete="off"/>
                    <button type="button" class="btn btn-outline-secondary" id="button-generate-slug" title="{{ __('post.button_generate_slug') }}">
                      <i class="fa-solid fa-wand-magic-sparkles me-1"></i> {{ __('post.button_generate_slug') }}
                    </button>
                  </div>
                  <div class="form-text text-muted small mt-1">
                    <i class="fa-solid fa-link me-1 text-info"></i> {{ __('post.preview_url') }}: <span id="slug-preview" class="text-primary fw-semibold">{{ url('/post') }}/{{ $data['slug'] ?: 'judul-artikel' }}</span>
                  </div>
                </div>
              </div>

              <hr>

              {{-- Content with Reading Time Estimator --}}
              <div class="form-group mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="control-label mb-0 fw-bold" for="input-content">{{ __('post.entry_content') }}</label>
                  <div id="reading-time-indicator" class="badge bg-light text-dark border px-2 py-1">
                    <i class="fa-solid fa-clock text-primary me-1"></i> <span id="reading-time-text">0 {{ __('post.text_reading_time') }}</span> 
                    <span class="text-muted ms-1">(<span id="word-count-text">0</span> {{ __('post.text_words') }})</span>
                  </div>
                </div>
                <div class="col-sm-12">
                  <textarea class="summernote" name="content" data-toggle="summernote" data-lang="id-ID" id="input-content">{{ $data['content'] }}</textarea>
                </div>
              </div>

              <hr>

              {{-- Custom Excerpt --}}
              <div class="form-group row mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="control-label mb-0 fw-bold" for="input-excerpt">
                    {{ __('post.entry_excerpt') }}
                    <small class="text-muted fw-normal ms-1">({{ __('post.help_excerpt') }})</small>
                  </label>
                  <small class="text-muted"><span id="excerpt-count">0</span> / 200</small>
                </div>
                <div class="col-sm-12">
                  <textarea name="excerpt" id="input-excerpt" rows="2" maxlength="300" class="form-control" placeholder="{{ __('post.placeholder_excerpt') }}">{{ $data['excerpt'] ?? '' }}</textarea>
                </div>
              </div>

              <hr>

              {{-- Featured Post Toggle --}}
              <div class="form-group row mb-3">
                <div class="col-sm-12">
                  <div class="form-check form-switch ps-4">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" id="input-is-featured" {{ !empty($data['is_featured']) ? 'checked' : '' }} style="cursor: pointer;">
                    <label class="form-check-label fw-bold ms-2" for="input-is-featured" style="cursor: pointer;">
                      <i class="fa-solid fa-star text-warning me-1"></i> {{ __('post.entry_featured') }}
                    </label>
                    <div class="form-text text-muted small ms-2">{{ __('post.help_featured') }}</div>
                  </div>
                </div>
              </div>

              <hr>

              {{-- Category Selection --}}
              <div class="form-group mb-3">
                <label class="col-sm-12 control-label mb-2 fw-bold" for="input-category">{{ __('post.entry_category') }}</label>
                <div class="col-sm-12">
                  <div class="input-group-icon input-group">
                    <div class="input-icon">
                      <i class="fa-solid fa-filter"></i>
                    </div>
                    <select name="category_id[]" id="input-category" class="selectpicker form-control" data-live-search="true" multiple data-selected-text-format="count" data-actions-box="true">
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
                    <span title="{{ __('post.text_add_category') }}" class="input-group-addon input-group-text btn btn-primary text-white popover-page"><i class="fa fa-plus-circle"></i></span>
                  </div>
                </div>
              </div>

              <hr>

              {{-- Cover Image --}}
              <div class="form-group row mb-3">
                <label class="col-sm-12 control-label fw-bold mb-2" for="input-image">{{ __('post.entry_image') }}</label>
                <div class="col-sm-12">
                  <a href="javascript:void(0);" id="thumb-image" data-bs-toggle="image">
                    <img src="{{ $data['thumb'] }}" class="img-fluid img-thumbnail" width="250px" height="250px" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" />
                  </a>
                  <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
                </div>
              </div>

              {{-- SEO Optimization Card --}}
              <div class="card mt-4 border-info">
                <div class="card-header bg-light d-flex align-items-center">
                  <i class="fa fa-search text-info me-2"></i>
                  <h5 class="mb-0 fw-bold">{{ __('post.tab_seo') }}</h5>
                </div>
                <div class="card-body">
                  <div class="form-group row mb-3">
                    <label class="col-sm-12 control-label mb-1" for="input-meta-title">{{ __('post.entry_meta_title') }}</label>
                    <div class="col-sm-12">
                      <input type="text" name="meta_title" value="{{ $data['meta_title'] }}" placeholder="{{ __('post.entry_meta_title') }}" id="input-meta-title" class="form-control"/>
                      <small class="text-muted">{{ __('post.help_meta_title') }}</small>
                    </div>
                  </div>

                  <div class="form-group row mb-3">
                    <label class="col-sm-12 control-label mb-1" for="input-meta-desc">{{ __('post.entry_meta_desc') }}</label>
                    <div class="col-sm-12">
                      <textarea name="meta_description" rows="3" placeholder="{{ __('post.entry_meta_desc') }}" id="input-meta-desc" class="form-control">{{ $data['meta_description'] }}</textarea>
                      <small class="text-muted">{{ __('post.help_meta_desc') }}</small>
                    </div>
                  </div>

                  <div class="form-group row mb-3">
                    <label class="col-sm-12 control-label mb-1" for="input-meta-keywords">{{ __('post.entry_meta_keywords') }}</label>
                    <div class="col-sm-12">
                      <input type="text" name="meta_keywords" value="{{ $data['meta_keywords'] }}" placeholder="cms, artikel, teknologi" id="input-meta-keywords" class="form-control"/>
                      <small class="text-muted">{{ __('post.help_meta_keywords') }}</small>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-12 control-label mb-1" for="input-og-image">{{ __('post.entry_og_image') }}</label>
                    <div class="col-sm-12">
                      <a href="javascript:void(0);" id="thumb-og-image" data-bs-toggle="image">
                        <img src="{{ $data['thumb_og'] }}" class="img-fluid img-thumbnail" width="180px" alt="OG Image" title="OG Image" data-placeholder="{{ $data['placeholder'] }}" />
                      </a>
                      <input type="hidden" name="og_image" value="{{ $data['og_image'] }}" id="input-og-image"/>
                    </div>
                  </div>
                </div>
              </div>             
            </form>
            <hr>
            <div class="form-group row">
              <div class="col-sm-12 ml-sm-auto">
                <button id="button-save" data-toggle="tooltip" title="{{ __('post.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-info" type="button">{{ __('post.button_save') }}</button>
                <button id="button-cancel" data-toggle="tooltip" title="{{ __('post.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger" type="button">{{ __('post.button_cancel') }}</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div hidden>
  <div id="mypopover-content" class="row" style="min-width: 300px;padding-right: 30px;">
    <form method="post" enctype="multipart/form-data" id="form-category">
      <div class="form-group col-12">
        <div class="input-group-icon input-group">
          <div class="input-icon">
            <i class="fa fa-paperclip font-16"></i>
          </div>
          <input type="text" name="category_name" id="input-catname" class="form-control" placeholder="{{ __('post.text_fill_category') }}">
        </div>
      </div>
    </form>
    <div class="form-group col-12 d-grid gap-2 mt-2">
      <button type="button" id="button-category" class="btn btn-success col" data-toggle="tooltip" title="{{ __('post.button_add') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading...">{{ __('post.button_add') }}</button>
    </div>
  </div>
</div>

@endsection

@push('styles')

<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote.min.css') }}" rel="stylesheet" />
<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote-lite.min.css') }}" rel="stylesheet" />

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
    var baseUrl = "{{ url('/post') }}/";
    $('#slug-preview').text(baseUrl + (slugVal || 'judul-artikel'));
  }

  function updateExcerptCount() {
    var len = $('#input-excerpt').val().length;
    $('#excerpt-count').text(len);
    if (len > 200) {
      $('#excerpt-count').addClass('text-danger fw-bold').removeClass('text-muted');
    } else {
      $('#excerpt-count').removeClass('text-danger fw-bold').addClass('text-muted');
    }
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
      $('#reading-time-text').text('0 {{ __("post.text_reading_time") }}');
    } else {
      $('#reading-time-text').text('~' + minutes + ' {{ __("post.text_reading_time") }}');
    }
  }

  $(document).ready(function() {
    $("#input-content").summernote({
      height: 300,
      focus: true,
      callbacks: {
        onImageUpload: function(files) {
          for (var i = 0; i < files.length; i++) {
            uploadPostImage(files[i]);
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

    function uploadPostImage(file) {
      var data = new FormData();
      data.append("image", file);
      data.append("_token", "{{ csrf_token() }}");

      $.ajax({
        url: "{{ route('posts.upload.image') }}",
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

    $(".bs-actionsbox > div > button").removeClass("btn-light");
    $(".bs-actionsbox > div > button").addClass("btn-primary");

    var popover = new bootstrap.Popover(document.querySelector('.popover-page'), {
      container: 'body',
      html: true,
      content: document.getElementById('mypopover-content'),
    });

    // Initial triggers
    updateSlugPreview();
    updateExcerptCount();
    updateReadingTime();

    // Auto-slug sync for new posts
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

    $('#input-excerpt').on('input', function() {
      updateExcerptCount();
    });
  });

  $('#button-save').on('click', function() {
    var button = $(this);
    var last = button.html();

    $.ajax({
      url: '{{ route("posts.save") }}',
      type: 'post',
      data: $('#form-post').serialize(),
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
            $('#form-post').prepend(`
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
          $('#form-post').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            window.location.href = "{{ route('posts') }}";
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-post').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>
          Warning!</strong>` + thrownError + `</div>`);
      }
    });
  });

  $('#button-category').on('click', function() {
    var button = $(this);
    var last = button.html();

    $.ajax({
      url: '{{ route("posts.category") }}',
      type: 'post',
      data: $('#form-category').serialize(),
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
          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-category').removeClass('has-error');
        } else {
          $('.popover-page').popover('hide');
          $('#input-catname').val('');
          $('select[name=\'category_id\']').val('');
          $('select[name=\'category_id\']').selectpicker('refresh');

          var html = '';

          if (json['categories'] && json['categories'] != '') { 
            for (i = 0; i < json['categories'].length; i++) {
              html += '<option value="' + json['categories'][i]['post_category_id'] + '">' + json['categories'][i]['post_category_title'] + '</option>';
            }
          }

          $('select[name=\'category_id\']').html(html);
          $('select[name=\'category_id\']').selectpicker('refresh');
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-category').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>
          Warning!</strong>` + thrownError + `</div>`);
      }
    });
  });

  $('#button-back, #button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('posts') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

</script>

@endpush
