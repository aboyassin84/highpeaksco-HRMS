@extends('layouts.app')

@section('title', 'ملف ' . $employee->name)

@php
    $statusMap = [
        'present' => 'حضور',
        'absent' => 'غياب',
        'late' => 'تأخير',
        'early_leave' => 'انصراف مبكر',
        'leave' => 'إجازة',
        'sick_leave' => 'إجازة مرضية',
        'unpaid_leave' => 'أجازة بدون مرتب',
        'holiday' => 'عطلة',
        'weekend' => 'عطلة أسبوعية',
        'mission' => 'انتداب',
        'on_mission' => 'انتداب',
        'excuse' => 'استئذان',
    ];
    $leaveTypeMap = [
        'annual' => 'سنوية',
        'sick' => 'مرضية',
        'emergency' => 'طارئة',
        'other' => 'أخرى',
        'unpaid' => 'أجازة بدون مرتب',
    ];
    $housing = $employee->currentHousing;
    $room = optional($housing)->room;
    $apartment = optional($room)->apartment;
    $site = optional($apartment)->housing;
    $missingCount = count($missingFields) + count($missingDocuments);
    $docsOk = $employee->documents->count();
    $custodyCount = $devices->count() + $vehicles->count() + $sims->count();
@endphp

@section('content')
<style>
.ed-wrap { margin: -1.25rem; padding: 18px; background: #eef2f7; }
.ed-sheet {
    max-width: 980px;
    margin: 0 auto;
    background: #fff;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(15, 23, 42, .12);
    border: 1px solid #e2e8f0;
}
.ed-toolbar {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    max-width: 980px;
    margin: 0 auto 14px;
}
.ed-hero {
    text-align: center;
    background:
        radial-gradient(circle at 20% 20%, rgba(167,139,250,.35), transparent 42%),
        radial-gradient(circle at 80% 0%, rgba(56,189,248,.28), transparent 40%),
        linear-gradient(160deg, #0b1220 0%, #1e293b 55%, #0f172a 100%);
    color: #fff;
    padding: 36px 24px 28px;
    position: relative;
}
.ed-photo {
    width: 148px; height: 148px; border-radius: 50%;
    object-fit: cover; border: 5px solid #fff;
    box-shadow: 0 12px 30px rgba(0,0,0,.28);
    background: #cbd5e1;
}
.ed-hero h1 { margin: 14px 0 4px; font-size: 1.85rem; font-weight: 800; }
.ed-hero .meta { color: rgba(255,255,255,.78); font-weight: 600; }
.ed-pills { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
.ed-pill {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 999px;
    padding: 5px 12px;
    font-size: .8rem;
}
.ed-body { padding: 22px 24px 32px; }
.ed-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 18px; }
.ed-kpi { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 12px; text-align: center; }
.ed-kpi b { display: block; font-size: 1.25rem; color: #0f172a; }
.ed-kpi span { font-size: .78rem; color: #64748b; }
.ed-sec {
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    margin-bottom: 14px;
    overflow: hidden;
}
.ed-sec h2 {
    margin: 0;
    font-size: .95rem;
    font-weight: 800;
    padding: 11px 14px;
    background: #0f172a;
    color: #fff;
}
.ed-sec.ok h2 { background: #14532d; }
.ed-sec.warn h2 { background: #9a3412; }
.ed-sec.info h2 { background: #1e3a8a; }
.ed-grid { display: grid; grid-template-columns: 1fr 1fr; }
.ed-item { padding: 10px 14px; border-bottom: 1px solid #f1f5f9; border-left: 1px solid #f1f5f9; }
.ed-item small { display: block; color: #64748b; font-size: .75rem; }
.ed-item b { color: #0f172a; }
.ed-list { padding: 12px 14px; display: flex; flex-wrap: wrap; gap: 8px; }
.ed-tag { background: #fee2e2; color: #991b1b; border-radius: 999px; padding: 4px 10px; font-size: .8rem; font-weight: 700; }
.ed-tag.ok { background: #dcfce7; color: #166534; }
.ed-tag.n { background: #e2e8f0; color: #334155; }
.ed-empty { padding: 14px; color: #64748b; }
.ed-table { width: 100%; border-collapse: collapse; }
.ed-table td, .ed-table th { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; text-align: right; font-size: .9rem; }
.ed-print-banner, .ed-print-foot { display: none; }
@media (max-width: 768px) {
    .ed-kpis, .ed-grid { grid-template-columns: 1fr 1fr; }
}
@media print {
    @page { size: A4 portrait; margin: 14mm 13mm 16mm; }
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    html, body, .flex-grow-1, .min-vh-100, .bg-gray-100 {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        height: auto !important;
        overflow: visible !important;
    }
    nav, footer, .navbar, .ed-toolbar, .no-print, .sidebar, .btn { display: none !important; }
    main, main.py-5, .container, .container.mt-4, .card, .card.shadow-sm, .row, .col-12, .ed-wrap {
        box-shadow: none !important;
        border: 0 !important;
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        border-radius: 0 !important;
    }
    .ed-sheet {
        box-shadow: none !important;
        border: 0 !important;
        border-radius: 0 !important;
        max-width: none !important;
        overflow: visible !important;
        padding: 3mm !important;
    }
    .ed-hero { display: none !important; }
    .ed-print-banner, .ed-print-foot { display: block; }
    .ed-print-banner {
        display: grid !important;
        grid-template-columns: 92px 1fr 150px;
        gap: 12px;
        align-items: center;
        background: linear-gradient(90deg, #eef4ff 0%, #f8fafc 55%, #eef2ff 100%) !important;
        border: 1px solid #c7d2fe;
        border-bottom: 3px solid #1e3a8a;
        padding: 8px 10px;
        margin-bottom: 10px;
        border-radius: 6px;
    }
    .ed-print-banner img.ed-print-photo {
        width: 86px; height: 86px; object-fit: cover;
        border: 2px solid #1e3a8a; border-radius: 8px;
    }
    .ed-print-banner h1 {
        margin: 0 0 2px; font-size: 18px; font-weight: 800; color: #1e3a8a;
    }
    .ed-print-banner .meta { font-size: 12px; color: #334155; font-weight: 700; }
    .ed-print-banner .ids { margin-top: 6px; font-size: 11px; color: #475569; }
    .ed-print-brand { text-align: left; }
    .ed-print-brand img { height: 42px; object-fit: contain; }
    .ed-print-brand small { display: block; font-size: 10px; color: #64748b; }
    .ed-print-brand b { display: block; font-size: 12px; color: #1e3a8a; }
    .ed-body { padding: 0 !important; }
    .ed-kpis { gap: 6px; margin-bottom: 10px; }
    .ed-kpi {
        border-radius: 6px; padding: 6px 4px;
        border: 1px solid #bfdbfe;
        background: #eff6ff !important;
    }
    .ed-kpi:nth-child(2) { background: #ecfdf5 !important; border-color: #a7f3d0; }
    .ed-kpi:nth-child(3) { background: #fff7ed !important; border-color: #fed7aa; }
    .ed-kpi:nth-child(4) { background: #fef2f2 !important; border-color: #fecaca; }
    .ed-kpi b { font-size: 13px; color: #0f172a; }
    .ed-kpi span { font-size: 9px; color: #475569; }
    .ed-sec {
        border: 1px solid #dbe3ee;
        border-radius: 6px;
        margin-bottom: 8px;
        overflow: hidden;
        break-inside: avoid;
        page-break-inside: avoid;
    }
    .ed-sec h2 {
        background: #1e3a8a !important;
        color: #fff !important;
        padding: 5px 8px;
        font-size: 11px;
        border-bottom: 0;
    }
    .ed-sec.info h2 { background: #0f766e !important; }
    .ed-sec.warn h2 { background: #c2410c !important; }
    .ed-sec.ok h2 { background: #15803d !important; }
    .ed-item { padding: 5px 8px; }
    .ed-item:nth-child(odd) { background: #f8fafc !important; }
    .ed-item small { font-size: 9px; color: #64748b; }
    .ed-item b { font-size: 11px; font-weight: 700; color: #0f172a; }
    .ed-empty, .ed-list { padding: 6px 8px; font-size: 11px; }
    .ed-tag {
        border-radius: 4px; padding: 2px 7px; font-size: 10px;
        border: 1px solid #fecaca; background: #fef2f2 !important; color: #9f1239 !important;
    }
    .ed-tag.ok { border-color: #86efac; background: #ecfdf5 !important; color: #166534 !important; }
    .ed-table th, .ed-table td {
        border: 1px solid #c7d2fe !important;
        padding: 4px 6px !important;
        font-size: 10px !important;
        text-align: right !important;
    }
    .ed-table th {
        background: #e0e7ff !important;
        color: #1e3a8a !important;
        font-weight: 800;
    }
    .ed-table tr:nth-child(even) td { background: #f8fafc !important; }
    .ed-print-foot {
        display: flex !important;
        justify-content: space-between;
        border-top: 2px solid #1e3a8a;
        background: #eef4ff !important;
        margin-top: 10px;
        padding: 6px 8px;
        font-size: 10px;
        color: #334155;
        border-radius: 4px;
    }
}
</style>

<div class="ed-wrap">
    <div class="ed-toolbar no-print">
        <a class="btn btn-outline-secondary" href="{{ route('employee-dossier.index') }}">رجوع للبحث</a>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-dark" href="{{ route('employees.show', $employee) }}" target="_blank">سجل الموظف</a>
            <button class="btn btn-dark" type="button" onclick="window.print()"><i class="fas fa-print me-1"></i> طباعة الملف</button>
        </div>
    </div>

    <article class="ed-sheet">
        <header class="ed-print-banner">
            <img class="ed-print-photo" src="{{ $photo }}" alt="{{ $employee->name }}"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=1e293b&color=fff&size=180';">
            <div>
                <h1>{{ $employee->name }}</h1>
                <div class="meta">{{ $employee->job_title ?? 'بدون مسمى' }} · {{ $employee->project->name ?? '—' }} · {{ $employee->department->name ?? 'بدون قسم' }}</div>
                <div class="ids">  الرقم الوظيفي {{ $employee->job_number ?: '—' }} · {{ $employee->is_active ? 'نشط' : 'غير نشط' }}</div>
            </div>
            <div class="ed-print-brand">
                <img src="{{ asset('img/logoo.jpg') }}" alt="الشعار">
                <b>{{ config('app.company_name') }}</b>
                <small>ملف الموظف الشامل</small>
                <small>{{ now()->format('Y-m-d H:i') }}</small>
            </div>
        </header>
        <header class="ed-hero">
            <img class="ed-photo" src="{{ $photo }}" alt="{{ $employee->name }}"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=1e293b&color=fff&size=296';">
            <h1>{{ $employee->name }}</h1>
            <div class="meta">{{ $employee->job_title ?? 'بدون مسمى' }} · {{ $employee->project->name ?? '—' }}</div>
            <div class="ed-pills">
                <span class="ed-pill">الرقم الوظيفي: {{ $employee->job_number ?: '—' }}</span>
                <span class="ed-pill">{{ $employee->is_active ? 'نشط' : 'غير نشط' }}</span>
                <span class="ed-pill">{{ $employee->department->name ?? 'بدون قسم' }}</span>
            </div>
        </header>

        <div class="ed-body">
            <div class="ed-kpis">
                <div class="ed-kpi"><b>{{ $missingCount }}</b><span>نواقص بيانات/مستندات</span></div>
                <div class="ed-kpi"><b>{{ $custodyCount }}</b><span>عهد حالية</span></div>
                <div class="ed-kpi"><b>{{ number_format((float) ($annualLeave['remaining'] ?? 0), 1) }}</b><span>رصيد إجازة سنوية</span></div>
                <div class="ed-kpi"><b>{{ (int) ($attendance['absent'] ?? 0) }}</b><span>غيابات هذا الشهر</span></div>
            </div>

            <section class="ed-sec">
                <h2>البيانات الشخصية والوظيفية</h2>
                <div class="ed-grid">
                    <div class="ed-item"><small>الرقم الوطني / الجواز</small><b>{{ $employee->id_number ?: '—' }}</b></div>
                    <div class="ed-item"><small>الهاتف</small><b>{{ $employee->phone ?: '—' }}</b></div>
                    <div class="ed-item"><small>الجنسية</small><b>{{ $employee->nationality ?: '—' }}</b></div>
                    <div class="ed-item"><small>تاريخ الميلاد</small><b>{{ $employee->birth_date ?: '—' }}</b></div>
                    <div class="ed-item"><small>العنوان</small><b>{{ $employee->address ?: '—' }}</b></div>
                    <div class="ed-item"><small>الشهادة</small><b>{{ $employee->certificate ?: '—' }}</b></div>
                    <div class="ed-item"><small>تاريخ التعيين</small><b>{{ optional($hireDate)->format('Y-m-d') ?: '—' }}</b></div>
                    <div class="ed-item"><small>الوردية</small><b>{{ $employee->shift->name ?? '—' }}</b></div>
                    <div class="ed-item"><small>الحالة الاجتماعية</small><b>{{ $employee->marital_status ?: '—' }}</b></div>
                    <div class="ed-item"><small>العملة</small><b>{{ $hideSalary ? '—' : ($employee->currency ?: '—') }}</b></div>
                </div>
            </section>

            <section class="ed-sec {{ $activeContract ? 'info' : '' }}">
                <h2>العقود</h2>
                @if(!$activeContract && $contracts->isEmpty() && !$employee->has_contract)
                    <div class="ed-empty">لا يوجد عقد مسجّل لهذا الموظف.</div>
                @else
                    <div class="ed-grid">
                        <div class="ed-item">
                            <small>حالة العقد الحالي</small>
                            <b>
                                @if($activeContract && $activeContract->end_date)
                                    @php $end = \Carbon\Carbon::parse($activeContract->end_date); @endphp
                                    {{ $end->isPast() ? 'منتهٍ' : 'ساري' }} حتى {{ $end->format('Y-m-d') }}
                                    @if(!$end->isPast()) · متبقي {{ now()->diffInDays($end, true) }} يوماً @endif
                                @else
                                    {{ $employee->has_contract ? 'مسجّل بدون تاريخ نهاية واضح' : 'غير محدد' }}
                                @endif
                            </b>
                        </div>
                        <div class="ed-item">
                            <small>بداية العقد الحالي</small>
                            <b>{{ $activeContract && $activeContract->start_date ? \Carbon\Carbon::parse($activeContract->start_date)->format('Y-m-d') : ($employee->contract_start_date ?: '—') }}</b>
                        </div>
                        <div class="ed-item">
                            <small>عدد العقود المسجلة</small>
                            <b>{{ $contracts->count() ?: ($employee->has_contract ? 1 : 0) }}</b>
                        </div>
                    </div>
                    @if($contracts->isNotEmpty())
                        <table class="ed-table">
                            <tr>
                                <th>من</th>
                                <th>إلى</th>
                                <th>الحالة</th>
                            </tr>
                            @foreach($contracts as $contract)
                                @php
                                    $cEnd = \Carbon\Carbon::parse($contract->end_date);
                                    $cStart = \Carbon\Carbon::parse($contract->start_date);
                                    $isNow = $cStart->lte(now()) && $cEnd->gte(now());
                                @endphp
                                <tr>
                                    <td>{{ $cStart->format('Y-m-d') }}</td>
                                    <td>{{ $cEnd->format('Y-m-d') }}</td>
                                    <td>{{ $isNow ? 'الحالي' : ($cEnd->isPast() ? 'منتهٍ' : 'قادم') }}</td>
                                </tr>
                            @endforeach
                        </table>
                    @endif
                @endif
            </section>

            <section class="ed-sec">
                <h2>الإجازة السنوية</h2>
                @if(empty($annualLeave['has_contract']))
                    <div class="ed-empty">الإجازة السنوية تُحسب للموظفين المتعاقدين. هذا الموظف بدون عقد.</div>
                @else
                    <div class="ed-grid">
                        <div class="ed-item"><small>موعد الاستحقاق</small><b>{{ $annualLeave['entitlement_label'] }}</b></div>
                        <div class="ed-item"><small>الرصيد المتبقي</small><b>{{ number_format((float) $annualLeave['remaining'], 1) }} يوم</b></div>
                        <div class="ed-item">
                            <small>إجازة سنوية قادمة / جارية</small>
                            <b>
                                @if($annualLeave['current'])
                                    جارية من {{ $annualLeave['current']->start_date }} إلى {{ $annualLeave['current']->end_date }}
                                @elseif($annualLeave['upcoming'])
                                    قادمة من {{ $annualLeave['upcoming']->start_date }} إلى {{ $annualLeave['upcoming']->end_date }}
                                @else
                                    لا توجد إجازة سنوية مجدولة
                                @endif
                            </b>
                        </div>
                        <div class="ed-item">
                            <small>آخر إجازة سنوية</small>
                            <b>
                                @if($annualLeave['last'])
                                    من {{ $annualLeave['last']->start_date }} إلى {{ $annualLeave['last']->end_date }}
                                @else
                                    لا يوجد سجل سابق
                                @endif
                            </b>
                        </div>
                    </div>
                @endif
            </section>

            <section class="ed-sec">
                <h2>تغييرات وظيفية — آخر 4 شهور</h2>
                @if($jobChanges->isEmpty())
                    <div class="ed-empty">لا توجد تغييرات وظيفية خلال آخر أربعة أشهر.</div>
                @else
                    <table class="ed-table">
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>من</th>
                            <th>إلى</th>
                            <th>السبب</th>
                        </tr>
                        @foreach($jobChanges as $change)
                            <tr>
                                <td>{{ $change['date'] }}</td>
                                <td>{{ $change['type'] }}</td>
                                <td>{{ $change['from'] }}</td>
                                <td>{{ $change['to'] }}</td>
                                <td>{{ $change['reason'] ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </section>

            <section class="ed-sec {{ $missingCount ? 'warn' : 'ok' }}">
                <h2>اكتمال الملف</h2>
                @if(!$missingCount)
                    <div class="ed-empty">الملف مكتمل: لا توجد حقول أو مستندات إلزامية ناقصة.</div>
                @else
                    <div class="ed-list">
                        @foreach($missingFields as $item)
                            <span class="ed-tag">حقل: {{ $item }}</span>
                        @endforeach
                        @foreach($missingDocuments as $item)
                            <span class="ed-tag">مستند: {{ $item }}</span>
                        @endforeach
                    </div>
                @endif
                @if($employee->documents->count())
                    <div class="ed-list">
                        @foreach($employee->documents->pluck('type')->unique() as $docType)
                            <span class="ed-tag ok">{{ $docType }}</span>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="ed-sec info">
                <h2>العهد الحالية</h2>
                @if(!$custodyCount)
                    <div class="ed-empty">لا توجد عهد أجهزة أو سيارات أو شرائح على هذا الموظف.</div>
                @else
                    <table class="ed-table">
                        @foreach($devices as $device)
                            <tr>
                                <td>جهاز</td>
                                <td>{{ $device->name }}</td>
                                <td>{{ $device->type }}</td>
                                <td>{{ $device->serial_number }}</td>
                            </tr>
                        @endforeach
                        @foreach($vehicles as $assignment)
                            <tr>
                                <td>مركبة</td>
                                <td>{{ optional($assignment->vehicle)->name }}</td>
                                <td>{{ optional($assignment->vehicle)->plate_number }}</td>
                                <td>{{ optional($assignment->assigned_date)->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                        @foreach($sims as $sim)
                            <tr>
                                <td>شريحة</td>
                                <td>{{ $sim->number }}</td>
                                <td>{{ $sim->company }}</td>
                                <td>{{ optional($sim->assignment_date)->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </section>

            <section class="ed-sec">
                <h2>بطاقة الحصر والسكن</h2>
                <div class="ed-grid">
                    <div class="ed-item">
                        <small>بطاقة الحصر</small>
                        @if($census)
                            <b>{{ $census['expired'] ? 'منتهية' : 'سارية' }} حتى {{ $census['expiry'] }}</b>
                        @else
                            <b>غير مسجلة</b>
                        @endif
                    </div>
                    <div class="ed-item">
                        <small>السكن الحالي</small>
                        <b>
                            @if($housing && $room)
                                {{ optional($site)->name }} · {{ optional($apartment)->name }} · غرفة {{ $room->room_number }}
                            @else
                                غير مسكن
                            @endif
                        </b>
                    </div>
                </div>
            </section>

            <section class="ed-sec">
                <h2>الحضور والإجازة والتدريب</h2>
                <div class="ed-grid">
                    <div class="ed-item">
                        <small>حضور الشهر الحالي</small>
                        <b>
                            @forelse($attendance as $status => $total)
                                {{ $statusMap[$status] ?? $status }}: {{ $total }}@if(!$loop->last) · @endif
                            @empty
                                لا توجد حركة هذا الشهر
                            @endforelse
                        </b>
                    </div>
                    <div class="ed-item">
                        <small>إجازة جارية</small>
                        <b>
                            @if($currentLeave)
                                {{ $leaveTypeMap[$currentLeave->type] ?? $currentLeave->type }}
                                من {{ $currentLeave->start_date }} إلى {{ $currentLeave->end_date }}
                            @else
                                لا توجد إجازة حالياً
                            @endif
                        </b>
                    </div>
                    <div class="ed-item">
                        <small>التدريب</small>
                        <b>
                            @if($training)
                                تحت التدريب حتى {{ optional($training->training_end_date)->format('Y-m-d') }}
                            @else
                                ليس تحت التدريب
                            @endif
                        </b>
                    </div>
                    <div class="ed-item">
                        <small>انصراف مبكر هذا الشهر</small>
                        <b>{{ (int) ($attendance['early_leave'] ?? 0) }}</b>
                    </div>
                </div>
            </section>

            <section class="ed-sec">
                <h2>الراتب والسلف</h2>
                <div class="ed-grid">
                    <div class="ed-item">
                        <small>الراتب الأساسي</small>
                        <b>
                            @if($hideSalary)
                                مخفي حسب الصلاحية
                            @else
                                {{ number_format((float) $employee->base_salary, 2) }} {{ $employee->currency ?: '' }}
                            @endif
                        </b>
                    </div>
                    <div class="ed-item">
                        <small>سلف قائمة</small>
                        <b>
                            @if($advances->isEmpty())
                                لا توجد سلف متبقية
                            @else
                                {{ $advances->count() }} سلفة · المتبقي {{ number_format($advances->sum('remaining_now'), 2) }}
                            @endif
                        </b>
                    </div>
                </div>
                @if($advances->isNotEmpty() && !$hideSalary)
                    <table class="ed-table">
                        <tr><th>المبلغ</th><th>المتبقي</th><th>التاريخ</th></tr>
                        @foreach($advances as $advance)
                            <tr>
                                <td>{{ number_format((float) $advance->amount, 2) }}</td>
                                <td>{{ number_format((float) $advance->remaining_now, 2) }}</td>
                                <td>{{ $advance->date ?? $advance->created_at }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </section>
        </div>
        <footer class="ed-print-foot">
            <span>ملف موظف شامل — سري للاستخدام الداخلي</span>
            <span>طُبع بواسطة {{ Auth::user()->name ?? '—' }} في {{ now()->format('Y-m-d H:i') }}</span>
        </footer>
    </article>
</div>
@endsection
