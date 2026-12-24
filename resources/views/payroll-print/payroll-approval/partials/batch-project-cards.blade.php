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
@endphp
<style>
    .batch-report { font-family: 'Noto Sans Arabic', Tahoma, sans-serif; }
    .batch-report-head { text-align: center; margin-bottom: 14px; }
    .batch-report-head h2 { font-size: 1.35rem; font-weight: 800; margin: 0; color: #0f172a; }
    .batch-report-head p { margin: 2px 0; font-weight: 700; color: #334155; }
    .batch-pair { display: table; width: 100%; table-layout: fixed; border-spacing: 10px 12px; margin-bottom: 4px; }
    .batch-card { display: table-cell; width: 50%; vertical-align: top; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; background: #fff; page-break-inside: avoid; }
    .batch-card-h { background: #1d4ed8; color: #fff; text-align: center; font-weight: 800; padding: 8px 10px; }
    .batch-card-b { padding: 8px; }
    .batch-cols { display: flex; gap: 8px; }
    .batch-col { flex: 1; border-radius: 6px; padding: 6px; }
    .batch-col.lyd { background: #f0fdf4; border-right: 4px solid #16a34a; }
    .batch-col.usd { background: #eff6ff; border-right: 4px solid #2563eb; }
    .batch-col h4 { margin: 0 0 6px; text-align: center; color: #fff; border-radius: 4px; font-size: .85rem; padding: 3px; font-weight: 800; }
    .batch-col.lyd h4 { background: #16a34a; }
    .batch-col.usd h4 { background: #2563eb; }
    .batch-line { display: flex; justify-content: space-between; gap: 8px; font-size: .82rem; font-weight: 700; margin-bottom: 3px; }
    .batch-line b.plus { color: #15803d; }
    .batch-line b.minus { color: #b91c1c; }
    .batch-line bdi, .batch-foot bdi, .batch-grand bdi { unicode-bidi: isolate; }
    .batch-net { margin-top: 6px; padding-top: 4px; border-top: 1px dashed #94a3b8; font-weight: 800; }
    .batch-foot { margin-top: 8px; background: #dcfce7; border: 1px solid #16a34a; border-radius: 6px; text-align: center; padding: 8px; font-weight: 800; color: #14532d; font-size: 1rem; }
    .batch-grand { display: flex; gap: 10px; margin-top: 14px; }
    .batch-grand div { flex: 1; color: #fff; border-radius: 10px; text-align: center; padding: 12px; }
    .batch-grand .lyd { background: #1e3a8a; }
    .batch-grand .usd { background: #0f172a; }
    .batch-grand strong { display: block; font-size: 1.35rem; }
    .batch-names { margin-top: 6px; font-size: .78rem; color: #334155; }
    .batch-zero { background: #fff7ed; color: #9a3412; border-radius: 6px; padding: 6px; font-size: .8rem; font-weight: 700; margin-bottom: 6px; }
    @media print {
        .no-print, .navbar, footer, .btn, .batch-hero, .card-header { display: none !important; }
        .batch-card-h, .batch-col h4, .batch-grand div, .batch-foot { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .batch-pair { page-break-inside: avoid; }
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
        @foreach(array_chunk($projectTotals, 2, true) as $pair)
        <div class="batch-pair">
            @foreach($pair as $id => $project)
                @php
                    $hasLYD = ($project['currency_breakdown']['LYD'] ?? 0) > 0;
                    $hasUSD = ($project['currency_breakdown']['USD'] ?? 0) > 0;
                    $lydNet = $project['lyd']['net_salary'] ?? 0;
                    $usdNet = $project['usd']['net_salary'] ?? 0;
                    $mealLyd = $project['meal_allowance_lyd'] ?? 0;
                    $mealUsd = $project['meal_allowance_usd'] ?? 0;
                    $separate = $project['meal_allowance_usd_in_lyd'] ?? 0;
                    $lydPayable = $lydNet + $separate;
                    $rate = $project['exchange_rate'] ?? 0;
                    $hasRate = ($project['has_exchange_rate'] ?? false) && $rate > 0;
                    $items = ['base_salary' => 'المرتب الأساسي', 'total_penalties' => 'الخصومات', 'total_bonuses' => 'المكافآت', 'total_allowances' => 'العلاوات', 'total_advances' => 'السلف'];
                @endphp
                <div class="batch-card">
                    <div class="batch-card-h">
                        {{ $project['project_name'] }} ({{ $project['employee_count'] }} موظف)
                        @if(($project['excluded_count'] ?? 0) > 0)<div style="font-size:.75rem">{{ $project['excluded_count'] }} ممنوع من الصرف</div>@endif
                    </div>
                    <div class="batch-card-b">
                        @if($project['zero_salary'] ?? false)
                            <div class="batch-zero">الحضور موجود، لكن المرتب الأساسي في ملف هؤلاء الموظفين صفر، لذلك الصافي صفر.</div>
                        @endif
                        <div class="batch-cols">
                            @if($hasLYD)
                                <div class="batch-col lyd">
                                    <h4>الدينار الليبي (LYD)</h4>
                                    @foreach($items as $key => $label)
                                        @php $value = $project['lyd'][$key] ?? 0; $negative = in_array($key, ['total_penalties', 'total_advances'], true); @endphp
                                        @if($value != 0)
                                            <div class="batch-line"><span>{{ $label }}</span><b class="{{ $negative ? 'minus' : 'plus' }}"><bdi dir="ltr">{{ $negative ? '-' : '+' }} {{ number_format(abs($value), 2) }} LYD</bdi></b></div>
                                        @endif
                                    @endforeach
                                    @if($mealLyd > 0)
                                        <div class="batch-line"><span>بدل الإعاشة</span><b class="plus"><bdi dir="ltr">+ {{ number_format($mealLyd, 2) }} LYD</bdi></b></div>
                                    @endif
                                    <div class="batch-line batch-net"><span>المرتب الصافي</span><b><bdi dir="ltr">{{ number_format($lydPayable, 2) }} LYD</bdi></b></div>
                                </div>
                            @endif
                            @if($hasUSD)
                                <div class="batch-col usd">
                                    <h4>الدولار الأمريكي (USD)</h4>
                                    @foreach($items as $key => $label)
                                        @php $value = $project['usd'][$key] ?? 0; $negative = in_array($key, ['total_penalties', 'total_advances'], true); @endphp
                                        @if($value != 0)
                                            <div class="batch-line"><span>{{ $label }}</span><b class="{{ $negative ? 'minus' : 'plus' }}"><bdi dir="ltr">{{ $negative ? '-' : '+' }} {{ number_format(abs($value), 2) }} USD</bdi></b></div>
                                        @endif
                                    @endforeach
                                    @if($mealUsd > 0)
                                        <div class="batch-line"><span>بدل الإعاشة</span><b class="plus"><bdi dir="ltr">+ {{ number_format($mealUsd, 2) }} USD</bdi></b></div>
                                    @endif
                                    <div class="batch-line batch-net"><span>المرتب الصافي</span><b><bdi dir="ltr">{{ number_format($usdNet, 2) }} USD</bdi></b></div>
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
                        @if(!empty($names[$id]))
                            <div class="batch-names">{{ implode(' — ', $names[$id]) }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
            @if(count($pair) < 2)<div class="batch-card" style="border:0;background:transparent"></div>@endif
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
    @foreach(array_chunk($projectTotals, 2, true) as $pair)
        <div class="print-pair">
            @foreach($pair as $project)
                @php
                    $lyd = $project['lyd'];
                    $usd = $project['usd'];
                    $usdNet = $usd['net_salary'] ?? 0;
                    $hasUsdColumn = $usdNet != 0 || collect($usd)->contains(fn ($value) => is_numeric($value) && (float) $value != 0);
                    $mealSeparate = $project['meal_allowance_usd_in_lyd'] ?? 0;
                    $lydPayable = ($lyd['net_salary'] ?? 0) + $mealSeparate;
                    $hasRate = !empty($project['has_exchange_rate']) && ($project['exchange_rate'] ?? 0) > 0;
                    $rate = $project['exchange_rate'] ?? 0;
                @endphp
                <div class="print-card">
                    <div class="print-title">{{ $project['project_name'] }} ({{ $project['employee_count'] }} موظف)</div>
                    <div class="print-cols">
                        <div class="print-lyd">
                            <div class="print-col-h">الدينار الليبي (LYD)</div>
                            @foreach(['base_salary' => 'المرتب الأساسي', 'total_penalties' => 'الخصومات', 'total_bonuses' => 'المكافآت', 'total_allowances' => 'العلاوات', 'total_advances' => 'السلف'] as $key => $label)
                                @if(($lyd[$key] ?? 0) != 0)
                                    <div class="print-line"><span>{{ $label }}</span><bdi dir="ltr">{{ in_array($key, ['total_penalties', 'total_advances']) ? '-' : '+' }} {{ number_format(abs($lyd[$key]), 2) }} LYD</bdi></div>
                                @endif
                            @endforeach
                            @if(($project['meal_allowance_lyd'] ?? 0) > 0)
                                <div class="print-line"><span>بدل الإعاشة</span><bdi dir="ltr">+ {{ number_format($project['meal_allowance_lyd'], 2) }} LYD</bdi></div>
                            @endif
                            <div class="print-line net"><span>المرتب الصافي</span><bdi dir="ltr">{{ number_format($lydPayable, 2) }} LYD</bdi></div>
                        </div>
                        @if($hasUsdColumn)
                        <div class="print-usd">
                            <div class="print-col-h">الدولار الأمريكي (USD)</div>
                            @foreach(['base_salary' => 'المرتب الأساسي', 'total_penalties' => 'الخصومات', 'total_bonuses' => 'المكافآت', 'total_allowances' => 'العلاوات', 'total_advances' => 'السلف'] as $key => $label)
                                @if(($usd[$key] ?? 0) != 0)
                                    <div class="print-line"><span>{{ $label }}</span><bdi dir="ltr">{{ in_array($key, ['total_penalties', 'total_advances']) ? '-' : '+' }} {{ number_format(abs($usd[$key]), 2) }} USD</bdi></div>
                                @endif
                            @endforeach
                            <div class="print-line net"><span>المرتب الصافي</span><bdi dir="ltr">{{ number_format($usdNet, 2) }} USD</bdi></div>
                        </div>
                        @endif
                    </div>
                    <div class="print-foot">
                        <bdi dir="ltr">{{ number_format($lydPayable, 2) }} LYD @if($usdNet > 0) + {{ number_format($usdNet, 2) }} USD @endif</bdi>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
    <div class="print-grand">
        <div><div>الإجمالي الكلي بالدينار</div><bdi dir="ltr">{{ number_format($grandLyd, 2) }} LYD</bdi></div>
        @if($grandUsd > 0)
            <div><div>الإجمالي الكلي بالدولار</div><bdi dir="ltr">{{ number_format($grandUsd, 2) }} USD</bdi></div>
        @endif
    </div>
    <div class="print-signs">
        <div>مدير الشؤون الإدارية<div></div></div>
        <div>مدير الإدارة المالية<div></div></div>
        <div>مدير المشروعات<div></div></div>
    </div>
</div>
<script>
function printBatchTotals() {
    var sheet = document.getElementById('batch-print-sheet');
    if (!sheet) return;
    var win = window.open('', '_blank', 'width=1000,height=700');
    if (!win) return;
    win.document.write('<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="utf-8"><title>{{ $reportTitle }}</title><style>@page{size:A4 portrait;margin:12mm}body{font-family:Tahoma,sans-serif;direction:rtl;color:#000;font-size:10pt;line-height:1.55}.report-header{text-align:center;border-bottom:2px solid #000;margin-bottom:12px}.report-header img{max-height:42px}.print-pair{display:table;width:100%;table-layout:fixed;margin-bottom:14px}.print-card{display:table-cell;width:50%;vertical-align:top;border:1px solid #999;padding:8px}.print-title{background:#2980b9;color:#fff;text-align:center;font-weight:bold;padding:6px}.print-cols{display:flex;gap:8px;margin-top:8px}.print-lyd,.print-usd{flex:1;border:1px solid #4caf50;padding:6px}.print-usd{border-color:#2196f3}.print-col-h{text-align:center;color:#fff;font-weight:bold;margin-bottom:4px;padding:3px}.print-lyd .print-col-h{background:#4caf50}.print-usd .print-col-h{background:#2196f3}.print-line{display:flex;justify-content:space-between;gap:10px;font-size:9.5pt;line-height:1.7;margin:2px 0}.print-line.net{border-top:1px dashed #999;font-weight:bold;margin-top:6px;padding-top:3px}.print-foot{margin-top:8px;background:#d4edda;border:1px solid #28a745;text-align:center;font-weight:bold;padding:6px}.print-grand{display:flex;gap:8px;margin-top:14px}.print-grand>div{flex:1;background:#2c3e50;color:#fff;text-align:center;padding:8px}.print-grand bdi{display:block;font-size:16pt;color:#ffcc80;font-weight:900}.print-signs{display:flex;justify-content:space-between;margin-top:36px}.print-signs>div{width:30%;text-align:center;font-weight:bold}.print-signs>div>div{border-top:1px dotted #000;margin-top:36px}</style></head><body>' + sheet.innerHTML + '</body></html>');
    win.document.close();
    win.focus();
    win.onafterprint = function () { win.close(); };
    setTimeout(function () { win.print(); }, 300);
}
</script>
