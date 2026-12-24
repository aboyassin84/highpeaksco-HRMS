@extends('layouts.app')

@section('title', 'تقرير بيانات الموظفين')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center py-3">
            <h4 class="mb-0" id="reportTitle">📊 تقرير بينات الموظفين</h4>
        </div>
        <div class="card-body p-4" id="container">
            
            @include('partials.alerts')
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <select id="statusFilter" class="form-select" style="width: 380px;">
                        <option value="active_all" selected>نشط الكل (عادي + VIP + مستثنى)</option>
                        <option value="inactive_all">غير نشط الكل (عادي + VIP + مستثنى)</option>
                        <option value="active_normal_vip">نشط (عادي + VIP)</option>
                        <option value="vip">فقط VIP نشط</option>
                        <option value="excluded">فقط مستثنى</option>
                    </select>
                    <select id="projectFilter" class="form-select" style="width: 380px;">
                        <option value="all" selected>كل المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->name }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                    <button onclick="if(typeof window.printTable === 'function') window.printTable(); else console.error('الطباعة غير جاهزة');" class="btn btn-secondary">
                        🖨️ طباعة التقرير
                    </button>
                </div>
            </div>
        @can('عرض المرتبات')
            <div class="alert alert-info text-center mb-3" style="font-size: 1.1rem;">
                <strong>إجمالي الرواتب:</strong><br>
                💵 <strong id="totalUSD">0.00</strong> دولار |
                💡 <strong id="totalLYD">0.00</strong> دينار
            </div>
        @endcan
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped text-center align-middle" id="employeesTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">الاسم</th>
                            <th class="text-center">المشروع</th>
                            <th class="text-center">القسم</th>
                            <th class="text-center">الوظيفة</th>
                            <th class="text-center">العنوان</th>
                            <th class="text-center">الجنسية</th>
                            <th class="text-center">كود الموظف بالبصمة</th>
                            @can('عرض المرتبات')
                            <th class="text-center">الراتب الأساسي</th>
                            @endcan
                            <th class="text-center">تاريخ التعيين</th>
                            <th class="text-center last-work-day">آخر يوم عمل</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($employees as $employee)
                            <tr data-status="{{ $employee->is_active ? 'active' : 'inactive' }}"
                               data-type="{{ match($employee->employee_type) {
                                   'vip' => 'vip',
                                   'excluded' => 'excluded',
                                   default => 'regular',
                               } }}"
                                data-project="{{ $employee->project->name ?? 'بدون مشروع' }}"
                                data-salary="{{ $employee->base_salary }}"
                                data-job="{{ $employee->job_title }}"
                                data-address="{{ $employee->address }}"
                                data-nationality="{{ $employee->nationality }}"
                                data-currency="{{ $employee->currency }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->project->name ?? '-' }}</td>
                                <td>{{ $employee->department->name ?? '-' }}</td>
                                <td>{{ $employee->job_title ?? '-' }}</td>
                                <td>{{ $employee->address ?? '-' }}</td>
                                <td>{{ $employee->nationality ?? '-' }}</td>
                                <td>{{ $employee->id ? 'EMP-' . $employee->id : '-' }}</td>
                                @can('عرض المرتبات')
                                <td>
    @if($employee->salary_hidden)
        <span class="salary-blurred">
            {{ $employee->hidden_dots }}
        </span>
    @else
        {{ number_format($employee->base_salary) }} {{ $employee->currency }}
    @endif
</td>
                                @endcan
                                <td>{{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('y-m-d') : '-' }}</td>
                                <td class="last-work-day">
                                    {{ $employee->last_attendance_date ? \Carbon\Carbon::parse($employee->last_attendance_date)->format('y-m-d') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<script>
    $(document).ready(function () {
        let table;
        let isDataTableInitialized = false;

        /**
         * تحديث إجماليات الرواتب (دولار + دينار)
         */
        function updateSalaryTotal() {
            @can('عرض المرتبات')
            if (!table || !isDataTableInitialized) return;

            let totalUSD = 0;
            let totalLYD = 0;

            table.rows({ filter: 'applied' }).every(function () {
                const row = this.node();
                const salary = parseFloat($(row).attr('data-salary')) || 0;
                const currencyRaw = $(row).attr('data-currency') || '';
                const currency = currencyRaw.trim().toLowerCase();

                if (['دولار', 'usd', '$', 'dollar'].includes(currency)) {
                    totalUSD += salary;
                } else if (['دينار', 'lyd', 'د.ع', 'dinar'].includes(currency)) {
                    totalLYD += salary;
                }
            });

            $('#totalUSD').text(numberWithCommas(totalUSD.toFixed(2)));
            $('#totalLYD').text(numberWithCommas(totalLYD.toFixed(2)));
            @endcan
        }

        /**
         * تنسيق الأرقام بفواصل آلاف
         */
        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        /**
         * تهيئة DataTable
         */
        function initializeDataTable() {
            if ($.fn.DataTable.isDataTable('#employeesTable')) {
                $('#employeesTable').DataTable().destroy();
            }

            @can('عرض المرتبات')
            const columnDefs = [
                { targets: [0], orderable: true },
                { targets: [8], orderable: true }, // عمود الراتب
                { targets: [10], visible: false } // عمود آخر يوم عمل
            ];
            @else
            const columnDefs = [
                { targets: [0], orderable: true },
                { targets: [9], visible: false } // عمود آخر يوم عمل
            ];
            @endcan

            table = $('#employeesTable').DataTable({
                "pageLength": 50,
                "language": {
                    "lengthMenu": "عرض _MENU_ بالصفحة",
                    "zeroRecords": "لا توجد سجلات متاحة",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ سجل",
                    "infoEmpty": "لا توجد سجلات متاحة",
                    "infoFiltered": "(مرشح من _MAX_ سجل كلي)",
                    "paginate": {
                        "first": "الأولى",
                        "last": "الأخيرة",
                        "next": "التالية",
                        "previous": "السابقة"
                    },
                    "search": "بحث:",
                    "loadingRecords": "جاري التحميل...",
                    "processing": "معالجة...",
                },
                "columnDefs": columnDefs,
                "drawCallback": function () {
                    var api = this.api();
                    var startIndex = api.page.info().start;
                    api.rows({ page: 'current' }).nodes().each(function (node, index) {
                        $(node).find('td:first').html(startIndex + index + 1);
                    });
                    updateSalaryTotal();
                },
                "initComplete": function() {
                    isDataTableInitialized = true;
                    updateSalaryTotal();
                }
            });
        }

        /**
         * إعادة تعيين وتطبيق الفلاتر
         */
        function applyFilters() {
            if (table && isDataTableInitialized) {
                table.draw();
            }
        }

        /**
         * الفلترة المخصصة حسب الحالة والنوع
         */
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            if (!table || !isDataTableInitialized) return true;
            
            const filter = $('#statusFilter').val();
            const project = $('#projectFilter').val();
            
            // التحقق من وجود row node
            const row = table.row(dataIndex).node();
            if (!row) return true;
            
            const rowStatus = $(row).attr('data-status');
            const rowType = $(row).attr('data-type');
            const rowProject = $(row).attr('data-project');

            let show = true;

            // الفلترة حسب نوع العرض
            switch (filter) {
                case 'active_all':
                    if (rowStatus !== 'active') show = false;
                    break;
                case 'inactive_all':
                    if (rowStatus !== 'inactive') show = false;
                    break;
                case 'active_normal_vip':
                    if (rowStatus !== 'active' || rowType === 'excluded') show = false;
                    break;
                case 'vip':
                    if (rowStatus !== 'active' || rowType !== 'vip') show = false;
                    break;
                case 'excluded':
                    if (rowType !== 'excluded') show = false;
                    break;
                default:
                    show = true;
            }

            // الفلترة حسب المشروع
            if (show && project !== 'all' && rowProject !== project) {
                show = false;
            }

            return show;
        });

        /**
         * دالة الطباعة
         */
/**
 * 🎨 دالة الطباعة - التصميم النهائي المحسّن
 */
window.printTable = function () {
    if (!table || !isDataTableInitialized) {
        console.error('الجدول غير جاهز للطباعة بعد');
        Swal.fire('خطأ', 'البيانات لا تزال قيد التحميل، يرجى المحاولة مرة أخرى', 'error');
        return;
    }

    const filter = $('#statusFilter').val();
    const project = $('#projectFilter').val();
    @can('عرض المرتبات')
    const totalUSD = $('#totalUSD').text();
    const totalLYD = $('#totalLYD').text();
    const canViewSalaries = true;
    @else
    const canViewSalaries = false;
    @endcan
    
    const isInactiveAll = (filter === 'inactive_all');

    // تحديد عنوان التقرير
    let reportTitle = '';
    switch(filter) {
        case 'active_all': reportTitle = 'تقرير الموظفين النشطين (الكل)'; break;
        case 'inactive_all': reportTitle = 'تقرير الموظفين غير النشطين (الكل)'; break;
        case 'active_normal_vip': reportTitle = 'تقرير الموظفين النشطين (عادي + VIP)'; break;
        case 'excluded': reportTitle = 'تقرير الموظفين المستثنين'; break;
        case 'vip': reportTitle = 'تقرير الموظفين VIP'; break;
        default: reportTitle = 'تقرير الموظفين';
    }

    // ⭐ التاريخ والوقت بالإنجليزية
    const now = new Date();
    const day = String(now.getDate()).padStart(2, '0');
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const year = now.getFullYear();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const printDate = `${day}/${month}/${year}`;
    const printTime = `${hours}:${minutes}`;

    // ⭐ جمع البيانات
    const rowsData = [];
    let index = 1;

    table.rows({ filter: 'applied' }).every(function () {
        const rowNode = this.node();
        const tds = $(rowNode).find('td');
        
        const emp = {
            number: index++,
            name: tds.eq(1).text().trim() || '-',
            project: tds.eq(2).text().trim() || '-',
            department: tds.eq(3).text().trim() || '-',
            job: tds.eq(4).text().trim() || '-',
            address: tds.eq(5).text().trim() || '-',
            nationality: tds.eq(6).text().trim() || '-',
            code: tds.eq(7).text().trim() || '-',
            salary: canViewSalaries ? tds.eq(8).text().trim() : null,
            hireDate: '',
            lastWorkDay: ''
        };

        const hireDateIndex = canViewSalaries ? 9 : 8;
        emp.hireDate = tds.eq(hireDateIndex).text().trim() || '-';

        if (isInactiveAll) {
            const lastWorkDayIndex = canViewSalaries ? 10 : 9;
            emp.lastWorkDay = tds.eq(lastWorkDayIndex).text().trim() || '-';
        }

        rowsData.push(emp);
    });

    // ⭐ بناء صفوف الجدول
    const rowsHtml = rowsData.map(emp => `
        <tr>
            <td class="col-number">${emp.number}</td>
            
            <td class="col-employee">
                <div class="main-text">${emp.name}</div>
                <div class="sub-text code-text">${emp.code}</div>
            </td>
            
            <td class="col-location">
                <div class="main-text">${emp.project}</div>
                <div class="sub-text">${emp.department}</div>
            </td>
            
            <td class="col-job">
                <div class="main-text">${emp.job}</div>
                <div class="sub-text">${emp.nationality}</div>
            </td>
            
            ${canViewSalaries ? `
            <td class="col-salary-address">
                <div class="salary-badge">${emp.salary}</div>
                <div class="sub-text address-text">📍 ${emp.address}</div>
            </td>
            ` : `
            <td class="col-address-only">
                <div class="sub-text">📍 ${emp.address}</div>
            </td>
            `}
            
            <td class="col-date">
                <div class="date-text">${emp.hireDate}</div>
            </td>
            
            ${isInactiveAll ? `
            <td class="col-date last-day">
                <div class="date-text">${emp.lastWorkDay}</div>
            </td>
            ` : ''}
        </tr>
    `).join('');

    // ⭐ فتح نافذة الطباعة
    const printWindow = window.open('', '_blank', 'width=1200,height=800');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
            <head>
                <meta charset="UTF-8">
                <title>${reportTitle}</title>
                <style>
                    * { box-sizing: border-box; margin: 0; padding: 0; }
                    
                    @page {
                        size: A4 landscape;
                        margin: 8mm 6mm;
                    }
                    
                    body {
                        font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
                        direction: rtl;
                        padding: 4mm;
                        background: #fff;
                        color: #2c3e50;
                        font-size: 10pt;
                    }
                    
                    /* ═══════════════════════════════════════ */
                    /* ⭐ رأس التقرير المحسّن                  */
                    /* ═══════════════════════════════════════ */
                    .report-header {
                        position: relative;
                        background: linear-gradient(135deg, #0d3b66 0%, #1a4d7a 50%, #0d3b66 100%);
                        color: white;
                        border-radius: 12px;
                        padding: 15px 20px;
                        margin-bottom: 15px;
                        box-shadow: 0 4px 12px rgba(13, 59, 102, 0.25);
                        overflow: hidden;
                    }
                    
                    /* شريط ذهبي علوي */
                    .report-header::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        height: 4px;
                        background: linear-gradient(90deg, #ffd166, #f5a623, #ffd166);
                    }
                    
                    /* شريط ذهبي سفلي */
                    .report-header::after {
                        content: '';
                        position: absolute;
                        bottom: 0;
                        left: 0;
                        right: 0;
                        height: 4px;
                        background: linear-gradient(90deg, #ffd166, #f5a623, #ffd166);
                    }
                    
                    .header-content {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 15px;
                    }
                    
                    .header-left {
                        flex-shrink: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                    
                    .header-left .logo {
                        width: 75px;
                        height: 75px;
                        border-radius: 50%;
                        background: white;
                        padding: 5px;
                        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
                        object-fit: contain;
                    }
                    
                    .header-center {
                        flex: 1;
                        text-align: center;
                        padding: 0 10px;
                    }
                    
                    .header-center .company-name {
                        font-size: 20pt;
                        font-weight: bold;
                        color: #ffd166;
                        margin-bottom: 4px;
                        letter-spacing: 0.5px;
                        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
                    }
                    
                    .header-center .report-title {
                        font-size: 14pt;
                        color: #ffffff;
                        font-weight: 600;
                        margin-bottom: 8px;
                    }
                    
                    .header-center .divider {
                        height: 2px;
                        background: linear-gradient(90deg, transparent, #ffd166, transparent);
                        margin: 8px auto;
                        width: 70%;
                    }
                    
                    .header-right {
                        flex-shrink: 0;
                        display: flex;
                        flex-direction: column;
                        gap: 6px;
                        font-size: 9pt;
                    }
                    
                    .header-info-badge {
                        background: rgba(255, 255, 255, 0.15);
                        border: 1px solid rgba(255, 209, 102, 0.4);
                        border-radius: 6px;
                        padding: 4px 10px;
                        display: flex;
                        align-items: center;
                        gap: 6px;
                        color: white;
                        font-size: 9pt;
                        white-space: nowrap;
                        backdrop-filter: blur(4px);
                    }
                    
                    .header-info-badge .info-icon {
                        color: #ffd166;
                        font-weight: bold;
                    }
                    
                    .header-info-badge .info-value {
                        font-family: 'Courier New', monospace;
                        font-weight: bold;
                        color: #ffffff;
                        direction: ltr;
                    }
                    
                    /* ═══════════════════════════════════════ */
                    /* إجماليات الرواتب */
                    /* ═══════════════════════════════════════ */
                    .totals-box {
                        background: linear-gradient(135deg, #f0f7ff 0%, #e8f4f8 100%);
                        border: 2px solid #0d3b66;
                        border-radius: 10px;
                        padding: 10px 15px;
                        margin-bottom: 12px;
                        text-align: center;
                        page-break-inside: avoid;
                        box-shadow: 0 3px 8px rgba(13, 59, 102, 0.1);
                    }
                    
                    .totals-box h3 {
                        color: #0d3b66;
                        font-size: 12pt;
                        margin-bottom: 8px;
                        font-weight: bold;
                    }
                    
                    .totals-row {
                        display: flex;
                        justify-content: center;
                        gap: 25px;
                        flex-wrap: wrap;
                    }
                    
                    .totals-item {
                        padding: 6px 20px;
                        border-radius: 20px;
                        font-size: 11pt;
                        font-weight: bold;
                        color: white;
                    }
                    
                    .totals-item.usd {
                        background: linear-gradient(135deg, #28a745, #1e7e34);
                        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.4);
                    }
                    
                    .totals-item.lyd {
                        background: linear-gradient(135deg, #0d6efd, #0a58ca);
                        box-shadow: 0 2px 8px rgba(13, 110, 253, 0.4);
                    }
                    
                    /* ═══════════════════════════════════════ */
                    /* الجدول الرئيسي */
                    /* ═══════════════════════════════════════ */
                    .employees-table {
                        width: 100%;
                        border-collapse: collapse;
                        font-size: 9.5pt;
                        page-break-inside: auto;
                        border-radius: 8px;
                        overflow: hidden;
                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                    }
                    
                    .employees-table thead {
                        display: table-header-group;
                    }
                    
                    .employees-table thead th {
                        background: linear-gradient(135deg, #0d3b66 0%, #1a4d7a 100%);
                        color: white;
                        padding: 10px 6px;
                        text-align: center;
                        font-weight: bold;
                        font-size: 10pt;
                        border: 1px solid #0a2a4a;
                        letter-spacing: 0.3px;
                        position: relative;
                    }
                    
                    .employees-table tbody tr {
                        page-break-inside: avoid;
                        border-bottom: 1px solid #d0dae5;
                    }
                    
                    .employees-table tbody tr:nth-child(even) {
                        background: #f8fafc;
                    }
                    
                    .employees-table tbody tr:nth-child(odd) {
                        background: #ffffff;
                    }
                    
                    .employees-table td {
                        padding: 7px 8px;
                        vertical-align: middle;
                        border: 1px solid #d0dae5;
                        text-align: center;
                    }
                    
                    /* ═══════════════════════════════════════ */
                    /* تنسيقات الأعمدة */
                    /* ═══════════════════════════════════════ */
                    
                    /* # */
                    .col-number {
                        width: 35px;
                        font-weight: bold;
                        color: #0d3b66;
                        background: #f0f4f8 !important;
                        font-size: 10pt;
                        font-family: 'Courier New', monospace;
                    }
                    
                    /* الموظف */
                    .col-employee {
                        min-width: 170px;
                        text-align: right;
                        border-right: 4px solid #0d6efd !important;
                        background: #e7f1ff !important;
                    }
                    
                    /* المشروع / القسم */
                    .col-location {
                        min-width: 150px;
                        text-align: right;
                        border-right: 4px solid #28a745 !important;
                        background: #e8f5e9 !important;
                    }
                    
                    /* الوظيفة */
                    .col-job {
                        min-width: 130px;
                        text-align: right;
                        border-right: 4px solid #fd7e14 !important;
                        background: #fff3e0 !important;
                    }
                    
                    /* ⭐ الراتب + العنوان معاً */
                    .col-salary-address {
                        min-width: 160px;
                        text-align: center;
                        border-right: 4px solid #20c997 !important;
                        background: #e0f7fa !important;
                    }
                    
                    /* عندما لا يوجد راتب */
                    .col-address-only {
                        min-width: 130px;
                        text-align: right;
                        border-right: 4px solid #6f42c1 !important;
                        background: #f3e5f5 !important;
                    }
                    
                    /* التاريخ */
                    .col-date {
                        min-width: 90px;
                        text-align: center;
                        border-right: 4px solid #6c757d !important;
                        background: #f5f5f5 !important;
                    }
                    
                    .col-date.last-day {
                        border-right: 4px solid #ffc107 !important;
                        background: #fff8e1 !important;
                    }
                    
                    /* ═══════════════════════════════════════ */
                    /* أنماط النصوص */
                    /* ═══════════════════════════════════════ */
                    .main-text {
                        font-size: 10pt;
                        font-weight: bold;
                        color: #0d3b66;
                        line-height: 1.3;
                        margin-bottom: 3px;
                    }
                    
                    .sub-text {
                        font-size: 8.5pt;
                        color: #6c757d;
                        line-height: 1.3;
                        font-weight: 500;
                    }
                    
                    .code-text {
                        display: inline-block;
                        background: #ffd166;
                        color: #0d3b66;
                        padding: 1px 8px;
                        border-radius: 10px;
                        font-family: 'Courier New', monospace;
                        font-weight: bold;
                        font-size: 8.5pt;
                        margin-top: 2px;
                        direction: ltr;
                    }
                    
                    .address-text {
                        font-size: 8.5pt;
                        color: #6f42c1;
                        margin-top: 4px;
                        padding-top: 4px;
                        border-top: 1px dashed #c8d4e0;
                        font-weight: 500;
                    }
                    
                    .salary-badge {
                        display: inline-block;
                        background: linear-gradient(135deg, #28a745, #1e7e34);
                        color: white;
                        padding: 4px 12px;
                        border-radius: 15px;
                        font-weight: bold;
                        font-size: 10pt;
                        box-shadow: 0 2px 6px rgba(40, 167, 69, 0.35);
                        min-width: 80px;
                        direction: ltr;
                    }
                    
                    .date-text {
                        font-size: 9.5pt;
                        color: #495057;
                        font-weight: 600;
                        font-family: 'Courier New', monospace;
                        direction: ltr;
                    }
                    
                    /* ═══════════════════════════════════════ */
                    /* تذييل */
                    /* ═══════════════════════════════════════ */
                    .report-footer {
                        margin-top: 15px;
                        padding: 10px;
                        background: #f0f4f8;
                        border-radius: 8px;
                        text-align: center;
                        font-size: 8.5pt;
                        color: #666;
                        border-top: 3px double #0d3b66;
                    }
                    
                    .report-footer .footer-info {
                        display: flex;
                        justify-content: center;
                        gap: 20px;
                        flex-wrap: wrap;
                        margin-bottom: 4px;
                    }
                    
                    .report-footer .footer-info span {
                        direction: ltr;
                        font-family: 'Courier New', monospace;
                        font-weight: 600;
                        color: #0d3b66;
                    }
                    
                    /* ═══════════════════════════════════════ */
                    /* للطباعة */
                    /* ═══════════════════════════════════════ */
                    @media print {
                        body { padding: 0; }
                        
                        .report-header {
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        
                        .employees-table thead th,
                        .totals-box,
                        .totals-item,
                        .salary-badge,
                        .code-text,
                        .report-footer {
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        
                        .employees-table tbody tr:hover {
                            background: inherit;
                        }
                        
                        .no-print { display: none; }
                    }
                </style>
            </head>
            <body>
                <!-- ═══ رأس التقرير المحسّن ═══ -->
                <div class="report-header">
                    <div class="header-content">
                        <!-- الشعار (يسار) -->
                        <div class="header-left">
                            <img src="{{ asset('img/logoo.jpg') }}" class="logo" alt="الشعار" onerror="this.style.display='none'">
                        </div>
                        
                        <!-- العنوان (وسط) -->
                        <div class="header-center">
                            <div class="company-name">{{ config('app.company_name', 'الشركة') }}</div>
                            <div class="divider"></div>
                            <div class="report-title">${reportTitle}</div>
                        </div>
                        
                        <!-- المعلومات (يمين) -->
                        <div class="header-right">
                            <div class="header-info-badge">
                                <span class="info-icon">📅</span>
                                <span class="info-value">${printDate}</span>
                            </div>
                            <div class="header-info-badge">
                                <span class="info-icon">🕐</span>
                                <span class="info-value">${printTime}</span>
                            </div>
                            <div class="header-info-badge">
                                <span class="info-icon">👥</span>
                                <span class="info-value">${rowsData.length} Employee</span>
                            </div>
                            ${project !== 'all' ? `
                            <div class="header-info-badge">
                                <span class="info-icon">📁</span>
                                <span>${project}</span>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
                
                <!-- إجماليات الرواتب -->
                ${canViewSalaries && (parseFloat(totalUSD.replace(/,/g, '')) > 0 || parseFloat(totalLYD.replace(/,/g, '')) > 0) ? `
                <div class="totals-box">
                    <h3>💰 إجمالي الرواتب</h3>
                    <div class="totals-row">
                        ${parseFloat(totalUSD.replace(/,/g, '')) > 0 ? `
                        <div class="totals-item usd">
                            💵 USD ${totalUSD}
                        </div>
                        ` : ''}
                        ${parseFloat(totalLYD.replace(/,/g, '')) > 0 ? `
                        <div class="totals-item lyd">
                            💡 LYD ${totalLYD}
                        </div>
                        ` : ''}
                    </div>
                </div>
                ` : ''}
                
                <!-- الجدول الرئيسي -->
                <table class="employees-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>👤 الموظف</th>
                            <th>📍 المشروع / القسم</th>
                            <th>💼 الوظيفة</th>
                            ${canViewSalaries ? '<th>💰 الراتب / 🏠 العنوان</th>' : '<th>🏠 العنوان</th>'}
                            <th>📅 التعيين</th>
                            ${isInactiveAll ? '<th>🕐 آخر يوم</th>' : ''}
                        </tr>
                    </thead>
                    <tbody>
                        ${rowsHtml}
                    </tbody>
                </table>
                
                <!-- تذييل -->
                <div class="report-footer">
                    <div class="footer-info">
                        <span>📅 ${printDate}</span>
                        <span>🕐 ${printTime}</span>
                        <span>📊 Total: ${rowsData.length} Records</span>
                    </div>
                    <p>تم إصدار هذا التقرير آلياً من نظام {{ config('app.company_name', 'الشركة') }}</p>
                </div>
                
               <script>
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 300);
    };
    
    // ✅ إغلاق تلقائي بعد الطباعة أو الإلغاء
    window.onafterprint = function() {
        setTimeout(function() {
            window.close();
        }, 100);
    };
<\/script>
            </body>
        </html>
    `);
    
    printWindow.document.close();
};
        // تهيئة DataTable
        initializeDataTable();

        // حدث تغيير الفلاتر
        $('#statusFilter, #projectFilter').on('change', function () {
            const filter = $('#statusFilter').val();
            let title = "📊 تقرير بيانات الموظفين";
            let showLastWorkDay = false;
            
            switch(filter) {
                case 'active_all':
                    title = "📊 تقرير الموظفين النشطين (الكل)";
                    showLastWorkDay = false;
                    break;
                case 'inactive_all':
                    title = "📊 تقرير الموظفين غير النشطين (الكل)";
                    showLastWorkDay = true;
                    break;
                case 'active_normal_vip':
                    title = "📊 تقرير الموظفين النشطين (عادي + VIP)";
                    showLastWorkDay = false;
                    break;
                case 'excluded':
                    title = "📊 تقرير الموظفين المستثنين";
                    showLastWorkDay = false;
                    break;
                case 'vip':
                    title = "📊 تقرير الموظفين VIP";
                    showLastWorkDay = false;
                    break;
                default:
                    title = "📊 تقرير الموظفين";
                    showLastWorkDay = false;
            }
            
            $('#reportTitle').text(title);
            
            if (table && isDataTableInitialized) {
                @can('عرض المرتبات')
                table.column(10).visible(showLastWorkDay);
                @else
                table.column(9).visible(showLastWorkDay);
                @endcan
                table.draw();
            }
        });

        // تطبيق الفلتر الافتراضي "نشط الكل" عند التحميل
        setTimeout(function() {
            $('#statusFilter').val('active_all').trigger('change');
        }, 100);
    });
</script>

<style>
   @media print {
    body * {
        visibility: hidden;
    }
    #container, #container * {
        visibility: visible;
    }
    #container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 0;
        margin: 0;
        font-size: 10px;
        direction: rtl;
    }
    .table {
        width: 100% !important;
        border-collapse: collapse !important;
    }
    .table th, .table td {
        padding: 3px !important;
        text-align: center;
        border: 1px solid #ddd !important;
        font-size: 9px;
    }
    .table thead th {
        background-color: #343a40 !important;
        color: white !important;
    }
    .table tbody tr:nth-child(even) {
        background-color: #f9f9f9 !important;
    }
    .table tbody tr:nth-child(odd) {
        background-color: #ffffff !important;
    }
    .btn, .dataTables_info, .dataTables_paginate, .no-print {
        display: none !important;
    }
    .card-header {
        background-color: #343a40 !important;
        color: white !important;
        padding: 8px !important;
        text-align: center;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .alert.alert-info {
        display: block !important;
        visibility: visible !important;
        font-weight: bold;
        text-align: center;
        font-size: 12px;
        margin: 15px 0;
    }
    .break-word {
        word-break: break-word !important;
    }
}
.salary-blurred {
    filter: blur(4px);
    -webkit-filter: blur(4px);
    display: inline-block;
    font-weight: bold;
    font-size: 16px;
    letter-spacing: 2px;
    color: #6c757d;
    user-select: none;
    -webkit-user-select: none;
    cursor: not-allowed;
}

/* 🔥 تأثير إضافي: النقاط تهتز قليلاً */
.salary-blurred {
    animation: blurPulse 3s ease-in-out infinite;
}

@keyframes blurPulse {
    0% { filter: blur(3px); opacity: 0.8; }
    50% { filter: blur(5px); opacity: 1; }
    100% { filter: blur(3px); opacity: 0.8; }
}
</style>
@endsection
