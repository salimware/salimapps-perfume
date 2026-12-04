@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .receivables-page {
        padding-top: 14px;
        padding-bottom: 24px;
    }
    .receivables-metrics {
        margin-left: -6px;
        margin-right: -6px;
    }
    .receivables-metrics > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
        margin-bottom: 12px;
    }
    .receivable-metric-card {
        position: relative;
        height: 100%;
        min-height: 108px;
        margin: 0;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .receivable-metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(15, 23, 42, .1);
    }
    .receivable-metric-card::after {
        position: absolute;
        right: -24px;
        bottom: -34px;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: currentColor;
        content: "";
        opacity: .045;
    }
    .receivable-metric-card .card-body {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        min-height: 108px;
        padding: 17px 16px;
    }
    .receivable-metric-card .metric-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        margin-right: 13px;
        border-radius: 12px;
        font-size: 20px;
    }
    .receivable-metric-card .metric-icon.success {
        background: #ecfdf5;
        color: #059669;
    }
    .receivable-metric-card .metric-icon.warning {
        background: #fffbeb;
        color: #d97706;
    }
    .receivable-metric-card .metric-icon.orange {
        background: #fff7ed;
        color: #ea580c;
    }
    .receivable-metric-card .metric-icon.danger {
        background: #fef2f2;
        color: #dc2626;
    }
    .receivable-metric-card .metric-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .02em;
        line-height: 1.25;
        text-transform: uppercase;
    }
    .receivable-metric-card .metric-value {
        margin: 0;
        color: #0f172a;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.15;
        white-space: nowrap;
    }
    .receivable-metric-card .metric-note {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.2;
    }
    @media (max-width: 575.98px) {
        .receivable-metric-card .card-body {
            min-height: 96px;
            padding: 14px 12px;
        }
        .receivable-metric-card .metric-icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
            margin-right: 10px;
            font-size: 17px;
        }
        .receivable-metric-card .metric-value {
            font-size: 15px;
        }
    }
    .receivables-toolbar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
    }
    .receivables-toolbar-title {
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .02em;
        text-transform: uppercase;
    }
    .receivables-search .input-group-text {
        background-color: #fff;
        border-color: #cbd5e1;
        border-right: 0;
        border-radius: 6px 0 0 6px;
        color: #64748b;
    }
    .receivables-search .form-control {
        min-height: 38px;
        border-color: #cbd5e1;
        border-left: 0;
        font-size: 13.5px;
    }
    .receivables-search .form-control:focus {
        box-shadow: none;
        border-color: #cbd5e1;
    }
    .receivables-search #button-clear-search {
        border-color: #cbd5e1;
        border-radius: 0 6px 6px 0;
        background-color: #fff;
        color: #64748b;
    }
    .receivables-search #button-clear-search:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }
    .receivables-search .input-group:focus-within {
        border-radius: 6px;
        box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2);
    }
    .receivables-search .input-group:focus-within .input-group-text,
    .receivables-search .input-group:focus-within .form-control,
    .receivables-search .input-group:focus-within .btn {
        border-color: #6366f1;
    }
    #table-aging-report td,
    #table-aging-report th {
        vertical-align: middle;
        white-space: nowrap;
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
                            @php $isLast = $loop->last; @endphp
                            @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                                <li class="breadcrumb-item">
                                    <a href="{{ $breadcrumb['url'] }}">
                                        <i class="fa {{ $loop->first ? 'fa-home' : ($isLast ? 'fa-file-invoice-dollar' : 'fa-folder') }}"></i>
                                        {{ $breadcrumb['name'] }}
                                    </a>
                                </li>
                            @else
                                <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content receivables-page fade-in-up">
        <p class="text-muted font-13 mb-3">{{ __('perfume.text_receivables_subtitle') }}</p>

        <!-- Metric Widgets Summary (Aging) -->
        <div class="row receivables-metrics mb-2">
            <div class="col-sm-6 col-md-3">
                <div class="card receivable-metric-card text-success">
                    <div class="card-body">
                        <div class="metric-icon success"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="metric-label">{{ __('perfume.text_aging_current_title') }}</div>
                            <h4 class="metric-value">Rp {{ number_format($summary['current'], 0, ',', '.') }}</h4>
                            <div class="metric-note">{{ __('perfume.text_aging_current_note') }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card receivable-metric-card text-warning">
                    <div class="card-body">
                        <div class="metric-icon warning"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="metric-label">{{ __('perfume.text_aging_1_30_title') }}</div>
                            <h4 class="metric-value">Rp {{ number_format($summary['bracket_1_30'], 0, ',', '.') }}</h4>
                            <div class="metric-note">{{ __('perfume.text_aging_1_30_note') }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card receivable-metric-card" style="color: #ea580c;">
                    <div class="card-body">
                        <div class="metric-icon orange"><i class="fas fa-hourglass-end"></i></div>
                        <div>
                            <div class="metric-label">{{ __('perfume.text_aging_31_60_title') }}</div>
                            <h4 class="metric-value">Rp {{ number_format($summary['bracket_31_60'], 0, ',', '.') }}</h4>
                            <div class="metric-note">{{ __('perfume.text_aging_31_60_note') }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card receivable-metric-card text-danger">
                    <div class="card-body">
                        <div class="metric-icon danger"><i class="fas fa-ban"></i></div>
                        <div>
                            <div class="metric-label">{{ __('perfume.text_aging_over_60_title') }}</div>
                            <h4 class="metric-value">Rp {{ number_format($summary['bracket_over_60'], 0, ',', '.') }}</h4>
                            <div class="metric-note">{{ __('perfume.text_aging_over_60_note') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Table Card -->
        <div class="card shadow-sm">
            <div class="card-header py-2 d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                <h5 class="card-title font-weight-bold mb-0">{{ __('perfume.text_receivables_table_title') }}</h5>
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    <span class="font-12 text-muted">
                        {{ __('perfume.text_total_receivable_label') }}
                        <strong class="text-primary font-14">Rp {{ number_format($summary['total_receivable'], 0, ',', '.') }}</strong>
                    </span>
                    <a href="{{ route('wholesale.orders') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                        <i class="fas fa-file-invoice me-1"></i> {{ __('perfume.text_back_to_wholesale_orders') }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="receivables-toolbar mb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 8px;">
                        <div class="receivables-toolbar-title">
                            <i class="fas fa-sliders text-primary me-1"></i> {{ __('perfume.text_receivables_filter') }}
                        </div>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="small text-muted"><i class="fas fa-database me-1"></i><span id="search-result-count">{{ count($customers) }}</span> {{ __('perfume.text_receivables_found') }}</span>
                            <button type="button" id="button-reset-filter" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-rotate-left me-1"></i> {{ __('perfume.text_reset_filter') }}
                            </button>
                        </div>
                    </div>
                    <div class="row align-items-end">
                        <div class="col-lg-6 col-md-8 col-sm-12">
                            <label for="input-search" class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_search') }}</label>
                            <div class="receivables-search">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" id="input-search" class="form-control" autocomplete="off" placeholder="{{ __('perfume.text_receivables_search_placeholder') }}">
                                    <button type="button" id="button-clear-search" class="btn btn-outline-secondary" title="{{ __('perfume.text_clear_search') }}"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100 font-12" id="table-aging-report">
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
                                <tr class="receivable-row" data-search="{{ strtolower($c['customer_name'] . ' ' . ($c['phone'] ?? '')) }}">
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
                            <tr id="no-match-row" class="d-none">
                                <td colspan="9" class="text-center text-muted py-4">{{ __('perfume.text_no_receivables') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const $rows = $('#table-aging-report .receivable-row');

    function applyFilter() {
        const term = String($('#input-search').val() || '').toLowerCase().trim();
        let visible = 0;

        $rows.each(function() {
            const text = $(this).data('search') || '';
            const match = term === '' || text.indexOf(term) !== -1;
            $(this).toggleClass('d-none', !match);
            if (match) {
                visible++;
            }
        });

        $('#search-result-count').text(visible);
        $('#no-match-row').toggleClass('d-none', !(visible === 0 && $rows.length > 0));
    }

    $('#input-search').on('input', applyFilter);

    $('#button-clear-search').on('click', function() {
        $('#input-search').val('').trigger('input');
        $('#input-search').trigger('focus');
    });

    $('#button-reset-filter').on('click', function() {
        $('#input-search').val('').trigger('input');
    });
});
</script>
@endpush
