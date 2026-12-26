@extends('layouts.app')

@section('title', 'الصفحة الرئيسية')

@php
    $defaultAvatar = asset('img/default-avatar.png');
    $hour = (int) date('H');
    if ($hour < 12) {
        $greetIcon = 'fa-sun';
        $greetText = 'صباح الخير';
    } elseif ($hour < 17) {
        $greetIcon = 'fa-cloud-sun';
        $greetText = 'طاب يومك';
    } elseif ($hour < 20) {
        $greetIcon = 'fa-cloud-moon';
        $greetText = 'مساء الخير';
    } else {
        $greetIcon = 'fa-moon';
        $greetText = 'مساء الخير';
    }

    $alertRecordsStatistics = $alertStatistics ?? ['total' => ['total_records' => 0, 'current_month' => 0, 'last_month' => 0], 'by_project' => []];
    $checkInOnlyRecordsStatistics = $checkInOnlyStatistics ?? ['total' => ['total_records' => 0, 'current_month' => 0, 'last_month' => 0], 'by_project' => []];
    $checkOutOnlyRecordsStatistics = $checkOutOnlyStatistics ?? ['total' => ['total_records' => 0, 'current_month' => 0, 'last_month' => 0], 'by_project' => []];
    $totalAlertsCount = ($alertRecordsStatistics['total']['total_records'] ?? 0)
        + ($checkInOnlyRecordsStatistics['total']['total_records'] ?? 0)
        + ($checkOutOnlyRecordsStatistics['total']['total_records'] ?? 0);
@endphp

@section('content')
    <div class="container py-4" id="container">

        <div class="alert welcome-alert text-center fw-bold rounded-4 shadow-sm fade-in border-0 mb-4">
            <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                <span class="welcome-icon"><i class="fas {{ $greetIcon }}"></i></span>
                <div>
                    <div class="fs-5">{{ $greetText }}، <strong>{{ auth()->user()->name }}</strong></div>
                    <small class="opacity-75">أهلاً بك في لوحة التحكم · {{ now()->translatedFormat('l d F Y') }}</small>
                </div>
            </div>
        </div>

        @can('التنبيهات')
        <div class="row g-3 mb-4 fade-in">
            <div class="col-md-3">
                <div class="stat-card stat-card-primary p-3 rounded-4 shadow-sm h-100" onclick="document.getElementById('alerts-missing').scrollIntoView({behavior:'smooth'})">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">إجمالي التنبيهات</h6>
                            <h3 class="text-white mb-0 fw-bold">{{ $totalAlertsCount }}</h3>
                            <small class="text-white-50">جميع أنواع التنبيهات</small>
                        </div>
                        <div class="stat-icon"><i class="fas fa-bell fa-2x text-white"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-danger p-3 rounded-4 shadow-sm h-100" onclick="document.getElementById('alerts-missing').scrollIntoView({behavior:'smooth'})">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">بدون حضور و إنصراف</h6>
                            <h3 class="text-white mb-0 fw-bold">{{ $alertRecordsStatistics['total']['total_records'] ?? 0 }}</h3>
                            <small class="text-white-50">{{ $lastMonthName }}: {{ $alertRecordsStatistics['total']['last_month'] ?? 0 }} | {{ $currentMonthName }}: {{ $alertRecordsStatistics['total']['current_month'] ?? 0 }}</small>
                        </div>
                        <div class="stat-icon"><i class="fas fa-calendar-times fa-2x text-white"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-warning p-3 rounded-4 shadow-sm h-100" onclick="document.getElementById('alerts-checkin').scrollIntoView({behavior:'smooth'})">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">حضور بدون انصراف</h6>
                            <h3 class="text-white mb-0 fw-bold">{{ $checkInOnlyRecordsStatistics['total']['total_records'] ?? 0 }}</h3>
                            <small class="text-white-50">بحاجة لإضافة انصراف</small>
                        </div>
                        <div class="stat-icon"><i class="fas fa-clock fa-2x text-white"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-info p-3 rounded-4 shadow-sm h-100" onclick="document.getElementById('alerts-checkout').scrollIntoView({behavior:'smooth'})">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">انصراف بدون حضور</h6>
                            <h3 class="text-white mb-0 fw-bold">{{ $checkOutOnlyRecordsStatistics['total']['total_records'] ?? 0 }}</h3>
                            <small class="text-white-50">بحاجة لإضافة حضور</small>
                        </div>
                        <div class="stat-icon"><i class="fas fa-sign-out-alt fa-2x text-white"></i></div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        @can('طلبات التوظيف')
            @if(isset($pendingHiresCount) && $pendingHiresCount > 0)
                <div class="alert alert-dismissible text-white rounded-4 shadow-lg fade-in pending-hire-alert mb-4" role="alert">
                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <div class="d-flex align-items-center gap-3">
                            <div class="pulse-icon"><i class="fas fa-user-clock"></i></div>
                            <div>
                                <h5 class="mb-1 fw-bold"><i class="fas fa-clipboard-list me-1"></i> {{ $pendingHiresCount }} موظف في انتظار التعيين</h5>
                                <p class="mb-0 small opacity-90">تم استلام المستندات وهم في مرحلة التحويل إلى موظفين</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @foreach($pendingHiresByProject as $projectData)
                                <span class="badge bg-dark text-white px-3 py-2 rounded-pill">
                                    <i class="fas fa-building me-1"></i>{{ $projectData['project_name'] }}: <strong>{{ $projectData['count'] }}</strong>
                                </span>
                            @endforeach
                            <a href="{{ route('job-applications.index', ['status' => 'تم استلام المستندات']) }}" class="btn btn-light btn-sm rounded-pill px-4 fw-bold" style="color:#e67e22;">
                                <i class="fas fa-arrow-left me-1"></i> عرض التفاصيل
                            </a>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @else
                <div class="alert alert-dismissible text-center rounded-4 shadow-sm fade-in pending-ok-alert mb-4" role="alert">
                    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                        <div class="pulse-icon"><i class="fas fa-user-check"></i></div>
                        <div>
                            <h5 class="mb-0 fw-bold">لا يوجد موظفون في انتظار التعيين حالياً</h5>
                            <p class="mb-0 small opacity-90">جميع طلبات مرحلة «تم استلام المستندات» مكتملة</p>
                        </div>
                        <a href="{{ route('job-applications.index') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-bold" style="color:#047857;">
                            <i class="fas fa-list me-1"></i> عرض الكل
                        </a>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        @endcan

        <div class="text-center mb-4 fade-in company-logo">
            <div class="logo-wrapper">
                <img src="{{ asset('img/color_logoo.jpg') }}" class="img-fluid logo-img" alt="الشعار" width="90" height="90">
            </div>
            <h3 class="fw-bold text-dark mt-3 mb-0">{{ config('app.company_name') }}</h3>
        </div>

        @can('التنبيهات')
            <div class="card shadow-sm mb-4 fade-in border-0 filter-card">
                <div class="card-body py-3">
                    <div class="row align-items-center g-2">
                        <div class="col-md-2">
                            <h6 class="mb-0 text-dark fw-bold">
                                <i class="fas fa-filter me-2 text-primary"></i>فلتر الأقسام
                            </h6>
                        </div>
                        <div class="col-md-10">
                            <form method="GET" action="{{ route('dashboard') }}" id="filterForm" class="d-flex align-items-center flex-wrap gap-2">
                                <div class="btn-group flex-grow-1 filter-buttons" role="group">
                                    <input type="radio" class="btn-check" name="department_filter" id="filter_all" value="all" {{ ($selectedFilter ?? 'all') == 'all' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="btn btn-outline-primary filter-btn" for="filter_all"><i class="fas fa-layer-group me-1"></i> كل الأقسام</label>

                                    <input type="radio" class="btn-check" name="department_filter" id="filter_operational_only" value="operational_only" {{ ($selectedFilter ?? '') == 'operational_only' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="btn btn-outline-primary filter-btn" for="filter_operational_only"><i class="fas fa-hard-hat me-1"></i> التشغيلية فقط</label>

                                    <input type="radio" class="btn-check" name="department_filter" id="filter_all_except_operational" value="all_except_operational" {{ ($selectedFilter ?? '') == 'all_except_operational' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="btn btn-outline-primary filter-btn" for="filter_all_except_operational"><i class="fas fa-building me-1"></i> غير التشغيلية</label>
                                </div>
                                @if(($selectedFilter ?? 'all') != 'all')
                                    <a href="{{ route('dashboard') }}?department_filter=all" class="btn btn-outline-secondary reset-btn" title="إعادة تعيين الفلتر">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            @if(empty($latePenaltiesEnabled))
                <div class="alert alert-info alert-dismissible text-white text-center fw-bold rounded-4 shadow-sm fade-in blinking-alert mb-4" role="alert">
                    <i class="fas fa-info-circle me-2"></i> خصومات التأخير موقوفة حالياً.
                    @can('قواعد الجزاءات')
                        يمكنك تفعيلها من <a href="{{ route('settings.index') }}" class="alert-link text-white text-decoration-underline fw-bold">صفحة الإعدادات</a>.
                    @endcan
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                </div>
            @endif

            @php
                $alertPanels = [
                    [
                        'id' => 'alerts-missing',
                        'collapse' => 'collapseMainAlerts',
                        'theme' => 'primary',
                        'icon' => 'fa-calendar-check',
                        'title' => 'تنبيهات الحضور والانصراف',
                        'empty' => 'جميع سجلات الحضور والانصراف مكتملة لهذا الشهر حتى اليوم!',
                        'found' => 'سجل حضور/انصراف مفقود',
                        'alerts' => $alerts,
                        'stats' => $alertRecordsStatistics,
                        'search' => 'searchInputAlerts',
                        'accordion' => 'projectsAccordion',
                        'card' => 'alert-card',
                        'timeKey' => null,
                        'action' => ['route' => 'attendance.regular', 'label' => 'تسجيل جماعي', 'icon' => 'fa-users', 'can' => 'تسجيل الحضور الجماعي'],
                    ],
                    [
                        'id' => 'alerts-checkin',
                        'collapse' => 'collapseCheckInOnly',
                        'theme' => 'info',
                        'icon' => 'fa-clock',
                        'title' => 'تنبيهات الحضور بدون انصراف',
                        'empty' => 'لا يوجد موظفون سجلوا حضورًا بدون انصراف!',
                        'found' => 'سجل حضور بدون انصراف',
                        'alerts' => $checkInOnlyAlerts,
                        'stats' => $checkInOnlyRecordsStatistics,
                        'search' => 'searchInputCheckInOnly',
                        'accordion' => 'checkInOnlyProjectsAccordion',
                        'card' => 'check-in-only-card',
                        'timeKey' => 'check_in',
                        'action' => ['route' => 'attendance.check_in_only', 'label' => 'تسجيل انصراف بدون حضور', 'icon' => 'fa-sign-in-alt', 'can' => 'الحضور فقط'],
                    ],
                    [
                        'id' => 'alerts-checkout',
                        'collapse' => 'collapseCheckOutOnly',
                        'theme' => 'warning',
                        'icon' => 'fa-sign-out-alt',
                        'title' => 'تنبيهات الانصراف بدون حضور',
                        'empty' => 'لا يوجد موظفون سجلوا انصرافًا بدون حضور!',
                        'found' => 'سجل انصراف بدون حضور',
                        'alerts' => $checkOutOnlyAlerts,
                        'stats' => $checkOutOnlyRecordsStatistics,
                        'search' => 'searchInputCheckOutOnly',
                        'accordion' => 'checkOutOnlyProjectsAccordion',
                        'card' => 'check-out-only-card',
                        'timeKey' => 'check_out',
                        'action' => ['route' => 'attendance.check_out_only', 'label' => 'تسجيل حضور بدون انصراف', 'icon' => 'fa-sign-out-alt', 'can' => 'الانصراف فقط'],
                    ],
                ];
            @endphp

            @foreach ($alertPanels as $panel)
                <div class="card shadow-lg mb-4 border-0 alert-card-{{ $panel['theme'] }} fade-in" id="{{ $panel['id'] }}">
                    <div class="card-header bg-gradient-{{ $panel['theme'] }} text-white py-3 rounded-4 d-flex align-items-center gap-2" id="heading-{{ $panel['id'] }}">
                        <button class="accordion-button collapsed bg-transparent text-white d-flex justify-content-between align-items-center flex-grow-1"
                            type="button" data-bs-toggle="collapse" data-bs-target="#{{ $panel['collapse'] }}"
                            style="border-radius: 10px; font-weight: 600; font-size: 1.05rem;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="header-icon"><i class="fas {{ $panel['icon'] }}"></i></span>
                                <span>{{ $panel['title'] }}</span>
                            </div>
                            @if ($panel['alerts']->isNotEmpty())
                                <div class="d-flex flex-column text-end ms-3">
                                    <span class="badge bg-warning text-dark rounded-pill shadow-sm mb-1">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        عدد السجلات: {{ $panel['stats']['total']['total_records'] ?? 0 }}
                                    </span>
                                    <small class="text-white-50">
                                        {{ $lastMonthName }} : {{ $panel['stats']['total']['last_month'] ?? 0 }} سجل
                                        |
                                        {{ $currentMonthName }} : {{ $panel['stats']['total']['current_month'] ?? 0 }} سجل
                                    </small>
                                </div>
                            @endif
                        </button>
                        @can($panel['action']['can'])
                            <a href="{{ route($panel['action']['route']) }}"
                               class="btn btn-sm btn-light text-dark fw-bold"
                               style="white-space: nowrap;">
                                <i class="fas {{ $panel['action']['icon'] }} me-1"></i>{{ $panel['action']['label'] }}
                            </a>
                        @endcan
                    </div>
                    <div id="{{ $panel['collapse'] }}" class="collapse">
                        <div class="card-body p-4">
                            @if ($panel['alerts']->isEmpty())
                                <div class="alert alert-success text-center rounded-4 mb-3">
                                    <i class="fas fa-check-circle me-2 fa-lg"></i>{{ $panel['empty'] }}
                                </div>
                                @can($panel['action']['can'])
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route($panel['action']['route']) }}" class="btn btn-gradient btn-lg">
                                            <i class="fas {{ $panel['action']['icon'] }} me-2"></i>{{ $panel['action']['label'] }}
                                        </a>
                                    </div>
                                @endcan
                            @else
                                <div class="alert alert-warning text-center mb-4 rounded-4">
                                    <i class="fas fa-exclamation-triangle me-2 fa-lg"></i>
                                    تم العثور على {{ $panel['stats']['total']['total_records'] ?? 0 }} {{ $panel['found'] }}. يرجى مراجعة التفاصيل أدناه.
                                </div>
                                @can($panel['action']['can'])
                                    <div class="d-flex justify-content-center my-3">
                                        <a href="{{ route($panel['action']['route']) }}" class="btn btn-gradient btn-lg">
                                            <i class="fas {{ $panel['action']['icon'] }} me-2"></i>{{ $panel['action']['label'] }}
                                        </a>
                                    </div>
                                @endcan
                                <div class="mb-4 search-wrapper">
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                        <input type="text" id="{{ $panel['search'] }}" class="form-control border-start-0 ps-0" placeholder="ابحث عن موظف أو مشروع..." dir="rtl">
                                    </div>
                                </div>
                                <div class="accordion" id="{{ $panel['accordion'] }}">
                                    @foreach ($panel['alerts'] as $projectId => $projectAlerts)
                                        @php $projectStats = $panel['stats']['by_project'][$projectId] ?? []; @endphp
                                        <div class="accordion-item mb-3 border-0 shadow-sm rounded-3 overflow-hidden">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed bg-light project-btn" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#{{ $panel['id'] }}-p-{{ $projectId }}">
                                                    <div class="d-flex align-items-center justify-content-between w-100 flex-wrap gap-2">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="fas fa-building fa-fw text-{{ $panel['theme'] }}"></i>
                                                            <span class="fw-semibold">{{ $projectAlerts->first()->first()['project_name'] ?? 'مشروع غير معروف' }}</span>
                                                        </div>
                                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                                            <span class="badge bg-danger text-white px-3 py-2 rounded-pill"><i class="fas fa-chart-line me-1"></i>الإجمالي: {{ $projectStats['total_records'] ?? 0 }} سجل</span>
                                                            <span class="badge bg-primary text-white px-3 py-2 rounded-pill"><i class="fas fa-calendar-day me-1"></i>{{ $currentMonthName }}: {{ $projectStats['current_month'] ?? 0 }}</span>
                                                            <span class="badge bg-secondary text-white px-3 py-2 rounded-pill"><i class="fas fa-calendar-alt me-1"></i>{{ $lastMonthName }}: {{ $projectStats['last_month'] ?? 0 }}</span>
                                                            @if(($projectStats['inactive_employees'] ?? 0) > 0)
                                                                <span class="badge bg-dark text-white px-3 py-2 rounded-pill"><i class="fas fa-user-slash me-1"></i>غير نشط: {{ $projectStats['inactive_employees'] }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </button>
                                            </h2>
                                            <div id="{{ $panel['id'] }}-p-{{ $projectId }}" class="accordion-collapse collapse" data-bs-parent="#{{ $panel['accordion'] }}">
                                                <div class="accordion-body bg-light">
                                                    <div class="row">
                                                        @foreach ($projectAlerts as $employeeId => $employeeAlerts)
                                                            @php $first = $employeeAlerts->first(); @endphp
                                                            <div class="col-md-6 mb-3 {{ $panel['card'] }}">
                                                                <div class="accordion-item border-0 shadow-sm rounded-3 employee-card">
                                                                    <button class="accordion-button collapsed d-flex align-items-center justify-content-between employee-btn"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#{{ $panel['id'] }}-e-{{ $projectId }}-{{ $employeeId }}">
                                                                        <div class="employee-name-with-avatar">
                                                                            <div class="avatar-wrapper">
                                                                                <img src="{{ $first['employee_photo'] ? asset('public/storage/' . $first['employee_photo']) : $defaultAvatar }}"
                                                                                     class="employee-avatar" alt="" loading="lazy"
                                                                                     onerror="this.onerror=null;this.src='{{ $defaultAvatar }}'">
                                                                            </div>
                                                                            <div>
                                                                                <span class="fw-semibold">{{ $first['employee_name'] }}</span>
                                                                                @if(($first['employee_type'] ?? '') === 'vip')
                                                                                    <span class="badge bg-danger mx-1">VIP</span>
                                                                                @endif
                                                                                @if(empty($first['is_active']))
                                                                                    <span class="text-danger fw-bold mx-2"><i class="fas fa-user-slash me-1"></i>(غير نشط)</span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill">
                                                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $employeeAlerts->count() }} سجل
                                                                        </span>
                                                                    </button>
                                                                    <div id="{{ $panel['id'] }}-e-{{ $projectId }}-{{ $employeeId }}" class="collapse">
                                                                        <div class="accordion-body">
                                                                            @if(($first['employee_type'] ?? '') === 'vip' && is_numeric($first['project_id'] ?? null))
                                                                                <a class="btn btn-danger btn-sm w-100 rounded-pill mb-2" href="{{ route('vip_attendance.index', ['date' => \Carbon\Carbon::parse($first['date'])->toDateString(), 'project' => $first['project_id']]) }}">
                                                                                    <i class="fas fa-crown me-1"></i>فتح صفحة حضور VIP
                                                                                </a>
                                                                            @endif
                                                                            @if(empty($first['is_active']) && !empty($first['work_end_date']))
                                                                                <p class="text-warning mb-2"><i class="fas fa-calendar-times me-1"></i>تاريخ انتهاء الخدمة: {{ \Carbon\Carbon::parse($first['work_end_date'])->format('Y-m-d') }}</p>
                                                                            @endif
                                                                            <ul class="list-group list-group-flush mb-3">
                                                                                @foreach ($employeeAlerts as $alert)
                                                                                    <li class="list-group-item py-2 bg-transparent">
                                                                                        <i class="fas fa-calendar-day me-2 text-danger"></i>{{ $alert['formatted_date'] }}
                                                                                        @if(empty($panel['timeKey']) && !empty($alert['date']) && is_numeric($alert['project_id'] ?? null))
                                                                                            @if(($first['employee_type'] ?? '') === 'vip')
                                                                                                <a class="btn btn-sm btn-danger rounded-pill ms-2" href="{{ route('vip_attendance.index', ['date' => $alert['date'], 'project' => $alert['project_id']]) }}">تسجيل في VIP</a>
                                                                                            @else
                                                                                                <a class="btn btn-sm btn-success rounded-pill ms-2" href="{{ route('attendance.regular', ['date' => $alert['date'], 'project' => $alert['project_id']]) }}">تسجيل هذا اليوم</a>
                                                                                            @endif
                                                                                        @endif
                                                                                        @if(!empty($panel['timeKey']) && !empty($alert[$panel['timeKey']]))
                                                                                            <span class="badge bg-info text-white ms-2"><i class="fas fa-clock me-1"></i>{{ $alert[$panel['timeKey']] }}</span>
                                                                                        @endif
                                                                                    </li>
                                                                                @endforeach
                                                                            </ul>
                                                                            <a href="{{ route('attendances.index', ['employee_id' => $employeeId]) }}" class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                                                                                <i class="fas fa-clipboard-list me-2"></i>عرض سجلات الحضور
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            @if(isset($consecutiveAlertCount) && $consecutiveAlertCount > 0)
                <div class="alert alert-dismissible text-white text-center fw-bold rounded-4 shadow-lg fade-in consecutive-alert mb-4" role="alert">
                    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                        <div class="pulse-icon"><i class="fas fa-user-times"></i></div>
                        <div>
                            <h5 class="mb-1 fw-bold">غيابات متكررة أو متقطعة</h5>
                            <p class="mb-0">
                                {{ $consecutiveAlertCount }} موظف —
                                <a href="{{ route('attendance.consecutive-absences', ['month' => now()->format('Y-m')]) }}" class="text-white text-decoration-underline fw-bold">
                                    اضغط هنا لاتخاذ إجراء <i class="fas fa-arrow-left ms-1"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @can('إذن انصراف')
                @if(($pendingLeavePassesCount ?? 0) > 0)
                    <div class="alert alert-dismissible text-white text-center fw-bold rounded-4 shadow-lg fade-in leave-pass-alert mb-4" role="alert">
                        <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                            <div class="pulse-icon"><i class="fas fa-file-signature"></i></div>
                            <div>
                                <h5 class="mb-1 fw-bold">لديك أذونات انصراف معلّقة</h5>
                                <p class="mb-0">
                                    {{ $pendingLeavePassesCount }} إذن معلق —
                                    <a href="{{ route('leave_passes.report_page') }}" class="text-white text-decoration-underline fw-bold">
                                        اضغط هنا لمراجعتها <i class="fas fa-arrow-left ms-1"></i>
                                    </a>
                                </p>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endcan
        @else
            @cannot('طلبات التوظيف')
                <div class="alert alert-light text-center rounded-4 shadow-sm">
                    <i class="fas fa-house-user fa-2x text-primary mb-2 d-block"></i>
                    <h5 class="fw-bold">مرحباً بك في النظام</h5>
                    <p class="mb-0 text-muted">استخدم القائمة الجانبية للوصول إلى الصفحات المتاحة حسب صلاحياتك.</p>
                </div>
            @endcannot
        @endcan
    </div>

    <style>
        .stat-card { transition: transform .3s ease, box-shadow .3s ease; cursor: pointer; border: none; overflow: hidden; position: relative; }
        .stat-card:hover { transform: translateY(-6px); box-shadow: 0 12px 24px rgba(0,0,0,.18) !important; }
        .stat-card-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card-danger { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card-warning { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .stat-card-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-icon { width: 58px; height: 58px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.2); border-radius: 50%; animation: floatIcon 2.4s ease-in-out infinite; }
        .filter-card { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); }
        .filter-btn { transition: all .25s ease; }
        .btn-check:checked + .filter-btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-color: transparent; color: #fff; box-shadow: 0 4px 15px rgba(102,126,234,.4); }
        .reset-btn { transition: transform .4s ease; }
        .reset-btn:hover { transform: rotate(180deg); }
        .bg-gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .bg-gradient-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .bg-gradient-warning { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .header-icon { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; background: rgba(255,255,255,.2); }
        .avatar-wrapper { position: relative; }
        .employee-avatar { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,.15); transition: transform .25s ease; }
        .employee-avatar:hover { transform: scale(1.12); }
        .employee-name-with-avatar { display: flex; align-items: center; gap: 12px; flex: 1; }
        .employee-card { transition: transform .25s ease, box-shadow .25s ease; }
        .employee-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,.12) !important; }
        .employee-btn:not(.collapsed) { background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%); }
        .pulse-icon { font-size: 1.8rem; animation: pulse 1.5s ease-in-out infinite; }
        .welcome-icon { font-size: 2rem; animation: floatIcon 2.4s ease-in-out infinite; }
        .logo-wrapper { display: inline-block; }
        .logo-img { width: 90px; height: 90px; object-fit: cover; border-radius: 50%; box-shadow: 0 8px 24px rgba(102,126,234,.35); transition: transform .35s ease; }
        .logo-img:hover { transform: rotate(8deg) scale(1.06); }
        .search-wrapper .input-group-text { border-radius: 30px 0 0 30px; }
        .search-wrapper input { border-radius: 0 30px 30px 0; }
        .btn-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border: none; box-shadow: 0 4px 15px rgba(102,126,234,.4); transition: transform .2s ease; }
        .btn-gradient:hover { transform: scale(1.04); color: #fff; }
        .blinking-alert { background: linear-gradient(135deg, #36d1dc, #5b86e5); border: none; animation: softBlink 2s ease-in-out infinite; }
        .pending-hire-alert { background: linear-gradient(145deg, #f39c12, #e67e22); border: none; }
        .pending-ok-alert { background: linear-gradient(145deg, #059669, #047857); border: none; color: #fff; }
        .consecutive-alert { background: linear-gradient(145deg, #e74c3c, #c0392b); border: none; }
        .leave-pass-alert { background: linear-gradient(145deg, #f39c12, #e67e22); border: none; }
        .welcome-alert { background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); color: #fff; }
        .alert-card-primary, .alert-card-info, .alert-card-warning { border-radius: 16px; overflow: hidden; }
        .project-btn:hover { background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%) !important; }
        .fade-in { animation: fadeInUp .55s ease-out both; }
        .row.g-3 > .col-md-3:nth-child(1) .stat-card { animation: fadeInUp .5s .05s both; }
        .row.g-3 > .col-md-3:nth-child(2) .stat-card { animation: fadeInUp .5s .12s both; }
        .row.g-3 > .col-md-3:nth-child(3) .stat-card { animation: fadeInUp .5s .19s both; }
        .row.g-3 > .col-md-3:nth-child(4) .stat-card { animation: fadeInUp .5s .26s both; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.18); } }
        @keyframes floatIcon { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
        @keyframes softBlink { 0%, 100% { box-shadow: 0 0 6px rgba(255,255,255,.25); } 50% { box-shadow: 0 0 18px rgba(255,255,255,.7); } }
        @media (max-width: 768px) {
            .filter-buttons { flex-direction: column; }
            .filter-buttons .filter-btn { border-radius: 8px !important; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.jQuery === 'undefined') return;
            var $ = window.jQuery;
            $('#searchInputAlerts, #searchInputCheckInOnly, #searchInputCheckOutOnly').on('keyup', function () {
                var value = $(this).val().toLowerCase();
                var targetId = $(this).attr('id');
                var selector = '#projectsAccordion .alert-card';
                if (targetId === 'searchInputCheckInOnly') selector = '#checkInOnlyProjectsAccordion .check-in-only-card';
                else if (targetId === 'searchInputCheckOutOnly') selector = '#checkOutOnlyProjectsAccordion .check-out-only-card';
                $(selector).each(function () {
                    var projectName = $(this).closest('.accordion-item').find('.accordion-button').first().text().toLowerCase();
                    var employeeName = $(this).find('.employee-btn').text().toLowerCase();
                    $(this).toggle(projectName.indexOf(value) > -1 || employeeName.indexOf(value) > -1);
                });
            });
        });
    </script>
@endsection
