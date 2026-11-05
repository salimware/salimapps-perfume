@extends('backend.common.main')

@section('title', $title)

@push('styles')
<style>
  .dashboard-stat-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    cursor: pointer;
    text-decoration: none !important;
  }
  .dashboard-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
  }
  .quick-action-btn {
    display: flex;
    align-items: center;
    padding: 10px 14px;
    margin-bottom: 8px;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.2s;
    text-decoration: none !important;
  }
  .quick-action-btn:hover {
    transform: translateX(4px);
  }
  .recent-item {
    transition: background-color 0.15s ease;
  }
  .recent-item:hover {
    background-color: #f8fafc;
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
      <div>
        <h1 class="page-title mb-1">{{ $title }}</h1>
        <p class="text-muted mb-0 small">{{ $subtitle }}</p>
      </div>
      <div class="mt-2 mt-md-0">
        <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm">
          <i class="fa fa-external-link-alt me-1"></i> {{ __('dashboard.quick_action_view_site') }}
        </a>
      </div>
    </div>
  </div>

  <div class="page-content fade-in-up">
    <!-- Row 1: Executive 4 Metric Cards -->
    <div class="row mb-3">
      <!-- Total Posts -->
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <a href="{{ route('posts') }}" class="dashboard-stat-card d-block">
          <div class="ibox bg-primary color-white widget-stat mb-0">
            <div class="ibox-body">
              <h2 class="m-b-5 font-strong">{{ $stats['total_posts'] }}</h2>
              <div class="m-b-5 text-uppercase font-12 font-weight-bold">{{ __('dashboard.metric_articles') }}</div>
              <i class="fa-solid fa-newspaper widget-stat-icon"></i>
              <div>
                <small class="text-white-50">
                  {{ $stats['published_posts'] }} {{ __('dashboard.metric_published') }} &middot; {{ $stats['draft_posts'] }} {{ __('dashboard.metric_draft') }}
                </small>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Total Pages -->
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <a href="{{ route('pages') }}" class="dashboard-stat-card d-block">
          <div class="ibox bg-success color-white widget-stat mb-0">
            <div class="ibox-body">
              <h2 class="m-b-5 font-strong">{{ $stats['total_pages'] }}</h2>
              <div class="m-b-5 text-uppercase font-12 font-weight-bold">{{ __('dashboard.metric_pages') }}</div>
              <i class="fa-solid fa-file-lines widget-stat-icon"></i>
              <div>
                <small class="text-white-50">
                  {{ $stats['published_pages'] }} {{ __('dashboard.metric_published') }} &middot; {{ $stats['draft_pages'] }} {{ __('dashboard.metric_draft') }}
                </small>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Inquiries -->
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <a href="{{ route('contacts') }}" class="dashboard-stat-card d-block">
          <div class="ibox bg-warning color-white widget-stat mb-0">
            <div class="ibox-body">
              <h2 class="m-b-5 font-strong">{{ $stats['total_contacts'] }}</h2>
              <div class="m-b-5 text-uppercase font-12 font-weight-bold">{{ __('dashboard.metric_inquiries') }}</div>
              <i class="fa-solid fa-envelope-open-text widget-stat-icon"></i>
              <div>
                @if($stats['unread_contacts'] > 0)
                  <span class="badge bg-danger text-white px-2 py-1 font-11">
                    {{ $stats['unread_contacts'] }} {{ __('dashboard.metric_unread') }}
                  </span>
                @else
                  <small class="text-white-50">{{ __('dashboard.all_inquiries_read') }}</small>
                @endif
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Customers & Categories -->
      <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
        <a href="{{ route('customers') }}" class="dashboard-stat-card d-block">
          <div class="ibox bg-info color-white widget-stat mb-0">
            <div class="ibox-body">
              <h2 class="m-b-5 font-strong">{{ $stats['total_customers'] }}</h2>
              <div class="m-b-5 text-uppercase font-12 font-weight-bold">{{ __('dashboard.metric_customers') }}</div>
              <i class="fa-solid fa-users widget-stat-icon"></i>
              <div>
                <small class="text-white-50">
                  {{ $stats['total_categories'] }} {{ __('dashboard.metric_categories') }}
                </small>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <!-- Row 2: Top Viewed Articles & Quick Actions -->
    <div class="row mb-3">
      <!-- Most Viewed Articles (8 Col) -->
      <div class="col-lg-8 col-md-12 mb-3">
        <div class="ibox h-100">
          <div class="ibox-head">
            <div class="ibox-title">
              <i class="fa-solid fa-fire text-danger me-2"></i> {{ __('dashboard.top_articles_title') }}
            </div>
            <div class="ibox-tools">
              <a href="{{ route('posts') }}" class="btn btn-outline-primary btn-sm">
                {{ __('dashboard.button_all_posts') }} <i class="fa fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
          <div class="ibox-body p-0">
            @if($top_posts->isNotEmpty())
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                  <tr>
                    <th>{{ __('dashboard.column_article') }}</th>
                    <th>{{ __('dashboard.column_author') }}</th>
                    <th class="text-center">{{ __('dashboard.column_views') }}</th>
                    <th class="text-center">{{ __('dashboard.column_action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($top_posts as $post)
                  @php
                    $thumbUrl = !empty($post->image) && file_exists(public_path('storage/' . $post->image))
                      ? asset('storage/' . $post->image)
                      : asset('assets/img/image.png');
                  @endphp
                  <tr>
                    <td>
                      <div class="d-flex align-items-center">
                        <img src="{{ $thumbUrl }}" class="rounded me-2" style="width: 38px; height: 38px; object-fit: cover;" alt="Thumbnail">
                        <div>
                          <div class="font-weight-bold text-dark text-truncate" style="max-width: 320px;">
                            {{ $post->title }}
                          </div>
                          <div class="small text-muted">
                            @if($post->categories->isNotEmpty())
                              <span class="badge bg-light text-primary border me-1">{{ $post->categories->first()->post_category_title }}</span>
                            @endif
                            <span>{{ $post->created_at ? $post->created_at->format('d M Y') : '-' }}</span>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <small class="text-muted"><i class="fa fa-user me-1"></i>{{ $post->user->full_name ?? 'Admin' }}</small>
                    </td>
                    <td class="text-center">
                      <span class="badge bg-danger text-white px-2 py-1">
                        <i class="fa fa-eye me-1"></i> {{ number_format($post->views ?? 0) }}
                      </span>
                    </td>
                    <td class="text-center">
                      <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ url('/post/' . $post->slug) }}" target="_blank" class="btn btn-outline-info" title="Lihat Artikel">
                          <i class="fa fa-eye"></i>
                        </a>
                        <a href="{{ route('posts.edit', ['primary_key' => Crypt::encryptString($post->post_id)]) }}" class="btn btn-outline-primary" title="Edit Artikel">
                          <i class="fa fa-pen"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            @else
            <div class="p-4 text-center text-muted">
              <i class="fa-solid fa-newspaper fa-3x mb-2 opacity-50"></i>
              <p class="mb-0">{{ __('dashboard.empty_articles') }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>

      <!-- Quick Actions & System Info (4 Col) -->
      <div class="col-lg-4 col-md-12 mb-3">
        <!-- Quick Actions Card -->
        <div class="ibox mb-3">
          <div class="ibox-head">
            <div class="ibox-title">
              <i class="fa-solid fa-bolt text-warning me-2"></i> {{ __('dashboard.quick_actions_title') }}
            </div>
          </div>
          <div class="ibox-body">
            <a href="{{ route('posts.add') }}" class="quick-action-btn btn btn-outline-primary w-100">
              <i class="fa-solid fa-plus-circle me-2"></i> {{ __('dashboard.quick_action_new_post') }}
            </a>
            <a href="{{ route('pages.add') }}" class="quick-action-btn btn btn-outline-success w-100">
              <i class="fa-solid fa-file-circle-plus me-2"></i> {{ __('dashboard.quick_action_new_page') }}
            </a>
            <a href="{{ route('categories') }}" class="quick-action-btn btn btn-outline-info w-100">
              <i class="fa-solid fa-tags me-2"></i> {{ __('dashboard.quick_action_categories') }}
            </a>
            <a href="{{ route('design') }}" class="quick-action-btn btn btn-outline-secondary w-100">
              <i class="fa-solid fa-palette me-2"></i> {{ __('dashboard.quick_action_design') }}
            </a>
            <a href="{{ route('filemanager') }}" id="btn-open-filemanager" class="quick-action-btn btn btn-outline-dark w-100">
              <i class="fa-solid fa-folder-open me-2 text-warning"></i> {{ __('dashboard.quick_action_filemanager') }}
            </a>
          </div>
        </div>

        <!-- System Environment Info -->
        <div class="ibox">
          <div class="ibox-head">
            <div class="ibox-title">
              <i class="fa-solid fa-server text-info me-2"></i> {{ __('dashboard.system_info_title') }}
            </div>
          </div>
          <div class="ibox-body py-2">
            <ul class="list-group list-group-flush small">
              <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                <span class="text-muted">{{ __('dashboard.system_framework') }}</span>
                <span class="badge bg-light text-dark border">Laravel {{ $system_info['laravel_version'] }}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                <span class="text-muted">{{ __('dashboard.system_php') }}</span>
                <span class="badge bg-light text-dark border">PHP {{ $system_info['php_version'] }}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                <span class="text-muted">{{ __('dashboard.system_env') }}</span>
                <span class="badge bg-light text-dark border">{{ ucfirst($system_info['app_env']) }}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                <span class="text-muted">{{ __('dashboard.system_status') }}</span>
                <span class="badge bg-success text-white"><i class="fa fa-check-circle me-1"></i> {{ __('dashboard.system_active') }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Row 3: Recent Inquiries & Recent Activities (Grid 6 & 6) -->
    <div class="row">
      <!-- Recent Contact Inquiries (6 Col) -->
      <div class="col-lg-6 col-md-12 mb-3">
        <div class="ibox h-100">
          <div class="ibox-head">
            <div class="ibox-title">
              <i class="fa-solid fa-inbox text-primary me-2"></i> {{ __('dashboard.recent_contacts_title') }}
            </div>
            <div class="ibox-tools">
              <a href="{{ route('contacts') }}" class="btn btn-outline-primary btn-sm">
                {{ __('dashboard.button_all_contacts') }} <i class="fa fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
          <div class="ibox-body p-0">
            @if($recent_contacts->isNotEmpty())
            <ul class="list-group list-group-flush">
              @foreach($recent_contacts as $contact)
              <li class="list-group-item recent-item p-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <div class="font-weight-bold text-dark">
                    <i class="fa fa-user-circle me-1 text-muted"></i> {{ $contact->name }}
                    <small class="text-muted font-weight-normal ms-1">({{ $contact->email }})</small>
                  </div>
                  <div>
                    @if($contact->status === 0)
                      <span class="badge bg-warning text-dark font-11"><i class="fa fa-envelope me-1"></i> Unread</span>
                    @elseif($contact->status === 1)
                      <span class="badge bg-info text-white font-11"><i class="fa fa-envelope-open me-1"></i> Read</span>
                    @else
                      <span class="badge bg-success text-white font-11"><i class="fa fa-reply me-1"></i> Replied</span>
                    @endif
                  </div>
                </div>
                <div class="small text-dark font-weight-bold mb-1">
                  {{ $contact->subject }}
                </div>
                <div class="small text-muted text-truncate mb-1" style="max-width: 480px;">
                  {{ Str::limit(strip_tags($contact->message), 80, '...') }}
                </div>
                <div class="text-end font-11 text-muted">
                  <i class="fa-regular fa-clock me-1"></i> {{ $contact->created_at ? $contact->created_at->diffForHumans() : '-' }}
                </div>
              </li>
              @endforeach
            </ul>
            @else
            <div class="p-4 text-center text-muted">
              <i class="fa-solid fa-inbox fa-3x mb-2 opacity-50"></i>
              <p class="mb-0">{{ __('dashboard.empty_contacts') }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>

      <!-- Recent Activity Audit Logs (6 Col) -->
      <div class="col-lg-6 col-md-12 mb-3">
        <div class="ibox h-100">
          <div class="ibox-head">
            <div class="ibox-title">
              <i class="fa-solid fa-clock-rotate-left text-info me-2"></i> {{ __('dashboard.recent_activities_title') }}
            </div>
            <div class="ibox-tools">
              <a href="{{ route('activity-log') }}" class="btn btn-outline-info btn-sm">
                {{ __('dashboard.button_all_activities') }} <i class="fa fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
          <div class="ibox-body p-0">
            @if($recent_activities->isNotEmpty())
            <ul class="list-group list-group-flush">
              @foreach($recent_activities as $log)
              @php
                $badgeClass = 'bg-secondary';
                if ($log->action === 'create') $badgeClass = 'bg-success';
                elseif ($log->action === 'update' || $log->action === 'config_change') $badgeClass = 'bg-primary';
                elseif ($log->action === 'delete') $badgeClass = 'bg-danger';
                elseif ($log->action === 'status_change') $badgeClass = 'bg-warning text-dark';
                elseif ($log->action === 'export') $badgeClass = 'bg-info';
              @endphp
              <li class="list-group-item recent-item p-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <div>
                    <span class="badge {{ $badgeClass }} me-1 text-uppercase font-10">{{ $log->action }}</span>
                    <span class="badge bg-light text-dark border font-10 text-uppercase">{{ $log->module }}</span>
                  </div>
                  <div class="font-11 text-muted">
                    <i class="fa-regular fa-clock me-1"></i> {{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}
                  </div>
                </div>
                <div class="small text-dark font-weight-bold mb-1">
                  {{ $log->description }}
                </div>
                <div class="font-11 text-muted">
                  <i class="fa fa-user me-1"></i> {{ $log->user->full_name ?? ($log->user_id ? 'User #' . $log->user_id : 'System') }}
                  @if(!empty($log->ip_address))
                    &middot; <i class="fa fa-globe me-1"></i> {{ $log->ip_address }}
                  @endif
                </div>
              </li>
              @endforeach
            </ul>
            @else
            <div class="p-4 text-center text-muted">
              <i class="fa-solid fa-clock-rotate-left fa-3x mb-2 opacity-50"></i>
              <p class="mb-0">{{ __('dashboard.empty_activities') }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
  $('#btn-open-filemanager').on('click', function(e) {
    if (e.which === 2 || e.ctrlKey || e.metaKey) {
      return;
    }
    e.preventDefault();
    var $btn = $(this);
    var originalHtml = $btn.html();
    $btn.addClass('disabled').html('<i class="fa fa-spinner fa-spin me-2 text-warning"></i> Memuat File Manager...');
    $('#modal-image').remove();

    $.ajax({
      url: "{{ route('filemanager') }}",
      dataType: 'html',
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      },
      success: function(html) {
        $btn.removeClass('disabled').html(originalHtml);
        $('body').append('<div id="modal-image" class="modal fade" tabindex="-1">' + html + '</div>');
        var myModal = new bootstrap.Modal(document.getElementById('modal-image'));
        myModal.show();
      },
      error: function() {
        $btn.removeClass('disabled').html(originalHtml);
        window.location.href = "{{ route('filemanager') }}";
      }
    });
  });
});
</script>
@endpush
