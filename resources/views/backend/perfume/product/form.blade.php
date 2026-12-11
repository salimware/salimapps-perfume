@extends('backend.common.main')

@section('title', $subtitle)

@push('styles')
<style>
  /* Penyesuaian tampilan bootstrap-select (selectpicker) */
  #form-product .bootstrap-select > .dropdown-toggle {
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: .25rem;
    font-size: 14px;
    color: #495057;
    padding: .375rem .75rem;
  }
  #form-product .bootstrap-select > .dropdown-toggle:focus,
  #form-product .bootstrap-select.show > .dropdown-toggle {
    border-color: #6366f1;
    box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .18);
    outline: 0;
  }
  #btn-generate-sku {
    border-color: #ced4da;
    background-color: #f8fafc;
    color: #475569;
  }
  #btn-generate-sku:hover {
    background-color: #e2e8f0;
    color: #1e293b;
  }
  /* Modern toggle switch untuk Status Aktif */
  .status-toggle-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background-color: #f8fafc;
    cursor: pointer;
    user-select: none;
    transition: border-color .2s ease, background-color .2s ease;
    margin-bottom: 0;
  }
  .status-toggle-box.is-active {
    border-color: #bbf7d0;
    background-color: #f0fdf4;
  }
  .status-toggle-switch {
    position: relative;
    display: inline-block;
    width: 48px;
    height: 26px;
    flex-shrink: 0;
  }
  .status-toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
    position: absolute;
  }
  .status-toggle-slider {
    position: absolute;
    inset: 0;
    background-color: #cbd5e1;
    border-radius: 999px;
    transition: background-color .2s ease;
  }
  .status-toggle-slider::before {
    content: "";
    position: absolute;
    height: 20px;
    width: 20px;
    left: 3px;
    top: 3px;
    background-color: #fff;
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(15, 23, 42, .25);
    transition: transform .2s ease;
  }
  .status-toggle-switch input:checked + .status-toggle-slider {
    background-color: #16a34a;
  }
  .status-toggle-switch input:checked + .status-toggle-slider::before {
    transform: translateX(22px);
  }
  .status-toggle-switch input:focus-visible + .status-toggle-slider {
    box-shadow: 0 0 0 3px rgba(22, 163, 74, .25);
  }
  #form-product .bootstrap-select > .dropdown-toggle.is-invalid {
    border-color: #dc3545;
  }
  #form-product .bootstrap-select .filter-option-inner-inner {
    color: #212529;
    font-weight: 500;
  }
  #form-product .bootstrap-select.btn-group .dropdown-menu {
    border-radius: .375rem;
    box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .12);
    border: 1px solid #e2e8f0;
    padding: .25rem 0;
  }
  #form-product .bootstrap-select .dropdown-menu .bs-searchbox {
    padding: .35rem .5rem;
  }
  #form-product .bootstrap-select .dropdown-menu .bs-searchbox .form-control {
    font-size: 13px;
    border-radius: .25rem;
  }
  #form-product .bootstrap-select .dropdown-menu li a {
    font-size: 13px;
    padding: .35rem .75rem;
  }
  #form-product .bootstrap-select .dropdown-menu li.selected a {
    background-color: #eef2ff;
    color: #4338ca;
    font-weight: 600;
  }
  /* Selectpicker di dalam tabel multi-unit, tier price & komponen HPP */
  #table-product-units .bootstrap-select,
  #table-tier-prices .bootstrap-select,
  #table-cost-components .bootstrap-select {
    width: 100% !important;
    min-width: 0;
  }
  #table-product-units .bootstrap-select > .dropdown-toggle,
  #table-tier-prices .bootstrap-select > .dropdown-toggle,
  #table-cost-components .bootstrap-select > .dropdown-toggle {
    font-size: 12px;
    padding: .25rem .5rem;
    background-color: #fff;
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
              @if (!empty($breadcrumb['href']))
                <li class="breadcrumb-item">
                  <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
                </li>
              @else
                <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
              @endif
            @endforeach
          </ol>
        </nav>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row">
      <div class="col-md-12">
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">{{ $subtitle }}</div>
            <div class="ibox-tools">
              <a href="{{ route('products') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali ke Katalog
              </a>
            </div>
          </div>

          <div class="ibox-body">
            <form id="form-product" action="{{ route('products.save') }}" method="POST">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <!-- Navigation Tabs -->
              <ul class="nav nav-tabs mb-4" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active font-weight-bold" id="general-tab" type="button" data-bs-toggle="tab" data-bs-target="#tab-general" role="tab" aria-controls="tab-general" aria-selected="true">
                    <i class="fa fa-info-circle me-1"></i> {{ __('perfume.tab_general') }}
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link font-weight-bold" id="scent-tab" type="button" data-bs-toggle="tab" data-bs-target="#tab-scent" role="tab" aria-controls="tab-scent" aria-selected="false">
                    <i class="fa fa-sparkles me-1 text-warning"></i> {{ __('perfume.tab_scent_notes') }}
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link font-weight-bold" id="units-tab" type="button" data-bs-toggle="tab" data-bs-target="#tab-units" role="tab" aria-controls="tab-units" aria-selected="false">
                    <i class="fa fa-boxes-stacked me-1 text-info"></i> {{ __('perfume.tab_multi_units') }}
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link font-weight-bold" id="tiers-tab" type="button" data-bs-toggle="tab" data-bs-target="#tab-tiers" role="tab" aria-controls="tab-tiers" aria-selected="false">
                    <i class="fa fa-tags me-1 text-success"></i> {{ __('perfume.tab_tier_prices') }}
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link font-weight-bold" id="cost-components-tab" type="button" data-bs-toggle="tab" data-bs-target="#tab-cost-components" role="tab" aria-controls="tab-cost-components" aria-selected="false">
                    <i class="fa fa-calculator me-1 text-danger"></i> {{ __('perfume.tab_cost_components') }}
                    <span class="badge badge-danger ms-1" id="badge-cost-component-count">{{ $data['cost_component_lines']->count() }}</span>
                  </button>
                </li>
              </ul>

              <div class="tab-content" id="productTabsContent">
                <!-- TAB 1: INFORMASI UMUM -->
                <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
                  <div class="row">
                    <!-- Left Column -->
                    <div class="col-lg-8 col-md-12">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-product-code" class="font-weight-bold">{{ __('perfume.entry_product_code') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                              <input type="text" id="input-product-code" name="product_code" class="form-control" value="{{ $data['product_code'] }}" placeholder="BBT-LUZ-BC540" required autofocus>
                              <button type="button" class="btn btn-outline-secondary" id="btn-generate-sku" title="Buat SKU Otomatis">
                                <i class="fa fa-magic"></i>
                              </button>
                            </div>
                            <div class="invalid-feedback" id="error-product_code"></div>
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-name" class="font-weight-bold">{{ __('perfume.entry_product_name') }} <span class="text-danger">*</span></label>
                            <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Baccarat Rouge 540 (Luzi)" required>
                            <div class="invalid-feedback" id="error-name"></div>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-type" class="font-weight-bold">{{ __('perfume.entry_product_type') }} <span class="text-danger">*</span></label>
                            <select id="input-type" name="type" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_select') }}">
                              <option value="fragrance_oil" {{ $data['type'] === 'fragrance_oil' ? 'selected' : '' }}>{{ __('perfume.type_fragrance_oil') }}</option>
                              <option value="solvent" {{ $data['type'] === 'solvent' ? 'selected' : '' }}>{{ __('perfume.type_solvent') }}</option>
                              <option value="bottle" {{ $data['type'] === 'bottle' ? 'selected' : '' }}>{{ __('perfume.type_bottle') }}</option>
                              <option value="accessory" {{ $data['type'] === 'accessory' ? 'selected' : '' }}>{{ __('perfume.type_accessory') }}</option>
                              <option value="finished_perfume" {{ $data['type'] === 'finished_perfume' ? 'selected' : '' }}>{{ __('perfume.type_finished_perfume') }}</option>
                            </select>
                            <div class="invalid-feedback" id="error-type"></div>
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-item-class" class="font-weight-bold">{{ __('perfume.entry_item_class') }} <span class="text-danger">*</span></label>
                            <select id="input-item-class" name="item_class" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_select') }}">
                              <option value="raw_material" {{ $data['item_class'] === 'raw_material' ? 'selected' : '' }}>{{ __('perfume.item_class_raw_material') }}</option>
                              <option value="finished_good" {{ $data['item_class'] === 'finished_good' ? 'selected' : '' }}>{{ __('perfume.item_class_finished_good') }}</option>
                              <option value="service" {{ $data['item_class'] === 'service' ? 'selected' : '' }}>{{ __('perfume.item_class_service') }}</option>
                            </select>
                            <small class="text-muted">Membedakan bahan baku produksi, produk jadi siap jual, dan jasa.</small>
                            <div class="invalid-feedback" id="error-item_class"></div>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-brand-id" class="font-weight-bold">{{ __('perfume.entry_brand') }}</label>
                            <select id="input-brand-id" name="brand_id" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari brand produsen..." title="{{ __('perfume.text_none') }}">
                              <option value="">{{ __('perfume.text_none') }}</option>
                              @foreach ($brands as $b)
                                <option value="{{ $b->id }}" {{ (string) $data['brand_id'] === (string) $b->id ? 'selected' : '' }}>
                                  {{ $b->name }} ({{ ucfirst($b->type) }})
                                </option>
                              @endforeach
                            </select>
                            <div class="invalid-feedback" id="error-brand_id"></div>
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-inspiration-brand-id" class="font-weight-bold">{{ __('perfume.entry_inspiration_brand') }}</label>
                            <select id="input-inspiration-brand-id" name="inspiration_brand_id" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari brand inspirasi..." title="{{ __('perfume.text_none') }}">
                              <option value="">{{ __('perfume.text_none') }}</option>
                              @foreach ($brands as $b)
                                <option value="{{ $b->id }}" {{ (string) $data['inspiration_brand_id'] === (string) $b->id ? 'selected' : '' }}>
                                  {{ $b->name }}
                                </option>
                              @endforeach
                            </select>
                            <div class="invalid-feedback" id="error-inspiration_brand_id"></div>
                          </div>
                        </div>
                      </div>

                      <div class="row bg-light py-2 px-1 rounded mb-3 border">
                        <div class="col-md-3 mb-2">
                          <div class="form-group mb-0">
                            <label for="input-base-unit-id" class="font-weight-bold">{{ __('perfume.entry_base_unit') }} <span class="text-danger">*</span></label>
                            <select id="input-base-unit-id" name="base_unit_id" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari satuan..." title="{{ __('perfume.text_select') }}" required>
                              <option value="">{{ __('perfume.text_select') }}</option>
                              @foreach ($units as $u)
                                <option value="{{ $u->id }}" {{ (string) $data['base_unit_id'] === (string) $u->id ? 'selected' : '' }}>
                                  {{ $u->name }} ({{ $u->symbol }})
                                </option>
                              @endforeach
                            </select>
                            <div class="invalid-feedback" id="error-base_unit_id"></div>
                          </div>
                        </div>

                        <div class="col-md-3 mb-2">
                          <div class="form-group mb-0">
                            <label for="input-cost-price" class="font-weight-bold">{{ __('perfume.entry_cost_price') }}</label>
                            <div class="input-group">
                              <span class="input-group-text bg-white">Rp</span>
                              <input type="text" inputmode="decimal" autocomplete="off" id="input-cost-price" name="cost_price" class="form-control numeric-only" value="{{ $data['cost_price'] }}" placeholder="0">
                            </div>
                            <div class="invalid-feedback" id="error-cost_price"></div>
                          </div>
                        </div>

                        <div class="col-md-3 mb-2">
                          <div class="form-group mb-0">
                            <label for="input-retail-price" class="font-weight-bold">{{ __('perfume.entry_retail_price') }}</label>
                            <div class="input-group">
                              <span class="input-group-text bg-white">Rp</span>
                              <input type="text" inputmode="decimal" autocomplete="off" id="input-retail-price" name="retail_price" class="form-control text-success font-weight-bold numeric-only" value="{{ $data['retail_price'] }}" placeholder="0">
                            </div>
                            <div class="invalid-feedback" id="error-retail_price"></div>
                          </div>
                        </div>

                        <div class="col-md-3 mb-2">
                          <div class="form-group mb-0">
                            <label class="font-weight-bold text-muted">Estimasi Margin</label>
                            <div id="badge-margin" class="font-14 font-weight-bold mt-2 text-primary">0%</div>
                            <div id="badge-full-cost-info" class="small text-muted mt-1" style="{{ $data['component_cost'] > 0 ? '' : 'display:none;' }}">
                              HPP Penuh: <strong id="label-inline-full-cost">Rp {{ number_format($data['full_cost'], 0, ',', '.') }}</strong>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-stock-quantity" class="font-weight-bold">{{ __('perfume.entry_stock') }}</label>
                            <input type="text" inputmode="decimal" autocomplete="off" id="input-stock-quantity" name="stock_quantity" class="form-control numeric-only" value="{{ $data['stock_quantity'] }}">
                            <small class="text-muted">Jumlah fisik stok dalam satuan dasar.</small>
                            <div class="invalid-feedback" id="error-stock_quantity"></div>
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-min-stock-alert" class="font-weight-bold">{{ __('perfume.entry_min_stock') }}</label>
                            <input type="text" inputmode="decimal" autocomplete="off" id="input-min-stock-alert" name="min_stock_alert" class="form-control numeric-only" value="{{ $data['min_stock_alert'] }}">
                            <small class="text-muted">Peringatan otomatis saat stok di bawah batas ini.</small>
                            <div class="invalid-feedback" id="error-min_stock_alert"></div>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-3 {{ $data['type'] === 'bottle' ? '' : 'd-none' }}" id="group-capacity-ml">
                          <div class="form-group">
                            <label for="input-capacity-ml" class="font-weight-bold">{{ __('perfume.entry_bottle_capacity') }}</label>
                            <input type="text" inputmode="decimal" autocomplete="off" id="input-capacity-ml" name="capacity_ml" class="form-control numeric-only" value="{{ $data['capacity_ml'] > 0 ? $data['capacity_ml'] : '' }}">
                            <small class="text-muted">Kapasitas isi botol (ml). Dipakai otomatis di kalkulator Racik POS.</small>
                            <div class="invalid-feedback" id="error-capacity_ml"></div>
                          </div>
                        </div>
                      </div>

                      <div class="form-group mb-3">
                        <label for="input-description" class="font-weight-bold">{{ __('perfume.entry_description') }}</label>
                        <textarea id="input-description" name="description" class="form-control" rows="3" placeholder="Karakteristik parfum, tips peracikan, ketahanan aroma...">{{ $data['description'] }}</textarea>
                      </div>
                    </div>

                    <!-- Right Column: Image & Status -->
                    <div class="col-lg-4 col-md-12">
                      <div class="card border mb-3">
                        <div class="card-header bg-white font-weight-bold">
                          <i class="fa fa-image me-1"></i> {{ __('perfume.entry_image') }}
                        </div>
                        <div class="card-body text-center">
                          <a href="" id="thumb-image" class="img-thumbnail d-inline-block mb-3" style="width: 180px; height: 180px; padding: 4px;">
                            <img src="{{ $data['thumb'] }}" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" style="width: 100%; height: 100%; object-fit: contain;"/>
                          </a>
                          <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image" />
                          <div>
                            <button type="button" class="btn btn-outline-primary btn-sm mb-1" id="button-choose-image">
                              <i class="fa fa-folder-open me-1"></i> Pilih Foto
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm mb-1" id="button-clear-image">
                              <i class="fa fa-trash me-1"></i> Hapus Foto
                            </button>
                          </div>
                        </div>
                      </div>

                      <div class="card border mb-3">
                        <div class="card-header bg-white font-weight-bold d-flex align-items-center justify-content-between">
                          <span>
                            <i class="fa {{ (int) $data['is_active'] === 1 ? 'fa-toggle-on text-success' : 'fa-toggle-off text-muted' }} me-1" id="icon-status-header"></i>
                            {{ __('perfume.entry_status') }}
                          </span>
                          <span class="badge {{ (int) $data['is_active'] === 1 ? 'badge-success' : 'badge-secondary' }}" id="badge-status-text">
                            {{ (int) $data['is_active'] === 1 ? __('perfume.text_active') : __('perfume.text_inactive') }}
                          </span>
                        </div>
                        <div class="card-body">
                          <input type="hidden" name="is_active" value="0">
                          <label for="input-is-active" class="status-toggle-box {{ (int) $data['is_active'] === 1 ? 'is-active' : '' }}" id="status-toggle-wrapper">
                            <div>
                              <div class="font-weight-bold text-dark" id="status-toggle-title">
                                {{ (int) $data['is_active'] === 1 ? 'Produk Aktif' : 'Produk Nonaktif' }}
                              </div>
                              <small class="text-muted d-block" id="status-toggle-desc">
                                {{ (int) $data['is_active'] === 1 ? 'Tampil di katalog & siap ditransaksikan di POS / Grosir.' : 'Disembunyikan dari POS & transaksi baru.' }}
                              </small>
                            </div>
                            <span class="status-toggle-switch">
                              <input type="checkbox" id="input-is-active" name="is_active" value="1" {{ (int) $data['is_active'] === 1 ? 'checked' : '' }}>
                              <span class="status-toggle-slider"></span>
                            </span>
                          </label>
                        </div>
                      </div>

                      <div class="form-group mb-3">
                        <label for="input-slug" class="font-weight-bold">Slug URL (Opsional)</label>
                        <input type="text" id="input-slug" name="slug" class="form-control" value="{{ $data['slug'] }}" placeholder="Otomatis jika kosong">
                        <div class="invalid-feedback" id="error-slug"></div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- TAB 2: NOTES OLFACTORY & PIRAMIDA AROMA -->
                <div class="tab-pane fade" id="tab-scent" role="tabpanel">
                  <div class="row">
                    <div class="col-lg-7 col-md-12">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-fragrance-profile-id" class="font-weight-bold">{{ __('perfume.entry_fragrance_profile') }}</label>
                            <select id="input-fragrance-profile-id" name="fragrance_profile_id" class="selectpicker form-control" data-width="100%" data-live-search="true" data-size="8" data-live-search-placeholder="Cari profil aroma..." title="{{ __('perfume.text_none') }}">
                              <option value="">{{ __('perfume.text_none') }}</option>
                              @foreach ($profiles as $p)
                                <option value="{{ $p->id }}" {{ (string) $data['fragrance_profile_id'] === (string) $p->id ? 'selected' : '' }}>
                                  {{ $p->name }}
                                </option>
                              @endforeach
                            </select>
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-gender" class="font-weight-bold">{{ __('perfume.entry_gender') }}</label>
                            <select id="input-gender" name="gender" class="selectpicker form-control" data-width="100%" title="{{ __('perfume.text_select') }}">
                              <option value="unisex" {{ $data['gender'] === 'unisex' ? 'selected' : '' }}>{{ __('perfume.gender_unisex') }}</option>
                              <option value="male" {{ $data['gender'] === 'male' ? 'selected' : '' }}>{{ __('perfume.gender_male') }}</option>
                              <option value="female" {{ $data['gender'] === 'female' ? 'selected' : '' }}>{{ __('perfume.gender_female') }}</option>
                              <option value="not_applicable" {{ $data['gender'] === 'not_applicable' ? 'selected' : '' }}>{{ __('perfume.gender_na') }}</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="card border-warning mb-3">
                        <div class="card-header bg-warning text-dark font-weight-bold">
                          <i class="fa fa-sun me-1"></i> {{ __('perfume.entry_top_notes') }}
                        </div>
                        <div class="card-body">
                          <input type="text" id="input-top-notes" name="top_notes" class="form-control" value="{{ $data['top_notes'] }}" placeholder="Contoh: Calabrian Bergamot, Black Pepper, Mandarin">
                          <small class="text-muted">Aroma segar pertama yang tercium saat botol disemprotkan (15-30 menit awal).</small>
                        </div>
                      </div>

                      <div class="card border-primary mb-3">
                        <div class="card-header bg-primary text-white font-weight-bold">
                          <i class="fa fa-heart me-1"></i> {{ __('perfume.entry_middle_notes') }}
                        </div>
                        <div class="card-body">
                          <input type="text" id="input-middle-notes" name="middle_notes" class="form-control" value="{{ $data['middle_notes'] }}" placeholder="Contoh: Sichuan Pepper, Lavender, Pink Pepper, Geranium">
                          <small class="text-muted">Karakter inti dan jati diri aroma (bertahan 2-4 jam).</small>
                        </div>
                      </div>

                      <div class="card border-dark mb-3">
                        <div class="card-header bg-dark text-white font-weight-bold">
                          <i class="fa fa-anchor me-1"></i> {{ __('perfume.entry_base_notes') }}
                        </div>
                        <div class="card-body">
                          <input type="text" id="input-base-notes" name="base_notes" class="form-control" value="{{ $data['base_notes'] }}" placeholder="Contoh: Ambroxan, Cedarwood, Labdanum, Vanilla">
                          <small class="text-muted">Aroma penutup yang mengikat dan menempel awet hingga 12-24 jam.</small>
                        </div>
                      </div>
                    </div>

                    <!-- Visual Olfactory Pyramid Diagram -->
                    <div class="col-lg-5 col-md-12">
                      <div class="card border h-100">
                        <div class="card-header bg-white font-weight-bold text-center">
                          <i class="fa fa-shapes me-1 text-primary"></i> Piramida Olfactory Aroma
                        </div>
                        <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                          <!-- Top Tier -->
                          <div class="w-75 p-3 rounded text-center text-dark mb-2 shadow-sm" style="background: #fef3c7; border: 1px solid #f59e0b;">
                            <div class="small font-weight-bold text-uppercase text-warning" style="letter-spacing: 1px;">Top Notes</div>
                            <div id="pyramid-top" class="font-weight-bold">{{ $data['top_notes'] ?: '-' }}</div>
                          </div>
                          <!-- Middle Tier -->
                          <div class="w-85 p-3 rounded text-center text-dark mb-2 shadow-sm" style="background: #e0e7ff; border: 1px solid #6366f1; width: 88%;">
                            <div class="small font-weight-bold text-uppercase text-indigo" style="letter-spacing: 1px;">Middle Notes</div>
                            <div id="pyramid-middle" class="font-weight-bold">{{ $data['middle_notes'] ?: '-' }}</div>
                          </div>
                          <!-- Base Tier -->
                          <div class="w-100 p-3 rounded text-center text-dark shadow-sm" style="background: #e2e8f0; border: 1px solid #64748b;">
                            <div class="small font-weight-bold text-uppercase text-secondary" style="letter-spacing: 1px;">Base Notes</div>
                            <div id="pyramid-base" class="font-weight-bold">{{ $data['base_notes'] ?: '-' }}</div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- TAB 3: SATUAN GROSIR & KONVERSI MULTI-UNIT -->
                <div class="tab-pane fade" id="tab-units" role="tabpanel">
                  <div class="alert alert-info py-2 px-3 mb-3">
                    <i class="fa fa-info-circle me-1"></i> Atur satuan kemasan grosir (misal: Kaleng 1.000 gr, Lusin 12 pcs, Karton 144 pcs). Sistem POS & Kasir otomatis mengonversi stok ke satuan dasar.
                  </div>

                  <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table-product-units">
                      <thead class="bg-light">
                        <tr>
                          <th style="min-width: 180px;">{{ __('perfume.col_unit') }}</th>
                          <th style="min-width: 140px;">{{ __('perfume.col_multiplier') }}</th>
                          <th style="min-width: 160px;">{{ __('perfume.col_barcode') }}</th>
                          <th style="min-width: 150px;">{{ __('perfume.col_cost') }} (Rp)</th>
                          <th style="min-width: 150px;">{{ __('perfume.col_price') }} (Rp)</th>
                          <th width="60" class="text-center">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="product-units-rows">
                        @php $unitRow = 0; @endphp
                        @if ($data['product_units']->isNotEmpty())
                          @foreach ($data['product_units'] as $pu)
                            <tr id="unit-row-{{ $unitRow }}">
                              <td>
                                <select name="product_units[{{ $unitRow }}][unit_id]" class="selectpicker form-control form-control-sm" data-container="body" data-width="100%" data-live-search="true" data-size="6" data-live-search-placeholder="Cari satuan..." title="{{ __('perfume.text_select') }}" required>
                                  <option value="">{{ __('perfume.text_select') }}</option>
                                  @foreach ($units as $u)
                                    <option value="{{ $u->id }}" {{ $pu->unit_id == $u->id ? 'selected' : '' }}>
                                      {{ $u->name }} ({{ $u->symbol }})
                                    </option>
                                  @endforeach
                                </select>
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="product_units[{{ $unitRow }}][multiplier]" class="form-control form-control-sm numeric-only" value="{{ $pu->multiplier }}" placeholder="1000" required>
                              </td>
                              <td>
                                <input type="text" name="product_units[{{ $unitRow }}][barcode]" class="form-control form-control-sm" value="{{ $pu->barcode }}" placeholder="KLG-1000">
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="product_units[{{ $unitRow }}][cost_price]" class="form-control form-control-sm numeric-only" value="{{ $pu->cost_price }}" placeholder="1350000">
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="product_units[{{ $unitRow }}][retail_price]" class="form-control form-control-sm text-success font-weight-bold numeric-only" value="{{ $pu->retail_price }}" placeholder="2500000">
                              </td>
                              <td class="text-center">
                                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-target="#unit-row-{{ $unitRow }}"><i class="fa fa-trash"></i></button>
                              </td>
                            </tr>
                            @php $unitRow++; @endphp
                          @endforeach
                        @endif
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="6" class="text-end">
                            <button type="button" id="btn-add-unit" class="btn btn-success px-3 py-2" style="font-size: 14px; font-weight: 600;">
                              <i class="fa fa-plus me-1"></i> {{ __('perfume.text_add_unit_conversion') }}
                            </button>
                          </td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>

                <!-- TAB 4: SKEMA HARGA GROSIR BERTINGKAT (TIER PRICING) -->
                <div class="tab-pane fade" id="tab-tiers" role="tabpanel">
                  <div class="alert alert-success py-2 px-3 mb-3">
                    <i class="fa fa-tags me-1"></i> Skema potongan harga kuantitas otomatis saat pembeli membeli dalam jumlah banyak (misal: Beli 50-249 gr @ Rp 2.800, >= 1.000 gr @ Rp 2.500).
                  </div>

                  <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table-tier-prices">
                      <thead class="bg-light">
                        <tr>
                          <th style="min-width: 150px;">{{ __('perfume.col_unit') }}</th>
                          <th style="min-width: 160px;">{{ __('perfume.col_customer_type') }}</th>
                          <th style="min-width: 130px;">{{ __('perfume.col_min_qty') }}</th>
                          <th style="min-width: 130px;">{{ __('perfume.col_max_qty') }} (Opsional)</th>
                          <th style="min-width: 160px;">{{ __('perfume.col_tier_price') }} (Rp)</th>
                          <th width="60" class="text-center">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="tier-prices-rows">
                        @php $tierRow = 0; @endphp
                        @if ($data['tier_prices']->isNotEmpty())
                          @foreach ($data['tier_prices'] as $tp)
                            <tr id="tier-row-{{ $tierRow }}">
                              <td>
                                <select name="tier_prices[{{ $tierRow }}][unit_id]" class="selectpicker form-control form-control-sm" data-container="body" data-width="100%" data-live-search="true" data-size="6" data-live-search-placeholder="Cari satuan..." title="Satuan Dasar">
                                  <option value="">Satuan Dasar</option>
                                  @foreach ($units as $u)
                                    <option value="{{ $u->id }}" {{ $tp->unit_id == $u->id ? 'selected' : '' }}>
                                      {{ $u->name }} ({{ $u->symbol }})
                                    </option>
                                  @endforeach
                                </select>
                              </td>
                              <td>
                                <select name="tier_prices[{{ $tierRow }}][customer_type]" class="selectpicker form-control form-control-sm" data-container="body" data-width="100%" title="{{ __('perfume.col_customer_type') }}">
                                  <option value="all" {{ $tp->customer_type === 'all' ? 'selected' : '' }}>{{ __('perfume.customer_type_all') }}</option>
                                  <option value="retail" {{ $tp->customer_type === 'retail' ? 'selected' : '' }}>{{ __('perfume.customer_type_retail') }}</option>
                                  <option value="reseller" {{ $tp->customer_type === 'reseller' ? 'selected' : '' }}>{{ __('perfume.customer_type_reseller') }}</option>
                                  <option value="distributor" {{ $tp->customer_type === 'distributor' ? 'selected' : '' }}>{{ __('perfume.customer_type_distributor') }}</option>
                                </select>
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="tier_prices[{{ $tierRow }}][min_quantity]" class="form-control form-control-sm numeric-only" value="{{ $tp->min_quantity }}" placeholder="50" required>
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="tier_prices[{{ $tierRow }}][max_quantity]" class="form-control form-control-sm numeric-only" value="{{ $tp->max_quantity }}" placeholder="Kosongkan jika tak terbatas">
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="tier_prices[{{ $tierRow }}][price]" class="form-control form-control-sm text-success font-weight-bold numeric-only" value="{{ $tp->price }}" placeholder="2800" required>
                              </td>
                              <td class="text-center">
                                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-target="#tier-row-{{ $tierRow }}"><i class="fa fa-trash"></i></button>
                              </td>
                            </tr>
                            @php $tierRow++; @endphp
                          @endforeach
                        @endif
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="6" class="text-end">
                            <button type="button" id="btn-add-tier" class="btn btn-success px-3 py-2" style="font-size: 14px; font-weight: 600;">
                              <i class="fa fa-plus me-1"></i> {{ __('perfume.text_add_tier_price') }}
                            </button>
                          </td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>

                <!-- TAB 5: KOMPONEN HPP TAMBAHAN (COST COMPONENTS) -->
                <div class="tab-pane fade" id="tab-cost-components" role="tabpanel">
                  <div class="alert alert-warning py-2 px-3 mb-3">
                    <i class="fa fa-calculator me-1"></i>
                    Tambahkan komponen biaya penyusun HPP (misalnya stiker label, box kemasan, segel, jasa racik, atau overhead).
                    <strong>Total HPP Penuh = HPP Pembelian Dasar + Total Komponen HPP</strong>, dan otomatis digunakan dalam perhitungan margin &amp; Laporan Laba Rugi.
                  </div>

                  <div class="row mb-3">
                    <div class="col-md-4 mb-2">
                      <div class="p-3 bg-light rounded border">
                        <div class="small text-muted">HPP Pembelian Dasar</div>
                        <div class="font-weight-bold font-16" id="summary-base-cost">Rp {{ number_format($data['cost_price'], 0, ',', '.') }}</div>
                      </div>
                    </div>
                    <div class="col-md-4 mb-2">
                      <div class="p-3 bg-light rounded border">
                        <div class="small text-muted">{{ __('perfume.text_component_cost') }}</div>
                        <div class="font-weight-bold font-16 text-info" id="summary-component-cost">Rp {{ number_format($data['component_cost'], 0, ',', '.') }}</div>
                      </div>
                    </div>
                    <div class="col-md-4 mb-2">
                      <div class="p-3 rounded border" style="background: #eef2ff; border-color: #c7d2fe !important;">
                        <div class="small text-primary font-weight-bold">{{ __('perfume.text_full_cost') }}</div>
                        <div class="font-weight-bold font-16 text-primary" id="summary-full-cost">Rp {{ number_format($data['full_cost'], 0, ',', '.') }}</div>
                      </div>
                    </div>
                  </div>

                  <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table-cost-components">
                      <thead class="bg-light">
                        <tr>
                          <th style="min-width: 220px;">{{ __('perfume.col_cost_component') }}</th>
                          <th style="min-width: 110px;">{{ __('perfume.col_component_qty') }}</th>
                          <th style="min-width: 150px;">{{ __('perfume.col_component_unit_cost') }}</th>
                          <th style="min-width: 150px;">{{ __('perfume.col_component_subtotal') }}</th>
                          <th style="min-width: 180px;">{{ __('perfume.col_component_notes') }}</th>
                          <th width="60" class="text-center">Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="cost-components-rows">
                        @php $costRow = 0; @endphp
                        @if ($data['cost_component_lines']->isNotEmpty())
                          @foreach ($data['cost_component_lines'] as $cc)
                            <tr id="cost-row-{{ $costRow }}" class="cost-component-row">
                              <td>
                                <select name="cost_components[{{ $costRow }}][cost_component_id]" class="selectpicker form-control form-control-sm select-cost-component" data-container="body" data-width="100%" data-live-search="true" data-size="6" data-live-search-placeholder="Cari komponen HPP..." title="{{ __('perfume.text_select') }}" required>
                                  <option value="">{{ __('perfume.text_select') }}</option>
                                  @foreach ($cost_components as $comp)
                                    <option value="{{ $comp->id }}" data-default-cost="{{ $comp->default_cost }}" {{ (int) $cc->cost_component_id === (int) $comp->id ? 'selected' : '' }}>
                                      {{ $comp->name }} ({{ $comp->code }})
                                    </option>
                                  @endforeach
                                </select>
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="cost_components[{{ $costRow }}][quantity]" class="form-control form-control-sm input-cc-qty numeric-only" value="{{ $cc->quantity }}" required>
                              </td>
                              <td>
                                <input type="text" inputmode="decimal" autocomplete="off" name="cost_components[{{ $costRow }}][unit_cost]" class="form-control form-control-sm input-cc-unit-cost numeric-only" value="{{ $cc->unit_cost }}" required>
                              </td>
                              <td class="align-middle text-end font-weight-bold text-primary cc-subtotal-display">
                                Rp {{ number_format((float) $cc->subtotal, 0, ',', '.') }}
                              </td>
                              <td>
                                <input type="text" name="cost_components[{{ $costRow }}][notes]" class="form-control form-control-sm" value="{{ $cc->notes }}" placeholder="Keterangan opsional">
                              </td>
                              <td class="text-center">
                                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-target="#cost-row-{{ $costRow }}"><i class="fa fa-trash"></i></button>
                              </td>
                            </tr>
                            @php $costRow++; @endphp
                          @endforeach
                        @endif
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="6" class="text-end">
                            <button type="button" id="btn-open-quick-component" class="btn btn-outline-primary px-3 py-2 me-2" style="font-size: 14px; font-weight: 600;">
                              <i class="fa fa-plus-circle me-1"></i> {{ __('perfume.text_quick_add_cost_component') }}
                            </button>
                            <button type="button" id="btn-add-cost-component" class="btn btn-success px-3 py-2" style="font-size: 14px; font-weight: 600;">
                              <i class="fa fa-plus me-1"></i> {{ __('perfume.text_add_cost_component') }}
                            </button>
                          </td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
              </div>

              <!-- Form Submission Footer -->
              <div class="form-group text-end pt-4 mt-3 border-top">
                <button type="submit" id="button-submit" class="btn btn-primary px-4 py-2 font-weight-bold">
                  <i class="fa fa-save me-1"></i> Simpan Katalog Produk
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Cepat Master Komponen HPP -->
<div class="modal fade" id="modal-quick-cost-component" tabindex="-1" role="dialog" aria-labelledby="modalQuickCostComponentLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalQuickCostComponentLabel"><i class="fa fa-calculator me-1"></i> {{ __('perfume.text_quick_add_cost_component') }}</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="form-group mb-3">
          <label for="quick-cc-name" class="font-weight-bold">Nama Komponen Biaya <span class="text-danger">*</span></label>
          <input type="text" id="quick-cc-name" class="form-control" placeholder="Contoh: Box Hardbox Exclusive 50ml">
          <div class="invalid-feedback" id="error-quick-cc-name"></div>
        </div>
        <div class="form-group mb-3">
          <label for="quick-cc-type" class="font-weight-bold">Kategori Biaya</label>
          <select id="quick-cc-type" class="form-control">
            <option value="packaging">{{ __('perfume.cost_type_packaging') }}</option>
            <option value="material">{{ __('perfume.cost_type_material') }}</option>
            <option value="labor">{{ __('perfume.cost_type_labor') }}</option>
            <option value="overhead">{{ __('perfume.cost_type_overhead') }}</option>
          </select>
        </div>
        <div class="form-group mb-0">
          <label for="quick-cc-default-cost" class="font-weight-bold">Biaya Default per Unit (Rp)</label>
          <input type="text" inputmode="decimal" autocomplete="off" id="quick-cc-default-cost" class="form-control numeric-only" value="0">
          <div class="invalid-feedback" id="error-quick-cc-default-cost"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btn-save-quick-component">
          <i class="fa fa-save me-1"></i> Simpan Komponen
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  // SweetAlert2: gunakan Swal.fire() (swal() global tidak tersedia di v9+), fallback ke alert()
  const showAlert = (title, text, icon, thenFn) => {
    if (typeof Swal !== 'undefined' && Swal.fire) {
      Swal.fire({ icon: icon, title: title, text: text }).then(thenFn);
      return;
    }
    alert(title + '\n' + text);
    if (thenFn) thenFn();
  };

  let unitRow = {{ $unitRow }};
  let tierRow = {{ $tierRow }};
  let costRow = {{ $costRow }};
  let itemClassManuallyChanged = {{ !empty($data['primary_key']) ? 'true' : 'false' }};

  // Units list options cache for dynamic rows
  const unitListOptions = `
    @foreach ($units as $u)
      <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option>
    @endforeach
  `;
  const unitOptions = `<option value="">{{ __('perfume.text_select') }}</option>` + unitListOptions;
  const tierUnitOptions = `<option value="">Satuan Dasar</option>` + unitListOptions;

  let costComponentOptions = `<option value="">{{ __('perfume.text_select') }}</option>` + `
    @foreach ($cost_components as $comp)
      <option value="{{ $comp->id }}" data-default-cost="{{ $comp->default_cost }}">{{ e($comp->name) }} ({{ e($comp->code) }})</option>
    @endforeach
  `;

  function formatRupiah(value) {
    const num = Number(value) || 0;
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
  }

  // Kunci input harga & qty agar hanya menerima angka (dan satu titik desimal)
  function sanitizeNumericValue(raw) {
    let cleaned = String(raw || '').replace(/,/g, '.').replace(/[^0-9.]/g, '');
    const firstDot = cleaned.indexOf('.');
    if (firstDot !== -1) {
      cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
    }
    return cleaned;
  }

  $(document).on('keydown', '.numeric-only', function (e) {
    // Izinkan tombol navigasi & shortcut Ctrl/Cmd (A, C, V, X, Z, Y)
    if (
      e.ctrlKey || e.metaKey ||
      ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(e.key)
    ) {
      return;
    }

    // Izinkan satu pemisah desimal (titik atau koma -> dinormalisasi ke titik saat input)
    if (e.key === '.' || e.key === ',') {
      const current = String($(this).val() || '');
      if (current.includes('.')) {
        e.preventDefault();
      }
      return;
    }

    // Tolak semua selain digit 0-9
    if (!/^[0-9]$/.test(e.key)) {
      e.preventDefault();
    }
  });

  $(document).on('input', '.numeric-only', function () {
    const raw = String($(this).val() || '');
    const sanitized = sanitizeNumericValue(raw);
    if (raw !== sanitized) {
      $(this).val(sanitized);
    }
  });

  $(document).on('paste', '.numeric-only', function (e) {
    const clipboard = (e.originalEvent || e).clipboardData;
    if (!clipboard) {
      return;
    }
    e.preventDefault();
    const pasted = clipboard.getData('text');
    const el = this;
    const start = el.selectionStart || 0;
    const end = el.selectionEnd || 0;
    const current = String(el.value || '');
    const merged = current.slice(0, start) + pasted + current.slice(end);
    $(el).val(sanitizeNumericValue(merged)).trigger('input');
  });

  $(document).on('drop', '.numeric-only', function (e) {
    e.preventDefault();
  });

  // Inisialisasi seluruh select dengan bootstrap-select (selectpicker)
  $('#form-product .selectpicker').selectpicker();

  // Pastikan lebar selectpicker benar saat tab diaktifkan (Bootstrap 5)
  $('#productTabs [data-bs-toggle="tab"]').on('shown.bs.tab', function () {
    $('#form-product .selectpicker').selectpicker('refresh');
  });

  function showModalById(id) {
    const el = document.getElementById(id);
    if (!el) return;
    if (window.bootstrap && window.bootstrap.Modal) {
      window.bootstrap.Modal.getOrCreateInstance(el).show();
    } else {
      $(el).modal('show');
    }
  }

  function hideModalById(id) {
    const el = document.getElementById(id);
    if (!el) return;
    if (window.bootstrap && window.bootstrap.Modal) {
      window.bootstrap.Modal.getOrCreateInstance(el).hide();
    } else {
      $(el).modal('hide');
    }
  }

  // Auto-sync klasifikasi item dari jenis produk (untuk produk baru sebelum diubah manual)
  $('#input-item-class').on('changed.bs.select', function () {
    itemClassManuallyChanged = true;
  });

  // Sinkronisasi tampilan visual toggle Status Aktif
  $('#input-is-active').on('change', function () {
    const isActive = $(this).is(':checked');
    $('#status-toggle-wrapper').toggleClass('is-active', isActive);
    $('#badge-status-text')
      .toggleClass('badge-success', isActive)
      .toggleClass('badge-secondary', !isActive)
      .text(isActive ? @json(__('perfume.text_active')) : @json(__('perfume.text_inactive')));
    $('#icon-status-header')
      .toggleClass('fa-toggle-on text-success', isActive)
      .toggleClass('fa-toggle-off text-muted', !isActive);
    $('#status-toggle-title').text(isActive ? 'Produk Aktif' : 'Produk Nonaktif');
    $('#status-toggle-desc').text(
      isActive
        ? 'Tampil di katalog & siap ditransaksikan di POS / Grosir.'
        : 'Disembunyikan dari POS & transaksi baru.'
    );
  });

  $('#input-type').on('changed.bs.select', function () {
    if (itemClassManuallyChanged) {
      return;
    }
    const nextClass = $(this).val() === 'finished_perfume' ? 'finished_good' : 'raw_material';
    $('#input-item-class').selectpicker('val', nextClass);
    // Field kapasitas botol (ml) hanya relevan untuk produk bertipe botol.
    $('#group-capacity-ml').toggleClass('d-none', $(this).val() !== 'bottle');
  });

  // Hitung total komponen HPP & sinkronkan ringkasan + estimasi margin
  function recalculateCostSummary() {
    let componentTotal = 0;
    let activeRows = 0;

    $('#cost-components-rows .cost-component-row').each(function () {
      const $row = $(this);
      const qty = parseFloat($row.find('.input-cc-qty').val()) || 0;
      const unitCost = parseFloat($row.find('.input-cc-unit-cost').val()) || 0;
      const subtotal = Math.max(0, qty * unitCost);
      $row.find('.cc-subtotal-display').text(formatRupiah(subtotal));

      if ($row.find('.select-cost-component').val()) {
        activeRows++;
        componentTotal += subtotal;
      }
    });

    const baseCost = parseFloat($('#input-cost-price').val()) || 0;
    const fullCost = baseCost + componentTotal;

    $('#badge-cost-component-count').text(activeRows);
    $('#summary-base-cost').text(formatRupiah(baseCost));
    $('#summary-component-cost').text(formatRupiah(componentTotal));
    $('#summary-full-cost').text(formatRupiah(fullCost));
    $('#label-inline-full-cost').text(formatRupiah(fullCost));

    if (componentTotal > 0) {
      $('#badge-full-cost-info').show();
    } else {
      $('#badge-full-cost-info').hide();
    }

    calculateMargin(fullCost);
  }

  // Calculate live margin (menggunakan HPP Penuh = HPP Beli + Komponen HPP)
  function calculateMargin(overrideFullCost) {
    const baseCost = parseFloat($('#input-cost-price').val()) || 0;
    const cost = typeof overrideFullCost === 'number' ? overrideFullCost : baseCost;
    const retail = parseFloat($('#input-retail-price').val()) || 0;
    if (cost > 0 && retail > cost) {
      const margin = ((retail - cost) / retail) * 100;
      $('#badge-margin').text(margin.toFixed(1) + '% (Untung: Rp ' + Math.round(retail - cost).toLocaleString('id-ID') + ')').removeClass('text-danger').addClass('text-success');
    } else if (cost > 0 && retail < cost) {
      $('#badge-margin').text('Rugi! HPP lebih tinggi').removeClass('text-success').addClass('text-danger');
    } else {
      $('#badge-margin').text('0%').removeClass('text-danger text-success').addClass('text-primary');
    }
  }

  $('#input-cost-price, #input-retail-price').on('input change', recalculateCostSummary);
  recalculateCostSummary();

  // Olfactory notes live pyramid updates
  $('#input-top-notes').on('input', function() {
    $('#pyramid-top').text($(this).val() || '-');
  });
  $('#input-middle-notes').on('input', function() {
    $('#pyramid-middle').text($(this).val() || '-');
  });
  $('#input-base-notes').on('input', function() {
    $('#pyramid-base').text($(this).val() || '-');
  });

  // SKU Magic Generator
  $('#btn-generate-sku').on('click', function() {
    const type = $('#input-type').val();
    let prefix = 'PRD';
    if (type === 'fragrance_oil') prefix = 'BBT';
    else if (type === 'solvent') prefix = 'PLR';
    else if (type === 'bottle') prefix = 'BTL';
    else if (type === 'accessory') prefix = 'AKS';

    const rand = Math.floor(1000 + Math.random() * 9000);
    const sku = prefix + '-' + rand;
    $('#input-product-code').val(sku);
  });

  // Dynamic Multi-unit Rows
  $('#btn-add-unit').on('click', function() {
    const currentRow = unitRow;
    const html = `
      <tr id="unit-row-` + currentRow + `">
        <td>
          <select name="product_units[` + currentRow + `][unit_id]" class="selectpicker form-control form-control-sm" data-container="body" data-width="100%" data-live-search="true" data-size="6" data-live-search-placeholder="Cari satuan..." title="{{ __('perfume.text_select') }}" required>
            ` + unitOptions + `
          </select>
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="product_units[` + currentRow + `][multiplier]" class="form-control form-control-sm numeric-only" placeholder="1000" required>
        </td>
        <td>
          <input type="text" name="product_units[` + currentRow + `][barcode]" class="form-control form-control-sm" placeholder="Barcode / Kode">
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="product_units[` + currentRow + `][cost_price]" class="form-control form-control-sm numeric-only" placeholder="HPP Unit">
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="product_units[` + currentRow + `][retail_price]" class="form-control form-control-sm text-success font-weight-bold numeric-only" placeholder="Harga Jual">
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-target="#unit-row-` + currentRow + `"><i class="fa fa-trash"></i></button>
        </td>
      </tr>
    `;
    $('#product-units-rows').append(html);
    $('#unit-row-' + currentRow).find('.selectpicker').selectpicker();
    unitRow++;
  });

  // Dynamic Tier Pricing Rows
  $('#btn-add-tier').on('click', function() {
    const currentRow = tierRow;
    const html = `
      <tr id="tier-row-` + currentRow + `">
        <td>
          <select name="tier_prices[` + currentRow + `][unit_id]" class="selectpicker form-control form-control-sm" data-container="body" data-width="100%" data-live-search="true" data-size="6" data-live-search-placeholder="Cari satuan..." title="Satuan Dasar">
            ` + tierUnitOptions + `
          </select>
        </td>
        <td>
          <select name="tier_prices[` + currentRow + `][customer_type]" class="selectpicker form-control form-control-sm" data-container="body" data-width="100%" title="{{ __('perfume.col_customer_type') }}">
            <option value="all">{{ __('perfume.customer_type_all') }}</option>
            <option value="retail">{{ __('perfume.customer_type_retail') }}</option>
            <option value="reseller">{{ __('perfume.customer_type_reseller') }}</option>
            <option value="distributor">{{ __('perfume.customer_type_distributor') }}</option>
          </select>
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="tier_prices[` + currentRow + `][min_quantity]" class="form-control form-control-sm numeric-only" placeholder="50" required>
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="tier_prices[` + currentRow + `][max_quantity]" class="form-control form-control-sm numeric-only" placeholder="Maks. Qty">
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="tier_prices[` + currentRow + `][price]" class="form-control form-control-sm text-success font-weight-bold numeric-only" placeholder="Harga Grosir" required>
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-target="#tier-row-` + currentRow + `"><i class="fa fa-trash"></i></button>
        </td>
      </tr>
    `;
    $('#tier-prices-rows').append(html);
    $('#tier-row-' + currentRow).find('.selectpicker').selectpicker();
    tierRow++;
  });

  // Dynamic Cost Component Rows
  function addCostComponentRow(preselectId, preselectDefaultCost) {
    const currentRow = costRow;
    const html = `
      <tr id="cost-row-` + currentRow + `" class="cost-component-row">
        <td>
          <select name="cost_components[` + currentRow + `][cost_component_id]" class="selectpicker form-control form-control-sm select-cost-component" data-container="body" data-width="100%" data-live-search="true" data-size="6" data-live-search-placeholder="Cari komponen HPP..." title="{{ __('perfume.text_select') }}" required>
            ` + costComponentOptions + `
          </select>
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="cost_components[` + currentRow + `][quantity]" class="form-control form-control-sm input-cc-qty numeric-only" value="1" required>
        </td>
        <td>
          <input type="text" inputmode="decimal" autocomplete="off" name="cost_components[` + currentRow + `][unit_cost]" class="form-control form-control-sm input-cc-unit-cost numeric-only" value="` + (preselectDefaultCost !== undefined ? preselectDefaultCost : 0) + `" required>
        </td>
        <td class="align-middle text-end font-weight-bold text-primary cc-subtotal-display">
          Rp 0
        </td>
        <td>
          <input type="text" name="cost_components[` + currentRow + `][notes]" class="form-control form-control-sm" placeholder="Keterangan opsional">
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-target="#cost-row-` + currentRow + `"><i class="fa fa-trash"></i></button>
        </td>
      </tr>
    `;
    $('#cost-components-rows').append(html);
    const $newSelect = $('#cost-row-' + currentRow).find('.selectpicker');
    $newSelect.selectpicker();
    if (preselectId) {
      $newSelect.selectpicker('val', String(preselectId));
    }
    costRow++;
    recalculateCostSummary();
  }

  $('#btn-add-cost-component').on('click', function() {
    addCostComponentRow();
  });

  // Auto-isi biaya default saat komponen dipilih
  $(document).on('changed.bs.select', '.select-cost-component', function() {
    const $row = $(this).closest('.cost-component-row');
    const defaultCost = parseFloat($(this).find('option:selected').data('default-cost'));
    if (!isNaN(defaultCost)) {
      $row.find('.input-cc-unit-cost').val(defaultCost);
    }
    recalculateCostSummary();
  });

  $(document).on('input change', '.input-cc-qty, .input-cc-unit-cost', function() {
    recalculateCostSummary();
  });

  // Quick-add Master Komponen HPP
  $('#btn-open-quick-component').on('click', function() {
    $('#quick-cc-name').val('').removeClass('is-invalid');
    $('#quick-cc-default-cost').val('0').removeClass('is-invalid');
    $('#error-quick-cc-name, #error-quick-cc-default-cost').text('');
    showModalById('modal-quick-cost-component');
  });

  $('#btn-save-quick-component').on('click', function() {
    const $btn = $(this);
    $('#quick-cc-name, #quick-cc-default-cost').removeClass('is-invalid');
    $('#error-quick-cc-name, #error-quick-cc-default-cost').text('');

    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...');

    $.ajax({
      url: "{{ route('cost-components.quick-store') }}",
      type: "POST",
      data: {
        _token: "{{ csrf_token() }}",
        name: $('#quick-cc-name').val(),
        type: $('#quick-cc-type').val(),
        default_cost: $('#quick-cc-default-cost').val()
      },
      dataType: "json",
      success: function(res) {
        if (res.component) {
          const c = res.component;
          const escName = $('<div>').text(c.name).html();
          const escCode = $('<div>').text(c.code).html();
          const optionHtml = `<option value="${c.id}" data-default-cost="${c.default_cost}">${escName} (${escCode})</option>`;
          costComponentOptions += optionHtml;
          $('#cost-components-rows .select-cost-component').each(function() {
            $(this).append(optionHtml).selectpicker('refresh');
          });
          hideModalById('modal-quick-cost-component');
          addCostComponentRow(c.id, c.default_cost);
        }
      },
      error: function(xhr) {
        const errors = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : {};
        if (errors.name) {
          $('#quick-cc-name').addClass('is-invalid');
          $('#error-quick-cc-name').text(errors.name);
        }
        if (errors.default_cost) {
          $('#quick-cc-default-cost').addClass('is-invalid');
          $('#error-quick-cc-default-cost').text(errors.default_cost);
        }
        if (!errors.name && !errors.default_cost) {
          showAlert('Error', 'Gagal menambahkan komponen HPP baru.', 'error');
        }
      },
      complete: function() {
        $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Simpan Komponen');
      }
    });
  });

  // Remove Dynamic Rows
  $(document).on('click', '.btn-remove-row', function() {
    const target = $(this).data('target');
    $(target).remove();
    recalculateCostSummary();
  });

  // Image File Manager
  function openFileManager(thumbId, inputId) {
    $('#modal-image').remove();
    $.ajax({
      url: "{{ route('filemanager') }}?target=" + inputId + "&thumb=" + thumbId,
      dataType: 'html',
      success: function(html) {
        $('body').append('<div id="modal-image" class="modal fade" tabindex="-1">' + html + '</div>');
        showModalById('modal-image');
      }
    });
  }

  $('#button-choose-image, #thumb-image').on('click', function(e) {
    e.preventDefault();
    openFileManager('thumb-image', 'input-image');
  });

  $('#button-clear-image').on('click', function(e) {
    e.preventDefault();
    const $img = $('#thumb-image img');
    $img.attr('src', $img.data('placeholder'));
    $('#input-image').val('');
  });

  // AJAX Form Save
  $('#form-product').on('submit', function(e) {
    e.preventDefault();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    const btn = $('#button-submit');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan Produk...');

    $.ajax({
      url: $(this).attr('action'),
      type: "POST",
      data: $(this).serialize(),
      dataType: "json",
      success: function(res) {
        if (res.error && Object.keys(res.error).length > 0) {
          $.each(res.error, function(field, msg) {
            const $input = $('#input-' + field.replace(/_/g, '-'));
            $input.addClass('is-invalid');
            // Tampilkan status invalid pada tombol bootstrap-select
            $input.closest('.bootstrap-select').find('.dropdown-toggle').addClass('is-invalid');
            $('#error-' + field).text(msg);
          });
          $('#form-product .selectpicker').selectpicker('refresh');
          if (res.error.general) {
            showAlert('Peringatan', res.error.general, 'warning');
          } else {
            // Activate general tab if basic fields have errors
            const generalTabEl = document.getElementById('general-tab');
            if (generalTabEl && window.bootstrap && window.bootstrap.Tab) {
              window.bootstrap.Tab.getOrCreateInstance(generalTabEl).show();
            } else {
              $('#general-tab').tab('show');
            }
            showAlert('Periksa Kembali Data', 'Terdapat isian yang belum lengkap atau tidak valid.', 'warning');
          }
        } else if (res.success) {
          showAlert('Berhasil!', res.success, 'success', function() {
            window.location.href = res.redirect;
          });
        }
      },
      error: function(xhr) {
        showAlert('Error', 'Terjadi kesalahan sistem saat menyimpan data produk.', 'error');
      },
      complete: function() {
        btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Simpan Katalog Produk');
      }
    });
  });
});
</script>
@endpush
