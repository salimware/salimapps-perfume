@extends('backend.common.main')

@section('title', $subtitle)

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
                <li class="breadcrumb-item"><a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a></li>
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
      <div class="col-md-9 mx-auto">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools"><a href="{{ route('locations') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}</a></div>
          </div>
          <div class="ibox-body">
            <form id="form-location" action="{{ route('locations.save') }}" method="POST">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_location_code') }} <span class="text-danger">*</span></label>
                  <input type="text" id="input-code" name="code" class="form-control" value="{{ $data['code'] }}" placeholder="GD-01 / OTL-01" required autofocus>
                  <div class="invalid-feedback" id="error-code"></div>
                </div>
                <div class="col-md-8 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_location_name') }} <span class="text-danger">*</span></label>
                  <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Gudang Pusat / Outlet Cabang" required>
                  <div class="invalid-feedback" id="error-name"></div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_type') }} <span class="text-danger">*</span></label>
                  <select id="input-type" name="type" class="selectpicker form-control" data-width="100%" data-container="body">
                    <option value="warehouse" {{ $data['type'] === 'warehouse' ? 'selected' : '' }}>{{ __('perfume.text_warehouse') }}</option>
                    <option value="outlet" {{ $data['type'] === 'outlet' ? 'selected' : '' }}>{{ __('perfume.text_outlet') }}</option>
                  </select>
                  <div class="invalid-feedback" id="error-type"></div>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_parent_location') }}</label>
                  <select name="parent_location_id" class="selectpicker form-control" data-width="100%" data-container="body">
                    <option value="">{{ __('perfume.text_none') }}</option>
                    @foreach ($parents as $parent)
                      <option value="{{ $parent->id }}" {{ (string) $data['parent_location_id'] === (string) $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_customer_segment') }}</label>
                  <select name="segment_id" class="selectpicker form-control" data-width="100%" data-container="body">
                    <option value="">{{ __('perfume.text_select') }}</option>
                    @foreach ($segments as $segment)
                      <option value="{{ $segment->id }}" {{ (string) $data['segment_id'] === (string) $segment->id ? 'selected' : '' }}>{{ $segment->name }} ({{ $segment->type }})</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_address') }}</label>
                  <textarea name="address" rows="2" class="form-control">{{ $data['address'] }}</textarea>
                </div>
                <div class="col-md-3 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_city') }}</label>
                  <input type="text" name="city" class="form-control" value="{{ $data['city'] }}">
                </div>
                <div class="col-md-3 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_phone') }}</label>
                  <input type="text" name="phone" class="form-control" value="{{ $data['phone'] }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-3 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_tax_mode') }}</label>
                  <select name="tax_mode" class="selectpicker form-control" data-width="100%" data-container="body">
                    <option value="non_tax" {{ $data['tax_mode'] === 'non_tax' ? 'selected' : '' }}>{{ __('perfume.text_non_tax') }}</option>
                    <option value="tax" {{ $data['tax_mode'] === 'tax' ? 'selected' : '' }}>{{ __('perfume.text_tax') }}</option>
                  </select>
                </div>
                <div class="col-md-3 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_tax_rate') }} (%)</label>
                  <input type="number" step="0.01" min="0" max="100" name="default_tax_rate" class="form-control" value="{{ $data['default_tax_rate'] }}" inputmode="decimal" pattern="\d*(\.\d{0,2})?" title="0.00 - 100.00">
                </div>
                <div class="col-md-3 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_opened_date') }}</label>
                  <div class="input-group date location-date-picker" id="dtp-opened-at" data-target-input="nearest">
                    <input type="text" name="opened_at" id="input-opened-at" class="form-control datetimepicker-input" data-target="#dtp-opened-at" value="{{ $data['opened_at'] }}" autocomplete="off">
                    <div class="input-group-text cursor-pointer" data-target="#dtp-opened-at" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
                  <label class="font-weight-bold d-block">{{ __('perfume.text_status') }}</label>
                  <div class="form-check form-switch ps-0 m-0">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input ms-0" type="checkbox" role="switch" name="is_active" value="1" id="input-is-active" {{ $data['is_active'] == 1 ? 'checked' : '' }} style="width: 2.5em; height: 1.35em; cursor: pointer;">
                  </div>
                </div>
              </div>

              <div class="form-group mb-4">
                <label class="font-weight-bold">{{ __('perfume.text_receipt_footer') }}</label>
                <input type="text" name="receipt_footer" class="form-control" value="{{ $data['receipt_footer'] }}" placeholder="Terima kasih telah berbelanja">
              </div>

              <div class="form-group text-end pt-3 border-top">
                <button type="submit" id="button-submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> {{ __('perfume.text_save_location') }}</button>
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
$(document).ready(function () {
  // Init datetimepicker untuk field opened_at
  if ($('#dtp-opened-at').length) {
    $('#dtp-opened-at').datetimepicker({
      format: 'YYYY-MM-DD',
      locale: '{{ app()->getLocale() }}',
      icons: {
        previous: 'fa fa-chevron-left',
        next: 'fa fa-chevron-right',
        close: 'fa fa-times'
      }
    });
  }

  // Inisialisasi semua select dengan bootstrap-select (selectpicker)
  // Sesuai pola supplier_form.blade.php: panggil tanpa parameter untuk hindari error "Cannot call a class as a function"
  $('#form-location .selectpicker').selectpicker();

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

  $('#form-location').on('submit', function (e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');
    const btn = $('#button-submit');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.error && Object.keys(res.error).length) {
          $.each(res.error, function (field, msg) {
            $('#input-' + field).addClass('is-invalid');
            $('#error-' + field).text(msg);
          });
          if (res.error.general) showAlert('{{ __('perfume.text_warning') }}', res.error.general, 'warning', null);
        } else if (res.success) {
          showAlert('{{ __('perfume.text_success') }}', res.success, 'success', function () {
            window.location.href = res.redirect;
          });
        }
      },
      error: function () { showAlert('{{ __('perfume.text_error') }}', '{{ __('perfume.text_general_error') }}', 'error', null); },
      complete: function () { btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> {{ __('perfume.text_save_location') }}'); }
    });
  });
});
</script>
@endpush
