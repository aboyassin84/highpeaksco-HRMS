{{-- 👇 تفاصيل النقل بين المشاريع - تم إزالتها بالكامل لأننا لم نعد نقسم الراتب --}}

<div class="report-header">
    <h2>{{ config('app.company_name', 'الشركة') }}</h2>
    <h4>تقرير مرتب الموظف - {{ $data['employee_name'] }}</h4>
    <p><strong>الشهر:</strong> {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
</div>

<div class="info-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 10px;">
    <p class="mb-1"><strong>الرقم الوظيفي:</strong> <span class="badge bg-secondary">{{ $data['employee_id'] }}</span></p>
    <p class="mb-1"><strong>الحالة:</strong> <span class="badge {{ $data['is_active'] ? 'bg-success' : 'bg-danger' }}">{{ $data['is_active'] ? 'نشط' : 'غير نشط' }}</span></p>
    <p class="mb-1"><strong>القسم:</strong> {{ $data['department_name'] ?? '-' }}</p>
    <p class="mb-1"><strong>المشروع:</strong> {{ $data['project_name'] ?? '-' }}</p>
    <p class="mb-1"><strong>تاريخ التعيين:</strong> {{ $data['hire_date'] ? \Carbon\Carbon::parse($data['hire_date'])->format('Y-m-d') : '-' }}</p>
    <p class="mb-1"><strong>المرتب الأساسي:</strong> {{ number_format($data['original_base_salary'], 2) }} {{ $data['currency'] }}</p>
</div>

@php $mealRow = \App\Support\MealAllowanceAmounts::fromRow($data); @endphp
<div class="attendance-box" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; align-items: center; margin: 10px 0 15px; padding: 12px; background: #e3f2fd; border-radius: 8px; border: 1px solid #bbdefb;">
    @php $unpaidCount = $data['unpaid_leave_count'] ?? 0; @endphp
    <div class="text-center">
        <strong>✅ {{ $unpaidCount > 0 ? 'أيام مدفوعة:' : 'أيام الحضور:' }}</strong>
        <span class="badge bg-success" style="font-size: 14px;">{{ ($data['actual_working_days'] ?? 0) - $unpaidCount }}</span>
    </div>
    @if($unpaidCount > 0)
        <div class="text-center">
            <strong>🚫 بدون مرتب:</strong>
            <span class="badge bg-warning" style="font-size: 14px; color: #000;">{{ $unpaidCount }}</span>
        </div>
    @endif
    @if(!empty($data['absence_days']) && $data['absence_days'] > 0)
        <div class="text-center">
            <strong>❌ أيام الغياب:</strong>
            <span class="badge bg-danger" style="font-size: 14px;">{{ $data['absence_days'] }}</span>
        </div>
    @endif
    @if(isset($data['on_mission_days']) && $data['on_mission_days'] > 0)
        <div class="text-center">
            <strong>💼 مهمة بالخارج:</strong>
            <span class="badge bg-primary" style="font-size: 14px;">{{ $data['on_mission_days'] }}</span>
        </div>
    @endif
    <div class="text-center">
        <strong>💰 المرتب النهائي:</strong>
        <span class="badge bg-warning" style="font-size: 20px; font-weight: 800; color: #000; padding: 7px 12px; white-space: nowrap;">
            {{ number_format($data['net_salary'], 2) }} {{ $data['currency'] }}
        </span>
        @if($data['currency'] === 'USD' && isset($exchangeRate))
            <br><small style="color: #5d4037;">({{ number_format($data['net_salary'] * $exchangeRate, 2) }} LYD)</small>
        @endif
    </div>
    @if($mealRow['separate'])
        <div class="text-center">
            <strong>بدل الإعاشة:</strong>
            <span style="display: inline-block; margin-top: 4px; background: #14532d; color: #fff; font-size: 22px; font-weight: 800; line-height: 1.2; padding: 7px 14px; border-radius: 8px; white-space: nowrap;">
                {{ number_format($mealRow['lyd'], 2) }} LYD
            </span>
        </div>
    @endif
</div>

@if(($data['total_exempted_penalties'] ?? 0) > 0)
<div class="exempted-penalties-wrapper">
    <div class="exempted-penalties-card">
        <div class="exempted-penalties-header">
            <span>
                <i class="fas fa-ban"></i> 
                خصومات معفيــة
            </span>
            <span class="fw-bold" style="font-size: 10px; color: #b02a37;">
                {{ number_format($data['total_exempted_penalties'], 2) }} {{ $data['currency'] ?? 'LYD' }}
            </span>
        </div>

        @if(!empty($data['exempted_penalty_types']))
            @php
                $icons = [
                    'تأخيرات تراكمية' => 'fas fa-clock',
                    'تأخيرات' => 'fas fa-hourglass-half',
                    'انصراف مبكر' => 'fas fa-running',
                    'غياب' => 'fas fa-user-slash',
                    'غير محدد' => 'fas fa-times-circle'
                ];
            @endphp
            
            @foreach($data['exempted_penalty_types'] as $type => $details)
                <div class="penalty-type-item">
                    <div class="penalty-type-name">
                        <i class="{{ $icons[$type] ?? 'fas fa-times-circle' }}" 
                           style="font-size: 8px; color: #b02a37;"></i>
                        {{ $type }}
                        <span class="penalty-type-count">
                            {{ $details['count'] }}
                        </span>
                    </div>
                    <div class="penalty-type-amount">
                        {{ number_format($details['total'], 2) }}
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endif

@if (!empty($data['hire_date']) && \Carbon\Carbon::parse($data['hire_date'])->format('Y-m') === \Carbon\Carbon::parse($month)->format('Y-m'))
    <div class="alert alert-info text-center" style="margin: 8px 0; padding: 6px; font-size: 0.8rem; background: #e3f2fd; border: 1px solid #bbdefb;">
        📅 تم التعيين في هذا الشهر بتاريخ: {{ \Carbon\Carbon::parse($data['hire_date'])->format('Y-m-d') }}
    </div>
@endif

@if (!$data['is_active'])
    <div class="alert alert-warning text-center" style="margin: 8px 0; padding: 6px; font-size: 0.8rem; background: #fff8e1; border: 1px solid #ffe0b2;">
        ⚠️ الموظف غير نشط - آخر يوم حضور: {{ $data['last_attendance_date'] ?? '-' }}
    </div>
@endif

@if($data['excluded_from_payroll'] ?? false)
    @php
        $exclusionReason = \App\Models\MonthlyPayrollExclusion::where('employee_id', $data['employee_id'])
            ->where('payroll_month', $month)
            ->value('reason');
    @endphp
    <div class="alert alert-danger text-center" style="margin: 8px 0; padding: 8px; font-size: 0.85rem; background: #ffebee; border: 1px solid #ffcdd2; color: #c62828;">
        <strong>🚫 ممنوع من صرف المرتب لهذا الشهر</strong>
        @if($exclusionReason)
            <br><small>السبب: {{ $exclusionReason }}</small>
        @endif
    </div>
@endif

{{-- 👇 تفاصيل الأجازات --}}
@if(!empty($data['leave_details']))
    <h5 style="text-align: center; margin: 15px 0 10px; color: #5d4037; font-weight: bold; background-color: #fff8e1; padding: 6px; border-radius: 6px;">
        📅 تفاصيل الأجازات
    </h5>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9pt;">
        <thead>
            <tr style="background-color: #f9f9f9;">
                <th style="border: 1px solid #ccc; padding: 6px;">#</th>
                <th style="border: 1px solid #ccc; padding: 6px;">النوع</th>
                <th style="border: 1px solid #ccc; padding: 6px;">من</th>
                <th style="border: 1px solid #ccc; padding: 6px;">إلى</th>
                <th style="border: 1px solid #ccc; padding: 6px;">أيام</th>
                <th style="border: 1px solid #ccc; padding: 6px;">السبب</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['leave_details'] as $index => $leave)
                @php
                    $isAnnual = str_contains($leave['type'] ?? '', 'سنوية');
                    $isSick = str_contains($leave['type'] ?? '', 'مرضية');
                    $rowBg = $isAnnual ? '#e8f5e8' : ($isSick ? '#e3f2fd' : '#fff8e1');
                    $rowColor = $isAnnual ? '#2e7d32' : ($isSick ? '#1565c0' : '#e65100');
                @endphp
                <tr style="background-color: {{ $rowBg }};">
                    <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">{{ $index + 1 }}</td>
                    <td style="border: 1px solid #ddd; padding: 5px; font-weight: bold; color: {{ $rowColor }};">
                        {{ $leave['type'] }}
                    </td>
                    <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">{{ $leave['start_date'] }}</td>
                    <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">{{ $leave['end_date'] }}</td>
                    <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-weight: bold;">
                        {{ $leave['days'] }}
                    </td>
                    <td style="border: 1px solid #ddd; padding: 5px;">{{ $leave['reason'] }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f5f5f5;">
                <td colspan="4" style="border: 1px solid #ccc; padding: 6px; text-align: center;">المجموع</td>
                <td style="border: 1px solid #ccc; padding: 6px; text-align: center;">
                    {{ collect($data['leave_details'])->sum('days') }}
                </td>
                <td style="border: 1px solid #ccc; padding: 6px;"></td>
            </tr>
        </tfoot>
    </table>
@endif

@if (!empty($data['penalties_details']))
    <h5 style="text-align: center; margin: 15px 0 10px; color: #c62828; font-weight: bold;">📋 تفاصيل الخصومات</h5>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9.5pt;">
        <thead>
            <tr style="background-color: #ffebee;">
                <th style="border: 1px solid #c62828; padding: 6px;">#</th>
                <th style="border: 1px solid #c62828; padding: 6px;">الاسم</th>
                <th style="border: 1px solid #c62828; padding: 6px;">القيمة</th>
                <th style="border: 1px solid #c62828; padding: 6px;">التاريخ</th>
                <th style="border: 1px solid #c62828; padding: 6px;">الملاحظات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['penalties_details'] as $index => $penalty)
                <tr>
                    <td style="border: 1px solid #ef9a9a; padding: 5px; text-align: center;">{{ $index + 1 }}</td>
                    <td style="border: 1px solid #ef9a9a; padding: 5px;">{{ $penalty['name'] }}</td>
                    <td style="border: 1px solid #ef9a9a; padding: 5px; text-align: center;">{{ number_format($penalty['amount'], 2) }}</td>
                    <td style="border: 1px solid #ef9a9a; padding: 5px; text-align: center;">{{ $penalty['applied_date'] }}</td>
                    <td style="border: 1px solid #ef9a9a; padding: 5px;">{{ $penalty['notes'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #ffcdd2; font-weight: bold;">
                <td colspan="2" style="border: 1px solid #c62828; padding: 6px; text-align: center;">الإجمالي</td>
                <td colspan="3" style="border: 1px solid #c62828; padding: 6px; text-align: center;">{{ number_format($data['total_penalties'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
@endif

@if (!empty($data['bonuses_details']))
    <h5 style="text-align: center; margin: 15px 0 10px; color: #1b5e20; font-weight: bold;">🎁 تفاصيل المكافآت</h5>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9.5pt;">
        <thead>
            <tr style="background-color: #e8f5e9;">
                <th style="border: 1px solid #2e7d32; padding: 6px;">#</th>
                <th style="border: 1px solid #2e7d32; padding: 6px;">الوصف</th>
                <th style="border: 1px solid #2e7d32; padding: 6px;">القيمة</th>
                <th style="border: 1px solid #2e7d32; padding: 6px;">التاريخ</th>
                <th style="border: 1px solid #2e7d32; padding: 6px;">الملاحظات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['bonuses_details'] as $index => $bonus)
                <tr>
                    <td style="border: 1px solid #a5d6a7; padding: 5px; text-align: center;">{{ $index + 1 }}</td>
                    <td style="border: 1px solid #a5d6a7; padding: 5px;">{{ $bonus['notes'] }}</td>
                    <td style="border: 1px solid #a5d6a7; padding: 5px; text-align: center;">{{ number_format($bonus['amount'], 2) }}</td>
                    <td style="border: 1px solid #a5d6a7; padding: 5px; text-align: center;">{{ $bonus['applied_date'] }}</td>
                    <td style="border: 1px solid #a5d6a7; padding: 5px;">{{ $bonus['notes'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #c8e6c9; font-weight: bold;">
                <td colspan="2" style="border: 1px solid #2e7d32; padding: 6px; text-align: center;">الإجمالي</td>
                <td colspan="3" style="border: 1px solid #2e7d32; padding: 6px; text-align: center;">{{ number_format($data['total_bonuses'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
@endif

@if (!empty($data['allowances_details']))
    <h5 style="text-align: center; margin: 15px 0 10px; color: #0d47a1; font-weight: bold;">💰 تفاصيل العلاوات</h5>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9.5pt;">
        <thead>
            <tr style="background-color: #e3f2fd;">
                <th style="border: 1px solid #1565c0; padding: 6px;">#</th>
                <th style="border: 1px solid #1565c0; padding: 6px;">النوع</th>
                <th style="border: 1px solid #1565c0; padding: 6px;">القيمة</th>
                <th style="border: 1px solid #1565c0; padding: 6px;">تاريخ بداية العلاوة</th>
                <th style="border: 1px solid #1565c0; padding: 6px;">الملاحظات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['allowances_details'] as $index => $allowance)
                <tr>
                    <td style="border: 1px solid #90caf9; padding: 5px; text-align: center;">{{ $index + 1 }}</td>
                    <td style="border: 1px solid #90caf9; padding: 5px;">{{ $allowance['name'] }}</td>
                    <td style="border: 1px solid #90caf9; padding: 5px; text-align: center;">{{ number_format($allowance['amount'], 2) }}</td>
                    <td style="border: 1px solid #90caf9; padding: 5px; text-align: center;">{{ $allowance['applied_date'] }}</td>
                    <td style="border: 1px solid #90caf9; padding: 5px;">{{ $allowance['notes'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #bbdefb; font-weight: bold;">
                <td colspan="2" style="border: 1px solid #1565c0; padding: 6px; text-align: center;">الإجمالي</td>
                <td colspan="3" style="border: 1px solid #1565c0; padding: 6px; text-align: center;">{{ number_format($data['total_allowances'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
@endif

@if(($mealRow['lyd'] + $mealRow['usd']) > 0)
    <div style="margin: 12px 0; padding: 16px 12px; background: #e8f5e9; border: 2px solid #2e7d32; border-radius: 10px; text-align: center;">
        <div style="font-weight: 800; color: #14532d; font-size: 16px;">بدل الإعاشة</div>
        <div style="margin: 6px 0 2px; color: #14532d; font-size: 34px; font-weight: 800; line-height: 1.15; letter-spacing: 0.3px;">
            {{ number_format($mealRow['separate'] ? $mealRow['lyd'] : ($mealRow['usd'] > 0 ? $mealRow['usd'] : $mealRow['lyd']), 2) }}
            {{ $mealRow['separate'] || ($data['currency'] ?? '') !== 'USD' ? 'LYD' : $data['currency'] }}
        </div>
        <div style="font-size: 13px; color: #2e7d32; font-weight: 600;">
            {{ number_format($data['meal_amount_per_day'] ?? 0, 2) }} × {{ $data['actual_attendance_days_for_meal'] ?? 0 }} يوم حضور
        </div>
        @if(($data['currency'] ?? '') === 'USD' && !$mealRow['separate'] && ($exchangeRate ?? false))
            <div style="margin-top: 4px; color: #5d4037; font-size: 13px; font-weight: 700;">
                {{ number_format($data['meal_allowance'] * $exchangeRate, 2) }} LYD
            </div>
        @endif
    </div>
@endif

@if (!empty($data['advances_details']))
    <h5 style="text-align: center; margin: 15px 0 10px; color: #5d4037; font-weight: bold;">💸 تفاصيل السلف</h5>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9.5pt;">
        <thead>
            <tr style="background-color: #f1f8e9;">
                <th style="border: 1px solid #33691e; padding: 6px;">#</th>
                <th style="border: 1px solid #33691e; padding: 6px;">السلفة</th>
                <th style="border: 1px solid #33691e; padding: 6px;">القسط</th>
                <th style="border: 1px solid #33691e; padding: 6px;">الأقساط</th>
                <th style="border: 1px solid #33691e; padding: 6px;">البدء</th>
                <th style="border: 1px solid #33691e; padding: 6px;">مؤجل</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['advances_details'] as $index => $advance)
                <tr>
                    <td style="border: 1px solid #aed581; padding: 5px; text-align: center;">{{ $index + 1 }}</td>
                    <td style="border: 1px solid #aed581; padding: 5px; text-align: center;">{{ number_format($advance['amount'], 2) }}</td>
                    <td style="border: 1px solid #aed581; padding: 5px; text-align: center;">{{ number_format($advance['deduction_per_month'], 2) }}</td>
                    <td style="border: 1px solid #aed581; padding: 5px; text-align: center;">{{ $advance['installments_count'] }}</td>
                    <td style="border: 1px solid #aed581; padding: 5px; text-align: center;">{{ $advance['start_date'] }}</td>
                    <td style="border: 1px solid #aed581; padding: 5px; text-align: center;">{{ implode(', ', $advance['deferred_month_list']) ?: 'لا' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #dcedc8; font-weight: bold;">
                <td colspan="2" style="border: 1px solid #33691e; padding: 6px; text-align: center;">الإجمالي</td>
                <td colspan="4" style="border: 1px solid #33691e; padding: 6px; text-align: center;">{{ number_format($data['total_advances'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
@endif

<div style="margin-top: 30px; display: flex; justify-content: space-between; padding: 0 40px;">
    <div style="text-align: center; width: 25%;">
        <p style="margin-bottom: 38px; font-weight: bold; font-size: 10pt;">الموظف</p>
        <div style="border-top: .5px dotted #000; width: 60%; margin: 0 auto;"></div>
    </div>
    <div style="text-align: center; width: 25%;">
        <p style="margin-bottom: 38px; font-weight: bold; font-size: 10pt;">مدير الشؤون الإدارية</p>
        <div style="border-top: .5px dotted #000; width: 60%; margin: 0 auto;"></div>
    </div>
    <div style="text-align: center; width: 25%;">
        <p style="margin-bottom: 38px; font-weight: bold; font-size: 10pt;">مدير الإدارة المالية</p>
        <div style="border-top: .5px dotted #000; width: 60%; margin: 0 auto;"></div>
    </div>
    <div style="text-align: center; width: 25%;">
        <p style="margin-bottom: 38px; font-weight: bold; font-size: 10pt;">مدير إدارة المشروعات</p>
        <div style="border-top: .5px dotted #000; width: 60%; margin: 0 auto;"></div>
    </div>
</div>

<div style="margin-top: 20px; text-align: center; font-size: 9pt; color: #666; border-top: 1px dashed #ccc; padding-top: 10px;">
    <p>تم إنشاء التقرير بواسطة: {{ config('app.company_name', 'الشركة') }} - {{ now()->format('Y-m-d') }}</p>
</div>

<style>
    /* حاوية لتوسيط الكارت */
    .exempted-penalties-wrapper {
        display: flex;
        justify-content: center;
    }

    /* الكارت نفسه */
    .exempted-penalties-card {
        max-width: 260px;
        width: 100%;
        border: 1px solid #e6a8a8;
        border-radius: 6px;
        background: linear-gradient(135deg, #fffafa 0%, #fdeeee 100%);
        padding: 8px;
        margin-bottom: 10px;
        font-family: Arial, sans-serif;
    }

    /* العنوان */
    .exempted-penalties-header {
        color: #b02a37;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 4px;
        padding-bottom: 4px;
        border-bottom: 1px dashed #e6a8a8;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* العناصر */
    .penalty-type-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 3px 0;
        border-bottom: 1px dashed #f2cccc;
    }

    .penalty-type-item:last-child {
        border-bottom: none;
    }

    .penalty-type-name {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #444;
        font-size: 9px;
    }

    /* العداد */
    .penalty-type-count {
        background: #c96a6a;
        color: #fff;
        padding: 1px 5px;
        border-radius: 8px;
        font-size: 8px;
        min-width: 16px;
        text-align: center;
    }

    /* المبلغ */
    .penalty-type-amount {
        color: #b02a37;
        font-weight: 500;
        font-size: 9px;
    }
</style>