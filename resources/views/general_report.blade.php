@extends('layouts.app')
@section('title', 'التقرير العام للمرتبات')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="alert text-white text-center fw-bold bg-dark">
                <h4 class="mb-0"><i class="fas fa-chart-line me-2"></i> التقرير العام للمرتبات</h4>
                <button onclick="window.print()" class="btn btn-light btn-sm">
                    <i class="fas fa-print me-2"></i> طباعة التقرير
                </button>
            </div>

            <div class="card-body p-4" id="container">
                <!-- Filters -->
                <form method="GET" action="{{ route('general_report.index') }}" class="mb-4 print-hidden" id="reportForm"
                    dir="rtl">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">نوع الفترة</label>
                            <select name="period_type" id="period_type" class="form-select" onchange="togglePeriodInput()">
                                <option value="month" {{ $periodType === 'month' ? 'selected' : '' }}>شهري</option>
                                <option value="year" {{ $periodType === 'year' ? 'selected' : '' }}>سنوي</option>
                            </select>
                        </div>
                        <div class="col-md-3" id="month_input" style="{{ $periodType === 'year' ? 'display: none;' : '' }}">
                            <label class="form-label">الشهر</label>
                            <input type="text" class="form-control flatpickr-month" name="month"
                                value="{{ $month }}" required>
                        </div>
                        <div class="col-md-3" id="year_input" style="{{ $periodType === 'month' ? 'display: none;' : '' }}">
                            <label class="form-label">السنة</label>
                            <input type="number" class="form-control" name="year" value="{{ $year }}"
                                min="2000" max="{{ now()->year + 1 }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">الموظف</label>
                            <select name="employee_id" class="form-select select2">
                                <option value="">جميع الموظفين</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ $employeeId == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">عرض التقرير</button>
                        </div>
                    </div>
                </form>

                @if (session('error'))
                    <div class="alert alert-danger print-hidden">{{ session('error') }}</div>
                @endif

                @if (empty($reportData['employee_stats']))
                    <div class="alert alert-info text-center print-hidden">لا توجد بيانات متاحة لهذه الفترة أو الموظف.</div>
                @else
                    <!-- Print Header -->
                    <div class="print-only text-center mb-3">
                        <img src="{{ asset('/img/logoo.jpg') }}" alt="Image" class="print-logo">
                        <h2 class="print-company-name">اسم الشركة</h2>
                        <h3 class="print-report-title">التقرير العام للمرتبات</h3>
                        <p class="print-period">الفترة: {{ $periodType === 'month' ? $month : $year }}</p>
                        <p class="print-date">تاريخ الطباعة: {{ now()->format('d/m/Y') }}</p>
                    </div>

                    <!-- Summary Section for Print -->
                    <div class="print-only mb-3">
                        <h4 class="print-section-title">ملخص التقرير</h4>
                        <table class="print-summary-table">
                            <tr>
                                <td>إجمالي المرتبات الأساسية</td>
                                <td>{{ number_format($reportData['total_base_salaries'], 2) }}
                                    {{ $reportData['employee_stats'][0]['currency'] }}</td>
                            </tr>
                            <tr>
                                <td>إجمالي العلاوات</td>
                                <td>{{ number_format($reportData['total_allowances'], 2) }}
                                    {{ $reportData['employee_stats'][0]['currency'] }}</td>
                            </tr>
                            <tr>
                                <td>إجمالي خصم السلف</td>
                                <td>{{ number_format($reportData['total_advances'], 2) }}
                                    {{ $reportData['employee_stats'][0]['currency'] }}</td>
                            </tr>
                            <tr>
                                <td>إجمالي الخصومات</td>
                                <td>{{ number_format($reportData['total_penalties'], 2) }}
                                    {{ $reportData['employee_stats'][0]['currency'] }}</td>
                            </tr>
                            <tr>
                                <td>إجمالي المكافآت</td>
                                <td>{{ number_format($reportData['total_bonuses'], 2) }}
                                    {{ $reportData['employee_stats'][0]['currency'] }}</td>
                            </tr>
                            <tr>
                                <td>إجمالي المرتبات النهائية</td>
                                <td>{{ number_format($reportData['total_net_salaries'], 2) }}
                                    {{ $reportData['employee_stats'][0]['currency'] }}</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Summary Cards (Web Only) -->
                    <div class="row g-3 mb-4 print-hidden">
                        <div class="col-md-2">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted">إجمالي المرتبات الأساسية</h6>
                                    <h5 class="text-primary">{{ number_format($reportData['total_base_salaries'], 2) }}
                                        {{ $reportData['employee_stats'][0]['currency'] }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted">إجمالي العلاوات</h6><br>
                                    <h5 class="text-info">{{ number_format($reportData['total_allowances'], 2) }}
                                        {{ $reportData['employee_stats'][0]['currency'] }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted">إجمالي خصم السلف</h6>
                                    <h5 class="text-warning">{{ number_format($reportData['total_advances'], 2) }}
                                        {{ $reportData['employee_stats'][0]['currency'] }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted">إجمالي الخصومات</h6><br>
                                    <h5 class="text-danger">{{ number_format($reportData['total_penalties'], 2) }}
                                        {{ $reportData['employee_stats'][0]['currency'] }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted">إجمالي المكافآت</h6><br>
                                    <h5 class="text-success">{{ number_format($reportData['total_bonuses'], 2) }}
                                        {{ $reportData['employee_stats'][0]['currency'] }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted">إجمالي المرتبات النهائية</h6>
                                    <h5 class="text-dark">{{ number_format($reportData['total_net_salaries'], 2) }}
                                        {{ $reportData['employee_stats'][0]['currency'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart (Web Only) -->
                    <div class="card mb-4 print-hidden">
                        <div class="card-header">تحليل المرتبات</div>
                        <div class="card-body">
                            @if ($periodType === 'year')
                                <div class="mb-3">
                                    <label class="form-label">نوع البيانات</label>
                                    <select id="data_type" class="form-select">
                                        <option value="base_salaries">المرتبات الأساسية</option>
                                        <option value="net_salaries" selected>المرتبات النهائية</option>
                                        <option value="penalties">الخصومات</option>
                                        <option value="bonuses">المكافآت</option>
                                        <option value="allowances">العلاوات</option>
                                        <option value="advances">خصم السلف</option>
                                    </select>
                                </div>
                            @endif
                            <div id="chart-container">
                                <canvas id="salariesChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Employees Table -->
                    <div class="card print-card">
                        <div class="card-header print-hidden">إحصائيات الموظفين</div>
                        <div class="card-body">
                            <h4 class="print-only print-section-title">إحصائيات الموظفين</h4>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered TheDataTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center"></th> <!-- عمود زر التوسيع -->
                                            <th class="text-center">#</th>
                                            <th class="text-center">الموظف</th>
                                            <th class="text-center">المرتب الأساسي</th>
                                            <th class="text-center">العلاوات</th>
                                            <th class="text-center">خصم السلف</th>
                                            <th class="text-center">الخصومات</th>
                                            <th class="text-center">المكافآت</th>
                                            <th class="text-center">المرتب النهائي</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reportData['employee_stats'] as $index => $stat)
                                            <tr data-details='@json($stat)'>
                                                <td class="details-control"></td> <!-- خلية زر التوسيع -->
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $stat['employee_name'] }}</td>
                                                <td>{{ number_format($stat['base_salary'], 2) }} {{ $stat['currency'] }}
                                                </td>
                                                <td>{{ number_format($stat['allowance_amount'], 2) }}
                                                    {{ $stat['currency'] }}</td>
                                                <td>{{ number_format($stat['advance_amount'], 2) }}
                                                    {{ $stat['currency'] }}</td>
                                                <td>{{ number_format($stat['penalty_amount'], 2) }}
                                                    {{ $stat['currency'] }}</td>
                                                <td>{{ number_format($stat['bonus_amount'], 2) }} {{ $stat['currency'] }}
                                                </td>
                                                <td>{{ number_format($stat['net_salary'], 2) }} {{ $stat['currency'] }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <!-- إضافة مكتبات DataTables -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <style>
        .card {
            border-radius: 0.75rem;
        }

        .card-header {
            background-color: #f8f9fa;
        }

        .form-control,
        .form-select {
            border-radius: 0.5rem;
        }

        .btn-primary {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .bg-danger-subtle {
            background-color: #fee2e2;
        }

        .bg-success-subtle {
            background-color: #dcfce7;
        }

        .bg-info-subtle {
            background-color: #e0f2fe;
        }

        .bg-warning-subtle {
            background-color: #fef9c3;
        }

        #chart-container {
            position: relative;
            height: 300px;
        }

        /* أنماط زر التوسيع */
        td.details-control {
            cursor: pointer;
            text-align: center;
            vertical-align: middle;
        }

        td.details-control:before {
            content: '\f0fe';
            /* رمز FontAwesome لعلامة + */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            display: inline-block;
            color: #0056b3;
        }

        tr.shown td.details-control:before {
            content: '\f146';
            /* رمز FontAwesome لعلامة - */
        }

        /* Print-specific styles */
        @media print {
            .print-hidden {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            body,
            html {
                font-family: 'Amiri', serif;
                font-size: 10pt;
                color: #000;
                direction: rtl;
                margin: 0;
                background: #fff;
                width: 100%;
            }

            .container-fluid {
                width: 100%;
                margin: 0;
                padding: 10mm 5mm;
            }

            .card,
            .card-body,
            .alert.bg-dark {
                border: none;
                box-shadow: none;
                background: none;
                padding: 0;
            }

            nav,
            header,
            footer,
            .navbar,
            .sidebar {
                display: none !important;
            }

            .print-logo {
                max-width: 100px;
                margin: 0 auto 5mm;
                display: block;
            }

            .print-company-name {
                font-size: 14pt;
                font-weight: 700;
                margin: 0 0 3mm;
                text-align: center;
            }

            .print-report-title {
                font-size: 12pt;
                font-weight: 700;
                margin: 0 0 3mm;
                text-align: center;
            }

            .print-period,
            .print-date {
                font-size: 9pt;
                margin: 0 0 3mm;
                text-align: center;
            }

            .print-section-title {
                font-size: 11pt;
                font-weight: 700;
                margin: 5mm 0 3mm;
                border-bottom: 1px solid #333;
                padding-bottom: 1mm;
            }

            .print-summary-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 5mm;
            }

            .print-summary-table tr td {
                border: 0.5pt solid #333;
                padding: 2mm;
                text-align: right;
            }

            .print-summary-table tr td:first-child {
                font-weight: 700;
                background-color: #f5f5f5;
                width: 50%;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 5mm;
            }

            .table th,
            .table td {
                border: 0.5pt solid #333;
                padding: 2mm;
                text-align: center;
                font-size: 9pt;
            }

            .table thead th {
                background-color: #e8ecef;
                font-weight: 700;
            }

            .table tbody td {
                background-color: #fff;
            }

            @page {
                margin: 10mm 5mm;
                size: A4;
            }

            .print-card {
                page-break-inside: avoid;
            }
        }

        .print-only {
            display: none;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5',
                placeholder: 'اختر موظفًا',
                allowClear: true
            });

            flatpickr('.flatpickr-month', {
                plugins: [new monthSelectPlugin({
                    shorthand: true,
                    dateFormat: 'Y-m',
                    altFormat: 'F Y'
                })],
                altInput: true,
                defaultDate: '{{ $month }}'
            });

            // إعداد DataTables
            var table = $('.TheDataTable').DataTable({
                "pageLength": 50,
                "lengthMenu": [10, 25, 50, 100],
                "language": {
                    "lengthMenu": "عرض _MENU_ بالصفحة",
                    "zeroRecords": "لا توجد سجلات متاحة",
                    "info": "عرض الصفحة _PAGE_ من _PAGES_",
                    "infoEmpty": "لا توجد سجلات متاحة",
                    "infoFiltered": "(تمت تصفيتها من _MAX_ سجل إجمالي)",
                    "paginate": {
                        "first": "الأولى",
                        "last": "الأخيرة",
                        "next": "التالية",
                        "previous": "السابقة"
                    },
                    "search": "بحث:"
                },
                // تعطيل فرز العمود الأول (زر التوسيع)
                "columnDefs": [{
                    "orderable": false,
                    "targets": 0
                }]
            });

            // دالة لتنسيق محتوى الصف الفرعي
            function formatDetails(data) {
                // تحويل القيم العددية إلى أرقام باستخدام parseFloat
                const baseSalary = parseFloat(data.base_salary) || 0;
                const allowanceAmount = parseFloat(data.allowance_amount) || 0;
                const advanceAmount = parseFloat(data.advance_amount) || 0;
                const penaltyAmount = parseFloat(data.penalty_amount) || 0;
                const bonusAmount = parseFloat(data.bonus_amount) || 0;
                const netSalary = parseFloat(data.net_salary) || 0;

                return `
            <div class="p-3 bg-light">
                <h6 class="fw-semibold text-dark">تفاصيل إحصائيات ${data.employee_name}</h6>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>أيام العمل:</strong> ${data.working_days} يوم</p>
                        <p><strong>أيام الغياب:</strong> ${data.absence_days} يوم</p>
                        <p><strong>أيام التأخير:</strong> ${data.late_days} يوم</p>
                        <p><strong>ساعات العمل الإضافي:</strong> ${data.overtime_hours} ساعة</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>المرتب الأساسي:</strong> ${baseSalary.toFixed(2)} ${data.currency}</p>
                        <p><strong>إجمالي العلاوات:</strong> ${allowanceAmount.toFixed(2)} ${data.currency}</p>
                        <p><strong>إجمالي خصم السلف:</strong> ${advanceAmount.toFixed(2)} ${data.currency}</p>
                        <p><strong>إجمالي الخصومات:</strong> ${penaltyAmount.toFixed(2)} ${data.currency}</p>
                        <p><strong>إجمالي المكافآت:</strong> ${bonusAmount.toFixed(2)} ${data.currency}</p>
                        <p><strong>المرتب النهائي:</strong> ${netSalary.toFixed(2)} ${data.currency}</p>
                    </div>
                </div>
                <!-- Penalties Details -->
                <h6 class="mt-3 fw-semibold text-dark">تفاصيل الخصومات</h6>
                ${data.penalties_details && data.penalties_details.length > 0 ? `
                        <table class="table table-bordered table-sm">
                            <thead class="bg-danger-subtle">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>القيمة</th>
                                    <th>تاريخ التطبيق</th>
                                    <th>الملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.penalties_details.map((penalty, index) => `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${penalty.name}</td>
                                    <td>${(parseFloat(penalty.amount) || 0).toFixed(2)}</td>
                                    <td>${penalty.applied_date}</td>
                                    <td>${penalty.notes}</td>
                                </tr>
                            `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">الإجمالي</td>
                                    <td colspan="3">${penaltyAmount.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    ` : `
                        <div class="alert alert-info">لا توجد خصومات لهذا الموظف.</div>
                    `}
                <!-- Bonuses Details -->
                <h6 class="mt-3 fw-semibold text-dark">تفاصيل المكافآت</h6>
                ${data.bonuses_details && data.bonuses_details.length > 0 ? `
                        <table class="table table-bordered table-sm">
                            <thead class="bg-success-subtle">
                                <tr>
                                    <th>#</th>
                                    <th>الوصف</th>
                                    <th>القيمة</th>
                                    <th>تاريخ التطبيق</th>
                                    <th>الملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.bonuses_details.map((bonus, index) => `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${bonus.name}</td>
                                    <td>${(parseFloat(bonus.amount) || 0).toFixed(2)}</td>
                                    <td>${bonus.applied_date}</td>
                                    <td>${bonus.notes}</td>
                                </tr>
                            `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">الإجمالي</td>
                                    <td colspan="3">${bonusAmount.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    ` : `
                        <div class="alert alert-info">لا توجد مكافآت لهذا الموظف.</div>
                    `}
                <!-- Allowances Details -->
                <h6 class="mt-3 fw-semibold text-dark">تفاصيل العلاوات</h6>
                ${data.allowances_details && data.allowances_details.length > 0 ? `
                        <table class="table table-bordered table-sm">
                            <thead class="bg-info-subtle">
                                <tr>
                                    <th>#</th>
                                    <th>النوع</th>
                                    <th>القيمة</th>
                                    <th>تاريخ التطبيق</th>
                                    <th>الملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.allowances_details.map((allowance, index) => `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${allowance.name}</td>
                                    <td>${(parseFloat(allowance.amount) || 0).toFixed(2)}</td>
                                    <td>${allowance.applied_date}</td>
                                    <td>${allowance.notes}</td>
                                </tr>
                            `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">الإجمالي</td>
                                    <td colspan="3">${allowanceAmount.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    ` : `
                        <div class="alert alert-info">لا توجد علاوات لهذا الموظف.</div>
                    `}
                <!-- Advances Details -->
                <h6 class="mt-3 fw-semibold text-dark">تفاصيل السلف</h6>
                ${data.advances_details && data.advances_details.length > 0 ? `
                        <table class="table table-bordered table-sm">
                            <thead class="bg-warning-subtle">
                                <tr>
                                    <th>#</th>
                                    <th>قيمة السلفة</th>
                                    <th>القسط الشهري</th>
                                    <th>عدد الأقساط</th>
                                    <th>تاريخ البدء</th>
                                    <th>الشهور المؤجلة</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.advances_details.map((advance, index) => `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${(parseFloat(advance.amount) || 0).toFixed(2)}</td>
                                    <td>${(parseFloat(advance.deduction_per_month) || 0).toFixed(2)}</td>
                                    <td>${advance.installments_count}</td>
                                    <td>${advance.start_date}</td>
                                    <td>${advance.deferred_month_list.join(', ') || 'لا توجد'}</td>
                                </tr>
                            `).join('')}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="fw-semibold">إجمالي الخصم الشهري</td>
                                    <td colspan="4">${advanceAmount.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    ` : `
                        <div class="alert alert-info">لا توجد سلف لهذا الموظف.</div>
                    `}
            </div>
        `;
            }

            // إضافة حدث النقر لتوسيع/طي الصفوف الفرعية
            $('#employeeTable tbody').on('click', 'td.details-control', function() {
                var tr = $(this).closest('tr');
                var row = table.row(tr);

                if (row.child.isShown()) {
                    // إخفاء الصف الفرعي
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    // عرض الصف الفرعي
                    var data = JSON.parse(tr.attr('data-details') || '{}');
                    row.child(formatDetails(data)).show();
                    tr.addClass('shown');
                }
            });

            let salariesChart = null;
            const canvas = document.getElementById('salariesChart');
            const chartContainer = document.getElementById('chart-container');

            if (!canvas || !chartContainer) {
                console.error('Chart canvas or container not found.');
                return;
            }

            const periodType = '{{ $periodType }}';
            const year = '{{ $year }}';
            const employeeId = '{{ $employeeId ?? '' }}';

            function initializeChart(labels, data, currency) {
                if (salariesChart) {
                    salariesChart.destroy();
                }
                try {
                    salariesChart = new Chart(canvas, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'القيم (' + currency + ')',
                                data: data,
                                backgroundColor: '#0056b3',
                                borderColor: '#003d82',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return context.parsed.y.toLocaleString('ar-EG') + ' ' +
                                                currency;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return value.toLocaleString('ar-EG') + ' ' + currency;
                                        }
                                    }
                                }
                            }
                        }
                    });
                    chartContainer.style.display = 'block';
                } catch (error) {
                    console.error('Error initializing chart:', error);
                    chartContainer.style.display = 'none';
                }
            }

            function loadChartData(dataType) {
                const defaultLabels = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس',
                    'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
                ];
                const defaultData = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];

                if (periodType === 'year') {
                    $.ajax({
                        url: '{{ route('general_report.monthly_data') }}',
                        method: 'GET',
                        data: {
                            year: year,
                            data_type: dataType,
                            employee_id: employeeId
                        },
                        success: function(response) {
                            console.log('Chart Data:', response);
                            if (response.labels && response.data) {
                                initializeChart(response.labels, response.data, response.currency ||
                                    'LYD');
                            } else {
                                console.warn('Invalid chart data, using defaults.');
                                initializeChart(defaultLabels, defaultData, 'LYD');
                            }
                        },
                        error: function(xhr) {
                            console.error('Error fetching chart data:', xhr.responseText);
                            initializeChart(defaultLabels, defaultData, 'LYD');
                        }
                    });
                } else {
                    const chartData = {
                        base_salaries: {{ $reportData['total_base_salaries'] ?? 0 }},
                        net_salaries: {{ $reportData['total_net_salaries'] ?? 0 }},
                        penalties: {{ $reportData['total_penalties'] ?? 0 }},
                        bonuses: {{ $reportData['total_bonuses'] ?? 0 }},
                        allowances: {{ $reportData['total_allowances'] ?? 0 }},
                        advances: {{ $reportData['total_advances'] ?? 0 }}
                    };
                    initializeChart(
                        ['المرتبات الأساسية', 'المرتبات النهائية', 'الخصومات', 'المكافآت', 'العلاوات',
                            'خصم السلف'
                        ],
                        [
                            chartData.base_salaries,
                            chartData.net_salaries,
                            chartData.penalties,
                            chartData.bonuses,
                            chartData.allowances,
                            chartData.advances
                        ],
                        '{{ $reportData['employee_stats'][0]['currency'] ?? 'LYD' }}'
                    );
                }
            }

            if (typeof Chart !== 'undefined') {
                loadChartData('net_salaries');
            } else {
                console.error('Chart.js is not loaded.');
                chartContainer.style.display = 'none';
            }

            $('#data_type').on('change', function() {
                loadChartData($(this).val());
            });

            window.togglePeriodInput = function() {
                const periodType = document.getElementById('period_type').value;
                document.getElementById('month_input').style.display = periodType === 'month' ? 'block' :
                'none';
                document.getElementById('year_input').style.display = periodType === 'year' ? 'block' : 'none';
            };
        });
    </script>
@endsection
