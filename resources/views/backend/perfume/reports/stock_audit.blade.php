@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_report_stock_audit_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('perfume.reports.export', ['type' => 'stock-audit', 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
                <i class="fas fa-file-excel me-1"></i> Ekspor CSV
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm font-weight-bold">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('perfume.reports.stock_audit') }}" class="row g-2 align-items-center font-12">
                <div class="col-auto">
                    <label class="font-weight-bold mb-0">Periode:</label>
                </div>
                <div class="col-auto">
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="col-auto">
                    <span>s/d</span>
                </div>
                <div class="col-auto">
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                <div class="col-auto">
                    <select name="product_id" class="form-control form-control-sm" style="max-width: 250px;">
                        <option value="">-- Semua Produk & Bahan --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ $productId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ $p->product_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Widgets -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card card-stats card-round shadow-sm border-left border-success">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Total Stok Masuk (In)</p>
                        <h4 class="card-title font-weight-bold text-success">+ {{ number_format($summary['total_qty_in'], 0, ',', '.') }}</h4>
                        <span class="font-10 text-muted">Pengadaan GRN & Penyesuaian</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round shadow-sm border-left border-danger">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Total Stok Keluar (Out)</p>
                        <h4 class="card-title font-weight-bold text-danger">- {{ number_format($summary['total_qty_out'], 0, ',', '.') }}</h4>
                        <span class="font-10 text-muted">Penjualan Retail & Grosir B2B</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round shadow-sm border-left border-primary">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Net Perubahan Fisik Stok</p>
                        <h4 class="card-title font-weight-bold {{ $summary['net_change'] >= 0 ? 'text-primary' : 'text-danger' }}">
                            {{ $summary['net_change'] >= 0 ? '+' : '' }}{{ number_format($summary['net_change'], 0, ',', '.') }}
                        </h4>
                        <span class="font-10 text-muted">Selisih Mutasi Periode Ini</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Berdasarkan Tipe Mutasi -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-layer-group me-1"></i> Rekap Mutasi Berdasarkan Tipe Aktivitas</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>Tipe Aktivitas Mutasi</th>
                            <th class="text-center">Kuantitas Masuk</th>
                            <th class="text-center">Kuantitas Keluar</th>
                            <th class="text-center">Perubahan Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($byType as $type => $t)
                            <tr>
                                <td><strong>{{ $t['label'] }}</strong></td>
                                <td class="text-center text-success font-weight-bold">{{ $t['qty_in'] > 0 ? '+' . number_format($t['qty_in'], 0, ',', '.') : '-' }}</td>
                                <td class="text-center text-danger font-weight-bold">{{ $t['qty_out'] > 0 ? '-' . number_format($t['qty_out'], 0, ',', '.') : '-' }}</td>
                                <td class="text-center font-weight-bold {{ $t['net'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                    {{ $t['net'] > 0 ? '+' : '' }}{{ number_format($t['net'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Log Audit Kartu Stok -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-clipboard-list me-1"></i> Log Mutasi Kartu Stok Terakhir</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th width="40">#</th>
                            <th>Waktu</th>
                            <th>Produk / Bahan</th>
                            <th>Tipe Transaksi</th>
                            <th class="text-right">Qty Masuk</th>
                            <th class="text-right">Qty Keluar</th>
                            <th class="text-right">Saldo Akhir</th>
                            <th>Catatan Mutasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $rec)
                            <tr>
                                <td>{{ $rec->id }}</td>
                                <td>{{ $rec->created_at ? $rec->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <strong>{{ $rec->product?->name }}</strong>
                                    <div class="font-11 text-muted">{{ $rec->product?->product_code }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-light text-uppercase font-10">{{ $rec->reference_type }}</span>
                                </td>
                                <td class="text-right text-success font-weight-bold">
                                    {{ (float) $rec->qty_in > 0 ? '+' . number_format((float) $rec->qty_in, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-right text-danger font-weight-bold">
                                    {{ (float) $rec->qty_out > 0 ? '-' . number_format((float) $rec->qty_out, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-right font-weight-bold text-dark">
                                    {{ number_format((float) $rec->balance_after, 0, ',', '.') }} {{ $rec->product?->baseUnit?->symbol ?? 'pcs' }}
                                </td>
                                <td>{{ $rec->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada mutasi stok pada rentang tanggal dan produk yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
