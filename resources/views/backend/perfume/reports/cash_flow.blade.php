@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_report_cash_flow_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('perfume.reports.export', ['type' => 'cash-flow', 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success btn-sm font-weight-bold">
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
            <form method="GET" action="{{ route('perfume.reports.cash_flow') }}" class="row g-2 align-items-center font-12">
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
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-filter me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3 Cash Flow Summary Cards -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card card-stats card-round shadow-sm border-left border-success">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-success">
                                <i class="fas fa-arrow-circle-down"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0 text-muted">Total Kas Masuk (Inflow)</p>
                                <h4 class="card-title font-weight-bold text-success">Rp {{ number_format($data['total_inflow'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Kasir POS + Pelunasan Piutang</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round shadow-sm border-left border-danger">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-danger">
                                <i class="fas fa-arrow-circle-up"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0 text-muted">Total Kas Keluar (Outflow)</p>
                                <h4 class="card-title font-weight-bold text-danger">Rp {{ number_format($data['total_outflow'], 0, ',', '.') }}</h4>
                                <span class="font-10 text-muted">Pembayaran Hutang Supplier</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats card-round shadow-sm border-left border-primary">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-primary">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-12 mb-0 text-muted">Net Arus Kas Operasional</p>
                                <h4 class="card-title font-weight-bold {{ $data['net_cash_flow'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                    Rp {{ number_format($data['net_cash_flow'], 0, ',', '.') }}
                                </h4>
                                <span class="font-10 text-muted">Surplus / Defisit Kas</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rincian Sumber Arus Kas Masuk & Keluar -->
    <div class="row mb-3">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-sign-in-alt text-success me-1"></i> Rincian Sumber Kas Masuk</h6>
                </div>
                <div class="card-body font-12">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Penerimaan Kasir POS Retail (Tunai, QRIS, Transfer):</td>
                            <td class="text-right font-weight-bold font-13">Rp {{ number_format($data['inflow_breakdown']['pos_retail'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Penerimaan Pembayaran Piutang Grosir B2B:</td>
                            <td class="text-right font-weight-bold font-13">Rp {{ number_format($data['inflow_breakdown']['wholesale_receivables'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="font-weight-bold">TOTAL ARUS KAS MASUK:</td>
                            <td class="text-right font-weight-bold font-14 text-success">Rp {{ number_format($data['total_inflow'], 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 bg-light">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-sign-out-alt text-danger me-1"></i> Rincian Pengeluaran Kas</h6>
                </div>
                <div class="card-body font-12">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Pelunasan Hutang Dagang Pemasok / Supplier:</td>
                            <td class="text-right font-weight-bold font-13">Rp {{ number_format($data['outflow_breakdown']['supplier_payables'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="font-weight-bold">TOTAL ARUS KAS KELUAR:</td>
                            <td class="text-right font-weight-bold font-14 text-danger">Rp {{ number_format($data['total_outflow'], 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Pergerakan Kas Harian -->
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2 bg-light">
            <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-calendar-check me-1"></i> Pergerakan Kas Harian (Daily Cash Movement)</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 font-12">
                    <thead class="bg-light">
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-right">Arus Kas Masuk</th>
                            <th class="text-right">Arus Kas Keluar</th>
                            <th class="text-right">Net Perubahan Kas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['daily'] as $day)
                            <tr>
                                <td><strong>{{ \Carbon\Carbon::parse($day['date'])->translatedFormat('d F Y') }}</strong></td>
                                <td class="text-right text-success font-weight-bold">Rp {{ number_format($day['inflow'], 0, ',', '.') }}</td>
                                <td class="text-right text-danger font-weight-bold">Rp {{ number_format($day['outflow'], 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold {{ $day['net'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                    Rp {{ number_format($day['net'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada mutasi arus kas tercatat pada rentang tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
