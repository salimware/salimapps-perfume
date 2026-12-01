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
  /* Selectpicker di dalam tabel multi-unit & tier price */
  #table-product-units .bootstrap-select,
  #table-tier-prices .bootstrap-select {
    width: 100% !important;
    min-width: 0;
  }
  #table-product-units .bootstrap-select > .dropdown-toggle,
  #table-tier-prices .bootstrap-select > .dropdown-toggle {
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
              <a href="{{ route('products') }}" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Kembali ke Katalog
              </a>
            </div>
          </div>

          <div class="ibox-body">
            <form id="form-product" action="{{ route('products.save') }}" method="POST">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">

              <!-- Navigation Tabs -->
              <ul class="nav nav-tabs mb-4" id="productTabs" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active font-weight-bold" id="general-tab" data-toggle="tab" href="#tab-general" role="tab">
                    <i class="fa fa-info-circle me-1"></i> {{ __('perfume.tab_general') }}
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link font-weight-bold" id="scent-tab" data-toggle="tab" href="#tab-scent" role="tab">
                    <i class="fa fa-sparkles me-1 text-warning"></i> {{ __('perfume.tab_scent_notes') }}
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link font-weight-bold" id="units-tab" data-toggle="tab" href="#tab-units" role="tab">
                    <i class="fa fa-boxes-stacked me-1 text-info"></i> {{ __('perfume.tab_multi_units') }}
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link font-weight-bold" id="tiers-tab" data-toggle="tab" href="#tab-tiers" role="tab">
                    <i class="fa fa-tags me-1 text-success"></i> {{ __('perfume.tab_tier_prices') }}
                  </a>
                </li>
              </ul>

              <div class="tab-content" id="productTabsContent">
                <!-- TAB 1: INFORMASI UMUM -->
                <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
                  <div class="row">
                    <!-- Left Column -->
                    <div class="col-lg-8 col-md-12">
                      <div class="row">
                        <div class="col-md-5 mb-3">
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

                        <div class="col-md-7 mb-3">
                          <div class="form-group">
                            <label for="input-name" class="font-weight-bold">{{ __('perfume.entry_product_name') }} <span class="text-danger">*</span></label>
                            <input type="text" id="input-name" name="name" class="form-control" value="{{ $data['name'] }}" placeholder="Baccarat Rouge 540 (Luzi)" required>
                            <div class="invalid-feedback" id="error-name"></div>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-4 mb-3">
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

                        <div class="col-md-4 mb-3">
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

                        <div class="col-md-4 mb-3">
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
                              <input type="number" step="any" id="input-cost-price" name="cost_price" class="form-control" value="{{ $data['cost_price'] }}" placeholder="0">
                            </div>
                            <div class="invalid-feedback" id="error-cost_price"></div>
                          </div>
                        </div>

                        <div class="col-md-3 mb-2">
                          <div class="form-group mb-0">
                            <label for="input-retail-price" class="font-weight-bold">{{ __('perfume.entry_retail_price') }}</label>
                            <div class="input-group">
                              <span class="input-group-text bg-white">Rp</span>
                              <input type="number" step="any" id="input-retail-price" name="retail_price" class="form-control text-success font-weight-bold" value="{{ $data['retail_price'] }}" placeholder="0">
                            </div>
                            <div class="invalid-feedback" id="error-retail_price"></div>
                          </div>
                        </div>

                        <div class="col-md-3 mb-2">
                          <div class="form-group mb-0">
                            <label class="font-weight-bold text-muted">Estimasi Margin</label>
                            <div id="badge-margin" class="font-14 font-weight-bold mt-2 text-primary">0%</div>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-stock-quantity" class="font-weight-bold">{{ __('perfume.entry_stock') }}</label>
                            <input type="number" step="any" id="input-stock-quantity" name="stock_quantity" class="form-control" value="{{ $data['stock_quantity'] }}">
                            <small class="text-muted">Jumlah fisik stok dalam satuan dasar.</small>
                            <div class="invalid-feedback" id="error-stock_quantity"></div>
                          </div>
                        </div>

                        <div class="col-md-6 mb-3">
                          <div class="form-group">
                            <label for="input-min-stock-alert" class="font-weight-bold">{{ __('perfume.entry_min_stock') }}</label>
                            <input type="number" step="any" id="input-min-stock-alert" name="min_stock_alert" class="form-control" value="{{ $data['min_stock_alert'] }}">
                            <small class="text-muted">Peringatan otomatis saat stok di bawah batas ini.</small>
                            <div class="invalid-feedback" id="error-min_stock_alert"></div>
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
                        <div class="card-header bg-white font-weight-bold">
                          <i class="fa fa-toggle-on me-1"></i> {{ __('perfume.entry_status') }}
                        </div>
                        <div class="card-body">
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_active" id="status-1" value="1" {{ $data['is_active'] == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="status-1">{{ __('perfume.text_active') }}</label>
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_active" id="status-0" value="0" {{ $data['is_active'] == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="status-0">{{ __('perfume.text_inactive') }}</label>
                          </div>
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
                                <input type="number" step="any" name="product_units[{{ $unitRow }}][multiplier]" class="form-control form-control-sm" value="{{ $pu->multiplier }}" placeholder="1000" required>
                              </td>
                              <td>
                                <input type="text" name="product_units[{{ $unitRow }}][barcode]" class="form-control form-control-sm" value="{{ $pu->barcode }}" placeholder="KLG-1000">
                              </td>
                              <td>
                                <input type="number" step="any" name="product_units[{{ $unitRow }}][cost_price]" class="form-control form-control-sm" value="{{ $pu->cost_price }}" placeholder="1350000">
                              </td>
                              <td>
                                <input type="number" step="any" name="product_units[{{ $unitRow }}][retail_price]" class="form-control form-control-sm text-success font-weight-bold" value="{{ $pu->retail_price }}" placeholder="2500000">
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
                                <input type="number" step="any" name="tier_prices[{{ $tierRow }}][min_quantity]" class="form-control form-control-sm" value="{{ $tp->min_quantity }}" placeholder="50" required>
                              </td>
                              <td>
                                <input type="number" step="any" name="tier_prices[{{ $tierRow }}][max_quantity]" class="form-control form-control-sm" value="{{ $tp->max_quantity }}" placeholder="Kosongkan jika tak terbatas">
                              </td>
                              <td>
                                <input type="number" step="any" name="tier_prices[{{ $tierRow }}][price]" class="form-control form-control-sm text-success font-weight-bold" value="{{ $tp->price }}" placeholder="2800" required>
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
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  let unitRow = {{ $unitRow }};
  let tierRow = {{ $tierRow }};

  // Units list options cache for dynamic rows
  const unitListOptions = `
    @foreach ($units as $u)
      <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option>
    @endforeach
  `;
  const unitOptions = `<option value="">{{ __('perfume.text_select') }}</option>` + unitListOptions;
  const tierUnitOptions = `<option value="">Satuan Dasar</option>` + unitListOptions;

  // Inisialisasi seluruh select dengan bootstrap-select (selectpicker)
  $('#form-product .selectpicker').selectpicker();

  // Pastikan lebar selectpicker benar saat tab diaktifkan
  $('#productTabs a[data-toggle="tab"]').on('shown.bs.tab', function () {
    $('#form-product .selectpicker').selectpicker('refresh');
  });

  // Calculate live margin
  function calculateMargin() {
    const cost = parseFloat($('#input-cost-price').val()) || 0;
    const retail = parseFloat($('#input-retail-price').val()) || 0;
    if (cost > 0 && retail > cost) {
      const margin = ((retail - cost) / retail) * 100;
      $('#badge-margin').text(margin.toFixed(1) + '% (Untung: Rp ' + (retail - cost).toLocaleString('id-ID') + ')').removeClass('text-danger').addClass('text-success');
    } else if (cost > 0 && retail < cost) {
      $('#badge-margin').text('Rugi! HPP lebih tinggi').removeClass('text-success').addClass('text-danger');
    } else {
      $('#badge-margin').text('0%').removeClass('text-danger text-success').addClass('text-primary');
    }
  }

  $('#input-cost-price, #input-retail-price').on('input change', calculateMargin);
  calculateMargin();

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
          <input type="number" step="any" name="product_units[` + currentRow + `][multiplier]" class="form-control form-control-sm" placeholder="1000" required>
        </td>
        <td>
          <input type="text" name="product_units[` + currentRow + `][barcode]" class="form-control form-control-sm" placeholder="Barcode / Kode">
        </td>
        <td>
          <input type="number" step="any" name="product_units[` + currentRow + `][cost_price]" class="form-control form-control-sm" placeholder="HPP Unit">
        </td>
        <td>
          <input type="number" step="any" name="product_units[` + currentRow + `][retail_price]" class="form-control form-control-sm text-success font-weight-bold" placeholder="Harga Jual">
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
          <input type="number" step="any" name="tier_prices[` + currentRow + `][min_quantity]" class="form-control form-control-sm" placeholder="50" required>
        </td>
        <td>
          <input type="number" step="any" name="tier_prices[` + currentRow + `][max_quantity]" class="form-control form-control-sm" placeholder="Maks. Qty">
        </td>
        <td>
          <input type="number" step="any" name="tier_prices[` + currentRow + `][price]" class="form-control form-control-sm text-success font-weight-bold" placeholder="Harga Grosir" required>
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

  // Remove Dynamic Rows
  $(document).on('click', '.btn-remove-row', function() {
    const target = $(this).data('target');
    $(target).remove();
  });

  // Image File Manager
  function openFileManager(thumbId, inputId) {
    $('#modal-image').remove();
    $.ajax({
      url: "{{ route('filemanager') }}?target=" + inputId + "&thumb=" + thumbId,
      dataType: 'html',
      success: function(html) {
        $('body').append('<div id="modal-image" class="modal">' + html + '</div>');
        $('#modal-image').modal('show');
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
            swal('Peringatan', res.error.general, 'warning');
          } else {
            // Activate general tab if basic fields have errors
            $('#general-tab').tab('show');
            swal('Periksa Kembali Data', 'Terdapat isian yang belum lengkap atau tidak valid.', 'warning');
          }
        } else if (res.success) {
          swal('Berhasil!', res.success, 'success').then(function() {
            window.location.href = res.redirect;
          });
        }
      },
      error: function(xhr) {
        swal('Error', 'Terjadi kesalahan sistem saat menyimpan data produk.', 'error');
      },
      complete: function() {
        btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Simpan Katalog Produk');
      }
    });
  });
});
</script>
@endpush
