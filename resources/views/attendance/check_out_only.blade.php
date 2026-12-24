@extends('layouts.app')

@section('title', 'تسجيل حضور أو غياب جماعي للانصراف بدون حضور')

@section('content')
@php
    // تعريف المتغيرات بقيم افتراضية لتجنب الأخطاء
    if (!isset($excludedByLeave)) $excludedByLeave = 0;
    if (!isset($excludedByHireDate)) $excludedByHireDate = 0;
    if (!isset($excludedByCompleteAttendance)) $excludedByCompleteAttendance = 0;
    if (!isset($excludedByOnMission)) $excludedByOnMission = 0;
@endphp
<div class="container">
    <div class="col-lg-12 col-md-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark">
                <h4 class="mb-0">👥 تسجيل حضور أو غياب جماعي للانصراف بدون حضور</h4>
            </div>
            <div id="month-locked-warning" class="alert alert-danger text-center mt-3 d-none">
                <strong>🔒 لا يمكن التسجيل!</strong><br>
                الشهر الذي يقع فيه هذا التاريخ معتمد (مقفل) لهذا المشروع.<br>
                لا يمكن إضافة أو تعديل سجلات انصراف أو غياب.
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
                @if ($selectedProject && ($excludedByLeave > 0 || $excludedByHireDate > 0 || $excludedByCompleteAttendance > 0 || $excludedByOnMission > 0))
                    <div class="alert alert-info text-center small p-3 mb-3" style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7;">
                        <strong>📊 تقرير الاستبعاد:</strong>
                        <ul class="mb-0 text-start d-inline-block" style="list-style: none; padding-right: 20px;">
                            @if ($excludedByLeave > 0)
                                <li>🏖️ <strong>في إجازة:</strong> تم استبعاد {{ $excludedByLeave }} موظف</li>
                            @endif
                            @if ($excludedByHireDate > 0)
                                <li>📅 <strong>تاريخ التعيين:</strong> تم استبعاد {{ $excludedByHireDate }} موظف لأن التاريخ قبل تعيينهم</li>
                            @endif
                            @if ($excludedByCompleteAttendance > 0)
                                <li>✅ <strong>له سجل مكتمل:</strong> تم استبعاد {{ $excludedByCompleteAttendance }} موظف لأن عندهم سجل مكتمل</li>
                            @endif
                            @if ($excludedByOnMission > 0)
                                <li>💼 <strong>مهمة بالخارج:</strong> تم استبعاد {{ $excludedByOnMission }} موظف لأنهم في مهمة بالخارج</li>
                            @endif
                        </ul>
                    </div>
                @endif

                <!-- فلاتر: التاريخ، المشروع، القسم -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">التاريخ:</label>
                        <input 
                            type="date" 
                            id="attendanceDate" 
                            class="form-control" 
                            value="{{ $date }}" 
                            max="{{ now()->subDay()->format('Y-m-d') }}" 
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

                <!-- أزرار التحويل الجماعي -->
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
                                    <button type="button" id="applyAllLateCheckIn" class="btn btn-warning">
                                        <i class="fas fa-clock"></i> الجميع حضور متأخر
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

                <!-- جدول الموظفين -->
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
                                    <th class="text-center">وقت الحضور (مقترح)</th>
                                    <th class="text-center">وقت الانصراف (فعلي)</th>
                                    <th style="width: 130px;">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eligibleEmployees as $employee)
                                    <tr data-employee-id="{{ $employee->id }}" data-start-time="{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '-' }}">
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
                                        <td class="check-in-time-display">{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '-' }}</td>
                                        <td>{{ $employee->today_attendance ? \Carbon\Carbon::parse($employee->today_attendance->check_out)->format('H:i') : '-' }}</td>
                                        <td>
                                            <select class="form-select form-select-sm status-select wider-select" data-employee-id="{{ $employee->id }}">
                                                <option value="present" {{ $employee->today_attendance && $employee->today_attendance->status === 'present' ? 'selected' : '' }}>حضور</option>
                                                <option value="absent" {{ $employee->today_attendance && $employee->today_attendance->status === 'absent' ? 'selected' : '' }}>غياب</option>
                                                <option value="late_check_in" {{ $employee->today_attendance && $employee->today_attendance->status === 'late' ? 'selected' : '' }}>حضور متأخر</option>
                                            </select>
                                            <input type="hidden" class="check-in-time" name="check_in_time">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif ($selectedProject)
                    <div class="alert alert-info text-center">
                        لا يوجد موظفين بانصراف بدون حضور لهذا المشروع/القسم في هذا التاريخ.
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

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
    
    .table-warning {
        background-color: #fff3e0 !important;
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
        #print-table th:nth-last-child(-n+3),
        #print-table td:nth-last-child(-n+3) {
            display: none;
        }
    }
</style>

<script>
$(document).ready(function () {
    // تهيئة DataTable
    let table = null;
    if ($('#regularTable').length) {
        table = $('#regularTable').DataTable({
            "pageLength": 50,
            "lengthMenu": [10, 25, 50, 100],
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

    // تحديد/إلغاء تحديد الكل
    $('#select-all').on('click', function () {
        let isChecked = $(this).prop('checked');
        $('.select-employee').prop('checked', isChecked);
    });

    // === وظائف التحويل الجماعي ===
    
    let applyToCheckedOnly = false;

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
        
        table.rows({ search: 'applied' }).every(function () {
            let rowNode = $(this.node());
            
            if (applyToCheckedOnly) {
                let isChecked = rowNode.find('.select-employee').prop('checked');
                if (!isChecked) return;
            }
            
            let selectElement = rowNode.find('.status-select');
            selectElement.val(status);
            
            // تحديث وقت الحضور
            let row = rowNode.closest('tr');
            let startTime = row.data('start-time');
            let checkInInput = row.find('.check-in-time');
            let checkInDisplay = row.find('.check-in-time-display');
            
            row.removeClass('table-danger table-warning');
            
            if (status === 'absent') {
                checkInInput.val('');
                checkInDisplay.text('-');
                row.addClass('table-danger');
            } else if (status === 'late_check_in' && startTime !== '-') {
                let lateCheckIn = moment(startTime, 'HH:mm').add(1, 'hours').format('HH:mm');
                checkInInput.val(lateCheckIn);
                checkInDisplay.text(lateCheckIn);
                row.addClass('table-warning');
            } else if (status === 'present' && startTime !== '-') {
                checkInInput.val(startTime);
                checkInDisplay.text(startTime);
            } else {
                checkInInput.val('');
                checkInDisplay.text('-');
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

    // تطبيق "الجميع حضور متأخر"
    $('#applyAllLateCheckIn').on('click', function () {
        let count = applyStatusToAll('late_check_in');
        let scopeText = applyToCheckedOnly ? 'المحددين فقط' : 'الظاهرين في الصفحة';
        Swal.fire({
            icon: 'success',
            title: 'تم التطبيق',
            text: `تم تحويل ${count} موظف إلى حالة "حضور متأخر" (${scopeText})`,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    });

    // تحديث وقت الحضور عند تغيير الحالة
    $(document).on('change', '.status-select', function () {
        var row = $(this).closest('tr');
        var status = $(this).val();
        var startTime = row.data('start-time');
        var checkInInput = row.find('.check-in-time');
        var checkInDisplay = row.find('.check-in-time-display');

        row.removeClass('table-danger table-warning');

        if (status === 'late_check_in' && startTime !== '-') {
            var lateCheckIn = moment(startTime, 'HH:mm').add(1, 'hours').format('HH:mm');
            checkInInput.val(lateCheckIn);
            checkInDisplay.text(lateCheckIn);
            row.addClass('table-warning');
        } else if (status === 'present' && startTime !== '-') {
            checkInInput.val(startTime);
            checkInDisplay.text(startTime);
        } else if (status === 'absent') {
            checkInInput.val('');
            checkInDisplay.text('-');
            row.addClass('table-danger');
        } else {
            checkInInput.val('');
            checkInDisplay.text('-');
        }
    });

    // تطبيق الألوان والأوقات عند التحميل
    $('.status-select').each(function () {
        let row = $(this).closest('tr');
        let status = $(this).val();
        let startTime = row.data('start-time');
        let checkInInput = row.find('.check-in-time');
        let checkInDisplay = row.find('.check-in-time-display');

        row.removeClass('table-danger table-warning');

        if (status === 'absent') {
            checkInInput.val('');
            checkInDisplay.text('-');
            row.addClass('table-danger');
        } else if (status === 'late_check_in' && startTime !== '-') {
            let lateCheckIn = moment(startTime, 'HH:mm').add(1, 'hours').format('HH:mm');
            checkInInput.val(lateCheckIn);
            checkInDisplay.text(lateCheckIn);
            row.addClass('table-warning');
        } else if (status === 'present' && startTime !== '-') {
            checkInInput.val(startTime);
            checkInDisplay.text(startTime);
        }
    });

    // تحديث الصفحة عند تغيير المشروع أو القسم
    function updatePage() {
        let date = $('#attendanceDate').val();
        let project = $('#projectSelect').val();
        let department = $('#departmentSelect').val();

        let url = '{{ route("attendance.check_out_only") }}?date=' + date;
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

    // زر الحفظ
    $('#saveRegularAttendance').on('click', function () {
        let date = $('#attendanceDate').val();
        if (!date) {
            Swal.fire('خطأ', 'يرجى تحديد تاريخ أولاً.', 'error');
            return;
        }

        let employeesData = [];
        let stats = {
            present: 0,
            absent: 0,
            late_check_in: 0
        };

        $('.select-employee:checked').each(function () {
            let employeeId = $(this).val();
            let status = $(`select[data-employee-id="${employeeId}"]`).val();
            let checkInTime = $(`input[name="check_in_time"]`, $(this).closest('tr')).val();

            if (employeeId && status) {
                employeesData.push({
                    id: employeeId,
                    status: status,
                    check_in_time: checkInTime
                });
                
                if (stats.hasOwnProperty(status)) {
                    stats[status]++;
                }
            }
        });

        if (employeesData.length === 0) {
            Swal.fire('تحذير', 'يرجى اختيار موظف واحد على الأقل.', 'warning');
            return;
        }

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
        if (stats.late_check_in > 0) {
            confirmHtml += `<p style="margin: 5px 0;"><span style="color: #ff9800; font-weight: bold;">⏰ حضور متأخر:</span> ${stats.late_check_in} موظف</p>`;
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
                    url: '{{ route("attendance.check_out_only.store") }}',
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
                        if (response.count_late_check_in > 0) finalStats.push(`⏰ ${response.count_late_check_in} حضور متأخر`);
                        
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

    // زر الطباعة
    $('#printTable').on('click', function () {
        if (!$('#regularTable').length || $('#regularTable tbody tr').length === 0) {
            Swal.fire('تحذير', 'لا يوجد بيانات لطباعتها.', 'info');
            return;
        }

        let projectName = $('#projectSelect option:selected').text();
        let attendanceDate = $('#attendanceDate').val();
        let printDate = new Date().toLocaleDateString('ar-SA');

        let headers = `
            <tr>
                <th class="text-center">#</th>
                <th class="text-center">اسم الموظف</th>
                <th class="text-center">رقم الموظف</th>
                <th class="text-center">القسم</th>
                <th class="text-center" style="width: 35%;">ملاحظات</th>
            </tr>
        `;

        let rows = [];
        let rowCounter = 1;
        
        table.rows({ search: 'applied', order: 'current' }).every(function () {
            let rowNode = $(this.node());
            
            let employeeName = rowNode.find('td:eq(2)').text().trim();
            let employeeNumber = rowNode.find('td:eq(3)').text().trim();
            let department = rowNode.find('td:eq(4)').text().trim();
            
            let newRow = `
                <tr>
                    <td>${rowCounter}</td>
                    <td>${employeeName}</td>
                    <td>${employeeNumber}</td>
                    <td>${department}</td>
                    <td style="height: 40px;"></td>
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
                    
                    .print-container {
                        max-width: 100%;
                        margin: 0 auto;
                    }
                    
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
                    
                    .table-container {
                        margin: 20px 0;
                        padding: 0 5px;
                    }
                    .table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 0;
                    }
                    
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
                    
                    .table td {
                        text-align: center;
                        vertical-align: middle;
                        padding: 10px 8px;
                        font-size: 13px;
                        border: 1px solid #ddd;
                        height: 45px;
                    }
                    
                    .table tbody tr {
                        border-bottom: 1px solid #ddd;
                    }
                    .table tbody tr:nth-child(even) {
                        background-color: #f8f9fa;
                    }
                    
                    .table td:nth-child(5) {
                        border: 1px dashed #999 !important;
                        background-color: #fff !important;
                    }
                    
                    .footer {
                        text-align: center;
                        margin-top: 40px;
                        padding-top: 15px;
                        font-size: 11px;
                        color: #666;
                        border-top: 1px solid #ddd;
                        padding: 0 10px;
                    }
                    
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
                        
                        .no-print {
                            display: none !important;
                        }
                    }
                    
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
                        <div class="report-title">تسجيل حضور جماعي للانصراف بدون حضور</div>
                        <div class="report-title">المشروع: ${projectName}</div>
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

    // === نظام منع التسجيل الجماعي للحضور (انصراف بدون حضور) في شهر مقفل ===
    function checkCheckOutOnlyLockStatusAndUpdateUI() {
        const projectId = $('#projectSelect').val();
        const dateValue = $('#attendanceDate').val();

        $('#month-locked-warning').addClass('d-none');
        $('.locked-sensitive')
            .prop('disabled', false)
            .removeClass('btn-secondary')
            .addClass('btn-success');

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
            $('.locked-sensitive')
                .prop('disabled', false)
                .removeClass('btn-secondary')
                .addClass('btn-success');
        });
    }

    $('#projectSelect, #attendanceDate').on('change', function() {
        checkCheckOutOnlyLockStatusAndUpdateUI();
    });

    checkCheckOutOnlyLockStatusAndUpdateUI();

    // منع تغيير اليوم لأكثر من أمس
    const dateInput = document.getElementById('attendanceDate');
    const maxDate = dateInput.max;

    dateInput.addEventListener('input', function () {
        if (this.value > maxDate) {
            this.value = maxDate;
        }
    });
    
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

    $(document).on('shown.bs.modal', '#employeePhotoModal', function() {
        $('#modalEmployeePhoto').css({
            'transition': 'opacity 0.3s ease-in-out',
            'opacity': 1
        });
    });

    $(document).on('mouseenter', '.clickable-avatar', function() {
        $(this).css({
            'transform': 'scale(1.1)',
            'cursor': 'pointer',
            'border-color': '#007bff',
            'transition': 'all 0.3s ease'
        });
    }).on('mouseleave', '.clickable-avatar', function() {
        $(this).css({
            'transform': 'scale(1)',
            'border-color': '#dee2e6'
        });
    });
});
</script>
@endsection