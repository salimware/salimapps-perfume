@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .payable-detail-page { padding-top: 14px; padding-bottom: 24px; }
    .supplier-hero {
        border: 1px solid #e2e8f0; border-radius: 12px;
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }
    .supplier-hero .supplier-avatar {
        display: inline-flex; align-items: center; justify-content: center;
        width: 48px; height: 48px; border-radius: 12px;
        background: #eef2ff; color: #4f46e5; font-size: 20px;
    }
    .supplier-hero .supplier-name { color: #0f172a; font-size: 20px; font-weight: 800; }
    .supplier-hero .supplier-meta { color: #64748b; font-size: 12.5px; line-height: 1.6; }
    .payable-detail-card {
        overflow: hidden; border: 1px solid #e2e8f0; border-radius: 12px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }
    .payable-detail-card .card-header {
        padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;
    }
    .payable-detail-card .card-header h5,
    .payable-detail-card .card-header h6 { margin: 0; color: #1e293b; font-size: 14px; font-weight: 700; }
    .payable-detail-card .card-header i { color: #6366f1; }
    .supplier-profile-table { font-size: 12.5px; }
    .supplier-profile-table td { padding: 8px 6px; border: 0; vertical-align: top; }
    .supplier-profile-table td:first-child { color: #64748b; width: 42%; }
    .payable-balance-card { border-color: #fecaca; background: linear-gradient(145deg, #fff, #fff7f7); }
    .payable-balance-card .card-body { padding: 20px 16px; }
    .payable-balance-card .balance-value { color: #dc2626; font-size: 24px; font-weight: 800; }
    .payable-detail-card .table { margin-bottom: 0; font-size: 12.5px; }
    .payable-detail-card .table thead th {
        padding: 10px 12px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;
        color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em;
        text-transform: uppercase; white-space: nowrap; vertical-align: middle;
    }
    .payable-detail-card .table tbody td { padding: 10px 12px; border-color: #eef2f6; vertical-align: middle; }
    .payable-detail-card .table tbody tr:hover { background: #f8fafc; }
    .payable-detail-card .badge { padding: 5px 9px; border-radius: 999px; font-size: 10px; font-weight: 700; }
    .payable-detail-card .btn-pay-invoice { border-radius: 6px; }
    .payable-detail-page .modal-content { border: 0; border-radius: 12px; box-shadow: 0 15px 35px rgba(15, 23, 42, .2); }
    .payable-detail-page .modal .form-control { min-height: 36px; border-color: #cbd5e1; border-radius: 6px; font-size: 13px; }
    @media (max-width: 575.98px) {
        .supplier-hero .supplier-name { font-size: 17px; }
        .supplier-hero .supplier-meta span { display: block; margin-left: 0 !important; }
        .payable-balance-card .balance-value { font-size: 21px; }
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

    <div class="page-content payable-detail-page fade-in-up">
        <div class="supplier-hero card mb-3">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <span class="supplier-avatar"><i class="fas fa-truck-field"></i></span>
                        <div>
                            <div class="supplier-name">{{ $supplier->name }}</div>
                            <div class="supplier-meta">
                                <span><i class="fas fa-location-dot me-1"></i>{{ $supplier->address ?: __('perfume.text_address_not_set') }}</span>
                                <span class="ms-2"><i class="fas fa-phone me-1"></i>{{ $supplier->phone ?: '-' }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('purchasing.payables') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('perfume.text_back_to_aging_recap') }}
                    </a>
                </div>
            </div>
        </div>

    <!-- Informasi Profil Supplier & Saldo Hutang -->
    <div class="row mb-3">
        <div class="col-lg-8">
            <div class="card payable-detail-card h-100">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-truck-loading me-1"></i> {{ __('perfume.text_supplier_profile') }}</h6>
                </div>
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless supplier-profile-table mb-0">
                                <tr>
                                    <td class="text-muted" width="40%">{{ __('perfume.text_code_colon') }}</td>
                                    <td><code>{{ $supplier->supplier_code }}</code></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">{{ __('perfume.text_name_colon') }}</td>
                                    <td><strong>{{ $supplier->name }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">{{ __('perfume.text_category_colon') }}</td>
                                    <td><span class="badge badge-light text-uppercase font-10">{{ $supplier->category }}</span></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">{{ __('perfume.text_contact_pic_colon') }}</td>
                                    <td>{{ $supplier->contact_person ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">{{ __('perfume.text_phone_wa_colon') }}</td>
                                    <td>{{ $supplier->phone ?: '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 border-start">
                            <table class="table table-borderless supplier-profile-table mb-0">
                                <tr>
                                    <td class="text-muted" width="45%">{{ __('perfume.text_term_colon') }}</td>
                                    <td><strong>{{ $supplier->payment_terms_days > 0 ? $supplier->payment_terms_days . ' ' . __('perfume.text_days_suffix') : __('perfume.text_cod_cash') }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">{{ __('perfume.text_bank_account_colon') }}</td>
                                    <td>
                                        @if($supplier->bank_name)
                                            <strong>{{ $supplier->bank_name }}</strong> - {{ $supplier->bank_account_no }}<br>
                                            <span class="font-11 text-muted">{{ __('perfume.text_account_holder', ['name' => $supplier->bank_account_holder]) }}</span>
                                        @else
                                            <span class="text-muted">{{ __('perfume.text_not_set_yet') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">{{ __('perfume.text_address_colon') }}</td>
                                    <td>{{ $supplier->address ?: '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card payable-detail-card payable-balance-card h-100">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-wallet me-1"></i> {{ __('perfume.text_current_payable_balance') }}</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <p class="text-muted font-12 mb-1">{{ __('perfume.text_total_payable_to_pay') }}</p>
                    <h3 class="balance-value mb-2">Rp {{ number_format($summary['current_debt'], 0, ',', '.') }}</h3>
                    @if($summary['overdue_debt'] > 0)
                        <div class="alert alert-danger py-1 px-2 font-11 mb-0">
                            <i class="fas fa-exclamation-triangle me-1"></i> <strong>{{ __('perfume.text_overdue_short_colon') }}</strong> Rp {{ number_format($summary['overdue_debt'], 0, ',', '.') }}
                        </div>
                    @else
                        <div class="alert alert-success py-1 px-2 font-11 mb-0">
                            <i class="fas fa-check-circle me-1"></i> {{ __('perfume.text_no_overdue_payable') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Faktur Masuk Yang Belum Lunas (Open Invoices) -->
    <div class="card payable-detail-card mb-3">
        <div class="card-header">
            <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-file-invoice me-1"></i> {{ __('perfume.text_open_receipts_invoices') }}</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>{{ __('perfume.col_grn_no') }}</th>
                            <th>{{ __('perfume.col_supplier_sj_inv') }}</th>
                            <th>{{ __('perfume.col_receipt_date') }}</th>
                            <th>{{ __('perfume.col_due_date') }}</th>
                            <th class="text-right">{{ __('perfume.col_invoice_total') }}</th>
                            <th class="text-right">{{ __('perfume.col_paid_amount') }}</th>
                            <th class="text-right">{{ __('perfume.col_remaining_debt') }}</th>
                            <th class="text-center">{{ __('perfume.col_status') }}</th>
                            <th class="text-center" width="130">{{ __('perfume.text_action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summary['open_receipts'] as $inv)
                            <tr>
                                <td><strong><a href="{{ route('purchasing.receipt.show', ['id' => Crypt::encryptString((string) $inv['id'])]) }}">{{ $inv['grn_no'] }}</a></strong></td>
                                <td>
                                    SJ: {{ $inv['supplier_delivery_note'] ?: '-' }}<br>
                                    <span class="text-muted font-10">Inv: {{ $inv['supplier_invoice_no'] ?: '-' }}</span>
                                </td>
                                <td>{{ $inv['receipt_date'] }}</td>
                                <td>
                                    <span class="{{ $inv['is_overdue'] ? 'text-danger font-weight-bold' : '' }}">
                                        {{ $inv['due_date'] }}
                                        @if($inv['is_overdue'])
                                            <div class="font-10 text-danger">({{ __('perfume.text_days_late_suffix', ['days' => $inv['days_overdue']]) }})</div>
                                        @endif
                                    </span>
                                </td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($inv['invoice_amount'], 0, ',', '.') }}</td>
                                <td class="text-right text-success">Rp {{ number_format($inv['paid_amount'], 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold text-danger font-13">Rp {{ number_format($inv['remaining'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($inv['payment_status'] === 'partial')
                                        <span class="badge badge-warning text-dark font-10">{{ __('perfume.text_payment_partial') }}</span>
                                    @else
                                        <span class="badge badge-danger font-10">{{ __('perfume.text_payment_unpaid') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-success btn-sm py-0 px-2 font-11 font-weight-bold btn-pay-invoice" 
                                        data-id="{{ $inv['id'] }}" 
                                        data-grn="{{ $inv['grn_no'] }}"
                                        data-remaining="{{ $inv['remaining'] }}"
                                        title="{{ __('perfume.text_pay_this_invoice') }}">
                                        <i class="fas fa-hand-holding-usd me-1"></i> {{ __('perfume.text_pay') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-3 text-muted">{{ __('perfume.text_no_open_supplier_debt') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Riwayat Pembayaran Hutang Terakhir -->
    <div class="card payable-detail-card mb-3">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-history me-1"></i> {{ __('perfume.text_last_debt_payments') }}</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>{{ __('perfume.col_cash_out_no') }}</th>
                            <th>{{ __('perfume.col_payment_date') }}</th>
                            <th>{{ __('perfume.col_grn_invoice_no') }}</th>
                            <th>{{ __('perfume.col_payment_method') }}</th>
                            <th>{{ __('perfume.col_ref_source_account') }}</th>
                            <th class="text-right">{{ __('perfume.col_paid_amount_nominal') }}</th>
                            <th>{{ __('perfume.col_notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summary['payments'] as $pay)
                            <tr>
                                <td><strong>{{ $pay->payment_no }}</strong></td>
                                <td>{{ $pay->payment_date ? $pay->payment_date->format('d/m/Y') : '-' }}</td>
                                <td>{{ $pay->goodsReceipt?->grn_no ?: '-' }}</td>
                                <td><span class="badge badge-light text-uppercase">{{ $pay->payment_method }}</span></td>
                                <td>{{ $pay->reference_no ?: '-' }}</td>
                                <td class="text-right font-weight-bold text-success">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                                <td>{{ $pay->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3 text-muted">{{ __('perfume.text_no_payment_history') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Modal Bayar Hutang Faktur -->
<div class="modal fade" id="modal-pay-invoice" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-hand-holding-usd me-1"></i> {{ __('perfume.text_record_invoice_debt_payment') }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="form-pay-invoice">
                @csrf
                <input type="hidden" name="goods_receipt_id" id="modal-grn-id">
                <div class="modal-body font-12">
                    <div class="bg-light p-2 rounded mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('perfume.text_grn_invoice_no_colon') }}</span>
                            <strong id="modal-grn-no">-</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-1 font-weight-bold">
                            <span>{{ __('perfume.text_remaining_debt_colon') }}</span>
                            <strong class="text-danger font-14" id="modal-remaining-label">Rp 0</strong>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">{{ __('perfume.text_payment_amount') }}: <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="modal-input-amount" class="form-control text-right font-weight-bold font-16 numeric-only" min="1" step="any" inputmode="decimal" autocomplete="off" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">{{ __('perfume.text_pay_date_colon') }} <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">{{ __('perfume.text_payment_method_colon') }} <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-control form-control-sm">
                            <option value="transfer">{{ __('perfume.text_method_transfer') }}</option>
                            <option value="cash">{{ __('perfume.text_method_cash') }}</option>
                            <option value="giro">{{ __('perfume.text_method_giro') }}</option>
                            <option value="other">{{ __('perfume.text_method_other') }}</option>
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label>{{ __('perfume.text_payment_proof_check') }}</label>
                        <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_proof_check_placeholder') }}">
                    </div>

                    <div class="form-group mb-0">
                        <label>{{ __('perfume.text_payment_notes_colon') }}</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_notes_po_placeholder') }}">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">{{ __('perfume.button_cancel') }}</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-payment">{{ __('perfume.button_save_payment') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.btn-pay-invoice').on('click', function() {
        let id = $(this).data('id');
        let grn = $(this).data('grn');
        let rem = parseFloat($(this).data('remaining')) || 0;

        $('#modal-grn-id').val(id);
        $('#modal-grn-no').text(grn);
        $('#modal-remaining-label').text('Rp ' + rem.toLocaleString('id-ID'));
        $('#modal-input-amount').val(rem).attr('max', rem);

        $('#modal-pay-invoice').modal('show');
    });

    $('#form-pay-invoice').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit-payment');
        const defaultHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

        $.ajax({
            url: '{{ route("purchasing.payable.pay") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#modal-pay-invoice').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: @json(__('perfume.success_title')),
                    text: res.success
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(defaultHtml);
                Swal.fire({
                    icon: 'error',
                    title: @json(__('perfume.text_failed')),
                    text: xhr.responseJSON?.error || @json(__('perfume.text_pay_debt_failed'))
                });
            }
        });
    });

    // Kunci input angka: hanya digit dan satu titik desimal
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
        let cleaned = raw.replace(/,/g, '.').replace(/[^0-9.]/g, '');
        const firstDot = cleaned.indexOf('.');
        if (firstDot !== -1) {
            cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
        }
        if (raw !== cleaned) {
            $(this).val(cleaned);
        }
    });

    $(document).on('paste drop wheel', '.numeric-only, input[type="number"]', function(e) {
        if (e.type === 'wheel') {
            $(this).trigger('blur');
        } else {
            e.preventDefault();
        }
    });
});
</script>
@endpush
