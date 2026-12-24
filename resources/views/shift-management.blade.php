@extends('layouts.app')

@section('title', 'تغيير الشيفت الجماعي')

@section('content')
<div class="container-fluid py-4">
    {{-- رأس الصفحة مع ترحيب --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0" style="color: #2c3e50;">
                        <i class="fas fa-exchange-alt me-2" style="color: #3498db;"></i>
                        إدارة الشيفتات الجماعية
                    </h2>
                    <p class="text-muted mt-1">تغيير متعدد للشيفتات بسهولة واحترافية</p>
                </div>
                <div class="d-none d-sm-block">
                    <span class="badge bg-light text-dark p-3 shadow-sm">
                        <i class="fas fa-clock me-2" style="color: #27ae60;"></i>
                        {{ now()->format('Y/m/d') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- بطاقة إحصائيات سريعة --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-uppercase mb-2">إجمالي الموظفين</h6>
                            <h3 class="text-white mb-0">{{ $employeesByCurrentShift->sum(fn($group) => $group->count()) }}</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-users fa-3x text-white opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-uppercase mb-2">عدد الشيفتات</h6>
                            <h3 class="text-white mb-0">{{ $employeesByCurrentShift->count() }}</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-clock fa-3x text-white opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-uppercase mb-2">الأقسام</h6>
                            <h3 class="text-white mb-0">{{ $employeesByCurrentShift->flatten()->pluck('department_id')->unique()->count() }}</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-building fa-3x text-white opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-0 shadow-sm" style="background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-uppercase mb-2">تغييرات اليوم</h6>
                            <h3 class="text-white mb-0">0</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-history fa-3x text-white opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- بطاقة الفلترة المتقدمة --}}
    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <h5 class="mb-0" style="color: #2c3e50;">
                <i class="fas fa-filter me-2" style="color: #3498db;"></i>
                تصفية البيانات
            </h5>
        </div>
        <div class="card-body px-4">
            <form method="GET" action="{{ route('shift-management.index') }}" id="filterForm">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="form-label fw-bold text-muted mb-2">المشروع</label>
                            <select name="project_id" id="project_id" class="form-select form-select" style="border-radius: 10px; border: 1px solid #e0e0e0;">
                                <option value="">-- اختر المشروع --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="form-label fw-bold text-muted mb-2">القسم</label>
                            <select name="department_id" id="department_id" class="form-select form-select" style="border-radius: 10px; border: 1px solid #e0e0e0;">
                                <option value="">-- كل الأقسام --</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn w-100" style="border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="fas fa-search me-2"></i>
                            عرض الموظفين
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-lg" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($employeesByCurrentShift->isNotEmpty())
        {{-- شريط الأدوات السريعة --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold text-primary">
                            <i class="fas fa-users me-2"></i>
                            تم العثور على {{ $employeesByCurrentShift->sum(fn($group) => $group->count()) }} موظف
                        </span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="expandAll()">
                            <i class="fas fa-expand-alt me-1"></i> توسيع الكل
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="collapseAll()">
                            <i class="fas fa-compress-alt me-1"></i> طي الكل
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('shift-management.update') }}" id="updateShiftForm">
            @csrf
            <input type="hidden" name="project_id" value="{{ request('project_id') }}">
            <input type="hidden" name="department_id" value="{{ request('department_id') }}">

            {{-- عرض مجموعات الشيفتات --}}
            @foreach($employeesByCurrentShift as $shiftId => $employees)
                @php
                    $currentShift = $employees->first()->shift;
                    $shiftName = $currentShift ? $currentShift->name : 'بدون شيفت';
                    $shiftColor = $currentShift ? 'primary' : 'secondary';
                    $shiftId = $currentShift ? $currentShift->id : 'no_shift';
                    $colors = ['primary', 'success', 'info', 'warning', 'danger'];
                    $randomColor = $colors[$loop->index % count($colors)];
                @endphp

                <div class="card border-0 shadow-lg mb-4 shift-group-card" style="border-radius: 15px; overflow: hidden;">
                    {{-- Header متطور مع ألوان مميزة --}}
                    <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); cursor: pointer;" onclick="toggleCard(this)">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-{{ $shiftColor }} text-white d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1 fw-bold">
                                        الشيفت الحالي: 
                                        <span class="badge bg-{{ $shiftColor }} ms-2" style="font-size: 14px;">{{ $shiftName }}</span>
                                    </h5>
                                    <div class="d-flex align-items-center text-muted small">
                                        <i class="fas fa-users me-1"></i>
                                        <span>{{ $employees->count() }} موظف</span>
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-building me-1"></i>
                                        <span>{{ $employees->pluck('department.name')->unique()->count() }} أقسام</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light text-dark p-2 ms-3">
                                    <i class="fas fa-chevron-down toggle-icon"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Body مع خيارات التغيير --}}
                    <div class="card-body p-4 toggle-content" style="display: block;">
                        {{-- شريط التحكم في المجموعة --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-5">
                                <label class="form-label fw-bold text-muted mb-2">
                                    <i class="fas fa-exchange-alt me-1 text-{{ $shiftColor }}"></i>
                                    تغيير إلى:
                                </label>
                                <select name="changes[{{ $loop->index }}][new_shift_id]" 
                                        class="form-select form-select shift-select" 
                                        style="border-radius: 10px; border: 2px solid #e0e0e0;">
                                    <option value="">-- لا تغيير (إبقاء الشيفت الحالي) --</option>
                                    @foreach($shifts as $shift)
                                        <option value="{{ $shift->id }}" 
                                                {{ $currentShift && $shift->id == $currentShift->id ? 'disabled' : '' }}
                                                data-color="{{ $randomColor }}">
                                            {{ $shift->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted mt-1 d-block">
                                    <i class="fas fa-info-circle me-1"></i>
                                    إذا لم تختر شيفت جديد، سيبقى الموظفون على شيفتهم الحالية
                                </small>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold text-muted mb-2">
                                    <i class="fas fa-pen me-1"></i>
                                    سبب التغيير:
                                </label>
                                <input type="text" 
                                       name="changes[{{ $loop->index }}][reason]" 
                                       class="form-control form-control" 
                                       placeholder="أدخل سبب التغيير (اختياري)"
                                       style="border-radius: 10px; border: 2px solid #e0e0e0;">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-check form-switch">
                                    <input class="form-check-input group-selector" 
                                           type="checkbox" 
                                           id="selectAll_{{ $loop->index }}" 
                                           data-group="{{ $loop->index }}"
                                           style="transform: scale(1.5);">
                                    <label class="form-check-label ms-2 fw-bold" for="selectAll_{{ $loop->index }}">
                                        تحديد الكل
                                    </label>
                                </div>
                            </div>
                            <input type="hidden" name="changes[{{ $loop->index }}][old_shift_id]" value="{{ $shiftId }}">
                        </div>

                        {{-- جدول الموظفين بتصميم حديث --}}
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-striped align-middle DataTable">
                                <thead style="background-color: #343a40 !important; color: #ffffff !important;">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th style="width: 50px;">
                                            <div class="form-check">
                                                <input class="form-check-input group-checker" type="checkbox" data-group="{{ $loop->index }}">
                                            </div>
                                        </th>
                                        
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">الشيفت الحالي</th>
                                        <th class="text-center">الشيفت الجديد</th>
                                        <th class="text-center">الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($employees as $employee)
                                        @php
                                                $isInactive = !$employee->is_active; // تحديد إذا كان الموظف غير نشط
                                        @endphp
                                         <tr class="employee-row {{ $isInactive ? 'inactive-employee' : '' }}" data-employee-id="{{ $employee->id }}"data-is-active="{{ $employee->is_active }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                            <div class="form-check">
                                                <input type="checkbox" 
                                                       name="changes[{{ $loop->parent->index }}][employee_ids][]" 
                                                       value="{{ $employee->id }}" 
                                                       class="form-check-input employee-checkbox group-{{ $loop->parent->index }}"
                                                       checked>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-{{ $shiftColor }} text-white me-2">
                                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold employee-name {{ $isInactive ? 'text-danger' : '' }}">
                                                        {{ $employee->name }}
                                                        @if($isInactive)
                                                            <span class="badge bg-danger bg-opacity-10 text-danger ms-2" style="font-size: 11px;">
                                                                <i class="fas fa-user-slash me-1"></i>
                                                                غير نشط
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <small class="text-muted">EMP-{{ $employee->id ?? 'غير محدد' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                            <td>
                                                <span class="badge bg-light text-dark p-2">
                                                    <i class="fas fa-building me-1 text-{{ $shiftColor }}"></i>
                                                    {{ $employee->department->name ?? '—' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $shiftColor }} p-2">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ $employee->shift->name ?? 'لا يوجد' }}
                                                </span>
                                            </td>
                                            <td class="new-shift-preview" id="preview-{{ $employee->id }}">
                                                <span class="text-muted fst-italic">
                                                    <i class="fas fa-minus-circle me-1"></i>
                                                    سيبقى كما هو
                                                </span>
                                            </td>
                                            <td>
                                                <div class="status-indicator" id="status-{{ $employee->id }}">
                                                    <span class="badge bg-info bg-opacity-10 text-info">
                                                        <i class="fas fa-pause-circle me-1"></i>
                                                        بدون تغيير
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- أزرار الإجراءات النهائية --}}
            <div class="card border-0 shadow-lg mt-4" style="border-radius: 15px;">
                {{-- حقل تاريخ التغيير --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2">
                <label class="fw-bold text-muted mb-2 mb-md-0">
                    <i class="fas fa-calendar-alt me-1" style="color: #667eea;"></i>
                    تاريخ التغيير:
                </label>
            </div>
            <div class="col-md-4">
                <input type="date" 
                       name="change_date" 
                       id="change_date" 
                       class="form-control form-control" 
                       value="{{ now()->format('Y-m-d') }}"
                       style="border-radius: 10px; border: 2px solid #e0e0e0; background: white;">
            </div>
            <div class="col-md-6">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    يمكنك تعديل التاريخ إذا كان التغيير بأثر رجعي
                </small>
            </div>
        </div>
    </div>
</div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="selected-count-info">
                                <span class="fw-bold text-success" id="selectedToChange">0</span>
                                <span class="text-muted">موظف سيتم تغيير شيفتهم</span>
                                <small class="text-muted ms-2" id="selectedTotal">(إجمالي المحدد: 0)</small>
                            </div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 0%;" id="selectionProgress"></div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <button type="submit" class="btn btn-success btn px-5" style="border-radius: 10px;">
                                <i class="fas fa-save me-2"></i>
                                تنفيذ التغييرات
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn px-4" style="border-radius: 10px;">
                                <i class="fas fa-undo me-2"></i>
                                إلغاء
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @elseif(request()->has('project_id'))
        <div class="card border-0 shadow-lg" style="border-radius: 15px;">
            <div class="card-body text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076478.png" alt="No data" style="width: 100px; opacity: 0.5;">
                <h5 class="mt-4 text-muted">لا يوجد موظفين نشطين في هذا القسم/المشروع</h5>
                <p class="text-muted">يرجى تغيير معايير البحث أو إضافة موظفين أولاً</p>
                <button class="btn btn-primary mt-3" onclick="window.location.href='{{ route('shift-management.index') }}'">
                    <i class="fas fa-redo me-2"></i>
                    إعادة تعيين
                </button>
            </div>
        </div>
    @endif
</div>

{{-- مودال تأكيد التغييرات المتقدم --}}
<div class="modal fade" id="confirmChangesModal" tabindex="-1" aria-labelledby="confirmChangesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0;">
                <h5 class="modal-title" id="confirmChangesModalLabel">
                    <i class="fas fa-clipboard-check me-2"></i>
                    تأكيد تغيير الشيفتات
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                {{-- ملخص سريع --}}
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-success bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">سيتم تغييرهم</h6>
                                <h3 class="fw-bold text-success" id="modalToChange">0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-warning bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">عدد الشيفتات المتأثرة</h6>
                                <h3 class="fw-bold text-warning" id="modalAffectedShifts">0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">إجمالي المحدد</h6>
                                <h3 class="fw-bold text-info" id="modalTotalSelected">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- تفاصيل التغييرات --}}
                <ul class="nav nav-tabs" id="confirmTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary" type="button" role="tab">
                            <i class="fas fa-list-alt me-1"></i>
                            ملخص التغييرات
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">
                            <i class="fas fa-users me-1"></i>
                            قائمة الموظفين
                        </button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="confirmTabsContent">
                    {{-- تبويب الملخص --}}
                    <div class="tab-pane fade show active" id="summary" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">الشيفت الحالي</th>
                                        <th class="text-center">الشيفت الجديد</th>
                                        <th class="text-center">عدد الموظفين</th>
                                        <th class="text-center">السبب</th>
                                    </tr>
                                </thead>
                                <tbody id="summaryTableBody">
                                    {{-- هنا سيتم إضافة الصفوف ديناميكياً --}}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- تبويب التفاصيل --}}
                    <div class="tab-pane fade" id="details" role="tabpanel">
                        <div class="table-responsive" style="max-height: 400px;">
                            <table class="table table-hover table-striped">
                                <thead class="table-dark" style="position: sticky; top: 0;">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">الشيفت الحالي</th>
                                        <th class="text-center">الشيفت الجديد</th>
                                        <th class="text-center">السبب</th>
                                    </tr>
                                </thead>
                                <tbody id="detailsTableBody">
                                    {{-- هنا سيتم إضافة صفوف الموظفين الذين سيتم تغييرهم فقط --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- أسباب إضافية --}}
                <div class="mt-4 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="fw-bold text-muted mb-2">
                                <i class="fas fa-sticky-note me-1"></i>
                                ملاحظات إضافية (ستضاف لجميع التغييرات):
                            </label>
                            <textarea id="globalReason" class="form-control" rows="2" placeholder="أضف ملاحظات عامة..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    إلغاء
                </button>
                <button type="button" class="btn btn-success" id="confirmSaveBtn">
                    <i class="fas fa-check-circle me-1"></i>
                    تأكيد وحفظ التغييرات
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-xl {
        max-width: 90%;
    }
    .table thead th {
        background-color: #343a40;
        color: white;
    }
    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
    }
    .nav-tabs .nav-link.active {
        color: #667eea;
        border-bottom: 2px solid #667eea;
    }
    .badge-change {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
    }
    table.table thead th {
        background-color: #343a40 !important;
        color: #ffffff !important;
    }
    .stats-card {
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }
    .stats-icon {
        opacity: 0.3;
        transition: all 0.3s ease;
    }
    .stats-card:hover .stats-icon {
        opacity: 0.8;
        transform: scale(1.1);
    }
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
    }
    .shift-group-card {
        transition: all 0.3s ease;
    }
    .shift-group-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    .form-select, .form-control {
        transition: all 0.3s ease;
    }
    .form-select:focus, .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    .employee-row {
        transition: all 0.2s ease;
    }
    .employee-row:hover {
        background-color: #f8f9fa;
    }
    .badge {
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 8px;
    }
    .toggle-icon {
        transition: transform 0.3s ease;
    }
    .collapsed .toggle-icon {
        transform: rotate(-90deg);
    }
    .collapsed .toggle-content {
        display: none !important;
    }
    .opacity-50 {
        opacity: 0.5;
    }
    .bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-success { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .bg-info { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .bg-warning { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
    .bg-danger { background: linear-gradient(135deg, #f43b47 0%, #453a94 100%); }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        let dataTable; // متغير لتخزين الـ DataTable
        
        // تحميل الأقسام عند اختيار المشروع
        function loadDepartments(projectId, selectedDepartmentId = '') {
            if (projectId) {
                $.ajax({
                    url: '{{ route("shift-management.departments-by-project") }}',
                    type: 'GET',
                    data: { project_id: projectId },
                    beforeSend: function() {
                        $('#department_id').html('<option value="">جاري التحميل...</option>');
                    },
                    success: function(data) {
                        let options = '<option value="">-- كل الأقسام --</option>';
                        $.each(data, function(key, department) {
                            let selected = (department.id == selectedDepartmentId) ? 'selected' : '';
                            options += `<option value="${department.id}" ${selected}>${department.name}</option>`;
                        });
                        $('#department_id').html(options);
                    }
                });
            } else {
                $('#department_id').html('<option value="">-- كل الأقسام --</option>');
            }
        }

        // تحميل الأقسام عند بدء الصفحة
        let initialProjectId = $('#project_id').val();
        let initialDepartmentId = '{{ request("department_id") }}';
        if (initialProjectId) {
            loadDepartments(initialProjectId, initialDepartmentId);
        }

        // عند تغيير المشروع
        $('#project_id').change(function() {
            loadDepartments($(this).val());
        });

        // دالة لتهيئة الـ DataTable لكل جدول
        // دالة لتهيئة الـ DataTable لكل جدول - مع مراعاة الـ DataTables الموجودة
function initializeDataTables() {
    $('.DataTable').each(function(index) {
        // التحقق إذا كان الجدول هو attendanceTable
        if ($(this).attr('id') === 'attendanceTable') return;
        
        // التحقق إذا كان الجدول مهيأ بالفعل كـ DataTable
        if ($.fn.DataTable.isDataTable(this)) {
            // إذا كان مهيأ، قم بتخزينه فقط
            let existingTable = $(this).DataTable();
            if (index === 0) {
                dataTable = existingTable;
            }
        } else {
            // إذا لم يكن مهيأ، قم بتهيئته
            let table = $(this).DataTable({
                "pageLength": 100,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "الكل"]],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
                },
                "dom": '<"top-bar d-flex justify-content-between align-items-center mb-3"lfB>rt<"bottom-bar d-flex justify-content-between align-items-center mt-3"ip>',
                "drawCallback": function(settings) {
                    // إعادة ترقيم الصفوف
                    let api = this.api();
                    let startIndex = api.page.info().start;
                    api.rows({ page: 'current' }).nodes().each(function(node, index) {
                        $(node).find('td:first').html(startIndex + index + 1);
                    });
                    
                    // إعادة ربط الأحداث بعد إعادة رسم الجدول
                    reattachEvents();
                }
            });
            
            if (index === 0) {
                dataTable = table;
            }
        }
    });
    
    // ربط الأحداث لأول مرة
    reattachEvents();
}

        // دالة لإعادة ربط الأحداث
        // دالة لإعادة ربط الأحداث - مع التأكد من عدم التكرار
function reattachEvents() {
    // إزالة الأحداث القديمة أولاً
    $('.shift-select').off('change');
    $('.group-selector').off('change');
    $('.group-checker').off('change');
    $('.employee-checkbox').off('change');
    
    // إعادة ربط حدث تغيير الشيفت
    $('.shift-select').on('change', function() {
        updateShiftPreviews($(this));
        updateSelectionCount();
    });

    // إعادة ربط حدث group-selector
    $('.group-selector').on('change', function() {
        let groupIndex = $(this).data('group');
        let isChecked = $(this).prop('checked');
        
        // البحث عن جميع checkboxes في نفس المجموعة
        $(`.group-${groupIndex}`).prop('checked', isChecked);
        
        let groupCard = $(this).closest('.shift-group-card');
        let shiftSelect = groupCard.find('.shift-select');
        updateShiftPreviews(shiftSelect);
        updateSelectionCount();
    });

    // إعادة ربط حدث group-checker
    $('.group-checker').on('change', function() {
        let groupIndex = $(this).data('group');
        let isChecked = $(this).prop('checked');
        
        // البحث عن جميع checkboxes في نفس المجموعة
        $(`.group-${groupIndex}`).prop('checked', isChecked);
        
        let groupCard = $(this).closest('.shift-group-card');
        let shiftSelect = groupCard.find('.shift-select');
        updateShiftPreviews(shiftSelect);
        
        // تحديث حالة group-selector
        let allChecked = true;
        $(`.group-${groupIndex}`).each(function() {
            if (!$(this).prop('checked')) {
                allChecked = false;
            }
        });
        $(`.group-selector[data-group="${groupIndex}"]`).prop('checked', allChecked);
        
        updateSelectionCount();
    });

    // إعادة ربط حدث employee-checkbox
    $('.employee-checkbox').on('change', function() {
        let groupCard = $(this).closest('.shift-group-card');
        let groupIndex = $(this).attr('class').match(/group-(\d+)/)[1];
        let shiftSelect = groupCard.find('.shift-select');
        
        updateShiftPreviews(shiftSelect);
        
        // تحديث حالة group-checker و group-selector
        let allChecked = true;
        $(`.group-${groupIndex}`).each(function() {
            if (!$(this).prop('checked')) {
                allChecked = false;
            }
        });
        $(`.group-selector[data-group="${groupIndex}"]`).prop('checked', allChecked);
        $(`.group-checker[data-group="${groupIndex}"]`).prop('checked', allChecked);
        
        updateSelectionCount();
    });
}

        // تحديث معاينة الشيفت الجديد وحالة الموظفين
        function updateShiftPreviews(selectElement) {
            let newShiftId = selectElement.val();
            let newShiftText = selectElement.find('option:selected').text();
            let groupCard = selectElement.closest('.shift-group-card');
            
            // تحديث المعاينة لجميع الموظفين (بما فيهم في الصفحات المخفية)
            groupCard.find('.employee-checkbox').each(function() {
                let employeeId = $(this).val();
                let isChecked = $(this).prop('checked');
                
                if (newShiftId) {
                    if (isChecked) {
                        groupCard.find(`#preview-${employeeId}`).html(`<span class="badge bg-success p-2">${newShiftText}</span>`);
                        groupCard.find(`#status-${employeeId}`).html(`
                            <span class="badge bg-success bg-opacity-10 text-success">
                                <i class="fas fa-check-circle me-1"></i>
                                سيتم تغييره
                            </span>
                        `);
                    } else {
                        groupCard.find(`#preview-${employeeId}`).html('<span class="text-muted fst-italic">لن يتغير</span>');
                        groupCard.find(`#status-${employeeId}`).html(`
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                <i class="fas fa-ban me-1"></i>
                                غير محدد
                            </span>
                        `);
                    }
                } else {
                    if (isChecked) {
                        groupCard.find(`#preview-${employeeId}`).html('<span class="text-muted fst-italic">سيبقى كما هو</span>');
                        groupCard.find(`#status-${employeeId}`).html(`
                            <span class="badge bg-info bg-opacity-10 text-info">
                                <i class="fas fa-pause-circle me-1"></i>
                                بدون تغيير
                            </span>
                        `);
                    } else {
                        groupCard.find(`#preview-${employeeId}`).html('<span class="text-muted fst-italic">لن يتغير</span>');
                        groupCard.find(`#status-${employeeId}`).html(`
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                <i class="fas fa-ban me-1"></i>
                                غير محدد
                            </span>
                        `);
                    }
                }
            });
        }

        // تحديث عدد المختارين (يأخذ في الاعتبار جميع الصفحات)
        function updateSelectionCount() {
            let totalToChange = 0;
            let totalSelected = 0;
            
            $('.shift-group-card').each(function() {
                let groupCard = $(this);
                let shiftSelect = groupCard.find('.shift-select');
                let hasNewShift = shiftSelect.val() ? true : false;
                
                groupCard.find('.employee-checkbox:checked').each(function() {
                    totalSelected++;
                    if (hasNewShift) {
                        totalToChange++;
                    }
                });
            });
            
            $('#selectedToChange').text(totalToChange);
            $('#selectedTotal').text(`(إجمالي المحدد: ${totalSelected})`);
            
            let totalEmployees = {{ $employeesByCurrentShift->sum(fn($group) => $group->count()) }};
            let percentage = totalEmployees > 0 ? (totalToChange / totalEmployees) * 100 : 0;
            $('#selectionProgress').css('width', percentage + '%');
        }

        // تجهيز بيانات المودال (يجمع من جميع الصفحات)
        function prepareModalData() {
            let changes = [];
            
            $('.shift-group-card').each(function(groupIndex) {
                let groupCard = $(this);
                let shiftSelect = groupCard.find('.shift-select');
                let newShiftId = shiftSelect.val();
                
                if (newShiftId) {
                    let newShiftText = shiftSelect.find('option:selected').text();
                    let oldShiftId = groupCard.find('input[name$="[old_shift_id]"]').val();
                    let oldShiftText = groupCard.find('.badge.bg-primary, .badge.bg-secondary').first().text().trim();
                    let reason = groupCard.find('input[name^="changes"][name$="[reason]"]').val();
                    
                    let employees = [];
                    let employeeIds = [];
                    
                    groupCard.find('.employee-checkbox:checked').each(function() {
                        let employeeId = $(this).val();
                        let employeeRow = $(this).closest('tr');
                        let employeeName = employeeRow.find('td:eq(2) .fw-bold').text(); // تعديل index
                        let departmentName = employeeRow.find('td:eq(3) .badge').text().trim(); // تعديل index
                        let currentShift = employeeRow.find('td:eq(4) .badge').text().trim(); // تعديل index
                        
                        employees.push({
                            id: employeeId,
                            name: employeeName,
                            department: departmentName,
                            current_shift: currentShift
                        });
                        
                        employeeIds.push(employeeId);
                    });
                    
                    if (employees.length > 0) {
                        changes.push({
                            old_shift_id: oldShiftId,
                            new_shift_id: newShiftId,
                            old_shift_text: oldShiftText,
                            new_shift_text: newShiftText,
                            employee_ids: employeeIds,
                            employees: employees,
                            reason: reason || ''
                        });
                    }
                }
            });
            
            return {
                changes: changes,
                summary: {
                    to_change: changes.reduce((sum, c) => sum + c.employees.length, 0),
                    affected_shifts: changes.length,
                    total_selected: $('.employee-checkbox:checked').length
                }
            };
        }

        // دالة تحديث عرض المودال
        function updateModalDisplay(data) {
            $('#modalToChange').text(data.summary.to_change);
            $('#modalAffectedShifts').text(data.summary.affected_shifts);
            $('#modalTotalSelected').text(data.summary.total_selected);
            
            let summaryHtml = '';
            data.changes.forEach(change => {
                summaryHtml += `
                    <tr>
                        <td><span class="badge bg-secondary">${change.old_shift_text}</span></td>
                        <td><span class="badge bg-success">${change.new_shift_text}</span></td>
                        <td><span class="badge bg-primary">${change.employees.length} موظف</span></td>
                        <td>${change.reason || '<span class="text-muted">بدون سبب</span>'}</td>
                    </tr>
                `;
            });
            $('#summaryTableBody').html(summaryHtml);
            
            let detailsHtml = '';
            data.changes.forEach((change, groupIdx) => {
                change.employees.forEach((emp, empIdx) => {
                    detailsHtml += `
                        <tr>
                            <td>${groupIdx + 1}.${empIdx + 1}</td>
                            <td>${emp.name}</td>
                            <td>${emp.department}</td>
                            <td><span class="badge bg-secondary">${emp.current_shift}</span></td>
                            <td><span class="badge bg-success">${change.new_shift_text}</span></td>
                            <td>${change.reason || '<span class="text-muted">بدون سبب</span>'}</td>
                        </tr>
                    `;
                });
            });
            $('#detailsTableBody').html(detailsHtml);
        }

        // تعديل حدث submit النموذج
        $('#updateShiftForm').off('submit').on('submit', function(e) {
            e.preventDefault();
            
            let data = prepareModalData();
            
            if (data.summary.to_change === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'لا توجد تغييرات',
                    text: 'لم تقم بتحديد أي موظف مع شيفت جديد لتغييره',
                    confirmButtonColor: '#667eea'
                });
                return false;
            }
            
            window.modalData = data;
            updateModalDisplay(data);
            $('#confirmChangesModal').modal('show');
        });

        // حدث زر التأكيد
        $('#confirmSaveBtn').click(function() {
            let globalReason = $('#globalReason').val();
            let changeDate = $('#change_date').val();
            let data = window.modalData;
            
            if (!changeDate) {
                Swal.fire({
                    icon: 'warning',
                    title: 'تنبيه',
                    text: 'الرجاء إدخال تاريخ التغيير',
                    confirmButtonColor: '#667eea'
                });
                return false;
            }
            
            if (globalReason) {
                data.changes.forEach(change => {
                    if (change.reason) {
                        change.reason += ' - ' + globalReason;
                    } else {
                        change.reason = globalReason;
                    }
                });
            }
            
            $.ajax({
                url: '{{ route("shift-management.update") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    changes: data.changes.map(c => ({
                        old_shift_id: c.old_shift_id,
                        new_shift_id: c.new_shift_id,
                        employee_ids: c.employee_ids,
                        reason: c.reason
                    })),
                    change_date: changeDate,
                    project_id: '{{ request('project_id') }}',
                    department_id: '{{ request('department_id') }}'
                },
                beforeSend: function() {
                    $('#confirmChangesModal').modal('hide');
                    Swal.fire({
                        title: 'جاري حفظ التغييرات...',
                        html: 'يرجى الانتظار',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الحفظ بنجاح',
                        text: response.message || 'تم تغيير الشيفتات بنجاح',
                        confirmButtonColor: '#28a745'
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: xhr.responseJSON?.message || 'حدث خطأ أثناء الحفظ',
                        confirmButtonColor: '#dc3545'
                    });
                }
            });
        });

        setTimeout(function() {
    initializeDataTables();
    updateSelectionCount();
}, 100);
        // تحديث العدد الأولي
        updateSelectionCount();
    });

    // وظائف طي وتوسيع البطاقات
    function toggleCard(header) {
        $(header).closest('.shift-group-card').find('.toggle-content').slideToggle(300);
        $(header).find('.toggle-icon').toggleClass('fa-chevron-down fa-chevron-up');
    }

    function expandAll() {
        $('.toggle-content').slideDown(300);
        $('.toggle-icon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }

    function collapseAll() {
        $('.toggle-content').slideUp(300);
        $('.toggle-icon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    }
</script>
@endsection