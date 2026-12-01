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

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header py-2 bg-light">
                    <h5 class="card-title font-weight-bold mb-0">Form Data Pemasok / Supplier</h5>
                </div>
                <form id="form-supplier">
                    @csrf
                    @if($supplier)
                        <input type="hidden" name="id" value="{{ Crypt::encrypt($supplier->id) }}">
                    @endif
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold font-12">Kode Pemasok (Opsional)</label>
                                    <input type="text" name="supplier_code" class="form-control form-control-sm" value="{{ $supplier?->supplier_code }}" placeholder="Contoh: SUP-LUZI-01">
                                    <small class="text-muted font-11">Kosongkan untuk penomoran otomatis.</small>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold font-12">Nama Pemasok / Perusahaan <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control form-control-sm font-weight-bold" value="{{ $supplier?->name }}" placeholder="Contoh: PT. Luzi Fragrance Indonesia" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold font-12">Kategori Supplier <span class="text-danger">*</span></label>
                                    <select name="category" class="form-control form-control-sm" required>
                                        <option value="importer" {{ ($supplier?->category ?? 'importer') === 'importer' ? 'selected' : '' }}>Importir Bibit Parfum</option>
                                        <option value="distributor" {{ ($supplier?->category) === 'distributor' ? 'selected' : '' }}>Distributor Bahan / Pelarut</option>
                                        <option value="manufacturer" {{ ($supplier?->category) === 'manufacturer' ? 'selected' : '' }}>Pabrik / Produsen Botol & Kemasan</option>
                                        <option value="other" {{ ($supplier?->category) === 'other' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold font-12">Termin Tempo Pembayaran (Hari)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="payment_terms_days" class="form-control" value="{{ $supplier?->payment_terms_days ?? 0 }}" min="0">
                                        <span class="input-group-text bg-light">Hari</span>
                                    </div>
                                    <small class="text-muted font-11">0 = COD / Bayar Tunai Langsung.</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold font-12">Nama Kontak Person (PIC)</label>
                                    <input type="text" name="contact_person" class="form-control form-control-sm" value="{{ $supplier?->contact_person }}" placeholder="Contoh: Bpk. Gunawan">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold font-12">No. Telepon / WhatsApp</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" value="{{ $supplier?->phone }}" placeholder="Contoh: 08123456789">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold font-12">Email Pemasok</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ $supplier?->email }}" placeholder="Contoh: sales@luzifragrance.com">
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold font-12">Alamat Gudang / Kantor Pemasok</label>
                            <textarea name="address" class="form-control form-control-sm" rows="2" placeholder="Alamat lengkap supplier...">{{ $supplier?->address }}</textarea>
                        </div>

                        <!-- Data Rekening Bank untuk Pembayaran Hutang -->
                        <div class="p-3 bg-light rounded border mb-3">
                            <h6 class="font-weight-bold font-12 text-dark mb-2"><i class="fas fa-university me-1"></i> Informasi Rekening Bank Pemasok</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="font-11 text-muted">Nama Bank:</label>
                                    <input type="text" name="bank_name" class="form-control form-control-sm" value="{{ $supplier?->bank_name }}" placeholder="BCA / Mandiri / BNI">
                                </div>
                                <div class="col-md-4">
                                    <label class="font-11 text-muted">Nomor Rekening:</label>
                                    <input type="text" name="bank_account_no" class="form-control form-control-sm" value="{{ $supplier?->bank_account_no }}" placeholder="1234567890">
                                </div>
                                <div class="col-md-4">
                                    <label class="font-11 text-muted">Atas Nama Rekening:</label>
                                    <input type="text" name="bank_account_holder" class="form-control form-control-sm" value="{{ $supplier?->bank_account_holder }}" placeholder="PT. Luzi Indonesia">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold font-12">Catatan Tambahan</label>
                            <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Catatan spesifik ketentuan supplier...">{{ $supplier?->notes }}</textarea>
                        </div>

                        <div class="form-check mb-0">
                            <label class="form-check-label font-weight-bold">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ ($supplier?->is_active ?? true) ? 'checked' : '' }}>
                                Status Supplier Aktif
                            </label>
                        </div>
                    </div>
                    <div class="card-footer bg-light py-2 text-right">
                        <a href="{{ route('purchasing.suppliers') }}" class="btn btn-secondary btn-sm me-2">Batal</a>
                        <button type="submit" class="btn btn-success btn-sm font-weight-bold px-4" id="btn-submit">
                            <i class="fas fa-save me-1"></i> Simpan Data Supplier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#form-supplier').on('submit', function(e) {
        e.preventDefault();
        let $btn = $('#btn-submit');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("purchasing.supplier.save") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                swal('Berhasil!', res.success, 'success').then(() => {
                    window.location.href = res.redirect_url;
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan Data Supplier');
                swal('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan supplier.', 'error');
            }
        });
    });
});
</script>
@endpush
