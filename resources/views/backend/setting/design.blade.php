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
            </div>
          </div>
          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-design">
              @csrf
              <ul class="nav nav-tabs tabs-line" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <a class="nav-link active" id="pills-slider-tab" data-bs-toggle="pill" href="#tab-slider" role="tab" aria-controls="pills-slider" aria-selected="true"><i class="fa fa-cubes"></i> {{ __('design.tab_sliders') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-menu-tab" data-bs-toggle="pill" href="#tab-menu" role="tab" aria-controls="pills-menu" aria-selected="false"><i class="fa fa-bars"></i> {{ __('design.tab_menus') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-section-tab" data-bs-toggle="pill" href="#tab-section" role="tab" aria-controls="pills-section" aria-selected="false"><i class="fa fa-solid fa-grid-2"></i> {{ __('design.tab_sections') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-footer-tab" data-bs-toggle="pill" href="#tab-footer" role="tab" aria-controls="pills-footer" aria-selected="false"><i class="fa fa-solid fa-cloud"></i> {{ __('design.tab_footer') }}</a>
                </li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane active" id="tab-slider" role="tabpanel" aria-labelledby="content-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('design.text_slider_list') }}</legend>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-interval">{{ __('design.entry_interval') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-solid fa-clock font-16"></i>
                          </div>
                          <input type="text" name="design_interval" value="{{ $data['design_interval'] }}" placeholder="{{ __('design.entry_interval') }}" id="input-interval" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="table-responsive">
                      <table id="slider" class="table table-bordered">
                        <thead>
                          <tr>
                            <th>{{ __('design.column_image') }}</th>
                            <th>{{ __('design.column_title') }}</th>
                            <th>{{ __('design.column_description') }}</th>
                            <th>{{ __('design.column_url') }}</th>
                            <th class="text-center">{{ __('design.column_action') }}</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php $slider_row = 0; @endphp
                          @if (!empty($data['sliders']) && count($data['sliders']) > 0)
                          @foreach ($data['sliders'] as $slider)
                          <tr id="slider-row{{ $slider_row }}">
                            <td>
                              <a href="" id="thumb-image{{ $slider_row }}" data-bs-toggle="image" class="img-thumbnail thumb-image">
                                <img src="{{ $slider['thumb'] }}" alt="{{ $slider['title'] }}" title="Add Image" data-placeholder="{{ $data['placeholder'] }}" style="width: 100px;"/>
                              </a>
                              <input type="hidden" name="design_slider[{{ $slider_row }}][image]" value="{{ $slider['image'] }}" id="input-image{{ $slider_row }}"/>
                              <input type="file" id="upload-image{{ $slider_row }}" name="design_slider[{{ $slider_row }}][slider]" accept="image/*" style="display: none;" />
                            </td>
                            <td>
                              <input type="text" name="design_slider[{{ $slider_row }}][title]" value="{{ $slider['title'] }}" placeholder="{{ __('design.entry_title') }}" class="form-control"/>
                            </td>
                            <td>
                              <textarea name="design_slider[{{ $slider_row }}][description]" rows="2" placeholder="{{ __('design.entry_description') }}" class="form-control">{{ $slider['description'] }}</textarea>
                            </td>
                            <td>
                              <input type="text" name="design_slider[{{ $slider_row }}][url]" value="{{ $slider['url'] }}" placeholder="{{ __('design.entry_url') }}" class="form-control"/>
                            </td>
                            <td class="text-center">
                              <button type="button" onclick="$('#slider-row{{ $slider_row }}').remove();" data-toggle="tooltip" title="{{ __('design.button_remove') }}" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
                            </td>
                          </tr>
                          @php $slider_row++; @endphp
                          @endforeach
                          @endif
                        </tbody>
                        <tfoot>
                          <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="text-center">
                              <button type="button" onclick="addSlider();" data-toggle="tooltip" title="{{ __('design.button_add') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button>
                            </th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </fieldset>
                </div>
                <div class="tab-pane" id="tab-menu" role="tabpanel" aria-labelledby="content-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('design.text_menu_list') }}</legend>
                    <div class="row">
                      <div class="col-md-7">
                        <div class="card mb-3">
                          <div class="card-header"><h5 class="float-start">{{ __('design.text_menu_list') }}</h5>
                    
                          </div>
                          <div class="card-body">
                            <ul id="myEditor" class="sortableLists list-group"></ul>
                            <input type="hidden" name="design_menu" id="input-menu" value="{{ $data['menus'] }}">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <div class="card border-primary mb-3">
                          <div class="card-header bg-primary text-white">Edit item</div>
                          <div class="card-body">
                            <div class="form-group">
                              <label class="form-label" for="input-title">{{ __('design.entry_title') }}</label>
                              <div class="input-group-icon">
                                <div class="input-icon">
                                  <i class="fa-solid fa-headphones font-16"></i>
                                </div>
                                <input type="text" name="text" id="input-text" placeholder="{{ __('design.entry_title') }}" class="form-control  item-menu"/>
                                <input type="hidden" name="icon" class="item-menu" value="fas fa-solid fa-layer-group">
                              </div>
                            </div>
                            <hr>
                            <div class="form-group mb-3">
                              <label for="href" class="form-label">URL</label>
                              <div class="input-group-icon input-group">
                                <div class="input-icon">
                                  <i class="fa-solid fa-headphones font-16"></i>
                                </div>
                                <input type="text" class="form-control item-menu" id="input-href" name="href" placeholder="URL">
                                <span title="{{ __('design.text_page') }}" class="input-group-addon input-group-text btn btn-primary text-white popover-page"><i class="fa fa-plus-circle"></i></span>
                              </div>
                            </div>
                            <div class="form-group mb-3">
                              <label for="target" class="form-label">Target</label>
                              <div class="input-group-icon">
                                <div class="input-icon">
                                  <i class="fa-solid fa-headphones font-16"></i>
                                </div>
                                <select name="target" id="input-target" class="form-select item-menu">
                                  <option value="_self">Self</option>
                                  <option value="_blank">Blank</option>
                                  <option value="_top">Top</option>
                                </select>
                              </div>
                            </div>
                            <div class="form-group mb-3">
                              <label for="title" class="form-label">Tooltip</label>
                              <input type="text" name="title" class="form-control item-menu" id="input-title" placeholder="Tooltip">
                            </div>
                          </div>
                          <div class="card-footer">
                            <button type="button" id="btnUpdate" class="btn btn-primary" disabled><i class="fas fa-sync-alt"></i> Update</button>
                            <button type="button" id="btnAdd" class="btn btn-success"><i class="fas fa-plus"></i> Add</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
                <div class="tab-pane" id="tab-section" role="tabpanel" aria-labelledby="content-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('design.text_about_section') }}</legend>
                    <div class="ml-auto">
                      <button type="button" id="button-add-section" title="{{ __('design.button_add_section') }}" class="btn btn-warning"><i class="fa fa-solid fa-plus"></i> {{ __('design.button_add_section') }}</button>
                    </div>
                    <div class="card mt-3">
                      <div class="card-body">
                        <ul id="myList" class="list-group">
                          @foreach ($data['sections'] as $section)
                          <li data-id="{{ $section->section_id }}" class="list-group-item">{{ $section->section_name }}
                            <div class="col">
                              <div class="float-end">
                                <button type="button" class="btn btn-success btn-sm" data-toggle="tooltip" title="{{ __('design.button_edit_section') }}" onclick="editSection('{{ $section->section_id }}')"><i class="fa fa-solid fa-edit"></i></button>
                                <button type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" title="{{ __('design.button_delete_section') }}" onclick="deleteSection('{{ $section->section_id }}')"><i class="fa fa-solid fa-trash"></i></button>
                              </div>
                            </div>
                          </li>
                          @endforeach
                        </ul>
                        <input type="hidden" name="sections" id="input-sections">
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-12 control-label" for="input-client">{{ __('design.entry_client') }}</label>
                      <div class="col-sm-12">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-solid fa-tag font-16"></i>
                          </div>
                          <select name="design_client" id="input-client" class="form-select form-select-filter">
                            @if ($data['design_client'] == 1)
                            <option value="0">{{ __('design.text_no') }}</option>
                            <option value="1" selected="selected">{{ __('design.text_yes') }}</option>
                            @else
                            <option value="0" selected="selected">{{ __('design.text_no') }}</option>
                            <option value="1">{{ __('design.text_yes') }}</option>
                            @endif
                          </select>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-12 control-label" for="input-share">{{ __('design.entry_share') }}</label>
                      <div class="col-sm-12">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-solid fa-tag font-16"></i>
                          </div>
                          <select name="design_share" id="input-share" class="form-select form-select-filter">
                            @if ($data['design_share'] == 1)
                            <option value="0">{{ __('design.text_no') }}</option>
                            <option value="1" selected="selected">{{ __('design.text_yes') }}</option>
                            @else
                            <option value="0" selected="selected">{{ __('design.text_no') }}</option>
                            <option value="1">{{ __('design.text_yes') }}</option>
                            @endif
                          </select>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
                <div class="tab-pane" id="tab-footer" role="tabpanel" aria-labelledby="content-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('design.text_footer_menu') }}</legend>
                    <div class="table-responsive">
                      <table id="footer" class="table table-bordered">
                        <thead>
                          <tr>
                            <th>{{ __('design.column_footer_menu') }}</th>
                            <th class="text-center">{{ __('design.column_action') }}</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php $footer_row = 0; @endphp
                          @if (!empty($data['footers']) && count($data['footers']) > 0)
                          @foreach ($data['footers'] as $footer)
                          <tr id="footer-row{{ $footer_row }}">
                            <td>
                              <div class="input-group-icon input-group">
                                <div class="input-icon">
                                  <i class="fa fa-paperclip font-16"></i>
                                </div>
                                <select name="design_footer[{{ $footer_row }}][page_id]" class="form-control form-select">
                                @foreach ($data['pages'] as $page)
                                  @if ($footer['page_id'] == $page->page_id)
                                  <option value="{{ $page->page_id }}" selected="selected">{{ $page->title }}</option>
                                  @else
                                  <option value="{{ $page->page_id }}">{{ $page->title }}</option>
                                  @endif
                                @endforeach
                                </select>
                              </div>
                            </td>
                            <td class="text-center">
                              <button type="button" onclick="$('#footer-row{{ $footer_row }}').remove();" data-toggle="tooltip" title="{{ __('design.button_remove') }}" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
                            </td>
                          </tr>
                          @php $footer_row++; @endphp
                          @endforeach
                          @endif
                        </tbody>
                        <tfoot>
                          <tr>
                            <th></th>
                            <th class="text-center">
                              <button type="button" onclick="addFooter();" data-toggle="tooltip" title="{{ __('design.button_add') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button>
                            </th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                    <hr>
                    <legend class="mb-3">{{ __('design.text_social_media') }}</legend>
                    <div class="table-responsive">
                      <table id="socmed" class="table table-bordered">
                        <thead>
                          <tr>
                            <th>{{ __('design.column_title') }}</th>
                            <th>{{ __('design.column_icon') }}</th>
                            <th>{{ __('design.column_url') }}</th>
                            <th class="text-center">{{ __('design.column_action') }}</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php $socmed_row = 0; @endphp
                          @if (!empty($data['socmeds']) && count($data['socmeds']) > 0)
                          @foreach ($data['socmeds'] as $socmed)
                          <tr id="socmed-row{{ $socmed_row }}">
                            <td>
                              <input type="text" name="design_socmed[{{ $socmed_row }}][title]" value="{{ $socmed['title'] }}" placeholder="{{ __('design.entry_title') }}" class="form-control"/>
                            </td>
                            <td>
                              <input type="text" name="design_socmed[{{ $socmed_row }}][icon]" value="{{ $socmed['icon'] }}" placeholder="{{ __('design.entry_icon') }}" class="form-control"/>
                            </td>
                            <td>
                              <input type="text" name="design_socmed[{{ $socmed_row }}][url]" value="{{ $socmed['url'] }}" placeholder="{{ __('design.entry_url') }}" class="form-control"/>
                            </td>
                            <td class="text-center">
                              <button type="button" onclick="$('#socmed-row{{ $socmed_row }}').remove();" data-toggle="tooltip" title="{{ __('design.button_remove') }}" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
                            </td>
                          </tr>
                          @php $socmed_row++; @endphp
                          @endforeach
                          @endif
                        </tbody>
                        <tfoot>
                          <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="text-center">
                              <button type="button" onclick="addSocmed();" data-toggle="tooltip" title="{{ __('design.button_add') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button>
                            </th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </fieldset>
                </div>
              </div>
            </form>
            <hr>
            <div class="form-group row">
              <div class="col-sm-12 ml-sm-auto">
                <button id="button-save" data-toggle="tooltip" title="{{ __('user.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-info" type="button">{{ __('user.button_save') }}</button>
                <button id="button-cancel" data-toggle="tooltip" title="{{ __('user.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger" type="button">{{ __('user.button_cancel') }}</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modal-section" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title">{{ __('design.text_modify_section') }}</h3>
        <button type="button" class="btn-close close-modal" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" enctype="multipart/form-data" id="form-section">
          @csrf
          <div class="form-group">
            <label class="col-sm-12 control-label mb-2" for="input-section-title">{{ __('design.entry_about_title') }}</label>
            <div class="col-sm-12">
              <div class="input-group-icon">
                <div class="input-icon">
                  <i class="fa fa-solid fa-font-awesome font-16"></i>
                </div>
                <input type="text" name="design_section_title" value="" placeholder="{{ __('design.entry_about_title') }}" id="input-section-title" class="form-control"/>
              </div>
            </div>
          </div>
          <hr>
          <div class="form-group">
            <label class="col-sm-12 control-label mb-2" for="input-section-content">{{ __('design.entry_about_content') }}</label>
            <div class="col-sm-12">
              <textarea class="summernote" name="design_section_content" data-toggle="summernote" data-lang="id-ID" id="input-section-content"></textarea>
            </div>
          </div>
          <input type="hidden" name="section_id" id="input-section-id" value="">
        </form>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" id="button-section" data-toggle="tooltip" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-primary">{{ __('user.button_save') }}</button>
        <button type="button" class="btn btn-round btn-danger" data-toggle="tooltip" data-bs-dismiss="modal">{{ __('user.button_cancel') }}</button>
      </div>
    </div>
  </div>
</div>

<div hidden>
  <div id="mypopover-content" class="row" style="min-width: 300px;padding-right: 30px;">
    <div class="form-group col">
      <div class="input-group-icon input-group">
        <div class="input-icon">
          <i class="fa fa-paperclip font-16"></i>
        </div>
        <select name="page_id" id="input-page" class="form-control form-select">
          @foreach ($data['pages'] as $page)
          <option value="{{ '/page/' . $page->slug }}">{{ $page->title }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>

@endsection

@push('styles')

<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link type="text/css" href="{{ asset('assets/vendors/jquery-menu-editor/bootstrap-iconpicker/css/bootstrap-iconpicker.min.css') }}" rel="stylesheet" />
<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote.min.css') }}" rel="stylesheet" />
<link type="text/css" href="{{ asset('assets/vendors/summernote/summernote-lite.min.css') }}" rel="stylesheet" />
<link type="text/css" href="{{ asset('assets/vendors/draggable-nestable-list/DraggableNestableList.min.css') }}" rel="stylesheet" />

@endpush

@push('scripts')

<script src="{{ asset('assets/vendors/jquery-menu-editor/jquery-menu-editor.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-menu-editor/bootstrap-iconpicker/js/iconset/fontawesome5-3-1.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-menu-editor/bootstrap-iconpicker/js/bootstrap-iconpicker.min.js') }}"></script>
<script src="{{ asset('assets/vendors/summernote/summernote-lite.min.js') }}"></script>
<script src="{{ asset('assets/vendors/summernote/salimwaresolution.js') }}"></script>
<script src="{{ asset('assets/vendors/draggable-nestable-list/DraggableNestableList.js') }}"></script>

<script type="text/javascript">

  let dnl = new DraggableNestableList("#myList");

  $(document).ready(function() {
    $("#input-section-content").summernote({
      height: 300,
      focus: true,
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'clear']],
        ['fontname', ['fontname']],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'image', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ],
      callbacks: {
        onImageUpload: function(files) {
          for (var i = 0; i < files.length; i++) {
            uploadSectionImage(files[i]);
          }
        }
      }
    });

    function uploadSectionImage(file) {
      var data = new FormData();
      data.append("image", file);
      data.append("_token", "{{ csrf_token() }}");

      $.ajax({
        url: "{{ route('design.upload.image') }}",
        type: "POST",
        data: data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(response) {
          if (response.status === 'success' && response.url) {
            $('#input-section-content').summernote('insertImage', response.url);
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Upload Gagal',
              text: response.message || 'Gagal mengupload gambar'
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            icon: 'error',
            title: 'Upload Gagal',
            text: 'Ukuran file terlalu besar atau format tidak didukung (Maks 5MB, format: JPG, PNG, GIF, WEBP)'
          });
        }
      });
    }

    $('.dropdown-toggle').dropdown();
    $('span.note-icon-caret').remove();

    var popover = new bootstrap.Popover(document.querySelector('.popover-page'), {
      container: 'body',
      html: true,
      content: document.getElementById('mypopover-content'),
    });
  });

  var editor = new MenuEditor('myEditor', {listOptions: {}, iconPicker: {}});
  editor.setForm($('#form-design'));
  editor.setUpdateButton($('#btnUpdate'));
  
  var arrayjson = $('#input-menu').val();
  editor.setData(arrayjson);

  $("#btnUpdate").click(function(){
    editor.update();
    refreshEditor();
  });

  $('#btnAdd').click(function(){
    editor.add();
    refreshEditor();
  });

  function resetSectionModal() {
    $('#input-section-id').val('');
    $('#input-section-title').val('');
    if ($('#input-section-content').summernote) {
      $('#input-section-content').summernote('code', '');
    } else {
      $('#input-section-content').val('');
    }
    $('#modal-section .modal-title').text("{{ __('design.button_add_section') }}");
    $('#form-section .alert, #form-section .text-danger').remove();
    $('#form-section .form-group').removeClass('has-error');
    $('#form-section .is-invalid').removeClass('is-invalid');
  }

  $('#button-add-section').on('click', function() {
    resetSectionModal();
    $('#modal-section').modal('show');
  });

  $('#modal-section').on('hidden.bs.modal', function () {
    resetSectionModal();
  });

  function editSection(section_id) {
    resetSectionModal();
    $('#modal-section .modal-title').text("{{ __('design.text_modify_section') }}");

    $.ajax({
      url: '{{ route("design.getsection") }}',
      type: 'post',
      data: {
        _token: '{{ csrf_token() }}',
        section_id: section_id
      },
      dataType: 'json',
      beforeSend: function() {
        $('#button-section').prop('disabled', true);
      },
      complete: function() {
        $('#button-section').prop('disabled', false);
      },
      success: function(json) {
        $('#input-section-id').val(section_id);
        $('#input-section-title').val(json['title']);
        $('#input-section-content').summernote("code", json['content'] || '');
        $('#modal-section').modal('show'); 
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-design').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + xhr.responseText + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  }

  function deleteSection(section_id) {
    swal.fire({
      title: 'Konfirmasi',
      text: 'Yakin akan menghapus data tersebut?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes'
    }).then((result) => {
      if (result.value) {
        if (section_id != '') {
          $.ajax({
            url: '{{ route("design.deletesection") }}',
            type: 'post',
            data: {
              _token: '{{ csrf_token() }}',
              section_id: section_id
            },
            dataType: 'json',
            success: function(json) {
              $('#div-warning').remove();
              
              if (json['status'] == 'error') {
                if (json['message']) {
                  $('#form-design').prepend(`
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                      <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                  `);
                }
              } else {
                Swal.fire({
                  icon: "success",
                  title: json['message'],
                  showConfirmButton: false,
                  timer: 1500
                }).then((result) => {
                  location.reload();
                });
              }
            },
            error: function(xhr, ajaxOptions, thrownError) {
              $('#div-warning').remove();
              $('#form-design').prepend(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + thrownError + `</div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              `);
            }
          });
        } else {
          swal.fire({
            title: "{{ __('design.text_warning') }}",
            text: "{{ __('design.delete_choice') }}",
            icon: 'warning',
          });
        }
      }
    });
  }

  function refreshEditor() {
    var str = editor.getString();
    $("#input-menu").val(str);
    $('#input-sections').val(JSON.stringify(dnl.getListData()));
  }

  function addSlider() {
    var sliderRow = $('#slider tbody tr').length;
    var newRow = `
    <tr id="slider-row${sliderRow}">
      <td>
        <a href="#" id="thumb-image${sliderRow}" data-bs-toggle="image" class="img-thumbnail thumb-image">
          <img src="{{ $data['placeholder'] }}" alt="" title="Add Image" data-placeholder="{{ $data['placeholder'] }}" style="width: 100px;"/>
        </a>
        <input type="hidden" name="design_slider[${sliderRow}][image]" id="input-image${sliderRow}" />
        <input type="file" id="upload-image${sliderRow}" name="design_slider[${sliderRow}][slider]" accept="image/*" style="display: none;" />
      </td>
      <td>
        <input type="text" name="design_slider[${sliderRow}][title]" placeholder="{{ __('design.entry_title') }}" class="form-control"/>
      </td>
      <td>
        <textarea name="design_slider[${sliderRow}][description]" rows="2" placeholder="{{ __('design.entry_description') }}" class="form-control"></textarea>
      </td>
      <td>
        <input type="text" name="design_slider[${sliderRow}][url]" placeholder="{{ __('design.entry_url') }}" class="form-control"/>
      </td>
      <td class="text-center">
        <button type="button" onclick="$('#slider-row${sliderRow}').remove();" data-toggle="tooltip" title="{{ __('design.button_remove') }}" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
      </td>
    </tr>`;
    $('#slider tbody').append(newRow);
  }

  function addSocmed() {
    var socmedRow = $('#socmed tbody tr').length;
    var newRow = `
    <tr id="socmed-row${socmedRow}">
      <td>
        <input type="text" name="design_socmed[${socmedRow}][title]" placeholder="{{ __('design.entry_title') }}" class="form-control"/>
      </td>
      <td>
        <input type="text" name="design_socmed[${socmedRow}][icon]" placeholder="{{ __('design.entry_icon') }}" class="form-control"/>
      </td>
      <td>
        <input type="text" name="design_socmed[${socmedRow}][url]" placeholder="{{ __('design.entry_url') }}" class="form-control"/>
      </td>
      <td class="text-center">
        <button type="button" onclick="$('#socmed-row${socmedRow}').remove();" data-toggle="tooltip" title="{{ __('design.button_remove') }}" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
      </td>
    </tr>`;
    $('#socmed tbody').append(newRow);
  }

  function addFooter() {
    var footerRow = $('#footer tbody tr').length;
    var newRow = `
    <tr id="footer-row${footerRow}">
      <td>
        <div class="input-group-icon input-group">
          <div class="input-icon">
            <i class="fa fa-paperclip font-16"></i>
          </div>
          <select name="design_footer[${footerRow}][page_id]" class="form-control form-select">
          @foreach ($data['pages'] as $page)
            <option value="{{ $page->page_id }}">{{ $page->title }}</option>
          @endforeach
          </select>
        </div>
      </td>
      <td class="text-center">
        <button type="button" onclick="$('#footer-row${footerRow}').remove();" data-toggle="tooltip" title="{{ __('design.button_remove') }}" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
      </td>
    </tr>`;
    $('#footer tbody').append(newRow);
  }

  $('#button-save').on('click', function() {
    refreshEditor();
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("design.save") }}',
      type: 'post',
      data: $('#form-design').serialize(),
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
            $('#form-design').prepend(`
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
            } else if (element.hasClass('ul-list')) {
              $(element).after('<div class="text-danger pl-2 pb-2">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-design').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            // window.location.href = "{{ route('design') }}";
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-design').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + xhr.responseText + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

  $('#button-send').click(function () {
    var button = $(this);
    var last = button.html();

    $.ajax({
      url: '{{ route("email.send") }}',
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        receiver: $('#input-receiver').val(),
        subject: $('#input-subject').val(),
        message: $('#input-message').val()
      },
      beforeSend: function() {
        button.html(button.attr("data-loading-text"));
        button.prop('disabled', true);
      },
      complete: function() {
        button.html(last);
        button.prop('disabled', false);
      },
      success: function (json) {
        $('#div-warning').remove();
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');
        
        if (json['status'] == 'error') {
          if (json['message']) {
            $('#form-design').prepend(`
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
            } else if (element.hasClass('ul-list')) {
              $(element).after('<div class="text-danger pl-2 pb-2">' + json['error'][i] + '</div>');
            } else {
              $(element).after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().addClass('has-error');
          $('#form-design').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json.message,
            showConfirmButton: false,
            timer: 1500
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-design').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + xhr.responseText + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

  $('#input-page').on('change', function(event) {
    $('#input-href').val($(this).val());
    $('.popover-page').popover('hide');
  });

  $('#button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('dashboard.index') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

  $('#button-section').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("design.savesection") }}',
      type: 'post',
      data: $('#form-section').serialize(),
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
            $('#form-section').prepend(`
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
            } else if (element.hasClass('ul-list')) {
              $(element).after('<div class="text-danger pl-2 pb-2">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-section').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            $('#modal-section').modal('hide');
            location.reload();
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-section').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + xhr.responseText + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

</script>

@endpush
