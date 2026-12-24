<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير تنبيهات الحركة اليومية</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            background: #f0f2f5;
            padding: 20px;
            color: #1a1a1a;
            direction: rtl;
        }
        
        .print-container {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px 30px 20px;
            border-radius: 10px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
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
            gap: 8px;
        }
        
        .print-logo img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid #1a3a5c;
            object-fit: cover;
        }
        
        .print-logo-text .company-name {
            font-size: 15px;
            font-weight: 900;
            color: #0d2840;
            line-height: 1.2;
        }
        
        .print-logo-text .company-sub {
            font-size: 10px;
            color: #6c7a8a;
        }
        
        .print-title-area {
            text-align: center;
        }
        
        .print-title-area .main-title {
            font-size: 20px;
            font-weight: 900;
            color: #0d2840;
        }
        
        .print-title-area .sub-title {
            font-size: 14px;
            color: #1a5276;
        }
        
        .print-date-area {
            text-align: left;
            background: #f8f9fa;
            padding: 6px 12px;
            border-radius: 6px;
            border-right: 3px solid #c9a84c;
            min-width: 130px;
        }
        
        .print-date-area div {
            line-height: 1.4;
            font-size: 11px;
        }
        
        .print-date-area strong {
            color: #0d2840;
        }
        
        /* ===== INFO ===== */
        .report-info {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .report-info .info-item {
            text-align: center;
        }
        
        .report-info .info-item .label {
            font-size: 11px;
            color: #6c7a8a;
            font-weight: 600;
        }
        
        .report-info .info-item .value {
            font-size: 14px;
            font-weight: 700;
            color: #0d2840;
        }
        
        /* ===== TABLES ===== */
        .section-title {
            background: #0d2840;
            color: white;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 6px 6px 0 0;
            margin-top: 15px;
        }
        
        .section-title .count {
            background: rgba(255,255,255,0.2);
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 12px;
            margin-right: 10px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        
        .data-table th {
            background: #1a3a5c;
            color: white;
            padding: 8px 10px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            border: 1px solid #2c5a7c;
        }
        
        .data-table td {
            padding: 6px 10px;
            font-size: 12px;
            text-align: center;
            border: 1px solid #dee2e6;
        }
        
        .data-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .data-table .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
        }
        
        .status-badge.present { background: #d4edda; color: #155724; }
        .status-badge.absent { background: #f8d7da; color: #721c24; }
        .status-badge.late { background: #fff3cd; color: #856404; }
        .status-badge.early_leave { background: #fff3cd; color: #856404; }
        .status-badge.leave { background: #cce5ff; color: #004085; }
        .status-badge.sick_leave { background: #d1ecf1; color: #0c5460; }
        .status-badge.unpaid_leave { background: #e2e3e5; color: #383d41; }
        .status-badge.on_mission { background: #d4edda; color: #155724; }
        
        .empty-table {
            text-align: center;
            padding: 20px;
            color: #6c7a8a;
            font-size: 13px;
            border: 1px solid #dee2e6;
            border-top: none;
        }
        
        /* ===== FOOTER ===== */
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: #6c7a8a;
            padding-top: 15px;
            margin-top: 15px;
            border-top: 1px solid #e9ecef;
        }
        
        .footer-note .official-text {
            font-weight: 700;
            color: #0d2840;
            font-size: 11px;
        }
        
        .footer-note .print-time {
            color: #adb5bd;
            font-size: 9px;
            margin-top: 2px;
        }
        
        .total-summary {
            display: flex;
            justify-content: center;
            gap: 30px;
            padding: 12px;
            background: #e8f5e9;
            border-radius: 8px;
            margin-top: 15px;
            font-weight: 700;
            font-size: 14px;
            color: #1a5e1a;
        }
        
        .total-summary span {
            padding: 0 10px;
        }
        
        /* ===== BUTTONS ===== */
        .no-print {
            text-align: center;
            margin-bottom: 12px;
        }
        
        .no-print .btn {
            padding: 8px 25px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .no-print .btn-print {
            background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%);
            color: white;
        }
        
        .no-print .btn-print:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 15px rgba(13, 40, 64, 0.3);
        }
        
        .no-print .btn-back {
            background: #6c7a8a;
            color: white;
            margin-right: 6px;
        }
        
        .no-print .btn-back:hover {
            background: #5a6a7a;
            transform: scale(1.03);
        }
        
        @media print {
            body { background: white !important; padding: 0 !important; margin: 0 !important; }
            .print-container { box-shadow: none !important; border-radius: 0 !important; padding: 12px 15px !important; max-width: 100% !important; }
            .no-print { display: none !important; }
            .print-header { border-bottom-color: #1a3a5c !important; }
            .print-date-area { background: #f8f9fa !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .report-info { background: #f8f9fa !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .section-title { background: #0d2840 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .data-table th { background: #1a3a5c !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .status-badge { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .total-summary { background: #e8f5e9 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
        
        @page { margin: 0.5cm; size: A4 landscape; }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- ===== أزرار الطباعة ===== -->
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-print">
                🖨️ طباعة التقرير
            </button>
            <a href="{{ route('daily-movement-alerts.index') }}" class="btn btn-back">
                ↩️ رجوع
            </a>
        </div>

        @php
            $statusLabels = [
                'present' => '✅ حضور',
                'absent' => '❌ غياب',
                'late' => '⏰ حضور متأخر',
                'early_leave' => '🏃 انصراف مبكر بدون بصمة',
                'leave' => '🏖️ إجازة بمرتب',
                'sick_leave' => '🏥 إجازة مرضية',
                'unpaid_leave' => '📝 إجازة بدون مرتب',
                'on_mission' => '💼 مهمة بالخارج',
            ];
            
            function getStatusClass($status) {
                $classes = [
                    'present' => 'present',
                    'absent' => 'absent',
                    'late' => 'late',
                    'early_leave' => 'early_leave',
                    'leave' => 'leave',
                    'sick_leave' => 'sick_leave',
                    'unpaid_leave' => 'unpaid_leave',
                    'on_mission' => 'on_mission',
                ];
                return $classes[$status] ?? '';
            }
            
            function getStatusLabel($status) {
                $labels = [
                    'present' => '✅ حضور',
                    'absent' => '❌ غياب',
                    'late' => '⏰ حضور متأخر',
                    'early_leave' => '🏃 انصراف مبكر بدون بصمة',
                    'leave' => '🏖️ إجازة بمرتب',
                    'sick_leave' => '🏥 إجازة مرضية',
                    'unpaid_leave' => '📝 إجازة بدون مرتب',
                    'on_mission' => '💼 مهمة بالخارج',
                ];
                return $labels[$status] ?? $status;
            }
            
            function formatTime($time) {
                if (!$time) return '-';
                return date('H:i', strtotime($time));
            }
        @endphp

        <!-- ===== HEADER ===== -->
        <div class="print-header">
            <div class="print-logo">
                <img src="{{ asset('img/color_logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
                <div class="print-logo-text">
                    <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }}</div>
                    <div class="company-sub">للمقاولات والاستثمار العقاري</div>
                </div>
            </div>
            <div class="print-title-area">
                <div class="main-title">📊 تقرير تنبيهات الحركة اليومية</div>
                <div class="sub-title">{{ $project->name ?? 'جميع المشاريع' }}</div>
            </div>
            <div class="print-date-area">
                <div><strong>التاريخ:</strong> {{ date('Y/m/d') }}</div>
                <div><strong>رقم التقرير:</strong> REP-{{ date('Y') }}-{{ str_pad($alerts->count(), 4, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- ===== معلومات التقرير ===== -->
        <div class="report-info">
            <div class="info-item">
                <div class="label">📅 تاريخ التقرير</div>
                <div class="value">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</div>
            </div>
            <div class="info-item">
                <div class="label">🏢 المشروع</div>
                <div class="value">{{ $project->name ?? 'جميع المشاريع' }}</div>
            </div>
            <div class="info-item">
                <div class="label">📊 إجمالي الموظفين</div>
                <div class="value">{{ $alerts->count() }}</div>
            </div>
        </div>

        <!-- ========================================================== -->
        <!-- التبويب الأول: حضور وانصراف -->
        <!-- ========================================================== -->
        <div class="section-title">
            📌 التبويب الأول: حضور وانصراف
            <span class="count">{{ $fullAlerts->count() }} موظف</span>
        </div>
        
        @if($fullAlerts->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 20%;">اسم الموظف</th>
                    <th style="width: 15%;">رقم الموظف</th>
                    <th style="width: 15%;">القسم</th>
                    <th style="width: 15%;">الحالة</th>
                    <th style="width: 15%;">وقت الحضور</th>
                    <th style="width: 15%;">وقت الانصراف</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fullAlerts as $index => $alert)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alert->employee->name ?? '-' }}</td>
                    <td>{{ $alert->employee->id ? 'EMP-' . $alert->employee->id : '-' }}</td>
                    <td>{{ $alert->employee->department->name ?? '-' }}</td>
                    <td>
                        <span class="status-badge {{ getStatusClass($alert->full_status) }}">
                            {{ getStatusLabel($alert->full_status) }}
                        </span>
                    </td>
                    <td>{{ formatTime($alert->full_check_in) }}</td>
                    <td>{{ formatTime($alert->full_check_out) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-table">لا يوجد موظفين مسجلين في هذا التبويب</div>
        @endif

        <!-- ========================================================== -->
        <!-- التبويب الثاني: انصراف فقط -->
        <!-- ========================================================== -->
        <div class="section-title">
            🚪 التبويب الثاني: انصراف فقط
            <span class="count">{{ $checkOutAlerts->count() }} موظف</span>
        </div>
        
        @if($checkOutAlerts->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 25%;">اسم الموظف</th>
                    <th style="width: 15%;">رقم الموظف</th>
                    <th style="width: 20%;">القسم</th>
                    <th style="width: 20%;">الحالة</th>
                    <th style="width: 15%;">وقت الانصراف</th>
                </tr>
            </thead>
            <tbody>
                @foreach($checkOutAlerts as $index => $alert)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alert->employee->name ?? '-' }}</td>
                    <td>{{ $alert->employee->id ? 'EMP-' . $alert->employee->id : '-' }}</td>
                    <td>{{ $alert->employee->department->name ?? '-' }}</td>
                    <td>
                        <span class="status-badge {{ getStatusClass($alert->check_out_status) }}">
                            {{ getStatusLabel($alert->check_out_status) }}
                        </span>
                    </td>
                    <td>{{ formatTime($alert->check_out_time) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-table">لا يوجد موظفين مسجلين في هذا التبويب</div>
        @endif

        <!-- ========================================================== -->
        <!-- التبويب الثالث: حضور فقط -->
        <!-- ========================================================== -->
        <div class="section-title">
            🚪 التبويب الثالث: حضور فقط
            <span class="count">{{ $checkInAlerts->count() }} موظف</span>
        </div>
        
        @if($checkInAlerts->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 25%;">اسم الموظف</th>
                    <th style="width: 15%;">رقم الموظف</th>
                    <th style="width: 20%;">القسم</th>
                    <th style="width: 20%;">الحالة</th>
                    <th style="width: 15%;">وقت الحضور</th>
                </tr>
            </thead>
            <tbody>
                @foreach($checkInAlerts as $index => $alert)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alert->employee->name ?? '-' }}</td>
                    <td>{{ $alert->employee->id ? 'EMP-' . $alert->employee->id : '-' }}</td>
                    <td>{{ $alert->employee->department->name ?? '-' }}</td>
                    <td>
                        <span class="status-badge {{ getStatusClass($alert->check_in_status) }}">
                            {{ getStatusLabel($alert->check_in_status) }}
                        </span>
                    </td>
                    <td>{{ formatTime($alert->check_in_time) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-table">لا يوجد موظفين مسجلين في هذا التبويب</div>
        @endif

        <!-- ===== الملخص الكلي ===== -->
        <div class="total-summary">
            <span>📌 حضور وانصراف: <strong>{{ $fullAlerts->count() }}</strong></span>
            <span>|</span>
            <span>🚪 انصراف فقط: <strong>{{ $checkOutAlerts->count() }}</strong></span>
            <span>|</span>
            <span>🚪 حضور فقط: <strong>{{ $checkInAlerts->count() }}</strong></span>
            <span>|</span>
            <span>📊 الإجمالي الكلي: <strong>{{ $alerts->count() }}</strong></span>
        </div>

        <!-- ===== FOOTER ===== -->
        <div class="footer-note">
            <div class="official-text">📌 هذا التقرير معتمد ويعتبر سنداً رسمياً</div>
            <div class="print-time">تم الطباعة بتاريخ: {{ date('Y/m/d h:i A') }}</div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>