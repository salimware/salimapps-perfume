@extends('backend.common.main')

@section('title', $subtitle)

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card"><div class="card-body">
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        @foreach ($breadcrumbs as $breadcrumb)
          @if (!empty($breadcrumb['href']) && $breadcrumb['href'] !== '#')
            <li class="breadcrumb-item"><a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a></li>
          @else
            <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
          @endif
        @endforeach
      </ol></nav>
    </div></div>
  </div>

  <div class="page-content fade-in-up">
    @php
      $statusLabels = [
        'draft' => __('perfume.text_stock_transfer_status_draft'),
        'submitted' => __('perfume.text_stock_transfer_status_submitted'),
        'approved' => __('perfume.text_stock_transfer_status_approved'),
        'in_transit' => __('perfume.text_stock_transfer_status_in_transit'),
        'received' => __('perfume.text_stock_transfer_status_received'),
        'cancelled' => __('perfume.text_stock_transfer_status_cancelled'),
      ];
@endphp
    @php
      $locationContext = app(\App\Services\LocationContext::class);
      $accessibleIds = $locationContext->accessibleLocationIds();
      $canActFromSide = $locationContext->isGlobal() || in_array((int) $transfer->from_location_id, $accessibleIds, true);
      $canActToSide = $locationContext->isGlobal() || in_array((int) $transfer->to_location_id, $accessibleIds, true);
      $canSubmit = $transfer->status === 'draft';
      $canApprove = $canActFromSide && in_array($transfer->status, ['draft', 'submitted'], true);
      $canShip = $canActFromSide && in_array($transfer->status, ['draft', 'submitted', 'approved'], true);
      $canReceive = $canActToSide && $transfer->status === 'in_transit';
      $canCancel = !in_array($transfer->status, ['received', 'cancelled'], true);
      $originLabels = [
        'outlet_request' => __('perfume.text_transfer_origin_outlet_request'),
        'internal_sale' => __('perfume.text_transfer_origin_internal_sale'),
        'warehouse' => __('perfume.text_transfer_origin_warehouse'),
        'location' => __('perfume.text_transfer_origin_location'),
      ];
      $originBadges = [
        'outlet_request' => 'badge-info',
        'internal_sale' => 'badge-primary',
        'warehouse' => 'badge-secondary',
        'location' => 'badge-success',
      ];
    @endphp
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
      <a href="{{ route('stock-transfers') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}</a>
      <div>
        @if ($canSubmit)
          <button type="button" class="btn btn-info btn-action" data-action="submit"><i class="fa fa-paper-plane"></i> {{ __('perfume.text_transfer_submit') }}</button>
        @endif
        @if ($canApprove)
          <button type="button" class="btn btn-info btn-action" data-action="approve"><i class="fa fa-check"></i> {{ __('perfume.text_transfer_approve') }}</button>
        @endif
        @if ($canShip)
          <button type="button" class="btn btn-warning btn-action" data-action="ship"><i class="fa fa-truck"></i> {{ __('perfume.text_transfer_ship') }}</button>
        @endif
        @if ($canReceive)
          <button type="button" class="btn btn-success btn-action" data-action="receive"><i class="fa fa-box-open"></i> {{ __('perfume.text_transfer_receive') }}</button>
        @endif
        @if ($canCancel)
          <button type="button" class="btn btn-danger btn-action" data-action="cancel"><i class="fa fa-ban"></i> {{ __('perfume.text_transfer_cancel') }}</button>
        @endif
      </div>
    </div>

    <div class="row">
      <div class="col-lg-8">
        <div class="ibox">
          <div class="ibox-head"><div class="ibox-title">{{ __('perfume.text_stock_transfer_detail_title') }} {{ $transfer->transfer_no }}</div>
            <div class="ibox-tools"><span class="badge badge-primary">{{ $statusLabels[$transfer->status] ?? $transfer->status }}</span></div>
          </div>
          <div class="ibox-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <div><strong>{{ __('perfume.text_stock_transfer_from') }}:</strong> {{ $transfer->fromLocation?->name ?? '-' }}</div>
                <div><strong>{{ __('perfume.text_stock_transfer_to') }}:</strong> {{ $transfer->toLocation?->name ?? '-' }}</div>
                <div><strong>{{ __('perfume.text_date') }}:</strong> {{ $transfer->request_date?->format('d M Y') ?? '-' }}</div>
              </div>
              <div class="col-md-6 text-md-end">
                <div><strong>{{ __('perfume.text_transfer_origin') }}:</strong> <span class="badge {{ $originBadges[$origin] ?? 'badge-secondary' }}">{{ $originLabels[$origin] ?? $origin }}</span></div>
                <div><strong>{{ __('perfume.text_internal_sales_ref') }}:</strong> {{ $transfer->internalSale?->order_no ?? '-' }}</div>
                <div><strong>{{ __('perfume.text_requested_by') }}:</strong> {{ $transfer->requester?->name ?? '-' }}</div>
                <div><strong>{{ __('perfume.text_value') }}:</strong> Rp {{ number_format((float) $transfer->total_value, 0, ',', '.') }}</div>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered">
                <thead><tr>
                  <th>{{ __('perfume.text_product') }}</th><th class="text-center">{{ __('perfume.text_stock_transfer_qty_requested') }}</th><th class="text-center">{{ __('perfume.text_stock_transfer_qty_approved') }}</th>
                  <th class="text-center">{{ __('perfume.text_stock_transfer_qty_shipped') }}</th><th class="text-center">{{ __('perfume.text_stock_transfer_qty_received') }}</th>
                  <th class="text-end">{{ __('perfume.text_transfer_price') }}</th><th class="text-end">{{ __('perfume.text_transfer_subtotal') }}</th>
                </tr></thead>
                <tbody>
                  @forelse ($transfer->items as $item)
                    <tr>
                      <td>
                        <div class="font-weight-bold">{{ $item->product?->name ?? __('perfume.text_product_no', ['id' => $item->product_id]) }}</div>
                        <div class="small text-muted">{{ $item->product?->product_code }}</div>
                      </td>
                      <td class="text-center">{{ rtrim(rtrim(number_format((float) $item->qty_requested, 4, ',', '.'), '0'), ',') }}</td>
                      <td class="text-center">{{ rtrim(rtrim(number_format((float) $item->qty_approved, 4, ',', '.'), '0'), ',') }}</td>
                      <td class="text-center">{{ rtrim(rtrim(number_format((float) $item->qty_shipped, 4, ',', '.'), '0'), ',') }}</td>
                      <td class="text-center">{{ rtrim(rtrim(number_format((float) $item->qty_received, 4, ',', '.'), '0'), ',') }}</td>
                      <td class="text-end">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                      <td class="text-end">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="7" class="text-center text-muted">{{ __('perfume.text_no_items') }}</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            @if ($transfer->notes)
              <div class="mt-3"><strong>{{ __('perfume.text_transfer_notes_label') }}:</strong> {{ $transfer->notes }}</div>
            @endif
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="ibox">
          <div class="ibox-head"><div class="ibox-title">{{ __('perfume.text_stock_transfer_history') }}</div></div>
          <div class="ibox-body">
            <table class="table table-sm table-borderless">
              <tr><td>{{ __('perfume.text_stock_transfer_status_approved') }}</td><td class="text-end">{{ $transfer->approved_date?->format('d M Y') ?? '-' }}</td></tr>
              <tr><td>{{ __('perfume.text_stock_transfer_qty_shipped') }}</td><td class="text-end">{{ $transfer->shipped_date?->format('d M Y') ?? '-' }}</td></tr>
              <tr><td>{{ __('perfume.text_stock_transfer_status_received') }}</td><td class="text-end">{{ $transfer->received_date?->format('d M Y') ?? '-' }}</td></tr>
            </table>
            <p class="small text-muted mb-0">{{ __('perfume.text_stock_transfer_append_only_note') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  const token = $('meta[name="csrf-token"]').attr('content');

  $('.btn-action').on('click', function () {
    const action = $(this).data('action');
    const labels = { submit: '{{ __('perfume.text_transfer_submit') }}', approve: '{{ __('perfume.text_transfer_approve') }}', ship: '{{ __('perfume.text_transfer_ship') }}', receive: '{{ __('perfume.text_transfer_receive') }}', cancel: '{{ __('perfume.text_transfer_cancel') }}' };

    swal({
      title: '{{ __('perfume.text_confirm') }}',
      text: '{{ __('perfume.text_transfer_confirm_prefix') }} ' + (labels[action] || action) + ' ' + '{{ __('perfume.text_transfer_confirm_suffix') }}',
      type: 'warning',
      showCancelButton: true,
      confirmButtonText: '{{ __('perfume.text_yes_proceed') }}',
      cancelButtonText: '{{ __('perfume.text_cancel') }}'
    }).then(function (result) {
      if (!result.value) return;
      $.post("{{ route('stock-transfers.action') }}", {
        _token: token,
        primary_key: "{{ \Illuminate\Support\Facades\Crypt::encryptString((string) $transfer->id) }}",
        action: action
      }).done(function (res) {
        if (res.success) {
          swal('{{ __('perfume.text_success') }}', res.success, 'success').then(function () { window.location.reload(); });
        } else {
          swal('{{ __('perfume.text_failed') }}', res.error || '{{ __('perfume.text_general_error') }}', 'error');
        }
      }).fail(function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : '{{ __('perfume.text_transfer_failed') }}';
        swal('{{ __('perfume.text_failed') }}', msg, 'error');
      });
    });
  });
});
</script>
@endpush
