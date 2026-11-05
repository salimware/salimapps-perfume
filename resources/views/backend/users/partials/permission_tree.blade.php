<ul class="submain list-unstyled ms-3 ps-2 border-start">
  @foreach ($permissions as $perm)
    <li class="my-1">
      <div class="form-check">
        <input class="form-check-input perm-checkbox" type="checkbox" id="input-{{ $perm['id'] }}" name="permissions[]" value="{{ $perm['id'] }}"
          {{ !empty($perm['checked']) ? 'checked' : '' }}>
        <label class="form-check-label user-select-none" for="input-{{ $perm['id'] }}">
          <i class="fa-solid fa-folder font-12 text-muted me-1"></i> {{ $perm['name'] }}
        </label>
      </div>
      @if (!empty($perm['children']))
        @include('backend.users.partials.permission_tree', ['permissions' => $perm['children']])
      @endif
    </li>
  @endforeach
</ul>
