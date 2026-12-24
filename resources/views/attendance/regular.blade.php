@extends('layouts.app')

@section('title', 'تسجيل حضور أو غياب جماعي')

@section('content')
<div class="container">
    <div class="col-lg-12 col-md-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark">
                <h4 class="mb-0">👥 تسجيل حضور أو غياب جماعي</h4>
            </div>
            <div class="card-body" id="container">

                @include('partials.alerts')

                <!-- تحذير الإجازة -->
                @if ($isHoliday)
                    <div class="alert alert-warning text-center">
                        ⚠ هذا اليوم هو {{ $holidayDetails['type'] }} ({{ $holidayDetails['name'] }}). يرجى التحقق قبل التسجيل.
                    </div>
                @endif

                <!-- رسالة توضيحية عن الاستبعاد -->
                <!-- رسالة توضيحية عن الاستبعاد -->
                @if ($selectedProject && ($excludedByLeave > 0 || $excludedByHireDate > 0 || $excludedByHasAttendance > 0 || $excludedByReturnDate > 0))
                    <div class="alert alert-info text-center small p-3 mb-3" style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7;">
                        <strong>📊 تقرير الاستبعاد:</strong>
                        <ul class="mb-0 text-start d-inline-block" style="list-style: none; padding-right: 20px;">
                            @if ($excludedByLeave > 0)
                                <li>🏖️ <strong>في إجازة:</strong> تم استبعاد {{ $excludedByLeave }} موظف</li>
                            @endif
                            @if ($excludedByHireDate > 0)
                                <li>📅 <strong>تاريخ التعيين:</strong> تم استبعاد {{ $excludedByHireDate }} موظف لأن التاريخ قبل تعيينهم</li>
                            @endif
                            @if ($excludedByHasAttendance > 0)
                                <li>✅ <strong>له سجل حضور:</strong> تم استبعاد {{ $excludedByHasAttendance }} موظف لأن عندهم حضور بالفعل</li>
                            @endif
                            @if ($excludedByReturnDate > 0)  <!-- ✅ أضف هذا -->
                                <li>🔄 <strong>تاريخ العودة للعمل:</strong> تم استبعاد {{ $excludedByReturnDate }} موظف لأن تاريخ العودة بعد التاريخ المختار</li>
                            @endif
                        </ul>
                    </div>
                @endif

                <div id="month-locked-warning" class="alert alert-danger text-center mt-3 d-none">
                    <strong>🔒 لا يمكن التسجيل!</strong><br>
                    الشهر الذي يقع فيه هذا التاريخ معتمد (مقفل) لهذا المشروع.<br>
                    لا يمكن إضافة أو تعديل سجلات حضور/غياب.
                </div>

                <!-- فلاتر: التاريخ، المشروع، القسم -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">التاريخ:</label>
                        <input 
                            type="date" 
                            id="attendanceDate" 
                            class="form-control" 
                            value="{{ $date }}" 
                            max="{{ now()->format('Y-m-d') }}" 
                            required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">المشروع:</label>
                        <select id="projectSelect" class="form-control" required>
                            <option value="" disabled selected>اختر مشروعًا</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProject == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">القسم:</label>
                        <select id="departmentSelect" class="form-control">
                            <option value="" selected>الكل</option>
                            @if (isset($departments) && $departments->isNotEmpty())
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $selectedDepartment == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <!-- أزرار التحويل الجماعي المبسطة -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white py-2">
                                <h6 class="mb-0"><i class="fas fa-bolt"></i> تحويل سريع لجميع الموظفين</h6>
                            </div>
                            <div class="card-body p-3">
                                <div class="d-flex flex-wrap gap-2 justify-content-center">
                                    <button type="button" id="applyAllPresent" class="btn btn-success">
                                        <i class="fas fa-check-circle"></i> الجميع حضور
                                    </button>
                                    <button type="button" id="applyAllAbsent" class="btn btn-danger">
                                        <i class="fas fa-times-circle"></i> الجميع غياب
                                    </button>
                                    <button type="button" id="applyAllLeave" class="btn btn-warning">
                                        <i class="fas fa-umbrella-beach"></i> الجميع إجازة
                                    </button>
                                    <button type="button" id="applyAllSickLeave" class="btn btn-info">
                                        <i class="fas fa-heartbeat"></i> الجميع مرضى
                                    </button>
                                    <button type="button" id="applyAllUnpaidLeave" class="btn btn-secondary">
                                        <i class="fas fa-file-invoice"></i> الجميع بدون مرتب
                                    </button>
                                    <button type="button" id="applyAllOnMission" class="btn btn-primary">
                                        <i class="fas fa-briefcase"></i> الجميع مهمة بالخارج
                                    </button>
                                    <button type="button" id="applyToCheckedOnly" class="btn btn-dark">
                                        <i class="fas fa-user-check"></i> للمحددين فقط
                                    </button>
                                </div>
                                <div class="mt-2 text-muted small text-center">
                                    <i class="fas fa-info-circle"></i> سيتم تطبيق الإجراء على جميع الموظفين الظاهرين في الصفحة
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- زر الطباعة وحفظ -->
                <div class="row mb-3">
                    <div class="col-md-12 d-flex justify-content-between">
                        <!-- زر الطباعة -->
                        <button type="button" id="printTable" class="btn btn-outline-secondary px-4">
                            🖨 طباعة الجدول
                        </button>
                        @can('حفظ الحضور الجماعي')
                        <!-- زر الحفظ -->
                        <button type="button" id="saveRegularAttendance" class="btn btn-success px-4 locked-sensitive">
                            💾 حفظ الحضور/الغياب
                        </button>
                        @endcan
                    </div>
                </div>

                <!-- جدول الموظفين العاديين -->
                @if ($selectedProject && isset($eligibleEmployees) && $eligibleEmployees->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center" id="regularTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center"><input type="checkbox" id="select-all" checked></th>
                                    <th class="text-center">#</th>
                                    <th class="text-center">اسم الموظف</th>
                                    <th class="text-center">رقم الموظف</th>
                                    <th class="text-center">القسم</th>
                                    <th class="text-center">الشيفت</th>
                                    <th class="text-center">وقت الحضور</th>
                                    <th class="text-center">وقت الانصراف</th>
                                    <th class="text-center" style="width: 130px;">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eligibleEmployees as $employee)
                                    <tr data-employee-id="{{ $employee->id }}">
                                        <td>
                                            <input type="checkbox" class="select-employee" value="{{ $employee->id }}" checked>
                                        </td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="employee-name-with-avatar">
                                                @if($employee->photo)
                                                    <img src="{{ asset('public/storage/' . $employee->photo) }}" 
                                                         class="employee-avatar clickable-avatar" 
                                                         alt="{{ $employee->name }}"
                                                         loading="lazy"
                                                         width="32"
                                                         height="32"
                                                         style="width: 32px; height: 32px; object-fit: cover;"
                                                         data-employee-id="{{ $employee->id }}"
                                                         data-employee-name="{{ $employee->name }}"
                                                         data-employee-number="{{ $employee->id ? 'EMP-' . $employee->id : '-' }}"
                                                         data-employee-department="{{ $employee->department ? $employee->department->name : '-' }}"
                                                         data-employee-shift="{{ $employee->shift ? $employee->shift->name : '-' }}"
                                                         data-employee-status="{{ $employee->is_active ? 'نشط' : 'غير نشط' }}"
                                                         data-employee-photo="{{ asset('public/storage/' . $employee->photo) }}"
                                                         onerror="this.onerror=null; this.src='{{ asset('img/default-avatar.png') }}'; this.style.width='32px'; this.style.height='32px';">
                                                @else
                                                    <img src="{{ asset('img/default-avatar.png') }}" 
                                                         class="employee-avatar clickable-avatar" 
                                                         alt="{{ $employee->name }}"
                                                         width="32"
                                                         height="32"
                                                         style="width: 32px; height: 32px; object-fit: cover;"
                                                         data-employee-id="{{ $employee->id }}"
                                                         data-employee-name="{{ $employee->name }}"
                                                         data-employee-number="{{ $employee->id ? 'EMP-' . $employee->id : '-' }}"
                                                         data-employee-department="{{ $employee->department ? $employee->department->name : '-' }}"
                                                         data-employee-shift="{{ $employee->shift ? $employee->shift->name : '-' }}"
                                                         data-employee-status="{{ $employee->is_active ? 'نشط' : 'غير نشط' }}"
                                                         data-employee-photo="{{ asset('img/default-avatar.png') }}">
                                                @endif
                                                <span>{{ $employee->name }}</span>
                                            </div>
                                            @if(!$employee->is_active)
                                                <br>
                                                <span class="text-danger fw-normal small">(غير نشط)</span>
                                            @endif
                                        </td>
                                        <td>{{ $employee->id ? 'EMP-' . $employee->id : '-' }}</td>
                                        <td>{{ $employee->department ? $employee->department->name : '-' }}</td>
                                        <td>{{ $employee->shift ? $employee->shift->name : '-' }}</td>
                                        <td>{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '-' }}</td>
                                        <td>{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') : '-' }}</td>
                                        <td>
                                            <select class="form-select form-select-sm status-select wider-select" data-employee-id="{{ $employee->id }}">
                                                <option value="present">حضور</option>
                                                <option value="absent">غياب</option>
                                                <option value="leave">إجازة بمرتب</option>
                                                <option value="sick_leave">إجازة مرضية</option>
                                                <option value="unpaid_leave">إجازة بدون مرتب</option>
                                                <option value="on_mission">مهمة بالخارج</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif ($selectedProject)
                    <div class="alert alert-info text-center">
                        لا يوجد موظفين عاديين مؤهلين لهذا المشروع/القسم في هذا التاريخ.
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        يرجى اختيار مشروع لعرض الموظفين.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal لعرض صورة الموظف -->
    <div class="modal fade" id="employeePhotoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalEmployeeName"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <span class="badge bg-secondary fs-6" id="modalEmployeeNumber"></span>
                        <span class="badge bg-info ms-2 fs-6" id="modalEmployeeDepartment"></span>
                    </div>
                    
                    <div class="employee-photo-container">
                        <img src="" id="modalEmployeePhoto" class="img-fluid rounded shadow" 
                             style="max-height: 500px; object-fit: contain;">
                    </div>
                    
                    <div class="mt-4" id="employeeDetails">
                        <div class="row text-center">
                            <div class="col-md-6 mb-2">
                                <span class="text-muted">الشيفت:</span>
                                <span class="fw-bold" id="modalEmployeeShift"></span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <span class="text-muted">الحالة:</span>
                                <span class="fw-bold" id="modalEmployeeStatus"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Google Fonts & DataTables Arabic -->
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<style>
    /* تنسيق الصورة القابلة للضغط */
    .clickable-avatar {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .clickable-avatar:hover {
        transform: scale(1.2);
        border-color: #007bff !important;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
    }

    /* تنسيق المودال */
    .employee-photo-container {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }

    .modal-header {
        border-radius: 10px 10px 0 0;
    }

    .modal-content {
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    
    #modalEmployeePhoto {
        max-width: 60%;
        border: 5px solid white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* تنسيق صورة الموظف */
    .employee-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #dee2e6;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-left: 8px;
    }

    .employee-name-with-avatar {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .employee-name-with-avatar span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    body {
        font-family: 'Noto Sans Arabic', sans-serif;
        background-color: #f8fafc;
        direction: rtl;
    }
    
    .card {
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .form-label {
        color: #1f2a44;
        font-weight: 600;
    }
    
    .form-control, .form-select {
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        padding: 0.5rem;
    }
    
    .btn {
        border-radius: 6px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .table th, .table td {
        vertical-align: middle;
    }
    
    .wider-select {
        width: 100%;
        min-width: 110px;
        font-size: 0.875rem;
        padding: 0.375rem 0.5rem;
    }
    
    .table-danger {
        background-color: #f8d7da !important;
    }

    /* ألوان إضافية للأنواع الجديدة */
    .table-warning {
        background-color: #fff3cd !important;
    }

    .table-info {
        background-color: #d1ecf1 !important;
    }

    .table-secondary {
        background-color: #e2e3e5 !important;
    }

    .table-primary {
        background-color: #cfe2ff !important;
    }

    /* تنسيق أزرار التحويل الجماعي */
    .quick-actions-card .card-header {
        border-radius: 8px 8px 0 0 !important;
    }

    /* تنسيق خاص لزر "للمحددين فقط" */
    #applyToCheckedOnly {
        position: relative;
    }
    
    #applyToCheckedOnly.active {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
    }
    
    #applyToCheckedOnly.active:after {
        content: "✓";
        position: absolute;
        top: -5px;
        right: -5px;
        background: #fff;
        color: #28a745;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #28a745;
    }

    /* تنسيق الطباعة */
    @media print {
        body * {
            visibility: hidden;
        }
        #print-section, #print-section * {
            visibility: visible;
        }
        #print-section {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            font-size: 12px;
        }
        .table th, .table td {
            padding: 0.4rem;
            font-size: 12px;
        }
        .table {
            margin-bottom: 0;
        }
        .alert, .card-header, .mb-3, .btn, .dataTables_filter, .dataTables_paginate {
            display: none !important;
        }
        .table-responsive {
            overflow: visible !important;
        }
        /* إخفاء آخر 3 أعمدة عند الطباعة */
        #print-table th:nth-last-child(-n+3),
        #print-table td:nth-last-child(-n+3) {
            display: none;
        }
        #print-table th:nth-last-child(-n+3):before {
            content: none !important;
        }
    }
</style>

<script>
$(document).ready(function () {
    // تهيئة DataTable مع ترجمة عربية يدوية
    let table = null;
    if ($('#regularTable').length) {
        table = $('#regularTable').DataTable({
            "pageLength": 400,
            "lengthMenu": [10, 25, 50, 100, 400],
            "ordering": true,
            "info": true,
            "language": {
                "sProcessing": "جاري التحميل...",
                "sLengthMenu": "أظهر _MENU_ مدخل",
                "sZeroRecords": "لم يعثر على أية سجلات",
                "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                "sInfoPostFix": "",
                "sSearch": "ابحث:",
                "sUrl": "",
                "oPaginate": {
                    "sFirst": "الأول",
                    "sPrevious": "السابق",
                    "sNext": "التالي",
                    "sLast": "الأخير"
                }
            }
        });
    }

    // تحديث الصفحة عند تغيير المشروع أو القسم
    function updatePage() {
        let date = $('#attendanceDate').val();
        let today = new Date().toISOString().slice(0, 10);
        if (date && date > today) {
            $('#attendanceDate').val(today);
            Swal.fire('غير مسموح', 'لا يُسمح باختيار تاريخ مستقبلي', 'warning');
            date = today;
        }
        let project = $('#projectSelect').val();
        let department = $('#departmentSelect').val();

        let url = '{{ route("attendance.regular") }}?date=' + date;
        if (project && project !== 'all') {
            url += '&project=' + project;
        }
        if (department) {
            url += '&department=' + department;
        }
        window.location.href = url;
    }

    $('#attendanceDate').on('change', updatePage);
    $('#projectSelect').on('change', updatePage);
    $('#departmentSelect').on('change', updatePage);

    // تحديد/إلغاء تحديد الكل
    $('#select-all').on('click', function () {
        let isChecked = $(this).prop('checked');
        $('.select-employee').prop('checked', isChecked);
    });

    // تحديث ألوان الصفوف عند تغيير الحالة
    $(document).on('change', '.status-select', function () {
        let row = $(this).closest('tr');
        let value = $(this).val();
        
        // إزالة جميع الفئات أولاً
        row.removeClass('table-danger table-warning table-info table-secondary table-primary');
        
        // إضافة الفئة المناسبة
        if (value === 'absent') {
            row.addClass('table-danger');
        } else if (value === 'leave') {
            row.addClass('table-warning');
        } else if (value === 'sick_leave') {
            row.addClass('table-info');
        } else if (value === 'unpaid_leave') {
            row.addClass('table-secondary');
        } else if (value === 'on_mission') {
            row.addClass('table-primary');
        }
    });

    // تطبيق الألوان عند التحميل للقيم الافتراضية
    $('.status-select').each(function () {
        let row = $(this).closest('tr');
        let value = $(this).val();
        
        // تطبيق اللون المناسب حسب القيمة
        if (value === 'absent') {
            row.addClass('table-danger');
        } else if (value === 'leave') {
            row.addClass('table-warning');
        } else if (value === 'sick_leave') {
            row.addClass('table-info');
        } else if (value === 'unpaid_leave') {
            row.addClass('table-secondary');
        } else if (value === 'on_mission') {
            row.addClass('table-primary');
        }
    });

    // === وظائف التحويل الجماعي ===
    
    let applyToCheckedOnly = false; // متغير لتحديد إذا كان التطبيق للمحددين فقط

    // تبديل حالة زر "للمحددين فقط"
    $('#applyToCheckedOnly').on('click', function () {
        applyToCheckedOnly = !applyToCheckedOnly;
        
        if (applyToCheckedOnly) {
            $(this).addClass('active');
            Swal.fire({
                icon: 'info',
                title: 'وضع المحددين فقط مفعل',
                text: 'الآن سيتم تطبيق الأزرار على الموظفين المحددين بالمربع فقط',
                timer: 2000,
                showConfirmButton: false,
                position: 'top'
            });
        } else {
            $(this).removeClass('active');
            Swal.fire({
                icon: 'info',
                title: 'وضع المحددين فقط معطل',
                text: 'الآن سيتم تطبيق الأزرار على جميع الموظفين الظاهرين',
                timer: 2000,
                showConfirmButton: false,
                position: 'top'
            });
        }
    });

    // دالة عامة لتطبيق حالة على جميع الموظفين
    function applyStatusToAll(status) {
        if (!table) return;
        
        let count = 0;
        
        // تطبيق على جميع الصفوف الظاهرة في DataTable
        table.rows({ search: 'applied' }).every(function () {
            let rowNode = $(this.node());
            
            // إذا كان وضع "للمحددين فقط" مفعل، نتحقق من المربع أولاً
            if (applyToCheckedOnly) {
                let isChecked = rowNode.find('.select-employee').prop('checked');
                if (!isChecked) return; // نمرر للصف التالي
            }
            
            // تحديث الـ select
            let selectElement = rowNode.find('.status-select');
            selectElement.val(status);
            
            // تحديث لون الصف
            let row = rowNode.closest('tr');
            row.removeClass('table-danger table-warning table-info table-secondary table-primary');
            
            if (status === 'absent') {
                row.addClass('table-danger');
            } else if (status === 'leave') {
                row.addClass('table-warning');
            } else if (status === 'sick_leave') {
                row.addClass('table-info');
            } else if (status === 'unpaid_leave') {
                row.addClass('table-secondary');
            } else if (status === 'on_mission') {
                row.addClass('table-primary');
            }
            
            count++;
        });
        
        return count;
    }

    // تطبيق "الجميع حضور"
    $('#applyAllPresent').on('click', function () {
        let count = applyStatusToAll('present');
        let scopeText = applyToCheckedOnly ? 'المحددين فقط' : 'الظاهرين في الصفحة';
        Swal.fire({
            icon: 'success',
            title: 'تم التطبيق',
            text: `تم تحويل ${count} موظف إلى حالة "حضور" (${scopeText})`,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    });

    // تطبيق "الجميع غياب"
    $('#applyAllAbsent').on('click', function () {
        let count = applyStatusToAll('absent');
        let scopeText = applyToCheckedOnly ? 'المحددين فقط' : 'الظاهرين في الصفحة';
        Swal.fire({
            icon: 'success',
            title: 'تم التطبيق',
            text: `تم تحويل ${count} موظف إلى حالة "غياب" (${scopeText})`,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    });

    // تطبيق "الجميع إجازة"
    $('#applyAllLeave').on('click', function () {
        let count = applyStatusToAll('leave');
        let scopeText = applyToCheckedOnly ? 'المحددين فقط' : 'الظاهرين في الصفحة';
        Swal.fire({
            icon: 'success',
            title: 'تم التطبيق',
            text: `تم تحويل ${count} موظف إلى حالة "إجازة بمرتب" (${scopeText})`,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    });

    // تطبيق "الجميع مرضى"
    $('#applyAllSickLeave').on('click', function () {
        let count = applyStatusToAll('sick_leave');
        let scopeText = applyToCheckedOnly ? 'المحددين فقط' : 'الظاهرين في الصفحة';
        Swal.fire({
            icon: 'success',
            title: 'تم التطبيق',
            text: `تم تحويل ${count} موظف إلى حالة "إجازة مرضية" (${scopeText})`,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    });

    // تطبيق "الجميع بدون مرتب"
    $('#applyAllUnpaidLeave').on('click', function () {
        let count = applyStatusToAll('unpaid_leave');
        let scopeText = applyToCheckedOnly ? 'المحددين فقط' : 'الظاهرين في الصفحة';
        Swal.fire({
            icon: 'success',
            title: 'تم التطبيق',
            text: `تم تحويل ${count} موظف إلى حالة "إجازة بدون مرتب" (${scopeText})`,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    });

    // تطبيق "الجميع مهمة بالخارج"
    $('#applyAllOnMission').on('click', function () {
        let count = applyStatusToAll('on_mission');
        let scopeText = applyToCheckedOnly ? 'المحددين فقط' : 'الظاهرين في الصفحة';
        Swal.fire({
            icon: 'success',
            title: 'تم التطبيق',
            text: `تم تحويل ${count} موظف إلى حالة "مهمة بالخارج" (${scopeText})`,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    });

    // زر الحفظ (مع مودال التأكيد)
    $('#saveRegularAttendance').on('click', function () {
        let date = $('#attendanceDate').val();
        let today = new Date().toISOString().slice(0, 10);
        if (!date) {
            Swal.fire('خطأ', 'يرجى تحديد تاريخ أولاً.', 'error');
            return;
        }
        if (date > today) {
            Swal.fire('غير مسموح', 'لا يُسمح بتسجيل حضور جماعي في تاريخ مستقبلي', 'warning');
            $('#attendanceDate').val(today);
            return;
        }

        let employeesData = [];
        
        table.rows({ search: 'applied', order: 'current' }).every(function () {
            let rowData = this.data();
            let rowNode = $(this.node());
            
            let employeeId = rowNode.find('.select-employee').val();
            let isChecked = rowNode.find('.select-employee').prop('checked');
            
            if (isChecked && employeeId) {
                let status = rowNode.find('.status-select').val();
                
                employeesData.push({
                    id: employeeId,
                    status: status
                });
            }
        });

        if (employeesData.length === 0) {
            Swal.fire('تحذير', 'يرجى اختيار موظف واحد على الأقل.', 'warning');
            return;
        }

        // حساب الإحصائيات لكل نوع
        let stats = {
            present: 0,
            absent: 0,
            leave: 0,
            sick_leave: 0,
            unpaid_leave: 0,
            on_mission: 0
        };

        employeesData.forEach(e => {
            if (stats.hasOwnProperty(e.status)) {
                stats[e.status]++;
            }
        });

        // بناء HTML للمودال التأكيدي
        let confirmHtml = `
            <div dir="rtl" style="text-align: right;">
                <p><strong>هل أنت متأكد من تسجيل الحالات التالية لهذا التاريخ (${date})؟</strong></p>
                <div style="margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 8px;">
        `;
        
        if (stats.present > 0) {
            confirmHtml += `<p style="margin: 5px 0;"><span style="color: #198754; font-weight: bold;">✅ حضور:</span> ${stats.present} موظف</p>`;
        }
        if (stats.absent > 0) {
            confirmHtml += `<p style="margin: 5px 0;"><span style="color: #dc3545; font-weight: bold;">❌ غياب:</span> ${stats.absent} موظف</p>`;
        }
        if (stats.leave > 0) {
            confirmHtml += `<p style="margin: 5px 0;"><span style="color: #0d6efd; font-weight: bold;">🏖️ إجازة بمرتب:</span> ${stats.leave} موظف</p>`;
        }
        if (stats.sick_leave > 0) {
            confirmHtml += `<p style="margin: 5px 0;"><span style="color: #fd7e14; font-weight: bold;">🏥 إجازة مرضية:</span> ${stats.sick_leave} موظف</p>`;
        }
        if (stats.unpaid_leave > 0) {
            confirmHtml += `<p style="margin: 5px 0;"><span style="color: #6f42c1; font-weight: bold;">📝 إجازة بدون مرتب:</span> ${stats.unpaid_leave} موظف</p>`;
        }
        if (stats.on_mission > 0) {
            confirmHtml += `<p style="margin: 5px 0;"><span style="color: #0d6efd; font-weight: bold;">💼 مهمة بالخارج:</span> ${stats.on_mission} موظف</p>`;
        }
        
        confirmHtml += `
                </div>
                <p style="color: #666; font-size: 14px; margin-top: 10px;">
                    سيتم تطبيق هذا الإجراء على <strong>${employeesData.length}</strong> موظف
                </p>
            </div>
        `;

        Swal.fire({
            title: 'تأكيد التسجيل الجماعي',
            html: confirmHtml,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'نعم، احفظ',
            cancelButtonText: 'إلغاء',
            confirmButtonColor: '#198754',
            width: '600px'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'جاري الحفظ...',
                    text: 'يرجى الانتظار',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '{{ route("attendance.regular.store") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        date: date,
                        employees_data: employeesData
                    },
                    success: function (response) {
                        let html = '<p>' + response.message + '</p>';
                        
                        if (response.errors && response.errors.length > 0) {
                            html += '<div style="text-align: right; dir: rtl; margin-top: 15px;">';
                            html += '<strong style="color: #dc3545;">الأخطاء:</strong>';
                            html += '<ul style="text-align: right; dir: rtl; color: #8a218a; padding-right: 20px; margin-top: 5px;">';
                            response.errors.forEach(e => {
                                html += '<li>' + e + '</li>';
                            });
                            html += '</ul>';
                            html += '</div>';
                        }

                        html += '<div style="margin-top: 15px; padding: 10px; background: #e8f5e9; border-radius: 8px;">';
                        html += '<strong>الإحصائيات النهائية:</strong><br>';
                        
                        let finalStats = [];
                        if (response.count_present > 0) finalStats.push(`✅ ${response.count_present} حضور`);
                        if (response.count_absent > 0) finalStats.push(`❌ ${response.count_absent} غياب`);
                        if (response.count_leave > 0) finalStats.push(`🏖️ ${response.count_leave} إجازة بمرتب`);
                        if (response.count_sick_leave > 0) finalStats.push(`🏥 ${response.count_sick_leave} إجازة مرضية`);
                        if (response.count_unpaid_leave > 0) finalStats.push(`📝 ${response.count_unpaid_leave} إجازة بدون مرتب`);
                        if (response.count_on_mission > 0) finalStats.push(`💼 ${response.count_on_mission} مهمة بالخارج`);
                        
                        html += finalStats.join(' | ');
                        html += '</div>';

                        Swal.fire({
                            title: 'نجاح',
                            html: html,
                            icon: 'success',
                            confirmButtonText: 'تم',
                            width: '700px'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
                        let msg = 'حدث خطأ غير متوقع.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            msg = Object.values(xhr.responseJSON.errors).join('<br>');
                        }
                        Swal.fire('خطأ', msg, 'error');
                    }
                });
            }
        });
    });

    // زر الطباعة - كود كامل
    $('#printTable').on('click', function () {
        if (!$('#regularTable').length || $('#regularTable tbody tr').length === 0) {
            Swal.fire('تحذير', 'لا يوجد بيانات لطباعتها.', 'info');
            return;
        }

        let projectName = $('#projectSelect option:selected').text();
        let attendanceDate = $('#attendanceDate').val();
        let printDate = new Date().toLocaleDateString('ar-SA');

        // نحدد الرؤوس الجديدة مع 5 أعمدة فقط
        let headers = `
            <tr>
                <th class="text-center">#</th>
                <th class="text-center">اسم الموظف</th>
                <th class="text-center">رقم الموظف</th>
                <th class="text-center">القسم</th>
                <th class="text-center" style="width: 35%;">ملاحظات</th>
            </tr>
        `;

        // جمع الصفوف مع 5 أعمدة فقط
        let rows = [];
        let rowCounter = 1;
        
        // استخدام DataTable API لجمع البيانات من جميع الصفحات
        table.rows({ search: 'applied', order: 'current' }).every(function () {
            let rowData = this.data();
            let rowNode = $(this.node());
            
            // استخراج البيانات من الصف
            let employeeName = rowNode.find('td:eq(2)').text().trim();
            let employeeNumber = rowNode.find('td:eq(3)').text().trim();
            let department = rowNode.find('td:eq(4)').text().trim();
            
            // إنشاء صف جديد مع 5 أعمدة
            let newRow = `
                <tr>
                    <td>${rowCounter}</td>
                    <td>${employeeName}</td>
                    <td>${employeeNumber}</td>
                    <td>${department}</td>
                    <td style="height: 40px;"></td> <!-- عمود ملاحظات فارغ للكتابة -->
                </tr>
            `;
            
            rows.push(newRow);
            rowCounter++;
        });

        let printWindow = window.open('', '_blank');
        let logoUrl = "{{ asset('/img/logoo.jpg') }}";
        let companyName = "{{ config('app.company_name') }}";

        let tableContent = `
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>جدول الحضور</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    /* الأساسيات */
                    * {
                        box-sizing: border-box;
                    }
                    body {
                        font-family: 'Noto Sans Arabic', sans-serif;
                        direction: rtl;
                        margin: 0;
                        padding: 20px 40px;
                        background-color: white;
                    }
                    
                    /* الحاوية الرئيسية */
                    .print-container {
                        max-width: 100%;
                        margin: 0 auto;
                    }
                    
                    /* الهيدر */
                    .header {
                        text-align: center;
                        margin-bottom: 30px;
                        border-bottom: 2px solid #000;
                        padding-bottom: 15px;
                        padding: 0 10px;
                    }
                    .logo {
                        width: 70px;
                        height: auto;
                        margin: 0 auto 10px;
                    }
                    .company-name {
                        font-size: 20px;
                        font-weight: bold;
                        color: #000;
                        margin: 5px 0;
                    }
                    .report-title {
                        font-size: 16px;
                        margin: 8px 0;
                        color: #333;
                    }
                    
                    /* الجدول */
                    .table-container {
                        margin: 20px 0;
                        padding: 0 5px;
                    }
                    .table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 0;
                    }
                    
                    /* تحديد عرض الأعمدة */
                    .table th:nth-child(1),
                    .table td:nth-child(1) { 
                        width: 8%; 
                        min-width: 50px;
                        text-align: center;
                    }
                    
                    .table th:nth-child(2),
                    .table td:nth-child(2) { 
                        width: 25%; 
                        min-width: 150px;
                        text-align: right;
                        padding-right: 15px;
                    }
                    
                    .table th:nth-child(3),
                    .table td:nth-child(3) { 
                        width: 12%; 
                        min-width: 100px;
                        text-align: center;
                    }
                    
                    .table th:nth-child(4),
                    .table td:nth-child(4) { 
                        width: 20%; 
                        min-width: 120px;
                        text-align: right;
                        padding-right: 15px;
                    }
                    
                    .table th:nth-child(5),
                    .table td:nth-child(5) { 
                        width: 35%; 
                        min-width: 200px;
                        text-align: right;
                        padding-right: 10px;
                    }
                    
                    /* تنسيق الرؤوس */
                    .table th {
                        background-color: #2c3e50 !important;
                        color: white !important;
                        text-align: center;
                        vertical-align: middle;
                        padding: 12px 8px;
                        font-size: 14px;
                        border: 1px solid #34495e;
                        font-weight: bold;
                    }
                    
                    /* تنسيق الخلايا */
                    .table td {
                        text-align: center;
                        vertical-align: middle;
                        padding: 10px 8px;
                        font-size: 13px;
                        border: 1px solid #ddd;
                        height: 45px;
                    }
                    
                    /* تنسيق الصفوف */
                    .table tbody tr {
                        border-bottom: 1px solid #ddd;
                    }
                    .table tbody tr:nth-child(even) {
                        background-color: #f8f9fa;
                    }
                    
                    /* عمود الملاحظات */
                    .table td:nth-child(5) {
                        border: 1px dashed #999 !important;
                        background-color: #fff !important;
                    }
                    
                    /* الفوتر */
                    .footer {
                        text-align: center;
                        margin-top: 40px;
                        padding-top: 15px;
                        font-size: 11px;
                        color: #666;
                        border-top: 1px solid #ddd;
                        padding: 0 10px;
                    }
                    
                    /* إعدادات الطباعة */
                    @page {
                        margin: 1.5cm 2cm;
                        size: A4 landscape;
                    }
                    
                    @media print {
                        @page { 
                            size: A4 landscape; 
                            margin: 1.5cm 2cm;
                        }
                        
                        body { 
                            -webkit-print-color-adjust: exact; 
                            padding: 0;
                            margin: 0;
                        }
                        
                        .print-container {
                            padding: 0;
                            margin: 0;
                        }
                        
                        .header {
                            margin-top: 0;
                            padding-top: 10px;
                        }
                        
                        .table th {
                            background-color: #2c3e50 !important;
                            -webkit-print-color-adjust: exact;
                            color-adjust: exact;
                        }
                        
                        /* إخفاء عناصر الطباعة غير المرغوب فيها */
                        .no-print {
                            display: none !important;
                        }
                    }
                    
                    /* لشاشات الكمبيوتر قبل الطباعة */
                    @media screen {
                        body {
                            background-color: #f5f5f5;
                        }
                        .print-container {
                            background-color: white;
                            box-shadow: 0 0 15px rgba(0,0,0,0.1);
                            padding: 20px;
                            border-radius: 8px;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="print-container">
                    <div class="header">
                        <img src="${logoUrl}" alt="اللوجو" class="logo">
                        <div class="company-name">${companyName}</div>
                        <div class="report-title">جدول الحضور والغياب - مشروع: ${projectName}</div>
                        <div class="report-title">التاريخ: ${attendanceDate}</div>
                    </div>

                    <div class="table-container">
                        <table class="table table-bordered">
                            <thead>
                                ${headers}
                            </thead>
                            <tbody>
                                ${rows.join('')}
                            </tbody>
                        </table>
                    </div>

                    <div class="footer">
                        <div>تم الطباعة بتاريخ: ${printDate}</div>
                        <div>بواسطة نظام الحضور - للاستخدام الداخلي</div>
                    </div>
                </div>

                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { window.close(); }, 500);
                    };
                <\/script>
            </body>
            </html>
        `;

        printWindow.document.write(tableContent);
        printWindow.document.close();
    });

    // === نظام منع التسجيل الجماعي في شهر مقفل ===
    function checkLockStatusAndUpdateUI() {
        const projectId = $('#projectSelect').val();
        const dateValue = $('#attendanceDate').val();

        // إخفاء التحذير وإظهار الزر أولاً
        $('#month-locked-warning').addClass('d-none');
        $('.locked-sensitive').prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');

        if (!projectId || !dateValue) {
            return;
        }

        const selectedMonth = dateValue.substring(0, 7);

        $.get('{{ route("attendances.check-month-locked") }}', {
            project_id: projectId,
            month: selectedMonth
        }, function(response) {
            if (response.locked) {
                $('.locked-sensitive')
                    .prop('disabled', true)
                    .removeClass('btn-success')
                    .addClass('btn-secondary');

                $('#month-locked-warning').removeClass('d-none');
            }
        }).fail(function() {
            $('.locked-sensitive').prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
        });
    }

    $('#projectSelect, #attendanceDate').on('change', function() {
        checkLockStatusAndUpdateUI();
    });
    checkLockStatusAndUpdateUI();

    // فتح المودال عند الضغط على صورة الموظف
    $(document).on('click', '.clickable-avatar', function(e) {
        e.stopPropagation();
        
        const employeeName = $(this).data('employee-name');
        const employeeNumber = $(this).data('employee-number');
        const employeeDepartment = $(this).data('employee-department');
        const employeeShift = $(this).data('employee-shift');
        const employeeStatus = $(this).data('employee-status');
        const employeePhoto = $(this).data('employee-photo');
        
        const img = new Image();
        img.src = employeePhoto;
        
        img.onload = function() {
            $('#modalEmployeeName').text(employeeName);
            $('#modalEmployeeNumber').text(employeeNumber);
            $('#modalEmployeeDepartment').text(employeeDepartment);
            $('#modalEmployeeShift').text(employeeShift);
            $('#modalEmployeeStatus').text(employeeStatus);
            $('#modalEmployeePhoto')
                .attr('src', employeePhoto)
                .css('opacity', 1);
            
            $('#employeePhotoModal').modal('show');
        };
        
        img.onerror = function() {
            $('#modalEmployeeName').text(employeeName);
            $('#modalEmployeeNumber').text(employeeNumber);
            $('#modalEmployeeDepartment').text(employeeDepartment);
            $('#modalEmployeeShift').text(employeeShift);
            $('#modalEmployeeStatus').text(employeeStatus);
            $('#modalEmployeePhoto')
                .attr('src', '{{ asset("img/default-avatar.png") }}')
                .css('opacity', 1);
            
            $('#employeePhotoModal').modal('show');
        };
    });
});
</script>
@endsection