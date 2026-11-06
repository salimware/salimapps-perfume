@extends('backend.common.main')

@section('title', 'File Manager')

@push('styles')
<style>
  .filemanager-standalone-mode .modal-dialog {
    max-width: 100% !important;
    margin: 0 !important;
  }
  .filemanager-standalone-mode .modal-content {
    border: none !important;
    box-shadow: none !important;
    background: transparent !important;
  }
  .filemanager-standalone-mode .modal-header {
    display: none !important;
  }
  .filemanager-standalone-mode .modal-body {
    padding: 0 !important;
  }
  .fm-stat-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    padding: 16px 20px;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
  }
  .fm-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.06);
    border-color: #cbd5e1;
  }
  .fm-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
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
          <i class="fa-solid fa-folder-tree text-primary me-2"></i> File Manager
        </h1>
        <div class="text-muted small">
          Pusat Media & Manajemen Berkas &bull; Unggah, atur folder, dan kelola aset visual website
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-home me-1"></i> Dasbor
        </a>
        <a href="{{ route('config') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fa fa-cog me-1"></i> Pengaturan
        </a>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="$('#button-refresh').trigger('click');">
          <i class="fa-solid fa-arrows-rotate me-1"></i> Segarkan Berkas
        </button>
      </div>
    </div>

    {{-- Breadcrumb Navigation --}}
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body py-2 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="{{ route('dashboard.index') }}" class="text-decoration-none">
                <i class="fa fa-home"></i> {{ __('dashboard.text_home') ?: 'Dasbor' }}
              </a>
            </li>
            <li class="breadcrumb-item">
              <span class="text-muted">Media & Aset</span>
            </li>
            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
              <i class="fa-solid fa-folder-open text-warning me-1"></i> File Manager
            </li>
          </ol>
        </nav>
      </div>
    </div>

    {{-- Metric Stat Cards --}}
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="fm-stat-card d-flex align-items-center">
          <div class="fm-stat-icon me-3" style="background:#e0f2fe; color:#0284c7;">
            <i class="fa-solid fa-layer-group"></i>
          </div>
          <div>
            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">Total Item</div>
            <div class="fw-bold font-20 text-dark">{{ $data['total_items'] ?? count($data['images']) }}</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="fm-stat-card d-flex align-items-center">
          <div class="fm-stat-icon me-3" style="background:#fef3c7; color:#d97706;">
            <i class="fa-solid fa-folder"></i>
          </div>
          <div>
            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">Direktori</div>
            <div class="fw-bold font-20 text-dark">{{ $data['total_directories'] ?? 0 }}</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="fm-stat-card d-flex align-items-center">
          <div class="fm-stat-icon me-3" style="background:#dcfce7; color:#16a34a;">
            <i class="fa-solid fa-images"></i>
          </div>
          <div>
            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">Berkas Gambar</div>
            <div class="fw-bold font-20 text-dark">{{ $data['total_files'] ?? 0 }}</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="fm-stat-card d-flex align-items-center">
          <div class="fm-stat-icon me-3" style="background:#f0fdf4; color:#059669;">
            <i class="fa-solid fa-cloud-arrow-up"></i>
          </div>
          <div>
            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">Batas Unggah</div>
            <div class="fw-bold font-18 text-dark">Maks 5 MB</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Page Body Card --}}
  <div class="page-content fade-in-up">
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-body p-3 p-md-4">
        <div id="modal-image" class="filemanager-standalone-mode">
          @include('backend.common.filemanager')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
