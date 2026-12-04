@extends('backend.common.main')

@section('title', $title)

@php
    $statusMap = [
        'confirmed' => ['label' => 'Dikonfirmasi', 'class' => 'info'],
        'shipped' => ['label' => 'Dikirim', 'class' => 'primary'],
        'completed' => ['label' => 'Selesai', 'class' => 'success'],
        'void' => ['label' => 'Dibatalkan', 'class' => 'danger'],
    ];
    $status = $statusMap[$order->status] ?? ['label' => ucfirst((string) $order->status), 'class' => 'secondary'];

    $doStatusMap = [
        'draft' => ['label' => 'Draft', 'class' => 'secondary'],
        'shipped' => ['label' => 'Dikirim', 'class' => 'primary'],
        'delivered' => ['label' => 'Diterima', 'class' => 'success'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'danger'],
    ];

    $methodMap = [
        'transfer' => 'Transfer Bank',
        'cash' => 'Tunai / Cash',
        'giro' => 'Cek / Giro',
        'qris' => 'QRIS',
        'other' => 'Lainnya',
    ];

    $canEdit = !in_array($order->status, ['void', 'completed'], true);
    $canShip = $order->status !== 'void';
    $isVoid = $order->status === 'void';
@endphp

@push('styles')
<style>
    .order-detail-page {
        padding-top: 14px;
        padding-bottom: 24px;
    }
    .order-detail-page .page-heading .card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
    }
    .order-detail-page .page-heading .card-body {
        padding: 12px 16px;
    }
    .order-detail-page .breadcrumb {
        margin-bottom: 0;
        padding: 0;
        background: transparent;
        font-size: 13px;
    }
    .order-detail-page .breadcrumb-item a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #64748b;
        text-decoration: none;
    }
    .order-detail-page .breadcrumb-item a:hover {
        color: #2563eb;
    }
    .order-detail-page .breadcrumb-item.active {
        color: #1e293b;
        font-weight: 600;
    }
    .order-detail-page .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        color: #cbd5e1;
    }

    /* Header faktur */
    .invoice-hero {
        position: relative;
        overflow: hidden;
        padding: 18px 20px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }
    .invoice-hero::after {
        position: absolute;
        right: -40px;
        top: -50px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: #6366f1;
        content: "";
        opacity: .05;
    }
    .invoice-hero .hero-eyebrow {
        margin-bottom: 2px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }
    .invoice-hero .hero-title {
        margin: 0;
        color: #0f172a;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
        word-break: break-word;
    }
    .invoice-hero .hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 18px;
        margin-top: 8px;
        color: #64748b;
        font-size: 12.5px;
    }
    .invoice-hero .hero-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .invoice-hero .hero-status .badge {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    /* Kartu metrik pembayaran */
    .billing-metrics {
        margin-left: -6px;
        margin-right: -6px;
    }
    .billing-metrics > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
        margin-bottom: 12px;
    }
    .billing-card {
        position: relative;
        height: 100%;
        margin: 0;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .billing-card .card-body {
        padding: 15px 16px;
    }
    .billing-card .billing-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .02em;
        text-transform: uppercase;
    }
    .billing-card .billing-value {
        color: #0f172a;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.15;
        white-space: nowrap;
    }
    .billing-card.accent-primary { border-left: 4px solid #6366f1; }
    .billing-card.accent-primary .billing-value { color: #4338ca; }
    .billing-card.accent-success { border-left: 4px solid #10b981; }
    .billing-card.accent-success .billing-value { color: #059669; }
    .billing-card.accent-danger { border-left: 4px solid #ef4444; }
    .billing-card.accent-danger .billing-value { color: #dc2626; }

    /* Kartu panel */
    .detail-card {
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        overflow: hidden;
    }
    .detail-card .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .detail-card .card-header h6 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #1e293b;
        font-size: 14px;
        font-weight: 700;
    }
    .detail-card .card-header h6 i {
        color: #94a3b8;
    }
    .detail-card .card-header .btn {
        border-radius: 7px;
        font-weight: 600;
    }
    .detail-card .card-body {
        padding: 16px;
    }

    /* Info faktur (key-value) */
    .info-list {
        margin: 0;
    }
    .info-list .info-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px dashed #eef2f6;
        font-size: 12.5px;
    }
    .info-list .info-row:last-child {
        border-bottom: 0;
    }
    .info-list .info-key {
        flex: 0 0 auto;
        color: #64748b;
    }
    .info-list .info-val {
        color: #1e293b;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }
    .info-list .info-val.muted {
        color: #94a3b8;
        font-weight: 500;
    }
    .info-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
    .info-badge.bg-soft-success { background: #ecfdf5; color: #059669; }
    .info-badge.bg-soft-warning { background: #fffbeb; color: #b45309; }
    .info-badge.bg-soft-danger { background: #fef2f2; color: #dc2626; }
    .info-badge.bg-soft-info { background: #eff6ff; color: #2563eb; }
    .info-badge.bg-soft-secondary { background: #f1f5f9; color: #475569; }

    /* Ringkasan tagihan */
    .billing-breakdown .row-line {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 0;
        color: #475569;
        font-size: 12.5px;
    }
    .billing-breakdown .row-line strong {
        color: #1e293b;
    }
    .billing-breakdown .row-total {
        display: flex;
        justify-content: space-between;
        margin-top: 8px;
        padding-top: 10px;
        border-top: 1px solid #e2e8f0;
        font-size: 15px;
        font-weight: 800;
    }
    .billing-breakdown .row-total .amount {
        color: #4338ca;
    }
    .billing-breakdown .row-outstanding {
        display: flex;
        justify-content: space-between;
        margin-top: 8px;
        padding: 10px 12px;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13.5px;
        font-weight: 700;
    }

    /* Tabel detail */
    .detail-table {
        margin-bottom: 0 !important;
        font-size: 12.5px;
    }
    .detail-table thead th {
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
    .detail-table tbody td {
        padding: 10px 12px;
        vertical-align: middle;
        border-color: #eef2f6;
    }
    .detail-table tbody tr:hover {
        background: #f8fafc;
    }
    .detail-table .product-name {
        color: #1e293b;
        font-weight: 700;
    }
    .detail-table .product-code {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 5px;
        background: #f1f5f9;
        color: #475569;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
    }
    .detail-table .empty-row td {
        padding: 22px 12px;
        color: #94a3b8;
        text-align: center;
    }
    .detail-table tfoot td {
        padding: 10px 12px;
        font-weight: 700;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .page-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
    }
    .page-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .1);
    }
    .page-actions .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, .16);
    }
    @media (max-width: 767.98px) {
        .page-actions {
            width: 100%;
            justify-content: stretch;
            margin-top: 10px;
        }
        .page-actions .btn {
            flex: 1 1 auto;
            justify-content: center;
        }
        .invoice-hero .hero-title {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper order-detail-page fade-in-up">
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show font-12" role="alert">
            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('perfume.text_close') }}"></button>
        </div>
    @endif

    <!-- Header faktur + aksi -->
    <div class="invoice-hero mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="hero-eyebrow">{{ __('perfume.text_sales_invoice_eyebrow') }}</div>
                <h2 class="hero-title">{{ $order->order_no }}</h2>
                <div class="hero-meta">
                    <span><i class="fa fa-user-circle"></i> {{ $order->customer_name }}</span>
                    <span><i class="fa fa-calendar-alt"></i> {{ $order->order_date ? $order->order_date->format('d/m/Y') : '-' }}</span>
                    @if($order->due_date)
                        <span class="{{ $order->isOverdue() ? 'text-danger font-weight-bold' : '' }}">
                            <i class="fa fa-hourglass-half"></i> {{ __('perfume.text_due_label') }} {{ $order->due_date->format('d/m/Y') }}
                            @if($order->isOverdue())
                                <i class="fas fa-exclamation-circle" title="{{ __('perfume.text_overdue') }}"></i>
                            @endif
                        </span>
                    @endif
                </div>
            </div>
            <div class="hero-status">
                <span class="badge bg-{{ $status['class'] }}">{{ $status['label'] }}</span>
            </div>
        </div>
        <div class="page-actions mt-3">
            <a href="{{ route('wholesale.orders') }}" class="btn btn-light border">
                <i class="fas fa-arrow-left"></i> {{ __('perfume.text_back_to_order_list') }}
            </a>
            <a href="{{ route('wholesale.order.invoice', ['id' => $order->public_id]) }}" target="_blank" class="btn btn-primary">
                <i class="fas fa-print"></i> {{ __('perfume.text_print_invoice_a4') }}
            </a>
            @if($canEdit)
                <a href="{{ route('wholesale.order.edit', ['id' => $order->public_id]) }}" class="btn btn-warning">
                    <i class="fas fa-pen"></i> {{ __('perfume.text_edit_invoice') }}
                </a>
            @endif
            @if($canShip)
                <a href="{{ route('wholesale.delivery.create', ['salesOrderId' => $order->public_id]) }}" class="btn btn-success">
                    <i class="fas fa-truck"></i> {{ __('perfume.text_issue_do') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Ringkasan pembayaran -->
    <div class="row billing-metrics">
        <div class="col-md-4">
            <div class="card billing-card accent-primary">
                <div class="card-body">
                    <div class="billing-label"><i class="fa fa-file-invoice"></i> {{ __('perfume.text_billing_total') }}</div>
                    <div class="billing-value">Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card billing-card accent-success">
                <div class="card-body">
                    <div class="billing-label"><i class="fa fa-check-circle"></i> {{ __('perfume.text_billing_paid') }}</div>
                    <div class="billing-value">Rp {{ number_format((float) $order->paid_amount, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card billing-card accent-danger">
                <div class="card-body">
                    <div class="billing-label"><i class="fa fa-exclamation-circle"></i> {{ __('perfume.text_billing_remaining') }}</div>
                    <div class="billing-value">Rp {{ number_format((float) $order->remaining_balance, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Kolom kiri: info faktur & ringkasan tagihan -->
        <div class="col-lg-4">
            <div class="card detail-card">
                <div class="card-header">
                    <h6><i class="fas fa-receipt"></i> {{ __('perfume.text_invoice_info') }}</h6>
                    <span class="info-badge bg-soft-{{ $status['class'] }}">{{ $status['label'] }}</span>
                </div>
                <div class="card-body">
                    <div class="info-list">
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.col_order_no') }}</span>
                            <span class="info-val">{{ $order->order_no }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.text_reference_po') }}</span>
                            <span class="info-val {{ $order->reference_no ? '' : 'muted' }}">{{ $order->reference_no ?: '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.text_order_date') }}</span>
                            <span class="info-val">{{ $order->order_date ? $order->order_date->format('d/m/Y') : '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.col_due_date') }}</span>
                            <span class="info-val {{ $order->isOverdue() ? 'text-danger' : '' }}">
                                {{ $order->due_date ? $order->due_date->format('d/m/Y') : '-' }}
                                @if($order->isOverdue())
                                    <i class="fas fa-exclamation-circle ms-1" title="{{ __('perfume.text_overdue') }}"></i>
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.text_payment_status') }}</span>
                            <span class="info-val">
                                @if($order->payment_status === 'paid')
                                    <span class="info-badge bg-soft-success">{{ __('perfume.text_payment_paid') }}</span>
                                @elseif($order->payment_status === 'partial')
                                    <span class="info-badge bg-soft-warning">{{ __('perfume.text_payment_partial') }}</span>
                                @else
                                    <span class="info-badge bg-soft-danger">{{ __('perfume.text_payment_unpaid') }}</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card detail-card">
                <div class="card-header">
                    <h6><i class="fas fa-user-tie"></i> {{ __('perfume.text_customer_shipping') }}</h6>
                </div>
                <div class="card-body">
                    <div class="info-list">
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.text_customer') }}</span>
                            <span class="info-val">{{ $order->customer_name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.text_phone') }}</span>
                            <span class="info-val {{ $order->customer?->phone ? '' : 'muted' }}">{{ $order->customer?->phone ?: '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.entry_shipping_address') }}</span>
                            <span class="info-val">{{ $order->shipping_address ?: ($order->customer?->address ?: '-') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.entry_expedition') }}</span>
                            <span class="info-val {{ $order->expedition ? '' : 'muted' }}">{{ $order->expedition ?: '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">{{ __('perfume.col_tracking_no') }}</span>
                            <span class="info-val {{ $order->tracking_no ? '' : 'muted' }}">{{ $order->tracking_no ?: '-' }}</span>
                        </div>
                        @if($order->notes)
                            <div class="info-row">
                                <span class="info-key">{{ __('perfume.text_notes') }}</span>
                                <span class="info-val">{{ $order->notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card detail-card">
                <div class="card-header">
                    <h6><i class="fas fa-calculator"></i> {{ __('perfume.text_billing_summary') }}</h6>
                </div>
                <div class="card-body billing-breakdown">
                    <div class="row-line">
                        <span>{{ __('perfume.text_subtotal_items') }}</span>
                        <strong>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    @if((float) $order->discount_amount > 0)
                        <div class="row-line">
                            <span>{{ __('perfume.text_invoice_discount') }}</span>
                            <strong class="text-success">- Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    @if((float) $order->tax_amount > 0)
                        <div class="row-line">
                            <span>{{ __('perfume.text_tax_ppn') }}</span>
                            <strong>+ Rp {{ number_format((float) $order->tax_amount, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    @if((float) $order->shipping_cost > 0)
                        <div class="row-line">
                            <span>{{ __('perfume.text_shipping_cost') }}</span>
                            <strong>+ Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    <div class="row-total">
                        <span>{{ __('perfume.text_billing_total') }}</span>
                        <span class="amount">Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="row-outstanding">
                        <span>{{ __('perfume.text_billing_remaining') }}</span>
                        <span>Rp {{ number_format((float) $order->remaining_balance, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom kanan: rincian barang, DO, pembayaran -->
        <div class="col-lg-8">
            <div class="card detail-card">
                <div class="card-header">
                    <h6><i class="fas fa-boxes"></i> {{ __('perfume.text_order_product_details') }}</h6>
                    <span class="info-badge bg-soft-secondary">{{ $order->items->count() }} {{ __('perfume.text_item_unit') }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table detail-table">
                            <thead>
                                <tr>
                                    <th width="40">#</th>
                                    <th>{{ __('perfume.col_product_material') }}</th>
                                    <th class="text-center">{{ __('perfume.text_qty_ordered') }}</th>
                                    <th class="text-right">{{ __('perfume.col_unit_price') }}</th>
                                    <th class="text-right">{{ __('perfume.col_discount') }}</th>
                                    <th class="text-right">{{ __('perfume.col_subtotal') }}</th>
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
                                        <td class="text-center text-nowrap">{{ number_format((float) $it->quantity, 2, ',', '.') }} {{ $it->unit_symbol }}</td>
                                        <td class="text-right text-nowrap">Rp {{ number_format((float) $it->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-right text-nowrap {{ (float) $it->discount_amount > 0 ? 'text-success' : 'text-muted' }}">
                                            {{ (float) $it->discount_amount > 0 ? '- Rp ' . number_format((float) $it->discount_amount, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="text-right text-nowrap font-weight-bold">Rp {{ number_format((float) $it->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="6">{{ __('perfume.text_no_items_on_invoice') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($order->items->count() > 0)
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-right">{{ __('perfume.text_subtotal_items') }}</td>
                                        <td class="text-right text-nowrap">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <div class="card detail-card">
                <div class="card-header">
                    <h6><i class="fas fa-truck"></i> {{ __('perfume.text_delivery_orders_section') }}</h6>
                    @if($canShip)
                        <a href="{{ route('wholesale.delivery.create', ['salesOrderId' => $order->public_id]) }}" class="btn btn-outline-primary btn-sm py-1">
                            <i class="fas fa-plus me-1"></i> {{ __('perfume.text_issue_do_short') }}
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table detail-table">
                            <thead>
                                <tr>
                                    <th>{{ __('perfume.col_do_no') }}</th>
                                    <th>{{ __('perfume.col_delivery_date_short') }}</th>
                                    <th>{{ __('perfume.col_driver_expedition') }}</th>
                                    <th>{{ __('perfume.col_tracking_no') }}</th>
                                    <th class="text-center">{{ __('perfume.col_status') }}</th>
                                    <th class="text-center">{{ __('perfume.text_action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->deliveryOrders as $do)
                                    @php $ds = $doStatusMap[$do->status] ?? ['label' => ucfirst((string) $do->status), 'class' => 'secondary']; @endphp
                                    <tr>
                                        <td class="font-weight-bold text-nowrap">{{ $do->do_no }}</td>
                                        <td class="text-nowrap">{{ $do->delivery_date ? $do->delivery_date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $do->expedition ?: ($do->driver_name ? "{$do->driver_name} ({$do->vehicle_plate})" : '-') }}</td>
                                        <td>{{ $do->tracking_no ?: '-' }}</td>
                                        <td class="text-center">
                                            <span class="info-badge bg-soft-{{ $ds['class'] === 'secondary' ? 'secondary' : ($ds['class'] === 'danger' ? 'danger' : ($ds['class'] === 'primary' ? 'info' : 'success')) }}">{{ $ds['label'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('wholesale.delivery.print', ['id' => $do->public_id]) }}" target="_blank" class="btn btn-outline-secondary btn-sm py-0 px-2" title="{{ __('perfume.button_print_do') }}"><i class="fas fa-print"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="6">{{ __('perfume.text_no_do_for_order') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card detail-card">
                <div class="card-header">
                    <h6><i class="fas fa-money-check-alt"></i> {{ __('perfume.text_payment_history') }}</h6>
                    @if($order->remaining_balance > 0 && !$isVoid)
                        <button type="button" class="btn btn-outline-success btn-sm py-1" id="btn-quick-pay">
                            <i class="fas fa-plus me-1"></i> {{ __('perfume.button_add_installment') }}
                        </button>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table detail-table">
                            <thead>
                                <tr>
                                    <th>{{ __('perfume.col_payment_no') }}</th>
                                    <th>{{ __('perfume.col_date') }}</th>
                                    <th>{{ __('perfume.col_method') }}</th>
                                    <th>{{ __('perfume.col_proof_account') }}</th>
                                    <th class="text-right">{{ __('perfume.col_amount') }}</th>
                                    <th>{{ __('perfume.col_recorded_by') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->receivablePayments as $pay)
                                    <tr>
                                        <td class="font-weight-bold text-nowrap">{{ $pay->payment_no }}</td>
                                        <td class="text-nowrap">{{ $pay->payment_date ? $pay->payment_date->format('d/m/Y') : '-' }}</td>
                                        <td><span class="info-badge bg-soft-info">{{ $methodMap[$pay->payment_method] ?? strtoupper((string) $pay->payment_method) }}</span></td>
                                        <td>{{ $pay->reference_no ?: '-' }}@if($pay->destination_account) <small class="text-muted">({{ $pay->destination_account }})</small>@endif</td>
                                        <td class="text-right font-weight-bold text-success text-nowrap">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                                        <td>{{ $pay->creator?->user_name ?? 'Admin' }}</td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="6">{{ __('perfume.text_no_payments') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Pembayaran Cicilan -->
<div class="modal fade" id="modal-pay" tabindex="-1" aria-labelledby="modal-pay-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold" id="modal-pay-title"><i class="fas fa-hand-holding-usd me-1"></i> {{ __('perfume.button_add_installment') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('perfume.text_close') }}"></button>
            </div>
            <form id="form-pay-installment">
                @csrf
                <input type="hidden" name="sales_order_id" value="{{ $order->public_id }}">
                <div class="modal-body">
                    <div class="bg-light border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">{{ __('perfume.text_billing_total') }}</span>
                            <strong>Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">{{ __('perfume.text_billing_paid') }}</span>
                            <strong class="text-success">Rp {{ number_format((float) $order->paid_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2 mt-1">
                            <span class="font-weight-bold">{{ __('perfume.text_billing_remaining') }}</span>
                            <strong class="text-danger">Rp {{ number_format((float) $order->remaining_balance, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">{{ __('perfume.text_payment_amount') }} <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control text-right font-weight-bold numeric-only" value="{{ (float) $order->remaining_balance }}" max="{{ (float) $order->remaining_balance }}" min="1" step="any" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">{{ __('perfume.text_payment_date') }} <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm" id="dtp-payment-date" data-target-input="nearest">
                                <input type="text" name="payment_date" id="input-payment-date" class="form-control datetimepicker-input" data-target="#dtp-payment-date" value="{{ date('Y-m-d') }}" autocomplete="off" required>
                                <div class="input-group-text cursor-pointer" data-target="#dtp-payment-date" data-toggle="datetimepicker">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">{{ __('perfume.text_payment_method') }} <span class="text-danger">*</span></label>
                            <select name="payment_method" id="select-payment-method" class="selectpicker form-control form-control-sm" data-width="100%" data-container="body" title="{{ __('perfume.text_select_payment_method') }}">
                                <option value="transfer">{{ __('perfume.text_method_transfer') }}</option>
                                <option value="cash">{{ __('perfume.text_method_cash') }}</option>
                                <option value="giro">{{ __('perfume.text_method_giro') }}</option>
                                <option value="qris">{{ __('perfume.text_method_qris') }}</option>
                                <option value="other">{{ __('perfume.text_method_other') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label font-weight-bold">{{ __('perfume.text_payment_proof') }}</label>
                        <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_proof_placeholder') }}">
                    </div>

                    <div class="mb-0">
                        <label class="form-label font-weight-bold">{{ __('perfume.text_payment_notes') }}</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_notes_placeholder') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ __('perfume.button_cancel') }}</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-pay">{{ __('perfume.button_save_payment') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const modalPayEl = document.getElementById('modal-pay');
    const modalPay = modalPayEl ? new bootstrap.Modal(modalPayEl) : null;
    // Bendera untuk mencegah submit ganda (double-click / tekan Enter berulang).
    let paying = false;

    $('#btn-quick-pay').on('click', function() {
        if (modalPay) {
            // Inisialisasi datetimepicker & selectpicker bila belum dibuat (bawaan template).
            if (!$('#dtp-payment-date').data('datetimepicker')) {
                $('#dtp-payment-date').datetimepicker({
                    format: 'YYYY-MM-DD',
                    allowInputToggle: true,
                    icons: {
                        time: 'fa fa-clock',
                        date: 'fa fa-calendar',
                        up: 'fa fa-chevron-up',
                        down: 'fa fa-chevron-down',
                        previous: 'fa fa-chevron-left',
                        next: 'fa fa-chevron-right',
                        today: 'fa fa-calendar-check',
                        clear: 'fa fa-trash',
                        close: 'fa fa-times'
                    },
                    buttons: {
                        showToday: true,
                        showClear: true,
                        showClose: true
                    }
                });
            }
            if (!$('#select-payment-method').data('selectpicker')) {
                $('#select-payment-method').selectpicker();
            }
            modalPay.show();
        }
    });

    // Kunci input angka: hanya digit dan satu titik desimal
    $(document).on('keydown', '.numeric-only', function(e) {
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

    $('#form-pay-installment').on('submit', function(e) {
        e.preventDefault();
        // Tolak submit ulang selama permintaan sebelumnya masih berjalan.
        if (paying) {
            return;
        }
        paying = true;
        const $btn = $('#btn-submit-pay');
        const defaultHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

        $.ajax({
            url: '{{ route("wholesale.receivable.pay") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                if (modalPay) {
                    modalPay.hide();
                }
                Swal.fire({
                    icon: 'success',
                    title: @json(__('perfume.success_title')),
                    text: res.success,
                    confirmButtonColor: '#198754'
                }).then(function() {
                    location.reload();
                });
            },
            error: function(xhr) {
                paying = false;
                $btn.prop('disabled', false).html(defaultHtml);
                Swal.fire({
                    icon: 'error',
                    title: @json(__('perfume.text_failed')),
                    text: xhr.responseJSON?.error || @json(__('perfume.text_payment_failed'))
                });
            }
        });
    });
});
</script>
@endpush
