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
    <form id="form-internal-sale" action="{{ route('internal-sales.save') }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-lg-8">
          <div class="ibox">
            <div class="ibox-head"><div class="ibox-title">{{ $subtitle }}</div>
              <div class="ibox-tools"><a href="{{ route('internal-sales') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}</a></div>
            </div>
            <div class="ibox-body">
              <div class="row">
                <div class="col-md-5 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_source_location') }}</label>
                  <input type="text" class="form-control" value="{{ $warehouse?->name ?? '-' }}" disabled>
                </div>
                <div class="col-md-7 mb-3">
                  <label class="font-weight-bold">{{ __('perfume.text_outlet_destination') }} <span class="text-danger">*</span></label>
                  <select id="input-buyer_location_id" name="buyer_location_id" class="selectpicker form-control" data-width="100%" data-container="body" required>
                    <option value="">{{ __('perfume.text_select_outlet') }}</option>
                    @foreach ($outlets as $outlet)
                      <option value="{{ $outlet->id }}">{{ $outlet->name }} ({{ $outlet->code }})</option>
                    @endforeach
                  </select>
                  <div class="invalid-feedback" id="error-buyer_location_id"></div>
                </div>
              </div>

              <p class="small text-muted">{{ __('perfume.text_internal_price_source') }}</p>

              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="font-weight-bold mb-0">{{ __('perfume.text_items') }}</label>
                <button type="button" id="button-add-row" class="btn btn-sm btn-outline-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_add_row') }}</button>
              </div>
              <div class="invalid-feedback d-block mb-2" id="error-items"></div>

              <div class="table-responsive">
                <table class="table table-bordered" id="table-items">
                  <thead><tr>
                    <th>{{ __('perfume.text_product') }}</th><th width="110">{{ __('perfume.text_quantity') }}</th>
                    <th width="160">{{ __('perfume.text_unit_price') }}</th>
                    <th width="150" class="text-end">{{ __('perfume.text_subtotal') }}</th>
                    <th width="60" class="text-center">{{ __('perfume.text_action') }}</th>
                  </tr></thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ibox">
            <div class="ibox-head"><div class="ibox-title">{{ __('perfume.text_summary_tax') }}</div></div>
            <div class="ibox-body">
              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_invoice_discount') }}</label>
                <input type="number" step="0.01" min="0" id="input-discount_amount" name="discount_amount" class="form-control" value="0">
              </div>
              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_tax_rate') }} (%)</label>
                <input type="number" step="0.01" min="0" max="100" id="input-tax_rate" name="tax_rate" class="form-control" value="{{ $taxRate }}">
                <small class="text-muted">{{ __('perfume.text_internal_tax_default') }}</small>
              </div>
              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_shipping_cost') }}</label>
                <input type="number" step="0.01" min="0" id="input-shipping_cost" name="shipping_cost" class="form-control" value="0">
              </div>
              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_settlement') }}</label>
                <select name="settlement_status" class="selectpicker form-control" data-width="100%" data-container="body">
                  <option value="paid">{{ __('perfume.text_paid_clearing') }}</option>
                  <option value="unpaid">{{ __('perfume.text_unpaid_receivable') }}</option>
                </select>
              </div>
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="input-fulfill" name="fulfill" value="1" checked>
                <label class="form-check-label" for="input-fulfill">{{ __('perfume.text_fulfill_now') }}</label>
              </div>
              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_notes') }}</label>
                <textarea name="notes" rows="2" class="form-control"></textarea>
              </div>

              <table class="table table-sm table-borderless mb-3">
                <tr><td>{{ __('perfume.text_subtotal') }}</td><td class="text-end" id="summary-subtotal">Rp 0</td></tr>
                <tr><td>{{ __('perfume.text_discount') }}</td><td class="text-end" id="summary-discount">Rp 0</td></tr>
                <tr><td>{{ __('perfume.text_ppn') }}</td><td class="text-end" id="summary-tax">Rp 0</td></tr>
                <tr><td>{{ __('perfume.text_shipping_cost') }}</td><td class="text-end" id="summary-shipping">Rp 0</td></tr>
                <tr class="border-top"><th>{{ __('perfume.text_grand_total') }}</th><th class="text-end" id="summary-grand">Rp 0</th></tr>
              </table>

              <div class="invalid-feedback d-block mb-2" id="error-general"></div>
              <button type="submit" id="button-submit" class="btn btn-primary btn-block w-100"><i class="fa fa-save me-1"></i> {{ __('perfume.text_save_internal_sale') }}</button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@php
  $productsJson = $products->map(function ($p) {
      return [
          'id' => (int) $p->id,
          'label' => $p->product_code . ' - ' . $p->name,
          'cost' => (float) $p->cost_price,
      ];
  })->values()->all();
@endphp

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  const products = @json($productsJson);
  let priceMap = {};

  // Inisialisasi semua select statis dengan bootstrap-select (ikon caret)
  $('#input-buyer_location_id').selectpicker();
  $('select[name="settlement_status"]').selectpicker();

  function productOptions(selected) {
    return '<option value="">{{ __('perfume.text_select') }}</option>' + products.map(function (p) {
      return '<option value="' + p.id + '" data-cost="' + p.cost + '"' + (String(selected) === String(p.id) ? ' selected' : '') + '>' + p.label + '</option>';
    }).join('');
  }

  function addRow() {
    const row = $('<tr>');
    row.append('<td><select name="product_id[]" class="selectpicker form-control product-select" data-width="100%" data-container="body">' + productOptions('') + '</select></td>');
    row.append('<td><input type="number" name="quantity[]" step="0.0001" min="0.0001" class="form-control qty" value="1"></td>');
    row.append('<td><input type="number" name="unit_price[]" step="0.01" min="0" class="form-control price" value="0"></td>');
    row.append('<td class="text-end align-middle subtotal">Rp 0</td>');
    row.append('<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="fa fa-trash"></i></button></td>');
    $('#table-items tbody').append(row);
    row.find('.product-select').selectpicker();
    recalc();
  }

  function fmt(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }

  function recalc() {
    let subtotal = 0;
    $('#table-items tbody tr').each(function () {
      const qty = Number($(this).find('.qty').val() || 0);
      const price = Number($(this).find('.price').val() || 0);
      const line = qty * price;
      $(this).find('.subtotal').text(fmt(line));
      subtotal += line;
    });

    const discount = Number($('#input-discount_amount').val() || 0);
    const shipping = Number($('#input-shipping_cost').val() || 0);
    const taxRate = Number($('#input-tax_rate').val() || 0);
    const taxable = Math.max(0, subtotal - discount);
    const tax = taxable * taxRate / 100;
    const grand = taxable + tax + shipping;

    $('#summary-subtotal').text(fmt(subtotal));
    $('#summary-discount').text(fmt(discount));
    $('#summary-tax').text(fmt(tax));
    $('#summary-shipping').text(fmt(shipping));
    $('#summary-grand').text(fmt(grand));
  }

  addRow();
  $('#button-add-row').on('click', addRow);
  $(document).on('click', '.btn-remove', function () {
    $(this).closest('tr').remove();
    if ($('#table-items tbody tr').length === 0) addRow();
  });
  $(document).on('input change', '.qty, .price, #input-discount_amount, #input-tax_rate, #input-shipping_cost', recalc);

  $(document).on('changed.bs.select', '.product-select', function () {
    const productId = Number($(this).val());
    const cost = Number($(this).find('option:selected').data('cost') || 0);
    const priceInput = $(this).closest('tr').find('.price');
    if (priceMap[productId] !== undefined) {
      priceInput.val(priceMap[productId]);
    } else if (cost > 0) {
      priceInput.val(cost);
    }
    recalc();
  });

  $('#input-buyer_location_id').on('changed.bs.select', function () {
    const outletId = $(this).val();
    priceMap = {};
    if (!outletId) return;

    $.get("{{ route('internal-sales.prices') }}", { buyer_location_id: outletId }, function (res) {
      (res.items || []).forEach(function (item) { priceMap[item.product_id] = item.unit_price; });

      $('#table-items tbody tr').each(function () {
        const productId = Number($(this).find('.product-select').val());
        if (productId && priceMap[productId] !== undefined) {
          $(this).find('.price').val(priceMap[productId]);
        }
      });
      recalc();
    });
  });

  $('#form-internal-sale').on('submit', function (e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    if (!$('#input-buyer_location_id').val()) {
      $('#input-buyer_location_id').addClass('is-invalid');
      $('#error-buyer_location_id').text('{{ __('perfume.text_outlet_destination_required') }}');
      return;
    }

    let hasItem = false;
    $('#table-items tbody tr').each(function () {
      if ($(this).find('.product-select').val() && Number($(this).find('.qty').val() || 0) > 0) hasItem = true;
    });
    if (!hasItem) {
      $('#error-items').text('Minimal satu item produk dengan kuantitas valid wajib diisi.');
      return;
    }

    const btn = $('#button-submit');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

    $.ajax({
      url: $(this).attr('action'), type: 'POST', data: $(this).serialize(), dataType: 'json',
      success: function (res) {
        if (res.error && Object.keys(res.error).length) {
          $.each(res.error, function (field, msg) {
            const $input = $('#' + (field === 'general' ? 'error-general' : 'input-' + field));
            if (field === 'general') { $('#error-general').text(msg); }
            else { $input.addClass('is-invalid'); $('#error-' + field).text(msg); }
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
      complete: function () { btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> {{ __('perfume.text_save_internal_sale') }}'); }
    });
  });
});
</script>
@endpush
