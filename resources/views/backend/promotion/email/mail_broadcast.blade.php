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
            <div class="ibox-title">
              <i class="fa-solid fa-paper-plane text-primary me-2"></i> {{ $subtitle }}
            </div>
            <div class="ml-auto d-flex align-items-center gap-2">
              <a href="{{ route('email') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-envelope-open-text me-1"></i> {{ __('email.text_email_list') }}
              </a>
            </div>
          </div>

          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-broadcast">
              @csrf
              <div class="row">
                {{-- KOLOM KIRI (6 col): Form Pemilihan Templat & Penerima --}}
                <div class="col-lg-6 col-12 mb-3">
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-sliders text-info me-2"></i> Konfigurasi Siaran
                      </h6>
                    </div>
                    <div class="card-body">
                      {{-- Pilih Templat Email --}}
                      <div class="form-group mb-3">
                        <label class="control-label fw-bold font-14 mb-1" for="input-template">
                          {{ __('email.entry_template') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa-solid fa-envelope-open-text font-16 text-muted"></i>
                          </div>
                          <select name="template_id" id="input-template" class="selectpicker form-control" data-live-search="true" data-width="100%">
                            <option value="0">{{ __('email.entry_select_template') }}</option>
                            @foreach ($templates as $template)
                            <option value="{{ $template->template_id }}">{{ $template->template_name }}</option>
                            @endforeach
                          </select>
                        </div>
                        <small class="text-muted mt-1 d-block">Pilih templat yang ingin disiarkan ke pelanggan.</small>
                      </div>

                      {{-- Pilih Pelanggan Penerima --}}
                      <div class="form-group mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <label class="control-label fw-bold font-14 mb-0" for="input-customer">
                            {{ __('email.entry_customer') }} <span class="text-danger">*</span>
                          </label>
                          <span id="badge-recipient-count" class="badge bg-secondary">0 {{ __('email.recipients_selected') }}</span>
                        </div>

                        {{-- Quick Selection Buttons --}}
                        <div class="btn-group btn-group-sm mb-2 w-100">
                          <button type="button" class="btn btn-outline-primary" id="btn-select-all">
                            <i class="fa-solid fa-check-double me-1"></i> {{ __('email.select_all_customers') }} ({{ count($customers) }})
                          </button>
                          <button type="button" class="btn btn-outline-secondary" id="btn-deselect-all">
                            <i class="fa-solid fa-xmark me-1"></i> {{ __('email.deselect_all_customers') }}
                          </button>
                        </div>

                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa-solid fa-users font-16 text-muted"></i>
                          </div>
                          <select name="customer_id[]" id="input-customer" class="selectpicker form-control" data-live-search="true" multiple data-selected-text-format="count > 2" data-actions-box="true" data-show-subtext="true" data-width="100%">
                            @foreach ($customers as $customer)
                            <option value="{{ $customer->customer_id }}" data-subtext="{{ $customer->email }}">{{ $customer->customer_name }}</option>
                            @endforeach
                          </select>
                        </div>
                        <small class="text-muted mt-1 d-block">Hanya pelanggan dengan status aktif dan email valid yang tercantum.</small>
                      </div>

                      <hr class="my-3">

                      {{-- Action Buttons --}}
                      <div class="d-grid gap-2">
                        <button id="button-broadcast" data-toggle="tooltip" title="{{ __('email.button_broadcast') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Mengirim siaran..." class="btn btn-primary fw-bold py-2" type="button">
                          <i class="fa-solid fa-paper-plane me-1"></i> {{ __('email.button_broadcast') }}
                        </button>
                        <a href="{{ route('email') }}" class="btn btn-outline-secondary">
                          <i class="fa fa-times me-1"></i> {{ __('email.button_cancel') }}
                        </a>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- KOLOM KANAN (6 col): Mockup Live Email Client Preview Card --}}
                <div class="col-lg-6 col-12 mb-3">
                  <div class="card border shadow-sm">
                    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-desktop text-success me-2"></i> Pratinjau Tampilan Email (Simulasi)
                      </h6>
                      <span class="badge bg-light text-muted border">Live Preview</span>
                    </div>
                    <div class="card-body p-3">
                      <!-- Mock Email Window Header -->
                      <div class="p-3 bg-light rounded border mb-3">
                        <div class="mb-1 text-muted small">
                          <strong>{{ __('email.preview_mock_subject') }}:</strong>
                          <span id="live-subject" class="fw-bold text-dark">(Belum memilih templat)</span>
                        </div>
                        <div class="mb-1 text-muted small">
                          <strong>{{ __('email.preview_mock_sender') }}:</strong>
                          <span class="text-dark">{{ config('mail.from.name', 'SalimApps') }} &lt;{{ config('mail.from.address', 'noreply@salimapps.com') }}&gt;</span>
                        </div>
                        <div class="text-muted small">
                          <strong>{{ __('email.preview_mock_recipient') }}:</strong>
                          <span class="text-dark">Budi Santoso &lt;budisantoso@example.com&gt;</span>
                        </div>
                      </div>

                      <!-- Rendered Email Body Container -->
                      <div id="live-preview-body" class="p-4 bg-white border rounded shadow-sm" style="min-height: 280px; max-height: 500px; overflow-y: auto;">
                        <div class="text-center py-5 text-muted">
                          <i class="fa-solid fa-envelope-open font-24 mb-2 text-secondary d-block"></i>
                          <span>{{ __('email.broadcast_empty_preview') }}</span>
                        </div>
                      </div>

                      <div class="mt-2 text-end">
                        <small class="text-muted">
                          <i class="fa-solid fa-circle-info me-1"></i> Tag <code>{customer_name}</code>, <code>{email}</code>, <code>{app_name}</code>, <code>{date}</code> otomatis diganti saat pengiriman.
                        </small>
                      </div>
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
  const token = $('meta[name="csrf-token"]').attr('content');

  // Recipient selection counter
  function updateRecipientCount() {
    const count = $('#input-customer').val() ? $('#input-customer').val().length : 0;
    $('#badge-recipient-count').text(count + " {{ __('email.recipients_selected') }}");
    if (count > 0) {
      $('#badge-recipient-count').removeClass('bg-secondary').addClass('bg-success');
    } else {
      $('#badge-recipient-count').removeClass('bg-success').addClass('bg-secondary');
    }
  }

  $('#input-customer').on('change', function() {
    updateRecipientCount();
  });

  // Select all & deselect all
  $('#btn-select-all').on('click', function() {
    $('#input-customer option').prop('selected', true);
    $('#input-customer').selectpicker('refresh');
    updateRecipientCount();
  });

  $('#btn-deselect-all').on('click', function() {
    $('#input-customer option').prop('selected', false);
    $('#input-customer').selectpicker('refresh');
    updateRecipientCount();
  });

  // Live Template Preview on selection
  $('#input-template').on('change', function() {
    const templateId = $(this).val();

    if (!templateId || templateId == "0") {
      $('#live-subject').text('(Belum memilih templat)');
      $('#live-preview-body').html(`
        <div class="text-center py-5 text-muted">
          <i class="fa-solid fa-envelope-open font-24 mb-2 text-secondary d-block"></i>
          <span>{{ __('email.broadcast_empty_preview') }}</span>
        </div>
      `);
      return;
    }

    $('#live-subject').text('Memuat...');
    $('#live-preview-body').html('<div class="text-center py-5 text-muted"><i class="fa fa-spinner fa-spin font-20 mb-2"></i> Memuat pratinjau templat...</div>');

    $.ajax({
      url: "{{ url('/admin/mailtemplate/preview') }}/" + templateId,
      type: "GET",
      dataType: "json",
      success: function(res) {
        if (res.status === 'success') {
          $('#live-subject').text(res.template_name);
          $('#live-preview-body').html(res.rendered_html);
        } else {
          $('#live-preview-body').html('<div class="text-danger p-3">Gagal memuat pratinjau templat.</div>');
        }
      },
      error: function() {
        $('#live-preview-body').html('<div class="text-danger p-3">Terjadi kesalahan saat memuat pratinjau.</div>');
      }
    });
  });

  // Submit Broadcast with SweetAlert confirmation
  $('#button-broadcast').on('click', function() {
    const templateId = $('#input-template').val();
    const customers  = $('#input-customer').val();

    if (!templateId || templateId == "0") {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: "{{ __('email.error_template') }}"
      });
      return;
    }

    if (!customers || customers.length === 0) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: "{{ __('email.error_customer') }}"
      });
      return;
    }

    const templateName = $('#input-template option:selected').text();
    const count = customers.length;

    Swal.fire({
      title: "{{ __('email.broadcast_confirm_title') }}",
      html: "{{ __('email.broadcast_confirm_desc') }} <strong>" + count + " pelanggan</strong> dengan templat <strong>" + escapeHtml(templateName) + "</strong>?",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: '<i class="fa-solid fa-paper-plane me-1"></i> Ya, Kirim Sekarang!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        sendBroadcast();
      }
    });
  });

  function sendBroadcast() {
    const button = $('#button-broadcast');
    const last = button.html();

    $.ajax({
      url: "{{ route('broadcast.submit') }}",
      type: "POST",
      data: $('#form-broadcast').serialize(),
      dataType: "json",
      beforeSend: function() {
        button.html(button.attr("data-loading-text"));
        button.prop('disabled', true);
      },
      complete: function() {
        button.html(last);
        button.prop('disabled', false);
      },
      success: function(res) {
        if (res.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Siaran Berhasil!',
            text: res.message,
            showConfirmButton: true
          }).then(() => {
            // Reset customer selection
            $('#input-customer option').prop('selected', false);
            $('#input-customer').selectpicker('refresh');
            updateRecipientCount();
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: res.message || 'Gagal mengirim siaran email.'
          });
        }
      },
      error: function(xhr) {
        const err = xhr.responseJSON?.message || 'Terjadi kesalahan sistem saat mengirim siaran.';
        Swal.fire({
          icon: 'error',
          title: 'Kesalahan',
          text: err
        });
      }
    });
  }

  function escapeHtml(text) {
    if (!text) return '';
    const map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
  }
});
</script>
@endpush
