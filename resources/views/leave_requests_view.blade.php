<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب إجازة - {{ $leaveRequest->employee->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Cairo', sans-serif;
            font-size: 12pt;
            background-color: #fff;
            color: #1a1a1a;
            direction: rtl;
            text-align: right;
            line-height: 1.6;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background-color: #fff;
            padding: 10mm;
            border: 1px solid #003087;
            position: relative;
            padding-bottom: 20mm;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 8mm;
            margin-bottom: 10mm;
            border-bottom: 1px solid #003087;
            min-height: 30mm;
        }
        .header-logo img {
            max-width: 40mm;
            height: auto;
        }
        .header-info {
            text-align: left;
        }
        .header-info h1 {
            font-size: 16pt;
            font-weight: 700;
            color: #003087;
            margin: 0;
        }
        .header-info p {
            font-size: 10pt;
            color: #4a4a4a;
            margin: 2mm 0 0;
        }
        .title {
            font-size: 18pt;
            font-weight: 700;
            color: #003087;
            text-align: center;
            margin: 10mm 0;
            padding-bottom: 5mm;
            border-bottom: 1px solid #e0e0e0;
        }
        .section {
            margin-bottom: 12mm;
        }
        .section-title {
            font-size: 14pt;
            font-weight: 600;
            color: #003087;
            margin-bottom: 5mm;
            padding-bottom: 2mm;
            border-bottom: 1px solid #e0e0e0;
        }
        .section-content {
            padding: 0 5mm;
        }
        .section-content .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 4mm;
            padding: 2mm 0;
            border-bottom: 1px dashed #e0e0e0;
        }
        .section-content .row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .section-content .item {
            display: flex;
            justify-content: space-between;
            width: 48%;
            font-size: 11pt;
        }
        .section-content .item.full-width {
            width: 100%;
        }
        .section-content label {
            font-weight: 600;
            color: #333;
            width: 40%;
        }
        .section-content span {
            color: #1a1a1a;
            width: 60%;
        }
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 10mm;
        }
        .signature div {
            width: 45%;
            text-align: center;
        }
        .signature p {
            font-size: 10pt;
            color: #1a1a1a;
            margin: 0 0 5mm;
        }
        .signature hr {
            border: 0;
            border-top: 1px solid #1a1a1a;
        }
        .signature img {
            max-width: 80mm;
            height: auto;
            margin-top: 1mm;
        }
        .buttons {
            text-align: center;
            margin-top: 10mm;
        }
        .buttons button {
            padding: 3mm 6mm;
            margin: 0 3mm;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11pt;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        .print-button {
            background-color: #003087;
            color: #fff;
        }
        .print-button:hover {
            background-color: #00205b;
        }
        .download-button {
            background-color: #007B33;
            color: #fff;
        }
        .download-button:hover {
            background-color: #005F26;
        }
        .footer {
            bottom: 10mm;
            width: 190mm;
            text-align: center;
            font-size: 9pt;
            color: #777;
            border-top: 1px solid #e0e0e0;
            padding-top: 3mm;
        }
        @media print {
            body {
                background-color: #fff;
                margin: 0;
                padding: 0;
            }
            .page {
                margin: 0;
                width: 210mm;
                height: 297mm;
                padding: 10mm;
                border: 1px solid #000;
                page-break-after: avoid;
                page-break-inside: avoid;
                padding-bottom: 20mm;
            }
            .buttons {
                display: none;
            }
            .header {
                border-bottom-color: #000;
            }
            .title {
                border-bottom-color: #000;
            }
            .section-title {
                border-bottom-color: #000;
            }
            .section-content .row {
                border-bottom-color: #000;
            }
            .footer {
                position: fixed;
                bottom: 5mm;
                border-top-color: #000;
            }
            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div class="header-logo">
                <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
            </div>
            <div class="header-info">
                <h1>{{ config('app.company_name') }}</h1>
                <h3>{{ config('app.company_name_EN') }}</h3>
                <p>العنوان: {{ $company_address ?? '[عنوان الشركة]' }}</p>
                <p>الهاتف: {{ $company_phone ?? '[رقم الهاتف]' }}</p>
                <p>البريد الإلكتروني: {{ $company_email ?? '[البريد الإلكتروني]' }}</p>
            </div>
        </div>
        <div class="title">طلب إجازة</div>
        <div class="section">
            <div class="section-title">بيانات الموظف</div>
            <div class="section-content">
                <div class="row">
                    <div class="item">
                        <label>اسم الموظف:</label>
                        <span>{{ $leaveRequest->employee->name }}</span>
                    </div>
                    <div class="item">
                        <label>رقم الموظف:</label>
                        <span>{{ $leaveRequest->employee->job_number ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="section">
            <div class="section-title">تفاصيل الإجازة</div>
            <div class="section-content">
                <div class="row">
                    <div class="item full-width">
                        <label>نوع الإجازة:</label>
                        <span>
                            @switch($leaveRequest->type)
                                @case('sick') مرضية @break
                                @case('official') غياب بإذن @break
                                @case('other') أخرى @break
                                @case('unpaid') أجازة بدون مرتب @break
                                @default {{ $leaveRequest->type }}
                            @endswitch
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="item">
                        <label>تاريخ البدء:</label>
                        <span>{{ $leaveRequest->start_date }}</span>
                    </div>
                    <div class="item">
                        <label>تاريخ الانتهاء:</label>
                        <span>{{ $leaveRequest->end_date }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="item full-width">
                        <label>عدد الأيام:</label>
                        <span>{{ \Carbon\Carbon::parse($leaveRequest->start_date)->diffInDays(\Carbon\Carbon::parse($leaveRequest->end_date), true) + 1 }} يوم</span>
                    </div>
                </div>
                <div class="row">
                    <div class="item full-width">
                        <label>السبب:</label>
                        <span>{{ $leaveRequest->reason ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="section">
            <div class="section-title">حالة الطلب</div>
            <div class="section-content">
                <div class="row">
                    <div class="item">
                        <label>حالة الطلب:</label>
                        <span>
                            @switch($leaveRequest->status)
                                @case('pending') قيد الانتظار @break
                                @case('approved') مقبول @break
                                @case('rejected') مرفوض @break
                            @endswitch
                        </span>
                    </div>
                    <div class="item">
                        <label>تاريخ التقديم:</label>
                        <span>{{ $leaveRequest->created_at->format('Y-m-d H:i:s') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="signature">
            <div>
                <p>توقيع الموظف</p>
                @if ($leaveRequest->employee_signature ?? false)
                    <img src="{{ $leaveRequest->employee_signature }}" alt="توقيع الموظف">
                @endif
            </div>
            <div>
                <p>توقيع المدير</p>
                @if ($leaveRequest->manager_signature ?? false)
                    <img src="{{ $leaveRequest->manager_signature }}" alt="توقيع المدير">
                @endif
            </div>
        </div>
        <div class="buttons">
            <button class="print-button" onclick="window.print()">🖨️ طباعة</button>
            <button class="download-button" onclick="downloadAsPDF()">⬇ تحميل PDF</button>
        </div>
        <div class="footer">
            <p>وثيقة رسمية صادرة عن {{ $company_name ?? 'شركة [اسم الشركة]' }} | تم إنشاؤها بتاريخ {{ now()->format('Y-m-d') }}</p>
        </div>
    </div>
    <script>
        function downloadAsPDF() {
            const element = document.querySelector('.page');
            html2pdf()
                .set({
                    filename: 'طلب_إجازة_{{ $leaveRequest->employee->name }}_{{ $leaveRequest->id }}.pdf',
                    image: { type: 'jpeg', quality: 0.95 },
                    html2canvas: { scale: 2, useCORS: true, windowWidth: 794, windowHeight: 1123 },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                    margin: [10, 10, 15, 10]
                })
                .from(element)
                .save();
        }
        @if (isset($download_pdf) && $download_pdf)
            window.onload = function() {
                downloadAsPDF();
            };
        @endif
    </script>
</body>
</html>