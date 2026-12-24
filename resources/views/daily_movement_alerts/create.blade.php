@extends('layouts.app')
@section('title', 'تسجيل تنبيه حركة يومية جماعي')

@section('content')
<style>
    /* ===== تنسيق الصفحة ===== */
    .alert-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 20px 0;
    }
    
    .alert-page .page-header {
        background: linear-gradient(135deg, #0d2840 0%, #1a5276 50%, #1a6e8e 100%);
        padding: 25px 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(13, 40, 64, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .alert-page .page-header h2 {
        color: #ffffff;
        font-weight: 900;
        font-size: 28px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        position: relative;
        z-index: 1;
    }
    
    .alert-page .page-header h2 i {
        color: #c9a84c;
        margin-left: 12px;
    }
    
    .alert-page .page-header .sub-text {
        color: rgba(255,255,255,0.7);
        font-size: 14px;
        position: relative;
        z-index: 1;
    }
    
    .alert-page .page-header .btn-back {
        background: rgba(255,255,255,0.15);
        color: #fff;
        border: 2px solid rgba(255,255,255,0.2);
        border-radius: 10px;
        padding: 10px 25px;
        font-weight: 700;
        transition: all 0.3s;
        position: relative;
        z-index: 1;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .alert-page .page-header .btn-back:hover {
        background: rgba(255,255,255,0.25);
        border-color: rgba(255,255,255,0.4);
        transform: translateX(-5px);
        color: #fff;
    }
    
    /* ===== البطاقة الرئيسية ===== */
    .alert-page .main-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 15px 50px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .alert-page .main-card .card-header-custom {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px 30px;
        border-bottom: 3px solid #0d2840;
    }
    
    .alert-page .main-card .card-header-custom h5 {
        color: #0d2840;
        font-weight: 800;
        margin: 0;
    }
    
    .alert-page .main-card .card-header-custom h5 i {
        color: #c9a84c;
        margin-left: 10px;
    }
    
    .alert-page .main-card .card-body-custom {
        padding: 30px;
    }
    
    /* ===== التبويبات ===== */
    .alert-page .nav-tabs .nav-link {
        border-radius: 10px 10px 0 0;
        font-weight: 700;
        padding: 12px 25px;
        color: #4a5568;
        border: 2px solid transparent;
        transition: all 0.3s;
        font-size: 14px;
    }
    
    .alert-page .nav-tabs .nav-link:hover {
        border-color: #e2e8f0 #e2e8f0 #dee2e6;
        background: #f7fafc;
    }
    
    .alert-page .nav-tabs .nav-link.active {
        color: #0d2840;
        background: #fff;
        border-color: #dee2e6 #dee2e6 #fff;
        border-bottom: 3px solid #c9a84c;
    }
    
    .alert-page .nav-tabs .nav-link i {
        margin-left: 8px;
    }
    
    .alert-page .tab-content {
        padding: 20px 0;
    }
    
    .alert-page .tab-pane {
        padding: 10px 0;
    }
    
    /* ===== تنسيق الجدول ===== */
    .alert-page .table thead th {
        background: #0d2840;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        padding: 10px 8px;
        border-bottom: none;
        white-space: nowrap;
        text-align: center;
    }
    
    .alert-page .table tbody td {
        padding: 8px;
        vertical-align: middle;
        font-size: 13px;
        text-align: center;
    }
    
    .alert-page .table tbody tr:hover {
        background: #f7fafc;
    }
    
    .alert-page .wider-select {
        width: 100%;
        min-width: 110px;
        font-size: 0.875rem;
        padding: 0.375rem 0.5rem;
    }
    
    .alert-page .reason-input {
        min-width: 150px;
        font-size: 12px;
    }
    
    .alert-page .reason-input.required-missing {
        border-color: #dc3545;
        background-color: #fff5f5;
    }
    
    .alert-page .table-danger { background-color: #f8d7da !important; }
    .alert-page .table-warning { background-color: #fff3cd !important; }
    .alert-page .table-info { background-color: #d1ecf1 !important; }
    .alert-page .table-secondary { background-color: #e2e3e5 !important; }
    .alert-page .table-primary { background-color: #cfe2ff !important; }
    
    /* ===== أزرار التحويل ===== */
    .alert-page .quick-actions-card .card-header {
        border-radius: 8px 8px 0 0 !important;
    }
    
    .alert-page .btn-action {
        border-radius: 8px;
        padding: 6px 16px;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s;
    }
    
    .alert-page .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .alert-page .apply-to-checked-full,
    .alert-page .apply-to-checked-checkout,
    .alert-page .apply-to-checked-checkin {
        position: relative;
    }
    
    .alert-page .apply-to-checked-full.active,
    .alert-page .apply-to-checked-checkout.active,
    .alert-page .apply-to-checked-checkin.active {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
        color: #fff !important;
    }
    
    .alert-page .apply-to-checked-full.active:after,
    .alert-page .apply-to-checked-checkout.active:after,
    .alert-page .apply-to-checked-checkin.active:after {
        content: "✓";
        position: absolute;
        top: -5px;
        right: -5px;
        background: #fff;
        color: #28a745;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #28a745;
    }
    
    /* ===== تنسيق الموظف ===== */
    .alert-page .employee-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #dee2e6;
        margin-left: 8px;
    }
    
    .alert-page .employee-name-with-avatar {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
    }
    
    /* ===== تحذير الإجازة ===== */
    .alert-page .holiday-warning {
        background: #fff3cd;
        border: 1px solid #ffc107;
        border-radius: 8px;
        padding: 10px 15px;
        margin-bottom: 15px;
        color: #856404;
    }
    
    .alert-page .excluded-info {
        background: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #a5d6a7;
        border-radius: 8px;
        padding: 10px 15px;
        margin-bottom: 15px;
    }
    
    .alert-page .excluded-info ul {
        list-style: none;
        padding-right: 20px;
        margin: 0;
    }
    
    .alert-page .excluded-info ul li {
        padding: 2px 0;
    }
    
    /* ===== الجوال ===== */
    @media (max-width: 768px) {
        .alert-page .page-header { padding: 20px; }
        .alert-page .page-header h2 { font-size: 20px; }
        .alert-page .main-card .card-body-custom { padding: 15px; }
        .alert-page .nav-tabs .nav-link { padding: 8px 12px; font-size: 12px; }
    }

    /* ===== الطباعة ===== */
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .alert-page .main-card { box-shadow: none !important; border: 1px solid #ddd !important; }
        .alert-page .page-header { background: #0d2840 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .alert-page .table thead th { background: #0d2840 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .alert-page .table tbody tr:nth-child(even) { background: #f8f9fa !important; }
    }
</style>

<div class="alert-page">
    <div class="container-fluid py-4">
        <!-- ===== HEADER ===== -->
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3 no-print">
            <div>
                <h2><i class="fas fa-bell"></i> تسجيل تنبيه حركة يومية جماعي</h2>
                <div class="sub-text">
                    <i class="fas fa-info-circle me-1"></i>
                    قم باختيار المشروع والتاريخ ثم سجل التنبيهات في التبويبات الثلاثة
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('daily-movement-alerts.saved-alerts') }}" class="btn-back">
                    <i class="fas fa-archive me-2"></i> التنبيهات المحفوظة
                </a>
                <a href="{{ route('daily-movement-alerts.index') }}" class="btn-back">
                    <i class="fas fa-arrow-right me-2"></i> رجوع إلى القائمة
                </a>
            </div>
        </div>

        <!-- ===== البطاقة الرئيسية ===== -->
        <div class="main-card card">
            <div class="card-header-custom no-print">
                <h5><i class="fas fa-clipboard-list"></i> نموذج تسجيل تنبيهات الحركة اليومية</h5>
            </div>
            
            <div class="card-body-custom">
                <!-- ===== الفلاتر ===== -->
                <div class="row mb-3 no-print">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">📅 التاريخ:</label>
                        <input 
                            type="date" 
                            id="alertDate" 
                            class="form-control" 
                            value="{{ $date }}" 
                            max="{{ now()->format('Y-m-d') }}" 
                            required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">🏢 المشروع:</label>
                        <select id="projectSelect" class="form-control" required>
                            <option value="" disabled selected>اختر مشروعًا</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProject == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">🏛️ القسم:</label>
                        <select id="departmentSelect" class="form-control">
                            <option value="" selected>الكل</option>
                            @if (isset($departments) && $departments->isNotEmpty())
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $selectedDepartment == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <!-- ===== تحذير الإجازة ===== -->
                @if ($isHoliday)
                    <div class="holiday-warning text-center no-print">
                        ⚠ هذا اليوم هو {{ $holidayDetails['type'] }} ({{ $holidayDetails['name'] }}). يرجى التحقق قبل التسجيل.
                    </div>
                @endif

                <!-- ===== التبويبات ===== -->
                <ul class="nav nav-tabs no-print" id="alertTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="full-tab" data-bs-toggle="tab" data-bs-target="#full" type="button" role="tab">
                            <i class="fas fa-arrows-alt-h"></i> حضور وانصراف <span class="badge bg-danger text-white ms-1" id="fullCount">0</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="checkout-tab" data-bs-toggle="tab" data-bs-target="#checkout" type="button" role="tab">
                            <i class="fas fa-sign-out-alt"></i> انصراف فقط <span class="badge bg-danger text-white ms-1" id="checkoutCount">0</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="checkin-tab" data-bs-toggle="tab" data-bs-target="#checkin" type="button" role="tab">
                            <i class="fas fa-sign-in-alt"></i> حضور فقط <span class="badge bg-danger text-white ms-1" id="checkinCount">0</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="alertTabsContent">
                    
                    <!-- ========================================================== -->
                    <!-- التبويب الأول: حضور وانصراف -->
                    <!-- ========================================================== -->
                    <div class="tab-pane fade show active" id="full" role="tabpanel">
                        @if ($selectedProject && isset($fullEligibleEmployees) && $fullEligibleEmployees->isNotEmpty())
                            @if ($fullExcludedByLeave > 0 || $fullExcludedByHireDate > 0 || $fullExcludedByHasAlert > 0)
                                <div class="excluded-info no-print">
                                    <strong>📊 تقرير الاستبعاد:</strong>
                                    <ul>
                                        @if ($fullExcludedByLeave > 0)
                                            <li>🏖️ <strong>في إجازة:</strong> {{ $fullExcludedByLeave }} موظف</li>
                                        @endif
                                        @if ($fullExcludedByHireDate > 0)
                                            <li>📅 <strong>تاريخ التعيين:</strong> {{ $fullExcludedByHireDate }} موظف</li>
                                        @endif
                                        @if ($fullExcludedByHasAlert > 0)
                                            <li>🔔 <strong>له تنبيه مسجل:</strong> {{ $fullExcludedByHasAlert }} موظف</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                            <div class="quick-actions-card card border-primary mb-3 no-print">
                                <div class="card-header bg-primary text-white py-2">
                                    <h6 class="mb-0"><i class="fas fa-bolt"></i> تحويل سريع لجميع الموظفين</h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                                        <button type="button" class="btn btn-success btn-action apply-full" data-status="present">
                                            <i class="fas fa-check-circle"></i> حضور
                                        </button>
                                        <button type="button" class="btn btn-danger btn-action apply-full" data-status="absent">
                                            <i class="fas fa-times-circle"></i> غياب
                                        </button>
                                        <button type="button" class="btn btn-warning btn-action apply-full" data-status="leave">
                                            <i class="fas fa-umbrella-beach"></i> إجازة بمرتب
                                        </button>
                                        <button type="button" class="btn btn-info btn-action apply-full" data-status="sick_leave">
                                            <i class="fas fa-heartbeat"></i> إجازة مرضية
                                        </button>
                                        <button type="button" class="btn btn-secondary btn-action apply-full" data-status="unpaid_leave">
                                            <i class="fas fa-file-invoice"></i> بدون مرتب
                                        </button>
                                        <button type="button" class="btn btn-primary btn-action apply-full" data-status="on_mission">
                                            <i class="fas fa-briefcase"></i> مهمة بالخارج
                                        </button>
                                        <button type="button" class="btn btn-dark btn-action apply-to-checked-full">
                                            <i class="fas fa-user-check"></i> للمحددين فقط
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center full-table" id="fullTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center no-print"><input type="checkbox" class="select-all-full" checked></th>
                                            <th class="text-center">#</th>
                                            <th class="text-center">اسم الموظف</th>
                                            <th class="text-center">رقم الموظف</th>
                                            <th class="text-center">القسم</th>
                                            <th class="text-center">الشيفت</th>
                                            <th class="text-center">وقت الحضور</th>
                                            <th class="text-center">وقت الانصراف</th>
                                            <th class="text-center" style="width: 140px;">الحالة</th>
                                            <th class="text-center" style="width: 200px;">السبب <span class="text-danger">*</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($fullEligibleEmployees as $employee)
                                            <tr data-employee-id="{{ $employee->id }}" 
                                                data-check-in="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '' }}" 
                                                data-check-out="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') : '' }}">
                                                <td class="no-print">
                                                    <input type="checkbox" class="select-employee-full" value="{{ $employee->id }}" checked>
                                                </td>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="employee-name-with-avatar">
                                                        @if($employee->photo)
                                                            <img src="{{ asset('public/storage/' . $employee->photo) }}" 
                                                                 class="employee-avatar no-print" 
                                                                 alt="{{ $employee->name }}"
                                                                 width="32" height="32">
                                                        @else
                                                            <img src="{{ asset('img/default-avatar.png') }}" 
                                                                 class="employee-avatar no-print" 
                                                                 alt="{{ $employee->name }}"
                                                                 width="32" height="32">
                                                        @endif
                                                        <span>{{ $employee->name }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ $employee->id ? 'EMP-' . $employee->id : '-' }}</td>
                                                <td>{{ $employee->department ? $employee->department->name : '-' }}</td>
                                                <td>{{ $employee->shift ? $employee->shift->name : '-' }}</td>
                                                <td>
                                                    <input type="time" class="form-control form-control-sm full-check-in" 
                                                           data-employee-id="{{ $employee->id }}"
                                                           value="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '' }}">
                                                </td>
                                                <td>
                                                    <input type="time" class="form-control form-control-sm full-check-out" 
                                                           data-employee-id="{{ $employee->id }}"
                                                           value="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') : '' }}">
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm wider-select full-status" data-employee-id="{{ $employee->id }}">
                                                        <option value="present">حضور</option>
                                                        <option value="absent">غياب</option>
                                                        <option value="leave">إجازة بمرتب</option>
                                                        <option value="sick_leave">إجازة مرضية</option>
                                                        <option value="unpaid_leave">إجازة بدون مرتب</option>
                                                        <option value="on_mission">مهمة بالخارج</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm reason-input full-reason" 
                                                           data-employee-id="{{ $employee->id }}"
                                                           placeholder="سبب الإدخال (إجباري)">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @elseif ($selectedProject)
                            <div class="alert alert-info text-center">
                                لا يوجد موظفين مؤهلين للتسجيل في هذا التبويب.
                            </div>
                        @else
                            <div class="alert alert-info text-center">
                                يرجى اختيار مشروع لعرض الموظفين.
                            </div>
                        @endif
                    </div>

                    <!-- ========================================================== -->
                    <!-- التبويب الثاني: انصراف فقط -->
                    <!-- ========================================================== -->
                    <div class="tab-pane fade" id="checkout" role="tabpanel">
                        @if ($selectedProject && isset($checkOutEligibleEmployees) && $checkOutEligibleEmployees->isNotEmpty())
                            @if ($checkOutExcludedByLeave > 0 || $checkOutExcludedByHireDate > 0 || $checkOutExcludedByHasAlert > 0)
                                <div class="excluded-info no-print">
                                    <strong>📊 تقرير الاستبعاد:</strong>
                                    <ul>
                                        @if ($checkOutExcludedByLeave > 0)
                                            <li>🏖️ <strong>في إجازة:</strong> {{ $checkOutExcludedByLeave }} موظف</li>
                                        @endif
                                        @if ($checkOutExcludedByHireDate > 0)
                                            <li>📅 <strong>تاريخ التعيين:</strong> {{ $checkOutExcludedByHireDate }} موظف</li>
                                        @endif
                                        @if ($checkOutExcludedByHasAlert > 0)
                                            <li>🔔 <strong>له تنبيه مسجل:</strong> {{ $checkOutExcludedByHasAlert }} موظف</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                            <div class="quick-actions-card card border-primary mb-3 no-print">
                                <div class="card-header bg-primary text-white py-2">
                                    <h6 class="mb-0"><i class="fas fa-bolt"></i> تحويل سريع لجميع الموظفين</h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                                        <button type="button" class="btn btn-success btn-action apply-checkout" data-status="present">
                                            <i class="fas fa-check-circle"></i> حضور (انصراف)
                                        </button>
                                        <button type="button" class="btn btn-danger btn-action apply-checkout" data-status="absent">
                                            <i class="fas fa-times-circle"></i> غياب
                                        </button>
                                        <button type="button" class="btn btn-warning btn-action apply-checkout" data-status="early_leave">
                                            <i class="fas fa-running"></i> انصراف مبكر
                                        </button>
                                        <button type="button" class="btn btn-dark btn-action apply-to-checked-checkout">
                                            <i class="fas fa-user-check"></i> للمحددين فقط
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center checkout-table" id="checkoutTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center no-print"><input type="checkbox" class="select-all-checkout" checked></th>
                                            <th class="text-center">#</th>
                                            <th class="text-center">اسم الموظف</th>
                                            <th class="text-center">رقم الموظف</th>
                                            <th class="text-center">القسم</th>
                                            <th class="text-center">الشيفت</th>
                                            <th class="text-center">وقت الحضور (فعلي)</th>
                                            <th class="text-center">وقت الانصراف (مقترح)</th>
                                            <th class="text-center" style="width: 140px;">الحالة</th>
                                            <th class="text-center" style="width: 200px;">السبب <span class="text-danger">*</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($checkOutEligibleEmployees as $employee)
                                            <tr data-employee-id="{{ $employee->id }}" 
                                                data-check-out="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') : '' }}"
                                                data-actual-check-in="{{ $employee->today_attendance ? \Carbon\Carbon::parse($employee->today_attendance->check_in)->format('H:i') : '-' }}">
                                                <td class="no-print">
                                                    <input type="checkbox" class="select-employee-checkout" value="{{ $employee->id }}" checked>
                                                </td>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="employee-name-with-avatar">
                                                        @if($employee->photo)
                                                            <img src="{{ asset('public/storage/' . $employee->photo) }}" 
                                                                 class="employee-avatar no-print" 
                                                                 alt="{{ $employee->name }}"
                                                                 width="32" height="32">
                                                        @else
                                                            <img src="{{ asset('img/default-avatar.png') }}" 
                                                                 class="employee-avatar no-print" 
                                                                 alt="{{ $employee->name }}"
                                                                 width="32" height="32">
                                                        @endif
                                                        <span>{{ $employee->name }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ $employee->id ? 'EMP-' . $employee->id : '-' }}</td>
                                                <td>{{ $employee->department ? $employee->department->name : '-' }}</td>
                                                <td>{{ $employee->shift ? $employee->shift->name : '-' }}</td>
                                                <td>
                                                    {{ $employee->today_attendance ? \Carbon\Carbon::parse($employee->today_attendance->check_in)->format('H:i') : '-' }}
                                                </td>
                                                <td>
                                                    <input type="time" class="form-control form-control-sm checkout-time" 
                                                           data-employee-id="{{ $employee->id }}"
                                                           value="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') : '' }}">
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm wider-select checkout-status" data-employee-id="{{ $employee->id }}">
                                                        <option value="present">حضور (انصراف)</option>
                                                        <option value="absent">غياب</option>
                                                        <option value="early_leave">انصراف مبكر بدون بصمة</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm reason-input checkout-reason" 
                                                           data-employee-id="{{ $employee->id }}"
                                                           placeholder="سبب الإدخال (إجباري)">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @elseif ($selectedProject)
                            <div class="alert alert-info text-center">
                                لا يوجد موظفين مؤهلين للتسجيل في هذا التبويب.
                            </div>
                        @else
                            <div class="alert alert-info text-center">
                                يرجى اختيار مشروع لعرض الموظفين.
                            </div>
                        @endif
                    </div>

                    <!-- ========================================================== -->
                    <!-- التبويب الثالث: حضور فقط -->
                    <!-- ========================================================== -->
                    <div class="tab-pane fade" id="checkin" role="tabpanel">
                        @if ($selectedProject && isset($checkInEligibleEmployees) && $checkInEligibleEmployees->isNotEmpty())
                            @if ($checkInExcludedByLeave > 0 || $checkInExcludedByHireDate > 0 || $checkInExcludedByHasAlert > 0)
                                <div class="excluded-info no-print">
                                    <strong>📊 تقرير الاستبعاد:</strong>
                                    <ul>
                                        @if ($checkInExcludedByLeave > 0)
                                            <li>🏖️ <strong>في إجازة:</strong> {{ $checkInExcludedByLeave }} موظف</li>
                                        @endif
                                        @if ($checkInExcludedByHireDate > 0)
                                            <li>📅 <strong>تاريخ التعيين:</strong> {{ $checkInExcludedByHireDate }} موظف</li>
                                        @endif
                                        @if ($checkInExcludedByHasAlert > 0)
                                            <li>🔔 <strong>له تنبيه مسجل:</strong> {{ $checkInExcludedByHasAlert }} موظف</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                            <div class="quick-actions-card card border-primary mb-3 no-print">
                                <div class="card-header bg-primary text-white py-2">
                                    <h6 class="mb-0"><i class="fas fa-bolt"></i> تحويل سريع لجميع الموظفين</h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                                        <button type="button" class="btn btn-success btn-action apply-checkin" data-status="present">
                                            <i class="fas fa-check-circle"></i> حضور (انصراف)
                                        </button>
                                        <button type="button" class="btn btn-danger btn-action apply-checkin" data-status="absent">
                                            <i class="fas fa-times-circle"></i> غياب
                                        </button>
                                        <button type="button" class="btn btn-warning btn-action apply-checkin" data-status="late">
                                            <i class="fas fa-clock"></i> حضور متأخر
                                        </button>
                                        <button type="button" class="btn btn-dark btn-action apply-to-checked-checkin">
                                            <i class="fas fa-user-check"></i> للمحددين فقط
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center checkin-table" id="checkinTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center no-print"><input type="checkbox" class="select-all-checkin" checked></th>
                                            <th class="text-center">#</th>
                                            <th class="text-center">اسم الموظف</th>
                                            <th class="text-center">رقم الموظف</th>
                                            <th class="text-center">القسم</th>
                                            <th class="text-center">الشيفت</th>
                                            <th class="text-center">وقت الانصراف (فعلي)</th>
                                            <th class="text-center">وقت الحضور (مقترح)</th>
                                            <th class="text-center" style="width: 140px;">الحالة</th>
                                            <th class="text-center" style="width: 200px;">السبب <span class="text-danger">*</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($checkInEligibleEmployees as $employee)
                                            <tr data-employee-id="{{ $employee->id }}"
                                                data-check-in="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '' }}"
                                                data-actual-check-out="{{ $employee->today_attendance ? \Carbon\Carbon::parse($employee->today_attendance->check_out)->format('H:i') : '-' }}">
                                                <td class="no-print">
                                                    <input type="checkbox" class="select-employee-checkin" value="{{ $employee->id }}" checked>
                                                </td>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="employee-name-with-avatar">
                                                        @if($employee->photo)
                                                            <img src="{{ asset('public/storage/' . $employee->photo) }}" 
                                                                 class="employee-avatar no-print" 
                                                                 alt="{{ $employee->name }}"
                                                                 width="32" height="32">
                                                        @else
                                                            <img src="{{ asset('img/default-avatar.png') }}" 
                                                                 class="employee-avatar no-print" 
                                                                 alt="{{ $employee->name }}"
                                                                 width="32" height="32">
                                                        @endif
                                                        <span>{{ $employee->name }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ $employee->id ? 'EMP-' . $employee->id : '-' }}</td>
                                                <td>{{ $employee->department ? $employee->department->name : '-' }}</td>
                                                <td>{{ $employee->shift ? $employee->shift->name : '-' }}</td>
                                                <td>
                                                    {{ $employee->today_attendance ? \Carbon\Carbon::parse($employee->today_attendance->check_out)->format('H:i') : '-' }}
                                                </td>
                                                <td>
                                                    <input type="time" class="form-control form-control-sm checkin-time" 
                                                           data-employee-id="{{ $employee->id }}"
                                                           value="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '' }}">
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm wider-select checkin-status" data-employee-id="{{ $employee->id }}">
                                                        <option value="present">حضور (انصراف)</option>
                                                        <option value="absent">غياب</option>
                                                        <option value="late">حضور متاخر بدون بصمة</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm reason-input checkin-reason" 
                                                           data-employee-id="{{ $employee->id }}"
                                                           placeholder="سبب الإدخال (إجباري)">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @elseif ($selectedProject)
                            <div class="alert alert-info text-center">
                                لا يوجد موظفين مؤهلين للتسجيل في هذا التبويب.
                            </div>
                        @else
                            <div class="alert alert-info text-center">
                                يرجى اختيار مشروع لعرض الموظفين.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- ===== أزرار الإرسال ===== -->
                <div class="row mt-4 no-print">
                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-secondary px-4 me-2" onclick="resetPage()">
                            <i class="fas fa-times me-2"></i> إلغاء
                        </button>
                        
                        <!-- ✅ زر الطباعة العادية (نظام قديم - يعمل 100%) -->
                        <button type="button" class="btn btn-outline-secondary px-4 me-2" id="printTable">
                            🖨 طباعة التبويب الحالي
                        </button>

                        <!-- ✅ زر الطباعة التفصيلية (جديد) -->
                        <button type="button" class="btn btn-outline-primary px-4 me-2" id="printDetailed">
                            📄 طباعة تفصيلية (الحالة + السبب)
                        </button>
                        
                        <button type="button" class="btn btn-success px-4" id="saveAllAlerts">
                            <i class="fas fa-save me-2"></i> حفظ جميع التنبيهات
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== JS ===== -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<script>
$(document).ready(function () {
    // ===== تهيئة DataTables =====
    let fullTable = null;
    let checkoutTable = null;
    let checkinTable = null;

    const dtConfig = {
        "pageLength": 400,
        "lengthMenu": [10, 25, 50, 100, 400],
        "ordering": true,
        "info": true,
        "language": {
            "sProcessing": "جاري التحميل...",
            "sLengthMenu": "أظهر _MENU_ مدخل",
            "sZeroRecords": "لم يعثر على أية سجلات",
            "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
            "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
            "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
            "sSearch": "ابحث:",
            "oPaginate": {
                "sFirst": "الأول",
                "sPrevious": "السابق",
                "sNext": "التالي",
                "sLast": "الأخير"
            }
        }
    };

    if ($('#fullTable').length) {
        fullTable = $('#fullTable').DataTable(dtConfig);
        $('#fullCount').text(fullTable.rows().count());
    }
    if ($('#checkoutTable').length) {
        checkoutTable = $('#checkoutTable').DataTable(dtConfig);
        $('#checkoutCount').text(checkoutTable.rows().count());
    }
    if ($('#checkinTable').length) {
        checkinTable = $('#checkinTable').DataTable(dtConfig);
        $('#checkinCount').text(checkinTable.rows().count());
    }

    // ===== تحديث الصفحة =====
    function updatePage() {
        let date = $('#alertDate').val();
        let project = $('#projectSelect').val();
        let department = $('#departmentSelect').val();

        let url = '{{ route("daily-movement-alerts.create") }}?date=' + date;
        if (project && project !== 'all') {
            url += '&project=' + project;
        }
        if (department) {
            url += '&department=' + department;
        }
        window.location.href = url;
    }

    $('#alertDate').on('change', updatePage);
    $('#projectSelect').on('change', updatePage);
    $('#departmentSelect').on('change', updatePage);

    // ===== تحديد/إلغاء تحديد الكل =====
    $('.select-all-full').on('click', function () {
        $('.select-employee-full').prop('checked', $(this).prop('checked'));
    });
    $('.select-all-checkout').on('click', function () {
        $('.select-employee-checkout').prop('checked', $(this).prop('checked'));
    });
    $('.select-all-checkin').on('click', function () {
        $('.select-employee-checkin').prop('checked', $(this).prop('checked'));
    });

    // ===== تلوين الصفوف =====
    function colorizeRow(row, status) {
        row.removeClass('table-danger table-warning table-info table-secondary table-primary');
        if (status === 'absent') row.addClass('table-danger');
        else if (status === 'leave') row.addClass('table-warning');
        else if (status === 'sick_leave') row.addClass('table-info');
        else if (status === 'unpaid_leave') row.addClass('table-secondary');
        else if (status === 'on_mission') row.addClass('table-primary');
        else if (status === 'late') row.addClass('table-warning');
        else if (status === 'early_leave') row.addClass('table-warning');
    }

    $(document).on('change', '.full-status', function () {
        colorizeRow($(this).closest('tr'), $(this).val());
    });
    $(document).on('change', '.checkout-status', function () {
        colorizeRow($(this).closest('tr'), $(this).val());
    });
    $(document).on('change', '.checkin-status', function () {
        colorizeRow($(this).closest('tr'), $(this).val());
    });

    $('.full-status').each(function () {
        colorizeRow($(this).closest('tr'), $(this).val());
    });
    $('.checkout-status').each(function () {
        colorizeRow($(this).closest('tr'), $(this).val());
    });
    $('.checkin-status').each(function () {
        colorizeRow($(this).closest('tr'), $(this).val());
    });

    // ===== أزرار التحويل الجماعي =====
    let applyToCheckedFull = false;
    let applyToCheckedCheckout = false;
    let applyToCheckedCheckin = false;

    $('.apply-to-checked-full').on('click', function () {
        applyToCheckedFull = !applyToCheckedFull;
        $(this).toggleClass('active');
        Swal.fire({ icon: 'info', title: applyToCheckedFull ? '✅ وضع المحددين فقط مفعل' : '❌ وضع المحددين فقط معطل', timer: 1500, showConfirmButton: false, position: 'top' });
    });

    $('.apply-full').on('click', function () {
        let status = $(this).data('status');
        let count = 0;
        if (fullTable) {
            fullTable.rows({ search: 'applied' }).every(function () {
                let rowNode = $(this.node());
                if (applyToCheckedFull && !rowNode.find('.select-employee-full').prop('checked')) return;
                rowNode.find('.full-status').val(status);
                colorizeRow(rowNode.closest('tr'), status);
                count++;
            });
        }
        Swal.fire({ icon: 'success', title: 'تم التطبيق', text: `تم تحويل ${count} موظف`, timer: 1500, showConfirmButton: false, position: 'top-end', toast: true });
    });

    $('.apply-to-checked-checkout').on('click', function () {
        applyToCheckedCheckout = !applyToCheckedCheckout;
        $(this).toggleClass('active');
        Swal.fire({ icon: 'info', title: applyToCheckedCheckout ? '✅ وضع المحددين فقط مفعل' : '❌ وضع المحددين فقط معطل', timer: 1500, showConfirmButton: false, position: 'top' });
    });

    $('.apply-checkout').on('click', function () {
        let status = $(this).data('status');
        let count = 0;
        if (checkoutTable) {
            checkoutTable.rows({ search: 'applied' }).every(function () {
                let rowNode = $(this.node());
                if (applyToCheckedCheckout && !rowNode.find('.select-employee-checkout').prop('checked')) return;
                rowNode.find('.checkout-status').val(status);
                colorizeRow(rowNode.closest('tr'), status);
                count++;
            });
        }
        Swal.fire({ icon: 'success', title: 'تم التطبيق', text: `تم تحويل ${count} موظف`, timer: 1500, showConfirmButton: false, position: 'top-end', toast: true });
    });

    $('.apply-to-checked-checkin').on('click', function () {
        applyToCheckedCheckin = !applyToCheckedCheckin;
        $(this).toggleClass('active');
        Swal.fire({ icon: 'info', title: applyToCheckedCheckin ? '✅ وضع المحددين فقط مفعل' : '❌ وضع المحددين فقط معطل', timer: 1500, showConfirmButton: false, position: 'top' });
    });

    $('.apply-checkin').on('click', function () {
        let status = $(this).data('status');
        let count = 0;
        if (checkinTable) {
            checkinTable.rows({ search: 'applied' }).every(function () {
                let rowNode = $(this.node());
                if (applyToCheckedCheckin && !rowNode.find('.select-employee-checkin').prop('checked')) return;
                rowNode.find('.checkin-status').val(status);
                colorizeRow(rowNode.closest('tr'), status);
                count++;
            });
        }
        Swal.fire({ icon: 'success', title: 'تم التطبيق', text: `تم تحويل ${count} موظف`, timer: 1500, showConfirmButton: false, position: 'top-end', toast: true });
    });

    // ===== زر الحفظ =====
    $('#saveAllAlerts').off('click').on('click', function () {
        let date = $('#alertDate').val();
        if (!date) {
            Swal.fire('خطأ', 'يرجى تحديد تاريخ أولاً.', 'error');
            return;
        }

        let projectId = $('#projectSelect').val();
        if (!projectId) {
            Swal.fire('خطأ', 'يرجى اختيار مشروع.', 'error');
            return;
        }

        let fullData = [];
        let checkoutData = [];
        let checkinData = [];
        let missingReasons = [];

        $('#fullTable tbody tr').each(function() {
            let $row = $(this);
            if (!$row.find('.select-employee-full').prop('checked')) return;
            let employeeId = $row.find('.select-employee-full').val();
            if (!employeeId) return;

            let status = $row.find('.full-status').val();
            let reason = $row.find('.full-reason').val().trim();

            if (status !== 'absent' && !reason) {
                missingReasons.push('(حضور وانصراف) ' + $row.find('td:eq(2)').text().trim());
                $row.find('.full-reason').addClass('required-missing');
                return;
            }
            $row.find('.full-reason').removeClass('required-missing');

            fullData.push({
                id: employeeId,
                status: status,
                check_in: $row.find('.full-check-in').val() || null,
                check_out: $row.find('.full-check-out').val() || null,
                notes: reason || null
            });
        });

        $('#checkoutTable tbody tr').each(function() {
            let $row = $(this);
            if (!$row.find('.select-employee-checkout').prop('checked')) return;
            let employeeId = $row.find('.select-employee-checkout').val();
            if (!employeeId) return;

            let status = $row.find('.checkout-status').val();
            let reason = $row.find('.checkout-reason').val().trim();

            if (status !== 'absent' && !reason) {
                missingReasons.push('(انصراف فقط) ' + $row.find('td:eq(2)').text().trim());
                $row.find('.checkout-reason').addClass('required-missing');
                return;
            }
            $row.find('.checkout-reason').removeClass('required-missing');

            checkoutData.push({
                id: employeeId,
                status: status,
                check_in: null,
                check_out: $row.find('.checkout-time').val() || null,
                notes: reason || null
            });
        });

        $('#checkinTable tbody tr').each(function() {
            let $row = $(this);
            if (!$row.find('.select-employee-checkin').prop('checked')) return;
            let employeeId = $row.find('.select-employee-checkin').val();
            if (!employeeId) return;

            let status = $row.find('.checkin-status').val();
            let reason = $row.find('.checkin-reason').val().trim();

            if (status !== 'absent' && !reason) {
                missingReasons.push('(حضور فقط) ' + $row.find('td:eq(2)').text().trim());
                $row.find('.checkin-reason').addClass('required-missing');
                return;
            }
            $row.find('.checkin-reason').removeClass('required-missing');

            checkinData.push({
                id: employeeId,
                status: status,
                check_in: $row.find('.checkin-time').val() || null,
                check_out: null,
                notes: reason || null
            });
        });

        if (missingReasons.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'سبب الإدخال مطلوب',
                html: `<div style="text-align:right;direction:rtl;">
                       <p>يجب إدخال سبب للتنبيهات التالية (ما عدا الغياب):</p>
                       <ul style="max-height:200px;overflow-y:auto;">
                           ${missingReasons.map(n => `<li>${n}</li>`).join('')}
                       </ul>
                       </div>`,
                confirmButtonText: 'حسناً'
            });
            return;
        }

        if (fullData.length === 0 && checkoutData.length === 0 && checkinData.length === 0) {
            Swal.fire('تحذير', 'لم يتم اختيار أي موظف للحفظ.', 'warning');
            return;
        }

        let summaryHtml = `
            <div dir="rtl" style="text-align: right;">
                <p><strong>📊 ملخص التنبيهات لتاريخ ${date}:</strong></p>
                <div style="margin: 10px 0; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                    <p>📌 حضور وانصراف: <strong>${fullData.length}</strong> موظف</p>
                    <p>🚪 انصراف فقط: <strong>${checkoutData.length}</strong> موظف</p>
                    <p>🚪 حضور فقط: <strong>${checkinData.length}</strong> موظف</p>
                    <hr>
                    <p><strong>الإجمالي: ${fullData.length + checkoutData.length + checkinData.length}</strong> تنبيه</p>
                </div>
            </div>
        `;

        Swal.fire({
            title: 'تأكيد الحفظ',
            html: summaryHtml,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'نعم، احفظ الكل',
            cancelButtonText: 'إلغاء',
            confirmButtonColor: '#198754',
            width: '600px'
        }).then((result) => {
            if (!result.isConfirmed) return;

            Swal.fire({
                title: 'جاري الحفظ...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            let promises = [];
            if (fullData.length > 0) promises.push(saveAlertType(date, 'full', fullData));
            if (checkoutData.length > 0) promises.push(saveAlertType(date, 'check_out', checkoutData));
            if (checkinData.length > 0) promises.push(saveAlertType(date, 'check_in', checkinData));

            Promise.all(promises)
                .then((results) => {
                    let totalSaved = results.reduce((sum, r) => sum + (r.count || 0), 0);
                    let allErrors = results.flatMap(r => r.errors || []);
                    
                    let msg = `✅ تم حفظ ${totalSaved} تنبيه بنجاح.`;
                    if (allErrors.length > 0) {
                        msg += '<br><br>⚠️ الأخطاء:<br>' + allErrors.join('<br>');
                    }
                    
                    Swal.fire({
                        title: '✅ تم الحفظ',
                        html: msg,
                        icon: 'success',
                        confirmButtonText: 'تم'
                    }).then(() => {
                        location.reload();
                    });
                })
                .catch((error) => {
                    console.error('❌ خطأ في الحفظ:', error);
                    Swal.fire('خطأ', 'حدث خطأ أثناء حفظ التنبيهات: ' + error, 'error');
                });
        });
    });

    // ===== دالة حفظ نوع التنبيه =====
    function saveAlertType(date, alertType, data) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '{{ route("daily-movement-alerts.store") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    date: date,
                    alert_type: alertType,
                    employees_data: data
                },
                success: function (response) {
                    resolve({
                        count: response.count || data.length,
                        errors: response.errors || []
                    });
                },
                error: function (xhr) {
                    let msg = 'حدث خطأ في حفظ ' + alertType;
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    reject(msg);
                }
            });
        });
    }

    // ================================================================
    // ✅ زر الطباعة العادية (نموذج توقيع) - يعمل 100% مثل النظام القديم
    // ================================================================
    $('#printTable').on('click', function () {
        // 1. تحديد التبويب النشط
        let activeTab = $('.tab-pane.active');
        if (activeTab.length === 0) {
            Swal.fire('تحذير', 'لا يوجد تبويب نشط.', 'info');
            return;
        }

        // 2. تحديد الجدول داخل التبويب
        let $table = activeTab.find('table');
        if ($table.length === 0) {
            Swal.fire('تحذير', 'لا يوجد جدول في التبويب الحالي. تأكد من اختيار المشروع أولاً.', 'info');
            return;
        }

        let tableId = $table.attr('id');
        let allRows = $table.find('tbody tr');
        
        if (allRows.length === 0) {
            Swal.fire('تحذير', 'لا يوجد موظفين في التبويب الحالي للطباعة.', 'info');
            return;
        }

        // 3. تحديد نوع التبويب
        let tabType = '';
        let tabName = '';
        if (tableId === 'fullTable') { tabType = 'full'; tabName = 'حضور وانصراف'; }
        else if (tableId === 'checkoutTable') { tabType = 'checkout'; tabName = 'انصراف فقط'; }
        else if (tableId === 'checkinTable') { tabType = 'checkin'; tabName = 'حضور فقط'; }
        else {
            Swal.fire('تحذير', 'نوع الجدول غير معروف.', 'info');
            return;
        }

        // 4. جمع الصفوف المحددة
        let selectorMap = {
            'full': '.select-employee-full',
            'checkout': '.select-employee-checkout',
            'checkin': '.select-employee-checkin'
        };
        let selector = selectorMap[tabType];
        let selectedRows = [];
        
        allRows.each(function() {
            let $row = $(this);
            if ($row.find(selector).prop('checked')) {
                selectedRows.push($(this));
            }
        });

        if (selectedRows.length === 0) {
            allRows.each(function() { selectedRows.push($(this)); });
        }

        // 5. بيانات المشروع
        let projectName = $('#projectSelect option:selected').text() || 'غير محدد';
        let alertDate = $('#alertDate').val();

        // 6. بناء رؤوس الأعمدة
        let headers = '';
        if (tabType === 'full') {
            headers = `<tr>
                <th style="width:5%;">#</th>
                <th style="width:25%;">اسم الموظف</th>
                <th style="width:12%;">رقم الموظف</th>
                <th style="width:15%;">القسم</th>
                <th style="width:8%;">توقيع</th>
            </tr>`;
        } else if (tabType === 'checkout') {
            headers = `<tr>
                <th style="width:5%;">#</th>
                <th style="width:18%;">اسم الموظف</th>
                <th style="width:10%;">رقم الموظف</th>
                <th style="width:12%;">القسم</th>
                <th style="width:14%;">وقت الحضور الفعلي</th>
                <th style="width:14%;">وقت الانصراف</th>
                <th style="width:8%;">توقيع</th>
            </tr>`;
        } else if (tabType === 'checkin') {
            headers = `<tr>
                <th style="width:5%;">#</th>
                <th style="width:18%;">اسم الموظف</th>
                <th style="width:10%;">رقم الموظف</th>
                <th style="width:12%;">القسم</th>
                <th style="width:14%;">وقت الانصراف الفعلي</th>
                <th style="width:14%;">وقت الحضور</th>
                <th style="width:8%;">توقيع</th>
            </tr>`;
        }

        // 7. بناء الصفوف
        let rows = [];
        selectedRows.forEach(function($row, index) {
            let employeeName = $row.find('td:eq(2)').text().trim();
            let employeeNumber = $row.find('td:eq(3)').text().trim();
            let department = $row.find('td:eq(4)').text().trim();

            if (tabType === 'full') {
                rows.push(`<tr>
                    <td>${index + 1}</td>
                    <td style="text-align:right; font-weight:600;">${employeeName}</td>
                    <td>${employeeNumber}</td>
                    <td>${department}</td>
                    <td></td>
                </tr>`);
            } else if (tabType === 'checkout') {
                let actualCheckIn = $row.data('actual-check-in') || '-';
                rows.push(`<tr>
                    <td>${index + 1}</td>
                    <td style="text-align:right; font-weight:600;">${employeeName}</td>
                    <td>${employeeNumber}</td>
                    <td>${department}</td>
                    <td style="font-weight:600; color:#0d2840;">${actualCheckIn}</td>
                    <td style="border-bottom: 1px dashed #999; min-height: 30px;"></td>
                    <td></td>
                </tr>`);
            } else if (tabType === 'checkin') {
                let actualCheckOut = $row.data('actual-check-out') || '-';
                rows.push(`<tr>
                    <td>${index + 1}</td>
                    <td style="text-align:right; font-weight:600;">${employeeName}</td>
                    <td>${employeeNumber}</td>
                    <td>${department}</td>
                    <td style="font-weight:600; color:#0d2840;">${actualCheckOut}</td>
                    <td style="border-bottom: 1px dashed #999; min-height: 30px;"></td>
                    <td></td>
                </tr>`);
            }
        });

        let logoUrl = "{{ asset('/img/logoo.jpg') }}";
        let companyName = "{{ config('app.company_name') }}";

        // 8. فتح نافذة الطباعة
        let printWindow = window.open('', '_blank');
        if (!printWindow) {
            Swal.fire('تحذير', 'يرجى السماح بالنوافذ المنبثقة لطباعة التقرير.', 'warning');
            return;
        }
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>تنبيهات الحركة اليومية - ${tabName}</title>
                <style>
                    * { box-sizing: border-box; margin: 0; padding: 0; }
                    body { font-family: 'Segoe UI', Tahoma, sans-serif; direction: rtl; background: white; padding: 20px 30px; font-size: 13px; }
                    .print-header { text-align: center; border-bottom: 3px double #0d2840; padding-bottom: 15px; margin-bottom: 20px; }
                    .print-header .logo-img { width: 70px; margin: 0 auto 5px; display: block; }
                    .print-header .company-name { font-size: 20px; font-weight: 900; color: #0d2840; margin: 3px 0; }
                    .print-header .report-title { font-size: 17px; font-weight: 700; color: #1a5276; margin: 3px 0; }
                    .print-header .report-sub { font-size: 13px; color: #555; margin: 2px 0; }
                    .print-info-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 10px 12px; margin-bottom: 15px; }
                    .print-info-grid .info-item { text-align: center; font-size: 12px; }
                    .print-info-grid .info-item .label { font-weight: 600; color: #666; display: block; font-size: 11px; }
                    .print-info-grid .info-item .value { font-weight: 700; color: #0d2840; display: block; font-size: 13px; }
                    .print-table { width: 100%; border-collapse: collapse; margin-top: 5px; font-size: 12px; }
                    .print-table thead th { background: #0d2840; color: #fff; padding: 8px 5px; border: 1px solid #0d2840; text-align: center; font-weight: 700; font-size: 11px; }
                    .print-table tbody td { padding: 8px 5px; border: 1px solid #ddd; text-align: center; vertical-align: middle; }
                    .print-table tbody tr:nth-child(even) { background: #f8f9fa; }
                    .print-footer { text-align: center; font-size: 11px; color: #888; border-top: 1px solid #ddd; padding-top: 12px; margin-top: 20px; }
                    .print-footer .signature-area { display: flex; justify-content: space-between; margin-top: 15px; padding-top: 10px; border-top: 1px dashed #ccc; }
                    .print-footer .signature-area .sign-box { text-align: center; font-size: 12px; }
                    .print-footer .signature-area .sign-line { width: 150px; border-bottom: 1px solid #333; margin: 5px auto; height: 25px; }
                    @page { margin: 1.5cm 1.8cm; size: A4 landscape; }
                    @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } .print-table thead th { background: #0d2840 !important; } }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <img src="${logoUrl}" alt="اللوجو" class="logo-img" onerror="this.style.display='none'">
                    <div class="company-name">${companyName}</div>
                    <div class="report-title">${tabName}</div>
                    <div class="report-sub">تقرير تنبيهات الحركة اليومية</div>
                </div>
                <div class="print-info-grid">
                    <div class="info-item"><span class="label">🏢 المشروع</span><span class="value">${projectName}</span></div>
                    <div class="info-item"><span class="label">📅 التاريخ</span><span class="value">${alertDate}</span></div>
                    <div class="info-item"><span class="label">👥 عدد الموظفين</span><span class="value">${rows.length}</span></div>
                    <div class="info-item"><span class="label">📋 نوع التقرير</span><span class="value">${tabName}</span></div>
                </div>
                <table class="print-table">
                    <thead>${headers}</thead>
                    <tbody>${rows.join('')}</tbody>
                </table>
                <div class="print-footer">
                    <div>تم الطباعة بتاريخ: ${new Date().toLocaleDateString('ar-SA')} - الساعة: ${new Date().toLocaleTimeString('ar-SA')}</div>
                    <div style="margin-top: 10px; font-size: 12px; color: #333;">
                        <strong>ملاحظات:</strong>
                        <div style="border: 1px solid #ddd; border-radius: 5px; padding: 10px; margin-top: 5px; min-height: 60px; text-align: right;"></div>
                    </div>
                    <div class="signature-area">
                        <div class="sign-box"><div>إعداد</div><div class="sign-line"></div><div>الاسم: .................</div><div>التاريخ: .................</div></div>
                        <div class="sign-box"><div>مراجعة</div><div class="sign-line"></div><div>الاسم: .................</div><div>التاريخ: .................</div></div>
                        <div class="sign-box"><div>اعتماد</div><div class="sign-line"></div><div>الاسم: .................</div><div>التاريخ: .................</div></div>
                    </div>
                </div>
                <script>
                    window.onload = function() { window.print(); setTimeout(function() { window.close(); }, 800); };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    });

    // ===== زر الطباعة التفصيلية =====
    $('#printDetailed').on('click', function () {
        let date = $('#alertDate').val();
        let projectId = $('#projectSelect').val();
        
        if (!date || !projectId) {
            Swal.fire('تحذير', 'يرجى تحديد التاريخ والمشروع أولاً.', 'info');
            return;
        }

        let allData = [];
        let tabNames = { 'full': 'حضور وانصراف', 'check_out': 'انصراف فقط', 'check_in': 'حضور فقط' };

        $('#fullTable tbody tr').each(function() {
            let $row = $(this);
            if (!$row.find('.select-employee-full').prop('checked')) return;
            let empId = $row.find('.select-employee-full').val();
            if (!empId) return;
            allData.push({
                tab: 'full',
                name: $row.find('td:eq(2)').text().trim(),
                empNo: $row.find('td:eq(3)').text().trim(),
                dept: $row.find('td:eq(4)').text().trim(),
                checkIn: $row.find('.full-check-in').val() || '-',
                checkOut: $row.find('.full-check-out').val() || '-',
                status: $row.find('.full-status option:selected').text(),
                reason: $row.find('.full-reason').val().trim() || '-'
            });
        });

        $('#checkoutTable tbody tr').each(function() {
            let $row = $(this);
            if (!$row.find('.select-employee-checkout').prop('checked')) return;
            let empId = $row.find('.select-employee-checkout').val();
            if (!empId) return;
            allData.push({
                tab: 'check_out',
                name: $row.find('td:eq(2)').text().trim(),
                empNo: $row.find('td:eq(3)').text().trim(),
                dept: $row.find('td:eq(4)').text().trim(),
                checkIn: $row.data('actual-check-in') || '-',
                checkOut: $row.find('.checkout-time').val() || '-',
                status: $row.find('.checkout-status option:selected').text(),
                reason: $row.find('.checkout-reason').val().trim() || '-'
            });
        });

        $('#checkinTable tbody tr').each(function() {
            let $row = $(this);
            if (!$row.find('.select-employee-checkin').prop('checked')) return;
            let empId = $row.find('.select-employee-checkin').val();
            if (!empId) return;
            allData.push({
                tab: 'check_in',
                name: $row.find('td:eq(2)').text().trim(),
                empNo: $row.find('td:eq(3)').text().trim(),
                dept: $row.find('td:eq(4)').text().trim(),
                checkIn: $row.find('.checkin-time').val() || '-',
                checkOut: $row.data('actual-check-out') || '-',
                status: $row.find('.checkin-status option:selected').text(),
                reason: $row.find('.checkin-reason').val().trim() || '-'
            });
        });

        if (allData.length === 0) {
            Swal.fire('تحذير', 'لا يوجد بيانات للطباعة.', 'info');
            return;
        }

        let projectName = $('#projectSelect option:selected').text();
        let deptName = $('#departmentSelect option:selected').text() || 'الكل';
        let logoUrl = "{{ asset('/img/logoo.jpg') }}";
        let companyName = "{{ config('app.company_name') }}";

        let rows = allData.map((d, i) => `
            <tr>
                <td>${i + 1}</td>
                <td style="text-align:right; font-weight:600;">${d.name}</td>
                <td>${d.empNo}</td>
                <td>${d.dept}</td>
                <td>${tabNames[d.tab]}</td>
                <td>${d.status}</td>
                <td>${d.checkIn}</td>
                <td>${d.checkOut}</td>
                <td style="text-align:right; font-size:11px;">${d.reason}</td>
            </tr>
        `).join('');

        let printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>تقرير تفصيلي - تنبيهات الحركة اليومية</title>
                <style>
                    * { box-sizing: border-box; margin: 0; padding: 0; }
                    body { font-family: 'Segoe UI', Tahoma, sans-serif; direction: rtl; padding: 20px; font-size: 12px; }
                    .header { text-align: center; border-bottom: 3px double #0d2840; padding-bottom: 12px; margin-bottom: 15px; }
                    .header .logo { width: 70px; display: block; margin: 0 auto 5px; }
                    .header .company { font-size: 20px; font-weight: 900; color: #0d2840; }
                    .header .title { font-size: 16px; font-weight: 700; color: #1a5276; margin-top: 3px; }
                    .info-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 10px; margin-bottom: 12px; }
                    .info-grid div { text-align: center; }
                    .info-grid .label { font-size: 11px; color: #666; display: block; }
                    .info-grid .value { font-size: 13px; font-weight: 700; color: #0d2840; }
                    table { width: 100%; border-collapse: collapse; font-size: 11px; }
                    thead th { background: #0d2840; color: #fff; padding: 7px 4px; border: 1px solid #0d2840; text-align: center; font-weight: 700; }
                    tbody td { padding: 6px 4px; border: 1px solid #ddd; text-align: center; vertical-align: middle; }
                    tbody tr:nth-child(even) { background: #f8f9fa; }
                    .footer { text-align: center; font-size: 10px; color: #888; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 15px; }
                    @page { margin: 1.2cm; size: A4 landscape; }
                    @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
                </style>
            </head>
            <body>
                <div class="header">
                    <img src="${logoUrl}" class="logo" onerror="this.style.display='none'">
                    <div class="company">${companyName}</div>
                    <div class="title">تقرير تفصيلي - تنبيهات الحركة اليومية</div>
                </div>
                <div class="info-grid">
                    <div><span class="label">🏢 المشروع</span><span class="value">${projectName}</span></div>
                    <div><span class="label">🏛️ القسم</span><span class="value">${deptName}</span></div>
                    <div><span class="label">📅 التاريخ</span><span class="value">${date}</span></div>
                    <div><span class="label">👥 عدد التنبيهات</span><span class="value">${allData.length}</span></div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width:3%;">#</th>
                            <th style="width:15%;">اسم الموظف</th>
                            <th style="width:9%;">رقم الموظف</th>
                            <th style="width:10%;">القسم</th>
                            <th style="width:10%;">نوع التنبيه</th>
                            <th style="width:11%;">الحالة</th>
                            <th style="width:8%;">حضور</th>
                            <th style="width:8%;">انصراف</th>
                            <th style="width:26%;">السبب</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
                <div class="footer">
                    تم الطباعة بتاريخ: ${new Date().toLocaleDateString('ar-SA')} - الساعة: ${new Date().toLocaleTimeString('ar-SA')}
                </div>
                <script>
                    window.onload = function() { window.print(); setTimeout(() => window.close(), 800); };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    });

    // ===== إعادة تعيين الصفحة =====
    window.resetPage = function() {
        if (confirm('هل تريد إلغاء جميع التغييرات؟')) {
            location.reload();
        }
    };
});
</script>
@endsection