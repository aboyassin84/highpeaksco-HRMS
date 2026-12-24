@extends('layouts.app')

@section('title', 'تقرير الخصومات والمكافآت')

@section('content')
@php
    $selectedDepartmentFilter = $selectedDepartmentFilter ?? 'all';
    $pendingPenaltyIds = $pendingPenaltyIds ?? [];
    $pendingBonusIds = $pendingBonusIds ?? [];
@endphp
<style>
    .sticky-totals {
        position: sticky;
        top: 0;
        background: white;
        padding: 10px 0;
        border-bottom: 1px solid #dee2e6;
        z-index: 100;
    }
    .tab-content {
        margin-top: 20px;
    }
    .print-btn {
        margin-bottom: 10px;
    }
    .filter-form {
        position: relative;
    }
    .nav-link {
        color: blue;
        transition: 0.3s;
    }
    .nav-link:hover {
        color: #ff6600;
    }
    .details {
        font-size: 16px;
        background-color: #e6f2ff;
        border: 1px solid #ccc;
        padding: 1px 16px;
        border-radius: 15px;
    }
    .deleted-row {
        background-color: #ffe6e6;
    }
    .exempted-row {
        background-color: #e6ffe6;
    }
    .currency-badge-lyd {
        background-color: #28a745;
        color: white;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
    }
    .currency-badge-usd {
        background-color: #007bff;
        color: white;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
    }
    @media print {
        .no-print, .nav-tabs, .sticky-totals, .modal, .btn {
            display: none !important;
        }
        .table-responsive {
            overflow: visible !important;
        }
        table {
            width: 100% !important;
            font-size: 12px;
        }
        body {
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .print-header, .print-totals {
            display: block !important;
            text-align: center;
            margin-bottom: 20px;
        }
        .currency-badge-lyd, .currency-badge-usd {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
    .print-header, .print-totals {
        display: none;
    }
    .stats-card {
        border-left: 4px solid;
        height: 100%;
    }
    .stats-card.total {
        border-left-color: #dc3545;
    }
    .stats-card.exempted {
        border-left-color: #ffc107;
    }
    .stats-card.net {
        border-left-color: #28a745;
    }
    .filter-form .form-label {
        display: block;
        width: 100%;
        text-align: center;
        color: #334155;
        font-weight: 700;
        font-size: .85rem;
        margin-bottom: 8px;
    }
    .filter-form .form-control,
    .filter-form .form-select,
    .filter-form .select2-container--default .select2-selection--single {
        border-radius: 12px !important;
        border: 1px solid #cfd8e3 !important;
        min-height: 44px;
        text-align: center;
        text-align-last: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 42px !important;
        text-align: center !important;
        padding-right: 12px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px !important;
    }
    .select2-container--default .select2-results__option--highlighted,
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: linear-gradient(135deg, #0f3d6e, #0f766e) !important;
        color: #fff !important;
    }
    .select2-container--default .select2-results__option--highlighted .att-center-opt,
    .select2-container--default .select2-results__option--highlighted .dir-opt-name {
        color: #fff !important;
    }
    .dir-select2-dropdown .select2-results__option,
    .select2-results__option,
    .select2-results__option--selectable {
        text-align: center !important;
        padding: 5px 12px;
    }
    .dir-opt {
        display: flex;
        align-items: center;
        justify-content: center !important;
        gap: 10px;
        width: 100%;
        min-height: 26px;
    }
    .dir-opt-avatar {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: linear-gradient(135deg, #0f3d6e, #1d6f9c);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .72rem;
        flex-shrink: 0;
    }
    .dir-opt-name { font-weight: 700; color: #0f3d6e; line-height: 1.3; }
    .dir-opt-job {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fdba74;
        border-radius: 999px;
        padding: 1px 7px;
        font-size: .62rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .dir-select2-dropdown {
        border: 0 !important;
        border-radius: 14px !important;
        box-shadow: 0 18px 40px rgba(15, 61, 110, .18) !important;
        z-index: 1060 !important;
    }
    .dir-select2-dropdown .select2-search__field {
        border: 1px solid #cfe0ee !important;
        border-radius: 10px !important;
        padding: 8px 12px !important;
        text-align: center;
    }
    .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-job {
        background: rgba(255,255,255,.18);
        color: #ffedd5;
        border-color: rgba(255,255,255,.35);
    }
    .select2-container--default .dir-select2-selection {
        height: 44px !important;
        border: 1px solid #cfd8e3 !important;
        border-radius: 12px !important;
    }
    .select2-container--default .dir-select2-selection .select2-selection__rendered {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .att-center-opt {
        display: block;
        width: 100%;
        text-align: center !important;
    }
    .filter-form .row {
        --bs-gutter-x: 1rem;
    }
    .filter-form .btn-filter {
        height: 44px;
        border-radius: 12px;
        font-weight: 700;
        background: #2563eb;
        border: 0;
    }
    .pb-pen-card {
        border: 0 !important;
        border-radius: 16px;
        overflow: hidden;
        color: #fff;
    }
    .pb-pen-card .card-title {
        color: #fff !important;
        text-align: center;
        font-weight: 800;
        margin-bottom: 12px;
    }
    .pb-pen-lyd {
        background: linear-gradient(135deg, #5c4d5a, #7a6574);
    }
    .pb-pen-usd {
        background: linear-gradient(135deg, #1e3a5f, #3d6d99);
    }
    .pb-pen-card .pb-pen-item small {
        color: rgba(255,255,255,.8) !important;
        display: block;
    }
    .pb-pen-card .pb-pen-item p {
        color: #fff !important;
        margin-bottom: 0;
        font-weight: 800;
    }
    .pb-pen-card .pb-pen-net {
        background: rgba(255,255,255,.18);
        border-radius: 12px;
    }
    .pb-edit-modal {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 22px 44px rgba(15, 61, 110, .2);
    }
    .pb-edit-header {
        background: linear-gradient(135deg, #0f3d6e, #1d6f9c);
        color: #fff;
        border: 0;
        padding: 16px 20px;
    }
    .pb-edit-header .modal-title {
        font-weight: 800;
        color: #fff;
    }
    .pb-edit-modal .modal-body { padding: 22px 22px 8px; }
    .pb-edit-modal .form-label {
        display: block;
        width: 100%;
        text-align: center;
        font-size: .8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .pb-edit-lbl-emp { color: #1d6f9c; }
    .pb-edit-lbl-type { color: #0f766e; }
    .pb-edit-lbl-amount { color: #b45309; }
    .pb-edit-lbl-date { color: #6366f1; }
    .pb-edit-lbl-notes { color: #c2410c; }
    .pb-edit-field {
        display: flex;
        align-items: center;
        gap: 10px;
        border-radius: 14px;
        padding: 0 14px;
        min-height: 48px;
    }
    .pb-edit-field i { width: 18px; text-align: center; }
    .pb-edit-field .form-control,
    .pb-edit-field .form-select {
        border: 0 !important;
        min-height: 46px;
        box-shadow: none !important;
        background: transparent;
        text-align: center;
        text-align-last: center;
    }
    .pb-edit-emp { background: #eef7ff; border: 1px solid #93c5fd; }
    .pb-edit-emp i { color: #1d6f9c; }
    .pb-edit-type { background: #ecfdf5; border: 1px solid #6ee7b7; }
    .pb-edit-type i { color: #0f766e; }
    .pb-edit-amount { background: #fff7ed; border: 1px solid #fdba74; }
    .pb-edit-amount i { color: #c2410c; }
    .pb-edit-date { background: #eef2ff; border: 1px solid #a5b4fc; }
    .pb-edit-date i { color: #4f46e5; }
    .pb-edit-notes { background: #fff7ed; border: 1px solid #fdba74; }
    .pb-edit-notes i { color: #ea580c; }
    .pb-edit-modal .modal-footer {
        border: 0;
        padding: 8px 22px 20px;
        gap: 8px;
    }
    .pb-edit-save {
        background: #2563eb;
        color: #fff;
        border: 0;
        border-radius: 12px;
        font-weight: 800;
        padding: 10px 18px;
    }
    .pb-edit-save:hover { background: #1d4ed8; color: #fff; }
    .pb-mini-row {
        justify-content: center;
    }
    .pb-mini-card {
        border: 0 !important;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(15, 61, 110, .08);
    }
    .pb-mini-card .card-body {
        padding: 4px 12px;
        text-align: center;
    }
    .pb-mini-card .card-title {
        font-weight: 800;
        font-size: .92rem;
        margin-bottom: 8px;
    }
    .pb-mini-lyd {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        color: #166534;
    }
    .pb-mini-usd {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #1e40af;
    }
    .pb-mini-pen-emp {
        background: linear-gradient(135deg, #fff7ed, #ffedd5);
        color: #9a3412;
    }
    .pb-mini-bon-emp {
        background: linear-gradient(135deg, #f5f3ff, #ede9fe);
        color: #5b21b6;
    }
    .pb-mini-card .card-text {
        margin-bottom: 4px;
    }
    .pb-mini-card small {
        color: inherit;
        opacity: .8;
        font-weight: 700;
    }
    #container table.DataTable th,
    #container table.DataTable td,
    #container .dataTables_wrapper table th,
    #container .dataTables_wrapper table td,
    #container table.dataTable th.dt-type-numeric,
    #container table.dataTable td.dt-type-numeric,
    #container table.dataTable th.dt-left,
    #container table.dataTable td.dt-left,
    #container table.dataTable th.dt-right,
    #container table.dataTable td.dt-right {
        text-align: center !important;
        vertical-align: middle !important;
    }
</style>
            
<div class="container">
    <div class="col-lg-12 col-md-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white bg-dark position-relative text-center">
                <h4 class="mb-0">📊 تقرير الخصومات والمكافآت</h4>
                
                <!-- زر الإجراء الجماعي في الجانب الأيسر -->
                @can('إضافة')
                    <a href="{{ route('salary.bulk.action') }}" class="btn btn-sm btn-light position-absolute start-0 top-50 translate-middle-y ms-2 no-print locked-sensitive">
                        ➕ إضافة إجراء جماعي
                    </a>
                @endcan
                @can('عرض المرتبات')
                @cannot('View')
                    <!-- زر المحذوفات في الجانب الأيمن -->
                    <a href="{{ route('reports.deleted_records') }}" class="btn btn-sm btn-danger position-absolute end-0 top-50 translate-middle-y me-2 no-print">
                        🗑️ المحذوفات
                    </a>
                     @endcannot
                @endcan
            </div>

            <div class="card-body" id="container">
                <!-- رسائل الحالة -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                        ✅ {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        ❌ {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>⚠ {{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                    </div>
                @endif
                
                <div id="month-locked-warning" class="alert alert-danger text-center mt-4 d-none">
                    <strong>🔒 الشهر معتمد (مقفل)</strong><br>
                    لا يمكن إضافة أو تعديل أو حذف أي خصومات أو مكافآت في هذا الشهر.
                </div>

                <!-- نموذج التصفية -->
                <form id="filterForm" method="GET" action="{{ route('reports.penalties_and_bonuses') }}" class="mb-4 no-print filter-form">
                    <div class="row g-3 mb-2">
                        <div class="col-md-4">
                            <div class="form-group text-center">
                                <label for="projectSelect" class="form-label d-block">المشروع:</label>
                                <select name="project_id" class="form-control select2" id="projectSelect" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group text-center">
                                <label for="departmentFilter" class="form-label d-block">فلتر الأقسام</label>
                                <select name="department_filter" id="departmentFilter" class="form-select select2">
                                <option value="all" {{ ($selectedDepartmentFilter ?? 'all') == 'all' ? 'selected' : '' }}>كل الأقسام</option>
                                <option value="operational_only" {{ ($selectedDepartmentFilter ?? '') == 'operational_only' ? 'selected' : '' }}>
                                    القوة التشغيلية و العمالة فقط
                                </option>
                                <option value="except_operational" {{ ($selectedDepartmentFilter ?? '') == 'except_operational' ? 'selected' : '' }}>
                                    كل الأقسام ما عدا التشغيلية
                                </option>
                                <option disabled>──────────</option>
                                @foreach($departments as $dept)
                                    @if(!str_contains($dept->name, 'القوة التشغيلية و العمالة'))
                                        <option value="dept_{{ $dept->id }}"
                                            {{ ($selectedDepartmentFilter ?? '') == 'dept_' . $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endif
                                @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group text-center">
                                <label for="employeeSelect" class="form-label d-block">الموظف:</label>
                                <select name="employee_id" class="form-control select2" id="employeeSelect" data-placeholder="ابحث بالاسم أو الرقم الوظيفي">
                                    <option value="">كل الموظفين</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}
                                            data-base-salary="{{ $employee->base_salary }}"
                                            data-shift-hours="{{ $employee->shift ? $employee->shift->hours : 0 }}"
                                            data-currency="{{ $employee->currency }}"
                                            data-hire-date="{{ $employee->hire_date }}"
                                            data-job-number="{{ $employee->job_number ?: ('EMP-'.$employee->id) }}">
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 justify-content-center">
                        <div class="col-md-4">
                            <div class="form-group text-center">
                                <label for="monthPicker" class="form-label d-block">الشهر:</label>
                                <input type="text" class="form-control date-picker" name="month" id="monthPicker"
                                    value="{{ $month }}" placeholder="YYYY-MM" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group text-center">
                                <label for="currencySelect" class="form-label d-block">العملة:</label>
                                <select name="currency" class="form-control select2" id="currencySelect">
                                    <option value="all" {{ request('currency') == 'all' ? 'selected' : '' }}>جميع العملات</option>
                                    <option value="LYD" {{ request('currency') == 'LYD' ? 'selected' : '' }}>🇱🇾 دينار ليبي</option>
                                    <option value="USD" {{ request('currency') == 'USD' ? 'selected' : '' }}>🇺🇸 دولار أمريكي</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 btn-filter">تصفية</button>
                        </div>
                    </div>
                </form>
                
                <!-- الإجماليات الثابتة مع العملات -->
                <div class="sticky-totals no-print">
                    <!-- صف الخصومات -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card stats-card total pb-pen-card pb-pen-lyd shadow-sm h-100">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-money-bill-wave me-1"></i> إجمالي الخصومات (دينار ليبي)
                                    </h6>
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="text-center p-2 pb-pen-item">
                                                <small>قبل الإعفاء</small>
                                                <p class="fw-bold mb-0">
                                                    {{ number_format($totalPenaltiesData['LYD']['total_penalties'] ?? 0, 2) }} د.ل
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-center p-2 pb-pen-item">
                                                <small>الإعفاءات</small>
                                                <p class="fw-bold mb-0">
                                                    -{{ number_format($totalPenaltiesData['LYD']['exempted_penalties'] ?? 0, 2) }} د.ل
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-center p-2 pb-pen-item pb-pen-net">
                                                <small>الصافي المطبق</small>
                                                <p class="fw-bold mb-0">
                                                    {{ number_format($totalPenaltiesData['LYD']['net_applied_penalties'] ?? 0, 2) }} د.ل
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card stats-card total border-primary pb-pen-card pb-pen-usd shadow-sm h-100">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-dollar-sign me-1"></i> إجمالي الخصومات (دولار أمريكي)
                                    </h6>
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="text-center p-2 pb-pen-item">
                                                <small>قبل الإعفاء</small>
                                                <p class="fw-bold mb-0">
                                                    {{ number_format($totalPenaltiesData['USD']['total_penalties'] ?? 0, 2) }}$
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-center p-2 pb-pen-item">
                                                <small>الإعفاءات</small>
                                                <p class="fw-bold mb-0">
                                                    -{{ number_format($totalPenaltiesData['USD']['exempted_penalties'] ?? 0, 2) }}$
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="text-center p-2 pb-pen-item pb-pen-net">
                                                <small>الصافي المطبق</small>
                                                <p class="fw-bold mb-0">
                                                    {{ number_format($totalPenaltiesData['USD']['net_applied_penalties'] ?? 0, 2) }}$
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- صف المكافآت والإحصائيات -->
                    <div class="row mt-2 pb-mini-row">
                        <div class="col-md-3 mb-3">
                            <div class="card pb-mini-card pb-mini-lyd h-100">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-gift me-1"></i> مكافآت (دينار)
                                    </h6>
                                    <p class="card-text fw-bold fs-5 mb-1">
                                        {{ number_format($bonuses->where('employee.currency', 'LYD')->sum('amount'), 2) }} د.ل
                                    </p>
                                    <small>
                                        عدد: {{ $bonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'LYD')->count() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card pb-mini-card pb-mini-usd h-100">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-gift me-1"></i> مكافآت (دولار)
                                    </h6>
                                    <p class="card-text fw-bold fs-5 mb-1">
                                        {{ number_format($bonuses->where('employee.currency', 'USD')->sum('amount'), 2) }}$
                                    </p>
                                    <small>
                                        عدد: {{ $bonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'USD')->count() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stats-card pb-mini-card pb-mini-pen-emp h-100">
                                <div class="card-body">
                                    <h6 class="card-title">👥 الموظفين بخصم</h6>
                                    <p class="card-text fw-bold fs-3">{{ $penalties->pluck('employee_id')->unique()->count() }}</p>
                                    <small>
                                        دينار: {{ $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->pluck('employee_id')->unique()->count() }} |
                                        دولار: {{ $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->pluck('employee_id')->unique()->count() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card pb-mini-card pb-mini-bon-emp h-100">
                                <div class="card-body">
                                    <h6 class="card-title">👥 الموظفين بمكافآت</h6>
                                    <p class="card-text fw-bold fs-3">{{ $bonuses->pluck('employee_id')->unique()->count() }}</p>
                                    <small>
                                        دينار: {{ $bonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'LYD')->pluck('employee_id')->unique()->count() }} |
                                        دولار: {{ $bonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'USD')->pluck('employee_id')->unique()->count() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- زر اعتماد مكافأة الساعات الإضافية -->
                @can('اعتماد الاضافي')
                    @if ($selectedEmployeeId && !($isMonthLocked ?? false))
                        <button class="btn btn-primary no-print mb-3" data-bs-toggle="modal" data-bs-target="#addOvertimeBonusModal">
                            <i class="fas fa-clock me-1"></i> اعتماد مكافآت الساعات الإضافية
                        </button>
                    @elseif ($selectedEmployeeId)
                        <button class="btn btn-secondary disabled no-print mb-3">
                            <i class="fas fa-clock me-1"></i> اعتماد مكافآت الساعات الإضافية (مقفل)
                        </button>
                    @endif
                @endcan

                <!-- تبويبات -->
                <ul class="nav nav-tabs no-print" id="reportTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary" type="button" role="tab" aria-controls="summary" aria-selected="true">📈 ملخص إجمالي</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="penalties-tab" data-bs-toggle="tab" data-bs-target="#penalties" type="button" role="tab" aria-controls="penalties" aria-selected="false">📋 تفاصيل الخصومات</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bonuses-tab" data-bs-toggle="tab" data-bs-target="#bonuses" type="button" role="tab" aria-controls="bonuses" aria-selected="false">📋 تفاصيل المكافآت</button>
                    </li>
                    @cannot('View')
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="deleted-tab" data-bs-toggle="tab" data-bs-target="#deleted" type="button" role="tab" aria-controls="deleted" aria-selected="false">🗑️ المحذوفات</button>
                    </li>
                     @endcannot
                </ul>

                <div class="tab-content" id="reportTabContent">
                    <!-- تبويب ملخص إجمالي -->
                    <div class="tab-pane fade show active" id="summary" role="tabpanel" aria-labelledby="summary-tab">
                        <h5 class="mt-4">📈 ملخص إجمالي للموظفين</h5>
                        <button class="btn btn-secondary print-btn no-print" onclick="window.printTable('summary-table', 'ملخص إجمالي للخصومات والمكافآت')">🖨 طباعة الملخص</button>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center DataTable" id="summary-table">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">أيام التأخير</th>
                                        <th class="text-center">أيام الغياب</th>
                                        <th class="text-center">ساعات إضافية</th>
                                        <th class="text-center">الخصومات</th>
                                        <th class="text-center">المكافآت</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($summary as $employeeId => $data)
                                        @php
                                            $employeeCurrency = $data['currency'] ?? 'LYD';
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $data['name'] ?? 'غير متوفر' }}
                                                @if(!empty($data['job_number']))
                                                    ({{ $data['job_number'] }})
                                                @endif
                                            </td>
                                            <td>{{ $data['department_name'] ?? '-' }}</td>
                                            <td>
                                                <span class="currency-badge-{{ strtolower($employeeCurrency) }}">
                                                    {{ $employeeCurrency == 'LYD' ? 'د.ل' : '$' }}
                                                </span>
                                            </td>
                                            <td>{{ $data['total_late_days'] > 0 ? $data['total_late_days'] : '-' }}</td>
                                            <td>{{ $data['total_absence_days'] > 0 ? $data['total_absence_days'] : '-' }}</td>
                                            <td>{{ $data['total_overtime_hours'] > 0 ? number_format($data['total_overtime_hours'], 2) : '-' }}</td>
                                            <td class="{{ $data['total_penalties'] > 0 ? 'text-danger' : '' }}">
                                                {{ $data['total_penalties'] > 0 ? number_format($data['total_penalties'], 2) : '-' }}
                                            </td>
                                            <td class="{{ $data['total_bonuses'] > 0 ? 'text-success' : '' }}">
                                                {{ $data['total_bonuses'] > 0 ? number_format($data['total_bonuses'], 2) : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-secondary">
                                    <tr>
                                        <td colspan="7" class="text-end fw-bold">الإجماليات:</td>
                                        <td class="text-danger fw-bold">{{ number_format(array_sum(array_column($summary, 'total_penalties')), 2) }}</td>
                                        <td class="text-success fw-bold">{{ number_format(array_sum(array_column($summary, 'total_bonuses')), 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- تبويب تفاصيل الخصومات -->
                    <div class="tab-pane fade" id="penalties" role="tabpanel" aria-labelledby="penalties-tab">
                        <h5 class="mt-4">📋 تفاصيل الخصومات</h5>
                        <div class="alert alert-info mb-3">
                            <strong>ملاحظة:</strong> يتم تلوين الصفوف باللون الأخضر الفاتح للخصومات المعفاة
                        </div>
                        <button class="btn btn-secondary print-btn no-print" onclick="window.printTable('penalties-table', 'تفاصيل الخصومات')">🖨 طباعة الخصومات</button>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center DataTable" id="penalties-table">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">نوع الخصم</th>
                                        <th class="text-center">الدقائق</th>
                                        <th class="text-center">المبلغ</th>
                                        <th class="text-center">تاريخ التطبيق</th>
                                        <th class="text-center">الملاحظات</th>
                                        <th class="text-center no-print">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $currentMonth = \Carbon\Carbon::now()->startOfMonth();
                                    @endphp
                                    @foreach ($penalties as $penalty)
                                        @if ($penalty->employee)
                                            @php
                                                $penaltyMonth = \Carbon\Carbon::parse($penalty->applied_date)->startOfMonth();
                                                $isCurrentMonth = $penaltyMonth->equalTo($currentMonth);
                                                $isAbsencePenalty = Str::contains($penalty->notes ?? '', 'غياب بخصم');
                                                $isExempted = Str::contains($penalty->notes, ['معفى', 'معافى', 'عفا', 'exempt', 'exempted']);
                                                $employeeCurrency = $penalty->employee->currency ?? 'LYD';
                                            @endphp
                                            <tr class="{{ $isExempted ? 'exempted-row' : '' }}">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $penalty->employee->name ?? 'غير متوفر' }}
                                                    @if($penalty->employee && !empty($penalty->employee->job_number))
                                                        ({{ $penalty->employee->job_number }})
                                                    @endif
                                                </td>
                                                <td>{{ $penalty->employee->department->name ?? '-' }}</td>
                                                <td>
                                                    <span class="currency-badge-{{ strtolower($employeeCurrency) }}">
                                                        {{ $employeeCurrency == 'LYD' ? 'د.ل' : '$' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($penalty->penalty)
                                                        {{ $penalty->penalty->name }}
                                                    @elseif ($isAbsencePenalty)
                                                        غياب
                                                    @elseif (Str::contains($penalty->notes, 'انصراف مبكر'))
                                                        انصراف مبكر
                                                    @elseif (filled($penalty->notes))
                                                        {{ $penalty->notes }}
                                                    @else
                                                        _____
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($penalty->penalty && in_array($penalty->penalty->rule_type, ['single_late', 'cumulative_late']))
                                                        {{ $penalty->attendance?->late_minutes ?? '-' }}
                                                    @elseif (Str::contains($penalty->notes, 'انصراف مبكر'))
                                                        {{ $penalty->attendance?->absence_minutes ?? '-' }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="{{ $isExempted ? 'text-warning fw-bold' : 'text-danger' }}">
                                                    {{ number_format($penalty->amount, 2) }}
                                                    @if($isExempted)
                                                        <br><small class="text-muted">(معفى)</small>
                                                    @endif
                                                </td>
                                                <td>{{ $penalty->applied_date }}</td>
                                                <td>{{ $penalty->notes ?? '-' }}</td>
                                                <td class="no-print">
    @if (!$isMonthLocked)
        @if ($isAbsencePenalty)
            @can('تعديل')
                <button class="btn btn-info btn-sm py-0 px-1 convert-absence-btn"
                        data-id="{{ $penalty->id }}"
                        data-employee="{{ $penalty->employee->name }}"
                        data-employee-id="{{ $penalty->employee_id }}"
                        data-notes="{{ $penalty->notes }}"
                        data-amount="{{ $penalty->amount }}"
                        data-date="{{ $penalty->applied_date }}">
                    🔄 تحويل إلى إجازة
                </button>
            @endcan
        @else
            @can('تعديل')
                <button class="btn btn-warning btn-sm py-0 px-1 edit-penalty-btn"
                        data-id="{{ $penalty->id }}"
                        data-employee="{{ $penalty->employee->name }}"
                        data-type="@if ($penalty->penalty) {{ $penalty->penalty->name }} @elseif (Str::contains($penalty->notes ?? '', 'غياب بخصم')) غياب @elseif (Str::contains($penalty->notes, 'انصراف مبكر')) انصراف مبكر @elseif (filled($penalty->notes)) {{ $penalty->notes }} @else ____ @endif"
                        data-amount="{{ $penalty->amount }}"
                        data-date="{{ $penalty->applied_date }}"
                        data-notes="{{ $penalty->notes }}"
                        data-penalty-id="{{ $penalty->penalty_id ?? '' }}"
                        data-employee-id="{{ $penalty->employee_id }}">
                    ✏ تعديل
                </button>
            @endcan
            
            {{-- التحقق من وجود طلب معلق --}}
            @php
                $pendingRequest = isset($pendingPenaltyIds[$penalty->id]);
            @endphp
            
            @if ($pendingRequest)
                {{-- إذا كان هناك طلب معلق --}}
                @can('الحذف المعلق')
                    <a href="{{ route('deletion-requests.pending') }}" class="badge bg-warning text-dark text-decoration-none" title="اضغط لعرض طلبات الحذف المعلقة">
                        ⏳ قيد المراجعة <i class="fas fa-external-link-alt ms-1 small"></i>
                    </a>
                @else
                    {{-- للمستخدم العادي: نص فقط --}}
                    <span class="badge bg-warning text-dark" title="في انتظار موافقة الإدارة">
                        ⏳ قيد المراجعة
                    </span>
                @endcan
            @else
                {{-- لا يوجد طلب معلق، نظهر أزرار الحذف حسب الصلاحية --}}
                @can('حذف الخصومات')
                    @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'purchase_manager']))
                        {{-- للأدمن: حذف فوري --}}
                        <button class="btn btn-danger btn-sm py-0 px-1 delete-immediate-btn"
                                data-id="{{ $penalty->id }}"
                                data-type="penalty"
                                data-name="{{ $penalty->employee->name }}">
                            🗑 حذف
                        </button>
                    @else
                        {{-- للمستخدم العادي: طلب حذف --}}
                        <button class="btn btn-secondary btn-sm py-0 px-1 request-delete-btn"
                                data-id="{{ $penalty->id }}"
                                data-type="penalty"
                                data-name="{{ $penalty->employee->name }}">
                            ⏳ طلب حذف
                        </button>
                    @endif
                @endcan
            @endif
        @endif
    @else
        <span class="text-muted">غير متاح (شهر معتمد)</span>
    @endif
</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- تبويب تفاصيل المكافآت -->
                    <div class="tab-pane fade" id="bonuses" role="tabpanel" aria-labelledby="bonuses-tab">
                        <h5 class="mt-4">📋 تفاصيل المكافآت</h5>
                        <button class="btn btn-secondary print-btn no-print" onclick="window.printTable('bonuses-table', 'تفاصيل المكافآت')">🖨 طباعة المكافآت</button>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center DataTable" id="bonuses-table">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">نوع المكافأة</th>
                                        <th class="text-center">المبلغ</th>
                                        <th class="text-center">تاريخ التطبيق</th>
                                        <th class="text-center">الملاحظات</th>
                                        <th class="text-center no-print">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bonuses as $bonus)
                                        @if ($bonus->employee)
                                            @php
                                                $bonusMonth = \Carbon\Carbon::parse($bonus->applied_date)->startOfMonth();
                                                $isCurrentMonth = $bonusMonth->equalTo($currentMonth);
                                                $employeeCurrency = $bonus->employee->currency ?? 'LYD';
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td> 
                                                    {{ $bonus->employee->name ?? 'غير متوفر' }}
                                                    @if($bonus->employee && !empty($bonus->employee->job_number))
                                                        ({{ $bonus->employee->job_number }}) 
                                                    @endif 
                                                </td>
                                                <td>{{ $bonus->employee->department->name ?? '-' }}</td>
                                                <td>
                                                    <span class="currency-badge-{{ strtolower($employeeCurrency) }}">
                                                        {{ $employeeCurrency == 'LYD' ? 'د.ل' : '$' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($bonus->bonus_type === 'overtime')
                                                        عمل إضافي
                                                    @elseif($bonus->bonus_type === 'holiday')
                                                        عمل في إجازة
                                                    @elseif($bonus->bonus_type === 'manual')
                                                        مكافأة خاصة
                                                    @else
                                                        نوع غير معروف
                                                    @endif
                                                </td>
                                                <td class="text-success">{{ number_format($bonus->amount, 2) }}</td>
                                                <td>{{ $bonus->applied_date }}</td>
                                                <td>{{ $bonus->notes ?? '-' }}</td>
                                                <td class="no-print">
    @if (!$isMonthLocked)
        @can('تعديل')
            <button class="btn btn-warning btn-sm py-0 px-1 edit-bonus-btn"
                    data-id="{{ $bonus->id }}"
                    data-employee="{{ $bonus->employee->name }}"
                    data-type="{{ $bonus->bonus_type }}"
                    data-amount="{{ $bonus->amount }}"
                    data-date="{{ $bonus->applied_date }}"
                    data-notes="{{ $bonus->notes }}"
                    data-employee-id="{{ $bonus->employee_id }}">
                ✏ تعديل
            </button>
        @endcan
        
        {{-- التحقق من وجود طلب معلق --}}
        @php
            $pendingRequest = isset($pendingBonusIds[$bonus->id]);
        @endphp
        
        @if ($pendingRequest)
            {{-- إذا كان هناك طلب معلق --}}
            @can('الحذف المعلق')
                <a href="{{ route('deletion-requests.pending') }}" class="badge bg-warning text-dark text-decoration-none" title="اضغط لعرض طلبات الحذف المعلقة">
                    ⏳ قيد المراجعة <i class="fas fa-external-link-alt ms-1 small"></i>
                </a>
            @else
                {{-- للمستخدم العادي: نص فقط --}}
                <span class="badge bg-warning text-dark" title="في انتظار موافقة الإدارة">
                    ⏳ قيد المراجعة
                </span>
            @endcan
        @else
            {{-- لا يوجد طلب معلق، نظهر أزرار الحذف حسب الصلاحية --}}
            @can('حذف الخصومات')
                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'purchase_manager']))
                    {{-- للأدمن: حذف فوري --}}
                    <button class="btn btn-danger btn-sm py-0 px-1 delete-immediate-btn"
                            data-id="{{ $bonus->id }}"
                            data-type="bonus"
                            data-name="{{ $bonus->employee->name }}">
                        🗑 حذف
                    </button>
                @else
                    {{-- للمستخدم العادي: طلب حذف --}}
                    <button class="btn btn-secondary btn-sm py-0 px-1 request-delete-btn"
                            data-id="{{ $bonus->id }}"
                            data-type="bonus"
                            data-name="{{ $bonus->employee->name }}">
                        ⏳ طلب حذف
                    </button>
                @endif
            @endcan
        @endif
    @else
        <span class="text-muted">غير متاح (شهر معتمد)</span>
    @endif
</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- تبويب المحذوفات -->
                    <div class="tab-pane fade" id="deleted" role="tabpanel" aria-labelledby="deleted-tab">
                        <h5 class="mt-4">🗑️ الخصومات والمكافآت المحذوفة</h5>
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-exclamation-triangle"></i> هذه هي السجلات التي تم حذفها في الشهر المحدد
                        </div>
                        
                        <!-- ملخص المحذوفات مع العملات -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-danger shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-title text-danger">📊 إجماليات الخصومات المحذوفة</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="text-center p-2 border-end">
                                                    <h6 class="text-danger">دينار</h6>
                                                    <p class="fw-bold">
                                                        {{ number_format($deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->sum('amount'), 2) }} د.ل
                                                    </p>
                                                    <small class="text-muted">{{ $deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->count() }} سجل</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="text-center p-2">
                                                    <h6 class="text-primary">دولار</h6>
                                                    <p class="fw-bold">
                                                        {{ number_format($deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->sum('amount'), 2) }}$
                                                    </p>
                                                    <small class="text-muted">{{ $deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->count() }} سجل</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-success shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-title text-success">📊 إجماليات المكافآت المحذوفة</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="text-center p-2 border-end">
                                                    <h6 class="text-success">دينار</h6>
                                                    <p class="fw-bold">
                                                        {{ number_format($deletedBonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'LYD')->sum('amount'), 2) }} د.ل
                                                    </p>
                                                    <small class="text-muted">{{ $deletedBonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'LYD')->count() }} سجل</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="text-center p-2">
                                                    <h6 class="text-primary">دولار</h6>
                                                    <p class="fw-bold">
                                                        {{ number_format($deletedBonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'USD')->sum('amount'), 2) }}$
                                                    </p>
                                                    <small class="text-muted">{{ $deletedBonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'USD')->count() }} سجل</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- تبويبات داخلية للمحذوفات -->
                        <ul class="nav nav-tabs" id="deletedTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="deleted-penalties-tab" data-bs-toggle="tab" data-bs-target="#deleted-penalties" type="button" role="tab" aria-controls="deleted-penalties">الخصومات المحذوفة</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="deleted-bonuses-tab" data-bs-toggle="tab" data-bs-target="#deleted-bonuses" type="button" role="tab" aria-controls="deleted-bonuses">المكافآت المحذوفة</button>
                            </li>
                        </ul>

                        <div class="tab-content mt-3">
                            <!-- تبويب الخصومات المحذوفة -->
                            <div class="tab-pane fade show active" id="deleted-penalties" role="tabpanel" aria-labelledby="deleted-penalties-tab">
                                <button class="btn btn-secondary print-btn no-print" onclick="window.printTable('deleted-penalties-table', 'الخصومات المحذوفة')">🖨 طباعة المحذوفات</button>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped text-center DataTable" id="deleted-penalties-table">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">الموظف</th>
                                                <th class="text-center">القسم</th>
                                                <th class="text-center">العملة</th>
                                                <th class="text-center">نوع الخصم</th>
                                                <th class="text-center">المبلغ المحذوف</th>
                                                <th class="text-center">تاريخ التطبيق</th>
                                                <th class="text-center">تاريخ الحذف</th>
                                                <th class="text-center">سبب الحذف</th>
                                                <th class="text-center">تم الحذف بواسطة</th>
                                                <th class="text-center">ملاحظات السجل المحذوف</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($deletedPenalties as $deletedPenalty)
                                                @if($deletedPenalty->employee)
                                                    @php
                                                        $employeeCurrency = $deletedPenalty->employee->currency ?? 'LYD';
                                                    @endphp
                                                    <tr class="deleted-row">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            {{ $deletedPenalty->employee->name ?? 'غير متوفر' }}
                                                            @if(!empty($deletedPenalty->employee->job_number))
                                                                ({{ $deletedPenalty->employee->job_number }})
                                                            @endif
                                                        </td>
                                                        <td>{{ $deletedPenalty->employee->department->name ?? '-' }}</td>
                                                        <td>
                                                            <span class="currency-badge-{{ strtolower($employeeCurrency) }}">
                                                                {{ $employeeCurrency == 'LYD' ? 'د.ل' : '$' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if (Str::contains($deletedPenalty->notes ?? '', 'غياب بخصم'))
                                                                غياب
                                                            @elseif (Str::contains($deletedPenalty->notes, 'انصراف مبكر'))
                                                                انصراف مبكر
                                                            @elseif (filled($deletedPenalty->notes))
                                                                {{ $deletedPenalty->notes }}
                                                            @else
                                                                خصم عام
                                                            @endif
                                                        </td>
                                                        <td class="text-danger">{{ number_format($deletedPenalty->amount, 2) }}</td>
                                                        <td>{{ $deletedPenalty->applied_date }}</td>
                                                        <td>{{ $deletedPenalty->deleted_at ? \Carbon\Carbon::parse($deletedPenalty->deleted_at)->format('Y-m-d H:i') : '-' }}</td>
                                                        <td class="text-danger">{{ $deletedPenalty->deletion_reason ?? 'غير محدد' }}</td>
                                                        <td>{{ $deletedPenalty->deletedBy->name ?? '-' }}</td>
                                                        <td>{{ $deletedPenalty->notes ?? '-' }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- تبويب المكافآت المحذوفة -->
                            <div class="tab-pane fade" id="deleted-bonuses" role="tabpanel" aria-labelledby="deleted-bonuses-tab">
                                <button class="btn btn-secondary print-btn no-print" onclick="window.printTable('deleted-bonuses-table', 'المكافآت المحذوفة')">🖨 طباعة المحذوفات</button>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped text-center DataTable" id="deleted-bonuses-table">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">الموظف</th>
                                                <th class="text-center">القسم</th>
                                                <th class="text-center">العملة</th>
                                                <th class="text-center">نوع المكافأة</th>
                                                <th class="text-center">المبلغ المحذوف</th>
                                                <th class="text-center">تاريخ التطبيق</th>
                                                <th class="text-center">تاريخ الحذف</th>
                                                <th class="text-center">سبب الحذف</th>
                                                <th class="text-center">تم الحذف بواسطة</th>
                                                <th class="text-center">ملاحظات السجل المحذوف</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($deletedBonuses as $deletedBonus)
                                                @if($deletedBonus->employee)
                                                    @php
                                                        $employeeCurrency = $deletedBonus->employee->currency ?? 'LYD';
                                                    @endphp
                                                    <tr class="deleted-row">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            {{ $deletedBonus->employee->name ?? 'غير متوفر' }}
                                                            @if(!empty($deletedBonus->employee->job_number))
                                                                ({{ $deletedBonus->employee->job_number }})
                                                            @endif
                                                        </td>
                                                        <td>{{ $deletedBonus->employee->department->name ?? '-' }}</td>
                                                        <td>
                                                            <span class="currency-badge-{{ strtolower($employeeCurrency) }}">
                                                                {{ $employeeCurrency == 'LYD' ? 'د.ل' : '$' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if($deletedBonus->bonus_type === 'overtime')
                                                                عمل إضافي
                                                            @elseif($deletedBonus->bonus_type === 'holiday')
                                                                عمل في إجازة
                                                            @else
                                                                مكافأة عامة
                                                            @endif
                                                        </td>
                                                        <td class="text-success">{{ number_format($deletedBonus->amount, 2) }}</td>
                                                        <td>{{ $deletedBonus->applied_date }}</td>
                                                        <td>{{ $deletedBonus->deleted_at ? \Carbon\Carbon::parse($deletedBonus->deleted_at)->format('Y-m-d H:i') : '-' }}</td>
                                                        <td class="text-danger">{{ $deletedBonus->deletion_reason ?? 'غير محدد' }}</td>
                                                        <td>{{ $deletedBonus->deletedBy->name ?? '-' }}</td>
                                                        <td>{{ $deletedBonus->notes ?? '-' }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- مودال تعديل الخصم -->
<div class="modal fade" id="editPenaltyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pb-edit-modal">
            <div class="modal-header pb-edit-header">
                <h5 class="modal-title"><i class="fas fa-pen-to-square me-2"></i> تعديل الخصم</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <form id="editPenaltyForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="employee_id" id="penalty_employee_id">
                <input type="hidden" name="penalty_id" id="penalty_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label pb-edit-lbl-emp" for="penalty_employee_name"><i class="fas fa-user me-1"></i> الموظف</label>
                        <div class="pb-edit-field pb-edit-emp">
                            <i class="fas fa-user"></i>
                            <input type="text" class="form-control" id="penalty_employee_name" disabled>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label pb-edit-lbl-type" for="penalty_type_name"><i class="fas fa-clipboard-list me-1"></i> نوع الخصم</label>
                        <div class="pb-edit-field pb-edit-type">
                            <i class="fas fa-tag"></i>
                            <input type="text" class="form-control" id="penalty_type_name" disabled>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label pb-edit-lbl-amount" for="penalty_amount"><i class="fas fa-coins me-1"></i> المبلغ</label>
                            <div class="pb-edit-field pb-edit-amount">
                                <i class="fas fa-money-bill-wave"></i>
                                <input type="number" class="form-control" name="amount" id="penalty_amount" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label pb-edit-lbl-date" for="penalty_applied_date"><i class="fas fa-calendar-alt me-1"></i> تاريخ التطبيق</label>
                            <div class="pb-edit-field pb-edit-date">
                                <i class="fas fa-calendar-day"></i>
                                <input type="date" class="form-control" name="applied_date" id="penalty_applied_date" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label pb-edit-lbl-notes" for="penalty_notes"><i class="fas fa-comment-dots me-1"></i> الملاحظات</label>
                        <div class="pb-edit-field pb-edit-notes">
                            <i class="fas fa-pen"></i>
                            <textarea class="form-control" name="notes" id="penalty_notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn pb-edit-save"><i class="fas fa-save me-1"></i> حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- مودال تحويل الغياب إلى إجازة -->
<div class="modal fade" id="convertAbsenceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🔄 تحويل الغياب إلى إجازة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="convertAbsenceForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="penalty_id" id="convert_penalty_id">
                    <input type="hidden" name="employee_id" id="convert_employee_id">
                    
                    <div class="mb-3">
                        <label class="form-label">الموظف:</label>
                        <input type="text" class="form-control" id="convert_employee_name" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">نوع الإجازة:</label>
                        <select name="leave_type" class="form-control" id="leave_type" required>
                            <option value="leave">أجازة بمرتب</option>
                            <option value="sick_leave">إجازة مرضية</option>
                            <option value="unpaid_leave">إجازة بدون مرتب</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">تاريخ الإجازة:</label>
                        <input type="date" class="form-control" name="leave_date" id="leave_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">الملاحظات (اختياري):</label>
                        <textarea class="form-control" name="notes" id="convert_notes" rows="3" placeholder="سبب الإجازة..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> سيتم حذف خصم الغياب وإنشاء سجل إجازة جديد مع خصم مناسب.
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success w-50">💾 تحويل</button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- مودال تعديل المكافأة -->
<div class="modal fade" id="editBonusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pb-edit-modal">
            <div class="modal-header pb-edit-header">
                <h5 class="modal-title"><i class="fas fa-gift me-2"></i> تعديل المكافأة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <form id="editBonusForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="employee_id" id="bonus_employee_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label pb-edit-lbl-emp" for="bonus_employee_name"><i class="fas fa-user me-1"></i> الموظف</label>
                        <div class="pb-edit-field pb-edit-emp">
                            <i class="fas fa-user"></i>
                            <input type="text" class="form-control" id="bonus_employee_name" disabled>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label pb-edit-lbl-type" for="bonus_type"><i class="fas fa-clipboard-check me-1"></i> نوع المكافأة</label>
                        <div class="pb-edit-field pb-edit-type">
                            <i class="fas fa-award"></i>
                            <select name="bonus_type" class="form-control" id="bonus_type" required>
                                <option value="overtime">عمل إضافي</option>
                                <option value="holiday">عمل في إجازة</option>
                                <option value="manual">مكافأة خاصة</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label pb-edit-lbl-amount" for="bonus_amount"><i class="fas fa-coins me-1"></i> المبلغ</label>
                            <div class="pb-edit-field pb-edit-amount">
                                <i class="fas fa-money-bill-wave"></i>
                                <input type="number" class="form-control" name="amount" id="bonus_amount" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label pb-edit-lbl-date" for="bonus_applied_date"><i class="fas fa-calendar-alt me-1"></i> تاريخ التطبيق</label>
                            <div class="pb-edit-field pb-edit-date">
                                <i class="fas fa-calendar-day"></i>
                                <input type="date" class="form-control" name="applied_date" id="bonus_applied_date" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label pb-edit-lbl-notes" for="bonus_notes"><i class="fas fa-comment-dots me-1"></i> الملاحظات</label>
                        <div class="pb-edit-field pb-edit-notes">
                            <i class="fas fa-pen"></i>
                            <textarea class="form-control" name="notes" id="bonus_notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn pb-edit-save"><i class="fas fa-save me-1"></i> حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- مودال مكافأة الساعات الإضافية -->
<div class="modal fade" id="addOvertimeBonusModal" tabindex="-1" aria-labelledby="addOvertimeBonusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">⏰ مكافأة ساعات إضافية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="addOvertimeBonusForm" method="POST" action="{{ route('reports.addOvertimeBonus') }}">
                    @csrf
                    <input type="hidden" name="employee_id" id="overtime_employee_id" value="{{ $selectedEmployeeId }}">
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="bonus_type" value="percentage">

                    <div class="mb-3">
                        <label class="form-label">عدد ساعات العمل الإضافي:</label>
                        <input type="number" class="form-control" id="overtime_hours" name="hours" step="0.5" min="0.5" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">نسبة المكافأة:</label>
                        <select class="form-control" id="overtime_percentage" name="percentage" required>
                            <option value="1">100%</option>
                            <option value="1.5">150%</option>
                            <option value="2">200%</option>
                            <option value="2.5">250%</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">قيمة المكافأة:</label>
                        <div class="alert alert-info text-center">
                            <span id="overtime_calculated_amount">0.00</span>
                            <span id="overtime_currency">LYD</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الملاحظات:</label>
                        <textarea class="form-control" id="overtime_notes" name="notes" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">تاريخ التطبيق:</label>
                        <input type="date" class="form-control" name="applied_date"
                               value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                               min="{{ \Carbon\Carbon::parse($month . '-01')->toDateString() }}"
                               max="{{ \Carbon\Carbon::parse($month . '-01')->endOfMonth()->toDateString() }}" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success w-50">💾 حفظ</button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- مودال سبب الحذف -->
<div class="modal fade" id="deleteReasonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🗑️ تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="deleteReasonForm" method="POST">
                    @csrf
                  
                    <input type="hidden" name="type" id="delete_type">
                    <input type="hidden" name="id" id="delete_id">
                    
                    <div class="mb-3">
                        <p id="delete_confirmation_text">هل أنت متأكد من الحذف؟</p>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deletion_reason" class="form-label">سبب الحذف:</label>
                        <textarea class="form-control" id="deletion_reason" name="deletion_reason" rows="3" placeholder="يرجى كتابة سبب الحذف..." required></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-danger w-50">نعم، احذف</button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/index.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/style.css">

<script>
(function bootPbReport() {
    if (!window.jQuery || !jQuery.fn.select2) {
        window.addEventListener('load', bootPbReport);
        return;
    }
    var $ = window.jQuery;
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

window.printTable = function(tableId, title) {
    const table = $('#' + tableId);
    const tableData = table.clone();
    
    // إزالة أعمدة الإجراءات
    tableData.find('.no-print').remove();
    tableData.find('th:contains("الإجراءات")').closest('th').remove();
    tableData.find('td:has(button)').closest('td').remove();
    
    // استخراج أجزاء الجدول
    const thead = tableData.find('thead').html();
    const tbody = tableData.find('tbody').html();
    const tfoot = tableData.find('tfoot').html();
    
    // بناء HTML للجدول
    let tableHtml = `
        <table class="table table-bordered table-striped text-center" style="width: 100%; border-collapse: collapse; margin-top: 5px;">
            <thead class="table-dark" style="background-color: #343a40; color: white;">
                ${thead}
            </thead>
            <tbody>
                ${tbody}
            </tbody>
    `;
    
    if (tfoot) {
        tableHtml += `
            <tfoot style="background-color: #f2f2f2; font-weight: bold;">
                ${tfoot}
            </tfoot>
        `;
    }
    
    tableHtml += `</table>`;
    
    // تحديد الإجماليات حسب نوع الجدول
    let totalsHtml = '';
    
    if (tableId === 'summary-table') {
        totalsHtml = `
            <div class="print-totals" style="margin-bottom: 30px; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                <h4 style="text-align: center; color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
                    📊 إجماليات التقرير
                </h4>
                <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 15px;">
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #721c24; margin-bottom: 10px;">💰 إجمالي الخصومات (دينار)</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #721c24;">
                            {{ number_format($totalPenaltiesData['LYD']['net_applied_penalties'] ?? 0, 2) }} د.ل
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #cce5ff; border: 1px solid #b8daff; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #004085; margin-bottom: 10px;">💰 إجمالي الخصومات (دولار)</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #004085;">
                            {{ number_format($totalPenaltiesData['USD']['net_applied_penalties'] ?? 0, 2) }}$
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #155724; margin-bottom: 10px;">💰 إجمالي المكافآت (دينار)</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #155724;">
                            {{ number_format($bonuses->where('employee.currency', 'LYD')->sum('amount'), 2) }} د.ل
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #d1ecf1; border: 1px solid #bee5eb; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #0c5460; margin-bottom: 10px;">💰 إجمالي المكافآت (دولار)</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #0c5460;">
                            {{ number_format($bonuses->where('employee.currency', 'USD')->sum('amount'), 2) }}$
                        </p>
                    </div>
                </div>
            </div>
        `;
    } else if (tableId === 'penalties-table') {
        totalsHtml = `
            <div class="print-totals" style="margin-bottom: 30px; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                <h4 style="text-align: center; color: #333; border-bottom: 2px solid #333; padding-bottom: 5px; margin-bottom: 5px;">
                    📊 إجماليات الخصومات
                </h4>
                <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 15px;">
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #721c24; margin-bottom: 10px;">💰 دينار ليبي</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #721c24;">
                            {{ number_format($penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->sum('amount'), 2) }} د.ل
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #cce5ff; border: 1px solid #b8daff; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #004085; margin-bottom: 10px;">💰 دولار أمريكي</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #004085;">
                            {{ number_format($penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->sum('amount'), 2) }}$
                        </p>
                    </div>
                </div>
            </div>
        `;
    } else if (tableId === 'bonuses-table') {
        totalsHtml = `
            <div class="print-totals" style="margin-bottom: 30px; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                <h4 style="text-align: center; color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 10px;">
                    📊 إجماليات المكافآت
                </h4>
                <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 15px;">
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #155724; margin-bottom: 10px;">💰 دينار ليبي</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #155724;">
                            {{ number_format($bonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'LYD')->sum('amount'), 2) }} د.ل
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 200px; text-align: center; background: #d1ecf1; border: 1px solid #bee5eb; border-radius: 8px; padding: 10px;">
                        <h6 style="color: #0c5460; margin-bottom: 10px;">💰 دولار أمريكي</h6>
                        <p style="font-weight: bold; font-size: 20px; color: #0c5460;">
                            {{ number_format($bonuses->filter(fn($b) => $b->employee && $b->employee->currency == 'USD')->sum('amount'), 2) }}$
                        </p>
                    </div>
                </div>
            </div>
        `;
    }

    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>${title}</title>
                <style>
                    body { 
                        font-family: 'Arial', 'Segoe UI', sans-serif; 
                        direction: rtl; 
                        padding: 0px; 
                        margin: 0;
                        line-height: 1.2;
                    }
                    .print-header {
                        text-align: center;
                        margin-bottom: 10px;
                        padding-bottom: 15px;
                        border-bottom: 3px solid #333;
                    }
                    .print-header img {
                        max-width: 120px;
                        height: auto;
                        margin-bottom: 15px;
                    }
                    .print-header h2 {
                        margin: 5px 0;
                        color: #333;
                        font-size: 24px;
                    }
                    .print-header h3 {
                        margin: 10px 0;
                        color: #666;
                        font-size: 20px;
                    }
                    .print-info-container {
                        margin: 15px 0;
                        display: flex;
                        justify-content: center;
                        flex-wrap: wrap;
                        gap: 10px;
                    }
                    .print-info {
                        font-size: 14px;
                        background: #f0f0f0;
                        border-radius: 5px;
                        padding: 8px 15px;
                        margin: 0;
                        border: 1px solid #ddd;
                    }
                    .print-totals {
                        margin-bottom: 30px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 15px;
                        font-size: 12px;
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 6px; 
                        text-align: center; 
                        word-wrap: break-word;
                    }
                    th { 
                        background-color: #343a40; 
                        color: white; 
                        font-weight: bold;
                        font-size: 13px;
                    }
                    tr:nth-child(even) {
                        background-color: #f9f9f9;
                    }
                    tfoot td {
                        background-color: #e9ecef;
                        font-weight: bold;
                        font-size: 13px;
                        border-top: 2px solid #333;
                    }
                    .currency-badge-lyd, .currency-badge-usd {
                        padding: 2px 6px;
                        border-radius: 3px;
                        color: white;
                        font-weight: bold;
                    }
                    .currency-badge-lyd {
                        background-color: #28a745;
                    }
                    .currency-badge-usd {
                        background-color: #007bff;
                    }
                    @media print {
                        body {
                            padding: 10mm;
                            font-size: 11pt;
                        }
                        .print-totals {
                            page-break-inside: avoid;
                        }
                        table {
                            page-break-inside: auto;
                        }
                        tr {
                            page-break-inside: avoid;
                        }
                        .no-print {
                            display: none !important;
                        }
                        .currency-badge-lyd, .currency-badge-usd {
                            print-color-adjust: exact;
                            -webkit-print-color-adjust: exact;
                        }
                    }
                </style>
            </head>
            <body onload="window.print(); setTimeout(() => { if (!window.opener.closed) window.close(); }, 500);">
                <div class="print-header">
                    <img src="{{ asset('/img/card_logoo.jpg') }}" alt="شعار الشركة" style="width: 150px;">
                    <h2>{{ config('app.company_name') }}</h2>
                    <h3>${title}</h3>
                    <div class="print-info-container">
                        <div class="print-info">
                            <strong>التاريخ:</strong> ${new Date().toLocaleDateString('ar-EG')}
                        </div>
                        <div class="print-info">
                            <strong>الشهر:</strong> {{ $month }}
                        </div>
                        <div class="print-info">
                            <strong>المشروع:</strong> ${$('#projectSelect option:selected').text()}
                        </div>
                        ${$('#departmentSelect').val() && $('#departmentSelect').val() !== 'all' ? `<div class="print-info"><strong>القسم:</strong> ${$('#departmentSelect option:selected').text()}</div>` : ''}
                        ${$('#employeeSelect').val() ? `<div class="print-info"><strong>الموظف:</strong> ${$('#employeeSelect option:selected').text()}</div>` : ''}
                        ${$('#currencySelect').val() && $('#currencySelect').val() !== 'all' ? `<div class="print-info"><strong>العملة:</strong> ${$('#currencySelect option:selected').text()}</div>` : ''}
                    </div>
                </div>
                
                ${totalsHtml}
                
                ${tableHtml}
            </body>
        </html>
    `);
    printWindow.document.close();
};  // <--- هذا القوس يجب أن يكون موجوداً


$(document).ready(function () {
    // ==============================================
    // 1. التهيئات الأساسية
    // ==============================================
    
    function formatEmployee(state) {
        if (!state.id) return state.text;
        var job = $(state.element).attr('data-job-number') || '';
        var $row = $('<span class="dir-opt"></span>');
        $row.append($('<span class="dir-opt-avatar"></span>').append($('<i class="fas fa-user"></i>')));
        $row.append($('<span class="dir-opt-name"></span>').text(state.text));
        if (job) $row.append($('<span class="dir-opt-job"></span>').text(job));
        return $row;
    }
    function formatCentered(state) {
        return $('<span class="att-center-opt"></span>').text(state.text || '');
    }
    function initCenteredFilter($select) {
        if (!$select.length) return;
        if ($select.hasClass('select2-hidden-accessible')) {
            try { $select.select2('destroy'); } catch (e) {}
        }
        $select.select2({
            width: '100%',
            dir: 'rtl',
            allowClear: $select.find('option[value=""]').length > 0,
            selectionCssClass: 'dir-select2-selection',
            dropdownCssClass: 'dir-select2-dropdown',
            templateResult: formatCentered,
            templateSelection: formatCentered,
            language: {
                noResults: function() { return 'لا توجد نتائج'; },
                searching: function() { return 'جاري البحث...'; }
            }
        });
    }
    var $employeeSelect = $('#employeeSelect');
    if ($employeeSelect.length) {
        if ($employeeSelect.hasClass('select2-hidden-accessible')) {
            try { $employeeSelect.select2('destroy'); } catch (e) {}
        }
        $employeeSelect.select2({
            placeholder: $employeeSelect.data('placeholder') || 'كل الموظفين',
            allowClear: true,
            width: '100%',
            dir: 'rtl',
            selectionCssClass: 'dir-select2-selection',
            dropdownCssClass: 'dir-select2-dropdown',
            templateResult: formatEmployee,
            templateSelection: formatEmployee,
            matcher: function (params, data) {
                if ($.trim(params.term) === '') return data;
                if (typeof data.text === 'undefined') return null;
                var term = params.term.toString().toLowerCase();
                var text = data.text.toString().toLowerCase();
                var job = ($(data.element).attr('data-job-number') || '').toString().toLowerCase();
                return (text.indexOf(term) > -1 || job.indexOf(term) > -1) ? data : null;
            },
            language: {
                noResults: function() { return 'لا توجد نتائج'; },
                searching: function() { return 'جاري البحث...'; }
            }
        });
    }
    initCenteredFilter($('#projectSelect'));
    initCenteredFilter($('#departmentFilter'));
    initCenteredFilter($('#currencySelect'));

    // تهيئة Flatpickr
    flatpickr('#monthPicker', {
        plugins: [
            new monthSelectPlugin({
                shorthand: true,
                dateFormat: "Y-m",
                altFormat: "F Y"
            })
        ],
        altInput: true,
        static: true,
        defaultDate: "{{ $month }}",
        onChange: function(selectedDates, dateStr) {
            $('#monthPicker').val(dateStr).trigger('change');
        }
    });

    // تصفية عند تغيير أي عنصر في النموذج
    $('#projectSelect, #departmentSelect, #employeeSelect, #monthPicker, #currencySelect').on('change', function() {
        if ($(this).is('#projectSelect') || $(this).is('#departmentSelect')) {
            $('#employeeSelect').val('').trigger('change');
        }
        $('#filterForm').submit();
    });

    // ==============================================
    // 2. تحويل الغياب إلى إجازة (AJAX - بدون ريفريش) - الكود الجديد
    // ==============================================
    
    let isConverting = false; // منع التكرار
    let currentConvertBtn = null; // تخزين الزر الحالي
    
    // فتح مودال التحويل
    $(document).on('click', '.convert-absence-btn', function() {
        if (isConverting) {
            showAlert('warning', '⚠️ يوجد طلب قيد المعالجة، انتظر قليلاً...');
            return;
        }
        
        currentConvertBtn = $(this);
        const btn = $(this);
        const penaltyId = btn.data('id');
        const employeeName = btn.data('employee');
        const employeeId = btn.data('employee-id');
        const originalNotes = btn.data('notes');
        const appliedDate = btn.data('date');
        
        // تعبئة النموذج
        $('#convert_employee_name').val(employeeName);
        $('#convert_employee_id').val(employeeId);
        $('#convert_penalty_id').val(penaltyId);
        $('#leave_date').val(appliedDate);
        $('#convert_notes').val(originalNotes);
        
        // تعيين action للنموذج
        const actionUrl = `{{ url('/reports/convert-absence') }}/${penaltyId}`;
        $('#convertAbsenceForm').attr('action', actionUrl);
        $('#convertAbsenceForm').data('penalty-id', penaltyId);
        
        // عرض المودال
        $('#convertAbsenceModal').modal('show');
    });
    
    // إرسال نموذج التحويل عبر AJAX
    $('#convertAbsenceForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        if (isConverting) {
            showAlert('warning', '⚠️ يرجى الانتظار، يتم المعالجة...');
            return;
        }
        
        const form = $(this);
        const actionUrl = form.attr('action');
        const penaltyId = form.data('penalty-id');
        const formData = new FormData(this);
        const submitBtn = form.find('button[type="submit"]');
        
        // إضافة CSRF token
        const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();
        formData.append('_token', csrfToken);
        formData.append('_method', 'PUT');
        
        // تعطيل الزر ومنع التكرار
        isConverting = true;
        const originalBtnText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري التحويل...');
        
        // إظهار مؤشر تحميل داخل المودال
        const $loadingOverlay = $(`
            <div class="convert-loading-overlay" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 1060; display: flex; align-items: center; justify-content: center;">
                <div class="bg-white p-4 rounded shadow text-center" style="min-width: 250px;">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">جاري التحويل...</span>
                    </div>
                    <p class="mb-0 fw-bold">🔄 جاري تحويل الغياب إلى إجازة...</p>
                    <small class="text-muted">يرجى الانتظار</small>
                </div>
            </div>
        `);
        $('body').append($loadingOverlay);
        
        // إرسال الطلب
        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            timeout: 30000,
            success: function(response) {
                console.log('✅ تحويل ناجح:', response);
                
                // إزالة التحميل
                $('.convert-loading-overlay').remove();
                
                // إخفاء المودال
                $('#convertAbsenceModal').modal('hide');
                
                // إعادة تعيين النموذج
                form[0].reset();
                
                // عرض رسالة نجاح
                showAlert('success', response.message || '✅ تم تحويل الغياب إلى إجازة بنجاح');
                
                // تحديث واجهة المستخدم ديناميكياً
                if (penaltyId) {
                    removePenaltyRow(penaltyId);
                }
                
                // تحديث الإحصائيات
                updateStatisticsAfterConversion();
                
                // إعادة تحميل جدول الخصومات المتبقي
                refreshPenaltiesTable();
                
            },
            error: function(xhr) {
                console.error('❌ خطأ في التحويل:', xhr);
                $('.convert-loading-overlay').remove();
                
                let errorMessage = '❌ حدث خطأ أثناء تحويل الغياب إلى إجازة';
                
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.error) {
                        errorMessage = '❌ ' + xhr.responseJSON.error;
                    } else if (xhr.responseJSON.message) {
                        errorMessage = '❌ ' + xhr.responseJSON.message;
                    }
                } else if (xhr.status === 0) {
                    errorMessage = '❌ فشل الاتصال بالخادم. يرجى التحقق من اتصال الإنترنت.';
                } else if (xhr.status === 403) {
                    errorMessage = '❌ غير مصرح لك بتنفيذ هذه العملية.';
                } else if (xhr.status === 404) {
                    errorMessage = '❌ السجل المطلوب غير موجود.';
                } else if (xhr.status === 500) {
                    errorMessage = '❌ خطأ في الخادم. يرجى المحاولة مرة أخرى.';
                }
                
                showAlert('error', errorMessage);
                
                // إعادة تمكين الزر
                submitBtn.prop('disabled', false).html(originalBtnText);
                isConverting = false;
                
                // إعادة فتح المودال إذا كان الخطأ قابلاً للإصلاح
                if (xhr.status !== 403 && xhr.status !== 404 && xhr.status !== 0) {
                    setTimeout(() => {
                        $('#convertAbsenceModal').modal('show');
                    }, 2000);
                }
            },
            complete: function() {
                // التأكد من إزالة التحميل
                $('.convert-loading-overlay').remove();
                submitBtn.prop('disabled', false).html(originalBtnText);
                isConverting = false;
            }
        });
    });
    
    // دالة حذف صف الخصم من الجدول
    function removePenaltyRow(penaltyId) {
        // البحث عن الصف الذي يحتوي على الخصم المحول
        const $targetRow = $(`#penalties-table tbody tr:has(button[data-id="${penaltyId}"])`);
        
        if ($targetRow.length) {
            // إضافة تأثير تلاشي
            $targetRow.css('transition', 'all 0.3s ease');
            $targetRow.css('opacity', '0');
            $targetRow.css('background-color', '#d4edda');
            
            setTimeout(() => {
                $targetRow.remove();
                renumberTableRows('#penalties-table');
                
                // إذا كان الجدول فارغاً، عرض رسالة
                if ($('#penalties-table tbody tr').length === 0) {
                    $('#penalties-table tbody').html(`
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="fas fa-check-circle fa-2x mb-2 d-block"></i>
                                لا توجد خصومات في هذا الشهر
                            </td>
                        </tr>
                    `);
                }
            }, 300);
        }
        
        // تحديث عدد الخصومات في بطاقة الإحصائيات
        updatePenaltiesCount();
    }
    
    // دالة إعادة ترقيم الصفوف
    function renumberTableRows(tableId) {
        $(`${tableId} tbody tr:not(:has(td[colspan]))`).each(function(index) {
            $(this).find('td:first').text(index + 1);
        });
    }
    
    // دالة تحديث عدد الخصومات في البطاقات
    function updatePenaltiesCount() {
        const remainingRows = $('#penalties-table tbody tr:not(:has(td[colspan]))').length;
        const employeesCount = $('#penalties-table tbody tr:not(:has(td[colspan]))').length;
        
        // تحديث بطاقة عدد الموظفين بخصم
        $('.stats-card:contains("الموظفين بخصم") .fw-bold').text(employeesCount);
    }
    
    // دالة تحديث الإحصائيات بعد التحويل
    function updateStatisticsAfterConversion() {
        const currentParams = {
            project_id: $('#projectSelect').val(),
            department_filter: $('#departmentFilter').val(),
            employee_id: $('#employeeSelect').val(),
            month: $('#monthPicker').val(),
            currency: $('#currencySelect').val(),
            ajax_stats: 1
        };
        
        $.ajax({
            url: window.location.pathname,
            type: 'GET',
            data: currentParams,
            dataType: 'json',
            timeout: 10000,
            success: function(response) {
                if (response.success && response.stats) {
                    // تحديث إجماليات الخصومات
                    if (response.stats.total_penalties_lyd !== undefined) {
                        $('.stats-card.total .col-4:first .fw-bold').text(response.stats.total_penalties_lyd.toFixed(2));
                    }
                    if (response.stats.net_penalties_lyd !== undefined) {
                        $('.stats-card.total .col-4:last .fw-bold').text(response.stats.net_penalties_lyd.toFixed(2));
                    }
                    if (response.stats.total_penalties_usd !== undefined) {
                        $('.stats-card.total.border-primary .col-4:first .fw-bold').text(response.stats.total_penalties_usd.toFixed(2));
                    }
                    if (response.stats.net_penalties_usd !== undefined) {
                        $('.stats-card.total.border-primary .col-4:last .fw-bold').text(response.stats.net_penalties_usd.toFixed(2));
                    }
                }
            },
            error: function(xhr) {
                console.warn('فشل تحديث الإحصائيات:', xhr.status);
            }
        });
    }
    
    // دالة تحديث جدول الخصومات
    function refreshPenaltiesTable() {
        const currentParams = {
            project_id: $('#projectSelect').val(),
            department_filter: $('#departmentFilter').val(),
            employee_id: $('#employeeSelect').val(),
            month: $('#monthPicker').val(),
            currency: $('#currencySelect').val(),
            penalties_only: 1
        };
        
        $.ajax({
            url: window.location.pathname,
            type: 'GET',
            data: currentParams,
            dataType: 'json',
            timeout: 10000,
            success: function(response) {
                if (response.success && response.penalties_html) {
                    $('#penalties-table tbody').html(response.penalties_html);
                    renumberTableRows('#penalties-table');
                }
            },
            error: function(xhr) {
                console.warn('فشل تحديث جدول الخصومات:', xhr.status);
            }
        });
    }

    // ==============================================
    // 3. تعديل الخصم والمكافأة (الكود الأصلي محفوظ)
    // ==============================================
    
    // تعديل الخصم
    $(document).on('click', '.edit-penalty-btn', function () {
        const btn = $(this);
        $('#penalty_employee_name').val(btn.data('employee'));
        $('#penalty_employee_id').val(btn.data('employee-id'));
        $('#penalty_type_name').val(btn.data('type'));
        $('#penalty_id').val(btn.data('penalty-id'));
        $('#penalty_amount').val(btn.data('amount'));
        $('#penalty_applied_date').val(btn.data('date'));
        $('#penalty_notes').val(btn.data('notes'));
        $('#editPenaltyForm').attr('action', '{{ route('reports.penalties.update', '__ID__') }}'.replace('__ID__', btn.data('id')));
        $('#editPenaltyModal').modal('show');
    });

    // تعديل المكافأة
    $(document).on('click', '.edit-bonus-btn', function () {
        const btn = $(this);
        $('#bonus_employee_name').val(btn.data('employee'));
        $('#bonus_employee_id').val(btn.data('employee-id'));
        $('#bonus_type').val(btn.data('type'));
        $('#bonus_amount').val(btn.data('amount'));
        $('#bonus_applied_date').val(btn.data('date'));
        $('#bonus_notes').val(btn.data('notes'));
        $('#editBonusForm').attr('action', '{{ route('bonuses.update', '__ID__') }}'.replace('__ID__', btn.data('id')));
        $('#editBonusModal').modal('show');
    });

    // ==============================================
    // 4. مكافأة الساعات الإضافية
    // ==============================================
    
    $('#addOvertimeBonusModal').on('show.bs.modal', function () {
        const selectedEmployeeId = $('#employeeSelect').val();
        if (!selectedEmployeeId) {
            alert('الرجاء اختيار موظف أولاً');
            $(this).modal('hide');
            return;
        }

        const selectedOption = $('#employeeSelect option:selected');
        const baseSalary = parseFloat(selectedOption.data('base-salary')) || 0;
        const shiftHours = parseFloat(selectedOption.data('shift-hours')) || 0;
        const currency = selectedOption.data('currency') || 'LYD';

        @if(isset($summary) && isset($selectedEmployeeId) && isset($summary[$selectedEmployeeId]))
            let overtimeHours = parseFloat("{{ $summary[$selectedEmployeeId]['total_overtime_hours'] ?? 0 }}") || 0;
        @else
            let overtimeHours = 0;
        @endif

        $('#overtime_hours').val(overtimeHours.toFixed(1));
        $('#overtime_currency').text(currency == 'LYD' ? 'د.ل' : '$');
        
        calculateOvertimeBonus();
    });

    function calculateOvertimeBonus() {
        const selectedOption = $('#employeeSelect option:selected');
        const baseSalary = parseFloat(selectedOption.data('base-salary')) || 0;
        const shiftHours = parseFloat(selectedOption.data('shift-hours')) || 0;
        const overtimeHours = parseFloat($('#overtime_hours').val()) || 0;
        const percentage = parseFloat($('#overtime_percentage').val()) || 1;

        let hourlyRate = 0;
        if (shiftHours > 0 && baseSalary > 0) {
            hourlyRate = baseSalary / (30 * shiftHours);
        }

        const amount = hourlyRate * overtimeHours * percentage;
        $('#overtime_calculated_amount').text(amount.toFixed(2));

        const notesText = `إجمالى مكافأة الساعات الإضافية (${overtimeHours} ساعة) بنسبة (${percentage * 100}%)`;
        $('#overtime_notes').val(notesText);
    }

    $('#overtime_hours, #overtime_percentage').on('change input', calculateOvertimeBonus);
    
// ==============================================
// 5. كود الحذف الموحد
// ==============================================

$(document).off('click', '.delete-immediate-btn');
$(document).off('click', '.request-delete-btn');
$(document).off('submit', '#deleteReasonForm');

// ✅ الحذف المباشر (لـ Admin)
$(document).on('click', '.delete-immediate-btn', function() {
    var btn = $(this);
    var id = btn.data('id');
    var type = btn.data('type');
    var name = btn.data('name');
    var isPenalty = type === 'penalty';
    
    $('#delete_type').val(type);
    $('#delete_id').val(id);
    $('#delete_confirmation_text').text('هل أنت متأكد من حذف ' + (isPenalty ? 'الخصم' : 'المكافأة') + ' لـ: ' + name + '؟');
    $('#deletion_reason').val('');
    
    var action = isPenalty 
        ? '{{ route("penalties.destroyPenalty", ["employeePenalty" => "__ID__"]) }}'.replace('__ID__', id)
        : '{{ route("bonuses.destroyBonus", ["employeeBonus" => "__ID__"]) }}'.replace('__ID__', id);
    
    $('#deleteReasonForm').attr('action', action);
    $('#deleteReasonModal').modal('show');
});

// ✅ طلب الحذف (للموظف العادي)
$(document).on('click', '.request-delete-btn', function() {
    var btn = $(this);
    var id = btn.data('id');
    var type = btn.data('type');
    var name = btn.data('name');
    var isPenalty = type === 'penalty';
    
    $('#delete_type').val(type);
    $('#delete_id').val(id);
    $('#delete_confirmation_text').text('هل أنت متأكد من طلب حذف ' + (isPenalty ? 'الخصم' : 'المكافأة') + ' لـ: ' + name + '؟');
    $('#deletion_reason').val('');
    
    var action = isPenalty 
        ? '{{ route("penalties.requestDestroy", ["employeePenalty" => "__ID__"]) }}'.replace('__ID__', id)
        : '{{ route("bonuses.requestDestroy", ["employeeBonus" => "__ID__"]) }}'.replace('__ID__', id);
    
    $('#deleteReasonForm').attr('action', action);
    $('#deleteReasonModal').modal('show');
});

// ✅ إرسال النموذج
$(document).on('submit', '#deleteReasonForm', function(e) {
    e.preventDefault();
    
    var form = $(this);
    var url = form.attr('action');
    var deletion_reason = $('#deletion_reason').val();
    var token = $('input[name="_token"]').val();
    
    var submitBtn = form.find('button[type="submit"]');
    submitBtn.prop('disabled', true).text('جاري المعالجة...');
    
    var isImmediateDelete = (url.indexOf('/penalties/') !== -1 && url.indexOf('request-delete') === -1) || 
                            (url.indexOf('/bonuses/') !== -1 && url.indexOf('request-delete') === -1);
    
    if (isImmediateDelete) {
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: token,
                _method: 'DELETE',
                deletion_reason: deletion_reason
            },
            success: function(response) {
                if (response.success) {
                    $('#deleteReasonModal').modal('hide');
                    showAlert('success', response.message);
                    setTimeout(function() { window.location.reload(); }, 1500);
                } else {
                    showAlert('error', response.error || 'حدث خطأ أثناء الحذف');
                    $('#deleteReasonModal').modal('hide');
                    submitBtn.prop('disabled', false).text('نعم، احذف');
                }
            },
            error: function(xhr) {
                var errorMessage = 'خطأ: ' + (xhr.responseJSON?.error || xhr.status);
                showAlert('error', errorMessage);
                $('#deleteReasonModal').modal('hide');
                submitBtn.prop('disabled', false).text('نعم، احذف');
            }
        });
    } else {
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: token,
                deletion_reason: deletion_reason
            },
            success: function(response) {
                if (response.success) {
                    $('#deleteReasonModal').modal('hide');
                    showAlert('success', response.message);
                    setTimeout(function() { window.location.reload(); }, 1500);
                } else {
                    showAlert('error', response.error || 'حدث خطأ أثناء إرسال الطلب');
                    $('#deleteReasonModal').modal('hide');
                    submitBtn.prop('disabled', false).text('نعم، احذف');
                }
            },
            error: function(xhr) {
                var errorMessage = 'خطأ: ' + (xhr.responseJSON?.error || xhr.status);
                showAlert('error', errorMessage);
                $('#deleteReasonModal').modal('hide');
                submitBtn.prop('disabled', false).text('نعم، احذف');
            }
        });
    }
});

// ==============================================
// 6. الدوال المساعدة العامة
// ==============================================

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 
                       (type === 'warning' ? 'alert-warning' : 'alert-danger');
    const alertIcon = type === 'success' ? '✅' : 
                     (type === 'warning' ? '⚠️' : '❌');
    
    // إزالة التنبيهات القديمة
    $('.custom-alert-top').remove();
    
    const alertHtml = `
        <div class="custom-alert-top alert ${alertClass} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 320px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); border-right: 5px solid ${type === 'success' ? '#28a745' : (type === 'warning' ? '#ffc107' : '#dc3545')};">
            <div class="d-flex align-items-center">
                <span class="fs-4 me-2">${alertIcon}</span>
                <span class="flex-grow-1">${message}</span>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="إغلاق"></button>
            </div>
        </div>
    `;
    
    $('body').append(alertHtml);
    
    // إخفاء التنبيه تلقائياً بعد 4 ثوانٍ
    setTimeout(() => {
        $('.custom-alert-top').fadeOut(300, function() { $(this).remove(); });
    }, 4000);
}

// نظام حماية التقرير من التعديل في شهر مقفل
function updatePenaltyBonusLockStatus() {
    const projectId = $('#projectSelect').val();
    const monthValue = $('#monthPicker').val();

    $('#month-locked-warning').addClass('d-none');
    $('.locked-sensitive')
        .prop('disabled', false)
        .removeClass('btn-secondary')
        .css('opacity', '1')
        .css('pointer-events', 'auto');

    if (!projectId || !monthValue) return;

    $.get('{{ route("attendances.check-month-locked") }}', {
        project_id: projectId,
        month: monthValue
    }, function(response) {
        if (response.locked) {
            $('.locked-sensitive')
                .prop('disabled', true)
                .addClass('btn-secondary')
                .css('opacity', '0.6')
                .css('pointer-events', 'none');
            $('#month-locked-warning').removeClass('d-none');
        }
    }).fail(function() {});
}

$('#projectSelect, #monthPicker').on('change', function() {
    updatePenaltyBonusLockStatus();
});

updatePenaltyBonusLockStatus();
});
})();
</script>
@endsection