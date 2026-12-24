@if(($maintenanceAlerts ?? collect())->isNotEmpty())
@php $cmCount = $maintenanceAlerts->count(); @endphp
<div class="cm-alert" dir="rtl" data-cm-root>
    <button type="button" class="cm-bar" data-cm-toggle aria-expanded="false">
        <span class="cm-bell"><i class="fas fa-bell"></i><b>{{ $cmCount }}</b></span>
        <span class="cm-bar-text">
            <strong>تنبيه: {{ $cmCount }} {{ $cmCount === 1 ? 'طلب صيانة معلّق' : 'طلبات صيانة معلّقة' }}</strong>
            <small>تبقى ظاهرة حتى تسجيل النتيجة. اضغط لعرض الطلبات ومعالجتها.</small>
        </span>
        <span class="cm-open-label">عرض الطلبات <i class="fas fa-chevron-down"></i></span>
    </button>

    <div class="cm-panel" hidden>
        <div class="cm-tools">
            <input type="search" data-cm-search placeholder="ابحث باسم الموظف أو العهدة أو المشكلة" aria-label="بحث في طلبات الصيانة">
            <span data-cm-count>المعروض {{ $cmCount }} من {{ $cmCount }}</span>
        </div>
        <div class="cm-list">
            @foreach($maintenanceAlerts as $alert)
                @php
                    $search = mb_strtolower(trim(($alert->asset_label ?? '').' '.($alert->employee->name ?? '').' '.($alert->problem ?? '')));
                @endphp
                <article class="cm-item" data-cm-item data-search="{{ $search }}">
                    <button type="button" class="cm-row" data-cm-row>
                        <span class="cm-asset">{{ $alert->asset_label }}</span>
                        <span class="cm-emp">{{ $alert->employee->name ?? 'موظف' }}</span>
                        <time>{{ $alert->created_at?->diffForHumans() }}</time>
                        <span class="cm-snippet">{{ \Illuminate\Support\Str::limit($alert->problem, 80) }}</span>
                    </button>
                    <div class="cm-body" hidden>
                        <p>{{ $alert->problem }}</p>
                        <form method="POST" action="{{ route('custody-maintenance.resolve', $alert) }}">
                            @csrf
                            <textarea name="result" rows="2" maxlength="1000" required placeholder="اكتب نتيجة الصيانة"></textarea>
                            <button type="submit">تسجيل النتيجة وإغلاق الطلب</button>
                        </form>
                    </div>
                </article>
            @endforeach
            <p class="cm-empty" data-cm-empty hidden>لا توجد طلبات مطابقة للبحث.</p>
        </div>
    </div>
</div>
<style>
.cm-alert { margin-bottom: 16px; }
.cm-bar {
    width: 100%; border: 1px solid #f0d7a2; background: linear-gradient(90deg, #fff8eb, #fff);
    border-radius: 14px; display: flex; align-items: center; gap: 12px; padding: 12px 14px;
    text-align: right; cursor: pointer;
}
.cm-alert.is-open .cm-bar { border-radius: 14px 14px 0 0; }
.cm-bell { position: relative; width: 42px; height: 42px; border-radius: 12px; background: #ef6c00; color: #fff; display: grid; place-items: center; flex: 0 0 auto; }
.cm-bell b { position: absolute; top: -6px; left: -6px; background: #c62828; color: #fff; border-radius: 99px; min-width: 18px; height: 18px; font-size: 11px; display: grid; place-items: center; padding: 0 4px; }
.cm-bar-text { flex: 1; }
.cm-bar-text strong { display: block; color: #8a5a00; }
.cm-bar-text small { color: #a07a3a; }
.cm-open-label { color: #0f766e; font-weight: 700; white-space: nowrap; }
.cm-alert.is-open .cm-open-label i { transform: rotate(180deg); }
.cm-panel { border: 1px solid #f0d7a2; border-top: 0; border-radius: 0 0 14px 14px; background: #fffdf8; padding: 12px; }
.cm-tools { display: flex; gap: 10px; align-items: center; margin-bottom: 10px; }
.cm-tools input { flex: 1; border: 1px solid #ead9b4; border-radius: 10px; padding: 8px 10px; }
.cm-tools span { color: #8a5a00; font-size: .85rem; white-space: nowrap; }
.cm-list { max-height: 420px; overflow: auto; display: grid; gap: 8px; }
.cm-item { background: #fff; border: 1px solid #f3e6cc; border-radius: 12px; }
.cm-row { width: 100%; border: 0; background: transparent; display: grid; grid-template-columns: 1.3fr 1fr auto; gap: 6px 10px; padding: 10px 12px; text-align: right; cursor: pointer; }
.cm-asset { font-weight: 700; color: #1f2937; }
.cm-emp { color: #0f766e; }
.cm-row time { color: #9ca3af; font-size: .78rem; }
.cm-snippet { grid-column: 1 / -1; color: #6b7280; font-size: .85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cm-body { padding: 0 12px 12px; }
.cm-body p { margin: 0 0 8px; color: #374151; white-space: pre-wrap; }
.cm-body form { display: grid; gap: 8px; }
.cm-body textarea { width: 100%; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px 10px; }
.cm-body button { justify-self: start; border: 0; background: #0f766e; color: #fff; border-radius: 10px; padding: 8px 14px; }
.cm-empty { margin: 8px 0; color: #9ca3af; text-align: center; }
@media (max-width: 640px) {
    .cm-row { grid-template-columns: 1fr auto; }
    .cm-emp { grid-column: 1 / -1; }
}
</style>
<script>
document.querySelectorAll('[data-cm-root]').forEach(function (root) {
    var toggle = root.querySelector('[data-cm-toggle]');
    var panel = root.querySelector('.cm-panel');
    var search = root.querySelector('[data-cm-search]');
    var counter = root.querySelector('[data-cm-count]');
    var items = Array.prototype.slice.call(root.querySelectorAll('[data-cm-item]'));
    var empty = root.querySelector('[data-cm-empty]');
    var total = items.length;

    toggle.addEventListener('click', function () {
        var open = panel.hasAttribute('hidden');
        panel.hidden = !open;
        root.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) search.focus();
    });

    root.querySelectorAll('[data-cm-row]').forEach(function (row) {
        row.addEventListener('click', function () {
            var body = row.parentElement.querySelector('.cm-body');
            var willOpen = body.hasAttribute('hidden');
            root.querySelectorAll('.cm-body').forEach(function (el) { el.hidden = true; });
            body.hidden = !willOpen;
            if (willOpen) body.querySelector('textarea').focus();
        });
    });

    search.addEventListener('input', function () {
        var q = search.value.trim().toLowerCase();
        var shown = 0;
        items.forEach(function (item) {
            var match = q === '' || (item.getAttribute('data-search') || '').indexOf(q) !== -1;
            item.hidden = !match;
            if (match) shown++;
        });
        empty.hidden = shown !== 0;
        counter.textContent = 'المعروض ' + shown + ' من ' + total;
    });
});
</script>
@endif
