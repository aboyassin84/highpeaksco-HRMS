@extends('layouts.app')
@section('title', 'تقرير بالموظفين')
@section('content')

<!-- ====== Tom Select ====== -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 report-card">
        <!-- رأس الصفحة -->
        <div class="card-header bg-dark text-white py-3">
            <h4 class="mb-0 text-center">
                <i class="fas fa-chart-bar me-2"></i>تقرير بالموظفين
            </h4>
        </div>

        <div class="card-body p-4">
            
            <!-- ============ فلتر المشاريع ============ -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="filter-card">
                        <div class="filter-card-header bg-primary">
                            <i class="fas fa-project-diagram me-2"></i>اختر المشاريع
                        </div>
                        <div class="filter-card-body">
                            <form method="GET" action="{{ route('employees.project-report') }}" id="projectForm">
                                <select name="project_ids[]" id="projectSelect" class="form-select mb-3" multiple>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" 
                                            {{ in_array($project->id, $selectedProjectIds) ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="d-flex gap-2 flex-wrap">
                                    <button type="button" id="selectAllProjects" class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="fas fa-check-square me-1"></i> اختر الكل
                                    </button>
                                    <button type="button" id="deselectAllProjects" class="btn btn-outline-secondary btn-sm flex-fill">
                                        <i class="fas fa-times-circle me-1"></i> إلغاء الكل
                                    </button>
                                    <button type="submit" class="btn btn-success btn-sm flex-fill">
                                        <i class="fas fa-filter me-1"></i> تطبيق الفلتر
                                    </button>
                                </div>

                                <div class="mt-2 text-muted small">
                                    <i class="fas fa-info-circle"></i> يمكنك اختيار أكثر من مشروع
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ فلتر الجنسيات والأقسام ============ -->
            <div class="row mb-4">
                <!-- الجنسيات -->
                <div class="col-md-6 mb-3">
                    <div class="filter-card h-100">
                        <div class="filter-card-header bg-info">
                            <i class="fas fa-globe-asia me-2"></i>فلتر الجنسيات
                        </div>
                        <div class="filter-card-body">
                            <form method="GET" action="{{ route('employees.project-report') }}" id="nationalityFilterForm">
                                @foreach($selectedProjectIds as $projectId)
                                    <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
                                @endforeach
                                @foreach($selectedDepartmentIds as $deptId)
                                    <input type="hidden" name="department_ids[]" value="{{ $deptId }}">
                                @endforeach
                                <input type="hidden" name="currency_filter" value="{{ $currencyFilter }}">
                                <input type="hidden" name="salary_sort" value="{{ $salarySort }}">
                                <input type="hidden" name="search" value="{{ $searchTerm }}">
                                <input type="hidden" name="hire_date_from" value="{{ $hireDateFrom }}">
                                <input type="hidden" name="hire_date_to" value="{{ $hireDateTo }}">

                                <select name="nationalities[]" id="nationalitySelect" class="form-select mb-3" multiple>
                                    @foreach($nationalitiesWithCounts as $nationality => $count)
                                        <option value="{{ $nationality }}" 
                                            {{ in_array($nationality, (array)($selectedNationalities ?? [])) ? 'selected' : '' }}>
                                            {{ $nationality }} ({{ $count }} موظف)
                                        </option>
                                    @endforeach
                                </select>

                                <div class="d-flex gap-2 flex-wrap">
                                    <button type="submit" class="btn btn-info btn-sm flex-fill text-white">
                                        <i class="fas fa-filter me-1"></i> تطبيق
                                    </button>
                                    <button type="button" id="selectAllNationalities" class="btn btn-outline-info btn-sm flex-fill">
                                        <i class="fas fa-check-square me-1"></i> الكل
                                    </button>
                                    <button type="button" id="deselectAllNationalities" class="btn btn-outline-secondary btn-sm flex-fill">
                                        <i class="fas fa-times-circle me-1"></i> إلغاء
                                    </button>
                                    @if(!empty($selectedNationalities))
                                        <a href="{{ route('employees.project-report', array_merge(
                                            request()->except(['nationalities']), 
                                            ['project_ids' => $selectedProjectIds, 'department_ids' => $selectedDepartmentIds]
                                        )) }}" class="btn btn-outline-danger btn-sm flex-fill">
                                            <i class="fas fa-eraser me-1"></i> مسح
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- الأقسام -->
                <div class="col-md-6 mb-3">
                    <div class="filter-card h-100">
                        <div class="filter-card-header bg-secondary">
                            <i class="fas fa-building me-2"></i>فلتر الأقسام
                        </div>
                        <div class="filter-card-body">
                            <form method="GET" action="{{ route('employees.project-report') }}" id="departmentFilterForm">
                                @foreach($selectedProjectIds as $projectId)
                                    <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
                                @endforeach
                                @foreach($selectedNationalities as $nationality)
                                    <input type="hidden" name="nationalities[]" value="{{ $nationality }}">
                                @endforeach
                                <input type="hidden" name="search" value="{{ $searchTerm }}">
                                <input type="hidden" name="currency_filter" value="{{ $currencyFilter }}">
                                <input type="hidden" name="salary_sort" value="{{ $salarySort }}">
                                <input type="hidden" name="hire_date_from" value="{{ $hireDateFrom }}">
                                <input type="hidden" name="hire_date_to" value="{{ $hireDateTo }}">
                                
                                <select name="department_ids[]" id="departmentSelect" class="form-select mb-3" multiple>
                                    <option value="all" {{ in_array('all', $selectedDepartmentIds ?? []) ? 'selected' : '' }}>
                                        📋 جميع الأقسام ({{ $projectDepartments->sum('employees_count') ?? 0 }} موظف)
                                    </option>
                                    <option value="operational" {{ in_array('operational', $selectedDepartmentIds ?? []) ? 'selected' : '' }}>
                                        ⚙️ القوى التشغيلية فقط
                                        @php
                                            $operationalCount = $projectDepartments->filter(function($dept) {
                                                return str_contains($dept->name, 'قوى تشغيلية') || 
                                                       str_contains($dept->name, 'تشغيل') || 
                                                       str_contains($dept->name, 'عمليات');
                                            })->sum('employees_count');
                                        @endphp
                                        ({{ $operationalCount }} موظف)
                                    </option>
                                    <option value="non_operational" {{ in_array('non_operational', $selectedDepartmentIds ?? []) ? 'selected' : '' }}>
                                        🏢 غير التشغيلية
                                        @php
                                            $nonOperationalCount = $projectDepartments->filter(function($dept) {
                                                return !str_contains($dept->name, 'قوى تشغيلية') && 
                                                       !str_contains($dept->name, 'تشغيل') && 
                                                       !str_contains($dept->name, 'عمليات');
                                            })->sum('employees_count');
                                        @endphp
                                        ({{ $nonOperationalCount }} موظف)
                                    </option>
                                    <option disabled>──────────</option>
                                    @foreach($projectDepartments as $department)
                                        <option value="{{ $department->id }}" 
                                            {{ in_array($department->id, $selectedDepartmentIds ?? []) ? 'selected' : '' }}>
                                            {{ $department->name }} ({{ $department->employees_count ?? 0 }} موظف)
                                        </option>
                                    @endforeach
                                </select>

                                <div class="d-flex gap-2 flex-wrap">
                                    <button type="submit" class="btn btn-secondary btn-sm flex-fill">
                                        <i class="fas fa-filter me-1"></i> تطبيق
                                    </button>
                                    <button type="button" id="selectAllDepartments" class="btn btn-outline-secondary btn-sm flex-fill">
                                        <i class="fas fa-check-square me-1"></i> الكل
                                    </button>
                                    <button type="button" id="deselectAllDepartments" class="btn btn-outline-secondary btn-sm flex-fill">
                                        <i class="fas fa-times-circle me-1"></i> إلغاء
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ البحث + تاريخ التعيين + العملة + الترتيب ============ -->
            <div class="row mb-4">
                
                <!-- البحث -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <form method="GET" action="{{ route('employees.project-report') }}" class="h-100">
                        @foreach($selectedProjectIds as $projectId)
                            <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
                        @endforeach
                        @foreach($selectedDepartmentIds as $deptId)
                            <input type="hidden" name="department_ids[]" value="{{ $deptId }}">
                        @endforeach
                        @foreach($selectedNationalities as $nationality)
                            <input type="hidden" name="nationalities[]" value="{{ $nationality }}">
                        @endforeach
                        <input type="hidden" name="currency_filter" value="{{ $currencyFilter }}">
                        <input type="hidden" name="salary_sort" value="{{ $salarySort }}">
                        <input type="hidden" name="hire_date_from" value="{{ $hireDateFrom }}">
                        <input type="hidden" name="hire_date_to" value="{{ $hireDateTo }}">
                        
                        <div class="filter-card h-100">
                            <div class="filter-card-header bg-primary">
                                <i class="fas fa-search me-2"></i>البحث
                            </div>
                            <div class="filter-card-body">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="ابحث بالاسم أو الوظيفة..." value="{{ $searchTerm }}">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                                @if($searchTerm)
                                    <a href="{{ route('employees.project-report', array_merge(request()->except('search'), ['project_ids' => $selectedProjectIds, 'department_ids' => $selectedDepartmentIds])) }}" 
                                       class="btn btn-outline-danger btn-sm w-100 mt-2">
                                        <i class="fas fa-times me-1"></i>إلغاء البحث
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <!-- تاريخ التعيين -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <form method="GET" action="{{ route('employees.project-report') }}" class="h-100">
                        @foreach($selectedProjectIds as $projectId)
                            <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
                        @endforeach
                        @foreach($selectedDepartmentIds as $deptId)
                            <input type="hidden" name="department_ids[]" value="{{ $deptId }}">
                        @endforeach
                        @foreach($selectedNationalities as $nationality)
                            <input type="hidden" name="nationalities[]" value="{{ $nationality }}">
                        @endforeach
                        <input type="hidden" name="currency_filter" value="{{ $currencyFilter }}">
                        <input type="hidden" name="salary_sort" value="{{ $salarySort }}">
                        <input type="hidden" name="search" value="{{ $searchTerm }}">
                        
                        <div class="filter-card h-100">
                            <div class="filter-card-header bg-dark">
                                <i class="fas fa-calendar-alt me-2"></i>تاريخ التعيين
                            </div>
                            <div class="filter-card-body">
                                <div class="mb-2">
                                    <label class="form-label small mb-1 text-muted">من تاريخ:</label>
                                    <input type="date" name="hire_date_from" class="form-control form-control-sm" 
                                           value="{{ $hireDateFrom }}">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1 text-muted">إلى تاريخ:</label>
                                    <input type="date" name="hire_date_to" class="form-control form-control-sm" 
                                           value="{{ $hireDateTo }}">
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-dark btn-sm flex-fill">
                                        <i class="fas fa-filter me-1"></i> تطبيق
                                    </button>
                                    @if($hireDateFrom || $hireDateTo)
                                        <a href="{{ route('employees.project-report', array_merge(request()->except(['hire_date_from', 'hire_date_to']), ['project_ids' => $selectedProjectIds, 'department_ids' => $selectedDepartmentIds])) }}" 
                                           class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                
                @can('عرض المرتبات')
                <!-- فلتر العملة -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <form method="GET" action="{{ route('employees.project-report') }}" class="h-100">
                        @foreach($selectedProjectIds as $projectId)
                            <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
                        @endforeach
                        @foreach($selectedDepartmentIds as $deptId)
                            <input type="hidden" name="department_ids[]" value="{{ $deptId }}">
                        @endforeach
                        @foreach($selectedNationalities as $nationality)
                            <input type="hidden" name="nationalities[]" value="{{ $nationality }}">
                        @endforeach
                        <input type="hidden" name="search" value="{{ $searchTerm }}">
                        <input type="hidden" name="hire_date_from" value="{{ $hireDateFrom }}">
                        <input type="hidden" name="hire_date_to" value="{{ $hireDateTo }}">
                        
                        <div class="filter-card h-100">
                            <div class="filter-card-header bg-success">
                                <i class="fas fa-coins me-2"></i>فلتر العملة
                            </div>
                            <div class="filter-card-body">
                                <select name="currency_filter" class="form-select" onchange="this.form.submit()">
                                    <option value="all" {{ $currencyFilter == 'all' ? 'selected' : '' }}>جميع العملات</option>
                                    <option value="LYD" {{ $currencyFilter == 'LYD' ? 'selected' : '' }}>الدينار الليبي (LYD)</option>
                                    <option value="USD" {{ $currencyFilter == 'USD' ? 'selected' : '' }}>الدولار الأمريكي (USD)</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- ترتيب الرواتب -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <form method="GET" action="{{ route('employees.project-report') }}" class="h-100">
                        @foreach($selectedProjectIds as $projectId)
                            <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
                        @endforeach
                        @foreach($selectedDepartmentIds as $deptId)
                            <input type="hidden" name="department_ids[]" value="{{ $deptId }}">
                        @endforeach
                        @foreach($selectedNationalities as $nationality)
                            <input type="hidden" name="nationalities[]" value="{{ $nationality }}">
                        @endforeach
                        <input type="hidden" name="currency_filter" value="{{ $currencyFilter }}">
                        <input type="hidden" name="search" value="{{ $searchTerm }}">
                        <input type="hidden" name="hire_date_from" value="{{ $hireDateFrom }}">
                        <input type="hidden" name="hire_date_to" value="{{ $hireDateTo }}">
                        
                        <div class="filter-card h-100">
                            <div class="filter-card-header bg-warning text-dark">
                                <i class="fas fa-sort-amount-down me-2"></i>ترتيب الرواتب
                            </div>
                            <div class="filter-card-body">
                                <select name="salary_sort" class="form-select" onchange="this.form.submit()">
                                    <option value="desc" {{ $salarySort == 'desc' ? 'selected' : '' }}>من الأعلى للأقل</option>
                                    <option value="asc" {{ $salarySort == 'asc' ? 'selected' : '' }}>من الأقل للأعلى</option>
                                    <option value="by_department" {{ $salarySort == 'by_department' ? 'selected' : '' }}>📂 حسب القسم (الأعلى للأقل)</option>
                                    <option value="by_department_asc" {{ $salarySort == 'by_department_asc' ? 'selected' : '' }}>📂 حسب القسم (الأقل للأعلى)</option>
                                    <option value="none" {{ $salarySort == 'none' ? 'selected' : '' }}>بدون ترتيب</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                @else
                <div class="col-lg-6 col-md-12 mb-3">
                    <div class="filter-card h-100">
                        <div class="filter-card-body text-center py-4">
                            <i class="fas fa-lock fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">غير مصرح لك بعرض بيانات الرواتب</p>
                        </div>
                    </div>
                </div>
                @endcan
            </div>


            @if($selectedProjects->isNotEmpty())
            
            <!-- ============ الإحصائيات ============ -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="stats-card">
                        <div class="row align-items-center text-center g-0">
                            <!-- إجمالي الموظفين -->
                            <div class="col-md-4 stats-col-left">
                                <div class="p-3">
                                    <h2 class="stats-number text-primary mb-2">{{ $stats['total_employees'] }}</h2>
                                    <h6 class="stats-label text-muted mb-3">إجمالي الموظفين</h6>
                                    <div class="stats-breakdown">
                                        <div class="breakdown-row">
                                            <span class="text-muted">العاديين:</span>
                                            <strong class="text-success">{{ $stats['normal_employees'] }}</strong>
                                        </div>
                                        <div class="breakdown-row">
                                            <span class="text-muted">VIP:</span>
                                            <strong class="text-warning">{{ $stats['vip_employees'] }}</strong>
                                        </div>
                                        <div class="breakdown-row">
                                            <span class="text-muted">مٌستثنى:</span>
                                            <strong class="text-info">{{ $stats['excluded_employees'] }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @can('عرض المرتبات')
                            <div class="col-md-8">
                                <div class="row g-3 p-3">
                                    <div class="col-md-6">
                                        <div class="salary-card bg-success text-white">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text-start">
                                                    <h5 class="mb-1">LYD {{ number_format($stats['total_salary_lyd'], 2) }}</h5>
                                                    <small class="opacity-75">الدينار الليبي</small>
                                                </div>
                                                <i class="fas fa-coins fa-2x opacity-50"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="salary-card bg-info text-white">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text-start">
                                                    <h5 class="mb-1">$ {{ number_format($stats['total_salary_usd'], 2) }}</h5>
                                                    <small class="opacity-75">الدولار الأمريكي</small>
                                                </div>
                                                <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 text-center mt-2">
                                        <small class="text-muted">إجمالي الرواتب الشهرية</small>
                                        @if($currencyFilter == 'LYD')
                                            <span class="badge bg-success ms-2">الدينار الليبي فقط</span>
                                        @elseif($currencyFilter == 'USD')
                                            <span class="badge bg-info ms-2">الدولار الأمريكي فقط</span>
                                        @endif
                                        @if($searchTerm)
                                            <span class="badge bg-danger ms-2">بحث: "{{ $searchTerm }}"</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ معلومات الفلاتر ============ -->
            <div class="filters-summary mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="fw-bold text-white">
                            <i class="fas fa-project-diagram me-1"></i>المشاريع:
                        </span>
                        @foreach($selectedProjects as $project)
                            <span class="badge bg-light text-dark">{{ $project->name }}</span>
                        @endforeach
                        <span class="badge bg-dark">({{ $selectedProjects->count() }})</span>

                        @if(!empty($selectedDepartmentIds))
                            <span class="fw-bold text-white ms-2">
                                <i class="fas fa-building me-1"></i>الأقسام:
                            </span>
                            @foreach($selectedDepartmentIds as $deptId)
                                @if($deptId == 'all')
                                    <span class="badge bg-light text-dark">جميع الأقسام</span>
                                @elseif($deptId == 'operational')
                                    <span class="badge bg-warning text-dark">القوى التشغيلية</span>
                                @elseif($deptId == 'non_operational')
                                    <span class="badge bg-info text-dark">غير التشغيلية</span>
                                @else
                                    @php $dept = $allDepartments->firstWhere('id', $deptId); @endphp
                                    @if($dept)
                                        <span class="badge bg-light text-dark">{{ $dept->name }}</span>
                                    @endif
                                @endif
                            @endforeach
                        @endif

                        @if(!empty($selectedNationalities))
                            <span class="fw-bold text-white ms-2">
                                <i class="fas fa-globe-asia me-1"></i>الجنسيات:
                            </span>
                            @foreach($selectedNationalities as $nationality)
                                <span class="badge bg-light text-dark">{{ $nationality }}</span>
                            @endforeach
                        @endif

                        @if($hireDateFrom || $hireDateTo)
                            <span class="fw-bold text-white ms-2">
                                <i class="fas fa-calendar-alt me-1"></i>تاريخ التعيين:
                            </span>
                            @if($hireDateFrom)
                                <span class="badge bg-light text-dark">من: {{ $hireDateFrom }}</span>
                            @endif
                            @if($hireDateTo)
                                <span class="badge bg-light text-dark">إلى: {{ $hireDateTo }}</span>
                            @endif
                        @endif

                        @can('عرض المرتبات')
                        @if($currencyFilter == 'LYD')
                            <span class="badge bg-success">
                                <i class="fas fa-coins"></i> الدينار الليبي
                            </span>
                        @elseif($currencyFilter == 'USD')
                            <span class="badge bg-info">
                                <i class="fas fa-dollar-sign"></i> الدولار الأمريكي
                            </span>
                        @endif
                        @endcan

                        @if($searchTerm)
                            <span class="badge bg-danger">
                                <i class="fas fa-search"></i> {{ $searchTerm }}
                            </span>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        @if($searchTerm)
                            <a href="{{ route('employees.project-report', array_merge(request()->except('search'), ['project_ids' => $selectedProjectIds, 'department_ids' => $selectedDepartmentIds])) }}" 
                               class="btn btn-danger btn-sm">
                                <i class="fas fa-times me-1"></i>إلغاء البحث
                            </a>
                        @endif
                        <button onclick="printReport()" class="btn btn-success btn-sm">
                            <i class="fas fa-print me-1"></i>طباعة التقرير
                        </button>
                    </div>
                </div>
            </div>

            <!-- ============ جدول الموظفين ============ -->
            @if($salarySort === 'by_department' || $salarySort === 'by_department_asc')
                <!-- ✅ عرض حسب الأقسام -->
                @foreach($employeesByDepartment as $deptName => $deptData)
                    <div class="department-block mb-4">
                        <!-- عنوان القسم ملتصق برأس الجدول -->
                        <div class="department-header-bar">
                            <span class="department-name">
                                <i class="fas fa-building me-2"></i>{{ $deptName }}
                            </span>
                            <span class="department-count">
                                <i class="fas fa-users me-1"></i>{{ $deptData['count'] }} موظف
                            </span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-striped text-center align-middle mb-0 dept-table">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>الاسم</th>
                                        <th>المشروع</th>
                                        <th>الوظيفة</th>
                                        <th>رقم الموظف</th>
                                        <th>نوع الموظف</th>
                                        @can('عرض المرتبات')
                                        <th>الراتب الأساسي</th>
                                        @endcan
                                        <th>تاريخ التعيين</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deptData['employees'] as $index => $employee)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $employee->name }}</td>
                                            <td><span class="badge bg-secondary">{{ $employee->project->name ?? '-' }}</span></td>
                                            <td>{{ $employee->job_title ?? '-' }}</td>
                                            <td><span class="badge bg-secondary">EMP-{{ $employee->id }}</span></td>
                                            <td>
                                                @if($employee->employee_type == 'vip')
                                                    <span class="badge bg-warning text-dark">VIP</span>
                                                @elseif($employee->employee_type == 'excluded')
                                                    <span class="badge bg-info text-dark">مُستثنى</span>
                                                @else
                                                    <span class="badge bg-primary">عادي</span>
                                                @endif
                                            </td>
                                            @can('عرض المرتبات')
                                            <td>
                                                @if($employee->salary_hidden)
                                                    <span class="salary-blurred">{{ $employee->hidden_dots }}</span>
                                                @else
                                                    {{ number_format($employee->base_salary) }} {{ $employee->currency }}
                                                @endif
                                            </td>
                                            @endcan
                                            <td>
                                                <span class="text-muted small">
                                                    {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- ✅ عرض عادي -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped text-center align-middle DataTable" id="employeesTable">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>المشروع</th>
                                <th>القسم</th>
                                <th>الوظيفة</th>
                                <th>رقم الموظف</th>
                                <th>نوع الموظف</th>
                                @can('عرض المرتبات')
                                <th>الراتب الأساسي</th>
                                @endcan
                                <th>تاريخ التعيين</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $employee)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $employee->name }}</td>
                                    <td><span class="badge bg-secondary">{{ $employee->project->name ?? '-' }}</span></td>
                                    <td><span class="text-primary">{{ $employee->department->name ?? '-' }}</span></td>
                                    <td>{{ $employee->job_title ?? '-' }}</td>
                                    <td><span class="badge bg-secondary">EMP-{{ $employee->id }}</span></td>
                                    <td>
                                        @if($employee->employee_type == 'vip')
                                            <span class="badge bg-warning text-dark">VIP</span>
                                        @elseif($employee->employee_type == 'excluded')
                                            <span class="badge bg-info text-dark">مُستثنى</span>
                                        @else
                                            <span class="badge bg-primary">عادي</span>
                                        @endif
                                    </td>
                                    @can('عرض المرتبات')
                                    <td>
                                        @if($employee->salary_hidden)
                                            <span class="salary-blurred">{{ $employee->hidden_dots }}</span>
                                        @else
                                            {{ number_format($employee->base_salary) }} {{ $employee->currency }}
                                        @endif
                                    </td>
                                    @endcan
                                    <td>
                                        <span class="text-muted small">
                                            {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if($employees->isEmpty())
                <div class="alert alert-warning text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <h6 class="mb-1">لا يوجد موظفين</h6>
                    <p class="mb-0 small">لم يتم العثور على موظفين مطابقين للفلاتر المحددة</p>
                </div>
            @endif

            @elseif(request()->has('project_ids'))
            <div class="alert alert-danger text-center py-4">
                <i class="fas fa-times-circle fa-2x mb-2"></i>
                <h6 class="mb-1">المشاريع غير موجودة</h6>
                <p class="mb-0 small">المشاريع المحددة غير موجودة أو غير مصرح لك بالوصول إليها.</p>
            </div>
            @else
            <div class="alert alert-info text-center py-5">
                <i class="fas fa-hand-pointer fa-3x text-primary mb-3"></i>
                <h5 class="mb-2">📋 اختر مشروعاً أو أكثر لعرض التقرير</h5>
                <p class="mb-0 small text-muted">يرجى اختيار مشروع أو أكثر من القائمة أعلاه لعرض تقرير الموظفين</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ============ JavaScript ============ -->
<script>
// ========== تمرير البيانات من PHP ==========
const selectedProjectsNames = @json($selectedProjects->pluck('name')->toArray());
const hasSalaryPermission = @json(auth()->user()->can('عرض المرتبات'));
const currencyFilterValue = @json($currencyFilter);
const searchTermValue = @json($searchTerm);
const selectedNationalitiesArray = @json($selectedNationalities ?? []);
const selectedDepartmentIdsArray = @json($selectedDepartmentIds ?? []);
const totalEmployees = @json($stats['total_employees']);
const normalEmployees = @json($stats['normal_employees']);
const vipEmployees = @json($stats['vip_employees']);
const excludedEmployees = @json($stats['excluded_employees']);
const totalSalaryUsd = @json($stats['total_salary_usd']);
const totalSalaryLyd = @json($stats['total_salary_lyd']);
const projectsCount = @json($selectedProjects->count());
const hireDateFromValue = @json($hireDateFrom ?? '');
const hireDateToValue = @json($hireDateTo ?? '');
const salarySortValue = @json($salarySort);
const companyName = @json(config('app.company_name', 'اسم الشركة'));
const logoUrl = @json(asset('img/logoo.jpg'));

@php
    $employeesDataArray = [];
    if ($salarySort === 'by_department' || $salarySort === 'by_department_asc') {
        foreach($employeesByDepartment as $deptName => $deptData) {
            foreach($deptData['employees'] as $emp) {
                $employeesDataArray[] = [
                    'id' => $emp->id,
                    'name' => $emp->name,
                    'project_name' => $emp->project->name ?? '-',
                    'department_name' => $emp->department->name ?? '-',
                    'job_title' => $emp->job_title ?? '-',
                    'employee_type' => $emp->employee_type,
                    'currency' => $emp->currency,
                    'base_salary' => number_format($emp->base_salary, 2),
                    'hire_date' => $emp->hire_date ? \Carbon\Carbon::parse($emp->hire_date)->format('Y-m-d') : '-',
                    'salary_hidden' => $emp->salary_hidden ?? false,
                    'hidden_dots' => $emp->hidden_dots ?? ''
                ];
            }
        }
    } else {
        foreach($employees as $index => $emp) {
            $employeesDataArray[] = [
                'id' => $emp->id,
                'name' => $emp->name,
                'project_name' => $emp->project->name ?? '-',
                'department_name' => $emp->department->name ?? '-',
                'job_title' => $emp->job_title ?? '-',
                'employee_type' => $emp->employee_type,
                'currency' => $emp->currency,
                'base_salary' => number_format($emp->base_salary, 2),
                'hire_date' => $emp->hire_date ? \Carbon\Carbon::parse($emp->hire_date)->format('Y-m-d') : '-',
                'salary_hidden' => $emp->salary_hidden ?? false,
                'hidden_dots' => $emp->hidden_dots ?? ''
            ];
        }
    }
@endphp

const employeesData = @json($employeesDataArray);

@php
    $departmentsDataArray = [];
    if ($salarySort === 'by_department' || $salarySort === 'by_department_asc') {
        foreach($employeesByDepartment as $deptName => $deptData) {
            $departmentsDataArray[] = [
                'name' => $deptName,
                'count' => $deptData['count']
            ];
        }
    }
@endphp

const departmentsData = @json($departmentsDataArray);
const isByDepartment = @json($salarySort === 'by_department' || $salarySort === 'by_department_asc');

// ========== إدارة اختيار المشاريع ==========
document.addEventListener('DOMContentLoaded', function() {
    const projectSelect = document.getElementById('projectSelect');
    const selectAllBtn = document.getElementById('selectAllProjects');
    const deselectAllBtn = document.getElementById('deselectAllProjects');
    
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            Array.from(projectSelect.options).forEach(option => option.selected = true);
            if (projectSelect.tomselect) projectSelect.tomselect.sync();
        });
    }
    
    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', function() {
            Array.from(projectSelect.options).forEach(option => option.selected = false);
            if (projectSelect.tomselect) projectSelect.tomselect.sync();
        });
    }
});

// ========== إدارة اختيار الجنسيات ==========
document.addEventListener('DOMContentLoaded', function() {
    const nationalitySelect = document.getElementById('nationalitySelect');
    const selectAllNationalities = document.getElementById('selectAllNationalities');
    const deselectAllNationalities = document.getElementById('deselectAllNationalities');
    
    if (selectAllNationalities) {
        selectAllNationalities.addEventListener('click', function() {
            if (nationalitySelect) {
                Array.from(nationalitySelect.options).forEach(option => option.selected = true);
                if (nationalitySelect.tomselect) nationalitySelect.tomselect.sync();
                document.getElementById('nationalityFilterForm').submit();
            }
        });
    }
    
    if (deselectAllNationalities) {
        deselectAllNationalities.addEventListener('click', function() {
            if (nationalitySelect) {
                Array.from(nationalitySelect.options).forEach(option => option.selected = false);
                if (nationalitySelect.tomselect) nationalitySelect.tomselect.sync();
                document.getElementById('nationalityFilterForm').submit();
            }
        });
    }
});

// ========== إدارة اختيار الأقسام ==========
document.addEventListener('DOMContentLoaded', function() {
    const departmentSelect = document.getElementById('departmentSelect');
    const selectAllDepartments = document.getElementById('selectAllDepartments');
    const deselectAllDepartments = document.getElementById('deselectAllDepartments');
    
    if (selectAllDepartments) {
        selectAllDepartments.addEventListener('click', function() {
            if (departmentSelect) {
                Array.from(departmentSelect.options).forEach(option => option.selected = true);
                if (departmentSelect.tomselect) departmentSelect.tomselect.sync();
                document.getElementById('departmentFilterForm').submit();
            }
        });
    }
    
    if (deselectAllDepartments) {
        deselectAllDepartments.addEventListener('click', function() {
            if (departmentSelect) {
                Array.from(departmentSelect.options).forEach(option => option.selected = false);
                if (departmentSelect.tomselect) departmentSelect.tomselect.sync();
                document.getElementById('departmentFilterForm').submit();
            }
        });
    }
});

// ========== تفعيل Tom Select ==========
document.addEventListener('DOMContentLoaded', function() {
    new TomSelect('#projectSelect', {
        plugins: ['remove_button'],
        maxItems: null,
        placeholder: 'اختر المشاريع...',
        create: false,
        persist: false,
        hideSelected: true,
        closeAfterSelect: false,
        dropdownParent: 'body'
    });

    new TomSelect('#nationalitySelect', {
        plugins: ['remove_button'],
        maxItems: null,
        placeholder: 'اختر الجنسيات...',
        create: false,
        persist: false,
        hideSelected: true,
        closeAfterSelect: false,
        dropdownParent: 'body'
    });

    new TomSelect('#departmentSelect', {
        plugins: ['remove_button'],
        maxItems: null,
        placeholder: 'اختر الأقسام...',
        create: false,
        persist: false,
        hideSelected: true,
        closeAfterSelect: false,
        dropdownParent: 'body'
    });
});

// ========== دالة تنسيق الأرقام ==========
function formatNumber(number) {
    return new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(number);
}

// ========== دالة الطباعة ==========
function printReport() {
    if (typeof projectsCount === 'undefined' || projectsCount === 0) {
        alert('لا يوجد بيانات للطباعة');
        return;
    }

    const printWindow = window.open('', '', 'width=1400,height=800');
    
    const today = new Date();
    const dateString = today.toLocaleDateString('ar-EG', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    // تجهيز النصوص
    let projectsText = selectedProjectsNames.length === 1 
        ? selectedProjectsNames[0] 
        : `${selectedProjectsNames.length} مشاريع: ${selectedProjectsNames.join(', ')}`;

    let deptFilterText = 'جميع الأقسام';
    if (selectedDepartmentIdsArray.length > 0) {
        const deptNames = @json($allDepartments->keyBy('id')->map(fn($dept) => $dept->name)->toArray());
        const selectedDeptNames = selectedDepartmentIdsArray.map(id => {
            if (id === 'all') return 'جميع الأقسام';
            if (id === 'operational') return 'القوى التشغيلية';
            if (id === 'non_operational') return 'غير التشغيلية';
            return deptNames[id] || id;
        });
        deptFilterText = selectedDeptNames.join('، ');
    }

    let nationalitiesText = '';
    if (selectedNationalitiesArray.length > 0) {
        let natText = selectedNationalitiesArray.slice(0, 3).join('، ');
        if (selectedNationalitiesArray.length > 3) {
            natText += ` ... +${selectedNationalitiesArray.length - 3}`;
        }
        nationalitiesText = ` - الجنسيات: ${selectedNationalitiesArray.length} (${natText})`;
    }

    let currencyFilterType = '';
    if (hasSalaryPermission) {
        if (currencyFilterValue === 'LYD') currencyFilterType = ' - الدينار الليبي فقط';
        else if (currencyFilterValue === 'USD') currencyFilterType = ' - الدولار الأمريكي فقط';
        else currencyFilterType = ' - جميع العملات';
    }

    let searchFilterType = searchTermValue ? ` - بحث: "${searchTermValue}"` : '';

    let hireDateFilterType = '';
    if (hireDateFromValue || hireDateToValue) {
        if (hireDateFromValue && hireDateToValue) {
            hireDateFilterType = ` - تاريخ التعيين: من ${hireDateFromValue} إلى ${hireDateToValue}`;
        } else if (hireDateFromValue) {
            hireDateFilterType = ` - تاريخ التعيين: من ${hireDateFromValue}`;
        } else if (hireDateToValue) {
            hireDateFilterType = ` - تاريخ التعيين: حتى ${hireDateToValue}`;
        }
    }

    // ترتيب البيانات
    var sortedEmployeesData = [...employeesData];
    if (!isByDepartment) {
        sortedEmployeesData.sort(function(a, b) {
            var aIsManager = a.job_title && a.job_title.startsWith('مدير');
            var bIsManager = b.job_title && b.job_title.startsWith('مدير');
            if (aIsManager && !bIsManager) return -1;
            if (!aIsManager && bIsManager) return 1;
            return a.name.localeCompare(b.name);
        });
    }

    // ===================================================
    // بناء محتوى الطباعة
    // ===================================================
    let printContent = `
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>تقرير الموظفين - ${projectsCount} مشاريع</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
        <style>
            /* ====== إعادة تعيين ====== */
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
            
            body {
                font-family: 'Tajawal', Arial, sans-serif;
                font-size: 12px;
                direction: rtl;
                background: white;
                color: #212529;
                line-height: 1.4;
                padding: 15px;
            }

            /* ====== أدوات مساعدة ====== */
            .text-center { text-align: center !important; }
            .text-muted { color: #6c757d !important; }
            .text-primary { color: #007bff !important; }
            .text-success { color: #28a745 !important; }
            .text-warning { color: #ffc107 !important; }
            .text-white { color: #ffffff !important; }
            .fw-bold { font-weight: bold !important; }
            .d-flex { display: flex !important; }
            .align-items-center { align-items: center !important; }
            .justify-content-between { justify-content: space-between !important; }
            .justify-content-center { justify-content: center !important; }
            .gap-2 { gap: 0.5rem !important; }
            .mb-0 { margin-bottom: 0 !important; }
            .mb-1 { margin-bottom: 0.25rem !important; }
            .mb-2 { margin-bottom: 0.5rem !important; }
            .mb-3 { margin-bottom: 1rem !important; }
            .mt-1 { margin-top: 0.25rem !important; }
            .mt-2 { margin-top: 0.5rem !important; }
            .mt-3 { margin-top: 1rem !important; }
            .me-1 { margin-left: 0.25rem !important; }
            .me-2 { margin-left: 0.5rem !important; }
            .ms-2 { margin-right: 0.5rem !important; }
            .p-3 { padding: 1rem !important; }
            .p-4 { padding: 1.5rem !important; }
            .py-2 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
            .py-3 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
            .py-4 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
            .rounded { border-radius: 0.25rem !important; }
            .opacity-75 { opacity: 0.75 !important; }
            .small { font-size: 0.875em !important; }
            
            .row { display: flex; flex-wrap: wrap; }
            .col-12 { flex: 0 0 100%; max-width: 100%; }
            
            .badge {
                display: inline-block;
                padding: 0.35em 0.65em;
                font-size: 0.75em;
                font-weight: 700;
                line-height: 1;
                text-align: center;
                white-space: nowrap;
                vertical-align: baseline;
                border-radius: 0.375rem;
            }

            /* ====== رأس التقرير ====== */
            .header {
                text-align: center;
                margin-bottom: 18px;
                padding-bottom: 12px;
                border-bottom: 2px solid #333;
            }
            .logo { height: 50px; margin-bottom: 8px; }
            .company-name {
                font-size: 19px;
                font-weight: bold;
                color: #2c3e50;
                margin: 3px 0;
            }
            .report-title {
                font-size: 13px;
                color: #34495e;
                margin: 3px 0;
                font-weight: 500;
            }
            .print-date {
                font-size: 11px;
                color: #7f8c8d;
                margin: 2px 0;
            }

            /* ====== صناديق المعلومات ====== */
            .projects-info {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 12px;
                border-radius: 6px;
                margin: 12px 0;
                text-align: center;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .projects-info h3 {
                margin: 0;
                font-weight: 500;
                font-size: 16px;
            }
            .filter-info {
                background: linear-gradient(135deg, #f39c12 0%, #e74c3c 100%);
                color: white;
                padding: 10px 14px;
                border-radius: 6px;
                margin: 10px 0;
                font-size: 11px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .filter-info .filter-line {
                margin-bottom: 5px;
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 5px;
            }
            .filter-info .filter-line:last-child { margin-bottom: 0; }

            /* ====== الإحصائيات ====== */
            .compact-stats {
                background: #f8f9fa;
                border-radius: 8px;
                padding: 14px;
                margin: 12px 0;
                border: 1px solid #e9ecef;
            }
            .stats-row {
                display: grid;
                grid-template-columns: 1fr 2fr;
                gap: 14px;
            }
            .stat-box {
                background: white;
                padding: 12px;
                border-radius: 6px;
                border-left: 4px solid #007bff;
                box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            }
            .stat-main-number {
                font-size: 26px;
                font-weight: bold;
                text-align: center;
                color: #007bff;
                margin: 5px 0;
            }
            .stat-main-label {
                font-size: 12px;
                text-align: center;
                color: #495057;
                margin-bottom: 10px;
                font-weight: 600;
            }
            .stat-breakdown { margin-top: 10px; }
            .breakdown-item {
                display: flex;
                justify-content: space-between;
                padding: 4px 0;
                font-size: 11px;
                border-bottom: 1px solid #f1f1f1;
            }
            .breakdown-item:last-child { border-bottom: none; }

            /* ====== كروت الرواتب ====== */
            .salary-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                margin-top: 6px;
            }
            .salary-box {
                padding: 14px;
                border-radius: 6px;
                color: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .salary-box.lyd { background: linear-gradient(135deg, #28a745, #20c997); }
            .salary-box.usd { background: linear-gradient(135deg, #17a2b8, #6f42c1); }
            .salary-amount {
                font-size: 16px;
                font-weight: bold;
                margin-bottom: 3px;
            }
            .salary-label {
                font-size: 10px;
                opacity: 0.9;
            }

            /* ====== الجدول العادي ====== */
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 12px 0;
                font-size: 10px;
            }
            table th, table td {
                border: 1px solid #bdc3c7;
                padding: 6px 4px;
                text-align: center;
                white-space: nowrap;
            }
            table th {
                background: #2c3e50;
                color: white;
                font-weight: bold;
                font-size: 11px;
                padding: 8px 4px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            table tbody tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            /* ====== الشارات ====== */
            .vip-badge {
                background: #f39c12;
                color: #fff;
                padding: 2px 6px;
                border-radius: 3px;
                font-size: 9px;
                font-weight: 600;
            }
            .normal-badge {
                background: #6c757d;
                color: #fff;
                padding: 2px 6px;
                border-radius: 3px;
                font-size: 9px;
                font-weight: 600;
            }
            .excluded-badge {
                background: #3498db;
                color: #fff;
                padding: 2px 6px;
                border-radius: 3px;
                font-size: 9px;
                font-weight: 600;
            }

            /* ====== تنسيق المديرين ====== */
            tr.manager-row td { background-color: #fff5f5 !important; }
            tr.manager-row td:first-child { color: #dc3545 !important; font-weight: bold !important; }
            .manager-name {
                color: #dc3545 !important;
                font-weight: bold !important;
                background-color: #fff3f3 !important;
                padding: 2px 8px !important;
                border-radius: 4px !important;
                display: inline-block !important;
            }
            .manager-job { color: #dc3545 !important; font-weight: bold !important; }

            /* ====== بلوك القسم (العنوان + الجدول ملتصقين) ====== */
            .dept-block {
                margin: 18px 0 25px 0;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                page-break-inside: auto;
            }
            
            .dept-table {
                width: 100%;
                border-collapse: collapse;
                margin: 0;
                font-size: 10px;
            }
            
            /* عنوان القسم - ملتصق برأس الجدول */
            .dept-header-row {
                page-break-after: avoid;
                break-after: avoid;
            }
            
            .dept-header-cell {
                background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
                color: white !important;
                padding: 12px 18px !important;
                font-size: 14px !important;
                font-weight: bold !important;
                text-align: right !important;
                border: 1px solid #0056b3 !important;
                border-bottom: none !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .dept-header-inner {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .dept-name {
                font-size: 15px;
                font-weight: 700;
            }
            
            .dept-count-badge {
                background: rgba(255,255,255,0.25);
                padding: 4px 14px;
                border-radius: 14px;
                font-size: 12px;
                font-weight: 600;
                border: 1px solid rgba(255,255,255,0.3);
            }
            
            /* رؤوس الأعمدة - ملتصقة بعنوان القسم */
            .dept-table .column-headers th {
                background: #2c3e50 !important;
                color: white !important;
                font-weight: bold !important;
                font-size: 11px !important;
                padding: 9px 5px !important;
                border: 1px solid #1a252f !important;
                border-top: none !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .dept-table tbody tr td {
                border: 1px solid #bdc3c7 !important;
                padding: 6px 4px !important;
                text-align: center !important;
            }
            
            .dept-table tbody tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            /* ====== الفوتر ====== */
            .footer {
                text-align: center;
                margin-top: 25px;
                padding-top: 14px;
                border-top: 1px solid #bdc3c7;
                font-size: 10px;
                color: #7f8c8d;
            }

            /* ====== إعدادات الطباعة ====== */
            @media print {
                @page {
                    size: A4 landscape;
                    margin: 8mm;
                }
                body {
                    margin: 0;
                    padding: 8px;
                    font-size: 11px;
                }
                .no-print { display: none !important; }
                table { page-break-inside: auto; }
                tr { page-break-inside: avoid; page-break-after: auto; }
                .dept-block { page-break-inside: auto; }
                .dept-header-row, .column-headers {
                    page-break-after: avoid;
                    break-after: avoid;
                }
                .dept-header-cell, .column-headers th {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
        </style>
    </head>
    <body>
        <!-- رأس التقرير -->
        <div class="header">
            <img src="${logoUrl}" class="logo" alt="شعار الشركة" onerror="this.style.display='none'">
            <div class="company-name">${companyName}</div>
            <div class="report-title">
                تقرير الموظفين - الأقسام: ${deptFilterText}${searchFilterType}${hireDateFilterType}${nationalitiesText}${hasSalaryPermission ? currencyFilterType : ''}
            </div>
            <div class="print-date">تاريخ الطباعة: ${dateString}</div>
        </div>
    `;

    if (projectsCount > 0) {
        // معلومات المشاريع
        printContent += `
        <div class="projects-info">
            <h3><i class="fas fa-project-diagram"></i> المشاريع المختارة: ${projectsText}</h3>
        </div>

        <div class="filter-info">
            <div class="filter-line">
                <i class="fas fa-filter"></i>
                <strong>الأقسام:</strong> ${deptFilterText}
            </div>
            ${selectedNationalitiesArray.length > 0 ? `
            <div class="filter-line">
                <i class="fas fa-globe-asia"></i>
                <strong>الجنسيات:</strong> ${selectedNationalitiesArray.length} جنسية
                <span style="font-size: 11px; color: #ffd700;">
                    (${selectedNationalitiesArray.slice(0, 3).join('، ')}${selectedNationalitiesArray.length > 3 ? ' ... +' + (selectedNationalitiesArray.length - 3) : ''})
                </span>
            </div>` : ''}
            ${(hireDateFromValue || hireDateToValue) ? `
            <div class="filter-line">
                <i class="fas fa-calendar-alt"></i>
                <strong>تاريخ التعيين:</strong> 
                ${hireDateFromValue ? `من ${hireDateFromValue}` : ''}
                ${hireDateToValue ? ` إلى ${hireDateToValue}` : ''}
            </div>` : ''}
            ${hasSalaryPermission ? `
            <div class="filter-line">
                <i class="fas fa-money-bill-wave"></i>
                <strong>العملة:</strong> ${currencyFilterValue === 'LYD' ? 'الدينار الليبي فقط' : currencyFilterValue === 'USD' ? 'الدولار الأمريكي فقط' : 'جميع العملات'}
            </div>` : ''}
            ${searchTermValue ? `
            <div class="filter-line">
                <i class="fas fa-search"></i>
                <strong>البحث:</strong> "${searchTermValue}"
            </div>` : ''}
        </div>

        <!-- الإحصائيات -->
        <div class="compact-stats">
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-main-number">${totalEmployees}</div>
                    <div class="stat-main-label">إجمالي الموظفين</div>
                    <div class="stat-breakdown">
                        <div class="breakdown-item">
                            <span>العاديين:</span>
                            <strong>${normalEmployees}</strong>
                        </div>
                        <div class="breakdown-item">
                            <span>VIP:</span>
                            <strong>${vipEmployees}</strong>
                        </div>
                        <div class="breakdown-item">
                            <span>مُستثنى:</span>
                            <strong>${excludedEmployees}</strong>
                        </div>
                    </div>
                </div>
                ${hasSalaryPermission ? `
                <div class="stat-box">
                    <div class="stat-main-label">إجمالي الرواتب الشهرية</div>
                    <div class="salary-grid">
                        <div class="salary-box usd">
                            <div class="salary-amount">$ ${formatNumber(totalSalaryUsd)}</div>
                            <div class="salary-label">دولار أمريكي</div>
                        </div>
                        <div class="salary-box lyd">
                            <div class="salary-amount">LYD ${formatNumber(totalSalaryLyd)}</div>
                            <div class="salary-label">دينار ليبي</div>
                        </div>
                    </div>
                </div>` : `
                <div class="stat-box">
                    <div class="stat-main-label text-muted">غير مصرح بعرض الرواتب</div>
                    <div class="text-center py-3">
                        <i class="fas fa-lock fa-2x text-muted"></i>
                    </div>
                </div>`}
            </div>
        </div>
        `;

        // ============ الجداول ============
        if (isByDepartment) {
            // ✅ عرض حسب الأقسام - العنوان ملتصق بالجدول
            departmentsData.forEach(function(dept) {
                var deptEmployees = employeesData.filter(function(emp) {
                    return emp.department_name === dept.name;
                });

                printContent += `
                <div class="dept-block">
                    <table class="dept-table">
                        <thead>
                            <tr class="dept-header-row">
                                <th colspan="${hasSalaryPermission ? 8 : 7}" class="dept-header-cell">
                                    <div class="dept-header-inner">
                                        <span class="dept-name"><i class="fas fa-building"></i> ${dept.name}</span>
                                        <span class="dept-count-badge"><i class="fas fa-users"></i> ${dept.count} موظف</span>
                                    </div>
                                </th>
                            </tr>
                            <tr class="column-headers">
                                <th>#</th>
                                <th>الاسم</th>
                                <th>المشروع</th>
                                <th>الوظيفة</th>
                                <th>رقم الموظف</th>
                                <th>نوع الموظف</th>
                                ${hasSalaryPermission ? '<th>الراتب الأساسي</th>' : ''}
                                <th>تاريخ التعيين</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                deptEmployees.forEach(function(emp, index) {
                    let badge = '';
                    if (emp.employee_type === 'vip') badge = '<span class="vip-badge">VIP</span>';
                    else if (emp.employee_type === 'excluded') badge = '<span class="excluded-badge">مُستثنى</span>';
                    else badge = '<span class="normal-badge">عادي</span>';

                    var isManager = emp.job_title && emp.job_title.startsWith('مدير');

                    printContent += `
                            <tr${isManager ? ' class="manager-row"' : ''}>
                                <td>${index + 1}</td>
                                <td>${isManager ? '<span class="manager-name">' + emp.name + ' 👨‍💼</span>' : emp.name}</td>
                                <td>${emp.project_name}</td>
                                <td${isManager ? ' class="manager-job"' : ''}>${emp.job_title}</td>
                                <td>EMP-${emp.id}</td>
                                <td>${badge}</td>
                                ${hasSalaryPermission ? `<td><strong>${emp.currency}</strong> ${emp.base_salary}</td>` : ''}
                                <td>${emp.hire_date}</td>
                            </tr>
                    `;
                });

                printContent += `
                        </tbody>
                    </table>
                </div>
                `;
            });
        } else {
            // ✅ عرض عادي
            printContent += `
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>المشروع</th>
                        <th>القسم</th>
                        <th>الوظيفة</th>
                        <th>رقم الموظف</th>
                        <th>نوع الموظف</th>
                        ${hasSalaryPermission ? '<th>الراتب الأساسي</th>' : ''}
                        <th>تاريخ التعيين</th>
                    </tr>
                </thead>
                <tbody>
            `;

            sortedEmployeesData.forEach(function(emp, index) {
                let badge = '';
                if (emp.employee_type === 'vip') badge = '<span class="vip-badge">VIP</span>';
                else if (emp.employee_type === 'excluded') badge = '<span class="excluded-badge">مُستثنى</span>';
                else badge = '<span class="normal-badge">عادي</span>';

                var isManager = emp.job_title && emp.job_title.startsWith('مدير');

                printContent += `
                    <tr${isManager ? ' class="manager-row"' : ''}>
                        <td>${index + 1}</td>
                        <td>${isManager ? '<span class="manager-name">' + emp.name + ' 👨‍💼</span>' : emp.name}</td>
                        <td>${emp.project_name}</td>
                        <td>${emp.department_name}</td>
                        <td${isManager ? ' class="manager-job"' : ''}>${emp.job_title}</td>
                        <td>EMP-${emp.id}</td>
                        <td>${badge}</td>
                        ${hasSalaryPermission ? `<td><strong>${emp.currency}</strong> ${emp.base_salary}</td>` : ''}
                        <td>${emp.hire_date}</td>
                    </tr>
                `;
            });

            printContent += `
                </tbody>
            </table>
            `;
        }

        // الفوتر
        printContent += `
        <div class="footer">
            تم إنشاء هذا التقرير تلقائياً من نظام إدارة الموظفين<br>
            ${companyName} - جميع الحقوق محفوظة © ${today.getFullYear()}
        </div>
        `;
    }

    printContent += `
    </body>
    </html>
    `;

    printWindow.document.open();
    printWindow.document.write(printContent);
    printWindow.document.close();
    
    // ✅ انتظار تحميل CSS قبل الطباعة
    printWindow.onload = function() {
        setTimeout(function() {
            printWindow.focus();
            printWindow.print();
        }, 600);
    };
    
    // ✅ احتياطي
    setTimeout(function() {
        if (!printWindow.closed) {
            printWindow.focus();
            printWindow.print();
        }
    }, 1500);
}
</script>

<!-- ============ CSS ============ -->
<style>
    /* ====== عام ====== */
    .report-card {
        border-radius: 12px;
        overflow: hidden;
    }

    /* ====== كروت الفلاتر ====== */
    .filter-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        transition: all 0.2s ease;
    }
    .filter-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
    .filter-card-header {
        padding: 10px 15px;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .filter-card-body {
        padding: 15px;
    }

    /* ====== كارت الإحصائيات ====== */
    .stats-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .stats-col-left {
        border-left: 1px solid #e9ecef;
    }
    .stats-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
    }
    .stats-label {
        font-weight: 600;
        font-size: 0.9rem;
    }
    .stats-breakdown {
        margin-top: 12px;
    }
    .breakdown-row {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
        border-bottom: 1px dashed #e9ecef;
        font-size: 0.85rem;
    }
    .breakdown-row:last-child {
        border-bottom: none;
    }
    .salary-card {
        padding: 18px;
        border-radius: 10px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .salary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* ====== ملخص الفلاتر ====== */
    .filters-summary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,123,255,0.25);
    }

    /* ====== بلوك القسم - الشاشة ====== */
    .department-block {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
    }
    .department-header-bar {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: none;
    }
    .department-name {
        font-size: 1.1rem;
        font-weight: 700;
    }
    .department-count {
        background: rgba(255,255,255,0.25);
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        border: 1px solid rgba(255,255,255,0.3);
    }
    .dept-table {
        margin-bottom: 0 !important;
        border-radius: 0 !important;
    }
    .dept-table thead th {
        border-top: none !important;
    }

    /* ====== الجداول ====== */
    .table th {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        font-weight: 600;
        border: none;
        font-size: 0.85rem;
        padding: 10px 6px;
        vertical-align: middle;
    }
    .table td {
        padding: 10px 6px;
        font-size: 0.85rem;
        vertical-align: middle;
    }
    .table tbody tr:hover {
        background-color: #f1f8ff !important;
    }

    /* ====== الراتب المخفي ====== */
    .salary-blurred {
        filter: blur(4px);
        -webkit-filter: blur(4px);
        display: inline-block;
        font-weight: bold;
        font-size: 16px;
        letter-spacing: 2px;
        color: #6c757d;
        user-select: none;
        -webkit-user-select: none;
        cursor: not-allowed;
        animation: blurPulse 3s ease-in-out infinite;
    }
    @keyframes blurPulse {
        0%, 100% { filter: blur(3px); opacity: 0.8; }
        50% { filter: blur(5px); opacity: 1; }
    }

    /* ====== Tom Select ====== */
    .ts-control {
        min-height: 50px !important;
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        padding: 8px 12px !important;
        font-size: 16px !important;
        transition: all 0.2s ease;
    }
    .ts-control:focus-within {
        border-color: #007bff !important;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.1) !important;
    }
    .ts-control .item {
        background: #007bff !important;
        color: white !important;
        border-radius: 6px !important;
        padding: 4px 12px !important;
        margin: 3px 4px !important;
        font-size: 14px !important;
    }
    .ts-control .item .remove {
        color: white !important;
        opacity: 0.8 !important;
        margin-left: 6px !important;
        font-size: 16px !important;
    }
    .ts-control .item .remove:hover {
        opacity: 1 !important;
    }
    .ts-dropdown {
        border-radius: 0 0 8px 8px !important;
        border: 1px solid #ced4da !important;
        border-top: none !important;
        max-height: 300px !important;
        overflow-y: auto !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }
    .ts-dropdown .option {
        padding: 10px 16px !important;
        border-bottom: 1px solid #f1f1f1 !important;
        font-size: 15px !important;
    }
    .ts-dropdown .option.active {
        background: #007bff !important;
        color: white !important;
    }
    .ts-dropdown .option:hover {
        background: #e9ecef !important;
    }
    .ts-wrapper {
        width: 100% !important;
    }

    /* ====== استجابة الشاشات ====== */
    @media (max-width: 768px) {
        .stats-number { font-size: 2rem; }
        .stats-col-left {
            border-left: none;
            border-bottom: 1px solid #e9ecef;
        }
        .department-header-bar {
            flex-direction: column;
            gap: 8px;
            text-align: center;
        }
        .filters-summary {
            padding: 12px 15px;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection