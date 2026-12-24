<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إجراءات وصول - {{ $candidate->name ?? 'موظف' }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        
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

        /* ===== التوجيه مع البيانات المدمجة ===== */
        .directive-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-right: 5px solid #1a3a5c;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        
        .directive-box .directive-title {
            font-size: 14px;
            font-weight: 700;
            color: #0d2840;
            margin-bottom: 6px;
        }
        
        .directive-box .directive-title i {
            color: #1a5276;
        }
        
        .directive-box .directive-text {
            font-size: 13px;
            line-height: 1.7;
            color: #1a1a1a;
        }
        
        .directive-box .directive-text .employee-name {
            color: #c9a84c;
            font-weight: 900;
            font-size: 15px;
        }

        /* ===== بيانات الموظف مدمجة في التوجيه ===== */
        .employee-data {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 6px 15px;
            background: white;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 8px;
            border: 1px solid #e2e5ea;
            font-size: 12px;
        }
        
        .employee-data .data-item {
            display: flex;
            align-items: baseline;
            gap: 4px;
        }
        
        .employee-data .data-item .label {
            color: #6c7a8a;
            font-weight: 600;
            font-size: 11px;
        }
        
        .employee-data .data-item .value {
            font-weight: 700;
            color: #0d2840;
            font-size: 12px;
        }
        
        .employee-data .data-item .value .phone-value {
            direction: ltr;
        }

        /* ===== صورة الجواز (تكبير) ===== */
        .passport-section {
            margin-top: 10px;
        }
        
        .passport-image-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fa;
            border: 2px dashed #c9a84c;
            border-radius: 10px;
            padding: 10px;
            min-height: 350px;
            height: 55vh;
            position: relative;
        }
        
        .passport-image-wrapper img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 6px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            object-fit: contain;
        }
        
        .passport-image-wrapper .no-image {
            color: #b0b8c5;
            font-size: 15px;
            text-align: center;
        }
        
        .passport-image-wrapper .no-image i {
            font-size: 40px;
            display: block;
            margin-bottom: 8px;
        }

        /* ===== ملاحظة ===== */
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: #6c7a8a;
            padding-top: 8px;
            margin-top: 10px;
            border-top: 1px dashed #ddd;
        }

        /* ===== زر الطباعة ===== */
        .no-print {
            display: block;
        }
        
        .no-print .print-btn {
            background: #1a3a5c;
            color: white;
            border: none;
            padding: 8px 25px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .no-print .print-btn:hover {
            background: #0d2840;
            transform: scale(1.02);
        }
        
        .no-print .back-btn {
            background: #6c7a8a;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .no-print .back-btn:hover {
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
            
            .directive-box {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .employee-data {
                background: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-date-area {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .passport-image-wrapper {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                height: 54vh !important;
                min-height: 420px !important;
            }
        }
        
        @page {
            margin: 0.6cm;
            size: A4 portrait;
        }
    </style>
</head>
<body>
    <div class="print-container" id="printArea">
        <!-- ===== زر الطباعة ===== -->
        <div class="no-print" style="text-align: center; margin-bottom: 15px;">
            <button onclick="printDocument()" class="print-btn">
                🖨️ طباعة إجراءات الوصول
            </button>
            <a href="{{ route('candidates.index') }}" class="back-btn">
                ↩️ رجوع
            </a>
        </div>

        <!-- ===== HEADER ===== -->
        <div class="print-header">
            <div class="print-logo">
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
                <div class="print-logo-text">
                    <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }}</div>
                    <div class="company-sub">للمقاولات والاستثمار العقاري</div>
                </div>
            </div>
            <div class="print-date-area">
                <div><strong>التاريخ:</strong> {{ date('Y/m/d') }}</div>
                <div><strong>الرقم:</strong> ARR-{{ date('Y') }}-{{ str_pad($candidate->id ?? 0, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- ===== التوجيه مع البيانات المدمجة ===== -->
        <div class="directive-box">
            <div class="directive-title">
                <i class="fas fa-hand-point-left"></i> توجيه إداري
            </div>
           <div class="directive-text">
    <strong>السيد / منعم البرغثي</strong> -تحية طيبة و بعد
    <br><br>
    يرجى التكرم باتخاذ اللازم لإنهاء إجراءات وصول الموظف:
    <br><br>
    <span class="employee-name">{{ $candidate->name ?? 'غير معروف' }}</span>
    
    <!-- البيانات مدمجة -->
    <div class="employee-data">
        <div class="data-item">
            <span class="label">📱 التليفون:</span>
            <span class="value"><span class="phone-value" dir="ltr">{{ $candidate->phone ?? '-' }}</span></span>
        </div>
        <div class="data-item">
            <span class="label">🪪 الجواز:</span>
            <span class="value">{{ $candidate->passport_number ?? '-' }}</span>
        </div>
        <div class="data-item">
            <span class="label">📍 جهة القدوم:</span>
            <span class="value">{{ $candidate->source ?? '-' }}</span>
        </div>
        <div class="data-item">
            <span class="label">🏢 القسم:</span>
            <span class="value">{{ $candidate->department->name ?? '-' }}</span>
        </div>
        <div class="data-item">
            <span class="label">📅 تاريخ الوصول المتوقع:</span>
            <span class="value">
                @if($candidate->expected_arrival_date)
                    {{ \Carbon\Carbon::parse($candidate->expected_arrival_date)->format('d/m/Y') }}
                @else
                    -
                @endif
            </span>
        </div>
        <div class="data-item">
            <span class="label">💼 المسمى:</span>
            <span class="value">{{ $candidate->job_title ?? '-' }}</span>
        </div>
    </div>
    <br>
    وذلك مع ضرورة التأكد من استكمال جميع المستندات المطلوبة.
</div>
        </div>

        <!-- ===== صورة الجواز (مكبرة) ===== -->
        <div class="passport-section">
            <div class="passport-image-wrapper">
                @if($candidate->photo)
                    <img src="{{ asset('public/storage/' . $candidate->photo) }}" alt="صورة جواز السفر - {{ $candidate->name }}">
                @else
                    <div class="no-image">
                        <i class="fas fa-image"></i>
                        لا توجد صورة لجواز السفر
                        <br>
                        <small style="font-size: 12px; color: #b0b8c5;">يرجى رفع صورة الجواز</small>
                    </div>
                @endif
            </div>
        </div>

        <!-- ===== ملاحظة ===== -->
        <div class="footer-note">
            هذا التوجيه معتمد ويعتبر سنداً رسمياً لبدء إجراءات وصول الموظف
            <br>
            <small style="color: #999; font-size: 9px;">
                تم الإنشاء بتاريخ: {{ date('Y/m/d h:i A') }}
            </small>
        </div>
    </div>

    <!-- Font Awesome (للأيقونات) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        function printDocument() {
            // تعيين اسم الملف عند الطباعة/الحفظ
            const employeeName = '{{ $candidate->name ?? 'موظف' }}';
            const fileName = `إجراءات_وصول_${employeeName}.pdf`;
            
            // طباعة الصفحة
            window.print();
            
            // ملاحظة: لا يمكن تغيير اسم ملف الطباعة مباشرة من JavaScript
            // ولكن يمكن للمستخدم حفظ الملف باسم الموظف عند اختيار "حفظ كـ PDF"
        }
    </script>
</body>
</html>