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
              @if (!empty($breadcrumb['href']) && $breadcrumb['href'] !== '#')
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
    <form id="form-adjustment" action="{{ route('inventory.adjustments.save') }}" method="POST" novalidate>
      @csrf
      <input type="hidden" name="scope" value="{{ $scope ?? '' }}">
      <div class="row">
        <div class="col-lg-8">
          <div class="ibox">
            <div class="ibox-head">
              <div class="ibox-title">{{ $subtitle }}</div>
              <div class="ibox-tools">
                <a href="{{ route('inventory.adjustments', $scope ? ['scope' => $scope] : []) }}" class="btn btn-secondary">
                  <i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}
                </a>
              </div>
            </div>
            <div class="ibox-body">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="font-weight-bold mb-0">{{ __('perfume.text_items') }}</label>
                <div>
                  <button type="button" id="button-remove-items" class="btn btn-sm btn-outline-danger me-1">
                    <i class="fa fa-trash"></i> {{ __('perfume.text_remove_item') }}
                  </button>
                  <button type="button" id="button-add-item" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> {{ __('perfume.text_add_item') }}
                  </button>
                </div>
              </div>
              <div class="invalid-feedback d-block mb-2" id="error-items"></div>

              <div class="table-responsive">
                <table class="table table-bordered" id="table-items">
                  <thead>
                    <tr>
                      <th width="40" class="text-center"><input type="checkbox" id="input-check-all-items" title="{{ __('perfume.text_select_all') }}"></th>
                      <th>{{ __('perfume.entry_product') }}</th>
                      <th width="130" class="text-end">{{ __('perfume.entry_system_qty') }}</th>
                      <th width="170">{{ __('perfume.entry_physical_qty') }}</th>
                      <th width="120" class="text-end">{{ __('perfume.entry_diff_qty') }}</th>
                      <th width="60" class="text-center">{{ __('perfume.text_action') }}</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ibox">
            <div class="ibox-head">
              <div class="ibox-title">{{ __('perfume.text_adjustment_info') }}</div>
            </div>
            <div class="ibox-body">
              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_location') }} <span class="text-danger">*</span></label>
                <select name="location_id" id="input-location" class="selectpicker form-control" data-width="100%" data-container="body" {{ $isGlobal ? '' : 'disabled' }}>
                  @foreach ($locations as $locationOption)
                    <option value="{{ $locationOption->id }}" {{ (string) $locationId === (string) $locationOption->id ? 'selected' : '' }}>
                      {{ $locationOption->name }} ({{ $locationOption->type === 'warehouse' ? __('perfume.text_warehouse') : __('perfume.text_store') }})
                    </option>
                  @endforeach
                </select>
                <div class="invalid-feedback" id="error-location_id"></div>
                @if ($isGlobal)
                  <small class="text-muted d-block mt-1">{{ __('perfume.text_adjustment_location_hint') }}</small>
                @else
                  <small class="text-muted d-block mt-1">{{ __('perfume.text_adjustment_location_locked') }} ({{ $location?->name }}).</small>
                @endif
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_adjustment_type') }} <span class="text-danger">*</span></label>
                <select name="type" id="input-type" class="selectpicker form-control" data-width="100%" data-container="body">
                  @foreach ($types as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                  @endforeach
                </select>
                <div class="invalid-feedback" id="error-type"></div>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_adjustment_date') }} <span class="text-danger">*</span></label>
                <div class="input-group date" id="dtp-adjustment-date" data-target-input="nearest">
                  <input type="text" name="adjustment_date" id="input-date" class="form-control datetimepicker-input" data-target="#dtp-adjustment-date" value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                  <div class="input-group-text cursor-pointer" data-target="#dtp-adjustment-date" data-toggle="datetimepicker">
                    <i class="fa fa-calendar"></i>
                  </div>
                </div>
                <div class="invalid-feedback" id="error-adjustment_date"></div>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_notes') }}</label>
                <textarea name="notes" id="input-notes" rows="3" class="form-control"></textarea>
              </div>

              <table class="table table-sm table-borderless mb-3">
                <tr>
                  <td>{{ __('perfume.text_total_items') }}</td>
                  <td class="text-end" id="summary-items">0</td>
                </tr>
                <tr class="border-top">
                  <th>{{ __('perfume.text_total_difference') }}</th>
                  <th class="text-end" id="summary-diff">0.0000</th>
                </tr>
              </table>

              <div class="invalid-feedback d-block mb-2" id="error-general"></div>
              <div class="alert alert-info py-2 small mb-3">
                <i class="fa fa-circle-info me-1"></i> {{ __('perfume.text_adjustment_approval_hint') }}
              </div>
              <button type="submit" id="button-save" class="btn btn-primary btn-block w-100">
                <i class="fa fa-save me-1"></i> {{ __('perfume.text_save_adjustment') }}
              </button>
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
            <thead>
              <tr>
                <th width="40" class="text-center"><input type="checkbox" id="input-select-all"></th>
                <th>{{ __('perfume.text_product') }}</th>
                <th width="130" class="text-end">{{ __('perfume.entry_system_qty') }}</th>
              </tr>
            </thead>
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
          'stock' => (float) $p->available_stock,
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
  const isGlobal = @json($isGlobal);
  const scopeValue = "{{ $scope ?? '' }}";
  const addUrl = "{{ route('inventory.adjustments.add') }}";
  const saveLabel = '<i class="fa fa-save me-1"></i> {{ __('perfume.text_save_adjustment') }}';
  const noItemSelectedText = "{{ __('perfume.text_no_item_selected') }}";
  const confirmRemoveItemsText = "{{ __('perfume.text_confirm_remove_items') }}";
  const minItemText = "{{ __('perfume.text_min_item') }}";
  const warningTitle = "{{ __('perfume.text_warning') }}";
  const deleteLabel = "{{ __('perfume.text_delete') }}";
  const cancelLabel = "{{ __('perfume.text_cancel') }}";
  let rowIndex = 0;

  // Inisialisasi select dengan bootstrap-select (ikon caret seragam)
  $('#input-location').selectpicker();
  $('#input-type').selectpicker();
  $('#input-product-type').selectpicker();

  // Inisialisasi datetimepicker untuk tanggal penyesuaian (bawaan template).
  if (!$('#dtp-adjustment-date').data('datetimepicker')) {
    $('#dtp-adjustment-date').datetimepicker({
      format: 'YYYY-MM-DD',
      allowInputToggle: true,
      icons: {
        time: 'fa fa-clock',
        date: 'fa fa-calendar',
        up: 'fa fa-chevron-up',
        down: 'fa fa-chevron-down',
        previous: 'fa fa-chevron-left',
        next: 'fa fa-chevron-right',
        today: 'fa fa-calendar-check',
        clear: 'fa fa-trash',
        close: 'fa fa-times'
      },
      buttons: {
        showToday: true,
        showClear: true,
        showClose: true
      }
    });
  }

  // Bangun daftar jenis produk sekali saja (data statis)
  buildTypeOptions();

  // ---------- Utilitas ----------

  function escapeHtml(string) {
    return String(string == null ? '' : string).replace(/[&<>"'`=\/]/g, function (s) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;', '=': '&#61;', '/': '&#47;' })[s];
    });
  }

  // Tampilkan kuantitas sebagai bilangan bulat tanpa nol desimal di belakang
  // (mis. 1800.0000 -> 1800) dan tanpa pemisah ribuan.
  function formatQty(value) {
    const n = Number(value || 0);
    if (!Number.isFinite(n)) return '0';
    return String(Math.round(n * 10000) / 10000);
  }

  function findProduct(productId) {
    return products.find(function (p) { return p.id === Number(productId); });
  }

  function isInTable(productId) {
    return $('#table-items tbody tr[data-product-id="' + productId + '"]').length > 0;
  }

  // Kunci input angka: hanya digit 0-9 dan satu pemisah desimal (titik).
  function sanitizeNumericValue(raw) {
    let cleaned = String(raw || '').replace(/,/g, '.').replace(/[^0-9.]/g, '');
    const firstDot = cleaned.indexOf('.');
    if (firstDot !== -1) {
      cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
    }
    return cleaned;
  }

  $(document).on('keydown', '.numeric-only, input[type="number"]', function (e) {
    if (
      e.ctrlKey || e.metaKey || e.altKey ||
      ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(e.key)
    ) {
      return;
    }
    if (e.key === '.' || e.key === ',') {
      if (String($(this).val() || '').includes('.')) {
        e.preventDefault();
      }
      return;
    }
    if (!/^[0-9]$/.test(e.key)) {
      e.preventDefault();
    }
  });

  $(document).on('input', '.numeric-only, input[type="number"]', function () {
    const raw = String($(this).val() || '');
    const sanitized = sanitizeNumericValue(raw);
    if (raw !== sanitized) {
      $(this).val(sanitized);
    }
  });

  $(document).on('paste', '.numeric-only, input[type="number"]', function (e) {
    const clipboard = (e.originalEvent || e).clipboardData;
    if (!clipboard) {
      return;
    }
    e.preventDefault();
    const pasted = clipboard.getData('text') || '';
    const el = this;
    const start = el.selectionStart ?? 0;
    const end = el.selectionEnd ?? 0;
    const current = String(el.value || '');
    $(el).val(sanitizeNumericValue(current.slice(0, start) + pasted + current.slice(end)));
    $(el).trigger('input');
  });

  $(document).on('drop', '.numeric-only, input[type="number"]', function (e) {
    e.preventDefault();
  });

  // ---------- Baris item ----------

  function updateRow($row) {
    const stock = Number($row.attr('data-stock') || 0);
    const physical = Number($row.find('.input-physical').val() || 0);
    const diff = Math.round((physical - stock) * 10000) / 10000;
    $row.find('.diff-qty')
      .text(formatQty(diff))
      .toggleClass('text-danger', diff < 0)
      .toggleClass('text-success', diff > 0);
  }

  function recalcSummary() {
    const count = $('#table-items tbody tr').length;
    let totalDiff = 0;
    $('#table-items tbody tr').each(function () {
      const stock = Number($(this).attr('data-stock') || 0);
      const physical = Number($(this).find('.input-physical').val() || 0);
      totalDiff += physical - stock;
    });
    $('#summary-items').text(count);
    $('#summary-diff')
      .text(formatQty(totalDiff))
      .toggleClass('text-danger', totalDiff < 0)
      .toggleClass('text-success', totalDiff > 0);
  }

  function syncItemsSelectAll() {
    const $checks = $('#table-items .item-check');
    $('#input-check-all-items').prop('checked', $checks.length > 0 && $checks.filter(':checked').length === $checks.length);
  }

  function addProductRow(product) {
    if (isInTable(product.id)) return;

    const index = rowIndex++;
    const stock = Number(product.stock || 0);
    const row = $('<tr>').attr('data-product-id', product.id).attr('data-stock', stock);

    row.append('<td class="text-center align-middle"><input type="checkbox" class="item-check" value="' + product.id + '"></td>');
    row.append('<td class="align-middle"><input type="hidden" name="items[' + index + '][product_id]" value="' + product.id + '"><span class="font-weight-bold">' + escapeHtml(product.label) + '</span></td>');
    row.append('<td class="text-end align-middle system-qty">' + formatQty(stock) + '</td>');
    row.append('<td><input type="number" step="0.0001" min="0" name="items[' + index + '][physical_qty]" class="form-control form-control-sm input-physical numeric-only" value="' + formatQty(stock) + '" inputmode="decimal" autocomplete="off"></td>');
    row.append('<td class="text-end align-middle diff-qty font-weight-bold">0</td>');
    row.append('<td class="text-center align-middle"><button type="button" class="btn btn-sm btn-outline-danger button-remove-item" title="{{ __('perfume.text_delete') }}"><i class="fa fa-trash"></i></button></td>');

    $('#table-items tbody').append(row);
    updateRow(row);
    syncItemsSelectAll();
    recalcSummary();
  }

  function removeProductRow(productId) {
    $('#table-items tbody tr[data-product-id="' + productId + '"]').remove();
    syncItemsSelectAll();
    recalcSummary();
  }

  $(document).on('input', '.input-physical', function () {
    updateRow($(this).closest('tr'));
    recalcSummary();
  });

  $(document).on('click', '.button-remove-item', function () {
    $(this).closest('tr').remove();
    syncItemsSelectAll();
    recalcSummary();
    if ($('#modal-product').hasClass('show')) renderProductPicker();
  });

  $('#input-check-all-items').on('change', function () {
    $('#table-items .item-check').prop('checked', $(this).is(':checked'));
  });

  $(document).on('change', '#table-items .item-check', syncItemsSelectAll);

  // Hapus item yang dicentang pada tabel keranjang.
  $('#button-remove-items').on('click', function () {
    const $selected = $('#table-items .item-check:checked');
    if (!$selected.length) {
      showAlert(warningTitle, noItemSelectedText, 'info');
      return;
    }

    const doRemove = function () {
      $selected.each(function () {
        $(this).closest('tr').remove();
      });
      syncItemsSelectAll();
      recalcSummary();
      if ($('#modal-product').hasClass('show')) renderProductPicker();
    };

    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({
        icon: 'question',
        title: warningTitle,
        text: confirmRemoveItemsText,
        showCancelButton: true,
        confirmButtonText: deleteLabel,
        cancelButtonText: cancelLabel,
      }).then(function (result) { if (result.isConfirmed) doRemove(); });
    } else if (confirm(confirmRemoveItemsText)) {
      doRemove();
    }
  });

  // ---------- Modal pilih produk ----------

  function buildTypeOptions() {
    const types = [...new Set(products.map(function (p) { return p.type; }).filter(Boolean))];
    let html = '<option value="all">{{ __('perfume.text_all') }}</option>';
    types.forEach(function (type) {
      html += '<option value="' + escapeHtml(type) + '">' + escapeHtml(typeLabels[type] || type) + '</option>';
    });
    $('#input-product-type').html(html).selectpicker('refresh');
  }

  function renderProductPicker() {
    const type = $('#input-product-type').val() || 'all';
    const list = products.filter(function (p) { return type === 'all' || p.type === type; });
    const tbody = $('#table-product-picker tbody').empty();

    if (!list.length) {
      tbody.append('<tr><td colspan="3" class="text-center text-muted py-3">{{ __('perfume.text_no_data') }}</td></tr>');
      $('#input-select-all').prop('checked', false);
      return;
    }

    list.forEach(function (p) {
      const checked = isInTable(p.id) ? ' checked' : '';
      tbody.append(
        '<tr>' +
          '<td class="text-center align-middle"><input type="checkbox" class="picker-check" value="' + p.id + '"' + checked + '></td>' +
          '<td class="align-middle"><span class="font-weight-bold">' + escapeHtml(p.label) + '</span></td>' +
          '<td class="text-end align-middle">' + formatQty(p.stock) + '</td>' +
        '</tr>'
      );
    });

    const $checks = tbody.find('.picker-check');
    $('#input-select-all').prop('checked', $checks.length > 0 && $checks.filter(':checked').length === $checks.length);
  }

  function toggleProductFromPicker($cb) {
    const id = Number($cb.val());
    const product = findProduct(id);
    if (!product) return;

    if ($cb.is(':checked')) {
      addProductRow(product);
    } else {
      removeProductRow(id);
    }
  }

  $('#button-add-item').on('click', function () {
    $('#modal-product').modal('show');
  });

  $('#modal-product').on('shown.bs.modal', function () {
    $('#input-product-type').selectpicker('val', 'all');
    renderProductPicker();
  });

  $('#input-product-type').on('changed.bs.select', renderProductPicker);

  $(document).on('change', '.picker-check', function () {
    toggleProductFromPicker($(this));
    renderProductPicker();
  });

  // Centang semua / hapus semua pada daftar modal. Perbarui keranjang langsung
  // tanpa memicu change per checkbox (yang me-rebuild tbody dan membuat
  // referensi checkbox berikutnya terlepas), lalu render sekali.
  $('#input-select-all').on('change', function () {
    const checked = $(this).is(':checked');
    $('#table-product-picker .picker-check').each(function () {
      const $cb = $(this);
      if (checked === $cb.is(':checked')) return;
      $cb.prop('checked', checked);
      toggleProductFromPicker($cb);
    });
    renderProductPicker();
  });

  // ---------- Pindah lokasi (admin global) ----------

  if (isGlobal) {
    $('#input-location').on('changed.bs.select', function () {
      const selected = $(this).val();
      if (!selected) {
        return;
      }
      window.location.href = addUrl + '?location_id=' + encodeURIComponent(selected) + '&scope=' + encodeURIComponent(scopeValue);
    });
  }

  // ---------- Submit ----------

  $('#form-adjustment').on('submit', function (e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    if (!$('#input-location').val() && isGlobal) {
      $('#input-location').addClass('is-invalid');
      $('#error-location_id').text('{{ __('perfume.text_location') }} wajib dipilih.');
      return;
    }

    if (!$('#table-items tbody tr').length) {
      $('#error-items').text(minItemText);
      return;
    }

    const btn = $('#button-save');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.error) {
          if (typeof res.error === 'object') {
            const inputMap = { location_id: '#input-location', adjustment_date: '#input-date', type: '#input-type' };
            const errorMap = { location_id: '#error-location_id', adjustment_date: '#error-adjustment_date', type: '#error-type' };

            $.each(res.error, function (field, msg) {
              if (field === 'general') {
                $('#error-general').text(msg);
              } else if (field.indexOf('items.') === 0) {
                $('#error-items').text(msg);
              } else {
                const $input = $(inputMap[field] || ('#input-' + field));
                const $error = $(errorMap[field] || ('#error-' + field));
                $input.addClass('is-invalid');
                $error.text(msg);
              }
            });
            showAlert(warningTitle, '{{ __('perfume.text_general_error') }}', 'warning');
          } else {
            showAlert(warningTitle, res.error, 'error');
          }
        } else if (res.success) {
          showAlert('{{ __('perfume.text_success') }}', res.success, 'success', function () {
            if (res.redirect) {
              window.location.href = res.redirect;
            }
          });
        }
      },
      error: function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.message
          ? xhr.responseJSON.message
          : '{{ __('perfume.text_general_error') }}';
        showAlert('{{ __('perfume.text_error') }}', msg, 'error');
      },
      complete: function () {
        btn.prop('disabled', false).html(saveLabel);
      }
    });
  });
});
</script>
@endpush
