<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>طلب صرف ديزل - {{ $fuelRequest->request_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Cairo, Tahoma, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .print-container {
            max-width: 850px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            border: 1px solid #ddd;
        }

        /* ===== Header ===== */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .company-info {
            text-align: right;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
        }

        .document-title {
            font-size: 18px;
            color: #555;
            margin-top: 5px;
        }

        .company-logo {
            width: 80px;
            height: auto;
        }

        /* ===== Info Table ===== */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
            color: #333;
            width: 30%;
        }

        .value {
            color: #555;
        }

        /* ===== Highlight Box ===== */
        .highlight {
            background: #f9f9f9;
            border: 1px dashed #ccc;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        /* ===== Signature ===== */
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .signature div {
            width: 30%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 8px;
            padding-bottom: 28px;
            font-size: 14px;
        }

        /* ===== Footer ===== */
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #888;
        }

        /* ===== Print ===== */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .print-container {
                border: none;
                box-shadow: none;
            }

            .no-print {
                display: none;
            }
        }

        /* Buttons */
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 5px;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-secondary {
            background: #7f8c8d;
            color: white;
        }

    </style>
</head>

<body>

<div class="print-container">

    <!-- Header -->
    <div class="header">
        <div class="company-info">
            <div class="company-name">
                {{ config('app.company_name', 'اسم الشركة') }}
            </div>
            <div class="document-title">
                طلب صرف ديزل
            </div>
            <div style="font-size: 13px; color:#777;">
                رقم الطلب: {{ $fuelRequest->request_number }}
            </div>
        </div>

        <img src="{{ asset('img/logoo.jpg') }}" class="company-logo" alt="logo">
    </div>

    <!-- Info -->
    <table class="info-table">
        <tr>
            <td class="label">السيارة</td>
            <td class="value">
                {{ $fuelRequest->vehicle->name }} ({{ $fuelRequest->vehicle->plate_number }})
            </td>
        </tr>

        <tr>
            <td class="label">الموظف</td>
            <td class="value">{{ $fuelRequest->person_name }}</td>
        </tr>

        <tr>
            <td class="label">تاريخ الطلب</td>
            <td class="value">{{ $fuelRequest->request_date->format('Y-m-d') }}</td>
        </tr>
    </table>

    <!-- كمية -->
    <div class="highlight">
        <table class="info-table">
            <tr>
                <td class="label">الكمية المطلوبة</td>
                <td class="value">
                    {{ number_format($fuelRequest->requested_liters, 2) }} لتر
                </td>
            </tr>

            <tr>
                <td class="label">الكمية المنصرفة</td>
                <td class="value">
                    @if($fuelRequest->actual_liters !== null)
                        {{ number_format($fuelRequest->actual_liters, 2) }} لتر
                    @else
                        _  _  _  _  لتر  
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- ملاحظات -->
    @if($fuelRequest->notes)
    <div class="highlight">
        <strong>ملاحظات:</strong><br>
        {{ $fuelRequest->notes }}
    </div>
    @endif

    <!-- توقيع -->
    <div class="signature">
        <div>توقيع المستلم</div>
        <div>توقيع منفذ الصرف</div>
        <div>ختم الشركة</div>
    </div>

    <!-- Footer -->
    <div class="footer">
        {{ config('app.company_name') }} - جميع الحقوق محفوظة
    </div>

    <!-- Buttons -->
    <div class="no-print" style="text-align:center; margin-top:20px;">
        <button onclick="window.print()" class="btn btn-primary">طباعة</button>
        <button onclick="window.close()" class="btn btn-secondary">إغلاق</button>
    </div>

</div>

</body>
</html>