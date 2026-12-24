<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب إجازة سنوية - {{ $leaveRequest->employee->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            background: #ffffff;
            padding: 15px;
            color: #1a1a1a;
            direction: rtl;
        }

        .print-container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 20px 25px 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        /* ===== HEADER ===== */
        .print-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #1a3a5c;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .print-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .print-logo img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid #1a3a5c;
            object-fit: cover;
        }

        .print-logo-text .company-name {
            font-size: 16px;
            font-weight: 900;
            color: #0d2840;
        }

        .print-logo-text .company-name-ar {
            font-size: 12px;
            font-weight: 700;
            color: #1a5276;
        }

        .print-logo-text .company-sub {
            font-size: 10px;
            color: #6c7a8a;
        }

        .print-date-area {
            text-align: left;
            font-size: 11px;
            color: #6c7a8a;
            background: #f8f9fa;
            padding: 5px 12px;
            border-radius: 4px;
            border-right: 3px solid #1a3a5c;
            min-width: 140px;
        }

        .print-date-area div {
            line-height: 1.5;
        }
        .print-date-area strong {
            color: #0d2840;
        }

        /* ===== العنوان الرئيسي ===== */
        .main-title {
            text-align: center;
            font-size: 20px;
            font-weight: 900;
            color: #0d2840;
            margin: 10px 0 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #c9a84c;
            position: relative;
        }

        .main-title i {
            color: #c9a84c;
            margin-left: 8px;
        }

        /* ===== بطاقة البيانات ===== */
        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-right: 4px solid #1a3a5c;
        }

        .info-card .card-title {
            font-size: 14px;
            font-weight: 700;
            color: #0d2840;
            margin-bottom: 10px;
        }

        .info-card .card-title i {
            color: #c9a84c;
            margin-left: 6px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 20px;
            font-size: 13px;
        }

        .info-grid .info-item {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dashed #e2e5ea;
        }

        .info-grid .info-item:last-child {
            border-bottom: none;
        }

        .info-grid .info-item .label {
            color: #6c7a8a;
            font-weight: 600;
            font-size: 12px;
        }

        .info-grid .info-item .value {
            font-weight: 700;
            color: #0d2840;
            font-size: 13px;
        }

        .info-grid .info-item .value .badge-status {
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-status.approved {
            background: #d4edda;
            color: #155724;
        }

        .badge-status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-status.rejected {
            background: #f8d7da;
            color: #721c24;
        }

        /* ===== تفاصيل الإجازة ===== */
        .leave-details {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            margin-top: 8px;
        }

        .leave-details .detail-box {
            background: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-align: center;
            border: 1px solid #e2e5ea;
        }

        .leave-details .detail-box .detail-label {
            font-size: 10px;
            color: #6c7a8a;
            font-weight: 600;
        }

        .leave-details .detail-box .detail-value {
            font-size: 16px;
            font-weight: 900;
            color: #0d2840;
            margin-top: 2px;
        }

        .leave-details .detail-box .detail-value .days-number {
            color: #c9a84c;
            font-size: 20px;
        }

        /* ===== التوقيعات ===== */
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #e2e5ea;
        }

        .signature-box {
            text-align: center;
        }

        .signature-box .signature-label {
            font-size: 12px;
            font-weight: 600;
            color: #6c7a8a;
            margin-bottom: 8px;
        }

        .signature-box .signature-line {
            width: 70%;
            margin: 5px auto;
            border-top: 1px solid #1a1a1a;
        }

        .signature-box .signature-date {
            font-size: 10px;
            color: #6c7a8a;
        }

        .signature-box .signature-image {
            max-width: 120px;
            height: auto;
            margin: 5px auto;
        }

        /* ===== ملاحظة ===== */
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: #6c7a8a;
            padding-top: 8px;
            margin-top: 15px;
            border-top: 1px dashed #ddd;
        }

        .footer-note small {
            color: #999;
        }

        /* ===== أزرار ===== */
        .no-print {
            display: block;
            text-align: center;
            margin-bottom: 15px;
        }

        .no-print .btn {
            padding: 8px 25px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
        }

        .no-print .btn-print {
            background: #1a3a5c;
            color: white;
        }

        .no-print .btn-print:hover {
            background: #0d2840;
            transform: scale(1.02);
        }

        .no-print .btn-download {
            background: #c9a84c;
            color: white;
        }

        .no-print .btn-download:hover {
            background: #b8973a;
            transform: scale(1.02);
        }

        .no-print .btn-back {
            background: #6c7a8a;
            color: white;
        }

        .no-print .btn-back:hover {
            background: #5a6a7a;
        }

        /* ===== PRINT STYLES ===== */
        @media print {
            body {
                padding: 0 !important;
                margin: 0 !important;
                background: white !important;
            }

            .print-container {
                border: none !important;
                border-radius: 0 !important;
                padding: 10px 15px !important;
                max-width: 100% !important;
                box-shadow: none !important;
            }

            .no-print {
                display: none !important;
            }

            .info-card {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .print-date-area {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .leave-details .detail-box {
                background: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .badge-status {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .badge-status.approved {
                background: #d4edda !important;
                color: #155724 !important;
            }

            .badge-status.pending {
                background: #fff3cd !important;
                color: #856404 !important;
            }

            .badge-status.rejected {
                background: #f8d7da !important;
                color: #721c24 !important;
            }
        }

        @page {
            margin: 0.6cm;
            size: A4 portrait;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 600px) {
            .print-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 10px;
            }

            .print-date-area {
                text-align: center;
                border-right: none;
                border-bottom: 3px solid #1a3a5c;
                width: 100%;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .leave-details {
                grid-template-columns: 1fr 1fr;
            }

            .signature-section {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .print-logo {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="print-container" id="printArea">
        <!-- ===== أزرار ===== -->
        <div class="no-print">
            <button onclick="printDocument()" class="btn btn-print">
                <i class="fas fa-print"></i> طباعة
            </button>
            <button onclick="downloadPDF()" class="btn btn-download">
                <i class="fas fa-file-pdf"></i> تحميل PDF
            </button>
            <a href="{{ route('annual_leave.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-right"></i> رجوع
            </a>
        </div>

        <!-- ===== HEADER ===== -->
        <div class="print-header">
            <div class="print-logo">
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
                <div class="print-logo-text">
                    <div class="company-name">{{ config('app.company_name', 'شركة القمم العالية') }}</div>
                    <div class="company-name-ar">{{ config('app.company_name_EN', 'High Peaks Co') }}</div>
                    <div class="company-sub">للمقاولات والاستثمار العقاري</div>
                </div>
            </div>
            <div class="print-date-area">
                <div><strong>التاريخ:</strong> {{ date('Y/m/d') }}</div>
                <div><strong>الرقم:</strong> LV-{{ date('Y') }}-{{ str_pad($leaveRequest->id ?? 0, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- ===== العنوان ===== -->
        <div class="main-title">
            <i class="fas fa-calendar-alt"></i> طلب إجازة سنوية
        </div>

        <!-- ===== بيانات الموظف ===== -->
        <div class="info-card">
            <div class="card-title">
                <i class="fas fa-user"></i> بيانات الموظف
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <span class="label">👤 اسم الموظف:</span>
                    <span class="value">{{ $leaveRequest->employee->name }}</span>
                </div>
                <div class="info-item">
                    <span class="label">🆔 رقم الموظف:</span>
                    <span class="value">{{ $leaveRequest->employee->job_number ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="label">🏢 القسم:</span>
                    <span class="value">{{ $leaveRequest->employee->department->name ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="label">📁 المشروع:</span>
                    <span class="value">{{ $leaveRequest->employee->project->name ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- ===== تفاصيل الإجازة ===== -->
        <div class="info-card">
            <div class="card-title">
                <i class="fas fa-info-circle"></i> تفاصيل الإجازة السنوية
            </div>

            <div class="leave-details">
                <div class="detail-box">
                    <div class="detail-label">📅 تاريخ البداية</div>
                    <div class="detail-value">{{ \Carbon\Carbon::parse($leaveRequest->start_date)->format('d/m/Y') }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">📅 تاريخ النهاية</div>
                    <div class="detail-value">{{ \Carbon\Carbon::parse($leaveRequest->end_date)->format('d/m/Y') }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">📊 عدد الأيام</div>
                    <div class="detail-value"><span class="days-number">{{ $days }}</span> يوم</div>
                </div>
            </div>

            <div style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #e2e5ea;">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="label">📝 السبب:</span>
                        <span class="value">{{ $leaveRequest->reason ?? 'أجازة سنوية' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">📌 الحالة:</span>
                        <span class="value">
                            @switch($leaveRequest->status)
                                @case('pending')
                                    <span class="badge-status pending">⏳ قيد الانتظار</span>
                                    @break
                                @case('approved')
                                    <span class="badge-status approved">✅ مقبول</span>
                                    @break
                                @case('rejected')
                                    <span class="badge-status rejected">❌ مرفوض</span>
                                    @break
                                @default
                                    <span class="badge-status pending">⏳ قيد الانتظار</span>
                            @endswitch
                        </span>
                    </div>
                </div>
                <div class="info-grid" style="margin-top: 4px;">
                    <div class="info-item">
                        <span class="label">📅 تاريخ التقديم:</span>
                        <span class="value">{{ \Carbon\Carbon::parse($leaveRequest->created_at)->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">🔄 تاريخ الموافقة:</span>
                        <span class="value">
                            @if($leaveRequest->status == 'approved' && $leaveRequest->updated_at)
                                {{ \Carbon\Carbon::parse($leaveRequest->updated_at)->format('d/m/Y H:i') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== التوقيعات ===== -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-label">
                    <i class="fas fa-pen"></i> توقيع الموظف
                </div>
                @if ($leaveRequest->employee_signature ?? false)
                    <img src="{{ $leaveRequest->employee_signature }}" alt="توقيع الموظف" class="signature-image">
                @else
                    <div class="signature-line"></div>
                @endif
                <div class="signature-date">التاريخ: {{ date('d/m/Y') }}</div>
            </div>
            <div class="signature-box">
                <div class="signature-label">
                    <i class="fas fa-pen"></i> توقيع المدير
                </div>
                @if ($leaveRequest->manager_signature ?? false)
                    <img src="{{ $leaveRequest->manager_signature }}" alt="توقيع المدير" class="signature-image">
                @else
                    <div class="signature-line"></div>
                @endif
                <div class="signature-date">التاريخ: {{ date('d/m/Y') }}</div>
            </div>
        </div>

        <!-- ===== ملاحظة ===== -->
        <div class="footer-note">
            هذا الطلب معتمد ويعتبر سنداً رسمياً للإجازة السنوية
            <br>
            <small>تم الإنشاء بتاريخ: {{ date('Y/m/d h:i A') }}</small>
        </div>
    </div>

    <script>
        function printDocument() {
            window.print();
        }

        function downloadPDF() {
            const element = document.getElementById('printArea');
            const employeeName = '{{ $leaveRequest->employee->name ?? 'موظف' }}';
            const opt = {
                margin:        [0.5, 0.5, 0.5, 0.5],
                filename:     `طلب_إجازة_سنوية_${employeeName}.pdf`,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>