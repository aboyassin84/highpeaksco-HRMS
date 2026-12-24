<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - شركة 2ME</title>
    <!-- تضمين Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- تضمين Google Fonts لخط Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@700&display=swap" rel="stylesheet">
    <!-- CSS مخصص -->
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e1ebf5, #c5d9f1);
            font-family: 'Cairo', sans-serif;
            padding: 15px;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
            background-color: #ffffff;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            text-align: center;
            padding: 10px 20px;
        }

        .company-logo {
            max-width: 120px;
            height: auto;
            margin: 0 auto 12px;
            border-radius: 9px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .company-name {
            font-size: 1.8rem;
            font-weight: 800;
            color: #007bff;
            margin-bottom: 10px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        .system-title {
            font-size: 1.3rem;
            color: #2c3e50;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .form-control {
            border-radius: 8px;
            padding: 11px;
            text-align: center;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .form-check-label {
            color: #555;
        }

        .alert {
            border-radius: 8px;
            font-weight: 500;
        }

        .producer-company {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .producer-company span {
            color: #007bff;
            font-weight: 700;
        }
        .producer-company {
    cursor: pointer;
    text-decoration: none;
    color: inherit;
}
a {
    text-decoration: none;
    color: inherit;
}

        /* تنسيقات للشاشات الصغيرة */
        @media (max-width: 576px) {
            .login-card {
                padding: 20px 20px;
                border-radius: 12px;
            }

            .company-name {
                font-size: 1.6rem;
            }

            .system-title {
                font-size: 1.1rem;
            }

            .company-logo {
                max-width: 130px;
            }
        }
    </style>
</head>

<body>
    <div class="login-card">
        <!-- شعار الشركة -->
        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo img-fluid">

        <!-- اسم الشركة -->
        <h1 class="company-name">{{ config('app.company_name') }}</h1>

        <!-- عنوان النظام -->
        <p class="system-title">منظومــة الشؤون الإداريـــة </p>

        <!-- رسالة الخطأ إذا وُجدت -->
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- نموذج تسجيل الدخول -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- حقل البريد الإلكتروني أو اسم المستخدم -->
            <div class="mb-3">
                <label for="login" class="form-label">البريد الإلكتروني أو اسم المستخدم</label>
                <input id="login" type="text" name="login"
                    class="form-control @error('login') is-invalid @enderror"
                    value="{{ old('login') }}" required autofocus style="text-align: center;">
                @error('login')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- حقل كلمة المرور -->
            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور</label>
                <input id="password" type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required style="text-align: center;">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- تذكرني -->
            <div class="form-check mb-3" style="text-align: right;">
                <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                <label for="remember_me" class="form-check-label">تذكرني</label>
            </div>

            <!-- زر تسجيل الدخول -->
            <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
        </form>

        <!-- اسم الشركة المنتجة -->
          <a href="https://2metech.net" target="_blank">
    <div class="producer-company">
        منظومة برمجية من <span>شركة 2ME للحلول التقنية</span>
    </div>
</a>
    </div>

    <!-- تضمين Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>