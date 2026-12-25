@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('title', 'إدارة الحضور والانصراف')
@section('content')
    <div class="container-fluid">
        @include('attendance.notify-toggle')

        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="alert bg-dark text-white position-relative text-center rounded-top py-4">
                @can('تسجيل حضور VIP')
                    <a href="{{ route('vip_attendance.index') }}"
                       class="btn btn-info position-absolute start-0 top-50 translate-middle-y ms-3 locked-sensitive shadow-sm">
                        <i class="fas fa-star me-1"></i> تسجيل حضور VIP
                    </a>
                    @endcan

                    <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i>إدارة الحضور والانصراف</h4>

                    <button class="btn btn-secondary position-absolute end-0 top-50 translate-middle-y me-3 shadow-sm"
                            onclick="printTable()">
                        <i class="fas fa-print me-1"></i> طباعة
                    </button>
                </div>

                <div class="card-body" id="container">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-times-circle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-triangle me-1"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                        </div>
                    @endif
                    @if (!\App\Models\Setting::isLatePenaltiesEnabled())
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>خصومات التأخير موقوفة حالياً. يمكن تفعيلها من <a href="{{ route('settings.index') }}" class="alert-link">صفحة الإعدادات</a>.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                        </div>
                    @endif

                    <!-- === ⭐⭐ لوحة الإحصائيات البصرية (5 مربعات بالصف) ========== -->
                    <div id="visualStatsDashboard" class="row g-2 mb-4" style="display: none;">
                        <!-- الصف الأول -->
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-white stat-card-hover" style="background: linear-gradient(135deg, #1cc88a, #13855c);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">حاضر</h6><h4 class="mb-0 fw-bold" id="stat-present">0</h4></div>
                                    <i class="fas fa-user-check fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-dark stat-card-hover" style="background: linear-gradient(135deg, #f6c23e, #dda20a);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">متأخر</h6><h4 class="mb-0 fw-bold" id="stat-late">0</h4></div>
                                    <i class="fas fa-clock fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-white stat-card-hover" style="background: linear-gradient(135deg, #e74a3b, #be2617);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">غائب</h6><h4 class="mb-0 fw-bold" id="stat-absent">0</h4></div>
                                    <i class="fas fa-user-times fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-white stat-card-hover" style="background: linear-gradient(135deg, #36b9cc, #258391);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">انصراف مبكر</h6><h4 class="mb-0 fw-bold" id="stat-early_leave">0</h4></div>
                                    <i class="fas fa-running fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-white stat-card-hover" style="background: linear-gradient(135deg, #4e73df, #224abe);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">إجازة طارئة</h6><h4 class="mb-0 fw-bold" id="stat-leave">0</h4></div>
                                    <i class="fas fa-umbrella-beach fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        <!-- الصف الثاني -->
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-white stat-card-hover" style="background: linear-gradient(135deg, #858796, #606372);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">إجازة مرضية</h6><h4 class="mb-0 fw-bold" id="stat-sick_leave">0</h4></div>
                                    <i class="fas fa-bed fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-white stat-card-hover" style="background: linear-gradient(135deg, #5a5c69, #383a44);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">مهمة عمل</h6><h4 class="mb-0 fw-bold" id="stat-on_mission">0</h4></div>
                                    <i class="fas fa-briefcase fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 stat-card-hover" style="background: linear-gradient(135deg, #ffffff, #e3e6f0); border:1px solid #ddd !important;">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small text-dark">VIP</h6><h4 class="mb-0 fw-bold text-danger" id="stat-vip">0</h4></div>
                                    <i class="fas fa-crown fa-2x" style="color: #e74a3b;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 stat-card-hover" style="background: linear-gradient(135deg, #f8f9fc, #e3e6f0); border:1px solid #ddd !important;">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small text-dark">مستثنى</h6><h4 class="mb-0 fw-bold text-primary" id="stat-excluded">0</h4></div>
                                    <i class="fas fa-user-shield fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-5ths">
                            <div class="card border-0 shadow-sm rounded-3 h-100 text-white stat-card-hover" style="background: linear-gradient(135deg, #000000, #434343);">
                                <div class="card-body d-flex align-items-center justify-content-between py-3">
                                    <div><h6 class="mb-0 fw-bold small">الإجمالي</h6><h4 class="mb-0 fw-bold" id="stat-total">0</h4></div>
                                    <i class="fas fa-users fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- === نهاية لوحة الإحصائيات ========== -->

                    @can('إضافة')
                        <button class="btn-modern w-100 mb-3 locked-sensitive" data-bs-toggle="modal" data-bs-target="#addAttendanceModal">
                            <i class="fas fa-plus-circle"></i> إضافة سجل حضور جديد
                        </button>
                    @endcan
                    <div id="month-locked-alert" class="alert alert-warning text-center mb-3 d-none">
                        <strong><i class="fas fa-lock me-1"></i> الشهر معتمد (مقفل)</strong><br>
                        لا يمكن إضافة أو تعديل أو حذف أي سجلات حضور في هذا الشهر.
                    </div>

                    <!-- === ⭐⭐ الفلاتر ========== -->
                    <div class="filters-panel card p-3 mb-3 border-0 shadow-sm rounded-3">
                        <h6 class="mb-3 text-white border-bottom border-light pb-2">
                            <i class="fas fa-filter me-2"></i>خيارات التصفية
                        </h6>
                        <div class="row mb-3 g-3">
                            <div class="col-md-4">
                                <label for="employeeFilter" class="form-label">
                                    <i class="fas fa-user me-1"></i> تصفية حسب الموظف:
                                </label>
                                <select id="employeeFilter" class="form-select select2">
                                    <option value="">الكل</option>
                                    @foreach ($employees as $emp)
                                        <option value="{{ $emp->name }}" data-employee-id="{{ $emp->id }}" data-job-number="{{ $emp->job_number ?: ('EMP-'.$emp->id) }}">
                                            {{ $emp->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="projectFilter" class="form-label">
                                    <i class="fas fa-project-diagram me-1"></i> تصفية حسب المشروع:
                                </label>
                                <select id="projectFilter" class="form-select">
                                    <option value="">الكل</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}" {{ $loop->first ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-building me-1"></i> فلتر الأقسام
                                </label>
                                <select name="department_filter" id="departmentFilter" class="form-select">
                                    <option value="all" {{ $selectedDepartmentFilter == 'all' ? 'selected' : '' }}>كل الأقسام</option>
                                    <option value="operational_only" {{ $selectedDepartmentFilter == 'operational_only' ? 'selected' : '' }}>
                                        القوة التشغيلية و العمالة فقط
                                    </option>
                                    <option value="except_operational" {{ $selectedDepartmentFilter == 'except_operational' ? 'selected' : '' }}>
                                        كل الأقسام ما عدا التشغيلية
                                    </option>
                                    <option disabled>──────────</option>
                                    @foreach($departments as $dept)
                                        @if(!str_contains($dept->name, 'القوة التشغيلية و العمالة'))
                                            <option value="dept_{{ $dept->id }}" {{ $selectedDepartmentFilter == 'dept_' . $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="mb-2 d-flex justify-content-center align-items-center gap-3">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="dateFilterType" id="filterByMonth" value="month" checked>
                                        <label class="form-check-label" for="filterByMonth">شهر</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="dateFilterType" id="filterByDay" value="day">
                                        <label class="form-check-label" for="filterByDay">يوم</label>
                                    </div>
                                </div>
                                <input type="text" id="dateFilter" class="form-control date-picker mx-auto text-center fw-bold" placeholder="اختر الشهر" style="max-width: 250px;">
                            </div>
                            <div class="col-md-4">
                                <label for="statusFilter" class="form-label">
                                    <i class="fas fa-toggle-on me-1"></i> تصفية حسب حالة الحضور:
                                </label>
                                <select id="statusFilter" class="form-select">
                                    <option value="">📋 الكل</option>
                                    <option value="present">✅ حاضر</option>
                                    <option value="absent">❌ غائب</option>
                                    <option value="late">⏰ متأخر</option>
                                    <option value="early_leave">🏃 انصراف مبكر</option>
                                    <option value="leave">🏖️ أجازة طارئة</option>
                                    <option value="sick_leave">🛏️ إجازة مرضية</option>
                                    <option value="unpaid_leave">⛔ إجازة بدون مرتب</option>
                                    <option value="on_mission">💼 مهمة بالخارج</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="activeFilter" class="form-label">
                                    <i class="fas fa-users-cog me-1"></i> تصفية حسب الحالة:
                                </label>
                                <select id="activeFilter" class="form-select">
                                    <option value="">👥 الكل</option>
                                    <option value="active">✅ نشط</option>
                                    <option value="inactive">❌ غير نشط</option>
                                    <option value="vip">👑 VIP</option>
                                    <option value="excluded">🛡️ مٌستثنى</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- === نهاية الفلاتر ========== -->

                    <div id="lateCount" class="alert alert-info text-center mb-2" style="display: none;">
                        <i class="fas fa-clock me-1"></i> عدد التأخيرات: <span id="lateCountValue">0</span>
                    </div>

                    <div class="table-responsive mt-3 table-scroll-clean">
                        <table class="table table-bordered table-striped text-center attendance-table w-100" id="attendanceTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center"><i class="fas fa-user-tie"></i><br>الموظف</th>
                                    <th class="text-center"><i class="fas fa-calendar-alt"></i><br>التاريخ</th>
                                    <th class="text-center"><i class="fas fa-sign-in-alt"></i><br>الحضور</th>
                                    <th class="text-center"><i class="fas fa-sign-out-alt"></i><br>الانصراف</th>
                                    <th class="text-center"><i class="fas fa-info-circle"></i><br>الحالة</th>
                                    <th class="text-center"><i class="fas fa-stopwatch"></i><br>الدقائق<br><small style="font-size:9px;opacity:.75;">(تأخير/مبكر/إضافي)</small></th>
                                    <th class="text-center"><i class="fas fa-gift"></i><br>المكافآت</th>
                                    <th class="text-center"><i class="fas fa-balance-scale"></i><br>الجزاءات</th>
                                    <th class="text-center"><i class="fas fa-user-shield"></i><br>المستخدم</th>
                                    <th class="text-center att-no-export"><i class="fas fa-cogs"></i><br>الإجراءات</th>
                                    <th class="text-center d-none">حالة</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة سجل حضور -->
    <div class="modal fade" id="addAttendanceModal" tabindex="-1" aria-labelledby="addAttendanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addAttendanceModalLabel"><i class="fas fa-plus-circle me-2"></i>إضافة سجل حضور جديد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addAttendanceForm" action="{{ route('attendances.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning leave-warning d-none" role="alert">
                            <i class="fas fa-exclamation-triangle me-1"></i> هذا الموظف لديه إجازة معتمدة في التاريخ المحدد.
                        </div>
                        <div class="alert alert-warning shift-warning d-none" role="alert">
                            <i class="fas fa-exclamation-triangle me-1"></i> لم يتم تعيين شيفت لهذا الموظف.
                        </div>
                        <div class="alert alert-warning holiday-warning d-none" role="alert">
                            <i class="fas fa-calendar-day me-1"></i> هذا اليوم هو <span class="holiday-type"></span> (<span class="holiday-day"></span>).
                        </div>
                        <div class="alert alert-danger attendance-exists-warning d-none" role="alert">
                            <i class="fas fa-times-circle me-1"></i> يوجد سجل حضور لهذا الموظف في هذا التاريخ.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">نوع الإدخال</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="action_type" id="check_in_out" value="check_in_out" checked>
                                    <label class="form-check-label" for="check_in_out">تسجيل حضور وانصراف</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="action_type" id="check_in_only" value="check_in_only">
                                    <label class="form-check-label" for="check_in_only">تسجيل حضور فقط</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="action_type" id="check_out_only" value="check_out_only">
                                    <label class="form-check-label" for="check_out_only">تسجيل انصراف فقط</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-md-8">
                                <label for="employee-select" class="form-label fw-bold">الموظف</label>
                                <select class="form-select" id="employee-select" name="employee_id" required>
                                    <option value="">اختر موظفًا</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            data-start-time="{{ optional($employee->shift)->start_time ?? '' }}"
                                            data-end-time="{{ optional($employee->shift)->end_time ?? '' }}"
                                            data-project-name="{{ optional($employee->project)->name ?? 'غير محدد' }}">
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="date-input" class="form-label fw-bold">التاريخ</label>
                                <input type="date" class="form-control" id="date-input" name="date" value="{{ date('Y-m-d') }}" data-allow-future required>
                            </div>
                        </div>
                        <div class="mb-3 text-center">
                            <span id="project-name" class="text-danger fw-bold" style="display: none;"></span>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-md-6" id="status-container">
                                <label for="status-select" class="form-label fw-bold">الحالة</label>
                                <select class="form-select" id="status-select" name="status" required>
                                    <option value="present">حاضر</option>
                                    <option value="absent">غائب</option>
                                    <option value="late" disabled>متأخر</option>
                                    <option value="early_leave" disabled>انصراف مبكر</option>
                                    <option value="leave">أجازة طارئة</option>
                                    <option value="sick_leave">إجازة مرضية</option>
                                    <option value="unpaid_leave">إجازة بدون مرتب</option>
                                    <option value="on_mission">مهمة بالخارج</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="notes-input" class="form-label fw-bold">ملاحظات</label>
                                <textarea class="form-control" id="notes-input" name="notes" rows="4">حضور يدوي</textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-md-6" id="check-in-container">
                                <label for="check-in-input" class="form-label fw-bold">وقت الحضور</label>
                                <input type="time" class="form-control" id="check-in-input" name="check_in">
                            </div>
                            <div class="col-md-6" id="check-out-container">
                                <label for="check-out-input" class="form-label fw-bold">وقت الانصراف</label>
                                <input type="time" class="form-control" id="check-out-input" name="check_out">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary submit-button"><i class="fas fa-save me-1"></i> حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- مودال تعديل سجل حضور -->
    <div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content edit-att-modal">
            <div class="modal-header edit-att-header">
                <h5 class="modal-title" id="editAttendanceModalLabel"><i class="fas fa-user-clock me-2"></i> تعديل سجل الحضور</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <form id="editAttendanceForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="attendance_id" id="edit_attendance_id">
                <div class="modal-body">
                    <div class="alert alert-warning holiday-warning" style="display: none;">
                        <i class="fas fa-calendar-day me-1"></i> هذا اليوم هو <span class="holiday-type"></span> (<span class="holiday-day"></span>). سيتم تطبيق مكافأة الإجازة.
                    </div>
                    <div class="alert alert-danger shift-warning" style="display: none;">
                        <i class="fas fa-exclamation-triangle me-1"></i> لم يتم تعيين شيفت لهذا الموظف.
                    </div>
                    <div class="alert alert-danger leave-warning" style="display: none;">
                        <i class="fas fa-times-circle me-1"></i> هذا الموظف في إجازة مُعتمدة. لا يمكن التعديل.
                    </div>
                    <div class="alert alert-danger attendance-exists-warning" style="display: none;">
                        <i class="fas fa-times-circle me-1"></i> يوجد سجل حضور آخر لهذا الموظف في هذا التاريخ.
                    </div>
                    <div class="alert alert-danger inactive-warning" style="display: none;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>تنبيه:</strong> هذا الموظف غير نشط حالياً.
                    </div>

                    <div class="text-center mb-3">
                        <span id="edit_project_name" class="edit-att-project" style="display: none;"></span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label edit-att-lbl-emp" for="edit_employee_id"><i class="fas fa-user me-1"></i> الموظف</label>
                            <select name="employee_id" class="form-control" id="edit_employee_id" required>
                                <option value="">اختر موظفًا</option>
                                @foreach ($allEmployees as $emp)
                                    <option value="{{ $emp->id }}"
                                        data-start-time="{{ optional($emp->shift)->start_time ?? '' }}"
                                        data-end-time="{{ optional($emp->shift)->end_time ?? '' }}"
                                        data-project-name="{{ optional($emp->project)->name ?? 'غير محدد' }}"
                                        data-is-active="{{ $emp->is_active ? 'active' : 'inactive' }}"
                                        data-job-number="{{ $emp->job_number ?: ('EMP-'.$emp->id) }}">
                                        {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label edit-att-lbl-date" for="edit_date"><i class="fas fa-calendar-alt me-1"></i> التاريخ</label>
                            <div class="edit-att-field edit-att-field-date">
                                <i class="fas fa-calendar-day"></i>
                                <input type="date" class="form-control" id="edit_date" name="date" data-allow-future required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label edit-att-lbl-status" for="edit_status"><i class="fas fa-clipboard-check me-1"></i> الحالة</label>
                            <select name="status" class="form-control text-center" id="edit_status" required>
                                <option value="present">✅ حاضر</option>
                                <option value="absent">❌ غائب</option>
                                <option value="late">⏰ متأخر</option>
                                <option value="early_leave">🏃 انصراف مبكر</option>
                                <option value="leave">🏖️ أجازة طارئة</option>
                                <option value="sick_leave">🛏️ إجازة مرضية</option>
                                <option value="unpaid_leave">⛔ إجازة بدون مرتب</option>
                                <option value="on_mission">💼 مهمة بالخارج</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label edit-att-lbl-notes" for="edit_notes"><i class="fas fa-comment-dots me-1"></i> ملاحظات</label>
                            <div class="edit-att-field edit-att-field-notes">
                                <i class="fas fa-pen"></i>
                                <textarea class="form-control" name="notes" id="edit_notes" rows="1">تعديل يدوي</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label edit-att-lbl-in" for="edit_check_in"><i class="fas fa-sign-in-alt me-1"></i> وقت الحضور</label>
                            <div class="edit-att-field edit-att-field-in">
                                <i class="fas fa-clock"></i>
                                <input type="time" class="form-control" id="edit_check_in" name="check_in">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label edit-att-lbl-out" for="edit_check_out"><i class="fas fa-sign-out-alt me-1"></i> وقت الانصراف</label>
                            <div class="edit-att-field edit-att-field-out">
                                <i class="fas fa-clock"></i>
                                <input type="time" class="form-control" id="edit_check_out" name="check_out">
                            </div>
                        </div>
                        <div class="col-12">
                            <small id="edit-time-hint" class="text-muted"></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn edit-att-save submit-button"><i class="fas fa-save me-1"></i> حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/index.js" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/style.css">

    <style>
        /* ⭐ تنسيقات المربعات لتكون 5 في الصف */
        .col-md-5ths {
            flex: 0 0 20%;
            max-width: 20%;
        }
        @media (max-width: 768px) {
            .col-md-5ths {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        .btn-modern {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: #fff;
            font-weight: bold;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            font-size: 16px;
        }
        .btn-modern:hover {
            background: linear-gradient(135deg, #1cc88a, #4e73df);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
        .btn-modern i { margin-left: 8px; }

        .select2-container--default .select2-selection--single {
            height: 46px;
            border: 1px solid #cfd8e3;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(26, 35, 48, 0.08);
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 44px;
            padding-right: 12px !important;
            padding-left: 28px !important;
            color: #1a2330;
            font-weight: 700;
            font-size: 14px;
            text-align: center !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #6c7a89;
            font-weight: 600;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px;
            left: 8px;
            right: auto;
        }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #36b9cc;
            box-shadow: 0 0 0 3px rgba(54, 185, 204, .18);
        }
        .select2-dropdown {
            z-index: 1060 !important;
            border: 1px solid #d5e2ea;
            border-radius: 14px;
            overflow: visible;
            box-shadow: 0 16px 36px rgba(26, 35, 48, 0.18);
            margin-top: 6px;
        }
        .select2-container--default .select2-search--dropdown {
            padding: 10px;
            background: linear-gradient(90deg, #e8f8fb, #f4f7fb);
        }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #cfe8ee !important;
            border-radius: 10px !important;
            padding: 8px 12px !important;
            font-family: Cairo, sans-serif;
            outline: none;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #36b9cc !important;
            box-shadow: 0 0 0 3px rgba(54, 185, 204, .15);
        }
        .select2-container--default .select2-results__option {
            padding: 5px 12px;
            font-weight: 600;
            color: #1a2330;
            border-bottom: 1px solid #f1f5f9;
            text-align: center !important;
        }
        .select2-container--default .select2-results__option:last-child {
            border-bottom: 0;
        }
        .select2-container--default .select2-results__option--highlighted,
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: linear-gradient(135deg, #258391, #36b9cc) !important;
            color: #fff !important;
        }
        .select2-container--default .select2-results__option--highlighted .att-center-opt,
        .select2-container--default .select2-results__option--highlighted .dir-opt,
        .select2-container--default .select2-results__option--highlighted .dir-opt-name {
            color: #fff !important;
        }
        .select2-container--default .select2-results__option[aria-selected=true] {
            background: #e8f8fb;
            color: #1a6b76;
        }
        .filters-panel .form-select {
            height: 46px;
            border-radius: 12px;
            font-weight: 700;
            color: #1a2330;
            padding-right: 14px;
            text-align: center !important;
            text-align-last: center !important;
        }
        .filters-panel .form-select option {
            text-align: center !important;
            text-align-last: center !important;
        }
        .dir-select2-dropdown .select2-results__option,
        .select2-results__option,
        .select2-results__option--selectable {
            text-align: center !important;
        }
        .dir-opt {
            display: flex;
            align-items: center;
            justify-content: center !important;
            gap: 10px;
            width: 100%;
            min-height: 26px;
        }
        .dir-opt-avatar {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0f3d6e, #1d6f9c);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .78rem;
            flex-shrink: 0;
        }
        .dir-opt-name { font-weight: 700; color: #0f3d6e; line-height: 1.3; }
        .dir-opt-job {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fdba74;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .2px;
            white-space: nowrap;
        }
        .dir-select2-dropdown {
            border: 0 !important;
            border-radius: 14px !important;
            box-shadow: 0 18px 40px rgba(15, 61, 110, .18) !important;
            z-index: 1060 !important;
        }
        .dir-select2-dropdown .select2-search--dropdown {
            padding: 10px;
            background: linear-gradient(90deg, #f0f7ff, #e8fbf6);
        }
        .dir-select2-dropdown .select2-search__field {
            border: 1px solid #cfe0ee !important;
            border-radius: 10px !important;
            padding: 8px 12px !important;
            text-align: center;
        }
        .dir-select2-dropdown .select2-results__option {
            padding: 5px 12px;
        }
        .dir-select2-dropdown .select2-results__option--highlighted,
        .dir-select2-dropdown .select2-results__option--highlighted[aria-selected] {
            background: linear-gradient(135deg, #0f3d6e, #0f766e) !important;
            color: #fff !important;
        }
        .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-name,
        .dir-select2-dropdown .select2-results__option--highlighted .att-center-opt {
            color: #fff !important;
        }
        .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-avatar { background: rgba(255,255,255,.2); }
        .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-job {
            background: rgba(255,255,255,.18);
            color: #ffedd5;
            border-color: rgba(255,255,255,.35);
        }
        .select2-container--default .dir-select2-selection {
            height: 46px !important;
            border: 1px solid #cfd8e3 !important;
            border-radius: 12px !important;
        }
        .select2-container--default .dir-select2-selection .select2-selection__rendered {
            line-height: 44px !important;
            text-align: center !important;
            padding-right: 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .dir-select2-selection .dir-opt { min-height: 28px; }
        .dir-select2-selection .dir-opt-avatar { width: 26px; height: 26px; border-radius: 8px; font-size: .7rem; }
        .att-center-opt {
            display: block;
            width: 100%;
            text-align: center !important;
        }
        #editAttendanceModal .edit-att-modal {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 22px 44px rgba(15, 61, 110, .2);
        }
        #editAttendanceModal .edit-att-header {
            background: linear-gradient(135deg, #0f3d6e, #1d6f9c);
            color: #fff;
            border: 0;
            padding: 16px 20px;
        }
        #editAttendanceModal .modal-title {
            font-weight: 800;
            color: #fff;
        }
        #editAttendanceModal .modal-body { padding: 22px 22px 8px; }
        #editAttendanceModal .form-label {
            display: block;
            width: 100%;
            text-align: center;
            color: #64748b;
            font-size: .8rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        #editAttendanceModal .edit-att-lbl-emp { color: #1d6f9c; }
        #editAttendanceModal .edit-att-lbl-date { color: #6366f1; }
        #editAttendanceModal .edit-att-lbl-status { color: #0f766e; }
        #editAttendanceModal .edit-att-lbl-notes { color: #c2410c; }
        #editAttendanceModal .edit-att-lbl-in { color: #15803d; }
        #editAttendanceModal .edit-att-lbl-out { color: #b45309; }
        #editAttendanceModal .form-control,
        #editAttendanceModal .select2-container--default .select2-selection--single {
            border-radius: 14px !important;
            min-height: 48px;
            text-align: center;
            text-align-last: center;
            box-shadow: none !important;
        }
        #editAttendanceModal #edit_employee_id + .select2-container .select2-selection--single {
            background: #eef7ff !important;
            border: 1px solid #93c5fd !important;
        }
        #editAttendanceModal #edit_status {
            background: #ecfdf5;
            border: 1px solid #6ee7b7 !important;
            color: #065f46;
            font-weight: 700;
        }
        #editAttendanceModal .form-control:focus {
            border-color: #36b9cc !important;
            box-shadow: 0 0 0 3px rgba(54, 185, 204, .15) !important;
        }
        #editAttendanceModal .edit-att-field {
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 14px;
            padding: 0 14px;
            min-height: 48px;
        }
        #editAttendanceModal .edit-att-field-date {
            background: #eef2ff;
            border: 1px solid #a5b4fc;
        }
        #editAttendanceModal .edit-att-field-date i { color: #4f46e5; }
        #editAttendanceModal .edit-att-field-notes {
            background: #fff7ed;
            border: 1px solid #fdba74;
        }
        #editAttendanceModal .edit-att-field-notes i { color: #ea580c; }
        #editAttendanceModal .edit-att-field-in {
            background: #ecfdf3;
            border: 1px solid #86efac;
        }
        #editAttendanceModal .edit-att-field-in i { color: #16a34a; }
        #editAttendanceModal .edit-att-field-out {
            background: #fff7ed;
            border: 1px solid #fbbf24;
        }
        #editAttendanceModal .edit-att-field-out i { color: #d97706; }
        #editAttendanceModal .edit-att-field i {
            width: 18px;
            text-align: center;
        }
        #editAttendanceModal .edit-att-field .form-control {
            border: 0 !important;
            min-height: 46px;
            box-shadow: none !important;
            background: transparent;
        }
        #editAttendanceModal .dir-opt-job {
            font-size: .62rem !important;
            font-weight: 700 !important;
            padding: 1px 7px !important;
            letter-spacing: 0;
            line-height: 1.4;
            max-width: 88px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #editAttendanceModal .dir-select2-selection .dir-opt-job {
            font-size: .58rem !important;
            padding: 1px 6px !important;
        }
        #editAttendanceModal .edit-att-project {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e8fbf6;
            color: #0f766e;
            border-radius: 999px;
            padding: 6px 12px;
            font-weight: 800;
            font-size: .8rem;
        }
        #editAttendanceModal .modal-footer {
            border: 0;
            padding: 8px 22px 20px;
            gap: 8px;
        }
        #editAttendanceModal .edit-att-save {
            background: #2563eb;
            color: #fff;
            border: 0;
            border-radius: 12px;
            font-weight: 800;
            padding: 10px 18px;
        }
        #editAttendanceModal .edit-att-save:hover { background: #1d4ed8; color: #fff; }
        #editAttendanceModal .edit-att-inactive {
            background: #fef2f2;
            color: #dc2626;
            border-radius: 999px;
            padding: 2px 8px;
            font-size: .72rem;
            font-weight: 800;
        }
        #editAttendanceModal .select2-container { width: 100% !important; }
        #editAttendanceModal .select2-container--default .select2-selection--single .select2-selection__rendered {
            text-align: center !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
        }
        #editAttendanceModal .alert {
            border: 0;
            border-radius: 12px;
            padding: 10px 12px;
        }
        #attendanceTable_wrapper .att-dt-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }
        #attendanceTable_wrapper .att-dt-search {
            flex: 1;
            display: flex;
            justify-content: center;
        }
        #attendanceTable_wrapper .att-dt-buttons .dt-buttons {
            display: flex;
            gap: 8px;
            margin: 0;
        }
        #attendanceTable_wrapper .att-dt-buttons .btn {
            border-radius: 10px;
            font-weight: 700;
            padding: 7px 14px;
        }
        #attendanceTable_wrapper .dataTables_filter {
            float: none;
            text-align: center;
            margin: 0;
        }
        #attendanceTable_wrapper .dataTables_filter label {
            display: inline-flex;
            align-items: center;
            margin: 0;
            font-size: 0;
            position: relative;
        }
        #attendanceTable_wrapper .dataTables_filter input {
            font-size: 14px !important;
            font-family: Cairo, sans-serif;
            font-weight: 600;
            color: #1a2330;
            width: 300px;
            height: 42px;
            border-radius: 999px;
            border: 1.5px solid #d5e2ea;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23258391' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242.656a5 5 0 1 1 0-10 5 5 0 0 1 0 10z'/%3E%3C/svg%3E") no-repeat;
            background-position: right 14px center;
            padding: 8px 42px 8px 16px;
            box-shadow: 0 4px 12px rgba(26, 35, 48, 0.08);
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease, width .2s ease;
        }
        #attendanceTable_wrapper .dataTables_filter input:focus {
            border-color: #36b9cc;
            box-shadow: 0 0 0 3px rgba(54, 185, 204, .18);
            width: 340px;
        }
        #attendanceTable_wrapper .dataTables_filter input::placeholder {
            color: #8aa0ad;
            font-weight: 600;
        }
        .form-control, .input-group-text { border-radius: 8px; transition: all 0.3s ease; }
        .form-control:focus { border-color: #007bff; box-shadow: 0 0 8px rgba(0, 123, 255, 0.3); }
        .form-label { color: #343a40; font-weight: bold; }
        .hidden { display: none !important; }
        .penalty-badge, .bonuses-badge {
            margin-bottom: 3px;
            display: block;
            padding: 4px 5px;
            width: 100%;
            text-align: center;
            box-sizing: border-box;
            font-size: 11px;
            line-height: 1.25;
            white-space: normal;
            word-break: keep-all;
        }
        .penalty-badge small, .bonuses-badge small {
            font-size: 10px;
            display: block;
            margin-top: 1px;
        }
        .form-check-inline { margin-right: 15px; }
        .form-check-label { font-size: 0.9rem; cursor: pointer; }
        .btn { border-radius: 8px; }

        .stat-card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
        }

        /* ===== لوحة الفلاتر ===== */
        .filters-panel {
            background: linear-gradient(to right, #36b9cc, #258391);
            color: #fff;
            box-shadow: 0 6px 20px rgba(37, 131, 145, 0.25);
        }
        .filters-panel .form-label {
            color: #fff;
            font-weight: 600;
            font-size: 13.5px;
            text-shadow: 0 1px 2px rgba(0,0,0,.15);
        }
        .filters-panel .form-select,
        .filters-panel .form-control {
            border: 1px solid rgba(255,255,255,.35);
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }
        .filters-panel .form-select:focus,
        .filters-panel .form-control:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 .2rem rgba(255,193,7,.3);
        }

        /* ===== حاوية الجدول ===== */
        .table-scroll-clean {
            overflow-x: auto;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }
        #attendanceTable_wrapper,
        #attendanceTable_wrapper .dataTables_scroll,
        #attendanceTable_wrapper .dataTables_scrollHead,
        #attendanceTable_wrapper .dataTables_scrollHeadInner,
        #attendanceTable_wrapper .dataTables_scrollHeadInner table,
        #attendanceTable_wrapper .dataTables_scrollBody,
        #attendanceTable_wrapper .dataTables_scrollBody table,
        #attendanceTable {
            width: 100% !important;
        }

        /* ===== جدول الشاشة ===== */
        .attendance-table {
            font-size: 16px;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            table-layout: auto;
            width: 100% !important;
            min-width: 100%;
            margin-bottom: 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }
        .attendance-table th,
        .attendance-table td {
            min-width: 0 !important;
            box-sizing: border-box;
        }

        .attendance-table thead th {
            background: linear-gradient(180deg, #232f3e 0%, #1a2330 100%) !important;
            color: #fff !important;
            font-weight: 700;
            font-size: 11.5px;
            vertical-align: middle;
            text-align: center;
            padding: 8px 3px;
            border-color: #2c3e50 !important;
            line-height: 1.2;
            white-space: normal;              /* ← التفاف بين الكلمات */
            word-break: keep-all;             /* ← منع تكسير الكلمة الواحدة */
            overflow-wrap: normal;
            hyphens: none;
        }
        .attendance-table thead th i {
            display: block;
            margin-bottom: 3px;
            font-size: 12.5px;
            opacity: .9;
        }
        .attendance-table thead th small {
            display: block;
            font-size: 9.5px;
            opacity: .8;
            margin-top: 2px;
            line-height: 1.1;
        }
        .attendance-table tbody tr {
            transition: background .15s ease;
        }
        .attendance-table tbody tr:nth-child(even) td { background: #f7f9fc; }
        .attendance-table tbody tr:hover td { background: #eef6fb !important; }
        .attendance-table tbody td {
            vertical-align: middle;
            padding: 7px 3px;
            border-color: #e3e6ea !important;
            font-size: 14.5px;
            text-align: center;
            word-break: keep-all;
            overflow-wrap: normal;
            line-height: 1.35;
        }

        /* عمود الموظف */
        .attendance-table td:nth-child(2),
        .attendance-table th:nth-child(2) {
            text-align: center !important;
            line-height: 1.35;
            padding: 6px 6px !important;
        }
        .attendance-table td:nth-child(2) > span {
            font-size: 13.5px;
            font-weight: 700;
            display: block;
            margin-bottom: 1px;
        }
        .attendance-table td:nth-child(2) small {
            font-size: 10.5px !important;
            display: block;
            line-height: 1.25;
        }
        .attendance-table td:nth-child(2) small.text-info {
            font-size: 10px !important;
            color: #0b7a8c !important;
        }

        .attendance-table .badge {
            font-size: 11px;
            padding: 4px 7px;
            display: inline-block;
            white-space: nowrap;
        }
        .attendance-table .btn-sm {
            padding: 3px 6px;
            font-size: 11.5px;
            margin: 1px;
            line-height: 1;
        }

        /* عمود الدقائق المدمج */
        .attendance-table td.minutes-cell {
            font-size: 12px;
            line-height: 1.3;
            text-align: center;
            padding: 6px 4px !important;
        }
        .attendance-table td.minutes-cell > span {
            display: block;
            margin-bottom: 2px;
            white-space: nowrap;
        }
        .attendance-table td.minutes-cell .m-late    { color: #b26a00; font-weight: 700; }
        .attendance-table td.minutes-cell .m-early   { color: #0b7a8c; font-weight: 700; }
        .attendance-table td.minutes-cell .m-ot      { color: #1b6b3a; font-weight: 700; }

        /* تنسيق صندوق تقييد الشهر */
        #month-locked-alert {
            border-right: 5px solid #ffc107;
            text-align: right !important;
            padding: 12px 16px;
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.15);
        }

        /* تحسين الظلال للبطاقات الرئيسية */
        .card.shadow-lg {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08) !important;
        }

        /* ⭐⭐⭐ تنسيقات الطباعة ⭐⭐⭐ */
        #printArea { display: none; }

        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm 6mm;
            }

            html, body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 10px;
            }

            body.printing-attendance * { visibility: hidden; }
            body.printing-attendance #printArea,
            body.printing-attendance #printArea * { visibility: visible; }
            body.printing-attendance #printArea {
                display: block !important;
                position: absolute;
                top: 0;
                right: 0;
                left: 0;
                width: 100%;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
                color: #111;
                direction: rtl;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* ===== ترويسة التقرير ===== */
            .print-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 5mm;
                border-bottom: 3px double #1f2d3d;
                padding-bottom: 3mm;
                margin-bottom: 4mm;
            }
            .print-header .ph-left,
            .print-header .ph-right {
                width: 30%;
                font-size: 10px;
                color: #444;
                line-height: 1.5;
            }
            .print-header .ph-left { text-align: left; direction: ltr; }
            .print-header .ph-right { text-align: right; }
            .print-header .ph-center {
                width: 40%;
                text-align: center;
            }
            .print-header .ph-center img {
                max-width: 55px;
                max-height: 55px;
                margin-bottom: 2mm;
                object-fit: contain;
            }
            .print-header h1 {
                margin: 0 0 1mm 0;
                font-size: 20px;
                font-weight: 800;
                color: #1f2d3d;
                letter-spacing: .3px;
            }
            .print-header h2 {
                margin: 0;
                font-size: 12px;
                font-weight: 700;
                color: #333;
            }
            .print-header h3 {
                margin: 0;
                font-size: 10px;
                color: #777;
                font-weight: 600;
                direction: ltr;
            }

            /* ===== بيانات التقرير ===== */
            .print-filters-info {
                display: flex;
                flex-wrap: wrap;
                gap: 2mm;
                margin-bottom: 3mm;
                padding: 2mm 3mm;
                background: #f1f4f8 !important;
                border: 1px solid #cfd6df;
                border-radius: 5px;
                font-size: 10px;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-filters-info .fi-item {
                display: inline-flex;
                align-items: center;
                gap: 3px;
                padding: 1mm 2.5mm;
                background: #fff !important;
                border: 1px solid #dde3eb;
                border-radius: 4px;
                color: #333;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-filters-info .fi-item b { color: #1f2d3d; font-weight: 800; }
            .print-filters-info .fi-label { color: #666; font-weight: 600; font-size: 9px; }

            /* ===== مربعات الإحصائيات ===== */
            #printArea #visualStatsDashboard {
                display: flex !important;
                flex-wrap: wrap;
                margin: 0 -4px 4mm -4px;
            }
            #printArea #visualStatsDashboard > div {
                flex: 0 0 20%;
                max-width: 20%;
                padding: 0 4px;
                box-sizing: border-box;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            #printArea #visualStatsDashboard .card {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                box-shadow: none !important;
                border-radius: 4px !important;
                margin-bottom: 2mm;
            }
            #printArea #visualStatsDashboard .card-body { padding: 6px 8px !important; }
            #printArea #visualStatsDashboard .card h6 { font-size: 9.5px !important; margin-bottom: 1px !important; }
            #printArea #visualStatsDashboard .card h4 { font-size: 14px !important; margin-bottom: 0 !important; }
            #printArea #visualStatsDashboard .card i.fa-2x { font-size: 18px !important; }

            /* ===== جدول الطباعة ===== */
            .print-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 10.5px;
                margin-top: 2mm;
                table-layout: auto;
            }
            .print-table thead { display: table-header-group; }
            .print-table tr { page-break-inside: avoid; break-inside: avoid; }
            .print-table th,
            .print-table td {
                border: 1px solid #444 !important;
                padding: 1.5mm 1mm;
                text-align: center;
                vertical-align: middle;
                line-height: 1.3;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                word-break: keep-all;
                overflow-wrap: normal;
            }
            .print-table thead th {
                background-color: #1f2d3d !important;
                color: #fff !important;
                font-weight: 800;
                font-size: 10px;
                padding: 2mm 1mm;
                line-height: 1.25;
                white-space: normal;
                word-break: keep-all;
                overflow-wrap: normal;
            }
            .print-table tbody tr:nth-child(even) td { background: #f4f6f9 !important; }
            .print-table tbody td { background-color: #fff; color: #111; }
            .print-table .no-print { display: none !important; }

            /* عمود الموظف في الطباعة */
            .print-table td:nth-child(2),
            .print-table th:nth-child(2) {
                min-width: 42mm;
                text-align: center !important;
                padding: 2mm 2mm !important;
            }
            .print-table td:nth-child(2) > span {
                display: block;
                font-size: 11px;
                font-weight: 800;
                margin-bottom: 0.5mm;
            }
            .print-table td:nth-child(2) small {
                display: block;
                font-size: 9px !important;
            }

            /* شارات الحالة */
            .print-table .badge {
                display: inline-block;
                padding: 1mm 2mm;
                border-radius: 6px;
                font-size: 9px;
                font-weight: 700;
                border: 1px solid transparent;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                white-space: nowrap;
            }
            .print-table .badge.bg-success { background: #d4edda !important; color: #0b4f23 !important; border-color: #1b6b3a !important; }
            .print-table .badge.bg-danger  { background: #f8d7da !important; color: #842029 !important; border-color: #b02a37 !important; }
            .print-table .badge.bg-warning { background: #fff3cd !important; color: #7a5b00 !important; border-color: #d4a017 !important; }
            .print-table .badge.bg-info    { background: #d1ecf1 !important; color: #0c5460 !important; border-color: #0b7a8c !important; }
            .print-table .badge.bg-primary { background: #cfe2ff !important; color: #084298 !important; border-color: #0a58ca !important; }
            .print-table .badge.bg-secondary { background: #e2e3e5 !important; color: #41464b !important; border-color: #adb5bd !important; }

            /* شارات المكافآت والجزاءات */
            .print-table .bonuses-badge,
            .print-table .penalty-badge {
                width: auto !important;
                padding: 1mm 2mm !important;
                margin-bottom: 1mm !important;
                font-size: 9px !important;
            }
            .print-table .bonuses-badge {
                background: #d4edda !important;
                color: #0b4f23 !important;
                border: 1px solid #1b6b3a !important;
            }
            .print-table .penalty-badge {
                background: #f8d7da !important;
                color: #842029 !important;
                border: 1px solid #b02a37 !important;
            }

            /* عمود الدقائق في الطباعة */
            .print-table td.minutes-cell {
                font-size: 9px !important;
                line-height: 1.3;
                padding: 1mm 0.5mm !important;
            }
            .print-table td.minutes-cell > span {
                display: block;
                margin-bottom: 0.5mm;
            }

            .print-table .text-danger  { color: #b00020 !important; font-weight: 800; }
            .print-table .text-primary { color: #0b4fb3 !important; font-weight: 800; }
            .print-table .text-success { color: #0b4f23 !important; font-weight: 700; }
            .print-table .text-info    { color: #0b7a8c !important; font-weight: 700; }
            .print-table .m-late    { color: #b26a00 !important; font-weight: 800; }
            .print-table .m-early   { color: #0b7a8c !important; font-weight: 800; }
            .print-table .m-ot      { color: #1b6b3a !important; font-weight: 800; }

            /* ===== دليل الرموز ===== */
            .print-legend {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 4mm;
                margin-top: 3mm;
                padding: 2mm 3mm;
                background: #f8f9fa !important;
                border: 1px solid #e3e6ea;
                border-radius: 5px;
                font-size: 9.5px;
                color: #444;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-legend .lg { display: inline-flex; align-items: center; gap: 2px; }
            .print-legend .lg span {
                display: inline-block;
                width: 10px;
                height: 10px;
                border-radius: 2px;
            }
            .print-legend .lg-a span { background: #b00020 !important; }
            .print-legend .lg-l span { background: #b26a00 !important; }
            .print-legend .lg-e span { background: #0b7a8c !important; }
            .print-legend .lg-p span { background: #0b4f23 !important; }

            /* ===== التوقيعات ===== */
            .print-signs {
                display: flex;
                justify-content: space-around;
                margin-top: 8mm;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .print-signs > div {
                width: 26%;
                text-align: center;
                font-size: 10px;
                font-weight: 700;
                color: #1f2d3d;
            }
            .print-signs > div > span { display: block; margin-bottom: 1mm; }
            .print-signs > div > i {
                display: block;
                border-bottom: 1px solid #333;
                height: 14mm;
                margin-top: 2mm;
            }

            #printArea button,
            #printArea .btn,
            #printArea input,
            #printArea .modal,
            #printArea .dataTables_paginate,
            #printArea .dataTables_info,
            #printArea .dataTables_length,
            #printArea .dataTables_filter {
                display: none !important;
            }

            .print-header,
            .print-filters-info {
                page-break-after: avoid;
                break-after: avoid;
            }

            .print-footer {
                margin-top: 6mm;
                padding-top: 2mm;
                border-top: 1px solid #cfd6df;
                text-align: center;
                font-size: 9px;
                color: #777;
                page-break-inside: avoid;
            }
        }

        #dateFilter, .select2-container, .select2-selection--single {
            width: 100% !important;
            text-align:center;
        }
    </style>

    <script>
        const userPermissions = {
            canEdit: @json(auth()->user()->role === 'admin' || auth()->user()->can('تعديل') || auth()->user()->can('الحضور و الانصراف|تعديل') || auth()->user()->can('تعديل حضور و انصراف')),
            canDelete: @json(auth()->user()->role === 'admin' || auth()->user()->can('حذف') || auth()->user()->can('الحضور و الانصراف|حذف') || auth()->user()->can('حذف حضور و انصراف')),
            isManager: @json(auth()->user()->role === 'admin' || auth()->user()->can('مدير الشؤون الادارية'))
        };
        const routes = {
            checkOfficialHoliday: "{{ route('holidays.checkOfficialHoliday') }}",
            checkAttendanceExists: "{{ route('attendances.checkAttendanceExists') }}",
            getEmployeesWithCheckInOnly: "{{ route('attendances.getEmployeesWithCheckInOnly') }}",
            store: "{{ route('attendances.store') }}",
            storeCheckOut: "{{ route('attendances.storeCheckOut') }}",
            settings: "{{ route('settings.getSettings') }}",
            getLateCount: "{{ route('attendances.getLateCount') }}"
        };
        const csrfToken = "{{ csrf_token() }}";
    </script>

    <script>
    // ⭐⭐⭐ دالة الطباعة الاحترافية ⭐⭐⭐
    function printTable() {
        let printArea = document.createElement('div');
        printArea.id = 'printArea';

        let projectName = $('#projectFilter option:selected').text() || 'الكل';
        let dateVal = $('#dateFilter').val() || '—';
        let filterType = $('input[name="dateFilterType"]:checked').val() === 'month' ? 'شهر' : 'يوم';
        let employeeName = $('#employeeFilter option:selected').val() || 'الكل';
        let statusName = $('#statusFilter option:selected').text() || 'الكل';
        let deptName = $('#departmentFilter option:selected').text() || 'كل الأقسام';
        let activeName = $('#activeFilter option:selected').text() || 'الكل';

        let now = new Date();
        let printedAt = now.toLocaleDateString('en-GB') + ' - ' +
                        now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });

        let header = `
        <div class="print-header">
            <div class="ph-right">
                <strong>{{ config('app.company_name') }}</strong><br>
                <span style="font-size:9px;color:#666;">نظام إدارة الموارد البشرية</span>
            </div>
            <div class="ph-center">
                <img src="{{ asset('/img/logoo.jpg') }}" alt="Company Logo" />
                <h1>تقرير الحضور والانصراف</h1>
                <h2>{{ config('app.company_name') }}</h2>
                <h3>{{ config('app.company_name_EN') }}</h3>
            </div>
            <div class="ph-left">
                <strong>Printed At</strong><br>
                <span style="direction:ltr;display:inline-block;">${printedAt}</span><br>
                <span style="color:#666;">عدد السجلات المعروضة: ${document.querySelectorAll('#attendanceTable tbody tr').length}</span>
            </div>
        </div>`;

        let filtersInfo = `
        <div class="print-filters-info">
            <div class="fi-item"><span class="fi-label">المشروع:</span> <b>${projectName}</b></div>
            <div class="fi-item"><span class="fi-label">القسم:</span> <b>${deptName}</b></div>
            <div class="fi-item"><span class="fi-label">الموظف:</span> <b>${employeeName}</b></div>
            <div class="fi-item"><span class="fi-label">الحالة:</span> <b>${statusName}</b></div>
            <div class="fi-item"><span class="fi-label">حالة الموظف:</span> <b>${activeName}</b></div>
            <div class="fi-item"><span class="fi-label">نوع الفلتر:</span> <b>${filterType}</b></div>
            <div class="fi-item"><span class="fi-label">التاريخ:</span> <b>${dateVal}</b></div>
        </div>`;

        let statsHtml = '';
        if ($('#visualStatsDashboard').is(':visible')) {
            let statsClone = $('#visualStatsDashboard').clone();
            statsClone.find('.stat-card-hover').removeClass('stat-card-hover');
            statsHtml = statsClone[0].outerHTML;
        }

        let tableClone = document.querySelector('#attendanceTable').cloneNode(true);

        tableClone.querySelectorAll('.dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter').forEach(el => el.remove());
        tableClone.querySelectorAll('button, .btn, input').forEach(el => el.remove());

        let rows = tableClone.querySelectorAll('tr');
        rows.forEach(row => {
            let cells = row.querySelectorAll('td, th');
            if (cells.length > 0) {
                cells[cells.length - 1].classList.add('no-print');
            }
        });

        tableClone.classList.add('print-table');
        tableClone.removeAttribute('id');
        tableClone.removeAttribute('style');

        let legend = `
        <div class="print-legend">
            <div class="lg lg-p"><span></span> حاضر</div>
            <div class="lg lg-l"><span></span> متأخر / انصراف مبكر</div>
            <div class="lg lg-a"><span></span> غائب</div>
            <div class="lg lg-e"><span></span> إجازة / مهمة</div>
        </div>`;

        let signs = `
        <div class="print-signs">
            <div><span>إعداد</span><i></i></div>
            <div><span>مراجعة</span><i></i></div>
            <div><span>اعتماد</span><i></i></div>
        </div>`;

        let footer = `
        <div class="print-footer">
            تم إنشاء هذا التقرير آلياً بواسطة نظام إدارة الموارد البشرية — ${printedAt}
        </div>`;

        printArea.innerHTML = header + filtersInfo + statsHtml + tableClone.outerHTML + legend + signs + footer;
        document.body.appendChild(printArea);
        document.body.classList.add('printing-attendance');

        let printCleaned = false;
        const cleanupPrint = function () {
            if (printCleaned) return;
            printCleaned = true;
            document.body.classList.remove('printing-attendance');
            if (printArea.parentNode) {
                printArea.parentNode.removeChild(printArea);
            }
            window.removeEventListener('afterprint', cleanupPrint);
        };

        window.addEventListener('afterprint', cleanupPrint);
        window.print();
        setTimeout(cleanupPrint, 60000);
    }

    function getSettings(callback) {
        $.ajax({
            url: routes.settings, method: 'GET',
            success: function(response) { callback(response); },
            error: function() {
                callback({
                    late_threshold: 5, weekly_holiday: 'Friday', overtime_multiplier: 1,
                    holiday_multiplier: 1, penalty_multiplier: 1, enable_overtime_bonus: true,
                    enable_holiday_bonus: true, enable_penalties: true
                });
            }
        });
    }

    function isWeeklyHoliday(date, weeklyHoliday, callback) {
        var day = new Date(date).toLocaleString('en-US', { weekday: 'long' });
        callback(day === weeklyHoliday, day);
    }

    function isOfficialHoliday(date, callback) {
        $.ajax({
            url: routes.checkOfficialHoliday, method: 'GET', data: { date: date },
            success: function(response) { callback(response.isHoliday, response.holidayName || 'إجازة رسمية'); },
            error: function(xhr) { console.error('خطأ في التحقق من الإجازة الرسمية:', xhr.responseJSON?.message); callback(false, ''); }
        });
    }

    function checkLeaveAndHoliday(modal, employeeId, date, attendanceId = null) {
        const leaveWarning = modal.find('.leave-warning');
        const holidayWarning = modal.find('.holiday-warning');
        const attendanceExistsWarning = modal.find('.attendance-exists-warning');
        const submitButton = modal.find('.submit-button');
        const actionType = modal.find('input[name="action_type"]:checked').val();

        leaveWarning.hide(); holidayWarning.hide(); attendanceExistsWarning.hide();
        submitButton.prop('disabled', false).removeClass('disabled');

        $.ajax({
            url: routes.checkAttendanceExists, method: 'GET',
            data: { employee_id: employeeId, date: date, attendance_id: attendanceId, action_type: actionType },
            success: function(response) {
                if (response.exists && response.message?.includes('إجازة مُعتمدة')) {
                    leaveWarning.show(); attendanceExistsWarning.hide(); submitButton.hide();
                } else if (response.exists && actionType !== 'check_out_only') {
                    attendanceExistsWarning.show(); leaveWarning.hide(); submitButton.hide();
                } else {
                    leaveWarning.hide(); attendanceExistsWarning.hide(); submitButton.show();
                }
            },
            error: function(xhr) { console.error('خطأ في التحقق من الحضور:', xhr.responseJSON?.message); leaveWarning.hide(); attendanceExistsWarning.hide(); }
        });

        isOfficialHoliday(date, function(isHoliday, name) {
            if (isHoliday) {
                holidayWarning.find('.holiday-type').text('إجازة رسمية');
                holidayWarning.find('.holiday-day').text(name);
                holidayWarning.show();
                modal.find('.modal-content').css('background-color', '#fff3cd');
            } else {
                getSettings(function(settings) {
                    const weeklyHoliday = settings.weekly_holiday || 'Friday';
                    isWeeklyHoliday(date, weeklyHoliday, function(isWeekly, dayName) {
                        if (isWeekly) {
                            holidayWarning.find('.holiday-type').text('عطلة أسبوعية');
                            holidayWarning.find('.holiday-day').text(dayName);
                            holidayWarning.show();
                            modal.find('.modal-content').css('background-color', '#fff3cd');
                        } else {
                            holidayWarning.hide();
                            modal.find('.modal-content').css('background-color', '#fff');
                        }
                    });
                });
            }
        });
    }

    function toggleTimeFields(modal, actionType, status = null) {
        const checkInContainer = modal.find('#check-in-container');
        const checkOutContainer = modal.find('#check-out-container');
        const statusSelect = modal.find('#status-select');
        checkInContainer.toggle(actionType !== 'check_out_only');
        checkOutContainer.toggle(actionType !== 'check_in_only');
        if (actionType === 'check_in_only' || actionType === 'check_out_only') {
            statusSelect.val('present');
        } else {
            statusSelect.val(status || 'present');
        }
    }

    function formatTimeFields(modal) {
        const checkInInput = modal.find('#check-in-input');
        const checkOutInput = modal.find('#check-out-input');
        if (checkInInput.val()) {
            const val = checkInInput.val();
            if (val.includes(':') && val.length >= 5) checkInInput.val(val.substring(0, 5));
        }
        if (checkOutInput.val()) {
            const val = checkOutInput.val();
            if (val.includes(':') && val.length >= 5) checkOutInput.val(val.substring(0, 5));
        }
    }
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script>
    $(document).ready(function() {

    function saveFiltersToLocalStorage() {
        const filters = {
            employee_id: $('#employeeFilter').find('option:selected').data('employee-id'),
            project_id: $('#projectFilter').val(),
            status: $('#statusFilter').val(),
            is_active: $('#activeFilter').val(),
            date_filter_type: $('input[name="dateFilterType"]:checked').val(),
            date_filter_value: $('#dateFilter').val(),
            department_filter: $('#departmentFilter').val()
        };
        localStorage.setItem('attendance_filters', JSON.stringify(filters));
    }

    function restoreFiltersFromLocalStorage() {
        const savedFilters = localStorage.getItem('attendance_filters');
        if (savedFilters) {
            const filters = JSON.parse(savedFilters);
            if (filters.employee_id) $('#employeeFilter').val(filters.employee_id).trigger('change');
            if (filters.project_id !== undefined && filters.project_id !== null) {
                $('#projectFilter').val(filters.project_id).trigger('change');
            }
            if (filters.status) $('#statusFilter').val(filters.status).trigger('change');
            if (filters.is_active) $('#activeFilter').val(filters.is_active).trigger('change');
            if (filters.date_filter_type) {
                $(`input[name="dateFilterType"][value="${filters.date_filter_type}"]`).prop('checked', true);
                initializeFlatpickr(filters.date_filter_type, filters.date_filter_value);
            }
            if (filters.department_filter) $('#departmentFilter').val(filters.department_filter).trigger('change');
        }
    }

    if ($.fn.DataTable.isDataTable('#attendanceTable')) {
        $('#attendanceTable').DataTable().destroy();
    }

    const attExportButtons = ($.fn.dataTable && $.fn.dataTable.Buttons) ? [
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm',
                exportOptions: {
                    columns: ':visible:not(.att-no-export)',
                    format: {
                        body: function (data) {
                            return $('<div>').html(data).text().trim();
                        }
                    }
                },
                title: function () {
                    return typeof window.getTableTitle === 'function'
                        ? window.getTableTitle($('#attendanceTable'))
                        : 'إدارة الحضور والانصراف';
                }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'btn btn-primary btn-sm',
                title: '',
                messageTop: '',
                exportOptions: {
                    columns: ':visible:not(.att-no-export)',
                    stripHtml: false
                },
                customize: function (win) {
                    const doc = win.document;
                    const $head = $(doc.head);
                    const $body = $(doc.body);

                    $head.find('link, style').remove();
                    $body.find('h1, .dt-print-view h1, title').remove();

                    const projectName = $('#projectFilter option:selected').text() || 'الكل';
                    const dateVal = $('#dateFilter').val() || '—';
                    const filterType = $('input[name="dateFilterType"]:checked').val() === 'month' ? 'شهر' : 'يوم';
                    const employeeName = $('#employeeFilter option:selected').text() || 'الكل';
                    const statusName = $('#statusFilter option:selected').text() || 'الكل';
                    const deptName = $('#departmentFilter option:selected').text() || 'كل الأقسام';
                    const printedAt = new Date().toLocaleDateString('en-GB') + ' ' +
                        new Date().toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
                    const company = @json(config('app.company_name'));
                    const logo = @json(asset('/img/logoo.jpg'));

                    doc.documentElement.setAttribute('dir', 'rtl');
                    $body.attr('dir', 'rtl');

                    $head.append(`<style>
                        @page { size: A4 landscape; margin: 7mm 6mm; }
                        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        html, body {
                            margin: 0; padding: 0; width: 100%;
                            font-family: Tahoma, Arial, sans-serif;
                            font-size: 8.5px; color: #111; background: #fff;
                            direction: rtl;
                        }
                        .att-print-header {
                            display: flex; align-items: center; justify-content: space-between;
                            border-bottom: 2px solid #1f2d3d; padding-bottom: 3mm; margin-bottom: 3mm;
                        }
                        .att-print-header img { height: 28px; }
                        .att-print-header h1 { margin: 0; font-size: 14px; }
                        .att-print-header small { color: #555; font-size: 8px; }
                        .att-print-filters {
                            display: flex; flex-wrap: wrap; gap: 3px 8px;
                            margin-bottom: 3mm; font-size: 8px; color: #333;
                        }
                        .att-print-filters span { border: 1px solid #ccc; padding: 1px 5px; border-radius: 3px; }
                        table {
                            width: 100% !important; min-width: 0 !important;
                            table-layout: fixed !important; border-collapse: collapse !important;
                            font-size: 8px !important;
                        }
                        thead { display: table-header-group; }
                        tfoot { display: table-footer-group; }
                        tr { page-break-inside: avoid; }
                        th, td {
                            border: 1px solid #444 !important;
                            padding: 2px 3px !important;
                            text-align: center !important;
                            vertical-align: middle !important;
                            word-wrap: break-word; overflow-wrap: anywhere;
                            white-space: normal !important;
                            line-height: 1.25;
                        }
                        thead th {
                            background: #1f2d3d !important; color: #fff !important;
                            font-size: 8px !important; font-weight: 700;
                        }
                        tbody tr:nth-child(even) td { background: #f4f6f9 !important; }
                        .badge {
                            display: inline-block; padding: 0 4px; border-radius: 3px;
                            border: 1px solid #999; font-size: 7.5px; font-weight: 700;
                        }
                        .bg-success { background: #d4edda !important; color: #0b4f23 !important; }
                        .bg-danger { background: #f8d7da !important; color: #842029 !important; }
                        .bg-warning { background: #fff3cd !important; color: #7a5b00 !important; }
                        .bg-info { background: #d1ecf1 !important; color: #0c5460 !important; }
                        .bg-primary { background: #cfe2ff !important; color: #084298 !important; }
                        .bg-secondary { background: #e2e3e5 !important; color: #41464b !important; }
                        small, .text-muted, .text-success, .text-info { display: block; font-size: 7.5px; }
                        button, .btn, form, input, .locked-sensitive { display: none !important; }
                        .m-late { color: #b26a00; display: block; }
                        .m-early { color: #0b7a8c; display: block; }
                        .m-ot { color: #1b6b3a; display: block; }
                    </style>`);

                    $body.prepend(`
                        <div class="att-print-header">
                            <div><strong>${company}</strong><br><small>نظام إدارة الموارد البشرية</small></div>
                            <div style="text-align:center">
                                <img src="${logo}" alt="">
                                <h1>تقرير الحضور والانصراف</h1>
                            </div>
                            <div style="text-align:left;direction:ltr"><small>Printed: ${printedAt}</small></div>
                        </div>
                        <div class="att-print-filters">
                            <span>المشروع: <b>${projectName}</b></span>
                            <span>القسم: <b>${deptName}</b></span>
                            <span>الموظف: <b>${employeeName}</b></span>
                            <span>الحالة: <b>${statusName}</b></span>
                            <span>النوع: <b>${filterType}</b></span>
                            <span>التاريخ: <b>${dateVal}</b></span>
                        </div>
                    `);

                    const $table = $body.find('table');
                    $table.removeAttr('style').css({ width: '100%', minWidth: 0 });
                    $table.find('colgroup').remove();
                    $table.find('thead th').each(function () {
                        $(this).find('i').remove();
                        $(this).html($(this).text().replace(/\s+/g, ' ').trim());
                    });
                    $table.find('tbody td').each(function () {
                        $(this).find('button, form, input, i').remove();
                    });
                }
            }
        ] : [];

    let table = $('#attendanceTable').DataTable({
        processing: true, serverSide: true, stateSave: true, searching: true, searchDelay: 400,
        deferLoading: 0,
        stateLoadParams: function (settings, data) {
            data.start = 0;
        },
        dom: attExportButtons.length
            ? '<"att-dt-bar"<"att-dt-length"l><"att-dt-search"f><"att-dt-buttons"B>>rt<"bottom-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3"ip>'
            : '<"att-dt-bar"<"att-dt-length"l><"att-dt-search"f>>rt<"bottom-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3"ip>',
        buttons: attExportButtons,
        ajax: {
            url: '{{ route('attendances.index') }}', type: 'GET',
            data: function(d) {
                var filterType = $('input[name="dateFilterType"]:checked').val();
                var dateValue = $('#dateFilter').val() || '';
                d.employee_id = $('#employeeFilter').find('option:selected').data('employee-id') || '';
                d.month = filterType === 'month' ? dateValue : '';
                d.date = filterType === 'day' ? dateValue : '';
                if (!d.month && !d.date && filterType !== 'day') {
                    var now = new Date();
                    d.month = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');
                }
                d.status = $('#statusFilter').val() || '';
                d.project_id = $('#projectFilter').val() || '';
                d.is_active = $('#activeFilter').val() || '';
                d.department_filter = $('#departmentFilter').val() || 'all';
                return d;
            }
        },
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1 },
            {
                data: 'employee',
                render: function(data) {
                    if (!data) return '-';
                    const type = data.employee_type?.toLowerCase();
                    const nameColor = type === 'vip' ? 'text-danger' : type === 'excluded' ? 'text-primary' : '';
                    let departmentName = 'لا يوجد قسم';
                    if (data.department && data.department.name) departmentName = data.department.name;
                    return `<span class="${nameColor}">${data.name}</span><small class="text-success">EMP-${data.id}</small><small class="text-info">🏢 ${departmentName}</small>`;
                }
            },
            { data: 'date', render: data => moment(data).format('DD-MM') },
            { data: 'check_in', render: function(data) { if (!data) return '-'; if (/^\d{2}:\d{2}:\d{2}$/.test(data)) return data.substring(0, 5); if (moment(data, 'YYYY-MM-DD HH:mm:ss', true).isValid()) return moment(data, 'YYYY-MM-DD HH:mm:ss').format('HH:mm'); return '-'; } },
            { data: 'check_out', render: function(data) { if (!data) return '-'; if (/^\d{2}:\d{2}:\d{2}$/.test(data)) return data.substring(0, 5); if (moment(data, 'YYYY-MM-DD HH:mm:ss', true).isValid()) return moment(data, 'YYYY-MM-DD HH:mm:ss').format('HH:mm'); return '-'; } },
            { data: 'status', render: function(data) {
                switch (data) {
                    case 'present': return '<span class="badge bg-success m-0">حاضر</span>';
                    case 'absent': return '<span class="badge bg-danger m-0">غائب</span>';
                    case 'late': return '<span class="badge bg-warning m-0 text-dark">متأخر</span>';
                    case 'early_leave': return '<span class="badge bg-warning m-0 text-dark">انصراف مبكر</span>';
                    case 'leave': return '<span class="badge bg-info m-0 text-dark">أجازة طارئة</span>';
                    case 'sick_leave': return '<span class="badge bg-info m-0 text-dark">إجازة مرضية</span>';
                    case 'unpaid_leave': return '<span class="badge bg-info m-0 text-dark">إجازة بدون مرتب</span>';
                    case 'on_mission': return '<span class="badge bg-info m-0 text-dark">مهمة بالخارج</span>';
                    default: return '-';
                }
            }},
            // ⭐ عمود مدمج: دقائق (تأخير / مبكر / إضافي)
            { data: null, className: 'minutes-cell', render: function(data) {
                let parts = [];
                if (data.late_minutes > 0)     parts.push(`<span class="m-late">⏱ تأخير: ${data.late_minutes}</span>`);
                if (data.absence_minutes > 0)  parts.push(`<span class="m-early">⏳ مبكر: ${data.absence_minutes}</span>`);
                if (data.overtime_minutes > 0) parts.push(`<span class="m-ot">➕ إضافي: ${data.overtime_minutes}</span>`);
                return parts.length ? parts.join('') : '-';
            }},
            { data: 'bonuses', render: function(data) { if (data && data.length > 0) return data.map(b => `<span class="badge bg-success bonuses-badge d-block mb-0">${parseFloat(b.amount).toFixed(2)} دينار<br><small>(${b.notes})</small></span>`).join(''); return '-'; } },
            { data: 'penalties', render: function(data) { if (data && data.length > 0) return data.map(p => `<span class="badge bg-danger penalty-badge d-block mb-1">${parseFloat(p.amount).toFixed(2)} دينار<br><small>(${p.notes})</small></span>`).join(''); return '-'; } },
            { data: null, render: function(data) {
                let createdBy = data.creator ? data.creator.name : '-';
                let updatedBy = data.updater ? data.updater.name : '-';
                function formatDateEn(dateString) { const date = new Date(dateString); return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`; }
                function formatTimeEn(dateString) { const date = new Date(dateString); return `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`; }
                let createdHtml = '', updatedHtml = '';
                if (data.created_at) { createdHtml = `<small class="text-muted d-block mt-1" style="font-size: 10px;"><i class="fas fa-plus-circle text-success"></i> ${formatDateEn(data.created_at)} ${formatTimeEn(data.created_at)}</small>`; }
                if (data.updated_at && data.created_at !== data.updated_at) { updatedHtml = `<small class="text-muted d-block mt-1" style="font-size: 9px;"><i class="fas fa-edit text-warning"></i> ${formatDateEn(data.updated_at)} ${formatTimeEn(data.updated_at)}</small>`; }
                if (createdBy === '-' && updatedBy === '-') return `<div class="text-center"><span class="badge bg-secondary">-</span></div>`;
                if (createdBy === updatedBy && createdBy !== '-') return `<div class="text-center"><span class="badge bg-success">${createdBy}</span>${createdHtml}${updatedHtml ? `<hr class="my-1">${updatedHtml}` : ''}</div>`;
                return `<div class="text-center"><div><span class="badge bg-primary">${createdBy}</span>${createdHtml}</div><hr class="my-1"><div><span class="badge bg-warning text-dark">${updatedBy}</span>${updatedHtml}</div></div>`;
            }, visible: userPermissions.isManager },
            { data: null, render: function(data, type, row) {
                let buttons = '';
                if (userPermissions.canEdit) {
                    let editUrl = "{{ route('attendances.edit', '__ID__') }}".replace('__ID__', row.id);
                    buttons += `<button class="btn btn-warning btn-sm py-0 px-1 edit-btn locked-sensitive" data-url="${editUrl}" data-id="${row.id}"><i class="fas fa-edit"></i></button>`;
                }
                if (userPermissions.canDelete) {
                    let deleteUrl = "{{ route('attendances.destroy', '__ID__') }}".replace('__ID__', row.id);
                    buttons += `<form action="${deleteUrl}" method="POST" class="d-inline delete-attendance-form"><input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE"><button type="submit" class="btn btn-danger btn-sm py-0 px-1 locked-sensitive" onclick="return confirm('هل أنت متأكد من حذف سجل الحضور لـ: ${row.employee.name}؟')"><i class="fas fa-trash"></i></button></form>`;
                }
                return '<div class="locked-sensitive">' + buttons + '</div>';
            }},
            { data: 'status', visible: false }
        ],
        language: {
            processing: "جارٍ التحميل...",
            info: "إظهار _START_ إلى _END_ من أصل _TOTAL_ سجل",
            paginate: { first: "الأول", last: "الأخير", next: "التالي", previous: "السابق" },
            zeroRecords: "لم يتم العثور على سجلات مطابقة", infoEmpty: "لا توجد سجلات متاحة",
            search: "",
            searchPlaceholder: "اكتب للبحث..."
        },
        pageLength: 40, lengthMenu: [[ 50, 100, 250, 500, -1], [ 50, 100, 250, 500, "الكل"]],
        responsive: false, autoWidth: false, order: [[2, 'desc']],
        initComplete: function () {
            this.api().columns.adjust();
            $(this.api().table().node()).css('width', '100%');
        }
    });

    $(window).on('resize.attendanceTable', function () {
        table.columns.adjust();
    });

    function updateDailyAttendanceCount() {
        const projectId = $('#projectFilter').val();
        const departmentFilter = $('#departmentFilter').val() || 'all';
        const filterType = $('input[name="dateFilterType"]:checked').val();
        const dateValue = $('#dateFilter').val();

        if (filterType === 'day' && projectId && dateValue) {
            $.ajax({
                url: '{{ route("attendances.dailyCount") }}', method: 'GET',
                data: { project_id: projectId, date: dateValue, department_filter: departmentFilter },
                success: function(response) {
                    $('#stat-present').text(response.present || 0);
                    $('#stat-late').text(response.late || 0);
                    $('#stat-absent').text(response.absent || 0);
                    $('#stat-early_leave').text(response.early_leave || 0);
                    $('#stat-leave').text(response.leave || 0);
                    $('#stat-sick_leave').text(response.sick_leave || 0);
                    $('#stat-on_mission').text(response.on_mission || 0);
                    $('#stat-vip').text(response.vip || 0);
                    $('#stat-excluded').text(response.excluded || 0);
                    $('#stat-total').text(response.total || 0);
                    $('#visualStatsDashboard').slideDown(300);
                },
                error: function() { $('#visualStatsDashboard').hide(); }
            });
        } else {
            $('#visualStatsDashboard').hide();
        }
    }

    table.on('draw', function () {
        updateDailyAttendanceCount();
        updateLockStatus();
    });

    $('#employee-select').on('change', function () {
        const selectedOption = $(this).find('option:selected');
        const projectName = selectedOption.data('project-name') || 'غير محدد';
        const startTime = selectedOption.data('start-time') || '';
        const endTime = selectedOption.data('end-time') || '';
        $('#project-name').text(projectName).toggle(projectName !== 'غير محدد');
        const checkInInput = $('#check-in-input');
        const checkOutInput = $('#check-out-input');
        const actionType = $('input[name="action_type"]:checked').val();
        if (startTime && actionType !== 'check_out_only') { checkInInput.val(startTime.substring(0, 5)); } else { checkInInput.val(''); }
        if (endTime && actionType !== 'check_in_only') { checkOutInput.val(endTime.substring(0, 5)); } else { checkOutInput.val(''); }
        toggleTimeFields($('#addAttendanceModal'), actionType);
        const employeeId = $(this).val();
        const date = $('#date-input').val();
        if (employeeId && date) checkLeaveAndHoliday($('#addAttendanceModal'), employeeId, date);
    });

    $('#date-input').on('change', function() {
        const employeeId = $('#employee-select').val();
        const date = $(this).val();
        if (employeeId && date) checkLeaveAndHoliday($('#addAttendanceModal'), employeeId, date);
    });

    $('#check-in-input').on('change', function() {
        const modal = $(this).closest('.modal');
        const checkIn = $(this).val();
        const selectedOption = modal.find('#employee-select option:selected');
        const startTime = selectedOption.data('start-time');
        if (checkIn && startTime) {
            const checkInMinutes = parseInt(checkIn.split(':')[0]) * 60 + parseInt(checkIn.split(':')[1]);
            const startTimeMinutes = parseInt(startTime.split(':')[0]) * 60 + parseInt(startTime.split(':')[1]);
            if (checkInMinutes < startTimeMinutes - 120) { modal.find('.shift-warning').text('⚠ وقت الحضور مبكر جدًا بأكثر من ساعتين عن بداية الشيفت (' + startTime + ').').show(); }
            else if (checkInMinutes > startTimeMinutes + 120) { modal.find('.shift-warning').text('⚠ وقت الحضور متأخر جدًا بأكثر من ساعتين عن بداية الشيفت (' + startTime + ').').show(); }
            else { modal.find('.shift-warning').hide(); }
        } else { modal.find('.shift-warning').hide(); }
    });

    $('#addAttendanceModal').on('hidden.bs.modal', function () {
        const modal = $(this);
        modal.find('#check-in-input').val('');
        modal.find('#check-out-input').val('');
        modal.find('#employee-select').val('').trigger('change.select2');
        modal.find('#project-name').text('').hide();
        modal.find('#status-select').val('present');
        modal.find('input[name="action_type"][value="check_in_out"]').prop('checked', true);
        modal.find('#date-input').val('{{ date('Y-m-d') }}');
        modal.find('#notes-input').val('');
        toggleTimeFields(modal, 'check_in_out');
        $('.leave-warning, .shift-warning, .holiday-warning, .attendance-exists-warning').hide();
        modal.find('.modal-content').css('background-color', '#fff');
        modal.find('.submit-button').prop('disabled', false).removeClass('disabled');
    });

    $('#addAttendanceModal').on('change', 'input[name="action_type"]', function () {
        const action = $(this).val();
        toggleTimeFields($('#addAttendanceModal'), action);
        $('#check-in-input').prop('required', action === 'check_in_only');
        $('#check-out-input').prop('required', action === 'check_out_only');
        if (action === 'check_out_only') $('#check-in-input').val('');
        if (action === 'check_in_only') $('#check-out-input').val('');
    });

    $('#addAttendanceForm').on('submit', function (e) {
        const action = $('input[name="action_type"]:checked').val();
        const status = $('#status-select').val();
        const checkIn = $('#check-in-input').val();
        const checkOut = $('#check-out-input').val();
        let message = '';
        if (action === 'check_in_only' && !checkIn) {
            message = 'تسجيل الحضور فقط يحتاج وقت الحضور.';
        } else if (action === 'check_out_only' && !checkOut) {
            message = 'تسجيل الانصراف فقط يحتاج وقت الانصراف.';
        } else if (action === 'check_in_out' && ['present', 'late', 'early_leave'].indexOf(status) !== -1 && !checkIn) {
            message = 'وقت الحضور مطلوب.';
        } else if (action === 'check_in_out' && ['present', 'early_leave'].indexOf(status) !== -1 && !checkOut) {
            message = 'وقت الانصراف مطلوب.';
        }
        if (message) {
            e.preventDefault();
            alert(message);
            return;
        }
        if (window.hrmsGuardFutureSubmit) {
            window.hrmsGuardFutureSubmit(e, $('#date-input').val());
        }
    });

    $('#addAttendanceModal').on('shown.bs.modal', function() {
        var modal = $(this);
        var employeeSelect = modal.find('#employee-select');
        if (employeeSelect.hasClass('select2-hidden-accessible')) employeeSelect.select2('destroy');
        employeeSelect.select2({ dropdownParent: modal.find('.modal-content'), placeholder: "اختر الموظف", allowClear: true, dir: 'rtl', width: '100%' });
        formatTimeFields(modal);
        const employeeId = employeeSelect.val();
        const date = modal.find('#date-input').val();
        if (employeeId && date) checkLeaveAndHoliday(modal, employeeId, date);
    });

    $('#addAttendanceModal').on('hidden.bs.modal', function() {
        var employeeSelect = $(this).find('#employee-select');
        if (employeeSelect.hasClass('select2-hidden-accessible')) employeeSelect.select2('destroy');
    });

$('#editAttendanceModal').on('shown.bs.modal', function () {
    const modal = $(this);
    const employeeSelect = $('#edit_employee_id');

    if (employeeSelect.hasClass('select2-hidden-accessible')) {
        employeeSelect.select2('destroy');
    }

    employeeSelect.select2({
        dropdownParent: modal,
        placeholder: 'اختر موظفًا',
        allowClear: true,
        dir: 'rtl',
        width: '100%',
        templateResult: function (state) {
            if (!state.id) return state.text;
            var $opt = $(state.element);
            var job = $opt.attr('data-job-number') || '';
            var inactive = $opt.data('is-active') === 'inactive';
            var $row = $('<span class="dir-opt"></span>');
            $row.append($('<span class="dir-opt-avatar"></span>').append($('<i class="fas fa-user"></i>')));
            $row.append($('<span class="dir-opt-name"></span>').text(state.text));
            if (job) $row.append($('<span class="dir-opt-job"></span>').text(job));
            if (inactive) $row.append($('<span class="edit-att-inactive"></span>').text('غير نشط'));
            return $row;
        },
        templateSelection: function (state) {
            if (!state.id) return state.text;
            var $opt = $(state.element);
            var job = $opt.attr('data-job-number') || '';
            var $row = $('<span class="dir-opt"></span>');
            $row.append($('<span class="dir-opt-avatar"></span>').append($('<i class="fas fa-user"></i>')));
            $row.append($('<span class="dir-opt-name"></span>').text(state.text));
            if (job) $row.append($('<span class="dir-opt-job"></span>').text(job));
            return $row;
        }
    });

    function checkEmployeeStatus(selectedOption) {
    const isActive = selectedOption.data('is-active');
    const employeeName = selectedOption.text().trim();

    modal.find('.inactive-warning').remove();

    if (isActive === 'inactive') {
        modal.find('.modal-body').prepend(`
            <div class="alert alert-danger inactive-warning" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>تنبيه:</strong> الموظف <strong>${employeeName}</strong> غير نشط حالياً.
            </div>
        `);
        modal.find('.modal-content').css('border', '3px solid #dc3545');
    } else {
        modal.find('.modal-content').css('border', '');
    }
}

    employeeSelect.off('change.select2').on('change.select2', function () {
        const selectedOption = $(this).find('option:selected');
        const projectName = selectedOption.data('project-name') || 'غير محدد';
        const startTime = selectedOption.data('start-time');
        const endTime = selectedOption.data('end-time');
        const employeeId = $(this).val();
        const date = $('#edit_date').val();
        const attendanceId = $('#edit_attendance_id').val();

        $('#edit_project_name').text(projectName).toggle(projectName !== 'غير محدد');
        modal.find('.shift-warning').toggle(!startTime || !endTime);

        if (selectedOption.val()) {
            checkEmployeeStatus(selectedOption);
        } else {
            modal.find('.inactive-warning').remove();
            modal.find('.modal-content').css('border', '');
        }

        if (employeeId && date) {
            checkLeaveAndHoliday(modal, employeeId, date, attendanceId);
        }
    });

    $('#edit_date').off('change').on('change', function() {
        const employeeId = $('#edit_employee_id').val();
        const date = $(this).val();
        const attendanceId = $('#edit_attendance_id').val();

        if (employeeId && date) {
            checkLeaveAndHoliday(modal, employeeId, date, attendanceId);
        }
    });

    setTimeout(function() {
        const selectedOption = employeeSelect.find('option:selected');
        if (selectedOption.val()) {
            checkEmployeeStatus(selectedOption);
        }
    }, 300);
});

$('#editAttendanceModal').on('hidden.bs.modal', function () {
    const modal = $(this);
    modal.find('.inactive-warning').remove();
    modal.find('.modal-content').css('border', '');
    modal.find('.holiday-warning, .shift-warning, .leave-warning, .attendance-exists-warning').hide();
    modal.find('.modal-content').css('background-color', '#fff');
    modal.find('.submit-button').prop('disabled', false).removeClass('disabled');

    if ($('#edit_employee_id').hasClass('select2-hidden-accessible')) {
        $('#edit_employee_id').select2('destroy');
    }
});
    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        let editUrl = $(this).data('url');
        $.ajax({
            url: editUrl, method: 'GET',
            success: function(data) {
                $('#edit_attendance_id').val(data.id);
                $('#editAttendanceForm').attr('action', editUrl.replace('/edit', ''));
                $('#edit_employee_id').val(data.employee_id).trigger('change.select2');
                $('#edit_date').val(data.date);
                $('#edit_status').val(data.status);
                $('#edit_notes').val(data.notes);
                $('#edit_check_in').val(data.check_in ? data.check_in.substring(0, 5) : '');
                $('#edit_check_out').val(data.check_out ? data.check_out.substring(0, 5) : '');
                syncEditAttendanceTimes();
                $('.holiday-warning, .shift-warning, .leave-warning, .attendance-exists-warning').hide();
                $('#editAttendanceModal').find('.modal-content').css('background-color', '#fff');
                checkLeaveAndHoliday($('#editAttendanceModal'), data.employee_id, data.date, data.id);
                $('#editAttendanceModal').modal('show');
            },
            error: function(xhr) { alert('فشل في تحميل بيانات السجل.'); }
        });
    });

    $('#editAttendanceModal').on('hidden.bs.modal', function() {
        const modal = $(this);
        modal.find('.holiday-warning, .shift-warning, .leave-warning, .attendance-exists-warning').hide();
        modal.find('.modal-content').css('background-color', '#fff');
        modal.find('.submit-button').prop('disabled', false).removeClass('disabled');
        if ($('#edit_employee_id').hasClass('select2-hidden-accessible')) $('#edit_employee_id').select2('destroy');
    });

    function syncEditAttendanceTimes() {
        const status = $('#edit_status').val();
        const checkIn = $('#edit_check_in');
        const checkOut = $('#edit_check_out');
        const hint = $('#edit-time-hint');
        if (status === 'absent') {
            checkIn.val('').prop('disabled', true);
            checkOut.val('').prop('disabled', true);
            hint.text('الغياب يمسح وقت الحضور ووقت الانصراف.');
            return;
        }
        checkIn.prop('disabled', false);
        checkOut.prop('disabled', false);
        hint.text(status === 'present' ? 'الحضور يلزم وقت حضور أو وقت انصراف.' : '');
    }

    $('#edit_status').on('change', syncEditAttendanceTimes);

    $('#editAttendanceForm').on('submit', function(e) {
        if ($('#edit_status').val() === 'present' && !$('#edit_check_in').val() && !$('#edit_check_out').val()) {
            e.preventDefault();
            alert('أدخل وقت الحضور أو وقت الانصراف قبل حفظ الحضور.');
            return;
        }
        if (window.hrmsGuardFutureSubmit) {
            window.hrmsGuardFutureSubmit(e, $('#edit_date').val());
        }
    });

    $('#edit_check_in').on('change', function() {
        const modal = $(this).closest('.modal');
        const checkIn = $(this).val();
        const selectedOption = modal.find('#edit_employee_id option:selected');
        const startTime = selectedOption.data('start-time');
        if (checkIn && startTime) {
            const checkInMinutes = parseInt(checkIn.split(':')[0]) * 60 + parseInt(checkIn.split(':')[1]);
            const startTimeMinutes = parseInt(startTime.split(':')[0]) * 60 + parseInt(startTime.split(':')[1]);
            if (checkInMinutes < startTimeMinutes - 120) modal.find('.shift-warning').text('⚠ وقت الحضور مبكر جدًا بأكثر من ساعتين عن بداية الشيفت (' + startTime + ').').show();
            else if (checkInMinutes > startTimeMinutes + 120) modal.find('.shift-warning').text('⚠ وقت الحضور متأخر جدًا بأكثر من ساعتين عن بداية الشيفت (' + startTime + ').').show();
            else modal.find('.shift-warning').hide();
        } else { modal.find('.shift-warning').hide(); }
    });

    let flatpickrInstance = null;
    function fetchLateCount(employeeId, dateFilter, filterType) {
        if (!employeeId) { $('#lateCount').hide(); return; }
        let data = { employee_id: employeeId };
        if (dateFilter && filterType === 'month') data.month = dateFilter;
        if (dateFilter && filterType === 'day') data.date = dateFilter;
        $.ajax({
            url: routes.getLateCount, method: 'GET', data,
            success: function(response) { if (response.success) { $('#lateCountValue').text(response.late_count); $('#lateCount').show(); } }
        });
    }

    $('#statusFilter').on('change', function() { saveFiltersToLocalStorage(); table.ajax.reload(); $('#lateCount').hide(); });
    $('#employeeFilter').on('change', function() {
        let employeeId = $(this).find('option:selected').data('employee-id');
        let dateFilter = $('#dateFilter').val();
        let filterType = $('input[name="dateFilterType"]:checked').val();
        saveFiltersToLocalStorage(); table.ajax.reload(); fetchLateCount(employeeId, dateFilter, filterType);
    });
    $('#projectFilter, #activeFilter').on('change', function() { saveFiltersToLocalStorage(); table.ajax.reload(); $('#lateCount').hide(); });

    function initializeFlatpickr(filterType, selectedDate = null) {
        if (flatpickrInstance) flatpickrInstance.destroy();
        let config = {};
        let defaultDate = selectedDate ? new Date(selectedDate) : new Date();
        if (filterType === 'month') {
            config = {
                plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m", altFormat: "F Y" })],
                altInput: true, static: true, defaultDate: defaultDate,
                onChange: function(selectedDates, dateStr, instance) {
                    instance.setDate(dateStr, false); $('#dateFilter').val(dateStr);
                    let employeeId = $('#employeeFilter').find('option:selected').data('employee-id');
                    saveFiltersToLocalStorage(); table.ajax.reload(); fetchLateCount(employeeId, dateStr, 'month');
                }
            };
            $('#dateFilter').attr('placeholder', 'اختر الشهر');
        } else {
            config = {
                dateFormat: "Y-m-d", altInput: true, altFormat: "F j, Y", static: true, defaultDate: defaultDate,
                onChange: function(selectedDates, dateStr, instance) {
                    instance.setDate(dateStr, false); $('#dateFilter').val(dateStr);
                    let employeeId = $('#employeeFilter').find('option:selected').data('employee-id');
                    saveFiltersToLocalStorage(); table.ajax.reload(); fetchLateCount(employeeId, dateStr, 'day');
                }
            };
            $('#dateFilter').attr('placeholder', 'اختر اليوم');
        }
        flatpickrInstance = flatpickr('#dateFilter', config);
        let initialValue = filterType === 'month' ? defaultDate.toISOString().slice(0, 7) : defaultDate.toISOString().slice(0, 10);
        flatpickrInstance.setDate(initialValue, false);
        $('#dateFilter').val(initialValue);
    }

    initializeFlatpickr('month');
    $('input[name="dateFilterType"]').on('change', function() {
        let filterType = $(this).val();
        let defaultDate = new Date().toISOString().slice(0, filterType === 'month' ? 7 : 10);
        initializeFlatpickr(filterType, defaultDate);
        let dateFilter = $('#dateFilter').val();
        let employeeId = $('#employeeFilter').find('option:selected').data('employee-id');
        saveFiltersToLocalStorage(); table.ajax.reload(); fetchLateCount(employeeId, dateFilter, filterType);
    });

    restoreFiltersFromLocalStorage();
    table.ajax.reload(null, true);

    $('#departmentFilter').on('change', function() {
        saveFiltersToLocalStorage(); table.ajax.reload(); $('#lateCount').hide();
    });

    function updateLockStatus() {
        const projectId = $('#projectFilter').val();
        const dateValue = $('#dateFilter').val();
        const filterType = $('input[name="dateFilterType"]:checked').val();
        $('#month-locked-alert').addClass('d-none');
        $('.locked-sensitive').removeClass('d-none');
        if (!projectId || !dateValue) return;
        let monthToCheck = '';
        if (filterType === 'month') monthToCheck = dateValue;
        else if (filterType === 'day') monthToCheck = dateValue.substring(0, 7);
        if (!monthToCheck) return;
        $.ajax({
            url: '{{ route("attendances.check-month-locked") }}', type: 'GET',
            data: { project_id: projectId, month: monthToCheck },
            success: function(response) {
                if (response.locked) {
                    $('.locked-sensitive').addClass('d-none');
                    $('#month-locked-alert').removeClass('d-none');
                    $('#month-locked-alert').html(`<strong><i class="fas fa-lock me-1"></i> الشهر معتمد (مقفل)</strong><br>لا يمكن إضافة أو تعديل أو حذف أي سجلات حضور في هذا الشهر.`);
                } else {
                    $('.locked-sensitive').removeClass('d-none');
                    $('#month-locked-alert').addClass('d-none');
                }
            },
            error: function() { $('.locked-sensitive').removeClass('d-none'); $('#month-locked-alert').addClass('d-none'); }
        });
    }
    });
</script>
<script>
(function bootAttendanceEmployeeSelect2() {
    if (!window.jQuery || !jQuery.fn.select2) {
        window.addEventListener('load', bootAttendanceEmployeeSelect2);
        return;
    }

    jQuery(function ($) {
        var $el = $('#employeeFilter');
        if (!$el.length) return;

        function formatEmployee(state) {
            if (!state.id) {
                return state.text;
            }
            var job = $(state.element).attr('data-job-number') || '';
            var $row = $('<span class="dir-opt"></span>');
            $row.append(
                $('<span class="dir-opt-avatar"></span>').append($('<i class="fas fa-user"></i>'))
            );
            $row.append($('<span class="dir-opt-name"></span>').text(state.text));
            if (job) {
                $row.append($('<span class="dir-opt-job"></span>').text(job));
            }
            return $row;
        }

        if ($el.hasClass('select2-hidden-accessible')) {
            try { $el.select2('destroy'); } catch (e) {}
        }
        $el.select2({
            placeholder: 'الكل',
            allowClear: true,
            width: '100%',
            dir: 'rtl',
            selectionCssClass: 'dir-select2-selection',
            dropdownCssClass: 'dir-select2-dropdown',
            templateResult: formatEmployee,
            templateSelection: formatEmployee,
            matcher: function (params, data) {
                if ($.trim(params.term) === '') return data;
                if (typeof data.text === 'undefined') return null;
                var term = params.term.toString().toLowerCase();
                var text = data.text.toString().toLowerCase();
                var job = ($(data.element).attr('data-job-number') || '').toString().toLowerCase();
                return (text.indexOf(term) > -1 || job.indexOf(term) > -1) ? data : null;
            },
            language: {
                noResults: function () { return 'لا توجد نتائج'; },
                searching: function () { return 'جاري البحث...'; }
            }
        });

        function formatCentered(state) {
            return $('<span class="att-center-opt"></span>').text(state.text || '');
        }

        function initCenteredFilter($select) {
            if (!$select.length) return;
            if ($select.hasClass('select2-hidden-accessible')) {
                try { $select.select2('destroy'); } catch (e) {}
            }
            $select.select2({
                width: '100%',
                dir: 'rtl',
                allowClear: $select.find('option[value=""]').length > 0,
                selectionCssClass: 'dir-select2-selection',
                dropdownCssClass: 'dir-select2-dropdown',
                templateResult: formatCentered,
                templateSelection: formatCentered
            });
        }

        initCenteredFilter($('#projectFilter'));
        initCenteredFilter($('#departmentFilter'));
        initCenteredFilter($('#statusFilter'));
        initCenteredFilter($('#activeFilter'));
    });
})();
</script>
@endsection