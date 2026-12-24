@extends('layouts.app')
@section('title', 'عرض وطباعة التنبيهات المحفوظة')

@section('content')
<style>
    /* ===== الصفحة ===== */
    .saved-page { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; padding: 20px 0; }
    .saved-page .page-header { background: linear-gradient(135deg, #0d2840 0%, #1a5276 50%, #1a6e8e 100%); padding: 25px 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(13, 40, 64, 0.3); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
    .saved-page .page-header h2 { color: #fff; font-weight: 900; font-size: 26px; margin: 0; }
    .saved-page .page-header h2 i { color: #c9a84c; margin-left: 10px; }
    .saved-page .page-header .sub-text { color: rgba(255,255,255,0.7); font-size: 13px; margin-top: 4px; }
    .saved-page .page-header .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: 2px solid rgba(255,255,255,0.2); border-radius: 10px; padding: 10px 25px; font-weight: 700; text-decoration: none; transition: all 0.3s; }
    .saved-page .page-header .btn-back:hover { background: rgba(255,255,255,0.25); color: #fff; transform: translateX(-5px); }

    /* ===== الفلتر ===== */
    .saved-page .filter-card { background: #fff; border-radius: 15px; padding: 20px 25px; box-shadow: 0 8px 25px rgba(0,0,0,0.08); margin-bottom: 25px; }
    .saved-page .filter-card .form-label { font-weight: 700; color: #0d2840; font-size: 13px; margin-bottom: 5px; }
    .saved-page .filter-card .form-control,
    .saved-page .filter-card .form-select { border-radius: 8px; border: 2px solid #e2e8f0; padding: 8px 12px; font-size: 13px; }
    .saved-page .filter-card .form-control:focus,
    .saved-page .filter-card .form-select:focus { border-color: #1a5276; box-shadow: 0 0 0 3px rgba(26, 82, 118, 0.12); }
    .saved-page .btn-search { background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%); color: #fff; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 700; width: 100%; transition: all 0.3s; }
    .saved-page .btn-search:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(13, 40, 64, 0.3); }
    .saved-page .btn-print-all { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: #fff; border: none; border-radius: 8px; padding: 10px 25px; font-weight: 700; transition: all 0.3s; }
    .saved-page .btn-print-all:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3); }
    .saved-page .btn-print-history { background: linear-gradient(135deg, #8b0000 0%, #c0392b 100%); color: #fff; border: none; border-radius: 8px; padding: 10px 25px; font-weight: 700; transition: all 0.3s; }
    .saved-page .btn-print-history:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139, 0, 0, 0.3); }

    /* ===== الجدول ===== */
    .saved-page .table-card { background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
    .saved-page .table thead th { background: #0d2840; color: #fff; font-weight: 700; font-size: 12px; padding: 12px 8px; text-align: center; border: none; }
    .saved-page .table tbody td { padding: 10px 8px; vertical-align: middle; font-size: 13px; text-align: center; }
    .saved-page .table tbody tr:hover { background: #f7fafc; }

    /* ===== الشارات ===== */
    .saved-page .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: 700; font-size: 11px; color: #fff; }
    .saved-page .status-present { background: #28a745; }
    .saved-page .status-absent { background: #dc3545; }
    .saved-page .status-leave { background: #ffc107; color: #333; }
    .saved-page .status-sick_leave { background: #17a2b8; }
    .saved-page .status-unpaid_leave { background: #6c757d; }
    .saved-page .status-on_mission { background: #007bff; }
    .saved-page .status-late { background: #fd7e14; }
    .saved-page .status-early_leave { background: #e83e8c; }

    .saved-page .type-badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: 700; }
    .saved-page .type-full { background: #cce5ff; color: #004085; }
    .saved-page .type-checkout { background: #fff3cd; color: #856404; }
    .saved-page .type-checkin { background: #d4edda; color: #155724; }

    .saved-page .reason-cell { text-align: right; font-size: 12px; max-width: 250px; word-wrap: break-word; }
    .saved-page .empty-state { text-align: center; padding: 60px 20px; color: #888; }
    .saved-page .empty-state i { font-size: 60px; color: #cbd5e0; margin-bottom: 15px; }

    /* ===== ملخص ===== */
    .saved-page .summary-bar { background: #fff; border-radius: 12px; padding: 15px 20px; margin-bottom: 20px; display: flex; justify-content: space-around; flex-wrap: wrap; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .saved-page .summary-bar .summary-item { text-align: center; padding: 0 20px; }
    .saved-page .summary-bar .summary-item .label { font-size: 11px; color: #666; display: block; }
    .saved-page .summary-bar .summary-item .value { font-size: 22px; font-weight: 800; color: #0d2840; }
    .saved-page .summary-bar .summary-item.full .value { color: #004085; }
    .saved-page .summary-bar .summary-item.checkout .value { color: #856404; }
    .saved-page .summary-bar .summary-item.checkin .value { color: #155724; }

    /* ===== التبويبات ===== */
    .saved-page .mode-tabs { display: flex; gap: 10px; margin-bottom: 20px; }
    .saved-page .mode-tabs .mode-tab { flex: 1; background: #fff; border: 2px solid #e2e8f0; border-radius: 12px; padding: 15px 20px; text-align: center; cursor: pointer; transition: all 0.3s; text-decoration: none; color: #4a5568; font-weight: 700; }
    .saved-page .mode-tabs .mode-tab:hover { border-color: #1a5276; transform: translateY(-2px); }
    .saved-page .mode-tabs .mode-tab.active { background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%); color: #fff; border-color: #0d2840; box-shadow: 0 6px 20px rgba(13, 40, 64, 0.3); }
    .saved-page .mode-tabs .mode-tab .icon { font-size: 24px; display: block; margin-bottom: 5px; }
    .saved-page .mode-tabs .mode-tab .title { font-size: 14px; }
    .saved-page .mode-tabs .mode-tab .subtitle { font-size: 10px; opacity: 0.7; margin-top: 3px; }

    /* ===== بطاقة الموظف ===== */
    .employee-info-card { background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%); color: white; border-radius: 12px; padding: 20px 25px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
    .employee-info-card .emp-name { font-size: 22px; font-weight: 900; }
    .employee-info-card .emp-meta { font-size: 13px; opacity: 0.85; margin-top: 5px; }
    .employee-info-card .emp-stats { display: flex; gap: 20px; flex-wrap: wrap; }
    .employee-info-card .emp-stat { text-align: center; }
    .employee-info-card .emp-stat .num { font-size: 24px; font-weight: 900; color: #c9a84c; }
    .employee-info-card .emp-stat .lbl { font-size: 10px; opacity: 0.8; }

    /* ===== Custom Searchable Select ===== */
    .custom-select-wrapper { position: relative; width: 100%; }
    .custom-select-trigger { width: 100%; min-height: 42px; border: 2px solid #e2e8f0; border-radius: 8px; background: #fff; padding: 8px 12px; font-size: 13px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; gap: 8px; transition: all 0.3s; color: #333; text-align: right; }
    .custom-select-trigger:hover { border-color: #cbd5e0; }
    .custom-select-trigger.open { border-color: #1a5276; box-shadow: 0 0 0 3px rgba(26, 82, 118, 0.12); }
    .custom-select-trigger .selected-text { flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .custom-select-trigger .selected-text.placeholder { color: #94a3b8; }
    .custom-select-trigger .arrow { color: #64748b; transition: transform 0.3s; font-size: 10px; }
    .custom-select-trigger.open .arrow { transform: rotate(180deg); }
    .custom-select-dropdown { display: none; position: absolute; top: calc(100% + 4px); right: 0; left: 0; background: #fff; border: 2px solid #1a5276; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 1050; max-height: 350px; overflow: hidden; }
    .custom-select-dropdown.open { display: block; }
    .custom-select-search { width: 100%; border: none; border-bottom: 2px solid #e2e8f0; padding: 10px 12px; font-size: 13px; outline: none; background: #f8f9fa; border-radius: 6px 6px 0 0; }
    .custom-select-search:focus { background: #fff; border-bottom-color: #1a5276; }
    .custom-select-options { max-height: 280px; overflow-y: auto; padding: 4px 0; }
    .custom-select-option { padding: 8px 12px; font-size: 13px; cursor: pointer; transition: background 0.15s; display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .custom-select-option:hover { background: #f0f4f8; }
    .custom-select-option.selected { background: #1a5276; color: #fff; }
    .custom-select-option.selected .emp-badge { background: rgba(255,255,255,0.2); color: #fff; }
    .custom-select-option .emp-name { flex: 1; }
    .custom-select-option .emp-badge { background: #e2e8f0; color: #4a5568; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 700; }
    .custom-select-empty { padding: 20px; text-align: center; color: #94a3b8; font-size: 12px; }
    .custom-select-options::-webkit-scrollbar { width: 6px; }
    .custom-select-options::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 3px; }
</style>

<div class="saved-page">
    <div class="container-fluid py-4">
        <!-- HEADER -->
        <div class="page-header">
            <div>
                <h2><i class="fas fa-archive"></i> عرض وطباعة التنبيهات المحفوظة</h2>
                <div class="sub-text">
                    <i class="fas fa-info-circle me-1"></i>
                    اختر بين عرض تنبيهات يوم محدد، أو سجل موظف كامل بكل تواريخه
                </div>
            </div>
            <a href="{{ route('daily-movement-alerts.index') }}" class="btn-back">
                <i class="fas fa-arrow-right me-2"></i> رجوع للقائمة
            </a>
        </div>

        <!-- التبويبات -->
        <div class="mode-tabs">
            <a href="{{ route('daily-movement-alerts.saved-alerts', array_filter(['mode' => 'daily', 'date' => $date, 'project_id' => $projectId, 'department_id' => $departmentId])) }}"
               class="mode-tab {{ $mode === 'daily' ? 'active' : '' }}">
                <span class="icon">📅</span>
                <span class="title">تنبيهات يوم محدد</span>
                <span class="subtitle">عرض كل تنبيهات يوم واحد</span>
            </a>
            <a href="{{ route('daily-movement-alerts.saved-alerts', array_filter(['mode' => 'employee_history', 'project_id' => $projectId, 'department_id' => $departmentId, 'employee_id' => $employeeId])) }}"
               class="mode-tab {{ $mode === 'employee_history' ? 'active' : '' }}">
                <span class="icon">👤</span>
                <span class="title">سجل موظف كامل</span>
                <span class="subtitle">كل تنبيهات الموظف في كل التواريخ</span>
            </a>
        </div>

        {{-- ============================================================ --}}
        {{-- وضع 1: يوم محدد --}}
        {{-- ============================================================ --}}
        @if($mode === 'daily')
            <div class="filter-card">
                <form method="GET" action="{{ route('daily-movement-alerts.saved-alerts') }}">
                    <input type="hidden" name="mode" value="daily">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">📅 التاريخ:</label>
                            <input type="date" name="date" class="form-control" value="{{ $date ?? now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">🏢 المشروع:</label>
                            <select name="project_id" class="form-select" required id="dailyProjectSelect">
                                <option value="" disabled {{ !$projectId ? 'selected' : '' }}>اختر مشروعاً</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">🏛️ القسم (اختياري):</label>
                            <select name="department_id" class="form-select" id="dailyDeptSelect">
                                <option value="">الكل</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn-search">
                                <i class="fas fa-search me-1"></i> عرض التنبيهات
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            @if($date && $projectId)
                @if($alerts->isEmpty())
                    <div class="table-card">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h5>لا توجد تنبيهات مسجلة</h5>
                            <p>لم يتم تسجيل أي تنبيهات لهذا التاريخ والمشروع.</p>
                        </div>
                    </div>
                @else
                    @php
                        $fullCount = $alerts->where('alert_type', 'full')->count();
                        $checkOutCount = $alerts->where('alert_type', 'check_out')->count();
                        $checkInCount = $alerts->where('alert_type', 'check_in')->count();
                    @endphp
                    <div class="summary-bar">
                        <div class="summary-item"><span class="label">📋 إجمالي</span><span class="value">{{ $alerts->count() }}</span></div>
                        <div class="summary-item full"><span class="label">📌 حضور وانصراف</span><span class="value">{{ $fullCount }}</span></div>
                        <div class="summary-item checkout"><span class="label">🚪 انصراف فقط</span><span class="value">{{ $checkOutCount }}</span></div>
                        <div class="summary-item checkin"><span class="label">🚪 حضور فقط</span><span class="value">{{ $checkInCount }}</span></div>
                    </div>
                    <div class="text-end mb-3">
                        <button type="button" class="btn-print-all" onclick="printDailyAlerts()">
                            <i class="fas fa-print me-2"></i> 🖨 طباعة جميع التنبيهات ({{ $alerts->count() }})
                        </button>
                    </div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dailyAlertsTable">
                                <thead>
                                    <tr>
                                        <th style="width: 4%;">#</th>
                                        <th style="width: 13%;">اسم الموظف</th>
                                        <th style="width: 8%;">رقم الموظف</th>
                                        <th style="width: 10%;">القسم</th>
                                        <th style="width: 9%;">نوع التنبيه</th>
                                        <th style="width: 10%;">الحالة</th>
                                        <th style="width: 7%;">حضور</th>
                                        <th style="width: 7%;">انصراف</th>
                                        <th style="width: 32%;">السبب</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($alerts as $index => $alert)
                                        @php
                                            $typeLabel = match($alert->alert_type) { 'full' => 'حضور وانصراف', 'check_out' => 'انصراف فقط', 'check_in' => 'حضور فقط', default => '-' };
                                            $typeClass = match($alert->alert_type) { 'full' => 'type-full', 'check_out' => 'type-checkout', 'check_in' => 'type-checkin', default => '' };
                                            $status = match($alert->alert_type) { 'full' => $alert->full_status, 'check_out' => $alert->check_out_status, 'check_in' => $alert->check_in_status, default => null };
                                            $statusLabel = match($status) { 'present' => 'حضور', 'absent' => 'غياب', 'leave' => 'إجازة بمرتب', 'sick_leave' => 'إجازة مرضية', 'unpaid_leave' => 'بدون مرتب', 'on_mission' => 'مهمة بالخارج', 'late' => 'حضور متأخر', 'early_leave' => 'انصراف مبكر', default => $status ?? '-' };
                                            $checkIn = match($alert->alert_type) { 'full' => $alert->full_check_in, 'check_in' => $alert->check_in_time, default => null };
                                            $checkOut = match($alert->alert_type) { 'full' => $alert->full_check_out, 'check_out' => $alert->check_out_time, default => null };
                                            $reason = match($alert->alert_type) { 'full' => $alert->full_notes, 'check_out' => $alert->check_out_notes, 'check_in' => $alert->check_in_notes, default => null };
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td style="font-weight: 600;">{{ $alert->employee->name ?? '-' }}</td>
                                            <td>{{ $alert->employee_id ? 'EMP-' . $alert->employee_id : '-' }}</td>
                                            <td>{{ $alert->employee->department->name ?? '-' }}</td>
                                            <td><span class="type-badge {{ $typeClass }}">{{ $typeLabel }}</span></td>
                                            <td><span class="status-badge status-{{ $status }}">{{ $statusLabel }}</span></td>
                                            <td>{{ $checkIn ? \Carbon\Carbon::parse($checkIn)->format('H:i') : '-' }}</td>
                                            <td>{{ $checkOut ? \Carbon\Carbon::parse($checkOut)->format('H:i') : '-' }}</td>
                                            <td class="reason-cell">{{ $reason ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @else
                <div class="table-card">
                    <div class="empty-state">
                        <i class="fas fa-filter"></i>
                        <h5>اختر التاريخ والمشروع</h5>
                        <p>حدد التاريخ والمشروع ثم اضغط "عرض التنبيهات".</p>
                    </div>
                </div>
            @endif
        @endif

        {{-- ============================================================ --}}
        {{-- وضع 2: سجل موظف كامل --}}
        {{-- ============================================================ --}}
        @if($mode === 'employee_history')
            <div class="filter-card">
                <form method="GET" action="{{ route('daily-movement-alerts.saved-alerts') }}">
                    <input type="hidden" name="mode" value="employee_history">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">🏢 المشروع: <span class="text-danger">*</span></label>
                            <select name="project_id" class="form-select" required id="historyProjectSelect">
                                <option value="" disabled {{ !$projectId ? 'selected' : '' }}>اختر مشروعاً</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">🏛️ القسم (اختياري):</label>
                            <select name="department_id" class="form-select" id="historyDeptSelect">
                                <option value="">الكل</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">👤 الموظف: <span class="text-danger">*</span></label>
                            <div class="custom-select-wrapper" id="employeeCustomSelect">
                                <input type="hidden" name="employee_id" id="historyEmployeeValue" value="{{ $employeeId ?? '' }}">
                                <div class="custom-select-trigger" id="employeeTrigger" tabindex="0">
                                    <span class="selected-text placeholder" id="employeeSelectedText">👤 اختر موظفاً...</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-select-dropdown" id="employeeDropdown">
                                    <input type="text" class="custom-select-search" id="employeeSearch" placeholder="🔍 ابحث بالاسم أو الرقم..." autocomplete="off">
                                    <div class="custom-select-options" id="employeeOptions">
                                        @foreach($employees as $emp)
                                            <div class="custom-select-option" 
                                                 data-value="{{ $emp->id }}" 
                                                 data-search="{{ strtolower($emp->name . ' ' . ($emp->job_number ?? 'EMP-' . $emp->id)) }}">
                                                <span class="emp-name">{{ $emp->name }}</span>
                                                <span class="emp-badge">{{ $emp->job_number ?? 'EMP-' . $emp->id }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="custom-select-empty" id="employeeEmpty" style="display: none;">
                                        ❌ لا توجد نتائج مطابقة
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label" style="font-size: 11px;">📅 من:</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date', $defaultFromDate) }}">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label" style="font-size: 11px;">📅 إلى:</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date', $defaultToDate) }}">
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn-search">
                                <i class="fas fa-search me-1"></i> عرض السجل
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            @if($selectedEmployee)
                @php
                    $totalAlerts = $employeeHistory->count();
                    $presentCount = $employeeHistory->filter(function($a) {
                        $status = match($a->alert_type) { 'full' => $a->full_status, 'check_out' => $a->check_out_status, 'check_in' => $a->check_in_status, default => null };
                        return $status === 'present';
                    })->count();
                    $absentCount = $employeeHistory->filter(function($a) {
                        $status = match($a->alert_type) { 'full' => $a->full_status, 'check_out' => $a->check_out_status, 'check_in' => $a->check_in_status, default => null };
                        return $status === 'absent';
                    })->count();
                    $leaveCount = $employeeHistory->filter(function($a) {
                        $status = match($a->alert_type) { 'full' => $a->full_status, 'check_out' => $a->check_out_status, 'check_in' => $a->check_in_status, default => null };
                        return in_array($status, ['leave', 'sick_leave', 'unpaid_leave']);
                    })->count();
                @endphp

                <div class="employee-info-card">
                    <div>
                        <div class="emp-name">👤 {{ $selectedEmployee->name }}</div>
                        <div class="emp-meta">
                            {{ $selectedEmployee->job_number ? '📋 ' . $selectedEmployee->job_number : '' }}
                            {{ $selectedEmployee->department ? ' | 🏢 ' . $selectedEmployee->department->name : '' }}
                            {{ $selectedEmployee->project ? ' | 🏗️ ' . $selectedEmployee->project->name : '' }}
                        </div>
                    </div>
                    <div class="emp-stats">
                        <div class="emp-stat"><div class="num">{{ $totalAlerts }}</div><div class="lbl">إجمالي</div></div>
                        <div class="emp-stat"><div class="num" style="color:#28a745;">{{ $presentCount }}</div><div class="lbl">حضور</div></div>
                        <div class="emp-stat"><div class="num" style="color:#dc3545;">{{ $absentCount }}</div><div class="lbl">غياب</div></div>
                        <div class="emp-stat"><div class="num" style="color:#ffc107;">{{ $leaveCount }}</div><div class="lbl">إجازات</div></div>
                    </div>
                </div>

                @if($employeeHistory->isEmpty())
                    <div class="table-card">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h5>لا توجد تنبيهات لهذا الموظف</h5>
                            <p>لم يتم تسجيل أي تنبيهات لهذا الموظف في الفترة المحددة ({{ $defaultFromDate }} → {{ $defaultToDate }}).</p>
                        </div>
                    </div>
                @else
                    <div class="text-end mb-3">
                        <button type="button" class="btn-print-history" onclick="printEmployeeHistory()">
                            <i class="fas fa-print me-2"></i> 🖨 طباعة سجل الموظف ({{ $employeeHistory->count() }})
                        </button>
                    </div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="employeeHistoryTable">
                                <thead>
                                    <tr>
                                        <th style="width: 4%;">#</th>
                                        <th style="width: 10%;">📅 التاريخ</th>
                                        <th style="width: 10%;">نوع التنبيه</th>
                                        <th style="width: 10%;">الحالة</th>
                                        <th style="width: 8%;">حضور</th>
                                        <th style="width: 8%;">انصراف</th>
                                        <th style="width: 50%;">السبب</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($employeeHistory as $index => $alert)
                                        @php
                                            $typeLabel = match($alert->alert_type) { 'full' => 'حضور وانصراف', 'check_out' => 'انصراف فقط', 'check_in' => 'حضور فقط', default => '-' };
                                            $typeClass = match($alert->alert_type) { 'full' => 'type-full', 'check_out' => 'type-checkout', 'check_in' => 'type-checkin', default => '' };
                                            $status = match($alert->alert_type) { 'full' => $alert->full_status, 'check_out' => $alert->check_out_status, 'check_in' => $alert->check_in_status, default => null };
                                            $statusLabel = match($status) { 'present' => 'حضور', 'absent' => 'غياب', 'leave' => 'إجازة بمرتب', 'sick_leave' => 'إجازة مرضية', 'unpaid_leave' => 'بدون مرتب', 'on_mission' => 'مهمة بالخارج', 'late' => 'حضور متأخر', 'early_leave' => 'انصراف مبكر', default => $status ?? '-' };
                                            $checkIn = match($alert->alert_type) { 'full' => $alert->full_check_in, 'check_in' => $alert->check_in_time, default => null };
                                            $checkOut = match($alert->alert_type) { 'full' => $alert->full_check_out, 'check_out' => $alert->check_out_time, default => null };
                                            $reason = match($alert->alert_type) { 'full' => $alert->full_notes, 'check_out' => $alert->check_out_notes, 'check_in' => $alert->check_in_notes, default => null };
                                        @endphp
                                        <tr data-alert-id="{{ $alert->id }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td style="font-weight: 600; color: #0d2840;">{{ \Carbon\Carbon::parse($alert->alert_date)->format('d/m/Y') }}</td>
                                            <td><span class="type-badge {{ $typeClass }}">{{ $typeLabel }}</span></td>
                                            <td><span class="status-badge status-{{ $status }}">{{ $statusLabel }}</span></td>
                                            <td>{{ $checkIn ? \Carbon\Carbon::parse($checkIn)->format('H:i') : '-' }}</td>
                                            <td>{{ $checkOut ? \Carbon\Carbon::parse($checkOut)->format('H:i') : '-' }}</td>
                                            <td class="reason-cell">{{ $reason ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @else
                <div class="table-card">
                    <div class="empty-state">
                        <i class="fas fa-user"></i>
                        <h5>اختر موظفاً لعرض سجله</h5>
                        <p>حدد المشروع ثم الموظف لعرض كل تنبيهاته في الفترة المحددة (افتراضياً: من أول الشهر الحالي إلى اليوم).</p>
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>

<script>
// ============================================================
// ✅ Custom Searchable Select
// ============================================================
(function() {
    const wrapper = document.getElementById('employeeCustomSelect');
    if (!wrapper) return;
    
    const trigger = document.getElementById('employeeTrigger');
    const dropdown = document.getElementById('employeeDropdown');
    const searchInput = document.getElementById('employeeSearch');
    const optionsContainer = document.getElementById('employeeOptions');
    const emptyState = document.getElementById('employeeEmpty');
    const hiddenInput = document.getElementById('historyEmployeeValue');
    const selectedText = document.getElementById('employeeSelectedText');
    const allOptions = optionsContainer.querySelectorAll('.custom-select-option');
    
    const initialValue = hiddenInput.value;
    if (initialValue) {
        allOptions.forEach(opt => {
            if (opt.dataset.value === initialValue) {
                opt.classList.add('selected');
                selectedText.textContent = opt.querySelector('.emp-name').textContent + 
                                          ' (' + opt.querySelector('.emp-badge').textContent + ')';
                selectedText.classList.remove('placeholder');
            }
        });
    }
    
    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        const isOpen = dropdown.classList.contains('open');
        document.querySelectorAll('.custom-select-dropdown.open').forEach(d => {
            if (d !== dropdown) {
                d.classList.remove('open');
                const prev = d.previousElementSibling;
                if (prev) prev.classList.remove('open');
            }
        });
        if (isOpen) {
            dropdown.classList.remove('open');
            trigger.classList.remove('open');
        } else {
            dropdown.classList.add('open');
            trigger.classList.add('open');
            searchInput.value = '';
            filterOptions('');
            setTimeout(() => searchInput.focus(), 100);
        }
    });
    
    document.addEventListener('click', function(e) {
        if (!wrapper.contains(e.target)) {
            dropdown.classList.remove('open');
            trigger.classList.remove('open');
        }
    });
    
    searchInput.addEventListener('input', function() {
        filterOptions(this.value.trim().toLowerCase());
    });
    
    function filterOptions(query) {
        let visibleCount = 0;
        allOptions.forEach(opt => {
            const searchText = opt.dataset.search || '';
            if (query === '' || searchText.includes(query)) {
                opt.style.display = 'flex';
                visibleCount++;
            } else {
                opt.style.display = 'none';
            }
        });
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }
    
    allOptions.forEach(opt => {
        opt.addEventListener('click', function() {
            allOptions.forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            hiddenInput.value = opt.dataset.value;
            const empName = opt.querySelector('.emp-name').textContent;
            const empBadge = opt.querySelector('.emp-badge').textContent;
            selectedText.textContent = empName + ' (' + empBadge + ')';
            selectedText.classList.remove('placeholder');
            dropdown.classList.remove('open');
            trigger.classList.remove('open');
        });
    });
    
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            dropdown.classList.remove('open');
            trigger.classList.remove('open');
        }
    });
    
    trigger.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            trigger.click();
        }
    });
})();

// ============================================================
// ✅ طباعة يوم محدد — مع تمرير التاريخ والمشروع
// ============================================================
function printDailyAlerts() {
    const table = document.getElementById('dailyAlertsTable');
    if (!table) { alert('⚠️ الجدول غير موجود'); return; }
    
    const rows = [];
    
    table.querySelectorAll('tbody tr').forEach(function(row) {
        const cells = row.querySelectorAll('td');
        if (cells.length < 9) return;
        
        // ✅ الترتيب الصحيح 0..8 (بدون أي إزاحة)
        const empName  = cells[1] ? cells[1].textContent.trim() : '-';
        const empId    = cells[2] ? cells[2].textContent.trim() : '-';
        const dept     = cells[3] ? cells[3].textContent.trim() : '-';
        const type     = cells[4] ? cells[4].textContent.trim() : '-';
        const status   = cells[5] ? cells[5].textContent.trim() : '-';
        const checkIn  = cells[6] ? cells[6].textContent.trim() : '-';
        const checkOut = cells[7] ? cells[7].textContent.trim() : '-';
        const reason   = cells[8] ? cells[8].textContent.trim() : '-';
        
        rows.push({ empName, empId, dept, type, status, checkIn, checkOut, reason });
    });
    
    if (rows.length === 0) { alert('⚠️ لا يوجد بيانات للطباعة'); return; }
    
    const dateInput = document.querySelector('input[name="date"]');
    const projectSelect = document.getElementById('dailyProjectSelect');
    const deptSelect = document.getElementById('dailyDeptSelect');
    
    let reportDate = '-';
    if (dateInput && dateInput.value) {
        const d = new Date(dateInput.value);
        reportDate = d.toLocaleDateString('en-GB');
    }
    
    let projectName = '-';
    if (projectSelect && projectSelect.selectedIndex >= 0) {
        projectName = projectSelect.options[projectSelect.selectedIndex]?.text || '-';
    }
    
    let deptName = 'الكل';
    if (deptSelect && deptSelect.value && deptSelect.selectedIndex >= 0) {
        deptName = deptSelect.options[deptSelect.selectedIndex]?.text || 'الكل';
    }
    
    doProfessionalPrint({
        title: 'تقرير تنبيهات الحركة اليومية',
        subtitle: 'تسجيل حضور وانصراف الموظفين',
        rows: rows,
        columns: [
            { key: 'empName',  label: 'اسم الموظف',  width: '16%', align: 'right'  },
            { key: 'empId',    label: 'رقم الموظف',  width: '10%', align: 'center' },
            { key: 'dept',     label: 'القسم',        width: '12%', align: 'center' },
            { key: 'type',     label: 'نوع التنبيه',  width: '12%', align: 'center' },
            { key: 'status',   label: 'الحالة',       width: '12%', align: 'center' },
            { key: 'checkIn',  label: 'حضور',         width: '8%',  align: 'center' },
            { key: 'checkOut', label: 'انصراف',       width: '8%',  align: 'center' },
            { key: 'reason',   label: 'السبب',        width: '22%', align: 'right'  }
        ],
        dailyInfo: {
            project: projectName,
            department: deptName,
            date: reportDate
        },
        stats: {
            'إجمالي التنبيهات': rows.length,
            'عدد الموظفين': new Set(rows.map(r => r.empName)).size
        },
        type: 'daily'
    });
}

// ============================================================
// ✅ طباعة سجل الموظف
// ============================================================
function printEmployeeHistory() {
    const table = document.getElementById('employeeHistoryTable');
    if (!table) { alert('⚠️ الجدول غير موجود'); return; }
    
    const rows = [];
    
    table.querySelectorAll('tbody tr').forEach(function(row) {
        const cells = row.querySelectorAll('td');
        if (cells.length < 7) return;
        
        const date     = cells[1] ? cells[1].textContent.trim() : '-';
        const type     = cells[2] ? cells[2].textContent.trim() : '-';
        const status   = cells[3] ? cells[3].textContent.trim() : '-';
        const checkIn  = cells[4] ? cells[4].textContent.trim() : '-';
        const checkOut = cells[5] ? cells[5].textContent.trim() : '-';
        const reason   = cells[6] ? cells[6].textContent.trim() : '-';
        
        rows.push({ date, type, status, checkIn, checkOut, reason });
    });
    
    if (rows.length === 0) { alert('⚠️ لا يوجد بيانات للطباعة'); return; }
    
    const employeeName = "{{ $selectedEmployee->name ?? '' }}";
    const employeeInfo = "{{ $selectedEmployee->job_number ?? 'EMP-' . ($selectedEmployee->id ?? '') }}";
    const department   = "{{ $selectedEmployee->department->name ?? '' }}";
    const fromDate = "{{ $defaultFromDate }}";
    const toDate   = "{{ $defaultToDate }}";
    
    const presentCount = rows.filter(r => r.status.includes('حضور') && !r.status.includes('غياب') && !r.status.includes('متأخر')).length;
    const absentCount  = rows.filter(r => r.status.includes('غياب')).length;
    const leaveCount   = rows.filter(r => r.status.includes('إجازة') || r.status.includes('بدون مرتب')).length;
    
    doProfessionalPrint({
        title: 'سجل تنبيهات الموظف',
        subtitle: 'سجل كامل بكل الأيام المسجلة',
        rows: rows,
        columns: [
            { key: 'date',     label: '📅 التاريخ',  width: '12%', align: 'center' },
            { key: 'type',     label: 'نوع التنبيه', width: '12%', align: 'center' },
            { key: 'status',   label: 'الحالة',      width: '13%', align: 'center' },
            { key: 'checkIn',  label: 'حضور',        width: '10%', align: 'center' },
            { key: 'checkOut', label: 'انصراف',      width: '10%', align: 'center' },
            { key: 'reason',   label: 'السبب',       width: '43%', align: 'right'  }
        ],
        employeeInfo: {
            name: employeeName,
            code: employeeInfo,
            department: department,
            fromDate: fromDate,
            toDate: toDate
        },
        stats: {
            'إجمالي الأيام': rows.length,
            'حضور': presentCount,
            'غياب': absentCount,
            'إجازات': leaveCount
        },
        type: 'employee'
    });
}

// ============================================================
// ✅ دالة الطباعة الاحترافية الموحدة — النسخة المصحّحة
// ============================================================
function doProfessionalPrint(options) {
    const logoUrl = "{{ asset('/img/logoo.jpg') }}";
    const companyName = "{{ config('app.company_name') }}";
    const now = new Date();
    const printDate = now.toLocaleDateString('en-GB');
    const printTime = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
    const requestNumber = 'RPT-' + Date.now().toString().slice(-8);
    
    // ===== رؤوس الجدول =====
    let headers = '';
    options.columns.forEach(col => {
        headers += `<th style="width:${col.width}; text-align:${col.align || 'center'};">${col.label}</th>`;
    });
    
    // ===== صفوف الجدول =====
    // ✅ التصحيح: لا نضع display:inline-block أبداً على td
    //    بل نضع الشارة داخل <span> منفصل، والـ td يبقى table-cell طبيعي
    let rowsHtml = '';
    options.rows.forEach((row, index) => {
        rowsHtml += `<tr style="background:${index % 2 === 0 ? '#ffffff' : '#f9fbfd'};">`;
        rowsHtml += `<td style="text-align:center; font-weight:700; color:#0d2840;">${index + 1}</td>`;
        
        options.columns.forEach(col => {
            const value = row[col.key] || '-';
            const align = col.align || 'center';
            
            let tdStyle = `text-align:${align};`;
            let valueHtml = value;
            
            // ===== عمود الحالة =====
            if (col.key === 'status') {
                let badgeStyle = '';
                if (value.includes('غياب')) {
                    badgeStyle = 'background:#f8d7da; color:#721c24;';
                } else if (value.includes('إجازة') || value.includes('بدون مرتب')) {
                    badgeStyle = 'background:#fff3cd; color:#856404;';
                } else if (value.includes('مهمة')) {
                    badgeStyle = 'background:#cce5ff; color:#004085;';
                } else if (value.includes('متأخر') || value.includes('مبكر')) {
                    badgeStyle = 'background:#f8d7da; color:#721c24;';
                } else if (value.includes('حضور')) {
                    badgeStyle = 'background:#d4edda; color:#155724;';
                }
                
                if (badgeStyle) {
                    // ✅ الشارة في span منفصل — td يبقى table-cell
                    valueHtml = `<span style="${badgeStyle} font-weight:700; border-radius:12px; padding:4px 12px; display:inline-block; white-space:nowrap; font-size:11px;">${value}</span>`;
                }
            }
            
            // ===== عمود نوع التنبيه =====
            else if (col.key === 'type') {
                let badgeStyle = '';
                if (value.includes('حضور وانصراف')) {
                    badgeStyle = 'background:#e3f2fd; color:#0d47a1;';
                } else if (value.includes('انصراف')) {
                    badgeStyle = 'background:#fff8e1; color:#f57f17;';
                } else if (value.includes('حضور')) {
                    badgeStyle = 'background:#e8f5e9; color:#1b5e20;';
                }
                
                if (badgeStyle) {
                    valueHtml = `<span style="${badgeStyle} font-weight:700; border-radius:8px; padding:3px 10px; display:inline-block; white-space:nowrap; font-size:10px;">${value}</span>`;
                }
            }
            
            // ===== عمود السبب =====
            else if (col.key === 'reason') {
                tdStyle += ' font-size:11px; line-height:1.5; word-wrap:break-word;';
            }
            
            // ===== اسم الموظف / التاريخ =====
            else if (col.key === 'empName' || col.key === 'date') {
                tdStyle += ' font-weight:700; color:#0d2840; white-space:nowrap;';
            }
            
            rowsHtml += `<td style="${tdStyle}">${valueHtml}</td>`;
        });
        
        rowsHtml += '</tr>';
    });
    
    // ===== الإحصائيات =====
    let statsHtml = '';
    if (options.stats) {
        statsHtml = '<div class="stats-bar">';
        Object.entries(options.stats).forEach(([label, value]) => {
            statsHtml += `
                <div class="stat-card">
                    <div class="stat-label">${label}</div>
                    <div class="stat-value">${value}</div>
                </div>
            `;
        });
        statsHtml += '</div>';
    }
    
    // ===== بطاقة المعلومات =====
    let infoHtml = '';
    
    if (options.dailyInfo) {
        infoHtml = `
            <div class="daily-info-box">
                <div class="info-item">
                    <div class="info-label">🏢 المشروع</div>
                    <div class="info-value">${options.dailyInfo.project}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">🏛️ القسم</div>
                    <div class="info-value">${options.dailyInfo.department}</div>
                </div>
                <div class="info-item highlight">
                    <div class="info-label">📅 التاريخ</div>
                    <div class="info-value">${options.dailyInfo.date}</div>
                </div>
            </div>
        `;
    } else if (options.employeeInfo) {
        const isSameDate = options.employeeInfo.fromDate === options.employeeInfo.toDate;
        const periodDisplay = isSameDate 
            ? options.employeeInfo.fromDate 
            : `${options.employeeInfo.fromDate} ← ${options.employeeInfo.toDate}`;
        
        infoHtml = `
            <div class="daily-info-box employee-mode">
                <div class="info-item wide">
                    <div class="info-label">👤 الموظف</div>
                    <div class="info-value">${options.employeeInfo.name}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">📋 الرقم الوظيفي</div>
                    <div class="info-value">${options.employeeInfo.code || '-'}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">🏛️ القسم</div>
                    <div class="info-value">${options.employeeInfo.department || '-'}</div>
                </div>
                <div class="info-item highlight">
                    <div class="info-label">📅 الفترة</div>
                    <div class="info-value">${periodDisplay}</div>
                </div>
            </div>
        `;
    }
    
    const printWindow = window.open('', '_blank');
    if (!printWindow) {
        alert('⚠️ يرجى السماح بالنوافذ المنبثقة للطباعة');
        return;
    }
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>${options.title}</title>
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body { 
                    font-family: 'Segoe UI', Tahoma, sans-serif; 
                    direction: rtl; 
                    background: white; 
                    padding: 12px 18px; 
                    font-size: 12px;
                    color: #333;
                }
                
                /* ===== الرأس الرسمي ===== */
                .official-header {
                    text-align: center;
                    border: 3px double #0d2840;
                    padding: 14px 20px 12px;
                    margin-bottom: 12px;
                    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
                    position: relative;
                    border-radius: 4px;
                }
                .official-header::before {
                    content: "";
                    position: absolute;
                    top: 0; right: 0; left: 0;
                    height: 5px;
                    background: linear-gradient(90deg, #0d2840 0%, #c9a84c 50%, #0d2840 100%);
                    border-radius: 4px 4px 0 0;
                }
                .official-header .logo-img { 
                    width: 65px; 
                    display: block; 
                    margin: 0 auto 5px; 
                }
                .official-header .company-name { 
                    font-size: 20px; 
                    font-weight: 900; 
                    color: #0d2840; 
                    margin: 2px 0; 
                    letter-spacing: 1.2px;
                }
                .official-header .report-title { 
                    font-size: 15px; 
                    font-weight: 800; 
                    color: #8b0000; 
                    margin: 5px 0 3px;
                    padding: 3px 15px;
                    display: inline-block;
                    border-top: 1.5px solid #8b0000;
                    border-bottom: 1.5px solid #8b0000;
                }
                .official-header .report-sub { 
                    font-size: 10px; 
                    color: #666; 
                    margin: 3px 0; 
                }
                .official-header .request-number {
                    position: absolute;
                    top: 12px;
                    left: 15px;
                    font-size: 9px;
                    color: #0d2840;
                    font-weight: 700;
                    background: #fff;
                    padding: 3px 10px;
                    border: 1px solid #0d2840;
                    border-radius: 4px;
                    direction: ltr;
                }
                .official-header .print-date {
                    position: absolute;
                    bottom: 10px;
                    left: 15px;
                    font-size: 9px;
                    color: #666;
                    direction: ltr;
                }
                
                /* ===== صندوق المعلومات ===== */
                .daily-info-box {
                    background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%);
                    color: white;
                    border-radius: 8px;
                    padding: 12px 15px;
                    margin-bottom: 12px;
                    display: flex;
                    gap: 10px;
                    box-shadow: 0 3px 10px rgba(13,40,64,0.2);
                }
                .daily-info-box .info-item {
                    flex: 1;
                    text-align: center;
                    padding: 6px 8px;
                    background: rgba(255,255,255,0.1);
                    border-radius: 6px;
                    border: 1px solid rgba(255,255,255,0.15);
                }
                .daily-info-box .info-item.wide {
                    flex: 2;
                }
                .daily-info-box .info-item.highlight {
                    background: linear-gradient(135deg, #c9a84c 0%, #d4af37 100%);
                    color: #0d2840;
                    border-color: #c9a84c;
                }
                .daily-info-box .info-label {
                    font-size: 10px;
                    opacity: 0.9;
                    margin-bottom: 3px;
                    font-weight: 600;
                }
                .daily-info-box .info-value {
                    font-size: 13px;
                    font-weight: 800;
                    direction: ltr;
                }
                .daily-info-box .info-item.highlight .info-value {
                    color: #0d2840;
                }
                
                /* ===== الإحصائيات ===== */
                .stats-bar {
                    display: flex;
                    gap: 8px;
                    margin-bottom: 12px;
                }
                .stats-bar .stat-card {
                    flex: 1;
                    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                    border: 2px solid #0d2840;
                    border-radius: 6px;
                    padding: 8px;
                    text-align: center;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                }
                .stats-bar .stat-card .stat-label {
                    font-size: 10px;
                    color: #666;
                    display: block;
                    margin-bottom: 3px;
                    font-weight: 600;
                }
                .stats-bar .stat-card .stat-value {
                    font-size: 18px;
                    font-weight: 900;
                    color: #0d2840;
                    direction: ltr;
                }
                
                /* ===== الجدول الرئيسي ===== */
                .main-table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 11px;
                    margin-bottom: 15px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                    border: 1px solid #0d2840;
                    table-layout: fixed;
                }
                .main-table thead th {
                    background: #0d2840;
                    color: white;
                    padding: 10px 5px;
                    text-align: center;
                    font-weight: 700;
                    font-size: 11px;
                    border: 1px solid #1a5276;
                    letter-spacing: 0.3px;
                    white-space: nowrap;
                    vertical-align: middle;
                }
                .main-table tbody td {
                    padding: 8px 6px;
                    border: 1px solid #e2e8f0;
                    vertical-align: middle;
                    font-size: 11px;
                    overflow-wrap: break-word;
                    word-wrap: break-word;
                }
                .main-table tbody tr:hover {
                    background: #f7fafc !important;
                }
                
                /* ===== التوقيعات ===== */
                .signature-section {
                    margin-top: 22px;
                    padding: 14px 20px;
                    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
                    border: 2px solid #c9a84c;
                    border-radius: 8px;
                }
                .signature-section .signature-title {
                    text-align: center;
                    color: #8b0000;
                    font-size: 13px;
                    font-weight: 800;
                    margin-bottom: 14px;
                    padding-bottom: 8px;
                    border-bottom: 2px dashed #c9a84c;
                }
                .signature-section .signatures {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 18px;
                }
                .signature-section .sign-box {
                    text-align: center;
                    font-size: 10px;
                }
                .signature-section .sign-box .role {
                    font-weight: 800;
                    color: #0d2840;
                    margin-bottom: 5px;
                    font-size: 11px;
                    padding-bottom: 5px;
                    border-bottom: 1px solid #dee2e6;
                    min-height: 30px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .signature-section .sign-box .sign-line {
                    border-bottom: 2px solid #333;
                    height: 35px;
                    margin: 8px 0;
                }
                .signature-section .sign-box .name {
                    font-size: 9px;
                    color: #666;
                    margin-top: 3px;
                }
                
                /* ===== التذييل ===== */
                .footer {
                    text-align: center;
                    font-size: 9px;
                    color: #888;
                    border-top: 2px solid #0d2840;
                    padding-top: 10px;
                    margin-top: 15px;
                }
                .footer .print-info {
                    direction: ltr;
                    display: inline-block;
                    margin-top: 3px;
                }
                .footer .approval-stamp {
                    color: #c9a84c;
                    font-size: 11px;
                    font-weight: 800;
                    margin-bottom: 5px;
                    letter-spacing: 2px;
                }
                
                /* ===== إعدادات الطباعة ===== */
                @page { 
                    margin: 1cm; 
                    size: A4 landscape; 
                }
                @media print { 
                    body { -webkit-print-color-adjust: exact; print-color-adjust: exact; padding: 0; }
                    .main-table tbody tr { page-break-inside: avoid; }
                    .main-table thead { display: table-header-group; }
                }
            </style>
        </head>
        <body>
            <!-- الرأس الرسمي -->
            <div class="official-header">
                <div class="request-number">📄 ${requestNumber}</div>
                <div class="print-date">🕐 ${printDate} - ${printTime}</div>
                <img src="${logoUrl}" class="logo-img" onerror="this.style.display='none'">
                <div class="company-name">${companyName}</div>
                <div class="report-title">${options.title}</div>
                <div class="report-sub">${options.subtitle || ''}</div>
            </div>
            
            <!-- بطاقة المعلومات -->
            ${infoHtml}
            
            <!-- الإحصائيات -->
            ${statsHtml}
            
            <!-- الجدول -->
            <table class="main-table">
                <thead>
                    <tr>
                        <th style="width: 4%;">#</th>
                        ${headers}
                    </tr>
                </thead>
                <tbody>
                    ${rowsHtml}
                </tbody>
            </table>
            
            <!-- التوقيعات -->
            <div class="signature-section">
                <div class="signature-title">✍️ التوقيعات والاعتماد</div>
                <div class="signatures">
                    <div class="sign-box">
                        <div class="role">إعداد</div>
                        <div class="sign-line"></div>
                        <div class="name">الاسم: .................</div>
                        <div class="name">التاريخ: .................</div>
                    </div>
                    <div class="sign-box">
                        <div class="role">مراجعة</div>
                        <div class="sign-line"></div>
                        <div class="name">الاسم: .................</div>
                        <div class="name">التاريخ: .................</div>
                    </div>
                    <div class="sign-box">
                        <div class="role">مدير إدارة<br>الشؤون الإدارية</div>
                        <div class="sign-line"></div>
                        <div class="name">الاسم: .................</div>
                        <div class="name">التاريخ: .................</div>
                    </div>
                    <div class="sign-box">
                        <div class="role">المدير التنفيذي</div>
                        <div class="sign-line"></div>
                        <div class="name">الاسم: .................</div>
                        <div class="name">التاريخ: .................</div>
                    </div>
                </div>
            </div>
            
            <!-- التذييل -->
            <div class="footer">
                <div class="approval-stamp">✅ مستند معتمد</div>
                <div class="print-info">Generated on ${printDate} at ${printTime} - ${companyName}</div>
            </div>
            
            <script>
                window.onload = function() { 
                    window.print(); 
                    setTimeout(function() { window.close(); }, 800); 
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// ============================================================
// ✅ إعادة تحميل عند تغيير المشروع/القسم
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const historyProjectSelect = document.getElementById('historyProjectSelect');
    const historyDeptSelect = document.getElementById('historyDeptSelect');
    const dailyProjectSelect = document.getElementById('dailyProjectSelect');
    
    if (historyProjectSelect) {
        historyProjectSelect.addEventListener('change', function() {
            const projectId = this.value;
            if (!projectId) return;
            window.location.href = '{{ route("daily-movement-alerts.saved-alerts") }}?mode=employee_history&project_id=' + projectId;
        });
    }
    
    if (historyDeptSelect) {
        historyDeptSelect.addEventListener('change', function() {
            const deptId = this.value;
            const projectId = historyProjectSelect ? historyProjectSelect.value : '';
            if (!projectId) return;
            let url = '{{ route("daily-movement-alerts.saved-alerts") }}?mode=employee_history&project_id=' + projectId;
            if (deptId) url += '&department_id=' + deptId;
            window.location.href = url;
        });
    }
    
    if (dailyProjectSelect) {
        dailyProjectSelect.addEventListener('change', function() {
            const projectId = this.value;
            if (!projectId) return;
            const dateInput = document.querySelector('input[name="date"]');
            const date = dateInput ? dateInput.value : new Date().toISOString().split('T')[0];
            window.location.href = '{{ route("daily-movement-alerts.saved-alerts") }}?mode=daily&project_id=' + projectId + '&date=' + date;
        });
    }
});
</script>
@endsection