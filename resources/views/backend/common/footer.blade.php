<footer class="page-footer">
    <div class="font-13">
        {{ date('Y') }} &copy; <b>{{ $config_company ?: 'SalimApps' }}</b> - All rights reserved.
    </div>
    <div class="d-flex align-items-center font-13 text-muted">
        <a class="text-primary font-weight-bold mr-3" href="{{ url('/') }}" target="_blank" title="Lihat Website">
            <i class="fa fa-globe mr-1"></i> Lihat Website
        </a>
        <span class="d-none d-md-inline-block text-secondary">SalimApps <b>v1.0</b></span>
    </div>
    <div class="to-top" title="Kembali ke atas"><i class="fa-solid fa-angles-up fa fa-angle-double-up"></i></div>
</footer>

<style>
    /* Ensure content wrapper fills screen height and positions footer cleanly */
    .content-wrapper {
        min-height: calc(100vh - 56px) !important;
        position: relative;
        padding-bottom: 60px !important;
    }
    .page-footer {
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
        background-color: #ffffff;
        border-top: 1px solid #e2e8f0;
        z-index: 10;
    }
    body:not(.sidebar-mini) .page-wrapper > .page-footer {
        margin-left: 220px;
        width: calc(100% - 220px);
    }
    body.sidebar-mini .page-wrapper > .page-footer {
        margin-left: 0;
        width: 100%;
    }
    .content-wrapper .page-footer {
        margin-left: 0 !important;
        width: 100% !important;
    }
    .to-top {
        position: fixed;
        right: 25px;
        bottom: 25px;
        width: 38px;
        height: 38px;
        line-height: 34px;
        text-align: center;
        background-color: #ffffff;
        border: 2px solid #4f46e5;
        border-radius: 50%;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        cursor: pointer;
        z-index: 1050;
        display: none;
        transition: all 0.2s ease-in-out;
    }
    .to-top i {
        font-size: 15px;
        color: #4f46e5;
        line-height: 34px;
        vertical-align: middle;
    }
    .to-top:hover {
        background-color: #4f46e5;
        transform: translateY(-2px);
    }
    .to-top:hover i {
        color: #ffffff;
    }
</style>

<script type="text/javascript">
    $(document).ready(function() {
        if ($('.content-wrapper').length && $('.page-footer').length) {
            $('.content-wrapper').append($('.page-footer'));
        }
    });
</script>
