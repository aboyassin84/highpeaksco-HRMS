<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>التقرير العام للمرتبات</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        .container { width: 100%; margin: 0 auto; }
        h1 { text-align: center; color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
        th { background-color: #f8f9fa; }
        .summary { margin-bottom: 20px; }
        .summary p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>التقرير العام للمرتبات - {{ $periodType === 'month' ? $month : $year }}</h1>
        <div class="summary">
            <p><strong>إجمالي المرتبات الأساسية:</strong> {{ number_format($reportData['total_base_salaries'], 2) }} ج.م</p>
            <p><strong>إجمالي المرتبات النهائية:</strong> {{ number_format($reportData['total_net_salaries'], 2) }} ج.م</p>
            <p><strong>إجمالي الخصومات:</strong> {{ number_format($reportData['total_penalties'], 2) }} ج.م</p>
            <p><strong>إجمالي المكافآت:</strong> {{ number_format($reportData['total_bonuses'], 2) }} ج.م</p>
            <p><strong>عدد الموظفين:</strong> {{ $reportData['active_employees'] }}</p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>الموظف</th>
                    <th>المرتب الأساسي</th>
                    <th>المرتب النهائي</th>
                    <th>الغياب</th>
                    <th>التأخير</th>
                    <th>الخصومات</th>
                    <th>المكافآت</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reportData['employee_stats'] as $stat)
                    <tr>
                        <td>{{ $stat['employee_name'] }}</td>
                        <td>{{ number_format($stat['base_salary'], 2) }} ج.م</td>
                        <td>{{ number_format($stat['net_salary'], 2) }} ج.م</td>
                        <td>{{ $stat['absence_days'] }} يوم</td>
                        <td>{{ $stat['late_days'] }} يوم</td>
                        <td>{{ number_format($stat['total_deductions'], 2) }} ج.م</td>
                        <td>{{ number_format($stat['bonus_amount'], 2) }} ج.م</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>