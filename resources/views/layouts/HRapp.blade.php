<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MAISON HR')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300&display=swap" rel="stylesheet">
    <link href="{{ asset('css/HRstyle.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

<div class="app-shell">

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ══════════════ SIDEBAR ══════════════ -->
    <aside class="sidebar" id="sidebar">



        <nav class="sidebar-nav">
            <div class="nav-section-label">القائمة الرئيسية</div>

            <a href="{{ route('hr.dashboard') }}" class="nav-link @if(request()->routeIs('hr.dashboard')) active @endif">
                <div class="nav-icon"><i class="bi bi-grid-1x2"></i></div>
                لوحة التحكم
            </a>

            <a href="{{ route('hr.employees') }}" class="nav-link @if(request()->routeIs('hr.employees')) active @endif">
                <div class="nav-icon"><i class="bi bi-people"></i></div>
                الموظفون

            </a>

            <a href="{{ route('hr.structure') }}" class="nav-link @if(request()->routeIs('hr.structure')) active @endif">
                <div class="nav-icon"><i class="bi bi-diagram-3"></i></div>
                الهيكل الإداري
            </a>

          {{--   <a href="{{ route('hr.statistics') }}" class="nav-link @if(request()->routeIs('hr.statistics')) active @endif">
                <div class="nav-icon"><i class="bi bi-bar-chart-line"></i></div>
                الإحصائيات
            </a>--}}


            <div class="nav-section-label">النظام</div>



            <a href="{{ route('login') }}" class="nav-link">
                <div class="nav-icon"><i class="bi bi-box-arrow-right"></i></div>
                تسجيل الخروج
            </a>
        </nav>



    </aside>
    <!-- ═══════════════════════════════════ -->

    <!-- ══════════════ MAIN ══════════════ -->
    <div class="main-area">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="tb-icon-btn d-lg-none" onclick="openSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <div class="topbar-breadcrumb d-none d-md-flex">
                    <i class="bi bi-house" style="font-size:12px;"></i>
                    <i class="bi bi-chevron-left" style="font-size:10px;color:var(--cream-2);"></i>
                    <span>@yield('page-title', 'لوحة التحكم')</span>
                </div>
            </div>
            <div class="topbar-right">
                <div class="tb-search">
                    <i class="bi bi-search" style="font-size:13px;"></i>
                    <span>بحث سريع...</span>
                </div>
               {{--  <div class="tb-icon-btn">
                    <i class="bi bi-bell"></i>
                    <div class="tb-notif-dot"></div>
                </div>
                <div class="tb-icon-btn d-none d-md-flex">
                    <i class="bi bi-moon"></i>
                </div> --}}
                @yield('topbar-action')
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="page-content">

            @if(session('success')|| session('message'))
                <div class="flash-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') ?? session('message')}}

                </div>
            @endif
            @if(session('error'))
                <div class="flash-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif



            @yield('content')

        </div>

        <!-- FOOTER -->
        <footer style="background:var(--ink);color:rgba(255,255,255,0.2);text-align:center;padding:16px 32px;font-size:11px;letter-spacing:2px;text-transform:uppercase;font-family:'DM Sans',sans-serif;margin-top:auto;">
            Store Managment System &nbsp;·&nbsp; © {{ date('Y') }}
        </footer>

    </div>
    <!-- ═══════════════════════════════════ -->

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const flashes = document.querySelectorAll('.flash-success, .flash-error, .flash-warning, .flash-info');
    flashes.forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-8px)';
            setTimeout(function () { el.remove(); }, 600);
        }, 3000);
    });
});
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
}
</script>
@stack('scripts')
</body>
</html>
