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
</style>
@endpush

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">File Manager</h1>
    <div class="card">
      <div class="card-body">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="{{ route('dashboard.index') }}"><i class="fa fa-home"></i> {{ __('dashboard.text_home') ?: 'Dasbor' }}</a>
            </li>
            <li class="breadcrumb-item active">File Manager</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="ibox">
      <div class="ibox-head">
        <div class="ibox-title">
          <i class="fa-solid fa-folder-open me-2 text-warning"></i> File Manager
        </div>
      </div>
      <div class="ibox-body">
        <div id="modal-image" class="filemanager-standalone-mode">
          @include('backend.common.filemanager')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

