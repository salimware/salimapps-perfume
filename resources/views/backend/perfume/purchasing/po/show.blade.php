@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .po-detail-page { padding-top: 14px; padding-bottom: 24px; }
    .po-detail-page .page-heading .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, .05); }
    .po-detail-page .page-heading .card-body { padding: 12px 16px; }
    .po-detail-page .breadcrumb { margin-bottom: 0; padding: 0; background: transparent; font-size: 13px; }
    .po-detail-page .breadcrumb-item a { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; }
    .po-detail-page .breadcrumb-item a:hover { color: #2563eb; }
    .po-detail-page .breadcrumb-item.active { color: #1e293b; font-weight: 600; }
    .po-detail-page .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #cbd5e1; }
    .po-hero {
        position: relative; overflow: hidden; padding: 18px 20px;
        border: 1px solid #e2e8f0; border-radius: 12px;
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }
    .po-hero::after { position: absolute; right: -40px; top: -50px; width: 180px; height: 180px; border-radius: 50%; background: #6366f1; content: ""; opacity: .05; }
    .po-hero .hero-eyebrow { margin-bottom: 2px; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .po-hero .hero-title { margin: 0; color: #0f172a; font-size: 22px; font-weight: 800; line-height: 1.2; }
    .po-hero .hero-meta { display: flex; flex-wrap: wrap; gap: 6px 18px; margin-top: 8px; color: #64748b; font-size: 12.5px; }
    .po-hero .hero-meta span { display: inline-flex; align-items: center; gap: 6px; }
    .po-hero .hero-status { position: relative; z-index: 1; }
    .po-hero .hero-status .badge { padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .po-hero .hero-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
    .po-hero .hero-actions .btn {
        display: inline-flex; align-items: center; gap: 6px; min-height: 38px;
        padding: 9px 16px; border-radius: 8px; font-size: 13.5px;
        font-weight: 600; line-height: 1.2; white-space: nowrap;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .1);
    }
    .po-hero .hero-actions .btn:hover {
        transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .16);
    }
    .po-detail-card { overflow: hidden; margin-bottom: 16px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 3px 10px rgba(15, 23, 42, .06); }
    .po-detail-card .card-header { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .po-detail-card .card-header h6 { margin: 0; color: #1e293b; font-size: 13px; font-weight: 700; }
    .po-detail-card .card-header h6 i { width: 20px; color: #6366f1; text-align: center; }
    .po-detail-card .table { margin-bottom: 0; font-size: 13px; }
    .po-detail-card .table thead th { padding: 10px 10px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 11px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .po-detail-card .table tbody td { padding: 10px; border-color: #eef2f6; vertical-align: middle; }
    .po-detail-card .table tbody tr:hover { background: #f8fafc; }
    .po-detail-card .badge { padding: 5px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
    .po-detail-card .summary-row { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 13px; }
    .po-detail-card .grand-total { color: #4f46e5; font-size: 17px; font-weight: 800; }
    .po-detail-page .btn { border-radius: 7px; }
    @media (max-width: 767.98px) {
        .po-hero { padding: 15px; }
        .po-hero .hero-title { font-size: 18px; }
        .po-hero .hero-actions { width: 100%; margin-top: 10px; }
        .po-hero .hero-actions .btn { flex: 1 1 auto; }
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

    <div class="page-content po-detail-page fade-in-up">
        <div class="po-hero mb-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                <div>
                    <div class="hero-eyebrow">Purchase Order Supplier</div>
                    <h2 class="hero-title">{{ $po->po_no }}</h2>
                    <div class="hero-meta">
                        <span><i class="fas fa-calendar"></i>{{ $po->po_date ? $po->po_date->format('d/m/Y') : '-' }}</span>
                        <span><i class="fas fa-truck"></i>{{ $po->supplier->name }}</span>
                    </div>
                </div>
                <div class="hero-status hero-actions">
                    @if($po->status === 'pending')
                        <span class="badge badge-warning text-dark">{{ __('perfume.status_pending') }}</span>
                    @elseif($po->status === 'submitted')
                        <span class="badge badge-warning text-dark">Diajukan</span>
                    @elseif($po->status === 'partial_received')
                        <span class="badge badge-info">Sebagian Diterima</span>
                    @elseif($po->status === 'received')
                        <span class="badge badge-success">Selesai Diterima</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                    <a href="{{ route('purchasing.orders') }}" class="btn btn-light border">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    @if(in_array($po->status, ['submitted', 'pending'], true))
                        <a href="{{ route('purchasing.order.edit', ['id' => $publicId]) }}" class="btn btn-outline-warning btn-sm font-weight-bold">
                            <i class="fas fa-pen me-1"></i> Edit PO
                        </a>
                    @endif
                    <a href="{{ route('purchasing.order.print', ['id' => $publicId]) }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-print me-1"></i> Cetak PO A4
                    </a>
                    @if(in_array($po->status, ['submitted', 'partial_received'], true))
                        <a href="{{ route('purchasing.receipt.add', ['purchaseOrderId' => $po->id]) }}" class="btn btn-success btn-sm font-weight-bold">
                            <i class="fas fa-boxes me-1"></i> Terima Barang
                        </a>
                    @endif
                </div>
            </div>
        </div>

    <div class="row">
        <!-- Informasi Pemasok & Header PO -->
        <div class="col-lg-4">
            <div class="card po-detail-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark">Informasi Purchase Order</h6>
                    @if($po->status === 'pending')
                        <span class="badge badge-warning text-dark">{{ __('perfume.status_pending') }}</span>
                    @elseif($po->status === 'submitted')
                        <span class="badge badge-warning text-dark">Diajukan</span>
                    @elseif($po->status === 'partial_received')
                        <span class="badge badge-info">Sebagian Diterima</span>
                    @elseif($po->status === 'received')
                        <span class="badge badge-success">Selesai Diterima</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                </div>
                <div class="card-body font-12">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" width="40%">No. PO:</td>
                            <td><strong>{{ $po->po_no }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal PO:</td>
                            <td>{{ $po->po_date ? $po->po_date->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Est. Pengiriman:</td>
                            <td>{{ $po->expected_delivery_date ? $po->expected_delivery_date->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted">Pemasok:</td>
                            <td><strong>{{ $po->supplier->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kategori:</td>
                            <td><span class="badge badge-light text-uppercase font-10">{{ $po->supplier->category }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kontak PIC:</td>
                            <td>{{ $po->supplier->contact_person ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Telepon:</td>
                            <td>{{ $po->supplier->phone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat:</td>
                            <td>{{ $po->supplier->address ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Termin Tempo:</td>
                            <td>{{ $po->supplier->payment_terms_days > 0 ? "{$po->supplier->payment_terms_days} Hari" : 'COD / Tunai' }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted">Dibuat Oleh:</td>
                            <td>{{ $po->creator?->user_name ?? 'Admin' }}</td>
                        </tr>
                    </table>
                    @if($po->notes)
                        <div class="mt-2 pt-2 border-top">
                            <span class="text-muted font-11">Catatan PO:</span>
                            <div class="p-2 bg-light rounded text-dark font-11 mt-1">{{ $po->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Finansial PO -->
            <div class="card po-detail-card">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark">Ringkasan Nilai PO</h6>
                </div>
                <div class="card-body font-12">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal Barang:</span>
                        <span>Rp {{ number_format((float) $po->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if((float) $po->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Diskon:</span>
                            <span class="text-success">- Rp {{ number_format((float) $po->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if((float) $po->tax_amount > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Pajak / PPN:</span>
                            <span>+ Rp {{ number_format((float) $po->tax_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if((float) $po->shipping_cost > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Ongkos Kirim:</span>
                            <span>+ Rp {{ number_format((float) $po->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between border-top pt-2 font-weight-bold font-14">
                        <span>Grand Total PO:</span>
                        <span class="text-primary font-16">Rp {{ number_format((float) $po->grand_total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rincian Item Barang & Riwayat GRN Masuk -->
        <div class="col-lg-8">
            <!-- Tabel Item PO -->
            <div class="card po-detail-card">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-boxes me-1"></i> Rincian Produk Pesanan Pembelian</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode</th>
                                    <th>Nama Produk / Bahan</th>
                                    <th class="text-center">Qty Dipesan</th>
                                    <th class="text-center">Qty Diterima</th>
                                    <th class="text-right">Harga Satuan</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($po->items as $idx => $it)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><code>{{ $it->product?->product_code }}</code></td>
                                        <td><strong>{{ $it->product?->name }}</strong></td>
                                        <td class="text-center font-weight-bold">
                                            {{ number_format((float) $it->quantity, 0, ',', '.') }} {{ $it->unit?->symbol ?? 'pcs' }}
                                        </td>
                                        <td class="text-center">
                                            @if((float) $it->received_quantity >= (float) $it->quantity)
                                                <span class="badge badge-success font-11">
                                                    {{ number_format((float) $it->received_quantity, 0, ',', '.') }} (Lengkap)
                                                </span>
                                            @elseif((float) $it->received_quantity > 0)
                                                <span class="badge badge-warning text-dark font-11">
                                                    {{ number_format((float) $it->received_quantity, 0, ',', '.') }} / {{ number_format((float) $it->quantity, 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="badge badge-light text-muted font-11">0 (Belum)</span>
                                            @endif
                                        </td>
                                        <td class="text-right">Rp {{ number_format((float) $it->unit_cost, 0, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold">Rp {{ number_format((float) $it->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Riwayat Penerimaan Barang Fisik (GRN) -->
            <div class="card po-detail-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-dolly-flatbed me-1"></i> Riwayat Penerimaan Fisik (Goods Receipt Notes)</h6>
                    @if(in_array($po->status, ['submitted', 'partial_received'], true))
                        <a href="{{ route('purchasing.receipt.add', ['purchaseOrderId' => $po->id]) }}" class="btn btn-outline-success btn-sm py-0">
                            + Catat Barang Masuk (GRN)
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>No. GRN</th>
                                    <th>Tanggal Terima</th>
                                    <th>No. SJ Supplier</th>
                                    <th class="text-right">Nilai Tagihan</th>
                                    <th class="text-center">Status Bayar</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($po->goodsReceipts as $grn)
                                    <tr>
                                        <td><strong><a href="{{ route('purchasing.receipt.show', ['id' => Crypt::encryptString((string) $grn->id)]) }}">{{ $grn->grn_no }}</a></strong></td>
                                        <td>{{ $grn->receipt_date ? $grn->receipt_date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $grn->supplier_delivery_note ?: '-' }}</td>
                                        <td class="text-right font-weight-bold">Rp {{ number_format((float) $grn->invoice_amount, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @if($grn->payment_status === 'paid')
                                                <span class="badge badge-success font-10">Lunas</span>
                                            @elseif($grn->payment_status === 'partial')
                                                <span class="badge badge-warning text-dark font-10">Sebagian</span>
                                            @else
                                                <span class="badge badge-danger font-10">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('purchasing.receipt.show', ['id' => Crypt::encryptString((string) $grn->id)]) }}" class="btn btn-outline-info btn-sm py-0 px-2" title="Lihat"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('purchasing.receipt.print', ['id' => Crypt::encryptString((string) $grn->id)]) }}" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2" title="Cetak"><i class="fas fa-print"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">Belum ada barang yang diterima untuk pesanan pembelian ini.</td>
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
@endsection
