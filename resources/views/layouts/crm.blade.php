<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRM — إدارة الزبائن')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
      <link href="{{ asset('css/CRMstyle.css') }}" rel="stylesheet">
</head>
<body>
<div class="app-shell">

    <div class="sb-overlay" id="sbOverlay" onclick="closeSb()"></div>

    <aside class="sidebar" id="sidebar">

        <nav class="sb-nav">
            <div class="sb-section">الرئيسية</div>
            <a href="{{ route('crm.dashboard') }}"  class="sb-link @if(request()->routeIs('crm.dashboard'))  active @endif">
                <div class="sb-icon"><i class="bi bi-grid-1x2"></i></div> لوحة التحكم
            </a>
            <a href="{{ route('crm.customers') }}"  class="sb-link @if(request()->routeIs('crm.customers*')) active @endif">
                <div class="sb-icon"><i class="bi bi-people"></i></div> الزبائن

            </a>
            <a href="{{ route('crm.marketing') }}"  class="sb-link @if(request()->routeIs('crm.marketing'))  active @endif">
                <div class="sb-icon"><i class="bi bi-megaphone"></i></div> التسويق

            </a>
            <div class="sb-section">النظام</div>
            <a href="{{ route('logout') }}" class="sb-link">
                <div class="sb-icon"><i class="bi bi-box-arrow-right"></i></div> تسجيل الخروج
            </a>
        </nav>

    </aside>

    <div class="main-area">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="tb-btn d-lg-none" onclick="openSb()"><i class="bi bi-list"></i></button>
                <div class="tb-crumb d-none d-md-flex">
                    <i class="bi bi-house" style="font-size:12px;"></i>
                    <i class="bi bi-chevron-left" style="font-size:10px;color:var(--cream-2);"></i>
                    <span>@yield('page-title','لوحة التحكم')</span>
                </div>
            </div>
            <div class="tb-right">
                @yield('topbar-action')
            </div>
        </header>

        <div class="page-content">

            @if(session('success')||session('error')||session('warning')||session('info')||$errors->any())
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:24px;" id="flashWrap">
                @if(session('success'))
                <div style="display:flex;align-items:flex-start;gap:11px;padding:13px 40px 13px 16px;border-radius:11px;font-size:13px;font-weight:500;line-height:1.5;position:relative;background:#eef4f0;color:#1e5c44;border:1px solid rgba(122,158,142,.3);border-right:3px solid #7a9e8e;animation:flashIn .4s cubic-bezier(.22,1,.36,1) both;">
                    <i class="bi bi-check-circle-fill" style="margin-top:1px;flex-shrink:0;"></i>
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;opacity:.4;color:inherit;" onmouseenter="this.style.opacity='.9'" onmouseleave="this.style.opacity='.4'">✕</button>
                </div>
                @endif
                @if(session('error'))
                <div style="display:flex;align-items:flex-start;gap:11px;padding:13px 40px 13px 16px;border-radius:11px;font-size:13px;font-weight:500;line-height:1.5;position:relative;background:#f5eaea;color:#8b2a2a;border:1px solid rgba(181,119,122,.25);border-right:3px solid #b5777a;animation:flashIn .4s cubic-bezier(.22,1,.36,1) both;">
                    <i class="bi bi-exclamation-circle-fill" style="margin-top:1px;flex-shrink:0;"></i>
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;opacity:.4;color:inherit;" onmouseenter="this.style.opacity='.9'" onmouseleave="this.style.opacity='.4'">✕</button>
                </div>
                @endif
                @if($errors->any())
                <div style="display:flex;align-items:flex-start;gap:11px;padding:13px 40px 13px 16px;border-radius:11px;font-size:13px;font-weight:500;line-height:1.5;position:relative;background:#f5eaea;color:#8b2a2a;border:1px solid rgba(181,119,122,.25);border-right:3px solid #b5777a;animation:flashIn .4s cubic-bezier(.22,1,.36,1) both;">
                    <i class="bi bi-exclamation-circle-fill" style="margin-top:1px;flex-shrink:0;"></i>
                    <span>{{ $errors->first() }}</span>
                    <button onclick="this.parentElement.remove()" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;opacity:.4;color:inherit;">✕</button>
                </div>
                @endif
            </div>
            @endif

            @yield('content')
        </div>

        <footer style="background:var(--ink);color:rgba(255,255,255,.2);text-align:center;padding:16px 32px;font-size:11px;letter-spacing:2px;text-transform:uppercase;font-family:'DM Sans',sans-serif;">
           CRM System &nbsp;·&nbsp; © {{ date('Y') }}
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openSb(){document.getElementById('sidebar').classList.add('open');document.getElementById('sbOverlay').classList.add('open');}
function closeSb(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sbOverlay').classList.remove('open');}
document.addEventListener('DOMContentLoaded',function(){
    var f=document.querySelectorAll('#flashWrap > div');
    function dismiss(){f.forEach(function(el){el.style.transition='opacity .4s ease,transform .4s ease';el.style.opacity='0';el.style.transform='translateY(-8px)';setTimeout(function(){el.remove();},400);});}
    if(f.length)setTimeout(dismiss,4000);
    document.querySelectorAll('input,textarea,select').forEach(function(i){i.addEventListener('keydown',dismiss,{once:true});i.addEventListener('click',dismiss,{once:true});});
});
</script>
@stack('scripts')
</body>
</html>
