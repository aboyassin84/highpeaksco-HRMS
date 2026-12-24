@extends('layouts.app')

@section('content')
<style>
    :root {
        --gold: #d4a856;
        --gold-light: #f5d89b;
        --gold-dark: #b88a33;
        --primary: #d4a856;
        --secondary: #b88a33;
        --success: #00b894;
        --info: #0984e3;
        --warning: #fdcb6e;
        --danger: #e17055;
        --light: #f8f9fa;
        --dark: #1b1b1b;
        --dark2: #2a2a2a;
        --bg-gradient: linear-gradient(135deg, #1b1b1b 0%, #2a2a2a 40%, #3a3a3a 60%, #1b1b1b 100%);
        --card-shadow: 0 4px 20px rgba(212, 168, 86, 0.15);
        --hover-shadow: 0 8px 30px rgba(212, 168, 86, 0.25);
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    /* أزرار التحكم */
    .dashboard-toggle {
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1000;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #ff4757;
        box-shadow: 0 0 10px rgba(255, 71, 87, 0.7);
        cursor: pointer;
        transition: all 0.3s ease;
        animation: pulse 2s infinite;
    }

    .print-toggle {
        position: fixed;
        bottom: 20px;
        left: 20px;
        z-index: 1000;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3742fa, #5352ed);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(55, 66, 250, 0.4);
        cursor: pointer;
        transition: all 0.3s ease;
        animation: print-pulse 2s infinite;
        font-size: 1.5rem;
        border: 3px solid white;
    }

    .dashboard-toggle:hover,
    .print-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 25px rgba(55, 66, 250, 0.6);
    }

    .dashboard-toggle.active { background: #2ed573; box-shadow: 0 0 10px rgba(46, 213, 115, 0.7); }
    .print-toggle.active { background: linear-gradient(135deg, #2ed573, #1dd1a1); }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(255, 71, 87, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0); }
    }

    @keyframes print-pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    body:has(#homeDashboard) main.py-5 { padding-top: 1rem !important; }
    body:has(#homeDashboard) main > .container > .row > .col-12 > .card {
        background: transparent;
        border: 0;
        box-shadow: none !important;
        overflow: visible;
    }
    #homeDashboard { font-family: 'Cairo', 'Tajawal', sans-serif; color: #1b1b1b; }

    .dashboard-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #161616 0%, #2a2a2a 55%, #1b1b1b 100%);
        color: #fff;
        border: 1px solid rgba(212, 168, 86, 0.45);
        border-radius: 22px;
        padding: 22px;
        margin-bottom: 1.25rem;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.16);
        animation: homeRise 0.6s ease both;
    }
    .dashboard-header::before {
        content: '';
        position: absolute;
        inset: 0 auto auto 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #f5d89b, #fff, #f5d89b, transparent);
        background-size: 200% 100%;
        animation: homeLine 3.6s linear infinite;
    }
    .dashboard-header::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 28%;
        background: linear-gradient(90deg, transparent, rgba(245, 216, 155, 0.16), transparent);
        animation: homeSheen 7s ease-in-out infinite;
        pointer-events: none;
    }
    .home-hero, .home-stats { position: relative; z-index: 1; }
    .home-hero { display: flex; justify-content: space-between; align-items: center; gap: 24px; }
    .home-brand { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .logo-stage {
        position: relative;
        width: 88px;
        height: 88px;
        flex: none;
        display: grid;
        place-items: center;
    }
    .logo-stage::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 24px;
        background: conic-gradient(from 0deg, #f5d89b, transparent 28%, #d4a856 50%, transparent 72%, #fff 100%);
        animation: logoSpin 3.2s linear infinite;
    }
    .company-logo {
        position: relative;
        z-index: 1;
        width: 72px;
        height: 72px;
        border-radius: 18px;
        background: #fff;
        object-fit: contain;
        padding: 6px;
        animation: logoZoom 2.8s ease-in-out infinite;
    }
    .company-name { font-weight: 800; font-size: 1.55rem; line-height: 1.35; margin: 0; color: #fff; }
    .company-slogan { font-size: 0.95rem; color: #f5d89b; margin: 2px 0 0; }
    .home-side { width: min(360px, 100%); flex: none; display: flex; flex-direction: column; gap: 10px; }
    .home-clock {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(245, 216, 155, 0.35);
        border-radius: 16px;
        padding: 12px 16px 10px;
        text-align: center;
    }
    .home-time {
        color: #f5d89b;
        font-size: 1.9rem;
        font-weight: 800;
        letter-spacing: 1px;
        font-variant-numeric: tabular-nums;
        line-height: 1.1;
        animation: timeGlow 2.8s ease-in-out infinite;
    }
    .home-time small { font-size: 1rem; margin-inline-start: 6px; letter-spacing: 0; }
    .home-date { color: #fff; font-size: 0.95rem; margin-top: 4px; }
    .home-tools { display: flex; align-items: center; gap: 8px; }
    .home-tools form { display: flex; gap: 8px; align-items: center; margin: 0; flex: 1; min-width: 0; }
    .home-tools .form-select {
        width: 0;
        flex: 1;
        min-width: 0;
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        border: 1px solid rgba(245, 216, 155, 0.4);
        border-radius: 10px;
    }
    .home-tools .form-select option { color: #1b1b1b; }
    .home-icon-btn {
        width: 36px;
        height: 36px;
        flex: none;
        border-radius: 10px;
        border: 1px solid rgba(245, 216, 155, 0.45);
        background: rgba(255, 255, 255, 0.08);
        color: #f5d89b;
        display: grid;
        place-items: center;
        text-decoration: none;
    }
    .home-icon-btn:hover { background: rgba(212, 168, 86, 0.25); color: #fff; }
    .home-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 16px; }
    .home-stat {
        text-align: center;
        padding: 14px 8px 12px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(245, 216, 155, 0.22);
    }
    .home-stat { animation: homeRise 0.55s ease both; }
    .home-stat:nth-child(2) { animation-delay: 0.12s; }
    .home-stat:nth-child(3) { animation-delay: 0.24s; }
    .home-stat i { color: #f5d89b; font-size: 1.1rem; animation: iconFloat 3s ease-in-out infinite; }
    @keyframes homeRise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @keyframes homeLine { from { background-position: 0 0; } to { background-position: 200% 0; } }
    @keyframes homeSheen { 0% { transform: translateX(-140%); } 100% { transform: translateX(420%); } }
    @keyframes logoZoom {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.14); }
    }
    @keyframes logoSpin { to { transform: rotate(360deg); } }
    @keyframes timeGlow {
        0%, 100% { text-shadow: none; }
        50% { text-shadow: 0 0 14px rgba(245, 216, 155, 0.55); }
    }
    @keyframes iconFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }
    @media (prefers-reduced-motion: reduce) {
        .dashboard-header, .dashboard-header::before, .dashboard-header::after,
        .logo-stage::before, .company-logo, .home-time, .home-stat, .home-stat i { animation: none !important; }
    }
    .home-stat strong { display: block; margin-top: 4px; color: #f5d89b; font-size: 1.85rem; line-height: 1.15; font-variant-numeric: tabular-nums; }
    .home-stat span { display: block; margin-top: 2px; color: rgba(255, 255, 255, 0.86); font-size: 0.88rem; }
    .print-date-time, .print-period { display: none; }
    .month-tile { border-radius: 14px; padding: 1.1rem 0.75rem; text-align: center; color: #fff; }
    .month-tile-success { background: linear-gradient(160deg, #0f9b6e, #067a56); }
    .month-tile-warning { background: linear-gradient(160deg, #d4a017, #a97808); }
    .month-tile-danger { background: linear-gradient(160deg, #d3544a, #a33b34); }
    .month-tile-info { background: linear-gradient(160deg, #2f6fad, #1d4e82); }
    @media (max-width: 768px) {
        .home-hero { flex-direction: column; align-items: stretch; }
        .home-side { width: auto; }
        .home-stats { grid-template-columns: 1fr; }
    }

    /* التصميم العام للعناصر */
    .section-title {
        position: relative;
        padding-bottom: 1rem;
        margin-bottom: 2rem;
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark);
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--info));
        border-radius: 2px;
    }

    .filter-section {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        padding: 0.8rem 1.2rem;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.4rem;
        width: fit-content;
    }

    .filter-section form { margin: 0; gap: 0.5rem; flex-wrap: nowrap; }
    .filter-section .form-select, .filter-section .btn { margin: 0; flex-shrink: 0; }

    /* الرسوم المتحركة */
    .animated-element {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .animated-element.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .floating { animation: floating 3s ease-in-out infinite; }

    @keyframes floating {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(5deg); }
    }

    /* البطاقات والعناصر المشتركة */
    .dashboard-card {
        background: white;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        border: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        margin-bottom: 1.5rem;
        overflow: hidden;
        backdrop-filter: blur(10px);
    }

    .dashboard-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: var(--hover-shadow);
    }
    .card-header {
        background: linear-gradient(135deg, #d4a856 0%, #b88a33 100%);
        color: #fff;
        padding: 0.9rem 1.25rem;
        font-weight: 700;
        border: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .card-header[data-bs-toggle="collapse"] { cursor: pointer; }
    .card-header a, .card-header span, .card-header i, .card-header .badge {
        display: inline-flex;
        align-items: center;
        color: inherit;
    }
    .card-header:hover { filter: brightness(1.05); }

    /* أشرطة التقدم */
    .progress-bar-custom {
        height: 12px;
        border-radius: 10px;
        background: linear-gradient(135deg, #e3f2fd, #f5f7fa);
        overflow: hidden;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 1.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        background: linear-gradient(90deg, var(--primary), var(--info));
    }

    /* البطاقات الإحصائية */
    .stat-card {
        text-align: center;
        padding: 1.25rem 1rem;
        position: relative;
        border-radius: 16px;
        background: linear-gradient(160deg, #1c2836, #2c3e50);
        color: #fff;
        border-top: 4px solid #d4a856;
        height: 100%;
    }
    .payroll-stats-row [class*="col-"]:nth-child(2) .stat-card { border-top-color: #0f9b6e; }
    .payroll-stats-row [class*="col-"]:nth-child(3) .stat-card { border-top-color: #d3544a; }
    .payroll-stats-row [class*="col-"]:nth-child(4) .stat-card { border-top-color: #2f6fad; }
    .stat-icon { font-size: 1.7rem; margin-bottom: 0.6rem; color: #f5d89b; }
    .stat-value, .stat-value div { font-size: 1.15rem; font-weight: 800; margin-bottom: 0.35rem; color: #fff; text-shadow: none; }
    .stat-label { font-size: 0.9rem; color: rgba(255,255,255,.86); font-weight: 600; }

    /* الجنسيات والعناصر الخاصة */
    .nationality-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .nationality-item {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        margin-bottom: 1rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .flag-icon { font-size: 1.8rem; margin-right: 1rem; filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.3)); }

    /* عقود السكن والحافلات */
    .bg-gradient-housing { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; }
    .bg-gradient-bus { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important; }

    .simple-summary { font-size: 0.95rem; }
    .summary-item { padding: 0.3rem 0.5rem; border-bottom: 1px solid #f5f5f5; display: flex; align-items: center; }
    .summary-item:last-child { border-bottom: none; }

    .distribution-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 0.5rem; }
    .distribution-item { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0.75rem; background: #f8f9fa; border-radius: 6px; border: 1px solid #e9ecef; }
    .project-name { font-weight: 500; color: var(--dark); font-size: 0.8rem; }
    .bus-count { background: var(--primary); color: white; padding: 0.2rem 0.5rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }

    /* تأثيرات عامة */
    .hover-effect { transition: all 0.3s ease; }
    .hover-effect:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .hover-bg:hover { background-color: rgba(0, 0, 0, 0.05); transition: background-color 0.3s ease; }

    /* المخططات المصغرة */
    .mini-chart-container { position: relative; height: 120px; width: 120px; margin: 0 auto; }
    .mini-chart-container.small { height: 100px; width: 100px; }

    .print-date-time { display: none; }

    @media print {
        @page { size: A4 landscape; margin: 10mm 8mm; }

        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            box-shadow: none !important;
            animation: none !important;
            transition: none !important;
        }

        html, body {
            background: #fff !important;
            color: #111 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 10pt;
            line-height: 1.35;
        }

        nav, .sidebar, .nav-finder, .nav-palette, footer, .dashboard-toggle, .print-toggle,
        .home-side, .fa-chevron-down {
            display: none !important;
        }

        main, main.py-5, .container, .card, .card.shadow-sm, .card-body#container {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
        }

        .dashboard-header {
            background: #1b1b1b !important;
            color: #f5d89b !important;
            margin: 0 0 8px 0 !important;
            padding: 10px 12px !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            break-after: avoid;
        }
        .dashboard-header::before, .dashboard-header::after, .logo-stage::before { display: none !important; }
        .company-logo { width: 48px !important; height: 48px !important; padding: 3px !important; }
        .company-name { font-size: 16pt !important; color: #fff !important; }
        .company-slogan, .print-period, .print-date-time { font-size: 9pt !important; color: #f5d89b !important; }
        .print-period, .print-date-time { display: block !important; margin-top: 2px; }
        .home-stats { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 8px !important; }
        .home-stat {
            background: #f4ead2 !important;
            border: 1px solid #d4a856 !important;
            break-inside: avoid;
        }
        .home-stat strong, .home-stat span, .home-stat i,
        .top-stat-value, .stat-value, .stat-value div, .stat-label, .stat-icon {
            color: #1b1b1b !important;
            -webkit-text-fill-color: #1b1b1b !important;
            background: none !important;
        }

        .dashboard-card, .payroll-section .dashboard-card {
            border: 1px solid #d0d5dd !important;
            border-radius: 8px !important;
            margin-bottom: 10px !important;
            overflow: visible !important;
            break-inside: avoid;
        }
        .card-header {
            display: flex !important;
            background: #f4ead2 !important;
            color: #1b1b1b !important;
            padding: 6px 10px !important;
            font-size: 11pt !important;
            break-after: avoid;
        }
        .card-header, .card-header a, .card-header span, .card-header i, .card-header .badge {
            color: #1b1b1b !important;
        }
        .card-body { padding: 8px 10px !important; }
        .collapse, .collapse.show, .collapse:not(.show) {
            display: block !important;
            height: auto !important;
            visibility: visible !important;
            overflow: visible !important;
        }
        .animated-element, .animated-element.visible {
            opacity: 1 !important;
            transform: none !important;
        }
        .stat-card, .project-card, .month-tile {
            background: #fff !important;
            color: #1b1b1b !important;
            -webkit-text-fill-color: #1b1b1b !important;
            border: 1px solid #d0d5dd !important;
            break-inside: avoid;
        }
        .row { display: flex !important; flex-wrap: wrap !important; }
        canvas { max-width: 180px !important; max-height: 180px !important; }
        a { text-decoration: none !important; color: inherit !important; }
        .print-page-break { break-before: page; }
    }
</style>

@can('Home')
<div id="homeDashboard">
    <header class="dashboard-header">
        <div class="home-hero">
            <div class="home-brand">
                <span class="logo-stage">
                    <img class="company-logo" src="{{ asset('img/logo12.png') }}" alt="شعار الشركة">
                </span>
                <div>
                    <h1 class="company-name">{{ config('app.company_name') }}</h1>
                    <p class="company-slogan">منظومة الشؤون الإدارية</p>
                    <div class="print-period">{{ $months[$selectedMonth] ?? '' }} {{ $selectedYear }}</div>
                    <div class="print-date-time" id="printDateTime"></div>
                </div>
            </div>
            <div class="home-side">
                <div class="home-clock">
                    <div class="home-time"><span id="current-time">--:--:--</span><small id="current-ampm"></small></div>
                    <div class="home-date" id="current-date"></div>
                </div>
                <div class="home-tools">
                    <form method="GET" action="{{ route('home') }}">
                        <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($months as $key => $monthName)
                                <option value="{{ $key }}" {{ $selectedMonth == $key ? 'selected' : '' }}>{{ $monthName }}</option>
                            @endforeach
                        </select>
                        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($years as $key => $yearValue)
                                <option value="{{ $key }}" {{ $selectedYear == $key ? 'selected' : '' }}>{{ $yearValue }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('home') }}" class="home-icon-btn" title="تحديث"><i class="fas fa-sync-alt"></i></a>
                    <a href="{{ route('dashboard') }}" class="home-icon-btn" title="التنبيهات"><i class="fas fa-bell"></i></a>
                    <button type="button" class="home-icon-btn" id="printToggle" title="طباعة"><i class="fas fa-print"></i></button>
                </div>
            </div>
        </div>
        <div class="home-stats">
            <div class="home-stat">
                <i class="fas fa-user-check"></i>
                <strong data-count="{{ $employeeStats['active'] ?? 0 }}">0</strong>
                <span>إجمالي الموظفين</span>
            </div>
            <div class="home-stat">
                <i class="fas fa-crown"></i>
                <strong data-count="{{ $employeeStats['vip_employees'] ?? 0 }}">0</strong>
                <span>الموظفين VIP</span>
            </div>
            <div class="home-stat">
                <i class="fas fa-address-card"></i>
                <strong data-count="{{ $employeeStats['census_card_employees'] ?? 0 }}">0</strong>
                <span>بطاقات الحصر</span>
            </div>
        </div>
    </header>

    <div class="home-sections">
        <!-- Include Employees Section -->
        @include('Home.employees')
        
        <!-- Include Payroll Section -->
        @if($payrollStats['has_data'])
            @include('Home.payroll')
        @endif
    </div>
</div>
@endcan


<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (!document.getElementById('current-time')) return;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('.home-stat strong[data-count]').forEach(function (el) {
        const target = parseInt(el.getAttribute('data-count'), 10) || 0;
        if (reduceMotion) { el.textContent = target; return; }
        const start = performance.now();
        function frame(now) {
            const progress = Math.min(1, (now - start) / 900);
            el.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3)));
            if (progress < 1) requestAnimationFrame(frame);
        }
        requestAnimationFrame(frame);
    });
    const weekdays = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
    const monthNames = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

    function updateClock() {
        const now = new Date();
        const hours24 = now.getHours();
        const hours12 = hours24 % 12 || 12;
        const pad = function (value) { return String(value).padStart(2, '0'); };
        const stamp = weekdays[now.getDay()] + '، ' + now.getDate() + ' ' + monthNames[now.getMonth()] + ' ' + now.getFullYear()
            + ' - ' + pad(hours12) + ':' + pad(now.getMinutes()) + (hours24 >= 12 ? ' م' : ' ص');

        document.getElementById('current-time').textContent = pad(hours12) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
        document.getElementById('current-ampm').textContent = hours24 >= 12 ? 'م' : 'ص';
        document.getElementById('current-date').textContent = weekdays[now.getDay()] + '، ' + now.getDate() + ' ' + monthNames[now.getMonth()] + ' ' + now.getFullYear();
        document.getElementById('printDateTime').textContent = 'تاريخ الطباعة: ' + stamp;
    }
    
    // Update clock immediately and then every second
    updateClock();
    setInterval(updateClock, 1000);

    // Animation on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                const progressFills = entry.target.querySelectorAll('.progress-fill[data-width]');
                progressFills.forEach((el, i) => {
                    setTimeout(() => {
                        const width = el.getAttribute('data-width');
                        el.style.width = width + '%';
                    }, 300 + i * 200);
                });
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animated-element').forEach(el => observer.observe(el));

    const printToggle = document.getElementById('printToggle');
    printToggle.addEventListener('click', function () {
        document.querySelectorAll('.collapse').forEach(function (el) { el.classList.add('show'); });
        document.querySelectorAll('.progress-fill[data-width]').forEach(function (el) {
            el.style.width = el.getAttribute('data-width') + '%';
        });
        updateClock();
        window.print();
    });
});
</script>
@endsection

