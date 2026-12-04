@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <ul class="breadcrumbs">
                @foreach($breadcrumbs as $b)
                    <li class="nav-item">
                        <a href="{{ $b['url'] }}">{{ $b['name'] }}</a>
                    </li>
                    @if(!$loop->last)
                        <li class="separator"><i class="flaticon-right-arrow"></i></li>
                    @endif
                @endforeach
            </ul>
        </div>
        <a href="{{ route('wholesale.receivables') }}" class="btn btn-secondary font-weight-bold px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> {{ __('perfume.text_back_to_receivables') }}
        </a>
    </div>

    <!-- Header Kartu Piutang Reseller -->
    <div class="card shadow-sm mb-3">
        <div class="card-body p-3 font-12">
            <div class="row align-items-center">
                <div class="col-md-4 border-right">
                    <h5 class="font-weight-bold mb-1 text-dark">{{ $customer->customer_name }}</h5>
                    <div class="text-muted mb-1">{{ $customer->address ?: __('perfume.text_address_not_set') }}</div>
                    <div><i class="fas fa-phone-alt me-1 text-muted"></i> {{ $customer->phone ?: '-' }}</div>
                </div>
                <div class="col-md-8">
                    <div class="row text-center">
                        <div class="col-sm-3 border-right">
                            <span class="text-muted font-11">{{ __('perfume.text_credit_limit_colon') }}</span>
                            <div class="font-weight-bold font-14">{{ $summary['credit_limit'] > 0 ? 'Rp ' . number_format($summary['credit_limit'], 0, ',', '.') : __('perfume.text_no_limit') }}</div>
                        </div>
                        <div class="col-sm-3 border-right">
                            <span class="text-muted font-11">{{ __('perfume.text_remaining_limit_colon') }}</span>
                            <div class="font-weight-bold font-14 text-success">{{ $summary['credit_limit'] > 0 ? 'Rp ' . number_format($summary['remaining_credit'], 0, ',', '.') : __('perfume.text_available') }}</div>
                        </div>
                        <div class="col-sm-3 border-right">
                            <span class="text-muted font-11">{{ __('perfume.text_current_receivable_colon') }}</span>
                            <div class="font-weight-bold font-16 text-primary">Rp {{ number_format($summary['current_debt'], 0, ',', '.') }}</div>
                        </div>
                        <div class="col-sm-3">
                            <span class="text-muted font-11">{{ __('perfume.text_overdue_debt_colon') }}</span>
                            <div class="font-weight-bold font-16 text-danger">Rp {{ number_format($summary['overdue_debt'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Faktur Terbuka (Belum Lunas) -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-file-invoice-dollar me-1"></i> {{ __('perfume.text_unpaid_invoices') }}</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>{{ __('perfume.col_order_no') }}</th>
                            <th>{{ __('perfume.text_order_date') }}</th>
                            <th>{{ __('perfume.col_due_date') }}</th>
                            <th class="text-right">{{ __('perfume.text_billing_total') }}</th>
                            <th class="text-right">{{ __('perfume.text_billing_paid') }}</th>
                            <th class="text-right text-danger">{{ __('perfume.text_billing_remaining') }}</th>
                            <th class="text-center">{{ __('perfume.col_status') }}</th>
                            <th class="text-center" width="160">{{ __('perfume.text_action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summary['open_invoices'] as $inv)
                            <tr class="{{ $inv['is_overdue'] ? 'table-warning' : '' }}">
                                <td>
                                    <strong><a href="{{ route('wholesale.order.show', ['id' => $inv['public_id']]) }}">{{ $inv['order_no'] }}</a></strong>
                                </td>
                                <td>{{ $inv['order_date'] }}</td>
                                <td>
                                    @if($inv['is_overdue'])
                                        <span class="text-danger font-weight-bold">
                                            {{ $inv['due_date'] }} ({{ __('perfume.text_days_late', ['days' => $inv['days_overdue']]) }})
                                        </span>
                                    @else
                                        {{ $inv['due_date'] }}
                                    @endif
                                </td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($inv['grand_total'], 0, ',', '.') }}</td>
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
                                    <button type="button" class="btn btn-success btn-sm py-0 px-2 btn-open-pay" 
                                        data-id="{{ $inv['public_id'] }}" 
                                        data-no="{{ $inv['order_no'] }}" 
                                        data-remaining="{{ $inv['remaining'] }}" 
                                        data-total="{{ $inv['grand_total'] }}" 
                                        data-paid="{{ $inv['paid_amount'] }}"
                                        title="{{ __('perfume.button_add_installment') }}">
                                        <i class="fas fa-hand-holding-usd me-1"></i> {{ __('perfume.text_pay') }}
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 btn-send-wa" data-id="{{ $inv['public_id'] }}" title="{{ __('perfume.text_send_wa_reminder') }}">
                                        <i class="fab fa-whatsapp"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">{{ __('perfume.text_no_overdue_invoices') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Riwayat Seluruh Transaksi & Pembayaran Faktur (Statement of Account) -->
    <div class="card shadow-sm">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-history me-1"></i> {{ __('perfume.text_all_wholesale_orders') }}</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>{{ __('perfume.col_order_no') }}</th>
                            <th>{{ __('perfume.col_date') }}</th>
                            <th>{{ __('perfume.col_due_date') }}</th>
                            <th class="text-right">{{ __('perfume.text_billing_total') }}</th>
                            <th class="text-right">{{ __('perfume.col_paid') }}</th>
                            <th class="text-center">{{ __('perfume.text_payment_status') }}</th>
                            <th class="text-center">{{ __('perfume.label_order_status') }}</th>
                            <th class="text-center">{{ __('perfume.col_invoice_a4') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($summary['all_orders'] as $ord)
                            <tr>
                                <td><strong><a href="{{ route('wholesale.order.show', ['id' => $ord->public_id]) }}">{{ $ord->order_no }}</a></strong></td>
                                <td>{{ $ord->order_date ? $ord->order_date->format('d/m/Y') : '-' }}</td>
                                <td>{{ $ord->due_date ? $ord->due_date->format('d/m/Y') : '-' }}</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format((float) $ord->grand_total, 0, ',', '.') }}</td>
                                <td class="text-right text-success">Rp {{ number_format((float) $ord->paid_amount, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($ord->payment_status === 'paid')
                                        <span class="badge badge-success font-10">{{ __('perfume.text_payment_paid') }}</span>
                                    @elseif($ord->payment_status === 'partial')
                                        <span class="badge badge-warning text-dark font-10">{{ __('perfume.text_payment_partial') }}</span>
                                    @else
                                        <span class="badge badge-danger font-10">{{ __('perfume.text_payment_unpaid') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-light font-10">{{ $ord->status }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('wholesale.order.invoice', ['id' => $ord->public_id]) }}" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2" title="{{ __('perfume.button_print_invoice_short') }}">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Pembayaran Cicilan -->
<div class="modal fade" id="modal-pay-customer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-hand-holding-usd me-1"></i> {{ __('perfume.text_record_receivable_payment') }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="form-pay-customer">
                @csrf
                <input type="hidden" name="sales_order_id" id="pay-sales-order-id" value="">
                <div class="modal-body font-12">
                    <div class="bg-light p-2 rounded mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('perfume.col_order_no') }}:</span>
                            <strong id="pay-order-no">-</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('perfume.text_billing_total') }}:</span>
                            <strong id="pay-grand-total">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('perfume.text_billing_paid') }}:</span>
                            <strong class="text-success" id="pay-paid-amount">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-1 font-weight-bold">
                            <span>{{ __('perfume.text_billing_remaining') }}:</span>
                            <strong class="text-danger font-14" id="pay-remaining-amount">Rp 0</strong>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">{{ __('perfume.text_payment_amount') }}: <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="pay-input-amount" class="form-control text-right font-weight-bold font-16 numeric-only" value="0" min="1" step="any" inputmode="decimal" autocomplete="off" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">{{ __('perfume.text_pay_date_colon') }} <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">{{ __('perfume.text_payment_method_colon') }} <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-control form-control-sm">
                            @foreach($methods as $mKey => $mLabel)
                                <option value="{{ $mKey }}">{{ $mLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label>{{ __('perfume.text_payment_proof') }}:</label>
                        <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_proof_placeholder') }}">
                    </div>

                    <div class="form-group mb-0">
                        <label>{{ __('perfume.text_payment_notes') }}:</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="{{ __('perfume.text_payment_notes_placeholder_alt') }}">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">{{ __('perfume.button_cancel') }}</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-pay-customer">{{ __('perfume.button_save_payment') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    $('.btn-open-pay').on('click', function() {
        let id = $(this).data('id');
        let no = $(this).data('no');
        let rem = parseFloat($(this).data('remaining')) || 0;
        let tot = parseFloat($(this).data('total')) || 0;
        let paid = parseFloat($(this).data('paid')) || 0;

        $('#pay-sales-order-id').val(id);
        $('#pay-order-no').text(no);
        $('#pay-grand-total').text(formatRupiah(tot));
        $('#pay-paid-amount').text(formatRupiah(paid));
        $('#pay-remaining-amount').text(formatRupiah(rem));
        $('#pay-input-amount').val(rem).attr('max', rem);

        $('#modal-pay-customer').modal('show');
    });

    $('#form-pay-customer').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit-pay-customer');
        const defaultHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> {{ __('perfume.text_saving') }}');

        $.ajax({
            url: '{{ route("wholesale.receivable.pay") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#modal-pay-customer').modal('hide');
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
                    text: xhr.responseJSON?.error || @json(__('perfume.text_payment_failed'))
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

    $('.btn-send-wa').on('click', function() {
        let id = $(this).data('id');
        $.get(`{{ url('/admin/wholesale/receivables/reminder') }}/${id}`, function(res) {
            if (res.wa_url) {
                window.open(res.wa_url, '_blank');
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('perfume.text_no_phone_title')),
                    text: @json(__('perfume.text_no_wa_phone'))
                });
            }
        });
    });
});
</script>
@endpush
