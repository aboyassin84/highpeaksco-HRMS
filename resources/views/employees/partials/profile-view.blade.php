@php
    $shiftHistories = $shiftHistories ?? collect();
    $allContracts = $allContracts ?? collect();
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
    $censusState = 'none';
    $censusDays = null;
    if ($censusIssue && $censusExpiry) {
        if (!$censusExpiry->isFuture()) {
            $censusState = 'expired';
            $censusDays = now()->startOfDay()->diffInDays($censusExpiry, true);
        } elseif ($censusExpiry->diffInDays(now()->startOfDay(), true) <= 60) {
            $censusState = 'soon';
            $censusDays = $censusExpiry->diffInDays(now()->startOfDay(), true);
        } else {
            $censusState = 'ok';
        }
    }
    $contractEnd = $employee->has_contract && $employee->contract_end_date
        ? \Carbon\Carbon::parse($employee->contract_end_date)
        : null;
    $contractState = 'none';
    if ($employee->has_contract && $contractEnd) {
        if ($contractEnd->isPast()) $contractState = 'expired';
        elseif ($contractEnd->diffInDays(now(), true) <= 30) $contractState = 'soon';
        else $contractState = 'ok';
    }
    $workEnd = $employee->work_end_date ? \Carbon\Carbon::parse($employee->work_end_date) : null;
    $changeUrl = function (string $tab) use ($employee) {
        return route('employee-changes.index', [
            'project_id' => $employee->project_id,
            'employee_id' => $employee->id,
            'tab' => $tab,
        ]);
    };
    $shiftChangeUrl = route('shift-management.index', array_filter([
        'project_id' => $employee->project_id,
        'department_id' => $employee->department_id,
    ]));
    $changesHistoryUrl = route('employee-changes.history', ['employee_id' => $employee->id]);
@endphp

<style>
.card:has(.emp-file) {
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
    overflow: visible !important;
}
.emp-file { font-family: Cairo, sans-serif; }
.emp-toolbar {
    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
    margin-bottom: 14px;
}
.emp-toolbar .btn {
    border-radius: 999px !important; font-weight: 800; padding: 8px 16px !important;
}
@media print {
    .emp-toolbar,
    .emp-actions-bar,
    .emp-copy,
    .emp-change,
    .emp-docs,
    .emp-doc-foot { display: none !important; }
    .emp-sheet { box-shadow: none !important; border-radius: 0 !important; }
}
.emp-sheet {
    background: #fff;
    border-radius: 28px;
    overflow: hidden;
    border: 1px solid #e6edf5;
    box-shadow: 0 22px 50px rgba(11, 28, 51, .12);
}
.emp-hero {
    position: relative;
    padding: 28px 28px 22px;
    color: #fff;
    background:
        radial-gradient(circle at 12% 20%, rgba(201,162,75,.28), transparent 36%),
        radial-gradient(circle at 88% 0%, rgba(245,215,138,.18), transparent 32%),
        linear-gradient(135deg, #0b1c33 0%, #12385f 58%, #0a2f52 100%);
}
.emp-hero::after {
    content: "";
    position: absolute; inset-inline: 0; bottom: 0; height: 4px;
    background: linear-gradient(90deg, #c9a24b, #f5d78a, #c9a24b);
}
.emp-hero-grid {
    display: grid;
    grid-template-columns: 148px 1fr auto;
    gap: 22px;
    align-items: center;
}
.emp-photo {
    width: 148px; height: 148px; border-radius: 28px; object-fit: cover;
    border: 4px solid #f5d78a;
    box-shadow: 0 16px 32px rgba(0,0,0,.28);
    background: #1b334f;
}
.emp-photo.is-empty {
    display: grid; place-items: center; color: #f5d78a; font-size: 2.4rem;
}
.emp-hero h1 { margin: 0 0 6px; font-size: 1.85rem; font-weight: 900; }
.emp-hero .emp-role { margin: 0; color: rgba(255,255,255,.82); font-weight: 700; }
.emp-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
.emp-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 999px;
    background: rgba(255,255,255,.1); border: 1px solid rgba(245,215,138,.35);
    font-size: 12px; font-weight: 800;
}
.emp-pill.is-ok { background: #14532d; border-color: #22c55e; }
.emp-pill.is-off { background: #7f1d1d; border-color: #f87171; }
.emp-pill.is-gold { background: rgba(201,162,75,.2); color: #f5d78a; }
.emp-idbox {
    text-align: center; min-width: 150px;
    background: rgba(255,255,255,.08); border: 1px solid rgba(245,215,138,.28);
    border-radius: 18px; padding: 14px 16px;
}
.emp-idbox small { display: block; color: #f5d78a; font-weight: 800; font-size: 11px; }
.emp-idbox b { display: block; margin-top: 4px; font-size: 1.15rem; letter-spacing: .04em; }
.emp-actions { display: flex; flex-direction: column; gap: 8px; }
.emp-actions .btn { min-width: 150px; }
.emp-kpis {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;
    padding: 16px 18px 6px;
}
.emp-kpi {
    background: #f7fafc; border: 1px solid #e6edf5; border-radius: 18px; padding: 14px 16px;
}
.emp-kpi.is-ok { background: #ecfdf5; border-color: #a7f3d0; }
.emp-kpi.is-warn { background: #fff7ed; border-color: #fed7aa; }
.emp-kpi.is-bad { background: #fef2f2; border-color: #fecaca; }
.emp-kpi.is-muted { background: #f8fafc; }
.emp-kpi span { display: block; color: #64748b; font-size: 12px; font-weight: 800; }
.emp-kpi b { display: block; margin-top: 4px; color: #0b1c33; font-size: 1.05rem; }
.emp-body { padding: 10px 18px 24px; }
.emp-sec {
    border: 1px solid #e6edf5; border-radius: 20px; overflow: hidden; margin-bottom: 14px; background: #fff;
}
.emp-sec h2 {
    margin: 0; padding: 12px 16px; font-size: .95rem; font-weight: 900; color: #fff;
    background: linear-gradient(135deg, #0b1c33, #163a6b);
}
.emp-sec h2 i { color: #f5d78a; margin-inline-end: 8px; }
.emp-collapse > summary {
    list-style: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    padding: 12px 16px;
    font-size: .95rem;
    font-weight: 900;
    color: #fff;
    background: linear-gradient(135deg, #0b1c33, #163a6b);
    user-select: none;
}
.emp-collapse > summary::-webkit-details-marker { display: none; }
.emp-collapse > summary > i:first-child { color: #f5d78a; }
.emp-collapse > summary .emp-chevron {
    margin-inline-start: auto;
    color: #f5d78a;
    font-size: 12px;
    transition: transform .18s ease;
}
.emp-collapse[open] > summary .emp-chevron { transform: rotate(-90deg); }
.emp-collapse .emp-count {
    background: rgba(245, 215, 138, .18);
    color: #f5d78a;
    border-radius: 999px;
    padding: 2px 10px;
    font-size: 11px;
}
.emp-grid { display: grid; grid-template-columns: 1fr 1fr; }
.emp-item { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; border-inline-end: 1px solid #f1f5f9; }
.emp-item small { display: block; color: #64748b; font-size: 11px; font-weight: 800; margin-bottom: 3px; }
.emp-item b { color: #0b1c33; font-size: .98rem; word-break: break-word; }
.emp-copy {
    border: 0; background: transparent; color: #c9a24b; margin-inline-start: 6px; cursor: pointer;
}
.emp-alert { margin: 12px 16px; border-radius: 14px; padding: 12px 14px; font-weight: 700; }
.emp-table { width: 100%; margin: 0; }
.emp-table th { background: #0b1c33; color: #f5d78a; font-size: 12px; }
.emp-docs { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px; padding: 14px; }
.emp-doc {
    border: 1px solid #e6edf5; border-radius: 18px; overflow: hidden; background: #fff;
}
.emp-doc img, .emp-doc-fallback {
    height: 150px; width: 100%; object-fit: cover; background: #eef3fb;
}
.emp-doc-fallback { display: grid; place-items: center; color: #64748b; font-weight: 800; }
.emp-doc-body { padding: 12px; }
.emp-doc-body h3 { margin: 0 0 6px; font-size: .92rem; font-weight: 900; color: #0b1c33; }
.emp-doc-body p { margin: 0; color: #64748b; font-size: 12px; }
.emp-doc-foot { display: flex; gap: 8px; padding: 0 12px 12px; }
.emp-meta {
    display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 4px 6px 8px; color: #64748b; font-size: 12px; font-weight: 700;
}
.emp-empty { padding: 18px; color: #64748b; text-align: center; }
.emp-actions-bar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(132px, 1fr));
    gap: 10px;
    padding: 6px 18px 16px;
}
.emp-action {
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
    min-height: 86px; padding: 12px 8px; border-radius: 16px; text-align: center;
    background: #fff; border: 1px solid #e6edf5; color: #0b1c33;
    font-weight: 800; font-size: 13px; text-decoration: none;
    box-shadow: 0 8px 18px rgba(11, 28, 51, .05);
}
.emp-action i { color: #c9a24b; font-size: 1.2rem; }
.emp-action:hover { border-color: #c9a24b; background: #fffbeb; color: #0b1c33; }
.emp-change {
    display: inline-flex; align-items: center; gap: 4px;
    margin-inline-start: 8px; padding: 2px 10px; border-radius: 999px;
    background: #0b1c33; color: #f5d78a; font-size: 11px; font-weight: 800;
    text-decoration: none; white-space: nowrap;
}
.emp-change:hover { color: #fff; background: #163a6b; }
@media (max-width: 991px) {
    .emp-hero-grid, .emp-kpis, .emp-grid { grid-template-columns: 1fr; }
    .emp-idbox, .emp-actions { width: 100%; }
    .emp-actions .btn { width: 100%; }
}
</style>

<div class="emp-file">
    <div class="emp-toolbar">
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-1"></i> رجوع للموظفين
        </a>
        <div class="d-flex flex-wrap gap-2">
            @canany(['تعديل', 'المستندات'])
                <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning text-dark">
                    <i class="fas fa-pen me-1"></i> تعديل
                </a>
            @endcanany
            <a href="{{ route('employees.print-file', $employee) }}" target="_blank" class="btn btn-dark print-btn">
                <i class="fas fa-print me-1"></i> طباعة البيانات
            </a>
            @can('تقرير التزام الموظف')
                <a href="{{ route('employees.commitment-report', ['project_id' => $employee->project_id, 'employee_id' => $employee->id]) }}" class="btn btn-outline-dark">
                    <i class="fas fa-user-check me-1"></i> تقرير الالتزام
                </a>
            @endcan
            <button type="button" class="btn print-btn print-btn-acknowledgment" onclick="printAcknowledgment()" style="background:#c9a24b;color:#0b1c33;">
                <i class="fas fa-file-signature me-1"></i> طباعة إقرار
            </button>
        </div>
    </div>

    <div class="emp-sheet">
        <div class="emp-hero">
            <div class="emp-hero-grid">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $employee->name }}" class="emp-photo">
                @else
                    <div class="emp-photo is-empty"><i class="fas fa-user"></i></div>
                @endif
                <div>
                    <h1>{{ $employee->name }}</h1>
                    <p class="emp-role">{{ $employee->job_title ?: 'بدون مسمى وظيفي' }} · {{ $employee->project->name ?? 'بدون مشروع' }}</p>
                    <div class="emp-pills">
                        <span class="emp-pill {{ $employee->is_active ? 'is-ok' : 'is-off' }}">
                            <i class="fas {{ $employee->is_active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                            {{ $employee->is_active ? 'نشط' : 'غير نشط' }}
                        </span>
                        <span class="emp-pill is-gold"><i class="fas fa-id-badge"></i> {{ $typeLabel }}</span>
                        <span class="emp-pill"><i class="fas fa-sitemap"></i> {{ $employee->department->name ?? 'بدون قسم' }}</span>
                        @if($employee->shift)
                            <span class="emp-pill"><i class="fas fa-clock"></i> {{ $employee->shift->name }}</span>
                        @endif
                        <span class="emp-pill"><i class="fas fa-flag"></i> {{ $employee->nationality ?: '—' }}</span>
                    </div>
                </div>
                <div class="emp-idbox">
                    <small>الرقم الوظيفي</small>
                    <b>{{ $jobNumber }}</b>
                </div>
            </div>
        </div>

        <div class="emp-kpis">
            <div class="emp-kpi">
                <span>مدة الخدمة</span>
                <b>{{ $serviceText }}</b>
                <small class="text-muted">التعيين: {{ $hireDate ? $hireDate->format('d/m/Y') : '—' }}</small>
            </div>
            <div class="emp-kpi {{ $contractState == 'ok' ? 'is-ok' : ($contractState == 'soon' ? 'is-warn' : ($contractState == 'expired' ? 'is-bad' : 'is-muted')) }}">
                <span>عقد العمل</span>
                <b>
                    @if($contractState == 'ok') ساري
                    @elseif($contractState == 'soon') ينتهي قريباً
                    @elseif($contractState == 'expired') منتهي
                    @else لا يوجد
                    @endif
                </b>
                <small class="text-muted">{{ $contractEnd ? 'حتى '.$contractEnd->format('d/m/Y') : 'غير مسجّل' }}</small>
            </div>
            <div class="emp-kpi {{ $censusState == 'ok' ? 'is-ok' : ($censusState == 'soon' ? 'is-warn' : ($censusState == 'expired' ? 'is-bad' : 'is-muted')) }}">
                <span>بطاقة الحصر</span>
                <b>
                    @if($censusState == 'ok') سارية
                    @elseif($censusState == 'soon') تنتهي خلال {{ $censusDays }} يوم
                    @elseif($censusState == 'expired') منتهية
                    @else غير صادرة
                    @endif
                </b>
                <small class="text-muted">{{ $censusExpiry ? 'الانتهاء: '.$censusExpiry->format('d/m/Y') : 'لم تُسجل' }}</small>
            </div>
            <div class="emp-kpi">
                <span>آخر حضور</span>
                <b>{{ $employee->last_attendance_date ? \Carbon\Carbon::parse($employee->last_attendance_date)->format('d/m/Y') : 'لا يوجد' }}</b>
                <small class="text-muted">{{ $employee->annual_leaves ?? '—' }} يوم إجازة سنوية</small>
            </div>
        </div>

        @canany(['التغييرات الوظيفية', 'مدير الشؤون الادارية'])
        <div class="emp-actions-bar">
            @can('التغييرات الوظيفية')
                @can('عرض المرتبات')
                    <a class="emp-action" href="{{ $changeUrl('salary') }}">
                        <i class="fas fa-money-bill-wave"></i>
                        تغيير الراتب
                    </a>
                @endcan
                <a class="emp-action" href="{{ $changeUrl('project') }}">
                    <i class="fas fa-helmet-safety"></i>
                    تغيير المشروع
                </a>
                <a class="emp-action" href="{{ $changeUrl('department') }}">
                    <i class="fas fa-sitemap"></i>
                    تغيير القسم
                </a>
                <a class="emp-action" href="{{ $changeUrl('jobtitle') }}">
                    <i class="fas fa-id-card"></i>
                    تغيير المسمى
                </a>
                @if($employee->is_active)
                    <a class="emp-action" href="{{ $changeUrl('terminate') }}">
                        <i class="fas fa-user-slash"></i>
                        إنهاء الخدمة
                    </a>
                @else
                    <a class="emp-action" href="{{ $changeUrl('return') }}">
                        <i class="fas fa-user-check"></i>
                        العودة للعمل
                    </a>
                @endif
                <a class="emp-action" href="{{ $changesHistoryUrl }}">
                    <i class="fas fa-clock-rotate-left"></i>
                    سجل التغييرات
                </a>
            @endcan
            @canany(['مدير الشؤون الادارية', 'التغييرات الوظيفية'])
                <a class="emp-action" href="{{ $shiftChangeUrl }}">
                    <i class="fas fa-business-time"></i>
                    تغيير الشيفت
                </a>
            @endcanany
        </div>
        @endcanany

        <div class="emp-body">
            @if(!$employee->is_active)
                <div class="emp-alert alert {{ $workEnd && $workEnd->isPast() ? 'alert-danger' : 'alert-warning' }} mb-3">
                    <i class="fas fa-user-slash me-1"></i>
                    الموظف غير نشط
                    @if($workEnd)
                        — تاريخ انتهاء العمل {{ $workEnd->format('d/m/Y') }}
                        @if($workEnd->isPast())
                            (منذ {{ now()->startOfDay()->diffInDays($workEnd, true) }} يوم)
                        @elseif($workEnd->isToday())
                            (ينتهي اليوم)
                        @else
                            (بعد {{ $workEnd->diffInDays(now()->startOfDay(), true) }} يوم)
                        @endif
                    @else
                        — تاريخ انتهاء العمل غير محدد
                    @endif
                </div>
            @endif

            <div class="emp-sec">
                <h2><i class="fas fa-address-card"></i> البيانات الشخصية</h2>
                <div class="emp-grid">
                    <div class="emp-item"><small>الاسم</small><b>{{ $employee->name }}</b></div>
                    <div class="emp-item">
                        <small>الهاتف</small>
                        <b>
                            {{ $employee->phone ?: '—' }}
                            @if($employee->phone)
                                <button type="button" class="emp-copy" data-copy="{{ $employee->phone }}" title="نسخ"><i class="fas fa-copy"></i></button>
                            @endif
                        </b>
                    </div>
                    <div class="emp-item">
                        <small>البريد الإلكتروني</small>
                        <b>
                            {{ $employee->email ?: '—' }}
                            @if($employee->email)
                                <button type="button" class="emp-copy" data-copy="{{ $employee->email }}" title="نسخ"><i class="fas fa-copy"></i></button>
                            @endif
                        </b>
                    </div>
                    <div class="emp-item"><small>العنوان</small><b>{{ $employee->address ?: '—' }}</b></div>
                    <div class="emp-item">
                        <small>جواز السفر / الرقم الوطني</small>
                        <b>
                            {{ $employee->id_number ?: '—' }}
                            @if($employee->id_number)
                                <button type="button" class="emp-copy" data-copy="{{ $employee->id_number }}" title="نسخ"><i class="fas fa-copy"></i></button>
                            @endif
                        </b>
                    </div>
                    <div class="emp-item"><small>تاريخ الميلاد</small><b>{{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('d/m/Y') : '—' }}</b></div>
                    <div class="emp-item"><small>الجنس</small><b>{{ $genderLabel }}</b></div>
                    <div class="emp-item"><small>الحالة الاجتماعية</small><b>{{ $maritalLabel }}</b></div>
                    <div class="emp-item"><small>الجنسية</small><b>{{ $employee->nationality ?: '—' }}</b></div>
                    <div class="emp-item"><small>الشهادة العلمية</small><b>{{ $employee->certificate ?: '—' }}</b></div>
                </div>
            </div>

            <div class="emp-sec">
                <h2><i class="fas fa-briefcase"></i> البيانات الوظيفية</h2>
                <div class="emp-grid">
                    <div class="emp-item">
                        <small>القسم</small>
                        <b>
                            {{ $employee->department->name ?? '—' }}
                            @can('التغييرات الوظيفية')
                                <a class="emp-change" href="{{ $changeUrl('department') }}"><i class="fas fa-exchange-alt"></i> تغيير</a>
                            @endcan
                        </b>
                    </div>
                    <div class="emp-item">
                        <small>المشروع</small>
                        <b>
                            {{ $employee->project->name ?? '—' }}
                            @can('التغييرات الوظيفية')
                                <a class="emp-change" href="{{ $changeUrl('project') }}"><i class="fas fa-exchange-alt"></i> تغيير</a>
                            @endcan
                        </b>
                    </div>
                    <div class="emp-item">
                        <small>المسمى الوظيفي</small>
                        <b>
                            {{ $employee->job_title ?: '—' }}
                            @can('التغييرات الوظيفية')
                                <a class="emp-change" href="{{ $changeUrl('jobtitle') }}"><i class="fas fa-exchange-alt"></i> تغيير</a>
                            @endcan
                        </b>
                    </div>
                    <div class="emp-item">
                        <small>الوردية</small>
                        <b>
                            {{ $employee->shift->name ?? '—' }}
                            @canany(['مدير الشؤون الادارية', 'التغييرات الوظيفية'])
                                <a class="emp-change" href="{{ $shiftChangeUrl }}"><i class="fas fa-exchange-alt"></i> تغيير</a>
                            @endcanany
                        </b>
                    </div>
                    <div class="emp-item"><small>تاريخ التعيين</small><b>{{ $hireDate ? $hireDate->format('d/m/Y') : '—' }}</b></div>
                    <div class="emp-item"><small>عمالة منتظمة</small><b>{{ $employee->work_status == 'regular' ? 'نعم' : 'لا' }}</b></div>
                    @can('عرض المرتبات')
                    <div class="emp-item">
                        <small>الراتب الأساسي</small>
                        <b>
                            @if($employee->salary_hidden)
                                <span class="salary-blurred">{{ $employee->hidden_dots }}</span>
                            @else
                                {{ $employee->base_salary !== null ? number_format($employee->base_salary, 2).' '.($employee->currency ?: '') : '—' }}
                            @endif
                            @can('التغييرات الوظيفية')
                                <a class="emp-change" href="{{ $changeUrl('salary') }}"><i class="fas fa-exchange-alt"></i> تغيير</a>
                            @endcan
                        </b>
                    </div>
                    @endcan
                    <div class="emp-item"><small>مؤمن عليه</small><b>{{ $employee->insured == 'yes' ? 'نعم' : 'لا' }}</b></div>
                    @if($employee->insured == 'yes')
                        <div class="emp-item"><small>نوع التأمين</small><b>{{ $employee->insurance_type == 'percentage' ? 'نسبة مئوية' : 'قيمة ثابتة' }}</b></div>
                        <div class="emp-item">
                            <small>قيمة التأمين</small>
                            <b>
                                {{ $employee->insurance_type == 'percentage'
                                    ? number_format($employee->insurance_value ?? 5.125, 3).'%'
                                    : number_format($employee->insurance_value ?? 0, 2) }}
                            </b>
                        </div>
                    @endif
                    <div class="emp-item"><small>ملاحظات</small><b>{{ $employee->notes ?: '—' }}</b></div>
                </div>
            </div>

            <div class="emp-sec">
                <h2><i class="fas fa-university"></i> المعلومات البنكية</h2>
                <div class="emp-grid">
                    <div class="emp-item"><small>اسم البنك</small><b>{{ $employee->bank_name ?: '—' }}</b></div>
                    <div class="emp-item"><small>رقم الحساب</small><b>{{ $employee->bank_account_number ?: '—' }}</b></div>
                </div>
            </div>

            <div class="emp-sec">
                <h2><i class="fas fa-file-contract"></i> عقود العمل</h2>
                @if($allContracts->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table emp-table mb-0 text-center">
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
                                            @if($isCurrent)
                                                <span class="badge bg-success">حالي</span>
                                            @elseif($end->isPast())
                                                <span class="badge bg-secondary">منتهي</span>
                                            @else
                                                <span class="badge bg-info">ساري</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif($employee->has_contract && $employee->contract_start_date)
                    <div class="emp-alert alert alert-info mb-0">
                        العقد الحالي:
                        {{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}
                        →
                        {{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}
                    </div>
                @else
                    <div class="emp-empty">لا توجد عقود مسجلة لهذا الموظف</div>
                @endif
                @can('عقود العمل')
                    <div class="p-3 text-center border-top">
                        <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id]) }}" class="btn btn-sm btn-primary rounded-pill">
                            <i class="fas fa-pen me-1"></i> إدارة العقود
                        </a>
                        @if($employee->has_contract && $employee->contract_end_date)
                            <a href="{{ route('contracts.print', $employee->id) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill">
                                <i class="fas fa-file-pdf me-1"></i> طباعة العقد
                            </a>
                        @endif
                    </div>
                @endcan
            </div>

            @if($shiftHistories->isNotEmpty())
            <details class="emp-sec emp-collapse">
                <summary>
                    <i class="fas fa-history"></i> تاريخ تغيير الورديات
                    <span class="emp-count">{{ $shiftHistories->count() }}</span>
                    <i class="fas fa-chevron-left emp-chevron"></i>
                </summary>
                <div class="table-responsive">
                    <table class="table emp-table mb-0 text-center">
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
                                @php
                                    $fromShift = \App\Models\Shift::find($history->from_shift_id);
                                    $toShift = \App\Models\Shift::find($history->to_shift_id);
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $fromShift->name ?? 'شيفت '.$history->from_shift_id }}</td>
                                    <td>{{ $toShift->name ?? 'شيفت '.$history->to_shift_id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($history->change_date)->format('d/m/Y') }}</td>
                                    <td>{{ $history->reason ?? 'تغيير شيفت' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
            @endif

            <div class="emp-sec">
                <h2><i class="fas fa-id-card"></i> بطاقات الهوية</h2>
                <div class="p-3">
                    @include('partials.id_cards')
                </div>
            </div>

            <div class="emp-sec">
                <h2><i class="fas fa-folder-open"></i> المستندات</h2>
                @if($employee->documents->isNotEmpty())
                    <div class="emp-docs">
                        @foreach($employee->documents as $document)
                            @php
                                $docViewUrl = route('documents.view', $document->id);
                                $docDownloadUrl = route('documents.download', $document->id);
                            @endphp
                            <article class="emp-doc">
                                @if(\Illuminate\Support\Str::endsWith($document->file_path, ['.jpg', '.jpeg', '.png', '.gif', '.bmp', '.webp']))
                                    <img src="{{ $docViewUrl }}" alt="{{ $document->file_name }}">
                                @else
                                    <div class="emp-doc-fallback"><i class="fas fa-file-lines fa-2x"></i></div>
                                @endif
                                <div class="emp-doc-body">
                                    <h3>{{ $document->file_name }}</h3>
                                    <p>{{ $document->type ?: 'مستند' }} · {{ $document->created_at->format('Y-m-d') }}</p>
                                </div>
                                <div class="emp-doc-foot">
                                    <a href="{{ $docViewUrl }}" target="_blank" class="btn btn-sm btn-dark rounded-pill">عرض</a>
                                    <a href="{{ $docDownloadUrl }}" class="btn btn-sm btn-outline-secondary rounded-pill">تحميل</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="emp-empty">لا توجد مستندات مرفوعة لهذا الموظف</div>
                @endif
            </div>

            <div class="emp-meta">
                <span>
                    @if($employee->createdBy)
                        أُنشئ {{ $employee->created_at?->format('Y-m-d H:i') }} بواسطة {{ $employee->createdBy->name }}
                    @endif
                </span>
                <span>
                    @if($employee->updatedBy)
                        آخر تحديث {{ $employee->updated_at?->format('Y-m-d H:i') }} بواسطة {{ $employee->updatedBy->name }}
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.emp-copy').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var value = this.getAttribute('data-copy') || '';
        if (!value || !navigator.clipboard) return;
        navigator.clipboard.writeText(value).then(function () {
            btn.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(function () { btn.innerHTML = '<i class="fas fa-copy"></i>'; }, 1200);
        });
    });
});
</script>
