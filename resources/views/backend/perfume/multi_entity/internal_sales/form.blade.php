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
                <button type="button" id="button-add-item" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_add_item') }}</button>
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

<!-- Modal pilih produk berdasarkan jenis -->
<div class="modal fade" id="modal-product" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ __('perfume.text_add_item') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('perfume.text_close') }}"></button>
      </div>
      <div class="modal-body">
        <div class="form-group mb-3">
          <label for="input-product-type" class="font-weight-bold">{{ __('perfume.entry_product_type') }}</label>
          <select id="input-product-type" class="selectpicker form-control" data-width="100%" data-container="body"></select>
        </div>
        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
          <table class="table table-sm table-bordered table-hover mb-0" id="table-product-picker">
            <thead><tr>
              <th width="40" class="text-center"><input type="checkbox" id="input-select-all"></th>
              <th>{{ __('perfume.text_product') }}</th>
              <th width="130" class="text-end">{{ __('perfume.text_price') }}</th>
            </tr></thead>
            <tbody></tbody>
          </table>
        </div>
        <small class="text-muted d-block mt-2">{{ __('perfume.text_check_item_hint') }}</small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('perfume.text_close') }}</button>
      </div>
    </div>
  </div>
</div>
@endsection

@php
  $productsJson = $products->map(function ($p) {
      return [
          'id' => (int) $p->id,
          'label' => $p->product_code . ' - ' . $p->name,
          'name' => $p->name,
          'code' => $p->product_code,
          'cost' => (float) $p->cost_price,
          'type' => (string) $p->type,
      ];
  })->values()->all();
@endphp

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  // SweetAlert2: gunakan Swal.fire() (swal() global tidak tersedia di v9+), fallback ke alert()
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  const products = @json($productsJson);
  const typeLabels = @json($typeLabels);
  let priceMap = {};

  // Inisialisasi semua select statis dengan bootstrap-select (ikon caret)
  $('#input-buyer_location_id').selectpicker();
  $('select[name="settlement_status"]').selectpicker();
  $('#input-product-type').selectpicker();

  // Bangun daftar jenis produk sekali saja (data statis)
  buildTypeOptions();

  function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
    });
  }

  function isInCart(productId) {
    return $('#table-items tbody tr[data-product-id="' + productId + '"]').length > 0;
  }

  function productPrice(product) {
    return priceMap[product.id] !== undefined ? priceMap[product.id] : (product.cost || 0);
  }

  function addProductToCart(product) {
    if (isInCart(product.id)) return;
    const row = $('<tr>').attr('data-product-id', product.id);
    row.append('<td class="align-middle"><input type="hidden" name="product_id[]" value="' + product.id + '"><span class="font-weight-bold">' + escapeHtml(product.label) + '</span></td>');
    row.append('<td><input type="number" name="quantity[]" step="0.0001" min="0.0001" class="form-control qty" value="1"></td>');
    row.append('<td><input type="number" name="unit_price[]" step="0.01" min="0" class="form-control price" value="' + productPrice(product) + '"></td>');
    row.append('<td class="text-end align-middle subtotal">Rp 0</td>');
    row.append('<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove" title="{{ __('perfume.text_delete') }}"><i class="fa fa-trash"></i></button></td>');
    $('#table-items tbody').append(row);
    recalc();
  }

  function removeProductFromCart(productId) {
    $('#table-items tbody tr[data-product-id="' + productId + '"]').remove();
    recalc();
  }

  function buildTypeOptions() {
    const types = [...new Set(products.map(function (p) { return p.type; }).filter(Boolean))];
    let html = '<option value="all">{{ __('perfume.text_all') }}</option>';
    types.forEach(function (type) {
      html += '<option value="' + escapeHtml(type) + '">' + escapeHtml(typeLabels[type] || type) + '</option>';
    });
    $('#input-product-type').html(html).selectpicker('refresh');
  }

  function renderProductPicker() {
    const type = $('#input-product-type').val();
    const list = products.filter(function (p) { return type === 'all' || p.type === type; });
    const tbody = $('#table-product-picker tbody').empty();
    if (!list.length) {
      tbody.append('<tr><td colspan="3" class="text-center text-muted py-3">{{ __('perfume.text_no_data') }}</td></tr>');
      $('#input-select-all').prop('checked', false);
      return;
    }
    list.forEach(function (p) {
      const checked = isInCart(p.id) ? ' checked' : '';
      tbody.append(
        '<tr>' +
          '<td class="text-center align-middle"><input type="checkbox" class="picker-check" value="' + p.id + '"' + checked + '></td>' +
          '<td class="align-middle"><span class="font-weight-bold">' + escapeHtml(p.label) + '</span></td>' +
          '<td class="text-end align-middle">Rp ' + Number(productPrice(p) || 0).toLocaleString('id-ID') + '</td>' +
        '</tr>'
      );
    });
    const $checks = tbody.find('.picker-check');
    $('#input-select-all').prop('checked', $checks.length > 0 && $checks.filter(':checked').length === $checks.length);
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

  // Modal pilih produk berdasarkan jenis
  $('#button-add-item').on('click', function () {
    $('#modal-product').modal('show');
  });

  $('#modal-product').on('shown.bs.modal', function () {
    $('#input-product-type').selectpicker('val', 'all');
    renderProductPicker();
  });

  $('#input-product-type').on('changed.bs.select', renderProductPicker);

  $(document).on('change', '.picker-check', function () {
    const id = Number($(this).val());
    const product = products.find(function (p) { return p.id === id; });
    if (!product) return;
    if ($(this).is(':checked')) {
      addProductToCart(product);
    } else {
      removeProductFromCart(id);
    }
    renderProductPicker();
  });

  $('#input-select-all').on('change', function () {
    const checked = $(this).is(':checked');
    $('#table-product-picker .picker-check').each(function () {
      const $cb = $(this);
      if (checked && !$cb.is(':checked')) { $cb.prop('checked', true).trigger('change'); }
      else if (!checked && $cb.is(':checked')) { $cb.prop('checked', false).trigger('change'); }
    });
  });

  $(document).on('click', '.btn-remove', function () {
    $(this).closest('tr').remove();
    if ($('#modal-product').hasClass('show')) renderProductPicker();
    recalc();
  });

  $(document).on('input change', '.qty, .price, #input-discount_amount, #input-tax_rate, #input-shipping_cost', recalc);

  $('#input-buyer_location_id').on('changed.bs.select', function () {
    const outletId = $(this).val();
    priceMap = {};
    if (!outletId) {
      // Kembalikan harga ke cost_price saat outlet direset
      $('#table-items tbody tr').each(function () {
        const productId = Number($(this).data('product-id'));
        const product = products.find(function (p) { return p.id === productId; });
        if (product) $(this).find('.price').val(product.cost || 0);
      });
      recalc();
      return;
    }

    $.get("{{ route('internal-sales.prices') }}", { buyer_location_id: outletId }, function (res) {
      (res.items || []).forEach(function (item) { priceMap[item.product_id] = item.unit_price; });

      $('#table-items tbody tr').each(function () {
        const productId = Number($(this).data('product-id'));
        if (productId && priceMap[productId] !== undefined) {
          $(this).find('.price').val(priceMap[productId]);
        }
      });
      recalc();
      if ($('#modal-product').hasClass('show')) renderProductPicker();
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
      const pid = $(this).find('input[name="product_id[]"]').val();
      if (pid && Number($(this).find('.qty').val() || 0) > 0) hasItem = true;
    });
    if (!hasItem) {
      $('#error-items').text('{{ __('perfume.text_min_item') }}');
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
          if (res.error.general) showAlert('{{ __('perfume.text_warning') }}', res.error.general, 'warning');
        } else if (res.success) {
          showAlert('{{ __('perfume.text_success') }}', res.success, 'success', function () { window.location.href = res.redirect; });
        }
      },
      error: function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : '{{ __('perfume.text_general_error') }}';
        showAlert('{{ __('perfume.text_error') }}', msg, 'error');
      },
      complete: function () { btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> {{ __('perfume.text_save_internal_sale') }}'); }
    });
  });
});
</script>
@endpush
