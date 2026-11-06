<style type="text/css">
  /* File Manager Modern Theme */
  .fm-card-item {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
  }
  .fm-card-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    border-color: #cbd5e1;
  }
  .fm-card-item.selected {
    border-color: #1572e8;
    background-color: #f0f7ff;
    box-shadow: 0 0 0 2px rgba(21, 114, 232, 0.2);
  }
  .fm-checkbox-wrap {
    position: absolute;
    top: 8px;
    left: 8px;
    z-index: 10;
  }
  .fm-checkbox-wrap .form-check-input {
    width: 18px;
    height: 18px;
    cursor: pointer;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
  }
  .fm-badge-ext {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 9;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 3px 6px;
    border-radius: 6px;
    background: rgba(15, 23, 42, 0.75);
    color: #ffffff;
    backdrop-filter: blur(4px);
  }
  .fm-folder-icon-wrap {
    height: 118px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(180deg, #fefce8 0%, #fffbeb 100%);
    cursor: pointer;
    transition: background 0.2s ease;
  }
  .fm-folder-icon-wrap:hover {
    background: linear-gradient(180deg, #fef08a 0%, #fde047 100%);
  }
  .fm-folder-svg {
    font-size: 54px;
    color: #f59e0b;
    filter: drop-shadow(0 4px 6px rgba(245, 158, 11, 0.25));
    transition: transform 0.2s ease;
  }
  .fm-card-item:hover .fm-folder-svg {
    transform: scale(1.08);
  }
  .fm-thumb-wrap {
    height: 125px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8fafc;
    background-image: 
      linear-gradient(45deg, #f1f5f9 25%, transparent 25%), 
      linear-gradient(-45deg, #f1f5f9 25%, transparent 25%), 
      linear-gradient(45deg, transparent 75%, #f1f5f9 75%), 
      linear-gradient(-45deg, transparent 75%, #f1f5f9 75%);
    background-size: 16px 16px;
    background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
    overflow: hidden;
    cursor: pointer;
  }
  .fm-thumb-wrap img {
    max-height: 115px;
    max-width: 92%;
    object-fit: contain;
    transition: transform 0.25s ease;
  }
  .fm-card-item:hover .fm-thumb-wrap img {
    transform: scale(1.06);
  }
  .fm-card-details {
    padding: 8px 10px;
    background: #ffffff;
    border-top: 1px solid #f1f5f9;
  }
  .fm-card-title {
    font-size: 12px;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .fm-card-meta {
    font-size: 11px;
    color: #64748b;
  }
  .fm-hover-actions {
    position: absolute;
    bottom: 38px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 6px;
    opacity: 0;
    transform: translateY(6px);
    transition: all 0.2s ease;
    z-index: 10;
  }
  .fm-card-item:hover .fm-hover-actions {
    opacity: 1;
    transform: translateY(0);
  }
  /* Drag and drop overlay */
  .fm-drag-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(239, 246, 255, 0.94);
    border: 3px dashed #3b82f6;
    border-radius: 12px;
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    pointer-events: none;
  }
  .fm-drag-overlay.active {
    display: flex;
  }
  /* Breadcrumbs */
  .fm-breadcrumb-bar {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 14px;
  }
  .fm-breadcrumb-item {
    font-size: 13px;
    display: inline-flex;
    align-items: center;
  }
  .popover {
    z-index: 1070 !important;
  }
</style>

<div id="filemanager" class="modal-dialog modal-xl modal-dialog-centered" tabindex="-1" aria-labelledby="fileManagerModalLabel" aria-hidden="true">
  <div class="modal-content shadow border-0 rounded-4 overflow-hidden">
    {{-- Header --}}
    <div class="modal-header bg-white border-bottom py-3 px-4">
      <div class="d-flex align-items-center">
        <div class="rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #e0f2fe; color: #0284c7;">
          <i class="fa-solid fa-folder-tree font-18"></i>
        </div>
        <div>
          <h5 class="modal-title fw-bold mb-0 text-dark">{{ $title }}</h5>
          <div class="text-muted small">Pilih, kelola, atau unggah media visual website</div>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    {{-- Body Panel --}}
    <div class="modal-body p-3 p-md-4 position-relative" id="body-panel">
      {{-- Drag & Drop Overlay --}}
      <div class="fm-drag-overlay" id="fm-drag-overlay">
        <i class="fa-solid fa-cloud-arrow-up text-primary mb-2" style="font-size: 48px;"></i>
        <h5 class="fw-bold text-dark mb-1">Lepaskan berkas di sini</h5>
        <div class="text-muted small">Berkas gambar akan diunggah otomatis ke direktori aktif</div>
      </div>

      {{-- Dynamic Alerts Container --}}
      <div id="fm-alert-area"></div>

      {{-- Breadcrumb Navigation Bar --}}
      <div class="fm-breadcrumb-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <nav aria-label="fm-breadcrumb" class="d-flex align-items-center flex-grow-1 overflow-auto py-1">
          <ol class="breadcrumb mb-0 flex-nowrap small">
            @if (!empty($data['breadcrumbs']))
              @foreach ($data['breadcrumbs'] as $bc)
                @if ($bc['active'])
                  <li class="breadcrumb-item active fw-bold text-dark d-flex align-items-center" aria-current="page">
                    <i class="fa-solid fa-folder-open text-warning me-1"></i> {{ $bc['name'] }}
                  </li>
                @else
                  <li class="breadcrumb-item d-flex align-items-center">
                    <a href="{{ $bc['href'] }}" class="directory breadcrumb-dir text-decoration-none text-primary">
                      @if ($loop->first)
                        <i class="fa-solid fa-house text-muted me-1"></i>
                      @endif
                      {{ $bc['name'] }}
                    </a>
                  </li>
                @endif
              @endforeach
            @else
              <li class="breadcrumb-item active fw-bold text-dark d-flex align-items-center">
                <i class="fa-solid fa-folder-open text-warning me-1"></i> Root
              </li>
            @endif
          </ol>
        </nav>
        <div class="d-flex align-items-center gap-1 text-muted small flex-shrink-0">
          <span class="badge bg-white text-secondary border px-2 py-1">
            <i class="fa-solid fa-database me-1 text-primary"></i> {{ $data['total_items'] ?? count($data['images']) }} item
          </span>
        </div>
      </div>

      {{-- Action Toolbar --}}
      <div class="row g-2 align-items-center mb-3">
        {{-- Left Buttons --}}
        <div class="col-12 col-lg-7 d-flex flex-wrap align-items-center gap-1">
          <div class="btn-group me-1" role="group">
            <a href="{{ $data['parent'] }}" data-bs-toggle="tooltip" title="Naik satu tingkat (Parent Directory)" id="button-parent" class="btn btn-outline-secondary btn-sm">
              <i class="fa-solid fa-arrow-turn-up me-1"></i> Naik
            </a>
            <a href="{{ $data['refresh'] }}" data-bs-toggle="tooltip" title="Segarkan direktori" id="button-refresh" class="btn btn-outline-secondary btn-sm">
              <i class="fa-solid fa-arrows-rotate"></i>
            </a>
          </div>

          <button type="button" data-bs-toggle="tooltip" title="Unggah berkas gambar (Maks 5MB, format JPEG/PNG/WebP/GIF/SVG)" id="button-upload" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Unggah
          </button>

          <button type="button" data-bs-toggle="tooltip" title="Buat folder baru di direktori ini" id="button-folder" class="btn btn-outline-primary btn-sm">
            <i class="fa-solid fa-folder-plus me-1"></i> Buat Folder
          </button>

          <button type="button" data-bs-toggle="tooltip" title="Hapus berkas atau folder yang dipilih" id="button-delete" class="btn btn-outline-danger btn-sm">
            <i class="fa-solid fa-trash-can me-1"></i> Hapus
          </button>

          <div class="form-check ms-2 mb-0 d-flex align-items-center">
            <input class="form-check-input" type="checkbox" id="check-all-items" title="Pilih Semua Berkas & Folder">
            <label class="form-check-label small ms-1 text-muted user-select-none" for="check-all-items">Semua</label>
          </div>
        </div>

        {{-- Right Controls: View Switch & Search --}}
        <div class="col-12 col-lg-5 d-flex align-items-center gap-2">
          <div class="btn-group" role="group" aria-label="Mode Tampilan">
            <button type="button" class="btn btn-outline-secondary btn-sm active" id="btn-view-grid" title="Tampilan Grid">
              <i class="fa-solid fa-grip"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-view-list" title="Tampilan Tabel / List">
              <i class="fa-solid fa-list-ul"></i>
            </button>
          </div>

          <div class="input-group input-group-sm flex-grow-1">
            <input type="text" name="search" value="{{ $data['filter_name'] }}" placeholder="Cari berkas..." class="form-control" autocomplete="off">
            @if (!empty($data['filter_name']))
              <button type="button" class="btn btn-outline-secondary" id="button-clear-search" title="Bersihkan Pencarian">
                <i class="fa-solid fa-xmark"></i>
              </button>
            @endif
            <button type="button" data-bs-toggle="tooltip" title="Cari" id="button-search" class="btn btn-primary">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
          </div>
        </div>
      </div>

      {{-- Items Container --}}
      @if (empty($data['images']))
        {{-- Empty State --}}
        <div class="text-center py-5 my-4 border rounded-3 bg-light">
          <div class="mb-3">
            <i class="fa-solid fa-folder-open text-muted" style="font-size: 52px; opacity: 0.5;"></i>
          </div>
          <h6 class="fw-bold text-dark mb-1">
            @if (!empty($data['filter_name']))
              Tidak ditemukan berkas dengan kata kunci "{{ $data['filter_name'] }}"
            @else
              Direktori ini masih kosong
            @endif
          </h6>
          <p class="text-muted small mb-3">Unggah gambar baru atau buat sub-folder untuk mengorganisir aset Anda.</p>
          <div class="d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-primary btn-sm" onclick="$('#button-upload').trigger('click');">
              <i class="fa-solid fa-cloud-arrow-up me-1"></i> Unggah Gambar
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="$('#button-folder').trigger('click');">
              <i class="fa-solid fa-folder-plus me-1"></i> Buat Folder
            </button>
          </div>
        </div>
      @else
        {{-- Grid View --}}
        <div id="fm-grid-view">
          <div class="row g-3">
            @foreach ($data['images'] as $image)
              <div class="col-6 col-sm-4 col-md-3 col-xl-2 filemanager-card">
                <div class="fm-card-item h-100">
                  {{-- Checkbox --}}
                  <div class="fm-checkbox-wrap">
                    <input type="checkbox" name="path[]" value="{{ $image['path'] }}" class="form-check-input" />
                  </div>

                  @if ($image['type'] == 'directory')
                    {{-- Badge Folder --}}
                    <span class="fm-badge-ext bg-warning text-dark"><i class="fa-solid fa-folder me-1"></i> DIR</span>

                    {{-- Folder Icon Area --}}
                    <a href="{{ $image['href'] }}" class="directory d-block text-decoration-none">
                      <div class="fm-folder-icon-wrap">
                        <i class="fa-solid fa-folder fm-folder-svg"></i>
                      </div>
                    </a>

                    {{-- Folder Details --}}
                    <div class="fm-card-details">
                      <div class="fm-card-title" title="{{ $image['raw_name'] ?? $image['name'] }}">
                        <a href="{{ $image['href'] }}" class="directory text-dark text-decoration-none">
                          {{ $image['raw_name'] ?? $image['name'] }}
                        </a>
                      </div>
                      <div class="fm-card-meta">Folder Direktori</div>
                    </div>
                  @else
                    {{-- Image Badge Extension --}}
                    <span class="fm-badge-ext">{{ $image['ext'] ?: 'IMG' }}</span>

                    {{-- Image Thumbnail Area --}}
                    <a href="{{ $image['href'] }}" class="thumbnail d-block text-decoration-none" data-raw-name="{{ $image['raw_name'] ?? $image['name'] }}" data-size="{{ $image['size'] ?? '-' }}" data-date="{{ $image['date'] ?? '-' }}" data-dimensions="{{ $image['dimensions'] ?? '' }}">
                      <div class="fm-thumb-wrap">
                        <img src="{{ $image['thumb'] }}" alt="{{ $image['name'] }}" title="{{ $image['name'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ \Illuminate\Support\Facades\Storage::url('uploads/images/no-image.png') }}';" />
                      </div>
                    </a>

                    {{-- Quick Action Hover Buttons --}}
                    <div class="fm-hover-actions">
                      <button type="button" class="btn btn-sm btn-light shadow-sm btn-quick-preview" data-src="{{ $image['href'] }}" data-name="{{ $image['raw_name'] ?? $image['name'] }}" data-size="{{ $image['size'] ?? '-' }}" data-dimensions="{{ $image['dimensions'] ?? '' }}" title="Pratinjau Detail">
                        <i class="fa-solid fa-eye text-primary"></i>
                      </button>
                      <button type="button" class="btn btn-sm btn-light shadow-sm btn-copy-url" data-url="{{ $image['href'] }}" title="Salin URL Gambar">
                        <i class="fa-solid fa-copy text-secondary"></i>
                      </button>
                    </div>

                    {{-- Image Details --}}
                    <div class="fm-card-details">
                      <div class="fm-card-title" title="{{ $image['raw_name'] ?? $image['name'] }}">
                        {{ $image['raw_name'] ?? $image['name'] }}
                      </div>
                      <div class="fm-card-meta d-flex justify-content-between align-items-center">
                        <span>{{ $image['size'] ?? '-' }}</span>
                        @if (!empty($image['dimensions']))
                          <span class="text-truncate" style="max-width: 65px;" title="{{ $image['dimensions'] }}">{{ $image['dimensions'] }}</span>
                        @endif
                      </div>
                    </div>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>

        {{-- List View (Table) --}}
        <div id="fm-list-view" style="display: none;">
          <div class="table-responsive bg-white rounded-3 border">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width: 36px;" class="text-center">#</th>
                  <th style="width: 48px;"></th>
                  <th>Nama Berkas / Folder</th>
                  <th style="width: 100px;">Tipe</th>
                  <th style="width: 100px;">Ukuran</th>
                  <th style="width: 110px;">Dimensi</th>
                  <th style="width: 140px;">Dimodifikasi</th>
                  <th style="width: 90px;" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($data['images'] as $image)
                  <tr class="fm-list-row">
                    <td class="text-center">
                      <input type="checkbox" name="path_list_sync[]" value="{{ $image['path'] }}" class="form-check-input list-sync-checkbox" />
                    </td>
                    <td>
                      @if ($image['type'] == 'directory')
                        <i class="fa-solid fa-folder text-warning font-22"></i>
                      @else
                        <img src="{{ $image['thumb'] }}" alt="" class="rounded border" style="width: 36px; height: 36px; object-fit: cover;" onerror="this.onerror=null;this.src='{{ \Illuminate\Support\Facades\Storage::url('uploads/images/no-image.png') }}';" />
                      @endif
                    </td>
                    <td>
                      @if ($image['type'] == 'directory')
                        <a href="{{ $image['href'] }}" class="directory fw-semibold text-dark text-decoration-none">
                          {{ $image['raw_name'] ?? $image['name'] }}
                        </a>
                      @else
                        <a href="{{ $image['href'] }}" class="thumbnail fw-semibold text-dark text-decoration-none" data-raw-name="{{ $image['raw_name'] ?? $image['name'] }}" data-size="{{ $image['size'] ?? '-' }}" data-date="{{ $image['date'] ?? '-' }}" data-dimensions="{{ $image['dimensions'] ?? '' }}">
                          {{ $image['raw_name'] ?? $image['name'] }}
                        </a>
                      @endif
                    </td>
                    <td>
                      @if ($image['type'] == 'directory')
                        <span class="badge bg-warning text-dark">Folder</span>
                      @else
                        <span class="badge bg-secondary text-uppercase">{{ $image['ext'] ?: 'IMG' }}</span>
                      @endif
                    </td>
                    <td class="small text-muted">{{ $image['size'] ?? '-' }}</td>
                    <td class="small text-muted">{{ $image['dimensions'] ?? '-' }}</td>
                    <td class="small text-muted">{{ $image['date'] ?? '-' }}</td>
                    <td class="text-center">
                      @if ($image['type'] == 'directory')
                        <a href="{{ $image['href'] }}" class="directory btn btn-sm btn-outline-primary py-0 px-2" title="Buka Folder">
                          <i class="fa-solid fa-folder-open"></i>
                        </a>
                      @else
                        <div class="btn-group btn-group-sm">
                          <button type="button" class="btn btn-outline-primary py-0 px-2 btn-quick-preview" data-src="{{ $image['href'] }}" data-name="{{ $image['raw_name'] ?? $image['name'] }}" data-size="{{ $image['size'] ?? '-' }}" data-dimensions="{{ $image['dimensions'] ?? '' }}" title="Pratinjau">
                            <i class="fa-solid fa-eye"></i>
                          </button>
                          <button type="button" class="btn btn-outline-secondary py-0 px-2 btn-copy-url" data-url="{{ $image['href'] }}" title="Salin URL">
                            <i class="fa-solid fa-copy"></i>
                          </button>
                        </div>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif
    </div>

    {{-- Footer --}}
    <div class="modal-footer bg-light border-top py-2 px-4 d-flex flex-wrap justify-content-between align-items-center">
      <div class="small text-muted">
        @if (!empty($data['images']))
          Menampilkan {{ count($data['images']) }} berkas/folder
        @endif
      </div>
      <div>
        {!! $data['pagination'] !!}
      </div>
    </div>
  </div>
</div>

{{-- Standalone / Quick Image Preview Lightbox Modal --}}
<div class="modal fade" id="modal-fm-preview" tabindex="-1" aria-labelledby="modalFmPreviewLabel" aria-hidden="true" style="z-index: 1090;">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
      <div class="modal-header border-bottom py-3 px-4 bg-light">
        <h6 class="modal-title fw-bold text-dark mb-0" id="fm-preview-title">Pratinjau Gambar</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4 text-center bg-dark bg-opacity-10">
        <div class="mb-3 d-flex align-items-center justify-content-center" style="min-height: 240px; max-height: 480px; overflow: hidden;">
          <img id="fm-preview-img" src="" alt="Pratinjau" class="img-fluid rounded shadow-sm" style="max-height: 460px; object-fit: contain;">
        </div>
        <div class="card border-0 shadow-sm text-start">
          <div class="card-body p-3">
            <div class="row g-2 small text-muted mb-2">
              <div class="col-6 col-md-4">
                <strong>Ukuran Berkas:</strong> <span id="fm-preview-size">-</span>
              </div>
              <div class="col-6 col-md-4">
                <strong>Dimensi:</strong> <span id="fm-preview-dimensions">-</span>
              </div>
              <div class="col-12 col-md-4">
                <strong>Dimodifikasi:</strong> <span id="fm-preview-date">-</span>
              </div>
            </div>
            <label class="form-label small fw-bold mb-1">Tautan / URL Langsung:</label>
            <div class="input-group input-group-sm">
              <input type="text" id="fm-preview-url-input" class="form-control font-monospace" readonly>
              <button type="button" class="btn btn-primary" id="btn-copy-preview-url">
                <i class="fa-solid fa-copy me-1"></i> Salin URL
              </button>
              <a href="#" target="_blank" id="btn-open-new-tab" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
(function() {
  // Check if view mode preference exists
  var savedViewMode = localStorage.getItem('fm_view_mode') || 'grid';
  if (savedViewMode === 'list') {
    $('#fm-grid-view').hide();
    $('#fm-list-view').show();
    $('#btn-view-list').addClass('active');
    $('#btn-view-grid').removeClass('active');
  }

  // View switch buttons
  $('#btn-view-grid').on('click', function() {
    $('#fm-list-view').hide();
    $('#fm-grid-view').fadeIn(150);
    $(this).addClass('active');
    $('#btn-view-list').removeClass('active');
    localStorage.setItem('fm_view_mode', 'grid');
  });

  $('#btn-view-list').on('click', function() {
    $('#fm-grid-view').hide();
    $('#fm-list-view').fadeIn(150);
    $(this).addClass('active');
    $('#btn-view-grid').removeClass('active');
    localStorage.setItem('fm_view_mode', 'list');
  });

  // Select all checkbox
  $('#check-all-items').on('change', function() {
    var isChecked = $(this).is(':checked');
    $('input[name="path[]"]').prop('checked', isChecked).trigger('change');
    $('.list-sync-checkbox').prop('checked', isChecked);
  });

  // Checkbox highlight row/card
  $(document).on('change', 'input[name="path[]"]', function() {
    var isChecked = $(this).is(':checked');
    $(this).closest('.fm-card-item').toggleClass('selected', isChecked);
  });

  // Sync list checkboxes with grid checkboxes
  $(document).on('change', '.list-sync-checkbox', function() {
    var val = $(this).val();
    var isChecked = $(this).is(':checked');
    $('input[name="path[]"][value="' + val + '"]').prop('checked', isChecked).trigger('change');
  });

  // Thumbnail Click Handling (Modal vs Standalone)
  $('a.thumbnail').on('click', function(e) {
    e.preventDefault();

    var imgPath = $(this).closest('.fm-card-item, tr').find('input[name="path[]"], input[name="path_list_sync[]"]').val();
    var imgSrc = $(this).attr('href') || $(this).find('img').attr('src');

    var isModalTarget = false;

    @if (!empty($data['thumb']))
    var $thumbElem = $('#{{ $data['thumb'] }}');
    if ($thumbElem.length) {
      if ($thumbElem.is('img')) {
        $thumbElem.attr('src', imgSrc);
      } else {
        $thumbElem.find('img').attr('src', imgSrc);
      }
      isModalTarget = true;
    }
    @endif

    @if (!empty($data['target']))
    var $targetElem = $('#{{ $data['target'] }}');
    if ($targetElem.length) {
      $targetElem.val(imgPath);
      isModalTarget = true;
    }
    @endif

    @if (!empty($data['thumb']))
    if (!$('#{{ $data['target'] }}').length) {
      var $fallback = $('#{{ $data['thumb'] }}').closest('.user-image-box, .profile-avatar-wrapper, div').parent().find('input[type="hidden"][name="image"], #input-image');
      if ($fallback.length) {
        $fallback.val(imgPath);
        isModalTarget = true;
      }
    }
    @endif

    if (isModalTarget) {
      if ($('#modal-image').hasClass('modal')) {
        var modalInstance = bootstrap.Modal.getInstance(document.getElementById('modal-image'));
        if (modalInstance) {
          modalInstance.hide();
        } else {
          $('#modal-image').modal('hide');
        }
      }
    } else {
      // Standalone mode: Show Quick Preview Modal
      openPreviewModal({
        src: imgSrc,
        name: $(this).data('raw-name') || $(this).find('img').attr('alt') || 'Gambar',
        size: $(this).data('size') || '-',
        date: $(this).data('date') || '-',
        dimensions: $(this).data('dimensions') || '-'
      });
    }
  });

  // Quick preview button handler
  $('.btn-quick-preview').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    openPreviewModal({
      src: $(this).data('src'),
      name: $(this).data('name') || 'Gambar',
      size: $(this).data('size') || '-',
      date: $(this).closest('.fm-card-item, tr').find('.small.text-muted:last').text() || '-',
      dimensions: $(this).data('dimensions') || '-'
    });
  });

  function openPreviewModal(info) {
    $('#fm-preview-title').text(info.name);
    $('#fm-preview-img').attr('src', info.src);
    $('#fm-preview-size').text(info.size);
    $('#fm-preview-dimensions').text(info.dimensions || '-');
    $('#fm-preview-date').text(info.date);
    $('#fm-preview-url-input').val(info.src);
    $('#btn-open-new-tab').attr('href', info.src);

    var previewModal = new bootstrap.Modal(document.getElementById('modal-fm-preview'));
    previewModal.show();
  }

  // Copy URL button handler
  $('.btn-copy-url').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var url = $(this).data('url');
    copyToClipboard(url, $(this));
  });

  $('#btn-copy-preview-url').on('click', function() {
    var url = $('#fm-preview-url-input').val();
    copyToClipboard(url, $(this));
  });

  function copyToClipboard(text, $btn) {
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text);
    } else {
      var textArea = document.createElement("textarea");
      textArea.value = text;
      textArea.style.position = "fixed";
      textArea.style.left = "-999999px";
      document.body.appendChild(textArea);
      textArea.focus();
      textArea.select();
      document.execCommand('copy');
      textArea.remove();
    }

    var originalHtml = $btn.html();
    $btn.html('<i class="fa-solid fa-check me-1"></i> Tersalin!').removeClass('btn-primary btn-outline-secondary').addClass('btn-success');
    setTimeout(function() {
      $btn.html(originalHtml).removeClass('btn-success');
      if ($btn.attr('id') === 'btn-copy-preview-url') {
        $btn.addClass('btn-primary');
      } else {
        $btn.addClass('btn-outline-secondary');
      }
    }, 1800);
  }

  // Directory Navigation
  $('a.directory').on('click', function(e) {
    e.preventDefault();
    $('#modal-image').load($(this).attr('href'));
  });

  $('#button-parent').on('click', function(e) {
    e.preventDefault();
    $('#modal-image').load($(this).attr('href'));
  });

  $('#button-refresh').on('click', function(e) {
    e.preventDefault();
    $('#modal-image').load($(this).attr('href'));
  });

  // Search Handling
  $('input[name=\'search\']').on('keydown', function(e) {
    if (e.which == 13) {
      e.preventDefault();
      $('#button-search').trigger('click');
    }
  });

  $('#button-clear-search').on('click', function() {
    $('input[name=\'search\']').val('');
    $('#button-search').trigger('click');
  });

  $('#button-search').on('click', function(e) {
    var url = '{{ route('filemanager') }}?directory={{ $data["directory"] }}';
    var filter_name = $('input[name=\'search\']').val();

    if (filter_name) {
      url += '&filter_name=' + encodeURIComponent(filter_name);
    }

    @if ($data['thumb'])
    url += '&thumb=' + '{{ $data["thumb"] }}';
    @endif

    @if ($data['target'])
    url += '&target=' + '{{ $data["target"] }}';
    @endif

    $('#modal-image').load(url);
  });

  // File Upload Handling
  $('#button-upload').on('click', function () {
    $('#form-upload').remove();

    $('body').prepend('<form enctype="multipart/form-data" id="form-upload" style="display: none;">@csrf<input type="file" name="file[]" multiple accept="image/jpeg,image/png,image/jpg,image/gif,image/webp,image/svg+xml" /></form>');

    $('#form-upload input[name="file[]"]').on('change', function () {
      if ($(this).val() !== '') {
        uploadFiles(new FormData($('#form-upload')[0]));
      }
    }).trigger('click');
  });

  function uploadFiles(formData) {
    $.ajax({
      url: '{{ route('filemanager.upload') }}?directory={{ $data["directory"] }}',
      type: 'POST',
      dataType: 'json',
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      beforeSend: function () {
        $('#button-upload').prop('disabled', true).html('<i class="fa-solid fa-circle-notch fa-spin me-1"></i> Mengunggah...');
      },
      complete: function () {
        $('#button-upload').prop('disabled', false).html('<i class="fa-solid fa-cloud-arrow-up me-1"></i> Unggah');
      },
      success: function (json) {
        if (json.success == false || json.success == 'false') {
          showFmAlert('warning', json.message || 'Gagal mengunggah berkas.');
        } else {
          $('#button-refresh').trigger('click');
        }
      },
      error: function (xhr, ajaxOptions, thrownError) {
        var msg = 'Terjadi kesalahan saat mengunggah berkas.';
        if (xhr.responseJSON && xhr.responseJSON.message) {
          msg = xhr.responseJSON.message;
        }
        showFmAlert('danger', msg);
      }
    });
  }

  // Drag & Drop Upload into Body Panel
  var $bodyPanel = $('#body-panel');
  var $dragOverlay = $('#fm-drag-overlay');
  var dragTimer;

  $bodyPanel.on('dragover dragenter', function(e) {
    e.preventDefault();
    e.stopPropagation();
    clearTimeout(dragTimer);
    $dragOverlay.addClass('active');
  });

  $bodyPanel.on('dragleave', function(e) {
    e.preventDefault();
    e.stopPropagation();
    dragTimer = setTimeout(function() {
      $dragOverlay.removeClass('active');
    }, 100);
  });

  $bodyPanel.on('drop', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $dragOverlay.removeClass('active');

    var files = e.originalEvent.dataTransfer.files;
    if (files && files.length > 0) {
      var fd = new FormData();
      fd.append('_token', '{{ csrf_token() }}');
      for (var i = 0; i < files.length; i++) {
        fd.append('file[]', files[i]);
      }
      uploadFiles(fd);
    }
  });

  // Create Folder Popover
  $('#button-folder').popover({
    html: true,
    placement: 'bottom',
    trigger: 'click',
    container: '#body-panel',
    sanitize: false,
    title: '<div class="fw-bold small text-dark"><i class="fa-solid fa-folder-plus text-primary me-1"></i> Buat Folder Baru</div>',
    content: function() {
      var html  = '<div class="p-1">';
      html += '<div class="input-group input-group-sm mb-2">';
      html += '<input type="text" name="folder" id="input-folder" placeholder="Nama folder..." class="form-control" autocomplete="off">';
      html += '<button type="button" title="Simpan Folder" id="button-create" class="btn btn-primary"><i class="fa-solid fa-plus"></i></button>';
      html += '</div>';
      html += '<div class="text-muted" style="font-size: 11px;">Gunakan huruf, angka, strip (-), atau spasi.</div>';
      html += '</div>';
      return html;
    }
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.popover, #button-folder').length) {
      $('#button-folder').popover('hide');
    }
  });

  $('#button-folder').on('shown.bs.popover', function() {
    setTimeout(function() {
      $('#input-folder').focus();
    }, 150);

    $('#input-folder').on('keydown', function(e) {
      if (e.which === 13) {
        e.preventDefault();
        $('#button-create').trigger('click');
      }
    });

    $('#button-create').on('click', function() {
      var folderName = $('input[name=\'folder\']').val();
      if (!folderName || folderName.trim().length < 3) {
        alert('Nama folder minimal harus 3 karakter!');
        $('#input-folder').focus();
        return;
      }

      $.ajax({
        url: '{{ route("filemanager.folder") }}?directory={{ $data["directory"] }}',
        type: 'post',
        dataType: 'json',
        data: 'folder=' + encodeURIComponent(folderName) + '&_token={{ csrf_token() }}',
        beforeSend: function() {
          $('#button-create').prop('disabled', true).html('<i class="fa-solid fa-circle-notch fa-spin"></i>');
        },
        complete: function() {
          $('#button-create').prop('disabled', false).html('<i class="fa-solid fa-plus"></i>');
        },
        success: function(json) {
          if (json['status'] == 'error') {
            showFmAlert('warning', json['message']);
          }

          if (json['status'] == 'success') {
            $('#button-folder').popover('hide');
            $('#button-refresh').trigger('click');
          }
        },
        error: function(xhr, ajaxOptions, thrownError) {
          showFmAlert('danger', thrownError || 'Gagal membuat folder.');
        }
      });
    });
  });

  // Delete Items Handling
  $('#button-delete').on('click', function(e) {
    e.preventDefault();
    var $checked = $('input[name^=\'path\']:checked');

    if ($checked.length === 0) {
      alert('Pilih setidaknya satu berkas atau folder yang akan dihapus!');
      return;
    }

    if (confirm('Yakin akan menghapus ' + $checked.length + ' item yang ditandai?')) {
      $.ajax({
        url: '{{ route("filemanager.remove") }}',
        type: 'post',
        dataType: 'json',
        data: $checked.serialize() + '&_token={{ csrf_token() }}',
        beforeSend: function() {
          $('#button-delete').prop('disabled', true).html('<i class="fa-solid fa-circle-notch fa-spin me-1"></i> Menghapus...');
        },
        complete: function() {
          $('#button-delete').prop('disabled', false).html('<i class="fa-solid fa-trash-can me-1"></i> Hapus');
        },
        success: function(json) {
          if (json['status'] == 'error' || json['status'] == 'partial') {
            showFmAlert('warning', json['message']);
          }

          if (json['status'] == 'success') {
            $('#button-refresh').trigger('click');
          }
        },
        error: function(xhr, ajaxOptions, thrownError) {
          showFmAlert('danger', thrownError || 'Gagal menghapus item.');
        }
      });
    }
  });

  // Pagination Link Click
  $('.pagination a').on('click', function(e) {
    e.preventDefault();
    $('#modal-image').load($(this).attr('href'));
  });

  // Helper alert banner
  function showFmAlert(type, message) {
    $('#fm-alert-area').html(`
      <div class="alert alert-${type} alert-dismissible fade show rounded-3 mb-3" role="alert">
        <div class="d-flex align-items-center">
          <i class="fa-solid fa-circle-exclamation me-2 font-18"></i>
          <div>${message}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `);
  }
})();
</script>