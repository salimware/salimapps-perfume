@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .pos-container {
        padding: 0;
        margin-top: -15px;
    }
    .pos-header-bar {
        background: #1e293b;
        color: #fff;
        padding: 10px 16px;
        border-radius: 8px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .pos-shortcuts kbd {
        background: #334155;
        color: #f8fafc;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 11px;
        margin-right: 6px;
        border: 1px solid #475569;
    }
    .pos-card-product {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px;
        background: #fff;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .pos-card-product:hover {
        border-color: #2563eb;
        box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.15);
        transform: translateY(-2px);
    }
    .pos-card-product .prod-name {
        font-weight: 600;
        font-size: 13px;
        color: #1e293b;
        margin-bottom: 4px;
        line-height: 1.3;
    }
    .pos-card-product .prod-price {
        font-weight: 700;
        color: #059669;
        font-size: 14px;
    }
    .pos-card-product .prod-stock {
        font-size: 11px;
        color: #64748b;
    }
    .pos-cart-panel {
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        height: calc(100vh - 170px);
        min-height: 520px;
    }
    .pos-cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 8px 12px;
    }
    .pos-cart-row {
        border-bottom: 1px solid #f1f5f9;
        padding: 8px 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .pos-cart-row:last-child {
        border-bottom: none;
    }
    .pos-cart-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 12px 16px;
        border-radius: 0 0 8px 8px;
    }
    .grand-total-display {
        font-size: 24px;
        font-weight: 800;
        color: #1e293b;
        text-align: right;
    }
    .btn-quick-cash {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-weight: 600;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
    }
    .btn-quick-cash:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
</style>
@endpush

@section('content')
<div class="pos-container">
    <!-- Header Bar POS -->
    <div class="pos-header-bar">
        <div class="d-flex align-items-center gap-2">
            <h5 class="mb-0 text-white font-weight-bold">
                <i class="fas fa-cash-register me-2 text-warning"></i> {{ $storeName }}
            </h5>
            <span class="badge badge-light text-dark font-11 ml-2">Kasir: {{ auth()->user()->user_name ?? 'Admin' }}</span>
            @if($activeShift)
                <span class="badge badge-success font-11" id="badge-shift-status">
                    <i class="fas fa-unlock me-1"></i> Shift #{{ $activeShift->shift_no }}
                </span>
            @else
                <span class="badge badge-danger font-11" id="badge-shift-status">
                    <i class="fas fa-lock me-1"></i> Shift Ditutup
                </span>
            @endif
        </div>

        <div class="pos-shortcuts d-none d-md-flex align-items-center">
            <span><kbd>F2</kbd> Cari Aroma</span>
            <span><kbd>F4</kbd> Racik</span>
            <span><kbd>F8</kbd> Tahan</span>
            <span><kbd>F9</kbd> Buka Tahan</span>
            <span><kbd>F10</kbd> Bayar</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            @if($activeShift)
                <button type="button" class="btn btn-warning btn-sm font-weight-bold" id="btn-close-shift">
                    <i class="fas fa-sign-out-alt me-1"></i> Tutup Shift
                </button>
            @else
                <button type="button" class="btn btn-success btn-sm font-weight-bold" id="btn-open-shift">
                    <i class="fas fa-key me-1"></i> Buka Shift Kasir
                </button>
            @endif
            <button type="button" class="btn btn-secondary btn-sm" id="btn-history-orders" title="Riwayat Transaksi">
                <i class="fas fa-history"></i>
            </button>
        </div>
    </div>

    <!-- Main Workspace POS: Kiri Produk, Kanan Keranjang -->
    <div class="row">
        <!-- Kolom Kiri: Pencarian, Kategori, & Grid Produk -->
        <div class="col-lg-7 col-xl-8">
            <!-- Search & Filter Bar -->
            <div class="card mb-2 shadow-sm">
                <div class="card-body p-2">
                    <div class="row g-2">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="pos-search-input" class="form-control border-left-0" placeholder="{{ __('perfume.text_quick_search_placeholder') }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select id="pos-type-filter" class="form-control">
                                <option value="all">Semua Kategori</option>
                                <option value="fragrance_oil">Bibit Parfum (Murni)</option>
                                <option value="finished_perfume">Parfum Siap Pakai</option>
                                <option value="bottle">Botol & Kemasan</option>
                                <option value="solvent">Pelarut & Campuran</option>
                                <option value="accessory">Aksesoris</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action: Racik Parfum Button -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" id="btn-modal-racik">
                    <i class="fas fa-flask me-1"></i> Racik Parfum Custom (F4)
                </button>
                <small class="text-muted" id="products-count-label">Menampilkan katalog produk cepat...</small>
            </div>

            <!-- Grid Produk -->
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-2" id="pos-products-grid" style="max-height: calc(100vh - 270px); overflow-y: auto;">
                @forelse($popularProducts as $prod)
                    <div class="col mb-2">
                        <div class="pos-card-product shadow-sm btn-add-product" data-id="{{ $prod->id }}" data-code="{{ $prod->product_code }}" data-name="{{ $prod->name }}" data-price="{{ (float) $prod->retail_price }}" data-stock="{{ (float) $prod->stock_quantity }}" data-unit="{{ $prod->unit_symbol ?? 'pcs' }}">
                            <div>
                                <div class="prod-name text-truncate" title="{{ $prod->name }}">{{ $prod->name }}</div>
                                <div class="font-11 text-muted">{{ $prod->product_code }}</div>
                            </div>
                            <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                                <div class="prod-price">Rp {{ number_format((float) $prod->retail_price, 0, ',', '.') }}</div>
                                <div class="prod-stock">{{ number_format((float) $prod->stock_quantity, 0, ',', '.') }} {{ $prod->unit_symbol ?? 'pcs' }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-4">Belum ada produk aktif yang tersedia.</div>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Keranjang Kasir -->
        <div class="col-lg-5 col-xl-4">
            <div class="pos-cart-panel shadow-sm">
                <!-- Cart Header: Customer Selector -->
                <div class="p-2 border-bottom bg-light">
                    <div class="row g-1 align-items-center">
                        <div class="col-7">
                            <select id="pos-customer-select" class="form-control form-control-sm">
                                <option value="">Pelanggan Umum (Retail)</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->customer_id }}">{{ $c->customer_name }} {{ $c->phone ? "({$c->phone})" : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-5 text-right">
                            <button type="button" class="btn btn-outline-danger btn-sm py-1" id="btn-clear-cart" title="Kosongkan Keranjang">
                                <i class="fas fa-trash-alt me-1"></i> Batal
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cart Items List -->
                <div class="pos-cart-items" id="pos-cart-items">
                    <div class="text-center text-muted py-5" id="cart-empty-state">
                        <i class="fas fa-shopping-basket fa-3x mb-2 text-light"></i>
                        <p class="font-13 mb-0">Keranjang kasir masih kosong.<br>Klik produk atau gunakan tombol Racik (F4).</p>
                    </div>
                </div>

                <!-- Cart Footer: Summary & Checkout Button -->
                <div class="pos-cart-footer">
                    <div class="d-flex justify-content-between font-12 mb-1">
                        <span class="text-muted">Subtotal:</span>
                        <span class="font-weight-bold" id="label-subtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center font-12 mb-1">
                        <span class="text-muted">Diskon Nota:</span>
                        <div class="d-flex align-items-center" style="width: 120px;">
                            <input type="number" id="input-discount-total" class="form-control form-control-sm text-right py-0" value="0" min="0">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between font-12 mb-2">
                        <span class="text-muted">Pajak (0%):</span>
                        <span class="font-weight-bold" id="label-tax">Rp 0</span>
                    </div>

                    <div class="border-top pt-2 mb-3">
                        <div class="text-muted font-11 text-right">TOTAL TAGIHAN</div>
                        <div class="grand-total-display text-primary" id="label-grand-total">Rp 0</div>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary btn-block font-weight-bold py-2" id="btn-hold-bill">
                                <i class="fas fa-pause me-1"></i> Tahan (F8)
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-success btn-block font-weight-bold py-2 shadow" id="btn-checkout-modal">
                                <i class="fas fa-money-bill-wave me-1"></i> Bayar (F10)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL RACIK PARFUM CUSTOM (F4) -->
<div class="modal fade" id="modal-racik" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-flask me-2"></i> Kalkulator Racik Parfum Custom (F4)</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 border-right">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">1. Pilih Botol <span class="text-danger">*</span></label>
                            <select id="racik-bottle-id" class="form-control form-control-sm">
                                <option value="">-- Pilih Botol --</option>
                                @foreach($bottles as $b)
                                    <option value="{{ $b->id }}" data-price="{{ (float) $b->cost_price }}" data-stock="{{ (float) $b->stock_quantity }}">{{ $b->name }} (Rp {{ number_format((float) $b->cost_price, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">Kapasitas Botol (ml) <span class="text-danger">*</span></label>
                            <input type="number" id="racik-capacity" class="form-control form-control-sm" value="30" min="1" step="1">
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">2. Pilih Bibit Parfum <span class="text-danger">*</span></label>
                            <select id="racik-bibit-id" class="form-control form-control-sm select2-searchable">
                                <option value="">-- Pilih Bibit Parfum --</option>
                                @foreach($bibits as $bib)
                                    <option value="{{ $bib->id }}" data-name="{{ $bib->name }}" data-price="{{ (float) $bib->cost_price }}" data-stock="{{ (float) $bib->stock_quantity }}">{{ $bib->name }} (Rp {{ number_format((float) $bib->cost_price, 0, ',', '.') }}/ml)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">3. Rasio Racikan (Bibit : Pelarut) <span class="text-danger">*</span></label>
                            <select id="racik-ratio" class="form-control form-control-sm">
                                @foreach($ratios as $rKey => $rVal)
                                    <option value="{{ $rKey }}" {{ $rKey === 'standard' ? 'selected' : '' }}>{{ $rVal['label'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2" id="group-racik-solvent">
                            <label class="font-weight-bold font-12">4. Pilih Campuran (Pelarut) <span class="text-danger">*</span></label>
                            <select id="racik-solvent-id" class="form-control form-control-sm">
                                @foreach($solvents as $sol)
                                    <option value="{{ $sol->id }}" data-name="{{ $sol->name }}" data-price="{{ (float) $sol->cost_price }}" data-stock="{{ (float) $sol->stock_quantity }}">{{ $sol->name }} (Rp {{ number_format((float) $sol->cost_price, 0, ',', '.') }}/ml)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="font-weight-bold font-12">Jumlah Botol</label>
                                <input type="number" id="racik-qty-bottles" class="form-control form-control-sm" value="1" min="1">
                            </div>
                            <div class="col-6">
                                <label class="font-weight-bold font-12">Markup Harga</label>
                                <input type="number" id="racik-markup" class="form-control form-control-sm" value="2.0" step="0.1" min="1.0">
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Preview Komposisi & Harga -->
                    <div class="col-md-6 bg-light p-3 rounded">
                        <h6 class="font-weight-bold text-dark mb-2 border-bottom pb-1">Komposisi Racikan Real-Time</h6>
                        <table class="table table-sm font-12 mb-3">
                            <tr>
                                <td>Bibit Parfum:</td>
                                <td class="text-right font-weight-bold" id="preview-bibit-qty">0 ml</td>
                            </tr>
                            <tr>
                                <td>Pelarut:</td>
                                <td class="text-right font-weight-bold" id="preview-solvent-qty">0 ml</td>
                            </tr>
                            <tr>
                                <td>Botol:</td>
                                <td class="text-right font-weight-bold" id="preview-bottle-qty">1 pcs</td>
                            </tr>
                            <tr class="border-top">
                                <td>Total HPP:</td>
                                <td class="text-right font-weight-bold text-muted" id="preview-total-hpp">Rp 0</td>
                            </tr>
                            <tr class="border-top table-success">
                                <td class="font-weight-bold font-13">Harga Jual Disarankan:</td>
                                <td class="text-right font-weight-bold font-14 text-success" id="preview-sell-price">Rp 0</td>
                            </tr>
                            <tr>
                                <td>Estimasi Margin:</td>
                                <td class="text-right font-weight-bold text-info" id="preview-margin">0%</td>
                            </tr>
                        </table>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">Harga Jual Yang Dikenakan (Rp):</label>
                            <input type="number" id="racik-custom-price" class="form-control text-right font-weight-bold" value="0">
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">Label Stiker Botol (Opsional):</label>
                            <input type="text" id="racik-bottle-label" class="form-control form-control-sm" placeholder="Contoh: Baccarat 540 Super 30ml">
                        </div>

                        <div id="racik-stock-warning" class="alert alert-danger py-1 px-2 font-11 mb-2 d-none">
                            <i class="fas fa-exclamation-triangle me-1"></i> Stok komponen tidak mencukupi!
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn-add-racik-to-cart">
                    <i class="fas fa-cart-plus me-1"></i> Masukkan ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CHECKOUT & PEMBAYARAN (F10) -->
<div class="modal fade" id="modal-checkout" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-cash-register me-2"></i> Pembayaran Transaksi (F10)</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center py-2 bg-light rounded mb-3">
                    <span class="text-muted font-12">TOTAL YANG HARUS DIBAYAR:</span>
                    <h2 class="font-weight-bold text-primary mb-0" id="checkout-grand-total">Rp 0</h2>
                </div>

                <!-- Tab Metode Pembayaran -->
                <ul class="nav nav-pills nav-justified mb-3" id="payment-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active py-1 font-12 font-weight-bold" id="tab-cash" data-toggle="pill" href="#pane-cash" role="tab">Tunai / Cash</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 font-12 font-weight-bold" id="tab-qris" data-toggle="pill" href="#pane-qris" role="tab">QRIS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 font-12 font-weight-bold" id="tab-transfer" data-toggle="pill" href="#pane-transfer" role="tab">Transfer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 font-12 font-weight-bold" id="tab-split" data-toggle="pill" href="#pane-split" role="tab">Split</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Pane Tunai -->
                    <div class="tab-pane fade show active" id="pane-cash" role="tabpanel">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">Uang Diterima (Rp):</label>
                            <input type="number" id="input-cash-paid" class="form-control form-control-lg text-right font-weight-bold" placeholder="0">
                        </div>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            <button type="button" class="btn-quick-cash" id="btn-exact-cash">Uang Pas</button>
                            <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="50000">50.000</button>
                            <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="100000">100.000</button>
                            <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="200000">200.000</button>
                            <button type="button" class="btn-quick-cash btn-cash-preset" data-amount="500000">500.000</button>
                        </div>
                        <div class="p-2 rounded bg-light border d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold font-13">Kembalian:</span>
                            <span class="font-weight-bold font-18 text-success" id="label-change-amount">Rp 0</span>
                        </div>
                    </div>

                    <!-- Pane QRIS -->
                    <div class="tab-pane fade" id="pane-qris" role="tabpanel">
                        <div class="text-center py-3">
                            <i class="fas fa-qrcode fa-3x text-primary mb-2"></i>
                            <p class="font-12 text-muted mb-2">Scan kode QRIS toko dengan aplikasi e-wallet pelanggan.</p>
                            <div class="form-group text-left mb-0">
                                <label class="font-12">Nomor Referensi Transaksi (Opsional):</label>
                                <input type="text" id="input-qris-ref" class="form-control form-control-sm" placeholder="Contoh: RRN / No. Ref QRIS">
                            </div>
                        </div>
                    </div>

                    <!-- Pane Transfer -->
                    <div class="tab-pane fade" id="pane-transfer" role="tabpanel">
                        <div class="form-group mb-2">
                            <label class="font-12">Bank Tujuan / Referensi Transfer:</label>
                            <input type="text" id="input-transfer-ref" class="form-control form-control-sm" placeholder="Contoh: BCA - No. Ref 12345">
                        </div>
                    </div>

                    <!-- Pane Split Payment -->
                    <div class="tab-pane fade" id="pane-split" role="tabpanel">
                        <div class="form-group mb-2">
                            <label class="font-12">Porsi Tunai (Rp):</label>
                            <input type="number" id="split-cash-amount" class="form-control form-control-sm text-right" value="0">
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-12">Porsi Non-Tunai (QRIS / Transfer) (Rp):</label>
                            <input type="number" id="split-noncash-amount" class="form-control form-control-sm text-right" value="0">
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-12">Metode Non-Tunai:</label>
                            <select id="split-noncash-method" class="form-control form-control-sm">
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="card">Kartu Debit/Kredit</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3 mb-0">
                    <label class="font-12">Catatan Transaksi (Opsional):</label>
                    <input type="text" id="input-order-notes" class="form-control form-control-sm" placeholder="Contoh: Pelanggan minta botol dibungkus plastik">
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success btn-sm font-weight-bold px-4" id="btn-submit-payment">
                    <i class="fas fa-check-circle me-1"></i> Selesaikan Transaksi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL BUKA SHIFT -->
<div class="modal fade" id="modal-open-shift" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-key me-1"></i> Buka Shift Kasir</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label class="font-weight-bold font-12">Modal Awal Laci Kas (Rp):</label>
                    <input type="number" id="open-shift-cash" class="form-control text-right font-weight-bold" value="100000" min="0">
                    <small class="text-muted font-11">Uang pecahan kecil untuk kembalian.</small>
                </div>
                <div class="form-group mb-0">
                    <label class="font-12">Catatan Shift (Opsional):</label>
                    <input type="text" id="open-shift-notes" class="form-control form-control-sm" placeholder="Shift Pagi / Reguler">
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-open-shift">Buka Shift</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TUTUP SHIFT -->
<div class="modal fade" id="modal-close-shift" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-sign-out-alt me-1"></i> Rekonsiliasi Tutup Shift Kasir</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="bg-light p-2 rounded mb-3 font-12" id="close-shift-summary-box">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Modal Awal Kas:</span>
                        <span class="font-weight-bold" id="shift-summary-opening">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Total Penjualan Tunai:</span>
                        <span class="font-weight-bold" id="shift-summary-cash-in">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Penjualan QRIS/Non-Tunai:</span>
                        <span class="font-weight-bold" id="shift-summary-noncash">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-1 font-weight-bold">
                        <span>Total Kas Seharusnya Di Laci:</span>
                        <span class="text-primary font-14" id="shift-summary-expected">Rp 0</span>
                    </div>
                </div>

                <div class="form-group mb-2">
                    <label class="font-weight-bold font-12">Uang Fisik Dihitung (Rp): <span class="text-danger">*</span></label>
                    <input type="number" id="close-shift-actual" class="form-control text-right font-weight-bold font-16" value="0" min="0">
                </div>

                <div class="p-2 rounded border mb-2 d-flex justify-content-between align-items-center" id="box-cash-diff">
                    <span class="font-12 font-weight-bold">Selisih Kas Fisik:</span>
                    <span class="font-weight-bold font-14" id="label-cash-diff">Rp 0</span>
                </div>

                <div class="form-group mb-0">
                    <label class="font-12">Catatan Penutupan:</label>
                    <input type="text" id="close-shift-notes" class="form-control form-control-sm" placeholder="Catatan selisih kas / serah terima">
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning btn-sm font-weight-bold text-dark" id="btn-submit-close-shift">Tutup & Kunci Shift</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL RIWAYAT TRANSAKSI TERAKHIR -->
<div class="modal fade" id="modal-orders-history" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-history me-1"></i> Riwayat Transaksi Shift Berjalan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover table-striped table-sm font-12 mb-0" id="table-orders-history">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th>Jam</th>
                                <th>No. Nota</th>
                                <th>Pelanggan</th>
                                <th class="text-right">Total</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-orders-history">
                            <tr><td colspan="6" class="text-center text-muted py-3">Memuat riwayat transaksi...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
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
    let currentShiftActive = {{ $activeShift ? 'true' : 'false' }};

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    // Render cart items list & calculate total
    function renderCart() {
        let $container = $('#pos-cart-items');
        $container.empty();

        if (cart.length === 0) {
            $container.html(`
                <div class="text-center text-muted py-5" id="cart-empty-state">
                    <i class="fas fa-shopping-basket fa-3x mb-2 text-light"></i>
                    <p class="font-13 mb-0">Keranjang kasir masih kosong.<br>Klik produk atau gunakan tombol Racik (F4).</p>
                </div>
            `);
            $('#label-subtotal').text('Rp 0');
            $('#label-grand-total').text('Rp 0');
            $('#checkout-grand-total').text('Rp 0');
            return;
        }

        let subtotal = 0;
        $.each(cart, function(idx, item) {
            let lineTotal = (item.quantity * item.unit_price) - (item.discount_amount || 0);
            subtotal += lineTotal;

            let badgeHtml = item.item_type === 'custom_blend' 
                ? '<span class="badge badge-info font-10 me-1">Racikan</span>' 
                : '';

            let rowHtml = `
                <div class="pos-cart-row" data-index="${idx}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            ${badgeHtml} <strong class="font-13 text-dark">${item.product_name}</strong>
                            ${item.bottle_label ? `<div class="font-11 text-muted">${item.bottle_label}</div>` : ''}
                        </div>
                        <button type="button" class="btn btn-link text-danger p-0 font-12 btn-remove-item" data-index="${idx}" title="Hapus Item">&times;</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <div class="d-flex align-items-center gap-1" style="width: 140px;">
                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 btn-qty-minus" data-index="${idx}">-</button>
                            <input type="number" class="form-control form-control-sm text-center py-0 px-1 input-item-qty" data-index="${idx}" value="${item.quantity}" min="1" step="1">
                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 btn-qty-plus" data-index="${idx}">+</button>
                            <span class="font-11 text-muted ml-1">${item.unit_symbol || 'pcs'}</span>
                        </div>
                        <div class="text-right">
                            <div class="font-13 font-weight-bold text-dark">${formatRupiah(lineTotal)}</div>
                            <div class="font-10 text-muted">@ ${formatRupiah(item.unit_price)}</div>
                        </div>
                    </div>
                </div>
            `;
            $container.append(rowHtml);
        });

        let discountTotal = parseFloat($('#input-discount-total').val()) || 0;
        let grandTotal = Math.max(0, subtotal - discountTotal);

        $('#label-subtotal').text(formatRupiah(subtotal));
        $('#label-grand-total').text(formatRupiah(grandTotal));
        $('#checkout-grand-total').text(formatRupiah(grandTotal));
    }

    // Add Direct Product to Cart
    $(document).on('click', '.btn-add-product', function() {
        let id = $(this).data('id');
        let code = $(this).data('code');
        let name = $(this).data('name');
        let price = parseFloat($(this).data('price')) || 0;
        let unit = $(this).data('unit') || 'pcs';
        let stock = parseFloat($(this).data('stock')) || 0;

        let existing = cart.find(it => it.product_id === id && it.item_type === 'direct_product');
        if (existing) {
            if (existing.quantity + 1 > stock) {
                swal('Perhatian', `Stok ${name} hanya tersisa ${stock} ${unit}.`, 'warning');
                return;
            }
            existing.quantity += 1;
        } else {
            if (stock <= 0) {
                swal('Perhatian', `Stok ${name} sedang habis.`, 'warning');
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
        let idx = $(this).data('index');
        if (cart[idx]) {
            cart[idx].quantity += 1;
            renderCart();
        }
    });

    $(document).on('click', '.btn-qty-minus', function() {
        let idx = $(this).data('index');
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
        let idx = $(this).data('index');
        let val = parseFloat($(this).val()) || 1;
        if (cart[idx]) {
            cart[idx].quantity = Math.max(1, val);
            renderCart();
        }
    });

    $(document).on('click', '.btn-remove-item', function() {
        let idx = $(this).data('index');
        cart.splice(idx, 1);
        renderCart();
    });

    $('#btn-clear-cart').on('click', function() {
        if (cart.length > 0) {
            swal({
                title: 'Kosongkan Keranjang?',
                text: 'Seluruh item transaksi kasir saat ini akan dibatalkan.',
                icon: 'warning',
                buttons: ['Tidak', 'Ya, Kosongkan'],
                dangerMode: true,
            }).then(function(ok) {
                if (ok) {
                    cart = [];
                    $('#input-discount-total').val(0);
                    renderCart();
                }
            });
        }
    });

    $('#input-discount-total').on('input', function() {
        renderCart();
    });

    // Quick Search & Category Filter
    let searchTimer = null;
    function fetchProducts() {
        let q = $('#pos-search-input').val();
        let type = $('#pos-type-filter').val();

        $.ajax({
            url: '{{ route("pos.search") }}',
            data: { q: q, type: type },
            dataType: 'json',
            success: function(res) {
                let $grid = $('#pos-products-grid');
                $grid.empty();

                if (res.results && res.results.length > 0) {
                    $('#products-count-label').text(`Ditemukan ${res.results.length} produk.`);
                    $.each(res.results, function(_, p) {
                        let colHtml = `
                            <div class="col mb-2">
                                <div class="pos-card-product shadow-sm btn-add-product" data-id="${p.id}" data-code="${p.product_code}" data-name="${p.name}" data-price="${p.retail_price}" data-stock="${p.stock_quantity}" data-unit="${p.unit_symbol}">
                                    <div>
                                        <div class="prod-name text-truncate" title="${p.name}">${p.name}</div>
                                        <div class="font-11 text-muted">${p.product_code} ${p.brand_name ? '• ' + p.brand_name : ''}</div>
                                    </div>
                                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                                        <div class="prod-price">${p.retail_price_formatted}</div>
                                        <div class="prod-stock">${p.stock_quantity} ${p.unit_symbol}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                        $grid.append(colHtml);
                    });
                } else {
                    $('#products-count-label').text('0 produk ditemukan.');
                    $grid.html('<div class="col-12 text-center text-muted py-4">Tidak ada produk yang cocok dengan pencarian.</div>');
                }
            }
        });
    }

    $('#pos-search-input').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchProducts, 250);
    });

    $('#pos-type-filter').on('change', function() {
        fetchProducts();
    });

    // RACIK PARFUM (F4) LOGIC & SIMULATION
    $('#btn-modal-racik').on('click', function() {
        $('#modal-racik').modal('show');
        simulateRacik();
    });

    function simulateRacik() {
        let bibitId = $('#racik-bibit-id').val();
        let bottleId = $('#racik-bottle-id').val();
        let solventId = $('#racik-solvent-id').val();
        let capacity = parseFloat($('#racik-capacity').val()) || 30;
        let ratio = $('#racik-ratio').val();
        let qty = parseFloat($('#racik-qty-bottles').val()) || 1;
        let markup = parseFloat($('#racik-markup').val()) || 2.0;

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
                    let d = res.data;
                    $('#preview-bibit-qty').text(d.bibit_qty + ' ml');
                    $('#preview-solvent-qty').text(d.solvent_qty + ' ml');
                    $('#preview-bottle-qty').text(d.bottle_qty + ' pcs');
                    $('#preview-total-hpp').text(formatRupiah(d.total_hpp));
                    $('#preview-sell-price').text(formatRupiah(d.sell_price));
                    $('#preview-margin').text(d.margin + '%');

                    if ($('#racik-custom-price').val() == 0 || !$('#racik-custom-price').data('edited')) {
                        $('#racik-custom-price').val(d.sell_price);
                    }

                    if (!d.feasible) {
                        $('#racik-stock-warning').removeClass('d-none');
                    } else {
                        $('#racik-stock-warning').addClass('d-none');
                    }
                }
            }
        });
    }

    $('#racik-bottle-id, #racik-bibit-id, #racik-solvent-id, #racik-ratio').on('change', function() {
        simulateRacik();
    });
    $('#racik-capacity, #racik-qty-bottles, #racik-markup').on('input', function() {
        simulateRacik();
    });
    $('#racik-custom-price').on('input', function() {
        $(this).data('edited', true);
    });

    $('#btn-add-racik-to-cart').on('click', function() {
        let bibitId = parseInt($('#racik-bibit-id').val());
        let bottleId = parseInt($('#racik-bottle-id').val());
        let solventId = parseInt($('#racik-solvent-id').val());
        let capacity = parseFloat($('#racik-capacity').val()) || 30;
        let ratio = $('#racik-ratio').val();
        let qty = parseFloat($('#racik-qty-bottles').val()) || 1;
        let price = parseFloat($('#racik-custom-price').val()) || 0;
        let label = $('#racik-bottle-label').val();

        if (!bibitId || !bottleId) {
            swal('Peringatan', 'Silakan pilih botol dan bibit parfum.', 'warning');
            return;
        }

        let bibitName = $('#racik-bibit-id option:selected').data('name') || 'Bibit';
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

        $('#modal-racik').modal('hide');
        renderCart();
    });

    // CHECKOUT & BAYAR (F10)
    $('#btn-checkout-modal').on('click', function() {
        if (!currentShiftActive) {
            swal('Shift Kasir Belum Dibuka', 'Silakan buka shift kasir terlebih dahulu.', 'warning').then(() => {
                $('#modal-open-shift').modal('show');
            });
            return;
        }
        if (cart.length === 0) {
            swal('Keranjang Kosong', 'Tambahkan minimal satu produk ke keranjang kasir.', 'info');
            return;
        }

        let discountTotal = parseFloat($('#input-discount-total').val()) || 0;
        let subtotal = 0;
        $.each(cart, function(_, it) {
            subtotal += (it.quantity * it.unit_price) - (it.discount_amount || 0);
        });
        let grandTotal = Math.max(0, subtotal - discountTotal);

        $('#input-cash-paid').val(grandTotal);
        $('#label-change-amount').text('Rp 0');
        $('#modal-checkout').modal('show');
    });

    $('#input-cash-paid').on('input', function() {
        let paid = parseFloat($(this).val()) || 0;
        let discountTotal = parseFloat($('#input-discount-total').val()) || 0;
        let subtotal = 0;
        $.each(cart, function(_, it) {
            subtotal += (it.quantity * it.unit_price) - (it.discount_amount || 0);
        });
        let grandTotal = Math.max(0, subtotal - discountTotal);
        let change = Math.max(0, paid - grandTotal);
        $('#label-change-amount').text(formatRupiah(change));
    });

    $('#btn-exact-cash').on('click', function() {
        let discountTotal = parseFloat($('#input-discount-total').val()) || 0;
        let subtotal = 0;
        $.each(cart, function(_, it) {
            subtotal += (it.quantity * it.unit_price) - (it.discount_amount || 0);
        });
        let grandTotal = Math.max(0, subtotal - discountTotal);
        $('#input-cash-paid').val(grandTotal).trigger('input');
    });

    $('.btn-cash-preset').on('click', function() {
        let amt = parseFloat($(this).data('amount')) || 0;
        $('#input-cash-paid').val(amt).trigger('input');
    });

    // SUBMIT PAYMENT / FINISH SALE
    $('#btn-submit-payment').on('click', function() {
        let activeTab = $('#payment-tabs .nav-link.active').attr('id');
        let payments = [];

        let discountTotal = parseFloat($('#input-discount-total').val()) || 0;
        let subtotal = 0;
        $.each(cart, function(_, it) {
            subtotal += (it.quantity * it.unit_price) - (it.discount_amount || 0);
        });
        let grandTotal = Math.max(0, subtotal - discountTotal);

        if (activeTab === 'tab-cash') {
            let paid = parseFloat($('#input-cash-paid').val()) || 0;
            if (paid < grandTotal) {
                swal('Perhatian', 'Uang tunai yang diterima kurang dari total belanja.', 'warning');
                return;
            }
            payments.push({
                method: 'cash',
                amount: paid
            });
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
            let cashAmt = parseFloat($('#split-cash-amount').val()) || 0;
            let nonCashAmt = parseFloat($('#split-noncash-amount').val()) || 0;
            if (cashAmt + nonCashAmt < grandTotal) {
                swal('Perhatian', 'Kombinasi split payment kurang dari total belanja.', 'warning');
                return;
            }
            payments.push({ method: 'cash', amount: cashAmt });
            payments.push({
                method: $('#split-noncash-method').val(),
                amount: nonCashAmt
            });
        }

        let checkoutPayload = {
            customer_id: $('#pos-customer-select').val() || null,
            discount_amount: discountTotal,
            tax_amount: 0,
            notes: $('#input-order-notes').val(),
            items: cart,
            payments: payments,
            _token: '{{ csrf_token() }}'
        };

        let $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...');

        $.ajax({
            url: '{{ route("pos.checkout") }}',
            type: 'POST',
            data: JSON.stringify(checkoutPayload),
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Selesaikan Transaksi');
                $('#modal-checkout').modal('hide');

                // Tampilkan popup sukses dan buka struk thermal
                swal({
                    title: 'Transaksi Berhasil!',
                    text: `No. Nota: ${res.order_no}\nKembalian: ${formatRupiah(res.change_amount)}`,
                    icon: 'success',
                    buttons: {
                        newSale: { text: 'Transaksi Baru', value: 'new' },
                        print: { text: 'Cetak Struk', value: 'print' }
                    }
                }).then(function(val) {
                    if (val === 'print') {
                        window.open(res.receipt_url, '_blank', 'width=380,height=600');
                    }
                    cart = [];
                    $('#input-discount-total').val(0);
                    renderCart();
                    fetchProducts();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Selesaikan Transaksi');
                let msg = xhr.responseJSON?.error || 'Gagal memproses transaksi kasir.';
                swal('Gagal', msg, 'error');
            }
        });
    });

    // SHIFT KASIR HANDLERS
    $('#btn-open-shift').on('click', function() {
        $('#modal-open-shift').modal('show');
    });

    $('#btn-submit-open-shift').on('click', function() {
        let cash = parseFloat($('#open-shift-cash').val()) || 0;
        let notes = $('#open-shift-notes').val();

        $.ajax({
            url: '{{ route("pos.shift.open") }}',
            type: 'POST',
            data: { opening_cash: cash, notes: notes, _token: '{{ csrf_token() }}' },
            success: function(res) {
                $('#modal-open-shift').modal('hide');
                swal('Berhasil!', res.success, 'success').then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                swal('Gagal', xhr.responseJSON?.error || 'Gagal membuka shift.', 'error');
            }
        });
    });

    $('#btn-close-shift').on('click', function() {
        $.ajax({
            url: '{{ route("pos.shift.summary") }}',
            type: 'GET',
            success: function(data) {
                $('#shift-summary-opening').text(formatRupiah(data.opening_cash));
                $('#shift-summary-cash-in').text(formatRupiah(data.cash_in));
                $('#shift-summary-noncash').text(formatRupiah(data.qris_in + data.transfer_in + data.card_in));
                $('#shift-summary-expected').text(formatRupiah(data.expected_cash));
                $('#close-shift-actual').val(data.expected_cash);
                $('#label-cash-diff').text('Rp 0').removeClass('text-danger text-success');
                $('#modal-close-shift').modal('show');
            },
            error: function() {
                swal('Gagal', 'Tidak dapat mengambil ringkasan shift.', 'error');
            }
        });
    });

    $('#close-shift-actual').on('input', function() {
        let actual = parseFloat($(this).val()) || 0;
        let expected = parseFloat($('#shift-summary-expected').text().replace(/[^0-9]/g, '')) || 0;
        let diff = actual - expected;

        if (diff === 0) {
            $('#label-cash-diff').text('Rp 0 (Pas)').removeClass('text-danger text-success').addClass('text-muted');
        } else if (diff > 0) {
            $('#label-cash-diff').text('+ ' + formatRupiah(diff) + ' (Lebih)').removeClass('text-danger text-muted').addClass('text-success');
        } else {
            $('#label-cash-diff').text('- ' + formatRupiah(Math.abs(diff)) + ' (Kurang)').removeClass('text-success text-muted').addClass('text-danger');
        }
    });

    $('#btn-submit-close-shift').on('click', function() {
        let actual = parseFloat($('#close-shift-actual').val()) || 0;
        let notes = $('#close-shift-notes').val();

        $.ajax({
            url: '{{ route("pos.shift.close") }}',
            type: 'POST',
            data: { actual_cash: actual, notes: notes, _token: '{{ csrf_token() }}' },
            success: function(res) {
                $('#modal-close-shift').modal('hide');
                swal('Shift Ditutup', res.success, 'success').then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                swal('Gagal', xhr.responseJSON?.error || 'Gagal menutup shift.', 'error');
            }
        });
    });

    // RECENT ORDERS HISTORY & VOID
    $('#btn-history-orders').on('click', function() {
        $('#modal-orders-history').modal('show');
        $.ajax({
            url: '{{ route("pos.orders") }}',
            type: 'GET',
            success: function(res) {
                let $tbody = $('#tbody-orders-history');
                $tbody.empty();

                if (res.orders && res.orders.length > 0) {
                    $.each(res.orders, function(_, o) {
                        let statusBadge = o.status === 'completed'
                            ? '<span class="badge badge-success font-10">Selesai</span>'
                            : '<span class="badge badge-danger font-10">Dibatalkan</span>';

                        let voidBtn = o.status === 'completed'
                            ? `<button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 btn-void-order" data-id="${o.id}" data-no="${o.order_no}" title="Batalkan Nota">Void</button>`
                            : '';

                        let tr = `
                            <tr>
                                <td>${o.created_at}</td>
                                <td><strong>${o.order_no}</strong></td>
                                <td>${o.customer_name}</td>
                                <td class="text-right font-weight-bold">${o.grand_total_formatted}</td>
                                <td>${statusBadge}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 btn-reprint-receipt" data-url="${o.receipt_url}" title="Cetak Nota"><i class="fas fa-print"></i></button>
                                    ${voidBtn}
                                </td>
                            </tr>
                        `;
                        $tbody.append(tr);
                    });
                } else {
                    $tbody.html('<tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi pada shift ini.</td></tr>');
                }
            }
        });
    });

    $(document).on('click', '.btn-reprint-receipt', function() {
        let url = $(this).data('url');
        window.open(url, '_blank', 'width=380,height=600');
    });

    $(document).on('click', '.btn-void-order', function() {
        let id = $(this).data('id');
        let orderNo = $(this).data('no');

        swal({
            title: `Batalkan Nota ${orderNo}?`,
            text: 'Semua item dan komponen stok akan dikembalikan ke kartu stok (reversal). Masukkan alasan:',
            content: {
                element: 'input',
                attributes: {
                    placeholder: 'Alasan pembatalan...',
                    type: 'text',
                },
            },
            icon: 'warning',
            buttons: ['Batal', 'Ya, Batalkan Nota'],
            dangerMode: true,
        }).then(function(reason) {
            if (reason) {
                $.ajax({
                    url: '{{ route("pos.void") }}',
                    type: 'POST',
                    data: { order_id: id, reason: reason, _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        swal('Berhasil!', res.success, 'success').then(() => {
                            $('#modal-orders-history').modal('hide');
                            fetchProducts();
                        });
                    },
                    error: function(xhr) {
                        swal('Gagal', xhr.responseJSON?.error || 'Gagal membatalkan nota.', 'error');
                    }
                });
            }
        });
    });

    // KEYBOARD SHORTCUTS (F2, F4, F8, F9, F10)
    $(document).on('keydown', function(e) {
        if (e.key === 'F2') {
            e.preventDefault();
            $('#pos-search-input').focus().select();
        } else if (e.key === 'F4') {
            e.preventDefault();
            $('#modal-racik').modal('show');
            simulateRacik();
        } else if (e.key === 'F8') {
            e.preventDefault();
            $('#btn-hold-bill').trigger('click');
        } else if (e.key === 'F9') {
            e.preventDefault();
            if (heldCart) {
                cart = heldCart;
                heldCart = null;
                renderCart();
                swal('Nota Dipulihkan', 'Nota transaksi yang ditahan berhasil dipulihkan.', 'info');
            } else {
                swal('Info', 'Tidak ada nota yang sedang ditahan.', 'info');
            }
        } else if (e.key === 'F10') {
            e.preventDefault();
            $('#btn-checkout-modal').trigger('click');
        }
    });

    // HOLD BILL & RECALL BILL
    $('#btn-hold-bill').on('click', function() {
        if (cart.length === 0) {
            swal('Perhatian', 'Keranjang kasir masih kosong untuk ditahan.', 'info');
            return;
        }
        heldCart = [...cart];
        cart = [];
        renderCart();
        swal('Nota Ditahan (F8)', 'Nota berhasil disimpan sementara. Tekan F9 untuk memulihkan.', 'info');
    });
});
</script>
@endpush
