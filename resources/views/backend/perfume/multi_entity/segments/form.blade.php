@extends('backend.common.main')

@section('title', $subtitle)

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card"><div class="card-body">
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        @foreach ($breadcrumbs as $breadcrumb)
          @if (!empty($breadcrumb['href']))
            <li class="breadcrumb-item"><a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a></li>
          @else
            <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
          @endif
        @endforeach
      </ol></nav>
    </div></div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row"><div class="col-md-7 mx-auto">
      <div class="ibox">
        <div class="ibox-head">
          <div class="ibox-title">{{ $subtitle }}</div>
          <div class="ibox-tools"><a href="{{ route('customer-segments') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}</a></div>
        </div>
        <div class="ibox-body">
          <form id="form-segment" action="{{ route('customer-segments.save') }}" method="POST">
            @csrf
            <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

            <div class="row">
              <div class="col-md-5 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_segment_code') }} <span class="text-danger">*</span></label>
                <input type="text" id="input-code" name="code" class="form-control" value="{{ $data['code'] }}" placeholder="GROSIR" required autofocus>
                <div class="invalid-feedback" id="error-code"></div>
              </div>
              <div class="col-md-7 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_segment_name') }} <span class="text-danger">*</span></label>
                <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Grosir B2B" required>
                <div class="invalid-feedback" id="error-name"></div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_segment_type') }} <span class="text-danger">*</span></label>
                <select id="input-type" name="type" class="selectpicker form-control" data-width="100%" data-container="body">
                  @foreach ($types as $type)
                    <option value="{{ $type }}" {{ $data['type'] === $type ? 'selected' : '' }}>{{ $type }}</option>
                  @endforeach
                </select>
                <div class="invalid-feedback" id="error-type"></div>
              </div>
              <div class="col-md-3 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_segment_default_discount') }}</label>
                <input type="number" step="0.01" min="0" max="100" name="default_discount" class="form-control" value="{{ $data['default_discount'] }}" inputmode="decimal" pattern="\d*(\.\d{0,2})?" title="0.00 - 100.00">
              </div>
              <div class="col-md-3 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_segment_sort_order') }}</label>
                <input type="number" min="0" name="sort_order" class="form-control" value="{{ $data['sort_order'] }}" inputmode="numeric" pattern="\d*" title="Angka positif">
              </div>
            </div>

            <div class="form-group mb-4">
              <label class="font-weight-bold d-block">{{ __('perfume.text_status') }}</label>
              <div class="form-check form-switch ps-0 m-0">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input ms-0" type="checkbox" role="switch" name="is_active" value="1" id="input-is-active" {{ $data['is_active'] == 1 ? 'checked' : '' }} style="width: 2.5em; height: 1.35em; cursor: pointer;">
              </div>
            </div>

            <div class="form-group text-end pt-3 border-top">
              <button type="submit" id="button-submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> {{ __('perfume.text_save_segment') }}</button>
            </div>
          </form>
        </div>
      </div>
    </div></div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  // Inisialisasi semua select dengan bootstrap-select
  $('#form-segment .selectpicker').selectpicker();

  // Kunci input numerik hanya untuk angka & titik desimal
  $('input[type="number"]').on('keypress input', function (e) {
    const allowed = /[\d.]/;
    const key = e.key || String.fromCharCode(e.charCode);
    if (!allowed.test(key)) {
      e.preventDefault();
      return false;
    }
    // Cegah lebih dari satu titik desimal
    if (key === '.') {
      const val = $(this).val();
      if (val && val.indexOf('.') !== -1) {
        e.preventDefault();
        return false;
      }
    }
  });

  // Cek apakah Swal tersedia (SweetAlert2), fallback ke alert()
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  $('#form-segment').on('submit', function (e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');
    const btn = $('#button-submit');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

    $.ajax({
      url: $(this).attr('action'), type: 'POST', data: $(this).serialize(), dataType: 'json',
      success: function (res) {
        if (res.error && Object.keys(res.error).length) {
          $.each(res.error, function (field, msg) { $('#input-' + field).addClass('is-invalid'); $('#error-' + field).text(msg); });
          if (res.error.general) showAlert('{{ __('perfume.text_warning') }}', res.error.general, 'warning', null);
        } else if (res.success) {
          showAlert('{{ __('perfume.text_success') }}', res.success, 'success', function () { window.location.href = res.redirect; });
        }
      },
      error: function () { showAlert('{{ __('perfume.text_error') }}', '{{ __('perfume.text_general_error') }}', 'error', null); },
      complete: function () { btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> {{ __('perfume.text_save_segment') }}'); }
    });
  });
});
</script>
@endpush
