@extends('layouts.app')

@section('title', 'صرف بدل الإعاشة')

@section('content')
<div class="container-fluid py-4">
    {{-- رأس الصفحة --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-0" style="color: #2c3e50;">
                    <i class="fas fa-hand-holding-usd me-2" style="color: #27ae60;"></i>
                    صرف بدل الإعاشة
                </h2>
                <p class="text-muted mt-1">صرف المستحقات للموظفين حسب الفترات</p>
            </div>
            <div>
                <button class="btn btn-success me-2" id="printPageBtn">
                    <i class="fas fa-print me-2"></i>
                    طباعة الصفحة
                </button>
                <button class="btn btn-info" id="paymentHistoryBtn" data-bs-toggle="modal" data-bs-target="#historyModal">
                    <i class="fas fa-history me-2"></i>
                    سجل الصرف
                </button>
            </div>
        </div>
    </div>
</div>

    {{-- رسالة توضيحية --}}
    <div class="alert alert-info alert-dismissible fade show shadow-sm mb-4 small" style="border-radius: 10px; font-size: 13px;">
        <i class="fas fa-info-circle me-2"></i>
        <strong>ملاحظة هامة:</strong> 
        <ul class="mb-0 mt-2">
            <li>عند اختيار فترة جديدة، سيتم عرض الموظفين الذين لديهم أيام غير مصروفة فقط</li>
            <li>الموظفون الذين تم صرف كل مستحقاتهم لا يظهرون في القائمة تلقائياً</li>
            <li>الموظفون الذين صرفوا جزئياً يظهرون مع الأيام المتبقية فقط</li>
            <li>الموظفون الذين لديهم حساب بنكي: مصرف افتراضي (يمكن التبديل لكاش)</li>
            <li>الموظفون بدون حساب بنكي: كاش فقط (إجباري)</li>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    {{-- بطاقة الفلترة --}}
    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px;">
        <div class="card-body p-4">
            <form id="paymentFilterForm">
                @csrf
                <div class="row g-4">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-project-diagram me-1 text-primary"></i>
                            المشروع <span class="text-danger">*</span>
                        </label>
                        <select name="project_id" id="project_id" class="form-select form-select" required>
                            <option value="">-- اختر المشروع --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-building me-1 text-info"></i>
                            القسم (اختياري)
                        </label>
                        <select name="department_id" id="department_id" class="form-select form-select">
                            <option value="">-- كل الأقسام --</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-calendar-start me-1 text-success"></i>
                            من تاريخ
                        </label>
                        <input type="date" name="from_date" id="from_date" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-calendar-end me-1 text-danger"></i>
                            إلى تاريخ
                        </label>
                        <input type="date" name="to_date" id="to_date" class="form-control" required>
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary btn px-5" style="border-radius: 10px;">
                            <i class="fas fa-search me-2"></i>
                            عرض المستحقات
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn px-5" id="resetFilter" style="border-radius: 10px;">
                            <i class="fas fa-undo me-2"></i>
                            إعادة تعيين
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- بطاقة الإحصائيات --}}
    <div class="row mb-4" id="summaryCards" style="display: none;">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">عدد الموظفين المستحقين</h6>
                            <h3 class="text-white mb-0" id="totalEmployees">0</h3>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #27ae60 0%, #229954 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">إجمالي الأيام المستحقة</h6>
                            <h3 class="text-white mb-0" id="totalDays">0</h3>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">إجمالي المبلغ المستحق</h6>
                            <h3 class="text-white mb-0" id="totalAmount">0 <small>دينار</small></h3>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- نموذج الصرف --}}
    <div class="card border-0 shadow-lg" style="border-radius: 15px; display: none;" id="paymentCard">
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="color: #2c3e50;">
                    <i class="fas fa-list me-2" style="color: #27ae60;"></i>
                    الموظفين المستحقين للصرف
                </h5>
                <div>
                    <span class="badge bg-light text-dark p-3" id="selectedSummary">0 موظف محدد</span>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            {{-- الفترة --}}
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <div class="badge bg-info p-2 fs-6" id="paymentPeriod"></div>
                </div>
            </div>

            <form id="paymentForm">
                @csrf
                <input type="hidden" name="project_id" id="paymentProjectId">
                <input type="hidden" name="department_id" id="paymentDepartmentId">
                <input type="hidden" name="from_date" id="paymentFromDate">
                <input type="hidden" name="to_date" id="paymentToDate">

                {{-- ملاحظات --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-12">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-sticky-note me-1 text-info"></i>
                            ملاحظات (اختياري)
                        </label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="أضف ملاحظات عن عملية الصرف..."></textarea>
                    </div>
                </div>

                {{-- أزرار التحكم --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <button type="button" class="btn btn-outline-primary btn-sm me-2" id="selectAll">
                            <i class="fas fa-check-double me-1"></i>
                            تحديد الكل
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm me-2" id="deselectAll">
                            <i class="fas fa-times me-1"></i>
                            إلغاء الكل
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" id="setAllToCash">
                            <i class="fas fa-money-bill-wave me-1"></i>
                            تحويل الكل لكاش
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" id="setAllToBank">
                            <i class="fas fa-university me-1"></i>
                            تحويل الكل لمصرف
                        </button>
                    </div>
                    <button type="button" class="btn btn-success btn" id="processPaymentBtn">
                        <i class="fas fa-check-circle me-2"></i>
                        صرف للمحددين
                    </button>
                </div>

                {{-- جدول الموظفين --}}
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle datatable" id="employeesTable" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center" style="width: 50px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="masterCheck">
                                    </div>
                                </th>
                                <th class="text-center">#</th>
                                <th class="text-center">الموظف / معلومات البنك</th>
                                <th class="text-center">القسم</th>
                                <th class="text-center">عدد الأيام</th>
                                <th class="text-center">إجمالي المبلغ</th>
                                <th class="text-center">طريقة الصرف</th>
                            </tr>
                        </thead>
                        <tbody id="employeesBody">
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-center">الإجمالي</td>
                                <td class="text-center" id="footerTotalDays">0</td>
                                <td class="text-center" id="footerTotalAmount">0 دينار</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- مودال سجل الصرف --}}
<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white;">
                <h5 class="modal-title">
                    <i class="fas fa-history me-2"></i>
                    سجل عمليات الصرف
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped datatable" id="historyTable">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">المشروع</th>
                                <th class="text-center">القسم</th>
                                <th class="text-center">الفترة</th>
                                <th class="text-center">عدد الموظفين</th>
                                <th class="text-center">عدد الأيام</th>
                                <th class="text-center">إجمالي المبلغ</th>
                                <th class="text-center">تفاصيل الصرف</th>
                                <th class="text-center">تاريخ الصرف</th>
                                <th class="text-center">تم بواسطة</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="historyBody">
                            <tr>
                                <td colspan="11" class="text-center text-muted">
                                    <i class="fas fa-info-circle me-2"></i>
                                    اختر مشروعاً لعرض سجل الصرف
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- مودال تأكيد الصرف --}}
<div class="modal fade" id="confirmPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">
                    <i class="fas fa-question-circle text-warning me-2"></i>
                    تأكيد عملية الصرف
                </h5>
            </div>
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <i class="fas fa-hand-holding-usd fa-4x text-success"></i>
                </div>
                <h5 class="mb-3">هل أنت متأكد من صرف بدل الإعاشة؟</h5>
                <p class="mb-2">عدد الموظفين: <span id="confirmEmployeeCount" class="fw-bold text-primary">0</span></p>
                <p class="mb-2">إجمالي الأيام: <span id="confirmTotalDays" class="fw-bold text-info">0</span></p>
                <p class="mb-2">إجمالي المبلغ: <span id="confirmTotalAmount" class="fw-bold text-success">0</span> دينار</p>
                
                {{-- هنا هتظهر إحصائيات طرق الصرف --}}
                <div id="confirmPaymentDetails" class="mt-3"></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    إلغاء
                </button>
                <button type="button" class="btn btn-success" id="confirmPayment">
                    <i class="fas fa-check-circle me-2"></i>
                    تأكيد الصرف
                </button>
            </div>
        </div>
    </div>
</div>

{{-- مودال إلغاء الصرف --}}
<div class="modal fade" id="cancelPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    إلغاء عملية الصرف
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-3">هل أنت متأكد من إلغاء عملية الصرف؟</p>
                <p class="text-danger mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    هذا الإجراء سيعيد حالة بدل الإعاشة إلى "غير مصروف"
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    إغلاق
                </button>
                <button type="button" class="btn btn-danger" id="confirmCancelPayment">
                    <i class="fas fa-undo me-2"></i>
                    تأكيد الإلغاء
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .opacity-50 {
        opacity: 0.5;
    }
    
    .badge {
        font-size: 12px;
        padding: 6px 12px;
    }
    
    .table thead th {
        background-color: #343a40 !important;
        color: #ffffff !important;
    }
    
    .form-check-input:checked {
        background-color: #27ae60;
        border-color: #27ae60;
    }
    
    .bank-info {
        font-size: 0.85rem;
        color: #0d6efd;
        background-color: #e7f1ff;
        padding: 4px 8px;
        border-radius: 20px;
        display: inline-block;
        margin-top: 5px;
    }
    
    .bank-icon {
        color: #0d6efd;
        margin-left: 5px;
    }
    
    .payment-method-select {
        min-width: 120px;
    }
    
    .payment-method-select:disabled {
        background-color: #e9ecef;
        opacity: 0.8;
        cursor: not-allowed;
    }
    
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let employeesTable;
    let selectedEmployees = [];
    let pendingData = null;

    // تحميل الأقسام عند اختيار المشروع
    $('#project_id').on('change', function() {
        let projectId = $(this).val();
        let departmentSelect = $('#department_id');
        
        if (projectId) {
            $.ajax({
                url: '{{ route("shift-management.departments-by-project") }}',
                type: 'GET',
                data: { project_id: projectId },
                beforeSend: function() {
                    departmentSelect.html('<option value="">جاري التحميل...</option>');
                },
                success: function(data) {
                    let options = '<option value="">-- كل الأقسام --</option>';
                    $.each(data, function(key, department) {
                        options += `<option value="${department.id}">${department.name}</option>`;
                    });
                    departmentSelect.html(options);
                }
            });
        } else {
            departmentSelect.html('<option value="">-- كل الأقسام --</option>');
        }
    });

    // تعيين التواريخ الافتراضية
    let today = new Date();
    let firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    
    $('#from_date').val(firstDay.toISOString().split('T')[0]);
    $('#to_date').val(today.toISOString().split('T')[0]);

    // إعادة تعيين الفلتر
    $('#resetFilter').on('click', function() {
        $('#project_id').val('');
        $('#department_id').html('<option value="">-- كل الأقسام --</option>');
        $('#from_date').val(firstDay.toISOString().split('T')[0]);
        $('#to_date').val(today.toISOString().split('T')[0]);
        $('#summaryCards').hide();
        $('#paymentCard').hide();
    });

    // معالجة submit نموذج البحث
    $('#paymentFilterForm').on('submit', function(e) {
        e.preventDefault();
        
        let projectId = $('#project_id').val();
        let fromDate = $('#from_date').val();
        let toDate = $('#to_date').val();

        if (!projectId) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'الرجاء اختيار المشروع',
                confirmButtonColor: '#27ae60'
            });
            return false;
        }

        if (!fromDate || !toDate) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'الرجاء تحديد الفترة',
                confirmButtonColor: '#27ae60'
            });
            return false;
        }

        Swal.fire({
            title: 'جاري تحميل البيانات...',
            html: 'يرجى الانتظار',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: '{{ route("meal-allowance.pending-payments") }}',
            type: 'GET',
            data: {
                project_id: projectId,
                department_id: $('#department_id').val(),
                from_date: fromDate,
                to_date: toDate
            },
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    displayPendingData(response);
                    pendingData = response;
                    
                    $('#paymentProjectId').val(projectId);
                    $('#paymentDepartmentId').val($('#department_id').val());
                    $('#paymentFromDate').val(fromDate);
                    $('#paymentToDate').val(toDate);
                    $('#paymentPeriod').text(`الفترة: ${fromDate} إلى ${toDate}`);
                }
            },
            error: function(xhr) {
                Swal.close();
                
                let message = 'حدث خطأ أثناء تحميل البيانات';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: message,
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    });

    // عرض البيانات المستحقة
    function displayPendingData(response) {
        $('#summaryCards').show();
        $('#paymentCard').show();

        $('#totalEmployees').text(response.summary.total_employees);
        $('#totalDays').text(response.summary.total_days);
        $('#totalAmount').text(response.summary.total_amount.toFixed(2));

        $('#footerTotalDays').text(response.summary.total_days);
        $('#footerTotalAmount').text(response.summary.total_amount.toFixed(2) + ' دينار');

        let html = '';
        
        $.each(response.data, function(index, employee) {
            let bankInfo = '';
            let paymentMethodOptions = '';
            let defaultMethod = 'cash';
            
            if (employee.has_bank_account) {
                bankInfo = `
                    <div class="bank-info">
                        <i class="fas fa-university bank-icon"></i>
                        <strong>${employee.bank_name}</strong> - ${employee.account_number}
                    </div>
                `;
                
                paymentMethodOptions = `
                    <select class="form-select form-select-sm payment-method-select" data-employee-id="${employee.employee_id}">
                        <option value="bank" selected>🏦 مصرفي</option>
                        <option value="cash">💰 كاش</option>
                    </select>
                `;
                defaultMethod = 'bank';
            } else {
                paymentMethodOptions = `
                    <select class="form-select form-select-sm payment-method-select" data-employee-id="${employee.employee_id}" disabled>
                        <option value="cash" selected>💰 كاش (إجباري)</option>
                    </select>
                `;
                defaultMethod = 'cash';
            }
            
            html += `
                <tr>
                    <td class="text-center">
                        <div class="form-check">
                            <input class="form-check-input employee-checkbox" 
                                   type="checkbox" 
                                   value="${employee.employee_id}"
                                   data-amount="${employee.total_amount}"
                                   data-days="${employee.total_days}"
                                   data-has-bank="${employee.has_bank_account}"
                                   data-employee-name="${employee.employee_name}"
                                   data-default-method="${defaultMethod}"
                                   checked>
                        </div>
                    </td>
                    <td class="text-center">${index + 1}</td>
                    <td>
                        <div class="fw-bold">${employee.employee_name}</div>
                        ${bankInfo}
                    </td>
                    <td>${employee.department_name}</td>
                    <td class="text-center">${employee.total_days}</td>
                    <td class="text-center fw-bold text-primary">${employee.total_amount.toFixed(2)}</td>
                    <td class="text-center">
                        ${paymentMethodOptions}
                    </td>
                </tr>
            `;
        });

        $('#employeesBody').html(html);

        if (employeesTable) {
            employeesTable.destroy();
        }

        employeesTable = $('#employeesTable').DataTable({
            "pageLength": -1,
            "lengthMenu": [[-1], ["الكل"]],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
            },
            "drawCallback": function(settings) {
                let api = this.api();
                api.rows({ page: 'current' }).nodes().each(function(node, index) {
                    $(node).find('td:eq(1)').html(index + 1);
                });
                updateSelectedCount();
            }
        });

        updateSelectedCount();
    }

    // تحديث عداد المحددين
    function updateSelectedCount() {
        selectedEmployees = [];
        let totalAmount = 0;
        let totalDays = 0;
        
        if (employeesTable) {
            employeesTable.rows().every(function() {
                let rowNode = this.node();
                let checkbox = $(rowNode).find('.employee-checkbox');
                
                if (checkbox.prop('checked')) {
                    selectedEmployees.push({
                        id: checkbox.val(),
                        amount: parseFloat(checkbox.data('amount')),
                        days: parseInt(checkbox.data('days')),
                        name: checkbox.data('employee-name'),
                        hasBank: checkbox.data('has-bank') === true
                    });
                    totalAmount += parseFloat(checkbox.data('amount'));
                    totalDays += parseInt(checkbox.data('days'));
                }
            });
        }
        
        $('#selectedSummary').text(`${selectedEmployees.length} موظف محدد (${totalDays} أيام - ${totalAmount.toFixed(2)} دينار)`);
        
        let totalCheckboxes = $('.employee-checkbox').length;
        let checkedCheckboxes = selectedEmployees.length;
        
        if (checkedCheckboxes === 0) {
            $('#masterCheck').prop('checked', false).prop('indeterminate', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#masterCheck').prop('checked', true).prop('indeterminate', false);
        } else {
            $('#masterCheck').prop('indeterminate', true);
        }
    }

    // Master checkbox
    $('#masterCheck').on('change', function() {
        let isChecked = $(this).prop('checked');
        
        if (employeesTable) {
            employeesTable.rows().every(function() {
                let rowNode = this.node();
                $(rowNode).find('.employee-checkbox').prop('checked', isChecked);
            });
        }
        
        updateSelectedCount();
    });

    // Individual checkboxes
    $(document).on('change', '.employee-checkbox', function() {
        updateSelectedCount();
    });

    // Select All button
    $('#selectAll').on('click', function() {
        if (employeesTable) {
            employeesTable.rows().every(function() {
                let rowNode = this.node();
                $(rowNode).find('.employee-checkbox').prop('checked', true);
            });
        }
        $('#masterCheck').prop('checked', true);
        updateSelectedCount();
    });

    // Deselect All button
    $('#deselectAll').on('click', function() {
        if (employeesTable) {
            employeesTable.rows().every(function() {
                let rowNode = this.node();
                $(rowNode).find('.employee-checkbox').prop('checked', false);
            });
        }
        $('#masterCheck').prop('checked', false);
        updateSelectedCount();
    });

    // Set all to cash
    $('#setAllToCash').on('click', function() {
        $('.payment-method-select').each(function() {
            if (!$(this).prop('disabled')) {
                $(this).val('cash');
            }
        });
    });

    // Set all to bank (only for those who have bank accounts)
    $('#setAllToBank').on('click', function() {
        $('.payment-method-select').each(function() {
            if (!$(this).prop('disabled')) {
                $(this).val('bank');
            }
        });
    });

    // Process payment button
    // Process payment button
$('#processPaymentBtn').on('click', function() {
    if (selectedEmployees.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'تنبيه',
            text: 'الرجاء اختيار موظف واحد على الأقل',
            confirmButtonColor: '#27ae60'
        });
        return false;
    }

    // جمع طرق الصرف لكل موظف
    let paymentMethods = {};
    let cashCount = 0;
    let bankCount = 0;
    let totalCash = 0;
    let totalBank = 0;
    
    $('.payment-method-select').each(function() {
        let employeeId = $(this).data('employee-id');
        let method = $(this).val();
        paymentMethods[employeeId] = method;
    });
    
    selectedEmployees.forEach(emp => {
        let method = paymentMethods[emp.id] || (emp.hasBank ? 'bank' : 'cash');
        if (method === 'cash') {
            cashCount++;
            totalCash += emp.amount;
        } else {
            bankCount++;
            totalBank += emp.amount;
        }
    });

    // تحديث المودال
    $('#confirmEmployeeCount').text(selectedEmployees.length);
    $('#confirmTotalDays').text(selectedEmployees.reduce((sum, emp) => sum + emp.days, 0));
    $('#confirmTotalAmount').text(selectedEmployees.reduce((sum, emp) => sum + emp.amount, 0).toFixed(2));
    
    // عرض إحصائيات طرق الصرف
    let paymentStats = `
        <div class="row mt-3">
            <div class="col-6">
                <div class="card bg-light border-0">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-money-bill-wave fa-2x text-success mb-2"></i>
                        <h5 class="mb-1">${cashCount}</h5>
                        <p class="text-muted mb-0">موظفين كاش</p>
                        <small class="text-success">${totalCash.toFixed(2)} دينار</small>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card bg-light border-0">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-university fa-2x text-primary mb-2"></i>
                        <h5 class="mb-1">${bankCount}</h5>
                        <p class="text-muted mb-0">موظفين مصرفي</p>
                        <small class="text-primary">${totalBank.toFixed(2)} دينار</small>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#confirmPaymentDetails').html(paymentStats);

    // تخزين طرق الصرف للاستخدام في التأكيد
    $('#confirmPayment').data('payment-methods', paymentMethods);
    
    $('#confirmPaymentModal').modal('show');
});

    // Confirm payment
// Confirm payment
$('#confirmPayment').on('click', function() {
    let paymentMethods = $(this).data('payment-methods') || {};
    $('#confirmPaymentModal').modal('hide');
    
    // عرض loader
    Swal.fire({
        title: 'جاري تنفيذ الصرف...',
        html: 'يرجى الانتظار',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // تجهيز بيانات الموظفين مع طرق الصرف
    let employeesWithMethods = selectedEmployees.map(emp => ({
        id: emp.id,
        method: paymentMethods[emp.id] || (emp.hasBank ? 'bank' : 'cash')
    }));

    $.ajax({
        url: '{{ route("meal-allowance.process-payment") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            project_id: $('#paymentProjectId').val(),
            department_id: $('#paymentDepartmentId').val(),
            from_date: $('#paymentFromDate').val(),
            to_date: $('#paymentToDate').val(),
            employees: employeesWithMethods,
            notes: $('textarea[name="notes"]').val()
        },
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                // رسالة نجاح
                Swal.fire({
                    icon: 'success',
                    title: 'تم الصرف بنجاح',
                    html: `
                        <p>تم صرف <strong>${response.employee_count}</strong> موظف</p>
                        <p>بإجمالي <strong>${response.total_amount.toFixed(2)}</strong> دينار</p>
                        <p>رقم عملية الصرف: <strong>#${response.payment_id}</strong></p>
                    `,
                    confirmButtonColor: '#27ae60',
                    confirmButtonText: 'تحديث البيانات'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // إعادة تحميل الصفحة بالكامل
                        location.reload();
                    }
                });
            }
        },
        error: function(xhr) {
            Swal.close();
            
            let message = 'حدث خطأ أثناء الصرف';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: message,
                confirmButtonColor: '#dc3545'
            });
        }
    });
});
// تحميل سجل الصرف
// تحميل سجل الصرف
$('#historyModal').on('show.bs.modal', function() {
    let projectId = $('#project_id').val();
    
    console.log('=== بداية تحميل سجل الصرف ===');
    console.log('1. projectId المختار:', projectId);
    
    if (!projectId) {
        console.log('2. ❌ لم يتم اختيار مشروع');
        $('#historyBody').html(`
            <tr>
                <td colspan="11" class="text-center text-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    الرجاء اختيار مشروع أولاً
                </td>
            </tr>
        `);
        return;
    }

    // عرض loader
    $('#historyBody').html(`
        <tr>
            <td colspan="11" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">جاري التحميل...</span>
                </div>
            </td>
        </tr>
    `);

    console.log('3. جاري إرسال طلب AJAX');
    console.log('4. البيانات المرسلة:', { project_id: projectId });

    $.ajax({
        url: '{{ route("meal-allowance.payment-history") }}',
        type: 'GET',
        data: { 
            project_id: projectId,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            console.log('5. ✅ تم استلام الاستجابة بنجاح');
            console.log('6. محتوى الاستجابة:', response);
            
            if (response.success) {
                console.log('7. ✅ response.success = true');
                
                // التحقق من وجود البيانات
                if (response.data) {
                    console.log('8. response.data موجود:', response.data);
                    
                    // استخراج المصفوفة من الكائن
                    let paymentsArray = [];
                    
                    // تنسيق البيانات حسب هيكل الاستجابة
                    if (response.data.data && Array.isArray(response.data.data)) {
                        // إذا كانت البيانات في response.data.data
                        paymentsArray = response.data.data;
                        console.log('9. تم العثور على مصفوفة في response.data.data، طولها:', paymentsArray.length);
                    } else if (Array.isArray(response.data)) {
                        // إذا كانت response.data نفسها مصفوفة
                        paymentsArray = response.data;
                        console.log('10. response.data هي مصفوفة، طولها:', paymentsArray.length);
                    } else {
                        // محاولة تحويل الكائن إلى مصفوفة
                        console.log('11. response.data هو كائن، محاولة استخراج البيانات');
                        
                        if (response.data.items && Array.isArray(response.data.items)) {
                            paymentsArray = response.data.items;
                            console.log('12. تم العثور على items، طولها:', paymentsArray.length);
                        } else {
                            // إذا كان الكائن نفسه يحتوي على بيانات كمصفوفة
                            paymentsArray = [response.data];
                            console.log('13. تم تحويل الكائن إلى مصفوفة بعنصر واحد');
                        }
                    }
                    
                    console.log('14. المصفوفة النهائية:', paymentsArray);
                    console.log('15. طول المصفوفة:', paymentsArray.length);
                    
                    if (paymentsArray.length > 0) {
                        console.log('16. ✅ يوجد بيانات! عدد السجلات:', paymentsArray.length);
                        console.log('17. أول سجل:', paymentsArray[0]);
                        
                        let html = '';
                        $.each(paymentsArray, function(index, payment) {
                            console.log(`18. معالجة السجل رقم ${index + 1}:`, payment);
                            
                            let stats = payment.stats || {
                                cash_count: 0,
                                bank_count: 0,
                                cash_amount: 0,
                                bank_amount: 0
                            };
                            
                            // تحويل القيم إلى أرقام
                            let totalAmount = parseFloat(payment.total_amount) || 0;
                            let cashAmount = parseFloat(stats.cash_amount) || 0;
                            let bankAmount = parseFloat(stats.bank_amount) || 0;
                            
                            // تنسيق عرض طرق الصرف
                            let methodsHtml = '';
                            if (stats.cash_count > 0 && stats.bank_count > 0) {
                                methodsHtml = `
                                    <div class="mb-1">
                                        <span class="badge bg-warning text-dark">💰 كاش: ${stats.cash_count}</span>
                                        <small class="d-block text-muted">${cashAmount.toFixed(2)} دينار</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-info">🏦 مصرفي: ${stats.bank_count}</span>
                                        <small class="d-block text-muted">${bankAmount.toFixed(2)} دينار</small>
                                    </div>
                                `;
                            } else if (stats.cash_count > 0) {
                                methodsHtml = `
                                    <span class="badge bg-warning text-dark">💰 كاش: ${stats.cash_count}</span>
                                    <small class="d-block text-muted">${cashAmount.toFixed(2)} دينار</small>
                                `;
                            } else if (stats.bank_count > 0) {
                                methodsHtml = `
                                    <span class="badge bg-info">🏦 مصرفي: ${stats.bank_count}</span>
                                    <small class="d-block text-muted">${bankAmount.toFixed(2)} دينار</small>
                                `;
                            } else {
                                methodsHtml = payment.payment_method === 'cash' ? '💰 كاش' : '🏦 مصرفي';
                            }
                            
                            html += `
                                <tr>
                                    <td class="text-center">${index + 1}</td>
                                    <td>${payment.project?.name || '—'}</td>
                                    <td>${payment.department?.name || '—'}</td>
                                    <td class="text-center">${payment.from_date || '—'} → ${payment.to_date || '—'}</td>
                                    <td class="text-center">${payment.employee_count || 0}</td>
                                    <td class="text-center">${payment.total_days || 0}</td>
                                    <td class="text-center fw-bold text-primary">${totalAmount.toFixed(2)}</td>
                                    <td class="text-center">${methodsHtml}</td>
                                    <td class="text-center">${payment.paid_at || '—'}</td>
                                    <td class="text-center">${payment.paid_by?.name || '—'}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-danger" onclick="cancelPayment(${payment.id})">
                                            <i class="fas fa-undo me-1"></i>
                                            إلغاء
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                        console.log('19. ✅ تم بناء HTML للجدول بنجاح');
                        $('#historyBody').html(html);
                    } else {
                        console.log('20. ⚠️ المصفوفة فارغة (لا توجد بيانات)');
                        $('#historyBody').html(`
                            <tr>
                                <td colspan="11" class="text-center text-muted">
                                    <i class="fas fa-info-circle me-2"></i>
                                    لا توجد عمليات صرف لهذا المشروع
                                </td>
                            </tr>
                        `);
                    }
                } else {
                    console.log('21. ⚠️ response.data غير موجود');
                    $('#historyBody').html(`
                        <tr>
                            <td colspan="11" class="text-center text-muted">
                                <i class="fas fa-info-circle me-2"></i>
                                لا توجد عمليات صرف لهذا المشروع
                            </td>
                        </tr>
                    `);
                }
            } else {
                console.log('22. ❌ response.success = false');
                $('#historyBody').html(`
                    <tr>
                        <td colspan="11" class="text-center text-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            ${response.message || 'حدث خطأ في تحميل البيانات'}
                        </td>
                    </tr>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.log('23. ❌ فشل طلب AJAX');
            console.log('24. الخطأ:', error);
            
            $('#historyBody').html(`
                <tr>
                    <td colspan="11" class="text-center text-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        حدث خطأ في تحميل البيانات (${xhr.status})
                    </td>
                </tr>
            `);
        }
    });
});


window.cancelPayment = function(paymentId) {
        $('#cancelPaymentModal').modal('show');
        $('#confirmCancelPayment').data('payment-id', paymentId);
    };

    $('#confirmCancelPayment').on('click', function() {
        let paymentId = $(this).data('payment-id');
        $('#cancelPaymentModal').modal('hide');
        
        Swal.fire({
            title: 'جاري إلغاء الصرف...',
            html: 'يرجى الانتظار',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: `{{ url('meal-allowance/cancel-payment') }}/${paymentId}`,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الإلغاء',
                        text: response.message,
                        confirmButtonColor: '#27ae60'
                    }).then(() => {
                        $('#historyModal').modal('hide');
                        $('#paymentFilterForm').submit();
                    });
                }
            },
            error: function(xhr) {
                Swal.close();
                
                let message = 'حدث خطأ أثناء الإلغاء';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: message,
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    });
    
// طباعة تقرير احترافي
$('#printPageBtn').on('click', function() {
    // التحقق من وجود بيانات
    if (!pendingData || !pendingData.data || pendingData.data.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'لا توجد بيانات',
            text: 'الرجاء عرض بيانات الصرف أولاً',
            confirmButtonColor: '#27ae60'
        });
        return;
    }
    
    // تجهيز بيانات الطباعة
    let projectName = $('#project_id option:selected').text();
    let departmentName = $('#department_id option:selected').text() || 'جميع الأقسام';
    let fromDate = $('#from_date').val();
    let toDate = $('#to_date').val();
    
    // حساب إحصائيات الصرف
    let cashCount = 0, bankCount = 0, cashAmount = 0, bankAmount = 0;
    let employeesData = [];
    
    pendingData.data.forEach(emp => {
        // تحديد طريقة الصرف لكل موظف
        let methodSelect = $(`.payment-method-select[data-employee-id="${emp.employee_id}"]`).val();
        let paymentMethod = methodSelect || (emp.has_bank_account ? 'bank' : 'cash');
        
        if (paymentMethod === 'cash') {
            cashCount++;
            cashAmount += emp.total_amount;
        } else {
            bankCount++;
            bankAmount += emp.total_amount;
        }
        
        employeesData.push({
            employee_id: emp.employee_id,
            employee_name: emp.employee_name,
            department_name: emp.department_name,
            total_days: emp.total_days,
            total_amount: emp.total_amount,
            has_bank_account: emp.has_bank_account,
            bank_name: emp.bank_name,
            account_number: emp.account_number,
            payment_method: paymentMethod
        });
    });
    
    const printData = {
        project_name: projectName,
        department_name: departmentName,
        period: `${fromDate} إلى ${toDate}`,
        total_employees: pendingData.summary.total_employees,
        total_days: pendingData.summary.total_days,
        total_amount: pendingData.summary.total_amount,
        cash_count: cashCount,
        bank_count: bankCount,
        cash_amount: cashAmount,
        bank_amount: bankAmount,
        employees: employeesData,
        prepared_by: '{{ Auth::user()->name }}'
    };
    
    // تخزين البيانات في sessionStorage
    sessionStorage.setItem('mealAllowancePrintData', JSON.stringify(printData));
    
    // فتح نافذة الطباعة
    window.open('{{ route("meal-allowance.print-report") }}', '_blank');
});
// دالة لإعادة تحميل بيانات الصرف بعد الصرف الناجح
function reloadPaymentData() {
    // إعادة تعيين النموذج وتحميل البيانات من جديد
    $('#paymentFilterForm').submit();
}
});
</script>
@endsection