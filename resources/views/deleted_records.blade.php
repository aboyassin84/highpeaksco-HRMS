@extends('layouts.app')

@section('title', 'السجلات المحذوفة')

@section('content')
<style>
    .sticky-totals {
        position: sticky;
        top: 0;
        background: white;
        padding: 15px 0;
        border-bottom: 1px solid #dee2e6;
        z-index: 100;
    }
    .print-btn {
        margin-bottom: 10px;
    }
    @media print {
        .no-print, .nav-tabs, .sticky-totals, .modal, .btn {
            display: none !important;
        }
        .table-responsive {
            overflow: visible !important;
        }
        table {
            width: 100% !important;
            font-size: 12px;
        }
        body {
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .print-header, .print-totals {
            display: block !important;
            text-align: center;
            margin-bottom: 20px;
        }
    }
    .print-header, .print-totals {
        display: none;
    }
</style>

<div class="container">
    <div class="col-lg-12 col-md-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white bg-danger position-relative text-center">
                <h4 class="mb-0">🗑️ السجلات المحذوفة</h4>
                <a href="{{ route('reports.penalties_and_bonuses') }}" class="btn btn-sm btn-light position-absolute start-0 top-50 translate-middle-y ms-2 no-print">
                    ↩ العودة للتقرير الرئيسي
                </a>
            </div>

            <div class="card-body" id="container">
                <!-- رسائل الحالة -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                        ✅ {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        ❌ {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                    </div>
                @endif

                <!-- نموذج التصفية -->
                <form method="GET" action="{{ route('reports.deleted_records') }}" class="mb-4 no-print">
                    <div class="row">
                        <!-- المشروع -->
                        <div class="col-md-3 mb-3">
                            <div class="form-group text-center">
                                <label for="projectSelect" class="form-label d-block">المشروع:</label>
                                <select name="project_id" class="form-control select2" id="projectSelect" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                
                        <!-- القسم -->
                        <div class="col-md-2 mb-3">
                            <div class="form-group text-center">
                                <label for="departmentSelect" class="form-label d-block">القسم:</label>
                                <select name="department_id" class="form-control select2" id="departmentSelect">
                                    <option value="all">جميع الأقسام</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ $selectedDepartmentId == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                
                        <!-- الموظف -->
                        <div class="col-md-2 mb-3">
                            <div class="form-group text-center">
                                <label for="employeeSelect" class="form-label d-block">الموظف:</label>
                                <select name="employee_id" class="form-control select2" id="employeeSelect">
                                    <option value="">كل الموظفين</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                
                        <!-- نوع السجل -->
                        <div class="col-md-2 mb-3">
                            <div class="form-group text-center">
                                <label for="recordTypeSelect" class="form-label d-block">نوع السجل:</label>
                                <select name="record_type" class="form-control select2" id="recordTypeSelect">
                                    <option value="all" {{ $recordType == 'all' ? 'selected' : '' }}>الكل</option>
                                    <option value="penalties" {{ $recordType == 'penalties' ? 'selected' : '' }}>الخصومات</option>
                                    <option value="bonuses" {{ $recordType == 'bonuses' ? 'selected' : '' }}>المكافآت</option>
                                </select>
                            </div>
                        </div>
                
                        <!-- الشهر -->
                        <div class="col-md-2 mb-3">
                            <div class="form-group text-center">
                                <label for="monthPicker" class="form-label d-block">الشهر:</label>
                                <input type="text" class="form-control date-picker" name="month" id="monthPicker"
                                    value="{{ $month }}" placeholder="YYYY-MM" readonly>
                            </div>
                        </div>
                
                        <!-- زر التصفية -->
                        <div class="col-md-1 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">بحث</button>
                        </div>
                    </div>
                </form>
                
                <!-- الإجماليات الثابتة -->
                <div class="sticky-totals no-print">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card border-danger shadow-sm text-center">
                                <div class="card-body">
                                    <h6 class="card-title">إجمالي الخصومات المحذوفة</h6>
                                    <p class="card-text fw-bold text-danger">
                                        {{ number_format($totalDeletedPenalties, 2) }} 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success shadow-sm text-center">
                                <div class="card-body">
                                    <h6 class="card-title">إجمالي المكافآت المحذوفة</h6>
                                    <p class="card-text fw-bold text-success">
                                        {{ number_format($totalDeletedBonuses, 2) }} 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning shadow-sm text-center">
                                <div class="card-body">
                                    <h6 class="card-title">عدد السجلات المحذوفة</h6>
                                    <p class="card-text fw-bold">{{ $totalDeletedRecords }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info shadow-sm text-center">
                                <div class="card-body">
                                    <h6 class="card-title">عدد الموظفين المتأثرين</h6>
                                    <p class="card-text fw-bold">
                                        {{ $deletedPenalties->pluck('employee_id')->merge($deletedBonuses->pluck('employee_id'))->unique()->count() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- تبويبات -->
                <ul class="nav nav-tabs no-print" id="reportTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $recordType == 'all' || $recordType == 'penalties' ? 'active' : '' }}" id="penalties-tab" data-bs-toggle="tab" data-bs-target="#penalties" type="button" role="tab" aria-controls="penalties" aria-selected="true">الخصومات المحذوفة</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $recordType == 'bonuses' ? 'active' : '' }}" id="bonuses-tab" data-bs-toggle="tab" data-bs-target="#bonuses" type="button" role="tab" aria-controls="bonuses" aria-selected="false">المكافآت المحذوفة</button>
                    </li>
                </ul>

                <div class="tab-content" id="reportTabContent">
                    <!-- تبويب الخصومات المحذوفة -->
                    <div class="tab-pane fade {{ $recordType == 'all' || $recordType == 'penalties' ? 'show active' : '' }}" id="penalties" role="tabpanel" aria-labelledby="penalties-tab">
                        <h5 class="mt-4">📋 الخصومات المحذوفة</h5>
                        <button class="btn btn-secondary print-btn no-print" onclick="printTable('penalties-table', 'الخصومات المحذوفة')">🖨 طباعة الخصومات المحذوفة</button>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center" id="penalties-table">
                                <thead class="table-danger">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">نوع الخصم</th>
                                        <th class="text-center">المبلغ</th>
                                        <th class="text-center">تاريخ التطبيق</th>
                                        <th class="text-center">تاريخ الحذف</th>
                                        <th class="text-center">تم الحذف بواسطة</th>
                                        <th class="text-center">سبب الحذف</th>
                                        <th class="text-center">الملاحظات</th>
                                        <th class="text-center no-print">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($deletedPenalties as $penalty)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $penalty->employee->name ?? 'غير متوفر' }}</td>
                                            <td>
                                                @if ($penalty->penalty)
                                                    {{ $penalty->penalty->name }}
                                                @elseif (strpos($penalty->notes ?? '', 'غياب بخصم') !== false)
                                                    غياب
                                                @elseif (strpos($penalty->notes ?? '', 'انصراف مبكر') !== false)
                                                    انصراف مبكر
                                                @else
                                                    _____
                                                @endif
                                            </td>
                                            <td>{{ number_format($penalty->amount, 2) }}</td>
                                            <td>{{ $penalty->applied_date }}</td>
                                            <td>{{ $penalty->deleted_at->format('Y-m-d H:i') }}</td>
                                            <td>{{ $penalty->deletedBy->name ?? 'غير معروف' }}</td>
                                            <td>{{ $penalty->deletion_reason ?? 'غير محدد' }}</td>
                                            <td>{{ $penalty->notes ?? '-' }}</td>
                                            <td class="no-print">
                                        @can('تعديل')
                                                <button class="btn btn-sm btn-warning edit-reason-btn" 
                                                        data-id="{{ $penalty->id }}"
                                                        data-type="penalty"
                                                        data-reason="{{ $penalty->deletion_reason ?? '' }}"
                                                        title="تعديل سبب الحذف">
                                                    ✏️ تعديل
                                                </button>
                                            </td>
                                        @endcan
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- تبويب المكافآت المحذوفة -->
                    <div class="tab-pane fade {{ $recordType == 'bonuses' ? 'show active' : '' }}" id="bonuses" role="tabpanel" aria-labelledby="bonuses-tab">
                        <h5 class="mt-4">📋 المكافآت المحذوفة</h5>
                        <button class="btn btn-secondary print-btn no-print" onclick="printTable('bonuses-table', 'المكافآت المحذوفة')">🖨 طباعة المكافآت المحذوفة</button>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center" id="bonuses-table">
                                <thead class="table-success">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">نوع المكافأة</th>
                                        <th class="text-center">المبلغ</th>
                                        <th class="text-center">تاريخ التطبيق</th>
                                        <th class="text-center">تاريخ الحذف</th>
                                        <th class="text-center">تم الحذف بواسطة</th>
                                        <th class="text-center">سبب الحذف</th>
                                        <th class="text-center">الملاحظات</th>
                                        <th class="text-center no-print">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($deletedBonuses as $bonus)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $bonus->employee->name ?? 'غير متوفر' }}</td>
                                            <td>
                                                @if($bonus->bonus_type === 'overtime')
                                                    عمل إضافي
                                                @elseif($bonus->bonus_type === 'holiday')
                                                    عمل في إجازة
                                                @elseif($bonus->bonus_type === 'manual')
                                                    مكافأة خاصة
                                                @else
                                                    نوع غير معروف
                                                @endif
                                            </td>
                                            <td>{{ number_format($bonus->amount, 2) }}</td>
                                            <td>{{ $bonus->applied_date }}</td>
                                            <td>{{ $bonus->deleted_at->format('Y-m-d H:i') }}</td>
                                            <td>{{ $bonus->deletedBy->name ?? 'غير معروف' }}</td>
                                            <td>{{ $bonus->deletion_reason ?? 'غير محدد' }}</td>
                                            <td>{{ $bonus->notes ?? '-' }}</td>
                                            <td class="no-print">
                                                <button class="btn btn-sm btn-warning edit-reason-btn" 
                                                        data-id="{{ $bonus->id }}"
                                                        data-type="bonus"
                                                        data-reason="{{ $bonus->deletion_reason ?? '' }}"
                                                        title="تعديل سبب الحذف">
                                                    ✏️ تعديل
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- مودال تعديل سبب الحذف -->
<div class="modal fade" id="editReasonModal" tabindex="-1" aria-labelledby="editReasonModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editReasonModalLabel">تعديل سبب الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editReasonForm" method="POST" action="{{ route('deleted_records.update_reason') }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="record_id" name="record_id">
                    <input type="hidden" id="record_type" name="record_type">
                    
                    <div class="mb-3">
                        <label for="deletion_reason" class="form-label">سبب الحذف</label>
                        <textarea class="form-control" id="deletion_reason" name="deletion_reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- تحميل المكتبات -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/index.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/style.css">

<!-- الجافا سكريبت -->
<script>
// تهيئة Select2
$(document).ready(function () {
    $('.select2').select2({
        placeholder: "اختر من القائمة",
        allowClear: true
    });

    // تهيئة Flatpickr
    flatpickr('#monthPicker', {
        plugins: [
            new monthSelectPlugin({
                shorthand: true,
                dateFormat: "Y-m",
                altFormat: "F Y"
            })
        ],
        altInput: true,
        static: true,
        defaultDate: "{{ $month }}"
    });

    // تصفية عند تغيير المشروع أو القسم
    $('#projectSelect, #departmentSelect').on('change', function() {
        $('#employeeSelect').val('').trigger('change');
    });
});

// التعامل مع مودال تعديل سبب الحذف
document.addEventListener('DOMContentLoaded', function() {
    const editReasonButtons = document.querySelectorAll('.edit-reason-btn');
    const editReasonModal = new bootstrap.Modal(document.getElementById('editReasonModal'));
    
    editReasonButtons.forEach(button => {
        button.addEventListener('click', function() {
            const recordId = this.getAttribute('data-id');
            const recordType = this.getAttribute('data-type');
            const reason = this.getAttribute('data-reason');
            
            document.getElementById('record_id').value = recordId;
            document.getElementById('record_type').value = recordType;
            document.getElementById('deletion_reason').value = reason;
            
            editReasonModal.show();
        });
    });
    
    // التعامل مع إرسال النموذج
    document.getElementById('editReasonForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                editReasonModal.hide();
                // إعادة تحميل الصفحة لتحديث البيانات
                location.reload();
            } else {
                alert('حدث خطأ أثناء التحديث: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ أثناء التحديث');
        });
    });
});

// دالة الطباعة
function printTable(tableId, title) {
    const table = document.getElementById(tableId);
    const allData = Array.from(table.querySelectorAll('tbody tr'));
    const headers = Array.from(table.querySelectorAll('thead th'));
    const columnCount = headers.length;

    // بناء جدول جديد يحتوي على جميع البيانات
    let tableHtml = `
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    ${headers.map(header => header.textContent !== 'الإجراءات' ? `<th>${header.textContent}</th>` : '').join('')}
                </tr>
            </thead>
            <tbody>
    `;

    allData.forEach(function(row) {
        const cells = Array.from(row.querySelectorAll('td'));
        tableHtml += '<tr>';
        cells.forEach(function(cell) {
            if (!cell.classList.contains('no-print')) {
                tableHtml += `<td>${cell.textContent}</td>`;
            }
        });
        tableHtml += '</tr>';
    });

    tableHtml += '</tbody></table>';

    // إضافة الإجماليات للطباعة
    const totalsHtml = `
        <div class="print-totals">
            <div style="display: flex; justify-content: space-around; margin-bottom: 20px;">
                <div style="flex: 1; text-align: center;" class="print-details">
                    <h6>إجمالي الخصومات المحذوفة</h6>
                    <p style="font-weight: bold; color: red;">{{ number_format($totalDeletedPenalties, 2) }} </p>
                </div>
                <div style="flex: 1; text-align: center;" class="print-details">
                    <h6>إجمالي المكافآت المحذوفة</h6>
                    <p style="font-weight: bold; color: green;">{{ number_format($totalDeletedBonuses, 2) }} </p>
                </div>
                <div style="flex: 1; text-align: center;" class="print-details">
                    <h6>عدد السجلات المحذوفة</h6>
                    <p style="font-weight: bold;">{{ $totalDeletedRecords }}</p>
                </div>
            </div>
        </div>
    `;

    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>${title}</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        direction: rtl; 
                        padding: 20px; 
                        margin: 0;
                    }
                    .print-header {
                        text-align: center;
                        margin-bottom: 20px;
                        padding-bottom: 10px;
                        border-bottom: 2px solid #333;
                    }
                    .print-header img {
                        max-width: 100px;
                        margin-bottom: 10px;
                    }
                    .print-header h2 {
                        margin: 0;
                        color: #333;
                    }
                    .print-info {
                        margin: 10px;
                        font-size: 16px;
                    }
                    .print-totals {
                        margin-bottom: 20px;
                    }
                    .print-details {
                        font-size: 16px;
                        background-color: #e6f2ff;
                        border: 1px solid #ccc;
                        padding: 2px 6px;
                        border-radius: 5px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 15px;
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 8px; 
                        text-align: center; 
                    }
                    th { 
                        background-color: #343a40; 
                        color: white; 
                    }
                    .no-print { 
                        display: none; 
                    }
                    @media print {
                        body {
                            padding: 15px;
                        }
                    }
                </style>
            </head>
            <body onload="window.print(); setTimeout(() => { if (!window.opener.closed) window.close(); }, 500);">
                <div class="print-header">
                    <img src="{{ asset('/img/card_logoo.jpg') }}" alt="شعار الشركة" style="width: 150px;">
                    <h2>{{ config('app.company_name') }}</h2>
                    <h3>${title}</h3>
                    <div class="print-info">
                        <strong>التاريخ:</strong> ${new Date().toLocaleDateString('ar-EG')}
                    </div>
                    <div class="print-info">
                        <strong>الشهر:</strong> {{ $month }}
                    </div>
                    <div class="print-info">
                        <strong>المشروع:</strong> ${$('#projectSelect option:selected').text()}
                    </div>
                    ${$('#departmentSelect').val() && $('#departmentSelect').val() !== 'all' ? `<div class="print-info"><strong>القسم:</strong> ${$('#departmentSelect option:selected').text()}</div>` : ''}
                    ${$('#employeeSelect').val() ? `<div class="print-info"><strong>الموظف:</strong> ${$('#employeeSelect option:selected').text()}</div>` : ''}
                    ${$('#recordTypeSelect').val() !== 'all' ? `<div class="print-info"><strong>نوع السجل:</strong> ${$('#recordTypeSelect option:selected').text()}</div>` : ''}
                </div>
                ${totalsHtml}
                ${tableHtml}
            </body>
        </html>
    `);
    printWindow.document.close();
}
</script>
@endsection