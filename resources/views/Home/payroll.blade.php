<style>
    /* تنسيقات قسم المشاريع والمسميات الوظيفية - مدمجة مع الرواتب */
    .payroll-section .projects-overview-card,
    .payroll-section .job-titles-card {
        background: white;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        border: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        margin-bottom: 1.5rem;
        overflow: hidden;
        backdrop-filter: blur(10px);
    }
    
    .payroll-section .projects-overview-card:hover,
    .payroll-section .job-titles-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }
    
    .payroll-section .projects-header,
    .payroll-section .job-titles-header {
        background: linear-gradient(135deg, #d4a856 0%, #b88a33 100%);
        color: #1b1b1b;
        border: none;
        padding: 0.9rem 1.25rem;
        font-weight: 800;
        font-size: 1.05rem;
        cursor: pointer;
    }
    .payroll-section .job-titles-header span,
    .payroll-section .job-titles-header i,
    .payroll-section .projects-header span,
    .payroll-section .projects-header i {
        color: #1b1b1b;
    }
    
    .payroll-section .projects-header:hover,
    .payroll-section .job-titles-header:hover {
        background: linear-gradient(135deg, var(--secondary), var(--primary));
    }
    
    .payroll-section .animated-element {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    
    .payroll-section .animated-element.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    .payroll-section .mini-chart-container {
        position: relative;
        height: 120px;
        width: 120px;
        margin: 0 auto;
    }
    
    .payroll-section .list-group-item {
        border: none;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding: 1rem 0;
        transition: all 0.3s ease;
    }
    
    .payroll-section .list-group-item:hover {
        background-color: rgba(0, 0, 0, 0.02);
        transform: translateX(5px);
    }
    
    .payroll-section .list-group-item:last-child {
        border-bottom: none;
    }
    
    .payroll-section .project-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-weight: 600;
    }
    
    

    /* تنسيقات قسم الرواتب الأساسية */
    .payroll-section .stat-card {
        text-align: center;
        padding: 2rem 1rem;
        position: relative;
        border-radius: 15px;
        background: linear-gradient(135deg, #B8D8E6 0%, #D9CFF1 100%);
        color: #2D3748;
        margin: 0.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
    }

    .payroll-section .stat-card:nth-child(2) {
        background: linear-gradient(135deg, #F5D5E1 0%, #F8C6D1 100%);
    }

    .payroll-section .stat-card:nth-child(3) {
        background: linear-gradient(135deg, #C8E9DD 0%, #A8DBC6 100%);
    }

    .payroll-section .stat-card:nth-child(4) {
        background: linear-gradient(135deg, #F8E2D0 0%, #F5D0B5 100%);
    }

    .payroll-section .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        opacity: 0.8;
        filter: drop-shadow(1px 1px 2px rgba(0,0,0,0.1));
    }

    .payroll-section .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        color: #2D3748;
    }

    .payroll-section .stat-label {
        font-size: 0.9rem;
        opacity: 0.8;
        font-weight: 500;
        color: #4A5568;
    }

    .payroll-section .project-card {
        background: linear-gradient(135deg, #B8D8E6 0%, #D9CFF1 100%);
        color: #2D3748;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        backdrop-filter: blur(5px);
    }

    .payroll-section .dashboard-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        overflow: hidden;
        backdrop-filter: blur(10px);
    }

    .payroll-section .card-header {
        color: white;
        padding: 1.5rem 2rem;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .payroll-section .progress-bar-custom {
        height: 10px;
        border-radius: 8px;
        background: linear-gradient(135deg, #f0f5fa, #f8fafc);
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
    }

    .payroll-section .progress-fill {
        height: 100%;
        border-radius: 8px;
        transition: width 1.5s ease;
        background: linear-gradient(90deg, #8A9BC9, #9A7BB0);
    }

    .payroll-section .floating {
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    /* تنسيق جديد لعرض المشاريع جنب بعض */
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    @media (max-width: 768px) {
        .projects-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        .payroll-section {
            break-inside: auto;
        }
        .payroll-section .row {
            display: flex !important;
            flex-wrap: wrap !important;
        }
        .payroll-section .col-lg-6 {
            width: 50% !important;
            max-width: 50% !important;
            flex: 0 0 50% !important;
        }
        .payroll-section .dashboard-card,
        .payroll-section .project-card,
        .payroll-section .stat-card {
            break-inside: avoid;
            color: #1b1b1b !important;
            border: 1px solid #d0d5dd !important;
        }
        .payroll-section .card-header,
        .payroll-section .projects-header,
        .payroll-section .job-titles-header {
            background: #d4a856 !important;
            color: #fff !important;
            break-after: avoid;
        }
        .projects-grid {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
        }
        .payroll-section canvas {
            max-height: 120px !important;
            max-width: 120px !important;
        }
    }
</style>

<div class="payroll-section">
    @if($payrollStats['has_data'])
    <!-- البطاقة الرئيسية للرواتب -->
    <div class="dashboard-card payroll-main-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-money-bill-wave me-2"></i>
                📊 إحصائيات الرواتب - {{ $months[$selectedMonth] }} {{ $selectedYear }}
            </div>
            <span class="badge bg-light text-dark">{{ count($payrollStats['projects_payroll']) }} مشروع</span>
        </div>

        <div class="card-body">
            <!-- الإحصائيات الرئيسية -->
            <!-- الإحصائيات الرئيسية -->
<div class="row mb-4 payroll-stats-row">
    <div class="col-12">
        <div class="row">
            @foreach([
                [
                    'label' => 'إجمالي الرواتب', 
                    'icon' => 'money-bill-wave',
                    'lyd_value' => $payrollStats['lyd']['total_payroll'],
                    'usd_value' => $payrollStats['usd']['total_payroll']
                ],
                [
                    'label' => 'إجمالي المكافآت', 
                    'icon' => 'gift',
                    'lyd_value' => $payrollStats['lyd']['total_bonuses'],
                    'usd_value' => $payrollStats['usd']['total_bonuses']
                ],
                [
                    'label' => 'إجمالي الخصومات', 
                    'icon' => 'file-invoice-dollar',
                    'lyd_value' => $payrollStats['lyd']['total_penalties'],
                    'usd_value' => $payrollStats['usd']['total_penalties']
                ],
                ['value' => $payrollStats['excluded_employees'], 'label' => 'موظفون مستبعدون', 'icon' => 'user-check']
            ] as $stat)
            <div class="col-xl-3 col-md-4 col-sm-6 mb-3 animated-element">
                <div class="stat-card">
                    <i class="fas fa-{{ $stat['icon'] }} stat-icon floating"></i>
                    @if(isset($stat['lyd_value']))
                    <div class="stat-value" style="font-size: 1.4rem;">
                        <div>دينار: {{ number_format($stat['lyd_value'], 0) }}</div>
                        <div style="font-size: 1.1rem; margin-top: 0.3rem;">دولار: {{ number_format($stat['usd_value'], 0) }}</div>
                    </div>
                    @else
                    <div class="stat-value">{{ number_format($stat['value'], 0) }}</div>
                    @endif
                    <div class="stat-label">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

            <!-- تفاصيل توزيع الموظفين والرواتب -->
<div class="row mb-4 payroll-details-row">
    <div class="col-12 mb-4 animated-element">
        <div class="dashboard-card payroll-details-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>تفاصيل توزيع الموظفين والرواتب</span>
                <span class="employee-count-badge">{{ count($payrollStats['projects_payroll']) }} مشروع</span>
            </div>
            <div class="card-body">
                @if(!empty($payrollStats['projects_payroll']))
                    <div class="projects-grid">
                        @php
                            $totalLyd = array_sum(array_column(array_column($payrollStats['projects_payroll'], 'lyd'), 'total_payroll')) ?: 1;
                            $totalUsd = array_sum(array_column(array_column($payrollStats['projects_payroll'], 'usd'), 'total_payroll')) ?: 1;
                        @endphp
                        @foreach($payrollStats['projects_payroll'] as $name => $data)
                            @php 
                                $pctLyd = ($data['lyd']['total_payroll'] / $totalLyd) * 100;
                                $pctUsd = ($data['usd']['total_payroll'] / $totalUsd) * 100;
                            @endphp
                            <div class="project-card animated-element">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0 text-danger">{{ $name }}</h5>
                                    <span class="badge bg-light text-dark fs-6">{{ $data['employee_count'] }} موظف</span>
                                </div>

                                <!-- الدينار الليبي -->
                                <div class="mb-3">
                                    <div class="progress-label text-success fw-bold d-flex justify-content-between">
                                        <span>الدينار الليبي</span>
                                        <span class="fw-bold">{{ number_format($pctLyd, 1) }}%</span>
                                    </div>
                                    
                                    <div class="row align-items-center">
                                        <!-- البروجريس بار - عرض مخفض -->
                                        <div class="col-5">
                                            <div class="progress-bar-custom">
                                                <div class="progress-fill bg-warning" style="width: 0%" data-width="{{ $pctLyd }}"></div>
                                            </div>
                                            <div class="text-black fw-bold mt-1">
                                                {{ number_format($data['lyd']['total_payroll'], 0) }}
                                                <span class="currency-badge bg-warning text-dark">LYD</span>
                                            </div>
                                        </div>
                                        
                                        <!-- الخصومات والمكافآت -->
                                        <div class="col-7">
                                            <div class="row text-center">
                                                <div class="col-6">
                                                    <small class="text-muted d-block">خصومات</small>
                                                    <div class="fw-bold text-danger fs-6">
                                                        {{ number_format($data['lyd']['total_penalties'], 0) }}
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block">مكافآت</small>
                                                    <div class="fw-bold text-success fs-6">
                                                        {{ number_format($data['lyd']['total_bonuses'], 0) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- الدولار الأمريكي -->
                                <div class="mb-2">
                                    <div class="progress-label text-success fw-bold d-flex justify-content-between">
                                        <span>الدولار الأمريكي</span>
                                        <span class="fw-bold">{{ number_format($pctUsd, 1) }}%</span>
                                    </div>
                                    
                                    <div class="row align-items-center">
                                        <!-- البروجريس بار - عرض مخفض -->
                                        <div class="col-5">
                                            <div class="progress-bar-custom">
                                                <div class="progress-fill bg-info" style="width: 0%" data-width="{{ $pctUsd }}"></div>
                                            </div>
                                            <div class="text-black fw-bold mt-1">
                                                {{ number_format($data['usd']['total_payroll'], 0) }}
                                                <span class="currency-badge bg-info text-white">USD</span>
                                            </div>
                                        </div>
                                        
                                        <!-- الخصومات والمكافآت -->
                                        <div class="col-7">
                                            <div class="row text-center">
                                                <div class="col-6">
                                                    <small class="text-muted d-block">خصومات</small>
                                                    <div class="fw-bold text-danger fs-6">
                                                        {{ number_format($data['usd']['total_penalties'], 0) }}
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block">مكافآت</small>
                                                    <div class="fw-bold text-success fs-6">
                                                        {{ number_format($data['usd']['total_bonuses'], 0) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted h5">لا توجد بيانات متاحة</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

            <!-- نظرة عامة على المشاريع وتوزيع الموظفين حسب المسمى الوظيفي -->
            <div class="row mb-4 payroll-overview-row">
                <!-- نظرة عامة على المشاريع -->
                <div class="col-lg-6 mb-4 animated-element">
                    <div class="projects-overview-card h-100">
                        <div class="job-titles-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-file-contract me-2"></i> عقود الموظفين</span>
                            <span class="badge bg-light text-dark">{{ $contractStats['total_contracts'] ?? 0 }} عقد</span>
                        </div>

                        <div>
                            <div class="card-body p-3">
                    @if(isset($contractStats['total_contracts']) && $contractStats['total_contracts'] > 0)
                    <div class="row align-items-center h-100">
                        <!-- التفاصيل على اليسار -->
                        <div class="col-7">
                            <div class="row g-2 text-center mb-3">
                                <div class="col-6">
                                    <div class="p-2 border rounded bg-success bg-opacity-10">
                                        <div class="h5 text-success mb-0">{{ $contractStats['valid_contracts'] ?? 0 }}</div>
                                        <small class="text-muted">عقود سارية</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 border rounded bg-warning bg-opacity-10">
                                        <div class="h5 text-warning mb-0">{{ $contractStats['expiring_soon'] ?? 0 }}</div>
                                        <small class="text-muted">تنتهي قريباً</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 border rounded bg-danger bg-opacity-10">
                                        <div class="h5 text-danger mb-0">{{ $contractStats['expired_contracts'] ?? 0 }}</div>
                                        <small class="text-muted">عقود منتهية</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 border rounded bg-info bg-opacity-10">
                                        <div class="h5 text-info mb-0">{{ $contractStats['total_contracts'] ?? 0 }}</div>
                                        <small class="text-muted">أجمالي العقود</small>
                                    </div>
                                </div>
                            </div>

                            <!-- قائمة العقود القريبة -->
                            @if(count($contractStats['expiring_contracts_list'] ?? []) > 0)
                            <div class="border-top pt-2">
                                <small class="text-warning fw-bold d-block mb-2">
                                    <i class="fas fa-clock me-1"></i>
                                    العقود القريبة من الانتهاء
                                </small>
                                <div class="small">
                                    @foreach(array_slice($contractStats['expiring_contracts_list'], 0, 3) as $contract)
                                    <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded hover-bg">
                                        <span class="text-truncate" style="max-width: 70%;" title="{{ $contract['employee_name'] }}">
                                            {{ $contract['employee_name'] }}
                                        </span>
                                        <span class="badge bg-warning text-dark">
                                            {{ $contract['days_remaining'] }} يوم
                                        </span>
                                    </div>
                                    @endforeach
                                    @if(count($contractStats['expiring_contracts_list']) > 3)
                                    <div class="text-center mt-1">
                                        <small class="text-muted">+{{ count($contractStats['expiring_contracts_list']) - 3 }} عقد آخر</small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @else
                            <div class="text-center py-3">
                                <i class="fas fa-check-circle text-success fa-lg mb-2"></i>
                                <p class="text-muted mb-0 small">لا توجد عقود تنتهي قريباً</p>
                            </div>
                            @endif
                        </div>

                        <!-- الرسم البياني على اليمين -->
                        <div class="col-5">
                            <div class="text-center">
                                <div class="mini-chart-container">
                                    <canvas id="simpleContractChart" width="120" height="120"></canvas>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">توزيع العقود</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-file-contract fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">لا توجد عقود مسجلة</p>
                    </div>
                    @endif
                </div>
                            <!-- قسم شفرات الموبايل بتصميم بسيط وأنيق -->
                            <div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            
            <!-- رأس البطاقة -->
            <a href="{{ route('sim-cards.index') }}" class="card-header bg-primary text-white d-flex justify-content-between align-items-center text-decoration-none">
                <div class="d-flex align-items-center">
                    <i class="fas fa-sim-card fs-4 me-2"></i>
                    <h5 class="mb-0 fw-bold">📱 شفرات الموبايل</h5>
                </div>
                <span class="badge bg-light text-dark fs-6 px-3 py-2">
                    إجمالي: <strong>{{ $simCardsStats['total'] }}</strong>
                </span>
            </a>

            <!-- محتوى البطاقة -->
            <div class="card-body bg-light">
                <div class="row text-center">
                    <div class="col-md-6 mb-2">
                        <div class="p-3 rounded bg-success text-white shadow-sm">
                            <i class="fas fa-user-check me-1"></i>
                            <span class="fw-bold fs-5">{{ $simCardsStats['assigned'] }}</span>
                            <div class="small">شفرات مع الموظفين</div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="p-3 rounded bg-warning text-dark shadow-sm">
                            <i class="fas fa-box-open me-1"></i>
                            <span class="fw-bold fs-5">{{ $simCardsStats['unassigned'] }}</span>
                            <div class="small">شفرات متاحة</div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

                        </div>
                        
                    </div>
                    
                </div>

                <!-- توزيع الموظفين حسب المسمى الوظيفي -->
                <div class="col-lg-6 mb-4 animated-element">
                    <div class="job-titles-card h-100">
                        <div class="job-titles-header d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#jobTitlesCollapse" aria-expanded="true">
                            <span><i class="fas fa-user-tag me-2"></i>📋 توزيع الموظفين حسب المسمى الوظيفي</span>
                            
                        </div>
                        <div class="collapse show" id="jobTitlesCollapse">
                            <div class="card-body">
                                @if(!empty($jobTitleStats))
                                    <div class="text-center mb-4">
                                        <div class="d-inline-block position-relative">
                                            <canvas id="jobTitlesChart" width="200" height="200"></canvas>
                                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                                <div class="h4 fw-bold text-primary mb-0">{{ count($jobTitleStats) }}</div>
                                                <small class="text-muted">مسمى وظيفي</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="list-group list-group-flush">
                                        @foreach($jobTitleStats as $title => $count)
                                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 animated-element">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-info me-3">{{ $count }}</span>
                                                    <span class="fw-bold">{{ $title }}</span>
                                                </div>
                                                <div class="text-info fw-bold">
                                                    {{ $count }}
                                                    <small class="text-muted">موظف</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-user-tag fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">لا توجد بيانات للعرض</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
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
    document.querySelectorAll('.payroll-section .animated-element').forEach(el => {
        observer.observe(el);
    });

    // إضافة تأثير السهم في الكولابس
    document.querySelectorAll('.payroll-section .projects-header, .payroll-section .job-titles-header').forEach(header => {
        header.addEventListener('click', function() {
            const icon = this.querySelector('.fa-chevron-down');
            if (icon) {
                icon.classList.toggle('fa-rotate-180');
            }
        });
    });

    // دالة محسنة للألوان
    function getProjectColor(projectName) {
        const colorMap = {
            'مشروع 1': '#4361ee',
            'مشروع 2': '#3a0ca3',
            'مشروع 3': '#7209b7',
            'مشروع 4': '#f72585',
            'مشروع 5': '#4cc9f0',
            'مشروع 6': '#4895ef',
            'مشروع 7': '#560bad',
            'مشروع 8': '#b5179e',
            'مشروع 9': '#00b894'
        };
        
        return colorMap[projectName] || getRandomColor();
    }

    function getJobTitleColor(jobTitle) {
        const colorMap = {
            'مدير': '#4361ee',
            'مهندس': '#3a0ca3',
            'مشرف': '#7209b7',
            'عامل': '#f72585',
            'سائق': '#4cc9f0',
            'أمن': '#4895ef',
            'محاسب': '#560bad',
            'فني': '#b5179e',
            'لياس': '#00b894'
        };
        
        // البحث عن كلمات مفتاحية في المسمى الوظيفي
        for (const [key, color] of Object.entries(colorMap)) {
            if (jobTitle.includes(key)) {
                return color;
            }
        }
        
        // إذا لم يتم العثور على تطابق، إرجاع لون عشوائي
        return getRandomColor();
    }

    function getRandomColor() {
        const colors = ['#4361ee', '#3a0ca3', '#7209b7', '#f72585', '#4cc9f0', '#4895ef', '#560bad', '#b5179e', '#00b894', '#fdcb6e'];
        return colors[Math.floor(Math.random() * colors.length)];
    }

    // مخطط نظرة عامة على المشاريع
    @if(!empty($payrollStats['projects_payroll']))
    const projectsData = [
        @foreach($payrollStats['projects_payroll'] as $name => $data)
        {
            name: "{{ $name }}",
            value: {{ $data['employee_count'] }},
            color: getProjectColor("{{ $name }}")
        },
        @endforeach
    ];

    const projectsCtx = document.getElementById('projectsOverviewChart');
    if (projectsCtx) {
        new Chart(projectsCtx, {
            type: 'doughnut',
            data: {
                labels: projectsData.map(item => item.name),
                datasets: [{
                    data: projectsData.map(item => item.value),
                    backgroundColor: projectsData.map(item => item.color),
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
                                const data = projectsData[context.dataIndex];
                                return `${data.name}: ${data.value} موظف`;
                            }
                        }
                    }
                }
            }
        });
    }
    @endif
// مخطط عقود العمل
    @if(isset($contractStats) && ($contractStats['total_contracts'] ?? 0) > 0)
    const contractCtx = document.getElementById('simpleContractChart');
    if (contractCtx) {
        new Chart(contractCtx, {
            type: 'doughnut',
            data: {
                labels: ['سارية', 'قريبة', 'منتهية'],
                datasets: [{
                    data: [
                        {{ $contractStats['valid_contracts'] ?? 0 }},
                        {{ $contractStats['expiring_soon'] ?? 0 }},
                        {{ $contractStats['expired_contracts'] ?? 0 }}
                    ],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)', 
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
                    borderWidth: 1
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
                                const total = {{ $contractStats['total_contracts'] ?? 1 }};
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
    // مخطط المسميات الوظيفية
    @if(!empty($jobTitleStats))
    const jobTitlesData = [
        @foreach($jobTitleStats as $title => $count)
        {
            name: "{{ $title }}",
            value: {{ $count }},
            color: getJobTitleColor("{{ $title }}")
        },
        @endforeach
    ];

    const jobTitlesCtx = document.getElementById('jobTitlesChart');
    if (jobTitlesCtx) {
        new Chart(jobTitlesCtx, {
            type: 'doughnut',
            data: {
                labels: jobTitlesData.map(item => item.name),
                datasets: [{
                    data: jobTitlesData.map(item => item.value),
                    backgroundColor: jobTitlesData.map(item => item.color),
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
                                const data = jobTitlesData[context.dataIndex];
                                return `${data.name}: ${data.value} موظف`;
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