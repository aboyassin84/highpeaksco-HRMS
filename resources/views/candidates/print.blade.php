<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مطالبة مالية - صرف مصاريف وصول</title>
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
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px 30px 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        
        /* ===== HEADER ===== */
        .print-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #1a3a5c;
            padding-bottom: 12px;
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
        }
        
        .print-logo-text .company-name {
            font-size: 17px;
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
        
        .print-title-area {
            text-align: center;
        }
        
        .print-title-area .title {
            font-size: 18px;
            font-weight: 900;
            color: #1a3a5c;
            background: #f0f4f8;
            padding: 4px 20px;
            border-radius: 4px;
            display: inline-block;
            border: 1px solid #1a3a5c;
        }
        
        .print-title-area .sub-title {
            font-size: 11px;
            color: #6c7a8a;
            margin-top: 2px;
        }
        
        .print-date-area {
            text-align: left;
            font-size: 11px;
            color: #6c7a8a;
            background: #f8f9fa;
            padding: 6px 12px;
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
        
        /* ===== INFO ===== */
        .print-info {
            display: flex;
            justify-content: space-around;
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            border-right: 4px solid #1a3a5c;
        }
        
        .print-info .info-item {
            text-align: center;
            padding: 0 8px;
        }
        
        .print-info .info-item .label {
            font-size: 10px;
            color: #6c7a8a;
        }
        
        .print-info .info-item .value {
            font-size: 15px;
            font-weight: 700;
            color: #0d2840;
        }
        
        .print-info .info-item .value.lyd-color {
            color: #1a5276;
        }
        .print-info .info-item .value.usd-color {
            color: #155724;
        }
        
        /* ===== TABLE ===== */
        .print-table-wrapper {
            overflow-x: auto;
            margin-bottom: 12px;
        }
        
        .print-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        
        .print-table th {
            background: #0d2840;
            color: white;
            padding: 6px 8px;
            text-align: center;
            font-weight: 700;
            font-size: 11px;
            border: 1px solid #1a3a5c;
        }
        
        .print-table td {
            padding: 5px 8px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        
        .print-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .print-table .amount-cell {
            font-weight: 700;
            color: #1a3a5c;
            font-size: 12px;
        }
        
        .print-table .currency-badge {
            display: inline-block;
            padding: 1px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 700;
            margin-right: 3px;
        }
        .print-table .currency-badge.usd {
            background: #d4edda;
            color: #155724;
        }
        .print-table .currency-badge.lyd {
            background: #cce5ff;
            color: #004085;
        }
        
        .print-table .arrival-date {
            font-size: 10px;
            color: #6c7a8a;
        }
        
        .print-table .job-title-sub {
            display: block;
            font-size: 9px;
            color: #6c7a8a;
            font-weight: 400;
            margin-top: 1px;
        }
        
        /* ===== SUMMARY ===== */
        .print-summary {
            display: flex;
            justify-content: flex-end;
            gap: 30px;
            padding: 10px 18px;
            background: #f8f9fa;
            border-radius: 6px;
            border-top: 2px solid #1a3a5c;
            border-bottom: 2px solid #1a3a5c;
            margin-top: 10px;
        }
        
        .print-summary .summary-item {
            text-align: center;
        }
        
        .print-summary .summary-item .label {
            font-size: 10px;
            color: #6c7a8a;
        }
        
        .print-summary .summary-item .value {
            font-size: 16px;
            font-weight: 700;
            color: #0d2840;
        }
        
        .print-summary .summary-item .value.lyd {
            color: #1a5276;
        }
        .print-summary .summary-item .value.usd {
            color: #155724;
        }
        
        /* ===== FOOTER ===== */
        .print-footer {
            margin-top: 18px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #6c7a8a;
        }
        
        .print-footer .signature-area {
            text-align: center;
            width: 180px;
        }
        
        .print-footer .signature-area .line {
            border-bottom: 1px solid #1a1a1a;
            width: 80%;
            margin: 4px auto 2px;
            height: 25px;
        }
        
        .print-footer .signature-area .label {
            font-size: 10px;
            color: #6c7a8a;
        }
        
        .print-footer .signature-area .name {
            font-weight: 700;
            color: #0d2840;
            font-size: 11px;
        }
        
        .print-footer .footer-note {
            font-size: 9px;
            color: #6c7a8a;
            text-align: center;
            padding-top: 8px;
            border-top: 1px dashed #ddd;
            margin-top: 10px;
        }

        /* ===== فلتر الطباعة ===== */
        .print-filter-info {
            display: flex;
            justify-content: space-between;
            background: #f0f4f8;
            padding: 6px 15px;
            border-radius: 4px;
            margin-bottom: 12px;
            font-size: 11px;
            color: #0d2840;
            border-right: 3px solid #c9a84c;
        }
        .print-filter-info .filter-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .print-filter-info .filter-item .filter-label {
            font-weight: 600;
            color: #6c7a8a;
        }
        .print-filter-info .filter-item .filter-value {
            font-weight: 700;
            color: #0d2840;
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
                padding: 12px 15px !important;
                max-width: 100% !important;
            }
            
            .no-print {
                display: none !important;
            }
            
            .print-table th {
                background: #0d2840 !important;
                color: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-table tbody tr:nth-child(even) {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-info {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-summary {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-date-area {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-title-area .title {
                background: #f0f4f8 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-table .currency-badge.usd {
                background: #d4edda !important;
                color: #155724 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .print-table .currency-badge.lyd {
                background: #cce5ff !important;
                color: #004085 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .print-filter-info {
                background: #f0f4f8 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
        
        @page {
            margin: 0.8cm 0.6cm;
            size: A4 portrait;
        }
        
        .no-print {
            display: block;
        }
        .print-only {
            display: none;
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- ===== زر الطباعة ===== -->
        <div class="no-print" style="text-align: center; margin-bottom: 15px;">
            <button onclick="window.print()" style="background: #1a3a5c; color: white; border: none; padding: 8px 25px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer;">
                🖨️ طباعة المطالبة المالية
            </button>
            <a href="{{ route('financial.index') }}" style="background: #6c7a8a; color: white; border: none; padding: 8px 25px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; margin-right: 8px;">
                ↩️ رجوع
            </a>
            <!-- زر الطباعة مع الفلتر الحالي -->
            <a href="{{ route('financial.print', request()->all()) }}" style="background: #c9a84c; color: #1a3a5c; border: none; padding: 8px 25px; border-radius: 4px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; margin-right: 8px;">
                🔄 تحديث مع الفلتر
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
            <div class="print-title-area">
                <div class="title">📋 مطالبة مصاريف وصول</div>
                <div class="sub-title">Arrival Expenses Claim</div>
            </div>
            <div class="print-date-area">
                <div><strong>التاريخ:</strong> {{ date('Y/m/d') }}</div>
                <div><strong>الرقم:</strong> FIN-{{ date('Y') }}-{{ str_pad(($settlements->first()->id ?? 0) + 1000, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- ===== معلومات الفلتر (تظهر فقط إذا كان هناك فلتر) ===== -->
        @php
            $hasFilter = request()->filled('project_id') && request()->project_id != 'all';
            $projectName = null;
            if ($hasFilter) {
                $project = \App\Models\Project::find(request()->project_id);
                $projectName = $project ? $project->name : null;
            }
        @endphp
        
        @if($hasFilter || request()->filled('currency'))
        <div class="print-filter-info">
            @if($hasFilter && $projectName)
                <div class="filter-item">
                    <span class="filter-label">📁 المشروع:</span>
                    <span class="filter-value">{{ $projectName }}</span>
                </div>
            @endif
            @if(request()->filled('currency') && request()->currency != 'all')
                <div class="filter-item">
                    <span class="filter-label">💱 العملة:</span>
                    <span class="filter-value">
                        @if(request()->currency == 'USD') 🇺🇸 دولار
                        @elseif(request()->currency == 'LYD') 🇱🇾 دينار
                        @else {{ request()->currency }}
                        @endif
                    </span>
                </div>
            @endif
            <div class="filter-item">
                <span class="filter-label">📊 إجمالي المستحقين:</span>
                <span class="filter-value">{{ $settlements->count() }}</span>
            </div>
        </div>
        @endif

        <!-- ===== معلومات ===== -->
        <div class="print-info">
            <div class="info-item">
                <div class="label">👥 عدد المستحقين</div>
                <div class="value">{{ $settlements->count() }}</div>
            </div>
            <div class="info-item">
                <div class="label">🇱🇾 إجمالي الدينار</div>
                <div class="value lyd-color">{{ number_format($settlements->where('currency', 'LYD')->sum('amount'), 0) }}</div>
            </div>
            <div class="info-item">
                <div class="label">🇺🇸 إجمالي الدولار</div>
                <div class="value usd-color">{{ number_format($settlements->where('currency', 'USD')->sum('amount'), 0) }}</div>
            </div>
        </div>

        <!-- ===== الجدول ===== -->
        <div class="print-table-wrapper">
            <table class="print-table">
                <thead>
                    <tr>
                        <th style="width: 4%;">#</th>
                        <th style="width: 18%;">الموظف</th>
                        <th style="width: 14%;">المشروع</th>
                        <th style="width: 12%;">القسم</th>
                        <th style="width: 10%;">تاريخ الوصول</th>
                        <th style="width: 20%;">البيان</th>
                        <th style="width: 12%;">المبلغ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($settlements as $settlement)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $settlement->candidate->name ?? 'غير معروف' }}</strong>
                                @if($settlement->candidate->job_title)
                                    <span class="job-title-sub">{{ $settlement->candidate->job_title }}</span>
                                @endif
                            </td>
                            <td>{{ $settlement->candidate->project->name ?? '-' }}</td>
                            <td>{{ $settlement->candidate->department->name ?? '-' }}</td>
                            <td>
                                @if($settlement->candidate->expected_arrival_date)
                                    {{ \Carbon\Carbon::parse($settlement->candidate->expected_arrival_date)->format('d/m/Y') }}
                                @else
                                    <span class="arrival-date">-</span>
                                @endif
                            </td>
                            <td style="font-size: 10px; text-align: right;">
                                @if($settlement->description && $settlement->description != 'تسوية مالية لموظف وصل')
                                    {{ $settlement->description }}
                                @else
                                    @php
                                        $name = $settlement->candidate->name ?? '';
                                        $displayText = 'صرف مصاريف وصول ' . $name;
                                    @endphp
                                    {{ $displayText }}
                                @endif
                            </td>
                            <td class="amount-cell">
                                {{ number_format($settlement->amount ?? 0, 2) }}
                                <span class="currency-badge {{ $settlement->currency == 'USD' ? 'usd' : 'lyd' }}">
                                    {{ $settlement->currency ?? 'USD' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 25px; color: #6c7a8a;">
                                <div style="font-size: 18px; margin-bottom: 8px;">📭</div>
                                لا توجد بيانات للمطالبة المالية
                                @if($hasFilter || request()->filled('currency'))
                                    <br>
                                    <small style="color: #999;">مع تطبيق الفلتر الحالي</small>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== الملخص ===== -->
        <div class="print-summary">
            <div class="summary-item">
                <div class="label">🇱🇾 إجمالي الدينار</div>
                <div class="value lyd">{{ number_format($settlements->where('currency', 'LYD')->sum('amount'), 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">🇺🇸 إجمالي الدولار</div>
                <div class="value usd">{{ number_format($settlements->where('currency', 'USD')->sum('amount'), 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">📋 إجمالي الطلبات</div>
                <div class="value">{{ $settlements->count() }}</div>
            </div>
        </div>

        <!-- ===== التوقيعات ===== -->
        <div class="print-footer">
            <div class="signature-area">
                <div class="name">............................</div>
                <div class="line"></div>
                <div class="label">توقيع المحاسب</div>
            </div>
            <div class="signature-area">
                <div class="name">............................</div>
                <div class="line"></div>
                <div class="label">توقيع مدير الشؤون الإدارية</div>
            </div>
            <div class="signature-area">
                <div class="name">............................</div>
                <div class="line"></div>
                <div class="label">توقيع المدير التنفيذي</div>
            </div>
        </div>

        <!-- ===== ملاحظة أسفل الصفحة ===== -->
        <div class="print-footer" style="border-top: none; padding-top: 5px;">
            <div class="footer-note" style="width: 100%;">
                هذه المطالبة المالية معتمدة وتعتبر سنداً رسمياً للصرف
                @if($hasFilter || request()->filled('currency'))
                    <br>
                    <small style="color: #999; font-size: 8px;">
                        تم التصفية حسب: 
                        @if($hasFilter && $projectName) المشروع: {{ $projectName }} @endif
                        @if(request()->filled('currency') && request()->currency != 'all') 
                            @if($hasFilter) | @endif
                            العملة: {{ request()->currency == 'USD' ? 'دولار' : 'دينار' }}
                        @endif
                    </small>
                @endif
            </div>
        </div>
    </div>
</body>
</html>