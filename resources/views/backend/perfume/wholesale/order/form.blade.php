@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .wholesale-entry-page {
        padding-top: 14px;
        padding-bottom: 24px;
    }
    .entry-card {
        overflow: hidden;
        height: auto;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .entry-sidebar {
        display: flex;
        flex-direction: column;
    }
    .entry-sidebar .entry-card {
        flex: 0 0 auto;
        overflow: visible;
    }
    .entry-sidebar .entry-card:first-child {
        border-radius: 11px;
    }
    .entry-sidebar .entry-card .card-header {
        display: flex;
        align-items: center;
        min-height: 40px;
        padding: 10px 14px;
    }
    .entry-sidebar .entry-card .card-header h6 {
        font-size: 12px;
        line-height: 1.3;
    }
    .entry-sidebar .entry-card .card-header h6 i {
        width: 17px;
        color: #64748b;
        font-size: 12px;
    }
    .bootstrap-datetimepicker-widget {
        z-index: 1060 !important;
    }
    .entry-card .bootstrap-select > .dropdown-toggle {
        min-height: 36px;
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 13px;
    }
    .entry-card .bootstrap-select > .dropdown-toggle:focus,
    .entry-card .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
        outline: none !important;
    }
    .entry-card .bootstrap-select .dropdown-menu {
        z-index: 1060;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12);
        font-size: 13px;
    }
    .entry-card .bootstrap-select .dropdown-menu li a.dropdown-item {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 7px 12px;
    }
    .entry-card .bootstrap-select .dropdown-menu li.selected a {
        background: #eef2ff;
        color: #4338ca;
    }
    .entry-card .bootstrap-select .dropdown-menu .filter-option-inner-inner {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .entry-card .bootstrap-select .dropdown-menu .bs-searchbox .form-control {
        min-height: 32px;
        border-radius: 6px;
        font-size: 12.5px;
    }
    .entry-card .card-header {
        min-height: 48px;
        padding: 13px 16px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc !important;
    }
    .entry-card .card-header h6 {
        color: #1e293b !important;
        font-size: 13px;
        letter-spacing: .01em;
    }
    .entry-card .card-header h6 i {
        width: 19px;
        color: #4f46e5;
        text-align: center;
    }
    .entry-card .card-body {
        padding: 16px;
    }
    .entry-card label {
        margin-bottom: 5px;
        color: #475569;
        font-size: 12px;
    }
    .entry-card .form-control {
        min-height: 36px;
        border-color: #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
    }
    .entry-card .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
    }
    .entry-card textarea.form-control {
        min-height: auto;
    }
    #box-customer-credit {
        border-color: #c7d2fe !important;
        background: #eef2ff !important;
        color: #475569;
    }
    #box-customer-credit strong {
        color: #1e293b;
    }
    .items-card {
        height: auto;
    }
    .items-card .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    #btn-add-line {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }
    #table-order-items {
        min-width: 760px;
        margin-bottom: 0;
    }
    #table-order-items thead th {
        padding: 10px 8px;
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .02em;
        text-transform: uppercase;
        vertical-align: middle;
        white-space: nowrap;
    }
    #table-order-items tbody td {
        padding: 8px;
        border-color: #e2e8f0;
        vertical-align: middle;
    }
    #table-order-items tbody tr:hover {
        background: #f8fafc;
    }
    #table-order-items .form-control,
    #table-order-items .input-group-text {
        min-height: 34px;
        border-color: #cbd5e1;
        font-size: 12px;
    }
    #table-order-items .select-product + .bootstrap-select,
    #table-order-items .bootstrap-select {
        width: 100% !important;
    }
    #table-order-items .bootstrap-select > .dropdown-toggle {
        min-height: 34px;
        padding: 5px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 12px;
    }
    #table-order-items .bootstrap-select > .dropdown-toggle:focus,
    #table-order-items .bootstrap-select.show > .dropdown-toggle {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
        outline: none !important;
    }
    #table-order-items .bootstrap-select .dropdown-menu {
        z-index: 1080;
        min-width: 240px;
        max-width: 90vw;
        padding: 6px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12);
        font-size: 12.5px;
    }
    /* Dropdown di-render ke body agar tidak terpotong .table-responsive */
    body > .bootstrap-select.open > .dropdown-menu,
    body > .bootstrap-select > .dropdown-menu {
        z-index: 1080;
        min-width: 280px;
        max-width: min(420px, 92vw);
        padding: 6px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12);
        font-size: 12.5px;
    }
    body > .bootstrap-select .dropdown-menu .header {
        padding: 5px 8px;
        color: #94a3b8;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .03em;
        text-transform: uppercase;
    }
    body > .bootstrap-select .dropdown-menu li a.dropdown-item {
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 6px 9px;
        border-radius: 5px;
        white-space: normal;
    }
    body > .bootstrap-select .dropdown-menu li.selected a {
        background: #eef2ff;
        color: #4338ca;
    }
    body > .bootstrap-select .bs-searchbox .form-control {
        min-height: 32px;
        border-radius: 6px;
        font-size: 12.5px;
    }
    body > .bootstrap-select .no-results {
        padding: 8px 10px;
        color: #94a3b8;
        font-size: 12px;
    }
    #table-order-items .bootstrap-select .dropdown-menu .header {
        padding: 5px 8px;
        color: #94a3b8;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .03em;
        text-transform: uppercase;
    }
    #table-order-items .bootstrap-select .dropdown-menu li a.dropdown-item {
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 6px 9px;
        border-radius: 5px;
    }
    #table-order-items .bootstrap-select .dropdown-menu li.selected a {
        background: #eef2ff;
        color: #4338ca;
    }
    #table-order-items .bootstrap-select .bs-searchbox .form-control {
        min-height: 32px;
        border-radius: 6px;
        font-size: 12.5px;
    }
    /* Tombol close pada header dropdown bootstrap-select */
    .bootstrap-select .dropdown-menu .inner .close,
    .bootstrap-select .dropdown-menu button.close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        margin: 2px 0 0 0;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: #94a3b8;
        font-size: 16px;
        font-weight: 400;
        line-height: 1;
        opacity: 1;
        text-shadow: none;
        box-shadow: none;
        transition: background-color .15s ease, color .15s ease;
    }
    .bootstrap-select .dropdown-menu .inner .close:hover,
    .bootstrap-select .dropdown-menu button.close:hover {
        background: #fee2e2;
        color: #dc2626;
        opacity: 1;
    }
    .bootstrap-select .dropdown-menu .inner .close:focus,
    .bootstrap-select .dropdown-menu button.close:focus {
        outline: none;
        box-shadow: 0 0 0 .15rem rgba(220, 38, 38, .2);
    }
    .bootstrap-select .dropdown-menu .bs-actionsbox {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        padding: 4px 4px 6px;
    }
    .bootstrap-select .dropdown-menu .dropdown-header {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    /* Produk terkunci saat mode edit */
    #table-order-items .row-locked .bootstrap-select > .dropdown-toggle {
        background-color: #f1f5f9;
        border-color: #e2e8f0;
        color: #334155;
        cursor: not-allowed;
        box-shadow: none;
    }
    #table-order-items .row-locked .bootstrap-select > .dropdown-toggle .filter-option {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #table-order-items .locked-product-field {
        display: flex;
        align-items: center;
        gap: 2px;
        width: 100%;
        min-height: 34px;
        padding: 5px 8px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 12px;
        line-height: 1.35;
        white-space: nowrap;
    }
    #table-order-items .locked-product-field span {
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #table-order-items .row-locked .bootstrap-select > .dropdown-toggle::after {
        content: "\f023";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        font-size: 10px;
        color: #94a3b8;
        margin-left: .35rem;
        border: 0;
        width: auto;
        height: auto;
        vertical-align: baseline;
    }
    /* Tombol hapus baris produk */
    #table-order-items .btn-remove-line {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        padding: 0;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fff;
        color: #dc2626;
        font-size: 12px;
        line-height: 1;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease;
    }
    #table-order-items .btn-remove-line:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #fff;
        box-shadow: 0 2px 8px rgba(220, 38, 38, .3);
    }
    #table-order-items .btn-remove-line:focus {
        outline: none;
        box-shadow: 0 0 0 .15rem rgba(220, 38, 38, .2);
    }
    #table-order-items .btn-remove-line:active {
        transform: translateY(1px);
    }
    #table-order-items .line-subtotal {
        color: #1e293b;
        white-space: nowrap;
    }
    #table-order-items .stock-display {
        white-space: nowrap;
    }
    .items-card .card-footer {
        padding: 16px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc !important;
    }
    .order-summary {
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #fff;
    }
    .order-summary table {
        margin-bottom: 0 !important;
    }
    .order-summary td {
        padding: 5px 0;
        color: #64748b;
    }
    .order-summary td:last-child {
        color: #1e293b;
    }
    #display-grand-total {
        color: #4338ca !important;
        font-size: 19px;
    }
    .payment-box {
        padding: 13px 14px !important;
        border-color: #c7d2fe !important;
        border-radius: 9px !important;
        background: #eef2ff !important;
    }
    .payment-box .form-control {
        background: #fff;
    }
    .entry-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }
    .entry-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 38px;
        border-radius: 7px;
        font-weight: 600;
    }
    @media (max-width: 767.98px) {
        .entry-card {
            height: auto;
        }
        .items-card .card-footer {
            padding: 12px;
        }
        .entry-actions .btn {
            flex: 1 1 auto;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card">
      <div class="card-body">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            @foreach($breadcrumbs as $b)
              @if (!empty($b['url']) && $b['url'] !== '#')
                <li class="breadcrumb-item">
                  <a href="{{ $b['url'] }}">
                    <i class="fa {{ $loop->first ? 'fa-home' : ($loop->last ? 'fa-file-invoice' : 'fa-folder') }}"></i>
                    {{ $b['name'] }}
                  </a>
                </li>
              @else
                <li class="breadcrumb-item active">{{ $b['name'] }}</li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content wholesale-entry-page fade-in-up">
    <form id="form-wholesale-order">
        @csrf
        <div class="row">
            <!-- Kolom Kiri: Informasi Pelanggan & Pengiriman -->
                <div class="col-lg-4 entry-sidebar">
                <!-- Card Pelanggan -->
                <div class="card entry-card">
                    <div class="card-header py-2 bg-light">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-user-tie me-1"></i> {{ __('perfume.entry_customer_section') }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">{{ __('perfume.entry_select_customer') }} <span class="text-danger">*</span></label>
                            <select id="select-customer" name="customer_id"
                                    class="selectpicker form-control"
                                    data-width="100%"
                                    data-live-search="true"
                                    data-size="7"
                                    data-live-search-placeholder="{{ __('perfume.entry_customer_search_placeholder') }}"
                                    required>
                                <option value="" data-content="<i class='fa fa-user-slash me-1'></i> {{ __('perfume.entry_select_customer_placeholder') }}">{{ __('perfume.entry_select_customer_placeholder') }}</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->customer_id }}"
                                        {{ isset($order) && (int) $order->customer_id === (int) $c->customer_id ? 'selected' : '' }}
                                        data-type="{{ $c->customer_type }}"
                                        data-limit="{{ (float) $c->credit_limit }}"
                                        data-terms="{{ (int) $c->payment_terms_days }}"
                                        data-address="{{ $c->address }}"
                                        data-phone="{{ $c->phone }}"
                                        data-content="<i class='fa fa-user-circle text-primary me-1'></i> {{ e($c->customer_name) }} <small class='text-muted'>[{{ strtoupper($c->customer_type) }}]</small>">
                                        {{ $c->customer_name }} [{{ strtoupper($c->customer_type) }}] - {{ $c->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Info Plafon Kredit Box -->
                        <div id="box-customer-credit" class="p-2 rounded bg-light border mb-2 font-11 d-none">
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ __('perfume.text_classification') }}:</span>
                                <strong id="cust-type-label" class="text-uppercase">-</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ __('perfume.text_credit_limit_short') }}:</span>
                                <strong id="cust-limit-label" class="text-primary">Rp 0</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ __('perfume.text_default_term') }}:</span>
                                <strong id="cust-terms-label">{{ __('perfume.text_days_cod', ['days' => 0]) }}</strong>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">{{ __('perfume.text_order_date') }} <span class="text-danger">*</span></label>
                            <div class="input-group date" id="dtp-order-date" data-target-input="nearest">
                                <input type="text" name="order_date" id="input-order-date" class="form-control form-control-sm datetimepicker-input" data-target="#dtp-order-date" value="{{ isset($order) ? ($order->order_date ? $order->order_date->format('Y-m-d') : date('Y-m-d')) : date('Y-m-d') }}" autocomplete="off" required>
                                <div class="input-group-text cursor-pointer" data-target="#dtp-order-date" data-toggle="datetimepicker">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">{{ __('perfume.entry_due_date') }}</label>
                            <div class="input-group date" id="dtp-due-date" data-target-input="nearest">
                                <input type="text" name="due_date" id="input-due-date" class="form-control form-control-sm datetimepicker-input" data-target="#dtp-due-date" placeholder="YYYY-MM-DD" value="{{ isset($order) && $order->due_date ? $order->due_date->format('Y-m-d') : '' }}" autocomplete="off">
                                <div class="input-group-text cursor-pointer" data-target="#dtp-due-date" data-toggle="datetimepicker">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                            <small class="text-muted font-11">{{ __('perfume.help_due_date_empty') }}</small>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold font-12">{{ __('perfume.entry_reference_po') }}</label>
                            <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="{{ __('perfume.entry_reference_po_placeholder') }}" value="{{ $order->reference_no ?? '' }}">
                        </div>
                    </div>
                </div>

                <!-- Card Pengiriman -->
                <div class="card entry-card">
                    <div class="card-header py-2 bg-light">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-truck me-1"></i> {{ __('perfume.entry_shipping_section') }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">{{ __('perfume.entry_shipping_address') }}</label>
                            <textarea name="shipping_address" id="input-shipping-address" class="form-control form-control-sm" rows="2" placeholder="{{ __('perfume.entry_shipping_address_placeholder') }}">{{ $order->shipping_address ?? '' }}</textarea>
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">{{ __('perfume.col_courier_expedition') }}</label>
                            <input type="text" name="expedition" class="form-control form-control-sm" placeholder="{{ __('perfume.entry_expedition_placeholder') }}" value="{{ $order->expedition ?? '' }}">
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold font-12">{{ __('perfume.entry_tracking_no_optional') }}</label>
                            <input type="text" name="tracking_no" class="form-control form-control-sm" placeholder="{{ __('perfume.entry_tracking_no_placeholder') }}" value="{{ $order->tracking_no ?? '' }}">
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold font-12">{{ __('perfume.entry_shipping_cost') }}</label>
                            <input type="number" name="shipping_cost" id="input-shipping-cost" class="form-control form-control-sm text-right numeric-only" value="{{ isset($order) ? (float) $order->shipping_cost : 0 }}" min="0" step="any" inputmode="decimal" autocomplete="off">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Rincian Item Barang & Kalkulasi Total -->
            <div class="col-lg-8">
                <div class="card entry-card items-card">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center bg-light">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-boxes me-1"></i> {{ __('perfume.entry_items_section') }}</h6>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn-add-line">
                            <i class="fas fa-plus me-1"></i> {{ __('perfume.button_add_product_line') }}
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 font-12" id="table-order-items">
                                <thead class="bg-light text-center">
                                    <tr>
                                        <th width="35%">{{ __('perfume.col_product') }}</th>
                                        <th width="12%">{{ __('perfume.col_stock') }}</th>
                                        <th width="14%">{{ __('perfume.col_qty') }}</th>
                                        <th width="18%">{{ __('perfume.col_price_rupiah') }}</th>
                                        <th width="18%">{{ __('perfume.col_subtotal_rupiah') }}</th>
                                        <th width="3%"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-order-items">
                                    <!-- Baris item akan ditambahkan lewat JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold font-12">{{ __('perfume.entry_order_notes') }}</label>
                                    <textarea name="notes" class="form-control form-control-sm" rows="3" placeholder="{{ __('perfume.entry_order_notes_placeholder') }}">{{ $order->notes ?? '' }}</textarea>
                                </div>

                                <!-- Box Peringatan Limit Plafon Kredit -->
                                <div id="alert-credit-warning" class="alert alert-warning py-2 px-3 font-12 mb-0 d-none">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    <strong>{{ __('perfume.text_credit_limit_warning') }}</strong>
                                    <p class="mb-1" id="credit-warning-message">{{ __('perfume.text_credit_limit_exceeded') }}</p>
                                    <div class="form-check p-0">
                                        <label class="form-check-label font-weight-bold text-danger">
                                            <input type="checkbox" name="allow_overlimit" value="1" class="form-check-input">
                                            {{ __('perfume.text_allow_overlimit') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="order-summary mb-3">
                                <table class="table table-sm table-borderless font-12 mb-0">
                                    <tr>
                                        <td class="text-muted">{{ __('perfume.text_subtotal_items') }}:</td>
                                        <td class="text-right font-weight-bold" id="display-subtotal">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">{{ __('perfume.text_discount_invoice') }}</td>
                                        <td class="text-right" style="width: 140px;">
                                            <input type="number" name="discount_amount" id="input-discount-total" class="form-control form-control-sm text-right py-0 numeric-only" value="{{ isset($order) ? (float) $order->discount_amount : 0 }}" min="0" step="any" inputmode="decimal" autocomplete="off">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">{{ __('perfume.text_tax_ppn') }} (Rp):</td>
                                        <td class="text-right" style="width: 140px;">
                                            <input type="number" name="tax_amount" id="input-tax-total" class="form-control form-control-sm text-right py-0 numeric-only" value="{{ isset($order) ? (float) $order->tax_amount : 0 }}" min="0" step="any" inputmode="decimal" autocomplete="off">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">{{ __('perfume.text_shipping_cost') }}:</td>
                                        <td class="text-right font-weight-bold" id="display-shipping">Rp 0</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="font-weight-bold font-14">{{ __('perfume.text_grand_total') }}</td>
                                        <td class="text-right font-weight-bold font-16 text-primary" id="display-grand-total">Rp 0</td>
                                    </tr>
                                </table>
                                </div>

                                <!-- Pembayaran Uang Muka / DP -->
                                <div class="payment-box mb-3">
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold font-12">{{ __('perfume.text_down_payment') }}</label>
                                        <input type="number" name="paid_amount" id="input-paid-amount" class="form-control form-control-sm text-right font-weight-bold numeric-only" value="{{ isset($order) ? (float) $order->paid_amount : 0 }}" min="0" step="any" inputmode="decimal" autocomplete="off">
                                    </div>
                                    @php
                                        $selectedPaymentMethod = $initialPayment->payment_method ?? 'transfer';
                                    @endphp
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="font-11">{{ __('perfume.text_dp_payment_method') }}</label>
                                            <select name="payment_method" class="form-control form-control-sm font-11">
                                                <option value="transfer" {{ $selectedPaymentMethod === 'transfer' ? 'selected' : '' }}>{{ __('perfume.text_method_transfer') }}</option>
                                                <option value="cash" {{ $selectedPaymentMethod === 'cash' ? 'selected' : '' }}>{{ __('perfume.text_method_cash') }}</option>
                                                <option value="giro" {{ $selectedPaymentMethod === 'giro' ? 'selected' : '' }}>{{ __('perfume.text_method_giro') }}</option>
                                                <option value="qris" {{ $selectedPaymentMethod === 'qris' ? 'selected' : '' }}>{{ __('perfume.text_method_qris') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="font-11">{{ __('perfume.text_dp_reference') }}</label>
                                            <input type="text" name="payment_reference" class="form-control form-control-sm font-11" placeholder="{{ __('perfume.text_dp_reference_placeholder') }}" value="{{ $initialPayment->reference_no ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2 pt-1 border-top font-12">
                                        <span class="text-muted">{{ __('perfume.text_remaining_due') }}</span>
                                        <strong class="text-danger" id="display-unpaid-amount">Rp 0</strong>
                                    </div>
                                </div>

                                <div class="entry-actions">
                                    <a href="{{ isset($order) ? route('wholesale.order.show', ['id' => $editPublicId ?? $order->id]) : route('wholesale.orders') }}" class="btn btn-secondary btn-sm">{{ __('perfume.button_cancel') }}</a>
                                    <button type="submit" class="btn btn-success btn-sm font-weight-bold px-4" id="btn-submit-order">
                                        @if(isset($order))
                                            <i class="fas fa-save me-1"></i> {{ __('perfume.button_save_so_changes') }}
                                        @else
                                            <i class="fas fa-check-circle me-1"></i> {{ __('perfume.button_issue_so') }}
                                        @endif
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
    let lineIndex = 0;
    const isEditMode = @json(isset($order));
    const editOrderId = @json(isset($order) ? (int) $order->id : null);
    @php
        $existingItemsPayload = isset($order)
            ? $order->items->map(fn ($it) => [
                'product_id' => (int) $it->product_id,
                'quantity' => (float) $it->quantity,
                'unit_price' => (float) $it->unit_price,
            ])->values()->all()
            : [];
    @endphp
    const existingItems = {!! json_encode($existingItemsPayload) !!};

    $('.selectpicker').selectpicker();

    // Kunci input angka: hanya digit dan satu titik desimal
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
            if (String($(this).val() || '').includes('.')) {
                e.preventDefault();
            }
            return;
        }
        if (!/^[0-9]$/.test(e.key)) {
            e.preventDefault();
        }
    });

    $(document).on('input', '.numeric-only, input[type="number"]', function() {
        const raw = String($(this).val() || '');
        const sanitized = sanitizeNumericValue(raw);
        if (raw !== sanitized) {
            $(this).val(sanitized);
        }
        $(this).trigger('numeric:changed');
    });

    $(document).on('paste', '.numeric-only, input[type="number"]', function(e) {
        const clipboard = (e.originalEvent || e).clipboardData;
        if (!clipboard) {
            return;
        }
        e.preventDefault();
        const pasted = clipboard.getData('text') || '';
        const el = this;
        const start = el.selectionStart ?? 0;
        const end = el.selectionEnd ?? 0;
        const current = String(el.value || '');
        $(el).val(sanitizeNumericValue(current.slice(0, start) + pasted + current.slice(end)));
        $(el).trigger('input');
    });

    $(document).on('drop', '.numeric-only, input[type="number"]', function(e) {
        e.preventDefault();
    });

    // Cegah scroll mengubah nilai number input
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

    $('#dtp-order-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: datePickerIcons,
        buttons: {
            showToday: true,
            showClear: true,
            showClose: true
        }
    });

    $('#dtp-due-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        useCurrent: false,
        icons: datePickerIcons,
        buttons: {
            showToday: true,
            showClear: true,
            showClose: true
        }
    });

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    // Render opsi produk sekali saja, lalu dipakai ulang di setiap baris
    $(document).on('change input', '.input-price', function() {
        $(this).closest('tr').data('price-touched', true);
    });

    let productOptionsHtml = '<option value="" data-content="<i class=\'fa fa-box-open text-muted me-1\'></i> {{ __('perfume.text_select_product_option') }}">{{ __('perfume.text_select_product_option') }}</option>';
    $.each(productsCatalog, function(_, p) {
        let price = p.wholesale_price || p.retail_price;
        let unit = p.base_unit ? p.base_unit.symbol : 'pcs';
        productOptionsHtml += `<option value="${p.id}" data-price="${price}" data-stock="${p.stock_quantity}" data-unit="${escapeHtml(unit)}" data-content="<i class='fa fa-box text-primary me-1'></i> ${escapeHtml(p.name)} <small class='text-muted'>(${escapeHtml(p.product_code)})</small>">${escapeHtml(p.name)} (${escapeHtml(p.product_code)})</option>`;
    });

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text).replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    // Baris item lama saat edit dikunci produknya (hanya qty & harga yang bisa diubah)
    function addLine(productId = null, qty = 1, unitPrice = null, locked = false) {
        const rowIndex = lineIndex;
        let optionsHtml = productOptionsHtml.replace(
            '<option value=""',
            `<option value="" ${productId ? '' : 'selected'}`
        );

        const lockedProduct = locked && productId
            ? productsCatalog.find(function(p) {
                return Number(p.id) === Number(productId);
            })
            : null;
        const lockedLabel = lockedProduct
            ? `${escapeHtml(lockedProduct.name)} (${escapeHtml(lockedProduct.product_code)})`
            : `Produk #${productId}`;
        const productFieldHtml = locked
            ? `<div class="locked-product-field" title="{{ __('perfume.text_product_locked_edit') }}">
                   <i class="fa fa-box text-primary me-1"></i>
                   <span>${lockedLabel}</span>
                   <i class="fa fa-lock text-muted ms-auto"></i>
                   <input type="hidden" name="items[${rowIndex}][product_id]" value="${productId}">
               </div>`
            : `<select name="items[${rowIndex}][product_id]"
                       class="selectpicker form-control form-control-sm select-product"
                       data-width="100%"
                       data-live-search="true"
                       data-size="8"
                       data-live-search-placeholder="{{ __('perfume.text_product_search_placeholder') }}"
                       data-header="{{ __('perfume.text_choose_product') }}"
                       data-container="body"
                       data-dropdown-align-right="auto"
                       title="{{ __('perfume.text_select_product_option') }}"
                       required>
                   ${optionsHtml}
               </select>`;

        let rowHtml = `
            <tr class="item-row" data-index="${rowIndex}">
                <td>
                    ${productFieldHtml}
                </td>
                <td class="text-center align-middle font-11 text-muted stock-display">-</td>
                <td>
                    <div class="input-group input-group-sm">
                        <input type="number" name="items[${lineIndex}][quantity]" class="form-control text-center input-qty numeric-only" value="${qty}" min="0.1" step="any" inputmode="decimal" autocomplete="off" required>
                        <span class="input-group-text unit-symbol bg-light py-0">pcs</span>
                    </div>
                </td>
                <td>
                    <input type="number" name="items[${lineIndex}][unit_price]" class="form-control form-control-sm text-right input-price numeric-only" value="${unitPrice !== null ? unitPrice : 0}" min="0" step="any" inputmode="decimal" autocomplete="off" required>
                </td>
                <td class="text-right align-middle font-weight-bold line-subtotal">Rp 0</td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-remove-line" title="{{ __('perfume.button_remove_product_line') }}" aria-label="{{ __('perfume.button_remove_product_line') }}">
                        <i class="fa fa-ban"></i>
                    </button>
                </td>
            </tr>
        `;

        const $row = $(rowHtml);

        if (productId && !locked) {
            $row.find('.select-product').val(String(productId));
            if (unitPrice !== null) {
                $row.data('price-touched', true);
            }
        }
        if (productId && locked && unitPrice !== null) {
            $row.data('price-touched', true);
        }

        $('#tbody-order-items').append($row);

        // Inisialisasi selectpicker hanya untuk baris baru (hemat karena dropdown dirender saat dibuka)
        $row.find('.selectpicker').selectpicker();

        if (productId && !locked) {
            $row.find('.select-product').trigger('change');
        }

        if (locked) {
            $row.addClass('row-locked');
            if (lockedProduct) {
                $row.find('.stock-display').text(`${lockedProduct.stock_quantity || 0} ${lockedProduct.base_unit ? lockedProduct.base_unit.symbol : 'pcs'}`);
                $row.find('.unit-symbol').text(lockedProduct.base_unit ? lockedProduct.base_unit.symbol : 'pcs');
            }
            calculateRow($row);
        }

        lineIndex++;
    }

    // Baris awal: pakai item lama saat mode edit, atau 1 baris kosong saat order baru
    if (isEditMode && existingItems.length > 0) {
        existingItems.forEach(function(item) {
            // Produk baris lama dikunci; hanya qty & harga satuan yang bisa diubah.
            addLine(item.product_id, item.quantity, item.unit_price, true);
        });
    } else {
        addLine();
    }

    if (isEditMode) {
        $('#select-customer').trigger('change');
        calculateTotals();
    }

    $('#btn-add-line').on('click', function() {
        addLine();
    });

    $(document).on('click', '.btn-remove-line', function() {
        if ($('#tbody-order-items tr').length > 1) {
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
        let price = parseFloat($opt.data('price')) || 0;
        let stock = parseFloat($opt.data('stock')) || 0;
        let unit = $opt.data('unit') || 'pcs';

        $row.find('.stock-display').text(`${stock} ${unit}`);
        $row.find('.unit-symbol').text(unit);

        // Jangan timpa harga yang sudah diisi (mis. harga khusus saat edit faktur)
        if (!$row.data('price-touched')) {
            $row.find('.input-price').val(price);
        }

        calculateRow($row);
        calculateTotals();
    });

    $(document).on('input', '.input-qty, .input-price', function() {
        let $row = $(this).closest('tr');
        calculateRow($row);
        calculateTotals();
    });

    function calculateRow($row) {
        let qty = parseFloat($row.find('.input-qty').val()) || 0;
        let price = parseFloat($row.find('.input-price').val()) || 0;
        let subtotal = Math.max(0, qty * price);
        $row.find('.line-subtotal').text(formatRupiah(subtotal));
    }

    function calculateTotals() {
        let subtotal = 0;
        $('#tbody-order-items tr').each(function() {
            let qty = parseFloat($(this).find('.input-qty').val()) || 0;
            let price = parseFloat($(this).find('.input-price').val()) || 0;
            subtotal += (qty * price);
        });

        let discount = parseFloat($('#input-discount-total').val()) || 0;
        let tax = parseFloat($('#input-tax-total').val()) || 0;
        let shipping = parseFloat($('#input-shipping-cost').val()) || 0;

        let grandTotal = Math.max(0, subtotal - discount + tax + shipping);
        let paid = parseFloat($('#input-paid-amount').val()) || 0;
        let unpaid = Math.max(0, grandTotal - paid);

        $('#display-subtotal').text(formatRupiah(subtotal));
        $('#display-shipping').text(formatRupiah(shipping));
        $('#display-grand-total').text(formatRupiah(grandTotal));
        $('#display-unpaid-amount').text(formatRupiah(unpaid));

        // Cek limit kredit pelanggan
        let $custOpt = $('#select-customer option:selected');
        let creditLimit = parseFloat($custOpt.data('limit')) || 0;

        if (creditLimit > 0 && unpaid > creditLimit) {
            let over = unpaid - creditLimit;
            $('#credit-warning-message').text(@json(__('perfume.text_credit_exceeded_full')).replace(':unpaid', formatRupiah(unpaid)).replace(':limit', formatRupiah(creditLimit)).replace(':over', formatRupiah(over)));
            $('#alert-credit-warning').removeClass('d-none');
        } else {
            $('#alert-credit-warning').addClass('d-none');
        }
    }

    $('#input-discount-total, #input-tax-total, #input-shipping-cost, #input-paid-amount').on('input', function() {
        calculateTotals();
    });

    // Customer change event
    $('#select-customer').on('change changed.bs.select', function() {
        let $opt = $(this).find('option:selected');
        let type = $opt.data('type') || '-';
        let limit = parseFloat($opt.data('limit')) || 0;
        let terms = parseInt($opt.data('terms')) || 0;
        let address = $opt.data('address') || '';

        if ($(this).val()) {
            $('#box-customer-credit').removeClass('d-none');
            $('#cust-type-label').text(type);
            $('#cust-limit-label').text(formatRupiah(limit));
            $('#cust-terms-label').text(terms > 0 ? `${terms} {{ __('perfume.text_days_suffix') }}` : @json(__('perfume.text_days_cod', ['days' => 0])));
            $('#input-shipping-address').val(address);

            // Set default due date
            if (terms > 0) {
                let orderDate = $('#input-order-date').val() ? new Date($('#input-order-date').val()) : new Date();
                orderDate.setDate(orderDate.getDate() + terms);
                let yyyy = orderDate.getFullYear();
                let mm = String(orderDate.getMonth() + 1).padStart(2, '0');
                let dd = String(orderDate.getDate()).padStart(2, '0');
                $('#dtp-due-date').datetimepicker('date', `${yyyy}-${mm}-${dd}`);
            }
        } else {
            $('#box-customer-credit').addClass('d-none');
            $('#input-shipping-address').val('');
            $('#dtp-due-date').datetimepicker('clear');
        }

        calculateTotals();
    });

    // Submit Form Wholesale Order
    $('#form-wholesale-order').on('submit', function(e) {
        e.preventDefault();

        let $btn = $('#btn-submit-order');
        const btnDefaultHtml = $btn.html();
        const actionUrl = isEditMode
            ? '{{ isset($order) ? route("wholesale.order.update", ["id" => $editPublicId ?? $order->id]) : "" }}'
            : '{{ route("wholesale.order.save") }}';

        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_btn_saving_invoice') }}');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                if (isEditMode) {
                    Swal.fire({
                        title: @json(__('perfume.text_changes_saved')),
                        html: @json(__('perfume.text_invoice_updated_html')).replace(':no', $('<div>').text(res.order_no || '-').html()),
                        icon: 'success',
                        confirmButtonText: '<i class="fas fa-check me-1"></i> {{ __('perfume.button_view_detail') }}',
                        confirmButtonColor: '#2563eb'
                    }).then(function() {
                        window.location.href = res.detail_url || res.redirect_url;
                    });
                    return;
                }

                Swal.fire({
                    title: @json(__('perfume.text_order_created')),
                    html: @json(__('perfume.text_invoice_no_html')).replace(':no', $('<div>').text(res.order_no || '-').html()),
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-print me-1"></i> {{ __('perfume.button_print_invoice') }}',
                    cancelButtonText: @json(__('perfume.text_back_to_order_list')),
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#16a34a',
                    reverseButtons: true
                }).then(function(result) {
                    if (result && result.isConfirmed) {
                        window.open(res.invoice_url, '_blank');
                    }
                    window.location.href = res.redirect_url;
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(btnDefaultHtml);
                let msg = xhr.responseJSON?.error || xhr.responseJSON?.message || @json(__('perfume.text_order_save_failed'));
                Swal.fire({
                    icon: 'error',
                    title: isEditMode ? @json(__('perfume.text_save_changes_failed')) : @json(__('perfume.text_issue_order_failed')),
                    text: msg
                });
            }
        });
    });
});
</script>
@endpush
