@extends('layouts.app')

@section('title', 'إدارة عقود العمل')

<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet" />

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 15px;
        margin-bottom: 30px;
    }
    
    .stats-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 18px 15px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .stats-card .stats-icon {
        font-size: 1.8rem;
        margin-bottom: 5px;
        display: block;
    }
    
    .stats-card .stats-number {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.2;
    }
    
    .stats-card .stats-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 2px;
        font-weight: 500;
    }
    
    .stats-card.total::before { background: #0d6efd; }
    .stats-card.total .stats-number { color: #0d6efd; }
    .stats-card.valid::before { background: #198754; }
    .stats-card.valid .stats-number { color: #198754; }
    .stats-card.expiring::before { background: #ffc107; }
    .stats-card.expiring .stats-number { color: #d39e00; }
    .stats-card.expired::before { background: #dc3545; }
    .stats-card.expired .stats-number { color: #dc3545; }
    .stats-card.no-contract::before { background: #6c757d; }
    .stats-card.no-contract .stats-number { color: #6c757d; }
    .stats-card.with-contract::before { background: #0dcaf0; }
    .stats-card.with-contract .stats-number { color: #0dcaf0; }
    .stats-card.undelivered::before { background: #fd7e14; }
    .stats-card.undelivered .stats-number { color: #fd7e14; }

    .nav-tabs-custom {
        border-bottom: 2px solid #e9ecef;
        margin-bottom: 25px;
    }
    
    .nav-tabs-custom .nav-item {
        margin-bottom: -2px;
    }
    
    .nav-tabs-custom .nav-link {
        border: none;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 0.95rem;
        color: #6c757d;
        background: transparent;
        border-radius: 0;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .nav-tabs-custom .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 3px;
        background: #0d6efd;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    
    .nav-tabs-custom .nav-link:hover {
        color: #0d6efd;
        background: #f8f9fa;
    }
    
    .nav-tabs-custom .nav-link.active {
        color: #0d6efd;
        background: transparent;
    }
    
    .nav-tabs-custom .nav-link.active::after {
        width: 60%;
    }
    
    .nav-tabs-custom .nav-link .tab-badge {
        margin-right: 6px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .nav-tabs-custom .nav-link.active-tab-valid {
        color: #198754 !important;
    }
    .nav-tabs-custom .nav-link.active-tab-valid::after {
        background: #198754 !important;
    }
    .nav-tabs-custom .nav-link.active-tab-expiring {
        color: #d39e00 !important;
    }
    .nav-tabs-custom .nav-link.active-tab-expiring::after {
        background: #ffc107 !important;
    }
    .nav-tabs-custom .nav-link.active-tab-expired {
        color: #dc3545 !important;
    }
    .nav-tabs-custom .nav-link.active-tab-expired::after {
        background: #dc3545 !important;
    }
    .nav-tabs-custom .nav-link.active-tab-nocontract {
        color: #6c757d !important;
    }
    .nav-tabs-custom .nav-link.active-tab-nocontract::after {
        background: #6c757d !important;
    }
    .nav-tabs-custom .nav-link.active-tab-undelivered {
        color: #fd7e14 !important;
    }
    .nav-tabs-custom .nav-link.active-tab-undelivered::after {
        background: #fd7e14 !important;
    }

    .table-container {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e9ecef;
    }
    
    .table-container .table {
        margin-bottom: 0;
    }
    
    .table-container .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #495057;
        padding: 12px 10px;
    }
    
    .table-container .table tbody td {
        padding: 10px;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    
    .table-container .table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .badge-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .contract-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 15px;
    }
    
    .contract-info-item {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px dashed #e9ecef;
    }
    
    .contract-info-item .label {
        color: #6c757d;
        font-weight: 500;
        font-size: 0.85rem;
    }
    
    .contract-info-item .value {
        font-weight: 600;
        font-size: 0.9rem;
        text-align: left;
    }

    .btn-action {
        padding: 5px 14px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-action:hover {
        transform: scale(1.05);
    }

    .alert-custom {
        border-radius: 12px;
        padding: 20px;
        border: none;
    }

    .ts-wrapper {
        width: 100%;
    }
    
    .ts-wrapper .ts-control {
        border-radius: 8px;
        padding: 8px 12px;
        min-height: 38px;
        border-color: #dee2e6;
    }
    
    .ts-wrapper .ts-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .ts-wrapper .ts-dropdown {
        border-radius: 8px;
        border-color: #dee2e6;
    }
    
    .ts-wrapper .ts-dropdown .option.active {
        background-color: #0d6efd;
        color: white;
    }
    
    .ts-wrapper .ts-dropdown .option .badge {
        font-size: 0.7rem;
        padding: 2px 8px;
        margin-right: 4px;
    }
    
    .filter-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }
    
    .filter-section .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }
    
    .filter-section .form-select,
    .filter-section .form-check-input {
        cursor: pointer;
    }
    
    .filter-section .form-check-label {
        font-weight: 500;
        color: #495057;
    }
    
    .filter-section .btn {
        font-weight: 600;
    }
    
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .nav-tabs-custom .nav-link {
            padding: 10px 15px;
            font-size: 0.85rem;
        }
        .contract-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📋 إدارة عقود العمل</h4>
            <div>
                <a href="{{ route('contracts.manage') }}" class="btn btn-light btn-sm me-2">
                    <i class="fas fa-sync me-1"></i> تحديث
                </a>
                <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> رجوع
                </a>
            </div>
        </div>
        <div class="card-body">

            <!-- فلتر اختيار المشروع والموظف -->
            <div class="row g-3 mb-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary text-white py-2">
                            <h6 class="mb-0"><i class="fas fa-search me-2"></i> اختيار الموظف لإدارة عقده</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('contracts.manage') }}" id="contractForm">
                                <div class="row g-3">
                                    <div class="col-md-5">
                                        <label for="project_id" class="form-label fw-bold">
                                            <i class="fas fa-building me-1"></i> المشروع
                                        </label>
                                        <select name="project_id" id="project_id" class="form-select" required>
                                            <option value="all">-- اختر المشروع --</option>
                                            @foreach($projects as $project)
                                                <option value="{{ $project->id }}" 
                                                    {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                                    {{ $project->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="employee_id" class="form-label fw-bold">
                                            <i class="fas fa-user me-1"></i> الموظف النشط
                                        </label>
                                        <select name="employee_id" id="employee_id" class="form-select" autocomplete="off">
                                            <option value="">-- اختر الموظف --</option>
                                            @if($selectedProjectId !== 'all' && $employees->count() > 0)
                                                @foreach($employees as $emp)
                                                    <option value="{{ $emp->id }}" 
                                                        data-has-contract="{{ $emp->has_contract ? '1' : '0' }}"
                                                        data-contract-end="{{ $emp->contract_end_date ?? '' }}"
                                                        {{ $selectedEmployee && $selectedEmployee->id == $emp->id ? 'selected' : '' }}>
                                                        {{ $emp->name }} 
                                                        @if($emp->has_contract && $emp->contract_end_date)
                                                            @php
                                                                $endDate = \Carbon\Carbon::parse($emp->contract_end_date);
                                                            @endphp
                                                            @if($endDate->isPast())
                                                                (⚠️ منتهي)
                                                            @elseif($endDate->diffInDays(now(), true) <= 30)
                                                                (⏳ ينتهي قريباً)
                                                            @else
                                                                (✅ ساري)
                                                            @endif
                                                        @else
                                                            (بدون عقد)
                                                        @endif
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                       
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search me-1"></i> عرض
                                        </button>
                                    
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-info text-white py-2">
                            <h6 class="mb-0"><i class="fas fa-file-contract me-2"></i> معلومات العقد الحالي</h6>
                        </div>
                        <div class="card-body">
                            @if($selectedEmployee)
                                @php
                                    $activeContract = null;
                                    if($selectedEmployee->has_contract) {
                                        $activeContract = \App\Models\EmployeeContract::where('employee_id', $selectedEmployee->id)
                                            ->where('is_active', true)
                                            ->first();
                                    }
                                @endphp
                                <div class="contract-info-grid">
                                    <div class="contract-info-item">
                                        <span class="label">الاسم</span>
                                        <span class="value">{{ $selectedEmployee->name }}</span>
                                    </div>
                                    <div class="contract-info-item">
                                        <span class="label">المسمى</span>
                                        <span class="value">{{ $selectedEmployee->job_title ?? '-' }}</span>
                                    </div>
                                    <div class="contract-info-item">
                                        <span class="label">حالة العقد</span>
                                        <span class="value">
                                            @if($selectedEmployee->has_contract && $selectedEmployee->contract_end_date)
                                                @php
                                                    $endDate = \Carbon\Carbon::parse($selectedEmployee->contract_end_date);
                                                @endphp
                                                @if($endDate->isPast())
                                                    <span class="badge bg-danger">❌ منتهي</span>
                                                @elseif($endDate->diffInDays(now(), true) <= 30)
                                                    <span class="badge bg-warning text-dark">⚠️ ينتهي قريباً</span>
                                                @else
                                                    <span class="badge bg-success">✅ ساري</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">📄 بدون عقد</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="contract-info-item">
                                        <span class="label">البداية</span>
                                        <span class="value">{{ $selectedEmployee->contract_start_date ? \Carbon\Carbon::parse($selectedEmployee->contract_start_date)->format('d/m/Y') : '-' }}</span>
                                    </div>
                                    <div class="contract-info-item">
                                        <span class="label">النهاية</span>
                                        <span class="value">{{ $selectedEmployee->contract_end_date ? \Carbon\Carbon::parse($selectedEmployee->contract_end_date)->format('d/m/Y') : '-' }}</span>
                                    </div>
                                    <div class="contract-info-item">
                                        <span class="label">المتبقي</span>
                                        <span class="value">
                                            @if($selectedEmployee->contract_end_date)
                                                @php
                                                    $endDate = \Carbon\Carbon::parse($selectedEmployee->contract_end_date);
                                                @endphp
                                                @if($endDate->isPast())
                                                    <span class="text-danger">انتهى منذ {{ $endDate->diffInDays(now(), true) }} يوم</span>
                                                @else
                                                    <span class="text-success">{{ $endDate->diffInDays(now(), true) }} يوم</span>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="contract-info-item">
                                        <span class="label">عدد العقود</span>
                                        <span class="value">
                                            @php
                                                $contractsCount = \App\Models\EmployeeContract::where('employee_id', $selectedEmployee->id)->count();
                                            @endphp
                                            @if($contractsCount > 0)
                                                {{ $contractsCount }}
                                                @if($contractsCount > 1)
                                                    <button class="btn btn-link text-primary p-0 ms-1" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#contractsListModal"
                                                            style="font-size: 0.75rem; text-decoration: none;"
                                                            title="عرض جميع العقود">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </span>
                                    </div>
                                    @if($selectedEmployee->has_contract && $activeContract)
                                        @if($activeContract->reference_number)
                                        <div class="contract-info-item">
                                            <span class="label">رقم الإشاري</span>
                                            <span class="value">
                                                <span class="badge bg-primary">{{ $activeContract->reference_number }}</span>
                                                <!-- ✅ زر تعديل رقم الإشاري -->
                                                <button type="button" class="btn btn-warning btn-sm ms-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editReferenceModal"
                                                        data-contract-id="{{ $activeContract->id }}"
                                                        data-reference="{{ $activeContract->reference_number }}"
                                                        data-employee-name="{{ $selectedEmployee->name }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </span>
                                        </div>
                                        @endif
                                        <div class="contract-info-item">
                                            <span class="label">حالة التسليم</span>
                                            <span class="value">
                                                @if($activeContract->delivered)
                                                    <span class="badge bg-success">✅ تم التسليم</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">⏳ لم يتم التسليم</span>
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                        @can('إضافة و تعديل العقود')
                                <div class="mt-3 text-center">
                                    @if($selectedEmployee && $selectedEmployee->has_contract && $selectedEmployee->contract_end_date)
                                        <a href="{{ route('contracts.print', $selectedEmployee->id) }}" 
                                           target="_blank" 
                                           class="btn btn-info btn-sm">
                                            <i class="fas fa-file-pdf me-1"></i> عرض عقد العمل
                                        </a>
                                    @endif
                                    
                                    @if($selectedEmployee && $selectedEmployee->has_contract && $selectedEmployee->contract_end_date)
                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#removeContractModal">
                                            <i class="fas fa-trash me-1"></i> إلغاء العقد
                                        </button>
                                    @endif
                                    
                                    @if($selectedEmployee->has_contract && $selectedEmployee->contract_end_date && \Carbon\Carbon::parse($selectedEmployee->contract_end_date)->isPast())
                                        <button type="button" class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#renewContractModal">
                                            <i class="fas fa-sync me-1"></i> تجديد العقد
                                        </button>
                                    @endif
                                    
                                    @if(!$selectedEmployee->has_contract || !$selectedEmployee->contract_end_date)
                                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addContractModal">
                                            <i class="fas fa-plus me-1"></i> إضافة عقد
                                        </button>
                                    @endif
                                    
                                    @if($selectedEmployee->has_contract && $selectedEmployee->contract_end_date && $activeContract && !$activeContract->delivered)
                                        <button type="button" class="btn btn-success btn-sm open-deliver-modal"
                                                data-employee-id="{{ $selectedEmployee->id }}"
                                                data-employee-name="{{ $selectedEmployee->name }}"
                                                data-start-date="{{ \Carbon\Carbon::parse($selectedEmployee->contract_start_date)->format('d/m/Y') }}"
                                                data-end-date="{{ \Carbon\Carbon::parse($selectedEmployee->contract_end_date)->format('d/m/Y') }}">
                                            <i class="fas fa-handshake me-1"></i> تسليم العقد
                                        </button>
                                    @endif
                                </div>
                                  @endcan
                            @else
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-user-circle fa-3x mb-2 d-block opacity-50"></i>
                                    <span>يرجى اختيار مشروع ثم موظف</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== قسم الفلاتر ===== -->
            <div class="filter-section">
                <div class="row align-items-end g-3">
                    <div class="col-md-2">
                        <label for="currency_filter" class="form-label">
                            <i class="fas fa-money-bill-wave me-1"></i> العملة
                        </label>
                        <select name="currency_filter" id="currency_filter" class="form-select">
                            <option value="all">-- جميع العملات --</option>
                            <option value="USD" {{ request('currency_filter') == 'USD' ? 'selected' : '' }}>🇺🇸 دولار (USD)</option>
                            <option value="LYD" {{ request('currency_filter') == 'LYD' ? 'selected' : '' }}>🇱🇾 دينار ليبي (LYD)</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="department_filter" class="form-label">
                            <i class="fas fa-building me-1"></i> فلتر القسم
                        </label>
                        <select name="department_filter" id="department_filter" class="form-select">
                            <option value="all">-- جميع الأقسام --</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" 
                                    {{ request('department_filter') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label d-block">&nbsp;</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="hide_operational_force" 
                                   {{ request('hide_operational_force', '0') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="hide_operational_force">
                                <i class="fas fa-users-slash me-1"></i> إخفاء القوى التشغيلية
                            </label>
                        </div>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label d-block">&nbsp;</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="auto_apply_filter" 
                                   {{ request('auto_apply', '0') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="auto_apply_filter">
                                <i class="fas fa-sync-alt me-1"></i> تطبيق تلقائي
                            </label>
                        </div>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="button" id="applyFiltersBtn" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> تطبيق الفلاتر
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- الإحصائيات -->
            <div class="stats-grid">
                <div class="stats-card total">
                    <span class="stats-icon">👥</span>
                    <div class="stats-number">{{ $stats['total_employees'] ?? 0 }}</div>
                    <div class="stats-label">إجمالي الموظفين</div>
                </div>
                <div class="stats-card valid">
                    <span class="stats-icon">✅</span>
                    <div class="stats-number">{{ $stats['valid'] ?? 0 }}</div>
                    <div class="stats-label">سارية</div>
                </div>
                <div class="stats-card expiring">
                    <span class="stats-icon">⚠️</span>
                    <div class="stats-number">{{ $stats['expiring_soon'] ?? 0 }}</div>
                    <div class="stats-label">على وشك الانتهاء</div>
                </div>
                <div class="stats-card expired">
                    <span class="stats-icon">❌</span>
                    <div class="stats-number">{{ $stats['expired'] ?? 0 }}</div>
                    <div class="stats-label">منتهية</div>
                </div>
                <div class="stats-card no-contract">
                    <span class="stats-icon">📄</span>
                    <div class="stats-number">{{ $stats['no_contract'] ?? 0 }}</div>
                    <div class="stats-label">بدون عقد</div>
                </div>
                <div class="stats-card with-contract">
                    <span class="stats-icon">📋</span>
                    <div class="stats-number">{{ $stats['with_contracts'] ?? 0 }}</div>
                    <div class="stats-label">لديهم عقود</div>
                </div>
                <div class="stats-card undelivered">
                    <span class="stats-icon">📑</span>
                    <div class="stats-number">{{ $stats['undelivered'] ?? 0 }}</div>
                    <div class="stats-label">لم يتم تسليمها</div>
                </div>
            </div>

            <!-- التبويبات -->
            <ul class="nav nav-tabs-custom" id="contractTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $activeTab == 'active' ? 'active active-tab-valid' : '' }}" 
                       id="active-tab" data-bs-toggle="tab" href="#active" role="tab">
                        <span class="tab-badge bg-success text-white">{{ $validContracts->count() }}</span>
                        ✅ السارية
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $activeTab == 'expiring' ? 'active active-tab-expiring' : '' }}" 
                       id="expiring-tab" data-bs-toggle="tab" href="#expiring" role="tab">
                        <span class="tab-badge bg-warning text-dark">{{ $expiringSoonContracts->count() }}</span>
                        ⚠️ على وشك الانتهاء
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $activeTab == 'expired' ? 'active active-tab-expired' : '' }}" 
                       id="expired-tab" data-bs-toggle="tab" href="#expired" role="tab">
                        <span class="tab-badge bg-danger text-white">{{ $expiredContracts->count() }}</span>
                        ❌ المنتهية
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $activeTab == 'no_contract' ? 'active active-tab-nocontract' : '' }}" 
                       id="nocontract-tab" data-bs-toggle="tab" href="#nocontract" role="tab">
                        <span class="tab-badge bg-secondary text-white">{{ $noContracts->count() }}</span>
                        📄 بدون عقد
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $activeTab == 'undelivered' ? 'active active-tab-undelivered' : '' }}" 
                       id="undelivered-tab" data-bs-toggle="tab" href="#undelivered" role="tab">
                        <span class="tab-badge bg-warning text-dark">{{ $undeliveredContracts->count() }}</span>
                        📑 لم يتم تسليمها
                    </a>
                </li>
            </ul>

            <!-- محتوى التبويبات -->
            <div class="tab-content" id="contractTabsContent">
                
                <!-- تبويب العقود السارية -->
                <div class="tab-pane fade {{ $activeTab == 'active' ? 'show active' : '' }}" id="active" role="tabpanel">
                    @if($validContracts->count() > 0)
                        <div class="table-container">
                            <table class="table table-hover DataTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الاسم</th>
                                        <th class="text-center">المشروع</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">تاريخ البداية</th>
                                        <th class="text-center">تاريخ النهاية</th>
                                        <th class="text-center">متبقي</th>
                                        <th class="text-center">التسليم</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($validContracts as $employee)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none fw-semibold">
                                                {{ $employee->name }}
                                            </a>
                                        </td>
                                        <td>{{ $employee->project->name ?? '-' }}</td>
                                        <td>{{ $employee->department->name ?? '-' }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">
                                            <span class="badge-status bg-success text-white">
                                                {{ $employee->days_until_expiry }} يوم
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($employee->active_contract && $employee->active_contract->delivered)
                                                <span class="badge bg-success">✅ تم</span>
                                            @elseif($employee->active_contract)
                                                <span class="badge bg-warning text-dark">⏳ لم يتم</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $employee->currency == 'دينار' || $employee->currency == 'دينار ليبي' ? 'bg-warning text-dark' : 'bg-info' }}">
                                                {{ $employee->currency ?? 'دولار' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @can('إضافة و تعديل العقود')
                                                    <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id, 'tab' => 'active']) }}" 
                                                       class="btn btn-primary btn-action">
                                                        <i class="fas fa-eye"></i> عرض
                                                    </a>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info alert-custom text-center">
                            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                            <span>لا توجد عقود سارية</span>
                        </div>
                    @endif
                </div>

                <!-- تبويب العقود على وشك الانتهاء -->
                <div class="tab-pane fade {{ $activeTab == 'expiring' ? 'show active' : '' }}" id="expiring" role="tabpanel">
                    @if($expiringSoonContracts->count() > 0)
                        <div class="table-container">
                            <table class="table table-hover DataTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الاسم</th>
                                        <th class="text-center">المشروع</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">تاريخ البداية</th>
                                        <th class="text-center">تاريخ النهاية</th>
                                        <th class="text-center">ينتهي خلال</th>
                                        <th class="text-center">التسليم</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expiringSoonContracts as $employee)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none fw-semibold">
                                                {{ $employee->name }}
                                            </a>
                                        </td>
                                        <td>{{ $employee->project->name ?? '-' }}</td>
                                        <td>{{ $employee->department->name ?? '-' }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">
                                            <span class="badge-status bg-warning text-dark">
                                                {{ $employee->days_until_expiry }} يوم
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($employee->active_contract && $employee->active_contract->delivered)
                                                <span class="badge bg-success">✅ تم</span>
                                            @elseif($employee->active_contract)
                                                <span class="badge bg-warning text-dark">⏳ لم يتم</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $employee->currency == 'دينار' || $employee->currency == 'دينار ليبي' ? 'bg-warning text-dark' : 'bg-info' }}">
                                                {{ $employee->currency ?? 'دولار' }}
                                            </span>
                                        </td>
                                        
                                        <td class="text-center">
                                                  @can('إضافة و تعديل العقود')
                                            <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id, 'tab' => 'expiring']) }}" 
                                               class="btn btn-warning btn-action">
                                                <i class="fas fa-edit"></i> إدارة
                                            </a>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info alert-custom text-center">
                            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                            <span>لا توجد عقود على وشك الانتهاء</span>
                        </div>
                    @endif
                </div>

                <!-- تبويب العقود المنتهية -->
                <div class="tab-pane fade {{ $activeTab == 'expired' ? 'show active' : '' }}" id="expired" role="tabpanel">
                    @if($expiredContracts->count() > 0)
                        <div class="table-container">
                            <table class="table table-hover DataTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الاسم</th>
                                        <th class="text-center">المشروع</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">تاريخ البداية</th>
                                        <th class="text-center">تاريخ النهاية</th>
                                        <th class="text-center">منتهي منذ</th>
                                        <th class="text-center">التسليم</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expiredContracts as $employee)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none fw-semibold">
                                                {{ $employee->name }}
                                            </a>
                                        </td>
                                        <td>{{ $employee->project->name ?? '-' }}</td>
                                        <td>{{ $employee->department->name ?? '-' }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">
                                            <span class="badge-status bg-danger text-white">
                                                {{ $employee->days_since_expiry }} يوم
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($employee->active_contract && $employee->active_contract->delivered)
                                                <span class="badge bg-success">✅ تم</span>
                                            @elseif($employee->active_contract)
                                                <span class="badge bg-warning text-dark">⏳ لم يتم</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $employee->currency == 'دينار' || $employee->currency == 'دينار ليبي' ? 'bg-warning text-dark' : 'bg-info' }}">
                                                {{ $employee->currency ?? 'دولار' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                                  @can('إضافة و تعديل العقود')
                                            <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id, 'tab' => 'expired']) }}" 
                                               class="btn btn-warning btn-action">
                                                <i class="fas fa-sync"></i> تجديد
                                            </a>  
                                              @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info alert-custom text-center">
                            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                            <span>لا توجد عقود منتهية</span>
                        </div>
                    @endif
                </div>

                <!-- تبويب بدون عقد -->
                <div class="tab-pane fade {{ $activeTab == 'no_contract' ? 'show active' : '' }}" id="nocontract" role="tabpanel">
                    @if($noContracts->count() > 0)
                        <div class="table-container">
                            <table class="table table-hover DataTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الاسم</th>
                                        <th class="text-center">المشروع</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">المسمى الوظيفي</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($noContracts as $employee)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none fw-semibold">
                                                {{ $employee->name }}
                                            </a>
                                        </td>
                                        <td>{{ $employee->project->name ?? '-' }}</td>
                                        <td>{{ $employee->department->name ?? '-' }}</td>
                                        <td>{{ $employee->job_title ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $employee->currency == 'دينار' || $employee->currency == 'دينار ليبي' ? 'bg-warning text-dark' : 'bg-info' }}">
                                                {{ $employee->currency ?? 'دولار' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                                  @can('إضافة و تعديل العقود')
                                            <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id, 'tab' => 'no_contract']) }}" 
                                               class="btn btn-success btn-action">
                                                <i class="fas fa-plus"></i> إضافة عقد
                                            </a>
                                          @endcan
                                        </td>
                                        
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-success alert-custom text-center">
                            <i class="fas fa-check-circle fa-2x mb-2 d-block text-success"></i>
                            <span>جميع الموظفين لديهم عقود 🎉</span>
                        </div>
                    @endif
                </div>

                <!-- تبويب العقود غير المسلمة -->
                <div class="tab-pane fade {{ $activeTab == 'undelivered' ? 'show active' : '' }}" id="undelivered" role="tabpanel">
                    @if($undeliveredContracts->count() > 0)
                        <div class="table-container">
                            <table class="table table-hover DataTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الاسم</th>
                                        <th class="text-center">المشروع</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">تاريخ البداية</th>
                                        <th class="text-center">تاريخ النهاية</th>
                                        <th class="text-center">الحالة</th>
                                        <th class="text-center">العملة</th>
                                        <th class="text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($undeliveredContracts as $employee)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none fw-semibold">
                                                {{ $employee->name }}
                                            </a>
                                        </td>
                                        <td>{{ $employee->project->name ?? '-' }}</td>
                                        <td>{{ $employee->department->name ?? '-' }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</td>
                                        <td class="text-center">
                                            @php
                                                $endDate = \Carbon\Carbon::parse($employee->contract_end_date);
                                            @endphp
                                            @if($endDate->isPast())
                                                <span class="badge bg-danger">❌ منتهي</span>
                                            @elseif($endDate->diffInDays(now(), true) <= 30)
                                                <span class="badge bg-warning text-dark">⚠️ ينتهي قريباً</span>
                                            @else
                                                <span class="badge bg-success">✅ ساري</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $employee->currency == 'دينار' || $employee->currency == 'دينار ليبي' ? 'bg-warning text-dark' : 'bg-info' }}">
                                                {{ $employee->currency ?? 'دولار' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                                  @can('إضافة و تعديل العقود')
                                            <button type="button" class="btn btn-success btn-action open-deliver-modal"
                                                    data-employee-id="{{ $employee->id }}"
                                                    data-employee-name="{{ $employee->name }}"
                                                    data-start-date="{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}"
                                                    data-end-date="{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}">
                                                <i class="fas fa-handshake me-1"></i> تسليم
                                            </button>
                                            <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id, 'tab' => 'undelivered']) }}" 
                                               class="btn btn-primary btn-action">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                              @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-success alert-custom text-center">
                            <i class="fas fa-check-circle fa-2x mb-2 d-block text-success"></i>
                            <span>جميع العقود تم تسليمها 🎉</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== Modal: عرض جميع عقود الموظف ===== -->
@if(isset($selectedEmployee) && $selectedEmployee)
<div class="modal fade" id="contractsListModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-contract me-2"></i>
                    عقود {{ $selectedEmployee->name }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @php
                    $allContracts = \App\Models\EmployeeContract::where('employee_id', $selectedEmployee->id)
                        ->orderBy('start_date', 'desc')
                        ->get();
                @endphp

                @if($allContracts->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">تاريخ البداية</th>
                                    <th class="text-center">تاريخ النهاية</th>
                                    <th class="text-center">المدة (أيام)</th>
                                    <th class="text-center">رقم الإشاري</th>
                                    <th class="text-center">تم التسليم</th>
                                    <th class="text-center">الحالة</th>
                                    <th class="text-center">ملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allContracts as $contract)
                                    @php
                                        $start = \Carbon\Carbon::parse($contract->start_date);
                                        $end = \Carbon\Carbon::parse($contract->end_date);
                                        $duration = $start->diffInDays($end, true) + 1;
                                        $isActive = $contract->is_active && $end->isFuture();
                                        $isExpired = !$contract->is_active || $end->isPast();
                                        $isCurrent = $contract->is_active && $selectedEmployee->has_contract && 
                                                     $selectedEmployee->contract_start_date == $contract->start_date && 
                                                     $selectedEmployee->contract_end_date == $contract->end_date;
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $start->format('d/m/Y') }}</td>
                                        <td class="text-center">{{ $end->format('d/m/Y') }}</td>
                                        <td class="text-center">{{ number_format($duration) }}</td>
                                        <td class="text-center">
                                            @if($contract->reference_number)
                                                <span class="badge bg-primary">{{ $contract->reference_number }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($contract->delivered)
                                                <span class="badge bg-success">✅ تم</span>
                                            @else
                                                <span class="badge bg-warning text-dark">⏳ لم يتم</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($isCurrent)
                                                <span class="badge bg-success">✅ نشط (حالي)</span>
                                            @elseif($isActive)
                                                <span class="badge bg-success">✅ ساري</span>
                                            @elseif($isExpired)
                                                <span class="badge bg-danger">❌ منتهي</span>
                                            @else
                                                <span class="badge bg-secondary">غير نشط</span>
                                            @endif
                                        </td>
                                        <td>{{ $contract->notes ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-active">
                                    <th colspan="8" class="text-center text-muted" style="font-weight: normal;">
                                        <i class="fas fa-info-circle me-2"></i>
                                        إجمالي {{ $allContracts->count() }} عقود
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد عقود مسجلة لهذا الموظف
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <a href="{{ route('contracts.manage', ['project_id' => $selectedEmployee->project_id, 'employee_id' => $selectedEmployee->id]) }}" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> إدارة العقود
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@endif
      @can('إضافة و تعديل العقود')
<!-- ===== Modal: إضافة عقد جديد ===== -->
@if(isset($selectedEmployee) && $selectedEmployee)
<div class="modal fade" id="addContractModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-2xl rounded-4 overflow-hidden">
            <form method="POST" action="{{ route('contracts.add') }}">
                @csrf
                <!-- ===== HEADER ===== -->
                <div class="modal-header bg-gradient-success text-white border-0 py-4 px-5">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-3">
                            <i class="fas fa-file-contract fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">عقد جديد</h5>
                            <span class="small opacity-75">إضافة عقد للموظف</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white opacity-75" data-bs-dismiss="modal"></button>
                </div>

                <!-- ===== BODY ===== -->
                <div class="modal-body px-5 py-4 bg-white">
                    <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id }}">

                    <!-- بطاقة الموظف -->
                    <div class="card bg-soft-primary border-0 rounded-4 p-4 mb-4 shadow-sm">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle bg-primary text-white">
                                        <i class="fas fa-user fa-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small fw-semibold">الموظف</div>
                                        <div class="fw-bold fs-5">{{ $selectedEmployee->name }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle bg-info text-white">
                                        <i class="fas fa-calendar-alt fa-lg"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small fw-semibold">تاريخ التعيين</div>
                                        <div class="fw-bold fs-5">{{ $selectedEmployee->hire_date }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الحقول -->
                    <div class="row g-4">
                        <!-- تاريخ البداية -->
                        <div class="col-md-6">
                            <div class="form-floating mb-2">
                                <input type="date" name="contract_start_date" id="contract_start_date"
                                       class="form-control form-control-lg rounded-4 border-2"
                                       required
                                       max="{{ now()->toDateString() }}"
                                       value="{{ old('contract_start_date', now()->toDateString()) }}">
                                <label for="contract_start_date" class="fw-semibold">
                                    <i class="fas fa-play text-success me-1"></i> تاريخ البداية <span class="text-danger">*</span>
                                </label>
                            </div>
                            <div class="form-text ms-1">
                                <i class="fas fa-info-circle text-muted"></i> يمكنك إدخال تاريخ ماضي
                            </div>
                        </div>

                        <!-- المدة -->
                        <div class="col-md-6">
                            <div class="form-floating mb-2">
                                <input type="number" name="duration_years" id="duration_years"
                                       class="form-control form-control-lg rounded-4 border-2"
                                       min="1" max="10" value="1">
                                <label for="duration_years" class="fw-semibold">
                                    <i class="fas fa-hourglass-half text-success me-1"></i> المدة (سنوات)
                                </label>
                            </div>
                            <div class="form-text ms-1">
                                <i class="fas fa-arrow-right text-muted"></i> تحسب النهاية تلقائياً
                            </div>
                        </div>

                        <!-- تاريخ النهاية -->
                        <div class="col-md-6">
                            <div class="form-floating mb-2">
                                <input type="date" name="contract_end_date" id="contract_end_date"
                                       class="form-control form-control-lg rounded-4 border-2">
                                <label for="contract_end_date" class="fw-semibold">
                                    <i class="fas fa-stop text-warning me-1"></i> تاريخ النهاية
                                </label>
                            </div>
                            <div class="form-text ms-1">
                                <i class="fas fa-pencil-alt text-muted"></i> اختياري - بدل المدة
                            </div>
                        </div>

                        <!-- رقم الإشاري -->
                        <div class="col-md-6">
                            <div class="form-floating mb-2">
                                <input type="text" name="reference_number" id="reference_number"
                                       class="form-control form-control-lg rounded-4 border-2"
                                       placeholder="REF-2026-001">
                                <label for="reference_number" class="fw-semibold">
                                    <i class="fas fa-hashtag text-secondary me-1"></i> رقم الإشاري
                                </label>
                            </div>
                            <div class="form-text ms-1">
                                <i class="fas fa-tag text-muted"></i> رقم مرجعي للعقد
                            </div>
                        </div>
                    </div>

                    <!-- ملخص سريع -->
                    <div class="alert alert-success bg-opacity-10 border-0 rounded-4 mt-4 p-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-lightbulb text-success"></i>
                            <span class="small">سيتم إنشاء العقد تلقائياً. يمكنك تعديل التواريخ لاحقاً.</span>
                        </div>
                    </div>
                </div>

                <!-- ===== FOOTER ===== -->
                <div class="modal-footer border-0 bg-gray-50 px-5 py-4 gap-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-5 fw-semibold" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i> إلغاء
                    </button>
                    <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fas fa-check me-2"></i> إضافة العقد
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
  @endcan
<!-- ===== CSS ===== -->
<style>
    .bg-gradient-success {
        background: linear-gradient(135deg, #0d6e2b 0%, #1da83a 100%);
    }
    .bg-soft-primary {
        background: #eef4fe;
    }
    .bg-gray-50 {
        background: #f9fafb;
    }
    .avatar-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .shadow-2xl {
        box-shadow: 0 25px 60px -12px rgba(0, 0, 0, 0.25);
    }
    .form-control-lg {
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }
    .form-floating label {
        padding-right: 1rem;
        color: #475569;
    }
    .form-floating .form-control:focus + label {
        color: #0d6e2b;
    }
    .form-floating .form-control {
        background: #fafcfe;
        border-color: #dce3ec;
    }
    .form-floating .form-control:focus {
        border-color: #1da83a;
        box-shadow: 0 0 0 4px rgba(29, 168, 58, 0.12);
        background: white;
    }
    .rounded-4 {
        border-radius: 16px;
    }
    .form-text {
        font-size: 0.8rem;
        color: #64748b !important;
        margin-top: 0.15rem;
    }
    .btn {
        transition: all 0.25s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }
    .btn-outline-secondary {
        border-color: #d1d9e6;
    }
    .btn-outline-secondary:hover {
        background: #f1f4f9;
        border-color: #b3c2d4;
        color: #1e293b;
    }
    .alert {
        background: #ecfdf5;
    }
</style>

<!-- ===== Modal: تجديد العقد ===== -->
@if(isset($selectedEmployee) && $selectedEmployee->has_contract && $selectedEmployee->contract_end_date && \Carbon\Carbon::parse($selectedEmployee->contract_end_date)->isPast())
<div class="modal fade" id="renewContractModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('contracts.renew', $selectedEmployee->id) }}">
                @csrf
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">🔄 تجديد العقد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">الموظف</label>
                        <p class="form-control-static">{{ $selectedEmployee->name }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">تاريخ النهاية القديم</label>
                        <p class="form-control-static text-danger">
                            {{ \Carbon\Carbon::parse($selectedEmployee->contract_end_date)->format('d/m/Y') }}
                            (منتهي منذ {{ \Carbon\Carbon::parse($selectedEmployee->contract_end_date)->diffInDays(now(), true) }} يوم)
                        </p>
                    </div>
                    
                    @php
                        $oldEndDate = \Carbon\Carbon::parse($selectedEmployee->contract_end_date);
                        $defaultStartDate = $oldEndDate->copy()->addDay()->toDateString();
                    @endphp
                    
                    <div class="mb-3">
                        <label for="new_start_date" class="form-label fw-bold">
                            تاريخ بداية العقد الجديد <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="new_start_date" id="new_start_date" 
                               class="form-control" 
                               min="{{ $defaultStartDate }}"
                               value="{{ old('new_start_date', $defaultStartDate) }}"
                               required>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            التاريخ التالي لانتهاء العقد القديم: <strong>{{ \Carbon\Carbon::parse($defaultStartDate)->format('d/m/Y') }}</strong>
                            <br>يمكنك تعديله ولكن يجب أن يكون بعد تاريخ انتهاء العقد القديم.
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="renew_years" class="form-label fw-bold">
                            مدة التجديد (بالسنوات) <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="renew_years" id="renew_years" 
                               class="form-control" min="1" max="10" value="1" required>
                        <small class="text-muted">سيتم حساب تاريخ النهاية تلقائياً</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_end_date" class="form-label fw-bold">تاريخ النهاية الجديد (اختياري)</label>
                        <input type="date" name="new_end_date" id="new_end_date" 
                               class="form-control" 
                               min="{{ $defaultStartDate }}">
                        <small class="text-muted">يمكنك تحديد تاريخ النهاية يدوياً بدلاً من المدة</small>
                    </div>
                    
                    <div class="alert alert-info" id="renewDatePreview">
                        <strong>📅 تاريخ النهاية المتوقع:</strong>
                        <span id="renewEndDatePreview">-</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-warning">🔄 تجديد العقد</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- ===== Modal: إلغاء العقد ===== -->
@if(isset($selectedEmployee) && $selectedEmployee->has_contract && $selectedEmployee->contract_end_date)
<div class="modal fade" id="removeContractModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('contracts.remove', $selectedEmployee->id) }}">
                @csrf
                @method('DELETE')
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">🗑️ إلغاء العقد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>تحذير!</strong> أنت على وشك إلغاء عقد الموظف <strong>{{ $selectedEmployee->name }}</strong>.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">تفاصيل العقد الحالي</label>
                        <div class="border rounded p-2 bg-light">
                            <div class="row">
                                <div class="col-6"><strong>تاريخ البداية:</strong></div>
                                <div class="col-6">{{ \Carbon\Carbon::parse($selectedEmployee->contract_start_date)->format('d/m/Y') }}</div>
                            </div>
                            <div class="row">
                                <div class="col-6"><strong>تاريخ النهاية:</strong></div>
                                <div class="col-6">{{ \Carbon\Carbon::parse($selectedEmployee->contract_end_date)->format('d/m/Y') }}</div>
                            </div>
                            @if($activeContract)
                            <div class="row">
                                <div class="col-6"><strong>رقم الإشاري:</strong></div>
                                <div class="col-6">{{ $activeContract->reference_number ?? '-' }}</div>
                            </div>
                            <div class="row">
                                <div class="col-6"><strong>تم التسليم:</strong></div>
                                <div class="col-6">
                                    @if($activeContract->delivered)
                                        <span class="badge bg-success">✅ نعم</span>
                                    @else
                                        <span class="badge bg-warning text-dark">⏳ لا</span>
                                    @endif
                                </div>
                            </div>
                            @endif
                            <div class="row">
                                <div class="col-6"><strong>الحالة:</strong></div>
                                <div class="col-6">
                                    @php
                                        $endDate = \Carbon\Carbon::parse($selectedEmployee->contract_end_date);
                                    @endphp
                                    @if($endDate->isPast())
                                        <span class="badge bg-danger">منتهي</span>
                                    @elseif($endDate->diffInDays(now(), true) <= 30)
                                        <span class="badge bg-warning text-dark">ينتهي قريباً</span>
                                    @else
                                        <span class="badge bg-success">ساري</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> سيتم إلغاء العقد الحالي وسيتم نقل الموظف إلى قائمة "بدون عقد". 
                        يمكنك إضافة عقد جديد له لاحقاً.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger">🗑️ تأكيد الإلغاء</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- ===== Modal: تسليم العقد (موجود دائماً) ===== -->
<div class="modal fade" id="deliverContractModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('contracts.deliver', 0) }}">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">📑 تسليم عقد العمل</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>تأكيد تسليم العقد</strong> للموظف <strong id="deliverEmployeeName">...</strong>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">تفاصيل العقد</label>
                        <div class="border rounded p-2 bg-light">
                            <div class="row">
                                <div class="col-6"><strong>تاريخ البداية:</strong></div>
                                <div class="col-6" id="deliverStartDate">-</div>
                            </div>
                            <div class="row">
                                <div class="col-6"><strong>تاريخ النهاية:</strong></div>
                                <div class="col-6" id="deliverEndDate">-</div>
                            </div>
                            <div class="row">
                                <div class="col-6"><strong>الحالة:</strong></div>
                                <div class="col-6" id="deliverStatus">-</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reference_number_deliver" class="form-label fw-bold">
                            رقم الإشاري <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="reference_number" id="reference_number_deliver" 
                               class="form-control" required>
                        <small class="text-muted">قم بإدخال رقم الإشاري الموجود بمنظومة الأرشيف</small>
                    </div>
                    
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>تأكيد:</strong> بعد تسليم العقد سيتم تحديث حالة العقد إلى "تم التسليم" ولن يظهر في قائمة العقود غير المسلمة.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-handshake me-1"></i> تأكيد التسليم
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Modal: تعديل رقم الإشاري ===== -->
<div class="modal fade" id="editReferenceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="" id="editReferenceForm">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fas fa-pen me-2"></i> تعديل رقم الإشاري
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        تعديل رقم الإشاري للعقد الخاص بالموظف: 
                        <strong id="editEmployeeName">...</strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_reference_number" class="form-label fw-bold">
                            رقم الإشاري الجديد <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="reference_number" id="edit_reference_number" 
                               class="form-control" required 
                               placeholder="أدخل رقم الإشاري الجديد">
                        <small class="text-muted">قم بإدخال رقم الإشاري الجديد</small>
                    </div>
                    
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>تأكيد:</strong> سيتم تحديث رقم الإشاري للعقد الحالي.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i> تحديث الرقم
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===== تفعيل Tom Select =====
    var employeeSelect = document.getElementById('employee_id');
    
    if (employeeSelect) {
        var options = [];
        for (var i = 0; i < employeeSelect.options.length; i++) {
            var opt = employeeSelect.options[i];
            options.push({
                value: opt.value,
                text: opt.text,
                hasContract: opt.dataset.hasContract || '0',
                contractEnd: opt.dataset.contractEnd || ''
            });
        }
        
        new TomSelect(employeeSelect, {
            plugins: ['dropdown_input', 'clear_button'],
            placeholder: '-- اختر الموظف --',
            allowEmptyOption: true,
            create: false,
            maxItems: 1,
            render: {
                option: function(data, escape) {
                    var statusHtml = '';
                    if (data.value && data.value !== '') {
                        if (data.hasContract && data.contractEnd) {
                            var endDate = new Date(data.contractEnd);
                            var now = new Date();
                            if (endDate < now) {
                                statusHtml = ' <span class="badge bg-danger">⚠️ منتهي</span>';
                            } else if ((endDate - now) / (1000 * 60 * 60 * 24) <= 30) {
                                statusHtml = ' <span class="badge bg-warning text-dark">⏳ ينتهي قريباً</span>';
                            } else {
                                statusHtml = ' <span class="badge bg-success">✅ ساري</span>';
                            }
                        } else if (data.value !== '') {
                            statusHtml = ' <span class="badge bg-secondary">📄 بدون عقد</span>';
                        }
                    }
                    var cleanText = data.text.replace(/\s*\([^)]*\)\s*$/, '');
                    return `<div class="option">${escape(cleanText)}${statusHtml}</div>`;
                },
                item: function(data, escape) {
                    var cleanText = data.text.replace(/\s*\([^)]*\)\s*$/, '');
                    return `<div class="item">${escape(cleanText)}</div>`;
                }
            },
            onInitialize: function() {
                var selectedValue = employeeSelect.value;
                if (selectedValue) {
                    this.setValue(selectedValue);
                }
            }
        });
    }

    // ===== تحديث خيارات الموظفين عند تغيير المشروع =====
    $('#project_id').on('change', function() {
        var projectId = $(this).val();
        var employeeSelect = $('#employee_id');
        
        if (projectId !== 'all' && projectId !== '') {
            employeeSelect.prop('disabled', true);
            employeeSelect.html('<option value="">⏳ جاري التحميل...</option>');
            
            $.ajax({
                url: '{{ route("contracts.get-employees") }}',
                type: 'GET',
                data: { project_id: projectId },
                dataType: 'json',
                success: function(response) {
                    employeeSelect.prop('disabled', false);
                    employeeSelect.empty();
                    employeeSelect.append('<option value="">-- اختر الموظف --</option>');
                    
                    if (response.success && response.employees && response.employees.length > 0) {
                        $.each(response.employees, function(key, employee) {
                            var contractInfo = '';
                            var hasContract = false;
                            var contractEnd = '';
                            
                            if (employee.has_contract && employee.contract_end_date) {
                                hasContract = true;
                                contractEnd = employee.contract_end_date;
                                var endDate = new Date(employee.contract_end_date);
                                var now = new Date();
                                if (endDate < now) {
                                    contractInfo = '(⚠️ منتهي)';
                                } else if ((endDate - now) / (1000 * 60 * 60 * 24) <= 30) {
                                    contractInfo = '(⏳ ينتهي قريباً)';
                                } else {
                                    contractInfo = '(✅ ساري)';
                                }
                            } else {
                                contractInfo = '(بدون عقد)';
                            }
                            
                            var option = new Option(
                                employee.name + ' ' + contractInfo, 
                                employee.id,
                                false,
                                false
                            );
                            
                            option.dataset.hasContract = hasContract ? '1' : '0';
                            option.dataset.contractEnd = contractEnd;
                            employeeSelect.append(option);
                        });
                        
                        var ts = employeeSelect[0]?.tomselect;
                        if (ts) {
                            ts.clear();
                            ts.clearOptions();
                            var newOptions = [];
                            for (var i = 0; i < employeeSelect[0].options.length; i++) {
                                var opt = employeeSelect[0].options[i];
                                newOptions.push({
                                    value: opt.value,
                                    text: opt.text,
                                    hasContract: opt.dataset.hasContract || '0',
                                    contractEnd: opt.dataset.contractEnd || ''
                                });
                            }
                            ts.addOption(newOptions);
                            ts.refreshOptions();
                        }
                    } else {
                        employeeSelect.append('<option value="">-- لا يوجد موظفين --</option>');
                        var ts = employeeSelect[0]?.tomselect;
                        if (ts) {
                            ts.clear();
                            ts.clearOptions();
                            var newOptions = [{
                                value: '',
                                text: '-- لا يوجد موظفين --',
                                hasContract: '0',
                                contractEnd: ''
                            }];
                            ts.addOption(newOptions);
                            ts.refreshOptions();
                        }
                    }
                },
                error: function(xhr) {
                    console.error('Error loading employees:', xhr);
                    employeeSelect.prop('disabled', false);
                    employeeSelect.empty();
                    employeeSelect.append('<option value="">-- خطأ في التحميل --</option>');
                    var ts = employeeSelect[0]?.tomselect;
                    if (ts) {
                        ts.clear();
                        ts.clearOptions();
                        var newOptions = [{
                            value: '',
                            text: '-- خطأ في التحميل --',
                            hasContract: '0',
                            contractEnd: ''
                        }];
                        ts.addOption(newOptions);
                        ts.refreshOptions();
                    }
                }
            });
        } else {
            employeeSelect.empty();
            employeeSelect.append('<option value="">-- اختر الموظف --</option>');
            var ts = employeeSelect[0]?.tomselect;
            if (ts) {
                ts.clear();
                ts.clearOptions();
                var newOptions = [{
                    value: '',
                    text: '-- اختر الموظف --',
                    hasContract: '0',
                    contractEnd: ''
                }];
                ts.addOption(newOptions);
                ts.refreshOptions();
            }
        }
    });

    // ===== حساب تاريخ النهاية في مودال الإضافة =====
    function calculateEndDate() {
        var years = parseInt($('#duration_years').val()) || 1;
        var startDate = $('#contract_start_date').val();
        
        if (!startDate) {
            return;
        }
        
        var date = new Date(startDate);
        date.setFullYear(date.getFullYear() + years);
        date.setDate(date.getDate() - 1);
        
        var year = date.getFullYear();
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var day = String(date.getDate()).padStart(2, '0');
        var endDate = year + '-' + month + '-' + day;
        
        if (!$('#contract_end_date').val() || !$('#contract_end_date').prop('disabled')) {
            $('#contract_end_date').val(endDate);
        }
    }

    $('#duration_years').on('change keyup', function() {
        calculateEndDate();
    });

    $('#contract_start_date').on('change', function() {
        calculateEndDate();
    });

    $('#contract_end_date').on('change', function() {
        if ($(this).val()) {
            $('#duration_years').prop('disabled', true);
        } else {
            $('#duration_years').prop('disabled', false);
            calculateEndDate();
        }
    });

    $('#addContractModal').on('shown.bs.modal', function() {
        setTimeout(function() {
            calculateEndDate();
        }, 100);
    });

    // ===== حساب تاريخ النهاية في مودال التجديد =====
    function calculateRenewEndDate() {
        var startDate = $('#new_start_date').val();
        var years = parseInt($('#renew_years').val()) || 1;
        var endDateInput = $('#new_end_date');
        
        if (endDateInput.val()) {
            var date = new Date(endDateInput.val());
            var previewDate = date.toLocaleDateString('ar-EG', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            });
            $('#renewEndDatePreview').text(previewDate + ' (تم التحديد يدوياً)');
            return;
        }
        
        if (startDate && years > 0) {
            var date = new Date(startDate);
            date.setFullYear(date.getFullYear() + years);
            date.setDate(date.getDate() - 1);
            
            var previewDate = date.toLocaleDateString('ar-EG', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            });
            $('#renewEndDatePreview').text(previewDate);
            
            if (!endDateInput.val()) {
                var year = date.getFullYear();
                var month = String(date.getMonth() + 1).padStart(2, '0');
                var day = String(date.getDate()).padStart(2, '0');
                var endDate = year + '-' + month + '-' + day;
                endDateInput.val(endDate);
            }
        } else {
            $('#renewEndDatePreview').text('الرجاء اختيار تاريخ البداية');
        }
    }

    $('#new_start_date').on('change', function() {
        var minDate = $(this).attr('min');
        var selectedDate = $(this).val();
        
        if (selectedDate && minDate && selectedDate < minDate) {
            alert('⚠️ تاريخ بداية العقد الجديد يجب أن يكون بعد تاريخ انتهاء العقد القديم');
            $(this).val(minDate);
        }
        
        if ($('#new_end_date').val()) {
            $('#new_end_date').val('');
            $('#renew_years').prop('disabled', false);
        }
        
        calculateRenewEndDate();
    });

    $('#renew_years').on('change keyup', function() {
        if ($('#new_end_date').val()) {
            $('#new_end_date').val('');
        }
        calculateRenewEndDate();
    });

    $('#new_end_date').on('change', function() {
        if ($(this).val()) {
            $('#renew_years').prop('disabled', true);
            var date = new Date($(this).val());
            var previewDate = date.toLocaleDateString('ar-EG', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            });
            $('#renewEndDatePreview').text(previewDate + ' (تم التحديد يدوياً)');
        } else {
            $('#renew_years').prop('disabled', false);
            calculateRenewEndDate();
        }
    });

    $('#renewContractModal').on('shown.bs.modal', function() {
        var defaultStart = $('#new_start_date').val();
        if (!defaultStart) {
            var minDate = $('#new_start_date').attr('min');
            if (minDate) {
                $('#new_start_date').val(minDate);
            }
        }
        setTimeout(function() {
            calculateRenewEndDate();
        }, 200);
    });

    $('#renewContractModal').on('hidden.bs.modal', function() {
        $('#new_end_date').val('');
        $('#renew_years').prop('disabled', false);
        $('#renew_years').val(1);
        $('#renewEndDatePreview').text('-');
    });

    // ===== تحديث الـ URL عند تغيير التبويب =====
    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
        var tabId = $(e.target).attr('href').substring(1);
        var url = new URL(window.location.href);
        url.searchParams.set('tab', tabId);
        window.history.replaceState({}, '', url);
    });

    // ===== إذا كان هناك مشروع محدد، نقوم بتحميل الموظفين =====
    var initialProject = '{{ $selectedProjectId }}';
    if (initialProject !== 'all' && initialProject !== '') {
        setTimeout(function() {
            $('#project_id').trigger('change');
        }, 200);
    }

    // =============================================
    // ===== الفلاتر =====
    // =============================================

    function applyFilters() {
        var currency = $('#currency_filter').val();
        var department = $('#department_filter').val();
        var hideOperationalForce = $('#hide_operational_force').is(':checked') ? '1' : '0';
        var projectId = $('#project_id').val();
        var employeeId = $('#employee_id').val();
        var currentUrl = new URL(window.location.href);
        
        if (projectId && projectId !== 'all') {
            currentUrl.searchParams.set('project_id', projectId);
        } else {
            currentUrl.searchParams.delete('project_id');
        }
        
        if (employeeId) {
            currentUrl.searchParams.set('employee_id', employeeId);
        } else {
            currentUrl.searchParams.delete('employee_id');
        }
        
        if (currency && currency !== 'all') {
            currentUrl.searchParams.set('currency_filter', currency);
        } else {
            currentUrl.searchParams.delete('currency_filter');
        }
        
        if (department && department !== 'all') {
            currentUrl.searchParams.set('department_filter', department);
        } else {
            currentUrl.searchParams.delete('department_filter');
        }
        
        if (hideOperationalForce === '1') {
            currentUrl.searchParams.set('hide_operational_force', '1');
        } else {
            currentUrl.searchParams.delete('hide_operational_force');
        }
        
        if ($('#auto_apply_filter').is(':checked')) {
            currentUrl.searchParams.set('auto_apply', '1');
        } else {
            currentUrl.searchParams.delete('auto_apply');
        }
        
        var activeTab = $('.nav-tabs-custom .nav-link.active').attr('href');
        if (activeTab) {
            var tabId = activeTab.substring(1);
            currentUrl.searchParams.set('tab', tabId);
        }
        
        window.location.href = currentUrl.toString();
    }

    $('#applyFiltersBtn').on('click', function() {
        applyFilters();
    });

    $('#currency_filter, #department_filter, #hide_operational_force').on('change', function() {
        if ($('#auto_apply_filter').is(':checked')) {
            applyFilters();
        }
    });

    $('#auto_apply_filter').on('change', function() {
        if ($(this).is(':checked')) {
            applyFilters();
        }
    });
    
    // =============================================
    // ===== الحل النهائي لمشكلة مودال تسليم العقد =====
    // =============================================
    
    var deliverModal = document.getElementById('deliverContractModal');
    
    if (deliverModal) {
        var oldModal = bootstrap.Modal.getInstance(deliverModal);
        if (oldModal) {
            oldModal.dispose();
        }
    }

    $(document).on('click', '.open-deliver-modal', function(e) {
        e.preventDefault();
        
        var employeeId = $(this).data('employee-id');
        var employeeName = $(this).data('employee-name');
        var startDate = $(this).data('start-date');
        var endDate = $(this).data('end-date');
        
        var modalElement = document.getElementById('deliverContractModal');
        
        if (!modalElement) {
            console.error('Modal element #deliverContractModal not found');
            alert('حدث خطأ: لم يتم العثور على مودال تسليم العقد');
            return;
        }
        
        var nameElement = document.getElementById('deliverEmployeeName');
        if (nameElement) {
            nameElement.textContent = employeeName;
        }
        
        var startElement = document.getElementById('deliverStartDate');
        var endElement = document.getElementById('deliverEndDate');
        if (startElement) startElement.textContent = startDate;
        if (endElement) endElement.textContent = endDate;
        
        var statusElement = document.getElementById('deliverStatus');
        if (statusElement) {
            var endDateObj = new Date(endDate.split('/').reverse().join('-'));
            var now = new Date();
            if (endDateObj < now) {
                statusElement.innerHTML = '<span class="badge bg-danger">❌ منتهي</span>';
            } else if ((endDateObj - now) / (1000 * 60 * 60 * 24) <= 30) {
                statusElement.innerHTML = '<span class="badge bg-warning text-dark">⚠️ ينتهي قريباً</span>';
            } else {
                statusElement.innerHTML = '<span class="badge bg-success">✅ ساري</span>';
            }
        }
        
        var form = modalElement.querySelector('form');
        if (form) {
            var currentAction = form.getAttribute('action');
            if (currentAction) {
                var newAction = currentAction.replace(/\/\d+$/, '/' + employeeId);
                form.setAttribute('action', newAction);
                console.log('Updated form action to:', newAction);
            }
        }
        
        var refInput = document.getElementById('reference_number_deliver');
        if (refInput) {
            refInput.value = '';
        }
        
        try {
            var existingModal = bootstrap.Modal.getInstance(modalElement);
            if (existingModal) {
                existingModal.dispose();
            }
            
            var modal = new bootstrap.Modal(modalElement, {
                backdrop: 'static',
                keyboard: true
            });
            
            modal.show();
            
        } catch (error) {
            console.error('Error showing modal:', error);
            try {
                $(modalElement).modal('show');
            } catch (e2) {
                console.error('jQuery fallback failed:', e2);
                alert('حدث خطأ في عرض المودال. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
            }
        }
    });

    // =============================================
    // ===== تعديل رقم الإشاري =====
    // =============================================
    
    $(document).on('click', '[data-bs-target="#editReferenceModal"]', function() {
        var contractId = $(this).data('contract-id');
        var reference = $(this).data('reference');
        var employeeName = $(this).data('employee-name');
        
        $('#editEmployeeName').text(employeeName);
        $('#edit_reference_number').val(reference);
        
        var form = document.getElementById('editReferenceForm');
        if (form) {
            form.action = '{{ route("contracts.update-reference", "__ID__") }}'.replace('__ID__', contractId);
        }
    });

    $('#editReferenceModal').on('hidden.bs.modal', function() {
        $('#edit_reference_number').val('');
    });
});
</script>
@endsection