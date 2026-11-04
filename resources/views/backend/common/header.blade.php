<style>
  .header .dropdown-language > .dropdown-menu {
    min-width: 200px !important;
    border: 1px solid rgba(0, 0, 0, 0.08);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    border-radius: 6px;
    padding: 6px 0;
  }
  .header .dropdown-language > .dropdown-menu .dropdown-item {
    padding: 9px 16px;
    font-size: 13.5px;
    color: #495057;
    white-space: nowrap;
    display: flex;
    align-items: center;
    transition: background 0.15s ease, color 0.15s ease;
  }
  .header .dropdown-language > .dropdown-menu .dropdown-item:hover {
    background-color: #f4f6f9;
    color: #212529;
  }
  .header .dropdown-language > .dropdown-menu .dropdown-item.active {
    background-color: #e8f0fe;
    color: #1a73e8;
    font-weight: 600;
  }

  /* Dropdown Notification */
  .header .dropdown-notification {
    position: relative;
  }
  .header .dropdown-notification > a.dropdown-toggle {
    position: relative;
    padding: 15px 16px;
    display: flex;
    align-items: center;
    color: #64748b;
    transition: color 0.15s ease;
    cursor: pointer;
  }
  .header .dropdown-notification > a.dropdown-toggle:hover {
    color: #1e293b;
  }
  .header .dropdown-notification > a.dropdown-toggle::after {
    display: none;
  }
  .header .dropdown-notification .notify-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    font-size: 10px;
    font-weight: 700;
    min-width: 17px;
    height: 17px;
    line-height: 17px;
    padding: 0 4px;
    border-radius: 10px;
    background-color: #ef4444;
    color: #fff;
    text-align: center;
    box-shadow: 0 2px 5px rgba(239, 68, 68, 0.4);
    animation: pulseBadge 2s infinite;
  }
  @keyframes pulseBadge {
    0% { transform: scale(1); }
    50% { transform: scale(1.15); }
    100% { transform: scale(1); }
  }
  .header .dropdown-notification > .dropdown-menu {
    width: 360px;
    max-width: 90vw;
    border: 1px solid rgba(0, 0, 0, 0.08);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    border-radius: 8px;
    padding: 0;
    overflow: hidden;
  }
  .header .dropdown-notification .dropdown-menu-header {
    padding: 12px 16px;
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .header .dropdown-notification .nav-tabs {
    border-bottom: 1px solid #e2e8f0;
    background-color: #ffffff;
  }
  .header .dropdown-notification .nav-tabs .nav-link {
    border: none;
    border-bottom: 2px solid transparent;
    color: #64748b;
    padding: 10px 14px;
    font-size: 12.5px;
    font-weight: 600;
    border-radius: 0;
  }
  .header .dropdown-notification .nav-tabs .nav-link.active {
    border-color: #2563eb;
    color: #2563eb;
    background: transparent;
  }
  .header .dropdown-notification .notif-scroll {
    max-height: 320px;
    overflow-y: auto;
  }
  .header .dropdown-notification .notif-item {
    display: block;
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
    text-decoration: none;
    transition: background 0.15s ease;
  }
  .header .dropdown-notification .notif-item:hover {
    background-color: #f8fafc;
  }
  .header .dropdown-notification .notif-footer {
    padding: 10px 16px;
    background-color: #f8fafc;
    border-top: 1px solid #e2e8f0;
    text-align: center;
  }
</style>

<header class="header">
  <div class="page-brand">
    <a class="link" href="{{ route('dashboard.index') }}">
      <img src="{{ $config_navbar_logo ?? $config_image }}" onerror="this.onerror=null;this.src='{{ \Illuminate\Support\Facades\Storage::url('uploads/images/navbar-logo.png') }}';" style="max-height: 45px; width: auto; max-width: 170px; object-fit: contain;" alt="{{ $config_company ?: 'navbar brand' }}" class="navbar-brand">
      <span class="brand-mini text-center"><i class="fa fa-user-circle"></i></span>
    </a>
  </div>
  <div class="flexbox flex-1">
    <ul class="nav navbar-toolbar">
      <li>
        <a class="nav-link sidebar-toggler js-sidebar-toggler"><i class="ti-menu"></i></a>
      </li>
    </ul>
    <ul class="nav navbar-toolbar">
      <!-- NOTIFICATION DROPDOWN -->
      <li class="dropdown dropdown-notification">
        <a class="nav-link dropdown-toggle link" data-bs-toggle="dropdown" data-bs-auto-close="outside" data-auto-close="outside" href="javascript:;" role="button" aria-expanded="false" title="{{ __('header.text_notifications') }}">
          <i class="fa-solid fa-bell" style="font-size: 17px;"></i>
          @if(($header_unread_contacts_count ?? 0) > 0)
            <span class="notify-badge" id="header-unread-badge">{{ $header_unread_contacts_count }}</span>
          @endif
        </a>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-right">
          <div class="dropdown-menu-header">
            <div class="fw-bold text-dark" style="font-size: 13.5px;">
              <i class="fa-solid fa-bell text-primary me-1 mr-1"></i> {{ __('header.text_notifications') }}
              @if(($header_unread_contacts_count ?? 0) > 0)
                <span class="badge bg-danger text-white rounded-pill ms-1 font-11" id="header-unread-count-text">{{ $header_unread_contacts_count }} {{ __('header.text_new') }}</span>
              @endif
            </div>
            @if(($header_unread_contacts_count ?? 0) > 0)
              <a href="javascript:void(0);" id="btn-mark-all-read" class="small text-muted" title="{{ __('header.text_mark_all_read') }}" style="font-size: 11px; text-decoration: none;">
                <i class="fa fa-check-circle text-success me-1 mr-1"></i> {{ __('header.text_mark_all_read') }}
              </a>
            @endif
          </div>

          <!-- Tabs -->
          <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab-btn-inbox" data-bs-toggle="tab" data-bs-target="#pane-notif-inbox" type="button" role="tab" aria-controls="pane-notif-inbox" aria-selected="true">
                <i class="fa-solid fa-envelope mr-1 me-1"></i> {{ __('header.tab_inbox') }}
                @if(($header_unread_contacts_count ?? 0) > 0)
                  <span class="badge bg-danger text-white rounded-pill" style="font-size: 10px;">{{ $header_unread_contacts_count }}</span>
                @endif
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-btn-activity" data-bs-toggle="tab" data-bs-target="#pane-notif-activity" type="button" role="tab" aria-controls="pane-notif-activity" aria-selected="false">
                <i class="fa-solid fa-clock-rotate-left mr-1 me-1"></i> {{ __('header.tab_activity') }}
              </button>
            </li>
          </ul>

          <!-- Tab contents -->
          <div class="tab-content notif-scroll">
            <!-- Inbox pane -->
            <div class="tab-pane fade show active" id="pane-notif-inbox" role="tabpanel">
              <div id="header-contacts-list">
                @forelse($header_recent_contacts ?? [] as $contact)
                  <a href="{{ route('contacts') }}" class="notif-item">
                    <div class="d-flex align-items-start">
                      <div class="avatar-initial rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2 mr-2 flex-shrink-0" style="width: 32px; height: 32px; font-weight: 700; font-size: 13px;">
                        {{ strtoupper(substr($contact->name, 0, 1)) }}
                      </div>
                      <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                          <strong class="text-dark text-truncate font-13" style="max-width: 160px;">{{ $contact->name }}</strong>
                          <span class="text-muted" style="font-size: 11px;">
                            {{ $contact->created_at ? $contact->created_at->diffForHumans() : '' }}
                          </span>
                        </div>
                        <div class="text-secondary text-truncate" style="font-size: 12px; font-weight: 500;">{{ $contact->subject }}</div>
                        <div class="text-muted text-truncate" style="font-size: 11px;">{{ \Illuminate\Support\Str::limit($contact->message, 45) }}</div>
                      </div>
                    </div>
                  </a>
                @empty
                  <div class="p-4 text-center text-muted" id="empty-contacts-placeholder">
                    <i class="fa-solid fa-envelope-open font-24 mb-2 text-muted" style="display: block; opacity: 0.4;"></i>
                    <span style="font-size: 12.5px;">{{ __('header.text_no_unread') }}</span>
                  </div>
                @endforelse
              </div>
              <div class="notif-footer">
                <a href="{{ route('contacts') }}" class="text-primary fw-bold text-decoration-none small" style="font-size: 12px;">
                  {{ __('header.text_view_all_contacts') }} <i class="fa fa-arrow-right ms-1 ml-1"></i>
                </a>
              </div>
            </div>

            <!-- Activity pane -->
            <div class="tab-pane fade" id="pane-notif-activity" role="tabpanel">
              <div>
                @forelse($header_recent_logs ?? [] as $log)
                  <a href="{{ route('activity-log') }}" class="notif-item">
                    <div class="d-flex align-items-start">
                      <div class="me-2 mr-2 flex-shrink-0 mt-1">
                        @php
                          $iconColor = match($log->module) {
                            'auth' => '#4f46e5',
                            'config' => '#0284c7',
                            'page' => '#059669',
                            'post' => '#d97706',
                            'section' => '#7c3aed',
                            'contact' => '#0d9488',
                            'activity_log' => '#475569',
                            default => '#64748b',
                          };
                          $iconClass = match($log->module) {
                            'auth' => 'fa-shield',
                            'config' => 'fa-cog',
                            'page' => 'fa-file-text',
                            'post' => 'fa-newspaper',
                            'section' => 'fa-th-large',
                            'contact' => 'fa-envelope',
                            'activity_log' => 'fa-history',
                            default => 'fa-history',
                          };
                        @endphp
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background-color: {{ $iconColor }}15; color: {{ $iconColor }};">
                          <i class="fa {{ $iconClass }} font-13"></i>
                        </span>
                      </div>
                      <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                          <span class="badge text-white text-uppercase shadow-sm" style="background-color: {{ $iconColor }}; font-size: 9.5px; font-weight: 600; letter-spacing: 0.4px; padding: 3px 7px; border-radius: 4px;">{{ $log->module == 'activity_log' ? 'LOG' : $log->module }}</span>
                          <span class="text-muted" style="font-size: 11px;">
                            {{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                          </span>
                        </div>
                        <div class="text-dark text-truncate" style="font-size: 12px;">{{ $log->description }}</div>
                      </div>
                    </div>
                  </a>
                @empty
                  <div class="p-4 text-center text-muted">
                    <i class="fa-solid fa-clock-rotate-left font-24 mb-2 text-muted" style="display: block; opacity: 0.4;"></i>
                    <span style="font-size: 12.5px;">{{ __('header.text_no_activity') }}</span>
                  </div>
                @endforelse
              </div>
              <div class="notif-footer">
                <a href="{{ route('activity-log') }}" class="text-primary fw-bold text-decoration-none small" style="font-size: 12px;">
                  {{ __('header.text_view_all_logs') }} <i class="fa fa-arrow-right ms-1 ml-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </li>

      <!-- LANGUAGE DROPDOWN -->
      <li class="dropdown dropdown-language">
        <a class="nav-link dropdown-toggle link" data-bs-toggle="dropdown" href="javascript:;" role="button" aria-expanded="false">
          <i class="fa fa-globe"></i> <span class="fw-bold ms-1">{{ strtoupper(app()->getLocale()) }}</span> <i class="fa fa-angle-down m-l-5"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-right" style="min-width: 200px;">
          <li>
            <a class="dropdown-item justify-content-between {{ app()->getLocale() == 'id' ? 'active' : '' }}" href="{{ route('lang.switch', 'id') }}">
              <span><span class="me-2" style="font-size: 15px;">🇮🇩</span> Bahasa Indonesia</span>
              @if(app()->getLocale() == 'id')
              <i class="fa fa-check text-primary font-12 ms-2"></i>
              @endif
            </a>
          </li>
          <li>
            <a class="dropdown-item justify-content-between {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">
              <span><span class="me-2" style="font-size: 15px;">🇬🇧</span> English</span>
              @if(app()->getLocale() == 'en')
              <i class="fa fa-check text-primary font-12 ms-2"></i>
              @endif
            </a>
          </li>
        </ul>
      </li>

      <!-- USER PROFILE DROPDOWN -->
      <li class="dropdown dropdown-user">
        <a class="nav-link dropdown-toggle link" data-bs-toggle="dropdown">
          @if(!empty(session('user.image')))
          <img src="{{ Storage::url(session('user.image')) }}" alt="User Avatar" class="rounded-circle">
          @else
          <img src="{{ Storage::url('uploads/images/user.png') }}" alt="Default Avatar" class="rounded-circle">
          @endif
          <span></span>{{ session('user.full_name') ?? 'Admin' }}<i class="fa fa-angle-down m-l-5"></i></a>
          <ul class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="{{ route('profile') }}"><i class="fa fa-user"></i>{{ __('header.text_profile') }}</a>
            <li class="dropdown-divider"></li>
            <a class="dropdown-item" href="{{ route('logout') }}"><i class="fa fa-power-off"></i>{{ __('header.text_logout') }}</a>
          </ul>
        </a>
      </li>
    </ul>
  </div>
</header>

<script type="text/javascript">
  $(document).ready(function() {
    // Explicit tab activation handler for notification dropdown tabs
    $('.header .dropdown-notification .nav-tabs button').on('click', function(e) {
      e.preventDefault();
      if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
        var tab = bootstrap.Tab.getOrCreateInstance(this);
        tab.show();
      } else {
        var target = $(this).data('bs-target') || $(this).attr('data-bs-target');
        $('.header .dropdown-notification .nav-tabs .nav-link').removeClass('active');
        $(this).addClass('active');
        $('.header .dropdown-notification .tab-content .tab-pane').removeClass('show active');
        $(target).addClass('show active');
      }
    });

    $('#btn-mark-all-read').on('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $.ajax({
        url: "{{ route('contacts.mark-all-read') }}",
        type: 'POST',
        data: {
          _token: "{{ csrf_token() }}"
        },
        dataType: 'json',
        success: function(res) {
          if (res.status === 'success') {
            $('#header-unread-badge').fadeOut();
            $('#header-unread-count-text').fadeOut();
            $('#btn-mark-all-read').fadeOut();
            $('#header-contacts-list').html(`
              <div class="p-4 text-center text-muted" id="empty-contacts-placeholder">
                <i class="fa-solid fa-envelope-open font-24 mb-2 text-muted" style="display: block; opacity: 0.4;"></i>
                <span style="font-size: 12.5px;">{{ __('header.text_no_unread') }}</span>
              </div>
            `);
            if (typeof table !== 'undefined' && $('#table-contacts').length) {
              table.ajax.reload();
            }
          }
        }
      });
    });
  });
</script>
