@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .receivable-customer-page { padding-top: 14px; padding-bottom: 24px; }
    .customer-hero {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }
    .customer-hero .customer-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 20px;
    }
    .customer-hero .customer-name { color: #0f172a; font-size: 20px; font-weight: 800; }
    .customer-hero .customer-meta { color: #64748b; font-size: 12.5px; line-height: 1.6; }
    .customer-metrics { margin-left: -6px; margin-right: -6px; }
    .customer-metrics > [class*="col-"] { padding-left: 6px; padding-right: 6px; margin-bottom: 12px; }
    .customer-metric-card {
        position: relative; height: 100%; min-height: 108px; overflow: hidden;
        border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .customer-metric-card:hover { transform: translateY(-2px); box-shadow: 0 7px 18px rgba(15, 23, 42, .1); }
    .customer-metric-card::after {
        position: absolute; right: -24px; bottom: -34px; width: 105px; height: 105px;
        border-radius: 50%; background: currentColor; content: ""; opacity: .045;
    }
    .customer-metric-card .card-body { position: relative; z-index: 1; display: flex; align-items: center; min-height: 108px; padding: 17px 16px; }
    .customer-metric-card .metric-icon {
        display: inline-flex; align-items: center; justify-content: center; flex: 0 0 46px;
        width: 46px; height: 46px; margin-right: 13px; border-radius: 12px; font-size: 20px;
    }
    .metric-icon.primary { background: #eef2ff; color: #4f46e5; }
    .metric-icon.success { background: #ecfdf5; color: #059669; }
    .metric-icon.warning { background: #fffbeb; color: #d97706; }
    .metric-icon.danger { background: #fef2f2; color: #dc2626; }
    .customer-metric-card .metric-label {
        margin-bottom: 5px; color: #64748b; font-size: 11.5px; font-weight: 600;
        letter-spacing: .02em; line-height: 1.25; text-transform: uppercase;
    }
    .customer-metric-card .metric-value { margin: 0; color: #0f172a; font-size: 17px; font-weight: 800; line-height: 1.15; white-space: nowrap; }
    .customer-metric-card .metric-note { margin-top: 4px; color: #94a3b8; font-size: 11px; line-height: 1.2; }
    .receivable-section-card { border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); overflow: hidden; }
    .receivable-section-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .receivable-section-card .card-header h5 { margin: 0; color: #1e293b; font-size: 14px; font-weight: 700; }
    .receivable-section-card .card-header h5 i { color: #94a3b8; }
    .receivable-section-card .table { margin-bottom: 0; font-size: 12.5px; }
    .receivable-section-card .table thead th {
        padding: 10px 12px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;
        color: #334155; font-size: 11.5px; font-weight: 700; letter-spacing: .02em;
        text-transform: uppercase; white-space: nowrap; vertical-align: middle;
    }
    .receivable-section-card .table tbody td { padding: 10px 12px; border-color: #eef2f6; vertical-align: middle; white-space: nowrap; }
    .receivable-section-card .table tbody tr:hover { background: #f8fafc; }
    .receivable-section-card .table tbody tr.table-warning { background: #fffbeb; }
    .status-badge { display: inline-flex; align-items: center; padding: 4px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; white-space: nowrap; }
    .status-badge.paid { background: #ecfdf5; color: #059669; }
    .status-badge.partial { background: #fffbeb; color: #b45309; }
    .status-badge.unpaid, .status-badge.void { background: #fef2f2; color: #dc2626; }
    .status-badge.confirmed { background: #eff6ff; color: #2563eb; }
    .status-badge.shipped { background: #eef2ff; color: #4f46e5; }
    .status-badge.completed { background: #ecfdf5; color: #059669; }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    @media (max-width: 575.98px) {
        .customer-hero .card-body { padding: 14px !important; }
        .customer-hero .customer-name { font-size: 17px; }
        .customer-metric-card .card-body { min-height: 96px; padding: 14px 12px; }
        .customer-metric-card .metric-icon { flex-basis: 40px; width: 40px; height: 40px; margin-right: 10px; font-size: 17px; }
        .customer-metric-card .metric-value { font-size: 14px; }
    }
</style>
@endpush

@php
    $orderStatusMap = [
        'confirmed' => ['label' => __('perfume.text_status_confirmed'), 'class' => 'confirmed'],
        'shipped' => ['label' => __('perfume.text_status_shipped'), 'class' => 'shipped'],
        'completed' => ['label' => __('perfume.text_status_completed'), 'class' => 'completed'],
        'void' => ['label' => __('perfume.text_status_cancelled'), 'class' => 'void'],
    ];
@endphp

@section('content')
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
                                        <i class="fa {{ $loop->first ? 'fa-home' : 'fa-book-open' }}"></i>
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

    <div class="page-content receivable-customer-page fade-in-up">
        <div class="customer-hero card mb-3">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <span class="customer-avatar"><i class="fas fa-user-tie"></i></span>
                        <div>
                            <div class="customer-name">{{ $customer->customer_name }}</div>
                            <div class="customer-meta">
                                <span><i class="fas fa-map-marker-alt me-1"></i>{{ $customer->address ?: __('perfume.text_address_not_set') }}</span>
                                <span class="ms-2"><i class="fas fa-phone-alt me-1"></i>{{ $customer->phone ?: '-' }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('wholesale.receivables') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('perfume.text_back_to_receivables') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="row customer-metrics mb-2">
            <div class="col-sm-6 col-md-3">
                <div class="card customer-metric-card text-primary">
                    <div class="card-body">
                        <div class="metric-icon primary"><i class="fas fa-credit-card"></i></div>
                        <div><div class="metric-label">{{ __('perfume.text_credit_limit_colon') }}</div><h4 class="metric-value">{{ $summary['credit_limit'] > 0 ? 'Rp ' . number_format($summary['credit_limit'], 0, ',', '.') : __('perfume.text_no_limit') }}</h4><div class="metric-note">{{ __('perfume.text_credit_limit_short') }}</div></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card customer-metric-card text-success">
                    <div class="card-body">
                        <div class="metric-icon success"><i class="fas fa-wallet"></i></div>
                        <div><div class="metric-label">{{ __('perfume.text_remaining_limit_colon') }}</div><h4 class="metric-value">{{ $summary['credit_limit'] > 0 ? 'Rp ' . number_format($summary['remaining_credit'], 0, ',', '.') : __('perfume.text_available') }}</h4><div class="metric-note">{{ __('perfume.text_credit_limit_short') }}</div></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card customer-metric-card text-warning">
                    <div class="card-body">
                        <div class="metric-icon warning"><i class="fas fa-file-invoice-dollar"></i></div>
                        <div><div class="metric-label">{{ __('perfume.text_current_receivable_colon') }}</div><h4 class="metric-value">Rp {{ number_format($summary['current_debt'], 0, ',', '.') }}</h4><div class="metric-note">{{ __('perfume.text_receivables_title') }}</div></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card customer-metric-card text-danger">
                    <div class="card-body">
                        <div class="metric-icon danger"><i class="fas fa-triangle-exclamation"></i></div>
                        <div><div class="metric-label">{{ __('perfume.text_overdue_debt_colon') }}</div><h4 class="metric-value">Rp {{ number_format($summary['overdue_debt'], 0, ',', '.') }}</h4><div class="metric-note">{{ __('perfume.text_aging_over_60_note') }}</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="receivable-section-card card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                <h5><i class="fas fa-file-invoice-dollar me-1"></i>{{ __('perfume.text_unpaid_invoices') }}</h5>
                <span class="small text-muted"><i class="fas fa-database me-1"></i>{{ __('perfume.text_active_invoices', ['count' => count($summary['open_invoices'])]) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr>
                            <th>{{ __('perfume.col_order_no') }}</th><th>{{ __('perfume.text_order_date') }}</th><th>{{ __('perfume.col_due_date') }}</th>
                            <th class="text-right">{{ __('perfume.text_billing_total') }}</th><th class="text-right">{{ __('perfume.text_billing_paid') }}</th>
                            <th class="text-right text-danger">{{ __('perfume.text_billing_remaining') }}</th><th class="text-center">{{ __('perfume.col_status') }}</th>
                            <th class="text-center">{{ __('perfume.text_action') }}</th>
                        </tr></thead>
                        <tbody>
                        @forelse($summary['open_invoices'] as $inv)
                            <tr class="{{ $inv['is_overdue'] ? 'table-warning' : '' }}">
                                <td><strong><a href="{{ route('wholesale.order.show', ['id' => $inv['public_id']]) }}">{{ $inv['order_no'] }}</a></strong></td>
                                <td>{{ $inv['order_date'] }}</td>
                                <td>@if($inv['is_overdue'])<span class="text-danger font-weight-bold">{{ $inv['due_date'] }} ({{ __('perfume.text_days_late', ['days' => $inv['days_overdue']]) }})</span>@else{{ $inv['due_date'] }}@endif</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($inv['grand_total'], 0, ',', '.') }}</td>
                                <td class="text-right text-success">Rp {{ number_format($inv['paid_amount'], 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold text-danger">Rp {{ number_format($inv['remaining'], 0, ',', '.') }}</td>
                                <td class="text-center"><span class="status-badge {{ $inv['payment_status'] === 'partial' ? 'partial' : 'unpaid' }}">{{ $inv['payment_status'] === 'partial' ? __('perfume.text_payment_partial') : __('perfume.text_payment_unpaid') }}</span></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-success btn-sm py-1 px-2 btn-open-pay" data-id="{{ $inv['public_id'] }}" data-no="{{ $inv['order_no'] }}" data-remaining="{{ $inv['remaining'] }}" data-total="{{ $inv['grand_total'] }}" data-paid="{{ $inv['paid_amount'] }}" title="{{ __('perfume.button_add_installment') }}"><i class="fas fa-hand-holding-usd me-1"></i>{{ __('perfume.text_pay') }}</button>
                                    <button type="button" class="btn btn-outline-success btn-sm py-1 px-2 btn-send-wa" data-url="{{ route('wholesale.receivable.reminder', ['id' => $inv['public_id']]) }}" title="{{ __('perfume.text_send_wa_reminder') }}"><i class="fab fa-whatsapp"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">{{ __('perfume.text_no_overdue_invoices') }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="receivable-section-card card">
            <div class="card-header"><h5><i class="fas fa-history me-1"></i>{{ __('perfume.text_all_wholesale_orders') }}</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr>
                            <th>{{ __('perfume.col_order_no') }}</th><th>{{ __('perfume.col_date') }}</th><th>{{ __('perfume.col_due_date') }}</th>
                            <th class="text-right">{{ __('perfume.text_billing_total') }}</th><th class="text-right">{{ __('perfume.col_paid') }}</th>
                            <th class="text-center">{{ __('perfume.text_payment_status') }}</th><th class="text-center">{{ __('perfume.label_order_status') }}</th><th class="text-center">{{ __('perfume.col_invoice_a4') }}</th>
                        </tr></thead>
                        <tbody>
                        @forelse($summary['all_orders'] as $ord)
                            @php $orderStatus = $orderStatusMap[$ord->status] ?? ['label' => ucfirst((string) $ord->status), 'class' => 'void']; @endphp
                            <tr>
                                <td><strong><a href="{{ route('wholesale.order.show', ['id' => $ord->public_id]) }}">{{ $ord->order_no }}</a></strong></td>
                                <td>{{ $ord->order_date ? $ord->order_date->format('d/m/Y') : '-' }}</td><td>{{ $ord->due_date ? $ord->due_date->format('d/m/Y') : '-' }}</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format((float) $ord->grand_total, 0, ',', '.') }}</td><td class="text-right text-success">Rp {{ number_format((float) $ord->paid_amount, 0, ',', '.') }}</td>
                                <td class="text-center"><span class="status-badge {{ $ord->payment_status === 'paid' ? 'paid' : ($ord->payment_status === 'partial' ? 'partial' : 'unpaid') }}">{{ $ord->payment_status === 'paid' ? __('perfume.text_payment_paid') : ($ord->payment_status === 'partial' ? __('perfume.text_payment_partial') : __('perfume.text_payment_unpaid')) }}</span></td>
                                <td class="text-center"><span class="status-badge {{ $orderStatus['class'] }}">{{ $orderStatus['label'] }}</span></td>
                                <td class="text-center"><a href="{{ route('wholesale.order.invoice', ['id' => $ord->public_id]) }}" target="_blank" class="btn btn-outline-primary btn-sm py-1 px-2" title="{{ __('perfume.button_print_invoice_short') }}"><i class="fas fa-print"></i></a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">{{ __('perfume.text_no_receivables') }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-pay-customer" tabindex="-1" aria-labelledby="modal-pay-customer-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header bg-success text-white">
            <h5 class="modal-title font-weight-bold" id="modal-pay-customer-title"><i class="fas fa-hand-holding-usd me-1"></i>{{ __('perfume.text_record_receivable_payment') }}</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('perfume.text_close') }}"></button>
        </div>
        <form id="form-pay-customer">@csrf
            <input type="hidden" name="sales_order_id" id="pay-sales-order-id" value="">
            <div class="modal-body">
                <div class="bg-light border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">{{ __('perfume.col_order_no') }}</span><strong id="pay-order-no">-</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">{{ __('perfume.text_billing_total') }}</span><strong id="pay-grand-total">Rp 0</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">{{ __('perfume.text_billing_paid') }}</span><strong class="text-success" id="pay-paid-amount">Rp 0</strong></div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-1"><span class="font-weight-bold">{{ __('perfume.text_billing_remaining') }}</span><strong class="text-danger" id="pay-remaining-amount">Rp 0</strong></div>
                </div>
                <div class="mb-3"><label class="form-label font-weight-bold">{{ __('perfume.text_payment_amount') }} <span class="text-danger">*</span></label><input type="number" name="amount" id="pay-input-amount" class="form-control text-right font-weight-bold numeric-only" value="0" min="1" step="any" required></div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label font-weight-bold">{{ __('perfume.text_pay_date_colon') }} <span class="text-danger">*</span></label><div class="input-group input-group-sm" id="dtp-customer-payment-date" data-target-input="nearest"><input type="text" name="payment_date" id="input-customer-payment-date" class="form-control datetimepicker-input" data-target="#dtp-customer-payment-date" value="{{ date('Y-m-d') }}" autocomplete="off" required><div class="input-group-text cursor-pointer" data-target="#dtp-customer-payment-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div></div></div>
                    <div class="col-md-6"><label class="form-label font-weight-bold">{{ __('perfume.text_payment_method_colon') }} <span class="text-danger">*</span></label><select name="payment_method" id="customer-payment-method" class="selectpicker form-control form-control-sm" data-width="100%" data-container="body">@foreach($methods as $mKey => $mLabel)<option value="{{ $mKey }}">{{ $mLabel }}</option>@endforeach</select></div>
                </div>
                <div class="mb-3 mt-3"><label class="form-label font-weight-bold">{{ __('perfume.text_payment_proof') }}</label><input type="text" name="reference_no" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_proof_placeholder') }}"></div>
                <div class="mb-0"><label class="form-label font-weight-bold">{{ __('perfume.text_payment_notes') }}</label><input type="text" name="notes" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_notes_placeholder_alt') }}"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ __('perfume.button_cancel') }}</button><button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-pay-customer">{{ __('perfume.button_save_payment') }}</button></div>
        </form>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const modalEl = document.getElementById('modal-pay-customer');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
    let paying = false;
    const icons = { time: 'fa fa-clock', date: 'fa fa-calendar', up: 'fa fa-chevron-up', down: 'fa fa-chevron-down', previous: 'fa fa-chevron-left', next: 'fa fa-chevron-right', today: 'fa fa-calendar-check', clear: 'fa fa-trash', close: 'fa fa-times' };
    function formatRupiah(num) { return 'Rp ' + Number(num || 0).toLocaleString('id-ID'); }

    $('.btn-open-pay').on('click', function() {
        const $button = $(this);
        const rem = parseFloat($button.data('remaining')) || 0;
        $('#pay-sales-order-id').val($button.data('id'));
        $('#pay-order-no').text($button.data('no'));
        $('#pay-grand-total').text(formatRupiah($button.data('total')));
        $('#pay-paid-amount').text(formatRupiah($button.data('paid')));
        $('#pay-remaining-amount').text(formatRupiah(rem));
        $('#pay-input-amount').val(rem).attr('max', rem);
        if (!$('#dtp-customer-payment-date').data('datetimepicker')) $('#dtp-customer-payment-date').datetimepicker({ format: 'YYYY-MM-DD', allowInputToggle: true, icons: icons, buttons: { showToday: true, showClear: true, showClose: true } });
        if (!$('#customer-payment-method').data('selectpicker')) $('#customer-payment-method').selectpicker();
        if (modal) modal.show();
    });

    $('#form-pay-customer').on('submit', function(e) {
        e.preventDefault();
        if (paying) return;
        paying = true;
        const $btn = $('#btn-submit-pay-customer');
        const defaultHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');
        $.ajax({
            url: '{{ route("wholesale.receivable.pay") }}', type: 'POST', data: $(this).serialize(),
            success: function(res) { if (modal) modal.hide(); Swal.fire({ icon: 'success', title: @json(__('perfume.success_title')), text: res.success, confirmButtonColor: '#198754' }).then(function() { location.reload(); }); },
            error: function(xhr) { paying = false; $btn.prop('disabled', false).html(defaultHtml); Swal.fire({ icon: 'error', title: @json(__('perfume.text_failed')), text: xhr.responseJSON?.error || @json(__('perfume.text_payment_failed')) }); }
        });
    });

    $(document).on('keydown', '.numeric-only', function(e) {
        if (e.ctrlKey || e.metaKey || e.altKey || ['Backspace','Delete','Tab','Escape','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End'].includes(e.key)) return;
        if (e.key === '.' || e.key === ',') { if (String($(this).val() || '').includes('.')) e.preventDefault(); return; }
        if (!/^[0-9]$/.test(e.key)) e.preventDefault();
    });
    $(document).on('input', '.numeric-only', function() { let value = String($(this).val() || '').replace(/,/g, '.').replace(/[^0-9.]/g, ''); const dot = value.indexOf('.'); if (dot !== -1) value = value.slice(0, dot + 1) + value.slice(dot + 1).replace(/\./g, ''); $(this).val(value); });

    $('.btn-send-wa').on('click', function() {
        $.get($(this).data('url'), function(res) {
            if (res.wa_url) window.open(res.wa_url, '_blank');
            else Swal.fire({ icon: 'warning', title: @json(__('perfume.text_no_phone_title')), text: @json(__('perfume.text_no_wa_phone')) });
        });
    });
});
</script>
@endpush
