@extends('layouts.app')

@section('title', 'تقرير التزام الموظف')

@php
    $r = $report;
    $emp = $r['employee'] ?? null;
@endphp

@section('content')
<style>
.card:has(.cm-page) { background: transparent !important; border: 0 !important; box-shadow: none !important; }
.cm-page { font-family: Cairo, sans-serif; color: #122033; }
.cm-hero {
    background: linear-gradient(135deg, #0b1c33 0%, #12385f 58%, #0a2f52 100%);
    color: #fff; border-radius: 24px; padding: 22px 24px 20px;
    border-bottom: 4px solid #c9a24b; margin-bottom: 16px;
}
.cm-hero h1 { margin: 0; font-size: 1.45rem; font-weight: 900; }
.cm-hero p { margin: 6px 0 0; color: #d7e3f0; font-weight: 700; }
.cm-filters {
    background: #fff; border: 1px solid #e6edf5; border-radius: 20px;
    padding: 16px; margin-bottom: 16px; box-shadow: 0 10px 28px rgba(11,28,51,.06);
}
.cm-label { display: block; font-weight: 800; color: #0a2f52; margin-bottom: 6px; font-size: 13px; }
.cm-filters .form-select, .cm-filters .form-control {
    min-height: 44px; border-radius: 12px; font-weight: 700;
}
.cm-sheet { background: #fff; border: 1px solid #e6edf5; border-radius: 24px; overflow: hidden; box-shadow: 0 16px 40px rgba(11,28,51,.08); }
.cm-person {
    display: flex; gap: 12px; align-items: center; flex-wrap: wrap;
    padding: 12px 16px; background: linear-gradient(135deg, #0b1c33, #163a6b); color: #fff;
}
.cm-photo { width: 64px; height: 76px; border-radius: 10px; overflow: hidden; border: 2px solid #c9a24b; background: #dbe4ee; flex-shrink: 0; }
.cm-photo img { width: 100%; height: 100%; object-fit: cover; }
.cm-photo .ph { width: 100%; height: 100%; display: grid; place-items: center; color: #0a2f52; font-size: 22px; font-weight: 900; }
.cm-person h2 { margin: 0 0 2px; font-size: 1.15rem; font-weight: 900; }
.cm-person .meta { color: #d7e3f0; font-weight: 700; font-size: 13px; }
.cm-pills { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 6px; }
.cm-pill { background: rgba(255,255,255,.1); border: 1px solid rgba(245,215,138,.35); color: #f5d78a; border-radius: 999px; padding: 1px 8px; font-size: 11px; font-weight: 800; }
.cm-grade {
    margin-inline-start: auto; min-width: 108px; text-align: center;
    background: rgba(255,255,255,.08); border: 1px solid rgba(245,215,138,.35);
    border-radius: 12px; padding: 6px 10px;
}
.cm-grade small { display: block; font-size: 10px; font-weight: 800; opacity: .75; }
.cm-grade b { display: block; font-size: 1.35rem; color: #f5d78a; line-height: 1.2; }
.cm-grade span { font-size: 12px; font-weight: 800; }
.cm-explain { font-size: 12px; font-weight: 700; color: #475569; margin: -6px 0 14px; line-height: 1.7; }
.cm-grade.excellent b { color: #86efac; }
.cm-grade.good b { color: #f5d78a; }
.cm-grade.mid b { color: #fdba74; }
.cm-grade.weak b { color: #fca5a5; }
.cm-body { padding: 16px 18px 22px; }
.cm-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; margin-bottom: 16px; }
.cm-kpi { border-radius: 16px; padding: 12px; color: #fff; min-height: 92px; }
.cm-kpi span { display: block; font-size: 12px; font-weight: 800; opacity: .9; }
.cm-kpi b { display: block; margin-top: 4px; font-size: 1.35rem; }
.cm-kpi small { display: block; margin-top: 2px; opacity: .8; font-weight: 700; }
.cm-kpi.navy { background: #1d4f86; }
.cm-kpi.teal { background: #0f766e; }
.cm-kpi.gold { background: #c9a24b; color: #0b1c33; }
.cm-kpi.cyan { background: #0e7490; }
.cm-kpi.red { background: #b42318; }
.cm-kpi.slate { background: #334155; }
.cm-sec { border: 1px solid #e6edf5; border-radius: 18px; overflow: hidden; margin-bottom: 14px; }
.cm-sec h3 {
    margin: 0; padding: 11px 14px; font-size: .95rem; font-weight: 900; color: #fff;
    background: linear-gradient(135deg, #0b1c33, #163a6b);
}
.cm-sec h3 i { color: #f5d78a; margin-inline-end: 8px; }
.cm-pad { padding: 12px 14px; }
.cm-bars .row-bar { display: grid; grid-template-columns: 120px 1fr 46px; gap: 8px; align-items: center; margin-bottom: 8px; font-weight: 800; font-size: 13px; }
.cm-bars .track { height: 10px; background: #eef3f8; border-radius: 999px; overflow: hidden; }
.cm-bars .fill { height: 100%; border-radius: 999px; background: #0a2f52; }
.cm-bars .fill.late { background: #c9a24b; }
.cm-bars .fill.absent { background: #b42318; }
.cm-bars .fill.leave { background: #0e7490; }
.cm-bars .fill.present { background: #0f766e; }
.cm-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.cm-table th { background: #0a2f52; color: #f5d78a; padding: 8px; text-align: center; }
.cm-table td { padding: 8px; border-bottom: 1px solid #eef2f7; text-align: center; font-weight: 700; }
.cm-table tr:nth-child(even) td { background: #f7fafc; }
.cm-empty { padding: 18px; text-align: center; color: #64748b; font-weight: 700; }
.cm-chips { display: flex; flex-wrap: wrap; gap: 8px; }
.cm-chip { border-radius: 999px; padding: 6px 12px; font-weight: 800; font-size: 12px; }
.cm-chip.bad { background: #fef2f2; color: #b42318; border: 1px solid #fecaca; }
.cm-chip.ok { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.cm-flags { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
.cm-flag {
    display: inline-flex; align-items: center; gap: 8px;
    background: #fff; border: 1px solid #e6edf5; border-radius: 999px;
    padding: 5px 12px 5px 5px; font-size: 12.5px; font-weight: 800; color: #0a2f52;
    box-shadow: 0 6px 16px rgba(11,28,51,.06);
}
.cm-flag .ico {
    width: 28px; height: 28px; border-radius: 50%;
    display: grid; place-items: center; color: #fff; font-size: 12px; flex-shrink: 0;
}
.cm-flag.warn { background: #fffaf0; border-color: #ead9a8; }
.cm-flag.warn .ico { background: #c9a24b; }
.cm-flag.bad { background: #fff7f6; border-color: #f0c4c0; }
.cm-flag.bad .ico { background: #b42318; }
.cm-flag.info { background: #f3fafb; border-color: #b7dce3; }
.cm-flag.info .ico { background: #0e7490; }
.cm-flag.file { background: #f4f7fb; border-color: #c9d7e8; }
.cm-flag.file .ico { background: #1d4f86; }
.cm-flag.muted { background: #f8fafc; border-color: #d9e3ee; }
.cm-flag.muted .ico { background: #64748b; }
.cm-salary { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.cm-salary .box { background: #f7fafc; border: 1px solid #e6edf5; border-radius: 14px; padding: 12px; text-align: center; }
.cm-salary .box b { display: block; font-size: 1.25rem; color: #0a2f52; }
.cm-sum { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 8px; margin-bottom: 10px; }
.cm-sum .box {
    border: 1px solid #e6edf5; border-radius: 14px; padding: 10px 12px;
    background: #f7fafc; display: flex; justify-content: space-between; gap: 8px; align-items: center;
}
.cm-sum .box.penalty { background: #fff7f6; border-color: #f0c4c0; }
.cm-sum .box.bonus { background: #f3fbf6; border-color: #b7e4c7; }
.cm-sum .box.total { background: #0a2f52; color: #fff; border-color: #0a2f52; }
.cm-sum .box.total b, .cm-sum .box.total small { color: #f5d78a; }
.cm-sum span { font-weight: 800; color: #0a2f52; }
.cm-sum small { display: block; font-size: 11px; color: #64748b; font-weight: 700; }
.cm-sum b { font-size: 1.05rem; color: #b42318; white-space: nowrap; }
.cm-sum .box.bonus b { color: #047857; }
.cm-sum .box.total span { color: #fff; }
.cm-actions { display: flex; gap: 8px; flex-wrap: wrap; }
@media print {
    .cm-filters, .cm-actions, .emp-toolbar, nav, footer, .hrms-topbar, .cm-hero { display: none !important; }
    .cm-hero, .cm-sheet { box-shadow: none !important; }
    .cm-page { margin: 0; }
    .cm-person { padding: 8px 0 !important; background: #fff !important; color: #122033 !important; border-bottom: 2px solid #0a2f52; }
    .cm-person h2, .cm-person .meta, .cm-pill { color: #122033 !important; border-color: #d9e3ee; }
    .cm-photo { width: 46px; height: 54px; }
    .cm-grade { background: #f7fafc; border: 2px solid #0a2f52; }
    .cm-grade b { color: #0a2f52 !important; font-size: 1.1rem; }
}
@media (max-width: 768px) {
    .cm-salary { grid-template-columns: 1fr; }
    .cm-grade { margin-inline-start: 0; width: 100%; }
}
</style>

<div class="cm-page">
    <div class="cm-hero no-print">
        <h1>تقرير التزام الموظف</h1>
        <p>اختر المشروع ثم الموظف والفترة لعرض الالتزام والحضور والإجازات والراتب ونواقص الملف.</p>
    </div>

    <form class="cm-filters no-print" method="get" action="{{ route('employees.commitment-report') }}" id="commitmentForm">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="cm-label">المشروع</label>
                <select name="project_id" id="project_id" class="form-select" required>
                    <option value="">اختر المشروع</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected((int)$projectId === (int)$project->id)>{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="cm-label">الموظف</label>
                <select name="employee_id" id="employee_id" class="form-select cm-emp-select" required data-placeholder="ابحث بالاسم أو الرقم الوظيفي">
                    <option value="">اختر الموظف</option>
                    @foreach($projectEmployees as $pe)
                        <option value="{{ $pe->id }}" @selected((int)$employeeId === (int)$pe->id)>
                            {{ $pe->name }} — {{ $pe->job_number ?: $pe->id }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="cm-label">من</label>
                <input type="date" name="from" class="form-control" value="{{ $from }}" required>
            </div>
            <div class="col-md-2">
                <label class="cm-label">إلى</label>
                <input type="date" name="to" class="form-control" value="{{ $to }}" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100" type="submit" style="min-height:44px;border-radius:12px;font-weight:800;">عرض التقرير</button>
            </div>
        </div>
    </form>

    @if(!$r)
        <div class="cm-sheet">
            <div class="cm-empty">
                <i class="fas fa-user-check fa-2x mb-3" style="color:#c9a24b;"></i>
                <div>اختر مشروعاً وموظفاً والفترة ثم اضغط عرض التقرير.</div>
            </div>
        </div>
    @else
        <div class="cm-actions no-print mb-3">
            <a class="btn btn-dark rounded-pill" href="{{ route('employees.commitment-print', ['project_id' => $projectId, 'employee_id' => $employeeId, 'from' => $from, 'to' => $to]) }}" target="_blank"><i class="fas fa-print me-1"></i> طباعة</a>
            <a class="btn btn-outline-secondary rounded-pill" href="{{ route('employees.show', $emp) }}">ملف الموظف</a>
        </div>

        <article class="cm-sheet">
            <div class="cm-person">
                <div class="cm-photo">
                    @if($r['photo'])
                        <img src="{{ $r['photo'] }}" alt="{{ $emp->name }}">
                    @else
                        <div class="ph">{{ mb_substr($emp->name, 0, 1) }}</div>
                    @endif
                </div>
                <div>
                    <h2>{{ $emp->name }}</h2>
                    <div class="meta">{{ $emp->job_title ?: '—' }} — {{ $emp->project->name ?? '—' }}</div>
                    <div class="cm-pills">
                        <span class="cm-pill">{{ $emp->is_active ? 'على رأس العمل' : 'منتهي الخدمة' }}</span>
                        <span class="cm-pill">{{ $emp->department->name ?? 'بدون قسم' }}</span>
                        @if($emp->shift)<span class="cm-pill">{{ $emp->shift->name }}</span>@endif
                        <span class="cm-pill">من {{ $r['from']->format('d/m/Y') }} إلى {{ $r['to']->format('d/m/Y') }}</span>
                        <span class="cm-pill">{{ (int) $r['days'] }} يوم</span>
                    </div>
                </div>
                <div class="cm-grade {{ $r['grade']['key'] }}">
                    <small>نسبة الالتزام</small>
                    <b>{{ $r['score'] !== null ? $r['score'].'%' : '—' }}</b>
                    <span>{{ $r['grade']['label'] }}</span>
                </div>
            </div>

            <div class="cm-body">
                @if($r['alerts'])
                    <div class="cm-flags">
                        @foreach($r['alerts'] as $alert)
                            <span class="cm-flag {{ $alert['type'] }}">
                                <span class="ico"><i class="fas {{ $alert['icon'] ?? 'fa-circle-exclamation' }}"></i></span>
                                {{ $alert['text'] }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="cm-kpis">
                    <div class="cm-kpi teal"><span>أيام الحضور</span><b>{{ $r['workDays'] }}</b><small>حضور مسجّل خلال الفترة</small></div>
                    <div class="cm-kpi gold"><span>تأخير</span><b>{{ $r['statusCounts']['late'] }}</b><small>{{ $r['lateMinutes'] }} دقيقة</small></div>
                    <div class="cm-kpi red"><span>غياب</span><b>{{ $r['statusCounts']['absent'] }}</b><small>بدون عذر مسجّل</small></div>
                    <div class="cm-kpi cyan"><span>إجازات الفترة</span><b>{{ $r['leaveDaysInRange'] }}</b><small>{{ $r['leaves']->count() }} طلب معتمد</small></div>
                    <div class="cm-kpi navy"><span>مهمة / إضافي</span><b>{{ $r['statusCounts']['on_mission'] }}</b><small>{{ round($r['overtimeMinutes']/60, 1) }} ساعة إضافي</small></div>
                    <div class="cm-kpi slate"><span>نسبة الالتزام</span><b>{{ $r['score'] !== null ? $r['score'].'%' : '—' }}</b><small>{{ $r['grade']['label'] }}</small></div>
                </div>
                <div class="cm-explain">
                    نسبة الالتزام رقم واحد: تبدأ من نسبة الحضور ثم تُخصم أيام التأخير والانصراف المبكر ونقص البصمة.
                    {{ $r['scoreExplain'] }}.
                </div>

                <section class="cm-sec">
                    <h3><i class="fas fa-chart-column"></i> تفصيل الحضور خلال الفترة</h3>
                    <div class="cm-pad cm-bars">
                        @forelse($r['breakdown'] as $row)
                            <div class="row-bar">
                                <div>{{ $row['label'] }}</div>
                                <div class="track"><div class="fill {{ $row['key'] }}" style="width: {{ $row['bar'] }}%"></div></div>
                                <div>{{ $row['count'] }}</div>
                            </div>
                        @empty
                            <div class="cm-empty">لا توجد سجلات حضور في هذه الفترة</div>
                        @endforelse
                        <div class="mt-2" style="font-size:12px;font-weight:700;color:#64748b;">
                            بصمة ناقصة: {{ $r['noFingerprint'] }} —
                            أيام بدون سجل (عدا الجمعة): {{ $r['unrecorded'] }} —
                            إجازة مرضية: {{ $r['statusCounts']['sick_leave'] }} —
                            بدون مرتب: {{ $r['statusCounts']['unpaid_leave'] }}
                        </div>
                    </div>
                </section>

                <section class="cm-sec">
                    <h3><i class="fas fa-umbrella-beach"></i> الإجازات المعتمدة المتداخلة مع الفترة</h3>
                    @if($r['leaves']->isEmpty())
                        <div class="cm-empty">لا توجد إجازات معتمدة في هذه الفترة</div>
                    @else
                        <table class="cm-table">
                            <thead>
                                <tr>
                                    <th>النوع</th>
                                    <th>من</th>
                                    <th>إلى</th>
                                    <th>الأيام داخل الفترة</th>
                                    <th>السبب</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($r['leaves'] as $leave)
                                    @php
                                        $ls = \Carbon\Carbon::parse($leave->start_date)->max($r['from']);
                                        $le = \Carbon\Carbon::parse($leave->end_date)->min($r['to']);
                                        $ldays = $le->gte($ls) ? (int) $ls->startOfDay()->diffInDays($le->copy()->startOfDay()) + 1 : 0;
                                        $types = ['annual'=>'سنوية','sick'=>'مرضية','official'=>'رسمية','unpaid'=>'بدون مرتب','other'=>'أخرى'];
                                    @endphp
                                    <tr>
                                        <td>{{ $types[$leave->type] ?? $leave->type }}</td>
                                        <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d/m/Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($leave->end_date)->format('d/m/Y') }}</td>
                                        <td>{{ $ldays }}</td>
                                        <td>{{ $leave->reason ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </section>

                <section class="cm-sec">
                    <h3><i class="fas fa-money-bill-wave"></i> الراتب الحالي وتغييرات الراتب</h3>
                    <div class="cm-pad">
                        @if(!$r['canSeeSalary'])
                            <div class="cm-empty">لا توجد صلاحية لعرض الراتب، أو الراتب مخفي لهذا الموظف.</div>
                        @else
                            <div class="cm-salary mb-3">
                                <div class="box">
                                    <span>الراتب الحالي</span>
                                    <b>{{ $emp->base_salary !== null ? number_format($emp->base_salary, 2).' '.($emp->currency ?: '') : '—' }}</b>
                                </div>
                                <div class="box no-print">
                                    <span>تغييرات الراتب المسجّلة</span>
                                    <b>{{ $r['salaryChanges']->count() }}</b>
                                </div>
                            </div>
                            @if($r['salaryChanges']->isEmpty())
                                <div class="cm-empty no-print">لا توجد حركات تغيير راتب مسجّلة</div>
                            @else
                                <table class="cm-table no-print">
                                    <thead>
                                        <tr>
                                            <th>التاريخ</th>
                                            <th>من</th>
                                            <th>إلى</th>
                                            <th>السبب</th>
                                            <th>بواسطة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($r['salaryChanges'] as $change)
                                            @php $inRange = optional($change->change_date)->toDateString() >= $from && optional($change->change_date)->toDateString() <= $to; @endphp
                                            <tr style="{{ $inRange ? 'outline:2px solid #c9a24b;' : '' }}">
                                                <td>{{ optional($change->change_date)->format('d/m/Y') ?: '—' }}</td>
                                                <td>{{ $change->old_value }}</td>
                                                <td>{{ $change->new_value }}</td>
                                                <td>{{ $change->reason ?: '—' }}</td>
                                                <td>{{ optional($change->changer)->name ?: '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        @endif
                    </div>
                </section>

                <section class="cm-sec">
                    <h3><i class="fas fa-folder-open"></i> نواقص الملف والأوراق</h3>
                    <div class="cm-pad">
                        @if($r['gaps']['total'] === 0)
                            <div class="cm-empty" style="color:#047857;">الملف مكتمل — لا توجد نواقص ظاهرة</div>
                        @else
                            <div class="cm-chips mb-2">
                                @foreach($r['gaps']['fields'] as $field)
                                    <span class="cm-chip bad">بيان: {{ $field }}</span>
                                @endforeach
                                @foreach($r['gaps']['documents'] as $doc)
                                    <span class="cm-chip bad">مستند: {{ $doc }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($r['gaps']['existing'])
                            <div class="cm-chips mt-2">
                                @foreach($r['gaps']['existing'] as $doc)
                                    <span class="cm-chip ok">موجود: {{ $doc }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>

                <section class="cm-sec">
                    <h3><i class="fas fa-scale-balanced"></i> الخصومات والمكافآت خلال الفترة</h3>
                    @if($r['penalties']->isEmpty() && $r['bonuses']->isEmpty())
                        <div class="cm-empty">لا توجد خصومات أو مكافآت في هذه الفترة</div>
                    @else
                        <div class="cm-pad">
                            @if($r['penaltyGroups'])
                                <div class="cm-sum">
                                    @foreach($r['penaltyGroups'] as $group)
                                        <div class="box penalty">
                                            <div>
                                                <span>{{ $group['label'] }}</span>
                                                <small>{{ $group['qtyText'] }} · {{ $group['count'] }} {{ $group['count'] == 1 ? 'خصم' : 'خصومات' }}
                                                    @if($group['from'])
                                                        · من {{ $group['from']->format('d/m') }} إلى {{ $group['to']->format('d/m') }}
                                                    @endif
                                                </small>
                                            </div>
                                            <b>{{ number_format($group['amount'], 2) }}</b>
                                        </div>
                                    @endforeach
                                    <div class="box total">
                                        <div>
                                            <span>إجمالي الخصومات</span>
                                            <small>{{ $r['penalties']->count() }} حركة مجمّعة في {{ count($r['penaltyGroups']) }} بنود</small>
                                        </div>
                                        <b>{{ number_format($r['penaltyTotal'], 2) }}</b>
                                    </div>
                                </div>
                            @endif
                            @if($r['bonusGroups'])
                                <div class="cm-sum">
                                    @foreach($r['bonusGroups'] as $group)
                                        <div class="box bonus">
                                            <div>
                                                <span>{{ $group['label'] }}</span>
                                                <small>{{ $group['qtyText'] }} · {{ $group['count'] }} مكافأة</small>
                                            </div>
                                            <b>{{ number_format($group['amount'], 2) }}</b>
                                        </div>
                                    @endforeach
                                    <div class="box total">
                                        <div>
                                            <span>إجمالي المكافآت</span>
                                            <small>{{ $r['bonuses']->count() }} حركة</small>
                                        </div>
                                        <b>{{ number_format($r['bonusTotal'], 2) }}</b>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </section>

                <div class="d-flex flex-wrap justify-content-between" style="font-size:12px;font-weight:700;color:#64748b;">
                    <div>الرقم الوظيفي: {{ $emp->job_number ?: ('EMP-'.$emp->id) }} — مدة الخدمة: {{ $r['serviceText'] }}</div>
                    <div>التعيين: {{ $r['hireDate'] ? $r['hireDate']->format('d/m/Y') : '—' }} — آخر حضور في الفترة: {{ $r['lastAttendance'] ? \Carbon\Carbon::parse($r['lastAttendance']->date)->format('d/m/Y') : '—' }}</div>
                </div>
            </div>
        </article>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(function () {
    var url = @json(route('employees.commitment-employees'));
    var current = @json((string) $employeeId);
    var $project = $('#project_id');
    var $employee = $('#employee_id');

    function bindEmployeeSearch() {
        if (!$employee.length || !$.fn.select2) return;
        if ($employee.hasClass('select2-hidden-accessible')) {
            try { $employee.select2('destroy'); } catch (e) {}
        }
        $employee.select2({
            width: '100%',
            dir: 'rtl',
            placeholder: 'ابحث بالاسم أو الرقم الوظيفي',
            allowClear: true,
            minimumResultsForSearch: 0,
            dropdownParent: $(document.body),
            language: {
                noResults: function () { return 'لا توجد نتائج'; },
                searching: function () { return 'جاري البحث...'; }
            }
        });
    }

    function fillEmployees(rows) {
        $employee.empty().append($('<option>', { value: '', text: 'اختر الموظف' }));
        (rows || []).forEach(function (row) {
            $employee.append($('<option>', {
                value: row.id,
                text: row.text,
                selected: String(row.id) === String(current)
            }));
        });
        bindEmployeeSearch();
    }

    bindEmployeeSearch();

    $project.on('change', function () {
        current = '';
        var id = $(this).val();
        if (!id) {
            fillEmployees([]);
            return;
        }
        $employee.empty().append($('<option>', { value: '', text: 'جاري التحميل...' }));
        bindEmployeeSearch();
        $.getJSON(url, { project_id: id })
            .done(fillEmployees)
            .fail(function () {
                fillEmployees([]);
                $employee.empty().append($('<option>', { value: '', text: 'تعذر جلب الموظفين' }));
                bindEmployeeSearch();
            });
    });
});
</script>
@endpush
