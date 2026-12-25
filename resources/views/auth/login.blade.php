<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.company_name') }}</title>
    @include('partials.og-meta')
    <link rel="icon" href="{{ asset('og-image.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --gold: #d4a856;
            --gold-light: #f5d89b;
            --navy: #0a2f52;
        }

        body {
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #07182a 0%, #0a2f52 42%, #1b1b1b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .gold-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(212,168,86,0.32), transparent 70%);
            border-radius: 50%;
            filter: blur(40px);
            animation: pulse 8s infinite ease-in-out;
        }
        .gold-circle:nth-child(1) { top: -50px; right: -50px; }
        .gold-circle:nth-child(2) { bottom: -60px; left: -40px; animation-delay: -3s; }

        @keyframes pulse {
            0% { transform: scale(0.95); opacity: 0.7; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.7; }
        }

        .login-card {
            width: 100%;
            max-width: 500px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            padding: 36px 34px 28px;
            backdrop-filter: blur(14px);
            border: 1px solid rgba(212,168,86,0.35);
            box-shadow: 0 0 35px rgba(0,0,0,0.35);
            position: relative;
        }
        .login-card::before {
            content: "";
            position: absolute;
            top: -2px; left: -2px; right: -2px; bottom: -2px;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(212,168,86,0.6), transparent, rgba(212,168,86,0.3));
            z-index: -1;
        }
        .login-card::after {
            content: "";
            position: absolute;
            top: 0; left: 18%; right: 18%;
            height: 3px;
            border-radius: 0 0 8px 8px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .logo-img {
            width: 92px;
            height: 92px;
            border-radius: 15px;
            object-fit: cover;
            border: 3px solid var(--gold);
            box-shadow: 0 6px 18px rgba(212,168,86,0.45);
            margin-left: 15px;
        }
        .company-name {
            font-size: 28px;
            font-weight: 900;
            color: var(--gold-light);
            text-shadow: 0 0 8px rgba(212,168,86,0.55);
            margin: 0;
        }
        .system-title { color: #ddd; font-size: 17px; margin: 4px 0 0; }
        .system-subtitle { color: #bbb; font-size: 14px; margin: 2px 0 0; }

        .input-container { position: relative; }
        .input-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
            font-size: 18px;
        }
        .form-label { color: #f1f5f9; font-weight: 700; }
        .form-control {
            border-radius: 12px;
            height: 48px;
            padding-right: 45px;
            padding-left: 45px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            color: #fff;
            text-align: center;
            font-weight: 700;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.25);
            border-color: var(--gold);
            box-shadow: 0 0 8px rgba(212,168,86,0.55);
            color: #fff;
        }
        .password-toggle {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gold);
            background: none;
            border: none;
            font-size: 18px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .password-toggle:hover { color: var(--gold-light); }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 6px 0 14px;
        }
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #f1f5f9;
            font-weight: 700;
            cursor: pointer;
            user-select: none;
            margin: 0;
        }
        .remember-me input {
            width: 18px;
            height: 18px;
            accent-color: var(--gold);
            cursor: pointer;
        }
        .btn-login {
            background: linear-gradient(135deg, #b88a33, #d4a856, #b88a33);
            color: #1b1b1b;
            font-weight: 800;
            font-size: 18px;
            padding: 14px;
            width: 100%;
            border-radius: 12px;
            margin-top: 10px;
            border: none;
            box-shadow: 0 6px 15px rgba(212,168,86,0.45);
            position: relative;
            overflow: hidden;
        }
        .btn-login::before {
            content: "";
            position: absolute;
            top: 0; left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.45), transparent);
            transition: 0.6s;
        }
        .btn-login:hover::before { left: 100%; }
        .btn-login:hover { box-shadow: 0 8px 20px rgba(212,168,86,0.75); color: #1b1b1b; }

        .producer-company {
            color: #ccc;
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .producer-company a {
            color: var(--gold);
            font-weight: 700;
            text-decoration: none !important;
        }
        .alert { border-radius: 12px; }
    </style>
</head>
<body>
    <div class="gold-circle"></div>
    <div class="gold-circle"></div>

    <div class="login-card">
        <div class="d-flex align-items-center mb-4">
            <img src="{{ asset('/img/color_logoo.jpg') }}" class="logo-img" alt="Logo">
            <div>
                <h2 class="company-name">{{ config('app.company_name') }}</h2>
                <p class="system-title">منظومة الشؤون الإدارية</p>
                <p class="system-subtitle">إدارة فعالة للشؤون والموارد البشرية</p>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني أو اسم المستخدم</label>
                <div class="input-container">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="login" class="form-control" required autocomplete="username" autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">كلمة المرور</label>
                <div class="input-container">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                    <button type="button" class="password-toggle" id="togglePassword" aria-label="إظهار كلمة المرور">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="remember-row">
                <label class="remember-me">
                    <input type="checkbox" name="remember" value="1">
                    تذكرني
                </label>
            </div>
            <button class="btn-login" type="submit">
                <i class="fas fa-sign-in-alt ms-2"></i> تسجيل الدخول
            </button>
        </form>

        <div class="producer-company">
            منظومة برمجية مقدمة من
            <a href="https://www.2metech.com" target="_blank" rel="noopener">شركة 2ME للحلول التقنية</a>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').onclick = function () {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !show);
            icon.classList.toggle('fa-eye-slash', show);
            this.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
        };
    </script>
</body>
</html>
