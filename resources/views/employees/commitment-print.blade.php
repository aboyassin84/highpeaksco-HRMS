@php
    $r = $report;
    $emp = $r['employee'];
    $company = config('app.company_name', 'شركة القمم العالية القابضة');
    $jobNumber = $emp->job_number ?: ('EMP-'.$emp->id);
    $leaveTypes = ['annual'=>'سنوية','sick'=>'مرضية','official'=>'رسمية','unpaid'=>'بدون مرتب','other'=>'أخرى'];
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير التزام الموظف — {{ $emp->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/hrms-print.css') }}?v=20261225t">
</head>
<body class="hp-print">
    <div class="hp-toolbar no-print">
        <button type="button" class="is-print" onclick="window.print()">طباعة</button>
        <button type="button" class="is-close" onclick="window.close()">إغلاق</button>
    </div>

    <article class="hp-sheet">
        <header class="hp-head is-compact">
            <div class="hp-head-side">
                <div>التاريخ: {{ now()->format('d/m/Y H:i') }}</div>
                <div>الرقم الوظيفي: {{ $jobNumber }}</div>
            </div>
            <div class="hp-brand">
                <div class="hp-logo">
                    <img src="{{ asset('img/logoo.jpg') }}" alt="الشعار" onerror="this.style.display='none'">
                </div>
                <h1>{{ $company }}</h1>
                <small>تقرير التزام الموظف</small>
            </div>
            <div class="hp-head-side is-left">
                <div>بنغازي - ليبيا</div>
                <div>من {{ $r['from']->format('d/m/Y') }} إلى {{ $r['to']->format('d/m/Y') }}</div>
            </div>
        </header>

        <section class="hp-emp-line">
            <div class="hp-photo">
                @if($r['photo'])
                    <img src="{{ $r['photo'] }}" alt="{{ $emp->name }}">
                @else
                    <div class="hp-initials">{{ mb_substr($emp->name, 0, 1) }}</div>
                @endif
            </div>
            <div>
                <h3>{{ $emp->name }}</h3>
                <p>{{ $emp->job_title ?: '—' }} — {{ $emp->project->name ?? '—' }}</p>
                <p>{{ $emp->department->name ?? 'بدون قسم' }}@if($emp->shift) — {{ $emp->shift->name }}@endif — {{ (int) $r['days'] }} يوم</p>
            </div>
            <div class="hp-grade-mini {{ $r['grade']['key'] }}">
                <small>نسبة الالتزام</small>
                <b>{{ $r['score'] !== null ? $r['score'].'%' : '—' }}</b>
                <span>{{ $r['grade']['label'] }}</span>
            </div>
        </section>

        <p class="hp-note">{{ $r['scoreExplain'] }}. نسبة الالتزام رقم واحد: تبدأ من نسبة الحضور ثم تُخصم أيام التأخير والانصراف المبكر ونقص البصمة.</p>

        @if($r['alerts'])
            <div class="hp-flags">
                @foreach($r['alerts'] as $alert)
                    <span class="hp-flag {{ $alert['type'] }}">{{ $alert['text'] }}</span>
                @endforeach
            </div>
        @endif

        <div class="hp-kpis is-6">
            <div class="hp-kpi"><span>أيام الحضور</span><b>{{ $r['workDays'] }}</b></div>
            <div class="hp-kpi"><span>تأخير</span><b>{{ $r['statusCounts']['late'] }}</b></div>
            <div class="hp-kpi"><span>غياب</span><b>{{ $r['statusCounts']['absent'] }}</b></div>
            <div class="hp-kpi"><span>إجازات</span><b>{{ $r['leaveDaysInRange'] }}</b></div>
            <div class="hp-kpi"><span>إضافي (ساعة)</span><b>{{ round($r['overtimeMinutes']/60, 1) }}</b></div>
            <div class="hp-kpi"><span>نسبة الالتزام</span><b>{{ $r['score'] !== null ? $r['score'].'%' : '—' }}</b></div>
        </div>

        <section class="hp-sec">
            <h4>تفصيل الحضور</h4>
            <table class="hp-table">
                <thead>
                    <tr>
                        <th>البند</th>
                        <th>العدد</th>
                        <th>البند</th>
                        <th>العدد</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_chunk($r['breakdown'], 2) as $pair)
                        <tr>
                            @foreach($pair as $row)
                                <td>{{ $row['label'] }}</td>
                                <td>{{ $row['count'] }}</td>
                            @endforeach
                            @if(count($pair) === 1)
                                <td></td><td></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="hp-note" style="margin-top:6px;">
                بصمة ناقصة: {{ $r['noFingerprint'] }} —
                أيام بدون سجل (عدا الجمعة): {{ $r['unrecorded'] }} —
                دقائق التأخير: {{ $r['lateMinutes'] }}
            </p>
        </section>

        <section class="hp-sec">
            <h4>الإجازات المعتمدة خلال الفترة</h4>
            @if($r['leaves']->isEmpty())
                <div class="hp-empty">لا توجد إجازات معتمدة في هذه الفترة</div>
            @else
                <table class="hp-table">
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
                            @endphp
                            <tr>
                                <td>{{ $leaveTypes[$leave->type] ?? $leave->type }}</td>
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

        <section class="hp-sec">
            <h4>الراتب الحالي وتغييرات الراتب</h4>
            @if(!$r['canSeeSalary'])
                <div class="hp-empty">لا توجد صلاحية لعرض الراتب، أو الراتب مخفي لهذا الموظف.</div>
            @else
                <div class="hp-kpis" style="grid-template-columns:1fr 1fr;margin-bottom:8px;">
                    <div class="hp-kpi">
                        <span>الراتب الحالي</span>
                        <b>{{ $emp->base_salary !== null ? number_format($emp->base_salary, 2).' '.($emp->currency ?: '') : '—' }}</b>
                    </div>
                    <div class="hp-kpi">
                        <span>تغييرات الراتب المسجّلة</span>
                        <b>{{ $r['salaryChanges']->count() }}</b>
                    </div>
                </div>
                @if($r['salaryChanges']->isEmpty())
                    <div class="hp-empty">لا توجد حركات تغيير راتب مسجّلة</div>
                @else
                    <table class="hp-table">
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
                                <tr>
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
        </section>

        <section class="hp-sec">
            <h4>نواقص الملف والأوراق</h4>
            @if($r['gaps']['total'] === 0)
                <div class="hp-empty">الملف مكتمل — لا توجد نواقص ظاهرة</div>
            @else
                <div class="hp-chips">
                    @foreach($r['gaps']['fields'] as $field)
                        <span class="hp-chip bad">بيان: {{ $field }}</span>
                    @endforeach
                    @foreach($r['gaps']['documents'] as $doc)
                        <span class="hp-chip bad">مستند: {{ $doc }}</span>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="hp-sec">
            <h4>الخصومات والمكافآت خلال الفترة</h4>
            @if($r['penalties']->isEmpty() && $r['bonuses']->isEmpty())
                <div class="hp-empty">لا توجد خصومات أو مكافآت في هذه الفترة</div>
            @else
                <table class="hp-table">
                    <thead>
                        <tr>
                            <th>البند</th>
                            <th>الكمية</th>
                            <th>عدد الحركات</th>
                            <th>الفترة</th>
                            <th>المبلغ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($r['penaltyGroups'] as $group)
                            <tr>
                                <td>خصم · {{ $group['label'] }}</td>
                                <td>{{ $group['qtyText'] }}</td>
                                <td>{{ $group['count'] }}</td>
                                <td>
                                    @if($group['from'])
                                        {{ $group['from']->format('d/m/Y') }} → {{ $group['to']->format('d/m/Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ number_format($group['amount'], 2) }}</td>
                            </tr>
                        @endforeach
                        @if($r['penaltyGroups'])
                            <tr>
                                <td colspan="4"><b>إجمالي الخصومات</b></td>
                                <td><b>{{ number_format($r['penaltyTotal'], 2) }}</b></td>
                            </tr>
                        @endif
                        @foreach($r['bonusGroups'] as $group)
                            <tr>
                                <td>مكافأة · {{ $group['label'] }}</td>
                                <td>{{ $group['qtyText'] }}</td>
                                <td>{{ $group['count'] }}</td>
                                <td>
                                    @if($group['from'])
                                        {{ $group['from']->format('d/m/Y') }} → {{ $group['to']->format('d/m/Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ number_format($group['amount'], 2) }}</td>
                            </tr>
                        @endforeach
                        @if($r['bonusGroups'])
                            <tr>
                                <td colspan="4"><b>إجمالي المكافآت</b></td>
                                <td><b>{{ number_format($r['bonusTotal'], 2) }}</b></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            @endif
        </section>

        <div class="hp-signs">
            <div class="hp-sign">
                <div class="line"></div>
                <b>الموظف</b>
                <span>{{ $emp->name }}</span>
            </div>
            <div class="hp-sign">
                <div class="line"></div>
                <b>إدارة الشؤون الإدارية</b>
                <span>{{ $company }}</span>
            </div>
        </div>

        <footer class="hp-foot">
            <div>طُبع بواسطة {{ auth()->user()->name ?? '—' }} — مدة الخدمة: {{ $r['serviceText'] }}</div>
            <div>{{ $company }} — منظومة الموارد البشرية</div>
        </footer>
    </article>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 400);
        });
    </script>
</body>
</html>
