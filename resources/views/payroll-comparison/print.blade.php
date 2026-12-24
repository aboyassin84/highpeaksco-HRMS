<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير مقارنة الرواتب</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Tajawal', 'Segoe UI', sans-serif;
            background: #fff;
            color: #333;
            padding: 20px;
            direction: rtl;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* ===== HEADER ===== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0 20px 0;
            border-bottom: 3px solid #1a237e;
            margin-bottom: 25px;
        }
        .header .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header .logo-section img {
            height: 70px;
            width: auto;
        }
        .header .logo-section .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #1a237e;
        }
        .header .logo-section .company-name-en {
            font-size: 12px;
            color: #666;
            font-weight: normal;
        }
        .header .report-title {
            text-align: left;
        }
        .header .report-title h1 {
            font-size: 24px;
            color: #1a237e;
            margin-bottom: 3px;
        }
        .header .report-title .subtitle {
            color: #666;
            font-size: 14px;
        }
        
        /* ===== COMPANY INFO ===== */
        .company-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 12px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        .company-info .info-item {
            text-align: center;
        }
        .company-info .info-item .label {
            color: #888;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .company-info .info-item .value {
            font-weight: bold;
            font-size: 15px;
            color: #1a237e;
            margin-top: 2px;
        }
        
        /* ===== SUMMARY CARDS ===== */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }
        .summary-card {
            padding: 14px 10px;
            border-radius: 8px;
            text-align: center;
            color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .summary-card .icon { font-size: 22px; }
        .summary-card .label { font-size: 11px; opacity: 0.85; margin-top: 4px; }
        .summary-card .value { font-size: 18px; font-weight: bold; margin-top: 3px; }
        
        .summary-card.best { background: linear-gradient(135deg, #28a745, #20c997); }
        .summary-card.worst { background: linear-gradient(135deg, #dc3545, #e74c5e); }
        .summary-card.average { background: linear-gradient(135deg, #17a2b8, #0dcaf0); }
        .summary-card.trend { 
            background: linear-gradient(135deg, #ffc107, #ffd43b); 
            color: #333;
        }
        .summary-card.trend.up { background: linear-gradient(135deg, #dc3545, #e74c5e); color: #fff; }
        .summary-card.trend.down { background: linear-gradient(135deg, #28a745, #20c997); color: #fff; }
        .summary-card.trend.stable { background: linear-gradient(135deg, #6c757d, #adb5bd); color: #fff; }
        
        /* ===== MONTHLY CARDS ===== */
        .months-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }
        .month-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s;
        }
        .month-card:hover {
            transform: translateY(-2px);
        }
        .month-card .header {
            padding: 10px 14px;
            font-weight: bold;
            border-bottom: 1px solid #e9ecef;
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px 8px 0 0;
        }
        .month-card .header.approved { 
            background: #d4edda; 
            color: #155724; 
        }
        .month-card .header.unapproved { 
            background: #fff3cd; 
            color: #856404; 
        }
        .month-card .header .month-name {
            font-size: 14px;
        }
        .month-card .header .status-badge {
            font-size: 11px;
            padding: 2px 10px;
            border-radius: 12px;
            background: rgba(255,255,255,0.5);
        }
        .month-card .body {
            padding: 12px 14px;
            background: #fff;
        }
        .month-card .currency-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dashed #f0f0f0;
            font-size: 13px;
        }
        .month-card .currency-row:last-child {
            border-bottom: none;
        }
        .month-card .currency-row .label {
            color: #666;
        }
        .month-card .currency-row .usd { color: #007bff; font-weight: 600; }
        .month-card .currency-row .lyd { color: #28a745; font-weight: 600; }
        .month-card .currency-row .count { color: #1a237e; font-weight: 600; }
        .month-card .total {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 2px solid #1a237e;
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 14px;
        }
        .month-card .total .total-label {
            color: #1a237e;
        }
        .month-card .total .total-value {
            color: #1a237e;
        }
        .month-card .approval-id {
            margin-top: 6px;
            text-align: center;
            font-size: 11px;
            color: #999;
        }
        
        /* ===== STATUS SUMMARY ===== */
        .status-summary {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin: 20px 0 25px 0;
            padding: 12px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        .status-summary .status-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        .status-summary .status-item .badge {
            font-weight: bold;
            font-size: 18px;
        }
        .status-summary .status-item.approved .badge { color: #28a745; }
        .status-summary .status-item.unapproved .badge { color: #ffc107; }
        
        /* ===== TABLE ===== */
        .table-section {
            margin-top: 25px;
        }
        .table-section .table-title {
            text-align: center;
            font-size: 18px;
            color: #1a237e;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        table thead th {
            background: #1a237e;
            color: #fff;
            padding: 10px 12px;
            text-align: center;
            font-weight: 600;
            font-size: 13px;
        }
        table tbody td {
            padding: 8px 12px;
            border: 1px solid #e9ecef;
            text-align: center;
        }
        table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        table tbody tr:hover {
            background: #e8f0fe;
        }
        table tfoot tr {
            background: #e8f5e9 !important;
            font-weight: bold;
        }
        table tfoot td {
            border-top: 2px solid #1a237e;
            padding: 10px 12px;
        }
        .table-badge {
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        .table-badge.approved {
            background: #d4edda;
            color: #155724;
        }
        .table-badge.unapproved {
            background: #fff3cd;
            color: #856404;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 2px solid #e9ecef;
            text-align: center;
            color: #999;
            font-size: 12px;
        }
        .footer .footer-logo {
            font-size: 14px;
            font-weight: bold;
            color: #1a237e;
        }
        .footer .footer-text {
            margin-top: 3px;
        }
        
        /* ===== RESPONSIVE ===== */
        @media print {
            body {
                padding: 12px;
                background: #fff;
            }
            .no-print { display: none !important; }
            .summary-card, .month-card {
                page-break-inside: avoid;
            }
            .month-card:hover {
                transform: none;
            }
            .header {
                padding: 10px 0 15px 0;
                border-bottom-width: 2px;
            }
            .header .logo-section img {
                height: 50px;
            }
            .company-info {
                padding: 8px 15px;
                margin-bottom: 15px;
            }
            .summary-cards {
                gap: 8px;
                margin-bottom: 18px;
            }
            .summary-card {
                padding: 10px 8px;
            }
            .summary-card .value {
                font-size: 15px;
            }
            .months-grid {
                gap: 8px;
                margin-bottom: 18px;
            }
            .month-card .body {
                padding: 8px 10px;
            }
            table {
                font-size: 11px;
            }
            table thead th {
                padding: 6px 8px;
                font-size: 11px;
            }
            table tbody td {
                padding: 5px 8px;
            }
            .status-summary {
                padding: 8px 15px;
                margin: 12px 0 18px 0;
            }
            .footer {
                margin-top: 20px;
                padding-top: 10px;
            }
        }
        
        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            .months-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .header {
                flex-direction: column;
                text-align: center;
            }
            .header .report-title {
                text-align: center;
                margin-top: 10px;
            }
            .company-info {
                flex-wrap: wrap;
                gap: 10px;
            }
            .company-info .info-item {
                flex: 1 1 45%;
            }
            .status-summary {
                flex-wrap: wrap;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- ===== HEADER ===== -->
        <div class="header">
            <div class="logo-section">
                <img src="{{ asset(config('app.company_logo', 'assets/images/logo.png')) }}" 
                     alt="{{ config('app.company_name', 'شركة القمم العالية القابضة') }}"
                     onerror="this.style.display='none'">
                <div>
                    <div class="company-name">{{ config('app.company_name', 'شركة القمم العالية القابضة') }}</div>
                    <div class="company-name-en">{{ config('app.company_name_en', 'High Peaks Holding Company') }}</div>
                </div>
            </div>
            <div class="report-title">
                <h1>📊 تقرير مقارنة الرواتب</h1>
                <div class="subtitle">{{ $projectName ?? 'جميع المشاريع' }} - {{ \Carbon\Carbon::parse($currentMonth)->format('F Y') }}</div>
            </div>
        </div>

        <!-- ===== COMPANY INFO ===== -->
        <div class="company-info">
            <div class="info-item">
                <div class="label">المشروع</div>
                <div class="value">{{ $projectName ?? 'جميع المشاريع' }}</div>
            </div>
            <div class="info-item">
                <div class="label">تاريخ التقرير</div>
                <div class="value">{{ now()->format('d/m/Y') }}</div>
            </div>
            <div class="info-item">
                <div class="label">عدد الشهور</div>
                <div class="value">{{ count($comparisonData) }}</div>
            </div>
            <div class="info-item">
                <div class="label">وقت الطباعة</div>
                <div class="value">{{ now()->format('h:i A') }}</div>
            </div>
        </div>

        <!-- ===== SUMMARY CARDS ===== -->
        @if($summary)
        <div class="summary-cards">
            <div class="summary-card best">
                <div class="icon">🏆</div>
                <div class="label">أفضل شهر (أقل تكلفة)</div>
                <div class="value">{{ $summary['best_month'] ?? '—' }}</div>
            </div>
            <div class="summary-card worst">
                <div class="icon">⚠️</div>
                <div class="label">أسوأ شهر (أعلى تكلفة)</div>
                <div class="value">{{ $summary['worst_month'] ?? '—' }}</div>
            </div>
            <div class="summary-card average">
                <div class="icon">📊</div>
                <div class="label">متوسط التكلفة</div>
                <div class="value">{{ number_format($summary['average_net'] ?? 0, 2) }}</div>
            </div>
            <div class="summary-card trend 
                @if($summary['trend'] == 'up_bad') up
                @elseif($summary['trend'] == 'down_good') down
                @else stable @endif">
                <div class="icon">📈</div>
                <div class="label">اتجاه التكلفة</div>
                <div class="value">
                    @if($summary['trend'] == 'up_bad')
                        ↑ مرتفع ({{ $summary['trend_percent'] ?? '0%' }})
                    @elseif($summary['trend'] == 'down_good')
                        ↓ منخفض ({{ $summary['trend_percent'] ?? '0%' }})
                    @else
                        ➡ مستقر
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- ===== MONTHLY CARDS ===== -->
        <div class="months-grid">
            @foreach($comparisonData as $data)
            @php
                $monthName = \Carbon\Carbon::parse($data['month'])->format('F');
                $monthNames = [
                    'January' => 'يناير',
                    'February' => 'فبراير',
                    'March' => 'مارس',
                    'April' => 'أبريل',
                    'May' => 'مايو',
                    'June' => 'يونيو',
                    'July' => 'يوليو',
                    'August' => 'أغسطس',
                    'September' => 'سبتمبر',
                    'October' => 'أكتوبر',
                    'November' => 'نوفمبر',
                    'December' => 'ديسمبر',
                ];
                $monthArabic = $monthNames[$monthName] ?? $monthName;
                $monthYear = \Carbon\Carbon::parse($data['month'])->format('Y');
            @endphp
            <div class="month-card">
                <div class="header {{ $data['is_finalized'] ? 'approved' : 'unapproved' }}">
                    <span class="month-name">{{ $monthArabic }} {{ $monthYear }}</span>
                    <span class="status-badge">{{ $data['is_finalized'] ? '✅ معتمد' : '⏳ غير معتمد' }}</span>
                </div>
                <div class="body">
                    <div class="currency-row">
                        <span class="label">🇺🇸 الدولار</span>
                        <span class="usd">{{ number_format($data['usd_total'] ?? 0, 2) }}</span>
                    </div>
                    <div class="currency-row">
                        <span class="label">🇱🇾 الدينار</span>
                        <span class="lyd">{{ number_format($data['lyd_total'] ?? 0, 2) }}</span>
                    </div>
                    <div class="currency-row">
                        <span class="label">👥 الموظفين</span>
                        <span class="count">{{ $data['total_employees'] ?? 0 }}</span>
                    </div>
                    <div class="currency-row">
                        <span class="label">🎯 نهاية خدمة</span>
                        <span>{{ number_format($data['end_service_bonuses'] ?? 0, 2) }}</span>
                    </div>
                    <div class="total">
                        <span class="total-label">الإجمالي الكلي</span>
                        <span class="total-value">{{ number_format(($data['lyd_total'] ?? 0) + ($data['usd_total'] ?? 0), 2) }}</span>
                    </div>
                    @if($data['is_finalized'] && $data['approval_id'])
                    <div class="approval-id">رقم الاعتماد: #{{ $data['approval_id'] }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- ===== STATUS SUMMARY ===== -->
        <div class="status-summary">
            <div class="status-item approved">
                ✅ الشهور المعتمدة:
                <span class="badge">{{ $summary['approved_months'] ?? 0 }}</span>
            </div>
            <div class="status-item unapproved">
                ⏳ الشهور غير المعتمدة:
                <span class="badge">{{ $summary['unapproved_months'] ?? 0 }}</span>
            </div>
            <div class="status-item">
                📅 إجمالي الشهور:
                <span class="badge" style="color:#1a237e;">{{ count($comparisonData) }}</span>
            </div>
        </div>

        <!-- ===== TABLE ===== -->
        <div class="table-section">
            <h3 class="table-title">📋 تفاصيل المقارنة</h3>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الشهر</th>
                        <th>الحالة</th>
                        <th>👥 الموظفين</th>
                        <th>🇺🇸 إجمالي الدولار</th>
                        <th>🇱🇾 إجمالي الدينار</th>
                        <th>🎯 نهاية خدمة</th>
                        <th>📊 الإجمالي الكلي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comparisonData as $index => $data)
                    @php
                        $monthName = \Carbon\Carbon::parse($data['month'])->format('F');
                        $monthNames = [
                            'January' => 'يناير',
                            'February' => 'فبراير',
                            'March' => 'مارس',
                            'April' => 'أبريل',
                            'May' => 'مايو',
                            'June' => 'يونيو',
                            'July' => 'يوليو',
                            'August' => 'أغسطس',
                            'September' => 'سبتمبر',
                            'October' => 'أكتوبر',
                            'November' => 'نوفمبر',
                            'December' => 'ديسمبر',
                        ];
                        $monthArabic = $monthNames[$monthName] ?? $monthName;
                        $monthYear = \Carbon\Carbon::parse($data['month'])->format('Y');
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $monthArabic }} {{ $monthYear }}</strong></td>
                        <td>
                            <span class="table-badge {{ $data['is_finalized'] ? 'approved' : 'unapproved' }}">
                                {{ $data['is_finalized'] ? 'معتمد' : 'غير معتمد' }}
                            </span>
                        </td>
                        <td><strong>{{ $data['total_employees'] ?? 0 }}</strong></td>
                        <td>{{ number_format($data['usd_total'] ?? 0, 2) }}</td>
                        <td><strong>{{ number_format($data['lyd_total'] ?? 0, 2) }}</strong></td>
                        <td>{{ number_format($data['end_service_bonuses'] ?? 0, 2) }}</td>
                        <td><strong>{{ number_format(($data['lyd_total'] ?? 0) + ($data['usd_total'] ?? 0), 2) }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:center;">📊 المتوسط</td>
                        <td>{{ number_format(collect($comparisonData)->avg('total_employees') ?? 0, 0) }}</td>
                        <td>{{ number_format(collect($comparisonData)->avg('usd_total') ?? 0, 2) }}</td>
                        <td>{{ number_format(collect($comparisonData)->avg('lyd_total') ?? 0, 2) }}</td>
                        <td>{{ number_format(collect($comparisonData)->avg('end_service_bonuses') ?? 0, 2) }}</td>
                        <td>{{ number_format(collect($comparisonData)->avg(function($d) { return ($d['lyd_total'] ?? 0) + ($d['usd_total'] ?? 0); }) ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align:center;">📊 الإجمالي الكلي</td>
                        <td>{{ number_format(collect($comparisonData)->sum('total_employees') ?? 0, 0) }}</td>
                        <td>{{ number_format(collect($comparisonData)->sum('usd_total') ?? 0, 2) }}</td>
                        <td><strong>{{ number_format(collect($comparisonData)->sum('lyd_total') ?? 0, 2) }}</strong></td>
                        <td>{{ number_format(collect($comparisonData)->sum('end_service_bonuses') ?? 0, 2) }}</td>
                        <td><strong>{{ number_format(collect($comparisonData)->sum(function($d) { return ($d['lyd_total'] ?? 0) + ($d['usd_total'] ?? 0); }) ?? 0, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <div class="footer-logo">{{ config('app.company_name', 'شركة القمم العالية القابضة') }}</div>
            <div class="footer-text">
                تم الإنشاء بواسطة نظام إدارة الموارد البشرية &bull; 
                {{ now()->format('d/m/Y h:i A') }}
            </div>
            <div class="footer-text" style="font-size:10px; color:#bbb;">
                جميع الحقوق محفوظة &copy; {{ now()->year }}
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>