<style type="text/css">
  .folder-item {
    font-size: 80px;
    color: #f59e0b;
    transition: transform 0.15s ease;
  }
  .folder-item:hover {
    transform: scale(1.08);
  }
  .popover {
    z-index: 1060 !important;
    position: absolute !important;
  }
  .filemanager-card {
    padding: 10px 5px;
    border-radius: 8px;
    margin-bottom: 15px;
    transition: background 0.15s ease;
  }
  .filemanager-card:hover {
    background-color: #f1f5f9;
  }
  .filemanager-thumb-wrap {
    width: 100px;
    height: 100px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  }
  .filemanager-thumb-wrap img {
    max-width: 94px;
    max-height: 94px;
    width: auto;
    height: auto;
    object-fit: contain;
  }
</style>

<div id="filemanager" class="modal-dialog modal-lg" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-content">
    <div class="modal-header">
      <h4 class="modal-title">{{ $title }}</h4>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body" id="body-panel">
      <div class="row">
        <div class="col-sm-7">
          <a href="{{ $data['parent'] }}" data-bs-toggle="tooltip" title="Up" id="button-parent" class="btn btn-default"><i class="fa fa-level-up"></i></a> 
          <a href="{{ $data['refresh'] }}" data-bs-toggle="tooltip" title="Refresh" id="button-refresh" class="btn btn-info"><i class="fa fa-refresh"></i></a>
          <button type="button" data-bs-toggle="tooltip" title="Upload" id="button-upload" class="btn btn-primary"><i class="fa fa-upload"></i></button>
          <button type="button" data-bs-toggle="tooltip" title="Create Folder" id="button-folder" class="btn btn-warning"><i class="fa fa-folder"></i></button>
          <button type="button" data-bs-toggle="tooltip" title="Delete" id="button-delete" class="btn btn-danger"><i class="fa fa-trash"></i></button>
        </div>
        <div class="col-sm-5">
          <div class="input-group">
            <input type="text" name="search" value="{{ $data['filter_name'] }}" placeholder="Keywords..." class="form-control">
            <span class="input-group-btn">
              <button type="button" data-bs-toggle="tooltip" title="Search" id="button-search" class="btn btn-primary"><i class="fa fa-search"></i></button>
            </span>
          </div>
        </div>
      </div>
      <hr>
      <div class="row">
        @foreach ($data['images'] as $image)
        <div class="col-6 col-md-4 col-lg-4 col-xl-3 mb-75 pl-75 text-center filemanager-card">
          @if ($image['type'] == 'directory')
          <div class="text-center">
            <a href="{{ $image['href'] }}" class="directory" style="vertical-align: middle;"><i class="fa fa-folder folder-item"></i></a>
          </div>
          <div class="mt-1">
            <label class="text-truncate d-block small" title="{{ $image['name'] }}">
              <input type="checkbox" name="path[]" value="{{ $image['path'] }}" />
              {{ $image['name'] }}
            </label>
          </div>
          @endif
          @if ($image['type'] == 'image')
          <a href="{{ $image['href'] }}" class="thumbnail d-inline-block">
            <div class="filemanager-thumb-wrap">
              <img src="{{ $image['thumb'] }}" alt="{{ $image['name'] }}" title="{{ $image['name'] }}" onerror="this.onerror=null;this.src='{{ \Illuminate\Support\Facades\Storage::url('uploads/images/no-image.png') }}';" />
            </div>
          </a>
          <div class="mt-1">
            <label class="text-truncate d-block small" title="{{ $image['name'] }}">
              <input type="checkbox" name="path[]" value="{{ $image['path'] }}" /> {{ $image['name'] }}
            </label>
          </div>
          @endif
        </div>
        @endforeach
      </div>
    </div>
    <div class="modal-footer">
      {!! $data['pagination'] !!}
    </div>
  </div>
</div>

<script type="text/javascript">

  $('a.thumbnail').on('click', function(e) {
    e.preventDefault();

    var imgPath = $(this).parent().find('input').val();
    var imgSrc = $(this).find('img').attr('src');

    @if (!empty($data['thumb']))
    var $thumbElem = $('#{{ $data['thumb'] }}');
    if ($thumbElem.length) {
      if ($thumbElem.is('img')) {
        $thumbElem.attr('src', imgSrc);
      } else {
        $thumbElem.find('img').attr('src', imgSrc);
      }
    }
    @endif

    @if (!empty($data['target']))
    var $targetElem = $('#{{ $data['target'] }}');
    if ($targetElem.length) {
      $targetElem.val(imgPath);
    }
    @endif

    @if (!empty($data['thumb']))
    if (!$('#{{ $data['target'] }}').length) {
      var $fallback = $('#{{ $data['thumb'] }}').closest('.user-image-box, .profile-avatar-wrapper, div').parent().find('input[type="hidden"][name="image"], #input-image');
      if ($fallback.length) {
        $fallback.val(imgPath);
      }
    }
    @endif

    $('#modal-image').modal('hide');
  });

  $('a.directory').on('click', function(e) {
    e.preventDefault();

    $('#modal-image').load($(this).attr('href'));
  });

  $('#button-parent').on('click', function(e) {
    e.preventDefault();

    $('#modal-image').load($(this).attr('href'));
  });

  $('#button-refresh').on('click', function(e) {
    e.preventDefault();

    $('#modal-image').load($(this).attr('href'));
  });

  $('input[name=\'search\']').on('keydown', function(e) {
    if (e.which == 13) {
      $('#button-search').trigger('click');
    }
  });

  $('#button-search').on('click', function(e) {
    var url = '{{ route('filemanager') }}?directory={{ $data["directory"] }}';

    var filter_name = $('input[name=\'search\']').val();

    if (filter_name) {
      url += '&filter_name=' + encodeURIComponent(filter_name);
    }

    @if ($data['thumb'])
    url += '&thumb=' + '{{ $data["thumb"] }}';
    @endif

    @if ($data['target'])
    url += '&target=' + '{{ $data["target"] }}';
    @endif

    $('#modal-image').load(url);
  });

  $('#button-upload').on('click', function () {
    $('#form-upload').remove();

    $('body').prepend('<form enctype="multipart/form-data" id="form-upload" style="display: none;">@csrf<input type="file" name="file[]" multiple /></form>');

    $('#form-upload input[name="file[]"]').on('change', function () {
      if ($(this).val() !== '') {
        $.ajax({
          url: '{{ route('filemanager.upload') }}?directory={{ $data["directory"] }}',
          type: 'POST',
          dataType: 'json',
          data: new FormData($('#form-upload')[0]),
          cache: false,
          contentType: false,
          processData: false,
          beforeSend: function () {
            $('#button-upload i').replaceWith('<i class="fa fa-circle-o-notch fa-spin"></i>');
            $('#button-upload').prop('disabled', true);
          },
          complete: function () {
            $('#button-upload i').replaceWith('<i class="fa fa-upload"></i>');
            $('#button-upload').prop('disabled', false);
          },
          success: function (json) {
            if (json.success == 'false') {
              $('#div-warning').remove();
              $('#body-panel').prepend(`
                <div id="div-warning" class="alert alert-warning alert-dismissible fade show" role="alert">
                  <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              `);
            }

            if (json.success) {
              $('#button-refresh').trigger('click');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            $('#div-warning').remove();
            $('#body-panel').prepend(`
              <div id="div-warning" class="alert alert-danger alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + thrownError + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }
        });
      }
    }).trigger('click');
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.popover, #button-folder').length) {
      $('#button-folder').popover('hide');
    }
  });

  $('#button-folder').on('click', function() {
    var $element = $(this);
    var popover = bootstrap.Popover.getInstance($element[0]);

    if (popover) {
      popover.toggle();
      return;
    }
  });

  $('#button-folder').popover({
    html: true,
    placement: 'bottom',
    trigger: 'click',
    container: '.modal-body',
    sanitize: false,
    title: 'Buat Folder',
    content: function() {
      html  = '<div class="input-group">';
      html += '<input type="text" name="folder" id="input-folder" value="" placeholder="Nama Folder" class="form-control">';
      html += '<span class="input-group-btn"><button type="button" title="Buat Folder" id="button-create" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button></span>';
      html += '</div>';

      return html;
    }
  });

  $('#button-folder').on('shown.bs.popover', function() {
    
    setTimeout(() => $('#input-folder').focus(), 100);

    $('#button-create').on('click', function() {
      $.ajax({
        url: '{{ route("filemanager.folder") }}?directory={{ $data["directory"] }}',
        type: 'post',
        dataType: 'json',
        data: 'folder=' + encodeURIComponent($('input[name=\'folder\']').val()),
        beforeSend: function() {
          $('#button-create').prop('disabled', true);
        },
        complete: function() {
          $('#button-create').prop('disabled', false);
        },
        success: function(json) {
          if (json['status'] == 'error') {
            $('#div-warning').remove();
            $('#body-panel').prepend(`
              <div id="div-warning" class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          if (json['status'] == 'success') {
            $('#button-folder').popover('hide');
            $('#button-refresh').trigger('click');
          }
        },
        error: function(xhr, ajaxOptions, thrownError) {
          $('#div-warning').remove();
          $('#body-panel').prepend(`
            <div id="div-warning" class="alert alert-danger alert-dismissible fade show" role="alert">
              <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + thrownError + `</div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          `);
        }
      });
    });
  });

  $('#modal-image #button-delete').on('click', function(e) {
    if (confirm('Yakin akan menghapus item tersebut?')) {
      $.ajax({
        url: '{{ route("filemanager.remove") }}',
        type: 'post',
        dataType: 'json',
        data: $('input[name^=\'path\']:checked'),
        beforeSend: function() {
          $('#button-delete').prop('disabled', true);
        },
        complete: function() {
          $('#button-delete').prop('disabled', false);
        },
        success: function(json) {
          if (json['status'] == 'error' || json['status'] == 'partial') {
            $('#div-warning').remove();
            $('#body-panel').prepend(`
              <div id="div-warning" class="alert alert-warning alert-dismissible fade show" role="alert">
                <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + json['message'] + `</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `);
          }

          if (json['status'] == 'success') {
            $('#button-refresh').trigger('click');
          }
        },
        error: function(xhr, ajaxOptions, thrownError) {
          $('#div-warning').remove();
          $('#body-panel').prepend(`
            <div id="div-warning" class="alert alert-danger alert-dismissible fade show" role="alert">
              <div><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ` + thrownError + `</div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          `);
        }
      });
    }
  });

  $('.pagination a').on('click', function(e) {
    e.preventDefault();

    $('#modal-image').load($(this).attr('href'));
  });

</script>
