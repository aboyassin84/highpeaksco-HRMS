@php
    use Carbon\Carbon;
@endphp

@extends('layouts.app')

@section('title', 'إدارة السُلف')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">💰 إدارة السُلف</h4>
                </div>
                <div class="card-body" id="container">
                    <!-- Messages -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- خيار التصفية -->
                    <div class="mb-3">
                        <label for="statusFilter" class="form-label">تصفية حسب الحالة:</label>
                        <select id="statusFilter" class="form-control">
                            <option value="active" selected>السلف النشطة</option>
                            <option value="completed">السلف المنتهية</option>
                            <option value="all">الكل</option>
                        </select>
                    </div>

                    <!-- تقرير إجماليات السلف -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-1 text-center"><i class="fas fa-chart-pie me-2"></i>تقرير إجماليات السلف</h5>
                        <p class="text-center text-muted mb-3" id="summaryFilterLabel">حسب السلف النشطة</p>
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <div class="card bg-dark text-white text-center shadow-sm">
                                    <div class="card-body py-3">
                                        <h6 class="fw-bold mb-2">عدد السلف</h6>
                                        <p class="fs-4 mb-0" id="statAdvanceCount">{{ $summary['advance_count'] ?? count($advances) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="card bg-primary text-white text-center shadow-sm">
                                    <div class="card-body py-3">
                                        <h6 class="fw-bold mb-2">عدد الموظفين</h6>
                                        <p class="fs-4 mb-0" id="statEmployeeCount">{{ $summary['employee_count'] }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="card bg-success text-white text-center shadow-sm">
                                    <div class="card-body py-3">
                                        <h6 class="fw-bold mb-2">المسدد</h6>
                                        <p class="fs-4 mb-0" id="statTotalPaid">{{ number_format($summary['total_paid'], 2) }} ل.د</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="card bg-danger text-white text-center shadow-sm">
                                    <div class="card-body py-3">
                                        <h6 class="fw-bold mb-2">المتبقي</h6>
                                        <p class="fs-4 mb-0" id="statTotalRemaining">{{ number_format($summary['total_remaining'], 2) }} ل.د</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- زر التفاصيل -->
                        <div class="text-center mt-3">
                            <button class="btn btn-outline-dark" data-bs-toggle="collapse" data-bs-target="#advanceDetails"
                                aria-expanded="false" aria-controls="advanceDetails">
                                <i class="fas fa-chevron-down me-2"></i>عرض التفاصيل
                            </button>
                            <button class="btn btn-dark ms-2" onclick="printAdvanceReport()">
                                <i class="fas fa-print me-2"></i>طباعة التقرير
                            </button>
                        </div>
                        <!-- جدول التفاصيل -->
                        <div class="collapse mt-3" id="advanceDetails">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center" id="advanceDetailsTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">اسم الموظف</th>
                                            <th class="text-center">إجمالي السلفة</th>
                                            <th class="text-center">المسدد</th>
                                            <th class="text-center">المتبقي</th>
                                            <th class="text-center">التقدم</th>
                                            <th class="text-center">عدد الأقساط</th>
                                            <th class="text-center">تاريخ البدء</th>
                                            <th class="text-center">الأشهر المؤجلة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($advanceDetails as $index => $detail)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $detail['employee_name'] }}</td>
                                                <td>{{ number_format($detail['amount'], 2) }} ل.د</td>
                                                <td class="text-success">{{ number_format($detail['paid_amount'], 2) }} ل.د
                                                </td>
                                                <td class="text-danger">{{ number_format($detail['remaining_amount'], 2) }}
                                                    ل.د</td>
                                                <td>
                                                    <div class="progress">
                                                        <div class="progress-bar bg-success" role="progressbar"
                                                            style="width: {{ $detail['progress'] }}%;"
                                                            aria-valuenow="{{ $detail['progress'] }}" aria-valuemin="0"
                                                            aria-valuemax="100">{{ round($detail['progress']) }}%</div>
                                                    </div>
                                                </td>
                                                <td>{{ $detail['installments_count'] }}</td>
                                                <td>{{ $detail['start_date'] }}</td>
                                                <td>
                                                    @if (!empty($detail['deferred_months']))
                                                        {{ implode(', ', $detail['deferred_months']) }}
                                                    @else
                                                        لا توجد
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- أزرار الإجراءات -->
                    <div class="mb-3 d-flex justify-content-between">
                        @can('إضافة')
                            <button class="btn btn-primary w-100 me-2" data-bs-toggle="modal" data-bs-target="#addAdvanceModal">
                                ➕ إضافة سلفة جديدة
                            </button>


                            <button class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#deferAdvanceModal">
                                ⏳ تأجيل خصم سلفة
                            </button>
                        @endcan
                    </div>

                    <!-- جدول السلُف -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center" id="advancesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الموظف</th>
                                    <th class="text-center">المبلغ</th>
                                    <th class="text-center">عدد الأشهر</th>
                                    <th class="text-center">الخصم الشهري</th>
                                    <th class="text-center">تاريخ البدء</th>
                                    <th class="text-center">الحالة</th>
                                    <th class="text-center">الأشهر المؤجلة</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($advances as $advance)
                                    @php
                                        $hasFinalizedDeductions = $advance
                                            ->deductions()
                                            ->whereHas('payroll', function ($query) {
                                                $query->where('status', 'finalized');
                                            })
                                            ->exists();
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $advance->employee->name }}</td>
                                        <td>{{ number_format($advance->amount, 2) }} ل.د</td>
                                        <td>{{ $advance->installments_count }}</td>
                                        <td>{{ number_format($advance->deduction_per_month, 2) }} ل.د</td>
                                        <td>{{ Carbon::parse($advance->start_date)->format('Y-m') }}</td>
                                        <td>
                                            @if ($advance->status === 'completed')
                                                <span class="badge bg-success">منتهية</span>
                                            @else
                                                <span class="badge bg-warning text-dark">نشطة</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($advance->deferrals->isNotEmpty())
                                                {{ implode(
                                                    ', ',
                                                    $advance->deferrals->pluck('deferred_month')->map(function ($date) {
                                                            return Carbon::parse($date)->format('Y-m');
                                                        })->toArray(),
                                                ) }}
                                                @foreach ($advance->deferrals as $deferral)
                                                    @php
                                                        $isDeferredMonthFinalized = \App\Models\Payroll::where(
                                                            'month',
                                                            Carbon::parse($deferral->deferred_month)->format('Y-m'),
                                                        )
                                                            ->where('status', 'finalized')
                                                            ->exists();
                                                    @endphp
                                                    @can('حذف')
                                                        <form action="{{ route('advances.remove_deferral', $deferral->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger btn-sm mt-1"
                                                                @if ($isDeferredMonthFinalized) disabled title="لا يمكن إزالة تأجيل شهر مغلق" @endif
                                                                onclick="return confirm('هل أنت متأكد من إزالة تأجيل هذا الشهر؟')">
                                                                🗑 إزالة
                                                                {{ Carbon::parse($deferral->deferred_month)->format('Y-m') }}
                                                            </button>
                                                        </form>
                                                    @endcan
                                                @endforeach
                                            @else
                                                <span>لا توجد أشهر مؤجلة</span>
                                            @endif
                                        </td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editAdvanceModal{{ $advance->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('advances.destroy', $advance->id) }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        @if ($hasFinalizedDeductions) disabled title="لا يمكن حذف السلفة لأنها مرتبطة برواتب مغلقة" @endif
                                                        onclick="return confirm('هل أنت متأكد من حذف هذه السلفة؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- Modal تعديل -->
                                    <div class="modal fade editAdvanceModal" id="editAdvanceModal{{ $advance->id }}"
                                        tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">✏ تعديل السلفة</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('advances.update', $advance->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">اختر الموظف:</label>
                                                                <select name="employee_id"
                                                                    class="form-control select2_edit" required>
                                                                    @foreach ($employees as $emp)
                                                                        <option value="{{ $emp->id }}"
                                                                            {{ $emp->id == $advance->employee_id ? 'selected' : '' }}>
                                                                            {{ $emp->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">المبلغ:</label>
                                                                <input type="number" step="0.01" name="amount"
                                                                    class="form-control" value="{{ $advance->amount }}"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">عدد الأشهر:</label>
                                                                <input type="number" name="installments_count"
                                                                    class="form-control"
                                                                    value="{{ $advance->installments_count }}" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">تاريخ البدء:</label>
                                                                <input type="month" name="start_date"
                                                                    class="form-control" min="{{ now()->subMonth()->format('Y-m') }}"
                                                                    value="{{ Carbon::parse($advance->start_date)->format('Y-m') }}"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50">💾
                                                                حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50"
                                                                data-bs-dismiss="modal">❌ إغلاق</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal إضافة سلفة جديدة -->
    <div class="modal fade" id="addAdvanceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة سلفة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('advances.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">اختر الموظف:</label>
                                <select name="employee_id" class="form-control select2" required>
                                    <option value="">أختر الموظف</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">المبلغ:</label>
                                <input type="number" step="0.01" name="amount" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">عدد الأشهر:</label>
                                <input type="number" name="installments_count" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">تاريخ البدء:</label>
                                <input type="month" name="start_date" class="form-control"
                                   min="{{ now()->subMonth()->format('Y-m') }}" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌
                                إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal تأجيل خصم سلفة -->
    <div class="modal fade" id="deferAdvanceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">⏳ تأجيل خصم سلفة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('advances.defer') }}" method="POST" id="deferAdvanceForm">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">اختر الموظف (اختياري):</label>
                                <select name="advance_id" class="form-control select2">
                                    <option value="all">تأجيل لجميع الموظفين</option>
                                    @foreach ($advances as $advance)
                                        <option value="{{ $advance->id }}">{{ $advance->employee->name }} -
                                            {{ number_format($advance->amount, 2) }} ل.د</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الشهر المؤجل:</label>
                                <input type="month" name="deferred_month" class="form-control"
                                    min="{{ now()->format('Y-m') }}" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-warning w-50">⏳ تأجيل</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌
                                إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- قسم الطباعة -->
    <div id="print-advance-report" class="d-none print-section">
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
                <h3>تقرير إجماليات السلف</h3>
                <h4>تاريخ التقرير: {{ now()->format('Y-m-d') }}</h4>
            </div>
            <div class="row mb-4">
                <div class="col-md-3">
                    <p><strong>عدد السلف:</strong> <span id="printAdvanceCount">{{ $summary['advance_count'] ?? count($advances) }}</span></p>
                </div>
                <div class="col-md-3">
                    <p><strong>عدد الموظفين:</strong> <span id="printEmployeeCount">{{ $summary['employee_count'] }}</span></p>
                </div>
                <div class="col-md-3">
                    <p><strong>المسدد:</strong> <span id="printTotalPaid">{{ number_format($summary['total_paid'], 2) }} ل.د</span></p>
                </div>
                <div class="col-md-3">
                    <p><strong>المتبقي:</strong> <span id="printTotalRemaining">{{ number_format($summary['total_remaining'], 2) }} ل.د</span></p>
                </div>
            </div>
            <table class="minimal-print-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الموظف</th>
                        <th>إجمالي السلفة</th>
                        <th>المسدد</th>
                        <th>المتبقي</th>
                        <th>التقدم</th>
                        <th>عدد الأقساط</th>
                        <th>تاريخ البدء</th>
                        <th>الأشهر المؤجلة</th>
                    </tr>
                </thead>
                <tbody id="printAdvanceDetailsBody">
                    @foreach ($advanceDetails as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail['employee_name'] }}</td>
                            <td>{{ number_format($detail['amount'], 2) }} ل.د</td>
                            <td>{{ number_format($detail['paid_amount'], 2) }} ل.د</td>
                            <td>{{ number_format($detail['remaining_amount'], 2) }} ل.د</td>
                            <td>{{ round($detail['progress']) }}%</td>
                            <td>{{ $detail['installments_count'] }}</td>
                            <td>{{ $detail['start_date'] }}</td>
                            <td>
                                @if (!empty($detail['deferred_months']))
                                    {{ implode(', ', $detail['deferred_months']) }}
                                @else
                                    لا توجد
                                @endif
                            </td>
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

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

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
            line-height: 35px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
        }

        .select2-dropdown {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }

        .progress {
            height: 20px;
            background-color: #e9ecef;
            border-radius: 4px;
        }

        .progress-bar {
            transition: width 0.6s ease;
        }
    </style>

    <script>
        $(document).ready(function() {
            // تهيئة DataTables
            $('#advancesTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json'
                },
                columnDefs: [{
                        orderable: false,
                        targets: -1
                    } // تعطيل الترتيب على عمود الإجراءات
                ]
            });

            $('#advanceDetailsTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json'
                }
            });

            // إعداد CSRF لكل طلبات AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Select2 في مودال الإضافة
            $('#addAdvanceModal').on('shown.bs.modal', function() {
                $(this).find('.select2').select2({
                    dropdownParent: $('#addAdvanceModal .modal-content'),
                    placeholder: "اختر موظف",
                    allowClear: true,
                    dir: 'rtl',
                    width: '100%'
                });
            });

            // Select2 في مودال التأجيل
            $('#deferAdvanceModal').on('shown.bs.modal', function() {
                $(this).find('.select2').select2({
                    dropdownParent: $('#deferAdvanceModal .modal-content'),
                    placeholder: "اختر موظف أو اتركه فارغًا للجميع",
                    allowClear: true,
                    dir: 'rtl',
                    width: '100%'
                });
            });

            // Select2 في جميع مودالات التعديل
            $('.editAdvanceModal').on('shown.bs.modal', function() {
                $(this).find('.select2_edit').select2({
                    dropdownParent: $(this).find('.modal-content'),
                    placeholder: "اختر موظف",
                    allowClear: true,
                    dir: 'rtl',
                    width: '100%'
                });
            });

            $('#statusFilter').on('change', filterAdvances);

            // التحقق من صحة نموذج التأجيل
            $('#deferAdvanceForm').on('submit', function(e) {
                var advanceId = $('select[name="advance_id"]').val();
                var deferredMonth = $('input[name="deferred_month"]').val();
                if (!advanceId && !deferredMonth) {
                    alert('يرجى اختيار موظف أو تأجيل لجميع الموظفين وتحديد الشهر المؤجل.');
                    e.preventDefault();
                    return false;
                }
                if (!deferredMonth) {
                    alert('يرجى تحديد الشهر المؤجل.');
                    e.preventDefault();
                    return false;
                }
            });
        });

        function formatAdvanceMoney(value) {
            return Number(value || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' ل.د';
        }

        function statusLabel(status) {
            if (status === 'completed') {
                return 'حسب السلف المنتهية';
            }
            if (status === 'all') {
                return 'حسب كل السلف';
            }
            return 'حسب السلف النشطة';
        }

        function updateAdvanceSummary(summary, status) {
            summary = summary || {};
            $('#statAdvanceCount').text(summary.advance_count || 0);
            $('#statEmployeeCount').text(summary.employee_count || 0);
            $('#statTotalPaid').text(formatAdvanceMoney(summary.total_paid));
            $('#statTotalRemaining').text(formatAdvanceMoney(summary.total_remaining));
            $('#summaryFilterLabel').text(statusLabel(status));
            $('#printAdvanceCount').text(summary.advance_count || 0);
            $('#printEmployeeCount').text(summary.employee_count || 0);
            $('#printTotalPaid').text(formatAdvanceMoney(summary.total_paid));
            $('#printTotalRemaining').text(formatAdvanceMoney(summary.total_remaining));
        }

        function filterAdvances() {
            var status = $('#statusFilter').val();
            $.ajax({
                url: '{{ route('advances.filter', '__ID__') }}'.replace('__ID__', status),
                method: 'GET',
                success: function(response) {
                    updateAdvanceSummary(response.summary, status);

                    var advancesTable = $('#advancesTable').DataTable();
                    advancesTable.clear();
                    $.each(response.advances, function(index, advance) {
                        var deferredMonths = advance.deferrals.length > 0 ?
                            advance.deferrals.map(d => new Date(d.deferred_month).toLocaleDateString(
                                'ar-EG', {
                                    year: 'numeric',
                                    month: '2-digit'
                                })).join(', ') :
                            'لا توجد أشهر مؤجلة';
                        var hasFinalizedDeductions = (advance.deductions || []).some(d => d.payroll && d.payroll
                            .status === 'finalized');
                        var statusBadge = advance.status === 'completed' ?
                            '<span class="badge bg-success">منتهية</span>' :
                            '<span class="badge bg-warning text-dark">نشطة</span>';
                        var actions = `
                        @can('تعديل')
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editAdvanceModal${advance.id}">
                                ✏ تعديل
                            </button>
                            @endcan
                            @can('حذف')
                            <form action="${'{{ route('advances.destroy', '__ID__') }}'.replace('__ID__', advance.id)}" method="POST" class="d-inline delete-form">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="_token" value="${$('meta[name="csrf-token"]').attr('content')}">
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        ${hasFinalizedDeductions ? 'disabled title="لا يمكن حذف السلفة لأنها مرتبطة برواتب مغلقة"' : ''}
                                        onclick="return confirm('هل أنت متأكد من حذف هذه السلفة؟')">
                                    🗑 حذف
                                </button>
                            </form>
                            @endcan
                        `;
                        var startYm = (advance.start_date || '').toString().slice(0, 7);
                        advancesTable.row.add([
                            index + 1,
                            advance.employee ? advance.employee.name : '',
                            formatAdvanceMoney(advance.amount),
                            advance.installments_count,
                            formatAdvanceMoney(advance.deduction_per_month),
                            startYm,
                            statusBadge,
                            deferredMonths,
                            actions
                        ]);
                    });
                    advancesTable.draw();

                    var detailsTable = $('#advanceDetailsTable').DataTable();
                    detailsTable.clear();
                    var printRows = '';
                    $.each(response.advanceDetails, function(index, detail) {
                        var deferredMonths = detail.deferred_months.length > 0 ?
                            detail.deferred_months.join(', ') :
                            'لا توجد';
                        detailsTable.row.add([
                            index + 1,
                            detail.employee_name,
                            formatAdvanceMoney(detail.amount),
                            formatAdvanceMoney(detail.paid_amount),
                            formatAdvanceMoney(detail.remaining_amount),
                            `<div class="progress"><div class="progress-bar bg-success" role="progressbar" style="width: ${detail.progress}%;" aria-valuenow="${detail.progress}" aria-valuemin="0" aria-valuemax="100">${Math.round(detail.progress)}%</div></div>`,
                            detail.installments_count,
                            detail.start_date,
                            deferredMonths
                        ]);
                        printRows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${detail.employee_name}</td>
                                <td>${formatAdvanceMoney(detail.amount)}</td>
                                <td>${formatAdvanceMoney(detail.paid_amount)}</td>
                                <td>${formatAdvanceMoney(detail.remaining_amount)}</td>
                                <td>${Math.round(detail.progress)}%</td>
                                <td>${detail.installments_count}</td>
                                <td>${detail.start_date}</td>
                                <td>${deferredMonths}</td>
                            </tr>
                        `;
                    });
                    detailsTable.draw();
                    $('#printAdvanceDetailsBody').html(printRows);
                },
                error: function(xhr, status, error) {
                    alert('حدث خطأ أثناء جلب البيانات: ' + xhr.responseText);
                }
            });
        }

        function printAdvanceReport() {
            var printContents = document.getElementById('print-advance-report').innerHTML;
            var newWin = window.open('', '_blank');
            newWin.document.write(`
                <html>
                <head>
                    <title>تقرير إجماليات السلف</title>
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

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
