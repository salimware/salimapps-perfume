@extends('backend.common.main')

@section('title', $title)

@php
    $totalOrdered = (float) $order->items->sum(fn ($it) => (float) $it->quantity);
    $itemCount = $order->items->count();
    $shipAddress = $order->shipping_address ?: ($order->customer?->address ?: '-');
@endphp

@push('styles')
<style>
    .do-create-page {
        padding-top: 14px;
        padding-bottom: 24px;
    }
    .do-create-page .page-heading .card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
    }
    .do-create-page .page-heading .card-body {
        padding: 12px 16px;
    }
    .do-create-page .breadcrumb {
        margin-bottom: 0;
        padding: 0;
        background: transparent;
        font-size: 13px;
    }
    .do-create-page .breadcrumb-item a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #64748b;
        text-decoration: none;
    }
    .do-create-page .breadcrumb-item a:hover {
        color: #2563eb;
    }
    .do-create-page .breadcrumb-item.active {
        color: #1e293b;
        font-weight: 600;
    }
    .do-create-page .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        color: #cbd5e1;
    }

    /* Kartu ringkasan faktur asal */
    .do-hero {
        position: relative;
        overflow: hidden;
        padding: 18px 20px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }
    .do-hero::after {
        position: absolute;
        right: -40px;
        top: -50px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: #10b981;
        content: "";
        opacity: .07;
    }
    .do-hero .hero-eyebrow {
        margin-bottom: 2px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }
    .do-hero .hero-title {
        margin: 0;
        color: #0f172a;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
        word-break: break-word;
    }
    .do-hero .hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 18px;
        margin-top: 8px;
        color: #64748b;
        font-size: 12.5px;
    }
    .do-hero .hero-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .do-metrics > [class*="col-"] {
        margin-bottom: 12px;
    }
    .do-metric-card {
        height: 100%;
        margin: 0;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .do-metric-card .card-body {
        padding: 13px 16px;
    }
    .do-metric-card .metric-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .do-metric-card .metric-value {
        color: #0f172a;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.15;
    }
    .do-metric-card.accent-primary { border-left: 4px solid #6366f1; }
    .do-metric-card.accent-primary .metric-value { color: #4338ca; }
    .do-metric-card.accent-success { border-left: 4px solid #10b981; }
    .do-metric-card.accent-success .metric-value { color: #059669; }
    .do-metric-card.accent-info { border-left: 4px solid #0ea5e9; }
    .do-metric-card.accent-info .metric-value { color: #0284c7; }

    /* Panel */
    .do-card {
        margin-bottom: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .do-card .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        min-height: 46px;
        padding: 11px 16px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .do-card .card-header h6 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #1e293b;
        font-size: 13.5px;
        font-weight: 700;
    }
    .do-card .card-header h6 i {
        color: #94a3b8;
    }
    .do-card .card-body {
        padding: 16px;
    }
    .do-card .card-footer {
        padding: 12px 16px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .do-card .form-label-group {
        margin-bottom: 12px;
    }
    .do-card .form-label-group:last-child {
        margin-bottom: 0;
    }
    .do-card .form-label-group label {
        margin-bottom: 4px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }
    .do-card .form-control {
        border-color: #cbd5e1;
        border-radius: 6px;
        color: #1e293b;
        font-size: 13px;
    }
    .do-card .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .16);
    }
    .do-card .form-control[readonly] {
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
    }

    .source-box {
        padding: 12px 14px;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        font-size: 12.5px;
    }
    .source-box .source-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 3px 0;
        color: #64748b;
    }
    .source-box .source-row strong {
        color: #1e293b;
        text-align: right;
    }

    /* Tabel item */
    .do-items-table {
        margin-bottom: 0 !important;
        font-size: 12.5px;
    }
    .do-items-table thead th {
        padding: 10px 12px;
        background: #f8fafc;
        color: #334155;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: .02em;
        text-transform: uppercase;
        white-space: nowrap;
        vertical-align: middle;
        border-bottom: 1px solid #e2e8f0;
    }
    .do-items-table tbody td {
        padding: 10px 12px;
        vertical-align: middle;
        border-color: #eef2f6;
    }
    .do-items-table tbody tr:hover {
        background: #f8fafc;
    }
    .do-items-table .product-name {
        color: #1e293b;
        font-weight: 700;
    }
    .do-items-table .product-code {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 5px;
        background: #f1f5f9;
        color: #475569;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
    }
    .do-items-table .qty-ordered {
        color: #475569;
        font-weight: 600;
    }
    .do-items-table .input-group-text {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
    }
    .do-items-table input.qty-input {
        max-width: 110px;
        margin-left: auto;
        font-variant-numeric: tabular-nums;
    }
    .do-card input.qty-input.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 .15rem rgba(239, 68, 68, .14);
    }

    .do-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
    }
    .do-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 38px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.2;
    }
    @media (max-width: 767.98px) {
        .do-actions {
            justify-content: stretch;
        }
        .do-actions .btn {
            flex: 1 1 auto;
            justify-content: center;
        }
        .do-hero .hero-title {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper do-create-page fade-in-up">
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
                                        <i class="fa {{ $loop->first ? 'fa-home' : ($loop->last ? 'fa-truck' : 'fa-folder') }}"></i>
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

    <!-- Ringkasan faktur asal -->
    <div class="do-hero mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="hero-eyebrow">{{ __('perfume.text_delivery_order_from_invoice') }}</div>
                <h2 class="hero-title">{{ $order->order_no }}</h2>
                <div class="hero-meta">
                    <span><i class="fa fa-user-circle"></i> {{ $order->customer_name }}</span>
                    <span><i class="fa fa-calendar-alt"></i> {{ $order->order_date ? $order->order_date->format('d/m/Y') : '-' }}</span>
                    <span><i class="fa fa-map-marker-alt"></i> {{ \Illuminate\Support\Str::limit($shipAddress, 60) }}</span>
                </div>
            </div>
            <a href="{{ route('wholesale.order.show', ['id' => $order->public_id]) }}" class="btn btn-light border btn-sm font-weight-bold">
                <i class="fas fa-file-invoice me-1"></i> {{ __('perfume.text_view_invoice') }}
            </a>
        </div>
    </div>

    <div class="row do-metrics">
        <div class="col-md-4">
            <div class="card do-metric-card accent-primary">
                <div class="card-body">
                    <div class="metric-label"><i class="fa fa-boxes"></i> {{ __('perfume.text_metric_item_count') }}</div>
                    <div class="metric-value">{{ $itemCount }} <span class="font-13 font-weight-normal text-muted">{{ __('perfume.text_product_rows') }}</span></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card do-metric-card accent-info">
                <div class="card-body">
                    <div class="metric-label"><i class="fa fa-cube"></i> {{ __('perfume.text_metric_qty_ordered') }}</div>
                    <div class="metric-value">{{ number_format($totalOrdered, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card do-metric-card accent-success">
                <div class="card-body">
                    <div class="metric-label"><i class="fa fa-money-bill-wave"></i> {{ __('perfume.text_metric_invoice_value') }}</div>
                    <div class="metric-value">Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <form id="form-create-do">
        @csrf
        <input type="hidden" name="sales_order_id" value="{{ $order->public_id }}">
        <div class="row">
            <!-- Informasi Pengiriman -->
            <div class="col-lg-4">
                <div class="card do-card">
                    <div class="card-header">
                        <h6><i class="fas fa-truck"></i> {{ __('perfume.text_handover_data') }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-label-group">
                            <label>{{ __('perfume.entry_invoice_no') }}</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $order->order_no }}" readonly>
                        </div>
                        <div class="form-label-group">
                            <label>{{ __('perfume.entry_delivery_date') }} <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm" id="dtp-delivery-date" data-target-input="nearest">
                                <input type="text" name="delivery_date" id="input-delivery-date" class="form-control datetimepicker-input" data-target="#dtp-delivery-date" value="{{ date('Y-m-d') }}" autocomplete="off" required>
                                <div class="input-group-text cursor-pointer" data-target="#dtp-delivery-date" data-toggle="datetimepicker">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                        <div class="form-label-group">
                            <label>{{ __('perfume.entry_recipient_name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="recipient_name" class="form-control form-control-sm" value="{{ $order->customer_name }}" required>
                        </div>
                        <div class="row gx-2">
                            <div class="col-sm-6">
                                <div class="form-label-group">
                                    <label>{{ __('perfume.entry_driver_name') }}</label>
                                    <input type="text" name="driver_name" class="form-control form-control-sm" placeholder="Budi Santoso">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-label-group">
                                    <label>{{ __('perfume.entry_vehicle_plate') }}</label>
                                    <input type="text" name="vehicle_plate" class="form-control form-control-sm" placeholder="L 1234 AB" maxlength="15" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="form-label-group">
                            <label>{{ __('perfume.entry_expedition') }}</label>
                            <input type="text" name="expedition" class="form-control form-control-sm" value="{{ $order->expedition }}" placeholder="Indah Cargo / Dakota / J&T">
                        </div>
                        <div class="form-label-group">
                            <label>{{ __('perfume.entry_tracking_no') }}</label>
                            <input type="text" name="tracking_no" class="form-control form-control-sm" value="{{ $order->tracking_no }}" placeholder="RESI-123456789">
                        </div>
                        <div class="form-label-group">
                            <label>{{ __('perfume.entry_shipping_notes') }}</label>
                            <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="{{ __('perfume.text_handover_notes_placeholder') }}"></textarea>
                        </div>

                        <div class="source-box">
                            <div class="source-row"><span>{{ __('perfume.entry_shipping_address') }}</span><strong>{{ \Illuminate\Support\Str::limit($shipAddress, 40) }}</strong></div>
                            <div class="source-row"><span>{{ __('perfume.entry_payment_term') }}</span><strong>{{ $order->due_date ? __('perfume.text_term_until', ['date' => $order->due_date->format('d/m/Y')]) : __('perfume.text_term_cod') }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rincian Barang Yang Dikirim -->
            <div class="col-lg-8">
                <div class="card do-card">
                    <div class="card-header">
                        <h6><i class="fas fa-boxes"></i> {{ __('perfume.text_items_to_ship') }}</h6>
                        <span class="badge bg-light text-dark border font-weight-bold">{{ $itemCount }} {{ __('perfume.text_item_unit') }}</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table do-items-table">
                                <thead>
                                    <tr>
                                        <th width="40">#</th>
                                        <th>{{ __('perfume.col_product_name') }}</th>
                                        <th class="text-center">{{ __('perfume.text_qty_ordered') }}</th>
                                        <th class="text-center" width="200">{{ __('perfume.text_qty_to_ship') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($order->items as $idx => $it)
                                        <tr>
                                            <td class="text-muted">{{ $idx + 1 }}</td>
                                            <td>
                                                <div class="product-name">{{ $it->product_name }}</div>
                                                <span class="product-code">{{ $it->product_code }}</span>
                                            </td>
                                            <td class="text-center qty-ordered text-nowrap">
                                                {{ number_format((float) $it->quantity, 0, ',', '.') }} {{ $it->unit_symbol }}
                                            </td>
                                            <td>
                                                <input type="hidden" name="items[{{ $idx }}][sales_order_item_id]" value="{{ $it->id }}">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" name="items[{{ $idx }}][quantity]" class="form-control text-center font-weight-bold qty-input numeric-only" value="{{ (float) $it->quantity }}" max="{{ (float) $it->quantity }}" min="0" step="any" inputmode="decimal" autocomplete="off" data-qty-input required>
                                                    <span class="input-group-text">{{ $it->unit_symbol }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">{{ __('perfume.text_no_items_in_invoice') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="do-actions">
                            <a href="{{ route('wholesale.orders') }}" class="btn btn-light border btn-sm">
                                <i class="fas fa-times"></i> {{ __('perfume.button_cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-do">
                                <i class="fas fa-check-circle"></i> {{ __('perfume.button_issue_print_do') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .bootstrap-datetimepicker-widget {
        z-index: 1060 !important;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    /**
     * Kunci input numerik: hanya digit dan satu titik desimal.
     * Berlaku untuk semua elemen input, textarea, dan select yang diberi class
     * `numeric-only` (qty, harga, diskon, ongkir, nominal, dan sejenisnya).
     */
    const NUMERIC_SELECTOR = '.numeric-only';

    function sanitizeNumericValue(raw) {
        let cleaned = String(raw || '').replace(/,/g, '.').replace(/[^0-9.]/g, '');
        const firstDot = cleaned.indexOf('.');
        if (firstDot !== -1) {
            cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
        }
        return cleaned;
    }

    $(document).on('keydown', NUMERIC_SELECTOR, function(e) {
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

    $(document).on('input', NUMERIC_SELECTOR, function() {
        const raw = String($(this).val() || '');
        const sanitized = sanitizeNumericValue(raw);
        if (raw !== sanitized) {
            $(this).val(sanitized);
        }
        $(this).trigger('numeric:changed');
    });

    $(document).on('paste', NUMERIC_SELECTOR, function(e) {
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

    $(document).on('drop', NUMERIC_SELECTOR, function(e) {
        e.preventDefault();
    });

    // Cegah scroll mouse mengubah nilai input angka
    $(document).on('wheel', NUMERIC_SELECTOR, function() {
        $(this).trigger('blur');
    });

    /**
     * Validasi qty kirim: tidak boleh kosong, tidak negatif,
     * dan tidak melebihi qty dipesan.
     */
    function validateDoQty() {
        let valid = true;

        $('[data-qty-input]').each(function() {
            const $el = $(this);
            const val = parseFloat($el.val());
            const max = parseFloat($el.attr('max'));

            const isBad = $(this).val() === '' || isNaN(val) || val < 0 || (!isNaN(max) && val > max);
            $el.toggleClass('is-invalid', isBad);

            if (isBad) {
                valid = false;
            }
        });

        return valid;
    }

    $(document).on('input numeric:changed', '[data-qty-input]', function() {
        const $el = $(this);
        const val = parseFloat($el.val());
        const max = parseFloat($el.attr('max'));

        if ($el.val() === '' || isNaN(val) || val < 0 || (!isNaN(max) && val > max)) {
            $el.addClass('is-invalid');
        } else {
            $el.removeClass('is-invalid');
        }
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

    $('#dtp-delivery-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: datePickerIcons,
        buttons: {
            showToday: true,
            showClear: true,
            showClose: true
        }
    });

    $('#form-create-do').on('submit', function(e) {
        e.preventDefault();

        if (!validateDoQty()) {
            Swal.fire({
                icon: 'warning',
                title: '{{ __('perfume.error_do_qty_invalid_title') }}',
                text: '{{ __('perfume.error_do_qty_invalid') }}'
            });
            return;
        }

        let $btn = $('#btn-submit-do');
        const defaultHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.button_saving_do') }}');

        $.ajax({
            url: '{{ route("wholesale.delivery.save") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('perfume.text_do_created_title') }}',
                    html: '{{ __('perfume.text_do_number_label') }}: <strong>' + $('<div>').text(res.do_no || '-').html() + '</strong>',
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-print me-1"></i> {{ __('perfume.button_print_do') }}',
                    denyButtonText: '{{ __('perfume.button_to_do_list') }}',
                    cancelButtonText: '{{ __('perfume.button_close') }}',
                    confirmButtonColor: '#198754',
                    denyButtonColor: '#6c757d',
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.open(res.print_url, '_blank');
                        window.location.href = res.redirect_url;
                    } else if (result.isDenied) {
                        window.location.href = res.redirect_url;
                    }
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(defaultHtml);
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('perfume.text_failed') }}',
                    text: xhr.responseJSON?.error || '{{ __('perfume.error_do_create_failed') }}'
                });
            }
        });
    });
});
</script>
@endpush
