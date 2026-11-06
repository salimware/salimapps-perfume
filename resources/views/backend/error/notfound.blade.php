@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .error-card-wrapper {
    max-width: 680px;
    margin: 40px auto;
  }
  .error-icon-circle-404 {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px auto;
    background: #e0f2fe;
    color: #0284c7;
    font-size: 44px;
    box-shadow: 0 0 0 10px rgba(2, 132, 199, 0.12);
    animation: pulse-info 2.5s infinite;
  }
  @keyframes pulse-info {
    0% { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0.4); }
    70% { box-shadow: 0 0 0 16px rgba(2, 132, 199, 0); }
    100% { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0); }
  }
  .error-code-badge-404 {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #0284c7;
    background-color: #e0f2fe;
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
        <div class="error-icon-circle-404">
          <i class="fa-solid fa-compass"></i>
        </div>

        <span class="error-code-badge-404">HTTP 404 &bull; Tidak Ditemukan</span>

        <h2 class="fw-bold text-dark mb-2 font-24">Halaman Tidak Ditemukan</h2>

        <p class="text-muted font-14 mb-4 mx-auto" style="max-width: 480px;">
          {{ $denied ?? 'Halaman atau berkas yang Anda tuju tidak ditemukan pada sistem. URL mungkin telah dipindahkan atau tautan telah kedaluwarsa.' }}
        </p>

        <div class="alert alert-light border rounded-3 p-3 mb-4 text-start small text-muted">
          <div class="d-flex align-items-start gap-2">
            <i class="fa-solid fa-circle-question text-info mt-1"></i>
            <div>
              <strong>Saran Tindakan:</strong> Periksa kembali alamat URL pada bilah peramban Anda, atau manfaatkan menu navigasi di sisi kiri untuk berpindah ke modul yang tersedia.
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
