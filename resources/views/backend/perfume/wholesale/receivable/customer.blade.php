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
            <i class="fas fa-arrow-left me-1"></i> Ke Rekapitulasi Piutang
        </a>
    </div>

    <!-- Header Kartu Piutang Reseller -->
    <div class="card shadow-sm mb-3">
        <div class="card-body p-3 font-12">
            <div class="row align-items-center">
                <div class="col-md-4 border-right">
                    <h5 class="font-weight-bold mb-1 text-dark">{{ $customer->customer_name }}</h5>
                    <div class="text-muted mb-1">{{ $customer->address ?: 'Alamat belum diatur' }}</div>
                    <div><i class="fas fa-phone-alt me-1 text-muted"></i> {{ $customer->phone ?: '-' }}</div>
                </div>
                <div class="col-md-8">
                    <div class="row text-center">
                        <div class="col-sm-3 border-right">
                            <span class="text-muted font-11">Plafon Kredit:</span>
                            <div class="font-weight-bold font-14">{{ $summary['credit_limit'] > 0 ? 'Rp ' . number_format($summary['credit_limit'], 0, ',', '.') : 'Tanpa Limit' }}</div>
                        </div>
                        <div class="col-sm-3 border-right">
                            <span class="text-muted font-11">Sisa Plafon:</span>
                            <div class="font-weight-bold font-14 text-success">{{ $summary['credit_limit'] > 0 ? 'Rp ' . number_format($summary['remaining_credit'], 0, ',', '.') : 'Tersedia' }}</div>
                        </div>
                        <div class="col-sm-3 border-right">
                            <span class="text-muted font-11">Total Piutang Berjalan:</span>
                            <div class="font-weight-bold font-16 text-primary">Rp {{ number_format($summary['current_debt'], 0, ',', '.') }}</div>
                        </div>
                        <div class="col-sm-3">
                            <span class="text-muted font-11">Menunggak Jatuh Tempo:</span>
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
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-file-invoice-dollar me-1"></i> Faktur Tagihan Yang Belum Lunas</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Faktur</th>
                            <th>Tanggal Order</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-right">Total Faktur</th>
                            <th class="text-right">Sudah Dibayar</th>
                            <th class="text-right text-danger">Sisa Tagihan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="160">Aksi</th>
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
                                            {{ $inv['due_date'] }} (Lewat {{ $inv['days_overdue'] }} hr)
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
                                        <span class="badge badge-warning text-dark font-10">Sebagian</span>
                                    @else
                                        <span class="badge badge-danger font-10">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-success btn-sm py-0 px-2 btn-open-pay" 
                                        data-id="{{ $inv['public_id'] }}" 
                                        data-no="{{ $inv['order_no'] }}" 
                                        data-remaining="{{ $inv['remaining'] }}" 
                                        data-total="{{ $inv['grand_total'] }}" 
                                        data-paid="{{ $inv['paid_amount'] }}"
                                        title="Catat Pembayaran Cicilan">
                                        <i class="fas fa-hand-holding-usd me-1"></i> Bayar
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 btn-send-wa" data-id="{{ $inv['public_id'] }}" title="Kirim Pengingat WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">Tidak ada tagihan tertunggak untuk pelanggan ini.</td>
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
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-history me-1"></i> Riwayat Seluruh Pesanan Grosir</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Faktur</th>
                            <th>Tanggal</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-right">Total Faktur</th>
                            <th class="text-right">Dibayar</th>
                            <th class="text-center">Status Bayar</th>
                            <th class="text-center">Status Pesanan</th>
                            <th class="text-center">Faktur A4</th>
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
                                        <span class="badge badge-success font-10">Lunas</span>
                                    @elseif($ord->payment_status === 'partial')
                                        <span class="badge badge-warning text-dark font-10">Sebagian</span>
                                    @else
                                        <span class="badge badge-danger font-10">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-light font-10">{{ $ord->status }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('wholesale.order.invoice', ['id' => $ord->public_id]) }}" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2" title="Cetak Faktur">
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
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-hand-holding-usd me-1"></i> Catat Pembayaran Piutang</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="form-pay-customer">
                @csrf
                <input type="hidden" name="sales_order_id" id="pay-sales-order-id" value="">
                <div class="modal-body font-12">
                    <div class="bg-light p-2 rounded mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>No. Faktur:</span>
                            <strong id="pay-order-no">-</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Faktur:</span>
                            <strong id="pay-grand-total">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Sudah Dibayar:</span>
                            <strong class="text-success" id="pay-paid-amount">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-1 font-weight-bold">
                            <span>Sisa Tagihan:</span>
                            <strong class="text-danger font-14" id="pay-remaining-amount">Rp 0</strong>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Nominal Pembayaran (Rp): <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="pay-input-amount" class="form-control text-right font-weight-bold font-16" value="0" min="1" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Tanggal Pembayaran: <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Metode Pembayaran: <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-control form-control-sm">
                            @foreach($methods as $mKey => $mLabel)
                                <option value="{{ $mKey }}">{{ $mLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label>No. Bukti / Slip Transfer:</label>
                        <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="Contoh: No. Ref 987654321">
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan Penerimaan:</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: Pembayaran cicilan tahap 1">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-pay-customer">Simpan Pembayaran</button>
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
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("wholesale.receivable.pay") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#modal-pay-customer').modal('hide');
                swal('Berhasil!', res.success, 'success').then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('Simpan Pembayaran');
                swal('Gagal', xhr.responseJSON?.error || 'Gagal menyimpan pembayaran.', 'error');
            }
        });
    });

    $('.btn-send-wa').on('click', function() {
        let id = $(this).data('id');
        $.get(`{{ url('/admin/wholesale/receivables/reminder') }}/${id}`, function(res) {
            if (res.wa_url) {
                window.open(res.wa_url, '_blank');
            } else {
                swal('Nomor Telepon Kosong', 'Pelanggan ini belum memiliki nomor telepon WhatsApp yang valid.', 'warning');
            }
        });
    });
});
</script>
@endpush
