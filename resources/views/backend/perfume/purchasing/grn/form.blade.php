@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .grn-entry-page { padding-top: 14px; padding-bottom: 24px; }
    .grn-entry-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .grn-entry-page .page-heading .card-body { padding: 12px 16px; }
    .grn-entry-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .grn-entry-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .grn-entry-page .breadcrumb-item a:hover { color: #2563eb; }
    .grn-entry-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .grn-entry-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .grn-entry-page > form { margin-top: 18px; }
    .grn-entry-page .entry-card {
        overflow: hidden; margin-bottom: 16px; border: 1px solid #e2e8f0;
        border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .grn-entry-page .entry-card .card-header {
        padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;
    }
    .grn-entry-page .entry-card .card-header h6 { margin: 0; color: #1e293b; font-size: 13px; font-weight: 700; }
    .grn-entry-page .entry-card .card-header h6 i { width: 20px; color: #6366f1; text-align: center; }
    .grn-entry-page .entry-card .card-body { padding: 16px; }
    .grn-entry-page .entry-card label { margin-bottom: 5px; color: #475569; font-size: 12px; }
    .grn-entry-page .entry-card .form-control {
        min-height: 36px; padding: 7px 12px; border-color: #cbd5e1;
        border-radius: 6px; font-size: 13px;
    }
    .grn-entry-page .entry-card .form-control:focus {
        border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
    }
    .grn-entry-page .grn-date-picker .input-group-text {
        min-width: 38px; justify-content: center; border-color: #cbd5e1;
        background: #fff; color: #64748b;
    }
    .grn-entry-page .grn-date-picker .form-control { min-height: 36px; }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    .grn-entry-page .bootstrap-select { width: 100% !important; }
    .grn-entry-page .bootstrap-select > .dropdown-toggle {
        min-height: 36px; padding: 7px 12px; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #fff; color: #1e293b; font-size: 13px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .grn-entry-page .bootstrap-select > .dropdown-toggle:focus,
    .grn-entry-page .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
        outline: none !important;
    }
    .grn-entry-page .bootstrap-select .dropdown-menu {
        z-index: 1060; border: 1px solid #e2e8f0; border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 13px;
    }
    .grn-entry-page .bootstrap-select .dropdown-menu li a.dropdown-item {
        display: flex; align-items: center; gap: 4px; padding: 7px 12px;
    }
    .grn-entry-page .bootstrap-select .dropdown-menu li.selected a { background: #eef2ff; color: #4338ca; }
    .grn-entry-page .bootstrap-select.form-control { height: auto; min-height: 0; padding: 0; border: 0; background: transparent; box-shadow: none; }
    .grn-entry-page .bootstrap-select .dropdown-menu .inner .close,
    .grn-entry-page .bootstrap-select .dropdown-menu button.close {
        display: inline-flex; align-items: center; justify-content: center;
        width: 24px; height: 24px; margin: 2px 0 0; padding: 0;
        border: 0; border-radius: 50%; background: transparent;
        color: #94a3b8; font-size: 16px; font-weight: 400; line-height: 1;
        opacity: 1; text-shadow: none; box-shadow: none;
        transition: background-color .15s ease, color .15s ease;
    }
    .grn-entry-page .bootstrap-select .dropdown-menu .inner .close:hover,
    .grn-entry-page .bootstrap-select .dropdown-menu button.close:hover {
        background: #fee2e2; color: #dc2626; opacity: 1;
    }
    .grn-entry-page .bootstrap-select .dropdown-menu .inner .close:focus,
    .grn-entry-page .bootstrap-select .dropdown-menu button.close:focus {
        outline: none; box-shadow: 0 0 0 .15rem rgba(220, 38, 38, .2);
    }
    body > .bootstrap-select .dropdown-menu .inner .close,
    body > .bootstrap-select .dropdown-menu button.close {
        display: inline-flex; align-items: center; justify-content: center;
        width: 24px; height: 24px; margin: 2px 0 0; padding: 0;
        border: 0; border-radius: 50%; background: transparent;
        color: #94a3b8; font-size: 16px; font-weight: 400; line-height: 1;
        opacity: 1; text-shadow: none; box-shadow: none;
        transition: background-color .15s ease, color .15s ease;
    }
    body > .bootstrap-select .dropdown-menu .inner .close:hover,
    body > .bootstrap-select .dropdown-menu button.close:hover {
        background: #fee2e2; color: #dc2626; opacity: 1;
    }
    body > .bootstrap-select .dropdown-menu .inner .close:focus,
    body > .bootstrap-select .dropdown-menu button.close:focus {
        outline: none; box-shadow: 0 0 0 .15rem rgba(220, 38, 38, .2);
    }
    body .bootstrap-select .dropdown-menu button.close {
        display: inline-flex !important; align-items: center; justify-content: center;
        width: 24px !important; height: 24px !important; margin: 2px 0 0 !important;
        padding: 0 !important; border: 0 !important; border-radius: 50% !important;
        background: transparent !important; color: #94a3b8 !important;
        font-size: 16px !important; font-weight: 400; line-height: 1 !important;
        opacity: 1 !important; text-shadow: none; box-shadow: none;
    }
    body .bootstrap-select .dropdown-menu button.close:hover {
        background: #fee2e2 !important; color: #dc2626 !important;
    }
    .grn-entry-page textarea.form-control { min-height: auto; resize: vertical; }
    .grn-entry-page .supplier-link {
        border-color: #c7d2fe !important; border-radius: 7px; background: #eef2ff !important;
        color: #475569;
    }
    .grn-entry-page .info-card { border-color: #bae6fd !important; background: #f0f9ff; }
    .grn-entry-page .info-card .card-body { background: transparent !important; }
    #table-grn-items { margin: 0; font-size: 13px; }
    #table-grn-items thead th {
        padding: 10px 8px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;
        color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em;
        text-transform: uppercase; vertical-align: middle; white-space: nowrap;
    }
    #table-grn-items tbody td { padding: 9px 8px; border-color: #eef2f6; vertical-align: middle; }
    #table-grn-items tbody tr:hover { background: #f8fafc; }
    #table-grn-items .form-control, #table-grn-items .input-group-text { min-height: 34px; border-color: #cbd5e1; font-size: 12px; }
    #table-grn-items .input-group-text { color: #64748b; }
    #table-grn-items .condition-select {
        appearance: none; -webkit-appearance: none; -moz-appearance: none;
        padding-right: 28px !important; cursor: pointer;
        background-color: #fff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364758b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important;
        background-position: right 9px center !important; background-repeat: no-repeat !important;
        background-size: 12px 12px !important;
    }
    #table-grn-items .bootstrap-select > .dropdown-toggle {
        min-height: 34px; padding: 5px 8px; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #fff; color: #1e293b; font-size: 12px;
    }
    #table-grn-items .bootstrap-select .dropdown-menu { z-index: 1080; min-width: 240px; border-radius: 8px; font-size: 12px; }
    #table-grn-items .bootstrap-select .dropdown-menu li a.dropdown-item { display: flex; align-items: center; gap: 3px; padding: 6px 9px; }
    #table-grn-items .bootstrap-select .bs-searchbox .form-control { min-height: 32px; border-radius: 6px; font-size: 12px; }
    #table-grn-items .btn-remove-line {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; padding: 0; border: 1px solid #fecaca;
        border-radius: 7px; background: #fff; color: #dc2626; font-size: 12px;
    }
    #table-grn-items .btn-remove-line:hover { border-color: #dc2626; background: #dc2626; color: #fff; }
    .grn-entry-page .card-footer { border-top: 1px solid #e2e8f0; background: #f8fafc; }
    .grn-entry-page .summary-box { border-color: #e2e8f0 !important; border-radius: 8px; }
    .grn-entry-page .summary-table { font-size: 13px; }
    .grn-entry-page .summary-table td { padding: 7px 4px; vertical-align: middle; }
    .grn-entry-page .grn-summary-column { margin-left: 50%; }
    .grn-entry-page .form-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
    .grn-entry-page .form-actions .btn { min-height: 38px; padding: 7px 14px; border-radius: 7px; font-size: 13px; font-weight: 600; }
    #btn-add-line { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; }
    @media (max-width: 575.98px) {
        .grn-entry-page .form-actions { justify-content: stretch; }
        .grn-entry-page .form-actions .btn { flex: 1 1 auto; }
        .grn-entry-page .grn-summary-column { margin-left: 0; }
        #table-grn-items { min-width: 760px; }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper grn-entry-page fade-in-up">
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

    <form id="form-goods-receipt">
        @csrf
        @if($sourcePo)
            <input type="hidden" name="purchase_order_id" value="{{ $sourcePo->id }}">
            <input type="hidden" name="supplier_id" value="{{ $sourcePo->supplier_id }}">
        @endif
        <div class="row">
            <!-- Kolom Kiri: Pemasok & Informasi Dokumen Supplier -->
            <div class="col-lg-4">
                <div class="card entry-card">
                    <div class="card-header">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-file-invoice me-1"></i> 1. Dokumen Penerimaan & Pemasok</h6>
                    </div>
                    <div class="card-body font-12">
                        @if(!$sourcePo)
                            <div class="supplier-link p-3 mb-3">
                                <div class="font-weight-bold mb-1"><i class="fas fa-link text-primary me-1"></i> Pilih Purchase Order Referensi</div>
                                <div class="text-muted font-11 mb-2">Supplier dan item GRN akan dimuat otomatis dari PO yang dipilih.</div>
                                <select id="select-source-po" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari nomor PO..." data-header="Pilih Purchase Order" data-container="body" title="-- Pilih Purchase Order --">
                                    <option value="" data-content="<i class='fa fa-file-invoice text-muted me-1'></i> -- Pilih Purchase Order --">-- Pilih Purchase Order --</option>
                                    @foreach($purchaseOrders as $purchaseOrder)
                                        <option value="{{ $purchaseOrder->id }}" data-content="<i class='fa fa-file-invoice text-primary me-1'></i> {{ e($purchaseOrder->po_no) }} <small class='text-muted'>- {{ e($purchaseOrder->supplier?->name) }}</small>">
                                            {{ $purchaseOrder->po_no }} - {{ $purchaseOrder->supplier?->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div class="alert supplier-link py-2 px-3 font-12 mb-3">
                                <i class="fas fa-link me-1"></i> Terhubung dengan <strong>{{ $sourcePo->po_no }}</strong>
                            </div>
                        @endif

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Pemasok / Supplier <span class="text-danger">*</span></label>
                            <select id="select-supplier" name="{{ $sourcePo ? '' : 'supplier_id' }}" class="selectpicker form-control form-control-sm" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari supplier..." data-header="Pilih Supplier" data-container="body" title="-- Pilih Supplier --" disabled required>
                                <option value="" data-content="<i class='fa fa-truck-slash text-muted me-1'></i> -- Pilih Supplier --">-- Pilih Supplier --</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" 
                                        data-terms="{{ (int) $s->payment_terms_days }}"
                                        data-phone="{{ $s->phone }}"
                                        data-content="<i class='fa fa-truck text-primary me-1'></i> {{ e($s->name) }} <small class='text-muted'>({{ e($s->supplier_code) }})</small>"
                                        {{ ($sourcePo && $sourcePo->supplier_id == $s->id) ? 'selected' : '' }}>
                                        {{ $s->name }} ({{ $s->supplier_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Tanggal Terima Fisik <span class="text-danger">*</span></label>
                            <div class="input-group date grn-date-picker" id="dtp-receipt-date" data-target-input="nearest">
                                <input type="text" name="receipt_date" id="input-receipt-date" class="form-control datetimepicker-input" data-target="#dtp-receipt-date" value="{{ date('Y-m-d') }}" autocomplete="off" required>
                                <div class="input-group-text cursor-pointer" data-target="#dtp-receipt-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">No. Surat Jalan (DO/SJ) Supplier</label>
                            <input type="text" name="supplier_delivery_note" class="form-control form-control-sm" placeholder="Contoh: SJ-LUZI-2026-987">
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">No. Faktur / Invoice Tagihan Supplier</label>
                            <input type="text" name="supplier_invoice_no" class="form-control form-control-sm" placeholder="Contoh: INV-998822">
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Jatuh Tempo Hutang (Tempo)</label>
                            <div class="input-group date grn-date-picker" id="dtp-due-date" data-target-input="nearest">
                                <input type="text" name="due_date" id="input-due-date" class="form-control datetimepicker-input" data-target="#dtp-due-date" placeholder="YYYY-MM-DD" autocomplete="off">
                                <div class="input-group-text cursor-pointer" data-target="#dtp-due-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                            </div>
                            <small class="text-muted font-11">Otomatis terisi sesuai termin tempo supplier.</small>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Catatan Kondisi Penerimaan</label>
                            <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Catatan fisik kaleng, segel botol, dsb..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Info HPP Auto Box -->
                <div class="card entry-card info-card">
                    <div class="card-body p-3 font-12 bg-light">
                        <h6 class="font-weight-bold text-info mb-1"><i class="fas fa-calculator me-1"></i> Moving Average Cost (HPP)</h6>
                        <p class="text-muted font-11 mb-0">
                            Sistem secara otomatis menghitung ulang HPP produk (*weighted moving average*) saat barang diterima, sehingga harga pokok racikan dan laba kotor selalu akurat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Rincian Barang Fisik Diterima & Kas -->
            <div class="col-lg-8">
                <div class="card entry-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-dolly-flatbed me-1"></i> 2. Rincian Barang Fisik Yang Diterima</h6>
                        <span class="badge badge-light text-primary font-11"><i class="fas fa-lock me-1"></i> Mengikuti PO</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 font-12" id="table-grn-items">
                                <thead class="bg-light text-center">
                                    <tr>
                                        <th width="30%">Produk / Bahan</th>
                                        <th width="14%">Qty Diterima</th>
                                        <th width="16%">Kondisi Fisik</th>
                                        <th width="14%">No. Lot/Batch</th>
                                        <th width="13%">Harga Beli (Rp)</th>
                                        <th width="13%">Subtotal</th>
                                        @if(!$sourcePo)
                                            <th width="3%"></th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody id="tbody-grn-items">
                                    @if($sourcePo)
                                        @foreach($sourcePo->items as $idx => $it)
                                            @php
                                                $remQty = max(0.0, (float) $it->quantity - (float) $it->received_quantity);
                                            @endphp
                                            <tr class="item-row" data-index="{{ $idx }}">
                                                <td>
                                                    <input type="hidden" name="items[{{ $idx }}][purchase_order_item_id]" value="{{ $it->id }}">
                                                    <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $it->product_id }}">
                                                    <strong>{{ $it->product?->name }}</strong>
                                                    <div class="font-11 text-muted">{{ $it->product?->product_code }} | Sisa PO: {{ number_format($remQty, 0, ',', '.') }} {{ $it->unit?->symbol ?? 'pcs' }}</div>
                                                </td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                         <input type="number" name="items[{{ $idx }}][quantity]" class="form-control text-center font-weight-bold input-qty numeric-only" value="{{ $remQty }}" min="0" max="{{ $remQty }}" step="any" inputmode="decimal" autocomplete="off" required>
                                                        <span class="input-group-text bg-light py-0">{{ $it->unit?->symbol ?? 'pcs' }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select name="items[{{ $idx }}][condition]" class="form-control form-control-sm font-11 condition-select">
                                                        <option value="good">Segel Utuh / Baik</option>
                                                        <option value="damaged">Penyok / Rusak</option>
                                                        <option value="seal_broken">Segel Terbuka</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="items[{{ $idx }}][batch_no]" class="form-control form-control-sm font-11" placeholder="Lot / Batch">
                                                </td>
                                                <td>
                                                     <input type="number" name="items[{{ $idx }}][unit_cost]" class="form-control form-control-sm text-right input-cost numeric-only" value="{{ (float) $it->unit_cost }}" min="0" step="any" inputmode="decimal" autocomplete="off" readonly required>
                                                </td>
                                                <td class="text-right align-middle font-weight-bold line-subtotal">Rp 0</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <i class="fas fa-arrow-up-right-from-square fa-lg mb-2 d-block text-primary"></i>
                                                Pilih PO referensi terlebih dahulu untuk memuat item penerimaan.
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer p-3">
                        <div class="row">
                            <div class="col-md-6 grn-summary-column">
                                <table class="table table-sm table-borderless summary-table mb-3">
                                    <tr class="border-top">
                                        <td class="font-weight-bold font-13">TOTAL TAGIHAN FAKTUR:</td>
                                        <td class="text-right font-weight-bold font-15 text-primary" id="display-total-invoice">Rp 0</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="font-weight-bold font-13 text-danger">SISA HUTANG (TEMPO):</td>
                                        <td class="text-right font-weight-bold font-15 text-danger" id="display-unpaid-amount">Rp 0</td>
                                    </tr>
                                </table>

                                <div class="form-actions">
                                    <a href="{{ route('purchasing.receipts') }}" class="btn btn-light border">Batal</a>
                                    <button type="submit" class="btn btn-success font-weight-bold px-4" id="btn-submit-grn" {{ !$sourcePo ? 'disabled' : '' }}{{ !$sourcePo ? ' title="Pilih PO terlebih dahulu"' : '' }}>
                                        <i class="fas fa-check-circle me-1"></i> Simpan Penerimaan Barang (GRN)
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
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let productsCatalog = @json($products);
    let lineIndex = $('#tbody-grn-items tr').length;
    let isSourcePo = {{ $sourcePo ? 'true' : 'false' }};

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function addLine(productId = null, qty = 1, cost = null) {
        let optionsHtml = '<option value="" data-content="<i class=\'fa fa-box-open text-muted me-1\'></i> Pilih Produk">-- Pilih Produk --</option>';
        $.each(productsCatalog, function(_, p) {
            let sel = (productId && p.id == productId) ? 'selected' : '';
            const unit = p.base_unit ? p.base_unit.symbol : 'pcs';
            const productName = escapeHtml(p.name);
            const productCode = escapeHtml(p.product_code);
            optionsHtml += `<option value="${p.id}" data-cost="${p.cost_price}" data-stock="${p.stock_quantity}" data-unit="${escapeHtml(unit)}" data-content="<i class='fa fa-box text-primary me-1'></i> ${productName} <small class='text-muted'>(${productCode})</small>" ${sel}>${productName} (${productCode})</option>`;
        });

        let rowHtml = `
            <tr class="item-row" data-index="${lineIndex}">
                <td>
                    <select name="items[${lineIndex}][product_id]" class="selectpicker form-control form-control-sm select-product" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari produk..." data-header="Pilih Produk" data-container="body" title="-- Pilih Produk --" required>
                        ${optionsHtml}
                    </select>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <input type="number" name="items[${lineIndex}][quantity]" class="form-control text-center font-weight-bold input-qty numeric-only" value="${qty}" min="0.1" step="any" inputmode="decimal" autocomplete="off" required>
                        <span class="input-group-text unit-symbol bg-light py-0">pcs</span>
                    </div>
                </td>
                <td>
                    <select name="items[${lineIndex}][condition]" class="form-control form-control-sm font-11 condition-select">
                        <option value="good">Segel Utuh / Baik</option>
                        <option value="damaged">Penyok / Rusak</option>
                        <option value="seal_broken">Segel Terbuka</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="items[${lineIndex}][batch_no]" class="form-control form-control-sm font-11" placeholder="Lot / Batch">
                </td>
                <td>
                    <input type="number" name="items[${lineIndex}][unit_cost]" class="form-control form-control-sm text-right input-cost numeric-only" value="${cost !== null ? cost : 0}" min="0" step="any" inputmode="decimal" autocomplete="off" required>
                </td>
                <td class="text-right align-middle font-weight-bold line-subtotal">Rp 0</td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-link text-danger p-0 btn-remove-line" title="Hapus Baris">&times;</button>
                </td>
            </tr>
        `;

        $('#tbody-grn-items').append(rowHtml);

        let $newRow = $(`#tbody-grn-items tr[data-index="${lineIndex}"]`);
        $newRow.find('.selectpicker').selectpicker();
        if (productId) {
            $newRow.find('.select-product').selectpicker('val', String(productId)).trigger('changed.bs.select');
            if (cost !== null) {
                $newRow.find('.input-cost').val(cost);
            }
        }

        lineIndex++;
    }

    if (isSourcePo) {
        // Calculate existing rows
        $('#tbody-grn-items tr').each(function() {
            calculateRow($(this));
        });
        calculateTotals();
    }

    $('#select-supplier').selectpicker();
    $('#select-source-po').selectpicker();

    $('#select-source-po').on('changed.bs.select', function() {
        const purchaseOrderId = $(this).val();
        if (purchaseOrderId) {
            window.location.href = `${@json(url('/admin/purchasing/receipts/add'))}/${purchaseOrderId}`;
        }
    });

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

    $('#dtp-receipt-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: datePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });

    $('#dtp-due-date').datetimepicker({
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
        if ($('#tbody-grn-items tr').length > 1) {
            $(this).closest('tr').remove();
            calculateTotals();
        } else {
            Swal.fire({
                title: 'Perhatian',
                text: 'Minimal harus ada 1 baris produk.',
                icon: 'warning'
            });
        }
    });

    $(document).on('change changed.bs.select', '.select-product', function() {
        let $row = $(this).closest('tr');
        let $opt = $(this).find('option:selected');
        let cost = parseFloat($opt.data('cost')) || 0;
        let unit = $opt.data('unit') || 'pcs';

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
        let totalInvoice = 0;
        $('#tbody-grn-items tr').each(function() {
            let qty = parseFloat($(this).find('.input-qty').val()) || 0;
            let cost = parseFloat($(this).find('.input-cost').val()) || 0;
            totalInvoice += (qty * cost);
        });

        let unpaid = totalInvoice;

        $('#display-total-invoice').text(formatRupiah(totalInvoice));
        $('#display-unpaid-amount').text(formatRupiah(unpaid));
    }

    // Supplier auto due date
    $('#select-supplier, #input-receipt-date').on('change changed.bs.select', function() {
        let $opt = $('#select-supplier option:selected');
        let terms = parseInt($opt.data('terms')) || 0;
        let receiptDate = $('#input-receipt-date').val() ? new Date($('#input-receipt-date').val()) : new Date();

        if (terms > 0) {
            receiptDate.setDate(receiptDate.getDate() + terms);
            let yyyy = receiptDate.getFullYear();
            let mm = String(receiptDate.getMonth() + 1).padStart(2, '0');
            let dd = String(receiptDate.getDate()).padStart(2, '0');
            $('#input-due-date').val(`${yyyy}-${mm}-${dd}`);
        } else {
            $('#input-due-date').val('');
        }
    }).trigger('change');

    // Submit GRN
    $('#form-goods-receipt').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit-grn');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan Penerimaan...');

        $.ajax({
            url: '{{ route("purchasing.receipt.save") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                Swal.fire({
                    title: 'Penerimaan Barang Berhasil Disimpan!',
                    text: `No. GRN: ${res.grn_no}\nStok telah ditambahkan & HPP telah diperbarui.`,
                    icon: 'success',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: 'Ke Daftar GRN',
                    denyButtonText: 'Cetak Bukti GRN',
                    cancelButtonText: 'Tutup',
                    confirmButtonColor: '#198754',
                    denyButtonColor: '#2563eb'
                }).then(function(result) {
                    if (result.isDenied) {
                        window.open(res.print_url, '_blank');
                    }
                    if (result.isConfirmed || result.isDenied) {
                        window.location.href = res.redirect_url;
                    }
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Simpan Penerimaan Barang (GRN)');
                Swal.fire({
                    title: 'Gagal Menyimpan GRN',
                    text: xhr.responseJSON?.error || 'Gagal memproses barang masuk.',
                    icon: 'error'
                });
            }
        });
    });
});
</script>
@endpush
