@extends('main')

@section('title', $title)

@push('styles')
<style>
  .perfume-hero {
    background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
    color: #fff;
    padding: 70px 0 40px;
    border-radius: 0 0 24px 24px;
    margin-bottom: 40px;
  }
  .perfume-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
  }
  .perfume-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    border-color: #cbd5e1;
  }
  .notes-badge {
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 12px;
    background-color: #f1f5f9;
    color: #475569;
    display: inline-block;
    margin: 2px 2px;
  }
  .btn-whatsapp-order {
    background-color: #25D366;
    color: #fff;
    font-weight: 600;
    border-radius: 8px;
    transition: background-color 0.2s;
  }
  .btn-whatsapp-order:hover {
    background-color: #1ebe5d;
    color: #fff;
  }
</style>
@endpush

@section('content')
<div class="perfume-hero text-center">
  <div class="container" data-aos="fade-up">
    <span class="badge bg-primary px-3 py-2 rounded-pill mb-3 text-uppercase letter-spacing-1 font-12">
      <i class="fas fa-gem me-1"></i> Koleksi Bibit & Racikan Parfum Eksklusif
    </span>
    <h1 class="fw-bold mb-3">Eksplorasi Katalog Aroma & Parfum</h1>
    <p class="lead opacity-90 mx-auto" style="max-width: 680px;">
      Temukan racikan aroma favorit Anda, bibit murni konsentrat tinggi dari produsen internasional ternama, serta paket grosir untuk bisnis parfum Anda.
    </p>

    <!-- Search Box in Hero -->
    <div class="row justify-content-center mt-4">
      <div class="col-lg-8">
        <form method="GET" action="{{ route('catalog.perfume.index') }}" class="input-group input-group-lg shadow-sm">
          <input type="text" name="q" value="{{ $search }}" class="form-control border-0" placeholder="Cari nama aroma, inspirasi merk, top notes, atau kode..." aria-label="Cari aroma">
          <button class="btn btn-primary px-4 fw-bold" type="submit">
            <i class="fas fa-search me-1"></i> Cari
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="container pb-5" data-aos="fade-up">
  <!-- Filter & Sorting Controls -->
  <div class="card shadow-sm border-0 rounded-4 mb-4 bg-light">
    <div class="card-body p-3">
      <form method="GET" action="{{ route('catalog.perfume.index') }}" class="row g-2 align-items-center">
        @if(!empty($search))
          <input type="hidden" name="q" value="{{ $search }}">
        @endif
        
        <div class="col-md-3 col-sm-6">
          <label class="form-label font-11 text-muted text-uppercase fw-bold mb-1">Produsen / Brand</label>
          <select name="brand" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Brand Bibit --</option>
            @foreach($brands as $b)
              <option value="{{ $b->id }}" {{ $selectedBrand == $b->id ? 'selected' : '' }}>{{ $b->name }} ({{ $b->origin_country ?? 'Global' }})</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3 col-sm-6">
          <label class="form-label font-11 text-muted text-uppercase fw-bold mb-1">Keluarga Aroma (Family)</label>
          <select name="profile" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Karakter Wangi --</option>
            @foreach($profiles as $p)
              <option value="{{ $p->id }}" {{ $selectedProfile == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3 col-sm-6">
          <label class="form-label font-11 text-muted text-uppercase fw-bold mb-1">Target Gender</label>
          <select name="gender" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="all" {{ $selectedGender === 'all' ? 'selected' : '' }}>Semua Gender</option>
            <option value="unisex" {{ $selectedGender === 'unisex' ? 'selected' : '' }}>Unisex</option>
            <option value="male" {{ $selectedGender === 'male' ? 'selected' : '' }}>Pria (Men)</option>
            <option value="female" {{ $selectedGender === 'female' ? 'selected' : '' }}>Wanita (Women)</option>
          </select>
        </div>

        <div class="col-md-2 col-sm-6">
          <label class="form-label font-11 text-muted text-uppercase fw-bold mb-1">Tipe Produk</label>
          <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="all" {{ $selectedType === 'all' ? 'selected' : '' }}>Semua Tipe</option>
            <option value="fragrance_oil" {{ $selectedType === 'fragrance_oil' ? 'selected' : '' }}>Bibit Murni</option>
            <option value="finished_perfume" {{ $selectedType === 'finished_perfume' ? 'selected' : '' }}>Parfum Jadi</option>
          </select>
        </div>

        <div class="col-md-1 col-sm-12 text-end d-flex align-items-end">
          <a href="{{ route('catalog.perfume.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Reset Filter">
            <i class="fas fa-undo"></i>
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Active Filter Notification -->
  @if(!empty($search) || !empty($selectedBrand) || !empty($selectedProfile) || (!empty($selectedGender) && $selectedGender !== 'all'))
    <div class="d-flex align-items-center justify-content-between mb-3 px-1">
      <span class="text-muted font-13">
        Menampilkan hasil pencarian & filter untuk: <strong>{{ $products->total() }} aroma ditemukan</strong>
      </span>
      <a href="{{ route('catalog.perfume.index') }}" class="text-danger font-12 text-decoration-none">
        <i class="fas fa-times-circle me-1"></i> Bersihkan Filter
      </a>
    </div>
  @endif

  <!-- Products Grid -->
  <div class="row g-4">
    @forelse($products as $product)
      @php
        $waOrderText = urlencode(
          "Halo Admin Salim Perfume,\n\n" .
          "Saya ingin order / tanya stok parfum berikut:\n" .
          "- Nama Aroma: {$product->name}\n" .
          "- Kode: {$product->product_code}\n" .
          "- Brand Bibit: " . ($product->brand?->name ?? 'In-House') . "\n" .
          "- Harga Acuan: Rp " . number_format((float) $product->retail_price, 0, ',', '.') . " / " . ($product->baseUnit?->symbol ?? 'ml') . "\n\n" .
          "Mohon info racikan & ketersediaannya. Terima kasih!"
        );
        $itemWaUrl = "https://api.whatsapp.com/send?phone={$waPhone}&text={$waOrderText}";
      @endphp
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="perfume-card h-100 d-flex flex-column justify-content-between p-4">
          <div>
            <!-- Badges Header -->
            <div class="d-flex justify-content-between align-items-start mb-2">
              <span class="badge text-white font-11 px-2 py-1" style="background-color: {{ $product->fragranceProfile?->color_badge ?? '#6c757d' }};">
                <i class="fas fa-wind me-1"></i> {{ $product->fragranceProfile?->name ?? 'Koleksi Aroma' }}
              </span>
              <span class="badge bg-light text-secondary border font-11">
                @if($product->gender === 'male')
                  <i class="fas fa-mars text-primary me-1"></i> Pria
                @elseif($product->gender === 'female')
                  <i class="fas fa-venus text-danger me-1"></i> Wanita
                @else
                  <i class="fas fa-genderless text-success me-1"></i> Unisex
                @endif
              </span>
            </div>

            <!-- Product Code & Inspiration -->
            <div class="text-muted font-11 mb-1">
              <code>{{ $product->product_code }}</code> • {{ $product->brand?->name ?? 'Premium Blend' }}
            </div>

            <h4 class="fw-bold mb-2">
              <a href="{{ route('catalog.perfume.show', ['slug' => $product->slug]) }}" class="text-dark text-decoration-none">
                {{ $product->name }}
              </a>
            </h4>

            @if($product->inspirationBrand)
              <div class="font-12 text-muted fst-italic mb-3">
                <i class="fas fa-sparkles text-warning me-1"></i> Inspirasi: {{ $product->inspirationBrand->name }}
              </div>
            @endif

            <!-- Olfactory Notes Pills -->
            <div class="mb-3">
              @if(!empty($product->top_notes))
                <div><span class="font-10 text-muted fw-bold">Top:</span> <span class="notes-badge">{{ Str::limit($product->top_notes, 35) }}</span></div>
              @endif
              @if(!empty($product->middle_notes))
                <div><span class="font-10 text-muted fw-bold">Heart:</span> <span class="notes-badge">{{ Str::limit($product->middle_notes, 35) }}</span></div>
              @endif
              @if(!empty($product->base_notes))
                <div><span class="font-10 text-muted fw-bold">Base:</span> <span class="notes-badge">{{ Str::limit($product->base_notes, 35) }}</span></div>
              @endif
            </div>

            @if($product->description)
              <p class="text-muted font-12 mb-3">
                {{ Str::limit(strip_tags($product->description), 85) }}
              </p>
            @endif
          </div>

          <!-- Bottom Action Area -->
          <div class="pt-3 border-top mt-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <span class="font-11 text-muted d-block">Harga Eceran</span>
                <span class="fw-bold fs-5 text-primary">Rp {{ number_format((float) $product->retail_price, 0, ',', '.') }}</span>
                <span class="font-11 text-muted">/ {{ $product->baseUnit?->symbol ?? 'ml' }}</span>
              </div>
              <a href="{{ route('catalog.perfume.show', ['slug' => $product->slug]) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                Detail <i class="fas fa-arrow-right ms-1"></i>
              </a>
            </div>

            <a href="{{ $itemWaUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp-order w-100 py-2 d-flex align-items-center justify-content-center">
              <i class="fab fa-whatsapp fs-5 me-2"></i> Pesan via WhatsApp
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 py-5 text-center" data-aos="fade-up">
        <div class="p-5 border rounded-4 bg-light">
          <i class="fas fa-search-minus fa-3x text-muted mb-3"></i>
          <h4 class="fw-bold text-dark">Aroma Tidak Ditemukan</h4>
          <p class="text-muted">Tidak ada produk atau bibit parfum yang sesuai dengan kriteria pencarian dan filter Anda.</p>
          <a href="{{ route('catalog.perfume.index') }}" class="btn btn-primary mt-2">
            <i class="fas fa-redo me-1"></i> Tampilkan Semua Koleksi Aroma
          </a>
        </div>
      </div>
    @endforelse
  </div>

  <!-- Pagination -->
  @if($products->hasPages())
    <div class="d-flex justify-content-center mt-5">
      {{ $products->links() }}
    </div>
  @endif
</div>
@endsection
