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
    <form id="form-transfer" action="{{ route('stock-transfers.save') }}" method="POST">
      @csrf
      <div class="row"><div class="col-lg-9 mx-auto">
        <div class="ibox">
          <div class="ibox-head"><div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools"><a href="{{ route('stock-transfers') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}</a></div>
          </div>
          <div class="ibox-body">
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_source_location') }}</label>
                @if (!empty($canChooseLocations))
                  <select id="input-from_location_id" name="from_location_id" class="form-control">
                    @foreach ($locations as $location)
                      <option value="{{ $location->id }}" @selected((int) $location->id === (int) ($fromLocation?->id ?? 0))>{{ $location->name }} ({{ $location->type === 'warehouse' ? __('perfume.text_warehouse') : __('perfume.text_store') }})</option>
                    @endforeach
                  </select>
                  <div class="invalid-feedback" id="error-from_location_id"></div>
                @else
                  <input type="text" class="form-control" value="{{ $fromLocation?->name ?? '-' }}" disabled>
                @endif
              </div>
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold">{{ !empty($canChooseLocations) ? __('perfume.text_transfer_destination') : __('perfume.text_outlet_destination') }} <span class="text-danger">*</span></label>
                @if (!empty($canChooseLocations))
                  <select id="input-to_location_id" name="to_location_id" class="form-control" required>
                    <option value="">{{ __('perfume.text_select') }}</option>
                    @foreach ($locations as $location)
                      <option value="{{ $location->id }}">{{ $location->name }} ({{ $location->type === 'warehouse' ? __('perfume.text_warehouse') : __('perfume.text_store') }})</option>
                    @endforeach
                  </select>
                @else
                  <select id="input-to_location_id" name="to_location_id" class="form-control" required @if (!empty($isOutletUser) && $outlets->count() <= 1) disabled @endif>
                    <option value="">{{ __('perfume.text_select_outlet') }}</option>
                    @foreach ($outlets as $outlet)
                      <option value="{{ $outlet->id }}" @selected((int) $outlet->id === (int) ($selectedOutletId ?? 0))>{{ $outlet->name }} ({{ $outlet->code }})</option>
                    @endforeach
                  </select>
                @endif
                <div class="invalid-feedback" id="error-to_location_id"></div>
              </div>
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_transfer_request_date_label') }}</label>
                <input type="date" name="request_date" class="form-control" value="{{ now()->toDateString() }}">
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="font-weight-bold mb-0">{{ __('perfume.text_items') }}</label>
              <button type="button" id="button-add-row" class="btn btn-sm btn-outline-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_add_row') }}</button>
            </div>
            <div class="invalid-feedback d-block mb-2" id="error-items"></div>

            <div class="table-responsive">
              <table class="table table-bordered" id="table-items">
                <thead><tr>
                  <th>{{ __('perfume.text_product') }}</th><th width="130">{{ __('perfume.text_quantity') }}</th>
                  <th width="160" class="text-center">{{ __('perfume.text_available_stock') }}</th>
                  <th width="60" class="text-center">{{ __('perfume.text_action') }}</th>
                </tr></thead>
                <tbody></tbody>
              </table>
            </div>

            <div class="form-group mt-3">
              <label class="font-weight-bold">{{ __('perfume.text_transfer_notes_label') }}</label>
              <textarea name="notes" rows="2" class="form-control"></textarea>
            </div>

            @unless (!empty($isOutletUser))
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="input-complete" name="complete" value="1">
                <label class="form-check-label" for="input-complete">{{ __('perfume.text_complete_now') }}</label>
              </div>
            @endunless

            @if (!empty($isOutletUser) && empty($canChooseLocations))
              <div class="alert alert-info py-2 small mb-3">
                <i class="fa fa-info-circle me-1"></i>
                {{ __('perfume.text_transfer_outlet_info') }}
              </div>
            @endif

            <div class="invalid-feedback d-block mb-2" id="error-general"></div>

            <div class="form-group text-end pt-3 border-top">
              <button type="submit" id="button-submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> {{ __('perfume.text_save_transfer') }}</button>
            </div>
          </div>
        </div>
      </div></div>
    </form>
  </div>
</div>
@endsection

@php
  $productsJson = $products->map(function ($p) {
      return [
          'id' => (int) $p->id,
          'label' => $p->product_code . ' - ' . $p->name,
      ];
  })->values()->all();
@endphp

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  const products = @json($productsJson);
  const stocks = @json($stocks);

  function productOptions() {
    return '<option value="">{{ __('perfume.text_select') }}</option>' + products.map(function (p) {
      return '<option value="' + p.id + '">' + p.label + '</option>';
    }).join('');
  }

  function addRow() {
    const row = $('<tr>');
    row.append('<td><select name="product_id[]" class="form-control product-select">' + productOptions() + '</select></td>');
    row.append('<td><input type="number" name="quantity[]" step="0.0001" min="0.0001" class="form-control qty" value="1"></td>');
    row.append('<td class="text-center align-middle available">-</td>');
    row.append('<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="fa fa-trash"></i></button></td>');
    $('#table-items tbody').append(row);
  }

  addRow();
  $('#button-add-row').on('click', addRow);
  $(document).on('click', '.btn-remove', function () {
    $(this).closest('tr').remove();
    if ($('#table-items tbody tr').length === 0) addRow();
  });

  $(document).on('change', '.product-select', function () {
    const id = String($(this).val());
    const available = stocks[id] !== undefined ? Number(stocks[id]) : 0;
    $(this).closest('tr').find('.available').text(available.toLocaleString('id-ID'));
  });

  $('#form-transfer').on('submit', function (e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    if (!$('#input-to_location_id').val()) {
      $('#input-to_location_id').addClass('is-invalid');
      $('#error-to_location_id').text('{{ __('perfume.text_outlet_destination_required') }}');
      return;
    }

    if ($('#input-from_location_id').length && $('#input-from_location_id').val() && $('#input-from_location_id').val() === $('#input-to_location_id').val()) {
      $('#input-to_location_id').addClass('is-invalid');
      $('#error-to_location_id').text('{{ __('perfume.error_transfer_same_location') }}');
      return;
    }

    let hasItem = false;
    $('#table-items tbody tr').each(function () {
      if ($(this).find('.product-select').val() && Number($(this).find('.qty').val() || 0) > 0) hasItem = true;
    });
    if (!hasItem) {
      $('#error-items').text('{{ __('perfume.text_items_required') }}');
      return;
    }

    const btn = $('#button-submit');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

    $.ajax({
      url: $(this).attr('action'), type: 'POST', data: $(this).serialize(), dataType: 'json',
      success: function (res) {
        if (res.error && Object.keys(res.error).length) {
          $.each(res.error, function (field, msg) {
            if (field === 'general') { $('#error-general').text(msg); }
            else { $('#input-' + field).addClass('is-invalid'); $('#error-' + field).text(msg); }
          });
          if (res.error.general) swal('{{ __('perfume.text_warning') }}', res.error.general, 'warning');
        } else if (res.success) {
          swal('{{ __('perfume.text_success') }}', res.success, 'success').then(function () { window.location.href = res.redirect; });
        }
      },
      error: function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : '{{ __('perfume.text_general_error') }}';
        swal('{{ __('perfume.text_error') }}', msg, 'error');
      },
      complete: function () { btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> {{ __('perfume.text_save_transfer') }}'); }
    });
  });
});
</script>
@endpush
