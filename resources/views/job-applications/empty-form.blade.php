<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نموذج طلب وظيفة</title>
    <style>
        @page {
            margin: 0.5cm 1cm;
            size: A4;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Traditional Arabic', 'Tahoma', Arial, sans-serif;
            font-size: 13px;
            line-height: 1.6;
            color: #1a1a1a;
            background: #f5f0e8;
            padding: 20px;
        }
        
        .form-container {
            max-width: 780px;
            margin: 0 auto;
            padding: 25px 30px 20px;
            background: #ffffff;
            border: 2px solid #c9a84c;
            border-radius: 10px;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(135deg, #c9a84c 0%, #f4e2a3 40%, #c9a84c 60%, #f4e2a3 100%);
            border-radius: 13px;
            z-index: -1;
        }
        
        /* ===== HEADER ===== */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #c9a84c;
            padding-bottom: 10px;
            margin-bottom: 15px;
            gap: 15px;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        
        .company-logo {
            max-height: 55px;
            max-width: 70px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        
        .company-info {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }
        
        .company-name {
            font-size: 16px;
            font-weight: 700;
            color: #1a2a3a;
        }
        
        .company-name .gold {
            color: #b8942a;
        }
        
        .company-sub {
            font-size: 11px;
            color: #7a6b58;
        }
        
        .header-left {
            text-align: left;
            padding-right: 15px;
            border-right: 2px solid #e8ddd0;
            flex-shrink: 0;
            line-height: 1.4;
        }
        
        .form-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a2a3a;
        }
        
        .form-title .gold-text {
            color: #b8942a;
        }
        
        .form-number {
            font-size: 11px;
            color: #7a6b58;
        }
        
        /* ===== SECTIONS ===== */
        .section {
            margin-bottom: 8px;
        }
        
        .section-title {
            background: linear-gradient(135deg, #1a2a3a, #2a3a4a);
            color: #ffffff;
            padding: 4px 14px;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 4px;
            border-radius: 4px;
            border-right: 4px solid #c9a84c;
        }
        
        .section-title.gold-bg {
            background: linear-gradient(135deg, #c9a84c, #b8942a);
            color: #1a2a3a;
            border-right-color: #1a2a3a;
        }
        
        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table td {
            border: 1px solid #c5bdaa;
            padding: 4px 10px;
        }
        
        .label-cell {
            background: #f5f0e8;
            font-weight: 700;
            width: 30%;
            font-size: 13px;
            color: #1a2a3a;
            white-space: nowrap;
        }
        
        .value-cell {
            width: 72%;
            font-size: 12px;
        }
        
        .input-line {
            display: inline-block;
            min-width: 80px;
            border-bottom: 1px solid #aaa;
            padding: 0 4px;
            min-height: 20px;
        }
        
        .input-line.large {
            min-width: 150px;
        }
        
        .input-line.xlarge {
            min-width: 220px;
        }
        
        .checkbox-group {
            margin: 0 5px;
            font-size: 12px;
        }
        
        .checkbox-group input[type="checkbox"] {
            margin-left: 4px;
            transform: scale(0.9);
            vertical-align: middle;
        }
        
        .required {
            color: #c0392b;
            font-weight: 700;
        }
        
        /* ===== التوقيعات ===== */
        .signatures-area {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 2px solid #c9a84c;
        }
        
        .signatures-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 10px;
        }
        
        .signature-box {
            text-align: center;
        }
        
        .signature-box .sig-title {
            font-weight: 700;
            font-size: 11px;
            color: #1a2a3a;
            margin-bottom: 2px;
        }
        
        .signature-box .sig-title .gold {
            color: #b8942a;
        }
        
        .signature-box .sig-title .required {
            font-size: 10px;
        }
        
        .signature-box .sig-line {
            border-bottom: 1.5px solid #1a1a1a;
            width: 85%;
            margin: 3px auto 2px;
            height: 18px;
        }
        
        .signature-box .sig-label {
            font-size: 9px;
            color: #888;
        }
        
        .signature-box .sig-date {
            font-size: 10px;
            margin-top: 2px;
            color: #555;
        }
        
        .stamp-box {
            border: 2px dashed #c9a84c;
            width: 80px;
            height: 42px;
            margin: 3px auto;
            border-radius: 4px;
            background: #fdfaf5;
        }
        
        .warning-note {
            font-size: 10px;
            color: #c0392b;
            text-align: center;
            margin-top: 6px;
            font-weight: 700;
            border-top: 1px dashed #c0392b;
            padding-top: 4px;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid #e8ddd0;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
        
        .footer .gold-text {
            color: #b8942a;
        }
        
        /* ===== PRINT ===== */
        @media print {
            @page {
                margin: 0.4cm 0.8cm;
                size: A4;
            }
            
            body {
                background: #fff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .form-container {
                border: 2px solid #c9a84c !important;
                border-radius: 0 !important;
                padding: 10px 14px 8px !important;
                max-width: 100% !important;
                width: 100% !important;
                box-shadow: none !important;
                margin: 0 !important;
                background: #fff !important;
                page-break-after: avoid !important;
                page-break-inside: avoid !important;
            }
            
            .form-container::before {
                display: none !important;
            }
            
            .print-btn, .no-print {
                display: none !important;
            }
            
            .header {
                padding-bottom: 6px !important;
                margin-bottom: 8px !important;
            }
            
            .company-logo {
                max-height: 40px !important;
                max-width: 50px !important;
            }
            
            .company-name {
                font-size: 16px !important;
            }
            
            .company-sub {
                font-size: 11px !important;
            }
            
            .form-title {
                font-size: 18px !important;
            }
            
            .form-number {
                font-size: 11px !important;
            }
            
            .section {
                margin-bottom: 4px !important;
            }
            
            .section-title {
                padding: 2px 12px !important;
                font-size: 13px !important;
                margin-bottom: 2px !important;
            }
            
            table td {
                padding: 2px 6px !important;
            }
            
            .label-cell {
                font-size: 13px !important;
                padding: 2px 5px !important;
            }
            
            .value-cell {
                font-size: 12px !important;
                padding: 2px 5px !important;
            }
            
            .input-line {
                min-width: 50px !important;
                min-height: 15px !important;
            }
            
            .input-line.large {
                min-width: 100px !important;
            }
            
            .input-line.xlarge {
                min-width: 150px !important;
            }
            
            .checkbox-group {
                font-size: 12px !important;
            }
            
            .signatures-area {
                margin-top: 6px !important;
                padding-top: 5px !important;
            }
            
            .signatures-row {
                grid-template-columns: 1fr 1fr 1fr 1fr !important;
                gap: 8px !important;
            }
            
            .signature-box .sig-title {
                font-size: 11px !important;
            }
            
            .signature-box .sig-line {
                height: 14px !important;
            }
            
            .stamp-box {
                width: 65px !important;
                height: 35px !important;
            }
            
            .footer {
                margin-top: 5px !important;
                padding-top: 3px !important;
                font-size: 10px !important;
            }
            
            .section, .signatures-area, .header, .footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
        
        @media (max-width: 600px) {
            .form-container {
                padding: 15px;
            }
            .header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }
            .header-right {
                justify-content: center;
            }
            .header-left {
                border-right: none;
                border-top: 2px solid #e8ddd0;
                padding-right: 0;
                padding-top: 6px;
                text-align: center;
            }
            .signatures-row {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<div class="form-container">
    
    <!-- ===== زر الطباعة ===== -->
    <div class="no-print" style="text-align:center; margin-bottom:10px;">
        <button onclick="window.print()" style="padding:8px 30px; background:linear-gradient(135deg, #c9a84c, #b8942a); color:#1a2a3a; border:none; border-radius:6px; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 2px 8px rgba(201,168,76,0.4);">
            🖨️ طباعة النموذج
        </button>
        <button onclick="window.close()" style="padding:8px 20px; background:#6c7a89; color:#fff; border:none; border-radius:6px; font-size:14px; cursor:pointer; margin-right:10px;">
            ✕ إغلاق
        </button>
    </div>

    <!-- ===== HEADER ===== -->
    <div class="header">
        <div class="header-right">
            <img src="{{ asset('img/color_full_logo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
            <div class="company-info">
                <div class="company-name">شركة القمم العالية القابضة <span class="gold">✦</span></div>
                <div class="company-sub">للمقاولات و الاستثمارات العقارية</div>
            </div>
        </div>
        <div class="header-left">
            <div class="form-title"><span class="gold-text">✦</span> طلب توظيف</div>
            <div class="form-number">التاريخ: <span style="font-weight:600;">/ /</span> &nbsp;|&nbsp; الرقم: <span style="font-weight:600;">..........</span></div>
        </div>
    </div>

    <!-- ===== القسم الأول: البيانات الشخصية ===== -->
    <div class="section">
        <div class="section-title">البيانات الشخصية</div>
        <table>
            <tr>
                <td class="label-cell">الاسم رباعي <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">تاريخ الميلاد <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line" style="min-width:60px;">&nbsp;</span> / <span class="input-line" style="min-width:35px;">&nbsp;</span> / <span class="input-line" style="min-width:45px;">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">مكان الميلاد</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">الحالة الاجتماعية</td>
                <td class="value-cell">
                    <span class="checkbox-group"><input type="checkbox"> أعزب</span>
                    <span class="checkbox-group"><input type="checkbox"> متزوج</span>
                    <span class="checkbox-group"><input type="checkbox"> أرمل</span>
                    <span class="checkbox-group"><input type="checkbox"> مطلق</span>
                </td>
            </tr>
            <tr>
                <td class="label-cell">فصيلة الدم</td>
                <td class="value-cell"><span class="input-line" style="min-width:50px;">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">الجنسية <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">إعاشة <span class="required">*</span></td>
                <td class="value-cell">
                    <span class="checkbox-group"><input type="checkbox"> له إعاشة</span>
                    <span class="checkbox-group"><input type="checkbox"> ليس له إعاشة</span>
                </td>
            </tr>
            <tr>
                <td class="label-cell">العنوان بالتفصيل</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
        </table>
    </div>

    <!-- ===== القسم الثاني: بيانات التواصل ===== -->
    <div class="section">
        <div class="section-title">بيانات التواصل</div>
        <table>
            <tr>
                <td class="label-cell">رقم البطاقة الشخصية <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line" style="min-width:120px;">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">رقم الهاتف <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line" style="min-width:120px;">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">البريد الإلكتروني</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">رقم جواز السفر</td>
                <td class="value-cell"><span class="input-line" style="min-width:100px;">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">رقم كتيب العائلة</td>
                <td class="value-cell"><span class="input-line" style="min-width:100px;">&nbsp;</span></td>
            </tr>
        </table>
    </div>

    <!-- ===== القسم الثالث: المؤهلات العلمية ===== -->
    <div class="section">
        <div class="section-title">المؤهلات العلمية</div>
        <table>
            <tr>
                <td class="label-cell">المؤهل العلمي <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">التخصص</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">جهة الحصول</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">تاريخ الحصول</td>
                <td class="value-cell"><span class="input-line" style="min-width:60px;">&nbsp;</span> / <span class="input-line" style="min-width:35px;">&nbsp;</span> / <span class="input-line" style="min-width:45px;">&nbsp;</span></td>
            </tr>
        </table>
    </div>

    <!-- ===== القسم الرابع: الخبرات ===== -->
    <div class="section">
        <div class="section-title">الخبرات</div>
        <table>
            <tr>
                <td class="label-cell">سنوات الخبرة</td>
                <td class="value-cell"><span class="input-line" style="min-width:40px;">&nbsp;</span> سنة</td>
            </tr>
            <tr>
                <td class="label-cell">مجال الخبرة</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">جهة العمل السابقة</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">سبب ترك العمل</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">الخبرات السابقة (تفاصيل)</td>
                <td class="value-cell" style="height:32px;">&nbsp;</td>
            </tr>
        </table>
    </div>

    <!-- ===== القسم الخامس: بيانات التوظيف (للاستخدام الداخلي) ===== -->
    <div class="section">
        <div class="section-title gold-bg">بيانات التوظيف (للاستخدام الداخلي)</div>
        <table>
            <tr>
                <td class="label-cell">القسم <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">المشروع <span class="required">*</span></td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">الوظيفة</td>
                <td class="value-cell"><span class="input-line xlarge">&nbsp;</span></td>
            </tr>
            <tr>
                <td class="label-cell">الراتب</td>
                
            </tr>
            <tr>
                <td class="label-cell">تاريخ التعيين</td>
                <td class="value-cell"><span class="input-line" style="min-width:60px;">&nbsp;</span> / <span class="input-line" style="min-width:35px;">&nbsp;</span> / <span class="input-line" style="min-width:45px;">&nbsp;</span></td>
            </tr>
        </table>
    </div>

    <!-- ===== التوقيعات ===== -->
    <div class="signatures-area">
        <div class="signatures-row">
            <div class="signature-box">
                <div class="sig-title"><span class="gold">◆</span> توقيع الموظف <span class="required">*</span></div>
                <div class="sig-line"></div>
                <div class="sig-label">الاسم: ................................</div>
                <div class="sig-date">التاريخ: / / </div>
            </div>
            <div class="signature-box">
                <div class="sig-title"><span class="gold">◆</span> مدير المشروع <span class="required">*</span></div>
                <div class="sig-line"></div>
                <div class="sig-label">الاسم: ................................</div>
                <div class="sig-date">التاريخ: / / </div>
            </div>
            <div class="signature-box">
                <div class="sig-title"><span class="gold">◆</span> رئيس شؤون العاملين</div>
                <div class="sig-line"></div>
                <div class="sig-label">الاسم: ................................</div>
                <div class="sig-date">التاريخ: / / </div>
            </div>
            <div class="signature-box">
                <div class="sig-title"><span class="gold">◆</span> ختم الشركة</div>
                <div class="stamp-box"></div>
                <div class="sig-label">................................</div>
            </div>
        </div>
        
        <!-- ===== تنبيه ===== -->
        <div class="warning-note">
            ⚠️ لا يعتد بهذا الطلب إلا بتوقيع مدير المشروع
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <div class="footer">
        <span class="gold-text">✦</span> هذا النموذج معتمد من شركة القمم العالية القابضة <span class="gold-text">✦</span>
    </div>

</div>

<script>
    window.onbeforeprint = function() {
        document.querySelector('.no-print').style.display = 'none';
    };
    window.onafterprint = function() {
        document.querySelector('.no-print').style.display = 'block';
    };
</script>

</body>
</html>