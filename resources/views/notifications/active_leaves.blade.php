@extends('layouts.app')

@section('title', 'الموظفين في إجازة')

@section('content')
<style>
    .active-leave-card {
        border-radius: 12px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        background: white;
        position: relative;
        overflow: hidden;
    }
    
    .active-leave-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #28a745, #20c997);
    }
    
    .active-leave-card.urgent::before {
        background: linear-gradient(90deg, #dc3545, #fd7e14);
    }
    
    .active-leave-card.warning::before {
        background: linear-gradient(90deg, #ffc107, #fd7e14);
    }
    
    .active-leave-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    
    .active-leave-card .employee-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: 600;
        color: white;
    }
    
    .leave-progress {
        height: 8px;
        border-radius: 4px;
        background: #e9ecef;
        overflow: hidden;
        margin-top: 0.5rem;
    }
    
    .leave-progress .progress-bar {
        height: 100%;
        border-radius: 4px;
        transition: width 1s ease;
    }
    
    .days-remaining {
        font-size: 1.5rem;
        font-weight: 700;
    }
    
    .days-remaining.danger { color: #dc3545; }
    .days-remaining.warning { color: #fd7e14; }
    .days-remaining.success { color: #28a745; }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .status-badge.on-leave { background: #cfe2ff; color: #0d6efd; }
    .status-badge.returning-soon { background: #fff3cd; color: #856404; }
    .status-badge.returning-today { background: #f8d7da; color: #721c24; }
</style>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">
                <i class="fas fa-umbrella-beach text-primary me-2"></i>
                الموظفين في إجازة
                <span class="badge bg-primary ms-2">{{ $activeLeaves->count() }}</span>
            </h4>
            <p class="text-muted small mb-0">عرض الموظفين الذين في إجازة حالياً والمتبقي من إجازتهم</p>
        </div>
        <div>
            <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-bell me-1"></i>
                التنبيهات
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm ms-2">
                <i class="fas fa-arrow-left me-1"></i>
                رجوع
            </a>
        </div>
    </div>

    @if($activeLeaves->count() == 0)
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-umbrella-beach text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3">لا يوجد موظفين في إجازة حالياً</h5>
                <p class="text-muted">جميع الموظفين في مقر العمل</p>
            </div>
        </div>
    @else
        <div class="row">
            @foreach($activeLeaves as $leave)
                @php
                    $isUrgent = $leave->days_remaining <= 5;
                    $isWarning = $leave->days_remaining <= 15 && $leave->days_remaining > 5;
                    $cardClass = $isUrgent ? 'urgent' : ($isWarning ? 'warning' : '');
                    $daysClass = $isUrgent ? 'danger' : ($isWarning ? 'warning' : 'success');
                    $statusText = $isUrgent ? 'يعود قريباً جداً' : ($isWarning ? 'يعود قريباً' : 'في إجازة');
                    $statusClass = $isUrgent ? 'returning-today' : ($isWarning ? 'returning-soon' : 'on-leave');
                @endphp
                
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="active-leave-card p-3 h-100 {{ $cardClass }}">
                        <div class="d-flex align-items-start">
                            <div class="employee-avatar" style="background: {{ $isUrgent ? '#dc3545' : ($isWarning ? '#fd7e14' : '#28a745') }};">
                                {{ substr($leave->employee->name, 0, 1) }}
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-0">{{ $leave->employee->name }}
                                            @if(($leave->type ?? '') === 'unpaid')
                                                <span class="badge bg-dark">أجازة بدون مرتب</span>
                                            @endif
                                        </h6>
                                        <small class="text-muted">{{ $leave->employee->department->name ?? '-' }}</small>
                                    </div>
                                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                </div>
                                
                                <div class="mt-2">
                                    <div class="d-flex justify-content-between small">
                                        <span><i class="fas fa-calendar-start me-1"></i>{{ $leave->start_date_formatted }}</span>
                                        <span><i class="fas fa-arrow-right"></i></span>
                                        <span><i class="fas fa-calendar-end me-1"></i>{{ $leave->end_date_formatted }}</span>
                                    </div>
                                    
                                    <div class="leave-progress">
                                        <div class="progress-bar {{ $isUrgent ? 'bg-danger' : ($isWarning ? 'bg-warning' : 'bg-success') }}" 
                                             style="width: {{ min($leave->progress_percentage, 100) }}%;">
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between mt-2 align-items-end">
                                        <div>
                                            <small class="text-muted">مضى {{ $leave->elapsed_days }} يوم</small>
                                            <br>
                                            <small class="text-muted">إجمالي {{ $leave->total_days }} يوم</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="days-remaining {{ $daysClass }}">
                                                {{ $leave->days_remaining }}
                                            </div>
                                            <small class="text-muted">يوم متبقي</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 pt-2 border-top">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('employees.show', $leave->employee->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-user me-1"></i>
                                    عرض الموظف
                                </a>
                                <a href="{{ ($leave->type ?? '') === 'unpaid' ? route('leave_requests.view_pdf', $leave->id) : route('annual_leave.view-pdf', $leave->id) }}" class="btn btn-sm btn-secondary" target="_blank">
                                    <i class="fas fa-file-pdf me-1"></i>
                                    PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- إحصائيات سريعة -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="stat-box">
                            <h5 class="mb-0">{{ $activeLeaves->count() }}</h5>
                            <small class="text-muted">إجمالي في إجازة</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box">
                            <h5 class="mb-0 text-warning">{{ $activeLeaves->filter(function($l) { return $l->days_remaining <= 15 && $l->days_remaining > 5; })->count() }}</h5>
                            <small class="text-muted">يعودون خلال 15 يوم</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box">
                            <h5 class="mb-0 text-danger">{{ $activeLeaves->filter(function($l) { return $l->days_remaining <= 5; })->count() }}</h5>
                            <small class="text-muted">يعودون خلال 5 أيام</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box">
                            <h5 class="mb-0 text-success">{{ $activeLeaves->filter(function($l) { return $l->days_remaining > 15; })->count() }}</h5>
                            <small class="text-muted">في بداية الإجازة</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection