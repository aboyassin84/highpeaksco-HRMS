@extends('layouts.app')

@section('title', 'الإجازات السنوية')

@section('content')
@php
    $contractStatus = $contractStatus ?? 'all';
@endphp
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> الإجازات السنوية</h4>
            <div>
                <a href="{{ route('annual_leave.index') }}" class="btn btn-light btn-sm me-2">
                    <i class="fas fa-sync me-1"></i> تحديث
                </a>
                <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> رجوع
                </a>
            </div>
        </div>
        <div class="card-body">

<!-- فلتر اختيار المشروع + حالة العقد + الرصيد -->
<div class="row g-3 mb-4">
    <div class="col-md-12 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-2">
                <h6 class="mb-0"><i class="fas fa-filter me-2"></i> تصفية الموظفين</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('annual_leave.index') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- فلتر المشروع -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-muted">المشروع</label>
                            <select name="project_id" id="project_id" class="form-select">
                                <option value="all">-- جميع المشاريع --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                        {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- فلتر حالة العقد -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small text-muted">حالة العقد</label>
                            <select name="contract_status" id="contract_status" class="form-select">
                                <option value="all" {{ ($contractStatus ?? 'all') == 'all' ? 'selected' : '' }}>-- الكل --</option>
                                <option value="active" {{ ($contractStatus ?? 'all') == 'active' ? 'selected' : '' }}>
                                    ✅ سارية
                                </option>
                                <option value="expiring_soon" {{ ($contractStatus ?? 'all') == 'expiring_soon' ? 'selected' : '' }}>
                                    ⚠️ على وشك الانتهاء
                                </option>
                                <option value="expired" {{ ($contractStatus ?? 'all') == 'expired' ? 'selected' : '' }}>
                                    ❌ منتهية
                                </option>
                            </select>
                        </div>

                        <!-- فلتر الرصيد المتبقي - جديد -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small text-muted">الرصيد المتبقي</label>
                            <select name="remaining_filter" id="remaining_filter" class="form-select">
                                <option value="all" {{ ($remainingFilter ?? 'all') == 'all' ? 'selected' : '' }}>-- الكل --</option>
                                <option value="has_balance" {{ ($remainingFilter ?? 'all') == 'has_balance' ? 'selected' : '' }}>
                                    💰 له رصيد 
                                </option>
                                <option value="zero" {{ ($remainingFilter ?? 'all') == 'zero' ? 'selected' : '' }}>
                                    🔄 الرصيد صفر (تم التسوية)
                                </option>
                            </select>
                        </div>

                        <!-- زر العرض -->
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
</div>

<!-- إحصاءات سريعة -->
@if($employees->count() > 0)
<div class="row mb-3">
    <div class="col-md-3">
        <div class="info-box text-center bg-soft-primary">
            <div class="label">إجمالي الموظفين</div>
            <div class="value">{{ $stats['total'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box text-center bg-soft-success">
            <div class="label">💰 لديهم رصيد متبقي</div>
            <div class="value text-success">{{ $stats['has_balance'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box text-center bg-soft-warning">
            <div class="label">🔄 الرصيد صفر (تم التسوية)</div>
            <div class="value text-warning">{{ $stats['zero_balance'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box text-center bg-soft-info">
            <div class="label">📊 إجمالي الأيام المتبقية</div>
            <div class="value text-info">{{ number_format($stats['total_remaining_days'] ?? 0, 2) }}</div>
        </div>
    </div>
</div>
@endif
<!-- جدول الموظفين وأرصدة الإجازات -->
            @if($employees->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover DataTable">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">الموظف</th>
                            <th class="text-center">القسم</th>
                            <th class="text-center">العقد الحالي</th>
                            <th class="text-center">المستحق</th>
                            <th class="text-center">المستخدم</th>
                            <th class="text-center">المتبقي</th>
                            <th class="text-center">المسوى</th>
                            <th class="text-center">قيمة اليوم</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                            @php
                                // جلب جميع عقود الموظف
                                $contracts = \App\Models\EmployeeContract::where('employee_id', $employee->id)
                                    ->orderBy('start_date', 'asc')
                                    ->get();
                                
                                $totalEarned = 0;
                                $today = \Carbon\Carbon::now();
                                
                                if ($contracts->isEmpty()) {
                                    if ($employee->has_contract && $employee->contract_start_date) {
                                        $contractStart = \Carbon\Carbon::parse($employee->contract_start_date);
                                        $contractEnd = $employee->contract_end_date ? \Carbon\Carbon::parse($employee->contract_end_date) : null;
                                        $endDate = $contractEnd && $contractEnd->isPast() ? $contractEnd : $today;
                                        $totalDays = $contractStart->diffInDays($endDate, true);
                                        
                                        if ($totalDays < 331) {
                                            $totalEarned = floor($totalDays / 30) * 2.5;
                                        } elseif ($totalDays >= 331 && $totalDays < 360) {
                                            $totalEarned = 30;
                                        } else {
                                            $extraDays = $totalDays - 360;
                                            $extraMonths = floor($extraDays / 30);
                                            $totalEarned = 30 + ($extraMonths * 2.5);
                                        }
                                    }
                                } else {
                                    foreach ($contracts as $contract) {
                                        $startDate = \Carbon\Carbon::parse($contract->start_date);
                                        $endDate = \Carbon\Carbon::parse($contract->end_date);
                                        
                                        $effectiveEndDate = $endDate->isPast() ? $endDate : $today;
                                        
                                        if ($effectiveEndDate->lt($startDate)) {
                                            continue;
                                        }
                                        
                                        $daysInContract = $startDate->diffInDays($effectiveEndDate, true);
                                        
                                        if ($daysInContract < 331) {
                                            $totalEarned += floor($daysInContract / 30) * 2.5;
                                        } elseif ($daysInContract >= 331 && $daysInContract < 360) {
                                            $totalEarned += 30;
                                        } else {
                                            $extraDays = $daysInContract - 360;
                                            $extraMonths = floor($extraDays / 30);
                                            $totalEarned += 30 + ($extraMonths * 2.5);
                                        }
                                    }
                                }
                                
                                $totalEarned = max($totalEarned, 0);
                                
                                // حساب الأيام المستخدمة
                                $usedDays = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                                    ->where('type', 'annual')
                                    ->where('status', 'approved')
                                    ->get()
                                    ->sum(function ($leave) {
                                        if (empty($leave->start_date) || empty($leave->end_date)) {
                                            return 0;
                                        }
                                        try {
                                            $start = \Carbon\Carbon::parse($leave->start_date);
                                            $end = \Carbon\Carbon::parse($leave->end_date);
                                            if ($start->gt($end)) {
                                                return 0;
                                            }
                                            return $start->diffInDays($end, true) + 1;
                                        } catch (\Exception $e) {
                                            return 0;
                                        }
                                    });
                                
                                // حساب المسوى
                                $settled = \App\Models\AnnualLeaveBalance::where('employee_id', $employee->id)
                                    ->where('is_settled', true)
                                    ->sum('settled_days');
                                
                                $settlementDetails = \App\Models\AnnualLeaveBalance::where('employee_id', $employee->id)
                                    ->where('is_settled', true)
                                    ->orderBy('settlement_date', 'desc')
                                    ->get();
                                
                                $remaining = max($totalEarned - $usedDays - $settled, 0);
                                
                                $dailyRate = $employee->base_salary ? $employee->base_salary / 30 : 0;
                                
                                $contractEnd = $employee->contract_end_date ? \Carbon\Carbon::parse($employee->contract_end_date) : null;
                                $isContractActive = $contractEnd ? $contractEnd->isFuture() : false;
                                $contractStart = $employee->contract_start_date ? \Carbon\Carbon::parse($employee->contract_start_date) : null;
                                $contractsCount = $contracts->count();

                                // جلب الإجازات المعتمدة للموظف
                                $approvedLeaves = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                                    ->where('type', 'annual')
                                    ->where('status', 'approved')
                                    ->orderBy('start_date', 'desc')
                                    ->get();
                            @endphp
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-start">
                                    <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none fw-semibold">
                                        {{ $employee->name }}
                                    </a>
                                </td>
                                <td>
    <div>
        <div class="fw-semibold text-primary" style="font-size: 0.85rem;">
            <i class="fas fa-building me-1"></i>
            {{ $employee->project->name ?? '-' }}
        </div>
        <div class="text-muted" style="font-size: 0.75rem;">
            <i class="fas fa-users me-1"></i>
            {{ $employee->department->name ?? '-' }}
        </div>
    </div>
</td>
<td>
    @if($contractStart)
        <div>
            {{ $contractStart->format('d/m/Y') }}
            @if($contractEnd)
                <br><small class="text-muted">→ {{ $contractEnd->format('d/m/Y') }}</small>
            @endif
            <br>
            @php
                $now = \Carbon\Carbon::now();
                $daysUntilEnd = $contractEnd ? $now->diffInDays($contractEnd, false) : null;
            @endphp

            @if($contractEnd && $daysUntilEnd < 0)
                <span class="badge bg-danger">منتهي</span>
            @elseif($contractEnd && $daysUntilEnd <= 30)
                <span class="badge bg-warning text-dark">⚠️ ساري (ينتهي خلال {{ ceil($daysUntilEnd) }} يوم)</span>
            @elseif($contractEnd)
                <span class="badge bg-success">✅ ساري</span>
            @else
                <span class="badge bg-secondary">بدون عقد</span>
            @endif
            
            @if($contractsCount > 1)
                <br>
                <button class="btn btn-link text-primary p-0 mt-1" 
                        data-bs-toggle="modal" 
                        data-bs-target="#contractsModal{{ $employee->id }}"
                        style="font-size: 0.75rem; text-decoration: none;">
                    <i class="fas fa-file-contract me-1"></i>
                    {{ $contractsCount }} عقود
                    <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i>
                </button>
            @endif
        </div>
    @else
        <span class="badge bg-secondary">بدون عقد</span>
    @endif
</td>
<td>
                                    <span class="badge bg-primary">{{ number_format($totalEarned, 2) }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">{{ number_format($usedDays, 2) }}</span>
                                </td>
                                <td>
    @if($remaining > 0)
        <span class="badge bg-success">{{ number_format($remaining, 2) }}</span>
    @else
        <span class="badge bg-secondary">
            <i class="fas fa-check-circle me-1"></i> 0 (تم التسوية)
        </span>
    @endif
</td>
                                <td>
                                    @if($settled > 0)
                                        <button class="btn btn-link text-info p-0" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#settlementDetailsModal{{ $employee->id }}"
                                                title="عرض تفاصيل التسوية">
                                            <span class="badge bg-info text-white" style="cursor: pointer;">
                                                {{ number_format($settled, 2) }}
                                                <i class="fas fa-info-circle ms-1"></i>
                                            </span>
                                        </button>
                                    @else
                                        <span class="badge bg-secondary">0</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ number_format($dailyRate, 2) }} {{ $employee->currency ?? 'LYD' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                              @can('إضافة و تعديل الاجازات')
                                        <button class="btn btn-primary btn-action" data-bs-toggle="modal" 
                                                data-bs-target="#addLeaveModal{{ $employee->id }}"
                                                title="إضافة إجازة سنوية">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        @endcan
                                        
                                        <button class="btn btn-info btn-action" data-bs-toggle="modal" 
                                                data-bs-target="#detailsModal{{ $employee->id }}"
                                                title="تفاصيل الإجازات">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    @can('إضافة و تعديل الاجازات')

                                        @php
                                            $latestLeave = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                                                ->where('type', 'annual')
                                                ->where('status', 'approved')
                                                ->latest()
                                                ->first();
                                        @endphp
                                        @if($latestLeave)
                                            <a href="{{ route('annual_leave.view-pdf', ['leaveRequest' => $latestLeave->id]) }}"
                                               class="btn btn-secondary btn-action" target="_blank" title="معاينة PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        @else
                                            <button class="btn btn-secondary btn-action disabled" title="لا يوجد إجازات معتمدة">
                                                <i class="fas fa-file-pdf"></i>
                                            </button>
                                        @endif
                                        
                                        @if(  $remaining > 0)
                                            <button class="btn btn-success btn-action" data-bs-toggle="modal" 
                                                    data-bs-target="#settleModal{{ $employee->id }}"
                                                    title="تسوية الإجازات">
                                                <i class="fas fa-coins"></i>
                                            </button>
                                        @endif
                                     @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- ========================================== -->
            <!-- ===== جميع المودالات ===== -->
            <!-- ========================================== -->
            @foreach($employees as $employee)
                @php
                    $contracts = \App\Models\EmployeeContract::where('employee_id', $employee->id)
                        ->orderBy('start_date', 'asc')
                        ->get();
                    $contractsCount = $contracts->count();
                    
                    $contractEnd = $employee->contract_end_date ? \Carbon\Carbon::parse($employee->contract_end_date) : null;
                    $isContractActive = $contractEnd ? $contractEnd->isFuture() : false;
                    $contractStart = $employee->contract_start_date ? \Carbon\Carbon::parse($employee->contract_start_date) : null;
                    
                    $totalEarned = 0;
                    $today = \Carbon\Carbon::now();
                    
                    if ($contracts->isEmpty()) {
                        if ($employee->has_contract && $employee->contract_start_date) {
                            $contractStartDate = \Carbon\Carbon::parse($employee->contract_start_date);
                            $contractEndDate = $employee->contract_end_date ? \Carbon\Carbon::parse($employee->contract_end_date) : null;
                            $endDate = $contractEndDate && $contractEndDate->isPast() ? $contractEndDate : $today;
                            $totalDays = $contractStartDate->diffInDays($endDate, true);
                            
                            if ($totalDays < 331) {
                                $totalEarned = floor($totalDays / 30) * 2.5;
                            } elseif ($totalDays >= 331 && $totalDays < 360) {
                                $totalEarned = 30;
                            } else {
                                $extraDays = $totalDays - 360;
                                $extraMonths = floor($extraDays / 30);
                                $totalEarned = 30 + ($extraMonths * 2.5);
                            }
                        }
                    } else {
                        foreach ($contracts as $contract) {
                            $startDate = \Carbon\Carbon::parse($contract->start_date);
                            $endDate = \Carbon\Carbon::parse($contract->end_date);
                            
                            $effectiveEndDate = $endDate->isPast() ? $endDate : $today;
                            
                            if ($effectiveEndDate->lt($startDate)) {
                                continue;
                            }
                            
                            $daysInContract = $startDate->diffInDays($effectiveEndDate, true);
                            
                            if ($daysInContract < 331) {
                                $totalEarned += floor($daysInContract / 30) * 2.5;
                            } elseif ($daysInContract >= 331 && $daysInContract < 360) {
                                $totalEarned += 30;
                            } else {
                                $extraDays = $daysInContract - 360;
                                $extraMonths = floor($extraDays / 30);
                                $totalEarned += 30 + ($extraMonths * 2.5);
                            }
                        }
                    }
                    
                    $totalEarned = max($totalEarned, 0);
                    
                    $usedDays = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                        ->where('type', 'annual')
                        ->where('status', 'approved')
                        ->get()
                        ->sum(function ($leave) {
                            if (empty($leave->start_date) || empty($leave->end_date)) {
                                return 0;
                            }
                            try {
                                $start = \Carbon\Carbon::parse($leave->start_date);
                                $end = \Carbon\Carbon::parse($leave->end_date);
                                if ($start->gt($end)) {
                                    return 0;
                                }
                                return $start->diffInDays($end, true) + 1;
                            } catch (\Exception $e) {
                                return 0;
                            }
                        });
                    
                    $settled = \App\Models\AnnualLeaveBalance::where('employee_id', $employee->id)
                        ->where('is_settled', true)
                        ->sum('settled_days');
                    
                    $settlementDetails = \App\Models\AnnualLeaveBalance::where('employee_id', $employee->id)
                        ->where('is_settled', true)
                        ->orderBy('settlement_date', 'desc')
                        ->get();
                    
                    $remaining = max($totalEarned - $usedDays - $settled, 0);
                    $dailyRate = $employee->base_salary ? $employee->base_salary / 30 : 0;
                    
                    // جلب الإجازات المعتمدة للموظف
                    $approvedLeaves = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                        ->where('type', 'annual')
                        ->where('status', 'approved')
                        ->orderBy('start_date', 'desc')
                        ->get();
                @endphp

                <!-- ===== مودال: عرض جميع العقود ===== -->
                @if($contractsCount > 1)
                <div class="modal fade" id="contractsModal{{ $employee->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">
                                    <i class="fas fa-file-contract me-2"></i>
                                    عقود {{ $employee->name }}
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <div class="info-box text-center">
                                            <div class="label">إجمالي العقود</div>
                                            <div class="value text-primary">{{ $contractsCount }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-box text-center">
                                            <div class="label">العقد النشط</div>
                                            <div class="value text-success">
                                                @if($isContractActive)
                                                    ✅ نعم
                                                @else
                                                    ❌ لا
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-box text-center">
                                            <div class="label">آخر عقد</div>
                                            <div class="value text-info">
                                                @if($contractEnd)
                                                    {{ $contractEnd->format('d/m/Y') }}
                                                @else
                                                    -
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">تاريخ البداية</th>
                                                <th class="text-center">تاريخ النهاية</th>
                                                <th class="text-center">المدة (أيام)</th>
                                                <th class="text-center">الحالة</th>
                                                <th class="text-center">ملاحظات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($contracts as $contract)
                                                @php
                                                    $start = \Carbon\Carbon::parse($contract->start_date);
                                                    $end = \Carbon\Carbon::parse($contract->end_date);
                                                    $duration = $start->diffInDays($end, true) + 1;
                                                    $isActive = $contract->is_active && $end->isFuture();
                                                    $isExpired = !$contract->is_active || $end->isPast();
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="text-center">{{ $start->format('d/m/Y') }}</td>
                                                    <td class="text-center">{{ $end->format('d/m/Y') }}</td>
                                                    <td class="text-center">{{ number_format($duration) }}</td>
                                                    <td class="text-center">
                                                        @if($isActive)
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
                                                <th colspan="6" class="text-center text-muted" style="font-weight: normal;">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    إجمالي {{ $contractsCount }} عقود
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id]) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-edit me-1"></i> إدارة العقود
                                </a>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- ===== مودال: إضافة إجازة سنوية ===== -->
<!-- ===== مودال: إضافة إجازة سنوية ===== -->
<div class="modal fade" id="addLeaveModal{{ $employee->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>
                    إضافة إجازة سنوية - {{ $employee->name }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('annual_leave.add-leave') }}" method="POST" id="leaveForm{{ $employee->id }}">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                    
                    <!-- الرصيد المتبقي -->
                    <div class="alert alert-info mb-3">
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-calendar-alt me-2"></i>الرصيد المتبقي:</span>
                            <strong id="remaining_days_display_{{ $employee->id }}">{{ number_format($remaining, 2) }}</strong>
                            <span>يوم</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">تاريخ البداية <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="start_date_{{ $employee->id }}" 
                               class="form-control" required
                               onchange="calculateLeaveDays({{ $employee->id }}, {{ $remaining }})">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">تاريخ النهاية <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" id="end_date_{{ $employee->id }}" 
                               class="form-control" required
                               onchange="calculateLeaveDays({{ $employee->id }}, {{ $remaining }})">
                    </div>
                    
                    <!-- عدد الأيام (محسوب تلقائياً) -->
                    <div class="mb-3">
                        <label class="form-label">عدد الأيام</label>
                        <div class="form-control bg-light fw-bold text-center" style="font-size: 1.1rem;">
                            <span id="days_count_{{ $employee->id }}">0</span> يوم
                        </div>
                        <input type="hidden" name="duration" id="duration_{{ $employee->id }}" value="0">
                    </div>
                    
                    <!-- رسالة الخطأ عند تجاوز الرصيد -->
                    <div id="days_error_{{ $employee->id }}" class="alert alert-danger" style="display: none;">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <span id="error_message_{{ $employee->id }}">عدد الأيام المطلوبة يتجاوز الرصيد المتبقي!</span>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="أي ملاحظات إضافية..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" id="submit_leave_{{ $employee->id }}" class="btn btn-primary" disabled>
                        <i class="fas fa-save me-1"></i> إضافة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ===== مودال: تفاصيل الإجازات ===== -->
                <div class="modal fade" id="detailsModal{{ $employee->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">
                                    <i class="fas fa-calendar-check me-2"></i>
                                    تفاصيل الإجازات - {{ $employee->name }}
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <div class="info-box text-center">
                                            <div class="label">المستحق</div>
                                            <div class="value text-primary">{{ number_format($totalEarned, 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="info-box text-center">
                                            <div class="label">المستخدم</div>
                                            <div class="value text-warning">{{ number_format($usedDays, 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="info-box text-center">
                                            <div class="label">المسوى</div>
                                            <div class="value text-info">{{ number_format($settled, 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="info-box text-center">
                                            <div class="label">المتبقي</div>
                                            <div class="value text-success">{{ number_format($remaining, 2) }}</div>
                                        </div>
                                    </div>
                                </div>

                                @if($approvedLeaves->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">تاريخ البداية</th>
                                                <th class="text-center">تاريخ النهاية</th>
                                                <th class="text-center">المدة</th>
                                                <th class="text-center">الملاحظات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($approvedLeaves as $leave)
                                                @php
                                                    $start = \Carbon\Carbon::parse($leave->start_date);
                                                    $end = \Carbon\Carbon::parse($leave->end_date);
                                                    $duration = $start->diffInDays($end, true) + 1;
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="text-center">{{ $start->format('d/m/Y') }}</td>
                                                    <td class="text-center">{{ $end->format('d/m/Y') }}</td>
                                                    <td class="text-center">{{ number_format($duration) }}</td>
                                                    <td>{{ $leave->notes ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @else
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>
                                    لا توجد إجازات سنوية معتمدة لهذا الموظف
                                </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== مودال: تفاصيل التسوية ===== -->
                @if($settled > 0)
                <div class="modal fade" id="settlementDetailsModal{{ $employee->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">
                                    <i class="fas fa-coins me-2"></i>
                                    تفاصيل تسوية الإجازات - {{ $employee->name }}
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @if($settlementDetails->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th class="text-center">تاريخ التسوية</th>
                                                <th class="text-center">عدد الأيام</th>
                                                <th class="text-center">قيمة اليوم</th>
                                                <th class="text-center">المبلغ الإجمالي</th>
                                                <th class="text-center">ملاحظات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($settlementDetails as $detail)
                                                @php
                                                    $amount = $detail->settled_days * $dailyRate;
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="text-center">{{ \Carbon\Carbon::parse($detail->settlement_date)->format('d/m/Y') }}</td>
                                                    <td class="text-center">{{ number_format($detail->settled_days, 2) }}</td>
                                                    <td class="text-center">{{ number_format($dailyRate, 2) }}</td>
                                                    <td class="text-center">{{ number_format($amount, 2) }}</td>
                                                    <td>{{ $detail->notes ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-active">
                                                <th colspan="4" class="text-end">الإجمالي:</th>
                                                <th class="text-center">{{ number_format($settled * $dailyRate, 2) }}</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- ===== مودال: تسوية الإجازات ===== -->
                @if($remaining > 0)
                <div class="modal fade" id="settleModal{{ $employee->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title">
                                    <i class="fas fa-coins me-2"></i>
                                    تسوية الإجازات - {{ $employee->name }}
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('annual_leave.settle') }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">الرصيد المتبقي</label>
                                        <div class="form-control bg-light">{{ number_format($remaining, 2) }} يوم</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">قيمة اليوم الواحد</label>
                                        <div class="form-control bg-light">{{ number_format($dailyRate, 2) }} {{ $employee->currency ?? 'LYD' }}</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">عدد الأيام المراد تسويتها <span class="text-danger">*</span></label>
                                        <input type="number" name="settled_days" id="settle_days_{{ $employee->id }}" 
                                               class="form-control" step="0.5" min="0.5" max="{{ $remaining }}"
                                               oninput="calculateSettlement({{ $employee->id }}, {{ $dailyRate }}, {{ $remaining }})"
                                               required>
                                        <div id="settle_days_error_{{ $employee->id }}" class="text-danger small mt-1" style="display: none;">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            العدد المدخل يتجاوز الرصيد المتبقي ({{ number_format($remaining, 2) }} يوم)
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">المبلغ الإجمالي</label>
                                        <div class="form-control bg-success text-white fw-bold text-center" style="font-size: 1.2rem;">
                                            <span id="settlement_amount_{{ $employee->id }}">0.00</span>
                                            {{ $employee->currency ?? 'LYD' }}
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">ملاحظات</label>
                                        <textarea name="notes" class="form-control" rows="2" placeholder="سبب التسوية..."></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                    <button type="submit" id="settle_submit_{{ $employee->id }}" class="btn btn-success" disabled>
                                        <i class="fas fa-check me-1"></i> تأكيد التسوية
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

            @endforeach

            @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                    <span>لا يوجد موظفون لديهم عقود عمل في هذا المشروع</span>
                </div>
            @endif

        </div>
    </div>
</div>

<style>
    .table thead th {
        background: #1e293b;
        color: white;
        font-weight: 600;
        border: none;
        padding: 10px 8px;
        font-size: 0.85rem;
        text-align: center;
        vertical-align: middle;
    }
    .table tbody td {
        vertical-align: middle;
        text-align: center;
        padding: 8px;
        font-size: 0.9rem;
    }
    .table tbody tr:hover {
        background: #f8fafc;
    }
    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    .btn-action {
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        transition: all 0.3s ease;
    }
    .btn-action:hover {
        transform: scale(1.05);
    }
    .card-header-custom {
        border-radius: 12px 12px 0 0 !important;
    }
    .bg-soft-success { background: #e6f9ed; }
    .bg-soft-warning { background: #fff8e1; }
    .bg-soft-danger { background: #fde8e8; }
    .bg-soft-info { background: #e0f7fa; }
    .bg-soft-primary { background: #e8f4fd; }
    
    .section-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .info-box {
        border-radius: 10px;
        padding: 15px;
        background: #f8f9fa;
        border: 1px solid #e9ecef;
    }
    
    .info-box .label {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .info-box .value {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
    }
    
    .btn-link.text-info {
        text-decoration: none;
    }
    .btn-link.text-info:hover {
        text-decoration: underline;
    }
    
    .btn-link.text-primary {
        text-decoration: none;
    }
    .btn-link.text-primary:hover {
        text-decoration: underline;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
    .bg-soft-primary {
    background-color: #e3f2fd !important;
}
.bg-soft-success {
    background-color: #e8f5e9 !important;
}
.bg-soft-warning {
    background-color: #fff3e0 !important;
}
.bg-soft-info {
    background-color: #e0f7fa !important;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// دالة حساب أيام الإجازة
function calculateLeaveDays(employeeId, maxDays) {
    var startDateInput = document.getElementById('start_date_' + employeeId);
    var endDateInput = document.getElementById('end_date_' + employeeId);
    var daysCountSpan = document.getElementById('days_count_' + employeeId);
    var durationInput = document.getElementById('duration_' + employeeId);
    var errorDiv = document.getElementById('days_error_' + employeeId);
    var errorMessage = document.getElementById('error_message_' + employeeId);
    var submitBtn = document.getElementById('submit_leave_' + employeeId);
    var remainingDisplay = document.getElementById('remaining_days_display_' + employeeId);
    
    // إخفاء الخطأ أولاً
    if (errorDiv) errorDiv.style.display = 'none';
    if (submitBtn) submitBtn.disabled = true;
    
    // التحقق من وجود التواريخ
    if (!startDateInput || !endDateInput) return;
    if (!startDateInput.value || !endDateInput.value) {
        if (daysCountSpan) daysCountSpan.textContent = '0';
        if (durationInput) durationInput.value = '0';
        return;
    }
    
    var startDate = new Date(startDateInput.value);
    var endDate = new Date(endDateInput.value);
    
    // التحقق من صحة التواريخ
    if (isNaN(startDate.getTime()) || isNaN(endDate.getTime())) {
        if (daysCountSpan) daysCountSpan.textContent = '0';
        if (durationInput) durationInput.value = '0';
        return;
    }
    
    // التحقق من أن تاريخ النهاية ليس قبل تاريخ البداية
    if (endDate < startDate) {
        if (errorDiv) {
            errorDiv.style.display = 'block';
            if (errorMessage) errorMessage.textContent = 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية!';
        }
        if (daysCountSpan) daysCountSpan.textContent = '0';
        if (durationInput) durationInput.value = '0';
        return;
    }
    
    // حساب عدد الأيام (بما في ذلك يوم البداية والنهاية)
    var timeDiff = endDate.getTime() - startDate.getTime();
    var days = Math.floor(timeDiff / (1000 * 3600 * 24)) + 1;
    
    // تحديث عرض عدد الأيام
    if (daysCountSpan) daysCountSpan.textContent = days;
    if (durationInput) durationInput.value = days;
    
    // التحقق من أن عدد الأيام لا يتجاوز الرصيد المتبقي
    if (days > maxDays) {
        if (errorDiv) {
            errorDiv.style.display = 'block';
            if (errorMessage) {
                errorMessage.textContent = 'عدد الأيام المطلوبة (' + days + ' يوم) يتجاوز الرصيد المتبقي (' + maxDays + ' يوم)!';
            }
        }
        if (submitBtn) submitBtn.disabled = true;
        return;
    }
    
    // كل شيء صحيح - تمكين زر الإضافة
    if (submitBtn) submitBtn.disabled = false;
    if (errorDiv) errorDiv.style.display = 'none';
}

// دالة حساب التسوية
function calculateSettlement(employeeId, dailyRate, maxDays) {
    var daysInput = document.getElementById('settle_days_' + employeeId);
    var amountSpan = document.getElementById('settlement_amount_' + employeeId);
    var errorDiv = document.getElementById('settle_days_error_' + employeeId);
    var submitBtn = document.getElementById('settle_submit_' + employeeId);
    
    if (!daysInput) return;
    
    var days = parseFloat(daysInput.value) || 0;
    
    if (days < 0.5) {
        amountSpan.textContent = '0.00';
        if (submitBtn) submitBtn.disabled = true;
        if (errorDiv) errorDiv.style.display = 'none';
        return;
    }
    
    if (days > maxDays) {
        if (errorDiv) errorDiv.style.display = 'block';
        if (submitBtn) submitBtn.disabled = true;
        amountSpan.textContent = '0.00';
        return;
    }
    
    if (errorDiv) errorDiv.style.display = 'none';
    if (submitBtn) submitBtn.disabled = false;
    
    var amount = days * dailyRate;
    amountSpan.textContent = amount.toFixed(2);
}

$(document).ready(function() {
    // تهيئة مودالات التسوية
    $('[id^="settleModal"]').each(function() {
        var modalId = $(this).attr('id');
        var employeeId = modalId.replace('settleModal', '');
        
        $(this).on('shown.bs.modal', function() {
            var daysInput = document.getElementById('settle_days_' + employeeId);
            if (daysInput) {
                daysInput.value = '';
                var amountSpan = document.getElementById('settlement_amount_' + employeeId);
                if (amountSpan) amountSpan.textContent = '0.00';
                var submitBtn = document.getElementById('settle_submit_' + employeeId);
                if (submitBtn) submitBtn.disabled = true;
                var errorDiv = document.getElementById('settle_days_error_' + employeeId);
                if (errorDiv) errorDiv.style.display = 'none';
            }
        });
        
        $(this).on('hidden.bs.modal', function() {
            var daysInput = document.getElementById('settle_days_' + employeeId);
            if (daysInput) {
                daysInput.value = '';
                var amountSpan = document.getElementById('settlement_amount_' + employeeId);
                if (amountSpan) amountSpan.textContent = '0.00';
                var submitBtn = document.getElementById('settle_submit_' + employeeId);
                if (submitBtn) submitBtn.disabled = true;
                var errorDiv = document.getElementById('settle_days_error_' + employeeId);
                if (errorDiv) errorDiv.style.display = 'none';
            }
        });
    });

    // عند فتح مودال الإضافة، إعادة تعيين الحقول
    $('[id^="addLeaveModal"]').on('shown.bs.modal', function() {
        var modalId = $(this).attr('id');
        var employeeId = modalId.replace('addLeaveModal', '');
        
        // إعادة تعيين الحقول
        var startDateInput = document.getElementById('start_date_' + employeeId);
        var endDateInput = document.getElementById('end_date_' + employeeId);
        var daysCountSpan = document.getElementById('days_count_' + employeeId);
        var durationInput = document.getElementById('duration_' + employeeId);
        var errorDiv = document.getElementById('days_error_' + employeeId);
        var submitBtn = document.getElementById('submit_leave_' + employeeId);
        
        if (startDateInput) startDateInput.value = '';
        if (endDateInput) endDateInput.value = '';
        if (daysCountSpan) daysCountSpan.textContent = '0';
        if (durationInput) durationInput.value = '0';
        if (errorDiv) errorDiv.style.display = 'none';
        if (submitBtn) submitBtn.disabled = true;
    });
});
</script>

@endsection