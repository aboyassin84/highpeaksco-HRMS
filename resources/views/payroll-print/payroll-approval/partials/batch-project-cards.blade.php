@php
    $projectTotals = $projectTotals ?? [];
    $names = $names ?? [];
    $reportTitle = $reportTitle ?? 'إجماليات مرتبات المشاريع';
    $grandLyd = 0;
    $grandUsd = 0;
    $grandMealLyd = 0;
    $grandMealUsd = 0;
    $grandEmployees = 0;
    $unconvertedUsd = 0;
    $moneyItems = [
        'base_salary' => 'المرتب الأساسي',
        'total_penalties' => 'الخصومات',
        'total_bonuses' => 'المكافآت',
        'total_allowances' => 'العلاوات',
        'total_advances' => 'السلف',
    ];
    $negativeKeys = ['total_penalties', 'total_advances'];
    foreach ($projectTotals as $project) {
        $lydNet = $project['lyd']['net_salary'] ?? 0;
        $usdNet = $project['usd']['net_salary'] ?? 0;
        $separate = $project['meal_allowance_usd_in_lyd'] ?? 0;
        $grandLyd += $lydNet + $separate;
        $grandUsd += $usdNet;
        $grandMealLyd += $project['meal_allowance_lyd'] ?? 0;
        $grandMealUsd += $project['meal_allowance_usd'] ?? 0;
        $grandEmployees += $project['employee_count'] ?? 0;
        if (!($project['has_exchange_rate'] ?? false)) {
            $unconvertedUsd += $usdNet;
        }
    }
    $currencyHasLines = function (array $bucket, float $meal) use ($moneyItems): bool {
        foreach (array_keys($moneyItems) as $key) {
            if ((float) ($bucket[$key] ?? 0) != 0) {
                return true;
            }
        }
        return $meal > 0 || (float) ($bucket['net_salary'] ?? 0) != 0;
    };
@endphp
<style>
    .batch-report { font-family: 'Noto Sans Arabic', Tahoma, sans-serif; }
    .batch-report-head { text-align: center; margin-bottom: 14px; }
    .batch-report-head h2 { font-size: 1.35rem; font-weight: 800; margin: 0; color: #0f172a; }
    .batch-report-head p { margin: 2px 0; font-weight: 700; color: #334155; }
    .batch-card {
        display: block;
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
        margin-bottom: 14px;
        page-break-inside: avoid;
    }
    .batch-card-h { background: #1d4ed8; color: #fff; text-align: center; font-weight: 800; padding: 10px 12px; line-height: 1.45; }
    .batch-card-b { padding: 10px; }
    .batch-cols { display: flex; gap: 10px; align-items: stretch; }
    .batch-cols.one .batch-col { max-width: 520px; margin: 0 auto; }
    .batch-col { flex: 1; min-width: 0; border-radius: 8px; padding: 8px 10px; }
    .batch-col.lyd { background: #f0fdf4; border: 1px solid #86efac; }
    .batch-col.usd { background: #eff6ff; border: 1px solid #93c5fd; }
    .batch-col h4 { margin: 0 0 8px; text-align: center; color: #fff; border-radius: 6px; font-size: .9rem; padding: 5px; font-weight: 800; }
    .batch-col.lyd h4 { background: #16a34a; }
    .batch-col.usd h4 { background: #2563eb; }
    .batch-lines { width: 100%; border-collapse: collapse; }
    .batch-lines td { padding: 4px 0; font-size: .92rem; font-weight: 700; vertical-align: middle; }
    .batch-lines td.lbl { white-space: nowrap; padding-left: 12px; }
    .batch-lines td.amt { text-align: left; white-space: nowrap; direction: ltr; font-variant-numeric: tabular-nums; width: 58%; }
    .batch-lines td.amt.plus { color: #15803d; }
    .batch-lines td.amt.minus { color: #b91c1c; }
    .batch-lines tr.net td { border-top: 1px dashed #94a3b8; padding-top: 7px; font-weight: 900; color: #0f172a; }
    .batch-foot { margin-top: 10px; background: #dcfce7; border: 1px solid #16a34a; border-radius: 6px; text-align: center; padding: 9px; font-weight: 800; color: #14532d; font-size: 1.05rem; white-space: nowrap; }
    .batch-grand { display: flex; gap: 10px; margin-top: 8px; }
    .batch-grand div { flex: 1; color: #fff; border-radius: 10px; text-align: center; padding: 12px; }
    .batch-grand .lyd { background: #1e3a8a; }
    .batch-grand .usd { background: #0f172a; }
    .batch-grand strong { display: block; font-size: 1.35rem; white-space: nowrap; }
    .batch-names { margin-top: 6px; font-size: .78rem; color: #334155; }
    .batch-zero { background: #fff7ed; color: #9a3412; border-radius: 6px; padding: 10px; font-size: .9rem; font-weight: 700; text-align: center; }
    @media print {
        .no-print, .navbar, footer, .btn, .batch-hero, .card-header { display: none !important; }
        .batch-card-h, .batch-col h4, .batch-grand div, .batch-foot { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body { background: #fff; }
    }
</style>
<div class="batch-report">
    <div class="batch-report-head">
        <h2>{{ config('app.company_name', 'شركة القمم العالية القابضة') }}</h2>
        <p>{{ $reportTitle }}</p>
        <p>الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
        <p>{{ count($projectTotals) }} مشروع | {{ $grandEmployees }} موظف</p>
    </div>
    @if($unconvertedUsd > 0)
        <div class="alert alert-warning text-center fw-bold">يوجد {{ number_format($unconvertedUsd, 2) }} دولار بدون سعر صرف، ويظهر كمبلغ مستقل ولا يُضاف على إجمالي الدينار.</div>
    @endif
    @if($projectTotals === [])
        <div class="alert alert-info text-center">لا توجد مبالغ للعرض.</div>
    @else
        @foreach($projectTotals as $id => $project)
            @php
                $lydNet = $project['lyd']['net_salary'] ?? 0;
                $usdNet = $project['usd']['net_salary'] ?? 0;
                $mealLyd = $project['meal_allowance_lyd'] ?? 0;
                $mealUsd = $project['meal_allowance_usd'] ?? 0;
                $separate = $project['meal_allowance_usd_in_lyd'] ?? 0;
                $lydPayable = $lydNet + $separate;
                $showLyd = $currencyHasLines($project['lyd'] ?? [], $mealLyd + $separate);
                $showUsd = $currencyHasLines($project['usd'] ?? [], $mealUsd);
                $isZero = ($project['zero_salary'] ?? false) || (!$showLyd && !$showUsd);
            @endphp
            <div class="batch-card">
                <div class="batch-card-h">
                    {{ $project['project_name'] }} ({{ $project['employee_count'] }} موظف)
                    @if(($project['excluded_count'] ?? 0) > 0)<div style="font-size:.75rem">{{ $project['excluded_count'] }} ممنوع من الصرف</div>@endif
                </div>
                <div class="batch-card-b">
                    @if($isZero)
                        <div class="batch-zero">لا توجد مستحقات للصرف — المرتب الأساسي لهؤلاء الموظفين صفر.</div>
                    @else
                        <div class="batch-cols {{ ($showLyd && $showUsd) ? '' : 'one' }}">
                            @if($showLyd)
                                <div class="batch-col lyd">
                                    <h4>الدينار الليبي (LYD)</h4>
                                    <table class="batch-lines">
                                        @foreach($moneyItems as $key => $label)
                                            @php $value = $project['lyd'][$key] ?? 0; $negative = in_array($key, $negativeKeys, true); @endphp
                                            @if($value != 0)
                                                <tr>
                                                    <td class="lbl">{{ $label }}</td>
                                                    <td class="amt {{ $negative ? 'minus' : 'plus' }}"><bdi dir="ltr">{{ $negative ? '-' : '+' }} {{ number_format(abs($value), 2) }} LYD</bdi></td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        @if($mealLyd > 0)
                                            <tr>
                                                <td class="lbl">بدل الإعاشة</td>
                                                <td class="amt plus"><bdi dir="ltr">+ {{ number_format($mealLyd, 2) }} LYD</bdi></td>
                                            </tr>
                                        @endif
                                        <tr class="net">
                                            <td class="lbl">المرتب الصافي</td>
                                            <td class="amt"><bdi dir="ltr">{{ number_format($lydPayable, 2) }} LYD</bdi></td>
                                        </tr>
                                    </table>
                                </div>
                            @endif
                            @if($showUsd)
                                <div class="batch-col usd">
                                    <h4>الدولار الأمريكي (USD)</h4>
                                    <table class="batch-lines">
                                        @foreach($moneyItems as $key => $label)
                                            @php $value = $project['usd'][$key] ?? 0; $negative = in_array($key, $negativeKeys, true); @endphp
                                            @if($value != 0)
                                                <tr>
                                                    <td class="lbl">{{ $label }}</td>
                                                    <td class="amt {{ $negative ? 'minus' : 'plus' }}"><bdi dir="ltr">{{ $negative ? '-' : '+' }} {{ number_format(abs($value), 2) }} USD</bdi></td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        @if($mealUsd > 0)
                                            <tr>
                                                <td class="lbl">بدل الإعاشة</td>
                                                <td class="amt plus"><bdi dir="ltr">+ {{ number_format($mealUsd, 2) }} USD</bdi></td>
                                            </tr>
                                        @endif
                                        <tr class="net">
                                            <td class="lbl">المرتب الصافي</td>
                                            <td class="amt"><bdi dir="ltr">{{ number_format($usdNet, 2) }} USD</bdi></td>
                                        </tr>
                                    </table>
                                </div>
                            @endif
                        </div>
                        <div class="batch-foot">
                            <bdi dir="ltr">
                                {{ number_format($lydPayable, 2) }} LYD
                                @if($usdNet > 0)
                                    + {{ number_format($usdNet, 2) }} USD
                                @endif
                            </bdi>
                        </div>
                    @endif
                    @if(!empty($names[$id]))
                        <div class="batch-names">{{ implode(' — ', $names[$id]) }}</div>
                    @endif
                </div>
            </div>
        @endforeach
        <div class="batch-grand">
            <div class="lyd"><span>الإجمالي الكلي بالدينار الليبي</span><strong><bdi dir="ltr">{{ number_format($grandLyd, 2) }} LYD</bdi></strong></div>
            @if($grandUsd > 0)
                <div class="usd"><span>الإجمالي الكلي بالدولار الأمريكي</span><strong><bdi dir="ltr">{{ number_format($grandUsd, 2) }} USD</bdi></strong></div>
            @endif
        </div>
    @endif
</div>

<div id="batch-print-sheet" class="d-none">
    <div class="report-header">
        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo">
        <h2>{{ config('app.company_name', 'الشركة') }}</h2>
        <h4>{{ $reportTitle }}</h4>
        <p>الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
        <p><strong>عدد المشاريع:</strong> {{ count($projectTotals) }} | <strong>إجمالي الموظفين:</strong> {{ $grandEmployees }}</p>
    </div>
    @foreach($projectTotals as $project)
        @php
            $lyd = $project['lyd'];
            $usd = $project['usd'];
            $usdNet = $usd['net_salary'] ?? 0;
            $mealLyd = $project['meal_allowance_lyd'] ?? 0;
            $mealUsd = $project['meal_allowance_usd'] ?? 0;
            $mealSeparate = $project['meal_allowance_usd_in_lyd'] ?? 0;
            $lydPayable = ($lyd['net_salary'] ?? 0) + $mealSeparate;
            $showLyd = $currencyHasLines($lyd, $mealLyd + $mealSeparate);
            $showUsd = $currencyHasLines($usd, $mealUsd);
            $isZero = ($project['zero_salary'] ?? false) || (!$showLyd && !$showUsd);
        @endphp
        <div class="print-card">
            <div class="print-title">{{ $project['project_name'] }} ({{ $project['employee_count'] }} موظف)</div>
            @if($isZero)
                <div class="print-zero">لا توجد مستحقات للصرف — المرتب الأساسي لهؤلاء الموظفين صفر.</div>
            @else
                <div class="print-cols {{ ($showLyd && $showUsd) ? '' : 'one' }}">
                    @if($showLyd)
                        <div class="print-lyd">
                            <div class="print-col-h">الدينار الليبي (LYD)</div>
                            <table class="print-lines">
                                @foreach($moneyItems as $key => $label)
                                    @if(($lyd[$key] ?? 0) != 0)
                                        <tr>
                                            <td class="lbl">{{ $label }}</td>
                                            <td class="amt {{ in_array($key, $negativeKeys, true) ? 'minus' : 'plus' }}"><bdi dir="ltr">{{ in_array($key, $negativeKeys, true) ? '-' : '+' }} {{ number_format(abs($lyd[$key]), 2) }} LYD</bdi></td>
                                        </tr>
                                    @endif
                                @endforeach
                                @if($mealLyd > 0)
                                    <tr>
                                        <td class="lbl">بدل الإعاشة</td>
                                        <td class="amt plus"><bdi dir="ltr">+ {{ number_format($mealLyd, 2) }} LYD</bdi></td>
                                    </tr>
                                @endif
                                <tr class="net">
                                    <td class="lbl">المرتب الصافي</td>
                                    <td class="amt"><bdi dir="ltr">{{ number_format($lydPayable, 2) }} LYD</bdi></td>
                                </tr>
                            </table>
                        </div>
                    @endif
                    @if($showUsd)
                        <div class="print-usd">
                            <div class="print-col-h">الدولار الأمريكي (USD)</div>
                            <table class="print-lines">
                                @foreach($moneyItems as $key => $label)
                                    @if(($usd[$key] ?? 0) != 0)
                                        <tr>
                                            <td class="lbl">{{ $label }}</td>
                                            <td class="amt {{ in_array($key, $negativeKeys, true) ? 'minus' : 'plus' }}"><bdi dir="ltr">{{ in_array($key, $negativeKeys, true) ? '-' : '+' }} {{ number_format(abs($usd[$key]), 2) }} USD</bdi></td>
                                        </tr>
                                    @endif
                                @endforeach
                                @if($mealUsd > 0)
                                    <tr>
                                        <td class="lbl">بدل الإعاشة</td>
                                        <td class="amt plus"><bdi dir="ltr">+ {{ number_format($mealUsd, 2) }} USD</bdi></td>
                                    </tr>
                                @endif
                                <tr class="net">
                                    <td class="lbl">المرتب الصافي</td>
                                    <td class="amt"><bdi dir="ltr">{{ number_format($usdNet, 2) }} USD</bdi></td>
                                </tr>
                            </table>
                        </div>
                    @endif
                </div>
                <div class="print-foot">
                    <bdi dir="ltr">{{ number_format($lydPayable, 2) }} LYD @if($usdNet > 0) + {{ number_format($usdNet, 2) }} USD @endif</bdi>
                </div>
            @endif
        </div>
    @endforeach
    <div class="print-grand">
        <div><div>الإجمالي الكلي بالدينار</div><bdi dir="ltr">{{ number_format($grandLyd, 2) }} LYD</bdi></div>
        @if($grandUsd > 0)
            <div><div>الإجمالي الكلي بالدولار</div><bdi dir="ltr">{{ number_format($grandUsd, 2) }} USD</bdi></div>
        @endif
    </div>
    <div class="print-signs">
        <div>مدير الشؤون الإدارية<span></span></div>
        <div>مدير الإدارة المالية<span></span></div>
        <div>مدير المشروعات<span></span></div>
    </div>
</div>
<script type="text/plain" id="batch-print-css">
@@page { size: A4 portrait; margin: 10mm; }
body { font-family: Tahoma, 'Noto Sans Arabic', sans-serif; direction: rtl; color: #111; font-size: 11pt; line-height: 1.45; margin: 0; }
.report-header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 12px; }
.report-header img { max-height: 46px; }
.report-header h2 { margin: 4px 0 2px; font-size: 16pt; }
.report-header h4 { margin: 0 0 4px; font-size: 12pt; }
.report-header p { margin: 2px 0; }
.print-card { border: 1.5px solid #1e3a8a; margin-bottom: 10px; page-break-inside: avoid; }
.print-title { background: #1d4ed8; color: #fff; text-align: center; font-weight: 800; padding: 8px 12px; font-size: 11pt; line-height: 1.4; }
.print-cols { display: table; width: 100%; table-layout: fixed; border-collapse: separate; border-spacing: 8px; }
.print-cols.one { width: 70%; margin: 0 auto; }
.print-lyd, .print-usd { display: table-cell; width: 50%; vertical-align: top; border-radius: 4px; padding: 0 0 8px; }
.print-lyd { background: #f0fdf4; border: 1px solid #16a34a; }
.print-usd { background: #eff6ff; border: 1px solid #2563eb; }
.print-col-h { text-align: center; color: #fff; font-weight: 800; padding: 5px; margin-bottom: 6px; }
.print-lyd .print-col-h { background: #16a34a; }
.print-usd .print-col-h { background: #2563eb; }
.print-lines { width: 100%; border-collapse: collapse; }
.print-lines td { padding: 3px 8px; font-size: 10pt; font-weight: 700; vertical-align: middle; }
.print-lines td.lbl { white-space: nowrap; }
.print-lines td.amt { text-align: left; white-space: nowrap; direction: ltr; font-variant-numeric: tabular-nums; width: 58%; }
.print-lines td.amt.plus { color: #15803d; }
.print-lines td.amt.minus { color: #b91c1c; }
.print-lines tr.net td { border-top: 1px dashed #64748b; padding-top: 6px; font-weight: 900; }
.print-foot { margin: 0 8px 8px; background: #dcfce7; border: 1px solid #16a34a; text-align: center; font-weight: 800; padding: 7px; white-space: nowrap; }
.print-zero { background: #fff7ed; color: #9a3412; text-align: center; font-weight: 800; padding: 12px; }
.print-grand { display: table; width: 100%; table-layout: fixed; border-spacing: 8px 0; margin-top: 6px; }
.print-grand > div { display: table-cell; background: #0f172a; color: #fff; text-align: center; padding: 10px; }
.print-grand bdi { display: block; font-size: 15pt; color: #fde68a; font-weight: 900; white-space: nowrap; }
.print-signs { display: table; width: 100%; margin-top: 28px; }
.print-signs > div { display: table-cell; width: 33%; text-align: center; font-weight: 800; }
.print-signs span { display: block; border-top: 1px dotted #000; margin: 28px 24px 0; }
* { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
</script>
<script>
function printBatchTotals() {
    var sheet = document.getElementById('batch-print-sheet');
    var cssNode = document.getElementById('batch-print-css');
    if (!sheet) return;
    var win = window.open('', '_blank', 'width=900,height=1100');
    if (!win) return;
    var css = cssNode ? cssNode.textContent : '';
    win.document.write('<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="utf-8"><title>{{ $reportTitle }}</title><style>' + css + '</style></head><body>' + sheet.innerHTML + '</body></html>');
    win.document.close();
    win.focus();
    win.onafterprint = function () { win.close(); };
    setTimeout(function () { win.print(); }, 300);
}
</script>
