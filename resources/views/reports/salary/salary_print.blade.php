<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تقرير مرتب الموظف - {{ $employee->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        body {
            font-family: Cairo, Tahoma, sans-serif;
            padding: 12mm;
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            color: #122033;
            direction: rtl;
        }
        .company-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid #0a2f52;
            position: relative;
        }
        .company-header::after {
            content: "";
            display: block;
            height: 3px;
            background: #c9a24b;
            margin-top: 3px;
        }
        .company-header h1 {
            font-size: 22px;
            margin-bottom: 4px;
            color: #0b1c33;
            font-weight: 900;
        }
        .company-header p {
            font-size: 13px;
            color: #5b6b7c;
            font-weight: 700;
        }
        .report-title {
            text-align: center;
            margin: 20px 0;
        }
        .report-title h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        .report-title p {
            font-size: 14px;
            color: #666;
        }
        .info-section {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .info-row {
            display: flex;
            flex-wrap: wrap;
        }
        .info-col {
            flex: 1;
            min-width: 200px;
            margin-bottom: 10px;
        }
        .info-label {
            font-size: 11px;
            color: #666;
            margin-bottom: 3px;
        }
        .info-value {
            font-size: 14px;
            font-weight: bold;
        }
        .salary-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .salary-table th,
        .salary-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: right;
        }
        .salary-table th {
            background: #0a2f52;
            color: #f5d78a;
            font-weight: 800;
        }
        .salary-table .amount {
            text-align: left;
            direction: ltr;
        }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
        .text-primary { color: #007bff; }
        .net-salary-box {
            background: #e8f4f8;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
            border-radius: 8px;
        }
        .net-salary-box h3 {
            font-size: 24px;
            margin: 10px 0;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin: 40px 0 20px;
        }
        .signature-item {
            text-align: center;
            width: 30%;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin: 30px 0 10px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 11px;
            color: #666;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Company Header -->
    <div class="company-header">
        <h1>{{ config('app.company_name') }}</h1>
        <p>{{ config('app.company_name_en') }}</p>
        <p>تقرير مرتب الموظف - كشف مفصل</p>
    </div>

    <!-- Report Info -->
    <div class="report-title">
        <h2>كشف المرتب لشهر {{ \Carbon\Carbon::parse($month)->locale('ar')->translatedFormat('F Y') }}</h2>
        <p>رقم التقرير: SAL-{{ date('Ymd') }}-{{ rand(100, 999) }} | تاريخ الطباعة: {{ now()->format('Y/m/d') }}</p>
    </div>

    <!-- Employee Information -->
    <div class="info-section">
        <h4>البيانات الأساسية</h4>
        <div class="info-row">
            <div class="info-col">
                <div class="info-label">الاسم</div>
                <div class="info-value">{{ $employee->name }}</div>
            </div>
            <div class="info-col">
                <div class="info-label">الرقم الوظيفي</div>
                <div class="info-value">{{ $employee->job_number ?? '-' }}</div>
            </div>
            <div class="info-col">
                <div class="info-label">القسم</div>
                <div class="info-value">{{ $employee->department->name ?? '-' }}</div>
            </div>
            <div class="info-col">
                <div class="info-label">الوظيفة</div>
                <div class="info-value">{{ $employee->position->name ?? '-' }}</div>
            </div>
            <div class="info-col">
                <div class="info-label">الحالة</div>
                <div class="info-value">{{ $employee->is_active ? 'نشط' : 'غير نشط' }}</div>
            </div>
        </div>
    </div>

    <!-- Salary Details -->
    <table class="salary-table">
        <thead>
            <tr>
                <th colspan="2" style="text-align: center;">تفاصيل المرتب</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background: #f8f9fa;">
                <td colspan="2"><strong>الإضافات</strong></td>
            </tr>
            <tr>
                <td width="70%">الراتب الأساسي</td>
                <td class="amount">{{ number_format($salaryDetails['base_salary'], 2) }} د.ل</td>
            </tr>
            <tr>
                <td>بدل السكن</td>
                <td class="amount">{{ number_format($salaryDetails['housing_allowance'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>بدل المواصلات</td>
                <td class="amount">{{ number_format($salaryDetails['transportation_allowance'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>بدل الغذاء</td>
                <td class="amount">{{ number_format($salaryDetails['food_allowance'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>بدلات أخرى</td>
                <td class="amount">{{ number_format($salaryDetails['other_allowances'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>ساعات إضافية ({{ $salaryDetails['overtime_hours'] ?? 0 }} ساعة)</td>
                <td class="amount">{{ number_format($salaryDetails['overtime_amount'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>مكافآت</td>
                <td class="amount">{{ number_format($salaryDetails['bonus_amount'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr style="background: #e8f5e9;">
                <td><strong>إجمالي الإضافات</strong></td>
                <td class="amount text-success">
                    <strong>{{ number_format(($salaryDetails['total_allowances'] ?? 0) + ($salaryDetails['overtime_amount'] ?? 0) + ($salaryDetails['bonus_amount'] ?? 0), 2) }} د.ل</strong>
                </td>
            </tr>
            
            <tr style="background: #f8f9fa;">
                <td colspan="2"><strong>الاستقطاعات</strong></td>
            </tr>
            <tr>
                <td>أيام الغياب ({{ $salaryDetails['absence_days'] ?? 0 }} يوم)</td>
                <td class="amount">{{ number_format($salaryDetails['absence_deduction'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>تأخير</td>
                <td class="amount">{{ number_format($salaryDetails['late_deduction'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>خصومات أخرى</td>
                <td class="amount">{{ number_format($salaryDetails['penalties_amount'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>التأمينات الاجتماعية</td>
                <td class="amount">{{ number_format($salaryDetails['social_security'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr>
                <td>ضريبة الدخل</td>
                <td class="amount">{{ number_format($salaryDetails['income_tax'] ?? 0, 2) }} د.ل</td>
            </tr>
            <tr style="background: #ffebee;">
                <td><strong>إجمالي الاستقطاعات</strong></td>
                <td class="amount text-danger">
                    <strong>{{ number_format($salaryDetails['total_deductions'] ?? 0, 2) }} د.ل</strong>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Net Salary -->
    <div class="net-salary-box">
        <p>صافي المرتب المستحق</p>
        <h3 class="text-primary">{{ number_format($salaryDetails['net_salary'] ?? 0, 2) }} د.ل</h3>
        <small>فقط {{ number_format($salaryDetails['net_salary'] ?? 0, 2) }} دينار ليبي لا غير</small>
    </div>

    <!-- Attendance Summary -->
    @if(isset($monthlySummary))
    <table class="salary-table">
        <thead>
            <tr>
                <th colspan="2" style="text-align: center;">ملخص الحضور والانصراف</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td width="70%">أيام الحضور الفعلية</td>
                <td class="amount">{{ $monthlySummary['present_days'] ?? 0 }} يوم</td>
            </tr>
            <tr>
                <td>أيام الغياب</td>
                <td class="amount">{{ $monthlySummary['absent_days'] ?? 0 }} يوم</td>
            </tr>
            <tr>
                <td>أيام التأخير</td>
                <td class="amount">{{ $monthlySummary['late_days'] ?? 0 }} يوم</td>
            </tr>
            <tr>
                <td>إجمالي ساعات العمل الإضافي</td>
                <td class="amount">{{ $monthlySummary['total_overtime_hours'] ?? 0 }} ساعة</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Signatures -->
    <div class="signatures">
        <div class="signature-item">
            <div class="signature-line"></div>
            <div>مدير الشؤون الإدارية</div>
        </div>
        <div class="signature-item">
            <div class="signature-line"></div>
            <div>مدير الإدارة المالية</div>
        </div>
        <div class="signature-item">
            <div class="signature-line"></div>
            <div>المدير العام</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>تم إنشاء هذا التقرير إلكترونياً بواسطة نظام إدارة الرواتب والموارد البشرية</p>
        <p>جميع الحقوق محفوظة © {{ date('Y') }} {{ config('app.company_name') }}</p>
    </div>
</body>
</html>