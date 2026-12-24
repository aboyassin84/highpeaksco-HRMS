<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عقد عمل - {{ $employee->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Naskh+Arabic:wght@400;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Naskh Arabic', 'Traditional Arabic', 'Arial', serif;
            background: #f0ece6;
            color: #1a1a1a;
            padding: 20px;
            line-height: 1.6;
        }

        .contract-container {
            max-width: 850px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px 45px 30px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            position: relative;
            border: 2px solid #c9a84c;
        }

        .contract-container::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(135deg, #c9a84c 0%, #f4e2a3 30%, #c9a84c 60%, #f4e2a3 100%);
            border-radius: 11px;
            z-index: -1;
        }

        .gold-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #c9a84c, #f4e2a3, #c9a84c, transparent);
            margin: 15px 0;
        }

        .contract-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 15px;
            border-bottom: 2px solid #c9a84c;
            margin-bottom: 20px;
            gap: 15px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .company-logo {
            max-height: 60px;
            max-width: 85px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .company-info {
            display: flex;
            flex-direction: column;
        }

        .company-name {
            font-size: 17px;
            font-weight: 700;
            color: #1a2a3a;
            white-space: nowrap;
        }

        .company-name .gold {
            color: #b8942a;
        }

        .company-sub {
            font-size: 11px;
            color: #7a6b58;
            white-space: nowrap;
        }

        .header-left {
            text-align: left;
            padding-right: 15px;
            border-right: 2px solid #e8ddd0;
            flex-shrink: 0;
        }

        .contract-title-main {
            font-size: 20px;
            font-weight: 700;
            color: #1a2a3a;
            white-space: nowrap;
        }

        .contract-title-main .gold-text {
            color: #b8942a;
        }

        .contract-number {
            font-size: 12px;
            color: #7a6b58;
            font-weight: 600;
            white-space: nowrap;
        }

        .contract-number .gold-number {
            color: #b8942a;
        }

        .contract-date {
            font-size: 12px;
            color: #7a6b58;
            white-space: nowrap;
        }

        .contract-title {
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            color: #1a2a3a;
            padding: 8px 15px;
            background: linear-gradient(135deg, #faf6ed, #f5efe3);
            border-radius: 6px;
            margin-bottom: 18px;
            border-right: 4px solid #c9a84c;
            border-left: 4px solid #c9a84c;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .contract-title .gold-star {
            color: #c9a84c;
            margin: 0 5px;
        }

        .parties-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 18px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .party-box {
            background: #faf6ed;
            padding: 10px 15px;
            border-radius: 6px;
            border-right: 4px solid #c9a84c;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .party-box .party-label {
            font-weight: 700;
            color: #b8942a;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .party-box .party-content {
            font-size: 13px;
            line-height: 1.6;
        }

        .party-box .party-content strong {
            color: #1a2a3a;
        }

        .party-box .party-content .highlight {
            color: #b8942a;
        }

        .contract-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3px 30px;
            background: #faf6ed;
            padding: 10px 18px;
            border-radius: 6px;
            border-right: 4px solid #c9a84c;
            margin-bottom: 18px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            border-bottom: 1px dashed #e8ddd0;
            font-size: 13px;
        }

        .detail-item .label {
            color: #7a6b58;
            font-weight: 600;
        }

        .detail-item .value {
            font-weight: 700;
            color: #1a2a3a;
        }

        .detail-item .value.gold-value {
            color: #b8942a;
        }

        /* ===== CLAUSES ===== */
        .clause {
            margin-bottom: 8px;
            padding: 8px 14px;
            background: #fcfaf7;
            border-right: 3px solid #c9a84c;
            border-radius: 4px;
            font-size: 13px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .clause .clause-number {
            font-weight: 700;
            color: #b8942a;
            margin-left: 5px;
        }

        .clause p {
            margin: 0;
        }

        .clause ul {
            margin: 3px 18px 0 0;
            padding-right: 15px;
            list-style: none;
        }

        .clause ul li {
            margin-bottom: 2px;
            position: relative;
            padding-right: 16px;
            font-size: 13px;
        }

        .clause ul li::before {
            content: '◆';
            color: #c9a84c;
            position: absolute;
            right: 0;
            font-size: 8px;
            top: 2px;
        }

        .clause ul li strong {
            color: #1a2a3a;
        }

        .clause-gold {
            background: linear-gradient(135deg, #fdfaf2, #f8f0e0);
            border-right-color: #b8942a;
            border-right-width: 4px;
        }

        .clause-penalties {
            background: #fdf5f0;
            border-right-color: #c0392b;
        }

        .clause-financial {
            background: #f0f5fa;
            border-right-color: #2c6b9e;
        }

        .clause-legal {
            background: #f5f5f5;
            border-right-color: #6c7a89;
        }

        .clause .sub-label {
            font-weight: 600;
            font-size: 13px;
            margin-top: 4px;
            color: #1a2a3a;
        }

        .clause .sub-label.gold-label {
            color: #b8942a;
        }

        /* ===== شبكة البنود المدمجة (2x2) ===== */
        .clauses-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 8px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .clauses-grid .clause {
            margin-bottom: 0;
        }

        .signatures-wrapper {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #c9a84c;
            position: relative;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .signatures-wrapper::before {
            content: '✦';
            position: absolute;
            top: -13px;
            left: 50%;
            transform: translateX(-50%);
            color: #c9a84c;
            font-size: 18px;
            background: #fff;
            padding: 0 12px;
        }

        .signatures-row-employee-hr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 30px;
        }

        .signatures-row-company {
            display: flex;
            justify-content: center;
        }

        .signature-box {
            text-align: center;
            width: 100%;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .signature-box .signature-title {
            font-weight: 700;
            font-size: 13px;
            color: #1a2a3a;
            margin-bottom: 2px;
        }

        .signature-box .signature-title .gold-accent {
            color: #c9a84c;
        }

        .signature-box .signature-name {
            font-size: 13px;
            font-weight: 600;
            color: #1a2a3a;
        }

        .signature-box .signature-role {
            font-size: 11px;
            color: #7a6b58;
            margin-bottom: 2px;
        }

        .signature-box .signature-line {
            border-bottom: 1.5px solid #1a2a3a;
            width: 70%;
            margin: 4px auto 3px;
            height: 16px;
        }

        .signature-box .signature-label {
            font-size: 11px;
            color: #7a6b58;
            font-weight: 600;
        }

        .signature-box.gold-signature .signature-line {
            border-bottom-color: #b8942a;
        }

        .contract-footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid #e8ddd0;
            text-align: center;
            font-size: 11px;
            color: #7a6b58;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            margin-top: 5px;
        }

        .footer-grid .item span {
            font-weight: 600;
            color: #1a2a3a;
        }

        .footer-grid .item .gold-text {
            color: #b8942a;
        }

        .footer-divider {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #c9a84c, transparent);
            margin: 4px auto;
        }

        .print-button-container {
            text-align: center;
            margin-bottom: 10px;
        }

        .print-button {
            display: inline-block;
            padding: 10px 30px;
            background: #1a2a3a;
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            margin: 0 6px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 12px rgba(26, 42, 58, 0.2);
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 42, 58, 0.3);
        }

        .print-button-gold {
            background: linear-gradient(135deg, #b8942a, #c9a84c);
        }

        .print-button-gold:hover {
            background: linear-gradient(135deg, #c9a84c, #b8942a);
        }

        .print-button-back {
            background: #6c7a89;
        }

        .print-button-back:hover {
            background: #5a6b7c;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .contract-container {
                padding: 20px 15px;
            }

            .contract-header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .header-right {
                flex-direction: column;
                justify-content: center;
            }

            .company-name,
            .company-sub {
                white-space: normal;
            }

            .header-left {
                border-right: none;
                border-top: 2px solid #e8ddd0;
                padding-right: 0;
                padding-top: 10px;
                text-align: center;
            }

            .contract-title-main,
            .contract-number,
            .contract-date {
                white-space: normal;
            }

            .parties-grid {
                grid-template-columns: 1fr;
            }

            .parties-grid .party-box:last-child {
                grid-column: 1;
            }

            .contract-details {
                grid-template-columns: 1fr;
                padding: 10px 15px;
            }

            .clauses-grid {
                grid-template-columns: 1fr;
            }

            .signatures-row-employee-hr {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .signatures-row-company {
                flex-direction: column;
                align-items: center;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 5px;
            }
        }

        /* ===== PRINT ===== */
        @media print {
            body {
                background: #ffffff !important;
                padding: 3px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .contract-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 3px 10px 3px !important;
                max-width: 100% !important;
                border: 2px solid #c9a84c !important;
                background: #ffffff !important;
                margin: 0 !important;
            }

            .contract-container::before {
                display: none !important;
            }

            .contract-header {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                flex-direction: row !important;
                padding-bottom: 6px !important;
                border-bottom: 2px solid #c9a84c !important;
                margin-bottom: 18px !important;
                gap: 10px !important;
            }

            .header-right {
                display: flex !important;
                align-items: center !important;
                flex-direction: row !important;
                gap: 10px !important;
                flex-shrink: 0 !important;
            }

            .company-logo {
                max-height: 50px !important;
                max-width: 70px !important;
                display: block !important;
            }

            .company-info {
                display: flex !important;
                flex-direction: column !important;
            }

            .company-name {
                font-size: 15px !important;
                white-space: nowrap !important;
            }

            .company-sub {
                font-size: 10px !important;
                white-space: nowrap !important;
            }

            .header-left {
                text-align: left !important;
                padding-right: 12px !important;
                border-right: 2px solid #e8ddd0 !important;
                flex-shrink: 0 !important;
                border-top: none !important;
                padding-top: 0 !important;
            }

            .contract-title-main {
                font-size: 18px !important;
                white-space: nowrap !important;
            }

            .contract-number {
                font-size: 11px !important;
                white-space: nowrap !important;
            }

            .contract-date {
                font-size: 11px !important;
                white-space: nowrap !important;
            }

            /* ===== الحفاظ على شبكة البنود في الطباعة ===== */
            .clauses-grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 8px !important;
                margin-bottom: 4px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .clauses-grid .clause {
                margin-bottom: 0 !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            /* ===== منع تقسيم البنود ===== */
            .clause,
            .clause-gold,
            .clause-penalties,
            .clause-financial,
            .clause-legal,
            .clauses-grid,
            .clauses-grid .clause,
            .parties-grid,
            .party-box,
            .contract-details,
            .contract-title,
            .signatures-wrapper,
            .signature-box,
            .contract-footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .signatures-row-employee-hr {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 40px !important;
                margin-bottom: 14px !important;
            }

            .signatures-row-company {
                display: flex !important;
                justify-content: center !important;
            }

            .signature-box {
                width: 100% !important;
            }

            .signature-box .signature-line {
                border-bottom: 1.5px solid #1a2a3a !important;
            }

            .signature-box.gold-signature .signature-line {
                border-bottom-color: #b8942a !important;
            }

            .print-button-container {
                display: none !important;
            }

            .no-print {
                display: none !important;
            }

            .clause,
            .clause-gold,
            .clause-penalties,
            .clause-financial,
            .clause-legal,
            .party-box,
            .contract-details,
            .contract-title,
            .signatures-wrapper::before {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        @page {
            margin: 1.5cm 1.2cm;
        }
    </style>
</head>
<body>
    <div class="contract-container">
        <!-- ===== BUTTONS ===== -->
        <div class="print-button-container no-print">
            <button onclick="window.print()" class="print-button print-button-gold">
                🖨️ طباعة العقد
            </button>
            <a href="{{ url()->previous() }}" class="print-button print-button-back">
                ↩️ رجوع
            </a>
        </div>

        <!-- ===== HEADER ===== -->
        <div class="contract-header">
            <div class="header-right">
                <img src="{{ asset('img/color_full_logo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
                <div class="company-info">
                    <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }} <span class="gold">✦</span></div>
                    <div class="company-sub">للمقاولات و الاستثمار العقاري</div>
                </div>
            </div>
            <div class="header-left">
                <div class="contract-title-main">
                    <span class="gold-text">✦</span> عقد عمل
                </div>
                <div class="contract-number">
                    <span class="gold-number">◆</span> الرقم: {{ str_pad($employee->id, 6, '0', STR_PAD_LEFT) }}-{{ date('Y') }}
                </div>
                <div class="contract-date">📅 {{ now()->format('Y/m/d') }}</div>
            </div>
        </div>

        <!-- ===== TITLE ===== -->
        <div class="contract-title">
            <span class="gold-star">✦</span> تم إبرام هذا العقد بين كل من: <span class="gold-star">✦</span>
        </div>

        <!-- ===== PARTIES ===== -->
        <div class="parties-grid">
            <div class="party-box">
                <div class="party-label">◆ الطرف الأول</div>
                <div class="party-content">
                    شركة <strong>{{ config('app.company_name', 'High Peaks Co') }}</strong> للمقاولات و الاستثمار العقاري، ويمثلها السيد/ 
                    <strong>عبد الرحمن عبد الناصر المطردي</strong> <span class="highlight">المدير التنفيذي</span>.
                </div>
            </div>
            <div class="party-box">
                <div class="party-label">◆ الطرف الثاني</div>
                <div class="party-content">
                    السيد/ <strong>{{ $employee->name }}</strong> 
                    <span style="color:#7a6b58;margin:0 4px;">|</span>
                    الجنسية: <strong>{{ $employee->nationality ?? '..........' }}</strong>
                    <span style="color:#7a6b58;margin:0 4px;">|</span>
                    جواز سفر رقم: <strong>{{ $employee->id_number ?? '..........' }}</strong>
                </div>
            </div>
        </div>

        <!-- ===== CONTRACT DETAILS ===== -->
        <div class="contract-details">
            <div class="detail-item">
                <span class="label">المسمى الوظيفي</span>
                <span class="value gold-value">{{ $employee->job_title ?? '..........' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">الراتب الأساسي</span>
                <span class="value gold-value">{{ number_format($employee->base_salary ?? '------') }} {{ $employee->currency ?? 'دولار' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">مدة العقد</span>
                <span class="value">
                    @if($employee->contract_start_date && $employee->contract_end_date)
                        @php
                            $start = \Carbon\Carbon::parse($employee->contract_start_date);
                            $end = \Carbon\Carbon::parse($employee->contract_end_date);
                            $diff = $start->diff($end);
                            $duration = '';
                            if ($diff->y > 0) $duration .= $diff->y . ' سنوات ';
                            if ($diff->m > 0) $duration .= $diff->m . ' أشهر ';
                            if ($diff->d > 0 && $diff->y == 0) $duration .= $diff->d . ' أيام';
                            echo $duration ?: 'غير محددة';
                        @endphp
                    @else
                        سنة واحدة (قابلة للتجديد)
                    @endif
                </span>
            </div>
            <div class="detail-item">
                <span class="label">ساعات العمل</span>
                <span class="value">10 ساعات / 6 أيام</span>
            </div>
        </div>

        <!-- ===== CLAUSES (مدمجة في شبكة 2x2) ===== -->
        <div class="clauses-grid">
            <!-- البند الأول -->
            <div class="clause clause-gold">
        <p><span class="clause-number">◆ البند الأول:</span> موضوع العقد</p>
        <p style="margin-right:15px;font-size:13px;">
            يلتزم المستخدم بالعمل لدى الشركة بمسمى وظيفي / <strong>{{ $employee->job_title ?? '..........' }}</strong>، وذلك وفق التعليمات والتوجيهات الصادرة عن مديره المباشر، وبما يتوافق مع الأنظمة واللوائح المعتمدة داخل الشركة.
        </p>
    </div>

            <!-- البند الثاني -->
<!-- البند الثاني -->
<div class="clause">
    <p><span class="clause-number">◆ البند الثاني:</span> مدة العقد</p>
    <p style="margin-right:15px;font-size:13px;">
        مدة هذا العقد 
        @if($employee->contract_start_date && $employee->contract_end_date)
            @php
                $start = \Carbon\Carbon::parse($employee->contract_start_date);
                $end = \Carbon\Carbon::parse($employee->contract_end_date);
                $diff = $start->diff($end);
                $duration = '';
                
                if ($diff->y > 0) {
                    $duration .= $diff->y;
                    $duration .= $diff->y == 1 ? ' سنة ' : ' سنوات ';
                }
                if ($diff->m > 0) {
                    $duration .= $diff->m;
                    $duration .= $diff->m == 1 ? ' شهر ' : ' أشهر ';
                }
                if ($diff->d > 0 && $diff->y == 0) {
                    $duration .= $diff->d;
                    $duration .= $diff->d == 1 ? ' يوم' : ' أيام';
                }
                
                // إذا كانت المدة سنة واحدة بالضبط
                if ($diff->y == 1 && $diff->m == 0 && $diff->d == 0) {
                    $duration = 'سنة واحدة';
                }
            @endphp
            <strong>{{ $duration ?: 'سنة واحدة' }}</strong>
            ، تبدأ من تاريخ <strong>{{ $start->format('d/m/Y') }}</strong> 
            وتنتهي في تاريخ <strong>{{ $end->format('d/m/Y') }}</strong>،
        @else
            <strong>سنة واحدة</strong> من تاريخ مباشرة العمل،
        @endif
        قابلة للتجديد باتفاق الطرفين.
    </p>
</div>
        </div>

        <div class="clauses-grid">
            <!-- البند الثالث -->
            <div class="clause">
                <p><span class="clause-number">◆ البند الثالث:</span> مكان العمل</p>
                <p style="margin-right:15px;font-size:13px;">
                    يحدد مكان العمل داخل ليبيا في مواقع ومشاريع الشركة، ويجوز للشركة تكليف المستخدم بالعمل في أي موقع آخر تابع للشركة وفقاً لمقتضيات العمل.
                </p>
            </div>

            <!-- البند الرابع -->
            <div class="clause">
                <p><span class="clause-number">◆ البند الرابع:</span> فترة التجربة</p>
                <p style="margin-right:15px;font-size:13px;">
                    في حالة عدم إثبات الكفاءة في أول ثلاثة أشهر يتم إنهاء الخدمة الخاصة بالمستخدم، ويتحمل المستخدم تكاليف السفر ذهاباً وإياباً والتصاريح الأمنية عند إنهاء الخدمة خلال فترة التجربة. 
                    </p>
            </div>
        </div>

      <!-- البند الخامس (منفرد) -->
<div class="clause">
    <p><span class="clause-number">◆ البند الخامس:</span> أيام وساعات العمل</p>
    <ul style="padding-right:10px; margin-right:5px;">
        <li style="padding-right:8px;"><strong>أيام العمل الرسمية:</strong> تكون أيام العمل الرسمية ستة (6) أيام أسبوعياً.</li>
        <li style="padding-right:8px;"><strong>العطلة الأسبوعية:</strong> يكون يوم الجمعة هو العطلة الأسبوعية الرسمية.</li>
        <li style="padding-right:8px;"><strong>ساعات الدوام الرسمية:</strong> تكون ساعات العمل الأساسية عشر (10) ساعات يومياً، ويجوز للشركة متى اقتضت متطلبات العمل، تمديد ساعات الدوام وفقاً لاحتياجات العمل.</li>
        <li style="padding-right:8px;"><strong>الاجتماعات والمهام الإضافية:</strong> يلتزم الموظف بحضور الاجتماعات أو المهام التي تُعقد خارج ساعات الدوام الرسمية متى كانت مرتبطة بمتطلبات العمل، وذلك بناءً على إشعار من الشركة.</li>
    </ul>
</div>

        <!-- البند السادس (منفرد) -->
        <div class="clause clause-financial">
            <p><span class="clause-number">◆ البند السادس:</span> الأجر والمزايا المالية</p>
            <p style="margin-right:15px;margin-top:3px;">
                <strong>1) الراتب الأساسي:</strong> يتقاضى المستخدم راتباً شهرياً وقدره {{ number_format($employee->base_salary ?? 2500, 2) }} {{ $employee->currency ?? 'دولار' }} صافي الراتب.
            </p>
            <p style="margin-right:15px;font-size:12px;color:#2c6b9e;margin-top:2px;">
                <strong>2) طريقة صرف الراتب:</strong> يصرف الراتب بالدينار الليبي حسب سعر الصرف يوم صرف الراتب.
            </p>
            <p style="margin-right:15px;font-size:12px;color:#2c6b9e;margin-top:2px;">
                <strong>3) المزايا المقدمة للمستخدم:</strong> تذاكر سفر ذهاباً وإياباً والتصاريح الأمنية، السكن والتنقل للعمل، وجبة واحدة أثناء العمل أو بدل إعانة (ثمن وجبة)، 30 يوماً إجازة سنوية مدفوعة الأجر بعد إكمال السنة الأولى من العمل مع إمكانية ترحيل الرصيد.
            </p>
        </div>

        <!-- البند السابع (منفرد) -->
        <div class="clause">
            <p><span class="clause-number">◆ البند السابع:</span> إنهاء العقد</p>
            <ul>
                <li><strong>1) في حالة استقالة المستخدم قبل نهاية العقد السنوي:</strong> يتحمل المستخدم تكاليف تذاكر السفر والتصاريح الأمنية.</li>
                <li><strong>2) في حال انتهاء مدة العقد وعدم رغبة المستخدم في التجديد:</strong> تتحمل الشركة تكاليف تذاكر السفر براً أو طيران على حسب المتوفر.</li>
            </ul>
        </div>

        <div class="clauses-grid">
            <!-- البند الثامن -->
            <div class="clause">
                <p><span class="clause-number">◆ البند الثامن:</span> التزامات المستخدم</p>
                <ul>
                    <li>الالتزام بالأنظمة و اللوائح الداخلية .</li>
                    <li>تنفيذ المهام الموكلة إليه بأمانة.</li>
                    <li>الحفاظ على سرية معلومات الشركة.</li>
                    <li>التقييد بتعليمات المدير المباشر.</li>
                </ul>
            </div>

            <!-- البند التاسع -->
            <div class="clause">
                <p><span class="clause-number">◆ البند التاسع:</span> التزامات الشركة</p>
                <ul>
                    <li>توفير بيئة عمل مناسبة.</li>
                    <li>توفير السكن والانتقالات للعمل.</li>
                </ul>
            </div>
        </div>

        <!-- البند العاشر (منفرد) -->
        <div class="clause">
            <p><span class="clause-number">◆ البند العاشر:</span> سرية المعلومات</p>
            <p style="margin-right:15px;font-size:13px;">
                يلتزم المستخدم بالمحافظة على كافة المعلومات والبيانات والمستندات التي يطلع عليها أثناء فترة عمله، ويُحظر عليه إفشاء أي منها لأي طرف ثالث دون إذن كتابي من الشركة.
            </p>
        </div>

        <div class="clauses-grid">
            <!-- البند الحادي عشر -->
            <div class="clause clause-penalties">
                <p><span class="clause-number">◆ البند الحادي عشر:</span> الجزاءات التأديبية</p>
                <ul>
                    <li>لفت نظر كتابي</li>
                    <li>إنذار أولى</li>
                    <li>إنذار نهائي</li>
                    <li>خصم حسب العقوبة</li>
                    <li>الإيقاف عن العمل مع حرمان من الأجر لمدة لا تتجاوز خمسة أيام</li>
                    <li>الفصل وفقاً لأحكام قانون العمل الليبي</li>
                </ul>
            </div>

            <!-- البند الثاني عشر -->
            <div class="clause clause-financial">
                <p><span class="clause-number">◆ البند الثاني عشر:</span> الجزاءات المالية</p>
                <ul>
                    <li>الإضرار بممتلكات الشركة نتيجة إهمال أو سوء استعمال، على أن يتحمل المستخدم قيمة الإصلاح أو الاستبدال.</li>
                    <li>التأخر المتكرر عن العمل دون عذر مشروع، بما لا يتجاوز خمسة أيام شهرياً.</li>
                    <li>أرتكاب مخالفة تؤدي إلى خسائر مالية مباشرة للشركة ، و يلتزم المستخدم بتعويض تلك الخسائر وفقا للتقارير الفنية و الإدارية المعتمدة .</li>
                </ul>
            </div>
        </div>

        <div class="clauses-grid">
            <!-- البند الثالث عشر -->
                <div class="clause">
    <p><span class="clause-number">◆ البند الثالث عشر:</span> تسليم المهام</p>
    <p>عند انتهاء علاقة العمل، يلتزم المستخدم بما يلي:</p>
    <ol>
        <li>تسليم كافة المستندات والوثائق والتقارير الفنية الخاصة بالعمل.</li>
        <li>إعادة جميع الأدوات والأجهزة والمعدات المسلّمة له.</li>
        <li>إعداد محضر تسليم واستلام يعتمد من الإدارة الفنية.</li>
        <li>لا تُصرف مستحقات المستخدم النهائية إلا بعد استكمال إجراءات التسليم وإخلاء الطرف.</li>
    </ol>
</div>

            <!-- البند الرابع عشر -->
            <div class="clause clause-legal">
                <p><span class="clause-number">◆ البند الرابع عشر:</span> أحكام عامة</p>
                <ul>
                    <li>يخضع هذا العقد لأحكام القوانين واللوائح المعمول بها داخل ليبيا.</li>
                    <li>أي خلاف ينشأ بين الطرفين يتم حله ودياً، وإن تعذر فيعرض على القضاء المختص.</li>
                    <li>حرر هذا العقد من نسختين أصليتين، بيد كل طرف نسخة للعمل بموجبها.</li>
                </ul>
            </div>
        </div>

        <!-- ===== SIGNATURES ===== -->
        <div class="signatures-wrapper">
            <div class="signatures-row-employee-hr">
                <div class="signature-box">
                    <div class="signature-title"><span class="gold-accent">◆</span> الطرف الثاني (المستخدم)</div>
                    <div class="signature-name">{{ $employee->name }}</div>
                    <div class="signature-role">المستخدم</div>
                    <div class="signature-line"></div>
                </div>

                <div class="signature-box">
                    <div class="signature-title"><span class="gold-accent">◆</span> الشؤون الإدارية (HR)</div>
                    <div class="signature-name">............................</div>
                    <div class="signature-role">مدير إدارة الشؤون الإدارية</div>
                    <div class="signature-line"></div>
                </div>
            </div>

            <div class="signatures-row-company">
                <div class="signature-box gold-signature" style="max-width:300px;">
                    <div class="signature-title"><span class="gold-accent">◆</span> الطرف الأول - الشركة</div>
                    <div class="signature-name">عبد الرحمن عبد الناصر المطردي</div>
                    <div class="signature-role">المدير التنفيذي للشركة</div>
                    <div class="signature-line"></div>
                </div>
            </div>
        </div>

                <!-- ===== FOOTER ===== -->
        <div class="contract-footer">
            <div class="footer-divider"></div>
            <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; padding:0 0px; flex-wrap:wrap; gap:10px;">
                <div style="display:flex; align-items:center; gap:5px;">
                    <span style="font-weight:600; color:#1a2a3a;">📅 التحرير:</span>
                    <span style="color:#7a6b58;">25/07/2026</span>
                </div>
                <div style="display:flex; align-items:center; gap:5px;">
                    <span style="font-weight:600; color:#1a2a3a;">📋 الرقم:</span>
                    <span style="color:#b8942a; font-weight:700;">{{ str_pad($employee->id, 6, '0', STR_PAD_LEFT) }}-{{ date('Y') }}</span>
                </div>
                <div style="display:flex; align-items:center; gap:5px;">
                    <span style="font-weight:600; color:#1a2a3a;">🏢 الشركة:</span>
                    <span style="color:#7a6b58;">{{ config('app.company_name', 'High Peaks Co') }}</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            if (window.location.search.includes('print=1')) {
                setTimeout(function() {
                    window.print();
                }, 800);
            }
        };
    </script>
</body>
</html>