@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('title', 'تقييم التزام الموظفين')
@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="alert bg-dark text-white position-relative text-center">
            <h4 class="mb-0">⭐ تقييم التزام الموظفين</h4>
            <button class="btn btn-secondary position-absolute end-0 top-50 translate-middle-y me-3" 
                    onclick="printRatingTable()">
                🖨️ طباعة
            </button>
        </div>
        
        <div class="card-body">
            <!-- الفلاتر -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label fw-bold">📁 اختيار المشروع</label>
                    <select id="projectFilter" class="form-select">
                        <option value="">-- اختر المشروع --</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">🏢 القسم</label>
                    <select id="departmentFilter" class="form-select">
                        <option value="">-- جميع الأقسام --</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">👤 الموظف</label>
                    <select id="employeeFilter" class="form-select">
                        <option value="">-- اختر الموظف --</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">🔄 ترتيب حسب</label>
                    <select id="sortOrder" class="form-select">
                        <option value="best" {{ $sortOrder == 'best' ? 'selected' : '' }}>🏆 الأكثر التزاماً أولاً</option>
                        <option value="worst" {{ $sortOrder == 'worst' ? 'selected' : '' }}>⚠️ الأقل التزاماً أولاً</option>
                    </select>
                </div>
            </div>
            
            <!-- فلتر نطاق الشهور -->
            <div class="row mb-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold">📅 من شهر</label>
                    <input type="month" id="startMonth" class="form-control" value="{{ $startMonth ?? now()->subMonths(5)->format('Y-m') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold">📅 إلى شهر</label>
                    <input type="month" id="endMonth" class="form-control" value="{{ $endMonth ?? now()->format('Y-m') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button id="applyDateRange" class="btn btn-info w-100">تطبيق</button>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-12">
                    <button id="refreshBtn" class="btn btn-primary">تطبيق الفلاتر</button>
                    <button id="resetFiltersBtn" class="btn btn-secondary">إعادة تعيين</button>
                </div>
            </div>
            
            <!-- جدول التقييمات -->
            <div id="ratingTableContainer">
                @include('attendance.rating_table', ['employees' => $employees])
            </div>
        </div>
    </div>
</div>

<!-- مودال تفاصيل الموظف -->
<div class="modal fade" id="employeeDetailsModal" tabindex="-1" aria-labelledby="employeeDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">📋 تفاصيل تقييم الموظف</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="employeeDetailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2">جاري تحميل البيانات...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="printEmployeeDetails()">🖨️ طباعة التفاصيل</button>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .rating-card {
        transition: transform 0.2s;
        cursor: pointer;
    }
    .rating-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .stats-row {
        display: flex;
        justify-content: center;
        gap: 8px;
    }
    .stats-item {
        flex: 1;
        text-align: center;
    }
    .gap-2 {
        gap: 8px;
    }
    .bg-success-subtle { background-color: #d1e7dd; }
    .bg-primary-subtle { background-color: #cfe2ff; }
    .bg-info-subtle { background-color: #cff4fc; }
    .bg-danger-subtle { background-color: #f8d7da; }
    
    /* Select2 RTL */
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #ced4da;
        border-radius: 6px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-right: 12px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        left: 5px;
        right: auto;
    }
    .select2-container {
        width: 100% !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    
    // تهيئة Select2 للموظفين
    function initEmployeeSelect2() {
        $('#employeeFilter').select2({
            placeholder: "ابحث باسم الموظف أو الرقم الوظيفي",
            allowClear: true,
            dir: "rtl",
            width: "100%",
            language: "ar"
        });
    }
    
    // تحميل الأقسام
    function loadDepartments(projectId) {
        if (!projectId) {
            $('#departmentFilter').html('<option value="">-- جميع الأقسام --</option>');
            return;
        }
        
        $.ajax({
            url: '{{ route("attendance.rating.departments") }}',
            method: 'GET',
            data: { project_id: projectId },
            success: function(response) {
                let deptOptions = '<option value="">-- جميع الأقسام --</option>';
                if (response.departments) {
                    $.each(response.departments, function(index, dept) {
                        deptOptions += `<option value="${dept.id}">${dept.name}</option>`;
                    });
                }
                $('#departmentFilter').html(deptOptions);
            }
        });
    }
    
    // تحميل الموظفين (مع فلتر القسم)
    function loadEmployees(projectId, departmentId) {
        if (!projectId) {
            $('#employeeFilter').html('<option value="">-- اختر الموظف --</option>');
            if ($('#employeeFilter').hasClass('select2-hidden-accessible')) {
                $('#employeeFilter').select2('destroy');
            }
            $('#employeeFilter').html('<option value="">-- اختر الموظف --</option>');
            initEmployeeSelect2();
            return;
        }
        
        let url = '{{ route("attendance.rating.employees") }}?project_id=' + projectId;
        if (departmentId) {
            url += '&department_id=' + departmentId;
        }
        
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                let empOptions = '<option value="">-- اختر الموظف --</option>';
                if (response.employees) {
                    $.each(response.employees, function(index, emp) {
                        const jobNum = emp.job_number || emp.id;
                        empOptions += `<option value="${emp.id}">${emp.name} (${jobNum})</option>`;
                    });
                }
                
                // تدمير Select2 إذا كان موجوداً
                if ($('#employeeFilter').hasClass('select2-hidden-accessible')) {
                    $('#employeeFilter').select2('destroy');
                }
                
                $('#employeeFilter').html(empOptions);
                initEmployeeSelect2();
            }
        });
    }
    
    // تحميل جدول التقييمات (مع نطاق الشهور)
    function loadRatingTable() {
        const projectId = $('#projectFilter').val();
        const departmentId = $('#departmentFilter').val();
        const employeeId = $('#employeeFilter').val();
        const sortOrder = $('#sortOrder').val();
        const startMonth = $('#startMonth').val();
        const endMonth = $('#endMonth').val();
        
        if (!projectId) {
            $('#ratingTableContainer').html('<div class="alert alert-warning text-center">يرجى اختيار المشروع أولاً</div>');
            return;
        }
        
        $('#ratingTableContainer').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p>جاري التحميل...</p></div>');
        
        $.ajax({
            url: '{{ route("attendance.rating.table") }}',
            method: 'GET',
            data: { 
                project_id: projectId, 
                department_id: departmentId, 
                employee_id: employeeId, 
                sort: sortOrder,
                start_month: startMonth,
                end_month: endMonth
            },
            success: function(response) {
                $('#ratingTableContainer').html(response);
            },
            error: function() {
                $('#ratingTableContainer').html('<div class="alert alert-danger text-center">حدث خطأ في تحميل البيانات</div>');
            }
        });
    }
    
    // حدث تغيير المشروع
    $('#projectFilter').on('change', function() {
        const projectId = $(this).val();
        loadDepartments(projectId);
        loadEmployees(projectId, null);
        loadRatingTable();
    });
    
    // حدث تغيير القسم - يعيد تحميل الموظفين حسب القسم المختار
    $('#departmentFilter').on('change', function() {
        const projectId = $('#projectFilter').val();
        const departmentId = $(this).val();
        if (projectId) {
            loadEmployees(projectId, departmentId);
        }
        loadRatingTable();
    });
    
    // حدث تغيير الموظف
    $('#employeeFilter').on('change', function() {
        loadRatingTable();
    });
    
    // حدث تغيير الترتيب
    $('#sortOrder').on('change', function() {
        loadRatingTable();
    });
    
    // زر تطبيق نطاق الشهور
    $('#applyDateRange').on('click', function() {
        loadRatingTable();
    });
    
    // زر التحديث
    $('#refreshBtn').on('click', function() {
        loadRatingTable();
    });
    
    // زر إعادة تعيين
    $('#resetFiltersBtn').on('click', function() {
        $('#departmentFilter').val('');
        $('#sortOrder').val('best');
        const projectId = $('#projectFilter').val();
        if (projectId) {
            loadEmployees(projectId, null);
        }
        loadRatingTable();
    });
    
    // تفاصيل الموظف عند الضغط على البطاقة (مع نطاق الشهور)
    $(document).on('click', '.rating-card', function() {
        const employeeId = $(this).data('employee-id');
        const startMonth = $('#startMonth').val();
        const endMonth = $('#endMonth').val();
        
        $('#employeeDetailsModal').modal('show');
        $('#employeeDetailsContent').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p>جاري التحميل...</p></div>');
        
        $.ajax({
            url: '{{ route("attendance.rating.details") }}',
            method: 'GET',
            data: { 
                employee_id: employeeId,
                start_month: startMonth,
                end_month: endMonth
            },
            success: function(response) {
                if (response.success) {
                    displayEmployeeDetails(response);
                } else {
                    $('#employeeDetailsContent').html('<div class="alert alert-danger">حدث خطأ</div>');
                }
            }
        });
    });
    
    // عرض تفاصيل الموظف
    function displayEmployeeDetails(data) {
        const emp = data.employee;
        const months = data.months;
        
        let monthsHtml = '';
        $.each(months, function(index, month) {
            const rateColor = month.commitment_rate >= 90 ? 'success' : 
                             month.commitment_rate >= 75 ? 'primary' :
                             month.commitment_rate >= 60 ? 'info' : 'danger';
            
            const bgColor = rateColor === 'success' ? '#27ae60' : 
                           rateColor === 'primary' ? '#1a73e8' : 
                           rateColor === 'info' ? '#16a085' : '#c0392b';
            
            let lateDetailsHtml = '';
            if (month.late_details && month.late_details.length > 0) {
                lateDetailsHtml = `
                    <div style="margin-top: 6px; border-right: 3px solid #e67e22; background: #fef9e6; padding: 4px; border-radius: 4px;">
                        <details>
                            <summary style="cursor: pointer; font-size: 10px; font-weight: bold; color: #e67e22;">⚠️ أيام التأخير (${month.late_details.length})</summary>
                            <div style="margin-top: 4px; padding: 4px; background: white; font-size: 9px; max-height: 80px; overflow-y: auto;">
                                ${month.late_details.map(l => `<div>📅 ${l.date}: ${l.hours} س ${l.minutes} د</div>`).join('')}
                            </div>
                        </details>
                    </div>
                `;
            }
            
            let absenceDetailsHtml = '';
            if (month.absence_details && month.absence_details.length > 0) {
                absenceDetailsHtml = `
                    <div style="margin-top: 4px; border-right: 3px solid #c0392b; background: #fee; padding: 4px; border-radius: 4px;">
                        <details>
                            <summary style="cursor: pointer; font-size: 10px; font-weight: bold; color: #c0392b;">❌ أيام الغياب (${month.absence_details.length})</summary>
                            <div style="margin-top: 4px; padding: 4px; background: white; font-size: 9px; max-height: 80px; overflow-y: auto;">
                                ${month.absence_details.map(a => `<div>📅 ${a.date}: ${a.notes}</div>`).join('')}
                            </div>
                        </details>
                    </div>
                `;
            }
            
            monthsHtml += `
                <div style="width: 33.33%; padding: 6px; float: right; box-sizing: border-box;">
                    <div style="border: 1px solid #e0e0e0; border-radius: 8px; background: white;">
                        <div style="background: ${bgColor}; color: white; text-align: center; padding: 6px; font-weight: bold; font-size: 13px;">
                            📅 ${month.month_name}
                        </div>
                        <div style="padding: 8px;">
                            <div style="text-align: center; margin-bottom: 8px;">
                                <div style="background: #e8f5e9; padding: 4px 8px; border-radius: 8px; display: inline-block;">
                                    <div style="font-size: 16px; font-weight: bold; color: #27ae60;">${month.present_days}</div>
                                    <div style="font-size: 9px;">أيام الحضور</div>
                                </div>
                            </div>
                            
                            <div style="display: flex; flex-direction: row; justify-content: center; gap: 6px; margin-bottom: 8px;">
                                <div style="flex: 1; text-align: center; background: #f8f9fa; padding: 4px; border-radius: 6px;">
                                    <div style="font-size: 16px; font-weight: bold; color: #c0392b;">${month.absences}</div>
                                    <div style="font-size: 9px;">غياب</div>
                                </div>
                                <div style="flex: 1; text-align: center; background: #f8f9fa; padding: 4px; border-radius: 6px;">
                                    <div style="font-size: 16px; font-weight: bold; color: #e67e22;">${month.late_days}</div>
                                    <div style="font-size: 9px;">تأخير</div>
                                </div>
                                <div style="flex: 1; text-align: center; background: #f8f9fa; padding: 4px; border-radius: 6px;">
                                    <div style="font-size: 16px; font-weight: bold; color: #16a085;">${month.leaves}</div>
                                    <div style="font-size: 9px;">إجازات</div>
                                </div>
                            </div>
                            
                            <div style="background: #eee; height: 4px; border-radius: 2px; margin: 6px 0;">
                                <div style="width: ${month.commitment_rate}%; height: 100%; background: ${bgColor};"></div>
                            </div>
                            <div style="text-align: center;">
                                <small style="font-size: 9px;">نسبة الالتزام: <strong>${month.commitment_rate}%</strong></small>
                            </div>
                            ${month.penalties > 0 ? `<div style="text-align: center; margin-top: 4px; color: #c0392b; font-size: 9px;">💰 ${month.penalties} د.ك</div>` : ''}
                            ${lateDetailsHtml}
                            ${absenceDetailsHtml}
                        </div>
                    </div>
                </div>
            `;
        });
        
        const ratingBgColor = emp.rating_level.class === 'success' ? '#27ae60' : 
                             emp.rating_level.class === 'primary' ? '#1a73e8' : 
                             emp.rating_level.class === 'info' ? '#16a085' : '#c0392b';
        
        const html = `
            <div style="display: flex; flex-wrap: wrap; margin-bottom: 15px;">
                <div style="width: 70%; padding: 4px;">
                    <div style="background: #f9f9f9; border-radius: 8px; padding: 10px;">
                        <div style="display: flex; flex-wrap: wrap;">
                            <div style="width: 50%;">
                                <p style="margin: 4px 0; font-size: 13px;"><strong>👤 الاسم:</strong> ${emp.name}</p>
                                <p style="margin: 4px 0; font-size: 13px;"><strong>🆔 الرقم الوظيفي:</strong> ${emp.job_number}</p>
                                <p style="margin: 4px 0; font-size: 13px;"><strong>💼 المسمى:</strong> ${emp.job_title}</p>
                            </div>
                            <div style="width: 50%;">
                                <p style="margin: 4px 0; font-size: 13px;"><strong>🏢 القسم:</strong> ${emp.department_name}</p>
                                <p style="margin: 4px 0; font-size: 13px;"><strong>📁 المشروع:</strong> ${emp.project_name}</p>
                                <p style="margin: 4px 0; font-size: 13px;"><strong>📅 التعيين:</strong> ${emp.hire_date}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="width: 30%; padding: 4px;">
                    <div style="text-align: center; background: ${ratingBgColor}; color: white; border-radius: 8px; padding: 10px;">
                        <div style="font-size: 26px; font-weight: bold;">${emp.rating_score}%</div>
                        <div style="font-size: 12px;">نسبة الالتزام</div>
                        <div style="background: white; color: ${ratingBgColor}; padding: 3px 12px; border-radius: 20px; display: inline-block; margin-top: 6px; font-size: 12px; font-weight: bold;">
                            ${emp.rating_level.text}
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="display: flex; flex-wrap: wrap; margin-bottom: 20px; text-align: center;">
                <div style="width: 25%; padding: 5px;">
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 8px;">
                        <div style="font-size: 20px; font-weight: bold; color: #27ae60;">${emp.total_present_days}</div>
                        <div style="font-size: 11px;">أيام الحضور</div>
                    </div>
                </div>
                <div style="width: 25%; padding: 5px;">
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 8px;">
                        <div style="font-size: 20px; font-weight: bold; color: #c0392b;">${emp.total_absences}</div>
                        <div style="font-size: 11px;">إجمالي الغياب</div>
                        <div style="font-size: 10px;">(${emp.absence_rate}%)</div>
                    </div>
                </div>
                <div style="width: 25%; padding: 5px;">
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 8px;">
                        <div style="font-size: 20px; font-weight: bold; color: #e67e22;">${emp.total_late_days}</div>
                        <div style="font-size: 11px;">إجمالي التأخير</div>
                        <div style="font-size: 10px;">(${emp.late_rate}%)</div>
                    </div>
                </div>
                <div style="width: 25%; padding: 5px;">
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 8px;">
                        <div style="font-size: 20px; font-weight: bold; color: #c0392b;">${emp.total_penalties}</div>
                        <div style="font-size: 11px;">الغرامات (د.ك)</div>
                    </div>
                </div>
            </div>
            
            <h5 style="text-align: center; margin: 15px 0 10px; font-size: 16px; color: #1a73e8;">📊 تفاصيل الفترة المحددة</h5>
            <div style="display: flex; flex-wrap: wrap; clear: both;">
                ${monthsHtml}
            </div>
        `;
        
        $('#employeeDetailsContent').html(html);
    }
    
    // التحميل الأولي
    if ($('#projectFilter').val()) {
        const initialProjectId = $('#projectFilter').val();
        loadDepartments(initialProjectId);
        loadEmployees(initialProjectId, null);
        loadRatingTable();
    } else {
        initEmployeeSelect2();
    }
});

// طباعة الجدول الرئيسي
function printRatingTable() {
    const printContent = document.getElementById('ratingTableContainer').innerHTML;
    const projectName = $('#projectFilter option:selected').text();
    const startMonth = $('#startMonth').val();
    const endMonth = $('#endMonth').val();
    const currentDate = new Date().toLocaleDateString('ar-EG');
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head><title>تقييم التزام الموظفين</title><meta charset="UTF-8">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: Arial; padding: 10px; direction: rtl; }
            .print-header { text-align: center; margin-bottom: 15px; border-bottom: 1px solid #000; padding-bottom: 10px; }
            .row { display: flex; flex-wrap: wrap; }
            .col-xl-3, .col-lg-4, .col-md-6 { width: 25%; float: right; padding: 8px; }
            .rating-card { border: 1px solid #aaa; margin-bottom: 10px; padding: 8px; page-break-inside: avoid; }
            .rating-score { font-size: 20px; font-weight: bold; }
            .stats-row { display: flex; gap: 8px; margin: 8px 0; }
            .stats-item { flex: 1; text-align: center; }
            .stat-badge { background: #f5f5f5; padding: 4px; border-radius: 6px; text-align: center; }
            .stat-number { font-size: 16px; font-weight: bold; }
            .progress { background: #eee; height: 5px; margin: 5px 0; }
            .text-center { text-align: center; }
            .text-danger { color: #c00; }
            .text-warning { color: #e67e22; }
        </style>
        </head>
        <body>
            <div class="print-header">
                <h3>⭐ تقييم التزام الموظفين</h3>
                <p>المشروع: ${projectName}</p>
                <p>الفترة: ${startMonth} إلى ${endMonth}</p>
                <p>التاريخ: ${currentDate}</p>
            </div>
            ${printContent}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.onafterprint = function() { printWindow.close(); };
    printWindow.print();
}

// طباعة تفاصيل الموظف
function printEmployeeDetails() {
    let empName = '';
    const nameElement = $('#employeeDetailsContent .card.bg-light .card-body .row .col-md-6:first p:first');
    if (nameElement.length) {
        empName = nameElement.text().replace('الاسم:', '').trim();
    }
    
    const printContent = document.getElementById('employeeDetailsContent').innerHTML;
    const startMonth = $('#startMonth').val();
    const endMonth = $('#endMonth').val();
    const currentDate = new Date().toLocaleDateString('ar-EG');
    const currentTime = new Date().toLocaleTimeString('ar-EG');
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head><title>تفاصيل تقييم الموظف - ${empName}</title><meta charset="UTF-8">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: Arial, Tahoma; padding: 15px; direction: rtl; line-height: 1.4; background: white; }
            .print-header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1a73e8; padding-bottom: 12px; }
            .print-header h1 { font-size: 22px; color: #1a73e8; }
            .print-header h2 { font-size: 18px; margin: 5px 0; }
            .print-header p { font-size: 11px; color: #666; }
            .print-footer { text-align: center; margin-top: 20px; font-size: 9px; border-top: 1px solid #ddd; padding-top: 8px; }
            .card { border: 1px solid #e0e0e0; margin-bottom: 12px; border-radius: 8px; background: white; }
            .card-header { background: #f0f0f0; padding: 6px; font-weight: bold; text-align: center; }
            .card-body { padding: 8px; }
            .stat-badge { background: #f8f9fa; padding: 6px; border-radius: 8px; text-align: center; border: 1px solid #e5e5e5; display: inline-block; min-width: 80px; }
            .stat-number { font-size: 18px; font-weight: bold; }
            .stat-label { font-size: 10px; color: #666; }
            .rating-score { font-size: 26px; font-weight: bold; }
            .rating-level { padding: 3px 12px; border-radius: 20px; display: inline-block; font-size: 11px; }
            .progress { background: #eee; height: 6px; border-radius: 3px; margin: 6px 0; }
            .progress-bar { height: 100%; }
            .text-center { text-align: center; }
            .text-success { color: #27ae60; }
            .text-danger { color: #c0392b; }
            .text-warning { color: #e67e22; }
            .text-info { color: #16a085; }
            .bg-success { background: #27ae60; }
            .bg-danger { background: #c0392b; }
            .bg-warning { background: #e67e22; }
            .bg-info { background: #16a085; }
            .bg-primary { background: #1a73e8; }
            .small { font-size: 10px; }
            p { margin: 4px 0; font-size: 12px; }
            h5 { margin: 12px 0 8px; font-size: 15px; text-align: center; }
            .details-box { margin-top: 6px; padding: 4px; background: #fafafa; border-radius: 4px; border-right: 3px solid; }
            .details-box.warning { border-right-color: #e67e22; }
            .details-box.danger { border-right-color: #c0392b; }
            .details-summary { font-weight: bold; font-size: 10px; }
            .details-content { margin-top: 4px; padding: 4px; background: white; font-size: 9px; max-height: 100px; overflow-y: auto; }
            @media print { body { padding: 10px; } .card { break-inside: avoid; } }
        </style>
        </head>
        <body>
            <div class="print-header">
                <h1>📋 تقرير تقييم التزام الموظف</h1>
                <h2>${empName}</h2>
                <p>📅 الفترة: ${startMonth} إلى ${endMonth}</p>
                <p>📅 تاريخ الطباعة: ${currentDate} - ${currentTime}</p>
            </div>
            ${printContent}
            <div class="print-footer">تقرير التزام الموظف - ${startMonth} إلى ${endMonth}</div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.onafterprint = function() { printWindow.close(); };
    printWindow.print();
}
</script>
@endsection