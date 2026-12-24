@extends('layouts.app')

@section('title', 'تقارير الخصومات والمكافآت المفصلة')

@section('content')
<div class="container-fluid" dir="rtl">
    <!-- Header with Filters (Screen Only) -->
    <div class="card shadow-lg mb-4 border-0 rounded-lg screen-only">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 text-primary">
                        <i class="fas fa-chart-pie ml-2"></i>
                        التقارير التفصيلية
                    </h4>
                    <p class="text-muted mb-0">تقرير تحليلي لجميع الخصومات والمكافآت حسب المشروع والنوع</p>
                </div>
                
                <div class="btn-group" role="group">
                    <button type="button" onclick="printCurrentReport()" class="btn btn-primary px-4">
                        <i class="fas fa-print ml-2"></i>
                        طباعة التقرير الحالي
                    </button>
                </div>
            </div>
            
            <!-- Filter Form -->
            <form method="GET" class="mt-4" id="filterForm">
                <input type="hidden" name="tab" id="activeTab" value="{{ $activeTab ?? 'penalties' }}">
                
                <div class="row">
                    <div class="col-md-3">
                        <label class="text-muted mb-1">من تاريخ</label>
                        <input type="date" name="start_date" class="form-control border-0 bg-light" 
                               value="{{ $startDate ?? '' }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="text-muted mb-1">إلى تاريخ</label>
                        <input type="date" name="end_date" class="form-control border-0 bg-light" 
                               value="{{ $endDate ?? '' }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="text-muted mb-1">المشروع</label>
                        <select name="project_id" id="projectSelect" class="form-control border-0 bg-light">
                            <option value="all" {{ ($selectedProjectId ?? 'all') == 'all' ? 'selected' : '' }}>كل المشاريع</option>
                            @foreach($projects ?? [] as $project)
                                <option value="{{ $project->id }}" {{ ($selectedProjectId ?? '') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="text-muted mb-1">القسم</label>
                        <select name="department_id" id="departmentSelect" class="form-control border-0 bg-light">
                            <option value="all" {{ ($selectedDepartmentId ?? 'all') == 'all' ? 'selected' : '' }}>كل الأقسام</option>
                            @foreach($departments ?? [] as $department)
                                <option value="{{ $department->id }}" {{ ($selectedDepartmentId ?? '') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary px-4 ml-2">
                            <i class="fas fa-search ml-2"></i>
                            عرض التقرير
                        </button>
                        <a href="{{ route('reports.detailed_penalties') }}" class="btn btn-secondary px-4">
                            <i class="fas fa-redo ml-2"></i>
                            إعادة تعيين
                        </a>
                    </div>
                </div>
                
                <!-- Additional filters row -->
                <div class="row mt-3" id="penaltyTypeRow">
                    <div class="col-md-3">
                        <label class="text-muted mb-1">نوع الخصم</label>
                        <select name="penalty_type" class="form-control border-0 bg-light">
                            <option value="all" {{ ($selectedPenaltyType ?? 'all') == 'all' ? 'selected' : '' }}>كل الأنواع</option>
                            <option value="absence" {{ ($selectedPenaltyType ?? '') == 'absence' ? 'selected' : '' }}>الغياب</option>
                            <option value="single_late" {{ ($selectedPenaltyType ?? '') == 'single_late' ? 'selected' : '' }}>تأخير فردي</option>
                            <option value="cumulative_late" {{ ($selectedPenaltyType ?? '') == 'cumulative_late' ? 'selected' : '' }}>تأخير تراكمي</option>
                            <option value="early_leave" {{ ($selectedPenaltyType ?? '') == 'early_leave' ? 'selected' : '' }}>انصراف مبكر</option>
                            <option value="sick_leave" {{ ($selectedPenaltyType ?? '') == 'sick_leave' ? 'selected' : '' }}>إجازة مرضية</option>
                            <option value="unpaid_leave" {{ ($selectedPenaltyType ?? '') == 'unpaid_leave' ? 'selected' : '' }}>إجازة بدون راتب</option>
                            <option value="other" {{ ($selectedPenaltyType ?? '') == 'other' ? 'selected' : '' }}>خصومات أخرى</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3" id="bonusTypeRow" style="display: none;">
                        <label class="text-muted mb-1">نوع المكافأة</label>
                        <select name="bonus_type" class="form-control border-0 bg-light">
                            <option value="all" {{ ($selectedBonusType ?? 'all') == 'all' ? 'selected' : '' }}>كل الأنواع</option>
                            <option value="overtime" {{ ($selectedBonusType ?? '') == 'overtime' ? 'selected' : '' }}>ساعات إضافية</option>
                            <option value="holiday" {{ ($selectedBonusType ?? '') == 'holiday' ? 'selected' : '' }}>إجازات وعطل رسمية</option>
                            <option value="manual" {{ ($selectedBonusType ?? '') == 'manual' ? 'selected' : '' }}>مكافآت يدوية</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="text-muted mb-1">العملة</label>
                        <select name="currency" class="form-control border-0 bg-light">
                            <option value="all" {{ ($selectedCurrency ?? 'all') == 'all' ? 'selected' : '' }}>كل العملات</option>
                            <option value="LYD" {{ ($selectedCurrency ?? '') == 'LYD' ? 'selected' : '' }}>دينار ليبي</option>
                            <option value="USD" {{ ($selectedCurrency ?? '') == 'USD' ? 'selected' : '' }}>دولار أمريكي</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="tabs-navigation mb-4 screen-only">
        <ul class="nav nav-tabs-custom">
            <li class="nav-item">
                <a class="nav-link {{ ($activeTab ?? 'penalties') == 'penalties' ? 'active' : '' }}" 
                   href="#" onclick="switchTab('penalties')">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    الخصومات
                    <span class="badge ml-2">{{ number_format(($grandTotalPenalties['total'] ?? 0), 2) }} د.ل</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ ($activeTab ?? 'penalties') == 'bonuses' ? 'active' : '' }}" 
                   href="#" onclick="switchTab('bonuses')">
                    <i class="fas fa-gift ml-2"></i>
                    المكافآت
                    <span class="badge ml-2">{{ number_format(($grandTotalBonuses['total'] ?? 0), 2) }} د.ل</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Penalties Tab Content -->
    <div id="penalties-tab" class="tab-content {{ ($activeTab ?? 'penalties') == 'penalties' ? 'active' : '' }}">
        <div class="screen-version">
            <!-- معلومات نطاق التاريخ -->
            <div class="alert alert-info mb-4 text-center">
                <i class="fas fa-calendar-alt ml-2"></i>
                الفترة من <strong>{{ \Carbon\Carbon::parse($startDate)->locale('ar')->translatedFormat('d F Y') }}</strong>
                إلى <strong>{{ \Carbon\Carbon::parse($endDate)->locale('ar')->translatedFormat('d F Y') }}</strong>
            </div>
            
            <!-- Grand Total Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-primary h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-coins fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">الإجمالي الكلي للخصومات</div>
                                <div class="stats-value">{{ number_format($grandTotalPenalties['total'] ?? 0, 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>نسبة 100% من إجمالي الخصومات</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-danger h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-calendar-times fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">خصومات الغياب</div>
                                <div class="stats-value">{{ number_format($grandTotalPenalties['absence'] ?? 0, 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>{{ ($grandTotalPenalties['total'] ?? 0) > 0 ? round((($grandTotalPenalties['absence'] ?? 0) / ($grandTotalPenalties['total'] ?? 1)) * 100, 1) : 0 }}% من الإجمالي</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-warning h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">خصومات التأخير</div>
                                <div class="stats-value">{{ number_format(($grandTotalPenalties['single_late'] ?? 0) + ($grandTotalPenalties['cumulative_late'] ?? 0), 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>فردي: {{ number_format($grandTotalPenalties['single_late'] ?? 0, 2) }} | تراكمي: {{ number_format($grandTotalPenalties['cumulative_late'] ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-info h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-door-open fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">انصراف مبكر</div>
                                <div class="stats-value">{{ number_format($grandTotalPenalties['early_leave'] ?? 0, 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>{{ ($grandTotalPenalties['total'] ?? 0) > 0 ? round((($grandTotalPenalties['early_leave'] ?? 0) / ($grandTotalPenalties['total'] ?? 1)) * 100, 1) : 0 }}% من الإجمالي</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects Cards -->
            @forelse($projectsDataPenalties ?? [] as $project)
            <div class="project-card">
                <div class="project-card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">
                                <i class="fas fa-building ml-2"></i>
                                {{ $project['name'] }}
                            </h4>
                            <div class="project-meta">
                                <span class="badge badge-light ml-3">
                                    <i class="fas fa-users ml-1"></i>
                                    {{ $project['employees_count'] ?? 0 }} موظف
                                </span>
                            </div>
                        </div>
                        <div class="project-total-badge penalties">
                            <div class="total-label">الإجمالي</div>
                            <div class="total-amount">{{ number_format($project['totals']['total'] ?? 0, 2) }} <small>د.ل</small></div>
                        </div>
                    </div>
                </div>
                
                <div class="project-card-body">
                    <!-- Deduction Types Grid -->
                    <div class="deduction-grid mb-4">
                        @php
                            $screenTypes = [
                                ['absence', 'الغياب', 'danger', $project['totals']['absence'] ?? 0],
                                ['single_late', 'تأخير فردي', 'warning', $project['totals']['single_late'] ?? 0],
                                ['cumulative_late', 'تأخير تراكمي', 'warning', $project['totals']['cumulative_late'] ?? 0],
                                ['early_leave', 'انصراف مبكر', 'info', $project['totals']['early_leave'] ?? 0],
                                ['sick_leave', 'إجازة مرضية', 'primary', $project['totals']['sick_leave'] ?? 0],
                                ['unpaid_leave', 'إجازة بدون راتب', 'secondary', $project['totals']['unpaid_leave'] ?? 0],
                                ['other', 'خصومات أخرى', 'dark', $project['totals']['other'] ?? 0]
                            ];
                        @endphp
                        
                        @foreach($screenTypes as $type)
                            @if($type[3] > 0)
                            <div class="deduction-item">
                                <div class="deduction-label text-{{ $type[2] }}">
                                    <i class="fas fa-circle ml-1" style="font-size: 8px;"></i>
                                    {{ $type[1] }}
                                </div>
                                <div class="deduction-amount font-weight-bold">
                                    {{ number_format($type[3], 2) }} د.ل
                                </div>
                                <div class="deduction-percentage">
                                    {{ ($project['totals']['total'] ?? 0) > 0 ? round(($type[3] / ($project['totals']['total'] ?? 1)) * 100, 1) : 0 }}%
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                    
                    <!-- Toggle Employees Button -->
                    <button class="btn btn-toggle-employees" type="button" 
                            onclick="toggleEmployees('penalties-employees-{{ $project['id'] }}', this)">
                        <i class="fas fa-chevron-down ml-2"></i>
                        عرض تفاصيل الموظفين
                    </button>
                    
                    <!-- Employees Details Table -->
                    <div id="penalties-employees-{{ $project['id'] }}" class="employees-table-wrapper" style="display: none;">
                        <div class="table-responsive">
                            <table class="table employees-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>الموظف</th>
                                        <th>الرقم الوظيفي</th>
                                        <th>القسم</th>
                                        <th>عدد الخصومات</th>
                                        <th>إجمالي الخصومات</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($project['employees'] ?? [] as $index => $employee)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="employee-name">{{ $employee['name'] ?? '' }}</div>
                                        </td>
                                        <td><span class="badge badge-light">{{ $employee['job_number'] ?? '' }}</span></td>
                                        <td>{{ $employee['department'] ?? '' }}</td>
                                        <td><span class="badge badge-info">{{ count($employee['penalties'] ?? []) }}</span></td>
                                        <td class="text-danger font-weight-bold">{{ number_format($employee['total'] ?? 0, 2) }} د.ل</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" type="button"
                                                    onclick="toggleDetails('penalties-details-{{ $project['id'] }}-{{ $employee['id'] ?? $index }}', this)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr id="penalties-details-{{ $project['id'] }}-{{ $employee['id'] ?? $index }}" class="details-row" style="display: none;">
                                        <td colspan="7">
                                            <div class="details-container">
                                                <h6 class="mb-3">تفاصيل الخصومات</h6>
                                                <table class="table table-sm details-table">
                                                    <thead>
                                                        <tr>
                                                            <th>التاريخ</th>
                                                            <th>نوع الخصم</th>
                                                            <th>المبلغ</th>
                                                            <th>ملاحظات</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($employee['penalties'] ?? [] as $penalty)
                                                         <tr>
                                                             <td>{{ \Carbon\Carbon::parse($penalty['date'] ?? now())->format('Y-m-d') }}</td>
                                                             <td>
                                                                @php
                                                                    $badgeClass = match($penalty['type'] ?? '') {
                                                                        'غياب' => 'danger',
                                                                        'تأخير فردي' => 'warning',
                                                                        'تأخيرات تراكمية' => 'warning',
                                                                        'انصراف مبكر' => 'info',
                                                                        'أجازة مرضية' => 'primary',
                                                                        'أجازة بدون مرتب' => 'secondary',
                                                                        default => 'secondary'
                                                                    };
                                                                @endphp
                                                                <span class="badge badge-{{ $badgeClass }}">
                                                                    {{ $penalty['type'] ?? '' }}
                                                                </span>
                                                             </td>
                                                             <td class="text-danger">{{ number_format($penalty['amount'] ?? 0, 2) }} د.ل</td>
                                                             <td><small>{{ $penalty['notes'] ?? '—' }}</small></td>
                                                         </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-chart-pie fa-4x"></i>
                </div>
                <h5>لا توجد خصومات في الفترة المحددة</h5>
                <p class="text-muted">لم يتم تسجيل أي خصومات خلال الفترة المحددة</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Bonuses Tab Content -->
    <div id="bonuses-tab" class="tab-content {{ ($activeTab ?? 'penalties') == 'bonuses' ? 'active' : '' }}">
        <div class="screen-version">
            <!-- معلومات نطاق التاريخ -->
            <div class="alert alert-info mb-4 text-center">
                <i class="fas fa-calendar-alt ml-2"></i>
                الفترة من <strong>{{ \Carbon\Carbon::parse($startDate)->locale('ar')->translatedFormat('d F Y') }}</strong>
                إلى <strong>{{ \Carbon\Carbon::parse($endDate)->locale('ar')->translatedFormat('d F Y') }}</strong>
            </div>
            
            <!-- Grand Total Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-primary h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-coins fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">الإجمالي الكلي للمكافآت</div>
                                <div class="stats-value">{{ number_format($grandTotalBonuses['total'] ?? 0, 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>نسبة 100% من إجمالي المكافآت</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-success h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">ساعات إضافية</div>
                                <div class="stats-value">{{ number_format($grandTotalBonuses['overtime'] ?? 0, 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>{{ ($grandTotalBonuses['total'] ?? 0) > 0 ? round((($grandTotalBonuses['overtime'] ?? 0) / ($grandTotalBonuses['total'] ?? 1)) * 100, 1) : 0 }}% من الإجمالي</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-info h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-calendar-week fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">إجازات وعطل رسمية</div>
                                <div class="stats-value">{{ number_format($grandTotalBonuses['holiday'] ?? 0, 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>{{ ($grandTotalBonuses['total'] ?? 0) > 0 ? round((($grandTotalBonuses['holiday'] ?? 0) / ($grandTotalBonuses['total'] ?? 1)) * 100, 1) : 0 }}% من الإجمالي</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-card bg-gradient-dark h-100">
                        <div class="stats-content">
                            <div class="stats-icon">
                                <i class="fas fa-hand-holding-heart fa-2x"></i>
                            </div>
                            <div class="stats-details">
                                <div class="stats-label">مكافآت يدوية</div>
                                <div class="stats-value">{{ number_format($grandTotalBonuses['manual'] ?? 0, 2) }}</div>
                                <div class="stats-currency">د.ل</div>
                            </div>
                        </div>
                        <div class="stats-footer">
                            <span>{{ ($grandTotalBonuses['total'] ?? 0) > 0 ? round((($grandTotalBonuses['manual'] ?? 0) / ($grandTotalBonuses['total'] ?? 1)) * 100, 1) : 0 }}% من الإجمالي</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects Cards -->
            @forelse($projectsDataBonuses ?? [] as $project)
            <div class="project-card">
                <div class="project-card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">
                                <i class="fas fa-building ml-2"></i>
                                {{ $project['name'] }}
                            </h4>
                            <div class="project-meta">
                                <span class="badge badge-light ml-3">
                                    <i class="fas fa-users ml-1"></i>
                                    {{ $project['employees_count'] ?? 0 }} موظف
                                </span>
                            </div>
                        </div>
                        <div class="project-total-badge bonuses">
                            <div class="total-label">الإجمالي</div>
                            <div class="total-amount">{{ number_format($project['totals']['total'] ?? 0, 2) }} <small>د.ل</small></div>
                        </div>
                    </div>
                </div>
                
                <div class="project-card-body">
                    <!-- Bonus Types Grid -->
                    <div class="deduction-grid mb-4">
                        @php
                            $bonusTypes = [
                                ['overtime', 'ساعات إضافية', 'success', $project['totals']['overtime'] ?? 0],
                                ['holiday', 'إجازات وعطل رسمية', 'info', $project['totals']['holiday'] ?? 0],
                                ['manual', 'مكافآت يدوية', 'dark', $project['totals']['manual'] ?? 0]
                            ];
                        @endphp
                        
                        @foreach($bonusTypes as $type)
                            @if($type[3] > 0)
                            <div class="deduction-item">
                                <div class="deduction-label text-{{ $type[2] }}">
                                    <i class="fas fa-circle ml-1" style="font-size: 8px;"></i>
                                    {{ $type[1] }}
                                </div>
                                <div class="deduction-amount font-weight-bold text-success">
                                    + {{ number_format($type[3], 2) }} د.ل
                                </div>
                                <div class="deduction-percentage">
                                    {{ ($project['totals']['total'] ?? 0) > 0 ? round(($type[3] / ($project['totals']['total'] ?? 1)) * 100, 1) : 0 }}%
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                    
                    <!-- Toggle Employees Button -->
                    <button class="btn btn-toggle-employees" type="button" 
                            onclick="toggleEmployees('bonuses-employees-{{ $project['id'] }}', this)">
                        <i class="fas fa-chevron-down ml-2"></i>
                        عرض تفاصيل الموظفين
                    </button>
                    
                    <!-- Employees Details Table -->
                    <div id="bonuses-employees-{{ $project['id'] }}" class="employees-table-wrapper" style="display: none;">
                        <div class="table-responsive">
                            <table class="table employees-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>الموظف</th>
                                        <th>الرقم الوظيفي</th>
                                        <th>القسم</th>
                                        <th>عدد المكافآت</th>
                                        <th>إجمالي المكافآت</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($project['employees'] ?? [] as $index => $employee)
                                     <tr>
                                         <td>{{ $index + 1 }}</td>
                                         <td>
                                            <div class="employee-name">{{ $employee['name'] ?? '' }}</div>
                                         </td>
                                         <td><span class="badge badge-light">{{ $employee['job_number'] ?? '' }}</span></td>
                                         <td>{{ $employee['department'] ?? '' }}</td>
                                         <td><span class="badge badge-success">{{ count($employee['bonuses'] ?? []) }}</span></td>
                                         <td class="text-success font-weight-bold">+ {{ number_format($employee['total'] ?? 0, 2) }} د.ل</td>
                                         <td>
                                            <button class="btn btn-sm btn-outline-success" type="button"
                                                    onclick="toggleDetails('bonuses-details-{{ $project['id'] }}-{{ $employee['id'] ?? $index }}', this)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                         </td>
                                     </tr>
                                    <tr id="bonuses-details-{{ $project['id'] }}-{{ $employee['id'] ?? $index }}" class="details-row" style="display: none;">
                                        <td colspan="7">
                                            <div class="details-container">
                                                <h6 class="mb-3">تفاصيل المكافآت</h6>
                                                <table class="table table-sm details-table">
                                                    <thead>
                                                        <tr>
                                                            <th>التاريخ</th>
                                                            <th>نوع المكافأة</th>
                                                            <th>المبلغ</th>
                                                            <th>ملاحظات</th>
                                                         </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($employee['bonuses'] ?? [] as $bonus)
                                                         <tr>
                                                             <td>{{ \Carbon\Carbon::parse($bonus['date'] ?? now())->format('Y-m-d') }}</td>
                                                             <td>
                                                                @php
                                                                    $badgeClass = match($bonus['type'] ?? '') {
                                                                        'ساعات إضافية' => 'success',
                                                                        'إجازات وعطل رسمية' => 'info',
                                                                        'مكافآت يدوية' => 'dark',
                                                                        default => 'secondary'
                                                                    };
                                                                @endphp
                                                                <span class="badge badge-{{ $badgeClass }}">
                                                                    {{ $bonus['type'] ?? '' }}
                                                                </span>
                                                             </td>
                                                             <td class="text-success font-weight-bold">+ {{ number_format($bonus['amount'] ?? 0, 2) }} د.ل</td>
                                                             <td><small>{{ $bonus['notes'] ?? '—' }}</small></td>
                                                         </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-gift fa-4x"></i>
                </div>
                <h5>لا توجد مكافآت في الفترة المحددة</h5>
                <p class="text-muted">لم يتم تسجيل أي مكافآت خلال الفترة المحددة</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Print Containers -->
<!-- Print Container for Penalties -->
<div id="print-penalties" style="display: none;">
    <div class="print-wrapper">
        <div class="print-company-header">
            <div class="print-logo">
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
            </div>
            <div class="print-title-section">
                <div class="print-title">{{ config('app.company_name', 'شركة') }}</div>
                <div class="print-subtitle">{{ config('app.company_name_en', 'Company') }}</div>
                <div class="print-report-title">تقرير الخصومات المفصل</div>
                <div class="print-date-info">
                    <span>تاريخ الطباعة: {{ now()->format('Y/m/d') }}</span> | 
                    <span>رقم التقرير: PEN-{{ date('Ymd') }}-{{ rand(100, 999) }}</span>
                </div>
            </div>
        </div>
        
        <div class="print-date-range">
            الفترة من {{ \Carbon\Carbon::parse($startDate)->locale('ar')->translatedFormat('d F Y') }}
            إلى {{ \Carbon\Carbon::parse($endDate)->locale('ar')->translatedFormat('d F Y') }}
        </div>

        @if(($selectedProjectId ?? 'all') !== 'all' || ($selectedDepartmentId ?? 'all') !== 'all' || ($selectedPenaltyType ?? 'all') !== 'all')
        <div class="print-filter-summary">
            <strong>فلاتر التقرير:</strong>
            <ul>
                @if(($selectedProjectId ?? 'all') !== 'all')
                    <li>المشروع: {{ ($projects ?? collect())->firstWhere('id', $selectedProjectId)->name ?? 'غير محدد' }}</li>
                @endif
                @if(($selectedDepartmentId ?? 'all') !== 'all')
                    <li>القسم: {{ ($departments ?? collect())->firstWhere('id', $selectedDepartmentId)->name ?? 'غير محدد' }}</li>
                @endif
                @if(($selectedPenaltyType ?? 'all') !== 'all')
                    <li>نوع الخصم: 
                        @switch($selectedPenaltyType)
                            @case('absence') الغياب @break
                            @case('single_late') تأخير فردي @break
                            @case('cumulative_late') تأخير تراكمي @break
                            @case('early_leave') انصراف مبكر @break
                            @case('sick_leave') إجازة مرضية @break
                            @case('unpaid_leave') إجازة بدون راتب @break
                            @case('other') خصومات أخرى @break
                        @endswitch
                    </li>
                @endif
            </ul>
        </div>
        @endif

        <div class="print-section-title">ملخص إجمالي الخصومات</div>
        <table class="print-table">
            <thead>
                <tr><th>البيان</th><th>المبلغ (د.ل)</th><th>النسبة</th></tr>
            </thead>
            <tbody>
                <tr><td>إجمالي الخصومات</td><td class="amount">{{ number_format($grandTotalPenalties['total'] ?? 0, 2) }}</td><td class="percentage">100%</td></tr>
                <tr style="background-color: #f8f9fa;"><td style="padding-right: 20px;">&nbsp;&nbsp;خصومات الغياب</td><td class="amount">{{ number_format($grandTotalPenalties['absence'] ?? 0, 2) }}</td><td class="percentage">{{ ($grandTotalPenalties['total'] ?? 0) > 0 ? round((($grandTotalPenalties['absence'] ?? 0) / ($grandTotalPenalties['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
                <tr style="background-color: #f8f9fa;"><td style="padding-right: 20px;">&nbsp;&nbsp;خصومات التأخير</td><td class="amount">{{ number_format(($grandTotalPenalties['single_late'] ?? 0) + ($grandTotalPenalties['cumulative_late'] ?? 0), 2) }}</td><td class="percentage">{{ ($grandTotalPenalties['total'] ?? 0) > 0 ? round(((($grandTotalPenalties['single_late'] ?? 0) + ($grandTotalPenalties['cumulative_late'] ?? 0)) / ($grandTotalPenalties['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
                <tr style="background-color: #f8f9fa;"><td style="padding-right: 20px;">&nbsp;&nbsp;خصومات الانصراف المبكر</td><td class="amount">{{ number_format($grandTotalPenalties['early_leave'] ?? 0, 2) }}</td><td class="percentage">{{ ($grandTotalPenalties['total'] ?? 0) > 0 ? round((($grandTotalPenalties['early_leave'] ?? 0) / ($grandTotalPenalties['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
            </tbody>
        </table>

        <div class="print-section-title">تفاصيل الخصومات حسب المشروع</div>
        @forelse($projectsDataPenalties ?? [] as $project)
        <div style="margin-bottom: 25px; page-break-inside: avoid;">
            <div class="print-project-header">
                <span class="print-project-name">{{ $project['name'] }}</span>
                <span class="print-project-total-penalties">{{ number_format($project['totals']['total'] ?? 0, 2) }} د.ل</span>
            </div>
            <table class="print-table">
                <thead><tr><th>نوع الخصم</th><th>المبلغ (د.ل)</th><th>النسبة</th></tr></thead>
                <tbody>
                    @foreach([['الغياب', $project['totals']['absence'] ?? 0], ['التأخير الفردي', $project['totals']['single_late'] ?? 0], ['التأخيرات التراكمية', $project['totals']['cumulative_late'] ?? 0], ['الانصراف المبكر', $project['totals']['early_leave'] ?? 0], ['الإجازة المرضية', $project['totals']['sick_leave'] ?? 0], ['الإجازة بدون راتب', $project['totals']['unpaid_leave'] ?? 0], ['خصومات أخرى', $project['totals']['other'] ?? 0]] as $type)
                        @if($type[1] > 0)
                        <tr><td style="padding-right: 15px;">{{ $type[0] }}</td><td class="amount">{{ number_format($type[1], 2) }}</td><td class="percentage">{{ ($project['totals']['total'] ?? 0) > 0 ? round(($type[1] / ($project['totals']['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        @empty
        <div style="text-align: center; padding: 30px;">لا توجد خصومات في هذه الفترة</div>
        @endforelse

        <div class="print-grand-total print-grand-total-penalties">
            <div>إجمالي الخصومات للفترة</div>
            <div style="font-size: 22px;">{{ number_format($grandTotalPenalties['total'] ?? 0, 2) }} د.ل</div>
            <div class="print-amount-words">فقط {{ number_format($grandTotalPenalties['total'] ?? 0, 2) }} دينار ليبي لا غير</div>
        </div>

        <div class="print-signatures">
            <div class="print-signature-item"><div class="print-signature-line"></div><div>مدير الشؤون الإدارية</div></div>
            <div class="print-signature-item"><div class="print-signature-line"></div><div>مدير الإدارة المالية</div></div>
            <div class="print-signature-item"><div class="print-signature-line"></div><div>المدير العام</div></div>
        </div>

        <div class="print-footer">
            <p>تم إنشاء هذا التقرير إلكترونياً بواسطة نظام إدارة الرواتب والموارد البشرية</p>
            <p>{{ now()->format('Y/m/d H:i:s') }} | جميع الحقوق محفوظة</p>
        </div>
    </div>
</div>

<!-- Print Container for Bonuses -->
<div id="print-bonuses" style="display: none;">
    <div class="print-wrapper">
        <div class="print-company-header">
            <div class="print-logo">
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
            </div>
            <div class="print-title-section">
                <div class="print-title">{{ config('app.company_name', 'شركة') }}</div>
                <div class="print-subtitle">{{ config('app.company_name_en', 'Company') }}</div>
                <div class="print-report-title">تقرير المكافآت المفصل</div>
                <div class="print-date-info">
                    <span>تاريخ الطباعة: {{ now()->format('Y/m/d') }}</span> | 
                    <span>رقم التقرير: BON-{{ date('Ymd') }}-{{ rand(100, 999) }}</span>
                </div>
            </div>
        </div>
        
        <div class="print-date-range">
            الفترة من {{ \Carbon\Carbon::parse($startDate)->locale('ar')->translatedFormat('d F Y') }}
            إلى {{ \Carbon\Carbon::parse($endDate)->locale('ar')->translatedFormat('d F Y') }}
        </div>

        @if(($selectedProjectId ?? 'all') !== 'all' || ($selectedDepartmentId ?? 'all') !== 'all' || ($selectedBonusType ?? 'all') !== 'all')
        <div class="print-filter-summary">
            <strong>فلاتر التقرير:</strong>
            <ul>
                @if(($selectedProjectId ?? 'all') !== 'all')
                    <li>المشروع: {{ ($projects ?? collect())->firstWhere('id', $selectedProjectId)->name ?? 'غير محدد' }}</li>
                @endif
                @if(($selectedDepartmentId ?? 'all') !== 'all')
                    <li>القسم: {{ ($departments ?? collect())->firstWhere('id', $selectedDepartmentId)->name ?? 'غير محدد' }}</li>
                @endif
                @if(($selectedBonusType ?? 'all') !== 'all')
                    <li>نوع المكافأة: 
                        @switch($selectedBonusType)
                            @case('overtime') ساعات إضافية @break
                            @case('holiday') إجازات وعطل رسمية @break
                            @case('manual') مكافآت يدوية @break
                        @endswitch
                    </li>
                @endif
            </ul>
        </div>
        @endif

        <div class="print-section-title">ملخص إجمالي المكافآت</div>
        <table class="print-table">
            <thead><tr><th>البيان</th><th>المبلغ (د.ل)</th><th>النسبة</th></tr></thead>
            <tbody>
                <tr><td style="font-weight: bold;">إجمالي المكافآت</td><td class="amount">{{ number_format($grandTotalBonuses['total'] ?? 0, 2) }}</td><td class="percentage">100%</td></tr>
                <tr style="background-color: #f8f9fa;"><td style="padding-right: 20px;">&nbsp;&nbsp;ساعات إضافية</td><td class="amount">{{ number_format($grandTotalBonuses['overtime'] ?? 0, 2) }}</td><td class="percentage">{{ ($grandTotalBonuses['total'] ?? 0) > 0 ? round((($grandTotalBonuses['overtime'] ?? 0) / ($grandTotalBonuses['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
                <tr style="background-color: #f8f9fa;"><td style="padding-right: 20px;">&nbsp;&nbsp;إجازات وعطل رسمية</td><td class="amount">{{ number_format($grandTotalBonuses['holiday'] ?? 0, 2) }}</td><td class="percentage">{{ ($grandTotalBonuses['total'] ?? 0) > 0 ? round((($grandTotalBonuses['holiday'] ?? 0) / ($grandTotalBonuses['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
                <tr style="background-color: #f8f9fa;"><td style="padding-right: 20px;">&nbsp;&nbsp;مكافآت يدوية</td><td class="amount">{{ number_format($grandTotalBonuses['manual'] ?? 0, 2) }}</td><td class="percentage">{{ ($grandTotalBonuses['total'] ?? 0) > 0 ? round((($grandTotalBonuses['manual'] ?? 0) / ($grandTotalBonuses['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
            </tbody>
        </table>

        <div class="print-section-title">تفاصيل المكافآت حسب المشروع</div>
        @forelse($projectsDataBonuses ?? [] as $project)
        <div style="margin-bottom: 25px; page-break-inside: avoid;">
            <div class="print-project-header">
                <span class="print-project-name">{{ $project['name'] }}</span>
                <span class="print-project-total-bonuses">{{ number_format($project['totals']['total'] ?? 0, 2) }} د.ل</span>
            </div>
            <table class="print-table">
                <thead><tr><th>نوع المكافأة</th><th>المبلغ (د.ل)</th><th>النسبة</th></tr></thead>
                <tbody>
                    @foreach([['ساعات إضافية', $project['totals']['overtime'] ?? 0], ['إجازات وعطل رسمية', $project['totals']['holiday'] ?? 0], ['مكافآت يدوية', $project['totals']['manual'] ?? 0]] as $type)
                        @if($type[1] > 0)
                        <tr><td style="padding-right: 15px;">{{ $type[0] }}</td><td class="amount">{{ number_format($type[1], 2) }}</td><td class="percentage">{{ ($project['totals']['total'] ?? 0) > 0 ? round(($type[1] / ($project['totals']['total'] ?? 1)) * 100, 1) : 0 }}%</td></tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        @empty
        <div style="text-align: center; padding: 30px;">لا توجد مكافآت في هذه الفترة</div>
        @endforelse

        <div class="print-grand-total print-grand-total-bonuses">
            <div>إجمالي المكافآت للفترة</div>
            <div style="font-size: 22px;">{{ number_format($grandTotalBonuses['total'] ?? 0, 2) }} د.ل</div>
            <div class="print-amount-words">فقط {{ number_format($grandTotalBonuses['total'] ?? 0, 2) }} دينار ليبي لا غير</div>
        </div>

        <div class="print-signatures">
            <div class="print-signature-item"><div class="print-signature-line"></div><div>مدير الشؤون الإدارية</div></div>
            <div class="print-signature-item"><div class="print-signature-line"></div><div>مدير الإدارة المالية</div></div>
            <div class="print-signature-item"><div class="print-signature-line"></div><div>المدير العام</div></div>
        </div>

        <div class="print-footer">
            <p>تم إنشاء هذا التقرير إلكترونياً بواسطة نظام إدارة الرواتب والموارد البشرية</p>
            <p>{{ now()->format('Y/m/d H:i:s') }} | جميع الحقوق محفوظة</p>
        </div>
    </div>
</div>

<style>
/* Screen Styles */
.screen-only { display: block; }

/* Custom Tabs */
.tabs-navigation {
    background: white;
    border-radius: 15px;
    padding: 0.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}
.nav-tabs-custom {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 0.5rem;
}
.nav-tabs-custom .nav-item { flex: 1; }
.nav-tabs-custom .nav-link {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    background: #f8f9fa;
    color: #6c757d;
    border: none;
    cursor: pointer;
}
.nav-tabs-custom .nav-link i { font-size: 1.1rem; }
.nav-tabs-custom .nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}
.nav-tabs-custom .nav-link.active .badge {
    background: rgba(255,255,255,0.2);
    color: white;
}
.nav-tabs-custom .nav-link .badge {
    background: #e9ecef;
    color: #495057;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
}
.tab-content { display: none; }
.tab-content.active {
    display: block;
    animation: fadeIn 0.3s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Stats Cards */
.stats-card {
    border-radius: 15px;
    padding: 1.5rem;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.stats-card:hover { transform: translateY(-5px); }
.stats-content {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}
.stats-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-left: 1rem;
}
.stats-details { flex: 1; }
.stats-label { font-size: 0.85rem; opacity: 0.9; margin-bottom: 0.25rem; }
.stats-value { font-size: 1.8rem; font-weight: bold; line-height: 1.2; }
.stats-currency { font-size: 0.75rem; opacity: 0.8; }
.stats-footer {
    border-top: 1px solid rgba(255,255,255,0.2);
    padding-top: 0.75rem;
    font-size: 0.85rem;
}
.bg-gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.bg-gradient-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
.bg-gradient-danger { background: linear-gradient(135deg, #f5515f 0%, #9f041b 100%); }
.bg-gradient-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.bg-gradient-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.bg-gradient-dark { background: linear-gradient(135deg, #434343 0%, #000000 100%); }

/* Project Cards */
.project-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.project-card-header {
    padding: 1.5rem;
    background: linear-gradient(to right, #f8f9fa, #ffffff);
    border-bottom: 2px solid #eef2f6;
}
.project-meta .badge {
    background: #eef2f6;
    color: #2c3e50;
    padding: 0.5rem 1rem;
    border-radius: 10px;
}
.project-total-badge {
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    text-align: center;
}
.project-total-badge.penalties { background: #dc3545; color: white; }
.project-total-badge.bonuses { background: #28a745; color: white; }
.total-label { font-size: 0.75rem; opacity: 0.9; }
.total-amount { font-size: 1.5rem; font-weight: bold; line-height: 1.2; }
.total-amount small { font-size: 0.85rem; opacity: 0.9; }

/* Deduction Grid */
.deduction-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    padding: 1.5rem;
    background: #fafbfc;
    border-radius: 15px;
}
.deduction-item {
    background: white;
    padding: 1rem;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
}
.deduction-label { font-size: 0.9rem; margin-bottom: 0.5rem; }
.deduction-amount { font-size: 1.25rem; color: #2c3e50; }
.deduction-percentage { font-size: 0.8rem; color: #7f8c8d; }

/* Toggle Button */
.btn-toggle-employees {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(to right, #f8f9fa, #ffffff);
    border: none;
    border-top: 1px solid #eef2f6;
    color: #4361ee;
    font-weight: 600;
    transition: all 0.3s;
    cursor: pointer;
}
.btn-toggle-employees:hover {
    background: linear-gradient(to right, #e9ecef, #f8f9fa);
}

/* Employees Table */
.employees-table-wrapper {
    padding: 1.5rem;
    background: #fafbfc;
}
.employees-table {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    width: 100%;
}
.employees-table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    border: none;
    padding: 1rem;
}
.employees-table tbody tr:hover { background: #f8f9fa; }
.employee-name { font-weight: 600; color: #2c3e50; }

/* Details Container */
.details-container {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    margin: 0.5rem;
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.02);
}
.details-table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    width: 100%;
}
.details-table thead th {
    background: #eef2f6;
    color: #2c3e50;
    font-weight: 600;
    border: none;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.05);
}
.empty-state-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

/* Print Styles */
@media print {
    .screen-only, .screen-version, .btn, .btn-toggle-employees, form, .stats-card, .tabs-navigation, .alert-info {
        display: none !important;
    }
    #print-penalties, #print-bonuses {
        display: block !important;
    }
}

/* Print Wrapper Styles */
.print-wrapper {
    font-family: 'Verdana', sans-serif;
    max-width: 210mm;
    margin: 0 auto;
    padding: 8mm;
    background: white;
}

.print-company-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
}

.print-logo {
    flex-shrink: 0;
}
.print-logo img {
    max-height: 60px !important;
    width: auto !important;
    height: auto !important;
}

.print-title-section {
    text-align: left;
}
.print-title {
    font-size: 20px;
    font-weight: bold;
    margin: 3px 0;
}
.print-subtitle {
    font-size: 14px;
    color: #333;
    margin: 3px 0;
}
.print-report-title {
    font-size: 16px;
    font-weight: bold;
    color: #2563eb;
    margin: 5px 0;
}
.print-date-info {
    font-size: 10px;
    color: #666;
    margin-top: 5px;
}
.print-date-range {
    margin: 10px 0;
    padding: 6px;
    background: #e8f4f8;
    text-align: center;
    font-size: 12px;
    font-weight: bold;
}
.print-section-title {
    font-size: 16px;
    font-weight: bold;
    margin: 15px 0 8px;
    padding-bottom: 3px;
    border-bottom: 2px solid #333;
}
.print-table {
    width: 100%;
    border-collapse: collapse;
    margin: 10px 0;
    font-size: 11px;
}
.print-table th {
    background: #2c3e50;
    color: white;
    padding: 6px;
    text-align: center;
}
.print-table td {
    border: 1px solid #999;
    padding: 5px;
}
.print-table .amount {
    text-align: left;
    font-weight: bold;
    direction: ltr;
}
.print-table .percentage {
    text-align: center;
}
.print-project-header {
    background: #34495e;
    color: white;
    padding: 6px 12px;
    margin-top: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.print-project-name {
    font-size: 14px;
    font-weight: bold;
}
.print-project-total-penalties {
    background: #e74c3c;
    padding: 3px 12px;
    border-radius: 3px;
    font-size: 12px;
}
.print-project-total-bonuses {
    background: #27ae60;
    padding: 3px 12px;
    border-radius: 3px;
    font-size: 12px;
}
.print-footer {
    margin-top: 20px;
    padding-top: 8px;
    border-top: 1px solid #999;
    text-align: center;
    font-size: 9px;
}
.print-signatures {
    display: flex;
    justify-content: space-between;
    margin: 25px 0 15px;
}
.print-signature-item {
    text-align: center;
    width: 30%;
}
.print-signature-line {
    border-top: 1px solid #000;
    margin: 20px 0 8px;
    width: 100%;
}
.print-grand-total {
    padding: 10px;
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    border: 2px solid #000;
    margin: 15px 0;
}
.print-grand-total-penalties {
    background: #f1c40f;
}
.print-grand-total-bonuses {
    background: #2ecc71;
}
.print-amount-words {
    font-size: 12px;
    font-weight: normal;
    margin-top: 4px;
}
.print-filter-summary {
    margin: 8px 0 15px;
    padding: 8px;
    background: #f8f9fa;
    border-right: 4px solid #4361ee;
    font-size: 11px;
}
.print-filter-summary ul {
    margin: 4px 0 0 15px;
}
</style>

<script>
let currentTab = '{{ $activeTab ?? "penalties" }}';

function switchTab(tab) {
    currentTab = tab;
    const activeTabInput = document.getElementById('activeTab');
    if (activeTabInput) activeTabInput.value = tab;
    
    // Show/hide type filter rows
    const penaltyTypeRow = document.getElementById('penaltyTypeRow');
    const bonusTypeRow = document.getElementById('bonusTypeRow');
    
    if (tab === 'penalties') {
        if (penaltyTypeRow) penaltyTypeRow.style.display = 'flex';
        if (bonusTypeRow) bonusTypeRow.style.display = 'none';
    } else {
        if (penaltyTypeRow) penaltyTypeRow.style.display = 'none';
        if (bonusTypeRow) bonusTypeRow.style.display = 'flex';
    }
    
    document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    
    if (tab === 'penalties') {
        const firstNavLink = document.querySelector('.nav-link:first-child');
        if (firstNavLink) firstNavLink.classList.add('active');
        const penaltiesTab = document.getElementById('penalties-tab');
        if (penaltiesTab) penaltiesTab.classList.add('active');
    } else {
        const lastNavLink = document.querySelector('.nav-link:last-child');
        if (lastNavLink) lastNavLink.classList.add('active');
        const bonusesTab = document.getElementById('bonuses-tab');
        if (bonusesTab) bonusesTab.classList.add('active');
    }
}

function toggleEmployees(elementId, btn) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    if (element.style.display === 'none' || element.style.display === '') {
        element.style.display = 'block';
        if (btn) btn.innerHTML = '<i class="fas fa-chevron-up ml-2"></i>إخفاء التفاصيل';
    } else {
        element.style.display = 'none';
        if (btn) btn.innerHTML = '<i class="fas fa-chevron-down ml-2"></i>عرض التفاصيل';
    }
}

function toggleDetails(elementId, btn) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    if (element.style.display === 'none' || element.style.display === '') {
        element.style.display = 'table-row';
        if (btn) btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
    } else {
        element.style.display = 'none';
        if (btn) btn.innerHTML = '<i class="fas fa-eye"></i>';
    }
}

function printCurrentReport() {
    if (currentTab === 'penalties') {
        printPenaltiesReport();
    } else {
        printBonusesReport();
    }
}

function printPenaltiesReport() {
    const printContent = document.getElementById('print-penalties');
    if (!printContent) return;
    printReportWindow(printContent.innerHTML, 'تقرير الخصومات');
}

function printBonusesReport() {
    const printContent = document.getElementById('print-bonuses');
    if (!printContent) return;
    printReportWindow(printContent.innerHTML, 'تقرير المكافآت');
}

function printReportWindow(content, title) {
    const printWindow = window.open('', '_blank', 'width=1200,height=800');
    if (!printWindow) {
        alert('يرجى السماح بالنوافذ المنبثقة لطباعة التقرير');
        return;
    }
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>${title} - ${new Date().toLocaleDateString('ar-EG')}</title>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Verdana', sans-serif;
                    max-width: 210mm;
                    margin: 0 auto;
                    padding: 8mm;
                    background: white;
                }
                .print-wrapper {
                    font-family: 'Verdana', sans-serif;
                    max-width: 210mm;
                    margin: 0 auto;
                    padding: 8mm;
                    background: white;
                }
                .print-company-header {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    margin-bottom: 15px;
                    border-bottom: 2px solid #000;
                    padding-bottom: 10px;
                }
                .print-logo {
                    flex-shrink: 0;
                }
                .print-logo img {
                    max-height: 60px !important;
                    width: auto !important;
                    height: auto !important;
                }
                .print-title-section {
                    text-align: left;
                }
                .print-title {
                    font-size: 20px;
                    font-weight: bold;
                    margin: 3px 0;
                }
                .print-subtitle {
                    font-size: 14px;
                    color: #333;
                    margin: 3px 0;
                }
                .print-report-title {
                    font-size: 16px;
                    font-weight: bold;
                    color: #2563eb;
                    margin: 5px 0;
                }
                .print-date-info {
                    font-size: 10px;
                    color: #666;
                    margin-top: 5px;
                }
                .print-date-range {
                    margin: 10px 0;
                    padding: 6px;
                    background: #e8f4f8;
                    text-align: center;
                    font-size: 12px;
                    font-weight: bold;
                }
                .print-section-title {
                    font-size: 16px;
                    font-weight: bold;
                    margin: 15px 0 8px;
                    padding-bottom: 3px;
                    border-bottom: 2px solid #333;
                }
                .print-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 10px 0;
                    font-size: 11px;
                }
                .print-table th {
                    background: #2c3e50;
                    color: white;
                    padding: 6px;
                    text-align: center;
                }
                .print-table td {
                    border: 1px solid #999;
                    padding: 5px;
                }
                .print-table .amount {
                    text-align: left;
                    font-weight: bold;
                    direction: ltr;
                }
                .print-table .percentage {
                    text-align: center;
                }
                .print-project-header {
                    background: #34495e;
                    color: white;
                    padding: 6px 12px;
                    margin-top: 12px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                .print-project-name {
                    font-size: 14px;
                    font-weight: bold;
                }
                .print-project-total-penalties {
                    background: #e74c3c;
                    padding: 3px 12px;
                    border-radius: 3px;
                    font-size: 12px;
                }
                .print-project-total-bonuses {
                    background: #27ae60;
                    padding: 3px 12px;
                    border-radius: 3px;
                    font-size: 12px;
                }
                .print-footer {
                    margin-top: 20px;
                    padding-top: 8px;
                    border-top: 1px solid #999;
                    text-align: center;
                    font-size: 9px;
                }
                .print-signatures {
                    display: flex;
                    justify-content: space-between;
                    margin: 25px 0 15px;
                }
                .print-signature-item {
                    text-align: center;
                    width: 30%;
                }
                .print-signature-line {
                    border-top: 1px solid #000;
                    margin: 20px 0 8px;
                    width: 100%;
                }
                .print-grand-total {
                    padding: 10px;
                    text-align: center;
                    font-size: 16px;
                    font-weight: bold;
                    border: 2px solid #000;
                    margin: 15px 0;
                }
                .print-grand-total-penalties {
                    background: #f1c40f;
                }
                .print-grand-total-bonuses {
                    background: #2ecc71;
                }
                .print-amount-words {
                    font-size: 12px;
                    font-weight: normal;
                    margin-top: 4px;
                }
                .print-filter-summary {
                    margin: 8px 0 15px;
                    padding: 8px;
                    background: #f8f9fa;
                    border-right: 4px solid #4361ee;
                    font-size: 11px;
                }
                .print-filter-summary ul {
                    margin: 4px 0 0 15px;
                }
                @media print {
                    body {
                        padding: 0;
                        margin: 0;
                    }
                    .print-wrapper {
                        padding: 5mm;
                    }
                }
            </style>
        </head>
        <body>
            ${content}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
        setTimeout(() => printWindow.close(), 1000);
    }, 500);
}

// Initialize filter rows based on current tab
document.addEventListener('DOMContentLoaded', function() {
    const penaltyTypeRow = document.getElementById('penaltyTypeRow');
    const bonusTypeRow = document.getElementById('bonusTypeRow');
    
    if (penaltyTypeRow && bonusTypeRow) {
        if (currentTab === 'penalties') {
            penaltyTypeRow.style.display = 'flex';
            bonusTypeRow.style.display = 'none';
        } else {
            penaltyTypeRow.style.display = 'none';
            bonusTypeRow.style.display = 'flex';
        }
    }
    
    const projectSelect = document.getElementById('projectSelect');
    if (projectSelect) {
        projectSelect.addEventListener('change', function() {
            const filterForm = document.getElementById('filterForm');
            if (filterForm) filterForm.submit();
        });
    }
});
</script>
@endsection