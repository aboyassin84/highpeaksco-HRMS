{{-- resources/views/payroll/end-of-service-reward.blade.php --}}
@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('title', 'مكافأة نهاية الخدمة')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .card-modern {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 25px;
    }
    
    .employee-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 25px;
        border-radius: 20px;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    
    .info-item {
        background: rgba(255, 255, 255, 0.15);
        padding: 10px 15px;
        border-radius: 10px;
    }
    
    .info-label {
        font-size: 11px;
        opacity: 0.8;
        display: block;
    }
    
    .info-value {
        font-size: 16px;
        font-weight: bold;
        display: block;
        margin-top: 5px;
    }
    
    .table-custom {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    
    
    .table-custom tbody tr:hover {
        background: #f8f9fa;
    }
    
    .table-custom td {
        padding: 10px 12px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
    }
    
    .calculation-box {
        background: #fef3c7;
        border: 1px solid #f59e0b;
        border-radius: 12px;
        padding: 15px;
        margin: 15px 0;
    }
    
    .calculation-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px dashed #fcd34d;
    }
    
    .calculation-row:last-child {
        border-bottom: none;
    }
    
    .reward-amount {
        background: #fffbeb;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
        margin-top: 15px;
    }
    
    .reward-amount span:first-child {
        font-size: 14px;
        color: #92400e;
    }
    
    .reward-amount .amount {
        font-size: 28px;
        font-weight: bold;
        color: #d97706;
        display: block;
    }
    
    .badge-service {
        background: #f59e0b;
        color: white;
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 11px;
    }
    
    .currency-usd {
        background: #0d6efd;
        color: white;
        padding: 2px 6px;
        border-radius: 12px;
        font-size: 10px;
        margin-left: 5px;
    }
    
    .currency-lyd {
        background: #198754;
        color: white;
        padding: 2px 6px;
        border-radius: 12px;
        font-size: 10px;
        margin-left: 5px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .fade-in {
        animation: fadeIn 0.3s ease-out;
    }
    
    .btn-disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .table-custom thead th{
    background-color:#212529 !important;
    color:#fff !important;
}
</style>

<div class="container-fluid py-4">
    <!-- بطاقة الفلتر والتقرير -->
    <div class="card-modern">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <h4 class="mb-0">
                    <i class="fas fa-chart-line text-warning me-2"></i>
                    تقرير مكافآت نهاية الخدمة
                </h4>
                <form method="GET" action="{{ route('payroll.end-of-service-reward') }}" class="d-flex gap-2 flex-wrap">
                    <select name="report_project_id" class="form-select" style="width: 200px;" onchange="this.form.submit()">
                        <option value="all">-- كل المشاريع --</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $reportProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="month" name="filter_month" class="form-control" style="width: 180px;" 
                           value="{{ $filterMonth }}" onchange="this.form.submit()">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-filter me-1"></i>تصفية
                    </button>
                </form>
            </div>
            
            @if($serviceRewards->count() > 0)
            <div class="table-responsive">
                <table class="table-custom table-bordered table-striped text-center DataTable">
                    <thead class="table-dark text-white">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">الموظف</th>
                            <th class="text-center">القسم</th>
                            <th class="text-center">المشروع</th>
                            <th class="text-center">العملة</th>
                            <th class="text-center">أيام المكافأة</th>
                            <th class="text-center">المبلغ</th>
                            <th class="text-center">تاريخ التسجيل</th>
                            <th class="text-center">البيان</th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody>
    @foreach($serviceRewards as $index => $reward)
    <tr>
        <td class="text-center">{{ $index + 1 }}</td>
        <td>
            <strong>{{ $reward->employee->name ?? 'غير معروف' }}</strong>
        </td>
        <td class="text-center">{{ $reward->employee->department->name ?? '-' }}</td>
        <td class="text-center">{{ $reward->employee->project->name ?? '-' }}</td>
        <td class="text-center">
            @if(($reward->employee->currency ?? 'LYD') == 'USD')
                <span class="currency-usd">USD</span>
            @else
                <span class="currency-lyd">LYD</span>
            @endif
        </td>
        <td class="text-center">
            <span class="badge-service">
                @php
                    preg_match('/(\d+(?:\.\d+)?)\s*يوم/', $reward->notes, $matches);
                    $days = $matches[1] ?? '?';
                @endphp
                {{ $days }} يوم
            </span>
        </td>
        <td class="fw-bold text-center {{ ($reward->employee->currency ?? 'LYD') == 'USD' ? 'text-primary' : 'text-success' }}">
            {{ number_format($reward->amount, 2) }} {{ $reward->employee->currency ?? 'LYD' }}
        </td>
        <td class="text-center">{{ $reward->applied_date }}</td>
        
        <!-- ✅ البيان - يظهر كامل مع سطر جديد إذا طويل -->
        <td style="word-break: break-word; white-space: normal; max-width: 350px;">
            <span title="{{ $reward->notes }}" style="cursor: help;">
                {{ Str::limit($reward->notes, 100) }}
            </span>
        </td>
        
        <td class="text-center">
            <form method="POST" action="{{ route('payroll.end-of-service-reward.delete', $reward->id) }}" 
                  onsubmit="return confirm('هل أنت متأكد من حذف هذه المكافأة؟')" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>
                    <tfoot style="background: #f8f9fa;">
                        @php
                            $totalLyd = $serviceRewards->where('employee.currency', 'LYD')->sum('amount');
                            $totalUsd = $serviceRewards->where('employee.currency', 'USD')->sum('amount');
                        @endphp
                        @if($totalLyd > 0)
                        <tr>
                            <td colspan="6"><strong>إجمالي LYD</strong></td>
                            <td colspan="4"><strong class="text-success">{{ number_format($totalLyd, 2) }} LYD</strong></td>
                        </tr>
                        @endif
                        @if($totalUsd > 0)
                        <tr>
                            <td colspan="6"><strong>إجمالي USD</strong></td>
                            <td colspan="4"><strong class="text-primary">{{ number_format($totalUsd, 2) }} USD</strong></td>
                        </tr>
                        @endif
                     </tfoot>
                </table>
            </div>
            @else
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <p>لا توجد مكافآت نهاية خدمة مسجلة في هذا الشهر للمشروع المختار</p>
            </div>
            @endif
        </div>
    </div>

    <!-- قسم اختيار الموظف وإضافة المكافأة -->
    <div class="card-modern">
        <div class="p-4">
            <h5 class="mb-4">
                <i class="fas fa-plus-circle text-warning me-2"></i>
                إضافة مكافأة نهاية خدمة جديدة
            </h5>
            
            <form method="GET" action="{{ route('payroll.end-of-service-reward') }}" class="row g-3 mb-4" id="filterForm">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-building me-1"></i>المشروع
                    </label>
                    <select name="project_id" id="project_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- اختر المشروع --</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-user me-1"></i>الموظف
                    </label>
                    <select name="employee_id" id="employee_id" class="form-select select2" onchange="this.form.submit()">
                        <option value="">-- اختر الموظف --</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                data-base-salary="{{ $employee->base_salary }}"
                                data-hire-date="{{ $employee->hire_date ? Carbon::parse($employee->hire_date)->format('Y-m-d') : '' }}"
                                data-currency="{{ $employee->currency }}"
                                data-department="{{ $employee->department ? $employee->department->name : '' }}"
                                data-project="{{ $employee->project ? $employee->project->name : '' }}"
                                {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}
                                {{ $selectedProjectId && $employee->project_id != $selectedProjectId ? 'disabled style=display:none' : '' }}>
                                {{ $employee->name }} (EMP-{{ $employee->id ?? '' }})
                                @if($employee->currency == 'USD')
                                    - دولار
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="fas fa-search me-1"></i>عرض
                    </button>
                </div>
            </form>

            @if($selectedEmployeeData)
            <div class="employee-header fade-in">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>{{ $selectedEmployeeData['employee_name'] }}
                    </h5>
                    <span class="badge {{ $selectedEmployeeData['currency'] == 'USD' ? 'bg-primary' : 'bg-success' }}">
                        <i class="fas fa-money-bill-wave me-1"></i>
                        {{ $selectedEmployeeData['currency'] }}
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
                        <span class="info-value">{{ number_format($selectedEmployeeData['base_salary'], 2) }} {{ $selectedEmployeeData['currency'] }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">تاريخ التعيين</span>
                        <span class="info-value">{{ $selectedEmployeeData['hire_date'] ?? 'غير محدد' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">يوم التعيين في الشهر</span>
                        <span class="info-value">{{ $selectedEmployeeData['hire_day'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- نموذج إضافة المكافأة -->
            <form method="POST" action="{{ route('payroll.end-of-service-reward.store') }}" class="mt-4" id="serviceRewardForm">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $selectedEmployeeData['employee_id'] }}">
                <input type="hidden" name="reward_days" id="reward_days_hidden">
                <input type="hidden" name="amount" id="amount_hidden">
                <input type="hidden" name="filter_month" value="{{ $filterMonth }}">
                <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">تاريخ استحقاق المكافأة</label>
                        <input type="date" name="calculation_date" id="calculation_date" 
                               class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label fw-bold">البيان (قابل للتعديل)</label>
                        <textarea name="notes" id="notes" class="form-control" rows="2" 
                                  placeholder="سيتم إنشاء نص تلقائي... يمكنك تعديله"></textarea>
                    </div>
                </div>

                <div class="calculation-box mt-3">
                    <h6 class="mb-3"><i class="fas fa-calculator me-2"></i>تفاصيل الحساب</h6>
                    
                    <div class="calculation-row">
                        <span>قاعدة الحساب:</span>
                        <span>
                            <span class="text-info">اليوم 1-10 → 2 يوم</span> |
                            <span class="text-warning">اليوم 11-20 → 1 يوم</span> |
                            <span class="text-danger">بعد 20 → 0 يوم</span>
                        </span>
                    </div>
                    <div class="calculation-row">
                        <span>أيام الشهر الأول (حسب يوم التعيين):</span>
                        <span class="fw-bold text-warning" id="first_month_days">0</span>
                        <span>يوم</span>
                    </div>
                    <div class="calculation-row">
                        <span>عدد الأشهر الكاملة بعد الشهر الأول:</span>
                        <span class="fw-bold" id="total_months">0</span>
                        <span class="text-muted">(كل شهر كامل = 2 يوم)</span>
                    </div>
                    
                    <!-- عرض الأيام المسجلة سابقاً -->
                    <div class="calculation-row text-danger" id="already_rewarded_row" style="display: none;">
                        <span>✅ أيام المكافأة المسجلة سابقاً:</span>
                        <span class="fw-bold text-danger" id="already_rewarded_days">0</span>
                        <span>يوم</span>
                    </div>
                    
                    <!-- عرض الأيام المتبقية -->
                    <div class="calculation-row text-success">
                        <span>📌 الأيام المتبقية المستحقة:</span>
                        <span class="fw-bold fs-5 text-success" id="remaining_reward_days">0</span>
                        <span>يوم</span>
                    </div>
                    
                    <!-- حقل تعديل الأيام يدوياً -->
                    <div class="calculation-row bg-light p-2 rounded mt-2">
                        <span class="fw-bold">
                            <i class="fas fa-edit me-1 text-warning"></i>تعديل أيام المكافأة:
                        </span>
                        <div>
                            <input type="number" id="reward_days_input" class="form-control form-control-sm" 
                                   style="width: 130px; display: inline-block;" step="0.5" min="0" max="1000" value="0">
                            <span>يوم</span>
                        </div>
                    </div>
                    
                    <div class="calculation-row">
                        <span>قيمة اليوم الواحد (الراتب ÷ 30):</span>
                        <span id="daily_rate_display">0.00</span>
                        <span id="currency_label">{{ $selectedEmployeeData['currency'] }}</span>
                    </div>
                    
                    <div class="reward-amount">
                        <span>قيمة المكافأة النهائية</span>
                        <span class="amount" id="total_amount">0.00</span>
                        <span id="total_currency_label">{{ $selectedEmployeeData['currency'] }}</span>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-warning btn-lg w-100 py-3" id="submitBtn">
                        <i class="fas fa-save me-2"></i>تسجيل مكافأة نهاية الخدمة
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({ placeholder: "اختر الموظف", width: '100%' });
    
    // متغير لتخزين نتيجة الحساب الأوتوماتيكي
    let calculatedResult = {
        reward_days: 0,
        remaining_reward_days: 0,
        already_rewarded_days: 0,
        total_amount: 0,
        daily_rate: 0,
        total_months: 0,
        first_month_days: 0,
        currency: 'LYD'
    };
    
    function calculateReward() {
        const employeeId = $('input[name="employee_id"]').val();
        const calculationDate = $('#calculation_date').val();
        
        if (!employeeId || !calculationDate) return;
        
        $.ajax({
            url: '{{ route("payroll.calculate-service-reward-ajax") }}',
            method: 'POST',
            data: {
                employee_id: employeeId,
                calculation_date: calculationDate,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // حفظ النتيجة المحسوبة
                    calculatedResult = {
                        reward_days: response.reward_days,
                        remaining_reward_days: response.remaining_reward_days,
                        already_rewarded_days: response.already_rewarded_days,
                        total_amount: response.total_amount,
                        daily_rate: response.daily_rate,
                        total_months: response.total_months,
                        first_month_days: response.first_month_days,
                        currency: response.currency,
                        hire_day: response.hire_day
                    };
                    
                    // تحديث العملة في العرض
                    $('#currency_label').text(response.currency);
                    $('#total_currency_label').text(response.currency);
                    
                    // عرض التفاصيل المحسوبة
                    $('#first_month_days').text(response.first_month_days);
                    $('#total_months').text(response.total_months);
                    $('#daily_rate_display').text(response.daily_rate.toFixed(2));
                    
                    // عرض الأيام المسجلة سابقاً (إذا وجدت)
                    if (response.already_rewarded_days > 0) {
                        $('#already_rewarded_row').show();
                        $('#already_rewarded_days').text(response.already_rewarded_days);
                    } else {
                        $('#already_rewarded_row').hide();
                    }
                    
                    // عرض الأيام المتبقية
                    $('#remaining_reward_days').text(response.remaining_reward_days);
                    
                    // تعيين الأيام المتبقية في حقل التعديل
                    $('#reward_days_input').val(response.remaining_reward_days);
                    
                    // حساب المبلغ بناءً على الأيام المتبقية
                    updateAmountFromDays();
                    
                    // إنشاء النص التلقائي للبيان (كقيمة افتراضية فقط)
                    if ($('#notes').val() === '') {
                        updateAutoNotes(response);
                    }
                    
                    // تعطيل الزر إذا كان الرصيد المتبقي صفر
                    if (response.remaining_reward_days <= 0) {
                        $('#submitBtn').prop('disabled', true);
                        $('#submitBtn').addClass('btn-disabled');
                        $('#submitBtn').html('<i class="fas fa-ban me-2"></i>لا توجد أيام متبقية');
                    } else {
                        $('#submitBtn').prop('disabled', false);
                        $('#submitBtn').removeClass('btn-disabled');
                        $('#submitBtn').html('<i class="fas fa-save me-2"></i>تسجيل مكافأة نهاية الخدمة');
                    }
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
            }
        });
    }
    
    // دالة تحديث المبلغ بناءً على الأيام المدخلة
    function updateAmountFromDays() {
        const days = parseFloat($('#reward_days_input').val()) || 0;
        const dailyRate = calculatedResult.daily_rate || 0;
        const totalAmount = days * dailyRate;
        
        $('#total_amount').text(totalAmount.toFixed(2));
        $('#reward_days_hidden').val(days);
        $('#amount_hidden').val(totalAmount.toFixed(2));
        
        // تحديث البيان إذا كان فارغاً أو تلقائياً
        const notes = $('#notes').val();
        if (notes === '' || notes === $('#notes').data('auto-notes')) {
            updateAutoNotesWithDays(days);
        }
    }
    
    // دالة إنشاء نص تلقائي بناءً على النتيجة المحسوبة
    function updateAutoNotes(response) {
        let notes = `مكافأة نهاية خدمة - مدة الخدمة ${response.total_months} شهر`;
        
        if (response.already_rewarded_days > 0) {
            notes += ` (تم صرف ${response.already_rewarded_days} يوم سابقاً)`;
        }
        
        notes += ` - ${response.remaining_reward_days} يوم - ${response.total_amount.toFixed(2)} ${response.currency}`;
        
        $('#notes').val(notes);
        $('#notes').data('auto-notes', notes);
    }
    
    // دالة إنشاء نص تلقائي بالأيام المعدلة
    function updateAutoNotesWithDays(days) {
        if (!calculatedResult.total_months && calculatedResult.total_months !== 0) return;
        
        let notes = `مكافأة نهاية خدمة - مدة الخدمة ${calculatedResult.total_months} شهر`;
        
        if (calculatedResult.already_rewarded_days > 0) {
            notes += ` (تم صرف ${calculatedResult.already_rewarded_days} يوم سابقاً)`;
        }
        
        const amount = days * calculatedResult.daily_rate;
        notes += ` - ${days} يوم - ${amount.toFixed(2)} ${calculatedResult.currency}`;
        
        // تحديث فقط إذا كان المستخدم لم يكتب يدوياً
        const currentNotes = $('#notes').val();
        if (currentNotes === $('#notes').data('auto-notes') || currentNotes === '') {
            $('#notes').val(notes);
            $('#notes').data('auto-notes', notes);
        }
    }
    
    // ربط التغيير في حقل الأيام
    $('#reward_days_input').on('change keyup', function() {
        let days = parseFloat($(this).val()) || 0;
        if (days < 0) days = 0;
        
        // لا نسمح بتجاوز الأيام المتبقية
        if (calculatedResult.remaining_reward_days > 0 && days > calculatedResult.remaining_reward_days) {
            days = calculatedResult.remaining_reward_days;
            $(this).val(days);
            alert(`لا يمكن إدخال أكثر من ${calculatedResult.remaining_reward_days} يوم (الأيام المتبقية المستحقة)`);
        }
        
        if (days > 1000) days = 1000;
        $(this).val(days);
        updateAmountFromDays();
    });
    
    // إذا قام المستخدم بتعديل البيان يدوياً، نزيل علامة التلقائي
    $('#notes').on('keyup change', function() {
        if ($(this).val() !== $(this).data('auto-notes')) {
            $(this).removeData('auto-notes');
        }
    });
    
    $('#calculation_date').on('change', function() {
        $('#notes').removeData('auto-notes');
        calculateReward();
    });
    
    // حساب أول مرة
    if ($('input[name="employee_id"]').val()) {
        calculateReward();
    }
    
    $('#serviceRewardForm').on('submit', function(e) {
        const rewardDays = $('#reward_days_hidden').val();
        const amount = $('#amount_hidden').val();
        const currency = $('#total_currency_label').text();
        const remainingDays = calculatedResult.remaining_reward_days;
        
        if (!rewardDays || rewardDays <= 0) {
            e.preventDefault();
            alert('الرجاء إدخال عدد أيام المكافأة (قيمة أكبر من 0)');
            return false;
        }
        
        if (remainingDays > 0 && parseFloat(rewardDays) > remainingDays) {
            e.preventDefault();
            alert(`لا يمكن تسجيل أكثر من ${remainingDays} يوم (الأيام المتبقية المستحقة)`);
            return false;
        }
        
        return confirm(`تأكيد إضافة مكافأة نهاية الخدمة:\nأيام المكافأة: ${rewardDays} يوم\nالمبلغ: ${amount} ${currency}\nالبيان: ${$('#notes').val()}\n\nهل تريد المتابعة؟`);
    });
});
</script>
@endsection