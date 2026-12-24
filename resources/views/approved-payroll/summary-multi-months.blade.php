@extends('layouts.app')
@section('title', 'إجمالي المرتبات المعتمدة - شهور متعددة')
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
        padding: 8px;
        border-radius: 4px 4px 0 0;
        text-align: center;
        font-size: 11pt;
        font-weight: bold;
    }
    
    .project-card .card-body {
        padding: 10px;
        font-size: 9pt;
    }
    
    /* تصميم الشهر الواحد */
    .single-month-card {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        margin-bottom: 15px;
        background: #fff;
        overflow: hidden;
    }
    
    .single-month-header {
        background: #e3f2fd;
        padding: 8px 12px;
        font-weight: bold;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .exchange-rate-badge {
        background: #27ae60;
        color: white;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 9pt;
    }
    
    .no-exchange-rate-badge {
        background: #f39c12;
        color: white;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 9pt;
    }
    
    .currencies-row {
        display: flex;
        gap: 10px;
        margin: 10px 0;
    }
    
    .currency-column {
        flex: 1;
        padding: 8px;
        border-radius: 6px;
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
        font-size: 10pt;
        margin-bottom: 8px;
        text-align: center;
        padding: 4px;
        border-radius: 4px;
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
        margin-bottom: 5px;
        padding: 2px 0;
        border-bottom: 1px dashed #eee;
    }
    
    .item-label {
        font-weight: 600;
        color: #333;
        font-size: 9pt;
    }
    
    .item-value {
        color: #c0392b;
        font-weight: bold;
        font-size: 9pt;
        text-align: left;
    }
    
    .month-total {
        margin-top: 10px;
        padding: 8px;
        background: #d4edda;
        border: 1px solid #28a745;
        border-radius: 6px;
        text-align: center;
    }
    
    .project-total {
        margin-top: 15px;
        padding: 10px;
        background: #f0f0f0;
        border: 1px solid #bbb;
        border-radius: 6px;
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
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }
    
    .final-total-card {
        padding: 12px;
        border-radius: 8px;
        text-align: center;
        font-size: 10pt;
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
        margin-bottom: 8px;
        font-size: 11pt;
    }
    
    .final-card-amount {
        font-size: 14pt;
        font-weight: bold;
        margin: 8px 0;
    }
    
    .final-card-small {
        font-size: 9pt;
        color: #555;
    }
    
    .final-total-summary {
        padding: 12px;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        border-radius: 8px;
        text-align: center;
        color: white;
        font-size: 11pt;
    }
    
    .month-tab {
        display: inline-block;
        padding: 5px 12px;
        margin: 3px;
        background: #e9ecef;
        border-radius: 20px;
        font-size: 12px;
    }
    
    .month-tab-active {
        background: #007bff;
        color: white;
    }
    
    @media (max-width: 768px) {
        .currencies-row {
            flex-direction: column;
        }
    }
</style>

@php
    use Carbon\Carbon;
    
    $activeProjectCount = $summaryData['totals']['projects_count'] ?? 0;
    $totalEmployees = $summaryData['totals']['total_employees'] ?? 0;
    $totalLYDAllProjects = $summaryData['totals']['total_lyd_net'] ?? 0;
    $totalUSDConvertedLYD = $summaryData['totals']['total_usd_converted_lyd'] ?? 0;
    $totalUSDConvertedAmount = $summaryData['totals']['total_usd_converted_amount'] ?? 0;
    $totalUSDAsIs = $summaryData['totals']['total_usd_unconverted'] ?? 0;
    $finalTotal = $summaryData['totals']['final_net'] ?? 0;
    
    $firstMonth = Carbon::parse(min($selectedMonths))->translatedFormat('F Y');
    $lastMonth = Carbon::parse(max($selectedMonths))->translatedFormat('F Y');
    $monthRangeText = ($firstMonth == $lastMonth) ? $firstMonth : $firstMonth . ' - ' . $lastMonth;
@endphp

@can('عرض المرتبات')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-lg rounded-3">
        <div class="card-header bg-primary text-white rounded-top">
            <h4 class="mb-0 text-center fw-bold">
                <i class="fas fa-calendar-alt me-2"></i>إجمالي المرتبات المعتمدة
            </h4>
            <p class="mb-0 text-center mt-2">
                {{ $monthRangeText }}
            </p>
            <p class="mb-0 text-center small">
                عدد الشهور: {{ count($selectedMonths) }} شهر
            </p>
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
                            <small class="text-muted d-block mb-1">عدد الشهور</small>
                            <strong>{{ count($selectedMonths) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box usd-box p-3 text-center">
                            <small class="text-muted d-block mb-1">دولار غير محول</small>
                            <strong>{{ number_format($totalUSDAsIs, 2) }} USD</strong>
                        </div>
                    </div>
                </div>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">الشهور المختارة:</small>
                    <div>
                        @foreach($selectedMonths as $month)
                        <span class="month-tab month-tab-active">
                            {{ Carbon::parse($month)->translatedFormat('F Y') }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>

            @if($totalUSDAsIs > 0)
            <div class="warning-box no-print">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>تحذير هام:</strong>
                <br>
                يوجد <strong>{{ number_format($totalUSDAsIs, 2) }} دولار أمريكي</strong> بدون سعر صرف محدد خلال الشهور المختارة
                <br>
                <small>هذه المبالغ <strong>لم يتم تحويلها</strong> إلى الدينار الليبي وتظهر كما هي</small>
            </div>
            @endif

            <!-- أزرار التحكم -->
            <div class="text-end no-print mb-3">
                <button type="button" class="btn btn-success btn-lg px-4" onclick="printProjectsSummary()">
                    <i class="fas fa-print me-2"></i>طباعة التقرير
                </button>
                
                <a href="{{ route('approved.payroll.select.multi') }}" class="btn btn-secondary btn-lg px-4 ms-2">
                    <i class="fas fa-arrow-right me-2"></i>العودة للاختيار
                </a>
                
                <a href="{{ route('approved.payroll.select') }}" class="btn btn-outline-secondary btn-lg px-4 ms-2">
                    <i class="fas fa-calendar-day me-2"></i>شهر واحد
                </a>
            </div>

            <!-- عرض المشاريع -->
            @if($activeProjectCount > 0 && !empty($summaryData['projects']))
                @foreach($summaryData['projects'] as $projectId => $project)
                <div class="project-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-building me-2"></i>
                        {{ $project['name'] }}
                        <span class="badge bg-light text-dark ms-2">{{ $project['employee_count'] }} موظف (إجمالي)</span>
                        @if(($project['excluded_count'] ?? 0) > 0)
                        <span class="badge bg-warning ms-2">⚠️ {{ $project['excluded_count'] }} ممنوع من الصرف</span>
                        @endif
                    </div>
                    
                    <div class="card-body">
                        <!-- عرض كل شهر على حدة -->
                        @foreach($project['months_detail'] as $monthDetail)
                        <div class="single-month-card">
                            <div class="single-month-header">
                                <span>
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    <strong>{{ $monthDetail['month_display'] }}</strong>
                                    <span class="badge bg-secondary ms-2">{{ $monthDetail['employee_count'] }} موظف</span>
                                </span>
                                @if($monthDetail['has_exchange_rate'] && $monthDetail['exchange_rate'] > 0)
                                <span class="exchange-rate-badge">
                                    سعر الصرف: {{ number_format($monthDetail['exchange_rate'], 2) }} LYD/USD
                                </span>
                                @elseif($monthDetail['usd_net'] > 0)
                                <span class="no-exchange-rate-badge">
                                    ⚠️ دولار غير محول (بدون سعر صرف)
                                </span>
                                @endif
                            </div>
                            
                            <div class="p-3">
                                <div class="currencies-row">
                                    <!-- عمود الدينار الليبي -->
                                    <div class="currency-column lyd-column">
                                        <div class="column-title lyd-title">الدينار الليبي (LYD)</div>
                                        
                                        @php
                                            $lydItems = [
                                                'المرتب الأساسي' => $monthDetail['lyd_base'] ?? 0,
                                                'الخصومات' => $monthDetail['lyd_penalties'] ?? 0,
                                                'المكافآت' => $monthDetail['lyd_bonuses'] ?? 0,
                                                'العلاوات' => $monthDetail['lyd_allowances'] ?? 0,
                                                'السلف' => $monthDetail['lyd_advances'] ?? 0,
                                            ];
                                        @endphp
                                        
                                        @foreach($lydItems as $label => $value)
                                            @if($value != 0)
                                            <div class="item-row">
                                                <div class="item-label">{{ $label }}</div>
                                                <div class="item-value">{{ number_format($value, 2) }} LYD</div>
                                            </div>
                                            @endif
                                        @endforeach
                                        
                                        <div class="item-row" style="border-top: 2px solid #4caf50; margin-top: 5px; padding-top: 5px;">
                                            <div class="item-label"><strong>صافي المرتب</strong></div>
                                            <div class="item-value"><strong>{{ number_format($monthDetail['lyd_net'], 2) }} LYD</strong></div>
                                        </div>
                                    </div>
                                    
                                    <!-- عمود الدولار الأمريكي -->
                                    <div class="currency-column usd-column">
                                        <div class="column-title usd-title">
                                            الدولار الأمريكي (USD)
                                            @if($monthDetail['has_exchange_rate'])
                                                <span style="font-size: 8pt;">(محول)</span>
                                            @elseif($monthDetail['usd_net'] > 0)
                                                <span style="font-size: 8pt; color: #e65100;">(غير محول)</span>
                                            @endif
                                        </div>
                                        
                                        @php
                                            $usdItems = [
                                                'المرتب الأساسي' => $monthDetail['usd_base'] ?? 0,
                                                'الخصومات' => $monthDetail['usd_penalties'] ?? 0,
                                                'المكافآت' => $monthDetail['usd_bonuses'] ?? 0,
                                                'العلاوات' => $monthDetail['usd_allowances'] ?? 0,
                                                'السلف' => $monthDetail['usd_advances'] ?? 0,
                                            ];
                                        @endphp
                                        
                                        @foreach($usdItems as $label => $value)
                                            @if($value != 0)
                                            <div class="item-row">
                                                <div class="item-label">{{ $label }}</div>
                                                <div class="item-value">
                                                    {{ number_format($value, 2) }} USD
                                                    @if($monthDetail['has_exchange_rate'] && $monthDetail['exchange_rate'] > 0 && $value != 0)
                                                    <div class="small text-primary">
                                                        ({{ number_format($value * $monthDetail['exchange_rate'], 2) }} LYD)
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        @endforeach
                                        
                                        <div class="item-row" style="border-top: 2px solid #2196f3; margin-top: 5px; padding-top: 5px;">
                                            <div class="item-label"><strong>صافي المرتب</strong></div>
                                            <div class="item-value">
                                                <strong>{{ number_format($monthDetail['usd_net'], 2) }} USD</strong>
                                                @if($monthDetail['has_exchange_rate'] && $monthDetail['exchange_rate'] > 0)
                                                <div class="small text-primary">
                                                    ({{ number_format($monthDetail['usd_converted_lyd'], 2) }} LYD)
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- إجمالي الشهر بالدينار (بعد تحويل الدولار إن وجد) -->
                                @php
                                    $monthTotalLYD = $monthDetail['lyd_net'];
                                    if ($monthDetail['has_exchange_rate'] && $monthDetail['exchange_rate'] > 0) {
                                        $monthTotalLYD += $monthDetail['usd_converted_lyd'];
                                    }
                                @endphp
                                <div class="month-total">
                                    <strong>إجمالي الشهر بالدينار الليبي:</strong>
                                    {{ number_format($monthTotalLYD, 2) }} LYD
                                    @if($monthDetail['has_exchange_rate'] && $monthDetail['exchange_rate'] > 0)
                                    <small class="text-muted">(شامل {{ number_format($monthDetail['usd_converted_amount'], 2) }} USD محول بسعر {{ number_format($monthDetail['exchange_rate'], 2) }})</small>
                                    @elseif($monthDetail['usd_net'] > 0)
                                    <small class="text-warning">(يوجد {{ number_format($monthDetail['usd_unconverted'], 2) }} USD غير محول)</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <!-- إجمالي المشروع الكلي -->
                        @php
                            $projectTotalLYD = $project['lyd_net'] + $project['usd_converted_lyd'];
                            $projectUSDConvertedAmount = $project['usd_converted_amount'] ?? 0;
                            $projectUSDUnconverted = $project['usd_unconverted'] ?? 0;
                        @endphp
                        <div class="project-total project-total-correct">
                            <strong><i class="fas fa-chart-line me-2"></i>الإجمالي النهائي للمشروع (جميع الشهور):</strong><br>
                            
                            @if($projectUSDConvertedAmount > 0 && $projectUSDUnconverted == 0)
                                {{ number_format($projectTotalLYD, 2) }} LYD
                                <br>
                                <small>({{ number_format($project['lyd_net'], 2) }} LYD + <br>{{ number_format($projectUSDConvertedAmount, 2) }} USD محول)</small>
                            
                            @elseif($projectUSDConvertedAmount > 0 && $projectUSDUnconverted > 0)
                                {{ number_format($projectTotalLYD, 2) }} LYD
                                <br>
                                <small>({{ number_format($project['lyd_net'], 2) }} LYD + <br>{{ number_format($projectUSDConvertedAmount, 2) }} USD محول)</small>
                                <br>
                                <small class="text-warning">⚠️ بالإضافة إلى {{ number_format($projectUSDUnconverted, 2) }} USD غير محول (غير مضمن)</small>
                            
                            @elseif($projectUSDUnconverted > 0)
                                {{ number_format($project['lyd_net'], 2) }} LYD
                                <br>
                                <small class="text-warning">⚠️ يوجد {{ number_format($projectUSDUnconverted, 2) }} USD غير محول (غير مضمن)</small>
                            
                            @else
                                {{ number_format($project['lyd_net'], 2) }} LYD
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- الإجماليات النهائية -->
                <div class="final-totals-container">
                    <div class="final-totals-header">
                        📊 الإجمالي النهائي لجميع المشاريع (عبر {{ count($selectedMonths) }} شهر)
                    </div>
                    
                    <div class="final-totals-grid">
                        <div class="final-total-card final-lyd-card">
                            <div class="final-card-title">💰 إجمالي الدينار الليبي</div>
                            <div class="final-card-amount" style="color: #2e7d32;">
                                {{ number_format($totalLYDAllProjects, 2) }} LYD
                            </div>
                            <div class="final-card-small">
                                إجمالي الرواتب بالدينار من كل المشاريع
                            </div>
                        </div>
                        
                        @if($totalUSDConvertedLYD > 0)
                        <div class="final-total-card final-converted-card">
                            <div class="final-card-title">💵 الدولار المحول (إلى دينار)</div>
                            <div class="final-card-amount" style="color: #1565c0; font-size: 12pt;">
                                {{ number_format($totalUSDConvertedAmount, 2) }} USD
                            </div>
                            <div class="final-card-amount" style="color: #0d47a1; font-size: 14pt;">
                                = {{ number_format($totalUSDConvertedLYD, 2) }} LYD
                            </div>
                            <div class="final-card-small">
                                من المشاريع التي لها سعر صرف
                            </div>
                        </div>
                        @endif
                        
                        @if($totalUSDAsIs > 0)
                        <div class="final-total-card final-unconverted-card">
                            <div class="final-card-title" style="color: #e65100;">⚠️ دولار غير محول</div>
                            <div class="final-card-amount" style="color: #e65100;">
                                {{ number_format($totalUSDAsIs, 2) }} USD
                            </div>
                            <div class="final-card-small">
                                بدون سعر صرف - يحتاج تدخل يدوي
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="final-total-summary">
                        <div style="font-weight: bold; margin-bottom: 8px; font-size: 13pt;">🏆 الإجمالي الكلي (بالدينار الليبي)</div>
                        <div style="font-size: 18pt; font-weight: bold; color: #ffcc80;">
                            {{ number_format($finalTotal, 2) }} LYD
                        </div>
                        @if($totalUSDAsIs > 0)
                        <div style="font-size: 10pt; margin-top: 8px;">
                            <span class="badge bg-warning text-dark">ملاحظة</span>
                            يوجد {{ number_format($totalUSDAsIs, 2) }} USD غير محول غير مضمن في الإجمالي
                        </div>
                        @endif
                        <div style="font-size: 8pt; color: #b0bec5; margin-top: 10px;">
                            التفاصيل: {{ number_format($totalLYDAllProjects, 2) }} LYD (دينار محلي)
                            @if($totalUSDConvertedLYD > 0)
                            + {{ number_format($totalUSDConvertedLYD, 2) }} LYD (من {{ number_format($totalUSDConvertedAmount, 2) }} USD محول)
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <h5>لا توجد بيانات متاحة للعرض</h5>
                    <p class="mb-0">لم يتم العثور على بيانات مرتبات للمشاريع المختارة</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- قسم الطباعة -->
<!-- قسم الطباعة -->
<div id="print-projects-summary" class="d-none print-section">
    <div class="report-header">
        @if(file_exists(public_path('/img/logoo.jpg')))
        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
        @endif
        <h2>{{ config('app.company_name', 'الشركة') }}</h2>
        <h4>تقرير إجمالي المرتبات المعتمدة</h4>
        <p>{{ $monthRangeText }}</p>
        <p>
            <strong>عدد المشاريع:</strong> {{ $activeProjectCount }} | 
            <strong>إجمالي الموظفين:</strong> {{ $totalEmployees }} |
            <strong>عدد الشهور:</strong> {{ count($selectedMonths) }}
        </p>
        @if($totalUSDAsIs > 0)
        <p style="color: #e65100; font-weight: bold;">
            ⚠️ يوجد {{ number_format($totalUSDAsIs, 2) }} دولار غير محول (بدون سعر صرف)
        </p>
        @endif
    </div>

    <!-- شبكة المشاريع في الطباعة بنفس أسلوب الشهر الواحد -->
    @if($activeProjectCount > 0 && !empty($summaryData['projects']))
    <div style="margin-top: 20px;">
        @php
            $projectPairs = array_chunk($summaryData['projects'], 2, true);
        @endphp

        @foreach($projectPairs as $pairIndex => $pair)
        <div style="display: table; width: 100%; table-layout: fixed; margin-bottom: 15px; @if($pairIndex % 2 == 0) page-break-inside: avoid; @endif">
            @foreach($pair as $projectId => $project)
            @php
                $hasUSD = ($project['usd_net'] ?? 0) != 0;
                $hasLYD = ($project['lyd_net'] ?? 0) != 0;
                $lydNet = $project['lyd_net'] ?? 0;
                $usdNet = $project['usd_net'] ?? 0;
                $usdConvertedAmount = $project['usd_converted_amount'] ?? 0;
                $usdConvertedLYD = $project['usd_converted_lyd'] ?? 0;
                $usdUnconverted = $project['usd_unconverted'] ?? 0;
                $hasExchangeRate = ($project['has_exchange_rate'] ?? false) && ($project['exchange_rate'] ?? 0) > 0;
                $projectTotalLYD = $lydNet + $usdConvertedLYD;
            @endphp
            <div style="display: table-cell; vertical-align: top; padding: 0 5px; width: 50%;">
                <div style="border: 1px solid #999; border-radius: 4px; padding: 6px; margin-bottom: 10px; background: #fff; font-size: 8.5pt; page-break-inside: avoid;">
                    <div style="background: #2980b9; color: white; padding: 4px; border-radius: 3px 3px 0 0; text-align: center; font-weight: bold; font-size: 9.5pt;">
                        {{ $project['name'] }} ({{ $project['employee_count'] }} موظف)
                        @if($hasUSD && $hasExchangeRate && $project['exchange_rate'])
                        <div style="font-size: 7pt; background: #27ae60; color: #fff; padding: 1px 4px; border-radius: 3px; margin-top: 2px; display: inline-block;">
                            سعر: {{ number_format($project['exchange_rate'], 2) }}
                        </div>
                        @endif
                    </div>
                    
                    <div style="padding: 6px;">
                        <!-- تفاصيل الشهور لكل مشروع -->
                        @foreach($project['months_detail'] as $monthDetail)
                        <div style="border-bottom: 1px dashed #ccc; margin-bottom: 8px; padding-bottom: 6px;">
                            <div style="font-weight: bold; font-size: 8pt; background: #e3f2fd; padding: 2px 4px; margin-bottom: 4px;">
                                {{ $monthDetail['month_display'] }} ({{ $monthDetail['employee_count'] }} موظف)
                                @if($monthDetail['has_exchange_rate'] && $monthDetail['exchange_rate'] > 0)
                                <span style="font-size: 7pt; background: #27ae60; color: #fff; padding: 1px 4px; border-radius: 3px;">
                                    سعر: {{ number_format($monthDetail['exchange_rate'], 2) }}
                                </span>
                                @elseif($monthDetail['usd_net'] > 0)
                                <span style="font-size: 7pt; background: #f39c12; color: #fff; padding: 1px 4px; border-radius: 3px;">
                                    دولار غير محول
                                </span>
                                @endif
                            </div>
                            
                            <div style="display: flex; gap: 5px;">
                                @if($monthDetail['lyd_net'] != 0 || ($monthDetail['lyd_base'] ?? 0) != 0)
                                <div style="flex: 1; padding: 4px; background: #f1f8e9; border: 1px solid #4caf50; border-radius: 3px;">
                                    <div style="font-weight: bold; font-size: 7pt; background: #4caf50; color: white; text-align: center; padding: 1px; border-radius: 2px;">LYD</div>
                                    <div style="font-size: 7pt;">
                                        @if(($monthDetail['lyd_base'] ?? 0) > 0)<div>المرتب الأساسي: {{ number_format($monthDetail['lyd_base'], 2) }}</div>@endif
                                        @if(($monthDetail['lyd_penalties'] ?? 0) > 0)<div>الخصومات: {{ number_format($monthDetail['lyd_penalties'], 2) }}</div>@endif
                                        @if(($monthDetail['lyd_bonuses'] ?? 0) > 0)<div>المكافآت: {{ number_format($monthDetail['lyd_bonuses'], 2) }}</div>@endif
                                        @if(($monthDetail['lyd_allowances'] ?? 0) > 0)<div>العلاوات: {{ number_format($monthDetail['lyd_allowances'], 2) }}</div>@endif
                                        <div style="font-weight: bold; border-top: 1px solid #4caf50; margin-top: 2px; padding-top: 2px;">الصافي: {{ number_format($monthDetail['lyd_net'], 2) }}</div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($monthDetail['usd_net'] != 0 || ($monthDetail['usd_base'] ?? 0) != 0)
                                <div style="flex: 1; padding: 4px; background: #e3f2fd; border: 1px solid #2196f3; border-radius: 3px;">
                                    <div style="font-weight: bold; font-size: 7pt; background: #2196f3; color: white; text-align: center; padding: 1px; border-radius: 2px;">USD</div>
                                    <div style="font-size: 7pt;">
                                        @if(($monthDetail['usd_base'] ?? 0) > 0)<div>المرتب الأساسي: {{ number_format($monthDetail['usd_base'], 2) }}</div>@endif
                                        @if(($monthDetail['usd_penalties'] ?? 0) > 0)<div>الخصومات: {{ number_format($monthDetail['usd_penalties'], 2) }}</div>@endif
                                        @if(($monthDetail['usd_bonuses'] ?? 0) > 0)<div>المكافآت: {{ number_format($monthDetail['usd_bonuses'], 2) }}</div>@endif
                                        <div style="font-weight: bold; border-top: 1px solid #2196f3; margin-top: 2px; padding-top: 2px;">
                                            الصافي: {{ number_format($monthDetail['usd_net'], 2) }}
                                            @if($monthDetail['has_exchange_rate'] && $monthDetail['exchange_rate'] > 0)
                                            <div style="color: #1565c0;">(= {{ number_format($monthDetail['usd_converted_lyd'], 2) }} LYD)</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            
                            @php
                                $monthTotal = $monthDetail['lyd_net'] + ($monthDetail['usd_converted_lyd'] ?? 0);
                            @endphp
                            <div style="margin-top: 4px; padding: 2px; background: #d4edda; text-align: center; font-weight: bold; font-size: 7pt;">
                                إجمالي الشهر: {{ number_format($monthTotal, 2) }} LYD
                            </div>
                        </div>
                        @endforeach
                        
                        <!-- إجمالي المشروع -->
                        <div style="margin-top: 6px; padding: 4px; background: #d4edda; border: 1px solid #28a745; border-radius: 3px; text-align: center;">
                            <div style="font-weight: bold; font-size: 9pt;">
                                @if($usdConvertedAmount > 0 && $usdUnconverted == 0)
                                    إجمالي المشروع: {{ number_format($projectTotalLYD, 2) }} LYD
                                    <div style="font-size: 7pt;">({{ number_format($lydNet, 2) }} LYD + {{ number_format($usdConvertedAmount, 2) }} USD محول)</div>
                                @elseif($usdConvertedAmount > 0 && $usdUnconverted > 0)
                                    إجمالي المشروع: {{ number_format($projectTotalLYD, 2) }} LYD
                                    <div style="font-size: 7pt;">({{ number_format($lydNet, 2) }} LYD + {{ number_format($usdConvertedAmount, 2) }} USD محول)</div>
                                    <div style="font-size: 7pt; color: #856404;">⚠️ + {{ number_format($usdUnconverted, 2) }} USD غير محول</div>
                                @elseif($usdUnconverted > 0)
                                    إجمالي المشروع: {{ number_format($lydNet, 2) }} LYD
                                    <div style="font-size: 7pt; color: #856404;">⚠️ + {{ number_format($usdUnconverted, 2) }} USD غير محول</div>
                                @else
                                    إجمالي المشروع: {{ number_format($lydNet, 2) }} LYD
                                @endif
                            </div>
                        </div>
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

    <!-- الإجماليات في الطباعة بنفس أسلوب الشهر الواحد -->
    <div style="margin-top: 20px; padding: 10px; background: #f5f5f5; border: 1px solid #ccc; border-radius: 5px; page-break-inside: avoid;">
        <div style="text-align: center; font-weight: bold; font-size: 10pt; margin-bottom: 10px; color: #37474f;">
            📊 الإجمالي النهائي لجميع المشاريع
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; gap: 10px;">
            <div style="flex: 1; text-align: center; padding: 8px; background: #e8f5e9; border-radius: 4px; border: 1px solid #4caf50;">
                <div style="font-weight: bold; font-size: 8pt; margin-bottom: 3px;">الدينار المحلي</div>
                <div style="font-size: 10pt; font-weight: bold; color: #2e7d32;">
                    {{ number_format($totalLYDAllProjects, 2) }} LYD
                </div>
            </div>
            
            @if($totalUSDConvertedLYD > 0)
            <div style="flex: 1; text-align: center; padding: 8px; background: #e3f2fd; border-radius: 4px; border: 1px solid #2196f3;">
                <div style="font-weight: bold; font-size: 8pt; margin-bottom: 3px;">الدولار المحول</div>
                <div style="font-size: 8.5pt; color: #0d47a1; font-weight: bold; margin-bottom: 3px;">
                    {{ number_format($totalUSDConvertedAmount, 2) }} USD
                </div>
                <div style="font-size: 10pt; font-weight: bold; color: #1565c0;">
                    = {{ number_format($totalUSDConvertedLYD, 2) }} LYD
                </div>
            </div>
            @endif
            
            @if($totalUSDAsIs > 0)
            <div style="flex: 1; text-align: center; padding: 8px; background: #fff3e0; border-radius: 4px; border: 1px solid #ff9800;">
                <div style="font-weight: bold; font-size: 8pt; margin-bottom: 3px;">دولار غير محول</div>
                <div style="font-size: 10pt; font-weight: bold; color: #e65100;">
                    {{ number_format($totalUSDAsIs, 2) }} USD
                </div>
            </div>
            @endif
        </div>
        
        <div style="text-align: center; padding: 8px; background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); border-radius: 5px; color: white;">
            <div style="font-weight: bold; font-size: 10pt;">الإجمالي الكلي (LYD فقط):</div>
            <div style="font-size: 14pt; font-weight: bold; margin-top: 3px;">{{ number_format($finalTotal, 2) }} LYD</div>
            @if($totalUSDAsIs > 0)
            <div style="font-size: 8pt; margin-top: 3px;">+ {{ number_format($totalUSDAsIs, 2) }} USD (غير محول)</div>
            @endif
        </div>
    </div>
    @endif

    <!-- التوقيعات - نفس الكود الأصلي -->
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
        <p>تم الإنشاء: {{ now()->format('Y-m-d H:i') }} | {{ config('app.name', 'نظام الرواتب') }} | {{ Auth::user()->name ?? 'مستخدم' }}</p>
    </div>
</div>

@endcan

<script>
function printProjectsSummary() {
    const content = document.getElementById('print-projects-summary').innerHTML;
    const win = window.open('', '_blank', 'width=1000,height=700');
    win.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="utf-8">
            <title>إجمالي المرتبات المعتمدة - {{ $monthRangeText }}</title>
            <style>
                @page { size: A4 portrait; margin: 12mm; }
                body { font-family: 'Noto Sans Arabic', Tahoma, sans-serif; direction: rtl; margin: 0; padding: 0; font-size: 9pt; line-height: 1.4; color: #000; background: #fff; }
                .report-header { text-align: center; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 2pt solid #000; }
                .report-header img { max-height: 40px; height: auto; }
                @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
            </style>
        </head>
        <body>
            ${content}
        </body>
        </html>
    `);
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); win.close(); }, 800);
}
</script>
@endsection