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
            @if ($breadcrumb['href'] !== '' && $breadcrumb['href'] !== 'javascript:;')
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
    <!-- Metric Cards -->
    <div class="row mb-3">
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-primary color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('category.metric_total') }}</div>
            <i class="fa-solid fa-tags widget-stat-icon"></i>
            <div><small>{{ __('category.text_category_list') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-success color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-active">{{ $metrics['active'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('category.metric_active') }}</div>
            <i class="fa-solid fa-folder-tree widget-stat-icon"></i>
            <div><small>{{ __('category.metric_active') }}</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
        <div class="ibox bg-warning color-white widget-stat mb-0">
          <div class="ibox-body">
            <h2 class="m-b-5 font-strong" id="metric-empty">{{ $metrics['empty'] ?? 0 }}</h2>
            <div class="m-b-5">{{ __('category.metric_empty') }}</div>
            <i class="fa-solid fa-folder-open widget-stat-icon"></i>
            <div><small>{{ __('category.metric_empty') }}</small></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Table Container -->
    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ml-auto d-flex align-items-center" style="gap: 8px;">
              <button type="button" id="button-refresh" class="btn btn-secondary btn-sm" data-toggle="tooltip" title="{{ __('category.button_refresh') }}">
                <i class="fa-solid fa-rotate"></i> {{ __('category.button_refresh') }}
              </button>
              <button type="button" id="button-add" class="btn btn-success btn-sm" data-toggle="tooltip" title="{{ __('category.button_add') }}">
                <i class="fa fa-plus"></i> {{ __('category.button_add') }}
              </button>
              <button type="button" id="button-delete" class="btn btn-danger btn-sm" data-toggle="tooltip" title="{{ __('category.button_delete_selected') }}">
                <i class="fa-solid fa-trash-can"></i> {{ __('category.button_delete_selected') }}
              </button>
            </div>
          </div>

          <div class="ibox-body" id="form-body">
            <div class="table-responsive">
              <div style="display: flex; justify-content: space-between; margin-bottom: 12px;" class="container-fluid px-0">
                <div class="col-sm-6 col-12">
                  <a href="{{ route('posts') }}" class="btn btn-outline-info btn-sm">
                    <i class="fa-solid fa-newspaper me-1"></i> {{ __('sidebar.text_post') }}
                  </a>
                </div>
                <div class="col-sm-6 col-12 text-end">
                  <div class="form-group mb-0 d-inline-block" style="min-width: 260px;">
                    <div class="input-group-icon">
                      <div class="input-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                      </div>
                      <input type="text" name="search" id="input-search" placeholder="{{ __('category.text_search') }}" class="form-control form-control-sm"/>
                    </div>
                  </div>
                </div>
              </div>

              <table class="table table-striped table-bordered table-hover w-100" id="datatable">
                <thead>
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
  </div>
</div>

<!-- Modal Form Category -->
<div class="modal fade" id="modal-category" tabindex="-1" role="dialog" aria-labelledby="modalCategoryLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title font-weight-bold" id="modalCategoryLabel">
          <i class="fa-solid fa-tags text-primary me-2"></i> <span id="modal-title-text">{{ __('category.text_add') }}</span>
        </h5>
        <button type="button" class="btn-close close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="d-none">&times;</span>
        </button>
      </div>
      <form id="form-category">
        @csrf
        <input type="hidden" name="primary_key" id="category-primary-key" value="">
        <div class="modal-body">
          <div class="form-group mb-3">
            <label for="category-title" class="font-weight-bold">{{ __('category.label_category_name') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="category-title" name="post_category_title" placeholder="{{ __('category.placeholder_name') }}" required maxlength="100">
            <div class="invalid-feedback d-none" id="error-category-title"></div>
          </div>

          <div class="form-group mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label for="category-slug" class="font-weight-bold mb-0">{{ __('category.label_slug') }}</label>
              <small class="text-muted"><span id="slug-mode-label">Auto-generated</span></small>
            </div>
            <input type="text" class="form-control font-monospace" id="category-slug" name="slug" placeholder="{{ __('category.placeholder_slug') }}" maxlength="120">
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
        <div class="modal-footer bg-light">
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
            buttons += '<button type="button" class="btn btn-outline-secondary disabled" disabled data-toggle="tooltip" title="{{ __('category.cant_delete') }} (' + row.posts_count + ' {{ __('category.articles_unit') }})">' +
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

