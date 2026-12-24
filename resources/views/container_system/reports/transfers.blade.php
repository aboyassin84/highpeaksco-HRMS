@extends('layouts.app')

@section('title', 'تقرير تنقلات التريلات والحاويات')

@section('content')
<div class="container-fluid py-4 transfers-report-page">
    <div class="totals-hero mb-4 d-print-none">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="totals-hero-icon">
                    <i class="fas fa-route"></i>
                </div>
                <div>
                    <h1 class="mb-1">تقرير التنقلات</h1>
                    <p class="mb-0">اختر المشروع لمعرفة التريلات والحاويات ومن أين جاءت قبل الوصول إليه</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('containers.index') }}" class="totals-btn ghost">
                    <i class="fas fa-boxes"></i>
                    <span>كل الوحدات</span>
                </a>
                <a href="{{ route('containers.totals', request()->query()) }}" class="totals-btn ghost">
                    <i class="fas fa-chart-pie"></i>
                    <span>إجماليات</span>
                </a>
                @if($selectedProject)
                    <button type="button" onclick="window.print()" class="totals-btn">
                        <i class="fas fa-print"></i>
                        <span>طباعة</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('containers.reports.transfers') }}" class="totals-filter mb-4 d-print-none">
        <div>
            <div class="totals-filter-label">المشروع</div>
            <select name="project_id" class="form-select totals-select" required>
                <option value="">اختر المشروع</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" @selected((int) $selectedProjectId === (int) $project->id)>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <div class="totals-filter-label">الوحدة</div>
            <select name="unit_type" class="form-select totals-select">
                <option value="" @selected($unitType === '')>الكل</option>
                <option value="trailer" @selected($unitType === 'trailer')>تريلات فقط</option>
                <option value="container" @selected($unitType === 'container')>حاويات فقط</option>
            </select>
        </div>
        <div>
            <div class="totals-filter-label">العرض</div>
            <select name="scope" class="form-select totals-select">
                <option value="current" @selected($scope === 'current')>الموجودة حالياً في المشروع</option>
                <option value="all" @selected($scope === 'all')>كل ما وصل للمشروع (حتى لو غادر)</option>
            </select>
        </div>
        <button type="submit" class="totals-btn primary">
            <i class="fas fa-eye"></i>
            <span>عرض</span>
        </button>
    </form>

    @if(!$selectedProject)
        <div class="totals-empty d-print-none">
            <i class="fas fa-map-signs"></i>
            <h3>اختر مشروعاً لعرض التنقلات</h3>
            <p>يظهر لكل تريلة أو حاوية المشروع السابق، وتاريخ الوصول، ومسار التنقل كامل.</p>
        </div>
    @else
        @php
            $unitTypeLabel = $unitType === 'trailer' ? 'تريلات فقط' : ($unitType === 'container' ? 'حاويات فقط' : 'الكل');
            $scopeLabel = $scope === 'all' ? 'كل ما وصل للمشروع (حتى لو غادر)' : 'الموجودة حالياً في المشروع';
        @endphp

        <div class="screen-report">
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="totals-stat">
                    <span>إجمالي الوحدات</span>
                    <strong>{{ $stats['total'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="totals-stat accent">
                    <span>تريلات</span>
                    <strong>{{ $stats['trailers'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="totals-stat">
                    <span>حاويات</span>
                    <strong>{{ $stats['containers'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="totals-stat muted">
                    <span>قادمة من مشروع سابق</span>
                    <strong>{{ $stats['with_origin'] }}</strong>
                </div>
            </div>
        </div>

        <div class="totals-panel">
            <div class="totals-panel-head">
                <h3>
                    {{ $scope === 'current' ? 'الوحدات الحالية في المشروع' : 'سجل الوصول للمشروع' }}
                </h3>
                <small>{{ $selectedProject->name }}</small>
            </div>

            @if($rows->isEmpty())
                <p class="totals-hint">لا توجد تريلات أو حاويات مطابقة لهذا الاختيار.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle transfers-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الوحدة</th>
                                <th>جاءت من</th>
                                <th>وصلت بتاريخ</th>
                                <th>المسار</th>
                                <th>الحالة</th>
                                <th class="d-print-none"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $index => $row)
                                @php $container = $row['container']; $stay = $row['stay']; @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="unit-name">{{ $container->name ?? 'وحدة محذوفة' }}</div>
                                        <div class="unit-meta">
                                            <span class="badge {{ ($container->container_type ?? '') === 'trailer' ? 'bg-warning text-dark' : 'bg-info' }}">
                                                {{ ($container->container_type ?? '') === 'trailer' ? 'تريلة' : 'حاوية' }}
                                            </span>
                                            @if($container)
                                                <code>{{ $container->code }}</code>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($row['is_first'])
                                            <span class="text-muted">تعيين أول — لا يوجد مشروع سابق</span>
                                        @else
                                            <strong>{{ $row['from_label'] }}</strong>
                                        @endif
                                    </td>
                                    <td>{{ optional($stay->start_date)->format('Y-m-d') }}</td>
                                    <td>
                                        @if($row['path']->isEmpty())
                                            <span class="text-muted">—</span>
                                        @else
                                            <div class="path-chips">
                                                @foreach($row['path'] as $step)
                                                    <span class="path-chip {{ $loop->last ? 'is-final' : '' }}">{{ $step }}</span>
                                                    @if(!$loop->last)
                                                        <i class="fas fa-arrow-left path-arrow"></i>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['is_current'])
                                            <span class="badge bg-success">موجودة الآن</span>
                                        @else
                                            <span class="badge bg-secondary">غادرت {{ optional($stay->end_date)->format('Y-m-d') }}</span>
                                        @endif
                                        @if($stay->movedBy)
                                            <div class="small text-muted mt-1">بواسطة {{ $stay->movedBy->name }}</div>
                                        @endif
                                    </td>
                                    <td class="d-print-none">
                                        @if($container)
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('containers.show', $container) }}">التفاصيل</a>
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('containers.location-print', [$container, $stay]) }}">محضر النقل</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        </div>

        <div class="print-report">
            <header class="print-header">
                <div class="logo-wrap">
                    <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" class="print-logo">
                </div>
                <div class="print-header-text">
                    <div class="company-ar">{{ config('app.company_name') }}</div>
                    <div class="company-en">{{ config('app.company_name_en') }}</div>
                    <div class="report-title">تقرير تنقلات التريلات والحاويات</div>
                </div>
                <div class="print-meta">
                    <div class="meta-label">تاريخ التقرير</div>
                    <div class="meta-value">{{ now()->format('Y-m-d') }}</div>
                </div>
            </header>

            <div class="scope-bar">
                <div>
                    <span class="scope-label">المشروع</span>
                    <span>{{ $selectedProject->name }}</span>
                </div>
                <div>
                    <span class="scope-label">أُعد بواسطة</span>
                    <span>{{ Auth::user()->name ?? '—' }}</span>
                </div>
                <div>
                    <span class="scope-label">نوع الوحدة</span>
                    <span>{{ $unitTypeLabel }}</span>
                </div>
                <div>
                    <span class="scope-label">نطاق العرض</span>
                    <span>{{ $scopeLabel }}</span>
                </div>
            </div>

            <div class="summary-grid">
                <div class="summary-card stat-total">
                    <div class="summary-label">إجمالي الوحدات</div>
                    <div class="summary-value">{{ number_format($stats['total']) }}</div>
                </div>
                <div class="summary-card stat-trailers">
                    <div class="summary-label">تريلات</div>
                    <div class="summary-value">{{ number_format($stats['trailers']) }}</div>
                </div>
                <div class="summary-card stat-containers">
                    <div class="summary-label">حاويات</div>
                    <div class="summary-value">{{ number_format($stats['containers']) }}</div>
                </div>
                <div class="summary-card stat-origin">
                    <div class="summary-label">قادمة من مشروع سابق</div>
                    <div class="summary-value">{{ number_format($stats['with_origin']) }}</div>
                </div>
            </div>

            <h3 class="print-section-title">
                {{ $scope === 'current' ? 'الوحدات الحالية ومسار وصولها' : 'سجل الوصول للمشروع ومسار التنقل' }}
            </h3>
            <table class="print-table">
                <thead>
                    <tr>
                        <th class="col-num">#</th>
                        <th>الوحدة</th>
                        <th>النوع</th>
                        <th>الكود</th>
                        <th>جاءت من</th>
                        <th>تاريخ الوصول</th>
                        <th>المسار</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $index => $row)
                        @php $container = $row['container']; $stay = $row['stay']; @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="col-name">{{ $container->name ?? '—' }}</td>
                            <td>{{ ($container->container_type ?? '') === 'trailer' ? 'تريلة' : 'حاوية' }}</td>
                            <td>{{ $container->code ?? '—' }}</td>
                            <td class="col-name">{{ $row['is_first'] ? 'تعيين أول' : ($row['from_label'] ?: '—') }}</td>
                            <td>{{ optional($stay->start_date)->format('Y-m-d') }}</td>
                            <td class="col-name">
                                @if($row['path']->isEmpty())
                                    —
                                @else
                                    <div class="path-print">
                                        @foreach($row['path'] as $step)
                                            <span class="path-print-chip {{ $loop->last ? 'is-final' : '' }}">{{ $step }}</span>
                                            @if(!$loop->last)
                                                <span class="path-print-arrow">←</span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>
                                {{ $row['is_current'] ? 'موجودة الآن' : 'غادرت '.optional($stay->end_date)->format('Y-m-d') }}
                                @if($stay->movedBy)
                                    <br><small>بواسطة {{ $stay->movedBy->name }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-row">لا توجد تريلات أو حاويات مطابقة لهذا الاختيار</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="print-footer">
                نظام إدارة التريلات والحاويات — تقرير التنقلات — {{ $selectedProject->name }}
            </div>
        </div>
    @endif
</div>

<style>
.transfers-report-page { max-width: 1280px; }
.totals-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #312e81 100%);
    color: #fff;
    border-radius: 1.25rem;
    padding: 1.5rem 1.75rem;
}
.totals-hero h1 { font-size: 1.45rem; font-weight: 800; }
.totals-hero p { color: rgba(255,255,255,.72); font-size: .92rem; margin: 0; }
.totals-hero-icon {
    width: 52px; height: 52px; border-radius: 16px; display: grid; place-items: center;
    background: rgba(196, 181, 253, .2); color: #c4b5fd; font-size: 1.25rem;
}
.totals-btn {
    display: inline-flex; align-items: center; gap: .45rem; border: 0; border-radius: .8rem;
    padding: .7rem 1.1rem; background: rgba(255,255,255,.12); color: #fff; text-decoration: none; font-weight: 600;
}
.totals-btn.ghost { background: #e2e8f0; color: #0f172a; }
.totals-btn.primary { background: linear-gradient(135deg, #0ea5e9, #2563eb); color: #fff; }
.totals-filter {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem;
    padding: 1rem 1.15rem; display: flex; flex-wrap: wrap; align-items: flex-end; gap: .75rem;
}
.totals-filter-label { font-weight: 700; color: #334155; margin-bottom: .35rem; }
.totals-select { min-width: 220px; }
.totals-stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1rem 1.15rem; }
.totals-stat span { display: block; color: #64748b; font-size: .85rem; margin-bottom: .25rem; }
.totals-stat strong { font-size: 1.8rem; color: #0f172a; }
.totals-stat.accent strong { color: #b45309; }
.totals-stat.muted strong { color: #475569; }
.totals-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 1.1rem; padding: 1.15rem 1.25rem 1.3rem; }
.totals-panel-head { display: flex; justify-content: space-between; align-items: baseline; gap: 1rem; margin-bottom: 1rem; }
.totals-panel-head h3 { margin: 0; font-size: 1.1rem; font-weight: 800; }
.totals-panel-head small { color: #64748b; }
.totals-empty { text-align: center; padding: 4rem 1rem; color: #64748b; }
.totals-empty i { font-size: 2.5rem; margin-bottom: 1rem; color: #94a3b8; }
.totals-hint { color: #64748b; margin: 0; }
.transfers-table thead th { white-space: nowrap; background: #f8fafc; }
.unit-name { font-weight: 800; color: #0f172a; }
.unit-meta { display: flex; align-items: center; gap: .45rem; margin-top: .25rem; }
.path-chips { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem; }
.path-chip {
    background: #f1f5f9; border-radius: 999px; padding: .15rem .6rem; font-size: .78rem; color: #334155;
}
.path-chip.is-final {
    background: #059669;
    color: #fff;
    font-weight: 800;
}
.path-arrow { font-size: .65rem; color: #94a3b8; }
.path-print { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 4px; }
.path-print-chip {
    display: inline-block;
    background: #e2e8f0;
    color: #334155;
    border-radius: 999px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: 600;
}
.path-print-chip.is-final {
    background: #059669;
    color: #fff;
    font-weight: 800;
}
.path-print-arrow { color: #94a3b8; font-size: 11px; }
.print-report { display: none; }
.print-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 14px;
    padding: 14px 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #0ea5e9 100%);
    color: #fff;
}
.logo-wrap {
    width: 72px;
    height: 72px;
    border-radius: 14px;
    background: #fff;
    display: grid;
    place-items: center;
    overflow: hidden;
}
.print-logo { width: 62px; height: 62px; object-fit: contain; }
.print-header-text { flex: 1; text-align: center; }
.company-ar { font-size: 18px; font-weight: 800; color: #fff; }
.company-en { font-size: 12px; color: rgba(255,255,255,.82); letter-spacing: .3px; }
.report-title { margin-top: 8px; font-size: 16px; font-weight: 800; color: #e0f2fe; }
.print-meta {
    min-width: 110px;
    text-align: left;
    background: rgba(255,255,255,.16);
    border-radius: 10px;
    padding: 8px 10px;
    color: #fff;
}
.meta-label { font-size: 11px; color: rgba(255,255,255,.8); }
.meta-value { font-weight: 800; color: #fff; }
.scope-bar {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 14px;
}
.scope-bar > div {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 14px;
    color: #0f172a;
}
.scope-label {
    display: block;
    font-size: 11px;
    color: #1d4ed8;
    font-weight: 700;
    margin-bottom: 2px;
}
.summary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 10px;
    margin-bottom: 16px;
}
.summary-card {
    border-radius: 12px;
    padding: 12px 14px;
    text-align: center;
    color: #fff;
}
.summary-card.stat-total { background: linear-gradient(135deg, #0f172a, #1e40af); }
.summary-card.stat-trailers { background: linear-gradient(135deg, #b45309, #f59e0b); }
.summary-card.stat-containers { background: linear-gradient(135deg, #0369a1, #0ea5e9); }
.summary-card.stat-origin { background: linear-gradient(135deg, #5b21b6, #8b5cf6); }
.summary-label { font-size: 12px; opacity: .9; color: inherit; }
.summary-value { font-size: 22px; font-weight: 800; line-height: 1.2; color: #fff; }
.print-section-title {
    font-size: 14px;
    font-weight: 800;
    color: #1e3a8a;
    margin: 18px 0 8px;
    padding-right: 8px;
    border-right: 4px solid #0ea5e9;
}
.print-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 8px;
}
.print-table th,
.print-table td {
    border: 1px solid #dbe3ee;
    padding: 7px 8px;
    text-align: center;
    font-size: 12px;
}
.print-table .col-name { text-align: right; font-weight: 600; }
.print-table thead th { background: #0f172a; color: #fff; font-weight: 800; }
.print-table tbody tr:nth-child(even) { background: #f8fafc; }
.empty-row { color: #6b7280; padding: 16px !important; }
.col-num { width: 40px; }
.print-footer {
    margin-top: 16px;
    padding-top: 8px;
    border-top: 1px solid #e5e7eb;
    font-size: 11px;
    color: #64748b;
    text-align: center;
}

@media print {
    @page { size: A4 landscape; margin: 12mm 10mm; }
    html, body, .flex-grow-1, .min-vh-100 {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    nav, footer, .navbar, .sidebar, #sidebar, .d-print-none,
    .totals-hero, .totals-filter, .screen-report {
        display: none !important;
    }
    main, main.py-5, .container, .container.mt-4, .card, .card.shadow-sm,
    .row, .col-12, .transfers-report-page {
        box-shadow: none !important;
        border: 0 !important;
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .print-report {
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }
    .print-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #0ea5e9 100%) !important;
        color: #fff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .print-header .company-ar,
    .print-header .company-en,
    .print-header .report-title,
    .print-meta,
    .print-meta .meta-label,
    .print-meta .meta-value { color: #fff !important; }
    .print-meta { background: rgba(255,255,255,.16) !important; }
    .logo-wrap { background: #fff !important; }
    .summary-card.stat-total { background: linear-gradient(135deg, #0f172a, #1e40af) !important; }
    .summary-card.stat-trailers { background: linear-gradient(135deg, #b45309, #f59e0b) !important; }
    .summary-card.stat-containers { background: linear-gradient(135deg, #0369a1, #0ea5e9) !important; }
    .summary-card.stat-origin { background: linear-gradient(135deg, #5b21b6, #8b5cf6) !important; }
    .summary-card,
    .summary-label,
    .summary-value { color: #fff !important; }
    .scope-bar > div { background: #eff6ff !important; border-color: #bfdbfe !important; }
    .print-table thead th { background: #0f172a !important; color: #fff !important; }
    .print-table tbody tr:nth-child(even) { background: #f8fafc !important; }
    .path-print-chip { background: #e2e8f0 !important; color: #334155 !important; }
    .path-print-chip.is-final { background: #059669 !important; color: #fff !important; }
    .path-chip.is-final { background: #059669 !important; color: #fff !important; }
    .print-header,
    .summary-card,
    .print-table thead th,
    .print-table tbody tr:nth-child(even),
    .scope-bar > div,
    .print-meta,
    .logo-wrap {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .print-table thead { display: table-header-group; }
    .print-table tbody tr { page-break-inside: avoid; }
    .print-footer { page-break-inside: avoid; }
}
</style>
@endsection
