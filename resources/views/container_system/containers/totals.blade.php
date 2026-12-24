@extends('layouts.app')

@section('title', 'إجماليات الحاويات')

@section('content')
<div class="container-fluid py-4 container-totals-page">
    <div class="totals-hero mb-4 d-print-none">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="totals-hero-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div>
                    <h1 class="mb-1">إجماليات المشروع</h1>
                    <p class="mb-0">عدد الحاويات وقطع المحتوى لكل وحدة، ثم إجمالي كل صنف في المشروع</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('containers.index') }}" class="totals-btn ghost">
                    <i class="fas fa-boxes"></i>
                    <span>كل الوحدات</span>
                </a>
                <a href="{{ route('containers.reports.transfers', request()->query()) }}" class="totals-btn ghost">
                    <i class="fas fa-route"></i>
                    <span>التنقلات</span>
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

    <form method="GET" action="{{ route('containers.totals') }}" class="totals-filter mb-4 d-print-none">
        <div class="totals-filter-label">المشروع</div>
        <select name="project_id" class="form-select totals-select" required>
            <option value="">اختر المشروع</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}" @selected((int) $selectedProjectId === (int) $project->id)>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="totals-btn primary">
            <i class="fas fa-eye"></i>
            <span>عرض</span>
        </button>
    </form>

    @if(!$selectedProject)
        <div class="totals-empty d-print-none">
            <i class="fas fa-folder-open"></i>
            <h3>اختر مشروعاً لعرض الإجماليات</h3>
            <p>يظهر عدد الحاويات الحالية في المشروع، قطع المحتوى داخل كل حاوية، ثم مجموع كل صنف.</p>
        </div>
    @else
        <div class="screen-report">
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-4">
                <div class="totals-stat">
                    <span>الحاويات</span>
                    <strong>{{ $containerCount }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="totals-stat accent">
                    <span>إجمالي القطع</span>
                    <strong>{{ $totalPieces }}</strong>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="totals-stat muted">
                    <span>أصناف المحتوى</span>
                    <strong>{{ $itemTotals->count() }}</strong>
                </div>
            </div>
        </div>

        <div class="totals-panel mb-4">
            <div class="totals-panel-head">
                <h3>إجماليات المحتوى بالمشروع</h3>
                <small>{{ $selectedProject->name }}</small>
            </div>
            @if($itemTotals->isEmpty())
                <p class="totals-hint">لا يوجد محتوى مسجّل على حاويات هذا المشروع.</p>
            @else
                <div class="totals-items">
                    @foreach($itemTotals as $item)
                        <div class="totals-item-chip">
                            <span class="qty">{{ $item['quantity'] }}</span>
                            <span class="name">{{ $item['name'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="totals-panel">
            <div class="totals-panel-head">
                <h3>القطع داخل كل حاوية</h3>
                <small>{{ $containerCount }} وحدة</small>
            </div>
            @if($containers->isEmpty())
                <p class="totals-hint">لا توجد حاويات معيّنة حالياً على هذا المشروع.</p>
            @else
                <div class="totals-containers">
                    @foreach($containers as $container)
                        <article class="totals-container-card">
                            <header>
                                <div>
                                    <h4>{{ $container->name }}</h4>
                                    <code>{{ $container->code }}</code>
                                </div>
                                <div class="pieces">
                                    <strong>{{ (int) $container->pieces_count }}</strong>
                                    <span>قطعة</span>
                                </div>
                            </header>
                            @if($container->contents->isEmpty())
                                <p class="totals-hint mb-0">بدون محتوى</p>
                            @else
                                <ul>
                                    @foreach($container->contents->groupBy(fn ($row) => trim((string) $row->name) ?: 'بدون اسم') as $name => $rows)
                                        <li>
                                            <span>{{ $name }}</span>
                                            <b>{{ (int) $rows->sum('quantity') }}</b>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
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
                    <div class="report-title">تقرير إجماليات الحاويات والمحتوى</div>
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
            </div>

            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-label">الحاويات</div>
                    <div class="summary-value">{{ number_format($containerCount) }}</div>
                </div>
                <div class="summary-card accent">
                    <div class="summary-label">إجمالي القطع</div>
                    <div class="summary-value">{{ number_format($totalPieces) }}</div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">أصناف المحتوى</div>
                    <div class="summary-value">{{ number_format($itemTotals->count()) }}</div>
                </div>
            </div>

            <h3 class="print-section-title">إجماليات المحتوى بالمشروع</h3>
            <table class="print-table">
                <thead>
                    <tr>
                        <th class="col-num">#</th>
                        <th>الصنف</th>
                        <th class="col-qty">الكمية</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($itemTotals as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="col-name">{{ $item['name'] }}</td>
                            <td>{{ number_format($item['quantity']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">لا يوجد محتوى مسجّل على حاويات هذا المشروع</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($itemTotals->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th colspan="2">الإجمالي</th>
                            <th>{{ number_format($totalPieces) }}</th>
                        </tr>
                    </tfoot>
                @endif
            </table>

            <h3 class="print-section-title">تفصيل القطع داخل كل حاوية</h3>
            <table class="print-table print-detail-table">
                <thead>
                    <tr>
                        <th class="col-num">#</th>
                        <th>الحاوية</th>
                        <th class="col-code">الكود</th>
                        <th>الصنف</th>
                        <th class="col-qty">الكمية</th>
                        <th class="col-qty">إجمالي الحاوية</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($containers as $index => $container)
                        @php
                            $groupedContents = $container->contents->groupBy(fn ($row) => trim((string) $row->name) ?: 'بدون اسم');
                            $rowspan = max(1, $groupedContents->count());
                        @endphp
                        @if($groupedContents->isEmpty())
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="col-name">{{ $container->name }}</td>
                                <td>{{ $container->code }}</td>
                                <td colspan="2" class="empty-row">بدون محتوى</td>
                                <td>0</td>
                            </tr>
                        @else
                            @foreach($groupedContents as $name => $rows)
                                <tr>
                                    @if($loop->first)
                                        <td rowspan="{{ $rowspan }}">{{ $index + 1 }}</td>
                                        <td class="col-name" rowspan="{{ $rowspan }}">{{ $container->name }}</td>
                                        <td rowspan="{{ $rowspan }}">{{ $container->code }}</td>
                                    @endif
                                    <td class="col-name">{{ $name }}</td>
                                    <td>{{ number_format((int) $rows->sum('quantity')) }}</td>
                                    @if($loop->first)
                                        <td rowspan="{{ $rowspan }}">{{ number_format((int) $container->pieces_count) }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        @endif
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">لا توجد حاويات معيّنة حالياً على هذا المشروع</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="print-footer">
                نظام إدارة التريلات والحاويات — إجماليات المشروع — {{ $selectedProject->name }}
            </div>
        </div>
    @endif
</div>

<style>
.container-totals-page {
    max-width: 1280px;
}
.totals-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #312e81 100%);
    color: #fff;
    border-radius: 1.25rem;
    padding: 1.5rem 1.75rem;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
}
.totals-hero h1 {
    font-size: 1.45rem;
    font-weight: 800;
}
.totals-hero p {
    color: rgba(255,255,255,.72);
    font-size: .92rem;
}
.totals-hero-icon {
    width: 52px;
    height: 52px;
    border-radius: 16px;
    display: grid;
    place-items: center;
    background: rgba(125, 211, 252, .18);
    color: #7dd3fc;
    font-size: 1.25rem;
}
.totals-btn {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    border: 0;
    border-radius: .8rem;
    padding: .7rem 1.1rem;
    background: rgba(255,255,255,.12);
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}
.totals-btn.ghost {
    background: #e2e8f0;
    color: #0f172a;
}
.totals-btn.primary {
    background: linear-gradient(135deg, #0ea5e9, #2563eb);
    color: #fff;
}
.totals-filter {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 1rem 1.15rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .75rem;
}
.totals-filter-label {
    font-weight: 700;
    color: #334155;
}
.totals-select {
    max-width: 360px;
    min-width: 240px;
}
.totals-stat {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 1rem 1.15rem;
}
.totals-stat span {
    display: block;
    color: #64748b;
    font-size: .85rem;
    margin-bottom: .25rem;
}
.totals-stat strong {
    font-size: 1.8rem;
    color: #0f172a;
}
.totals-stat.accent strong { color: #0369a1; }
.totals-stat.muted strong { color: #475569; }
.totals-panel {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 1.1rem;
    padding: 1.15rem 1.25rem 1.3rem;
}
.totals-panel-head {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 1rem;
    margin-bottom: 1rem;
}
.totals-panel-head h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 800;
}
.totals-panel-head small { color: #64748b; }
.totals-items {
    display: flex;
    flex-wrap: wrap;
    gap: .7rem;
}
.totals-item-chip {
    display: flex;
    align-items: center;
    gap: .65rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: .4rem .9rem .4rem .4rem;
}
.totals-item-chip .qty {
    min-width: 2.1rem;
    height: 2.1rem;
    border-radius: 999px;
    display: grid;
    place-items: center;
    background: #0f172a;
    color: #fff;
    font-weight: 800;
    font-size: .9rem;
}
.totals-item-chip .name {
    font-weight: 700;
    color: #1e293b;
}
.totals-containers {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1rem;
}
.totals-container-card {
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: .95rem 1rem;
    background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
}
.totals-container-card header {
    display: flex;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: .7rem;
}
.totals-container-card h4 {
    margin: 0;
    font-size: 1rem;
    font-weight: 800;
}
.totals-container-card code {
    display: inline-block;
    margin-top: .15rem;
    font-size: .75rem;
    color: #64748b;
}
.totals-container-card .pieces {
    text-align: center;
    background: #0ea5e9;
    color: #fff;
    border-radius: .8rem;
    padding: .35rem .6rem;
    min-width: 70px;
}
.totals-container-card .pieces strong {
    display: block;
    font-size: 1.15rem;
    line-height: 1.1;
}
.totals-container-card .pieces span {
    font-size: .7rem;
}
.totals-container-card ul {
    list-style: none;
    margin: 0;
    padding: 0;
}
.totals-container-card li {
    display: flex;
    justify-content: space-between;
    gap: .5rem;
    padding: .35rem 0;
    border-top: 1px dashed #e2e8f0;
    color: #334155;
}
.totals-empty {
    text-align: center;
    background: #fff;
    border: 1px dashed #cbd5e1;
    border-radius: 1.1rem;
    padding: 3rem 1.5rem;
    color: #64748b;
}
.totals-empty i {
    font-size: 2rem;
    color: #38bdf8;
    margin-bottom: .75rem;
}
.totals-hint {
    color: #64748b;
    margin: 0;
}
.print-report { display: none; }

.print-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 14px;
    padding-bottom: 12px;
    border-bottom: 2px solid #0f172a;
}
.print-logo {
    width: 68px;
    height: 68px;
    object-fit: contain;
}
.print-header-text {
    flex: 1;
    text-align: center;
}
.company-ar {
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
}
.company-en {
    font-size: 12px;
    color: #64748b;
    letter-spacing: .3px;
}
.report-title {
    margin-top: 8px;
    font-size: 16px;
    font-weight: 800;
    color: #1e3a8a;
}
.print-meta {
    min-width: 110px;
    text-align: left;
    background: #f8fafc;
    border-radius: 10px;
    padding: 8px 10px;
}
.meta-label {
    font-size: 11px;
    color: #64748b;
}
.meta-value {
    font-weight: 800;
    color: #0f172a;
}
.scope-bar {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 14px;
}
.scope-bar > div {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 14px;
}
.scope-label {
    display: block;
    font-size: 11px;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 2px;
}
.summary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 10px;
    margin-bottom: 16px;
}
.summary-card {
    border-radius: 12px;
    padding: 12px 14px;
    background: #f1f5f9;
    text-align: center;
}
.summary-card.accent {
    background: #0f172a;
    color: #fff;
}
.summary-label {
    font-size: 12px;
    opacity: .8;
}
.summary-value {
    font-size: 24px;
    font-weight: 800;
    line-height: 1.2;
}
.print-section-title {
    font-size: 14px;
    font-weight: 800;
    color: #0f172a;
    margin: 18px 0 8px;
    padding-right: 8px;
    border-right: 3px solid #1e3a8a;
}
.print-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 8px;
    box-shadow: none;
    overflow: visible;
}
.print-table th,
.print-table td {
    border: 1px solid #dbe3ee;
    padding: 7px 10px;
    text-align: center;
    font-size: 13px;
}
.print-table .col-name {
    text-align: right;
    font-weight: 600;
}
.print-table thead th {
    background: #0f172a;
    color: #fff;
    font-weight: 800;
}
.print-table tbody tr:nth-child(even) {
    background: #f8fafc;
}
.print-table tfoot th {
    background: #e2e8f0;
    font-weight: 800;
}
.empty-row {
    color: #6b7280;
    padding: 16px !important;
}
.col-num { width: 48px; }
.col-qty { width: 110px; }
.col-code { width: 120px; }
.print-footer {
    margin-top: 16px;
    padding-top: 8px;
    border-top: 1px solid #e5e7eb;
    font-size: 11px;
    color: #64748b;
    text-align: center;
}

@media print {
    @page {
        size: A4 portrait;
        margin: 16mm 14mm;
    }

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
    .row, .col-12, .container-totals-page {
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
    }

    .print-header,
    .summary-card,
    .summary-card.accent,
    .print-table thead th,
    .print-table tfoot th,
    .print-table tbody tr:nth-child(even),
    .scope-bar > div,
    .print-meta {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .print-table thead { display: table-header-group; }
    .print-table tfoot { display: table-footer-group; }
    .print-table tbody tr { page-break-inside: avoid; }
    .print-footer { page-break-inside: avoid; }
}
</style>
@endsection
