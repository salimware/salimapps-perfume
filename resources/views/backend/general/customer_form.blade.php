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
            <form action="#" method="post" enctype="multipart/form-data" id="form-customer">
              @csrf
              <input type="hidden" name="primary_key" value="{{ $data['primary_key'] }}">
              <div class="form-group row align-items-center">
                <label class="col-sm-2 control-label" for="input-name">{{ __('customer.entry_name') }}</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-user font-16"></i>
                    </div>
                    <input type="text" name="customer_name" value="{{ $data['customer_name'] }}" placeholder="{{ __('customer.entry_name') }}" id="input-name" class="form-control"/>
                  </div>
                </div>
              </div>
              <hr>
              <div class="form-group row align-items-center">
                <label class="col-sm-2 control-label" for="input-email">{{ __('customer.entry_email') }}</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-envelope font-16"></i>
                    </div>
                    <input type="text" name="email" value="{{ $data['email'] }}" placeholder="{{ __('customer.entry_email') }}" id="input-email" class="form-control"/>
                  </div>
                </div>
              </div>
              <hr>
              <div class="form-group row align-items-center">
                <label class="col-sm-2 control-label" for="input-phone">{{ __('customer.entry_phone') }}</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-phone font-16"></i>
                    </div>
                    <input type="text" name="phone" value="{{ $data['phone'] }}" placeholder="{{ __('customer.entry_phone') }}" id="input-phone" class="form-control"/>
                  </div>
                </div>
              </div>
              <hr>
              <div class="form-group row">
                <label class="col-sm-2 control-label" for="input-address">{{ __('customer.entry_address') }}</label>
                <div class="col-sm-10">
                  <textarea id="input-address" name="address" class="form-control" rows="5" placeholder="{{ __('customer.entry_address') }}">{{ $data['address'] }}</textarea>
                </div>
              </div>
              <hr>
              <div class="form-group row align-items-center">
                <label class="col-sm-2 control-label" for="input-status">{{ __('customer.entry_status') }}</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-cog font-16"></i>
                    </div>
                    <select name="status" id="input-status" class="form-select">
                      @if ($data['status'] == 1)
                      <option value="0">{{ __('customer.entry_not_active') }}</option>
                      <option value="1" selected="selected">{{ __('customer.entry_active') }}</option>
                      @else
                      <option value="0" selected="selected">{{ __('customer.entry_not_active') }}</option>
                      <option value="1">{{ __('customer.entry_active') }}</option>
                      @endif
                    </select>
                  </div>
                </div>
              </div>
              <hr>
              <div class="form-group row">
                <label class="col-sm-2 control-label" for="input-image">{{ __('customer.entry_image') }}</label>
                <div class="col-sm-10">
                  <a href="javascript:void(0);" id="thumb-image" data-bs-toggle="image">
                    <img src="{{ $data['thumb'] }}" class="img-fluid img-thumbnail" width="150px" height="150px" alt="" title="" data-placeholder="{{ $data['placeholder'] }}" />
                  </a>
                  <input type="hidden" name="image" value="{{ $data['image'] }}" id="input-image"/>
                </div>
              </div>
            </form>
            <hr>
            <div class="form-group row">
              <div class="col-sm-12 ml-sm-auto">
                <button id="button-save" data-toggle="tooltip" title="{{ __('customer.button_save') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-info" type="button">{{ __('customer.button_save') }}</button>
                <button id="button-cancel" data-toggle="tooltip" title="{{ __('customer.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger" type="button">{{ __('customer.button_cancel') }}</button>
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

  });

  $('#button-save').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("customers.save") }}',
      type: 'post',
      data: $('#form-customer').serialize(),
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
            $('#form-customer').prepend(`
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
          $('#form-customer').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            window.location.href = "{{ route('customers') }}";
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-customer').prepend(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + xhr.responseText + `</div>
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
      location = "{{ route('customers') }}";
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
      location = "{{ route('customers') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

</script>

@endpush