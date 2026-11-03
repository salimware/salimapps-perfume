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
              <div class="form-group row">
                <label class="col-sm-12 control-label mb-2" for="input-title">{{ __('post.entry_title') }}</label>
                <div class="col-sm-12">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-tag font-16"></i>
                    </div>
                    <input type="text" name="title" value="{{ $data['title'] }}" placeholder="{{ __('post.entry_title') }}" id="input-title" class="form-control"/>
                  </div>
                </div>
              </div>
              <hr>
              <div class="form-group">
                <label class="col-sm-12 control-label mb-2" for="input-content">{{ __('post.entry_content') }}</label>
                <div class="col-sm-12">
                  <textarea class="summernote" name="content" data-toggle="summernote" data-lang="id-ID" id="input-content">{{ $data['content'] }}</textarea>
                </div>
              </div>
              <hr>
              <div class="form-group">
                <label class="col-sm-12 control-label mb-2" for="input-category">{{ __('post.entry_category') }}</label>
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
              <div class="form-group row">
                <label class="col-sm-12 control-label" for="input-image">{{ __('post.entry_image') }}</label>
                <div class="col-sm-12">
                  <a href="javascript:void(0);" id="thumb-image" data-bs-toggle="image">
                    <img src="{{ $data['thumb'] }}" class="img-fluid img-thumbnail" width="250px" height="250px" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" />
                  </a>
                  <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
                </div>
              </div>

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

  $(document).ready(function() {
    $("#input-content").summernote({
      height: 300,
      focus: true,
      callbacks: {
        onImageUpload: function(files) {
          for (var i = 0; i < files.length; i++) {
            uploadPostImage(files[i]);
          }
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
  });

  $('#button-save').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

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
    var html = '';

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

  $('#button-back').on('click', function(event) {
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

  $('#button-cancel').on('click', function(event) {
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
