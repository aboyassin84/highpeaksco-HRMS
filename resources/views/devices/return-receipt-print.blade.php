<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إقرار تسليم جهاز - {{ $device->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ===== إعدادات الصفحة ===== */
        @page {
            size: A4;
            margin: 10mm 15mm 10mm 15mm;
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
            margin: 0;
            direction: rtl;
            color: #1a1a1a;
            font-size: 13px;
            line-height: 1.6;
        }
        
        .page {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            padding: 0;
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
            padding: 0 15px;
        }
        
        .header-center .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #1a3c6e;
            letter-spacing: 1px;
            margin-bottom: 3px;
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
            padding-right: 15px;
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
            margin: 8px 0 12px 0;
            padding: 8px 12px;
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
            padding: 8px 15px;
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 13px;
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
            font-size: 14px;
            line-height: 2;
            text-align: justify;
            margin-bottom: 12px;
        }
        
        .body-text .highlight {
            color: #1a3c6e;
            font-weight: bold;
        }
        
        /* ===== DEVICE DETAILS ===== */
        .device-details {
            border: 1px solid #d0d7de;
            border-radius: 6px;
            overflow: hidden;
            margin: 10px 0 12px 0;
        }
        
        .device-details .head {
            background: #1a3c6e;
            color: white;
            padding: 6px 15px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .device-details table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .device-details td {
            padding: 6px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        
        .device-details tr:last-child td {
            border-bottom: none;
        }
        
        .device-details .label-cell {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
            width: 20%;
            font-size: 13px;
        }
        
        .device-details .value-cell {
            color: #1a1a1a;
            font-size: 13px;
        }
        
        .device-details .serial {
            color: #1a3c6e;
            font-weight: bold;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        
        /* ===== CHECKLIST ===== */
        .checklist {
            margin: 10px 0 12px 0;
        }
        
        .checklist .checklist-title {
            font-weight: bold;
            color: #1a3c6e;
            font-size: 14px;
            margin-bottom: 8px;
            padding: 6px 12px;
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
            padding: 6px 12px;
            border: 1px solid #1a3c6e;
            font-size: 13px;
            text-align: center;
        }
        
        .checklist td {
            padding: 8px 12px;
            border: 1px solid #d0d7de;
            font-size: 13px;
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
            padding: 4px 6px;
            font-size: 12px;
            color: #555;
            min-height: 35px;
            font-family: inherit;
        }
        
        .checklist .notes-placeholder {
            color: #bbb;
            font-size: 11px;
        }
        
        /* ===== CONFIRMATION ===== */
        .confirmation {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            color: #1a3c6e;
            padding: 8px 12px;
            background: #f8f9fa;
            border-radius: 6px;
            border-right: 4px solid #1a3c6e;
            border-left: 4px solid #1a3c6e;
            margin: 10px 0 15px 0;
        }
        
        /* ===== SIGNATURES ===== */
        .signatures {
            width: 100% !important;
            border-top: 2px solid #1a3c6e;
            padding-top: 15px;
            margin-top: 12px;
            border-collapse: collapse;
        }
        
        .signatures td {
            text-align: center;
            padding: 0 15px;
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
            font-size: 12px;
            color: #888;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .signature-box .name {
            font-weight: bold;
            font-size: 14px;
            color: #1a3c6e;
            margin-bottom: 2px;
        }
        
        .signature-box .job-title {
            font-size: 12px;
            color: #666;
            margin-bottom: 6px;
        }
        
        .signature-box .line {
            height: 35px;
            border-bottom: 1.5px solid #1a3c6e;
            margin: 4px 0 3px 0;
        }
        
        .signature-box .date {
            font-size: 11px;
            color: #999;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
            font-size: 11px;
            color: #aaa;
            text-align: center;
            line-height: 1.6;
        }
        
        .footer .dot {
            display: inline-block;
            margin: 0 6px;
            color: #ddd;
        }
        
        /* ===== PRINT STYLES ===== */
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
            
            .header {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                width: 100% !important;
            }
            
            .header-logo {
                flex: 0 0 70px !important;
            }
            
            .header-center {
                flex: 1 !important;
                text-align: center !important;
            }
            
            .header-left {
                flex: 0 0 auto !important;
                text-align: left !important;
            }
            
            .info-bar {
                display: flex !important;
                justify-content: space-between !important;
                flex-wrap: nowrap !important;
            }
            
            .signatures {
                display: table !important;
                width: 100% !important;
                border-collapse: collapse !important;
            }
            
            .signatures td {
                display: table-cell !important;
                width: 33.33% !important;
                text-align: center !important;
                vertical-align: top !important;
                padding: 0 15px !important;
            }
            
            .device-details {
                page-break-inside: avoid !important;
            }
            
            .checklist table {
                page-break-inside: avoid !important;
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
                    @if($device->project->address) {{ $device->project->address }} @endif
                    @if($device->project->phone) | هاتف: {{ $device->project->phone }} @endif
                </div>
            </div>
            
            <div class="header-left">
                <div class="ref">رقم الإقرار: <strong>RTR-{{ $device->id }}-{{ $assignment->id }}</strong></div>
                <div>التاريخ: <strong>{{ $assignment->return_date ? $assignment->return_date->format('Y-m-d') : '___ / ___ / _____' }}</strong></div>
            </div>
        </div>
        
        <!-- ===== TITLE ===== -->
        <div class="title">
            إقرار تسليم جهاز
            <span class="sub-title">تسليم الجهاز وإعادته إلى الإدارة</span>
        </div>
        
        <!-- ===== INFO BAR ===== -->
        <div class="info-bar">
            <span><span class="label">الجهاز:</span> <span class="value">{{ $device->name }}</span></span>
            <span><span class="label">الرقم التسلسلي:</span> <span class="value">{{ $device->serial_number }}</span></span>
            <span><span class="label">الحالة:</span> 
                <span class="status-badge">✓ قيد التسليم</span>
            </span>
        </div>
        
        <!-- ===== BODY ===== -->
        <p class="body-text">
            أنا الموقع أدناه <span class="highlight">{{ $assignment->holder_name }}</span>
            ({{ $assignment->holder_title }})
            أقر بأنني قمت بتسليم الجهاز المذكور أعلاه إلى إدارة شركة <span class="highlight">القمم العالية القابضة</span>، 
            مع التأكيد على الحالة الفعلية للجهاز وملحقاته كما هو موضح أدناه:
        </p>
        
        <!-- ===== DEVICE DETAILS ===== -->
        <div class="device-details">
            <div class="head">بيانات الجهاز المسلّم</div>
            <table>
                <tr>
                    <td class="label-cell">اسم الجهاز</td>
                    <td class="value-cell"><strong>{{ $device->name }}</strong></td>
                    <td class="label-cell" style="width:15%;">تاريخ الاستلام</td>
                    <td class="value-cell" style="width:20%;">{{ $assignment->assignment_date ? $assignment->assignment_date->format('Y-m-d') : '--' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">الرقم التسلسلي</td>
                    <td class="value-cell"><span class="serial">{{ $device->serial_number }}</span></td>
                    <td class="label-cell">تاريخ التسليم</td>
                    <td class="value-cell"><strong style="color: #dc3545;">___ / ___ / _____</strong></td>
                </tr>
                <tr>
                    <td class="label-cell">النوع</td>
                    <td class="value-cell">{{ $device->type_name }}</td>
                    <td class="label-cell">الماركة</td>
                    <td class="value-cell">{{ $device->brand }} @if($device->model) - {{ $device->model }} @endif</td>
                </tr>
                
                <!-- ===== ✅ إضافة نوع جهاز المساحة ===== -->
                @if($device->type == 'surveying' && $device->surveying_type)
                <tr>
                    <td class="label-cell">نوع جهاز المساحة</td>
                    <td class="value-cell"><strong>{{ $device->surveying_type }}</strong></td>
                    <td class="label-cell"></td>
                    <td class="value-cell"></td>
                </tr>
                @endif
            </table>
        </div>
        
        <!-- ===== CHECKLIST ===== -->
        <div class="checklist">
            <div class="checklist-title">📋 قائمة فحص حالة الجهاز والملحقات</div>
            <table>
                <thead>
                    <tr>
                        <th style="width:30%;">العنصر</th>
                        <th style="width:20%;">الحالة</th>
                        <th style="width:50%;">ملاحظات (في حالة وجود تلف أو نقص)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="item-label">الجهاز الرئيسي</td>
                        <td class="status-col">
                            <span class="status-ok">☑ سليم</span><br>
                            <span style="font-size: 11px; color: #999;">أو</span><br>
                            <span class="status-not-ok">☐ تالف</span>
                        </td>
                        <td class="notes-col">
                            <div class="notes-input" style="min-height: 35px;">
                                <span class="notes-placeholder">..................................................</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="item-label">أداء الجهاز (Performance)</td>
                        <td class="status-col">
                            <span class="status-ok">☑ يعمل بشكل طبيعي</span><br>
                            <span style="font-size: 11px; color: #999;">أو</span><br>
                            <span class="status-not-ok">☐ به مشاكل</span>
                        </td>
                        <td class="notes-col">
                            <div class="notes-input" style="min-height: 35px;">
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
                            <div class="notes-input" style="min-height: 35px;">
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
            "أقر بأن جميع المعلومات المذكورة أعلاه صحيحة ودقيقة، وأتعهد بأن الجهاز تم تسليمه بالحالة الموثقة أعلاه."
        </div>
        
        <!-- ===== SIGNATURES ===== -->
        <table class="signatures">
            <tr>
                <td>
                    <div class="signature-box">
                        <div class="sig-label">توقيع الموظف</div>
                        <div class="name">{{ $assignment->holder_name }}</div>
                        <div class="job-title">{{ $assignment->holder_title }}</div>
                        <div class="line"></div>
                        <div class="date">التاريخ: ___ / ___ / _____</div>
                    </div>
                </td>
                <td>
                    <div class="signature-box">
                        <!-- ===== ✅ تغيير التوقيع حسب نوع الجهاز ===== -->
                        @if($device->type == 'surveying')
                            <div class="sig-label">توقيع مهندس المساحة</div>
                            <div class="name">مهندس المساحة</div>
                            <div class="job-title">التوقيع والختم</div>
                        @else
                            <div class="sig-label">مدير إدارة تقنية المعلومات</div>
                            <div class="name">مدير إدارة تقنية المعلومات</div>
                            <div class="job-title">التوقيع والختم</div>
                        @endif
                        <div class="line"></div>
                        <div class="date">التاريخ: ___ / ___ / _____</div>
                    </div>
                </td>
                <td>
                    <div class="signature-box">
                        <div class="sig-label">مدير إدارات الشؤون الإدارية</div>
                        <div class="name">مدير إدارات الشؤون الإدارية</div>
                        <div class="job-title">التوقيع والختم</div>
                        <div class="line"></div>
                        <div class="date">التاريخ: ___ / ___ / _____</div>
                    </div>
                </td>
            </tr>
        </table>
        
        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <span>هذا الإقرار يؤكد تسليم الجهاز وإعادته إلى الإدارة</span>
            <span class="dot">•</span>
            <span>نسخة للموظف وأخرى للإدارة</span>
            <span class="dot">•</span>
            <span>تم الإنشاء: {{ now()->format('Y-m-d H:i') }}</span>
        </div>
        
    </div>
    
    <script>
        // عند تحميل الصفحة - طباعة تلقائية
        window.onload = function() {
            // تأخير بسيط لضمان تحميل الصفحة بالكامل
            setTimeout(function() {
                window.print();
            }, 500);
        };
        
        // بعد الطباعة أو الإلغاء - إغلاق النافذة
        window.onafterprint = function() {
            window.close();
        };
        
        // في حالة إغلاق النافذة يدوياً
        window.addEventListener('beforeunload', function() {
            // لا تفعل شيئاً
        });
    </script>
</body>
</html>