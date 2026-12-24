@extends('layouts.app')
@section('title', 'تفصيل الموظفين المختارين')
@section('content')
<style>
    .detail-project { border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden; margin-bottom: 16px; }
    .detail-head { background: #1e3a8a; color: #fff; text-align: center; padding: 12px; }
    .detail-head h3 { margin: 0 0 6px; font-size: 1.15rem; font-weight: 800; }
    .detail-amounts { display: flex; justify-content: center; gap: 18px; font-size: 1.15rem; font-weight: 800; }
    .detail-stats { display: flex; gap: 8px; margin-bottom: 10px; page-break-after: avoid; break-after: avoid; }
    .detail-stats div { flex: 1; background: #0f172a; color: #fff; border-radius: 10px; text-align: center; padding: 6px 8px; }
    .detail-stats bdi { display: block; font-size: 1.05rem; font-weight: 900; color: #fde68a; }
    .detail-table { margin: 0; }
    .detail-table th, .detail-table td { text-align: center; vertical-align: middle; }
    .detail-table td.money, .detail-table th { white-space: nowrap; }
    @media print {
        .no-print, .navbar, footer, .btn, .batch-hero { display: none !important; }
        .detail-head, .detail-table thead, .detail-stats div { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .detail-stats { margin: 0 0 6px; }
        .detail-stats div { padding: 3px 6px; }
        .detail-stats bdi { font-size: 11pt; }
        .detail-head { page-break-after: avoid; break-after: avoid; }
        .detail-project { overflow: visible; page-break-inside: auto; break-inside: auto; }
        .detail-table { font-size: 10pt; }
        @page { size: A4 landscape; margin: 10mm; }
    }
</style>
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'تفصيل الموظفين المختارين',
        'subtitle' => 'تقرير عرض للادارة قبل الاعتماد',
        'pills' => [\Carbon\Carbon::parse($month)->translatedFormat('F Y')],
    ])
    @php
        $statEmployees = 0; $statLyd = 0; $statUsd = 0;
        foreach ($groups as $statGroup) {
            foreach ($statGroup['rows'] as $statRow) {
                $statEmployees++;
                if ($statRow['excluded_from_payroll'] ?? false) continue;
                if (($statRow['currency'] ?? 'LYD') === 'USD') $statUsd += (float) ($statRow['net_salary'] ?? 0);
                else $statLyd += (float) ($statRow['net_salary'] ?? 0);
            }
        }
    @endphp
    <div class="detail-stats">
        <div><span>المشاريع</span><bdi dir="ltr">{{ count($groups) }}</bdi></div>
        <div><span>الموظفون</span><bdi dir="ltr">{{ $statEmployees }}</bdi></div>
        <div><span>إجمالي الدينار</span><bdi dir="ltr">{{ number_format($statLyd, 2) }} LYD</bdi></div>
        <div><span>إجمالي الدولار</span><bdi dir="ltr">{{ number_format($statUsd, 2) }} USD</bdi></div>
    </div>
    <div class="d-flex gap-2 no-print mb-3">
        <input id="detailSearch" class="form-control" placeholder="بحث بالاسم أو القسم أو الرقم الوظيفي">
        <button class="btn btn-dark" type="button" onclick="window.print()">طباعة التفصيل</button>
    </div>
    @foreach($groups as $group)
        @php
            $show = ['penalties' => false, 'advances' => false, 'rewards' => false, 'meal' => false];
            $lyd = 0;
            $usd = 0;
            $payable = 0;
            foreach ($group['rows'] as $row) {
                if (($row['total_penalties'] ?? 0) != 0) $show['penalties'] = true;
                if (($row['total_advances'] ?? 0) != 0) $show['advances'] = true;
                if ((($row['total_bonuses'] ?? 0) + ($row['total_allowances'] ?? 0)) != 0) $show['rewards'] = true;
                $meal = \App\Support\MealAllowanceAmounts::fromRow($row);
                if (($meal['lyd'] + $meal['usd']) > 0) $show['meal'] = true;
                if ($row['excluded_from_payroll'] ?? false) continue;
                $payable++;
                if (($row['currency'] ?? 'LYD') === 'USD') $usd += (float) ($row['net_salary'] ?? 0);
                else $lyd += (float) ($row['net_salary'] ?? 0);
            }
        @endphp
        <section class="detail-project">
            <div class="detail-head">
                <h3>{{ $group['project'] }} — {{ count($group['rows']) }} موظف</h3>
                <div class="detail-amounts">
                    <bdi dir="ltr">{{ number_format($lyd, 2) }} LYD</bdi>
                    @if($usd > 0)<bdi dir="ltr">{{ number_format($usd, 2) }} USD</bdi>@endif
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle detail-table mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>الموظف</th>
                            <th>القسم</th>
                            <th>العملة</th>
                            <th>الراتب</th>
                            @if($show['penalties'])<th>الخصومات</th>@endif
                            @if($show['advances'])<th>السلف</th>@endif
                            @if($show['rewards'])<th>المكافآت والعلاوات</th>@endif
                            @if($show['meal'])<th>الإعاشة</th>@endif
                            <th>الصافي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($group['rows'] as $index => $row)
                            @php $meal = \App\Support\MealAllowanceAmounts::fromRow($row); @endphp
                            <tr class="detail-row" data-search="{{ $row['employee_name'] }} {{ $row['department_name'] ?? '' }} {{ $row['job_number'] ?? '' }} {{ $row['employee_id'] ?? '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">
                                    {{ $row['employee_name'] }}
                                    <div class="text-muted" style="font-size:.8rem">{{ $row['job_number'] ?: ($row['employee_id'] ?? '') }}</div>
                                </td>
                                <td>{{ $row['department_name'] ?? '-' }}</td>
                                <td>{{ $row['currency'] ?? '' }}</td>
                                <td class="money"><bdi dir="ltr">{{ number_format($row['base_salary'] ?? 0, 2) }}</bdi></td>
                                @if($show['penalties'])<td class="money"><bdi dir="ltr">{{ number_format($row['total_penalties'] ?? 0, 2) }}</bdi></td>@endif
                                @if($show['advances'])<td class="money"><bdi dir="ltr">{{ number_format($row['total_advances'] ?? 0, 2) }}</bdi></td>@endif
                                @if($show['rewards'])<td class="money"><bdi dir="ltr">{{ number_format(($row['total_bonuses'] ?? 0) + ($row['total_allowances'] ?? 0), 2) }}</bdi></td>@endif
                                @if($show['meal'])
                                    <td class="money">
                                        @if(($meal['lyd'] + $meal['usd']) > 0)
                                            <bdi dir="ltr">{{ number_format($meal['separate'] ? $meal['lyd'] : ($row['meal_allowance'] ?? 0), 2) }} {{ $meal['separate'] ? 'LYD' : ($row['currency'] ?? '') }}</bdi>
                                        @else — @endif
                                    </td>
                                @endif
                                <td class="fw-bold money">
                                    @if($row['excluded_from_payroll'] ?? false)
                                        <span class="text-danger">مستثنى من الصرف</span>
                                    @else
                                        <bdi dir="ltr">{{ number_format($row['net_salary'] ?? 0, 2) }} {{ $row['currency'] ?? '' }}</bdi>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
</div>
<script>
window.addEventListener('afterprint', function () { window.close(); });
document.getElementById('detailSearch').addEventListener('input', function () {
    var query = this.value.trim();
    document.querySelectorAll('.detail-project').forEach(function (section) {
        var visible = 0;
        section.querySelectorAll('.detail-row').forEach(function (row) {
            var match = (row.getAttribute('data-search') || '').indexOf(query) !== -1;
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        section.style.display = visible ? '' : 'none';
    });
});
</script>
@endsection
