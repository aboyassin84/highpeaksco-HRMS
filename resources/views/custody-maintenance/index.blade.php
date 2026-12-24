@extends('layouts.app')

@section('title', 'طلبات صيانة العهدة')

@section('content')
<div class="cm-page" dir="rtl">
    <header class="cm-hero">
        <div>
            <p class="cm-kicker">العهد والصيانة</p>
            <h1>طلبات صيانة العهدة</h1>
            <p>الطلبات المعلّقة تظهر في الجرس. بعد تسجيل النتيجة تنتقل إلى السجل وتبقى بتاريخها للرجوع إليها.</p>
        </div>
        <div class="cm-stats">
            <div><b>{{ $openCount }}</b><span>معلّق</span></div>
            <div><b>{{ $archive ? $requests->count() : '—' }}</b><span>في السجل المعروض</span></div>
        </div>
    </header>

    @if(session('success'))
        <div class="cm-ok">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="cm-err">{{ $errors->first() }}</div>
    @endif

    <nav class="cm-tabs">
        <a href="{{ route('custody-maintenance.index') }}" class="{{ $archive ? '' : 'is-on' }}">الطلبات المعلّقة</a>
        <a href="{{ route('custody-maintenance.index', ['status' => 'archive']) }}" class="{{ $archive ? 'is-on' : '' }}">سجل الصيانة</a>
    </nav>

    <div class="cm-tools">
        @if($archive)
            <form class="cm-dates-form" method="GET" action="{{ route('custody-maintenance.index') }}">
                <input type="hidden" name="status" value="archive">
                <label>من<input type="date" name="from" value="{{ $from }}" required></label>
                <label>إلى<input type="date" name="to" value="{{ $to }}" required></label>
                <button type="submit">عرض السجل</button>
            </form>
        @endif
        <input type="search" id="cmSearch" placeholder="ابحث باسم الموظف أو وظيفته أو قسمه أو مشروعه أو العهدة">
        <div class="cm-filters">
            <button type="button" class="is-on" data-filter="all">الكل</button>
            <button type="button" data-filter="vehicle">السيارات</button>
            <button type="button" data-filter="device">الأجهزة</button>
        </div>
    </div>

    @if($requests->isEmpty())
        <div class="cm-none">{{ $archive ? 'لا توجد طلبات مغلقة في السجل ضمن صلاحياتك.' : 'لا توجد طلبات معلّقة ضمن صلاحياتك.' }}</div>
    @endif

    <div class="cm-grid" id="cmGrid">
        @foreach($requests as $item)
            @php
                $employee = $item->employee;
                $search = mb_strtolower(trim(implode(' ', array_filter([
                    data_get($employee, 'name'),
                    data_get($employee, 'job_title'),
                    data_get($employee, 'department.name'),
                    data_get($employee, 'project.name'),
                    $item->asset_kind,
                    $item->asset_label,
                    $item->problem,
                    $item->result,
                ]))));
            @endphp
            <article class="cm-card is-{{ $item->asset_type }} {{ $archive ? 'is-done' : '' }}" data-type="{{ $item->asset_type }}" data-search="{{ $search }}">
                <div class="cm-person">
                    <div class="cm-avatar">{{ mb_substr(data_get($employee, 'name', 'م'), 0, 1) }}</div>
                    <div class="cm-person-body">
                        <h2>{{ data_get($employee, 'name', 'موظف غير معروف') }}</h2>
                        <ul>
                            <li><span>الوظيفة</span>{{ data_get($employee, 'job_title') ?: 'غير محددة' }}</li>
                            <li><span>القسم</span>{{ data_get($employee, 'department.name', 'غير محدد') }}</li>
                            <li><span>المشروع</span>{{ data_get($employee, 'project.name', 'غير محدد') }}</li>
                        </ul>
                    </div>
                    <span class="cm-kind">{{ $item->asset_kind }}</span>
                </div>

                <div class="cm-asset">
                    <strong>{{ $item->asset_label }}</strong>
                </div>

                <div class="cm-dates">
                    <div>
                        <span>تاريخ الطلب</span>
                        <b>{{ $item->created_at?->timezone('Africa/Cairo')->format('Y/m/d') }}</b>
                        <small>{{ $item->created_at?->timezone('Africa/Cairo')->format('h:i A') }}</small>
                    </div>
                    <div>
                        <span>تاريخ الإغلاق</span>
                        @if($item->resolved_at)
                            <b>{{ $item->resolved_at->timezone('Africa/Cairo')->format('Y/m/d') }}</b>
                            <small>{{ $item->resolved_at->timezone('Africa/Cairo')->format('h:i A') }}</small>
                        @else
                            <b>لم يُغلق</b>
                        @endif
                    </div>
                </div>

                <p class="cm-problem">{{ $item->problem }}</p>

                @if($archive)
                    <div class="cm-result">
                        <span>النتيجة{{ $item->resolver ? ' — '.$item->resolver->name : '' }}</span>
                        {{ $item->result }}
                    </div>
                @else
                    <form method="POST" action="{{ route('custody-maintenance.resolve', $item) }}">
                        @csrf
                        <textarea name="result" rows="2" maxlength="1000" required placeholder="اكتب نتيجة الصيانة"></textarea>
                        <button type="submit">تسجيل النتيجة ونقل الطلب إلى السجل</button>
                    </form>
                @endif
            </article>
        @endforeach
    </div>
    <p class="cm-none" id="cmNoMatch" hidden>لا توجد طلبات مطابقة للبحث.</p>
</div>
<style>
.cm-page { max-width: 1080px; margin: 0 auto; }
.cm-hero {
    display: flex; justify-content: space-between; gap: 18px; align-items: flex-end;
    background:
        radial-gradient(circle at 0 0, rgba(201,168,76,.28), transparent 36%),
        linear-gradient(145deg, #102033, #16324a 58%, #1f6f66);
    color: #fff; border-radius: 22px; padding: 26px 28px; margin-bottom: 16px;
}
.cm-kicker { margin: 0 0 6px; letter-spacing: .08em; color: #e8c872; font-size: .78rem; }
.cm-hero h1 { margin: 0; font-size: 1.7rem; }
.cm-hero p { margin: 8px 0 0; max-width: 560px; color: rgba(255,255,255,.78); }
.cm-stats { display: flex; gap: 10px; }
.cm-stats div { min-width: 108px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.14); border-radius: 16px; padding: 12px; text-align: center; }
.cm-stats b { display: block; font-size: 1.55rem; line-height: 1; }
.cm-stats span { font-size: .75rem; opacity: .8; }
.cm-ok, .cm-err, .cm-none { border-radius: 12px; padding: 12px 14px; margin-bottom: 12px; }
.cm-ok { background: #ecfdf5; color: #047857; }
.cm-err { background: #fef2f2; color: #b91c1c; }
.cm-none { background: #f8fafc; color: #64748b; text-align: center; }
.cm-tabs { display: flex; gap: 8px; margin-bottom: 12px; }
.cm-tabs a { text-decoration: none; color: #334155; background: #fff; border: 1px solid #e2e8f0; border-radius: 999px; padding: 8px 14px; font-weight: 700; }
.cm-tabs a.is-on { background: #102033; color: #fff; border-color: #102033; }
.cm-tools { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; margin-bottom: 14px; }
.cm-dates-form { display: flex; gap: 8px; align-items: end; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 8px; }
.cm-dates-form label { display: grid; gap: 4px; font-size: .75rem; color: #64748b; }
.cm-dates-form input { border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 8px; }
.cm-dates-form button { border: 0; background: #102033; color: #fff; border-radius: 8px; padding: 8px 12px; }
.cm-tools input { flex: 1; min-width: 240px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 11px 12px; background: #fff; }
.cm-filters { display: flex; gap: 6px; }
.cm-filters button { border: 1px solid #e2e8f0; background: #fff; border-radius: 999px; padding: 8px 12px; }
.cm-filters button.is-on { background: #0f766e; color: #fff; border-color: #0f766e; }
.cm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.cm-card { background: #fff; border: 1px solid #e7edf3; border-radius: 18px; padding: 16px; box-shadow: 0 10px 28px rgba(15,23,42,.05); border-top: 4px solid #c2410c; }
.cm-card.is-device { border-top-color: #0f766e; }
.cm-card.is-done { background: #fcfdfc; }
.cm-person { display: flex; gap: 12px; align-items: flex-start; }
.cm-avatar { width: 52px; height: 52px; border-radius: 16px; background: #102033; color: #e8c872; display: grid; place-items: center; font-weight: 800; font-size: 1.2rem; flex: 0 0 auto; }
.cm-person-body { flex: 1; min-width: 0; }
.cm-person h2 { margin: 0 0 8px; font-size: 1.12rem; }
.cm-person ul { list-style: none; padding: 0; margin: 0; display: grid; gap: 4px; }
.cm-person li { font-size: .86rem; }
.cm-person span { color: #64748b; margin-left: 6px; }
.cm-kind { background: #fff7ed; color: #c2410c; border-radius: 999px; padding: 4px 8px; font-size: .75rem; font-weight: 800; }
.cm-card.is-device .cm-kind { background: #ecfdf5; color: #0f766e; }
.cm-asset { margin-top: 12px; font-size: 1rem; }
.cm-dates { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px; }
.cm-dates div { background: #f8fafc; border-radius: 12px; padding: 8px 10px; }
.cm-dates span, .cm-dates small { display: block; color: #64748b; font-size: .75rem; }
.cm-dates b { display: block; }
.cm-problem { margin: 12px 0; white-space: pre-wrap; color: #1e293b; }
.cm-result { background: #f0fdf4; border-radius: 12px; padding: 10px 12px; white-space: pre-wrap; }
.cm-result span { display: block; color: #047857; font-size: .78rem; font-weight: 700; margin-bottom: 4px; }
.cm-card form { display: grid; gap: 8px; }
.cm-card textarea { width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; padding: 8px 10px; }
.cm-card button { border: 0; background: #0f766e; color: #fff; border-radius: 10px; padding: 9px 14px; }
@media (max-width: 860px) {
    .cm-grid, .cm-hero, .cm-stats { display: grid; }
    .cm-grid { grid-template-columns: 1fr; }
    .cm-stats { grid-template-columns: 1fr 1fr; }
}
</style>
<script>
(function () {
    var search = document.getElementById('cmSearch');
    var cards = Array.prototype.slice.call(document.querySelectorAll('#cmGrid .cm-card'));
    var empty = document.getElementById('cmNoMatch');
    var filter = 'all';
    if (!search) return;
    function apply() {
        var q = search.value.trim().toLowerCase();
        var shown = 0;
        cards.forEach(function (card) {
            var typeOk = filter === 'all' || card.getAttribute('data-type') === filter;
            var textOk = q === '' || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
            var visible = typeOk && textOk;
            card.hidden = !visible;
            if (visible) shown++;
        });
        if (empty) empty.hidden = shown !== 0 || cards.length === 0;
    }
    search.addEventListener('input', apply);
    document.querySelectorAll('.cm-filters button').forEach(function (button) {
        button.addEventListener('click', function () {
            filter = button.getAttribute('data-filter');
            document.querySelectorAll('.cm-filters button').forEach(function (el) { el.classList.remove('is-on'); });
            button.classList.add('is-on');
            apply();
        });
    });
})();
</script>
@endsection
