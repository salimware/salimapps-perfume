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
        <a href="{{ route('purchasing.payables') }}" class="btn btn-secondary font-weight-bold px-3 py-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Rekap Aging
        </a>
    </div>

    <!-- Informasi Profil Supplier & Saldo Hutang -->
    <div class="row mb-3">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-truck-loading me-1"></i> Profil Rekanan Pemasok</h6>
                </div>
                <div class="card-body font-12">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" width="40%">Kode:</td>\n                                    <td><code>{{ $supplier->supplier_code }}</code></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nama:</td>
                                    <td><strong>{{ $supplier->name }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kategori:</td>
                                    <td><span class="badge badge-light text-uppercase font-10">{{ $supplier->category }}</span></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kontak PIC:</td>
                                    <td>{{ $supplier->contact_person ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Telepon/WA:</td>
                                    <td>{{ $supplier->phone ?: '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 border-start">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" width="45%">Termin Tempo:</td>
                                    <td><strong>{{ $supplier->payment_terms_days > 0 ? "{$supplier->payment_terms_days} Hari" : 'COD / Tunai' }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Rekening Bank:</td>
                                    <td>
                                        @if($supplier->bank_name)
                                            <strong>{{ $supplier->bank_name }}</strong> - {{ $supplier->bank_account_no }}<br>
                                            <span class="font-11 text-muted">a/n {{ $supplier->bank_account_holder }}</span>
                                        @else
                                            <span class="text-muted">- Belum diatur -</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Alamat:</td>
                                    <td>{{ $supplier->address ?: '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100 bg-white">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-wallet me-1"></i> Saldo Hutang Berjalan</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <p class="text-muted font-12 mb-1">Total Hutang Yang Masih Harus Dibayar:</p>
                    <h3 class="font-weight-bold text-danger mb-2">Rp {{ number_format($summary['current_debt'], 0, ',', '.') }}</h3>
                    @if($summary['overdue_debt'] > 0)
                        <div class="alert alert-danger py-1 px-2 font-11 mb-0">
                            <i class="fas fa-exclamation-triangle me-1"></i> <strong>Jatuh Tempo:</strong> Rp {{ number_format($summary['overdue_debt'], 0, ',', '.') }}
                        </div>
                    @else
                        <div class="alert alert-success py-1 px-2 font-11 mb-0">
                            <i class="fas fa-check-circle me-1"></i> Tidak ada hutang yang lewat tempo.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Faktur Masuk Yang Belum Lunas (Open Invoices) -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-file-invoice me-1"></i> Faktur Penerimaan Belum Lunas (Open Invoices)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>No. GRN</th>
                            <th>No. SJ / Inv Supplier</th>
                            <th>Tanggal Masuk</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-right">Total Faktur</th>
                            <th class="text-right">Sudah Dibayar</th>
                            <th class="text-right">Sisa Hutang</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summary['open_receipts'] as $inv)
                            <tr>
                                <td><strong><a href="{{ route('purchasing.receipt.show', ['id' => $inv['id']]) }}">{{ $inv['grn_no'] }}</a></strong></td>
                                <td>
                                    SJ: {{ $inv['supplier_delivery_note'] ?: '-' }}<br>
                                    <span class="text-muted font-10">Inv: {{ $inv['supplier_invoice_no'] ?: '-' }}</span>
                                </td>
                                <td>{{ $inv['receipt_date'] }}</td>
                                <td>
                                    <span class="{{ $inv['is_overdue'] ? 'text-danger font-weight-bold' : '' }}">
                                        {{ $inv['due_date'] }}
                                        @if($inv['is_overdue'])
                                            <div class="font-10 text-danger">(Telat {{ $inv['days_overdue'] }} Hari)</div>
                                        @endif
                                    </span>
                                </td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($inv['invoice_amount'], 0, ',', '.') }}</td>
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
                                    <button type="button" class="btn btn-success btn-sm py-0 px-2 font-11 font-weight-bold btn-pay-invoice" 
                                        data-id="{{ $inv['id'] }}" 
                                        data-grn="{{ $inv['grn_no'] }}"
                                        data-remaining="{{ $inv['remaining'] }}"
                                        title="Bayar Hutang Faktur Ini">
                                        <i class="fas fa-hand-holding-usd me-1"></i> Bayar
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-3 text-muted">Tidak ada tagihan atau hutang yang belum lunas dari pemasok ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Riwayat Pembayaran Hutang Terakhir -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-history me-1"></i> Riwayat Pembayaran Hutang Terakhir</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Bukti Kas Keluar</th>
                            <th>Tanggal Bayar</th>
                            <th>No. Faktur (GRN)</th>
                            <th>Metode Pembayaran</th>
                            <th>No. Referensi / Rekening Sumber</th>
                            <th class="text-right">Nominal Bayar</th>
                            <th>Catatan</th>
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
                                <td colspan="7" class="text-center py-3 text-muted">Belum ada riwayat pembayaran yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bayar Hutang Faktur -->
<div class="modal fade" id="modal-pay-invoice" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-hand-holding-usd me-1"></i> Catat Pembayaran Hutang Faktur</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="form-pay-invoice">
                @csrf
                <input type="hidden" name="goods_receipt_id" id="modal-grn-id">
                <div class="modal-body font-12">
                    <div class="bg-light p-2 rounded mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>No. Faktur GRN:</span>
                            <strong id="modal-grn-no">-</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-1 font-weight-bold">
                            <span>Sisa Hutang Faktur:</span>
                            <strong class="text-danger font-14" id="modal-remaining-label">Rp 0</strong>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Nominal Pembayaran (Rp): <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="modal-input-amount" class="form-control text-right font-weight-bold font-16" min="1" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Tanggal Pembayaran: <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Metode Pembayaran: <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-control form-control-sm">
                            <option value="transfer">Transfer Bank</option>
                            <option value="cash">Tunai / Kas Kecil</option>
                            <option value="giro">Cek / Bilyet Giro</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label>No. Bukti Transfer / Slip / Cek:</label>
                        <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="Contoh: Ref TRF-20261201-998">
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan Pembayaran:</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: Pembayaran tempo faktur bibit parfum">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-payment">Simpan Pembayaran</button>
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
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("purchasing.payable.pay") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#modal-pay-invoice').modal('hide');
                swal('Berhasil!', res.success, 'success').then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('Simpan Pembayaran');
                swal('Gagal', xhr.responseJSON?.error || 'Gagal menyimpan pembayaran hutang.', 'error');
            }
        });
    });
});
</script>
@endpush
