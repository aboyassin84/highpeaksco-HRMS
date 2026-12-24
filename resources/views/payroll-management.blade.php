@extends('layouts.app')
@section('title', 'إدارة صرف المرتبات - قسم الحسابات')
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
        .paid-row {
            background-color: #d4edda !important;
            text-decoration: line-through;
            opacity: 0.7;
        }
        .excluded-row {
            background-color: #fff3cd !important;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .tab-content {
            padding: 20px 0;
        }
        .nav-tabs .nav-item {
            margin-bottom: -1px;
        }
        .totals-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        .totals-section .total-card {
            flex: 1;
            min-width: 200px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .tab-totals {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        @media print {
            .no-print { display: none !important; }
            .print-section { display: block !important; }
            body { font-size: 12pt; }
            .table { font-size: 10pt; }
        }
    </style>

    <div class="container-fluid py-4">
        <div class="card summary-card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0 text-center">
                    <i class="fas fa-money-bill-wave me-2"></i>إدارة صرف المرتبات - قسم الحسابات
                </h4>
            </div>
            <div class="card-body" id="container">
                <!-- فلترة متقدمة -->
                <div class="filter-section no-print">
                    <form id="summaryFilterForm" method="GET" action="{{ route('payroll.management') }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="month" class="form-label">الشهر</label>
                                <input type="month" class="form-control" id="month" name="month" 
                                    value="{{ $filters['month'] }}" required>
                            </div>
                            <div class="col-md-4">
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
                            <div class="col-md-4">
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
                            <div class="col-md-4">
                                <label for="payment_status" class="form-label">حالة الصرف</label>
                                <select name="payment_status" id="payment_status" class="form-select">
                                    <option value="all">الكل</option>
                                    <option value="pending" {{ $filters['payment_status'] == 'pending' ? 'selected' : '' }}>لم يتم الصرف</option>
                                    <option value="paid" {{ $filters['payment_status'] == 'paid' ? 'selected' : '' }}>تم الصرف</option>
                                    <option value="excluded" {{ $filters['payment_status'] == 'excluded' ? 'selected' : '' }}>مستثنى من الصرف</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="exchange_rate" class="form-label">سعر صرف USD إلى LYD</label>
                                <input type="number" step="0.01" class="form-control" id="exchange_rate" name="exchange_rate" 
                                    value="{{ $filters['exchange_rate'] ?? '' }}" placeholder="مثال: 5.00">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-filter me-1"></i> تطبيق
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- الإجماليات العامة -->
                <div class="totals-section no-print">
                    <div class="total-card">
                        <h6 class="mb-2">إجمالي الموظفين</h6>
                        <h4 class="mb-0">{{ $totals['all']['employees'] }}</h4>
                    </div>
                    <div class="total-card currency-card currency-lyd">
                        <h6 class="mb-2">إجمالي LYD</h6>
                        <h4 class="mb-0">{{ number_format($totals['lyd']['net_salary'], 2) }} LYD</h4>
                        <div class="text-muted small">{{ $totals['lyd']['employees'] }} موظف</div>
                    </div>
                    <div class="total-card currency-card currency-usd">
                        <h6 class="mb-2">إجمالي USD</h6>
                        <h4 class="mb-0">{{ number_format($totals['usd']['net_salary'], 2) }} USD</h4>
                        <div class="text-muted small">{{ $totals['usd']['employees'] }} موظف</div>
                    </div>
                    @if($filters['exchange_rate'] || $totals['paid']['converted_to_lyd'] > 0)
                    <div class="total-card currency-card currency-lyd">
                        <h6 class="mb-2">إجمالي LYD (بعد التحويل)</h6>
                        <h4 class="mb-0">{{ number_format($totals['total_lyd'], 2) }} LYD</h4>
                        <div class="text-muted small">سعر الصرف: {{ $filters['exchange_rate'] ?? 'مسجل' }} LYD/USD</div>
                    </div>
                    @endif
                </div>

                <!-- أزرار التحكم الرئيسية -->
                <div class="d-flex justify-content-between mb-3 no-print">
                    <div>
                        <button class="btn btn-sm btn-success" onclick="payAll()">
                            <i class="fas fa-check-circle me-1"></i> صرف الكل
                        </button>
                    </div>
                    <div>
                        <button class="btn btn-sm btn-primary" onclick="printSummary()">
                            <i class="fas fa-print me-1"></i> طباعة التقرير
                        </button>
                        <button class="btn btn-sm btn-info" onclick="exportToExcel()">
                            <i class="fas fa-file-excel me-1"></i> تصدير Excel
                        </button>
                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#employeeStatementModal">
                            <i class="fas fa-file-invoice me-1"></i> كشف حساب موظف
                        </button>
                    </div>
                </div>

                <!-- تبويبات للتبديل بين القوائم -->
                <ul class="nav nav-tabs no-print" id="payrollTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                            لم يتم الصرف ({{ count($pendingPayments) }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="paid-tab" data-bs-toggle="tab" data-bs-target="#paid" type="button" role="tab">
                            تم الصرف ({{ count($paidPayments) }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="excluded-tab" data-bs-toggle="tab" data-bs-target="#excluded" type="button" role="tab">
                            مستبعدون ({{ count($excludedPayments) }})
                        </button>
                    </li>
                </ul>

                <!-- محتوى التبويبات -->
                <div class="tab-content" id="payrollTabsContent">
                    <!-- تبويب لم يتم الصرف -->
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">
                        <div class="tab-totals no-print">
                            <div class="row">
                                <div class="col-md-3"><strong>عدد الموظفين:</strong> {{ $totals['pending']['employees'] }}</div>
                                <div class="col-md-3"><strong>إجمالي LYD:</strong> {{ number_format($totals['pending']['lyd']['net_salary'], 2) }} LYD ({{ $totals['pending']['lyd']['employees'] }} موظف)</div>
                                <div class="col-md-3"><strong>إجمالي USD:</strong> {{ number_format($totals['pending']['usd']['net_salary'], 2) }} USD ({{ $totals['pending']['usd']['employees'] }} موظف)</div>
                                @if($filters['exchange_rate'])
                                <div class="col-md-3"><strong>إجمالي LYD (بعد التحويل):</strong> {{ number_format($totals['pending']['total_lyd'], 2) }} LYD</div>
                                @endif
                            </div>
                        </div>
                        <div class="table-responsive">
                            @if(count($pendingPayments) > 0)
                            <table class="table table-hover table-bordered table-sm" id="pendingTable">
                                <thead class="table-warning">
                                    <tr>
                                        <th width="50px">
                                            <input type="checkbox" id="selectAllPending" onchange="toggleSelectAll('pending')">
                                        </th>
                                        <th>#</th>
                                        <th>الموظف</th>
                                        <th>القسم</th>
                                        <th>المشروع</th>
                                        <th>أيام الحضور</th>
                                        <th>العملة</th>
                                        <th>المرتب الأساسي</th>
                                        <th>المرتب النهائي</th>
                                        <th>بدل الإعاشة</th>
                                        @if($filters['exchange_rate'])
                                        <th>المرتب النهائي (LYD)</th>
                                        @endif
                                        <th width="150px">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingPayments as $index => $data)
                                    <tr id="row-{{ $data['employee_id'] }}">
                                        <td>
                                            <input type="checkbox" class="row-checkbox" data-id="{{ $data['employee_id'] }}" data-amount="{{ $data['net_salary'] }}" data-currency="{{ $data['currency'] }}" data-meal-lyd="{{ \App\Support\MealAllowanceAmounts::separateLyd($data) }}">
                                        </td>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $data['employee_name'] }}</td>
                                        <td>{{ $data['department_name'] }}</td>
                                        <td>{{ $data['project_name'] }}</td>
                                        <td>{{ $data['actual_working_days'] }}</td>
                                        <td>{{ $data['currency'] }}</td>
                                        <td>{{ number_format($data['base_salary'], 2) }}</td>
                                        <td class="fw-bold">{{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}</td>
                                        <td>
                                            @php $mealRow = \App\Support\MealAllowanceAmounts::fromRow($data); @endphp
                                            {{ $mealRow['lyd'] > 0 ? number_format($mealRow['lyd'], 2) . ' LYD' : '—' }}
                                        </td>
                                        @if($filters['exchange_rate'])
                                        <td>
                                            {{ number_format($data['currency'] === 'USD' ? $data['net_salary'] * $filters['exchange_rate'] : $data['net_salary'], 2) }} LYD
                                            @if(\App\Support\MealAllowanceAmounts::separateLyd($data) > 0)
                                                <br><small>+ {{ number_format(\App\Support\MealAllowanceAmounts::separateLyd($data), 2) }} إعاشة</small>
                                            @endif
                                        </td>
                                        @endif
                                        <td class="action-buttons">
                                            <button class="btn btn-sm btn-success" onclick="markAsPaid({{ $data['employee_id'] }})">
                                                <i class="fas fa-check"></i> صرف
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="excludeFromPayment({{ $data['employee_id'] }})">
                                                <i class="fas fa-ban"></i> استبعاد
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-info">
                                        <td colspan="2">
                                            <button class="btn btn-sm btn-success" onclick="paySelected()">
                                                صرف المحدد
                                            </button>
                                        </td>
                                        <td colspan="{{ $filters['exchange_rate'] ? 4 : 3 }}" class="text-center">
                                            <span id="selectedCount">0</span> موظف محدد | 
                                            <span id="selectedAmount">0.00 LYD + 0.00 USD</span>
                                        </td>
                                        <td colspan="{{ $filters['exchange_rate'] ? 5 : 4 }}" class="text-center">
                                            الإجمالي: {{ number_format($totals['pending']['lyd']['net_salary'], 2) }} LYD + {{ number_format($totals['pending']['usd']['net_salary'], 2) }} USD
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            @else
                            <div class="alert alert-info text-center mt-3">
                                <i class="fas fa-info-circle me-2"></i> لا توجد مرتبات pending للعرض
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- تبويب تم الصرف -->
                    <div class="tab-pane fade" id="paid" role="tabpanel">
                        <div class="tab-totals no-print">
                            <div class="row">
                                <div class="col-md-3"><strong>عدد الموظفين:</strong> {{ $totals['paid']['employees'] }}</div>
                                <div class="col-md-3"><strong>إجمالي LYD:</strong> {{ number_format($totals['paid']['lyd']['net_salary'], 2) }} LYD ({{ $totals['paid']['lyd']['employees'] }} موظف)</div>
                                <div class="col-md-3"><strong>إجمالي USD:</strong> {{ number_format($totals['paid']['usd']['net_salary'], 2) }} USD ({{ $totals['paid']['usd']['employees'] }} موظف)</div>
                                @if($totals['paid']['converted_to_lyd'] > 0 || $filters['exchange_rate'])
                                <div class="col-md-3"><strong>إجمالي LYD (بعد التحويل):</strong> {{ number_format($totals['paid']['total_lyd'], 2) }} LYD</div>
                                @endif
                            </div>
                        </div>
                        <div class="table-responsive">
                            @if(count($paidPayments) > 0)
                            <table class="table table-hover table-bordered table-sm" id="paidTable">
                                <thead class="table-success">
                                    <tr>
                                        <th>#</th>
                                        <th>الموظف</th>
                                        <th>القسم</th>
                                        <th>المشروع</th>
                                        <th>أيام الحضور</th>
                                        <th>العملة</th>
                                        <th>المرتب النهائي</th>
                                        <th>بدل الإعاشة</th>
                                        <th>المرتب بالدينار</th>
                                        <th>سعر الصرف</th>
                                        <th>تاريخ الصرف</th>
                                        <th>بواسطة</th>
                                        <th width="100px">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paidPayments as $index => $data)
                                    <tr class="paid-row">
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $data['employee_name'] }}</td>
                                        <td>{{ $data['department_name'] }}</td>
                                        <td>{{ $data['project_name'] }}</td>
                                        <td>{{ $data['actual_working_days'] }}</td>
                                        <td>{{ $data['currency'] }}</td>
                                        <td class="fw-bold">{{ number_format($data['paid_amount'], 2) }} {{ $data['currency'] }}</td>
                                        <td>{{ \App\Support\MealAllowanceAmounts::separateLyd($data) > 0 ? number_format(\App\Support\MealAllowanceAmounts::separateLyd($data), 2) . ' LYD' : '—' }}</td>
                                        <td>{{ number_format($data['paid_amount_lyd'], 2) }} LYD</td>
                                        <td>{{ $data['exchange_rate'] ? number_format($data['exchange_rate'], 2) : 'N/A' }}</td>
                                        <td>{{ $data['paid_at'] ? \Carbon\Carbon::parse($data['paid_at'])->format('Y-m-d H:i') : 'N/A' }}</td>
                                        <td>{{ $data['paid_by_name'] ?? 'N/A' }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" onclick="undoPayment({{ $data['employee_id'] }})">
                                                <i class="fas fa-undo"></i> تراجع
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="alert alert-info text-center mt-3">
                                <i class="fas fa-info-circle me-2"></i> لا توجد مدفوعات للعرض
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- تبويب المستبعدون -->
                    <div class="tab-pane fade" id="excluded" role="tabpanel">
                        <div class="tab-totals no-print">
                            <div class="row">
                                <div class="col-md-3"><strong>عدد الموظفين:</strong> {{ $totals['excluded']['employees'] }}</div>
                                <div class="col-md-3"><strong>إجمالي LYD:</strong> {{ number_format($totals['excluded']['lyd']['net_salary'], 2) }} LYD ({{ $totals['excluded']['lyd']['employees'] }} موظف)</div>
                                <div class="col-md-3"><strong>إجمالي USD:</strong> {{ number_format($totals['excluded']['usd']['net_salary'], 2) }} USD ({{ $totals['excluded']['usd']['employees'] }} موظف)</div>
                                @if($filters['exchange_rate'])
                                <div class="col-md-3"><strong>إجمالي LYD (بعد التحويل):</strong> {{ number_format($totals['excluded']['total_lyd'], 2) }} LYD</div>
                                @endif
                            </div>
                        </div>
                        <div class="table-responsive">
                            @if(count($excludedPayments) > 0)
                            <table class="table table-hover table-bordered table-sm" id="excludedTable">
                                <thead class="table-danger">
                                    <tr>
                                        <th>#</th>
                                        <th>الموظف</th>
                                        <th>القسم</th>
                                        <th>المشروع</th>
                                        <th>أيام الحضور</th>
                                        <th>العملة</th>
                                        <th>المرتب النهائي</th>
                                        @if($filters['exchange_rate'])
                                        <th>المرتب النهائي (LYD)</th>
                                        @endif
                                        <th>سبب الاستبعاد</th>
                                        <th>تاريخ الاستبعاد</th>
                                        <th width="100px">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($excludedPayments as $index => $data)
                                    <tr class="excluded-row">
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $data['employee_name'] }}</td>
                                        <td>{{ $data['department_name'] }}</td>
                                        <td>{{ $data['project_name'] }}</td>
                                        <td>{{ $data['actual_working_days'] }}</td>
                                        <td>{{ $data['currency'] }}</td>
                                        <td class="fw-bold">{{ number_format($data['net_salary'], 2) }}</td>
                                        @if($filters['exchange_rate'])
                                        <td>{{ number_format($data['currency'] === 'USD' ? $data['net_salary'] * $filters['exchange_rate'] : $data['net_salary'], 2) }} LYD</td>
                                        @endif
                                        <td>{{ $data['exclusion_reason'] ?? 'غير محدد' }}</td>
                                        <td>{{ $data['excluded_at'] ? \Carbon\Carbon::parse($data['excluded_at'])->format('Y-m-d H:i') : 'N/A' }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="includeForPayment({{ $data['employee_id'] }})">
                                                <i class="fas fa-redo"></i> إعادة إدراج
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="alert alert-info text-center mt-3">
                                <i class="fas fa-info-circle me-2"></i> لا توجد استبعادات للعرض
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal كشف حساب الموظف -->
    <div class="modal fade" id="employeeStatementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">كشف حساب الموظف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="employeeStatementForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_id" class="form-label">الموظف</label>
                                    <select class="form-select" id="employee_id" name="employee_id" required>
                                        <option value="">اختر الموظف</option>
                                        @foreach($allEmployees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">من تاريخ</label>
                                    <input type="month" class="form-control" id="start_date" name="start_date" value="{{ date('Y-m', strtotime('-6 months')) }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">إلى تاريخ</label>
                                    <input type="month" class="form-control" id="end_date" name="end_date" value="{{ date('Y-m') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="modal_exchange_rate" class="form-label">سعر صرف USD إلى LYD</label>
                                <input type="number" step="0.01" class="form-control" id="modal_exchange_rate" name="exchange_rate" 
                                    value="{{ $filters['exchange_rate'] ?? '' }}" placeholder="مثال: 5.00">
                            </div>
                        </div>
                    </form>
                    <div id="statementResult" class="mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="button" class="btn btn-primary" onclick="generateEmployeeStatement()">عرض الكشف</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedEmployees = {
            pending: [],
            lydAmount: 0,
            usdAmount: 0
        };

        function updateSelectionSummary() {
            const checkboxes = document.querySelectorAll('#pendingTable .row-checkbox:checked');
            selectedEmployees.pending = Array.from(checkboxes).map(cb => cb.dataset.id);
            
            selectedEmployees.lydAmount = 0;
            selectedEmployees.usdAmount = 0;
            
            checkboxes.forEach(cb => {
                const amount = parseFloat(cb.dataset.amount) || 0;
                const mealLyd = parseFloat(cb.dataset.mealLyd) || 0;
                selectedEmployees.lydAmount += mealLyd;
                if (cb.dataset.currency === 'LYD') {
                    selectedEmployees.lydAmount += amount;
                } else {
                    selectedEmployees.usdAmount += amount;
                }
            });
            
            document.getElementById('selectedCount').textContent = selectedEmployees.pending.length;
            document.getElementById('selectedAmount').textContent = 
                `${selectedEmployees.lydAmount.toFixed(2)} LYD + ${selectedEmployees.usdAmount.toFixed(2)} USD`;
        }

        function toggleSelectAll(type) {
            const selectAll = document.getElementById(`selectAll${type.charAt(0).toUpperCase() + type.slice(1)}`);
            const checkboxes = document.querySelectorAll(`#${type}Table .row-checkbox`);
            
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            
            updateSelectionSummary();
        }

        function markAsPaid(employeeId) {
            if (confirm('هل تريد تأكيد صرف المرتب لهذا الموظف؟')) {
                const exchangeRate = document.getElementById('exchange_rate').value;
                $.ajax({
                    url: '{{ route("payroll.markAsPaid") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_id: employeeId,
                        month: '{{ $filters["month"] }}',
                        exchange_rate: exchangeRate || null
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('تم صرف المرتب بنجاح');
                            location.reload();
                        } else {
                            alert('حدث خطأ: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('حدث خطأ أثناء عملية الصرف');
                    }
                });
            }
        }

        function excludeFromPayment(employeeId) {
            const reason = prompt('الرجاء إدخال سبب الاستبعاد:');
            if (reason) {
                $.ajax({
                    url: '{{ route("payroll.excludeFromPayment") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_id: employeeId,
                        month: '{{ $filters["month"] }}',
                        reason: reason
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('تم استبعاد الموظف بنجاح');
                            location.reload();
                        } else {
                            alert('حدث خطأ: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('حدث خطأ أثناء عملية الاستبعاد');
                    }
                });
            }
        }

        function undoPayment(employeeId) {
            if (confirm('هل تريد التراجع عن صرف المرتب لهذا الموظف؟')) {
                $.ajax({
                    url: '{{ route("payroll.undoPayment") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_id: employeeId,
                        month: '{{ $filters["month"] }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('تم التراجع عن الصرف بنجاح');
                            location.reload();
                        } else {
                            alert('حدث خطأ: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('حدث خطأ أثناء عملية التراجع');
                    }
                });
            }
        }

        function includeForPayment(employeeId) {
            if (confirm('هل تريد إعادة إدراج هذا الموظف للصرف؟')) {
                $.ajax({
                    url: '{{ route("payroll.includeForPayment") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_id: employeeId,
                        month: '{{ $filters["month"] }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('تم إعادة إدراج الموظف بنجاح');
                            location.reload();
                        } else {
                            alert('حدث خطأ: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('حدث خطأ أثناء العملية');
                    }
                });
            }
        }

        function paySelected() {
            if (selectedEmployees.pending.length === 0) {
                alert('لم يتم تحديد أي موظفين للصرف');
                return;
            }
            
            const exchangeRate = document.getElementById('exchange_rate').value;
            if (confirm(`هل تريد صرف المرتب لـ ${selectedEmployees.pending.length} موظفين بمبلغ إجمالي ${selectedEmployees.lydAmount.toFixed(2)} LYD + ${selectedEmployees.usdAmount.toFixed(2)} USD؟`)) {
                $.ajax({
                    url: '{{ route("payroll.paySelected") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_ids: selectedEmployees.pending,
                        month: '{{ $filters["month"] }}',
                        exchange_rate: exchangeRate || null
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('تم صرف المرتب للموظفين المحددين بنجاح');
                            location.reload();
                        } else {
                            alert('حدث خطأ: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('حدث خطأ أثناء عملية الصرف');
                    }
                });
            }
        }

        function payAll() {
            updateSelectionSummary();
            if (selectedEmployees.pending.length === 0) {
                alert('لا توجد مرتبات معلقة للصرف');
                return;
            }
            const exchangeRate = document.getElementById('exchange_rate').value;
            if (confirm(`هل تريد صرف المرتب لـ ${selectedEmployees.pending.length} موظفين بمبلغ إجمالي ${selectedEmployees.lydAmount.toFixed(2)} LYD + ${selectedEmployees.usdAmount.toFixed(2)} USD؟`)) {
                $.ajax({
                    url: '{{ route("payroll.payAll") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        month: '{{ $filters["month"] }}',
                        exchange_rate: exchangeRate || null
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('تم صرف جميع المرتبات بنجاح');
                            location.reload();
                        } else {
                            alert('حدث خطأ: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('حدث خطأ أثناء عملية الصرف');
                    }
                });
            }
        }

        function generateEmployeeStatement() {
            const employeeId = document.getElementById('employee_id').value;
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const exchangeRate = document.getElementById('modal_exchange_rate').value;
            
            if (!employeeId) {
                alert('الرجاء اختيار موظف');
                return;
            }
            
            $.ajax({
                url: '{{ route("payroll.employeeStatement") }}',
                method: 'GET',
                data: {
                    employee_id: employeeId,
                    start_date: startDate,
                    end_date: endDate,
                    exchange_rate: exchangeRate || null
                },
                success: function(response) {
                    document.getElementById('statementResult').innerHTML = response;
                },
                error: function() {
                    alert('حدث خطأ أثناء توليد كشف الحساب');
                }
            });
        }

        function printSummary() {
            window.print();
        }

        function exportToExcel() {
            let html = `
                <table border="1">
                    <tr>
                        <th colspan="${{ $filters['exchange_rate'] ? 10 : 9 }}">إدارة المرتبات - {{ $filters['month'] }}</th>
                    </tr>
                    <tr>
                        <th colspan="5"></th>
                        <th>إجمالي الموظفين</th>
                        <th>{{ $totals['all']['employees'] }}</th>
                        <th>إجمالي LYD</th>
                        <th>{{ number_format($totals['lyd']['net_salary'], 2) }} LYD</th>
                        <th>إجمالي USD</th>
                        <th>{{ number_format($totals['usd']['net_salary'], 2) }} USD</th>
                        @if($filters['exchange_rate'])
                        <th>إجمالي LYD (بعد التحويل)</th>
                        <th>{{ number_format($totals['total_lyd'], 2) }} LYD</th>
                        @endif
                    </tr>
                    <tr><td colspan="${{ $filters['exchange_rate'] ? 10 : 9 }}"></td></tr>
                    <tr><th colspan="${{ $filters['exchange_rate'] ? 10 : 9 }}">لم يتم الصرف</th></tr>
                    <tr>
                        <th>#</th>
                        <th>الموظف</th>
                        <th>القسم</th>
                        <th>المشروع</th>
                        <th>أيام الحضور</th>
                        <th>العملة</th>
                        <th>المرتب الأساسي</th>
                        <th>المرتب النهائي</th>
                        @if($filters['exchange_rate'])
                        <th>المرتب النهائي (LYD)</th>
                        @endif
                    </tr>
            `;
            
            @foreach($pendingPayments as $index => $data)
            html += `
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data['employee_name'] }}</td>
                    <td>{{ $data['department_name'] }}</td>
                    <td>{{ $data['project_name'] }}</td>
                    <td>{{ $data['actual_working_days'] }}</td>
                    <td>{{ $data['currency'] }}</td>
                    <td>{{ number_format($data['base_salary'], 2) }}</td>
                    <td>{{ number_format($data['net_salary'], 2) }}</td>
                    @if($filters['exchange_rate'])
                    <td>{{ number_format($data['currency'] === 'USD' ? $data['net_salary'] * $filters['exchange_rate'] : $data['net_salary'], 2) }} LYD</td>
                    @endif
                </tr>
            `;
            @endforeach
            
            html += `
                <tr><td colspan="${{ $filters['exchange_rate'] ? 10 : 9 }}"></td></tr>
                <tr><th colspan="${{ $filters['exchange_rate'] ? 10 : 9 }}">تم الصرف</th></tr>
                <tr>
                    <th>#</th>
                    <th>الموظف</th>
                    <th>القسم</th>
                    <th>المشروع</th>
                    <th>أيام الحضور</th>
                    <th>العملة</th>
                    <th>المرتب النهائي</th>
                    <th>المرتب النهائي (LYD)</th>
                    <th>سعر الصرف</th>
                    <th>تاريخ الصرف</th>
                    <th>بواسطة</th>
                </tr>
            `;
            
            @foreach($paidPayments as $index => $data)
            html += `
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data['employee_name'] }}</td>
                    <td>{{ $data['department_name'] }}</td>
                    <td>{{ $data['project_name'] }}</td>
                    <td>{{ $data['actual_working_days'] }}</td>
                    <td>{{ $data['currency'] }}</td>
                    <td>{{ number_format($data['paid_amount'], 2) }}</td>
                    <td>{{ number_format($data['paid_amount_lyd'], 2) }} LYD</td>
                    <td>{{ $data['exchange_rate'] ? number_format($data['exchange_rate'], 2) : 'N/A' }}</td>
                    <td>{{ $data['paid_at'] ? \Carbon\Carbon::parse($data['paid_at'])->format('Y-m-d H:i') : 'N/A' }}</td>
                    <td>{{ $data['paid_by_name'] ?? 'N/A' }}</td>
                </tr>
            `;
            @endforeach
            
            html += `
                <tr><td colspan="${{ $filters['exchange_rate'] ? 10 : 9 }}"></td></tr>
                <tr><th colspan="${{ $filters['exchange_rate'] ? 10 : 9 }}">مستبعدون</th></tr>
                <tr>
                    <th>#</th>
                    <th>الموظف</th>
                    <th>القسم</th>
                    <th>المشروع</th>
                    <th>أيام الحضور</th>
                    <th>العملة</th>
                    <th>المرتب النهائي</th>
                    @if($filters['exchange_rate'])
                    <th>المرتب النهائي (LYD)</th>
                    @endif
                    <th>سبب الاستبعاد</th>
                    <th>تاريخ الاستبعاد</th>
                </tr>
            `;
            
            @foreach($excludedPayments as $index => $data)
            html += `
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data['employee_name'] }}</td>
                    <td>{{ $data['department_name'] }}</td>
                    <td>{{ $data['project_name'] }}</td>
                    <td>{{ $data['actual_working_days'] }}</td>
                    <td>{{ $data['currency'] }}</td>
                    <td>{{ number_format($data['net_salary'], 2) }}</td>
                    @if($filters['exchange_rate'])
                    <td>{{ number_format($data['currency'] === 'USD' ? $data['net_salary'] * $filters['exchange_rate'] : $data['net_salary'], 2) }} LYD</td>
                    @endif
                    <td>{{ $data['exclusion_reason'] ?? 'غير محدد' }}</td>
                    <td>{{ $data['excluded_at'] ? \Carbon\Carbon::parse($data['excluded_at'])->format('Y-m-d H:i') : 'N/A' }}</td>
                </tr>
            `;
            @endforeach
            
            html += '</table>';

            let url = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(html);
            let downloadLink = document.createElement('a');
            downloadLink.href = url;
            downloadLink.download = 'إدارة_المرتبات_{{ $filters["month"] }}.xls';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.row-checkbox').forEach(cb => {
                cb.addEventListener('change', updateSelectionSummary);
            });
            
            document.getElementById('start_date').addEventListener('change', function() {
                document.getElementById('end_date').min = this.value;
            });
        });
    </script>
@endsection
