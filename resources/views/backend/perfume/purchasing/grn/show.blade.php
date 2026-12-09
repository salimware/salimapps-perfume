@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .grn-detail-page { padding-top: 14px; padding-bottom: 24px; }
    .grn-detail-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .grn-detail-page .page-heading .card-body { padding: 12px 16px; }
    .grn-detail-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .grn-detail-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .grn-detail-page .breadcrumb-item a:hover { color: #2563eb; }
    .grn-detail-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .grn-detail-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .grn-hero {
        position: relative; overflow: hidden; padding: 18px 20px;
        border: 1px solid #e2e8f0; border-radius: 12px;
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }
    .grn-hero::after { position: absolute; right: -40px; top: -50px; width: 180px; height: 180px; border-radius: 50%; background: #10b981; content: ""; opacity: .06; }
    .grn-hero .hero-eyebrow { margin-bottom: 2px; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .grn-hero .hero-title { margin: 0; color: #0f172a; font-size: 22px; font-weight: 800; line-height: 1.2; }
    .grn-hero .hero-meta { display: flex; flex-wrap: wrap; gap: 6px 18px; margin-top: 8px; color: #64748b; font-size: 12.5px; }
    .grn-hero .hero-meta span { display: inline-flex; align-items: center; gap: 6px; }
    .grn-hero .hero-status { position: relative; z-index: 1; }
    .grn-hero .hero-status .badge { padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .grn-hero .hero-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .grn-hero .hero-actions .btn {
        display: inline-flex; align-items: center; gap: 6px; min-height: 38px;
        padding: 9px 16px; border-radius: 8px; font-size: 13.5px;
        font-weight: 600; line-height: 1.2; white-space: nowrap;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .1);
    }
    .grn-hero .hero-actions .btn:hover {
        transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .16);
    }
    .grn-detail-card { overflow: hidden; margin-bottom: 16px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .grn-detail-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .grn-detail-card .card-header h6 { margin: 0; color: #1e293b; font-size: 13px; font-weight: 700; }
    .grn-detail-card .card-header h6 i { width: 20px; color: #10b981; text-align: center; }
    .grn-detail-card .table { margin-bottom: 0; font-size: 13px; }
    .grn-detail-card .table thead th { padding: 10px 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .grn-detail-card .table tbody td { padding: 10px; border-color: #eef2f6; vertical-align: middle; }
    .grn-detail-card .table tbody tr:hover { background: #f8fafc; }
    .grn-detail-card .badge { padding: 5px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
    .grn-detail-page .btn { border-radius: 7px; }
    #modal-pay .modal-content { border: 0; border-radius: 12px; box-shadow: 0 12px 40px rgba(15, 23, 42, .22); overflow: hidden; }
    #modal-pay .modal-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 18px; border: 0; color: #fff;
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    }
    #modal-pay .modal-header .modal-title { margin: 0; color: #fff; font-size: 14.5px; font-weight: 700; }
    #modal-pay .modal-header .close { margin: -14px -14px -14px auto; padding: 14px 16px; border: 0; background: transparent; opacity: .85; }
    #modal-pay .modal-header .close:hover { opacity: 1; }
    #modal-pay .modal-body { padding: 18px; }
    #modal-pay .form-group label { color: #334155; font-size: 12.5px; font-weight: 700; margin-bottom: 6px; display: block; }
    #modal-pay .form-control, #modal-pay .input-group-text { min-height: 38px; border-color: #cbd5e1; font-size: 13px; }
    #modal-pay .form-control:focus, #modal-pay .input-group-text:focus { border-color: #10b981; box-shadow: 0 0 0 .15rem rgba(16, 185, 129, .15); }
    #modal-pay .modal-pay-summary {
        border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc;
        padding: 12px 14px; margin-bottom: 16px; font-size: 13px;
    }
    #modal-pay .modal-pay-summary .row-line { display: flex; align-items: center; justify-content: space-between; padding: 3px 0; }
    #modal-pay .modal-pay-summary .row-line.total { border-top: 1px solid #e2e8f0; margin-top: 6px; padding-top: 10px; font-weight: 800; }
    #modal-pay .payment-method-select {
        appearance: none; -webkit-appearance: none; -moz-appearance: none;
        padding-right: 34px !important; cursor: pointer;
        background-color: #fff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364758b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important;
        background-position: right 11px center !important; background-repeat: no-repeat !important;
        background-size: 12px 12px !important;
    }
    #modal-pay .grn-pay-date-picker .input-group-text { min-width: 42px; justify-content: center; border-color: #cbd5e1; background: #fff; color: #64748b; }
    #modal-pay .modal-footer { padding: 12px 18px; border-top: 1px solid #e2e8f0; background: #fff; }
    #modal-pay .modal-footer .btn { min-width: 104px; border-radius: 8px; font-weight: 600; }
    .bootstrap-datetimepicker-widget { z-index: 1060 !important; }
    @media (max-width: 767.98px) {
        .grn-hero { padding: 15px; }
        .grn-hero .hero-title { font-size: 18px; }
        .grn-hero .hero-actions { width: 100%; margin-top: 10px; }
        .grn-hero .hero-actions .btn { flex: 1 1 auto; }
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
                                <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}"><i class="fa {{ $loop->first ? 'fa-home' : 'fa-file-invoice' }}"></i> {{ $breadcrumb['name'] }}</a></li>
                            @else
                                <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content grn-detail-page fade-in-up">
        <div class="grn-hero mb-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                <div>
                    <div class="hero-eyebrow">Bukti Penerimaan Barang (GRN)</div>
                    <h2 class="hero-title">{{ $grn->grn_no }}</h2>
                    <div class="hero-meta">
                        <span><i class="fas fa-calendar"></i>{{ $grn->receipt_date ? $grn->receipt_date->format('d/m/Y') : '-' }}</span>
                        <span><i class="fas fa-truck"></i>{{ $grn->supplier->name }}</span>
                        @if($grn->purchaseOrder)
                            <span><i class="fas fa-file-invoice"></i>{{ $grn->purchaseOrder->po_no }}</span>
                        @endif
                    </div>
                </div>
                <div class="hero-status hero-actions">
                    @if($grn->status === 'received')
                        <span class="badge badge-success">Diterima</span>
                    @elseif($grn->status === 'pending')
                        <span class="badge badge-warning text-dark">{{ __('perfume.status_pending') }}</span>
                    @elseif($grn->status === 'rejected')
                        <span class="badge badge-danger">{{ __('perfume.status_rejected') }}</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                    <a href="{{ route('purchasing.receipts') }}" class="btn btn-light border">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('purchasing.receipt.print', ['id' => $publicId]) }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-print me-1"></i> Cetak Bukti GRN
                    </a>
                    @if($grn->remaining_debt > 0 && $grn->status === 'received')
                        <button type="button" class="btn btn-success btn-sm font-weight-bold" id="btn-quick-pay">
                            <i class="fas fa-hand-holding-usd me-1"></i> Bayar Hutang Faktur
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Informasi Dokumen GRN & Pemasok -->
            <div class="col-lg-4">
                <div class="card grn-detail-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-clipboard-list"></i> Informasi Penerimaan</h6>
                        @if($grn->status === 'received')
                            <span class="badge badge-success">Diterima</span>
                        @elseif($grn->status === 'pending')
                            <span class="badge badge-warning text-dark">{{ __('perfume.status_pending') }}</span>
                        @elseif($grn->status === 'rejected')
                            <span class="badge badge-danger">{{ __('perfume.status_rejected') }}</span>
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
                                        <a href="{{ route('purchasing.order.show', ['id' => Crypt::encryptString((string) $grn->purchaseOrder->id)]) }}"><strong>{{ $grn->purchaseOrder->po_no }}</strong></a>
                                    @else
                                        -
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
                                        -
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
                <div class="card grn-detail-card">
                    <div class="card-header">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-receipt"></i> Ringkasan Tagihan & Hutang</h6>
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
                <div class="card grn-detail-card">
                    <div class="card-header">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-boxes"></i> Rincian Barang Yang Diterima di Gudang</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 font-12">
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
                <div class="card grn-detail-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-money-check-alt"></i> Riwayat Pembayaran Hutang Faktur Ini</h6>
                        @if($grn->remaining_debt > 0 && $grn->status === 'received')
                            <button type="button" class="btn btn-outline-success btn-sm py-0" id="btn-open-pay-modal">
                                <i class="fas fa-plus me-1"></i> Bayar Hutang
                            </button>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 font-12">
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
</div>

<!-- Modal Catat Pembayaran Hutang -->
<div class="modal fade" id="modal-pay" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-hand-holding-usd me-1"></i> Catat Pembayaran Hutang Supplier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form id="form-pay-debt">
                @csrf
                <input type="hidden" name="goods_receipt_id" value="{{ $grn->id }}">
                <div class="modal-body">
                    <div class="modal-pay-summary">
                        <div class="row-line">
                            <span class="text-muted">Total Nilai Faktur</span>
                            <strong>Rp {{ number_format((float) $grn->invoice_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="row-line text-success">
                            <span>Sudah Dibayar</span>
                            <strong>Rp {{ number_format((float) $grn->paid_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="row-line total text-danger">
                            <span>Sisa Hutang Saat Ini</span>
                            <span class="font-15">Rp {{ number_format((float) $grn->remaining_debt, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="input-pay-amount">Nominal Pembayaran (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="input-pay-amount" class="form-control text-right font-weight-bold font-16" value="{{ (float) $grn->remaining_debt }}" max="{{ (float) $grn->remaining_debt }}" min="1" step="any" inputmode="decimal" autocomplete="off" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="input-pay-date">Tanggal Pembayaran <span class="text-danger">*</span></label>
                        <div class="input-group date grn-pay-date-picker" id="dtp-pay-date" data-target-input="nearest">
                            <input type="text" name="payment_date" id="input-pay-date" class="form-control datetimepicker-input" data-target="#dtp-pay-date" value="{{ date('Y-m-d') }}" autocomplete="off" required>
                            <div class="input-group-text cursor-pointer" data-target="#dtp-pay-date" data-toggle="datetimepicker"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="select-pay-method">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_method" id="select-pay-method" class="form-control payment-method-select">
                            <option value="transfer">Transfer Bank</option>
                            <option value="cash">Tunai / Kas Kecil</option>
                            <option value="giro">Cek / Bilyet Giro</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="input-pay-reference">No. Bukti Transfer / Slip Pembayaran</label>
                        <input type="text" name="reference_no" id="input-pay-reference" class="form-control" placeholder="Contoh: No. Ref 123456789">
                    </div>

                    <div class="form-group mb-0">
                        <label for="input-pay-notes">Catatan Pembayaran</label>
                        <input type="text" name="notes" id="input-pay-notes" class="form-control" placeholder="Contoh: Pembayaran pelunasan faktur bahan baku">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success" id="btn-submit-pay">
                        <i class="fas fa-save me-1"></i> Simpan Pembayaran
                    </button>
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

    const payDatePickerIcons = {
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

    $('#dtp-pay-date').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true,
        icons: payDatePickerIcons,
        buttons: { showToday: true, showClear: true, showClose: true }
    });

    function sanitizeNumericValue(raw) {
        let cleaned = String(raw || '').replace(/,/g, '.').replace(/[^0-9.]/g, '');
        const firstDot = cleaned.indexOf('.');
        if (firstDot !== -1) {
            cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
        }
        return cleaned;
    }

    $(document).on('keydown', '#input-pay-amount', function(e) {
        if (
            e.ctrlKey || e.metaKey || e.altKey ||
            ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(e.key)
        ) {
            return;
        }
        if (e.key === '.' || e.key === ',') {
            if (String($(this).val() || '').includes('.')) e.preventDefault();
            return;
        }
        if (!/^[0-9]$/.test(e.key)) e.preventDefault();
    });

    $(document).on('input', '#input-pay-amount', function() {
        const raw = String($(this).val() || '');
        const sanitized = sanitizeNumericValue(raw);
        if (raw !== sanitized) $(this).val(sanitized);
    });

    $(document).on('paste', '#input-pay-amount', function(e) {
        const clipboard = (e.originalEvent || e).clipboardData;
        if (!clipboard) return;
        e.preventDefault();
        const el = this;
        const start = el.selectionStart ?? 0;
        const end = el.selectionEnd ?? 0;
        const current = String(el.value || '');
        $(el).val(sanitizeNumericValue(current.slice(0, start) + clipboard.getData('text') + current.slice(end))).trigger('input');
    });

    $(document).on('drop', '#input-pay-amount', function(e) {
        e.preventDefault();
    });

    $(document).on('wheel', '#input-pay-amount', function() {
        $(this).trigger('blur');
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
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.success,
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('Simpan Pembayaran');
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.error || 'Gagal menyimpan pembayaran hutang.',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
});
</script>
@endpush
