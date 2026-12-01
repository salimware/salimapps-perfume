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
        <div class="d-flex gap-2">
            <a href="{{ route('purchasing.receipt.print', ['id' => $grn->id]) }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
                <i class="fas fa-print me-1"></i> Cetak Bukti GRN
            </a>
            @if($grn->remaining_debt > 0 && $grn->status !== 'cancelled')
                <button type="button" class="btn btn-success btn-sm font-weight-bold shadow-sm" id="btn-quick-pay">
                    <i class="fas fa-hand-holding-usd me-1"></i> Bayar Hutang Faktur
                </button>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Informasi Dokumen GRN & Pemasok -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark">Informasi Penerimaan</h6>
                    @if($grn->status === 'received')
                        <span class="badge badge-success">Diterima</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                </div>
                <div class="card-body font-12">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" width="40%">No. GRN:</td>
                            <td><strong>{{ $grn->grn_no }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. PO Terkait:</td>
                            <td>
                                @if($grn->purchaseOrder)
                                    <a href="{{ route('purchasing.order.show', ['id' => $grn->purchaseOrder->id]) }}"><strong>{{ $grn->purchaseOrder->po_no }}</strong></a>
                                @else
                                    - (Pembelian Langsung)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Terima:</td>
                            <td>{{ $grn->receipt_date ? $grn->receipt_date->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. SJ Supplier:</td>
                            <td>{{ $grn->supplier_delivery_note ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. Faktur Supplier:</td>
                            <td>{{ $grn->supplier_invoice_no ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jatuh Tempo:</td>
                            <td>
                                @if($grn->due_date)
                                    <span class="{{ $grn->isOverdue() ? 'text-danger font-weight-bold' : '' }}">
                                        {{ $grn->due_date->format('d/m/Y') }}
                                        @if($grn->isOverdue())
                                            <i class="fas fa-exclamation-circle text-danger ms-1" title="Lewat Jatuh Tempo"></i>
                                        @endif
                                    </span>
                                @else
                                    Tunai Langsung
                                @endif
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted">Pemasok:</td>
                            <td><strong>{{ $grn->supplier->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Telepon:</td>
                            <td>{{ $grn->supplier->phone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status Bayar:</td>
                            <td>
                                @if($grn->payment_status === 'paid')
                                    <span class="badge badge-success">Lunas</span>
                                @elseif($grn->payment_status === 'partial')
                                    <span class="badge badge-warning text-dark">Sebagian</span>
                                @else
                                    <span class="badge badge-danger">Belum Lunas</span>
                                @endif
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted">Diterima Oleh:</td>
                            <td>{{ $grn->receiver?->user_name ?? 'Admin Gudang' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Ringkasan Tagihan & Hutang -->
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark">Ringkasan Tagihan & Hutang</h6>
                </div>
                <div class="card-body font-12">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Total Nilai Faktur:</span>
                        <strong class="font-14 text-dark">Rp {{ number_format((float) $grn->invoice_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1 text-success">
                        <span>Sudah Dibayar:</span>
                        <strong>Rp {{ number_format((float) $grn->paid_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 font-weight-bold font-14 text-danger">
                        <span>Sisa Hutang Dagang:</span>
                        <span>Rp {{ number_format((float) $grn->remaining_debt, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rincian Fisik Barang & Riwayat Pembayaran Hutang -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-boxes me-1"></i> Rincian Barang Yang Diterima di Gudang</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode</th>
                                    <th>Nama Produk / Bahan</th>
                                    <th class="text-center">Kuantitas</th>
                                    <th>Kondisi Fisik</th>
                                    <th>No. Lot/Batch</th>
                                    <th class="text-right">Harga Beli</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($grn->items as $idx => $it)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><code>{{ $it->product?->product_code }}</code></td>
                                        <td><strong>{{ $it->product?->name }}</strong></td>
                                        <td class="text-center font-weight-bold">
                                            {{ number_format((float) $it->quantity, 0, ',', '.') }} {{ $it->unit?->symbol ?? 'pcs' }}
                                        </td>
                                        <td>
                                            @if($it->condition === 'good')
                                                <span class="badge badge-success font-10">Segel Baik</span>
                                            @elseif($it->condition === 'seal_broken')
                                                <span class="badge badge-warning text-dark font-10">Segel Terbuka</span>
                                            @else
                                                <span class="badge badge-danger font-10">Rusak / Bocor</span>
                                            @endif
                                        </td>
                                        <td>{{ $it->batch_no ?: '-' }}</td>
                                        <td class="text-right">Rp {{ number_format((float) $it->unit_cost, 0, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold">Rp {{ number_format((float) $it->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pembayaran Hutang Atas Faktur Ini -->
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-money-check-alt me-1"></i> Riwayat Pembayaran Hutang Faktur Ini</h6>
                    @if($grn->remaining_debt > 0 && $grn->status !== 'cancelled')
                        <button type="button" class="btn btn-outline-success btn-sm py-0" id="btn-open-pay-modal">
                            <i class="fas fa-plus me-1"></i> Bayar Hutang
                        </button>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>No. Pembayaran</th>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th>No. Bukti / Ref</th>
                                    <th class="text-right">Nominal</th>
                                    <th>Pencatat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($grn->payablePayments as $pay)
                                    <tr>
                                        <td><strong>{{ $pay->payment_no }}</strong></td>
                                        <td>{{ $pay->payment_date ? $pay->payment_date->format('d/m/Y') : '-' }}</td>
                                        <td><span class="badge badge-light text-uppercase">{{ $pay->payment_method }}</span></td>
                                        <td>{{ $pay->reference_no ?: '-' }}</td>
                                        <td class="text-right font-weight-bold text-success">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                                        <td>{{ $pay->creator?->user_name ?? 'Admin' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">Belum ada pembayaran yang dicatat untuk faktur ini.</td>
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

<!-- Modal Catat Pembayaran Hutang -->
<div class="modal fade" id="modal-pay" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-hand-holding-usd me-1"></i> Catat Pembayaran Hutang Supplier</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="form-pay-debt">
                @csrf
                <input type="hidden" name="goods_receipt_id" value="{{ $grn->id }}">
                <div class="modal-body font-12">
                    <div class="bg-light p-2 rounded mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Nilai Faktur:</span>
                            <strong>Rp {{ number_format((float) $grn->invoice_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Sudah Dibayar:</span>
                            <strong class="text-success">Rp {{ number_format((float) $grn->paid_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-1 font-weight-bold">
                            <span>Sisa Hutang Saat Ini:</span>
                            <strong class="text-danger font-14">Rp {{ number_format((float) $grn->remaining_debt, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Nominal Pembayaran (Rp): <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control text-right font-weight-bold font-16" value="{{ (float) $grn->remaining_debt }}" max="{{ (float) $grn->remaining_debt }}" min="1" required>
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
                        <label>No. Bukti Transfer / Slip Pembayaran:</label>
                        <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="Contoh: No. Ref 123456789">
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan Pembayaran:</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: Pembayaran pelunasan faktur bahan baku">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btn-submit-pay">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#btn-quick-pay, #btn-open-pay-modal').on('click', function() {
        $('#modal-pay').modal('show');
    });

    $('#form-pay-debt').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit-pay');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("purchasing.payable.pay") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#modal-pay').modal('hide');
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
