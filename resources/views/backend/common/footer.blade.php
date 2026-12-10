<footer class="page-footer">
    <div class="font-13">
        {{ date('Y') }} &copy; <b>{{ $config_company ?: 'SalimApps' }}</b> - All rights reserved.
    </div>
    <div class="d-flex align-items-center font-13 text-muted" style="gap: 12px;">
        <a class="text-primary font-weight-bold d-inline-flex align-items-center" href="{{ url('/') }}" target="_blank" title="Lihat Website">
            <i class="fa fa-globe me-1 mr-1"></i> Lihat Website
        </a>
        <span class="text-muted d-none d-md-inline" style="opacity: 0.4;">|</span>
        <span class="d-none d-md-inline-block text-secondary">SalimApps Perfume <b>v1.0</b></span>
    </div>
    <div class="to-top" title="Kembali ke atas"><i class="fa-solid fa-angles-up fa fa-angle-double-up"></i></div>
</footer>

<style>
    /* Content wrapper fills screen height and leaves space for fixed footer */
    .content-wrapper {
        min-height: calc(100vh - 56px) !important;
        position: relative;
        padding-bottom: 60px !important;
        box-sizing: border-box !important;
    }

    /* Fixed footer anchored firmly at the bottom of the viewport */
    .page-footer {
        position: fixed !important;
        bottom: 0 !important;
        right: 0 !important;
        /* Sidebar (expanded) is 250px wide; match it so text is not hidden. */
        left: 250px !important;
        width: auto !important;
        height: 48px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 0 20px !important;
        background-color: #ffffff !important;
        border-top: 1px solid #e2e8f0 !important;
        box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.04) !important;
        z-index: 999 !important;
        transition: left 0.2s ease-in-out, right 0.2s ease-in-out, width 0.2s ease-in-out !important;
    }

    /* When sidebar is collapsed in desktop (non-fixed layout or mini) */
    body.sidebar-mini .page-footer {
        left: 60px !important;
    }

    /* When fixed-layout with sidebar-mini is active, sidebar is hidden (-250px) */
    body.fixed-layout.sidebar-mini .page-footer {
        left: 0 !important;
    }

    /* Responsive mobile screens (< 992px) */
    @media (max-width: 991.98px) {
        .page-footer {
            left: 0 !important;
            padding: 0 15px !important;
        }
    }

    /* Boxed layout support */
    body.boxed-layout .page-footer {
        max-width: 1200px;
        margin-left: auto !important;
        margin-right: auto !important;
        left: 0 !important;
        right: 0 !important;
        /* 250px sidebar + 15px content padding. */
        padding-left: 265px !important;
    }
    body.boxed-layout.sidebar-mini .page-footer {
        padding-left: 75px !important;
    }
    body.boxed-layout.fixed-layout.sidebar-mini .page-footer {
        padding-left: 20px !important;
    }

    /* Back-to-top floating button anchored above fixed footer */
    .to-top {
        position: fixed !important;
        right: 20px !important;
        bottom: 58px !important;
        width: 38px !important;
        height: 38px !important;
        line-height: 34px !important;
        text-align: center !important;
        background-color: #ffffff !important;
        border: 2px solid #4f46e5 !important;
        border-radius: 50% !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15) !important;
        cursor: pointer !important;
        z-index: 1050 !important;
        display: none;
        transition: all 0.2s ease-in-out !important;
    }
    .to-top i {
        font-size: 15px !important;
        color: #4f46e5 !important;
        line-height: 34px !important;
        vertical-align: middle !important;
    }
    .to-top:hover {
        background-color: #4f46e5 !important;
        transform: translateY(-2px) !important;
    }
    .to-top:hover i {
        color: #ffffff !important;
    }
</style>
