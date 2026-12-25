@extends('layouts.app')
@section('title', 'إدارة الموظفين')
@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header hrms-page-head text-white py-3">
            <a href="{{ route('employees.salary-report') }}" class="btn btn-primary">
                <i class="fas fa-chart-column ms-1"></i> تقرير بيانات الموظفين
            </a>
            <h4 class="mb-0 text-center">إدارة الموظفين</h4>
            <a href="{{ route('census-cards.report') }}" class="btn btn-primary">
                <i class="fas fa-id-card ms-1"></i> تقرير بطاقات الحصر
            </a>
        </div>

        <div class="card-body p-4" id="container">
            @include('partials.alerts')
            
            {{-- تنبيه الأسماء المكررة --}}
            @if(session('duplicate_warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>
                            <strong>تنبيه:</strong> {{ session('duplicate_warning') }}
                            <br>
                            <small class="text-muted">يرجى مراجعة قائمة الموظفين والتأكد من عدم وجود تكرار</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- عرض المكررات بالتفصيل --}}
            @if(!empty($duplicateEmployees))
                <div class="alert alert-warning mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <i class="fas fa-exclamation-circle me-1"></i>
                            <strong>تنبيه: تم اكتشاف {{ count($duplicateEmployees) }} أسماء مكررة</strong>
                        </div>
                        <button class="btn btn-sm btn-outline-warning" type="button" data-bs-toggle="collapse" 
                                data-bs-target="#duplicateDetails">
                            عرض التفاصيل
                        </button>
                    </div>
                    
                    <div class="collapse" id="duplicateDetails">
                        <div class="card card-body">
                            <table class="table table-sm table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>الاسم المكرر</th>
                                        <th>عدد التكرارات</th>
                                        <th>تفاصيل الموظفين</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($duplicateEmployees as $name => $emps)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ ucwords($name) }}</td>
                                        <td><span class="badge bg-danger">{{ count($emps) }}</span></td>
                                        <td>
                                            @foreach($emps as $emp)
                                                <div class="d-flex justify-content-between border-bottom py-1">
                                                    <span>كود: {{ $emp['id'] }}</span>
                                                    <span>المشروع: {{ $emp['project'] }}</span>
                                                    @if($emp['job_number'])
                                                        <span>رقم الوظيفة: {{ $emp['job_number'] }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <div class="hrms-stats" id="statsSection">
                <article class="hrms-stat is-total">
                    <span class="hrms-stat-icon"><i class="fas fa-users"></i></span>
                    <div>
                        <span class="hrms-stat-label">إجمالي الموظفين</span>
                        <strong class="hrms-stat-value" id="totalEmployees">0</strong>
                        <span class="hrms-stat-hint">جميع الموظفين</span>
                    </div>
                </article>
                <article class="hrms-stat is-success">
                    <span class="hrms-stat-icon"><i class="fas fa-user"></i></span>
                    <div>
                        <span class="hrms-stat-label">الموظفون العاديون</span>
                        <strong class="hrms-stat-value" id="normalEmployees">0</strong>
                        <span class="hrms-stat-hint">نوع Normal</span>
                    </div>
                </article>
                <article class="hrms-stat is-gold">
                    <span class="hrms-stat-icon"><i class="fas fa-star"></i></span>
                    <div>
                        <span class="hrms-stat-label">الموظفون VIP</span>
                        <strong class="hrms-stat-value" id="vipEmployees">0</strong>
                        <span class="hrms-stat-hint">نوع VIP</span>
                    </div>
                </article>
                <article class="hrms-stat is-gold">
                    <span class="hrms-stat-icon"><i class="fas fa-user-shield"></i></span>
                    <div>
                        <span class="hrms-stat-label">الموظفون المستثنون</span>
                        <strong class="hrms-stat-value" id="excludedEmployees">0</strong>
                        <span class="hrms-stat-hint">نوع مستثنى</span>
                    </div>
                </article>
            </div>

            <div class="hrms-filterbar">
                <div class="hrms-filter-fields">
                    <div class="hrms-filter-field">
                        <form method="GET" action="{{ route('employees.index') }}" id="departmentFilterForm">
                            @if(request()->has('project_filter'))
                                <input type="hidden" name="project_filter" value="{{ request('project_filter') }}">
                            @endif
                            @if(request()->has('status_filter'))
                                <input type="hidden" name="status_filter" value="{{ request('status_filter') }}">
                            @endif
                            <select name="department_filter" class="form-select" id="departmentFilter">
                                <option value="all" {{ $departmentFilter == 'all' ? 'selected' : '' }}>جميع الأقسام</option>
                                <option value="operational" {{ $departmentFilter == 'operational' ? 'selected' : '' }}>القوى التشغيلية فقط</option>
                                <option value="non_operational" {{ $departmentFilter == 'non_operational' ? 'selected' : '' }}>غير القوى التشغيلية</option>
                            </select>
                        </form>
                    </div>
                    <div class="hrms-filter-field">
                        <select id="projectFilter" class="form-select">
                            <option value="all">كل المشاريع</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="hrms-filter-field">
                        <select id="statusFilter" class="form-select">
                            <option value="active">موظف نشط</option>
                            <option value="inactive">موظف غير نشط</option>
                            <option value="all">الكل</option>
                        </select>
                    </div>
                </div>
                <div class="hrms-filter-actions">
                    <button type="button" onclick="clearAllFilters()" class="btn btn-outline-warning" title="مسح جميع الفلاتر">
                        <i class="fa fa-rotate-left"></i>
                    </button>
                    <a href="{{ route('employees.project-report') }}" class="btn btn-secondary">
                        <i class="fas fa-print ms-1"></i> طباعة التقرير
                    </a>
                    @can('إضافة')
                        <a href="{{ route('employees.create') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus ms-1"></i> إضافة موظف
                        </a>
                    @endcan
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped text-center align-middle" id="employeesTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="no-print text-center">الصورة</th>
                            <th class="text-center">الاسم</th>
                            <th class="text-center">المشروع</th>
                            <th class="text-center">القسم</th>
                            <th class="text-center">كود الموظف بالبصمة</th>
                            <th class="text-center">تاريخ التعيين</th>
                            <th class="text-center">الحالة / آخر يوم عمل</th>
                            @can('عرض المرتبات')
                            <th class="text-center">الراتب الأساسي</th>
                            @endcan
                            <th class="no-print text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    let table;
    let shouldAutoSubmit = false;
    let latestStats = { total: 0, normal: 0, vip: 0, excluded: 0 };

    document.addEventListener('DOMContentLoaded', function () {
    function setCookie(name, value, days = 30) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        const expires = "expires=" + date.toUTCString();
        document.cookie = name + "=" + encodeURIComponent(value) + ";" + expires + ";path=/";
    }

    function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length, c.length));
        }
        return null;
    }

    const savedProjectFilter = getCookie('employeeProjectFilter') || 'all';
    const savedStatusFilter = getCookie('employeeStatusFilter') || 'active';
    const savedDepartmentFilter = getCookie('employeeDepartmentFilter') || '{{ $departmentFilter }}' || 'all';

    const projectOptionExists = $('#projectFilter option').filter(function () {
        return this.value === savedProjectFilter;
    }).length > 0;
    $('#projectFilter').val(projectOptionExists ? savedProjectFilter : 'all');
    $('#statusFilter').val(savedStatusFilter);
    $('#departmentFilter').val(savedDepartmentFilter);

    if (savedDepartmentFilter !== '{{ $departmentFilter }}') {
        shouldAutoSubmit = true;
    }

    const columns = [
        { data: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'photo_html', orderable: false, searchable: false },
        { data: 'name' },
        { data: 'project' },
        { data: 'department' },
        { data: 'code' },
        { data: 'hire_date' },
        { data: 'status' },
        @can('عرض المرتبات')
        { data: 'salary', orderable: false, searchable: false },
        @endcan
        { data: 'actions', orderable: false, searchable: false }
    ];

    table = $('#employeesTable').DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        pageLength: 50,
        order: [[7, 'desc']],
        ajax: {
            url: '{{ route("employees.datatable") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: function (d) {
                d.project_filter = $('#projectFilter').val();
                d.status_filter = $('#statusFilter').val();
                d.department_filter = $('#departmentFilter').val();
            },
            dataSrc: function (json) {
                if (!json || !Array.isArray(json.data)) {
                    return [];
                }
                latestStats = json.stats || latestStats;
                return json.data;
            },
            error: function (xhr) {
                console.error('employees.datatable', xhr.status, xhr.responseText);
            }
        },
        columns: columns,
        language: {
            processing: "جاري التحميل...",
            lengthMenu: "عرض _MENU_ بالصفحة",
            zeroRecords: "لا توجد سجلات متاحة",
            info: "عرض _START_ إلى _END_ من _TOTAL_ سجل",
            infoEmpty: "لا توجد سجلات متاحة",
            paginate: {
                first: "الأولى",
                last: "الأخيرة",
                next: "التالية",
                previous: "السابقة"
            },
            search: "بحث:"
        },
        drawCallback: function () {
            updateStatistics();
        }
    });

    function saveFilters() {
        setCookie('employeeProjectFilter', $('#projectFilter').val());
        setCookie('employeeStatusFilter', $('#statusFilter').val());
        setCookie('employeeDepartmentFilter', $('#departmentFilter').val());
    }

    $('#projectFilter').on('change', function () {
        saveFilters();
        table.ajax.reload();
    });

    $('#statusFilter').on('change', function () {
        saveFilters();
        table.ajax.reload();
    });

    $('#departmentFilter').on('change', function () {
        saveFilters();
        $('#departmentFilterForm').submit();
    });

    setTimeout(() => {
        updateFilterIndicators();
        if (shouldAutoSubmit) {
            $('#departmentFilterForm').submit();
        }
    }, 100);
});

    function updateStatistics() {
        $('#totalEmployees').text(latestStats.total || 0);
        $('#normalEmployees').text(latestStats.normal || 0);
        $('#vipEmployees').text(latestStats.vip || 0);
        $('#excludedEmployees').text(latestStats.excluded || 0);

        if ((latestStats.total || 0) > 0) {
            $('#statsSection').show();
        } else {
            $('#statsSection').hide();
        }
    }

    // دالة لتحديث مؤشرات الفلاتر النشطة
    function updateFilterIndicators() {
        // إزالة التنسيق القديم
        $('.form-select').removeClass('filter-active');
        
        // إضافة التنسيق للفلاتر النشطة
        if ($('#projectFilter').val() !== 'all') {
            $('#projectFilter').addClass('filter-active');
        }
        
        if ($('#statusFilter').val() !== 'active') {
            $('#statusFilter').addClass('filter-active');
        }
        
        if ($('#departmentFilter').val() !== 'all') {
            $('#departmentFilter').addClass('filter-active');
        }
    }

    // دالة مسح جميع الفلاتر
    function clearAllFilters() {
        // حذف الكوكيز
        document.cookie = "employeeProjectFilter=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        document.cookie = "employeeStatusFilter=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        document.cookie = "employeeDepartmentFilter=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        
        // إعادة توجيه الصفحة بدون فلاتر
        window.location.href = '{{ route("employees.index") }}';
    }

    // دالة الطباعة
    function printTable() {
        if (!table) return;
        
        const status = $('#statusFilter').val();
        const project = $('#projectFilter').val();
        const departmentFilter = $('#departmentFilter').val();

        const printTable = document.createElement('table');
        printTable.className = 'table table-bordered table-striped text-center';
        const thead = document.createElement('thead');
        thead.className = 'table-dark';
        const headerRow = document.createElement('tr');
        ['رقم', 'الاسم', 'المشروع', 'القسم', 'الوظيفة', 'الكود', 'الحالة / آخر يوم عمل'].forEach(text => {
            const th = document.createElement('th');
            th.textContent = text;
            headerRow.appendChild(th);
        });
        thead.appendChild(headerRow);
        printTable.appendChild(thead);

        const tbody = document.createElement('tbody');
        let index = 1;
        table.rows({ filter: 'applied' }).every(function () {
            const rowNode = this.node();
            const rowStatus = $(rowNode).attr('data-status');
            const rowProject = $(rowNode).attr('data-project');
            if ((status === 'all' || rowStatus === status) && 
                (project === 'all' || rowProject === project)) {
                const tr = document.createElement('tr');
                
                const statusCell = $(rowNode).find('td').eq(7);
                let statusText = '';
                if (statusCell.find('.badge').hasClass('bg-success')) {
                    statusText = 'نشط';
                } else {
                    const lastWorkDay = statusCell.find('strong').text();
                    statusText = lastWorkDay ? `غير نشط - آخر يوم: ${lastWorkDay}` : 'غير نشط - لا يوجد حضور';
                }
                
                const cells = [
                    index++,
                    $(rowNode).find('td').eq(2).text(),
                    $(rowNode).find('td').eq(3).text(),
                    $(rowNode).find('td').eq(4).text(),
                    $(rowNode).find('td').eq(5).text(),
                    $(rowNode).find('td').eq(6).text(),
                    statusText
                ];
                cells.forEach(cellData => {
                    const td = document.createElement('td');
                    td.textContent = cellData;
                    tr.appendChild(td);
                });
                tbody.appendChild(tr);
            }
        });
        printTable.appendChild(tbody);

        const printWindow = window.open('', '', 'width=900,height=700');
        printWindow.document.write(`
            <html dir="rtl" lang="ar">
                <head>
                    <meta charset="UTF-8">
                    <title>طباعة الموظفين</title>
                    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
                    <style>
                        * { -webkit-print-color-adjust: exact; print-color-adjust: exact; box-sizing: border-box; }
                        @page { size: A4 landscape; margin: 10mm; }
                        body { font-family: Cairo, Tahoma, sans-serif; font-size: 12px; padding: 8px; direction: rtl; color: #122033; }
                        .print-header {
                            display: grid; grid-template-columns: 1fr auto 1fr; align-items: center;
                            margin-bottom: 12px; padding-bottom: 10px; border-bottom: 3px solid #0a2f52; position: relative;
                        }
                        .print-header::after { content: ""; position: absolute; right: 0; left: 0; bottom: -6px; height: 3px; background: #c9a24b; }
                        .print-header img { height: 52px; border: 2px solid #c9a24b; border-radius: 50%; padding: 3px; background: #fff; }
                        .print-header h2 { margin: 4px 0 0; font-size: 18px; color: #0b1c33; }
                        .print-brand { text-align: center; }
                        .print-page-title {
                            text-align: center; background: #0a2f52; color: #f5d78a; font-size: 15px; font-weight: 900;
                            padding: 6px 24px; margin: 12px auto; display: inline-block; border-radius: 999px; border-bottom: 3px solid #c9a24b;
                        }
                        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
                        th, td { border: 1px solid #d9e3ee; padding: 6px; text-align: center; font-weight: 700; }
                        th { background-color: #0a2f52; color: #f5d78a; }
                        tbody tr:nth-child(even) { background: #f6f9fc; }
                        .filter-info { background: #f6f9fc; padding: 8px 12px; margin-bottom: 12px; border: 1px solid #d9e3ee; font-size: 11px; font-weight: 700; }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <div></div>
                        <div class="print-brand">
                            <img src="{{ asset('img/logoo.jpg') }}" alt="الشعار">
                            <h2>{{ config('app.company_name') }}</h2>
                        </div>
                        <div></div>
                    </div>
                    <div style="text-align:center"><div class="print-page-title">قائمة الموظفين</div></div>
                    <div class="filter-info">
                        المشروع: ${project === 'all' ? 'الكل' : project} —
                        الحالة: ${getStatusFilterText(status)} —
                        نوع القسم: ${getDepartmentFilterText(departmentFilter)}
                    </div>
                    <div id="printTable"></div>
                </body>
            </html>
        `);
        printWindow.document.getElementById('printTable').appendChild(printTable);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }

    // دالة للحصول على نص فلتر الحالة
    function getStatusFilterText(filterValue) {
        switch(filterValue) {
            case 'all': return 'الكل';
            case 'active': return 'نشط';
            case 'inactive': return 'غير نشط';
            default: return 'نشط';
        }
    }

    // دالة للحصول على نص فلتر القسم
    function getDepartmentFilterText(filterValue) {
        switch(filterValue) {
            case 'all': return 'جميع الأقسام';
            case 'operational': return 'القوى التشغيلية فقط';
            case 'non_operational': return 'غير القوى التشغيلية';
            default: return 'جميع الأقسام';
        }
    }

    // دالة لعرض الإشعارات
    function showAlert(message, type = 'info') {
        // إزالة أي إشعارات سابقة
        $('.custom-alert').remove();
        
        const alertClass = type === 'success' ? 'alert-success' : 
                         type === 'error' ? 'alert-danger' : 'alert-info';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show custom-alert" role="alert" 
                 style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('body').append(alertHtml);
        
        // إزالة الإشعار تلقائياً بعد 3 ثواني
        setTimeout(() => {
            $('.custom-alert').alert('close');
        }, 3000);
    }
</script>

<style>
    .form-select.filter-active {
        border-color: #c9a24b !important;
        box-shadow: 0 0 0 3px rgba(201, 162, 75, 0.16);
    }

    .employee-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #dee2e6;
        background: #f8f9fa;
    }

    /* تنسيق الصور */
    .rounded-circle {
        border: 2px solid #dee2e6;
    }

    /* تنسيق للخلايا النشطة */
    .badge {
        font-weight: 500;
    }

    /* مؤشر الفلتر النشط */
    .filter-active-indicator {
        position: relative;
    }

    .filter-active-indicator::after {
        content: '•';
        position: absolute;
        top: -5px;
        right: -5px;
        color: #28a745;
        font-size: 16px;
    }

    @media (max-width: 768px) {
        .hrms-filter-fields .select2-container {
            width: 100% !important;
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