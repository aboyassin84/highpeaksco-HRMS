@extends('layouts.app')

@section('title', 'حضور الموظفين VIP')

@section('content')
@can('تسجيل حضور VIP')
<div class="container">
    <div class="col-lg-12 col-md-12 mx-auto">
        <div class="card shadow-sm">
            <div class="vip-hero text-white text-center">
                <h4 class="mb-1">حضور الموظفين VIP</h4>
                <p class="mb-0 vip-hero-sub">تسجيل حضور الموظفين المهمين حسب التاريخ والمشروع</p>
            </div>
            <div id="month-locked-warning" class="alert alert-danger text-center mt-3 d-none">
    <strong>🔒 لا يمكن تسجيل حضور VIP!</strong><br>
    الشهر الذي يقع فيه هذا التاريخ معتمد (مقفل) لهذا المشروع.<br>
    لا يمكن إضافة سجلات حضور.
</div>
            <div class="card-body" id="container">

                @include('partials.alerts')

                <!-- تحذير الإجازة -->
                @if ($isHoliday)
                    <div class="alert alert-warning text-center">
                        ⚠ هذا اليوم هو {{ $holidayDetails['type'] }} ({{ $holidayDetails['name'] }}). يرجى التحقق قبل تسجيل الحضور.
                    </div>
                @endif

                <!-- رسالة توضيحية عن المستبعدين -->
                @if ($selectedProject && ($excludedByLeave > 0 || $excludedByHireDate > 0))
                    <div class="alert alert-info text-center small p-3 mb-3" style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7;">
                        <strong>📊 تقرير الاستبعاد:</strong>
                        <ul class="mb-0 text-start d-inline-block" style="list-style: none; padding-right: 20px;">
                           
                            @if ($excludedByLeave > 0)
                                <li>🏖️ <strong>في إجازة:</strong> تم استبعاد {{ $excludedByLeave }} موظف</li>
                            @endif
                            @if ($excludedByHireDate > 0)
                                <li>📅 <strong>تاريخ التعيين:</strong> تم استبعاد {{ $excludedByHireDate }} موظف لأن التاريخ قبل تاريخ تعيينهم</li>
                            @endif
                        </ul>
                    </div>
                @endif

                <!-- نموذج اختيار التاريخ والمشروع -->
                <div class="vip-filters row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">التاريخ</label>
                        <input type="date" id="attendanceDate" class="form-control" value="{{ $date }}" data-allow-future required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">المشروع</label>
                        <select id="projectSelect" class="form-control" required>
                            <option value="" disabled {{ $selectedProject ? '' : 'selected' }}>اختر مشروعًا</option>
                            <option value="all" {{ $selectedProject === 'all' ? 'selected' : '' }}>الكل</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ (string) $selectedProject === (string) $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @can('تسجيل حضور VIP')
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" id="saveVipAttendance" class="btn btn-save-vip w-100 locked-sensitive">
                            حفظ الحضور
                        </button>
                    </div>
                    @endcan
                </div>

                <!-- جدول الموظفين VIP -->
                @if ($selectedProject && isset($eligibleEmployees) && $eligibleEmployees->isNotEmpty())
                    <div class="table-responsive vip-table-wrap">
                        <table class="table table-bordered text-center align-middle" id="vipTable">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th>#</th>
                                    <th>اسم الموظف</th>
                                    <th>القسم / الوظيفة</th>
                                    <th>الشيفت</th>
                                    <th>وقت الحضور</th>
                                    <th>وقت الانصراف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eligibleEmployees as $employee)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="select-employee" value="{{ $employee->id }}" checked>
                                        </td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">
                                            {{ $employee->name }}
                                            @if(!$employee->is_active)
                                                <div class="text-danger small fw-normal">(غير نشط)</div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dept-name">{{ $employee->department->name ?? '-' }}</div>
                                            <div class="job-title">{{ $employee->job_title ?: '-' }}</div>
                                        </td>
                                        <td>{{ $employee->shift ? $employee->shift->name : '-' }}</td>
                                        <td>{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') : '-' }}</td>
                                        <td>{{ $employee->shift ? \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif ($selectedProject)
                    <div class="alert alert-info text-center">
                        لا يوجد موظفين VIP بدون سجل حضور لهذا التاريخ.
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        يرجى اختيار مشروع أو "الكل" لعرض الموظفين.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endcan
<!-- Google Fonts & DataTables Arabic -->
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet">

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .vip-hero {
        background: linear-gradient(135deg, #0f172a, #1e3a8a);
        border-radius: 12px 12px 0 0;
        padding: 18px 16px;
    }
    .vip-hero-sub {
        color: #cbd5e1;
        font-size: 13px;
    }
    .vip-filters .form-label {
        color: #1f2a44;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .btn-save-vip {
        background: #0f172a;
        border: 0;
        color: #fff;
        font-weight: 700;
        border-radius: 8px;
        padding: 10px 16px;
    }
    .btn-save-vip:disabled {
        background: #94a3b8;
    }
    .vip-table-wrap {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }
    #vipTable thead th {
        background: #0f172a;
        color: #fff;
        font-weight: 700;
        white-space: nowrap;
    }
    #vipTable tbody tr:nth-child(even) {
        background: #f8fafc;
    }
    .dept-name {
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
        text-align: center;
    }
    .job-title {
        font-size: 12px;
        color: #64748b;
        margin-top: 2px;
        text-align: center;
    }
    #vipTable th,
    #vipTable td {
        text-align: center !important;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate {
        color: #1f2a44;
    }
</style>

<script>
$(document).ready(function () {
    // تهيئة DataTable إذا كان الجدول موجودًا
    if ($('#vipTable').length) {
        var table = $('#vipTable').DataTable({
            "pageLength": 50,
            "lengthMenu": [10, 25, 50, 100],
            "ordering": true,
            "info": true,
            "search": {
                "search": ""
            }
        });
    }

    // تحديث الصفحة عند تغيير التاريخ أو المشروع
    function updatePage() {
        let date = $('#attendanceDate').val();
        let project = $('#projectSelect').val();
        let url = '{{ route("vip_attendance.index") }}?date=' + date;
        if (project) {
            url += '&project=' + project;
        }
        window.location.href = url;
    }

    $('#attendanceDate').on('change', updatePage);
    $('#projectSelect').on('change', updatePage);

    // تحديد/إلغاء تحديد الكل
    $('#select-all').on('click', function () {
        let isChecked = $(this).prop('checked');
        $('.select-employee').prop('checked', isChecked);
    });

    // زر حفظ الحضور
    $('#saveVipAttendance').on('click', function () {
        let date = $('#attendanceDate').val();
        if (!date) {
            Swal.fire('خطأ', 'يرجى تحديد تاريخ أولاً.', 'error');
            return;
        }

        let selectedEmployees = [];
        if (typeof table !== 'undefined') {
            table.rows().every(function () {
                let row = this.node();
                let checkbox = $(row).find('.select-employee');
                if (checkbox.is(':checked')) {
                    selectedEmployees.push(checkbox.val());
                }
            });
        }

        if (selectedEmployees.length === 0) {
            Swal.fire('تحذير', 'يرجى اختيار موظف واحد على الأقل.', 'warning');
            return;
        }

        // تأكيد
        Swal.fire({
            title: 'تأكيد',
            html: (window.hrmsFutureNoticeHtml ? window.hrmsFutureNoticeHtml(date) : '')
                + `<p>هل أنت متأكد من تسجيل حضور ${selectedEmployees.length} موظف؟</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'نعم، احفظ',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("vip_attendance.store") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        date: date,
                        employee_ids: selectedEmployees
                    },
                    success: function (response) {
                        let html = '<p>' + response.message + '</p>';
                        if (response.errors && response.errors.length > 0) {
                            html += '<ul style="text-align: right; dir: rtl">';
                            response.errors.forEach(e => {
                                html += '<li>' + e + '</li>';
                            });
                            html += '</ul>';
                        }

                        Swal.fire({
                            title: 'نجاح',
                            html: html,
                            icon: 'success',
                            confirmButtonText: 'تم'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
                        let msg = 'حدث خطأ غير متوقع.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire('خطأ', msg, 'error');
                    }
                });
            }
        });
    });
        // === نظام منع تسجيل حضور VIP في شهر مقفل ===
    function checkVipLockStatusAndUpdateUI() {
        const projectId = $('#projectSelect').val();
        const dateValue = $('#attendanceDate').val();

        // إخفاء التحذير وإظهار الزر أولاً
        $('#month-locked-warning').addClass('d-none');
        $('.locked-sensitive')
            .prop('disabled', false)
            .removeClass('btn-secondary')
            .addClass('btn-primary');

        // خاصية خاصة: لو اختار "الكل" → نسمح (لأنه بيسجل لكل المشاريع)
        if (projectId === 'all') {
            return;
        }

        if (!projectId || !dateValue) {
            return;
        }

        // استخراج الشهر من التاريخ (Y-m)
        const selectedMonth = dateValue.substring(0, 7); // مثل "2025-12"

        // AJAX للتحقق
        $.get('{{ route("attendances.check-month-locked") }}', {
            project_id: projectId,
            month: selectedMonth
        }, function(response) {
            if (response.locked) {
                // تعطيل الزر
                $('.locked-sensitive')
                    .prop('disabled', true)
                    .removeClass('btn-primary')
                    .addClass('btn-secondary');

                // إظهار التحذير
                $('#month-locked-warning').removeClass('d-none');
            }
        }).fail(function() {
            // لو خطأ → نفترض مفتوح
            $('.locked-sensitive')
                .prop('disabled', false)
                .removeClass('btn-secondary')
                .addClass('btn-primary');
        });
    }

    // تشغيل عند تغيير التاريخ أو المشروع
    $('#projectSelect, #attendanceDate').on('change', function() {
        checkVipLockStatusAndUpdateUI();
    });

    // تشغيل فوري عند تحميل الصفحة
    checkVipLockStatusAndUpdateUI();
});
</script>
@endsection