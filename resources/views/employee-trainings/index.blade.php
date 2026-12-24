@extends('layouts.app')

@section('title', 'تقرير التعيينات الشهرية')

@section('content')
<style>
    /* ============================================
       ستايلات الصفحة - النسخة الملونة مع الشعار
       ============================================ */
    .page-header {
        background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        box-shadow: 0 4px 20px rgba(44, 62, 80, 0.2);
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(201, 168, 76, 0.05);
        border-radius: 50%;
    }
    
    .page-header .header-logo-section {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }
    
    .page-header .header-logo {
        max-height: 50px;
        max-width: 70px;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
        padding: 5px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    .page-header .header-company-info {
        display: flex;
        flex-direction: column;
    }
    
    .page-header .header-company-name {
        font-size: 16px;
        font-weight: 700;
        color: white;
        line-height: 1.2;
    }
    
    .page-header .header-company-name .gold {
        color: #f1c40f;
    }
    
    .page-header .header-company-sub {
        font-size: 11px;
        color: rgba(255,255,255,0.6);
        line-height: 1.2;
    }
    
    .page-header .header-title {
        color: white;
        position: relative;
        z-index: 1;
        flex: 1;
        text-align: center;
    }
    
    .page-header .header-title h3 {
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 24px;
    }
    
    .page-header .header-title h3 i {
        color: #f1c40f;
        margin-left: 10px;
    }
    
    .page-header .header-title p {
        color: rgba(255,255,255,0.7);
        margin: 0;
        font-size: 14px;
    }
    
    .page-header .header-actions {
        position: relative;
        z-index: 1;
    }
    
    .page-header .header-actions .btn-print-all {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .page-header .header-actions .btn-print-all:hover {
        background: #27ae60;
        border-color: #27ae60;
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(39, 174, 96, 0.3);
        color: white;
    }
    
    /* ===== بطاقة الإحصائيات الملونة ===== */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .stats-card {
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stats-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
        transform: scale(0);
        transition: transform 0.6s ease;
    }
    
    .stats-card:hover::before {
        transform: scale(2);
    }
    
    .stats-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }
    
    /* بطاقة الإجمالي */
    .stats-card.total {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .stats-card.total .icon {
        background: rgba(255,255,255,0.2);
        color: white;
    }
    
    .stats-card.total .info .number {
        color: white;
    }
    
    .stats-card.total .info .label {
        color: rgba(255,255,255,0.8);
    }
    
    /* بطاقة قيد الانتظار */
    .stats-card.pending {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    
    .stats-card.pending .icon {
        background: rgba(255,255,255,0.2);
        color: white;
    }
    
    .stats-card.pending .info .number {
        color: white;
    }
    
    .stats-card.pending .info .label {
        color: rgba(255,255,255,0.8);
    }
    
    /* بطاقة تحت التدريب */
    .stats-card.training {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        color: white;
    }
    
    .stats-card.training .icon {
        background: rgba(255,255,255,0.2);
        color: white;
    }
    
    .stats-card.training .info .number {
        color: white;
    }
    
    .stats-card.training .info .label {
        color: rgba(255,255,255,0.8);
    }
    
    /* بطاقة معين ثابت */
    .stats-card.permanent {
        background: linear-gradient(135deg, #a8e063 0%, #56ab2f 100%);
        color: white;
    }
    
    .stats-card.permanent .icon {
        background: rgba(255,255,255,0.2);
        color: white;
    }
    
    .stats-card.permanent .info .number {
        color: white;
    }
    
    .stats-card.permanent .info .label {
        color: rgba(255,255,255,0.8);
    }
    
    .stats-card .icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        backdrop-filter: blur(10px);
    }
    
    .stats-card .info .number {
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }
    
    .stats-card .info .label {
        font-size: 13px;
        font-weight: 500;
    }
    
    .stats-card .info .label i { margin-left: 5px; }
    
    /* ===== شريط الفلتر ===== */
    .filter-bar {
        background: white;
        border-radius: 12px;
        padding: 18px 22px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
        border: 1px solid rgba(0,0,0,0.04);
    }
    
    .filter-bar .filter-form {
        display: flex;
        align-items: flex-end;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .filter-bar .filter-form .form-group {
        flex: 1;
        min-width: 160px;
    }
    
    .filter-bar .filter-form .form-group label {
        font-weight: 600;
        color: #2c3e50;
        font-size: 13px;
        margin-bottom: 5px;
        display: block;
    }
    
    .filter-bar .filter-form .form-control,
    .filter-bar .filter-form .form-select {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        padding: 8px 14px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .filter-bar .filter-form .form-control:focus,
    .filter-bar .filter-form .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52,152,219,0.12);
    }
    
    .filter-bar .filter-form .btn-search {
        background: linear-gradient(135deg, #2c3e50, #3498db);
        color: white;
        border: none;
        padding: 8px 30px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        min-width: 100px;
    }
    
    .filter-bar .filter-form .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(52,152,219,0.3);
    }
    
    /* ===== التبويبات الملونة ===== */
    .tabs-wrapper {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    
    /* التبويبات */
    .nav-tabs-custom {
        background: #f8f9fa;
        border-bottom: 3px solid #e9ecef;
        padding: 0 20px;
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        gap: 0;
    }
    
    .nav-tabs-custom .nav-item {
        margin-bottom: -3px;
        flex-shrink: 0;
    }
    
    .nav-tabs-custom .nav-link {
        border: none;
        padding: 14px 28px;
        font-weight: 600;
        color: #6c757d;
        border-radius: 0;
        transition: all 0.3s ease;
        font-size: 14px;
        background: transparent;
        border-bottom: 3px solid transparent;
        cursor: pointer;
        position: relative;
    }
    
    .nav-tabs-custom .nav-link:hover {
        color: #2c3e50;
        background: rgba(0,0,0,0.02);
    }
    
    /* تبويب قيد الانتظار */
    .nav-tabs-custom .nav-link[data-target="#pending"] {
        color: #e74c3c;
    }
    
    .nav-tabs-custom .nav-link[data-target="#pending"]:hover {
        background: rgba(231, 76, 60, 0.05);
    }
    
    .nav-tabs-custom .nav-link[data-target="#pending"].active {
        color: #e74c3c;
        background: rgba(231, 76, 60, 0.08);
        border-bottom-color: #e74c3c;
    }
    
    .nav-tabs-custom .nav-link[data-target="#pending"] .badge {
        background: #e74c3c;
        color: white;
    }
    
    /* تبويب تحت التدريب */
    .nav-tabs-custom .nav-link[data-target="#training"] {
        color: #f39c12;
    }
    
    .nav-tabs-custom .nav-link[data-target="#training"]:hover {
        background: rgba(243, 156, 18, 0.05);
    }
    
    .nav-tabs-custom .nav-link[data-target="#training"].active {
        color: #f39c12;
        background: rgba(243, 156, 18, 0.08);
        border-bottom-color: #f39c12;
    }
    
    .nav-tabs-custom .nav-link[data-target="#training"] .badge {
        background: #f39c12;
        color: white;
    }
    
    /* تبويب معين ثابت */
    .nav-tabs-custom .nav-link[data-target="#permanent"] {
        color: #27ae60;
    }
    
    .nav-tabs-custom .nav-link[data-target="#permanent"]:hover {
        background: rgba(39, 174, 96, 0.05);
    }
    
    .nav-tabs-custom .nav-link[data-target="#permanent"].active {
        color: #27ae60;
        background: rgba(39, 174, 96, 0.08);
        border-bottom-color: #27ae60;
    }
    
    .nav-tabs-custom .nav-link[data-target="#permanent"] .badge {
        background: #27ae60;
        color: white;
    }
    
    .nav-tabs-custom .nav-link .badge {
        margin-left: 8px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
    }
    
    /* محتوى التبويبات الملون */
    .tab-content-custom { padding: 20px; }
    
    .tab-pane-custom {
        display: none;
        animation: fadeIn 0.4s ease;
        border-radius: 8px;
        padding: 5px;
    }
    
    .tab-pane-custom.active { display: block; }
    
    /* خلفية تبويب قيد الانتظار */
    .tab-pane-custom#pending {
        background: linear-gradient(135deg, #fdf2f2 0%, #fde8e8 100%);
        border: 1px solid #fcc;
        padding: 15px;
        border-radius: 8px;
    }
    
    .tab-pane-custom#pending .tab-header-custom h5 {
        color: #c0392b;
    }
    
    .tab-pane-custom#pending .employee-card {
        background: white;
        border-right-color: #e74c3c;
        box-shadow: 0 2px 8px rgba(231, 76, 60, 0.08);
    }
    
    .tab-pane-custom#pending .employee-card:hover {
        box-shadow: 0 4px 20px rgba(231, 76, 60, 0.15);
    }
    
    /* خلفية تبويب تحت التدريب */
    .tab-pane-custom#training {
        background: linear-gradient(135deg, #fef9e7 0%, #fdf2d7 100%);
        border: 1px solid #fdebd0;
        padding: 15px;
        border-radius: 8px;
    }
    
    .tab-pane-custom#training .tab-header-custom h5 {
        color: #d68910;
    }
    
    .tab-pane-custom#training .employee-card {
        background: white;
        border-right-color: #f39c12;
        box-shadow: 0 2px 8px rgba(243, 156, 18, 0.08);
    }
    
    .tab-pane-custom#training .employee-card:hover {
        box-shadow: 0 4px 20px rgba(243, 156, 18, 0.15);
    }
    
    /* خلفية تبويب معين ثابت */
    .tab-pane-custom#permanent {
        background: linear-gradient(135deg, #eafaf1 0%, #d5f5e3 100%);
        border: 1px solid #a9dfbf;
        padding: 15px;
        border-radius: 8px;
    }
    
    .tab-pane-custom#permanent .tab-header-custom h5 {
        color: #1e8449;
    }
    
    .tab-pane-custom#permanent .employee-card {
        background: white;
        border-right-color: #27ae60;
        box-shadow: 0 2px 8px rgba(39, 174, 96, 0.08);
    }
    
    .tab-pane-custom#permanent .employee-card:hover {
        box-shadow: 0 4px 20px rgba(39, 174, 96, 0.15);
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .tab-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .tab-header-custom h5 {
        margin: 0;
        font-weight: 600;
        font-size: 16px;
    }
    
    .tab-header-custom h5 .badge { margin-left: 8px; }
    
    .btn-print-tab {
        background: rgba(255,255,255,0.9);
        color: #2c3e50;
        border: 1px solid rgba(0,0,0,0.1);
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-print-tab:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        background: white;
        color: #2c3e50;
    }
    
    /* ===== بطاقة الموظف ===== */
    .employee-card {
        background: white;
        border-radius: 10px;
        padding: 14px 20px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        border: 1px solid rgba(0,0,0,0.06);
        position: relative;
    }
    
    .employee-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 10px 10px 0 0;
        opacity: 0.6;
    }
    
    .employee-card.pending::after {
        background: linear-gradient(90deg, #e74c3c, #f1948a);
    }
    
    .employee-card.training::after {
        background: linear-gradient(90deg, #f39c12, #f5b041);
    }
    
    .employee-card.permanent::after {
        background: linear-gradient(90deg, #27ae60, #58d68d);
    }
    
    .employee-info { flex: 1; min-width: 200px; }
    
    .employee-name {
        font-weight: 600;
        font-size: 15px;
        color: #2c3e50;
    }
    
    .employee-details {
        font-size: 12px;
        color: #7f8c8d;
        margin-top: 3px;
    }
    
    .employee-details span {
        margin-left: 12px;
    }
    
    .employee-details span i { margin-left: 3px; }
    
    .employee-status {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .status-badge {
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .status-badge.training {
        background: #fff3cd;
        color: #856404;
    }
    
    .status-badge.permanent {
        background: #d4edda;
        color: #155724;
    }
    
    .status-badge.pending {
        background: #f8d7da;
        color: #721c24;
    }
    
    .training-progress { min-width: 100px; }
    
    .training-progress .progress {
        height: 5px;
        border-radius: 3px;
        margin-top: 3px;
        background: #e9ecef;
    }
    
    .training-progress .progress .progress-bar {
        border-radius: 3px;
        transition: width 0.6s ease;
    }
    
    .btn-action {
        padding: 5px 16px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-action.add {
        background: #3498db;
        color: white;
    }
    
    .btn-action.add:hover {
        background: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(52,152,219,0.3);
    }
    
    .btn-action.edit {
        background: #f39c12;
        color: white;
    }
    
    .btn-action.edit:hover {
        background: #e67e22;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(243,156,18,0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #7f8c8d;
    }
    
    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
    }
    
    .empty-state h5 {
        color: #2c3e50;
        margin-bottom: 5px;
    }
    
    /* ===== تذييل الصفحة ===== */
    .page-footer {
        margin-top: 30px;
        padding: 15px 20px;
        background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        color: rgba(255,255,255,0.7);
        font-size: 12px;
    }
    
    .page-footer .footer-brand {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .page-footer .footer-logo {
        max-height: 35px;
        max-width: 50px;
        width: auto;
        height: auto;
        object-fit: contain;
        background: rgba(255,255,255,0.1);
        border-radius: 6px;
        padding: 3px;
    }
    
    .page-footer .footer-company {
        font-weight: 600;
        color: white;
    }
    
    .page-footer .footer-company .gold {
        color: #f1c40f;
    }
    
    .page-footer .footer-company-sub {
        font-size: 10px;
        color: rgba(255,255,255,0.5);
    }
    
    .page-footer .footer-info {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    
    .page-footer .footer-info span i {
        margin-left: 5px;
        color: #f1c40f;
    }
    
    /* ===== مودال ===== */
    .modal-training .modal-header {
        background: linear-gradient(135deg, #1a2a3a, #2c3e50);
        color: white;
        border-radius: 12px 12px 0 0;
    }
    
    .modal-training .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
    
    .modal-training .form-label {
        font-weight: 600;
        color: #2c3e50;
        font-size: 14px;
    }
    
    .modal-training .form-control,
    .modal-training .form-select {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .modal-training .form-control:focus,
    .modal-training .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52,152,219,0.12);
    }
    
    .btn-save-training {
        background: linear-gradient(135deg, #2c3e50, #3498db);
        color: white;
        border: none;
        padding: 10px 35px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-save-training:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(52,152,219,0.3);
        color: white;
    }
    
    .employee-display-name {
        font-size: 18px;
        font-weight: 700;
        color: #3498db;
        margin: 0;
        padding: 8px 0;
    }
    
    /* ============================================
       ستايلات الطباعة - الشعار على اليمين والعنوان على اليسار
       ============================================ */
    @media print {
        .no-print { display: none !important; }
        
        /* إعادة تعيين خلفيات وألوان الطباعة */
        .page-header {
            background: #ffffff !important;
            border: 2px solid #c9a84c !important;
            border-radius: 4px !important;
            padding: 15px 20px !important;
            margin-bottom: 15px !important;
            box-shadow: none !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            flex-direction: row !important;
        }
        
        .page-header::before {
            display: none !important;
        }
        
        .page-header .header-logo-section {
            display: flex !important;
            align-items: center !important;
            flex-direction: row !important;
            gap: 10px !important;
            flex-shrink: 0 !important;
        }
        
        .page-header .header-logo {
            max-height: 45px !important;
            max-width: 60px !important;
            background: transparent !important;
            border: none !important;
            padding: 0 !important;
        }
        
        .page-header .header-company-name {
            color: #1a2a3a !important;
            font-size: 14px !important;
        }
        
        .page-header .header-company-name .gold {
            color: #b8942a !important;
        }
        
        .page-header .header-company-sub {
            color: #7a6b58 !important;
            font-size: 10px !important;
        }
        
        .page-header .header-title {
            text-align: left !important;
            flex: 0 1 auto !important;
            border-right: 2px solid #e8ddd0 !important;
            padding-right: 15px !important;
        }
        
        .page-header .header-title h3 {
            color: #1a2a3a !important;
            font-size: 18px !important;
            margin-bottom: 2px !important;
        }
        
        .page-header .header-title h3 i {
            color: #b8942a !important;
        }
        
        .page-header .header-title p {
            color: #7a6b58 !important;
            font-size: 12px !important;
        }
        
        .page-header .header-actions {
            display: none !important;
        }
        
        /* إخفاء الفلتر في الطباعة */
        .filter-bar {
            display: none !important;
        }
        
        /* إعادة تعيين بطاقات الإحصائيات */
        .stats-cards {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 15px !important;
        }
        
        .stats-card {
            background: #f8f9fa !important;
            color: #2c3e50 !important;
            border: 1px solid #e9ecef !important;
            padding: 10px 12px !important;
            border-radius: 6px !important;
        }
        
        .stats-card .icon {
            background: #e9ecef !important;
            color: #2c3e50 !important;
        }
        
        .stats-card .info .number {
            color: #2c3e50 !important;
            font-size: 20px !important;
        }
        
        .stats-card .info .label {
            color: #6c757d !important;
            font-size: 11px !important;
        }
        
        /* إعادة تعيين التبويبات */
        .nav-tabs-custom {
            display: none !important;
        }
        
        .tab-pane-custom {
            display: block !important;
            background: white !important;
            border: 1px solid #e9ecef !important;
            border-radius: 6px !important;
            padding: 15px !important;
            margin-bottom: 20px !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        
        .tab-pane-custom#pending {
            background: #fdf2f2 !important;
            border-color: #fcc !important;
        }
        
        .tab-pane-custom#training {
            background: #fef9e7 !important;
            border-color: #fdebd0 !important;
        }
        
        .tab-pane-custom#permanent {
            background: #eafaf1 !important;
            border-color: #a9dfbf !important;
        }
        
        .tab-header-custom .btn-print-tab {
            display: none !important;
        }
        
        .employee-card {
            border: 1px solid #e9ecef !important;
            background: white !important;
            margin-bottom: 8px !important;
            padding: 10px 15px !important;
        }
        
        .employee-card::after {
            display: none !important;
        }
        
        .employee-card.pending {
            border-right-color: #e74c3c !important;
        }
        
        .employee-card.training {
            border-right-color: #f39c12 !important;
        }
        
        .employee-card.permanent {
            border-right-color: #27ae60 !important;
        }
        
        .employee-status .btn-action {
            display: none !important;
        }
        
        /* تذييل الطباعة */
        .page-footer {
            background: #f8f9fa !important;
            color: #6c757d !important;
            border-top: 2px solid #c9a84c !important;
            margin-top: 20px !important;
            padding: 10px 15px !important;
            border-radius: 4px !important;
        }
        
        .page-footer .footer-company {
            color: #2c3e50 !important;
        }
        
        .page-footer .footer-company .gold {
            color: #b8942a !important;
        }
        
        .page-footer .footer-company-sub {
            color: #6c757d !important;
        }
        
        .page-footer .footer-info span i {
            color: #b8942a !important;
        }
        
        .page-footer .footer-logo {
            background: transparent !important;
            border: none !important;
            padding: 0 !important;
        }
        
        .tab-content-custom {
            padding: 0 !important;
        }
        
        .tabs-wrapper {
            box-shadow: none !important;
            border: none !important;
        }
        
        .empty-state {
            padding: 20px !important;
        }
    }
    
    @media (max-width: 992px) {
        .stats-cards { grid-template-columns: repeat(2, 1fr); }
    }
    
    @media (max-width: 768px) {
        .page-header { 
            flex-direction: column; 
            text-align: center;
            padding: 20px;
        }
        .page-header .header-logo-section {
            flex-direction: column;
            align-items: center;
        }
        .page-header .header-company-info {
            align-items: center;
        }
        .page-header .header-title {
            width: 100%;
        }
        .stats-cards { grid-template-columns: 1fr 1fr; gap: 10px; }
        .stats-card { padding: 12px 15px; }
        .stats-card .info .number { font-size: 20px; }
        .filter-bar .filter-form { flex-direction: column; align-items: stretch; }
        .filter-bar .filter-form .form-group { min-width: 100%; }
        .nav-tabs-custom { padding: 0 10px; flex-wrap: nowrap; }
        .nav-tabs-custom .nav-link { padding: 12px 16px; font-size: 12px; white-space: nowrap; }
        .employee-card { flex-direction: column; align-items: stretch; }
        .employee-status { justify-content: flex-start; }
        .page-footer {
            flex-direction: column;
            text-align: center;
        }
        .page-footer .footer-info {
            justify-content: center;
        }
        
        /* تعديلات الطباعة للشاشات الصغيرة */
        @media print {
            .page-header {
                flex-direction: row !important;
                flex-wrap: wrap !important;
            }
            .page-header .header-title {
                text-align: left !important;
                border-right: 2px solid #e8ddd0 !important;
                padding-right: 15px !important;
                border-left: none !important;
            }
        }
    }
    
    @media (max-width: 480px) {
        .stats-cards { grid-template-columns: 1fr; }
        .page-header .header-title h3 { font-size: 20px; }
        .page-header .header-logo {
            max-height: 40px;
            max-width: 55px;
        }
    }
</style>

<div class="container-fluid py-4">
    
    <!-- ===== الهيدر مع الشعار ===== -->
    <div class="page-header no-print">
        <div class="header-logo-section">
            <img src="{{ asset('img/color_full_logo.jpg') }}" alt="شعار الشركة" class="header-logo" loading="lazy">
            <div class="header-company-info">
                <div class="header-company-name">{{ config('app.company_name', 'High Peaks Co') }} <span class="gold">✦</span></div>
                <div class="header-company-sub">للمقاولات و الاستثمار العقاري</div>
            </div>
        </div>
        <div class="header-title">
            <h3><i class="fas fa-calendar-alt"></i> تقرير التعيينات الشهرية</h3>
            <p><i class="fas fa-users me-1"></i> عرض الموظفين المعينين خلال الشهر وتحديد حالتهم</p>
        </div>
        <div class="header-actions">
            <button onclick="printAllTabs()" class="btn-print-all">
                <i class="fas fa-print me-2"></i> طباعة الكل
            </button>
        </div>
    </div>

    <!-- ===== الإحصائيات الملونة ===== -->
    <div class="stats-cards no-print">
        <div class="stats-card total">
            <div class="icon"><i class="fas fa-users"></i></div>
            <div class="info">
                <div class="number">{{ $employeesData->count() }}</div>
                <div class="label"><i class="fas fa-user"></i> إجمالي الموظفين</div>
            </div>
        </div>
        <div class="stats-card pending">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <div class="info">
                <div class="number">{{ $grouped['pending']->count() }}</div>
                <div class="label"><i class="fas fa-hourglass-half"></i> قيد الانتظار</div>
            </div>
        </div>
        <div class="stats-card training">
            <div class="icon"><i class="fas fa-graduation-cap"></i></div>
            <div class="info">
                <div class="number">{{ $grouped['training']->count() }}</div>
                <div class="label"><i class="fas fa-book-open"></i> تحت التدريب</div>
            </div>
        </div>
        <div class="stats-card permanent">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <div class="info">
                <div class="number">{{ $grouped['permanent']->count() }}</div>
                <div class="label"><i class="fas fa-user-check"></i> معين ثابت</div>
            </div>
        </div>
    </div>

    <!-- ===== الفلتر ===== -->
    <div class="filter-bar no-print">
        <form method="GET" class="filter-form">
            <div class="form-group">
                <label><i class="fas fa-calendar-day me-1"></i> الشهر</label>
                <input type="month" name="month" class="form-control" value="{{ $month ?? date('Y-m') }}">
            </div>
            <div class="form-group">
                <label><i class="fas fa-building me-1"></i> المشروع</label>
                <select name="project_id" class="form-select">
                    <option value="all">جميع المشاريع</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ $selectedProject == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex: 0 0 auto; min-width: auto;">
                <button type="submit" class="btn-search">
                    <i class="fas fa-search me-1"></i> عرض
                </button>
            </div>
        </form>
    </div>

    <!-- ===== التبويبات الملونة ===== -->
    <div class="tabs-wrapper">
        <ul class="nav nav-tabs-custom no-print">
            <li class="nav-item">
                <button class="nav-link active" data-target="#pending">
                    <span class="badge">{{ $grouped['pending']->count() }}</span>
                    <i class="fas fa-hourglass-half me-1"></i> قيد الانتظار
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-target="#training">
                    <span class="badge">{{ $grouped['training']->count() }}</span>
                    <i class="fas fa-graduation-cap me-1"></i> تحت التدريب
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-target="#permanent">
                    <span class="badge">{{ $grouped['permanent']->count() }}</span>
                    <i class="fas fa-user-check me-1"></i> معين ثابت
                </button>
            </li>
        </ul>

        <div class="tab-content-custom">
            
            <!-- ===== قيد الانتظار ===== -->
            <div class="tab-pane-custom active" id="pending">
                <div class="tab-header-custom no-print">
                    <h5><span class="badge bg-danger">{{ $grouped['pending']->count() }}</span> 📌 قيد الانتظار</h5>
                    <button onclick="printTab('pending')" class="btn-print-tab">
                        <i class="fas fa-print me-1"></i> طباعة التبويب
                    </button>
                </div>
                
                @if($grouped['pending']->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-check-circle text-success"></i>
                        <h5>جميع الموظفين تم تحديد حالتهم</h5>
                        <p>لا يوجد موظفين في قائمة الانتظار</p>
                    </div>
                @else
                    @foreach($grouped['pending'] as $employee)
                        <div class="employee-card pending">
                            <div class="employee-info">
                                <div class="employee-name">{{ $employee['name'] }}</div>
                                <div class="employee-details">
                                    <span><i class="fas fa-building"></i> {{ $employee['department_name'] }}</span>
                                    <span><i class="fas fa-project-diagram"></i> {{ $employee['project_name'] }}</span>
                                    <span><i class="fas fa-calendar-plus"></i> {{ $employee['hire_date'] }}</span>
                                    <span><i class="fas fa-briefcase"></i> {{ $employee['job_title'] }}</span>
                                </div>
                            </div>
                            <div class="employee-status">
                                <span class="status-badge pending"><i class="fas fa-clock me-1"></i> قيد الانتظار</span>
                                <button class="btn-action add no-print" 
                                        onclick="openModal({{ $employee['id'] }}, '{{ addslashes($employee['name']) }}', '{{ $employee['hire_date_raw'] }}')">
                                    <i class="fas fa-plus me-1"></i> تحديد الحالة
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- ===== تحت التدريب ===== -->
            <div class="tab-pane-custom" id="training">
                <div class="tab-header-custom no-print">
                    <h5><span class="badge bg-warning">{{ $grouped['training']->count() }}</span> 🎓 تحت التدريب</h5>
                    <button onclick="printTab('training')" class="btn-print-tab">
                        <i class="fas fa-print me-1"></i> طباعة التبويب
                    </button>
                </div>
                
                @if($grouped['training']->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-graduation-cap text-warning"></i>
                        <h5>لا يوجد موظفين تحت التدريب</h5>
                        <p>لم يتم تحديد أي موظف تحت التدريب في هذا الشهر</p>
                    </div>
                @else
                    @foreach($grouped['training'] as $employee)
                        <div class="employee-card training">
                            <div class="employee-info">
                                <div class="employee-name">{{ $employee['name'] }}</div>
                                <div class="employee-details">
                                    <span><i class="fas fa-building"></i> {{ $employee['department_name'] }}</span>
                                    <span><i class="fas fa-project-diagram"></i> {{ $employee['project_name'] }}</span>
                                    <span><i class="fas fa-calendar-plus"></i> {{ $employee['hire_date'] }}</span>
                                    <span><i class="fas fa-briefcase"></i> {{ $employee['job_title'] }}</span>
                                    <span><i class="fas fa-clock"></i> {{ $employee['training_duration'] }} شهور</span>
                                </div>
                            </div>
                            <div class="employee-status">
                                <div class="training-progress">
                                    <span class="status-badge training"><i class="fas fa-book-open me-1"></i> تحت التدريب</span>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped 
                                            {{ $employee['progress'] >= 100 ? 'bg-success' : 'bg-warning' }}" 
                                            style="width: {{ $employee['progress'] }}%">
                                        </div>
                                    </div>
                                </div>
                                <span class="text-muted" style="min-width: 100px; font-size: 13px;">
                                    <i class="fas fa-hourglass-half me-1"></i>
                                    @if($employee['remaining_days'] > 0)
                                        متبقي {{ $employee['remaining_days'] }} يوم
                                    @else
                                        ✅ انتهى التدريب
                                    @endif
                                </span>
                                <button class="btn-action edit no-print" 
                                        onclick="openModal({{ $employee['id'] }}, '{{ addslashes($employee['name']) }}', '{{ $employee['hire_date_raw'] }}')">
                                    <i class="fas fa-edit me-1"></i> تعديل
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- ===== معين ثابت ===== -->
            <div class="tab-pane-custom" id="permanent">
                <div class="tab-header-custom no-print">
                    <h5><span class="badge bg-success">{{ $grouped['permanent']->count() }}</span> ✅ معين ثابت</h5>
                    <button onclick="printTab('permanent')" class="btn-print-tab">
                        <i class="fas fa-print me-1"></i> طباعة التبويب
                    </button>
                </div>
                
                @if($grouped['permanent']->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-user-check text-success"></i>
                        <h5>لا يوجد موظفين معينين ثابتين</h5>
                        <p>لم يتم تحديد أي موظف معين ثابت في هذا الشهر</p>
                    </div>
                @else
                    @foreach($grouped['permanent'] as $employee)
                        <div class="employee-card permanent">
                            <div class="employee-info">
                                <div class="employee-name">{{ $employee['name'] }}</div>
                                <div class="employee-details">
                                    <span><i class="fas fa-building"></i> {{ $employee['department_name'] }}</span>
                                    <span><i class="fas fa-project-diagram"></i> {{ $employee['project_name'] }}</span>
                                    <span><i class="fas fa-calendar-plus"></i> {{ $employee['hire_date'] }}</span>
                                    <span><i class="fas fa-briefcase"></i> {{ $employee['job_title'] }}</span>
                                </div>
                            </div>
                            <div class="employee-status">
                                <span class="status-badge permanent"><i class="fas fa-check-circle me-1"></i> معين ثابت</span>
                                <button class="btn-action edit no-print" 
                                        onclick="openModal({{ $employee['id'] }}, '{{ addslashes($employee['name']) }}', '{{ $employee['hire_date_raw'] }}')">
                                    <i class="fas fa-edit me-1"></i> تعديل
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            
        </div>
    </div>

    <!-- ===== تذييل الصفحة مع الشعار ===== -->
    <div class="page-footer no-print">
        <div class="footer-brand">
            <img src="{{ asset('img/color_full_logo.jpg') }}" alt="شعار الشركة" class="footer-logo" loading="lazy">
            <div>
                <div class="footer-company">{{ config('app.company_name', 'High Peaks Co') }} <span class="gold">✦</span></div>
                <div class="footer-company-sub">للمقاولات و الاستثمار العقاري</div>
            </div>
        </div>
        <div class="footer-info">
            <span><i class="fas fa-calendar-check"></i> تقرير {{ $month ? date('F Y', strtotime($month . '-01')) : date('F Y') }}</span>
            <span><i class="fas fa-print"></i> تم الإنشاء: {{ now()->format('Y/m/d H:i') }}</span>
            <span><i class="fas fa-phone"></i> {{ config('app.company_phone', '+218 91 234 5678') }}</span>
        </div>
    </div>
</div>

<!-- ===== مودال تحديد الحالة ===== -->
<div class="modal fade modal-training" id="trainingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-cog me-2"></i>
                    تحديد حالة الموظف
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="trainingForm" method="POST" action="{{ route('monthly.recruitment.save') }}">
                @csrf
                <input type="hidden" name="employee_id" id="modalEmployeeId">
                <input type="hidden" name="hire_date" id="modalHireDate">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-user me-1"></i> الموظف</label>
                        <p class="employee-display-name" id="modalEmployeeName">-</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-tag me-1"></i> نوع التعيين</label>
                        <select name="employment_type" id="modalEmploymentType" class="form-select" required>
                            <option value="training">🎓 تحت التدريب</option>
                            <option value="permanent">✅ معين ثابت</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="modalDurationGroup">
                        <label class="form-label"><i class="fas fa-clock me-1"></i> مدة التدريب (شهور)</label>
                        <select name="training_duration_months" id="modalDuration" class="form-select">
                            <option value="1">شهر واحد</option>
                            <option value="2">شهرين</option>
                            <option value="3" selected>ثلاثة شهور</option>
                        </select>
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i> سيتم حساب تاريخ انتهاء التدريب تلقائياً</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-sticky-note me-1"></i> ملاحظات</label>
                        <textarea name="notes" id="modalNotes" class="form-control" rows="2" placeholder="أي ملاحظات إضافية..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> إلغاء
                    </button>
                    <button type="submit" class="btn-save-training">
                        <i class="fas fa-save me-1"></i> حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==========================================
     جافا سكريبت
     ========================================== -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
// ==========================================
// تهيئة Toastr
// ==========================================
toastr.options = {
    positionClass: 'toast-top-left',
    closeButton: true,
    progressBar: true,
    timeOut: 5000,
    rtl: true
};

$(document).ready(function() {
    
    // ===== التبويبات =====
    $('.nav-tabs-custom .nav-link').on('click', function() {
        var target = $(this).data('target');
        $('.nav-tabs-custom .nav-link').removeClass('active');
        $('.tab-pane-custom').removeClass('active');
        $(this).addClass('active');
        $(target).addClass('active');
    });
    
    // ===== التحكم في مدة التدريب =====
    function toggleDuration() {
        if ($('#modalEmploymentType').val() === 'permanent') {
            $('#modalDurationGroup').hide();
        } else {
            $('#modalDurationGroup').show();
        }
    }
    
    $('#modalEmploymentType').on('change', toggleDuration);
    $('#trainingModal').on('shown.bs.modal', toggleDuration);
    
    // ===== جلب بيانات الموظف عند فتح المودال =====
    $('#trainingModal').on('show.bs.modal', function() {
        var employeeId = $('#modalEmployeeId').val();
        if (employeeId) {
            $.ajax({
                url: '{{ route("monthly.recruitment.save") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: employeeId,
                    get_data: true
                },
                success: function(response) {
                    if (response.training) {
                        $('#modalEmploymentType').val(response.training.employment_type);
                        $('#modalDuration').val(response.training.training_duration_months || 3);
                        $('#modalNotes').val(response.training.notes || '');
                        toggleDuration();
                    }
                }
            });
        }
    });
});

// ==========================================
// 1. فتح المودال
// ==========================================
function openModal(employeeId, employeeName, hireDate) {
    $('#modalEmployeeId').val(employeeId);
    $('#modalEmployeeName').text(employeeName);
    $('#modalHireDate').val(hireDate);
    $('#modalNotes').val('');
    $('#modalEmploymentType').val('training');
    $('#modalDuration').val(3);
    $('#modalDurationGroup').show();
    $('#trainingModal').modal('show');
}

// ==========================================
// 2. طباعة تبويب واحد
// ==========================================
function printTab(tabId) {
    var tabContent = document.getElementById(tabId);
    if (!tabContent) {
        toastr.warning('التبويب غير موجود');
        return;
    }
    
    var employees = tabContent.querySelectorAll('.employee-card');
    if (employees.length === 0) {
        toastr.warning('لا توجد بيانات للطباعة في هذا التبويب');
        return;
    }
    
    var tabName = {
        'pending': 'قيد الانتظار',
        'training': 'تحت التدريب',
        'permanent': 'معين ثابت'
    }[tabId] || tabId;
    
    var rows = '';
    employees.forEach(function(card, index) {
        var name = card.querySelector('.employee-name')?.textContent || '';
        var details = card.querySelectorAll('.employee-details span');
        var department = details[0]?.textContent?.trim().replace('🏢', '').trim() || '-';
        var project = details[1]?.textContent?.trim().replace('🏗️', '').trim() || '-';
        var hireDate = details[2]?.textContent?.trim().replace('📅', '').trim() || '-';
        var jobTitle = details[3]?.textContent?.trim().replace('💼', '').trim() || '-';
        var trainingDuration = details[4]?.textContent?.trim().replace('⏳', '').trim() || '';
        
        var statusText = {
            'pending': '⏳ قيد الانتظار',
            'training': '🎓 تحت التدريب',
            'permanent': '✅ معين ثابت'
        }[tabId] || tabId;
        
        rows += `
            <tr>
                <td>${index + 1}</td>
                <td><strong>${name}</strong></td>
                <td>${department}</td>
                <td>${project}</td>
                <td>${hireDate}</td>
                <td>${jobTitle}</td>
                <td>${statusText}</td>
                ${tabId === 'training' ? `<td>${trainingDuration}</td>` : ''}
            </tr>
        `;
    });
    
    var printWindow = window.open('', '_blank', 'width=900,height=700');
    if (!printWindow) {
        toastr.error('يرجى السماح للنوافذ المنبثقة');
        return;
    }
    
    var monthInput = document.querySelector('input[name="month"]');
    var monthName = monthInput?.value ? 
        new Date(monthInput.value + '-01').toLocaleDateString('ar-EG', {month:'long', year:'numeric'}) : 
        new Date().toLocaleDateString('ar-EG', {month:'long', year:'numeric'});
    
    var projectSelect = document.querySelector('select[name="project_id"]');
    var projectName = projectSelect?.options[projectSelect.selectedIndex]?.text || 'جميع المشاريع';
    
    // إضافة الشعار في الطباعة
    var companyName = '{{ config('app.company_name', 'High Peaks Co') }}';
    var companySub = 'للمقاولات و الاستثمار العقاري';
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>تقرير التعيينات - ${tabName}</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                .header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    border-bottom: 2px solid #c9a84c;
                    padding-bottom: 12px;
                    margin-bottom: 20px;
                }
                .header-right {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .header-right .company-name {
                    font-size: 16px;
                    font-weight: 700;
                    color: #1a2a3a;
                }
                .header-right .company-name .gold {
                    color: #b8942a;
                }
                .header-right .company-sub {
                    font-size: 11px;
                    color: #7f8c8d;
                }
                .header-left {
                    text-align: left;
                    padding-right: 15px;
                    border-right: 2px solid #e8ddd0;
                }
                .header-left .title {
                    font-size: 18px;
                    font-weight: 700;
                    color: #1a2a3a;
                }
                .header-left .title .gold {
                    color: #b8942a;
                }
                .header-left .sub {
                    color: #7f8c8d;
                    font-size: 12px;
                }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th { background: #2c3e50; color: white; padding: 8px 12px; border: 1px solid #2c3e50; text-align: center; }
                td { padding: 6px 12px; border: 1px solid #ddd; text-align: center; }
                tr:nth-child(even) { background: #f8f9fa; }
                .footer {
                    margin-top: 20px;
                    padding-top: 12px;
                    border-top: 2px solid #c9a84c;
                    text-align: center;
                    color: #7f8c8d;
                    font-size: 11px;
                }
                .status { padding: 2px 10px; border-radius: 20px; display: inline-block; }
                .status-pending { background: #e2e3e5; color: #383d41; }
                .status-training { background: #fff3cd; color: #856404; }
                .status-permanent { background: #d4edda; color: #155724; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="header-right">
                    <div>
                        <div class="company-name">${companyName} <span class="gold">✦</span></div>
                        <div class="company-sub">${companySub}</div>
                    </div>
                </div>
                <div class="header-left">
                    <div class="title"><span class="gold">✦</span> تقرير التعيينات</div>
                    <div class="sub">${tabName} - ${monthName}</div>
                    <div class="sub">المشروع: ${projectName}</div>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>القسم</th>
                        <th>المشروع</th>
                        <th>تاريخ التعيين</th>
                        <th>المسمى الوظيفي</th>
                        <th>الحالة</th>
                        ${tabId === 'training' ? '<th>مدة التدريب</th>' : ''}
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
            </table>
            <div class="footer">
                ${companyName} ✦ ${companySub} | تم إنشاء التقرير في: ${new Date().toLocaleDateString('ar-EG')}
            </div>
            <script>
                window.onload = function() { 
                    window.print(); 
                    setTimeout(function() { window.close(); }, 1000);
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// ==========================================
// 3. طباعة جميع التبويبات
// ==========================================
function printAllTabs() {
    var tabs = ['pending', 'training', 'permanent'];
    var hasData = false;
    var allRows = '';
    var monthInput = document.querySelector('input[name="month"]');
    var monthName = monthInput?.value ? 
        new Date(monthInput.value + '-01').toLocaleDateString('ar-EG', {month:'long', year:'numeric'}) : 
        new Date().toLocaleDateString('ar-EG', {month:'long', year:'numeric'});
    
    var projectSelect = document.querySelector('select[name="project_id"]');
    var projectName = projectSelect?.options[projectSelect.selectedIndex]?.text || 'جميع المشاريع';
    
    var companyName = '{{ config('app.company_name', 'High Peaks Co') }}';
    var companySub = 'للمقاولات و الاستثمار العقاري';
    
    tabs.forEach(function(tabId) {
        var tabContent = document.getElementById(tabId);
        if (!tabContent) return;
        
        var employees = tabContent.querySelectorAll('.employee-card');
        if (employees.length === 0) return;
        hasData = true;
        
        var tabName = {
            'pending': 'قيد الانتظار',
            'training': 'تحت التدريب',
            'permanent': 'معين ثابت'
        }[tabId] || tabId;
        
        allRows += `
            <div style="page-break-after: always; margin-bottom: 20px;">
                <h3 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 6px;">
                    📌 ${tabName} (${employees.length})
                </h3>
                <table style="width:100%; border-collapse: collapse; margin-top: 10px;">
                    <thead>
                        <tr>
                            <th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">#</th>
                            <th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">الاسم</th>
                            <th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">القسم</th>
                            <th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">المشروع</th>
                            <th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">تاريخ التعيين</th>
                            <th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">المسمى الوظيفي</th>
                            <th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">الحالة</th>
                            ${tabId === 'training' ? '<th style="background:#2c3e50; color:white; padding:6px 10px; border:1px solid #2c3e50; text-align:center;">مدة التدريب</th>' : ''}
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        employees.forEach(function(card, index) {
            var name = card.querySelector('.employee-name')?.textContent || '';
            var details = card.querySelectorAll('.employee-details span');
            var department = details[0]?.textContent?.trim().replace('🏢', '').trim() || '-';
            var project = details[1]?.textContent?.trim().replace('🏗️', '').trim() || '-';
            var hireDate = details[2]?.textContent?.trim().replace('📅', '').trim() || '-';
            var jobTitle = details[3]?.textContent?.trim().replace('💼', '').trim() || '-';
            var trainingDuration = details[4]?.textContent?.trim().replace('⏳', '').trim() || '';
            
            var statusText = {
                'pending': '⏳ قيد الانتظار',
                'training': '🎓 تحت التدريب',
                'permanent': '✅ معين ثابت'
            }[tabId] || tabId;
            
            allRows += `
                <tr>
                    <td style="padding:4px 10px; border:1px solid #ddd; text-align:center;">${index + 1}</td>
                    <td style="padding:4px 10px; border:1px solid #ddd; text-align:center;"><strong>${name}</strong></td>
                    <td style="padding:4px 10px; border:1px solid #ddd; text-align:center;">${department}</td>
                    <td style="padding:4px 10px; border:1px solid #ddd; text-align:center;">${project}</td>
                    <td style="padding:4px 10px; border:1px solid #ddd; text-align:center;">${hireDate}</td>
                    <td style="padding:4px 10px; border:1px solid #ddd; text-align:center;">${jobTitle}</td>
                    <td style="padding:4px 10px; border:1px solid #ddd; text-align:center;">${statusText}</td>
                    ${tabId === 'training' ? `<td style="padding:4px 10px; border:1px solid #ddd; text-align:center;">${trainingDuration}</td>` : ''}
                </tr>
            `;
        });
        
        allRows += `
                    </tbody>
                </table>
            </div>
        `;
    });
    
    if (!hasData) {
        toastr.warning('لا توجد بيانات للطباعة');
        return;
    }
    
    var printWindow = window.open('', '_blank', 'width=900,height=700');
    if (!printWindow) {
        toastr.error('يرجى السماح للنوافذ المنبثقة');
        return;
    }
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>تقرير التعيينات الشهرية - الكل</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                .header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    border-bottom: 2px solid #c9a84c;
                    padding-bottom: 12px;
                    margin-bottom: 20px;
                }
                .header-right {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .header-right .company-name {
                    font-size: 18px;
                    font-weight: 700;
                    color: #1a2a3a;
                }
                .header-right .company-name .gold {
                    color: #b8942a;
                }
                .header-right .company-sub {
                    font-size: 12px;
                    color: #7f8c8d;
                }
                .header-left {
                    text-align: left;
                    padding-right: 15px;
                    border-right: 2px solid #e8ddd0;
                }
                .header-left .title {
                    font-size: 20px;
                    font-weight: 700;
                    color: #1a2a3a;
                }
                .header-left .title .gold {
                    color: #b8942a;
                }
                .header-left .sub {
                    color: #7f8c8d;
                    font-size: 13px;
                }
                .footer {
                    margin-top: 20px;
                    padding-top: 12px;
                    border-top: 2px solid #c9a84c;
                    text-align: center;
                    color: #7f8c8d;
                    font-size: 12px;
                }
                @media print {
                    div[style*="page-break-after"] { page-break-after: always; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="header-right">
                    <div>
                        <div class="company-name">${companyName} <span class="gold">✦</span></div>
                        <div class="company-sub">${companySub}</div>
                    </div>
                </div>
                <div class="header-left">
                    <div class="title"><span class="gold">✦</span> تقرير التعيينات الشهرية</div>
                    <div class="sub">${monthName}</div>
                    <div class="sub">المشروع: ${projectName}</div>
                </div>
            </div>
            ${allRows}
            <div class="footer">
                ${companyName} ✦ ${companySub} | تم إنشاء التقرير في: ${new Date().toLocaleDateString('ar-EG')}
            </div>
            <script>
                window.onload = function() { 
                    window.print(); 
                    setTimeout(function() { window.close(); }, 1000);
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}
</script>

<!-- ==========================================
     رسائل الجلسة
     ========================================== -->
@if(session('success'))
<script>toastr.success('{{ session('success') }}');</script>
@endif
@if(session('error'))
<script>toastr.error('{{ session('error') }}');</script>
@endif

@endsection