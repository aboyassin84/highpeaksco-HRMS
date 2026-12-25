{{-- resources/views/job-applications/print.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب توظيف - {{ $jobApplication->full_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        @page {
            margin: 0.8cm 1.2cm;
            size: A4;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        body {
            font-family: Cairo, Tahoma, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.8;
            color: #1a1a1a;
            background: #f5f0e8;
        }
        
        .print-container {
            max-width: 780px;
            margin: 15px auto;
            padding: 20px 25px 16px;
            background: #ffffff;
            border: 2px solid #c9a84c;
            border-radius: 10px;
            position: relative;
            box-shadow: 0 6px 25px rgba(0,0,0,0.08);
        }
        
        .print-container::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(135deg, #c9a84c 0%, #f4e2a3 30%, #c9a84c 60%, #f4e2a3 100%);
            border-radius: 13px;
            z-index: -1;
        }
        
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #c9a84c;
            padding-bottom: 12px;
            margin-bottom: 14px;
            gap: 12px;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }
        
        .company-logo {
            max-height: 60px;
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
            font-size: 20px;
            font-weight: 700;
            color: #1a2a3a;
        }
        
        .company-name .gold {
            color: #b8942a;
        }
        
        .company-sub {
            font-size: 13px;
            color: #7a6b58;
        }
        
        .header-left {
            text-align: left;
            padding-right: 18px;
            border-right: 2px solid #e8ddd0;
            flex-shrink: 0;
            line-height: 1.4;
        }
        
        .form-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a2a3a;
        }
        
        .form-title .gold-text {
            color: #b8942a;
        }
        
        .form-number {
            font-size: 13px;
            color: #7a6b58;
        }
        
        .status-row {
            text-align: center;
            margin-bottom: 12px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 28px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 16px;
            border: 2px solid #c9a84c;
            letter-spacing: 0.5px;
        }
        
        .status-new { background: #e2e8f0; color: #2d3748; }
        .status-waiting { background: #fef3c7; color: #92400e; }
        .status-received { background: #dbeafe; color: #1e40af; }
        .status-hired { background: #d1fae5; color: #065f46; }
        
        .section {
            margin-bottom: 10px;
        }
        
        .section-title {
            background: linear-gradient(135deg, #1a3c6e, #2a5a8a);
            color: #ffffff;
            padding: 6px 18px;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 5px;
            border-radius: 5px;
            border-right: 4px solid #c9a84c;
            letter-spacing: 0.3px;
        }
        
        .section-title.gold-bg {
            background: linear-gradient(135deg, #c9a84c, #b8942a);
            color: #1a2a3a;
            border-right-color: #1a2a3a;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 25px;
            border: 1.5px solid #c5bdaa;
            padding: 8px 16px;
            background: #faf8f5;
            border-radius: 5px;
        }
        
        .info-grid .grid-item {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dashed #e8ddd0;
            font-size: 15px;
        }
        
        .info-grid .grid-item:last-child {
            border-bottom: none;
        }
        
        .info-grid .grid-label {
            font-weight: 700;
            color: #1a3c6e;
            font-size: 15px;
        }
        
        .info-grid .grid-value {
            color: #1a1a1a;
            font-weight: 500;
            font-size: 15px;
        }
        
        .info-grid .grid-value strong {
            color: #1a3c6e;
        }
        
        .documents-section {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 2px solid #c9a84c;
        }
        
        .documents-section .doc-title {
            font-weight: 700;
            font-size: 16px;
            color: #1a2a3a;
            margin-bottom: 6px;
        }
        
        .documents-section .doc-title .gold {
            color: #b8942a;
        }
        
        .documents-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 3px 18px;
            padding: 8px 14px;
            background: linear-gradient(135deg, #faf6ed, #f5efe3);
            border-radius: 5px;
            border-right: 3px solid #c9a84c;
        }
        
        .documents-grid .doc-item {
            font-size: 14px;
            padding: 3px 0;
            border-bottom: 1px dashed #e8ddd0;
        }
        
        .documents-grid .doc-item:last-child {
            border-bottom: none;
        }
        
        .documents-grid .doc-item .check {
            color: #c9a84c;
            margin-left: 6px;
            font-weight: 700;
        }
        
        .signatures-area {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 2px solid #c9a84c;
        }
        
        .signatures-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 15px;
        }
        
        .signature-box {
            text-align: center;
        }
        
        .signature-box .sig-title {
            font-weight: 700;
            font-size: 13px;
            color: #1a3c6e;
            margin-bottom: 3px;
        }
        
        .signature-box .sig-title .gold {
            color: #b8942a;
        }
        
        .signature-box .sig-title .required {
            color: #dc2626;
        }
        
        .signature-box .sig-line {
            border-bottom: 2px solid #1a3c6e;
            width: 80%;
            margin: 4px auto 2px;
            height: 24px;
        }
        
        .signature-box .sig-label {
            font-size: 12px;
            color: #777;
        }
        
        .signature-box .sig-date {
            font-size: 13px;
            margin-top: 2px;
            color: #555;
        }
        
        .stamp-box {
            border: 2px dashed #c9a84c;
            width: 85px;
            height: 45px;
            margin: 4px auto;
            border-radius: 5px;
            background: #fdfaf5;
        }
        
        .warning-note {
            font-size: 11px;
            color: #dc2626;
            text-align: center;
            margin-top: 6px;
            font-weight: 700;
            border-top: 1px dashed #dc2626;
            padding-top: 4px;
        }
        
        .footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1.5px solid #e8ddd0;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        
        .footer .gold-text {
            color: #b8942a;
        }
        
        .footer .footer-divider {
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #c9a84c, transparent);
            margin: 4px auto;
        }
        
        .print-btn {
            position: fixed;
            top: 15px;
            left: 15px;
            padding: 8px 28px;
            background: linear-gradient(135deg, #1a3c6e, #2a5a8a);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 3px 12px rgba(26, 60, 110, 0.3);
            transition: all 0.3s ease;
        }
        
        .print-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(26, 60, 110, 0.4);
        }
        
        @media print {
            @page {
                margin: 0.4cm 0.6cm;
                size: A4;
            }
            
            body {
                background: #fff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .print-container {
                border: 2px solid #c9a84c !important;
                border-radius: 0 !important;
                padding: 8px 12px 6px !important;
                max-width: 100% !important;
                width: 100% !important;
                box-shadow: none !important;
                margin: 0 !important;
                background: #fff !important;
            }
            
            .print-container::before {
                display: none !important;
            }
            
            .print-btn {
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
                margin-bottom: 5px !important;
            }
            
            .section-title {
                padding: 4px 14px !important;
                font-size: 14px !important;
                margin-bottom: 3px !important;
            }
            
            .info-grid {
                padding: 5px 12px !important;
                gap: 3px 18px !important;
            }
            
            .info-grid .grid-item {
                font-size: 13px !important;
                padding: 3px 0 !important;
            }
            
            .info-grid .grid-label {
                font-size: 13px !important;
            }
            
            .info-grid .grid-value {
                font-size: 13px !important;
            }
            
            .documents-grid {
                padding: 5px 12px !important;
                gap: 2px 15px !important;
            }
            
            .documents-grid .doc-item {
                font-size: 12px !important;
                padding: 2px 0 !important;
            }
            
            .signatures-area {
                margin-top: 6px !important;
                padding-top: 5px !important;
            }
            
            .signatures-row {
                grid-template-columns: 1fr 1fr 1fr 1fr !important;
                gap: 10px !important;
            }
            
            .signature-box .sig-title {
                font-size: 11px !important;
            }
            
            .signature-box .sig-line {
                height: 16px !important;
            }
            
            .stamp-box {
                width: 65px !important;
                height: 35px !important;
            }
            
            .footer {
                margin-top: 4px !important;
                padding-top: 3px !important;
                font-size: 10px !important;
            }
            
            .status-row {
                margin-bottom: 5px !important;
            }
            
            .status-badge {
                font-size: 14px !important;
                padding: 3px 18px !important;
            }
            
            .section, .signatures-area, .header, .footer {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
        
        @media (max-width: 600px) {
            .print-container {
                padding: 12px;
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
            .info-grid {
                grid-template-columns: 1fr;
            }
            .documents-grid {
                grid-template-columns: 1fr 1fr;
            }
            .signatures-row {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">🖨️ طباعة</button>

    <div class="print-container">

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
                <div class="form-number">
                    التاريخ: {{ $jobApplication->created_at ? \Carbon\Carbon::parse($jobApplication->created_at)->format('d/m/Y') : '-' }} 
                    &nbsp;|&nbsp; 
                    الرقم: {{ str_pad($jobApplication->id, 6, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>

        <!-- ===== STATUS ===== -->
        <div class="status-row">
            <span class="status-badge status-{{ 
                $jobApplication->status == 'جديد' ? 'new' : 
                ($jobApplication->status == 'في انتظار المستندات' ? 'waiting' : 
                ($jobApplication->status == 'تم استلام المستندات' ? 'received' : 'hired')) 
            }}">
                {{ $jobApplication->status }}
            </span>
        </div>

        <!-- ===== البيانات الشخصية ===== -->
        @php
            $birthDate = $jobApplication->getPersonalField('birth_date');
            $birthPlace = $jobApplication->getPersonalField('birth_place');
            $maritalStatus = $jobApplication->getPersonalField('marital_status');
            $bloodType = $jobApplication->getPersonalField('blood_type');
            $address = $jobApplication->getPersonalField('address');
            $nationality = $jobApplication->resolvedNationality();
            $hasMeal = $jobApplication->hasMealAllowance();
            
            $hasPersonalData = $jobApplication->full_name || $birthDate || $birthPlace || $maritalStatus || $bloodType || $address || $nationality;
        @endphp

        @if($hasPersonalData)
        <div class="section">
            <div class="section-title">البيانات الشخصية</div>
            <div class="info-grid">
                @if($jobApplication->full_name)
                <div class="grid-item">
                    <span class="grid-label">الاسم رباعي</span>
                    <span class="grid-value"><strong>{{ $jobApplication->full_name }}</strong></span>
                </div>
                @endif
                @if($birthDate)
                <div class="grid-item">
                    <span class="grid-label">تاريخ الميلاد</span>
                    <span class="grid-value">{{ \Carbon\Carbon::parse($birthDate)->format('d/m/Y') }}</span>
                </div>
                @endif
                @if($birthPlace)
                <div class="grid-item">
                    <span class="grid-label">مكان الميلاد</span>
                    <span class="grid-value">{{ $birthPlace }}</span>
                </div>
                @endif
                @if($maritalStatus)
                <div class="grid-item">
                    <span class="grid-label">الحالة الاجتماعية</span>
                    <span class="grid-value">{{ $maritalStatus }}</span>
                </div>
                @endif
                @if($bloodType)
                <div class="grid-item">
                    <span class="grid-label">فصيلة الدم</span>
                    <span class="grid-value">{{ $bloodType }}</span>
                </div>
                @endif
                @if($nationality)
                <div class="grid-item">
                    <span class="grid-label">الجنسية</span>
                    <span class="grid-value">{{ $nationality }}</span>
                </div>
                @endif
                <div class="grid-item">
                    <span class="grid-label">إعاشة</span>
                    <span class="grid-value">{{ $hasMeal ? 'له إعاشة' : 'ليس له إعاشة' }}</span>
                </div>
                @if($address)
                <div class="grid-item">
                    <span class="grid-label">العنوان</span>
                    <span class="grid-value">{{ $address }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ===== بيانات التواصل ===== -->
        @php
            $hasContact = $jobApplication->national_id || $jobApplication->phone || $jobApplication->email || $jobApplication->application_date;
        @endphp

        @if($hasContact)
        <div class="section">
            <div class="section-title">بيانات التواصل</div>
            <div class="info-grid">
                @if($jobApplication->national_id)
                <div class="grid-item">
                    <span class="grid-label">رقم البطاقة</span>
                    <span class="grid-value"><strong>{{ $jobApplication->national_id }}</strong></span>
                </div>
                @endif
                @if($jobApplication->phone)
                <div class="grid-item">
                    <span class="grid-label">رقم الهاتف</span>
                    <span class="grid-value"><strong>{{ $jobApplication->phone }}</strong></span>
                </div>
                @endif
                @if($jobApplication->email)
                <div class="grid-item">
                    <span class="grid-label">البريد الإلكتروني</span>
                    <span class="grid-value">{{ $jobApplication->email }}</span>
                </div>
                @endif
                @if($jobApplication->application_date)
                <div class="grid-item">
                    <span class="grid-label">تاريخ التقديم</span>
                    <span class="grid-value">{{ \Carbon\Carbon::parse($jobApplication->application_date)->format('d/m/Y') }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ===== المؤهلات العلمية ===== -->
        @php
            $qualification = $jobApplication->getQualificationField('qualification');
            $specialization = $jobApplication->getQualificationField('specialization');
            $obtainedFrom = $jobApplication->getQualificationField('obtained_from');
            $obtainedDate = $jobApplication->getQualificationField('obtained_date');
            
            $hasQualification = $qualification || $specialization || $obtainedFrom || $obtainedDate;
        @endphp

        @if($hasQualification)
        <div class="section">
            <div class="section-title">المؤهلات العلمية</div>
            <div class="info-grid">
                @if($qualification)
                <div class="grid-item">
                    <span class="grid-label">المؤهل العلمي</span>
                    <span class="grid-value">{{ $qualification }}</span>
                </div>
                @endif
                @if($specialization)
                <div class="grid-item">
                    <span class="grid-label">التخصص</span>
                    <span class="grid-value">{{ $specialization }}</span>
                </div>
                @endif
                @if($obtainedFrom)
                <div class="grid-item">
                    <span class="grid-label">جهة الحصول</span>
                    <span class="grid-value">{{ $obtainedFrom }}</span>
                </div>
                @endif
                @if($obtainedDate)
                <div class="grid-item">
                    <span class="grid-label">تاريخ الحصول</span>
                    <span class="grid-value">{{ \Carbon\Carbon::parse($obtainedDate)->format('d/m/Y') }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ===== الخبرات ===== -->
        @php
            $yearsExperience = $jobApplication->getExperienceField('years_of_experience');
            $experienceField = $jobApplication->getExperienceField('experience_field');
            $previousWorkplace = $jobApplication->getExperienceField('previous_workplace');
            $reasonsForLeaving = $jobApplication->getExperienceField('reasons_for_leaving');
            $previousExperiences = $jobApplication->getExperienceField('previous_experiences');
            
            $hasExperience = $yearsExperience || $experienceField || $previousWorkplace || $reasonsForLeaving || $previousExperiences;
        @endphp

        @if($hasExperience)
        <div class="section">
            <div class="section-title">الخبرات</div>
            <div class="info-grid">
                @if($yearsExperience)
                <div class="grid-item">
                    <span class="grid-label">سنوات الخبرة</span>
                    <span class="grid-value">{{ $yearsExperience }} سنة</span>
                </div>
                @endif
                @if($experienceField)
                <div class="grid-item">
                    <span class="grid-label">مجال الخبرة</span>
                    <span class="grid-value">{{ $experienceField }}</span>
                </div>
                @endif
                @if($previousWorkplace)
                <div class="grid-item">
                    <span class="grid-label">جهة العمل السابقة</span>
                    <span class="grid-value">{{ $previousWorkplace }}</span>
                </div>
                @endif
                @if($reasonsForLeaving)
                <div class="grid-item">
                    <span class="grid-label">سبب ترك العمل</span>
                    <span class="grid-value">{{ $reasonsForLeaving }}</span>
                </div>
                @endif
                @if($previousExperiences)
                <div class="grid-item" style="grid-column: 1 / -1;">
                    <span class="grid-label">الخبرات السابقة</span>
                    <span class="grid-value">{{ $previousExperiences }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ===== بيانات التوظيف ===== -->
        @php
            $departmentName = $jobApplication->department->name ?? null;
            $projectName = $jobApplication->project->name ?? null;
            $jobTitle = $jobApplication->getEmploymentField('job_title');
            $shiftName = $jobApplication->shift->name ?? null;
            $salary = $jobApplication->getEmploymentField('salary');
            $currency = $jobApplication->getEmploymentField('currency') ?? 'LYD';
            $hireDate = $jobApplication->hire_date;
            
            $hasEmployment = $departmentName || $projectName || $jobTitle || $shiftName || $salary || $hireDate;
        @endphp

        @if($hasEmployment)
        <div class="section">
            <div class="section-title gold-bg">بيانات التوظيف</div>
            <div class="info-grid">
                @if($departmentName)
                <div class="grid-item">
                    <span class="grid-label">القسم</span>
                    <span class="grid-value">{{ $departmentName }}</span>
                </div>
                @endif
                @if($projectName)
                <div class="grid-item">
                    <span class="grid-label">المشروع</span>
                    <span class="grid-value">{{ $projectName }}</span>
                </div>
                @endif
                @if($jobTitle)
                <div class="grid-item">
                    <span class="grid-label">الوظيفة</span>
                    <span class="grid-value">{{ $jobTitle }}</span>
                </div>
                @endif
                @if($shiftName)
                <div class="grid-item">
                    <span class="grid-label">الوردية</span>
                    <span class="grid-value">{{ $shiftName }}</span>
                </div>
                @endif
                @if($salary)
                <div class="grid-item">
                    <span class="grid-label">الراتب</span>
                    <span class="grid-value"><strong>{{ number_format($salary) }} {{ $currency }}</strong></span>
                </div>
                @endif
                @if($hireDate)
                <div class="grid-item">
                    <span class="grid-label">تاريخ التعيين</span>
                    <span class="grid-value">{{ \Carbon\Carbon::parse($hireDate)->format('d/m/Y') }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ===== ملاحظات ===== -->
        @if($jobApplication->notes)
        <div class="section">
            <div class="section-title" style="background: linear-gradient(135deg, #4a5568, #2d3748);">ملاحظات</div>
            <div style="padding: 8px 14px; background: #f9fafb; border: 1.5px solid #c5bdaa; border-radius: 5px; font-size: 14px;">
                {{ $jobApplication->notes }}
            </div>
        </div>
        @endif

        <!-- ===== المستندات المطلوبة ===== -->
        <div class="documents-section">
            <div class="doc-title"><span class="gold">✦</span> المستندات المطلوبة</div>
            <div class="documents-grid">
                <div class="doc-item"><span class="check">☑</span> صورة طبق الأصل من المؤهل العلمي</div>
                <div class="doc-item"><span class="check">☑</span> 8 صور شخصية</div>
                <div class="doc-item"><span class="check">☑</span> شهادة ميلاد فقط للأعزت و الوضع العائلي للمتزوج</div>
                <div class="doc-item"><span class="check">☑</span> الرقم الوطني</div>
                <div class="doc-item"><span class="check">☑</span> شهادة صحية سارية الصلاحية</div>
                <div class="doc-item"><span class="check">☑</span> البطاقة الشخصية</div>
                <div class="doc-item"><span class="check">☑</span> صورة من البطاقة الشخصية و جواز السفر</div>
                <div class="doc-item"><span class="check">☑</span> طلب كتابي</div>
                <div class="doc-item"><span class="check">☑</span> ملف شخصي</div>
            </div>
        </div>

        <!-- ===== التوقيعات ===== -->
        <div class="signatures-area">
            <div class="signatures-row">
                <div class="signature-box">
                    <div class="sig-title"><span class="gold">◆</span> توقيع الموظف <span class="required">*</span></div>
                    <div class="sig-line"></div>
                    <div class="sig-label">{{ $jobApplication->full_name }}</div>
                    <div class="sig-date">التاريخ: / / </div>
                </div>
                <div class="signature-box">
                    <div class="sig-title"><span class="gold">◆</span> مدير المشروع <span class="required">*</span></div>
                    <div class="sig-line"></div>
                    <div class="sig-label">................................</div>
                    <div class="sig-date">التاريخ: / / </div>
                </div>
                <div class="signature-box">
                    <div class="sig-title"><span class="gold">◆</span> رئيس شؤون العاملين</div>
                    <div class="sig-line"></div>
                    <div class="sig-label">................................</div>
                    <div class="sig-date">التاريخ: / / </div>
                </div>
                <div class="signature-box">
                    <div class="sig-title"><span class="gold">◆</span> ختم الشركة</div>
                    <div class="stamp-box"></div>
                    <div class="sig-label">................................</div>
                </div>
            </div>
            
            <div class="warning-note">
                ⚠️ لا يعتد بهذا الطلب إلا بتوقيع مدير المشروع
            </div>
        </div>

        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <div class="footer-divider"></div>
            <span class="gold-text">✦</span> هذا النموذج معتمد من شركة القمم العالية القابضة <span class="gold-text">✦</span>
        </div>

    </div>

    <script>
        window.onbeforeprint = function() {
            document.querySelector('.print-btn').style.display = 'none';
        };
        window.onafterprint = function() {
            document.querySelector('.print-btn').style.display = 'block';
        };
    </script>

</body>
</html>