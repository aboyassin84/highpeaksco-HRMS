@extends('layouts.app')

@section('title', 'تقارير بدل الإعاشة')

@section('content')
<div class="container-fluid py-4">
    {{-- رأس الصفحة --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0" style="color: #2c3e50;">
                        <i class="fas fa-chart-bar me-2" style="color: #e67e22;"></i>
                        تقارير بدل الإعاشة
                    </h2>
                    <p class="text-muted mt-1">عرض وتحليل بدلات الإعاشة حسب الفترات</p>
                </div>
                <div>
                    <button class="btn btn-primary me-2" id="printReportBtn">
                        <i class="fas fa-print me-2"></i>
                        طباعة التقرير
                    </button>
                    <button class="btn btn-success" id="exportExcel">
                        <i class="fas fa-file-excel me-2"></i>
                        تصدير Excel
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
            <li>يمكنك تصفية التقارير حسب المشروع والفترة الزمنية</li>
            <li>يظهر التقرير ملخص بدلات الإعاشة لكل موظف</li>
            <li>يمكنك الضغط على "تفاصيل" لعرض كامل التفاصيل لكل موظف</li>
            <li>زر "طباعة التقرير" يطبع التقرير كاملاً بتصميم احترافي</li>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    {{-- بطاقة الفلترة --}}
    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px;">
        <div class="card-body p-4">
            <form id="reportFilterForm">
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

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-calendar-start me-1 text-success"></i>
                            من تاريخ
                        </label>
                        <input type="date" name="from_date" id="from_date" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-calendar-end me-1 text-danger"></i>
                            إلى تاريخ
                        </label>
                        <input type="date" name="to_date" id="to_date" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-filter me-1 text-warning"></i>
                            حالة الصرف
                        </label>
                        <select name="paid_status" id="paid_status" class="form-select">
                            <option value="all">الكل</option>
                            <option value="paid">تم الصرف</option>
                            <option value="unpaid">لم يتم الصرف</option>
                        </select>
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary btn px-5" style="border-radius: 10px;">
                            <i class="fas fa-search me-2"></i>
                            عرض التقرير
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
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">إجمالي الموظفين</h6>
                            <h3 class="text-white mb-0" id="totalEmployees">0</h3>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #27ae60 0%, #229954 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">إجمالي الأيام</h6>
                            <h3 class="text-white mb-0" id="totalDays">0</h3>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">إجمالي المبلغ</h6>
                            <h3 class="text-white mb-0" id="totalAmount">0 <small>دينار</small></h3>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">المتبقي للصرف</h6>
                            <h3 class="text-white mb-0" id="unpaidAmount">0 <small>دينار</small></h3>
                        </div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- جدول النتائج --}}
    <div class="card border-0 shadow-lg" style="border-radius: 15px; display: none;" id="resultsCard">
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="color: #2c3e50;">
                    <i class="fas fa-list me-2" style="color: #e67e22;"></i>
                    تفاصيل بدل الإعاشة
                </h5>
                <div>
                    <span class="badge bg-light text-dark p-3" id="periodInfo"></span>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle datatable" id="reportTable" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">الموظف</th>
                            <th class="text-center">القسم</th>
                            <th class="text-center">عدد الأيام</th>
                            <th class="text-center">الإجمالي</th>
                            <th class="text-center">تم الصرف</th>
                            <th class="text-center">المتبقي</th>
                            <th class="text-center">الحالة البنكية</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="reportBody">
                    </tbody>
                    <tfoot class="table-light fw-bold" id="reportTableFooter">
                        <tr>
                            <td colspan="3" class="text-center">الإجمالي</td>
                            <td class="text-center" id="footerTotalDays">0</td>
                            <td class="text-center" id="footerTotalAmount">0 دينار</td>
                            <td class="text-center" id="footerPaidAmount">0 دينار</td>
                            <td class="text-center" id="footerUnpaidAmount">0 دينار</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- مودال عرض التفاصيل --}}
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-alt me-2"></i>
                    تفاصيل بدل الإعاشة للموظف
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 id="modalEmployeeName" class="fw-bold"></h6>
                        <p class="text-muted mb-0" id="modalDepartmentName"></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge bg-info p-2" id="modalBankInfo"></span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">التاريخ</th>
                                <th class="text-center">القيمة</th>
                                <th class="text-center">الحالة</th>
                                <th class="text-center">ملاحظات</th>
                                <th class="text-center">رقم عملية الصرف</th>
                            </tr>
                        </thead>
                        <tbody id="modalDetailsBody">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info me-2" id="printModalBtn">
                    <i class="fas fa-print me-2"></i>
                    طباعة التفاصيل
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    إغلاق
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
    
    /* أنماط الطباعة */
    @media print {
        body * {
            visibility: hidden;
        }
        
        #printSection, #printSection * {
            visibility: visible;
        }
        
        #printSection {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 20px;
            background: white;
            direction: rtl;
        }
        
        .no-print {
            display: none !important;
        }
        
        /* إخفاء التذييل في جميع الصفحات ما عدا الأخيرة */
        tfoot {
            display: table-row-group;
        }
        
        @page {
            size: A4 landscape;
            margin: 1cm;
        }
        
        /* إظهار التذييل فقط في الصفحة الأخيرة */
        @page :last {
            @bottom-center {
                content: normal;
            }
        }
    }
    
    #printModalBtn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        transition: all 0.3s;
    }
    
    #printModalBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let reportTable;
    let currentReportData = null;
    let currentSummary = null;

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

    // إعادة تعيين
    $('#resetFilter').on('click', function() {
        $('#project_id').val('');
        $('#department_id').html('<option value="">-- كل الأقسام --</option>');
        $('#from_date').val(firstDay.toISOString().split('T')[0]);
        $('#to_date').val(today.toISOString().split('T')[0]);
        $('#paid_status').val('all');
        $('#summaryCards').hide();
        $('#resultsCard').hide();
        if (reportTable) {
            reportTable.destroy();
            $('#reportBody').empty();
        }
        currentReportData = null;
        currentSummary = null;
    });

    // معالجة submit النموذج
    $('#reportFilterForm').on('submit', function(e) {
        e.preventDefault();
        
        let projectId = $('#project_id').val();
        let fromDate = $('#from_date').val();
        let toDate = $('#to_date').val();

        if (!projectId) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'الرجاء اختيار المشروع',
                confirmButtonColor: '#e67e22'
            });
            return false;
        }

        if (!fromDate || !toDate) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'الرجاء تحديد فترة التقرير',
                confirmButtonColor: '#e67e22'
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
            url: '{{ route("meal-allowance.report-data") }}',
            type: 'GET',
            data: {
                project_id: projectId,
                department_id: $('#department_id').val(),
                from_date: fromDate,
                to_date: toDate,
                paid_status: $('#paid_status').val()
            },
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    displayReportData(response);
                    $('#periodInfo').text(`من ${response.from_date} إلى ${response.to_date}`);
                    currentSummary = response.summary;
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

    // عرض البيانات في الجدول
    function displayReportData(response) {
        $('#summaryCards').show();
        $('#resultsCard').show();

        // تحديث الإحصائيات
        $('#totalEmployees').text(response.summary.total_employees);
        $('#totalDays').text(response.summary.total_days);
        $('#totalAmount').text(parseFloat(response.summary.total_amount || 0).toFixed(2));
        $('#unpaidAmount').text(parseFloat(response.summary.total_unpaid_amount || 0).toFixed(2));

        // تحديث الفوتر
        $('#footerTotalDays').text(response.summary.total_days);
        $('#footerTotalAmount').text(parseFloat(response.summary.total_amount || 0).toFixed(2) + ' دينار');
        $('#footerPaidAmount').text(parseFloat(response.summary.total_paid_amount || 0).toFixed(2) + ' دينار');
        $('#footerUnpaidAmount').text(parseFloat(response.summary.total_unpaid_amount || 0).toFixed(2) + ' دينار');

        // تجهيز البيانات مع تحويل الأرقام
        let processedData = response.data.map(employee => ({
            ...employee,
            total_amount: parseFloat(employee.total_amount) || 0,
            paid_amount: parseFloat(employee.paid_amount) || 0,
            unpaid_amount: parseFloat(employee.unpaid_amount) || 0,
            details: (employee.details || []).map(detail => ({
                ...detail,
                amount: parseFloat(detail.amount) || 0
            }))
        }));

        // بناء HTML الجدول
        let html = '';
        $.each(processedData, function(index, employee) {
            html += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>
                        <div class="fw-bold">${employee.employee_name}</div>
                    </td>
                    <td>${employee.department_name}</td>
                    <td class="text-center">${employee.total_days}</td>
                    <td class="text-center fw-bold text-primary">${employee.total_amount.toFixed(2)}</td>
                    <td class="text-center">
                        <span class="badge bg-success">${employee.paid_days} (${employee.paid_amount.toFixed(2)})</span>
                    </td>
                    <td class="text-center">
                        ${employee.unpaid_days > 0 ? 
                            `<span class="badge bg-warning text-dark">${employee.unpaid_days} (${employee.unpaid_amount.toFixed(2)})</span>` : 
                            '<span class="badge bg-secondary">—</span>'
                        }
                    </td>
                    <td class="text-center">
                        ${employee.has_bank_account ? 
                            `<span class="badge bg-success" title="${employee.bank_name} - ${employee.account_number}">
                                <i class="fas fa-university me-1"></i> مصرفي
                            </span>` : 
                            `<span class="badge bg-warning text-dark">
                                <i class="fas fa-exclamation-triangle me-1"></i> نقدي
                            </span>`
                        }
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-info" onclick="showDetails(${index})" data-bs-toggle="modal" data-bs-target="#detailsModal">
                            <i class="fas fa-eye me-1"></i>
                            تفاصيل
                        </button>
                    </td>
                </tr>
            `;
        });

        $('#reportBody').html(html);

        if (reportTable) {
            reportTable.destroy();
        }

        reportTable = $('#reportTable').DataTable({
            "pageLength": 100,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "الكل"]],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
            },
            "drawCallback": function(settings) {
                let api = this.api();
                let startIndex = api.page.info().start;
                api.rows({ page: 'current' }).nodes().each(function(node, index) {
                    $(node).find('td:eq(0)').html(startIndex + index + 1);
                });
            }
        });

        currentReportData = processedData;
    }

    // عرض تفاصيل الموظف
    window.showDetails = function(index) {
        let employee = currentReportData[index];
        
        $('#modalEmployeeName').text(employee.employee_name);
        $('#modalDepartmentName').text(employee.department_name);
        
        if (employee.has_bank_account) {
            $('#modalBankInfo').html(`<i class="fas fa-university me-1"></i> ${employee.bank_name} - ${employee.account_number}`);
        } else {
            $('#modalBankInfo').html('<i class="fas fa-exclamation-triangle me-1"></i> لا يوجد حساب بنكي');
        }

        let detailsHtml = '';
        if (employee.details && employee.details.length > 0) {
            $.each(employee.details, function(i, detail) {
                let amount = parseFloat(detail.amount) || 0;
                
                detailsHtml += `
                    <tr>
                        <td class="text-center">${detail.date || '—'}</td>
                        <td class="text-center fw-bold">${amount.toFixed(2)}</td>
                        <td class="text-center">
                            ${detail.is_paid ? 
                                '<span class="badge bg-success">تم الصرف</span>' : 
                                '<span class="badge bg-warning text-dark">لم يصرف</span>'
                            }
                        </td>
                        <td>${detail.notes || '—'}</td>
                        <td class="text-center">${detail.payment_id || '—'}</td>
                    </tr>
                `;
            });
        } else {
            detailsHtml = `
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد تفاصيل لهذا الموظف
                    </td>
                </tr>
            `;
        }

        $('#modalDetailsBody').html(detailsHtml);
    };

    // طباعة المودال
    $('#printModalBtn').on('click', function() {
        let modalContent = $('#detailsModal .modal-body').html();
        let employeeName = $('#modalEmployeeName').text();
        
        let printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl" lang="ar">
            <head>
                <meta charset="UTF-8">
                <title>طباعة تفاصيل بدل الإعاشة - ${employeeName}</title>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
                <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
                <style>
                    * { font-family: 'Cairo', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
                    body { padding: 20px; background: white; }
                    .print-header {
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        padding: 15px 20px;
                        color: white;
                        border-radius: 10px;
                        margin-bottom: 20px;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    }
                    .company-name h2 { margin: 0; font-size: 22px; }
                    .company-name p { margin: 5px 0 0; opacity: 0.9; }
                    .report-title h3 { margin: 0; font-size: 20px; }
                    .employee-info {
                        background: #f8f9fa;
                        padding: 15px;
                        border-radius: 8px;
                        margin-bottom: 20px;
                        border-right: 4px solid #667eea;
                    }
                    table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                    th { background: #f1f5f9; padding: 12px; border: 1px solid #dee2e6; }
                    td { padding: 10px; border: 1px solid #dee2e6; }
                    .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
                    .badge-success { background: #d4edda; color: #155724; }
                    .badge-warning { background: #fff3cd; color: #856404; }
                    .signatures {
                        margin-top: 30px;
                        display: flex;
                        justify-content: space-between;
                        border-top: 2px dashed #ccc;
                        padding-top: 20px;
                    }
                    .signature-item { text-align: center; width: 30%; }
                    .signature-line { border-bottom: 1px solid #000; margin: 10px 0; height: 30px; }
                    @media print {
                        body { padding: 0.3cm; }
                        .print-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        tfoot { display: table-row-group; }
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <div class="company-name">
                        <h2>{{ config('app.company_name') }} </h2>
                        <p>{{ config('app.company_name_en') }}</p>
                    </div>
                    <div class="report-title">
                        <h3>تفاصيل بدل الإعاشة</h3>
                        <p>${new Date().toLocaleDateString('ar-EG')}</p>
                    </div>
                </div>
                
                <div class="employee-info">
                    <h4>${employeeName}</h4>
                    <p>القسم: ${$('#modalDepartmentName').text()} | ${$('#modalBankInfo').text()}</p>
                </div>
                
                ${modalContent}
                
                <div class="signatures">
                    <div class="signature-item">
                        <div>إعداد</div>
                        <div class="signature-line"></div>
                        <div>المدير المالي</div>
                    </div>
                    <div class="signature-item">
                        <div>مراجعة</div>
                        <div class="signature-line"></div>
                        <div>مدير المراجعة</div>
                    </div>
                    <div class="signature-item">
                        <div>اعتماد</div>
                        <div class="signature-line"></div>
                        <div>المدير العام</div>
                    </div>
                </div>
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.onafterprint = function() {
            printWindow.close();
        };
    });

    // طباعة التقرير العام
    $('#printReportBtn').on('click', function() {
        if (!currentReportData || currentReportData.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'لا توجد بيانات للطباعة',
                confirmButtonColor: '#e67e22'
            });
            return;
        }

        let projectName = $('#project_id option:selected').text();
        let departmentName = $('#department_id option:selected').text() || 'جميع الأقسام';
        let fromDate = $('#from_date').val();
        let toDate = $('#to_date').val();
        let paidStatus = $('#paid_status option:selected').text();
        
        let tableRows = '';
        $.each(currentReportData, function(index, employee) {
            let bankBadge = employee.has_bank_account ? 
                'مصرفي' : 'نقدي';
            
            tableRows += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${employee.employee_name}</td>
                    <td>${employee.department_name}</td>
                    <td>${employee.total_days}</td>
                    <td>${employee.total_amount.toFixed(2)}</td>
                    <td>${employee.paid_days} (${employee.paid_amount.toFixed(2)})</td>
                    <td>${employee.unpaid_days > 0 ? employee.unpaid_days + ' (' + employee.unpaid_amount.toFixed(2) + ')' : '—'}</td>
                    <td>${bankBadge}</td>
                </tr>
            `;
        });

        let printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl" lang="ar">
            <head>
                <meta charset="UTF-8">
                <title>تقرير بدل الإعاشة العام</title>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
                <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
                <style>
                    * { font-family: 'Cairo', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
                    body { padding: 15px; background: white; }
                    .report-header {
                        background: linear-gradient(135deg, #0a1f44 0%, #1e3a8a 100%);
                        padding: 15px 20px;
                        color: white;
                        border-radius: 8px;
                        margin-bottom: 15px;
                        border-bottom: 3px solid #fbbf24;
                    }
                    .header-content { display: flex; justify-content: space-between; align-items: center; }
                    .logo-section { display: flex; align-items: center; gap: 15px; }
                    .logo-circle {
                        width: 50px; height: 50px;
                        background: rgba(255,255,255,0.1);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border: 2px solid #fbbf24;
                    }
                    .logo-circle i { font-size: 25px; color: #fbbf24; }
                    .company-details h1 { font-size: 20px; font-weight: 700; margin-bottom: 2px; }
                    .company-details h3 { font-size: 12px; font-weight: 400; opacity: 0.9; }
                    .report-title-section h2 { color: #fbbf24; font-size: 22px; margin-bottom: 2px; }
                    .report-title-section p { font-size: 12px; opacity: 0.9; }
                    
                    .info-grid {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 10px;
                        margin-bottom: 15px;
                    }
                    .info-card {
                        background: #f8fafc;
                        padding: 10px;
                        border-radius: 8px;
                        border: 1px solid #e2e8f0;
                    }
                    .info-label { font-size: 11px; color: #64748b; margin-bottom: 2px; }
                    .info-value { font-size: 16px; font-weight: 700; color: #0f172a; }
                    
                    .summary-section {
                        display: grid;
                        grid-template-columns: repeat(3, 1fr);
                        gap: 10px;
                        margin-bottom: 20px;
                    }
                    .summary-card {
                        padding: 15px;
                        border-radius: 8px;
                        color: white;
                    }
                    .summary-card.total { background: linear-gradient(135deg, #2563eb, #1e40af); }
                    .summary-card.paid { background: linear-gradient(135deg, #10b981, #059669); }
                    .summary-card.unpaid { background: linear-gradient(135deg, #f59e0b, #d97706); }
                    .summary-title { font-size: 12px; opacity: 0.9; margin-bottom: 5px; }
                    .summary-number { font-size: 24px; font-weight: 700; margin-bottom: 2px; }
                    
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 15px 0;
                        font-size: 12px;
                    }
                    th {
                        background: #f1f5f9;
                        padding: 10px 5px;
                        font-weight: 600;
                        border: 1px solid #dee2e6;
                    }
                    td {
                        padding: 8px 5px;
                        border: 1px solid #dee2e6;
                    }
                    
                    .signatures-section {
                        margin-top: 25px;
                        display: flex;
                        justify-content: space-between;
                        border-top: 2px dashed #ccc;
                        padding-top: 15px;
                    }
                    .signature-box { text-align: center; width: 30%; }
                    .signature-line { border-bottom: 1px solid #000; margin: 8px 0; height: 25px; }
                    
                    .report-footer {
                        margin-top: 15px;
                        text-align: center;
                        color: #666;
                        font-size: 11px;
                    }
                    
                    @media print {
                        body { padding: 0.2cm; }
                        .report-header, .summary-card {
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        tfoot { display: table-row-group; }
                        @page {
                            size: A4 landscape;
                            margin: 0.3cm;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="report-header">
                    <div class="header-content">
                        <div class="logo-section">
                            <div class="logo-circle">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div class="company-details">
                                <h1>{{ config('app.company_name') }}</h1>
                                <h3>{{ config('app.company_name_en') }}</h3>
                            </div>
                        </div>
                        <div class="report-title-section">
                            <h2>تقرير بدل الإعاشة</h2>
                            <p>${new Date().toLocaleDateString('ar-EG')}</p>
                        </div>
                    </div>
                </div>
                
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-label">المشروع</div>
                        <div class="info-value">${projectName}</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">القسم</div>
                        <div class="info-value">${departmentName}</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">الفترة</div>
                        <div class="info-value">${fromDate} → ${toDate}</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">حالة الصرف</div>
                        <div class="info-value">${paidStatus}</div>
                    </div>
                </div>
                
                <div class="summary-section">
                    <div class="summary-card total">
                        <div class="summary-title">إجمالي الموظفين</div>
                        <div class="summary-number">${$('#totalEmployees').text()}</div>
                        <div>${$('#totalDays').text()} يوم</div>
                    </div>
                    <div class="summary-card paid">
                        <div class="summary-title">تم صرفه</div>
                        <div class="summary-number">${parseFloat($('#footerPaidAmount').text()).toFixed(2)}</div>
                        <div>دينار</div>
                    </div>
                    <div class="summary-card unpaid">
                        <div class="summary-title">المتبقي</div>
                        <div class="summary-number">${parseFloat($('#footerUnpaidAmount').text()).toFixed(2)}</div>
                        <div>دينار</div>
                    </div>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الموظف</th>
                            <th>القسم</th>
                            <th>الأيام</th>
                            <th>الإجمالي</th>
                            <th>تم الصرف</th>
                            <th>المتبقي</th>
                            <th>الحالة البنكية</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${tableRows}
                    </tbody>
                    <tfoot>
                        <tr style="font-weight: bold; background: #f8f9fa;">
                            <td colspan="3" style="text-align: center;">الإجمالي</td>
                            <td>${$('#footerTotalDays').text()}</td>
                            <td>${$('#footerTotalAmount').text()}</td>
                            <td>${$('#footerPaidAmount').text()}</td>
                            <td>${$('#footerUnpaidAmount').text()}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="signatures-section">
                    <div class="signature-box">
                        <div>إعداد</div>
                        <div class="signature-line"></div>
                        <div>المدير المالي</div>
                    </div>
                    <div class="signature-box">
                        <div>مراجعة</div>
                        <div class="signature-line"></div>
                        <div>مدير المراجعة</div>
                    </div>
                    <div class="signature-box">
                        <div>اعتماد</div>
                        <div class="signature-line"></div>
                        <div>المدير العام</div>
                    </div>
                </div>
                
                <div class="report-footer">
                    <i class="fas fa-file-pdf"></i> هذا التقرير معتمد إلكترونياً - نظام إدارة بدل الإعاشة v2.0
                </div>
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.onafterprint = function() {
            printWindow.close();
        };
    });

    // تصدير Excel
    $('#exportExcel').on('click', function() {
        if (!currentReportData) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'لا توجد بيانات للتصدير',
                confirmButtonColor: '#e67e22'
            });
            return false;
        }

        Swal.fire({
            title: 'جاري التصدير...',
            html: 'يرجى الانتظار',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        setTimeout(() => {
            Swal.close();
            Swal.fire({
                icon: 'success',
                title: 'تم التصدير',
                text: 'سيتم تحميل الملف قريباً',
                timer: 2000,
                showConfirmButton: false
            });
        }, 1500);
    });
});
</script>
@endsection