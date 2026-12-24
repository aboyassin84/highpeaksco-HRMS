<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير سكن الشركة الشامل</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a237e;
            --primary-light: #283593;
            --primary-dark: #0d1442;
            --secondary: #3949ab;
            --accent: #5c6bc0;
            --success: #2e7d32;
            --success-light: #e8f5e9;
            --warning: #e65100;
            --warning-light: #fff3e0;
            --danger: #b71c1c;
            --danger-light: #fce4ec;
            --info: #00695c;
            --info-light: #e0f2f1;
            --gold: #f9a825;
            --gold-light: #fff8e1;
            --bg-light: #f5f7fa;
            --gray: #78909c;
            --gray-light: #eceff1;
            --text-dark: #1a2332;
            --text-medium: #37474f;
            --text-light: #607d8b;
            --shadow: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-hover: 0 8px 32px rgba(0,0,0,0.15);
            --radius: 12px;
            --radius-sm: 8px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: #f0f2f5;
            color: var(--text-dark);
            font-size: 11pt;
            line-height: 1.6;
            padding: 20px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ========================================
           زر الطباعة
           ======================================== */
        .print-toolbar {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 9999;
            display: flex;
            gap: 10px;
            background: white;
            padding: 12px 18px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-light);
        }

        .btn-print {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
            font-size: 10pt;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 35, 126, 0.3);
        }

        .btn-back {
            background: var(--gray-light);
            color: var(--text-medium);
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-family: 'Tajawal', sans-serif;
            font-weight: 600;
            font-size: 10pt;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: #d5dbe0;
            transform: translateY(-2px);
        }

        /* ========================================
           الحاوية الرئيسية
           ======================================== */
        .report-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 40px 45px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        /* ========================================
           الهيدر
           ======================================== */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid var(--primary);
            padding-bottom: 20px;
            margin-bottom: 25px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            margin: -40px -45px 25px -45px;
            padding: 30px 45px;
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .company-info h1 {
            color: white;
            font-size: 22pt;
            font-weight: 800;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .company-info h1 i {
            color: var(--gold);
            font-size: 20pt;
        }

        .company-info .subtitle {
            color: rgba(255,255,255,0.8);
            font-size: 10pt;
            font-weight: 400;
        }

        .report-meta {
            text-align: left;
            color: rgba(255,255,255,0.85);
            font-size: 9pt;
            background: rgba(255,255,255,0.12);
            padding: 12px 18px;
            border-radius: var(--radius-sm);
            backdrop-filter: blur(4px);
        }

        .report-meta div {
            margin-bottom: 3px;
        }

        .report-meta i {
            margin-left: 6px;
            color: var(--gold);
        }

        /* ========================================
           لوحة الإحصائيات
           ======================================== */
        .stats-dashboard {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 18px 20px;
            border-radius: var(--radius-sm);
            text-align: center;
            border: 1px solid var(--gray-light);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card:nth-child(1)::before { background: linear-gradient(90deg, var(--primary), var(--secondary)); }
        .stat-card:nth-child(2)::before { background: linear-gradient(90deg, var(--info), #00897b); }
        .stat-card:nth-child(3)::before { background: linear-gradient(90deg, var(--success), #43a047); }
        .stat-card:nth-child(4)::before { background: linear-gradient(90deg, var(--gold), #fdd835); }

        .stat-card .stat-icon {
            font-size: 18pt;
            margin-bottom: 4px;
            display: block;
        }

        .stat-card .stat-value {
            font-size: 20pt;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1.2;
        }

        .stat-card .stat-label {
            font-size: 9pt;
            color: var(--text-light);
            font-weight: 500;
        }

        .stat-card:nth-child(2) .stat-value { color: var(--info); }
        .stat-card:nth-child(3) .stat-value { color: var(--success); }
        .stat-card:nth-child(4) .stat-value { color: var(--warning); }

        /* ========================================
           فلتر المشروع (في الطباعة)
           ======================================== */
        .filter-badge {
            display: inline-block;
            background: var(--gold-light);
            color: var(--warning);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 8pt;
            font-weight: 600;
            border: 1px solid #ffe082;
        }

        /* ========================================
           قسم السكن
           ======================================== */
        .housing-block {
            margin-bottom: 28px;
            border: 1px solid var(--gray-light);
            border-radius: var(--radius);
            overflow: hidden;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            page-break-inside: avoid;
            transition: var(--transition);
        }

        .housing-block:hover {
            box-shadow: var(--shadow-hover);
        }

        .housing-block-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .housing-block-header .housing-name {
            font-size: 14pt;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .housing-block-header .housing-name i {
            color: var(--gold);
        }

        .housing-block-header .housing-meta {
            display: flex;
            gap: 14px;
            font-size: 9pt;
            flex-wrap: wrap;
        }

        .housing-block-header .housing-meta span {
            background: rgba(255,255,255,0.15);
            padding: 4px 14px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .housing-block-header .housing-meta i {
            color: var(--gold);
        }

        /* ========================================
           شبكة الشقق
           ======================================== */
        .apartments-grid {
            padding: 18px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }

        .apartment-card {
            border: 2px solid var(--gray-light);
            border-radius: var(--radius-sm);
            overflow: hidden;
            background: white;
            transition: var(--transition);
        }

        .apartment-card:hover {
            border-color: var(--accent);
            box-shadow: 0 4px 16px rgba(92, 107, 192, 0.12);
        }

        .apartment-card-header {
            background: var(--gray-light);
            padding: 10px 14px;
            font-weight: 700;
            font-size: 10pt;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--gray-light);
            color: var(--text-medium);
        }

        .apartment-card-header .apt-occupancy {
            font-weight: 600;
            font-size: 9pt;
            color: var(--text-light);
        }

        .apartment-card-header .apt-occupancy .filled {
            color: var(--success);
            font-weight: 700;
        }

        /* ========================================
           شبكة الغرف - تصميم بصري محسّن
           ======================================== */
        .rooms-grid-visual {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            padding: 12px;
        }

        .room-card {
            border: 2px solid #e0e0e0;
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            text-align: center;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: var(--transition);
            position: relative;
        }

        .room-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        /* حالات الغرفة */
        .room-card.status-empty {
            border-color: var(--success);
            background: linear-gradient(135deg, #f1f8e9, #e8f5e9);
        }
        .room-card.status-empty .room-status-badge {
            background: var(--success);
            color: white;
        }

        .room-card.status-partial {
            border-color: var(--warning);
            background: linear-gradient(135deg, #fff8e1, #fff3e0);
        }
        .room-card.status-partial .room-status-badge {
            background: var(--warning);
            color: white;
        }

        .room-card.status-full {
            border-color: var(--danger);
            background: linear-gradient(135deg, #fce4ec, #fbe9e7);
        }
        .room-card.status-full .room-status-badge {
            background: var(--danger);
            color: white;
        }

        .room-card .room-number {
            font-weight: 800;
            font-size: 11pt;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .room-card .room-capacity-info {
            font-size: 8pt;
            color: var(--text-light);
            margin: 2px 0 4px;
        }

        .room-card .room-capacity-info strong {
            color: var(--text-dark);
        }

        /* شريط الإشغال */
        .room-occupancy-bar {
            height: 6px;
            background: rgba(0,0,0,0.08);
            border-radius: 4px;
            overflow: hidden;
            margin: 4px 0 6px;
            flex-shrink: 0;
        }

        .room-occupancy-bar .bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.6s ease;
        }

        .room-card.status-empty .bar-fill { background: var(--success); }
        .room-card.status-partial .bar-fill { background: linear-gradient(90deg, var(--warning), #ffb300); }
        .room-card.status-full .bar-fill { background: var(--danger); }

        /* وسام الحالة */
        .room-status-badge {
            display: inline-block;
            font-size: 7pt;
            font-weight: 700;
            padding: 2px 10px;
            border-radius: 12px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* ========================================
           قائمة الموظفين - محسّنة للأسماء الطويلة
           ======================================== */
        .room-employees-list {
            font-size: 7.5pt;
            color: var(--text-medium);
            text-align: right;
            margin-top: 4px;
            max-height: 60px;
            overflow-y: auto;
            line-height: 1.5;
            padding: 2px 4px;
            scrollbar-width: thin;
        }

        .room-employees-list::-webkit-scrollbar {
            width: 3px;
        }

        .room-employees-list::-webkit-scrollbar-thumb {
            background: var(--gray-light);
            border-radius: 4px;
        }

        .room-employees-list .emp-item {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 1px 0;
            font-size: 7.5pt;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .room-employees-list .emp-item i {
            color: var(--secondary);
            font-size: 7pt;
            flex-shrink: 0;
        }

        .room-employees-list .emp-item .emp-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            min-width: 0;
        }

        .room-empty-message {
            color: var(--success);
            font-weight: 700;
            font-size: 8pt;
            text-align: center;
            padding: 6px 0;
        }

        /* ========================================
           تذييل الصفحة
           ======================================== */
        .report-footer {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 3px solid var(--primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9pt;
            color: var(--text-light);
            flex-wrap: wrap;
            gap: 15px;
        }

        .report-footer .footer-left {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .report-footer .signature-area {
            text-align: center;
            min-width: 180px;
        }

        .report-footer .signature-area .signature-line {
            border-top: 2px solid var(--text-dark);
            margin-top: 35px;
            padding-top: 6px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 9pt;
        }

        /* ========================================
           حالة عدم وجود بيانات
           ======================================== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
            border: 2px dashed var(--gray-light);
            border-radius: var(--radius);
            background: var(--bg-light);
        }

        .empty-state i {
            font-size: 32pt;
            display: block;
            margin-bottom: 12px;
            color: var(--gray);
        }

        .empty-state h3 {
            color: var(--text-medium);
            margin-bottom: 6px;
        }

        /* ========================================
           تنسيق الطباعة - محسّن مع هوامش مناسبة
           ======================================== */
        @media print {
            /* إعادة تعيين هوامش الصفحة */
            @page {
                margin: 15mm 12mm 15mm 12mm !important;
                size: A4 portrait;
            }

            body {
                background: white !important;
                padding: 0 !important;
                font-size: 9.5pt !important;
                margin: 0 !important;
            }

            .print-toolbar {
                display: none !important;
            }

            .report-container {
                padding: 20px 25px !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .report-header {
                margin: -20px -25px 20px -25px !important;
                padding: 18px 25px !important;
                border-radius: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .report-header .company-info h1 {
                font-size: 16pt !important;
            }

            .report-meta {
                font-size: 8pt !important;
                padding: 8px 14px !important;
            }

            /* إحصائيات أصغر في الطباعة */
            .stats-dashboard {
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 8px !important;
                margin-bottom: 18px !important;
            }

            .stat-card {
                padding: 10px 12px !important;
            }

            .stat-card .stat-value {
                font-size: 15pt !important;
            }

            .stat-card .stat-label {
                font-size: 7.5pt !important;
            }

            .stat-card .stat-icon {
                font-size: 14pt !important;
            }

            /* شبكة الشقق في الطباعة - عمودين */
            .apartments-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 10px !important;
                padding: 12px !important;
            }

            /* شبكة الغرف في الطباعة - عمودين */
            .rooms-grid-visual {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                padding: 8px !important;
            }

            .room-card {
                min-height: 70px !important;
                padding: 6px 8px !important;
                border-width: 1.5px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .room-card .room-number {
                font-size: 9pt !important;
            }

            .room-card .room-capacity-info {
                font-size: 7pt !important;
            }

            .room-card .room-status-badge {
                font-size: 6.5pt !important;
                padding: 1px 8px !important;
            }

            .room-occupancy-bar {
                height: 4px !important;
                margin: 3px 0 4px !important;
            }

            .room-employees-list {
                font-size: 6.5pt !important;
                max-height: 45px !important;
                line-height: 1.4 !important;
            }

            .room-employees-list .emp-item {
                font-size: 6.5pt !important;
            }

            .room-employees-list .emp-item i {
                font-size: 6pt !important;
            }

            .room-empty-message {
                font-size: 7pt !important;
            }

            /* تصغير الهيدر في الطباعة */
            .housing-block-header {
                padding: 10px 16px !important;
            }

            .housing-block-header .housing-name {
                font-size: 12pt !important;
            }

            .housing-block-header .housing-meta {
                font-size: 7.5pt !important;
                gap: 8px !important;
            }

            .housing-block-header .housing-meta span {
                padding: 2px 10px !important;
            }

            .apartment-card-header {
                padding: 6px 10px !important;
                font-size: 8.5pt !important;
            }

            .apartment-card-header .apt-occupancy {
                font-size: 8pt !important;
            }

            .housing-block {
                margin-bottom: 15px !important;
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                page-break-inside: avoid !important;
            }

            .housing-block-header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                background: var(--primary) !important;
            }

            .housing-block-header .housing-meta span {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                background: rgba(255,255,255,0.15) !important;
            }

            .apartment-card {
                border: 1px solid #ddd !important;
                page-break-inside: avoid !important;
            }

            .apartment-card-header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                background: #f0f0f0 !important;
            }

            .room-card.status-empty {
                background: #f1f8e9 !important;
                border-color: var(--success) !important;
            }
            .room-card.status-partial {
                background: #fff8e1 !important;
                border-color: var(--warning) !important;
            }
            .room-card.status-full {
                background: #fce4ec !important;
                border-color: var(--danger) !important;
            }

            .room-status-badge {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .room-occupancy-bar .bar-fill {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .report-footer {
                margin-top: 18px !important;
                padding-top: 12px !important;
                font-size: 8pt !important;
            }

            .report-footer .signature-area .signature-line {
                margin-top: 25px !important;
                font-size: 8pt !important;
            }

            /* منع انقطاع الغرف في منتصف الصفحة */
            .room-card {
                page-break-inside: avoid !important;
            }
            .apartment-card {
                page-break-inside: avoid !important;
            }
        }

        /* ========================================
           استجابة للشاشات الصغيرة
           ======================================== */
        @media (max-width: 768px) {
            .report-container {
                padding: 20px !important;
            }
            .report-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                margin: -20px -20px 20px -20px !important;
                padding: 20px !important;
            }
            .report-meta {
                text-align: right;
                width: 100%;
            }
            .stats-dashboard {
                grid-template-columns: repeat(2, 1fr);
            }
            .apartments-grid {
                grid-template-columns: 1fr;
            }
            .rooms-grid-visual {
                grid-template-columns: 1fr;
            }
            .housing-block-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .housing-block-header .housing-meta {
                flex-wrap: wrap;
            }
            .print-toolbar {
                position: static;
                flex-wrap: wrap;
                margin-bottom: 15px;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .stats-dashboard {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .stat-card .stat-value {
                font-size: 15pt;
            }
            .rooms-grid-visual {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- ========================================
    شريط الأدوات (يختفي عند الطباعة)
    ======================================== -->
    <div class="print-toolbar no-print">
        <button onclick="window.print()" class="btn-print">
            <i class="fas fa-print"></i> طباعة التقرير
        </button>
        <a href="{{ route('Employee_housing.index') }}" class="btn-back">
            <i class="fas fa-arrow-right"></i> العودة للنظام
        </a>
    </div>

    <!-- ========================================
    الحاوية الرئيسية
    ======================================== -->
    <div class="report-container">

        <!-- ========================================
        الهيدر
        ======================================== -->
        <div class="report-header">
            <div class="company-info">
                <h1>
                    <i class="fas fa-building"></i>
                    تقرير سكن الشركة 
                </h1>
                <div class="subtitle">
                    <i class="fas fa-chevron-left" style="font-size: 7pt; margin: 0 4px;"></i>
                    تفصيلي لوحدات السكن، الشقق، الغرف، وتوزيع الموظفين
                </div>
            </div>
            <div class="report-meta">
                <div><i class="fas fa-calendar-alt"></i> تاريخ الطباعة: {{ now()->format('Y/m/d H:i') }}</div>
                <div><i class="fas fa-user"></i>نظام إدارة السكن بالشؤون الإدارية</div>
                @if(request('project_id'))
                    @php $proj = $projects->firstWhere('id', request('project_id')); @endphp
                    <div>
                        <i class="fas fa-filter"></i>
                        مصفى حسب: 
                        <span class="filter-badge">{{ $proj->name ?? 'غير محدد' }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- ========================================
        لوحة الإحصائيات
        ======================================== -->
        @php
            $totalHousing = $housingList->count();
            $totalEmployees = $housingList->sum('total_employees');
            $totalAvailable = $housingList->sum('available_spaces');
            $totalCapacity = $housingList->sum('total_capacity');
            $totalRooms = $housingList->sum(fn($h) => $h->apartments->sum(fn($a) => $a->rooms->count()));
            $occupancyRate = $totalCapacity > 0 ? round(($totalEmployees / $totalCapacity) * 100) : 0;
        @endphp

        <div class="stats-dashboard">
            <div class="stat-card">
                <span class="stat-icon">🏢</span>
                <div class="stat-value">{{ $totalHousing }}</div>
                <div class="stat-label">وحدات السكن</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon">🛏️</span>
                <div class="stat-value">{{ $totalRooms }}</div>
                <div class="stat-label">إجمالي الغرف</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon">👥</span>
                <div class="stat-value">{{ $totalEmployees }}</div>
                <div class="stat-label">الموظفين المقيمين</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon">📊</span>
                <div class="stat-value">{{ $occupancyRate }}%</div>
                <div class="stat-label">نسبة الإشغال الكلية</div>
            </div>
        </div>

        <!-- ========================================
        تفاصيل السكن
        ======================================== -->
        @forelse($housingList as $housing)
            <div class="housing-block">
                <div class="housing-block-header">
                    <div class="housing-name">
                        <i class="fas fa-home"></i>
                        {{ $housing->name }}
                    </div>
                    <div class="housing-meta">
                        <span><i class="fas fa-building"></i> {{ $housing->project->name ?? 'بدون مشروع' }}</span>
                        <span><i class="fas fa-users"></i> {{ $housing->total_employees }} موظف</span>
                        <span><i class="fas fa-chair"></i> {{ $housing->available_spaces }} مكان فاضي</span>
                        <span><i class="fas fa-percent"></i> 
                            {{ $housing->total_capacity > 0 ? round(($housing->total_employees / $housing->total_capacity) * 100) : 0 }}%
                        </span>
                    </div>
                </div>

                <div class="apartments-grid">
                    @foreach($housing->apartments as $apartment)
                        <div class="apartment-card">
                            <div class="apartment-card-header">
                                <span><i class="fas fa-door-open" style="color: var(--secondary);"></i> {{ $apartment->name }}</span>
                                <span class="apt-occupancy">
                                    <span class="filled">{{ $apartment->rooms->sum(fn($r) => $r->employees->count()) }}</span>
                                    /
                                    {{ $apartment->rooms->sum(fn($r) => $r->capacity) }}
                                    <span style="font-weight: 400; color: var(--text-light);">مقيم</span>
                                </span>
                            </div>

                            <div class="rooms-grid-visual">
                                @foreach($apartment->rooms as $room)
                                    @php
                                        $empCount = $room->employees->count();
                                        $capacity = $room->capacity;
                                        $percent = $capacity > 0 ? ($empCount / $capacity) * 100 : 0;

                                        if ($empCount == 0) $statusClass = 'status-empty';
                                        elseif ($empCount >= $capacity) $statusClass = 'status-full';
                                        else $statusClass = 'status-partial';

                                        $statusText = $empCount == 0 ? 'فارغة' : ($empCount >= $capacity ? 'ممتلئة' : 'متاحة');
                                    @endphp

                                    <div class="room-card {{ $statusClass }}">
                                        <div>
                                            <div class="room-number">
                                                غرفة {{ $room->room_number }}
                                                <span class="room-status-badge">{{ $statusText }}</span>
                                            </div>
                                            <div class="room-capacity-info">
                                                السعة: <strong>{{ $capacity }}</strong> |
                                                المقيمين: <strong>{{ $empCount }}</strong>
                                            </div>
                                        </div>

                                        <div class="room-occupancy-bar">
                                            <div class="bar-fill" style="width: {{ $percent }}%;"></div>
                                        </div>

                                        <div class="room-employees-list">
                                            @if($empCount > 0)
                                                @foreach($room->employees as $emp)
                                                    <div class="emp-item">
                                                        <i class="fas fa-user-circle"></i>
                                                        <span class="emp-name">{{ $emp->name }}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="room-empty-message">
                                                    <i class="fas fa-check-circle"></i> غرفة فارغة
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>لا توجد بيانات سكن لعرضها</h3>
                <p style="color: var(--text-light);">تأكد من إضافة وحدات سكنية أولاً، أو حاول تغيير معايير البحث</p>
            </div>
        @endforelse

        <!-- ========================================
        تذييل الصفحة
        ======================================== -->
        <div class="report-footer">
            <div class="footer-left">
                <div><i class="fas fa-file-alt" style="color: var(--primary);"></i> تم استخراج هذا التقرير آلياً من نظام إدارة سكن الشركة</div>
                <div><i class="fas fa-phone" style="color: var(--primary);"></i> للاستفسار: الإدارة العامة للموارد البشرية</div>
            </div>
            <div class="signature-area">
                <div class="signature-line">توقيع مسؤول السكن</div>
            </div>
        </div>

    </div>

</body>
</html>