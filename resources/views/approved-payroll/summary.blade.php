@extends('layouts.app')
@section('title', 'إجمالي المرتبات المعتمدة')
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
        padding: 2px 4px;
        border-radius: 3px;
        transition: all 0.2s;
    }
    
    .item-label {
        font-weight: 600;
        color: #333;
        font-size: 8.5pt;
    }
    
    .item-value {
        font-weight: bold;
        font-size: 9pt;
        text-align: left;
    }
    
    /* ========== الألوان المختلفة للعناصر ========== */
    .item-meals {
        background: #fff8e1;
        border-right: 3px solid #ff9800;
        padding-right: 5px;
    }
    .item-meals .item-label { color: #e65100; }
    .item-meals .item-value { color: #e65100; }
    
    .item-penalties {
        background: #ffebee;
        border-right: 3px solid #f44336;
        padding-right: 5px;
    }
    .item-penalties .item-label { color: #c62828; }
    .item-penalties .item-value { color: #c62828; }
    
    .item-bonuses {
        background: #e8f5e9;
        border-right: 3px solid #4caf50;
        padding-right: 5px;
    }
    .item-bonuses .item-label { color: #2e7d32; }
    .item-bonuses .item-value { color: #2e7d32; }
    
    .item-allowances {
        background: #e3f2fd;
        border-right: 3px solid #2196f3;
        padding-right: 5px;
    }
    .item-allowances .item-label { color: #0d47a1; }
    .item-allowances .item-value { color: #0d47a1; }
    
    .item-advances {
        background: #f3e5f5;
        border-right: 3px solid #9c27b0;
        padding-right: 5px;
    }
    .item-advances .item-label { color: #6a1b9a; }
    .item-advances .item-value { color: #6a1b9a; }
    
    .item-base {
        background: #f5f5f5;
        border-right: 3px solid #9e9e9e;
        padding-right: 5px;
    }
    .item-base .item-label { color: #424242; }
    .item-base .item-value { color: #424242; }
    
    .item-net {
        background: #e8eaf6;
        border-right: 3px solid #3f51b5;
        padding-right: 5px;
        font-weight: bold;
    }
    .item-net .item-label { color: #1a237e; }
    .item-net .item-value { color: #1a237e; font-size: 10pt; }
    
    .color-indicator {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-left: 5px;
        vertical-align: middle;
    }
    .color-meals { background: #ff9800; }
    .color-penalties { background: #f44336; }
    .color-bonuses { background: #4caf50; }
    .color-allowances { background: #2196f3; }
    .color-advances { background: #9c27b0; }
    .color-base { background: #9e9e9e; }
    .color-net { background: #3f51b5; }
    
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
    
    .final-details-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 9pt;
    }
    .final-details-table th {
        padding: 6px;
        text-align: center;
        font-weight: bold;
        border: 1px solid #ddd;
    }
    .final-details-table th.lyd-header {
        background: #4caf50;
        color: white;
    }
    .final-details-table th.usd-header {
        background: #2196f3;
        color: white;
    }
    .final-details-table td {
        padding: 5px 8px;
        text-align: center;
        border: 1px solid #ddd;
    }
    .final-details-table .lyd-row {
        background: #f1f8e9;
    }
    .final-details-table .usd-row {
        background: #e3f2fd;
    }
    .final-details-table .total-row {
        background: #fff3e0;
        font-weight: bold;
        font-size: 10pt;
    }
    .final-details-table .label-cell {
        font-weight: bold;
        text-align: right;
        padding-right: 10px;
    }
    .final-details-table .amount-cell {
        font-weight: bold;
    }
    .final-details-table .meals-color { color: #e65100; }
    .final-details-table .penalties-color { color: #c62828; }
    .final-details-table .bonuses-color { color: #2e7d32; }
    .final-details-table .allowances-color { color: #0d47a1; }
    .final-details-table .advances-color { color: #6a1b9a; }
    .final-details-table .base-color { color: #424242; }
    .final-details-table .net-color { color: #1a237e; }
    
    .final-total-summary {
        padding: 10px;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        border-radius: 5px;
        text-align: center;
        color: white;
        font-size: 10pt;
        margin-top: 15px;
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
    
    @media (max-width: 768px) {
        .currencies-row {
            flex-direction: column;
        }
    }
</style>

@php
    use Carbon\Carbon;
    
    // تعريف المتغيرات الأساسية من $summaryData
    $activeProjectCount = $summaryData['totals']['projects_count'] ?? 0;
    $totalEmployees = $summaryData['totals']['total_employees'] ?? 0;
    
    // ========== إجماليات الدينار الليبي (LYD) ==========
    $totalLYDAllProjects = $summaryData['totals']['total_lyd_net'] ?? 0;
    $totalLYDBase = $summaryData['totals']['total_lyd_base'] ?? 0;
    $totalLYDPenalties = $summaryData['totals']['total_lyd_penalties'] ?? 0;
    $totalLYDBonuses = $summaryData['totals']['total_lyd_bonuses'] ?? 0;
    $totalLYDAllowances = $summaryData['totals']['total_lyd_allowances'] ?? 0;
    $totalLYDAdvances = $summaryData['totals']['total_lyd_advances'] ?? 0;
    $totalLYDMeals = $summaryData['totals']['total_lyd_meals'] ?? 0;
    
    // ========== إجماليات الدولار الأمريكي (USD) ==========
    $totalUSDAllProjects = $summaryData['totals']['total_usd_net'] ?? 0;
    $totalUSDBase = $summaryData['totals']['total_usd_base'] ?? 0;
    $totalUSDPenalties = $summaryData['totals']['total_usd_penalties'] ?? 0;
    $totalUSDBonuses = $summaryData['totals']['total_usd_bonuses'] ?? 0;
    $totalUSDAllowances = $summaryData['totals']['total_usd_allowances'] ?? 0;
    $totalUSDAdvances = $summaryData['totals']['total_usd_advances'] ?? 0;
    $totalUSDMeals = $summaryData['totals']['total_usd_meals'] ?? 0;
    $totalUSDUnconverted = $summaryData['totals']['total_usd_unconverted'] ?? 0;
    
    // ========== الإجماليات النهائية المحولة ==========
    $finalTotal = $summaryData['totals']['final_net'] ?? 0;
    $finalBase = $summaryData['totals']['final_base'] ?? 0;
    $finalPenalties = $summaryData['totals']['final_penalties'] ?? 0;
    $finalBonuses = $summaryData['totals']['final_bonuses'] ?? 0;
    $finalAllowances = $summaryData['totals']['final_allowances'] ?? 0;
    $finalAdvances = $summaryData['totals']['final_advances'] ?? 0;
    $finalMeals = $summaryData['totals']['final_meals'] ?? 0;
    
    // حساب إجمالي الدولار المحول (قبل التحويل) - لعرضه في التقارير
    $totalUSDConverted = 0;
    if (!empty($summaryData['projects'])) {
        foreach ($summaryData['projects'] as $project) {
            if (($project['has_exchange_rate'] ?? false) && ($project['exchange_rate'] ?? 0) > 0) {
                $totalUSDConverted += ($project['usd_net'] ?? 0);
            }
        }
    }
@endphp

@can('عرض المرتبات')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-lg rounded-3">
        <div class="card-header bg-primary text-white rounded-top">
            <h4 class="mb-0 text-center fw-bold">
                <i class="fas fa-building me-2"></i>إجمالي المرتبات المعتمدة
            </h4>
            <p class="mb-0 text-center mt-2">
                {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }} 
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
                            <small class="text-muted d-block mb-1">الشهر</small>
                            <strong>{{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box usd-box p-3 text-center">
                            <small class="text-muted d-block mb-1">دولار غير محول</small>
                            <strong>{{ number_format($totalUSDUnconverted, 2) }} USD</strong>
                        </div>
                    </div>
                </div>
            </div>

            @if($totalUSDUnconverted > 0)
            <div class="warning-box no-print">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>تحذير هام:</strong>
                <br>
                يوجد <strong>{{ number_format($totalUSDUnconverted, 2) }} دولار أمريكي</strong> بدون سعر صرف محدد
                <br>
                <small>هذه المبالغ <strong>لم يتم تحويلها</strong> إلى الدينار الليبي وتظهر كما هي</small>
            </div>
            @endif

            <!-- أزرار التحكم -->
            <div class="text-end no-print mb-3">
                <button type="button" class="btn btn-success btn-lg px-4" onclick="printProjectsSummary()">
                    <i class="fas fa-print me-2"></i>طباعة التقرير
                </button>
                
                <a href="{{ route('approved.payroll.select') }}" class="btn btn-secondary btn-lg px-4 ms-2">
                    <i class="fas fa-arrow-right me-2"></i>العودة للاختيار
                </a>
            </div>

            <!-- شبكة المشاريع -->
            @if($activeProjectCount > 0 && !empty($summaryData['projects']))
                <div class="projects-grid">
                    @php
                        $projectPairs = array_chunk($summaryData['projects'], 2, true);
                    @endphp

                    @foreach($projectPairs as $pair)
                    <div class="row" style="display: table; width: 100%; table-layout: fixed; margin-bottom: 8px;">
                        @foreach($pair as $projectId => $project)
                        <div class="col" style="display: table-cell; vertical-align: top; padding: 0 4px;">
                            <div class="project-card">
                                <div class="card-header">
                                    <div style="display: inline-flex; align-items: center; gap: 10px; width: 100%;">
                                        <div style="flex: 1;">
                                            {{ $project['name'] }} ({{ $project['employee_count'] }} موظف)
                                        </div>
                                        <div class="no-print">
                                            <a href="{{ route('payroll.approval.preview', ['project' => $projectId, 'month' => $month]) }}" 
                                               class="btn btn-xs btn-outline-info" 
                                               target="_blank"
                                               title="معاينة المشروع"
                                               style="padding: 1px 6px;">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    @php
                                        $hasUSD = ($project['usd_net'] ?? 0) != 0;
                                        $hasLYD = ($project['lyd_net'] ?? 0) != 0;
                                        $lydNet = $project['lyd_net'] ?? 0;
                                        $usdNet = $project['usd_net'] ?? 0;
                                        $hasExchangeRate = ($project['has_exchange_rate'] ?? false) && ($project['exchange_rate'] ?? 0) > 0;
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
                                                    'base' => ['label' => 'المرتب الأساسي', 'value' => $project['lyd_base'] ?? 0, 'class' => 'item-base', 'color' => 'base'],
                                                    'penalties' => ['label' => 'الخصومات', 'value' => $project['lyd_penalties'] ?? 0, 'class' => 'item-penalties', 'color' => 'penalties'],
                                                    'bonuses' => ['label' => 'المكافآت', 'value' => $project['lyd_bonuses'] ?? 0, 'class' => 'item-bonuses', 'color' => 'bonuses'],
                                                    'allowances' => ['label' => 'العلاوات', 'value' => $project['lyd_allowances'] ?? 0, 'class' => 'item-allowances', 'color' => 'allowances'],
                                                    'advances' => ['label' => 'السلف', 'value' => $project['lyd_advances'] ?? 0, 'class' => 'item-advances', 'color' => 'advances'],
                                                    'meals' => ['label' => 'الإعاشة', 'value' => $project['lyd_meals'] ?? 0, 'class' => 'item-meals', 'color' => 'meals'],
                                                    'net' => ['label' => 'المرتب الصافي', 'value' => $project['lyd_net'] ?? 0, 'class' => 'item-net', 'color' => 'net']
                                                ];
                                            @endphp
                                            
                                            @foreach($lydItems as $key => $item)
                                                @if($item['value'] != 0)
                                                <div class="item-row {{ $item['class'] }}">
                                                    <div class="item-label">
                                                        <span class="color-indicator color-{{ $item['color'] }}"></span>
                                                        {{ $item['label'] }}
                                                    </div>
                                                    <div class="item-value">{{ number_format($item['value'], 2) }} LYD</div>
                                                </div>
                                                @endif
                                            @endforeach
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
                                                    'base' => ['label' => 'المرتب الأساسي', 'value' => $project['usd_base'] ?? 0, 'class' => 'item-base', 'color' => 'base'],
                                                    'penalties' => ['label' => 'الخصومات', 'value' => $project['usd_penalties'] ?? 0, 'class' => 'item-penalties', 'color' => 'penalties'],
                                                    'bonuses' => ['label' => 'المكافآت', 'value' => $project['usd_bonuses'] ?? 0, 'class' => 'item-bonuses', 'color' => 'bonuses'],
                                                    'allowances' => ['label' => 'العلاوات', 'value' => $project['usd_allowances'] ?? 0, 'class' => 'item-allowances', 'color' => 'allowances'],
                                                    'advances' => ['label' => 'السلف', 'value' => $project['usd_advances'] ?? 0, 'class' => 'item-advances', 'color' => 'advances'],
                                                    'meals' => ['label' => 'الإعاشة', 'value' => $project['usd_meals'] ?? 0, 'class' => 'item-meals', 'color' => 'meals'],
                                                    'net' => ['label' => 'المرتب الصافي', 'value' => $project['usd_net'] ?? 0, 'class' => 'item-net', 'color' => 'net']
                                                ];
                                            @endphp
                                            
                                            @foreach($usdItems as $key => $item)
                                                @if($item['value'] != 0)
                                                <div class="item-row {{ $item['class'] }}">
                                                    <div class="item-label">
                                                        <span class="color-indicator color-{{ $item['color'] }}"></span>
                                                        {{ $item['label'] }}
                                                    </div>
                                                    <div class="item-value">
                                                        <div>{{ number_format($item['value'], 2) }} USD</div>
                                                        @if($hasExchangeRate && $item['value'] != 0)
                                                        <div style="color: #1565c0; font-size: 7pt;">
                                                            ({{ number_format($item['value'] * $project['exchange_rate'], 2) }} LYD)
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <!-- إجمالي المشروع -->
                                    <div class="project-total project-total-correct">
                                        @php
                                            $hasAnyMeals = ($project['lyd_meals'] ?? 0) > 0 || ($project['usd_meals'] ?? 0) > 0;
                                            $hasAnyPenalties = ($project['lyd_penalties'] ?? 0) > 0 || ($project['usd_penalties'] ?? 0) > 0;
                                            $hasAnyBonuses = ($project['lyd_bonuses'] ?? 0) > 0 || ($project['usd_bonuses'] ?? 0) > 0;
                                            $hasAnyAllowances = ($project['lyd_allowances'] ?? 0) > 0 || ($project['usd_allowances'] ?? 0) > 0;
                                            $hasAnyAdvances = ($project['lyd_advances'] ?? 0) > 0 || ($project['usd_advances'] ?? 0) > 0;
                                        @endphp
                                        
                                        <div style="font-weight: bold; font-size: 9.5pt; color: #155724; text-align: center;">
                                            @if($hasExchangeRate && $usdNet != 0)
                                                {{ number_format($lydNet + ($usdNet * $project['exchange_rate']), 2) }} LYD
                                            @elseif($usdNet != 0 && $lydNet != 0)
                                                {{ number_format($lydNet, 2) }} LYD + {{ number_format($usdNet, 2) }} USD
                                            @elseif($usdNet != 0)
                                                {{ number_format($usdNet, 2) }} USD
                                            @else
                                                {{ number_format($lydNet, 2) }} LYD
                                            @endif
                                        </div>
                                        
                                        <!-- عرض التفاصيل الإضافية فقط إذا كانت موجودة -->
                                        <div style="font-size: 7pt; color: #0c5460; text-align: center; margin-top: 2px;">
                                            @if($hasAnyMeals)
                                                <div style="color: #e65100; font-weight: bold;">
                                                    🍽️ الإعاشة: 
                                                    @if($hasExchangeRate && ($project['usd_meals'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_meals'] ?? 0) + (($project['usd_meals'] ?? 0) * $project['exchange_rate']), 2) }} LYD
                                                    @elseif(($project['lyd_meals'] ?? 0) > 0 && ($project['usd_meals'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_meals'] ?? 0), 2) }} LYD + {{ number_format(($project['usd_meals'] ?? 0), 2) }} USD
                                                    @elseif(($project['lyd_meals'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_meals'] ?? 0), 2) }} LYD
                                                    @elseif(($project['usd_meals'] ?? 0) > 0)
                                                        {{ number_format(($project['usd_meals'] ?? 0), 2) }} USD
                                                    @endif
                                                </div>
                                            @endif
                                            @if($hasAnyPenalties)
                                                <div style="color: #c62828; font-weight: bold;">
                                                    ⚠️ الخصومات: 
                                                    @if($hasExchangeRate && ($project['usd_penalties'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_penalties'] ?? 0) + (($project['usd_penalties'] ?? 0) * $project['exchange_rate']), 2) }} LYD
                                                    @elseif(($project['lyd_penalties'] ?? 0) > 0 && ($project['usd_penalties'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_penalties'] ?? 0), 2) }} LYD + {{ number_format(($project['usd_penalties'] ?? 0), 2) }} USD
                                                    @elseif(($project['lyd_penalties'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_penalties'] ?? 0), 2) }} LYD
                                                    @elseif(($project['usd_penalties'] ?? 0) > 0)
                                                        {{ number_format(($project['usd_penalties'] ?? 0), 2) }} USD
                                                    @endif
                                                </div>
                                            @endif
                                            @if($hasAnyBonuses)
                                                <div style="color: #2e7d32; font-weight: bold;">
                                                    ⭐ المكافآت: 
                                                    @if($hasExchangeRate && ($project['usd_bonuses'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_bonuses'] ?? 0) + (($project['usd_bonuses'] ?? 0) * $project['exchange_rate']), 2) }} LYD
                                                    @elseif(($project['lyd_bonuses'] ?? 0) > 0 && ($project['usd_bonuses'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_bonuses'] ?? 0), 2) }} LYD + {{ number_format(($project['usd_bonuses'] ?? 0), 2) }} USD
                                                    @elseif(($project['lyd_bonuses'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_bonuses'] ?? 0), 2) }} LYD
                                                    @elseif(($project['usd_bonuses'] ?? 0) > 0)
                                                        {{ number_format(($project['usd_bonuses'] ?? 0), 2) }} USD
                                                    @endif
                                                </div>
                                            @endif
                                            @if($hasAnyAllowances)
                                                <div style="color: #0d47a1; font-weight: bold;">
                                                    🔹 العلاوات: 
                                                    @if($hasExchangeRate && ($project['usd_allowances'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_allowances'] ?? 0) + (($project['usd_allowances'] ?? 0) * $project['exchange_rate']), 2) }} LYD
                                                    @elseif(($project['lyd_allowances'] ?? 0) > 0 && ($project['usd_allowances'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_allowances'] ?? 0), 2) }} LYD + {{ number_format(($project['usd_allowances'] ?? 0), 2) }} USD
                                                    @elseif(($project['lyd_allowances'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_allowances'] ?? 0), 2) }} LYD
                                                    @elseif(($project['usd_allowances'] ?? 0) > 0)
                                                        {{ number_format(($project['usd_allowances'] ?? 0), 2) }} USD
                                                    @endif
                                                </div>
                                            @endif
                                            @if($hasAnyAdvances)
                                                <div style="color: #6a1b9a; font-weight: bold;">
                                                    🔸 السلف: 
                                                    @if($hasExchangeRate && ($project['usd_advances'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_advances'] ?? 0) + (($project['usd_advances'] ?? 0) * $project['exchange_rate']), 2) }} LYD
                                                    @elseif(($project['lyd_advances'] ?? 0) > 0 && ($project['usd_advances'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_advances'] ?? 0), 2) }} LYD + {{ number_format(($project['usd_advances'] ?? 0), 2) }} USD
                                                    @elseif(($project['lyd_advances'] ?? 0) > 0)
                                                        {{ number_format(($project['lyd_advances'] ?? 0), 2) }} LYD
                                                    @elseif(($project['usd_advances'] ?? 0) > 0)
                                                        {{ number_format(($project['usd_advances'] ?? 0), 2) }} USD
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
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

                <!-- ============================================================ -->
                <!-- الإجماليات النهائية - بعمودين منفصلين (LYD و USD) -->
                <!-- ============================================================ -->
                <div class="final-totals-container">
                    <div class="final-totals-header">
                        📊 الإجمالي النهائي لجميع المشاريع
                    </div>
                    
                    <table class="final-details-table">
                        <thead>
                            <tr>
                                <th style="width: 20%;">العنصر</th>
                                <th style="width: 40%;" class="lyd-header">الدينار الليبي (LYD)</th>
                                <th style="width: 40%;" class="usd-header">الدولار الأمريكي (USD)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- المرتب الأساسي -->
                            <tr class="lyd-row">
                                <td class="label-cell base-color">المرتب الأساسي</td>
                                <td class="amount-cell base-color">{{ number_format($totalLYDBase, 2) }}</td>
                                <td class="amount-cell base-color">{{ number_format($totalUSDBase, 2) }}</td>
                            </tr>
                            
                            <!-- الخصومات -->
                            <tr class="usd-row">
                                <td class="label-cell penalties-color">⚠️ الخصومات</td>
                                <td class="amount-cell penalties-color">{{ number_format($totalLYDPenalties, 2) }}</td>
                                <td class="amount-cell penalties-color">{{ number_format($totalUSDPenalties, 2) }}</td>
                            </tr>
                            
                            <!-- المكافآت -->
                            <tr class="lyd-row">
                                <td class="label-cell bonuses-color">⭐ المكافآت</td>
                                <td class="amount-cell bonuses-color">{{ number_format($totalLYDBonuses, 2) }}</td>
                                <td class="amount-cell bonuses-color">{{ number_format($totalUSDBonuses, 2) }}</td>
                            </tr>
                            
                            <!-- العلاوات - تظهر فقط إذا كانت > 0 -->
                            @if($totalLYDAllowances > 0 || $totalUSDAllowances > 0)
                            <tr class="usd-row">
                                <td class="label-cell allowances-color">🔹 العلاوات</td>
                                <td class="amount-cell allowances-color">{{ number_format($totalLYDAllowances, 2) }}</td>
                                <td class="amount-cell allowances-color">{{ number_format($totalUSDAllowances, 2) }}</td>
                            </tr>
                            @endif
                            
                            <!-- السلف - تظهر فقط إذا كانت > 0 -->
                            @if($totalLYDAdvances > 0 || $totalUSDAdvances > 0)
                            <tr class="lyd-row">
                                <td class="label-cell advances-color">🔸 السلف</td>
                                <td class="amount-cell advances-color">{{ number_format($totalLYDAdvances, 2) }}</td>
                                <td class="amount-cell advances-color">{{ number_format($totalUSDAdvances, 2) }}</td>
                            </tr>
                            @endif
                            
                            <!-- الإعاشة -->
                            <tr class="usd-row">
                                <td class="label-cell meals-color">🍽️ الإعاشة</td>
                                <td class="amount-cell meals-color">{{ number_format($totalLYDMeals, 2) }}</td>
                                <td class="amount-cell meals-color">{{ number_format($totalUSDMeals, 2) }}</td>
                            </tr>
                            
                            <!-- المجموع الكلي -->
                            <tr class="total-row">
                                <td class="label-cell net-color" style="font-size: 10pt;">📌 المجموع الكلي</td>
                                <td class="amount-cell net-color" style="font-size: 11pt;">{{ number_format($totalLYDAllProjects, 2) }}</td>
                                <td class="amount-cell net-color" style="font-size: 11pt;">{{ number_format($totalUSDAllProjects, 2) }}</td>
                            </tr>
                            
                            <!-- تنبيه الدولار غير المحول -->
                            @if($totalUSDUnconverted > 0)
                            <tr>
                                <td colspan="3" style="text-align: center; background: #fff3e0; color: #e65100; font-weight: bold; font-size: 8pt; padding: 4px;">
                                    ⚠️ يوجد {{ number_format($totalUSDUnconverted, 2) }} دولار غير محول (بدون سعر صرف)
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    
                    <!-- ملخص سريع -->
                    <div class="final-total-summary">
                        <div style="font-weight: bold; margin-bottom: 5px;">📌 ملخص الإجماليات</div>
                        <div style="font-size: 10pt; color: #ffcc80; display: flex; flex-wrap: wrap; gap: 15px; justify-content: center;">
                            <span>💰 إجمالي الدينار: {{ number_format($totalLYDAllProjects, 2) }} LYD</span>
                            <span>💵 إجمالي الدولار: {{ number_format($totalUSDAllProjects, 2) }} USD</span>
                            @if($totalUSDUnconverted > 0)
                            <span style="color: #ffeb3b;">⚠️ دولار غير محول: {{ number_format($totalUSDUnconverted, 2) }} USD</span>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- ============================================================ -->
                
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

<!-- ============================================================ -->
<!-- قسم الطباعة -->
<!-- ============================================================ -->
<div id="print-projects-summary" class="d-none print-section">
    <div class="report-header">
        @if(file_exists(public_path('/img/logoo.jpg')))
        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
        @endif
        <h2>{{ config('app.company_name', 'الشركة') }}</h2>
        <h4>تقرير إجمالي المرتبات المعتمدة</h4>
        <p>الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
        <p>
            <strong>عدد المشاريع:</strong> {{ $activeProjectCount }} | 
            <strong>إجمالي الموظفين:</strong> {{ $totalEmployees }}
        </p>
        @if($totalUSDUnconverted > 0)
        <p style="color: #e65100; font-weight: bold; font-size: 9pt;">
            ⚠️ يوجد {{ number_format($totalUSDUnconverted, 2) }} دولار غير محول (بدون سعر صرف)
        </p>
        @endif
    </div>

    <!-- شبكة المشاريع في الطباعة -->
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
                $hasExchangeRate = ($project['has_exchange_rate'] ?? false) && ($project['exchange_rate'] ?? 0) > 0;
                $lydMeals = $project['lyd_meals'] ?? 0;
                $usdMeals = $project['usd_meals'] ?? 0;
                $lydPenalties = $project['lyd_penalties'] ?? 0;
                $usdPenalties = $project['usd_penalties'] ?? 0;
                $lydBonuses = $project['lyd_bonuses'] ?? 0;
                $usdBonuses = $project['usd_bonuses'] ?? 0;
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
                                        'base' => ['label' => 'المرتب الأساسي', 'value' => $project['lyd_base'] ?? 0, 'color' => '#9e9e9e'],
                                        'penalties' => ['label' => 'الخصومات', 'value' => $project['lyd_penalties'] ?? 0, 'color' => '#f44336'],
                                        'bonuses' => ['label' => 'المكافآت', 'value' => $project['lyd_bonuses'] ?? 0, 'color' => '#4caf50'],
                                        'allowances' => ['label' => 'العلاوات', 'value' => $project['lyd_allowances'] ?? 0, 'color' => '#2196f3'],
                                        'advances' => ['label' => 'السلف', 'value' => $project['lyd_advances'] ?? 0, 'color' => '#9c27b0'],
                                        'meals' => ['label' => 'الإعاشة', 'value' => $project['lyd_meals'] ?? 0, 'color' => '#ff9800'],
                                        'net' => ['label' => 'المرتب الصافي', 'value' => $project['lyd_net'] ?? 0, 'color' => '#3f51b5']
                                    ];
                                @endphp
                                
                                @foreach($lydItems as $key => $item)
                                    @if($item['value'] != 0)
                                    <div style="display: flex; justify-content: space-between; margin: 1px 0; padding: 1px 2px; border-radius: 2px; border-right: 2px solid {{ $item['color'] }}; background: {{ $key == 'penalties' ? '#ffebee' : ($key == 'bonuses' ? '#e8f5e9' : ($key == 'meals' ? '#fff8e1' : ($key == 'net' ? '#e8eaf6' : 'transparent'))) }};">
                                        <div style="font-weight: 600; color: {{ $item['color'] }}; font-size: 7pt;">{{ $item['label'] }}</div>
                                        <div style="font-weight: bold; color: {{ $item['color'] }}; font-size: 7.5pt; text-align: left;">
                                            {{ number_format($item['value'], 2) }} LYD
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            @endif
                            
                            <!-- قسم الدولار الأمريكي -->
                            @if($hasUSD)
                            <div style="flex: 1; padding: 4px; background: #e3f2fd; border: 1px solid #2196f3; border-radius: 3px;">
                                <div style="font-weight: bold; font-size: 8pt; background: #2196f3; color: white; text-align: center; padding: 1px; border-radius: 2px; margin-bottom: 2px;">
                                    الدولار الأمريكي (USD)
                                </div>
                                
                                @php
                                    $usdItems = [
                                        'base' => ['label' => 'المرتب الأساسي', 'value' => $project['usd_base'] ?? 0, 'color' => '#9e9e9e'],
                                        'penalties' => ['label' => 'الخصومات', 'value' => $project['usd_penalties'] ?? 0, 'color' => '#f44336'],
                                        'bonuses' => ['label' => 'المكافآت', 'value' => $project['usd_bonuses'] ?? 0, 'color' => '#4caf50'],
                                        'allowances' => ['label' => 'العلاوات', 'value' => $project['usd_allowances'] ?? 0, 'color' => '#2196f3'],
                                        'advances' => ['label' => 'السلف', 'value' => $project['usd_advances'] ?? 0, 'color' => '#9c27b0'],
                                        'meals' => ['label' => 'الإعاشة', 'value' => $project['usd_meals'] ?? 0, 'color' => '#ff9800'],
                                        'net' => ['label' => 'المرتب الصافي', 'value' => $project['usd_net'] ?? 0, 'color' => '#3f51b5']
                                    ];
                                @endphp
                                
                                @foreach($usdItems as $key => $item)
                                    @if($item['value'] != 0)
                                    <div style="display: flex; justify-content: space-between; margin: 1px 0; padding: 1px 2px; border-radius: 2px; border-right: 2px solid {{ $item['color'] }}; background: {{ $key == 'penalties' ? '#ffebee' : ($key == 'bonuses' ? '#e8f5e9' : ($key == 'meals' ? '#fff8e1' : ($key == 'net' ? '#e8eaf6' : 'transparent'))) }};">
                                        <div style="font-weight: 600; color: {{ $item['color'] }}; font-size: 7pt;">{{ $item['label'] }}</div>
                                        <div style="font-weight: bold; color: {{ $item['color'] }}; font-size: 7.5pt; text-align: left;">
                                            <div>{{ number_format($item['value'], 2) }} USD</div>
                                            @if($hasExchangeRate && $item['value'] != 0)
                                            <div style="color: #1565c0; font-size: 6pt;">
                                                ({{ number_format($item['value'] * $project['exchange_rate'], 2) }} LYD)
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            @endif
                        </div>
                        
                        <!-- إجمالي المشروع -->
                        @if($lydNet != 0 || $usdNet != 0)
                        <div style="margin-top: 6px; padding: 4px; background: #d4edda; border: 1px solid #28a745; border-radius: 3px; text-align: center;">
                            @if($hasExchangeRate && $usdNet != 0)
                                <div style="font-weight: bold; font-size: 9pt; color: #155724;">
                                    {{ number_format($lydNet + ($usdNet * $project['exchange_rate']), 2) }} LYD
                                </div>
                            @elseif($usdNet != 0 && $lydNet != 0)
                                <div style="font-weight: bold; font-size: 9pt; color: #155724;">
                                    {{ number_format($lydNet, 2) }} LYD + {{ number_format($usdNet, 2) }} USD
                                </div>
                            @elseif($usdNet != 0)
                                <div style="font-weight: bold; font-size: 9pt; color: #155724;">
                                    {{ number_format($usdNet, 2) }} USD
                                </div>
                            @else
                                <div style="font-weight: bold; font-size: 9pt; color: #155724;">
                                    {{ number_format($lydNet, 2) }} LYD
                                </div>
                            @endif
                            
                            <!-- التفاصيل الإضافية -->
                            <div style="font-size: 6pt; margin-top: 2px;">
                                @if($lydMeals > 0 || $usdMeals > 0)
                                <div style="color: #e65100;">🍽️ الإعاشة: 
                                    @if($hasExchangeRate && $usdMeals > 0)
                                        {{ number_format($lydMeals + ($usdMeals * $project['exchange_rate']), 2) }} LYD
                                    @elseif($lydMeals > 0 && $usdMeals > 0)
                                        {{ number_format($lydMeals, 2) }} LYD + {{ number_format($usdMeals, 2) }} USD
                                    @elseif($lydMeals > 0)
                                        {{ number_format($lydMeals, 2) }} LYD
                                    @elseif($usdMeals > 0)
                                        {{ number_format($usdMeals, 2) }} USD
                                    @endif
                                </div>
                                @endif
                                @if($lydPenalties > 0 || $usdPenalties > 0)
                                <div style="color: #c62828;">⚠️ الخصومات: 
                                    @if($hasExchangeRate && $usdPenalties > 0)
                                        {{ number_format($lydPenalties + ($usdPenalties * $project['exchange_rate']), 2) }} LYD
                                    @elseif($lydPenalties > 0 && $usdPenalties > 0)
                                        {{ number_format($lydPenalties, 2) }} LYD + {{ number_format($usdPenalties, 2) }} USD
                                    @elseif($lydPenalties > 0)
                                        {{ number_format($lydPenalties, 2) }} LYD
                                    @elseif($usdPenalties > 0)
                                        {{ number_format($usdPenalties, 2) }} USD
                                    @endif
                                </div>
                                @endif
                                @if($lydBonuses > 0 || $usdBonuses > 0)
                                <div style="color: #2e7d32;">⭐ المكافآت: 
                                    @if($hasExchangeRate && $usdBonuses > 0)
                                        {{ number_format($lydBonuses + ($usdBonuses * $project['exchange_rate']), 2) }} LYD
                                    @elseif($lydBonuses > 0 && $usdBonuses > 0)
                                        {{ number_format($lydBonuses, 2) }} LYD + {{ number_format($usdBonuses, 2) }} USD
                                    @elseif($lydBonuses > 0)
                                        {{ number_format($lydBonuses, 2) }} LYD
                                    @elseif($usdBonuses > 0)
                                        {{ number_format($usdBonuses, 2) }} USD
                                    @endif
                                </div>
                                @endif
                            </div>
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

    <!-- الإجماليات في الطباعة - بعمودين -->
    <div style="margin-top: 20px; padding: 10px; background: #f5f5f5; border: 1px solid #ccc; border-radius: 5px; page-break-inside: avoid;">
        <div style="text-align: center; font-weight: bold; font-size: 10pt; margin-bottom: 10px; color: #37474f;">
            📊 الإجمالي النهائي لجميع المشاريع
        </div>
        
        <table style="width: 100%; border-collapse: collapse; font-size: 8pt;">
            <thead>
                <tr>
                    <th style="padding: 4px; text-align: center; border: 1px solid #ddd; background: #37474f; color: white;">العنصر</th>
                    <th style="padding: 4px; text-align: center; border: 1px solid #ddd; background: #4caf50; color: white;">الدينار (LYD)</th>
                    <th style="padding: 4px; text-align: center; border: 1px solid #ddd; background: #2196f3; color: white;">الدولار (USD)</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background: #f5f5f5;">
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #424242; font-weight: bold;">المرتب الأساسي</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #424242;">{{ number_format($totalLYDBase, 2) }}</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #424242;">{{ number_format($totalUSDBase, 2) }}</td>
                </tr>
                <tr style="background: #ffebee;">
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #c62828; font-weight: bold;">⚠️ الخصومات</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #c62828;">{{ number_format($totalLYDPenalties, 2) }}</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #c62828;">{{ number_format($totalUSDPenalties, 2) }}</td>
                </tr>
                <tr style="background: #e8f5e9;">
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #2e7d32; font-weight: bold;">⭐ المكافآت</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #2e7d32;">{{ number_format($totalLYDBonuses, 2) }}</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #2e7d32;">{{ number_format($totalUSDBonuses, 2) }}</td>
                </tr>
                @if($totalLYDAllowances > 0 || $totalUSDAllowances > 0)
                <tr style="background: #e3f2fd;">
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #0d47a1; font-weight: bold;">🔹 العلاوات</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #0d47a1;">{{ number_format($totalLYDAllowances, 2) }}</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #0d47a1;">{{ number_format($totalUSDAllowances, 2) }}</td>
                </tr>
                @endif
                @if($totalLYDAdvances > 0 || $totalUSDAdvances > 0)
                <tr style="background: #f3e5f5;">
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #6a1b9a; font-weight: bold;">🔸 السلف</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #6a1b9a;">{{ number_format($totalLYDAdvances, 2) }}</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #6a1b9a;">{{ number_format($totalUSDAdvances, 2) }}</td>
                </tr>
                @endif
                <tr style="background: #fff8e1;">
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #e65100; font-weight: bold;">🍽️ الإعاشة</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #e65100;">{{ number_format($totalLYDMeals, 2) }}</td>
                    <td style="padding: 3px; text-align: center; border: 1px solid #ddd; color: #e65100;">{{ number_format($totalUSDMeals, 2) }}</td>
                </tr>
                <tr style="background: #fff3e0; font-weight: bold; font-size: 10pt;">
                    <td style="padding: 4px; text-align: center; border: 1px solid #ddd; color: #1a237e;">📌 المجموع الكلي</td>
                    <td style="padding: 4px; text-align: center; border: 1px solid #ddd; color: #1a237e;">{{ number_format($totalLYDAllProjects, 2) }}</td>
                    <td style="padding: 4px; text-align: center; border: 1px solid #ddd; color: #1a237e;">{{ number_format($totalUSDAllProjects, 2) }}</td>
                </tr>
            </tbody>
        </table>
        
        @if($totalUSDUnconverted > 0)
        <div style="margin-top: 8px; padding: 4px; background: #fff3e0; color: #e65100; font-weight: bold; font-size: 8pt; text-align: center; border-radius: 3px;">
            ⚠️ يوجد {{ number_format($totalUSDUnconverted, 2) }} دولار غير محول (بدون سعر صرف)
        </div>
        @endif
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
        <p>تم الإنشاء: {{ now()->format('Y-m-d H:i') }} | {{ config('app.name', 'نظام الرواتب') }} | {{ Auth::user()->name ?? 'مستخدم' }}</p>
    </div>
</div>

@endcan

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function printProjectsSummary() {
    const content = document.getElementById('print-projects-summary').innerHTML;
    const win = window.open('', '_blank', 'width=1000,height=700');
    win.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="utf-8">
            <title>إجمالي المرتبات المعتمدة - {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</title>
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

                .project-block {
                    page-break-inside: avoid;
                    margin-bottom: 15px;
                }

                .project-cell {
                    display: table-cell;
                    vertical-align: top;
                    padding: 0 5px;
                    width: 50%;
                }

                .project-row {
                    display: table;
                    width: 100%;
                    table-layout: fixed;
                }

                .last-project-row {
                    page-break-before: auto;
                }

                .signatures-row {
                    page-break-inside: avoid;
                }

                .totals-summary {
                    page-break-inside: avoid;
                }

                table {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                @media print {
                    body {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    
                    table {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                }
            </style>
        </head>
        <body>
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