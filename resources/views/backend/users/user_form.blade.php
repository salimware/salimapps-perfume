@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .profile-avatar-wrapper {
    position: relative;
    width: 140px;
    height: 140px;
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
  .password-strength-bar {
    height: 6px;
    border-radius: 3px;
    transition: width 0.3s ease, background-color 0.3s ease;
  }
  /* Bootstrap-select di dalam input-group-icon (multiple lokasi) */
  .input-group-icon .bootstrap-select > .dropdown-toggle {
    padding-left: 33px;
    min-height: 38px;
    border: 1px solid #ced4da;
    background-color: #fff;
  }
  .input-group-icon .bootstrap-select > .dropdown-toggle:focus,
  .input-group-icon .bootstrap-select.show > .dropdown-toggle {
    border-color: #86b7fe;
    box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
  }
  .input-group-icon .bootstrap-select .dropdown-menu {
    z-index: 1060;
  }
  .input-group-icon .bootstrap-select .filter-option-inner-inner {
    color: #212529;
  }
  .online-indicator {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #28a745;
    box-shadow: 0 0 0 2px #fff;
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  {{-- Header Bar --}}
  <div class="page-heading">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-3">
      <div>
        <h1 class="page-title mb-1 fw-bold text-dark font-22">
          <i class="fa-solid fa-user-pen text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          {{ $subtitle }} &bull; {{ __('user.subtitle_manage') }}
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <button type="button" id="button-back" class="btn btn-outline-secondary btn-sm" data-toggle="tooltip" title="{{ __('user.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i>">
          <i class="fa fa-reply me-1"></i> {{ __('user.user_list') }}
        </button>
        <button type="button" id="button-header-save" class="btn btn-primary btn-sm fw-bold shadow-sm">
          <i class="fa fa-save me-1"></i> {{ __('user.button_save') }}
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
    <form action="#" method="post" enctype="multipart/form-data" id="form-user">
      @csrf
      <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

      <div class="row">
        {{-- KOLOM KIRI (8 col): Identitas Akun & Keamanan --}}
        <div class="col-lg-8 col-12 mb-3">

          {{-- 1. Kartu Informasi Akun & Data Diri --}}
          <div class="card border shadow-sm mb-4">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-user-shield text-primary me-2"></i> {{ __('user.section_account') }}
              </h6>
            </div>
            <div class="card-body">
              {{-- Username & Full Name Side-by-Side --}}
              <div class="row">
                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-username">
                      {{ __('user.entry_username') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-user-tie font-16 text-muted"></i>
                      </div>
                      <input type="text" name="user_name" value="{{ $data['user_name'] }}" placeholder="{{ __('user.text_example') }}" id="input-username" class="form-control" autocomplete="off" required/>
                    </div>
                    <small class="text-muted mt-1 d-block">{{ __('user.help_username') }}</small>
                  </div>
                </div>

                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-fullname">
                      {{ __('user.entry_fullname') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-id-card font-16 text-muted"></i>
                      </div>
                      <input type="text" name="full_name" value="{{ $data['full_name'] }}" placeholder="{{ __('user.entry_fullname') }}" id="input-fullname" class="form-control" autocomplete="off" required/>
                    </div>
                    <small class="text-muted mt-1 d-block">{{ __('user.help_fullname') }}</small>
                  </div>
                </div>
              </div>

              {{-- Email & Phone Side-by-Side --}}
              <div class="row">
                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-email">
                      {{ __('user.entry_email') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-envelope font-16 text-muted"></i>
                      </div>
                      <input type="email" name="email" value="{{ $data['email'] }}" placeholder="{{ __('user.placeholder_email') }}" id="input-email" class="form-control" autocomplete="off" required/>
                    </div>
                    <small class="text-muted mt-1 d-block">{{ __('user.help_email') }}</small>
                  </div>
                </div>

                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-phone">
                      {{ __('user.entry_phone') }}
                    </label>
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-brands fa-whatsapp font-16 text-success"></i>
                      </div>
                      <input type="text" name="phone" value="{{ $data['phone'] }}" placeholder="{{ __('user.placeholder_phone') }}" id="input-phone" class="form-control" autocomplete="off"/>
                    </div>
                    <small class="text-muted mt-1 d-block">{{ __('user.help_phone') }}</small>
                  </div>
                </div>
              </div>

              {{-- Grup Pengguna / Otoritas --}}
              <div class="form-group mb-3">
                <label class="control-label fw-bold font-14 mb-1" for="input-usergroup">
                  {{ __('user.entry_group') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group-icon">
                  <div class="input-icon">
                    <i class="fa-solid fa-users-gear font-16 text-muted"></i>
                  </div>
                  <select name="user_group_id" id="input-usergroup" class="form-select">
                    <option value="0">{{ __('user.entry_select_group') }}</option>
                    @foreach ($data['usergroups'] as $usergroup)
                    <option value="{{ $usergroup->user_group_id }}" {{ $usergroup->user_group_id == $data['user_group_id'] ? 'selected="selected"' : '' }}>
                      {{ $usergroup->user_group_name }}
                    </option>
                    @endforeach
                  </select>
                </div>
                <small class="text-muted mt-1 d-block">{{ __('user.help_usergroup') }}</small>
              </div>

              {{-- Penautan Lokasi & Role Akses --}}
              <div class="row">
                <div class="col-md-7 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-location-id">
                      {{ __('user.entry_location') }}
                    </label>
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-location-dot font-16 text-muted"></i>
                      </div>
                      <input type="hidden" name="location_ids_present" value="1">
                      <select name="location_ids[]" id="input-location-id" class="selectpicker form-control" multiple data-width="100%" data-live-search="true" data-actions-box="true" title="{{ __('user.entry_location_placeholder') }}" data-selected-text-format="count > 2" data-none-selected-text="{{ __('user.entry_location_placeholder') }}">
                        @foreach ($data['locations'] as $location)
                          <option value="{{ $location->id }}" {{ in_array((int) $location->id, $data['location_ids'] ?? [], true) ? 'selected="selected"' : '' }}>
                            {{ $location->name }} ({{ $location->type === 'warehouse' ? __('perfume.text_warehouse') : __('perfume.text_outlet') }})
                          </option>
                        @endforeach
                      </select>
                    </div>
                    <small class="text-muted mt-1 d-block">{{ __('user.help_location') }}</small>
                  </div>
                </div>
                <div class="col-md-5 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-role">
                      {{ __('user.entry_role') }}
                    </label>
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-user-shield font-16 text-muted"></i>
                      </div>
                      <select name="role" id="input-role" class="form-select">
                        <option value="admin" {{ $data['role'] === 'admin' ? 'selected="selected"' : '' }}>{{ __('user.entry_role_admin') }}</option>
                        <option value="staff" {{ $data['role'] === 'staff' ? 'selected="selected"' : '' }}>{{ __('user.entry_role_staff') }}</option>
                      </select>
                    </div>
                    <small class="text-muted mt-1 d-block">{{ __('user.help_role') }}</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- 2. Kartu Keamanan & Kata Sandi --}}
          <div class="card border shadow-sm mb-3">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-key text-warning me-2"></i> {{ __('user.section_security') }}
              </h6>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-password">
                      {{ __('user.entry_password') }}
                      @if (empty($data['primary_key']))
                      <span class="text-danger">*</span>
                      @endif
                    </label>
                    <div class="input-group">
                      <span class="input-group-text bg-white"><i class="fa fa-key text-muted"></i></span>
                      <input type="password" name="password" value="" placeholder="{{ __('user.entry_password') }}" id="input-password" class="form-control" autocomplete="new-password"/>
                      <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#input-password" title="{{ __('user.text_show_password') }}">
                        <i class="fa fa-eye"></i>
                      </button>
                    </div>
                    @if (!empty($data['primary_key']))
                    <small class="text-muted mt-1 d-block">{{ __('user.help_password_edit') }}</small>
                    @else
                    <small class="text-muted mt-1 d-block">{{ __('user.help_password_default') }}</small>
                    @endif

                    {{-- Password Strength Meter --}}
                    <div class="mt-2">
                      <div class="progress" style="height: 6px; background-color: #e9ecef;">
                        <div class="progress-bar password-strength-bar" id="password-strength-bar" role="progressbar" style="width: 0%;"></div>
                      </div>
                      <small class="d-block mt-1 font-11 text-muted" id="password-strength-text">{{ __('user.password_strength_empty') }}</small>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12 mb-3">
                  <div class="form-group mb-0">
                    <label class="control-label fw-bold font-14 mb-1" for="input-confirm">
                      {{ __('user.entry_confirm') }}
                    </label>
                    <div class="input-group">
                      <span class="input-group-text bg-white"><i class="fa-solid fa-shield-halved text-muted"></i></span>
                      <input type="password" name="confirm" value="" placeholder="{{ __('user.entry_confirm') }}" id="input-confirm" class="form-control" autocomplete="new-password"/>
                      <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#input-confirm" title="{{ __('user.text_show_password') }}">
                        <i class="fa fa-eye"></i>
                      </button>
                    </div>
                    <small class="text-muted mt-1 d-block" id="password-match-text">{{ __('user.help_confirm_password') }}</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

        {{-- KOLOM KANAN (4 col): Aksi, Status, & Avatar --}}
        <div class="col-lg-4 col-12 mb-3">

          {{-- Card Aksi & Status --}}
          <div class="card border shadow-sm mb-3">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-sliders text-info me-2"></i> {{ __('user.section_status_action') }}
              </h6>
            </div>
            <div class="card-body">
              {{-- Switch Status --}}
              <div class="d-flex align-items-center justify-content-between p-3 rounded bg-light border mb-3">
                <div>
                  <label class="form-check-label fw-bold d-block mb-0" for="input-status" style="cursor: pointer;">
                    <span class="online-indicator me-1"></span> {{ __('user.entry_status') }}
                  </label>
                  <small class="{{ $data['status'] == 1 ? 'text-success' : 'text-danger' }} fw-semibold" id="status-label-desc">
                    {{ $data['status'] == 1 ? __('user.entry_active') : __('user.entry_not_active') }}
                  </small>
                </div>
                <div class="form-check form-switch ps-0 m-0">
                  <input type="hidden" name="status" value="0">
                  <input class="form-check-input ms-0" type="checkbox" role="switch" name="status" value="1" id="input-status" {{ $data['status'] == 1 ? 'checked' : '' }} style="width: 2.75em; height: 1.4em; cursor: pointer;">
                </div>
              </div>

              {{-- Tombol Simpan & Batal --}}
              <div class="d-grid gap-2">
                <button id="button-save" data-toggle="tooltip" title="{{ __('user.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> {{ __('user.text_saving') }}" class="btn btn-primary fw-bold py-2 shadow-sm" type="button">
                  <i class="fa fa-save me-1"></i> {{ __('user.button_save') }}
                </button>
                <button id="button-cancel" data-toggle="tooltip" title="{{ __('user.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> {{ __('user.text_loading') }}" class="btn btn-outline-secondary" type="button">
                  <i class="fa fa-times me-1"></i> {{ __('user.button_cancel') }}
                </button>
              </div>
            </div>
          </div>

          {{-- Card Foto Profil --}}
          <div class="card border shadow-sm mb-3">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-image text-success me-2"></i> {{ __('user.entry_image') }}
              </h6>
            </div>
            <div class="card-body text-center user-image-box">
              {{-- Interactive Avatar with Hover Camera Overlay --}}
              <div class="profile-avatar-wrapper mb-3" id="avatar-container">
                <a href="javascript:void(0);" id="thumb-image" title="{{ __('user.button_choose_image') }}">
                  <img src="{{ $data['thumb'] }}" class="profile-avatar-img" id="img-avatar" alt="{{ __('user.entry_image') }}" data-placeholder="{{ $data['placeholder'] }}" />
                  <div class="profile-avatar-overlay">
                    <i class="fa fa-camera mb-1 d-block font-14"></i>
                    {{ __('user.button_choose_image') }}
                  </div>
                </a>
                <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
              </div>

              <div class="d-flex justify-content-center gap-2 mb-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="button-choose-image" title="{{ __('user.button_choose_image') }}">
                  <i class="fa-solid fa-folder-open me-1"></i> {{ __('user.button_choose_image') }}
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="button-clear-image" title="{{ __('user.button_clear_image') }}">
                  <i class="fa-solid fa-trash-can me-1"></i> {{ __('user.button_clear_image') }}
                </button>
              </div>
              <small class="text-muted d-block mt-2 font-11">
                <i class="fa-solid fa-circle-info me-1"></i> {{ __('user.help_image') }}
              </small>
            </div>
          </div>

          {{-- Live Mini Preview Card --}}
          <div class="card border shadow-sm">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-address-card text-purple me-2"></i> {{ __('user.section_user_summary') }}
              </h6>
            </div>
            <div class="card-body text-center py-3">
              <h6 class="fw-bold text-dark mb-1" id="display-fullname">{{ $data['full_name'] ?: __('user.text_new_user') }}</h6>
              <div class="text-muted small mb-2" id="display-username">{{ $data['user_name'] ? '@' . $data['user_name'] : '@username' }}</div>
              <div>
                <span class="badge bg-secondary px-3 py-1 font-11" id="display-usergroup">
                  <i class="fa-solid fa-shield-halved me-1"></i>
                  @php
                    $activeGroup = $data['usergroups']->firstWhere('user_group_id', $data['user_group_id']);
                  @endphp
                  {{ $activeGroup ? $activeGroup->user_group_name : __('user.text_not_set') }}
                </span>
              </div>
            </div>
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
  // Live update status switch label
  $('#input-status').on('change', function() {
    if ($(this).is(':checked')) {
      $('#status-label-desc').text("{{ __('user.entry_active') }}").removeClass('text-danger').addClass('text-success');
    } else {
      $('#status-label-desc').text("{{ __('user.entry_not_active') }}").removeClass('text-success').addClass('text-danger');
    }
  });

  // Live Sync to Mini Preview
  $('#input-fullname').on('input', function() {
    const val = $(this).val().trim();
    $('#display-fullname').text(val || "{{ __('user.text_new_user') }}");
  });

  $('#input-username').on('input', function() {
    const val = $(this).val().trim();
    $('#display-username').text(val ? '@' + val : '@username');
  });

  $('#input-usergroup').on('change', function() {
    const text = $(this).find('option:selected').text().trim();
    if ($(this).val() !== '0') {
      $('#display-usergroup').html('<i class="fa-solid fa-shield-halved me-1"></i> ' + text);
    } else {
      $('#display-usergroup').html('<i class="fa-solid fa-shield-halved me-1"></i> ' + @json(__('user.text_not_set')));
    }
  });

  // Inisialisasi bootstrap-select (caret & dropdown mengikuti halaman lain)
  $('#input-location-id').selectpicker();

  // Lokasi operasional & role akses harus konsisten
  $('#input-location-id').on('changed.bs.select', function() {
    if (($(this).val() || []).length > 0) {
      $('#input-role').val('staff');
    }
  });
  $('#input-role').on('change', function() {
    if ($(this).val() === 'admin') {
      $('#input-location-id').selectpicker('val', []);
    }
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
      text.text(@json(__('user.password_strength_empty'))).removeClass('text-danger text-warning text-info text-success').addClass('text-muted');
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
      text.text(@json(__('user.password_strength_very_weak'))).addClass('text-danger');
    } else if (score === 2) {
      bar.css('width', '50%').addClass('bg-warning');
      text.text(@json(__('user.password_strength_weak'))).addClass('text-warning');
    } else if (score === 3 || score === 4) {
      bar.css('width', '75%').addClass('bg-info');
      text.text(@json(__('user.password_strength_medium'))).addClass('text-info');
    } else {
      bar.css('width', '100%').addClass('bg-success');
      text.text(@json(__('user.password_strength_strong'))).addClass('text-success');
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
      feedback.text(@json(__('user.help_confirm_password'))).removeClass('text-danger text-success').addClass('text-muted');
      return;
    }

    if (p && c) {
      if (p === c) {
        feedback.html('<i class="fa fa-check text-success me-1"></i> ' + @json(__('user.password_match_ok'))).removeClass('text-danger text-muted').addClass('text-success');
      } else {
        feedback.html('<i class="fa fa-times text-danger me-1"></i> ' + @json(__('user.password_match_fail'))).removeClass('text-success text-muted').addClass('text-danger');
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

  $('#button-choose-image').on('click', function(e) {
    e.preventDefault();
    openFileManager('thumb-image', 'input-image');
  });

  $('#thumb-image').on('click', function(e) {
    e.preventDefault();
    openFileManager('thumb-image', 'input-image');
  });

  $('#button-clear-image').on('click', function(e) {
    e.preventDefault();
    var $img = $('#thumb-image img');
    $img.attr('src', $img.data('placeholder'));
    $('#input-image').val('');
  });

  // Header quick save button sync
  $('#button-header-save').on('click', function() {
    $('#button-save').trigger('click');
  });
});

// In-place AJAX Save
$('#button-save').on('click', function() {
  var button = $(this);
  var headerBtn = $('#button-header-save');
  var last = button.html();
  var lastHeader = headerBtn.html();

  $.ajax({
    url: '{{ route("users.save") }}',
    type: 'post',
    data: $('#form-user').serialize(),
    dataType: 'json',
    beforeSend: function() {
      button.html(button.attr("data-loading-text"));
      button.prop('disabled', true);
      headerBtn.prop('disabled', true);
    },
    complete: function() {
      button.html(last);
      button.prop('disabled', false);
      headerBtn.prop('disabled', false);
    },
    success: function(json) {
      $('#div-warning').remove();
      $('.alert-dismissible, .text-danger').remove();
      $('.form-group').removeClass('has-error');

      if (json['status'] == 'error') {
        if (json['message']) {
          $('#form-user').prepend(`
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
              <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          `);
        }

        for (i in json['error']) {
          var errorKey = i.replace('_ids', '').replace('_', '-');
          if (i === 'location_ids') {
            errorKey = 'location-id';
          }
          var element = $('#input-' + errorKey);

          if (i === 'location_ids') {
            $(element).closest('.bootstrap-select').after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            continue;
          }

          if ($(element).parent().hasClass('input-group-icon') || $(element).parent().hasClass('input-group')) {
            $(element).parent().after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
          } else {
            $(element).after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
          }
        }

        $('.text-danger').parent().parent().addClass('has-error');
        $('#form-user').removeClass('has-error');
      } else {
        // Success in-place update
        if (json['primary_key']) {
          $('input[name="primary_key"]').val(json['primary_key']);
          var newUrl = "{{ route('users.edit') }}?primary_key=" + encodeURIComponent(json['primary_key']);
          window.history.replaceState({ path: newUrl }, '', newUrl);
        }

        $('.page-title').html('<i class="fa-solid fa-user-pen text-primary me-2"></i> {{ __("user.text_edit") }}');

        // Clear password fields on success
        $('#input-password, #input-confirm').val('');
        $('#password-strength-bar').css('width', '0%').removeClass('bg-danger bg-warning bg-info bg-success');
        $('#password-strength-text').text(@json(__('user.password_strength_empty'))).removeClass('text-danger text-warning text-info text-success').addClass('text-muted');
        $('#password-match-text').text(@json(__('user.help_confirm_password'))).removeClass('text-danger text-success').addClass('text-muted');

        Swal.fire({
          icon: "success",
          title: json['message'],
          showConfirmButton: false,
          timer: 1500
        });
      }
    },
    error: function(xhr, ajaxOptions, thrownError) {
      $('#div-warning').remove();
      $('#form-user').prepend(`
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
    location = "{{ route('users') }}";
    button.html(last);
    button.prop('disabled', false);
  }, 200);
});
</script>
@endpush
