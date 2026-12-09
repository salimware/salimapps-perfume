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
              <a href="{{ route('brands') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
              </a>
            </div>
          </div>

          <div class="ibox-body">
            <form id="form-brand" action="{{ route('brands.save') }}" method="POST">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="form-group mb-3">
                <label for="input-name" class="font-weight-bold">{{ __('perfume.entry_brand_name') }} <span class="text-danger">*</span></label>
                <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Contoh: Luzi, Mane, Christian Dior" required autofocus>
                <div class="invalid-feedback" id="error-name"></div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <div class="form-group">
                    <label for="input-type" class="font-weight-bold">{{ __('perfume.entry_brand_type') }} <span class="text-danger">*</span></label>
                    <select id="input-type" name="type" class="selectpicker form-control" data-width="100%" data-container="body">
                      <option value="manufacturer" {{ $data['type'] === 'manufacturer' ? 'selected' : '' }}>{{ __('perfume.brand_type_manufacturer') }}</option>
                      <option value="inspiration" {{ $data['type'] === 'inspiration' ? 'selected' : '' }}>{{ __('perfume.brand_type_inspiration') }}</option>
                      <option value="both" {{ $data['type'] === 'both' ? 'selected' : '' }}>{{ __('perfume.brand_type_both') }}</option>
                    </select>
                    <div class="invalid-feedback" id="error-type"></div>
                  </div>
                </div>

                <div class="col-md-6 mb-3">
                  <div class="form-group">
                    <label for="input-country" class="font-weight-bold">{{ __('perfume.entry_country') }}</label>
                    <input type="text" id="input-country" name="country" class="form-control" value="{{ $data['country'] }}" placeholder="Contoh: Swiss, Prancis, Spanyol">
                    <div class="invalid-feedback" id="error-country"></div>
                  </div>
                </div>
              </div>

              <div class="form-group mb-3">
                <label for="input-slug" class="font-weight-bold">Slug URL (Opsional)</label>
                <input type="text" id="input-slug" name="slug" class="form-control" value="{{ $data['slug'] }}" placeholder="Otomatis dari nama brand jika dikosongkan">
                <small class="text-muted">Biarkan kosong agar sistem menghasilkan slug secara otomatis.</small>
                <div class="invalid-feedback" id="error-slug"></div>
              </div>

              <div class="form-group mb-3">
                <label for="input-logo" class="font-weight-bold">{{ __('perfume.entry_logo') }}</label>
                <div class="d-flex align-items-center" style="gap: 15px;">
                  <a href="" id="thumb-image" class="img-thumbnail" style="display: inline-block; width: 100px; height: 100px; padding: 4px;">
                    <img src="{{ $data['thumb'] }}" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" style="width: 100%; height: 100%; object-fit: contain;"/>
                  </a>
                  <input type="hidden" name="logo" value="{{ $data['logo'] }}" id="input-image" />
                  <div>
                    <button type="button" class="btn btn-outline-primary btn-sm mb-1" id="button-choose-image">
                      <i class="fa fa-folder-open me-1"></i> Pilih dari Media
                    </button>
                    <br>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="button-clear-image">
                      <i class="fa fa-trash me-1"></i> Hapus Logo
                    </button>
                  </div>
                </div>
              </div>

              <div class="form-group mb-3">
                <label for="input-description" class="font-weight-bold">{{ __('perfume.entry_description') }}</label>
                <textarea id="input-description" name="description" class="form-control" rows="3" placeholder="Profil singkat keunggulan, reputasi, atau catatan brand...">{{ $data['description'] }}</textarea>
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
                  <i class="fa fa-save me-1"></i> Simpan Brand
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

  // Inisialisasi semua select dengan bootstrap-select (ikon caret)
  $('#form-brand .selectpicker').selectpicker();

  // Sinkronisasi tampilan visual toggle Status
  $('#input-is-active').on('change', function () {
    const isActive = $(this).is(':checked');
    $('#status-toggle-text')
      .toggleClass('text-success', isActive)
      .toggleClass('text-muted', !isActive)
      .text(isActive ? @json(__('perfume.text_active')) : @json(__('perfume.text_inactive')));
  });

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

  $('#button-choose-image, #thumb-image').on('click', function(e) {
    e.preventDefault();
    openFileManager('thumb-image', 'input-image');
  });

  $('#button-clear-image').on('click', function(e) {
    e.preventDefault();
    const $img = $('#thumb-image img');
    $img.attr('src', $img.data('placeholder'));
    $('#input-image').val('');
  });

  $('#form-brand').on('submit', function(e) {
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
            const $input = $('#input-' + field);
            $input.addClass('is-invalid');
            // Tampilkan status invalid pada tombol bootstrap-select
            $input.closest('.bootstrap-select').find('.dropdown-toggle').addClass('is-invalid');
            $('#error-' + field).text(msg);
          });
          $('#form-brand .selectpicker').selectpicker('refresh');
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
        btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Simpan Brand');
      }
    });
  });
});
</script>
@endpush
