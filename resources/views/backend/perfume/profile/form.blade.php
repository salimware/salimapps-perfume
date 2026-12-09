@extends('backend.common.main')

@section('title', $subtitle)

@push('styles')
<style>
    /* Toggle switch Status (seragam dgn form master produk) */
    .status-toggle-switch {
        position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0;
    }
    .status-toggle-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
    .status-toggle-slider {
        position: absolute; inset: 0; background-color: #cbd5e1; border-radius: 999px;
        transition: background-color .2s ease;
    }
    .status-toggle-slider::before {
        content: ""; position: absolute; height: 20px; width: 20px; left: 3px; top: 3px;
        background-color: #fff; border-radius: 50%; box-shadow: 0 1px 3px rgba(15, 23, 42, .25);
        transition: transform .2s ease;
    }
    .status-toggle-switch input:checked + .status-toggle-slider { background-color: #16a34a; }
    .status-toggle-switch input:checked + .status-toggle-slider::before { transform: translateX(22px); }
    .status-toggle-switch input:focus-visible + .status-toggle-slider { box-shadow: 0 0 0 3px rgba(22, 163, 74, .25); }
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
              @if (!empty($breadcrumb['href']))
                <li class="breadcrumb-item">
                  <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
                </li>
              @else
                <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row">
      <div class="col-md-8 mx-auto">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools">
              <a href="{{ route('fragrance-profiles') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
              </a>
            </div>
          </div>

          <div class="ibox-body">
            <form id="form-profile" action="{{ route('fragrance-profiles.save') }}" method="POST">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="form-group mb-3">
                <label for="input-name" class="font-weight-bold">{{ __('perfume.entry_profile_name') }} <span class="text-danger">*</span></label>
                <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Contoh: Woody, Floral, Fresh Citrus, Oriental Amber" required autofocus>
                <div class="invalid-feedback" id="error-name"></div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <div class="form-group">
                    <label for="input-color-badge" class="font-weight-bold">{{ __('perfume.entry_profile_color') }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input type="color" id="input-color-picker" class="form-control form-control-color p-1" style="max-width: 50px; height: 38px;" value="{{ $data['color_badge'] }}">
                      <input type="text" id="input-color-badge" name="color_badge" class="form-control" value="{{ $data['color_badge'] }}" placeholder="#4f46e5" required>
                    </div>
                    <div class="invalid-feedback" id="error-color_badge"></div>
                  </div>
                </div>

                <div class="col-md-5 mb-3">
                  <div class="form-group">
                    <label for="input-icon" class="font-weight-bold">{{ __('perfume.entry_profile_icon') }}</label>
                    <div class="input-group">
                      <span class="input-group-text bg-white" id="icon-preview-box"><i class="fa {{ $data['icon'] }}" id="icon-preview"></i></span>
                      <input type="text" id="input-icon" name="icon" class="form-control" value="{{ $data['icon'] }}" placeholder="fa-tree, fa-spa, fa-lemon">
                    </div>
                    <small class="text-muted">Gunakan nama class FontAwesome (misal: fa-leaf, fa-fire).</small>
                    <div class="invalid-feedback" id="error-icon"></div>
                  </div>
                </div>

                <div class="col-md-3 mb-3">
                  <div class="form-group">
                    <label for="input-sort-order" class="font-weight-bold">{{ __('perfume.entry_profile_sort') }}</label>
                    <input type="number" id="input-sort-order" name="sort_order" class="form-control" value="{{ $data['sort_order'] }}" min="0" inputmode="numeric" pattern="\d*" title="Angka positif">
                    <div class="invalid-feedback" id="error-sort_order"></div>
                  </div>
                </div>
              </div>

              <!-- Live Badge Preview -->
              <div class="card bg-light border p-3 mb-3 text-center">
                <div class="small text-muted mb-2 font-weight-bold">Live Preview Label Profil:</div>
                <div>
                  <span id="badge-live-preview" class="badge p-2 px-3 font-14" style="background-color: {{ $data['color_badge'] }}; color: #ffffff;">
                    <i class="fa {{ $data['icon'] }} me-1" id="badge-icon-preview"></i>
                    <span id="badge-text-preview">{{ $data['name'] ?: 'Nama Profil' }}</span>
                  </span>
                </div>
              </div>

              <div class="form-group mb-3">
                <label for="input-slug" class="font-weight-bold">Slug URL (Opsional)</label>
                <input type="text" id="input-slug" name="slug" class="form-control" value="{{ $data['slug'] }}" placeholder="Otomatis jika dikosongkan">
                <div class="invalid-feedback" id="error-slug"></div>
              </div>

              <div class="form-group mb-3">
                <label for="input-description" class="font-weight-bold">{{ __('perfume.entry_description') }}</label>
                <textarea id="input-description" name="description" class="form-control" rows="3" placeholder="Jelaskan karakteristik aroma, asosiasi wangi, atau notes khas...">{{ $data['description'] }}</textarea>
              </div>

              <div class="form-group mb-4">
                <label class="font-weight-bold d-block">{{ __('perfume.entry_status') }}</label>
                <input type="hidden" name="is_active" value="0">
                <label for="input-is-active" class="d-inline-flex align-items-center mb-0" style="cursor: pointer;">
                  <span class="status-toggle-switch">
                    <input type="checkbox" id="input-is-active" name="is_active" value="1" {{ $data['is_active'] == 1 ? 'checked' : '' }}>
                    <span class="status-toggle-slider"></span>
                  </span>
                  <span class="ms-2 small font-weight-bold {{ $data['is_active'] == 1 ? 'text-success' : 'text-muted' }}" id="status-toggle-text">
                    {{ $data['is_active'] == 1 ? __('perfume.text_active') : __('perfume.text_inactive') }}
                  </span>
                </label>
              </div>

              <div class="form-group text-end pt-3 border-top">
                <button type="submit" id="button-submit" class="btn btn-primary px-4">
                  <i class="fa fa-save me-1"></i> Simpan Profil Aroma
                </button>
              </div>
            </form>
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
  // SweetAlert2: gunakan Swal.fire() (swal() global tidak tersedia di v9+), fallback ke alert()
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  // Kunci input numerik hanya untuk angka
  $('input[type="number"]').on('keypress input', function (e) {
    const allowed = /[\d.]/;
    const key = e.key || String.fromCharCode(e.charCode);
    if (!allowed.test(key)) {
      e.preventDefault();
      return false;
    }
    if (key === '.') {
      const val = $(this).val();
      if (val && val.indexOf('.') !== -1) {
        e.preventDefault();
        return false;
      }
    }
  });

  // Sinkronisasi tampilan visual toggle Status
  $('#input-is-active').on('change', function () {
    const isActive = $(this).is(':checked');
    $('#status-toggle-text')
      .toggleClass('text-success', isActive)
      .toggleClass('text-muted', !isActive)
      .text(isActive ? @json(__('perfume.text_active')) : @json(__('perfume.text_inactive')));
  });

  function updatePreview() {
    const name = $('#input-name').val() || 'Nama Profil';
    const color = $('#input-color-badge').val() || '#4f46e5';
    let icon = $('#input-icon').val() || 'fa-sparkles';
    if (!icon.startsWith('fa-')) {
      icon = 'fa-' + icon;
    }

    $('#badge-text-preview').text(name);
    $('#badge-live-preview').css('background-color', color);
    $('#badge-icon-preview').attr('class', 'fa ' + icon + ' me-1');
    $('#icon-preview').attr('class', 'fa ' + icon);
  }

  $('#input-name, #input-icon').on('input', updatePreview);

  $('#input-color-picker').on('input change', function() {
    $('#input-color-badge').val($(this).val());
    updatePreview();
  });

  $('#input-color-badge').on('input change', function() {
    const val = $(this).val();
    if (/^#[0-9A-F]{6}$/i.test(val)) {
      $('#input-color-picker').val(val);
    }
    updatePreview();
  });

  $('#form-profile').on('submit', function(e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    const btn = $('#button-submit');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');

    $.ajax({
      url: $(this).attr('action'),
      type: "POST",
      data: $(this).serialize(),
      dataType: "json",
      success: function(res) {
        if (res.error && Object.keys(res.error).length > 0) {
          $.each(res.error, function(field, msg) {
            $('#input-' + field).addClass('is-invalid');
            $('#error-' + field).text(msg);
          });
          if (res.error.general) {
            showAlert('Peringatan', res.error.general, 'warning');
          }
        } else if (res.success) {
          showAlert('Berhasil!', res.success, 'success', function() {
            window.location.href = res.redirect;
          });
        }
      },
      error: function() {
        showAlert('Error', 'Terjadi kesalahan sistem saat menyimpan data.', 'error');
      },
      complete: function() {
        btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Simpan Profil Aroma');
      }
    });
  });
});
</script>
@endpush
