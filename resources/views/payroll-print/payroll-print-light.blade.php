@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('title', 'طباعة المرتبات الشهرية')
@section('content')
@php
    // ⭐ تحديد إذا كان هناك سعر صرف أم لا
    $hasExchangeRate = !is_null($exchangeRate);
    $displayExchangeRate = $hasExchangeRate ? $exchangeRate : null;
    
    // ⭐ تحقق من مشروع مخصص
    $projectRate = null;
    if ($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
        $projectRate = \App\Models\ProjectExchangeRate::where('project_id', $selectedProjectId)
            ->where('month', $month)
            ->first();
    }
        
     // التحقق من وجود أي بدل إعاشة > 0 في البيانات
    $hasAnyMealAllowance = collect($payrollData)->contains(function($item) {
        return ($item['meal_allowance'] ?? 0) > 0;
    });
    
    // التأكد من وجود المتغيرات
    $employeesForFilter = $employeesForFilter ?? $employees ?? collect();
    $selectedEmployeeIds = $selectedEmployeeIds ?? [];
    
    // ⭐⭐⭐ ضمان وجود $selectedDepartmentIds كـ array (احترازي)
    $selectedDepartmentIds = $selectedDepartmentIds ?? [];
    if (!is_array($selectedDepartmentIds)) {
        $selectedDepartmentIds = $selectedDepartmentIds ? [$selectedDepartmentIds] : [];
    }
    $selectedDepartmentIds = array_values(array_filter(array_map('intval', $selectedDepartmentIds)));

    // ✅✅✅ التحقق من وجود مشاريع مختارة من الجلسة
    $hasSelectedProjects = isset($selectedProjects) && is_array($selectedProjects) && count($selectedProjects) > 0;
    $hasPayrollData = !empty($payrollData) && count($payrollData) > 0;

    // ✅✅✅ شرط عرض البيانات
    $canShowData = (
        ($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') ||
        ($hasSelectedProjects && (empty($selectedProjectId) || $selectedProjectId === 'all')) ||
        $hasPayrollData
    );

    // ✅✅✅ التحقق من اعتماد الشهر
    $currentMonth = now()->format('Y-m');
    $selectedMonth = $month;
    $isPreviousMonth = $selectedMonth <= $currentMonth;
    $existingApproval = null;
    $isMonthApproved = false;
    $hasPartialApproval = false;

    if($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none' && $isPreviousMonth) {
        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');
        $monthApprovals = \App\Models\PayrollApproval::where('month', $monthDate)
            ->where('project_id', $selectedProjectId)
            ->where('status', 'approved')
            ->get();
        $existingApproval = $monthApprovals->first(function ($approval) {
            return ($approval->scope ?? 'full') !== 'partial';
        });
        $isMonthApproved = !is_null($existingApproval);
        $hasPartialApproval = $monthApprovals->contains(fn ($approval) => $approval->scope === 'partial');
    }

    // ✅✅✅ الشرط النهائي لعرض البيانات
    $showPayrollDetails = $canShowData && !$isMonthApproved;

    // ✅✅✅ حساب الإجماليات
    $hasLYD = collect($payrollData)->contains('currency', 'LYD');
    $hasUSD = collect($payrollData)->contains('currency', 'USD');
    
    if ($hasExchangeRate && $hasUSD) {
        $totalInLyd = $lydTotals['net_salary'] + ($usdTotals['net_salary'] * $exchangeRate);
    } elseif ($hasUSD) {
        $totalInLyd = $lydTotals['net_salary'];
    } else {
        $totalInLyd = $lydTotals['net_salary'];
    }
@endphp

<style>
    body { 
        font-family: 'Noto Sans Arabic', Tahoma, sans-serif; 
        direction: rtl; 
        background-color: #f8f9fa; 
    }
    
    .info-box { 
        padding: 0px 0px; 
        font-weight: bold; 
        border-radius: 8px; 
        min-width: 120px; 
        display: inline-block;
        margin: 3px;
        text-align: center;
        font-size: 0.95rem;
    }
    .info-box strong {
        display: block;
        font-size: 1rem;
        margin-top: 0px;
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

    .total-lyd-highlight {
        background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
        border: 2px solid #ff9800;
        color: #e65100;
        font-weight: bold;
        font-size: 1.1rem;
    }
    
    .card-shadow { 
        box-shadow: 0 4px 12px rgba(0,0,0,0.12); 
        border-radius: 12px;
        overflow: hidden;
    }
    
    .section-lyd { 
        background: linear-gradient(to right, #e3f2fd, #bbdefb);
        border-left: 4px solid #2196f3;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 10px;
    }
    
    .section-usd { 
        background: linear-gradient(to right, #f3e5f5, #e1bee7);
        border-left: 4px solid #9c27b0;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 10px;
    }
    
    .section-title { 
        font-size: 1.3rem; 
        font-weight: 800; 
        margin-bottom: 1.2rem; 
        text-align: center;
        color: #1a237e;
    }
    
    @media print {
        .no-print { display: none !important; }
        .print-section { display: block !important; }
        .company-logo { max-height: 60px; margin-bottom: 8px; }
        .report-header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #0a2f52; padding-bottom: 15px; }
        .totals-table, .payroll-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 10pt; }
        .totals-table th, .payroll-table th {
            background: #0a2f52 !important;
            color: #f5d78a !important;
            border: 1px solid #0a2f52 !important;
            padding: 6px;
            text-align: center;
        }
        .totals-table td, .payroll-table td { border: 1px solid #d9e3ee; padding: 6px; text-align: center; }
        .total-row { font-weight: bold; background-color: #f6f9fc; }
        body { font-family: Cairo, Tahoma, sans-serif; font-size: 11pt; margin: 10mm; padding: 0; background: white; line-height: 1.4; }
        .page-break { page-break-after: always; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }
    
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border: 1px solid #e0e0e0;
    }
    
    .table-responsive { max-height: 70vh; overflow-y: auto; }
    .badge { font-size: 0.75rem; padding: 0.35em 0.65em; }

    .employee-name-link {
        cursor: pointer;
        text-decoration: underline;
        color: #1976d2;
        font-weight: 600;
    }
    .employee-name-link:hover { color: #0d47a1; }
    
.d-none { display: none !important; }

/* تنسيق Tom Select */
.ts-control {
    border: 1px solid #ced4da !important;
    border-radius: 6px !important;
    min-height: 42px !important;
    padding: 5px !important;
    background-color: white !important;
}
.ts-control input { font-family: 'Noto Sans Arabic', sans-serif !important; font-size: 14px !important; }
.ts-dropdown {
    border-radius: 6px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    border: 1px solid #e0e0e0 !important;
    font-family: 'Noto Sans Arabic', sans-serif !important;
}
.ts-dropdown .option {
    padding: 10px 15px !important;
    font-size: 14px !important;
    border-bottom: 1px solid #f0f0f0 !important;
}
.ts-dropdown .option:last-child { border-bottom: none !important; }
.ts-dropdown .active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
}
.ts-dropdown .disabled {
    background-color: #f8f9fa !important;
    color: #6c757d !important;
    font-weight: bold !important;
    text-align: center !important;
}
.item {
    display: inline-flex !important;
    align-items: center !important;
    margin: 3px !important;
    font-size: 13px !important;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border: none !important;
    border-radius: 20px !important;
    padding: 4px 12px !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
}
.item .remove {
    margin-left: 5px !important;
    color: white !important;
    opacity: 0.8 !important;
    font-weight: bold !important;
}
.item .remove:hover { opacity: 1 !important; color: #ffc107 !important; }
.ts-dropdown .ts-dropdown-content::-webkit-scrollbar { width: 8px !important; }
.ts-dropdown .ts-dropdown-content::-webkit-scrollbar-track { background: #f1f1f1 !important; border-radius: 4px !important; }
.ts-dropdown .ts-dropdown-content::-webkit-scrollbar-thumb { background: #c1c1c1 !important; border-radius: 4px !important; }
.ts-dropdown .ts-dropdown-content::-webkit-scrollbar-thumb:hover { background: #a8a8a8 !important; }
.ts-control .placeholder { color: #6c757d !important; font-size: 14px !important; }

#print-main-table,
[id^="employee-details-"] { display: none !important; }

#payrollTable { font-size: 0.9rem; }
.table-responsive { max-height: 65vh; }

.btn-print-all {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-weight: bold;
    transition: all 0.3s ease;
}
.btn-print-all:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.btn-print-all:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

@media print {
    .compact-print { font-size: 9pt !important; line-height: 1.1 !important; }
    .compact-print table { font-size: 8pt !important; margin: 2px 0 !important; }
    .compact-print .report-header { padding-bottom: 4px !important; margin-bottom: 6px !important; }
    .compact-print .signature-section { margin-top: 8px !important; }
}

.filter-option { margin-bottom: 5px; }
.filter-label { font-weight: 600; color: #2c3e50; margin-bottom: 3px; }
.filter-card {
    background: #fff;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}
.form-floating > label { right: 0.75rem; left: auto; padding-right: 2.2rem; }
.input-icon {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    color: #6c757d;
    z-index: 5;
}
.form-floating .form-control,
.form-floating .form-select { padding-right: 2.5rem; }

.stat-box {
    border-radius: 14px;
    padding: 14px;
    text-align: center;
    font-weight: 600;
}
.stat-primary { background: linear-gradient(135deg,#e3f2fd,#bbdefb); color:#0d47a1; }
.stat-success { background: linear-gradient(135deg,#e8f5e9,#c8e6c9); color:#1b5e20; }
.stat-warning { background: linear-gradient(135deg,#fff8e1,#ffecb3); color:#e65100; }
.stat-danger { background: linear-gradient(135deg,#ffebee,#ffcdd2); color:#b71c1c; }

.nationality-actions { margin-top: 8px; display: flex; gap: 10px; }
</style>

@can('عرض المرتبات')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-lg rounded-3">
       <div class="card-header bg-dark text-white rounded-top py-3">
    <div class="d-flex justify-content-center gap-2 flex-wrap mb-3">
        <a href="{{ route('payroll.projects-summary') }}" 
           class="btn btn-info px-3 py-2" 
           style="border-radius: 25px; font-weight: 600;">
            <i class="fas fa-chart-bar me-1"></i>
            إجماليات مرتبات المشاريع
        </a>
        
        <a href="{{ route('payroll.projects-departments-summary') }}" 
           class="btn btn-warning px-3 py-2" 
           style="border-radius: 25px; font-weight: 600;">
            <i class="fas fa-layer-group me-1"></i>
            إجماليات الأقسام داخل المشاريع
        </a>
        
        <a href="{{ route('payroll.filtered-summary') }}" 
           class="btn btn-outline-light px-3 py-2" 
           style="border-radius: 25px; font-weight: 600;">
            <i class="fas fa-filter me-1"></i>
            إجماليات فلتر المرتبات
        </a>
    </div>
    
    <h4 class="mb-0 fw-bold text-center">
        <i class="fas fa-file-invoice-dollar me-2"></i>
        طباعة المرتبات الشهرية
    </h4>
</div>
        
        <div class="card-body" id="container">
            <!-- Filter Form -->
            <div class="filter-card no-print">
<form method="GET" action="{{ route('payroll.print-light') }}">

<!-- الصف الأول -->
<div class="row g-4 mb-4">

<div class="col-md-3">
    <div class="form-floating position-relative">
        <i class="fas fa-coins input-icon"></i>
        <select name="currency_filter" class="form-select">
            @foreach($currencyFilterOptions as $value => $label)
                <option value="{{ $value }}" {{ $currencyFilter == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <label>فلتر العملة</label>
    </div>
</div>

<div class="col-md-3">
    <div class="position-relative">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-bold small mb-0">
                <i class="fas fa-building me-1"></i>فلتر الأقسام (اختيار متعدد)
            </label>
            <button type="button" id="selectAllDepartments" class="btn btn-outline-primary btn-sm py-0 px-2">
                اختيار الكل
            </button>
        </div>
        <select id="departmentFilterSelect" 
                name="department_ids[]" 
                multiple 
                class="form-select">
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" 
                    {{ in_array($dept->id, $selectedDepartmentIds) ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
        <div class="text-muted mt-1 small">
            <i class="fas fa-info-circle"></i> اتركه فارغاً لعرض كل الأقسام
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="form-floating position-relative">
        <i class="fas fa-diagram-project input-icon"></i>
        <select name="project_id" class="form-select">
            <option value="">كل المشاريع</option>
            @foreach($projects as $proj)
                <option value="{{ $proj->id }}" {{ $selectedProjectId == $proj->id ? 'selected' : '' }}>
                    {{ $proj->name }}
                </option>
            @endforeach
        </select>
        <label>المشروع</label>
    </div>
</div>

<div class="col-md-3">
    <div class="form-floating position-relative">
        <i class="fas fa-user-check input-icon"></i>
        <select name="attendance_filter" class="form-select">
            <option value="all" {{ $attendanceFilter == 'all' ? 'selected' : '' }}>كل الموظفين</option>
            <option value="exclude_low_attendance" {{ $attendanceFilter == 'exclude_low_attendance' ? 'selected' : '' }}>مستبعد غير النشطين</option>
            <option value="only_low_inactive" {{ $attendanceFilter == 'only_low_inactive' ? 'selected' : '' }}>غير نشطين فقط</option>
        </select>
        <label>فلتر الحضور</label>
    </div>
</div>

</div>

<!-- الصف الثاني -->
<div class="row g-4 mb-4">

<div class="col-md-3">
@if($selectedProjectId && $projectRate)
    <div class="stat-box stat-primary">
        {{ number_format($projectRate->exchange_rate,2) }} LYD/USD
        <div class="small">مخصص للمشروع</div>
    </div>
@elseif($hasExchangeRate)
    <div class="stat-box stat-primary">
        {{ number_format($exchangeRate,2) }} LYD/USD
        <div class="small">سعر الصرف الحالي</div>
    </div>
@else
    <div class="stat-box stat-warning">
        لا يوجد سعر صرف محدد
        <div class="small">سيتم عرض الدولار كما هو</div>
    </div>
@endif
</div>

<div class="col-md-3">
    <div class="stat-box stat-primary">
        {{ count($payrollData) }}
        <div class="small">إجمالي عدد الموظفين</div>
    </div>
</div>

<div class="col-md-3">
    @if($excludedCount > 0)
        <div class="stat-box stat-danger">
            {{ $excludedCount }}
            <div class="small">ممنوعين من الصرف</div>
        </div>
    @else
        <div class="stat-box stat-success">
            {{ count($payrollData) }}
            <div class="small">جميعهم مستحقين</div>
        </div>
    @endif
</div>

<div class="col-md-3">
    <div class="form-floating position-relative">
        <i class="fas fa-calendar input-icon"></i>
        <input type="month" name="month" class="form-control"
               value="{{ $month }}"
               max="{{ now()->format('Y-m') }}">
        <label>الشهر</label>
    </div>
</div>

</div>

<!-- الصف الثالث -->
<div class="row g-4 align-items-end">
    <!-- فلتر الجنسية -->
    <div class="col-md-4">
        <div class="form-floating position-relative">
            <select id="nationalityFilterSelect"
                    name="nationality_filter[]"
                    multiple>
                @foreach($nationalityFilterOptions as $value => $label)
                    @php $cleanName = preg_replace('/\s*\(\d+\)/', '', $label); @endphp
                    <option value="{{ $value }}"
                        {{ is_array($nationalityFilter) && in_array($value, $nationalityFilter) ? 'selected' : '' }}>
                        {{ $cleanName }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="nationality-actions mt-2">
            <button type="button" class="btn btn-sm btn-outline-primary w-50" id="selectAllNationalities">
                <i class="fas fa-check-double me-1"></i> تحديد الكل
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary w-50" id="clearNationalities">
                <i class="fas fa-times me-1"></i> مسح
            </button>
        </div>
    </div>

    <!-- فلتر الموظفين -->
    <div class="col-md-4">
        <div class="form-floating position-relative">
            <i class="fas fa-users input-icon"></i>
            <select id="employeeFilterSelect" 
                    name="employee_ids[]" 
                    multiple
                    class="form-select">
                @foreach($employeesForFilter as $emp)
                    <option value="{{ $emp->id }}" 
                        {{ (is_array($selectedEmployeeIds) && in_array($emp->id, $selectedEmployeeIds)) ? 'selected' : '' }}>
                        {{ $emp->name }} - EMP-{{ $emp->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="text-muted mt-1 small">
            <i class="fas fa-info-circle"></i> يمكنك اختيار أكثر من موظف لعرض بياناتهم فقط
        </div>
    </div>

    <!-- الأزرار -->
    <div class="col-md-4 d-flex gap-3">
        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-filter me-2"></i> تطبيق الفلاتر
        </button>
        <a href="{{ route('payroll.clear-filters') }}" class="btn btn-outline-secondary w-100">
            <i class="fas fa-undo me-2"></i> إعادة تعيين
        </a>
    </div>
</div>

</div>

</form>
</div>

<!-- زر الاعتماد -->
@if($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none' && $isPreviousMonth)
    @if($existingApproval)
        <div class="alert alert-success text-center py-3">
            <h5><i class="fas fa-check-circle"></i> تم اعتماد مرتبات هذا المشروع</h5>
            <p class="mb-2">تاريخ الاعتماد: {{ $existingApproval->approved_at->format('Y-m-d H:i') }}</p>
            <a href="{{ route('payroll.approval.show', $existingApproval) }}" 
               class="btn btn-outline-success btn-sm">
                <i class="fas fa-eye"></i> عرض الاعتماد
            </a>
        </div>
    @elseif(!empty($hasPartialApproval))
        <div class="alert alert-warning text-center py-3">
            <h5><i class="fas fa-user-check"></i> يوجد اعتماد جزئي لهذا المشروع في هذا الشهر</h5>
            <p class="mb-2">اعتماد المشروع بالكامل غير متاح. الموظفون المتبقون يُعتمدون من صفحة الدفعة، ويظهرون في سجل الصرف مع الدفعات السابقة.</p>
            <a href="{{ route('payroll.batch-approval', ['project_id' => $selectedProjectId, 'month' => $month]) }}" class="btn btn-warning">
                اعتماد دفعة
            </a>
        </div>
    @else
        @can('مدير الشؤون الادارية')
                <div class="text-center mb-4">
                    <a href="{{ route('payroll.approval.preview', ['project' => $selectedProjectId, 'month' => $month]) }}" 
                       class="btn btn-success btn-lg px-5">
                        <i class="fas fa-check-circle me-2"></i>اعتماد مرتبات المشروع
                    </a>
                    <p class="text-muted mt-2">
                        <small>
                            <i class="fas fa-info-circle"></i>
                            سيتم فتح صفحة جديدة للمعاينة والاعتماد النهائي
                        </small>
                    </p>
                </div>
        @endcan
    @endif
@elseif($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none' && !$isPreviousMonth)
    <div class="alert alert-info text-center py-3">
        <h5><i class="fas fa-info-circle"></i> لا يمكن الاعتماد الآن</h5>
        <p class="mb-2">يمكن اعتماد المرتبات فقط للأشهر السابقة (غير الشهر الحالي)</p>
        <small>اختر شهر {{ now()->subMonth()->translatedFormat('F') }} أو سابقاً للاعتماد</small>
    </div>
@endif

<!-- الإجماليات والجدول -->
@if($showPayrollDetails)
    @if($hasLYD || $hasUSD)
        <div class="row mb-4 no-print">
            @if($hasLYD)
                <div class="col-md-{{ $hasUSD ? '6' : '12' }}">
                    <div class="section-lyd card-shadow">
                        <h5 class="section-title">إجماليات بالدينار الليبي (LYD)</h5>
                        <div class="row text-center">
                            @foreach(['base_salary' => 'المرتبات الأساسية', 'total_allowances' => 'العلاوات', 'total_penalties' => 'الخصومات', 'total_advances' => 'خصم السلف', 'total_bonuses' => 'المكافآت', 'net_salary' => 'المرتبات النهائية'] as $key => $label)
                                <div class="col-md-4 mb-2">
                                    <div class="info-box lyd-box p-2 text-center">
                                        <small class="text-muted d-block mb-1">{{ $label }}</small>
                                        <strong>{{ number_format($lydTotals[$key], 2) }} LYD</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            
            @if($hasUSD)
                <div class="col-md-{{ $hasLYD ? '6' : '12' }}">
                    <div class="section-usd card-shadow">
                        <h5 class="section-title">إجماليات بالدولار الأمريكي (USD)</h5>
                        <div class="row gx-1 text-center">
                            @foreach(['base_salary' => 'المرتبات الأساسية', 'total_allowances' => 'العلاوات', 'total_penalties' => 'الخصومات', 'total_advances' => 'خصم السلف', 'total_bonuses' => 'المكافآت', 'net_salary' => 'المرتبات النهائية'] as $key => $label)
                                <div class="col-md-4 mb-1">
                                    <div class="info-box usd-box py-1 px-1 text-center">
                                        <small class="text-muted d-block mb-1">{{ $label }}</small>
                                        <strong>{{ number_format($usdTotals[$key], 2) }} USD</strong>
                                        @if($hasExchangeRate && $exchangeRate > 0)
                                            <div style="font-size: 0.8em; color: #5d4037;">
                                                ({{ number_format($usdTotals[$key] * $exchangeRate, 2) }} LYD)
                                            </div>
                                        @else
                                            <div style="font-size: 0.8em; color: #d32f2f;">
                                                ⚠️ لا يوجد سعر صرف للتحويل
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            
            @if($hasUSD && $hasExchangeRate)
                <div class="col-12 mt-3">
                    <div class="alert alert-warning text-center p-3 total-lyd-highlight">
                        <strong>الإجمالي بالدينار الليبي (LYD):</strong> 
                        {{ number_format($totalInLyd, 2) }} LYD 
                        <br>
                        <small>
                            باستخدام سعر صرف: {{ number_format($exchangeRate, 2) }} LYD لكل دولار
                            @if($projectRate)
                                <br>⭐ (سعر مخصص للمشروع: {{ $projects->firstWhere('id', $selectedProjectId)->name ?? '' }})
                            @endif
                        </small>
                    </div>
                </div>
            @elseif($hasUSD && !$hasExchangeRate)
                <div class="col-12 mt-3">
                    <div class="alert alert-info text-center p-3" style="background: #e8f5e9; border: 2px solid #4caf50; color: #1b5e20;">
                        <strong>⚠️ ملاحظة:</strong> 
                        توجد عملات دولارية لكن لا يوجد سعر صرف محدد
                        <br>
                        <small>سيتم عرض الدولار كما هو بدون تحويل</small>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- جدول الموظفين -->
    @if(!empty($payrollData))
        <div class="text-end no-print mb-3">
            <button type="button" class="btn btn-success btn-sm px-3" onclick="printMainTable()">
                <i class="fas fa-print me-2"></i>طباعة التقرير العام
            </button>
            
            <button type="button" class="btn btn-primary btn-sm px-3 me-2" onclick="confirmPrintAllPayrolls()">
                <i class="fas fa-file-invoice-dollar me-2"></i>طباعة كل كشوف المرتبات
            </button>
        </div>
        
        <div class="table-responsive">
            <table id="payrollTable" class="table table-bordered table-hover table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center p-2">#</th>
                        <th class="text-center p-2">اسم الموظف</th>
                        <th class="text-center p-2">الراتب الأساسي<br><small style="font-size: 8px;">من جدول الموظفين</small></th>
                        <th class="text-center p-2">القسم</th>
                        <th class="text-center p-2">الحالة</th>
                        <th class="text-center p-2">أيام الحضور</th>
                        <th class="text-center p-2">العملة</th>
                        <th class="text-center">الراتب <span style="font-size: 8px;">قبل الخصومات و المكافآت</span></th>
                        <th class="text-center p-2">الخصومات</th>
                        <th class="text-center p-2">السلف</th>
                        <th class="text-center p-2">المكافآت</th>
                        @if($hasAnyMealAllowance)
                            <th class="text-center p-2">بدل الإعاشة</th>
                        @endif
                        <th class="text-center p-2">المرتب النهائي</th>
                        <th class="text-center p-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payrollData as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="employee-name-link" 
                                      onclick="showEmployeeDetails('{{ $data['employee_id'] }}', {{ $data['period_number'] ?? 0 }}, '{{ $selectedProjectId ?? '' }}')">
                                    {{ $data['employee_name'] }}
                                </span>
                                @if(isset($data['is_transferred']) && $data['is_transferred'] === true)
                                    <span style="color: #f39c12; font-size: 14px; margin-right: 4px;">🔄</span>
                                @endif
                            </td>
                            <td style="font-weight: bold; color: #2e7d32;">
                                {{ number_format($data['original_base_salary'], 2) }} {{ $data['currency'] }}
                            </td>
                            <td>{{ $data['department_name'] ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $data['is_active'] ? 'bg-success' : 'bg-danger' }}">
                                    {{ $data['is_active'] ? 'نشط' : 'غير نشط' }}
                                    <br>EMP-{{ $data['employee_id'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                @php $unpaidCount = $data['unpaid_leave_count'] ?? 0; @endphp
                                <div style="white-space: nowrap;">
                                    <span><strong>{{ $unpaidCount > 0 ? 'مدفوعة:' : 'حضور:' }}</strong></span>
                                    <span>{{ isset($data['actual_working_days']) ? $data['actual_working_days'] - $unpaidCount : '-' }}</span>
                                </div>
                                @if($unpaidCount > 0)
                                    <div style="white-space: nowrap; color: #b45309;">
                                        <span><strong>بدون مرتب:</strong></span>
                                        <span>{{ $unpaidCount }}</span>
                                    </div>
                                @endif
                                @if(!empty($data['absence_days']) && $data['absence_days'] > 0)
                                    <div style="white-space: nowrap; color :red">
                                        <span><strong>غياب:</strong></span>
                                        <span>{{ $data['absence_days'] }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $data['currency'] }}</td>
                            <td>{{ number_format($data['base_salary'], 2) }}</td>
                            <td>{{ number_format($data['total_penalties'], 2) }}</td>
                            <td>{{ number_format($data['total_advances'], 2) }}</td>
                            <td class="text-center">
                                    @php
                                        $hasAllowances = ($data['total_allowances'] ?? 0) > 0;
                                        $hasBonuses = ($data['total_bonuses'] ?? 0) > 0;
                                        $hasEndOfService = isset($data['end_of_service_details']) && 
                                                           isset($data['end_of_service_details']['reward_days']) && 
                                                           $data['end_of_service_details']['reward_days'] > 0;
                                    @endphp
                                
                                    @if($hasAllowances || $hasBonuses)
                                        @if($hasAllowances)
                                            <div style="white-space: nowrap; color: #0d47a1;">
                                                {{ number_format($data['total_allowances'], 2) }} علاوة
                                            </div>
                                        @endif
                                        @if($hasBonuses)
                                            <div style="white-space: nowrap; color: #2e7d32;">
                                                {{ number_format($data['total_bonuses'], 2) }} مكافأة
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                
                                    @if($hasEndOfService)
                                        <span class="badge bg-success mt-1" style="font-size: 9px;">
                                            <i class="fas fa-gift me-1"></i>
                                            نهاية خدمة: {{ $data['end_of_service_details']['reward_days'] }} يوم
                                            @if(isset($data['end_of_service_details']['total_months']) && $data['end_of_service_details']['total_months'] > 0)
                                                ({{ $data['end_of_service_details']['total_months'] }} شهر)
                                            @endif
                                        </span>
                                    @endif
                                </td>
                            @if($hasAnyMealAllowance)
                                <td class="text-center">
                                    @php $mealRow = \App\Support\MealAllowanceAmounts::fromRow($data); @endphp
                                    @if(($mealRow['lyd'] + $mealRow['usd']) > 0)
                                        <span class="fw-bold text-success">
                                            {{ number_format($mealRow['separate'] ? $mealRow['lyd'] : ($data['meal_allowance'] ?? 0), 2) }} {{ $mealRow['separate'] ? 'LYD' : $data['currency'] }}
                                        </span>
                                        <br>
                                        <small class="text-muted" style="font-size: 10px;">
                                            ({{ number_format($data['meal_allowance'] / max(($data['actual_attendance_days_for_meal'] ?? 1), 1), 2) }} × {{ $data['actual_attendance_days_for_meal'] ?? 0 }} يوم)
                                        </small>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            @endif
                            <td style="font-weight:bold; line-height: 1.4; white-space: nowrap;">
                                @if($data['excluded_from_payroll'] ?? false)
                                    <span style="text-decoration: line-through; color: #888;">
                                        {{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}
                                    </span>
                                    <br>
                                    <span class="text-danger fw-bold">غير مستحق</span>
                                @else
                                    {{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}
                                    @if($data['currency'] === 'USD' && $hasExchangeRate)
                                        <br>
                                        <small style="font-weight:normal; color:#5d4037;">
                                            ({{ number_format($data['net_salary'] * $exchangeRate, 2) }} LYD)
                                        </small>
                                    @elseif($data['currency'] === 'USD' && !$hasExchangeRate)
                                        <br>
                                        <small style="font-weight:normal; color:#d32f2f;">
                                            ⚠️ لا يوجد سعر صرف للتحويل
                                        </small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if($data['excluded_from_payroll'] ?? false)
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#exclusionModal"
                                            data-employee-id="{{ $data['employee_id'] }}"
                                            data-employee-name="{{ $data['employee_name'] }}"
                                            data-action="remove">
                                        ✅ إلغاء الاستثناء
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exclusionModal"
                                            data-employee-id="{{ $data['employee_id'] }}"
                                            data-employee-name="{{ $data['employee_name'] }}"
                                            data-action="add">
                                        🚫 استثناء من الصرف
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-warning text-center py-4">
            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
            <h5>لا توجد بيانات متاحة للعرض</h5>
            <p class="mb-0">لم يتم العثور على موظفين بناءً على الفلاتر المحددة</p>
        </div>
    @endif
@elseif($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none' && $isMonthApproved)
    <div class="text-center py-5 my-4">
        <div class="mb-4">
            <i class="fas fa-lock fa-4x text-warning mb-2"></i>
            <i class="fas fa-file-signature fa-4x text-success mx-3"></i>
        </div>
        <div class="alert alert-warning shadow-sm d-inline-block px-5 py-4" style="border-radius: 20px; background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);">
            <h4 class="mb-3">
                <i class="fas fa-check-circle text-success me-2"></i>
                هذا الشهر معتمد رسمياً
            </h4>
            <p class="mb-2 fs-5">
                تم اعتماد مرتبات شهر 
                <strong>{{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</strong>
            </p>
            <p class="mb-3">
                للمشروع: <strong>{{ $projects->firstWhere('id', $selectedProjectId)->name ?? '' }}</strong>
            </p>
            <hr class="my-3">
            <p class="text-muted mb-0">
                <i class="fas fa-info-circle me-1"></i>
                لا يمكن عرض تفاصيل المرتبات للأشهر المعتمدة هنا
            </p>
            @if($existingApproval)
                <a href="{{ route('payroll.approval.show', $existingApproval) }}" 
                   class="btn btn-success mt-3 px-4">
                    <i class="fas fa-eye me-2"></i>
                    عرض تفاصيل الاعتماد
                </a>
            @endif
        </div>
    </div>
@elseif(!$showPayrollDetails && !$isMonthApproved && ($selectedProjectId === 'all' || empty($selectedProjectId)))
    <div class="text-center py-5 my-4">
        <div class="mb-4">
            <i class="fas fa-project-diagram fa-4x text-primary mb-2"></i>
        </div>
        <div class="alert alert-info shadow-sm d-inline-block px-5 py-4" style="border-radius: 20px;">
            <h4 class="mb-3">
                <i class="fas fa-info-circle text-primary me-2"></i>
                {{ $hasSelectedProjects ? 'لا توجد بيانات للمشاريع المختارة' : 'لم يتم اختيار مشاريع' }}
            </h4>
            @if($hasSelectedProjects)
                <p class="mb-2">
                    المشاريع المختارة: 
                    <strong>
                        @foreach($selectedProjects as $projId)
                            {{ $projects->firstWhere('id', $projId)->name ?? '' }}
                            @if(!$loop->last) , @endif
                        @endforeach
                    </strong>
                </p>
                <p class="text-muted mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    قد لا يوجد موظفين في هذه المشاريع لهذا الشهر
                </p>
            @else
                <p class="text-muted mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    يرجى اختيار مشاريع من <a href="{{ route('payroll.select-projects') }}" class="alert-link">صفحة اختيار المشاريع</a>
                </p>
            @endif
        </div>
    </div>
@endif
</div>
</div>
</div>

<!-- قسم الطباعة الرئيسي -->
<div id="print-main-table" class="d-none print-section">
    <div class="report-header">
        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
        <h2>{{ config('app.company_name', 'الشركة') }}</h2>
        <h4>تقرير المرتبات الشهرية</h4>
        <p>الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
        
        {{-- ⭐⭐⭐ عرض الأقسام (بعد الإصلاح) --}}
        @if(!empty($selectedDepartmentIds) && is_array($selectedDepartmentIds))
            @php
                $deptNames = \App\Models\Department::whereIn('id', $selectedDepartmentIds)
                    ->pluck('name')->toArray();
            @endphp
            <p>الأقسام: {{ implode(' - ', $deptNames) }}</p>
        @else
            <p>الأقسام: جميع الأقسام</p>
        @endif
        
        @if($selectedProjectId && $selectedProjectId !== 'all')
            <p>المشروع: {{ $selectedProjectId === 'none' ? 'بدون مشروع' : $projects->firstWhere('id', $selectedProjectId)?->name ?? 'غير محدد' }}</p>
        @endif
        @if($hasExchangeRate)
            <p>سعر الصرف: {{ number_format($exchangeRate, 2) }} LYD لكل دولار أمريكي</p>
        @else
            <p>⚠️ لا يوجد سعر صرف محدد - سيتم عرض الدولار كما هو</p>
        @endif
        @if(!empty($nationalityFilter) && is_array($nationalityFilter))
            <p style="color: #0d47a1; font-weight: bold;">
                <i class="fas fa-globe-asia me-1"></i>
                الجنسيات المحددة: {{ implode(' - ', $nationalityFilter) }}
            </p>
        @else
            <p style="color: #0d47a1;">
                <i class="fas fa-globe-asia me-1"></i>
                الجنسية: جميع الجنسيات
            </p>
        @endif
        <p>
            <strong>إجمالي عدد الموظفين:</strong> {{ count($payrollData) }}
            @if($excludedCount > 0)
                - <strong>عدد الموظفين الممنوعين من صرف الراتب:</strong> {{ $excludedCount }}
            @endif
        </p>
    </div>

    @if($hasUSD && $hasExchangeRate)
        <div class="total-lyd-highlight" style="text-align: center; padding: 10px; margin: 15px 0; border: 1px solid #e65100; border-radius: 8px; background: #fff8e1; color: #e65100; font-weight: bold; font-size: 12pt;">
            الإجمالي بالدينار الليبي (LYD): {{ number_format($totalInLyd, 2) }} LYD
            <br><small style="font-weight: normal; font-size: 10pt;">(باستخدام سعر صرف: {{ number_format($exchangeRate, 2) }} LYD/USD)</small>
        </div>
    @elseif($hasUSD && !$hasExchangeRate)
        <div class="alert alert-info" style="text-align: center; padding: 10px; margin: 15px 0; border: 1px solid #4caf50; border-radius: 8px; background: #e8f5e9; color: #1b5e20; font-weight: bold; font-size: 12pt;">
            ⚠️ لا يوجد سعر صرف محدد
            <br><small style="font-weight: normal; font-size: 10pt;">سيتم عرض الدولار الأمريكي كما هو بدون تحويل</small>
        </div>
    @endif

    <div style="margin: 20px 0;">
        <h5 style="text-align: center; margin-bottom: 12px; color: #0d47a1; font-weight: 800; font-size: 14pt;">إجماليات المرتبات</h5>
        <table class="totals-table">
            <thead>
                <tr>
                    <th style="border-top-left-radius: 6px;">البند</th>
                    @if($hasLYD)<th>الدينار (LYD)</th>@endif
                    @if($hasUSD)<th>الدولار (USD)</th>@endif
                    @if($hasUSD && $hasExchangeRate)<th style="border-top-right-radius: 6px;">الإجمالي (LYD)</th>@endif
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>المرتبات الأساسية</td>
                    @if($hasLYD)<td>{{ number_format($lydTotals['base_salary'], 2) }}</td>@endif
                    @if($hasUSD)
                        <td>
                            {{ number_format($usdTotals['base_salary'], 2) }}
                            @if($hasExchangeRate)
                                <br><small>({{ number_format($usdTotals['base_salary'] * $exchangeRate, 2) }} LYD)</small>
                            @endif
                        </td>
                    @endif
                    @if($hasUSD && $hasExchangeRate)
                        <td>{{ number_format($lydTotals['base_salary'] + ($usdTotals['base_salary'] * $exchangeRate), 2) }}</td>
                    @endif
                </tr>
                <tr>
                    <td>العلاوات</td>
                    @if($hasLYD)<td>{{ number_format($lydTotals['total_allowances'], 2) }}</td>@endif
                    @if($hasUSD)
                        <td>
                            {{ number_format($usdTotals['total_allowances'], 2) }}
                            @if($hasExchangeRate)
                                <br><small>({{ number_format($usdTotals['total_allowances'] * $exchangeRate, 2) }} LYD)</small>
                            @endif
                        </td>
                    @endif
                    @if($hasUSD && $hasExchangeRate)
                        <td>{{ number_format($lydTotals['total_allowances'] + ($usdTotals['total_allowances'] * $exchangeRate), 2) }}</td>
                    @endif
                </tr>
                <tr>
                    <td>الخصومات</td>
                    @if($hasLYD)<td>{{ number_format($lydTotals['total_penalties'], 2) }}</td>@endif
                    @if($hasUSD)
                        <td>
                            {{ number_format($usdTotals['total_penalties'], 2) }}
                            @if($hasExchangeRate)
                                <br><small>({{ number_format($usdTotals['total_penalties'] * $exchangeRate, 2) }} LYD)</small>
                            @endif
                        </td>
                    @endif
                    @if($hasUSD && $hasExchangeRate)
                        <td>{{ number_format($lydTotals['total_penalties'] + ($usdTotals['total_penalties'] * $exchangeRate), 2) }}</td>
                    @endif
                </tr>
                <tr>
                    <td>خصم السلف</td>
                    @if($hasLYD)<td>{{ number_format($lydTotals['total_advances'], 2) }}</td>@endif
                    @if($hasUSD)
                        <td>
                            {{ number_format($usdTotals['total_advances'], 2) }}
                            @if($hasExchangeRate)
                                <br><small>({{ number_format($usdTotals['total_advances'] * $exchangeRate, 2) }} LYD)</small>
                            @endif
                        </td>
                    @endif
                    @if($hasUSD && $hasExchangeRate)
                        <td>{{ number_format($lydTotals['total_advances'] + ($usdTotals['total_advances'] * $exchangeRate), 2) }}</td>
                    @endif
                </tr>
                <tr>
                    <td>المكافآت</td>
                    @if($hasLYD)<td>{{ number_format($lydTotals['total_bonuses'], 2) }}</td>@endif
                    @if($hasUSD)
                        <td>
                            {{ number_format($usdTotals['total_bonuses'], 2) }}
                            @if($hasExchangeRate)
                                <br><small>({{ number_format($usdTotals['total_bonuses'] * $exchangeRate, 2) }} LYD)</small>
                            @endif
                        </td>
                    @endif
                    @if($hasUSD && $hasExchangeRate)
                        <td>{{ number_format($lydTotals['total_bonuses'] + ($usdTotals['total_bonuses'] * $exchangeRate), 2) }}</td>
                    @endif
                </tr>
                @if($hasAnyMealAllowance)
                    @php
                        $lydMealSum = 0;
                        $usdMealLegacy = 0;
                        $usdMealSeparate = 0;
                        foreach ($payrollData as $mealData) {
                            if ($mealData['excluded_from_payroll'] ?? false) continue;
                            $mealAmounts = \App\Support\MealAllowanceAmounts::fromRow($mealData);
                            if (($mealData['currency'] ?? 'LYD') === 'USD') {
                                if ($mealAmounts['separate']) {
                                    $usdMealSeparate += $mealAmounts['lyd'];
                                } else {
                                    $usdMealLegacy += $mealAmounts['usd'];
                                }
                            } else {
                                $lydMealSum += $mealAmounts['lyd'];
                            }
                        }
                    @endphp
                    <tr>
                        <td>بدل الإعاشة</td>
                        @if($hasLYD)
                            <td>{{ number_format($lydMealSum + $usdMealSeparate, 2) }} LYD</td>
                        @endif
                        @if($hasUSD)
                            <td>
                                {{ number_format($usdMealLegacy, 2) }}
                                @if($usdMealSeparate > 0)
                                    <br><small>+ {{ number_format($usdMealSeparate, 2) }} LYD إعاشة</small>
                                @endif
                                @if($hasExchangeRate && $usdMealLegacy > 0)
                                    <br><small>({{ number_format($usdMealLegacy * $exchangeRate, 2) }} LYD)</small>
                                @endif
                            </td>
                        @endif
                        @if($hasUSD && $hasExchangeRate)
                            <td>{{ number_format($lydMealSum + $usdMealSeparate + ($usdMealLegacy * $exchangeRate), 2) }}</td>
                        @endif
                    </tr>
                @endif
                <tr class="total-row">
                    <td style="font-weight: bold; color: #c62828;">المرتبات النهائية</td>
                    @if($hasLYD)<td style="font-weight: bold;">{{ number_format($lydTotals['net_salary'], 2) }}</td>@endif
                    @if($hasUSD)
                        <td style="font-weight: bold;">
                            {{ number_format($usdTotals['net_salary'], 2) }}
                            @if($hasExchangeRate)
                                <br><small>({{ number_format($usdTotals['net_salary'] * $exchangeRate, 2) }} LYD)</small>
                            @endif
                        </td>
                    @endif
                    @if($hasUSD && $hasExchangeRate)
                        <td style="font-weight: bold; color: #b71c1c;">{{ number_format($totalInLyd, 2) }}</td>
                    @endif
                </tr>
            </tbody>
        </table>
    </div>

    <h5 style="text-align: center; margin: 20px 0 12px; color: #0d47a1; font-weight: 800; font-size: 13pt;">تفاصيل الموظفين</h5>
    <table class="payroll-table">
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th class="text-center">اسم الموظف</th>
                <th class="text-center">الراتب الأساسي<br><small style="font-size: 8px;">من جدول الموظفين</small></th>
                <th class="text-center">القسم</th>
                <th class="text-center p-2">الحالة</th>
                <th class="text-center">العملة</th>
                <th class="text-center">أيام الحضور</th>
                <th class="text-center">الراتب <span style="font-size: 8px;">قبل الخصومات و المكافآت</span></th>
                <th class="text-center">الخصومات</th>
                <th class="text-center">السلف</th>
                <th class="text-center">المكافآت</th>
                @if($hasAnyMealAllowance)
                    <th class="text-center p-2">بدل الإعاشة</th>
                @endif
                <th class="text-center">المرتب النهائي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payrollData as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data['employee_name'] }}</td>
                    <td style="font-weight: bold; color: #2e7d32;">
                        {{ number_format($data['original_base_salary'], 2) }} {{ $data['currency'] }}
                    </td>
                    <td>{{ $data['department_name'] ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $data['is_active'] ? 'bg-success' : 'bg-danger' }}">
                            {{ $data['is_active'] ? 'نشط' : 'غير نشط' }}
                        </span>
                    </td>
                    <td>{{ $data['currency'] }}</td>
                    <td class="text-center">
                        @php $unpaidCount = $data['unpaid_leave_count'] ?? 0; @endphp
                        <div style="white-space: nowrap;">
                            <span><strong>{{ $unpaidCount > 0 ? 'مدفوعة:' : 'حضور:' }}</strong></span>
                            <span>{{ isset($data['actual_working_days']) ? $data['actual_working_days'] - $unpaidCount : '-' }}</span>
                        </div>
                        @if($unpaidCount > 0)
                            <div style="white-space: nowrap; color: #b45309;">
                                <span><strong>بدون مرتب:</strong></span>
                                <span>{{ $unpaidCount }}</span>
                            </div>
                        @endif
                        @if(!empty($data['absence_days']) && $data['absence_days'] > 0)
                            <div style="white-space: nowrap; color :red">
                                <span><strong>غياب:</strong></span>
                                <span>{{ $data['absence_days'] }}</span>
                            </div>
                        @endif
                    </td>
                    <td>{{ number_format($data['base_salary'], 2) }}</td>
                    <td>{{ number_format($data['total_penalties'], 2) }}</td>
                    <td>{{ number_format($data['total_advances'], 2) }}</td>
                    <td class="text-center">
                        @php
                            $hasAllowances = ($data['total_allowances'] ?? 0) > 0;
                            $hasBonuses = ($data['total_bonuses'] ?? 0) > 0;
                            $hasEndOfService = isset($data['end_of_service_details']) && 
                                               isset($data['end_of_service_details']['reward_days']) && 
                                               $data['end_of_service_details']['reward_days'] > 0;
                        @endphp
                    
                        @if($hasAllowances || $hasBonuses)
                            @if($hasAllowances)
                                <div style="white-space: nowrap;">{{ number_format($data['total_allowances'], 2) }} علاوة</div>
                            @endif
                            @if($hasBonuses)
                                <div style="white-space: nowrap;">{{ number_format($data['total_bonuses'], 2) }} مكافأة</div>
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    
                        @if($hasEndOfService)
                            <span class="badge bg-success mt-1" style="font-size: 9px;">
                                <i class="fas fa-gift me-1"></i>
                                نهاية خدمة: {{ $data['end_of_service_details']['reward_days'] }} يوم
                                @if(isset($data['end_of_service_details']['total_months']) && $data['end_of_service_details']['total_months'] > 0)
                                    ({{ $data['end_of_service_details']['total_months'] }} شهر)
                                @endif
                            </span>
                        @endif
                    </td>
                    @if($hasAnyMealAllowance)
                        <td class="text-center">
                            @php $mealRow = \App\Support\MealAllowanceAmounts::fromRow($data); @endphp
                            @if(($mealRow['lyd'] + $mealRow['usd']) > 0)
                                <span class="fw-bold text-success">
                                    {{ number_format($mealRow['separate'] ? $mealRow['lyd'] : ($data['meal_allowance'] ?? 0), 2) }} {{ $mealRow['separate'] ? 'LYD' : $data['currency'] }}
                                </span>
                                <br>
                                <small class="text-muted" style="font-size: 10px;">
                                    ({{ number_format($data['meal_allowance'] / max(($data['actual_attendance_days_for_meal'] ?? 1), 1), 2) }} × {{ $data['actual_attendance_days_for_meal'] ?? 0 }} يوم)
                                </small>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    @endif
                    <td style="font-weight:bold; line-height: 1.4; white-space: nowrap;">
                        @if($data['excluded_from_payroll'] ?? false)
                            <span style="text-decoration: line-through; color: #888;">
                                {{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}
                            </span>
                            <br>
                            <span style="white-space: nowrap; color :red">غير مستحق</span>
                        @else
                            {{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}
                            @if($data['currency'] === 'USD' && $hasExchangeRate)
                                <br>
                                <small style="font-weight:normal; color:#5d4037;">
                                    ({{ number_format($data['net_salary'] * $exchangeRate, 2) }} LYD)
                                </small>
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; display: flex; justify-content: space-between; padding: 0 40px;">
        <div style="text-align: center; width: 30%;">
            <p style="margin-bottom: 8px; font-weight: bold; font-size: 10pt;">مدير الشؤون الإدارية</p>
            <div style="border-top: .5px dotted #000; width: 70%; margin: 0 auto;"></div>
        </div>
        <div style="text-align: center; width: 30%;">
            <p style="margin-bottom: 8px; font-weight: bold; font-size: 10pt;">مدير الإدارة المالية</p>
            <div style="border-top: .5px dotted #000; width: 70%; margin: 0 auto;"></div>
        </div>
        <div style="text-align: center; width: 30%;">
            <p style="margin-bottom: 8px; font-weight: bold; font-size: 10pt;">مدير إدارة المشروعات</p>
            <div style="border-top: .5px dotted #000; width: 70%; margin: 0 auto;"></div>
        </div>
    </div>

    <div style="margin-top: 20px; text-align: center; font-size: 9pt; color: #666;">
        <p>تم إنشاء التقرير في: {{ now()->format('Y-m-d H:i') }} | {{ config('app.name', 'نظام الرواتب') }} | بواسطة: {{ Auth::user()->name }}</p>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="employeeDetailModal" tabindex="-1" aria-labelledby="employeeDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-gradient-dark text-white">
                <h5 class="modal-title" id="employeeDetailModalLabel">تفاصيل مرتب الموظف</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalEmployeeContent" style="max-height: 70vh; overflow-y: auto;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-success" onclick="printModalContent()">
                    <i class="fas fa-print me-1"></i>طباعة التفاصيل
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: استثناء موظف من الصرف -->
<div class="modal fade" id="exclusionModal" tabindex="-1" aria-labelledby="exclusionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('payroll.toggle-monthly-exclusion') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="exclusionModalLabel">استثناء موظف من الصرف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="employee_id" id="modal_employee_id">
                    <input type="hidden" name="payroll_month" value="{{ $month }}">
                    
                    <p id="modal_message"></p>
                    
                    <div class="mb-3">
                        <label class="form-label">سبب الاستثناء (اختياري)</label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="مثال: إجازة بدون راتب، تحقيق داخلي..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-danger" id="modal_submit_btn">تأكيد الاستثناء</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
// =============================================
// ⭐⭐ تعريف الدوال قبل استخدامها ⭐⭐
// =============================================

function showEmployeeDetails(employeeId, periodIndex = 0, projectFilter = '') {
    console.log('جلب بيانات الموظف:', employeeId, 'الفترة:', periodIndex, 'المشروع:', projectFilter);
    
    document.getElementById('modalEmployeeContent').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">جاري التحميل...</span>
            </div>
            <p class="mt-2">جاري تحميل بيانات الموظف...</p>
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('employeeDetailModal'));
    modal.show();
    
    const exchangeRateParam = {{ $hasExchangeRate ? 'true' : 'false' }} ? '&exchange_rate={{ $exchangeRate ?? "" }}' : '';
    const periodParam = `&period_index=${periodIndex}`;
    const projectParam = projectFilter ? `&project_filter=${projectFilter}` : '';
    
    fetch(`{{ url('/employee-payroll-details') }}/${employeeId}?month={{ $month }}${exchangeRateParam}${periodParam}${projectParam}`)
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.text();
        })
        .then(html => {
            document.getElementById('modalEmployeeContent').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('modalEmployeeContent').innerHTML = `
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle"></i>
                    <br>
                    حدث خطأ في تحميل البيانات
                    <br>
                    <small>${error.message}</small>
                </div>
            `;
        });
}

function printModalContent() {
    const printContent = document.getElementById('modalEmployeeContent').innerHTML;
    const printWindow = window.open('', '_blank', 'width=800,height=700');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="utf-8">
            <title>تفاصيل مرتب الموظف</title>
            <style>
                @page { size: A4; margin: 10mm; }
                body {
                    font-family: 'Segoe UI', Tahoma, 'Noto Sans Arabic', sans-serif;
                    direction: rtl;
                    margin: 0;
                    padding: 10mm;
                    line-height: 1.4;
                    color: #333;
                    font-size: 10pt;
                }
                .report-header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 12px; margin-bottom: 15px; }
                .report-header h2 { margin: 5px 0; color: #0d47a1; font-size: 18pt; }
                .report-header h4 { margin: 5px 0; color: #1565c0; font-size: 14pt; }
                .company-logo { max-height: 50px; margin-bottom: 6px; }
                .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin: 10px 0; }
                .info-grid p { margin: 0; padding: 6px; background: #f9f9f9; border-radius: 3px; font-size: 9.5pt; }
                table { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 9pt; }
                th, td { border: 1px solid #000; padding: 5px; text-align: center; }
                th { background-color: #f0f0f0; font-weight: bold; }
                .alert { padding: 6px; margin: 8px 0; border-radius: 3px; font-size: 8.5pt; }
                h5 { text-align: center; margin: 15px 0 10px; font-weight: bold; color: #0d47a1; font-size: 12pt; }
                .signature-section {
                    display: flex;
                    justify-content: space-between;
                    margin-top: 25px;
                    padding: 0 30px;
                }
                .signature-box { text-align: center; width: 30%; }
                .signature-box p { margin: 0 0 6px; font-weight: bold; font-size: 9pt; }
                .signature-line { border-top: .5px dotted #000; width: 70%; margin: 0 auto; }
                @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
            </style>
        </head>
        <body>
            ${printContent}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 600);
}

function printMainTable() {
    const content = document.getElementById('print-main-table').innerHTML;
    const win = window.open('', '_blank', 'width=1200,height=800');
    win.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="utf-8">
            <title>تقرير المرتبات الشهرية - {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</title>
            <style>
                @page { size: landscape; margin: 10mm; }
                body { 
                    font-family: 'Segoe UI', Tahoma, 'Noto Sans Arabic', sans-serif; 
                    direction: rtl; 
                    margin: 0; 
                    padding: 10mm;
                    font-size: 9pt;
                    color: #212121;
                    line-height: 1.35;
                }
                .report-header { text-align: center; border-bottom: 2px solid #0d47a1; padding-bottom: 15px; margin-bottom: 18px; }
                .report-header h2 { margin: 5px 0; color: #0d47a1; font-size: 18pt; font-weight: 800; }
                .report-header h4 { margin: 5px 0; color: #1565c0; font-size: 14pt; }
                .company-logo { max-height: 50px; margin-bottom: 6px; }
                .total-lyd-highlight { 
                    text-align: center; padding: 10px; margin: 15px 0; 
                    border: 1px solid #e65100; border-radius: 8px; 
                    background: #fff8e1; color: #e65100; font-weight: bold; 
                    font-size: 11pt;
                }
                .totals-table, .payroll-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .totals-table th, .totals-table td, .payroll-table th, .payroll-table td {
                    border: 1px solid #000; padding: 5px; text-align: center;
                }
                .totals-table th, .payroll-table th {
                    background-color: #e3f2fd; font-weight: bold; color: #0d47a1;
                }
                .totals-table tr:last-child td { font-weight: bold; background-color: #f5f5f5; }
                h5 { text-align: center; margin: 20px 0 10px; color: #0d47a1; font-weight: 800; font-size: 13pt; }
                .signature-section {
                    display: flex;
                    justify-content: space-between;
                    margin-top: 25px;
                    padding: 0 30px;
                }
                .signature-box { text-align: center; width: 30%; }
                .signature-box p { margin: 0 0 6px; font-weight: bold; font-size: 9pt; }
                .signature-line { border-top: .5px dotted #000; width: 70%; margin: 0 auto; }
                @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
            </style>
        </head>
        <body>${content}</body>
        </html>
    `);
    win.document.close();
    win.focus();
    setTimeout(() => {
        win.print();
        win.close();
    }, 600);
}

function confirmPrintAllPayrolls() {
    const employeeIds = [];
    const employeeNames = [];
    
    document.querySelectorAll('#payrollTable tbody tr').forEach(row => {
        const employeeNameLink = row.querySelector('td:nth-child(2) .employee-name-link');
        if (employeeNameLink) {
            const onclickAttr = employeeNameLink.getAttribute('onclick');
            if (onclickAttr) {
                const match = onclickAttr.match(/'([^']+)'/);
                if (match) {
                    employeeIds.push(match[1]);
                    employeeNames.push(employeeNameLink.textContent.trim());
                }
            }
        }
    });

    if (employeeIds.length === 0) {
        alert('⚠️ لا توجد بيانات للموظفين للطباعة');
        return;
    }

    const employeeCount = employeeIds.length;
    const employeeListPreview = employeeNames.slice(0, 5).join(', ') + (employeeNames.length > 5 ? '...' : '');
    
    const confirmation = confirm(
        `📋 سيتم طباعة كشوف مرتبات ${employeeCount} موظف\n\n` +
        `👥 الموظفين: ${employeeListPreview}\n\n` +
        `⚠️ سيتم فتح نافذة طباعة واحدة تحتوي على جميع كشوف المرتبات.\n\n` +
        `هل تريد المتابعة؟`
    );

    if (confirmation) {
        printAllEmployeePayrolls(employeeIds, employeeNames);
    }
}

function printAllEmployeePayrolls(employeeIds, employeeNames) {
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري التحضير للطباعة...';
    button.disabled = true;

    let completed = 0;
    const total = employeeIds.length;
    const allPayrollsContent = [];

    function collectAllPayrolls() {
        employeeIds.forEach((employeeId, index) => {
            const exchangeRateParam = {{ $hasExchangeRate ? 'true' : 'false' }} ? '&exchange_rate={{ $exchangeRate ?? "" }}' : '';
            
            fetch(`{{ url('/employee-payroll-details') }}/${employeeId}?month={{ $month }}${exchangeRateParam}&compact=1`)
                .then(response => {
                    if (!response.ok) throw new Error('Network error');
                    return response.text();
                })
                .then(html => {
                    const optimizedHtml = optimizeHtmlForBatchPrint(html, employeeNames[index], index + 1);
                    allPayrollsContent.push(optimizedHtml);
                    completed++;
                    
                    button.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i>جاري تجهيز ${completed}/${total}...`;
                    
                    if (completed >= total) {
                        mergeAndPrintAllPayrolls(allPayrollsContent, employeeNames.length);
                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.disabled = false;
                        }, 1000);
                    }
                })
                .catch(error => {
                    console.error(`خطأ في تحميل بيانات ${employeeNames[index]}:`, error);
                    completed++;
                    allPayrollsContent.push(createErrorContent(employeeNames[index], error.message));
                    
                    if (completed >= total) {
                        mergeAndPrintAllPayrolls(allPayrollsContent, employeeNames.length);
                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.disabled = false;
                        }, 1000);
                    }
                });
        });
    }

    collectAllPayrolls();
}

function optimizeHtmlForBatchPrint(html, employeeName, index) {
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;

    const elementsToRemove = tempDiv.querySelectorAll('.no-print, .modal-footer, .btn, .alert-secondary, .modal-header');
    elementsToRemove.forEach(el => el.remove());

    const content = tempDiv.querySelector('.modal-body') || tempDiv;
    
    const employeeSection = document.createElement('div');
    employeeSection.className = 'employee-payroll-section page-break-after';
    employeeSection.style.cssText = `
        page-break-after: always;
        break-after: page;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px dashed #ccc;
    `;

    const header = document.createElement('div');
    header.className = 'employee-header';
    header.style.cssText = `
        text-align: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        page-break-inside: avoid;
    `;
    header.innerHTML = `
        <h3 style="margin: 0; font-size: 16pt;">كشف المرتب - ${employeeName}</h3>
        <p style="margin: 5px 0 0; font-size: 10pt;">(${index})</p>
    `;

    employeeSection.appendChild(header);
    employeeSection.appendChild(content.cloneNode(true));

    return employeeSection.outerHTML;
}

function createErrorContent(employeeName, error) {
    return `
        <div class="employee-payroll-section page-break-after" style="page-break-after: always; break-after: page; margin-bottom: 20px; padding: 20px; border: 2px solid #e74c3c; border-radius: 8px; background: #ffeaa7;">
            <div class="employee-header" style="text-align: center; background: #e74c3c; color: white; padding: 10px; margin-bottom: 15px; border-radius: 8px;">
                <h3 style="margin: 0; font-size: 16pt;">⚠️ خطأ في تحميل البيانات - ${employeeName}</h3>
            </div>
            <div class="alert alert-danger text-center" style="padding: 15px; font-size: 12pt;">
                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                <br>
                <strong>لا يمكن تحميل كشف مرتب ${employeeName}</strong>
                <br>
                <small style="font-size: 10pt;">${error}</small>
            </div>
        </div>
    `;
}

function mergeAndPrintAllPayrolls(allContent, totalEmployees) {
    const combinedHtml = `
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="utf-8">
            <title>كشوف مرتبات الموظفين - {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</title>
            <style>
                @page { size: A4; margin: 15mm 10mm; font-size: 10pt; }
                body {
                    font-family: 'Segoe UI', Tahoma, 'Noto Sans Arabic', sans-serif;
                    direction: rtl;
                    margin: 0;
                    padding: 0;
                    line-height: 1.4;
                    color: #333;
                    font-size: 10pt;
                    background: white;
                }
                .employee-payroll-section {
                    page-break-after: always;
                    break-after: page;
                    margin-bottom: 20mm;
                    padding-bottom: 10mm;
                }
                .page-break-after { page-break-after: always; }
                .page-break-before { page-break-before: always; }
                .no-break { page-break-inside: avoid; }
                .report-header {
                    text-align: center;
                    border-bottom: 2px solid #0d47a1;
                    padding-bottom: 10px;
                    margin-bottom: 15px;
                    page-break-inside: avoid;
                }
                .report-header h2 { margin: 5px 0; color: #0d47a1; font-size: 18pt; font-weight: bold; }
                .report-header h4 { margin: 5px 0; color: #1565c0; font-size: 14pt; }
                .company-logo { max-height: 50px; margin-bottom: 5px; }
                table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 9pt; page-break-inside: avoid; }
                th, td { border: 1px solid #000; padding: 6px 4px; text-align: center; }
                th { background-color: #f0f0f0; font-weight: bold; }
                .alert { padding: 8px; margin: 8px 0; border-radius: 4px; font-size: 9pt; page-break-inside: avoid; }
                .signature-section {
                    display: flex;
                    justify-content: space-between;
                    margin-top: 20px;
                    padding: 0 30px;
                    page-break-inside: avoid;
                }
                .signature-box { text-align: center; width: 30%; }
                .signature-box p { margin: 0 0 8px; font-weight: bold; font-size: 9pt; }
                .signature-line { border-top: 1px dotted #000; width: 80%; margin: 0 auto; }
                .global-header {
                    text-align: center;
                    background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
                    color: white;
                    padding: 15px;
                    margin-bottom: 20px;
                    border-radius: 8px;
                    page-break-after: avoid;
                }
                @media print {
                    body { -webkit-print-color-adjust: exact; print-color-adjust: exact; margin: 15mm 10mm; }
                    .employee-payroll-section { margin-bottom: 15mm; padding-bottom: 5mm; }
                    .no-print { display: none !important; }
                }
            </style>
        </head>
        <body>
            <div class="global-header">
                <h2>كشوف مرتبات الموظفين</h2>
                <h4>الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</h4>
                <p>عدد الموظفين: ${totalEmployees} | تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>
                @if($hasExchangeRate)
                    <p>سعر الصرف: {{ number_format($exchangeRate, 2) }} LYD/USD</p>
                @else
                    <p>⚠️ لا يوجد سعر صرف محدد - الدولار يعرض كما هو</p>
                @endif
            </div>

            ${allContent.join('')}

        </body>
        </html>
    `;

    const printWindow = window.open('', '_blank', 'width=1200,height=800,scrollbars=yes');
    printWindow.document.write(combinedHtml);
    printWindow.document.close();

    printWindow.onload = function() {
        setTimeout(() => {
            printWindow.focus();
            printWindow.print();
            setTimeout(() => {
                printWindow.close();
            }, 1000);
        }, 1000);
    };
}

// =============================================
// ⭐⭐ تهيئة الـ DataTables و Tom Select ⭐⭐
// =============================================

$(document).ready(function() {
    // تهيئة DataTables
    $('#payrollTable').DataTable({
        "language": {
            "sEmptyTable": "لا توجد بيانات متاحة في الجدول",
            "sInfo": "عرض _START_ إلى _END_ من _TOTAL_ مدخلات",
            "sInfoEmpty": "عرض 0 إلى 0 من 0 مدخلات",
            "sInfoFiltered": "(تمت التصفية من _MAX_ مدخلات)",
            "sLengthMenu": "عرض _MENU_ مدخلات",
            "sLoadingRecords": "جارٍ التحميل...",
            "sSearch": "بحث:",
            "sZeroRecords": "لم يُعثر على أية سجلات",
            "oPaginate": {
                "sFirst": "الأول",
                "sLast": "الأخير",
                "sNext": "التالي",
                "sPrevious": "السابق"
            }
        },
        "pageLength": 50,
        "lengthMenu": [[ 50, 100, 250, -1], [ 50, 100, 250, "الكل"]]
    });

    // تهيئة Tom Select للجنسيات
    if (typeof TomSelect !== 'undefined') {
        var tomSelectInstance = new TomSelect('#nationalityFilterSelect', {
            plugins: ['remove_button', 'dropdown_input'],
            create: false,
            maxItems: null,
            maxOptions: null,
            placeholder: 'اختر جنسية أو أكثر',
            hideSelected: false,
            closeAfterSelect: false,
            allowEmptyOption: true,
            render: {
                option: function(data, escape) {
                    if (data.value === 'all') {
                        return '<div class="option"><i class="fas fa-globe-asia ml-2"></i>' + escape(data.text) + '</div>';
                    }
                    if (data.disabled) {
                        return '<div class="option disabled" style="text-align: center; font-weight: bold; background: #f0f0f0;">' + escape(data.text) + '</div>';
                    }
                    return '<div class="option"><i class=" ml-2"></i>' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    if (data.value === 'all') {
                        return '<div class="item bg-primary text-white rounded-pill px-3 py-1 m-1"><i class="fas fa-globe-asia ml-1"></i>' + escape(data.text) + '</div>';
                    }
                    return '<div class="item bg-info text-white rounded-pill px-3 py-1 m-1"><i class=" ml-1"></i>' + escape(data.text) + '</div>';
                }
            },
            onChange: function(values) {
                if (values && values.includes('all') && values.length > 1) {
                    var newValues = values.filter(v => v !== 'all');
                    this.setValue(newValues);
                    if (typeof toastr !== 'undefined') {
                        toastr.info('تم إلغاء "جميع الجنسيات" لأنك اخترت جنسيات محددة');
                    } else {
                        alert('تم إلغاء "جميع الجنسيات" لأنك اخترت جنسيات محددة');
                    }
                }
            }
        });

        $('#selectAllNationalities').on('click', function() {
            var select = document.getElementById('nationalityFilterSelect');
            var allValues = [];
            for (var i = 0; i < select.options.length; i++) {
                var option = select.options[i];
                if (option.value && option.value !== 'all' && !option.disabled) {
                    allValues.push(option.value);
                }
            }
            allValues.unshift('all');
            tomSelectInstance.setValue(allValues);
            $(this).removeClass('btn-outline-primary').addClass('btn-success');
            setTimeout(() => { $(this).removeClass('btn-success').addClass('btn-outline-primary'); }, 500);
        });

        $('#clearNationalities').on('click', function() {
            tomSelectInstance.clear();
            $(this).removeClass('btn-outline-secondary').addClass('btn-warning');
            setTimeout(() => { $(this).removeClass('btn-warning').addClass('btn-outline-secondary'); }, 500);
        });

        new TomSelect('#employeeFilterSelect', {
            plugins: ['remove_button', 'dropdown_input'],
            create: false,
            maxItems: null,
            maxOptions: 100,
            placeholder: '🔍 ابحث عن موظف...',
            closeAfterSelect: false,
            searchField: ['text'],
            search: true,
            render: {
                option: function(data, escape) {
                    return '<div class="option py-2 border-bottom">' + 
                           '<i class="fas fa-user-circle text-primary me-2"></i> ' + 
                           escape(data.text) + 
                           '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item bg-primary text-white rounded-pill px-3 py-1 m-1">' + 
                           '<i class="fas fa-user me-1"></i> ' + 
                           escape(data.text) + 
                           '</div>';
                }
            }
        });
    } else {
        console.error('Tom Select not loaded!');
    }

    // ⭐⭐ تهيئة فلتر الأقسام (multi-select)
    if (document.getElementById('departmentFilterSelect')) {
        var departmentTomSelect = new TomSelect('#departmentFilterSelect', {
            plugins: ['remove_button', 'dropdown_input'],
            create: false,
            maxItems: null,
            maxOptions: null,
            placeholder: '🔍 اختر قسم أو أكثر...',
            hideSelected: false,
            closeAfterSelect: false,
            allowEmptyOption: true,
            render: {
                option: function(data, escape) {
                    return '<div class="option"><i class="fas fa-building text-primary me-2"></i>' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item bg-warning text-dark rounded-pill px-3 py-1 m-1"><i class="fas fa-building me-1"></i>' + escape(data.text) + '</div>';
                }
            }
        });

        function allDepartmentValues() {
            return Object.keys(departmentTomSelect.options);
        }

        function allDepartmentsSelected() {
            var allValues = allDepartmentValues();
            var selected = departmentTomSelect.getValue() || [];
            return allValues.length > 0 && selected.length === allValues.length;
        }

        function refreshDepartmentToggleButton() {
            var $btn = $('#selectAllDepartments');
            if (allDepartmentsSelected()) {
                $btn.text('إلغاء الكل').removeClass('btn-outline-primary').addClass('btn-outline-danger');
            } else {
                $btn.text('اختيار الكل').removeClass('btn-outline-danger').addClass('btn-outline-primary');
            }
        }

        $('#selectAllDepartments').on('click', function() {
            if (allDepartmentsSelected()) {
                departmentTomSelect.clear();
            } else {
                departmentTomSelect.setValue(allDepartmentValues());
            }
            refreshDepartmentToggleButton();
        });

        departmentTomSelect.on('change', refreshDepartmentToggleButton);
        refreshDepartmentToggleButton();
    }

    $('#nationalityFilterSelect').on('change', function() {
        const selectedNationality = $(this).val();
        if (selectedNationality !== 'all') {
            console.log('تم اختيار الجنسية: ' + selectedNationality);
        }
    });

    const nationalityFilter = $('#nationalityFilterSelect').val();
    if (nationalityFilter && nationalityFilter !== 'all') {
        localStorage.setItem('last_nationality_filter', nationalityFilter);
    }
});

// =============================================
// ⭐⭐ مودال الاستثناء ⭐⭐
// =============================================

document.addEventListener('DOMContentLoaded', function () {
    const exclusionModal = document.getElementById('exclusionModal');
    exclusionModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const employeeId = button.getAttribute('data-employee-id');
        const employeeName = button.getAttribute('data-employee-name');
        const action = button.getAttribute('data-action');

        document.getElementById('modal_employee_id').value = employeeId;

        const messageEl = exclusionModal.querySelector('#modal_message');
        const submitBtn = exclusionModal.querySelector('#modal_submit_btn');

        if (action === 'add') {
            messageEl.innerHTML = `هل أنت متأكد من استثناء الموظف <strong>${employeeName}</strong> من صرف المرتب لشهر <strong>{{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</strong>؟`;
            submitBtn.textContent = 'تأكيد الاستثناء';
            submitBtn.className = 'btn btn-danger';
        } else {
            messageEl.innerHTML = `هل أنت متأكد من إلغاء استثناء الموظف <strong>${employeeName}</strong>؟`;
            submitBtn.textContent = 'تأكيد الإلغاء';
            submitBtn.className = 'btn btn-success';
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    let exchangeRateInput = document.getElementById('exchange_rate');
    
    if (exchangeRateInput && exchangeRateInput.type === 'hidden') {
        return;
    }
    
    if (exchangeRateInput) {
        const savedRate = localStorage.getItem('last_exchange_rate');
        const currentRateFromServer = parseFloat("{{ $exchangeRate ?? 0 }}");
        const urlParams = new URLSearchParams(window.location.search);
        const hasRedirected = urlParams.get('_auto_redirect');

        if (savedRate && currentRateFromServer === 0 && !hasRedirected) {
            urlParams.set('exchange_rate', parseFloat(savedRate).toFixed(2));
            urlParams.set('_auto_redirect', '1');
            const newUrl = window.location.pathname + '?' + urlParams.toString();
            window.location.href = newUrl;
            return;
        }

        const form = document.querySelector('form[method="GET"]');
        if (form) {
            form.addEventListener('submit', function () {
                const rate = exchangeRateInput.value.trim();
                if (rate && !isNaN(rate) && parseFloat(rate) > 0) {
                    localStorage.setItem('last_exchange_rate', parseFloat(rate).toFixed(2));
                }
            });
        }
    }
});
</script>
@endsection  