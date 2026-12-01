@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_report_best_sellers_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('perfume.reports.export', ['type' => 'best-sellers', 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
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
            <form method="GET" action="{{ route('perfume.reports.best_sellers') }}" class="row g-2 align-items-center font-12">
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
                    <select name="limit" class="form-control form-control-sm">
                        <option value="10" {{ $limit == 10 ? 'selected' : '' }}>Top 10 Aroma</option>
                        <option value="15" {{ $limit == 15 ? 'selected' : '' }}>Top 15 Aroma</option>
                        <option value="25" {{ $limit == 25 ? 'selected' : '' }}>Top 25 Aroma</option>
                        <option value="50" {{ $limit == 50 ? 'selected' : '' }}>Top 50 Aroma</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-filter me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Distribusi Keluarga Aroma (Olfactory Families) -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-chart-pie me-1"></i> Distribusi Preferensi Keluarga Aroma Pelanggan</h6>
        </div>
        <div class="card-body font-12">
            <div class="row g-3">
                @forelse($olfactoryDistribution as $dist)
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 border rounded bg-light text-center h-100 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge mb-2 font-11 text-white" style="background-color: {{ $dist['badge_color'] }};">
                                    {{ $dist['name'] }}
                                </span>
                                <h3 class="font-weight-bold mb-0 text-dark">{{ $dist['percentage'] }}%</h3>
                            </div>
                            <div class="mt-2 text-muted font-11">
                                Volume: <strong>{{ number_format($dist['total_volume'], 0, ',', '.') }}</strong> ml/pcs
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-3">Belum ada data penjualan aroma pada periode ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tabel Peringkat Aroma & Produk Terlaris -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-trophy text-warning me-1"></i> Peringkat Bibit Parfum & Produk Terlaris (Fast-Moving)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th width="60" class="text-center">Rank</th>
                            <th>Kode</th>
                            <th>Nama Aroma / Produk</th>
                            <th>Brand Produsen Bibit</th>
                            <th>Keluarga Aroma</th>
                            <th class="text-center">Total Volume Terjual</th>
                            <th class="text-right">Total Nilai Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rankings as $idx => $r)
                            <tr>
                                <td class="text-center align-middle font-weight-bold">
                                    @if($idx === 0)
                                        <span class="badge badge-warning text-dark font-12"><i class="fas fa-crown me-1"></i> #1</span>
                                    @elseif($idx === 1)
                                        <span class="badge badge-light border text-dark font-12">#2</span>
                                    @elseif($idx === 2)
                                        <span class="badge badge-light border text-dark font-12">#3</span>
                                    @else
                                        <span class="text-muted font-12">#{{ $idx + 1 }}</span>
                                    @endif
                                </td>
                                <td class="align-middle"><code>{{ $r['product_code'] }}</code></td>
                                <td class="align-middle font-weight-bold font-13 text-dark">{{ $r['product_name'] }}</td>
                                <td class="align-middle"><span class="badge badge-light border">{{ $r['brand_name'] }}</span></td>
                                <td class="align-middle"><span class="badge badge-light text-muted">{{ $r['profile_name'] }}</span></td>
                                <td class="text-center align-middle font-weight-bold text-primary font-14">
                                    {{ number_format($r['total_qty'], 0, ',', '.') }} <span class="font-11 text-muted">{{ $r['unit_symbol'] }}</span>
                                </td>
                                <td class="text-right align-middle font-weight-bold font-13 text-success">
                                    Rp {{ number_format($r['total_revenue'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat penjualan produk pada rentang tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
