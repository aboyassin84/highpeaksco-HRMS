@extends('layouts.app')
@section('title', 'ملخص المرتبات')
@section('content')
    <style>
        .summary-card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            background: white;
        }
        .summary-card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .filter-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .table-responsive {
            font-size: 0.9rem;
        }
        .total-badge {
            font-size: 0.85rem;
            padding: 5px 10px;
            border-radius: 15px;
        }
        .currency-card {
            border-left: 4px solid;
        }
        .currency-lyd {
            border-left-color: #3498db;
        }
        .currency-usd {
            border-left-color: #2ecc71;
        }
        @media print {
            .no-print { display: none !important; }
            .print-section { display: block !important; }
            body { font-size: 12pt; }
            .table { font-size: 10pt; }
        }
    </style>

    <div class="container-fluid py-4" >
        <div class="card summary-card">
            <div class="card-header bg-primary text-white position-relative">
    <!-- الزر في أقصى اليسار -->
    <a href="{{ route('payroll.summary.excluded') }}" class="btn btn-light btn-sm position-absolute" style="left: 15px; top: 50%; transform: translateY(-50%);">
        <i class="fas fa-arrow-left"></i> الرواتب بعد الاستبعاد
    </a>

    <!-- العنوان في المنتصف -->
    <h4 class="mb-0 text-center">
        <i class="fas fa-file-alt me-2"></i> ملخص المرتبات
    </h4>
</div>

            <div class="card-body" id="container">
                <!-- فلترة متقدمة -->
                <div class="filter-section no-print">
                    <form id="summaryFilterForm" method="GET" action="{{ route('payroll.summary') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="month" class="form-label">الشهر</label>
                                <input type="month" class="form-control" id="month" name="month" 
                                    value="{{ $filters['month'] }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="project_id" class="form-label">المشروع</label>
                                <select name="project_id" id="project_id" class="form-select">
                                    <option value="all">كل المشاريع</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ $filters['project_id'] == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="department_id" class="form-label">القسم</label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="all">كل الأقسام</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ $filters['department_id'] == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">الحالة</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="all">الكل</option>
                                    <option value="active" {{ $filters['status'] == 'active' ? 'selected' : '' }}>نشط فقط</option>
                                    <option value="inactive" {{ $filters['status'] == 'inactive' ? 'selected' : '' }}>غير نشط فقط</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="attendance_days" class="form-label">أيام الحضور</label>
                                <select name="attendance_days" id="attendance_days" class="form-select">
                                    <option value="all">الكل</option>
                                    <option value="lt10" {{ $filters['attendance_days'] == 'lt10' ? 'selected' : '' }}>أقل من 10 أيام</option>
                                    <option value="lt15" {{ $filters['attendance_days'] == 'lt15' ? 'selected' : '' }}>أقل من 15 يوم</option>
                                    <option value="15-20" {{ $filters['attendance_days'] == '15-20' ? 'selected' : '' }}>بين 15 و 20 يوم</option>
                                    <option value="gt20" {{ $filters['attendance_days'] == 'gt20' ? 'selected' : '' }}>أكثر من 20 يوم</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="currency" class="form-label">العملة</label>
                                <select name="currency" id="currency" class="form-select">
                                    <option value="all">الكل</option>
                                    <option value="LYD" {{ $filters['currency'] == 'LYD' ? 'selected' : '' }}>دينار ليبي</option>
                                    <option value="USD" {{ $filters['currency'] == 'USD' ? 'selected' : '' }}>دولار أمريكي</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="salary_range" class="form-label">نطاق الراتب</label>
                                <select name="salary_range" id="salary_range" class="form-select">
                                    <option value="all">الكل</option>
                                    <option value="lt1000" {{ $filters['salary_range'] == 'lt1000' ? 'selected' : '' }}>أقل من 1000</option>
                                    <option value="1000-2000" {{ $filters['salary_range'] == '1000-2000' ? 'selected' : '' }}>1000 - 2000</option>
                                    <option value="2000-3000" {{ $filters['salary_range'] == '2000-3000' ? 'selected' : '' }}>2000 - 3000</option>
                                    <option value="gt3000" {{ $filters['salary_range'] == 'gt3000' ? 'selected' : '' }}>أكثر من 3000</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i> تطبيق
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- إجماليات -->
                <div class="row mb-4 no-print">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center p-3">
                                <h6 class="card-title">إجمالي الموظفين</h6>
                                <h4 class="mb-0">{{ count($payrollData) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light currency-card currency-lyd">
                            <div class="card-body text-center p-3">
                                <h6 class="card-title">موظفين LYD</h6>
                                <h4 class="mb-0">{{ $totals['lyd']['employees'] }}</h4>
                                <div class="text-muted small">
                                    {{ number_format($totals['lyd']['net_salary'], 2) }} LYD
                                    @if(($totals['lyd']['meal_allowance'] ?? 0) > 0)
                                        <br>منها إعاشة الدولار {{ number_format($totals['lyd']['meal_allowance'], 2) }} LYD
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light currency-card currency-usd">
                            <div class="card-body text-center p-3">
                                <h6 class="card-title">موظفين USD</h6>
                                <h4 class="mb-0">{{ $totals['usd']['employees'] }}</h4>
                                <div class="text-muted small">
                                    {{ number_format($totals['usd']['net_salary'], 2) }} USD
                                    @if(($totals['usd']['meal_allowance'] ?? 0) > 0)
                                        <br>+ {{ number_format($totals['usd']['meal_allowance'], 2) }} LYD إعاشة
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <!-- جدول البيانات -->
                <div class="table-responsive">
                    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                        <h5 class="mb-0">تفاصيل الموظفين</h5>
                        <div>
                            <button class="btn btn-sm btn-success" onclick="printSummary()">
                                <i class="fas fa-print me-1"></i> طباعة التقرير
                            </button>
                            <button class="btn btn-sm btn-info" onclick="exportToExcel()">
                                <i class="fas fa-file-excel me-1"></i> تصدير Excel
                            </button>
                        </div>
                    </div>
                    
                    @if(count($payrollData) > 0)
                    <table class="table table-hover table-bordered table-sm" id="payrollTable">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>الموظف</th>
                                <th>القسم</th>
                                <th>المشروع</th>
                                <th>الحالة</th>
                                <th>أيام الحضور</th>
                                <th>العملة</th>
                                <th>المرتب الأساسي</th>
                                <th>بدل الإعاشة</th>
                                <th>المرتب النهائي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payrollData as $index => $data)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $data['employee_name'] }}</td>
                                <td>{{ $data['department_name'] }}</td>
                                <td>{{ $data['project_name'] }}</td>
                                <td>
                                    <span class="badge {{ $data['is_active'] ? 'bg-success' : 'bg-danger' }}">
                                        {{ $data['is_active'] ? 'نشط' : 'غير نشط' }}
                                    </span>
                                </td>
                                <td>{{ $data['actual_working_days'] }}</td>
                                <td>{{ $data['currency'] }}</td>
                                <td>{{ number_format($data['base_salary'], 2) }}</td>
                                <td>
                                    @php $mealRow = \App\Support\MealAllowanceAmounts::fromRow($data); @endphp
                                    @if($mealRow['lyd'] > 0)
                                        {{ number_format($mealRow['lyd'], 2) }} LYD
                                    @elseif($mealRow['usd'] > 0)
                                        {{ number_format($mealRow['usd'], 2) }} USD
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="fw-bold">{{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i> لا توجد بيانات متاحة للعرض حسب الفلاتر المحددة
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function printSummary() {
            const printContent = `
                <div class="p-4">
                    <div class="text-center mb-4">
                        <img src="{{ asset('/img/card_logoo.jpg') }}" alt="Company Logo" class="company-logo" style="width: 150px;">
                        <h3>{{ config('app.company_name') }}</h3>
                        <h5>تقرير ملخص المرتبات<h5>
                        <p>الشهر: {{ \Carbon\Carbon::parse($filters['month'])->translatedFormat('F Y') }}</p>
                        <p>الفلاتر المطبقة: ${getAppliedFiltersText()}</p>
                        <p>تاريخ التقرير: ${new Date().toLocaleDateString('ar-EG')}</p>
                    </div>

                    <!-- إجماليات في المقدمة -->
                    <div class="row text-center mb-4" style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #ddd; margin-bottom: 20px;">
                        <div class="col-md-4">
                            <h6>إجمالي الموظفين</h6>
                            <h4>{{ count($payrollData) }}</h4>
                        </div>
                        <div class="col-md-4">
                            <h6>إجمالي LYD</h6>
                            <h4>{{ number_format($totals['lyd']['net_salary'], 2) }} LYD</h4>
                            @if(($totals['lyd']['meal_allowance'] ?? 0) > 0)
                            <div>منها إعاشة الدولار {{ number_format($totals['lyd']['meal_allowance'], 2) }} LYD</div>
                            @endif
                            <small>{{ $totals['lyd']['employees'] }} موظف</small>
                        </div>
                        <div class="col-md-4">
                            <h6>إجمالي USD</h6>
                            <h4>{{ number_format($totals['usd']['net_salary'], 2) }} USD</h4>
                            @if(($totals['usd']['meal_allowance'] ?? 0) > 0)
                            <div>+ {{ number_format($totals['usd']['meal_allowance'], 2) }} LYD إعاشة</div>
                            @endif
                            <small>{{ $totals['usd']['employees'] }} موظف</small>
                        </div>
                    </div>
                    
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الموظف</th>
                                <th>القسم</th>
                                <th>المشروع</th>
                                <th>الحالة</th>
                                <th>أيام الحضور</th>
                                <th>العملة</th>
                                <th>المرتب الأساسي</th>
                                <th>بدل الإعاشة</th>
                                <th>المرتب النهائي</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${document.querySelector('#payrollTable tbody').innerHTML}
                        </tbody>
                    </table>
                    
                    <div class="mt-5 row">
                        <div class="col-4 text-center">
                            <p>مدير الشؤون الإدارية</p>
                            <p>........................</p>
                        </div>
                        <div class="col-4 text-center">
                            <p>مدير الشؤون المالية</p>
                            <p>........................</p>
                        </div>
                        <div class="col-4 text-center">
                            <p>مدير المشروع</p>
                            <p>........................</p>
                        </div>
                    </div>
                </div>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html dir="rtl">
                <head>
                    <title>ملخص المرتبات - {{ \Carbon\Carbon::parse($filters['month'])->format('Y-m') }}</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { 
                            font-family: 'Segoe UI', Tahoma, sans-serif; 
                            padding: 20px; 
                            margin: 0;
                        }
                        table { 
                            font-size: 10pt; 
                            width: 100%; 
                            border-collapse: collapse; 
                        }
                        .table-bordered th, .table-bordered td { 
                            border: 1px solid #000; 
                            padding: 5px; 
                            text-align: center;
                        }
                        th { 
                            background-color: #f8f9fa; 
                            font-weight: bold;
                        }
                        .text-center { text-align: center !important; }
                        h2, h4, h6 { margin: 10px 0; }
                        @media print {
                            body { 
                                font-size: 10pt; 
                                padding: 15px;
                            }
                            table { font-size: 9pt; }
                        }
                    </style>
                </head>
                <body>
                    ${printContent}
                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(function() {
                                window.close();
                            }, 500); // انتظر نصف ثانية قبل الإغلاق
                        };
                    <\/script>

                </body>
                </html>
            `);
            
            printWindow.document.close();
        }
        
        function getAppliedFiltersText() {
            let filters = [];
            
            // فلتر الشهر
            filters.push(`الشهر: {{ \Carbon\Carbon::parse($filters['month'])->translatedFormat('F Y') }}`);
            
            // فلتر المشروع
            const projectSelect = document.getElementById('project_id');
            if (projectSelect && projectSelect.value !== 'all') {
                filters.push(`المشروع: ${projectSelect.options[projectSelect.selectedIndex].text}`);
            }
            
            // فلتر القسم
            const departmentSelect = document.getElementById('department_id');
            if (departmentSelect && departmentSelect.value !== 'all') {
                filters.push(`القسم: ${departmentSelect.options[departmentSelect.selectedIndex].text}`);
            }
            
            // فلتر الحالة
            const statusSelect = document.getElementById('status');
            if (statusSelect && statusSelect.value !== 'all') {
                filters.push(`الحالة: ${statusSelect.value === 'active' ? 'نشط فقط' : 'غير نشط فقط'}`);
            }
            
            // فلتر أيام الحضور
            const attendanceSelect = document.getElementById('attendance_days');
            if (attendanceSelect && attendanceSelect.value !== 'all') {
                const attendanceText = {
                    'lt10': 'أقل من 10 أيام',
                    'lt15': 'أقل من 15 يوم',
                    '15-20': 'بين 15 و 20 يوم',
                    'gt20': 'أكثر من 20 يوم'
                }[attendanceSelect.value];
                filters.push(`أيام الحضور: ${attendanceText}`);
            }
            
            // فلتر العملة
            const currencySelect = document.getElementById('currency');
            if (currencySelect && currencySelect.value !== 'all') {
                filters.push(`العملة: ${currencySelect.value}`);
            }
            
            // فلتر نطاق الراتب
            const salaryRangeSelect = document.getElementById('salary_range');
            if (salaryRangeSelect && salaryRangeSelect.value !== 'all') {
                const salaryText = {
                    'lt1000': 'أقل من 1000',
                    '1000-2000': 'بين 1000 و 2000',
                    '2000-3000': 'بين 2000 و 3000',
                    'gt3000': 'أكثر من 3000'
                }[salaryRangeSelect.value];
                filters.push(`نطاق الراتب: ${salaryText}`);
            }
            
            return filters.length > 0 ? filters.join(' | ') : 'لا توجد فلاتر';
        }

        function exportToExcel() {
            // تحويل الجدول إلى Excel
            let table = document.getElementById('payrollTable');
            let html = table.outerHTML;
            let url = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(html);
            let downloadLink = document.createElement('a');
            downloadLink.href = url;
            downloadLink.download = 'ملخص_المرتبات_{{ $filters["month"] }}.xls';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }
    </script>
@endsection