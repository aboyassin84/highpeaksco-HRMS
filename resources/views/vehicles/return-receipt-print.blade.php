<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إقرار تسليم سيارة - {{ $vehicle->name }}</title>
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
        
        .title .sub-title {
            display: block;
            font-size: 14px;
            color: #666;
            font-weight: normal;
            margin-top: 3px;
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
        
        .status-badge {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            background: #d4edda;
            color: #155724;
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
        
        /* ===== CHECKLIST ===== */
        .checklist {
            margin: 8px 0 10px 0;
        }
        
        .checklist .checklist-title {
            font-weight: bold;
            color: #1a3c6e;
            font-size: 13px;
            margin-bottom: 6px;
            padding: 4px 12px;
            background: #e8edf4;
            border-radius: 4px;
        }
        
        .checklist table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .checklist th {
            background: #1a3c6e;
            color: white;
            padding: 4px 10px;
            border: 1px solid #1a3c6e;
            font-size: 12px;
            text-align: center;
        }
        
        .checklist td {
            padding: 5px 10px;
            border: 1px solid #d0d7de;
            font-size: 12px;
            vertical-align: middle;
        }
        
        .checklist .item-label {
            font-weight: bold;
            color: #333;
            width: 30%;
        }
        
        .checklist .status-col {
            width: 20%;
            text-align: center;
        }
        
        .checklist .notes-col {
            width: 50%;
        }
        
        .checklist .status-ok {
            color: #28a745;
            font-weight: bold;
        }
        
        .checklist .status-not-ok {
            color: #dc3545;
            font-weight: bold;
        }
        
        .checklist .notes-input {
            width: 100%;
            border: none;
            border-bottom: 1px dashed #ccc;
            background: transparent;
            padding: 2px 6px;
            font-size: 11px;
            color: #555;
            min-height: 30px;
            font-family: inherit;
        }
        
        .checklist .notes-placeholder {
            color: #bbb;
            font-size: 10px;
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
                <div class="ref">رقم الإقرار: <strong>RTR-{{ $vehicle->id }}-{{ date('Ymd') }}</strong></div>
                <div>التاريخ: <strong>{{ now()->format('Y-m-d') }}</strong></div>
            </div>
        </div>
        
        <!-- ===== TITLE ===== -->
        <div class="title">
            إقرار تسليم سيارة
            <span class="sub-title">تسليم السيارة وإعادتها إلى الإدارة</span>
        </div>
        
        <!-- ===== INFO BAR ===== -->
        <div class="info-bar">
            <span><span class="label">السيارة:</span> <span class="value">{{ $vehicle->name }}</span></span>
            <span><span class="label">رقم اللوحة:</span> <span class="value">{{ $vehicle->plate_number }}</span></span>
            <span><span class="label">الحالة:</span> 
                <span class="status-badge">✓ قيد التسليم</span>
            </span>
        </div>
        
        <!-- ===== BODY ===== -->
        <p class="body-text">
            أنا الموقع أدناه <span class="highlight">{{ $currentAssignment ? ($currentAssignment->employee ? $currentAssignment->employee->name : $currentAssignment->boardMember->name) : '.........................' }}</span> 
            أقر بأنني قمت بتسليم السيارة المذكورة أعلاه إلى إدارة شركة <span class="highlight">القمم العالية القابضة</span>، 
            مع التأكيد على الحالة الفعلية للسيارة كما هو موضح أدناه:
        </p>
        
        <!-- ===== VEHICLE DETAILS ===== -->
        <div class="vehicle-details">
            <div class="head">بيانات السيارة المسلّمة</div>
            <table>
                <tr>
                    <td class="label-cell">اسم السيارة</td>
                    <td class="value-cell"><strong>{{ $vehicle->name }}</strong></td>
                    <td class="label-cell" style="width:18%;">تاريخ الاستلام</td>
                    <td class="value-cell" style="width:22%;">{{ $currentAssignment ? $currentAssignment->assignment_date : '--' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">رقم اللوحة</td>
                    <td class="value-cell"><strong>{{ $vehicle->plate_number }}</strong></td>
                    <td class="label-cell">تاريخ التسليم</td>
                    <td class="value-cell"><strong style="color: #dc3545;">___ / ___ / _____</strong></td>
                </tr>
                <tr>
                    <td class="label-cell">الموديل / السنة</td>
                    <td class="value-cell">{{ $vehicle->model }} - {{ $vehicle->year }}</td>
                    <td class="label-cell">اللون</td>
                    <td class="value-cell">{{ $vehicle->color ?? 'غير محدد' }}</td>
                </tr>
            </table>
        </div>
        
        <!-- ===== CHECKLIST ===== -->
        <div class="checklist">
            <div class="checklist-title">📋 قائمة فحص حالة السيارة</div>
            <table>
                <thead>
                    <tr>
                        <th style="width:30%;">العنصر</th>
                        <th style="width:20%;">الحالة</th>
                        <th style="width:50%;">ملاحظات (في حالة وجود تلف أو عطل)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="item-label">السيارة الرئيسية</td>
                        <td class="status-col">
                            <span class="status-ok">☑ سليمة</span><br>
                            <span style="font-size: 11px; color: #999;">أو</span><br>
                            <span class="status-not-ok">☐ تالفة</span>
                        </td>
                        <td class="notes-col">
                            <div class="notes-input" style="min-height: 30px;">
                                <span class="notes-placeholder">..................................................</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="item-label">المحرك والأداء</td>
                        <td class="status-col">
                            <span class="status-ok">☑ يعمل بشكل طبيعي</span><br>
                            <span style="font-size: 11px; color: #999;">أو</span><br>
                            <span class="status-not-ok">☐ به مشاكل</span>
                        </td>
                        <td class="notes-col">
                            <div class="notes-input" style="min-height: 30px;">
                                <span class="notes-placeholder">..................................................</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="item-label">الإطارات</td>
                        <td class="status-col">
                            <span class="status-ok">☑ سليمة</span><br>
                            <span style="font-size: 11px; color: #999;">أو</span><br>
                            <span class="status-not-ok">☐ تالفة / بحاجة تغيير</span>
                        </td>
                        <td class="notes-col">
                            <div class="notes-input" style="min-height: 30px;">
                                <span class="notes-placeholder">..................................................</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="item-label">الملحقات الإضافية</td>
                        <td class="status-col">
                            <span class="status-ok">☑ موجودة</span><br>
                            <span style="font-size: 11px; color: #999;">أو</span><br>
                            <span class="status-not-ok">☐ مفقودة</span>
                        </td>
                        <td class="notes-col">
                            <div class="notes-input" style="min-height: 30px;">
                                <span class="notes-placeholder">..................................................</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="item-label">عدد الكيلومترات</td>
                        <td class="status-col" style="font-weight: bold;">
                            {{ number_format($vehicle->mileage) }} كم
                        </td>
                        <td class="notes-col">
                            <div class="notes-input" style="min-height: 30px;">
                                <span class="notes-placeholder">..................................................</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div style="margin-top: 6px; font-size: 11px; color: #888; text-align: center; background: #f8f9fa; padding: 4px; border-radius: 4px;">
                ⚠️ يتم وضع علامة (✓) في المربع المناسب للحالة الفعلية، وتسجيل الملاحظات التفصيلية في العمود المخصص
            </div>
        </div>
        
        <!-- ===== CONFIRMATION ===== -->
        <div class="confirmation">
            "أقر بأن جميع المعلومات المذكورة أعلاه صحيحة ودقيقة، وأتعهد بأن السيارة تم تسليمها بالحالة الموثقة أعلاه."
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
            <span>هذا الإقرار يؤكد تسليم السيارة وإعادتها إلى الإدارة</span>
            <span class="dot">•</span>
            <span>نسخة للمستخدم وأخرى للإدارة</span>
            <span class="dot">•</span>
            <span>تم الإنشاء: {{ now()->format('Y-m-d H:i') }}</span>
        </div>
        
    </div>
    
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
        
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>