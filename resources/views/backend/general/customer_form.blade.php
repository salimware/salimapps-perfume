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
            @if ($breadcrumb['href'] !== '')
            <li class="breadcrumb-item">
              <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
            </li>
            @else
            <li class="breadcrumb-item active">{{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}</li>
            @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ml-auto d-flex align-items-center gap-2">
              <button type="button" id="button-back" data-toggle="tooltip" title="{{ __('customer.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i>" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-reply me-1"></i> {{ __('customer.text_customer_list') }}
              </button>
            </div>
          </div>

          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-customer">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="row">
                {{-- KOLOM KIRI (7-8 col): Identitas Pelanggan --}}
                <div class="col-lg-8 col-12 mb-3">
                  <div class="card border shadow-sm">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-address-card text-primary me-2"></i> {{ __('customer.text_customer_info') ?? 'Informasi Pelanggan' }}
                      </h6>
                    </div>
                    <div class="card-body">
                      {{-- Nama Pelanggan --}}
                      <div class="form-group mb-3">
                        <label class="control-label fw-bold font-14 mb-1" for="input-name">
                          {{ __('customer.entry_name') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa fa-user font-16 text-muted"></i>
                          </div>
                          <input type="text" name="customer_name" value="{{ $data['customer_name'] }}" placeholder="{{ __('customer.entry_name') }}" id="input-name" class="form-control" autocomplete="off" required/>
                        </div>
                      </div>

                      {{-- Segmen Pelanggan --}}
                      <div class="form-group mb-3">
                        <label class="control-label fw-bold font-14 mb-1" for="input-segment">
                          {{ __('customer.entry_segment') }}
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa-solid fa-layer-group font-16 text-primary"></i>
                          </div>
                          <select name="segment_id" id="input-segment" class="form-control">
                            <option value="">-- {{ __('customer.entry_segment') }} (Otomatis dari Tipe) --</option>
                            @foreach ($segments as $segment)
                              <option value="{{ $segment->id }}" {{ !empty($data['segment_id']) && (int) $data['segment_id'] === (int) $segment->id ? 'selected' : '' }}>
                                {{ $segment->name }} ({{ strtoupper($segment->code) }})
                              </option>
                            @endforeach
                          </select>
                        </div>
                        <small class="text-muted mt-1 d-block">{{ __('customer.help_segment') }}</small>
                      </div>
                      <input type="hidden" name="customer_type" value="{{ $data['customer_type'] }}">

                      {{-- Email & Phone Side-by-Side on Desktop --}}
                      <div class="row">
                        <div class="col-md-6 col-12 mb-3">
                          <div class="form-group mb-0">
                            <label class="control-label fw-bold font-14 mb-1" for="input-email">
                              {{ __('customer.entry_email') }}
                            </label>
                            <div class="input-group-icon">
                              <div class="input-icon">
                                <i class="fa fa-envelope font-16 text-muted"></i>
                              </div>
                              <input type="email" name="email" value="{{ $data['email'] }}" placeholder="contoh: nama@domain.com" id="input-email" class="form-control" autocomplete="off"/>
                            </div>
                            <small class="text-muted mt-1 d-block">{{ __('customer.help_email') ?? 'Alamat email aktif untuk korespondensi' }}</small>
                          </div>
                        </div>

                        <div class="col-md-6 col-12 mb-3">
                          <div class="form-group mb-0">
                            <label class="control-label fw-bold font-14 mb-1" for="input-phone">
                              {{ __('customer.entry_phone') }}
                            </label>
                            <div class="input-group-icon">
                              <div class="input-icon">
                                <i class="fa-brands fa-whatsapp font-16 text-success"></i>
                              </div>
                              <input type="text" name="phone" value="{{ $data['phone'] }}" placeholder="contoh: 08123456789 atau 62812..." id="input-phone" class="form-control" autocomplete="off"/>
                            </div>
                            <small class="text-muted mt-1 d-block">{{ __('customer.help_phone') ?? 'Nomor WhatsApp aktif pelanggan' }}</small>
                          </div>
                        </div>
                      </div>

                      {{-- Alamat --}}
                      <div class="form-group mb-0">
                        <label class="control-label fw-bold font-14 mb-1" for="input-address">
                          {{ __('customer.entry_address') }}
                        </label>
                        <textarea id="input-address" name="address" class="form-control" rows="4" placeholder="{{ __('customer.entry_address') }}">{{ $data['address'] }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- KOLOM KANAN (4-5 col): Aksi, Status, & Foto Profil --}}
                <div class="col-lg-4 col-12 mb-3">
                  {{-- Card Aksi & Status --}}
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-sliders text-info me-2"></i> Aksi &amp; Status
                      </h6>
                    </div>
                    <div class="card-body">
                      <div class="d-grid gap-2 mb-3">
                        <button id="button-save" data-toggle="tooltip" title="{{ __('customer.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Menyimpan..." class="btn btn-primary fw-bold py-2" type="button">
                          <i class="fa fa-save me-1"></i> {{ __('customer.button_save') }}
                        </button>
                        <button id="button-cancel" data-toggle="tooltip" title="{{ __('customer.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Memuat..." class="btn btn-outline-secondary" type="button">
                          <i class="fa fa-times me-1"></i> {{ __('customer.button_cancel') }}
                        </button>
                      </div>

                      <hr class="my-3">

                      {{-- Switch Status --}}
                      <div class="d-flex align-items-center justify-content-between p-2 rounded bg-light border">
                        <div>
                          <label class="form-check-label fw-bold d-block mb-0" for="input-status" style="cursor: pointer;">
                            <i class="fa-solid fa-circle-check text-success me-1"></i> {{ __('customer.entry_status') }}
                          </label>
                          <small class="{{ $data['status'] == 1 ? 'text-success' : 'text-danger' }}" id="status-label-desc">
                            {{ $data['status'] == 1 ? __('customer.entry_active') : __('customer.entry_not_active') }}
                          </small>
                        </div>
                        <div class="form-check form-switch ps-0 m-0">
                          <input type="hidden" name="status" value="0">
                          <input class="form-check-input ms-0" type="checkbox" role="switch" name="status" value="1" id="input-status" {{ $data['status'] == 1 ? 'checked' : '' }} style="width: 2.5em; height: 1.35em; cursor: pointer;">
                        </div>
                      </div>
                    </div>
                  </div>

                  {{-- Card Foto Profil --}}
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-image text-success me-2"></i> {{ __('customer.entry_image') }}
                      </h6>
                    </div>
                    <div class="card-body text-center customer-image-box">
                      <a href="javascript:void(0);" id="thumb-image" data-bs-toggle="image" title="Klik untuk memilih foto">
                        <img src="{{ $data['thumb'] }}" class="img-fluid img-thumbnail rounded-circle shadow-sm" style="width: 140px; height: 140px; object-fit: cover; cursor: pointer;" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" />
                      </a>
                      <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
                      
                      <div class="mt-3 d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline-primary" id="button-choose-image" title="Pilih foto">
                          <i class="fa-solid fa-folder-open me-1"></i> Pilih Foto
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="button-clear-image" title="Hapus foto">
                          <i class="fa-solid fa-ban me-1"></i> Hapus
                        </button>
                      </div>
                      <small class="text-muted d-block mt-2">
                        <i class="fa-solid fa-circle-info me-1"></i> {{ __('customer.help_image') ?? 'Klik gambar untuk memilih foto dari File Manager' }}
                      </small>
                    </div>
                  </div>
                </div>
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
    // Live update status label
    $('#input-status').on('change', function() {
      if ($(this).is(':checked')) {
        $('#status-label-desc').text("{{ __('customer.entry_active') }}").removeClass('text-danger').addClass('text-success');
      } else {
        $('#status-label-desc').text("{{ __('customer.entry_not_active') }}").removeClass('text-success').addClass('text-danger');
      }
    });

    // Helper buttons for image picker
    $('#button-choose-image').on('click', function(e) {
      e.preventDefault();
      $('#thumb-image').trigger('click');
    });

    $('#button-clear-image').on('click', function(e) {
      e.preventDefault();
      var $img = $('#thumb-image img');
      $img.attr('src', $img.data('placeholder'));
      $('#input-image').val('');
    });
  });

  // AJAX in-place save
  $('#button-save').on('click', function() {
    var button = $(this);
    var last = button.html();

    $.ajax({
      url: '{{ route("customers.save") }}',
      type: 'post',
      data: $('#form-customer').serialize(),
      dataType: 'json',
      beforeSend: function() {
        button.html(button.attr("data-loading-text"));
        button.prop('disabled', true);
      },
      complete: function() {
        button.html(last);
        button.prop('disabled', false);
      },
      success: function(json) {
        $('#div-warning').remove();
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json['status'] == 'error') {
          if (json['message']) {
            $('#form-customer').prepend(`
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            } else {
              $(element).after('<div class="text-danger small mt-1">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-customer').removeClass('has-error');
        } else {
          // Success in-place update
          if (json['primary_key']) {
            $('input[name="primary_key"]').val(json['primary_key']);
            var newUrl = "{{ route('customers.edit') }}?primary_key=" + encodeURIComponent(json['primary_key']);
            window.history.replaceState({ path: newUrl }, '', newUrl);
          }

          $('.ibox-title').text("{{ __('customer.text_edit') }}");

          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-customer').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + (xhr.responseJSON?.message || xhr.responseText) + `</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

  $('#button-back, #button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('customers') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 200);
  });
</script>
@endpush
