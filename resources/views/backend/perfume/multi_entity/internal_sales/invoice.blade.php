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
    @php($isOutletUser = app(\App\Services\LocationContext::class)->isOutletUser())
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
      <div>
        <a href="{{ route('internal-sales') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> {{ __('perfume.text_back') }}</a>
        <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> {{ __('perfume.text_print') }}</button>
      </div>
      @unless ($isOutletUser)
        @if ($order->status !== \App\Models\SalesOrder::STATUS_VOID)
          <button type="button" id="button-void" class="btn btn-danger"><i class="fa fa-ban"></i> {{ __('perfume.text_void_internal_sale') }}</button>
        @endif
      @endunless
    </div>

    @if ($order->status === \App\Models\SalesOrder::STATUS_VOID)
      <div class="alert alert-danger"><i class="fa fa-ban me-1"></i> Dokumen ini telah dibatalkan. Alasan: {{ $order->void_reason }}</div>
    @endif

    <div class="ibox">
      <div class="ibox-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <h4 class="mb-1">FAKTUR PENJUALAN INTERNAL</h4>
            <div class="text-muted">No. {{ $order->order_no }}</div>
            <div class="text-muted">Tanggal: {{ $order->order_date?->format('d M Y') }}</div>
            <div class="text-muted">Faktur Pajak: {{ $order->tax_invoice_no ?? '-' }}</div>
          </div>
          <div class="col-md-6 text-md-end">
            <div><strong>Dari:</strong> {{ $order->location?->name ?? '-' }}</div>
            <div><strong>Kepada:</strong> {{ $order->buyerLocation?->name ?? $order->customer_name }}</div>
            <div><strong>{{ __('perfume.text_settlement') }}:</strong>
              {{ $order->settlement_status === \App\Models\SalesOrder::SETTLEMENT_PAID ? __('perfume.text_paid_clearing') : __('perfume.text_unpaid_receivable') }}
            </div>
            <div><strong>{{ __('perfume.text_tax_rate') }}:</strong> {{ number_format((float) $order->tax_rate, 2, ',', '.') }}%</div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered">
            <thead><tr>
              <th>Produk</th><th class="text-center">Qty</th><th class="text-end">Harga</th>
              <th class="text-end">Diskon</th><th class="text-end">Subtotal</th>
            </tr></thead>
            <tbody>
              @forelse ($order->items as $item)
                <tr>
                  <td>
                    <div class="font-weight-bold">{{ $item->product_name }}</div>
                    <div class="small text-muted">{{ $item->product_code }}</div>
                  </td>
                  <td class="text-center">{{ rtrim(rtrim(number_format((float) $item->quantity, 4, ',', '.'), '0'), ',') }} {{ $item->unit_symbol }}</td>
                  <td class="text-end">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                  <td class="text-end">Rp {{ number_format((float) $item->discount_amount, 0, ',', '.') }}</td>
                  <td class="text-end">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted">{{ __('perfume.text_no_items') }}</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="row justify-content-end">
          <div class="col-md-5">
            <table class="table table-sm table-borderless">
              <tr><td>Subtotal</td><td class="text-end">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td></tr>
              <tr><td>Diskon</td><td class="text-end">Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</td></tr>
              <tr><td>PPN ({{ number_format((float) $order->tax_rate, 2, ',', '.') }}%)</td><td class="text-end">Rp {{ number_format((float) $order->tax_amount, 0, ',', '.') }}</td></tr>
              <tr><td>Biaya Kirim</td><td class="text-end">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</td></tr>
              <tr class="border-top"><th>Grand Total</th><th class="text-end">Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</th></tr>
            </table>
          </div>
        </div>

        @if ($order->stockTransfer->isNotEmpty())
          <h6 class="mt-4">Dokumen Transfer Stok</h6>
          <div class="table-responsive">
            <table class="table table-sm table-bordered">
              <thead><tr><th>No. Transfer</th><th>Status</th><th class="text-end">Nilai</th></tr></thead>
              <tbody>
                @foreach ($order->stockTransfer as $transfer)
                  <tr>
                    <td>{{ $transfer->transfer_no }}</td>
                    <td>{{ $transfer->status }}</td>
                    <td class="text-end">Rp {{ number_format((float) $transfer->total_value, 0, ',', '.') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif

        @if ($order->notes)
          <div class="mt-3"><strong>Catatan:</strong> {{ $order->notes }}</div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  const token = $('meta[name="csrf-token"]').attr('content');

  $('#button-void').on('click', function () {
    swal({
      title: 'Batalkan Penjualan Internal?',
      text: 'Stok yang sudah berpindah akan dikembalikan melalui mutasi reversal.',
      input: 'text',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      confirmButtonText: 'Ya, Batalkan',
      cancelButtonText: 'Batal',
      inputPlaceholder: 'Tulis alasan pembatalan...'
    }).then(function (result) {
      if (!result.value) return;
      $.post("{{ route('internal-sales.void') }}", {
        _token: token,
        primary_key: "{{ \Illuminate\Support\Facades\Crypt::encryptString((string) $order->id) }}",
        reason: result.value
      }).done(function (res) {
        if (res.success) {
          swal('Berhasil!', res.success, 'success').then(function () { window.location.reload(); });
        } else {
          swal('Gagal', res.error || 'Terjadi kesalahan.', 'error');
        }
      }).fail(function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Gagal membatalkan dokumen.';
        swal('Gagal', msg, 'error');
      });
    });
  });
});
</script>
@endpush
