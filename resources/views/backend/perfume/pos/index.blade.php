@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .pos-content-wrapper {
    min-height: calc(100vh - 56px) !important;
    padding-bottom: 24px !important;
  }
  .pos-page-content {
    padding-top: 14px;
    padding-bottom: 12px;
  }
  .bootstrap-select > .dropdown-menu {
    z-index: 1080;
  }

  /* Header Bar POS */
  .pos-customer-picker {
    min-width: 0;
  }
  .pos-customer-option {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    max-width: 100%;
    min-width: 0;
    vertical-align: middle;
  }
  .pos-customer-option .pos-customer-avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    flex: 0 0 22px;
    border-radius: 50%;
    object-fit: cover;
    background: #e2e8f0;
    color: #475569;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    overflow: hidden;
  }
  .pos-customer-option .pos-customer-avatar-initial {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #1d4ed8;
  }
  .pos-customer-option .pos-customer-name {
    font-weight: 600;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .pos-customer-option .pos-customer-phone {
    flex: 0 0 auto;
    color: #94a3b8;
    font-size: 11px;
    white-space: nowrap;
  }
  .pos-header-bar {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: #fff;
    padding: 12px 18px;
    border-radius: 12px;
    margin-bottom: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, .16);
  }
  .pos-header-brand {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }
  .pos-header-brand h5 {
    font-size: 16px;
    letter-spacing: .01em;
  }
  .pos-meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.2;
  }
  .pos-meta-chip.cashier {
    background: rgba(255, 255, 255, .14);
    color: #f8fafc;
  }
  .pos-meta-chip.store {
    background: rgba(250, 204, 21, .16);
    color: #fde68a;
    border: 1px solid rgba(250, 204, 21, .38);
  }
  .pos-meta-chip.store .store-code {
    color: rgba(253, 230, 138, .75);
    font-weight: 500;
  }
  .pos-shortcuts {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 12px;
    color: #cbd5e1;
  }
  .pos-shortcuts span {
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .pos-shortcuts kbd {
    background: rgba(255, 255, 255, .12);
    color: #f8fafc;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    border: 1px solid rgba(255, 255, 255, .2);
  }
  .pos-header-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
  }
  .pos-header-actions .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 13px;
    border-radius: 8px;
  }

  /* Toolbar pencarian & filter katalog */
  .pos-filter-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 12px;
    box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
  }
  .pos-search-group .input-group-text {
    background: #fff;
    border-color: #cbd5e1;
    border-right: 0;
    border-radius: 8px 0 0 8px;
    color: #64748b;
  }
  .pos-search-group .form-control {
    min-height: 40px;
    border-color: #cbd5e1;
    border-left: 0;
    font-size: 13.5px;
  }
  .pos-search-group .form-control:focus {
    box-shadow: none;
    border-color: #cbd5e1;
  }
  .pos-search-group .input-group:focus-within {
    border-radius: 8px;
    box-shadow: 0 0 0 .16rem rgba(99, 102, 241, .2);
  }
  .pos-search-group .input-group:focus-within .input-group-text,
  .pos-search-group .input-group:focus-within .form-control,
  .pos-search-group .input-group:focus-within .btn {
    border-color: #6366f1;
  }
  .pos-search-group #btn-clear-pos-search {
    border-color: #cbd5e1;
    border-radius: 0 8px 8px 0;
    background: #fff;
    color: #64748b;
  }
  .pos-search-group #btn-clear-pos-search:hover {
    background: #f1f5f9;
    color: #0f172a;
  }

  /* Bootstrap-select polish di workspace & modal POS */
  .pos-page-content .bootstrap-select > .dropdown-toggle,
  .pos-modal .bootstrap-select > .dropdown-toggle {
    background-color: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    min-height: 40px;
    padding: 7px 12px;
    font-size: 13.5px;
    color: #1e293b;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .pos-cart-header .bootstrap-select > .dropdown-toggle,
  .pos-modal .bootstrap-select > .dropdown-toggle {
    min-height: 36px;
    padding: 5px 10px;
    font-size: 13px;
    border-radius: 6px;
  }
  .pos-page-content .bootstrap-select > .dropdown-toggle:focus,
  .pos-page-content .bootstrap-select.show > .dropdown-toggle,
  .pos-modal .bootstrap-select > .dropdown-toggle:focus,
  .pos-modal .bootstrap-select.show > .dropdown-toggle {
    border-color: #6366f1;
    box-shadow: 0 0 0 .16rem rgba(99, 102, 241, .2);
    outline: none !important;
  }
  .pos-page-content .bootstrap-select .filter-option-inner-inner,
  .pos-modal .bootstrap-select .filter-option-inner-inner {
    color: #1e293b;
  }

  /* Sub-bar Racik & Counter */
  .pos-subbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
  }
  #btn-modal-racik {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 13.5px;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(37, 99, 235, .24);
  }
  .pos-count-pill {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 600;
  }

  /* Grid Produk */
  .pos-products-scroll {
    max-height: calc(100vh - 285px);
    min-height: 360px;
    overflow-y: auto;
    padding: 2px 4px 8px 2px;
  }
  .pos-card-product {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px;
    background: #fff;
    cursor: pointer;
    transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 10px;
    user-select: none;
  }
  .pos-card-product:hover {
    border-color: #6366f1;
    box-shadow: 0 6px 16px rgba(99, 102, 241, .14);
    transform: translateY(-2px);
  }
  .pos-card-product.is-out {
    opacity: .68;
    background: #f8fafc;
  }
  .pos-card-product .prod-top-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    margin-bottom: 6px;
  }
  .pos-card-product .prod-sku {
    font-size: 11px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    background: #f1f5f9;
    color: #475569;
    padding: 2px 6px;
    border-radius: 4px;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .pos-card-product .prod-name {
    font-weight: 700;
    font-size: 13.5px;
    color: #0f172a;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 36px;
  }
  .pos-card-product .prod-brand {
    font-size: 11.5px;
    color: #64748b;
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .pos-card-product .prod-footer {
    padding-top: 8px;
    border-top: 1px dashed #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .pos-card-product .prod-price {
    font-weight: 800;
    color: #059669;
    font-size: 14px;
  }
  .pos-card-product .prod-stock-pill {
    font-size: 11px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #475569;
  }
  .pos-card-product .prod-stock-pill.low {
    background: #fef3c7;
    color: #b45309;
  }
  .pos-card-product .prod-stock-pill.out {
    background: #fee2e2;
    color: #b91c1c;
  }

  /* Panel Keranjang Kasir */
  .pos-cart-panel {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    height: calc(100vh - 175px);
    min-height: 540px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, .07);
    overflow: hidden;
  }
  .pos-cart-header {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 12px 14px;
  }
  .pos-cart-header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    gap: 8px;
  }
  .pos-cart-title {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 7px;
  }
  .pos-cart-items {
    flex: 1;
    overflow-y: auto;
    padding: 10px 14px;
  }
  .pos-cart-row {
    border: 1px solid #f1f5f9;
    background: #fff;
    border-radius: 9px;
    padding: 10px 12px;
    margin-bottom: 8px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    transition: border-color .15s ease;
  }
  .pos-cart-row:hover {
    border-color: #cbd5e1;
  }
  .pos-cart-row:last-child {
    margin-bottom: 0;
  }
  .pos-qty-stepper {
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .pos-qty-stepper .btn {
    width: 28px;
    height: 28px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-weight: 700;
  }
  .pos-qty-stepper .input-item-qty {
    width: 52px;
    height: 28px;
    padding: 2px 4px;
    font-size: 13px;
    font-weight: 700;
    border-radius: 6px;
  }
  .pos-cart-footer {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    padding: 14px 16px;
  }
  .pos-total-box {
    background: #eef2ff;
    border: 1px solid #c7d2fe;
    border-radius: 10px;
    padding: 10px 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    margin-bottom: 12px;
  }
  .grand-total-display {
    font-size: 23px;
    font-weight: 800;
    color: #3730a3;
    line-height: 1.1;
  }
  .pos-cart-footer .btn-action-pos {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 14px;
    font-weight: 700;
    padding: 10px 14px;
    border-radius: 9px;
  }

  /* Quick cash pills & payment pills */
  .btn-quick-cash {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 7px;
    font-size: 12.5px;
    cursor: pointer;
    transition: all .15s ease;
  }
  .btn-quick-cash:hover {
    background: #e2e8f0;
    border-color: #94a3b8;
    color: #0f172a;
  }
  #payment-tabs {
    background: #f1f5f9;
    padding: 4px;
    border-radius: 9px;
    gap: 4px;
  }
  #payment-tabs .nav-link {
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 700;
    color: #475569;
    padding: 7px 10px;
  }
  #payment-tabs .nav-link.active {
    background: #16a34a;
    color: #fff;
    box-shadow: 0 2px 6px rgba(22, 163, 74, .28);
  }

  /* Responsive adjustments */
  @media (max-width: 991.98px) {
    .pos-products-scroll {
      max-height: 440px;
      min-height: 240px;
    }
    .pos-cart-panel {
      height: auto;
      min-height: 420px;
      margin-top: 14px;
    }
    .pos-cart-items {
      max-height: 300px;
    }
  }
</style>
@endpush

@section('content')
<div class="content-wrapper pos-content-wrapper">
  <div class="page-content pos-page-content fade-in-up">
    <!-- Header Bar POS -->
    <div class="pos-header-bar">
      <div class="pos-header-brand">
        <h5 class="mb-0 text-white font-weight-bold d-flex align-items-center">
          <i class="fas fa-cash-register me-2 text-warning"></i> {{ $storeName }}
        </h5>
        <span class="pos-meta-chip cashier">
          <i class="fas fa-user-circle"></i> {{ auth()->user()->user_name ?? 'Admin' }}
        </span>
        @if($currentLocation)
          <span class="pos-meta-chip store" id="badge-pos-store" title="{{ __('perfume.text_location') }}">
            <i class="fas fa-store"></i> {{ __('perfume.text_store') }}: {{ $currentLocation->name }}
            <span class="store-code">({{ $currentLocation->code }})</span>
          </span>
        @endif
        @if($activeShift)
          <span class="badge badge-success px-2 py-1" id="badge-shift-status">
            <i class="fas fa-unlock me-1"></i> Shift #{{ $activeShift->shift_no }}
          </span>
        @else
          <span class="badge badge-danger px-2 py-1" id="badge-shift-status">
            <i class="fas fa-lock me-1"></i> Shift Ditutup
          </span>
        @endif
      </div>

      <div class="pos-shortcuts d-none d-xl-flex">
        <span><kbd>F2</kbd> Cari</span>
        <span><kbd>F4</kbd> Racik</span>
        <span><kbd>F8</kbd> Tahan</span>
        <span><kbd>F9</kbd> Pulihkan</span>
        <span><kbd>F10</kbd> Bayar</span>
      </div>

      <div class="pos-header-actions">
        <button type="button" class="btn btn-info text-white d-none" id="btn-recall-bill" title="Pulihkan Nota Ditahan (F9)">
          <i class="fas fa-rotate-left"></i> Pulihkan Nota (F9)
        </button>
        @if($activeShift)
          <button type="button" class="btn btn-warning text-dark" id="btn-close-shift">
            <i class="fas fa-sign-out-alt"></i> Tutup Shift
          </button>
        @else
          <button type="button" class="btn btn-success" id="btn-open-shift">
            <i class="fas fa-key"></i> Buka Shift Kasir
          </button>
        @endif
        <button type="button" class="btn btn-outline-light" id="btn-history-orders" title="Riwayat Transaksi">
          <i class="fas fa-history"></i> Riwayat
        </button>
      </div>
    </div>

    <!-- Main Workspace POS: Kiri Katalog Produk, Kanan Keranjang Kasir -->
    <div class="row g-3 align-items-start">
      <!-- Kolom Kiri: Pencarian, Kategori, & Grid Produk -->
      <div class="col-lg-7 col-xl-8">
        <!-- Search & Filter Bar -->
        <div class="pos-filter-card">
          <div class="row g-2 align-items-center">
            <div class="col-md-8">
              <div class="pos-search-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-search"></i></span>
                  <input type="text" id="pos-search-input" class="form-control" placeholder="{{ __('perfume.text_quick_search_placeholder') }}" autocomplete="off">
                  <button type="button" id="btn-clear-pos-search" class="btn btn-outline-secondary" title="Bersihkan pencarian">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <select id="pos-type-filter" class="selectpicker form-control" data-width="100%" title="Semua Kategori">
                <option value="all">Semua Kategori</option>
                <option value="fragrance_oil">Bibit Parfum (Murni)</option>
                <option value="finished_perfume">Parfum Siap Pakai</option>
                <option value="bottle">Botol &amp; Kemasan</option>
                <option value="solvent">Pelarut &amp; Campuran</option>
                <option value="accessory">Aksesoris</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Quick Action Bar: Racik Parfum Custom & Product Count -->
        <div class="pos-subbar">
          <button type="button" class="btn btn-primary" id="btn-modal-racik">
            <i class="fas fa-flask"></i> Racik Parfum Custom (F4)
          </button>
          <span class="pos-count-pill" id="products-count-label">
            <i class="fas fa-boxes-stacked me-1 text-primary"></i> Menampilkan {{ $popularProducts->count() }} produk cepat
          </span>
        </div>

        <!-- Grid Produk -->
        <div class="pos-products-scroll">
          <div class="row row-cols-2 row-cols-sm-3 row-cols-xl-4 g-2" id="pos-products-grid">
            @forelse($popularProducts as $prod)
              @php
                $stockVal = (float) $prod->stock_quantity;
                $stockClass = $stockVal <= 0 ? 'out' : ($stockVal <= 10 ? 'low' : '');
                $typeBadge = match($prod->type) {
                    'fragrance_oil' => ['Bibit', 'badge-info'],
                    'finished_perfume' => ['Parfum', 'badge-primary'],
                    'bottle' => ['Botol', 'badge-success'],
                    'solvent' => ['Pelarut', 'badge-warning'],
                    default => ['Aksesoris', 'badge-secondary'],
                };
              @endphp
              <div class="col">
                <div class="pos-card-product btn-add-product {{ $stockVal <= 0 ? 'is-out' : '' }}"
                     data-id="{{ $prod->id }}"
                     data-code="{{ $prod->product_code }}"
                     data-name="{{ $prod->name }}"
                     data-price="{{ (float) $prod->retail_price }}"
                     data-stock="{{ $stockVal }}"
                     data-unit="{{ $prod->unit_symbol ?? 'pcs' }}">
                  <div>
                    <div class="prod-top-meta">
                      <span class="prod-sku" title="{{ $prod->product_code }}">{{ $prod->product_code }}</span>
                      <span class="badge {{ $typeBadge[1] }}" style="font-size: 10px;">{{ $typeBadge[0] }}</span>
                    </div>
                    <div class="prod-name" title="{{ $prod->name }}">{{ $prod->name }}</div>
                  </div>
                  <div class="prod-footer">
                    <div class="prod-price">Rp {{ number_format((float) $prod->retail_price, 0, ',', '.') }}</div>
                    <div class="prod-stock-pill {{ $stockClass }}">
                      {{ number_format($stockVal, 0, ',', '.') }} {{ $prod->unit_symbol ?? 'pcs' }}
                    </div>
                  </div>
                </div>
              </div>
            @empty
              <div class="col-12">
                <div class="card border-0 shadow-sm p-5 text-center text-muted">
                  <i class="fas fa-box-open fa-2x mb-2"></i>
                  <div>Belum ada produk aktif yang tersedia.</div>
                </div>
              </div>
            @endforelse
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Keranjang Kasir -->
      <div class="col-lg-5 col-xl-4">
        <div class="pos-cart-panel">
          <!-- Cart Header: Title & Customer Selector -->
          <div class="pos-cart-header">
            <div class="pos-cart-header-top">
              <div class="pos-cart-title">
                <i class="fas fa-shopping-cart text-primary"></i>
                <span>Keranjang Kasir</span>
                <span class="badge badge-primary" id="cart-item-count">0 item</span>
              </div>
              <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2" id="btn-clear-cart" title="Kosongkan Keranjang">
                <i class="fas fa-trash-alt me-1"></i> Kosongkan
              </button>
            </div>
            <div class="d-flex align-items-stretch gap-2">
              <div class="flex-grow-1 pos-customer-picker">
                <select id="pos-customer-select" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="6" data-live-search-placeholder="Cari nama / telepon pelanggan...">
                  @php
                    $generalCustomerContent = '<span class="pos-customer-option">'
                      . '<span class="pos-customer-avatar pos-customer-avatar-initial"><i class="fas fa-user"></i></span>'
                      . '<span class="pos-customer-name">Pelanggan Umum (Retail)</span>'
                      . '</span>';
                  @endphp
                  <option value="" data-content="{{ $generalCustomerContent }}">Pelanggan Umum (Retail)</option>
                  @foreach($customers as $c)
                    @php
                      $customerImage = !empty($c->image) && \Illuminate\Support\Facades\Storage::disk('public')->exists($c->image)
                        ? \Illuminate\Support\Facades\Storage::url($c->image)
                        : (!empty($c->image) && file_exists(public_path($c->image)) ? asset($c->image) : null);
                      $customerInitial = mb_strtoupper(mb_substr(trim((string) $c->customer_name), 0, 1));
                      $customerPhone = trim((string) ($c->phone ?? ''));
                      $customerContent = '<span class="pos-customer-option">'
                        . ($customerImage
                            ? '<img src="' . e($customerImage) . '" alt="" class="pos-customer-avatar">'
                            : '<span class="pos-customer-avatar pos-customer-avatar-initial">' . e($customerInitial) . '</span>')
                        . '<span class="pos-customer-name">' . e((string) $c->customer_name) . '</span>'
                        . ($customerPhone !== '' ? '<span class="pos-customer-phone">' . e($customerPhone) . '</span>' : '')
                        . '</span>';
                    @endphp
                    <option value="{{ $c->customer_id }}" data-content="{{ $customerContent }}">{{ $c->customer_name }} {{ $customerPhone !== '' ? "({$customerPhone})" : '' }}</option>
                  @endforeach
                </select>
              </div>
              <button type="button" class="btn btn-primary flex-shrink-0 px-3" id="btn-add-customer" title="{{ __('perfume.text_pos_add_customer') }}" aria-label="{{ __('perfume.text_pos_add_customer') }}">
                <i class="fas fa-user-plus"></i>
              </button>
            </div>
          </div>

          <!-- Cart Items List -->
          <div class="pos-cart-items" id="pos-cart-items">
            <div class="text-center text-muted py-5" id="cart-empty-state">
              <i class="fas fa-shopping-basket fa-3x mb-3" style="color: #cbd5e1;"></i>
              <p class="font-13 mb-0">Keranjang kasir masih kosong.<br>Klik produk di sebelah kiri atau tekan <strong>Racik (F4)</strong>.</p>
            </div>
          </div>

          <!-- Cart Footer: Summary & Checkout Buttons -->
          <div class="pos-cart-footer">
            <div class="d-flex justify-content-between font-13 mb-2">
              <span class="text-muted">Subtotal</span>
              <span class="font-weight-bold text-dark" id="label-subtotal">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between align-items-center font-13 mb-2">
              <span class="text-muted">Diskon Nota</span>
              <div class="input-group input-group-sm" style="width: 145px;">
                <span class="input-group-text bg-white">Rp</span>
                <input type="text" inputmode="decimal" autocomplete="off" id="input-discount-total" class="form-control text-end font-weight-bold numeric-only" value="0">
              </div>
            </div>
            <div class="d-flex justify-content-between font-13">
              <span class="text-muted">Pajak (0%)</span>
              <span class="font-weight-bold text-dark" id="label-tax">Rp 0</span>
            </div>

            <div class="pos-total-box">
              <span class="small font-weight-bold text-uppercase" style="color: #4338ca; letter-spacing: .04em;">Total Tagihan</span>
              <div class="grand-total-display" id="label-grand-total">Rp 0</div>
            </div>

            <div class="row g-2">
              <div class="col-5">
                <button type="button" class="btn btn-outline-secondary w-100 btn-action-pos" id="btn-hold-bill">
                  <i class="fas fa-pause"></i> Tahan (F8)
                </button>
              </div>
              <div class="col-7">
                <button type="button" class="btn btn-success w-100 btn-action-pos shadow-sm" id="btn-checkout-modal">
                  <i class="fas fa-money-bill-wave"></i> Bayar (F10)
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MODAL TAMBAH PELANGGAN CEPAT -->
<div class="modal fade pos-modal" id="modal-add-customer" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <form id="form-add-customer">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title font-weight-bold font-15">
            <i class="fas fa-user-plus me-1"></i> {{ __('perfume.text_pos_add_customer_title') }}
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="add-customer-name" class="form-label font-weight-bold small mb-1">
              {{ __('customer.entry_name') }} <span class="text-danger">*</span>
            </label>
            <input type="text" id="add-customer-name" class="form-control" maxlength="90" required autocomplete="off">
          </div>
          <div class="mb-3">
            <label for="add-customer-phone" class="form-label font-weight-bold small mb-1">
              {{ __('customer.entry_phone') }}
            </label>
            <input type="text" id="add-customer-phone" class="form-control" autocomplete="off">
            <small class="text-muted">{{ __('customer.help_phone') }}</small>
          </div>
          <div class="mb-3">
            <label for="add-customer-email" class="form-label font-weight-bold small mb-1">
              {{ __('customer.entry_email') }}
            </label>
            <input type="email" id="add-customer-email" class="form-control" autocomplete="off">
            <small class="text-muted">{{ __('customer.help_email') }}</small>
          </div>
          <div>
            <label for="add-customer-address" class="form-label font-weight-bold small mb-1">
              {{ __('customer.entry_address') }}
            </label>
            <textarea id="add-customer-address" class="form-control" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('customer.button_cancel') }}</button>
          <button type="submit" class="btn btn-primary font-weight-bold" id="btn-save-customer">
            <i class="fas fa-save me-1"></i> {{ __('customer.button_save') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL RACIK PARFUM CUSTOM (F4) -->
<div class="modal fade pos-modal" id="modal-racik" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-flask me-2"></i> Kalkulator Racik Parfum Custom (F4)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6 border-end">
            <div class="mb-2">
              <label for="racik-bottle-id" class="form-label font-weight-bold small mb-1">1. Pilih Botol <span class="text-danger">*</span></label>
              <select id="racik-bottle-id" class="selectpicker form-control" data-container="body" data-width="100%" data-live-search="true" data-size="6" title="-- Pilih Botol --">
                <option value="">-- Pilih Botol --</option>
                @foreach($bottles as $b)
                  @php
                    $bottleCapacity = (float) ($b->capacity_ml ?? 0) > 0 ? (float) $b->capacity_ml : 30.0;
                  @endphp
                  <option value="{{ $b->id }}" data-price="{{ (float) $b->cost_price }}" data-stock="{{ (float) $b->stock_quantity }}" data-capacity="{{ $bottleCapacity }}">{{ $b->name }} (Rp {{ number_format((float) $b->cost_price, 0, ',', '.') }})</option>
                @endforeach
              </select>
            </div>

            <div class="mb-2">
              <label for="racik-capacity" class="form-label font-weight-bold small mb-1">Kapasitas Botol (ml) <span class="text-danger">*</span></label>
              <input type="text" inputmode="decimal" autocomplete="off" id="racik-capacity" class="form-control form-control-sm numeric-only" value="30">
            </div>

            <div class="mb-2">
              <label for="racik-bibit-id" class="form-label font-weight-bold small mb-1">2. Pilih Bibit Parfum <span class="text-danger">*</span></label>
              <select id="racik-bibit-id" class="selectpicker form-control" data-container="body" data-width="100%" data-live-search="true" data-size="6" title="-- Pilih Bibit Parfum --">
                <option value="">-- Pilih Bibit Parfum --</option>
                @foreach($bibits as $bib)
                  <option value="{{ $bib->id }}" data-name="{{ $bib->name }}" data-price="{{ (float) $bib->cost_price }}" data-stock="{{ (float) $bib->stock_quantity }}">{{ $bib->name }} (Rp {{ number_format((float) $bib->cost_price, 0, ',', '.') }}/ml)</option>
                @endforeach
              </select>
            </div>

            <div class="mb-2">
              <label for="racik-ratio" class="form-label font-weight-bold small mb-1">3. Rasio Racikan (Bibit : Pelarut) <span class="text-danger">*</span></label>
              <select id="racik-ratio" class="selectpicker form-control" data-container="body" data-width="100%">
                @foreach($ratios as $rKey => $rVal)
                  <option value="{{ $rKey }}" {{ $rKey === 'standard' ? 'selected' : '' }}>{{ $rVal['label'] }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-2" id="group-racik-solvent">
              <label for="racik-solvent-id" class="form-label font-weight-bold small mb-1">4. Pilih Campuran (Pelarut) <span class="text-danger">*</span></label>
              <select id="racik-solvent-id" class="selectpicker form-control" data-container="body" data-width="100%" data-live-search="true" data-size="6">
                @foreach($solvents as $sol)
                  <option value="{{ $sol->id }}" data-name="{{ $sol->name }}" data-price="{{ (float) $sol->cost_price }}" data-stock="{{ (float) $sol->stock_quantity }}">{{ $sol->name }} (Rp {{ number_format((float) $sol->cost_price, 0, ',', '.') }}/ml)</option>
                @endforeach
              </select>
            </div>

            <div class="row g-2">
              <div class="col-6">
                <label for="racik-qty-bottles" class="form-label font-weight-bold small mb-1">Jumlah Botol</label>
                <input type="text" inputmode="decimal" autocomplete="off" id="racik-qty-bottles" class="form-control form-control-sm numeric-only" value="1">
              </div>
              <div class="col-6">
                <label for="racik-markup" class="form-label font-weight-bold small mb-1">Markup Harga</label>
                <input type="text" inputmode="decimal" autocomplete="off" id="racik-markup" class="form-control form-control-sm numeric-only" value="2.0">
              </div>
            </div>
          </div>

          <!-- Kolom Preview Komposisi & Harga -->
          <div class="col-md-6">
            <div class="bg-light border p-3 rounded h-100">
              <h6 class="font-weight-bold text-dark mb-2 border-bottom pb-2">Komposisi Racikan Real-Time</h6>
              <table class="table table-sm font-13 mb-3">
                <tr>
                  <td class="text-muted">Bibit Parfum:</td>
                  <td class="text-end font-weight-bold" id="preview-bibit-qty">0 ml</td>
                </tr>
                <tr>
                  <td class="text-muted">Pelarut:</td>
                  <td class="text-end font-weight-bold" id="preview-solvent-qty">0 ml</td>
                </tr>
                <tr>
                  <td class="text-muted">Botol:</td>
                  <td class="text-end font-weight-bold" id="preview-bottle-qty">1 pcs</td>
                </tr>
                <tr class="border-top">
                  <td class="text-muted">Total HPP:</td>
                  <td class="text-end font-weight-bold text-secondary" id="preview-total-hpp">Rp 0</td>
                </tr>
                <tr class="table-success">
                  <td class="font-weight-bold">Harga Disarankan:</td>
                  <td class="text-end font-weight-bold text-success" id="preview-sell-price">Rp 0</td>
                </tr>
                <tr>
                  <td class="text-muted">Estimasi Margin:</td>
                  <td class="text-end font-weight-bold text-info" id="preview-margin">0%</td>
                </tr>
              </table>

              <div class="mb-2">
                <label for="racik-custom-price" class="form-label font-weight-bold small mb-1">Harga Jual Yang Dikenakan (Rp)</label>
                <div class="input-group">
                  <span class="input-group-text bg-white">Rp</span>
                  <input type="text" inputmode="decimal" autocomplete="off" id="racik-custom-price" class="form-control text-end font-weight-bold numeric-only" value="0">
                </div>
              </div>

              <div class="mb-2">
                <label for="racik-bottle-label" class="form-label font-weight-bold small mb-1">Label Stiker Botol (Opsional)</label>
                <input type="text" id="racik-bottle-label" class="form-control form-control-sm" placeholder="Contoh: Baccarat 540 Super 30ml">
              </div>

              <div id="racik-stock-warning" class="alert alert-danger py-2 px-3 small mb-0 d-none">
                <i class="fas fa-exclamation-triangle me-1"></i> Stok komponen tidak mencukupi!
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-primary font-weight-bold" id="btn-add-racik-to-cart">
          <i class="fas fa-cart-plus me-1"></i> Masukkan ke Keranjang
        </button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL CHECKOUT & PEMBAYARAN (F10) -->
<div class="modal fade pos-modal" id="modal-checkout" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-cash-register me-2"></i> Pembayaran Transaksi (F10)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center py-3 px-2 rounded mb-3" style="background: #eef2ff; border: 1px solid #c7d2fe;">
          <div class="text-uppercase font-weight-bold small" style="color: #4338ca; letter-spacing: .04em;">Total Yang Harus Dibayar</div>
          <h2 class="font-weight-bold mb-0 mt-1" style="color: #312e81;" id="checkout-grand-total">Rp 0</h2>
        </div>

        <!-- Tab Metode Pembayaran (Bootstrap 5) -->
        <ul class="nav nav-pills nav-justified mb-3" id="payment-tabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button type="button" class="nav-link active" id="tab-cash" data-bs-toggle="pill" data-bs-target="#pane-cash" role="tab" aria-controls="pane-cash" aria-selected="true">Tunai / Cash</button>
          </li>
          <li class="nav-item" role="presentation">
            <button type="button" class="nav-link" id="tab-qris" data-bs-toggle="pill" data-bs-target="#pane-qris" role="tab" aria-controls="pane-qris" aria-selected="false">QRIS</button>
          </li>
          <li class="nav-item" role="presentation">
            <button type="button" class="nav-link" id="tab-transfer" data-bs-toggle="pill" data-bs-target="#pane-transfer" role="tab" aria-controls="pane-transfer" aria-selected="false">Transfer</button>
          </li>
          <li class="nav-item" role="presentation">
            <button type="button" class="nav-link" id="tab-split" data-bs-toggle="pill" data-bs-target="#pane-split" role="tab" aria-controls="pane-split" aria-selected="false">Split</button>
          </li>
        </ul>

        <div class="tab-content">
          <!-- Pane Tunai -->
          <div class="tab-pane fade show active" id="pane-cash" role="tabpanel" aria-labelledby="tab-cash">
            <div class="mb-2">
              <label for="input-cash-paid" class="form-label font-weight-bold small mb-1">Uang Diterima (Rp)</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text bg-white">Rp</span>
                <input type="text" inputmode="decimal" autocomplete="off" id="input-cash-paid" class="form-control text-end font-weight-bold numeric-only" placeholder="0">
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <button type="button" class="btn-quick-cash" id="btn-exact-cash">Uang Pas</button>
              <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="50000">50.000</button>
              <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="100000">100.000</button>
              <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="200000">200.000</button>
              <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="500000">500.000</button>
            </div>
            <div class="p-3 rounded bg-light border d-flex justify-content-between align-items-center">
              <span class="font-weight-bold">Kembalian:</span>
              <span class="font-weight-bold text-success" style="font-size: 20px;" id="label-change-amount">Rp 0</span>
            </div>
          </div>

          <!-- Pane QRIS -->
          <div class="tab-pane fade" id="pane-qris" role="tabpanel" aria-labelledby="tab-qris">
            <div class="text-center py-2">
              <i class="fas fa-qrcode fa-3x text-primary mb-2"></i>
              <p class="small text-muted mb-3">Scan kode QRIS toko dengan aplikasi e-wallet / m-banking pelanggan.</p>
              <div class="text-start">
                <label for="input-qris-ref" class="form-label font-weight-bold small mb-1">Nomor Referensi Transaksi (Opsional)</label>
                <input type="text" id="input-qris-ref" class="form-control" placeholder="Contoh: RRN / No. Ref QRIS">
              </div>
            </div>
          </div>

          <!-- Pane Transfer -->
          <div class="tab-pane fade" id="pane-transfer" role="tabpanel" aria-labelledby="tab-transfer">
            <div class="mb-2">
              <label for="input-transfer-ref" class="form-label font-weight-bold small mb-1">Bank Tujuan / Referensi Transfer</label>
              <input type="text" id="input-transfer-ref" class="form-control" placeholder="Contoh: BCA - No. Ref 12345">
            </div>
          </div>

          <!-- Pane Split Payment -->
          <div class="tab-pane fade" id="pane-split" role="tabpanel" aria-labelledby="tab-split">
            <div class="mb-2">
              <label for="split-cash-amount" class="form-label font-weight-bold small mb-1">Porsi Tunai (Rp)</label>
              <div class="input-group">
                <span class="input-group-text bg-white">Rp</span>
                <input type="text" inputmode="decimal" autocomplete="off" id="split-cash-amount" class="form-control text-end numeric-only" value="0">
              </div>
            </div>
            <div class="mb-2">
              <label for="split-noncash-amount" class="form-label font-weight-bold small mb-1">Porsi Non-Tunai (QRIS / Transfer) (Rp)</label>
              <div class="input-group">
                <span class="input-group-text bg-white">Rp</span>
                <input type="text" inputmode="decimal" autocomplete="off" id="split-noncash-amount" class="form-control text-end numeric-only" value="0">
              </div>
            </div>
            <div>
              <label for="split-noncash-method" class="form-label font-weight-bold small mb-1">Metode Non-Tunai</label>
              <select id="split-noncash-method" class="selectpicker form-control" data-container="body" data-width="100%">
                <option value="qris">QRIS</option>
                <option value="transfer">Transfer Bank</option>
                <option value="card">Kartu Debit / Kredit</option>
              </select>
            </div>
          </div>
        </div>

        <div class="mt-3">
          <label for="input-order-notes" class="form-label font-weight-bold small mb-1">Catatan Transaksi (Opsional)</label>
          <input type="text" id="input-order-notes" class="form-control" placeholder="Contoh: Pelanggan minta botol dibungkus plastik">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success font-weight-bold px-4" id="btn-submit-payment">
          <i class="fas fa-check-circle me-1"></i> Selesaikan Transaksi
        </button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL BUKA SHIFT -->
<div class="modal fade pos-modal" id="modal-open-shift" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title font-weight-bold font-15"><i class="fas fa-key me-1"></i> Buka Shift Kasir</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="open-shift-cash" class="form-label font-weight-bold small mb-1">Modal Awal Laci Kas (Rp)</label>
          <div class="input-group">
            <span class="input-group-text bg-white">Rp</span>
            <input type="text" inputmode="decimal" autocomplete="off" id="open-shift-cash" class="form-control text-end font-weight-bold numeric-only" value="100000">
          </div>
          <small class="text-muted">Uang pecahan kecil untuk kembalian.</small>
        </div>
        <div>
          <label for="open-shift-notes" class="form-label font-weight-bold small mb-1">Catatan Shift (Opsional)</label>
          <input type="text" id="open-shift-notes" class="form-control" placeholder="Shift Pagi / Reguler">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success font-weight-bold" id="btn-submit-open-shift">Buka Shift</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL TUTUP SHIFT -->
<div class="modal fade pos-modal" id="modal-close-shift" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title font-weight-bold font-15"><i class="fas fa-sign-out-alt me-1"></i> Rekonsiliasi Tutup Shift Kasir</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="bg-light border p-3 rounded mb-3 small" id="close-shift-summary-box">
          <div class="d-flex justify-content-between mb-1">
            <span class="text-muted">Modal Awal Kas:</span>
            <span class="font-weight-bold" id="shift-summary-opening">Rp 0</span>
          </div>
          <div class="d-flex justify-content-between mb-1">
            <span class="text-muted">Total Penjualan Tunai:</span>
            <span class="font-weight-bold" id="shift-summary-cash-in">Rp 0</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Penjualan QRIS / Non-Tunai:</span>
            <span class="font-weight-bold" id="shift-summary-noncash">Rp 0</span>
          </div>
          <div class="d-flex justify-content-between border-top pt-2 font-weight-bold">
            <span>Total Kas Seharusnya Di Laci:</span>
            <span class="text-primary font-15" id="shift-summary-expected">Rp 0</span>
          </div>
        </div>

        <div class="mb-2">
          <label for="close-shift-actual" class="form-label font-weight-bold small mb-1">Uang Fisik Dihitung (Rp) <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-white">Rp</span>
            <input type="text" inputmode="decimal" autocomplete="off" id="close-shift-actual" class="form-control text-end font-weight-bold font-16 numeric-only" value="0">
          </div>
        </div>

        <div class="p-2 px-3 rounded border mb-3 d-flex justify-content-between align-items-center bg-white" id="box-cash-diff">
          <span class="small font-weight-bold">Selisih Kas Fisik:</span>
          <span class="font-weight-bold font-14" id="label-cash-diff">Rp 0</span>
        </div>

        <div>
          <label for="close-shift-notes" class="form-label font-weight-bold small mb-1">Catatan Penutupan</label>
          <input type="text" id="close-shift-notes" class="form-control" placeholder="Catatan selisih kas / serah terima">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-warning font-weight-bold text-dark" id="btn-submit-close-shift">Tutup &amp; Kunci Shift</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL RIWAYAT TRANSAKSI TERAKHIR -->
<div class="modal fade pos-modal" id="modal-orders-history" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title font-weight-bold font-15"><i class="fas fa-history me-1"></i> Riwayat Transaksi Shift Berjalan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
          <table class="table table-hover table-striped table-sm font-13 mb-0" id="table-orders-history">
            <thead class="bg-light sticky-top">
              <tr>
                <th class="ps-3">Jam</th>
                <th>No. Nota</th>
                <th>Pelanggan</th>
                <th class="text-end">Total</th>
                <th>Status</th>
                <th class="text-center pe-3">Aksi</th>
              </tr>
            </thead>
            <tbody id="tbody-orders-history">
              <tr><td colspan="6" class="text-center text-muted py-4">Memuat riwayat transaksi...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
  let cart = [];
  let heldCart = null;
  let expectedCashValue = 0;
  let currentShiftActive = {{ $activeShift ? 'true' : 'false' }};
  let cartReady = false;
  let cartSaveTimer = null;
  // Sementara: stok sistem sering belum sinkron, kasir tetap boleh menjual.
  const ignoreSystemStock = true;

  // Inisialisasi Bootstrap Select
  $('.selectpicker').selectpicker();

  // Pencarian pelanggan POS dilakukan server-side (AJAX) agar tidak memuat
  // seluruh pelanggan ke halaman. Dropdown awal hanya memuat 100 pelanggan
  // terbaru (dari server); saat kasir mengetik di kotak pencarian, hasil
  // diambil dari /admin/pos/customers/search lalu opsi <select> dibangun ulang
  // dari hasil tersebut. Opsi tetap berupa <option> DOM biasa sehingga
  // bootstrap-select menyinkronkan pilihan & nilai seperti semula — berbeda
  // dengan mode source.search bootstrap-select 1.14 yang tidak menyinkronkan
  // pilihan hasil pencarian ke <select> bila source.data tidak disetel.
  const $customerSelect = $('#pos-customer-select');
  const generalCustomerOptionData = { value: '', text: 'Pelanggan Umum (Retail)', content: '', tokens: '' };
  const initialCustomerOptions = [];
  let customerSearchTimer = null;
  let customerSearchSeq = 0;
  let customerSearchProgrammatic = false;

  if ($customerSelect.length) {
    const $generalOpt = $customerSelect.find('option[value=""]').first();
    if ($generalOpt.length) {
      generalCustomerOptionData.text = $generalOpt.text() || generalCustomerOptionData.text;
      generalCustomerOptionData.content = $generalOpt.attr('data-content') || '';
    }

    $customerSelect.find('option').each(function() {
      initialCustomerOptions.push({
        value: this.value,
        text: this.textContent,
        content: this.getAttribute('data-content') || '',
        tokens: this.getAttribute('data-tokens') || ''
      });
    });

    // "contains" agar hasil server (substring) tidak tersembunyi filter client;
    // tanpa virtual scroll agar daftar hasil pencarian selalu tampil utuh.
    $customerSelect.selectpicker('destroy').selectpicker({
      liveSearchStyle: 'contains',
      virtualScroll: false
    });

    bindCustomerServerSearch();
  }

  function customerOptionElement(o) {
    const $opt = $('<option>').val(o.value).text(o.text || '');
    if (o.content) $opt.attr('data-content', o.content);
    if (o.tokens) $opt.attr('data-tokens', o.tokens);
    return $opt;
  }

  // Bangun ulang opsi select pelanggan dari daftar yang diberikan, sambil
  // mempertahankan opsi "Pelanggan Umum" dan pelanggan yang sedang terpilih.
  function rebuildCustomerOptions(list) {
    const $sel = $('#pos-customer-select');
    if (!$sel.length) return;

    const selectedValue = $sel.val() || '';
    const $selectedClone = selectedValue
      ? $sel.find('option').filter(function() { return this.value === selectedValue; }).clone()
      : null;

    const hasGeneral = list.some(function(o) { return String(o.value) === ''; });

    $sel.empty();
    if (!hasGeneral) $sel.append(customerOptionElement(generalCustomerOptionData));
    list.forEach(function(o) { $sel.append(customerOptionElement(o)); });

    if (
      selectedValue &&
      $selectedClone && $selectedClone.length &&
      !$sel.find('option').filter(function() { return this.value === selectedValue; }).length
    ) {
      $sel.append($selectedClone);
    }
    if (selectedValue) $sel.val(selectedValue);

    $sel.selectpicker('refresh');

    const sp = $sel.data('selectpicker');
    if (sp && typeof sp.createView === 'function') sp.createView(false);
  }

  function bindCustomerServerSearch() {
    const $sel = $('#pos-customer-select');
    const sp = $sel.data('selectpicker');
    if (!sp || !sp.$searchbox) return;

    sp.$searchbox.on('input', function() {
      if (customerSearchProgrammatic) return;

      clearTimeout(customerSearchTimer);
      customerSearchTimer = setTimeout(function() {
        const q = $.trim(sp.$searchbox.val() || '');

        if (q === '') {
          customerSearchSeq++;
          rebuildCustomerOptions(initialCustomerOptions);
          return;
        }

        const seq = ++customerSearchSeq;

        $.ajax({
          url: '{{ route("pos.customers.search") }}',
          data: { q: q, page: 1, page_size: 30 },
          dataType: 'json',
          success: function(res) {
            if (seq !== customerSearchSeq) return;

            const results = (res.results || []).map(function(r) {
              return {
                value: String(r.value),
                text: r.text || '',
                content: r.content || '',
                tokens: [r.customer_name, r.phone, r.email].filter(Boolean).join(' ')
              };
            });

            rebuildCustomerOptions(results);

            // Terapkan filter client bootstrap-select atas opsi hasil pencarian.
            customerSearchProgrammatic = true;
            sp.$searchbox.trigger('input');
            customerSearchProgrammatic = false;
          }
        });
      }, 300);
    });

    // Saat dropdown dibuka kembali dengan kotak pencarian kosong, tampilkan
    // subset awal (bukan sisa hasil pencarian terakhir).
    $sel.on('shown.bs.select', function() {
      if ($.trim(sp.$searchbox.val() || '') === '') {
        customerSearchSeq++;
        rebuildCustomerOptions(initialCustomerOptions);
      }
    });
  }

  // Bootstrap 5 Modal helpers
  function showModalById(id) {
    const el = document.getElementById(id);
    if (!el) return;
    if (window.bootstrap && window.bootstrap.Modal) {
      window.bootstrap.Modal.getOrCreateInstance(el).show();
    } else {
      $(el).modal('show');
    }
  }

  function hideModalById(id) {
    const el = document.getElementById(id);
    if (!el) return;
    if (window.bootstrap && window.bootstrap.Modal) {
      window.bootstrap.Modal.getOrCreateInstance(el).hide();
    } else {
      $(el).modal('hide');
    }
  }

  function formatRupiah(num) {
    return 'Rp ' + Math.round(Number(num || 0)).toLocaleString('id-ID');
  }

  function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text).replace(/[&<>"']/g, function(m) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
  }

  function notify(icon, title, text) {
    return Swal.fire({ icon: icon, title: title, text: text });
  }

  // Tambah pelanggan cepat dari terminal POS
  function resetAddCustomerForm() {
    const form = document.getElementById('form-add-customer');
    if (form) form.reset();
  }

  // Tambah opsi pelanggan ke select POS (dipakai oleh tambah cepat &
  // pemulihan draft). Menggunakan data-content server bila tersedia (avatar).
  function addCustomerOption(c) {
    if (!c || !c.customer_id) return;

    const label = c.customer_name + (c.phone ? ' (' + c.phone + ')' : '');
    const optionContent = c.content || (
      '<span class="pos-customer-option">' +
      '<span class="pos-customer-avatar pos-customer-avatar-initial">' + escapeHtml((c.customer_name || '?').trim().charAt(0).toUpperCase()) + '</span>' +
      '<span class="pos-customer-name">' + escapeHtml(c.customer_name) + '</span>' +
      (c.phone ? '<span class="pos-customer-phone">' + escapeHtml(c.phone) + '</span>' : '') +
      '</span>'
    );

    const entry = {
      value: String(c.customer_id),
      text: label,
      content: optionContent,
      tokens: [c.customer_name, c.phone, c.email].filter(Boolean).join(' ')
    };

    // Catat ke subset awal agar tetap ada setelah pencarian dibersihkan.
    if (!initialCustomerOptions.some(function(o) { return String(o.value) === entry.value; })) {
      initialCustomerOptions.push(entry);
    }

    const $opt = $('<option>').val(entry.value).text(entry.text).attr('data-content', entry.content);
    if (entry.tokens) $opt.attr('data-tokens', entry.tokens);

    $('#pos-customer-select')
      .append($opt)
      .selectpicker('refresh');
  }

  $('#btn-add-customer').on('click', function() {
    resetAddCustomerForm();
    showModalById('modal-add-customer');
    setTimeout(function() { $('#add-customer-name').trigger('focus'); }, 250);
  });

  $('#form-add-customer').on('submit', function(e) {
    e.preventDefault();

    const $btn = $('#btn-save-customer');
    const name = $.trim($('#add-customer-name').val() || '');

    if (!name) {
      Swal.fire({ icon: 'warning', text: @json(__('customer.error_name')) });
      $('#add-customer-name').trigger('focus');
      return;
    }

    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> ' + @json(__('customer.button_save')) + '...');

    $.ajax({
      url: '{{ route("pos.customers.save") }}',
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        customer_name: name,
        phone: $.trim($('#add-customer-phone').val() || ''),
        email: $.trim($('#add-customer-email').val() || ''),
        address: $.trim($('#add-customer-address').val() || '')
      },
      dataType: 'json',
      success: function(res) {
        if (res.status !== 'success' || !res.customer) {
          Swal.fire({ icon: 'error', text: res.message || @json(__('customer.error_warning')) });
          return;
        }

        const c = res.customer;
        addCustomerOption(c);
        $('#pos-customer-select').selectpicker('val', String(c.customer_id));

        hideModalById('modal-add-customer');
        resetAddCustomerForm();
        Swal.fire({ icon: 'success', title: res.message });
      },
      error: function(xhr) {
        const body = xhr.responseJSON || {};
        let msg = body.message || @json(__('customer.error_warning'));

        // Tampilkan pesan validasi pertama bila tersedia.
        if (body.error && typeof body.error === 'object') {
          const firstError = Object.keys(body.error).map(function(key) { return body.error[key]; })[0];
          if (firstError) msg = firstError;
        }

        Swal.fire({ icon: 'error', text: msg });
      },
      complete: function() {
        $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> ' + @json(__('customer.button_save')));
      }
    });
  });

  // Kunci input harga & qty khusus numerik
  function sanitizeNumericValue(raw) {
    let cleaned = String(raw || '').replace(/,/g, '.').replace(/[^0-9.]/g, '');
    const firstDot = cleaned.indexOf('.');
    if (firstDot !== -1) {
      cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
    }
    return cleaned;
  }

  $(document).on('keydown', '.numeric-only', function(e) {
    if (
      e.ctrlKey || e.metaKey ||
      ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(e.key)
    ) {
      return;
    }
    if (e.key === '.' || e.key === ',') {
      if (String($(this).val() || '').includes('.')) {
        e.preventDefault();
      }
      return;
    }
    if (!/^[0-9]$/.test(e.key)) {
      e.preventDefault();
    }
  });

  $(document).on('input', '.numeric-only', function() {
    const raw = String($(this).val() || '');
    const sanitized = sanitizeNumericValue(raw);
    if (raw !== sanitized) {
      $(this).val(sanitized);
    }
  });

  $(document).on('paste', '.numeric-only', function(e) {
    const clipboard = (e.originalEvent || e).clipboardData;
    if (!clipboard) return;
    e.preventDefault();
    const pasted = clipboard.getData('text');
    const el = this;
    const start = el.selectionStart || 0;
    const end = el.selectionEnd || 0;
    const current = String(el.value || '');
    $(el).val(sanitizeNumericValue(current.slice(0, start) + pasted + current.slice(end))).trigger('input');
  });

  $(document).on('drop', '.numeric-only', function(e) {
    e.preventDefault();
  });

  function getCartTotals() {
    let subtotal = 0;
    $.each(cart, function(_, it) {
      subtotal += (it.quantity * it.unit_price) - (it.discount_amount || 0);
    });
    const discountTotal = parseFloat($('#input-discount-total').val()) || 0;
    const grandTotal = Math.max(0, subtotal - discountTotal);
    return { subtotal, discountTotal, grandTotal };
  }

  function updateHeldBillButton() {
    if (heldCart && heldCart.length > 0) {
      $('#btn-recall-bill').removeClass('d-none');
    } else {
      $('#btn-recall-bill').addClass('d-none');
    }
  }

  // Draft keranjang POS: disimpan ke server agar tidak hilang saat refresh.
  function buildCartDraft() {
    return {
      items: cart,
      held_items: heldCart || [],
      customer_id: $('#pos-customer-select').val() || null,
      discount_amount: parseFloat($('#input-discount-total').val()) || 0,
      notes: $('#input-order-notes').val() || ''
    };
  }

  function persistCart(immediate) {
    if (!cartReady) return;

    clearTimeout(cartSaveTimer);

    const doSave = function() {
      $.ajax({
        url: '{{ route("pos.cart.save") }}',
        type: 'POST',
        data: JSON.stringify(buildCartDraft()),
        contentType: 'application/json',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        dataType: 'json'
      }).fail(function(xhr) {
        console.warn('Gagal menyimpan draft keranjang POS.', xhr && xhr.status);
      });
    };

    if (immediate) {
      doSave();
    } else {
      cartSaveTimer = setTimeout(doSave, 500);
    }
  }

  function restoreCartDraft() {
    $.ajax({
      url: '{{ route("pos.cart.state") }}',
      dataType: 'json'
    }).done(function(res) {
      let restored = false;

      if (Array.isArray(res.items) && res.items.length > 0 && cart.length === 0) {
        cart = res.items;

        const customerId = res.customer_id ? String(res.customer_id) : '';
        if (/^\d+$/.test(customerId)) {
          const $opt = $('#pos-customer-select option[value="' + customerId + '"]');
          if ($opt.length) {
            $('#pos-customer-select').selectpicker('val', customerId);
          } else {
            // Pelanggan draft di luar subset awal (100 terbaru) → ambil dari server.
            $.ajax({
              url: '{{ route("pos.customers.search") }}',
              data: { customer_id: customerId },
              dataType: 'json'
            }).done(function(searchRes) {
              if (searchRes.results && searchRes.results.length) {
                addCustomerOption(searchRes.results[0]);
                $('#pos-customer-select').selectpicker('val', customerId);
              }
            });
          }
        }

        $('#input-discount-total').val(Number(res.discount_amount || 0));
        $('#input-order-notes').val(res.notes || '');
        restored = true;
      }

      if (Array.isArray(res.held_items) && res.held_items.length > 0 && (!heldCart || heldCart.length === 0)) {
        heldCart = res.held_items;
        restored = true;
      }

      cartReady = true;

      if (restored) {
        renderCart();
        updateHeldBillButton();
        notify('info', @json(__('perfume.text_pos_cart_restored_title')), @json(__('perfume.text_pos_cart_restored')));
      }
    }).fail(function(xhr) {
      cartReady = true;
      console.warn('Gagal memuat draft keranjang POS.', xhr && xhr.status);
    });
  }

  // Render cart items list & calculate total
  function renderCart() {
    const $container = $('#pos-cart-items');
    $container.empty();
    $('#cart-item-count').text(cart.length + ' item');

    if (cart.length === 0) {
      $container.html(`
        <div class="text-center text-muted py-5" id="cart-empty-state">
          <i class="fas fa-shopping-basket fa-3x mb-3" style="color: #cbd5e1;"></i>
          <p class="font-13 mb-0">Keranjang kasir masih kosong.<br>Klik produk di sebelah kiri atau tekan <strong>Racik (F4)</strong>.</p>
        </div>
      `);
      $('#label-subtotal').text('Rp 0');
      $('#label-grand-total').text('Rp 0');
      $('#checkout-grand-total').text('Rp 0');
      persistCart();
      return;
    }

    $.each(cart, function(idx, item) {
      const lineTotal = (item.quantity * item.unit_price) - (item.discount_amount || 0);
      const badgeHtml = item.item_type === 'custom_blend'
        ? '<span class="badge badge-info me-1" style="font-size: 10px;">Racikan</span>'
        : '';

      const rowHtml = `
        <div class="pos-cart-row" data-index="${idx}">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
              ${badgeHtml}<strong class="font-13 text-dark">${escapeHtml(item.product_name)}</strong>
              ${item.bottle_label ? `<div class="font-11 text-muted">${escapeHtml(item.bottle_label)}</div>` : ''}
            </div>
            <button type="button" class="btn btn-link text-danger p-0 btn-remove-item" data-index="${idx}" title="Hapus Item">
              <i class="fas fa-times-circle"></i>
            </button>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <div class="pos-qty-stepper">
              <button type="button" class="btn btn-outline-secondary btn-qty-minus" data-index="${idx}">-</button>
              <input type="text" inputmode="decimal" autocomplete="off" class="form-control text-center input-item-qty numeric-only" data-index="${idx}" value="${item.quantity}">
              <button type="button" class="btn btn-outline-secondary btn-qty-plus" data-index="${idx}">+</button>
              <span class="font-11 text-muted ms-1">${escapeHtml(item.unit_symbol || 'pcs')}</span>
            </div>
            <div class="text-end">
              <div class="font-13 font-weight-bold text-dark">${formatRupiah(lineTotal)}</div>
              <div class="font-11 text-muted">@ ${formatRupiah(item.unit_price)}</div>
            </div>
          </div>
        </div>
      `;
      $container.append(rowHtml);
    });

    const totals = getCartTotals();
    $('#label-subtotal').text(formatRupiah(totals.subtotal));
    $('#label-grand-total').text(formatRupiah(totals.grandTotal));
    $('#checkout-grand-total').text(formatRupiah(totals.grandTotal));
    persistCart();
  }

  // Add Direct Product to Cart
  $(document).on('click', '.btn-add-product', function() {
    const id = $(this).data('id');
    const code = $(this).data('code');
    const name = $(this).data('name');
    const price = parseFloat($(this).data('price')) || 0;
    const unit = $(this).data('unit') || 'pcs';
    const stock = parseFloat($(this).data('stock')) || 0;

    const existing = cart.find(it => it.product_id === id && it.item_type === 'direct_product');
    if (existing) {
      if (!ignoreSystemStock && existing.quantity + 1 > stock) {
        notify('warning', 'Stok Terbatas', `Stok ${name} hanya tersisa ${stock} ${unit}.`);
        return;
      }
      existing.quantity += 1;
    } else {
      if (!ignoreSystemStock && stock <= 0) {
        notify('warning', 'Stok Habis', `Stok ${name} sedang habis.`);
        return;
      }
      cart.push({
        product_id: id,
        item_type: 'direct_product',
        product_code: code,
        product_name: name,
        unit_symbol: unit,
        quantity: 1,
        unit_price: price,
        discount_amount: 0,
      });
    }
    renderCart();
  });

  // Cart Quantity Handlers
  $(document).on('click', '.btn-qty-plus', function() {
    const idx = $(this).data('index');
    if (cart[idx]) {
      cart[idx].quantity += 1;
      renderCart();
    }
  });

  $(document).on('click', '.btn-qty-minus', function() {
    const idx = $(this).data('index');
    if (cart[idx]) {
      if (cart[idx].quantity > 1) {
        cart[idx].quantity -= 1;
      } else {
        cart.splice(idx, 1);
      }
      renderCart();
    }
  });

  $(document).on('change', '.input-item-qty', function() {
    const idx = $(this).data('index');
    const val = parseFloat($(this).val()) || 1;
    if (cart[idx]) {
      cart[idx].quantity = Math.max(1, val);
      renderCart();
    }
  });

  $(document).on('click', '.btn-remove-item', function() {
    const idx = $(this).data('index');
    cart.splice(idx, 1);
    renderCart();
  });

  $('#btn-clear-cart').on('click', function() {
    if (cart.length === 0) return;
    Swal.fire({
      title: 'Kosongkan Keranjang?',
      text: 'Seluruh item transaksi kasir saat ini akan dibatalkan.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#64748b',
      confirmButtonText: 'Ya, Kosongkan',
      cancelButtonText: 'Batal'
    }).then(function(res) {
      if (res && res.isConfirmed) {
        cart = [];
        $('#input-discount-total').val('0');
        renderCart();
      }
    });
  });

  $('#input-discount-total').on('input', function() {
    renderCart();
  });

  $('#input-order-notes').on('input', function() {
    persistCart();
  });

  $('#pos-customer-select').on('changed.bs.select', function() {
    persistCart();
  });

  // Quick Search & Category Filter
  const typeBadgeMap = {
    fragrance_oil: ['Bibit', 'badge-info'],
    finished_perfume: ['Parfum', 'badge-primary'],
    bottle: ['Botol', 'badge-success'],
    solvent: ['Pelarut', 'badge-warning'],
    accessory: ['Aksesoris', 'badge-secondary'],
  };

  let searchTimer = null;
  function fetchProducts() {
    const q = $('#pos-search-input').val();
    const type = $('#pos-type-filter').val();

    $.ajax({
      url: '{{ route("pos.search") }}',
      data: { q: q, type: type },
      dataType: 'json',
      success: function(res) {
        const $grid = $('#pos-products-grid');
        $grid.empty();

        if (res.results && res.results.length > 0) {
          $('#products-count-label').html(`<i class="fas fa-boxes-stacked me-1 text-primary"></i> Ditemukan ${res.results.length} produk`);
          $.each(res.results, function(_, p) {
            const stockVal = Number(p.stock_quantity) || 0;
            const stockClass = stockVal <= 0 ? 'out' : (stockVal <= 10 ? 'low' : '');
            const badge = typeBadgeMap[p.type] || ['Produk', 'badge-secondary'];
            const colHtml = `
              <div class="col">
                <div class="pos-card-product btn-add-product ${stockVal <= 0 ? 'is-out' : ''}"
                     data-id="${p.id}"
                     data-code="${escapeHtml(p.product_code)}"
                     data-name="${escapeHtml(p.name)}"
                     data-price="${p.retail_price}"
                     data-stock="${stockVal}"
                     data-unit="${escapeHtml(p.unit_symbol || 'pcs')}">
                  <div>
                    <div class="prod-top-meta">
                      <span class="prod-sku" title="${escapeHtml(p.product_code)}">${escapeHtml(p.product_code)}</span>
                      <span class="badge ${badge[1]}" style="font-size: 10px;">${badge[0]}</span>
                    </div>
                    <div class="prod-name" title="${escapeHtml(p.name)}">${escapeHtml(p.name)}</div>
                    ${p.brand_name ? `<div class="prod-brand">${escapeHtml(p.brand_name)}</div>` : ''}
                  </div>
                  <div class="prod-footer">
                    <div class="prod-price">${escapeHtml(p.retail_price_formatted)}</div>
                    <div class="prod-stock-pill ${stockClass}">${stockVal.toLocaleString('id-ID')} ${escapeHtml(p.unit_symbol || 'pcs')}</div>
                  </div>
                </div>
              </div>
            `;
            $grid.append(colHtml);
          });
        } else {
          $('#products-count-label').html('<i class="fas fa-boxes-stacked me-1 text-muted"></i> 0 produk ditemukan');
          $grid.html(`
            <div class="col-12">
              <div class="card border-0 shadow-sm p-5 text-center text-muted">
                <i class="fas fa-search fa-2x mb-2"></i>
                <div>Tidak ada produk yang cocok dengan pencarian Anda.</div>
              </div>
            </div>
          `);
        }
      }
    });
  }

  $('#pos-search-input').on('keyup input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(fetchProducts, 250);
  });

  $('#btn-clear-pos-search').on('click', function() {
    if ($('#pos-search-input').val() === '') return;
    $('#pos-search-input').val('').trigger('focus');
    fetchProducts();
  });

  $('#pos-type-filter').on('changed.bs.select', function() {
    fetchProducts();
  });

  // RACIK PARFUM (F4) LOGIC & SIMULATION
  $('#btn-modal-racik').on('click', function() {
    showModalById('modal-racik');
    $('#modal-racik .selectpicker').selectpicker('refresh');
    simulateRacik();
  });

  function simulateRacik() {
    const bibitId = $('#racik-bibit-id').val();
    const bottleId = $('#racik-bottle-id').val();
    const solventId = $('#racik-solvent-id').val();
    const capacity = parseFloat($('#racik-capacity').val()) || 30;
    const ratio = $('#racik-ratio').val();
    const qty = parseFloat($('#racik-qty-bottles').val()) || 1;
    const markup = parseFloat($('#racik-markup').val()) || 2.0;

    if (ratio === 'pure') {
      $('#group-racik-solvent').hide();
    } else {
      $('#group-racik-solvent').show();
    }

    if (!bibitId || !bottleId) {
      return;
    }

    $.ajax({
      url: '{{ route("pos.simulate-blend") }}',
      type: 'POST',
      data: {
        bibit_id: bibitId,
        bottle_id: bottleId,
        solvent_id: solventId,
        bottle_capacity: capacity,
        ratio: ratio,
        quantity: qty,
        markup: markup,
        _token: '{{ csrf_token() }}'
      },
      dataType: 'json',
      success: function(res) {
        if (res.data) {
          const d = res.data;
          $('#preview-bibit-qty').text(d.bibit_qty + ' ml');
          $('#preview-solvent-qty').text(d.solvent_qty + ' ml');
          $('#preview-bottle-qty').text(d.bottle_qty + ' pcs');
          $('#preview-total-hpp').text(formatRupiah(d.total_hpp));
          $('#preview-sell-price').text(formatRupiah(d.sell_price));
          $('#preview-margin').text(d.margin + '%');

          if (Number($('#racik-custom-price').val()) === 0 || !$('#racik-custom-price').data('edited')) {
            $('#racik-custom-price').val(d.sell_price);
          }

          $('#racik-stock-warning').toggleClass('d-none', Boolean(d.feasible) || ignoreSystemStock);
        }
      }
    });
  }

  // Kapasitas botol diisi otomatis dari botol yang dipilih (30ml/50ml/100ml/dll).
  $('#racik-bottle-id').on('changed.bs.select change', function() {
    const capacity = parseFloat($(this).find('option:selected').data('capacity'));
    if (capacity > 0) {
      $('#racik-capacity').val(capacity);
    }
    simulateRacik();
  });

  $('#racik-bibit-id, #racik-solvent-id, #racik-ratio').on('changed.bs.select change', function() {
    simulateRacik();
  });
  $('#racik-capacity, #racik-qty-bottles, #racik-markup').on('input', function() {
    simulateRacik();
  });
  $('#racik-custom-price').on('input', function() {
    $(this).data('edited', true);
  });

  $('#btn-add-racik-to-cart').on('click', function() {
    const bibitId = parseInt($('#racik-bibit-id').val());
    const bottleId = parseInt($('#racik-bottle-id').val());
    const solventId = parseInt($('#racik-solvent-id').val());
    const capacity = parseFloat($('#racik-capacity').val()) || 30;
    const ratio = $('#racik-ratio').val();
    const qty = parseFloat($('#racik-qty-bottles').val()) || 1;
    const price = parseFloat($('#racik-custom-price').val()) || 0;
    let label = $('#racik-bottle-label').val().trim();

    if (!bibitId || !bottleId) {
      notify('warning', 'Data Belum Lengkap', 'Silakan pilih botol dan bibit parfum.');
      return;
    }

    const bibitName = $('#racik-bibit-id option:selected').data('name') || 'Bibit';
    if (!label) {
      label = `${bibitName} (${capacity}ml)`;
    }

    cart.push({
      item_type: 'custom_blend',
      product_id: null,
      bibit_id: bibitId,
      bottle_id: bottleId,
      solvent_id: solventId,
      bottle_capacity: capacity,
      ratio: ratio,
      quantity: qty,
      unit_price: price,
      discount_amount: 0,
      product_name: label,
      bottle_label: `Racikan ${capacity}ml • Rasio ${ratio}`,
      unit_symbol: 'pcs'
    });

    hideModalById('modal-racik');
    renderCart();
  });

  // CHECKOUT & BAYAR (F10)
  $('#btn-checkout-modal').on('click', function() {
    if (!currentShiftActive) {
      notify('warning', 'Shift Kasir Belum Dibuka', 'Silakan buka shift kasir terlebih dahulu.').then(function() {
        showModalById('modal-open-shift');
      });
      return;
    }
    if (cart.length === 0) {
      notify('info', 'Keranjang Kosong', 'Tambahkan minimal satu produk ke keranjang kasir.');
      return;
    }

    const { grandTotal } = getCartTotals();
    $('#checkout-grand-total').text(formatRupiah(grandTotal));
    $('#input-cash-paid').val(grandTotal);
    $('#label-change-amount').text('Rp 0');
    showModalById('modal-checkout');
    $('#modal-checkout .selectpicker').selectpicker('refresh');
  });

  $('#input-cash-paid').on('input', function() {
    const paid = parseFloat($(this).val()) || 0;
    const { grandTotal } = getCartTotals();
    const change = Math.max(0, paid - grandTotal);
    $('#label-change-amount').text(formatRupiah(change));
  });

  $('#btn-exact-cash').on('click', function() {
    const { grandTotal } = getCartTotals();
    $('#input-cash-paid').val(grandTotal).trigger('input');
  });

  $('.btn-cash-preset').on('click', function() {
    const amt = parseFloat($(this).data('amount')) || 0;
    $('#input-cash-paid').val(amt).trigger('input');
  });

  // SUBMIT PAYMENT / FINISH SALE
  $('#btn-submit-payment').on('click', function() {
    const activeTab = $('#payment-tabs .nav-link.active').attr('id');
    const payments = [];
    const { discountTotal, grandTotal } = getCartTotals();

    if (activeTab === 'tab-cash') {
      const paid = parseFloat($('#input-cash-paid').val()) || 0;
      if (paid < grandTotal) {
        notify('warning', 'Pembayaran Kurang', 'Uang tunai yang diterima kurang dari total belanja.');
        return;
      }
      payments.push({ method: 'cash', amount: paid });
    } else if (activeTab === 'tab-qris') {
      payments.push({
        method: 'qris',
        amount: grandTotal,
        reference_no: $('#input-qris-ref').val()
      });
    } else if (activeTab === 'tab-transfer') {
      payments.push({
        method: 'transfer',
        amount: grandTotal,
        reference_no: $('#input-transfer-ref').val()
      });
    } else if (activeTab === 'tab-split') {
      const cashAmt = parseFloat($('#split-cash-amount').val()) || 0;
      const nonCashAmt = parseFloat($('#split-noncash-amount').val()) || 0;
      if (cashAmt + nonCashAmt < grandTotal) {
        notify('warning', 'Pembayaran Kurang', 'Kombinasi split payment kurang dari total belanja.');
        return;
      }
      payments.push({ method: 'cash', amount: cashAmt });
      payments.push({
        method: $('#split-noncash-method').val(),
        amount: nonCashAmt
      });
    }

    const checkoutPayload = {
      customer_id: $('#pos-customer-select').val() || null,
      discount_amount: discountTotal,
      tax_amount: 0,
      notes: $('#input-order-notes').val(),
      items: cart,
      payments: payments,
      _token: '{{ csrf_token() }}'
    };

    const $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...');

    $.ajax({
      url: '{{ route("pos.checkout") }}',
      type: 'POST',
      data: JSON.stringify(checkoutPayload),
      contentType: 'application/json',
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      success: function(res) {
        $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Selesaikan Transaksi');
        hideModalById('modal-checkout');

        Swal.fire({
          title: 'Transaksi Berhasil!',
          html: `No. Nota: <strong>${escapeHtml(res.order_no)}</strong><br>Kembalian: <strong class="text-success">${formatRupiah(res.change_amount)}</strong>`,
          icon: 'success',
          showCancelButton: true,
          confirmButtonText: '<i class="fas fa-print me-1"></i> Cetak Struk',
          cancelButtonText: 'Transaksi Baru',
          confirmButtonColor: '#2563eb',
          cancelButtonColor: '#16a34a'
        }).then(function(result) {
          if (result && result.isConfirmed && res.receipt_url) {
            window.open(res.receipt_url, '_blank', 'width=380,height=600');
          }
          cart = [];
          $('#input-discount-total').val('0');
          $('#input-order-notes').val('');
          renderCart();
          fetchProducts();
        });
      },
      error: function(xhr) {
        $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Selesaikan Transaksi');
        const msg = xhr.responseJSON?.error || 'Gagal memproses transaksi kasir.';
        notify('error', 'Gagal', msg);
      }
    });
  });

  // SHIFT KASIR HANDLERS
  $('#btn-open-shift').on('click', function() {
    showModalById('modal-open-shift');
  });

  $('#btn-submit-open-shift').on('click', function() {
    const cash = parseFloat($('#open-shift-cash').val()) || 0;
    const notes = $('#open-shift-notes').val();

    $.ajax({
      url: '{{ route("pos.shift.open") }}',
      type: 'POST',
      data: { opening_cash: cash, notes: notes, _token: '{{ csrf_token() }}' },
      success: function(res) {
        hideModalById('modal-open-shift');
        notify('success', 'Shift Dibuka', res.success).then(function() {
          location.reload();
        });
      },
      error: function(xhr) {
        notify('error', 'Gagal', xhr.responseJSON?.error || 'Gagal membuka shift.');
      }
    });
  });

  $('#btn-close-shift').on('click', function() {
    $.ajax({
      url: '{{ route("pos.shift.summary") }}',
      type: 'GET',
      success: function(data) {
        expectedCashValue = Number(data.expected_cash) || 0;
        $('#shift-summary-opening').text(formatRupiah(data.opening_cash));
        $('#shift-summary-cash-in').text(formatRupiah(data.cash_in));
        $('#shift-summary-noncash').text(formatRupiah((Number(data.qris_in) || 0) + (Number(data.transfer_in) || 0) + (Number(data.card_in) || 0)));
        $('#shift-summary-expected').text(formatRupiah(expectedCashValue));
        $('#close-shift-actual').val(expectedCashValue);
        $('#label-cash-diff').text('Rp 0 (Pas)').removeClass('text-danger text-success').addClass('text-muted');
        showModalById('modal-close-shift');
      },
      error: function() {
        notify('error', 'Gagal', 'Tidak dapat mengambil ringkasan shift.');
      }
    });
  });

  $('#close-shift-actual').on('input', function() {
    const actual = parseFloat($(this).val()) || 0;
    const diff = actual - expectedCashValue;

    if (diff === 0) {
      $('#label-cash-diff').text('Rp 0 (Pas)').removeClass('text-danger text-success').addClass('text-muted');
    } else if (diff > 0) {
      $('#label-cash-diff').text('+ ' + formatRupiah(diff) + ' (Lebih)').removeClass('text-danger text-muted').addClass('text-success');
    } else {
      $('#label-cash-diff').text('- ' + formatRupiah(Math.abs(diff)) + ' (Kurang)').removeClass('text-success text-muted').addClass('text-danger');
    }
  });

  $('#btn-submit-close-shift').on('click', function() {
    const actual = parseFloat($('#close-shift-actual').val()) || 0;
    const notes = $('#close-shift-notes').val();

    $.ajax({
      url: '{{ route("pos.shift.close") }}',
      type: 'POST',
      data: { actual_cash: actual, notes: notes, _token: '{{ csrf_token() }}' },
      success: function(res) {
        hideModalById('modal-close-shift');
        notify('success', 'Shift Ditutup', res.success).then(function() {
          location.reload();
        });
      },
      error: function(xhr) {
        notify('error', 'Gagal', xhr.responseJSON?.error || 'Gagal menutup shift.');
      }
    });
  });

  // RECENT ORDERS HISTORY & VOID
  $('#btn-history-orders').on('click', function() {
    showModalById('modal-orders-history');
    $.ajax({
      url: '{{ route("pos.orders") }}',
      type: 'GET',
      success: function(res) {
        const $tbody = $('#tbody-orders-history');
        $tbody.empty();

        if (res.orders && res.orders.length > 0) {
          $.each(res.orders, function(_, o) {
            const statusBadge = o.status === 'completed'
              ? '<span class="badge badge-success">Selesai</span>'
              : '<span class="badge badge-danger">Dibatalkan</span>';

            const tr = `
              <tr>
                <td class="ps-3">${escapeHtml(o.created_at)}</td>
                <td><strong>${escapeHtml(o.order_no)}</strong></td>
                <td>${escapeHtml(o.customer_name)}</td>
                <td class="text-end font-weight-bold">${escapeHtml(o.grand_total_formatted)}</td>
                <td>${statusBadge}</td>
                <td class="text-center pe-3">
                  <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 btn-reprint-receipt" data-url="${escapeHtml(o.receipt_url)}" title="Cetak Nota"><i class="fas fa-print"></i></button>
                </td>
              </tr>
            `;
            $tbody.append(tr);
          });
        } else {
          $tbody.html('<tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi pada shift ini.</td></tr>');
        }
      }
    });
  });

  $(document).on('click', '.btn-reprint-receipt', function() {
    const url = $(this).data('url');
    window.open(url, '_blank', 'width=380,height=600');
  });

  $(document).on('click', '.btn-void-order', function() {
    const id = $(this).data('id');
    const orderNo = $(this).data('no');

    Swal.fire({
      title: `Batalkan Nota ${orderNo}?`,
      text: 'Semua item dan komponen stok akan dikembalikan ke kartu stok (reversal).',
      input: 'text',
      inputPlaceholder: 'Masukkan alasan pembatalan...',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#64748b',
      confirmButtonText: 'Ya, Batalkan Nota',
      cancelButtonText: 'Batal',
      inputValidator: function(value) {
        if (!value || !value.trim()) {
          return 'Alasan pembatalan wajib diisi!';
        }
      }
    }).then(function(result) {
      if (result && result.isConfirmed && result.value) {
        $.ajax({
          url: '{{ route("pos.void") }}',
          type: 'POST',
          data: { order_id: id, reason: result.value.trim(), _token: '{{ csrf_token() }}' },
          success: function(res) {
            notify('success', 'Berhasil!', res.success).then(function() {
              hideModalById('modal-orders-history');
              fetchProducts();
            });
          },
          error: function(xhr) {
            notify('error', 'Gagal', xhr.responseJSON?.error || 'Gagal membatalkan nota.');
          }
        });
      }
    });
  });

  // HOLD BILL (F8) & RECALL BILL (F9)
  $('#btn-hold-bill').on('click', function() {
    if (cart.length === 0) {
      notify('info', 'Keranjang Kosong', 'Keranjang kasir masih kosong untuk ditahan.');
      return;
    }
    heldCart = [...cart];
    cart = [];
    renderCart();
    updateHeldBillButton();
    notify('info', 'Nota Ditahan (F8)', 'Nota berhasil disimpan sementara. Tekan F9 atau tombol Pulihkan Nota untuk melanjutkan.');
  });

  function recallHeldBill() {
    if (heldCart && heldCart.length > 0) {
      cart = heldCart;
      heldCart = null;
      renderCart();
      updateHeldBillButton();
      notify('info', 'Nota Dipulihkan', 'Nota transaksi yang ditahan berhasil dipulihkan.');
    } else {
      notify('info', 'Info', 'Tidak ada nota yang sedang ditahan.');
    }
  }

  $('#btn-recall-bill').on('click', recallHeldBill);

  // Pulihkan draft keranjang/nota yang tersimpan sebelum halaman di-refresh.
  restoreCartDraft();

  // KEYBOARD SHORTCUTS (F2, F4, F8, F9, F10)
  $(document).on('keydown', function(e) {
    if (e.key === 'F2') {
      e.preventDefault();
      $('#pos-search-input').focus().select();
    } else if (e.key === 'F4') {
      e.preventDefault();
      $('#btn-modal-racik').trigger('click');
    } else if (e.key === 'F8') {
      e.preventDefault();
      $('#btn-hold-bill').trigger('click');
    } else if (e.key === 'F9') {
      e.preventDefault();
      recallHeldBill();
    } else if (e.key === 'F10') {
      e.preventDefault();
      $('#btn-checkout-modal').trigger('click');
    }
  });
});
</script>
@endpush
