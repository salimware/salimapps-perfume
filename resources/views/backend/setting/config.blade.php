@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  /* Modern Tab Styling */
  .nav-tabs.tabs-line {
    border-bottom: 2px solid #ebedf2;
    gap: 4px;
  }
  .nav-tabs.tabs-line .nav-link {
    border: none;
    border-bottom: 3px solid transparent;
    color: #64748b;
    font-weight: 600;
    padding: 12px 18px;
    background: transparent;
    transition: all 0.2s ease-in-out;
    display: inline-flex;
    align-items: center;
    border-radius: 6px 6px 0 0;
  }
  .nav-tabs.tabs-line .nav-link:hover {
    color: #1572e8;
    background-color: #f8fafc;
    border-bottom-color: #cbd5e1;
  }
  .nav-tabs.tabs-line .nav-link.active {
    color: #1572e8;
    background-color: #fff;
    border-bottom-color: #1572e8;
    box-shadow: 0 -2px 8px rgba(0,0,0,0.02);
  }

  /* Form Switch Styling */
  .form-switch .form-check-input {
    width: 2.75rem;
    height: 1.4rem;
    cursor: pointer;
    transition: background-position .2s ease-in-out, background-color .2s ease-in-out;
  }
  .form-switch .form-check-input:checked {
    background-color: #28a745;
    border-color: #28a745;
  }
  .form-switch .form-check-input:focus {
    box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
    border-color: #28a745;
  }

  /* Image Picker Card Styling */
  .config-media-card {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px;
    background: #ffffff;
    transition: box-shadow 0.2s ease, border-color 0.2s ease;
    height: 100%;
  }
  .config-media-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  }
  .config-media-preview {
    min-height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px dashed #cbd5e1;
    padding: 12px;
    margin-bottom: 12px;
    cursor: pointer;
    overflow: hidden;
    position: relative;
  }
  .config-media-preview:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
  }
  .config-media-preview img {
    max-height: 110px;
    max-width: 100%;
    object-fit: contain;
    transition: transform 0.25s ease;
  }
  .config-media-preview:hover img {
    transform: scale(1.04);
  }

  /* Code textarea styling */
  .code-textarea {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-size: 13px;
    background-color: #0f172a;
    color: #38bdf8;
    border-radius: 8px;
    line-height: 1.5;
  }
  .code-textarea:focus {
    background-color: #0f172a;
    color: #f1f5f9;
    border-color: #38bdf8;
    box-shadow: 0 0 0 0.25rem rgba(56, 189, 248, 0.25);
  }

  /* Sticky Footer Action Bar */
  .sticky-bottom-action {
    position: sticky;
    bottom: 0;
    z-index: 99;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    border-top: 1px solid #e2e8f0;
    padding: 14px 20px;
    border-radius: 0 0 10px 10px;
    box-shadow: 0 -4px 12px rgba(0,0,0,0.04);
  }

  /* Live Preview Box */
  .live-preview-box {
    border: 1px dashed #cbd5e1;
    border-radius: 8px;
    padding: 16px;
    background: #f8fafc;
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  {{-- Modern Header Bar --}}
  <div class="page-heading">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-3">
      <div>
        <h1 class="page-title mb-1 fw-bold text-dark font-22">
          <i class="fa-solid fa-sliders text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          {{ __('config.text_config') }} &bull; Pusat Pengaturan Konfigurasi Terintegrasi SalimApps
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-home me-1"></i> {{ __('config.text_home') }}
        </a>
        <button type="button" id="button-header-save" class="btn btn-primary btn-sm fw-bold shadow-sm" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading...">
          <i class="fa fa-save me-1"></i> {{ __('config.button_save') }}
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

  {{-- Main Content Body --}}
  <div class="page-content fade-in-up">
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-body p-0">
        <form action="#" method="post" enctype="multipart/form-data" id="form-config">
          @csrf

          {{-- Navigation Tabs --}}
          <div class="px-4 pt-3 border-bottom bg-white rounded-top">
            <ul class="nav nav-tabs tabs-line" id="config-tabs" role="tablist">
              <li class="nav-item" role="presentation">
                <a class="nav-link active" id="pills-general-tab" data-bs-toggle="pill" href="#tab-general" role="tab" aria-controls="tab-general" aria-selected="true">
                  <i class="fa-solid fa-cubes text-primary me-2"></i> {{ __('config.tab_general') }}
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" id="pills-mail-tab" data-bs-toggle="pill" href="#tab-mail" role="tab" aria-controls="tab-mail" aria-selected="false">
                  <i class="fa-solid fa-envelope-open-text text-info me-2"></i> {{ __('config.tab_email') }}
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" id="pills-whatsapp-tab" data-bs-toggle="pill" href="#tab-whatsapp" role="tab" aria-controls="tab-whatsapp" aria-selected="false">
                  <i class="fa-brands fa-whatsapp text-success me-2"></i> {{ __('config.tab_whatsapp') }}
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" id="pills-announcement-tab" data-bs-toggle="pill" href="#tab-announcement" role="tab" aria-controls="tab-announcement" aria-selected="false">
                  <i class="fa-solid fa-bullhorn text-warning me-2"></i> {{ __('config.tab_announcement') }}
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" id="pills-cookie-tab" data-bs-toggle="pill" href="#tab-cookie" role="tab" aria-controls="tab-cookie" aria-selected="false">
                  <i class="fa-solid fa-cookie-bite text-secondary me-2"></i> {{ __('config.tab_cookie') }}
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" id="pills-captcha-tab" data-bs-toggle="pill" href="#tab-captcha" role="tab" aria-controls="tab-captcha" aria-selected="false">
                  <i class="fa-solid fa-shield-halved text-danger me-2"></i> {{ __('config.tab_captcha') }}
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link" id="pills-analytics-tab" data-bs-toggle="pill" href="#tab-analytics" role="tab" aria-controls="tab-analytics" aria-selected="false">
                  <i class="fa-solid fa-chart-line text-purple me-2"></i> {{ __('config.tab_analytics') }}
                </a>
              </li>
            </ul>
          </div>

          {{-- Tab Content Panes --}}
          <div class="tab-content p-4" id="config-tabs-content">

            {{-- 1. TAB GENERAL --}}
            <div class="tab-pane fade show active" id="tab-general" role="tabpanel" aria-labelledby="pills-general-tab">
              <div class="row g-4">
                {{-- Left Column: Company & Contact Info --}}
                <div class="col-lg-7">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-building text-primary me-2"></i> {{ __('config.text_company_info') }}
                      </h6>
                    </div>
                    <div class="card-body p-4">
                      {{-- Company Name --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-company">
                          {{ __('config.entry_company') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                          <span class="input-group-text bg-light"><i class="fa fa-bank text-muted"></i></span>
                          <input type="text" name="config_company" value="{{ $data['config_company'] }}" placeholder="{{ __('config.entry_company') }}" id="input-company" class="form-control" required/>
                        </div>
                      </div>

                      <div class="row">
                        {{-- Phone --}}
                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-semibold text-dark" for="input-phone">{{ __('config.entry_phone') }}</label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-phone text-muted"></i></span>
                            <input type="text" name="config_phone" value="{{ $data['config_phone'] }}" placeholder="{{ __('config.entry_phone') }}" id="input-phone" class="form-control"/>
                          </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-semibold text-dark" for="input-email">{{ __('config.entry_email') }}</label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-envelope text-muted"></i></span>
                            <input type="email" name="config_email" value="{{ $data['config_email'] }}" placeholder="{{ __('config.entry_email') }}" id="input-email" class="form-control"/>
                          </div>
                        </div>
                      </div>

                      {{-- Address --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-address">{{ __('config.entry_address') }}</label>
                        <textarea id="input-address" name="config_address" class="form-control" rows="3" placeholder="{{ __('config.entry_address') }}">{{ $data['config_address'] }}</textarea>
                      </div>

                      {{-- Description / Tagline --}}
                      <div class="form-group mb-0">
                        <label class="form-label fw-semibold text-dark" for="input-description">{{ __('config.entry_description') }}</label>
                        <textarea id="input-description" name="config_description" class="form-control" rows="3" placeholder="{{ __('config.entry_description') }}">{{ $data['config_description'] }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Right Column: Media & Branding Assets --}}
                <div class="col-lg-5">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-image text-primary me-2"></i> Identitas Visual & Logo
                      </h6>
                    </div>
                    <div class="card-body p-4 d-flex flex-column gap-3">
                      {{-- Main Website Logo --}}
                      <div class="config-media-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                          <span class="fw-semibold text-dark small"><i class="fa fa-desktop text-muted me-1"></i> {{ __('config.entry_logo') }}</span>
                          <span class="badge bg-light text-muted border font-11">Header / Website</span>
                        </div>
                        <div class="config-media-preview" id="thumb-image" onclick="openFileManager('thumb-image', 'input-image')" title="Klik untuk mengganti logo">
                          <img src="{{ $data['thumb'] }}" alt="Website Logo" data-placeholder="{{ $data['placeholder'] }}" />
                        </div>
                        <input type="hidden" name="config_image" value="{{ $data['config_image'] }}" id="input-image"/>
                        <div class="d-flex gap-2">
                          <button type="button" class="btn btn-outline-primary btn-sm flex-grow-1" onclick="openFileManager('thumb-image', 'input-image')">
                            <i class="fa fa-folder-open me-1"></i> Pilih Berkas
                          </button>
                          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearImage('thumb-image', 'input-image', '{{ $data['placeholder'] }}')" title="Reset ke default">
                            <i class="fa fa-undo"></i>
                          </button>
                        </div>
                      </div>

                      {{-- Navbar Sidebar Logo --}}
                      <div class="config-media-card">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <span class="fw-semibold text-dark small"><i class="fa fa-bars text-muted me-1"></i> {{ __('config.entry_navbar_logo') }}</span>
                          <span class="badge bg-light text-muted border font-11">Admin Sidebar</span>
                        </div>
                        <small class="text-muted d-block mb-2 font-11">{{ __('config.help_navbar_logo') }}</small>
                        <div class="config-media-preview" id="thumb-navbar-logo" onclick="openFileManager('thumb-navbar-logo', 'input-navbar-logo')" title="Klik untuk mengganti logo sidebar">
                          <img src="{{ $data['thumb_navbar_logo'] }}" alt="Navbar Logo" data-placeholder="{{ $data['placeholder'] }}" />
                        </div>
                        <input type="hidden" name="config_navbar_logo" value="{{ $data['config_navbar_logo'] }}" id="input-navbar-logo"/>
                        <div class="d-flex gap-2">
                          <button type="button" class="btn btn-outline-primary btn-sm flex-grow-1" onclick="openFileManager('thumb-navbar-logo', 'input-navbar-logo')">
                            <i class="fa fa-folder-open me-1"></i> Pilih Berkas
                          </button>
                          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearImage('thumb-navbar-logo', 'input-navbar-logo', '{{ $data['placeholder'] }}')" title="Reset ke default">
                            <i class="fa fa-undo"></i>
                          </button>
                        </div>
                      </div>

                      {{-- Favicon --}}
                      <div class="config-media-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                          <span class="fw-semibold text-dark small"><i class="fa fa-star text-muted me-1"></i> {{ __('config.entry_favicon') }}</span>
                          <span class="badge bg-light text-muted border font-11">Browser Icon (16x16 / 32x32)</span>
                        </div>
                        <div class="config-media-preview" id="thumb-favicon" onclick="openFileManager('thumb-favicon', 'input-favicon')" title="Klik untuk mengganti favicon" style="min-height: 80px;">
                          <img src="{{ $data['favicon'] }}" alt="Favicon" data-placeholder="{{ $data['placeholder'] }}" style="max-height: 50px; width: 50px;" />
                        </div>
                        <input type="hidden" name="config_favicon" value="{{ $data['config_favicon'] }}" id="input-favicon"/>
                        <div class="d-flex gap-2">
                          <button type="button" class="btn btn-outline-primary btn-sm flex-grow-1" onclick="openFileManager('thumb-favicon', 'input-favicon')">
                            <i class="fa fa-folder-open me-1"></i> Pilih Berkas
                          </button>
                          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearImage('thumb-favicon', 'input-favicon', '{{ $data['placeholder'] }}')" title="Reset ke default">
                            <i class="fa fa-undo"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- 2. TAB EMAIL / SMTP --}}
            <div class="tab-pane fade" id="tab-mail" role="tabpanel" aria-labelledby="pills-mail-tab">
              <div class="row g-4">
                {{-- Left Column: Mail Server Settings --}}
                <div class="col-lg-7">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-server text-info me-2"></i> {{ __('config.text_email_config') }}
                      </h6>
                    </div>
                    <div class="card-body p-4">
                      <div class="row g-3">
                        {{-- Mail Engine --}}
                        <div class="col-md-6">
                          <label class="form-label fw-semibold text-dark" for="input-email-engine">{{ __('config.entry_email_engine') }}</label>
                          <select id="input-email-engine" name="config_email_engine" class="form-select">
                            <option value="smtp" {{ ($data['config_email_engine'] == 'smtp' || $data['config_email_engine'] == 'smpt') ? 'selected' : '' }}>SMTP (Disarankan)</option>
                            <option value="mail" {{ $data['config_email_engine'] == 'mail' ? 'selected' : '' }}>PHP Mail</option>
                          </select>
                        </div>

                        {{-- Encryption --}}
                        <div class="col-md-6">
                          <label class="form-label fw-semibold text-dark" for="input-email-encryption">{{ __('config.entry_email_encrypt') }}</label>
                          <input type="text" name="config_email_encryption" value="{{ $data['config_email_encryption'] }}" placeholder="tls / ssl" id="input-email-encryption" class="form-control"/>
                        </div>

                        {{-- SMTP Host --}}
                        <div class="col-md-8">
                          <label class="form-label fw-semibold text-dark" for="input-email-host">{{ __('config.entry_email_host') }}</label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-globe text-muted"></i></span>
                            <input type="text" name="config_email_host" value="{{ $data['config_email_host'] }}" placeholder="smtp.gmail.com / mail.domain.com" id="input-email-host" class="form-control"/>
                          </div>
                        </div>

                        {{-- SMTP Port --}}
                        <div class="col-md-4">
                          <label class="form-label fw-semibold text-dark" for="input-email-port">{{ __('config.entry_email_post') }}</label>
                          <input type="text" name="config_email_port" value="{{ $data['config_email_port'] }}" placeholder="587 / 465" id="input-email-port" class="form-control"/>
                        </div>

                        {{-- Username --}}
                        <div class="col-md-6">
                          <label class="form-label fw-semibold text-dark" for="input-email-username">{{ __('config.entry_email_user') }}</label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-user text-muted"></i></span>
                            <input type="text" name="config_email_username" value="{{ $data['config_email_username'] }}" placeholder="{{ __('config.entry_email_user') }}" id="input-email-username" class="form-control"/>
                          </div>
                        </div>

                        {{-- Password --}}
                        <div class="col-md-6">
                          <label class="form-label fw-semibold text-dark" for="input-email-password">{{ __('config.entry_email_password') }}</label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-lock text-muted"></i></span>
                            <input type="password" name="config_email_password" value="{{ $data['config_email_password'] }}" placeholder="{{ __('config.entry_email_password') }}" id="input-email-password" class="form-control"/>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('input-email-password', this)">
                              <i class="fa fa-eye"></i>
                            </button>
                          </div>
                        </div>

                        {{-- Sender Address --}}
                        <div class="col-md-6">
                          <label class="form-label fw-semibold text-dark" for="input-email-address">{{ __('config.entry_email_address') }}</label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-at text-muted"></i></span>
                            <input type="email" name="config_email_address" value="{{ $data['config_email_address'] }}" placeholder="noreply@domain.com" id="input-email-address" class="form-control"/>
                          </div>
                        </div>

                        {{-- Sender Name --}}
                        <div class="col-md-6">
                          <label class="form-label fw-semibold text-dark" for="input-email-sender">{{ __('config.entry_email_sender') }}</label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-id-card text-muted"></i></span>
                            <input type="text" name="config_email_sender" value="{{ $data['config_email_sender'] }}" placeholder="SalimApps Notification" id="input-email-sender" class="form-control"/>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Right Column: Live SMTP Test Mailer --}}
                <div class="col-lg-5">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom d-flex justify-content-between align-items-center">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-paper-plane text-warning me-2"></i> {{ __('config.text_send_mail') }}
                      </h6>
                      <span class="badge bg-warning text-dark"><i class="fa fa-bolt me-1"></i> Tes Langsung</span>
                    </div>
                    <div class="card-body p-4">
                      <div class="alert alert-info py-2 px-3 small mb-3">
                        <i class="fa fa-info-circle me-1"></i> Gunakan formulir ini untuk memverifikasi apakah server SMTP Anda terhubung dan dapat mengirimkan email dengan sukses.
                      </div>

                      {{-- Receiver Email --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-receiver">
                          {{ __('config.entry_receiver') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                          <span class="input-group-text bg-light"><i class="fa fa-envelope text-muted"></i></span>
                          <input type="email" name="receiver" value="" placeholder="tujuan@email.com" id="input-receiver" class="form-control"/>
                        </div>
                      </div>

                      {{-- Subject --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-subject">{{ __('config.entry_subject') }}</label>
                        <div class="input-group">
                          <span class="input-group-text bg-light"><i class="fa fa-tag text-muted"></i></span>
                          <input type="text" name="subject" value="Tes Koneksi SMTP SalimApps" placeholder="{{ __('config.entry_subject') }}" id="input-subject" class="form-control"/>
                        </div>
                      </div>

                      {{-- Message --}}
                      <div class="form-group mb-4">
                        <label class="form-label fw-semibold text-dark" for="input-message">{{ __('config.entry_message') }}</label>
                        <textarea id="input-message" name="message" class="form-control" rows="3" placeholder="Halo, ini adalah email uji coba dari sistem konfigurasi SalimApps.">Halo, ini adalah email uji coba dari sistem konfigurasi SalimApps.</textarea>
                      </div>

                      {{-- Send Button --}}
                      <button id="button-send" data-toggle="tooltip" title="{{ __('config.button_send') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Mengirim..." class="btn btn-warning w-100 fw-bold shadow-sm" type="button">
                        <i class="fa fa-paper-plane me-1"></i> {{ __('config.button_send') }}
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- 3. TAB WHATSAPP FLOATING WIDGET --}}
            <div class="tab-pane fade" id="tab-whatsapp" role="tabpanel" aria-labelledby="pills-whatsapp-tab">
              <div class="row g-4">
                {{-- Form Controls --}}
                <div class="col-lg-7">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-brands fa-whatsapp text-success me-2"></i> {{ __('config.text_whatsapp_config') }}
                      </h6>
                    </div>
                    <div class="card-body p-4">
                      {{-- Toggle Switch --}}
                      <div class="form-group mb-4 p-3 rounded-3 border bg-light-subtle d-flex align-items-center justify-content-between">
                        <div>
                          <label class="form-check-label fw-bold text-dark mb-0 d-block" for="toggle-whatsapp-status">
                            {{ __('config.entry_whatsapp_status') }}
                          </label>
                          <small class="text-muted">Aktifkan tombol popup WhatsApp interaktif di seluruh halaman publik.</small>
                        </div>
                        <div class="form-check form-switch d-inline-flex align-items-center gap-2 m-0 p-0">
                          <input type="hidden" name="config_whatsapp_status" id="input-whatsapp-status" value="{{ $data['config_whatsapp_status'] }}">
                          <input class="form-check-input ms-0" type="checkbox" id="toggle-whatsapp-status" {{ $data['config_whatsapp_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_whatsapp_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-whatsapp-status" id="label-whatsapp-status">
                            <span>{{ $data['config_whatsapp_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>

                      {{-- Phone Number --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-whatsapp-phone">
                          {{ __('config.entry_whatsapp_phone') }}
                        </label>
                        <div class="input-group">
                          <span class="input-group-text bg-light"><i class="fa fa-phone text-success"></i></span>
                          <input type="text" name="config_whatsapp_phone" value="{{ $data['config_whatsapp_phone'] }}" placeholder="6281234567890" id="input-whatsapp-phone" class="form-control font-monospace"/>
                        </div>
                        <small class="text-muted font-12"><i class="fa fa-info-circle"></i> {{ __('config.help_whatsapp_phone') }}</small>
                      </div>

                      {{-- CS / Agent Title --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-whatsapp-title">
                          {{ __('config.entry_whatsapp_title') }}
                        </label>
                        <div class="input-group">
                          <span class="input-group-text bg-light"><i class="fa fa-user-tie text-muted"></i></span>
                          <input type="text" name="config_whatsapp_title" value="{{ $data['config_whatsapp_title'] }}" placeholder="Customer Support" id="input-whatsapp-title" class="form-control"/>
                        </div>
                      </div>

                      {{-- Greeting Description --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-whatsapp-description">
                          {{ __('config.entry_whatsapp_description') }}
                        </label>
                        <textarea id="input-whatsapp-description" name="config_whatsapp_description" class="form-control" rows="2" placeholder="Halo! Ada yang bisa kami bantu?">{{ $data['config_whatsapp_description'] }}</textarea>
                      </div>

                      {{-- Default Message --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-whatsapp-message">
                          {{ __('config.entry_whatsapp_message') }}
                        </label>
                        <textarea id="input-whatsapp-message" name="config_whatsapp_message" class="form-control" rows="2" placeholder="Halo Admin, saya tertarik dengan informasi di website.">{{ $data['config_whatsapp_message'] }}</textarea>
                        <small class="text-muted font-12"><i class="fa fa-info-circle"></i> {{ __('config.help_whatsapp_message') }}</small>
                      </div>

                      {{-- Position --}}
                      <div class="form-group mb-0">
                        <label class="form-label fw-semibold text-dark" for="input-whatsapp-position">
                          {{ __('config.entry_whatsapp_position') }}
                        </label>
                        <select name="config_whatsapp_position" id="input-whatsapp-position" class="form-select">
                          <option value="right" {{ $data['config_whatsapp_position'] == 'right' ? 'selected' : '' }}>
                            {{ __('config.text_whatsapp_position_right') }} (Pojok Kanan Bawah)
                          </option>
                          <option value="left" {{ $data['config_whatsapp_position'] == 'left' ? 'selected' : '' }}>
                            {{ __('config.text_whatsapp_position_left') }} (Pojok Kiri Bawah)
                          </option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Live Widget Preview --}}
                <div class="col-lg-5">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-eye text-primary me-2"></i> Pratinjau Interaktif Widget
                      </h6>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center bg-light-subtle">
                      <div class="w-100" style="max-width: 320px;">
                        {{-- Simulated Chat Popup --}}
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-3">
                          <div class="p-3 text-white d-flex align-items-center gap-2" style="background-color: #075e54;">
                            <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                              <i class="fa-brands fa-whatsapp font-20"></i>
                            </div>
                            <div>
                              <div class="fw-bold font-14" id="preview-whatsapp-title">{{ $data['config_whatsapp_title'] ?: 'Customer Support' }}</div>
                              <small class="text-white-50 font-11"><i class="fa fa-circle text-success font-8 me-1"></i> Online &bull; SalimApps</small>
                            </div>
                          </div>
                          <div class="card-body p-3 bg-light">
                            <div class="bg-white p-2 rounded-3 shadow-sm font-13 mb-2" id="preview-whatsapp-description">
                              {{ $data['config_whatsapp_description'] ?: 'Halo! Ada yang bisa kami bantu?' }}
                            </div>
                            <div class="text-end">
                              <span class="badge bg-success py-2 px-3 rounded-pill fw-normal font-12">
                                <i class="fa-brands fa-whatsapp me-1"></i> Mulai Obrolan
                              </span>
                            </div>
                          </div>
                        </div>

                        {{-- Floating Trigger Button --}}
                        <div class="d-flex justify-content-end">
                          <div class="rounded-circle shadow-lg d-flex align-items-center justify-content-center text-white" style="width: 54px; height: 54px; background-color: #25d366; cursor: pointer;">
                            <i class="fa-brands fa-whatsapp font-28"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- 4. TAB ANNOUNCEMENT BAR --}}
            <div class="tab-pane fade" id="tab-announcement" role="tabpanel" aria-labelledby="pills-announcement-tab">
              <div class="row g-4">
                {{-- Form Controls --}}
                <div class="col-lg-7">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-bullhorn text-warning me-2"></i> {{ __('config.text_announcement_config') }}
                      </h6>
                    </div>
                    <div class="card-body p-4">
                      {{-- Toggle Switch --}}
                      <div class="form-group mb-4 p-3 rounded-3 border bg-light-subtle d-flex align-items-center justify-content-between">
                        <div>
                          <label class="form-check-label fw-bold text-dark mb-0 d-block" for="toggle-announcement-status">
                            {{ __('config.entry_announcement_status') }}
                          </label>
                          <small class="text-muted">Tampilkan bilah pengumuman / promosi di bagian paling atas situs web.</small>
                        </div>
                        <div class="form-check form-switch d-inline-flex align-items-center gap-2 m-0 p-0">
                          <input type="hidden" name="config_announcement_status" id="input-announcement-status" value="{{ $data['config_announcement_status'] }}">
                          <input class="form-check-input ms-0" type="checkbox" id="toggle-announcement-status" {{ $data['config_announcement_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_announcement_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-announcement-status" id="label-announcement-status">
                            <span>{{ $data['config_announcement_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>

                      {{-- Announcement Message --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-announcement-text">
                          {{ __('config.entry_announcement_text') }}
                        </label>
                        <input type="text" name="config_announcement_text" value="{{ $data['config_announcement_text'] }}" placeholder="Contoh: Diskon Spesial 50% Khusus Hari Ini!" id="input-announcement-text" class="form-control"/>
                        <small class="text-muted font-12"><i class="fa fa-info-circle"></i> {{ __('config.help_announcement_text') }}</small>
                      </div>

                      <div class="row">
                        {{-- Link URL --}}
                        <div class="col-md-7 mb-3">
                          <label class="form-label fw-semibold text-dark" for="input-announcement-link">
                            {{ __('config.entry_announcement_link') }}
                          </label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-link text-muted"></i></span>
                            <input type="text" name="config_announcement_link" value="{{ $data['config_announcement_link'] }}" placeholder="/promo atau https://..." id="input-announcement-link" class="form-control"/>
                          </div>
                        </div>

                        {{-- Link Label --}}
                        <div class="col-md-5 mb-3">
                          <label class="form-label fw-semibold text-dark" for="input-announcement-link-text">
                            {{ __('config.entry_announcement_link_text') }}
                          </label>
                          <input type="text" name="config_announcement_link_text" value="{{ $data['config_announcement_link_text'] }}" placeholder="Pelajari Selengkapnya" id="input-announcement-link-text" class="form-control"/>
                        </div>
                      </div>

                      {{-- Colors --}}
                      <div class="row">
                        <div class="col-md-6 mb-0">
                          <label class="form-label fw-semibold text-dark" for="input-announcement-bg">
                            {{ __('config.entry_announcement_bg') }}
                          </label>
                          <div class="input-group">
                            <input type="color" class="form-control form-control-color" id="picker-announcement-bg" value="{{ $data['config_announcement_bg'] }}" title="Pilih warna latar">
                            <input type="text" name="config_announcement_bg" value="{{ $data['config_announcement_bg'] }}" id="input-announcement-bg" class="form-control font-monospace"/>
                          </div>
                        </div>

                        <div class="col-md-6 mb-0">
                          <label class="form-label fw-semibold text-dark" for="input-announcement-color">
                            {{ __('config.entry_announcement_color') }}
                          </label>
                          <div class="input-group">
                            <input type="color" class="form-control form-control-color" id="picker-announcement-color" value="{{ $data['config_announcement_color'] }}" title="Pilih warna teks">
                            <input type="text" name="config_announcement_color" value="{{ $data['config_announcement_color'] }}" id="input-announcement-color" class="form-control font-monospace"/>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Live Preview --}}
                <div class="col-lg-5">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-eye text-primary me-2"></i> Pratinjau Tampilan Header
                      </h6>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-center bg-light-subtle">
                      <div class="shadow-sm rounded-3 overflow-hidden border">
                        {{-- Live Bar Preview --}}
                        <div id="preview-announcement-bar" class="p-3 text-center d-flex flex-wrap align-items-center justify-content-center gap-2 transition" style="background-color: {{ $data['config_announcement_bg'] }}; color: {{ $data['config_announcement_color'] }};">
                          <i class="fa-solid fa-bullhorn"></i>
                          <span id="preview-announcement-text" class="fw-semibold font-13">{{ $data['config_announcement_text'] ?: 'Diskon Spesial 50% Khusus Hari Ini!' }}</span>
                          <a href="javascript:void(0)" id="preview-announcement-link" class="btn btn-sm py-0 px-2 rounded-pill fw-bold" style="background: rgba(255,255,255,0.25); color: inherit; text-decoration: none;">
                            <span id="preview-announcement-link-text">{{ $data['config_announcement_link_text'] ?: 'Pelajari Selengkapnya' }}</span> <i class="fa fa-arrow-right font-10"></i>
                          </a>
                        </div>
                        {{-- Mock Website Navbar --}}
                        <div class="bg-white p-3 border-top d-flex justify-content-between align-items-center">
                          <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary rounded" style="width: 24px; height: 24px;"></div>
                            <span class="fw-bold font-13 text-dark">Website Header</span>
                          </div>
                          <div class="d-flex gap-2">
                            <span class="badge bg-light text-muted">Menu 1</span>
                            <span class="badge bg-light text-muted">Menu 2</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- 5. TAB COOKIE CONSENT GDPR --}}
            <div class="tab-pane fade" id="tab-cookie" role="tabpanel" aria-labelledby="pills-cookie-tab">
              <div class="row g-4">
                {{-- Form Controls --}}
                <div class="col-lg-7">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-cookie-bite text-secondary me-2"></i> {{ __('config.text_cookie_config') }}
                      </h6>
                    </div>
                    <div class="card-body p-4">
                      {{-- Toggle Switch --}}
                      <div class="form-group mb-4 p-3 rounded-3 border bg-light-subtle d-flex align-items-center justify-content-between">
                        <div>
                          <label class="form-check-label fw-bold text-dark mb-0 d-block" for="toggle-cookie-consent-status">
                            {{ __('config.entry_cookie_status') }}
                          </label>
                          <small class="text-muted">Tampilkan banner persetujuan cookie untuk kepatuhan privasi (GDPR / UU PDP).</small>
                        </div>
                        <div class="form-check form-switch d-inline-flex align-items-center gap-2 m-0 p-0">
                          <input type="hidden" name="config_cookie_consent_status" id="input-cookie-consent-status" value="{{ $data['config_cookie_consent_status'] }}">
                          <input class="form-check-input ms-0" type="checkbox" id="toggle-cookie-consent-status" {{ $data['config_cookie_consent_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_cookie_consent_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-cookie-consent-status" id="label-cookie-consent-status">
                            <span>{{ $data['config_cookie_consent_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>

                      {{-- Consent Message --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-cookie-consent-text">
                          {{ __('config.entry_cookie_text') }}
                        </label>
                        <textarea id="input-cookie-consent-text" name="config_cookie_consent_text" class="form-control" rows="3">{{ $data['config_cookie_consent_text'] }}</textarea>
                      </div>

                      {{-- Button Label --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-cookie-consent-btn">
                          {{ __('config.entry_cookie_btn') }}
                        </label>
                        <input type="text" name="config_cookie_consent_btn" value="{{ $data['config_cookie_consent_btn'] }}" placeholder="Saya Setuju" id="input-cookie-consent-btn" class="form-control"/>
                      </div>

                      <div class="row">
                        {{-- Policy URL --}}
                        <div class="col-md-7 mb-0">
                          <label class="form-label fw-semibold text-dark" for="input-cookie-consent-policy-url">
                            {{ __('config.entry_cookie_policy_url') }}
                          </label>
                          <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa fa-shield-alt text-muted"></i></span>
                            <input type="text" name="config_cookie_consent_policy_url" value="{{ $data['config_cookie_consent_policy_url'] }}" placeholder="/privacy-policy" id="input-cookie-consent-policy-url" class="form-control"/>
                          </div>
                        </div>

                        {{-- Policy Label --}}
                        <div class="col-md-5 mb-0">
                          <label class="form-label fw-semibold text-dark" for="input-cookie-consent-policy-text">
                            {{ __('config.entry_cookie_policy_text') }}
                          </label>
                          <input type="text" name="config_cookie_consent_policy_text" value="{{ $data['config_cookie_consent_policy_text'] }}" placeholder="Kebijakan Privasi" id="input-cookie-consent-policy-text" class="form-control"/>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Live Cookie Banner Preview --}}
                <div class="col-lg-5">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-eye text-primary me-2"></i> Pratinjau Cookie Banner
                      </h6>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-center bg-light-subtle">
                      <div class="card border-0 shadow-lg rounded-3 bg-dark text-white p-3">
                        <div class="d-flex align-items-start gap-2 mb-2">
                          <i class="fa-solid fa-cookie-bite text-warning font-20 mt-1"></i>
                          <div>
                            <span class="fw-bold font-13 d-block">Pemberitahuan Cookie & Privasi</span>
                            <small class="text-white-50 font-12" id="preview-cookie-text">
                              {{ $data['config_cookie_consent_text'] }}
                            </small>
                          </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-secondary">
                          <a href="javascript:void(0)" class="text-info font-12 text-decoration-none" id="preview-cookie-policy-text">
                            {{ $data['config_cookie_consent_policy_text'] ?: 'Kebijakan Privasi' }}
                          </a>
                          <button type="button" class="btn btn-primary btn-sm py-1 px-3 fw-semibold font-12" id="preview-cookie-btn">
                            {{ $data['config_cookie_consent_btn'] ?: 'Saya Setuju' }}
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- 6. TAB CLOUDFLARE TURNSTILE CAPTCHA --}}
            <div class="tab-pane fade" id="tab-captcha" role="tabpanel" aria-labelledby="pills-captcha-tab">
              <div class="row g-4">
                {{-- Form Controls --}}
                <div class="col-lg-7">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-shield-halved text-danger me-2"></i> {{ __('config.text_captcha_config') }}
                      </h6>
                    </div>
                    <div class="card-body p-4">
                      {{-- Toggle Switch --}}
                      <div class="form-group mb-4 p-3 rounded-3 border bg-light-subtle d-flex align-items-center justify-content-between">
                        <div>
                          <label class="form-check-label fw-bold text-dark mb-0 d-block" for="toggle-turnstile-status">
                            {{ __('config.entry_turnstile_status') }}
                          </label>
                          <small class="text-muted">{{ __('config.help_turnstile_status') }}</small>
                        </div>
                        <div class="form-check form-switch d-inline-flex align-items-center gap-2 m-0 p-0">
                          <input type="hidden" name="config_turnstile_status" id="input-turnstile-status" value="{{ $data['config_turnstile_status'] }}">
                          <input class="form-check-input ms-0" type="checkbox" id="toggle-turnstile-status" {{ $data['config_turnstile_status'] == '1' ? 'checked' : '' }}>
                          <label class="form-check-label fw-bold mb-0 {{ $data['config_turnstile_status'] == '1' ? 'text-success' : 'text-muted' }}" for="toggle-turnstile-status" id="label-turnstile-status">
                            <span>{{ $data['config_turnstile_status'] == '1' ? __('config.text_enabled') : __('config.text_disabled') }}</span>
                          </label>
                        </div>
                      </div>

                      {{-- Site Key --}}
                      <div class="form-group mb-3">
                        <label class="form-label fw-semibold text-dark" for="input-turnstile-site-key">
                          {{ __('config.entry_turnstile_site_key') }}
                        </label>
                        <div class="input-group">
                          <span class="input-group-text bg-light"><i class="fa fa-key text-muted"></i></span>
                          <input type="text" name="config_turnstile_site_key" value="{{ $data['config_turnstile_site_key'] }}" placeholder="0x4AAAAAA..." id="input-turnstile-site-key" class="form-control font-monospace"/>
                        </div>
                        <small class="text-muted font-12"><i class="fa fa-info-circle"></i> {{ __('config.help_turnstile_site_key') }}</small>
                      </div>

                      {{-- Secret Key --}}
                      <div class="form-group mb-0">
                        <label class="form-label fw-semibold text-dark" for="input-turnstile-secret-key">
                          {{ __('config.entry_turnstile_secret_key') }}
                        </label>
                        <div class="input-group">
                          <span class="input-group-text bg-light"><i class="fa fa-lock text-muted"></i></span>
                          <input type="password" name="config_turnstile_secret_key" value="{{ $data['config_turnstile_secret_key'] }}" placeholder="0x4AAAAAA..." id="input-turnstile-secret-key" class="form-control font-monospace"/>
                          <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('input-turnstile-secret-key', this)">
                            <i class="fa fa-eye"></i>
                          </button>
                        </div>
                        <small class="text-muted font-12"><i class="fa fa-info-circle"></i> {{ __('config.help_turnstile_secret_key') }}</small>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Cloudflare Turnstile Guide Card --}}
                <div class="col-lg-5">
                  <div class="card border rounded-3 h-100 shadow-none">
                    <div class="card-header bg-light py-3 border-bottom">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-cloud text-info me-2"></i> Panduan Cloudflare Turnstile
                      </h6>
                    </div>
                    <div class="card-body p-4">
                      <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                          <i class="fa-solid fa-robot font-22"></i>
                        </div>
                        <div>
                          <h6 class="fw-bold mb-1 text-dark">Privasi Tinggi Tanpa Puzzle</h6>
                          <small class="text-muted">Turnstile memverifikasi pengunjung asli tanpa memaksa pengguna memilih gambar lampu merah atau zebra cross.</small>
                        </div>
                      </div>

                      <div class="border rounded-3 p-3 bg-light mb-3">
                        <span class="fw-semibold font-12 text-dark d-block mb-2">Langkah Registrasi:</span>
                        <ol class="font-12 text-muted ps-3 mb-0">
                          <li class="mb-1">Buka Cloudflare Dashboard &rarr; Menu <strong>Turnstile</strong>.</li>
                          <li class="mb-1">Pilih <strong>Add Site</strong> dan masukkan nama domain Anda.</li>
                          <li class="mb-1">Pilih Mode <strong>Managed</strong> (disarankan).</li>
                          <li>Salin <strong>Site Key</strong> dan <strong>Secret Key</strong> ke kolom di samping.</li>
                        </ol>
                      </div>

                      <a href="https://dash.cloudflare.com/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm w-100">
                        <i class="fa fa-external-link me-1"></i> Buka Cloudflare Dashboard
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- 7. TAB ANALYTICS & SCRIPTS --}}
            <div class="tab-pane fade" id="tab-analytics" role="tabpanel" aria-labelledby="pills-analytics-tab">
              <div class="card border rounded-3 shadow-none">
                <div class="card-header bg-light py-3 border-bottom">
                  <h6 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-chart-line text-purple me-2"></i> {{ __('config.text_analytics_settings') }}
                  </h6>
                </div>
                <div class="card-body p-4">
                  {{-- Google Analytics GA4 --}}
                  <div class="form-group mb-4">
                    <label class="form-label fw-semibold text-dark" for="input-ga-id">
                      {{ __('config.entry_ga_id') }}
                    </label>
                    <div class="input-group" style="max-width: 420px;">
                      <span class="input-group-text bg-light"><i class="fa fa-line-chart text-muted"></i></span>
                      <input type="text" name="config_ga_id" value="{{ $data['config_ga_id'] ?? '' }}" placeholder="G-XXXXXXXXXX" id="input-ga-id" class="form-control font-monospace"/>
                    </div>
                    <small class="text-muted font-12"><i class="fa fa-info-circle"></i> {{ __('config.help_ga_id') }}</small>
                  </div>

                  <div class="row g-4">
                    {{-- Custom Head Scripts --}}
                    <div class="col-lg-6">
                      <div class="form-group mb-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <label class="form-label fw-semibold text-dark mb-0" for="input-custom-head">
                            {{ __('config.entry_custom_head') }}
                          </label>
                          <span class="badge bg-secondary-subtle text-secondary font-11">&lt;/head&gt;</span>
                        </div>
                        <small class="text-muted d-block mb-2 font-12">{{ __('config.help_custom_head') }}</small>
                        <textarea name="config_custom_head" id="input-custom-head" rows="8" class="form-control code-textarea p-3" placeholder="<!-- Masukkan skrip Google Tag Manager, Meta Pixel, atau verifikasi Webmaster di sini -->">{{ $data['config_custom_head'] ?? '' }}</textarea>
                      </div>
                    </div>

                    {{-- Custom Body Scripts --}}
                    <div class="col-lg-6">
                      <div class="form-group mb-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <label class="form-label fw-semibold text-dark mb-0" for="input-custom-body">
                            {{ __('config.entry_custom_body') }}
                          </label>
                          <span class="badge bg-secondary-subtle text-secondary font-11">&lt;/body&gt;</span>
                        </div>
                        <small class="text-muted d-block mb-2 font-12">{{ __('config.help_custom_body') }}</small>
                        <textarea name="config_custom_body" id="input-custom-body" rows="8" class="form-control code-textarea p-3" placeholder="<!-- Masukkan skrip widget pihak ketiga atau noscript GTM sebelum tag penutup body di sini -->">{{ $data['config_custom_body'] ?? '' }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          {{-- Persistent Sticky Bottom Action Bar --}}
          <div class="sticky-bottom-action d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="text-muted small">
              <i class="fa fa-info-circle me-1 text-primary"></i> Pastikan perubahan telah diperiksa sebelum menekan tombol Simpan.
            </div>
            <div class="d-flex align-items-center gap-2">
              <button id="button-cancel" data-toggle="tooltip" title="{{ __('config.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-outline-secondary px-4 fw-semibold" type="button">
                <i class="fa fa-times me-1"></i> {{ __('config.button_cancel') }}
              </button>
              <button id="button-save" data-toggle="tooltip" title="{{ __('config.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Menyimpan..." class="btn btn-primary px-4 fw-bold shadow-sm" type="button">
                <i class="fa fa-save me-1"></i> {{ __('config.button_save') }}
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">

  // Open File Manager Modal
  function openFileManager(thumbId, inputId) {
    $('#modal-image').remove();
    $.ajax({
      url: "{{ route('filemanager') }}?target=" + inputId + "&thumb=" + thumbId,
      dataType: 'html',
      success: function(html) {
        $('body').append('<div id="modal-image" class="modal fade">' + html + '</div>');
        var myModal = new bootstrap.Modal(document.getElementById('modal-image'));
        myModal.show();
      }
    });
  }

  // Clear Image Value & Restore Placeholder
  function clearImage(thumbId, inputId, placeholder) {
    $('#' + inputId).val('');
    $('#' + thumbId).find('img').attr('src', placeholder);
  }

  // Toggle Password Visibility
  function togglePasswordVisibility(targetInputId, btn) {
    var $input = $('#' + targetInputId);
    var $icon = $(btn).find('i');
    if ($input.attr('type') === 'password') {
      $input.attr('type', 'text');
      $icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
      $input.attr('type', 'password');
      $icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
  }

  $(document).ready(function() {

    // Sync header save button to bottom save button
    $('#button-header-save').on('click', function() {
      $('#button-save').trigger('click');
    });

    // Toggle Cloudflare Turnstile Switch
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

    // Toggle WhatsApp Switch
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

    // Live preview WhatsApp inputs
    $('#input-whatsapp-title').on('input', function() {
      var val = $(this).val();
      $('#preview-whatsapp-title').text(val ? val : 'Customer Support');
    });
    $('#input-whatsapp-description').on('input', function() {
      var val = $(this).val();
      $('#preview-whatsapp-description').text(val ? val : 'Halo! Ada yang bisa kami bantu?');
    });

    // Toggle Announcement Bar Switch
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

    // Color Pickers & Live Preview Announcement
    $('#picker-announcement-bg').on('input', function() {
      var val = $(this).val();
      $('#input-announcement-bg').val(val);
      $('#preview-announcement-bar').css('background-color', val);
    });
    $('#input-announcement-bg').on('input', function() {
      var val = $(this).val();
      $('#picker-announcement-bg').val(val);
      $('#preview-announcement-bar').css('background-color', val);
    });

    $('#picker-announcement-color').on('input', function() {
      var val = $(this).val();
      $('#input-announcement-color').val(val);
      $('#preview-announcement-bar').css('color', val);
    });
    $('#input-announcement-color').on('input', function() {
      var val = $(this).val();
      $('#picker-announcement-color').val(val);
      $('#preview-announcement-bar').css('color', val);
    });

    $('#input-announcement-text').on('input', function() {
      var val = $(this).val();
      $('#preview-announcement-text').text(val ? val : 'Diskon Spesial 50% Khusus Hari Ini!');
    });
    $('#input-announcement-link-text').on('input', function() {
      var val = $(this).val();
      $('#preview-announcement-link-text').text(val ? val : 'Pelajari Selengkapnya');
    });

    // Toggle Cookie Consent Switch
    $('#toggle-cookie-consent-status').on('change', function() {
      var isChecked = $(this).is(':checked');
      if (isChecked) {
        $('#input-cookie-consent-status').val('1');
        $('#label-cookie-consent-status')
          .removeClass('text-muted')
          .addClass('text-success')
          .find('span')
          .text('{{ __("config.text_enabled") }}');
      } else {
        $('#input-cookie-consent-status').val('0');
        $('#label-cookie-consent-status')
          .removeClass('text-success')
          .addClass('text-muted')
          .find('span')
          .text('{{ __("config.text_disabled") }}');
      }
    });

    // Live preview Cookie Consent
    $('#input-cookie-consent-text').on('input', function() {
      var val = $(this).val();
      $('#preview-cookie-text').text(val);
    });
    $('#input-cookie-consent-btn').on('input', function() {
      var val = $(this).val();
      $('#preview-cookie-btn').text(val ? val : 'Saya Setuju');
    });
    $('#input-cookie-consent-policy-text').on('input', function() {
      var val = $(this).val();
      $('#preview-cookie-policy-text').text(val ? val : 'Kebijakan Privasi');
    });

  });

  // Save Config via AJAX
  $('#button-save').on('click', function() {
    var button = $(this);
    var headerBtn = $('#button-header-save');
    var last = button.html();
    var lastHeader = headerBtn.html();

    $.ajax({
      url: '{{ route("config.save") }}',
      type: 'post',
      data: $('#form-config').serialize(),
      dataType: 'json',
      beforeSend: function() {
        button.html(button.attr("data-loading-text")).prop('disabled', true);
        headerBtn.html(headerBtn.attr("data-loading-text")).prop('disabled', true);
      },
      complete: function() {
        button.html(last).prop('disabled', false);
        headerBtn.html(lastHeader).prop('disabled', false);
      },
      success: function(json) {
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json['status'] == 'error') {
          if (json['message']) {
            $('#form-config').prepend(`
              <div class="alert alert-warning alert-dismissible fade show m-3" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));
            if ($(element).parent().hasClass('input-group')) {
              $(element).parent().after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            } else {
              $(element).after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().addClass('has-error');
          // Scroll to top of form
          $('html, body').animate({ scrollTop: $('#form-config').offset().top - 80 }, 300);
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('.alert-dismissible').remove();
        $('#form-config').prepend(`
          <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + (xhr.responseJSON?.message || xhr.responseText) + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

  // Send Test Mail via AJAX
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
        button.html(button.attr("data-loading-text")).prop('disabled', true);
      },
      complete: function() {
        button.html(last).prop('disabled', false);
      },
      success: function (json) {
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json['status'] == 'error') {
          if (json['message']) {
            $('#tab-mail').prepend(`
              <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));
            if ($(element).parent().hasClass('input-group')) {
              $(element).parent().after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            } else {
              $(element).after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            }
          }
          $('.text-danger').parent().addClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json.message,
            showConfirmButton: false,
            timer: 2000
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#tab-mail').prepend(`
          <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + (xhr.responseJSON?.message || xhr.responseText) + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

  // Cancel Button Handler
  $('#button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();
    button.html(button.attr("data-loading-text")).prop('disabled', true);
    setTimeout(function () { 
      location = "{{ route('dashboard.index') }}";
      button.html(last).prop('disabled', false);
    }, 200);
  });

</script>
@endpush
