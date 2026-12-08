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
    <div class="row"><div class="col-md-10 mx-auto">
      <div class="ibox">
        <div class="ibox-head">
          <div class="ibox-title">{{ $subtitle }}</div>
          <div class="ibox-tools"><a href="{{ route('price-lists') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}</a></div>
        </div>
        <div class="ibox-body">
          <form id="form-price-list" action="{{ route('price-lists.save') }}" method="POST">
            @csrf
            <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">
            <input type="hidden" name="items_json" id="items-json" value="">

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_code') }} <span class="text-danger">*</span></label>
                <input type="text" id="input-code" name="code" class="form-control" value="{{ $data['code'] }}" placeholder="PL-GROSIR" required autofocus>
                <div class="invalid-feedback" id="error-code"></div>
              </div>
              <div class="col-md-8 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_price_list_name') }} <span class="text-danger">*</span></label>
                <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Price List Grosir B2B" required>
                <div class="invalid-feedback" id="error-name"></div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_customer_segment') }} <span class="text-danger">*</span></label>
                <select id="input-segment_id" name="segment_id" class="selectpicker form-control" data-width="100%" data-container="body">
                  <option value="">{{ __('perfume.text_select_segment') }}</option>
                  @foreach ($segments as $segment)
                    <option value="{{ $segment->id }}" {{ (string) $data['segment_id'] === (string) $segment->id ? 'selected' : '' }}>{{ $segment->name }} ({{ $segment->type }})</option>
                  @endforeach
                </select>
                <div class="invalid-feedback" id="error-segment_id"></div>
              </div>
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_location') }}</label>
                <select name="location_id" class="selectpicker form-control" data-width="100%" data-container="body">
                  <option value="">{{ __('perfume.text_all_locations') }}</option>
                  @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ (string) $data['location_id'] === (string) $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold d-block">{{ __('perfume.text_status') }}</label>
                <div class="form-check form-switch ps-0 m-0">
                  <input type="hidden" name="is_active" value="0">
                  <input class="form-check-input ms-0" type="checkbox" role="switch" name="is_active" value="1" id="input-is-active" {{ $data['is_active'] == 1 ? 'checked' : '' }} style="width: 2.5em; height: 1.35em; cursor: pointer;">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_price_list_effective_from') }}</label>
                <div class="input-group date pricelist-date-picker" id="dtp-valid-from" data-target-input="nearest">
                  <input type="text" name="valid_from" id="input-valid-from" class="form-control datetimepicker-input" data-target="#dtp-valid-from" value="{{ $data['valid_from'] }}" autocomplete="off">
                  <div class="input-group-text cursor-pointer" data-target="#dtp-valid-from" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_price_list_effective_until') }}</label>
                <div class="input-group date pricelist-date-picker" id="dtp-valid-to" data-target-input="nearest">
                  <input type="text" name="valid_to" id="input-valid-to" class="form-control datetimepicker-input" data-target="#dtp-valid-to" value="{{ $data['valid_to'] }}" autocomplete="off">
                  <div class="input-group-text cursor-pointer" data-target="#dtp-valid-to" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="font-weight-bold mb-0">{{ __('perfume.text_items') }} <span class="text-danger">*</span></label>
              <button type="button" id="button-add-row" class="btn btn-sm btn-outline-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_add_row') }}</button>
            </div>
            <div class="invalid-feedback d-block mb-2" id="error-items_json"></div>

            <div class="table-responsive">
              <table class="table table-bordered" id="table-items">
                <thead><tr>
                  <th>{{ __('perfume.text_product') }}</th>
                  <th width="120">{{ __('perfume.text_price_list_min_qty') }}</th>
                  <th width="160">{{ __('perfume.text_unit_price') }}</th>
                  <th width="130">{{ __('perfume.text_price_list_discount') }}</th>
                  <th width="70" class="text-center">{{ __('perfume.text_action') }}</th>
                </tr></thead>
                <tbody></tbody>
              </table>
            </div>

            <div class="form-group text-end pt-3 border-top mt-3">
              <button type="submit" id="button-submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> {{ __('perfume.text_save_price_list') }}</button>
            </div>
          </form>
        </div>
      </div>
    </div></div>
  </div>
</div>
@endsection

@php
  $productsJson = $products->map(function ($p) {
      return [
          'id' => (int) $p->id,
          'label' => $p->product_code . ' - ' . $p->name,
          'retail' => (float) $p->retail_price,
      ];
  })->values()->all();

  $itemsJson = $items->map(function ($i) {
      return [
          'product_id' => (int) $i->product_id,
          'min_qty' => (float) $i->min_qty,
          'unit_price' => (float) $i->unit_price,
          'discount_percent' => (float) $i->discount_percent,
      ];
  })->values()->all();
@endphp

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  const products = @json($productsJson);
  const existing = @json($itemsJson);

  // Inisialisasi semua select dengan bootstrap-select
  $('#form-price-list .selectpicker').selectpicker();

  // Init datetimepicker untuk valid_from & valid_to
  if ($('#dtp-valid-from').length) {
    $('#dtp-valid-from').datetimepicker({
      format: 'YYYY-MM-DD',
      locale: '{{ app()->getLocale() }}',
      icons: { previous: 'fa fa-chevron-left', next: 'fa fa-chevron-right', close: 'fa fa-times' }
    });
  }
  if ($('#dtp-valid-to').length) {
    $('#dtp-valid-to').datetimepicker({
      format: 'YYYY-MM-DD',
      locale: '{{ app()->getLocale() }}',
      icons: { previous: 'fa fa-chevron-left', next: 'fa fa-chevron-right', close: 'fa fa-times' }
    });
  }

  // Kunci input numerik hanya untuk angka & titik desimal
  $(document).on('keypress input', 'input[type="number"]', function (e) {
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

  function productOptions(selected) {
    return '<option value="">{{ __('perfume.text_select') }}</option>' + products.map(function (p) {
      return '<option value="' + p.id + '" data-retail="' + p.retail + '"' + (String(selected) === String(p.id) ? ' selected' : '') + '>' + p.label + '</option>';
    }).join('');
  }

  function addRow(data) {
    data = data || {};
    const row = $('<tr>');
    row.append('<td><select class="form-control product-select">' + productOptions(data.product_id) + '</select></td>');
    row.append('<td><input type="number" step="0.0001" min="0.0001" inputmode="decimal" class="form-control min-qty" value="' + (data.min_qty || 1) + '"></td>');
    row.append('<td><input type="number" step="0.01" min="0" inputmode="decimal" class="form-control unit-price" value="' + (data.unit_price || 0) + '"></td>');
    row.append('<td><input type="number" step="0.01" min="0" max="100" inputmode="decimal" class="form-control discount" value="' + (data.discount_percent || 0) + '"></td>');
    row.append('<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="fa fa-trash"></i></button></td>');
    $('#table-items tbody').append(row);
  }

  existing.forEach(addRow);
  if (!existing.length) addRow();

  $('#button-add-row').on('click', function () { addRow(); });

  $(document).on('click', '.btn-remove', function () {
    $(this).closest('tr').remove();
    if ($('#table-items tbody tr').length === 0) addRow();
  });

  $(document).on('change', '.product-select', function () {
    const retail = $(this).find('option:selected').data('retail');
    const priceInput = $(this).closest('tr').find('.unit-price');
    if (retail && (!priceInput.val() || Number(priceInput.val()) === 0)) {
      priceInput.val(retail);
    }
  });

  $('#form-price-list').on('submit', function (e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('').removeClass('d-block');

    const items = [];
    $('#table-items tbody tr').each(function () {
      const productId = $(this).find('.product-select').val();
      if (!productId) return;
      items.push({
        product_id: Number(productId),
        min_qty: Number($(this).find('.min-qty').val() || 1),
        unit_price: Number($(this).find('.unit-price').val() || 0),
        discount_percent: Number($(this).find('.discount').val() || 0)
      });
    });
    $('#items-json').val(JSON.stringify(items));

    const btn = $('#button-submit');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

    $.ajax({
      url: $(this).attr('action'), type: 'POST', data: $(this).serialize(), dataType: 'json',
      success: function (res) {
        if (res.error && Object.keys(res.error).length) {
          $.each(res.error, function (field, msg) {
            const $input = $('#input-' + field);
            if ($input.length) { $input.addClass('is-invalid'); $('#error-' + field).text(msg); }
            else { $('#error-' + field).text(msg).addClass('d-block'); }
          });
          if (res.error.general) showAlert('{{ __('perfume.text_warning') }}', res.error.general, 'warning', null);
        } else if (res.success) {
          showAlert('{{ __('perfume.text_success') }}', res.success, 'success', function () { window.location.href = res.redirect; });
        }
      },
      error: function () { showAlert('{{ __('perfume.text_error') }}', '{{ __('perfume.text_general_error') }}', 'error', null); },
      complete: function () { btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> {{ __('perfume.text_save_price_list') }}'); }
    });
  });
});
</script>
@endpush
