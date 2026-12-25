<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير للدوريات والبوابات الأمنية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ===== إعدادات الصفحة ===== */
        @page {
            size: A4;
            margin: 14mm 20mm 14mm 20mm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Cairo, Tahoma, Arial, sans-serif;
            background: white;
            padding: 0;
            direction: rtl;
            color: #1a1a1a;
            font-size: 16.5px;        /* تم التكبير من 15px إلى 16.5px */
            line-height: 2.2;          /* تم التوسيع قليلاً للراحة */
            font-weight: 500;
        }
        
        .page {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
        }
        
        /* ===== HEADER ===== */
        .header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            border-bottom: 3px double #c9a84c;
            padding-bottom: 14px;
            margin-bottom: 22px;
            width: 100% !important;
        }
        
        .header-logo {
            flex: 0 0 80px !important;   /* زيادة بسيطة */
            text-align: center;
        }
        
        .header .logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            border: 2px solid #c9a84c;
            border-radius: 8px;
            padding: 4px;
            background: white;
            display: inline-block;
        }
        
        .logo-placeholder {
            width: 75px;
            height: 75px;
            background: linear-gradient(135deg, #1a3c6e, #c9a84c);
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;
            font-weight: bold;
        }
        
        .header-center {
            flex: 1 !important;
            text-align: center !important;
            padding: 0 18px;
        }
        
        .header-center .company-name {
            font-size: 25px;           /* تكبير الاسم */
            font-weight: 900;
            color: #1a3c6e;
            letter-spacing: 1px;
        }
        
        .header-center .company-name .gold {
            color: #c9a84c;
        }
        
        .header-center .company-sub {
            font-size: 15px;           /* تكبير قليل */
            color: #555;
            font-weight: 500;
        }
        
        .header-left {
            flex: 0 0 auto !important;
            text-align: left !important;
            font-size: 14px;           /* تكبير */
            color: #444;
            border-right: 2px solid #c9a84c;
            padding-right: 16px;
            min-width: 170px;
        }
        
        .header-left .ref {
            font-weight: 700;
            color: #1a3c6e;
            margin-bottom: 4px;
        }
        
        /* ===== TITLE ===== */
        .title {
            text-align: center;
            font-size: 24px;            /* تكبير واضح */
            font-weight: 900;
            color: #1a3c6e;
            margin: 18px 0 24px 0;
            padding: 10px 20px;
            background: #faf8f0;
            border-radius: 6px;
            border-right: 6px solid #c9a84c;
            border-left: 6px solid #c9a84c;
            letter-spacing: 0.5px;
        }
        
        /* ===== BODY ===== */
        .body-text {
            font-size: 17px;            /* تكبير النص الأساسي */
            font-weight: 500;
            line-height: 2.3;
            text-align: justify;
            margin-bottom: 14px;
            color: #1e1e1e;
        }
        
        .body-text .highlight {
            color: #1a3c6e;
            font-weight: 900;
        }
        
        .body-text .highlight-large {
            color: #1a3c6e;
            font-weight: 900;
            font-size: 19px;           /* تكبير الاسم */
        }
        
        .body-text .gold-text {
            color: #c9a84c;
            font-weight: 700;
        }
        
        .greeting {
            font-size: 19px;            /* تكبير التحية */
            font-weight: 900;
            color: #1a3c6e;
            margin-bottom: 12px;
        }
        
        /* ===== DRIVER DETAILS ===== */
        .driver-details {
            border: 1.5px solid #c9a84c;
            border-radius: 6px;
            overflow: hidden;
            margin: 14px 0 18px 0;
        }
        
        .driver-details .head {
            background: #1a3c6e;
            color: white;
            padding: 8px 18px;
            font-weight: 700;
            font-size: 16px;            /* تكبير */
        }
        
        .driver-details table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .driver-details td {
            padding: 6px 14px;
            border-bottom: 1px solid #f0ece0;
            font-size: 15.5px;           /* تكبير */
        }
        
        .driver-details tr:last-child td {
            border-bottom: none;
        }
        
        .driver-details .label-cell {
            background: #faf8f0;
            font-weight: 700;
            color: #1a3c6e;
            width: 32%;
            font-size: 15.5px;
        }
        
        .driver-details .value-cell {
            color: #1a1a1a;
            font-weight: 600;
            font-size: 15.5px;
        }
        
        /* ===== SIGNATURE & STAMP ===== */
        .signature-stamp-container {
            display: flex !important;
            justify-content: space-between !important;
            align-items: flex-end !important;
            margin-top: 40px;
            padding-top: 24px;
            border-top: 2px solid #c9a84c;
            gap: 50px;
            width: 100% !important;
        }
        
        /* التوقيع - جهة اليمين */
        .signature-box {
            flex: 0 0 35%;
            text-align: center;
        }
        
        .signature-box .sig-label {
            font-size: 16px;            /* تكبير */
            font-weight: 900;
            color: #1a3c6e;
            margin-bottom: 6px;
        }
        
        .signature-box .sig-line {
            height: 40px;              /* زيادة الارتفاع قليلاً */
            border-bottom: 1.5px solid #c9a84c;
            width: 70%;
            margin: 0 auto;
        }
        
        .signature-box .sig-sub {
            font-size: 13px;           /* تكبير */
            color: #777;
            margin-top: 4px;
            font-weight: 500;
        }
        
        /* الختم - جهة اليسار (أكبر) */
        .stamp-box {
            flex: 0 0 190px;
            text-align: center;
            border: 2px dashed #c9a84c;
            border-radius: 12px;
            padding: 24px 28px;
            background: rgba(250, 248, 240, 0.4);
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .stamp-box .stamp-placeholder {
            width: 100px;
            height: 100px;
            border: 2px dashed #c9a84c;
            border-radius: 50%;
            margin: 5px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #bbb;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.5);
        }
        
        .stamp-box .stamp-text {
            font-size: 18px;            /* تكبير */
            font-weight: 900;
            color: #1a3c6e;
            margin-top: 8px;
        }
        
        .stamp-box .stamp-sub {
            font-size: 14px;            /* تكبير */
            color: #777;
            font-weight: 500;
            margin-top: 3px;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            margin-top: 28px;
            padding-top: 14px;
            border-top: 1px solid #e0e0e0;
            font-size: 13px;            /* تكبير */
            color: #888;
            text-align: center;
            line-height: 1.8;
        }
        
        .footer .dot {
            display: inline-block;
            margin: 0 8px;
            color: #c9a84c;
        }
        
        /* ===== الطباعة ===== */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .page {
                padding: 0 !important;
                margin: 0 auto !important;
                max-width: 100% !important;
            }
            
            .signature-stamp-container {
                display: flex !important;
                justify-content: space-between !important;
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        
        <!-- ===== HEADER ===== -->
        <div class="header">
            <div class="header-logo">
                <img src="{{ asset('img/color_full_logo.jpg') }}" class="logo" alt="شعار الشركة">
            </div>
            <div class="header-center">
                <div class="company-name">شركة <span class="gold">القمم العالية</span> القابضة</div>
                <div class="company-sub">للمقاولات والاستثمار العقاري - بنغازي - ليبيا</div>
            </div>
            <div class="header-left">
                <div class="ref">التاريخ: <strong>{{ now()->format('Y-m-d') }}</strong></div>
                <div>المرجع: <strong>SEC-{{ $vehicle->id }}</strong></div>
            </div>
        </div>
        
        <!-- ===== TITLE ===== -->
        <div class="title">
            إلى الدوريات والبوابات الأمنية
        </div>
        
        <!-- ===== BODY ===== -->
        <div class="greeting">تحية طيبة وبعد...</div>
        
        <p class="body-text">
            نحن شركة <span class="highlight">القمم العالية القابضة</span> للمقاولات والاستثمار العقاري ومقرها (بنغازي)
        </p>
        
        <p class="body-text">
            نفيدكم بأن السيد <span class="highlight-large">{{ $driver ? $driver->name : '.........................' }}</span>
            @if($driver && isset($driver->license_number))
                ويحمل رخصة قيادة رقم (<strong class="gold-text">{{ $driver->license_number }}</strong>)
            @endif
            @if($driver && isset($driver->license_type))
                / <strong>{{ $driver->license_type }}</strong>
            @endif
            @php
                $nationality = '';
                if($driver && isset($driver->nationality)) {
                    $nationality = $driver->nationality;
                } elseif($driver && isset($driver->id_number)) {
                    $nationality = 'ليبيا';
                } else {
                    $nationality = 'ليبيا';
                }
            @endphp
            - <strong>{{ $nationality }}</strong> الجنسية.
            وهو مكلف بقيادة مركبة نوع <span class="highlight">{{ $vehicle->name }}</span> رقم 
            الهيكل (<strong>{{ $vehicle->chassis_number ?? 'غير محدد' }}</strong>) الموديل <strong>{{ $vehicle->year }}</strong>، 
            رقم اللوحة (<strong style="font-size: 20px; color: #c9a84c;">{{ $vehicle->plate_number }}</strong>) 
            اللون / <strong>{{ $vehicle->color ?? 'غير محدد' }}</strong> 
            يسمح له بقيادتها داخل الدولة الليبية فقط.
        </p>
        
        <p class="body-text" style="margin-top: 18px;">
            نأمل منكم تسهيل كافة الإجراءات له.
        </p>
        
        <p style="font-size: 18px; font-weight: 900; margin: 24px 0 12px 0; text-align: center; color: #c9a84c;">
            شاكرين حسن تعاونكم
        </p>
        
        <!-- ===== SIGNATURE & STAMP ===== -->
        <div class="signature-stamp-container">
            <!-- التوقيع - جهة اليمين -->
            <div class="signature-box">
                <div class="sig-label">مدير إدارة الشؤون الإدارية</div>
                <div class="sig-line"></div>
                <div class="sig-sub">التوقيع</div>
            </div>
            
            <!-- الختم - جهة اليسار (أكبر) -->
            <div class="stamp-box">
                <div class="stamp-placeholder">
                    <span>ختم</span>
                </div>
                <div class="stamp-text">ختم الشركة</div>
                <div class="stamp-sub">شركة القمم العالية القابضة</div>
            </div>
        </div>
        
        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <span>تم إنشاء هذا التقرير بتاريخ {{ now()->format('Y-m-d') }}</span>
            <span class="dot">•</span>
            <span>نظام إدارة السيارات</span>
        </div>
        
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
        
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>