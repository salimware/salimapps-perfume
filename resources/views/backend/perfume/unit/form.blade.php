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
      <div class="col-md-7 mx-auto">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools">
              <a href="{{ route('units') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
              </a>
            </div>
          </div>

          <div class="ibox-body">
            <form id="form-unit" action="{{ route('units.save') }}" method="POST">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="form-group mb-3">
                <label for="input-name" class="font-weight-bold">{{ __('perfume.entry_unit_name') }} <span class="text-danger">*</span></label>
                <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Contoh: Mililiter, Gram, Lusin, Karton" required autofocus>
                <div class="invalid-feedback" id="error-name"></div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <div class="form-group">
                    <label for="input-symbol" class="font-weight-bold">{{ __('perfume.entry_unit_symbol') }} <span class="text-danger">*</span></label>
                    <input type="text" id="input-symbol" name="symbol" class="form-control" value="{{ $data['symbol'] }}" placeholder="Contoh: ml, gr, pcs, lsn" required>
                    <small class="text-muted">Singkatan standar yang dicetak pada nota/faktur.</small>
                    <div class="invalid-feedback" id="error-symbol"></div>
                  </div>
                </div>

                <div class="col-md-6 mb-3">
                  <div class="form-group">
                    <label for="input-type" class="font-weight-bold">{{ __('perfume.entry_unit_type') }} <span class="text-danger">*</span></label>
                    <select id="input-type" name="type" class="selectpicker form-control" data-width="100%" data-container="body">
                      <option value="volume" {{ $data['type'] === 'volume' ? 'selected' : '' }}>{{ __('perfume.type_volume') }}</option>
                      <option value="weight" {{ $data['type'] === 'weight' ? 'selected' : '' }}>{{ __('perfume.type_weight') }}</option>
                      <option value="piece" {{ $data['type'] === 'piece' ? 'selected' : '' }}>{{ __('perfume.type_piece') }}</option>
                      <option value="package" {{ $data['type'] === 'package' ? 'selected' : '' }}>{{ __('perfume.type_package') }}</option>
                    </select>
                    <div class="invalid-feedback" id="error-type"></div>
                  </div>
                </div>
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
                  <i class="fa fa-save me-1"></i> Simpan Satuan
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
  $('#form-unit .selectpicker').selectpicker();

  // Sinkronisasi tampilan visual toggle Status
  $('#input-is-active').on('change', function () {
    const isActive = $(this).is(':checked');
    $('#status-toggle-text')
      .toggleClass('text-success', isActive)
      .toggleClass('text-muted', !isActive)
      .text(isActive ? @json(__('perfume.text_active')) : @json(__('perfume.text_inactive')));
  });

  $('#form-unit').on('submit', function(e) {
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
          $('#form-unit .selectpicker').selectpicker('refresh');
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
        btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Simpan Satuan');
      }
    });
  });
});
</script>
@endpush
