
<div class="employees-section">
    <div class="row">
        <div class="col-md-12 mb-4 animated-element">
            <div class="dashboard-card h-100">
                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#monthSummaryCollapse" aria-expanded="true">
                    <span>ملخص {{ $months[$selectedMonth] }}</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="collapse show" id="monthSummaryCollapse">
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach([
                                ['value' => $employeeStats['new_this_month'] ?? 0, 'label' => 'تعيينات جديدة', 'icon' => 'user-plus', 'color' => 'success'],
                                ['value' => $employeeStats['left_this_month'] ?? 0, 'label' => 'مغادرون', 'icon' => 'user-minus', 'color' => 'warning'],
                                ['value' => $consecutiveAbsenceStats['count'] ?? 0, 'label' => 'غيابات متصلة 3+ أيام', 'icon' => 'user-clock', 'color' => 'danger'],
                                ['value' => $cumulativePenaltyStats['count'] ?? 0, 'label' => 'تأخير 3+ أيام', 'icon' => 'money-bill-wave', 'color' => 'info']
                            ] as $stat)
                            <div class="col-6 col-lg-3 animated-element">
                                <div class="month-tile month-tile-{{ $stat['color'] }}">
                                    <i class="fas fa-{{ $stat['icon'] }} fa-2x mb-2"></i>
                                    <div class="h5 mb-1">{{ $stat['value'] }} موظف</div>
                                    <small>{{ $stat['label'] }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4 animated-element">
            <div class="dashboard-card h-100">
                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#projectDistributionCollapse" aria-expanded="true">
                    <span>توزيع الموظفين على المشاريع</span>
                    <span class="badge bg-light text-dark">{{ $projectStats['total_projects'] ?? 0 }} مشروع</span>
                </div>
                <div class="collapse show" id="projectDistributionCollapse">
                    <div class="card-body">
                        @if(!empty($projectStats['employees_by_project']))
                            @php $total = $employeeStats['total'] ?: 1; @endphp
                            <div class="row">
                                @foreach(array_chunk($projectStats['employees_by_project'], ceil(count($projectStats['employees_by_project']) / 2), true) as $chunk)
                                    <div class="col-md-6">
                                        @foreach($chunk as $name => $count)
                                            <div class="mb-3 animated-element">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="fw-bold">{{ $name }}</span>
                                                    <span class="badge bg-primary">{{ $count }} موظف</span>
                                                </div>
                                                <div class="progress-bar-custom">
                                                    <div class="progress-fill" style="width: 0%; background: linear-gradient(90deg, #43e97b, #38f9d7);"
                                                         data-width="{{ ($count/$total)*100 }}"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-project-diagram fa-2x text-muted mb-2"></i>
                                <p class="text-muted">لا توجد بيانات للعرض</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
        
        
    

    <!-- قسم الجنسيات وسكن الشركة -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#nationalityCollapse" aria-expanded="true">
                    <i class="fas fa-globe me-2"></i>🌍 توزيع الموظفين حسب الجنسية
                    <i class="fas fa-chevron-down ms-2 transition-transform"></i>
                </div>
                <div class="collapse show" id="nationalityCollapse">
                    <div class="card-body">
                        @if(!empty($nationalityStats['stats']))
                            <div class="text-center mb-4">
                                <div class="d-inline-block position-relative">
                                    <canvas id="nationalityChartStandalone" width="200" height="200"></canvas>
                                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                                        <div class="h4 fw-bold text-primary mb-0">{{ $nationalityStats['unique_nationalities'] ?? 0 }}</div>
                                        <small class="text-muted">جنسية</small>
                                    </div>
                                </div>
                            </div>

                            <div class="list-group list-group-flush">
                                @foreach($nationalityStats['stats'] as $nationality => $data)
                                    @php
                                        $displayNationality = $nationality ?: 'غير محدد الجنسية';

                                        $flag = config('nationalities.'.$displayNationality)
                                            ?? ($displayNationality === 'غير محدد الجنسية' ? '❓' : '🌍');
                                    @endphp

                                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 animated-element">
                                        <div class="d-flex align-items-center">
                                            <span class="me-3 fs-5" style="font-family: 'Segoe UI Emoji', 'Apple Color Emoji', 'Arial', sans-serif;">{{ $flag }}</span>
                                            <span class="fw-bold">{{ $displayNationality }}</span>
                                        </div>
                                        <div class="text-primary fw-bold">
                                            {{ $data['count'] }} <small class="text-muted">({{ $data['percentage'] }}%)</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-globe fa-2x text-muted mb-2"></i>
                                <p class="text-muted">لا توجد بيانات حول الجنسيات</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#housingCollapse" aria-expanded="true">
                    <i class="fas fa-home me-2"></i>🏠 سكن الموظفين
                    <i class="fas fa-chevron-down ms-2 transition-transform"></i>
                </div>
                <div class="collapse show" id="housingCollapse">
                    <div class="card-body">
                       
                        @if(!empty($housingStats['stats']))
                            <div class="text-center mb-4">
                                <div class="d-inline-block position-relative">
                                    <canvas id="housingChart" width="200" height="200"></canvas>
                                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                                        <div class="h4 fw-bold text-primary mb-0">{{ $housingStats['total_active_employees'] ?? $employeeStats['active'] ?? 0 }}</div>
                                        <small class="text-muted">إجمالي النشطين</small>
                                    </div>
                                </div>
                            </div>

                            <!-- ملخص الإحصائيات -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="alert alert-info py-2">
                                        <div class="row text-center">
                                            <div class="col-md-4 border-end">
                                                <div class="fw-bold text-primary">{{ $housingStats['total_in_company_housing'] ?? 0 }}</div>
                                                <small>في سكن الشركة</small>
                                            </div>
                                            <div class="col-md-4 border-end">
                                                <div class="fw-bold text-warning">{{ $housingStats['total_outside'] ?? 0 }}</div>
                                                <small>خارج سكن الشركة</small>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="fw-bold text-danger">{{ $housingStats['employees_without_address'] ?? 0 }}</div>
                                                <small>بدون عنوان</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="list-group list-group-flush">
                                @php
                                    // قائمة مواقع سكن الشركة الرسمية
                                    $companyHousingLocations = [
                                        'فيلا بلعون',
                                        'فيلا شيل كارفور',
                                        'فيلا طابلينو',
                                        'موقع مخيم الشركة 55 قنفودة',
                                        'القوارشة - حي اكس فورد'
                                    ];
                                @endphp

                                @foreach($companyHousingLocations as $location)
                                    @if(isset($housingStats['stats'][$location]) && $housingStats['stats'][$location] > 0)
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 animated-element">
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-success me-3">{{ $housingStats['stats'][$location] }}</span>
                                                <span class="fw-bold">{{ $location }}</span>
                                            </div>
                                            <div class="text-success fw-bold">
                                                {{ $housingStats['stats'][$location] }}
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                                @if(isset($housingStats['stats']['خارج سكن الشركة']) && $housingStats['stats']['خارج سكن الشركة'] > 0)
                                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 animated-element bg-light">
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-warning me-3">{{ $housingStats['stats']['خارج سكن الشركة'] }}</span>
                                            <span class="fw-bold text-dark">خارج سكن الشركة</span>
                                        </div>
                                        <div class="text-warning fw-bold">
                                            {{ $housingStats['stats']['خارج سكن الشركة'] }}
                                        </div>
                                    </div>
                                @endif

                                <!-- إضافة قسم الموظفين بدون عنوان سكن -->
                                @if(isset($housingStats['employees_without_address']) && $housingStats['employees_without_address'] > 0)
                                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 animated-element bg-danger bg-opacity-10">
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-danger me-3">{{ $housingStats['employees_without_address'] }}</span>
                                            <span class="fw-bold text-danger">بدون عنوان سكن</span>
                                        </div>
                                        <div class="text-danger fw-bold">
                                            {{ $housingStats['employees_without_address'] }}
                                            <small class="text-muted ms-2">({{ number_format(($housingStats['employees_without_address'] / $housingStats['total_active_employees']) * 100, 1) }}%)</small>
                                        </div>
                                    </div>
                                @endif

                                <!-- إجمالي الموظفين النشطين -->
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 animated-element bg-primary bg-opacity-10 mt-3">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary me-3">{{ $housingStats['total_active_employees'] ?? $employeeStats['active'] ?? 0 }}</span>
                                        <span class="fw-bold text-primary">إجمالي الموظفين النشطين</span>
                                    </div>
                                    <div class="text-primary fw-bold">
                                        {{ $housingStats['total_active_employees'] ?? $employeeStats['active'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-home fa-2x text-muted mb-2"></i>
                                <p class="text-muted">لا توجد بيانات حول سكن الموظفين</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="row mb-2">
    <!-- عقود السكن -->
    <div class="col-md-5 mb-2">
        <div class="dashboard-card h-100">
            <a href="{{ route('housing.index') }}" class="text-decoration-none">
                <div class="card-header bg-gradient-housing py-4 hover-effect">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-home me-2"></i>
                            <h6 class="mb-0 fw-bold text-dark">🏠 عقود السكن</h6>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success">{{ $housingContractsStats['active_contracts'] ?? 0 }} نشطة</span>
                            @if(($housingContractsStats['expiring_soon'] ?? 0) > 0)
                            <span class="badge bg-warning">{{ $housingContractsStats['expiring_soon'] ?? 0 }} قريبة</span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
            
            <div class="card-body p-1">
                @if(isset($housingContractsStats['total_contracts']) && $housingContractsStats['total_contracts'] > 0)
                
                @php
                    $expiringHousing = array_filter($housingContractsStats['active_contracts_list'] ?? [], function($contract) {
                        return $contract['is_expiring_soon'];
                    });
                @endphp

                @if(count($expiringHousing) > 0)
                <!-- تنبيه العقود القريبة -->
                <div class="alert alert-warning mb-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>
                            <strong>عقود سكن قريبة من الانتهاء</strong>
                            <div class="mt-0">
                                @foreach($expiringHousing as $contract)
                                <span class="badge bg-danger me-1 mb-1">
                                    {{ $contract['name'] }} ({{ $contract['days_remaining'] }} يوم)
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- رسالة إذا لا توجد عقود قريبة -->
                <div class="text-center py-3">
                    <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                    <h6 class="text-success mb-1">جميع عقود السكن سارية</h6>
                    <p class="text-muted mb-0">يوجد {{ $housingContractsStats['active_contracts'] ?? 0 }} عقد سكن نشط</p>
                    <p class="text-muted fs-3">ولا توجد عقود قريبة من الانتهاء</p>
                </div>
                @endif

                <!-- ملخص بسيط لجميع العقود -->
                <div class="simple-summary mt-1 pt-1 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="fw-bold text-muted">ملخص العقود:</small>
                        <span class="badge bg-light text-dark">{{ $housingContractsStats['active_contracts'] ?? 0 }} عقد</span>
                    </div>
                    <div class="summary-list">
                        @foreach($housingContractsStats['active_contracts_list'] ?? [] as $contract)
                        <div class="summary-item">
                            <i class="fas fa-building me-2 fs-4"></i>
                            <span class="fw-bold">عقد أيجار {{ $contract['name'] }}</span>
                            <small class="text-muted ms-4">ينتهي في =>  {{ $contract['end_date'] }}</small>
                        </div>
                        @endforeach
                    </div>
                </div>

                @else
                <div class="text-center py-4">
                    <i class="fas fa-home fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">لا توجد عقود سكن مسجلة</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- عقود الحافلات - تصميم مشابه للسكن -->
    <div class="col-md-7 mb-0">
        <div class="dashboard-card h-95">
            <a href="{{ route('buses.index') }}" class="text-decoration-none">
                <div class="card-header bg-gradient-bus py-4 hover-effect">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-bus me-2"></i>
                            <h6 class="mb-0 fw-bold text-dark">🚌 عقود الحافلات</h6>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success">{{ $busContractsStats['active_contracts'] ?? 0 }} نشطة</span>
                            @if(($busContractsStats['expiring_soon'] ?? 0) > 0)
                            <span class="badge bg-warning">{{ $busContractsStats['expiring_soon'] ?? 0 }} قريبة</span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
            
            <div class="card-body p-1">
                @if(isset($busContractsStats['total_contracts']) && $busContractsStats['total_contracts'] > 0)
                
                @php
                    $expiringBuses = array_filter($busContractsStats['active_contracts_list'] ?? [], function($contract) {
                        return $contract['is_expiring_soon'];
                    });
                @endphp

                @if(count($expiringBuses) > 0)
                <!-- تنبيه العقود القريبة - يظهر الرقم فقط -->
                <div class="alert alert-warning mb-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>
                            <strong>عقود حافلات قريبة من الانتهاء</strong>
                            
                                <span class="badge bg-danger fs-6 p-1">
                                    {{ count($expiringBuses) }} عقود حافلات قريبة من الانتهاء
                                </span>
                            
                        </div>
                    </div>
                </div>
                @else
                <!-- رسالة إذا لا توجد عقود قريبة - مشابه للسكن -->
                <div class="text-center py-3">
                    <i class="fas fa-check-circle text-success fa-2x mb-0"></i>
                    <h6 class="text-success mb-1">جميع عقود الحافلات سارية</h6>
                    <p class="text-muted mb-0">يوجد {{ $busContractsStats['active_contracts'] ?? 0 }} عقد حافلات نشط</p>
                    <p class="text-muted fs-3">ولا توجد عقود قريبة من الانتهاء</p>
                </div>
                @endif

                <!-- ملخص بسيط لجميع العقود - مشابه للسكن -->
                <div class="simple-summary mt-1 pt-1 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-0">
                        <small class="fw-bold text-muted">ملخص العقود:</small>
                        <span class="badge bg-light text-dark">{{ $busContractsStats['active_contracts'] ?? 0 }} عقد</span>
                    </div>
                    <div class="summary-list">
                        @foreach($busContractsStats['active_contracts_list'] ?? [] as $contract)
                        <div class="summary-item">
                            <i class="fas fa-bus me-2 fs-4"></i>
                            <span class="fw-bold">عقد حافلة {{ $contract['name'] }}</span>
                            <small class="text-muted ms-4">ينتهي في =>  {{ $contract['end_date'] }}</small>
                        </div>
                        @endforeach
                    </div>
                </div>

<!-- توزيع الحافلات على المشاريع -->
@if(count($busContractsStats['projects_distribution'] ?? []) > 0)
<div class="distribution-section mt-3 pt-2 border-top">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <small class="fw-bold text-danger">
            <i class="fas fa-bus me-1"></i> توزيع الحافلات على المشاريع:
        </small>
        <span class="badge bg-light text-dark">
            {{ array_sum(array_column($busContractsStats['projects_distribution'], 'bus_count')) }} حافلة
        </span>
    </div>

    <div class="distribution-grid">
        @foreach($busContractsStats['projects_distribution'] as $project)
        <div class="distribution-item">
            <i class="fas fa-project-diagram text-primary"></i>
            <span class="project-name text-truncate">{{ $project['project_name'] }}</span>
            <span class="bus-count badge bg-secondary">{{ $project['bus_count'] }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif


                @else
                <div class="text-center py-4">
                    <i class="fas fa-bus fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">لا توجد عقود حافلات مسجلة</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* تنسيقات مبسطة */
.bg-gradient-housing {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.bg-gradient-bus {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
}

/* الملخص البسيط */
.simple-summary {
    font-size: 0.95rem;
}



.summary-item {
    padding: 0.3rem 0.5rem;
    border-bottom: 1px solid #f5f5f5;
    display: flex;
    align-items: center;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item .fw-bold {
    font-size: 0.85rem;
}

.summary-item .text-muted {
    font-size: 0.80rem;
}

/* توزيع المشاريع */
.distribution-section {
    font-size: 0.80rem;
}

.section-subtitle {
    font-size: 0.9rem;
    color: var(--primary);
    font-weight: 600;
}

.distribution-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 0.5rem;
}

.distribution-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}

.project-name {
    font-weight: 500;
    color: var(--dark);
    font-size: 0.8rem;
}

.bus-count {
    background: var(--primary);
    color: white;
    padding: 0.2rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* تحسينات عامة */
.card-header h6 {
    font-size: 0.95rem;
}

.card-header .badge {
    font-size: 0.75rem;
    padding: 0.3rem 0.6rem;
}

.employees-section .text-muted.fs-3,
.employees-section .text-muted.fs-4 {
    font-size: 0.85rem !important;
}

/* شريط التمرير المخصص */
.summary-list::-webkit-scrollbar {
    width: 3px;
}

.summary-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.summary-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.summary-list::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.vehicle-head-link {
    display: flex !important;
    width: 100%;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    color: inherit !important;
    text-decoration: none;
}
.month-tile-gold { background: linear-gradient(160deg, #d4a856, #8d6a24); }
.month-tile-slate { background: linear-gradient(160deg, #4b5563, #1f2937); }
.vehicle-chart-wrap { position: relative; width: 180px; height: 180px; margin: 0 auto; }
.vehicle-chart-wrap canvas { width: 180px !important; height: 180px !important; }

/* تنسيقات للطباعة */
@media print {
    .employees-section .dashboard-card {
        break-inside: avoid;
        page-break-inside: avoid;
    }
    .employees-section .card-header {
        background: #d4a856 !important;
        color: #fff !important;
    }
}
</style>
    <!-- قسم عقود العمل والمركبات -->
    <div class="row mb-4">
        
<!-- تقرير السيارات والأليات - محسن بإضافة المشاريع والمواقع -->
<div class="col-12 mb-4">
    <div class="dashboard-card">
        <div class="card-header">
            <a href="{{ route('vehicle-assignments.index') }}" class="vehicle-head-link">
                <span><i class="fas fa-car-alt me-2"></i> تقرير السيارات والآليات</span>
                <span class="badge bg-light text-dark">{{ $vehicleStats['total_vehicles'] ?? 0 }} سيارة</span>
            </a>
        </div>
        <div class="card-body">
            @if(isset($vehicleStats['total_vehicles']) && $vehicleStats['total_vehicles'] > 0)
            @php
                $vehicleTotal = max(1, (int) ($vehicleStats['total_vehicles'] ?? 1));
                $projectVehicleMax = 1;
                foreach (($projectVehiclesStats['projects'] ?? []) as $projectRow) {
                    $projectVehicleMax = max($projectVehicleMax, (int) $projectRow->active_vehicles_count);
                }
                $siteVehicleMax = 1;
                foreach (($projectVehiclesStats['sites'] ?? []) as $siteRow) {
                    $siteVehicleMax = max($siteVehicleMax, (int) $siteRow->active_vehicles_count);
                }
            @endphp
            <div class="row g-3 mb-4">
                @foreach([
                    ['value' => $vehicleStats['light_vehicles'] ?? 0, 'label' => 'عادية', 'icon' => 'car-side', 'color' => 'info'],
                    ['value' => $vehicleStats['pickup_vehicles'] ?? 0, 'label' => 'نقل', 'icon' => 'truck-pickup', 'color' => 'warning'],
                    ['value' => $vehicleStats['heavy_vehicles'] ?? 0, 'label' => 'ثقيلة', 'icon' => 'truck', 'color' => 'slate'],
                    ['value' => $vehicleStats['available_vehicles'] ?? 0, 'label' => 'بالمخزن', 'icon' => 'warehouse', 'color' => 'success'],
                    ['value' => $vehicleStats['assigned_vehicles'] ?? 0, 'label' => 'مع موظفين', 'icon' => 'user-check', 'color' => 'gold'],
                ] as $tile)
                <div class="col-6 col-lg">
                    <div class="month-tile month-tile-{{ $tile['color'] }}">
                        <i class="fas fa-{{ $tile['icon'] }} fa-lg mb-2"></i>
                        <div class="h4 mb-1">{{ $tile['value'] }}</div>
                        <small>{{ $tile['label'] }}</small>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="row align-items-start g-4">
                <div class="col-md-4 text-center">
                    <div class="vehicle-chart-wrap">
                        <canvas id="vehicleTypeChart"></canvas>
                    </div>
                    <div class="mt-2 text-muted">أنواع المركبات</div>
                    <div class="d-flex justify-content-between border-top mt-3 pt-3">
                        <span>أشخاص معهم سيارات</span>
                        <strong>{{ $vehicleStats['total_people_with_vehicles'] ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span>متأخرة في الاسترجاع</span>
                        <strong class="text-danger">{{ $vehicleStats['overdue_vehicles'] ?? 0 }}</strong>
                    </div>
                </div>
                <div class="col-md-8">
                    @if(count($vehicleStats['overdue_assignments'] ?? []) > 0)
                    <div class="mb-4">
                        <div class="fw-bold text-danger mb-2"><i class="fas fa-exclamation-triangle me-1"></i> متأخرة في الإرجاع</div>
                        @foreach(array_slice($vehicleStats['overdue_assignments'], 0, 4) as $assignment)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <div class="fw-bold">{{ $assignment['vehicle_name'] }}</div>
                                <small class="text-muted">{{ $assignment['employee_name'] }}</small>
                            </div>
                            <span class="badge bg-danger">+{{ $assignment['days_overdue'] }} يوم</span>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if(($projectVehiclesStats['total_projects_with_vehicles'] ?? 0) > 0)
                    <div class="fw-bold mb-3">المشاريع <span class="badge bg-light text-dark">{{ $projectVehiclesStats['total_projects_with_vehicles'] }}</span></div>
                    @foreach($projectVehiclesStats['projects'] as $project)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">{{ $project->name }}</span>
                            <span class="badge bg-primary">{{ $project->active_vehicles_count }} سيارة · {{ $project->employees_with_vehicles }} موظف</span>
                        </div>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: {{ ($project->active_vehicles_count / $projectVehicleMax) * 100 }}%; background: linear-gradient(90deg, #d4a856, #f5d89b);" data-width="{{ ($project->active_vehicles_count / $projectVehicleMax) * 100 }}"></div>
                        </div>
                    </div>
                    @endforeach
                    @endif

                    @if(($projectVehiclesStats['total_sites_with_vehicles'] ?? 0) > 0)
                    <div class="fw-bold mb-3 mt-4">المواقع <span class="badge bg-light text-dark">{{ $projectVehiclesStats['total_sites_with_vehicles'] }}</span></div>
                    @foreach($projectVehiclesStats['sites'] as $site)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">{{ $site->name }}</span>
                            <span class="badge bg-success">{{ $site->active_vehicles_count }} سيارة · {{ $site->board_members_with_vehicles }} موظف</span>
                        </div>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: {{ ($site->active_vehicles_count / $siteVehicleMax) * 100 }}%; background: linear-gradient(90deg, #0f9b6e, #7dcea0);" data-width="{{ ($site->active_vehicles_count / $siteVehicleMax) * 100 }}"></div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-car-alt fa-2x text-muted mb-2"></i>
                <p class="text-muted mb-0">لا توجد سيارات مسجلة</p>
            </div>
            @endif
        </div>
    </div>
</div>


    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل الرسوم المتحركة للعناصر عند التمرير
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                
                // تحريك أشرطة التقدم
                if (entry.target.querySelector('.progress-fill')) {
                    const progressFills = entry.target.querySelectorAll('.progress-fill');
                    progressFills.forEach((progressFill, index) => {
                        const width = progressFill.getAttribute('data-width');
                        setTimeout(() => {
                            progressFill.style.width = width + '%';
                        }, 300 + (index * 200));
                    });
                }
            }
        });
    }, { threshold: 0.1 });

    // مراقبة جميع العناصر المتحركة
    document.querySelectorAll('.animated-element').forEach(el => {
        observer.observe(el);
    });

    // إضافة تأثير السهم في الكولابس
    document.querySelectorAll('.card-header').forEach(header => {
        header.addEventListener('click', function() {
            const icon = this.querySelector('.fa-chevron-down');
            if (icon) {
                icon.classList.toggle('fa-rotate-180');
            }
        });
    });

    // دالة محسنة للألوان
    function getNationalityColor(nationality) {
        const colorMap = {
            'السودان': '#4361ee',
            'مصر': '#3a0ca3',
            'ليبيا': '#7209b7',
            'تشاد': '#f72585',
            'غير محدد الجنسية': '#4cc9f0',
            'نيجيريا': '#4895ef',
            'فلسطين': '#560bad',
            'سوريا': '#b5179e',
            'بنجلاديش': '#00b894'
        };
        
        return colorMap[nationality] || getRandomColor();
    }

    function getRandomColor() {
        const colors = ['#4361ee', '#3a0ca3', '#7209b7', '#f72585', '#4cc9f0', '#4895ef', '#560bad', '#b5179e', '#00b894', '#fdcb6e'];
        return colors[Math.floor(Math.random() * colors.length)];
    }

    // مخطط الجنسيات المستقل
    @if(!empty($nationalityStats['stats']))
    const nationalityData = [
        @foreach($nationalityStats['stats'] as $nationality => $data)
        {
            name: "{{ $nationality }}",
            value: {{ $data['count'] }},
            percentage: {{ $data['percentage'] }},
            color: getNationalityColor("{{ $nationality }}")
        },
        @endforeach
    ];

    const nationalityCtx = document.getElementById('nationalityChartStandalone');
    if (nationalityCtx) {
        new Chart(nationalityCtx, {
            type: 'doughnut',
            data: {
                labels: nationalityData.map(item => item.name),
                datasets: [{
                    data: nationalityData.map(item => item.value),
                    backgroundColor: nationalityData.map(item => item.color),
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const data = nationalityData[context.dataIndex];
                                return `${data.name}: ${data.value} موظف (${data.percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
    @endif

    // مخطط سكن الشركة
    @if(!empty($housingStats['stats']))
    const housingLabels = [];
    const housingValues = [];
    const housingColors = [];
    const housingDescriptions = [];

    housingLabels.push('في سكن الشركة');
    housingValues.push({{ $housingStats['total_in_company_housing'] ?? 0 }});
    housingColors.push('#4361ee');
    housingDescriptions.push('الموظفين المقيمين في سكن الشركة الرسمي');

    housingLabels.push('خارج سكن الشركة');
    housingValues.push({{ $housingStats['stats']['خارج سكن الشركة'] ?? 0 }});
    housingColors.push('#e17055');
    housingDescriptions.push('الموظفين المقيمين خارج سكن الشركة');

    @if(isset($housingStats['employees_without_address']) && $housingStats['employees_without_address'] > 0)
    housingLabels.push('بدون عنوان');
    housingValues.push({{ $housingStats['employees_without_address'] }});
    housingColors.push('#fdcb6e');
    housingDescriptions.push('موظفين نشطين بدون عنوان سكن مسجل');
    @endif

    const housingCtx = document.getElementById('housingChart');
    if (housingCtx) {
        new Chart(housingCtx, {
            type: 'doughnut',
            data: {
                labels: housingLabels,
                datasets: [{
                    data: housingValues,
                    backgroundColor: housingColors,
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label;
                                const value = context.raw;
                                const total = {{ $housingStats['total_active_employees'] ?? $employeeStats['active'] ?? 0 }};
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                const description = housingDescriptions[context.dataIndex];
                                return [
                                    `${label}: ${value} موظف`,
                                    `(${percentage}% من الإجمالي)`,
                                    description
                                ];
                            }
                        }
                    }
                }
            }
        });
    }
    @endif

    

    // مخطط السيارات
    // مخطط السيارات - محدث
@if(isset($vehicleStats) && ($vehicleStats['total_vehicles'] ?? 0) > 0)


// مخطط أنواع السيارات الجديد
const vehicleTypeCtx = document.getElementById('vehicleTypeChart');
if (vehicleTypeCtx) {
    new Chart(vehicleTypeCtx, {
        type: 'doughnut',
        data: {
            labels: ['عادية', 'نقل', 'ثقيلة'],
            datasets: [{
                data: [
                    {{ $vehicleStats['light_vehicles'] ?? 0 }},
                    {{ $vehicleStats['pickup_vehicles'] ?? 0 }},
                    {{ $vehicleStats['heavy_vehicles'] ?? 0 }}
                ],
                backgroundColor: ['#17a2b8', '#ffc107', '#6c757d'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label;
                            const value = context.raw;
                            const total = {{ $vehicleStats['total_vehicles'] ?? 1 }};
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}
@endif
});
</script>