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
        'draft' => 'Draft', 'submitted' => 'Diajukan', 'approved' => 'Disetujui',
        'in_transit' => 'Dalam Perjalanan', 'received' => 'Diterima', 'cancelled' => 'Dibatalkan',
      ];
    @endphp
    @php
      $isOutletUser = app(\App\Services\LocationContext::class)->isOutletUser();
      $canSubmit = $transfer->status === 'draft';
      $canApprove = !$isOutletUser && in_array($transfer->status, ['draft', 'submitted'], true);
      $canShip = !$isOutletUser && in_array($transfer->status, ['draft', 'submitted', 'approved'], true);
      $canReceive = $transfer->status === 'in_transit';
      $canCancel = !in_array($transfer->status, ['received', 'cancelled'], true);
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
          <div class="ibox-head"><div class="ibox-title">Detail Transfer {{ $transfer->transfer_no }}</div>
            <div class="ibox-tools"><span class="badge badge-primary">{{ $statusLabels[$transfer->status] ?? $transfer->status }}</span></div>
          </div>
          <div class="ibox-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <div><strong>Dari:</strong> {{ $transfer->fromLocation?->name ?? '-' }}</div>
                <div><strong>Ke:</strong> {{ $transfer->toLocation?->name ?? '-' }}</div>
                <div><strong>Tanggal:</strong> {{ $transfer->request_date?->format('d M Y') ?? '-' }}</div>
              </div>
              <div class="col-md-6 text-md-end">
                <div><strong>Penjualan Internal:</strong> {{ $transfer->internalSale?->order_no ?? '-' }}</div>
                <div><strong>Diminta oleh:</strong> {{ $transfer->requester?->name ?? '-' }}</div>
                <div><strong>Nilai:</strong> Rp {{ number_format((float) $transfer->total_value, 0, ',', '.') }}</div>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered">
                <thead><tr>
                  <th>Produk</th><th class="text-center">Diminta</th><th class="text-center">Disetujui</th>
                  <th class="text-center">Dikirim</th><th class="text-center">Diterima</th>
                  <th class="text-end">Harga</th><th class="text-end">Subtotal</th>
                </tr></thead>
                <tbody>
                  @forelse ($transfer->items as $item)
                    <tr>
                      <td>
                        <div class="font-weight-bold">{{ $item->product?->name ?? 'Produk #' . $item->product_id }}</div>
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
              <div class="mt-3"><strong>Catatan:</strong> {{ $transfer->notes }}</div>
            @endif
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="ibox">
          <div class="ibox-head"><div class="ibox-title">Riwayat Status</div></div>
          <div class="ibox-body">
            <table class="table table-sm table-borderless">
              <tr><td>Disetujui</td><td class="text-end">{{ $transfer->approved_date?->format('d M Y') ?? '-' }}</td></tr>
              <tr><td>Dikirim</td><td class="text-end">{{ $transfer->shipped_date?->format('d M Y') ?? '-' }}</td></tr>
              <tr><td>Diterima</td><td class="text-end">{{ $transfer->received_date?->format('d M Y') ?? '-' }}</td></tr>
            </table>
            <p class="small text-muted mb-0">Mutasi stok dicatat append-only pada kartu stok. Stok outlet tidak dapat menjadi negatif.</p>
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
    const labels = { submit: 'mengajukan', approve: 'menyetujui', ship: 'mengirim', receive: 'menerima', cancel: 'membatalkan' };

    swal({
      title: 'Konfirmasi',
      text: 'Anda yakin ingin ' + (labels[action] || action) + ' transfer ini?',
      type: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Lanjutkan',
      cancelButtonText: 'Batal'
    }).then(function (result) {
      if (!result.value) return;
      $.post("{{ route('stock-transfers.action') }}", {
        _token: token,
        primary_key: "{{ \Illuminate\Support\Facades\Crypt::encryptString((string) $transfer->id) }}",
        action: action
      }).done(function (res) {
        if (res.success) {
          swal('Berhasil!', res.success, 'success').then(function () { window.location.reload(); });
        } else {
          swal('Gagal', res.error || 'Terjadi kesalahan.', 'error');
        }
      }).fail(function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Gagal memproses transfer.';
        swal('Gagal', msg, 'error');
      });
    });
  });
});
</script>
@endpush
