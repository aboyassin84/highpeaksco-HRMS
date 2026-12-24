@extends('layouts.app')

@section('title', 'طلبات إخلاء عهدة الأجهزة')

@section('content')
@php
    $pendingLabel = $openCount > 99 ? '99+' : (int) $openCount;
@endphp
<div class="dcr-page" dir="rtl">
    <header class="dcr-hero">
        <div class="dcr-hero-copy">
            <p class="dcr-kicker">الأجهزة الإلكترونية</p>
            <h1>طلبات إخلاء العهدة</h1>
            <p>استلم الأجهزة بالتسليم المعتاد من صفحة الجهاز، ثم أكّد الاستلام لإغلاق الطلب.</p>
        </div>
        <div class="dcr-hero-badges">
            <span class="dcr-count {{ $openCount ? 'is-hot' : '' }}">
                <b>{{ $pendingLabel }}</b>
                معلّق
            </span>
            @if($archive)
                <span class="dcr-count">
                    <b>{{ $requests->count() }}</b>
                    في السجل
                </span>
            @endif
        </div>
    </header>

    @if(session('success'))
        <div class="dcr-flash is-ok"><i class="fas fa-circle-check"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="dcr-flash is-err"><i class="fas fa-circle-exclamation"></i>{{ session('error') }}</div>
    @endif

    <div class="dcr-toolbar">
        <nav class="dcr-tabs">
            <a href="{{ route('devices.clearance-requests.index') }}" class="{{ $archive ? '' : 'is-on' }}">
                الطلبات المعلّقة
                @if($openCount > 0)
                    <em>{{ $pendingLabel }}</em>
                @endif
            </a>
            <a href="{{ route('devices.clearance-requests.index', ['status' => 'archive']) }}" class="{{ $archive ? 'is-on' : '' }}">السجل</a>
        </nav>
        <a class="dcr-ghost" href="{{ route('devices.index') }}">
            <i class="fas fa-laptop"></i> إدارة الأجهزة
        </a>
    </div>

    @if($archive)
        <form class="dcr-range" method="GET" action="{{ route('devices.clearance-requests.index') }}">
            <input type="hidden" name="status" value="archive">
            <label>
                من
                <input type="date" name="from" value="{{ $from }}" max="{{ now()->toDateString() }}">
            </label>
            <label>
                إلى
                <input type="date" name="to" value="{{ $to }}" max="{{ now()->toDateString() }}">
            </label>
            <button type="submit">عرض</button>
            <a href="{{ route('devices.clearance-requests.index', ['status' => 'archive']) }}">هذا الشهر</a>
        </form>
    @endif

    @if($requests->isEmpty())
        <div class="dcr-none">
            <i class="fas fa-inbox"></i>
            <strong>{{ $archive ? 'لا توجد طلبات مكتملة في هذه الفترة' : 'لا توجد طلبات معلّقة ضمن مشاريعك' }}</strong>
            <span>{{ $archive ? 'السجل يعرض افتراضياً من أول الشهر حتى اليوم. غيّر الفترة إن لزم.' : 'عند إنهاء خدمة موظف عليه أجهزة سيظهر الطلب هنا.' }}</span>
        </div>
    @endif

    <div class="dcr-list">
        @foreach($requests as $item)
            @php
                $employee = $item->employee;
                $remaining = $item->remaining ?? collect();
                $remainingIds = $remaining->pluck('id')->map(fn ($id) => (int) $id)->all();
                $snapshot = $item->devices_snapshot ?? [];
                $ready = !$archive && $remaining->isEmpty();
                $waiting = !$archive && $remaining->isNotEmpty();
            @endphp
            <article class="dcr-card {{ $archive ? 'is-done' : ($ready ? 'is-ready' : 'is-wait') }}">
                <div class="dcr-card-top">
                    <div class="dcr-person">
                        <div class="dcr-avatar">{{ mb_substr(data_get($employee, 'name', 'م'), 0, 1) }}</div>
                        <div class="dcr-person-copy">
                            <h2>{{ data_get($employee, 'name', 'موظف غير معروف') }}</h2>
                            <p>
                                {{ data_get($employee, 'project.name') ?: ($item->project->name ?? '—') }}
                                <span>·</span>
                                {{ data_get($employee, 'department.name', 'بدون قسم') }}
                            </p>
                        </div>
                    </div>
                    @if($archive)
                        <span class="dcr-status is-done">تم الاستلام</span>
                    @elseif($ready)
                        <span class="dcr-status is-ready">جاهز للتأكيد</span>
                    @else
                        <span class="dcr-status is-wait">بانتظار التسليم</span>
                    @endif
                </div>

                <div class="dcr-facts">
                    <div>
                        <span>تاريخ الطلب</span>
                        <b>{{ $item->created_at?->format('d/m/Y · H:i') }}</b>
                    </div>
                    <div>
                        <span>طالب الإخلاء</span>
                        <b>{{ $item->requester->name ?? '—' }}</b>
                    </div>
                    <div>
                        <span>عدد الأجهزة</span>
                        <b>{{ is_array($snapshot) ? count($snapshot) : 0 }}</b>
                    </div>
                </div>

                <div class="dcr-table-wrap">
                    <div class="dcr-table-head">العهدة المطلوبة</div>
                    <div class="dcr-table">
                        <div class="dcr-tr is-head">
                            <span>الجهاز</span>
                            <span>الرقم التسلسلي</span>
                            <span>الحالة</span>
                            <span></span>
                        </div>
                        @forelse($snapshot as $device)
                            @php
                                $deviceId = $device['id'] ?? null;
                                $stillAssigned = $deviceId && in_array((int) $deviceId, $remainingIds, true);
                            @endphp
                            <div class="dcr-tr">
                                <span class="dcr-dev-name">{{ $device['name'] ?? 'جهاز' }}</span>
                                <span class="dcr-serial">{{ $device['serial_number'] ?? '—' }}</span>
                                <span>
                                    @if($archive)
                                        <em class="dcr-pill is-ok">مستلم</em>
                                    @elseif($stillAssigned)
                                        <em class="dcr-pill is-hot">مسلّم للموظف</em>
                                    @else
                                        <em class="dcr-pill is-ok">تم التسليم</em>
                                    @endif
                                </span>
                                <span class="dcr-actions">
                                    @if($deviceId)
                                        <a href="{{ route('devices.show', $deviceId) }}">
                                            {{ $stillAssigned ? 'تسليم' : 'فتح' }}
                                        </a>
                                    @endif
                                </span>
                            </div>
                        @empty
                            <div class="dcr-tr is-empty">لا توجد أجهزة في لقطة الطلب</div>
                        @endforelse
                    </div>
                </div>

                @if(!$archive)
                    @if($waiting)
                        <div class="dcr-note is-warn">
                            <i class="fas fa-triangle-exclamation"></i>
                            <div>
                                ما زال على الموظف {{ $remaining->count() }} جهاز. عند تسليم آخر جهاز من صفحة الجهاز يُغلق الطلب تلقائياً.
                            </div>
                        </div>
                    @else
                        <div class="dcr-note is-ok">
                            <i class="fas fa-circle-check"></i>
                            <div>لا توجد أجهزة متبقية. يُغلق الطلب عادة تلقائياً بعد آخر تسليم، ويمكن التأكيد يدوياً إن لزم.</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('devices.clearance-requests.complete', $item) }}" class="dcr-form">
                        @csrf
                        <input type="text" name="result" maxlength="1000" placeholder="رد الاستلام (اختياري) — الافتراضي: تم استلام العهدة">
                        <button type="submit" {{ $waiting ? 'disabled' : '' }}>
                            تأكيد تم الاستلام
                        </button>
                        @if($waiting)
                            <small>الزر يتفعّل بعد تسليم كل الأجهزة.</small>
                        @endif
                    </form>
                @else
                    <div class="dcr-note is-ok">
                        <i class="fas fa-stamp"></i>
                        <div>
                            <strong>{{ $item->resolver->name ?? '—' }}</strong>
                            — {{ $item->resolved_at?->format('d/m/Y · H:i') }}
                            <p>{{ $item->result }}</p>
                        </div>
                    </div>
                @endif
            </article>
        @endforeach
    </div>
</div>
<style>
.dcr-page {
    max-width: 860px;
    margin: 0 auto;
    padding: 4px 4px 28px;
    font-family: 'Cairo', 'Tajawal', sans-serif;
}
.dcr-hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    background: linear-gradient(135deg, #0a2f52, #163a72 55%, #1d4e89);
    color: #fff;
    border-radius: 20px;
    padding: 22px 24px;
    margin-bottom: 14px;
    box-shadow: 0 16px 36px rgba(10, 47, 82, .18);
}
.dcr-kicker {
    margin: 0 0 4px;
    color: #f5d78a;
    font-size: .75rem;
    font-weight: 800;
    letter-spacing: .04em;
}
.dcr-hero h1 { margin: 0; font-size: 1.45rem; font-weight: 800; }
.dcr-hero p {
    margin: 6px 0 0;
    max-width: 520px;
    color: rgba(255,255,255,.78);
    font-size: .9rem;
    line-height: 1.65;
}
.dcr-hero-badges { display: flex; gap: 8px; flex-wrap: wrap; }
.dcr-count {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 999px;
    padding: 8px 12px 8px 10px;
    font-size: .82rem;
    font-weight: 700;
}
.dcr-count b {
    min-width: 28px;
    height: 28px;
    display: grid;
    place-items: center;
    border-radius: 999px;
    background: rgba(255,255,255,.14);
    font-size: .95rem;
}
.dcr-count.is-hot b { background: #dc2626; color: #fff; }
.dcr-flash, .dcr-none {
    border-radius: 14px;
    padding: 12px 14px;
    margin-bottom: 12px;
}
.dcr-flash { display: flex; gap: 10px; align-items: flex-start; font-weight: 700; }
.dcr-flash.is-ok { background: #ecfdf5; color: #047857; }
.dcr-flash.is-err { background: #fef2f2; color: #b91c1c; }
.dcr-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
    flex-wrap: wrap;
}
.dcr-tabs { display: flex; gap: 6px; background: #fff; border: 1px solid #e6edf5; border-radius: 999px; padding: 4px; }
.dcr-tabs a {
    text-decoration: none;
    color: #334155;
    border-radius: 999px;
    padding: 8px 14px;
    font-weight: 800;
    font-size: .9rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.dcr-tabs a em {
    font-style: normal;
    background: #fee2e2;
    color: #b91c1c;
    border-radius: 999px;
    min-width: 20px;
    padding: 0 6px;
    font-size: .72rem;
}
.dcr-tabs a.is-on { background: #0a2f52; color: #fff; }
.dcr-tabs a.is-on em { background: #dc2626; color: #fff; }
.dcr-ghost {
    text-decoration: none;
    color: #0a2f52;
    background: #fff;
    border: 1px solid #d7e3ef;
    border-radius: 999px;
    padding: 8px 14px;
    font-weight: 800;
    font-size: .9rem;
}
.dcr-range {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 10px;
    background: #fff;
    border: 1px solid #e6edf5;
    border-radius: 14px;
    padding: 12px 14px;
    margin-bottom: 14px;
}
.dcr-range label {
    display: grid;
    gap: 4px;
    font-size: .78rem;
    font-weight: 800;
    color: #64748b;
}
.dcr-range input[type="date"] {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 10px;
    font-family: inherit;
    color: #0f294d;
    min-width: 160px;
}
.dcr-range button {
    border: 0;
    background: #0a2f52;
    color: #fff;
    border-radius: 10px;
    padding: 9px 16px;
    font-weight: 800;
    font-family: inherit;
}
.dcr-range a {
    color: #0a2f52;
    font-weight: 800;
    font-size: .86rem;
    padding: 9px 4px;
}
.dcr-none {
    background: #fff;
    border: 1px dashed #d7e3ef;
    text-align: center;
    color: #64748b;
    display: grid;
    gap: 6px;
    padding: 36px 16px;
}
.dcr-none i { font-size: 1.4rem; color: #d4a856; }
.dcr-none span { font-size: .9rem; }
.dcr-list { display: grid; gap: 14px; }
.dcr-card {
    background: #fff;
    border: 1px solid #e7edf3;
    border-radius: 18px;
    padding: 18px;
    box-shadow: 0 10px 24px rgba(15, 41, 77, .05);
}
.dcr-card.is-wait { border-right: 4px solid #f59e0b; }
.dcr-card.is-ready { border-right: 4px solid #16a34a; }
.dcr-card.is-done { border-right: 4px solid #d4a856; }
.dcr-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 14px;
}
.dcr-person { display: flex; gap: 12px; min-width: 0; }
.dcr-avatar {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    background: #0a2f52;
    color: #f5d78a;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 1.1rem;
    flex: none;
}
.dcr-person-copy { min-width: 0; }
.dcr-person h2 { margin: 0; font-size: 1.08rem; color: #0f294d; }
.dcr-person p {
    margin: 4px 0 0;
    color: #64748b;
    font-size: .84rem;
    overflow-wrap: anywhere;
}
.dcr-status {
    flex: none;
    border-radius: 999px;
    padding: 6px 10px;
    font-size: .75rem;
    font-weight: 800;
    white-space: nowrap;
}
.dcr-status.is-wait { background: #fff7ed; color: #9a3412; }
.dcr-status.is-ready { background: #ecfdf5; color: #047857; }
.dcr-status.is-done { background: #fffbeb; color: #92400e; }
.dcr-facts {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
    margin-bottom: 14px;
}
.dcr-facts div {
    background: #f7f9fc;
    border: 1px solid #eef2f7;
    border-radius: 12px;
    padding: 9px 11px;
}
.dcr-facts span { display: block; color: #64748b; font-size: .72rem; margin-bottom: 3px; }
.dcr-facts b { color: #0f294d; font-size: .92rem; overflow-wrap: anywhere; }
.dcr-table-head {
    font-weight: 800;
    color: #0a2f52;
    margin-bottom: 8px;
    font-size: .92rem;
}
.dcr-table {
    border: 1px solid #e8eef5;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 12px;
}
.dcr-tr {
    display: grid;
    grid-template-columns: 1.4fr .9fr .9fr auto;
    gap: 8px;
    align-items: center;
    padding: 10px 12px;
    border-top: 1px solid #eef2f7;
    font-size: .86rem;
}
.dcr-tr.is-head {
    border-top: 0;
    background: #f8fafc;
    color: #64748b;
    font-size: .72rem;
    font-weight: 800;
}
.dcr-tr.is-empty { grid-template-columns: 1fr; color: #64748b; text-align: center; }
.dcr-dev-name { font-weight: 800; color: #0f294d; overflow-wrap: anywhere; }
.dcr-serial { color: #64748b; font-family: ui-monospace, Consolas, monospace; overflow-wrap: anywhere; }
.dcr-pill {
    display: inline-block;
    border-radius: 999px;
    padding: 3px 8px;
    font-style: normal;
    font-size: .72rem;
    font-weight: 800;
}
.dcr-pill.is-hot { background: #fee2e2; color: #b91c1c; }
.dcr-pill.is-ok { background: #ecfdf5; color: #047857; }
.dcr-actions a {
    display: inline-block;
    text-decoration: none;
    background: #0a2f52;
    color: #fff;
    border-radius: 999px;
    padding: 5px 11px;
    font-size: .78rem;
    font-weight: 800;
    white-space: nowrap;
}
.dcr-note {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    border-radius: 12px;
    padding: 11px 12px;
    font-size: .88rem;
    line-height: 1.65;
    margin-bottom: 10px;
}
.dcr-note i { margin-top: 3px; }
.dcr-note.is-warn { background: #fff7ed; color: #9a3412; }
.dcr-note.is-ok { background: #ecfdf5; color: #065f46; }
.dcr-note p { margin: 6px 0 0; color: #134e4a; font-weight: 700; }
.dcr-form { display: grid; gap: 8px; }
.dcr-form input {
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px 12px;
    font-family: inherit;
}
.dcr-form button {
    border: 0;
    background: linear-gradient(135deg, #157347, #0f766e);
    color: #fff;
    border-radius: 12px;
    padding: 11px 14px;
    font-weight: 800;
    font-family: inherit;
}
.dcr-form button:disabled { background: #94a3b8; cursor: not-allowed; }
.dcr-form small { color: #64748b; font-size: .78rem; }
@media (max-width: 720px) {
    .dcr-hero { display: grid; }
    .dcr-facts, .dcr-tr { grid-template-columns: 1fr; }
    .dcr-tr.is-head { display: none; }
    .dcr-actions a { width: 100%; text-align: center; }
}
</style>
@endsection
