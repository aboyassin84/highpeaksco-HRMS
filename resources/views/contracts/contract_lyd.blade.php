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
            line-height: 1.7;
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

        /* ===== CLAUSES ===== */
        .clause {
            margin-bottom: 10px;
            padding: 10px 16px;
            background: #fcfaf7;
            border-right: 3px solid #c9a84c;
            border-radius: 4px;
            font-size: 13.5px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .clause .clause-number {
            font-weight: 700;
            color: #b8942a;
            margin-left: 5px;
            font-size: 14px;
        }

        .clause p {
            margin: 0;
            line-height: 1.7;
        }

        .clause ul {
            margin: 4px 20px 0 0;
            padding-right: 15px;
            list-style: none;
        }

        .clause ul li {
            margin-bottom: 3px;
            position: relative;
            padding-right: 18px;
            font-size: 13.5px;
            line-height: 1.7;
        }

        .clause ul li::before {
            content: '◆';
            color: #c9a84c;
            position: absolute;
            right: 0;
            font-size: 8px;
            top: 3px;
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

        /* ===== شبكة البنود المدمجة ===== */
        .clauses-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 10px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .clauses-grid .clause {
            margin-bottom: 0;
        }

        /* ===== المعلومات الافتتاحية ===== */
        .info-box {
            margin-bottom: 18px;
            background: #faf6ed;
            padding: 12px 18px;
            border-radius: 6px;
            border-right: 4px solid #c9a84c;
            font-size: 13.5px;
            line-height: 2;
            page-break-inside: avoid;
            break-inside: avoid;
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
            padding: 12px 16px;
            border-radius: 6px;
            border-right: 4px solid #c9a84c;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .party-box .party-label {
            font-weight: 700;
            color: #b8942a;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .party-box .party-content {
            font-size: 13.5px;
            line-height: 1.7;
        }

        .party-box .party-content strong {
            color: #1a2a3a;
        }

        .party-box .party-content .highlight {
            color: #b8942a;
        }

        .intro-text {
            background: #f5f0e5;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 13.5px;
            text-align: center;
            border-right: 4px solid #c9a84c;
            border-left: 4px solid #c9a84c;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* ===== SIGNATURES ===== */
        .signatures-wrapper {
            margin-top: 25px;
            padding-top: 20px;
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
            padding: 0 15px;
        }

        .signatures-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 30px;
            margin-bottom: 10px;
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
            margin-bottom: 4px;
        }

        .signature-box .signature-title .gold-accent {
            color: #c9a84c;
        }

        .signature-box .signature-name {
            font-size: 13.5px;
            font-weight: 600;
            color: #1a2a3a;
        }

        .signature-box .signature-role {
            font-size: 11.5px;
            color: #7a6b58;
            margin-bottom: 5px;
        }

        .signature-box .signature-line {
            border-bottom: 1.5px solid #1a2a3a;
            width: 70%;
            margin: 6px auto 3px;
            height: 22px;
        }

        .signature-box .signature-label {
            font-size: 11px;
            color: #7a6b58;
            font-weight: 600;
        }

        .signature-box.gold-signature .signature-line {
            border-bottom-color: #b8942a;
        }

        /* ===== FOOTER ===== */
        .contract-footer {
            margin-top: 20px;
            padding-top: 12px;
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
            margin: 8px auto;
        }

        .print-button-container {
            text-align: center;
            margin-bottom: 20px;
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

            .clauses-grid {
                grid-template-columns: 1fr;
            }

            .signatures-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 5px;
            }
        }

        /* ============================================================ */
        /* ===== PRINT ===== */
        /* ============================================================ */
        @media print {
            body {
                background: #ffffff !important;
                padding: 5px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .contract-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 25px 35px 25px !important;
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
                padding-bottom: 12px !important;
                border-bottom: 2px solid #c9a84c !important;
                margin-bottom: 16px !important;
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
                font-size: 17px !important;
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

            .contract-title {
                font-size: 15px !important;
                padding: 7px 14px !important;
                margin-bottom: 16px !important;
            }

            /* ===== توسيع معتدل في الطباعة ===== */
            .info-box {
                padding: 10px 16px !important;
                margin-bottom: 16px !important;
                font-size: 13px !important;
                line-height: 1.8 !important;
            }

            .parties-grid {
                gap: 10px !important;
                margin-bottom: 16px !important;
            }

            .party-box {
                padding: 10px 14px !important;
            }

            .party-box .party-content {
                font-size: 13px !important;
                line-height: 1.7 !important;
            }

            .intro-text {
                padding: 8px 14px !important;
                margin-bottom: 16px !important;
                font-size: 13px !important;
            }

            /* ===== توسيع البنود في الطباعة ===== */
            .clause {
                padding: 10px 14px !important;
                margin-bottom: 8px !important;
                font-size: 13px !important;
            }

            .clause .clause-number {
                font-size: 14px !important;
            }

            .clause p {
                font-size: 13px !important;
                line-height: 1.7 !important;
            }

            .clause ul {
                margin: 4px 18px 0 0 !important;
            }

            .clause ul li {
                font-size: 13px !important;
                line-height: 1.7 !important;
                padding-right: 16px !important;
                margin-bottom: 2px !important;
            }

            .clause ul li::before {
                font-size: 8px !important;
                top: 3px !important;
            }

            .clauses-grid {
                gap: 8px !important;
                margin-bottom: 8px !important;
            }

            /* ===== الحفاظ على شبكة البنود في الطباعة ===== */
            .clauses-grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 8px !important;
                margin-bottom: 8px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .clauses-grid .clause {
                margin-bottom: 0 !important;
                padding: 10px 12px !important;
            }

            /* ===== منع تقسيم البنود ===== */
            .clause,
            .clause-gold,
            .clause-penalties,
            .clause-financial,
            .clause-legal,
            .clauses-grid,
            .clauses-grid .clause,
            .info-box,
            .parties-grid,
            .party-box,
            .intro-text,
            .contract-title,
            .signatures-wrapper,
            .signature-box,
            .contract-footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            /* ===== التواقيع ===== */
            .signatures-wrapper {
                margin-top: 20px !important;
                padding-top: 18px !important;
            }

            .signatures-row {
                display: grid !important;
                grid-template-columns: 1fr 1fr 1fr !important;
                gap: 25px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .signature-box .signature-title {
                font-size: 12.5px !important;
            }
            .signature-box .signature-name {
                font-size: 13px !important;
            }
            .signature-box .signature-role {
                font-size: 11px !important;
            }
            .signature-box .signature-line {
                height: 18px !important;
                margin: 5px auto 3px !important;
            }
            .signature-box .signature-label {
                font-size: 10.5px !important;
            }

            /* ===== الفوتر ===== */
            .contract-footer {
                margin-top: 18px !important;
                padding-top: 10px !important;
                font-size: 10.5px !important;
            }

            .footer-grid {
                gap: 10px !important;
            }

            .print-button-container {
                display: none !important;
            }
            .no-print {
                display: none !important;
            }

            /* ===== الألوان ===== */
            .clause,
            .clause-gold,
            .clause-penalties,
            .clause-financial,
            .clause-legal,
            .party-box,
            .contract-title,
            .signatures-wrapper::before,
            .info-box,
            .intro-text {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        @page {
            margin: 1.3cm 1.1cm;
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
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
                <div class="company-info">
                    <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }} <span class="gold">✦</span></div>
                    <div class="company-sub">للمقاولات والاستثمار العقاري</div>
                </div>
            </div>
            <div class="header-left">
                <div class="contract-title-main">
                    <span class="gold-text">✦</span> عقد عمل
                </div>
                <div class="contract-number">
                    <span class="gold-number">◆</span> الرقم الإشاري: {{ str_pad($employee->id, 6, '0', STR_PAD_LEFT) }}-{{ date('Y') }}
                </div>
                <div class="contract-date">📅 {{ now()->format('Y/m/d') }}</div>
            </div>
        </div>

        <!-- ===== TITLE ===== -->
        <div class="contract-title">
            <span class="gold-star">✦</span> تم إبرام هذا العقد بين كل من: <span class="gold-star">✦</span>
        </div>

        <!-- ===== DATE & REFERENCE ===== -->
        <div class="info-box">
            
            <p style="margin:0;margin-top:5px;">
                <strong>تم الاتفاق في يوم:</strong> {{ now()->translatedFormat('l / d/m/Y') }}م إبرام هذا العقد بين كل من:
            </p>
        </div>

        <!-- ===== PARTIES ===== -->
        <div class="parties-grid">
            <div class="party-box">
                <div class="party-label">◆ الطرف الأول</div>
                <div class="party-content">
                    <strong>{{ config('app.company_name', 'High Peaks Co') }}</strong> القابضة للمقاولات والاستثمار العقاري ويمثلها
                    السيد/ <strong>عبد الرحمن عبد الناصر المطردي</strong> بصفته <span class="highlight">المدير التنفيذي للشركة</span> ويشار إليها فيما بعد بـ <strong>(الشركة)</strong>.
                </div>
            </div>
            <div class="party-box">
                <div class="party-label">◆ الطرف الثاني</div>
                <div class="party-content">
                    السيد/ <strong>{{ $employee->name }}</strong>
                    <span style="color:#7a6b58;margin:0 4px;">|</span>
                    الجنسية: <strong>{{ $employee->nationality ?? '..........' }}</strong>
                    <span style="color:#7a6b58;margin:0 4px;">|</span>
                    رقم جواز السفر: <strong>{{ $employee->id_number ?? '..........' }}</strong>
                    <span style="color:#7a6b58;margin:0 4px;">|</span>
                    رقم الهاتف: <strong>{{ $employee->phone ?? '..........' }}</strong>
                </div>
                <div style="font-size:13px;margin-top:3px;color:#7a6b58;">
                    ويشار إليه فيما بعد بـ <strong>(الموظف)</strong>.
                </div>
            </div>
        </div>

        <div class="intro-text">
            وبعد أن أقر الطرفان بأهليتهما القانونية للتعاقد، فقد اتفقا على ما يلي:
        </div>

        <!-- ===== CLAUSES (مدمجة في شبكة 2x2) ===== -->
        <div class="clauses-grid">
            <!-- المادة الأولى -->
            <div class="clause clause-gold">
                <p><span class="clause-number">◆ المادة الأولى:</span> الوظيفة</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    يُعين الطرف الثاني لدى الشركة بوظيفة: <strong>{{ $employee->job_title ?? '..........' }}</strong>
                </p>
                <p style="margin-right:15px;font-size:13.5px;margin-top:3px;">
                    ويلتزم بأداء كافة المهام والمسؤوليات المتعلقة بالوظيفة أو أي مهام أخرى تدخل ضمن طبيعة العمل وتكلفه بها الإدارة.
                </p>
            </div>

            <!-- المادة الثانية -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة الثانية:</span> مدة العقد</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    مدة هذا العقد سنة ميلادية واحدة تبدأ من 
                    <strong>{{ $employee->contract_start_date ? \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') : '..........' }}م</strong> 
                    وتنتهي في 
                    <strong>{{ $employee->contract_end_date ? \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') : '..........' }}م</strong>
                </p>
                <p style="margin-right:15px;font-size:12.5px;color:#7a6b58;margin-top:3px;">
                    تتجدد تلقائياً لمدة مماثلة ما لم يخطر أحد الطرفين الآخر برغبته في عدم التجديد قبل ثلاثين يوماً.
                </p>
            </div>
        </div>

        <div class="clauses-grid">
            <!-- المادة الثالثة -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة الثالثة:</span> فترة التجربة</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    3 أشهر من تاريخ مباشرته العمل، ويحق للشركة إنهاء العقد خلال هذه الفترة إذا ثبت عدم ملاءمته للعمل.
                </p>
            </div>

            <!-- المادة الرابعة -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة الرابعة:</span> مكان العمل</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    مقر العمل الرئيسي بالشركة أو أي موقع أو مشروع تابع للشركة داخل ليبيا.
                </p>
            </div>
        </div>

        <!-- المادة الخامسة (منفردة) -->
        <div class="clause clause-financial">
            <p><span class="clause-number">◆ المادة الخامسة:</span> الراتب والمزايا</p>
            <ul>
                <li>يتقاضى الموظف راتباً شهرياً أساسياً قدره <strong>{{ number_format($employee->base_salary ?? 0, 2) }} دينار ليبي</strong>.</li>
                <li>تصرف الرواتب وفق النظام المالي المعتمد بالشركة.</li>
                <li>يحق للشركة منح مكافآت أو حوافز وفقاً لتقديرها ولوائحها الداخلية.</li>
            </ul>
        </div>

        <div class="clauses-grid">
            <!-- المادة السادسة -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة السادسة:</span> ساعات العمل</p>
                <ul>
                    <li><strong>6 أيام</strong> في الأسبوع</li>
                    <li><strong>10 ساعات</strong> يومياً</li>
                    <li>العطلة: الجمعة</li>
                    <li>نظام البصمة للحضور والانصراف</li>
                </ul>
            </div>

            <!-- المادة السابعة -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة السابعة:</span> الحضور والانضباط</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    يلتزم الموظف بسياسة الحضور والانصراف والإجازات والانضباط الوظيفي المعتمدة، وتعتبر جزءاً لا يتجزأ من هذا العقد.
                </p>
            </div>
        </div>

        <div class="clauses-grid">
            <!-- المادة الثامنة -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة الثامنة:</span> الإجازات</p>
                <ul>
                    <li><strong>30 يوماً</strong> إجازة سنوية مدفوعة الأجر بعد سنة خدمة كاملة</li>
                    <li>تمنح وفق احتياجات العمل وموافقة الإدارة</li>
                    <li>الإجازات المرضية بتقرير طبي معتمد</li>
                </ul>
            </div>

            <!-- المادة التاسعة -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة التاسعة:</span> الالتزامات الوظيفية</p>
                <ul>
                    <li>المحافظة على ممتلكات الشركة</li>
                    <li>تنفيذ تعليمات الإدارة</li>
                    <li>سرية المعلومات</li>
                    <li>عدم استغلال الوظيفة</li>
                    <li>الالتزام باللوائح الداخلية</li>
                </ul>
            </div>
        </div>

        <div class="clauses-grid">
            <!-- المادة العاشرة -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة العاشرة:</span> معدات العمل</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    يلتزم الموظف بالمحافظة على جميع المعدات والأدوات والعهد المسلمة إليه، ويكون مسؤولاً عن أي تلف أو فقدان ناتج عن الإهمال.
                </p>
            </div>

            <!-- المادة الحادية عشر -->
            <div class="clause clause-penalties">
                <p><span class="clause-number">◆ المادة الحادية عشرة:</span> الجزاءات التأديبية</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    تطبق الجزاءات المنصوص عليها في سياسة الشركة، بما في ذلك التأخير والغياب ومخالفة التعليمات الإدارية.
                </p>
            </div>
        </div>

        <div class="clauses-grid">
            <!-- المادة الثانية عشر -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة الثانية عشرة:</span> إنهاء العقد</p>
                <ul>
                    <li>انتهاء المدة وعدم التجديد</li>
                    <li>اتفاق الطرفين كتابة</li>
                    <li>استقالة الموظف بإشعار 30 يوماً</li>
                    <li>مخالفة جسيمة تستوجب إنهاء الخدمة</li>
                </ul>
            </div>

            <!-- المادة الثالثة عشر -->
            <div class="clause">
                <p><span class="clause-number">◆ المادة الثالثة عشرة:</span> تسليم العهد</p>
                <p style="margin-right:15px;font-size:13.5px;">
                    يلتزم الموظف عند انتهاء خدمته بإعادة جميع العهد والمستندات والمعدات قبل استكمال إجراءات المخالصة.
                </p>
            </div>
        </div>

        <!-- المادة الرابعة عشر (منفردة) -->
        <div class="clause clause-legal">
            <p><span class="clause-number">◆ المادة الرابعة عشرة:</span> أحكام عامة</p>
            <ul>
                <li>يخضع هذا العقد لأحكام قانون العمل الليبي واللوائح المعمول بها.</li>
                <li>تعتبر سياسة الحضور والانصراف والإجازات والانضباط الوظيفي جزءاً مكملاً لهذا العقد.</li>
                <li>أي تعديل على هذا العقد يجب أن يكون مكتوباً ومعتمداً من الشركة.</li>
                <li>حرر هذا العقد من نسختين أصليتين بيد كل طرف نسخة للعمل بموجبها.</li>
            </ul>
        </div>

        <!-- المادة الخامسة عشر (منفردة) -->
        <div class="clause clause-gold">
            <p><span class="clause-number">◆ المادة الخامسة عشرة:</span> السياسات واللوائح الداخلية</p>
            <p style="margin-right:15px;font-size:13.5px;line-height:1.7;">
                يقر الموظف بأنه اطلع على كافة السياسات واللوائح والتعليمات المعتمدة لدى الشركة، ويعتبر توقيعه على هذا العقد إقراراً منه بفهمه الكامل لجميع أحكامها والتزامه بتنفيذها.
            </p>
            <p style="margin-right:15px;font-size:13.5px;line-height:1.7;margin-top:4px;">
                كما تعتبر جميع السياسات واللوائح والقرارات الإدارية المعتمدة من الشركة، الحالية منها والمستقبلية، جزءاً لا يتجزأ من هذا العقد.
            </p>
        </div>

        <!-- ===== SIGNATURES ===== -->
        <div class="signatures-wrapper">
            <div class="signatures-row">
                <div class="signature-box">
                    <div class="signature-title"><span class="gold-accent">◆</span> الطرف الثاني (المستخدم)</div>
                    <div class="signature-name">{{ $employee->name }}</div>
                    <div class="signature-role">الموظف</div>
                    <div class="signature-line"></div>
                    <div class="signature-label">التوقيع</div>
                </div>
                <div class="signature-box">
                    <div class="signature-title"><span class="gold-accent">◆</span> الشؤون الإدارية</div>
                    <div class="signature-name">............................</div>
                    <div class="signature-role">مدير إدارة الشؤون الإدارية</div>
                    <div class="signature-line"></div>
                    <div class="signature-label">التوقيع</div>
                </div>
                <div class="signature-box gold-signature">
                    <div class="signature-title"><span class="gold-accent">◆</span> الطرف الأول - الشركة</div>
                    <div class="signature-name">عبد الرحمن المطردي</div>
                    <div class="signature-role">المدير التنفيذي للشركة</div>
                    <div class="signature-line"></div>
                    <div class="signature-label">التوقيع</div>
                </div>
            </div>
        </div>

        <!-- ===== FOOTER ===== -->
        <div class="contract-footer">
            <div class="footer-divider"></div>
            <div class="footer-grid">
                <div class="item">
                    <span>📅 التحرير:</span> {{ now()->format('d/m/Y') }}
                </div>
                <div class="item">
                    <span>📋 الرقم:</span> <span class="gold-text">{{ str_pad($employee->id, 6, '0', STR_PAD_LEFT) }}-{{ date('Y') }}</span>
                </div>
                <div class="item">
                    <span>🏢 الشركة:</span> {{ config('app.company_name', 'High Peaks Co') }}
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