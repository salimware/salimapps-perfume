@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="page-title mb-0">{{ $title }}</h4>
            <p class="text-muted mb-0 font-13">{{ __('perfume.text_receivables_subtitle') }}</p>
        </div>
        <a href="{{ route('wholesale.orders') }}" class="btn btn-primary btn-sm font-weight-bold">
            <i class="fas fa-file-invoice me-1"></i> {{ __('perfume.text_back_to_wholesale_orders') }}
        </a>
    </div>

    <!-- 4 Aging Receivables Summary Cards -->
    <div class="row row-card-no-pd mb-3 shadow-sm rounded bg-white">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="icon-big text-center text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-11 mb-0">{{ __('perfume.text_aging_bracket_current') }}</p>
                                <h4 class="card-title font-weight-bold text-success font-16">
                                    Rp {{ number_format($summary['current'], 0, ',', '.') }}
                                </h4>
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
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-11 mb-0">{{ __('perfume.text_aging_bracket_1_30') }}</p>
                                <h4 class="card-title font-weight-bold text-warning font-16">
                                    Rp {{ number_format($summary['bracket_1_30'], 0, ',', '.') }}
                                </h4>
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
                            <div class="icon-big text-center text-orange" style="color: #ea580c;">
                                <i class="fas fa-hourglass-end"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-11 mb-0">{{ __('perfume.text_aging_bracket_31_60') }}</p>
                                <h4 class="card-title font-weight-bold font-16" style="color: #ea580c;">
                                    Rp {{ number_format($summary['bracket_31_60'], 0, ',', '.') }}
                                </h4>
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
                                <i class="fas fa-ban"></i>
                            </div>
                        </div>
                        <div class="col-8 col-stats">
                            <div class="numbers">
                                <p class="card-category font-11 mb-0">{{ __('perfume.text_aging_bracket_over_60') }}</p>
                                <h4 class="card-title font-weight-bold text-danger font-16">
                                    Rp {{ number_format($summary['bracket_over_60'], 0, ',', '.') }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Rekapitulasi Piutang Reseller -->
    <div class="card shadow-sm">
        <div class="card-header py-2 d-flex justify-content-between align-items-center">
            <h5 class="card-title font-weight-bold mb-0">{{ __('perfume.text_receivables_table_title') }}</h5>
            <div class="font-12 text-muted">
                {{ __('perfume.text_total_receivable_label') }} <strong class="text-primary font-14">Rp {{ number_format($summary['total_receivable'], 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 font-12" id="table-aging-report">
                    <thead class="bg-light">
                        <tr>
                            <th>{{ __('perfume.col_reseller_customer') }}</th>
                            <th>{{ __('perfume.col_contact_wa') }}</th>
                            <th class="text-right">{{ __('perfume.text_credit_limit_short') }}</th>
                            <th class="text-right">{{ __('perfume.col_total') }}</th>
                            <th class="text-right text-success">{{ __('perfume.col_current_short') }}</th>
                            <th class="text-right text-warning">{{ __('perfume.col_days_30') }}</th>
                            <th class="text-right" style="color: #ea580c;">{{ __('perfume.col_days_31_60') }}</th>
                            <th class="text-right text-danger">{{ __('perfume.col_over_60') }}</th>
                            <th class="text-center" width="120">{{ __('perfume.text_action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $c)
                            <tr>
                                <td>
                                    <strong><a href="{{ route('wholesale.receivable.customer', ['customerId' => $c['customer_id']]) }}">{{ $c['customer_name'] }}</a></strong>
                                    <div class="font-10 text-muted">{{ __('perfume.text_active_invoices', ['count' => $c['invoices_count']]) }}</div>
                                </td>
                                <td>
                                    @if($c['phone'])
                                        <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $c['phone']) }}" target="_blank" class="text-success">
                                            <i class="fab fa-whatsapp me-1"></i> {{ $c['phone'] }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-right">{{ $c['credit_limit'] > 0 ? 'Rp ' . number_format($c['credit_limit'], 0, ',', '.') : __('perfume.text_no_limit') }}</td>
                                <td class="text-right font-weight-bold font-13 text-primary">Rp {{ number_format($c['total_receivable'], 0, ',', '.') }}</td>
                                <td class="text-right text-success font-weight-bold">Rp {{ number_format($c['current'], 0, ',', '.') }}</td>
                                <td class="text-right text-warning font-weight-bold">Rp {{ number_format($c['bracket_1_30'], 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold" style="color: #ea580c;">Rp {{ number_format($c['bracket_31_60'], 0, ',', '.') }}</td>
                                <td class="text-right text-danger font-weight-bold">Rp {{ number_format($c['bracket_over_60'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('wholesale.receivable.customer', ['customerId' => $c['customer_id']]) }}" class="btn btn-outline-primary btn-sm py-0 px-2" title="{{ __('perfume.text_open_receivable_card') }}">
                                        <i class="fas fa-book-open me-1"></i> {{ __('perfume.text_card_short') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">{{ __('perfume.text_no_receivables') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
