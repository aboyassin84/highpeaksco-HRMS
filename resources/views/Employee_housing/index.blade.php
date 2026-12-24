@extends('layouts.app')

@section('title', 'إدارة سكن الشركة')

@section('content')

<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet" />

<style>
    .page-header-gradient {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 16px;
        color: #fff;
        padding: 24px 30px;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(30, 60, 114, 0.2);
    }

    /* ===========================
       كروت السكن - بنصف الشاشة
       =========================== */
    .housing-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .housing-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }

    .housing-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 20px;
        position: relative;
    }

    .housing-card-header::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 12px solid transparent;
        border-right: 12px solid transparent;
        border-top: 8px solid #764ba2;
    }

    .housing-icon-wrapper {
        width: 50px;
        height: 50px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .housing-details {
        flex-grow: 1;
        padding: 16px 20px;
    }

    /* ===========================
       الإحصائيات الرئيسية
       =========================== */
    .main-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 16px;
    }

    .main-stat-item {
        text-align: center;
        position: relative;
    }

    .main-stat-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 0;
        top: 15%;
        height: 70%;
        width: 1px;
        background: #dee2e6;
    }

    .main-stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .main-stat-label {
        font-size: 0.7rem;
        color: #6c757d;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .stat-apartments { color: #4361ee; }
    .stat-rooms { color: #2ec4b6; }
    .stat-employees { color: #f72585; }
    .stat-available { color: #22c55e; }

    /* ===========================
       إحصائيات الشقق المصغرة
       =========================== */
    .apartment-mini-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 6px;
        margin-bottom: 16px;
    }

    .apartment-mini-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 8px 6px;
        text-align: center;
        border: 2px solid #e9ecef;
        transition: all 0.2s ease;
    }

    .apartment-mini-card:hover {
        border-color: #667eea;
        background: #f0f0ff;
    }

    .apartment-mini-card .apt-name {
        font-size: 0.7rem;
        color: #495057;
        font-weight: 700;
        display: block;
        margin-bottom: 4px;
    }

    .apartment-mini-card .apt-available {
        font-size: 0.9rem;
        font-weight: 700;
        color: #22c55e;
    }

    .apartment-mini-card .apt-available.zero {
        color: #dc3545;
    }

    .apartment-mini-card .apt-rooms {
        font-size: 0.65rem;
        color: #6c757d;
    }

    /* ===========================
       حالة الغرف
       =========================== */
    .room-status-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        margin-bottom: 16px;
    }

    .room-status-item {
        text-align: center;
        padding: 8px;
        border-radius: 10px;
        background: #f8f9fa;
    }

    .room-status-item .number {
        font-size: 1.3rem;
        font-weight: 700;
    }

    .room-status-item .label {
        font-size: 0.65rem;
        color: #6c757d;
    }

    .room-status-item.empty .number { color: #6c757d; }
    .room-status-item.available .number { color: #22c55e; }
    .room-status-item.full .number { color: #dc3545; }

    /* ===========================
       تنبيه أفضل غرفة
       =========================== */
    .best-room-alert {
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.85rem;
        margin-bottom: 0;
    }

    .best-room-alert i {
        margin-left: 6px;
    }

    .housing-footer {
        padding: 14px 20px;
        border-top: 1px solid #f1f3f5;
        text-align: center;
        background: #fff;
        margin-top: auto;
    }

    .btn-view-details {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 8px 24px;
        font-weight: 500;
        transition: all 0.3s;
        width: 100%;
    }

    .btn-view-details:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #f8f9fa;
        border-radius: 16px;
        border: 2px dashed #dee2e6;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #adb5bd;
        margin-bottom: 16px;
        opacity: 0.5;
    }

    /* ===========================
       كروت الإحصائيات العليا
       =========================== */
    .stats-summary-card {
        border-radius: 16px;
        transition: transform 0.2s ease;
        border: none;
        overflow: hidden;
    }

    .stats-summary-card:hover {
        transform: translateY(-4px);
    }

    .stats-number {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
    }

    .stats-label {
        font-size: 0.85rem;
        opacity: 0.8;
        font-weight: 500;
    }

    .stats-icon {
        font-size: 2.5rem;
        opacity: 0.3;
    }

    /* ===========================
       الفلاتر
       =========================== */
    .filter-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .filter-card .form-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 4px;
    }

    .filter-card .form-select,
    .filter-card .form-control {
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        font-size: 0.9rem;
        padding: 6px 12px;
    }

    .filter-card .form-select:focus,
    .filter-card .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    /* ===========================
       Tom Select تخصيص
       =========================== */
    .ts-wrapper {
        width: 100%;
    }

    .ts-wrapper .ts-control {
        border-radius: 8px !important;
        border: 2px solid #e2e8f0 !important;
        padding: 6px 12px !important;
        font-size: 0.9rem !important;
        min-height: 42px !important;
    }

    .ts-wrapper .ts-control:focus {
        border-color: #667eea !important;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
    }

    .ts-wrapper .ts-dropdown {
        border-radius: 8px !important;
        border: 2px solid #e2e8f0 !important;
        margin-top: 4px !important;
    }

    .ts-wrapper .ts-dropdown .option.active {
        background-color: #667eea !important;
        color: white !important;
    }

    /* Tom Select - تخصيص الحاوية متعددة الاختيارات */
    .ts-wrapper.multi .ts-control > div {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        color: white !important;
        border-radius: 6px !important;
        padding: 2px 8px !important;
        margin: 2px 4px 2px 0 !important;
        font-size: 0.8rem !important;
    }

    .ts-wrapper.multi .ts-control > div .remove {
        color: rgba(255,255,255,0.7) !important;
        padding-left: 4px !important;
    }

    .ts-wrapper.multi .ts-control > div .remove:hover {
        color: white !important;
    }

    /* ===========================
       نتيجة البحث عن موظف
       =========================== */
    .employee-result-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
        transition: all 0.3s ease;
    }

    .employee-result-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.15);
    }

    .employee-result-card .avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .employee-result-card .employee-name {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 2px;
    }

    .employee-result-card .employee-location {
        font-size: 0.8rem;
        color: #64748b;
    }

    .employee-result-card .employee-location i {
        margin-left: 4px;
    }

    .employee-not-found {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        background: #fef2f2;
    }

    .employee-not-found .text-danger {
        font-size: 0.9rem;
    }

    /* Modal Styling */
    .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .modal-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: #fff;
        border-radius: 16px 16px 0 0;
    }
    .modal-header .btn-close {
        filter: invert(1);
    }

    /* ===========================
       Responsive
       =========================== */
    @media (max-width: 768px) {
        .main-stats {
            grid-template-columns: repeat(2, 1fr);
        }
        .main-stat-item:not(:last-child)::after {
            display: none;
        }
        .apartment-mini-grid {
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
        }
        .room-status-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .filter-card .col-md-2 {
            margin-top: 8px;
        }
    }
</style>

<div class="container-fluid py-4">
    
    <!-- Page Header -->
    <div class="page-header-gradient d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; background: rgba(255,255,255,0.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem;">
                🏠
            </div>
            <div>
                <h4 class="mb-1 fw-bold">إدارة سكن الشركة</h4>
                <small class="text-white-50">إدارة ومتابعة جميع وحدات السكن والموظفين المقيمين</small>
            </div>
        </div>
        <!-- زر الطباعة الجديد -->
        <a href="{{ route('Employee_housing.print', request()->query()) }}" target="_blank" class="btn btn-light btn-sm px-4 py-2 fw-bold" style="border-radius: 8px;">
            <i class="fas fa-print me-2 text-danger"></i> طباعة التقرير الشامل
        </a>
        <button class="btn btn-light btn-sm px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#addHousingModal" style="border-radius: 8px;">
            <i class="fas fa-plus-circle me-2 text-primary"></i> إضافة سكن جديد
        </button>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ============================================= -->
    <!-- إحصائيات سريعة -->
    <!-- ============================================= -->
    @php
        $totalHousing = $housingList->count();
        $totalEmployees = $housingList->sum('total_employees');
        $totalAvailable = $housingList->sum('available_spaces');
        $totalCapacity = $housingList->sum('total_capacity');
        $occupancyRate = $totalCapacity > 0 ? round(($totalEmployees / $totalCapacity) * 100) : 0;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stats-summary-card shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stats-label">إجمالي السكن</div>
                            <div class="stats-number">{{ $totalHousing }}</div>
                        </div>
                        <div class="stats-icon">🏢</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stats-summary-card shadow-sm h-100" style="background: linear-gradient(135deg, #2ec4b6 0%, #20a89a 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stats-label">إجمالي الموظفين</div>
                            <div class="stats-number">{{ $totalEmployees }}</div>
                        </div>
                        <div class="stats-icon">👥</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stats-summary-card shadow-sm h-100" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stats-label">الأماكن الفاضية</div>
                            <div class="stats-number">{{ $totalAvailable }}</div>
                        </div>
                        <div class="stats-icon">🪑</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stats-summary-card shadow-sm h-100" style="background: linear-gradient(135deg, #ff9e00 0%, #f7971e 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stats-label">نسبة الإشغال</div>
                            <div class="stats-number">{{ $occupancyRate }}%</div>
                        </div>
                        <div class="stats-icon">📊</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================= -->
    <!-- الفلاتر -->
    <!-- ============================================= -->
    <div class="row g-3 mb-4">
        <div class="col-md-12">
            <div class="card filter-card">
                <div class="card-body py-3">
                    <form method="GET" action="{{ route('Employee_housing.index') }}" class="row g-3 align-items-end" id="filterForm">
                        <!-- فلتر المشاريع -->
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="fas fa-building me-1"></i> المشاريع
                            </label>
                            <select name="project_ids[]" id="projectSelect" class="form-select tomselect-projects" multiple>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                        {{ in_array($project->id, request('project_ids', [])) ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted mt-1 d-block" style="font-size: 0.65rem;">
                                <i class="fas fa-info-circle me-1"></i>اختر مشروع واحد أو أكثر
                            </small>
                        </div>
                        
                        <!-- ✅ فلتر السكن (متعدد) -->
<!-- ✅ فلتر السكن (متعدد) -->
<div class="col-md-3">
    <label class="form-label">
        <i class="fas fa-home me-1"></i> وحدات السكن
    </label>
    <select name="housing_ids[]" id="housingSelect" class="form-select tomselect-housing" multiple>
        @php
            // ✅ جلب جميع وحدات السكن المتاحة للمستخدم من الـ Controller
            $allHousing = \App\Models\Housing::whereIn('project_id', $projectIds)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        @endphp
        @foreach($allHousing as $housing)
            <option value="{{ $housing->id }}" 
                {{ in_array($housing->id, request('housing_ids', [])) ? 'selected' : '' }}>
                {{ $housing->name }} ({{ $housing->project->name ?? 'بدون مشروع' }})
            </option>
        @endforeach
    </select>
    <small class="text-muted mt-1 d-block" style="font-size: 0.65rem;">
        <i class="fas fa-info-circle me-1"></i>اختر سكن واحد أو أكثر
    </small>
</div>                        
                        <!-- فلتر الموظف -->
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="fas fa-user me-1"></i> بحث عن موظف
                            </label>
                            <select name="employee_id" class="form-select form-select-sm tomselect-employee" id="employeeSelect">
                                <option value="">جميع الموظفين</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm w-100" style="border-radius: 8px;">
                                    <i class="fas fa-search me-1"></i> بحث
                                </button>
                                @if(request('project_ids') || request('housing_ids') || request('employee_id'))
                                    <a href="{{ route('Employee_housing.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;" title="إلغاء الفلتر">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                            <!-- عرض عدد النتائج -->
                            <div class="mt-2 text-center">
                                <span class="badge bg-primary" style="font-size: 0.75rem;">
                                    <i class="fas fa-list me-1"></i> {{ $housingList->count() }} نتيجة
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- ✅ نتيجة البحث عن موظف -->
        @if(request('employee_id'))
            @php
                $selectedEmployee = $employees->firstWhere('id', request('employee_id'));
                $employeeHousing = null;
                $employeeRoom = null;
                
                if ($selectedEmployee) {
                    foreach ($housingList as $housing) {
                        foreach ($housing->apartments as $apt) {
                            foreach ($apt->rooms as $room) {
                                if ($room->employees->contains('id', $selectedEmployee->id)) {
                                    $employeeHousing = $housing;
                                    $employeeRoom = $room;
                                    break 3;
                                }
                            }
                        }
                    }
                }
            @endphp
            
            @if($selectedEmployee && $employeeHousing && $employeeRoom)
                <div class="col-md-12">
                    <div class="card employee-result-card">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar">
                                    {{ strtoupper(substr($selectedEmployee->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="employee-name">{{ $selectedEmployee->name }}</div>
                                    <div class="employee-location">
                                        <i class="fas fa-building"></i> {{ $employeeHousing->name }}
                                        <i class="fas fa-door-open ms-2"></i> {{ $employeeRoom->apartment->name }}
                                        <i class="fas fa-bed ms-2"></i> غرفة {{ $employeeRoom->room_number }}
                                    </div>
                                </div>
                                <a href="{{ route('Employee_housing.show', $employeeHousing->id) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; flex-shrink: 0;">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($selectedEmployee)
                <div class="col-md-12">
                    <div class="card employee-not-found">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-exclamation-circle text-danger"></i>
                                <span class="text-danger">
                                    ⚠️ الموظف <strong>{{ $selectedEmployee->name }}</strong> غير مسجل في أي سكن
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>

    <!-- ============================================= -->
    <!-- Housing Grid - نصف الشاشة -->
    <!-- ============================================= -->
    <div class="row g-4">
        @forelse($housingList as $housing)
            <div class="col-xl-6 col-lg-6 col-md-12">
                <div class="housing-card">
                    <!-- Card Header -->
                    <div class="housing-card-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="housing-icon-wrapper">🏢</div>
                                <h5 class="mb-1 fw-bold">{{ $housing->name }}</h5>
                                <small class="opacity-75">{{ $housing->project->name ?? 'بدون مشروع محدد' }}</small>
                            </div>
                            <!-- نسبة الإشغال -->
                            <div class="text-center">
                                @php
                                    $housingOccupancy = $housing->total_capacity > 0 ? round(($housing->total_employees / $housing->total_capacity) * 100) : 0;
                                    $badgeClass = $housingOccupancy >= 100 ? 'bg-danger' : ($housingOccupancy >= 70 ? 'bg-warning text-dark' : 'bg-success');
                                @endphp
                                <span class="badge {{ $badgeClass }} px-3 py-2" style="border-radius: 20px; font-size: 0.8rem;">
                                    {{ $housingOccupancy }}% إشغال
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="housing-details">
                        <!-- الإحصائيات الرئيسية -->
                        <div class="main-stats">
                            <div class="main-stat-item">
                                <div class="main-stat-value stat-apartments">{{ $housing->apartments->count() }}</div>
                                <div class="main-stat-label">شقق</div>
                            </div>
                            <div class="main-stat-item">
                                <div class="main-stat-value stat-rooms">{{ $housing->apartments->sum(fn($a) => $a->rooms->count()) }}</div>
                                <div class="main-stat-label">غرف</div>
                            </div>
                            <div class="main-stat-item">
                                <div class="main-stat-value stat-employees">{{ $housing->total_employees }}</div>
                                <div class="main-stat-label">موظفين</div>
                            </div>
                            <div class="main-stat-item">
                                <div class="main-stat-value stat-available">{{ $housing->available_spaces }}</div>
                                <div class="main-stat-label">فاضي</div>
                            </div>
                        </div>

                        <!-- ✅ إحصائيات الشقق -->
                        @if(isset($housing->apartment_stats) && count($housing->apartment_stats) > 0)
                            <div class="apartment-mini-grid">
                                @foreach($housing->apartment_stats as $apt)
                                    <div class="apartment-mini-card">
                                        <span class="apt-name">{{ $apt['name'] }}</span>
                                        <span class="apt-available {{ $apt['available_spaces'] == 0 ? 'zero' : '' }}">
                                            🪑 {{ $apt['available_spaces'] }}
                                        </span>
                                        <span class="apt-rooms">🛏️ {{ $apt['rooms'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- ✅ حالة الغرف -->
                        <div class="room-status-grid">
                            <div class="room-status-item empty">
                                <div class="number">{{ $housing->empty_rooms }}</div>
                                <div class="label">🛏️ غرف فارغة</div>
                            </div>
                            <div class="room-status-item available">
                                <div class="number">{{ $housing->available_rooms }}</div>
                                <div class="label">✅ غرف متاحة (فيها مكان)</div>
                            </div>
                            <div class="room-status-item full">
                                <div class="number">{{ $housing->full_rooms }}</div>
                                <div class="label">❌ غرف ممتلئة</div>
                            </div>
                        </div>

                        @if($housing->details)
                            <div class="details-text mb-3">
                                <i class="fas fa-info-circle me-1 text-primary"></i>
                                {{ Str::limit($housing->details, 60) }}
                            </div>
                        @endif

                        <!-- ✅ أفضل غرفة للتسجيل -->
                        @if($housing->total_capacity == 0)
                            <div class="alert alert-warning best-room-alert">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                <strong>لا توجد غرف!</strong> أضف غرف أولاً من صفحة التفاصيل
                            </div>
                        @elseif($housing->best_room && $housing->best_room_available > 0)
                            <div class="alert alert-success best-room-alert">
                                <i class="fas fa-lightbulb me-1"></i>
                                <strong>غرفة {{ $housing->best_room->room_number }}</strong> 
                                بها <strong>{{ $housing->best_room_available }}</strong> أماكن فاضية
                                <span class="badge bg-success ms-1">⭐ الأفضل</span>
                            </div>
                        @elseif($housing->available_spaces > 0)
                            <div class="alert alert-info best-room-alert">
                                <i class="fas fa-info-circle me-1"></i>
                                يوجد <strong>{{ $housing->available_spaces }}</strong> أماكن فاضية في هذا السكن
                            </div>
                        @else
                            <div class="alert alert-danger best-room-alert">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                <strong>ممتلئ بالكامل</strong> - لا توجد أماكن فاضية
                            </div>
                        @endif
                    </div>

                    <!-- Card Footer -->
                    <div class="housing-footer">
                        <a href="{{ route('Employee_housing.show', $housing->id) }}" class="btn btn-view-details">
                            <i class="fas fa-eye me-2"></i> عرض التفاصيل والإدارة
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <div class="empty-state-icon">🏘️</div>
                    <h5 class="text-muted mb-2">
                        @if(request('project_ids') || request('housing_ids') || request('employee_id'))
                            لا توجد نتائج مطابقة للبحث
                        @else
                            لا يوجد سكن حالياً
                        @endif
                    </h5>
                    <p class="text-muted small mb-4">
                        @if(request('project_ids') || request('housing_ids') || request('employee_id'))
                            حاول تغيير معايير البحث
                        @else
                            ابدأ بإضافة أول وحدة سكنية للشركة لإدارة الموظفين والغرف
                        @endif
                    </p>
        
                    @if(!request('project_ids') && !request('housing_ids') && !request('employee_id'))
                        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addHousingModal">
                            <i class="fas fa-plus me-2"></i> إضافة سكن جديد
                        </button>
                    @else
                        <a href="{{ route('Employee_housing.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-undo me-2"></i> عرض الكل
                        </a>
                    @endif
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal إضافة سكن -->
<div class="modal fade" id="addHousingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('Employee_housing.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i> إضافة سكن جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-signature me-1 text-primary"></i> اسم السكن <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg" name="name" placeholder="مثال: سكن المشروع أ" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-building me-1 text-primary"></i> المشروع <span class="text-danger">*</span>
                        </label>
                        <select name="project_id" id="projectSelectModal" class="form-control form-select tomselect-project" required>
                            <option value="">اختر المشروع...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-layer-group me-1 text-primary"></i> عدد الشقق <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control form-control-lg" name="total_apartments" min="1" max="50" value="1" required>
                        <small class="text-muted mt-1 d-block">
                            <i class="fas fa-lightbulb text-warning me-1"></i>
                            سيتم إنشاء الشقق تلقائياً بأسماء (شقة 1، شقة 2، ...)
                        </small>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="fas fa-info-circle me-1 text-primary"></i> تفاصيل
                            </label>
                            <textarea class="form-control" name="details" rows="3" placeholder="وصف عام للسكن..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="fas fa-sticky-note me-1 text-primary"></i> ملاحظات
                            </label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="أي ملاحظات إدارية..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-1"></i> إنشاء السكن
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
    'use strict';

    // =============================================
    // تهيئة Tom Select للمشاريع (متعدد الاختيارات)
    // =============================================
    const projectSelect = document.getElementById('projectSelect');
    if (projectSelect) {
        new TomSelect(projectSelect, {
            plugins: ['dropdown_input', 'remove_button'],
            maxItems: null, // يسمح باختيار غير محدود
            placeholder: 'اختر المشاريع...',
            allowEmptyOption: true,
            create: false,
            onInitialize: function() {
                const value = this.getValue();
                if (value && value.length > 0) {
                    this.setValue(value);
                }
            }
        });
    }

    // =============================================
    // ✅ تهيئة Tom Select للسكن (متعدد الاختيارات)
    // =============================================
    const housingSelect = document.getElementById('housingSelect');
    if (housingSelect) {
        new TomSelect(housingSelect, {
            plugins: ['dropdown_input', 'remove_button'],
            maxItems: null, // يسمح باختيار غير محدود
            placeholder: 'اختر وحدات السكن...',
            allowEmptyOption: true,
            create: false,
            onInitialize: function() {
                const value = this.getValue();
                if (value && value.length > 0) {
                    this.setValue(value);
                }
            }
        });
    }

    // =============================================
    // تهيئة Tom Select للموظفين
    // =============================================
    const employeeSelect = document.getElementById('employeeSelect');
    if (employeeSelect) {
        new TomSelect(employeeSelect, {
            plugins: ['dropdown_input', 'remove_button'],
            maxItems: 1,
            placeholder: 'ابحث عن موظف...',
            allowEmptyOption: true,
            create: false,
            onInitialize: function() {
                const value = this.getValue();
                if (value) {
                    this.setValue(value);
                }
            }
        });
    }

    // =============================================
    // تهيئة Tom Select للمشاريع في المودال
    // =============================================
    const projectSelectModal = document.getElementById('projectSelectModal');
    if (projectSelectModal) {
        new TomSelect(projectSelectModal, {
            plugins: ['dropdown_input', 'remove_button'],
            maxItems: 1,
            placeholder: 'اختر المشروع...',
            allowEmptyOption: true,
            create: false
        });
    }

    // =============================================
    // إعادة تعيين المودال عند الإغلاق
    // =============================================
    document.getElementById('addHousingModal').addEventListener('hidden.bs.modal', function() {
        const form = this.querySelector('form');
        if (form) {
            form.reset();
        }
        const projectTom = document.getElementById('projectSelectModal');
        if (projectTom && projectTom.tomselect) {
            projectTom.tomselect.clear();
        }
    });

    // =============================================
    // تحديث قائمة السكن تلقائياً عند تغيير المشاريع
    // =============================================
    const projectTomSelect = projectSelect?.tomselect;
    const housingTomSelect = housingSelect?.tomselect;

    if (projectTomSelect && housingTomSelect) {
        projectTomSelect.on('change', function(value) {
            // عند تغيير المشاريع، نعيد تحميل الصفحة تلقائياً مع الاحتفاظ بالاختيارات
            // أو يمكن إرسال النموذج تلقائياً
            document.getElementById('filterForm').submit();
        });
    }
});
</script>
@endsection