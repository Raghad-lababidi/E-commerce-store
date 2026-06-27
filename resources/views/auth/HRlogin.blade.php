<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/HRstyle.css') }}" rel="stylesheet">
</head>
<body style="background:var(--ink);">

<div class="login-page">

      <!-- FORM SIDE -->
    <div class="login-form-side">
        <div class="login-form-inner">

            <div class="login-heading">مرحباً بعودتك</div>
            <div class="login-subhead">سجّل دخولك للوصول إلى لوحة التحكم</div>

            @if(session('error'))
                <div class="flash-error" style="margin-bottom:20px;">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div>
                    <label class="form-label">اسم المستخدم </label>
                    <div class="input-wrap">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="username" class="form-input" placeholder="ادخل اسم المستخدم " required>
                    </div>
                </div>
                <div>
                    <label class="form-label">كلمة المرور</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password" class="form-input" placeholder="••••••••"  required>
                    </div>
                </div>

                <div class="login-extras">

                    <a href="#" class="login-forgot">نسيت كلمة المرور؟</a>
                </div>

                <button type="submit" class="btn btn-primary btn-w-full" style="padding:12px;font-size:14px;letter-spacing:0.5px;">
                    <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                </button>
            </form>

            <div class="login-footer-text">
                نظام إدارة المتجر · {{ date('Y') }}
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
