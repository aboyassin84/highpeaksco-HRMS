@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary: #4361ee;
        --secondary: #3f37c9;
        --success: #00b894;
        --info: #0984e3;
        --warning: #fdcb6e;
        --danger: #e17055;
        --light: #f8f9fa;
        --dark: #212529;
        --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    /* زر التبديل الجديد */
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

    .dashboard-toggle:hover {
        transform: scale(1.3);
        box-shadow: 0 0 15px rgba(255, 71, 87, 0.9);
    }

    .dashboard-toggle.active {
        background: #2ed573;
        box-shadow: 0 0 10px rgba(46, 213, 115, 0.7);
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.7);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(255, 71, 87, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(255, 71, 87, 0);
        }
    }

    /* زر الطباعة الجديد */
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

.print-toggle:hover {
    transform: scale(1.1) translateY(-5px);
    box-shadow: 0 6px 25px rgba(55, 66, 250, 0.6);
    background: linear-gradient(135deg, #5352ed, #3742fa);
}

.print-toggle.active {
    background: linear-gradient(135deg, #2ed573, #1dd1a1);
    box-shadow: 0 4px 20px rgba(46, 213, 115, 0.4);
}

@keyframes print-pulse {
    0% { 
        box-shadow: 0 4px 20px rgba(55, 66, 250, 0.4);
        transform: scale(1);
    }
    50% { 
        box-shadow: 0 4px 25px rgba(55, 66, 250, 0.7);
        transform: scale(1.05);
    }
    100% { 
        box-shadow: 0 4px 20px rgba(55, 66, 250, 0.4);
        transform: scale(1);
    }
}

/* تأثير عند الضغط */
.print-toggle:active {
    transform: scale(0.95);
    transition: transform 0.1s ease;
}

    /* Header Styles */
    .dashboard-header {
        background: var(--bg-gradient);
        color: white;
        padding: .5rem 0;
        margin-bottom: 1rem;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before,
    .dashboard-header::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        animation: float 6s ease-in-out infinite;
    }

    .dashboard-header::before {
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
    }

    .dashboard-header::after {
        bottom: -40%;
        left: -5%;
        width: 300px;
        height: 300px;
        animation-duration: 8s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    .header-content {
        position: relative;
        z-index: 2;
    }

    .company-logo {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 20px;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .company-logo i {
        font-size: 2rem;
        color: white;
    }

    .company-name {
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .company-slogan {
        font-size: 1rem;
        opacity: 0.9;
        font-weight: 300;
    }

    /* Enhanced Digital Clock Styles */
    .digital-clock-container {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 1rem;
    }

    .digital-clock {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        text-align: center;
        min-width: 220px;
        transition: all 0.3s ease;
    }

    .digital-clock:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        background: rgba(255, 255, 255, 0.25);
    }

    .clock-time {
        font-size: 2.5rem;
        font-weight: 800;
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
        margin-bottom: 0.5rem;
        background: linear-gradient(45deg, #fff, #ffeb3b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .clock-date {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 600;
        color: #fff;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .clock-ampm {
        font-size: 1rem;
        font-weight: 600;
        color: #ffeb3b;
        margin-top: 0.25rem;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }

    /* Enhanced Top Stats Bar with Icons */
    .top-stats-bar {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 20px;
        padding: 0rem 1rem;
        margin: 0rem 1rem;
        
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .top-stat-item {
        text-align: center;
        padding: .5rem;
        position: relative;
        transition: transform 0.3s ease;
    }

    .top-stat-item:hover {
        transform: translateY(-5px);
    }

    .top-stat-item:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 20%;
        left: 0;
        height: 60%;
        width: 2px;
        background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.5), transparent);
    }

    .top-stat-icon {
        font-size: 1.8rem;
        margin-bottom: 0.8rem;
        opacity: 0.9;
        filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
    }

    .top-stat-value {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        background: linear-gradient(45deg, #fff, #ffeb3b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .top-stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
        font-weight: 500;
    }

    /* Shared Section Title */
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

    /* حل المساحة الفارغة في الفلتر */
    .filter-section form {
        margin: 0;
        gap: 0.5rem;
        flex-wrap: nowrap;
    }

    .filter-section .form-select,
    .filter-section .btn {
        margin: 0;
        flex-shrink: 0;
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

    /* Animations */
    .animated-element {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .animated-element.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .floating {
        animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(5deg); }
    }

    /* New Layout Styles */
    .header-main-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 2rem;
    }

    .company-info-section {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .clock-filter-section {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 1.5rem;
    }
/* تنسيقات الطباعة المحسنة بشكل نهائي */
@media print {
    
    
    
    /* إخفاء جميع العناصر غير المرغوبة */
    .dashboard-toggle,
    .print-toggle,
    .filter-section,
    .digital-clock,
    .card-header[data-bs-toggle="collapse"],
    .fa-chevron-down,
    .btn,
    .form-select,
    .sidebar,
    nav,
    header:not(.dashboard-header),
    footer {
        display: none !important;
    }

    /* إعادة تعيين كامل للجسم */
    body {
        background: white !important;
        min-height: auto !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        font-size: 10pt;
        line-height: 1.3;
    }

    /* الحاوية الرئيسية */
    .container {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 5mm !important;
    }

    /* الهيدر في الطباعة */
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        box-shadow: none !important;
        margin-bottom: 8px !important;
        padding: 0.8rem 0 !important;
        border-radius: 0 !important;
        page-break-after: avoid;
    }

    .dashboard-header::before,
    .dashboard-header::after {
        display: none;
    }

    /* شريط الإحصائيات العلوي */
    .top-stats-bar {
        background: rgba(255, 255, 255, 0.15) !important;
        box-shadow: none !important;
        margin: 8px 0 !important;
        border-radius: 12px !important;
        padding: 0.5rem !important;
        page-break-after: avoid;
    }

    /* البطاقات - تحسين الحجم */
    .dashboard-card {
        box-shadow: 0 1px 4px rgba(0,0,0,0.1) !important;
        border: 1px solid #e0e0e0 !important;
        margin-bottom: 12px !important;
        border-radius: 12px !important;
        
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border-bottom: 1px solid #e0e0e0;
        border-radius: 12px 12px 0 0 !important;
        padding: 0.8rem 1rem !important;
        font-size: 10pt !important;
        page-break-after: avoid;
    }

    .card-body {
        padding: 1rem !important;
    }

    /* إظهار جميع المحتويات المطوية */
    .collapse:not(.show),
    .collapse.show {
        display: block !important;
        height: auto !important;
    }

    /* العناصر المتحركة */
    .animated-element {
        opacity: 1 !important;
        transform: none !important;
    }

    /* أشرطة التقدم */
    .progress-fill {
        width: 100% !important;
        background: linear-gradient(90deg, #4361ee, #0984e3) !important;
        height: 8px !important;
    }

    .progress-bar-custom {
        background: #f0f0f0 !important;
        height: 8px !important;
        margin-bottom: 8px !important;
    }

    /* وقت الطباعة */
    .print-date-time {
        display: block !important;
        text-align: left;
        font-size: 9pt;
        color: #666;
        margin-bottom: 8px;
        padding-bottom: 4px;
        border-bottom: 1px solid #ddd;
    }

    /* البطاقات الإحصائية - تصغير الحجم */
    .stat-card {
        background: linear-gradient(135deg, #B8D8E6 0%, #D9CFF1 100%) !important;
        color: #2D3748 !important;
        margin: 4px !important;
        border-radius: 10px !important;
        padding: 1rem 0.5rem !important;
        min-height: 120px !important;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .stat-icon {
        font-size: 1.5rem !important;
        margin-bottom: 0.5rem !important;
    }

    .stat-value {
        font-size: 1.4rem !important;
        margin-bottom: 0.3rem !important;
    }

    .stat-label {
        font-size: 0.8rem !important;
    }

    /* بطاقات المشاريع - تصغير الحجم */
    .project-card {
        background: linear-gradient(135deg, #B8D8E6 0%, #D9CFF1 100%) !important;
        color: #2D3748 !important;
        border-radius: 10px !important;
        padding: 1rem !important;
        margin-bottom: 10px !important;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    /* تخطيط الصفوف والأعمدة - تحسين للطباعة */
    .row {
        display: flex !important;
        flex-wrap: wrap !important;
        margin: 0 -5px !important;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .col-md-6, .col-md-3, .col-lg-7, .col-lg-5, .col-xl-3 {
        padding: 0 5px !important;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    /* إصلاح تخطيط البطاقات الإحصائية */
    .payroll-section .row .col-xl-3 {
        width: 25% !important;
        flex: 0 0 25% !important;
        max-width: 25% !important;
    }

    /* قسم الموظفين - ضغط المحتوى */
    .employees-section .row {
        margin-bottom: 8px !important;
    }

    .employees-section .dashboard-card {
        margin-bottom: 10px !important;
    }

    /* قسم الجنسيات والسكن - جعلهما في صف واحد */
    .employees-section .row.mb-5 {
        display: flex !important;
        margin-bottom: 10px !important;
        flex-wrap: nowrap !important;
    }

    .employees-section .col-md-6 {
        width: 50% !important;
        flex: 0 0 50% !important;
        max-width: 50% !important;
    }

    /* === قسم الرواتب - التصحيح الأساسي === */
    .payroll-section {
        display: block !important;
        
    }

   /* تأكد أن الكاردز ما تتقطعش */
.payroll-section .dashboard-card {
    height: auto !important;
    min-height: 280px !important;
    page-break-inside: avoid;
    break-inside: avoid;
}

   .payroll-section .row.mb-4 {
    display: block !important;
    width: 100% !important;
    page-break-inside: avoid;
    break-inside: avoid;
}



  .payroll-section .col-lg-7,
.payroll-section .col-lg-5 {
    display: block !important;
    width: 100% !important;
    margin-bottom: 10px !important;
}

/* قسم إحصائيات الرواتب وتوزيع الموظفين والرواتب - تحت بعض */
.payroll-section .row.mb-4 .col-lg-7,
.payroll-section .row.mb-4 .col-lg-5 {
    width: 100% !important;
    flex: 0 0 100% !important;
    max-width: 100% !important;
    padding: 0 5px !important;
    display: block !important;
    margin-bottom: 10px !important;
}

.payroll-section .project-card {
    display: block !important;
    
}



.payroll-section canvas {
    display: block !important;
    max-width: 100% !important;
    height: 120px !important;
    margin: 10px auto !important;
}
    /* الرسوم البيانية - تصغير الحجم */
    canvas {
        display: block !important;
        max-width: 90% !important;
        height: 150px !important;
        margin: 0 auto !important;
    }

    .chart-container {
        text-align: center;
        margin: 8px 0 !important;
    }

    /* النصوص - تصغير الحجم */
    .company-name {
        font-size: 1.4rem !important;
        margin-bottom: 0.3rem !important;
    }

    .company-slogan {
        font-size: 0.9rem !important;
    }

    .top-stat-value {
        font-size: 1.5rem !important;
        margin-bottom: 0.3rem !important;
    }

    .top-stat-label {
        font-size: 0.8rem !important;
    }

    /* تحسين التباعد */
    .mb-4, .mb-5 {
        margin-bottom: 12px !important;
    }

    .mt-4 {
        margin-top: 12px !important;
    }
    

    /* منع تقسيم العناصر بين الصفحات */
   
    /* إصلاح تخطيط الصفحة */
    @page {
        size: A4 landscape;
        margin: 0.3cm;
    }

    /* قسم توزيع الموظفين على المشاريع وملخص أكتوبر - جعلهما في صف واحد */
    .employees-section .row.mb-5:first-child {
        display: flex !important;
        flex-wrap: nowrap !important;
    }

    .employees-section .row.mb-5:first-child .col-md-6 {
        width: 50% !important;
        flex: 0 0 50% !important;
        max-width: 50% !important;
    }

    /* قسم الجنسيات والسكن - جعلهما في صف واحد */
    .employees-section .row.mb-5:nth-child(2) {
        display: flex !important;
        flex-wrap: nowrap !important;
    }

    .employees-section .row.mb-5:nth-child(2) .col-md-6 {
        width: 50% !important;
        flex: 0 0 50% !important;
        max-width: 50% !important;
    }

    /* إصلاح العناصر الطويلة */
    .list-group-item {
        padding: 0.5rem 0 !important;
        font-size: 9pt !important;
    }

    .progress-label {
        font-size: 9pt !important;
        margin-bottom: 4px !important;
    }

    /* تحسين الشعار */
    .company-logo {
        width: 50px !important;
        height: 50px !important;
        margin-left: 10px !important;
        animation: none !important;
    }

    /* إصلاح الهيدر الرئيسي */
    .header-main-content {
        display: flex !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
        margin-bottom: 8px !important;
    }

    .company-info-section,
    .clock-filter-section {
        flex: 1 !important;
    }
}
    
    .print-date-time {
        display: none;
    }
</style>

<!-- زر التبديل الجديد -->
<div class="dashboard-toggle" id="dashboardToggle" title="الذهاب إلى التنبيهات"></div>


@can('Home')
@can('منظومة')

<!-- زر الطباعة الجديد -->
<div class="print-toggle" id="printToggle" title="طباعة التقرير">
    <i class="fas fa-print"></i>
</div>
@endcan

<div class="card-body" id="container">
    <!-- Header -->
<header class="dashboard-header">
    <div class="container header-content">
        <!-- طباعة التاريخ والوقت -->
        <div class="print-date-time" id="printDateTime"></div>
        
        <!-- New Layout: Filter on one side, Company info and Clock on the other -->
        <div class="header-main-content">
            <!-- Left Side: Filter Section -->
            <div class="company-info-section">
                <div class="filter-section animated-element">
                    <form method="GET" action="{{ route('home') }}" class="d-flex flex-wrap gap-2 align-items-center">
                        <select name="month" class="form-select form-select-sm" style="width: 130px;" onchange="this.form.submit()">
                            @foreach($months as $key => $monthName)
                                <option value="{{ $key }}" {{ $selectedMonth == $key ? 'selected' : '' }}>
                                    {{ $monthName }}
                                </option>
                            @endforeach
                        </select>
                        <select name="year" class="form-select form-select-sm" style="width: 100px;" onchange="this.form.submit()">
                            @foreach($years as $key => $yearValue)
                                <option value="{{ $key }}" {{ $selectedYear == $key ? 'selected' : '' }}>
                                    {{ $yearValue }}
                                </option>
                            @endforeach
                        </select>
                        <a href="{{ route('home') }}" class="btn btn-sm btn-light" title="إعادة التحميل">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </form>
                </div>
                
                <!-- Company Logo and Name Below Filter -->
                <div class="d-flex align-items-center animated-element">
                    <div class="company-logo floating">
                        <img src="{{ asset('img/logo12.png') }}" alt="شعار الشركة" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    </div>
                    <div>
                        <h1 class="company-name mb-0">{{ config('app.company_name') }}</h1>
                        <p class="company-slogan mb-0">منظومة الموارد البشريــة</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Digital Clock -->
            <div class="clock-filter-section">
                <div class="digital-clock animated-element">
                    <div class="clock-time" id="current-time">--:--:--</div>
                    <div class="clock-date" id="current-date">-- -- ----</div>
                    <div class="clock-ampm" id="current-ampm">--</div>
                </div>
            </div>
        </div>

        <!-- Enhanced Top Stats Bar with Icons -->
        <div class="row top-stats-bar mt-4">
            <div class="col-md-3 top-stat-item">
                <div class="top-stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="top-stat-value">{{ $employeeStats['total'] ?? 0 }}</div>
                <div class="top-stat-label">إجمالي الموظفين</div>
            </div>
            <div class="col-md-3 top-stat-item">
                <div class="top-stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="top-stat-value">{{ $employeeStats['active'] ?? 0 }}</div>
                <div class="top-stat-label">موظفون نشطون</div>
            </div>
            <div class="col-md-3 top-stat-item">
                <div class="top-stat-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="top-stat-value">{{ $employeeStats['vip_employees'] ?? 0 }}</div>
                <div class="top-stat-label">موظفين VIP</div>
            </div>
            <div class="col-md-3 top-stat-item">
                <div class="top-stat-icon">
                    <i class="fas fa-address-card"></i>
                </div>
                <div class="top-stat-value">{{ $employeeStats['census_card_employees'] ?? 0 }}</div>
                <div class="top-stat-label">بطاقات الحصر</div>
            </div>
        </div>
    </div>
</header>

<!-- Main Content -->
<div class="container pb-5">
    <!-- Include Employees Section -->
    @include('Home.employees')
    
    <!-- Include Payroll Section (only if data exists) -->
    @if($payrollStats['has_data'])
        @include('Home.payroll')
    @endif
</div>

@endcan
    
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js  "></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced Digital Clock in English
    function updateClock() {
        const now = new Date();
        
        // Time in 12-hour format with AM/PM
        let hours = now.getHours();
        let minutes = now.getMinutes();
        let seconds = now.getSeconds();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        
        // Convert to 12-hour format
        hours = hours % 12;
        hours = hours ? hours : 12; // the hour '0' should be '12'
        
        // Add leading zeros
        hours = hours.toString().padStart(2, '0');
        minutes = minutes.toString().padStart(2, '0');
        seconds = seconds.toString().padStart(2, '0');
        
        const timeString = `${hours}:${minutes}:${seconds}`;
        
        // Date in English format
        const dateString = now.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        document.getElementById('current-time').textContent = timeString;
        document.getElementById('current-date').textContent = dateString;
        document.getElementById('current-ampm').textContent = ampm;
        
        // تحديث وقت الطباعة
        const printDateTime = now.toLocaleDateString('ar-SA', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            weekday: 'long'
        }) + ' - ' + now.toLocaleTimeString('ar-SA');
        document.getElementById('printDateTime').textContent = 'تاريخ الطباعة: ' + printDateTime;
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

    // زر التبديل للذهاب إلى لوحة التحكم
    const dashboardToggle = document.getElementById('dashboardToggle');
    
    dashboardToggle.addEventListener('click', function() {
        // تأثير التبديل
        this.classList.toggle('active');
        
        // الانتقال إلى لوحة التحكم بعد تأثير بسيط
        setTimeout(() => {
            window.location.href = "{{ route('dashboard') }}";
        }, 300);
    });

    // تأثير التبديل التلقائي كل 3 ثوانٍ
    setInterval(() => {
        dashboardToggle.classList.toggle('active');
    }, 3000);

    // زر الطباعة المحسن
    const printToggle = document.getElementById('printToggle');
    
    printToggle.addEventListener('click', function() {
        // تأثير التبديل
        this.classList.toggle('active');
        
        // فتح جميع الأقسام المطوية قبل الطباعة
        const collapsedElements = document.querySelectorAll('.collapse:not(.show), .payroll-section .collapse');
        collapsedElements.forEach(element => {
            element.classList.add('show');
        });
        
        // إضافة كلاسات خاصة للطباعة
        document.querySelectorAll('.employees-section .row.mb-5').forEach((row, index) => {
            row.classList.add('page-break-avoid');
        });
        
        document.querySelectorAll('.payroll-section .dashboard-card').forEach(card => {
            card.classList.add('page-break-avoid');
        });
        
        // إظهار وقت الطباعة
        document.getElementById('printDateTime').style.display = 'block';
        
        // إخفاء العناصر غير المرغوبة قبل الطباعة
        const elementsToHide = document.querySelectorAll('.dashboard-toggle, .print-toggle, .filter-section, .digital-clock, .sidebar, nav');
        elementsToHide.forEach(element => {
            element.style.display = 'none';
        });
        
        // الانتظار قليلاً ثم الطباعة
        setTimeout(() => {
            window.print();
            
            // استعادة الحالة بعد الطباعة
            setTimeout(() => {
                // إعادة إظهار العناصر المخفية
                elementsToHide.forEach(element => {
                    element.style.display = '';
                });
                
                // إزالة كلاسات الطباعة
                document.querySelectorAll('.page-break-avoid').forEach(element => {
                    element.classList.remove('page-break-avoid');
                });
                
                // إخفاء وقت الطباعة
                document.getElementById('printDateTime').style.display = 'none';
                
                printToggle.classList.toggle('active');
            }, 500);
        }, 500);
    });

    // تأثير التبديل التلقائي لزر الطباعة
    setInterval(() => {
        printToggle.classList.toggle('active');
    }, 3500);
});
</script>
@endsection

