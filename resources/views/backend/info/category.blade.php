@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .metric-stat-card {
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    border: 1px solid #e2e8f0;
  }
  .metric-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
    border-color: #cbd5e1;
  }
  .metric-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  {{-- Executive Page Heading --}}
  <div class="page-heading">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-3">
      <div>
        <h1 class="page-title mb-1 fw-bold text-dark font-22">
          <i class="fa-solid fa-tags text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          Manajemen Kategori Artikel &bull; Atur topik, taksonomi, dan struktur artikel blog website
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-home me-1"></i> {{ __('category.text_home') ?: 'Dasbor' }}
        </a>
        <a href="{{ route('posts') }}" class="btn btn-outline-info btn-sm">
          <i class="fa-solid fa-newspaper me-1"></i> {{ __('sidebar.text_post') }}
        </a>
        <button type="button" id="button-refresh" class="btn btn-outline-secondary btn-sm" data-bs-toggle="tooltip" title="{{ __('category.button_refresh') }}">
          <i class="fa-solid fa-rotate me-1"></i> {{ __('category.button_refresh') }}
        </button>
        <button type="button" id="button-add" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" title="{{ __('category.button_add') }}">
          <i class="fa fa-plus me-1"></i> {{ __('category.button_add') }}
        </button>
        <button type="button" id="button-delete" class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip" title="{{ __('category.button_delete_selected') }}">
          <i class="fa-solid fa-trash-can me-1"></i> {{ __('category.button_delete_selected') }}
        </button>
      </div>
    </div>

    {{-- Breadcrumb Navigation --}}
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body py-2 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            @foreach ($breadcrumbs as $breadcrumb)
              @if ($breadcrumb['href'] !== '' && $breadcrumb['href'] !== 'javascript:;')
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
    {{-- Metric Cards --}}
    <div class="row g-3 mb-4">
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #e0f2fe; color: #0284c7;">
              <i class="fa-solid fa-tags"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('category.metric_total') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-total">{{ $metrics['total'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('category.text_category_list') }}</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #dcfce7; color: #16a34a;">
              <i class="fa-solid fa-folder-tree"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('category.metric_active') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-active">{{ $metrics['active'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('category.metric_active') }}</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100 metric-stat-card">
          <div class="card-body p-3 d-flex align-items-center">
            <div class="metric-icon-box me-3" style="background: #fef3c7; color: #d97706;">
              <i class="fa-solid fa-folder-open"></i>
            </div>
            <div>
              <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">{{ __('category.metric_empty') }}</div>
              <h3 class="fw-bold mb-0 text-dark" id="metric-empty">{{ $metrics['empty'] ?? 0 }}</h3>
              <small class="text-muted" style="font-size: 11px;">{{ __('category.metric_empty') }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Main Table Container --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <div class="fw-bold text-dark d-flex align-items-center">
          <i class="fa-solid fa-list-check text-primary me-2"></i> {{ $subtitle }}
        </div>
        <div class="d-flex align-items-center" style="min-width: 260px;">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="text" name="search" id="input-search" placeholder="{{ __('category.text_search') }}" class="form-control form-control-sm" autocomplete="off"/>
          </div>
        </div>
      </div>

      <div class="card-body p-3 p-md-4" id="form-body">
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-hover w-100 align-middle mb-0" id="datatable">
            <thead class="table-light">
              <tr>
                <th style="width: 40px;" class="text-center">
                  <input type="checkbox" id="input-select-all" class="form-check-input select-all"/>
                </th>
                <th style="width: 60px;">{{ __('category.column_id') }}</th>
                <th>{{ __('category.column_name') }}</th>
                <th>{{ __('category.column_slug') }}</th>
                <th style="width: 130px;" class="text-center">{{ __('category.column_articles') }}</th>
                <th style="width: 150px;">{{ __('category.column_created') }}</th>
                <th style="width: 140px;" class="text-center">{{ __('category.column_action') }}</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Form Category -->
<div class="modal fade" id="modal-category" tabindex="-1" role="dialog" aria-labelledby="modalCategoryLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
      <div class="modal-header bg-light border-bottom py-3 px-4">
        <h5 class="modal-title font-weight-bold text-dark" id="modalCategoryLabel">
          <i class="fa-solid fa-tags text-primary me-2"></i> <span id="modal-title-text">{{ __('category.text_add') }}</span>
        </h5>
        <button type="button" class="btn-close close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-category">
        @csrf
        <input type="hidden" name="primary_key" id="category-primary-key" value="">
        <div class="modal-body p-4">
          <div class="form-group mb-3">
            <label for="category-title" class="form-label font-weight-bold text-dark">{{ __('category.label_category_name') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="category-title" name="post_category_title" placeholder="{{ __('category.placeholder_name') }}" required maxlength="100" autocomplete="off">
            <div class="invalid-feedback d-none" id="error-category-title"></div>
          </div>

          <div class="form-group mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label for="category-slug" class="form-label font-weight-bold text-dark mb-0">{{ __('category.label_slug') }}</label>
              <small class="text-muted"><span id="slug-mode-label">Auto-generated</span></small>
            </div>
            <input type="text" class="form-control font-monospace" id="category-slug" name="slug" placeholder="{{ __('category.placeholder_slug') }}" maxlength="120" autocomplete="off">
            <div class="form-text small text-muted mt-1">
              {{ __('category.help_slug') }}
            </div>
            <div class="mt-2 p-2 bg-light border rounded small">
              <span class="text-muted">Preview URL: </span>
              <a href="#" id="slug-preview-url" target="_blank" class="text-primary text-decoration-none">
                {{ url('/post/category') }}/<strong id="slug-preview-text">...</strong> <i class="fa fa-external-link-alt fa-xs"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light border-top py-2 px-4">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">{{ __('category.button_cancel') }}</button>
          <button type="submit" class="btn btn-primary" id="btn-save-category">
            <i class="fa fa-save me-1"></i> {{ __('category.button_save') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
  const token = $('meta[name="csrf-token"]').attr('content');
  let isEditing = false;
  let customSlugEdited = false;

  const dataTable = $('#datatable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('categories.datatables') }}",
      data: function (d) {
        d.search.value = $('#input-search').val();
      }
    },
    columns: [
      {
        data: 'primary_key',
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function (data) {
          return '<input type="checkbox" class="form-check-input select-item" value="' + data + '">';
        }
      },
      {
        data: 'post_category_id',
        name: 'post_category_id',
        className: 'text-center align-middle font-weight-bold text-muted'
      },
      {
        data: 'post_category_title',
        name: 'post_category_title',
        className: 'align-middle',
        render: function(data, type, row) {
          return '<div class="d-flex align-items-center">' +
                 '<i class="fa-solid fa-folder text-warning me-2" style="font-size: 16px;"></i>' +
                 '<span class="font-weight-bold">' + escapeHtml(data) + '</span>' +
                 '</div>';
        }
      },
      {
        data: 'slug',
        name: 'slug',
        className: 'align-middle',
        render: function(data, type, row) {
          if (!data) return '-';
          return '<a href="' + row.view_url + '" target="_blank" class="badge bg-light text-dark border text-decoration-none" title="{{ __('category.text_preview') }}">' +
                 '<i class="fa-solid fa-link me-1 text-primary"></i>' + escapeHtml(data) +
                 '</a>';
        }
      },
      {
        data: 'posts_count',
        name: 'posts_count',
        className: 'text-center align-middle',
        render: function(data) {
          const count = parseInt(data) || 0;
          if (count > 0) {
            return '<span class="badge bg-primary text-white font-weight-bold px-2 py-1">' +
                   '<i class="fa-solid fa-newspaper me-1"></i> ' + count + ' {{ __('category.articles_unit') }}' +
                   '</span>';
          }
          return '<span class="badge bg-secondary text-white px-2 py-1">0 {{ __('category.articles_unit') }}</span>';
        }
      },
      {
        data: 'created_at',
        name: 'created_at',
        className: 'align-middle small text-muted'
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center align-middle',
        render: function(data, type, row) {
          let buttons = '<div class="btn-group btn-group-sm" role="group">';
          buttons += '<button type="button" class="btn btn-outline-primary btn-edit" data-key="' + row.primary_key + '" title="{{ __('category.text_edit') }}">' +
                     '<i class="fa fa-pen"></i>' +
                     '</button>';
          if (row.can_delete) {
            buttons += '<button type="button" class="btn btn-outline-danger btn-delete" data-key="' + row.primary_key + '" data-name="' + escapeHtml(row.post_category_title) + '" title="{{ __('category.button_delete') }}">' +
                       '<i class="fa-solid fa-trash-can"></i>' +
                       '</button>';
          } else {
            buttons += '<button type="button" class="btn btn-outline-secondary disabled" disabled data-bs-toggle="tooltip" title="{{ __('category.cant_delete') }} (' + row.posts_count + ' {{ __('category.articles_unit') }})">' +
                       '<i class="fa-solid fa-lock"></i>' +
                       '</button>';
          }
          buttons += '</div>';
          return buttons;
        }
      }
    ],
    order: [[1, 'asc']],
    dom: 'rt<"row align-items-center mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7 d-flex justify-content-end"p>>',
    language: {
      emptyTable: "Belum ada kategori artikel yang tersedia.",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ kategori",
      infoEmpty: "Menampilkan 0 sampai 0 dari 0 kategori",
      infoFiltered: "(disaring dari _MAX_ total kategori)",
      paginate: {
        previous: '<i class="fa fa-angle-left"></i>',
        next: '<i class="fa fa-angle-right"></i>'
      }
    }
  });

  // Search input with debounce
  let searchTimer;
  $('#input-search').on('keyup', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
      dataTable.draw();
    }, 350);
  });

  // Select all checkbox
  $('#input-select-all').on('click', function() {
    $('.select-item').prop('checked', this.checked);
  });

  $(document).on('change', '.select-item', function() {
    if (!this.checked) {
      $('#input-select-all').prop('checked', false);
    } else {
      const allChecked = $('.select-item:checked').length === $('.select-item').length;
      $('#input-select-all').prop('checked', allChecked);
    }
  });

  // Refresh button
  $('#button-refresh').on('click', function() {
    const $btn = $(this);
    $btn.prop('disabled', true).find('i').addClass('fa-spin');
    reloadMetrics();
    dataTable.ajax.reload(function() {
      $btn.prop('disabled', false).find('i').removeClass('fa-spin');
    }, false);
  });

  // Live slug generation
  $('#category-title').on('input', function() {
    if (!customSlugEdited) {
      const title = $(this).val();
      const generatedSlug = stringToSlug(title);
      $('#category-slug').val(generatedSlug);
      updateSlugPreview(generatedSlug);
    }
  });

  $('#category-slug').on('input', function() {
    customSlugEdited = true;
    const currentSlug = stringToSlug($(this).val());
    updateSlugPreview(currentSlug);
    $('#slug-mode-label').text('Custom');
  });

  function updateSlugPreview(slug) {
    const displaySlug = slug || '...';
    $('#slug-preview-text').text(displaySlug);
    $('#slug-preview-url').attr('href', "{{ url('/post/category') }}/" + displaySlug);
  }

  function stringToSlug(str) {
    return str
      .toLowerCase()
      .replace(/[^\w\s-]/g, '')
      .replace(/[\s_-]+/g, '-')
      .replace(/^-+|-+$/g, '');
  }

  // Open Add Modal
  $('#button-add').on('click', function() {
    isEditing = false;
    customSlugEdited = false;
    $('#modal-title-text').text("{{ __('category.text_add') }}");
    $('#category-primary-key').val('');
    $('#category-title').val('').removeClass('is-invalid');
    $('#category-slug').val('');
    $('#error-category-title').addClass('d-none').text('');
    $('#slug-mode-label').text('Auto-generated');
    updateSlugPreview('');
    $('#modal-category').modal('show');
    setTimeout(() => $('#category-title').focus(), 400);
  });

  // Open Edit Modal
  $(document).on('click', '.btn-edit', function() {
    const key = $(this).data('key');
    const $btn = $(this);
    $btn.prop('disabled', true);

    $.ajax({
      url: "{{ route('categories.detail') }}",
      type: "POST",
      data: {
        _token: token,
        primary_key: key
      },
      dataType: "json",
      success: function(res) {
        $btn.prop('disabled', false);
        if (res.error) {
          Swal.fire({ icon: 'error', title: 'Oops...', text: res.error });
          return;
        }

        isEditing = true;
        customSlugEdited = true;
        $('#modal-title-text').text("{{ __('category.text_edit') }}");
        $('#category-primary-key').val(res.primary_key);
        $('#category-title').val(res.post_category_title).removeClass('is-invalid');
        $('#category-slug').val(res.slug);
        $('#error-category-title').addClass('d-none').text('');
        $('#slug-mode-label').text('Custom');
        updateSlugPreview(res.slug);
        $('#modal-category').modal('show');
        setTimeout(() => $('#category-title').focus(), 400);
      },
      error: function(xhr) {
        $btn.prop('disabled', false);
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat memuat data kategori.' });
      }
    });
  });

  // Submit Modal Form
  $('#form-category').on('submit', function(e) {
    e.preventDefault();

    const $btnSave = $('#btn-save-category');
    const originalText = $btnSave.html();
    $btnSave.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');
    $('#category-title').removeClass('is-invalid');
    $('#error-category-title').addClass('d-none').text('');

    $.ajax({
      url: "{{ route('categories.save') }}",
      type: "POST",
      data: $(this).serialize(),
      dataType: "json",
      success: function(res) {
        $btnSave.prop('disabled', false).html(originalText);

        if (res.error && res.error.post_category_title) {
          $('#category-title').addClass('is-invalid');
          $('#error-category-title').removeClass('d-none').text(res.error.post_category_title);
          return;
        }

        if (res.message) {
          $('#modal-category').modal('hide');
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: res.message,
            showConfirmButton: false,
            timer: 1800
          });
          dataTable.ajax.reload(null, false);
          if (res.metrics) {
            updateMetricsUI(res.metrics);
          } else {
            reloadMetrics();
          }
        }
      },
      error: function(xhr) {
        $btnSave.prop('disabled', false).html(originalText);
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menyimpan kategori. Periksa input Anda.' });
      }
    });
  });

  // Delete Single
  $(document).on('click', '.btn-delete', function() {
    const key = $(this).data('key');
    const name = $(this).data('name');

    Swal.fire({
      title: 'Hapus Kategori?',
      html: 'Apakah Anda yakin ingin menghapus kategori <strong>' + escapeHtml(name) + '</strong>?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteCategories([key]);
      }
    });
  });

  // Bulk Delete
  $('#button-delete').on('click', function() {
    const selected = [];
    $('.select-item:checked').each(function() {
      selected.push($(this).val());
    });

    if (selected.length === 0) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: "{{ __('category.select_min_one') }}"
      });
      return;
    }

    Swal.fire({
      title: 'Hapus Kategori Terpilih?',
      text: "{{ __('category.confirm_delete_selected') }} (" + selected.length + " kategori)",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus Semua!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result && (result.isConfirmed || result.value)) {
        deleteCategories(selected);
      }
    });
  });

  function deleteCategories(selectedKeys) {
    $.ajax({
      url: "{{ route('categories.delete') }}",
      type: "POST",
      data: {
        _token: token,
        selected: selectedKeys
      },
      dataType: "json",
      success: function(res) {
        if (res.warning) {
          Swal.fire({
            icon: 'warning',
            title: "{{ __('category.cant_delete') }}",
            html: res.warning
          });
          return;
        }

        if (res.message) {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: res.message,
            showConfirmButton: false,
            timer: 1800
          });
          $('#input-select-all').prop('checked', false);
          dataTable.ajax.reload(null, false);
          if (res.metrics) {
            updateMetricsUI(res.metrics);
          } else {
            reloadMetrics();
          }
        }
      },
      error: function(xhr) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menghapus kategori.' });
      }
    });
  }

  function reloadMetrics() {
    $.ajax({
      url: "{{ route('categories.metrics') }}",
      type: "GET",
      dataType: "json",
      success: function(res) {
        updateMetricsUI(res);
      }
    });
  }

  function updateMetricsUI(metrics) {
    if (metrics.total !== undefined) $('#metric-total').text(metrics.total);
    if (metrics.active !== undefined) $('#metric-active').text(metrics.active);
    if (metrics.empty !== undefined) $('#metric-empty').text(metrics.empty);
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
