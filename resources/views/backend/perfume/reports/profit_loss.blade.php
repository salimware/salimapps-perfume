@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_report_profit_loss_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('perfume.reports.export', ['type' => 'profit-loss', 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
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
            <form method="GET" action="{{ route('perfume.reports.profit_loss') }}" class="row g-2 align-items-center font-12">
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
                    <select name="channel" class="form-control form-control-sm">
                        <option value="all" {{ $channel === 'all' ? 'selected' : '' }}>Semua Kanal Penjualan</option>
                        <option value="retail" {{ $channel === 'retail' ? 'selected' : '' }}>Hanya Kasir POS Retail</option>
                        <option value="wholesale" {{ $channel === 'wholesale' ? 'selected' : '' }}>Hanya Grosir B2B</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-filter me-1"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4 Main Financial Metrics -->
    <div class="row row-card-no-pd mb-3 shadow-sm rounded bg-white">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-primary">
                                <i class="fas fa-cash-register"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Penjualan Bersih (Omset)</p>
                                <h4 class="card-title font-weight-bold text-primary">Rp {{ number_format($summary['net_sales'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">{{ $summary['total_orders'] }} Transaksi Berhasil</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-danger">
                                <i class="fas fa-calculator"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Total HPP Bahan (COGS)</p>
                                <h4 class="card-title font-weight-bold text-danger">Rp {{ number_format($summary['total_cogs'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Bibit + Pelarut + Botol</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-success">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Laba Kotor (Gross Profit)</p>
                                <h4 class="card-title font-weight-bold text-success">Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Keuntungan Sebelum Beban Ops</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-warning">
                                <i class="fas fa-percentage"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0">Margin Keuntungan</p>
                                <h4 class="card-title font-weight-bold text-warning">{{ $summary['gross_margin_pct'] }}%</h4>
                                <span class="font-10 text-muted">Rata-rata Margin Bersih</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analisis Kanal Penjualan & Metode Pembayaran -->
    <div class="row mb-3">
        <!-- Performa Kanal: Retail vs Grosir -->
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-store me-1"></i> Performa Berdasarkan Kanal Penjualan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0 font-12">
                            <thead class="bg-light">
                                <tr>
                                    <th>Kanal</th>
                                    <th class="text-center">Order</th>
                                    <th class="text-right">Penjualan</th>
                                    <th class="text-right">HPP</th>
                                    <th class="text-right">Laba Kotor</th>
                                    <th class="text-center">Margin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($channels as $c)
                                    <tr>
                                        <td><strong>{{ $c['label'] }}</strong></td>
                                        <td class="text-center">{{ $c['count'] }}</td>
                                        <td class="text-right font-weight-bold">Rp {{ number_format($c['net_sales'], 0, ',', '.') }}</td>
                                        <td class="text-right text-muted">Rp {{ number_format($c['cogs'], 0, ',', '.') }}</td>
                                        <td class="text-right text-success font-weight-bold">Rp {{ number_format($c['gross_profit'], 0, ',', '.') }}</td>
                                        <td class="text-center"><span class="badge badge-success font-11">{{ $c['margin_pct'] }}%</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekap Metode Pembayaran -->
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-wallet me-1"></i> Realisasi Kas Berdasarkan Metode Bayar</h6>
                </div>
                <div class="card-body font-12">
                    <div class="row g-2">
                        @forelse($paymentMethods as $method => $amount)
                            <div class="col-6">
                                <div class="p-2 border rounded bg-light">
                                    <span class="text-muted text-uppercase font-10">{{ $method }}</span>
                                    <h5 class="font-weight-bold mb-0 text-dark">Rp {{ number_format((float) $amount, 0, ',', '.') }}</h5>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted py-3">Belum ada realisasi pembayaran pada periode ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trend Penjualan & Laba Harian -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-calendar-alt me-1"></i> Rekap Penjualan & Laba Harian</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-center">Jml Transaksi</th>
                            <th class="text-right">Penjualan Bersih</th>
                            <th class="text-right">HPP Bahan Baku</th>
                            <th class="text-right">Laba Kotor</th>
                            <th class="text-center">Margin %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daily as $d)
                            @php
                                $dMargin = $d['net_sales'] > 0 ? round(($d['gross_profit'] / $d['net_sales']) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td><strong>{{ \Carbon\Carbon::parse($d['date'])->translatedFormat('d F Y') }}</strong></td>
                                <td class="text-center">{{ $d['orders_count'] }}</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($d['net_sales'], 0, ',', '.') }}</td>
                                <td class="text-right text-muted">Rp {{ number_format($d['cogs'], 0, ',', '.') }}</td>
                                <td class="text-right text-success font-weight-bold">Rp {{ number_format($d['gross_profit'], 0, ',', '.') }}</td>
                                <td class="text-center"><span class="badge badge-light font-11">{{ $dMargin }}%</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Tidak ada transaksi pada periode yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
