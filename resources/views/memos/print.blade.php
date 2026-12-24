<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة المذكرة - {{ $memo->title }}</title>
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
            max-width: 900px;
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
            margin-bottom: 12px;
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
        
        .print-logo-text .company-name-ar {
            font-size: 11px;
            font-weight: 700;
            color: #1a5276;
        }
        
        .print-logo-text .company-sub {
            font-size: 10px;
            color: #6c7a8a;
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
        
        .print-date-area .memo-number {
            color: #c9a84c;
            font-weight: 700;
            font-size: 12px;
        }

        /* ===== TITLE ===== */
        .print-title-section {
            text-align: center;
            margin: 8px 0 12px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border-right: 4px solid #c9a84c;
            border-left: 4px solid #c9a84c;
        }
        
        .print-title-section .main-title {
            font-size: 17px;
            font-weight: 800;
            color: #0d2840;
        }
        
        .print-title-section .sub-title {
            font-size: 12px;
            color: #1a5276;
            font-weight: 600;
            margin-top: 3px;
        }
        
        .print-status {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 4px;
        }
        
        .print-status.pending { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
        .print-status.completed { background: #d4edda; color: #155724; border: 1px solid #28a745; }

        .print-type-badge {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 700;
            margin-left: 6px;
            color: white;
        }
        .print-type-badge.salary_increase { background: #28a745; }
        .print-type-badge.deduction { background: #dc3545; }
        .print-type-badge.termination { background: #6c757d; }
        .print-type-badge.bonus { background: #ffc107; color: #1a1a1a; }
        .print-type-badge.leave { background: #17a2b8; }
        .print-type-badge.transfer { background: #007bff; }
        .print-type-badge.return_to_work { background: #28a745; }
        .print-type-badge.change_shift { background: #6f42c1; }
        .print-type-badge.overtime { background: #007bff; }

        /* ===== INFO GRID ===== */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 6px;
            margin: 10px 0;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 5px 8px;
            border-radius: 5px;
            border-right: 2px solid #1a3a5c;
        }
        
        .info-card .label {
            font-size: 9px;
            color: #6c7a8a;
            font-weight: 600;
            display: block;
        }
        
        .info-card .value {
            font-size: 11px;
            font-weight: 700;
            color: #0d2840;
        }

        /* ===== SPECIAL DISPLAYS ===== */
        .salary-comparison {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 8px;
            background: #e8f5e9;
            border-radius: 6px;
            margin: 6px 0;
            flex-wrap: wrap;
        }
        
        .salary-comparison .old-salary {
            text-align: center;
            padding: 4px 10px;
            background: #ffcdd2;
            border-radius: 5px;
            min-width: 80px;
        }
        
        .salary-comparison .new-salary {
            text-align: center;
            padding: 4px 10px;
            background: #a5d6a7;
            border-radius: 5px;
            min-width: 80px;
        }
        
        .salary-comparison .arrow {
            font-size: 16px;
            color: #1a3a5c;
        }
        
        .salary-comparison .percentage-badge {
            background: #1a3a5c;
            color: white;
            padding: 3px 10px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 11px;
        }

        .deduction-box {
            background: #f8d7da;
            border-radius: 6px;
            padding: 8px;
            margin: 5px 0;
            border-right: 3px solid #dc3545;
        }
        
        .deduction-box .deduction-value {
            font-size: 15px;
            font-weight: 700;
            color: #721c24;
        }
        
        .deduction-box .deduction-label {
            font-size: 10px;
            color: #721c24;
        }

        .transfer-box {
            background: #e3f2fd;
            border-radius: 6px;
            padding: 8px;
            margin: 5px 0;
            border-right: 3px solid #007bff;
        }
        
        .transfer-box .transfer-label {
            font-size: 10px;
            color: #0d47a1;
        }
        
        .transfer-box .transfer-value {
            font-size: 12px;
            font-weight: 700;
            color: #0d2840;
        }
        
        .transfer-box .transfer-arrow {
            font-size: 16px;
            color: #007bff;
        }

        .termination-warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 6px;
            padding: 10px;
            margin: 8px 0;
        }
        
        .termination-warning .warning-icon {
            font-size: 20px;
        }
        
        .termination-warning .warning-title {
            font-weight: 800;
            color: #856404;
            font-size: 14px;
        }
        
        .termination-warning .warning-text {
            color: #856404;
            font-size: 12px;
            margin-top: 2px;
        }

        .bonus-box {
            background: #fff8e1;
            border-radius: 6px;
            padding: 8px;
            margin: 5px 0;
            border-right: 3px solid #ffc107;
        }
        
        .bonus-box .bonus-amount {
            font-size: 14px;
            font-weight: 700;
            color: #856404;
        }

        /* ===== عرض خاص للعودة للعمل ===== */
        .return-to-work-box {
            background: #e8f5e9;
            border-radius: 6px;
            padding: 8px;
            margin: 5px 0;
            border-right: 3px solid #28a745;
        }
        
        .return-to-work-box .return-icon {
            font-size: 20px;
            color: #28a745;
        }
        
        .return-to-work-box .return-title {
            font-weight: 800;
            color: #1a5e1a;
            font-size: 14px;
        }
        
        .return-to-work-box .return-text {
            color: #1a5e1a;
            font-size: 12px;
            margin-top: 2px;
        }
        
        .return-to-work-box .return-value {
            font-size: 14px;
            font-weight: 700;
            color: #0d2840;
        }
        
        .return-to-work-box .last-project-badge {
            display: inline-block;
            background: #d4edda;
            color: #1a5276;
            font-weight: 700;
            font-size: 13px;
            padding: 3px 14px;
            border-radius: 20px;
            border: 1.5px solid #28a745;
        }
        
        .return-to-work-box .last-project-badge i {
            margin-left: 4px;
            font-size: 12px;
        }

        /* ===== عرض خاص لتغيير الشيفت ===== */
        .shift-change-box {
            background: #f3e8ff;
            border-radius: 6px;
            padding: 12px;
            margin: 5px 0;
            border-right: 3px solid #6f42c1;
        }
        
        .shift-change-box .shift-icon {
            font-size: 20px;
            color: #6f42c1;
        }
        
        .shift-change-box .shift-title {
            font-weight: 800;
            color: #4a1a7a;
            font-size: 14px;
        }
        
        .shift-change-box .shift-text {
            color: #4a1a7a;
            font-size: 12px;
            margin-top: 2px;
        }
        
        .shift-change-box .shift-value {
            font-size: 14px;
            font-weight: 700;
            color: #0d2840;
        }
        
        .shift-change-box .shift-arrow {
            font-size: 20px;
            color: #6f42c1;
            margin: 0 6px;
            font-weight: 700;
        }
        
        .shift-change-box .shift-time {
            font-size: 11px;
            color: #6c7a8a;
            font-weight: 400;
        }

        /* ===== عرض خاص للإضافة (أيام/ساعات) ===== */
        .overtime-box {
            background: #e3f2fd;
            border-radius: 6px;
            padding: 12px;
            margin: 5px 0;
            border-right: 3px solid #007bff;
        }
        
        .overtime-box .overtime-icon {
            font-size: 20px;
            color: #007bff;
        }
        
        .overtime-box .overtime-title {
            font-weight: 800;
            color: #0d47a1;
            font-size: 14px;
        }
        
        .overtime-box .overtime-text {
            color: #0d47a1;
            font-size: 12px;
            margin-top: 2px;
        }
        
        .overtime-box .overtime-value {
            font-size: 14px;
            font-weight: 700;
            color: #0d2840;
        }
        
        .overtime-box .overtime-amount {
            font-size: 16px;
            font-weight: 800;
            color: #1a5e1a;
        }

        /* ===== DATA TABLE ===== */
        .data-section {
            margin: 12px 0;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            overflow: hidden;
        }
        
        .data-section .section-header {
            background: #0d2840;
            color: white;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .data-section .section-header i {
            font-size: 13px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table tr {
            border-bottom: 1px solid #f0f2f5;
        }
        
        .data-table tr:last-child {
            border-bottom: none;
        }
        
        .data-table td {
            padding: 5px 14px;
            vertical-align: top;
        }
        
        .data-table .label-cell {
            width: 140px;
            font-weight: 600;
            color: #6c7a8a;
            font-size: 11px;
            background: #fafbfc;
        }
        
        .data-table .value-cell {
            font-weight: 600;
            color: #0d2840;
            font-size: 11px;
        }

        /* ===== NOTES ===== */
        .notes-section {
            background: #fff8e1;
            border-right: 3px solid #ffc107;
            padding: 8px 12px;
            border-radius: 5px;
            margin: 5px 0;
        }
        
        .notes-section .notes-label {
            font-weight: 700;
            color: #856404;
            font-size: 11px;
        }
        
        .notes-section .notes-text {
            font-size: 11px;
            color: #1a1a1a;
            margin-top: 2px;
        }

        /* ===== SIGNATURES ===== */
        .signatures-section {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
            margin: 12px 0 12px;
            padding-top: 12px;
            border-top: 1px dashed #dee2e6;
        }
        
        .signature-box {
            text-align: center;
        }
        
        .signature-box .signature-line {
            border-top: 1px solid #1a3a5c;
            padding-top: 8px;
            margin-top: 4px;
            min-height: 50px;
        }
        
        .signature-box .signature-label {
            font-weight: 700;
            color: #0d2840;
            font-size: 11px;
        }
        
        .signature-box .signature-name {
            color: #6c7a8a;
            font-size: 10px;
            margin-top: 2px;
        }
        
        .signature-box .signature-name strong {
            color: #0d2840;
        }

        /* ===== FOOTER ===== */
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: #6c7a8a;
            padding-top: 10px;
            margin-top: 12px;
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
            .print-title-section { background: #f8f9fa !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .print-status { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .print-type-badge { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .info-card { background: #f8f9fa !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .data-section .section-header { background: #0d2840 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .data-table .label-cell { background: #fafbfc !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .notes-section { background: #fff8e1 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .salary-comparison { background: #e8f5e9 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .termination-warning { background: #fff3cd !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .deduction-box { background: #f8d7da !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .bonus-box { background: #fff8e1 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .transfer-box { background: #e3f2fd !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .return-to-work-box { background: #e8f5e9 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .shift-change-box { background: #f3e8ff !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .overtime-box { background: #e3f2fd !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .signature-box .signature-line { border-top-color: #1a3a5c !important; }
        }
        
        @page { margin: 0.5cm; size: A4 portrait; }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- ===== أزرار الطباعة ===== -->
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-print">
                🖨️ طباعة المذكرة
            </button>
            <a href="{{ route('memos.index') }}" class="btn btn-back">
                ↩️ رجوع
            </a>
        </div>

        @php
            $typeLabels = [
                'salary_increase' => 'طلب زيادة راتب',
                'deduction' => 'خصم',
                'termination' => 'إنهاء خدمة',
                'bonus' => 'مكافأة',
                'leave' => 'إجازة سنوية',
                'transfer' => 'نقل موظف',
                'return_to_work' => 'طلب العودة للعمل',
                'change_shift' => 'طلب تغيير الشيفت',
                'overtime' => 'طلب إضافة أيام/ساعات',
            ];
            
            $statusLabels = [
                'pending' => '⏳ قيد الانتظار',
                'completed' => '✅ تم الاستلام',
            ];
            
            $fieldLabels = [
                'current_salary' => 'الراتب الحالي',
                'requested_salary' => 'الراتب المطلوب',
                'reason' => 'السبب',
                'effective_date' => 'تاريخ التفعيل',
                'amount' => 'المبلغ',
                'percentage' => 'نسبة الخصم',
                'deduction_date' => 'تاريخ الخصم',
                'termination_type' => 'نوع الإنهاء',
                'last_working_date' => 'آخر يوم عمل',
                'termination_reason' => 'سبب الإنهاء',
                'bonus_type' => 'نوع المكافأة',
                'bonus_date' => 'تاريخ المكافأة',
                'leave_type' => 'نوع الإجازة',
                'start_date' => 'تاريخ البداية',
                'end_date' => 'تاريخ النهاية',
                'total_days' => 'عدد الأيام',
                'leave_reason' => 'سبب الإجازة',
                'transfer_type' => 'نوع النقل',
                'transfer_reason' => 'سبب النقل',
                'handover_person' => 'شخص تسليم العهدة',
                'handover_position' => 'منصب الشخص',
                'items_handover' => 'الأشياء المسلمة',
                'exit_interview' => 'مقابلة الخروج',
                'return_date' => 'تاريخ العودة للعمل',
                'return_reason' => 'سبب العودة للعمل',
                'employee_status' => 'حالة الموظف الحالية',
                'previous_status' => 'الحالة السابقة',
                'requested_by' => 'طلب بواسطة',
                'last_project_name' => 'آخر مشروع',
                'old_salary' => 'الراتب القديم',
                'new_salary' => 'الراتب الجديد',
                'salary_increase_percentage' => 'نسبة الزيادة',
                'current_shift_id' => 'معرف الشيفت الحالي',
                'new_shift_id' => 'معرف الشيفت الجديد',
                'current_shift_name' => 'الشيفت الحالي',
                'new_shift_name' => 'الشيفت الجديد',
                'current_shift_time' => 'وقت الشيفت الحالي',
                'new_shift_time' => 'وقت الشيفت الجديد',
                'shift_reason' => 'سبب تغيير الشيفت',
                'salary' => 'الراتب الأساسي',
                'days' => 'عدد الأيام الإضافية',
                'hours' => 'عدد الساعات الإضافية',
                'hours_type' => 'نوع الساعة',
                'daily_rate' => 'قيمة اليوم الواحد',
                'hourly_rate' => 'قيمة الساعة',
                'total_amount' => 'إجمالي قيمة الإضافة',
                'overtime_reason' => 'سبب الإضافة',
                'overtime_type' => 'نوع الإضافة',
            ];
            
            $deductionTypes = [
                'amount' => 'مبلغ ثابت',
                'half_day' => 'نصف يوم',
                'one_day' => 'يوم كامل',
                'two_days' => 'يومين',
                'three_days' => 'ثلاثة أيام',
                'salary_deduction' => 'خصم من الراتب',
                'penalty' => 'غرامة',
                'advance_deduction' => 'خصم سلفة',
            ];
            
            $terminationTypes = [
                'resignation' => 'استقالة',
                'termination' => 'إنهاء تعاقد',
                'retirement' => 'تقاعد',
                'death' => 'وفاة',
            ];
            
            $bonusTypes = [
                'performance' => 'مكافأة أداء',
                'special' => 'مكافأة خاصة',
                'project_completion' => 'إنجاز مشروع',
                'annual' => 'مكافأة سنوية',
            ];
            
            $leaveTypes = [
                'annual' => 'إجازة سنوية',
                'sick' => 'إجازة مرضية',
                'emergency' => 'إجازة طارئة',
                'maternity' => 'إجازة أمومة',
                'unpaid' => 'إجازة بدون راتب',
            ];
            
            $transferTypes = [
                'department' => 'نقل قسم',
                'project' => 'نقل مشروع',
            ];
            
            $hoursTypeLabels = [
                '1' => '١ ساعة',
                '1.5' => '١ ساعة ونصف',
                '2' => '٢ ساعة',
            ];
            
            function hasValue($value) {
                return !is_null($value) && $value !== '' && $value !== '-' && $value !== 'null';
            }
            
            function formatValue($value, $key, $currency) {
                if (!hasValue($value)) return null;
                
                if (strpos($key, 'date') !== false && $value) {
                    return date('d/m/Y', strtotime($value));
                }
                if (($key === 'amount' || $key === 'current_salary' || $key === 'requested_salary' || $key === 'old_salary' || $key === 'new_salary' || $key === 'total_amount' || $key === 'salary' || $key === 'daily_rate' || $key === 'hourly_rate') && is_numeric($value)) {
                    return number_format($value, 2) . ' ' . $currency;
                }
                if (($key === 'percentage' || $key === 'salary_increase_percentage') && is_numeric($value)) {
                    return number_format($value, 2) . '%';
                }
                if (is_array($value)) {
                    return json_encode($value, JSON_UNESCAPED_UNICODE);
                }
                return $value;
            }
            
            $currency = $memo->data['currency'] ?? $memo->employee->currency ?? 'د.ل';
            if ($currency === 'LYD') $currency = 'د.ل';
            if ($currency === 'USD') $currency = '$';
            
            $increasePercentage = null;
            if ($memo->memo_type === 'salary_increase') {
                $currentSalary = $memo->data['current_salary'] ?? 0;
                $requestedSalary = $memo->data['requested_salary'] ?? 0;
                if ($currentSalary > 0 && $requestedSalary > 0) {
                    $increasePercentage = (($requestedSalary - $currentSalary) / $currentSalary) * 100;
                }
            }
            
            $lastProjectName = '-';
            $lastProjectId = null;
            if ($memo->memo_type === 'return_to_work') {
                $lastProjectName = $memo->data['last_project_name'] ?? $memo->employee->project->name ?? '-';
                $lastProjectId = $memo->data['last_project_id'] ?? $memo->employee->project_id ?? null;
                
                if ($lastProjectId && $lastProjectName === '-') {
                    $project = \App\Models\Project::find($lastProjectId);
                    $lastProjectName = $project ? $project->name : '-';
                }
            }
            
            $excludeFields = [
                'currency', 'deduction_value', 'deduction_type',
                'increase_percentage', 'from_project_name', 'to_project_name',
                'from_department_name', 'to_department_name', 'from_project_id',
                'to_project_id', 'from_department_id', 'to_department_id',
                'recommended_by', 'additional_notes', 'performance_rating',
                'recurring_months', 'is_recurring', 'bonus_type', 'transfer_type',
                'termination_type', 'leave_type', 'deduction_type', 'deduction_value',
                'previous_status', 'requested_by', 'last_project_name', 'last_project_id',
                'old_salary', 'new_salary', 'salary_increase_percentage',
                'current_shift_id', 'new_shift_id',
                'salary', 'days', 'hours', 'hours_type', 'daily_rate', 'hourly_rate', 'total_amount', 'overtime_reason', 'overtime_type',
            ];
            
            $specialFields = [
                'current_salary', 'requested_salary', 'increase_percentage',
                'amount', 'percentage', 'deduction_value',
                'from_project_name', 'to_project_name',
                'from_department_name', 'to_department_name',
                'return_date', 'return_reason', 'employee_status',
                'current_shift_name', 'new_shift_name', 'current_shift_time', 'new_shift_time', 'shift_reason',
            ];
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
            <div class="print-date-area">
                <div><strong>التاريخ:</strong> {{ date('Y/m/d') }}</div>
                <div><strong>الرقم:</strong> <span class="memo-number">MEMO-{{ date('Y') }}-{{ str_pad($memo->id, 4, '0', STR_PAD_LEFT) }}</span></div>
            </div>
        </div>

        <!-- ===== TITLE مع الرقم الوظيفي بجوار العنوان ===== -->
        <div class="print-title-section">
            <div class="main-title">
                {{ $memo->title }}
                @php
                    $empId = $memo->employee->id ?? null;
                    if ($empId) {
                        $empCode = 'EMP-' . $empId;
                        echo ' <span style="color: #1a5276; font-size: 14px; font-weight: 700;">(' . $empCode . ')</span>';
                    }
                @endphp
            </div>
            <div class="sub-title">
                <span class="print-type-badge {{ $memo->memo_type }}">
                    {{ $typeLabels[$memo->memo_type] ?? $memo->memo_type }}
                </span>
                <span class="print-status {{ $memo->status }}">
                    {{ $statusLabels[$memo->status] ?? $memo->status }}
                </span>
            </div>
        </div>

        <!-- ===== INFO GRID ===== -->
        <div class="info-grid">
            <div class="info-card">
                <span class="label">👤 الموظف</span>
                <div class="value">{{ $memo->employee->name ?? '-' }}</div>
            </div>
            <div class="info-card">
                <span class="label">💼 المسمى الوظيفي</span>
                <div class="value">{{ $memo->employee->job_title ?? '-' }}</div>
            </div>
            <div class="info-card">
                <span class="label">🏢 المشروع</span>
                <div class="value">{{ $memo->project->name ?? '-' }}</div>
            </div>
            <div class="info-card">
                <span class="label">📅 تاريخ الإنشاء</span>
                <div class="value">{{ $memo->created_at->format('d/m/Y h:i A') }}</div>
            </div>
            <div class="info-card">
                <span class="label">📝 الحالة</span>
                <div class="value">{{ $statusLabels[$memo->status] ?? $memo->status }}</div>
            </div>
            <div class="info-card">
                <span class="label">🆔 رقم المذكرة</span>
                <div class="value">MEMO-{{ date('Y') }}-{{ str_pad($memo->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            @if($memo->approved_by)
                <div class="info-card">
                    <span class="label">✅ تم الاستلام بواسطة</span>
                    <div class="value">{{ $memo->approver->name ?? '-' }}</div>
                </div>
                <div class="info-card">
                    <span class="label">📅 تاريخ الاستلام</span>
                    <div class="value">{{ $memo->approved_at ? $memo->approved_at->format('d/m/Y h:i A') : '-' }}</div>
                </div>
            @endif
            @if($memo->memo_type === 'return_to_work')
                @php
                    $oldSalary = $memo->data['old_salary'] ?? 0;
                    $newSalary = $memo->data['new_salary'] ?? 0;
                    $currency = $memo->data['currency'] ?? 'LYD';
                    if ($currency === 'LYD') $currency = 'د.ل';
                    if ($currency === 'USD') $currency = '$';
                @endphp
                <div class="info-card" style="border-right-color: #dc3545; background: #fde8ea;">
                    <span class="label">💰 الراتب القديم</span>
                    <div class="value" style="color: #721c24;">{{ number_format($oldSalary, 2) }} {{ $currency }}</div>
                </div>
                <div class="info-card" style="border-right-color: #28a745; background: #e6f9ed;">
                    <span class="label">💰 الراتب الجديد</span>
                    <div class="value" style="color: #1a5e1a;">{{ number_format($newSalary, 2) }} {{ $currency }}</div>
                </div>
                <div class="info-card" style="border-right-color: #ffc107; background: #fff8e1;">
                    <span class="label">📈 نسبة الزيادة</span>
                    <div class="value" style="color: #856404;">
                        @php
                            $oldSal = $memo->data['old_salary'] ?? 0;
                            $newSal = $memo->data['new_salary'] ?? 0;
                            $percentage = $oldSal > 0 ? round((($newSal - $oldSal) / $oldSal) * 100, 2) : 0;
                        @endphp
                        {{ $percentage > 0 ? '↑ ' : '' }}{{ number_format($percentage, 2) }}%
                    </div>
                </div>
            @endif
        </div>

        <!-- ===== عرض خاص لزيادة الراتب ===== -->
        @if($memo->memo_type === 'salary_increase' && $increasePercentage !== null)
            <div class="salary-comparison">
                <div class="old-salary">
                    <div style="font-size:10px;color:#721c24;">الراتب الحالي</div>
                    <div style="font-size:15px;font-weight:800;color:#721c24;">{{ number_format($memo->data['current_salary'] ?? 0, 2) }} {{ $currency }}</div>
                </div>
                <div class="arrow">➡️</div>
                <div class="new-salary">
                    <div style="font-size:10px;color:#1a5e1a;">الراتب الجديد</div>
                    <div style="font-size:15px;font-weight:800;color:#1a5e1a;">{{ number_format($memo->data['requested_salary'] ?? 0, 2) }} {{ $currency }}</div>
                </div>
                <div class="percentage-badge">
                    ↑ {{ number_format($increasePercentage, 2) }}%
                </div>
            </div>
        @endif

        <!-- ===== عرض خاص للخصم ===== -->
        @if($memo->memo_type === 'deduction')
            @php
                $deductionValue = $memo->data['deduction_value'] ?? 0;
                $deductionType = $memo->data['deduction_type'] ?? 'amount';
                $percentage = $memo->data['percentage'] ?? 0;
                $salary = $memo->employee->base_salary ?? 0;
                $deductionTypeLabel = $deductionTypes[$deductionType] ?? $deductionType;
            @endphp
            <div class="deduction-box">
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:8px;">
                    <div>
                        <div class="deduction-label">نوع الخصم</div>
                        <div style="font-weight:700;color:#721c24;font-size:13px;">{{ $deductionTypeLabel }}</div>
                    </div>
                    <div>
                        <div class="deduction-label">قيمة الخصم</div>
                        <div class="deduction-value">{{ number_format($deductionValue, 2) }} {{ $currency }}</div>
                    </div>
                    <div>
                        <div class="deduction-label">نسبة الخصم</div>
                        <div style="font-size:14px;font-weight:800;color:#721c24;">{{ number_format($percentage, 2) }}%</div>
                    </div>
                </div>
                <div style="margin-top:5px;padding-top:5px;border-top:1px dashed #f5c6cb;">
                    <div style="display:flex;justify-content:space-between;font-size:11px;color:#721c24;flex-wrap:wrap;gap:6px;">
                        <span>الراتب الحالي: {{ number_format($salary, 2) }} {{ $currency }}</span>
                        <span>المبلغ المخصوم: {{ number_format($deductionValue, 2) }} {{ $currency }}</span>
                        <span>الراتب بعد الخصم: {{ number_format($salary - $deductionValue, 2) }} {{ $currency }}</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- ===== عرض خاص للمكافأة ===== -->
        @if($memo->memo_type === 'bonus')
            @php
                $bonusType = $memo->data['bonus_type'] ?? 'performance';
                $amount = $memo->data['amount'] ?? 0;
                $bonusTypeLabel = $bonusTypes[$bonusType] ?? $bonusType;
            @endphp
            <div class="bonus-box">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <div>
                        <div style="font-size:10px;color:#856404;">نوع المكافأة</div>
                        <div style="font-size:13px;font-weight:700;color:#856404;">{{ $bonusTypeLabel }}</div>
                    </div>
                    <div style="text-align:left;">
                        <div style="font-size:10px;color:#856404;">المبلغ</div>
                        <div class="bonus-amount">{{ number_format($amount, 2) }} {{ $currency }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- ===== عرض خاص للنقل ===== -->
        @if($memo->memo_type === 'transfer')
            @php
                $transferType = $memo->data['transfer_type'] ?? 'department';
                $transferTypeLabel = $transferTypes[$transferType] ?? $transferType;
            @endphp
            <div class="transfer-box">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                    <div>
                        <div class="transfer-label">نوع النقل</div>
                        <div class="transfer-value">{{ $transferTypeLabel }}</div>
                    </div>
                    
                    @if($transferType === 'department')
                        <div>
                            <div class="transfer-label">القسم الحالي</div>
                            <div class="transfer-value">{{ $memo->data['from_department_name'] ?? '-' }}</div>
                        </div>
                        <div class="transfer-arrow">➡️</div>
                        <div>
                            <div class="transfer-label">القسم الجديد</div>
                            <div class="transfer-value">
                                @php
                                    $toDeptId = $memo->data['to_department_id'] ?? null;
                                    $toDeptName = $memo->data['to_department_name'] ?? null;
                                    if ($toDeptId && !$toDeptName) {
                                        $dept = \App\Models\Department::find($toDeptId);
                                        $toDeptName = $dept ? $dept->name : '-';
                                    }
                                @endphp
                                {{ $toDeptName ?? '-' }}
                            </div>
                        </div>
                    @else
                        <div>
                            <div class="transfer-label">المشروع الحالي</div>
                            <div class="transfer-value">{{ $memo->data['from_project_name'] ?? '-' }}</div>
                        </div>
                        <div class="transfer-arrow">➡️</div>
                        <div>
                            <div class="transfer-label">المشروع الجديد</div>
                            <div class="transfer-value">
                                @php
                                    $toProjId = $memo->data['to_project_id'] ?? null;
                                    $toProjName = $memo->data['to_project_name'] ?? null;
                                    if ($toProjId && !$toProjName) {
                                        $proj = \App\Models\Project::find($toProjId);
                                        $toProjName = $proj ? $proj->name : '-';
                                    }
                                @endphp
                                {{ $toProjName ?? '-' }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- ===== عرض خاص لإنهاء الخدمة ===== -->
        @if($memo->memo_type === 'termination')
            @php
                $termType = $memo->data['termination_type'] ?? 'resignation';
                $termTypeLabel = $terminationTypes[$termType] ?? $termType;
            @endphp
            <div style="background:#e9ecef; border-radius:6px; padding:8px; margin:5px 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                    <div>
                        <div style="font-size:10px; color:#6c7a8a;">نوع الإنهاء</div>
                        <div style="font-size:13px; font-weight:700; color:#0d2840;">{{ $termTypeLabel }}</div>
                    </div>
                    <div style="text-align:left;">
                        <div style="font-size:10px; color:#6c7a8a;">آخر يوم عمل</div>
                        <div style="font-size:13px; font-weight:700; color:#0d2840;">
                            {{ isset($memo->data['last_working_date']) ? date('d/m/Y', strtotime($memo->data['last_working_date'])) : '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="termination-warning">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <div class="warning-icon">⚠️</div>
                    <div>
                        <div class="warning-title">تنبيه هام</div>
                        <div class="warning-text">
                            يجب التأكد من استلام جميع العهد والممتلكات الموكلة للموظف قبل إخلاء الطرف، 
                            والتوقيع على محضر التسليم النهائي.
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- ===== عرض خاص للعودة للعمل ===== -->
        @if($memo->memo_type === 'return_to_work')
            @php
                $returnDate = $memo->data['return_date'] ?? now()->format('Y-m-d');
                $returnReason = $memo->data['return_reason'] ?? '';
                $employeeStatus = $memo->data['employee_status'] ?? 'غير نشط';
                $oldSalary = $memo->data['old_salary'] ?? 0;
                $newSalary = $memo->data['new_salary'] ?? 0;
                $salaryIncreasePercentage = $memo->data['salary_increase_percentage'] ?? 0;
                $currency = $memo->data['currency'] ?? 'LYD';
                if ($currency === 'LYD') $currency = 'د.ل';
                if ($currency === 'USD') $currency = '$';
                
                $lastProjectName = $memo->data['last_project_name'] ?? $memo->employee->project->name ?? '-';
                $lastProjectId = $memo->data['last_project_id'] ?? $memo->employee->project_id ?? null;
                
                if ($lastProjectId && $lastProjectName === '-') {
                    $project = \App\Models\Project::find($lastProjectId);
                    $lastProjectName = $project ? $project->name : '-';
                }
            @endphp
            <div class="return-to-work-box">
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div class="return-icon">🔄</div>
                    <div style="flex:1;">
                        <div class="return-title">طلب العودة للعمل</div>
                        
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:8px; margin-top:6px;">
                            <div>
                                <span style="font-size:10px;color:#1a5e1a;">📅 تاريخ العودة:</span>
                                <div class="return-value">{{ date('d/m/Y', strtotime($returnDate)) }}</div>
                            </div>
                            <div>
                                <span style="font-size:10px;color:#1a5e1a;">🏢 آخر مشروع:</span>
                                <div style="font-size:14px;font-weight:700;color:#1a5276;background:#d4edda;padding:4px 14px;border-radius:20px;border:1.5px solid #28a745;display:inline-block;margin-top:2px;">
                                    📁 {{ $lastProjectName }}
                                </div>
                            </div>
                            <div>
                                <span style="font-size:10px;color:#1a5e1a;">📊 الحالة:</span>
                                <div style="font-size:13px;font-weight:700;margin-top:2px;">
                                    <span style="color:#dc3545;">{{ $employeeStatus }}</span>
                                    <span style="font-size:14px;color:#1a5e1a;"> ➜ </span>
                                    <span style="color:#28a745;">نشط</span>
                                </div>
                            </div>
                            <div>
                                <span style="font-size:10px;color:#1a5e1a;">💰 نسبة الزيادة:</span>
                                <div style="font-size:14px;font-weight:800;color:#1a5276;background:#fff8e1;padding:4px 14px;border-radius:20px;border:1.5px solid #ffc107;display:inline-block;margin-top:2px;">
                                    ↑ {{ number_format($salaryIncreasePercentage, 2) }}%
                                </div>
                            </div>
                        </div>
                        
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:6px; padding-top:6px; border-top:1px dashed #a5d6a7;">
                            <div style="background:#ffcdd2; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#721c24;">💰 الراتب القديم</span>
                                <div style="font-size:15px;font-weight:800;color:#721c24;">{{ number_format($oldSalary, 2) }} {{ $currency }}</div>
                            </div>
                            <div style="background:#a5d6a7; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#1a5e1a;">💰 الراتب الجديد</span>
                                <div style="font-size:15px;font-weight:800;color:#1a5e1a;">{{ number_format($newSalary, 2) }} {{ $currency }}</div>
                            </div>
                        </div>
                        
                        @if($returnReason)
                            <div class="return-text" style="margin-top:6px;padding-top:6px;border-top:1px dashed #a5d6a7;">
                                <span style="font-weight:700;">📝 سبب العودة:</span> {{ $returnReason }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- ===== عرض خاص لتغيير الشيفت ===== -->
        @if($memo->memo_type === 'change_shift')
            @php
                $currentShiftName = $memo->data['current_shift_name'] ?? $memo->data['current_shift'] ?? '';
                $newShiftName = $memo->data['new_shift_name'] ?? $memo->data['new_shift'] ?? '';
                $currentShiftTime = $memo->data['current_shift_time'] ?? '';
                $newShiftTime = $memo->data['new_shift_time'] ?? '';
                $shiftReason = $memo->data['shift_reason'] ?? '';
                $effectiveDate = $memo->data['effective_date'] ?? now()->format('Y-m-d');
            @endphp
            <div class="shift-change-box">
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div class="shift-icon">🕐</div>
                    <div style="flex:1;">
                        <div class="shift-title">طلب تغيير الشيفت</div>
                        
                        <div style="display:grid; grid-template-columns:1fr auto 1fr auto; gap:8px; margin-top:6px; align-items:center; flex-wrap:wrap;">
                            <div style="background:#e9d5ff; border-radius:6px; padding:8px 14px; text-align:center; border:1px solid #d8b4fe;">
                                <span style="font-size:10px;color:#4a1a7a;">🕐 الشيفت الحالي</span>
                                <div style="font-size:14px;font-weight:800;color:#4a1a7a;">{{ $currentShiftName }}</div>
                                @if($currentShiftTime)
                                    <div style="font-size:11px;color:#4a1a7a;font-weight:400;">{{ $currentShiftTime }}</div>
                                @endif
                            </div>
                            <div class="shift-arrow" style="font-size:22px;color:#6f42c1;font-weight:700;">➡️</div>
                            <div style="background:#d4edda; border-radius:6px; padding:8px 14px; text-align:center; border:1px solid #28a745;">
                                <span style="font-size:10px;color:#1a5e1a;">🕐 الشيفت الجديد</span>
                                <div style="font-size:14px;font-weight:800;color:#1a5e1a;">{{ $newShiftName }}</div>
                                @if($newShiftTime)
                                    <div style="font-size:11px;color:#1a5e1a;font-weight:400;">{{ $newShiftTime }}</div>
                                @endif
                            </div>
                            <div>
                                <span style="font-size:10px;color:#4a1a7a;">📅 تاريخ التفعيل:</span>
                                <div style="font-size:13px;font-weight:700;color:#0d2840;">{{ date('d/m/Y', strtotime($effectiveDate)) }}</div>
                            </div>
                        </div>
                        
                        @if($shiftReason)
                            <div class="shift-text" style="margin-top:8px;padding-top:8px;border-top:1px dashed #d8b4fe;">
                                <span style="font-weight:700;">📝 سبب تغيير الشيفت:</span> {{ $shiftReason }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- ===== عرض خاص للإضافة (أيام/ساعات) ===== -->
        @if($memo->memo_type === 'overtime')
            @php
                $overtimeType = $memo->data['overtime_type'] ?? 'days';
                $days = $memo->data['days'] ?? null;
                $hours = $memo->data['hours'] ?? null;
                $hoursType = $memo->data['hours_type'] ?? 1;
                $totalAmount = $memo->data['total_amount'] ?? 0;
                $salary = $memo->data['salary'] ?? 0;
                $dailyRate = $memo->data['daily_rate'] ?? 0;
                $hourlyRate = $memo->data['hourly_rate'] ?? 0;
                $reason = $memo->data['overtime_reason'] ?? '';
                $effectiveDate = $memo->data['effective_date'] ?? now()->format('Y-m-d');
                $currency = $memo->data['currency'] ?? 'LYD';
                if ($currency === 'LYD') $currency = 'د.ل';
                if ($currency === 'USD') $currency = '$';
                
                $hoursTypeLabel = $hoursTypeLabels[(string)$hoursType] ?? '١ ساعة';
                
                $typeLabel = $overtimeType === 'days' ? 'أيام إضافية' : 'ساعات إضافية';
                $countValue = $overtimeType === 'days' ? $days : $hours;
                $countLabel = $overtimeType === 'days' ? 'يوم' : 'ساعة';
                if ($countValue > 1) {
                    $countLabel = $overtimeType === 'days' ? 'أيام' : 'ساعات';
                }
                $countDisplay = $countValue . ' ' . $countLabel;
                if ($overtimeType === 'hours' && $hoursType != 1) {
                    $countDisplay .= ' (' . $hoursTypeLabel . ')';
                }
            @endphp
            <div class="overtime-box">
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div class="overtime-icon">⏱️</div>
                    <div style="flex:1;">
                        <div class="overtime-title">طلب إضافة {{ $overtimeType === 'days' ? 'أيام' : 'ساعات' }}</div>
                        
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:8px; margin-top:6px;">
                            <div style="background:#bbdefb; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#0d47a1;">📊 نوع الإضافة</span>
                                <div style="font-size:14px;font-weight:700;color:#0d2840;">{{ $typeLabel }}</div>
                            </div>
                            <div style="background:#bbdefb; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#0d47a1;">📊 الكمية</span>
                                <div style="font-size:14px;font-weight:700;color:#0d2840;">{{ $countDisplay }}</div>
                            </div>
                            <div style="background:#bbdefb; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#0d47a1;">💰 قيمة {{ $overtimeType === 'days' ? 'اليوم' : 'الساعة' }}</span>
                                <div style="font-size:14px;font-weight:700;color:#0d2840;">{{ number_format($overtimeType === 'days' ? $dailyRate : $hourlyRate, 2) }} {{ $currency }}</div>
                            </div>
                            <div style="background:#a5d6a7; border-radius:6px; padding:4px 12px; text-align:center; border:1px solid #28a745;">
                                <span style="font-size:10px;color:#1a5e1a;">💰 إجمالي الإضافة</span>
                                <div class="overtime-amount">{{ number_format($totalAmount, 2) }} {{ $currency }}</div>
                            </div>
                        </div>
                        
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:8px; margin-top:6px; padding-top:6px; border-top:1px dashed #90caf9;">
                            <div style="background:#e3f2fd; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#0d47a1;">💰 الراتب الأساسي</span>
                                <div style="font-size:14px;font-weight:700;color:#0d2840;">{{ number_format($salary, 2) }} {{ $currency }}</div>
                            </div>
                            <div style="background:#e3f2fd; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#0d47a1;">📊 قيمة اليوم</span>
                                <div style="font-size:14px;font-weight:700;color:#0d2840;">{{ number_format($dailyRate, 2) }} {{ $currency }}</div>
                            </div>
                            <div style="background:#e3f2fd; border-radius:6px; padding:4px 12px; text-align:center;">
                                <span style="font-size:10px;color:#0d47a1;">📊 قيمة الساعة</span>
                                <div style="font-size:14px;font-weight:700;color:#0d2840;">{{ number_format($hourlyRate, 2) }} {{ $currency }}</div>
                            </div>
                        </div>
                        
                        @if($reason)
                            <div class="overtime-text" style="margin-top:6px;padding-top:6px;border-top:1px dashed #90caf9;">
                                <span style="font-weight:700;">📝 سبب الإضافة:</span> {{ $reason }}
                            </div>
                        @endif
                        @if($effectiveDate)
                            <div style="margin-top:4px;font-size:11px;color:#6c7a8a;">
                                📅 تاريخ الإضافة: {{ date('d/m/Y', strtotime($effectiveDate)) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- ===== DATA TABLE ===== -->
        <div class="data-section">
            <div class="section-header">
                <i class="fas fa-file-alt"></i>
                بيانات المذكرة
            </div>
            <table class="data-table">
                <tbody>
                    @foreach($memo->data as $key => $value)
                        @php
                            if (in_array($key, $excludeFields)) continue;
                            if (in_array($key, $specialFields)) continue;
                            if (!hasValue($value)) continue;
                            
                            $label = $fieldLabels[$key] ?? str_replace('_', ' ', ucfirst($key));
                            $formattedValue = formatValue($value, $key, $currency);
                            if ($formattedValue === null) continue;
                        @endphp
                        <tr>
                            <td class="label-cell">{{ $label }}</td>
                            <td class="value-cell">{{ $formattedValue }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- ===== NOTES ===== -->
        @if(hasValue($memo->notes))
            <div class="notes-section">
                <div class="notes-label">📝 ملاحظات</div>
                <div class="notes-text">{{ $memo->notes }}</div>
            </div>
        @endif

        <!-- ===== SIGNATURES ===== -->
        <div class="signatures-section">
            <div class="signature-box">
                <div class="signature-line">
                    <div class="signature-label">✍️ توقيع الشؤون الإدارية</div>
                    <div class="signature-name">الاسم: <strong>{{ $memo->creator->name ?? '...............' }}</strong></div>
                    <div class="signature-name" style="font-size:9px;color:#adb5bd;">التاريخ: {{ date('d/m/Y') }}</div>
                </div>
            </div>
           
            <div class="signature-box">
                <div class="signature-line">
                    <div class="signature-label">✍️ توقيع مدير المشروع</div>
                    <div class="signature-name">الاسم: <strong>................</strong></div>
                    <div class="signature-name" style="font-size:9px;color:#adb5bd;">التاريخ: ________</div>
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    <div class="signature-label">✍️ توقيع مدير إدارات الشؤون الإدارية</div>
                    <div class="signature-name">الاسم: <strong>................</strong></div>
                    <div class="signature-name" style="font-size:9px;color:#adb5bd;">التاريخ: ________</div>
                </div>
            </div>
        </div>

        <!-- ===== FOOTER ===== -->
        <div class="footer-note">
            <div class="official-text">📌 هذه المذكرة معتمدة وتعتبر سنداً رسمياً</div>
            <div class="print-time">تم الطباعة بتاريخ: {{ date('Y/m/d h:i A') }}</div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>