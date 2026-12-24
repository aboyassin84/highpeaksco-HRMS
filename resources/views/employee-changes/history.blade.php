@extends('layouts.app')

@section('title', 'سجل تغييرات الموظفين')

@section('content')
@php
use Carbon\Carbon;
@endphp
<style>
    /* ======================================== */
    /* التصميم العام للشاشة (Screen) */
    /* ======================================== */
    @media screen {
        .print-only {
            display: none !important;
        }
        
        .change-badge {
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .change-salary { background: #e3f2fd; color: #1565c0; }
        .change-project { background: #e8f5e9; color: #2e7d32; }
        .change-department { background: #fff3e0; color: #e65100; }
        .change-jobtitle { background: #f3e5f5; color: #6a1b9a; }
        .change-termination { background: #ffebee; color: #c62828; }
        .change-return { background: #e0f2f1; color: #00695c; }
        .change-status { background: #e8eaf6; color: #283593; }
        .change-general { background: #eceff1; color: #455a64; }
        
        .history-table th {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: white;
            white-space: nowrap;
        }
        .history-table tr:hover {
            background-color: #f5f5f5;
        }
        
        .filter-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .reset-filter-btn {
            transition: all 0.3s ease;
        }
        .reset-filter-btn:hover {
            transform: rotate(180deg);
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 15px 10px;
            color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .stats-card h3 {
            font-size: 1.6rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stats-card small {
            font-size: 0.7rem;
            opacity: 0.9;
        }

        /* ⭐ تنسيق تنبيه التغييرات المتعددة */
        .multiple-changes-alert {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 12px;
            padding: 15px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .multiple-changes-alert:hover {
            background: #ffe69b;
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }
        .multiple-changes-alert .badge-count {
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 10px;
            font-weight: bold;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* ⭐⭐ أنماط إحصائيات الرواتب */
        .salary-stat-card {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            cursor: pointer;
        }
        
        .salary-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .salary-detail-card {
            transition: all 0.3s ease;
        }
        
        .salary-detail-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        /* ======================================== */
        /* أنماط Tom Select المخصصة */
        /* ======================================== */
        .ts-wrapper.multi .ts-control > div {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 20px;
            padding: 3px 12px;
            margin: 2px 3px;
        }
        .ts-wrapper.multi .ts-control > div .remove {
            color: white;
            opacity: 0.8;
        }
        .ts-wrapper.multi .ts-control > div .remove:hover {
            opacity: 1;
        }
        .ts-wrapper .ts-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 8px 12px;
            min-height: 45px;
        }
        .ts-wrapper .ts-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .ts-wrapper .dropdown-active .ts-control {
            border-radius: 10px 10px 0 0;
        }
        .ts-dropdown {
            border-radius: 0 0 10px 10px;
            border: 2px solid #667eea;
            border-top: none;
        }
        .ts-dropdown .option.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .ts-dropdown .option:hover {
            background: #f0f0ff;
        }
        .multi-select-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #555;
            margin-bottom: 5px;
        }
        .selected-count-badge {
            background: #667eea;
            color: white;
            border-radius: 20px;
            padding: 2px 12px;
            font-size: 0.75rem;
            margin-right: 8px;
        }
        .ts-control .item .badge-item {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
        }
    }

    /* ======================================== */
    /* التصميم الخاص بالطباعة (Print) - احترافي */
    /* ======================================== */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .print-only {
            display: block !important;
        }
        
        @page {
            size: A4 landscape;
            margin: 15mm 10mm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: white !important;
            font-family: 'Segoe UI', 'Cairo', 'Times New Roman', Arial, sans-serif !important;
            font-size: 10pt !important;
            color: #1a1a2e !important;
            direction: rtl !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .container {
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        
        .card-body {
            padding: 0 !important;
            width: 100% !important;
        }
        
        .print-header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #1a1a2e;
        }
        
        .print-header h1 {
            font-size: 24pt;
            margin: 0;
            color: #1a1a2e;
            font-weight: bold;
        }
        
        .print-header h3 {
            font-size: 14pt;
            margin: 8px 0;
            color: #2c3e50;
            font-weight: normal;
        }
        
        .print-header .report-date {
            margin-top: 10px;
            font-size: 9pt;
            color: #555;
        }
        
        .print-filter-info {
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #f5f5f5;
            border-radius: 8px;
            font-size: 9pt;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .print-filter-info span {
            margin-left: 20px;
        }
        
        .print-filter-info .filter-label {
            font-weight: bold;
            color: #1a1a2e;
        }
        
        .print-employee-info {
            margin-bottom: 20px;
            padding: 12px;
            border: 1px solid #1a1a2e;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .print-employee-info table {
            width: 100%;
            font-size: 10pt;
        }
        
        .print-employee-info td {
            padding: 5px 10px;
        }
        
        .print-employee-info .label {
            font-weight: bold;
            background: #e9ecef;
            width: 120px;
            border-radius: 5px;
        }
        
        .print-stats {
            margin-bottom: 25px;
        }
        
        .print-stats-title {
            background: #1a1a2e;
            color: white;
            padding: 10px 15px;
            font-weight: bold;
            font-size: 12pt;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        
        .print-stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding: 15px;
            background: #fafafa;
            border: 1px solid #e0e0e0;
            border-top: none;
            border-radius: 0 0 10px 10px;
        }
        
        .print-stat-item {
            flex: 1;
            min-width: 110px;
            padding: 12px 8px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        
        .print-stat-item.total { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .print-stat-item.salary { background: linear-gradient(135deg, #11998e, #38ef7d); color: white; }
        .print-stat-item.project { background: linear-gradient(135deg, #2196f3, #1976d2); color: white; }
        .print-stat-item.department { background: linear-gradient(135deg, #ff9800, #f57c00); color: white; }
        .print-stat-item.jobtitle { background: linear-gradient(135deg, #9c27b0, #7b1fa2); color: white; }
        .print-stat-item.status { background: linear-gradient(135deg, #607d8b, #455a64); color: white; }
        .print-stat-item.return { background: linear-gradient(135deg, #4caf50, #388e3c); color: white; }
        .print-stat-item.terminate { background: linear-gradient(135deg, #f44336, #d32f2f); color: white; }
        
        .print-stat-number {
            font-size: 22pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .print-stat-label {
            font-size: 8.5pt;
            opacity: 0.95;
        }
        
        .print-table {
            display: table !important;
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            float: none !important;
            clear: both !important;
            position: relative !important;
            right: 0 !important;
            left: 0 !important;
        }
        
        .print-table,
        .print-table thead,
        .print-table tbody,
        .print-table tr {
            width: 100% !important;
        }
        
        .print-table th {
            background: #1a1a2e !important;
            color: white !important;
            padding: 10px 6px;
            border: 1px solid #2c3e50;
            font-weight: bold;
            text-align: center;
        }
        
        .print-table td {
            padding: 7px 5px;
            border: 1px solid #ddd;
            text-align: center;
            vertical-align: middle;
        }
        
        .print-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .print-table .old-value {
            color: #c62828;
            font-size: 8.5pt;
        }
        
        .print-table .new-value {
            color: #2e7d32;
            font-weight: bold;
            font-size: 8.5pt;
        }
        
        .print-footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 7.5pt;
            text-align: center;
            color: #777;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
        }
        
        .print-table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .print-header, .print-employee-info, .print-stats, .print-salary-stats {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        /* ⭐⭐ أنماط طباعة إحصائيات الرواتب */
        .print-salary-stats {
            margin: 20px 0;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .print-salary-stats table {
            border-collapse: collapse;
            width: 100%;
        }
        
        .print-salary-stats td {
            border: 1px solid #ddd;
        }
    }
    
    /* ====== تنسيق الراتب المخفي (Blur + Dots) ====== */
    .salary-blurred {
        filter: blur(4px);
        -webkit-filter: blur(4px);
        -moz-filter: blur(4px);
        -o-filter: blur(4px);
        -ms-filter: blur(4px);
        display: inline-block;
        font-weight: bold;
        font-size: 14px;
        letter-spacing: 2px;
        color: #6c757d;
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        cursor: not-allowed;
        animation: blurPulse 3s ease-in-out infinite;
    }

    @keyframes blurPulse {
        0% { filter: blur(3px); opacity: 0.8; }
        50% { filter: blur(6px); opacity: 1; letter-spacing: 3px; }
        100% { filter: blur(3px); opacity: 0.8; }
    }

    .salary-blurred:hover {
        filter: blur(8px) !important;
        -webkit-filter: blur(8px) !important;
        transition: filter 0.3s ease;
    }

    .salary-hidden-lock {
        color: #dc3545;
        font-size: 0.85rem;
        margin-left: 3px;
    }
</style>

<!-- ============================================= -->
<!-- إضافة Tom Select CSS و JS -->
<!-- ============================================= -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <!-- رأس الصفحة (للشاشة) -->
        <div class="card-header text-white text-center py-3 no-print" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div style="width: 80px;"></div>
                <div>
                    <h4 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        سجل تغييرات الموظفين
                    </h4>
                    <p class="mb-0 mt-2 small opacity-75">
                        تاريخ التعديلات على الرواتب - المشاريع - الأقسام - المسميات - حالة العمل
                    </p>
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-sm btn-light rounded-pill">
                        <i class="fas fa-print me-1"></i> طباعة
                    </button>
                    <a href="{{ route('employee-changes.index') }}" class="btn btn-sm btn-light rounded-pill ms-2">
                        <i class="fas fa-arrow-left me-1"></i> رجوع
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4">
            
            <!-- ==================== رأس الطباعة ==================== -->
            <div class="print-header print-only">
                <h1>سجل تغييرات الموظفين</h1>
                <h3>{{ config('app.company_name', 'شركة المقاولات العربية') }}</h3>
                <div class="report-date">
                    تاريخ التقرير: {{ \Carbon\Carbon::now()->format('d/m/Y h:i A') }} | 
                    المستخدم: {{ Auth::user()->name }} |
                    عدد السجلات: {{ $changes->count() }}
                </div>
            </div>
            
            <!-- ==================== فلتر الطباعة ==================== -->
            <div class="print-filter-info print-only">
                <span><span class="filter-label">📌 المشروع:</span> 
                    @if($projectFilter && $projectFilter != 'all')
                        {{ $projects->where('id', $projectFilter)->first()->name ?? 'جميع المشاريع' }}
                    @else
                        جميع المشاريع
                    @endif
                </span>
                <span><span class="filter-label">📅 التاريخ:</span>
                    @if($dateFilter && $dateFilter != 'all')
                        @php
                            $parts = explode('-', $dateFilter);
                            $months = ['','يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
                        @endphp
                        {{ $months[(int)$parts[1]] . ' ' . $parts[0] }}
                    @else
                        جميع التواريخ
                    @endif
                </span>
                <span><span class="filter-label">🏷️ نوع التغيير:</span>
                    @if($typeFilter && $typeFilter != 'all')
                        {{ $changeTypes[$typeFilter] ?? 'جميع التغييرات' }}
                    @else
                        جميع التغييرات
                    @endif
                </span>
                <!-- إضافة المشاريع والأقسام المختارة للطباعة -->
                <span><span class="filter-label">🏗️ المشاريع المختارة:</span>
                    @if(!empty($selectedProjects) && count($selectedProjects) > 0)
                        {{ implode(' - ', $selectedProjects) }}
                    @else
                        جميع المشاريع
                    @endif
                </span>
                <span><span class="filter-label">🏢 الأقسام المختارة:</span>
                    @if(!empty($selectedDepartments) && count($selectedDepartments) > 0)
                        {{ implode(' - ', $selectedDepartments) }}
                    @else
                        جميع الأقسام
                    @endif
                </span>
            </div>
            
            <!-- ==================== معلومات الموظف (للشاشة) ==================== -->
            @if($selectedEmployee)
                <div class="alert alert-info text-center mb-4 no-print">
                    <i class="fas fa-user-circle fa-2x mb-2"></i>
                    <h5 class="mb-0">{{ $selectedEmployee->name }}</h5>
                    <small>{{ $selectedEmployee->job_number ?? 'EMP-' . $selectedEmployee->id }} | {{ $selectedEmployee->department->name ?? '-' }} | {{ $selectedEmployee->project->name ?? '-' }}</small>
                </div>
                
                <!-- ==================== معلومات الموظف (للطباعة) ==================== -->
                <div class="print-employee-info print-only">
                    <table style="width: 100%;">
                        <tr>
                            <td class="label">اسم الموظف:</td>
                            <td><strong>{{ $selectedEmployee->name }}</strong></td>
                            <td class="label">الرقم الوظيفي:</td>
                            <td>{{ $selectedEmployee->job_number ?? 'EMP-' . $selectedEmployee->id }}</td>
                        </tr>
                        <tr>
                            <td class="label">القسم:</td>
                            <td>{{ $selectedEmployee->department->name ?? '-' }}</td>
                            <td class="label">المشروع:</td>
                            <td>{{ $selectedEmployee->project->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">المسمى الوظيفي:</td>
                            <td>{{ $selectedEmployee->job_title ?? '-' }}</td>
                            <td class="label">الحالة:</td>
                            <td>{{ $selectedEmployee->is_active ? 'نشط' : 'غير نشط' }}</td>
                        </tr>
                    </table>
                </div>
            @endif
            
            <!-- ==================== ⭐ تنبيه التغييرات المتعددة لنفس الموظف في نفس الشهر ==================== -->
            @if(isset($duplicateChanges) && $duplicateChanges->count() > 0 && !$showSalaryStats)
                <div class="multiple-changes-alert mb-4 no-print" id="multipleChangesAlert" onclick="showDuplicateChangesModal()">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle text-warning fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">
                                    ⚠️ يوجد {{ $duplicateChanges->count() }} موظف لديه أكثر من تغيير في نفس الشهر
                                </h6>
                                <small class="text-muted">
                                    انقر هنا لعرض التفاصيل الكاملة
                                </small>
                            </div>
                        </div>
                        <span class="badge-count">{{ $duplicateChanges->count() }}</span>
                    </div>
                </div>
            @endif
            
            <!-- ==================== الفلاتر (للشاشة فقط) ==================== -->
            <div class="filter-section mb-4 no-print">
                <div class="filter-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-filter me-2 text-primary"></i>
                            فلاتر البحث
                        </h6>
                        <div>
                            <button onclick="resetToCurrentMonth()" class="btn btn-sm btn-outline-primary me-2">
                                <i class="fas fa-calendar-day me-1"></i> الشهر الحالي
                            </button>
                            <a href="{{ route('employee-changes.history') }}{{ $selectedEmployee ? '?employee_id=' . $selectedEmployee->id : '' }}" 
                               class="btn btn-sm btn-outline-danger reset-filter-btn">
                                <i class="fas fa-undo-alt me-1"></i> إعادة تعيين
                            </a>
                        </div>
                    </div>
                    
                    <form method="GET" action="{{ route('employee-changes.history') }}" class="row g-3" id="filterForm">
                        @if($selectedEmployee)
                            <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id }}">
                        @endif
                        
                        <!-- فلتر المشروع - Tom Select متعدد -->
                        <div class="col-md-3">
                            <label class="multi-select-label">
                                <i class="fas fa-building me-1 text-primary"></i>
                                المشاريع
                            </label>
                            <select name="project_filter[]" id="projectFilter" class="form-select" multiple>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                        {{ in_array($project->id, (array)($projectFilter ?? [])) ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">يمكنك اختيار مشروع واحد أو أكثر</small>
                        </div>
                        
                        <!-- فلتر القسم - Tom Select متعدد -->
                        <div class="col-md-3">
                            <label class="multi-select-label">
                                <i class="fas fa-sitemap me-1 text-warning"></i>
                                الأقسام
                            </label>
                            <select name="department_filter[]" id="departmentFilter" class="form-select" multiple>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" 
                                        {{ in_array($department->id, (array)($departmentFilter ?? [])) ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">يمكنك اختيار قسم واحد أو أكثر</small>
                        </div>
                        
                        <!-- فلتر الشهر والسنة -->
                        <div class="col-md-3">
                            <label class="multi-select-label">
                                <i class="fas fa-calendar-alt me-1 text-success"></i>
                                الشهر والسنة
                            </label>
                            <select name="date_filter" class="form-select" id="dateFilterSelect">
                                <option value="all">-- جميع التواريخ --</option>
                                @foreach($availableMonthsAll as $month)
                                    <option value="{{ $month['value'] }}" {{ $dateFilter == $month['value'] ? 'selected' : '' }}>{{ $month['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- فلتر نوع التغيير -->
                        <div class="col-md-3">
                            <label class="multi-select-label">
                                <i class="fas fa-tag me-1 text-info"></i>
                                نوع التغيير
                            </label>
                            <select name="type_filter" class="form-select" id="typeFilterSelect">
                                <option value="all">-- جميع التغييرات --</option>
                                @foreach($changeTypes as $key => $label)
                                    <option value="{{ $key }}" {{ $typeFilter == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- فلتر الموظف - اختيار فردي (موظف واحد فقط) -->
                        <div class="col-md-4">
                            <label class="multi-select-label">
                                <i class="fas fa-user me-1 text-secondary"></i>
                                الموظف (اختيار فردي)
                            </label>
                            <select name="employee_id" id="employeeFilter" class="form-select">
                                <option value="">-- جميع الموظفين --</option>
                                @foreach($employeesList ?? [] as $emp)
                                    <option value="{{ $emp->id }}" {{ $selectedEmployee && $selectedEmployee->id == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} ({{ $emp->job_number ?? 'EMP-'.$emp->id }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">يمكنك اختيار موظف واحد فقط</small>
                        </div>
                        
                        <!-- أزرار البحث وإعادة التعيين -->
                        <div class="col-md-8 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-search me-2"></i> بحث
                            </button>
                            <button type="reset" class="btn btn-outline-secondary px-4" onclick="resetFilters()">
                                <i class="fas fa-undo me-2"></i> إعادة ضبط
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- ============================================================ -->
            <!-- ⭐⭐⭐ الإحصائيات العامة (تظهر فقط عندما لا يكون الفلتر على تغيير الراتب) -->
            <!-- ============================================================ -->
            @if($showGeneralStats && $changes->count() > 0)
            <!-- إحصائيات عامة للشاشة -->
            <div class="row mb-4 no-print">
                <div class="col-md-3 mb-2"><div class="stats-card text-center"><h3>{{ $changes->count() }}</h3><small>📊 إجمالي التغييرات</small></div></div>
                <div class="col-md-3 mb-2"><div class="stats-card text-center" style="background: linear-gradient(135deg, #11998e, #38ef7d);"><h3>{{ $changes->where('change_type', 'salary_change')->count() }}</h3><small>💰 تغيير الراتب</small></div></div>
                <div class="col-md-3 mb-2"><div class="stats-card text-center" style="background: linear-gradient(135deg, #2196f3, #1976d2);"><h3>{{ $changes->where('change_type', 'project_change')->count() }}</h3><small>🏗️ تغيير المشروع</small></div></div>
                <div class="col-md-3 mb-2"><div class="stats-card text-center" style="background: linear-gradient(135deg, #ff9800, #f57c00);"><h3>{{ $changes->where('change_type', 'department_change')->count() }}</h3><small>🏢 تغيير القسم</small></div></div>
                <div class="col-md-3 mb-2"><div class="stats-card text-center" style="background: linear-gradient(135deg, #9c27b0, #7b1fa2);"><h3>{{ $changes->where('change_type', 'job_title_change')->count() }}</h3><small>💼 تغيير المسمى</small></div></div>
                <div class="col-md-3 mb-2"><div class="stats-card text-center" style="background: linear-gradient(135deg, #607d8b, #455a64);"><h3>{{ $changes->where('change_type', 'status_change')->count() }}</h3><small>🔄 تغيير الحالة</small></div></div>
                <div class="col-md-3 mb-2"><div class="stats-card text-center" style="background: linear-gradient(135deg, #4caf50, #388e3c);"><h3>{{ $changes->where('change_type', 'work_return')->count() }}</h3><small>🔄 عودة للعمل</small></div></div>
                <div class="col-md-3 mb-2"><div class="stats-card text-center" style="background: linear-gradient(135deg, #f44336, #d32f2f);"><h3>{{ $changes->where('change_type', 'work_termination')->count() }}</h3><small>🛑 إنهاء خدمة</small></div></div>
            </div>
            
            <!-- إحصائيات عامة للطباعة -->
            <div class="print-stats print-only">
                <div class="print-stats-title">📊 إحصائيات التغييرات ({{ $changes->count() }} سجل)</div>
                <div class="print-stats-grid">
                    <div class="print-stat-item total"><div class="print-stat-number">{{ $changes->count() }}</div><div class="print-stat-label">إجمالي التغييرات</div></div>
                    <div class="print-stat-item salary"><div class="print-stat-number">{{ $changes->where('change_type', 'salary_change')->count() }}</div><div class="print-stat-label">💰 تغيير الراتب</div></div>
                    <div class="print-stat-item project"><div class="print-stat-number">{{ $changes->where('change_type', 'project_change')->count() }}</div><div class="print-stat-label">🏗️ تغيير المشروع</div></div>
                    <div class="print-stat-item department"><div class="print-stat-number">{{ $changes->where('change_type', 'department_change')->count() }}</div><div class="print-stat-label">🏢 تغيير القسم</div></div>
                    <div class="print-stat-item jobtitle"><div class="print-stat-number">{{ $changes->where('change_type', 'job_title_change')->count() }}</div><div class="print-stat-label">💼 تغيير المسمى</div></div>
                    <div class="print-stat-item status"><div class="print-stat-number">{{ $changes->where('change_type', 'status_change')->count() }}</div><div class="print-stat-label">🔄 تغيير الحالة</div></div>
                    <div class="print-stat-item return"><div class="print-stat-number">{{ $changes->where('change_type', 'work_return')->count() }}</div><div class="print-stat-label">🔄 عودة للعمل</div></div>
                    <div class="print-stat-item terminate"><div class="print-stat-number">{{ $changes->where('change_type', 'work_termination')->count() }}</div><div class="print-stat-label">🛑 إنهاء خدمة</div></div>
                </div>
            </div>
            @endif
            
            <!-- ============================================================ -->
            <!-- ⭐⭐⭐ إحصائيات الرواتب (تظهر فقط عند اختيار فلتر تغيير الراتب) -->
            <!-- ============================================================ -->
            @if($showSalaryStats && isset($salaryStats) && $salaryStats['total_salary_changes'] > 0)
            <!-- إحصائيات الرواتب للشاشة -->
            <div class="salary-stats-section mb-4 no-print">
                <div class="card border-0 shadow-sm">
                    <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-money-bill-trend-up me-2"></i>
                            إحصائيات تغيرات الرواتب
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-2">
                            <!-- إجمالي التغييرات -->
                            <div class="col-md-3 col-6">
                                <div class="salary-stat-card text-center p-3 rounded-3" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                                    <div class="salary-stat-icon mb-2">
                                        <i class="fas fa-exchange-alt fa-2x"></i>
                                    </div>
                                    <div class="salary-stat-number" style="font-size: 1.8rem; font-weight: bold;">
                                        {{ $salaryStats['total_salary_changes'] }}
                                    </div>
                                    <div class="salary-stat-label small">إجمالي تغييرات الرواتب</div>
                                </div>
                            </div>
                            
                            <!-- إجمالي الزيادات -->
                            <div class="col-md-3 col-6">
                                <div class="salary-stat-card text-center p-3 rounded-3" style="background: linear-gradient(135deg, #4caf50, #2e7d32); color: white;">
                                    <div class="salary-stat-icon mb-2">
                                        <i class="fas fa-arrow-up fa-2x"></i>
                                    </div>
                                    <div class="salary-stat-number" style="font-size: 1.8rem; font-weight: bold;">
                                        {{ $salaryStats['total_increases'] }}
                                    </div>
                                    <div class="salary-stat-label small">عدد الزيادات</div>
                                </div>
                            </div>
                            
                            <!-- إجمالي الانخفاضات -->
                            <div class="col-md-3 col-6">
                                <div class="salary-stat-card text-center p-3 rounded-3" style="background: linear-gradient(135deg, #f44336, #c62828); color: white;">
                                    <div class="salary-stat-icon mb-2">
                                        <i class="fas fa-arrow-down fa-2x"></i>
                                    </div>
                                    <div class="salary-stat-number" style="font-size: 1.8rem; font-weight: bold;">
                                        {{ $salaryStats['total_decreases'] }}
                                    </div>
                                    <div class="salary-stat-label small">عدد الانخفاضات</div>
                                </div>
                            </div>
                            
                            <!-- أكبر زيادة -->
                            <div class="col-md-3 col-6">
                                <div class="salary-stat-card text-center p-3 rounded-3" style="background: linear-gradient(135deg, #ff9800, #f57c00); color: white;">
                                    <div class="salary-stat-icon mb-2">
                                        <i class="fas fa-trophy fa-2x"></i>
                                    </div>
                                    <div class="salary-stat-number" style="font-size: 1.2rem; font-weight: bold;">
                                        @if($salaryStats['largest_increase_lyd'] > 0)
                                            {{ number_format($salaryStats['largest_increase_lyd'], 2) }} LYD
                                        @elseif($salaryStats['largest_increase_usd'] > 0)
                                            {{ number_format($salaryStats['largest_increase_usd'], 2) }} USD
                                        @else
                                            -
                                        @endif
                                    </div>
                                    <div class="salary-stat-label small">أكبر زيادة</div>
                                </div>
                            </div>
                            
                            <!-- إجمالي الزيادات بالدينار -->
                            <div class="col-md-6">
                                <div class="salary-detail-card p-3 rounded-3 border" style="border-color: #11998e !important; background: #f0fff4;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 fw-bold text-success">
                                            <i class="fas fa-coins me-2"></i> الزيادات بالدينار الليبي (LYD)
                                        </h6>
                                        <span class="badge bg-success">{{ $salaryStats['by_currency']['LYD']['count'] }} تغيير</span>
                                    </div>
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div class="small text-muted">إجمالي الزيادات</div>
                                            <div class="fw-bold text-success fs-5">
                                                {{ number_format($salaryStats['by_currency']['LYD']['total_increase'], 2) }}
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="small text-muted">إجمالي الانخفاضات</div>
                                            <div class="fw-bold text-danger fs-5">
                                                {{ number_format($salaryStats['by_currency']['LYD']['total_decrease'], 2) }}
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="small text-muted">صافي التغيير</div>
                                            <div class="fw-bold fs-5 {{ $salaryStats['by_currency']['LYD']['net_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ number_format($salaryStats['by_currency']['LYD']['net_change'], 2) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- إجمالي الزيادات بالدولار -->
                            <div class="col-md-6">
                                <div class="salary-detail-card p-3 rounded-3 border" style="border-color: #2196f3 !important; background: #f0f8ff;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 fw-bold text-primary">
                                            <i class="fas fa-dollar-sign me-2"></i> الزيادات بالدولار الأمريكي (USD)
                                        </h6>
                                        <span class="badge bg-primary">{{ $salaryStats['by_currency']['USD']['count'] }} تغيير</span>
                                    </div>
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div class="small text-muted">إجمالي الزيادات</div>
                                            <div class="fw-bold text-success fs-5">
                                                {{ number_format($salaryStats['by_currency']['USD']['total_increase'], 2) }}
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="small text-muted">إجمالي الانخفاضات</div>
                                            <div class="fw-bold text-danger fs-5">
                                                {{ number_format($salaryStats['by_currency']['USD']['total_decrease'], 2) }}
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="small text-muted">صافي التغيير</div>
                                            <div class="fw-bold fs-5 {{ $salaryStats['by_currency']['USD']['net_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ number_format($salaryStats['by_currency']['USD']['net_change'], 2) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- إحصائيات الرواتب للطباعة -->
            <div class="print-salary-stats print-only" style="margin-bottom: 25px;">
                <div style="background: linear-gradient(135deg, #11998e, #38ef7d); color: white; padding: 10px 15px; border-radius: 10px 10px 0 0; text-align: center;">
                    <strong style="font-size: 12pt;">
                        <i class="fas fa-money-bill-trend-up me-2"></i>
                        إحصائيات تغيرات الرواتب
                    </strong>
                </div>
                <div style="border: 1px solid #e0e0e0; border-top: none; padding: 15px; background: white; border-radius: 0 0 10px 10px;">
                    <!-- ملخص عام -->
                    <table style="width: 100%; margin-bottom: 15px; border-collapse: collapse;">
                        <tr>
                            <td style="text-align: center; padding: 10px; background: #f5f5f5; border-radius: 8px; width: 25%;">
                                <div style="font-size: 9pt; color: #666;">إجمالي التغييرات</div>
                                <div style="font-size: 16pt; font-weight: bold; color: #1a1a2e;">{{ $salaryStats['total_salary_changes'] }}</div>
                            </td>
                            <td style="text-align: center; padding: 10px; background: #e8f5e9; border-radius: 8px; width: 25%;">
                                <div style="font-size: 9pt; color: #666;">الزيادات</div>
                                <div style="font-size: 16pt; font-weight: bold; color: #2e7d32;">{{ $salaryStats['total_increases'] }}</div>
                            </td>
                            <td style="text-align: center; padding: 10px; background: #ffebee; border-radius: 8px; width: 25%;">
                                <div style="font-size: 9pt; color: #666;">الانخفاضات</div>
                                <div style="font-size: 16pt; font-weight: bold; color: #c62828;">{{ $salaryStats['total_decreases'] }}</div>
                            </td>
                            <td style="text-align: center; padding: 10px; background: #fff3e0; border-radius: 8px; width: 25%;">
                                <div style="font-size: 9pt; color: #666;">أكبر زيادة</div>
                                <div style="font-size: 12pt; font-weight: bold; color: #e65100;">
                                    @if($salaryStats['largest_increase_lyd'] > 0)
                                        {{ number_format($salaryStats['largest_increase_lyd'], 2) }} LYD
                                    @elseif($salaryStats['largest_increase_usd'] > 0)
                                        {{ number_format($salaryStats['largest_increase_usd'], 2) }} USD
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </table>
                    
                    <!-- تفاصيل العملات -->
                    <div style="display: flex; gap: 15px;">
                        <!-- الدينار الليبي -->
                        <div style="flex: 1; border: 2px solid #11998e; border-radius: 10px; padding: 15px; background: #f0fff4;">
                            <div style="text-align: center; margin-bottom: 10px;">
                                <strong style="font-size: 11pt; color: #00695c;">
                                    <i class="fas fa-coins me-1"></i> الدينار الليبي (LYD)
                                </strong>
                                <span style="font-size: 8pt; color: #666;"> - {{ $salaryStats['by_currency']['LYD']['count'] }} تغيير</span>
                            </div>
                            <table style="width: 100%; font-size: 9pt; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 8px; text-align: center; background: #e8f5e9; border-radius: 5px;">
                                        <div style="color: #666;">إجمالي الزيادات</div>
                                        <div style="font-weight: bold; color: #2e7d32; font-size: 11pt;">
                                            + {{ number_format($salaryStats['by_currency']['LYD']['total_increase'], 2) }}
                                        </div>
                                    </td>
                                    <td style="padding: 8px; text-align: center; background: #ffebee; border-radius: 5px;">
                                        <div style="color: #666;">إجمالي الانخفاضات</div>
                                        <div style="font-weight: bold; color: #c62828; font-size: 11pt;">
                                            - {{ number_format($salaryStats['by_currency']['LYD']['total_decrease'], 2) }}
                                        </div>
                                    </td>
                                    <td style="padding: 8px; text-align: center; background: #e3f2fd; border-radius: 5px;">
                                        <div style="color: #666;">صافي التغيير</div>
                                        <div style="font-weight: bold; font-size: 11pt; color: {{ $salaryStats['by_currency']['LYD']['net_change'] >= 0 ? '#2e7d32' : '#c62828' }};">
                                            {{ $salaryStats['by_currency']['LYD']['net_change'] >= 0 ? '+' : '' }}{{ number_format($salaryStats['by_currency']['LYD']['net_change'], 2) }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        <!-- الدولار الأمريكي -->
                        <div style="flex: 1; border: 2px solid #2196f3; border-radius: 10px; padding: 15px; background: #f0f8ff;">
                            <div style="text-align: center; margin-bottom: 10px;">
                                <strong style="font-size: 11pt; color: #1565c0;">
                                    <i class="fas fa-dollar-sign me-1"></i> الدولار الأمريكي (USD)
                                </strong>
                                <span style="font-size: 8pt; color: #666;"> - {{ $salaryStats['by_currency']['USD']['count'] }} تغيير</span>
                            </div>
                            <table style="width: 100%; font-size: 9pt; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 8px; text-align: center; background: #e8f5e9; border-radius: 5px;">
                                        <div style="color: #666;">إجمالي الزيادات</div>
                                        <div style="font-weight: bold; color: #2e7d32; font-size: 11pt;">
                                            + {{ number_format($salaryStats['by_currency']['USD']['total_increase'], 2) }}
                                        </div>
                                    </td>
                                    <td style="padding: 8px; text-align: center; background: #ffebee; border-radius: 5px;">
                                        <div style="color: #666;">إجمالي الانخفاضات</div>
                                        <div style="font-weight: bold; color: #c62828; font-size: 11pt;">
                                            - {{ number_format($salaryStats['by_currency']['USD']['total_decrease'], 2) }}
                                        </div>
                                    </td>
                                    <td style="padding: 8px; text-align: center; background: #e3f2fd; border-radius: 5px;">
                                        <div style="color: #666;">صافي التغيير</div>
                                        <div style="font-weight: bold; font-size: 11pt; color: {{ $salaryStats['by_currency']['USD']['net_change'] >= 0 ? '#2e7d32' : '#c62828' }};">
                                            {{ $salaryStats['by_currency']['USD']['net_change'] >= 0 ? '+' : '' }}{{ number_format($salaryStats['by_currency']['USD']['net_change'], 2) }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- أكبر زيادة تفصيلية -->
                    @if($salaryStats['largest_increase_employee'])
                    <div style="margin-top: 15px; padding: 10px; background: #fff3e0; border-radius: 8px; text-align: center; font-size: 9pt;">
                        <strong>أكبر زيادة:</strong> 
                        {{ $salaryStats['largest_increase_employee'] }} 
                        ({{ number_format($salaryStats['largest_increase_lyd'] > 0 ? $salaryStats['largest_increase_lyd'] : $salaryStats['largest_increase_usd'], 2) }} 
                        {{ $salaryStats['largest_increase_lyd'] > 0 ? 'LYD' : 'USD' }})
                    </div>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- ==================== جدول الشاشة ==================== -->
            <div class="table-responsive no-print">
                <table class="table table-bordered table-hover history-table DataTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>تاريخ التغيير</th>
                            <th>الموظف</th>
                            <th>القسم / المسمى</th>
                            <th>المشروع</th>
                            <th>نوع التغيير</th>
                            <th>القيمة القديمة</th>
                            <th>القيمة الجديدة</th>
                            <th>السبب</th>
                            <th>المستخدم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($changes as $index => $change)
                            @php
                                $typeLabels = ['salary_change'=>'💰 تغيير الراتب','project_change'=>'🏗️ تغيير المشروع','department_change'=>'🏢 تغيير القسم','job_title_change'=>'💼 تغيير المسمى','status_change'=>'🔄 تغيير الحالة','work_return'=>'🔄 عودة للعمل','work_termination'=>'🛑 إنهاء خدمة','salary_change_cancelled'=>'إلغاء تغيير الراتب','project_change_cancelled'=>'إلغاء تغيير المشروع','department_change_cancelled'=>'إلغاء تغيير القسم','job_title_change_cancelled'=>'إلغاء تغيير المسمى','shift_change_cancelled'=>'إلغاء تغيير الشيفت','status_change_cancelled'=>'إلغاء تغيير الحالة','work_return_cancelled'=>'إلغاء العودة للعمل','work_termination_cancelled'=>'إلغاء إنهاء الخدمة'];
                                $typeClass = match($change->change_type) {
                                    'salary_change' => 'change-salary', 'project_change' => 'change-project', 'department_change' => 'change-department',
                                    'job_title_change' => 'change-jobtitle', 'work_termination' => 'change-termination', 'work_return' => 'change-return',
                                    'status_change' => 'change-status', default => 'change-general'
                                };
                                
                                $oldProject = \App\Models\Project::find($change->old_value);
                                $newProject = \App\Models\Project::find($change->new_value);
                                
                                // ✅ ====== التحقق من الراتب المخفي (باستخدام حالة الموظف الحالية) ====== ✅
                                $user = Auth::user();
                                $isSalaryHidden = $change->change_type == 'salary_change' && 
                                                 $change->employee && 
                                                 $change->employee->hide_salary == 1 && 
                                                 !$user->can('show_hidden_salary');
                            @endphp
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($change->change_date)->format('d/m/Y') }}</td>
                                <td>
                                    <strong>{{ $change->employee->name ?? '-' }}</strong>
                                    <br><small>{{ $change->employee->job_number ?? '' }}</small>
                                </td>
                                <td class="department-job-cell">
                                    <div class="dept-badge">
                                        <i class="fas fa-building"></i> {{ $change->employee->department->name ?? '-' }}
                                    </div>
                                    <div class="job-badge">
                                        <i class="fas fa-briefcase"></i> {{ $change->employee->job_title ?? '-' }}
                                    </div>
                                </td>
                                <td>{{ $change->employee->project->name ?? '-' }}</td>
                                <td>
                                    <span class="badge change-badge {{ $typeClass }}">
                                        {{ $typeLabels[$change->change_type] ?? $change->change_type }}
                                    </span>
                                </td>
                                <td class="text-danger">
                                    <del>
                                        @if($change->change_type == 'project_change')
                                            {{ $oldProject ? $oldProject->name : '-' }}
                                        @elseif($change->change_type == 'salary_change' && $isSalaryHidden)
                                            <span class="salary-blurred">••••••••</span> <i class="fas fa-lock salary-hidden-lock"></i>
                                        @else
                                            {{ $change->old_value ?? '-' }}
                                        @endif
                                    </del>
                                </td>
                                <td class="text-success">
                                    <strong>
                                        @if($change->change_type == 'project_change')
                                            {{ $newProject ? $newProject->name : '-' }}
                                        @elseif($change->change_type == 'salary_change' && $isSalaryHidden)
                                            <span class="salary-blurred">••••••••</span> <i class="fas fa-lock salary-hidden-lock"></i>
                                        @else
                                            {{ $change->new_value ?? '-' }}
                                        @endif
                                    </strong>
                                </td>
                                <td><small>{{ \Illuminate\Support\Str::limit($change->reason ?? '-', 40) }}</small></td>
                                <td class="text-center">{{ $change->changer->name ?? '-' }}</td>
                                <td class="text-center">
                                    @php
                                        $cancellableTypes = ['salary_change','project_change','department_change','job_title_change','shift_change','status_change','work_return','work_termination'];
                                        $displayOldValue = $change->change_type == 'project_change'
                                            ? ($oldProject ? $oldProject->name : '-')
                                            : (($change->change_type == 'salary_change' && $isSalaryHidden) ? '••••••••' : ($change->old_value ?? '-'));
                                        $displayNewValue = $change->change_type == 'project_change'
                                            ? ($newProject ? $newProject->name : '-')
                                            : (($change->change_type == 'salary_change' && $isSalaryHidden) ? '••••••••' : ($change->new_value ?? '-'));
                                    @endphp
                                    @if(in_array($change->change_type, $cancellableTypes, true))
                                        <button class="btn btn-danger btn-sm cancel-change"
                                                data-history-id="{{ $change->id }}"
                                                data-employee-id="{{ $change->employee_id }}"
                                                data-employee-name="{{ $change->employee->name ?? 'الموظف' }}"
                                                data-change-date="{{ \Carbon\Carbon::parse($change->change_date)->format('d/m/Y') }}"
                                                data-change-type="{{ $change->change_type }}"
                                                data-type-label="{{ $typeLabels[$change->change_type] ?? 'التغيير' }}"
                                                data-old-value="{{ $displayOldValue }}"
                                                data-new-value="{{ $displayNewValue }}"
                                                title="إلغاء التغيير وإعادة القيمة السابقة">
                                            <i class="fas fa-undo-alt me-1"></i> إلغاء التغيير
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="11" class="text-center">لا توجد بيانات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- ==================== جدول الطباعة ==================== -->
            <table class="print-table print-only">
                <thead>
                    <tr>
                        <th style="width:4%">#</th>
                        <th style="width:9%">التاريخ</th>
                        <th style="width:13%">الموظف</th>
                        <th style="width:16%">القسم / المسمى</th>
                        <th style="width:14%">نوع التغيير</th>
                        <th style="width:14%">القيمة القديمة</th>
                        <th style="width:14%">القيمة الجديدة</th>
                        <th style="width:3%">...</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($changes as $index => $change)
                        @php
                            $printTypeLabels = ['salary_change'=>'تغيير الراتب','project_change'=>'تغيير المشروع','department_change'=>'تغيير القسم','job_title_change'=>'تغيير المسمى','status_change'=>'تغيير الحالة','work_return'=>'عودة للعمل','work_termination'=>'إنهاء خدمة'];
                            $oldProject = \App\Models\Project::find($change->old_value);
                            $newProject = \App\Models\Project::find($change->new_value);
                            
                            // ✅ ====== التحقق من الراتب المخفي للطباعة ====== ✅
                            $printUser = Auth::user();
                            $printIsSalaryHidden = $change->change_type == 'salary_change' && 
                                                  $change->employee && 
                                                  $change->employee->hide_salary == 1 && 
                                                  !$printUser->can('show_hidden_salary');
                        @endphp
                        <tr>
                            <td style="text-align:center">{{ $index + 1 }}</td>
                            <td style="text-align:center">{{ \Carbon\Carbon::parse($change->change_date)->format('d/m/Y') }}</td>
                            <td>
                                {{ $change->employee->name ?? '-' }}
                                <br><small style="font-size:7pt;color:#888;">{{ $change->employee->job_number ?? '' }}</small>
                            </td>
                            <td class="print-dept-job">
                                <div class="print-dept">{{ $change->employee->department->name ?? '-' }}</div>
                                <div class="print-job">{{ $change->employee->job_title ?? '-' }}</div>
                            </td>
                            <td style="text-align:center; font-size: 8.5pt;">{{ $printTypeLabels[$change->change_type] ?? $change->change_type }}</td>
                            <td class="old-value">
                                @if($change->change_type == 'project_change') 
                                    {{ $oldProject ? $oldProject->name : '-' }}
                                @elseif($change->change_type == 'salary_change' && $printIsSalaryHidden)
                                    ••••••••
                                @else
                                    {{ $change->old_value ?? '-' }}
                                @endif
                            </td>
                            <td class="new-value">
                                @if($change->change_type == 'project_change')
                                    {{ $newProject ? $newProject->name : '-' }}
                                @elseif($change->change_type == 'salary_change' && $printIsSalaryHidden)
                                    ••••••••
                                @else
                                    {{ $change->new_value ?? '-' }}
                                @endif
                            </td>
                            <td style="text-align:center;font-size:7pt;color:#999;">
                                {{ $change->changer->name ?? '' }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center">لا توجد بيانات</td></tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- ==================== تذييل الطباعة ==================== -->
            <div class="print-footer print-only">
                تم الطباعة بواسطة: {{ Auth::user()->name }} | 
                تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y h:i A') }} |
                عدد السجلات: {{ $changes->count() }} |
                نظام إدارة الموارد البشرية
            </div>
            
        </div>
    </div>
</div>

<!-- ==================== ⭐ مودال عرض التغييرات المتعددة ==================== -->
<div class="modal fade" id="duplicateChangesModal" tabindex="-1" aria-labelledby="duplicateChangesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a1a2e, #16213e); color: white;">
                <h5 class="modal-title" id="duplicateChangesModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    الموظفون الذين لديهم أكثر من تغيير في نفس الشهر
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(isset($duplicateChanges) && $duplicateChanges->count() > 0)
                    @foreach($duplicateChanges as $employeeId => $changesList)
                        @php
                            $employee = $changesList->first()->employee;
                            $monthYear = \Carbon\Carbon::parse($changesList->first()->change_date)->format('F Y');
                            $typeLabels = ['salary_change'=>'💰 تغيير الراتب','project_change'=>'🏗️ تغيير المشروع','department_change'=>'🏢 تغيير القسم','job_title_change'=>'💼 تغيير المسمى','status_change'=>'🔄 تغيير الحالة','work_return'=>'🔄 عودة للعمل','work_termination'=>'🛑 إنهاء خدمة'];
                            
                            // ✅ ====== التحقق من الراتب المخفي في المودال ====== ✅
                            $modalUser = Auth::user();
                        @endphp
                        <div class="card mb-3 border-warning">
                            <div class="card-header bg-warning bg-opacity-10 d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $employee->name ?? 'غير معروف' }}</strong>
                                    <small class="text-muted me-3">({{ $employee->job_number ?? 'EMP-'.$employee->id }})</small>
                                    <span class="badge bg-danger">{{ $changesList->count() }} تغييرات</span>
                                </div>
                                <div>
                                    <span class="badge bg-info">📅 {{ $monthYear }}</span>
                                    <span class="badge bg-secondary">{{ $employee->project->name ?? 'لا يوجد مشروع' }}</span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-sm table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>التاريخ</th>
                                            <th>نوع التغيير</th>
                                            <th>القيمة القديمة</th>
                                            <th>القيمة الجديدة</th>
                                            <th>المستخدم</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($changesList as $change)
                                            @php
                                                $oldProject = \App\Models\Project::find($change->old_value);
                                                $newProject = \App\Models\Project::find($change->new_value);
                                                
                                                $isSalaryHiddenModal = $change->change_type == 'salary_change' && 
                                                                      $change->employee && 
                                                                      $change->employee->hide_salary == 1 && 
                                                                      !$modalUser->can('show_hidden_salary');
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ \Carbon\Carbon::parse($change->change_date)->format('d/m/Y') }}</td>
                                                <td>{{ $typeLabels[$change->change_type] ?? $change->change_type }}</td>
                                                <td class="text-danger">
                                                    @if($change->change_type == 'project_change')
                                                        {{ $oldProject ? $oldProject->name : '-' }}
                                                    @elseif($change->change_type == 'salary_change' && $isSalaryHiddenModal)
                                                        <span class="salary-blurred">••••••••</span> <i class="fas fa-lock salary-hidden-lock"></i>
                                                    @else
                                                        {{ $change->old_value ?? '-' }}
                                                    @endif
                                                </td>
                                                <td class="text-success">
                                                    @if($change->change_type == 'project_change')
                                                        {{ $newProject ? $newProject->name : '-' }}
                                                    @elseif($change->change_type == 'salary_change' && $isSalaryHiddenModal)
                                                        <span class="salary-blurred">••••••••</span> <i class="fas fa-lock salary-hidden-lock"></i>
                                                    @else
                                                        {{ $change->new_value ?? '-' }}
                                                    @endif
                                                </td>
                                                <td>{{ $change->changer->name ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-success">لا يوجد موظفين لديهم أكثر من تغيير في نفس الشهر</div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // =============================================
    // تهيئة Tom Select للمشاريع (اختيار متعدد)
    // =============================================
    const projectSelect = document.getElementById('projectFilter');
    if (projectSelect) {
        new TomSelect(projectSelect, {
            plugins: ['remove_button'],
            maxItems: null,
            placeholder: 'اختر مشروعاً أو أكثر...',
            create: false,
            closeAfterSelect: false,
            render: {
                option: function(data, escape) {
                    return '<div class="option">' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' + escape(data.text) + '</div>';
                }
            }
        });
    }

    // =============================================
    // تهيئة Tom Select للأقسام (اختيار متعدد)
    // =============================================
    const departmentSelect = document.getElementById('departmentFilter');
    if (departmentSelect) {
        new TomSelect(departmentSelect, {
            plugins: ['remove_button'],
            maxItems: null,
            placeholder: 'اختر قسماً أو أكثر...',
            create: false,
            closeAfterSelect: false,
            render: {
                option: function(data, escape) {
                    return '<div class="option">' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' + escape(data.text) + '</div>';
                }
            }
        });
    }

    // =============================================
    // تهيئة Tom Select للموظفين (اختيار فردي - maxItems: 1)
    // =============================================
    const employeeFilter = document.getElementById('employeeFilter');
    if (employeeFilter) {
        new TomSelect(employeeFilter, {
            plugins: ['remove_button'],
            maxItems: 1,
            placeholder: 'ابحث عن موظف...',
            create: false,
            closeAfterSelect: true,
            render: {
                option: function(data, escape) {
                    return '<div class="option">' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' + escape(data.text) + '</div>';
                }
            }
        });
    }

    // =============================================
    // ⭐ دالة عرض المودال عند النقر على التنبيه
    // =============================================
    window.showDuplicateChangesModal = function() {
        const modal = new bootstrap.Modal(document.getElementById('duplicateChangesModal'));
        modal.show();
    };

    // =============================================
    // ⭐ دالة إعادة ضبط الفلاتر
    // =============================================
    window.resetFilters = function() {
        const projectSelect = document.getElementById('projectFilter');
        if (projectSelect && projectSelect.tomselect) {
            projectSelect.tomselect.clear();
        }
        
        const departmentSelect = document.getElementById('departmentFilter');
        if (departmentSelect && departmentSelect.tomselect) {
            departmentSelect.tomselect.clear();
        }
        
        const employeeSelect = document.getElementById('employeeFilter');
        if (employeeSelect && employeeSelect.tomselect) {
            employeeSelect.tomselect.clear();
        }
        
        const dateSelect = document.getElementById('dateFilterSelect');
        if (dateSelect) {
            dateSelect.value = 'all';
        }
        
        const typeSelect = document.getElementById('typeFilterSelect');
        if (typeSelect) {
            typeSelect.value = 'all';
        }
    };

    document.querySelectorAll('.cancel-change').forEach(function(button) {
        button.addEventListener('click', function() {
            const historyId = this.dataset.historyId;
            const employeeId = this.dataset.employeeId;
            const employeeName = this.dataset.employeeName;
            const oldValue = this.dataset.oldValue;
            const newValue = this.dataset.newValue;
            const changeDate = this.dataset.changeDate;
            const typeLabel = this.dataset.typeLabel || 'التغيير';
            const buttonElement = this;
            const originalHtml = buttonElement.innerHTML;

            const approvalUrl = '{{ route("employee-changes.approval-status") }}?history_id=' + historyId + '&employee_id=' + employeeId;

            fetch(approvalUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('HTTP error ' + response.status);
                }
                return response.json();
            })
            .then(function(data) {
                if (data.is_approved) {
                    Swal.fire({
                        icon: 'error',
                        title: '⚠️ لا يمكن إلغاء ' + typeLabel,
                        html: '<strong>الشهر (' + data.month + ') معتمد ومقفل</strong><br><br>لا يمكن إلغاء ' + typeLabel + ' للموظف <strong>' + employeeName + '</strong>',
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'حسناً'
                    });
                } else {
                    Swal.fire({
                        title: '⚠️ تأكيد إلغاء ' + typeLabel,
                        html: 'هل أنت متأكد من إلغاء ' + typeLabel + ' للموظف <strong>' + employeeName + '</strong>؟<br><br><span class="text-danger">من: ' + oldValue + '</span><br><span class="text-success">إلى: ' + newValue + '</span><br><br><small class="text-muted">📅 تاريخ التغيير: ' + changeDate + '</small>',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'نعم، إلغاء التغيير',
                        cancelButtonText: 'تراجع'
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            buttonElement.disabled = true;
                            buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الإلغاء...';

                            var deleteUrl = '{{ route("employee-changes.cancel-change", ["historyId" => ":historyId"]) }}';
                            deleteUrl = deleteUrl.replace(':historyId', historyId);

                            fetch(deleteUrl, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(function(response) {
                                return response.json().then(function(body) {
                                    if (!response.ok) {
                                        throw new Error(body.message || 'HTTP error ' + response.status);
                                    }
                                    return body;
                                });
                            })
                            .then(function(result) {
                                if (result.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '✅ تم الإلغاء بنجاح',
                                        text: result.message,
                                        confirmButtonColor: '#28a745'
                                    }).then(function() {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: '❌ فشل الإلغاء',
                                        text: result.message,
                                        confirmButtonColor: '#dc3545'
                                    });
                                    buttonElement.disabled = false;
                                    buttonElement.innerHTML = originalHtml;
                                }
                            })
                            .catch(function(error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: '❌ خطأ',
                                    text: error.message || 'حدث خطأ أثناء محاولة إلغاء التغيير.',
                                    confirmButtonColor: '#dc3545'
                                });
                                buttonElement.disabled = false;
                                buttonElement.innerHTML = originalHtml;
                            });
                        }
                    });
                }
            })
            .catch(function() {
                Swal.fire({
                    icon: 'error',
                    title: '❌ خطأ',
                    text: 'حدث خطأ أثناء التحقق من حالة اعتماد الشهر.',
                    confirmButtonColor: '#dc3545'
                });
            });
        });
    });
});

// =============================================
// ✅ زر العودة للشهر الحالي
// =============================================
window.resetToCurrentMonth = function() {
    var currentMonth = '{{ Carbon::now()->format("Y-m") }}';
    var dateFilterSelect = document.getElementById('dateFilterSelect');
    
    if (dateFilterSelect) {
        for (var i = 0; i < dateFilterSelect.options.length; i++) {
            if (dateFilterSelect.options[i].value === currentMonth) {
                dateFilterSelect.value = currentMonth;
                break;
            }
        }
        
        if (dateFilterSelect.value !== currentMonth) {
            dateFilterSelect.value = 'all';
        }
        
        document.getElementById('filterForm').submit();
    }
};
</script>

{{-- ⭐ إضافة SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- ⭐ إضافة Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection