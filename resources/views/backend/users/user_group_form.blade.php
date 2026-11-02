@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card">
      <div class="card-body">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            @foreach ($breadcrumbs as $breadcrumb)
            @if ($breadcrumb['href'] !== '')
            <li class="breadcrumb-item">
              <a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a>
            </li>
            @else
            <li class="breadcrumb-item">{{ $breadcrumb['icon'] }} {{ $breadcrumb['text'] }}</li>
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
            <div class="ml-auto">
              <button type="button" id="button-back" data-toggle="tooltip" title="Back" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-reply"></i></button>
            </div>
          </div>
          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-usergroup">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">
              <div class="form-group row align-items-center">
                <label class="col-sm-2 control-label" for="input-name">{{ __('usergroup.entry_name') }}</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-user font-16"></i>
                    </div>
                    <input type="text" name="user_group_name" value="{{ $data['user_group_name'] }}" placeholder="{{ __('usergroup.entry_name') }}" id="input-name" class="form-control"/>
                  </div>
                </div>
              </div>
              <hr>
              <div class="card">
                <div id="input-permissions" class="ul-list card-body">
                  <legend>{{ __('usergroup.entry_access') }}</legend>
                  <ul class="main" id="treeList">
                    <li>
                      <input type="checkbox" name="main" id="input-permission">
                      <label for="input-permission">{{ __('usergroup.entry_list') }}</label>
                      @include('backend.users.partials.permission_tree', ['permissions' => $permissions])
                    </li>
                  </ul>
                </div>
                {{-- <div id="input-permissions" class="ul-list card-body">
                  <legend>{{ __('usergroup.entry_access') }}</legend>
                  <ul class="main" id="treeList">
                    <li>
                      <input type="checkbox" name="main" id="input-permission" >
                      <label for="input-permission">{{ __('usergroup.entry_list') }}</label>
                      <ul class="submain">
                        @foreach ($permissions as $permission)
                        <li>
                          <input type="checkbox" id="input-{{ $permission['id'] }}" name="permissions[]" value="{{ $permission['id'] }}">
                          <label for="input-{{ $permission['id'] }}">{{ $permission['name'] }}</label>
                          @if ($permission['children'])
                          <ul class="submain">
                            @foreach ($permission['children'] as $child_1)
                            <li>
                              <input type="checkbox" id="input-{{ $child_1['id'] }}" name="permissions[]" value="{{ $child_1['id'] }}">
                              <label for="input-{{ $child_1['id'] }}">{{ $child_1['name'] }}</label>
                            </li>
                            @endforeach
                          </ul>
                          @endif
                        </li>
                        @endforeach
                      </ul>
                    </li>
                  </ul>
                </div> --}}
              </div>
            </form>
            <hr>
            <div class="form-group row">
              <div class="col-sm-12 ml-sm-auto">
                <button id="button-save" data-toggle="tooltip" title="{{ __('usergroup.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-info" type="button">{{ __('usergroup.button_save') }}</button>
                <button id="button-cancel" data-toggle="tooltip" title="{{ __('usergroup.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger" type="button">{{ __('usergroup.button_cancel') }}</button>
              </div>
            </div>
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

    $.ajax({
      url: '{{ route("usergroup.permission") }}',
      type: 'post',
      data: 'primary_key=' + $('input[name=primary_key]').val(),
      dataType: 'json',
      success: function(response) {
        response.permissions.forEach(permission => {
          let checkbox = $('#input-' + permission.id);
          if (checkbox.length) {
            checkbox.prop('checked', permission.checked);
          }
          if (permission.children) {
            permission.children.forEach(child => {
              let childCheckbox = $('#input-' + child.id);
              if (childCheckbox.length) {
                childCheckbox.prop('checked', child.checked);
              }
            });
          }
        });

        updateParentCheckboxes();
      }
    });

    function updateParentCheckboxes() {
      $('#treeList :checkbox').each(function () {
        let $this = $(this);
        if ($this.prop('checked')) {
          $this.parentsUntil('#treeList', 'ul').siblings(':checkbox').prop('checked', true);
        }
      });
    }

    $('#treeList').on('change', ':checkbox', function () {
      let isChecked = $(this).prop('checked');

      $(this).siblings('ul').find(':checkbox').prop('checked', isChecked);

      if (isChecked) {
        $(this).parentsUntil('#treeList', 'ul').siblings(':checkbox').prop('checked', true);
      } else {
        updateParentStatus($(this));
      }
    });

    function updateParentStatus(childCheckbox) {
      let parentUl = childCheckbox.closest('ul').parent(); 
      let parentCheckbox = parentUl.children('input[type="checkbox"]');

      if (parentCheckbox.length) {
        let allChildrenUnchecked = parentUl.find('ul :checkbox:checked').length === 0;
        if (allChildrenUnchecked) {
          parentCheckbox.prop('checked', false);
          updateParentStatus(parentCheckbox);
        }
      }
    }
  });

  $('#button-save').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("usergroup.save") }}',
      type: 'post',
      data: $('#form-usergroup').serialize(),
      dataType: 'json',
      beforeSend: function() {
        button.html(button.attr("data-loading-text"));
        button.prop('disabled', true);
      },
      complete: function() {
        button.html(last);
        button.prop('disabled', false);
      },
      success: function(json) {
        $('#div-warning').remove();
        $('.alert-dismissible, .text-danger').remove();
        $('.form-group').removeClass('has-error');

        if (json['status'] == 'error') {
          if (json['message']) {
            $('#form-usergroup').prepend(`
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().hasClass('input-group-icon')) {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else if (element.hasClass('ul-list')) {
              $(element).after('<div class="text-danger pl-2 pb-2">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-usergroup').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            window.location.href = "{{ route('usergroup') }}";
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-usergroup').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + thrownError + `</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `);
      }
    });
  });

  $('#button-back').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('usergroup') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

  $('#button-cancel').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('usergroup') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

</script>

@endpush