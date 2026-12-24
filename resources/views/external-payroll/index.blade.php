@extends('layouts.app')

@section('title', 'مراقبة صرف المرتبات')

@section('content')
<style>
    /* إحصائيات جديدة */
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-left: 4px solid;
        transition: transform 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
    }
    
    .stat-card.total {
        border-left-color: #3498db;
        background: linear-gradient(135deg, #f0f9ff 0%, #e6f3ff 100%);
    }
    
    .stat-card.paid {
        border-left-color: #27ae60;
        background: linear-gradient(135deg, #f0fff4 0%, #e6ffed 100%);
    }
    
    .stat-card.pending {
        border-left-color: #f39c12;
        background: linear-gradient(135deg, #fff9e6 0%, #fff4d6 100%);
    }
    
    .stat-card.refunded {
        border-left-color: #e74c3c;
        background: linear-gradient(135deg, #ffe6e6 0%, #ffd6d6 100%);
    }
    
    .stat-card.remaining {
        border-left-color: #e74c3c;
        background: linear-gradient(135deg, #ffe6e6 0%, #ffd6d6 100%);
    }
    
    .stat-card.usd {
        border-left-color: #8e44ad;
        background: linear-gradient(135deg, #f4ecf7 0%, #ebdef0 100%);
    }
    
    .stat-icon {
        font-size: 30px;
        margin-bottom: 10px;
        opacity: 0.8;
    }
    
    .stat-value {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .stat-label {
        color: #666;
        font-size: 13px;
        margin-bottom: 5px;
        font-weight: 500;
    }
    
    .stat-details {
        font-size: 11px;
        color: #888;
        margin-top: 5px;
    }
    
    .stat-details .text-info {
        color: #17a2b8 !important;
    }
    
    /* تبويبات */
    .nav-tabs-custom {
        border-bottom: 2px solid #dee2e6;
        background: #f8f9fa;
        padding: 0 15px;
    }
    
    .nav-tabs-custom .nav-link {
        border: none;
        font-weight: bold;
        color: #6c757d;
        padding: 10px 20px;
        margin-right: 5px;
        border-radius: 5px 5px 0 0;
    }
    
    .nav-tabs-custom .nav-link.active {
        color: #3498db;
        background-color: white;
        border-bottom: 3px solid #3498db;
    }
    
    .nav-tabs-custom .nav-link .badge {
        font-size: 11px;
        margin-left: 5px;
    }
    
    /* علامات الحالة */
    .badge-sm {
        font-size: 10px;
        padding: 2px 6px;
        font-weight: normal;
    }
    
    /* تحسين شكل ID */
    .text-muted .fa-id-card {
        color: #6c757d;
    }
    
    /* تنسيق الجداول */
    .table-container {
        background: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-top: 20px;
    }
    
    .table-title {
        font-size: 18px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f8f9fa;
    }
    
    /* فلترات */
    .filter-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .filter-title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #2c3e50;
        display: flex;
        align-items: center;
    }

    /* تنسيق النوت */
    .notes-tooltip {
        cursor: help;
        border-bottom: 1px dashed #6c757d;
    }
    
    .notes-tooltip:hover {
        background-color: #f8f9fa;
    }
    
    .note-manual {
        background-color: #fff3cd;
        color: #856404;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 11px;
        display: inline-block;
    }

    /* صف المستلم - لون مختلف */
    .row-received-by {
        background-color: #e3f2fd !important;
        border-right: 3px solid #2196f3;
    }
    
    .received-by-message {
        background-color: #e8f5e9;
        color: #2e7d32;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
    }
    
    .received-by-message i {
        font-size: 13px;
    }
    
    /* تنسيق خاص لصف المستلم في الجدول */
    .employee-row-has-receiver {
        background-color: #fff5f5 !important;
        border-left: 4px solid #e74c3c;
        border-right: 1px solid #ffcdd2;
    }

    .employee-row-has-receiver:hover {
        background-color: #ffebee !important;
    }

    .received-by-message {
        background-color: #ffebee !important;
        color: #c62828;
        padding: 6px 12px; 
        border-radius: 8px; 
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        border: 1px solid #ffcdd2;
    }

    .received-by-message i {
        font-size: 13px;
        color: #e74c3c;
    }

    /* عملة الصرف الفعلية */
    .actual-currency-badge {
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 12px;
    }
</style>

<div class="container-fluid py-3">
    <!-- العنوان الرئيسي -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center bg-dark text-white py-3">
                    <h1 class="mb-2" style="font-size: 24px;">
                        <i class="fas fa-chart-line me-2 text-primary"></i>
                        لوحة مراقبة صرف المرتبات
                    </h1>
                    <p class="mb-0 text-light" style="font-size: 14px;">
                        مقارنة بين المرتبات المعتمدة والمنصرفة والمستردة
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- فلترات البحث -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="filter-card">
                <div class="filter-title">
                    <i class="fas fa-filter me-2"></i>فلترة البيانات
                </div>
                <form id="filterForm" method="GET" action="{{ route('external-payroll.index') }}">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label class="form-label fw-bold">المشروع</label>
                            <select name="project_id" id="projectFilter" class="form-select">
                                <option value="">جميع المشاريع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                        {{ $selectedProject == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-5">
                            <label class="form-label fw-bold">الشهر</label>
                            <select name="month" id="monthFilter" class="form-select">
                                <option value="">جميع الأشهر</option>
                                @foreach($availableMonths as $month)
                                    <option value="{{ $month['value'] }}" 
                                        {{ $selectedMonth == $month['value'] ? 'selected' : '' }}>
                                        {{ $month['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-1"></i>بحث
                                </button>
                                <button type="button" onclick="clearFilters()" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- الإحصائيات -->
    <div class="row mb-3">
        <!-- إجمالي الموظفين -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card total">
                <div class="stat-icon text-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value text-primary">
                    {{ $stats['total_approved'] }}
                </div>
                <div class="stat-label">إجمالي الموظفين</div>
                <div class="stat-details">المعتمدين لهذا الشهر</div>
            </div>
        </div>
        
        <!-- إجمالي المعتمد (LYD) -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card total">
                <div class="stat-icon text-primary">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="stat-value text-primary">
                    {{ number_format($stats['total_approved_amount_lyd'], 2) }} LYD
                </div>
                <div class="stat-label">إجمالي المعتمد (LYD)</div>
                <div class="stat-details">
                    {{ $stats['total_approved_lyd_count'] ?? 0 }} موظف
                    @if(($stats['total_approved_usd_count'] ?? 0) > 0)
                        <br><span class="text-info">+ {{ number_format($stats['total_approved_amount_usd'], 2) }} USD ({{ $stats['total_approved_usd_count'] ?? 0 }} موظف)</span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- إجمالي المنصرف (LYD) -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card paid">
                <div class="stat-icon text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value text-success">
                    {{ number_format($stats['total_paid_amount_lyd'], 2) }} LYD
                </div>
                <div class="stat-label">إجمالي المنصرف (LYD)</div>
                <div class="stat-details">
                    {{ $stats['total_paid_count_lyd'] }} موظف
                    @if($stats['total_paid_amount_usd'] > 0)
                        <br><span class="text-info">+ {{ number_format($stats['total_paid_amount_usd'], 2) }} USD ({{ $stats['total_paid_count_usd'] }} موظف)</span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- المسترد للخزينة -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card refunded">
                <div class="stat-icon text-danger">
                    <i class="fas fa-undo-alt"></i>
                </div>
                <div class="stat-value text-danger">
                    {{ number_format($stats['total_refunded_amount_lyd'], 2) }} LYD
                </div>
                <div class="stat-label">المسترد للخزينة</div>
                <div class="stat-details">
                    {{ $stats['total_refunded'] ?? 0 }} موظف
                    @if(($stats['total_refunded_amount_usd'] ?? 0) > 0)
                        <br><span class="text-info">+ {{ number_format($stats['total_refunded_amount_usd'], 2) }} USD</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- تبويبات -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <ul class="nav nav-tabs nav-tabs-custom" id="payrollTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="paid-tab" data-bs-toggle="tab" data-bs-target="#paid" type="button" role="tab">
                                تم الصرف
                                <span class="badge bg-success">{{ $stats['total_paid'] }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                                قيد الانتظار
                                <span class="badge bg-warning">{{ $stats['total_pending'] }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="refunded-tab" data-bs-toggle="tab" data-bs-target="#refunded" type="button" role="tab">
                                مسترد للخزينة
                                <span class="badge bg-danger">{{ $stats['total_refunded'] ?? 0 }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                                جميع الموظفين
                                <span class="badge bg-primary">{{ $stats['total_approved'] }}</span>
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content p-3" id="payrollTabsContent">
                        
                        <!-- ========================================== -->
                        <!-- تبويب تم الصرف -->
                        <!-- ========================================== -->
                        <div class="tab-pane fade" id="paid" role="tabpanel">
                            <div class="table-container">
                                <div class="table-title">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    الموظفون الذين تم صرف مرتباتهم
                                </div>
                                @if(count($paidEmployees) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered DataTable">
                                            <thead class="table-success">
                                                <tr>
                                                    <th class="text-center" width="50">#</th>
                                                    <th class="text-center">الموظف</th>
                                                    <th class="text-center">القسم</th>
                                                    <th class="text-center">المشروع</th>
                                                    <th class="text-center">الشهر</th>
                                                    <th class="text-center">الراتب المعتمد</th>
                                                    <th class="text-center">عملة الصرف</th>
                                                    <th class="text-center">الراتب المنصرف</th>
                                                    <th class="text-center">تاريخ الصرف</th>
                                                    <th class="text-center">الحالة</th>
                                                </tr>
                                            </thead>
                                            <tbody>
@foreach($paidEmployees as $index => $employee)
    @php
        $hasReceiver = isset($employee['received_by']) && $employee['received_by'];
        $actualCurrency = $employee['actual_currency'] ?? $employee['currency'];
    @endphp
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>
            <strong>{{ $employee['employee_name'] }}</strong>
            <br>
            <small class="text-muted">
                <i class="fas fa-id-card me-1"></i>EMP-{{ $employee['employee_id'] }}
                @if($employee['is_active'])
                    <span class="badge bg-success ms-1" style="font-size: 0.7rem; padding: 0.25em 0.4em;">
                        <i class="fas fa-user-check me-1"></i>نشط
                    </span>
                @else
                    <span class="badge bg-danger ms-1" style="font-size: 0.7rem; padding: 0.25em 0.4em;">
                        <i class="fas fa-user-slash me-1"></i>غير نشط
                    </span>
                @endif
            </small>
            @if($hasReceiver)
                <div class="received-by-message">
                    <i class="fas fa-user-check"></i>
                    تم الاستلام نيابة عن الموظف بواسطة: <strong>{{ $employee['received_by'] }}</strong>
                </div>
            @endif
        </td>
        <td>{{ $employee['department_name'] }}</td>
        <td>{{ $employee['project_name'] }}</td>
        <td>{{ $employee['month_name'] }}</td>
        <td>
            <span class="badge bg-light text-dark">
                {{ number_format($employee['net_salary'], 2) }} {{ $employee['currency'] }}
            </span>
        </td>
        <td>
            @if($actualCurrency == 'LYD')
                <span class="badge bg-success actual-currency-badge">
                    <i class="fas fa-lira-sign me-1"></i> دينار
                </span>
            @else
                <span class="badge bg-info actual-currency-badge">
                    <i class="fas fa-dollar-sign me-1"></i> دولار
                </span>
            @endif
        </td>
        <td>
            @if($actualCurrency == 'LYD')
                <span class="badge bg-success">
                    {{ number_format($employee['actual_amount_lyd'] ?? $employee['paid_net_salary'], 2) }} LYD
                </span>
            @else
                <span class="badge bg-info">
                    {{ number_format($employee['actual_amount_usd'] ?? $employee['net_salary'], 2) }} USD
                </span>
            @endif
            @if(($employee['currency'] ?? '') === 'USD' && ($employee['meal_allowance_lyd'] ?? 0) > 0)
                <br><small class="text-success">+ {{ number_format($employee['meal_allowance_lyd'], 2) }} LYD إعاشة</small>
            @endif
        </td>
        <td>
            <small class="text-danger">
                {{ \Carbon\Carbon::parse($employee['paid_at'])->format('Y-m-d H:i') }}
            </small>
        </td>
        <td>
            @php
                $paymentType = $employee['payment_type'] ?? null;
            @endphp
            
            @if(!$paymentType)
                <span class="badge bg-success">
                    <i class="fas fa-check-circle me-1"></i> تم الصرف
                </span>
            @elseif($paymentType == 'cash')
                <span class="badge bg-success">
                    <i class="fas fa-money-bill-wave me-1"></i> تم الصرف (كاش)
                </span>
            @elseif($paymentType == 'bank')
                <span class="badge bg-success">
                    <i class="fas fa-university me-1"></i> تم الصرف (مصرف)
                </span>
            @else
                <span class="badge bg-success">
                    <i class="fas fa-check-circle me-1"></i> تم الصرف
                </span>
            @endif
        </td>
    </tr>
@endforeach
</tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                            <h4>لا توجد بيانات</h4>
                                            <p>لم يتم صرف أي مرتبات حسب معايير البحث</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- ========================================== -->
                        <!-- تبويب قيد الانتظار -->
                        <!-- ========================================== -->
                        <div class="tab-pane fade" id="pending" role="tabpanel">
                            <div class="table-container">
                                <div class="table-title">
                                    <i class="fas fa-clock text-warning me-2"></i>
                                    الموظفون قيد انتظار الصرف
                                </div>
                                @if(count($pendingEmployees) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered DataTable">
                                            <thead class="table-warning">
                                                <tr>
                                                    <th class="text-center" width="50">#</th>
                                                    <th class="text-center">الموظف</th>
                                                    <th class="text-center">القسم</th>
                                                    <th class="text-center">المشروع</th>
                                                    <th class="text-center">الشهر</th>
                                                    <th class="text-center">الراتب المعتمد</th>
                                                    <th class="text-center">عملة الصرف المتوقعة</th>
                                                    <th class="text-center">المبلغ</th>
                                                    <th class="text-center">الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($pendingEmployees as $index => $employee)
                                                    @php
                                                        $actualCurrency = $employee['actual_currency'] ?? $employee['currency'];
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <strong>{{ $employee['employee_name'] }}</strong>
                                                            <br>
                                                            <small class="text-muted">
                                                                <i class="fas fa-id-card me-1"></i>EMP-{{ $employee['employee_id'] }}
                                                                @if($employee['is_active'])
                                                                    <span class="badge bg-success badge-sm ms-1" style="font-size: 0.7rem; padding: 0.25em 0.4em;">
                                                                        <i class="fas fa-user-check me-1"></i>نشط
                                                                    </span>
                                                                @else
                                                                    <span class="badge bg-danger badge-sm ms-1" style="font-size: 0.7rem; padding: 0.25em 0.4em;">
                                                                        <i class="fas fa-user-slash me-1"></i>غير نشط
                                                                    </span>
                                                                @endif
                                                            </small>
                                                        </td>
                                                        <td>{{ $employee['department_name'] }}</td>
                                                        <td>{{ $employee['project_name'] }}</td>
                                                        <td>{{ $employee['month_name'] }}</td>
                                                        <td>
                                                            <span class="badge bg-light text-dark">
                                                                {{ number_format($employee['net_salary'], 2) }} {{ $employee['currency'] }}
                                                            </span>
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ number_format($employee['net_salary_in_lyd'], 2) }} LYD
                                                            </small>
                                                            @if(($employee['meal_allowance_lyd'] ?? 0) > 0 && ($employee['currency'] ?? '') === 'USD')
                                                                <br><small class="text-success">+ {{ number_format($employee['meal_allowance_lyd'], 2) }} LYD إعاشة</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($actualCurrency == 'LYD')
                                                                <span class="badge bg-success actual-currency-badge">
                                                                    <i class="fas fa-lira-sign me-1"></i> دينار
                                                                </span>
                                                            @else
                                                                <span class="badge bg-info actual-currency-badge">
                                                                    <i class="fas fa-dollar-sign me-1"></i> دولار
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($actualCurrency == 'LYD')
                                                                <span class="badge bg-warning text-dark">
                                                                    {{ number_format($employee['actual_amount_lyd'] ?? $employee['net_salary_in_lyd'], 2) }} LYD
                                                                </span>
                                                            @else
                                                                <span class="badge bg-warning text-dark">
                                                                    {{ number_format($employee['actual_amount_usd'] ?? $employee['net_salary'], 2) }} USD
                                                                </span>
                                                            @endif
                                                            @if(($employee['currency'] ?? '') === 'USD' && ($employee['meal_allowance_lyd'] ?? 0) > 0)
                                                                <br><small class="text-success">+ {{ number_format($employee['meal_allowance_lyd'], 2) }} LYD إعاشة</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @can('صرف مرتبات يدوي')
                                                            <div class="d-flex gap-1 justify-content-center">
                                                                <button class="btn btn-sm btn-outline-primary" 
                                                                        onclick="markAsPaid({{ $employee['employee_id'] }}, '{{ $employee['month'] }}', {{ $employee['project_id'] }})">
                                                                    <i class="fas fa-check me-1"></i> الصرف الآن
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-danger" 
                                                                        onclick="refundToTreasury({{ $employee['employee_id'] }}, '{{ $employee['month'] }}', {{ $employee['project_id'] }})">
                                                                    <i class="fas fa-undo-alt me-1"></i> استرجاع
                                                                </button>
                                                            </div>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                                            <h4>لا توجد بيانات</h4>
                                            <p>جميع المرتبات تم صرفها أو استرجاعها حسب معايير البحث</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- تبويب مسترد للخزينة -->
                        <!-- ========================================== -->
                        <div class="tab-pane fade" id="refunded" role="tabpanel">
                            <div class="table-container">
                                <div class="table-title">
                                    <i class="fas fa-undo-alt text-danger me-2"></i>
                                    الموظفون المستردون للخزينة
                                </div>
                                @if(isset($refundedEmployees) && count($refundedEmployees) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered DataTable">
                                            <thead class="table-danger">
                                                <tr>
                                                    <th class="text-center" width="50">#</th>
                                                    <th class="text-center">الموظف</th>
                                                    <th class="text-center">القسم</th>
                                                    <th class="text-center">المشروع</th>
                                                    <th class="text-center">الشهر</th>
                                                    <th class="text-center">الراتب</th>
                                                    <th class="text-center">عملة الصرف</th>
                                                    <th class="text-center">تاريخ الاسترجاع</th>
                                                    <th class="text-center">تم بواسطة</th>
                                                    <th class="text-center">السبب</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($refundedEmployees as $index => $employee)
                                                    @php
                                                        $actualCurrency = $employee['actual_currency'] ?? $employee['currency'];
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <strong>{{ $employee['employee_name'] }}</strong>
                                                            <br>
                                                            <small class="text-muted">
                                                                <i class="fas fa-id-card me-1"></i>EMP-{{ $employee['employee_id'] }}
                                                                @if($employee['is_active'])
                                                                    <span class="badge bg-success badge-sm ms-1" style="font-size: 0.7rem; padding: 0.25em 0.4em;">
                                                                        <i class="fas fa-user-check me-1"></i>نشط
                                                                    </span>
                                                                @else
                                                                    <span class="badge bg-danger badge-sm ms-1" style="font-size: 0.7rem; padding: 0.25em 0.4em;">
                                                                        <i class="fas fa-user-slash me-1"></i>غير نشط
                                                                    </span>
                                                                @endif
                                                            </small>
                                                        </td>
                                                        <td>{{ $employee['department_name'] }}</td>
                                                        <td>{{ $employee['project_name'] }}</td>
                                                        <td>{{ $employee['month_name'] }}</td>
                                                        <td>
                                                            <span class="badge bg-light text-dark">
                                                                {{ number_format($employee['net_salary'], 2) }} {{ $employee['currency'] }}
                                                            </span>
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ number_format($employee['net_salary_in_lyd'], 2) }} LYD
                                                            </small>
                                                            @if(($employee['meal_allowance_lyd'] ?? 0) > 0 && ($employee['currency'] ?? '') === 'USD')
                                                                <br><small class="text-success">+ {{ number_format($employee['meal_allowance_lyd'], 2) }} LYD إعاشة</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($actualCurrency == 'LYD')
                                                                <span class="badge bg-success actual-currency-badge">
                                                                    <i class="fas fa-lira-sign me-1"></i> دينار
                                                                </span>
                                                            @else
                                                                <span class="badge bg-info actual-currency-badge">
                                                                    <i class="fas fa-dollar-sign me-1"></i> دولار
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <small class="text-danger">
                                                                {{ \Carbon\Carbon::parse($employee['refunded_at'])->format('Y-m-d H:i') }}
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-danger">
                                                                <i class="fas fa-user me-1"></i> {{ $employee['refunded_by'] ?? 'غير معروف' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if(isset($employee['notes']) && $employee['notes'])
                                                                <small class="notes-tooltip text-muted" title="{{ $employee['notes'] }}">
                                                                    <i class="fas fa-info-circle me-1"></i>
                                                                    {{ Str::limit($employee['notes'], 40) }}
                                                                </small>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-undo-alt fa-3x text-danger mb-3"></i>
                                            <h4>لا توجد بيانات</h4>
                                            <p>لا توجد مرتبات مستردة للخزينة حسب معايير البحث</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- ========================================== -->
                        <!-- تبويب جميع الموظفين -->
                        <!-- ========================================== -->
                        <div class="tab-pane fade show active" id="all" role="tabpanel">
                            <div class="table-container">
                                <div class="table-title">
                                    <i class="fas fa-users text-primary me-2"></i>
                                    جميع الموظفين المعتمدين
                                </div>
                                @if(count($comparisonData) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered DataTable">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th class="text-center" width="50">#</th>
                                                    <th class="text-center">الموظف</th>
                                                    <th class="text-center">القسم</th>
                                                    <th class="text-center">المشروع</th>
                                                    <th class="text-center">الشهر</th>
                                                    <th class="text-center">الراتب المعتمد</th>
                                                    <th class="text-center">عملة الصرف</th>
                                                    <th class="text-center">حالة النشاط</th>
                                                    <th class="text-center">حالة الصرف</th>
                                                    <th class="text-center">تاريخ الصرف/الاسترجاع</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($comparisonData as $index => $employee)
                                                    @php
                                                        $actualCurrency = $employee['actual_currency'] ?? $employee['currency'];
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <strong>{{ $employee['employee_name'] }}</strong>
                                                            <br>
                                                            <small class="text-muted">
                                                                <i class="fas fa-id-card me-1"></i>EMP-{{ $employee['employee_id'] }}
                                                            </small>
                                                        </td>
                                                        <td>{{ $employee['department_name'] }}</td>
                                                        <td>{{ $employee['project_name'] }}</td>
                                                        <td>{{ $employee['month_name'] }}</td>
                                                        <td>
                                                            <span class="badge bg-light text-dark">
                                                                {{ number_format($employee['net_salary'], 2) }} {{ $employee['currency'] }}
                                                            </span>
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ number_format($employee['net_salary_in_lyd'], 2) }} LYD
                                                            </small>
                                                            @if(($employee['meal_allowance_lyd'] ?? 0) > 0 && ($employee['currency'] ?? '') === 'USD')
                                                                <br><small class="text-success">+ {{ number_format($employee['meal_allowance_lyd'], 2) }} LYD إعاشة</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($actualCurrency == 'LYD')
                                                                <span class="badge bg-success actual-currency-badge">
                                                                    <i class="fas fa-lira-sign me-1"></i> دينار
                                                                </span>
                                                            @else
                                                                <span class="badge bg-info actual-currency-badge">
                                                                    <i class="fas fa-dollar-sign me-1"></i> دولار
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($employee['is_active'])
                                                                <span class="badge bg-success">
                                                                    <i class="fas fa-user-check me-1"></i> نشط
                                                                </span>
                                                            @else
                                                                <span class="badge bg-danger">
                                                                    <i class="fas fa-user-slash me-1"></i> غير نشط
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($employee['is_paid'])
                                                                @php
                                                                    $paymentType = $employee['payment_type'] ?? null;
                                                                @endphp
                                                                
                                                                @if(!$paymentType)
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-check-circle me-1"></i> تم الصرف
                                                                    </span>
                                                                @elseif($paymentType == 'cash')
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-money-bill-wave me-1"></i> تم الصرف (كاش)
                                                                    </span>
                                                                @elseif($paymentType == 'bank')
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-university me-1"></i> تم الصرف (مصرف)
                                                                    </span>
                                                                @else
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-check-circle me-1"></i> تم الصرف
                                                                    </span>
                                                                @endif
                                                            @else
                                                                <span class="badge bg-warning text-dark">
                                                                    <i class="fas fa-clock me-1"></i> انتظار الصرف
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($employee['is_paid'])
                                                                <small class="text-success">
                                                                    {{ \Carbon\Carbon::parse($employee['paid_at'])->format('Y-m-d H:i') }}
                                                                </small>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                            <h4>لا توجد بيانات</h4>
                                            <p>لا توجد بيانات مطابقة للبحث</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ملخص النتائج -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-2">
                    <i class="fas fa-chart-pie me-2"></i>ملخص النتائج
                </div>
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-md-8">
                            <canvas id="payrollChart" height="150"></canvas>
                        </div>
                        <div class="col-md-4">
                            <h6 class="mb-2">تحليل الصرف (LYD)</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                    <small>إجمالي المعتمد</small>
                                    <small class="badge bg-primary">{{ number_format($stats['total_approved_amount_lyd'], 2) }} LYD</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                    <small>إجمالي المنصرف</small>
                                    <small class="badge bg-success">{{ number_format($stats['total_paid_amount_lyd'], 2) }} LYD</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                    <small>المسترد للخزينة</small>
                                    <small class="badge bg-danger">{{ number_format($stats['total_refunded_amount_lyd'] ?? 0, 2) }} LYD</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                    <small>المتبقي للصرف</small>
                                    <small class="badge bg-warning">{{ number_format($stats['total_pending_amount_lyd'] ?? 0, 2) }} LYD</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                    <small>نسبة الإنجاز</small>
                                    <small class="badge bg-info">{{ number_format($percentage, 1) }}%</small>
                                </li>
                            </ul>
                            @if(($stats['total_approved_amount_usd'] ?? 0) > 0)
                                <hr>
                                <h6 class="mb-2">تحليل الصرف (USD)</h6>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                        <small>إجمالي المعتمد</small>
                                        <small class="badge bg-primary">{{ number_format($stats['total_approved_amount_usd'], 2) }} USD</small>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                        <small>إجمالي المنصرف</small>
                                        <small class="badge bg-success">{{ number_format($stats['total_paid_amount_usd'], 2) }} USD</small>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                        <small>المسترد للخزينة</small>
                                        <small class="badge bg-danger">{{ number_format($stats['total_refunded_amount_usd'] ?? 0, 2) }} USD</small>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-0">
                                        <small>المتبقي للصرف</small>
                                        <small class="badge bg-warning">{{ number_format($stats['total_pending_amount_usd'] ?? 0, 2) }} USD</small>
                                    </li>
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const projectFilter = document.getElementById('projectFilter');
    const monthFilter = document.getElementById('monthFilter');
    
    const savedProject = localStorage.getItem('external_payroll_project');
    const savedMonth = localStorage.getItem('external_payroll_month');
    
    if (savedProject && !projectFilter.value) {
        projectFilter.value = savedProject;
    }
    
    if (savedMonth && !monthFilter.value) {
        monthFilter.value = savedMonth;
    }
    
    projectFilter.addEventListener('change', function() {
        localStorage.setItem('external_payroll_project', this.value);
    });
    
    monthFilter.addEventListener('change', function() {
        localStorage.setItem('external_payroll_month', this.value);
    });
    
    drawPayrollChart();

    const tabs = document.getElementById('payrollTabs');
    if (tabs) {
        tabs.addEventListener('shown.bs.tab', function (event) {
            const target = event.target && event.target.getAttribute('data-bs-target');
            if (target) {
                sessionStorage.setItem('external_payroll_tab', target.replace('#', ''));
            }
        });
        const savedTab = sessionStorage.getItem('external_payroll_tab');
        const tabBtn = savedTab ? document.getElementById(savedTab + '-tab') : null;
        if (tabBtn) {
            if (window.bootstrap && bootstrap.Tab) {
                bootstrap.Tab.getOrCreateInstance(tabBtn).show();
            } else {
                tabBtn.click();
            }
        }
    }
});

function clearFilters() {
    localStorage.removeItem('external_payroll_project');
    localStorage.removeItem('external_payroll_month');
    
    document.getElementById('projectFilter').value = '';
    document.getElementById('monthFilter').value = '';
    
    document.getElementById('filterForm').submit();
}

function markAsPaid(employeeId, month, projectId) {
    Swal.fire({
        title: 'تسجيل صرف المرتب',
        html: `
            <div class="text-end">
                <div class="mb-3">
                    <label class="form-label fw-bold">طريقة الدفع:</label>
                    <select id="paymentType" class="form-select">
                        <option value="cash">كاش</option>
                        <option value="bank">مصرف</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">اسم المستلم:</label>
                    <input type="text" id="receivedBy" class="form-control" placeholder="أدخل اسم من استلم المبلغ">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">ملاحظات إضافية:</label>
                    <textarea id="notes" class="form-control" rows="2" placeholder="أي ملاحظات إضافية..."></textarea>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'تأكيد الصرف',
        cancelButtonText: 'إلغاء',
        preConfirm: () => {
            const paymentType = document.getElementById('paymentType').value;
            const receivedBy = document.getElementById('receivedBy').value;
            const notes = document.getElementById('notes').value;
            
            if (!receivedBy) {
                Swal.showValidationMessage('يرجى إدخال اسم المستلم');
                return false;
            }
            
            return { paymentType, receivedBy, notes };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const { paymentType, receivedBy, notes } = result.value;
            
            Swal.fire({
                title: 'جاري التسجيل...',
                text: 'يرجى الانتظار',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('{{ url('/external-payroll/mark-as-paid') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    employee_id: employeeId,
                    month: month,
                    project_id: projectId,
                    payment_type: paymentType,
                    received_by: receivedBy,
                    notes: notes
                })
            })
            .then(async response => {
                const data = await response.json().catch(() => null);
                if (!response.ok) {
                    throw new Error((data && data.message) ? data.message : ('Server error: ' + response.status));
                }
                return data || {};
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    setTimeout(() => {
                        sessionStorage.setItem('external_payroll_tab', 'pending');
                        window.location.reload();
                    }, 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ!',
                        text: data.message || 'حدث خطأ أثناء التسجيل'
                    });
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ في الاتصال',
                    text: error.message
                });
            });
        }
    });
}

function refundToTreasury(employeeId, month, projectId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: 'سيتم استرجاع هذا الموظف للخزينة ولن يظهر في قائمة الانتظار',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، استرجاع',
        cancelButtonText: 'إلغاء',
        input: 'textarea',
        inputPlaceholder: 'سبب الاسترجاع (اختياري)...',
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'جاري الاسترجاع...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('{{ url('/external-payroll/refund-to-treasury') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    employee_id: employeeId,
                    month: month,
                    project_id: projectId,
                    refund_reason: result.value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    setTimeout(() => location.reload(), 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ!',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: 'حدث خطأ أثناء الاسترجاع'
                });
            });
        }
    });
}

function drawPayrollChart() {
    const ctx = document.getElementById('payrollChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['تم الصرف (LYD)', 'مسترد للخزينة (LYD)', 'قيد الانتظار (LYD)'],
            datasets: [{
                data: [
                    {{ $stats['total_paid_amount_lyd'] }},
                    {{ $stats['total_refunded_amount_lyd'] ?? 0 }},
                    {{ $stats['total_pending_amount_lyd'] ?? 0 }}
                ],
                backgroundColor: ['#27ae60', '#e74c3c', '#f39c12'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', rtl: true },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + new Intl.NumberFormat('ar-EG').format(context.raw) + ' LYD';
                        }
                    }
                }
            }
        }
    });
}
</script>
@endsection