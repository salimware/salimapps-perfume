@extends('main')

@section('title', $title)

@push('styles')
<style>
  .perfume-detail-hero {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 40px 0 30px;
    margin-bottom: 40px;
  }
  .pyramid-box {
    border-radius: 16px;
    background: #fff;
    border: 1px solid #e2e8f0;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
  }
  .pyramid-tier {
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 12px;
    border-left: 4px solid #3b82f6;
    background: #f8fafc;
  }
  .pyramid-tier.heart {
    border-left-color: #ec4899;
  }
  .pyramid-tier.base {
    border-left-color: #8b5cf6;
  }
  .btn-whatsapp-order {
    background-color: #25D366;
    color: #fff;
    font-weight: 700;
    font-size: 16px;
    border-radius: 10px;
    transition: background-color 0.2s;
  }
  .btn-whatsapp-order:hover {
    background-color: #1ebe5d;
    color: #fff;
  }
  .related-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
  }
  .related-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.06);
  }
</style>
@endpush

@section('content')
<!-- Hero / Breadcrumb Header -->
<div class="perfume-detail-hero">
  <div class="container" data-aos="fade-up">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb font-13 mb-3">
        <li class="breadcrumb-item"><a href="{{ route('index') }}" class="text-decoration-none text-muted">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog.perfume.index') }}" class="text-decoration-none text-muted">Katalog Aroma</a></li>
        <li class="breadcrumb-item active text-primary fw-bold" aria-current="page">{{ $product->name }}</li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
      <div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge text-white px-3 py-1 font-12" style="background-color: {{ $product->fragranceProfile?->color_badge ?? '#6c757d' }};">
            {{ $product->fragranceProfile?->name ?? 'Fragrance' }}
          </span>
          <span class="badge bg-white text-secondary border font-12">
            @if($product->gender === 'male')
              <i class="fas fa-mars text-primary me-1"></i> Pria
            @elseif($product->gender === 'female')
              <i class="fas fa-venus text-danger me-1"></i> Wanita
            @else
              <i class="fas fa-genderless text-success me-1"></i> Unisex
            @endif
          </span>
          <span class="badge bg-light text-muted border font-12">
            <code>{{ $product->product_code }}</code>
          </span>
        </div>
        <h1 class="fw-bold mb-1 text-dark">{{ $product->name }}</h1>
        @if($product->inspirationBrand)
          <div class="lead text-muted fs-6 fst-italic">
            <i class="fas fa-sparkles text-warning me-1"></i> Terinspirasi dari: <strong>{{ $product->inspirationBrand->name }}</strong>
          </div>
        @endif
      </div>
      <div>
        <span class="text-muted font-12 d-block">Harga Acuan Eceran</span>
        <span class="fs-2 fw-bold text-primary">Rp {{ number_format((float) $product->retail_price, 0, ',', '.') }}</span>
        <span class="text-muted font-13">/ {{ $product->baseUnit?->symbol ?? 'ml' }}</span>
      </div>
    </div>
  </div>
</div>

<div class="container pb-5" data-aos="fade-up">
  <div class="row g-4">
    <!-- Main Left Column -->
    <div class="col-lg-7">
      <!-- Karakter & Piramida Aroma -->
      <div class="pyramid-box mb-4">
        <h4 class="fw-bold mb-3 text-dark">
          <i class="fas fa-layer-group text-primary me-2"></i> Piramida Aroma (Olfactory Notes)
        </h4>
        <p class="text-muted font-13 mb-4">
          Struktur aroma racikan ini tersusun atas tiga tingkatan wangi yang mengalir harmonis sepanjang hari:
        </p>

        <!-- Top Notes -->
        <div class="pyramid-tier">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="fw-bold text-primary font-13"><i class="fas fa-wind me-1"></i> Top Notes (Aroma Pembuka - 15 Menit Pertama)</span>
            <span class="badge bg-primary-subtle text-primary font-10">Sensasi Segar</span>
          </div>
          <p class="mb-0 text-dark font-14">
            {{ $product->top_notes ?: 'Segar, citrus, dan sentuhan aromatik alami' }}
          </p>
        </div>

        <!-- Middle / Heart Notes -->
        <div class="pyramid-tier heart">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="fw-bold text-danger font-13"><i class="fas fa-heart me-1"></i> Heart Notes (Jantung Aroma - 2 s/d 4 Jam)</span>
            <span class="badge bg-danger-subtle text-danger font-10">Karakter Utama</span>
          </div>
          <p class="mb-0 text-dark font-14">
            {{ $product->middle_notes ?: 'Floral harmonis dan rempah eksotis' }}
          </p>
        </div>

        <!-- Base Notes -->
        <div class="pyramid-tier base">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="fw-bold text-purple font-13" style="color: #8b5cf6;"><i class="fas fa-feather-alt me-1"></i> Base Notes (Jejak Aroma - Bertahan 8+ Jam)</span>
            <span class="badge bg-purple-subtle font-10" style="color: #8b5cf6;">Daya Tahan</span>
          </div>
          <p class="mb-0 text-dark font-14">
            {{ $product->base_notes ?: 'Woody tahan lama, ambergris, dan white musk' }}
          </p>
        </div>
      </div>

      <!-- Deskripsi Aroma -->
      <div class="card shadow-sm border-0 rounded-4 mb-4 p-4">
        <h4 class="fw-bold mb-3 text-dark"><i class="fas fa-align-left text-primary me-2"></i> Deskripsi & Karakter Aroma</h4>
        <div class="text-secondary font-14 lh-lg">
          @if(!empty($product->description))
            {!! nl2br(e($product->description)) !!}
          @else
            <p>Parfum ini diformulasikan menggunakan bibit murni konsentrat tinggi dari produsen internasional pilihan. Menghadirkan wangi yang tahan lama, proyeksi kuat (*sillage* optimal), serta tidak meninggalkan noda pada pakaian saat disemprotkan dengan rasio racikan yang tepat.</p>
          @endif
        </div>
      </div>

      <!-- Tier Pricing Table (Grosir B2B) if available -->
      @if($product->tierPrices && $product->tierPrices->isNotEmpty())
        <div class="card shadow-sm border-0 rounded-4 mb-4 p-4">
          <h5 class="fw-bold mb-2 text-dark"><i class="fas fa-tags text-success me-2"></i> Harga Grosir & Pembelian Bertingkat</h5>
          <p class="text-muted font-12 mb-3">Dapatkan harga khusus reseller untuk pembelian kuantitas lebih besar:</p>
          <div class="table-responsive">
            <table class="table table-sm table-striped font-13 mb-0">
              <thead class="bg-light">
                <tr>
                  <th>Jumlah Minimal</th>
                  <th>Kategori Pelanggan</th>
                  <th class="text-end">Harga per Unit</th>
                </tr>
              </thead>
              <tbody>
                @foreach($product->tierPrices as $tier)
                  <tr>
                    <td><strong>&ge; {{ number_format((float) $tier->min_quantity, 0) }}</strong> {{ $product->baseUnit?->symbol ?? 'unit' }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $tier->customer_type ?: 'Semua Reseller' }}</span></td>
                    <td class="text-end text-success fw-bold">Rp {{ number_format((float) $tier->price, 0, ',', '.') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif
    </div>

    <!-- Right Sidebar Column: Order CTA & Specs -->
    <div class="col-lg-5">
      <!-- WhatsApp Order Card -->
      <div class="card shadow-sm border-0 rounded-4 mb-4 p-4 bg-light border-start border-4 border-success">
        <div class="d-flex align-items-center mb-3">
          <div class="p-2 bg-success text-white rounded-circle me-3">
            <i class="fab fa-whatsapp fa-2x"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-0 text-dark">Pesan Langsung ke Kasir</h5>
            <span class="text-muted font-12">Respon Cepat & Konsultasi Racikan</span>
          </div>
        </div>

        <p class="text-muted font-13 mb-3">
          Ingin memesan racikan botol 30ml, 50ml, 100ml dengan perbandingan bibit Murni / Super, atau order kalengan 100ml, 500ml, 1000ml? Klik tombol di bawah untuk terhubung langsung:
        </p>

        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp-order w-100 py-3 shadow-sm d-flex align-items-center justify-content-center">
          <i class="fab fa-whatsapp fs-4 me-2"></i> Chat WhatsApp Sekarang
        </a>

        <div class="mt-3 text-center">
          <span class="font-11 text-muted">Nomor Resmi: <strong>+{{ $waPhone }}</strong></span>
        </div>
      </div>

      <!-- Spesifikasi Produk Card -->
      <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-info-circle text-primary me-2"></i> Spesifikasi & Detail</h5>
        <table class="table table-sm table-borderless font-13 mb-0">
          <tr>
            <td class="text-muted" width="40%">Kode Barang:</td>
            <td class="fw-bold"><code>{{ $product->product_code }}</code></td>
          </tr>
          <tr>
            <td class="text-muted">Tipe Produk:</td>
            <td>
              <span class="badge bg-light text-dark border">
                {{ $product->type === 'fragrance_oil' ? 'Bibit Parfum Murni' : 'Parfum Siap Pakai' }}
              </span>
            </td>
          </tr>
          <tr>
            <td class="text-muted">Produsen / Brand:</td>
            <td class="fw-bold">{{ $product->brand?->name ?? 'In-House Blend' }}</td>
          </tr>
          <tr>
            <td class="text-muted">Satuan Dasar:</td>
            <td>{{ $product->baseUnit?->name ?? 'Mililiter' }} ({{ $product->baseUnit?->symbol ?? 'ml' }})</td>
          </tr>
          <tr>
            <td class="text-muted">Ketersediaan Stok:</td>
            <td>
              @if((float) $product->stock_quantity > 0)
                <span class="badge bg-success-subtle text-success font-11">Stok Tersedia</span>
              @else
                <span class="badge bg-warning-subtle text-warning font-11">Pre-Order / Restock</span>
              @endif
            </td>
          </tr>
        </table>
      </div>
    </div>
  </div>

  <!-- Related Fragrances -->
  @if($relatedProducts->isNotEmpty())
    <div class="mt-5 pt-3 border-top">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h4 class="fw-bold mb-0 text-dark">Koleksi Aroma Serupa</h4>
          <p class="text-muted font-13 mb-0">Pilihan parfum lain dalam keluarga aroma {{ $product->fragranceProfile?->name ?? 'yang sama' }}</p>
        </div>
        <a href="{{ route('catalog.perfume.index', ['profile' => $product->fragrance_profile_id]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
          Lihat Semua <i class="fas fa-chevron-right ms-1"></i>
        </a>
      </div>

      <div class="row g-3">
        @foreach($relatedProducts as $rel)
          <div class="col-md-3 col-sm-6">
            <div class="related-card p-3 h-100 d-flex flex-column justify-content-between">
              <div>
                <span class="badge text-white font-10 px-2 py-1 mb-2" style="background-color: {{ $rel->fragranceProfile?->color_badge ?? '#6c757d' }};">
                  {{ $rel->fragranceProfile?->name ?? 'Parfum' }}
                </span>
                <h6 class="fw-bold mb-1">
                  <a href="{{ route('catalog.perfume.show', ['slug' => $rel->slug]) }}" class="text-dark text-decoration-none">
                    {{ $rel->name }}
                  </a>
                </h6>
                <div class="font-11 text-muted mb-2">{{ $rel->brand?->name ?? 'Blend' }}</div>
              </div>
              <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                <span class="fw-bold text-primary font-13">Rp {{ number_format((float) $rel->retail_price, 0, ',', '.') }}</span>
                <a href="{{ route('catalog.perfume.show', ['slug' => $rel->slug]) }}" class="btn btn-outline-secondary btn-sm py-0 px-2 font-11">
                  Lihat
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection
