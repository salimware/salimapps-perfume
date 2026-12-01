@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_payables_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('purchasing.receipts') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                <i class="fas fa-dolly-flatbed me-1"></i> Data Faktur GRN
            </a>
            <a href="{{ route('purchasing.suppliers') }}" class="btn btn-primary btn-sm font-weight-bold">
                <i class="fas fa-truck-loading me-1"></i> Data Pemasok
            </a>
        </div>
    </div>

    <!-- 4 Aging Standard Brackets + Total -->
    <div class="row mb-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-stats card-round shadow-sm border-left border-primary">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Belum Jatuh Tempo (Lancar)</p>
                        <h4 class="card-title font-weight-bold text-primary">Rp {{ number_format($summary['current'], 0, ',', '.') }}</h4>
                        <span class="font-11 text-muted">Termin berjalan sesuai tempo</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-stats card-round shadow-sm border-left border-warning">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Menunggak 1 - 30 Hari</p>
                        <h4 class="card-title font-weight-bold text-warning">Rp {{ number_format($summary['bracket_1_30'], 0, ',', '.') }}</h4>
                        <span class="font-11 text-muted">Perlu diprioritaskan</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-stats card-round shadow-sm border-left border-danger">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Menunggak 31 - 60 Hari</p>
                        <h4 class="card-title font-weight-bold text-danger">Rp {{ number_format($summary['bracket_31_60'], 0, ',', '.') }}</h4>
                        <span class="font-11 text-muted">Keterlambatan sedang</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-stats card-round shadow-sm border-left border-dark">
                <div class="card-body">
                    <div class="numbers">
                        <p class="card-category font-12 mb-0 text-muted">Menunggak > 60 Hari</p>
                        <h4 class="card-title font-weight-bold text-dark">Rp {{ number_format($summary['bracket_over_60'], 0, ',', '.') }}</h4>
                        <span class="font-11 text-danger font-weight-bold">Segera lunasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Payables Banner -->
    <div class="card shadow-sm mb-3 bg-primary text-white">
        <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1"><i class="fas fa-file-invoice-dollar me-2"></i> TOTAL HUTANG DAGANG BERJALAN</h5>
                <p class="font-12 mb-0 text-white-50">Akumulasi seluruh kewajiban belum lunas atas penerimaan bahan baku parfum, pelarut, dan botol ke supplier.</p>
            </div>
            <div class="text-right">
                <h2 class="font-weight-bold mb-0">Rp {{ number_format($summary['total_payable'], 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

    <!-- Tabel Aging Hutang Berdasarkan Pemasok -->
    <div class="card shadow-sm">
        <div class="card-header py-2 bg-light">
            <h5 class="card-title font-weight-bold mb-0">Laporan Umur Hutang (Aging Payables by Supplier)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100 font-12" id="table-payables">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemasok (Supplier)</th>
                            <th>No. Rekening Pembayaran</th>
                            <th class="text-right">Lancar (Current)</th>
                            <th class="text-right">1 - 30 Hari</th>
                            <th class="text-right">31 - 60 Hari</th>
                            <th class="text-right">> 60 Hari</th>
                            <th class="text-right font-weight-bold">Total Hutang</th>
                            <th class="text-center" width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $sup)
                            <tr>
                                <td><code>{{ $sup['supplier_code'] }}</code></td>
                                <td>
                                    <strong><a href="{{ route('purchasing.payable.supplier', ['supplierId' => $sup['supplier_id']]) }}">{{ $sup['supplier_name'] }}</a></strong>
                                    <div class="font-11 text-muted">Termin: {{ $sup['payment_terms_days'] > 0 ? "{$sup['payment_terms_days']} Hari" : 'COD' }} | Telp: {{ $sup['phone'] ?: '-' }}</div>
                                </td>
                                <td>{{ $sup['bank_info'] ?: '-' }}</td>
                                <td class="text-right">{{ $sup['current'] > 0 ? 'Rp ' . number_format($sup['current'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right text-warning font-weight-bold">{{ $sup['bracket_1_30'] > 0 ? 'Rp ' . number_format($sup['bracket_1_30'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right text-danger font-weight-bold">{{ $sup['bracket_31_60'] > 0 ? 'Rp ' . number_format($sup['bracket_31_60'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right text-dark font-weight-bold">{{ $sup['bracket_over_60'] > 0 ? 'Rp ' . number_format($sup['bracket_over_60'], 0, ',', '.') : '-' }}</td>
                                <td class="text-right font-weight-bold text-primary font-14">
                                    Rp {{ number_format($sup['total_payable'], 0, ',', '.') }}
                                    <div class="font-10 text-muted">({{ $sup['receipts_count'] }} Faktur)</div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('purchasing.payable.supplier', ['supplierId' => $sup['supplier_id']]) }}" class="btn btn-outline-primary btn-sm py-1 font-11 font-weight-bold">
                                        <i class="fas fa-book me-1"></i> Rincian
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">Tidak ada tagihan atau hutang supplier yang sedang berjalan. Semua faktur telah lunas!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table-payables').DataTable({
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari supplier...",
            emptyTable: "Tidak ada data hutang dagang.",
            paginate: { first: "«", previous: "‹", next: "›", last: "»" }
        }
    });
});
</script>
@endpush
