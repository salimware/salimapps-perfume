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
                    <select id="input-type" name="type" class="form-control">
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
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="is_active" id="status-1" value="1" {{ $data['is_active'] == 1 ? 'checked' : '' }}>
                  <label class="form-check-label" for="status-1">{{ __('perfume.text_active') }}</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="is_active" id="status-0" value="0" {{ $data['is_active'] == 0 ? 'checked' : '' }}>
                  <label class="form-check-label" for="status-0">{{ __('perfume.text_inactive') }}</label>
                </div>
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
            $('#input-' + field).addClass('is-invalid');
            $('#error-' + field).text(msg);
          });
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
