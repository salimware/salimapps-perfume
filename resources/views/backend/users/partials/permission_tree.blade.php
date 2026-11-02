<ul class="submain">
  @foreach ($permissions as $perm)
    <li>
      <input type="checkbox" id="input-{{ $perm['id'] }}" name="permissions[]" value="{{ $perm['id'] }}"
        {{ !empty($perm['checked']) ? 'checked' : '' }}>
      <label for="input-{{ $perm['id'] }}">{{ $perm['name'] }}</label>
      @if (!empty($perm['children']))
        @include('backend.users.partials.permission_tree', ['permissions' => $perm['children']])
      @endif
    </li>
  @endforeach
</ul>