@extends('layouts.app')

@section('title', 'تقرير مقارنة شهرين')

@section('content')
<div class="container-fluid py-4">
    <!-- فلتر التقرير -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-balance-scale"></i> تقرير مقارنة بين شهرين للمشروع
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('payroll.compare.months') }}" class="row g-3" id="compareForm">
                <div class="col-md-4">
                    <label class="form-label">المشروع <span class="text-danger">*</span></label>
                    <select name="project_id" class="form-select" id="projectSelect" required 
                            onchange="this.form.submit()">
                        <option value="">اختر المشروع...</option>
                        @foreach($projects as $proj)
                            <option value="{{ $proj->id }}" 
                                {{ $selectedProjectId == $proj->id ? 'selected' : '' }}>
                                {{ $proj->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">الشهر الأول <small class="text-warning">(معتمد فقط)</small></label>
                    <select name="month1" class="form-select" id="month1Select" required
                            {{ !$selectedProjectId ? 'disabled' : '' }}
                            onchange="this.form.submit()">
                        <option value="">اختر الشهر المعتمد...</option>
                        @if($selectedProjectId)
                            @foreach($approvedMonths as $month)
                                @php
                                    $monthText = \Carbon\Carbon::parse($month)->translatedFormat('F Y');
                                @endphp
                                <option value="{{ $month }}" 
                                    {{ $selectedMonth1 == $month ? 'selected' : '' }}>
                                    {{ $monthText }} ✓
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @if($selectedProjectId && $approvedMonths->isEmpty())
                        <small class="text-danger">
                            <i class="fas fa-exclamation-triangle"></i> لا توجد أشهر معتمدة لهذا المشروع
                        </small>
                    @endif
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">الشهر الثاني <small class="text-info">(من الشهر المعتمد إلى الآن)</small></label>
                    <select name="month2" class="form-select" id="month2Select" required
                            {{ !$month1IsApproved ? 'disabled' : '' }}>
                        <option value="">اختر الشهر للمقارنة...</option>
                        @if($month1IsApproved && !empty($availableMonthsForMonth2))
                            @foreach($availableMonthsForMonth2 as $month)
                                @php
                                    $monthText = \Carbon\Carbon::parse($month)->translatedFormat('F Y');
                                    $isApproved = in_array($month, $approvedMonths->toArray());
                                    $isCurrentMonth = $month == \Carbon\Carbon::now()->format('Y-m');
                                @endphp
                                <option value="{{ $month }}" 
                                    {{ $selectedMonth2 == $month ? 'selected' : '' }}>
                                    {{ $monthText }} 
                                    @if($isApproved)
                                        ✓
                                    @endif
                                    @if($isCurrentMonth)
                                        (الحالي)
                                    @endif
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @if($month1IsApproved && empty($availableMonthsForMonth2))
                        <small class="text-warning">
                            <i class="fas fa-info-circle"></i> الشهر المعتمد هو آخر شهر
                        </small>
                    @endif
                    <small class="form-text text-muted">
                        ✓ تعني شهر معتمد - تظهر فقط الأشهر من الشهر المعتمد إلى الشهر الحالي
                    </small>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100" 
                            {{ !$month1IsApproved ? 'disabled' : '' }}>
                        <i class="fas fa-search"></i> عرض المقارنة
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(isset($project) && isset($comparisonData) && count($comparisonData) > 0)
        <!-- ملخص المقارنة -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar"></i> ملخص المقارنة
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body">
                                <h5 class="card-title">المشروع</h5>
                                <p class="card-text h4">{{ $project->name }}</p>
                                <p class="card-text">
                                    <small class="text-light">مقارنة الرواتب الأساسية</small>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h5 class="card-title">الشهر الأول</h5>
                                <p class="card-text h4">
                                    {{ \Carbon\Carbon::parse($selectedMonth1)->translatedFormat('F Y') }}
                                </p>
                                <p class="card-text">
                                    <small class="text-light">معتمد - {{ number_format($month1Data['total_employees'], 0) }} موظف</small>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        @php
                            $month2CardClass = $month2Data['is_approved'] ? 'bg-warning text-dark' : 'bg-secondary';
                            $month2StatusText = $month2Data['is_approved'] ? 'معتمد' : 'غير معتمد';
                        @endphp
                        <div class="card {{ $month2CardClass }} mb-3">
                            <div class="card-body">
                                <h5 class="card-title">الشهر الثاني</h5>
                                <p class="card-text h4">
                                    {{ \Carbon\Carbon::parse($selectedMonth2)->translatedFormat('F Y') }}
                                </p>
                                <p class="card-text">
                                    <small class="{{ $month2Data['is_approved'] ? 'text-dark' : 'text-light' }}">
                                        {{ $month2StatusText }} - {{ number_format($month2Data['total_employees'], 0) }} موظف
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card text-white bg-dark mb-3">
                            <div class="card-body">
                                <h5 class="card-title">الموظفين المختلفين</h5>
                                <p class="card-text h4">{{ count($comparisonData) }}</p>
                                <p class="card-text">
                                    <small class="text-light">(فقط الذين تغيروا)</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- أزرار الفلترة -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-filter"></i> تصفية النتائج حسب نوع التغيير
                </h5>
            </div>
            <div class="card-body">
                <div class="btn-group btn-group-lg w-100" role="group" aria-label="فلترة النتائج">
                    <button type="button" class="btn btn-outline-primary active" data-filter="all">
                        <i class="fas fa-users"></i> جميع التغيرات
                        <span class="badge bg-primary ms-1">{{ count($comparisonData) }}</span>
                    </button>
                    <button type="button" class="btn btn-outline-success" data-filter="جديد">
                        <i class="fas fa-user-plus"></i> الموظفين الجدد
                        <span class="badge bg-success ms-1">{{ $comparisonStats['new_employees'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="btn btn-outline-danger" data-filter="غير نشط">
                        <i class="fas fa-user-times"></i> غير النشطين
                        <span class="badge bg-danger ms-1">{{ $comparisonStats['inactive_employees'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="btn btn-outline-warning" data-filter="انتقل">
                        <i class="fas fa-exchange-alt"></i> المنقولين
                        <span class="badge bg-warning ms-1">{{ $comparisonStats['transferred_employees'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="btn btn-outline-info" data-filter="زيادة">
                        <i class="fas fa-arrow-up"></i> زيادة الراتب
                        <span class="badge bg-info ms-1">{{ $comparisonStats['salary_increased'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="btn btn-outline-secondary" data-filter="نقص">
                        <i class="fas fa-arrow-down"></i> نقص الراتب
                        <span class="badge bg-secondary ms-1">{{ $comparisonStats['salary_decreased'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="btn btn-outline-primary" data-filter="تغيير قسم">
                        <i class="fas fa-sitemap"></i> تغيير القسم
                        <span class="badge bg-primary ms-1">{{ $comparisonStats['department_changed'] ?? 0 }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- عرض البيانات بالكروت -->
        <div class="row" id="cardsContainer">
            @php
                // تجميع البيانات حسب النوع
                $groupedData = [
                    'جديد' => [],
                    'غير نشط' => [],
                    'انتقل' => [],
                    'زيادة' => [],
                    'نقص' => [],
                    'تغيير قسم' => [],
                ];
                
                foreach ($comparisonData as $employee) {
                    $statusType = $employee['status'];
                    if (str_contains($statusType, 'انتقل')) {
                        $groupedData['انتقل'][] = $employee;
                    } elseif (str_contains($statusType, 'جديد')) {
                        $groupedData['جديد'][] = $employee;
                    } elseif (str_contains($statusType, 'غير نشط')) {
                        $groupedData['غير نشط'][] = $employee;
                    } elseif (str_contains($statusType, 'زيادة')) {
                        $groupedData['زيادة'][] = $employee;
                    } elseif (str_contains($statusType, 'نقص')) {
                        $groupedData['نقص'][] = $employee;
                    } elseif (str_contains($statusType, 'تغيير قسم')) {
                        $groupedData['تغيير قسم'][] = $employee;
                    }
                }
            @endphp

            <!-- كروت الموظفين الجدد -->
            @if(count($groupedData['جديد']) > 0)
            <div class="col-12 mb-4 card-section" data-type="جديد">
                <div class="card border-success shadow-sm">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>
                            الموظفين الجدد
                            <span class="badge bg-light text-dark ms-2">{{ count($groupedData['جديد']) }}</span>
                        </h6>
                        <button class="btn btn-sm btn-light" onclick="toggleSection('جديد')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body p-3" id="section-جديد">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                            @foreach($groupedData['جديد'] as $employee)
                            <div class="col">
                                <div class="card h-100 border-success border-1">
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-success mb-2" style="font-size: 0.9rem;">
                                            <i class="fas fa-user me-1"></i>
                                            {{ $employee['employee_name'] }}
                                        </h6>
                                        <div class="employee-details">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">الراتب:</small>
                                                <small class="fw-bold">
                                                    {{ number_format($employee['month2_base_salary'], 0) }}
                                                    <span class="text-muted">{{ $employee['currency'] }}</span>
                                                </small>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">القسم:</small>
                                                <small class="fw-bold">{{ $employee['month2_department'] }}</small>
                                            </div>
                                            @if(isset($employee['month1_project']) && $employee['month1_project'] != $employee['month2_project'])
                                            <div class="d-flex justify-content-between">
                                                <small class="text-muted">من:</small>
                                                <small class="fw-bold text-warning">{{ $employee['month1_project'] }}</small>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                   <!-- للموظفين الجدد -->
                                    @if(isset($employee['hire_date']) && $employee['hire_date'])
                                    <div class="d-flex justify-content-between mt-2 px-3">
                                        <small class="text-muted">تاريخ التعيين:</small>
                                        <small class="fw-bold text-info">
                                            {{ \Carbon\Carbon::parse($employee['hire_date'])->format('Y-m-d') }}
                                        </small>
                                    </div>
                                    @endif

                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- كروت الموظفين غير النشطين (تصميم مضغوط جدا) -->
            @if(count($groupedData['غير نشط']) > 0)
            <div class="col-12 mb-4 card-section" data-type="غير نشط">
                <div class="card border-danger shadow-sm">
                    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-user-times me-2"></i>
                            الموظفين غير النشطين
                            <span class="badge bg-light text-dark ms-2">{{ count($groupedData['غير نشط']) }}</span>
                        </h6>
                        <button class="btn btn-sm btn-light" onclick="toggleSection('غير نشط')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body p-3" id="section-غير نشط">
                        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-2">
                            @foreach($groupedData['غير نشط'] as $employee)
                            <div class="col">
                                <div class="card h-100 border-danger border-1">
                                    <div class="card-body p-2">
                                        <h6 class="card-title text-danger mb-1" style="font-size: 0.75rem;">
                                            <i class="fas fa-user-slash me-1"></i>
                                            {{ $employee['employee_name'] }}
                                        </h6>
                                        <div class="employee-details">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">الراتب:</small>
                                                <small class="fw-bold">
                                                    {{ number_format($employee['month1_base_salary'], 0) }}
                                                </small>
                                            </div>
                                            <div class="d-flex justify-content-between" style="font-size: 0.68rem;>
                                                <small class="text-muted">القسم:</small>
                                                <small class="fw-bold" >{{ $employee['month1_department'] }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- للموظفين غير النشطين -->

                                    <!-- ⭐⭐ آخر يوم عمل (للموظفين غير النشطين) -->
                                    @if(isset($employee['last_attendance_date']) && $employee['last_attendance_date'])
                                    <div class="d-flex justify-content-between mt-1 px-3"> <!-- ⭐⭐ أضفت px-2 هنا -->
                                        <small class="text-muted" style="font-size: 0.75rem;">آخر عمل:</small>
                                        <small class="fw-bold" style="font-size: 0.75rem; color: #dc3545;">
                                            {{ \Carbon\Carbon::parse($employee['last_attendance_date'])->format('Y-m-d') }}
                                        </small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- كروت الموظفين المنقولين -->
            @if(count($groupedData['انتقل']) > 0)
            <div class="col-12 mb-4 card-section" data-type="انتقل">
                <div class="card border-warning shadow-sm">
                    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-exchange-alt me-2"></i>
                            الموظفين المنقولين
                            <span class="badge bg-light text-dark ms-2">{{ count($groupedData['انتقل']) }}</span>
                        </h6>
                        <button class="btn btn-sm btn-light" onclick="toggleSection('انتقل')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body p-3" id="section-انتقل">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                            @foreach($groupedData['انتقل'] as $employee)
                            <div class="col">
                                <div class="card h-100 border-warning border-1">
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-warning mb-2" style="font-size: 0.9rem;">
                                            <i class="fas fa-user-tag me-1"></i>
                                            {{ $employee['employee_name'] }}
                                        </h6>
                                        <div class="transfer-details">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="card bg-light h-100">
                                                        <div class="card-body p-2">
                                                            <small class="text-muted d-block mb-1">من:</small>
                                                            <div class="fw-bold" style="font-size: 0.85rem;">{{ $employee['month1_project'] }}</div>
                                                            <small class="text-muted" style="font-size: 0.75rem;">{{ $employee['month1_department'] }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="card bg-light h-100">
                                                        <div class="card-body p-2">
                                                            <small class="text-muted d-block mb-1">إلى:</small>
                                                            <div class="fw-bold text-success" style="font-size: 0.85rem;">{{ $employee['month2_project'] }}</div>
                                                            <small class="text-muted" style="font-size: 0.75rem;">{{ $employee['month2_department'] }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if($employee['has_salary_change'])
                                            <div class="mt-2 text-center">
                                                <span class="badge {{ $employee['salary_difference'] > 0 ? 'bg-success' : 'bg-danger' }}" style="font-size: 0.75rem;">
                                                    <i class="fas {{ $employee['salary_difference'] > 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i>
                                                    {{ $employee['salary_difference'] > 0 ? '+' : '' }}{{ number_format($employee['salary_difference'], 0) }}
                                                </span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- كروت زيادة الراتب -->
            @if(count($groupedData['زيادة']) > 0)
            <div class="col-12 mb-4 card-section" data-type="زيادة">
                <div class="card border-info shadow-sm">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-arrow-up me-2"></i>
                            زيادة الرواتب
                            <span class="badge bg-light text-dark ms-2">{{ count($groupedData['زيادة']) }}</span>
                        </h6>
                        <button class="btn btn-sm btn-light" onclick="toggleSection('زيادة')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body p-3" id="section-زيادة">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                            @foreach($groupedData['زيادة'] as $employee)
                            <div class="col">
                                <div class="card h-100 border-info border-1">
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-info mb-2" style="font-size: 0.9rem;">
                                            <i class="fas fa-user-check me-1"></i>
                                            {{ $employee['employee_name'] }}
                                        </h6>
                                        <div class="salary-comparison">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="text-muted">القديم:</small>
                                                <small class="fw-bold text-muted">
                                                    {{ number_format($employee['month1_base_salary'], 0) }}
                                                </small>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="text-muted">الجديد:</small>
                                                <small class="fw-bold text-success">
                                                    {{ number_format($employee['month2_base_salary'], 0) }}
                                                </small>
                                            </div>
                                            <div class="progress mb-2" style="height: 6px;">
                                                <div class="progress-bar bg-success" 
                                                     style="width: {{ min(100, ($employee['month1_base_salary'] / $employee['month2_base_salary']) * 100) }}%"></div>
                                            </div>
                                            <div class="text-center">
                                                <span class="badge bg-success" style="font-size: 0.75rem;">
                                                    <i class="fas fa-arrow-up me-1"></i>
                                                    +{{ number_format($employee['salary_difference'], 0) }}
                                                    (+{{ $employee['salary_change_percentage'] }}%)
                                                </span>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted">القسم:</small>
                                            <div class="fw-bold" style="font-size: 0.85rem;">{{ $employee['month2_department'] }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- كروت نقص الراتب -->
            @if(count($groupedData['نقص']) > 0)
            <div class="col-12 mb-4 card-section" data-type="نقص">
                <div class="card border-secondary shadow-sm">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-arrow-down me-2"></i>
                            نقص الرواتب
                            <span class="badge bg-light text-dark ms-2">{{ count($groupedData['نقص']) }}</span>
                        </h6>
                        <button class="btn btn-sm btn-light" onclick="toggleSection('نقص')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body p-3" id="section-نقص">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                            @foreach($groupedData['نقص'] as $employee)
                            <div class="col">
                                <div class="card h-100 border-secondary border-1">
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-secondary mb-2" style="font-size: 0.9rem;">
                                            <i class="fas fa-user-edit me-1"></i>
                                            {{ $employee['employee_name'] }}
                                        </h6>
                                        <div class="salary-comparison">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="text-muted">القديم:</small>
                                                <small class="fw-bold text-muted">
                                                    {{ number_format($employee['month1_base_salary'], 0) }}
                                                </small>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="text-muted">الجديد:</small>
                                                <small class="fw-bold text-danger">
                                                    {{ number_format($employee['month2_base_salary'], 0) }}
                                                </small>
                                            </div>
                                            <div class="progress mb-2" style="height: 6px;">
                                                <div class="progress-bar bg-danger" 
                                                     style="width: {{ min(100, ($employee['month2_base_salary'] / $employee['month1_base_salary']) * 100) }}%"></div>
                                            </div>
                                            <div class="text-center">
                                                <span class="badge bg-danger" style="font-size: 0.75rem;">
                                                    <i class="fas fa-arrow-down me-1"></i>
                                                    {{ number_format($employee['salary_difference'], 0) }}
                                                    ({{ $employee['salary_change_percentage'] }}%)
                                                </span>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted">القسم:</small>
                                            <div class="fw-bold" style="font-size: 0.85rem;">{{ $employee['month2_department'] }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- كروت تغيير القسم -->
            @if(count($groupedData['تغيير قسم']) > 0)
            <div class="col-12 mb-4 card-section" data-type="تغيير قسم">
                <div class="card border-primary shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-sitemap me-2"></i>
                            تغيير الأقسام
                            <span class="badge bg-light text-dark ms-2">{{ count($groupedData['تغيير قسم']) }}</span>
                        </h6>
                        <button class="btn btn-sm btn-light" onclick="toggleSection('تغيير قسم')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body p-3" id="section-تغيير قسم">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                            @foreach($groupedData['تغيير قسم'] as $employee)
                            <div class="col">
                                <div class="card h-100 border-primary border-1">
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-primary mb-2" style="font-size: 0.9rem;">
                                            <i class="fas fa-user-cog me-1"></i>
                                            {{ $employee['employee_name'] }}
                                        </h6>
                                        <div class="department-change">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="card bg-light h-100">
                                                        <div class="card-body p-2">
                                                            <small class="text-muted d-block mb-1">القسم القديم:</small>
                                                            <div class="fw-bold" style="font-size: 0.85rem;">{{ $employee['month1_department'] }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="card bg-light h-100">
                                                        <div class="card-body p-2">
                                                            <small class="text-muted d-block mb-1">القسم الجديد:</small>
                                                            <div class="fw-bold text-primary" style="font-size: 0.85rem;">{{ $employee['month2_department'] }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-center mt-2">
                                                <span class="badge bg-primary" style="font-size: 0.75rem;">
                                                    <i class="fas fa-exchange-alt me-1"></i>
                                                    تغيير القسم
                                                </span>
                                                @if($employee['has_salary_change'])
                                                <span class="badge {{ $employee['salary_difference'] > 0 ? 'bg-success' : 'bg-danger' }} ms-1" style="font-size: 0.75rem;">
                                                    <i class="fas {{ $employee['salary_difference'] > 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i>
                                                    {{ $employee['salary_difference'] > 0 ? '+' : '' }}{{ number_format($employee['salary_difference'], 0) }}
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- أزرار الإجراءات -->
        <div class="card mt-4">
            <div class="card-body text-center">
                <button class="btn btn-primary me-2" onclick="printCompactCards()">
                    <i class="fas fa-print me-1"></i> طباعة التقرير
                </button>
               
                <button class="btn btn-info" onclick="expandAllSections()">
                    <i class="fas fa-expand me-1"></i> عرض الكل
                </button>
                <button class="btn btn-secondary ms-2" onclick="collapseAllSections()">
                    <i class="fas fa-compress me-1"></i> طي الكل
                </button>
            </div>
        </div>

    @elseif($selectedProjectId && $selectedMonth1 && $selectedMonth2)
        <!-- رسالة عندما لا توجد بيانات -->
        <div class="card mt-4">
            <div class="card-body text-center py-5">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <h3 class="text-success">لا توجد اختلافات!</h3>
                <p class="lead">جميع الموظفين في الشهر الثاني لهم نفس:</p>
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <i class="fas fa-money-bill-wave fa-2x text-success mb-2"></i>
                                <h6>الرواتب الأساسية</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <i class="fas fa-sitemap fa-2x text-success mb-2"></i>
                                <h6>القسم التابعين له</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                                <h6>الحالة (نشط/غير نشط)</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="mt-4 mb-0 text-muted">هذه نتيجة جيدة تعني عدم وجود تغييرات!</p>
            </div>
        </div>
    @elseif($selectedProjectId && $selectedMonth1 && !$month1IsApproved)
        <!-- رسالة خطأ -->
        <div class="alert alert-danger mt-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                <div>
                    <h5 class="mb-1">خطأ في الاختيار!</h5>
                    <p class="mb-0">الشهر المختار ليس معتمداً لهذا المشروع. يرجى اختيار شهر معتمد من القائمة.</p>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- JavaScript -->
<script>
// فلترة الكروت حسب النوع
document.querySelectorAll('[data-filter]').forEach(button => {
    button.addEventListener('click', function() {
        const filter = this.getAttribute('data-filter');
        
        document.querySelectorAll('[data-filter]').forEach(btn => {
            btn.classList.remove('active');
        });
        this.classList.add('active');
        
        document.querySelectorAll('.card-section').forEach(section => {
            if (filter === 'all' || section.getAttribute('data-type') === filter) {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }
        });
    });
});

// عرض/طي الأقسام
function toggleSection(type) {
    const section = document.getElementById(`section-${type}`);
    const button = document.querySelector(`[onclick="toggleSection('${type}')"] i`);
    
    if (section.style.display === 'none') {
        section.style.display = 'block';
        button.className = 'fas fa-chevron-down';
    } else {
        section.style.display = 'none';
        button.className = 'fas fa-chevron-up';
    }
}

// عرض جميع الأقسام
function expandAllSections() {
    document.querySelectorAll('[id^="section-"]').forEach(section => {
        section.style.display = 'block';
    });
    document.querySelectorAll('[onclick^="toggleSection"] i').forEach(icon => {
        icon.className = 'fas fa-chevron-down';
    });
}

// طي جميع الأقسام
function collapseAllSections() {
    document.querySelectorAll('[id^="section-"]').forEach(section => {
        section.style.display = 'none';
    });
    document.querySelectorAll('[onclick^="toggleSection"] i').forEach(icon => {
        icon.className = 'fas fa-chevron-up';
    });
}



// تحديث الحقول عند تغيير المشروع
document.getElementById('projectSelect').addEventListener('change', function() {
    document.getElementById('month1Select').disabled = !this.value;
    document.getElementById('month2Select').disabled = true;
    document.querySelector('button[type="submit"]').disabled = true;
});

// ⭐⭐⭐ دالة الطباعة المحسنة
function printCompactCards() {
    const projectName = "{{ $project->name ?? '' }}";
    const month1Title = "{{ isset($selectedMonth1) ? \Carbon\Carbon::parse($selectedMonth1)->translatedFormat('F Y') : '' }}";
    const month2Title = "{{ isset($selectedMonth2) ? \Carbon\Carbon::parse($selectedMonth2)->translatedFormat('F Y') : '' }}";
    
    let printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>مقارنة شهرين - ${projectName}</title>
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600&display=swap');
                * { font-family: 'Cairo', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
                body { margin: 5mm; color: #333; font-size: 8pt; line-height: 1.1; }
                
                .print-header { text-align: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid #007bff; }
                .print-header h1 { color: #2c3e50; margin: 3px 0; font-size: 14pt; }
                .print-header h3 { color: #34495e; margin: 2px 0; font-size: 10pt; }
                .print-header p { margin: 1px 0; font-size: 7pt; }
                
                .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 3px; margin: 8px 0; font-size: 6.5pt; }
                .stat-box { text-align: center; padding: 4px; border-radius: 3px; background: #f8f9fa; }
                .stat-value { display: block; font-weight: bold; font-size: 9pt; }
                
                /* ⭐⭐ كروت مضغوطة - 4 في السطر */
                .cards-section { margin: 12px 0; break-inside: avoid; }
                .section-header { padding: 5px 8px; color: white; font-size: 7.5pt; font-weight: bold; border-radius: 3px; margin-bottom: 6px; }
                
                .cards-grid { 
                    display: grid; 
                    grid-template-columns: repeat(4, 1fr); 
                    gap: 5px; 
                    margin-bottom: 8px;
                }
                
                .compact-card { 
                    border: 0.5px solid #dee2e6; 
                    border-radius: 4px; 
                    overflow: hidden;
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
                
                .card-title { font-weight: 600; font-size: 7pt; padding: 4px 6px; text-align: right; }
                .card-details { padding: 4px 6px; font-size: 6.5pt; }
                .detail-row { display: flex; justify-content: space-between; margin-bottom: 2px; }
                .detail-label { color: #6c757d; }
                .detail-value { font-weight: 500; }
                
                /* ⭐⭐ موظفين غير نشطين - 6 في السطر */
                .inactive-grid { 
                    display: grid; 
                    grid-template-columns: repeat(6, 1fr); 
                    gap: 3px; 
                    margin-bottom: 6px;
                }
                
                .inactive-card { 
                    border: 0.5px solid #dc3545; 
                    border-radius: 3px; 
                    padding: 3px 4px; 
                    background: #f8d7da;
                    break-inside: avoid;
                }
                
                .inactive-name { font-weight: 600; font-size: 6.5pt; color: #721c24; text-align: center; }
                .inactive-dept { font-size: 6pt; color: #856404; text-align: center; }
                
                /* ⭐⭐ ألوان حسب النوع */
                .header-new { background: linear-gradient(135deg, #28a745, #20c997); }
                .header-inactive { background: linear-gradient(135deg, #dc3545, #e83e8c); }
                .header-transfer { background: linear-gradient(135deg, #ffc107, #ffca2c); color: #212529; }
                .header-increase { background: linear-gradient(135deg, #17a2b8, #0dcaf0); }
                .header-decrease { background: linear-gradient(135deg, #6c757d, #495057); }
                .header-department { background: linear-gradient(135deg, #007bff, #6610f2); }
                
                .card-new { border-color: #28a745; }
                .card-transfer { border-color: #ffc107; }
                .card-increase { border-color: #17a2b8; }
                .card-decrease { border-color: #6c757d; }
                .card-department { border-color: #007bff; }
                
                .footer { 
                    text-align: center; 
                    margin-top: 15px; 
                    padding-top: 8px; 
                    border-top: 1px solid #dee2e6; 
                    font-size: 6pt; 
                    color: #6c757d; 
                }
                
                @media print {
                    @page { margin: 3mm; size: A4 portrait; }
                    body { margin: 0; font-size: 7.5pt; }
                    .cards-grid { grid-template-columns: repeat(4, 1fr) !important; gap: 4px !important; }
                    .inactive-grid { grid-template-columns: repeat(6, 1fr) !important; gap: 2px !important; }
                }
            </style>
        </head>
        <body>
            <div class="print-header">
                <h1>تقرير مقارنة شهرين</h1>
                <h3>${projectName}</h3>
                <p>${month1Title} ← ${month2Title}</p>
                <p>تاريخ الطباعة: ${new Date().toLocaleDateString('ar-SA', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <span class="stat-value" style="color: #007bff;">{{ count($comparisonData) ?? 0 }}</span>
                    <span>إجمالي المختلفين</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value" style="color: #28a745;">{{ $comparisonStats['new_employees'] ?? 0 }}</span>
                    <span>جدد</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value" style="color: #dc3545;">{{ $comparisonStats['inactive_employees'] ?? 0 }}</span>
                    <span>غير نشطين</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value" style="color: #ffc107;">{{ $comparisonStats['transferred_employees'] ?? 0 }}</span>
                    <span>منقولين</span>
                </div>
            </div>
    `;
    
    @php
        if(isset($groupedData)) {
            foreach($groupedData as $type => $employees) {
                if(count($employees) > 0) {
                    // تحديد لون الهيدر حسب النوع
                    $headerClass = '';
                    $cardClass = '';
                    
                    if ($type == 'جديد') {
                        $headerClass = 'header-new';
                        $cardClass = 'card-new';
                    } elseif ($type == 'غير نشط') {
                        $headerClass = 'header-inactive';
                    } elseif ($type == 'انتقل') {
                        $headerClass = 'header-transfer';
                        $cardClass = 'card-transfer';
                    } elseif ($type == 'زيادة') {
                        $headerClass = 'header-increase';
                        $cardClass = 'card-increase';
                    } elseif ($type == 'نقص') {
                        $headerClass = 'header-decrease';
                        $cardClass = 'card-decrease';
                    } elseif ($type == 'تغيير قسم') {
                        $headerClass = 'header-department';
                        $cardClass = 'card-department';
                    }
                    
                    echo "printContent += `<div class='cards-section'>";
                    
                    // هيدر القسم
                    echo "<div class='section-header {$headerClass}'>{$type} (" . count($employees) . ")</div>";
                    
                    // ⭐⭐ عرض خاص للموظفين غير النشطين (6 في السطر)
                    if ($type == 'غير نشط') {
                        echo "<div class='inactive-grid'>";
                        foreach($employees as $employee) {
                            $name = htmlspecialchars($employee['employee_name'], ENT_QUOTES, 'UTF-8');
                            $dept = htmlspecialchars($employee['month1_department'], ENT_QUOTES, 'UTF-8');
                            echo "
                                <div class='inactive-card'>
                                    <div class='inactive-name'>{$name}</div>
                                    <div class='inactive-dept'>{$dept}</div>
                                </div>
                            ";
                        }
                        echo "</div>";
                    } else {
                        // ⭐⭐ عرض باقي الأنواع (4 في السطر)
                        echo "<div class='cards-grid'>";
                        foreach($employees as $employee) {
                            $name = htmlspecialchars($employee['employee_name'], ENT_QUOTES, 'UTF-8');
                            $dept1 = htmlspecialchars($employee['month1_department'], ENT_QUOTES, 'UTF-8');
                            $dept2 = htmlspecialchars($employee['month2_department'], ENT_QUOTES, 'UTF-8');
                            $salary1 = number_format($employee['month1_base_salary'], 0);
                            $salary2 = number_format($employee['month2_base_salary'], 0);
                            $currency = $employee['currency'];
                            
                            // الفرق في الراتب
                            $diffClass = '';
                            $diffIcon = '';
                            $diffText = '';
                            $percentage = '';
                            
                            if ($employee['has_salary_change'] ?? false) {
                                $diff = $employee['salary_difference'];
                                $percentage = $employee['salary_change_percentage'];
                                
                                if ($diff > 0) {
                                    $diffClass = 'text-success';
                                    $diffIcon = '↑';
                                    $diffText = '+' . number_format($diff, 0);
                                } else {
                                    $diffClass = 'text-danger';
                                    $diffIcon = '↓';
                                    $diffText = number_format($diff, 0);
                                }
                            }
                            
                            echo "<div class='compact-card {$cardClass}'>";
                            echo "<div class='card-title'>{$name}</div>";
                            echo "<div class='card-details'>";
                            
                            if ($type == 'انتقل') {
                                $project1 = htmlspecialchars($employee['month1_project'], ENT_QUOTES, 'UTF-8');
                                $project2 = htmlspecialchars($employee['month2_project'], ENT_QUOTES, 'UTF-8');
                                echo "
                                    <div class='detail-row'>
                                        <span class='detail-label'>من:</span>
                                        <span class='detail-value'>{$project1}</span>
                                    </div>
                                    <div class='detail-row'>
                                        <span class='detail-label'>إلى:</span>
                                        <span class='detail-value'>{$project2}</span>
                                    </div>
                                    <div class='detail-row'>
                                        <span class='detail-label'>القسم:</span>
                                        <span class='detail-value'>{$dept2}</span>
                                    </div>
                                ";
                            } elseif ($type == 'زيادة' || $type == 'نقص') {
                                echo "
                                    <div class='detail-row'>
                                        <span class='detail-label'>الراتب القديم:</span>
                                        <span class='detail-value'>{$salary1} {$currency}</span>
                                    </div>
                                    <div class='detail-row'>
                                        <span class='detail-label'>الراتب الجديد:</span>
                                        <span class='detail-value'>{$salary2} {$currency}</span>
                                    </div>
                                ";
                            } elseif ($type == 'تغيير قسم') {
                                echo "
                                    <div class='detail-row'>
                                        <span class='detail-label'>القسم القديم:</span>
                                        <span class='detail-value'>{$dept1}</span>
                                    </div>
                                    <div class='detail-row'>
                                        <span class='detail-label'>القسم الجديد:</span>
                                        <span class='detail-value'>{$dept2}</span>
                                    </div>
                                ";
                            } else { // الجدد
                                echo "
                                    <div class='detail-row'>
                                        <span class='detail-label'>القسم:</span>
                                        <span class='detail-value'>{$dept2}</span>
                                    </div>
                                    <div class='detail-row'>
                                        <span class='detail-label'>الراتب:</span>
                                        <span class='detail-value'>{$salary2} {$currency}</span>
                                    </div>
                                ";
                            }
                            
                            // إضافة الفرق في الراتب إذا كان موجوداً
                            if (!empty($diffText)) {
                                echo "
                                    <div class='detail-row {$diffClass}'>
                                        <span class='detail-label'>الفرق:</span>
                                        <span class='detail-value'>{$diffIcon} {$diffText} ({$percentage}%)</span>
                                    </div>
                                ";
                            }
                            
                            echo "</div></div>";
                        }
                        echo "</div>";
                    }
                    
                    echo "</div>`;";
                }
            }
        }
    @endphp
    
    printContent += `
            <div class="footer">
                <p>© {{ date('Y') }} - نظام إدارة الرواتب | نسخة طباعة كروت مضغوطة</p>
                <p>تم إنشاء التقرير تلقائياً</p>
            </div>
            
            <script>
                window.onload = function() {
                    setTimeout(() => {
                        window.print();
                        setTimeout(() => window.close(), 300);
                    }, 200);
                };
            <\/script>
        </body>
        </html>
    `;
    
    const printWindow = window.open('', '_blank', 'width=900,height=650');
    printWindow.document.write(printContent);
    printWindow.document.close();
}
</script>

<style>
    /* تحسينات التصميم */
    .card { border-radius: 8px; overflow: hidden; }
    .card-header { border-radius: 8px 8px 0 0 !important; }
    .btn-group-lg .btn { border-radius: 6px; margin: 0 2px; }
    .badge { border-radius: 12px; padding: 4px 8px; font-weight: 500; }
    
    /* ألوان متدرجة */
    .bg-success { background: linear-gradient(135deg, #28a745, #20c997) !important; }
    .bg-danger { background: linear-gradient(135deg, #dc3545, #e83e8c) !important; }
    .bg-warning { background: linear-gradient(135deg, #ffc107, #ffca2c) !important; }
    .bg-info { background: linear-gradient(135deg, #17a2b8, #0dcaf0) !important; }
    .bg-primary { background: linear-gradient(135deg, #007bff, #6610f2) !important; }
    .bg-secondary { background: linear-gradient(135deg, #6c757d, #495057) !important; }
    .bg-dark { background: linear-gradient(135deg, #343a40, #212529) !important; }
    
    /* تحسينات الفلترة */
    .btn-outline-primary.active { background: #007bff !important; color: white !important; }
    .btn-outline-success.active { background: #28a745 !important; color: white !important; }
    .btn-outline-danger.active { background: #dc3545 !important; color: white !important; }
    .btn-outline-warning.active { background: #ffc107 !important; color: #212529 !important; }
    .btn-outline-info.active { background: #17a2b8 !important; color: white !important; }
    .btn-outline-secondary.active { background: #6c757d !important; color: white !important; }
    
    /* تحسينات الاستجابة */
    @media (max-width: 768px) {
        .btn-group-lg { flex-direction: column; }
        .btn-group-lg .btn { margin: 2px 0; }
        .row-cols-lg-4 { grid-template-columns: repeat(2, 1fr) !important; }
        .row-cols-lg-6 { grid-template-columns: repeat(3, 1fr) !important; }
    }
</style>
@endsection