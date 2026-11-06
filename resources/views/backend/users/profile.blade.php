@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .profile-avatar-wrapper {
    position: relative;
    width: 130px;
    height: 130px;
    margin: 0 auto;
    border-radius: 50%;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    border: 4px solid #fff;
    background-color: #f8f9fa;
  }
  .profile-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }
  .profile-avatar-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0, 0, 0, 0.65);
    color: #fff;
    text-align: center;
    padding: 6px 0 8px 0;
    font-size: 11px;
    font-weight: 600;
    opacity: 0;
    transition: opacity 0.25s ease;
    cursor: pointer;
  }
  .profile-avatar-wrapper:hover .profile-avatar-overlay {
    opacity: 1;
  }
  .profile-avatar-wrapper:hover .profile-avatar-img {
    transform: scale(1.05);
  }
  .online-indicator {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #28a745;
    box-shadow: 0 0 0 2px #fff;
    animation: pulse-green 2s infinite;
  }
  @keyframes pulse-green {
    0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
    70% { box-shadow: 0 0 0 6px rgba(40, 167, 69, 0); }
    100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
  }
  .password-strength-bar {
    height: 6px;
    border-radius: 3px;
    transition: width 0.3s ease, background-color 0.3s ease;
  }
  .log-item-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
  }
  .nav-tabs.tabs-line {
    border-bottom: 2px solid #ebedf2;
  }
  .nav-tabs.tabs-line .nav-link {
    border: none;
    border-bottom: 3px solid transparent;
    color: #575962;
    font-weight: 600;
    padding: 11px 20px;
    background: transparent;
    transition: all 0.2s ease-in-out;
  }
  .nav-tabs.tabs-line .nav-link:hover {
    color: #1572e8;
    border-bottom-color: #cbd5e1;
  }
  .nav-tabs.tabs-line .nav-link.active {
    color: #1572e8;
    border-bottom-color: #1572e8;
    background: transparent;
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
          <i class="fa-solid fa-id-badge text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          {{ __('user.profile_subtitle') }}
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-home me-1"></i> {{ __('user.home') }}
        </a>
        <button type="button" id="button-header-save" class="btn btn-primary btn-sm fw-bold shadow-sm">
          <i class="fa fa-save me-1"></i> {{ __('user.button_save') }}
        </button>
      </div>
    </div>

    {{-- Breadcrumb Navigation --}}
    <div class="card mb-4 border-0 shadow-sm">
      <div class="card-body py-2 px-3 bg-light rounded">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            @foreach ($breadcrumbs as $breadcrumb)
            @if ($breadcrumb['href'] !== '')
            <li class="breadcrumb-item">
              <a href="{{ $breadcrumb['href'] }}" class="text-decoration-none text-primary">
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
    {{-- Form wraps both tabs and actions so all inputs serialize seamlessly --}}
    <form action="#" method="post" enctype="multipart/form-data" id="form-user">
      @csrf
      <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

      {{-- Nav Tabs Navigation --}}
      <ul class="nav nav-tabs tabs-line mb-4" id="profileTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active font-14" id="tab-profile-link" data-bs-toggle="tab" data-bs-target="#tab-profile" type="button" role="tab" aria-controls="tab-profile" aria-selected="true">
            <i class="fa-solid fa-user-gear me-2"></i> {{ __('user.tab_profile') }}
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link font-14" id="tab-security-link" data-bs-toggle="tab" data-bs-target="#tab-security" type="button" role="tab" aria-controls="tab-security" aria-selected="false">
            <i class="fa-solid fa-shield-halved text-warning me-2"></i> {{ __('user.tab_security') }}
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link font-14" id="tab-logs-link" data-bs-toggle="tab" data-bs-target="#tab-logs" type="button" role="tab" aria-controls="tab-logs" aria-selected="false">
            <i class="fa-solid fa-clock-rotate-left text-info me-2"></i> {{ __('user.tab_logs') }}
          </button>
        </li>
      </ul>

      {{-- Tab Panes Content --}}
      <div class="tab-content" id="profileTabContent">

        {{-- TAB 1: DATA DIRI & PROFIL --}}
        <div class="tab-pane fade show active" id="tab-profile" role="tabpanel" aria-labelledby="tab-profile-link">
          <div class="row">
            {{-- Kolom Kiri: Kartu Identitas & Avatar --}}
            <div class="col-lg-4 col-12 mb-4">
              <div class="card border shadow-sm h-100">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                  <h6 class="mb-0 fw-bold text-dark font-14">
                    <i class="fa-solid fa-user-shield text-primary me-2"></i> {{ __('user.detail_profile') }}
                  </h6>
                  <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 font-11">
                    <span class="online-indicator me-1"></span> {{ __('user.entry_active') }}
                  </span>
                </div>

                <div class="card-body text-center pt-4 pb-3">
                  {{-- Interactive Avatar --}}
                  <div class="user-image-box text-center mb-3">
                    <div class="profile-avatar-wrapper mb-2" id="avatar-container">
                      <a href="javascript:void(0);" id="thumb-image" title="{{ __('user.button_choose_image') }}">
                        <img src="{{ $data['thumb'] }}" class="profile-avatar-img" id="img-avatar" alt="Foto Profil" data-placeholder="{{ $data['placeholder'] }}" />
                        <div class="profile-avatar-overlay">
                          <i class="fa fa-camera mb-1 d-block font-14"></i>
                          {{ __('user.button_choose_image') }}
                        </div>
                      </a>
                      <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mb-2">
                      <button type="button" class="btn btn-outline-primary btn-sm py-1 px-2" id="button-choose-avatar" title="{{ __('user.button_choose_image') }}">
                        <i class="fa fa-folder-open me-1"></i> {{ __('user.button_choose_image') }}
                      </button>
                      <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2" id="button-clear-avatar" title="{{ __('user.button_clear_image') }}">
                        <i class="fa fa-trash-can me-1"></i> {{ __('user.button_clear_image') }}
                      </button>
                    </div>
                  </div>

                  <h5 class="fw-bold mb-1 text-dark" id="display-fullname">{{ $data['full_name'] ?: 'Administrator' }}</h5>
                  <div class="text-muted font-13 mb-2" id="display-username">{{ '@' . $data['user_name'] }}</div>

                  <div class="mb-3">
                    <span class="badge bg-primary px-3 py-2 rounded-pill font-12 shadow-sm">
                      <i class="fa-solid fa-shield-halved me-1"></i> {{ $data['group_name'] }}
                    </span>
                  </div>

                  {{-- Stat Boxes --}}
                  <div class="row g-2 mb-3 text-center">
                    <div class="col-6">
                      <div class="p-2 border rounded bg-light">
                        <div class="text-muted font-11 fw-semibold text-uppercase">{{ __('user.profile_total_logins') }}</div>
                        <div class="fw-bold font-18 text-primary">{{ number_format($loginCount) }}</div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="p-2 border rounded bg-light">
                        <div class="text-muted font-11 fw-semibold text-uppercase">{{ __('user.profile_total_acts') }}</div>
                        <div class="fw-bold font-18 text-info">{{ number_format($activityCount) }}</div>
                      </div>
                    </div>
                  </div>

                  {{-- User Detail List --}}
                  <ul class="list-group list-group-flush text-start font-13">
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                      <span class="text-muted"><i class="fa fa-envelope text-secondary me-2"></i> Email</span>
                      <span class="fw-semibold text-truncate ms-2" style="max-width: 180px;" id="display-email">{{ $data['email'] }}</span>
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                      <span class="text-muted"><i class="fa-brands fa-whatsapp text-success me-2"></i> WhatsApp</span>
                      <span class="fw-semibold" id="display-phone">{{ $data['phone'] ?: '-' }}</span>
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                      <span class="text-muted"><i class="fa fa-calendar-check text-secondary me-2"></i> {{ __('user.profile_joined_at') }}</span>
                      <span class="fw-semibold">{{ $data['created_at'] }}</span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            {{-- Kolom Kanan: Form Data Diri & Kontak --}}
            <div class="col-lg-8 col-12 mb-4">
              <div class="card border shadow-sm h-100">
                <div class="card-header bg-light py-2">
                  <h6 class="mb-0 fw-bold text-dark font-14">
                    <i class="fa-solid fa-address-card text-primary me-2"></i> {{ __('user.profile_personal_info') }}
                  </h6>
                </div>
                <div class="card-body p-4">
                  <div class="row">
                    {{-- Username (Readonly) --}}
                    <div class="col-md-6 col-12 mb-3">
                      <div class="form-group mb-0">
                        <label class="control-label fw-bold font-13 mb-1" for="input-username">
                          {{ __('user.entry_username') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa-solid fa-lock font-15 text-muted"></i>
                          </div>
                          <input type="text" name="user_name" value="{{ $data['user_name'] }}" id="input-username" class="form-control bg-light" readonly="readonly"/>
                        </div>
                        <small class="text-muted mt-1 d-block font-11">Username bersifat permanen untuk integritas sistem audit.</small>
                      </div>
                    </div>

                    {{-- Full Name --}}
                    <div class="col-md-6 col-12 mb-3">
                      <div class="form-group mb-0">
                        <label class="control-label fw-bold font-13 mb-1" for="input-fullname">
                          {{ __('user.entry_fullname') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-id-card font-15 text-muted"></i>
                          </div>
                          <input type="text" name="full_name" value="{{ $data['full_name'] }}" placeholder="{{ __('user.entry_fullname') }}" id="input-fullname" class="form-control" autocomplete="name" required/>
                        </div>
                        <small class="text-muted mt-1 d-block font-11">Nama lengkap yang ditampilkan di header dan log aktivitas.</small>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    {{-- Email Address --}}
                    <div class="col-md-6 col-12 mb-3">
                      <div class="form-group mb-0">
                        <label class="control-label fw-bold font-13 mb-1" for="input-email">
                          {{ __('user.entry_email') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-envelope font-15 text-muted"></i>
                          </div>
                          <input type="email" name="email" value="{{ $data['email'] }}" placeholder="contoh: admin@domain.com" id="input-email" class="form-control" autocomplete="email" required/>
                        </div>
                        <small class="text-muted mt-1 d-block font-11">{{ __('user.help_email') }}</small>
                      </div>
                    </div>

                    {{-- Phone / WhatsApp --}}
                    <div class="col-md-6 col-12 mb-3">
                      <div class="form-group mb-0">
                        <label class="control-label fw-bold font-13 mb-1" for="input-phone">
                          {{ __('user.entry_phone') }}
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa-brands fa-whatsapp font-16 text-success"></i>
                          </div>
                          <input type="text" name="phone" value="{{ $data['phone'] }}" placeholder="contoh: 08123456789 atau 628..." id="input-phone" class="form-control" autocomplete="tel"/>
                        </div>
                        <small class="text-muted mt-1 d-block font-11">{{ __('user.help_phone') }}</small>
                      </div>
                    </div>
                  </div>

                  <hr class="my-3">
                  <div class="text-muted font-12">
                    <i class="fa-solid fa-circle-info text-info me-1"></i> Data kontak di atas digunakan untuk pemberitahuan sistem dan pemulihan akun.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- TAB 2: KEAMANAN & KATA SANDI --}}
        <div class="tab-pane fade" id="tab-security" role="tabpanel" aria-labelledby="tab-security-link">
          <div class="card border shadow-sm mb-4">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark font-14">
                <i class="fa-solid fa-shield-halved text-warning me-2"></i> {{ __('user.profile_security') }}
              </h6>
            </div>
            <div class="card-body p-4">
              <div class="alert alert-info py-2 px-3 font-13 mb-4 border-0 bg-info-subtle text-info-emphasis">
                <i class="fa fa-circle-info me-1"></i> {{ __('user.profile_password_note') }}
              </div>

              <div class="row">
                {{-- Password Baru --}}
                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-13 mb-1" for="input-password">
                      {{ __('user.entry_password') }} Baru
                    </label>
                    <div class="input-group">
                      <span class="input-group-text bg-white"><i class="fa fa-key text-muted"></i></span>
                      <input type="password" name="password" value="" placeholder="Masukkan password baru..." id="input-password" class="form-control" autocomplete="new-password"/>
                      <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#input-password" title="Tampilkan / Sembunyikan Sandi">
                        <i class="fa fa-eye"></i>
                      </button>
                    </div>

                    {{-- Strength Meter Bar --}}
                    <div class="mt-2">
                      <div class="progress" style="height: 5px;">
                        <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
                      </div>
                      <div class="d-flex justify-content-between align-items-center mt-1">
                        <small id="password-strength-text" class="text-muted font-11">Kekuatan Sandi: Belum diisi</small>
                        <small class="text-muted font-10">Min. 6 Karakter</small>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-13 mb-1" for="input-confirm">
                      {{ __('user.entry_confirm') }} Baru
                    </label>
                    <div class="input-group">
                      <span class="input-group-text bg-white"><i class="fa fa-shield-halved text-muted"></i></span>
                      <input type="password" name="confirm" value="" placeholder="Ulangi password baru..." id="input-confirm" class="form-control" autocomplete="new-password"/>
                      <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#input-confirm" title="Tampilkan / Sembunyikan Sandi">
                        <i class="fa fa-eye"></i>
                      </button>
                    </div>
                    <small id="password-match-text" class="text-muted mt-1 d-block font-11">Ulangi password baru yang sama persis.</small>
                  </div>
                </div>
              </div>

              <div class="card bg-light border mt-3 p-3">
                <h6 class="fw-bold font-13 mb-2 text-dark"><i class="fa-solid fa-lightbulb text-warning me-1"></i> Rekomendasi Keamanan:</h6>
                <ul class="mb-0 font-12 text-muted ps-3">
                  <li>Gunakan minimal 8 karakter dengan perpaduan huruf besar, huruf kecil, angka, dan simbol unik.</li>
                  <li>Hindari penggunaan nama lengkap, tanggal lahir, atau kata sandi yang mudah ditebak.</li>
                  <li>Perbarui kata sandi Anda secara berkala untuk menjaga integritas sistem.</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        {{-- TAB 3: RIWAYAT SESI & AKTIVITAS --}}
        <div class="tab-pane fade" id="tab-logs" role="tabpanel" aria-labelledby="tab-logs-link">
          <div class="row">
            {{-- Col 1: 5 Sesi Login Terakhir --}}
            <div class="col-lg-6 col-12 mb-4">
              <div class="card border shadow-sm h-100">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                  <h6 class="mb-0 fw-bold text-dark font-14">
                    <i class="fa-solid fa-clock-rotate-left text-warning me-2"></i> {{ __('user.profile_recent_logins') }}
                  </h6>
                  <a href="{{ route('login-history') }}" class="font-12 text-primary text-decoration-none">
                    {{ __('user.profile_view_logins') }} &rarr;
                  </a>
                </div>
                <div class="card-body p-0">
                  @if ($recentLogins->isEmpty())
                  <div class="text-center py-5 text-muted font-13">
                    <i class="fa fa-shield-alt font-28 mb-2 d-block text-secondary"></i>
                    Belum ada riwayat sesi login tercatat.
                  </div>
                  @else
                  <ul class="list-group list-group-flush font-13">
                    @foreach ($recentLogins as $login)
                    <li class="list-group-item px-3 py-2 d-flex align-items-center gap-2">
                      <div class="log-item-icon {{ $login->status === 'success' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                        <i class="fa-solid {{ str_contains(strtolower($login->device ?? ''), 'mobile') ? 'fa-mobile-screen' : 'fa-laptop' }}"></i>
                      </div>
                      <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-center">
                          <span class="fw-semibold text-truncate font-12">{{ $login->browser ?: 'Browser' }} ({{ $login->platform ?: 'OS' }})</span>
                          <span class="badge {{ $login->status === 'success' ? 'bg-success' : 'bg-danger' }} font-10">
                            {{ $login->status === 'success' ? 'Sukses' : 'Gagal' }}
                          </span>
                        </div>
                        <div class="text-muted font-11 d-flex justify-content-between">
                          <span><i class="fa fa-network-wired me-1"></i> {{ $login->ip_address }}</span>
                          <span>{{ date('d M Y, H:i', strtotime($login->created_at)) }}</span>
                        </div>
                      </div>
                    </li>
                    @endforeach
                  </ul>
                  @endif
                </div>
              </div>
            </div>

            {{-- Col 2: 5 Log Aktivitas Terakhir --}}
            <div class="col-lg-6 col-12 mb-4">
              <div class="card border shadow-sm h-100">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                  <h6 class="mb-0 fw-bold text-dark font-14">
                    <i class="fa-solid fa-list-check text-info me-2"></i> {{ __('user.profile_recent_acts') }}
                  </h6>
                  <a href="{{ route('activity-log') }}" class="font-12 text-primary text-decoration-none">
                    {{ __('user.profile_view_acts') }} &rarr;
                  </a>
                </div>
                <div class="card-body p-0">
                  @if ($recentActivities->isEmpty())
                  <div class="text-center py-5 text-muted font-13">
                    <i class="fa fa-file-lines font-28 mb-2 d-block text-secondary"></i>
                    Belum ada log aktivitas tercatat.
                  </div>
                  @else
                  <ul class="list-group list-group-flush font-13">
                    @foreach ($recentActivities as $act)
                    <li class="list-group-item px-3 py-2">
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-secondary font-10 text-uppercase">{{ $act->module ?: 'System' }}</span>
                        <span class="text-muted font-10">{{ date('d M Y, H:i', strtotime($act->created_at)) }}</span>
                      </div>
                      <div class="text-dark font-12 text-truncate" title="{{ $act->description }}">
                        {{ $act->description }}
                      </div>
                    </li>
                    @endforeach
                  </ul>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      {{-- CARD TOMBOL SAVE & CANCEL (DI LUAR TAB - SELALU TERLIHAT) --}}
      <div class="card border shadow-sm mt-2">
        <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="text-muted font-12">
            <i class="fa-solid fa-circle-check text-success me-1"></i> Perubahan pada tab manapun akan tersimpan saat menekan tombol <strong>Simpan Perubahan</strong>.
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary px-3" id="button-cancel">
              <i class="fa fa-times me-1"></i> {{ __('user.button_cancel') }}
            </a>
            <button id="button-save" data-toggle="tooltip" title="{{ __('user.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Menyimpan..." class="btn btn-primary fw-bold px-4 shadow-sm" type="button">
              <i class="fa fa-save me-1"></i> {{ __('user.button_save') }} Perubahan
            </button>
          </div>
        </div>
      </div>

    </form>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  // Sync live text from inputs to preview card
  $('#input-fullname').on('input', function() {
    const val = $(this).val().trim();
    $('#display-fullname').text(val || 'Administrator');
  });

  $('#input-email').on('input', function() {
    const val = $(this).val().trim();
    $('#display-email').text(val || '-');
  });

  $('#input-phone').on('input', function() {
    const val = $(this).val().trim();
    $('#display-phone').text(val || '-');
  });

  // Toggle Password Visibility
  $('.toggle-password').on('click', function() {
    const target = $($(this).data('target'));
    const icon = $(this).find('i');
    if (target.attr('type') === 'password') {
      target.attr('type', 'text');
      icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
      target.attr('type', 'password');
      icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
  });

  // Password Strength Meter
  $('#input-password').on('input', function() {
    const password = $(this).val();
    const bar = $('#password-strength-bar');
    const text = $('#password-strength-text');

    if (!password) {
      bar.css('width', '0%').removeClass('bg-danger bg-warning bg-info bg-success');
      text.text('Kekuatan Sandi: Belum diisi').removeClass('text-danger text-warning text-info text-success').addClass('text-muted');
      checkPasswordMatch();
      return;
    }

    let score = 0;
    if (password.length >= 6) score++;
    if (password.length >= 10) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;

    bar.removeClass('bg-danger bg-warning bg-info bg-success');
    text.removeClass('text-danger text-warning text-info text-success text-muted');

    if (score <= 1) {
      bar.css('width', '25%').addClass('bg-danger');
      text.text('Kekuatan Sandi: Sangat Lemah').addClass('text-danger');
    } else if (score === 2) {
      bar.css('width', '50%').addClass('bg-warning');
      text.text('Kekuatan Sandi: Lemah').addClass('text-warning');
    } else if (score === 3 || score === 4) {
      bar.css('width', '75%').addClass('bg-info');
      text.text('Kekuatan Sandi: Sedang/Kuat').addClass('text-info');
    } else {
      bar.css('width', '100%').addClass('bg-success');
      text.text('Kekuatan Sandi: Sangat Kuat!').addClass('text-success');
    }

    checkPasswordMatch();
  });

  $('#input-confirm').on('input', function() {
    checkPasswordMatch();
  });

  function checkPasswordMatch() {
    const p = $('#input-password').val();
    const c = $('#input-confirm').val();
    const feedback = $('#password-match-text');

    if (!p && !c) {
      feedback.text('Ulangi password baru yang sama persis.').removeClass('text-danger text-success').addClass('text-muted');
      return;
    }

    if (p && c) {
      if (p === c) {
        feedback.html('<i class="fa fa-check text-success me-1"></i> Password cocok.').removeClass('text-danger text-muted').addClass('text-success');
      } else {
        feedback.html('<i class="fa fa-times text-danger me-1"></i> Konfirmasi password tidak cocok!').removeClass('text-success text-muted').addClass('text-danger');
      }
    }
  }

  // Image picker direct File Manager launcher
  function openFileManager(thumbId, inputId) {
    $('#modal-image').remove();
    $.ajax({
      url: "{{ route('filemanager') }}?target=" + inputId + "&thumb=" + thumbId,
      dataType: 'html',
      success: function(html) {
        $('body').append('<div id="modal-image" class="modal">' + html + '</div>');
        $('#modal-image').modal('show');
      }
    });
  }

  $('#button-choose-avatar').on('click', function(e) {
    e.preventDefault();
    openFileManager('thumb-image', 'input-image');
  });

  $('#thumb-image').on('click', function(e) {
    e.preventDefault();
    openFileManager('thumb-image', 'input-image');
  });

  $('#button-clear-avatar').on('click', function(e) {
    e.preventDefault();
    const $img = $('#thumb-image img');
    $img.attr('src', $img.data('placeholder'));
    $('#input-image').val('');
  });

  // Header quick save button sync
  $('#button-header-save').on('click', function() {
    $('#button-save').trigger('click');
  });

  // Submit Profile Form via AJAX
  $('#button-save').on('click', function() {
    const button = $(this);
    const last = button.html();

    $.ajax({
      url: "{{ route('profile.save') }}",
      type: "POST",
      data: $('#form-user').serialize(),
      dataType: "json",
      beforeSend: function() {
        button.html(button.attr("data-loading-text"));
        button.prop('disabled', true);
        $('#button-header-save').prop('disabled', true);
      },
      complete: function() {
        button.html(last);
        button.prop('disabled', false);
        $('#button-header-save').prop('disabled', false);
      },
      success: function(json) {
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json.status === 'error') {
          if (json.message) {
            $('#form-user').prepend(`
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-triangle me-2"></i> ${json.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          if (json.error) {
            let firstErrorElement = null;
            for (let i in json.error) {
              let element = $('#input-' + i.replace('_', '-'));
              if (element.length) {
                if (!firstErrorElement) firstErrorElement = element;
                if (element.closest('.input-group').length) {
                  element.closest('.input-group').after('<div class="text-danger font-12 mt-1">' + json.error[i] + '</div>');
                } else if (element.closest('.input-group-icon').length) {
                  element.closest('.input-group-icon').after('<div class="text-danger font-12 mt-1">' + json.error[i] + '</div>');
                } else {
                  element.after('<div class="text-danger font-12 mt-1">' + json.error[i] + '</div>');
                }
              }
            }

            // Switch to tab containing the error if not in active tab
            if (firstErrorElement) {
              const tabPane = firstErrorElement.closest('.tab-pane');
              if (tabPane.length && !tabPane.hasClass('active')) {
                const tabId = tabPane.attr('id');
                $(`button[data-bs-target="#${tabId}"]`).trigger('click');
              }
            }
          }
        } else {
          Swal.fire({
            icon: "success",
            title: json.message || "{{ __('user.success_save') }}",
            showConfirmButton: false,
            timer: 1500
          }).then(() => {
            window.location.reload();
          });
        }
      },
      error: function(xhr) {
        const msg = xhr.responseJSON?.message || 'Terjadi kesalahan sistem saat memperbarui profil.';
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: msg
        });
      }
    });
  });
});
</script>
@endpush
