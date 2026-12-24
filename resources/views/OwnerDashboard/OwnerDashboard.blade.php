@extends('layouts.app')

@section('title', 'لوحة تحكم')

<style>
    /* ===== متغيرات التصميم ===== */
    :root {
        --primary-color: #2563eb;
        --primary-light: #dbeafe;
        --success-color: #16a34a;
        --danger-color: #dc2626;
        --warning-color: #f59e0b;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.1);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
        --radius: 16px;
        --radius-sm: 10px;
    }

    body {
        background-color: #f1f5f9;
    }

    /* ===== التصميم العام ===== */
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 16px;
    }
    
    .dashboard-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: var(--radius);
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: var(--shadow-lg);
    }
    
    .dashboard-header h5 {
        color: white;
        margin: 0;
        font-weight: 700;
        font-size: 1.25rem;
    }
    
    .dashboard-header h5 i {
        color: #60a5fa;
    }
    
    .dashboard-header .time-badge {
        background: rgba(255,255,255,0.1);
        color: #cbd5e1;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 0.8rem;
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    /* ===== فلتر المشاريع ===== */
    .filter-section {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: var(--radius);
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
    }
    
    .filter-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), #60a5fa, var(--primary-color));
        background-size: 200% 100%;
        animation: gradientMove 3s ease infinite;
    }
    
    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    .project-selector {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    
    .project-selector .selector-icon-wrapper {
        background: var(--primary-color);
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .project-selector .selector-icon-wrapper i {
        color: white;
        font-size: 1.3rem;
    }
    
    .project-selector .selector-content {
        flex: 1;
        min-width: 200px;
    }
    
    .project-selector .selector-label {
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--gray-500);
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .project-selector .project-select-wrapper {
        position: relative;
    }
    
    .project-selector .form-select {
        width: 100%;
        border-radius: 12px;
        border: 2px solid var(--gray-200);
        font-size: 1rem;
        padding: 12px 45px 12px 18px;
        height: 50px;
        background-color: white;
        transition: all 0.3s ease;
        cursor: pointer;
        font-weight: 700;
        color: var(--gray-700);
        appearance: none;
        -webkit-appearance: none;
        box-shadow: var(--shadow-sm);
    }
    
    .project-selector .form-select:hover {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.05);
        transform: translateY(-1px);
    }
    
    .project-selector .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }
    
    .project-selector .select-arrow {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        background: var(--primary-light);
        color: var(--primary-color);
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 0.8rem;
    }
    
    .project-selector .form-select:focus ~ .select-arrow {
        background: var(--primary-color);
        color: white;
        transform: translateY(-50%) rotate(180deg);
    }
    
    /* ===== التبويبات - الإصلاح الجذري ===== */
    .nav-tabs-custom {
        background: white;
        border-radius: var(--radius) var(--radius) 0 0;
        padding: 0 16px;
        border-bottom: 2px solid var(--gray-200);
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        gap: 0;
        box-shadow: var(--shadow-sm);
    }
    
    .nav-tabs-custom .nav-item {
        flex-shrink: 0;
        margin-bottom: -2px;
    }
    
    .nav-tabs-custom .nav-link {
        border: none;
        padding: 14px 24px;
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--gray-500);
        background: transparent;
        border-radius: 0;
        transition: all 0.3s ease;
        position: relative;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }
    
    .nav-tabs-custom .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 3px;
        background: var(--primary-color);
        transition: all 0.3s ease;
        transform: translateX(-50%);
        border-radius: 3px 3px 0 0;
    }
    
    .nav-tabs-custom .nav-link:hover {
        color: var(--primary-color);
        background: var(--primary-light);
    }
    
    .nav-tabs-custom .nav-link.active {
        color: var(--primary-color);
    }
    
    .nav-tabs-custom .nav-link.active::after {
        width: 80%;
    }
    
    /* ===== الإصلاح الجذري للتبويبات - الصفحة تتمد بحرية ===== */
    .tab-content-wrapper {
        background: white;
        border-radius: 0 0 var(--radius) var(--radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        border-top: none;
        position: relative;
        overflow: visible !important;
        height: auto !important;
        min-height: 200px;
    }
    
    .tab-content {
        position: relative;
        overflow: visible !important;
        height: auto !important;
        min-height: 100px;
    }
    
    .tab-pane {
        display: none;
        width: 100%;
        height: auto !important;
        overflow: visible !important;
        position: relative !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    .tab-pane.active {
        display: block;
        animation: fadeInTab 0.3s ease;
        overflow: visible !important;
        height: auto !important;
    }
    
    @keyframes fadeInTab {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* ===== كاردات إجمالي المرتبات ===== */
    .salary-summary-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    
    .salary-summary-card {
        background: white;
        border-radius: var(--radius-sm);
        padding: 20px 24px;
        text-align: center;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
    }
    
    .salary-summary-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    
    .salary-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }
    
    .salary-summary-card .card-icon {
        font-size: 2.2rem;
        flex-shrink: 0;
    }
    
    .salary-summary-card .card-content {
        text-align: right;
        flex: 1;
    }
    
    .salary-summary-card .card-amount {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1.2;
        direction: ltr;
    }
    
    .salary-summary-card .card-label {
        font-size: 0.8rem;
        color: var(--gray-500);
        font-weight: 600;
        margin-top: 2px;
    }
    
    .salary-summary-card .card-sub {
        font-size: 0.7rem;
        color: var(--gray-400);
        margin-top: 2px;
    }
    
    .salary-summary-card.gold::before { 
        background: linear-gradient(90deg, #f59e0b, #fbbf24, #f59e0b);
        background-size: 200% 100%;
        animation: shimmer 2s ease infinite;
    }
    .salary-summary-card.gold .card-amount { color: #d97706; }
    .salary-summary-card.gold .card-icon { color: #f59e0b; }
    
    .salary-summary-card.green::before { 
        background: linear-gradient(90deg, #16a34a, #22c55e, #16a34a);
        background-size: 200% 100%;
        animation: shimmer 2s ease infinite;
    }
    .salary-summary-card.green .card-amount { color: #16a34a; }
    .salary-summary-card.green .card-icon { color: #22c55e; }
    
    @keyframes shimmer {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    /* ===== البطاقات الإحصائية ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    
    .stat-card {
        background: white;
        border-radius: var(--radius-sm);
        padding: 18px 14px;
        text-align: center;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    
    .stat-card .stat-icon {
        font-size: 1.5rem;
        margin-bottom: 8px;
    }
    
    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1.2;
    }
    
    .stat-card .label {
        font-size: 0.75rem;
        color: var(--gray-500);
        margin-top: 4px;
        font-weight: 600;
    }
    
    .stat-card.blue::before { background: var(--primary-color); }
    .stat-card.blue .number { color: var(--primary-color); }
    .stat-card.green::before { background: var(--success-color); }
    .stat-card.green .number { color: var(--success-color); }
    .stat-card.red::before { background: var(--danger-color); }
    .stat-card.red .number { color: var(--danger-color); }
    .stat-card.orange::before { background: var(--warning-color); }
    .stat-card.orange .number { color: var(--warning-color); }
    .stat-card.cyan::before { background: #06b6d4; }
    .stat-card.cyan .number { color: #06b6d4; }
    
    /* ===== الأكورديون ===== */
    .special-employees {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    
    .special-box {
        background: white;
        border-radius: var(--radius-sm);
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    
    .special-box .box-title {
        font-weight: 700;
        font-size: 0.95rem;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--gray-50);
        user-select: none;
    }
    
    .special-box .box-title:hover {
        background: var(--gray-100);
    }
    
    .special-box.vip-box .box-title {
        border-bottom: 3px solid var(--warning-color);
    }
    
    .special-box.excluded-box .box-title {
        border-bottom: 3px solid var(--danger-color);
    }
    
    .special-box.nationality-box .box-title {
        border-bottom: 3px solid var(--primary-color);
    }
    
    .special-box .box-title .count-badge {
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    
    .special-box.vip-box .box-title .count-badge { background: var(--warning-color); }
    .special-box.excluded-box .box-title .count-badge { background: var(--danger-color); }
    .special-box.nationality-box .box-title .count-badge { background: var(--primary-color); }
    
    .toggle-icon {
        transition: transform 0.3s ease;
        color: var(--gray-500);
    }
    
    .special-box .box-title[aria-expanded="true"] .toggle-icon {
        transform: rotate(180deg);
    }
    
    .special-box .collapse {
        overflow: visible !important;
    }
    
    .special-box .collapse.show {
        overflow: visible !important;
    }
    
    .collapse-content {
        padding: 16px 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        overflow: visible !important;
    }
    
    .nationality-box {
        grid-column: 1 / -1;
        margin-bottom: 24px;
    }
    
    .nationality-box .collapse-content {
        flex-direction: column;
        gap: 8px;
    }
    
    .nationality-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: var(--gray-50);
        border-radius: var(--radius-sm);
        border: 1px solid var(--gray-200);
        transition: all 0.3s ease;
    }
    
    .nationality-item:hover {
        border-color: var(--primary-color);
        background: white;
        box-shadow: var(--shadow-sm);
        transform: translateX(4px);
    }
    
    .nationality-item .name {
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--gray-700);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .nationality-item .name i {
        color: var(--primary-color);
        font-size: 1.1rem;
    }
    
    .nationality-item .stats {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .nationality-item .count {
        font-weight: 800;
        color: var(--primary-color);
        font-size: 1.1rem;
        min-width: 40px;
        text-align: center;
    }
    
    .nationality-item .percentage {
        background: var(--primary-light);
        color: var(--primary-color);
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        min-width: 50px;
        text-align: center;
    }
    
    .nationality-item .progress-bar-wrapper {
        width: 120px;
        height: 6px;
        background: var(--gray-200);
        border-radius: 4px;
        overflow: hidden;
    }
    
    .nationality-item .progress-bar-wrapper .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary-color), #60a5fa);
        border-radius: 4px;
        transition: width 0.6s ease;
    }
    
    .employee-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--gray-50);
        padding: 6px 14px 6px 8px;
        border-radius: 30px;
        font-size: 0.8rem;
        border: 1px solid var(--gray-200);
        transition: all 0.2s;
    }
    
    .employee-tag:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
        border-color: var(--primary-color);
    }
    
    .employee-tag img,
    .employee-tag .avatar-placeholder {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .employee-tag .avatar-placeholder {
        background: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 0.7rem;
    }
    
    .employee-tag .emp-name {
        font-weight: 600;
        color: var(--gray-700);
    }
    
    .employee-tag .emp-job {
        font-size: 0.7rem;
        color: var(--gray-500);
        font-weight: 500;
    }
    
    /* ===== بحث الموظف - الإصلاح الجذري ===== */
    .search-section {
        border-top: 2px solid var(--gray-200);
        padding-top: 24px;
        margin-top: 8px;
        overflow: visible !important;
    }
    
    .search-box {
        position: relative;
        margin-bottom: 20px;
    }
    
    .search-box input {
        border-radius: var(--radius-sm);
        border: 2px solid var(--gray-200);
        padding: 12px 18px 12px 48px;
        font-size: 1rem;
        width: 100%;
        transition: all 0.3s ease;
        background: white;
    }
    
    .search-box input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }
    
    .search-box .search-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 1.1rem;
    }
    
    /* ===== حل مشكلة ظهور نتائج البحث - الإصلاح الجذري ===== */
    .employee-result {
        background: var(--gray-50);
        border-radius: var(--radius-sm);
        padding: 24px;
        border: 2px solid var(--gray-200);
        display: none;
        margin-top: 0;
        overflow: visible !important;
        width: 100%;
    }

    .employee-result.active {
        display: block;
        margin-top: 20px;
        animation: fadeIn 0.4s ease;
        overflow: visible !important;
        width: 100%;
    }

    #noResult {
        background: transparent;
        border-radius: var(--radius-sm);
        padding: 40px 24px;
        border: 2px dashed var(--gray-300);
        display: none;
        text-align: center;
        color: var(--gray-500);
        margin-top: 0;
        overflow: visible !important;
        width: 100%;
    }

    #noResult.active {
        display: block;
        margin-top: 20px;
        animation: fadeIn 0.4s ease;
        overflow: visible !important;
        width: 100%;
    }
    
    #noResult i {
        font-size: 2.5rem;
        margin-bottom: 12px;
        color: var(--gray-400);
    }
    
    #noResult .no-result-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-600);
    }
    
    #noResult .no-result-sub {
        font-size: 0.85rem;
        color: var(--gray-500);
        margin-top: 4px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .employee-result .emp-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--gray-200);
    }
    
    .employee-result .emp-avatar,
    .employee-result .emp-avatar-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 4px solid var(--primary-color);
        flex-shrink: 0;
    }
    
    .employee-result .emp-avatar-placeholder {
        background: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--primary-color);
    }
    
    .employee-result .emp-name {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--gray-700);
        margin-bottom: 4px;
    }
    
    .employee-result .emp-sub-info {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin-top: 8px;
    }
    
    .employee-result .emp-sub-info .info-badge {
        font-size: 0.88rem;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .info-badge.department {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .info-badge.type-vip {
        background: #fef3c7;
        color: #92400e;
    }
    
    .info-badge.type-excluded {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .info-badge.type-normal {
        background: #f1f5f9;
        color: #475569;
    }
    
    .info-badge.salary {
        background: #dcfce7;
        color: #166534;
    }
    
    .employee-result .emp-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 24px;
    }
    
    .employee-result .emp-detail .item {
        padding: 8px 0;
        border-bottom: 1px dashed var(--gray-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .employee-result .emp-detail .item .label {
        color: var(--gray-500);
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .employee-result .emp-detail .item .value {
        font-weight: 700;
        font-size: 0.9rem;
        text-align: left;
    }
    
    .badge-status {
        padding: 3px 12px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    
    .badge-status.success { background: #dcfce7; color: #16a34a; }
    .badge-status.danger { background: #fee2e2; color: #dc2626; }
    
    /* ===== تبويب الرواتب ===== */
    .salary-section {
        padding: 10px 0;
        overflow: visible !important;
    }
    
    /* ===== زر الصعود للأعلى ===== */
    .scroll-to-top {
        position: fixed;
        bottom: 30px;
        left: 30px;
        width: 50px;
        height: 50px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
    }
    
    .scroll-to-top.visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    
    .scroll-to-top:hover {
        background: #1d4ed8;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }
    
    .scroll-to-top:active {
        transform: translateY(0) scale(0.95);
    }
    
    /* ===== التجاوب ===== */
    @media (max-width: 992px) {
        .special-employees { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: repeat(3, 1fr); }
        .scroll-to-top {
            bottom: 20px;
            left: 20px;
            width: 45px;
            height: 45px;
            font-size: 1rem;
        }
        .project-selector {
            flex-direction: column;
            align-items: stretch;
        }
        .project-selector .selector-icon-wrapper {
            align-self: center;
        }
        .nationality-item .progress-bar-wrapper {
            width: 80px;
        }
    }
    
    @media (max-width: 768px) {
        .dashboard-container { padding: 0 10px; }
        .dashboard-header { 
            padding: 16px 18px; 
            flex-direction: column;
            text-align: center;
        }
        .dashboard-header h5 { font-size: 1.1rem; }
        .filter-section { padding: 20px 16px; }
        .project-selector .selector-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 12px;
        }
        .project-selector .selector-icon-wrapper i {
            font-size: 1.1rem;
        }
        .project-selector .form-select {
            font-size: 0.9rem;
            height: 46px;
            padding: 10px 40px 10px 14px;
        }
        .project-selector .select-arrow {
            width: 28px;
            height: 28px;
            left: 12px;
        }
        .tab-content-wrapper { padding: 16px; }
        .nav-tabs-custom .nav-link { padding: 12px 16px; font-size: 0.85rem; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .stat-card { padding: 14px 10px; }
        .stat-card .number { font-size: 1.4rem; }
        .stat-card .stat-icon { font-size: 1.2rem; }
        
        .salary-summary-cards {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .salary-summary-card {
            padding: 16px;
            gap: 12px;
            flex-direction: column;
            text-align: center;
        }
        .salary-summary-card .card-content {
            text-align: center;
        }
        .salary-summary-card .card-amount {
            font-size: 1.4rem;
        }
        .salary-summary-card .card-icon {
            font-size: 1.8rem;
        }
        
        .employee-result { padding: 16px; }
        .employee-result .emp-header { 
            flex-direction: column; 
            text-align: center; 
            gap: 12px; 
        }
        .employee-result .emp-sub-info { 
            justify-content: center; 
        }
        .employee-result .emp-detail { 
            grid-template-columns: 1fr; 
            gap: 0; 
        }
        .employee-result .emp-detail .item { 
            flex-direction: column; 
            align-items: flex-start; 
            gap: 2px; 
        }
        .employee-result .emp-avatar,
        .employee-result .emp-avatar-placeholder {
            width: 60px;
            height: 60px;
        }
        .employee-result .emp-name { font-size: 1.1rem; }
        .employee-result .emp-sub-info .info-badge {
            font-size: 0.8rem;
            padding: 2px 8px;
        }
        
        #noResult {
            padding: 30px 16px;
        }
        #noResult i {
            font-size: 2rem;
        }
        
        .special-box .box-title { 
            padding: 12px 16px; 
            font-size: 0.9rem;
        }
        .collapse-content { padding: 12px 16px; }
        .employee-tag { padding: 4px 10px 4px 6px; font-size: 0.75rem; }
        .scroll-to-top {
            bottom: 16px;
            left: 16px;
            width: 40px;
            height: 40px;
            font-size: 0.9rem;
        }
        .nationality-item {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }
        .nationality-item .stats {
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .nationality-item .progress-bar-wrapper {
            flex: 1;
            min-width: 60px;
        }
    }
    
    @media (max-width: 480px) {
        .nav-tabs-custom .nav-link { padding: 10px 12px; font-size: 0.8rem; }
        .stats-grid { grid-template-columns: 1fr 1fr; gap: 8px; }
        .stat-card .number { font-size: 1.2rem; }
        
        .salary-summary-cards {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .salary-summary-card {
            padding: 12px;
            gap: 8px;
        }
        .salary-summary-card .card-amount {
            font-size: 1.1rem;
        }
        .salary-summary-card .card-icon {
            font-size: 1.4rem;
        }
        .salary-summary-card .card-label {
            font-size: 0.65rem;
        }
        .salary-summary-card .card-sub {
            font-size: 0.6rem;
        }
        
        .dashboard-header { padding: 12px 14px; }
        .dashboard-header h5 { font-size: 1rem; }
        .dashboard-header .time-badge { font-size: 0.7rem; padding: 4px 12px; }
        .filter-section { padding: 16px 12px; }
        .project-selector .selector-icon-wrapper {
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }
        .project-selector .form-select {
            font-size: 0.85rem;
            height: 44px;
        }
        .employee-result .emp-avatar,
        .employee-result .emp-avatar-placeholder {
            width: 50px;
            height: 50px;
        }
        .employee-result .emp-name { font-size: 1rem; }
        .employee-result .emp-sub-info .info-badge {
            font-size: 0.7rem;
            padding: 2px 6px;
        }
        #noResult {
            padding: 20px 12px;
        }
        #noResult i {
            font-size: 1.5rem;
        }
        .nationality-item .stats {
            gap: 8px;
        }
        .nationality-item .progress-bar-wrapper {
            width: 100%;
        }
    }
</style>

@section('content')
<div class="dashboard-container">

    <!-- ===== الهيدر ===== -->
    <div class="dashboard-header">
        <h5>
            <i class="fas fa-chart-pie me-2"></i>
            لوحة تحكم 
        </h5>
        <span class="time-badge">
            <i class="far fa-clock me-1"></i>
            {{ now()->format('d/m/Y H:i') }}
        </span>
    </div>

    <!-- ===== فلتر المشاريع ===== -->
    <div class="filter-section">
        <form method="GET" action="{{ route('owner.dashboard') }}" id="filterForm">
            <div class="project-selector">
                <div class="selector-icon-wrapper">
                    <i class="fas fa-building"></i>
                </div>
                
                <div class="selector-content">
                    <div class="selector-label">اختر المشروع لعرض البيانات</div>
                    <div class="project-select-wrapper">
                        <select name="project_id" class="form-select" onchange="document.getElementById('filterForm').submit();">
                            <option value="">-- اختر مشروعاً --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="select-arrow">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @if(isset($stats) && isset($stats->total) && $stats->total > 0)

    <!-- ===== التبويبات ===== -->
    <ul class="nav nav-tabs-custom" id="dashboardTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-tab="employees" onclick="switchTab('employees')">
                <i class="fas fa-users"></i>
                <span class="d-none d-sm-inline">الموظفين</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-tab="salaries" onclick="switchTab('salaries')">
                <i class="fas fa-money-bill-wave"></i>
                <span class="d-none d-sm-inline">الرواتب</span>
            </a>
        </li>
    </ul>

    <div class="tab-content-wrapper" id="tabContentWrapper">
        <div class="tab-content">
            <!-- ===== تبويب: الموظفين ===== -->
            <div class="tab-pane active" id="employees" role="tabpanel">
                
                <!-- ===== كاردات إجمالي المرتبات ===== -->
                <div class="salary-summary-cards">
                    <div class="salary-summary-card gold">
                        <div class="card-icon">💰</div>
                        <div class="card-content">
                            <div class="card-amount">{{ number_format($stats->total_salary_lyd ?? 0, 0) }}</div>
                            <div class="card-label">إجمالي المرتبات (د.ل)</div>
                            <div class="card-sub">{{ $employees->where('currency', 'LYD')->count() }} موظف</div>
                        </div>
                    </div>
                    
                    <div class="salary-summary-card green">
                        <div class="card-icon">💵</div>
                        <div class="card-content">
                            <div class="card-amount">$ {{ number_format($stats->total_salary_usd ?? 0, 0) }}</div>
                            <div class="card-label">إجمالي المرتبات ($)</div>
                            <div class="card-sub">{{ $employees->where('currency', 'USD')->count() }} موظف</div>
                        </div>
                    </div>
                </div>

                <!-- الإحصائيات -->
                <div class="stats-grid">
                    <div class="stat-card blue">
                        <span class="stat-icon">👥</span>
                        <div class="number">{{ number_format($stats->total) }}</div>
                        <div class="label">إجمالي الموظفين</div>
                    </div>
                    <div class="stat-card green">
                        <span class="stat-icon">📄</span>
                        <div class="number">{{ number_format($stats->with_contract) }}</div>
                        <div class="label">لديهم عقد ساري</div>
                    </div>
                    <div class="stat-card red">
                        <span class="stat-icon">🚫</span>
                        <div class="number">{{ number_format($stats->without_contract) }}</div>
                        <div class="label">ليس لديهم عقد</div>
                    </div>
                    <div class="stat-card orange">
                        <span class="stat-icon">🪪</span>
                        <div class="number">{{ number_format($stats->with_census) }}</div>
                        <div class="label">بطاقة حصر</div>
                    </div>
                    <div class="stat-card cyan">
                        <span class="stat-icon">⚧️</span>
                        <div class="number">{{ $stats->male }} / {{ $stats->female }}</div>
                        <div class="label">ذكور / إناث</div>
                    </div>
                </div>

                <!-- VIP والمستثنيين -->
                @php
                    $vipEmployees = $employees->where('employee_type', 'vip');
                    $excludedEmployees = $employees->where('employee_type', 'excluded');
                @endphp

                @if($vipEmployees->count() > 0 || $excludedEmployees->count() > 0)
                <div class="special-employees">
                    
                    @if($vipEmployees->count() > 0)
                    <div class="special-box vip-box">
                        <div class="box-title" data-bs-toggle="collapse" data-bs-target="#collapseVip" aria-expanded="false">
                            <span><i class="fas fa-star text-warning me-2"></i> موظفي VIP</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="count-badge">{{ $vipEmployees->count() }}</span>
                                <i class="fas fa-chevron-down toggle-icon"></i>
                            </div>
                        </div>
                        <div class="collapse" id="collapseVip">
                            <div class="collapse-content">
                                @foreach($vipEmployees as $emp)
                                    <div class="employee-tag">
                                        @if($emp->photo)
                                            <img src="{{ asset('public/storage/' . $emp->photo) }}" alt="{{ $emp->name }}">
                                        @else
                                            <span class="avatar-placeholder"><i class="fas fa-user"></i></span>
                                        @endif
                                        <div class="d-flex flex-column">
                                            <span class="emp-name">{{ $emp->name }}</span>
                                            <span class="emp-job">{{ $emp->job_title ?? 'غير محدد' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($excludedEmployees->count() > 0)
                    <div class="special-box excluded-box">
                        <div class="box-title" data-bs-toggle="collapse" data-bs-target="#collapseExcluded" aria-expanded="false">
                            <span><i class="fas fa-user-slash text-danger me-2"></i> الموظفين المستثنيين</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="count-badge">{{ $excludedEmployees->count() }}</span>
                                <i class="fas fa-chevron-down toggle-icon"></i>
                            </div>
                        </div>
                        <div class="collapse" id="collapseExcluded">
                            <div class="collapse-content">
                                @foreach($excludedEmployees as $emp)
                                    <div class="employee-tag">
                                        @if($emp->photo)
                                            <img src="{{ asset('public/storage/' . $emp->photo) }}" alt="{{ $emp->name }}">
                                        @else
                                            <span class="avatar-placeholder" style="background: #fee2e2; color: #dc2626;"><i class="fas fa-user"></i></span>
                                        @endif
                                        <div class="d-flex flex-column">
                                            <span class="emp-name">{{ $emp->name }}</span>
                                            <span class="emp-job">{{ $emp->job_title ?? 'غير محدد' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
                @endif

                <!-- ===== توزيع الجنسيات ===== -->
                @if($nationalities->count() > 0)
                <div class="special-box nationality-box">
                    <div class="box-title" data-bs-toggle="collapse" data-bs-target="#collapseNationalities" aria-expanded="false">
                        <span><i class="fas fa-globe text-primary me-2"></i> توزيع الجنسيات</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="count-badge">{{ $nationalities->count() }}</span>
                            <i class="fas fa-chevron-down toggle-icon"></i>
                        </div>
                    </div>
                    <div class="collapse" id="collapseNationalities">
                        <div class="collapse-content">
                            @foreach($nationalities as $nat)
                                <div class="nationality-item">
                                    <span class="name">
                                        <i class="fas fa-flag"></i>
                                        {{ $nat->name }}
                                    </span>
                                    <div class="stats">
                                        <span class="count">{{ $nat->count }}</span>
                                        <span class="percentage">{{ $nat->percentage }}%</span>
                                        <div class="progress-bar-wrapper">
                                            <div class="progress-fill" style="width: {{ $nat->percentage }}%;"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- ===== بحث الموظف ===== -->
                <div class="search-section">
                    <h6 class="fw-bold text-secondary mb-3">
                        <i class="fas fa-search text-primary me-2"></i>
                        بحث عن موظف
                    </h6>
                    
                    <div class="search-box">
                        <input type="text" id="employeeSearch" class="form-control" placeholder="ابحث باسم الموظف.." autocomplete="off">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    
                    <div id="employeeResult" class="employee-result">
                        <div class="emp-header">
                            <div id="empAvatarContainer">
                                <img id="empAvatar" class="emp-avatar" src="" alt="صورة الموظف" style="display:none;">
                                <div id="empAvatarPlaceholder" class="emp-avatar-placeholder"><i class="fas fa-user"></i></div>
                            </div>
                            <div class="emp-info">
                                <div class="emp-name" id="empName">-</div>
                                <div class="emp-sub-info" id="empSubInfo"></div>
                            </div>
                        </div>
                        <div class="emp-detail" id="empDetails"></div>
                    </div>
                    
                    <div id="noResult">
                        <i class="fas fa-user-slash"></i>
                        <div class="no-result-title">لا يوجد موظف بهذا الاسم</div>
                        <div class="no-result-sub">تأكد من كتابة الاسم بشكل صحيح</div>
                    </div>
                </div>

            </div>
            <!-- ===== نهاية تبويب الموظفين ===== -->

            <!-- ===== تبويب: الرواتب ===== -->
            <div class="tab-pane" id="salaries" role="tabpanel">
                @include('OwnerDashboard.salaries', ['employees' => $employees, 'stats' => $stats])
            </div>
            <!-- ===== نهاية تبويب الرواتب ===== -->

        </div>
        <!-- ===== نهاية tab-content ===== -->
    </div>
    <!-- ===== نهاية tab-content-wrapper ===== -->
    @elseif(isset($selectedProjectId))
    <div class="alert alert-info text-center p-4 rounded-3">
        <i class="fas fa-info-circle me-2"></i> لا توجد بيانات للمشروع المحدد
    </div>
    @endif

</div>
<!-- ===== نهاية dashboard-container ===== -->

<!-- ===== زر الصعود للأعلى ===== -->
<button class="scroll-to-top" id="scrollToTopBtn" title="الصعود للأعلى">
    <i class="fas fa-chevron-up"></i>
</button>

<script>
    // ===== بيانات الموظفين (متغير عام) =====
    const employeesData = @json($employees);

    // ===== دالة تبديل التبويبات - الإصلاح =====
    function switchTab(tabId) {
        // إخفاء كل التبويبات
        document.querySelectorAll('.tab-pane').forEach(function(pane) {
            pane.classList.remove('active');
            pane.style.display = 'none';
        });
        
        // إظهار التبويب المحدد
        const selectedPane = document.getElementById(tabId);
        if (selectedPane) {
            selectedPane.classList.add('active');
            selectedPane.style.display = 'block';
        }
        
        // تحديث حالة الروابط
        document.querySelectorAll('.nav-tabs-custom .nav-link').forEach(function(link) {
            link.classList.remove('active');
            if (link.getAttribute('data-tab') === tabId) {
                link.classList.add('active');
            }
        });
        
        // إزالة أي ارتفاع مقيد - الصفحة تتمد بحرية
        const wrapper = document.getElementById('tabContentWrapper');
        if (wrapper) {
            wrapper.style.height = 'auto';
            wrapper.style.overflow = 'visible';
        }
    }

    // ===== دالة البحث عن موظف - الإصلاح =====
    function searchEmployee() {
        const input = document.getElementById('employeeSearch');
        const searchTerm = input.value.trim().toLowerCase();
        const resultDiv = document.getElementById('employeeResult');
        const noResultDiv = document.getElementById('noResult');
        
        // إخفاء النتائج إذا كان حقل البحث فارغاً
        if (searchTerm === '') {
            resultDiv.classList.remove('active');
            noResultDiv.classList.remove('active');
            return;
        }
        
        // البحث في بيانات الموظفين
        const found = employeesData.find(emp => 
            emp.name.toLowerCase().includes(searchTerm) || 
            (emp.employee_id && emp.employee_id.toLowerCase().includes(searchTerm))
        );
        
        if (found) {
            const avatarImg = document.getElementById('empAvatar');
            const placeholder = document.getElementById('empAvatarPlaceholder');
            
            if (found.photo) {
                avatarImg.src = '{{ asset('storage') }}/' + found.photo;
                avatarImg.style.display = 'block';
                placeholder.style.display = 'none';
            } else {
                avatarImg.style.display = 'none';
                placeholder.style.display = 'flex';
            }
            
            document.getElementById('empName').textContent = found.name;
            
            const typeMap = { 'vip': 'VIP ⭐', 'excluded': 'مستثنى 🚫', 'normal': 'عادي' };
            const typeClassMap = { 'vip': 'type-vip', 'excluded': 'type-excluded', 'normal': 'type-normal' };
            
            let subInfoHtml = '';
            
            if (found.department) {
                subInfoHtml += '<span class="info-badge department"><i class="fas fa-building"></i> ' + found.department.name + '</span>';
            }
            
            subInfoHtml += '<span class="info-badge ' + (typeClassMap[found.employee_type] || 'type-normal') + '"><i class="fas fa-tag"></i> ' + (typeMap[found.employee_type] || 'عادي') + '</span>';
            
            if (found.base_salary) {
                const formattedSalary = new Intl.NumberFormat().format(found.base_salary);
                subInfoHtml += '<span class="info-badge salary"><i class="fas fa-money-bill-wave"></i> ' + formattedSalary + ' ' + found.currency + '</span>';
            }
            
            document.getElementById('empSubInfo').innerHTML = subInfoHtml;
            
            const genderMap = { 'male': 'ذكر', 'female': 'أنثى' };
            
            let detailsHtml = '';
            const fields = [
                { label: 'الوظيفة', value: found.job_title || null },
                { label: 'الجنسية', value: found.nationality || null },
                { label: 'الجنس', value: genderMap[found.gender] || null },
                { label: 'العقد', value: found.has_contract ? '<span class="badge-status success">✅ ساري</span>' : '<span class="badge-status danger">❌ غير ساري</span>' },
                { label: 'بطاقة حصر', value: found.census_card_issue_date ? '<span class="badge-status success">✅ موجودة</span>' : null },
                { label: 'التأمين', value: found.insured === 'yes' ? '<span class="badge-status success">✅ مؤمن</span>' : null },
                { label: 'تاريخ الميلاد', value: found.birth_date ? new Date(found.birth_date).toLocaleDateString('ar-EG') : null },
                { label: 'تاريخ التعيين', value: found.hire_date ? new Date(found.hire_date).toLocaleDateString('ar-EG') : null },
                { label: 'ملاحظات', value: found.notes || null }
            ];
            
            fields.forEach(function(field) {
                if (field.value) {
                    detailsHtml += '<div class="item"><span class="label">' + field.label + ':</span><span class="value">' + field.value + '</span></div>';
                }
            });
            
            document.getElementById('empDetails').innerHTML = detailsHtml;
            resultDiv.classList.add('active');
            noResultDiv.classList.remove('active');
            
        } else {
            resultDiv.classList.remove('active');
            noResultDiv.classList.add('active');
        }
    }
    
    // ===== ربط الأحداث عند تحميل الصفحة =====
    document.addEventListener('DOMContentLoaded', function() {
        // تفعيل التبويب الأول
        const firstTab = document.querySelector('.nav-tabs-custom .nav-link.active');
        if (firstTab) {
            const tabId = firstTab.getAttribute('data-tab');
            switchTab(tabId);
        }
        
        // ربط حدث البحث
        const searchInput = document.getElementById('employeeSearch');
        if (searchInput) {
            searchInput.addEventListener('keyup', searchEmployee);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchEmployee();
                }
            });
        }
    });

    // ===== زر الصعود للأعلى =====
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.add('visible');
        } else {
            scrollToTopBtn.classList.remove('visible');
        }
    });
    
    scrollToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
@endsection