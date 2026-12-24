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
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f0f2f5;
            padding: 30px;
        }
        
        .report-container {
            max-width: 1300px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        /* الهيدر */
        .report-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 25px 35px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 5px solid #f39c12;
        }
        
        .company-logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-placeholder {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.15);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .company-name-ar {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .company-name-en {
            font-size: 16px;
            opacity: 0.8;
            letter-spacing: 1px;
        }
        
        .report-title {
            text-align: left;
        }
        
        .report-title h1 {
            font-size: 32px;
            margin-bottom: 5px;
            color: #f39c12;
        }
        
        .report-title p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .report-badge {
            background: #f39c12;
            color: #1e3c72;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
            display: inline-block;
        }
        
        /* معلومات التقرير */
        .info-section {
            background: #f8fafc;
            padding: 25px 35px;
            border-bottom: 1px solid #e2e8f0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            border: 1px solid #e2e8f0;
        }
        
        .info-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .info-value {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
        }
        
        .info-value small {
            font-size: 13px;
            font-weight: normal;
            color: #64748b;
            margin-right: 5px;
        }
        
        /* ملخص الصرف */
        .summary-cards {
            padding: 25px 35px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .summary-card.cash {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        }
        
        .summary-card.bank {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
        }
        
        .summary-icon {
            position: absolute;
            left: 20px;
            top: 20px;
            font-size: 50px;
            opacity: 0.2;
        }
        
        .summary-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .summary-value {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .summary-sub {
            font-size: 14px;
            opacity: 0.8;
        }
        
        /* توقيعات */
        .signatures {
            padding: 30px 35px;
            display: flex;
            justify-content: space-between;
            border-top: 2px dashed #cbd5e1;
            margin-top: 20px;
        }
        
        .signature-item {
            text-align: center;
            flex: 1;
        }
        
        .signature-line {
            width: 200px;
            height: 1px;
            background: #cbd5e1;
            margin: 15px auto;
        }
        
        .signature-title {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 5px;
        }
        
        .signature-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
        }
        
        .signature-date {
            font-size: 12px;
            color: #94a3b8;
        }
        
        /* جدول البيانات */
        .table-section {
            padding: 0 35px 25px 35px;
        }
        
        .section-title {
            font-size: 20px;
            color: #1e3c72;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #f39c12;
            display: inline-block;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .data-table thead {
            background: #1e3c72;
            color: white;
        }
        
        .data-table th {
            padding: 15px;
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            border: 1px solid #2a5298;
        }
        
        .data-table td {
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            text-align: center;
            font-size: 13px;
        }
        
        .data-table tbody tr:hover {
            background: #f8fafc;
        }
        
        .data-table tfoot {
            background: #f1f5f9;
            font-weight: bold;
        }
        
        .bank-info-cell {
            font-size: 12px;
            color: #2563eb;
            margin-top: 5px;
            padding: 3px 8px;
            background: #dbeafe;
            border-radius: 20px;
            display: inline-block;
        }
        
        .payment-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .payment-cash {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }
        
        .payment-bank {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .amount-highlight {
            font-weight: bold;
            color: #059669;
        }
        
        /* ختم الشركة */
        .company-stamp {
            text-align: left;
            margin-top: 20px;
            padding: 0 35px 35px 35px;
        }
        
        .stamp-box {
            display: inline-block;
            padding: 15px 30px;
            border: 2px solid #1e3c72;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #1e3c72;
            background: #f8fafc;
        }
        
        /* صفحة الطباعة */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .report-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .no-print {
                display: none;
            }
            
            .summary-card {
                break-inside: avoid;
            }
            
            .data-table {
                break-inside: auto;
            }
            
            tr {
                break-inside: avoid;
            }
        }
        
        /* زر الطباعة */
        .print-button {
            text-align: center;
            padding: 20px;
            background: #f1f5f9;
        }
        
        .btn-print {
            background: #1e3c72;
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid #1e3c72;
        }
        
        .btn-print:hover {
            background: white;
            color: #1e3c72;
        }
    </style>
</head>
<body>
    <div class="report-container">
        {{-- الهيدر مع اللوجو واسم الشركة --}}
        <div class="report-header">
            <div class="company-logo">
                <div class="logo-placeholder">
                    🏢
                </div>
                <div>
                    <div class="company-name-ar">{{ config('app.company_name') }}</div>
                    <div class="company-name-en">{{ config('app.company_name_en') }</div>
                    <div class="report-badge">تقرير معتمد</div>
                </div>
            </div>
            <div class="report-title">
                <h1>📋 تقرير صرف بدل الإعاشة</h1>
                <p>الفترة: <span id="printFromDate"></span> إلى <span id="printToDate"></span></p>
                <p>تاريخ التقرير: <span id="printReportDate"></span></p>
            </div>
        </div>
        
        {{-- معلومات أساسية --}}
        <div class="info-section" id="printInfoSection">
            <div class="info-item">
                <div class="info-label">📌 المشروع</div>
                <div class="info-value" id="printProjectName">-</div>
            </div>
            <div class="info-item">
                <div class="info-label">🏢 القسم</div>
                <div class="info-value" id="printDepartmentName">جميع الأقسام</div>
            </div>
            <div class="info-item">
                <div class="info-label">📅 تاريخ الصرف</div>
                <div class="info-value" id="printPaymentDate">-</div>
            </div>
            <div class="info-item">
                <div class="info-label">👤 تم بواسطة</div>
                <div class="info-value" id="printCreatedBy">-</div>
            </div>
        </div>
        
        {{-- بطاقات ملخص الصرف --}}
        <div class="summary-cards" id="printSummaryCards">
            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div class="summary-label">إجمالي الموظفين</div>
                <div class="summary-value" id="printTotalEmployees">0</div>
                <div class="summary-sub">موظف مستحق</div>
            </div>
            <div class="summary-card cash">
                <div class="summary-icon">💰</div>
                <div class="summary-label">صرف كاش</div>
                <div class="summary-value" id="printCashCount">0</div>
                <div class="summary-sub" id="printCashAmount">0 جنيه</div>
            </div>
            <div class="summary-card bank">
                <div class="summary-icon">🏦</div>
                <div class="summary-label">صرف مصرفي</div>
                <div class="summary-value" id="printBankCount">0</div>
                <div class="summary-sub" id="printBankAmount">0 جنيه</div>
            </div>
        </div>
        
        {{-- جدول التفاصيل --}}
        <div class="table-section">
            <h3 class="section-title">📊 تفاصيل صرف بدل الإعاشة</h3>
            <table class="data-table" id="printTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الموظف</th>
                        <th>القسم</th>
                        <th>عدد الأيام</th>
                        <th>المبلغ</th>
                        <th>طريقة الصرف</th>
                        <th>معلومات البنك</th>
                    </tr>
                </thead>
                <tbody id="printTableBody">
                    <!-- هنا يتم إضافة البيانات ديناميكياً -->
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align: center;">الإجمالي</td>
                        <td id="printFooterTotal">0 جنيه</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        {{-- التوقيعات --}}
        <div class="signatures">
            <div class="signature-item">
                <div class="signature-title">إعداد</div>
                <div class="signature-line"></div>
                <div class="signature-name" id="printPreparedBy">-</div>
                <div class="signature-date" id="printPreparedDate">-</div>
            </div>
            <div class="signature-item">
                <div class="signature-title">مراجعة</div>
                <div class="signature-line"></div>
                <div class="signature-name">مدير الشؤون المالية</div>
                <div class="signature-date">__________________</div>
            </div>
            <div class="signature-item">
                <div class="signature-title">اعتماد</div>
                <div class="signature-line"></div>
                <div class="signature-name">المدير العام</div>
                <div class="signature-date">__________________</div>
            </div>
        </div>
        
        {{-- ختم الشركة --}}
        <div class="company-stamp">
            <div class="stamp-box">
                ختم الشركة
            </div>
        </div>
        
        {{-- زر الطباعة --}}
        <div class="print-button no-print">
            <button class="btn-print" onclick="window.print()">
                🖨️ طباعة التقرير
            </button>
        </div>
    </div>

    <script>
        // جلب البيانات من sessionStorage
        const printData = JSON.parse(sessionStorage.getItem('printPaymentData') || '{}');
        
        if (printData) {
            // تعيين المعلومات الأساسية
            document.getElementById('printFromDate').textContent = printData.from_date || '-';
            document.getElementById('printToDate').textContent = printData.to_date || '-';
            document.getElementById('printReportDate').textContent = new Date().toLocaleDateString('ar-EG');
            document.getElementById('printProjectName').textContent = printData.project_name || '-';
            document.getElementById('printDepartmentName').textContent = printData.department_name || 'جميع الأقسام';
            document.getElementById('printPaymentDate').textContent = printData.payment_date || '-';
            document.getElementById('printCreatedBy').textContent = printData.created_by || '-';
            
            // تعيين إحصائيات الصرف
            document.getElementById('printTotalEmployees').textContent = printData.total_employees || '0';
            document.getElementById('printCashCount').textContent = printData.cash_count || '0';
            document.getElementById('printBankCount').textContent = printData.bank_count || '0';
            document.getElementById('printCashAmount').textContent = (printData.cash_amount || '0') + ' جنيه';
            document.getElementById('printBankAmount').textContent = (printData.bank_amount || '0') + ' جنيه';
            
            // تعيين التوقيعات
            document.getElementById('printPreparedBy').textContent = printData.created_by || '-';
            document.getElementById('printPreparedDate').textContent = new Date().toLocaleDateString('ar-EG');
            
            // بناء جدول البيانات
            let tableBody = '';
            if (printData.employees && printData.employees.length > 0) {
                printData.employees.forEach((emp, index) => {
                    let bankInfo = emp.has_bank_account ? 
                        `<div class="bank-info-cell">${emp.bank_name || ''} - ${emp.account_number || ''}</div>` : 
                        '<div class="bank-info-cell" style="background:#f1f5f9; color:#64748b;">لا يوجد حساب بنكي</div>';
                    
                    let paymentBadge = emp.payment_method === 'cash' ? 
                        '<span class="payment-badge payment-cash">💰 كاش</span>' : 
                        '<span class="payment-badge payment-bank">🏦 مصرفي</span>';
                    
                    tableBody += `
                        <tr>
                            <td>${index + 1}</td>
                            <td style="text-align: right; font-weight: bold;">${emp.employee_name || ''}</td>
                            <td>${emp.department_name || '-'}</td>
                            <td>${emp.total_days || 0}</td>
                            <td class="amount-highlight">${emp.total_amount?.toFixed(2) || 0}</td>
                            <td>${paymentBadge}</td>
                            <td>${bankInfo}</td>
                        </tr>
                    `;
                });
            }
            document.getElementById('printTableBody').innerHTML = tableBody;
            document.getElementById('printFooterTotal').innerHTML = (printData.total_amount || 0) + ' جنيه';
        }
        
        // طباعة تلقائية عند فتح الصفحة
        window.onload = function() {
            // يمكن تفعيل هذا السطر إذا أردت الطباعة التلقائية
            // window.print();
        };
    </script>
</body>
</html>