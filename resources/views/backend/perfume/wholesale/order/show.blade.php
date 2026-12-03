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
            <a href="{{ route('wholesale.order.invoice', ['id' => $order->public_id]) }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
                <i class="fas fa-print me-1"></i> Cetak Faktur Komersial A4
            </a>
            @if(!in_array($order->status, ['void', 'completed'], true))
                <a href="{{ route('wholesale.order.edit', ['id' => $order->public_id]) }}" class="btn btn-warning btn-sm font-weight-bold shadow-sm">
                    <i class="fas fa-pen me-1"></i> Ubah Faktur
                </a>
            @endif
            @if($order->status !== 'void')
                <a href="{{ route('wholesale.delivery.create', ['salesOrderId' => $order->public_id]) }}" class="btn btn-success btn-sm font-weight-bold shadow-sm">
                    <i class="fas fa-truck me-1"></i> Terbitkan Surat Jalan (DO)
                </a>
            @endif
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show font-12" role="alert">
            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="row">
        <!-- Info Ringkasan Faktur -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark">Informasi Faktur & Reseller</h6>
                    @if($order->status === 'confirmed')
                        <span class="badge badge-info">Dikonfirmasi</span>
                    @elseif($order->status === 'shipped')
                        <span class="badge badge-primary">Dikirim</span>
                    @elseif($order->status === 'completed')
                        <span class="badge badge-success">Selesai</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                </div>
                <div class="card-body font-12">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" width="40%">No. Faktur:</td>
                            <td><strong>{{ $order->order_no }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. Referensi PO:</td>
                            <td>{{ $order->reference_no ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Order:</td>
                            <td>{{ $order->order_date ? $order->order_date->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jatuh Tempo:</td>
                            <td>
                                @if($order->due_date)
                                    <span class="{{ $order->isOverdue() ? 'text-danger font-weight-bold' : '' }}">
                                        {{ $order->due_date->format('d/m/Y') }}
                                        @if($order->isOverdue())
                                            <i class="fas fa-exclamation-circle text-danger ms-1" title="Melewati Jatuh Tempo"></i>
                                        @endif
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted">Pelanggan:</td>
                            <td><strong>{{ $order->customer_name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Telepon:</td>
                            <td>{{ $order->customer?->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat Kirim:</td>
                            <td>{{ $order->shipping_address ?? ($order->customer?->address ?? '-') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Ekspedisi:</td>
                            <td>{{ $order->expedition ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. Resi:</td>
                            <td>{{ $order->tracking_no ?? '-' }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted">Status Bayar:</td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="badge badge-success">Lunas</span>
                                @elseif($order->payment_status === 'partial')
                                    <span class="badge badge-warning text-dark">Sebagian (Cicilan)</span>
                                @else
                                    <span class="badge badge-danger">Belum Lunas</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Card Ringkasan Pembayaran -->
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark">Ringkasan Tagihan</h6>
                </div>
                <div class="card-body font-12">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal Barang:</span>
                        <span>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if((float) $order->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Diskon Faktur:</span>
                            <span class="text-success">- Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if((float) $order->tax_amount > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Pajak:</span>
                            <span>+ Rp {{ number_format((float) $order->tax_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if((float) $order->shipping_cost > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Ongkos Kirim:</span>
                            <span>+ Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between border-top pt-2 mb-2 font-weight-bold font-14">
                        <span>Total Faktur:</span>
                        <span class="text-primary">Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 font-weight-bold text-success">
                        <span>Sudah Dibayar:</span>
                        <span>Rp {{ number_format((float) $order->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 font-weight-bold font-14 text-danger">
                        <span>Sisa Tagihan (Piutang):</span>
                        <span>Rp {{ number_format((float) $order->remaining_balance, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rincian Barang, Surat Jalan, dan Pembayaran Cicilan -->
        <div class="col-lg-8">
            <!-- Tabel Item Barang -->
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-boxes me-1"></i> Rincian Produk Pesanan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode</th>
                                    <th>Nama Produk / Wangi</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Harga Satuan</th>
                                    <th class="text-right">Diskon</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $idx => $it)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><code>{{ $it->product_code }}</code></td>
                                        <td><strong>{{ $it->product_name }}</strong></td>
                                        <td class="text-center">{{ number_format((float) $it->quantity, 2, ',', '.') }} {{ $it->unit_symbol }}</td>
                                        <td class="text-right">Rp {{ number_format((float) $it->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-right">Rp {{ number_format((float) $it->discount_amount, 0, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold">Rp {{ number_format((float) $it->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Riwayat Surat Jalan (DO) -->
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-truck me-1"></i> Surat Jalan Pengiriman (Delivery Order)</h6>
                    @if($order->status !== 'void')
                        <a href="{{ route('wholesale.delivery.create', ['salesOrderId' => $order->public_id]) }}" class="btn btn-outline-primary btn-sm py-0">
                            + Terbitkan DO
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>No. DO</th>
                                    <th>Tanggal Kirim</th>
                                    <th>Pengemudi / Ekspedisi</th>
                                    <th>No. Resi</th>
                                    <th>Status</th>
                                    <th class="text-center">Cetak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->deliveryOrders as $do)
                                    <tr>
                                        <td><strong>{{ $do->do_no }}</strong></td>
                                        <td>{{ $do->delivery_date ? $do->delivery_date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $do->expedition ?: ($do->driver_name ? "{$do->driver_name} ({$do->vehicle_plate})" : '-') }}</td>
                                        <td>{{ $do->tracking_no ?? '-' }}</td>
                                        <td><span class="badge badge-info">{{ $do->status }}</span></td>
                                        <td class="text-center">
                                            <a href="{{ route('wholesale.delivery.print', ['id' => $do->id]) }}" target="_blank" class="btn btn-outline-secondary btn-sm py-0 px-2" title="Cetak Surat Jalan"><i class="fas fa-print"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-2">Belum ada surat jalan yang diterbitkan untuk pesanan ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pembayaran Piutang & Cicilan -->
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-money-check-alt me-1"></i> Riwayat Pembayaran & Cicilan</h6>
                    @if($order->remaining_balance > 0 && $order->status !== 'void')
                        <button type="button" class="btn btn-outline-success btn-sm py-0" id="btn-quick-pay">
                            <i class="fas fa-plus me-1"></i> Catat Pembayaran Cicilan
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
                                    <th>No. Bukti / Rekening</th>
                                    <th class="text-right">Nominal</th>
                                    <th>Pencatat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->receivablePayments as $pay)
                                    <tr>
                                        <td><strong>{{ $pay->payment_no }}</strong></td>
                                        <td>{{ $pay->payment_date ? $pay->payment_date->format('d/m/Y') : '-' }}</td>
                                        <td><span class="badge badge-light text-uppercase">{{ $pay->payment_method }}</span></td>
                                        <td>{{ $pay->reference_no ?? '-' }} ({{ $pay->destination_account }})</td>
                                        <td class="text-right font-weight-bold text-success">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                                        <td>{{ $pay->creator?->user_name ?? 'Admin' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-2">Belum ada pembayaran yang dicatat.</td>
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
<div class="modal fade" id="modal-pay" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold font-14"><i class="fas fa-hand-holding-usd me-1"></i> Catat Pembayaran Cicilan Faktur</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="form-pay-installment">
                @csrf
                <input type="hidden" name="sales_order_id" value="{{ $order->public_id }}">
                <div class="modal-body font-12">
                    <div class="bg-light p-2 rounded mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Faktur:</span>
                            <strong>Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Sudah Dibayar:</span>
                            <strong class="text-success">Rp {{ number_format((float) $order->paid_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-1 font-weight-bold">
                            <span>Sisa Tagihan Saat Ini:</span>
                            <strong class="text-danger font-14">Rp {{ number_format((float) $order->remaining_balance, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Nominal Pembayaran (Rp): <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control text-right font-weight-bold font-16" value="{{ (float) $order->remaining_balance }}" max="{{ (float) $order->remaining_balance }}" min="1" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Tanggal Pembayaran: <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Metode Pembayaran: <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-control form-control-sm">
                            <option value="transfer">Transfer Bank</option>
                            <option value="cash">Tunai / Cash</option>
                            <option value="giro">Cek / Bilyet Giro</option>
                            <option value="qris">QRIS</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label>No. Bukti / Slip Transfer:</label>
                        <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="Contoh: No. Ref 987654321">
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan Penerimaan:</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: Pelunasan sisa tagihan tahap 2">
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
    $('#btn-quick-pay').on('click', function() {
        $('#modal-pay').modal('show');
    });

    $('#form-pay-installment').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit-pay');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("wholesale.receivable.pay") }}',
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
                swal('Gagal', xhr.responseJSON?.error || 'Gagal menyimpan pembayaran.', 'error');
            }
        });
    });
});
</script>
@endpush
