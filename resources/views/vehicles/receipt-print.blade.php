<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عهدة تسليم سيارة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4;
            margin: 10mm 16mm 10mm 16mm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Cairo, Tahoma, Arial, sans-serif;
            background: white;
            padding: 0;
            direction: rtl;
            color: #1a1a1a;
            font-size: 13px;
            line-height: 1.5;
        }
        
        .page {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
        }
        
        /* ===== HEADER ===== */
        .header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            border-bottom: 3px double #1a3c6e;
            padding-bottom: 10px;
            margin-bottom: 12px;
            width: 100% !important;
        }
        
        .header-logo {
            flex: 0 0 70px !important;
            text-align: center;
        }
        
        .logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border: 2px solid #1a3c6e;
            border-radius: 8px;
            padding: 5px;
            background: white;
            display: inline-block;
        }
        
        .logo-placeholder {
            width: 70px;
            height: 70px;
            background: #1a3c6e;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            font-weight: bold;
        }
        
        .header-center {
            flex: 1 !important;
            text-align: center !important;
            padding: 0 12px;
        }
        
        .header-center .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #1a3c6e;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        
        .header-center .company-sub {
            font-size: 12px;
            color: #666;
            line-height: 1.4;
        }
        
        .header-left {
            flex: 0 0 auto !important;
            text-align: left !important;
            font-size: 12px;
            color: #555;
            border-right: 2px solid #1a3c6e;
            padding-right: 14px;
            min-width: 150px;
        }
        
        .header-left .ref {
            font-weight: bold;
            color: #1a3c6e;
            margin-bottom: 2px;
        }
        
        /* ===== TITLE ===== */
        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #1a3c6e;
            margin: 6px 0 10px 0;
            padding: 6px 12px;
            background: #f0f4f8;
            border-radius: 6px;
            border-right: 5px solid #1a3c6e;
            border-left: 5px solid #1a3c6e;
        }
        
        /* ===== INFO BAR ===== */
        .info-bar {
            display: flex !important;
            justify-content: space-between !important;
            background: #f8f9fa;
            padding: 5px 14px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: 12px;
            border: 1px solid #e0e0e0;
            flex-wrap: nowrap !important;
        }
        
        .info-bar .label {
            color: #777;
        }
        
        .info-bar .value {
            font-weight: bold;
            color: #1a3c6e;
        }
        
        /* ===== BODY ===== */
        .body-text {
            font-size: 13px;
            line-height: 2;
            text-align: justify;
            margin-bottom: 8px;
        }
        
        .body-text .highlight {
            color: #1a3c6e;
            font-weight: bold;
        }
        
        /* ===== VEHICLE DETAILS ===== */
        .vehicle-details {
            border: 1px solid #d0d7de;
            border-radius: 6px;
            overflow: hidden;
            margin: 8px 0 10px 0;
        }
        
        .vehicle-details .head {
            background: #1a3c6e;
            color: white;
            padding: 5px 14px;
            font-weight: bold;
            font-size: 13px;
        }
        
        .vehicle-details table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .vehicle-details td {
            padding: 4px 12px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }
        
        .vehicle-details tr:last-child td {
            border-bottom: none;
        }
        
        .vehicle-details .label-cell {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
            width: 30%;
            font-size: 12px;
        }
        
        .vehicle-details .value-cell {
            color: #1a1a1a;
            font-size: 12px;
        }
        
        /* ===== CLAUSES ===== */
        .clauses {
            margin: 8px 0 10px 0;
        }
        
        .clauses .clause-title {
            font-weight: bold;
            color: #1a3c6e;
            font-size: 13px;
            margin-bottom: 4px;
        }
        
        .clauses ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .clauses ul li {
            padding: 3px 22px 3px 0;
            position: relative;
            font-size: 12px;
            line-height: 1.7;
            border-bottom: 1px dashed #f0f0f0;
        }
        
        .clauses ul li:last-child {
            border-bottom: none;
        }
        
        .clauses ul li::before {
            content: "✓";
            position: absolute;
            right: 0;
            color: #1a3c6e;
            font-weight: bold;
            font-size: 13px;
        }
        
        .clauses ul li strong {
            color: #1a3c6e;
        }
        
        /* ===== CONFIRMATION ===== */
        .confirmation {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            color: #1a3c6e;
            padding: 6px 12px;
            background: #f8f9fa;
            border-radius: 6px;
            border-right: 4px solid #1a3c6e;
            border-left: 4px solid #1a3c6e;
            margin: 8px 0 10px 0;
        }
        
        /* ===== NOTES ===== */
        .notes-section {
            margin: 10px 0 12px 0;
        }
        
        .notes-section .notes-title {
            font-weight: bold;
            color: #1a3c6e;
            font-size: 13px;
            margin-bottom: 5px;
        }
        
        .notes-section .notes-lines {
            border: 1px solid #d0d7de;
            border-radius: 6px;
            padding: 4px 6px;
            min-height: 70px;
            background: #fafafa;
        }
        
        .notes-section .notes-lines .line {
            height: 24px;
            border-bottom: 1px dashed #ddd;
            width: 100%;
        }
        
        .notes-section .notes-lines .line:last-child {
            border-bottom: none;
        }
        
        .notes-section .notes-lines .line-number {
            display: inline-block;
            color: #ccc;
            font-size: 11px;
            margin-left: 8px;
            font-weight: bold;
        }
        
        /* ===== SIGNATURES ===== */
        .signatures {
            width: 100% !important;
            border-top: 2px solid #1a3c6e;
            padding-top: 6px;
            margin-top: 5px;
            border-collapse: collapse;
        }
        
        .signatures td {
            text-align: center;
            padding: 0 14px;
            vertical-align: top;
            width: 33.33%;
        }
        
        .signatures td:first-child {
            padding-right: 0;
        }
        
        .signatures td:last-child {
            padding-left: 0;
        }
        
        .signature-box .sig-label {
            font-size: 11px;
            color: #888;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .signature-box .name {
            font-weight: bold;
            font-size: 13px;
            color: #1a3c6e;
            margin-bottom: 2px;
        }
        
        .signature-box .job-title {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .signature-box .line {
            height: 26px;
            border-bottom: 1.5px solid #1a3c6e;
            margin: 4px 0 3px 0;
        }
        
        .signature-box .date {
            font-size: 10px;
            color: #999;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            margin-top: 2px;
            padding-top: 4px;
            border-top: 1px solid #e0e0e0;
            font-size: 10px;
            color: #aaa;
            text-align: center;
            line-height: 1.6;
        }
        
        .footer .dot {
            display: inline-block;
            margin: 0 6px;
            color: #ddd;
        }
        
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .page {
                padding: 0 !important;
                margin: 0 auto !important;
                max-width: 100% !important;
            }
            
            .signatures {
                display: table !important;
                width: 100% !important;
            }
            
            .signatures td {
                display: table-cell !important;
                width: 33.33% !important;
            }
            
            .notes-section .notes-lines .line {
                border-bottom: 1px dashed #ccc !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        
        <!-- ===== HEADER ===== -->
        <div class="header">
            <div class="header-logo">
                <img src="{{ asset('img/color_full_logo.jpg') }}" class="logo" alt="شعار الشركة">
            </div>
            <div class="header-center">
                <div class="company-name">شركة القمم العالية القابضة</div>
                <div class="company-sub">
                    للمقاولات والاستثمار العقاري - بنغازي - ليبيا
                </div>
            </div>
            <div class="header-left">
                <div class="ref">رقم العهدة: <strong>RCP-{{ $vehicle->id }}-{{ date('Ymd') }}</strong></div>
                <div>التاريخ: <strong>{{ now()->format('Y-m-d') }}</strong></div>
            </div>
        </div>
        
        <!-- ===== TITLE ===== -->
        <div class="title">عهدة تسليم سيارة</div>
        
        <!-- ===== INFO BAR ===== -->
        <div class="info-bar">
            <span><span class="label">السيارة:</span> <span class="value">{{ $vehicle->name }}</span></span>
            <span><span class="label">رقم اللوحة:</span> <span class="value">{{ $vehicle->plate_number }}</span></span>
            <span><span class="label">الموديل:</span> <span class="value">{{ $vehicle->model }} - {{ $vehicle->year }}</span></span>
        </div>
        
        <!-- ===== BODY ===== -->
        <p class="body-text">
            أنا الموقع أدناه <span class="highlight">{{ $currentAssignment ? ($currentAssignment->employee ? $currentAssignment->employee->name : $currentAssignment->boardMember->name) : '.........................' }}</span> 
            بموجب هذا أقر بأنني قد استلمت السيارة التالية من إدارة شركة <span class="highlight">القمم العالية القابضة</span>:
        </p>
        
        <!-- ===== VEHICLE DETAILS ===== -->
        <div class="vehicle-details">
            <div class="head">بيانات السيارة</div>
            <table>
                <tr>
                    <td class="label-cell">اسم السيارة</td>
                    <td class="value-cell"><strong>{{ $vehicle->name }}</strong></td>
                </tr>
                <tr>
                    <td class="label-cell">رقم اللوحة</td>
                    <td class="value-cell"><strong>{{ $vehicle->plate_number }}</strong></td>
                </tr>
                <tr>
                    <td class="label-cell">الموديل</td>
                    <td class="value-cell">{{ $vehicle->model }} - {{ $vehicle->year }}</td>
                </tr>
                <tr>
                    <td class="label-cell">نوع السيارة</td>
                    <td class="value-cell">{{ $vehicle->type_text }}</td>
                </tr>
                <tr>
                    <td class="label-cell">رقم الشاسيه</td>
                    <td class="value-cell">{{ $vehicle->chassis_number ?? 'غير محدد' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">رقم الموتور</td>
                    <td class="value-cell">{{ $vehicle->engine_number ?? 'غير محدد' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">اللون</td>
                    <td class="value-cell">{{ $vehicle->color ?? 'غير محدد' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">نوع الوقود</td>
                    <td class="value-cell">{{ $vehicle->fuel_type_text }}</td>
                </tr>
                <tr>
                    <td class="label-cell">عدد الكيلومترات</td>
                    <td class="value-cell">{{ number_format($vehicle->mileage) }} كم</td>
                </tr>
            </table>
        </div>
        
        <!-- ===== CLAUSES ===== -->
        <div class="clauses">
            <div class="clause-title">التعهدات والالتزامات</div>
            <ul>
                <li><strong>الالتزام بقواعد المرور</strong> والسرعة المحددة، وعدم مخالفة القوانين المرورية.</li>
                <li><strong>المحافظة على السيارة</strong> ومراعاة الدقة في التعامل معها، وإبلاغ الإدارة فوراً عن أي عطل أو حادث.</li>
                <li><strong>استخدام السيارة</strong> حصرياً لأغراض العمل الرسمية، وعدم استخدامها في أي أغراض شخصية.</li>
                <li><strong>عدم التنازل</strong> عن السيارة أو إعارتها لأي شخص آخر دون موافقة خطية من الإدارة.</li>
                <li><strong>تسليم السيارة</strong> بحالة جيدة عند طلب الإدارة، أو عند ترك العمل، أو عند الذهاب في إجازة.</li>
                <li><strong>تحمل المسؤولية</strong> عن أي مخالفات مرورية أو أضرار تلحق بالسيارة نتيجة الإهمال.</li>
                <li><strong>إجراء الصيانة الدورية</strong> في المواعيد المحددة والإبلاغ عن أي أعطال فوراً.</li>
            </ul>
        </div>
        
        <!-- ===== CONFIRMATION ===== -->
        <div class="confirmation">
            "أقر بأن جميع المعلومات صحيحة، وأنني اطلعت على البنود وأتعهد بالالتزام بها."
        </div>
        
        <!-- ===== NOTES ===== -->
        <div class="notes-section">
            <div class="notes-title">
                <i class="fas fa-pen" style="margin-left: 6px;"></i> ملاحظات
            </div>
            <div class="notes-lines">
                <div class="line"><span class="line-number">1.</span></div>
                <div class="line"><span class="line-number">2.</span></div>
                <div class="line"><span class="line-number">3.</span></div>
            </div>
        </div>
        
        <!-- ===== SIGNATURES ===== -->
        <table class="signatures">
            <tr>
                <td>
                    <div class="signature-box">
                        <div class="sig-label">توقيع المستلم</div>
                        <div class="name">{{ $currentAssignment ? ($currentAssignment->employee ? $currentAssignment->employee->name : $currentAssignment->boardMember->name) : '.........................' }}</div>
                        <div class="job-title">{{ $currentAssignment ? ($currentAssignment->employee ? $currentAssignment->employee->job_title ?? 'موظف' : 'عضو مجلس') : '.........................' }}</div>
                        <div class="line"></div>
                        <div class="date">التاريخ: ___ / ___ / _____</div>
                    </div>
                </td>
               
                <td>
                    <div class="signature-box">
                        <div class="sig-label">مسئول الحركة</div>
                        <div class="name">مسئول الحركة</div>
                        <div class="job-title">التوقيع والختم</div>
                        <div class="line"></div>
                        <div class="date">التاريخ: ___ / ___ / _____</div>
                    </div>
                </td>
                 <td>
                    <div class="signature-box">
                        <div class="sig-label">مدير الشؤون الإدارية</div>
                        <div class="name">مدير الشؤون الإدارية</div>
                        <div class="job-title">التوقيع والختم</div>
                        <div class="line"></div>
                        <div class="date">التاريخ: ___ / ___ / _____</div>
                    </div>
                </td>
            </tr>
        </table>
        
        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <span>هذه العهدة مستند رسمي يحفظ في ملف السيارة</span>
            <span class="dot">•</span>
            <span>نسخة للمستلم وأخرى للإدارة</span>
            <span class="dot">•</span>
            <span>تم الإنشاء: {{ now()->format('Y-m-d H:i') }}</span>
        </div>
        
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
        
        // إغلاق الصفحة بعد الطباعة أو الإلغاء
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>