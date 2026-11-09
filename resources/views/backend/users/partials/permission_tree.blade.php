@php $level = $level ?? 1; @endphp

@if ($level === 1)
<div class="permission-tree-root">
  @foreach ($permissions as $perm)
    <div class="permission-module-card card border mb-3 overflow-hidden shadow-sm" data-module="{{ strtolower($perm['name']) }}">
      <div class="card-header bg-light py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
          <input class="form-check-input perm-checkbox perm-parent-checkbox m-0" type="checkbox" id="input-{{ $perm['id'] }}" name="permissions[]" value="{{ $perm['id'] }}" {{ !empty($perm['checked']) ? 'checked' : '' }} style="cursor: pointer;">
          <label class="form-check-label fw-bold text-dark user-select-none mb-0 font-14" for="input-{{ $perm['id'] }}" style="cursor: pointer;">
            <i class="fa {{ !empty($perm['icon']) ? $perm['icon'] : 'fa-folder' }} text-primary me-1"></i>
            {{ $perm['name'] }}
          </label>
        </div>
        @if (!empty($perm['children']))
          <div class="d-flex align-items-center gap-1">
            <span class="badge bg-secondary font-11 perm-module-badge">0 / {{ count($perm['children']) }} Terpilih</span>
            <button type="button" class="btn btn-xs btn-outline-primary btn-module-check py-0 px-2 font-11" title="Pilih Semua Sub-modul">
              <i class="fa fa-check me-1"></i> Semua
            </button>
            <button type="button" class="btn btn-xs btn-outline-secondary btn-module-uncheck py-0 px-2 font-11" title="Batal Pilih Sub-modul">
              <i class="fa fa-times me-1"></i> Batal
            </button>
            <button type="button" class="btn btn-xs btn-link text-muted p-0 ms-1 btn-toggle-collapse" title="Buka/Tutup Modul">
              <i class="fa-solid fa-chevron-down font-12"></i>
            </button>
          </div>
        @endif
      </div>
      @if (!empty($perm['children']))
        <div class="card-body p-3 perm-collapse-body bg-white border-top">
          @include('backend.users.partials.permission_tree', ['permissions' => $perm['children'], 'level' => 2])
        </div>
      @endif
    </div>
  @endforeach
</div>
@else
<ul class="submain list-unstyled ms-3 ps-2 border-start">
  @foreach ($permissions as $perm)
    <li class="my-2 perm-tree-item" data-perm-name="{{ strtolower($perm['name']) }}">
      <div class="d-flex align-items-center justify-content-between py-1 px-2 rounded hover-bg-light">
        <div class="form-check mb-0">
          <input class="form-check-input perm-checkbox" type="checkbox" id="input-{{ $perm['id'] }}" name="permissions[]" value="{{ $perm['id'] }}"
            {{ !empty($perm['checked']) ? 'checked' : '' }} style="cursor: pointer;">
          <label class="form-check-label user-select-none font-13 text-dark mb-0" for="input-{{ $perm['id'] }}" style="cursor: pointer;">
            <i class="fa {{ !empty($perm['icon']) ? $perm['icon'] : 'fa-circle-dot font-10' }} text-muted me-1"></i>
            {{ $perm['name'] }}
          </label>
        </div>
        @if (!empty($perm['children']))
          <div class="btn-group btn-group-xs">
            <button type="button" class="btn btn-xs btn-outline-primary btn-branch-check py-0 px-1 font-10" title="Pilih Semua Sub-item"><i class="fa fa-check"></i></button>
            <button type="button" class="btn btn-xs btn-outline-secondary btn-branch-uncheck py-0 px-1 font-10" title="Batal Pilih Sub-item"><i class="fa fa-times"></i></button>
          </div>
        @endif
      </div>
      @if (!empty($perm['children']))
        @include('backend.users.partials.permission_tree', ['permissions' => $perm['children'], 'level' => $level + 1])
      @endif
    </li>
  @endforeach
</ul>
@endif
