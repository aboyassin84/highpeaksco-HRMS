<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير صرف بدل الإعاشة</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', 'Tajawal', 'Segoe UI', sans-serif;
        }

        body {
            background: #f0f2f5;
            padding: 5px;
        }

        .report-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
        }

        /* Header Styles */
        .report-header {
            background: linear-gradient(135deg, #0a1f44 0%, #1e3a8a 100%);
            padding: 15px 20px;
            position: relative;
            z-index: 1;
            border-bottom: 3px solid #fbbf24;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-circle {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fbbf24;
        }

        .logo-circle i {
            font-size: 30px;
            color: #fbbf24;
        }

        .company-details h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .company-details h3 {
            font-size: 14px;
            font-weight: 400;
            opacity: 0.9;
            margin-bottom: 2px;
        }

        .company-details p {
            font-size: 11px;
            opacity: 0.8;
        }

        .report-title-section {
            text-align: left;
        }

        .report-title-section h2 {
            font-size: 20px;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .report-number {
            background: rgba(255,255,255,0.15);
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 11px;
            display: inline-block;
        }

        /* Report Info Cards */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-card {
            background: white;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .info-icon {
            width: 30px;
            height: 30px;
            background: #e0f2fe;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .info-icon i {
            font-size: 16px;
            color: #0284c7;
        }

        .info-label {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .info-value {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .info-sub {
            font-size: 10px;
            color: #94a3b8;
        }

        /* Summary Cards */
        .summary-section {
            padding: 15px 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .summary-card {
            border-radius: 12px;
            padding: 15px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .summary-card.total {
            background: linear-gradient(135deg, #2563eb, #1e40af);
        }

        .summary-card.cash {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .summary-card.bank {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .summary-bg-icon {
            position: absolute;
            left: 10px;
            bottom: 10px;
            font-size: 50px;
            opacity: 0.15;
            color: white;
        }

        .summary-title {
            font-size: 13px;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .summary-number {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            line-height: 1;
        }

        .summary-amount {
            font-size: 14px;
            font-weight: 600;
            opacity: 0.95;
        }

        /* Table Styles */
        .table-section {
            padding: 0 15px 15px 15px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .section-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #0a1f44;
            padding-bottom: 5px;
        }

        .section-header h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 40px;
            height: 3px;
            background: #fbbf24;
            border-radius: 2px;
        }

        .table-container {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            background: #f8fafc;
            color: #0f172a;
            font-weight: 600;
            padding: 10px 5px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
        }

        td {
            padding: 8px 5px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .employee-name {
            font-weight: 600;
            color: #0f172a;
            font-size: 12px;
        }

        .bank-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            display: inline-block;
        }

        .bank-details {
            font-size: 9px;
            color: #64748b;
            margin-top: 2px;
        }

        .payment-badge {
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 10px;
            display: inline-block;
        }

        .payment-cash {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .payment-bank {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .amount-cell {
            font-weight: 600;
            color: #0f172a;
            font-size: 12px;
        }

        /* إخفاء التذييل في الطباعة */
        tfoot {
            display: table-footer-group;
        }
        
        @media print {
            tfoot {
                display: none !important;
            }
        }

        /* Signatures Section */
        .signatures-section {
            padding: 15px 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            border-top: 1px dashed #cbd5e1;
            margin: 0 15px 10px;
        }

        .signature-box {
            text-align: center;
        }

        .signature-title {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .signature-line {
            width: 70%;
            height: 1px;
            background: #cbd5e1;
            margin: 8px auto;
        }

        .signature-name {
            font-weight: 600;
            color: #0f172a;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .signature-date {
            font-size: 9px;
            color: #94a3b8;
        }

        /* Footer */
        .report-footer {
            background: #f1f5f9;
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }

        .print-button {
            text-align: center;
            padding: 10px 0;
            background: #f1f5f9;
        }

        .btn-print {
            background: linear-gradient(135deg, #0a1f44, #1e3a8a);
            color: white;
            border: none;
            padding: 8px 30px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
                width: 100%;
                margin: 0;
            }
            
            .report-wrapper {
                max-width: 100%;
                box-shadow: none;
                border-radius: 0;
                margin: 0;
            }
            
            .print-button {
                display: none;
            }
            
            .info-card:hover {
                transform: none;
            }
            
            th {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .summary-card {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .payment-badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            /* زيادة عرض الصفحة في الطباعة */
            @page {
                size: A4 landscape;
                margin: 0.3cm;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="report-wrapper">
        
        <!-- Header -->
        <div class="report-header">
            <div class="header-content">
                <div class="logo-section">
                    <div class="logo-circle">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="company-details">
                        <h1>{{ config('app.company_name') }}</h1>
                        <h3>{{ config('app.company_name_en') }}</h3>
                    </div>
                </div>
                <div class="report-title-section">
                    <h2>كشف صرف بدل الإعاشة</h2>
                    <span class="report-number">تقرير رقم: MA-{{ date('Ymd') }}-{{ rand(100,999) }}</span>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="info-label">المشروع</div>
                <div class="info-value" id="printProject">-</div>
            </div>
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="info-label">القسم</div>
                <div class="info-value" id="printDepartment">جميع الأقسام</div>
            </div>
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="info-label">الفترة</div>
                <div class="info-value" id="printPeriod">-</div>
            </div>
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="info-label">تاريخ التقرير</div>
                <div class="info-value" id="printDate">-</div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-section">
            <div class="summary-card total">
                <div class="summary-bg-icon"><i class="fas fa-users"></i></div>
                <div class="summary-title">
                    <i class="fas fa-users"></i> المستحقين
                </div>
                <div class="summary-number" id="summaryTotalEmployees">0</div>
                <div class="summary-amount"><span id="summaryTotalAmount">0</span> جنيه</div>
            </div>
            <div class="summary-card cash">
                <div class="summary-bg-icon"><i class="fas fa-money-bill-wave"></i></div>
                <div class="summary-title">
                    <i class="fas fa-money-bill-wave"></i> كاش
                </div>
                <div class="summary-number" id="summaryCashCount">0</div>
                <div class="summary-amount"><span id="summaryCashAmount">0</span> جنيه</div>
            </div>
            <div class="summary-card bank">
                <div class="summary-bg-icon"><i class="fas fa-university"></i></div>
                <div class="summary-title">
                    <i class="fas fa-university"></i> مصرفي
                </div>
                <div class="summary-number" id="summaryBankCount">0</div>
                <div class="summary-amount"><span id="summaryBankAmount">0</span> جنيه</div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <div class="section-header">
                <h3>تفاصيل الصرف</h3>
                <span style="background: #e2e8f0; padding: 3px 10px; border-radius: 20px; font-size: 11px;">
                    <i class="fas fa-calendar"></i> إجمالي الأيام: <span id="tableTotalDays">0</span>
                </span>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الموظف</th>
                            <th>القسم</th>
                            <th>الأيام</th>
                            <th>المبلغ</th>
                            <th>طريقة الصرف</th>
                            <th>معلومات البنك</th>
                        </tr>
                    </thead>
                    <tbody id="printTableBody">
                        <!-- البيانات ستضاف هنا -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" style="text-align: center; font-size: 12px; padding: 5px;">
                                <strong>الإجمالي: <span id="footerTotalAmount">0</span> جنيه</strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Signatures -->
        <div class="signatures-section">
            
            <div class="signature-box">
                <div class="signature-title">إعداد</div>
                <div class="signature-line"></div>
                <div class="signature-name">مدير الشؤون الادارية</div>
                <div class="signature-date"id="signatureDate">__________________</div>
            </div>
            <div class="signature-box">
                <div class="signature-title">مراجعة</div>
                <div class="signature-line"></div>
                <div class="signature-name">مدير المشروع</div>
                <div class="signature-date">__________________</div>
            </div>
            <div class="signature-box">
                <div class="signature-title">اعتماد</div>
                <div class="signature-line"></div>
                <div class="signature-name">المدير العام</div>
                <div class="signature-date">__________________</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="report-footer">
            <div><i class="fas fa-file-pdf"></i> معتمد إلكترونياً</div>
            <div><i class="fas fa-code-branch"></i> نظام بدل الإعاشة v2.0</div>
        </div>

        <!-- Print Button -->
        <div class="print-button">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> طباعة التقرير
            </button>
        </div>
    </div>

    <script>
        // استلام البيانات من sessionStorage
        const printData = JSON.parse(sessionStorage.getItem('mealAllowancePrintData') || '{}');
        
        if (printData && printData.employees) {
            // تحديث المعلومات الأساسية
            document.getElementById('printProject').textContent = printData.project_name || 'جميع المشاريع';
            document.getElementById('printDepartment').textContent = printData.department_name || 'جميع الأقسام';
            document.getElementById('printPeriod').textContent = printData.period || '-';
            
            // التاريخ والوقت
            const now = new Date();
            document.getElementById('printDate').textContent = now.toLocaleDateString('ar-EG');
            
            // تحديث بطاقات الملخص
            document.getElementById('summaryTotalEmployees').textContent = printData.total_employees || 0;
            document.getElementById('summaryTotalAmount').textContent = (printData.total_amount || 0).toFixed(2);
            document.getElementById('summaryCashCount').textContent = printData.cash_count || 0;
            document.getElementById('summaryCashAmount').textContent = (printData.cash_amount || 0).toFixed(2);
            document.getElementById('summaryBankCount').textContent = printData.bank_count || 0;
            document.getElementById('summaryBankAmount').textContent = (printData.bank_amount || 0).toFixed(2);
            
            // تحديث إجمالي الجدول
            document.getElementById('tableTotalDays').textContent = printData.total_days || 0;
            document.getElementById('footerTotalAmount').textContent = (printData.total_amount || 0).toFixed(2);
            
            // بناء جدول البيانات
            let tableHtml = '';
            printData.employees.forEach((emp, index) => {
                const bankInfo = emp.has_bank_account 
                    ? `<div class="bank-badge">${emp.bank_name || 'بنك'}</div>
                       <div class="bank-details">${emp.account_number || ''}</div>`
                    : '<div class="bank-badge" style="background:#f1f5f9;color:#64748b;">لا يوجد</div>';
                
                const paymentBadge = emp.payment_method === 'cash'
                    ? '<span class="payment-badge payment-cash">💰 كاش</span>'
                    : '<span class="payment-badge payment-bank">🏦 مصرفي</span>';
                
                tableHtml += `
                    <tr>
                        <td>${index + 1}</td>
                        <td><div class="employee-name">${emp.employee_name || ''}</div></td>
                        <td>${emp.department_name || '-'}</td>
                        <td>${emp.total_days || 0}</td>
                        <td class="amount-cell">${(emp.total_amount || 0).toFixed(2)}</td>
                        <td>${paymentBadge}</td>
                        <td>${bankInfo}</td>
                    </tr>
                `;
            });
            
            document.getElementById('printTableBody').innerHTML = tableHtml;
            document.getElementById('signaturePreparedBy').textContent = printData.prepared_by || 'المدير المالي';
            document.getElementById('signatureDate').textContent = now.toLocaleDateString('ar-EG');
        }
    </script>
</body>
</html>