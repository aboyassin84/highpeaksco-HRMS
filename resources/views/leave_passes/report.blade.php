@extends('layouts.app')

@section('title', 'تقرير أذونات الانصراف')

@section('content')

        <!-- Select2 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .commitment-badge {
                font-size: 0.85rem;
                padding: 0.25rem 0.6rem;
                border-radius: 50px;
            }
            .badge-pending { background: #f39c12; color: white; }
            .badge-committed { background: #27ae60; color: white; }
            .badge-not-committed { background: #e74c3c; color: white; }
            .badge-warning { background: #e67e22; color: white; }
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
        </style>

    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">📊 تقرير تفصيلي لأذونات الانصراف</h5>
                <a href="{{ route('leave_passes.index') }}" class="btn btn-light btn-sm px-3">
                    <i class="fas fa-arrow-left"></i> رجوع
                </a>
            </div>

            <!-- عداد الأذونات المعلقة -->
            @if($pendingCount > 0)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert" style="background: linear-gradient(145deg, #f39c12, #e67e22); color: white; border: none; border-radius: 12px; padding: .5rem; box-shadow: 0 6px 20px rgba(0,0,0,0.15);">
                            <div style="font-size: 2.5rem; margin-left: 1.2rem; padding: 0.5rem; background-color: rgba(255,255,255,0.3); border-radius: 50%;">
                                ⏳
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-weight: bold; font-size: 1rem; line-height: 1.1;">أذونات معلقة</h5>
                                <p class="mb-0" style="font-size: 1.2rem; font-weight: 600; letter-spacing: 0.4px;">
                                    {{ $pendingCount }} إذن معلق — بانتظار تسجيل حالة العودة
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
                        <label class="form-label">اختر الشهر</label>
                        <input type="month" id="reportMonth" class="form-control" value="{{ $currentMonth }}">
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
                            <h4 class="mb-0" id="committed">0</h4>
                            <small>ملتزم</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-danger text-white p-3 rounded text-center">
                            <h4 class="mb-0" id="notCommitted">0</h4>
                            <small>غير ملتزم</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="bg-warning text-white p-3 rounded text-center">
                            <h4 class="mb-0" id="pending">0</h4>
                            <small>قيد التنفيذ</small>
                        </div>
                    </div>
                </div>

                <!-- الجدول -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="reportTable">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">التاريخ</th>
                                <th class="text-center">الموظف</th>
                                <th class="text-center">الوقت</th>
                                <th class="text-center">النوع</th>
                                <th class="text-center">السبب</th>
                                <th class="text-center" style="width: 14%;">الالتزام</th>
                                <th class="text-center">مدير الإذن</th>
                                <th class="text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="reportBody">
                            <tr>
                                <td colspan="9" class="text-center">جارٍ تحميل التقرير...</td>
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

                // دالة طباعة إذن الانصراف
// دالة طباعة إذن الانصراف — تصميم احترافي بخط عادي
function printLeavePass(passData) {
    const printWindow = window.open('', '_blank', 'width=900,height=700');
    const companyName = "{{ config('app.company_name') }}";
    const logoUrl = "{{ asset('img/logoo.jpg') }}";

    // تنسيق المدة
    function formatDuration(duration) {
        if (!duration) return 'غير محدد';
        const match = duration.match(/(\d+)\s*ساعة\s*(\d+)\s*دقيقة/);
        if (!match) return duration;
        const hours = parseInt(match[1]);
        const minutes = parseInt(match[2]);
        let result = '';
        if (hours > 0) result += `${hours} ساعة`;
        if (minutes > 0) {
            if (result) result += ' ';
            result += `${minutes} دقيقة`;
        }
        return result || '0 دقيقة';
    }

    // تنسيق الوقت صباحاً/مساءً
    function formatTimeWithPeriod(time) {
        if (!time) return '';
        const [hours, minutes] = time.split(':').map(Number);
        const period = hours >= 12 ? 'مساءً' : 'صباحاً';
        const displayHour = hours % 12 || 12;
        return `${displayHour}:${minutes.toString().padStart(2, '0')} ${period}`;
    }

    const leaveTypeLabel = {
        'mission': 'مهمة عمل',
        'early_departure': 'انصراف مبكر',
        'emergency': 'ظرف طارئ',
        'personal': 'شخصي'
    }[passData.leave_type] || passData.leave_type;

    const today = new Date();
    const issueDate = today.toLocaleDateString('ar-LY', { year: 'numeric', month: 'long', day: 'numeric' });
    const refNo = `LP-${passData.id}-${today.getFullYear()}`;

    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>إذن انصراف - ${passData.employee.name}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }

                @page {
                    size: A4 portrait;
                    margin: 12mm;
                }

                body {
                    font-family: Tahoma, 'Segoe UI', Arial, sans-serif;
                    background: #fff;
                    color: #1a1a1a;
                    line-height: 1.65;
                    font-size: 13px;
                    direction: rtl;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                .document {
                    max-width: 780px;
                    margin: 0 auto;
                    background: #fff;
                    border: 1px solid #d0d7de;
                    border-radius: 8px;
                    overflow: hidden;
                }

                /* ═══════ الهيدر الملون (كما هو) ═══════ */
                .doc-header {
                    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #3a6ea5 100%);
                    color: #fff;
                    padding: 22px 26px;
                    position: relative;
                    overflow: hidden;
                }

                .doc-header::before {
                    content: '';
                    position: absolute;
                    top: -50%;
                    left: -10%;
                    width: 300px;
                    height: 300px;
                    background: rgba(255,255,255,0.06);
                    border-radius: 50%;
                }

                .doc-header::after {
                    content: '';
                    position: absolute;
                    bottom: -80px;
                    right: -40px;
                    width: 200px;
                    height: 200px;
                    background: rgba(255,255,255,0.05);
                    border-radius: 50%;
                }

                .header-content {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 20px;
                    position: relative;
                    z-index: 2;
                }

                .header-brand {
                    display: flex;
                    align-items: center;
                    gap: 14px;
                }

                .header-logo {
                    width: 62px;
                    height: 62px;
                    object-fit: contain;
                    background: #fff;
                    border-radius: 8px;
                    padding: 5px;
                }

                .brand-text h1 {
                    font-size: 18px;
                    font-weight: 700;
                    margin: 0;
                }

                .brand-text p {
                    font-size: 11px;
                    opacity: 0.85;
                    margin: 2px 0 0;
                }

                .header-meta {
                    text-align: left;
                    font-size: 11px;
                    background: rgba(255,255,255,0.1);
                    padding: 9px 14px;
                    border-radius: 6px;
                    border: 1px solid rgba(255,255,255,0.18);
                }

                .header-meta .meta-row {
                    display: flex;
                    justify-content: space-between;
                    gap: 20px;
                    margin-bottom: 2px;
                }

                .header-meta .meta-row:last-child { margin-bottom: 0; }
                .header-meta .meta-label { opacity: 0.78; }
                .header-meta .meta-value { font-weight: 700; }

                /* ═══════ شريط العنوان ═══════ */
                .title-bar {
                    background: #f5f7fa;
                    color: #1e3c72;
                    text-align: center;
                    padding: 12px;
                    font-size: 17px;
                    font-weight: 700;
                    border-bottom: 2px solid #2a5298;
                    letter-spacing: 0.4px;
                }

                /* ═══════ المحتوى ═══════ */
                .doc-body {
                    padding: 24px 28px;
                }

                .intro-text {
                    background: #f8fafc;
                    border-right: 3px solid #2a5298;
                    padding: 12px 16px;
                    border-radius: 4px;
                    font-size: 13px;
                    color: #2c3e50;
                    margin-bottom: 20px;
                }

                .intro-text strong {
                    color: #1e3c72;
                }

                /* ═══════ جدول المعلومات ═══════ */
                .info-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                    font-size: 13px;
                }

                .info-table tr {
                    border-bottom: 1px solid #e4e8ed;
                }

                .info-table tr:last-child {
                    border-bottom: none;
                }

                .info-table th {
                    text-align: right;
                    padding: 11px 14px;
                    background: #f5f7fa;
                    color: #556677;
                    font-weight: 600;
                    width: 32%;
                    font-size: 12.5px;
                    border-left: 1px solid #e4e8ed;
                }

                .info-table td {
                    padding: 11px 14px;
                    color: #1a1a1a;
                    font-weight: 600;
                }

                /* ═══════ صندوق الوقت ═══════ */
                .time-box {
                    background: #f8fafc;
                    border: 1px solid #e4e8ed;
                    border-radius: 6px;
                    padding: 16px 20px;
                    margin-bottom: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: space-around;
                    gap: 15px;
                }

                .time-item {
                    text-align: center;
                    flex: 1;
                }

                .time-item .time-label {
                    font-size: 11.5px;
                    color: #7f8c8d;
                    font-weight: 600;
                    margin-bottom: 5px;
                }

                .time-item .time-value {
                    font-size: 18px;
                    font-weight: 700;
                    color: #1e3c72;
                }

                .time-separator {
                    font-size: 18px;
                    color: #95a5a6;
                    font-weight: 700;
                }

                .duration-value {
                    font-size: 15px;
                    font-weight: 700;
                    color: #b8730f;
                }

                /* ═══════ صندوق السبب ═══════ */
                .reason-box {
                    background: #fdfbf5;
                    border: 1px solid #ebe3d0;
                    border-radius: 6px;
                    padding: 14px 18px;
                    margin-bottom: 22px;
                }

                .reason-box .reason-label {
                    font-size: 12px;
                    color: #8a6d0f;
                    font-weight: 700;
                    margin-bottom: 6px;
                }

                .reason-box .reason-text {
                    font-size: 13px;
                    color: #2c3e50;
                    line-height: 1.7;
                }

                /* ═══════ التوقيعات ═══════ */
                .signatures {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 50px;
                    margin-top: 36px;
                    padding-top: 20px;
                    border-top: 1px solid #d0d7de;
                }

                .signature-block {
                    text-align: center;
                }

                .signature-role {
                    font-size: 13px;
                    font-weight: 700;
                    color: #1e3c72;
                    margin-bottom: 4px;
                }

                .signature-name {
                    font-size: 12px;
                    color: #7f8c8d;
                    min-height: 16px;
                    margin-bottom: 36px;
                }

                .signature-line {
                    border-top: 1px solid #2c3e50;
                    padding-top: 5px;
                    font-size: 11px;
                    color: #7f8c8d;
                    width: 75%;
                    margin: 0 auto;
                }

                /* ═══════ الفوتر ═══════ */
                .doc-footer {
                    background: #1e3c72;
                    color: #fff;
                    padding: 11px 24px;
                    font-size: 10.5px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                .doc-footer .footer-left { opacity: 0.85; }
                .doc-footer .footer-right {
                    font-weight: 700;
                    background: rgba(255,255,255,0.12);
                    padding: 3px 10px;
                    border-radius: 4px;
                }

                @media print {
                    body {
                        background: #fff;
                    }
                    .document {
                        border: none;
                        border-radius: 0;
                        max-width: 100%;
                    }
                    .doc-header {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                }
            </style>
        </head>
        <body onload="window.print(); setTimeout(() => window.close(), 800)">

            <div class="document">

                <!-- ═══════ الهيدر الملون (كما هو) ═══════ -->
                <div class="doc-header">
                    <div class="header-content">
                        <div class="header-brand">
                            <img src="${logoUrl}" class="header-logo" alt="الشعار" onerror="this.style.display='none'">
                            <div class="brand-text">
                                <h1>${companyName}</h1>
                                <p>إدارة الموارد البشرية</p>
                            </div>
                        </div>
                        <div class="header-meta">
                            <div class="meta-row">
                                <span class="meta-label">رقم المرجع</span>
                                <span class="meta-value">${refNo}</span>
                            </div>
                            <div class="meta-row">
                                <span class="meta-label">التاريخ</span>
                                <span class="meta-value">${issueDate}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ═══════ شريط العنوان ═══════ -->
                <div class="title-bar">
                    إذن انصراف رسمي
                </div>

                <!-- ═══════ المحتوى ═══════ -->
                <div class="doc-body">

                    <div class="intro-text">
                        يُمنح الموظف <strong>${passData.employee.name}</strong> إذن الانصراف الموضح تفاصيله أدناه،
                        وذلك بناءً على الطلب المقدم والموافقة المسبقة من الرئيس المباشر.
                    </div>

                    <!-- جدول المعلومات -->
                    <table class="info-table">
                        <tr>
                            <th>اسم الموظف</th>
                            <td>${passData.employee.name}</td>
                        </tr>
                        <tr>
                            <th>نوع الإذن</th>
                            <td>${leaveTypeLabel}</td>
                        </tr>
                        <tr>
                            <th>مدير الإذن</th>
                            <td>${passData.manager_name}</td>
                        </tr>
                        <tr>
                            <th>تاريخ الإصدار</th>
                            <td>${issueDate}</td>
                        </tr>
                    </table>

                    <!-- صندوق الوقت -->
                    <div class="time-box">
                        <div class="time-item">
                            <div class="time-label">من الساعة</div>
                            <div class="time-value">${formatTimeWithPeriod(passData.start_time)}</div>
                        </div>
                        <div class="time-separator">—</div>
                        <div class="time-item">
                            <div class="time-label">إلى الساعة</div>
                            <div class="time-value">${formatTimeWithPeriod(passData.end_time)}</div>
                        </div>
                        <div class="time-separator">—</div>
                        <div class="time-item">
                            <div class="time-label">المدة</div>
                            <div class="duration-value">${formatDuration(passData.duration)}</div>
                        </div>
                    </div>

                    <!-- صندوق السبب -->
                    <div class="reason-box">
                        <div class="reason-label">سبب الانصراف</div>
                        <div class="reason-text">${passData.reason}</div>
                    </div>

                    <!-- التوقيعات -->
                    <div class="signatures">
                        <div class="signature-block">
                            <div class="signature-role">توقيع الموظف</div>
                            <div class="signature-name">${passData.employee.name}</div>
                            <div class="signature-line">التوقيع</div>
                        </div>
                        <div class="signature-block">
                            <div class="signature-role">توقيع مدير الشؤون الإدارية</div>
                            <div class="signature-name">&nbsp;</div>
                            <div class="signature-line">التوقيع</div>
                        </div>
                    </div>

                </div>

                <!-- ═══════ الفوتر ═══════ -->
                <div class="doc-footer">
                    <div class="footer-left">
                        هذا الإذن صادر من نظام الموارد البشرية — © ${today.getFullYear()} ${companyName}
                    </div>
                    <div class="footer-right">${refNo}</div>
                </div>

            </div>

        </body>
        </html>
    `);

    printWindow.document.close();
}
                function loadReport() {
                    const month = $('#reportMonth').val();
                    const employeeId = $('#reportEmployee').val();

                    $.ajax({
                        url: "{{ route('leave_passes.report') }}",
                        method: 'GET',
                         data: {
                            month: month,
                            employee_id: employeeId
                        },
                        success: function(data) {
                            const tbody = $('#reportBody');
                            const statsContainer = $('.stats-container');
                            $('#totalPasses').text(data.stats.total);
                            $('#committed').text(data.stats.committed);
                            $('#notCommitted').text(data.stats.not_committed);
                            $('#pending').text(data.stats.pending);
                            statsContainer.removeClass('d-none');

                            if (data.passes.length === 0) {
                                tbody.html(`<tr><td colspan="9" class="text-center">لا توجد أذونات لهذا الترشيح</td></tr>`);
                                return;
                            }

                            let rows = '';
                            data.passes.forEach((pass, index) => {
                                let badgeClass = 'badge-pending';
                                if (pass.commitment_status.includes('✅')) badgeClass = 'badge-committed';
                                else if (pass.commitment_status.includes('❌') || pass.commitment_status.includes('🚨')) badgeClass = 'badge-not-committed';
                                else if (pass.commitment_status.includes('⏳')) badgeClass = 'badge-warning';

                                rows += `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${pass.date || '---'}</td>
                                        <td>${pass.employee.name}</td>
                                        <td>${pass.start_time} → ${pass.end_time}<br><small class="text-muted">(${pass.duration})</small></td>
                                        <td>${
                                            {
                                                'mission': 'مهمة عمل',
                                                'early_departure': 'انصراف مبكر',
                                                'emergency': 'عارض طارئ',
                                                'personal': 'شخصي'
                                            }[pass.leave_type] || pass.leave_type
                                        }</td>
                                        <td>${pass.reason}</td>
                                        <td>
                                            <span class="commitment-badge ${badgeClass}">
                                                ${pass.commitment_status}
                                            </span>
                                        </td>
                                        <td>${pass.manager_name}</td>
                                        <td class="text-nowrap">
                                            ${pass.is_committed === null ? `
                                                <div class="action-btns flex-column mb-2">
                                                    <button class="btn btn-sm btn-success update-commitment w-100" data-id="${pass.id}" data-value="1">
                                                        ✅ ملتزم
                                                    </button>
                                                    <button class="btn btn-sm btn-danger update-commitment w-100" data-id="${pass.id}" data-value="0">
                                                        ❌ غير ملتزم
                                                    </button>
                                                </div>
                                            ` : '<span class="text-muted">—</span>'}
                                            <button class="btn btn-sm btn-outline-secondary mt-1 print-pass" data-pass='${JSON.stringify(pass)}'>
                                                <i class="fas fa-print"></i> 
                                            </button>
                                        </td>
                                    </tr>
                                `;
                            });

                            tbody.html(rows);

                            // ربط أزرار الالتزام
                            $('.update-commitment').off('click').on('click', function() {
                                const id = $(this).data('id');
                                const isCommitted = $(this).data('value');
                                const employeeName = $(this).closest('tr').find('td:eq(2)').text();

                                let message = '';
                                let isConfirmed = false;

                                if (isCommitted == 1) {
                                    message = `هل أنت متأكد أن الموظف "${employeeName}" عاد في الوقت المحدد؟`;
                                    isConfirmed = confirm(message);
                                } else {
                                    message = `⚠️ تحذير: ستُسجل حالة "عدم التزام" للموظف "${employeeName}".\n\nهل أنت متأكد أنه لم يعد أو تأخر عن الوقت المحدد؟`;
                                    isConfirmed = confirm(message);
                                }

                                if (!isConfirmed) {
                                    return;
                                }

                                $.ajax({
                                    url: "{{ url('leave-passes') }}/" + id + "/commitment",
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                     data:{
                                        is_committed: isCommitted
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
                            });

                            // ربط أزرار الطباعة
                            $('.print-pass').off('click').on('click', function() {
                                const passData = $(this).data('pass');
                                printLeavePass(passData);
                            });
                        },
                        error: function() {
                            alert('فشل تحميل التقرير!');
                        }
                    });
                }

                $('#reportMonth, #reportEmployee').on('change', loadReport);
                loadReport();
            });
        </script>
    @endsection
