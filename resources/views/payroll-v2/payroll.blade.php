@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('title', 'تقرير المرتبات النسخة المعدلة')
@section('content')
    <!-- Libraries and Styles -->
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <style>
        .info-box {
            display: inline-block;
            padding: 8px 16px;
            font-weight: bold;
            border-radius: 8px;
            font-size: 1.25rem;
            border: 1px solid transparent;
            min-width: 100px;
        }

        /* ألوان مخصصة لكل نوع */
        
        .penalty-box {
            color: #dc3545;
            background-color: #f8d7da;
            border-color: #f5c2c7;
        }

        .bonus-box {
            color: #198754;
            background-color: #d1e7dd;
            border-color: #badbcc;
        }

        .neutral-box {
            color: #0d6efd;
            background-color: #e7f1ff;
            border-color: #b6daff;
        }

        /* General Styles */
        .card-shadow {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .card-shadow:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .section-lyd {
            background-color: #e6f3fa;
            border-radius: 8px;
        }

        .section-usd {
            background-color: #f0f9eb;
            border-radius: 8px;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 0.5rem;
        }

        .details-control {
            cursor: pointer;
        }

        .details-control i {
            transition: transform 0.3s ease;
        }

        .shown .details-control i {
            transform: rotate(45deg);
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 2px);
            padding: 0.375rem 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(2.25rem + 2px);
        }

        /* Ensure Noto Sans Arabic is loaded */
        @font-face {
            font-family: 'Noto Sans Arabic';
            src: url('https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;700&display=swap');
        }

        /* Print Styles */
        @media print {
            .no-print {
                display: none !important;
            }

            .print-section {
                display: block !important;
            }

            .company-logo {
                width: 100px;
                margin-bottom: 10px;
            }

            .report-header {
                text-align: center;
                margin-bottom: 20px;
            }

            .report-header h2 {
                font-size: 1.5rem;
                margin: 10px 0;
            }

            .report-header h4 {
                font-size: 1.2rem;
                margin: 5px 0;
            }

            .totals-table,
            .payroll-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }

            .totals-table th,
            .totals-table td,
            .payroll-table th,
            .payroll-table td {
                border: 1px solid #000;
                padding: 8px;
                text-align: center;
            }

            .total-row {
                font-weight: bold;
                background-color: #f0f0f0;
            }

            .report-footer {
                margin-top: 20px;
                text-align: left;
            }

            .signature {
                margin-top: 40px;
            }
        }

        .total-card {
            padding: 12px 20px;
            background-color: #f4f6f9;
            border: 1px solid #dcdcdc;
            border-radius: 8px;
            min-width: 200px;
            flex: 1 1 calc(33.33% - 30px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            font-size: 15px;
            color: #333;
        }

        .total-card strong {
            display: block;
            margin-bottom: 5px;
        }

        .total-card span {
            font-weight: bold;
            font-size: 16px;
        }
    </style>
    @can('عرض المرتبات')

    <div class="container-fluid py-4" id="container">
        <div class="card border-0 shadow-lg rounded-3">
            <div class="card-header bg-dark text-white rounded-top">
                <h4 class="mb-0 text-center fw-bold">
                    <i class="fas fa-file-invoice-dollar me-2"></i>تقرير المرتبات الشهري المعدل
                </h4>
            </div>
            <div class="card-body">
                <!-- Messages -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li><i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <!-- Actions -->
                <div id="actions-section" class="d-flex justify-content-end mb-3 no-print">
                    @if (!($payrollData[0]['is_finalized'] ?? false))
                        @if ($selectedEmployeeId && !empty($payrollData))
                            @php
                                $selectedEmployeeData = collect($payrollData)->firstWhere(
                                    'employee_id',
                                    $selectedEmployeeId,
                                );
                            @endphp
                            @if (
                                $selectedEmployeeData &&
                                    !empty($selectedEmployeeData['hire_date']) &&
                                    Carbon::parse($selectedEmployeeData['hire_date'])->isSameMonth(Carbon::parse($month . '-01')))
                                <span class="badge bg-info ms-2">موظف جديد: بدأ في
                                    {{ Carbon::parse($selectedEmployeeData['hire_date'])->format('Y-m-d') }}</span>
                            @endif
                            <button class="btn btn-outline-danger btn-sm me-2" data-bs-toggle="modal"
                                data-bs-target="#addPenaltyModal">
                                <i class="fas fa-minus-circle me-1"></i> إضافة خصم
                            </button>
                            <button class="btn btn-outline-success btn-sm me-2" data-bs-toggle="modal"
                                data-bs-target="#addBonusModal">
                                <i class="fas fa-plus-circle me-1"></i> إضافة مكافأة
                            </button>
                        @endif
                        @php
                            $today = Carbon::today();
                            $monthDate = Carbon::parse($month . '-01');
                            $nextMonthStart = $monthDate->copy()->addMonth()->startOfMonth();
                            $nextMonthFifth = $nextMonthStart->copy()->addDays(4);
                        @endphp
                        @if ($today->between($nextMonthStart, $nextMonthFifth))
                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                data-bs-target="#approvePayrollModal">
                                <i class="fas fa-check-circle me-1"></i> اعتماد الرواتب
                            </button>
                        @endif
                    @else
                        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm w-100" role="alert">
                            <i class="fas fa-lock me-2"></i> هذا الشهر مغلق، لا يمكن إجراء تعديلات.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
                <!-- Filter Form -->
                <form id="filterForm" dir="rtl" class="mb-4 no-print" action="{{ route('payroll.v2.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="employee_id" class="form-label fw-semibold text-dark">الموظف</label>
                            <select name="employee_id" id="employee_id" class="form-select select2">
                                <option value="">كل الموظفين</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        data-base-salary="{{ $employee->base_salary }}"
                                        data-shift-hours="{{ $employee->shift ? $employee->shift->hours : '' }}"
                                        data-hire-date="{{ $employee->hire_date}}"
                                        {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="department_id" class="form-label fw-semibold text-dark">القسم</label>
                            <select name="department_id" id="department_id" class="form-select select2">
                                <option value="">كل الأقسام</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}"
                                        {{ $selectedDepartmentId == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="project_id" class="form-label fw-semibold text-dark">المشروع</label>
                            <select name="project_id" id="project_id" class="form-select select2">
                                <option value="all" {{ $selectedProjectId == 'all' ? 'selected' : '' }}>الكل</option>
                                <option value="none" {{ $selectedProjectId == 'none' ? 'selected' : '' }}>بدون مشروع
                                </option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="month" class="form-label fw-semibold text-dark">الشهر</label>
                            <div class="input-group">
                                <input type="text" class="form-control date-picker" id="month" name="month"
                                    value="{{ $month }}" placeholder="YYYY-MM" readonly>
                                @if ($payrollData[0]['is_finalized'] ?? false)
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
                <!-- Loading Message -->
                <div id="loading" class="alert alert-info text-center d-none border-0 shadow-sm no-print">
                    <i class="fas fa-spinner fa-spin me-2"></i>جاري تحميل البيانات...
                </div>
                <!-- Summary Section -->
                <div class="row mb-5 no-print" id="summary-section">
                    @php
                        $hasLYD = collect($payrollData)->contains('currency', 'LYD');
                        $hasUSD = collect($payrollData)->contains('currency', 'USD');
                    @endphp
                    @if ($hasLYD)
                        <div class="col-md-{{ $hasUSD ? '6' : '12' }}">
                            <div class="section-lyd p-3 rounded-3">
                                <h5 class="section-title text-dark">إجماليات بالدينار الليبي (LYD)</h5>
                                <div class="row g-3">
                                    @foreach (['base_salary' => 'المرتبات الأساسية', 'total_allowances' => 'العلاوات', 'total_penalties' => 'الخصومات', 'total_advances' => 'خصم السلف', 'total_bonuses' => 'المكافآت', 'net_salary' => 'المرتبات النهائية'] as $key => $label)
                                        <div class="col-md-6">
                                            <div class="card border-0 card-shadow">
                                                <div class="card-body text-center" style="padding: 0px;">
                                                    <h6 class="fw-medium text-muted">{{ $label }}</h6>
                                                    <p class="fs-5 text-dark mb-0">
                                                        {{ number_format($lydTotals[$key], 2) }} LYD</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($hasUSD)
                        <div class="col-md-{{ $hasLYD ? '6' : '12' }}">
                            <div class="section-usd p-3 rounded-3">
                                <h5 class="section-title text-dark">إجماليات بالدولار الأمريكي (USD)</h5>
                                <div class="row g-3">
                                    @foreach (['base_salary' => 'المرتبات الأساسية', 'total_allowances' => 'العلاوات', 'total_penalties' => 'الخصومات', 'total_advances' => 'خصم السلف', 'total_bonuses' => 'المكافآت', 'net_salary' => 'المرتبات النهائية'] as $key => $label)
                                        <div class="col-md-6">
                                            <div class="card border-0 card-shadow">
                                                <div class="card-body text-center" style="padding: 0px;">
                                                    <h6 class="fw-medium text-muted">{{ $label }}</h6>
                                                    <p class="fs-5 text-dark mb-0">
                                                        {{ number_format($usdTotals[$key], 2) }} USD</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <!-- Employees Table -->
                <div class="table-responsive main-table" id="table-section">
                    @if (!empty($payrollData))
                        <div class="text-end no-print">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="printMainTable()">
                                <i class="fas fa-print me-2"></i>طباعة التقرير العام
                            </button>
                        </div>
                        <table
                            class="table table-hover table-bordered payroll-table table-striped text-center TheDataTable">
                            <thead class="table-dark" style="font-size: 75%">
                                <tr>
                                    <th class="text-center p-1 no-print"><i class="fas fa-plus"></i></th>
                                    <th class="text-center p-1" scope="col">#</th>
                                    <th class="text-center p-1" scope="col">اسم الموظف</th>
                                    <th class="text-center p-1" scope="col">القسم</th>
                                    <th class="text-center p-1" scope="col">المشروع</th>
                                    <th class="text-center p-1" scope="col">الحالة</th>
                                    <th class="text-center p-1" scope="col">آخر يوم حضور</th>
                                    <th class="text-center p-1" scope="col">أيام الحضور</th>
                                    <th class="text-center p-1" scope="col">العملة</th>
                                    <th class="text-center p-1" scope="col">المرتب الأساسي</th>
                                    <th class="text-center p-1" scope="col">العلاوات</th>
                                    <th class="text-center p-1" scope="col">الخصومات</th>
                                    <th class="text-center p-1" scope="col">خصم السلف</th>
                                    <th class="text-center p-1" scope="col">المكافآت</th>
                                    <th class="text-center p-1" scope="col">خصم التأمين</th>
                                    <th class="text-center p-1" scope="col">المرتب النهائي</th>
                                    <th class="text-center p-1 no-print" scope="col">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payrollData as $data)
                                    <tr data-details='@json($data)'>
                                        <td class="text-center details-control no-print"><i
                                                class="fas fa-plus-circle text-primary"></i></td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data['employee_name'] }}</td>
                                        <td>{{ $data['department_name'] }}</td>
                                        <td>{{ $data['project_name'] }}</td>
                                        <td>
                                            <span class="badge {{ $data['is_active'] ? 'bg-success' : 'bg-danger' }}"
                                                style="font-size: 0.75rem; padding: 0.25em 0.5em;">
                                                {{ $data['is_active'] ? 'نشط' : 'غير نشط' }}
                                            </span>
                                        </td>
                                        <td>{{ $data['last_attendance_date'] ?? '-' }}</td>
                                        <td>{{ $data['actual_working_days'] ?? '-' }}</td>
                                        <td>{{ $data['currency'] }}</td>
                                        <td>{{ number_format($data['base_salary'], 2) }}</td>
                                        <td>{{ number_format($data['total_allowances'], 2) }}</td>
                                        <td>{{ number_format($data['total_penalties'], 2) }}</td>
                                        <td>{{ number_format($data['total_advances'], 2) }}</td>
                                        <td>{{ number_format($data['total_bonuses'], 2) }}</td>
                                        <td>{{ number_format($data['insurance_deduction'], 2) }}</td>
                                        <td style="font-weight:bold">{{ number_format($data['net_salary'], 2) }}</td>
                                        <td class="no-print">
                                            <button class="btn btn-dark btn-sm"
                                                onclick="printEmployeeDetails('{{ $data['employee_id'] }}')">
                                                <i class="fas fa-print me-1"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning text-center border-0 shadow-sm">
                            لا توجد بيانات مرتبات متاحة لهذا الشهر أو الموظف المحدد.
                        </div>
                    @endif
                </div>
                <!-- Main Table for Printing -->
                    @if (!empty($payrollData))
                        <div id="print-main-table" class="d-none print-section">
                            <!-- Report Header -->
                            <div class="report-header">
                                <img src="{{ asset('/img/logoo.jpg') }}" alt="Company Logo" class="company-logo">
                                <h2>{{ config('app.company_name') }}</h2>
                                <h4>تقرير المرتبات الشهرية</h4>
                                <!-- 🛠️ التعديل 1: عرض الشهر المختار مباشرة -->
                                <p>الشهر: ${formattedMonthName}</p>
                                @if ($selectedDepartmentId)
                                    <p>القسم: {{ $departments->find($selectedDepartmentId)->name ?? 'غير محدد' }}</p>
                                @endif
                                @if ($selectedProjectId && $selectedProjectId !== 'all')
                                    <p>المشروع:
                                        {{ $selectedProjectId === 'none' ? 'بدون مشروع' : $projects->find($selectedProjectId)->name ?? 'غير محدد' }}
                                    </p>
                                @endif
                            </div>
                            <!-- Totals Summary -->
                            <div class="totals-summary">
                                <h5>إجماليات المرتبات</h5>
                                <table class="totals-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">البند</th>
                                            @if ($hasLYD)
                                                <th>LYD</th>
                                            @endif
                                            @if ($hasUSD)
                                                <th>USD</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>المرتبات الأساسية</td>
                                            @if ($hasLYD)
                                                <td>{{ number_format($lydTotals['base_salary'], 2) }}</td>
                                            @endif
                                            @if ($hasUSD)
                                                <td>{{ number_format($usdTotals['base_salary'], 2) }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>العلاوات</td>
                                            @if ($hasLYD)
                                                <td>{{ number_format($lydTotals['total_allowances'], 2) }}</td>
                                            @endif
                                            @if ($hasUSD)
                                                <td>{{ number_format($usdTotals['total_allowances'], 2) }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>الخصومات</td>
                                            @if ($hasLYD)
                                                <td>{{ number_format($lydTotals['total_penalties'], 2) }}</td>
                                            @endif
                                            @if ($hasUSD)
                                                <td>{{ number_format($usdTotals['total_penalties'], 2) }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>خصم السلف</td>
                                            @if ($hasLYD)
                                                <td>{{ number_format($lydTotals['total_advances'], 2) }}</td>
                                            @endif
                                            @if ($hasUSD)
                                                <td>{{ number_format($usdTotals['total_advances'], 2) }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>المكافآت</td>
                                            @if ($hasLYD)
                                                <td>{{ number_format($lydTotals['total_bonuses'], 2) }}</td>
                                            @endif
                                            @if ($hasUSD)
                                                <td>{{ number_format($usdTotals['total_bonuses'], 2) }}</td>
                                            @endif
                                        </tr>
                                        <tr class="total-row">
                                            <td>المرتبات النهائية</td>
                                            @if ($hasLYD)
                                                <td>{{ number_format($lydTotals['net_salary'], 2) }}</td>
                                            @endif
                                            @if ($hasUSD)
                                                <td>{{ number_format($usdTotals['net_salary'], 2) }}</td>
                                            @endif
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        <!-- Employees Table -->
                        <h5 class="table-title">تفاصيل الموظفين</h5>
                        <table class="payroll-table">
                            <thead>
                                <tr>
                                    <th class="text-center p-1">#</th>
                                    <th class="text-center p-1">اسم الموظف</th>
                                    <th class="text-center p-1">القسم</th>
                                    <th class="text-center p-1">المشروع</th>
                                    <th class="text-center p-1">الحالة</th>
                                    <th class="text-center p-1">آخر يوم حضور</th>
                                    <th class="text-center p-1">أيام الحضور الفعلية</th>
                                    <th class="text-center p-1">العملة</th>
                                    <th class="text-center p-1">المرتب الأساسي</th>
                                    <th class="text-center p-1">المرتب قبل الإضافة و الخصم</th>
                                    <th class="text-center p-1">العلاوات</th>
                                    <th class="text-center p-1">الخصومات</th>
                                    <th class="text-center p-1">خصم السلف</th>
                                    <th class="text-center p-1">المكافآت</th>
                                    <th class="text-center p-1">خصم التأمين</th>
                                    <th class="text-center p-1">المرتب النهائي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payrollData as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data['employee_name'] }}</td>
                                        <td>{{ $data['department_name'] ?? '-' }}</td>
                                        <td>{{ $data['project_name'] ?? '-' }}</td>
                                        <td>
                                            <span style="font-size: 0.75rem; padding: 0.25em 0.5em; {{
                                                $data['is_active'] ? 'background-color: #28a745; color: white;' : 'background-color: #dc3545; color: white;'
                                            }}">
                                                {{ $data['is_active'] ? 'نشط' : 'غير نشط' }}
                                            </span>
                                        </td>
                                        <td>{{ $data['last_attendance_date'] ?? '-' }}</td>
                                        <td>{{ $data['actual_working_days'] ?? '-' }}</td>
                                        <td>{{ $data['currency'] }}</td>
                                        <td>{{ number_format($data['original_base_salary'], 2) }}</td>
                                        <td>{{ number_format($data['base_salary'], 2) }}</td>
                                        <td>{{ number_format($data['total_allowances'], 2) }}</td>
                                        <td>{{ number_format($data['total_penalties'], 2) }}</td>
                                        <td>{{ number_format($data['total_advances'], 2) }}</td>
                                        <td>{{ number_format($data['total_bonuses'], 2) }}</td>
                                        <td>{{ number_format($data['insurance_deduction'], 2) }}</td>
                                        <td style="font-weight:bold">{{ number_format($data['net_salary'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br>
                        <!-- Report Footer -->
                        <div class="report-footer" style="margin-top: 50px;">
                            <p>تاريخ الطباعة: {{ now()->format('Y-m-d') }}</p>
                            <p>تم إنشاؤه بواسطة: {{ config('app.company_name') }}</p>
                            <div style="display: flex; justify-content: space-between; margin-top: 40px;">
                                <div style="text-align: right;">
                                    <p>مدير الشؤون الإدارية:</p>
                                    <p class="signature">. . . . . . . . .</p>
                                </div>
                                <div style="text-align: center;">
                                    <p>الإدارة الماليــة:</p>
                                    <p class="signature">. . . . . . . . .</p>
                                </div>
                                <div style="text-align: left;">
                                    <p>مدير إدارة المشروعات:</p>
                                    <p class="signature">. . . . . . . . .</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- Employee Details for Printing -->
                @foreach ($payrollData as $data)
<div id="employee-details-{{ $data['employee_id'] }}" class="d-none print-section">
    <style>
        @media print {
            body {
                font-family: 'Noto Sans Arabic', 'Segoe UI', Tahoma, sans-serif;
                color: #2c3e50;
                background: #ffffff;
                margin: 0;
                padding: 10px;
                direction: rtl;
                text-align: right;
                line-height: 1.4;
            }
            .report-container {
                max-width: 800px;
                margin: 0 auto;
                border: 1px solid #e0e0e0;
                border-radius: 5px;
                background-color: #f9fafb;
            }
            .report-header {
                text-align: center;
                background-color: #0056b3;
                color: #ffffff;
                padding: 10px;
                margin-bottom: 10px;
            }
            .company-logo {
                width: 100px;
                margin: 0 auto 8px;
                display: block;
                border-radius: 50%;
                border: 1px solid #ffffff;
            }
            .report-header h2 {
                font-size: 1.5rem;
                margin: 3px 0;
                font-weight: 700;
                text-transform: uppercase;
            }
            .report-header h4 {
                font-size: 1.1rem;
                margin: 3px 0;
                font-weight: 600;
                color: #ffd700;
            }
            .report-header p {
                font-size: 0.9rem;
                margin: 3px 0;
                color: #e0e0e0;
            }
            .section-title {
                font-size: 1rem;
                font-weight: 700;
                color: #0056b3;
                border-bottom: 1px solid #0056b3;
                padding-bottom: 4px;
                margin: 10px 0 8px;
            }
            .info-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
                margin-bottom: 10px;
                padding: 0 10px;
            }
            .info-grid p {
                background-color: #ffffff;
                border: 1px solid #e0e0e0;
                border-radius: 4px;
                padding: 8px;
                margin: 0;
                font-size: 0.85rem;
            }
            .info-grid p strong {
                display: block;
                color: #34495e;
                font-weight: 600;
                margin-bottom: 3px;
            }
            .badge {
                padding: 4px 8px;
                border-radius: 15px;
                font-size: 0.8rem;
                font-weight: 500;
            }
            .bg-success {
                background-color: #28a745;
                color: #ffffff;
            }
            .bg-danger {
                background-color: #dc3545;
                color: #ffffff;
            }
            .highlight-positive {
                color: #198754;
                font-weight: 700;
            }
            .highlight-negative {
                color: #dc3545;
                font-weight: 700;
            }
            .highlight-net {
                color: #0056b3;
                font-weight: 700;
                font-size: 1.1rem;
            }
            .alert {
                background-color: #fff3cd;
                border: 1px solid #ffeeba;
                border-radius: 4px;
                padding: 8px;
                margin: 8px 10px 10px;
                color: #856404;
                font-weight: 600;
                font-size: 0.85rem;
            }
            table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                margin: 8px 0;
                font-size: 0.8rem;
                border-radius: 4px;
                overflow: hidden;
            }
            th, td {
                padding: 6px;
                text-align: center;
                border-bottom: 1px solid #e0e0e0;
            }
            th {
                background-color: #2c3e50;
                color: #ffffff;
                font-weight: 600;
                text-transform: uppercase;
            }
            tbody tr:nth-child(even) {
                background-color: #f4f6f9;
            }
            tfoot tr {
                background-color: #e9ecef;
                font-weight: 600;
            }
            tfoot td {
                border-top: 1px solid #0056b3;
            }
            .report-footer {
                margin-top: 15px;
                padding: 10px;
                background-color: #f9fafb;
                border-top: 1px solid #0056b3;
                text-align: center;
                font-size: 0.8rem;
                color: #666666;
            }
            .report-footer p {
                margin: 5px 0;
            }
            .signatures {
                display: flex;
                justify-content: space-between;
                gap: 10px;
                margin-top: 15px;
            }
            .signature-item {
                text-align: center;
                border-top: 1px solid #2c3e50;
                padding-top: 5px;
                flex: 1;
            }
            .signature-item p {
                margin: 2px 0;
                font-weight: 600;
                color: #34495e;
                font-size: 0.8rem;
                
            }
            .signature-line {
                border-bottom: 1px solid #2c3e50;
                width: 80%;
                margin: 5px auto;
            }
            @page {
                size: A4;
                margin: 10mm;
            }
        }
        .d-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.alert-hire-date {
    background-color: #e8f5e9;
    border: 1px solid #c8e6c9;
    color: #256029;
    font-weight: 600;
    padding: 8px 10px;
    margin: 10px;
    border-radius: 4px;
    font-size: 0.85rem;
}

    </style>

    <div class="report-container">
        <div class="report-header d-flex">
            <div style="flex: 1; text-align: right;">
                <h2>{{ config('app.company_name') }}</h2>
                <h4>تقرير مرتب الموظف - {{ $data['employee_name'] }}</h4>
                <p><strong>الشهر:</strong> {{ \Carbon\Carbon::parse($month)->subMonth()->translatedFormat('F Y') }}</p>
            </div>
            <div style="flex: 0 0 100px; text-align: left;">
                <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo">
            </div>
        </div>
        
        
                <div class="info-grid">
                    <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">الحالة:</strong>
            <span class="badge {{ $data['is_active'] ? 'bg-success' : 'bg-danger' }}" 
                  style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ $data['is_active'] ? 'نشط' : 'غير نشط' }}
            </span>
        </p>
        
        <!-- القسم -->
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">القسم:</strong>
            <span style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ $data['department_name'] ?? 'غير محدد' }}
            </span>
        </p>
        
        <!-- المشروع -->
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">المشروع:</strong>
            <span style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ $data['project_name'] ?? 'غير محدد' }}
            </span>
        </p>
        
        <!-- عدد أيام العمل -->
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">عدد أيام العمل:</strong>
            <span style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ $data['working_days'] }} يوم
            </span>
        </p>
        
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">أيام الغياب:</strong>
            <span style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ $data['absence_days'] }} يوم
            </span>
        </p>
        
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">المرتب الأساسي:</strong>
            <span style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ number_format($data['original_base_salary'], 2) }} {{ $data['currency'] }}
            </span>
        </p>
        
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">المرتب قبل المكافآت والخصومات:</strong>
            <span style="position: absolute; left: 20%; transform: translateX(-80%);">
                {{ number_format($data['base_salary'], 2) }} {{ $data['currency'] }}
            </span>
        </p>
        
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">إجمالي المكافآت:</strong>
            <span class="highlight-positive" style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ number_format($data['total_bonuses'], 2) }} {{ $data['currency'] }}
            </span> 
        </p>
        
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">إجمالي الخصومات:</strong>
            <span class="highlight-negative" style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ number_format($data['total_penalties'], 2) }}  {{ $data['currency'] }}
            </span>
        </p>
        
        <p style="position: relative; min-height: 25px;">
            <strong style="position: absolute; right: 0;">المرتب النهائي:</strong>
            <span class="highlight-net" style="position: absolute; left: 50%; transform: translateX(-50%);">
                {{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}
            </span>
        </p>
        </div>

        @if (!empty($data['hire_date']) && \Carbon\Carbon::parse($data['hire_date'])->format('Y-m') === \Carbon\Carbon::parse($month)->format('Y-m'))
                    <div class="alert alert-hire-date">
                        📅 تم التعيين في هذا الشهر بتاريخ: 
                        <strong>{{ \Carbon\Carbon::parse($data['hire_date'])->format('Y-m-d') }}</strong>
                    </div>
        @endif
        @if (!$data['is_active'])
            <div class="alert">
                ⚠️ الموظف غير نشط - آخر يوم حضور: <strong>{{ $data['last_attendance_date'] ?? '-' }}</strong>، عدد الأيام الفعلية: <strong>{{ $data['actual_working_days'] ?? '-' }}</strong> يومًا.
            </div>
        @endif
         
        <!-- جدول الخصومات -->
        @if (!empty($data['penalties_details']))
            <h5 class="section-title">📋 تفاصيل الخصومات</h5>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>القيمة ({{ $data['currency'] }})</th>
                        <th>تاريخ التطبيق</th>
                        <th>الملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['penalties_details'] as $index => $penalty)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $penalty['name'] }}</td>
                            <td>{{ number_format($penalty['amount'], 2) }}</td>
                            <td>{{ $penalty['applied_date'] }}</td>
                            <td>{{ $penalty['notes'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"><strong>الإجمالي</strong></td>
                        <td colspan="3"><strong>{{ number_format($data['total_penalties'], 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <!-- جدول المكافآت -->
        @if (!empty($data['bonuses_details']))
            <h5 class="section-title">🎁 تفاصيل المكافآت</h5>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الوصف</th>
                        <th>القيمة ({{ $data['currency'] }})</th>
                        <th>تاريخ التطبيق</th>
                        <th>الملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['bonuses_details'] as $index => $bonus)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $bonus['notes'] }}</td>
                            <td>{{ number_format($bonus['amount'], 2) }}</td>
                            <td>{{ $bonus['applied_date'] }}</td>
                            <td>{{ $bonus['notes'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"><strong>الإجمالي</strong></td>
                        <td colspan="3"><strong>{{ number_format($data['total_bonuses'], 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <!-- جدول العلاوات -->
        @if (!empty($data['allowances_details']))
            <h5 class="section-title">💰 تفاصيل العلاوات</h5>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>النوع</th>
                        <th>القيمة ({{ $data['currency'] }})</th>
                        <th>تاريخ التطبيق</th>
                        <th>الملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['allowances_details'] as $index => $allowance)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $allowance['name'] }}</td>
                            <td>{{ number_format($allowance['amount'], 2) }}</td>
                            <td>{{ $allowance['applied_date'] }}</td>
                            <td>{{ $allowance['notes'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"><strong>الإجمالي</strong></td>
                        <td colspan="3"><strong>{{ number_format($data['total_allowances'], 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <!-- جدول السلف -->
        @if (!empty($data['advances_details']))
            <h5 class="section-title">💸 تفاصيل السلف</h5>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>قيمة السلفة</th>
                        <th>القسط الشهري</th>
                        <th>عدد الأقساط</th>
                        <th>تاريخ البدء</th>
                        <th>الشهور المؤجلة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['advances_details'] as $index => $advance)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ number_format($advance['amount'], 2) }}</td>
                            <td>{{ number_format($advance['deduction_per_month'], 2) }}</td>
                            <td>{{ $advance['installments_count'] }}</td>
                            <td>{{ $advance['start_date'] }}</td>
                            <td>{{ implode(', ', $advance['deferred_month_list']) ?: 'لا توجد' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"><strong>إجمالي الخصم الشهري</strong></td>
                        <td colspan="4"><strong>{{ number_format($data['total_advances'], 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <div class="report-footer">
            <p><strong>تاريخ الطباعة:</strong> {{ now()->format('Y-m-d') }}</p>
<p><strong>تم إنشاؤه بواسطة:</strong> {{ Auth::user()->name ?? 'نظام الموارد البشرية' }}</p>
            <div class="signatures">
                <div class="signature-item">
                    <p>الموظف</p>
                    <div class="signature-line"></div><br>
                    <p> . . . . . . .</p>
                </div>
                
                <div class="signature-item">
                    <p>مدير الشؤون الإدارية</p>
                    <div class="signature-line"></div><br>
                    <p> . . . . . . .</p>
                </div>
                <div class="signature-item">
                    <p>الإدارة الماليــة</p>
                    <div class="signature-line"></div><br>
                    <p> . . . . . . .</p>
                </div>
                <div class="signature-item">
                    <p>مدير المشروع</p>
                    <div class="signature-line"></div><br>
                    <p> . . . . . . .</p>
                </div>
                <div class="signature-item">
                    <p>مدير إدارة المشروعات</p>
                    <div class="signature-line"></div><br>
                    <p> . . . . . . .</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
            </div>
        </div>
    </div>
    <!-- Approve Payroll Modal -->
    <div class="modal fade" id="approvePayrollModal" tabindex="-1" aria-labelledby="approvePayrollModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-semibold" id="approvePayrollModalLabel">تأكيد اعتماد الرواتب</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('payroll.approve') }}">
                    @csrf
                    <div class="modal-body">
                        <p>هل أنت متأكد من اعتماد رواتب الشهر {{ $month }}؟ لن يمكن التعديل بعد الاعتماد.</p>
                        <input type="hidden" name="month" value="{{ $month }}">
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success btn-sm">تأكيد الاعتماد</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Penalty Modal -->
    <div class="modal fade" id="addPenaltyModal" tabindex="-1" aria-labelledby="addPenaltyModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-semibold" id="addPenaltyModalLabel">إضافة خصم</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('payroll.add_penalty') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="employee_id" id="penalty_employee_id">
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="base_salary" id="penalty_base_salary">
                        <input type="hidden" name="shift_hours" id="penalty_shift_hours">
                        <div class="row mb-3 align-items-center">
                            <label class="col-auto col-form-label">تاريخ التعيين:</label>
                            <div class="col">
                                <input type="text" class="form-control" id="penaltyHireDate" disabled>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="penaltyName" class="form-label fw-medium">اسم الخصم</label>
                            <input type="text" class="form-control" id="penaltyName" name="notes" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium d-block">نوع الخصم</label>
                            <div class="d-flex gap-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="penalty_type"
                                        id="typePercentage" name="penalty_type" value="percentage" checked>
                                    <label class="form-check-label" for="typePercentage">نسبة باليوم</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="penalty_type"
                                        id="typeHourlyPercentage" name="penalty_type" value="hourly_percentage">
                                    <label class="form-check-label" for="typeHourlyPercentage">نسبة بالساعة</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="penalty_type"
                                        id="typeFixed" name="penalty_type" value="fixed">
                                    <label class="form-check-label" for="typeFixed">مبلغ ثابت</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3" id="percentageSection">
                            <label for="penaltyPercentage" class="form-label fw-medium">النسبة</label>
                            <select class="form-select" id="penaltyPercentage" name="percentage">
                                <option value="">اختر النسبة</option>
                                <option value="0.25">ربع يوم</option>
                                <option value="0.5">نص يوم</option>
                                <option value="1">يوم</option>
                                <option value="1.5">يوم ونص</option>
                                <option value="2">يومين</option>
                            </select>
                        </div>
                        <div class="mb-3 d-none" id="hourlyPercentageSection">
                            <label for="penaltyHourlyPercentage" class="form-label fw-medium">النسبة بالساعة</label>
                            <select class="form-select" id="penaltyHourlyPercentage" name="hourly_percentage">
                                <option value="">اختر النسبة</option>
                                <option value="0.5">نص ساعة</option>
                                <option value="1">ساعة</option>
                                <option value="1.5">ساعة ونص</option>
                                <option value="2">ساعتين</option>
                            </select>
                            <label for="penaltyHours" class="form-label fw-medium mt-2">عدد الساعات</label>
                            <input type="number" class="form-control" id="penaltyHours" name="hours" value="1"
                                step="0.01" min="1">
                        </div>
                        <div class="mb-3 d-none" id="fixedAmountSection">
                            <label for="penaltyAmount" class="form-label fw-medium">المبلغ</label>
                            <input type="number" class="form-control" id="penaltyAmount" name="fixed_amount"
                                step="0.01" min="0">
                        </div>
                        <div class="row text-center gy-3">
                            <!-- أجر الساعة -->
                            <div class="col-md-6 d-none" id="penaltyHourlyRateSection">
                                <label for="penaltyHourlyRate" class="form-label fw-medium">أجر الساعة</label>
                                <div class="info-box neutral-box">
                                    <span id="penaltyHourlyRate">0.00</span>
                                </div>
                            </div>
                            <!-- قيمة الخصم -->
                            <div class="col-md-6">
                                <label for="penaltyCalculatedAmount" class="form-label fw-medium">قيمة الخصم</label>
                                <div class="info-box penalty-box">
                                    <span id="penaltyCalculatedAmount">0.00</span>
                                </div>
                            </div>
                        </div>
                            @php
                                // نحصل على تاريخ اليوم
                                $now = \Carbon\Carbon::now();
                            
                                // نحصل على الشهر الحالي بصيغة (سنة-شهر)
                                $currentMonth = $now->format('Y-m');
                            
                                // نحصل على الشهر السابق بنفس الصيغة
                                $previousMonth = $now->copy()->subMonth()->format('Y-m');
                            
                                // نحدد الحد الأدنى:
                                // لو اليوم بين 1 و 10 ⇒ نسمح بالتواريخ من أول الشهر السابق
                                // غير كده ⇒ نسمح من أول الشهر الحالي فقط
                                $minDate = $now->day <= 10
                                    ? \Carbon\Carbon::parse($previousMonth . '-01')->startOfMonth()->toDateString()
                                    : \Carbon\Carbon::parse($currentMonth . '-01')->startOfMonth()->toDateString();
                            
                                // نحدد الحد الأقصى كتاريخ اليوم فقط (لمنع اختيار المستقبل)
                                $maxDate = $now->toDateString();
                            @endphp
                            
                            <!-- حقل اختيار التاريخ -->
                            <div class="mb-3">
                                <label for="penaltyDate" class="form-label fw-medium">تاريخ التطبيق</label>
                            
                                <input type="date"
                                       class="form-control"
                                       id="penaltyDate"
                                       name="applied_date"
                            
                                       value="{{ $now->format('Y-m-d') }}"
                            
                                       min="{{ $minDate }}" 
                            
                                       max="{{ $maxDate }}"
                            
                                       required>
                            </div>

                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary btn-sm">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Bonus Modal -->
    <div class="modal fade" id="addBonusModal" tabindex="-1" aria-labelledby="addBonusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-semibold" id="addBonusModalLabel">إضافة مكافأة</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('payroll.add_bonus') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="employee_id" id="bonus_employee_id">
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="base_salary" id="bonus_base_salary">
                        <input type="hidden" name="shift_hours" id="bonus_shift_hours">
                        <div class="row mb-3 align-items-center">
                            <label class="col-auto col-form-label">تاريخ التعيين:</label>
                            <div class="col">
                                <input type="text" class="form-control" id="bonusHireDate" disabled>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="bonusName" class="form-label fw-medium">اسم المكافأة</label>
                            <input type="text" class="form-control" id="bonusName" name="notes" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium d-block">نوع المكافأة</label>
                            <div class="d-flex gap-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="bonus_type"
                                        id="typePercentageBonus" value="percentage" checked>
                                    <label class="form-check-label" for="typePercentageBonus">نسبة باليوم</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="bonus_type"
                                        id="typeHourlyPercentageBonus" value="hourly_percentage">
                                    <label class="form-check-label" for="typeHourlyPercentageBonus">نسبة بالساعة</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="bonus_type"
                                        id="typeFixedBonus" value="fixed">
                                    <label class="form-check-label" for="typeFixedBonus">مبلغ ثابت</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3" id="bonusPercentageSection">
                            <label for="bonusPercentage" class="form-label fw-medium">النسبة</label>
                            <select class="form-select" id="bonusPercentage" name="percentage">
                                <option value="">اختر النسبة</option>
                                <option value="0.25">ربع يوم</option>
                                <option value="0.5">نصف يوم</option>
                                <option value="1">يوم</option>
                                <option value="1.5">يوم ونص</option>
                                <option value="2">يومين</option>
                            </select>
                        </div>
                        <div class="mb-3 d-none" id="bonusHourlyPercentageSection">
                            <label for="bonusHourlyPercentage" class="form-label fw-medium">النسبة بالساعة</label>
                            <select class="form-select" id="bonusHourlyPercentage" name="hourly_percentage">
                                <option value="">اختر النسبة</option>
                                <option value="0.5">نص ساعة</option>
                                <option value="1">ساعة</option>
                                <option value="1.5">ساعة ونص</option>
                                <option value="2">ساعتين</option>
                            </select>
                            <label for="bonusHours" class="form-label fw-medium mt-2">عدد الساعات</label>
                            <input type="number" class="form-control" id="bonusHours" name="hours" value="1"
                                step="0.01" min="1">
                        </div>
                        <div class="mb-3 d-none" id="bonusFixedAmountSection">
                            <label for="bonusAmount" class="form-label fw-medium">المبلغ</label>
                            <input type="number" class="form-control" id="bonusAmount" name="fixed_amount"
                                step="0.01" min="0">
                        </div>
                        <div class="row text-center gy-3">
                            <!-- أجر الساعة -->
                            <div class="col-md-6 d-none" id="bonusHourlyRateSection">
                                <label for="bonusHourlyRate" class="form-label fw-medium">أجر الساعة</label>
                                <div class="info-box neutral-box">
                                    <span id="bonusHourlyRate">0.00</span>
                                </div>
                            </div>
                            <!-- قيمة المكافأة -->
                            <div class="col-md-6">
                                <label for="bonusCalculatedAmount" class="form-label fw-medium">قيمة المكافأة</label>
                                <div class="info-box bonus-box">
                                    <span id="bonusCalculatedAmount">0.00</span>
                                </div>
                            </div>
                        </div>
                                 @php
                                     // الحصول على تاريخ اليوم
                                    $now = \Carbon\Carbon::now();
                                
                                    // اسم الشهر الحالي بصيغة سنة-شهر
                                    $currentMonth = $now->format('Y-m');
                                
                                    // اسم الشهر السابق
                                    $previousMonth = $now->copy()->subMonth()->format('Y-m');
                                
                                    // تحديد الحد الأدنى للتاريخ:
                                    // - إذا كنا في أول 5 أيام من الشهر ⇒ نسمح10بالتاريخ من أول الشهر السابق
                                    // - غير ذلك ⇒ من أول الشهر الحالي
                                    $minDate = $now->day <= 10
                                        ? \Carbon\Carbon::parse($previousMonth . '-01')->startOfMonth()->toDateString()
                                        : \Carbon\Carbon::parse($currentMonth . '-01')->startOfMonth()->toDateString();
                                
                                    // الحد الأقصى = تاريخ اليوم (لمنع المستقبل)
                                    $maxDate = $now->toDateString();
                                @endphp
                                
                                <!-- حقل إدخال تاريخ المكافأة -->
                                <div class="mb-3">
                                    <label for="bonusDate" class="form-label fw-medium">تاريخ التطبيق</label>
                                
                                    <input type="date" class="form-control" id="bonusDate" name="applied_date"
                                    value="{{ $now->format('Y-m-d') }}" 
                                    min="{{ $minDate }}"  max="{{ $maxDate }}" required>
                                </div>

                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary btn-sm">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize Select2 for employee, department, and project filters
            $('.select2').select2({
                placeholder: "اختر",
                allowClear: false,
                width: '100%',
                language: {
                    noResults: function () {
                        return "لا توجد نتائج";
                    }
                }
            });
            // Initialize Flatpickr for month selection
            flatpickr('.date-picker', {
                dateFormat: 'Y-m',
                altFormat: 'F Y',
                altInput: true,
                static: true,
                defaultDate: "{{ $month ?: now()->format('Y-m') }}",
                locale: {
                    firstDayOfWeek: 0,
                    months: {
                        shorthand: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
                        longhand: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر']
                    },
                    weekdays: {
                        shorthand: ['أحد', 'إثنين', 'ثلاثاء', 'أربعاء', 'خميس', 'جمعة', 'سبت'],
                        longhand: ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت']
                    }
                },
                maxDate: 'today',
                mode: 'single',
                onChange: function () {
                    applyFilters();
                }
            });
            // Format details for expandable rows
            function formatDetails(data) {
                const baseSalary = parseFloat(data.base_salary) || 0;
                const totalAllowances = parseFloat(data.total_allowances) || 0;
                const totalAdvances = parseFloat(data.total_advances) || 0;
                const netSalary = parseFloat(data.net_salary) || 0;
                const totalPenalties = parseFloat(data.total_penalties) || 0;
                const totalBonuses = parseFloat(data.total_bonuses) || 0;
                const insuranceDeduction = parseFloat(data.insurance_deduction) || 0;
                const originalBaseSalary = parseFloat(data.original_base_salary) || baseSalary;
                let hireDateNotice = '';
                const month = '{{ $month }}';
                if (data.hire_date && month) {
                    const hireDate = new Date(data.hire_date);
                    const selectedMonth = new Date(`${month}-01`);
                    if (hireDate.getMonth() === selectedMonth.getMonth() && hireDate.getFullYear() === selectedMonth.getFullYear()) {
                        hireDateNotice = `<p class="text-info fw-bold">ملاحظة: موظف جديد - بدأ في ${data.hire_date}</p>`;
                    }
                }
                let inactiveNotice = '';
                if (!data.is_active && data.last_attendance_date) {
                    inactiveNotice = `
                <div class="alert alert-warning border-0 shadow-sm mb-3">
                    الموظف غير نشط - آخر يوم حضور: ${data.last_attendance_date || '-'}، عدد الأيام الفعلية: ${data.actual_working_days || '-'} يومًا.
                </div>`;
                }
                return `
            <div class="p-4 bg-light rounded-3">
                <div class="row">
                    <div class="col-12">
                        <h5 class="fw-semibold mb-3 text-dark" style="border-bottom: 2px solid #343a40;">
                            تفاصيل مرتب ${data.employee_name}
                        </h5>
                        ${hireDateNotice}
                        ${inactiveNotice}
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>الحالة:</strong> ${data.is_active ? 'نشط' : 'غير نشط'}</p>
                        <p class="mb-2"><strong>القسم:</strong> ${data.department_name || '-'}</p>
                        <p class="mb-2"><strong>المشروع:</strong> ${data.project_name || '-'}</p>
                        <p class="mb-2"><strong>إجمالى الأيام :</strong> ${ ( (data.working_days || 0) + (data.absence_days || 0) ) }</p>
                        <p class="mb-2"><strong>أيام الحضور الفعلي:</strong> ${data.working_days || '-'}</p>
                        <p class="mb-2"><strong>أيام الغياب:</strong> ${data.absence_days || '-'}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>المرتب الأساسي للموظف:</strong> ${originalBaseSalary.toFixed(2)} ${data.currency}</p>
                         <p class="mb-2"><strong>الراتب قبل الخصومات والمكافآت:</strong> ${baseSalary.toFixed(2)} ${data.currency}</p>
                        ${Number(totalBonuses) > 0 ? `<p class="mb-2"><strong>إجمالي المكافآت:</strong> ${totalBonuses.toFixed(2)} ${data.currency}</p>` : ''}
                        ${Number(totalPenalties) > 0 ? `<p class="mb-2"><strong>إجمالي الخصومات:</strong> ${totalPenalties.toFixed(2)} ${data.currency}</p>` : ''}
                        ${Number(totalAllowances) > 0 ? `<p class="mb-2"><strong>إجمالي العلاوات:</strong> ${totalAllowances.toFixed(2)} ${data.currency}</p>` : ''}
                        ${Number(totalAdvances) > 0 ? `<p class="mb-2"><strong>إجمالي خصم السلف:</strong> ${totalAdvances.toFixed(2)} ${data.currency}</p>` : ''}
                        ${Number(insuranceDeduction) > 0 ? `<p class="mb-2"><strong>خصم التأمين:</strong> ${insuranceDeduction.toFixed(2)} ${data.currency}</p>` : ''}
                        <p class="mb-2"><strong>المرتب النهائي:</strong> ${netSalary.toFixed(2)} ${data.currency}</p>
                    
                        ${!data.is_active ? `
                            <p class="mb-2"><strong>آخر يوم حضور:</strong> ${data.last_attendance_date || '-'}</p>
                            <p class="mb-2"><strong>أيام الحضور الفعلية:</strong> ${data.actual_working_days || '-'}</p>
                        ` : ''}
                    </div>
                    
                </div>
                <h6 class="mt-4 fw-semibold text-dark">تفاصيل الخصومات</h6>
                ${data.penalties_details && data.penalties_details.length > 0 ? `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-danger-subtle">
                                <tr>
                                    <th class="text-center p-1">#</th>
                                    <th class="text-center p-1">الاسم</th>
                                    <th class="text-center p-1">القيمة</th>
                                    <th class="text-center p-1">تاريخ التطبيق</th>
                                    <th class="text-center p-1">الملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.penalties_details.map((penalty, index) => `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${penalty.name || '-'}</td>
                                        <td>${(parseFloat(penalty.amount) || 0).toFixed(2)}</td>
                                        <td>${penalty.applied_date || '-'}</td>
                                        <td>${penalty.notes || '-'}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">الإجمالي</td>
                                    <td colspan="3" class="text-center">${totalPenalties.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                ` : `
                    <div class="alert alert-info border-0 shadow-sm">
                        لا توجد جزاءات لهذا الموظف في هذا الشهر.
                    </div>
                `}
                <h6 class="mt-4 fw-semibold text-dark">تفاصيل المكافآت</h6>
                ${data.bonuses_details && data.bonuses_details.length > 0 ? `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-success-subtle">
                                <tr>
                                    <th class="text-center p-1">#</th>
                                    <th class="text-center p-1">الوصف</th>
                                    <th class="text-center p-1">القيمة</th>
                                    <th class="text-center p-1">تاريخ التطبيق</th>
                                    <th class="text-center p-1">الملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.bonuses_details.map((bonus, index) => `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${bonus.notes || '-'}</td>
                                        <td>${(parseFloat(bonus.amount) || 0).toFixed(2)}</td>
                                        <td>${bonus.applied_date || '-'}</td>
                                        <td>${bonus.notes || '-'}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">الإجمالي</td>
                                    <td colspan="3" class="text-center">${totalBonuses.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                ` : `
                    <div class="alert alert-info border-0 shadow-sm">
                        لا توجد مكافآت لهذا الموظف في هذا الشهر.
                    </div>
                `}
                <h6 class="mt-4 fw-semibold text-dark">تفاصيل العلاوات</h6>
                ${data.allowances_details && data.allowances_details.length > 0 ? `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-info-subtle">
                                <tr>
                                    <th class="text-center p-1">#</th>
                                    <th class="text-center p-1">النوع</th>
                                    <th class="text-center p-1">القيمة</th>
                                    <th class="text-center p-1">تاريخ التطبيق</th>
                                    <th class="text-center p-1">الملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.allowances_details.map((allowance, index) => `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${allowance.name || '-'}</td>
                                        <td>${(parseFloat(allowance.amount) || 0).toFixed(2)}</td>
                                        <td>${allowance.applied_date || '-'}</td>
                                        <td>${allowance.notes || '-'}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">الإجمالي</td>
                                    <td colspan="3" class="text-center">${totalAllowances.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                ` : `
                    <div class="alert alert-info border-0 shadow-sm">
                        لا توجد علاوات لهذا الموظف في هذا الشهر.
                    </div>
                `}
                <h6 class="mt-4 fw-semibold text-dark">تفاصيل السلف</h6>
                ${data.advances_details && data.advances_details.length > 0 ? `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-warning-subtle">
                                <tr>
                                    <th class="text-center p-1">#</th>
                                    <th class="text-center p-1">قيمة السلفة</th>
                                    <th class="text-center p-1">القسط الشهري</th>
                                    <th class="text-center p-1">عدد الأقساط</th>
                                    <th class="text-center p-1">تاريخ البدء</th>
                                    <th class="text-center p-1">الشهور المؤجلة</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.advances_details.map((advance, index) => `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${(parseFloat(advance.amount) || 0).toFixed(2)}</td>
                                        <td>${(parseFloat(advance.deduction_per_month) || 0).toFixed(2)}</td>
                                        <td>${advance.installments_count || '-'}</td>
                                        <td>${advance.start_date || '-'}</td>
                                        <td>${advance.deferred_month_list?.join(', ') || 'لا توجد'}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">إجمالي الخصم الشهري</td>
                                    <td colspan="4" class="text-center">${totalAdvances.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                ` : `
                    <div class="alert alert-info border-0 shadow-sm">
                        لا توجد سلف لهذا الموظف في هذا الشهر.
                    </div>
                `}
                <h6 class="mt-4 fw-semibold text-dark">تفاصيل خصم التأمين</h6>
                ${data.insurance_deduction > 0 ? `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-warning-subtle">
                                <tr>
                                    <th class="text-center">النوع</th>
                                    <th class="text-center">القيمة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>${data.insurance_type === 'percentage' ? 'نسبة مئوية' : 'قيمة ثابتة'}</td>
                                    <td>${insuranceDeduction.toFixed(2)}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                ` : `
                    <div class="alert alert-info border-0 shadow-sm">
                        لا يوجد خصم تأمين لهذا الموظف.
                    </div>
                `}
            </div>`;
            }
            // Initialize DataTable
            function initializeDataTable() {
                if ($.fn.DataTable.isDataTable('.TheDataTable')) {
                    $('.TheDataTable').DataTable().destroy();
                }
                return $('.TheDataTable').DataTable({
                    pageLength: 50,
                    "lengthMenu": [[ 50, 100, 250, -1], [  50, 100, 250, "الكل"]],
                    language: {
                        lengthMenu: "عرض _MENU_ بالصفحة",
                        zeroRecords: "لا توجد سجلات متاحة",
                        info: "عرض الصفحة _PAGE_ من _PAGES_",
                        infoEmpty: "لا توجد سجلات متاحة",
                        infoFiltered: "(تمت تصفيتها من _MAX_ سجل إجمالي)",
                        paginate: {
                            first: "الأولى",
                            last: "الأخيرة",
                            next: "التالية",
                            previous: "السابقة"
                        },
                        search: "بحث:"
                    },
                    columnDefs: [{
                        orderable: false,
                        targets: [0, -1]
                    }],
                    responsive: true
                });
            }
            let table = initializeDataTable();
            $('#container').on('click', '.TheDataTable tbody td.details-control', function () {
                let tr = $(this).closest('tr');
                let row = $('.TheDataTable').DataTable().row(tr);
                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    let data = JSON.parse(tr.attr('data-details') || '{}');
                    row.child(formatDetails(data)).show();
                    tr.addClass('shown');
                }
            });
            // Apply filters dynamically
            function applyFilters() {
                $('#loading').removeClass('d-none');
                const employeeId = $('#employee_id').val();
                const departmentId = $('#department_id').val();
                const projectId = $('#project_id').val();
                const month = $('#month').val();
                $.ajax({
                    url: '{{ route('payroll.v2.index') }}',
                    type: 'GET',
                    data: {
                        employee_id: employeeId,
                        department_id: departmentId,
                        project_id: projectId,
                        month: month
                    },
                    success: function (response) {
                        $('#container').html($(response).find('#container').html());
                        $('.select2').select2({
                            placeholder: "اختر",
                            allowClear: false,
                            width: '100%',
                            language: {
                                noResults: function () {
                                    return "لا توجد نتائج";
                                }
                            }
                        });
                        $('#employee_id, #department_id, #project_id').off('change').on('change', function () {
                            applyFilters();
                        });
                        table = initializeDataTable();
                        $('#loading').addClass('d-none');
                    },
                    error: function (xhr) {
                        $('#loading').addClass('d-none');
                        alert('حدث خطأ أثناء تحميل البيانات.');
                    }
                });
            }
            $('#employee_id, #department_id, #project_id').on('change', function () {
                applyFilters();
            });
            // Print main table
            // Print main table
            window.printMainTable = function () {
                   const selectedMonthValue = $('#month').val(); // هذا يعطيك شيئًا مثل "2025-08"
            let formattedMonthName = 'غير محدد';
            if (selectedMonthValue) {
                const date = new Date(selectedMonthValue + '-01');
                formattedMonthName = date.toLocaleDateString('ar-EG', {
                    month: 'long',
                    year: 'numeric',
                    calendar: 'gregory' // تحديد التقويم الميلادي صراحةً
                });
            }
    let table = $('.TheDataTable').DataTable();
    let tableData = [];
    table.rows({ search: 'applied' }).every(function () {
        let details = $(this.node()).attr('data-details');
        if (details) {
            try {
                tableData.push(JSON.parse(details));
            } catch (e) {
                console.error('Error parsing data-details:', e, details);
            }
        }
    });
    // ترتيب حسب العملة
    tableData.sort((a, b) => {
        const currencyOrder = { 'LYD': 1, 'USD': 2 };
        return currencyOrder[a.currency] - currencyOrder[b.currency];
    });
    // حساب الإجماليات
    const calculateTotal = (currency, key) => {
        return tableData
            .filter(data => data && data.currency === currency)
            .reduce((sum, data) => sum + (parseFloat(data[key]) || 0), 0)
            .toFixed(2);
    };
    // 🎯 هنا ننشئ جدول الطباعة — مطابق 100% للجدول الأصلي
    const printContent = `
    <div class="report-header">
        <img src="{{ asset('/img/logoo.jpg') }}" alt="Company Logo" class="company-logo">
        <h2>{{ config('app.company_name') }}</h2>
        <h4>تقرير المرتبات الشهرية</h4>
        <!-- 🛠️ التعديل 1: عرض الشهر المختار مباشرة -->
        <p>الشهر: ${formattedMonthName}</p>
        ${$('#department_id').val() ? `<p>القسم: ${$('#department_id option:selected').text()}</p>` : ''}
        ${$('#project_id').val() && $('#project_id').val() !== 'all' ? `<p>المشروع: ${$('#project_id').val() === 'none' ? 'بدون مشروع' : $('#project_id option:selected').text()}</p>` : ''}
    </div>
    <!-- إجماليات -->
    <div class="totals-summary">
        <h5>إجماليات المرتبات</h5>
        <table class="totals-table">
            <thead>
                <tr>
                    <th class="text-center">البند</th>
                    ${tableData.some(data => data.currency === 'LYD') ? '<th>LYD</th>' : ''}
                    ${tableData.some(data => data.currency === 'USD') ? '<th>USD</th>' : ''}
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>المرتبات الأساسية</td>
                    ${tableData.some(data => data.currency === 'LYD') ? `<td>${calculateTotal('LYD', 'base_salary')}</td>` : ''}
                    ${tableData.some(data => data.currency === 'USD') ? `<td>${calculateTotal('USD', 'base_salary')}</td>` : ''}
                </tr>
                <tr>
                    <td>العلاوات</td>
                    ${tableData.some(data => data.currency === 'LYD') ? `<td>${calculateTotal('LYD', 'total_allowances')}</td>` : ''}
                    ${tableData.some(data => data.currency === 'USD') ? `<td>${calculateTotal('USD', 'total_allowances')}</td>` : ''}
                </tr>
                <tr>
                    <td>الخصومات</td>
                    ${tableData.some(data => data.currency === 'LYD') ? `<td>${calculateTotal('LYD', 'total_penalties')}</td>` : ''}
                    ${tableData.some(data => data.currency === 'USD') ? `<td>${calculateTotal('USD', 'total_penalties')}</td>` : ''}
                </tr>
                <tr>
                    <td>خصم السلف</td>
                    ${tableData.some(data => data.currency === 'LYD') ? `<td>${calculateTotal('LYD', 'total_advances')}</td>` : ''}
                    ${tableData.some(data => data.currency === 'USD') ? `<td>${calculateTotal('USD', 'total_advances')}</td>` : ''}
                </tr>
                <tr>
                    <td>المكافآت</td>
                    ${tableData.some(data => data.currency === 'LYD') ? `<td>${calculateTotal('LYD', 'total_bonuses')}</td>` : ''}
                    ${tableData.some(data => data.currency === 'USD') ? `<td>${calculateTotal('USD', 'total_bonuses')}</td>` : ''}
                </tr>
                <tr class="total-row">
                    <td>المرتبات النهائية</td>
                    ${tableData.some(data => data.currency === 'LYD') ? `<td>${calculateTotal('LYD', 'net_salary')}</td>` : ''}
                    ${tableData.some(data => data.currency === 'USD') ? `<td>${calculateTotal('USD', 'net_salary')}</td>` : ''}
                </tr>
            </tbody>
        </table>
    </div>
    <!-- 🎯 جدول الموظفين — مطابق 100% للجدول الأصلي -->
    <h5 class="table-title">تفاصيل الموظفين</h5>
    <table class="payroll-table">
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th class="text-center">اسم الموظف</th>
                <th class="text-center">القسم</th>
                <th class="text-center">المشروع</th>
                <th class="text-center">الحالة</th>
                <th class="text-center">آخر يوم حضور</th>
                <th class="text-center">أيام الحضور الفعلية</th>
                <th class="text-center">العملة</th>
                <th class="text-center">المرتب الأساسي</th>
                <th class="text-center">المرتب قبل الخصم و التعديل</th>
                <th class="text-center">العلاوات</th>
                <th class="text-center">الخصومات</th>
                <th class="text-center">خصم السلف</th>
                <th class="text-center">المكافآت</th>
                <th class="text-center">خصم التأمين</th>
                <th class="text-center">المرتب النهائي</th>
            </tr>
        </thead>
        <tbody>
            ${tableData.map((data, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${data.employee_name || '-'}</td>
                    <td>${data.department_name || '-'}</td>
                    <td>${data.project_name || '-'}</td>
                    <td>
                        <span style="font-size: 0.75rem; padding: 0.25em 0.5em; ${
                            data.is_active ? 'background-color: #28a745; color: white;' : 'background-color: #dc3545; color: white;'
                        }">
                            ${data.is_active ? 'نشط' : 'غير نشط'}
                        </span>
                    </td>
                    <td>${data.last_attendance_date || '-'}</td>
                    <td>${data.actual_working_days || '-'}</td>
                    <td>${data.currency}</td>
                    <td>${(parseFloat(data.original_base_salary) || 0).toFixed(2)}</td>
                    <td>${(parseFloat(data.base_salary) || 0).toFixed(2)}</td>
                    <td>${(parseFloat(data.total_allowances) || 0).toFixed(2)}</td>
                    <td>${(parseFloat(data.total_penalties) || 0).toFixed(2)}</td>
                    <td>${(parseFloat(data.total_advances) || 0).toFixed(2)}</td>
                    <td>${(parseFloat(data.total_bonuses) || 0).toFixed(2)}</td>
                    <td>${(parseFloat(data.insurance_deduction) || 0).toFixed(2)}</td>
                    <td style="font-weight:bold">${(parseFloat(data.net_salary) || 0).toFixed(2)}</td>
                </tr>
            `).join('')}
        </tbody>
    </table>
    <div class="report-footer" style="margin-top: 50px;">
    <p>تاريخ الطباعة: {{ now()->format('Y-m-d') }}</p>
    <p>تم إنشاؤه بواسطة: {{ config('app.company_name') }}</p>
    <div style="display: flex; justify-content: space-between; margin-top: 40px;">
        <div style="text-align: right;">
            <p>مدير الشؤون الإدارية:</p>
            <p class="signature">. . . . . . . . .</p>
        </div>
        <div style="text-align: center;">
            <p>الإدارة الماليــة:</p>
            <p class="signature">. . . . . . . . .</p>
        </div>
        <div style="text-align: left;">
            <p>مدير إدارة المشروعات:</p>
            <p class="signature">. . . . . . . . .</p>
        </div>
    </div>
</div>
    `;
    let printWindow = window.open('', '_blank');
    printWindow.document.write(`
    <html dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>تقرير المرتبات الشهرية</title>
        <style>
            @media print {
                body { 
                    font-family: 'Noto Sans Arabic', sans-serif; 
                    font-size: 12px; 
                    margin: 10mm;
                }
                .company-logo { 
                    width: 80px; 
                    margin-bottom: 10px; 
                }
                .report-header { 
                    text-align: center; 
                    margin-bottom: 20px; 
                }
                .report-header h2 { 
                    font-size: 1.5rem; 
                    margin: 10px 0; 
                }
                .report-header h4 { 
                    font-size: 1.2rem; 
                    margin: 5px 0; 
                }
                .totals-table, .payroll-table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin-bottom: 20px; 
                }
                .totals-table th, .totals-table td, 
                .payroll-table th, .payroll-table td { 
                    border: 1px solid #000; 
                    padding: 6px; 
                    text-align: center; 
                    font-size: 12px;
                }
                .payroll-table th {
                    background-color: #f2f2f2;
                    font-weight: bold;
                }
                .total-row { 
                    font-weight: bold; 
                    background-color: #f0f0f0; 
                }
                .report-footer { 
                    margin-top: 20px; 
                    text-align: left; 
                }
                .signature { 
                    margin-top: 40px; 
                }
                span[style*="background-color"] {
                    padding: 2px 6px;
                    border-radius: 3px;
                    color: white;
                    font-size: 10px;
                }
            }
        </style>
    </head>
    <body>
        ${printContent}
    </body>
    </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.onafterprint = function () {
        printWindow.close();
    };
};

// Print employee details
            window.printEmployeeDetails = function (employeeId) {
                const printContent = document.getElementById(`employee-details-${employeeId}`).innerHTML;
                let printWindow = window.open('', '_blank');
                printWindow.document.write(`
                <html dir="rtl">
                <head>
                    <meta charset="UTF-8">
                    <title>تقرير مرتب الموظف</title>
                    <style>
                    
                         @media print {
                            body { font-family: 'Noto Sans Arabic', sans-serif; font-size: 14px; }
                            .company-logo { width: 100px; margin-bottom: 10px; }
                            .report-header { text-align: center; margin-bottom: 20px; }
                            .report-header h2 { font-size: 1.5rem; margin: 10px 0; }
                            .report-header h4 { font-size: 1.2rem; margin: 5px 0; }
                            .totals-table, .payroll-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                            .totals-table th, .totals-table td, .payroll-table th, .payroll-table td { border: 1px solid #000; padding: 8px; text-align: center; }
                            .total-row { font-weight: bold; background-color: #f0f0f0; }
                            .report-footer { margin-top: 20px; text-align: left; }
                            .signature { margin-top: 40px; }
                        }
                    </style>
                    
                </head>
                <body>
                    ${printContent}
                </body>
                </html>
            `);
                printWindow.document.close();
printWindow.focus();
printWindow.print();
printWindow.onafterprint = function () {
    printWindow.close();
    
    
    setTimeout(() => {
        if (!printWindow.closed) {
            printWindow.close();
        }
    }, 5000);
};
            };
            // Toggle penalty input fields
            function togglePenaltyInputs() {
                const penaltyType = $('input[name="penalty_type"]:checked').val();
                $('#percentageSection').addClass('d-none');
                $('#hourlyPercentageSection').addClass('d-none');
                $('#fixedAmountSection').addClass('d-none');
                $('#penaltyHourlyRateSection').addClass('d-none'); // إخفاء
                if (penaltyType === 'percentage') {
                    $('#percentageSection').removeClass('d-none');
                } else if (penaltyType === 'hourly_percentage') {
                    $('#hourlyPercentageSection').removeClass('d-none');
                    $('#penaltyHourlyRateSection').removeClass('d-none'); // إظهار حقل أجر الساعة فقط عند اختيار نسبة بالساعة
                } else if (penaltyType === 'fixed') {
                    $('#fixedAmountSection').removeClass('d-none');
                }
                calculatePenalty();
            }

            // ربط الحدث
            $(document).on('change', 'input[name="penalty_type"]', function () {
                togglePenaltyInputs();
            });
            // Toggle bonus input fields
            function toggleBonusInputs() {
                const bonusType = $('input[name="bonus_type"]:checked').val();
                $('#bonusPercentageSection').addClass('d-none');
                $('#bonusHourlyPercentageSection').addClass('d-none');
                $('#bonusFixedAmountSection').addClass('d-none');
                $('#bonusHourlyRateSection').addClass('d-none'); // إخفاء حقل أجر الساعة افتراضيًا
                if (bonusType === 'percentage') {
                    $('#bonusPercentageSection').removeClass('d-none');
                } else if (bonusType === 'hourly_percentage') {
                    $('#bonusHourlyPercentageSection').removeClass('d-none');
                    $('#bonusHourlyRateSection').removeClass('d-none'); // إظهار حقل أجر الساعة فقط عند اختيار نسبة بالساعة
                } else if (bonusType === 'fixed') {
                    $('#bonusFixedAmountSection').removeClass('d-none');
                }
                calculateBonus();
            }

            // ربط الحدث هنا
            $(document).on('change', 'input[name="bonus_type"]', function () {
                toggleBonusInputs();
            });
            // Calculate penalty amount and hourly rate
            function calculatePenalty() {
                const baseSalary = parseFloat($('#penalty_base_salary').val()) || 0;
                let shiftHours = parseFloat($('#penalty_shift_hours').val()) || 0;
                const penaltyType = $('input[name="penalty_type"]:checked').val();
                let amount = 0;
                let hourlyRate = 0;
                console.log('Penalty Calculation - baseSalary:', baseSalary, 'shiftHours:', shiftHours, 'penaltyType:', penaltyType);
                if (shiftHours > 0) {
                    hourlyRate = baseSalary / (30 * shiftHours);
                    $('#penaltyHourlyRate').text(hourlyRate.toFixed(2));
                    $('#typeHourlyPercentage').prop('disabled', false);
                } else {
                    $('#penaltyHourlyRate').text('غير متاح');
                    $('#typeHourlyPercentage').prop('disabled', true);
                    if (penaltyType === 'hourly_percentage') {
                        $('#typePercentage').prop('checked', true);
                        togglePenaltyInputs();
                    }
                }
                if (penaltyType === 'percentage') {
                    const percentage = parseFloat($('#penaltyPercentage').val()) || 0;
                    const dailyRate = baseSalary / 30;
                    amount = dailyRate * percentage;
                    console.log('Percentage Penalty - percentage:', percentage, 'dailyRate:', dailyRate, 'amount:', amount);
                } else if (penaltyType === 'hourly_percentage' && shiftHours > 0) {
                    const hourlyPercentage = parseFloat($('#penaltyHourlyPercentage').val()) || 0;
                    const hoursInput = $('#penaltyHours').val(); // Get raw input value
                    let hours = parseFloat(hoursInput) || 0;
                    // Only validate hours if a value was entered
                    if (hoursInput !== '' && hours <= 0) {
                        hours = 0;
                        $('#penaltyHours').val('');
                        alert('يرجى إدخال عدد ساعات أكبر من صفر.');
                    } else if (hours > shiftHours) {
                        hours = shiftHours;
                        $('#penaltyHours').val(shiftHours);
                        alert(`عدد الساعات لا يمكن أن يتجاوز ${shiftHours} ساعة (ساعات الشيفت).`);
                    }
                    amount = hourlyRate * hourlyPercentage * hours;
                    console.log('Hourly Penalty - hourlyPercentage:', hourlyPercentage, 'hours:', hours, 'hourlyRate:', hourlyRate, 'amount:', amount);
                } else if (penaltyType === 'fixed') {
                    amount = parseFloat($('#penaltyAmount').val()) || 0;
                    console.log('Fixed Penalty - amount:', amount);
                }
                $('#penaltyCalculatedAmount').text(amount.toFixed(2));
            }

            // Calculate bonus amount and hourly rate
            function calculateBonus() {
                const baseSalary = parseFloat($('#bonus_base_salary').val()) || 0;
                let shiftHours = parseFloat($('#bonus_shift_hours').val()) || 0;
                const bonusType = $('input[name="bonus_type"]:checked').val();
                let amount = 0;
                let hourlyRate = 0;
                console.log('Bonus Calculation - baseSalary:', baseSalary, 'shiftHours:', shiftHours, 'bonusType:', bonusType);
                if (shiftHours > 0) {
                    hourlyRate = baseSalary / (30 * shiftHours);
                    $('#bonusHourlyRate').text(hourlyRate.toFixed(2));
                    $('#typeHourlyPercentageBonus').prop('disabled', false);
                } else {
                    $('#bonusHourlyRate').text('غير متاح');
                    $('#typeHourlyPercentageBonus').prop('disabled', true);
                    if (bonusType === 'hourly_percentage') {
                        $('#typePercentageBonus').prop('checked', true);
                        toggleBonusInputs();
                    }
                }
                if (bonusType === 'percentage') {
                    const percentage = parseFloat($('#bonusPercentage').val()) || 0;
                    const dailyRate = baseSalary / 30;
                    amount = dailyRate * percentage;
                    console.log('Percentage Bonus - percentage:', percentage, 'dailyRate:', dailyRate, 'amount:', amount);
                } else if (bonusType === 'hourly_percentage' && shiftHours > 0) {
                    const hourlyPercentage = parseFloat($('#bonusHourlyPercentage').val()) || 0;
                    const hoursInput = $('#bonusHours').val();
                    let hours = parseFloat(hoursInput) || 0;
                    if (hoursInput !== '' && hours <= 0) {
                        hours = 0;
                        $('#bonusHours').val('');
                        alert('يرجى إدخال عدد ساعات أكبر من صفر.');
                    } else if (hours > shiftHours) {
                        hours = shiftHours;
                        $('#bonusHours').val(shiftHours);
                        alert(`عدد الساعات لا يمكن أن يتجاوز ${shiftHours} ساعة (ساعات الشيفت).`);
                    }
                    amount = hourlyRate * hourlyPercentage * hours;
                    console.log('Hourly Bonus - hourlyPercentage:', hourlyPercentage, 'hours:', hours, 'hourlyRate:', hourlyRate, 'amount:', amount);
                } else if (bonusType === 'fixed') {
                    amount = parseFloat($('#bonusAmount').val()) || 0;
                    console.log('Fixed Bonus - amount:', amount);
                }
                $('#bonusCalculatedAmount').text(amount.toFixed(2));
            }

            // Initialize modals with employee data
            $('#addPenaltyModal').on('show.bs.modal', function (event) {
                
                const selectedEmployee = $('#employee_id option:selected');
                const employeeId = selectedEmployee.val();
                const baseSalary = parseFloat(selectedEmployee.data('base-salary')) || 0;
                let shiftHours = parseFloat(selectedEmployee.data('shift-hours')) || 0;
                const hireDate = selectedEmployee.data('hire-date') || '-';
                    $('#penaltyHireDate').val(hireDate);
                // Log employee data for debugging
                console.log('Penalty Modal - employeeId:', employeeId, 'baseSalary:', baseSalary, 'shiftHours:', shiftHours);
                $('#penalty_employee_id').val(employeeId);
                $('#penalty_base_salary').val(baseSalary);
                $('#penalty_shift_hours').val(shiftHours);
                // Reset form
                $('#penaltyName').val('');
                $('#penaltyPercentage').val('');
                $('#penaltyHourlyPercentage').val('');
                $('#penaltyHours').val('1');
                $('#penaltyAmount').val('');
                $('#typePercentage').prop('checked', true);
                // إخفاء حقل أجر الساعة افتراضيًا
                $('#penaltyHourlyRateSection').addClass('d-none');
                togglePenaltyInputs();
                calculatePenalty();
            });
            $('#addBonusModal').on('show.bs.modal', function (event) {
                const selectedEmployee = $('#employee_id option:selected');
                const employeeId = selectedEmployee.val();
                const baseSalary = parseFloat(selectedEmployee.data('base-salary')) || 0;
                let shiftHours = parseFloat(selectedEmployee.data('shift-hours')) || 0;
                console.log('Bonus Modal - employeeId:', employeeId, 'baseSalary:', baseSalary, 'shiftHours:', shiftHours);
                const hireDate = selectedEmployee.data('hire-date') || '-';
                $('#bonusHireDate').val(hireDate);
                $('#bonus_employee_id').val(employeeId);
                $('#bonus_base_salary').val(baseSalary);
                $('#bonus_shift_hours').val(shiftHours);
                // Reset form
                $('#bonusName').val('');
                $('#bonusPercentage').val('');
                $('#bonusHourlyPercentage').val('');
                $('#bonusHours').val('1');
                $('#bonusAmount').val('');
                $('#typePercentageBonus').prop('checked', true);
                // إخفاء حقل أجر الساعة افتراضيًا
                $('#bonusHourlyRateSection').addClass('d-none');
                toggleBonusInputs();
                calculateBonus();
            });
            // Bind change events for real-time calculations
            $('#penaltyPercentage, #penaltyHourlyPercentage, #penaltyHours, #penaltyAmount, input[name="penalty_type"]').on('change input', calculatePenalty);
            $('#bonusPercentage, #bonusHourlyPercentage, #bonusHours, #bonusAmount, input[name="bonus_type"]').on('change input', calculateBonus);
        });
    </script>
@endsection
