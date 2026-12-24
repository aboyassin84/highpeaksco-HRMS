@extends('layouts.app')
@section('title', 'طباعة اعتماد المرتبات')
@section('content')

@php
    use Carbon\Carbon;
    
    $exchangeRate = $approval->exchange_rate ?? null;
    $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;
    $monthName = Carbon::parse($approval->month)->translatedFormat('F Y');
    $approvalDate = Carbon::parse($approval->approved_at)->format('Y-m-d H:i');
    
    $currencyBreakdown = is_array($approval->currency_breakdown) ? 
        $approval->currency_breakdown : 
        json_decode($approval->currency_breakdown, true) ?? [];
    
    $lydEmployees = $snapshots->filter(function($snapshot) {
        return !$snapshot->excluded_from_payroll && $snapshot->currency === 'LYD';
    });
    
    $usdEmployees = $snapshots->filter(function($snapshot) {
        return !$snapshot->excluded_from_payroll && $snapshot->currency === 'USD';
    });
    
    $separateMealLyd = 0;
    $legacyUsdMeal = 0;
    foreach ($usdEmployees as $snapshot) {
        $meal = \App\Support\MealAllowanceAmounts::fromRow($snapshot);
        if ($meal['separate']) {
            $separateMealLyd += $meal['lyd'];
        } else {
            $legacyUsdMeal += $meal['usd'];
        }
    }

    $lydTotals = [
        'base_salary' => $lydEmployees->sum('base_salary'),
        'net_salary' => $lydEmployees->sum('net_salary') + $separateMealLyd,
        'total_penalties' => $lydEmployees->sum('total_penalties'),
        'total_bonuses' => $lydEmployees->sum('total_bonuses'),
        'total_advances' => $lydEmployees->sum('total_advances'),
        'total_meal_allowance' => $lydEmployees->sum('meal_allowance') + $separateMealLyd,
    ];
    
    $usdTotals = [
        'base_salary' => $usdEmployees->sum('base_salary'),
        'net_salary' => $usdEmployees->sum('net_salary'),
        'total_penalties' => $usdEmployees->sum('total_penalties'),
        'total_bonuses' => $usdEmployees->sum('total_bonuses'),
        'total_advances' => $usdEmployees->sum('total_advances'),
        'total_meal_allowance' => $legacyUsdMeal,
    ];
    
    $hasLYD = $lydEmployees->count() > 0;
    $hasUSD = $usdEmployees->count() > 0;
    
    $totalInLyd = $lydTotals['net_salary'];
    if ($hasExchangeRate && $hasUSD) {
        $totalInLyd += ($usdTotals['net_salary'] * $exchangeRate);
    }
    
    $totalMealAllowanceLYD = $lydTotals['total_meal_allowance'] ?? 0;
    $totalMealAllowanceUSD = $usdTotals['total_meal_allowance'] ?? 0;
    $hasMealAllowance = ($totalMealAllowanceLYD > 0 || $totalMealAllowanceUSD > 0);
    
    $totalEmployees = $snapshots->count();
    $activeEmployees = $snapshots->filter(fn($s) => !$s->excluded_from_payroll && $s->is_active)->count();
    $inactiveEmployees = $snapshots->filter(fn($s) => !$s->excluded_from_payroll && !$s->is_active)->count();
    $excludedCount = $snapshots->filter(fn($s) => $s->excluded_from_payroll)->count();

    // ==========================================
    // 🆕 جلب الفلاتر من الجلسة
    // ==========================================
    $filters = session('approval_filters', [
        'currency_filter' => 'all',
        'department_filter' => [],
        'nationality_filter' => [],
    ]);

    $currencyFilter = $currencyFilter ?? ($filters['currency_filter'] ?? 'all');
    $departmentFilter = $departmentFilter ?? ($filters['department_filter'] ?? []);
    $nationalityFilter = $nationalityFilter ?? ($filters['nationality_filter'] ?? []);

    if (!is_array($departmentFilter)) {
        $departmentFilter = ($departmentFilter && $departmentFilter !== 'all') ? [$departmentFilter] : [];
    }

    // خيارات الفلاتر للعرض
    $currencyFilterLabels = [
        'all' => 'كل العملات',
        'LYD' => 'الدينار الليبي فقط',
        'USD' => 'الدولار الأمريكي فقط'
    ];

    $departmentFilterLabels = [
        'all' => 'كل الأقسام',
        'operational_only' => 'القوة التشغيلية و العمالة فقط',
        'except_operational' => 'كل الأقسام ما عدا التشغيلية'
    ];

    // بناء نص الفلاتر المطبقة
    $appliedFilters = [];
    if ($currencyFilter !== 'all') {
        $appliedFilters[] = $currencyFilterLabels[$currencyFilter] ?? $currencyFilter;
    }
    if (!empty($departmentFilter)) {
        $departmentLabels = array_map(function ($dept) use ($departmentFilterLabels) {
            return $departmentFilterLabels[$dept] ?? $dept;
        }, $departmentFilter);
        $appliedFilters[] = 'الأقسام: ' . implode(' - ', $departmentLabels);
    }
    if (!empty($nationalityFilter) && is_array($nationalityFilter)) {
        $appliedFilters[] = 'الجنسية: ' . implode(' - ', $nationalityFilter);
    }

    $hasAppliedFilters = count($appliedFilters) > 0;
    $appliedFiltersText = $hasAppliedFilters ? implode(' | ', $appliedFilters) : 'جميع الفلاتر (بدون تصفية)';
@endphp

<style>
    /* ============================================ */
    /* 🎨 تنسيقات متقدمة واحترافية */
    /* ============================================ */
    
    :root {
        --primary-color: #1a237e;
        --secondary-color: #0d47a1;
        --success-color: #1b5e20;
        --warning-color: #e65100;
        --danger-color: #b71c1c;
        --gold-color: #f9a825;
        --lyd-gradient: linear-gradient(135deg, #e8f5e9 0%, #a5d6a7 100%);
        --usd-gradient: linear-gradient(135deg, #e0f7fa 0%, #80deea 100%);
        --total-gradient: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
        --header-gradient: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
    }
    
    body {
        font-family: 'Noto Sans Arabic', 'Segoe UI', Tahoma, sans-serif;
        direction: rtl;
        background: #f0f2f5;
        color: #212121;
        line-height: 1.6;
        margin: 0;
        padding: 20px;
    }
    
    /* ============================================ */
    /* 📦 بطاقات التقرير */
    /* ============================================ */
    .report-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 25px;
        margin-bottom: 20px;
        border-right: 5px solid var(--primary-color);
    }
    
    .report-card .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e8eaf6;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .report-card .card-title i {
        font-size: 1.3rem;
        color: var(--gold-color);
    }
    
    /* ============================================ */
    /* 🏷️ تنسيقات العملات */
    /* ============================================ */
    .currency-section {
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
    }
    
    .currency-section.lyd {
        background: var(--lyd-gradient);
        border: 2px solid #66bb6a;
    }
    
    .currency-section.usd {
        background: var(--usd-gradient);
        border: 2px solid #4dd0e1;
    }
    
    .currency-section .section-header {
        font-size: 1.2rem;
        font-weight: 800;
        text-align: center;
        margin-bottom: 15px;
        color: var(--primary-color);
    }
    
    .currency-section .section-header i {
        margin-left: 8px;
    }
    
    /* ============================================ */
    /* 📊 تنسيق الجداول */
    /* ============================================ */
    .table-custom {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .table-custom thead th {
        background: var(--header-gradient);
        color: white;
        font-weight: 700;
        padding: 10px 12px;
        text-align: center;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .table-custom tbody td {
        padding: 8px 12px;
        text-align: center;
        border-bottom: 1px solid #e8eaf6;
        vertical-align: middle;
    }
    
    .table-custom tbody tr:nth-child(even) {
        background: #f8f9fa;
    }
    
    .table-custom .total-row {
        background: linear-gradient(135deg, #fff3e0, #ffe0b2) !important;
        font-weight: 800;
        font-size: 1.05rem;
    }
    
    .table-custom .total-row td {
        border-top: 2px solid #ff9800;
        border-bottom: 2px solid #ff9800;
        color: var(--warning-color);
    }
    
    /* ============================================ */
    /* 🏷️ الشارات والعلامات */
    /* ============================================ */
    .badge-custom {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-align: center;
    }
    
    .badge-custom.bg-success { background: #4caf50; color: white; }
    .badge-custom.bg-danger { background: #f44336; color: white; }
    .badge-custom.bg-warning { background: #ff9800; color: white; }
    .badge-custom.bg-info { background: #00bcd4; color: white; }
    .badge-custom.bg-secondary { background: #9e9e9e; color: white; }
    .badge-custom.bg-primary { background: #3f51b5; color: white; }
    .badge-custom.bg-gold { background: #f9a825; color: #1a237e; }
    
    .currency-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 700;
    }
    
    .currency-badge.lyd { background: #43a047; color: white; }
    .currency-badge.usd { background: #00897b; color: white; }
    
    /* ============================================ */
    /* 📋 معلومات الاعتماد */
    /* ============================================ */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
        padding: 5px 0;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
        padding: 8px 12px;
        background: #f8f9fa;
        border-radius: 8px;
        border-right: 3px solid var(--primary-color);
    }
    
    .info-item .label {
        font-size: 0.7rem;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-item .value {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-top: 2px;
    }
    
    /* ============================================ */
    /* 📈 الإجمالي الكلي */
    /* ============================================ */
    .grand-total {
        background: var(--total-gradient);
        border: 3px solid #ff9800;
        border-radius: 12px;
        padding: 25px 30px;
        text-align: center;
        margin: 20px 0;
    }
    
    .grand-total .total-label {
        font-size: 1.1rem;
        font-weight: 600;
        color: #5d4037;
    }
    
    .grand-total .total-amount {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--warning-color);
        margin: 5px 0;
        letter-spacing: 1px;
    }
    
    .grand-total .total-details {
        font-size: 0.85rem;
        color: #795548;
        margin-top: 8px;
    }
    
    /* ============================================ */
    /* 📄 رأس التقرير */
    /* ============================================ */
    .report-header {
        text-align: center;
        padding: 20px 0 25px 0;
        border-bottom: 3px solid var(--primary-color);
        margin-bottom: 25px;
        background: linear-gradient(135deg, #f5f5f5, #e8eaf6);
        border-radius: 12px 12px 0 0;
    }
    
    .report-header .logo {
        max-height: 65px;
        margin-bottom: 10px;
    }
    
    .report-header h1 {
        font-size: 1.8rem;
        font-weight: 900;
        color: var(--primary-color);
        margin: 5px 0;
    }
    
    .report-header h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--secondary-color);
        margin: 5px 0;
    }
    
    .report-header .meta {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 10px;
        font-size: 0.9rem;
        color: #555;
    }
    
    .report-header .meta span {
        background: white;
        padding: 4px 15px;
        border-radius: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    
    .report-header .meta strong {
        color: var(--primary-color);
    }

    /* ============================================ */
    /* 🆕 تنسيق الفلاتر المطبقة */
    /* ============================================ */
    .filters-badge {
        display: inline-block;
        margin-top: 12px;
        padding: 8px 25px;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border-radius: 8px;
        border: 2px solid #1976d2;
        text-align: center;
    }
    
    .filters-badge .label {
        font-weight: 700;
        color: #0d47a1;
        font-size: 0.9rem;
    }
    
    .filters-badge .value {
        font-weight: 600;
        color: #1a237e;
        font-size: 0.9rem;
    }
    
    .filters-badge.no-filter {
        background: #f5f5f5;
        border-color: #9e9e9e;
    }
    
    .filters-badge.no-filter .label {
        color: #616161;
    }
    
    .filters-badge.no-filter .value {
        color: #616161;
    }
    
    /* ============================================ */
    /* 📱 تذييل التقرير */
    /* ============================================ */
    .report-footer {
        margin-top: 35px;
        padding-top: 20px;
        border-top: 2px solid #e8eaf6;
        text-align: center;
        font-size: 0.8rem;
        color: #999;
    }
    
    .report-footer .badge-status {
        display: inline-block;
        background: #4caf50;
        color: white;
        padding: 4px 20px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.85rem;
    }
    
    /* ============================================ */
    /* 🖨️ تنسيقات الطباعة */
    /* ============================================ */
    @media print {
        body {
            background: white !important;
            margin: 8mm !important;
            padding: 0 !important;
            font-size: 9pt !important;
            line-height: 1.4 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .no-print { display: none !important; }
        .print-section { display: block !important; }
        
        .report-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            margin-bottom: 12px !important;
            padding: 15px !important;
            border-right: 4px solid #1a237e !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .report-header {
            background: #f5f5f5 !important;
            border-bottom: 2px solid #1a237e !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .table-custom thead th {
            background: #1a237e !important;
            color: white !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .table-custom tbody tr:nth-child(even) {
            background: #f8f9fa !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .table-custom .total-row {
            background: #fff3e0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .grand-total {
            border: 2px solid #ff9800 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .currency-section.lyd {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .currency-section.usd {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .badge-custom,
        .currency-badge {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .report-footer .badge-status {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .info-item {
            background: #f8f9fa !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .filters-badge {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .avoid-break {
            page-break-inside: avoid;
        }
        
        .page-break {
            page-break-after: always;
        }
    }
</style>

<!-- ============================================ -->
<!-- 🖥️ العرض على الشاشة -->
<!-- ============================================ -->
<div class="container-fluid py-4">

    <!-- أزرار التحكم -->
    <div class="row no-print mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('payroll.approval.show', $approval) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right me-2"></i>عودة إلى التفاصيل
                </a>
                <button onclick="printApprovalReport()" class="btn btn-success btn-lg">
                    <i class="fas fa-print me-2"></i>طباعة التقرير
                </button>
            </div>
            <div class="text-center mt-2">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    انقر على زر الطباعة أو استخدم Ctrl+P
                </small>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- 📄 قسم الطباعة -->
    <!-- ============================================ -->
    <div id="print-approval-section" class="print-section">

        <!-- ========================================== -->
        <!-- 🏢 رأس التقرير -->
        <!-- ========================================== -->
        <div class="report-header avoid-break">
            <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="logo" loading="lazy">
            <h1>{{ config('app.company_name', 'الشركة') }}</h1>
            <h3>📄 اعتماد المرتبات الشهرية - التقرير النهائي</h3>
            <div class="meta">
                <span><strong>الشهر:</strong> {{ $monthName }}</span>
                <span><strong>المشروع:</strong> {{ $project->name }}</span>
                <span><strong>تاريخ الاعتماد:</strong> {{ $approvalDate }}</span>
                <span><strong>المعتمد:</strong> {{ $approvedBy->name }}</span>
            </div>
            
            <!-- ========================================== -->
            <!-- 🆕 الفلاتر المطبقة -->
            <!-- ========================================== -->
            <div class="filters-badge {{ $hasAppliedFilters ? '' : 'no-filter' }}">
                <span class="label">
                    <i class="fas fa-filter me-2"></i> الفلاتر المطبقة:
                </span>
                <span class="value">
                    {{ $appliedFiltersText }}
                </span>
            </div>

            @if($hasExchangeRate)
            <div class="meta" style="margin-top: 10px;">
                <span style="background: #e8f5e9; color: #1b5e20;">
                    <i class="fas fa-exchange-alt me-1"></i>
                    سعر الصرف: <strong>{{ number_format($exchangeRate, 2) }} LYD/USD</strong>
                </span>
            </div>
            @else
            <div class="meta" style="margin-top: 10px;">
                <span style="background: #fff3e0; color: #e65100;">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    ⚠️ لا يوجد سعر صرف محدد
                </span>
            </div>
            @endif
        </div>

        <!-- ========================================== -->
        <!-- 📊 معلومات الاعتماد والإحصائيات -->
        <!-- ========================================== -->
        <div class="report-card avoid-break">
            <div class="card-title">
                <i class="fas fa-info-circle"></i>
                معلومات الاعتماد
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <span class="label">رقم الاعتماد</span>
                    <span class="value">#{{ $approval->id }}</span>
                </div>
                <div class="info-item">
                    <span class="label">المشروع</span>
                    <span class="value">{{ $project->name }}</span>
                </div>
                <div class="info-item">
                    <span class="label">الشهر</span>
                    <span class="value">{{ $monthName }}</span>
                </div>
                <div class="info-item">
                    <span class="label">تاريخ الاعتماد</span>
                    <span class="value">{{ $approvalDate }}</span>
                </div>
                <div class="info-item">
                    <span class="label">تم الاعتماد بواسطة</span>
                    <span class="value">{{ $approvedBy->name }}</span>
                </div>
                <div class="info-item">
                    <span class="label">عدد الموظفين</span>
                    <span class="value">{{ $totalEmployees }}</span>
                </div>
                <div class="info-item" style="border-right-color: #4caf50;">
                    <span class="label">✅ نشطين</span>
                    <span class="value" style="color: #1b5e20;">{{ $activeEmployees }}</span>
                </div>
                <div class="info-item" style="border-right-color: #ff9800;">
                    <span class="label">⚠️ غير نشطين</span>
                    <span class="value" style="color: #e65100;">{{ $inactiveEmployees }}</span>
                </div>
                <div class="info-item" style="border-right-color: #f44336;">
                    <span class="label">🚫 ممنوعين من الصرف</span>
                    <span class="value" style="color: #b71c1c;">{{ $excludedCount }}</span>
                </div>
                <div class="info-item" style="border-right-color: #3f51b5;">
                    <span class="label">💰 موظفين بـ LYD</span>
                    <span class="value" style="color: #283593;">{{ $currencyBreakdown['LYD_count'] ?? 0 }}</span>
                </div>
                <div class="info-item" style="border-right-color: #00897b;">
                    <span class="label">💵 موظفين بـ USD</span>
                    <span class="value" style="color: #00695c;">{{ $currencyBreakdown['USD_count'] ?? 0 }}</span>
                </div>
                @if($approval->notes)
                <div class="info-item" style="grid-column: 1 / -1; border-right-color: #9e9e9e;">
                    <span class="label">📝 ملاحظات</span>
                    <span class="value" style="font-weight: 400; color: #555; font-size: 0.95rem;">{{ $approval->notes }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 💰 الإجماليات بالعملات -->
        <!-- ========================================== -->
        @if($hasLYD || $hasUSD)
        <div class="row g-3 mb-3 avoid-break">
            @if($hasLYD)
            <div class="col-md-6">
                <div class="currency-section lyd">
                    <div class="section-header">
                        <i class="fas fa-money-bill-wave"></i>
                        إجماليات بالدينار الليبي (LYD)
                    </div>
                    <table class="table-custom">
                        <tbody>
                            <tr><td style="font-weight: 600;">المرتبات الأساسية</td><td style="font-weight: 700; color: #1b5e20;">{{ number_format($lydTotals['base_salary'], 2) }} LYD</td></tr>
                            <tr><td style="font-weight: 600;">المكافآت</td><td>{{ number_format($lydTotals['total_bonuses'], 2) }} LYD</td></tr>
                            <tr><td style="font-weight: 600; color: #c62828;">الخصومات</td><td style="color: #c62828;">{{ number_format($lydTotals['total_penalties'], 2) }} LYD</td></tr>
                            <tr><td style="font-weight: 600;">خصم السلف</td><td>{{ number_format($lydTotals['total_advances'], 2) }} LYD</td></tr>
                            @if($lydTotals['total_meal_allowance'] > 0)
                            <tr><td style="font-weight: 600; color: #2e7d32;">🥘 بدل الإعاشة</td><td style="color: #2e7d32;">{{ number_format($lydTotals['total_meal_allowance'], 2) }} LYD</td></tr>
                            @endif
                            <tr class="total-row"><td>الصافي بالدينار</td><td>{{ number_format($lydTotals['net_salary'], 2) }} LYD</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            @if($hasUSD)
            <div class="col-md-6">
                <div class="currency-section usd">
                    <div class="section-header">
                        <i class="fas fa-dollar-sign"></i>
                        إجماليات بالدولار الأمريكي (USD)
                    </div>
                    <table class="table-custom">
                        <tbody>
                            <tr><td style="font-weight: 600;">المرتبات الأساسية</td>
                                <td style="font-weight: 700; color: #00695c;">
                                    {{ number_format($usdTotals['base_salary'], 2) }} USD
                                    @if($hasExchangeRate)<br><small style="color:#5d4037;">({{ number_format($usdTotals['base_salary'] * $exchangeRate, 2) }} LYD)</small>@endif
                                </td>
                            </tr>
                            <tr><td style="font-weight: 600;">المكافآت</td>
                                <td>
                                    {{ number_format($usdTotals['total_bonuses'], 2) }} USD
                                    @if($hasExchangeRate)<br><small style="color:#5d4037;">({{ number_format($usdTotals['total_bonuses'] * $exchangeRate, 2) }} LYD)</small>@endif
                                </td>
                            </tr>
                            <tr><td style="font-weight: 600; color: #c62828;">الخصومات</td>
                                <td style="color: #c62828;">
                                    {{ number_format($usdTotals['total_penalties'], 2) }} USD
                                    @if($hasExchangeRate)<br><small style="color:#5d4037;">({{ number_format($usdTotals['total_penalties'] * $exchangeRate, 2) }} LYD)</small>@endif
                                </td>
                            </tr>
                            <tr><td style="font-weight: 600;">خصم السلف</td>
                                <td>
                                    {{ number_format($usdTotals['total_advances'], 2) }} USD
                                    @if($hasExchangeRate)<br><small style="color:#5d4037;">({{ number_format($usdTotals['total_advances'] * $exchangeRate, 2) }} LYD)</small>@endif
                                </td>
                            </tr>
                            @if($usdTotals['total_meal_allowance'] > 0)
                            <tr><td style="font-weight: 600; color: #2e7d32;">🥘 بدل الإعاشة</td>
                                <td style="color: #2e7d32;">
                                    {{ number_format($usdTotals['total_meal_allowance'], 2) }} USD
                                    @if($hasExchangeRate)<br><small style="color:#5d4037;">({{ number_format($usdTotals['total_meal_allowance'] * $exchangeRate, 2) }} LYD)</small>@endif
                                </td>
                            </tr>
                            @endif
                            <tr class="total-row"><td>الصافي بالدولار</td>
                                <td>
                                    {{ number_format($usdTotals['net_salary'], 2) }} USD
                                    @if($hasExchangeRate)<br><small style="color:#5d4037;">({{ number_format($usdTotals['net_salary'] * $exchangeRate, 2) }} LYD)</small>@endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
        @endif

        <!-- ========================================== -->
        <!-- 🏆 الإجمالي الكلي -->
        <!-- ========================================== -->
        @if($hasUSD && $hasExchangeRate)
        <div class="grand-total avoid-break">
            <div class="total-label">
                <i class="fas fa-crown me-2"></i>
                الإجمالي الكلي بالدينار الليبي
            </div>
            <div class="total-amount">
                {{ number_format($totalInLyd, 2) }} LYD
            </div>
            <div class="total-details">
                <i class="fas fa-calculator me-1"></i>
                {{ number_format($lydTotals['net_salary'], 2) }} LYD + 
                {{ number_format($usdTotals['net_salary'] * $exchangeRate, 2) }} LYD (محول)
                <br>
                <span class="badge-custom bg-gold">
                    <i class="fas fa-exchange-alt me-1"></i>
                    سعر الصرف: {{ number_format($exchangeRate, 2) }} LYD/USD
                </span>
            </div>
        </div>
        @elseif($hasUSD && !$hasExchangeRate)
        <div class="grand-total" style="background: linear-gradient(135deg, #fff3e0, #ffe0b2); border-color: #e65100;">
            <div class="total-label">
                <i class="fas fa-exclamation-triangle me-2" style="color: #e65100;"></i>
                الإجمالي الكلي (بدون تحويل)
            </div>
            <div class="total-amount" style="font-size: 1.6rem; display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap;">
    <span dir="ltr" style="display: inline-block; white-space: nowrap;">
        {{ number_format($lydTotals['net_salary'], 2) }} LYD
    </span>
    <span style="font-size: 1.2rem; color: #795548;">+</span>
    <span dir="ltr" style="display: inline-block; white-space: nowrap;">
        {{ number_format($usdTotals['net_salary'], 2) }} USD
    </span>
</div>
            <div class="total-details">
                <span class="badge-custom bg-warning">
                    <i class="fas fa-info-circle me-1"></i>
                    ⚠️ لا يوجد سعر صرف للتحويل
                </span>
            </div>
        </div>
        @else
        <div class="grand-total avoid-break">
            <div class="total-label">
                <i class="fas fa-crown me-2"></i>
                الإجمالي الكلي بالدينار الليبي
            </div>
            <div class="total-amount">
                {{ number_format($totalInLyd, 2) }} LYD
            </div>
            <div class="total-details">
                <span class="badge-custom bg-success">
                    <i class="fas fa-check-circle me-1"></i>
                    جميع الموظفين بالدينار الليبي
                </span>
            </div>
        </div>
        @endif

        <!-- ========================================== -->
        <!-- 👥 قائمة الموظفين -->
        <!-- ========================================== -->
        <div class="report-card avoid-break">
            <div class="card-title">
                <i class="fas fa-users"></i>
                قائمة الموظفين المعتمدين
                <span class="badge-custom bg-primary ms-2">{{ $snapshots->count() }}</span>
            </div>

            @if($snapshots->count() > 0)
            <div class="table-responsive">
                <table class="table-custom" id="printableTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الموظف</th>
                            <th>القسم</th>
                            <th>العملة</th>
                            <th>الحالة</th>
                            <th>أيام الحضور</th>
                            <th>الراتب الأساسي</th>
                            <th>الخصومات</th>
                            <th>المكافآت</th>
                            @if($hasMealAllowance)
                            <th>🥘 بدل الإعاشة</th>
                            @endif
                            <th>المرتب النهائي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($snapshots as $index => $snapshot)
                        @php
                            $isExcluded = $snapshot->excluded_from_payroll;
                            $isActive = $snapshot->is_active;
                            $currency = $snapshot->currency;
                            $mealRow = \App\Support\MealAllowanceAmounts::fromRow($snapshot);
                            $mealAllowance = $mealRow['separate'] ? $mealRow['lyd'] : ($snapshot->meal_allowance ?? 0);
                            $mealCurrencyLabel = ($mealRow['separate'] || $currency !== 'USD') ? 'LYD' : $currency;
                            $displayBaseSalary = (float) ($snapshot->original_base_salary > 0
                                ? $snapshot->original_base_salary
                                : $snapshot->base_salary);
                            
                            if ($currency === 'USD' && $hasExchangeRate && !$isExcluded) {
                                $netInLYD = $snapshot->net_salary_in_lyd > 0 ? 
                                    $snapshot->net_salary_in_lyd : 
                                    $snapshot->net_salary * $exchangeRate;
                            } else {
                                $netInLYD = 0;
                            }
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="text-align: right; font-weight: 600;">
                                {{ $snapshot->employee_name }}
                            </td>
                            <td style="font-size: 0.8rem;">{{ $snapshot->department_name ?? '---' }}</td>
                            <td>
                                <span class="currency-badge {{ $currency === 'USD' ? 'usd' : 'lyd' }}">
                                    {{ $currency }}
                                </span>
                            </td>
                            <td>
                                @if($isExcluded)
                                    <span class="badge-custom bg-danger">🚫 ممنوع</span>
                                @elseif($isActive)
                                    <span class="badge-custom bg-success">✅ نشط</span>
                                @else
                                    <span class="badge-custom bg-warning">⚠️ غير نشط</span>
                                @endif
                            </td>
                            <td>
                                <div><strong>حضور:</strong> {{ $snapshot->attendance_days ?? '-' }}</div>
                                @if($snapshot->absence_days > 0)
                                    <div style="color: #c62828;"><strong>غياب:</strong> {{ $snapshot->absence_days }}</div>
                                @endif
                            </td>
                            <td style="font-weight: 600; color: #1b5e20;">
                                {{ number_format($displayBaseSalary, 2) }} {{ $currency }}
                                @if($currency === 'USD' && $hasExchangeRate)
                                    <br><small style="color:#5d4037;">({{ number_format($displayBaseSalary * $exchangeRate, 2) }} LYD)</small>
                                @endif
                            </td>
                            <td style="color: #c62828;">
                                {{ number_format($snapshot->total_penalties, 2) }} {{ $currency }}
                                @if($currency === 'USD' && $hasExchangeRate)
                                    <br><small style="color:#5d4037;">({{ number_format($snapshot->total_penalties * $exchangeRate, 2) }} LYD)</small>
                                @endif
                            </td>
                            <td>
                                {{ number_format($snapshot->total_bonuses, 2) }} {{ $currency }}
                                @if($currency === 'USD' && $hasExchangeRate)
                                    <br><small style="color:#5d4037;">({{ number_format($snapshot->total_bonuses * $exchangeRate, 2) }} LYD)</small>
                                @endif
                            </td>
                            @if($hasMealAllowance)
                            <td>
                                @if(!$isExcluded && $mealAllowance > 0)
                                    <span style="color: #2e7d32;">
                                        {{ number_format($mealAllowance, 2) }} {{ $mealCurrencyLabel }}
                                    </span>
                                    @if($currency === 'USD' && !$mealRow['separate'] && $hasExchangeRate)
                                        <br><small style="color:#5d4037;">({{ number_format($mealAllowance * $exchangeRate, 2) }} LYD)</small>
                                    @endif
                                @else
                                    <span style="color: #bbb;">—</span>
                                @endif
                            </td>
                            @endif
                            <td style="font-weight: 700; font-size: 1.05rem;">
                                @if($isExcluded)
                                    <span style="text-decoration: line-through; color: #999;">
                                        {{ number_format($snapshot->net_salary, 2) }} {{ $currency }}
                                    </span>
                                    <br>
                                    <span style="color: #c62828; font-size: 0.8rem;">⛔ غير مستحق</span>
                                @else
                                    <span style="color: #1a237e;">
                                        {{ number_format($snapshot->net_salary, 2) }} {{ $currency }}
                                    </span>
                                    @if($currency === 'USD' && $hasExchangeRate)
                                        <br>
                                        <span style="color: #5d4037; font-size: 0.85rem;">
                                            ({{ number_format($netInLYD, 2) }} LYD)
                                        </span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    لا توجد بيانات للموظفين
                </div>
            </div>
            @endif
        </div>

        <!-- ========================================== -->
        <!-- 📌 تذييل التقرير -->
        <!-- ========================================== -->
        <div class="report-footer avoid-break">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div style="text-align: right;">
                    <div><strong>تاريخ الطباعة:</strong> {{ now()->format('Y-m-d H:i') }}</div>
                    <div><strong>رقم الاعتماد:</strong> #{{ $approval->id }}</div>
                    <div><strong>النظام:</strong> {{ config('app.name', 'نظام الرواتب') }}</div>
                </div>
                <div style="text-align: center;">
                    <span class="badge-status">
                        <i class="fas fa-check-circle me-1"></i>
                        معتمد رسمياً
                    </span>
                    <div style="margin-top: 5px; font-size: 0.7rem; color: #999;">
                        ⚠️ هذا التقرير نهائي ولا يجوز تعديله بعد الاعتماد
                    </div>
                </div>
                <div style="text-align: left;">
                    <div><strong>تم الاعتماد بواسطة:</strong> {{ $approvedBy->name }}</div>
                    <div><strong>تاريخ الاعتماد:</strong> {{ $approvalDate }}</div>
                </div>
            </div>
        </div>

    </div>
    <!-- ============================================ -->
    <!-- نهاية قسم الطباعة -->
    <!-- ============================================ -->

</div>

<!-- ============================================ -->
<!-- 🖨️ سكربت الطباعة -->
<!-- ============================================ -->
<script>
function printApprovalReport() {
    // الحصول على محتوى الطباعة
    const printSection = document.getElementById('print-approval-section');
    const printContent = printSection.innerHTML;
    
    // الحصول على جميع التنسيقات من الصفحة الحالية
    const styles = document.querySelectorAll('style');
    let stylesHTML = '';
    styles.forEach(function(style) {
        stylesHTML += style.innerHTML;
    });
    
    // فتح نافذة جديدة
    const printWindow = window.open('', '_blank', 'width=1100,height=800,scrollbars=yes');
    if (!printWindow) {
        alert('الرجاء السماح للنوافذ المنبثقة لتتمكن من الطباعة');
        return;
    }
    
    // كتابة المحتوى في النافذة مع التنسيقات المضمنة
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>اعتماد المرتبات - {{ $monthName }}</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <style>
                /* ===== جميع التنسيقات من الصفحة الأصلية ===== */
                ${stylesHTML}
                
                /* ===== تنسيقات إضافية خاصة بالطباعة ===== */
                body {
                    background: white !important;
                    margin: 10mm 8mm !important;
                    padding: 0 !important;
                    font-size: 9pt !important;
                    line-height: 1.4 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .no-print {
                    display: none !important;
                }
                
                .print-section {
                    display: block !important;
                }
                
                /* ضمان ظهور جميع العناصر في الطباعة */
                .report-card {
                    box-shadow: none !important;
                    border: 1px solid #ddd !important;
                    margin-bottom: 12px !important;
                    padding: 15px !important;
                    border-right: 4px solid #1a237e !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .report-header {
                    background: #f5f5f5 !important;
                    border-bottom: 2px solid #1a237e !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .table-custom thead th {
                    background: #1a237e !important;
                    color: white !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .table-custom tbody tr:nth-child(even) {
                    background: #f8f9fa !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .table-custom .total-row {
                    background: #fff3e0 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .grand-total {
                    border: 2px solid #ff9800 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .currency-section.lyd {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .currency-section.usd {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .badge-custom,
                .currency-badge {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .report-footer .badge-status {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .info-item {
                    background: #f8f9fa !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .filters-badge {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .avoid-break {
                    page-break-inside: avoid;
                }
                
                @page {
                    size: A4 landscape;
                    margin: 8mm 6mm;
                }
                
                /* تحسين حجم الخط للطباعة */
                .table-custom {
                    font-size: 8.5pt !important;
                }
                
                .table-custom thead th {
                    font-size: 8pt !important;
                    padding: 6px 8px !important;
                }
                
                .table-custom tbody td {
                    padding: 5px 8px !important;
                    font-size: 8pt !important;
                }
                
                .report-header h1 {
                    font-size: 1.5rem !important;
                }
                
                .report-header h3 {
                    font-size: 1rem !important;
                }
                
                .report-header .meta {
                    font-size: 0.8rem !important;
                }
                
                .grand-total .total-amount {
                    font-size: 1.8rem !important;
                }
                
                .info-item .value {
                    font-size: 0.85rem !important;
                }
                
                .badge-custom {
                    font-size: 0.7rem !important;
                    padding: 2px 10px !important;
                }
                
                .report-footer {
                    font-size: 0.7rem !important;
                }
            </style>
        </head>
        <body>
            ${printContent}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    
    // الانتظار حتى تحميل المحتوى ثم الطباعة
    printWindow.onload = function() {
        setTimeout(function() {
            printWindow.focus();
            printWindow.print();
        }, 800);
    };
}

// دعم اختصار Ctrl+P
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        const isPrintPage = window.location.href.includes('/print');
        if (!isPrintPage) {
            e.preventDefault();
            printApprovalReport();
        }
    }
});
</script>

@endsection