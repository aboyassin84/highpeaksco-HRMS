@extends('layouts.app')

@section('title', 'تقرير أذونات الغياب')

@section('content')
@can('إضافة')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .status-badge {
            font-size: 0.85rem;
            padding: 0.25rem 0.6rem;
            border-radius: 50px;
        }
        .badge-pending { background: #f39c12; color: white; }
        .badge-approved { background: #27ae60; color: white; }
        .badge-rejected { background: #e74c3c; color: white; }
        .action-btns {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        .action-btns.flex-column {
            flex-direction: column;
            align-items: stretch;
        }
        .action-btns.flex-column .btn {
            margin-bottom: 0.25rem;
            width: 100%;
        }
        .action-btns.flex-column .btn:last-child {
            margin-bottom: 0;
        }
        .action-btns .btn {
            padding: 0.2rem 0.5rem;
            font-size: 0.85rem;
        }
        .rejection-reason {
            font-size: 0.8rem;
            color: #e74c3c;
            margin-top: 0.25rem;
        }
    </style>

    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">📊 تقرير تفصيلي لأذونات الغياب</h5>
                <a href="{{ route('absence_passes.index') }}" class="btn btn-light btn-sm px-3">
                    <i class="fas fa-arrow-left"></i> رجوع
                </a>
            </div>

            <!-- عداد الطلبات المعلقة -->
            @if($pendingCount > 0)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert" style="background: linear-gradient(145deg, #f39c12, #e67e22); color: white; border: none; border-radius: 12px; padding: .5rem; box-shadow: 0 6px 20px rgba(0,0,0,0.15);">
                            <div style="font-size: 2.5rem; margin-left: 1.2rem; padding: 0.5rem; background-color: rgba(255,255,255,0.3); border-radius: 50%;">
                                ⏳
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-weight: bold; font-size: 1rem; line-height: 1.1;">طلبات إجازة معلقة</h5>
                                <p class="mb-0" style="font-size: 1.2rem; font-weight: 600; letter-spacing: 0.4px;">
                                    {{ $pendingCount }} طلب معلق — بانتظار الموافقة
                                </p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card-body p-4" id="container">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">اختر السنة</label>
                        <select id="reportYear" class="form-control">
                            @for($y = now()->year; $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">اختر الموظف</label>
                        <select id="reportEmployee" class="form-control">
                            <option value="">عرض جميع الموظفين</option>
                            @foreach($employeesWithPasses as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- إحصائيات -->
                <div class="row g-3 mb-4 stats-container d-none">
                    <div class="col-3">
                        <div class="bg-light p-3 rounded text-center">
                            <h4 class="mb-0" id="totalPasses">0</h4>
                            <small class="text-muted">إجمالي</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-success text-white p-3 rounded text-center">
                            <h4 class="mb-0" id="approved">0</h4>
                            <small>معتمدة</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-danger text-white p-3 rounded text-center">
                            <h4 class="mb-0" id="rejected">0</h4>
                            <small>مرفوضة</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-warning text-white p-3 rounded text-center">
                            <h4 class="mb-0" id="pending">0</h4>
                            <small>معلقة</small>
                        </div>
                    </div>
                </div>

                <!-- الجدول -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="reportTable">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">تاريخ الطلب</th>
                                <th class="text-center">الموظف</th>
                                <th class="text-center">الفترة</th>
                                <th class="text-center">عدد الأيام</th>
                                <th class="text-center">نوع الإجازة</th>
                                <th class="text-center">السبب</th>
                                <th class="text-center" style="width: 14%;">الحالة</th>
                                <th class="text-center">مدير الإذن</th>
                                <th class="text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="reportBody">
                            <tr>
                                <td colspan="10" class="text-center">جارٍ تحميل التقرير...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // تهيئة Select2
            setTimeout(function() {
                $('#reportEmployee').select2({
                    placeholder: "ابدأ الكتابة للبحث عن موظف...",
                    allowClear: true,
                    dir: "rtl"
                });
            }, 500);

            // دالة طباعة إذن الغياب
function printAbsencePass(passData) {
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    const companyName = "{{ config('app.company_name') }}";
    const logoUrl = "{{ asset('img/logoo.jpg') }}";
    
    // دالة لتحويل حالة الإجازة إلى نص
    function formatStatus(status) {
        const statusMap = {
            'approved': 'معتمدة',
            'rejected': 'مرفوضة', 
            'pending': 'قيد الانتظار'
        };
        return statusMap[status] || status;
    }

    // دالة لتحويل نوع الإجازة إلى نص
    function formatAbsenceType(type) {
        const typeMap = {
            'sick': 'إجازة مرضية',
            'vacation': 'إجازة سنوية',
            'emergency': 'ظرف طارئ',
            'personal': 'أمر شخصي',
            'other': 'أخرى'
        };
        return typeMap[type] || type;
    }

    // دالة لتنسيق التاريخ - تم التصحيح
    function formatDate(dateString) {
        if (!dateString) return 'غير محدد';
        
        // إذا كان dateString كائن تاريخ
        if (typeof dateString === 'object') {
            return dateString; // إرجاعه كما هو إذا كان بالفعل تاريخاً منسقاً
        }
        
        // إذا كان نصاً، نحوله إلى تاريخ
        try {
            const date = new Date(dateString);
            if (isNaN(date.getTime())) {
                return dateString; // إرجاع النص الأصلي إذا لم يكن تاريخاً صالحاً
            }
            return date.toLocaleDateString('ar-EG');
        } catch (e) {
            return dateString; // إرجاع النص الأصلي في حالة الخطأ
        }
    }

    // استخراج التواريخ بشكل صحيح من passData
    
    const startDate = passData.start_date || 'غير محدد';
    const endDate = passData.end_date || 'غير محدد';
    const requestDate = passData.date || 'غير محدد';

    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>إذن غياب - ${passData.employee.name}</title>
            <style>
                body {
                    font-family: 'Tajawal', sans-serif;
                    background: white;
                    padding: 20px;
                    direction: rtl;
                    line-height: 1.6;
                }
                .header {
                    text-align: center;
                    border-bottom: 3px solid #2c3e50;
                    padding-bottom: 15px;
                    margin-bottom: 20px;
                }
                .logo {
                    width: 80px;
                    height: 80px;
                }
                .company-name {
                    font-size: 22px;
                    font-weight: bold;
                    color: #2c3e50;
                    margin: 10px 0;
                }
                .document-title {
                    font-size: 20px;
                    color: #e74c3c;
                    margin: 15px 0;
                }
                .content {
                    margin: 20px 0;
                }
                .info-line {
                    margin: 8px 0;
                    padding: 5px 0;
                    border-bottom: 1px dashed #ddd;
                }
                .label {
                    font-weight: bold;
                    color: #2c3e50;
                    display: inline-block;
                    width: 160px;
                }
                .value {
                    color: #34495e;
                }
                .footer {
                    margin-top: 30px;
                    padding-top: 15px;
                    border-top: 2px solid #2c3e50;
                    text-align: center;
                    font-size: 12px;
                    color: #7f8c8d;
                }
                .signatures {
                    display: flex;
                    justify-content: space-between;
                    flex-wrap: wrap;
                    gap: 15px;
                    margin-top: 40px;
                }
                
                .signature-box {
                    flex: 1 1 30%; /* كل توقيع يشغل تقريباً ثلث المساحة */
                    text-align: center;
                    padding: 5px;
                    min-width: 150px;
                    
                }

                .signature-line {
                     margin: 30px auto 30px auto; 
                    width: 100px;
                    
                }
                .status-badge {
                    display: inline-block;
                    padding: 4px 12px;
                    border-radius: 20px;
                    font-weight: bold;
                    margin: 5px 0;
                }
                .status-approved {
                    background: #27ae60;
                    color: white;
                }
                .status-rejected {
                    background: #e74c3c;
                    color: white;
                }
                .status-pending {
                    background: #f39c12;
                    color: white;
                }
                @media print {
                    body {
                        padding: 15px;
                    }
                }
            </style>
        </head>
        <body onload="window.print(); setTimeout(() => window.close(), 500)">
            <div class="header">
                <img src="${logoUrl}" class="logo" alt="شعار الشركة">
                <div class="company-name">${companyName}</div>
                <div class="document-title">إذن غياب رسمي</div>
            </div>

            <div class="content">
                <div class="info-line">
                    هذا الإذن صادر رسميًا من قسم الموارد البشرية بناءً على طلب الموظف
                </div>
                
                <div class="info-line">
                    <span class="label">تم تقديم الطلب من الموظف /</span>
                    <span class="value">${passData.employee.name}</span>
                </div>
                
                <div class="info-line">
                    <span class="label">فترة الإجازة</span>
                    <span class="value">من ${startDate} إلى ${endDate}</span>
                </div>
                
                <div class="info-line">
                    <span class="label">مدة الإجازة</span>
                    <span class="value">${passData.days_count} يوم</span>
                </div>
                
                <div class="info-line">
                    <span class="label">نوع الإجازة</span>
                    <span class="value">${formatAbsenceType(passData.absence_type)}</span>
                </div>
                
                <div class="info-line">
                    <span class="label">السبب</span>
                    <span class="value">${passData.reason}</span>
                </div>
                
                <div class="info-line">
                    <span class="label">حالة الطلب</span>
                    <span class="value">
                        <span class="status-badge status-${passData.status}">
                            ${formatStatus(passData.status)}
                        </span>
                    </span>
                </div>
                
                ${passData.rejection_reason ? `
                    <div class="info-line">
                        <span class="label">سبب الرفض</span>
                        <span class="value" style="color: #e74c3c;">${passData.rejection_reason}</span>
                    </div>
                ` : ''}
                
                <div class="info-line">
                    <span class="label">تم التقديم إلى</span>
                    <span class="value">${passData.manager_name}</span>
                </div>
                
                <div class="info-line">
                    <span class="label">تاريخ تقديم الطلب</span>
                    <span class="value">${requestDate}</span>
                </div>
            </div>

            <div class="signatures">
                <div class="signature-box">
                     الموظف
                    <div class="signature-line"> .  .  .  .  .  .</div>
                </div>
                <div class="signature-box">
                     مدير الشؤون الإدارية
                    <div class="signature-line">.  .  .  .  .  .</div>
                </div>
                <div class="signature-box">
                     مدير إدارة المشروعات
                    <div class="signature-line">.  .  .  .  .  .</div>
                </div>
            </div>

            <div class="footer">
                هذا الإذن صادر من نظام الموارد البشرية - © ${new Date().getFullYear()} ${companyName}
                <br>رقم المرجع: AP-${passData.id}-${new Date().getFullYear()}
            </div>
        </body>
        </html>
    `);

    printWindow.document.close();
}

            function loadReport() {
                const year = $('#reportYear').val();
                const employeeId = $('#reportEmployee').val();

                $.ajax({
                    url: "{{ route('absence_passes.report') }}",
                    method: 'GET',
                    data: {
                        year: year,
                        employee_id: employeeId
                    },
                    success: function(data) {
                        const tbody = $('#reportBody');
                        const statsContainer = $('.stats-container');
                        $('#totalPasses').text(data.stats.total);
                        $('#approved').text(data.stats.approved);
                        $('#rejected').text(data.stats.rejected);
                        $('#pending').text(data.stats.pending);
                        statsContainer.removeClass('d-none');

                        if (data.passes.length === 0) {
                            tbody.html(`<tr><td colspan="10" class="text-center">لا توجد طلبات إجازة لهذا الترشيح</td></tr>`);
                            return;
                        }

                        let rows = '';
                        data.passes.forEach((pass, index) => {
                            rows += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${pass.date}</td>
                                    <td>${pass.employee.name}</td>
                                    <td>${pass.period}</td>
                                    <td>${pass.days_count} يوم</td>
                                    <td>${
                                        {
                                            'sick': 'إجازة مرضية',
                                            'vacation': 'إجازة سنوية',
                                            'emergency': 'ظرف طارئ',
                                            'personal': 'أمر شخصي',
                                            'other': 'أخرى'
                                        }[pass.absence_type] || pass.absence_type
                                    }</td>
                                    <td>${pass.reason}</td>
                                    <td>
                                        <span class="status-badge ${pass.status_class}">
                                            ${pass.status_badge}
                                        </span>
                                        ${pass.rejection_reason ? `
                                            <div class="rejection-reason">
                                                <strong>سبب الرفض:</strong> ${pass.rejection_reason}
                                            </div>
                                        ` : ''}
                                    </td>
                                    <td>${pass.manager_name}</td>
                                    <td class="text-nowrap">
                                        ${pass.status === 'pending' ? `
                                            <div class="action-btns flex-column mb-2">
                                                <button class="btn btn-sm btn-success update-status w-100" data-id="${pass.id}" data-status="approved">
                                                    ✅ اعتماد
                                                </button>
                                                <button class="btn btn-sm btn-danger update-status w-100" data-id="${pass.id}" data-status="rejected">
                                                    ❌ رفض
                                                </button>
                                            </div>
                                        ` : ''}
                                        <button class="btn btn-sm btn-outline-secondary print-pass" data-pass='${JSON.stringify(pass)}'>
                                            <i class="fas fa-print"></i> 
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });

                        tbody.html(rows);

                        // ربط أزرار تغيير الحالة
                        $('.update-status').off('click').on('click', function() {
                            const id = $(this).data('id');
                            const status = $(this).data('status');
                            const employeeName = $(this).closest('tr').find('td:eq(2)').text();

                            if (status === 'approved') {
                                const isConfirmed = confirm(`هل أنت متأكد من اعتماد طلب الإجازة للموظف "${employeeName}"؟`);
                                if (!isConfirmed) return;

                                $.ajax({
                                    url: "{{ url('absence-passes') }}/" + id + "/status",
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        status: status
                                    },
                                    success: function(result) {
                                        if (result.success) {
                                            loadReport();
                                        }
                                    },
                                    error: function() {
                                        alert('حدث خطأ أثناء التحديث!');
                                    }
                                });
                            } else {
                                // حالة الرفض - نطلب سبب الرفض
                                const rejectionReason = prompt(`يرجى كتابة سبب رفض طلب الإجازة للموظف "${employeeName}":`);
                                if (rejectionReason === null) return;
                                if (!rejectionReason.trim()) {
                                    alert('يرجى كتابة سبب الرفض');
                                    return;
                                }

                                $.ajax({
                                    url: "{{ url('absence-passes') }}/" + id + "/status",
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        status: status,
                                        rejection_reason: rejectionReason
                                    },
                                    success: function(result) {
                                        if (result.success) {
                                            loadReport();
                                        }
                                    },
                                    error: function() {
                                        alert('حدث خطأ أثناء التحديث!');
                                    }
                                });
                            }
                        });

                        // ربط أزرار الطباعة
                        $('.print-pass').off('click').on('click', function() {
                            const passData = $(this).data('pass');
                            printAbsencePass(passData);
                        });
                    },
                    error: function() {
                        alert('فشل تحميل التقرير!');
                    }
                });
            }

            $('#reportYear, #reportEmployee').on('change', loadReport);
            loadReport();
        });
    </script>
    @endsection
@endcan