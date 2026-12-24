{{-- resources/views/hr/attendance/monthly-report.blade.php --}}
@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('title', 'التقرير الشهري للحضور والانصراف')
@section('content')

<style>
    .attendance-table-wrapper {
        overflow-x: auto; overflow-y: visible; max-height: calc(150vh - 300px);
        border: 1px solid #444; border-radius: 10px; background: #FDFDFD;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    }
    .attendance-table {
        width: 100%; border-collapse: collapse; font-size: 10px; table-layout: fixed;
        background: #FDFDFD;
    }
    .fixed-col {
        position: sticky; left: 0; color: #231e04; z-index: 50;
        border: 2px solid #444 !important; width: 150px; min-width: 150px; max-width: 150px;
        padding: 6px 8px !important; text-align: right; font-weight: bold;
        background: white !important;
    }
    .fixed-col-summary {
        position: sticky; right: 0; color: #FFD700; z-index: 50;
        border: 2px solid #444 !important; width: 120px; min-width: 120px; max-width: 120px;
        padding: 4px !important; text-align: center;
        background: white !important;
    }
    .attendance-table thead th {
        position: sticky; top: 0; color: #231e04 !important;
        z-index: 100; border: 1px solid #444 !important; padding: 8px 2px !important;
        text-align: center; font-weight: bold; font-size: 10px; height: 40px;
        background: #f8f9fa !important;
    }
    .day-header, .day-cell {
        width: 25px; min-width: 25px; max-width: 25px; height: 30px;
        padding: 0 !important; text-align: center; vertical-align: middle;
        border: 1px solid #ddd !important; font-weight: bold; font-size: 9px;
    }
    .day-cell {
        cursor: pointer; background: white; transition: all 0.2s;
    }
    .day-cell:hover {
        background: #fffbe6 !important; color:black !important; transform: scale(1.08); z-index: 10;
        box-shadow: 0 0 8px rgba(255,215,0,0.4); border: 1px solid #FFD700 !important;
    }
    .status-present { background: #48bb78 !important; color: white !important; }
    .status-late { background: #ed8936 !important; color: white !important; }
    .status-late-penalty { background: #d63939 !important; color: white !important; }
    .status-absent { background: #f56565 !important; color: white !important; }
    .status-early-leave { background: #4299e1 !important; color: white !important; }
    .status-leave { background: #9f7aea !important; color: white !important; }
    .status-on-mission { 
        background: #8B5CF6 !important; 
        color: white !important; 
    }
    .status-on-mission::after {
        content: " 🚀" !important;
        font-size: 10px;
    }
    .status-empty { background: #f8f9fa !important; color: #999 !important; }

    .summary-badge {
        font-size: 9px !important; padding: 4px 7px !important; margin: 2px !important;
        border-radius: 6px !important; display: inline-block; min-width: 48px;
        background: #111 !important; color: #FFD700 !important; font-weight: bold;
        border: 1px solid #FFD700;
    }
    .summary-badge.bg-danger { background: #E74C3C !important; color: white !important; }
    .summary-badge.bg-dark { background: #a83232 !important; color: white !important; }
    .summary-badge.bg-mission {
        background: #8B5CF6 !important;
        color: white !important;
        border: 1px solid #7C3AED;
    }

    @media print {
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 7mm; font-size: 9pt; background: white !important; }
        .no-print, .card-header button { display: none !important; }
        .attendance-table { font-size: 8pt; background: white; }
        th, td { border: 1.3px solid #333 !important; }
        .fixed-col, .fixed-col-summary, th { background: #111 !important; color: #FFD700 !important; }
        .day-header { background: #222 !important; color: #FFD700 !important; }
        .status-present, .status-leave { background: #111 !important; color: #FFD700 !important; }
        .status-late { background: #555 !important; color: #FFD700 !important; }
        .status-absent, .status-late-penalty, .status-early-leave { background: #E74C3C !important; color: white !important; }
        .status-on-mission { background: #8B5CF6 !important; color: white !important; }
        .summary-badge { background: #111 !important; color: #FFD700 !important; border: 1px solid #FFD700; }
        .summary-badge.bg-danger, .summary-badge.bg-dark { background: #E74C3C !important; color: white !important; }
        .summary-badge.bg-mission { background: #8B5CF6 !important; color: white !important; }
        @page { size: A4 landscape; margin: 7mm; }
    }

    /* إضافات المودال والطباعة الفردية */
    .text-gold { color: #FFD700 !important; }
    .text-purple { color: #8B5CF6 !important; }
    .bg-purple { background-color: #8B5CF6 !important; color: white !important; }
    #printEmployeeSection { display: none; }
    @media print {
        body * { visibility: hidden; }
        #printEmployeeSection, #printEmployeeSection * { visibility: visible; }
        #printEmployeeSection { position: absolute; left: 0; top: 0; width: 100%; background: white; }
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar-alt fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">التقرير الشهري للحضور والانصراف</h4>
                            <p class="mb-0 small opacity-75">عرض تفصيلي لجميع أيام الشهر</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-light btn-sm shadow-sm" onclick="printReport()">
                            <i class="fas fa-print me-1"></i> طباعة التقرير
                        </button>
                        <button class="btn btn-success btn-sm shadow-sm" onclick="exportToExcel()">
                            <i class="fas fa-file-excel me-1"></i> تصدير إكسيل
                        </button>
                    </div>
                </div>

                <div class="card-body" id="container">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">المشروع</label>
                            <select class="form-select select2" id="projectSelect">
                                <option value="">اختر المشروع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">القسم</label>
                            <select class="form-select" id="departmentSelect" disabled>
                                <option value="">اختر القسم</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">الشهر</label>
                            <input type="month" class="form-control" id="monthSelect" value="{{ date('Y-m') }}">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-sm btn-outline-info" onclick="showAllEmployees()">
                                    <i class="fas fa-users me-1"></i> جميع الموظفين
                                </button>
                                <button class="btn btn-sm btn-outline-warning" onclick="showEmployeesWithLate()">
                                    <i class="fas fa-clock me-1"></i> المتأخرين
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="showEmployeesWithAbsence()">
                                    <i class="fas fa-times me-1"></i> الغائبين
                                </button>
                                <button class="btn btn-sm btn-outline-success" onclick="showEmployeesWithPerfect()">
                                    <i class="fas fa-star me-1"></i> الحضور المثالي
                                </button>
                                <button class="btn btn-sm btn-outline-purple" onclick="showEmployeesWithMission()" style="color:#8B5CF6; border-color:#8B5CF6;">
                                    <i class="fas fa-rocket me-1"></i> مهمة بالخارج
                                </button>
                                <div class="ms-auto position-relative">
                                    <input type="text" id="employeeSearch" class="form-control form-control-sm"
                                           placeholder="ابحث بالاسم أو رقم الوظيفي..." style="width: 280px; padding-right: 35px;">
                                    <i class="fas fa-search position-absolute" style="top: 50%; right: 10px; transform: translateY(-50%); color: #6c757d; pointer-events: none;"></i>
                                    <button type="button" id="clearSearch" class="btn btn-sm position-absolute"
                                            style="top: 50%; left: 10px; transform: translateY(-50%); display: none; padding: 0 6px; z-index: 5;"
                                            onclick="$('#employeeSearch').val('').trigger('keyup'); $(this).hide();">
                                        <i class="fas fa-times text-muted"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="attendance-container">
                        <div class="attendance-table-wrapper">
                            <div id="loadingSpinner" class="text-center py-5">
                                <div class="spinner-border text-primary"></div>
                                <p class="mt-2">جار تحميل التقرير...</p>
                            </div>
                            <div id="reportTable" style="display:none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- مودال تفاصيل الموظف الشهرية -->
<div class="modal fade" id="employeeDetailsModal" tabindex="-1" dir="rtl">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-gold">
                <h5 class="modal-title fw-bold" id="modalEmployeeName">تفاصيل الحضور الشهري</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-gold"></div>
                    <p class="mt-3">جاري تحميل البيانات...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-success" onclick="printEmployeeReport()">
                    <i class="fas fa-print"></i> طباعة التقرير
                </button>
            </div>
        </div>
    </div>
</div>

<!-- حاوية الطباعة الفردية المخفية -->
<div id="printEmployeeSection"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- مكتبة SheetJS للإكسيل (يدعم العربي + RTL + تنسيق احترافي) -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
// ==================== نظام الكاش لمدة ساعة ====================
const CACHE_KEY = 'monthly_attendance_filters';
const CACHE_DURATION = 60 * 60 * 1000; // ساعة واحدة

function saveFiltersToCache() {
    const filters = {
        projectId: $('#projectSelect').val(),
        departmentId: $('#departmentSelect').val(),
        month: $('#monthSelect').val(),
        timestamp: new Date().getTime()
    };
    localStorage.setItem(CACHE_KEY, JSON.stringify(filters));
}

function loadFiltersFromCache() {
    const cached = localStorage.getItem(CACHE_KEY);
    if (!cached) return null;
    const filters = JSON.parse(cached);
    const now = new Date().getTime();
    if (now - filters.timestamp > CACHE_DURATION) {
        localStorage.removeItem(CACHE_KEY);
        return null;
    }
    return filters;
}

function applyCachedFilters() {
    const filters = loadFiltersFromCache();
    if (!filters) return;
    if (filters.projectId) $('#projectSelect').val(filters.projectId).trigger('change');
    if (filters.month) $('#monthSelect').val(filters.month);
}

$('#projectSelect, #departmentSelect, #monthSelect').on('change', function() {
    saveFiltersToCache();
    loadMonthlyReport();
});

$(document).ready(function() {
    $('#projectSelect').select2({
        placeholder: "اختر المشروع",
        allowClear: true,
        dir: 'rtl'
    });

    applyCachedFilters();

    if (!loadFiltersFromCache()) {
        setTimeout(loadMonthlyReport, 500);
    }

    $('#projectSelect').on('change', function() {
        const projectId = $(this).val();
        if (projectId) {
            loadDepartments(projectId);
        } else {
            $('#departmentSelect').prop('disabled', true).html('<option value="">اختر القسم</option>');
        }
    });

    $('#projectSelect, #departmentSelect, #monthSelect').on('change', function() {
        loadMonthlyReport();
    });

    setTimeout(loadMonthlyReport, 500);
});

function loadDepartments(projectId) {
    $.ajax({
        url: '{{ url('/api/departments-by-project') }}/' + projectId,
        method: 'GET',
        beforeSend: function() {
            $('#departmentSelect').html('<option value="">جار التحميل...</option>');
        },
        success: function(response) {
            let options = '<option value="">الكل</option>';
            if (response && Array.isArray(response)) {
                response.forEach(function(dept) {
                    options += '<option value="' + dept.id + '">' + dept.name + '</option>';
                });
            }
            $('#departmentSelect').html(options).prop('disabled', false);
        },
        error: function() {
            $('#departmentSelect').html('<option value="">الكل</option>').prop('disabled', false);
        }
    });
}

function loadMonthlyReport() {
    const projectId = $('#projectSelect').val();
    const departmentId = $('#departmentSelect').val();
    const month = $('#monthSelect').val();

    if (!projectId) {
        $('#reportTable').hide();
        $('#loadingSpinner').html('<div class="alert alert-info text-center p-4">يرجى اختيار مشروع أولاً لعرض التقرير</div>').show();
        return;
    }

    $('#loadingSpinner').show();
    $('#reportTable').hide();

    $.ajax({
        url: '{{ url('/attendance/monthly-report-data') }}',
        method: 'GET',
        data: {
            project_id: projectId,
            department_id: departmentId,
            month: month
        },
        success: function(response) {
            if (response && response.success) {
                renderMonthlyReport(response);
            } else {
                $('#loadingSpinner').html('<div class="alert alert-warning text-center p-4">لا توجد بيانات لعرضها</div>');
            }
        },
        error: function() {
            $('#loadingSpinner').html('<div class="alert alert-danger text-center p-4">خطأ في تحميل البيانات</div>');
        }
    });
}

function renderMonthlyReport(data) {
    $('#loadingSpinner').hide();
    $('#reportTable').show().empty();
    if (!data || !data.employees || !Array.isArray(data.employees)) {
        $('#reportTable').html('<div class="alert alert-warning text-center p-4">لا توجد بيانات لعرضها</div>');
        return;
    }

    const daysInMonth = data.days_in_month || 31;
    const monthDays = Array.from({length: daysInMonth}, (_, i) => i + 1);
    const selectedYear = data.selected_year || new Date().getFullYear();
    const selectedMonth = data.selected_month || new Date().getMonth() + 1;

    let colgroupHTML = '<colgroup><col class="name-col">';
    for (let i = 0; i < daysInMonth; i++) {
        colgroupHTML += '<col class="day-col">';
    }
    colgroupHTML += '<col class="summary-col"></colgroup>';

    let tableHTML = '<table class="attendance-table">' + colgroupHTML +
        '<thead><tr><th class="fixed-col">' +
        '<div class="fw-bold" style="font-size: 12px;">اسم الموظف</div>' +
        '<div class="text-muted small">القسم</div>' +
        '</th>';

    monthDays.forEach(function(day) {
        const dateStr = selectedYear + '-' + String(selectedMonth).padStart(2, '0') + '-' + String(day).padStart(2, '0');
        const dateObj = new Date(dateStr);
        const dayName = dateObj.toLocaleDateString('en-US', { weekday: 'short' });
        tableHTML += '<th class="day-header" title="' + dayName + ' ' + day + '">' +
            '<div class="fw-bold">' + day + '</div>' +
            '<div class="text-muted small">' + dayName + '</div>' +
            '</th>';
    });

    tableHTML += '<th class="fixed-col-summary">' +
        '<div class="fw-bold">الملخص</div>' +
        '<div class="text-muted small">حاضر/متأخر/غياب<br>مهمة/خصم تأخير</div>' +
        '</th></tr></thead><tbody>';

    data.employees.forEach(function(employee) {
        const employeeId = employee.id;
        const employeeName = employee.name || 'غير معروف';
        const employeeGobNumber = employee.job_number || employee.id;
        const departmentName = employee.department_name || '-';

        let rowHTML = '<tr class="employee-row" data-employee-id="' + employeeId + '">' +
            '<td class="fixed-col" onclick="showEmployeeDetails(' + employeeId + ', \'' + employeeName.replace(/'/g, "\\'") + '\', \'' + departmentName.replace(/'/g, "\\'") + '\')">' +
            '<div class="fw-bold" style="font-size: 14px;">' + employeeName + '</div>' +
            '<div class="text-muted small">' +
            '<div><i class="fas fa-sitemap fa-xs me-1"></i> ' + departmentName + ' - EMP-' + employeeGobNumber + '</div>' +
            '</div></td>';

        let presentCount = 0;
        let lateCount = 0;
        let absentCount = 0;
        let missionCount = 0;
        let lateDays = [];

        monthDays.forEach(function(day) {
            const dateStr = selectedYear + '-' + String(selectedMonth).padStart(2, '0') + '-' + String(day).padStart(2, '0');
            const attendance = (employee.attendances && employee.attendances[dateStr]) || {};
            const status = attendance.status || 'empty';
            let statusClass = 'status-empty';
            let statusSymbol = '';
            let tooltipText = day + ' - لا يوجد حضور';

            if (status !== 'empty') {
                const checkIn = attendance.check_in ? attendance.check_in.substring(0, 5) : '--:--';
                const checkOut = attendance.check_out ? attendance.check_out.substring(0, 5) : '--:--';
                const lateMins = attendance.late_minutes > 0 ? ` (+${attendance.late_minutes} دقيقة تأخير)` : '';
                const earlyMins = attendance.absence_minutes > 0 ? ` (-${attendance.absence_minutes} دقيقة انصراف مبكر)` : '';
                tooltipText = `${day}\nالحضور: ${checkIn}\nالانصراف: ${checkOut}`;
                if (lateMins || earlyMins) tooltipText += `\n${lateMins}${earlyMins}`;
                if (attendance.notes) tooltipText += `\nملاحظة: ${attendance.notes}`;
                if (status === 'absent') tooltipText = `${day} - غائب`;
                if (status === 'leave') tooltipText = `${day} - إجازة`;
                if (status === 'early_leave') tooltipText = `${day} - انصراف مبكر`;
                if (status === 'on_mission') tooltipText = `${day} - 🚀 مهمة بالخارج`;
            }

            switch(status) {
                case 'present': statusClass = 'status-present'; statusSymbol = '✓'; presentCount++; break;
                case 'late': statusClass = 'status-late'; statusSymbol = '⏰'; lateCount++; lateDays.push(day); break;
                case 'absent': statusClass = 'status-absent'; statusSymbol = '❌'; absentCount++; break;
                case 'early_leave': statusClass = 'status-early-leave'; statusSymbol = '🡆🡆'; break;
                case 'leave': statusClass = 'status-leave'; statusSymbol = '✈'; break;
                case 'on_mission': statusClass = 'status-on-mission'; statusSymbol = '🚀'; missionCount++; break;
            }
            if (status === 'late' && lateDays.length % 3 === 0) {
                statusClass = 'status-late-penalty';
            }

            rowHTML += `<td class="day-cell ${statusClass}"
                            title="${tooltipText.replace(/\n/g, '\n')}"
                            data-check-in="${attendance.check_in || ''}"
                            data-check-out="${attendance.check_out || ''}"
                            data-late="${attendance.late_minutes || 0}"
                            data-absence="${attendance.absence_minutes || 0}"
                            data-notes="${(attendance.notes || '').replace(/"/g, '&quot;')}"
                            onclick="handleDayClick(${employeeId}, '${dateStr}', '${employeeName.replace(/'/g, "\\'")}', '${status}', this)">
                ${statusSymbol}
            </td>`;
        });

        const penaltyCount = Math.floor(lateCount / 3);
        rowHTML += '<td class="fixed-col-summary text-center">' +
            '<div>' +
                '<span class="summary-badge bg-success">حاضر ' + presentCount + '</span> ' +
                '<span class="summary-badge bg-warning">متأخر ' + lateCount + '</span>' +
            '</div>' +
            '<div>' +
                '<span class="summary-badge bg-danger">غياب ' + absentCount + '</span> ' +
                '<span class="summary-badge bg-mission">🚀 مهمة ' + missionCount + '</span> ' +
                '<span class="summary-badge bg-dark">خصم ' + penaltyCount + '</span>' +
            '</div>' +
            '</td></tr>';

        tableHTML += rowHTML;
    });

    tableHTML += '</tbody></table>';
    $('#reportTable').html(tableHTML);
}

function printReport() {
    const projectName = $('#projectSelect option:selected').text().trim() || 'جميع المشاريع';
    const monthValue = $('#monthSelect').val();
    const monthName = new Date(monthValue + '-01').toLocaleDateString('en-GB', { year: 'numeric', month: 'long' });
    const printDate = new Date().toLocaleDateString('en-GB');
    const year = monthValue.split('-')[0];
    const month = parseInt(monthValue.split('-')[1]);
    const daysInMonth = new Date(year, month, 0).getDate();

    const $table = $('#reportTable table').clone();
    $table.find('*').removeAttr('onclick style id');
    const tableHTML = $table[0].outerHTML;

    let colgroupHTML = '<colgroup><col class="name-col">';
    for (let i = 0; i < daysInMonth; i++) {
        colgroupHTML += '<col class="day-col">';
    }
    colgroupHTML += '<col class="summary-col"></colgroup>';

    const printHTML = `<!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="utf-8">
        <title>تقرير الحضور الشهري - ${monthName}</title>
        <style>
            body { margin: 7mm; font-family: Arial, sans-serif; direction: rtl; font-size: 9pt; }
            .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 15px; }
            .company { font-size: 24pt; font-weight: bold; color: #2c5282; }
            .company-logo { max-height: 70px; margin-bottom: 6px; }
            .title { font-size: 18pt; font-weight: bold; margin: 10px 0; }
            .info { display: flex; justify-content: space-around; margin: 15px 0; font-weight: bold; font-size: 11pt; }
            table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-top: 10px; font-size: 9pt; }
            th, td { border: 1.4px solid #000; padding: 5px 3px; text-align: center; vertical-align: middle; }
            th { background: #f0f4f8 !important; color: #000 !important; border: 1.4px solid #000 !important; }
            col.name-col, col.summary-col { width: 15% !important; }
            col.day-col { width: ${ (70 / daysInMonth).toFixed(4) }% !important; }
            td:nth-child(1), th:nth-child(1) { width: 15% !important; background: #f0f4f8 !important; text-align: right !important; padding-right: 12px !important; }
            td:last-child, th:last-child { width: 15% !important; background: #f0f4f8 !important; font-size: 7.5pt !important; }
            .status-present { background: #48bb78 !important; color: white !important; }
            .status-late { background: #ed8936 !important; color: white !important; }
            .status-late-penalty { background: #d63939 !important; color: white !important; }
            .status-absent { background: #f56565 !important; color: white !important; }
            .status-early-leave { background: #4299e1 !important; color: white !important; }
            .status-leave { background: #9f7aea !important; color: white !important; }
            .status-on-mission { background: #8B5CF6 !important; color: white !important; }
            .fixed-col, .fixed-col-summary { background: #f0f4f8 !important; font-weight: bold; }
            .summary-badge { display: inline-block; margin: 1px 2px; padding: 2px; width: auto; min-width: 40px; border-radius: 4px; font-weight: bold; }
            .summary-badge.bg-mission { background: #8B5CF6 !important; color: white !important; }
            @page { size: A4 landscape; margin: 7mm; }
            @media print { * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; } }
        </style>
    </head>
    <body>
        <div class="header">
            <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
            <div class="company">{{ config('app.company_name', 'الشركة') }}</div>
            <div class="title">تقرير الحضور والانصراف الشهري</div>
            <div class="info">
                <div>المشروع: ${projectName}</div>
                <div>الشهر: ${monthName}</div>
                <div>تاريخ الطباعة: ${printDate}</div>
            </div>
        </div>
        <table>${colgroupHTML + tableHTML}</table>
        <div style="margin-top: 25px; text-align: center; border-top: 1px solid #000; padding-top: 10px;">
            إعداد: إدارة الموارد البشرية © ${new Date().getFullYear()}
        </div>
    </body></html>`;

    const printWin = window.open('', '_blank');
    printWin.document.write(printHTML);
    printWin.document.close();
    printWin.onload = function() {
        setTimeout(function() {
            printWin.focus();
            printWin.print();
        }, 900);
    };
}

function handleDayClick(employeeId, dateStr, employeeName, status, element) {
    const $el = $(element);
    const checkIn = $el.data('check-in') ? $el.data('check-in').substring(0, 5) : '--:--';
    const checkOut = $el.data('check-out') ? $el.data('check-out').substring(0, 5) : '--:--';
    const late = $el.data('late');
    const absence = $el.data('absence');
    const notes = $el.data('notes') || 'لا توجد ملاحظات';
    let statusText = '';
    let statusColor = '#dc3545';
    switch(status) {
        case 'present': statusText = 'حاضر'; statusColor = '#28a745'; break;
        case 'late': statusText = 'متأخر'; statusColor = '#fd7e14'; break;
        case 'absent': statusText = 'غائب'; statusColor = '#dc3545'; break;
        case 'early_leave': statusText = 'انصراف مبكر'; statusColor = '#0d6efd'; break;
        case 'leave': statusText = 'إجازة'; statusColor = '#9f7aea'; break;
        case 'on_mission': statusText = '🚀 مهمة بالخارج'; statusColor = '#8B5CF6'; break;
        default: statusText = 'غير محدد';
    }
    let details = `<strong>${employeeName}</strong><br>`;
    details += `<strong>التاريخ:</strong> ${dateStr}<br>`;
    details += `<strong>الحالة:</strong> <span style="color:${statusColor}">${statusText}</span><br><br>`;
    details += `<strong>وقت الحضور:</strong> ${checkIn}<br>`;
    details += `<strong>وقت الانصراف:</strong> ${checkOut}<br>`;
    if (late > 0) details += `<strong style="color:#d63939">التأخير:</strong> ${late} دقيقة<br>`;
    if (absence > 0) details += `<strong style="color:#0d6efd">الانصراف المبكر:</strong> ${absence} دقيقة<br>`;
    if (status === 'on_mission') details += `<br><strong style="color:#8B5CF6">📌 ملاحظة:</strong> اليوم كان مهمة بالخارج<br>`;
    details += `<br><strong>ملاحظات:</strong> ${notes}`;

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'تفاصيل الحضور',
            html: details,
            icon: status === 'present' ? 'success' : status === 'late' ? 'warning' : status === 'on_mission' ? 'info' : 'error',
            confirmButtonText: 'تم',
            width: '400px'
        });
    } else {
        alert(details.replace(/<br>/g, "\n").replace(/<[^>]*>/g, ''));
    }
}

function showEmployeeDetails(employeeId, employeeName, departmentName) {
    const month = $('#monthSelect').val();
    if (!month) {
        alert('يرجى اختيار الشهر أولاً');
        return;
    }

    const modal = new bootstrap.Modal(document.getElementById('employeeDetailsModal'));
    $('#modalEmployeeName').text(`تفاصيل حضور: ${employeeName} - ${departmentName}`);
    $('#modalBody').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-gold"></div>
            <p class="mt-3">جاري تحميل بيانات الموظف...</p>
        </div>
    `);
    modal.show();

    $.ajax({
        url: `{{ url('/attendance/employee-monthly-details') }}/${employeeId}`,
        method: 'GET',
        data: { month: month },
        success: function(res) {
            if (!res.success) {
                $('#modalBody').html('<div class="alert alert-danger text-center">فشل في تحميل البيانات</div>');
                return;
            }

            const emp = res.employee;
            const summary = res.summary;
            const details = res.details;

            let rows = '';
            details.forEach(d => {
                let badge = '';
                if (!d.status) badge = '<span class="badge bg-secondary">غير محدد</span>';
                else if (d.status === 'present') badge = '<span class="badge bg-success">حاضر</span>';
                else if (d.status === 'late') badge = `<span class="badge bg-warning text-dark">متأخر ${d.late_minutes}د</span>`;
                else if (d.status === 'absent') badge = '<span class="badge bg-danger">غائب</span>';
                else if (d.status === 'leave') badge = '<span class="badge bg-info text-dark">إجازة</span>';
                else if (d.status === 'early_leave') badge = '<span class="badge bg-primary text-white">انصراف مبكر</span>';
                else if (d.status === 'on_mission') badge = '<span class="badge bg-purple">🚀 مهمة بالخارج</span>';

                rows += `
                    <tr>
                        <td>${d.date_formatted}</td>
                        <td>${d.day_name}</td>
                        <td>${d.check_in || '--:--'}</td>
                        <td>${d.check_out || '--:--'}</td>
                        <td>${badge}</td>
                        <td class="text-end small">${d.notes || '-'}</td>
                    </tr>`;
            });

            $('#modalBody').html(`
                <div class="row mb-3 text-center g-3">
                    <div class="col"><strong>الكود:</strong> ${emp.employee_code}</div>
                    <div class="col"><strong>المشروع:</strong> ${emp.project_name}</div>
                    <div class="col"><strong>القسم:</strong> ${emp.department_name}</div>
                </div>
                <h6 class="text-gold fw-bold border-bottom pb-2 text-center mb-4">ملخص الشهر</h6>
                <div class="row text-center g-3 mb-4">
                    <div class="col border p-3 bg-light"><strong class="text-success">${summary.present}</strong><br>حضور</div>
                    <div class="col border p-3 bg-light"><strong class="text-warning">${summary.late}</strong><br>تأخير</div>
                    <div class="col border p-3 bg-light"><strong class="text-danger">${summary.absent}</strong><br>غياب</div>
                    <div class="col border p-3 bg-light"><strong class="text-info">${summary.leave}</strong><br>إجازة</div>
                    <div class="col border p-3 bg-light"><strong class="text-purple">${summary.on_mission || 0}</strong><br>🚀 مهمة</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="bg-dark text-gold">
                            <tr><th>التاريخ</th><th>اليوم</th><th>الحضور</th><th>الانصراف</th><th>الحالة</th><th>ملاحظات</th></tr>
                        </thead>
                        <tbody>${rows}</tbody>
                    </table>
                </div>
            `);

            generatePrintableReport(employeeName, departmentName, emp, summary, details, month);
        },
        error: function() {
            $('#modalBody').html('<div class="alert alert-danger text-center">حدث خطأ في تحميل البيانات</div>');
        }
    });
}

function generatePrintableReport(name, dept, emp, summary, details, month) {
    const monthName = new Date(month + '-01').toLocaleDateString('ar-EG', { month: 'long', year: 'numeric' });
    let rows = '';
    details.forEach(d => {
        const status = !d.status ? 'غير محدد' :
                       d.status === 'present' ? 'حاضر' :
                       d.status === 'late' ? `متأخر ${d.late_minutes}د` :
                       d.status === 'absent' ? 'غائب' :
                       d.status === 'leave' ? 'إجازة' :
                       d.status === 'early_leave' ? 'انصراف مبكر' :
                       d.status === 'on_mission' ? '🚀 مهمة بالخارج' : 'غير معروف';
        rows += `<tr><td>${d.date_formatted}</td><td>${d.day_name}</td><td>${d.check_in || '--:--'}</td><td>${d.check_out || '--:--'}</td><td>${status}</td></tr>`;
    });

    const html = `<!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="utf-8">
        <title>تقرير حضور ${name}</title>
        <style>
            body{font-family:Arial,sans-serif;margin:20mm;font-size:12pt;line-height:1.6;}
            .header{text-align:center;border-bottom:3px solid #FFD700;padding-bottom:15px;margin-bottom:20px;}
            .company{font-size:22pt;font-weight:bold;color:#1a1a1a;}
            .title{font-size:16pt;margin:10px 0;}
            table{width:100%;border-collapse:collapse;margin:20px 0;font-size:11pt;}
            th,td{border:1px solid #000;padding:8px;text-align:center;}
            th{background:#111;color:#FFD700;}
            .info{background:#f8f9fa;padding:12px;border-radius:8px;margin:15px 0;}
            .summary{display:flex;justify-content:space-around;margin:20px 0;font-weight:bold;flex-wrap:wrap;}
            .summary div{padding:10px;background:#f0f0f0;border-radius:8px;min-width:80px;margin:4px;}
            .summary div.mission { background: #8B5CF6; color: white; }
            @page{size:A4 portrait;margin:10mm;}
            @media print{body{-webkit-print-color-adjust:exact;}}
        </style>
    </head>
    <body>
        <div class="header">
            <h1 class="company">{{ config('app.company_name', 'الشركة') }}</h1>
            <div class="title">تقرير الحضور والانصراف الشهري</div>
        </div>
        <div class="info">
            <strong>الاسم:</strong> ${name} | 
            <strong>القسم:</strong> ${dept} | 
            <strong>المشروع:</strong> ${emp.project_name} | 
            <strong>الشهر:</strong> ${monthName}
        </div>
        <div class="summary">
            <div>حضور: <span style="color:green">${summary.present}</span></div>
            <div>تأخير: <span style="color:#e67e22">${summary.late}</span></div>
            <div>غياب: <span style="color:red">${summary.absent}</span></div>
            <div>إجازة: <span style="color:blue">${summary.leave}</span></div>
            <div class="mission">🚀 مهمة: ${summary.on_mission || 0}</div>
        </div>
        <table>
            <thead><tr><th>التاريخ</th><th>اليوم</th><th>الحضور</th><th>الانصراف</th><th>الحالة</th></tr></thead>
            <tbody>${rows}</tbody>
        </table>
        <div style="margin-top:50px;text-align:left;">
            التوقيع: ____________________<br>
            إدارة الموارد البشرية
        </div>
    </body>
    </html>`;

    $('#printEmployeeSection').html(html);
}

function printEmployeeReport() {
    const win = window.open('', '_blank');
    win.document.write($('#printEmployeeSection').html());
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); win.close(); }, 500);
}

// فلاتر البحث والعرض
let currentFilter = 'all';

function applyCurrentFilter() {
    const searchTerm = $('#employeeSearch').val().toLowerCase().trim();
    $('.employee-row').each(function() {
        const $row = $(this);
        const name = $row.find('.fixed-col .fw-bold').text().toLowerCase();
        const info = $row.find('.fixed-col small').text().toLowerCase();
        const matchesSearch = searchTerm === '' || name.includes(searchTerm) || info.includes(searchTerm);

        let shouldShow = false;
        if (currentFilter === 'all') {
            shouldShow = matchesSearch;
        } else if (currentFilter === 'late') {
            const lateCount = parseInt($row.find('.bg-warning.summary-badge').text().match(/\d+/)?.[0] || 0);
            shouldShow = matchesSearch && lateCount > 0;
        } else if (currentFilter === 'absent') {
            const absentCount = parseInt($row.find('.bg-danger.summary-badge').text().match(/\d+/)?.[0] || 0);
            shouldShow = matchesSearch && absentCount > 0;
        } else if (currentFilter === 'perfect') {
            const lateCount = parseInt($row.find('.bg-warning.summary-badge').text().match(/\d+/)?.[0] || 0);
            const absentCount = parseInt($row.find('.bg-danger.summary-badge').text().match(/\d+/)?.[0] || 0);
            shouldShow = matchesSearch && lateCount === 0 && absentCount === 0;
        } else if (currentFilter === 'mission') {
            const missionCount = parseInt($row.find('.bg-mission.summary-badge').text().match(/\d+/)?.[0] || 0);
            shouldShow = matchesSearch && missionCount > 0;
        }
        $row.toggle(shouldShow);
    });
}

$('#employeeSearch').on('input', function() {
    const hasText = $(this).val().trim().length > 0;
    $('#clearSearch').toggle(hasText);
    applyCurrentFilter();
});

function showAllEmployees() {
    currentFilter = 'all';
    $('#employeeSearch').val('');
    $('#clearSearch').hide();
    applyCurrentFilter();
}

function showEmployeesWithLate() {
    currentFilter = 'late';
    applyCurrentFilter();
}

function showEmployeesWithAbsence() {
    currentFilter = 'absent';
    applyCurrentFilter();
}

function showEmployeesWithPerfect() {
    currentFilter = 'perfect';
    applyCurrentFilter();
}

function showEmployeesWithMission() {
    currentFilter = 'mission';
    applyCurrentFilter();
}

$('#clearSearch').on('click', function() {
    $('#employeeSearch').val('').focus();
    $(this).hide();
    applyCurrentFilter();
});

function exportToExcel() {
    const projectName = $('#projectSelect option:selected').text().trim() || 'جميع المشاريع';
    const monthValue = $('#monthSelect').val();
    if (!monthValue) return alert('يرجى اختيار الشهر أولاً');

    const table = document.querySelector('#reportTable table');
    if (!table) return alert('لا توجد بيانات للتصدير');

    const monthName = new Date(monthValue + '-01').toLocaleDateString('ar-EG', { month: 'long', year: 'numeric' });
    const exportDate = new Date().toLocaleDateString('ar-EG');

    const allRows = [];
    
    const theadRows = table.querySelectorAll('thead tr');
    theadRows.forEach(row => {
        const cells = [];
        row.querySelectorAll('th').forEach(th => {
            let text = th.innerText.trim();
            text = text.replace(/\s+/g, ' ').replace('القسم', '').trim();
            cells.push(text);
        });
        allRows.push(cells);
    });

    const tbodyRows = table.querySelectorAll('tbody tr');
    tbodyRows.forEach(row => {
        const cells = [];
        row.querySelectorAll('td').forEach((td, idx) => {
            if (idx === 0) {
                cells.push(td.querySelector('.fw-bold')?.innerText.trim() || '');
            } else if (td.classList.contains('fixed-col-summary')) {
                cells.push(td.innerText.replace(/\s+/g, ' ').trim());
            } else {
                const symbol = td.innerText.trim();
                let status = '';
                if (symbol === '✓') status = 'حاضر';
                else if (symbol === '⏰') status = 'متأخر';
                else if (symbol === '❌') status = 'غائب';
                else if (symbol === '✈') status = 'إجازة';
                else if (symbol === '🡆🡆') status = 'انصراف مبكر';
                else if (symbol === '🚀') status = '🚀 مهمة بالخارج';
                else status = symbol || '—';
                cells.push(status);
            }
        });
        allRows.push(cells);
    });

    const titleRow = [`تقرير الحضور والانصراف الشهري - ${projectName} - ${monthName}`];
    const dateRow = [`تاريخ التصدير: ${exportDate}`];
    const finalData = [titleRow, dateRow, [], allRows[0]];
    allRows.slice(1).forEach(row => finalData.push(row));

    const ws = XLSX.utils.aoa_to_sheet(finalData);

    const totalCols = allRows[0].length;
    ws['!merges'] = [
        { s: { r: 0, c: 0 }, e: { r: 0, c: totalCols - 1 } },
        { s: { r: 1, c: 0 }, e: { r: 1, c: totalCols - 1 } }
    ];

    ws['A1'].s = { font: { bold: true, sz: 16, color: { rgb: "FFD700" } }, alignment: { horizontal: "center" } };
    ws['A2'].s = { font: { bold: true, sz: 12 }, alignment: { horizontal: "center" } };

    for (let c = 0; c < totalCols; c++) {
        const cell = XLSX.utils.encode_cell({ r: 3, c: c });
        if (ws[cell]) {
            ws[cell].s = {
                font: { bold: true, color: { rgb: "FFFFFF" } },
                fill: { fgColor: { rgb: "1a1a1a" } },
                alignment: { horizontal: "center" }
            };
        }
    }

    ws['!rtl'] = true;

    const colWidths = Array(totalCols).fill({ wch: 10 });
    colWidths[0] = { wch: 28 };
    colWidths[totalCols - 1] = { wch: 30 };
    ws['!cols'] = colWidths;

    ws['!rows'] = [{ hpt: 40 }, { hpt: 25 }, { hpt: 20 }, { hpt: 35 }];

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "الحضور الشهري");

    const safeName = projectName.replace(/[\/\\|*?"<>;:]/g, '_');
    const fileName = `تقرير_الحضور_${safeName}_${monthValue}.xlsx`;

    XLSX.writeFile(wb, fileName);
}
</script>
@endsection