@php
    $data = $snapshot->snapshot_data ?? [];
    if (is_string($data)) $data = json_decode($data, true) ?? [];
    
    $totalExempted = $data['total_exempted_penalties'] ?? 0;
    $penaltyTypes = $data['exempted_penalty_types'] ?? [];
    
    $mealRow = \App\Support\MealAllowanceAmounts::fromRow($snapshot);
    $mealAllowanceInLYD = 0;
    if ($mealRow['separate']) {
        $mealAllowanceInLYD = $mealRow['lyd'];
    } elseif ($snapshot->currency === 'USD' && ($exchangeRate ?? 0) > 0) {
        $mealAllowanceInLYD = ($snapshot->meal_allowance ?? 0) * $exchangeRate;
    }
@endphp

<style>
    :root {
        --primary: #1a237e;
        --success: #1b5e20;
        --danger: #b71c1c;
        --gold: #f9a825;
        --radius: 10px;
    }
    
    .modal-body {
        font-family: 'Noto Sans Arabic', Tahoma, sans-serif;
        direction: rtl;
        background: #f8f9fa;
        padding: 25px;
    }
    
    #printable-report {
        background: white;
        border-radius: var(--radius);
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    
    /* رأس التقرير */
    .report-header {
        text-align: center;
        border-bottom: 3px solid var(--primary);
        padding: 20px;
        margin: -30px -30px 25px -30px;
        background: linear-gradient(135deg, #f5f5f5, #e8eaf6);
        border-radius: var(--radius) var(--radius) 0 0;
    }
    .report-header .company-name { font-size: 1.6rem; font-weight: 900; color: var(--primary); margin: 0; }
    .report-header .report-title { font-size: 1.1rem; font-weight: 700; color: #0d47a1; margin: 3px 0; }
    .report-header .employee-name { font-size: 1.4rem; font-weight: 800; color: var(--primary); margin: 5px 0; }
    .report-header .meta-info { display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; margin-top: 8px; font-size: 0.85rem; color: #555; }
    .report-header .meta-info span { background: white; padding: 3px 15px; border-radius: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
    .report-header .meta-info strong { color: var(--primary); }
    
    /* بطاقات المعلومات */
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; margin: 15px 0; }
    .info-card { background: #f8f9fa; border-radius: 8px; padding: 10px 14px; border-right: 4px solid var(--primary); }
    .info-card .label { font-size: 0.65rem; font-weight: 600; color: #888; text-transform: uppercase; }
    .info-card .value { font-size: 0.95rem; font-weight: 700; color: var(--primary); margin-top: 2px; }
    .info-card .value.text-success { color: var(--success); }
    .info-card .value.text-danger { color: var(--danger); }
    .info-card.highlight-success { border-right-color: #4caf50; }
    .info-card.highlight-danger { border-right-color: #f44336; }
    .info-card.highlight-gold { border-right-color: var(--gold); }
    .info-card.highlight-purple { border-right-color: #9c27b0; }
    
    /* الشارات */
    .badge-custom { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; }
    .badge-custom.bg-success { background: #4caf50; color: white; }
    .badge-custom.bg-danger { background: #f44336; color: white; }
    .badge-custom.bg-warning { background: #ff9800; color: white; }
    .badge-custom.bg-primary { background: #3f51b5; color: white; }
    .badge-custom.bg-info { background: #00bcd4; color: white; }
    
    .currency-badge { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 0.65rem; font-weight: 700; background: #43a047; color: white; }
    .currency-badge.usd { background: #00897b; }
    
    /* بطاقات الأقسام */
    .section-card { background: white; border-radius: var(--radius); border: 1px solid #e8eaf6; overflow: hidden; margin: 15px 0; }
    .section-card .section-header { padding: 10px 18px; font-weight: 700; font-size: 0.95rem; display: flex; justify-content: space-between; background: #f8f9fa; border-bottom: 2px solid #e8eaf6; }
    .section-card .section-header .badge-count { background: #e8eaf6; color: var(--primary); padding: 1px 10px; border-radius: 20px; font-size: 0.7rem; }
    .section-card .section-body { padding: 0; overflow-x: auto; }
    .section-card.border-success .section-header { border-bottom-color: #4caf50; }
    .section-card.border-danger .section-header { border-bottom-color: #f44336; }
    .section-card.border-warning .section-header { border-bottom-color: #ff9800; }
    .section-card.border-primary .section-header { border-bottom-color: var(--primary); }
    .section-card.border-info .section-header { border-bottom-color: #00bcd4; }
    
    /* الجداول */
    .table-custom { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
    .table-custom thead th { background: #f0f2f5; color: var(--primary); font-weight: 700; padding: 8px 10px; text-align: center; font-size: 0.7rem; border-bottom: 2px solid #e8eaf6; }
    .table-custom tbody td { padding: 6px 10px; text-align: center; border-bottom: 1px solid #f0f2f5; }
    .table-custom tbody tr:last-child td { border-bottom: none; }
    .table-custom .total-row { background: #f5f5f5; font-weight: 700; border-top: 2px solid #e8eaf6; }
    
    /* الخصومات الملغاة */
    .exempted-penalties-card { border: 2px solid #ef9a9a; border-radius: var(--radius); background: linear-gradient(135deg, #fff5f5, #fdeeee); padding: 15px; margin: 12px 0; }
    .exempted-penalties-card .header { color: var(--danger); font-weight: 700; display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 2px dashed #ef9a9a; margin-bottom: 8px; }
    .penalty-type-item { display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px dashed #f2cccc; }
    .penalty-type-item:last-child { border-bottom: none; }
    .penalty-type-item .name { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; }
    .penalty-type-item .name .icon { color: var(--danger); width: 18px; text-align: center; }
    .penalty-type-item .count { background: #c96a6a; color: white; padding: 0 6px; border-radius: 10px; font-size: 0.65rem; }
    .penalty-type-item .amount { color: var(--danger); font-weight: 600; font-size: 0.85rem; }
    
    /* بدل الإعاشة - أصبح في بطاقة منفصلة */
    .meal-allowance-card {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        border: 2px solid #66bb6a;
        border-radius: var(--radius);
        padding: 12px 18px;
        text-align: center;
        margin: 12px 0;
    }
    .meal-allowance-card .label { font-weight: 600; color: var(--success); font-size: 0.85rem; }
    .meal-allowance-card .amount { font-size: 1.3rem; font-weight: 800; color: var(--success); }
    .meal-allowance-card .details { font-size: 0.75rem; color: #5d4037; }
    
    /* 🏆 المرتب النهائي - كبير وبارز في المنتصف */
    .net-salary-hero {
        background: linear-gradient(135deg, #fff3e0, #ffcc80);
        border: 3px solid #ff9800;
        border-radius: var(--radius);
        padding: 10px 5px;
        text-align: center;
        margin: 5px 0;
    }
    .net-salary-hero .label {
        font-size: 1.1rem;
        font-weight: 600;
        color: #5d4037;
    }
    .net-salary-hero .amount {
        font-size: 2.2rem;
        font-weight: 900;
        color: #e65100;
        margin: 5px 0;
        letter-spacing: 1px;
    }
    .net-salary-hero .details {
        font-size: 0.85rem;
        color: #795548;
        margin-top: 5px;
    }

    .dual-pay {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin: 8px 0 12px;
    }
    .dual-pay .pay-box {
        border-radius: var(--radius);
        text-align: center;
        padding: 16px 10px 14px;
        border: 3px solid;
    }
    .dual-pay .pay-box.salary {
        background: linear-gradient(135deg, #fff8e1, #ffe082);
        border-color: #f9a825;
    }
    .dual-pay .pay-box.meal {
        background: linear-gradient(135deg, #e8f5e9, #a5d6a7);
        border-color: #2e7d32;
    }
    .dual-pay .pay-box .label {
        font-size: 1rem;
        font-weight: 800;
    }
    .dual-pay .pay-box.salary .label { color: #5d4037; }
    .dual-pay .pay-box.meal .label { color: #14532d; }
    .dual-pay .pay-box .amount {
        font-size: 2rem;
        font-weight: 900;
        margin: 6px 0 2px;
        letter-spacing: 0.4px;
        white-space: nowrap;
    }
    .dual-pay .pay-box.salary .amount { color: #e65100; }
    .dual-pay .pay-box.meal .amount { color: #14532d; }
    .dual-pay .pay-box .details {
        font-size: 0.82rem;
        font-weight: 700;
        margin-top: 4px;
    }
    .dual-pay-note {
        text-align: center;
        font-weight: 800;
        color: #14532d;
        background: #f1f8e9;
        border: 1px dashed #66bb6a;
        border-radius: 8px;
        padding: 8px 10px;
        margin: -4px 0 12px;
    }
    
    /* التوقيعات */
    .signature-section { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e8eaf6; }
    .signature-box { text-align: center; }
    .signature-box .title { font-weight: 700; font-size: 0.75rem; color: #555; margin-bottom: 6px; }
    .signature-box .line { border-top: 1.5px dotted #888; width: 70%; margin: 0 auto; padding-top: 20px; }
    
    /* تذييل */
    .report-footer { margin-top: 20px; padding-top: 12px; border-top: 1px solid #e8eaf6; text-align: center; font-size: 0.7rem; color: #999; }
    .report-footer > div { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    
    /* رسالة الاستثناء */
    .exclusion-box { background: #f8d7da; border: 2px solid #f5c6cb; border-radius: var(--radius); padding: 12px; text-align: center; margin: 12px 0; }
    .exclusion-box .title { font-size: 1rem; font-weight: 700; color: var(--danger); }
    .exclusion-box .reason { font-size: 0.85rem; color: #721c24; margin-top: 3px; }
    
    /* الطباعة */
    @media print {
        .modal-header, .modal-footer, .btn, .btn-close, .no-print { display: none !important; }
        .modal-dialog { margin: 0; width: 100%; max-width: none; }
        .modal-content { border: none; box-shadow: none; border-radius: 0; }
        .modal-body { padding: 0; background: white; }
        #printable-report { padding: 15px; box-shadow: none; border-radius: 0; }
        .report-header { margin: -15px -15px 15px -15px; padding: 12px; }
        .info-card { background: #f8f9fa !important; }
        .badge-custom, .currency-badge, .exempted-penalties-card, .meal-allowance-card {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .net-salary-hero, .dual-pay .pay-box, .dual-pay-note {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .section-card { box-shadow: none !important; border: 1px solid #ddd !important; }
        .table-custom thead th { background: #f0f2f5 !important; }
        .signature-box .line { border-top: 1px dotted #000 !important; }
        @page { size: A4; margin: 8mm; }
    }
</style>

<!-- ============================================ -->
<!-- 📄 محتوى التقرير -->
<!-- ============================================ -->
<div id="printable-report">

    <!-- رأس التقرير -->
    <div class="report-header">
        <div class="company-name">{{ config('app.company_name', 'الشركة') }}</div>
        <div class="report-title">📄 تقرير مرتب الموظف</div>
        <div class="employee-name">{{ $snapshot->employee_name }}</div>
        <div class="meta-info">
            <span><strong>الشهر:</strong> {{ \Carbon\Carbon::parse($snapshot->month)->translatedFormat('F Y') }}</span>
            <span><strong>المشروع:</strong> {{ $snapshot->project_name ?? '-' }}</span>
            <span><strong>القسم:</strong> {{ $snapshot->department_name ?? '-' }}</span>
        </div>
    </div>

    <!-- المعلومات الأساسية -->
    <div class="info-grid">
        <div class="info-card">
            <div class="label">الحالة</div>
            <div class="value">
                @if($snapshot->excluded_from_payroll)
                    <span class="badge-custom bg-danger">🚫 ممنوع</span>
                @else
                    <span class="badge-custom {{ $snapshot->is_active ? 'bg-success' : 'bg-warning' }}">
                        {{ $snapshot->is_active ? '✅ نشط' : '⚠️ غير نشط' }}
                    </span>
                @endif
            </div>
        </div>
        <div class="info-card highlight-gold">
            <div class="label">العملة</div>
            <div class="value"><span class="currency-badge {{ $snapshot->currency === 'USD' ? 'usd' : '' }}">{{ $snapshot->currency }}</span></div>
        </div>
        <div class="info-card highlight-success">
            <div class="label">أيام الحضور</div>
            <div class="value text-success">{{ $snapshot->attendance_days ?? '-' }}</div>
        </div>
        @if(!empty($snapshot->absence_days) && $snapshot->absence_days > 0)
        <div class="info-card highlight-danger">
            <div class="label">أيام الغياب</div>
            <div class="value text-danger">{{ $snapshot->absence_days }}</div>
        </div>
        @endif
        <div class="info-card highlight-purple">
            <div class="label">الراتب الأساسي</div>
            <div class="value">{{ number_format($snapshot->original_base_salary, 2) }} {{ $snapshot->currency }}</div>
        </div>
        <!-- 🆕 بدل الإعاشة هنا بدلاً من المرتب النهائي -->
        <div class="info-card" style="border-right-color: #43a047;">
            <div class="label">🥘 بدل الإعاشة</div>
            <div class="value" style="color: #2e7d32;">
                @if(($mealRow['lyd'] + $mealRow['usd']) > 0)
                    {{ number_format($mealRow['separate'] ? $mealRow['lyd'] : ($snapshot->meal_allowance ?? 0), 2) }} {{ $mealRow['separate'] || $snapshot->currency !== 'USD' ? 'LYD' : $snapshot->currency }}
                    @if($snapshot->currency === 'USD' && !$mealRow['separate'] && ($exchangeRate ?? 0) > 0)
                        <br><small style="font-weight:normal;color:#5d4037;font-size:0.7rem;">({{ number_format($mealAllowanceInLYD, 2) }} LYD)</small>
                    @endif
                @else
                    <span style="color:#999;">—</span>
                @endif
            </div>
        </div>
    </div>

    @if($mealRow['separate'])
        <div class="dual-pay">
            <div class="pay-box salary">
                <div class="label"><i class="fas fa-dollar-sign me-1"></i> المرتب النهائي</div>
                <div class="amount">{{ number_format($snapshot->net_salary, 2) }} {{ $snapshot->currency }}</div>
                @if(($exchangeRate ?? 0) > 0)
                    <div class="details" style="color:#795548;">
                        {{ number_format($snapshot->net_salary_in_lyd, 2) }} LYD
                        <span style="font-weight:600;">بسعر {{ number_format($exchangeRate, 2) }}</span>
                    </div>
                @endif
            </div>
            <div class="pay-box meal">
                <div class="label"><i class="fas fa-utensils me-1"></i> بدل الإعاشة</div>
                <div class="amount">{{ number_format($mealRow['lyd'], 2) }} LYD</div>
                @if(($snapshot->meal_amount_per_day ?? 0) > 0)
                    <div class="details" style="color:#2e7d32;">
                        {{ number_format($snapshot->meal_amount_per_day, 2) }} × {{ $snapshot->actual_attendance_days_for_meal ?? 0 }} يوم حضور
                    </div>
                @endif
            </div>
        </div>
        <div class="dual-pay-note">يُصرف مبلغان منفصلان: المرتب بالدولار، وبدل الإعاشة بالدينار</div>
        @if($snapshot->excluded_from_payroll)
            <div class="details" style="color:#c62828;font-weight:700;text-align:center;margin-bottom:10px;">
                ⛔ غير مستحق للصرف هذا الشهر
            </div>
        @endif
    @else
        <div class="net-salary-hero">
            <div class="label">
                <i class="fas fa-crown me-2" style="color: #f9a825;"></i>
                المرتب النهائي
            </div>
            <div class="amount">
                {{ number_format($snapshot->net_salary, 2) }} {{ $snapshot->currency }}
            </div>
            @if($snapshot->currency === 'USD' && ($exchangeRate ?? 0) > 0)
                <div class="details">
                    <i class="fas fa-exchange-alt me-1"></i>
                    {{ number_format($snapshot->net_salary_in_lyd, 2) }} LYD
                    <span style="font-size:0.75rem;color:#999;">(بسعر صرف {{ number_format($exchangeRate, 2) }} LYD/USD)</span>
                </div>
            @endif
            @if($snapshot->excluded_from_payroll)
                <div class="details" style="color:#c62828;font-weight:700;">
                    ⛔ غير مستحق للصرف هذا الشهر
                </div>
            @endif
        </div>
    @endif

    <!-- الخصومات الملغاة -->
    @if($totalExempted > 0)
    <div class="exempted-penalties-card">
        <div class="header">
            <span><i class="fas fa-ban me-2"></i>الخصومات الملغاة (المعفاة)</span>
            <span>{{ number_format($totalExempted, 2) }} {{ $snapshot->currency ?? 'LYD' }}</span>
        </div>
        @if(is_array($penaltyTypes) && count($penaltyTypes) > 0)
            @foreach($penaltyTypes as $type => $details)
                @if(is_array($details) && isset($details['total']))
                <div class="penalty-type-item">
                    <div class="name">
                        @php $icon = match($type) {
                            'تأخيرات تراكمية' => 'fa-clock-rotate-left',
                            'تأخيرات' => 'fa-clock',
                            'انصراف مبكر' => 'fa-person-running',
                            'غياب' => 'fa-user-slash',
                            'إجازة' => 'fa-umbrella-beach',
                            default => 'fa-circle-xmark'
                        }; @endphp
                        <i class="fas {{ $icon }} icon"></i>
                        <span>{{ $type }}</span>
                        @if(isset($details['count']) && $details['count'] !== '—')
                            <span class="count">{{ $details['count'] }}</span>
                        @endif
                    </div>
                    <div class="amount">{{ number_format($details['total'], 2) }}</div>
                </div>
                @endif
            @endforeach
        @endif
    </div>
    @endif

    <!-- رسالة الاستثناء -->
    @if($snapshot->excluded_from_payroll)
        @php
            $exclusionReason = \App\Models\MonthlyPayrollExclusion::where('employee_id', $snapshot->employee_id)
                ->where('payroll_month', $snapshot->month)->value('reason');
        @endphp
        <div class="exclusion-box">
            <div class="title"><i class="fas fa-ban me-2"></i>ممنوع من صرف المرتب لهذا الشهر</div>
            @if($exclusionReason)<div class="reason">السبب: {{ $exclusionReason }}</div>@endif
        </div>
    @endif

    <!-- الإجازات -->
    @if(!empty($data['leave_details']))
    <div class="section-card border-warning">
        <div class="section-header" style="color:#e65100;">
            <span><i class="fas fa-umbrella-beach me-2"></i>الإجازات</span>
            <span class="badge-count">{{ count($data['leave_details']) }}</span>
        </div>
        <div class="section-body">
            <table class="table-custom">
                <thead><tr><th>#</th><th>النوع</th><th>من</th><th>إلى</th><th>أيام</th><th>السبب</th></tr></thead>
                <tbody>
                    @foreach($data['leave_details'] as $i => $l)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><span class="badge-custom {{ str_contains($l['type'], 'سنوية') ? 'bg-success' : 'bg-warning' }}">{{ $l['type'] }}</span></td>
                        <td>{{ $l['start_date'] }}</td>
                        <td>{{ $l['end_date'] }}</td>
                        <td><strong>{{ $l['days'] }}</strong></td>
                        <td>{{ $l['reason'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="total-row"><td colspan="4">المجموع</td><td>{{ collect($data['leave_details'])->sum('days') }}</td><td></td></tr></tfoot>
            </table>
        </div>
    </div>
    @endif

    <!-- الخصومات -->
    @if(!empty($data['penalties_details']))
    <div class="section-card border-danger">
        <div class="section-header" style="color:var(--danger);">
            <span><i class="fas fa-minus-circle me-2"></i>الخصومات</span>
            <span class="badge-count">{{ count($data['penalties_details']) }}</span>
        </div>
        <div class="section-body">
            <table class="table-custom">
                <thead><tr><th>#</th><th>الاسم</th><th>القيمة</th><th>التاريخ</th><th>الملاحظات</th></tr></thead>
                <tbody>
                    @foreach($data['penalties_details'] as $i => $p)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $p['name'] }}</td>
                        <td style="color:var(--danger);font-weight:600;">{{ number_format($p['amount'], 2) }}</td>
                        <td>{{ $p['applied_date'] }}</td>
                        <td>{{ $p['notes'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="total-row"><td colspan="2">الإجمالي</td><td colspan="3" style="color:var(--danger);">{{ number_format($snapshot->total_penalties, 2) }}</td></tr></tfoot>
            </table>
        </div>
    </div>
    @endif

    <!-- المكافآت -->
    @if(!empty($data['bonuses_details']))
    <div class="section-card border-success">
        <div class="section-header" style="color:var(--success);">
            <span><i class="fas fa-gift me-2"></i>المكافآت</span>
            <span class="badge-count">{{ count($data['bonuses_details']) }}</span>
        </div>
        <div class="section-body">
            <table class="table-custom">
                <thead><tr><th>#</th><th>الوصف</th><th>القيمة</th><th>التاريخ</th><th>الملاحظات</th></tr></thead>
                <tbody>
                    @foreach($data['bonuses_details'] as $i => $b)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $b['notes'] }}</td>
                        <td style="color:var(--success);font-weight:600;">{{ number_format($b['amount'], 2) }}</td>
                        <td>{{ $b['applied_date'] }}</td>
                        <td>{{ $b['notes'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="total-row"><td colspan="2">الإجمالي</td><td colspan="3" style="color:var(--success);">{{ number_format($snapshot->total_bonuses, 2) }}</td></tr></tfoot>
            </table>
        </div>
    </div>
    @endif

    <!-- العلاوات -->
    @if(!empty($data['allowances_details']))
    <div class="section-card border-primary">
        <div class="section-header" style="color:var(--primary);">
            <span><i class="fas fa-coins me-2"></i>العلاوات</span>
            <span class="badge-count">{{ count($data['allowances_details']) }}</span>
        </div>
        <div class="section-body">
            <table class="table-custom">
                <thead><tr><th>#</th><th>النوع</th><th>القيمة</th><th>التاريخ</th><th>الملاحظات</th></tr></thead>
                <tbody>
                    @foreach($data['allowances_details'] as $i => $a)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $a['name'] }}</td>
                        <td style="color:var(--primary);font-weight:600;">{{ number_format($a['amount'], 2) }}</td>
                        <td>{{ $a['applied_date'] }}</td>
                        <td>{{ $a['notes'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="total-row"><td colspan="2">الإجمالي</td><td colspan="3" style="color:var(--primary);">{{ number_format($snapshot->total_allowances, 2) }}</td></tr></tfoot>
            </table>
        </div>
    </div>
    @endif

    <!-- السلف -->
    @if(!empty($data['advances_details']))
    <div class="section-card border-info">
        <div class="section-header" style="color:#006064;">
            <span><i class="fas fa-hand-holding-usd me-2"></i>السلف</span>
            <span class="badge-count">{{ count($data['advances_details']) }}</span>
        </div>
        <div class="section-body">
            <table class="table-custom">
                <thead><tr><th>#</th><th>السلفة</th><th>القسط</th><th>الأقساط</th><th>البدء</th><th>مؤجل</th></tr></thead>
                <tbody>
                    @foreach($data['advances_details'] as $i => $a)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ number_format($a['amount'], 2) }}</td>
                        <td>{{ number_format($a['deduction_per_month'], 2) }}</td>
                        <td>{{ $a['installments_count'] }}</td>
                        <td>{{ $a['start_date'] }}</td>
                        <td>{{ implode(', ', $a['deferred_month_list']) ?: 'لا' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="total-row"><td colspan="2">الإجمالي</td><td colspan="4" style="color:#006064;">{{ number_format($snapshot->total_advances, 2) }}</td></tr></tfoot>
            </table>
        </div>
    </div>
    @endif

    <!-- التوقيعات -->
    <div class="signature-section">
        <div class="signature-box"><div class="title">الموظف</div><div class="line"></div></div>
        <div class="signature-box"><div class="title">مدير الشؤون الإدارية</div><div class="line"></div></div>
        <div class="signature-box"><div class="title">مدير الإدارة المالية</div><div class="line"></div></div>
        <div class="signature-box"><div class="title">مدير إدارة المشروعات</div><div class="line"></div></div>
    </div>

    <!-- تذييل -->
    <div class="report-footer">
        <div>
            <span><i class="fas fa-calendar-alt me-1"></i>{{ now()->format('Y-m-d H:i') }}</span>
            <span><i class="fas fa-building me-1"></i>{{ config('app.company_name', 'الشركة') }}</span>
            <span><i class="fas fa-save me-1"></i>{{ \Carbon\Carbon::parse($snapshot->created_at)->format('Y-m-d H:i') }}</span>
        </div>
    </div>
</div>

<!-- زر الطباعة -->
<div class="row mt-4 text-center no-print">
    <div class="col-12">
        <button type="button" class="btn btn-success btn-lg px-5" onclick="window.printEmployeeReport()">
            <i class="fas fa-print me-2"></i>طباعة التقرير
        </button>
    </div>
</div>

<script>
window.printEmployeeReport = function() {
    const el = document.getElementById('printable-report');
    if (!el) return alert('لم يتم العثور على محتوى التقرير');
    
    const win = window.open('', '_blank', 'width=900,height=700,scrollbars=yes');
    if (!win) return alert('الرجاء السماح للنوافذ المنبثقة');
    
    const styles = document.querySelectorAll('style');
    let stylesHTML = '';
    styles.forEach(s => stylesHTML += s.innerHTML);
    
    win.document.write(`
        <!DOCTYPE html><html dir="rtl"><head>
        <meta charset="UTF-8"><title>تقرير مرتب الموظف - {{ $snapshot->employee_name }}</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>${stylesHTML}
            body { background:white !important; margin:0 !important; padding:10mm !important; font-size:10pt !important; -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
            .no-print { display:none !important; }
            #printable-report { padding:15px !important; box-shadow:none !important; border-radius:0 !important; }
            .report-header { margin:-15px -15px 15px -15px !important; padding:12px !important; }
            .modal-header,.modal-footer,.btn,.btn-close { display:none !important; }
            .modal-body { padding:0; background:white; }
            .info-card { background:#f8f9fa !important; }
            .badge-custom,.currency-badge,.exempted-penalties-card,.meal-allowance-card { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
            .net-salary-hero { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
            .section-card { box-shadow:none !important; border:1px solid #ddd !important; }
            .table-custom thead th { background:#f0f2f5 !important; }
            .signature-box .line { border-top:1px dotted #000 !important; }
            @page { size:A4; margin:8mm; }
        </style>
        </head><body>${el.innerHTML}</body></html>
    `);
    win.document.close();
    win.onload = () => setTimeout(() => { win.focus(); win.print(); setTimeout(() => win.close(), 1000); }, 500);
};

if (!window._employeeReportPrintBound) {
    window._employeeReportPrintBound = true;
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            if (typeof window.printEmployeeReport === 'function') window.printEmployeeReport();
        }
    });
}
</script>