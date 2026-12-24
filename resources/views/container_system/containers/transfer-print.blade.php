@extends('layouts.app')

@section('title', 'محضر نقل ' . ($container->container_type == 'trailer' ? 'التريلة' : 'الحاوية'))

@section('content')
@php
    $unitLabel = $container->container_type == 'trailer' ? 'التريلة' : 'الحاوية';
    $unitType = $container->container_type == 'trailer' ? 'تريلة' : 'حاوية';
    $docNo = 'TR-' . ($container->code ?? $container->id) . '-' . $location->id;
@endphp
<div class="transfer-print-page">
    <div class="d-print-none transfer-toolbar">
        <a href="{{ route('containers.show', $container) }}" class="tb-btn ghost">العودة لتفاصيل {{ $unitLabel }}</a>
        <button type="button" class="tb-btn dark" onclick="window.print()">طباعة المحضر</button>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-print-none mb-3">{{ session('success') }}</div>
    @endif

    <article class="print-sheet">
        <div class="sheet-edge"></div>

        <header class="doc-header">
            <div class="brand">
                <div class="logo-frame">
                    <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة">
                </div>
                <div>
                    <div class="company-ar">{{ config('app.company_name') }}</div>
                    <div class="company-en">{{ config('app.company_name_en') }}</div>
                    <div class="dept-line">إدارة الأصول — نظام التريلات والحاويات</div>
                </div>
            </div>
            <div class="doc-stamp">
                <div class="stamp-label">محضر رسمي</div>
                <div class="stamp-no">{{ $docNo }}</div>
                <div class="stamp-date">{{ $location->start_date?->format('Y-m-d') ?? now()->format('Y-m-d') }}</div>
            </div>
        </header>

        <h1 class="doc-title">محضر نقل {{ $unitLabel }}</h1>
        <p class="doc-sub">يُستخدم هذا المحضر لإثبات نقل الوحدة من موقع إلى آخر واعتماد الاستلام بالتواقيع أدناه.</p>

        <section class="unit-bar">
            <div>
                <span>نوع الوحدة</span>
                <strong>{{ $unitType }}</strong>
            </div>
            <div>
                <span>الاسم</span>
                <strong>{{ $container->name }}</strong>
            </div>
            <div>
                <span>الكود</span>
                <strong>{{ $container->code }}</strong>
            </div>
            <div>
                <span>الباركود</span>
                <strong>{{ $container->barcode ?: '—' }}</strong>
            </div>
        </section>

        <section class="route-block">
            <div class="route-card from">
                <div class="route-kicker">نُقلت من</div>
                <div class="route-value">{{ $fromLabel }}</div>
            </div>
            <div class="route-arrow" aria-hidden="true">
                <span>نقل</span>
            </div>
            <div class="route-card to">
                <div class="route-kicker">إلى</div>
                <div class="route-value">{{ $toLabel }}</div>
            </div>
        </section>

        <table class="facts-table">
            <tr>
                <th>تاريخ النقل</th>
                <td>{{ $location->start_date?->format('Y-m-d') ?? '—' }}</td>
                <th>ساري حتى</th>
                <td>{{ $location->end_date?->format('Y-m-d') ?? 'حتى الآن' }}</td>
            </tr>
            <tr>
                <th>نُفّذ بواسطة</th>
                <td>{{ $location->movedBy->name ?? Auth::user()->name ?? '—' }}</td>
                <th>رقم المحضر</th>
                <td>{{ $docNo }}</td>
            </tr>
            @if($location->notes)
            <tr>
                <th>ملاحظات</th>
                <td colspan="3">{{ $location->notes }}</td>
            </tr>
            @endif
        </table>

        <section class="ack">
            نقر نحن الموقعين أدناه بأن {{ $unitLabel }} المذكورة بياناتها قد نُقلت من الموقع الأول إلى الموقع الجديد في التاريخ المحدد، وأن الوحدة استُلمت بحالتها المعتمدة لدى إدارة الأصول، ويُعد هذا المحضر سنداً رسمياً بعد التوقيع والختم.
        </section>

        <section class="signs">
            <div class="sign">
                <div class="sign-role">مدير المشروع</div>
                <div class="sign-line"><span>الاسم</span></div>
                <div class="sign-line"><span>التوقيع</span></div>
                <div class="sign-line"><span>التاريخ</span></div>
                <div class="stamp-circle">ختم</div>
            </div>
            <div class="sign">
                <div class="sign-role">مسؤول متابعة الأصول</div>
                <div class="sign-line"><span>الاسم</span></div>
                <div class="sign-line"><span>التوقيع</span></div>
                <div class="sign-line"><span>التاريخ</span></div>
                <div class="stamp-circle">ختم</div>
            </div>
            <div class="sign">
                <div class="sign-role">مدير الشؤون الإدارية</div>
                <div class="sign-line"><span>الاسم</span></div>
                <div class="sign-line"><span>التوقيع</span></div>
                <div class="sign-line"><span>التاريخ</span></div>
                <div class="stamp-circle">ختم</div>
            </div>
        </section>

        <footer class="doc-footer">
            <span>{{ config('app.company_name') }}</span>
            <span>محضر نقل {{ $unitLabel }} — {{ $container->code }}</span>
            <span>صفحة 1 من 1</span>
        </footer>
    </article>
</div>

<style>
.transfer-print-page {
    max-width: 920px;
    margin: 0 auto;
    padding: 12px 8px 32px;
}
.transfer-toolbar {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 14px;
}
.tb-btn {
    border: 0;
    border-radius: 10px;
    padding: 8px 16px;
    text-decoration: none;
    font-weight: 700;
}
.tb-btn.ghost { background: #e2e8f0; color: #0f172a; }
.tb-btn.dark { background: #0f172a; color: #fff; }

.print-sheet {
    position: relative;
    background: #fff;
    border: 1px solid #d7dee8;
    padding: 22px 26px 18px;
    box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
}
.sheet-edge {
    position: absolute;
    inset: 8px;
    border: 1px solid #c5a46e;
    pointer-events: none;
}

.doc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding-bottom: 14px;
    margin-bottom: 14px;
    border-bottom: 3px double #0f172a;
}
.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}
.logo-frame {
    width: 74px;
    height: 74px;
    border: 1px solid #d6c39a;
    border-radius: 12px;
    display: grid;
    place-items: center;
    background: #fffdf8;
    overflow: hidden;
}
.logo-frame img {
    max-width: 62px;
    max-height: 62px;
    object-fit: contain;
}
.company-ar {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
}
.company-en {
    font-size: 11px;
    letter-spacing: .08em;
    color: #64748b;
}
.dept-line {
    margin-top: 4px;
    font-size: 12px;
    color: #1e3a8a;
    font-weight: 700;
}
.doc-stamp {
    min-width: 150px;
    text-align: center;
    border: 1.5px solid #1e3a8a;
    padding: 8px 10px;
    background: #f8fafc;
}
.stamp-label {
    font-size: 11px;
    font-weight: 800;
    color: #1e3a8a;
    letter-spacing: .12em;
}
.stamp-no {
    font-weight: 800;
    font-size: 13px;
    color: #0f172a;
    margin: 4px 0 2px;
}
.stamp-date {
    font-size: 12px;
    color: #475569;
}

.doc-title {
    text-align: center;
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    margin: 6px 0 4px;
}
.doc-sub {
    text-align: center;
    color: #64748b;
    font-size: 12.5px;
    margin-bottom: 16px;
}

.unit-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    border: 1px solid #dbe3ee;
    margin-bottom: 16px;
}
.unit-bar > div {
    padding: 10px 12px;
    border-left: 1px solid #dbe3ee;
}
.unit-bar > div:last-child { border-left: 0; }
.unit-bar span {
    display: block;
    font-size: 11px;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 2px;
}
.unit-bar strong {
    font-size: 14px;
    color: #0f172a;
}

.route-block {
    display: grid;
    grid-template-columns: 1fr 70px 1fr;
    gap: 10px;
    align-items: stretch;
    margin-bottom: 16px;
}
.route-card {
    border: 1px solid #dbe3ee;
    padding: 14px 16px;
    min-height: 92px;
}
.route-card.from { background: #f8fafc; }
.route-card.to { background: #f0fdf4; border-color: #bbf7d0; }
.route-kicker {
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    margin-bottom: 6px;
}
.route-card.to .route-kicker { color: #166534; }
.route-value {
    font-size: 16px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.45;
}
.route-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
}
.route-arrow span {
    display: inline-block;
    background: #0f172a;
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    padding: 6px 10px;
    border-radius: 999px;
}

.facts-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 16px;
    box-shadow: none;
}
.facts-table th,
.facts-table td {
    border: 1px solid #dbe3ee;
    padding: 9px 11px;
    font-size: 13px;
    vertical-align: middle;
}
.facts-table th {
    width: 18%;
    background: #0f172a;
    color: #fff;
    font-weight: 800;
    text-align: right;
}
.facts-table td {
    width: 32%;
    background: #fff;
    color: #0f172a;
    font-weight: 600;
}

.ack {
    border: 1px dashed #cbd5e1;
    background: #f8fafc;
    padding: 12px 14px;
    font-size: 13px;
    line-height: 1.9;
    color: #334155;
    margin-bottom: 22px;
    text-align: justify;
}

.signs {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 12px;
    margin-bottom: 18px;
}
.sign {
    border: 1px solid #cbd5e1;
    padding: 12px 12px 16px;
    min-height: 210px;
    position: relative;
}
.sign-role {
    text-align: center;
    font-weight: 800;
    font-size: 13px;
    color: #0f172a;
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 2px solid #c5a46e;
}
.sign-line {
    border-bottom: 1px solid #94a3b8;
    height: 28px;
    margin: 10px 4px 0;
    position: relative;
}
.sign-line span {
    position: absolute;
    top: -9px;
    right: 0;
    font-size: 10px;
    color: #64748b;
    background: #fff;
    padding-left: 6px;
}
.stamp-circle {
    width: 54px;
    height: 54px;
    border: 1px dashed #94a3b8;
    border-radius: 50%;
    margin: 16px auto 0;
    display: grid;
    place-items: center;
    font-size: 11px;
    color: #94a3b8;
}

.doc-footer {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    border-top: 2px solid #0f172a;
    padding-top: 8px;
    font-size: 11px;
    color: #64748b;
}

@media print {
    @page { size: A4 portrait; margin: 12mm 12mm; }
    html, body, .flex-grow-1, .min-vh-100 {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    nav, footer, .navbar, .d-print-none, .transfer-toolbar, .alert {
        display: none !important;
    }
    main, main.py-5, .container, .container.mt-4, .card, .card.shadow-sm,
    .transfer-print-page {
        box-shadow: none !important;
        border: 0 !important;
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .print-sheet {
        border: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
    .sheet-edge { inset: 2mm; }
    .route-card.from, .route-card.to, .facts-table th, .ack, .doc-stamp, .unit-bar,
    .route-arrow span {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .signs, .route-block, .ack { page-break-inside: avoid; }
}
</style>

@if($autoPrint)
<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 400);
    });
</script>
@endif
@endsection
