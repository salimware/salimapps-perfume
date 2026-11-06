@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  /* Diagnostic Metric Cards */
  .metric-card-diag {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 18px;
    background: #ffffff;
    transition: all 0.25s ease;
    height: 100%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
  }
  .metric-card-diag:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.06);
    border-color: #cbd5e1;
  }
  .metric-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }

  /* Dropzone Area */
  .update-dropzone {
    border: 2px dashed #94a3b8;
    border-radius: 14px;
    background-color: #f8fafc;
    padding: 40px 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease;
  }
  .update-dropzone:hover, .update-dropzone.dragover {
    border-color: #1572e8;
    background-color: #eff6ff;
  }
  .update-dropzone-icon {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background-color: #e2e8f0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin: 0 auto 16px auto;
    transition: all 0.25s ease;
  }
  .update-dropzone:hover .update-dropzone-icon, .update-dropzone.dragover .update-dropzone-icon {
    background-color: #dbeafe;
    color: #1572e8;
    transform: scale(1.1);
  }

  /* Stepper Bar */
  .update-stepper {
    display: flex;
    justify-content: space-between;
    margin-bottom: 24px;
    position: relative;
  }
  .update-step {
    flex: 1;
    text-align: center;
    position: relative;
    padding: 0 8px;
  }
  .update-step-circle {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background-color: #e2e8f0;
    color: #64748b;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px auto;
    font-size: 14px;
    transition: all 0.3s ease;
    border: 3px solid #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
  }
  .update-step.active .update-step-circle {
    background-color: #1572e8;
    color: #fff;
    box-shadow: 0 0 0 4px rgba(21, 114, 232, 0.25);
  }
  .update-step.completed .update-step-circle {
    background-color: #28a745;
    color: #fff;
  }
  .update-step-title {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
  }
  .update-step.active .update-step-title {
    color: #1572e8;
  }
  .update-step.completed .update-step-title {
    color: #28a745;
  }

  /* Terminal Console */
  .terminal-window {
    background-color: #0f172a;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  }
  .terminal-header {
    background-color: #1e293b;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .terminal-dot {
    width: 11px;
    height: 11px;
    border-radius: 50%;
  }
  .terminal-body {
    padding: 16px;
    max-height: 240px;
    overflow-y: auto;
    font-size: 13px;
    line-height: 1.6;
    color: #38bdf8;
  }
  .terminal-line {
    margin-bottom: 4px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
  }
  .terminal-prompt {
    color: #a855f7;
    user-select: none;
  }

  /* Pulse status */
  .online-indicator-pill {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #28a745;
    box-shadow: 0 0 0 2px #fff;
    animation: pulse-green 2s infinite;
  }
  @keyframes pulse-green {
    0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
    70% { box-shadow: 0 0 0 6px rgba(40, 167, 69, 0); }
    100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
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
          <i class="fa-solid fa-server text-primary me-2"></i> {{ $title }}
        </h1>
        <div class="text-muted small">
          {{ $subtitle }} &bull; Diagnosa Server, Status Lingkungan Eksekusi & Pembaruan Sistem
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-home me-1"></i> {{ __('config.text_home') }}
        </a>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.location.reload();">
          <i class="fa fa-refresh me-1"></i> Perbarui Status
        </button>
      </div>
    </div>

    {{-- Breadcrumb --}}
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
    {{-- SECTION 1: SYSTEM HEALTH & SERVER DIAGNOSTICS --}}
    <div class="row g-3 mb-4">
      {{-- Card 1: Runtime Engine --}}
      <div class="col-xl-3 col-md-6">
        <div class="metric-card-diag">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="metric-icon-box bg-primary-subtle text-primary">
              <i class="fa-brands fa-php"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Mesin PHP & Framework</div>
              <div class="fw-bold font-16 text-dark">PHP {{ $diagnostics['php_version'] }}</div>
            </div>
          </div>
          <div class="pt-2 border-top d-flex justify-content-between align-items-center font-12 text-muted">
            <span>Laravel Framework</span>
            <span class="badge bg-primary-subtle text-primary fw-bold font-11">v{{ $diagnostics['laravel_version'] }}</span>
          </div>
          <div class="pt-1 d-flex justify-content-between align-items-center font-12 text-muted">
            <span>Server SAPI / OS</span>
            <span class="fw-semibold text-dark">{{ $diagnostics['server_sapi'] }} ({{ $diagnostics['os_family'] }})</span>
          </div>
        </div>
      </div>

      {{-- Card 2: Database Connection --}}
      <div class="col-xl-3 col-md-6">
        <div class="metric-card-diag">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="metric-icon-box bg-success-subtle text-success">
              <i class="fa-solid fa-database"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Koneksi Basis Data</div>
              <div class="fw-bold font-16 text-dark">{{ strtoupper($diagnostics['db_driver']) }}</div>
            </div>
          </div>
          <div class="pt-2 border-top d-flex justify-content-between align-items-center font-12 text-muted">
            <span>Database Aktif</span>
            <span class="fw-semibold text-dark font-monospace">{{ $diagnostics['db_name'] }}</span>
          </div>
          <div class="pt-1 d-flex justify-content-between align-items-center font-12 text-muted">
            <span>Status Koneksi</span>
            <span class="text-success fw-bold d-flex align-items-center gap-1">
              <span class="online-indicator-pill"></span> Terhubung
            </span>
          </div>
        </div>
      </div>

      {{-- Card 3: Disk Storage --}}
      <div class="col-xl-3 col-md-6">
        <div class="metric-card-diag">
          <div class="d-flex align-items-center gap-3 mb-2">
            <div class="metric-icon-box bg-info-subtle text-info">
              <i class="fa-solid fa-hard-drive"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Penyimpanan Server</div>
              <div class="fw-bold font-16 text-dark">{{ $diagnostics['disk_free'] }} Bebas</div>
            </div>
          </div>
          <div class="progress mb-2" style="height: 6px;">
            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $diagnostics['disk_used_percent'] }}%;" aria-valuenow="{{ $diagnostics['disk_used_percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <div class="pt-1 border-top d-flex justify-content-between align-items-center font-12 text-muted">
            <span>Total Kapasitas</span>
            <span class="fw-semibold text-dark">{{ $diagnostics['disk_total'] }} ({{ $diagnostics['disk_used_percent'] }}% Terpakai)</span>
          </div>
        </div>
      </div>

      {{-- Card 4: PHP Upload & Runtime Limits --}}
      <div class="col-xl-3 col-md-6">
        <div class="metric-card-diag">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="metric-icon-box bg-warning-subtle text-warning">
              <i class="fa-solid fa-gauge-high"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Batas Unggah & Memori</div>
              <div class="fw-bold font-16 text-dark">Max {{ $diagnostics['upload_max_filesize'] }}</div>
            </div>
          </div>
          <div class="pt-2 border-top d-flex justify-content-between align-items-center font-12 text-muted">
            <span>Post Max Size / RAM</span>
            <span class="fw-semibold text-dark">{{ $diagnostics['post_max_size'] }} / {{ $diagnostics['memory_limit'] }}</span>
          </div>
          <div class="pt-1 d-flex justify-content-between align-items-center font-12 text-muted">
            <span>Max Execution Time</span>
            <span class="fw-semibold text-dark">{{ $diagnostics['max_execution_time'] }}</span>
          </div>
        </div>
      </div>
    </div>

    {{-- System Extensions Checklist Strip --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
          <i class="fa-solid fa-puzzle-piece text-primary font-18"></i>
          <span class="fw-bold font-13 text-dark">Modul Ekstensi Sistem:</span>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="badge {{ $diagnostics['extensions']['zip'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill font-11">
            <i class="fa {{ $diagnostics['extensions']['zip'] ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i> ZipArchive (Wajib)
          </span>
          <span class="badge {{ $diagnostics['extensions']['pdo_mysql'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill font-11">
            <i class="fa {{ $diagnostics['extensions']['pdo_mysql'] ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i> PDO MySQL
          </span>
          <span class="badge {{ $diagnostics['extensions']['mbstring'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill font-11">
            <i class="fa {{ $diagnostics['extensions']['mbstring'] ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i> Mbstring
          </span>
          <span class="badge {{ $diagnostics['extensions']['curl'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill font-11">
            <i class="fa {{ $diagnostics['extensions']['curl'] ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i> cURL
          </span>
          <span class="badge {{ $diagnostics['extensions']['gd'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill font-11">
            <i class="fa {{ $diagnostics['extensions']['gd'] ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i> GD / Imagick
          </span>
          <span class="badge {{ $diagnostics['extensions']['opcache'] ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} px-3 py-2 rounded-pill font-11">
            <i class="fa {{ $diagnostics['extensions']['opcache'] ? 'fa-check-circle' : 'fa-info-circle' }} me-1"></i> OPcache
          </span>
        </div>
      </div>
    </div>

    {{-- SECTION 2: SYSTEM UPDATER WIDGET --}}
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 h-100">
          <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark">
              <i class="fa-solid fa-cloud-arrow-up text-primary me-2"></i> Unggah Paket Pembaruan (ZIP Archive)
            </h6>
            <span class="badge bg-primary text-white font-11">Max 20MB</span>
          </div>
          <div class="card-body p-4">
            {{-- Instructions Alert --}}
            <div class="alert alert-info border-0 rounded-3 p-3 mb-4 d-flex align-items-start gap-3">
              <i class="fa-solid fa-circle-info font-20 mt-1 text-info flex-shrink-0"></i>
              <div class="font-13">
                <span class="fw-bold d-block mb-1">Panduan Struktur Berkas Pembaruan:</span>
                <ul class="mb-0 ps-3">
                  <li>Paket pembaruan harus berformat <code>.zip</code>.</li>
                  <li>Berkas sistem diletakkan dalam folder <code>upload/</code> (misal: <code>upload/app/</code>, <code>upload/resources/</code>).</li>
                  <li>Jika terdapat pembaruan database, sertakan berkas <code>install.sql</code> pada *root* arsip ZIP.</li>
                  <li>Sangat disarankan untuk melakukan pencadangan (*backup*) basis data sebelum menjalankan pembaruan.</li>
                </ul>
              </div>
            </div>

            {{-- Hidden File Input --}}
            <input type="file" id="input-update-file" name="file" accept=".zip" style="display: none;">

            {{-- Modern Drag and Drop Zone --}}
            <div class="update-dropzone mb-3" id="dropzone-area" onclick="$('#input-update-file').trigger('click');">
              <div class="update-dropzone-icon">
                <i class="fa-solid fa-file-zipper"></i>
              </div>
              <h6 class="fw-bold text-dark mb-1">Tarik & Lepas Berkas Paket ZIP di Sini</h6>
              <p class="text-muted small mb-3">atau klik di mana saja pada kotak ini untuk memilih berkas dari komputer Anda</p>
              <button type="button" id="button-upload" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Memproses..." class="btn btn-primary px-4 fw-bold shadow-sm">
                <i class="fa fa-folder-open me-1"></i> Pilih Berkas ZIP
              </button>
            </div>

            {{-- Selected File Box --}}
            <div id="selected-file-box" class="card border rounded-3 p-3 mb-3 bg-light d-none">
              <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fa-solid fa-file-zipper font-20"></i>
                  </div>
                  <div>
                    <div class="fw-bold text-dark font-14" id="file-name-display">-</div>
                    <small class="text-muted" id="file-size-display">-</small>
                  </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <button type="button" class="btn btn-sm btn-outline-danger" id="button-cancel-file" title="Batalkan pilihan">
                    <i class="fa fa-times"></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-success px-3 fw-bold" id="button-start-update">
                    <i class="fa fa-play me-1"></i> Mulai Pembaruan
                  </button>
                </div>
              </div>
            </div>

            {{-- Stepper Indicators --}}
            <div class="update-stepper mt-4">
              <div class="update-step" id="step-1">
                <div class="update-step-circle">1</div>
                <div class="update-step-title">Unggah ZIP</div>
              </div>
              <div class="update-step" id="step-2">
                <div class="update-step-circle">2</div>
                <div class="update-step-title">Ekstraksi</div>
              </div>
              <div class="update-step" id="step-3">
                <div class="update-step-circle">3</div>
                <div class="update-step-title">Sinkronisasi</div>
              </div>
              <div class="update-step" id="step-4">
                <div class="update-step-circle">4</div>
                <div class="update-step-title">Migrasi & Cache</div>
              </div>
            </div>

            {{-- Progress Bar --}}
            <div class="form-group mb-0">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-bold font-13 text-dark mb-0">Status Progres Eksekusi</label>
                <span class="badge bg-secondary font-11" id="progress-percentage">0%</span>
              </div>
              <div class="progress" style="height: 12px; border-radius: 6px;">
                <div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <div id="progress-text" class="mt-2 text-muted font-13 fw-semibold">Menunggu paket pembaruan diunggah...</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Terminal Console Log --}}
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 h-100">
          <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark">
              <i class="fa-solid fa-terminal text-purple me-2"></i> Terminal Log Pembaruan
            </h6>
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 font-11" onclick="clearConsoleLog()">
              <i class="fa fa-eraser me-1"></i> Bersihkan Log
            </button>
          </div>
          <div class="card-body p-3 d-flex flex-column">
            <div class="terminal-window flex-grow-1 d-flex flex-column">
              <div class="terminal-header">
                <div class="terminal-dot bg-danger"></div>
                <div class="terminal-dot bg-warning"></div>
                <div class="terminal-dot bg-success"></div>
                <span class="text-white-50 font-11 ms-2">SalimApps Updater Engine &bull; bash</span>
              </div>
              <div class="terminal-body flex-grow-1" id="terminal-console">
                <div class="terminal-line text-secondary">
                  <span class="terminal-prompt">&gt;</span>
                  <span>System Diagnostics Engine initialized.</span>
                </div>
                <div class="terminal-line text-secondary">
                  <span class="terminal-prompt">&gt;</span>
                  <span>PHP {{ $diagnostics['php_version'] }} detected. Laravel {{ $diagnostics['laravel_version'] }} active.</span>
                </div>
                <div class="terminal-line text-secondary">
                  <span class="terminal-prompt">&gt;</span>
                  <span>Menunggu berkas pembaruan untuk memulai proses deploy...</span>
                </div>
              </div>
            </div>
            <div class="mt-3 p-3 rounded-3 bg-light border text-muted font-12">
              <i class="fa-solid fa-shield-halved text-success me-1"></i> <strong>Proses Otomatis Aman:</strong> Sistem secara ketat memeriksa folder tujuan hanya pada <code>app/</code>, <code>resources/</code>, <code>routes/</code>, <code>public/</code>, dan <code>database/</code> demi keamanan lingkungan eksekusi.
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

  var selectedFile = null;

  // Format Bytes Utility
  function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    var k = 1024;
    var sizes = ['Bytes', 'KB', 'MB', 'GB'];
    var i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
  }

  // Append Line to Terminal Console
  function logTerminal(message, type = 'info') {
    var $console = $('#terminal-console');
    var colorClass = 'text-info';
    if (type === 'success') colorClass = 'text-success';
    if (type === 'error') colorClass = 'text-danger';
    if (type === 'warning') colorClass = 'text-warning';

    var now = new Date().toTimeString().split(' ')[0];
    var lineHtml = `
      <div class="terminal-line ${colorClass}">
        <span class="terminal-prompt">&gt;</span>
        <span class="text-muted font-11">[${now}]</span>
        <span>${message}</span>
      </div>
    `;
    $console.append(lineHtml);
    $console.scrollTop($console[0].scrollHeight);
  }

  function clearConsoleLog() {
    $('#terminal-console').html(`
      <div class="terminal-line text-secondary">
        <span class="terminal-prompt">&gt;</span>
        <span>Terminal log dibersihkan.</span>
      </div>
    `);
  }

  // Set Stepper Active
  function setStep(stepNum) {
    for (var s = 1; s <= 4; s++) {
      var $el = $('#step-' + s);
      if (s < stepNum) {
        $el.removeClass('active').addClass('completed');
      } else if (s === stepNum) {
        $el.removeClass('completed').addClass('active');
      } else {
        $el.removeClass('active completed');
      }
    }
  }

  $(document).ready(function() {

    // Drag & Drop Handlers
    var $dropzone = $('#dropzone-area');

    $dropzone.on('dragover dragenter', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $dropzone.addClass('dragover');
    });

    $dropzone.on('dragleave dragend drop', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $dropzone.removeClass('dragover');
    });

    $dropzone.on('drop', function(e) {
      var files = e.originalEvent.dataTransfer.files;
      if (files.length > 0) {
        handleFileSelection(files[0]);
      }
    });

    $('#input-update-file').on('change', function(e) {
      if (this.files.length > 0) {
        handleFileSelection(this.files[0]);
      }
    });

    $('#button-cancel-file').on('click', function(e) {
      e.stopPropagation();
      resetFileSelection();
    });

    $('#button-start-update').on('click', function() {
      if (!selectedFile) return;
      executeSystemUpdate(selectedFile);
    });

  });

  function handleFileSelection(file) {
    if (!file.name.toLowerCase().endsWith('.zip')) {
      Swal.fire({
        icon: 'error',
        title: 'Format Berkas Tidak Valid',
        text: 'Hanya paket pembaruan berformat .ZIP yang diperbolehkan.'
      });
      return;
    }

    if (file.size > 20 * 1024 * 1024) {
      Swal.fire({
        icon: 'warning',
        title: 'Ukuran Berkas Terlalu Besar',
        text: 'Ukuran berkas melebihi batas maksimal 20 MB.'
      });
      return;
    }

    selectedFile = file;
    $('#file-name-display').text(file.name);
    $('#file-size-display').text(formatFileSize(file.size));
    $('#selected-file-box').removeClass('d-none');
    logTerminal(`Berkas dipilih: ${file.name} (${formatFileSize(file.size)})`, 'warning');
  }

  function resetFileSelection() {
    selectedFile = null;
    $('#input-update-file').val('');
    $('#selected-file-box').addClass('d-none');
    $('#progress-bar').css('width', '0%').removeClass('bg-danger bg-success').addClass('bg-primary');
    $('#progress-percentage').text('0%');
    $('#progress-text').html('Menunggu paket pembaruan diunggah...');
    setStep(0);
  }

  // Execute Update Pipeline
  function executeSystemUpdate(file) {
    var formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('file', file);

    var $btnStart = $('#button-start-update');
    var $btnUpload = $('#button-upload');
    var originalBtnHtml = $btnStart.html();

    $btnStart.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Mengunggah...');
    $btnUpload.prop('disabled', true);

    setStep(1);
    $('#progress-bar').css('width', '15%').removeClass('bg-danger bg-success').addClass('bg-primary');
    $('#progress-percentage').text('15%');
    $('#progress-text').html('<i class="fa fa-spinner fa-spin text-primary me-1"></i> Mengunggah paket pembaruan ke server staging...');
    logTerminal('Mengunggah paket ' + file.name + ' ke staging server...', 'info');

    $.ajax({
      url: '{{ route("update.upload") }}',
      type: 'POST',
      dataType: 'json',
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(json) {
        if (json.status === 'error') {
          handleUpdateError(json.message);
          $btnStart.prop('disabled', false).html(originalBtnHtml);
          $btnUpload.prop('disabled', false);
          return;
        }

        $('#progress-bar').css('width', '25%');
        $('#progress-percentage').text('25%');
        $('#progress-text').html('<i class="fa fa-check text-success me-1"></i> ' + json.message);
        logTerminal(json.message, 'success');

        if (json.next) {
          nextStep(json.next, 2, $btnStart, originalBtnHtml, $btnUpload);
        }
      },
      error: function(xhr) {
        handleUpdateError(xhr.responseJSON?.message || xhr.responseText || 'Gagal mengunggah berkas.');
        $btnStart.prop('disabled', false).html(originalBtnHtml);
        $btnUpload.prop('disabled', false);
      }
    });
  }

  // Recursive Next Step Processor
  function nextStep(url, stepIndex, $btnStart, originalBtnHtml, $btnUpload) {
    setStep(stepIndex);
    var percent = Math.min(stepIndex * 25, 95);

    $('#progress-bar').css('width', percent + '%');
    $('#progress-percentage').text(percent + '%');

    if (stepIndex === 2) {
      $('#progress-text').html('<i class="fa fa-spinner fa-spin text-primary me-1"></i> Mengekstrak isi arsip ZIP...');
      logTerminal('Mengekstrak paket ZIP...', 'info');
    } else if (stepIndex === 3) {
      $('#progress-text').html('<i class="fa fa-spinner fa-spin text-primary me-1"></i> Menyinkronkan berkas aplikasi ke folder sistem...');
      logTerminal('Menyinkronkan berkas aplikasi yang diizinkan...', 'info');
    } else if (stepIndex === 4) {
      $('#progress-text').html('<i class="fa fa-spinner fa-spin text-primary me-1"></i> Menjalankan skrip database & membersihkan cache...');
      logTerminal('Memeriksa skrip database install.sql & membersihkan cache...', 'info');
    }

    $.ajax({
      url: url,
      dataType: 'json',
      success: function(json) {
        if (json.status === 'error') {
          handleUpdateError(json.message);
          $btnStart.prop('disabled', false).html(originalBtnHtml);
          $btnUpload.prop('disabled', false);
          return;
        }

        logTerminal(json.message, 'success');

        if (json.next) {
          nextStep(json.next, stepIndex + 1, $btnStart, originalBtnHtml, $btnUpload);
        } else {
          // Finished all steps!
          for (var s = 1; s <= 4; s++) {
            $('#step-' + s).removeClass('active').addClass('completed');
          }
          $('#progress-bar').css('width', '100%').removeClass('bg-primary').addClass('bg-success');
          $('#progress-percentage').text('100%');
          $('#progress-text').html('<span class="text-success fw-bold"><i class="fa fa-check-circle me-1"></i> ' + json.message + '</span>');
          logTerminal('Pembaruan selesai 100% dengan sukses! Sistem siap digunakan.', 'success');

          Swal.fire({
            icon: 'success',
            title: 'Pembaruan Berhasil!',
            text: 'Sistem aplikasi SalimApps berhasil diperbarui ke versi terbaru.',
            confirmButtonText: 'Segarkan Halaman'
          }).then(function() {
            window.location.reload();
          });

          $btnStart.prop('disabled', false).html(originalBtnHtml);
          $btnUpload.prop('disabled', false);
        }
      },
      error: function(xhr) {
        handleUpdateError(xhr.responseJSON?.message || xhr.responseText || 'Terjadi kesalahan pada tahap instalasi.');
        $btnStart.prop('disabled', false).html(originalBtnHtml);
        $btnUpload.prop('disabled', false);
      }
    });
  }

  function handleUpdateError(errorMsg) {
    $('#progress-bar').removeClass('bg-primary bg-success').addClass('bg-danger');
    $('#progress-text').html('<div class="text-danger fw-bold"><i class="fa fa-exclamation-circle me-1"></i> ' + errorMsg + '</div>');
    logTerminal('ERROR: ' + errorMsg, 'error');

    Swal.fire({
      icon: 'error',
      title: 'Pembaruan Gagal',
      text: errorMsg
    });
  }

</script>
@endpush
