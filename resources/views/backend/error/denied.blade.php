@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .error-card-wrapper {
    max-width: 680px;
    margin: 40px auto;
  }
  .error-icon-circle {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px auto;
    background: #fee2e2;
    color: #ef4444;
    font-size: 44px;
    box-shadow: 0 0 0 10px rgba(239, 68, 68, 0.12);
    animation: pulse-danger 2.5s infinite;
  }
  @keyframes pulse-danger {
    0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
    70% { box-shadow: 0 0 0 16px rgba(239, 68, 68, 0); }
    100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
  }
  .error-code-badge {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #ef4444;
    background-color: #fee2e2;
    padding: 6px 14px;
    border-radius: 20px;
    margin-bottom: 12px;
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  {{-- Header --}}
  <div class="page-heading">
    <div class="card border-0 shadow-sm mb-3">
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

  {{-- Content --}}
  <div class="page-content fade-in-up">
    <div class="error-card-wrapper">
      <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-md-5">
        <div class="error-icon-circle">
          <i class="fa-solid fa-shield-halved"></i>
        </div>

        <span class="error-code-badge">HTTP 403 &bull; Akses Ditolak</span>

        <h2 class="fw-bold text-dark mb-2 font-24">Hak Akses Tidak Memadai</h2>

        <p class="text-muted font-14 mb-4 mx-auto" style="max-width: 480px;">
          {{ $denied ?? 'Anda tidak memiliki hak akses (permission) yang cukup untuk membuka halaman atau menjalankan fitur ini.' }}
        </p>

        <div class="alert alert-light border rounded-3 p-3 mb-4 text-start small text-muted">
          <div class="d-flex align-items-start gap-2">
            <i class="fa-solid fa-circle-info text-primary mt-1"></i>
            <div>
              <strong>Mengapa hal ini terjadi?</strong> Akun Anda mungkin tidak tergabung dalam grup pengguna yang memiliki izin untuk modul ini. Hubungi Administrator sistem jika Anda memerlukan hak akses tambahan.
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
          <button type="button" onclick="window.history.back()" class="btn btn-outline-secondary px-4 fw-semibold">
            <i class="fa fa-arrow-left me-1"></i> Halaman Sebelumnya
          </button>
          <a href="{{ route('dashboard.index') }}" class="btn btn-primary px-4 fw-bold shadow-sm">
            <i class="fa fa-home me-1"></i> Kembali ke Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
