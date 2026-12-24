@extends('layouts.app')

@section('title', 'مركز التنبيهات')

@section('content')
<style>
.n-page { max-width: 1280px; margin: 0 auto; }
.n-hero {
    background: linear-gradient(135deg, #0b1220 0%, #12263f 52%, #134e4a 100%);
    color: #fff;
    border-radius: 22px;
    padding: 22px 26px;
    margin-bottom: 18px;
    box-shadow: 0 18px 40px rgba(15, 23, 42, .18);
}
.n-hero h1 { font-size: 1.55rem; font-weight: 800; margin: 0; }
.n-hero p { margin: 6px 0 0; color: rgba(255,255,255,.72); }
.n-kpis { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; }
.n-kpi {
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 14px;
    padding: 10px 14px;
    min-width: 110px;
}
.n-kpi b { display: block; font-size: 1.35rem; line-height: 1.1; }
.n-kpi span { font-size: .78rem; opacity: .8; }
.n-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.n-page.is-filtered .n-chips { justify-content: center; }
.n-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: 7px 12px;
    color: #0f172a;
    text-decoration: none;
    font-size: .85rem;
    font-weight: 700;
}
.n-chip:hover { border-color: #94a3b8; color: #0f172a; }
.n-chip.is-active {
    background: #0f172a;
    border-color: #0f172a;
    color: #fff;
}
.n-chip.is-active .c { background: #fff; color: #0f172a; }
.n-chip i { width: 16px; text-align: center; }
.n-chip .c { background: #0f172a; color: #fff; border-radius: 999px; min-width: 22px; height: 22px; display: grid; place-items: center; font-size: .72rem; }
.n-block-hidden { display: none !important; }
.n-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 14px; }
.n-grid.is-focused {
    display: block;
    max-width: 980px;
    margin: 0 auto;
}
.n-grid.is-focused .n-card {
    display: grid;
    grid-template-columns: 1fr 1fr;
}
.n-grid.is-focused .n-card-h {
    grid-column: 1 / -1;
    padding: 16px 20px;
}
.n-grid.is-focused .n-card-h h3 { font-size: 1.15rem; }
.n-grid.is-focused .n-item {
    padding: 14px 16px;
    align-items: center;
}
.n-grid.is-focused .n-item .name { font-size: 1rem; }
#nActiveLeaves.is-focused {
    max-width: 980px;
    margin: 24px auto 0;
}
#nActiveLeaves.is-focused h5 { text-align: center; }
#nActiveLeaves.is-focused .leave-grid {
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
}
@media (max-width: 700px) {
    .n-grid.is-focused .n-card { grid-template-columns: 1fr; }
}
.n-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
}
.n-card-h {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 13px 15px;
    color: #fff;
}
.n-card-h h3 { margin: 0; font-size: .98rem; font-weight: 800; }
.n-card-h small { display: block; opacity: .8; font-weight: 500; }
.n-card-h a { color: #fff; font-size: .78rem; text-decoration: none; opacity: .9; }
.tone-gold .n-card-h { background: linear-gradient(135deg, #92400e, #b45309); }
.tone-amber .n-card-h { background: linear-gradient(135deg, #9a3412, #c2410c); }
.tone-rose .n-card-h { background: linear-gradient(135deg, #9f1239, #e11d48); }
.tone-teal .n-card-h { background: linear-gradient(135deg, #115e59, #0f766e); }
.tone-indigo .n-card-h { background: linear-gradient(135deg, #312e81, #4338ca); }
.tone-red .n-card-h { background: linear-gradient(135deg, #7f1d1d, #dc2626); }
.tone-green .n-card-h { background: linear-gradient(135deg, #14532d, #15803d); }
.tone-slate .n-card-h { background: linear-gradient(135deg, #0f172a, #334155); }
.tone-blue .n-card-h { background: linear-gradient(135deg, #1e3a8a, #2563eb); }
.tone-cyan .n-card-h { background: linear-gradient(135deg, #155e75, #0891b2); }
.tone-violet .n-card-h { background: linear-gradient(135deg, #4c1d95, #7c3aed); }
.n-project {
    display: inline-block;
    margin-top: 4px;
    border-radius: 999px;
    padding: 2px 8px;
    font-size: .72rem;
    font-weight: 800;
    color: #fff;
}
.n-item {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 14px;
    border-top: 1px solid #f1f5f9;
    text-decoration: none;
    color: inherit;
}
.n-item:hover { background: #f8fafc; }
.n-item .name { font-weight: 800; font-size: .9rem; color: #0f172a; }
.n-item .meta { color: #64748b; font-size: .75rem; margin-top: 2px; }
.n-item .detail { color: #475569; font-size: .78rem; margin-top: 2px; }
.n-badge {
    align-self: center;
    white-space: nowrap;
    border-radius: 999px;
    padding: 4px 9px;
    font-size: .72rem;
    font-weight: 800;
}
.sev-danger { background: #fee2e2; color: #991b1b; }
.sev-warning { background: #fef3c7; color: #92400e; }
.sev-info { background: #e0f2fe; color: #075985; }
.n-empty {
    background: #fff;
    border: 1px dashed #cbd5e1;
    border-radius: 18px;
    text-align: center;
    padding: 48px 20px;
    color: #64748b;
}
.n-empty i { font-size: 2.2rem; color: #10b981; display: block; margin-bottom: 10px; }
.leave-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 12px; }
.leave-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px;
}
.leave-card h4 { margin: 0; font-size: .95rem; }
.leave-bar { height: 6px; background: #e2e8f0; border-radius: 99px; overflow: hidden; margin: 8px 0 6px; }
.leave-bar span { display: block; height: 100%; background: #0f766e; }
</style>

<div class="n-page">
    <div class="n-hero">
        <div class="d-flex flex-wrap justify-content-between gap-3">
            <div>
                <h1>مركز تنبيهات الإدارة</h1>
                <p>حصر، عقود، نواقص، تدريب، طلبات، أذون، مرتبات، غياب، وإجازة سنوية قادمة خلال 60 يوماً — لمشاريعك فقط</p>
            </div>
            <a href="{{ route('notifications.active-leaves') }}" class="btn btn-light btn-sm align-self-start">الموظفون في إجازة</a>
        </div>
        <div class="n-kpis">
            <div class="n-kpi"><b>{{ $totalNotifications }}</b><span>تنبيه قائم</span></div>
            <div class="n-kpi"><b>{{ $urgentCount }}</b><span>عاجل</span></div>
            <div class="n-kpi"><b>{{ $activeLeaves->count() }}</b><span>في إجازة الآن</span></div>
        </div>
    </div>

    @if($groups->isEmpty() && $activeLeaves->isEmpty())
        <div class="n-empty">
            <i class="fas fa-check-circle"></i>
            <h5 class="text-dark">لا توجد تنبيهات تحتاج إجراء الآن</h5>
            <p class="mb-0">الملفات والعقود والحضور ضمن الحدود المعتادة لمشاريعك</p>
        </div>
    @else
        @if($groups->isNotEmpty())
            <div class="n-chips" id="nFilterChips">
                <button type="button" class="n-chip is-active" data-filter="all">
                    الكل
                    <span class="c">{{ $totalNotifications + $activeLeaves->count() }}</span>
                </button>
                @foreach($groups as $group)
                    <button type="button" class="n-chip" data-filter="{{ $group['key'] }}">
                        <i class="fas {{ $group['icon'] }}"></i>
                        {{ $group['title'] }}
                        <span class="c">{{ $group['count'] }}</span>
                    </button>
                @endforeach
                @if($activeLeaves->isNotEmpty())
                    <button type="button" class="n-chip" data-filter="active_leaves">
                        <i class="fas fa-users"></i>
                        في إجازة الآن
                        <span class="c">{{ $activeLeaves->count() }}</span>
                    </button>
                @endif
            </div>
            <div class="n-grid" id="nGroupsGrid">
                @foreach($groups as $group)
                    <section class="n-card tone-{{ $group['tone'] }}" data-group="{{ $group['key'] }}">
                        <div class="n-card-h">
                            <div>
                                <h3><i class="fas {{ $group['icon'] }} me-1"></i> {{ $group['title'] }}</h3>
                                <small>{{ $group['hint'] }} · {{ $group['count'] }}</small>
                            </div>
                            <a href="{{ $group['url'] }}">فتح</a>
                        </div>
                        @if($group['items']->isEmpty())
                            <div class="n-item">
                                <div>
                                    <div class="name">لا توجد حالات حالياً</div>
                                    <div class="detail">{{ $group['hint'] }}</div>
                                </div>
                            </div>
                        @endif
                        @foreach($group['items'] as $item)
                            @php
                                $projectColors = ['#1d4ed8','#0f766e','#b45309','#7c3aed','#be185d','#0369a1','#15803d','#c2410c','#4338ca','#0e7490','#9333ea','#b91c1c'];
                                $projectName = $item['project'] ?? '';
                                $projectColor = $projectName !== ''
                                    ? $projectColors[abs(crc32($projectName)) % count($projectColors)]
                                    : '#64748b';
                            @endphp
                            <a class="n-item" href="{{ $item['url'] ?: $group['url'] }}">
                                <div>
                                    <div class="name">{{ $item['name'] }}</div>
                                    @if($projectName && $projectName !== $item['name'])
                                        <div class="n-project" style="background: {{ $projectColor }};">{{ $projectName }}</div>
                                    @endif
                                    @if(!empty($item['meta']))<div class="meta">{{ $item['meta'] }}</div>@endif
                                    @if($item['detail'])<div class="detail">{{ $item['detail'] }}</div>@endif
                                </div>
                                <span class="n-badge sev-{{ $item['severity'] }}">{{ $item['badge'] }}</span>
                            </a>
                        @endforeach
                    </section>
                @endforeach
            </div>
        @endif

        @if($activeLeaves->isNotEmpty())
            <div id="nActiveLeaves">
            <h5 class="mt-4 mb-3 fw-bold">الموظفون في إجازة الآن</h5>
            <div class="leave-grid">
                @foreach($activeLeaves as $leave)
                    <div class="leave-card">
                        @php
                            $projectColors = ['#1d4ed8','#0f766e','#b45309','#7c3aed','#be185d','#0369a1','#15803d','#c2410c','#4338ca','#0e7490','#9333ea','#b91c1c'];
                            $projectName = $leave->employee->project->name ?? '';
                            $projectColor = $projectName !== ''
                                ? $projectColors[abs(crc32($projectName)) % count($projectColors)]
                                : '#64748b';
                        @endphp
                        <h4>{{ $leave->employee->name ?? '—' }}
                            @if(($leave->type ?? '') === 'unpaid')
                                <span class="badge bg-dark">أجازة بدون مرتب</span>
                            @endif
                        </h4>
                        @if($projectName)
                            <div class="n-project" style="background: {{ $projectColor }};">{{ $projectName }}</div>
                        @endif
                        <small class="text-muted d-block mt-1">{{ $leave->employee->department->name ?? '' }}</small>
                        <div class="d-flex justify-content-between small mt-2">
                            <span>{{ $leave->start_date_formatted }}</span>
                            <span>{{ $leave->end_date_formatted }}</span>
                        </div>
                        <div class="leave-bar"><span style="width: {{ min($leave->progress_percentage, 100) }}%"></span></div>
                        <div class="d-flex justify-content-between small">
                            <span>مضى {{ $leave->elapsed_days }}</span>
                            <strong>متبقي {{ $leave->days_remaining }} يوم</strong>
                        </div>
                    </div>
                @endforeach
            </div>
            </div>
        @endif
    @endif
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var chips = document.querySelectorAll('#nFilterChips [data-filter]');
    var cards = document.querySelectorAll('#nGroupsGrid [data-group]');
    var leaves = document.getElementById('nActiveLeaves');
    var grid = document.getElementById('nGroupsGrid');
    var page = document.querySelector('.n-page');

    function applyFilter(key) {
        chips.forEach(function (chip) {
            chip.classList.toggle('is-active', chip.getAttribute('data-filter') === key);
        });
        cards.forEach(function (card) {
            var show = key === 'all' || card.getAttribute('data-group') === key;
            card.classList.toggle('n-block-hidden', !show);
        });
        if (leaves) {
            var showLeaves = key === 'all' || key === 'active_leaves';
            leaves.classList.toggle('n-block-hidden', !showLeaves);
            leaves.classList.toggle('is-focused', key === 'active_leaves');
        }
        if (page) page.classList.toggle('is-filtered', key !== 'all');
        if (grid) grid.classList.toggle('is-focused', key !== 'all' && key !== 'active_leaves');
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            applyFilter(chip.getAttribute('data-filter'));
        });
    });

    applyFilter('all');
});
</script>
@endsection
