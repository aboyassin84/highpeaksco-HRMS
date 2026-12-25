<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إقرار استلام جهاز</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ===== إعدادات الصفحة ===== */
        @page {
            size: A4;
            margin: 12mm 18mm 12mm 18mm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* ===== تنسيق الجسم ===== */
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
            padding-bottom: 12px;
            margin-bottom: 15px;
            width: 100% !important;
        }
        
        .header-logo {
            flex: 0 0 75px !important;
            text-align: center;
        }
        
        .logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            border: 2px solid #1a3c6e;
            border-radius: 8px;
            padding: 5px;
            background: white;
            display: inline-block;
        }
        
        .logo-placeholder {
            width: 75px;
            height: 75px;
            background: #1a3c6e;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;
            font-weight: bold;
        }
        
        .header-center {
            flex: 1 !important;
            text-align: center !important;
            padding: 0 15px;
        }
        
        .header-center .company-name {
            font-size: 22px;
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
            min-width: 160px;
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
        
        /* ===== INFO BAR ===== */
        .info-bar {
            display: flex !important;
            justify-content: space-between !important;
            background: #f8f9fa;
            padding: 6px 15px;
            border-radius: 6px;
            margin-bottom: 12px;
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
            font-size: 11px;
            font-weight: bold;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-returned {
            background: #e2e3e5;
            color: #383d41;
        }
        
        /* ===== BODY ===== */
        .body-text {
            font-size: 13px;
            line-height: 2;
            text-align: justify;
            margin-bottom: 10px;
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
            font-size: 13px;
        }
        
        .device-details table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .device-details td {
            padding: 5px 12px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }
        
        .device-details tr:last-child td {
            border-bottom: none;
        }
        
        .device-details .label-cell {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
            width: 22%;
            font-size: 12px;
        }
        
        .device-details .value-cell {
            color: #1a1a1a;
            font-size: 12px;
        }
        
        .device-details .serial {
            color: #1a3c6e;
            font-weight: bold;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        
        /* ===== تنسيق المواصفات الإضافية (JSON) ===== */
        .specs-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .specs-list li {
            padding: 3px 20px 3px 0;
            position: relative;
            font-size: 12px;
            border-bottom: 1px dashed #f0f0f0;
        }
        
        .specs-list li:last-child {
            border-bottom: none;
        }
        
        .specs-list li::before {
            content: "•";
            position: absolute;
            right: 0;
            color: #1a3c6e;
            font-weight: bold;
            font-size: 14px;
        }
        
        .specs-list .spec-label {
            font-weight: bold;
            color: #1a3c6e;
        }
        
        .specs-list .spec-value {
            color: #1a1a1a;
        }
        
        /* ===== تنسيق تفاصيل جهاز المساحة ===== */
        .surveying-details {
            background: #f0f7ff;
            border: 1px solid #b8d4f0;
            border-radius: 4px;
            padding: 8px 12px;
            margin-top: 4px;
        }
        
        .surveying-details .survey-label {
            font-weight: bold;
            color: #1a3c6e;
            display: inline-block;
            min-width: 100px;
        }
        
        .surveying-details .survey-value {
            color: #1a1a1a;
        }
        
        .surveying-details .survey-row {
            padding: 3px 0;
            border-bottom: 1px dashed #dce8f5;
        }
        
        .surveying-details .survey-row:last-child {
            border-bottom: none;
        }
        
        /* ===== CLAUSES ===== */
        .clauses {
            margin: 10px 0 12px 0;
        }
        
        .clauses .clause-title {
            font-weight: bold;
            color: #1a3c6e;
            font-size: 13px;
            margin-bottom: 5px;
        }
        
        .clauses ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .clauses ul li {
            padding: 4px 22px 4px 0;
            position: relative;
            font-size: 12px;
            line-height: 1.8;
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
            font-size: 11px;
            color: #888;
            font-weight: bold;
            margin-bottom: 4px;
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
            margin-bottom: 6px;
        }
        
        .signature-box .line {
            height: 35px;
            border-bottom: 1.5px solid #1a3c6e;
            margin: 4px 0 3px 0;
        }
        
        .signature-box .date {
            font-size: 10px;
            color: #999;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            margin-top: 12px;
            padding-top: 10px;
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
                flex: 0 0 75px !important;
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
            
            .clauses ul li {
                page-break-inside: avoid !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        
        <!-- ===== HEADER ===== -->
        <div class="header">
            <!-- اللوجو في الجهة اليمنى -->
            <div class="header-logo">
                <img src="{{ asset('img/color_full_logo.jpg') }}" class="logo" alt="شعار الشركة">
            </div>
            
            <!-- اسم الشركة في المنتصف -->
            <div class="header-center">
                <div class="company-name">شركة القمم العالية القابضة</div>
                <div class="company-sub">
                    @if($device->project->address) {{ $device->project->address }} @endif
                    @if($device->project->phone) | هاتف: {{ $device->project->phone }} @endif
                </div>
            </div>
            
            <!-- رقم الإقرار في الجهة اليسرى -->
            <div class="header-left">
                <div class="ref">رقم الإقرار: <strong>RCP-{{ $device->id }}-{{ $assignment->id }}</strong></div>
                <div>التاريخ: <strong>{{ $assignment->assignment_date ? $assignment->assignment_date->format('Y-m-d') : now()->format('Y-m-d') }}</strong></div>
            </div>
        </div>
        
        <!-- ===== TITLE ===== -->
        <div class="title">إقرار استلام وتعهد</div>
        
        <!-- ===== INFO BAR ===== -->
        <div class="info-bar">
            <span><span class="label">الجهاز:</span> <span class="value">{{ $device->name }}</span></span>
            <span><span class="label">الرقم التسلسلي:</span> <span class="value">{{ $device->serial_number }}</span></span>
            <span><span class="label">الحالة:</span> 
                <span class="status-badge {{ $assignment->return_date ? 'status-returned' : 'status-active' }}">
                    {{ $assignment->return_date ? '✓ تم التسليم' : '● قيد الاستخدام' }}
                </span>
            </span>
        </div>
        
        <!-- ===== BODY ===== -->
        <p class="body-text">
            أنا الموقع أدناه <span class="highlight">{{ $assignment->holder_name }}</span>
            ({{ $assignment->holder_title }})
            بموجب هذا أقر بأنني قد استلمت من إدارة شركة <span class="highlight">القمم العالية القابضة</span> 
            الجهاز التالي:
        </p>
        @if($assignment->is_external && $assignment->assignment_reason)
        <p class="body-text">سبب التسليم: <span class="highlight">{{ $assignment->assignment_reason }}</span></p>
        @endif
        
        <!-- ===== DEVICE DETAILS ===== -->
        <div class="device-details">
            <div class="head">بيانات الجهاز</div>
            <table>
                <tr>
                    <td class="label-cell">اسم الجهاز</td>
                    <td class="value-cell"><strong>{{ $device->name }}</strong></td>
                </tr>
                <tr>
                    <td class="label-cell">الرقم التسلسلي</td>
                    <td class="value-cell"><span class="serial">{{ $device->serial_number }}</span></td>
                </tr>
                <tr>
                    <td class="label-cell">النوع</td>
                    <td class="value-cell">{{ $device->type_name }}</td>
                </tr>
                
                <!-- ===== عرض نوع جهاز المساحة إذا كان الجهاز من نوع surveying ===== -->
                <!-- ===== عرض نوع جهاز المساحة إذا كان الجهاز من نوع surveying ===== -->
@if($device->type == 'surveying' && $device->surveying_type)
<tr>
    <td class="label-cell">نوع جهاز المساحة</td>
    <td class="value-cell">
        <strong>{{ $device->surveying_type }}</strong>
    </td>
</tr>
@endif
                
                <tr>
                    <td class="label-cell">الماركة / الموديل</td>
                    <td class="value-cell">{{ $device->brand }} @if($device->model) - {{ $device->model }} @endif</td>
                </tr>
                
                <!-- ===== تفاصيل عامة للجميع ===== -->
                @if($device->processor)
                <tr>
                    <td class="label-cell">المعالج</td>
                    <td class="value-cell">{{ $device->processor }}</td>
                </tr>
                @endif
                @if($device->ram)
                <tr>
                    <td class="label-cell">الذاكرة (RAM)</td>
                    <td class="value-cell">{{ $device->ram }}</td>
                </tr>
                @endif
                @if($device->storage)
                <tr>
                    <td class="label-cell">التخزين</td>
                    <td class="value-cell">{{ $device->storage }}</td>
                </tr>
                @endif
                @if($device->graphics)
                <tr>
                    <td class="label-cell">كارت الشاشة</td>
                    <td class="value-cell">{{ $device->graphics }}</td>
                </tr>
                @endif
                @if($device->screen)
                <tr>
                    <td class="label-cell">الشاشة</td>
                    <td class="value-cell">{{ $device->screen }}</td>
                </tr>
                @endif
                
                <!-- ===== تفاصيل خاصة بالطابعة ===== -->
                @if($device->type == 'printer')
                    @if($device->printer_type)
                    <tr>
                        <td class="label-cell">نوع الطابعة</td>
                        <td class="value-cell">{{ $device->printer_type == 'laser' ? 'ليزر' : 'حبرية' }}</td>
                    </tr>
                    @endif
                    @if($device->printer_color)
                    <tr>
                        <td class="label-cell">الألوان</td>
                        <td class="value-cell">{{ $device->printer_color == 'color' ? 'ملونة' : 'أبيض وأسود' }}</td>
                    </tr>
                    @endif
                @endif
                
                <!-- ===== تفاصيل خاصة بجهاز المساحة ===== -->
                @if($device->type == 'surveying')
                    @if($device->accuracy)
                    <tr>
                        <td class="label-cell">الدقة</td>
                        <td class="value-cell">{{ $device->accuracy }}</td>
                    </tr>
                    @endif
                    
                    @if($device->range)
                    <tr>
                        <td class="label-cell">المدى</td>
                        <td class="value-cell">{{ $device->range }}</td>
                    </tr>
                    @endif
                    
                    @if($device->battery_life)
                    <tr>
                        <td class="label-cell">عمر البطارية</td>
                        <td class="value-cell">{{ $device->battery_life }}</td>
                    </tr>
                    @endif
                    
                    @if(isset($device->has_tripod))
                    <tr>
                        <td class="label-cell">حامل ثلاثي (Tripod)</td>
                        <td class="value-cell">{{ $device->has_tripod ? '✓ يوجد' : '✗ لا يوجد' }}</td>
                    </tr>
                    @endif
                    
                    @if(isset($device->has_prism))
                    <tr>
                        <td class="label-cell">منشور (Prism)</td>
                        <td class="value-cell">{{ $device->has_prism ? '✓ يوجد' : '✗ لا يوجد' }}</td>
                    </tr>
                    @endif
                    
                    @if($device->accessories)
                    <tr>
                        <td class="label-cell">الملحقات</td>
                        <td class="value-cell">{{ $device->accessories }}</td>
                    </tr>
                    @endif
                @endif
                
                <!-- ===== عرض المواصفات الإضافية (مع معالجة JSON) ===== -->
                @if($device->specifications)
                    @php
                        $isJson = false;
                        $specsArray = null;
                        
                        if (is_string($device->specifications) && !empty($device->specifications)) {
                            $decoded = json_decode($device->specifications, true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                $isJson = true;
                                $specsArray = $decoded;
                            }
                        }
                    @endphp
                    
                    <tr>
                        <td class="label-cell">مواصفات إضافية</td>
                        <td class="value-cell">
                            @if($isJson && is_array($specsArray) && count($specsArray) > 0)
                                <ul class="specs-list">
                                    @foreach($specsArray as $spec)
                                        @if(is_array($spec) && isset($spec['label']) && isset($spec['value']))
                                            <li>
                                                <span class="spec-label">{{ $spec['label'] }}:</span>
                                                <span class="spec-value">{{ $spec['value'] }}</span>
                                            </li>
                                        @elseif(is_array($spec))
                                            @foreach($spec as $key => $value)
                                                @if(!is_array($value) && !is_object($value))
                                                    <li>
                                                        <span class="spec-label">{{ $key }}:</span>
                                                        <span class="spec-value">{{ $value }}</span>
                                                    </li>
                                                @endif
                                            @endforeach
                                        @else
                                            <li>{{ $spec }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                {{ $device->specifications }}
                            @endif
                        </td>
                    </tr>
                @endif
                
                <!-- ===== تاريخ الاستلام والتسليم ===== -->
                <tr>
                    <td class="label-cell">تاريخ الاستلام</td>
                    <td class="value-cell">
                        {{ $assignment->assignment_date ? $assignment->assignment_date->format('Y-m-d') : now()->format('Y-m-d') }}
                    </td>
                </tr>
                @if($assignment->return_date)
                <tr>
                    <td class="label-cell">تاريخ التسليم</td>
                    <td class="value-cell">{{ $assignment->return_date->format('Y-m-d') }}</td>
                </tr>
                <tr>
                    <td class="label-cell">مدة الاستخدام</td>
                    <td class="value-cell">{{ $assignment->duration }} يوم</td>
                </tr>
                @endif
                @if($assignment->notes)
                <tr>
                    <td class="label-cell">ملاحظات</td>
                    <td class="value-cell">{{ $assignment->notes }}</td>
                </tr>
                @endif
            </table>
        </div>
        
        <!-- ===== CLAUSES ===== -->
        <div class="clauses">
            <div class="clause-title">التعهدات والالتزامات</div>
            <ul>
                <li><strong>استخدام الجهاز</strong> حصرياً لأغراض العمل الرسمية، وعدم استخدامه في أي أغراض شخصية.</li>
                <li><strong>المحافظة على الجهاز</strong> ومراعاة الدقة في التعامل معه، وإبلاغ الإدارة فوراً عن أي عطل.</li>
                <li><strong>عدم التنازل</strong> عن الجهاز أو إعارته لأي شخص آخر دون موافقة خطية من الإدارة.</li>
                <li><strong>تسليم الجهاز</strong> بحالة جيدة عند طلب الإدارة، أو عند ترك العمل، أو عند الذهاب في إجازة سنوية (ما لم تستدعي حالة العمل استثناءً بموافقة مسبقة).</li>
                <li><strong>تحمل المسؤولية</strong> عن أي خسائر أو أضرار تلحق بالجهاز نتيجة الإهمال أو سوء الاستخدام.</li>
                <li><strong>إعادة الجهاز</strong> مع جميع ملحقاته عند انتهاء مدة الاستخدام أو عند الطلب.</li>
            </ul>
        </div>
        
        <!-- ===== CONFIRMATION ===== -->
        <div class="confirmation">
            "أقر بأن جميع المعلومات صحيحة، وأنني اطلعت على البنود وأتعهد بالالتزام بها."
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
                        <!-- ===== تغيير التوقيع حسب نوع الجهاز ===== -->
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
            <span>هذا الإقرار مستند رسمي يحفظ في ملف الموظف</span>
            <span class="dot">•</span>
            <span>نسخة للموظف وأخرى للإدارة</span>
            <span class="dot">•</span>
            <span>تم الإنشاء: {{ now()->format('Y-m-d H:i') }}</span>
        </div>
        
    </div>
    
    <script>
        window.onload = function() {
            // طباعة تلقائية
            window.print();
        };
        
        // إغلاق الصفحة بعد الطباعة أو الإلغاء
        window.onafterprint = function() {
            // إغلاق النافذة بعد الطباعة
            window.close();
        };
    </script>
</body>
</html>