@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('title', 'تسجيل خصم أو مكافأة')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <style>
        .card-modern {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: visible;
        }
        
        .card-modern:hover {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }
        
        .employee-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 25px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .info-item {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 12px 20px;
            border-radius: 12px;
        }
        
        .info-label {
            font-size: 12px;
            opacity: 0.8;
            display: block;
        }
        
        .info-value {
            font-size: 18px;
            font-weight: bold;
            display: block;
            margin-top: 5px;
        }
        
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table-custom thead th {
            background: #f8f9fa;
            padding: 15px;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .table-custom tbody tr {
            transition: background 0.2s;
        }
        
        .table-custom tbody tr:hover {
            background: #f8f9fa;
        }
        
        .table-custom td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .btn-print {
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            padding: 6px 12px;
            border-radius: 8px;
        }
        
        .btn-print:hover {
            background: #e9ecef;
            transform: scale(1.05);
        }
        
        @media print {
            body * {
                visibility: hidden;
            }
            #print-area, #print-area * {
                visibility: visible;
            }
            #print-area {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                background: white;
                padding: 20px;
                z-index: 99999;
            }
            .no-print {
                display: none !important;
            }
        }
        
        .print-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            font-family: 'Segoe UI', 'Tahoma', sans-serif;
        }
        
        .print-header {
            text-align: center;
            padding: 30px 20px;
            border-bottom: 3px solid #667eea;
            margin-bottom: 30px;
        }
        
        .print-logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        
        .print-company-name {
            font-size: 28px;
            font-weight: bold;
            color: #2d3748;
            margin: 10px 0;
        }
        
        .print-doc-title {
            font-size: 22px;
            color: #667eea;
            margin: 10px 0;
        }
        
        .print-employee-box {
            background: #f7fafc;
            border-right: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
        }
        
        .print-details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        
        .print-detail-card {
            background: #f7fafc;
            padding: 15px;
            border-radius: 10px;
        }
        
        .print-label {
            font-size: 12px;
            color: #718096;
            display: block;
            margin-bottom: 5px;
        }
        
        .print-value {
            font-size: 16px;
            font-weight: bold;
            color: #2d3748;
        }
        
        .print-amount-large {
            text-align: center;
            padding: 25px;
            margin: 20px 0;
            border-radius: 15px;
            font-size: 28px;
            font-weight: bold;
        }
        
        .print-signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px dashed #cbd5e0;
        }
        
        .signature-item {
            text-align: center;
            width: 30%;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 50px;
            padding-top: 10px;
        }
        
        .print-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #718096;
        }
        
        .bg-penalty {
            background: linear-gradient(135deg, #f56565 0%, #c53030 100%);
            color: white;
        }
        
        .bg-bonus {
            background: linear-gradient(135deg, #48bb78 0%, #276749 100%);
            color: white;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        .form-text-info {
            font-size: 12px;
            color: #0d6efd;
            margin-top: 5px;
        }
        
        .form-text-warning {
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
        }
        .filters-panel .form-label {
            display: block;
            width: 100%;
            text-align: center;
        }
        .filters-panel .form-select,
        .filters-panel .form-control {
            height: 46px;
            border-radius: 12px;
            font-weight: 700;
            text-align: center;
            text-align-last: center;
        }
        .select2-dropdown { z-index: 2000 !important; }
        .dir-select2-dropdown {
            border: 0 !important;
            border-radius: 14px !important;
            box-shadow: 0 18px 40px rgba(15, 61, 110, .18) !important;
            z-index: 2000 !important;
        }
        .dir-select2-dropdown .select2-search--dropdown {
            padding: 10px;
            background: linear-gradient(90deg, #f0f7ff, #e8fbf6);
        }
        .dir-select2-dropdown .select2-search__field {
            border: 1px solid #cfe0ee !important;
            border-radius: 10px !important;
            padding: 8px 12px !important;
            text-align: center;
        }
        .dir-select2-dropdown .select2-results__option {
            padding: 5px 12px;
            text-align: center !important;
        }
        .dir-select2-dropdown .select2-results__option--highlighted {
            background: linear-gradient(135deg, #0f3d6e, #0f766e) !important;
            color: #fff !important;
        }
        .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-name,
        .dir-select2-dropdown .select2-results__option--highlighted .att-center-opt {
            color: #fff !important;
        }
        .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-avatar { background: rgba(255,255,255,.2); }
        .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-job {
            background: rgba(255,255,255,.18);
            color: #ffedd5;
            border-color: rgba(255,255,255,.35);
        }
        .select2-container--default .dir-select2-selection {
            height: 46px !important;
            border: 1px solid #cfd8e3 !important;
            border-radius: 12px !important;
        }
        .select2-container--default .dir-select2-selection .select2-selection__rendered {
            line-height: 44px !important;
            text-align: center !important;
            padding-right: 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .dir-opt {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 26px;
        }
        .dir-opt-avatar {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0f3d6e, #1d6f9c);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .78rem;
            flex-shrink: 0;
        }
        .dir-opt-name { font-weight: 700; color: #0f3d6e; line-height: 1.3; }
        .dir-opt-job {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fdba74;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: .75rem;
            font-weight: 800;
            white-space: nowrap;
        }
        .dir-select2-selection .dir-opt { min-height: 28px; }
        .dir-select2-selection .dir-opt-avatar { width: 26px; height: 26px; border-radius: 8px; font-size: .7rem; }
        .att-center-opt {
            display: block;
            width: 100%;
            text-align: center !important;
        }
    </style>

    @can('عرض المرتبات')
    <div class="container-fluid py-4">
        <div class="card-modern mb-4">
            <div class="alert bg-dark text-white text-center mb-0" style="border-radius: 20px 20px 0 0;">
                <h4 class="mb-0"><i class="fas fa-plus-minus me-2"></i>تسجيل خصم أو مكافأة</h4>
            </div>
            <div class="p-3 text-center border-bottom">
                <a href="{{ route('payroll.end-of-service-reward') }}"
                   class="btn btn-warning px-4 py-2 shadow-sm">
                    <i class="fas fa-gift fa-lg me-2"></i>
                    <span class="fw-bold">مكافأة نهاية الخدمة</span>
                    <small class="d-block text-dark opacity-75" style="font-size: 11px;">تسجيل مكافآت نهاية الخدمة</small>
                </a>
                <a href="{{ route('general-deductions.index') }}"
                   class="btn btn-info px-4 py-2 shadow-sm">
                    <i class="fas fa-chart-line fa-lg me-2"></i>
                    <span class="fw-bold">الخصومات العامة</span>
                    <small class="d-block text-dark opacity-75" style="font-size: 11px;">إدارة الخصومات العامة</small>
                </a>
            </div>
            <div class="p-4 filters-panel">
                <form method="GET" action="{{ route('payroll.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-project-diagram me-1"></i>المشروع
                        </label>
                        <select name="project_id" id="project_id" class="form-select">
                            <option value="">-- اختر المشروع --</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ (string) ($selectedProjectId ?? '') === (string) $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-user me-1"></i>الموظف
                        </label>
                        <select name="employee_id" id="employee_id" class="form-select">
                            <option value="">-- اختر الموظف --</option>
                            @foreach ($employees as $employee)
                                <option
                                    value="{{ $employee->id }}"
                                    data-employee-id="{{ $employee->id }}"
                                    data-job-number="EMP-{{ $employee->id }}"
                                    data-project-id="{{ $employee->project_id }}"
                                    data-base-salary="{{ $employee->base_salary }}"
                                    data-shift-hours="{{ $employee->shift ? $employee->shift->hours : '' }}"
                                    data-hire-date="{{ $employee->hire_date ? Carbon::parse($employee->hire_date)->format('Y-m-d') : '' }}"
                                    data-currency="{{ $employee->currency }}"
                                    data-department="{{ $employee->department ? $employee->department->name : '' }}"
                                    data-project="{{ $employee->project ? $employee->project->name : '' }}"
                                    data-is-active="{{ $employee->is_active }}"
                                    {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}
                                >
                                    {{ $employee->name }}
                                    ({{ $employee->department ? $employee->department->name : 'بدون قسم' }})
                                    [EMP-{{ $employee->id }}]
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar me-1"></i>الشهر
                        </label>
                        <input type="text" class="form-control date-picker" id="month" name="month"
                            value="{{ $month }}" placeholder="YYYY-MM" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-search me-2"></i>بحث
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if($selectedEmployeeData)
        <div class="employee-header fade-in">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-user-circle me-2"></i>{{ $selectedEmployeeData['employee_name'] }}
                </h3>
                <span class="badge bg-light text-dark px-3 py-2">
                    <i class="fas {{ $selectedEmployeeData['is_active'] ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }} me-1"></i>
                    {{ $selectedEmployeeData['is_active'] ? 'نشط' : 'غير نشط' }}
                </span>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">القسم</span>
                    <span class="info-value">{{ $selectedEmployeeData['department_name'] ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">المشروع</span>
                    <span class="info-value">{{ $selectedEmployeeData['project_name'] ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">الراتب الأساسي</span>
                    <span class="info-value">{{ number_format($selectedEmployeeData['original_base_salary'], 2) }} {{ $selectedEmployeeData['currency'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">ساعات الشيفت</span>
                    <span class="info-value">{{ $selectedEmployeeData['shift_hours'] ?? 'غير محدد' }} ساعة</span>
                </div>
                <div class="info-item">
                    <span class="info-label">تاريخ التعيين</span>
                    <span class="info-value">{{ $selectedEmployeeData['hire_date'] ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">أيام الحضور</span>
                    <span class="info-value">{{ $selectedEmployeeData['working_days'] ?? 0 }} يوم</span>
                </div>
            </div>
        </div>

        @if(!(isset($isFinalized) && $isFinalized))
        <div class="d-flex justify-content-center gap-3 mb-4 no-print">
            <button class="btn btn-danger btn-lg px-5 py-3" data-bs-toggle="modal" data-bs-target="#addPenaltyModal">
                <i class="fas fa-minus-circle me-2"></i> إضافة خصم
            </button>
            <button class="btn btn-success btn-lg px-5 py-3" data-bs-toggle="modal" data-bs-target="#addBonusModal">
                <i class="fas fa-plus-circle me-2"></i> إضافة مكافأة
            </button>
        </div>
        @endif

        @if(!empty($selectedEmployeeData['penalties_details']) && count($selectedEmployeeData['penalties_details']) > 0)
        <div class="card-modern mb-4 fade-in">
            <div class="p-0">
                <div class="bg-danger text-white p-3 rounded-top d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-minus-circle me-2"></i>الخصومات ({{ count($selectedEmployeeData['penalties_details']) }})
                    </h5>
                    <button class="btn btn-light btn-sm" onclick="printAllPenaltiesDirect()">
                        <i class="fas fa-print me-1"></i> طباعة الكل
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="40%">سبب الخصم</th>
                                <th width="15%">عدد الأيام/الساعات</th>
                                <th width="15%">المبلغ</th>
                                <th width="15%">التاريخ</th>
                                <th width="10%" class="no-print"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($selectedEmployeeData['penalties_details'] as $index => $penalty)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $penalty['notes'] ?? $penalty['name'] ?? '-' }}</td>
                                <td>
                                    @if(isset($penalty['hours']))
                                        {{ $penalty['hours'] }} ساعات
                                    @elseif(isset($penalty['days']))
                                        {{ $penalty['days'] }} أيام
                                    @elseif(isset($penalty['percentage']))
                                        {{ $penalty['percentage'] }} يوم
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-danger fw-bold">{{ number_format($penalty['amount'], 2) }} {{ $selectedEmployeeData['currency'] }}</td>
                                <td>{{ Carbon::parse($penalty['applied_date'])->format('Y-m-d') }}</td>
                                <td class="no-print">
                                    <button class="btn-print" onclick="printPenaltyDirect({{ $index }})" title="طباعة الخصم">
                                        <i class="fas fa-print fa-lg text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #f8f9fa; font-weight: bold;">
                            <tr>
                                <td colspan="3">الإجمالي</td>
                                <td class="text-danger">{{ number_format($selectedEmployeeData['total_penalties'], 2) }} {{ $selectedEmployeeData['currency'] }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        @endif

        @if(!empty($selectedEmployeeData['bonuses_details']) && count($selectedEmployeeData['bonuses_details']) > 0)
        <div class="card-modern mb-4 fade-in">
            <div class="p-0">
                <div class="bg-success text-white p-3 rounded-top d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>المكافآت ({{ count($selectedEmployeeData['bonuses_details']) }})
                    </h5>
                    <button class="btn btn-light btn-sm" onclick="printAllBonusesDirect()">
                        <i class="fas fa-print me-1"></i> طباعة الكل
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="40%">سبب المكافأة</th>
                                <th width="15%">عدد الأيام/الساعات</th>
                                <th width="15%">المبلغ</th>
                                <th width="15%">التاريخ</th>
                                <th width="10%" class="no-print"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($selectedEmployeeData['bonuses_details'] as $index => $bonus)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $bonus['notes'] ?? $bonus['name'] ?? '-' }}</td>
                                <td>
                                    @if(isset($bonus['hours']))
                                        {{ $bonus['hours'] }} ساعات
                                    @elseif(isset($bonus['days']))
                                        {{ $bonus['days'] }} أيام
                                    @elseif(isset($bonus['percentage']))
                                        {{ $bonus['percentage'] }} يوم
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-success fw-bold">{{ number_format($bonus['amount'], 2) }} {{ $selectedEmployeeData['currency'] }}</td>
                                <td>{{ Carbon::parse($bonus['applied_date'])->format('Y-m-d') }}</td>
                                <td class="no-print">
                                    <button class="btn-print" onclick="printBonusDirect({{ $index }})" title="طباعة المكافأة">
                                        <i class="fas fa-print fa-lg text-success"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #f8f9fa; font-weight: bold;">
                            <tr>
                                <td colspan="3">الإجمالي</td>
                                <td class="text-success">{{ number_format($selectedEmployeeData['total_bonuses'], 2) }} {{ $selectedEmployeeData['currency'] }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        @endif

        @else
        <div class="card-modern text-center py-5">
            <i class="fas fa-user-search fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">يرجى اختيار موظف</h4>
            <p class="text-muted">اختر موظفاً من القائمة أعلاه لعرض بياناته وإضافة خصومات أو مكافآت</p>
        </div>
        @endif
    </div>

    <!-- مودال إضافة خصم -->
    <div class="modal fade" id="addPenaltyModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-minus-circle me-2"></i>إضافة خصم</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('payroll.add_penalty') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="employee_id" id="penalty_employee_id">
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="base_salary" id="penalty_base_salary">
                        <input type="hidden" name="shift_hours" id="penalty_shift_hours">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">سبب الخصم</label>
                            <input type="text" class="form-control" name="notes" id="penaltyName" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">نوع الخصم</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="penalty_type" id="typePercentage" value="percentage" checked>
                                    <label class="form-check-label" for="typePercentage">عدد أيام</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="penalty_type" id="typeHourly" value="hourly_percentage">
                                    <label class="form-check-label" for="typeHourly">نسبة بالساعة</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="penalty_type" id="typeFixed" value="fixed">
                                    <label class="form-check-label" for="typeFixed">مبلغ ثابت</label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- قسم عدد الأيام (تم التعديل) -->
                        <div id="percentageSection">
                            <label class="form-label fw-bold">عدد الأيام</label>
                            <input type="number" class="form-control" name="percentage_days" id="penaltyDays" 
                                   step="0.5" min="0" max="30" value="1" required>
                            <div class="form-text-info">
                                <i class="fas fa-info-circle"></i> يمكن إدخال أي عدد من 0.5 إلى 30 يوم (مثال: 0.5 = نصف يوم، 1.5 = يوم ونصف)
                            </div>
                        </div>
                        
                        <div id="hourlySection" class="d-none">
                            <label class="form-label fw-bold">النسبة بالساعة</label>
                            <select class="form-select" name="hourly_percentage" id="penaltyHourlyPercentage">
                                <option value="0.25">ربع ساعة</option>
                                <option value="0.5">نصف ساعة</option>
                                <option value="1">ساعة</option>
                                <option value="1.5">ساعة ونصف</option>
                                <option value="2">ساعتين</option>
                            </select>
                            <label class="form-label fw-bold mt-2">عدد الساعات</label>
                            <input type="number" class="form-control" name="hours" id="penaltyHours" value="1" step="0.5">
                            <div class="mt-2 p-2 bg-light rounded">
                                <small>أجر الساعة: <strong id="penaltyHourlyRate">0.00</strong></small>
                            </div>
                        </div>
                        
                        <div id="fixedSection" class="d-none">
                            <label class="form-label fw-bold">المبلغ</label>
                            <input type="number" class="form-control" name="fixed_amount" id="penaltyAmount" step="0.01">
                        </div>
                        
                        <div class="mt-3 p-3 bg-danger bg-opacity-10 rounded text-center">
                            <h6>قيمة الخصم</h6>
                            <h3 class="text-danger" id="penaltyCalculatedAmount">0.00</h3>
                        </div>
                        
                        <div class="mt-3">
                            <label class="form-label fw-bold">تاريخ التطبيق</label>
                            <input type="date" class="form-control" name="applied_date" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-danger">حفظ الخصم</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- مودال إضافة مكافأة -->
    <div class="modal fade" id="addBonusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>إضافة مكافأة</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('payroll.add_bonus') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="employee_id" id="bonus_employee_id">
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="base_salary" id="bonus_base_salary">
                        <input type="hidden" name="shift_hours" id="bonus_shift_hours">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">سبب المكافأة</label>
                            <input type="text" class="form-control" name="notes" id="bonusName" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">نوع المكافأة</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bonus_type" id="typePercentBonus" value="percentage" checked>
                                    <label class="form-check-label" for="typePercentBonus">عدد أيام</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bonus_type" id="typeHourlyBonus" value="hourly_percentage">
                                    <label class="form-check-label" for="typeHourlyBonus">نسبة بالساعة</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bonus_type" id="typeFixedBonus" value="fixed">
                                    <label class="form-check-label" for="typeFixedBonus">مبلغ ثابت</label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- قسم عدد الأيام (تم التعديل) -->
                        <div id="percentBonusSection">
                            <label class="form-label fw-bold">عدد الأيام</label>
                            <input type="number" class="form-control" name="percentage_days" id="bonusDays" 
                                   step="0.5" min="0" max="30" value="1" required>
                            <div class="form-text-info">
                                <i class="fas fa-info-circle"></i> يمكن إدخال أي عدد من 0.5 إلى 30 يوم (مثال: 0.5 = نصف يوم، 1.5 = يوم ونصف)
                            </div>
                        </div>
                        
                        <div id="hourlyBonusSection" class="d-none">
                            <label class="form-label fw-bold">النسبة بالساعة</label>
                            <select class="form-select" name="hourly_percentage" id="bonusHourlyPercentage">
                                <option value="0.25">ربع ساعة</option>
                                <option value="0.5">نصف ساعة</option>
                                <option value="1">ساعة</option>
                                <option value="1.5">ساعة ونصف</option>
                                <option value="2">ساعتين</option>
                            </select>
                            <label class="form-label fw-bold mt-2">عدد الساعات</label>
                            <input type="number" class="form-control" name="hours" id="bonusHours" value="1" step="0.5">
                            <div class="mt-2 p-2 bg-light rounded">
                                <small>أجر الساعة: <strong id="bonusHourlyRate">0.00</strong></small>
                            </div>
                        </div>
                        
                        <div id="fixedBonusSection" class="d-none">
                            <label class="form-label fw-bold">المبلغ</label>
                            <input type="number" class="form-control" name="fixed_amount" id="bonusAmount" step="0.01">
                        </div>
                        
                        <div class="mt-3 p-3 bg-success bg-opacity-10 rounded text-center">
                            <h6>قيمة المكافأة</h6>
                            <h3 class="text-success" id="bonusCalculatedAmount">0.00</h3>
                        </div>
                        
                        <div class="mt-3">
                            <label class="form-label fw-bold">تاريخ التطبيق</label>
                            <input type="date" class="form-control" name="applied_date" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success">حفظ المكافأة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
(function bootPayrollFilters() {
    if (!window.jQuery || !jQuery.fn.select2) {
        window.addEventListener('load', bootPayrollFilters);
        return;
    }

    jQuery(function ($) {
    const $employeeSelect = $('#employee_id');
    const $projectSelect = $('#project_id');

    function selectedProjectId() {
        return String($projectSelect.val() || '');
    }

    function employeeMatchesProject($option) {
        const projectId = selectedProjectId();
        if (!projectId || !$option || !$option.length) {
            return false;
        }
        return String($option.attr('data-project-id') || '') === projectId;
    }

    function formatCentered(state) {
        return $('<span class="att-center-opt"></span>').text(state.text || '');
    }

    function formatEmployee(state) {
        if (!state.id) {
            return state.text;
        }
        const job = $(state.element).attr('data-job-number') || '';
        const $row = $('<span class="dir-opt"></span>');
        $row.append($('<span class="dir-opt-avatar"></span>').append($('<i class="fas fa-user"></i>')));
        $row.append($('<span class="dir-opt-name"></span>').text(state.text));
        if (job) {
            $row.append($('<span class="dir-opt-job"></span>').text(job));
        }
        return $row;
    }

    function initCentered($select, placeholder) {
        if ($select.hasClass('select2-hidden-accessible')) {
            try { $select.select2('destroy'); } catch (e) {}
        }
        $select.select2({
            placeholder: placeholder,
            allowClear: true,
            width: '100%',
            dir: 'rtl',
            dropdownParent: $(document.body),
            selectionCssClass: 'dir-select2-selection',
            dropdownCssClass: 'dir-select2-dropdown',
            templateResult: formatCentered,
            templateSelection: formatCentered,
            language: {
                noResults: function () { return 'لا توجد نتائج'; }
            }
        });
    }

    if ($employeeSelect.hasClass('select2-hidden-accessible')) {
        try { $employeeSelect.select2('destroy'); } catch (e) {}
    }

    $employeeSelect.select2({
        placeholder: 'اختر المشروع أولاً ثم الموظف',
        allowClear: true,
        width: '100%',
        dir: 'rtl',
        dropdownParent: $(document.body),
        selectionCssClass: 'dir-select2-selection',
        dropdownCssClass: 'dir-select2-dropdown',
        templateResult: formatEmployee,
        templateSelection: formatEmployee,
        matcher: function(params, data) {
            if (!data.id) {
                return data;
            }
            const $option = $(data.element);
            if (!employeeMatchesProject($option)) {
                return null;
            }
            if ($.trim(params.term) === '') {
                return data;
            }
            const term = params.term.toString().toLowerCase();
            const text = (data.text || '').toString().toLowerCase();
            const job = ($option.attr('data-job-number') || '').toString().toLowerCase();
            const empId = String(data.id);
            if (/^\d+$/.test(term) && empId === term) {
                return data;
            }
            return (text.indexOf(term) > -1 || job.indexOf(term) > -1) ? data : null;
        },
        language: {
            noResults: function () {
                return selectedProjectId() ? 'لا توجد نتائج' : 'اختر المشروع أولاً';
            }
        }
    });

    initCentered($projectSelect, 'اختر المشروع');

    $projectSelect.on('change', function() {
        const current = $employeeSelect.val();
        const $currentOption = $employeeSelect.find('option:selected');
        if (current && !employeeMatchesProject($currentOption)) {
            $employeeSelect.val(null).trigger('change');
        }
    });

    flatpickr('.date-picker', { 
        dateFormat: 'Y-m', 
        altFormat: 'F Y', 
        altInput: true, 
        defaultDate: "{{ $month }}", 
        maxDate: 'today' 
    });


        
        window.penaltiesData = @json($selectedEmployeeData['penalties_details'] ?? []);
        window.bonusesData = @json($selectedEmployeeData['bonuses_details'] ?? []);
        window.employeeInfo = {
            name: '{{ addslashes($selectedEmployeeData["employee_name"] ?? "") }}',
            department: '{{ addslashes($selectedEmployeeData["department_name"] ?? "") }}',
            project: '{{ addslashes($selectedEmployeeData["project_name"] ?? "") }}',
            currency: '{{ $selectedEmployeeData["currency"] ?? "LYD" }}',
            baseSalary: '{{ number_format($selectedEmployeeData["original_base_salary"] ?? 0, 2) }}',
            shiftHours: '{{ $selectedEmployeeData["shift_hours"] ?? "غير محدد" }}',
            hireDate: '{{ $selectedEmployeeData["hire_date"] ?? "-" }}',
            workingDays: '{{ $selectedEmployeeData["working_days"] ?? 0 }}'
        };
        window.companyName = '{{ config("app.company_name", "الشركة") }}';
        window.monthName = '{{ Carbon::parse($month)->translatedFormat("F Y") }}';
        
        function calculatePenalty() {
            const baseSalary = parseFloat($('#penalty_base_salary').val()) || 0;
            const shiftHours = parseFloat($('#penalty_shift_hours').val()) || 0;
            const type = $('input[name="penalty_type"]:checked').val();
            let amount = 0;
            
            if (type === 'percentage') {
                let days = parseFloat($('#penaltyDays').val()) || 0;
                if (days > 30) {
                    days = 30;
                    $('#penaltyDays').val(30);
                    alert('تم تعديل القيمة إلى الحد الأقصى المسموح (30 يوم)');
                }
                if (days < 0) days = 0;
                amount = (baseSalary / 30) * days;
            } else if (type === 'hourly_percentage' && shiftHours > 0) {
                const hourlyRate = baseSalary / (30 * shiftHours);
                const hourlyPercentage = parseFloat($('#penaltyHourlyPercentage').val()) || 0;
                const hours = parseFloat($('#penaltyHours').val()) || 0;
                amount = hourlyRate * hourlyPercentage * hours;
                $('#penaltyHourlyRate').text(hourlyRate.toFixed(2));
            } else if (type === 'fixed') {
                amount = parseFloat($('#penaltyAmount').val()) || 0;
            }
            
            $('#penaltyCalculatedAmount').text(amount.toFixed(2));
        }
        
        function calculateBonus() {
            const baseSalary = parseFloat($('#bonus_base_salary').val()) || 0;
            const shiftHours = parseFloat($('#bonus_shift_hours').val()) || 0;
            const type = $('input[name="bonus_type"]:checked').val();
            let amount = 0;
            
            if (type === 'percentage') {
                let days = parseFloat($('#bonusDays').val()) || 0;
                if (days > 30) {
                    days = 30;
                    $('#bonusDays').val(30);
                    alert('تم تعديل القيمة إلى الحد الأقصى المسموح (30 يوم)');
                }
                if (days < 0) days = 0;
                amount = (baseSalary / 30) * days;
            } else if (type === 'hourly_percentage' && shiftHours > 0) {
                const hourlyRate = baseSalary / (30 * shiftHours);
                const hourlyPercentage = parseFloat($('#bonusHourlyPercentage').val()) || 0;
                const hours = parseFloat($('#bonusHours').val()) || 0;
                amount = hourlyRate * hourlyPercentage * hours;
                $('#bonusHourlyRate').text(hourlyRate.toFixed(2));
            } else if (type === 'fixed') {
                amount = parseFloat($('#bonusAmount').val()) || 0;
            }
            
            $('#bonusCalculatedAmount').text(amount.toFixed(2));
        }
        
        function printContentDirect(html) {
            const printFrame = document.createElement('iframe');
            printFrame.style.position = 'absolute';
            printFrame.style.width = '0px';
            printFrame.style.height = '0px';
            printFrame.style.border = 'none';
            document.body.appendChild(printFrame);
            
            const frameDoc = printFrame.contentWindow.document;
            frameDoc.write(html);
            frameDoc.close();
            
            printFrame.contentWindow.focus();
            printFrame.contentWindow.print();
            
            setTimeout(() => {
                document.body.removeChild(printFrame);
            }, 1000);
        }
        
        function generatePrintHTML(title, type, item, isSingle = true) {
            const amount = isSingle ? (parseFloat(item.amount) || 0) : item.reduce((s, i) => s + (parseFloat(i.amount) || 0), 0);
            const itemsList = !isSingle ? item : [item];
            
            function formatDescription(itm) {
                let desc = itm.notes || itm.name || '-';
                
                if (itm.hours && itm.hourly_percentage) {
                    let percentText = '';
                    switch(parseFloat(itm.hourly_percentage)) {
                        case 0.25: percentText = 'ربع'; break;
                        case 0.5: percentText = 'نصف'; break;
                        case 1: percentText = 'كامل'; break;
                        case 1.5: percentText = 'واحد ونصف'; break;
                        case 2: percentText = 'ضعف'; break;
                        default: percentText = itm.hourly_percentage;
                    }
                    desc = `${desc} (${itm.hours} ساعات × ${percentText} أجر الساعة)`;
                }
                else if (itm.percentage) {
                    let daysText = itm.percentage;
                    desc = `${desc} (${daysText} يوم)`;
                }
                
                return desc;
            }
            
            let detailsHtml = '';
            if (!isSingle) {
                detailsHtml = `
                    <table style="width:100%; border-collapse: collapse; margin: 15px 0;">
                        <thead>
                            <tr style="background: #f0f0f0;">
                                <th style="border:1px solid #ddd; padding:8px; text-align:center; width:8%;">م</th>
                                <th style="border:1px solid #ddd; padding:8px; text-align:right;">البيان</th>
                                <th style="border:1px solid #ddd; padding:8px; text-align:center; width:20%;">المبلغ</th>
                                <th style="border:1px solid #ddd; padding:8px; text-align:center; width:15%;">التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${itemsList.map((itm, idx) => `
                                <tr>
                                    <td style="border:1px solid #ddd; padding:8px; text-align:center;">${idx + 1}</td>
                                    <td style="border:1px solid #ddd; padding:8px;">${formatDescription(itm)}</td>
                                    <td style="border:1px solid #ddd; padding:8px; text-align:center; font-weight:bold; color:${type === 'penalty' ? '#c53030' : '#276749'};">${(parseFloat(itm.amount) || 0).toFixed(2)}</td>
                                    <td style="border:1px solid #ddd; padding:8px; text-align:center;">${itm.applied_date}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `;
            } else {
                detailsHtml = `
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 15px 0;">
                        <div style="background: #f7fafc; padding: 12px; border-radius: 8px;">
                            <div style="font-size: 11px; color: #718096;">سبب ${type === 'penalty' ? 'الخصم' : 'المكافأة'}</div>
                            <div style="font-size: 14px; font-weight: bold; margin-top: 5px;">${formatDescription(item)}</div>
                        </div>
                        <div style="background: #f7fafc; padding: 12px; border-radius: 8px;">
                            <div style="font-size: 11px; color: #718096;">تاريخ التطبيق</div>
                            <div style="font-size: 14px; font-weight: bold; margin-top: 5px;">${item.applied_date}</div>
                        </div>
                    </div>
                `;
            }
            
            return `
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>${title}</title>
                <style>
                    * { margin: 0; padding: 0; box-sizing: border-box; }
                    body { 
                        font-family: 'Segoe UI', 'Tahoma', 'Noto Sans Arabic', sans-serif; 
                        margin: 0; 
                        padding: 15px; 
                        background: white; 
                        font-size: 13px;
                    }
                    .print-wrapper { 
                        max-width: 750px; 
                        margin: 0 auto; 
                        background: white;
                    }
                    .print-header { 
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 15px;
                        border-bottom: 2px solid #667eea;
                        margin-bottom: 15px;
                    }
                    .print-logo-section {
                        flex: 0 0 auto;
                    }
                    .print-logo {
                        width: 80px;
                        height: 80px;
                        object-fit: contain;
                    }
                    .print-title-section {
                        flex: 1;
                        text-align: center;
                    }
                    .print-company-name { 
                        font-size: 20px; 
                        font-weight: bold; 
                        color: #2d3748; 
                    }
                    .print-doc-title { 
                        font-size: 16px; 
                        color: #667eea; 
                        margin: 5px 0;
                    }
                    .print-meta {
                        font-size: 11px;
                        color: #718096;
                        margin-top: 5px;
                    }
                    .print-employee-box { 
                        background: #f7fafc; 
                        padding: 12px; 
                        border-radius: 8px; 
                        margin: 12px 0; 
                        border-right: 3px solid #667eea;
                    }
                    .employee-grid {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 10px;
                        margin-top: 8px;
                    }
                    .employee-item {
                        text-align: center;
                    }
                    .employee-label {
                        font-size: 10px;
                        color: #718096;
                        display: block;
                    }
                    .employee-value {
                        font-size: 13px;
                        font-weight: bold;
                        color: #2d3748;
                        margin-top: 3px;
                    }
                    .amount-box {
                        text-align: center;
                        padding: 12px;
                        margin: 12px 0;
                        border-radius: 10px;
                        background: ${type === 'penalty' ? '#fed7d7' : '#c6f6d5'};
                        border: 1px solid ${type === 'penalty' ? '#fc8181' : '#9ae6b4'};
                    }
                    .amount-label {
                        font-size: 11px;
                        color: ${type === 'penalty' ? '#9b2c2c' : '#22543d'};
                        display: block;
                    }
                    .amount-value {
                        font-size: 22px;
                        font-weight: bold;
                        color: ${type === 'penalty' ? '#c53030' : '#276749'};
                        margin-top: 5px;
                    }
                    .signatures {
                        display: flex;
                        justify-content: space-between;
                        margin-top: 25px;
                        padding-top: 15px;
                        border-top: 1px dashed #cbd5e0;
                    }
                    .signature-item {
                        text-align: center;
                        width: 30%;
                    }
                    .signature-title {
                        font-size: 10px;
                        color: #718096;
                        margin-bottom: 30px;
                    }
                    .signature-line {
                        border-top: 1px solid #000;
                        margin-top: 5px;
                        padding-top: 5px;
                        font-size: 11px;
                    }
                    .print-footer {
                        text-align: center;
                        margin-top: 15px;
                        padding-top: 10px;
                        border-top: 1px solid #e2e8f0;
                        font-size: 10px;
                        color: #a0aec0;
                    }
                    table {
                        font-size: 12px;
                    }
                    @media print {
                        body { padding: 0; margin: 0; }
                        .print-wrapper { margin: 0; max-width: 100%; }
                    }
                </style>
            </head>
            <body>
                <div class="print-wrapper">
                    <div class="print-header">
                        <div class="print-logo-section">
                            <img src="{{ asset('/img/logoo.jpg') }}" alt="logo" class="print-logo" onerror="this.style.display='none'">
                        </div>
                        <div class="print-title-section">
                            <div class="print-company-name">${window.companyName}</div>
                            <div class="print-doc-title">${title}</div>
                            <div class="print-meta">الشهر: ${window.monthName} | تاريخ الطباعة: ${new Date().toLocaleDateString('ar-EG')}</div>
                        </div>
                        <div class="print-logo-section" style="visibility: hidden;">
                        </div>
                    </div>
                    
                    <div class="print-employee-box">
                        <div class="employee-grid">
                            <div class="employee-item">
                                <span class="employee-label">الموظف</span>
                                <span class="employee-value">${window.employeeInfo.name}</span>
                            </div>
                            <div class="employee-item">
                                <span class="employee-label">القسم</span>
                                <span class="employee-value">${window.employeeInfo.department}</span>
                            </div>
                            <div class="employee-item">
                                <span class="employee-label">المشروع</span>
                                <span class="employee-value">${window.employeeInfo.project}</span>
                            </div>
                            <div class="employee-item">
                                <span class="employee-label">الراتب الأساسي</span>
                                <span class="employee-value">${window.employeeInfo.baseSalary} ${window.employeeInfo.currency}</span>
                            </div>
                        </div>
                    </div>
                    
                    ${detailsHtml}
                    
                    <div class="amount-box">
                        <span class="amount-label">${isSingle ? 'قيمة ' + (type === 'penalty' ? 'الخصم' : 'المكافأة') : 'الإجمالي'}</span>
                        <div class="amount-value">${amount.toFixed(2)} ${window.employeeInfo.currency}</div>
                    </div>
                    
                    <div class="signatures">
                        <div class="signature-item">
                            <div class="signature-title">الموظف</div>
                            <div class="signature-line">${window.employeeInfo.name}</div>
                        </div>
                        <div class="signature-item">
                            <div class="signature-title">المدير المباشر</div>
                            <div class="signature-line">................</div>
                        </div>
                        <div class="signature-item">
                            <div class="signature-title">إدارة الموارد البشرية</div>
                            <div class="signature-line">................</div>
                        </div>
                    </div>
                    
                    <div class="print-footer">
                        هذا المستند معتمد من إدارة الشركة
                    </div>
                </div>
            </body>
            </html>
            `;
        }
        
        window.printPenaltyDirect = function(index) {
            if (!window.penaltiesData[index]) return;
            const html = generatePrintHTML('إشعار خصم', 'penalty', window.penaltiesData[index], true);
            printContentDirect(html);
        };
        
        window.printBonusDirect = function(index) {
            if (!window.bonusesData[index]) return;
            const html = generatePrintHTML('إشعار مكافأة', 'bonus', window.bonusesData[index], true);
            printContentDirect(html);
        };
        
        window.printAllPenaltiesDirect = function() {
            if (!window.penaltiesData.length) return;
            const html = generatePrintHTML('تقرير جميع الخصومات', 'penalty', window.penaltiesData, false);
            printContentDirect(html);
        };
        
        window.printAllBonusesDirect = function() {
            if (!window.bonusesData.length) return;
            const html = generatePrintHTML('تقرير جميع المكافآت', 'bonus', window.bonusesData, false);
            printContentDirect(html);
        };
        
        $('#addPenaltyModal').on('show.bs.modal', function() {
            const selected = $('#employee_id option:selected');
            $('#penalty_employee_id').val(selected.val());
            $('#penalty_base_salary').val(selected.data('base-salary') || 0);
            $('#penalty_shift_hours').val(selected.data('shift-hours') || 0);
            $('#penaltyName').val('');
            $('#penaltyDays').val('1');
            $('#penaltyHourlyPercentage').val('1');
            $('#penaltyHours').val('1');
            $('#penaltyAmount').val('');
            $('#typePercentage').prop('checked', true);
            $('#percentageSection').removeClass('d-none');
            $('#hourlySection').addClass('d-none');
            $('#fixedSection').addClass('d-none');
            calculatePenalty();
        });
        
        $('#addBonusModal').on('show.bs.modal', function() {
            const selected = $('#employee_id option:selected');
            $('#bonus_employee_id').val(selected.val());
            $('#bonus_base_salary').val(selected.data('base-salary') || 0);
            $('#bonus_shift_hours').val(selected.data('shift-hours') || 0);
            $('#bonusName').val('');
            $('#bonusDays').val('1');
            $('#bonusHourlyPercentage').val('1');
            $('#bonusHours').val('1');
            $('#bonusAmount').val('');
            $('#typePercentBonus').prop('checked', true);
            $('#percentBonusSection').removeClass('d-none');
            $('#hourlyBonusSection').addClass('d-none');
            $('#fixedBonusSection').addClass('d-none');
            calculateBonus();
        });
        
        $('input[name="penalty_type"]').change(function() {
            const val = $(this).val();
            $('#percentageSection, #hourlySection, #fixedSection').addClass('d-none');
            if (val === 'percentage') $('#percentageSection').removeClass('d-none');
            else if (val === 'hourly_percentage') $('#hourlySection').removeClass('d-none');
            else if (val === 'fixed') $('#fixedSection').removeClass('d-none');
            calculatePenalty();
        });
        
        $('input[name="bonus_type"]').change(function() {
            const val = $(this).val();
            $('#percentBonusSection, #hourlyBonusSection, #fixedBonusSection').addClass('d-none');
            if (val === 'percentage') $('#percentBonusSection').removeClass('d-none');
            else if (val === 'hourly_percentage') $('#hourlyBonusSection').removeClass('d-none');
            else if (val === 'fixed') $('#fixedBonusSection').removeClass('d-none');
            calculateBonus();
        });
        
        $('#penaltyDays, #penaltyHourlyPercentage, #penaltyHours, #penaltyAmount').on('change input', calculatePenalty);
        $('#bonusDays, #bonusHourlyPercentage, #bonusHours, #bonusAmount').on('change input', calculateBonus);
        
        @if(session('success'))
            setTimeout(() => location.reload(), 1500);
        @endif
    });
})();
    </script>
@endsection