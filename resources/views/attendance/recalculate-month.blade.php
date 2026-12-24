@extends('layouts.app')

@section('title', 'إعادة احتساب شهر كامل - جميع المقاييس')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-calendar-alt me-2"></i>
                إعادة احتساب شهر كامل
            </h4>
            <p class="mb-0 mt-2 text-white-50 small">
                ⚠️ هذه العملية تعيد حساب جميع أيام الشهر بشكل كامل ومعالجة جميع المقاييس:
            </p>
            <div class="row mt-2 text-white-50 small">
                <div class="col-md-3">✓ التأخير (دقائق)</div>
                <div class="col-md-3">✓ الانصراف المبكر (دقائق)</div>
                <div class="col-md-3">✓ العمل الإضافي (دقائق)</div>
                <div class="col-md-3">✓ جزاءات التأخير الفردية والتراكمية</div>
                <div class="col-md-3">✓ جزاءات الانصراف المبكر</div>
                <div class="col-md-3">✓ خصومات الغياب والإجازات</div>
                <div class="col-md-3">✓ مكافآت العمل الإضافي</div>
                <div class="col-md-3">✓ مكافآت العمل في الإجازات</div>
            </div>
        </div>
        
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            
            <!-- نموذج البحث الأساسي -->
            <form method="GET" action="{{ route('attendance.recalculate.full-month.form') }}" class="row g-3 mb-4" id="filterForm">
                <div class="col-md-5">
                    <label class="form-label fw-bold">المشروع</label>
                    <select name="project_id" class="form-select" required>
                        <option value="">-- اختر المشروع --</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-5">
                    <label class="form-label fw-bold">الشهر</label>
                    <input type="month" name="month" class="form-control" value="{{ $selectedMonth }}" required>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i> عرض الموظفين
                    </button>
                </div>
            </form>
            
            @if(request()->has('project_id') && request()->has('month') && isset($employees))
                
                <!-- ============================================================ -->
                <!-- ✅✅✅ قسم البحث المتقدم (بالاسم والرقم الوظيفي) - بدون ريلود -->
                <!-- ============================================================ -->
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <div class="card border-primary">
                            <div class="card-body py-2">
                                <div class="row g-2">
                                    <input type="hidden" id="searchProjectId" value="{{ $selectedProjectId ?? '' }}">
                                    <input type="hidden" id="searchMonth" value="{{ $selectedMonth ?? '' }}">
                                    
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <span class="input-group-text bg-primary text-white">
                                                <i class="fas fa-search"></i>
                                            </span>
                                            <input type="text" id="searchInput" class="form-control" 
                                                   placeholder="🔍 بحث بالاسم أو الرقم الوظيفي أو المعرف..."
                                                   value="{{ $searchTerm ?? '' }}">
                                            <button type="button" id="searchBtn" class="btn btn-primary">
                                                <i class="fas fa-search"></i> بحث
                                            </button>
                                            <button type="button" id="clearSearchBtn" class="btn btn-outline-secondary" style="display: {{ !empty($searchTerm) ? 'inline-block' : 'none' }};">
                                                <i class="fas fa-times"></i> إلغاء
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge bg-info text-dark p-2" id="resultCountBadge">
                                            <i class="fas fa-users me-1"></i>
                                            عدد النتائج: <span id="resultCount">{{ $employees->count() ?? 0 }}</span>
                                        </span>
                                        <span class="badge bg-warning text-dark p-2" id="searchTermBadge" style="display: {{ !empty($searchTerm) ? 'inline-block' : 'none' }};">
                                            <i class="fas fa-filter me-1"></i>
                                            نتائج البحث: "<span id="searchTermDisplay">{{ $searchTerm ?? '' }}</span>"
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- إحصائيات موسعة -->
                <div class="row mb-4" id="statsContainer">
                    <div class="col-md-2 col-6">
                        <div class="alert alert-info text-center p-2">
                            <h6 class="mb-0"><i class="fas fa-users"></i> الموظفين</h6>
                            <h3 class="mb-0" id="statTotalEmployees">{{ $stats['total_employees'] ?? 0 }}</h3>
                            <small>لديهم حضور</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="alert alert-primary text-center p-2">
                            <h6 class="mb-0"><i class="fas fa-calendar-check"></i> أيام حضور</h6>
                            <h3 class="mb-0" id="statTotalAttendance">{{ $stats['total_attendance'] ?? 0 }}</h3>
                            <small>إجمالي الأيام</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="alert alert-warning text-center p-2">
                            <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> تأخير</h6>
                            <h3 class="mb-0" id="statTotalLate">{{ $stats['total_late_days'] ?? 0 }}</h3>
                            <small>إجمالي الأيام</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="alert alert-secondary text-center p-2">
                            <h6 class="mb-0"><i class="fas fa-running"></i> انصراف مبكر</h6>
                            <h3 class="mb-0" id="statTotalEarlyLeave">{{ $stats['total_early_leave_days'] ?? 0 }}</h3>
                            <small>إجمالي الأيام</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="alert alert-success text-center p-2">
                            <h6 class="mb-0"><i class="fas fa-star"></i> عمل إضافي</h6>
                            <h3 class="mb-0" id="statTotalOvertime">{{ $stats['total_overtime_days'] ?? 0 }}</h3>
                            <small>إجمالي الأيام</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="alert alert-danger text-center p-2">
                            <h6 class="mb-0"><i class="fas fa-gavel"></i> جزاءات</h6>
                            <h3 class="mb-0" id="statTotalPenalties">{{ $employees->sum('penalties_count') ?? 0 }}</h3>
                            <small>إجمالي الجزاءات</small>
                        </div>
                    </div>
                </div>
                
                <!-- قائمة الموظفين -->
                <form id="recalculateForm" method="POST" action="{{ route('attendance.recalculate.full-month') }}" onsubmit="return false;">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                        <h5><i class="fas fa-users me-2"></i>الموظفين المتاحين لإعادة الحساب</h5>
                        <div class="btn-group btn-group-sm flex-wrap">
                            <button type="button" class="btn btn-outline-primary" id="selectAllBtn">
                                <i class="fas fa-check-double"></i> الكل
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="deselectAllBtn">
                                <i class="fas fa-times"></i> إلغاء الكل
                            </button>
                            <button type="button" class="btn btn-outline-warning" id="selectLateOnlyBtn">
                                <i class="fas fa-exclamation-triangle"></i> المتأخرين
                            </button>
                            <button type="button" class="btn btn-outline-info" id="selectEarlyLeaveOnlyBtn">
                                <i class="fas fa-running"></i> الانصراف المبكر
                            </button>
                            <button type="button" class="btn btn-outline-success" id="selectOvertimeOnlyBtn">
                                <i class="fas fa-star"></i> الإضافي
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                        <table class="table table-bordered table-hover table-sm">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th width="40"><input type="checkbox" id="checkAll"></th>
                                    <th>#</th>
                                    <th>الموظف</th>
                                    <th>القسم</th>
                                    <th class="text-center">حضور</th>
                                    <th class="text-center text-warning" title="أيام التأخير">⚠️ تأخير</th>
                                    <th class="text-center text-info" title="أيام الانصراف المبكر">🏃 انصراف مبكر</th>
                                    <th class="text-center text-success" title="أيام العمل الإضافي">💪 إضافي</th>
                                    <th class="text-center text-danger" title="إجمالي الجزاءات">💰 جزاءات</th>
                                </tr>
                            </thead>
                            <tbody id="employeesTableBody">
                                @forelse($employees as $index => $employee)
                                @php
$hasIssue = ($employee->attendance_count > 0);                                @endphp
                                <tr class="{{ $hasIssue ? 'table-warning' : '' }}" data-employee-id="{{ $employee->id }}">
                                    <td>
                                        <input type="checkbox" value="{{ $employee->id }}"
                                               class="employee-checkbox"
                                               {{ $hasIssue ? 'checked' : '' }}>
                                    </td>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $employee->name }}</strong><br>
                                        <small class="text-muted">EMP-{{ $employee->job_number ?? $employee->id }}</small>
                                    </td>
                                    <td>{{ $employee->department->name ?? '-' }}</td>
                                    <td class="text-center attendance-count">{{ $employee->attendance_count }}</td>
                                    <td class="text-center">
                                        @if($employee->late_count > 0)
                                            <span class="badge bg-primary late-count">{{ $employee->late_count }}</span>
                                        @else
                                            <span class="text-muted late-count">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(($employee->early_leave_count ?? 0) > 0)
                                            <span class="badge bg-warning text-dark early-leave-count">{{ $employee->early_leave_count }}</span>
                                        @else
                                            <span class="text-muted early-leave-count">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(($employee->overtime_days_count ?? 0) > 0)
                                            <span class="badge bg-success overtime-count">{{ $employee->overtime_days_count }}</span>
                                        @else
                                            <span class="text-muted overtime-count">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(($employee->penalties_count ?? 0) > 0)
                                            <span class="badge bg-danger penalties-count">{{ $employee->penalties_count }}</span>
                                        @else
                                            <span class="badge bg-secondary penalties-count">0</span>
                                        @endif
                                    </td>
                                   
                                </tr>
                                @empty
                                <tr id="noResultsRow">
                                    <td colspan="10" class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-2x d-block mb-2"></i>
                                        لا يوجد موظفين لديهم حضور في هذا الشهر
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($employees->isNotEmpty())
                        <div class="mt-4">
                            <!-- شريط التقدم -->
                            <div id="progressArea" style="display: none;">
                                <div class="card border-primary mb-3">
                                    <div class="card-body">
                                        <h5 id="progressTitle">جاري إعادة احتساب الشهر...</h5>
                                        <div class="progress mb-2" style="height: 35px;">
                                            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                                 role="progressbar" style="width: 0%; font-size: 14px; font-weight: bold;">
                                                <span id="progressPercentage">0%</span>
                                            </div>
                                        </div>
                                        <div id="progressDetails" class="text-muted small"></div>
                                        <div id="progressResults" class="mt-3" style="max-height: 400px; overflow-y: auto;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="button" id="startRecalculateBtn" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-sync-alt me-2"></i>
                                إعادة احتساب الموظفين المحددين (جميع المقاييس)
                            </button>
                        </div>
                    @endif
                </form>
            @endif
        </div>
    </div>
</div>

<!-- ==================================================== -->
<!-- ✅✅✅ مودال التأكيد المميز قبل إعادة الحساب ========= -->
<!-- ==================================================== -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    تأكيد إعادة احتساب الشهر
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body" id="confirmModalBody">
                <!-- سيتم ملء المحتوى بواسطة JavaScript -->
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-2">جاري تحضير البيانات...</p>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> إلغاء
                </button>
                <button type="button" class="btn btn-success" id="confirmRecalculateBtn">
                    <i class="fas fa-check-circle me-1"></i>
                    تأكيد وإعادة الحساب
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .progress-bar {
        transition: width 0.3s ease;
    }
    .table th, .table td {
        vertical-align: middle;
        font-size: 13px;
    }
    .badge {
        font-size: 12px;
        padding: 4px 8px;
    }
    .btn-sm {
        margin: 0 2px;
    }
    .alert {
        margin-bottom: 0;
    }
    .modal-content {
        border-radius: 15px;
        overflow: hidden;
    }
    .modal-header {
        border-bottom: none;
    }
    .modal-footer {
        border-top: none;
    }
    .highlight-row {
        animation: highlightFade 0.5s ease;
    }
    @keyframes highlightFade {
        0% { background-color: #fff3cd; }
        100% { background-color: transparent; }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#recalculateForm').on('submit', function(e) {
        e.preventDefault();
        return false;
    });

    // ==================== دوال مساعدة ====================
    function escapeHtml(text) {
        if (!text) return '';
        return text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // ==================== ✅ متغير لتخزين التحديدات بشكل دائم ====================
    let selectedEmployees = {};

    // ==================== ✅ تحميل التحديدات من الجدول عند التحميل ====================
    function loadSelectedFromTable() {
        $('.employee-checkbox:checked').each(function() {
            let id = String($(this).val());
            selectedEmployees[id] = true;
        });
    }

    // ==================== ✅ حفظ التحديدات في localStorage (اختياري) ====================
    function saveSelectedToStorage() {
        try {
            localStorage.setItem('recalculate_selected_employees', JSON.stringify(selectedEmployees));
        } catch(e) {}
    }

    function loadSelectedFromStorage() {
        try {
            let saved = localStorage.getItem('recalculate_selected_employees');
            if (saved) {
                selectedEmployees = JSON.parse(saved);
            }
        } catch(e) {}
    }

    // ==================== ✅ دالة لتحديث حالة التحديد ====================
    function setEmployeeSelected(id, isChecked) {
        if (isChecked) {
            selectedEmployees[id] = true;
        } else {
            delete selectedEmployees[id];
        }
        saveSelectedToStorage();
        updateCheckAllStatus();
    }

    // ==================== ✅ دالة للتحقق من أن الموظف محدد ====================
    function isEmployeeSelected(id) {
        return selectedEmployees[id] === true;
    }

    // ==================== تحديث حالة checkbox الرئيسي ====================
    function updateCheckAllStatus() {
        let total = $('.employee-checkbox').length;
        let checked = $('.employee-checkbox:checked').length;
        let allChecked = total > 0 && checked === total;
        $('#checkAll').prop('checked', allChecked);
    }

    // ==================== ربط أحداث الـ checkboxes ====================
    function bindCheckboxEvents() {
        $('.employee-checkbox').off('change').on('change', function() {
            let id = String($(this).val());
            let isChecked = $(this).is(':checked');
            setEmployeeSelected(id, isChecked);
            updateCheckAllStatus();
        });
    }

    // ==================== البحث بدون ريلود (AJAX) ====================
    let searchTimeout;

    function performSearch() {
        let searchTerm = $('#searchInput').val().trim();
        let projectId = $('#searchProjectId').val();
        let month = $('#searchMonth').val();

        if (!projectId || !month) {
            return;
        }

        $('#searchBtn').html('<i class="fas fa-spinner fa-spin"></i>');
        $('#searchBtn').prop('disabled', true);

        $.ajax({
            url: '{{ route("attendance.recalculate.search") }}',
            type: 'GET',
            data: {
                project_id: projectId,
                month: month,
                search: searchTerm
            },
            success: function(response) {
                if (response.success) {
                    updateTable(response.data.employees, searchTerm);
                    updateStats(response.data.stats);
                    $('#resultCount').text(response.data.total_count);

                    if (searchTerm) {
                        $('#searchTermBadge').show();
                        $('#searchTermDisplay').text(searchTerm);
                        $('#clearSearchBtn').show();
                    } else {
                        $('#searchTermBadge').hide();
                        $('#clearSearchBtn').hide();
                    }
                }
            },
            error: function(xhr) {
                console.error('Search error:', xhr);
            },
            complete: function() {
                $('#searchBtn').html('<i class="fas fa-search"></i> بحث');
                $('#searchBtn').prop('disabled', false);
            }
        });
    }

    // ==================== ✅ تحديث الجدول مع الحفاظ على التحديدات ====================
    function updateTable(employees, searchTerm) {
        let tbody = $('#employeesTableBody');
        tbody.empty();

        if (employees.length === 0) {
            tbody.html(`
                <tr id="noResultsRow">
                    <td colspan="10" class="text-center text-muted py-4">
                        <i class="fas fa-search fa-2x d-block mb-2"></i>
                        ${searchTerm ? 'لا توجد نتائج مطابقة للبحث: "' + escapeHtml(searchTerm) + '"' : 'لا يوجد موظفين لديهم حضور في هذا الشهر'}
                    </td>
                </tr>
            `);
            return;
        }

        employees.forEach(function(employee, index) {
            let hasIssue = employee.attendance_count > 0;
            let rowClass = hasIssue ? 'table-warning' : '';

            // ✅✅✅ المفتاح: استخدام selectedEmployees لتحديد التحديد
            let isChecked = isEmployeeSelected(String(employee.id));

            let lateBadge = employee.late_count > 0 
                ? `<span class="badge bg-primary late-count">${employee.late_count}</span>`
                : `<span class="text-muted late-count">-</span>`;

            let earlyLeaveBadge = (employee.early_leave_count || 0) > 0 
                ? `<span class="badge bg-warning text-dark early-leave-count">${employee.early_leave_count}</span>`
                : `<span class="text-muted early-leave-count">-</span>`;

            let overtimeBadge = (employee.overtime_days_count || 0) > 0 
                ? `<span class="badge bg-success overtime-count">${employee.overtime_days_count}</span>`
                : `<span class="text-muted overtime-count">-</span>`;

            let penaltiesBadge = (employee.penalties_count || 0) > 0 
                ? `<span class="badge bg-danger penalties-count">${employee.penalties_count}</span>`
                : `<span class="badge bg-secondary penalties-count">0</span>`;

            let row = `
                <tr class="${rowClass}" data-employee-id="${employee.id}">
                    <td>
                        <input type="checkbox" value="${employee.id}"
                               class="employee-checkbox" ${isChecked ? 'checked' : ''}>
                    </td>
                    <td>${index + 1}</td>
                    <td>
                        <strong>${escapeHtml(employee.name)}</strong><br>
                        <small class="text-muted">EMP-${employee.job_number || employee.id}</small>
                    </td>
                    <td>${escapeHtml(employee.department_name || '-')}</td>
                    <td class="text-center attendance-count">${employee.attendance_count}</td>
                    <td class="text-center">${lateBadge}</td>
                    <td class="text-center">${earlyLeaveBadge}</td>
                    <td class="text-center">${overtimeBadge}</td>
                    <td class="text-center">${penaltiesBadge}</td>
                </tr>
            `;
            tbody.append(row);
        });

        bindCheckboxEvents();
        updateCheckAllStatus();
    }

    // ==================== تحديث الإحصائيات ====================
    function updateStats(stats) {
        $('#statTotalEmployees').text(stats.total_employees || 0);
        $('#statTotalAttendance').text(stats.total_attendance || 0);
        $('#statTotalLate').text(stats.total_late_days || 0);
        $('#statTotalEarlyLeave').text(stats.total_early_leave_days || 0);
        $('#statTotalOvertime').text(stats.total_overtime_days || 0);
        $('#statTotalPenalties').text(stats.total_penalties || 0);
    }

    // ==================== أحداث البحث ====================
    $('#searchInput').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            performSearch();
        }
    });

    $('#searchBtn').click(function() {
        performSearch();
    });

    $('#searchInput').on('input', function() {
        clearTimeout(searchTimeout);
        let searchTerm = $(this).val().trim();

        if (searchTerm === '') {
            performSearch();
            return;
        }

        searchTimeout = setTimeout(function() {
            performSearch();
        }, 300);
    });

    $('#clearSearchBtn').click(function() {
        $('#searchInput').val('');
        performSearch();
    });

    // ==================== ✅ أزرار تحديد الموظفين (مع تحديث selectedEmployees) ====================

    // تحديد الكل
    $('#checkAll, #selectAllBtn').click(function() {
        $('.employee-checkbox').each(function() {
            let id = String($(this).val());
            $(this).prop('checked', true);
            setEmployeeSelected(id, true);
        });
        updateCheckAllStatus();
    });

    // إلغاء الكل - ✅ يحذف من selectedEmployees
    $('#deselectAllBtn').click(function() {
        $('.employee-checkbox').each(function() {
            let id = String($(this).val());
            $(this).prop('checked', false);
            setEmployeeSelected(id, false);
        });
        updateCheckAllStatus();
    });

    // تحديد المتأخرين فقط
    $('#selectLateOnlyBtn').click(function() {
        // ✅ أولاً: إلغاء تحديد الكل من selectedEmployees
        $('.employee-checkbox').each(function() {
            let id = String($(this).val());
            setEmployeeSelected(id, false);
        });

        $('.employee-checkbox').each(function() {
            let row = $(this).closest('tr');
            let lateCell = row.find('td:nth-child(6) .late-count');
            let isLate = lateCell.length && lateCell.text() !== '-' && parseInt(lateCell.text()) > 0;
            $(this).prop('checked', isLate);
            if (isLate) {
                setEmployeeSelected(String($(this).val()), true);
            }
        });
        updateCheckAllStatus();
    });

    // تحديد موظفي الانصراف المبكر فقط
    $('#selectEarlyLeaveOnlyBtn').click(function() {
        $('.employee-checkbox').each(function() {
            let id = String($(this).val());
            setEmployeeSelected(id, false);
        });

        $('.employee-checkbox').each(function() {
            let row = $(this).closest('tr');
            let earlyLeaveCell = row.find('td:nth-child(7) .early-leave-count');
            let isEarlyLeave = earlyLeaveCell.length && earlyLeaveCell.text() !== '-' && parseInt(earlyLeaveCell.text()) > 0;
            $(this).prop('checked', isEarlyLeave);
            if (isEarlyLeave) {
                setEmployeeSelected(String($(this).val()), true);
            }
        });
        updateCheckAllStatus();
    });

    // تحديد موظفي العمل الإضافي فقط
    $('#selectOvertimeOnlyBtn').click(function() {
        $('.employee-checkbox').each(function() {
            let id = String($(this).val());
            setEmployeeSelected(id, false);
        });

        $('.employee-checkbox').each(function() {
            let row = $(this).closest('tr');
            let overtimeCell = row.find('td:nth-child(8) .overtime-count');
            let isOvertime = overtimeCell.length && overtimeCell.text() !== '-' && parseInt(overtimeCell.text()) > 0;
            $(this).prop('checked', isOvertime);
            if (isOvertime) {
                setEmployeeSelected(String($(this).val()), true);
            }
        });
        updateCheckAllStatus();
    });

    // ==================== عرض مودال التأكيد ====================
    $('#startRecalculateBtn').click(function() {
        // ✅ جلب التحديدات من selectedEmployees (وليس من الـ DOM)
        let selectedEmployeesList = Object.keys(selectedEmployees);

        if (selectedEmployeesList.length === 0) {
            alert('⚠️ الرجاء اختيار موظف واحد على الأقل');
            return;
        }

        // ✅ التأكد من أن الموظفين المحددين موجودين في الجدول الحالي
        let validSelected = [];
        $('.employee-checkbox').each(function() {
            let id = String($(this).val());
            if (selectedEmployees[id]) {
                validSelected.push(id);
            }
        });

        if (validSelected.length === 0) {
            alert('⚠️ لا يوجد موظفين مختارين في القائمة الحالية');
            return;
        }

        let employeesData = [];
        let totalLate = 0;
        let totalEarlyLeave = 0;
        let totalOvertime = 0;

        // ✅ جمع بيانات الموظفين المحددين من الجدول
        $('.employee-checkbox').each(function() {
            let id = String($(this).val());
            if (selectedEmployees[id]) {
                let row = $(this).closest('tr');
                let name = row.find('td:nth-child(3) strong').text().trim();
                let dept = row.find('td:nth-child(4)').text().trim() || '-';
                let late = parseInt(row.find('td:nth-child(6) .late-count').text()) || 0;
                let earlyLeave = parseInt(row.find('td:nth-child(7) .early-leave-count').text()) || 0;
                let overtime = parseInt(row.find('td:nth-child(8) .overtime-count').text()) || 0;

                totalLate += late;
                totalEarlyLeave += earlyLeave;
                totalOvertime += overtime;

                employeesData.push({ id, name, dept, late, earlyLeave, overtime });
            }
        });

        let monthValue = $('input[name="month"]').val();
        let monthName = monthValue ? new Date(monthValue + '-01').toLocaleDateString('ar-EG', { month: 'long', year: 'numeric' }) : '';

        let modalHtml = `
            <div class="row">
                <div class="col-12 mb-3">
                    <div class="alert alert-warning border-3 border-warning">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock fa-2x text-warning me-3"></i>
                            <div>
                                <h5 class="mb-0">⚠️ أنت على وشك إعادة احتساب شهر كامل</h5>
                                <small class="text-muted">
                                    سيتم إعادة حساب جميع المقاييس: التأخير، الانصراف المبكر، العمل الإضافي، الجزاءات
                                    <br>المكافآت <strong>ستبقى كما هي</strong> دون تغيير.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <div class="row g-2">
                        <div class="col-md-3 col-6">
                            <div class="card bg-primary text-white text-center p-2">
                                <h6 class="mb-0"><i class="fas fa-users"></i> الموظفين</h6>
                                <h3 class="mb-0">${validSelected.length}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-warning text-dark text-center p-2">
                                <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> تأخير</h6>
                                <h3 class="mb-0">${totalLate}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-info text-white text-center p-2">
                                <h6 class="mb-0"><i class="fas fa-running"></i> انصراف مبكر</h6>
                                <h3 class="mb-0">${totalEarlyLeave}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-success text-white text-center p-2">
                                <h6 class="mb-0"><i class="fas fa-star"></i> عمل إضافي</h6>
                                <h3 class="mb-0">${totalOvertime}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="fas fa-list me-2"></i>قائمة الموظفين المختارين (${validSelected.length})</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="toggleEmployeeList">
                                    <i class="fas fa-chevron-up"></i> عرض/إخفاء
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0" id="employeeListContainer">
                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-dark sticky-top">
                                        <tr>
                                            <th>#</th>
                                            <th>الموظف</th>
                                            <th>القسم</th>
                                            <th class="text-center text-warning">⚠️ تأخير</th>
                                            <th class="text-center text-info">🏃 انصراف مبكر</th>
                                            <th class="text-center text-success">💪 إضافي</th>
                                        </tr>
                                    </thead>
                                    <tbody>
        `;

        employeesData.forEach((emp, idx) => {
            modalHtml += `
                <tr>
                    <td>${idx + 1}</td>
                    <td><strong>${escapeHtml(emp.name)}</strong></td>
                    <td>${escapeHtml(emp.dept)}</td>
                    <td class="text-center ${emp.late > 0 ? 'text-warning fw-bold' : 'text-muted'}">${emp.late || '-'}</td>
                    <td class="text-center ${emp.earlyLeave > 0 ? 'text-info fw-bold' : 'text-muted'}">${emp.earlyLeave || '-'}</td>
                    <td class="text-center ${emp.overtime > 0 ? 'text-success fw-bold' : 'text-muted'}">${emp.overtime || '-'}</td>
                </tr>
            `;
        });

        modalHtml += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <div class="alert alert-danger border-3 border-danger">
                        <div class="d-flex">
                            <i class="fas fa-skull fa-2x text-danger me-3"></i>
                            <div>
                                <h6 class="mb-0 text-danger">⚠️ تحذير هام</h6>
                                <small>
                                    هذه العملية <strong>لا رجعة فيها</strong> - سيتم حذف الجزاءات الحالية وإعادة حسابها من الصفر.
                                    <br>المكافآت <strong>ستبقى كما هي</strong> دون تغيير.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-between text-muted small border-top pt-2">
                        <span><i class="fas fa-calendar-alt"></i> الشهر: <strong>${monthName}</strong></span>
                        <span><i class="fas fa-clock"></i> الوقت: ${new Date().toLocaleTimeString('ar-EG')}</span>
                    </div>
                </div>
            </div>
        `;

        $('#confirmModalBody').html(modalHtml);
        $('#confirmModalBody').data('selectedEmployees', validSelected);
        $('#confirmModalBody').data('monthValue', monthValue);
        $('#confirmModalBody').data('projectId', $('input[name="project_id"]').val());

        let modal = new bootstrap.Modal(document.getElementById('confirmModal'), {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();

        $('#toggleEmployeeList').off('click').on('click', function() {
            $('#employeeListContainer').slideToggle();
            $(this).find('i').toggleClass('fa-chevron-up fa-chevron-down');
        });
    });

    // ==================== تأكيد إعادة الحساب ====================
    $('#confirmRecalculateBtn').click(function() {
        let selectedEmployeesList = $('#confirmModalBody').data('selectedEmployees');
        let monthValue = $('#confirmModalBody').data('monthValue');
        let projectId = $('#confirmModalBody').data('projectId');

        bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();

        $('#progressArea').show();
        $('#startRecalculateBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري المعالجة...');
        $('#progressResults').empty();
        $('#progressBar').css('width', '0%');
        $('#progressPercentage').text('0%');
        $('#progressTitle').html('<i class="fas fa-sync-alt fa-spin"></i> جاري إعادة احتساب الشهر...');
        $('#progressBar').removeClass('bg-danger').addClass('bg-success progress-bar-striped progress-bar-animated');

        let formData = new FormData();
        formData.append('project_id', projectId);
        formData.append('month', monthValue);
        formData.append('_token', $('input[name="_token"]').val());

        selectedEmployeesList.forEach(id => {
            formData.append('employee_ids[]', id);
        });

        $.ajax({
            url: '{{ route("attendance.recalculate.full-month") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            timeout: 300000,
            success: function(response) {
                if (response.success) {
                    let resultsHtml = `
                        <div class="alert alert-success mb-3">
                            <i class="fas fa-check-circle fa-lg"></i> 
                            <strong>${escapeHtml(response.message)}</strong><br>
                            <small>⏱️ الوقت المستغرق: ${response.duration} ثانية | ✅ تم معالجة ${response.total_processed} موظف</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th>الموظف</th>
                                        <th>الحالة</th>
                                        <th>أيام محدثة</th>
                                        <th class="text-primary">⚠️ تأخير</th>
                                        <th class="text-warning">🏃 انصراف مبكر</th>
                                        <th class="text-success">💪 إضافي</th>
                                        <th class="text-danger">💰 جزاءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    response.results.forEach((result, idx) => {
                        let statusBadge = result.status === 'completed' 
                            ? '<span class="badge bg-success">✓ مكتمل</span>' 
                            : '<span class="badge bg-secondary">✗ متخطي</span>';

                        let lateDisplay = (result.late_days_count || 0) > 0 
                            ? `<span class="badge bg-primary">${result.late_days_count || 0}</span>` 
                            : '<span class="text-muted">-</span>';

                        let earlyLeaveDisplay = (result.early_leave_days_count || 0) > 0 
                            ? `<span class="badge bg-warning text-dark">${result.early_leave_days_count || 0}</span>` 
                            : '<span class="text-muted">-</span>';

                        let overtimeDisplay = (result.overtime_days_count || 0) > 0 
                            ? `<span class="badge bg-success">${result.overtime_days_count || 0}</span>` 
                            : '<span class="text-muted">-</span>';

                        let penaltiesDisplay = (result.new_penalties_total || 0) > 0 
                            ? `<span class="badge bg-danger">${result.new_penalties_total || 0}</span>` 
                            : '<span class="badge bg-secondary">0</span>';

                        resultsHtml += `
                            <tr>
                                <td class="text-center">${idx + 1}</td>
                                <td><strong>${escapeHtml(result.name)}</strong></td>
                                <td class="text-center">${statusBadge}</td>
                                <td class="text-center">${result.attendances_updated || 0}</td>
                                <td class="text-center">${lateDisplay}</td>
                                <td class="text-center">${earlyLeaveDisplay}</td>
                                <td class="text-center">${overtimeDisplay}</td>
                                <td class="text-center">${penaltiesDisplay}</td>
                            </tr>
                        `;
                    });

                    resultsHtml += `
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-info mt-3 small">
                            <i class="fas fa-info-circle"></i> 
                            <strong>ملاحظة:</strong> تم إعادة حساب جميع المقاييس (التأخير، الانصراف المبكر، العمل الإضافي، الجزاءات).
                            <br>المكافآت <strong>بقيت كما هي</strong> دون تغيير.
                        </div>
                        <div class="text-center mt-3">
                            <button id="refreshPageBtn" class="btn btn-primary">
                                <i class="fas fa-sync-alt"></i> تحديث الصفحة
                            </button>
                            <button id="downloadResultsBtn" class="btn btn-secondary">
                                <i class="fas fa-download"></i> تحميل النتائج
                            </button>
                        </div>
                    `;

                    $('#progressResults').html(resultsHtml);
                    $('#progressBar').css('width', '100%');
                    $('#progressPercentage').text('100%');
                    $('#progressTitle').html('<i class="fas fa-check-circle text-success"></i> ✅ اكتملت العملية بنجاح!');
                    $('#progressBar').removeClass('progress-bar-animated');

                    $('#refreshPageBtn').click(function() {
                        location.reload();
                    });

                    $('#downloadResultsBtn').click(function() {
                        let resultsText = $('#progressResults .table-responsive').text();
                        let blob = new Blob([resultsText], {type: 'text/plain'});
                        let link = document.createElement('a');
                        link.href = URL.createObjectURL(blob);
                        link.download = `recalculation_results_${monthValue}.txt`;
                        link.click();
                        URL.revokeObjectURL(link.href);
                    });

                    $('#startRecalculateBtn').prop('disabled', false).html('<i class="fas fa-sync-alt me-2"></i> إعادة احتساب الموظفين المحددين');
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.message || 'حدث خطأ غير متوقع';
                if (xhr.status === 0) {
                    errorMsg = 'تعذر الاتصال بالخادم. يرجى التحقق من الاتصال بالإنترنت.';
                } else if (xhr.status === 504) {
                    errorMsg = 'الطلب استغرق وقتاً طويلاً. يرجى تقليل عدد الموظفين المحددين والمحاولة مرة أخرى.';
                }

                $('#progressResults').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle fa-lg"></i> 
                        <strong>خطأ:</strong> ${escapeHtml(errorMsg)}<br>
                        <small>الرجاء المحاولة مرة أخرى أو الاتصال بالدعم الفني</small>
                        <hr>
                        <button onclick="location.reload()" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sync-alt"></i> إعادة تحميل الصفحة
                        </button>
                    </div>
                `);
                $('#progressBar').addClass('bg-danger').removeClass('bg-success');
                $('#progressTitle').html('<i class="fas fa-times-circle text-danger"></i> ❌ فشلت العملية');
                $('#startRecalculateBtn').prop('disabled', false).html('<i class="fas fa-sync-alt me-2"></i> إعادة المحاولة');
            }
        });
    });

    // ==================== تهيئة المتغيرات والأحداث عند التحميل ====================
    // ✅ تحميل التحديدات من localStorage إن وجدت
    loadSelectedFromStorage();

    // ✅ تطبيق التحديدات على الـ checkboxes
    $('.employee-checkbox').each(function() {
        let id = String($(this).val());
        if (selectedEmployees[id]) {
            $(this).prop('checked', true);
        }
    });

    bindCheckboxEvents();
    updateCheckAllStatus();
});
</script>
@endsection