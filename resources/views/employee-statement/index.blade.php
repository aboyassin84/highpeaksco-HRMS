@extends('layouts.app')

@section('title', 'كشف حساب موظف')

@section('content')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-shadow: 0 25px 45px rgba(0,0,0,0.18);
            --hover-shadow: 0 15px 50px rgba(0,0,0,0.12);
        }

        body {
            background: #f0f2f5;
        }

        /* بطاقة الفلتر الرئيسية */
        .filter-wrapper {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .filter-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1f36;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f2f5;
            display: flex;
            align-items: center;
        }

        .filter-title i {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-left: 12px;
            font-size: 24px;
        }

        /* تنسيق الحقول العادية */
        .form-control, .form-select {
            min-height: 45px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            padding: 8px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* تنسيق Select2 للموظفين فقط */
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 45px;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .select2-container--bootstrap-5 .select2-dropdown {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }

        /* بطاقة الموظف */
        .employee-profile-card {
            background: var(--primary-gradient);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .employee-profile-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(30deg);
        }

        .employee-avatar {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin-left: 20px;
            border: 3px solid rgba(255,255,255,0.3);
        }

        .employee-name-large {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .employee-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 13px;
            backdrop-filter: blur(5px);
        }

        /* بطاقة الشهر */
        .month-statement-card {
            background: white;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: all 0.3s ease;
            border: 2px solid #8ea9f8;
        }

        .month-statement-card:hover {
            box-shadow: var(--hover-shadow);
            transform: translateY(-3px);
        }

        .month-header {
            background: linear-gradient(33deg, #8ca0cdd9 0%, #f0f3ff 100%);
            padding: 20px 25px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .month-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1f36;
        }

        .month-title i {
            color: #667eea;
            margin-left: 10px;
        }

        .status-badge {
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-badge.excluded {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .status-badge.active {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .status-badge.inactive {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        /* شبكة المعلومات السريعة */
        .quick-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 25px;
        }

        .quick-info-item {
            background: #f8faff;
            padding: 15px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }

        .quick-info-label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .quick-info-value {
            font-size: 24px;
            font-weight: 700;
            color: #1a1f36;
        }

        .quick-info-sub {
            font-size: 11px;
            color: #94a3b8;
        }

        /* جدول التفاصيل المحسن */
        .details-table-enhanced {
            margin: 20px 25px 25px;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            overflow: hidden;
        }

        .details-table-enhanced table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table-enhanced th {
            background: #f8faff;
            padding: 12px 15px;
            font-size: 13px;
            font-weight: 600;
            color: #1a1f36;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .details-table-enhanced td {
            padding: 10px 15px;
            font-size: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }

        .details-table-enhanced tbody tr:hover {
            background: #f8faff;
        }

        .details-table-enhanced tfoot {
            background: #f1f5f9;
            font-weight: 600;
        }

        /* الخصومات المعفاة */
        .exempted-card-modern {
            background: linear-gradient(135deg, #fff1f1 0%, #ffe7e7 100%);
            border: 1px solid #fecaca;
            border-radius: 15px;
            padding: 15px 20px;
            margin: 0 25px 20px;
        }

        /* أزرار الطباعة */
        .print-btn-modern {
            background: white;
            color: #1a1f36;
            border: 1px solid #e2e8f0;
            padding: 10px 25px;
            border-radius: 40px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .print-btn-modern:hover {
            background: #f8faff;
            border-color: #667eea;
            color: #667eea;
        }

        .default-badge {
            background: #e0f2fe;
            color: #0369a1;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 20px;
            margin-right: 5px;
            display: inline-block;
        }
        
        .info-text {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
            display: block;
        }
        
        .info-text i {
            color: #667eea;
        }

        /* تنسيق تاريخ الصرف */
        .payment-date-badge {
            background: rgba(40, 167, 69, 0.1);
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .payment-date-badge.unpaid {
            background: rgba(255, 193, 7, 0.1);
            color: #ff9800;
            border-color: rgba(255, 193, 7, 0.2);
        }

        .payment-date-badge i {
            font-size: 14px;
        }

        /* ========== أنماط الطباعة الاحترافية ========== */
@media print {
    /* إخفاء كل عناصر التحكم */
    .filter-wrapper,
    .print-btn-modern,
    .btn-light,
    .btn-primary,
    .select2-container,
    footer,
    header,
    nav,
    .navbar,
    .sidebar,
    #projectSelect,
    #employeeSelect,
    #dateFromSelect,
    #dateToSelect,
    .info-text,
    .default-badge,
    button[type="submit"],
    a[href="{{ route('employee-statement.index') }}"],
    .no-print {
        display: none !important;
    }

    /* إعدادات الصفحة الأساسية */
    @page {
        size: A4;
        margin: 1cm; /* تقليل الهوامش بشكل كبير */
    }

    /* إعادة تعيين الجسم للطباعة */
    body {
        background: white !important;
        padding: 0 !important;
        margin: 0 !important;
        font-family: 'Segoe UI', 'Arial', sans-serif !important;
        line-height: 1.4 !important;
    }

    /* الحاوية الرئيسية */
    .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        background: white !important;
    }

    /* ===== رأس التقرير الاحترافي ===== */
    .report-header {
        display: block !important;
        margin-bottom: 25px !important;
        padding-bottom: 15px !important;
        border-bottom: 2px solid #667eea !important;
    }

    .company-info {
        text-align: center !important;
        margin-bottom: 15px !important;
    }

    .company-name {
        font-size: 28px !important;
        font-weight: bold !important;
        color: #1a1f36 !important;
        margin: 0 0 5px !important;
        letter-spacing: 1px !important;
    }

    .company-details {
        font-size: 12px !important;
        color: #64748b !important;
        margin: 0 !important;
    }

    .report-title {
        font-size: 20px !important;
        font-weight: 600 !important;
        color: #667eea !important;
        text-align: center !important;
        margin: 10px 0 5px !important;
    }

    .report-date {
        text-align: center !important;
        font-size: 11px !important;
        color: #94a3b8 !important;
        margin: 0 !important;
    }

    /* ===== بطاقة الموظف - نسخة مطبوعة محسنة ===== */
    .employee-profile-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border-radius: 12px !important;
        padding: 20px 25px !important;
        margin-bottom: 25px !important;
        box-shadow: none !important; /* إزالة الظلال للطباعة */
        page-break-inside: avoid;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .employee-avatar {
        width: 60px !important;
        height: 60px !important;
        background: rgba(255, 255, 255, 0.15) !important;
        border: 2px solid rgba(255, 255, 255, 0.3) !important;
        font-size: 30px !important;
    }

    .employee-name-large {
        font-size: 24px !important;
        font-weight: 700 !important;
        margin-bottom: 8px !important;
    }

    .employee-badge {
        background: rgba(255, 255, 255, 0.15) !important;
        padding: 4px 12px !important;
        border-radius: 20px !important;
        font-size: 11px !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    /* ===== شبكة المعلومات - أكثر إحكاماً ===== */
    .quick-info-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 12px !important;
        margin: 0 0 20px 0 !important;
    }

    .quick-info-item {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        padding: 12px 8px !important;
        text-align: center !important;
    }

    .quick-info-label {
        font-size: 11px !important;
        color: #64748b !important;
        margin-bottom: 4px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.3px !important;
    }

    .quick-info-value {
        font-size: 20px !important;
        font-weight: 700 !important;
        color: #1a1f36 !important;
        line-height: 1.2 !important;
    }

    .quick-info-sub {
        font-size: 9px !important;
        color: #94a3b8 !important;
    }

    /* ===== بطاقات الشهور - أكثر احترافية ===== */
    .month-statement-card {
        background: white !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        margin-bottom: 20px !important;
        page-break-inside: avoid;
        box-shadow: none !important;
    }

    .month-header {
        background: #f1f5f9 !important;
        padding: 15px 20px !important;
        border-bottom: 2px solid #667eea !important;
        border-radius: 12px 12px 0 0 !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }

    .month-title {
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #1a1f36 !important;
    }

    .month-title i {
        color: #667eea !important;
        margin-left: 8px !important;
    }

    /* تحسين شارات الحالة */
    .status-badge {
        padding: 5px 15px !important;
        border-radius: 30px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.3px !important;
    }

    /* ===== الجداول - تصميم احترافي للطباعة ===== */
    .details-table-enhanced {
        margin: 15px 20px 20px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        overflow: hidden !important;
    }

    .details-table-enhanced table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 11px !important;
    }

    .details-table-enhanced th {
        background: #f1f5f9 !important;
        color: #1a1f36 !important;
        font-weight: 600 !important;
        padding: 10px 12px !important;
        border-bottom: 2px solid #cbd5e1 !important;
        text-align: center !important;
        font-size: 11px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.3px !important;
    }

    .details-table-enhanced td {
        padding: 8px 12px !important;
        border-bottom: 1px solid #e2e8f0 !important;
        text-align: center !important;
    }

    .details-table-enhanced tbody tr:last-child td {
        border-bottom: none !important;
    }

    .details-table-enhanced tfoot {
        background: #f8fafc !important;
        border-top: 2px solid #cbd5e1 !important;
    }

    .details-table-enhanced tfoot td {
        font-weight: 700 !important;
        padding: 10px 12px !important;
    }

    /* عناوين الأقسام في الجداول */
    .details-table-enhanced h6 {
        padding: 15px 20px 5px !important;
        margin: 0 !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        letter-spacing: 0.3px !important;
    }

    /* ===== الخصومات المعفاة - تصميم محسن ===== */
    .exempted-card-modern {
        background: #fff1f0 !important;
        border-right: 4px solid #dc2626 !important;
        border-radius: 8px !important;
        margin: 0 20px 20px !important;
        padding: 15px 20px !important;
    }

    .exempted-card-modern .fw-bold[style*="color: #b91c1c"] {
        color: #b91c1c !important;
        font-size: 13px !important;
    }

  
 

    .stamp-placeholder {
        margin-top: 15px !important;
        font-size: 11px !important;
        color: #64748b !important;
        text-align: center !important;
    }

    /* ===== تحسينات عامة ===== */
    /* تجنب الأسطر اليتيمة */
    h1, h2, h3, h4, h5, h6 {
        page-break-after: avoid;
    }

    /* تجنب فصل الجداول */
    table {
        page-break-inside: avoid;
    }

    /* تحسين المسافات */
    .row {
        margin: 0 !important;
    }

    .col-12 {
        padding: 0 !important;
        width: 100% !important;
    }

    /* إزالة الهوامش الزائدة */
    .py-4 {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .mb-4 {
        margin-bottom: 15px !important;
    }

    /* تحسين عرض العملة */
    .quick-info-value + .quick-info-sub {
        margin-top: 2px !important;
    }

    /* خط فاصل بين الشهور */
    .month-statement-card:not(:last-child) {
        margin-bottom: 25px !important;
    }

    /* إظهار عناصر الطباعة فقط */
    .print-only {
        display: block !important;
    }
}

/* عناصر تظهر فقط في الطباعة */
.print-only {
    display: none;
}

/* رأس التقرير للطباعة */
.print-header {
    display: none;
}

@media print {
    .print-header {
        display: block !important;
    }
}

        /* عناصر تظهر فقط في الطباعة */
        .print-only {
            display: none;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- العنوان مع زر الطباعة -->
        <div class="row mb-4 no-print">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold" style="color: #1a1f36;">
                        <i class="fas fa-file-invoice me-2" style="color: #667eea;"></i>
                        كشف حساب موظف
                    </h2>
                    @if($employee && !empty($statementData))
                        <button onclick="window.print()" class="print-btn-modern">
                            <i class="fas fa-print"></i>
                            طباعة التقرير
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- فلتر البحث (يظهر فقط على الشاشة) -->
        <div class="row mb-4 no-print">
            <div class="col-12">
                <div class="filter-wrapper">
                    <div class="filter-title">
                        <i class="fas fa-sliders-h"></i>
                        بيانات البحث
                    </div>
                    
                    <form method="GET" action="{{ route('employee-statement.index') }}" id="statementForm">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted mb-2">المشروع</label>
                                <select name="project_id" id="projectSelect" class="form-select" required>
                                    <option value="">-- اختر المشروع --</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted mb-2">الموظف</label>
                                <select name="employee_id" id="employeeSelect" class="form-control select2" required {{ !$selectedProjectId ? 'disabled' : '' }}>
                                    <option value="">-- اختر الموظف --</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ $selectedEmployeeId == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->name }} ({{ $emp->job_number ?? 'EMP-'.$emp->id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- قسم الشهور: من وإلى -->
                            <div class="col-md-2">
                                <label class="form-label fw-bold text-muted mb-2">
                                    من شهر
                                    @if(empty($dateFrom) && empty($dateTo) && $selectedProjectId)
                                        <span class="default-badge">
                                            <i class="fas fa-clock"></i> آخر 3 شهور
                                        </span>
                                    @endif
                                </label>
                                <select name="date_from" id="dateFromSelect" class="form-select" {{ !$selectedProjectId ? 'disabled' : '' }}>
                                    <option value="">-- اختر --</option>
                                    @if(!empty($availableMonths))
                                        @foreach($availableMonths as $month)
                                            <option value="{{ $month['value'] }}" 
                                                {{ (string)$dateFrom == (string)$month['value'] ? 'selected' : '' }}>
                                                {{ $month['label'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @if($dateFrom)
                                    <span class="info-text">
                                        <i class="fas fa-check-circle text-success"></i> تم التحديد: {{ \Carbon\Carbon::parse($dateFrom)->format('Y-m') }}
                                    </span>
                                @endif
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label fw-bold text-muted mb-2">
                                    إلى شهر
                                    @if(empty($dateFrom) && empty($dateTo) && $selectedProjectId)
                                        <span class="default-badge">
                                            <i class="fas fa-clock"></i> الشهر الحالي
                                        </span>
                                    @endif
                                </label>
                                <select name="date_to" id="dateToSelect" class="form-select" {{ !$selectedProjectId ? 'disabled' : '' }}>
                                    <option value="">-- اختر --</option>
                                    @if(!empty($availableMonths))
                                        @foreach($availableMonths as $month)
                                            <option value="{{ $month['value'] }}" 
                                                {{ (string)$dateTo == (string)$month['value'] ? 'selected' : '' }}>
                                                {{ $month['label'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @if($dateTo)
                                    <span class="info-text">
                                        <i class="fas fa-check-circle text-success"></i> تم التحديد: {{ \Carbon\Carbon::parse($dateTo)->format('Y-m') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg px-5" style="background: var(--primary-gradient); border: none;">
                                    <i class="fas fa-chart-line me-2"></i>
                                    عرض كشف الحساب
                                </button>
                                <a href="{{ route('employee-statement.index') }}" class="btn btn-light btn-lg px-5 me-2">
                                    <i class="fas fa-redo me-2"></i>
                                    إعادة تعيين
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- نتائج البحث -->
        @if($employee && !empty($statementData))
            <!-- رأس الطباعة (يظهر فقط في النسخة المطبوعة) -->
            <div class="print-only print-header">
                <div class="company-logo">
                    <img src="{{ asset('logo.png') }}" alt="شعار الشركة" style="max-width: 50%; max-height: 50%;">
                </div>
                <div class="company-name">
                    <h1>{{ config('app.company_name', 'اسم الشركة') }}</h1>
                    <p style="font-size: 14px; font-weight: normal;">كشف حساب موظف</p>
                </div>
                <div style="width: 80px;"></div> <!-- للحفاظ على التوازن -->
            </div>

            <!-- بروفايل الموظف المحسن -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="employee-profile-card">
                        <div class="d-flex align-items-center">
                            <div class="employee-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="employee-name-large">{{ $employee->name }}</div>
                                <div class="d-flex flex-wrap gap-3">
                                    <span class="employee-badge">
                                        <i class="fas fa-id-card me-1"></i>
                                        كود: {{ $employee->job_number ?? 'EMP-'.$employee->id }}
                                    </span>
                                    <span class="employee-badge">
                                        <i class="fas fa-building me-1"></i>
                                        {{ $employee->department->name ?? 'غير محدد' }}
                                    </span>
                                    <span class="employee-badge">
                                        <i class="fas fa-calendar me-1"></i>
                                        تعيين: {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '-' }}
                                    </span>
                                    <span class="employee-badge">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        تاريخ التقرير: {{ now()->format('Y-m-d') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- عرض كل شهر -->
            @foreach($statementData as $month => $data)
                @if($data)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="month-statement-card">
                                <div class="month-header">
                                    <div class="d-flex align-items-center">
                                        <div class="month-title">
                                            <i class="fas fa-calendar-alt"></i>
                                            {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}
                                        </div>
                                    </div>
                                    <div>
                                        @if($data['excluded_from_payroll'])
                                            <span class="status-badge excluded">
                                                <i class="fas fa-ban me-1"></i>ممنوع من الصرف
                                            </span>
                                        @else
                                            <span class="status-badge {{ $data['is_active'] ? 'active' : 'inactive' }}">
                                                <i class="fas {{ $data['is_active'] ? 'fa-check-circle' : 'fa-exclamation-circle' }} me-1"></i>
                                                {{ $data['is_active'] ? 'نشط' : 'غير نشط' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- المعلومات السريعة -->
                                <div class="quick-info-grid">
                                    <div class="quick-info-item">
                                        <div class="quick-info-label">المرتب الأساسي</div>
                                        <div class="quick-info-value">{{ number_format($data['original_base_salary'], 2) }}</div>
                                        <div class="quick-info-sub">{{ $data['currency'] }}</div>
                                    </div>
                                    
                                    <div class="quick-info-item">
                                        <div class="quick-info-label">المرتب النهائي</div>
                                        <div class="quick-info-value">{{ number_format($data['net_salary'], 2) }}</div>
                                        <div class="quick-info-sub">
                                            {{ $data['currency'] }}
                                            @if($data['currency'] == 'USD' && ($exchangeRates[$month] ?? null))
                                                <br>≈ {{ number_format($data['net_salary'] * $exchangeRates[$month], 2) }} LYD
                                            @endif
                                        </div>
                                    </div>
                                    
                                  
                                    
                                    <div class="quick-info-item">
                                        <div class="quick-info-label">أيام الحضور</div>
                                        <div class="quick-info-value">{{ $data['actual_working_days'] ?? 0 }}</div>
                                    </div>
                                    
                                    <div class="quick-info-item">
                                        <div class="quick-info-label">أيام الغياب</div>
                                        <div class="quick-info-value">{{ $data['absence_days'] ?? 0 }}</div>
                                    </div>
                                </div>
                                
                                <!-- الخصومات المعفاة -->
                                @if($data['total_exempted_penalties'] > 0)
                                    <div class="exempted-card-modern">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold" style="color: #b91c1c;">
                                                <i class="fas fa-ban me-1"></i>
                                                خصومات معفاة
                                            </span>
                                            <span class="fw-bold">{{ number_format($data['total_exempted_penalties'], 2) }} {{ $data['currency'] }}</span>
                                        </div>
                                        
                                        @foreach($data['exempted_penalty_types'] as $type => $details)
                                            <div class="d-flex justify-content-between align-items-center py-1">
                                                <span>
                                                    <i class="fas fa-times-circle me-1" style="color: #dc2626; font-size: 10px;"></i>
                                                    {{ $type }}
                                                    <span class="badge bg-danger ms-2">{{ $details['count'] }}</span>
                                                </span>
                                                <span>{{ number_format($details['total'], 2) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                
                                <!-- تفاصيل الأجازات -->
                                @if(!empty($data['leave_details']))
                                    <div class="details-table-enhanced">
                                        <h6 class="px-4 pt-3 mb-0 fw-bold" style="color: #5d4037;">
                                            <i class="fas fa-umbrella-beach me-2"></i>تفاصيل الأجازات
                                        </h6>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>النوع</th>
                                                    <th>من</th>
                                                    <th>إلى</th>
                                                    <th>أيام</th>
                                                    <th>السبب</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['leave_details'] as $index => $leave)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $leave['type'] ?? '-' }}</td>
                                                        <td>{{ $leave['start_date'] ?? '-' }}</td>
                                                        <td>{{ $leave['end_date'] ?? '-' }}</td>
                                                        <td>{{ $leave['days'] ?? 0 }}</td>
                                                        <td>{{ $leave['reason'] ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4" class="text-center">الإجمالي</td>
                                                    <td>{{ collect($data['leave_details'])->sum('days') }}</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif
                                
                                <!-- تفاصيل الخصومات -->
                                @if(!empty($data['penalties_details']))
                                    <div class="details-table-enhanced">
                                        <h6 class="px-4 pt-3 mb-0 fw-bold" style="color: #c62828;">
                                            <i class="fas fa-minus-circle me-2"></i>تفاصيل الخصومات
                                            
                                        </h6>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>الاسم</th>
                                                    <th>القيمة</th>
                                                    <th>التاريخ</th>
                                                    <th>الملاحظات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['penalties_details'] as $index => $penalty)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $penalty['name'] ?? '-' }}</td>
                                                        <td>{{ number_format($penalty['amount'] ?? 0, 2) }}</td>
                                                        <td>{{ $penalty['applied_date'] ?? '-' }}</td>
                                                        <td>{{ $penalty['notes'] ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2" class="text-center">الإجمالي</td>
                                                    <td colspan="3">{{ number_format($data['total_penalties'] ?? 0, 2) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif
                                
                                <!-- تفاصيل المكافآت -->
                                @if(!empty($data['bonuses_details']))
                                    <div class="details-table-enhanced">
                                        <h6 class="px-4 pt-3 mb-0 fw-bold" style="color: #1b5e20;">
                                            <i class="fas fa-gift me-2"></i>تفاصيل المكافآت
                                        </h6>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>الوصف</th>
                                                    <th>القيمة</th>
                                                    <th>التاريخ</th>
                                                    <th>الملاحظات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['bonuses_details'] as $index => $bonus)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $bonus['notes'] ?? '-' }}</td>
                                                        <td>{{ number_format($bonus['amount'] ?? 0, 2) }}</td>
                                                        <td>{{ $bonus['applied_date'] ?? '-' }}</td>
                                                        <td>{{ $bonus['notes'] ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2" class="text-center">الإجمالي</td>
                                                    <td colspan="3">{{ number_format($data['total_bonuses'] ?? 0, 2) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif
                                
                                <!-- تفاصيل العلاوات -->
                                @if(!empty($data['allowances_details']))
                                    <div class="details-table-enhanced">
                                        <h6 class="px-4 pt-3 mb-0 fw-bold" style="color: #0d47a1;">
                                            <i class="fas fa-plus-circle me-2"></i>تفاصيل العلاوات
                                        </h6>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>النوع</th>
                                                    <th>القيمة</th>
                                                    <th>التاريخ</th>
                                                    <th>الملاحظات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['allowances_details'] as $index => $allowance)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $allowance['name'] ?? '-' }}</td>
                                                        <td>{{ number_format($allowance['amount'] ?? 0, 2) }}</td>
                                                        <td>{{ $allowance['applied_date'] ?? '-' }}</td>
                                                        <td>{{ $allowance['notes'] ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2" class="text-center">الإجمالي</td>
                                                    <td colspan="3">{{ number_format($data['total_allowances'] ?? 0, 2) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif
                                
                                <!-- تفاصيل السلف -->
                                @if(!empty($data['advances_details']))
                                    <div class="details-table-enhanced">
                                        <h6 class="px-4 pt-3 mb-0 fw-bold" style="color: #5d4037;">
                                            <i class="fas fa-hand-holding-usd me-2"></i>تفاصيل السلف
                                        </h6>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>السلفة</th>
                                                    <th>القسط</th>
                                                    <th>الأقساط</th>
                                                    <th>البدء</th>
                                                    <th>مؤجل</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['advances_details'] as $index => $advance)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ number_format($advance['amount'] ?? 0, 2) }}</td>
                                                        <td>{{ number_format($advance['deduction_per_month'] ?? 0, 2) }}</td>
                                                        <td>{{ $advance['installments_count'] ?? 0 }}</td>
                                                        <td>{{ $advance['start_date'] ?? '-' }}</td>
                                                        <td>{{ implode(', ', $advance['deferred_month_list'] ?? []) ?: 'لا' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2" class="text-center">الإجمالي</td>
                                                    <td colspan="4">{{ number_format($data['total_advances'] ?? 0, 2) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <!-- لا توجد بيانات لهذا الشهر -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                لا توجد بيانات للموظف في شهر {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

         
            
        @elseif($selectedProjectId && $selectedEmployeeId)
            <!-- لا توجد بيانات -->
            <div class="row">
                <div class="col-12">
                    <div class="card text-center p-5">
                        <div class="py-5">
                            <i class="fas fa-file-invoice fa-4x text-muted mb-4"></i>
                            <h4 class="fw-bold">لا توجد بيانات</h4>
                            <p class="text-muted mb-4">
                                لم يتم العثور على بيانات للموظف في الشهور المحددة
                            </p>
                            <a href="{{ route('employee-statement.index') }}" class="btn btn-primary px-5">
                                <i class="fas fa-search me-2"></i>بحث جديد
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function () {
        console.log('✅ الصفحة جاهزة');

        /*
        ==========================================
        1️⃣ تهيئة Select2 للموظفين فقط
        ==========================================
        */
        $('#employeeSelect').select2({
            theme: 'bootstrap-5',
            width: '100%',
            dir: 'rtl',
            placeholder: '-- اختر الموظف --',
            allowClear: true,
            language: {
                noResults: function() {
                    return "لا يوجد موظفين";
                }
            }
        });

        // تعطيل Select2 إذا كان المشروع غير محدد
        if (!$('#projectSelect').val()) {
            $('#employeeSelect').prop('disabled', true).trigger('change');
        }

        /*
        ==========================================
        2️⃣ عند تغيير المشروع
        ==========================================
        */
        $('#projectSelect').on('change', function () {
            const projectId = $(this).val();
            console.log('تم اختيار مشروع:', projectId);

            if (!projectId) {
                // تعطيل الحقول
                $('#employeeSelect').prop('disabled', true).val(null).trigger('change');
                $('#dateFromSelect, #dateToSelect').prop('disabled', true).val('');
                return;
            }

            // تفعيل الحقول
            $('#employeeSelect').prop('disabled', false);
            $('#dateFromSelect, #dateToSelect').prop('disabled', false);

            // تحميل الموظفين
            loadEmployees(projectId);
            
            // تحميل الشهور (دون تعيين قيم افتراضية لأننا نريد الحفاظ على القيم الحالية)
            loadMonths(projectId, false);
        });

        /*
        ==========================================
        3️⃣ تحميل الموظفين
        ==========================================
        */
        function loadEmployees(projectId) {
            $.ajax({
                url: '{{ route("employee-statement.get-employees") }}',
                type: 'GET',
                data: { project_id: projectId },
                dataType: 'json',
                success: function (response) {
                    const $select = $('#employeeSelect');
                    
                    // تعطيل Select2 مؤقتاً
                    $select.select2('destroy');
                    $select.empty().append('<option value="">-- اختر الموظف --</option>');
                    
                    if (response.success && response.data.length > 0) {
                        response.data.forEach(function (emp) {
                            let text = emp.name + (emp.code ? ' (' + emp.code + ')' : '');
                            $select.append('<option value="' + emp.id + '">' + text + '</option>');
                        });
                    } else {
                        $select.append('<option value="">-- لا يوجد موظفين --</option>');
                    }
                    
                    // إعادة تهيئة Select2
                    $select.select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        dir: 'rtl',
                        placeholder: '-- اختر الموظف --',
                        allowClear: true
                    });
                    
                    // الحفاظ على قيمة الموظف المحددة إذا كانت موجودة
                    @if($selectedEmployeeId)
                        $select.val('{{ $selectedEmployeeId }}').trigger('change');
                    @else
                        $select.val(null).trigger('change');
                    @endif
                },
                error: function () {
                    alert('حدث خطأ في تحميل الموظفين');
                }
            });
        }

        /*
        ==========================================
        4️⃣ تحميل الشهور مع الحفاظ على القيم الموجودة
        ==========================================
        */
        function loadMonths(projectId, shouldSetDefaults = true) {
            $.ajax({
                url: '{{ route("employee-statement.get-months") }}',
                type: 'GET',
                data: { project_id: projectId },
                dataType: 'json',
                success: function (response) {
                    const $from = $('#dateFromSelect');
                    const $to = $('#dateToSelect');
                    
                    // حفظ القيم الحالية قبل إعادة التحميل
                    const currentFromValue = $from.val();
                    const currentToValue = $to.val();
                    
                    console.log('📅 القيم الحالية قبل التحميل:', { from: currentFromValue, to: currentToValue });
                    
                    $from.empty().append('<option value="">-- اختر --</option>');
                    $to.empty().append('<option value="">-- اختر --</option>');
                    
                    if (response.success && response.data.length > 0) {
                        // ترتيب الشهور تصاعدياً (من الأقدم إلى الأحدث)
                        const sortedMonths = response.data.sort((a, b) => a.value.localeCompare(b.value));
                        
                        sortedMonths.forEach(function (month) {
                            $from.append('<option value="' + month.value + '">' + month.label + '</option>');
                            $to.append('<option value="' + month.value + '">' + month.label + '</option>');
                        });
                        
                        // محاولة استعادة القيم بالترتيب التالي:
                        // 1. القيم من الـ Controller (الأولوية القصوى)
                        // 2. القيم المحفوظة قبل التحميل
                        // 3. القيم الافتراضية (آخر 3 شهور)
                        
                        let fromValue = null;
                        let toValue = null;
                        
                        // الأولوية 1: القيم من الـ Controller
                        @if(isset($dateFrom) && $dateFrom)
                            fromValue = '{{ $dateFrom }}';
                            console.log('🎯 استخدام قيمة from من الـ Controller:', fromValue);
                        @endif
                        
                        @if(isset($dateTo) && $dateTo)
                            toValue = '{{ $dateTo }}';
                            console.log('🎯 استخدام قيمة to من الـ Controller:', toValue);
                        @endif
                        
                        // الأولوية 2: إذا لم توجد قيم من الـ Controller، استخدم القيم المحفوظة
                        if (!fromValue && currentFromValue) {
                            fromValue = currentFromValue;
                            console.log('💾 استخدام قيمة from المحفوظة:', fromValue);
                        }
                        
                        if (!toValue && currentToValue) {
                            toValue = currentToValue;
                            console.log('💾 استخدام قيمة to المحفوظة:', toValue);
                        }
                        
                        // الأولوية 3: إذا لم توجد أي قيم، استخدم آخر 3 شهور
                        if (!fromValue && !toValue && shouldSetDefaults) {
                            console.log('🔄 لا توجد قيم محددة، سيتم استخدام آخر 3 شهور');
                            const defaultValues = getDefaultMonthValues(sortedMonths);
                            if (defaultValues) {
                                fromValue = defaultValues.from;
                                toValue = defaultValues.to;
                                console.log('✅ القيم الافتراضية:', defaultValues);
                            }
                        }
                        
                        // تطبيق القيم
                        if (fromValue) {
                            $from.val(fromValue);
                        }
                        
                        if (toValue) {
                            $to.val(toValue);
                        }
                        
                        // التحقق من نجاح التطبيق
                        console.log('✅ بعد التطبيق:', { 
                            from: $from.val(), 
                            to: $to.val() 
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('❌ خطأ في تحميل الشهور:', error);
                }
            });
        }

        /**
         * الحصول على آخر 3 أشهر كقيم افتراضية
         */
        function getDefaultMonthValues(months) {
            if (months.length === 0) return null;
            
            // ترتيب الشهور تنازلياً (من الأحدث إلى الأقدم)
            const sortedDesc = [...months].sort((a, b) => b.value.localeCompare(a.value));
            
            // الحصول على أحدث 3 شهور (أو أقل إذا كان العدد أقل من 3)
            const lastMonths = sortedDesc.slice(0, Math.min(3, sortedDesc.length));
            
            if (lastMonths.length > 0) {
                // أحدث شهر = إلى
                const latestMonth = lastMonths[0].value;
                
                // أقدم شهر في الثلاثة = من
                const oldestMonth = lastMonths[lastMonths.length - 1].value;
                
                return {
                    from: oldestMonth,
                    to: latestMonth
                };
            }
            
            return null;
        }

        /*
        ==========================================
        5️⃣ تهيئة الصفحة مع الحفاظ على القيم الموجودة
        ==========================================
        */
        @if($selectedProjectId)
            console.log('🏢 يوجد مشروع محدد مسبقاً:', '{{ $selectedProjectId }}');
            
            // تفعيل الحقول
            $('#employeeSelect').prop('disabled', false);
            $('#dateFromSelect, #dateToSelect').prop('disabled', false);
            
            // تحميل الموظفين (سيحافظ على الموظف المحدد)
            loadEmployees('{{ $selectedProjectId }}');
            
            // تحميل الشهور مع الحفاظ على القيم الموجودة (نمرر false لأننا لا نريد قيماً افتراضية)
            loadMonths('{{ $selectedProjectId }}', false);
            
            // تسجيل القيم المحددة من الـ Controller للتأكد
            @if(isset($dateFrom) && $dateFrom)
                console.log('📌 قيمة from في الـ Controller:', '{{ $dateFrom }}');
            @endif
            
            @if(isset($dateTo) && $dateTo)
                console.log('📌 قيمة to في الـ Controller:', '{{ $dateTo }}');
            @endif
        @endif

        /*
        ==========================================
        6️⃣ منع فقدان القيم عند إعادة تحميل الصفحة
        ==========================================
        */
        // التأكد من تطبيق القيم بعد تحميل الصفحة بالكامل
        setTimeout(function() {
            @if(isset($dateFrom) && $dateFrom)
                $('#dateFromSelect').val('{{ $dateFrom }}');
                console.log('⏰ تأكيد قيمة from:', $('#dateFromSelect').val());
            @endif
            
            @if(isset($dateTo) && $dateTo)
                $('#dateToSelect').val('{{ $dateTo }}');
                console.log('⏰ تأكيد قيمة to:', $('#dateToSelect').val());
            @endif
        }, 500);
    });
    </script>
@endsection