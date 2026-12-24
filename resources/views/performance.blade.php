@extends('layouts.app')

@section('title', 'تقييمات الموظفين')

@section('content')
<!-- إضافة Select2 CSS و JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* تحسينات Select2 */
    .select2-container--default .select2-selection--single {
        height: 38px;
        padding: 5px;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px;
        text-align: right;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #0d6efd;
    }
    .select2-dropdown {
        z-index: 9999;
    }
    
    /* بطاقات الإحصائيات */
    .stat-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 12px;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    /* دوائر التقييم */
    .rating-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        font-weight: bold;
        font-size: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    /* تحسينات الجدول */
    .table th {
        font-weight: 600;
        
    }
    .employee-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .employee-avatar-placeholder {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 16px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    /* شريط الأدوات */
    .filters-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 15px;
        padding: 20px;
    }
    
    /* زر الإجراءات */
    .action-buttons .btn {
        padding: 0.3rem 0.6rem;
        margin: 0 2px;
        border-radius: 8px;
    }
    
    /* علامات التقييم */
    .rating-excellent { background-color: #28a745; color: white; }
    .rating-very-good { background-color: #20c997; color: white; }
    .rating-good { background-color: #17a2b8; color: white; }
    .rating-average { background-color: #ffc107; color: #333; }
    .rating-acceptable { background-color: #fd7e14; color: white; }
    .rating-poor { background-color: #dc3545; color: white; }
    .rating-very-poor { background-color: #c82333; color: white; }
    
    /* تأثيرات حركية */
    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* معلومات الموظف */
    .info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 10px;
    }
</style>

<div class="container-fluid py-4">
    <!-- عنوان الصفحة مع أيقونة -->
    <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
    <div class="d-flex align-items-center">
        <div class="bg-primary text-white p-3 rounded-circle shadow-sm me-3">
            <i class="fas fa-star fa-2x"></i>
        </div>
        <div>
            <h2 class="mb-1 fw-bold">تقييمات الموظفين</h2>
            <p class="text-muted mb-0">إدارة وتقييم أداء الموظفين في المشاريع المختلفة</p>
        </div>
    </div>

    <a href="{{ route('attendance.rating.index') }}" 
       class="btn btn-outline-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="fas fa-user-clock"></i>
        <span>تقييم الحضور والتأخير</span>
    </a>
</div>

    <!-- قسم الفلاتر المحسن -->
    <div class="card shadow-sm mb-4 border-0 fade-in">
        <div class="card-body p-4">
            <form action="{{ route('performance.index') }}" method="GET" class="row g-3 align-items-end">
                <!-- المشروع -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold text-primary">
                        <i class="fas fa-building ms-1"></i>
                        المشروع
                    </label>
                    <select name="project_id" class="form-select" onchange="this.form.submit()">
                        <option value="">كل المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- القسم -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold text-success">
                        <i class="fas fa-sitemap ms-1"></i>
                        القسم (اختياري)
                    </label>
                    <select name="department_id" class="form-select" onchange="this.form.submit()">
                        <option value="">كل الأقسام</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ ($selectedDepartmentId ?? '') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- الفترة -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold text-info">
                        <i class="fas fa-calendar-alt ms-1"></i>
                        الفترة الزمنية
                    </label>
                    <select name="period" class="form-select" onchange="this.form.submit()">
                        @foreach($periods as $period)
                            <option value="{{ $period }}" {{ $selectedPeriod == $period ? 'selected' : '' }}>
                                {{ $period }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- أزرار الإجراءات -->
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary flex-fill" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fas fa-plus-circle me-1"></i>
                            إضافة تقييم
                        </button>
                        <button type="button" class="btn btn-success flex-fill" onclick="printReport()">
                            <i class="fas fa-print me-1"></i>
                            طباعة
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedProjectId)
    <!-- بطاقة إحصائية محسنة -->
    <div class="row g-4 mb-4 fade-in">
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-white-50 mb-2">الموظفين المقيمين</h6>
                            <h2 class="mb-0 fw-bold">{{ $statistics['employee_with_reviews'] }}</h2>
                            <small class="text-white-50">من أصل {{ $statistics['total_employees'] }}</small>
                        </div>
                        <div class="bg-white-20 p-3 rounded-circle">
                            <i class="fas fa-check-circle fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- توزيع التقييمات المحسن -->
    <div class="card shadow-sm mb-4 border-0 fade-in">
        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center">
                <div class="bg-info text-white p-2 rounded-circle me-2"> 
                    <i class="fas fa-chart-pie"></i>
                </div>
                <h5 class="mb-0 fw-bold">توزيع التقييمات</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-4">
                @foreach($statistics['rating_distribution'] as $rating => $count)
                    @php
                        $ratingClasses = [
                            7 => 'rating-excellent',
                            6 => 'rating-very-good',
                            5 => 'rating-good',
                            4 => 'rating-average',
                            3 => 'rating-acceptable',
                            2 => 'rating-poor',
                            1 => 'rating-very-poor'
                        ];
                        $ratingTexts = [
                            7 => 'ممتاز',
                            6 => 'جيد جدا',
                            5 => 'جيد',
                            4 => 'متوسط',
                            3 => 'مقبول',
                            2 => 'ضعيف',
                            1 => 'ضعيف جدا'
                        ];
                        $percentage = $statistics['total_employees'] > 0 
                            ? round(($count / $statistics['total_employees']) * 100, 1) 
                            : 0;
                    @endphp
                    <div class="col-lg-1-7 col-md-3 col-sm-6">
                        <div class="text-center">
                            <div class="rating-badge {{ $ratingClasses[$rating] }} mx-auto mb-3">
                                {{ $rating }}
                            </div>
                            <h6 class="fw-bold mb-1">{{ $ratingTexts[$rating] }}</h6>
                            <div class="text-muted small">
                                <span class="fw-bold">{{ $count }}</span> موظف
                            </div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-{{ $rating >= 6 ? 'success' : ($rating >= 4 ? 'warning' : 'danger') }}" 
                                     style="width: {{ $percentage }}%"></div>
                            </div>
                            <small class="text-muted">{{ $percentage }}%</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- جدول التقييمات المحسن -->
    <div class="card shadow-sm border-0 fade-in">
        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-dark text-white p-2 rounded-circle me-2">
                        <i class="fas fa-list"></i>
                    </div>
                    <h5 class="mb-0 fw-bold">قائمة التقييمات</h5>
                </div>
                <span class="badge bg-dark text-white px-3 py-2 rounded-pill">
                    <i class="fas fa-clipboard-list me-1"></i>
                    {{ $reviews->count() }} تقييم
                </span>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($reviews->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center DataTable"> 
                            <thead class="table-dark">
                            <tr>
                                <th class="text-center py-3" width="50">#</th>
                                <th class="py-3">الموظف</th>
                                <th class="py-3">المدير المقيم</th>
                                <th class="py-3">التقييم</th>
                                <th class="py-3">الفترة</th>
                                <th class="py-3">ملاحظات</th>
                                <th class="text-center py-3" width="100">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $review)
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($review->employee->photo)
                                            <img src="{{ asset('public/storage/' . $review->employee->photo) }}" 
                                                 alt="صورة الموظف" 
                                                 class="employee-avatar ms-2">
                                        @else
                                            <div class="employee-avatar-placeholder ms-2">
                                                {{ substr($review->employee->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold">{{ $review->employee->name }}</div>
                                            <small class="text-muted">
                                                <i class="fas fa-briefcase me-1"></i>
                                                {{ $review->employee->job_title }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $review->reviewer->name }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-briefcase me-1"></i>
                                        {{ $review->reviewer->job_title }}
                                    </small>
                                </td>
                                <td>
                                    @php
                                        $ratingClasses = [
                                            7 => 'success', 6 => 'success',
                                            5 => 'info', 4 => 'warning',
                                            3 => 'warning', 2 => 'danger', 1 => 'danger'
                                        ];
                                        $ratingTexts = [
                                            7 => 'ممتاز',
                                            6 => 'جيد جدا',
                                            5 => 'جيد',
                                            4 => 'متوسط',
                                            3 => 'مقبول',
                                            2 => 'ضعيف',
                                            1 => 'ضعيف جدا'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $ratingClasses[$review->rating] }} p-2 rounded-pill" style="font-size: 14px;">
                                        <i class="fas fa-star me-1"></i>
                                        {{ $review->rating }}/7 - {{ $ratingTexts[$review->rating] }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark p-2">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $review->review_period }}
                                    </span>
                                </td>
                                <td>
                                    @if($review->comments)
                                        <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                              data-bs-toggle="tooltip" title="{{ $review->comments }}">
                                            <i class="fas fa-comment text-muted me-1"></i>
                                            {{ Str::limit($review->comments, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-minus-circle me-1"></i>
                                            لا يوجد
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons d-flex justify-content-center gap-1">
                                        <button type="button" class="btn btn-warning btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal"
                                                data-review-id="{{ $review->id }}"
                                                data-rating="{{ $review->rating }}"
                                                data-period="{{ $review->review_period }}"
                                                data-comments="{{ $review->comments }}"
                                                title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('performance.destroy', $review->id) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذا التقييم؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-clipboard-list fa-5x text-muted opacity-25"></i>
                    </div>
                    <h5 class="text-muted mb-3">لا توجد تقييمات</h5>
                    <p class="text-muted mb-4">لم يتم تسجيل أي تقييمات للموظفين بعد</p>
                    <button type="button" class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus-circle me-2"></i>
                        إضافة أول تقييم
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal إضافة تقييم محسن -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header محسن -->
            <div class="modal-header bg-gradient-primary text-white py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="d-flex align-items-center">
                    <div class="bg-white text-primary rounded-circle p-2 me-2">
                        <i class="fas fa-plus-circle fa-lg"></i>
                    </div>
                    <h5 class="modal-title fw-bold">إضافة تقييم جديد</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('performance.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    @if(!$selectedProjectId)
                        <div class="alert alert-warning d-flex align-items-center p-3 rounded-3 border-0" style="background-color: #fff3cd;">
                            <div class="bg-warning text-white rounded-circle p-2 me-3">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading fw-bold mb-1">تنبيه</h6>
                                <p class="mb-0 text-dark">يرجى اختيار مشروع أولاً من الفلاتر أعلاه</p>
                            </div>
                        </div>
                    @else
                        <!-- شريط معلومات المشروع والفترة (غير قابل للتغيير) -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 border-start border-4 border-primary h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle p-2 me-2" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-building"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">المشروع المحدد</small>
                                            <span class="fw-bold text-primary">
                                                @php
                                                    $selectedProject = $projects->firstWhere('id', $selectedProjectId);
                                                @endphp
                                                {{ $selectedProject->name ?? 'مشروع غير محدد' }}
                                            </span>
                                            <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 border-start border-4 border-warning h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning text-white rounded-circle p-2 me-2" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">الفترة المحددة</small>
                                            <span class="fw-bold text-warning">{{ $selectedPeriod }}</span>
                                            <input type="hidden" name="review_period" value="{{ $selectedPeriod }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <!-- الموظف المراد تقييمه -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold mb-2">
                                    <span class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center me-1" style="width: 22px; height: 22px;">
                                        <i class="fas fa-user-tie fa-sm"></i>
                                    </span>
                                    الموظف المراد تقييمه
                                    <span class="text-danger">*</span>
                                </label>
                                @php
                                    $availableEmployeesQuery = App\Models\Employee::where('project_id', $selectedProjectId)
                                        ->where('is_active', true)
                                        ->with('department');
                                    
                                    if ($selectedDepartmentId) {
                                        $availableEmployeesQuery->where('department_id', $selectedDepartmentId);
                                    }
                                    
                                    $availableEmployeesQuery->whereNotIn('id', function($query) use ($selectedPeriod) {
                                        $query->select('employee_id')
                                            ->from('performance_reviews')
                                            ->where('review_period', $selectedPeriod);
                                    });
                                    
                                    $availableEmployees = $availableEmployeesQuery->get();
                                    
                                    $allProjectEmployees = App\Models\Employee::where('project_id', $selectedProjectId)
                                        ->where('is_active', true)
                                        ->with('department')
                                        ->get();
                                @endphp
                                
                                <select name="employee_id" class="form-select form-select select2-employee" required style="border-radius: 10px;">
                                    <option value="">-- اختر الموظف --</option>
                                    @foreach($availableEmployees as $employee)
                                        <option value="{{ $employee->id }}" 
                                                data-department="{{ $employee->department->name ?? 'بدون قسم' }}"
                                                data-job="{{ $employee->job_title ?? 'لا يوجد' }}"
                                                data-id-number="{{ $employee->job_number ?? '' }}"
                                                data-hire-date="{{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '' }}"> 
                                            {{ $employee->name }}
                                          
                                                ({{ $employee->job_title ?? "" }})
                                            
                                        </option>
                                    @endforeach
                                </select>
                                
                                @if($availableEmployees->isNotEmpty())
                                    <div class="mt-2">
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i>
                                            {{ $availableEmployees->count() }} موظف متاح
                                        </span>
                                    </div>
                                @else
                                    <div class="alert alert-warning mt-2 p-2 small d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        لا يوجد موظفين متاحين للتقييم في هذه الفترة
                                    </div>
                                @endif
                                
                                <div class="employee-info mt-2 d-none" id="employeeInfo"></div>
                            </div>

                            <!-- المدير المقيم -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold mb-2">
                                    <span class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center me-1" style="width: 22px; height: 22px;">
                                        <i class="fas fa-user-cog fa-sm"></i>
                                    </span>
                                    المدير المقيم
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="reviewer_id" class="form-select form-select select2-manager" required style="border-radius: 10px;">
                                    <option value="">-- اختر المدير --</option>
                                    @foreach($allProjectEmployees as $manager)
                                        <option value="{{ $manager->id }}"
                                                data-department="{{ $manager->department->name ?? 'بدون قسم' }}"
                                                data-job="{{ $manager->job_title ?? 'لا يوجد' }}">
                                            {{ $manager->name }}
                                            
                                                 ({{ $employee->job_title ?? "" }})
                                            
                                        </option>
                                    @endforeach
                                </select>
                                
                                <div class="manager-info mt-2 d-none" id="managerInfo"></div>
                            </div>

                            <!-- التقييم -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold mb-2">
                                    <span class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center me-1" style="width: 22px; height: 22px;">
                                        <i class="fas fa-star fa-sm"></i>
                                    </span>
                                    التقييم
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="rating" class="form-select form-select-lg select2-rating" required style="border-radius: 10px;">
                                    @for($i = 1; $i <= 7; $i++)
                                        <option value="{{ $i }}" data-rating="{{ $i }}">
                                            {{ $i }} - {{ [
                                                7 => 'ممتاز',
                                                6 => 'جيد جدا',
                                                5 => 'جيد',
                                                4 => 'متوسط',
                                                3 => 'مقبول',
                                                2 => 'ضعيف',
                                                1 => 'ضعيف جدا'
                                            ][$i] }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <!-- الملاحظات -->
                           <div class="col-md-6">
                                <label class="form-label fw-bold mb-2">
                                    <span class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-1" style="width: 22px; height: 22px;">
                                        <i class="fas fa-comment fa-sm"></i>
                                    </span>
                                    ملاحظات
                                    <span class="text-muted small">(اختياري)</span>
                                </label>
                                <textarea name="comments" class="form-control" rows="4" 
                                          placeholder="أضف ملاحظات حول أداء الموظف..." 
                                          style="border-radius: 10px; resize: none;"></textarea>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Footer محسن -->
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        إلغاء
                    </button>
                    @if($selectedProjectId)
                        <button type="submit" class="btn btn-primary px-4" 
                                @if(isset($availableEmployees) && $availableEmployees->isEmpty()) disabled @endif
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="fas fa-save me-1"></i>
                            حفظ التقييم
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal تعديل التقييم محسن -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-warning text-white py-3">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    تعديل التقييم
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- الفترة -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-warning">
                                <i class="fas fa-calendar-alt me-1"></i>
                                الفترة
                            </label>
                            <select name="review_period" class="form-select select2-period-edit" required id="editPeriod">
                                @foreach($periods as $period)
                                    <option value="{{ $period }}">
                                        {{ $period }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- التقييم -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-danger">
                                <i class="fas fa-star me-1"></i>
                                التقييم
                            </label>
                            <select name="rating" class="form-select select2-rating-edit" required id="editRating">
                                @for($i = 1; $i <= 7; $i++)
                                    <option value="{{ $i }}">
                                        {{ $i }} - {{ [
                                            7 => 'ممتاز',
                                            6 => 'جيد جدا',
                                            5 => 'جيد',
                                            4 => 'متوسط',
                                            3 => 'مقبول',
                                            2 => 'ضعيف',
                                            1 => 'ضعيف جدا'
                                        ][$i] }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <!-- الملاحظات -->
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">
                                <i class="fas fa-comment me-1"></i>
                                ملاحظات (اختياري)
                            </label>
                            <textarea name="comments" class="form-control" rows="3" id="editComments"
                                      placeholder="أضف ملاحظات حول أداء الموظف..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        إلغاء
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>
                        تحديث التقييم
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نموذج الطباعة المحسن -->
<div id="printReport" style="display: none;">
    <style>
        @media print {
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                direction: rtl;
                background: #fff;
                color: #000;
                font-size: 14px;
                padding: 10px;
            }
            
            .print-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                padding-bottom: 15px;
                border-bottom: 3px solid #3498db;
            }
            
            .company-info {
                text-align: center;
            }
            
            .company-logo {
                max-width: 100px;
                max-height: 100px;
            }
            
            .report-title {
                text-align: center;
                font-size: 20px;
                color: #2c3e50;
                margin: 20px 0;
                font-weight: bold;
            }
            
            .info-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
                margin-bottom: 20px;
                padding: 15px;
                background: #f8f9fa;
                border-radius: 8px;
            }
            
            .info-item {
                font-size: 12px;
            }
            
            .info-item strong {
                color: #2c3e50;
                display: block;
                margin-bottom: 3px;
            }
            
            .stats-section {
                margin: 10px 0;
            }
            
            .rating-distribution {
                display: flex;
                justify-content: space-around;
                margin: 15px 0;
                padding: 15px;
                background: #f8f9fa;
                border-radius: 8px;
            }
            
            .rating-item {
                text-align: center;
            }
            
            .rating-circle-print {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                color: white;
                margin: 0 auto 5px;
            }
            
            .table-print {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            
            .table-print th {
                background: #2c3e50;
                color: white;
                padding: 12px;
                font-size: 12px;
                text-align: center;
                border: 1px solid #ddd;
            }
            
            .table-print td {
                padding: 10px;
                font-size: 11px;
                border: 1px solid #ddd;
                text-align: center;
            }
            
            .table-print tr:nth-child(even) {
                background: #f8f9fa;
            }
            
            .rating-badge-print {
                padding: 3px 8px;
                border-radius: 12px;
                font-weight: bold;
                font-size: 11px;
                display: inline-block;
            }
            
            .print-footer {
                margin-top: 30px;
                padding-top: 15px;
                border-top: 1px dashed #aaa;
                text-align: center;
                font-size: 11px;
                color: #7f8c8d;
            }
            
            .signature-section {
                margin-top: 50px;
                display: flex;
                justify-content: space-between;
                padding: 0 50px;
            }
            
            .signature-box {
                text-align: center;
                width: 200px;
            }
            
            .signature-line {
                border-top: 1px solid #333;
                margin: 10px 0;
                padding-top: 5px;
            }
        }
    </style>
    
    <div class="print-header">
        <div>
            
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo">
            
        </div>
        <div class="company-info">
            <h2>{{ config('app.company_name', 'اسم الشركة') }}</h2>
            <h4 style="color: #7f8c8d; margin: 5px 0;">تقرير تقييم أداء الموظفين</h4>
        </div>
        <div>
            <h5>PERF-{{ date('Ymd') }}</h5>
        </div>
    </div>
    
    <div class="info-grid">
        <div class="info-item">
            <strong>تاريخ التقرير</strong>
            {{ \Carbon\Carbon::now()->translatedFormat('l j F Y') }}
        </div>
        <div class="info-item">
            <strong>وقت الطباعة</strong>
            {{ \Carbon\Carbon::now()->format('h:i A') }}
        </div>
        <div class="info-item">
            <strong>المشروع</strong>
            {{ $selectedProjectId ? ($projects->firstWhere('id', $selectedProjectId)->name ?? 'كل المشاريع') : 'كل المشاريع' }}
        </div>
        <div class="info-item">
            <strong>الفترة</strong>
            {{ $selectedPeriod }}
        </div>
    </div>
    
    @if($selectedProjectId && $reviews->isNotEmpty())
    <div class="stats-section">
        <h3 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 5px;">
            <i class="fas fa-chart-bar"></i> توزيع التقييمات
        </h3>
        
        <div class="rating-distribution">
            @foreach($statistics['rating_distribution'] as $rating => $count)
                @php
                    $ratingColors = [
                        7 => '#27ae60', 6 => '#2ecc71',
                        5 => '#3498db', 4 => '#f39c12',
                        3 => '#e67e22', 2 => '#e74c3c', 1 => '#c0392b'
                    ];
                    $ratingTexts = [
                        7 => 'ممتاز',
                        6 => 'جيد جدا',
                        5 => 'جيد',
                        4 => 'متوسط',
                        3 => 'مقبول',
                        2 => 'ضعيف',
                        1 => 'ضعيف جدا'
                    ];
                @endphp
                <div class="rating-item">
                    <div class="rating-circle-print" style="background: {{ $ratingColors[$rating] }};">
                        {{ $rating }}
                    </div>
                    <div style="font-weight: bold;">{{ $ratingTexts[$rating] }}</div>
                    <div>{{ $count }} موظف</div>
                </div>
            @endforeach
        </div>
        
        <h3 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 5px; margin-top: 20px;">
            <i class="fas fa-list"></i> تفاصيل التقييمات
        </h3>
        
        <table class="table-print">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الموظف</th>
                    <th>الوظيفة</th>
                    <th>المدير المقيم</th>
                    <th>التقييم</th>
                    <th>الملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviews as $index => $review)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $review->employee->name }}</td>
                    <td>{{ $review->employee->job_title }}</td>
                    <td>{{ $review->reviewer->name }}</td>
                    <td>
                        <span class="rating-badge-print" style="background: {{ $ratingColors[$review->rating] }}; color: white;">
                            {{ $review->rating }}/7 - {{ $ratingTexts[$review->rating] }}
                        </span>
                    </td>
                    <td style="max-width: 200px;">{{ $review->comments ?: 'لا يوجد' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">توقيع المدير العام</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">توقيع مدير الموارد البشرية</div>
            </div>
        </div>
    @endif
    
    <div class="print-footer">
        <p>© {{ date('Y') }} {{ config('app.company_name', 'اسم الشركة') }}. جميع الحقوق محفوظة</p>
        <p>تم إنشاء هذا التقرير بواسطة نظام إدارة الأداء - الإصدار 1.0</p>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// ترجمة Select2 للعربية
$.fn.select2.defaults.set('language', {
    errorLoading: () => 'لا يمكن تحميل النتائج',
    inputTooLong: (args) => 'الرجاء حذف ' + (args.input.length - args.maximum) + ' حروف',
    inputTooShort: (args) => 'الرجاء إضافة ' + (args.minimum - args.input.length) + ' حروف',
    loadingMore: () => 'جاري تحميل المزيد…',
    maximumSelected: (args) => 'تستطيع إختيار ' + args.maximum + ' بنود فقط',
    noResults: () => 'لم يتم العثور على نتائج',
    searching: () => 'جاري البحث…'
});

$(document).ready(function() {
    // تهيئة tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // عند فتح modal الإضافة
    $('#addModal').on('show.bs.modal', function() {
        setTimeout(initSelect2InModal, 100);
    });

    // عند فتح modal التعديل
    $('#editModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var reviewId = button.data('review-id');
        var rating = button.data('rating');
        var period = button.data('period');
        var comments = button.data('comments');
        
        $('#editForm').attr('action', "{{ route('performance.update', ':id') }}".replace(':id', reviewId));
        $('#editRating').val(rating);
        $('#editPeriod').val(period);
        $('#editComments').val(comments);
        
        // تهيئة Select2 في modal التعديل
        $('.select2-period-edit').select2({
            placeholder: "اختر الفترة",
            allowClear: false,
            width: '100%',
            dropdownParent: $('#editModal')
        }).val(period).trigger('change');
        
        $('.select2-rating-edit').select2({
            placeholder: "اختر التقييم",
            allowClear: false,
            width: '100%',
            dropdownParent: $('#editModal'),
            templateResult: formatRating,
            templateSelection: formatRatingSelection
        }).val(rating).trigger('change');
    });

    // التحقق من عدم اختيار نفس الشخص
    $('#addModal form').on('submit', function(e) {
        var employeeId = $('.select2-employee').val();
        var reviewerId = $('.select2-manager').val();
        
        if (employeeId && reviewerId && employeeId === reviewerId) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'لا يمكن للموظف أن يقيم نفسه!',
                confirmButtonText: 'حسناً'
            });
        }
    });
});

// تهيئة Select2 داخل الـ Modal
function initSelect2InModal() {
    setTimeout(function() {
        // إتلاف النسخ السابقة
        $('.select2-employee, .select2-manager, .select2-period, .select2-rating').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });

        // تهيئة Select2 للموظف
        $('.select2-employee').select2({
            placeholder: "اختر الموظف",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#addModal'),
            templateResult: formatEmployee,
            templateSelection: formatEmployeeSelection
        });

        // تهيئة Select2 للمدير
        $('.select2-manager').select2({
            placeholder: "اختر المدير",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#addModal'),
            templateResult: formatEmployee,
            templateSelection: formatEmployeeSelection
        });

        // تهيئة Select2 للفترة
        $('.select2-period').select2({
            placeholder: "اختر الفترة",
            allowClear: false,
            width: '100%',
            dropdownParent: $('#addModal')
        });

        // تهيئة Select2 للتقييم
        $('.select2-rating').select2({
            placeholder: "اختر التقييم",
            allowClear: false,
            width: '100%',
            dropdownParent: $('#addModal'),
            templateResult: formatRating,
            templateSelection: formatRatingSelection
        });

        // إظهار معلومات الموظف
        $('.select2-employee').off('change').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                var info = `
                    <div class="info-card p-3">
                        <div class="small">
                            <div><i class="fas fa-building me-1"></i> القسم: ${selectedOption.data('department') || 'غير محدد'}</div>
                            <div><i class="fas fa-briefcase me-1"></i> الوظيفة: ${selectedOption.data('job') || 'غير محدد'}</div>
                            ${selectedOption.data('id-number') ? `<div><i class="fas fa-id-card me-1"></i> الرقم الوظيفي: ${selectedOption.data('id-number')}</div>` : ''}
                            ${selectedOption.data('hire-date') ? `<div><i class="fas fa-calendar me-1"></i> تاريخ التعيين: ${selectedOption.data('hire-date')}</div>` : ''}
                        </div>
                    </div>
                `;
                $('#employeeInfo').html(info).removeClass('d-none');
            } else {
                $('#employeeInfo').addClass('d-none');
            }
        });

        // إظهار معلومات المدير
        $('.select2-manager').off('change').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                var info = `
                    <div class="info-card p-3">
                        <div class="small">
                            <div><i class="fas fa-building me-1"></i> القسم: ${selectedOption.data('department') || 'غير محدد'}</div>
                            <div><i class="fas fa-briefcase me-1"></i> الوظيفة: ${selectedOption.data('job') || 'غير محدد'}</div>
                        </div>
                    </div>
                `;
                $('#managerInfo').html(info).removeClass('d-none');
            } else {
                $('#managerInfo').addClass('d-none');
            }
        });
    }, 100);
}

// تنسيق عرض الموظف
function formatEmployee(employee) {
    if (!employee.id) return employee.text;
    
    var $option = $(employee.element);
    var department = $option.data('department');
    
    var $container = $('<div></div>');
    $container.append($('<div class="fw-bold">' + employee.text + '</div>'));
    
    if (department) {
        $container.append($('<div class="text-muted small">' + department + '</div>'));
    }
    
    return $container;
}

// تنسيق عرض الموظف المختار
function formatEmployeeSelection(employee) {
    if (!employee.id) return employee.text;
    
    var $option = $(employee.element);
    var department = $option.data('department');
    
    return employee.text + (department ? ' (' + department + ')' : '');
}

// تنسيق عرض التقييم
function formatRating(rating) {
    if (!rating.id) return rating.text;
    
    var ratingValue = parseInt(rating.id);
    var colors = {
        7: '#27ae60', 6: '#2ecc71',
        5: '#3498db', 4: '#f39c12',
        3: '#e67e22', 2: '#e74c3c', 1: '#c0392b'
    };
    
    var $container = $('<div class="d-flex align-items-center">');
    $container.append($('<span class="badge me-2" style="background: ' + colors[ratingValue] + ';">' + ratingValue + '</span>'));
    $container.append($('<span>' + rating.text + '</span>'));
    
    return $container;
}

// تنسيق عرض التقييم المختار
function formatRatingSelection(rating) {
    if (!rating.id) return rating.text;
    
    var ratingValue = parseInt(rating.id);
    var colors = {
        7: '#27ae60', 6: '#2ecc71',
        5: '#3498db', 4: '#f39c12',
        3: '#e67e22', 2: '#e74c3c', 1: '#c0392b'
    };
    
    return $('<span class="d-flex align-items-center">')
        .append($('<span class="badge me-1" style="background: ' + colors[ratingValue] + ';">' + ratingValue + '/7</span>'))
        .append(' ' + rating.text);
}

// دالة الطباعة
function printReport() {
    localStorage.setItem('performance_project_id', '{{ $selectedProjectId }}');
    localStorage.setItem('performance_period', '{{ $selectedPeriod }}');
    
    var printContent = document.getElementById('printReport').innerHTML;
    var originalContent = document.body.innerHTML;
    
    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = originalContent;
    window.location.reload();
}

// CSS إضافي للأيقونات والتنسيقات
$('<style>')
    .prop('type', 'text/css')
    .html(`
        .bg-white-20 { background: rgba(255,255,255,0.2); }
        .col-lg-1-7 { width: 14.2857%; }
        @media (max-width: 768px) {
            .col-lg-1-7 { width: 50%; }
        }
    `)
    .appendTo('head');
</script>

@endsection