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
          </div>
          <div class="ibox-body" id="body-box">
            <form class="form-horizontal">
              @csrf
              <div class="form-group required row">
                <label class="col-sm-2 control-label" for="button-upload">Upload File Update</label>
                <div class="col-sm-10">
                  <button type="button" id="button-upload" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-primary">
                    <i class="fa fa-upload"></i> Upload ZIP
                  </button>
                </div>
              </div>
              <hr>
              <div class="form-group required row">
                <label class="col-sm-2 control-label">Progress</label>
                <div class="col-sm-10">
                  <div class="progress">
                    <div id="progress-bar" class="progress-bar" style="width: 0%;"></div>
                  </div>
                  <div id="progress-text" class="mt-2 text-muted"></div>
                </div>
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
  $('#button-upload').on('click', function() {
    $('#form-upload').remove();
    $('body').prepend('<form enctype="multipart/form-data" id="form-upload" style="display:none;"><input type="file" name="file" /></form>');
    $('#form-upload input[name="file"]').trigger('click');

    var button = $(this);
    var last = button.html();

    var timer = setInterval(function() {
      if ($('#form-upload input[name="file"]').val() != '') {
        clearInterval(timer);

        $('#progress-bar').css('width', '0%').removeClass('progress-bar-danger progress-bar-success');
        $('#progress-text').html('');

        $.ajax({
          url: '{{ route("update.upload") }}',
          type: 'POST',
          dataType: 'json',
          data: new FormData($('#form-upload')[0]),
          cache: false,
          contentType: false,
          processData: false,
          beforeSend: function() {
            button.html(button.attr('data-loading-text')).prop('disabled', true);
          },
          complete: function() {
            button.html(last).prop('disabled', false);
          },
          success: function(json) {
            if (json.status === 'error') {
              $('#progress-bar').addClass('progress-bar-danger');
              $('#progress-text').html('<div class="text-danger">' + json.message + '</div>');
            }

            if (json.status === 'success') {
              $('#progress-bar').css('width', '25%');
              $('#progress-text').html(json.message);
            }

            if (json.next) {
              nextStep(json.next, 1);
            }
          },
          error: function(xhr) {
            alert('Upload error: ' + xhr.responseText);
          }
        });
      }
    }, 500);
  });

  function nextStep(url, i) {
    i = i + 1;

    $.ajax({
      url: url,
      dataType: 'json',
      success: function(json) {
        $('#progress-bar').css('width', (i * 25) + '%');

        if (json.status === 'error') {
          $('#progress-bar').addClass('progress-bar-danger');
          $('#progress-text').html('<div class="text-danger">' + json.message + '</div>');
          return;
        }

        // if (json.status === 'success') {
        //   $('#progress-text').html(json.message);
        // }

        if (json.status === 'success') {
          $('#progress-bar').addClass('progress-bar-success');
          $('#progress-text').html('<span class="text-success">' + json.message + '</span>');
        }

        if (json.next) {
          nextStep(json.next, i);
        }
      },
      error: function(xhr) {
        $('#progress-bar').addClass('progress-bar-danger');
        $('#progress-text').html('<div class="text-danger">' + xhr.responseText + '</div>');
      }
    });
  }
</script>
@endpush