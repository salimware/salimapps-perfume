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
            <a href="{{ route('purchasing.order.print', ['id' => $po->id]) }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
                <i class="fas fa-print me-1"></i> Cetak PO A4
            </a>
            @if($po->status !== 'received' && $po->status !== 'cancelled')
                <a href="{{ route('purchasing.receipt.add', ['purchaseOrderId' => $po->id]) }}" class="btn btn-success btn-sm font-weight-bold shadow-sm">
                    <i class="fas fa-boxes me-1"></i> Terima Barang (Catat GRN)
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Informasi Pemasok & Header PO -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark">Informasi Purchase Order</h6>
                    @if($po->status === 'submitted')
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
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light">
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
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light">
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
            <div class="card shadow-sm mb-3">
                <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-dolly-flatbed me-1"></i> Riwayat Penerimaan Fisik (Goods Receipt Notes)</h6>
                    @if($po->status !== 'received' && $po->status !== 'cancelled')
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
                                        <td><strong><a href="{{ route('purchasing.receipt.show', ['id' => $grn->id]) }}">{{ $grn->grn_no }}</a></strong></td>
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
                                            <a href="{{ route('purchasing.receipt.show', ['id' => $grn->id]) }}" class="btn btn-outline-info btn-sm py-0 px-2" title="Lihat"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('purchasing.receipt.print', ['id' => $grn->id]) }}" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2" title="Cetak"><i class="fas fa-print"></i></a>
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
@endsection
