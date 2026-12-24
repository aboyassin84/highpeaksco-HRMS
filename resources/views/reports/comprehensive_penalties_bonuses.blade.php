@extends('layouts.app')

@section('title', 'التقرير الشامل للخصومات والمكافآت')

@section('content')

{{-- ============================================================ --}}
{{-- 1. مكتبات Select2 + Bootstrap 5 Theme --}}
{{-- ============================================================ --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    /* ========== الفلاتر ========== */
    .filter-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }
    .form-label {
        font-weight: 600;
        font-size: 13px;
        color: #495057;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .filter-hint {
        font-size: 11px;
        color: #6c757d;
        margin-top: 4px;
        display: block;
    }

    /* ========== Select2 ========== */
    .select2-container { width: 100% !important; }
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 44px !important;
        border: 2px solid #ced4da !important;
        border-radius: 8px !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple { padding: 4px 6px !important; }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        padding-left: 12px !important;
        color: #333 !important;
        font-size: 14px !important;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        left: 8px !important;
        right: auto !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
        background-color: #0d6efd !important;
        color: #fff !important;
        border: none !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        margin: 2px !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff !important;
        margin-left: 6px !important;
        font-size: 14px !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #ffcccc !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search__field {
        height: 30px !important;
        margin-top: 4px !important;
        padding: 0 6px !important;
        font-size: 13px !important;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .15) !important;
    }
    .select2-dropdown {
        border-radius: 8px !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .15) !important;
        border: 1px solid #ced4da !important;
        z-index: 99999 !important;
    }
    .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: #0d6efd !important;
        color: #fff !important;
    }
    .select2-container--bootstrap-5 .select2-results__option--selected {
        background-color: #e7f1ff !important;
        color: #0d6efd !important;
        font-weight: 600;
    }
    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        border-radius: 6px !important;
        padding: 6px 10px !important;
        border: 1px solid #ced4da !important;
    }

    /* ========== بطاقات الإحصائيات ========== */
    .stats-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: transform .2s;
        height: 100%;
    }
    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .1);
    }
    .stats-card .icon-shape {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    /* ========== بطاقات الموظفين ========== */
    .employee-card {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
        background: #fff;
        page-break-inside: avoid;
    }
    .employee-card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 15px 20px;
        border-bottom: 2px solid #dee2e6;
        cursor: pointer;
    }
    .employee-card-header:hover {
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
    }
    .employee-info-badge {
        font-size: 12px;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 600;
    }
    .totals-badge {
        font-size: 13px;
        padding: 5px 12px;
        border-radius: 8px;
        font-weight: 700;
    }
    .details-table {
        font-size: 13px;
        margin-bottom: 0;
    }
    .details-table th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 12px;
        color: #495057;
    }
    .section-header {
        padding: 10px 15px;
        font-weight: 700;
        font-size: 14px;
        border-bottom: 1px solid #dee2e6;
    }
    .section-header.penalties { background: #fff5f5; color: #c53030; }
    .section-header.bonuses { background: #f0fff4; color: #276749; }
    .collapse-icon { transition: transform .3s; }
    .collapsed .collapse-icon { transform: rotate(-90deg); }
    .badge-overtime {
        background: #3182ce; color: #fff; font-size: 11px;
        padding: 2px 8px; border-radius: 10px;
    }
    .badge-regular {
        background: #38a169; color: #fff; font-size: 11px;
        padding: 2px 8px; border-radius: 10px;
    }

    /* ============================================================ */
    /* ⭐⭐⭐ تنسيق الطباعة الجديد - مُحسَّن للعين ⭐⭐⭐ */
    /* ============================================================ */
    .print-header { display: none; }
    .print-summary { display: none; }

    @media print {
        /* إخفاء العناصر التفاعلية */
        .no-print,
        .filter-section,
        .btn,
        .quick-actions,
        .select2,
        .card-header,
        .nav-tabs,
        .collapse-icon,
        .card-body > h5 {
            display: none !important;
        }

        /* ضبط الصفحة */
        @page {
            size: A4;
            margin: 10mm 8mm 12mm 8mm;
        }

        html, body {
            font-size: 10px !important;
            line-height: 1.25 !important;
            background: #fff !important;
            color: #000 !important;
        }

        .container-fluid { padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; margin: 0 !important; }
        .card-body { padding: 0 !important; }

        /* رأس التقرير */
        .print-header {
            display: block !important;
            text-align: center;
            padding: 8px 0 12px;
            margin-bottom: 10px;
            border-bottom: 2px solid #000;
        }
        .print-header h2 {
            font-size: 16px;
            margin: 0 0 4px;
            font-weight: bold;
        }
        .print-header h3 {
            font-size: 13px;
            margin: 0 0 6px;
            color: #333;
        }
        .print-header p {
            font-size: 10px;
            margin: 0;
            color: #555;
        }

        /* ========== الإحصائيات في الطباعة ========== */
        .row.g-3.mb-4 {
            display: flex !important;
            flex-wrap: wrap;
            margin: 0 -4px 10px !important;
            page-break-inside: avoid;
        }
        .row.g-3.mb-4 > [class*="col-"] {
            padding: 0 4px !important;
            margin-bottom: 6px !important;
            width: 25% !important;
            flex: 0 0 25% !important;
        }
        .stats-card {
            border: 1px solid #000 !important;
            border-radius: 4px !important;
            box-shadow: none !important;
            background: #fff !important;
            page-break-inside: avoid;
        }
        .stats-card .card-body {
            padding: 5px 6px !important;
        }
        .stats-card .icon-shape {
            display: none !important;
        }
        .stats-card h6 {
            font-size: 8.5px !important;
            margin-bottom: 2px !important;
            color: #333 !important;
        }
        .stats-card h4 {
            font-size: 12px !important;
            margin-bottom: 2px !important;
            font-weight: bold !important;
        }
        .stats-card small {
            font-size: 7.5px !important;
            display: block !important;
            line-height: 1.2 !important;
        }

        /* ========== بطاقة الموظف في الطباعة ========== */
        .employee-card {
            border: 1px solid #333 !important;
            border-radius: 3px !important;
            margin-bottom: 8px !important;
            box-shadow: none !important;
            page-break-inside: avoid;
            background: #fff !important;
        }
        .employee-card-header {
            background: #e9ecef !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            padding: 5px 8px !important;
            border-bottom: 1px solid #333 !important;
        }
        .employee-card-header h6 {
            font-size: 10px !important;
            margin: 0 !important;
            font-weight: bold !important;
        }
        .employee-card-header h6 small {
            font-size: 8px !important;
        }
        .employee-info-badge {
            font-size: 7.5px !important;
            padding: 1px 5px !important;
            border-radius: 3px !important;
            border: 1px solid #999 !important;
        }
        .totals-badge {
            font-size: 8px !important;
            padding: 2px 6px !important;
            border-radius: 3px !important;
            border: 1px solid #999 !important;
        }

        /* إجبار إظهار المحتوى المطوي */
        .collapse {
            display: block !important;
            height: auto !important;
            visibility: visible !important;
        }

        /* ========== أقسام الخصومات والمكافآت ========== */
        .section-header {
            padding: 3px 8px !important;
            font-size: 9px !important;
            border-bottom: 1px solid #666 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .section-header.penalties {
            background: #fce4e4 !important;
            color: #000 !important;
        }
        .section-header.bonuses {
            background: #e0f5e0 !important;
            color: #000 !important;
        }
        .section-header .badge {
            font-size: 7.5px !important;
            padding: 1px 4px !important;
            color: #000 !important;
            background: #fff !important;
            border: 1px solid #666 !important;
        }
        .section-header .float-end {
            font-size: 8.5px !important;
        }

        /* ========== الجداول في الطباعة - مضغوطة جداً ========== */
        .table-responsive {
            overflow: visible !important;
            page-break-inside: avoid;
        }
        table,
        .details-table {
            width: 100% !important;
            font-size: 8.5px !important;
            margin: 0 !important;
            border-collapse: collapse !important;
            page-break-inside: avoid;
        }
        .details-table th,
        .details-table td {
            padding: 2px 4px !important;
            border: 1px solid #999 !important;
            vertical-align: middle !important;
            line-height: 1.2 !important;
        }
        .details-table thead th {
            background: #d9d9d9 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-size: 8px !important;
            font-weight: bold !important;
            color: #000 !important;
        }
        .details-table tbody td {
            font-size: 8px !important;
        }
        .details-table .badge,
        .details-table .badge-overtime,
        .details-table .badge-regular {
            font-size: 7px !important;
            padding: 1px 4px !important;
            border-radius: 2px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .details-table .text-muted {
            color: #555 !important;
            font-size: 7.5px !important;
        }

        /* ========== قسم الصافي ========== */
        .p-3.bg-light {
            background: #f5f5f5 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            padding: 4px 6px !important;
            border-top: 1px solid #333 !important;
        }
        .p-3.bg-light .col-md-4 {
            padding: 2px !important;
        }
        .p-3.bg-light small {
            font-size: 7.5px !important;
        }
        .p-3.bg-light .fs-5 {
            font-size: 9.5px !important;
            font-weight: bold !important;
        }
        .p-3.bg-light .fs-5 small {
            font-size: 7px !important;
        }

        /* ========== فاصل بين الموظفين ========== */
        .employee-card + .employee-card {
            margin-top: 6px !important;
        }

        /* ========== الجدول الإجمالي (summary) ========== */
        table.table {
            font-size: 8.5px !important;
        }
        table.table th,
        table.table td {
            padding: 3px 4px !important;
            border: 1px solid #999 !important;
        }
        table.table thead th {
            background: #333 !important;
            color: #fff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-size: 8px !important;
        }
        table.table tfoot td {
            background: #e0e0e0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-weight: bold !important;
            font-size: 8.5px !important;
        }
        table.table .badge {
            font-size: 7px !important;
            padding: 1px 4px !important;
        }

        /* ========== منع فواصل الصفحات السيئة ========== */
        tr, .employee-card, .section-header {
            page-break-inside: avoid;
        }
        thead {
            display: table-header-group;
        }
        tfoot {
            display: table-row-group;
        }

        /* ========== إخفاء أيقونات font awesome غير الضرورية ========== */
        .fas, .far, .fab {
            color: inherit !important;
        }
    }
</style>

<div class="container-fluid py-4">

    {{-- Print Header --}}
    <div class="print-header">
        <h2>{{ config('app.company_name', 'الشركة') }}</h2>
        <h3>التقرير الشامل للخصومات والمكافآت</h3>
        <p>الفترة: {{ implode(' - ', $monthsLabels ?? []) }} | التاريخ: {{ now()->format('Y-m-d') }}</p>
    </div>

    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header bg-dark text-white py-3 no-print">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h4 class="mb-0"><i class="fas fa-chart-pie me-2"></i> التقرير الشامل الذكي</h4>
                <div class="d-flex gap-2">
                    <button class="btn btn-light btn-sm" onclick="expandAll()" type="button">
                        <i class="fas fa-expand-alt me-1"></i> توسيع الكل
                    </button>
                    <button class="btn btn-light btn-sm" onclick="collapseAll()" type="button">
                        <i class="fas fa-compress-alt me-1"></i> طي الكل
                    </button>
                    <button class="btn btn-warning btn-sm" onclick="window.print()" type="button">
                        <i class="fas fa-print me-1"></i> طباعة
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body">

            {{-- ============ الفلاتر ============ --}}
            <form id="filterForm" method="GET" action="{{ route('reports.comprehensive_penalties_bonuses') }}">
                <div class="filter-section no-print">
                    <div class="row g-3">

                        {{-- المشاريع --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">
                                <i class="fas fa-project-diagram text-primary"></i> المشاريع
                            </label>
                            <select name="project_ids[]" id="projectIds" multiple="multiple"
                                    class="form-select s2-multiple"
                                    data-placeholder="اختر المشاريع (يمكن اختيار أكثر من واحد)">
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ in_array($project->id, $selectedProjectIds) ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="filter-hint">💡 اكتب للبحث، واختر أكثر من مشروع</small>
                        </div>

                        {{-- الأقسام --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">
                                <i class="fas fa-building text-success"></i> الأقسام
                            </label>
                            <select name="department_ids[]" id="departmentIds" multiple="multiple"
                                    class="form-select s2-multiple"
                                    data-placeholder="كل الأقسام">
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ in_array($dept->id, $selectedDepartmentIds) ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="filter-hint">اتركه فارغاً = كل الأقسام</small>
                        </div>

                        {{-- الموظف --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">
                                <i class="fas fa-user text-info"></i> الموظف
                            </label>
                            <select name="employee_id" id="employeeId"
                                    class="form-select s2-single"
                                    data-placeholder="كل الموظفين">
                                <option value="">— كل الموظفين —</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ $selectedEmployeeId == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} | {{ $emp->job_number ?? 'EMP-'.$emp->id }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="filter-hint">اختر موظفاً واحداً أو اتركه فارغاً</small>
                        </div>

                        {{-- الأشهر --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt text-warning"></i> الأشهر
                            </label>
                            <select name="months[]" id="monthsSelect" multiple="multiple"
                                    class="form-select s2-multiple"
                                    data-placeholder="اختر الأشهر">
                                @php
                                    $currentYear = now()->year;
                                    $monthsList = [];
                                    for ($y = $currentYear + 1; $y >= $currentYear - 3; $y--) {
                                        for ($m = 12; $m >= 1; $m--) {
                                            $monthKey = sprintf('%04d-%02d', $y, $m);
                                            $monthsList[$monthKey] = \Carbon\Carbon::parse($monthKey . '-01')->locale('ar')->translatedFormat('F Y');
                                        }
                                    }
                                @endphp
                                @foreach($monthsList as $key => $label)
                                    <option value="{{ $key }}" {{ in_array($key, $selectedMonths) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="filter-hint">💡 يمكنك اختيار شهر واحد أو أكثر</small>
                        </div>

                        {{-- المحتوى --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">
                                <i class="fas fa-filter text-danger"></i> المحتوى
                            </label>
                            <select name="report_type" id="reportType" class="form-select">
                                <option value="both" {{ $reportType == 'both' ? 'selected' : '' }}>📊 الكل (خصومات + مكافآت)</option>
                                <option value="penalties" {{ $reportType == 'penalties' ? 'selected' : '' }}>📉 الخصومات فقط</option>
                                <option value="bonuses" {{ $reportType == 'bonuses' ? 'selected' : '' }}>🎁 المكافآت فقط</option>
                            </select>
                        </div>

                        {{-- نوع العرض --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">
                                <i class="fas fa-th-list text-secondary"></i> نوع التقرير
                            </label>
                            <select name="report_view" class="form-select">
                                <option value="detailed" {{ $reportView == 'detailed' ? 'selected' : '' }}>📋 تفصيلي (سجل بسجل)</option>
                                <option value="summary" {{ $reportView == 'summary' ? 'selected' : '' }}>📈 إجمالي فقط</option>
                            </select>
                        </div>

                        {{-- نوع المكافآت --}}
                        <div class="col-lg-4 col-md-6" id="bonusTypeContainer">
                            <label class="form-label">
                                <i class="fas fa-gift text-success"></i> نوع المكافآت
                            </label>
                            <select name="bonus_type_filter" class="form-select">
                                <option value="all" {{ $bonusTypeFilter == 'all' ? 'selected' : '' }}>كل المكافآت</option>
                                <option value="overtime_only" {{ $bonusTypeFilter == 'overtime_only' ? 'selected' : '' }}>⏰ الساعات الإضافية فقط</option>
                                <option value="no_overtime" {{ $bonusTypeFilter == 'no_overtime' ? 'selected' : '' }}>🚫 كل المكافآت ما عدا الساعات الإضافية</option>
                            </select>
                        </div>

                        {{-- العملة --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">
                                <i class="fas fa-coins text-warning"></i> العملة
                            </label>
                            <select name="currency" class="form-select">
                                <option value="all" {{ $selectedCurrency == 'all' ? 'selected' : '' }}>جميع العملات</option>
                                <option value="LYD" {{ $selectedCurrency == 'LYD' ? 'selected' : '' }}>🇱🇾 دينار ليبي</option>
                                <option value="USD" {{ $selectedCurrency == 'USD' ? 'selected' : '' }}>🇺🇸 دولار أمريكي</option>
                            </select>
                        </div>

                        {{-- أزرار --}}
                        <div class="col-lg-4 col-md-6 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1" style="height:44px;">
                                <i class="fas fa-search me-1"></i> عرض التقرير
                            </button>
                            <a href="{{ route('reports.comprehensive_penalties_bonuses') }}"
                               class="btn btn-outline-secondary"
                               style="height:44px; line-height:30px;"
                               title="إعادة تعيين">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            {{-- ============ الإحصائيات ============ --}}
            <div class="row g-3 mb-4">
                @if(in_array($reportType, ['both', 'penalties']))
                <div class="col-lg-3 col-md-6">
                    <div class="card stats-card shadow-sm" style="border-left: 4px solid #dc3545;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1 small">إجمالي الخصومات</h6>
                                    <h4 class="text-danger mb-0">{{ number_format($statistics['penalties']['LYD'], 2) }} د.ل</h4>
                                    @if($statistics['penalties']['USD'] > 0)
                                        <small class="text-primary d-block">${{ number_format($statistics['penalties']['USD'], 2) }}</small>
                                    @endif
                                    <small class="text-muted">{{ $statistics['penalties']['count'] }} سجل | {{ $statistics['penalties']['employees_count'] }} موظف</small>
                                </div>
                                <div class="icon-shape bg-danger bg-opacity-10">
                                    <i class="fas fa-arrow-down text-danger fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array($reportType, ['both', 'bonuses']))
                <div class="col-lg-3 col-md-6">
                    <div class="card stats-card shadow-sm" style="border-left: 4px solid #28a745;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1 small">إجمالي المكافآت</h6>
                                    <h4 class="text-success mb-0">{{ number_format($statistics['bonuses']['LYD'], 2) }} د.ل</h4>
                                    @if($statistics['bonuses']['USD'] > 0)
                                        <small class="text-primary d-block">${{ number_format($statistics['bonuses']['USD'], 2) }}</small>
                                    @endif
                                    <small class="text-muted">{{ $statistics['bonuses']['count'] }} سجل | {{ $statistics['bonuses']['employees_count'] }} موظف</small>
                                </div>
                                <div class="icon-shape bg-success bg-opacity-10">
                                    <i class="fas fa-arrow-up text-success fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card stats-card shadow-sm" style="border-left: 4px solid #3182ce;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1 small">مكافآت الساعات الإضافية</h6>
                                    <h4 class="text-primary mb-0">{{ number_format($statistics['bonuses']['overtime']['LYD'], 2) }} د.ل</h4>
                                    @if($statistics['bonuses']['overtime']['USD'] > 0)
                                        <small class="text-primary d-block">${{ number_format($statistics['bonuses']['overtime']['USD'], 2) }}</small>
                                    @endif
                                    <small class="text-muted">{{ $statistics['bonuses']['overtime']['count'] }} سجل</small>
                                </div>
                                <div class="icon-shape bg-primary bg-opacity-10">
                                    <i class="fas fa-clock text-primary fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($reportType == 'both')
                <div class="col-lg-3 col-md-6">
                    <div class="card stats-card shadow-sm" style="border-left: 4px solid #6c757d;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1 small">الصافي (خصومات - مكافآت)</h6>
                                    <h4 class="mb-0 {{ $statistics['net']['LYD'] >= 0 ? 'text-danger' : 'text-success' }}">
                                        {{ number_format(abs($statistics['net']['LYD']), 2) }} د.ل
                                    </h4>
                                    <small class="text-muted">{{ $statistics['total_employees'] }} موظف</small>
                                </div>
                                <div class="icon-shape bg-secondary bg-opacity-10">
                                    <i class="fas fa-balance-scale text-secondary fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- ============ التقرير ============ --}}
            <h5 class="mb-3 no-print">
                <i class="fas fa-list-alt text-primary me-2"></i>
                {{ $reportView == 'summary' ? 'التقرير الإجمالي' : 'التقرير التفصيلي' }}
                ({{ count($comprehensiveReport) }} موظف)
            </h5>

            @if($reportView == 'summary')
                {{-- ⭐ العرض الإجمالي --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>الموظف</th>
                                <th>القسم</th>
                                <th>المشروع</th>
                                <th>العملة</th>
                                @if(in_array($reportType, ['both', 'penalties']))
                                    <th>عدد الخصومات</th>
                                    <th>إجمالي الخصومات</th>
                                @endif
                                @if(in_array($reportType, ['both', 'bonuses']))
                                    <th>عدد المكافآت</th>
                                    <th>إجمالي المكافآت</th>
                                    <th>منها ساعات إضافية</th>
                                @endif
                                @if($reportType == 'both')
                                    <th>الصافي</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($comprehensiveReport as $empId => $data)
                                @php
                                    $emp = $data['employee'];
                                    $curSym = $emp['currency'] == 'LYD' ? 'د.ل' : '$';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-start">
                                        <strong>{{ $emp['name'] }}</strong>
                                        @if($emp['job_number'])
                                            <br><small class="text-muted">{{ $emp['job_number'] }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $emp['department'] }}</td>
                                    <td>{{ $emp['project'] }}</td>
                                    <td>
                                        <span class="badge {{ $emp['currency'] == 'LYD' ? 'bg-success' : 'bg-primary' }}">
                                            {{ $curSym }}
                                        </span>
                                    </td>
                                    @if(in_array($reportType, ['both', 'penalties']))
                                        <td>{{ $data['penalties']['count'] }}</td>
                                        <td class="text-danger fw-bold">{{ number_format($data['penalties']['total'], 2) }}</td>
                                    @endif
                                    @if(in_array($reportType, ['both', 'bonuses']))
                                        <td>{{ $data['bonuses']['count'] }}</td>
                                        <td class="text-success fw-bold">{{ number_format($data['bonuses']['total'], 2) }}</td>
                                        <td class="text-primary fw-bold">{{ number_format($data['bonuses']['overtime_total'], 2) }}</td>
                                    @endif
                                    @if($reportType == 'both')
                                        <td class="fw-bold {{ $data['net_type'] == 'penalty' ? 'text-danger' : 'text-success' }}">
                                            {{ number_format(abs($data['net']), 2) }}
                                            <small>({{ $data['net_type'] == 'penalty' ? 'خصم' : 'مكافأة' }})</small>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="15" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        لا توجد بيانات مطابقة
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($comprehensiveReport) > 0)
                            <tfoot class="table-secondary fw-bold">
                                <tr>
                                    <td colspan="5" class="text-end">الإجماليات:</td>
                                    @if(in_array($reportType, ['both', 'penalties']))
                                        <td>{{ $statistics['penalties']['count'] }}</td>
                                        <td class="text-danger">{{ number_format($statistics['penalties']['LYD'], 2) }}</td>
                                    @endif
                                    @if(in_array($reportType, ['both', 'bonuses']))
                                        <td>{{ $statistics['bonuses']['count'] }}</td>
                                        <td class="text-success">{{ number_format($statistics['bonuses']['LYD'], 2) }}</td>
                                        <td class="text-primary">{{ number_format($statistics['bonuses']['overtime']['LYD'], 2) }}</td>
                                    @endif
                                    @if($reportType == 'both')
                                        <td>{{ number_format(abs($statistics['net']['LYD']), 2) }}</td>
                                    @endif
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            @else
                {{-- ⭐ العرض التفصيلي --}}
                @forelse($comprehensiveReport as $empId => $data)
                    @php
                        $emp = $data['employee'];
                        $curSym = $emp['currency'] == 'LYD' ? 'د.ل' : '$';
                    @endphp

                    <div class="employee-card shadow-sm">
                        <div class="employee-card-header d-flex justify-content-between align-items-center flex-wrap gap-2"
                             data-bs-toggle="collapse"
                             data-bs-target="#emp-{{ $empId }}"
                             aria-expanded="true">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-chevron-down collapse-icon"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">
                                        <i class="fas fa-user-circle text-primary me-1"></i> {{ $emp['name'] }}
                                        @if($emp['job_number'])
                                            <small class="text-muted">({{ $emp['job_number'] }})</small>
                                        @endif
                                    </h6>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <span class="employee-info-badge bg-info text-white">
                                            <i class="fas fa-building me-1"></i>{{ $emp['department'] }}
                                        </span>
                                        <span class="employee-info-badge bg-secondary text-white">
                                            <i class="fas fa-project-diagram me-1"></i>{{ $emp['project'] }}
                                        </span>
                                        <span class="employee-info-badge {{ $emp['currency'] == 'LYD' ? 'bg-success' : 'bg-primary' }} text-white">
                                            {{ $curSym }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                @if(in_array($reportType, ['both', 'penalties']))
                                    <span class="totals-badge bg-danger text-white">
                                        <i class="fas fa-arrow-down me-1"></i>
                                        {{ number_format($data['penalties']['total'], 2) }} {{ $curSym }} ({{ $data['penalties']['count'] }})
                                    </span>
                                @endif
                                @if(in_array($reportType, ['both', 'bonuses']))
                                    <span class="totals-badge bg-success text-white">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        {{ number_format($data['bonuses']['total'], 2) }} {{ $curSym }} ({{ $data['bonuses']['count'] }})
                                    </span>
                                @endif
                                @if($reportType == 'both')
                                    <span class="totals-badge {{ $data['net_type'] == 'penalty' ? 'bg-danger' : 'bg-success' }} text-white">
                                        <i class="fas fa-balance-scale me-1"></i>
                                        {{ number_format(abs($data['net']), 2) }} {{ $curSym }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="collapse show" id="emp-{{ $empId }}">
                            <div class="card-body p-0">

                                {{-- الخصومات --}}
                                @if(in_array($reportType, ['both', 'penalties']) && $data['penalties']['count'] > 0)
                                    <div class="section-header penalties">
                                        <i class="fas fa-exclamation-triangle me-2"></i> تفاصيل الخصومات
                                        <span class="badge bg-danger ms-2">{{ $data['penalties']['count'] }}</span>
                                        <span class="float-end fw-bold">
                                            الإجمالي: {{ number_format($data['penalties']['total'], 2) }} {{ $curSym }}
                                        </span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover details-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="width:50px;">#</th>
                                                    <th class="text-center">التاريخ</th>
                                                    <th>نوع الخصم</th>
                                                    <th class="text-end">المبلغ</th>
                                                    <th>الملاحظات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['penalties']['records'] as $i => $r)
                                                    <tr>
                                                        <td class="text-center">{{ $i + 1 }}</td>
                                                        <td class="text-center">
                                                            <i class="far fa-calendar text-muted me-1"></i>{{ $r['date_formatted'] }}
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-danger bg-opacity-10 text-danger">{{ $r['type'] }}</span>
                                                        </td>
                                                        <td class="text-end text-danger fw-bold">
                                                            {{ number_format($r['amount'], 2) }} {{ $curSym }}
                                                        </td>
                                                        <td class="text-muted small">{{ $r['notes'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                {{-- المكافآت --}}
                                @if(in_array($reportType, ['both', 'bonuses']) && $data['bonuses']['count'] > 0)
                                    <div class="section-header bonuses">
                                        <i class="fas fa-gift me-2"></i> تفاصيل المكافآت
                                        <span class="badge bg-success ms-2">{{ $data['bonuses']['count'] }}</span>
                                        <span class="float-end fw-bold">
                                            الإجمالي: {{ number_format($data['bonuses']['total'], 2) }} {{ $curSym }}
                                        </span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover details-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="width:50px;">#</th>
                                                    <th class="text-center">التاريخ</th>
                                                    <th>نوع المكافأة</th>
                                                    <th class="text-end">المبلغ</th>
                                                    <th>الملاحظات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data['bonuses']['records'] as $i => $r)
                                                    <tr>
                                                        <td class="text-center">{{ $i + 1 }}</td>
                                                        <td class="text-center">
                                                            <i class="far fa-calendar text-muted me-1"></i>{{ $r['date_formatted'] }}
                                                        </td>
                                                        <td>
                                                            @if($r['is_overtime'])
                                                                <span class="badge-overtime">
                                                                    <i class="fas fa-clock me-1"></i>{{ $r['type'] }}
                                                                </span>
                                                            @else
                                                                <span class="badge-regular">
                                                                    <i class="fas fa-gift me-1"></i>{{ $r['type'] }}
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="text-end text-success fw-bold">
                                                            {{ number_format($r['amount'], 2) }} {{ $curSym }}
                                                        </td>
                                                        <td class="text-muted small">{{ $r['notes'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                {{-- الصافي --}}
                                @if($reportType == 'both')
                                    <div class="p-3 bg-light border-top">
                                        <div class="row text-center">
                                            <div class="col-md-4">
                                                <small class="text-muted d-block">إجمالي الخصومات</small>
                                                <span class="text-danger fw-bold fs-5">
                                                    {{ number_format($data['penalties']['total'], 2) }} {{ $curSym }}
                                                </span>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted d-block">إجمالي المكافآت</small>
                                                <span class="text-success fw-bold fs-5">
                                                    {{ number_format($data['bonuses']['total'], 2) }} {{ $curSym }}
                                                </span>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted d-block">الصافي</small>
                                                <span class="{{ $data['net_type'] == 'penalty' ? 'text-danger' : 'text-success' }} fw-bold fs-5">
                                                    {{ number_format(abs($data['net']), 2) }} {{ $curSym }}
                                                    <small>({{ $data['net_type'] == 'penalty' ? 'خصم' : 'مكافأة' }})</small>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-search fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد بيانات مطابقة للفلاتر المحددة</h5>
                        </div>
                    </div>
                @endforelse
            @endif
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- 2. سكربت Select2 --}}
{{-- ============================================================ --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
(function() {
    'use strict';

    function initSelect2(attempts) {
        attempts = attempts || 0;

        if (typeof window.jQuery === 'undefined') {
            if (attempts > 100) { console.error('❌ jQuery لم يُحمَّل'); return; }
            return setTimeout(function() { initSelect2(attempts + 1); }, 100);
        }

        var $ = window.jQuery;

        if (typeof $.fn.select2 === 'undefined') {
            if (attempts > 100) { console.error('❌ Select2 لم يُحمَّل'); return; }
            var s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            s.onload = function() { initSelect2(attempts + 1); };
            s.onerror = function() { console.error('❌ فشل تحميل Select2'); };
            document.head.appendChild(s);
            return;
        }

        $(function() {
            var $multi = $('select.s2-multiple');
            var $single = $('select.s2-single');

            console.log('🔍 عناصر متعددة:', $multi.length, '| عناصر فردية:', $single.length);

            $multi.add($single).each(function() {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    try { $(this).select2('destroy'); } catch(e) {}
                }
            });

            if ($multi.length) {
                $multi.select2({
                    theme: 'bootstrap-5',
                    placeholder: function() { return $(this).data('placeholder') || 'اختر...'; },
                    allowClear: true, width: '100%', dir: 'rtl', closeOnSelect: false,
                    language: {
                        noResults: function() { return 'لا توجد نتائج'; },
                        searching: function() { return 'جاري البحث...'; },
                        inputTooShort: function() { return 'اكتب للبحث...'; },
                        removeAllItems: function() { return 'إزالة الكل'; }
                    }
                });
            }

            if ($single.length) {
                $single.select2({
                    theme: 'bootstrap-5',
                    placeholder: function() { return $(this).data('placeholder') || 'اختر...'; },
                    allowClear: true, width: '100%', dir: 'rtl',
                    language: {
                        noResults: function() { return 'لا توجد نتائج'; },
                        searching: function() { return 'جاري البحث...'; }
                    }
                });
            }

            console.log('✅ تمت تهيئة Select2 بنجاح');

            $('#projectIds').on('change', function() {
                reloadDepartments();
                setTimeout(reloadEmployees, 400);
            });

            $('#departmentIds').on('change', function() {
                reloadEmployees();
            });

            $('select[name="currency"]').on('change', function() {
                reloadDepartments();
                setTimeout(reloadEmployees, 400);
            });

            var reportTypeEl = document.getElementById('reportType');
            var bonusTypeEl = document.getElementById('bonusTypeContainer');
            function toggleBonus() {
                if (reportTypeEl && bonusTypeEl) {
                    bonusTypeEl.style.display = (reportTypeEl.value === 'penalties') ? 'none' : 'block';
                }
            }
            if (reportTypeEl) {
                reportTypeEl.addEventListener('change', toggleBonus);
                toggleBonus();
            }
        });
    }

    window.reloadDepartments = function() {
        var $ = window.jQuery;
        if (!$ || !$.fn.select2) return;

        var projectIds = $('#projectIds').val() || [];
        var currency = $('select[name="currency"]').val() || 'all';

        $.ajax({
            url: '{{ route("reports.get_departments_by_projects") }}',
            type: 'GET',
            data: { project_ids: projectIds, currency: currency },
            success: function(response) {
                var $deptSelect = $('#departmentIds');
                var currentSelected = $deptSelect.val() || [];
                $deptSelect.empty();

                if (response.departments && response.departments.length) {
                    response.departments.forEach(function(dept) {
                        var isSelected = currentSelected.indexOf(dept.id.toString()) !== -1;
                        $deptSelect.append(new Option(dept.name, dept.id, isSelected, isSelected));
                    });
                }
                $deptSelect.trigger('change.select2');
                console.log('✅ تم تحديث الأقسام:', response.departments.length);
            },
            error: function(xhr) { console.error('❌ فشل تحديث الأقسام:', xhr.status); }
        });
    };

    window.reloadEmployees = function() {
        var $ = window.jQuery;
        if (!$ || !$.fn.select2) return;

        var projectIds = $('#projectIds').val() || [];
        var departmentIds = $('#departmentIds').val() || [];
        var currency = $('select[name="currency"]').val() || 'all';

        $.ajax({
            url: '{{ route("reports.get_employees_by_filters") }}',
            type: 'GET',
            data: { project_ids: projectIds, department_ids: departmentIds, currency: currency },
            success: function(response) {
                var $empSelect = $('#employeeId');
                var currentSelected = $empSelect.val();
                $empSelect.empty().append(new Option('— كل الموظفين —', ''));

                if (response.employees && response.employees.length) {
                    response.employees.forEach(function(emp) {
                        var isSelected = (currentSelected == emp.id);
                        $empSelect.append(new Option(
                            emp.name + ' | ' + emp.job_number,
                            emp.id, isSelected, isSelected
                        ));
                    });
                }
                $empSelect.trigger('change.select2');
                console.log('✅ تم تحديث الموظفين:', response.employees.length);
            },
            error: function(xhr) { console.error('❌ فشل تحديث الموظفين:', xhr.status); }
        });
    };

    initSelect2(0);
})();

function expandAll() {
    document.querySelectorAll('.collapse').forEach(function(el) {
        if (!el.classList.contains('show') && window.bootstrap) {
            new bootstrap.Collapse(el, { toggle: true });
        }
    });
}
function collapseAll() {
    document.querySelectorAll('.collapse.show').forEach(function(el) {
        if (window.bootstrap) {
            new bootstrap.Collapse(el, { toggle: true });
        }
    });
}
</script>
@endsection