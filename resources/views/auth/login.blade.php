<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - {{ config('app.company_name') }}</title>
    <link rel="icon" href="{{ asset('img/logoo.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --navy: #0a2f52;
            --navy-2: #07182a;
            --gold: #c9a24b;
            --gold-2: #f5d78a;
        }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: 'Cairo', sans-serif;
            background: #07182a;
            color: #0f172a;
        }
        .login-shell {
            min-height: 100%;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
        }
        .login-brand {
            position: relative;
            overflow: hidden;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
            background:
                radial-gradient(90% 70% at 80% 0%, rgba(245, 215, 138, .22), transparent 46%),
                linear-gradient(160deg, #07182a 0%, #0a2f52 55%, #14375f 100%);
        }
        .login-brand::after {
            content: '';
            position: absolute;
            inset: auto -80px -120px auto;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            border: 1px solid rgba(245, 215, 138, .22);
        }
        .brand-crest {
            width: 86px;
            height: 86px;
            border-radius: 22px;
            object-fit: cover;
            border: 2px solid var(--gold);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .28);
        }
        .brand-kicker {
            margin: 28px 0 8px;
            color: var(--gold-2);
            font-weight: 800;
            letter-spacing: .4px;
        }
        .brand-title {
            margin: 0;
            font-size: 34px;
            font-weight: 900;
            line-height: 1.35;
            max-width: 12ch;
        }
        .brand-sub {
            margin: 14px 0 0;
            color: #cbd5e1;
            font-size: 16px;
            max-width: 28ch;
        }
        .brand-foot {
            color: #94a3b8;
            font-size: 13px;
        }
        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 28px;
            background: #f4f7fb;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border: 1px solid #d6deea;
            border-radius: 24px;
            padding: 32px 28px 24px;
            box-shadow: 0 18px 40px rgba(10, 47, 82, .1);
        }
        .login-card h1 {
            margin: 0 0 6px;
            font-size: 26px;
            color: var(--navy);
            font-weight: 900;
        }
        .login-card p.lead {
            margin: 0 0 22px;
            color: #64748b;
            font-weight: 700;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: var(--navy);
            font-weight: 800;
            font-size: 14px;
        }
        .field {
            position: relative;
            margin-bottom: 16px;
        }
        .field i.lead-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
        }
        .field input {
            width: 100%;
            height: 48px;
            border: 1.5px solid #d6deea;
            border-radius: 14px;
            padding: 0 44px 0 44px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            background: #f8fafc;
            text-align: center;
        }
        .field input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(201, 162, 75, .16);
            background: #fff;
        }
        .toggle-pass {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #64748b;
            cursor: pointer;
        }
        .alert {
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 12px;
            background: #fef2f2;
            color: #991b1b;
            font-weight: 700;
            font-size: 14px;
        }
        .btn-login {
            width: 100%;
            height: 50px;
            margin-top: 6px;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(180deg, #c9a24b, #a9842f);
            color: #07182a;
            font-family: inherit;
            font-size: 17px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(201, 162, 75, .28);
        }
        .btn-login:hover { filter: brightness(1.06); }
        .producer {
            margin-top: 18px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }
        .producer a {
            color: var(--navy);
            font-weight: 800;
            text-decoration: none;
        }
        @media (max-width: 900px) {
            .login-shell { grid-template-columns: 1fr; }
            .login-brand { min-height: 220px; padding: 28px; }
            .brand-title { font-size: 26px; max-width: none; }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <section class="login-brand">
            <div>
                <img src="{{ asset('/img/color_logoo.jpg') }}" alt="Logo" class="brand-crest">
                <div class="brand-kicker">منظومة الشؤون الإدارية</div>
                <h2 class="brand-title">{{ config('app.company_name') }}</h2>
                <p class="brand-sub">إدارة الحضور، الرواتب، الموظفين، والعهدة من منصة واحدة.</p>
            </div>
            <div class="brand-foot">High Peaks HRMS</div>
        </section>

        <section class="login-panel">
            <div class="login-card">
                <h1>تسجيل الدخول</h1>
                <p class="lead">أدخل بياناتك للمتابعة إلى المنظومة</p>

                @if (session('error'))
                    <div class="alert">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <label>البريد الإلكتروني أو اسم المستخدم</label>
                    <div class="field">
                        <i class="fas fa-user lead-icon"></i>
                        <input type="text" name="login" required autocomplete="username" autofocus>
                    </div>

                    <label>كلمة المرور</label>
                    <div class="field">
                        <i class="fas fa-lock lead-icon"></i>
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <button type="button" class="toggle-pass" id="togglePassword" aria-label="إظهار كلمة المرور">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>

                    <button class="btn-login" type="submit">
                        دخول المنظومة
                    </button>
                </form>

                <div class="producer">
                    منظومة برمجية مقدمة من
                    <a href="https://www.2metech.com" target="_blank" rel="noopener">شركة 2ME للحلول التقنية</a>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
