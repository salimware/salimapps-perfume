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
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-whatsapp-tab" data-bs-toggle="pill" href="#tab-whatsapp" role="tab" aria-controls="pills-whatsapp" aria-selected="false"><i class="fab fa-whatsapp"></i> {{ __('design.tab_whatsapp') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-announcement-tab" data-bs-toggle="pill" href="#tab-announcement" role="tab" aria-controls="pills-announcement" aria-selected="false"><i class="fa fa-bullhorn"></i> {{ __('design.tab_announcement') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-cookie-tab" data-bs-toggle="pill" href="#tab-cookie" role="tab" aria-controls="pills-cookie" aria-selected="false"><i class="fa fa-shield-alt"></i> {{ __('design.tab_cookie') }}</a>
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
                          @php
                            $secType = $section->section_type ?? 'html';
                            $typeBadge = match($secType) {
                              'cta' => '<span class="badge bg-primary text-white ms-2">CTA</span>',
                              'features' => '<span class="badge bg-info text-dark ms-2">Fitur</span>',
                              'latest_posts' => '<span class="badge bg-success text-white ms-2">Blog</span>',
                              'faq' => '<span class="badge bg-warning text-dark ms-2">FAQ</span>',
                              'testimonials' => '<span class="badge text-white ms-2" style="background-color: #6f42c1;">Testimoni</span>',
                              'clients' => '<span class="badge text-white ms-2" style="background-color: #0d6efd;">Klien</span>',
                              default => '<span class="badge bg-secondary text-white ms-2">HTML</span>',
                            };
                          @endphp
                          <li data-id="{{ $section->section_id }}" class="list-group-item">{{ $section->section_name }} {!! $typeBadge !!}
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

                <div class="tab-pane" id="tab-whatsapp" role="tabpanel" aria-labelledby="pills-whatsapp-tab">
                  <fieldset>
                    <legend class="mb-3"><i class="fab fa-whatsapp text-success me-1"></i> {{ __('design.text_whatsapp_config') }}</legend>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="toggle-whatsapp-status">{{ __('design.entry_whatsapp_status') }}</label>
                      <div class="col-sm-10">
                        <div class="form-check form-switch form-switch-md d-flex align-items-center ps-0">
                          <input type="hidden" name="config_whatsapp_status" id="input-whatsapp-status" value="{{ $data['config_whatsapp_status'] == '1' ? '1' : '0' }}">
                          <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="toggle-whatsapp-status" style="width: 2.8rem; height: 1.5rem; cursor: pointer;" {{ $data['config_whatsapp_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold {{ $data['config_whatsapp_status'] == '1' ? 'text-success' : 'text-muted' }}" id="label-whatsapp-status" for="toggle-whatsapp-status" style="cursor: pointer; user-select: none;">
                            <i class="fa fa-power-off me-1"></i> <span>{{ $data['config_whatsapp_status'] == '1' ? __('design.text_enabled') : __('design.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-whatsapp-phone">{{ __('design.entry_whatsapp_phone') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fab fa-whatsapp font-16"></i>
                          </div>
                          <input type="text" name="config_whatsapp_phone" value="{{ $data['config_whatsapp_phone'] }}" placeholder="6281234567890" id="input-whatsapp-phone" class="form-control"/>
                        </div>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('design.help_whatsapp_phone') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-whatsapp-title">{{ __('design.entry_whatsapp_title') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-user font-16"></i>
                          </div>
                          <input type="text" name="config_whatsapp_title" value="{{ $data['config_whatsapp_title'] }}" placeholder="Customer Support" id="input-whatsapp-title" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-whatsapp-description">{{ __('design.entry_whatsapp_description') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-whatsapp-description" name="config_whatsapp_description" class="form-control" rows="3" placeholder="Halo! Ada yang bisa kami bantu?">{{ $data['config_whatsapp_description'] }}</textarea>
                        <small class="text-muted">Pesan sambutan yang tampil di dalam gelembung obrolan jendela popup.</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-whatsapp-message">{{ __('design.entry_whatsapp_message') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-whatsapp-message" name="config_whatsapp_message" class="form-control" rows="3" placeholder="Halo Admin, saya tertarik dengan informasi di website.">{{ $data['config_whatsapp_message'] }}</textarea>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('design.help_whatsapp_message') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-whatsapp-position">{{ __('design.entry_whatsapp_position') }}</label>
                      <div class="col-sm-10">
                        <select name="config_whatsapp_position" id="input-whatsapp-position" class="form-control form-select">
                          <option value="right" {{ $data['config_whatsapp_position'] == 'right' ? 'selected' : '' }}>{{ __('design.text_whatsapp_position_right') }}</option>
                          <option value="left" {{ $data['config_whatsapp_position'] == 'left' ? 'selected' : '' }}>{{ __('design.text_whatsapp_position_left') }}</option>
                        </select>
                      </div>
                    </div>
                  </fieldset>
                </div>

                <div class="tab-pane" id="tab-announcement" role="tabpanel" aria-labelledby="pills-announcement-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('design.text_announcement_config') }}</legend>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="toggle-announcement-status">{{ __('design.entry_announcement_status') }}</label>
                      <div class="col-sm-10">
                        <div class="form-check form-switch d-inline-flex align-items-center" style="gap: 10px; padding-left: 2.5em;">
                          <input type="hidden" name="config_announcement_status" id="input-announcement-status" value="{{ $data['config_announcement_status'] }}">
                          <input class="form-check-input" type="checkbox" id="toggle-announcement-status" style="width: 2.5em; height: 1.3em; cursor: pointer;" {{ $data['config_announcement_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_announcement_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-announcement-status" id="label-announcement-status" style="cursor: pointer; user-select: none;">
                            <span>{{ $data['config_announcement_status'] == '1' ? __('design.text_enabled') : __('design.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-announcement-text">{{ __('design.entry_announcement_text') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-announcement-text" name="config_announcement_text" class="form-control" rows="2" placeholder="🎉 Promo Spesial: Dapatkan diskon 20% untuk semua layanan hari ini!">{{ $data['config_announcement_text'] }}</textarea>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('design.help_announcement_text') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-announcement-link">{{ __('design.entry_announcement_link') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_announcement_link" value="{{ $data['config_announcement_link'] }}" placeholder="https://... atau /page/promo" id="input-announcement-link" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-announcement-link-text">{{ __('design.entry_announcement_link_text') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_announcement_link_text" value="{{ $data['config_announcement_link_text'] }}" placeholder="Pelajari Selengkapnya" id="input-announcement-link-text" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-announcement-bg">{{ __('design.entry_announcement_bg') }}</label>
                      <div class="col-sm-4">
                        <input type="color" name="config_announcement_bg" value="{{ $data['config_announcement_bg'] }}" id="input-announcement-bg" class="form-control form-control-color" style="height: 38px; width: 100%; max-width: 120px;"/>
                      </div>
                      <label class="col-sm-2 control-label" for="input-announcement-color">{{ __('design.entry_announcement_color') }}</label>
                      <div class="col-sm-4">
                        <input type="color" name="config_announcement_color" value="{{ $data['config_announcement_color'] }}" id="input-announcement-color" class="form-control form-control-color" style="height: 38px; width: 100%; max-width: 120px;"/>
                      </div>
                    </div>
                  </fieldset>
                </div>

                <div class="tab-pane" id="tab-cookie" role="tabpanel" aria-labelledby="pills-cookie-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('design.text_cookie_config') }}</legend>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="toggle-cookie-status">{{ __('design.entry_cookie_status') }}</label>
                      <div class="col-sm-10">
                        <div class="form-check form-switch d-inline-flex align-items-center" style="gap: 10px; padding-left: 2.5em;">
                          <input type="hidden" name="config_cookie_consent_status" id="input-cookie-status" value="{{ $data['config_cookie_consent_status'] }}">
                          <input class="form-check-input" type="checkbox" id="toggle-cookie-status" style="width: 2.5em; height: 1.3em; cursor: pointer;" {{ $data['config_cookie_consent_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_cookie_consent_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-cookie-status" id="label-cookie-status" style="cursor: pointer; user-select: none;">
                            <span>{{ $data['config_cookie_consent_status'] == '1' ? __('design.text_enabled') : __('design.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-cookie-text">{{ __('design.entry_cookie_text') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-cookie-text" name="config_cookie_consent_text" class="form-control" rows="3" placeholder="Kami menggunakan cookie untuk memastikan Anda mendapatkan pengalaman terbaik di situs web kami.">{{ $data['config_cookie_consent_text'] }}</textarea>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-cookie-btn">{{ __('design.entry_cookie_btn') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_cookie_consent_btn" value="{{ $data['config_cookie_consent_btn'] }}" placeholder="Saya Setuju" id="input-cookie-btn" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-cookie-policy-url">{{ __('design.entry_cookie_policy_url') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_cookie_consent_policy_url" value="{{ $data['config_cookie_consent_policy_url'] }}" placeholder="/page/kebijakan-privasi" id="input-cookie-policy-url" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-cookie-policy-text">{{ __('design.entry_cookie_policy_text') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_cookie_consent_policy_text" value="{{ $data['config_cookie_consent_policy_text'] }}" placeholder="Kebijakan Privasi" id="input-cookie-policy-text" class="form-control"/>
                      </div>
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
          <div class="form-group mb-3">
            <label class="col-sm-12 control-label mb-2" for="select-section-type">Tipe Komponen Section</label>
            <div class="col-sm-12">
              <div class="input-group-icon">
                <div class="input-icon">
                  <i class="fa fa-solid fa-shapes font-16"></i>
                </div>
                <select name="design_section_type" id="select-section-type" class="form-select">
                  <option value="html">HTML Kustom (Rich Text / Summernote)</option>
                  <option value="cta">Call-to-Action (Banner Ajakan / Promosi)</option>
                  <option value="features">Grid Fitur &amp; Layanan (Icon Box)</option>
                  <option value="latest_posts">Artikel &amp; Berita Terbaru (Blog Otomatis)</option>
                  <option value="faq">FAQ (Tanya Jawab Accordion)</option>
                  <option value="testimonials">Testimoni Klien (Slider Carousel)</option>
                  <option value="clients">Logo Klien &amp; Partner (Showcase / Grid Logo)</option>
                </select>
              </div>
              <small class="form-text text-muted">Pilih tipe komponen untuk menyesuaikan tampilan section di beranda.</small>
            </div>
          </div>
          <div class="form-group mb-3">
            <label class="col-sm-12 control-label mb-2" for="input-section-title">{{ __('design.entry_about_title') }}</label>
            <div class="col-sm-12">
              <div class="input-group-icon">
                <div class="input-icon">
                  <i class="fa fa-solid fa-heading font-16"></i>
                </div>
                <input type="text" name="design_section_title" value="" placeholder="{{ __('design.entry_about_title') }}" id="input-section-title" class="form-control"/>
              </div>
            </div>
          </div>
          <hr>

          {{-- PANE 1: HTML Kustom --}}
          <div id="pane-section-html" class="section-pane">
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="input-section-content">{{ __('design.entry_about_content') }}</label>
              <div class="col-sm-12">
                <textarea class="summernote" name="design_section_content" data-toggle="summernote" data-lang="id-ID" id="input-section-content"></textarea>
              </div>
            </div>
          </div>

          {{-- PANE 2: CTA (Call-to-Action) --}}
          <div id="pane-section-cta" class="section-pane" style="display: none;">
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="input-cta-subtitle">Sub-judul / Deskripsi Banner</label>
              <div class="col-sm-12">
                <textarea name="cta_subtitle" id="input-cta-subtitle" class="form-control" rows="2" placeholder="Contoh: Mulai transformasi digital bisnis Anda bersama solusi terbaik kami."></textarea>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label class="control-label mb-2" for="input-cta-button-text">Teks Tombol</label>
                <input type="text" name="cta_button_text" id="input-cta-button-text" class="form-control" placeholder="Contoh: Mulai Sekarang" value="Mulai Sekarang">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label class="control-label mb-2" for="input-cta-button-url">Link URL Tombol</label>
                <input type="text" name="cta_button_url" id="input-cta-button-url" class="form-control" placeholder="Contoh: /kontak atau https://wa.me/..." value="#">
              </div>
            </div>
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="select-cta-bg">Tema Warna Latar Belakang</label>
              <div class="col-sm-12">
                <select name="cta_bg_color" id="select-cta-bg" class="form-select">
                  <option value="primary">Primary (Biru SalimApps)</option>
                  <option value="dark">Dark (Gelap Modern)</option>
                  <option value="success">Success / WhatsApp Green (Gradasi Hijau)</option>
                  <option value="light">Light (Abu-abu Terang Bersih)</option>
                </select>
              </div>
            </div>
          </div>

          {{-- PANE 3: Fitur & Layanan (Icon Box Grid) --}}
          <div id="pane-section-features" class="section-pane" style="display: none;">
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="input-features-subtitle">Sub-judul / Pengantar Grid Fitur</label>
              <div class="col-sm-12">
                <input type="text" name="features_subtitle" id="input-features-subtitle" class="form-control" placeholder="Contoh: Fitur unggulan terbaik yang kami rancang untuk kemudahan Anda">
              </div>
            </div>
            <div class="form-group mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                <label class="control-label mb-0 fw-bold">Daftar Item Fitur</label>
                <button type="button" class="btn btn-primary btn-sm" id="btn-add-feature"><i class="fa fa-plus me-1"></i> Tambah Item Fitur</button>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle" id="table-features">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 25%;">Icon Class</th>
                      <th style="width: 30%;">Judul Fitur</th>
                      <th>Deskripsi</th>
                      <th style="width: 50px;" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Item fitur ditambahkan via script JS -->
                  </tbody>
                </table>
              </div>
              <small class="text-muted">Gunakan class FontAwesome (misal: <code>fa-solid fa-star</code>, <code>fa-solid fa-shield-halved</code>, <code>fa-solid fa-bolt</code>, <code>fa-solid fa-rocket</code>).</small>
            </div>
          </div>

          {{-- PANE 4: Artikel / Blog Terbaru --}}
          <div id="pane-section-latest_posts" class="section-pane" style="display: none;">
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="input-posts-subtitle">Sub-judul / Pengantar Blog</label>
              <div class="col-sm-12">
                <input type="text" name="posts_subtitle" id="input-posts-subtitle" class="form-control" placeholder="Contoh: Temukan kabar terbaru, wawasan, dan panduan praktis dari kami">
              </div>
            </div>
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="select-posts-count">Jumlah Postingan Ditampilkan</label>
              <div class="col-sm-12">
                <select name="posts_count" id="select-posts-count" class="form-select">
                  <option value="3">3 Postingan (1 Baris)</option>
                  <option value="6">6 Postingan (2 Baris)</option>
                  <option value="9">9 Postingan (3 Baris)</option>
                </select>
                <small class="form-text text-muted">Sistem secara dinamis memuat artikel aktif terbaru dari basis data.</small>
              </div>
            </div>
          </div>

          {{-- PANE 5: FAQ (Tanya Jawab Accordion) --}}
          <div id="pane-section-faq" class="section-pane" style="display: none;">
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="input-faq-subtitle">Sub-judul / Pengantar FAQ</label>
              <div class="col-sm-12">
                <input type="text" name="faq_subtitle" id="input-faq-subtitle" class="form-control" placeholder="Contoh: Temukan jawaban cepat atas pertanyaan yang sering diajukan">
              </div>
            </div>
            <div class="form-group mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                <label class="control-label mb-0 fw-bold">Daftar Pertanyaan &amp; Jawaban</label>
                <button type="button" class="btn btn-warning btn-sm" id="btn-add-faq"><i class="fa fa-plus me-1"></i> Tambah Pertanyaan</button>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle" id="table-faq">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 40%;">Pertanyaan</th>
                      <th>Jawaban</th>
                      <th style="width: 50px;" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Item FAQ ditambahkan via script JS -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          {{-- PANE 6: Testimoni Klien --}}
          <div id="pane-section-testimonials" class="section-pane" style="display: none;">
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="input-testimonials-subtitle">Sub-judul / Pengantar Testimoni</label>
              <div class="col-sm-12">
                <input type="text" name="testimonials_subtitle" id="input-testimonials-subtitle" class="form-control" placeholder="Contoh: Apa kata mereka tentang pengalaman dan solusi kami">
              </div>
            </div>
            <div class="form-group mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                <label class="control-label mb-0 fw-bold">Daftar Testimoni Klien</label>
                <button type="button" class="btn btn-primary btn-sm" id="btn-add-testimonial"><i class="fa fa-plus me-1"></i> Tambah Testimoni</button>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle" id="table-testimonials">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 25%;">Nama Klien</th>
                      <th style="width: 20%;">Peran / Instansi</th>
                      <th style="width: 15%;">Rating (1-5)</th>
                      <th>Isi Ulasan</th>
                      <th style="width: 50px;" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Item Testimoni ditambahkan via script JS -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          {{-- PANE 7: Logo Klien & Partner --}}
          <div id="pane-section-clients" class="section-pane" style="display: none;">
            <div class="form-group mb-3">
              <label class="col-sm-12 control-label mb-2" for="input-clients-subtitle">Sub-judul / Pengantar Klien</label>
              <div class="col-sm-12">
                <input type="text" name="clients_subtitle" id="input-clients-subtitle" class="form-control" placeholder="Contoh: Dipercaya oleh berbagai perusahaan dan institusi terkemuka">
              </div>
            </div>
            <div class="form-group mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                <label class="control-label mb-0 fw-bold">Daftar Klien &amp; Logo</label>
                <button type="button" class="btn btn-primary btn-sm" id="btn-add-client"><i class="fa fa-plus me-1"></i> Tambah Klien</button>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle" id="table-clients">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 140px;" class="text-center">Logo Klien</th>
                      <th style="width: 35%;">Nama Klien / Perusahaan</th>
                      <th>Tautan Website (Opsional)</th>
                      <th style="width: 50px;" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Item Klien ditambahkan via script JS -->
                  </tbody>
                </table>
              </div>
              <small class="text-muted">Klik thumbnail logo untuk memilih dari File Manager atau gunakan tombol upload untuk unggah gambar langsung.</small>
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

  let featureRowIndex = 0;
  let faqRowIndex = 0;
  let testimonialRowIndex = 0;
  let clientRowIndex = 0;

  function switchSectionPane(type) {
    $('.section-pane').hide();
    if (type === 'cta') {
      $('#pane-section-cta').show();
    } else if (type === 'features') {
      $('#pane-section-features').show();
    } else if (type === 'latest_posts') {
      $('#pane-section-latest_posts').show();
    } else if (type === 'faq') {
      $('#pane-section-faq').show();
    } else if (type === 'testimonials') {
      $('#pane-section-testimonials').show();
    } else if (type === 'clients') {
      $('#pane-section-clients').show();
    } else {
      $('#pane-section-html').show();
    }
  }

  $('#select-section-type').on('change', function() {
    switchSectionPane($(this).val());
  });

  function addFeatureRow(icon = 'fa-solid fa-star', title = '', description = '') {
    var rowHtml = `
    <tr id="feature-row-${featureRowIndex}">
      <td>
        <input type="text" name="features[${featureRowIndex}][icon]" value="${icon}" class="form-control form-control-sm" placeholder="fa-solid fa-star">
      </td>
      <td>
        <input type="text" name="features[${featureRowIndex}][title]" value="${title}" class="form-control form-control-sm" placeholder="Nama Fitur">
      </td>
      <td>
        <input type="text" name="features[${featureRowIndex}][description]" value="${description}" class="form-control form-control-sm" placeholder="Deskripsi singkat">
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm" onclick="$('#feature-row-${featureRowIndex}').remove()"><i class="fa fa-trash"></i></button>
      </td>
    </tr>`;
    $('#table-features tbody').append(rowHtml);
    featureRowIndex++;
  }

  $('#btn-add-feature').on('click', function() {
    addFeatureRow('fa-solid fa-check', '', '');
  });

  function addFaqRow(question = '', answer = '') {
    var safeQ = (question || '').replace(/"/g, '&quot;');
    var rowHtml = `
    <tr id="faq-row-${faqRowIndex}">
      <td>
        <input type="text" name="faq[${faqRowIndex}][question]" value="${safeQ}" class="form-control form-control-sm" placeholder="Pertanyaan">
      </td>
      <td>
        <textarea name="faq[${faqRowIndex}][answer]" class="form-control form-control-sm" rows="2" placeholder="Jawaban">${answer || ''}</textarea>
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm" onclick="$('#faq-row-${faqRowIndex}').remove()"><i class="fa fa-trash"></i></button>
      </td>
    </tr>`;
    $('#table-faq tbody').append(rowHtml);
    faqRowIndex++;
  }

  $('#btn-add-faq').on('click', function() {
    addFaqRow('', '');
  });

  function addTestimonialRow(name = '', role = '', quote = '', rating = 5) {
    var safeN = (name || '').replace(/"/g, '&quot;');
    var safeR = (role || '').replace(/"/g, '&quot;');
    var r = parseInt(rating) || 5;
    var rowHtml = `
    <tr id="testimonial-row-${testimonialRowIndex}">
      <td>
        <input type="text" name="testimonials[${testimonialRowIndex}][name]" value="${safeN}" class="form-control form-control-sm" placeholder="Nama Klien">
      </td>
      <td>
        <input type="text" name="testimonials[${testimonialRowIndex}][role]" value="${safeR}" class="form-control form-control-sm" placeholder="Jabatan / Perusahaan">
      </td>
      <td>
        <select name="testimonials[${testimonialRowIndex}][rating]" class="form-select form-select-sm">
          <option value="5" ${r === 5 ? 'selected' : ''}>â­â­â­â­â­ (5)</option>
          <option value="4" ${r === 4 ? 'selected' : ''}>â­â­â­â­ (4)</option>
          <option value="3" ${r === 3 ? 'selected' : ''}>â­â­â­ (3)</option>
          <option value="2" ${r === 2 ? 'selected' : ''}>â­â­ (2)</option>
          <option value="1" ${r === 1 ? 'selected' : ''}>â­ (1)</option>
        </select>
      </td>
      <td>
        <textarea name="testimonials[${testimonialRowIndex}][quote]" class="form-control form-control-sm" rows="2" placeholder="Isi ulasan">${quote || ''}</textarea>
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm" onclick="$('#testimonial-row-${testimonialRowIndex}').remove()"><i class="fa fa-trash"></i></button>
      </td>
    </tr>`;
    $('#table-testimonials tbody').append(rowHtml);
    testimonialRowIndex++;
  }

  $('#btn-add-testimonial').on('click', function() {
    addTestimonialRow('', '', '', 5);
  });

  function addClientRow(name = '', image = '', url = '#') {
    var placeholder = '{{ $data["placeholder"] ?? asset("uploads/images/no-image.png") }}';
    var imgSrc = image ? (image.startsWith('http') ? image : '/storage/' + image) : placeholder;
    var rowHtml = `
    <tr id="client-row-${clientRowIndex}">
      <td class="text-center">
        <div class="d-flex align-items-center justify-content-center gap-1">
          <a href="#" id="thumb-client-${clientRowIndex}" data-bs-toggle="image" class="img-thumbnail thumb-image p-1" title="Pilih dari File Manager">
            <img src="${imgSrc}" alt="" data-placeholder="${placeholder}" style="width: 65px; height: 40px; object-fit: contain;"/>
          </a>
          <input type="hidden" name="clients[${clientRowIndex}][image]" value="${image}" id="input-client-${clientRowIndex}" />
          <label class="btn btn-sm btn-outline-secondary mb-0 p-1 px-2" title="Upload Langsung" style="cursor: pointer;">
            <i class="fa fa-upload"></i>
            <input type="file" class="client-file-input" data-index="${clientRowIndex}" accept="image/*" style="display: none;">
          </label>
        </div>
      </td>
      <td>
        <input type="text" name="clients[${clientRowIndex}][name]" value="${name}" class="form-control form-control-sm" placeholder="Nama Perusahaan / Klien">
      </td>
      <td>
        <input type="text" name="clients[${clientRowIndex}][url]" value="${url}" class="form-control form-control-sm" placeholder="https://contoh.com">
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm" onclick="$('#client-row-${clientRowIndex}').remove()"><i class="fa fa-trash"></i></button>
      </td>
    </tr>`;
    $('#table-clients tbody').append(rowHtml);
    clientRowIndex++;
  }

  $('#btn-add-client').on('click', function() {
    addClientRow('', '', '#');
  });

  $(document).on('change', '.client-file-input', function() {
    var input = this;
    if (!input.files || !input.files[0]) return;
    var index = $(input).data('index');
    var formData = new FormData();
    formData.append('image', input.files[0]);
    formData.append('_token', '{{ csrf_token() }}');

    var $thumb = $('#thumb-client-' + index);
    $thumb.find('img').css('opacity', '0.3');

    $.ajax({
      url: '{{ route("design.upload.image") }}',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(res) {
        if (res.status === 'success') {
          var savedPath = res.path || res.url;
          $('#input-client-' + index).val(savedPath);
          $thumb.find('img').attr('src', res.url).css('opacity', '1');
        } else {
          $thumb.find('img').css('opacity', '1');
          alert(res.message || 'Gagal mengupload logo');
        }
      },
      error: function() {
        $thumb.find('img').css('opacity', '1');
        alert('Gagal mengupload gambar');
      }
    });
  });

  function resetSectionModal() {
    $('#input-section-id').val('');
    $('#input-section-title').val('');
    $('#select-section-type').val('html');
    switchSectionPane('html');

    // Reset Summernote HTML
    if ($('#input-section-content').summernote) {
      $('#input-section-content').summernote('code', '');
    } else {
      $('#input-section-content').val('');
    }

    // Reset CTA
    $('#input-cta-subtitle').val('');
    $('#input-cta-button-text').val('Mulai Sekarang');
    $('#input-cta-button-url').val('#');
    $('#select-cta-bg').val('primary');

    // Reset Features
    $('#input-features-subtitle').val('');
    $('#table-features tbody').empty();
    featureRowIndex = 0;
    addFeatureRow('fa-solid fa-bolt', 'Cepat & Responsif', 'Performa website cepat dan optimal di semua perangkat.');
    addFeatureRow('fa-solid fa-shield-halved', 'Aman & Terpercaya', 'Keamanan data terjamin dengan standar proteksi modern.');
    addFeatureRow('fa-solid fa-headset', 'Dukungan 24/7', 'Bantuan tim teknis profesional siap melayani Anda.');

    // Reset Posts
    $('#input-posts-subtitle').val('');
    $('#select-posts-count').val('3');

    // Reset FAQ
    $('#input-faq-subtitle').val('');
    $('#table-faq tbody').empty();
    faqRowIndex = 0;
    addFaqRow('Bagaimana cara memesan layanan kami?', 'Anda dapat menghubungi kami melalui formulir kontak atau langsung via WhatsApp.');
    addFaqRow('Berapa lama proses pengerjaan proyek?', 'Waktu pengerjaan bergantung pada kompleksitas modul, rata-rata 1 hingga 4 minggu.');

    // Reset Testimonials
    $('#input-testimonials-subtitle').val('');
    $('#table-testimonials tbody').empty();
    testimonialRowIndex = 0;
    addTestimonialRow('Budi Santoso', 'CEO, PT Maju Bersama', 'SalimApps sangat membantu mempercepat transformasi digital sistem perusahaan kami.', 5);
    addTestimonialRow('Siti Rahma', 'Founder, Kreasi Digital', 'Tampilan responsif, modern, dan didukung tim support yang sangat responsif.', 5);

    // Reset Clients
    $('#input-clients-subtitle').val('');
    $('#table-clients tbody').empty();
    clientRowIndex = 0;
    addClientRow('PT Telekomunikasi Indonesia', '', '#');
    addClientRow('Bank Mandiri', '', '#');
    addClientRow('Astra International', '', '#');
    addClientRow('Pertamina', '', '#');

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
        var secType = json['type'] || 'html';
        $('#select-section-type').val(secType);
        switchSectionPane(secType);

        if (secType === 'html') {
          $('#input-section-content').summernote("code", json['content'] || '');
        } else if (secType === 'cta' && json['data']) {
          $('#input-cta-subtitle').val(json['data']['subtitle'] || '');
          $('#input-cta-button-text').val(json['data']['button_text'] || 'Mulai Sekarang');
          $('#input-cta-button-url').val(json['data']['button_url'] || '#');
          $('#select-cta-bg').val(json['data']['bg_color'] || 'primary');
        } else if (secType === 'features') {
          $('#table-features tbody').empty();
          featureRowIndex = 0;
          if (json['data']) {
            $('#input-features-subtitle').val(json['data']['subtitle'] || '');
            var items = json['data']['items'] || [];
            if (items.length > 0) {
              items.forEach(function(item) {
                addFeatureRow(item.icon, item.title, item.description);
              });
            } else {
              addFeatureRow('fa-solid fa-check', '', '');
            }
          } else {
            addFeatureRow('fa-solid fa-check', '', '');
          }
        } else if (secType === 'latest_posts' && json['data']) {
          $('#input-posts-subtitle').val(json['data']['subtitle'] || '');
          $('#select-posts-count').val(json['data']['post_count'] || 3);
        } else if (secType === 'faq') {
          $('#table-faq tbody').empty();
          faqRowIndex = 0;
          if (json['data']) {
            $('#input-faq-subtitle').val(json['data']['subtitle'] || '');
            var faqItems = json['data']['items'] || [];
            if (faqItems.length > 0) {
              faqItems.forEach(function(item) {
                addFaqRow(item.question, item.answer);
              });
            } else {
              addFaqRow('', '');
            }
          } else {
            addFaqRow('', '');
          }
        } else if (secType === 'testimonials') {
          $('#table-testimonials tbody').empty();
          testimonialRowIndex = 0;
          if (json['data']) {
            $('#input-testimonials-subtitle').val(json['data']['subtitle'] || '');
            var tItems = json['data']['items'] || [];
            if (tItems.length > 0) {
              tItems.forEach(function(item) {
                addTestimonialRow(item.name, item.role, item.quote, item.rating || 5);
              });
            } else {
              addTestimonialRow('', '', '', 5);
            }
          } else {
            addTestimonialRow('', '', '', 5);
          }
        } else if (secType === 'clients') {
          $('#table-clients tbody').empty();
          clientRowIndex = 0;
          if (json['data']) {
            $('#input-clients-subtitle').val(json['data']['subtitle'] || '');
            var cItems = json['data']['items'] || [];
            if (cItems.length > 0) {
              cItems.forEach(function(item) {
                addClientRow(item.name, item.image, item.url || '#');
              });
            } else {
              addClientRow('', '', '#');
            }
          } else {
            addClientRow('', '', '#');
          }
        }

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

  $('#toggle-whatsapp-status').on('change', function() {
    var isChecked = $(this).is(':checked');
    if (isChecked) {
      $('#input-whatsapp-status').val('1');
      $('#label-whatsapp-status')
        .removeClass('text-muted')
        .addClass('text-success')
        .find('span')
        .text('{{ __("design.text_enabled") }}');
    } else {
      $('#input-whatsapp-status').val('0');
      $('#label-whatsapp-status')
        .removeClass('text-success')
        .addClass('text-muted')
        .find('span')
        .text('{{ __("design.text_disabled") }}');
    }
  });

  $('#toggle-announcement-status').on('change', function() {
    var isChecked = $(this).is(':checked');
    if (isChecked) {
      $('#input-announcement-status').val('1');
      $('#label-announcement-status')
        .removeClass('text-muted')
        .addClass('text-success')
        .find('span')
        .text('{{ __("design.text_enabled") }}');
    } else {
      $('#input-announcement-status').val('0');
      $('#label-announcement-status')
        .removeClass('text-success')
        .addClass('text-muted')
        .find('span')
        .text('{{ __("design.text_disabled") }}');
    }
  });

  $('#toggle-cookie-status').on('change', function() {
    var isChecked = $(this).is(':checked');
    if (isChecked) {
      $('#input-cookie-status').val('1');
      $('#label-cookie-status')
        .removeClass('text-muted')
        .addClass('text-success')
        .find('span')
        .text('{{ __("design.text_enabled") }}');
    } else {
      $('#input-cookie-status').val('0');
      $('#label-cookie-status')
        .removeClass('text-success')
        .addClass('text-muted')
        .find('span')
        .text('{{ __("design.text_disabled") }}');
    }
  });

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
            var element = $('#input-' + i.replace(/_/g, '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else if (element.hasClass('ul-list')) {
              $(element).after('<div class="text-danger pl-2 pb-2">' + json['error'][i] + '</div>');
            } else if (element.length) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else {
              $('#form-section').prepend(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['error'][i] + `</div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              `);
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
            var element = $('#input-' + i.replace(/_/g, '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else if (element.hasClass('ul-list')) {
              $(element).after('<div class="text-danger pl-2 pb-2">' + json['error'][i] + '</div>');
            } else if (element.length) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else {
              $('#form-section').prepend(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['error'][i] + `</div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              `);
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
