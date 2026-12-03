@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="page-inner">
    <div class="page-header mb-3">
        <h4 class="page-title mb-0">{{ $title }}</h4>
        <ul class="breadcrumbs">
            @foreach($breadcrumbs as $b)
                <li class="nav-item">
                    <a href="{{ $b['url'] }}">{{ $b['name'] }}</a>
                </li>
                @if(!$loop->last)
                    <li class="separator"><i class="flaticon-right-arrow"></i></li>
                @endif
            @endforeach
        </ul>
    </div>

    <form id="form-create-do">
        @csrf
        <input type="hidden" name="sales_order_id" value="{{ $order->public_id }}">
        <div class="row">
            <!-- Informasi Pengiriman -->
            <div class="col-lg-4">
                <div class="card shadow-sm mb-3">
                    <div class="card-header py-2 bg-light">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-truck me-1"></i> Data Serah Terima & Ekspedisi</h6>
                    </div>
                    <div class="card-body font-12">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Faktur Penjualan:</label>
                            <input type="text" class="form-control form-control-sm font-weight-bold" value="{{ $order->order_no }}" readonly>
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Tanggal Kirim / Serah Terima: <span class="text-danger">*</span></label>
                            <input type="date" name="delivery_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Nama Penerima / Toko: <span class="text-danger">*</span></label>
                            <input type="text" name="recipient_name" class="form-control form-control-sm" value="{{ $order->customer_name }}" required>
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Nama Sopir / Kurir Pengantar:</label>
                            <input type="text" name="driver_name" class="form-control form-control-sm" placeholder="Contoh: Budi Santoso">
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Plat Nomor Kendaraan:</label>
                            <input type="text" name="vehicle_plate" class="form-control form-control-sm" placeholder="Contoh: L 1234 AB">
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">Ekspedisi (Jika via Kargo):</label>
                            <input type="text" name="expedition" class="form-control form-control-sm" value="{{ $order->expedition }}" placeholder="Indah Cargo / Dakota / J&T">
                        </div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">No. Resi Pengiriman:</label>
                            <input type="text" name="tracking_no" class="form-control form-control-sm" value="{{ $order->tracking_no }}" placeholder="RESI-123456789">
                        </div>
                        <div class="form-group mb-0">
                            <label>Catatan Pengiriman:</label>
                            <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Catatan serah terima..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rincian Barang Yang Dikirim -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-3">
                    <div class="card-header py-2 bg-light">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="fas fa-boxes me-1"></i> Rincian Kuantitas Barang Yang Dikirim</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 font-12">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="45%">Nama Barang / Aroma</th>
                                        <th class="text-center" width="20%">Qty Dipesan</th>
                                        <th class="text-center" width="30%">Qty Dikirim Sekarang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $idx => $it)
                                        <tr>
                                            <td class="text-center align-middle">{{ $idx + 1 }}</td>
                                            <td class="align-middle">
                                                <strong>{{ $it->product_name }}</strong>
                                                <div class="font-11 text-muted">{{ $it->product_code }}</div>
                                            </td>
                                            <td class="text-center align-middle">
                                                {{ number_format((float) $it->quantity, 0, ',', '.') }} {{ $it->unit_symbol }}
                                            </td>
                                            <td class="align-middle">
                                                <input type="hidden" name="items[{{ $idx }}][sales_order_item_id]" value="{{ $it->id }}">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" name="items[{{ $idx }}][quantity]" class="form-control text-center font-weight-bold" value="{{ (float) $it->quantity }}" max="{{ (float) $it->quantity }}" min="0" step="any" required>
                                                    <span class="input-group-text bg-light py-0">{{ $it->unit_symbol }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light py-2 text-right">
                        <a href="{{ route('wholesale.orders') }}" class="btn btn-secondary btn-sm me-2">Batal</a>
                        <button type="submit" class="btn btn-success btn-sm font-weight-bold px-4" id="btn-submit-do">
                            <i class="fas fa-check-circle me-1"></i> Terbitkan & Cetak Surat Jalan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#form-create-do').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit-do');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan Surat Jalan...');

        $.ajax({
            url: '{{ route("wholesale.delivery.save") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                swal({
                    title: 'Surat Jalan Berhasil Diterbitkan!',
                    text: `No. DO: ${res.do_no}`,
                    icon: 'success',
                    buttons: {
                        list: { text: 'Ke Daftar DO', value: 'list' },
                        print: { text: 'Cetak Surat Jalan', value: 'print' }
                    }
                }).then(function(val) {
                    if (val === 'print') {
                        window.open(res.print_url, '_blank');
                    }
                    window.location.href = res.redirect_url;
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Terbitkan & Cetak Surat Jalan');
                swal('Gagal', xhr.responseJSON?.error || 'Gagal menerbitkan surat jalan.', 'error');
            }
        });
    });
});
</script>
@endpush
