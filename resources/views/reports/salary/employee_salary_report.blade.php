@extends('layouts.app')

@section('title', 'تقرير مرتبات الموظف')

@section('content')
<div class="container-fluid" dir="rtl">
    <!-- Header -->
    <div class="card shadow-lg mb-4 border-0 rounded-lg">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 text-primary">
                        <i class="fas fa-file-invoice-dollar ml-2"></i>
                        تقرير مرتبات الموظف
                    </h4>
                    <p class="text-muted mb-0">عرض تفاصيل مرتبات الموظف من واقع المرتبات المعتمدة</p>
                </div>
                
                <div class="btn-group" role="group">
                    @if($employeeData && !empty($salaryReports))
                        <button type="button" onclick="printAllReports()" class="btn btn-primary px-4">
                            <i class="fas fa-print ml-2"></i>
                            طباعة جميع التقارير
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form method="GET" class="row g-3" id="filterForm">
                <div class="col-md-4">
                    <label class="text-muted mb-1">المشروع</label>
                    <select name="project_id" id="projectSelect" class="form-control" required>
                        <option value="">-- اختر المشروع --</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="text-muted mb-1">الموظف</label>
                    <select name="employee_id" id="employeeSelect" class="form-control" {{ !$selectedProjectId ? 'disabled' : '' }}>
                        <option value="">-- اختر الموظف --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" 
                                    data-status="{{ $employee->is_active ? 'active' : 'inactive' }}"
                                    {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}
                                    style="{{ !$employee->is_active ? 'color: #dc3545;' : '' }}">
                                {{ $employee->name }} (EMP-{{ $employee->id }})
                                @if(!$employee->is_active) - غير نشط @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="text-muted mb-1">من شهر</label>
                    <input type="month" name="start_month" class="form-control" value="{{ $startMonth }}">
                </div>
                
                <div class="col-md-2">
                    <label class="text-muted mb-1">إلى شهر</label>
                    <input type="month" name="end_month" class="form-control" value="{{ $endMonth }}">
                </div>
                
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="fas fa-search ml-2"></i>
                        بحث
                    </button>
                    <a href="{{ route('reports.salary.index') }}" class="btn btn-secondary px-4">
                        <i class="fas fa-redo ml-2"></i>
                        إعادة تعيين
                    </a>
                </div>
            </form>
        </div>
    </div>

    @if(isset($error))
        <div class="alert alert-danger text-center py-5">
            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
            <h5>{{ $error }}</h5>
        </div>
    @endif

    <!-- Summary Cards -->
    @if($employeeData && !empty($salaryReports))
        @php
            $totalNetSalary = 0;
            $totalWorkingDays = 0;
            $totalAbsenceDays = 0;
            $totalMealLyd = 0;
            $totalMealUsd = 0;
            $monthsCount = count($salaryReports);
            
            foreach($salaryReports as $report) {
                $totalNetSalary += $report['net_salary'];
                $totalWorkingDays += $report['actual_working_days'];
                $totalAbsenceDays += $report['absence_days'];
                $mealAmounts = \App\Support\MealAllowanceAmounts::fromRow($report);
                if ($mealAmounts['usd'] > 0) {
                    $totalMealUsd += $mealAmounts['usd'];
                } else {
                    $totalMealLyd += $mealAmounts['lyd'];
                }
            }
        @endphp
        
        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="summary-value">{{ $monthsCount }}</div>
                <div class="summary-label">عدد الأشهر</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-money-bill-wave"></i></div>
                <div class="summary-value">{{ number_format($totalNetSalary, 2) }}</div>
                <div class="summary-label">إجمالي المرتبات</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="summary-value">{{ number_format($totalWorkingDays) }}</div>
                <div class="summary-label">إجمالي أيام الحضور</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-calendar-times"></i></div>
                <div class="summary-value">{{ number_format($totalAbsenceDays) }}</div>
                <div class="summary-label">إجمالي أيام الغياب</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-utensils"></i></div>
                <div class="summary-value">
                    @if($totalMealLyd > 0){{ number_format($totalMealLyd, 2) }} LYD@endif
                    @if($totalMealLyd > 0 && $totalMealUsd > 0)<br>@endif
                    @if($totalMealUsd > 0){{ number_format($totalMealUsd, 2) }} USD@endif
                    @if($totalMealLyd <= 0 && $totalMealUsd <= 0)0@endif
                </div>
                <div class="summary-label">إجمالي بدل الإعاشة</div>
            </div>
        </div>
    @endif

    <!-- Report Cards -->
    @if($employeeData && !empty($salaryReports))
        <div id="allReportsContent">
            @foreach($salaryReports as $index => $report)
                <div class="report-card-wrapper">
                    <div class="report-card">
                        <!-- Month Badge -->
                        <div class="month-badge">
                            <i class="fas fa-calendar-alt"></i> {{ $report['month_name'] }}
                        </div>
                        
                        <!-- Report Header -->
                        <div class="report-header">
                            <div class="company-logo">
                                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
                            </div>
                            <h3>{{ config('app.company_name', 'شركة القمم العالية') }}</h3>
                            <h4>كشف مرتب الموظف</h4>
                            <div class="employee-name">{{ $report['employee_name'] }}</div>
                            @if(isset($report['approved_at']))
                                <div class="approval-date">تاريخ الاعتماد: {{ \Carbon\Carbon::parse($report['approved_at'])->format('Y-m-d H:i') }}</div>
                            @endif
                        </div>

                        <!-- Employee Info -->
                        <div class="employee-info">
                            <table class="info-table">
                                <tr>
                                    <td class="info-label">القسم</td>
                                    <td class="info-value">{{ $report['department_name'] }}</td>
                                    <td class="info-label">المشروع</td>
                                    <td class="info-value">{{ $report['project_name'] }}</td>
                                </tr>
                                <tr>
                                    <td class="info-label">الرقم الوظيفي</td>
                                    <td class="info-value">EMP-{{ $employeeData->id }}</td>
                                    <td class="info-label">الحالة</td>
                                    <td class="info-value">{{ $report['is_active'] ? 'نشط' : 'غير نشط' }}</td>
                                </tr>
                                <tr>
                                    <td class="info-label">أيام الحضور</td>
                                    <td class="info-value">{{ $report['actual_working_days'] }} يوم</td>
                                    <td class="info-label">أيام الغياب</td>
                                    <td class="info-value">{{ $report['absence_days'] > 0 ? $report['absence_days'] . ' يوم' : '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="info-label">المرتب الأساسي</td>
                                    <td class="info-value">{{ number_format($report['base_salary'], 2) }} {{ $report['currency'] }}</td>
                                    <td class="info-label">صافي المرتب</td>
                                    <td class="info-value net-salary">{{ number_format($report['net_salary'], 2) }} {{ $report['currency'] }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Salary Table -->
                        <table class="salary-table">
                            <thead>
                                <tr><th colspan="2">تفاصيل المرتب</th></tr>
                            </thead>
                            <tbody>
                                <tr class="section-additions"><td colspan="2">الإضافات</td></tr>
                                <tr><td class="label">الراتب الأساسي</td><td class="amount">{{ number_format($report['base_salary'], 2) }} {{ $report['currency'] }}</td></tr>
                                @if($report['housing_allowance'] > 0)<tr><td class="label">بدل السكن</td><td class="amount">+ {{ number_format($report['housing_allowance'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['transportation_allowance'] > 0)<tr><td class="label">بدل المواصلات</td><td class="amount">+ {{ number_format($report['transportation_allowance'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['food_allowance'] > 0)<tr><td class="label">بدل الغذاء</td><td class="amount">+ {{ number_format($report['food_allowance'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['other_allowances'] > 0)<tr><td class="label">بدلات أخرى</td><td class="amount">+ {{ number_format($report['other_allowances'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['overtime_amount'] > 0)<tr><td class="label">ساعات إضافية ({{ $report['overtime_hours'] }} ساعة)</td><td class="amount">+ {{ number_format($report['overtime_amount'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['bonus_amount'] > 0)<tr><td class="label">مكافآت</td><td class="amount">+ {{ number_format($report['bonus_amount'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                
                                <tr class="section-deductions"><td colspan="2">الاستقطاعات</td></tr>
                                @if($report['absence_deduction'] > 0)<tr><td class="label">خصم الغياب ({{ $report['absence_days'] }} يوم)</td><td class="amount text-danger">- {{ number_format($report['absence_deduction'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['late_deduction'] > 0)<tr><td class="label">خصم التأخير</td><td class="amount text-danger">- {{ number_format($report['late_deduction'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['penalties_amount'] > 0)<tr><td class="label">خصومات أخرى</td><td class="amount text-danger">- {{ number_format($report['penalties_amount'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['social_security'] > 0)<tr><td class="label">التأمينات الاجتماعية</td><td class="amount text-danger">- {{ number_format($report['social_security'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['income_tax'] > 0)<tr><td class="label">ضريبة الدخل</td><td class="amount text-danger">- {{ number_format($report['income_tax'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                @if($report['total_advances'] > 0)<tr><td class="label">خصم السلف</td><td class="amount text-danger">- {{ number_format($report['total_advances'], 2) }} {{ $report['currency'] }}</td></tr>@endif
                                
                                @php $mealRow = \App\Support\MealAllowanceAmounts::fromRow($report); @endphp
                                @if(($mealRow['lyd'] + $mealRow['usd']) > 0)
                                <tr class="meal-row">
                                    <td class="label">🥘 بدل الإعاشة</td>
                                    <td class="amount text-success">+ {{ number_format($mealRow['separate'] ? $mealRow['lyd'] : $report['meal_allowance'], 2) }} {{ $mealRow['separate'] ? 'LYD' : $report['currency'] }}<br>
                                        <small>({{ number_format($report['meal_amount_per_day'], 2) }} × {{ $report['actual_attendance_days_for_meal'] }} يوم)</small>
                                    </td>
                                </tr>
                                @endif
                                
                                <tr class="total-row">
                                    <td class="label"><strong>صافي المرتب المستحق</strong></td>
                                    <td class="amount net-amount">
                                        <strong>{{ number_format($report['net_salary'], 2) }} {{ $report['currency'] }}</strong>
                                        @if($mealRow['separate'])
                                            <br><strong>+ {{ number_format($mealRow['lyd'], 2) }} LYD إعاشة</strong>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Exempted Penalties -->
                        @if($report['total_exempted_penalties'] > 0)
                        <div class="exempted-box">
                            <div class="exempted-title">خصومات معفية: {{ number_format($report['total_exempted_penalties'], 2) }} {{ $report['currency'] }}</div>
                            @foreach($report['exempted_penalty_types'] as $type => $details)
                                <div class="exempted-item">{{ $type }} ({{ $details['count'] }}) : {{ number_format($details['total'], 2) }}</div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Penalties Details -->
                        @if(!empty($report['penalties_details']))
                        <div class="details-section">
                            <div class="details-title">📋 تفاصيل الخصومات</div>
                            <table class="details-table">
                                <thead><tr><th>#</th><th>نوع الخصم</th><th>المبلغ</th><th>التاريخ</th></tr></thead>
                                <tbody>
                                    @foreach($report['penalties_details'] as $idx => $penalty)
                                    <tr><td>{{ $idx + 1 }}</td><td>{{ $penalty['name'] ?? 'خصم' }}</td><td class="text-danger">{{ number_format($penalty['amount'] ?? 0, 2) }}</td><td>{{ $penalty['applied_date'] ?? '-' }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        <!-- Bonuses Details -->
                        @if(!empty($report['bonuses_details']))
                        <div class="details-section">
                            <div class="details-title">🎁 تفاصيل المكافآت</div>
                            <table class="details-table">
                                <thead><tr><th>#</th><th>الوصف</th><th>المبلغ</th><th>التاريخ</th></tr></thead>
                                <tbody>
                                    @foreach($report['bonuses_details'] as $idx => $bonus)
                                    <tr><td>{{ $idx + 1 }}</td><td>{{ $bonus['notes'] ?? 'مكافأة' }}</td><td class="text-success">+ {{ number_format($bonus['amount'] ?? 0, 2) }}</td><td>{{ $bonus['applied_date'] ?? '-' }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        <!-- Leave Details -->
                        @if(!empty($report['leave_details']))
                        <div class="details-section">
                            <div class="details-title">📅 تفاصيل الأجازات</div>
                            <table class="details-table">
                                <thead><tr><th>#</th><th>النوع</th><th>من</th><th>إلى</th><th>أيام</th></tr></thead>
                                <tbody>
                                    @foreach($report['leave_details'] as $idx => $leave)
                                    <tr><td>{{ $idx + 1 }}</td><td>{{ $leave['type'] ?? '-' }}</td><td>{{ $leave['start_date'] ?? '-' }}</td><td>{{ $leave['end_date'] ?? '-' }}</td><td>{{ $leave['days'] ?? 0 }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        

                        <div class="report-footer">
                            تم إنشاء التقرير بواسطة نظام إدارة الرواتب - {{ now()->format('Y-m-d H:i:s') }}
                        </div>
                    </div>
                </div>
                
                @if(!$loop->last)
                    <div class="page-break"></div>
                @endif
            @endforeach
        </div>
    @elseif($selectedProjectId && $selectedEmployeeId)
        <div class="alert alert-warning text-center py-5">
            <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
            <h4>لا يوجد راتب معتمد للموظف في الفترة المحددة</h4>
        </div>
    @elseif($selectedProjectId)
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-user-circle fa-3x mb-3"></i>
            <h4>يرجى اختيار موظف</h4>
        </div>
    @elseif($projects->count() > 0)
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-building fa-3x mb-3"></i>
            <h4>يرجى اختيار مشروع ثم موظف</h4>
        </div>
    @else
        <div class="alert alert-warning text-center py-5">
            <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
            <h4>لا توجد مشاريع متاحة لك</h4>
        </div>
    @endif
</div>

<style>
/* ========== SUMMARY CARDS ========== */
.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 30px;
}
.summary-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
}
.summary-icon { font-size: 28px; margin-bottom: 8px; color: #0d47a1; }
.summary-value { font-size: 24px; font-weight: bold; color: #0d47a1; }
.summary-label { font-size: 13px; color: #666; }

/* ========== REPORT CARD ========== */
.report-card-wrapper {
    margin-bottom: 30px;
    border: 1px solid #0d47a1;
    border-radius: 12px;
    background: white;
    overflow: hidden;
}
.report-card {
    padding: 20px;
}
.month-badge {
    background: #0d47a1;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    display: inline-block;
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: bold;
}
.report-header {
    text-align: center;
    margin-bottom: 20px;
}
.company-logo img {
    max-height: 65px;
    margin-bottom: 8px;
}
.report-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: bold;
}
.report-header h4 {
    margin: 5px 0;
    font-size: 16px;
}
.employee-name {
    font-size: 15px;
    font-weight: bold;
    margin-top: 5px;
}
.approval-date {
    font-size: 11px;
    color: #666;
    margin-top: 3px;
}

/* ========== INFO TABLE ========== */
.info-table {
    width: 100%;
    border-collapse: collapse;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 13px;
}
.info-table td {
    padding: 8px 12px;
    border: 1px solid #e0e0e0;
}
.info-label {
    font-weight: bold;
    background: #e9ecef;
    width: 18%;
}
.info-value {
    width: 32%;
}
.net-salary {
    color: #28a745;
    font-weight: bold;
}

/* ========== SALARY TABLE ========== */
.salary-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
    font-size: 13px;
}
.salary-table th {
    background: #0d47a1;
    color: white;
    padding: 10px;
    text-align: center;
}
.salary-table td {
    padding: 8px 12px;
    border-bottom: 1px solid #e0e0e0;
}
.salary-table .label {
    width: 65%;
}
.salary-table .amount {
    text-align: left;
    direction: ltr;
}
.section-additions td, .section-deductions td {
    background: #f0f0f0;
    font-weight: bold;
    padding: 8px 12px;
}
.section-additions td { color: #2e7d32; }
.section-deductions td { color: #c62828; }
.meal-row { background: #fff8e1; }
.total-row { background: #e3f2fd; }
.total-row td { padding: 10px 12px; border-top: 2px solid #0d47a1; }
.net-amount { font-size: 16px; color: #0d47a1; }
.text-danger { color: #c62828; }
.text-success { color: #2e7d32; }

/* ========== EXEMPTED BOX ========== */
.exempted-box {
    background: #fff5f5;
    border: 1px solid #ffcdd2;
    border-radius: 8px;
    padding: 10px;
    margin-bottom: 15px;
    font-size: 12px;
}
.exempted-title {
    font-weight: bold;
    color: #c62828;
    margin-bottom: 5px;
}
.exempted-item {
    margin: 3px 0;
    padding-right: 15px;
}

/* ========== DETAILS SECTION ========== */
.details-section {
    margin-top: 15px;
    border-top: 1px dashed #ddd;
    padding-top: 10px;
}
.details-title {
    font-weight: bold;
    margin-bottom: 10px;
    font-size: 14px;
}
.details-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
.details-table th, .details-table td {
    border: 1px solid #ddd;
    padding: 6px;
    text-align: center;
}
.details-table th {
    background: #f5f5f5;
}

/* ========== SIGNATURES ========== */
.signature-section {
    margin-top: 25px;
    display: flex;
    justify-content: space-between;
    padding: 0 10px;
}
.signature-box {
    text-align: center;
    width: 23%;
    font-size: 12px;
    font-weight: bold;
}
.signature-line {
    border-top: 0.5px solid #000;
    width: 100%;
    margin: 10px auto 0;
}
.report-footer {
    margin-top: 15px;
    text-align: center;
    font-size: 11px;
    color: #999;
    border-top: 1px solid #eee;
    padding-top: 10px;
}

/* ========== PAGE BREAK ========== */
.page-break {
    page-break-after: always;
    break-after: page;
}

/* ========== TOM SELECT ========== */
.ts-control {
    border: 1px solid #ced4da !important;
    border-radius: 8px !important;
    min-height: 42px !important;
}

/* ========== PRINT STYLES ========== */
@media print {
    @page {
        size: A4;
        margin: 10mm;
    }
    
    .btn, form, .card-header .btn-group, .summary-cards, .card, .card-body {
        display: none !important;
    }
    
    body {
        background: white;
        padding: 0;
        margin: 0;
    }
    
    .report-card-wrapper {
        border: 1px solid #ccc;
        box-shadow: none;
        margin-bottom: 0;
        page-break-after: always;
        break-after: page;
    }
    
    .report-card {
        padding: 15px;
    }
    
    .company-logo img {
        max-height: 45px !important;
    }
    
    .month-badge {
        background: #0d47a1 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        font-size: 12px;
        padding: 4px 12px;
    }
    
    .report-header h3 {
        font-size: 16px;
    }
    
    .report-header h4 {
        font-size: 14px;
    }
    
    .employee-name {
        font-size: 13px;
    }
    
    .info-table {
        font-size: 11px;
    }
    
    .info-table td {
        padding: 5px 8px;
    }
    
    .salary-table {
        font-size: 11px;
    }
    
    .salary-table th {
        background: #0d47a1 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        padding: 6px;
    }
    
    .salary-table td {
        padding: 5px 8px;
    }
    
    .section-additions td, .section-deductions td {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        padding: 5px 8px;
    }
    
    .total-row {
        background: #e3f2fd !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .net-amount {
        font-size: 14px;
    }
    
    .details-section {
        margin-top: 10px;
    }
    
    .details-title {
        font-size: 12px;
        margin-bottom: 6px;
    }
    
    .details-table {
        font-size: 10px;
    }
    
    .details-table th, .details-table td {
        padding: 4px;
    }
    
    .signature-section {
        margin-top: 20px;
    }
    
    .signature-box {
        font-size: 11px;
    }
    
    .signature-line {
        margin-top: 8px;
    }
    
    .report-footer {
        font-size: 9px;
        margin-top: 10px;
        padding-top: 8px;
    }
    
    .exempted-box {
        font-size: 10px;
        padding: 6px;
    }
}
</style>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const employeeSelect = document.getElementById('employeeSelect');
    if (employeeSelect && typeof TomSelect !== 'undefined') {
        new TomSelect(employeeSelect, {
            plugins: ['remove_button', 'dropdown_input'],
            create: false,
            maxItems: 1,
            placeholder: '🔍 ابحث عن موظف...',
            searchField: ['text'],
            render: {
                option: function(data, escape) {
                    let isInactive = data.value && employeeSelect.querySelector(`option[value="${data.value}"]`)?.getAttribute('data-status') === 'inactive';
                    let style = isInactive ? 'color: #dc3545; background-color: #fff5f5; font-weight: bold;' : '';
                    return `<div class="option" style="${style}"><i class="fas fa-user-circle text-primary me-2"></i> ${escape(data.text)}</div>`;
                },
                item: function(data, escape) {
                    let isInactive = data.value && employeeSelect.querySelector(`option[value="${data.value}"]`)?.getAttribute('data-status') === 'inactive';
                    let style = isInactive ? 'background: #dc3545; color: white;' : 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);';
                    return `<div class="item" style="${style}"><i class="fas fa-user me-1"></i> ${escape(data.text)}</div>`;
                }
            }
        });
    }
});

document.getElementById('projectSelect')?.addEventListener('change', function() {
    document.getElementById('employeeSelect').disabled = !this.value;
    if (this.value) {
        const employeeTomSelect = document.getElementById('employeeSelect').tomselect;
        if (employeeTomSelect) employeeTomSelect.clear();
    }
});

function printAllReports() {
    const content = document.getElementById('allReportsContent').innerHTML;
    const w = window.open('', '_blank', 'width=1000,height=800');
    w.document.write(`<!DOCTYPE html><html dir="rtl"><head><meta charset="UTF-8"><title>تقارير مرتبات الموظف</title>
    <style>
        @page { size: A4; margin: 10mm; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; direction: rtl; padding: 0; margin: 0; background: white; }
        .report-card-wrapper { border: 1px solid #ccc; margin-bottom: 0; padding: 15px; page-break-after: always; }
        .report-card { background: white; }
        .month-badge { background: #0d47a1; color: white; display: inline-block; padding: 4px 12px; border-radius: 20px; margin-bottom: 12px; font-size: 12px; }
        .company-logo img { max-height: 45px; }
        .report-header { text-align: center; margin-bottom: 15px; }
        .report-header h3 { font-size: 16px; margin: 3px 0; }
        .report-header h4 { font-size: 14px; margin: 3px 0; }
        .employee-name { font-size: 13px; font-weight: bold; }
        .info-table { width: 100%; border-collapse: collapse; font-size: 11px; margin-bottom: 12px; }
        .info-table td { border: 1px solid #ddd; padding: 5px 8px; }
        .info-label { font-weight: bold; background: #f5f5f5; }
        .salary-table { width: 100%; border-collapse: collapse; font-size: 11px; margin-bottom: 12px; }
        .salary-table th { background: #0d47a1; color: white; padding: 6px; }
        .salary-table td { border-bottom: 1px solid #ddd; padding: 5px 8px; }
        .section-additions td, .section-deductions td { background: #f0f0f0; font-weight: bold; }
        .total-row { background: #e3f2fd; }
        .net-amount { font-size: 14px; font-weight: bold; }
        .details-table { width: 100%; border-collapse: collapse; font-size: 10px; margin-bottom: 10px; }
        .details-table th, .details-table td { border: 1px solid #ddd; padding: 4px; text-align: center; }
        .signature-section { display: flex; justify-content: space-between; margin-top: 20px; }
        .signature-box { text-align: center; width: 23%; font-size: 11px; font-weight: bold; }
        .signature-line { border-top: 0.5px solid #000; width: 100%; margin: 8px auto 0; }
        .report-footer { text-align: center; font-size: 9px; margin-top: 12px; padding-top: 8px; border-top: 1px solid #ddd; }
        .text-danger { color: #c62828; }
        .text-success { color: #2e7d32; }
    </style></head><body>${content}</body></html>`);
    w.document.close();
    setTimeout(() => { w.print(); setTimeout(() => w.close(), 500); }, 500);
}
</script>
@endsection