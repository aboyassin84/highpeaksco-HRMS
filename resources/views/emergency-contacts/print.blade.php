<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>نموذج طوارئ - {{ $employee->name }}</title>
    <style>
        /* ====== مارجين الطباعة ====== */
        @page {
            size: A4;
            margin: 5mm 10mm 8mm 10mm;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
            font-size: 11px;
            color: #2c3e50;
            background: #eef2f7;
            padding: 15px 30px;
        }
        @media print {
            body { padding: 0; background: #fff; }
            .no-print { display: none !important; }
        }

        /* ====== أزرار الشاشة ====== */
        .no-print {
            text-align: center;
            margin-bottom: 12px;
        }
        .no-print button {
            padding: 8px 26px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            margin: 0 5px;
            box-shadow: 0 3px 8px rgba(0,0,0,.12);
            transition: transform .15s;
        }
        .no-print button:hover { transform: translateY(-1px); }
        .btn-print { background: #0d6efd; color: #fff; }
        .btn-close { background: #6c757d; color: #fff; }

        /* ====== الورقة ====== */
        .paper {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 0;
            border-radius: 14px;
            box-shadow: 0 10px 40px rgba(0,0,0,.1);
            overflow: hidden;
        }
        @media print {
            .paper {
                max-width: none;
                margin: 0;
                border-radius: 0;
                box-shadow: none;
            }
        }

        /* ====== شريط علوي ملون ====== */
        .top-bar {
            height: 6px;
            background: linear-gradient(90deg, #1e3c72, #2a5298, #6dd5ed, #2a5298, #1e3c72);
        }

        /* ====== الهيدر ====== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 22px 8px;
            border-bottom: 2px solid #eef2f7;
        }

        .header .logo-box {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #eef2f7;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(30,60,114,.1);
        }
        .header .logo-box img {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .header .company-box {
            text-align: left;
        }
        .header .company-box h1 {
            font-size: 15px;
            color: #1e3c72;
            font-weight: bold;
            margin-bottom: 2px;
            letter-spacing: .3px;
        }
        .header .company-box .doc-title {
            font-size: 11px;
            color: #667;
        }
        .header .company-box .doc-title b {
            color: #c0392b;
        }

        /* ====== Hero (الصورة في المنتصف) ====== */
        .hero {
            display: flex;
            align-items: center;
            padding: 10px 22px 8px;
            gap: 16px;
            background: linear-gradient(180deg, #f8fafc, #fff);
        }

        .hero .emp-main-info {
            flex: 1;
            text-align: center;
        }
        .hero .emp-photo {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 0 0 3px #2a5298, 0 6px 16px rgba(42,82,152,.25);
        }
        .hero .emp-photo-placeholder {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: #eef2f7;
            border: 3px solid #fff;
            box-shadow: 0 0 0 3px #94a3b8, 0 6px 16px rgba(0,0,0,.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 28px;
            margin: 0 auto;
        }
        .hero .emp-name {
            font-size: 17px;
            font-weight: bold;
            color: #1e3c72;
            margin-top: 6px;
        }
        .hero .emp-subtitle {
            font-size: 11px;
            color: #667;
        }
        .hero .emp-subtitle .sep { margin: 0 8px; color: #cbd5e1; }

        .hero .emp-badge {
            flex: 0 0 auto;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 8px 14px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(30,60,114,.25);
            min-width: 80px;
        }
        .hero .emp-badge small {
            display: block;
            font-size: 8px;
            opacity: .8;
            letter-spacing: 1px;
        }
        .hero .emp-badge strong {
            display: block;
            font-size: 14px;
            margin-top: 1px;
        }

        /* ====== المحتوى والأقسام ====== */
        .content {
            padding: 6px 22px 8px;
        }

        .section {
            margin-bottom: 8px;
            border-radius: 7px;
            overflow: hidden;
            border: 1px solid #e3e8ef;
            page-break-inside: avoid;
        }

        .section-title {
            background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
            padding: 5px 12px;
            font-size: 11.5px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .section-title .icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            background: rgba(255,255,255,.2);
            border-radius: 50%;
            font-size: 11px;
        }

        /* ====== الجداول ====== */
        table.info {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table.info td {
            padding: 6px 10px;
            font-size: 11px;
            vertical-align: middle;
            border-bottom: 1px solid #eef2f7;
            border-left: 1px solid #eef2f7;
            line-height: 1.4;
        }
        table.info tr:last-child td { border-bottom: none; }
        table.info td:last-child { border-left: none; }

        table.info td.label {
            background: #f7f9fc;
            font-weight: bold;
            color: #34495e;
            width: 20%;
            white-space: nowrap;
        }
        table.info td.value { color: #2c3e50; }

        /* ✅ توسيع الخانات الفاضية لكتابة اليد */
        table.info td.blank {
            background:
                repeating-linear-gradient(
                    to bottom,
                    transparent 0,
                    transparent 25px,
                    #d0d7e2 25px,
                    #d0d7e2 26px
                );
            height: 38px; /* ارتفاع مناسب للكتابة */
        }

        /* ✅ صفوف بارتفاع أكبر */
        table.info tr.tall-row td {
            height: 38px;
        }

        /* ====== دوائر نعم / لا ====== */
        .yn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: 8px;
            font-size: 10px;
        }
        .yn .dot {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #b0bac8;
            font-size: 10px;
            font-weight: bold;
            color: #b0bac8;
        }
        .yn.yes .dot {
            background: #e8f8f0;
            border-color: #27ae60;
            color: #27ae60;
        }
        .yn.no .dot {
            background: #fdecea;
            border-color: #c0392b;
            color: #c0392b;
        }
        .yn .txt { color: #555; }

        .details-inline {
            font-size: 10px;
            color: #555;
            margin-right: 6px;
        }

        /* ====== التذييل والتوقيعات ====== */
        .footer {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            padding: 5px 22px 6px;
            margin-top: 4px;
        }
        .signature {
            text-align: center;
            flex: 1;
            font-size: 10px;
            color: #34495e;
        }
        .signature .line {
            border-top: 1.5px solid #34495e;
            margin-top: 25px;
            padding-top: 4px;
            font-weight: bold;
        }

        .meta {
            text-align: center;
            color: #8892a3;
            font-size: 8.5px;
            border-top: 1px dashed #d0d7e2;
            padding: 5px 22px 8px;
        }
        .meta span { margin: 0 6px; }

        /* ====== تنبيه النموذج الفارغ ====== */
        .empty-note {
            background: #fff8e1;
            border: 1px solid #f39c12;
            border-right: 4px solid #f39c12;
            padding: 5px 10px;
            font-size: 10px;
            color: #8a6d3b;
            border-radius: 5px;
            margin: 4px 22px 0;
        }

        /* ====== منع كسر الأقسام ====== */
        .section, .hero, .header, .footer, .meta {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

<div class="no-print">
    <button class="btn-print" onclick="window.print()">🖨️ طباعة</button>
    <button class="btn-close" onclick="window.close()">❌ إغلاق</button>
</div>

<div class="paper">

    <div class="top-bar"></div>

    {{-- الهيدر --}}
    <div class="header">
        <div class="logo-box">
            <img src="{{ asset('/img/color_full_logo.jpg') }}" alt="Logo">
        </div>
        <div class="company-box">
            <h1>{{ config('app.company_name', 'اسم الشركة') }}</h1>
            <div class="doc-title">
                نموذج <b>معلومات الطوارئ</b> للموظف
            </div>
        </div>
    </div>

    {{-- Hero: الصورة في المنتصف --}}
    <div class="hero">
        <div style="flex:0 0 auto; text-align:right; font-size:10px; color:#667; min-width:130px;">
            <div><b style="color:#1e3c72;">المشروع:</b> {{ $employee->project->name ?? '-' }}</div>
            <div style="margin-top:2px;"><b style="color:#1e3c72;">القسم:</b> {{ $employee->department->name ?? '-' }}</div>
        </div>

        <div class="emp-main-info">
            @if($employee->photo)
                <img src="{{ asset('public/storage/' . $employee->photo) }}" alt="{{ $employee->name }}" class="emp-photo">
            @else
                <div class="emp-photo-placeholder">👤</div>
            @endif
            <div class="emp-name">{{ $employee->name }}</div>
            <div class="emp-subtitle">
                {{ $employee->job_title ?? '-' }}
                <span class="sep">|</span>
                {{ $employee->nationality ?? '-' }}
            </div>
        </div>

        <div class="emp-badge">
            <small>EMP ID</small>
            <strong>#{{ $employee->id }}</strong>
        </div>
    </div>

    @if(!$contact)
        <div class="empty-note">
            ⚠️ هذا النموذج فارغ — يُرجى من الموظف تعبئة البيانات بخط اليد وتسليمه للمسؤول.
        </div>
    @endif

    <div class="content">

        {{-- 1) العنوان --}}
        <div class="section">
            <h3 class="section-title">
                <span class="icon">📍</span> العنوان في مصر
            </h3>
            <table class="info">
                <tr class="tall-row">
                    <td class="label">المحافظة</td>
                    <td class="{{ optional($contact)->egypt_governorate ? 'value' : 'blank' }}">
                        {{ optional($contact)->egypt_governorate ?? '' }}
                    </td>
                    <td class="label">المدينة / المركز</td>
                    <td class="{{ optional($contact)->egypt_city ? 'value' : 'blank' }}">
                        {{ optional($contact)->egypt_city ?? '' }}
                    </td>
                </tr>
                <tr class="tall-row">
                    <td class="label">العنوان التفصيلي</td>
                    <td colspan="3" class="{{ optional($contact)->egypt_address ? 'value' : 'blank' }}">
                        {{ optional($contact)->egypt_address ?? '' }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- 2) أرقام الموبايل --}}
        <div class="section">
            <h3 class="section-title">
                <span class="icon">📞</span> أرقام الموبايل في مصر
            </h3>
            <table class="info">
                <tr class="tall-row">
                    <td class="label">الرقم الأول</td>
                    <td class="{{ optional($contact)->phone_1 ? 'value' : 'blank' }}">
                        {{ optional($contact)->phone_1 ?? '' }}
                    </td>
                    <td class="label">صلة القرابة</td>
                    <td class="{{ optional($contact)->phone_1_relation ? 'value' : 'blank' }}">
                        {{ optional($contact)->phone_1_relation ?? '' }}
                    </td>
                </tr>
                <tr class="tall-row">
                    <td class="label">الرقم الثاني</td>
                    <td class="{{ optional($contact)->phone_2 ? 'value' : 'blank' }}">
                        {{ optional($contact)->phone_2 ?? '' }}
                    </td>
                    <td class="label">صلة القرابة</td>
                    <td class="{{ optional($contact)->phone_2_relation ? 'value' : 'blank' }}">
                        {{ optional($contact)->phone_2_relation ?? '' }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- 3) جهة الاتصال --}}
        <div class="section">
            <h3 class="section-title">
                <span class="icon">👤</span> جهة الاتصال في حالة الطوارئ
            </h3>
            <table class="info">
                <tr class="tall-row">
                    <td class="label">الاسم</td>
                    <td class="{{ optional($contact)->contact_person_name ? 'value' : 'blank' }}">
                        {{ optional($contact)->contact_person_name ?? '' }}
                    </td>
                    <td class="label">صلة القرابة</td>
                    <td class="{{ optional($contact)->contact_person_relation ? 'value' : 'blank' }}">
                        {{ optional($contact)->contact_person_relation ?? '' }}
                    </td>
                </tr>
                <tr class="tall-row">
                    <td class="label">رقم الهاتف</td>
                    <td colspan="3" class="{{ optional($contact)->contact_person_phone ? 'value' : 'blank' }}">
                        {{ optional($contact)->contact_person_phone ?? '' }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- 4) الحالة الصحية --}}
        <div class="section">
            <h3 class="section-title">
                <span class="icon">🏥</span> الحالة الصحية
            </h3>
            <table class="info">
                <tr class="tall-row">
                    <td class="label">فصيلة الدم</td>
                    <td colspan="3" class="{{ optional($contact)->blood_type ? 'value' : 'blank' }}">
                        {{ optional($contact)->blood_type ?? '' }}
                    </td>
                </tr>
                <tr style="height: 38px;">
                    <td class="label">أمراض مزمنة</td>
                    <td>
                        @if($contact)
                            @if($contact->has_chronic_diseases)
                                <span class="yn yes"><span class="dot">✓</span><span class="txt">نعم</span></span>
                                <span class="details-inline">{{ $contact->chronic_diseases_details }}</span>
                            @else
                                <span class="yn no"><span class="dot">✕</span><span class="txt">لا</span></span>
                            @endif
                        @else
                            <span class="yn"><span class="dot">?</span><span class="txt">نعم</span></span>
                            <span class="yn"><span class="dot">?</span><span class="txt">لا</span></span>
                            <span class="details-inline" style="border-bottom: 1px solid #999; min-width: 90px; display: inline-block;">&nbsp;</span>
                        @endif
                    </td>
                    <td class="label">حساسية</td>
                    <td>
                        @if($contact)
                            @if($contact->has_allergies)
                                <span class="yn yes"><span class="dot">✓</span><span class="txt">نعم</span></span>
                                <span class="details-inline">{{ $contact->allergies_details }}</span>
                            @else
                                <span class="yn no"><span class="dot">✕</span><span class="txt">لا</span></span>
                            @endif
                        @else
                            <span class="yn"><span class="dot">?</span><span class="txt">نعم</span></span>
                            <span class="yn"><span class="dot">?</span><span class="txt">لا</span></span>
                            <span class="details-inline" style="border-bottom: 1px solid #999; min-width: 90px; display: inline-block;">&nbsp;</span>
                        @endif
                    </td>
                </tr>
                <tr style="height: 38px;">
                    <td class="label">عمليات سابقة</td>
                    <td>
                        @if($contact)
                            @if($contact->had_previous_surgery)
                                <span class="yn yes"><span class="dot">✓</span><span class="txt">نعم</span></span>
                                <span class="details-inline">{{ $contact->surgery_details }}</span>
                            @else
                                <span class="yn no"><span class="dot">✕</span><span class="txt">لا</span></span>
                            @endif
                        @else
                            <span class="yn"><span class="dot">?</span><span class="txt">نعم</span></span>
                            <span class="yn"><span class="dot">?</span><span class="txt">لا</span></span>
                            <span class="details-inline" style="border-bottom: 1px solid #999; min-width: 90px; display: inline-block;">&nbsp;</span>
                        @endif
                    </td>
                    <td class="label">أدوية منتظمة</td>
                    <td>
                        @if($contact)
                            @if($contact->takes_medications)
                                <span class="yn yes"><span class="dot">✓</span><span class="txt">نعم</span></span>
                                <span class="details-inline">{{ $contact->medications_details }}</span>
                            @else
                                <span class="yn no"><span class="dot">✕</span><span class="txt">لا</span></span>
                            @endif
                        @else
                            <span class="yn"><span class="dot">?</span><span class="txt">نعم</span></span>
                            <span class="yn"><span class="dot">?</span><span class="txt">لا</span></span>
                            <span class="details-inline" style="border-bottom: 1px solid #999; min-width: 90px; display: inline-block;">&nbsp;</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        {{-- 5) ملاحظات --}}
        <div class="section">
            <h3 class="section-title">
                <span class="icon">📝</span> ملاحظات إضافية
            </h3>
            <table class="info">
                <tr>
                    <td style="padding:10px; height: 80px; vertical-align: top;">
                        @if($contact && $contact->notes)
                            {{ $contact->notes }}
                        @else
                            <div style="height:100%; background: repeating-linear-gradient(to bottom, transparent 0, transparent 24px, #d0d7e2 24px, #d0d7e2 25px);"></div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

    </div>

    {{-- التوقيعات --}}
    <div class="footer">
        <div class="signature">
            <div class="line">توقيع الموظف</div>
        </div>
        <div class="signature">
            <div class="line">توقيع المسؤول</div>
        </div>
    </div>

    <div class="meta">
        <span>📅 {{ now()->format('Y-m-d H:i') }}</span>
        <span>|</span>
        <span>EMP-{{ $employee->id }}</span>
        <span>|</span>
        <span>{{ $employee->name }}</span>
    </div>

</div>
</body>
</html>