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
    <div class="row">
      <div class="col-lg-5">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ __('perfume.text_formulation_calc') }}</div>
          </div>
          <div class="ibox-body">
            <form id="form-formulation">
              @csrf

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_bibit') }}</label>
                <select name="bibit_id" id="input-bibit" class="form-control">
                  <option value="">{{ __('perfume.text_select') }}</option>
                  @foreach ($bibits as $p)
                    <option value="{{ $p->id }}">{{ $p->product_code }} - {{ $p->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_solvent') }}</label>
                <select name="solvent_id" id="input-solvent" class="form-control">
                  <option value="">{{ __('perfume.text_none') }}</option>
                  @foreach ($solvents as $p)
                    <option value="{{ $p->id }}">{{ $p->product_code }} - {{ $p->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_bottle') }}</label>
                <select name="bottle_id" id="input-bottle" class="form-control">
                  <option value="">{{ __('perfume.text_select') }}</option>
                  @foreach ($bottles as $p)
                    <option value="{{ $p->id }}">{{ $p->product_code }} - {{ $p->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_ratio') }}</label>
                <select name="ratio" id="input-ratio" class="form-control">
                  @foreach ($ratios as $key => $ratio)
                    <option value="{{ $key }}">{{ $ratio['label'] }}</option>
                  @endforeach
                  <option value="custom">{{ __('perfume.ratio_custom') }}</option>
                </select>
              </div>

              <div class="row d-none" id="row-custom-ratio">
                <div class="col-6">
                  <div class="form-group mb-3">
                    <label class="font-weight-bold">Bibit :</label>
                    <input type="number" step="0.01" min="0.01" name="bibit_ratio" id="input-bibit-ratio" class="form-control" value="1">
                  </div>
                </div>
                <div class="col-6">
                  <div class="form-group mb-3">
                    <label class="font-weight-bold">Pelarut :</label>
                    <input type="number" step="0.01" min="0" name="solvent_ratio" id="input-solvent-ratio" class="form-control" value="1">
                  </div>
                </div>
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_bottle_capacity') }}</label>
                <input type="number" step="0.01" min="1" name="bottle_capacity" id="input-capacity" class="form-control" value="30">
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_qty_bottles') }}</label>
                <input type="number" step="1" min="1" name="qty_bottles" id="input-qty" class="form-control" value="1">
              </div>

              <div class="form-group mb-3">
                <label class="font-weight-bold">{{ __('perfume.entry_markup') }}</label>
                <input type="number" step="0.1" min="0.1" name="markup" id="input-markup" class="form-control" value="2">
              </div>

              <button type="submit" class="btn btn-primary btn-block" id="button-simulate">
                <i class="fa fa-calculator me-1"></i> {{ __('perfume.text_simulate') }}
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">Hasil Perhitungan</div>
          </div>
          <div class="ibox-body">
            <div id="result-empty" class="text-center text-muted py-5">
              <i class="fa fa-flask-wine fa-3x mb-3"></i>
              <p>Isi formulir untuk melihat hasil simulasi racikan.</p>
            </div>

            <div id="result-content" class="d-none">
              <div id="result-alert"></div>

              <table class="table table-bordered table-sm mb-3">
                <tbody>
                  <tr><th width="180">Bibit Parfum</th><td class="text-end" id="res-bibit">-</td></tr>
                  <tr><th>Pelarut</th><td class="text-end" id="res-solvent">-</td></tr>
                  <tr><th>Botol</th><td class="text-end" id="res-bottle">-</td></tr>
                </tbody>
              </table>

              <table class="table table-bordered table-sm mb-3">
                <tbody>
                  <tr><th width="180">HPP Bibit</th><td class="text-end" id="res-hpp-bibit">-</td></tr>
                  <tr><th>HPP Pelarut</th><td class="text-end" id="res-hpp-solvent">-</td></tr>
                  <tr><th>HPP Botol</th><td class="text-end" id="res-hpp-bottle">-</td></tr>
                  <tr class="table-warning"><th>Total HPP</th><td class="text-end font-weight-bold" id="res-total-hpp">-</td></tr>
                  <tr class="table-success"><th>Harga Jual</th><td class="text-end font-weight-bold" id="res-sell">-</td></tr>
                  <tr><th>Margin</th><td class="text-end" id="res-margin">-</td></tr>
                </tbody>
              </table>

              <button type="button" class="btn btn-danger btn-block" id="button-consume">
                <i class="fa fa-scissors me-1"></i> {{ __('perfume.text_apply_consume') }}
              </button>
            </div>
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

  let lastForm = null;

  $('#input-ratio').on('change', function() {
    $('#row-custom-ratio').toggleClass('d-none', $(this).val() !== 'custom');
  });

  function payload() {
    const data = $('#form-formulation').serialize();
    lastForm = data;
    return data;
  }

  function updateLast(data) {
    lastForm = data;
  }

  function fmtMoney(val) {
    return 'Rp ' + Number(val || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 });
  }

  function fmtQty(val) {
    return Number(val || 0).toLocaleString('id-ID', { maximumFractionDigits: 4 });
  }

  $('#form-formulation').on('submit', function(e) {
    e.preventDefault();

    const $btn = $('#button-simulate');
    $btn.prop('disabled', true);

    $.ajax({
      url: "{{ route('inventory.formulation.simulate') }}",
      type: 'post',
      headers: { 'X-CSRF-TOKEN': token },
      data: payload(),
      success: function(res) {
        if (!res.result) {
          showAlert('Gagal', res.error || 'Terjadi kesalahan.', 'error');
          return;
        }

        const r = res.result;

        $('#result-empty').addClass('d-none');
        $('#result-content').removeClass('d-none');

        $('#res-bibit').text(fmtQty(r.bibit_qty) + ' ml');
        $('#res-solvent').text(fmtQty(r.solvent_qty) + ' ml');
        $('#res-bottle').text(fmtQty(r.bottle_qty) + ' pcs');
        $('#res-hpp-bibit').text(fmtMoney(r.hpp_bibit));
        $('#res-hpp-solvent').text(fmtMoney(r.hpp_solvent));
        $('#res-hpp-bottle').text(fmtMoney(r.hpp_bottle));
        $('#res-total-hpp').text(fmtMoney(r.total_hpp));
        $('#res-sell').text(fmtMoney(r.sell_price));
        $('#res-margin').text(Number(r.margin || 0).toFixed(2) + ' %');

        let alertHtml = '';
        if (r.feasible) {
          alertHtml = '<div class="alert alert-success py-2"><i class="fa fa-check me-1"></i> Stok semua komponen mencukupi.</div>';
        } else {
          const items = r.availability.map(function(a) {
            return 'produk #' + a.product_id + ' (kurang ' + a.shortage + ')';
          }).join(', ');
          alertHtml = '<div class="alert alert-warning py-2"><i class="fa fa-triangle-exclamation me-1"></i> Stok tidak mencukupi: ' + items + '</div>';
        }
        $('#result-alert').html(alertHtml);

        $('#button-consume').prop('disabled', false);
      },
      error: function(xhr) {
        const res = xhr.responseJSON;
        showAlert('Gagal', res && res.error ? res.error : 'Terjadi kesalahan.', 'error');
      },
      complete: function() {
        $btn.prop('disabled', false);
      }
    });
  });

  $('#button-consume').on('click', function() {
    if (lastForm === null) {
      showAlert('Pemberitahuan', 'Lakukan simulasi terlebih dahulu.', 'info');
      return;
    }

    const $btn = $(this);
    $btn.prop('disabled', true);

    $.ajax({
      url: "{{ route('inventory.formulation.consume') }}",
      type: 'post',
      headers: { 'X-CSRF-TOKEN': token },
      data: lastForm,
      success: function(res) {
        if (res.success) {
          showAlert('Berhasil!', res.success, 'success', function() {
            window.location.reload();
          });
        }
      },
      error: function(xhr) {
        const res = xhr.responseJSON;
        showAlert('Gagal', res && res.error ? res.error : 'Terjadi kesalahan.', 'error');
      },
      complete: function() {
        $btn.prop('disabled', false);
      }
    });
  });
});
</script>
@endpush
