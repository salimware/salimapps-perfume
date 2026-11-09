@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .hover-bg-light:hover {
    background-color: #f1f5f9;
  }
  .btn-xs {
    padding: 2px 6px;
    font-size: 11px;
    line-height: 1.4;
    border-radius: 4px;
  }
  .perm-module-card {
    transition: all 0.2s ease-in-out;
    border-color: #e2e8f0 !important;
  }
  .perm-module-card:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05) !important;
  }
  .perm-toggle-icon {
    transition: transform 0.2s ease;
  }
  .perm-toggle-icon.collapsed {
    transform: rotate(-90deg);
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  {{-- Header Bar --}}
  <div class="page-heading">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-3">
      <div>
        <h1 class="page-title mb-1 fw-bold text-dark font-22">
          <i class="fa-solid fa-shield-halved text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          {{ $subtitle }} &bull; Atur nama peran dan hak akses matriks modul untuk grup pengguna.
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <button type="button" id="button-back" class="btn btn-outline-secondary btn-sm" data-toggle="tooltip" title="{{ __('usergroup.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i>">
          <i class="fa fa-reply me-1"></i> {{ __('usergroup.text_group') }}
        </button>
        <button type="button" id="button-header-save" class="btn btn-primary btn-sm fw-bold shadow-sm">
          <i class="fa fa-save me-1"></i> {{ __('usergroup.button_save') }}
        </button>
      </div>
    </div>

    {{-- Breadcrumb Navigation --}}
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body py-2 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            @foreach ($breadcrumbs as $breadcrumb)
              @if ($breadcrumb['href'] !== '')
                <li class="breadcrumb-item">
                  <a href="{{ $breadcrumb['href'] }}" class="text-decoration-none">
                    <i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}
                  </a>
                </li>
              @else
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
                  {{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}
                </li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <form action="#" method="post" enctype="multipart/form-data" id="form-usergroup">
      @csrf
      <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

      <div class="row">
        {{-- KOLOM KIRI (8 col): Nama Grup & Matriks Hak Akses --}}
        <div class="col-lg-8 col-12 mb-3">

          {{-- 1. Kartu Identitas Grup --}}
          <div class="card border shadow-sm mb-4">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-users text-primary me-2"></i> {{ __('usergroup.entry_name') }}
              </h6>
            </div>
            <div class="card-body">
              <div class="form-group mb-0">
                <label class="control-label fw-bold font-14 mb-1" for="input-name">
                  {{ __('usergroup.entry_name') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group-icon">
                  <div class="input-icon">
                    <i class="fa-solid fa-id-card-clip font-16 text-muted"></i>
                  </div>
                  <input type="text" name="user_group_name" value="{{ $data['user_group_name'] }}" placeholder="contoh: Manajer Konten, Editor, Staf Marketing, Kasir" id="input-name" class="form-control" autocomplete="off" required/>
                </div>
                <small class="text-muted mt-1 d-block">Nama peran atau jabatan yang mewakili hak akses sekelompok pengguna.</small>
              </div>
            </div>
          </div>

          {{-- 2. Kartu Matriks Hak Akses --}}
          <div class="card border shadow-sm">
            <div class="card-header bg-light py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
              <div class="d-flex align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark">
                  <i class="fa-solid fa-key text-warning me-2"></i> {{ __('usergroup.entry_access') }} <span class="text-danger">*</span>
                </h6>
                <span class="badge bg-primary px-2 py-1 font-11" id="badge-permission-count">0 Terpilih</span>
              </div>
              <div class="d-flex align-items-center gap-1">
                <div class="btn-group btn-group-sm">
                  <button type="button" class="btn btn-outline-primary" id="btn-check-all" title="{{ __('usergroup.text_check_all') }}">
                    <i class="fa-solid fa-check-double me-1"></i> {{ __('usergroup.text_check_all') }}
                  </button>
                  <button type="button" class="btn btn-outline-secondary" id="btn-uncheck-all" title="{{ __('usergroup.text_uncheck_all') }}">
                    <i class="fa-solid fa-xmark me-1"></i> {{ __('usergroup.text_uncheck_all') }}
                  </button>
                </div>
                <div class="btn-group btn-group-sm ms-1">
                  <button type="button" class="btn btn-outline-dark" id="btn-expand-all" title="Buka Semua Modul">
                    <i class="fa-solid fa-angles-down"></i>
                  </button>
                  <button type="button" class="btn btn-outline-dark" id="btn-collapse-all" title="Tutup Semua Modul">
                    <i class="fa-solid fa-angles-up"></i>
                  </button>
                </div>
              </div>
            </div>

            <div class="card-body" id="input-permissions">
              {{-- Filter Search & Master Toggle --}}
              <div class="row align-items-center mb-3 g-2">
                <div class="col-md-7 col-12">
                  <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" id="input-filter-permissions" class="form-control" placeholder="Cari hak akses modul... (contoh: post, user, config)" autocomplete="off"/>
                    <button type="button" class="btn btn-outline-secondary" id="btn-clear-filter" title="Reset filter" style="display: none;">
                      <i class="fa-solid fa-times"></i>
                    </button>
                  </div>
                </div>
                <div class="col-md-5 col-12 text-md-end text-start">
                  <div class="form-check d-inline-block mb-0">
                    <input class="form-check-input" type="checkbox" id="input-permission-master" style="cursor: pointer;">
                    <label class="form-check-label fw-bold font-13 cursor-pointer" for="input-permission-master" style="cursor: pointer;">
                      <i class="fa-solid fa-layer-group text-primary me-1"></i> Centang Master Hak Akses
                    </label>
                  </div>
                </div>
              </div>

              {{-- Tree Root Container --}}
              <div class="permission-tree-container p-2 bg-light-subtle rounded border">
                @include('backend.users.partials.permission_tree', ['permissions' => $permissions])
              </div>
            </div>
          </div>

        </div>

        {{-- KOLOM KANAN (4 col): Aksi & Ringkasan Otoritas --}}
        <div class="col-lg-4 col-12 mb-3">

          {{-- Card Aksi Simpan --}}
          <div class="card border shadow-sm mb-3">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-sliders text-info me-2"></i> Aksi Penyimpanan
              </h6>
            </div>
            <div class="card-body">
              <div class="d-grid gap-2 mb-3">
                <button id="button-save" data-toggle="tooltip" title="{{ __('usergroup.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Menyimpan..." class="btn btn-primary fw-bold py-2 shadow-sm" type="button">
                  <i class="fa fa-save me-1"></i> {{ __('usergroup.button_save') }}
                </button>
                <button id="button-cancel" data-toggle="tooltip" title="{{ __('usergroup.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin me-1'></i> Memuat..." class="btn btn-outline-secondary" type="button">
                  <i class="fa fa-times me-1"></i> {{ __('usergroup.button_cancel') }}
                </button>
              </div>

              <div class="small text-muted p-2 rounded bg-light border">
                <i class="fa-solid fa-circle-info me-1 text-primary"></i>
                Setiap anggota pengguna yang terhubung dengan grup ini akan langsung mendapatkan hak akses sesuai konfigurasi yang tersimpan.
              </div>
            </div>
          </div>

          {{-- Card Ringkasan Grup --}}
          <div class="card border shadow-sm">
            <div class="card-header bg-light py-2">
              <h6 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-chart-pie text-purple me-2"></i> Ringkasan Hak Akses
              </h6>
            </div>
            <div class="card-body py-3">
              <div class="text-center mb-3">
                <div class="text-muted small text-uppercase fw-semibold mb-1">Nama Grup</div>
                <h5 class="fw-bold text-dark mb-2" id="display-group-name">{{ $data['user_group_name'] ?: 'Grup Pengguna Baru' }}</h5>
                <span class="badge bg-primary px-3 py-1 font-12 shadow-sm">
                  <i class="fa-solid fa-shield-halved me-1"></i> Otoritas Sistem
                </span>
              </div>

              <hr class="my-3">

              <div class="d-flex justify-content-between align-items-center mb-2 font-13">
                <span class="text-muted"><i class="fa-solid fa-cubes text-info me-2"></i> Total Modul:</span>
                <span class="fw-bold text-dark" id="display-total-modules">0</span>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-2 font-13">
                <span class="text-muted"><i class="fa-solid fa-check text-success me-2"></i> Izin Diberikan:</span>
                <span class="fw-bold text-success" id="display-granted-perms">0</span>
              </div>

              <div class="progress mt-3" style="height: 6px; background-color: #e2e8f0;">
                <div class="progress-bar bg-success" id="permission-progress-bar" role="progressbar" style="width: 0%;"></div>
              </div>
              <small class="text-muted text-center d-block mt-2 font-11" id="permission-progress-text">0% hak akses aktif</small>
            </div>
          </div>

        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  // Live sync group name to preview card
  $('#input-name').on('input', function() {
    const val = $(this).val().trim();
    $('#display-group-name').text(val || 'Grup Pengguna Baru');
  });

  // Calculate and update all counters & badges
  function updateCounters() {
    const totalAll = $('.perm-checkbox').length;
    const checkedAll = $('.perm-checkbox:checked').length;
    const totalModules = $('.permission-module-card').length;

    $('#badge-permission-count').text(checkedAll + ' / ' + totalAll + ' Terpilih');
    $('#display-total-modules').text(totalModules);
    $('#display-granted-perms').text(checkedAll + ' dari ' + totalAll);

    const percentage = totalAll > 0 ? Math.round((checkedAll / totalAll) * 100) : 0;
    $('#permission-progress-bar').css('width', percentage + '%');
    $('#permission-progress-text').text(percentage + '% hak akses aktif (' + checkedAll + ' item)');

    if (checkedAll === totalAll && totalAll > 0) {
      $('#input-permission-master').prop('checked', true);
    } else {
      $('#input-permission-master').prop('checked', false);
    }

    // Per-module sub-badge update
    $('.permission-module-card').each(function() {
      const $card = $(this);
      const subTotal = $card.find('.perm-collapse-body .perm-checkbox').length;
      const subChecked = $card.find('.perm-collapse-body .perm-checkbox:checked').length;
      $card.find('.perm-module-badge').text(subChecked + ' / ' + subTotal + ' Terpilih');

      if (subChecked > 0) {
        $card.find('.perm-module-badge').removeClass('bg-secondary').addClass('bg-success');
      } else {
        $card.find('.perm-module-badge').removeClass('bg-success').addClass('bg-secondary');
      }
    });
  }

  // Initial calculation on load
  updateCounters();

  // Check / Uncheck All Global buttons
  $('#btn-check-all').on('click', function() {
    $('.perm-checkbox').prop('checked', true);
    $('#input-permission-master').prop('checked', true);
    updateCounters();
  });

  $('#btn-uncheck-all').on('click', function() {
    $('.perm-checkbox').prop('checked', false);
    $('#input-permission-master').prop('checked', false);
    updateCounters();
  });

  // Master checkbox toggle
  $('#input-permission-master').on('change', function() {
    $('.perm-checkbox').prop('checked', $(this).is(':checked'));
    updateCounters();
  });

  // Per-Module Quick Buttons
  $(document).on('click', '.btn-module-check', function() {
    const $card = $(this).closest('.permission-module-card');
    $card.find('.perm-checkbox').prop('checked', true);
    updateCounters();
  });

  $(document).on('click', '.btn-module-uncheck', function() {
    const $card = $(this).closest('.permission-module-card');
    $card.find('.perm-checkbox').prop('checked', false);
    updateCounters();
  });

  // Per-Branch Quick Buttons
  $(document).on('click', '.btn-branch-check', function() {
    const $li = $(this).closest('li');
    $li.find('.perm-checkbox').prop('checked', true);
    // Also ensure parent chain is checked
    $li.parents('li, .permission-module-card').each(function() {
      $(this).find('> .card-header .perm-checkbox, > div .perm-checkbox').prop('checked', true);
    });
    updateCounters();
  });

  $(document).on('click', '.btn-branch-uncheck', function() {
    const $li = $(this).closest('li');
    $li.find('.perm-checkbox').prop('checked', false);
    updateCounters();
  });

  // Parent-child auto-check logic
  $(document).on('change', '.perm-checkbox', function() {
    const isChecked = $(this).is(':checked');

    // If module header checkbox is toggled, toggle all its children
    if ($(this).hasClass('perm-parent-checkbox')) {
      $(this).closest('.permission-module-card').find('.perm-collapse-body .perm-checkbox').prop('checked', isChecked);
    } else {
      // Toggle nested children under this list item
      $(this).closest('li').find('.perm-checkbox').prop('checked', isChecked);
      // If checking child, ensure parent chain is checked
      if (isChecked) {
        $(this).parents('li').each(function() {
          $(this).children('.d-flex').find('.perm-checkbox').prop('checked', true);
        });
        // Check top module checkbox as well
        $(this).closest('.permission-module-card').find('.perm-parent-checkbox').prop('checked', true);
      }
    }

    updateCounters();
  });

  // Toggle Collapse on single module
  $(document).on('click', '.btn-toggle-collapse', function() {
    const $card = $(this).closest('.permission-module-card');
    const $body = $card.find('.perm-collapse-body');
    const $icon = $(this).find('i');

    $body.slideToggle(200, function() {
      if ($body.is(':visible')) {
        $icon.removeClass('fa-chevron-right').addClass('fa-chevron-down');
      } else {
        $icon.removeClass('fa-chevron-down').addClass('fa-chevron-right');
      }
    });
  });

  // Global Expand / Collapse All
  $('#btn-expand-all').on('click', function() {
    $('.perm-collapse-body').slideDown(200);
    $('.btn-toggle-collapse i').removeClass('fa-chevron-right').addClass('fa-chevron-down');
  });

  $('#btn-collapse-all').on('click', function() {
    $('.perm-collapse-body').slideUp(200);
    $('.btn-toggle-collapse i').removeClass('fa-chevron-down').addClass('fa-chevron-right');
  });

  // Filter Search
  $('#input-filter-permissions').on('keyup', function() {
    const query = $(this).val().toLowerCase().trim();

    if (query === '') {
      $('#btn-clear-filter').hide();
      $('.permission-module-card').show();
      $('.perm-tree-item').show();
      return;
    }

    $('#btn-clear-filter').show();

    $('.permission-module-card').each(function() {
      const $card = $(this);
      const cardModule = $card.data('module') || '';
      let hasMatch = cardModule.includes(query);

      $card.find('.perm-tree-item').each(function() {
        const itemText = ($(this).data('perm-name') || $(this).text()).toLowerCase();
        if (itemText.includes(query)) {
          $(this).show();
          hasMatch = true;
        } else {
          $(this).hide();
        }
      });

      if (hasMatch) {
        $card.show();
        $card.find('.perm-collapse-body').show();
        $card.find('.btn-toggle-collapse i').removeClass('fa-chevron-right').addClass('fa-chevron-down');
      } else {
        $card.hide();
      }
    });
  });

  $('#btn-clear-filter').on('click', function() {
    $('#input-filter-permissions').val('').trigger('keyup');
  });

  // Header quick save button sync
  $('#button-header-save').on('click', function() {
    $('#button-save').trigger('click');
  });
});

// In-place AJAX Save
$('#button-save').on('click', function() {
  var button = $(this);
  var headerBtn = $('#button-header-save');
  var last = button.html();
  var lastHeader = headerBtn.html();

  $.ajax({
    url: '{{ route("usergroup.save") }}',
    type: 'post',
    data: $('#form-usergroup').serialize(),
    dataType: 'json',
    beforeSend: function() {
      button.html(button.attr("data-loading-text"));
      button.prop('disabled', true);
      headerBtn.prop('disabled', true);
    },
    complete: function() {
      button.html(last);
      button.prop('disabled', false);
      headerBtn.prop('disabled', false);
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

        $('.page-title').html('<i class="fa-solid fa-shield-halved text-primary me-2"></i> {{ __("usergroup.text_edit") }}');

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
