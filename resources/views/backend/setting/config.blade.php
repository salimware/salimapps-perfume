@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .form-switch .form-check-input:checked {
    background-color: #25d366;
    border-color: #25d366;
  }
  .form-switch .form-check-input:focus {
    box-shadow: 0 0 0 0.25rem rgba(37, 211, 102, 0.25);
    border-color: #25d366;
  }
  .form-switch .form-check-input {
    transition: background-position .2s ease-in-out, background-color .2s ease-in-out;
  }
</style>
@endpush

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
            <form action="#" method="post" enctype="multipart/form-data" id="form-config">
              @csrf
              <ul class="nav nav-tabs tabs-line" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <a class="nav-link active" id="pills-general-tab" data-bs-toggle="pill" href="#tab-general" role="tab" aria-controls="pills-general" aria-selected="true"><i class="fa fa-cubes"></i> {{ __('config.tab_general') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-mail-tab" data-bs-toggle="pill" href="#tab-mail" role="tab" aria-controls="pills-mail" aria-selected="false"><i class="fa fa-envelope-open"></i> {{ __('config.tab_email') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-whatsapp-tab" data-bs-toggle="pill" href="#tab-whatsapp" role="tab" aria-controls="pills-whatsapp" aria-selected="false"><i class="fab fa-whatsapp"></i> {{ __('config.tab_whatsapp') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-announcement-tab" data-bs-toggle="pill" href="#tab-announcement" role="tab" aria-controls="pills-announcement" aria-selected="false"><i class="fa fa-bullhorn"></i> {{ __('config.tab_announcement') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-cookie-tab" data-bs-toggle="pill" href="#tab-cookie" role="tab" aria-controls="pills-cookie" aria-selected="false"><i class="fa fa-shield-alt"></i> {{ __('config.tab_cookie') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-captcha-tab" data-bs-toggle="pill" href="#tab-captcha" role="tab" aria-controls="pills-captcha" aria-selected="false"><i class="fa fa-robot"></i> {{ __('config.tab_captcha') }}</a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-analytics-tab" data-bs-toggle="pill" href="#tab-analytics" role="tab" aria-controls="pills-analytics" aria-selected="false"><i class="fa fa-line-chart"></i> {{ __('config.tab_analytics') }}</a>
                </li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane active" id="tab-general" role="tabpanel" aria-labelledby="content-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('config.text_company_info') }}</legend>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-company">{{ __('config.entry_company') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-bank font-16"></i>
                          </div>
                          <input type="text" name="config_company" value="{{ $data['config_company'] }}" placeholder="{{ __('config.entry_company') }}" id="input-company" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-phone">{{ __('config.entry_phone') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-phone font-16"></i>
                          </div>
                          <input type="text" name="config_phone" value="{{ $data['config_phone'] }}" placeholder="{{ __('config.entry_phone') }}" id="input-phone" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email">{{ __('config.entry_email') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email" value="{{ $data['config_email'] }}" placeholder="{{ __('config.entry_email') }}" id="input-email" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-address">{{ __('config.entry_address') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-address" name="config_address" class="form-control" rows="4">{{ $data['config_address'] }}</textarea>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-description">{{ __('config.entry_description') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-description" name="config_description" class="form-control" rows="4">{{ $data['config_description'] }}</textarea>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-image">{{ __('config.entry_logo') }}</label>
                      <div class="col-sm-10">
                        <a href="" id="thumb-image" data-bs-toggle="image">
                          <img src="{{ $data['thumb'] }}" class="img-fluid img-thumbnail" width="150px" height="150px" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" />
                        </a>
                        <input type="hidden" name="config_image" value="{{ $data['config_image'] }}" id="input-image"/>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-favicon">{{ __('config.entry_favicon') }}</label>
                      <div class="col-sm-10">
                        <a href="" id="thumb-favicon" data-bs-toggle="image">
                          <img src="{{ $data['favicon'] }}" class="img-fluid img-thumbnail" width="90px" height="90px" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" />
                        </a>
                        <input type="hidden" name="config_favicon" value="{{ $data['config_favicon'] }}" id="input-favicon"/>
                      </div>
                    </div>
                  </fieldset>
                </div>
                <div class="tab-pane" id="tab-mail" role="tabpanel" aria-labelledby="content-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('config.text_email_config') }}</legend>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-engine">{{ __('config.entry_email_engine') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <select id="input-email-engine" name="config_email_engine" class="form-select">
                            <option value="smpt">SMPT</option>
                            <option value="mail">Mail</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-host">{{ __('config.entry_email_host') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email_host" value="{{ $data['config_email_host'] }}" placeholder="{{ __('config.entry_email_host') }}" id="input-email-host" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-port">{{ __('config.entry_email_post') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email_port" value="{{ $data['config_email_port'] }}" placeholder="{{ __('config.entry_email_post') }}" id="input-email-port" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-username">{{ __('config.entry_email_user') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email_username" value="{{ $data['config_email_username'] }}" placeholder="{{ __('config.entry_email_user') }}" id="input-email-username" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-password">{{ __('config.entry_email_password') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email_password" value="{{ $data['config_email_password'] }}" placeholder="{{ __('config.entry_email_password') }}" id="input-email-password" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-encryption">{{ __('config.entry_email_encrypt') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email_encryption" value="{{ $data['config_email_encryption'] }}" placeholder="{{ __('config.entry_email_encrypt') }}" id="input-email-encryption" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-address">{{ __('config.entry_email_address') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email_address" value="{{ $data['config_email_address'] }}" placeholder="{{ __('config.entry_email_address') }}" id="input-email-address" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-email-sender">{{ __('config.entry_email_sender') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="config_email_sender" value="{{ $data['config_email_sender'] }}" placeholder="{{ __('config.entry_email_sender') }}" id="input-email-sender" class="form-control"/>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                  <hr>
                  <fieldset>
                    <legend class="mb-3">{{ __('config.text_send_mail') }}</legend>
                    <div class="form-group row align-items-center mb-3">
                      <label class="col-sm-2 control-label" for="input-receiver">{{ __('config.entry_receiver') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="receiver" value="" placeholder="{{ __('config.entry_receiver') }}" id="input-receiver" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <div class="form-group row align-items-center mb-3">
                      <label class="col-sm-2 control-label" for="input-subject">{{ __('config.entry_subject') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-16"></i>
                          </div>
                          <input type="text" name="subject" value="" placeholder="{{ __('config.entry_subject') }}" id="input-subject" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <div class="form-group row mb-3">
                      <label class="col-sm-2 control-label" for="input-message">{{ __('config.entry_message') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-message" name="message" class="form-control" rows="4" placeholder="Masukkan pesan..."></textarea>
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="col-sm-2"></div>
                      <div class="col-sm-10">
                        <button id="button-send" data-toggle="tooltip" title="{{ __('config.button_send') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-warning" type="button">{{ __('config.button_send') }}</button>
                      </div>
                    </div>
                  </fieldset>
                </div>
                <div class="tab-pane" id="tab-whatsapp" role="tabpanel" aria-labelledby="pills-whatsapp-tab">
                  <fieldset>
                    <legend class="mb-3"><i class="fab fa-whatsapp text-success me-1"></i> {{ __('config.text_whatsapp_config') }}</legend>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="toggle-whatsapp-status">{{ __('config.entry_whatsapp_status') }}</label>
                      <div class="col-sm-10">
                        <div class="form-check form-switch form-switch-md d-flex align-items-center ps-0">
                          <input type="hidden" name="config_whatsapp_status" id="input-whatsapp-status" value="{{ $data['config_whatsapp_status'] == '1' ? '1' : '0' }}">
                          <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="toggle-whatsapp-status" style="width: 2.8rem; height: 1.5rem; cursor: pointer;" {{ $data['config_whatsapp_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold {{ $data['config_whatsapp_status'] == '1' ? 'text-success' : 'text-muted' }}" id="label-whatsapp-status" for="toggle-whatsapp-status" style="cursor: pointer; user-select: none;">
                            <i class="fa fa-power-off me-1"></i> <span>{{ $data['config_whatsapp_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-whatsapp-phone">{{ __('config.entry_whatsapp_phone') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fab fa-whatsapp font-16"></i>
                          </div>
                          <input type="text" name="config_whatsapp_phone" value="{{ $data['config_whatsapp_phone'] }}" placeholder="6281234567890" id="input-whatsapp-phone" class="form-control"/>
                        </div>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_whatsapp_phone') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-whatsapp-title">{{ __('config.entry_whatsapp_title') }}</label>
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
                      <label class="col-sm-2 control-label" for="input-whatsapp-description">{{ __('config.entry_whatsapp_description') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-whatsapp-description" name="config_whatsapp_description" class="form-control" rows="3" placeholder="Halo! Ada yang bisa kami bantu?">{{ $data['config_whatsapp_description'] }}</textarea>
                        <small class="text-muted">Pesan sambutan yang tampil di dalam gelembung obrolan jendela popup.</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-whatsapp-message">{{ __('config.entry_whatsapp_message') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-whatsapp-message" name="config_whatsapp_message" class="form-control" rows="3" placeholder="Halo Admin, saya tertarik dengan informasi di website.">{{ $data['config_whatsapp_message'] }}</textarea>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_whatsapp_message') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-whatsapp-position">{{ __('config.entry_whatsapp_position') }}</label>
                      <div class="col-sm-10">
                        <select name="config_whatsapp_position" id="input-whatsapp-position" class="form-control form-select">
                          <option value="right" {{ $data['config_whatsapp_position'] == 'right' ? 'selected' : '' }}>{{ __('config.text_whatsapp_position_right') }}</option>
                          <option value="left" {{ $data['config_whatsapp_position'] == 'left' ? 'selected' : '' }}>{{ __('config.text_whatsapp_position_left') }}</option>
                        </select>
                      </div>
                    </div>
                  </fieldset>
                </div>

                <div class="tab-pane" id="tab-announcement" role="tabpanel" aria-labelledby="pills-announcement-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('config.text_announcement_config') }}</legend>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="toggle-announcement-status">{{ __('config.entry_announcement_status') }}</label>
                      <div class="col-sm-10">
                        <div class="form-check form-switch d-inline-flex align-items-center" style="gap: 10px; padding-left: 2.5em;">
                          <input type="hidden" name="config_announcement_status" id="input-announcement-status" value="{{ $data['config_announcement_status'] }}">
                          <input class="form-check-input" type="checkbox" id="toggle-announcement-status" style="width: 2.5em; height: 1.3em; cursor: pointer;" {{ $data['config_announcement_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_announcement_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-announcement-status" id="label-announcement-status" style="cursor: pointer; user-select: none;">
                            <span>{{ $data['config_announcement_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-announcement-text">{{ __('config.entry_announcement_text') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-announcement-text" name="config_announcement_text" class="form-control" rows="2" placeholder="🎉 Promo Spesial: Dapatkan diskon 20% untuk semua layanan hari ini!">{{ $data['config_announcement_text'] }}</textarea>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_announcement_text') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-announcement-link">{{ __('config.entry_announcement_link') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_announcement_link" value="{{ $data['config_announcement_link'] }}" placeholder="https://... atau /page/promo" id="input-announcement-link" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-announcement-link-text">{{ __('config.entry_announcement_link_text') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_announcement_link_text" value="{{ $data['config_announcement_link_text'] }}" placeholder="Pelajari Selengkapnya" id="input-announcement-link-text" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-announcement-bg">{{ __('config.entry_announcement_bg') }}</label>
                      <div class="col-sm-4">
                        <input type="color" name="config_announcement_bg" value="{{ $data['config_announcement_bg'] }}" id="input-announcement-bg" class="form-control form-control-color" style="height: 38px; width: 100%; max-width: 120px;"/>
                      </div>
                      <label class="col-sm-2 control-label" for="input-announcement-color">{{ __('config.entry_announcement_color') }}</label>
                      <div class="col-sm-4">
                        <input type="color" name="config_announcement_color" value="{{ $data['config_announcement_color'] }}" id="input-announcement-color" class="form-control form-control-color" style="height: 38px; width: 100%; max-width: 120px;"/>
                      </div>
                    </div>
                  </fieldset>
                </div>

                <div class="tab-pane" id="tab-cookie" role="tabpanel" aria-labelledby="pills-cookie-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('config.text_cookie_config') }}</legend>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="toggle-cookie-status">{{ __('config.entry_cookie_status') }}</label>
                      <div class="col-sm-10">
                        <div class="form-check form-switch d-inline-flex align-items-center" style="gap: 10px; padding-left: 2.5em;">
                          <input type="hidden" name="config_cookie_consent_status" id="input-cookie-status" value="{{ $data['config_cookie_consent_status'] }}">
                          <input class="form-check-input" type="checkbox" id="toggle-cookie-status" style="width: 2.5em; height: 1.3em; cursor: pointer;" {{ $data['config_cookie_consent_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_cookie_consent_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-cookie-status" id="label-cookie-status" style="cursor: pointer; user-select: none;">
                            <span>{{ $data['config_cookie_consent_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row">
                      <label class="col-sm-2 control-label" for="input-cookie-text">{{ __('config.entry_cookie_text') }}</label>
                      <div class="col-sm-10">
                        <textarea id="input-cookie-text" name="config_cookie_consent_text" class="form-control" rows="3" placeholder="Kami menggunakan cookie untuk memastikan Anda mendapatkan pengalaman terbaik di situs web kami.">{{ $data['config_cookie_consent_text'] }}</textarea>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-cookie-btn">{{ __('config.entry_cookie_btn') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_cookie_consent_btn" value="{{ $data['config_cookie_consent_btn'] }}" placeholder="Saya Setuju" id="input-cookie-btn" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-cookie-policy-url">{{ __('config.entry_cookie_policy_url') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_cookie_consent_policy_url" value="{{ $data['config_cookie_consent_policy_url'] }}" placeholder="/page/kebijakan-privasi" id="input-cookie-policy-url" class="form-control"/>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-cookie-policy-text">{{ __('config.entry_cookie_policy_text') }}</label>
                      <div class="col-sm-10">
                        <input type="text" name="config_cookie_consent_policy_text" value="{{ $data['config_cookie_consent_policy_text'] }}" placeholder="Kebijakan Privasi" id="input-cookie-policy-text" class="form-control"/>
                      </div>
                    </div>
                  </fieldset>
                </div>
                <div class="tab-pane" id="tab-captcha" role="tabpanel" aria-labelledby="pills-captcha-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('config.text_captcha_config') }}</legend>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="toggle-turnstile-status">{{ __('config.entry_turnstile_status') }}</label>
                      <div class="col-sm-10">
                        <div class="form-check form-switch d-inline-flex align-items-center" style="gap: 10px; padding-left: 2.5em;">
                          <input type="hidden" name="config_turnstile_status" id="input-turnstile-status" value="{{ $data['config_turnstile_status'] }}">
                          <input class="form-check-input" type="checkbox" id="toggle-turnstile-status" style="width: 2.5em; height: 1.3em; cursor: pointer;" {{ $data['config_turnstile_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_turnstile_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-turnstile-status" id="label-turnstile-status" style="cursor: pointer; user-select: none;">
                            <span>{{ $data['config_turnstile_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                        <small class="text-muted d-block mt-1">{{ __('config.help_turnstile_status') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-turnstile-site-key">{{ __('config.entry_turnstile_site_key') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon"><i class="fa fa-key font-16"></i></div>
                          <input type="text" name="config_turnstile_site_key" value="{{ $data['config_turnstile_site_key'] }}" placeholder="0x4AAAAAA..." id="input-turnstile-site-key" class="form-control font-monospace"/>
                        </div>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_turnstile_site_key') }}</small>
                      </div>
                    </div>
                    <hr>

                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-turnstile-secret-key">{{ __('config.entry_turnstile_secret_key') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon"><i class="fa fa-lock font-16"></i></div>
                          <input type="password" name="config_turnstile_secret_key" value="{{ $data['config_turnstile_secret_key'] }}" placeholder="0x4AAAAAA..." id="input-turnstile-secret-key" class="form-control font-monospace"/>
                        </div>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_turnstile_secret_key') }}</small>
                      </div>
                    </div>
                  </fieldset>
                </div>
                <div class="tab-pane" id="tab-analytics" role="tabpanel" aria-labelledby="content-tab">
                  <fieldset>
                    <legend class="mb-3">{{ __('config.text_analytics_settings') }}</legend>
                    <div class="form-group row align-items-center">
                      <label class="col-sm-2 control-label" for="input-ga-id">{{ __('config.entry_ga_id') }}</label>
                      <div class="col-sm-10">
                        <div class="input-group-icon">
                          <div class="input-icon"><i class="fa fa-line-chart font-16"></i></div>
                          <input type="text" name="config_ga_id" value="{{ $data['config_ga_id'] ?? '' }}" placeholder="G-XXXXXXXXXX" id="input-ga-id" class="form-control font-monospace"/>
                        </div>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_ga_id') }}</small>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-2 control-label pt-2" for="input-custom-head">{{ __('config.entry_custom_head') }}</label>
                      <div class="col-sm-10">
                        <textarea name="config_custom_head" id="input-custom-head" rows="5" class="form-control font-monospace" placeholder="<!-- Masukkan script custom sebelum </head> (misal Google Tag Manager, Meta Pixel, custom CSS) -->">{{ $data['config_custom_head'] ?? '' }}</textarea>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_custom_head') }}</small>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-sm-2 control-label pt-2" for="input-custom-body">{{ __('config.entry_custom_body') }}</label>
                      <div class="col-sm-10">
                        <textarea name="config_custom_body" id="input-custom-body" rows="5" class="form-control font-monospace" placeholder="<!-- Masukkan script custom sebelum </body> (misal noscript GTM, chat widget eksternal) -->">{{ $data['config_custom_body'] ?? '' }}</textarea>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> {{ __('config.help_custom_body') }}</small>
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
@endsection

@push('scripts')

<script type="text/javascript">

  $(document).ready(function() {
    $('#toggle-whatsapp-status').on('change', function() {
      var isChecked = $(this).is(':checked');
      if (isChecked) {
        $('#input-whatsapp-status').val('1');
        $('#label-whatsapp-status')
          .removeClass('text-muted')
          .addClass('text-success')
          .find('span')
          .text('{{ __("config.text_enabled") }}');
      } else {
        $('#input-whatsapp-status').val('0');
        $('#label-whatsapp-status')
          .removeClass('text-success')
          .addClass('text-muted')
          .find('span')
          .text('{{ __("config.text_disabled") }}');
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
          .text('{{ __("config.text_enabled") }}');
      } else {
        $('#input-announcement-status').val('0');
        $('#label-announcement-status')
          .removeClass('text-success')
          .addClass('text-muted')
          .find('span')
          .text('{{ __("config.text_disabled") }}');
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
          .text('{{ __("config.text_enabled") }}');
      } else {
        $('#input-cookie-status').val('0');
        $('#label-cookie-status')
          .removeClass('text-success')
          .addClass('text-muted')
          .find('span')
          .text('{{ __("config.text_disabled") }}');
      }
    });

    $('#toggle-turnstile-status').on('change', function() {
      var isChecked = $(this).is(':checked');
      if (isChecked) {
        $('#input-turnstile-status').val('1');
        $('#label-turnstile-status')
          .removeClass('text-muted')
          .addClass('text-success')
          .find('span')
          .text('{{ __("config.text_enabled") }}');
      } else {
        $('#input-turnstile-status').val('0');
        $('#label-turnstile-status')
          .removeClass('text-success')
          .addClass('text-muted')
          .find('span')
          .text('{{ __("config.text_disabled") }}');
      }
    });
  });

  $('#button-save').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("config.save") }}',
      type: 'post',
      data: $('#form-config').serialize(),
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
            $('#form-config').prepend(`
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
          $('#form-config').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            // window.location.href = "{{ route('config') }}";
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-config').prepend(`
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
            $('#form-config').prepend(`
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
          $('#form-config').removeClass('has-error');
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
        $('#form-config').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + xhr.responseText + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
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

</script>

@endpush
