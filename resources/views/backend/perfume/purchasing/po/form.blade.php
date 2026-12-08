@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .po-entry-page { padding-top: 14px; padding-bottom: 24px; }
    .po-entry-page .entry-card {
        overflow: hidden; border: 1px solid #e2e8f0; border-radius: 12px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .po-entry-page .entry-card .card-header {
        padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;
    }
    .po-entry-page .entry-card .card-header h6 { margin: 0; color: #1e293b; font-size: 13px; font-weight: 700; }
    .po-entry-page .entry-card .card-header h6 i { width: 20px; color: #6366f1; text-align: center; }
    .po-entry-page .entry-card .card-body { padding: 16px; }
    .po-entry-page .entry-card label { margin-bottom: 5px; color: #475569; font-size: 12px; }
    .po-entry-page .entry-card .form-control {
        min-height: 36px; padding: 7px 12px; border-color: #cbd5e1;
        border-radius: 6px; font-size: 13px;
    }
    .po-entry-page .entry-card .form-control:focus {
        border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
    }
    .po-entry-page textarea.form-control { min-height: auto; resize: vertical; }
    .po-entry-page .select2-container { width: 100% !important; }
    .po-entry-page .select2-container .select2-selection--single {
        height: 36px; padding: 4px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
    }
    .po-entry-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 0; color: #1e293b; font-size: 13px; line-height: 26px;
    }
    .po-entry-page .select2-container--default .select2-selection--single .select2-selection__arrow { height: 34px; }
    .po-entry-page .bootstrap-select > .dropdown-toggle {
        min-height: 36px; padding: 7px 12px; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #fff; color: #1e293b; font-size: 13px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .po-entry-page .bootstrap-select > .dropdown-toggle:focus,
    .po-entry-page .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
        outline: none !important;
    }
    .po-entry-page .bootstrap-select .dropdown-menu {
        z-index: 1060; border: 1px solid #e2e8f0; border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 13px;
    }
    .po-entry-page .bootstrap-select .dropdown-menu li a.dropdown-item {
        display: flex; align-items: center; gap: 4px; padding: 7px 12px;
    }
    .po-entry-page .bootstrap-select .dropdown-menu li.selected a { background: #eef2ff; color: #4338ca; }
    .po-entry-page .bootstrap-select .dropdown-menu .bs-searchbox .form-control { min-height: 34px; border: 1px solid #cbd5e1; }
    .po-entry-page .bootstrap-select.form-control { height: auto; min-height: 0; padding: 0; border: 0; background: transparent; box-shadow: none; }
    .supplier-info-box { border-color: #c7d2fe !important; background: #eef2ff !important; color: #475569; }
    .restock-card { border-color: #fde68a !important; background: #fffbeb; }
    .restock-card .card-body { background: transparent !important; }
    #table-po-items { margin: 0; font-size: 13px; }
    #table-po-items thead th {
        padding: 10px 8px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;
        color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em;
        text-transform: uppercase; vertical-align: middle; white-space: nowrap;
    }
    #table-po-items tbody td { padding: 9px 8px; border-color: #eef2f6; vertical-align: middle; }
    #table-po-items tbody tr:hover { background: #f8fafc; }
    .po-entry-page #table-po-items .form-control,
    .po-entry-page #table-po-items .input-group-text { min-height: 34px; border-color: #cbd5e1; font-size: 12px; }
    #table-po-items .btn-remove-line {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; padding: 0; border: 1px solid #fecaca;
        border-radius: 7px; background: #fff; color: #dc2626; font-size: 12px;
        line-height: 1; transition: background-color .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease;
    }
    #table-po-items .btn-remove-line:hover {
        border-color: #dc2626; background: #dc2626; color: #fff;
        box-shadow: 0 2px 8px rgba(220, 38, 38, .3);
    }
    #table-po-items .btn-remove-line:focus {
        outline: none; box-shadow: 0 0 0 .15rem rgba(220, 38, 38, .2);
    }
    #table-po-items .btn-remove-line:active {
        transform: translateY(1px);
    }
    #table-po-items .select-product + .bootstrap-select,
    #table-po-items .bootstrap-select { width: 100% !important; }
    #table-po-items .bootstrap-select > .dropdown-toggle {
        min-height: 34px; padding: 5px 8px; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #fff; color: #1e293b; font-size: 12px;
    }
    #table-po-items .bootstrap-select > .dropdown-toggle:focus,
    #table-po-items .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
        outline: none !important;
    }
    #table-po-items .bootstrap-select .dropdown-menu {
        z-index: 1080; min-width: 240px; max-width: 90vw; padding: 6px;
        border: 1px solid #e2e8f0; border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 12.5px;
    }
    #table-po-items .bootstrap-select .dropdown-menu .header { padding: 5px 8px; color: #94a3b8; font-size: 10.5px; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; }
    #table-po-items .bootstrap-select .dropdown-menu li a.dropdown-item { display: flex; align-items: center; gap: 3px; padding: 6px 9px; border-radius: 5px; }
    #table-po-items .bootstrap-select .dropdown-menu li.selected a { background: #eef2ff; color: #4338ca; }
    #table-po-items .bootstrap-select .bs-searchbox .form-control { min-height: 32px; border-radius: 6px; font-size: 12.5px; }
    body > .bootstrap-select.open > .dropdown-menu,
    body > .bootstrap-select > .dropdown-menu {
        z-index: 1080; min-width: 280px; max-width: min(420px, 92vw); padding: 6px;
        border: 1px solid #e2e8f0; border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 12.5px;
    }
    body > .bootstrap-select .dropdown-menu .header { padding: 5px 8px; color: #94a3b8; font-size: 10.5px; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; }
    body > .bootstrap-select .dropdown-menu li a.dropdown-item { display: flex; align-items: center; gap: 3px; padding: 6px 9px; border-radius: 5px; white-space: normal; }
    body > .bootstrap-select .dropdown-menu li.selected a { background: #eef2ff; color: #4338ca; }
    body > .bootstrap-select .bs-searchbox .form-control { min-height: 32px; border-radius: 6px; font-size: 12.5px; }
    .bootstrap-select .dropdown-menu .inner .close,
    .bootstrap-select .dropdown-menu button.close {
        display: inline-flex; align-items: center; justify-content: center;
        width: 24px; height: 24px; margin: 2px 0 0; padding: 0;
        border: 0; border-radius: 50%; background: transparent;
        color: #94a3b8; font-size: 16px; font-weight: 400; line-height: 1;
        opacity: 1; text-shadow: none; box-shadow: none;
        transition: background-color .15s ease, color .15s ease;
    }
    .bootstrap-select .dropdown-menu .inner .close:hover,
    .bootstrap-select .dropdown-menu button.close:hover {
        background: #fee2e2; color: #dc2626; opacity: 1;
    }
    .bootstrap-select .dropdown-menu .inner .close:focus,
    .bootstrap-select .dropdown-menu button.close:focus {
        outline: none; box-shadow: 0 0 0 .15rem rgba(220, 38, 38, .2);
    }
    .bootstrap-select .dropdown-menu .dropdown-header {
        display: flex; align-items: center; gap: 8px;
    }
    #table-po-items .bootstrap-select.form-control { height: auto; min-height: 0; padding: 0; border: 0; background: transparent; box-shadow: none; }
    #table-po-items .locked-product-field {
        display: flex; align-items: center; gap: 5px; width: 100%; min-height: 34px;
        padding: 5px 8px; overflow: hidden; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #f1f5f9; color: #64748b;
        font-size: 12px; line-height: 1.35; white-space: nowrap;
    }
    #table-po-items .locked-product-field span { overflow: hidden; text-overflow: ellipsis; }
    .po-entry-page .card-footer { border-top: 1px solid #e2e8f0; background: #f8fafc; }
    .po-entry-page .summary-table { font-size: 13px; }
    .po-entry-page .summary-table td { padding: 7px 4px; vertical-align: middle; }
    .po-entry-page .form-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
    .po-entry-page .form-actions .btn { min-height: 38px; padding: 7px 14px; border-radius: 7px; font-size: 13px; font-weight: 600; }
    #btn-add-line { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; }
    .po-entry-page .grand-total { color: #4f46e5; font-size: 17px; }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    @media (max-width: 575.98px) {
        .po-entry-page .form-actions { justify-content: stretch; }
        .po-entry-page .form-actions .btn { flex: 1 1 auto; }
        #table-po-items { min-width: 720px; }
    }
</style>
@endpush

@section('content')
@php
    $existingItemsPayload = isset($po)
        ? $po->items->map(function ($item) {
            return [
                'product_id' => (int) $item->product_id,
                'quantity' => (float) $item->quantity,
                'unit_cost' => (float) $item->unit_cost,
            ];
        })->values()->all()
        : [];
@endphp
<div class="content-wrapper">
    <div class="page-heading">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="card">
            <div class="card-body">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @foreach ($breadcrumbs as $breadcrumb)
                            @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                                <li class="breadcrumb-item">
                                    <a href="{{ $breadcrumb['url'] }}">
                                        <i class="fa {{ $loop->first ? 'fa-home' : 'fa-file-invoice' }}"></i>
                                        {{ $breadcrumb['name'] }}
                                    </a>
                                </li>
                            @else
                                <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content po-entry-page fade-in-up">
    <form id="form-purchase-order">
        @csrf
        @if(isset($po))
            <input type="hidden" name="po_id" value="{{ $publicId }}">
        @endif
        <div class="row">
            <!-- Kolom Kiri: Informasi Pemasok & Pengiriman -->
            <div class="col-lg-4">
                <div class="card entry-card mb-3">
                    <div class="card-header">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-truck-loading me-1"></i> 1. Informasi Pemasok / Supplier</h6>
                    </div>
                    <div class="card-body font-12">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Gudang Penerima <span class="text-danger">*</span></label>
                            <select id="select-warehouse" name="location_id"
                                    class="selectpicker form-control form-control-sm"
                                    data-width="100%"
                                    data-live-search="true"
                                    data-size="8"
                                    data-live-search-placeholder="Cari gudang..."
                                    data-header="Pilih Gudang"
                                    title="-- Pilih Gudang --"
                                    required>
                                <option value="" data-content="<i class='fa fa-warehouse text-muted me-1'></i> -- Pilih Gudang --">-- Pilih Gudang --</option>
                                @foreach($warehouses as $w)
                                    <option value="{{ $w->id }}"
                                        {{ (isset($po) && (int) $po->location_id === (int) $w->id) || (!isset($po) && (int) $warehouseId === (int) $w->id) ? 'selected' : '' }}
                                        data-content="<i class='fa fa-warehouse text-primary me-1'></i> {{ e($w->name) }} <small class='text-muted'>[{{ strtoupper($w->code) }}]</small>">
                                        {{ $w->name }} [{{ strtoupper($w->code) }}]
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Pilih Pemasok <span class="text-danger">*</span></label>
                            <select id="select-supplier" name="supplier_id"
                                    class="selectpicker form-control form-control-sm"
                                    data-width="100%"
                                    data-live-search="true"
                                    data-size="8"
                                    data-live-search-placeholder="Cari supplier..."
                                    data-header="Pilih Supplier"
                                    title="-- Pilih Supplier --"
                                    required>
                                <option value="" data-content="<i class='fa fa-truck-slash me-1'></i> -- Pilih Supplier --">-- Pilih Supplier --</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" 
                                        {{ isset($po) && (int) $po->supplier_id === (int) $s->id ? 'selected' : '' }}
                                        data-terms="{{ (int) $s->payment_terms_days }}"
                                        data-category="{{ $s->category }}"
                                        data-phone="{{ $s->phone }}"
                                        data-address="{{ $s->address }}"
                                        data-content="<i class='fa fa-truck text-primary me-1'></i> {{ e($s->name) }} <small class='text-muted'>[{{ strtoupper($s->category) }}]</small>">
                                        {{ $s->name }} [{{ strtoupper($s->category) }}]
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="box-supplier-info" class="p-2 rounded bg-light border mb-2 font-11 d-none">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Termin Tempo:</span>
                                <strong id="sup-terms-label">COD / Tunai</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Telepon/WA:</span>
                                <strong id="sup-phone-label">-</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Alamat:</span>
                                <span id="sup-address-label" class="text-truncate" style="max-width: 180px;">-</span>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Tanggal PO <span class="text-danger">*</span></label>
                            <div class="input-group date" id="dtp-po-date" data-target-input="nearest">
                                <input type="text" name="po_date" id="input-po-date" class="form-control datetimepicker-input" data-target="#dtp-po-date" value="{{ isset($po) && $po->po_date ? $po->po_date->format('Y-m-d') : date('Y-m-d') }}" autocomplete="off" required>
                                <div class="input-group-text cursor-pointer" data-target="#dtp-po-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Estimasi Barang Tiba (Est. Delivery)</label>
                            <div class="input-group date" id="dtp-expected-delivery-date" data-target-input="nearest">
                                <input type="text" name="expected_delivery_date" id="input-expected-delivery-date" class="form-control datetimepicker-input" data-target="#dtp-expected-delivery-date" placeholder="YYYY-MM-DD" value="{{ isset($po) && $po->expected_delivery_date ? $po->expected_delivery_date->format('Y-m-d') : '' }}" autocomplete="off">
                                <div class="input-group-text cursor-pointer" data-target="#dtp-expected-delivery-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Catatan PO / Instruksi Pengiriman</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="3" placeholder="Contoh: Mohon bibit kaleng segel utuh, botol dipacking kardus tebal...">{{ $po->notes ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Fast Restock Box Button -->
                <div class="card entry-card restock-card mb-3">
                    <div class="card-body p-3 font-12 bg-light">
                        <h6 class="font-weight-bold text-dark mb-1"><i class="fas fa-magic text-warning me-1"></i> Asisten Restock Cerdas</h6>
                        <p class="text-muted font-11 mb-2">Otomatis muat daftar barang yang stoknya sudah mencapai batas minimum (low stock alert).</p>
                        <button type="button" class="btn btn-outline-warning btn-sm btn-block w-100 font-weight-bold" id="btn-load-low-stock">
                            <i class="fas fa-exclamation-triangle me-1"></i> Muat Barang Stok Menipis
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Rincian Barang PO & Perhitungan Total -->
            <div class="col-lg-8">
                <div class="card entry-card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-boxes me-1"></i> 2. Rincian Barang Yang Dipesan</h6>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn-add-line">
                            <i class="fas fa-plus me-1"></i> Tambah Baris
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0" id="table-po-items">
                                <thead class="bg-light text-center">
                                    <tr>
                                        <th width="35%">Produk / Bahan</th>
                                        <th width="12%">Stok Saat Ini</th>
                                        <th width="15%">Qty Beli</th>
                                        <th width="18%">Harga Beli (Rp)</th>
                                        <th width="17%">Subtotal (Rp)</th>
                                        <th width="3%"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-po-items">
                                    <!-- Baris item akan ditambahkan via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="alert alert-info py-2 px-3 font-11 mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    <strong>Ketentuan HPP:</strong>
                                    Harga beli yang dimasukkan di PO ini akan menjadi acuan saat penerimaan barang fisik (GRN) untuk mengkalkulasi Moving Average Cost (HPP) produk secara otomatis.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless summary-table mb-3">
                                    <tr>
                                        <td class="text-muted">Subtotal Barang:</td>
                                        <td class="text-right font-weight-bold" id="display-subtotal">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Diskon PO (Rp):</td>
                                        <td class="text-right" style="width: 140px;">
                        <input type="number" name="discount_amount" id="input-discount" class="form-control form-control-sm text-right py-0 numeric-only" value="{{ $po->discount_amount ?? 0 }}" min="0" step="any" inputmode="decimal" autocomplete="off">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Pajak / PPN (Rp):</td>
                                        <td class="text-right" style="width: 140px;">
                        <input type="number" name="tax_amount" id="input-tax" class="form-control form-control-sm text-right py-0 numeric-only" value="{{ $po->tax_amount ?? 0 }}" min="0" step="any" inputmode="decimal" autocomplete="off">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Ongkos Kirim:</td>
                                        <td class="text-right" style="width: 140px;">
                        <input type="number" name="shipping_cost" id="input-shipping" class="form-control form-control-sm text-right py-0 numeric-only" value="{{ $po->shipping_cost ?? 0 }}" min="0" step="any" inputmode="decimal" autocomplete="off">
                                        </td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="font-weight-bold font-14">GRAND TOTAL:</td>
                                        <td class="text-right font-weight-bold font-16 text-primary" id="display-grand-total">Rp 0</td>
                                    </tr>
                                </table>

                                <div class="form-actions">
                                    <a href="{{ isset($po) ? route('purchasing.order.show', ['id' => $publicId]) : route('purchasing.orders') }}" class="btn btn-light border">Batal</a>
                                    <button type="submit" class="btn btn-success" id="btn-submit-po">
                                        <i class="fas {{ isset($po) ? 'fa-save' : 'fa-paper-plane' }} me-1"></i> {{ isset($po) ? 'Simpan Perubahan PO' : 'Terbitkan Purchase Order' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let productsCatalog = @json($products);
    const isEditMode = @json(isset($po));
    let existingItems = @json($existingItemsPayload);
    let lineIndex = 0;

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function addLine(productId = null, qty = 1, cost = null, locked = false) {
        let optionsHtml = '<option value="" data-content="<i class=\'fa fa-box-open text-muted me-1\'></i> Pilih Produk">-- Pilih Produk --</option>';
        $.each(productsCatalog, function(_, p) {
            let sel = (productId && p.id == productId) ? 'selected' : '';
            const unit = p.base_unit ? p.base_unit.symbol : 'pcs';
            const productName = escapeHtml(p.name);
            const productCode = escapeHtml(p.product_code);
            optionsHtml += `<option value="${p.id}" data-cost="${p.cost_price}" data-stock="${p.stock_quantity}" data-unit="${escapeHtml(unit)}" data-content="<i class='fa fa-box text-primary me-1'></i> ${productName} <small class='text-muted'>(${productCode})</small>" ${sel}>${productName} (${productCode})</option>`;
        });

        const lockedProduct = locked
            ? productsCatalog.find(function(p) { return Number(p.id) === Number(productId); })
            : null;
        const productLabel = lockedProduct
            ? `${escapeHtml(lockedProduct.name)} (${escapeHtml(lockedProduct.product_code)})`
            : '';
        const productField = locked
            ? `<div class="locked-product-field" title="Produk terkunci saat edit">
                    <i class="fa fa-box text-primary"></i>
                    <span>${productLabel}</span>
                    <i class="fa fa-lock text-muted ms-auto"></i>
                    <input type="hidden" name="items[${lineIndex}][product_id]" value="${productId}">
               </div>`
            : `<select name="items[${lineIndex}][product_id]"
                    class="selectpicker form-control form-control-sm select-product"
                    data-width="100%"
                    data-live-search="true"
                    data-size="8"
                    data-live-search-placeholder="Cari produk..."
                    data-header="Pilih Produk"
                    data-container="body"
                    title="-- Pilih Produk --"
                    required>
                ${optionsHtml}
               </select>`;

        let rowHtml = `
            <tr class="item-row" data-index="${lineIndex}">
                <td>
                    ${productField}
                </td>
                <td class="text-center align-middle font-11 text-muted stock-display">-</td>
                <td>
                    <div class="input-group input-group-sm">
                        <input type="number" name="items[${lineIndex}][quantity]" class="form-control text-center input-qty numeric-only" value="${qty}" min="0.1" step="any" inputmode="decimal" autocomplete="off" required>
                        <span class="input-group-text unit-symbol bg-light py-0">pcs</span>
                    </div>
                </td>
                <td>
                    <input type="number" name="items[${lineIndex}][unit_cost]" class="form-control text-right input-cost numeric-only" value="${cost !== null ? cost : 0}" min="0" step="any" inputmode="decimal" autocomplete="off" required>
                </td>
                <td class="text-right align-middle font-weight-bold line-subtotal">Rp 0</td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-remove-line" title="Hapus Baris" aria-label="Hapus Baris">
                        <i class="fa fa-ban"></i>
                    </button>
                </td>
            </tr>
        `;

        $('#tbody-po-items').append(rowHtml);

        let $newRow = $(`#tbody-po-items tr[data-index="${lineIndex}"]`);
        $newRow.find('.selectpicker').selectpicker();
        if (productId) {
            if (!locked) {
                $newRow.find('.select-product').val(String(productId)).trigger('changed.bs.select');
            } else if (lockedProduct) {
                const unit = lockedProduct.base_unit ? lockedProduct.base_unit.symbol : 'pcs';
                $newRow.find('.stock-display').text(`${lockedProduct.stock_quantity || 0} ${unit}`);
                $newRow.find('.unit-symbol').text(unit);
                calculateRow($newRow);
            }
            if (cost !== null) {
                $newRow.find('.input-cost').val(cost);
            }
        }

        lineIndex++;
    }

    // Add initial line
    $('#select-supplier').selectpicker();
    if (existingItems.length > 0) {
        $.each(existingItems, function(_, item) {
            addLine(item.product_id, item.quantity, item.unit_cost, isEditMode);
        });
    } else {
        addLine();
    }

    // Kunci input angka: hanya digit dan satu titik desimal, mengikuti form SO.
    function sanitizeNumericValue(raw) {
        let cleaned = String(raw || '').replace(/,/g, '.').replace(/[^0-9.]/g, '');
        const firstDot = cleaned.indexOf('.');
        if (firstDot !== -1) {
            cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
        }
        return cleaned;
    }

    $(document).on('keydown', '.numeric-only, input[type="number"]', function(e) {
        if (
            e.ctrlKey || e.metaKey || e.altKey ||
            ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(e.key)
        ) {
            return;
        }
        if (e.key === '.' || e.key === ',') {
            if (String($(this).val() || '').includes('.')) e.preventDefault();
            return;
        }
        if (!/^[0-9]$/.test(e.key)) e.preventDefault();
    });

    $(document).on('input', '.numeric-only, input[type="number"]', function() {
        const raw = String($(this).val() || '');
        const sanitized = sanitizeNumericValue(raw);
        if (raw !== sanitized) $(this).val(sanitized);
    });

    $(document).on('paste', '.numeric-only, input[type="number"]', function(e) {
        const clipboard = (e.originalEvent || e).clipboardData;
        if (!clipboard) return;
        e.preventDefault();
        const el = this;
        const start = el.selectionStart ?? 0;
        const end = el.selectionEnd ?? 0;
        const current = String(el.value || '');
        $(el).val(sanitizeNumericValue(current.slice(0, start) + clipboard.getData('text') + current.slice(end))).trigger('input');
    });

    $(document).on('drop', '.numeric-only, input[type="number"]', function(e) {
        e.preventDefault();
    });

    $(document).on('wheel', '.numeric-only, input[type="number"]', function() {
        $(this).trigger('blur');
    });

    const datePickerIcons = {
        time: 'fa fa-clock',
        date: 'fa fa-calendar',
        up: 'fa fa-chevron-up',
        down: 'fa fa-chevron-down',
        previous: 'fa fa-chevron-left',
        next: 'fa fa-chevron-right',
        today: 'fa fa-calendar-check',
        clear: 'fa fa-trash',
        close: 'fa fa-times'
    };

    $('#dtp-po-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: datePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });

    $('#dtp-expected-delivery-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        useCurrent: false,
        icons: datePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });

    $('#btn-add-line').on('click', function() {
        addLine();
    });

    $(document).on('click', '.btn-remove-line', function() {
        if ($('#tbody-po-items tr').length > 1) {
            const $row = $(this).closest('tr');
            $row.find('.selectpicker').each(function() {
                try { $(this).selectpicker('destroy'); } catch (err) { /* abaikan bila belum terinit */ }
            });
            $row.remove();
            calculateTotals();
        } else {
            Swal.fire({
                icon: 'warning',
                title: @json(__('perfume.text_attention')),
                text: @json(__('perfume.error_min_one_line'))
            });
        }
    });

    $(document).on('change changed.bs.select', '.select-product', function() {
        let $row = $(this).closest('tr');
        let $opt = $(this).find('option:selected');
        let cost = parseFloat($opt.data('cost')) || 0;
        let stock = parseFloat($opt.data('stock')) || 0;
        let unit = $opt.data('unit') || 'pcs';

        $row.find('.stock-display').text(`${stock} ${unit}`);
        $row.find('.unit-symbol').text(unit);
        $row.find('.input-cost').val(cost);

        calculateRow($row);
        calculateTotals();
    });

    $(document).on('input', '.input-qty, .input-cost', function() {
        let $row = $(this).closest('tr');
        calculateRow($row);
        calculateTotals();
    });

    function calculateRow($row) {
        let qty = parseFloat($row.find('.input-qty').val()) || 0;
        let cost = parseFloat($row.find('.input-cost').val()) || 0;
        let subtotal = Math.max(0, qty * cost);
        $row.find('.line-subtotal').text(formatRupiah(subtotal));
    }

    function calculateTotals() {
        let subtotal = 0;
        $('#tbody-po-items tr').each(function() {
            let qty = parseFloat($(this).find('.input-qty').val()) || 0;
            let cost = parseFloat($(this).find('.input-cost').val()) || 0;
            subtotal += (qty * cost);
        });

        let discount = parseFloat($('#input-discount').val()) || 0;
        let tax = parseFloat($('#input-tax').val()) || 0;
        let shipping = parseFloat($('#input-shipping').val()) || 0;

        let grandTotal = Math.max(0, subtotal - discount + tax + shipping);

        $('#display-subtotal').text(formatRupiah(subtotal));
        $('#display-grand-total').text(formatRupiah(grandTotal));
    }

    $('#input-discount, #input-tax, #input-shipping').on('input', function() {
        calculateTotals();
    });

    // Supplier selection
    $('#select-supplier').on('change', function() {
        let $opt = $(this).find('option:selected');
        let terms = parseInt($opt.data('terms')) || 0;
        let phone = $opt.data('phone') || '-';
        let address = $opt.data('address') || '-';

        if ($(this).val()) {
            $('#box-supplier-info').removeClass('d-none');
            $('#sup-terms-label').text(terms > 0 ? `${terms} Hari (Tempo)` : 'COD / Tunai Langsung');
            $('#sup-phone-label').text(phone);
            $('#sup-address-label').text(address);
        } else {
            $('#box-supplier-info').addClass('d-none');
        }
    });

    // Smart Low Stock Loader Button
    $('#btn-load-low-stock').on('click', function() {
        let $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Memuat data...');

        $.get('{{ route("purchasing.order.low_stock") }}', function(res) {
            $btn.prop('disabled', false).html('<i class="fas fa-exclamation-triangle me-1"></i> Muat Barang Stok Menipis');
            if (!res.products || res.products.length === 0) {
                Swal.fire({
                    title: 'Stok Aman',
                    text: 'Saat ini tidak ada produk yang berada di bawah batas minimum stok.',
                    icon: 'info'
                });
                return;
            }

            $('#tbody-po-items').empty();
            $.each(res.products, function(_, p) {
                let suggestedQty = Math.max(10, Math.ceil(p.min_stock_alert * 2 - p.stock_quantity));
                addLine(p.id, suggestedQty, p.cost_price);
            });

            calculateTotals();
            Swal.fire({
                title: 'Berhasil Dimuat!',
                text: `${res.products.length} produk stok menipis telah dimasukkan ke daftar PO.`,
                icon: 'success'
            });
        }).fail(function() {
            $btn.prop('disabled', false).html('<i class="fas fa-exclamation-triangle me-1"></i> Muat Barang Stok Menipis');
            Swal.fire({
                title: 'Gagal',
                text: 'Tidak dapat memuat data low stock.',
                icon: 'error'
            });
        });
    });

    // Submit PO
    $('#form-purchase-order').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit-po');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan PO...');

        $.ajax({
            url: @json(isset($po) ? route('purchasing.order.update', ['id' => $publicId]) : route('purchasing.order.save')),
            type: @json(isset($po) ? 'PUT' : 'POST'),
            data: $(this).serialize(),
            success: function(res) {
                @if(isset($po))
                Swal.fire({
                    title: 'Berhasil',
                    text: res.success,
                    icon: 'success',
                    confirmButtonColor: '#198754'
                }).then(function() {
                    window.location.href = res.redirect_url;
                });
                @else
                Swal.fire({
                    title: 'Purchase Order Berhasil Diterbitkan!',
                    text: `No. PO: ${res.po_no}`,
                    icon: 'success',
                    showDenyButton: true,
                    confirmButtonText: 'Ke Daftar PO',
                    denyButtonText: 'Cetak PO A4',
                    confirmButtonColor: '#198754',
                    denyButtonColor: '#0d6efd'
                }).then(function(result) {
                    if (result.isDenied) {
                        window.open(res.print_url, '_blank');
                    }
                    window.location.href = res.redirect_url;
                });
                @endif
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i> Terbitkan Purchase Order');
                Swal.fire({
                    title: 'Gagal Menerbitkan PO',
                    text: xhr.responseJSON?.error || 'Gagal menyimpan purchase order.',
                    icon: 'error'
                });
            }
        });
    });
});
</script>
@endpush
