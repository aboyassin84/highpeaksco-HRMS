<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->title }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Naskh+Arabic:wght@400;600;700&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Noto Naskh Arabic', 'Traditional Arabic', serif;
            background: #f5f0eb;
            padding: 20px;
        }

        .report-container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            padding: 40px 50px 30px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.1);
            border-radius: 8px;
            border: 2px solid #c9a84c;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #c9a84c;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-right img {
            max-height: 60px;
            max-width: 85px;
        }

        .company-name {
            font-size: 18px;
            font-weight: 700;
            color: #1a2a3a;
        }
        .company-name .gold { color: #b8942a; }
        .company-sub { font-size: 11px; color: #7a6b58; }

        .header-left {
            text-align: left;
            border-right: 2px solid #e8ddd0;
            padding-right: 15px;
        }

        .report-number {
            font-size: 13px;
            font-weight: 700;
            color: #1a2a3a;
        }
        .report-number .gold { color: #b8942a; }
        .report-date { font-size: 12px; color: #7a6b58; }

        .report-title {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: #1a2a3a;
            margin: 15px 0 20px;
            padding: 10px;
            background: #faf6ed;
            border-radius: 6px;
            border-right: 4px solid #c9a84c;
            border-left: 4px solid #c9a84c;
        }

        .recipient-section {
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #faf6ed;
            border-radius: 6px;
            border-right: 4px solid #c9a84c;
        }

        .recipient-section p { margin: 0; font-size: 15px; }
        .recipient-section .label { color: #7a6b58; font-weight: 600; }
        .recipient-section .value { font-weight: 700; color: #1a2a3a; }

        .report-content {
            font-size: 15px;
            line-height: 2;
            padding: 10px 5px;
            margin: 15px 0;
        }

        .report-content p {
            margin-bottom: 10px;
            text-align: justify;
        }

        .report-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #c9a84c;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 15px 0;
        }

        .signature-box {
            text-align: center;
        }

        .signature-box .label {
            font-weight: 700;
            color: #1a2a3a;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .signature-box .line {
            border-bottom: 1.5px solid #1a2a3a;
            width: 70%;
            margin: 5px auto;
            height: 25px;
        }

        .signature-box .name {
            font-weight: 600;
            font-size: 14px;
            color: #1a2a3a;
        }
        .signature-box .position {
            font-size: 12px;
            color: #7a6b58;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #7a6b58;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #e8ddd0;
        }

        .footer-bottom .gold { color: #b8942a; font-weight: 700; }

        .btn-container {
            text-align: center;
            margin-bottom: 15px;
        }

        .btn-print {
            padding: 10px 30px;
            background: #1a2a3a;
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 5px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.2); }
        .btn-print-gold { background: linear-gradient(135deg, #b8942a, #c9a84c); }
        .btn-print-back { background: #6c7a89; }

        @media print {
            body { background: white !important; padding: 0 !important; }
            .report-container {
                box-shadow: none !important;
                border: 2px solid #c9a84c !important;
                padding: 20px 30px !important;
                max-width: 100% !important;
                margin: 0 !important;
                border-radius: 0 !important;
            }
            .btn-container { display: none !important; }
        }

        @media (max-width: 768px) {
            .report-container { padding: 20px 15px; }
            .report-header { flex-direction: column; text-align: center; }
            .header-left { border-right: none; border-top: 2px solid #e8ddd0; padding-right: 0; padding-top: 10px; text-align: center; }
            .signature-section { grid-template-columns: 1fr; gap: 15px; }
            .footer-bottom { flex-direction: column; text-align: center; gap: 5px; }
        }
    </style>
</head>
<body>

<div class="btn-container no-print">
    <button onclick="window.print()" class="btn-print btn-print-gold">
        🖨️ طباعة التقرير
    </button>
    <a href="{{ route('freeReports.index') }}" class="btn-print btn-print-back">
        ↩️ رجوع للقائمة
    </a>
    <a href="{{ route('freeReports.edit', $report->id) }}" class="btn-print" style="background: #0d6efd;">
        ✏️ تعديل
    </a>
</div>

<div class="report-container">
    <!-- HEADER -->
    <div class="report-header">
        <div class="header-right">
            <img src="{{ asset('img/color_full_logo.jpg') }}" alt="شعار الشركة">
            <div>
                <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }} <span class="gold">✦</span></div>
                <div class="company-sub">للمقاولات و الاستثمار العقاري</div>
            </div>
        </div>
        <div class="header-left">
            <div class="report-number"><span class="gold">✦</span> تقرير إداري</div>
            <div class="report-number">رقم: {{ $report->report_number }}</div>
            <div class="report-date">📅 {{ $report->report_date->format('d/m/Y') }}</div>
        </div>
    </div>

    <!-- TITLE -->
    <div class="report-title">{{ $report->title }}</div>

    <!-- RECIPIENT -->
    @if($report->recipient)
    <div class="recipient-section">
        <p>
            <span class="label">المرسل إليه:</span>
            <span class="value">{{ $report->recipient }}</span>
            @if($report->recipient_position)
                <span style="color:#7a6b58; margin:0 5px;">|</span>
                <span class="label">الوظيفة:</span>
                <span class="value">{{ $report->recipient_position }}</span>
            @endif
        </p>
    </div>
    @endif

    <!-- CONTENT -->
    <div class="report-content">
        {!! nl2br(e($report->content)) !!}
    </div>

    <!-- FOOTER -->
    <div class="report-footer">
        <div class="signature-section">
            <div class="signature-box">
                <div class="label">✍️ توقيع المرسل</div>
                <div class="name">{{ $report->sender_name ?? '............................' }}</div>
                <div class="position">{{ $report->sender_position ?? '............................' }}</div>
                <div class="line"></div>
                <div class="label" style="font-weight:400; font-size:11px; color:#7a6b58;">التوقيع</div>
            </div>
            <div class="signature-box">
                <div class="label">✍️ توقيع المستلم</div>
                <div class="name">............................</div>
                <div class="position">............................</div>
                <div class="line"></div>
                <div class="label" style="font-weight:400; font-size:11px; color:#7a6b58;">التوقيع</div>
            </div>
        </div>

        <div class="footer-bottom">
            <div><span class="gold">✦</span> رقم: <span>{{ $report->report_number }}</span></div>
            <div><span class="gold">✦</span> تاريخ: <span>{{ $report->report_date->format('d/m/Y') }}</span></div>
            <div>
                <span class="gold">✦</span> الحالة: 
                <span>
                    @if($report->status == 'draft') 📝 مسودة
                    @elseif($report->status == 'final') ✅ نهائي
                    @elseif($report->status == 'sent') 📨 مرسل
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>

</body>
</html>