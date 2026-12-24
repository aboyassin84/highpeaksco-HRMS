@extends('layouts.app')
@section('title', 'إدارة الموظفين')
@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3 position-relative">
            <!-- زر اليمين -->
            <a href="{{ route('employees.salary-report') }}" class="btn btn-primary position-absolute"
               style="right: 15px; top: 50%; transform: translateY(-50%);">
             📊 تقرير بيانات الموظفين
            </a>
        
            <!-- زر اليسار -->
            <a href="{{ route('census-cards.report') }}" class="btn btn-primary position-absolute"
               style="left: 15px; top: 50%; transform: translateY(-50%);">
                📊 تقرير بطاقات الحصر
            </a>
        
            <!-- العنوان في المنتصف -->
            <h4 class="mb-0 text-center">📋 إدارة الموظفين</h4>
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

            <!-- قسم الإحصائيات -->
            <div class="row mb-4" id="statsSection">
                <div class="col-md-3">
                    <div class="card stats-card bg-primary text-white">
                        <div class="card-body text-center">
                            <h6 class="card-title">👥 إجمالي الموظفين</h6>
                            <h3 class="mb-0" id="totalEmployees">0</h3>
                            <small>جميع الموظفين</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-success text-white">
                        <div class="card-body text-center">
                            <h6 class="card-title">👤 الموظفين العاديين</h6>
                            <h3 class="mb-0" id="normalEmployees">0</h3>
                            <small>نوع: Normal</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h6 class="card-title">⭐ الموظفين VIP</h6>
                            <h3 class="mb-0" id="vipEmployees">0</h3>
                            <small>نوع: VIP</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h6 class="card-title">⭐ الموظفين المُستثنين</h6>
                            <h3 class="mb-0" id="excludedEmployees">0</h3>
                            <small>نوع: مُستثنى</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الفلاتر -->
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">
                @can('إضافة')
                    <a href="{{ route('employees.create') }}" class="btn btn-primary">
                        ➕ إضافة موظف جديد
                    </a>
                @endcan
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <!-- فلتر القوى التشغيلية -->
                    <form method="GET" action="{{ route('employees.index') }}" class="d-inline" id="departmentFilterForm">
                        @if(request()->has('project_filter'))
                            <input type="hidden" name="project_filter" value="{{ request('project_filter') }}">
                        @endif
                        @if(request()->has('status_filter'))
                            <input type="hidden" name="status_filter" value="{{ request('status_filter') }}">
                        @endif
                        <select name="department_filter" class="form-select" id="departmentFilter" 
                                style="width: 220px;">
                            <option value="all" {{ $departmentFilter == 'all' ? 'selected' : '' }}>جميع الأقسام</option>
                            <option value="operational" {{ $departmentFilter == 'operational' ? 'selected' : '' }}>القوى التشغيلية فقط</option>
                            <option value="non_operational" {{ $departmentFilter == 'non_operational' ? 'selected' : '' }}>غير القوى التشغيلية</option>
                        </select>
                    </form>
                    
                    <!-- فلتر المشروع -->
                    <select id="projectFilter" class="form-select" style="width: 380px;">
                        <option value="all">كل المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                    
                    <!-- فلتر الحالة -->
                    <select id="statusFilter" class="form-select" style="width: 180px;">
                        <option value="active">موظف نشط</option>
                        <option value="inactive">موظف غير نشط</option>
                        <option value="all">الكل</option>
                    </select>
                    
                    <!-- زر مسح الفلتر -->
                    <button onclick="clearAllFilters()" class="btn btn-outline-warning btn-sm" 
                            title="مسح جميع الفلاتر">
                        <i class="fa fa-refresh"></i>
                    </button>
                    
                    <a href="{{ route('employees.project-report') }}" class="btn btn-secondary">
                        🖨️ طباعة التقرير
                    </a>
                    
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

        const printWindow = window.open('', '', 'width=800,height=600');
        printWindow.document.write(`
            <html dir="rtl">
                <head>
                    <title>طباعة الموظفين</title>
                    <style>
                        body { font-family: Arial; font-size: 12px; padding: 10px; direction: rtl; }
                        h2 { text-align: center; margin-bottom: 15px; }
                        .logo { display: block; margin: 0 auto 15px; width: 100px; }
                        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
                        th, td { border: 1px solid #ddd; padding: 4px; text-align: center; }
                        th { background-color: #343a40; color: white; }
                        .print-header {
                            text-align: center;
                            margin-bottom: 15px;
                            padding-bottom: 10px;
                            border-bottom: 1px solid #ddd;
                        }
                        .filter-info {
                            background-color: #f8f9fa;
                            padding: 8px;
                            margin-bottom: 15px;
                            border-radius: 5px;
                            font-size: 11px;
                        }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <img src="{{ asset('public/img/logoo.jpg') }}" class="logo" alt="الشعار">
                        <h2>{{ config('app.company_name') }}</h2>
                        <h3>قائمة الموظفين</h3>
                    </div>
                    
                    <div class="filter-info">
                        <strong>الفلاتر المطبقة:</strong>
                        <div>المشروع: ${project === 'all' ? 'الكل' : project}</div>
                        <div>الحالة: ${getStatusFilterText(status)}</div>
                        <div>نوع القسم: ${getDepartmentFilterText(departmentFilter)}</div>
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
    /* تنسيق بطاقات الإحصائيات */
    .stats-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-card .card-body {
        padding: .4rem .2rem;
    }

    .stats-card h2 {
        font-weight: bold;
        margin: 0.2rem 0;
    }

    .stats-card small {
        opacity: 0.9;
    }

    /* تخصيص مظهر الفلاتر */
    .form-select {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-select:focus {
        border-color: #86b7fe;
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    /* تنسيق الفلاتر النشطة */
    .form-select.filter-active {
        border-width: 2px;
        font-weight: 600;
    }

    #projectFilter.filter-active {
        border-color: #198754;
        background-color: rgba(25, 135, 84, 0.05);
    }

    #statusFilter.filter-active {
        border-color: #ffc107;
        background-color: rgba(255, 193, 7, 0.05);
    }

    #departmentFilter.filter-active {
        border-color: #dc3545;
        background-color: rgba(220, 53, 69, 0.05);
    }

    /* زر مسح الفلتر */
    .btn-outline-warning:hover {
        background-color: #ffc107;
        border-color: #ffc107;
        color: black;
    }

    /* تحسين مظهر الأزرار الصغيرة */
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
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

    /* تحسين استجابة الجدول */
    @media (max-width: 768px) {
        .d-flex.flex-wrap {
            justify-content: center !important;
        }
        
        .form-select {
            width: 100% !important;
            margin-bottom: 5px;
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