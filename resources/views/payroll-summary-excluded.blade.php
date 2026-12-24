@extends('layouts.app')
@section('title', 'تقرير المرتبات بعد الاستبعاد')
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
            border-bottom-color: #3498db;
        }
        .currency-usd {
            border-left-color: #2ecc71;
            border-top-color: #2ecc71;
        }
        .converted-amount {
            font-size: 0.8rem;
            color: #6c757d;
        }
        @media print {
            .no-print { display: none !important; }
            .print-section { display: block !important; }
            body { font-size: 12pt; }
            .table { font-size: 10pt; }
            .converted-amount { font-size: 9pt; }
        }
    </style>

    <div class="container-fluid py-4">
        <div class="card summary-card">
            <div class="card-header bg-dark text-white rounded-top position-relative">
                <a href="{{ route('payroll.summary') }}" class="btn btn-light btn-sm position-absolute" style="left: 15px; top: 50%; transform: translateY(-50%);">
                    <i class="fas fa-arrow-left"></i> رجوع
                </a>
                <h4 class="mb-0 text-center fw-bold">
                    <i class="fas fa-file-alt me-2"></i> تقرير المرتبات بعد الاستبعاد
                </h4>
            </div>
            <div class="card-body" id="container">
                <!-- فلترة متقدمة -->
                <div class="filter-section no-print">
                    <form id="summaryFilterForm" method="GET" action="{{ route('payroll.summary.excluded') }}">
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
                            <div class="col-md-3">
                                <label for="exchange_rate" class="form-label">سعر الصرف (USD إلى LYD)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="exchange_rate" name="exchange_rate" 
                                    value="{{ $filters['exchange_rate'] ?? 5.00 }}" required>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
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
                        <div class="card bg-dark text-white">
                            <div class="card-body text-center p-3">
                                <h6 class="card-title">إجمالي الموظفين</h6>
                                <h4 class="mb-0">{{ count($payrollData) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-dark text-white currency-card currency-lyd">
                            <div class="card-body text-center p-3">
                                <h6 class="card-title">موظفين LYD</h6>
                                <h4 class="mb-0">{{ $totals['lyd']['employees'] }}</h4>
                                <div class="small text-white">
                                    {{ number_format($totals['lyd']['net_salary'], 2) }} LYD
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-dark text-white currency-card currency-usd">
                            <div class="card-body text-center p-3">
                                <h6 class="card-title">موظفين USD</h6>
                                <h4 class="mb-0">{{ $totals['usd']['employees'] }}</h4>
                                <div class="small text-white">
                                    {{ number_format($totals['usd']['net_salary'], 2) }} USD
                                    @if($totals['usd']['net_salary'] > 0)
                                        <div class="converted-amount">
                                            ({{ number_format($totals['usd']['net_salary'] * ($filters['exchange_rate'] ?? 5.00), 2) }} LYD)
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- إجماليات المستبعدين -->
                <div class="card mb-12 bg-danger bg-opacity-10 border-warning">
                    <div class="card-body text-center p-3">
                        <h5 class="card-title text-warning mb-4">المستبعدون (≤ 10 أيام)</h5>
                        <div class="d-flex justify-content-center gap-4 flex-wrap">
                            <div><strong>العدد:</strong> {{ $excludedTotals['employees'] }}</div>
                            <div><strong>الصافي (LYD):</strong> {{ number_format($excludedTotals['lyd_net'], 2) }}</div>
                            <div><strong>الصافي (USD):</strong> {{ number_format($excludedTotals['usd_net'], 2) }}
                                @if($excludedTotals['usd_net'] > 0)
                                    <div class="converted-amount">
                                        ({{ number_format($excludedTotals['usd_net'] * ($filters['exchange_rate'] ?? 5.00), 2) }} LYD)
                                    </div>
                                @endif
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
                                <td>
                                    {{ number_format($data['base_salary'], 2) }} {{ $data['currency'] }}
                                    @if($data['currency'] === 'USD' && $data['base_salary'] > 0)
                                        <div class="converted-amount">
                                            ({{ number_format($data['base_salary'] * ($filters['exchange_rate'] ?? 5.00), 2) }} LYD)
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-bold">
                                    {{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}
                                    @if($data['currency'] === 'USD' && $data['net_salary'] > 0)
                                        <div class="converted-amount">
                                            ({{ number_format($data['net_salary'] * ($filters['exchange_rate'] ?? 5.00), 2) }} LYD)
                                        </div>
                                    @endif
                                </td>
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
        // Utility function for number formatting
        function number_format(number, decimals) {
            return Number(number).toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function printSummary() {
            const exchangeRate = parseFloat(document.getElementById('exchange_rate').value) || 5.00;
            const printContent = `
                <div class="p-4">
                    <div class="text-center mb-4">
                        <img src="{{ asset('/img/card_logoo.jpg') }}" alt="Company Logo" class="company-logo" style="width: 150px;">
                        <h3>{{ config('app.company_name') }}</h3>
                        <h5>تقرير المرتبات بعد الاستبعاد</h5>
                        <p>الشهر: {{ \Carbon\Carbon::parse($filters['month'])->translatedFormat('F Y') }}</p>
                        <p>سعر الصرف: ${exchangeRate.toFixed(2)} LYD/USD</p>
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
                            <small>{{ $totals['lyd']['employees'] }} موظف</small>
                        </div>
                        <div class="col-md-4">
                            <h6>إجمالي USD</h6>
                            <h4>{{ number_format($totals['usd']['net_salary'], 2) }} USD</h4>
                            <small>{{ $totals['usd']['employees'] }} موظف</small>
                            ${$totals['usd']['net_salary'] > 0 ? `<div style="font-size: 9pt;">(${number_format($totals['usd']['net_salary'] * exchangeRate, 2)} LYD)</div>` : ''}
                        </div>
                    </div>
                    <div class="row text-center mb-4" style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #ddd; margin-bottom: 20px;">
                        <h5 class="text-warning mb-4">المستبعدون (≤ 10 أيام)</h5>
                        <div class="col-md-12">
                            <div class="d-flex justify-content-center gap-4 flex-wrap">
                                <div><strong>العدد:</strong> {{ $excludedTotals['employees'] }}</div>
                                <div><strong>الصافي (LYD):</strong> {{ number_format($excludedTotals['lyd_net'], 2) }}</div>
                                <div><strong>الصافي (USD):</strong> {{ number_format($excludedTotals['usd_net'], 2) }}
                                    ${$excludedTotals['usd_net'] > 0 ? `<div style="font-size: 9pt;">(${number_format($excludedTotals['usd_net'] * exchangeRate, 2)} LYD)</div>` : ''}
                                </div>
                            </div>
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
                                <th>المرتب النهائي</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${Array.from(document.querySelectorAll('#payrollTable tbody tr')).map(row => {
                                const cells = row.cells;
                                const currency = cells[6].textContent.trim();
                                const baseSalary = parseFloat(cells[7].textContent.split(' ')[0].replace(/,/g, '')) || 0;
                                const netSalary = parseFloat(cells[8].textContent.split(' ')[0].replace(/,/g, '')) || 0;
                                const baseSalaryConverted = currency === 'USD' && baseSalary > 0 ? `<div style="font-size: 9pt;">(${number_format(baseSalary * exchangeRate, 2)} LYD)</div>` : '';
                                const netSalaryConverted = currency === 'USD' && netSalary > 0 ? `<div style="font-size: 9pt;">(${number_format(netSalary * exchangeRate, 2)} LYD)</div>` : '';
                                return `
                                    <tr>
                                        <td>${cells[0].textContent}</td>
                                        <td>${cells[1].textContent}</td>
                                        <td>${cells[2].textContent}</td>
                                        <td>${cells[3].textContent}</td>
                                        <td>${cells[4].innerHTML}</td>
                                        <td>${cells[5].textContent}</td>
                                        <td>${cells[6].textContent}</td>
                                        <td>${number_format(baseSalary, 2)} ${currency}${baseSalaryConverted}</td>
                                        <td>${number_format(netSalary, 2)} ${currency}${netSalaryConverted}</td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                    <div class="mt-5 row">
                        <div class="col-4 text-center">
                            <p>الشؤون الإدارية</p>
                            <p>........................</p>
                        </div>
                        <div class="col-4 text-center">
                            <p>المالية</p>
                            <p>........................</p>
                        </div>
                        <div class="col-4 text-center">
                            <p>مدير المشروع</p>
                            <p>........................</p>
                        </div>
                    </div>
                    <div class="mt-5 row">
                        <div class="col-4 text-center">
                            <p>مدير الشؤون الإدارية</p>
                            <p>........................</p>
                        </div>
                        <div class="col-4 text-center">
                            <p>مدير الإدارة المالية</p>
                            <p>........................</p>
                        </div>
                        <div class="col-4 text-center">
                            <p>مدير إدارة المشروعات</p>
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
                        .converted-amount { font-size: 9pt; color: #6c757d; }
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
                        function number_format(number, decimals) {
                            return Number(number).toFixed(decimals).replace(/\\B(?=(\\d{3})+(?!\\d))/g, ",");
                        }
                        window.onload = function() {
                            window.print();
                            setTimeout(function() {
                                window.close();
                            }, 500);
                        };
                    <\/script>
                </body>
                </html>
            `);
            
            printWindow.document.close();
        }

        function getAppliedFiltersText() {
            let filters = [];
            const exchangeRate = parseFloat(document.getElementById('exchange_rate').value) || 5.00;
            filters.push(`الشهر: {{ \Carbon\Carbon::parse($filters['month'])->translatedFormat('F Y') }}`);
            filters.push(`سعر الصرف: ${exchangeRate.toFixed(2)} LYD/USD`);
            
            const projectSelect = document.getElementById('project_id');
            if (projectSelect && projectSelect.value !== 'all') {
                filters.push(`المشروع: ${projectSelect.options[projectSelect.selectedIndex].text}`);
            }
            
            const departmentSelect = document.getElementById('department_id');
            if (departmentSelect && departmentSelect.value !== 'all') {
                filters.push(`القسم: ${departmentSelect.options[departmentSelect.selectedIndex].text}`);
            }
            
            const statusSelect = document.getElementById('status');
            if (statusSelect && statusSelect.value !== 'all') {
                filters.push(`الحالة: ${statusSelect.value === 'active' ? 'نشط فقط' : 'غير نشط فقط'}`);
            }
            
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
            
            const currencySelect = document.getElementById('currency');
            if (currencySelect && currencySelect.value !== 'all') {
                filters.push(`العملة: ${currencySelect.value}`);
            }
            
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
            const exchangeRate = parseFloat(document.getElementById('exchange_rate').value) || 5.00;
            let html = `
                <table border="1">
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
                            <th>المرتب الأساسي (LYD)</th>
                            <th>المرتب النهائي</th>
                            <th>المرتب النهائي (LYD)</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            Array.from(document.querySelectorAll('#payrollTable tbody tr')).forEach(row => {
                const cells = row.cells;
                const currency = cells[6].textContent.trim();
                const baseSalary = parseFloat(cells[7].textContent.split(' ')[0].replace(/,/g, '')) || 0;
                const netSalary = parseFloat(cells[8].textContent.split(' ')[0].replace(/,/g, '')) || 0;
                const baseSalaryLyd = currency === 'USD' ? (baseSalary * exchangeRate).toFixed(2) : baseSalary.toFixed(2);
                const netSalaryLyd = currency === 'USD' ? (netSalary * exchangeRate).toFixed(2) : netSalary.toFixed(2);
                
                html += `
                    <tr>
                        <td>${cells[0].textContent}</td>
                        <td>${cells[1].textContent}</td>
                        <td>${cells[2].textContent}</td>
                        <td>${cells[3].textContent}</td>
                        <td>${cells[4].textContent.trim()}</td>
                        <td>${cells[5].textContent}</td>
                        <td>${currency}</td>
                        <td>${baseSalary.toFixed(2)}</td>
                        <td>${baseSalaryLyd}</td>
                        <td>${netSalary.toFixed(2)}</td>
                        <td>${netSalaryLyd}</td>
                    </tr>
                `;
            });
            
            html += `
                    </tbody>
                </table>
                <br>
                <table border="1">
                    <tr><th>إجمالي الموظفين</th><td>{{ count($payrollData) }}</td></tr>
                    <tr><th>إجمالي LYD</th><td>{{ number_format($totals['lyd']['net_salary'], 2) }} LYD ({{ $totals['lyd']['employees'] }} موظف)</td></tr>
                    <tr><th>إجمالي USD</th><td>{{ number_format($totals['usd']['net_salary'], 2) }} USD ({{ $totals['usd']['employees'] }} موظف)</td></tr>
                    <tr><th>إجمالي USD (LYD)</th><td>{{ number_format($totals['usd']['net_salary'] * ($filters['exchange_rate'] ?? 5.00), 2) }} LYD</td></tr>
                    <tr><th>المستبعدون</th><td>{{ $excludedTotals['employees'] }} موظف</td></tr>
                    <tr><th>الصافي (LYD)</th><td>{{ number_format($excludedTotals['lyd_net'], 2) }} LYD</td></tr>
                    <tr><th>الصافي (USD)</th><td>{{ number_format($excludedTotals['usd_net'], 2) }} USD</td></tr>
                    <tr><th>الصافي USD (LYD)</th><td>{{ number_format($excludedTotals['usd_net'] * ($filters['exchange_rate'] ?? 5.00), 2) }} LYD</td></tr>
                </table>
            `;
            
            const url = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(html);
            const downloadLink = document.createElement('a');
            downloadLink.href = url;
            downloadLink.download = 'ملخص_المرتبات_{{ $filters["month"] }}.xls';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }
    </script>
@endsection