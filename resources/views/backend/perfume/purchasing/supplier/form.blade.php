@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
    .supplier-form-page { padding-top: 14px; padding-bottom: 24px; }
    .supplier-form-card {
        max-width: 1040px; margin: 0 auto; overflow: hidden;
        border: 1px solid #e2e8f0; border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }
    .supplier-form-card .card-header {
        padding: 14px 18px; border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .supplier-form-card .card-header h5 { margin: 0; color: #1e293b; font-size: 15px; font-weight: 700; }
    .supplier-form-card .card-header h5 i { color: #6366f1; }
    .form-section {
        margin-bottom: 18px; padding: 16px; border: 1px solid #e2e8f0;
        border-radius: 10px; background: #fff;
    }
    .form-section:last-child { margin-bottom: 0; }
    .form-section-title {
        display: flex; align-items: center; gap: 8px; margin-bottom: 14px;
        padding-bottom: 9px; border-bottom: 1px solid #eef2f6;
        color: #334155; font-size: 13px; font-weight: 700;
    }
    .form-section-title i { color: #6366f1; }
    .supplier-form-card .form-label { margin-bottom: 5px; color: #334155; font-size: 12px; font-weight: 700; }
    .supplier-form-card .form-control {
        min-height: 36px; padding: 7px 12px; border-color: #cbd5e1;
        border-radius: 6px; font-size: 13px;
    }
    .supplier-form-card .input-group-sm .form-control,
    .supplier-form-card .input-group-sm .input-group-text {
        min-height: 36px; font-size: 13px;
    }
    .supplier-form-card .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .supplier-form-card textarea.form-control { min-height: auto; resize: vertical; }
    .supplier-form-card .form-text { color: #94a3b8; font-size: 11px; }
    .supplier-form-card .bootstrap-select > .dropdown-toggle {
        min-height: 38px; padding: 7px 12px; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #fff; color: #1e293b; font-size: 13px;
    }
    .supplier-form-card .bootstrap-select.form-control {
        height: auto; min-height: 0; padding: 0; border: 0;
        background: transparent; box-shadow: none;
    }
    .supplier-form-card .bootstrap-select.show > .dropdown-toggle { border-color: #6366f1; box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .2); }
    .supplier-form-card .bootstrap-select .dropdown-menu {
        z-index: 1060; border: 1px solid #e2e8f0; border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12); font-size: 13px;
    }
    .supplier-form-card .bootstrap-select .dropdown-menu li a.dropdown-item {
        display: flex; align-items: center; gap: 4px; padding: 7px 12px;
    }
    .supplier-form-card .bootstrap-select .dropdown-menu li.selected a {
        background: #eef2ff; color: #4338ca;
    }
    .supplier-form-card .bootstrap-select .dropdown-menu .filter-option-inner-inner {
        display: inline-flex; align-items: center; gap: 4px; overflow: hidden;
        text-overflow: ellipsis;
    }
    .supplier-form-card .card-footer { padding: 14px 18px; border-top: 1px solid #e2e8f0; background: #f8fafc; }
    .form-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
    .form-actions .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 600; box-shadow: 0 2px 6px rgba(15, 23, 42, .1); }
    .form-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(15, 23, 42, .16); }
    .bank-section { border-color: #dbeafe; background: #f8fbff; }
    @media (max-width: 575.98px) {
        .form-actions { justify-content: stretch; }
        .form-actions .btn { flex: 1 1 auto; justify-content: center; }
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
                            @if (!empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                                <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}"><i class="fa {{ $loop->first ? 'fa-home' : 'fa-truck-field' }}"></i> {{ $breadcrumb['name'] }}</a></li>
                            @else
                                <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content supplier-form-page fade-in-up">
        <div class="supplier-form-card card">
            <div class="card-header">
                <h5><i class="fas fa-truck-field me-2"></i>{{ __('perfume.text_supplier_form') }}</h5>
            </div>
            <form id="form-supplier">
                @csrf
                @if($supplier)<input type="hidden" name="id" value="{{ Crypt::encrypt($supplier->id) }}">@endif
                <div class="card-body p-3 p-md-4">
                    <div class="form-section">
                        <div class="form-section-title"><i class="fas fa-building"></i>{{ __('perfume.text_supplier_profile') }}</div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ __('perfume.text_supplier_code_optional') }}</label>
                                <input type="text" name="supplier_code" class="form-control form-control-sm" value="{{ $supplier?->supplier_code }}" placeholder="SUP-LUZI-01">
                                <div class="form-text">{{ __('perfume.text_supplier_code_help') }}</div>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label">{{ __('perfume.text_supplier_name_required') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-sm font-weight-bold" value="{{ $supplier?->name }}" placeholder="PT. Luzi Fragrance Indonesia" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('perfume.text_supplier_category_required') }} <span class="text-danger">*</span></label>
                                <select name="category" id="supplier-category" class="selectpicker form-control" data-width="100%" data-container="body" required>
                                    <option value="importer" {{ ($supplier?->category ?? 'importer') === 'importer' ? 'selected' : '' }}>{{ __('perfume.text_supplier_importer') }}</option>
                                    <option value="distributor" {{ ($supplier?->category) === 'distributor' ? 'selected' : '' }}>{{ __('perfume.text_supplier_distributor') }}</option>
                                    <option value="manufacturer" {{ ($supplier?->category) === 'manufacturer' ? 'selected' : '' }}>{{ __('perfume.text_supplier_manufacturer') }}</option>
                                    <option value="other" {{ ($supplier?->category) === 'other' ? 'selected' : '' }}>{{ __('perfume.text_supplier_other') }}</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('perfume.text_supplier_terms_days') }}</label>
                                <div class="input-group input-group-sm"><input type="number" name="payment_terms_days" class="form-control numeric-only" value="{{ $supplier?->payment_terms_days ?? 0 }}" min="0"><span class="input-group-text bg-light">{{ __('perfume.text_days') }}</span></div>
                                <div class="form-text">{{ __('perfume.text_supplier_terms_help') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title"><i class="fas fa-address-book"></i>{{ __('perfume.text_supplier_contact') }}</div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label">{{ __('perfume.text_supplier_contact_person') }}</label><input type="text" name="contact_person" class="form-control form-control-sm" value="{{ $supplier?->contact_person }}" placeholder="Bpk. Gunawan"></div>
                            <div class="col-md-6 mb-3"><label class="form-label">{{ __('perfume.text_supplier_phone') }}</label><input type="text" name="phone" class="form-control form-control-sm" value="{{ $supplier?->phone }}" placeholder="08123456789"></div>
                            <div class="col-12 mb-3"><label class="form-label">{{ __('perfume.text_supplier_email') }}</label><input type="email" name="email" class="form-control form-control-sm" value="{{ $supplier?->email }}" placeholder="sales@example.com"></div>
                            <div class="col-12 mb-0"><label class="form-label">{{ __('perfume.text_supplier_address') }}</label><textarea name="address" class="form-control form-control-sm" rows="2" placeholder="{{ __('perfume.text_address_not_set') }}">{{ $supplier?->address }}</textarea></div>
                        </div>
                    </div>

                    <div class="form-section bank-section">
                        <div class="form-section-title"><i class="fas fa-university"></i>{{ __('perfume.text_supplier_bank_info') }}</div>
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0"><label class="form-label">{{ __('perfume.text_supplier_bank_name') }}</label><input type="text" name="bank_name" class="form-control form-control-sm" value="{{ $supplier?->bank_name }}" placeholder="BCA / Mandiri / BNI"></div>
                            <div class="col-md-4 mb-3 mb-md-0"><label class="form-label">{{ __('perfume.text_supplier_bank_account') }}</label><input type="text" name="bank_account_no" class="form-control form-control-sm" value="{{ $supplier?->bank_account_no }}" placeholder="1234567890"></div>
                            <div class="col-md-4"><label class="form-label">{{ __('perfume.text_supplier_bank_holder') }}</label><input type="text" name="bank_account_holder" class="form-control form-control-sm" value="{{ $supplier?->bank_account_holder }}" placeholder="PT. Luzi Indonesia"></div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title"><i class="fas fa-note-sticky"></i>{{ __('perfume.text_supplier_notes') }}</div>
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="{{ __('perfume.text_supplier_notes') }}">{{ $supplier?->notes }}</textarea>
                        <div class="form-check mt-3 mb-0"><input type="checkbox" name="is_active" value="1" id="supplier-active" class="form-check-input" {{ ($supplier?->is_active ?? true) ? 'checked' : '' }}><label for="supplier-active" class="form-check-label font-weight-bold">{{ __('perfume.text_supplier_active_status') }}</label></div>
                    </div>
                </div>
                <div class="card-footer"><div class="form-actions"><a href="{{ route('purchasing.suppliers') }}" class="btn btn-light border"><i class="fas fa-arrow-left"></i>{{ __('perfume.button_cancel') }}</a><button type="submit" class="btn btn-success" id="btn-submit"><i class="fas fa-save"></i>{{ __('perfume.text_supplier_save') }}</button></div></div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.selectpicker').selectpicker();
    let saving = false;
    $('#form-supplier').on('submit', function(e) {
        e.preventDefault();
        if (saving) return;
        saving = true;
        const $btn = $('#btn-submit'), defaultHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>{{ __('perfume.text_saving') }}');
        $.ajax({
            url: '{{ route("purchasing.supplier.save") }}', type: 'POST', data: $(this).serialize(),
            success: function(res) { Swal.fire({ icon: 'success', title: @json(__('perfume.success_title')), text: res.success, confirmButtonColor: '#198754' }).then(() => { window.location.href = res.redirect_url; }); },
            error: function(xhr) { saving = false; $btn.prop('disabled', false).html(defaultHtml); Swal.fire({ icon: 'error', title: @json(__('perfume.text_failed')), text: xhr.responseJSON?.message || xhr.responseJSON?.error || @json(__('perfume.text_supplier_delete_failed')) }); }
        });
    });
});
</script>
@endpush
