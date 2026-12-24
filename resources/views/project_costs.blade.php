@extends('layouts.app')

@section('title', 'مركز تكلفة المشروعات')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">📊 مركز تكلفة المشروعات</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')


                    @if (isset($no_data_message))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            📅 {{ $no_data_message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- تنويه عن الشهر الحالي -->
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        ℹ ملاحظة: الشهر الحالي ({{ now()->format('Y-m') }}) لن يظهر في التقرير إلا بعد انتهائه واعتماده.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <!-- نموذج اختيار المشروع والفترة -->
                    <form action="{{ route('report.project_costs') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">اختر المشروع:</label>
                                <select name="project_id" class="form-control select2" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}"
                                            {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">من الشهر:</label>
                                <input type="month" name="start_month" class="form-control"
                                    value="{{ old('start_month') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">إلى الشهر:</label>
                                <input type="month" name="end_month" class="form-control" value="{{ old('end_month') }}"
                                    required>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">🔍 عرض التقرير</button>
                        </div>
                    </form>

                    <!-- عرض التقرير إذا وُجد -->
                    @if (isset($summary) && isset($reportDetails))
                        <div class="mt-4">
                            <h5 class="fw-bold mb-3 text-center"><i class="fas fa-chart-pie me-2"></i>تقرير تكلفة المشروع:
                                {{ $summary['project_name'] }}</h5>
                            <div class="row g-4 mb-4">
                                <div class="col-md-4">
                                    <div class="card bg-primary text-white text-center shadow-sm">
                                        <div class="card-body">
                                            <h6 class="fw-bold">عدد الموظفين</h6>
                                            <p class="fs-4 mb-0">{{ $summary['employee_count'] }} موظف</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-success text-white text-center shadow-sm">
                                        <div class="card-body">
                                            <h6 class="fw-bold">إجمالي المرتبات</h6>
                                            <p class="fs-4 mb-0">{{ number_format($summary['total_salaries'], 2) }} ل.د</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-info text-white text-center shadow-sm">
                                        <div class="card-body">
                                            <h6 class="fw-bold">الفترة</h6>
                                            <p class="fs-4 mb-0">{{ $summary['start_month'] }} إلى
                                                {{ $summary['end_month'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- زر الطباعة -->
                            <div class="text-center mb-3">
                                <button class="btn btn-dark" onclick="printProjectCostReport()">
                                    <i class="fas fa-print me-2"></i>طباعة التقرير
                                </button>
                            </div>

                            <!-- تفاصيل التقرير -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>الشهر</th>
                                            <th>عدد الموظفين</th>
                                            <th>إجمالي المرتبات</th>
                                            <th>تفاصيل الموظفين</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reportDetails as $detail)
                                            <tr>
                                                <td>{{ $detail['month'] }}</td>
                                                <td>{{ $detail['employee_count'] }}</td>
                                                <td>{{ number_format($detail['total_salary'], 2) }} ل.د</td>
                                                <td>
                                                    <button class="btn btn-outline-dark btn-sm" data-bs-toggle="collapse"
                                                        data-bs-target="#employeeDetails{{ $loop->iteration }}"
                                                        aria-expanded="false">
                                                        <i class="fas fa-chevron-down me-2"></i>عرض التفاصيل
                                                    </button>
                                                    <div class="collapse mt-2" id="employeeDetails{{ $loop->iteration }}">
                                                        <table class="table table-bordered table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>اسم الموظف</th>
                                                                    <th>الراتب الصافي</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($detail['employees'] as $employee)
                                                                    <tr>
                                                                        <td>{{ $employee['employee_name'] }}</td>
                                                                        <td>{{ number_format($employee['net_salary'], 2) }}
                                                                            ل.د</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- قسم الطباعة -->
                        <div id="print-project-cost-report" class="d-none print-section">
                            <style>
                                @media print {
                                    .print-section {
                                        font-family: 'Noto Sans Arabic', Arial, sans-serif;
                                        direction: rtl;
                                    }

                                    .minimal-print-table {
                                        width: 100%;
                                        border-collapse: collapse;
                                        font-size: 12px;
                                    }

                                    .minimal-print-table th,
                                    .minimal-print-table td {
                                        border: 1px solid #000;
                                        padding: 6px;
                                        text-align: center;
                                    }

                                    .minimal-print-table thead th {
                                        background-color: #343a40;
                                        color: white;
                                        -webkit-print-color-adjust: exact;
                                    }

                                    .report-header h2,
                                    .report-header h3 {
                                        margin: 5px 0;
                                        font-size: 16px;
                                    }

                                    .report-footer {
                                        margin-top: 10px;
                                        font-size: 10px;
                                    }

                                    img {
                                        max-height: 40px;
                                    }

                                    p {
                                        margin: 5px 0;
                                        font-size: 12px;
                                    }
                                }
                            </style>
                            <div class="container">
                                <div class="report-header text-center mb-2">
                                    <img src="{{ asset('/img/logoo.jpg') }}" alt="Company Logo" style="max-height: 40px;">
                                    <h2>{{ config('app.company_name') }}</h2>
                                    <h3>تقرير تكلفة المشروع: {{ $summary['project_name'] }}</h3>
                                    <h4>تاريخ التقرير: {{ now()->format('Y-m-d') }}</h4>
                                    <h4>الفترة: {{ $summary['start_month'] }} إلى {{ $summary['end_month'] }}</h4>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <p><strong>عدد الموظفين:</strong> {{ $summary['employee_count'] }} موظف</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>إجمالي المرتبات:</strong>
                                            {{ number_format($summary['total_salaries'], 2) }} ل.د</p>
                                    </div>
                                </div>
                                <table class="minimal-print-table">
                                    <thead>
                                        <tr>
                                            <th>الشهر</th>
                                            <th>عدد الموظفين</th>
                                            <th>إجمالي المرتبات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reportDetails as $detail)
                                            <tr>
                                                <td>{{ $detail['month'] }}</td>
                                                <td>{{ $detail['employee_count'] }}</td>
                                                <td>{{ number_format($detail['total_salary'], 2) }} ل.د</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="report-footer text-center mt-2">
                                    <p>تاريخ الطباعة: {{ now()->format('Y-m-d') }}</p>
                                    <p>توقيع مدير الموارد البشرية: ________________</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <style>
        body {
            font-family: 'Noto Sans Arabic', sans-serif;
            background-color: #f8fafc;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            color: #1f2a44;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            padding: 0.5rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.3);
        }

        .btn {
            border-radius: 6px;
            padding: 0.5rem 1rem;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
        }

        .select2-dropdown {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
    </style>

    <script>
        $(document).ready(function() {
            // تهيئة Select2
            $('.select2').select2({
                placeholder: "اختر مشروع",
                allowClear: true,
                dir: 'rtl',
                width: '100%'
            });
        });

        function printProjectCostReport() {
            var printContents = document.getElementById('print-project-cost-report').innerHTML;
            var newWin = window.open('', '_blank');
            newWin.document.write(`
                <html>
                <head>
                    <title>تقرير تكلفة المشروع</title>
                    <style>
                        body {
                            font-family: 'Noto Sans Arabic', Arial, sans-serif;
                            direction: rtl;
                            margin: 0;
                            padding: 20px;
                        }
                        .minimal-print-table {
                            width: 100%;
                            border-collapse: collapse;
                            font-size: 12px;
                        }
                        .minimal-print-table th,
                        .minimal-print-table td {
                            border: 1px solid #000;
                            padding: 6px;
                            text-align: center;
                        }
                        .minimal-print-table thead th {
                            background-color: #343a40;
                            color: white;
                        }
                        .report-header h2,
                        .report-header h3 {
                            margin: 5px 0;
                            font-size: 16px;
                        }
                        .report-footer {
                            margin-top: 10px;
                            font-size: 10px;
                        }
                        img {
                            max-height: 40px;
                        }
                        p {
                            margin: 5px 0;
                            font-size: 12px;
                        }
                        @media print {
                            @page {
                                margin: 1.5cm;
                            }
                        }
                    </style>
                </head>
                <body onload="window.print(); window.close();">
                    ${printContents}
                </body>
                </html>
            `);
            newWin.document.close();
        }
    </script>
@endsection
