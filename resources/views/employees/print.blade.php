@php
    $company = config('app.company_name', 'شركة القمم العالية القابضة');
    $photoUrl = $employee->photo ? asset('public/storage/' . $employee->photo) : null;
    $jobNumber = $employee->job_number ?: ('EMP-' . $employee->id);
    $genderLabel = $employee->gender ? ($employee->gender == 'male' ? 'ذكر' : 'أنثى') : '—';
    $maritalMap = ['single' => 'أعزب', 'married' => 'متزوج', 'divorced' => 'مطلق', 'widowed' => 'أرمل'];
    $maritalLabel = $employee->marital_status ? ($maritalMap[$employee->marital_status] ?? $employee->marital_status) : '—';
    $typeLabel = $employee->employee_type == 'vip' ? 'VIP' : ($employee->employee_type == 'excluded' ? 'مستثنى' : 'عادي');
    $hireDate = $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date) : null;
    $serviceEnd = !$employee->is_active && $employee->work_end_date
        ? \Carbon\Carbon::parse($employee->work_end_date)
        : now();
    $serviceText = '—';
    if ($hireDate) {
        $diff = $hireDate->diff($serviceEnd);
        $parts = [];
        if ($diff->y) $parts[] = $diff->y . ' سنة';
        if ($diff->m) $parts[] = $diff->m . ' شهر';
        if (!$parts) $parts[] = 'أقل من شهر';
        $serviceText = implode(' و ', $parts);
    }
    $censusIssue = $employee->census_card_issue_date ? \Carbon\Carbon::make($employee->census_card_issue_date) : null;
    $censusExpiry = $censusIssue ? $censusIssue->copy()->addYear() : null;
    $censusText = 'غير صادرة';
    if ($censusExpiry) {
        $censusText = $censusExpiry->isFuture() ? 'سارية حتى ' . $censusExpiry->format('d/m/Y') : 'منتهية ' . $censusExpiry->format('d/m/Y');
    }
    $initials = collect(preg_split('/\s+/u', trim((string) $employee->name)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_substr($p, 0, 1))
        ->implode('');
    $dash = fn ($v) => ($v !== null && $v !== '') ? $v : '—';
    $shiftsById = $shiftsById ?? collect();
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بيانات الموظف — {{ $employee->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/hrms-print.css') }}?v=20261225q">
</head>
<body class="hp-print">
    <div class="hp-toolbar no-print">
        <button type="button" class="is-print" onclick="window.print()">طباعة</button>
        <button type="button" class="is-close" onclick="window.close()">إغلاق</button>
    </div>

    <article class="hp-sheet">
        <header class="hp-head">
            <div class="hp-head-side">
                <div>التاريخ: {{ now()->format('d/m/Y H:i') }}</div>
                <div>الرقم الوظيفي: {{ $jobNumber }}</div>
            </div>
            <div class="hp-brand">
                <div class="hp-logo">
                    <img src="{{ asset('img/logoo.jpg') }}" alt="الشعار" onerror="this.style.display='none'">
                </div>
                <h1>{{ $company }}</h1>
                <small>إدارة الموارد البشرية</small>
            </div>
            <div class="hp-head-side is-left">
                <div>بنغازي - ليبيا</div>
                <div>info@highpeaksco.com</div>
            </div>
        </header>

        <div class="hp-doc-title">
            <h2>ملف بيانات الموظف</h2>
        </div>

        <section class="hp-hero">
            <div class="hp-photo">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $employee->name }}" onerror="this.parentElement.innerHTML='<div class=hp-initials>{{ $initials }}</div>'">
                @else
                    <div class="hp-initials">{{ $initials ?: '—' }}</div>
                @endif
            </div>
            <div>
                <h3>{{ $employee->name }}</h3>
                <p>{{ $dash($employee->job_title) }} — {{ $employee->project->name ?? 'بدون مشروع' }}</p>
                <div class="hp-pills">
                    <span class="hp-pill">{{ $employee->is_active ? 'على رأس العمل' : 'منتهي الخدمة' }}</span>
                    <span class="hp-pill">{{ $typeLabel }}</span>
                    <span class="hp-pill">{{ $employee->department->name ?? 'بدون قسم' }}</span>
                    @if($employee->shift)
                        <span class="hp-pill">{{ $employee->shift->name }}</span>
                    @endif
                    <span class="hp-pill">{{ $dash($employee->nationality) }}</span>
                </div>
            </div>
        </section>

        <div class="hp-kpis">
            <div class="hp-kpi">
                <span>مدة الخدمة</span>
                <b>{{ $serviceText }}</b>
            </div>
            <div class="hp-kpi">
                <span>تاريخ التعيين</span>
                <b>{{ $hireDate ? $hireDate->format('d/m/Y') : '—' }}</b>
            </div>
            <div class="hp-kpi">
                <span>بطاقة الحصر</span>
                <b>{{ $censusText }}</b>
            </div>
            <div class="hp-kpi">
                <span>آخر حضور</span>
                <b>{{ $employee->last_attendance_date ? \Carbon\Carbon::parse($employee->last_attendance_date)->format('d/m/Y') : 'لا يوجد' }}</b>
            </div>
        </div>

        <section class="hp-sec">
            <h4>البيانات الشخصية</h4>
            <div class="hp-grid">
                <div class="hp-item"><small>الاسم</small><b>{{ $employee->name }}</b></div>
                <div class="hp-item"><small>الهاتف</small><b>{{ $dash($employee->phone) }}</b></div>
                <div class="hp-item"><small>البريد</small><b>{{ $dash($employee->email) }}</b></div>
                <div class="hp-item"><small>العنوان</small><b>{{ $dash($employee->address) }}</b></div>
                <div class="hp-item"><small>الجواز / الرقم الوطني</small><b>{{ $dash($employee->id_number) }}</b></div>
                <div class="hp-item"><small>تاريخ الميلاد</small><b>{{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('d/m/Y') : '—' }}</b></div>
                <div class="hp-item"><small>الجنس</small><b>{{ $genderLabel }}</b></div>
                <div class="hp-item"><small>الحالة الاجتماعية</small><b>{{ $maritalLabel }}</b></div>
                <div class="hp-item"><small>الجنسية</small><b>{{ $dash($employee->nationality) }}</b></div>
                <div class="hp-item"><small>الشهادة العلمية</small><b>{{ $dash($employee->certificate) }}</b></div>
            </div>
        </section>

        <section class="hp-sec">
            <h4>البيانات الوظيفية</h4>
            <div class="hp-grid">
                <div class="hp-item"><small>القسم</small><b>{{ $employee->department->name ?? '—' }}</b></div>
                <div class="hp-item"><small>المشروع</small><b>{{ $employee->project->name ?? '—' }}</b></div>
                <div class="hp-item"><small>المسمى الوظيفي</small><b>{{ $dash($employee->job_title) }}</b></div>
                <div class="hp-item"><small>الوردية</small><b>{{ $employee->shift->name ?? '—' }}</b></div>
                <div class="hp-item"><small>تاريخ التعيين</small><b>{{ $hireDate ? $hireDate->format('d/m/Y') : '—' }}</b></div>
                <div class="hp-item"><small>عمالة منتظمة</small><b>{{ $employee->work_status == 'regular' ? 'نعم' : 'لا' }}</b></div>
                @can('عرض المرتبات')
                <div class="hp-item">
                    <small>الراتب الأساسي</small>
                    <b>
                        @if($employee->salary_hidden)
                            {{ $employee->hidden_dots }}
                        @else
                            {{ $employee->base_salary !== null ? number_format($employee->base_salary, 2).' '.($employee->currency ?: '') : '—' }}
                        @endif
                    </b>
                </div>
                @endcan
                <div class="hp-item"><small>مؤمن عليه</small><b>{{ $employee->insured == 'yes' ? 'نعم' : 'لا' }}</b></div>
                @if($employee->insured == 'yes')
                    <div class="hp-item"><small>نوع التأمين</small><b>{{ $employee->insurance_type == 'percentage' ? 'نسبة مئوية' : 'قيمة ثابتة' }}</b></div>
                    <div class="hp-item">
                        <small>قيمة التأمين</small>
                        <b>
                            {{ $employee->insurance_type == 'percentage'
                                ? number_format($employee->insurance_value ?? 5.125, 3).'%'
                                : number_format($employee->insurance_value ?? 0, 2) }}
                        </b>
                    </div>
                @endif
                @if(!$employee->is_active)
                    <div class="hp-item"><small>تاريخ انتهاء العمل</small><b>{{ $employee->work_end_date ? \Carbon\Carbon::parse($employee->work_end_date)->format('d/m/Y') : '—' }}</b></div>
                @endif
                <div class="hp-item"><small>ملاحظات</small><b>{{ $dash($employee->notes) }}</b></div>
            </div>
        </section>

        <section class="hp-sec">
            <h4>المعلومات البنكية</h4>
            <div class="hp-grid">
                <div class="hp-item"><small>اسم البنك</small><b>{{ $dash($employee->bank_name) }}</b></div>
                <div class="hp-item"><small>رقم الحساب</small><b>{{ $dash($employee->bank_account_number) }}</b></div>
            </div>
        </section>

        <section class="hp-sec">
            <h4>عقود العمل</h4>
            @if($allContracts->isNotEmpty())
                <table class="hp-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>بداية العقد</th>
                            <th>نهاية العقد</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allContracts as $contract)
                            @php
                                $start = \Carbon\Carbon::parse($contract->start_date);
                                $end = \Carbon\Carbon::parse($contract->end_date);
                                $isCurrent = $contract->is_active && $employee->has_contract &&
                                    $employee->contract_start_date == $contract->start_date &&
                                    $employee->contract_end_date == $contract->end_date;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $start->format('d/m/Y') }}</td>
                                <td>{{ $end->format('d/m/Y') }}</td>
                                <td>
                                    @if($isCurrent) حالي
                                    @elseif($end->isPast()) منتهي
                                    @else ساري
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @elseif($employee->has_contract && $employee->contract_start_date)
                <div class="hp-empty">
                    العقد الحالي:
                    {{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}
                    →
                    {{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}
                </div>
            @else
                <div class="hp-empty">لا توجد عقود مسجلة</div>
            @endif
        </section>

        @if($shiftHistories->isNotEmpty())
        <details class="hp-sec hp-collapse">
            <summary>
                <span>تاريخ تغيير الورديات</span>
                <span class="hp-count">{{ $shiftHistories->count() }} سجل</span>
            </summary>
            <table class="hp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>من</th>
                        <th>إلى</th>
                        <th>التاريخ</th>
                        <th>السبب</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shiftHistories as $history)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ optional($shiftsById->get($history->from_shift_id))->name ?? ('شيفت '.$history->from_shift_id) }}</td>
                            <td>{{ optional($shiftsById->get($history->to_shift_id))->name ?? ('شيفت '.$history->to_shift_id) }}</td>
                            <td>{{ \Carbon\Carbon::parse($history->change_date)->format('d/m/Y') }}</td>
                            <td>{{ $history->reason ?: 'تغيير شيفت' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </details>
        @endif

        @if($employee->documents->isNotEmpty())
        <section class="hp-sec">
            <h4>المستندات المرفقة</h4>
            <table class="hp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الملف</th>
                        <th>النوع</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employee->documents as $document)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $document->file_name }}</td>
                            <td>{{ $document->type ?: 'مستند' }}</td>
                            <td>{{ optional($document->created_at)->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
        @endif

        <div class="hp-signs">
            <div class="hp-sign">
                <div class="line"></div>
                <b>الموظف</b>
                <span>{{ $employee->name }}</span>
            </div>
            <div class="hp-sign">
                <div class="line"></div>
                <b>إدارة الشؤون الإدارية</b>
                <span>{{ $company }}</span>
            </div>
        </div>

        <footer class="hp-foot">
            <div>طُبع بواسطة {{ auth()->user()->name ?? '—' }}</div>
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
