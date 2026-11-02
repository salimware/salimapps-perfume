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
              {{-- <button type="button" id="button-back" data-toggle="tooltip" title="Back" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-reply"></i></button> --}}
            </div>
          </div>
          <div class="ibox-body">
            <form action="#" method="post" enctype="multipart/form-data" id="form-broadcast">
              @csrf
              <div class="form-group row">
                <label class="col-sm-2 control-label mb-2" for="input-template">{{ __('email.entry_template') }}</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-tag font-16"></i>
                    </div>
                    <select name="template_id" id="input-template" class="selectpicker input-group-btn form-control" data-live-search="true">
                      <option value="0">{{ __('email.entry_select_template') }}</option>
                      @foreach ($templates as $template)
                      <option value="{{ $template->template_id }}">{{ $template->template_name  }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <hr>
              <div class="form-group row">
                <label class="col-sm-2 control-label mb-2" for="input-customer">{{ __('email.entry_customer') }}</label>
                <div class="col-sm-10">
                  <div class="input-group-icon">
                    <div class="input-icon">
                      <i class="fa fa-users font-16"></i>
                    </div>
                    <select name="customer_id[]" id="input-customer" class="selectpicker input-group-btn form-control" data-live-search="true" multiple data-selected-text-format="count" data-actions-box="true" data-show-subtext="true">
                      @foreach ($customers as $customer)
                      <option value="{{ $customer->customer_id }}" data-subtext="{{ $customer->email }}">{{ $customer->customer_name  }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
            </form>
            <hr>
            <div class="form-group row">
              <div class="col-sm-12 ml-sm-auto">
                <button id="button-broadcast" data-toggle="tooltip" title="{{ __('email.button_broadcast') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-info" type="button">{{ __('email.button_broadcast') }}</button>
                <button id="button-cancel" data-toggle="tooltip" title="{{ __('email.button_cancel') }}" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger" type="button">{{ __('email.button_cancel') }}</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')

<style type="text/css">
  
  

</style>

@endpush

@push('scripts')

<script type="text/javascript">

  $(document).ready(function() {
    
  });

  $('#button-broadcast').on('click', function() {
    var button = $(this);
    var last = button.html();
    var html = '';

    $.ajax({
      url: '{{ route("broadcast.submit") }}',
      type: 'post',
      data: $('#form-broadcast').serialize(),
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
            $('#form-broadcast').prepend(`
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          for (i in json['error']) {
            var element = $('#input-' + i.replace('_', '-'));

            if ($(element).parent().parent().hasClass('input-group-icon')) {
              $(element).parent().parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            } else {
              $(element).parent().after('<div class="text-danger">' + json['error'][i] + '</div>');
            }
          }

          $('.text-danger').parent().parent().addClass('has-error');
          $('#form-broadcast').removeClass('has-error');
        } else {
          Swal.fire({
            icon: "success",
            title: json['message'],
            showConfirmButton: false,
            timer: 1500
          }).then((result) => {
            
          });
        }
      },
      error: function(xhr, ajaxOptions, thrownError) {
        $('#div-warning').remove();
        $('#form-page').prepend(
          `<div id="div-warning" class="alert alert-danger alert-dismissable fade show">
          <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>
          Warning!</strong>` + thrownError + `</div>`);
      }
    });
  });

  $('#button-back').on('click', function(event) {
    var button = $(this);
    var last = button.html();

    button.html(button.attr("data-loading-text"));
    button.prop('disabled', true);

    setTimeout(function () { 
      location = "{{ route('email') }}";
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
      location = "{{ route('email') }}";
      button.html(last);
      button.prop('disabled', false);
    }, 300);
  });

</script>

@endpush