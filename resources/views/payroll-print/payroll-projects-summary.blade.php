@php
    use Carbon\Carbon;
    
    // تعريف المتغيرات الأساسية
    $activeProjectCount = count($projectTotals);
    $totalEmployees = array_sum(array_column($projectTotals, 'employee_count'));
    
    // حساب الإجماليات الواضحة - هذه صحيحة
    $totalLYDAllProjects = $totalUnconvertedLYD;
    $totalUSDConvertedLYD = $totalConvertedLYD;
    $totalUSDAsIs = $totalUnconvertedUSD;
    $finalTotal = $totalLYDAllProjects + $totalUSDConvertedLYD;
    
    // حساب إجمالي بدل الإعاشة
    $totalMealAllowanceLYD = 0;
    foreach ($projectTotals as $project) {
        $totalMealAllowanceLYD += $project['meal_allowance_lyd'] ?? 0;
    }
    
    // المرتبات فقط (بدون بدل الإعاشة)
    $totalSalaryOnly = $finalTotal - $totalMealAllowanceLYD;

    // الإجمالي الكلي لكل عملة على حدة (شامل بدل الإعاشة)
    $totalMealAllowanceUSD = array_sum(array_column($projectTotals, 'meal_allowance_usd'));
    $separateMealLyd = array_sum(array_column($projectTotals, 'meal_allowance_usd_in_lyd'));
    $grandNetLYD = $totalUnconvertedLYD + $separateMealLyd;
    $finalTotal = $grandNetLYD + $totalUSDConvertedLYD;
    $grandNetUSD = $totalConvertedUSD + $totalUnconvertedUSD;

    // ⭐⭐⭐ إضافة: جلب الأقسام المختارة من الجلسة (لضمان ظهورها)
    $sessionSettings = session('payroll_settings', []);
    $selectedDepartmentIds = $selectedDepartmentIds ?? ($sessionSettings['department_ids'] ?? []);
    $selectedDepartmentIds = is_array($selectedDepartmentIds) ? $selectedDepartmentIds : [];

    $filteredDepartmentNames = [];
    if (!empty($selectedDepartmentIds)) {
        $filteredDepartmentNames = \App\Models\Department::whereIn('id', $selectedDepartmentIds)
            ->pluck('name')
            ->toArray();
    }
    $filteredDepartmentLabel = !empty($filteredDepartmentNames)
        ? implode(' - ', $filteredDepartmentNames)
        : 'جميع الأقسام';
@endphp

@extends('layouts.app')
@section('title', 'إجماليات مرتبات المشاريع')
@section('content')
<style>
    body { 
        font-family: 'Noto Sans Arabic', Tahoma, sans-serif; 
        direction: rtl; 
        background-color: #f8f9fa; 
    }
    
    .info-box { 
        padding: 15px; 
        font-weight: bold; 
        border-radius: 8px; 
        display: inline-block;
        margin: 4px;
        text-align: center;
        font-size: 0.95rem;
        width: 100%;
    }
    
    .usd-box {
        background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%);
        border: 1px solid #80deea;
        color: #006064;
    }

    .lyd-box {
        background: linear-gradient(135deg, #f1f8e9 0%, #dcedc8 100%);
        border: 1px solid #aed581;
        color: #33691e;
    }

    .warning-box {
        background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
        border: 2px solid #ff9800;
        color: #e65100;
        font-weight: bold;
        font-size: 1.1rem;
        padding: 15px;
        border-radius: 8px;
        margin: 10px 0;
        text-align: center;
    }
    
    .card-shadow { 
        box-shadow: 0 4px 12px rgba(0,0,0,0.12); 
        border-radius: 12px;
        overflow: hidden;
    }
    
    @media print {
        .no-print { 
            display: none !important; 
        }
        
        .print-section { 
            display: block !important; 
        }
        
        .company-logo { 
            max-height: 60px; 
            margin-bottom: 8px; 
        }
        
        .report-header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        
        body {
            font-size: 11pt;
            margin: 10mm;
            padding: 0;
            background: white;
            line-height: 1.4;
        }
        
        .page-break {
            page-break-after: always;
        }
    }
    
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border: 1px solid #e0e0e0;
    }

    /* تصميم المشاريع */
    .projects-grid {
        margin-bottom: 12px;
    }
    
    .project-card {
        border: 1px solid #aaa;
        border-radius: 5px;
        padding: 6px;
        page-break-inside: avoid;
        background: #fff;
        margin-bottom: 8px;
    }
    
    .project-card .card-header {
        background: #2980b9;
        color: #fff;
        padding: 4px;
        border-radius: 4px 4px 0 0;
        text-align: center;
        font-size: 10pt;
        font-weight: bold;
    }
    
    .project-card .card-body {
        padding: 6px;
        font-size: 8pt;
    }
    
    /* عرض العملات جنباً إلى جنب */
    .currencies-row {
        display: flex;
        gap: 8px;
        margin: 6px 0;
    }
    
    .currency-column {
        flex: 1;
        padding: 4px;
        border-radius: 3px;
        border-left: 3px solid;
    }
    
    .lyd-column {
        background: rgba(232, 245, 233, 0.5);
        border-left-color: #4caf50;
    }
    
    .usd-column {
        background: rgba(227, 242, 253, 0.5);
        border-left-color: #2196f3;
    }
    
    .column-title {
        font-weight: bold;
        font-size: 9pt;
        margin-bottom: 3px;
        text-align: center;
        padding: 2px;
        border-radius: 2px;
        color: white;
    }
    
    .lyd-title {
        background: #4caf50;
    }
    
    .usd-title {
        background: #2196f3;
    }
    
    .item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 3px;
    }
    
    .item-label {
        font-weight: 600;
        color: #333;
        font-size: 8.5pt;
    }
    
    .item-value {
        color: #c0392b;
        font-weight: bold;
        font-size: 9pt;
        text-align: left;
    }
    
    /* ⭐⭐ لون أخضر للقيم الموجبة */
    .item-value-positive {
        color: #27ae60 !important;
        font-weight: bold;
        font-size: 9pt;
        text-align: left;
    }
    
    .project-total {
        margin-top: 6px;
        padding: 4px;
        background: #f0f0f0;
        border: 1px solid #bbb;
        border-radius: 4px;
        text-align: center;
    }
    
    .project-total-correct {
        background: #d4edda;
        border-color: #28a745;
        color: #155724;
    }
    
    /* الإجماليات النهائية */
    .final-totals-container {
        margin-top: 20px;
        padding: 15px;
        background: linear-gradient(135deg, #f5f5f5 0%, #eeeeee 100%);
        border: 2px solid #546e7a;
        border-radius: 8px;
    }
    
    .final-totals-header {
        text-align: center;
        font-weight: bold;
        font-size: 12pt;
        color: #37474f;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid #546e7a;
    }
    
    .final-totals-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 10px;
        margin-bottom: 15px;
    }
    
    .final-total-card {
        padding: 10px;
        border-radius: 5px;
        text-align: center;
        font-size: 9pt;
        border: 1px solid;
    }
    
    .final-lyd-card {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-color: #4caf50;
    }
    
    .final-converted-card {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-color: #2196f3;
    }
    
    .final-unconverted-card {
        background: linear-gradient(135deg, #fff3e0 0%, #ffecb3 100%);
        border-color: #ff9800;
    }
    
    .final-card-title {
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .final-card-amount {
        font-size: 11pt;
        font-weight: bold;
        margin: 5px 0;
    }
    
    .final-total-summary {
        padding: 10px;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        border-radius: 5px;
        text-align: center;
        color: white;
        font-size: 10pt;
    }
    
    .grand-currency-grid {
        display: flex;
        gap: 10px;
        margin-top: 8px;
    }

    .grand-currency-box {
        flex: 1;
        padding: 12px 10px;
        border-radius: 6px;
        text-align: center;
        color: #fff;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        border-top: 4px solid #4caf50;
    }

    .grand-currency-box.usd {
        border-top-color: #2196f3;
    }

    .grand-currency-title {
        font-weight: bold;
        font-size: 10pt;
        margin-bottom: 4px;
    }

    .grand-currency-amount {
        font-size: 24pt;
        font-weight: 900;
        color: #ffcc80;
        line-height: 1.2;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .grand-currency-meal {
        margin-top: 6px;
        font-size: 9pt;
        color: #a5d6a7;
        font-weight: 600;
    }

    .grand-currency-note {
        margin-top: 3px;
        font-size: 7.5pt;
        color: #b0bec5;
    }

    /* ⭐⭐ تكبير الرقم الإجمالي الكلي */
    .final-grand-total-amount {
        font-size: 24pt !important;
        font-weight: 900 !important;
        color: #ffcc80 !important;
        line-height: 1.2;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    .signature-blocks {
        display: flex;
        justify-content: space-between;
        margin-top: 12px;
        font-size: 8pt;
    }
    
    .signature {
        width: 30%;
        text-align: center;
    }
    
    /* ⭐⭐ تنسيق الأقسام في العنوان */
    .filtered-dept-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.25);
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.95rem;
        font-weight: 700;
        margin-top: 8px;
        border: 1px solid rgba(255, 255, 255, 0.4);
    }
    
    @media (max-width: 768px) {
        .currencies-row {
            flex-direction: column;
        }
    }
</style>

@can('عرض المرتبات')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-lg rounded-3">
        <div class="card-header bg-primary text-white rounded-top">
            <h4 class="mb-0 text-center fw-bold">
                <i class="fas fa-building me-2"></i>إجماليات مرتبات المشاريع
            </h4>
            <p class="mb-0 text-center mt-2">
                {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }} 
            </p>
            
            {{-- ⭐⭐⭐ عرض القسم في العنوان --}}
            <div class="text-center">
                <span class="filtered-dept-badge">
                    <i class="fas fa-building me-2"></i>
                    القسم: {{ $filteredDepartmentLabel }}
                </span>
            </div>
        </div>
        
        <div class="card-body" id="container">
            <!-- معلومات التقرير -->
            <div class="filter-card no-print">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <div class="info-box lyd-box p-3 text-center">
                            <small class="text-muted d-block mb-1">عدد المشاريع</small>
                            <strong>{{ $activeProjectCount }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box lyd-box p-3 text-center">
                            <small class="text-muted d-block mb-1">إجمالي الموظفين</small>
                            <strong>{{ $totalEmployees }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box lyd-box p-3 text-center">
                            <small class="text-muted d-block mb-1">الشهر</small>
                            <strong>{{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box usd-box p-3 text-center">
                            <small class="text-muted d-block mb-1">دولار غير محول</small>
                            <strong>{{ number_format($totalUSDAsIs, 2) }} USD</strong>
                        </div>
                    </div>
                </div>
            </div>

            @if($totalUSDAsIs > 0)
            <div class="warning-box no-print">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>تحذير هام:</strong>
                <br>
                يوجد <strong>{{ number_format($totalUSDAsIs, 2) }} دولار أمريكي</strong> بدون سعر صرف محدد
                <br>
                <small>هذه المبالغ <strong>لم يتم تحويلها</strong> إلى الدينار الليبي وتظهر كما هي</small>
            </div>
            @endif

            <!-- أزرار التحكم -->
            <div class="text-end no-print mb-3">
                <button type="button" class="btn btn-success btn-lg px-4" onclick="printProjectsSummary()">
                    <i class="fas fa-print me-2"></i>طباعة التقرير
                </button>
                
                <a href="{{ url()->previous() }}" class="btn btn-secondary btn-lg px-4 ms-2">
                    <i class="fas fa-arrow-right me-2"></i>العودة
                </a>
            </div>

            <!-- شبكة المشاريع -->
            @if($activeProjectCount > 0)
                <div class="projects-grid">
                    @php
                        $projectPairs = array_chunk($projectTotals, 2, true);
                    @endphp

                    @foreach($projectPairs as $pair)
                    <div class="row" style="display: table; width: 100%; table-layout: fixed; margin-bottom: 8px;">
                        @foreach($pair as $projectId => $project)
                        <div class="col" style="display: table-cell; vertical-align: top; padding: 0 4px;">
                            <div class="project-card">
                                <div class="card-header">
                                    {{ $project['project_name'] }} ({{ $project['employee_count'] }} موظف)
                                    
                                    @php
                                        $hasUSD = ($project['currency_breakdown']['USD'] ?? 0) > 0;
                                        $hasLYD = ($project['currency_breakdown']['LYD'] ?? 0) > 0;
                                        $lydNet = $project['lyd']['net_salary'] ?? 0;
                                        $usdNet = $project['usd']['net_salary'] ?? 0;
                                        $hasExchangeRate = ($project['has_exchange_rate'] ?? false) && ($project['exchange_rate'] ?? 0) > 0;
                                        $mealLYD = $project['meal_allowance_lyd'] ?? 0;
                                        $mealUSD = $project['meal_allowance_usd'] ?? 0;
                                        $usdMealSeparate = $project['meal_allowance_usd_in_lyd'] ?? 0;
                                        $lydPayable = $lydNet + $usdMealSeparate;
                                    @endphp
                                    
                                    @if($hasUSD && $hasExchangeRate && $project['exchange_rate'])
                                        <br>
                                        <small style="font-size: 7pt; background: #27ae60; color: #fff; padding: 1px 4px; border-radius: 3px; margin-top: 2px; display: inline-block;">
                                            سعر الصرف: {{ number_format($project['exchange_rate'], 2) }} LYD/USD
                                        </small>
                                    @elseif($hasUSD && !$hasExchangeRate)
                                        <br>
                                        <small style="font-size: 7pt; background: #f39c12; color: #fff; padding: 1px 4px; border-radius: 3px; margin-top: 2px; display: inline-block;">
                                            ⚠️ دولار غير محول
                                        </small>
                                    @endif
                                    
                                    @if(($project['excluded_count'] ?? 0) > 0)
                                    <br><small style="font-size: 6pt; background: #ff9800; color: #fff; padding: 1px 3px; border-radius: 3px; margin-top: 2px; display: inline-block;">
                                        ⚠️ {{ $project['excluded_count'] }} ممنوع من الصرف
                                    </small>
                                    @endif
                                </div>
                                
                                <div class="card-body">
                                    <!-- عرض العملات جنباً إلى جنب -->
                                    <div class="currencies-row">
                                        <!-- قسم الدينار الليبي -->
                                        @if($hasLYD)
                                        <div class="currency-column lyd-column">
                                            <div class="column-title lyd-title">الدينار الليبي (LYD)</div>
                                            
                                            @php
                                                $lydItems = [
                                                    'base_salary' => 'المرتب الأساسي',
                                                    'total_penalties' => 'الخصومات',
                                                    'total_bonuses' => 'المكافآت',
                                                    'total_allowances' => 'العلاوات',
                                                    'total_advances' => 'السلف',
                                                ];
                                            @endphp
                                            
                                            @foreach($lydItems as $key => $label)
                                                @php
                                                    $value = $project['lyd'][$key] ?? 0;
                                                    $isNegative = in_array($key, ['total_penalties', 'total_advances']);
                                                @endphp
                                                @if($value != 0)
                                                <div class="item-row">
                                                    <div class="item-label">{{ $label }}</div>
                                                    {{-- ⭐ التعديل: القيم الموجبة باللون الأخضر --}}
                                                    <div class="{{ $isNegative ? 'item-value' : 'item-value-positive' }}">
                                                        @if($isNegative)
                                                            - {{ number_format(abs($value), 2) }} LYD
                                                        @else
                                                            + {{ number_format($value, 2) }} LYD
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif
                                            @endforeach
                                            
                                            <!-- 🥘 بدل الإعاشة LYD -->
                                            @if($mealLYD > 0)
                                            <div class="item-row">
                                                <div class="item-label">🥘 بدل الإعاشة</div>
                                                <div class="item-value-positive">
                                                    + {{ number_format($mealLYD, 2) }} LYD
                                                </div>
                                            </div>
                                            @endif
                                            
                                            <!-- المرتب الصافي LYD -->
                                            <div class="item-row" style="margin-top: 5px; padding-top: 3px; border-top: 1px dashed #ccc;">
                                                <div class="item-label" style="font-weight: bold;">المرتب الصافي</div>
                                                <div class="item-value" style="font-weight: bold; color: #c0392b;">
                                                    {{ number_format($lydPayable, 2) }} LYD
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        
                                        <!-- قسم الدولار الأمريكي -->
                                        @if($hasUSD)
                                        <div class="currency-column usd-column">
                                            <div class="column-title usd-title">
                                                الدولار الأمريكي (USD)
                                                @if($hasExchangeRate)
                                                    <span style="font-size: 7pt;">(محول)</span>
                                                @else
                                                    <span style="font-size: 7pt; color: #e65100;">(غير محول)</span>
                                                @endif
                                            </div>
                                            
                                            @php
                                                $usdItems = [
                                                    'base_salary' => 'المرتب الأساسي',
                                                    'total_penalties' => 'الخصومات',
                                                    'total_bonuses' => 'المكافآت',
                                                    'total_allowances' => 'العلاوات',
                                                    'total_advances' => 'السلف',
                                                ];
                                            @endphp
                                            
                                            @foreach($usdItems as $key => $label)
                                                @php
                                                    $value = $project['usd'][$key] ?? 0;
                                                    $isNegative = in_array($key, ['total_penalties', 'total_advances']);
                                                @endphp
                                                @if($value != 0)
                                                <div class="item-row">
                                                    <div class="item-label">{{ $label }}</div>
                                                    {{-- ⭐ التعديل: القيم الموجبة باللون الأخضر --}}
                                                    <div class="{{ $isNegative ? 'item-value' : 'item-value-positive' }}">
                                                        <div>
                                                            @if($isNegative)
                                                                - {{ number_format(abs($value), 2) }} USD
                                                            @else
                                                                + {{ number_format($value, 2) }} USD
                                                            @endif
                                                        </div>
                                                        @if($hasExchangeRate)
                                                        <div style="color: #1565c0; font-size: 7pt;">
                                                            ({{ number_format($value * $project['exchange_rate'], 2) }} LYD)
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif
                                            @endforeach
                                            
                                            <!-- 🥘 بدل الإعاشة USD -->
                                            @if($mealUSD > 0)
                                            <div class="item-row">
                                                <div class="item-label">🥘 بدل الإعاشة</div>
                                                <div class="item-value-positive">
                                                    <div>+ {{ number_format($mealUSD, 2) }} USD</div>
                                                    @if($hasExchangeRate)
                                                    <div style="color: #1565c0; font-size: 7pt;">
                                                        ({{ number_format($mealUSD * $project['exchange_rate'], 2) }} LYD)
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                            
                                            <!-- المرتب الصافي USD -->
                                            <div class="item-row" style="margin-top: 5px; padding-top: 3px; border-top: 1px dashed #ccc;">
                                                <div class="item-label" style="font-weight: bold;">المرتب الصافي</div>
                                                <div class="item-value" style="font-weight: bold; color: #c0392b;">
                                                    <div>{{ number_format($usdNet, 2) }} USD</div>
                                                    @if($hasExchangeRate)
                                                    <div style="color: #1565c0; font-size: 7pt;">
                                                        ({{ number_format($usdNet * $project['exchange_rate'], 2) }} LYD)
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <!-- إجمالي المشروع الصحيح -->
                                    <div class="project-total project-total-correct">
                                        @if($hasExchangeRate && $usdNet > 0)
                                            <!-- مشروع بسعر صرف -->
                                            <div style="font-weight: bold; font-size: 9.5pt; color: #155724; text-align: center;">
                                                {{ number_format($lydPayable + ($usdNet * $project['exchange_rate']), 2) }} LYD
                                            </div>
                                            <div style="font-size: 7pt; color: #0c5460; text-align: center; margin-top: 2px;">
                                                <div>{{ number_format($lydPayable, 2) }} LYD</div>
                                                <div>+ {{ number_format($usdNet, 2) }} USD (محول)</div>
                                                @if($mealLYD > 0)
                                                <div style="color: #2e7d32;">شامل بدل إعاشة: {{ number_format($mealLYD, 2) }} LYD</div>
                                                @endif
                                                @if($mealUSD > 0)
                                                <div style="color: #2e7d32;">شامل بدل إعاشة: {{ number_format($mealUSD, 2) }} USD</div>
                                                @endif
                                            </div>
                                        @elseif($usdNet > 0)
                                            <!-- مشروع بدون سعر صرف -->
                                            <div style="display: flex; flex-direction: column; align-items: center; gap: 2px;">
                                                <div style="font-weight: bold; font-size: 9.5pt; color: #856404;">
                                                    {{ number_format($lydPayable, 2) }} LYD
                                                </div>
                                                <div style="font-weight: bold; font-size: 9.5pt; color: #856404;">
                                                    + {{ number_format($usdNet, 2) }} USD
                                                </div>
                                                @if($mealLYD > 0)
                                                <div style="color: #2e7d32; font-size: 8pt;">شامل بدل إعاشة: {{ number_format($mealLYD, 2) }} LYD</div>
                                                @endif
                                                @if($mealUSD > 0)
                                                <div style="color: #2e7d32; font-size: 8pt;">شامل بدل إعاشة: {{ number_format($mealUSD, 2) }} USD</div>
                                                @endif
                                            </div>
                                        @else
                                            <!-- مشروع بدون دولار -->
                                            <div style="font-weight: bold; font-size: 9.5pt; color: #c0392b; text-align: center;">
                                                {{ number_format($lydPayable, 2) }} LYD
                                            </div>
                                            @if($mealLYD > 0)
                                            <div style="font-size: 7pt; color: #2e7d32; text-align: center;">
                                                شامل بدل إعاشة: {{ number_format($mealLYD, 2) }} LYD
                                            </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if(count($pair) < 2)
                            <div class="col" style="display: table-cell; vertical-align: top; padding: 0 4px;"></div>
                        @endif
                    </div>
                    @endforeach
                </div>

                <!-- الإجماليات النهائية -->
                <div class="final-totals-container">
                    <div class="final-totals-header">
                        📊 الإجمالي النهائي لجميع المشاريع
                    </div>
                    
                    <div class="grand-currency-grid">
                        <div class="grand-currency-box">
                            <div class="grand-currency-title">📌 الإجمالي الكلي بالدينار الليبي</div>
                            <div class="grand-currency-amount">{{ number_format($grandNetLYD, 2) }} LYD</div>
                            <div class="grand-currency-meal">شامل بدل إعاشة: {{ number_format($totalMealAllowanceLYD, 2) }} LYD</div>
                        </div>

                        @if($grandNetUSD > 0)
                        <div class="grand-currency-box usd">
                            <div class="grand-currency-title">📌 الإجمالي الكلي بالدولار الأمريكي</div>
                            <div class="grand-currency-amount">{{ number_format($grandNetUSD, 2) }} USD</div>
                            <div class="grand-currency-meal">شامل بدل إعاشة: {{ number_format($totalMealAllowanceUSD, 2) }} USD</div>
                            @if($totalConvertedUSD > 0)
                            <div class="grand-currency-note">منها {{ number_format($totalConvertedUSD, 2) }} USD محولة بسعر الصرف = {{ number_format($totalConvertedLYD, 2) }} LYD</div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-warning text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <h5>لا توجد بيانات متاحة للعرض</h5>
                    <p class="mb-0">لم يتم العثور على بيانات مرتبات للمشاريع المحددة</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- قسم الطباعة -->
<div id="print-projects-summary" class="d-none print-section">
    <div class="report-header">
        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
        <h2>{{ config('app.company_name', 'الشركة') }}</h2>
        <h4>تقرير إجماليات مرتبات المشاريع</h4>
        <p>الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
        
        {{-- ⭐⭐⭐ عرض القسم في الطباعة --}}
        <p style="color: #0d47a1; font-weight: bold; font-size: 11pt; margin: 6px 0;">
            <i class="fas fa-building me-1"></i> القسم: {{ $filteredDepartmentLabel }}
        </p>

        <p>
            <strong>عدد المشاريع:</strong> {{ $activeProjectCount }} | 
            <strong>إجمالي الموظفين:</strong> {{ $totalEmployees }}
        </p>
        @if($totalUSDAsIs > 0)
        <p style="color: #e65100; font-weight: bold; font-size: 9pt;">
            ⚠️ يوجد {{ number_format($totalUSDAsIs, 2) }} دولار غير محول (بدون سعر صرف)
        </p>
        @endif
    </div>

    <!-- شبكة المشاريع في الطباعة -->
    @if($activeProjectCount > 0)
    <div style="margin-top: 20px;">
        @php
            $projectPairs = array_chunk($projectTotals, 2, true);
        @endphp

        @foreach($projectPairs as $pairIndex => $pair)
        <div style="display: table; width: 100%; table-layout: fixed; margin-bottom: 15px; @if($pairIndex % 2 == 0) page-break-inside: avoid; @endif">
            @foreach($pair as $projectId => $project)
            @php
                $hasUSD = ($project['currency_breakdown']['USD'] ?? 0) > 0;
                $hasLYD = ($project['currency_breakdown']['LYD'] ?? 0) > 0;
                $lydNet = $project['lyd']['net_salary'] ?? 0;
                $usdNet = $project['usd']['net_salary'] ?? 0;
                $hasExchangeRate = ($project['has_exchange_rate'] ?? false) && ($project['exchange_rate'] ?? 0) > 0;
                $mealLYD = $project['meal_allowance_lyd'] ?? 0;
                $mealUSD = $project['meal_allowance_usd'] ?? 0;
                $usdMealSeparate = $project['meal_allowance_usd_in_lyd'] ?? 0;
                $lydPayable = $lydNet + $usdMealSeparate;
            @endphp
            <div style="display: table-cell; vertical-align: top; padding: 0 5px; width: 50%;">
                <div style="border: 1px solid #999; border-radius: 4px; padding: 6px; margin-bottom: 10px; background: #fff; font-size: 8.5pt; page-break-inside: avoid;">
                    <div style="background: #2980b9; color: white; padding: 4px; border-radius: 3px 3px 0 0; text-align: center; font-weight: bold; font-size: 9.5pt;">
                        {{ $project['project_name'] }} ({{ $project['employee_count'] }} موظف)
                        @if($hasUSD && $hasExchangeRate && $project['exchange_rate'])
                        <div style="font-size: 7pt; background: #27ae60; color: #fff; padding: 1px 4px; border-radius: 3px; margin-top: 2px; display: inline-block;">
                            سعر: {{ number_format($project['exchange_rate'], 2) }}
                        </div>
                        @endif
                    </div>
                    
                    <div style="padding: 6px;">
                        <!-- عرض العملات جنباً إلى جنب في الطباعة -->
                        <div style="display: flex; gap: 5px; margin: 6px 0;">
                            <!-- قسم الدينار الليبي -->
                            @if($hasLYD)
                            <div style="flex: 1; padding: 4px; background: #f1f8e9; border: 1px solid #4caf50; border-radius: 3px;">
                                <div style="font-weight: bold; font-size: 8pt; background: #4caf50; color: white; text-align: center; padding: 1px; border-radius: 2px; margin-bottom: 2px;">
                                    الدينار الليبي (LYD)
                                </div>
                                
                                @php
                                    $lydItems = [
                                        'base_salary' => 'المرتب الأساسي',
                                        'total_penalties' => 'الخصومات',
                                        'total_bonuses' => 'المكافآت',
                                        'total_allowances' => 'العلاوات',
                                        'total_advances' => 'السلف',
                                    ];
                                @endphp
                                
                                @foreach($lydItems as $key => $label)
                                    @php $value = $project['lyd'][$key] ?? 0; @endphp
                                    @if($value != 0)
                                    <div style="display: flex; justify-content: space-between; margin: 1px 0;">
                                        <div style="font-weight: 600; color: #333; font-size: 7pt;">{{ $label }}</div>
                                        {{-- ⭐ التعديل: أخضر للقيم الموجبة في الطباعة --}}
                                        <div style="color: {{ in_array($key, ['total_penalties', 'total_advances']) ? '#c0392b' : '#27ae60' }}; font-weight: bold; font-size: 7.5pt; text-align: left;">
                                            @if(in_array($key, ['total_penalties', 'total_advances']))
                                                - {{ number_format(abs($value), 2) }} LYD
                                            @else
                                                + {{ number_format($value, 2) }} LYD
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                                
                                <!-- 🥘 بدل الإعاشة LYD -->
                                @if($mealLYD > 0)
                                <div style="display: flex; justify-content: space-between; margin: 1px 0;">
                                    <div style="font-weight: 600; color: #2e7d32; font-size: 7pt;">🥘 بدل الإعاشة</div>
                                    <div style="color: #27ae60; font-weight: bold; font-size: 7.5pt; text-align: left;">
                                        + {{ number_format($mealLYD, 2) }} LYD
                                    </div>
                                </div>
                                @endif
                                
                                <!-- المرتب الصافي LYD -->
                                <div style="display: flex; justify-content: space-between; margin-top: 3px; padding-top: 2px; border-top: 1px dashed #ccc;">
                                    <div style="font-weight: bold; color: #333; font-size: 7pt;">المرتب الصافي</div>
                                    <div style="color: #c0392b; font-weight: bold; font-size: 7.5pt; text-align: left;">
                                        {{ number_format($lydPayable, 2) }} LYD
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <!-- قسم الدولار الأمريكي -->
                            @if($hasUSD)
                            <div style="flex: 1; padding: 4px; background: #e3f2fd; border: 1px solid #2196f3; border-radius: 3px;">
                                <div style="font-weight: bold; font-size: 8pt; background: #2196f3; color: white; text-align: center; padding: 1px; border-radius: 2px; margin-bottom: 2px;">
                                    الدولار الأمريكي (USD)
                                    @if($hasExchangeRate)
                                        <span style="font-size: 6pt;">(محول)</span>
                                    @else
                                        <span style="font-size: 6pt; color: #e65100;">(غير محول)</span>
                                    @endif
                                </div>
                                
                                @php
                                    $usdItems = [
                                        'base_salary' => 'المرتب الأساسي',
                                        'total_penalties' => 'الخصومات',
                                        'total_bonuses' => 'المكافآت',
                                        'total_allowances' => 'العلاوات',
                                        'total_advances' => 'السلف',
                                    ];
                                @endphp
                                
                                @foreach($usdItems as $key => $label)
                                    @php $value = $project['usd'][$key] ?? 0; @endphp
                                    @if($value != 0)
                                    <div style="display: flex; justify-content: space-between; margin: 1px 0;">
                                        <div style="font-weight: 600; color: #333; font-size: 7pt;">{{ $label }}</div>
                                        {{-- ⭐ التعديل: أخضر للقيم الموجبة في الطباعة --}}
                                        <div style="color: {{ in_array($key, ['total_penalties', 'total_advances']) ? '#c0392b' : '#27ae60' }}; font-weight: bold; font-size: 7.5pt; text-align: left;">
                                            <div>
                                                @if(in_array($key, ['total_penalties', 'total_advances']))
                                                    - {{ number_format(abs($value), 2) }} USD
                                                @else
                                                    + {{ number_format($value, 2) }} USD
                                                @endif
                                            </div>
                                            @if($hasExchangeRate)
                                            <div style="color: #1565c0; font-size: 6pt;">
                                                ({{ number_format($value * $project['exchange_rate'], 2) }} LYD)
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                                
                                <!-- 🥘 بدل الإعاشة USD -->
                                @if($mealUSD > 0)
                                <div style="display: flex; justify-content: space-between; margin: 1px 0;">
                                    <div style="font-weight: 600; color: #2e7d32; font-size: 7pt;">🥘 بدل الإعاشة</div>
                                    <div style="color: #27ae60; font-weight: bold; font-size: 7.5pt; text-align: left;">
                                        <div>+ {{ number_format($mealUSD, 2) }} USD</div>
                                        @if($hasExchangeRate)
                                        <div style="color: #1565c0; font-size: 6pt;">
                                            ({{ number_format($mealUSD * $project['exchange_rate'], 2) }} LYD)
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <!-- المرتب الصافي USD -->
                                <div style="display: flex; justify-content: space-between; margin-top: 3px; padding-top: 2px; border-top: 1px dashed #ccc;">
                                    <div style="font-weight: bold; color: #333; font-size: 7pt;">المرتب الصافي</div>
                                    <div style="color: #c0392b; font-weight: bold; font-size: 7.5pt; text-align: left;">
                                        <div>{{ number_format($usdNet, 2) }} USD</div>
                                        @if($hasExchangeRate)
                                        <div style="color: #1565c0; font-size: 6pt;">
                                            ({{ number_format($usdNet * $project['exchange_rate'], 2) }} LYD)
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <!-- إجمالي المشروع في الطباعة -->
                        @if($lydNet > 0 || $usdNet > 0)
                        <div style="margin-top: 6px; padding: 4px; background: #d4edda; border: 1px solid #28a745; border-radius: 3px; text-align: center;">
                            @if($hasExchangeRate && $usdNet > 0)
                                <div style="font-weight: bold; font-size: 9pt; color: #155724;">
                                    {{ number_format($lydPayable + ($usdNet * $project['exchange_rate']), 2) }} LYD
                                </div>
                                <div style="font-size: 7pt; color: #0c5460; margin-top: 2px;">
                                    <div>{{ number_format($lydPayable, 2) }} LYD</div>
                                    <div>+ {{ number_format($usdNet, 2) }} USD (محول)</div>
                                    @if($mealLYD > 0)
                                    <div style="color: #2e7d32;">شامل بدل إعاشة: {{ number_format($mealLYD, 2) }} LYD</div>
                                    @endif
                                    @if($mealUSD > 0)
                                    <div style="color: #2e7d32;">شامل بدل إعاشة: {{ number_format($mealUSD, 2) }} USD</div>
                                    @endif
                                </div>
                            @elseif($usdNet > 0)
                                <div style="font-weight: bold; font-size: 9pt; color: #856404;">
                                    <div>{{ number_format($lydPayable, 2) }} LYD</div>
                                    <div>+ {{ number_format($usdNet, 2) }} USD</div>
                                </div>
                                <div style="font-size: 7pt; color: #7f8c8d; margin-top: 2px;">
                                    <div>{{ number_format($lydPayable, 2) }} LYD</div>
                                    <div>+ {{ number_format($usdNet, 2) }} USD (غير محول)</div>
                                    @if($mealLYD > 0)
                                    <div style="color: #2e7d32;">شامل بدل إعاشة: {{ number_format($mealLYD, 2) }} LYD</div>
                                    @endif
                                    @if($mealUSD > 0)
                                    <div style="color: #2e7d32;">شامل بدل إعاشة: {{ number_format($mealUSD, 2) }} USD</div>
                                    @endif
                                </div>
                            @else
                                <div style="font-weight: bold; font-size: 9pt; color: #c0392b;">
                                    {{ number_format($lydPayable, 2) }} LYD
                                </div>
                                @if($mealLYD > 0)
                                <div style="font-size: 7pt; color: #2e7d32;">
                                    شامل بدل إعاشة: {{ number_format($mealLYD, 2) }} LYD
                                </div>
                                @endif
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
            
            @if(count($pair) < 2)
                <div style="display: table-cell; vertical-align: top; padding: 0 5px; width: 50%;"></div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- الإجماليات في الطباعة -->
    <div style="margin-top: 20px; padding: 10px; background: #f5f5f5; border: 1px solid #ccc; border-radius: 5px; page-break-inside: avoid;">
        <div style="text-align: center; font-weight: bold; font-size: 10pt; margin-bottom: 10px; color: #37474f;">
            📊 الإجمالي النهائي لجميع المشاريع
        </div>
        
        <div style="display: flex; gap: 10px;">
            <div style="flex: 1; text-align: center; padding: 10px; background: #2c3e50; border-top: 4px solid #4caf50; border-radius: 4px; color: white;">
                <div style="font-weight: bold; font-size: 9pt; margin-bottom: 3px;">📌 الإجمالي الكلي بالدينار الليبي</div>
                <div style="font-size: 20pt; font-weight: 900; color: #ffcc80; line-height: 1.2;">
                    {{ number_format($grandNetLYD, 2) }} LYD
                </div>
                <div style="font-size: 8pt; color: #a5d6a7; font-weight: 600; margin-top: 4px;">
                    شامل بدل إعاشة: {{ number_format($totalMealAllowanceLYD, 2) }} LYD
                </div>
            </div>

            @if($grandNetUSD > 0)
            <div style="flex: 1; text-align: center; padding: 10px; background: #2c3e50; border-top: 4px solid #2196f3; border-radius: 4px; color: white;">
                <div style="font-weight: bold; font-size: 9pt; margin-bottom: 3px;">📌 الإجمالي الكلي بالدولار الأمريكي</div>
                <div style="font-size: 20pt; font-weight: 900; color: #ffcc80; line-height: 1.2;">
                    {{ number_format($grandNetUSD, 2) }} USD
                </div>
                <div style="font-size: 8pt; color: #a5d6a7; font-weight: 600; margin-top: 4px;">
                    شامل بدل إعاشة: {{ number_format($totalMealAllowanceUSD, 2) }} USD
                </div>
                @if($totalConvertedUSD > 0)
                <div style="font-size: 6.5pt; color: #b0bec5; margin-top: 3px;">
                    منها {{ number_format($totalConvertedUSD, 2) }} USD محولة بسعر الصرف = {{ number_format($totalConvertedLYD, 2) }} LYD
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- التوقيعات -->
    <div style="display: flex; justify-content: space-between; margin-top: 40px; font-size: 9pt; page-break-inside: avoid;">
        <div style="width: 30%; text-align: center;">
            <p style="margin-bottom: 40px; font-weight: bold;">مدير الشؤون الإدارية</p>
            <div style="border-top: 1px dotted #000; width: 80%; margin: 0 auto;"></div>
        </div>
        <div style="width: 30%; text-align: center;">
            <p style="margin-bottom: 40px; font-weight: bold;">مدير الإدارة المالية</p>
            <div style="border-top: 1px dotted #000; width: 80%; margin: 0 auto;"></div>
        </div>
        <div style="width: 30%; text-align: center;">
            <p style="margin-bottom: 40px; font-weight: bold;">مدير المشروعات</p>
            <div style="border-top: 1px dotted #000; width: 80%; margin: 0 auto;"></div>
        </div>
    </div>

    <div style="margin-top: 20px; text-align: center; font-size: 7pt; color: #555; border-top: 1px solid #aaa; padding-top: 4px;">
        <p>تم الإنشاء: {{ now()->format('Y-m-d H:i') }} | {{ config('app.name', 'نظام الرواتب') }} | {{ Auth::user()->name }}</p>
    </div>
</div>

@endcan

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function printProjectsSummary() {
    const content = document.getElementById('print-projects-summary').innerHTML;
    
    // ⭐ جلب اسم القسم مباشرة للطباعة
    const deptName = `{{ $filteredDepartmentLabel }}`;
    const monthName = `{{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}`;

    const win = window.open('', '_blank', 'width=1000,height=700');
    win.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="utf-8">
            <title>إجماليات مرتبات المشاريع - ${monthName}</title>
            <style>
                @page {
                    size: A4 portrait;
                    margin: 12mm;
                }

                body {
                    font-family: 'Noto Sans Arabic', Tahoma, sans-serif;
                    direction: rtl;
                    margin: 0;
                    padding: 0;
                    font-size: 9pt;
                    line-height: 1.4;
                    color: #000;
                    background: #fff;
                    width: 210mm;
                    min-height: 297mm;
                    margin: 0 auto;
                    padding: 0 10mm;
                    box-sizing: border-box;
                }

                .report-header {
                    text-align: center;
                    margin-bottom: 16px;
                    padding-bottom: 10px;
                    border-bottom: 2pt solid #000;
                }

                .report-header img {
                    max-height: 40px !important;
                    height: auto;
                    margin: 8px 0;
                }

                .report-header h2 {
                    font-size: 16pt;
                    font-weight: bold;
                    margin: 6px 0;
                    line-height: 1.2;
                }

                .report-header h4 {
                    font-size: 13pt;
                    font-weight: bold;
                    margin: 6px 0;
                    color: #2c3e50;
                }

                .report-header p {
                    font-size: 10pt;
                    margin: 4px 0;
                    line-height: 1.3;
                }
                
                /* تنسيق خاص للقسم في الطباعة */
                .print-dept-title {
                    color: #0d47a1; 
                    font-weight: bold; 
                    font-size: 11pt; 
                    margin: 4px 0;
                    background: #e3f2fd;
                    padding: 4px;
                    border-radius: 5px;
                    display: inline-block;
                }

                @media print {
                    body {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                }
            </style>
        </head>
        <body>
            <!-- ⭐⭐⭐ هنا نقوم بحقن العنوان والأقسام مباشرة في نافذة الطباعة -->
            <div style="text-align: center; margin-bottom: 10px;">
                <div class="print-dept-title">
                    <i class="fas fa-building"></i> القسم: ${deptName}
                </div>
            </div>

            ${content}
        </body>
        </html>
    `);
    win.document.close();
    win.focus();
    setTimeout(() => {
        win.print();
        win.close();
    }, 800);
}
</script>
@endsection
