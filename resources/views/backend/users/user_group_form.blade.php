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
              <button type="button" id="button-back" data-toggle="tooltip" title="{{ __('usergroup.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i>" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-reply me-1"></i> {{ __('usergroup.text_group') }}
              </button>
            </div>
          </div>

          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-usergroup">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <div class="row">
                {{-- KOLOM KIRI (7-8 col): Nama Grup & Tree Permissions --}}
                <div class="col-lg-8 col-12 mb-3">
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-shield-halved text-primary me-2"></i> {{ __('usergroup.entry_name') }}
                      </h6>
                    </div>
                    <div class="card-body">
                      <div class="form-group mb-0">
                        <label class="control-label fw-bold font-14 mb-1" for="input-name">
                          {{ __('usergroup.entry_name') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group-icon">
                          <div class="input-icon">
                            <i class="fa-solid fa-users font-16 text-muted"></i>
                          </div>
                          <input type="text" name="user_group_name" value="{{ $data['user_group_name'] }}" placeholder="contoh: Manajer Konten, Editor, Staf Gudang" id="input-name" class="form-control" autocomplete="off" required/>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="card border shadow-sm">
                    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-key text-warning me-2"></i> {{ __('usergroup.entry_access') }} <span class="text-danger">*</span>
                      </h6>
                      <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-primary" id="btn-check-all">
                          <i class="fa-solid fa-check-double me-1"></i> {{ __('usergroup.text_check_all') }}
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btn-uncheck-all">
                          <i class="fa-solid fa-xmark me-1"></i> {{ __('usergroup.text_uncheck_all') }}
                        </button>
                      </div>
                    </div>
                    <div class="card-body" id="input-permissions">
                      <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="input-permission-master">
                        <label class="form-check-label fw-bold" for="input-permission-master">
                          <i class="fa-solid fa-layer-group text-primary me-1"></i> {{ __('usergroup.entry_list') }}
                        </label>
                      </div>
                      <div class="permission-tree-container p-2 bg-light rounded border">
                        @include('backend.users.partials.permission_tree', ['permissions' => $permissions])
                      </div>
                    </div>
                  </div>
                </div>

                {{-- KOLOM KANAN (4-5 col): Aksi & Ringkasan --}}
                <div class="col-lg-4 col-12 mb-3">
                  <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light py-2">
                      <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-sliders text-info me-2"></i> Aksi
                      </h6>
                    </div>
                    <div class="card-body">
                      <div class="d-grid gap-2 mb-3">
                        <button id="button-save" data-toggle="tooltip" title="{{ __('usergroup.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Menyimpan..." class="btn btn-primary fw-bold py-2" type="button">
                          <i class="fa fa-save me-1"></i> {{ __('usergroup.button_save') }}
                        </button>
                        <button id="button-cancel" data-toggle="tooltip" title="{{ __('usergroup.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Memuat..." class="btn btn-outline-secondary" type="button">
                          <i class="fa fa-times me-1"></i> {{ __('usergroup.button_cancel') }}
                        </button>
                      </div>

                      <hr class="my-3">

                      <div class="small text-muted">
                        <i class="fa-solid fa-circle-info me-1 text-primary"></i>
                        Hak akses menentukan modul menu apa saja yang dapat dilihat dan dioperasikan oleh setiap pengguna yang tergabung dalam grup ini.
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
  // Check / Uncheck All buttons
  $('#btn-check-all').on('click', function() {
    $('.perm-checkbox').prop('checked', true);
    $('#input-permission-master').prop('checked', true);
  });

  $('#btn-uncheck-all').on('click', function() {
    $('.perm-checkbox').prop('checked', false);
    $('#input-permission-master').prop('checked', false);
  });

  // Master checkbox toggle
  $('#input-permission-master').on('change', function() {
    $('.perm-checkbox').prop('checked', $(this).is(':checked'));
  });

  // Parent-child auto-check logic
  $(document).on('change', '.perm-checkbox', function() {
    const isChecked = $(this).is(':checked');
    // Check/uncheck children automatically
    $(this).closest('li').find('.perm-checkbox').prop('checked', isChecked);
    // If checking child, ensure parent is also checked
    if (isChecked) {
      $(this).parents('li').each(function() {
        $(this).children('.form-check').find('.perm-checkbox').prop('checked', true);
      });
    }
  });
});

// In-place AJAX Save
$('#button-save').on('click', function() {
  var button = $(this);
  var last = button.html();

  $.ajax({
    url: '{{ route("usergroup.save") }}',
    type: 'post',
    data: $('#form-usergroup').serialize(),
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
          $('#form-usergroup').prepend(`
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
        $('#form-usergroup').removeClass('has-error');
      } else {
        // Success in-place update
        if (json['primary_key']) {
          $('input[name="primary_key"]').val(json['primary_key']);
          var newUrl = "{{ route('usergroup.edit') }}?primary_key=" + encodeURIComponent(json['primary_key']);
          window.history.replaceState({ path: newUrl }, '', newUrl);
        }

        $('.ibox-title').text("{{ __('usergroup.text_edit') }}");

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
      $('#form-usergroup').prepend(`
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
    location = "{{ route('usergroup') }}";
    button.html(last);
    button.prop('disabled', false);
  }, 200);
});
</script>
@endpush
