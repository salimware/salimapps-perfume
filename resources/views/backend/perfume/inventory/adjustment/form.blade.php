@extends('backend.common.main')

@section('title', $title)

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
    <form id="form-adjustment" action="{{ route('inventory.adjustments.save') }}" method="post" novalidate>
      @csrf
      <input type="hidden" name="scope" value="{{ $scope ?? '' }}">
      <div class="row">
        <div class="col-md-9">
          <div class="ibox">
            <div class="ibox-head">
              <div class="ibox-title">{{ $subtitle }}</div>
            </div>
            <div class="ibox-body">
              <table class="table table-bordered" id="table-items">
                <thead>
                  <tr>
                    <th>Produk</th>
                    <th width="140">Stok Sistem</th>
                    <th width="160">Stok Fisik</th>
                    <th width="120" class="text-end">Selisih</th>
                    <th width="60" class="text-center">-</th>
                  </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                  <tr>
                    <td colspan="5">
                      <button type="button" id="button-add-item" class="btn btn-success btn-sm">
                        <i class="fa fa-plus me-1"></i> {{ __('perfume.text_add_item') }}
                      </button>
                    </td>
                  </tr>
                </tfoot>
              </table>
              <small class="text-danger" id="error-items"></small>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="ibox">
            <div class="ibox-head">
              <div class="ibox-title">Informasi Penyesuaian</div>
            </div>
            <div class="ibox-body">
              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.text_location') }} <span class="text-danger">*</span></label>
                <select name="location_id" id="input-location" class="form-control" {{ $isGlobal ? '' : 'disabled' }}>
                  @foreach ($locations as $locationOption)
                    <option value="{{ $locationOption->id }}" {{ (string) $locationId === (string) $locationOption->id ? 'selected' : '' }}>
                      {{ $locationOption->name }} ({{ $locationOption->type === 'warehouse' ? 'Gudang' : 'Outlet' }})
                    </option>
                  @endforeach
                </select>
                @if ($isGlobal)
                  <small class="text-muted d-block mt-1">Stok sistem mengikuti lokasi yang dipilih.</small>
                @else
                  <small class="text-muted d-block mt-1">Terkunci ke lokasi Anda ({{ $location?->name }}).</small>
                @endif
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_adjustment_type') }} <span class="text-danger">*</span></label>
                <select name="type" id="input-type" class="form-control">
                  @foreach ($types as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                  @endforeach
                </select>
                <small class="text-danger" id="error-type"></small>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_adjustment_date') }} <span class="text-danger">*</span></label>
                <input type="date" name="adjustment_date" id="input-date" class="form-control" value="{{ date('Y-m-d') }}">
                <small class="text-danger" id="error-adjustment_date"></small>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_notes') }}</label>
                <textarea name="notes" id="input-notes" rows="3" class="form-control"></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-block" id="button-save">
                <i class="fa fa-save me-1"></i> Simpan Penyesuaian
              </button>
              <a href="{{ route('inventory.adjustments', $scope ? ['scope' => $scope] : []) }}" class="btn btn-secondary btn-block mt-2">
                <i class="fa fa-arrow-left me-1"></i> Kembali
              </a>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<template id="tpl-item">
  <tr>
    <td>
      <select name="items[__INDEX__][product_id]" class="form-control form-control-sm input-product">
        <option value="">-- Pilih Produk --</option>
        @foreach ($products as $p)
          <option value="{{ $p->id }}" data-stock="{{ (float) $p->available_stock }}">{{ $p->product_code }} - {{ $p->name }}</option>
        @endforeach
      </select>
    </td>
    <td class="text-end align-middle system-qty">0.0000</td>
    <td>
      <input type="number" step="0.0001" min="0" name="items[__INDEX__][physical_qty]" class="form-control form-control-sm input-physical" value="0">
    </td>
    <td class="text-end align-middle diff-qty font-weight-bold">0.0000</td>
    <td class="text-center align-middle">
      <button type="button" class="btn btn-danger btn-sm button-remove-item"><i class="fa fa-trash"></i></button>
    </td>
  </tr>
</template>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  const token = $('meta[name="csrf-token"]').attr('content');

  // SweetAlert2: gunakan Swal.fire() (swal() global tidak tersedia di v9+), fallback ke alert()
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  let index = 0;

  @if ($isGlobal)
  $('#input-location').on('change', function() {
    const selected = $(this).val();
    if (!selected) {
      return;
    }
    window.location.href = "{{ route('inventory.adjustments.add') }}?location_id=" + encodeURIComponent(selected) + "&scope=" + encodeURIComponent("{{ $scope ?? '' }}");
  });
  @endif

  function addRow() {
    const html = $('#tpl-item').html().replaceAll('__INDEX__', index);
    const $row = $($(html).find('tr').get(0));
    bindRow($row);
    $('#table-items tbody').append($row);
    index++;
  }

  function bindRow($row) {
    $row.on('change', '.input-product', function() { syncRow($row); });
    $row.on('input', '.input-physical', function() { updateRow($row); });
    $row.on('click', '.button-remove-item', function() { $row.remove(); });
  }

  function syncRow($row) {
    const $opt = $row.find('.input-product option:selected');
    const stock = Number($row.find('.input-product').val() ? ($opt.data('stock') || 0) : 0);
    $row.data('stock', stock);
    $row.find('.system-qty').text(stock.toFixed(4));
    updateRow($row);
  }

  function updateRow($row) {
    const diff = Math.round((Number($row.find('.input-physical').val() || 0) - Number($row.data('stock') || 0)) * 10000) / 10000;
    $row.find('.diff-qty').text(diff.toFixed(4));
  }

  $('#button-add-item').on('click', addRow);

  $('#form-adjustment').on('submit', function(e) {
    e.preventDefault();

    const $form = $(this);
    const $btn = $('#button-save');
    $('.text-danger').text('');

    $btn.prop('disabled', true);

    $.ajax({
      url: $form.attr('action'),
      type: 'post',
      headers: { 'X-CSRF-TOKEN': token },
      data: $form.serialize(),
      success: function(res) {
        if (res.success) {
          showAlert('Berhasil!', res.success, 'success', function() {
            const redirect = res.redirect;
            if (redirect) {
              window.location.href = redirect;
            } else {
              $form[0].reset();
              $('#table-items tbody').empty();
            }
          });
        }
      },
      error: function(xhr) {
        const res = xhr.responseJSON;
        if (res.dropers && res.dropers.view) {
          window.location.href = res.dropers.view;
        } else if (res.error || res.errors) {
          if (res.error && typeof res.error === 'object') {
            $.each(res.error, function(key, value) {
              $('#error-' + key.replaceAll('.', '-')).text(value).show();
            });
            showAlert('Gagal', 'Periksa kembali kolom yang ditandai.', 'error');
          } else {
            showAlert('Gagal', res.error || 'Terjadi kesalahan.', 'error');
          }
        } else {
          showAlert('Error', 'Gagal menghubungi server.', 'error');
        }
      },
      complete: function() {
        $btn.prop('disabled', false);
      }
    });
  });

  addRow();
});
</script>
@endpush
