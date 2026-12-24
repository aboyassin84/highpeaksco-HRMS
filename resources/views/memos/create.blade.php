@extends('layouts.app')
@section('title', 'إنشاء مذكرة جديدة')

@section('content')
<style>
    /* ===== تكبير حجم الخطوط بشكل عام ===== */
    .memo-create-page {
        font-size: 16px;
    }
    
    .memo-create-page .form-label {
        font-size: 15px;
        font-weight: 600;
    }
    
    .memo-create-page .form-control,
    .memo-create-page .form-select {
        font-size: 15px;
        padding: 0px 18px;
    }
    
    .memo-create-page .help-text {
        font-size: 13px;
    }
    
    .memo-create-page .section-title {
        font-size: 16px;
    }
    
    .memo-create-page .section-title .step-label {
        font-size: 16px;
    }
    
    .memo-create-page .section-title .step-hint {
        font-size: 14px;
    }
    
    .memo-create-page .memo-type-btn {
        font-size: 15px;
        padding: 12px 16px;
        min-width: 135px;
    }
    
    .memo-create-page .btn-submit {
        font-size: 17px;
        padding: 14px 40px;
    }
    
    .memo-create-page .btn-cancel {
        font-size: 17px;
        padding: 14px 30px;
    }
    
    .memo-create-page .page-header h2 {
        font-size: 32px;
    }
    
    .memo-create-page .page-header .sub-text {
        font-size: 16px;
    }
    
    .memo-create-page .page-header .btn-back {
        font-size: 15px;
        padding: 12px 28px;
    }
    
    .memo-create-page .main-card .card-header-custom h5 {
        font-size: 18px;
    }
    
    .memo-create-page .ts-control {
        font-size: 15px !important;
        min-height: 52px !important;
        padding: 12px 18px !important;
    }
    
    .ts-dropdown .option {
        font-size: 15px !important;
        padding: 12px 18px !important;
    }
    
    .ts-dropdown .option .employee-name {
        font-size: 15px !important;
    }
    
    .ts-dropdown .option .employee-title {
        font-size: 14px !important;
    }
    
    .ts-dropdown .option .project-badge {
        font-size: 13px !important;
        padding: 4px 14px !important;
    }
    
    .ts-dropdown .option .employee-code {
        font-size: 13px !important;
    }
    
    .ts-control .item {
        font-size: 15px !important;
    }

    /* ===== حل مشكلة ظهور Tom Select ===== */
    html, body {
        overflow: visible !important;
    }
    
    .container, .container-fluid, .row, .col, .col-md-6, .col-md-12 {
        overflow: visible !important;
    }
    
    .card, .card-body, .card-header, .card-footer {
        overflow: visible !important;
    }
    
    .memo-create-page .main-card {
        overflow: visible !important;
    }
    
    .memo-create-page .main-card .card-body-custom {
        overflow: visible !important;
    }
    
    .memo-create-page .form-section {
        overflow: visible !important;
    }
    
    .memo-create-page .form-section .row {
        overflow: visible !important;
    }
    
    .memo-create-page .form-section .col-md-6 {
        overflow: visible !important;
    }
    
    /* ===== رفع z-index للـ Tom Select ===== */
    .ts-wrapper {
        position: relative;
        z-index: 9999 !important;
    }
    
    .ts-wrapper .ts-dropdown {
        position: absolute !important;
        z-index: 99999 !important;
        top: 100% !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        min-width: 100% !important;
        max-height: 400px !important;
        overflow-y: auto !important;
        background: #ffffff !important;
        border: 2px solid #1a5276 !important;
        border-top: none !important;
        border-radius: 0 0 10px 10px !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2) !important;
        margin-top: 2px !important;
        display: block !important;
    }
    
    .ts-wrapper .ts-dropdown:not(.show) {
        display: none !important;
    }
    
    .ts-wrapper .ts-dropdown.show {
        display: block !important;
    }
    
    /* ===== تنسيق الخيارات المحسّن ===== */
    .ts-dropdown .option {
        padding: 12px 18px !important;
        font-size: 15px !important;
        border-bottom: 1px solid #f0f0f0 !important;
        transition: all 0.2s !important;
        white-space: normal !important;
        word-wrap: break-word !important;
        cursor: pointer !important;
        color: #1a1a1a !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        flex-wrap: wrap !important;
    }
    
    .ts-dropdown .option:last-child {
        border-bottom: none !important;
    }
    
    .ts-dropdown .option.active {
        background: #1a5276 !important;
        color: #ffffff !important;
    }
    
    .ts-dropdown .option.active .employee-name {
        color: #ffffff !important;
    }
    
    .ts-dropdown .option.active .employee-title {
        color: #c9d4df !important;
    }
    
    .ts-dropdown .option.active .project-badge {
        background: #ffffff !important;
        color: #1a5276 !important;
    }
    
    .ts-dropdown .option:hover {
        background: #e8edf2 !important;
    }
    
    /* ===== تنسيق اسم الموظف ===== */
    .ts-dropdown .option .employee-name {
        font-weight: 700 !important;
        color: #1a1a1a !important;
        font-size: 15px !important;
    }
    
    .ts-dropdown .option .employee-title {
        color: #6c757d !important;
        font-size: 14px !important;
        font-weight: 400 !important;
    }
    
    /* ===== تنسيق بادج المشروع ===== */
    .ts-dropdown .option .project-badge {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        background: #e8edf2 !important;
        color: #1a5276 !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        padding: 4px 14px !important;
        border-radius: 20px !important;
        border: 1.5px solid #c9d4df !important;
        white-space: nowrap !important;
        margin-right: 4px !important;
    }
    
    .ts-dropdown .option .project-badge i {
        font-size: 12px !important;
        margin-left: 2px !important;
    }
    
    .ts-dropdown .option .project-badge:hover {
        background: #d4dfe8 !important;
    }
    
    /* ===== تنسيق حالة الموظف ===== */
    .ts-dropdown .option .status-badge {
        font-size: 13px !important;
        font-weight: 600 !important;
        padding: 3px 12px !important;
        border-radius: 12px !important;
        white-space: nowrap !important;
    }
    
    .ts-dropdown .option .status-inactive {
        color: #dc3545 !important;
        background: #fde8ea !important;
    }
    
    .ts-dropdown .option .status-active {
        color: #28a745 !important;
        background: #e6f9ed !important;
    }
    
    .ts-dropdown .option.active .status-inactive {
        color: #ffc9ce !important;
        background: rgba(220, 53, 69, 0.3) !important;
    }
    
    .ts-dropdown .option.active .status-active {
        color: #a8f0c0 !important;
        background: rgba(40, 167, 69, 0.3) !important;
    }
    
    /* ===== تنسيق الخانة المختارة ===== */
    .ts-control .item {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        font-weight: 600 !important;
        font-size: 15px !important;
    }
    
    .ts-control .item .project-badge-item {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        background: #e8edf2 !important;
        color: #1a5276 !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        padding: 3px 12px !important;
        border-radius: 20px !important;
        border: 1.5px solid #c9d4df !important;
    }
    
    .ts-control .item .project-badge-item i {
        font-size: 12px !important;
    }
    
    /* ===== تحسين تنسيق الحقل ===== */
    .ts-control {
        min-height: 52px !important;
        border-radius: 10px !important;
        border: 2px solid #e2e8f0 !important;
        padding: 12px 18px !important;
        font-size: 15px !important;
        font-family: 'Cairo', 'Tajawal', sans-serif !important;
        background: #ffffff !important;
        cursor: pointer !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .ts-control:focus {
        border-color: #1a5276 !important;
        box-shadow: 0 0 0 3px rgba(26, 82, 118, 0.15) !important;
    }
    
    /* ===== تنسيق شريط التمرير ===== */
    .ts-dropdown::-webkit-scrollbar {
        width: 8px;
    }
    
    .ts-dropdown::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .ts-dropdown::-webkit-scrollbar-thumb {
        background: #1a5276;
        border-radius: 10px;
    }
    
    .ts-dropdown::-webkit-scrollbar-thumb:hover {
        background: #0d2840;
    }
    
    /* ===== ضمان ظهور القائمة فوق كل العناصر ===== */
    .ts-wrapper.single .ts-control {
        z-index: 2;
    }
    
    .ts-wrapper.single .ts-dropdown {
        z-index: 99999 !important;
    }
    
    body .ts-dropdown {
        z-index: 99999 !important;
    }
    
    /* ===== تنسيق الصفحة ===== */
    .memo-create-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 25px 0;
        font-size: 16px;
    }
    
    .memo-create-page .page-header {
        background: linear-gradient(135deg, #0d2840 0%, #1a5276 50%, #1a6e8e 100%);
        padding: 30px 35px;
        border-radius: 15px;
        margin-bottom: 35px;
        box-shadow: 0 10px 30px rgba(13, 40, 64, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .memo-create-page .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }
    
    .memo-create-page .page-header::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
    }
    
    .memo-create-page .page-header h2 {
        color: #ffffff;
        font-weight: 900;
        font-size: 32px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        position: relative;
        z-index: 1;
    }
    
    .memo-create-page .page-header h2 i {
        color: #c9a84c;
        margin-left: 12px;
    }
    
    .memo-create-page .page-header .sub-text {
        color: rgba(255,255,255,0.7);
        font-size: 16px;
        position: relative;
        z-index: 1;
    }
    
    .memo-create-page .page-header .btn-back {
        background: rgba(255,255,255,0.15);
        color: #fff;
        border: 2px solid rgba(255,255,255,0.2);
        border-radius: 10px;
        padding: 12px 28px;
        font-weight: 700;
        font-size: 15px;
        transition: all 0.3s;
        position: relative;
        z-index: 1;
        text-decoration: none;
    }
    
    .memo-create-page .page-header .btn-back:hover {
        background: rgba(255,255,255,0.25);
        border-color: rgba(255,255,255,0.4);
        transform: translateX(-5px);
        color: #fff;
    }
    
    /* ===== البطاقة الرئيسية ===== */
    .memo-create-page .main-card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 15px 50px rgba(0,0,0,0.08);
        overflow: visible !important;
        transition: all 0.3s;
    }
    
    .memo-create-page .main-card .card-header-custom {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 22px 35px;
        border-bottom: 3px solid #0d2840;
    }
    
    .memo-create-page .main-card .card-header-custom h5 {
        color: #0d2840;
        font-weight: 800;
        margin: 0;
        font-size: 18px;
    }
    
    .memo-create-page .main-card .card-header-custom h5 i {
        color: #c9a84c;
        margin-left: 10px;
    }
    
    .memo-create-page .main-card .card-body-custom {
        padding: 35px;
        overflow: visible !important;
    }
    
    /* ===== تنسيق الحقول ===== */
    .memo-create-page .form-section {
        background: #f8fafc;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        border-right: 4px solid #0d2840;
        transition: all 0.3s;
        overflow: visible !important;
    }
    
    .memo-create-page .form-section:hover {
        border-right-color: #c9a84c;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    .memo-create-page .form-section .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #0d2840;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .memo-create-page .form-section .section-title .step-badge {
        background: #0d2840;
        color: #fff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 900;
        flex-shrink: 0;
    }
    
    .memo-create-page .form-section .section-title .step-badge.active {
        background: #c9a84c;
    }
    
    .memo-create-page .form-section .section-title .title-text {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    
    .memo-create-page .form-section .section-title .title-text .step-label {
        font-size: 16px;
        font-weight: 700;
        color: #0d2840;
    }
    
    .memo-create-page .form-section .section-title .title-text .step-hint {
        font-size: 14px;
        font-weight: 400;
        color: #718096;
    }
    
    .memo-create-page .form-label {
        font-weight: 600;
        color: #2d3748;
        font-size: 15px;
        margin-bottom: 8px;
    }
    
    .memo-create-page .form-label .text-danger {
        color: #e53e3e;
    }
    
    .memo-create-page .form-control,
    .memo-create-page .form-select {
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        font-size: 15px;
        transition: all 0.3s;
        background: #ffffff;
    }
    
    .memo-create-page .form-control:focus,
    .memo-create-page .form-select:focus {
        border-color: #1a5276;
        box-shadow: 0 0 0 3px rgba(26, 82, 118, 0.15);
    }
    
    .memo-create-page .form-control[readonly] {
        background: #f7fafc;
        cursor: not-allowed;
        color: #4a5568;
    }
    
    /* ===== أزرار نوع المذكرة ===== */
    .memo-create-page .memo-type-btn {
        border-radius: 12px;
        padding: 12px 16px;
        font-weight: 700;
        font-size: 15px;
        transition: all 0.3s;
        border-width: 2px;
        min-width: 135px;
    }
    
    .memo-create-page .memo-type-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .memo-create-page .memo-type-btn.active {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    
    .memo-create-page .memo-type-btn i {
        font-size: 18px;
    }
    
    /* ===== رسائل المساعدة ===== */
    .memo-create-page .help-text {
        font-size: 13px;
        color: #718096;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .memo-create-page .help-text i {
        color: #c9a84c;
    }
    
    /* ===== أزرار الإرسال ===== */
    .memo-create-page .btn-submit {
        background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%);
        color: #fff;
        border: none;
        padding: 14px 40px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 17px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(13, 40, 64, 0.3);
    }
    
    .memo-create-page .btn-submit:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(13, 40, 64, 0.4);
    }
    
    .memo-create-page .btn-submit:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .memo-create-page .btn-cancel {
        background: #e2e8f0;
        color: #4a5568;
        border: none;
        padding: 14px 30px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 17px;
        transition: all 0.3s;
    }
    
    .memo-create-page .btn-cancel:hover {
        background: #cbd5e0;
        transform: translateY(-2px);
    }
    
    /* ===== تنسيق حقول الخصم ===== */
    .memo-create-page .field-amount,
    .memo-create-page .field-percentage {
        transition: all 0.3s;
    }
    
    .memo-create-page .field-percentage input {
        background: #f7fafc;
    }
    
    /* ===== تنسيق النقل ===== */
    .memo-create-page .transfer-department-fields,
    .memo-create-page .transfer-project-fields {
        transition: all 0.3s;
    }
    
    /* ===== تنسيق الأخطاء ===== */
    .memo-create-page .is-invalid {
        border-color: #e53e3e !important;
    }
    
    .memo-create-page .invalid-feedback {
        color: #e53e3e;
        font-size: 13px;
        font-weight: 600;
        margin-top: 6px;
    }
    
    /* ===== تنسيق التحميل ===== */
    .memo-create-page .loading-spinner {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }
    
    .memo-create-page .loading-spinner i {
        font-size: 40px;
        color: #1a5276;
    }
    
    .memo-create-page .loading-spinner p {
        color: #4a5568;
        margin-top: 10px;
        font-weight: 600;
        font-size: 16px;
    }
    
    /* ===== تنسيق الجوال ===== */
    @media (max-width: 768px) {
        .memo-create-page .page-header {
            padding: 20px;
        }
        
        .memo-create-page .page-header h2 {
            font-size: 22px;
        }
        
        .memo-create-page .main-card .card-body-custom {
            padding: 18px;
        }
        
        .memo-create-page .form-section {
            padding: 18px;
        }
        
        .memo-create-page .memo-type-btn {
            min-width: 110px;
            padding: 10px 12px;
            font-size: 13px;
        }
        
        .ts-dropdown .option .project-badge {
            font-size: 11px !important;
            padding: 2px 10px !important;
        }
        
        .ts-dropdown .option .employee-name {
            font-size: 14px !important;
        }
        
        .memo-create-page .form-section .section-title .title-text .step-hint {
            display: none;
        }
        
        .memo-create-page .form-label {
            font-size: 14px;
        }
        
        .memo-create-page .form-control,
        .memo-create-page .form-select {
            font-size: 14px;
            padding: 0px 14px;
        }
        
        .memo-create-page .btn-submit {
            font-size: 15px;
            padding: 12px 25px;
        }
        
        .memo-create-page .btn-cancel {
            font-size: 15px;
            padding: 12px 20px;
        }
    }
    
    /* ===== رسالة تنبيه حالة الموظف ===== */
    .employee-status-warning {
        background: #fff3cd;
        border: 1px solid #ffc107;
        border-radius: 8px;
        padding: 12px 18px;
        margin-top: 12px;
        display: none;
    }
    
    .employee-status-warning .status-icon {
        font-size: 20px;
        margin-left: 8px;
    }
    
    .employee-status-warning .status-text {
        font-weight: 600;
        color: #856404;
        font-size: 15px;
    }
    
    .employee-status-warning .status-detail {
        color: #856404;
        font-size: 14px;
    }

    /* ===== تنسيق حقول الإضافة (أيام/ساعات) ===== */
    .overtime-days-field,
    .overtime-hours-field {
        transition: all 0.3s;
    }
    
    .overtime-days-field input,
    .overtime-hours-field select {
        background: #ffffff;
    }
    
    .overtime-total-box {
        background: #e8f5e9;
        border-radius: 8px;
        padding: 14px 20px;
        border-right: 4px solid #28a745;
        margin-top: 10px;
    }
    
    .overtime-total-box .total-label {
        font-size: 14px;
        color: #1a5e1a;
        font-weight: 600;
    }
    
    .overtime-total-box .total-value {
        font-size: 20px;
        font-weight: 800;
        color: #0d2840;
    }
    
    .overtime-total-box .total-currency {
        font-size: 16px;
        color: #1a5e1a;
        font-weight: 600;
    }

    /* ===== تنسيق الأزرار الراديوية ===== */
    .memo-create-page .form-check-input:checked {
        background-color: #1a5276;
        border-color: #1a5276;
    }
    
    .memo-create-page .form-check-label {
        font-weight: 600;
        color: #2d3748;
        cursor: pointer;
        font-size: 15px;
    }
    
    .memo-create-page .form-check-input {
        width: 18px;
        height: 18px;
    }
</style>

{{-- Tom Select CSS --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

<div class="memo-create-page">
    <div class="container-fluid py-4">
        <!-- ===== HEADER ===== -->
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2><i class="fas fa-file-pen"></i> إنشاء مذكرة جديدة</h2>
                <div class="sub-text">
                    <i class="fas fa-info-circle me-1"></i>
                    قم باختيار نوع المذكرة أولاً ثم المشروع والموظف المناسب
                </div>
            </div>
            <a href="{{ route('memos.index') }}" class="btn-back">
                <i class="fas fa-arrow-right me-2"></i> رجوع إلى القائمة
            </a>
        </div>

        <!-- ===== البطاقة الرئيسية ===== -->
        <div class="main-card card">
            <div class="card-header-custom">
                <h5><i class="fas fa-clipboard-list"></i> نموذج إنشاء المذكرة</h5>
            </div>
            
            <div class="card-body-custom">
                <form id="memoForm">
                    @csrf
                    
                    <!-- ===== الخطوة 1: نوع المذكرة ===== -->
                    <div class="form-section" style="border-right-color: #c9a84c;">
                        <div class="section-title">
                            <span class="step-badge active" style="background: #c9a84c;">١</span>
                            <span class="title-text">
                                <span class="step-label">اختيار نوع المذكرة</span>
                                <span class="step-hint">(الخطوة الأولى)</span>
                            </span>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-tags text-warning me-1"></i>
                                    نوع المذكرة <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex flex-wrap gap-2" id="memoTypeButtons">
                                    @foreach($memoTypes as $type => $config)
                                        <button type="button" 
                                                class="btn memo-type-btn btn-outline-{{ $config['color'] }}" 
                                                data-type="{{ $type }}"
                                                data-color="{{ $config['color'] }}">
                                            <i class="{{ $config['icon'] }}"></i>
                                            {{ $config['label'] }}
                                        </button>
                                    @endforeach
                                </div>
                                <input type="hidden" name="memo_type" id="memoType" required>
                                <div class="help-text mt-2">
                                    <i class="fas fa-info-circle"></i>
                                    اختر نوع المذكرة المناسب للطلب
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== الخطوة 2: المشروع والموظف ===== -->
                    <div class="form-section" id="projectEmployeeSection" style="display: none;">
                        <div class="section-title">
                            <span class="step-badge">٢</span>
                            <span class="title-text">
                                <span class="step-label">اختيار المشروع والموظف</span>
                                <span class="step-hint">(الخطوة الثانية)</span>
                            </span>
                        </div>
                        
                        <div class="row g-3" style="overflow: visible !important;">
                            <!-- ===== عمود المشروع ===== -->
                            <div class="col-md-6" style="position: relative; z-index: 1000; overflow: visible !important;">
                                <label class="form-label">
                                    <i class="fas fa-building text-primary me-1"></i>
                                    المشروع <span class="text-danger">*</span>
                                </label>
                                <select name="project_id" id="projectSelect" class="form-select tom-select-project" required disabled>
                                    <option value="">-- اختر المشروع --</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i>
                                    اختر المشروع التابع له الموظف
                                </div>
                            </div>
                            
                            <!-- ===== عمود الموظف ===== -->
                            <div class="col-md-6" style="position: relative; z-index: 999; overflow: visible !important;">
                                <label class="form-label">
                                    <i class="fas fa-user text-success me-1"></i>
                                    الموظف <span class="text-danger">*</span>
                                </label>
                                <select name="employee_id" id="employeeSelect" class="form-select tom-select-employee" required disabled>
                                    <option value="">-- اختر المشروع أولاً --</option>
                                </select>
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i>
                                    اختر الموظف المراد إنشاء مذكرة له
                                </div>
                                
                                <!-- ===== رسالة تنبيه حالة الموظف ===== -->
                                <div class="employee-status-warning" id="employeeStatusWarning">
                                    <div>
                                        <span class="status-icon">⚠️</span>
                                        <span class="status-text" id="statusText">تنبيه: هذا الموظف غير نشط</span>
                                    </div>
                                    <div class="status-detail" id="statusDetail">يمكن فقط طلب "العودة للعمل" لهذا الموظف</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== العنوان ===== -->
                    <div class="form-section" id="titleSection" style="display: none;">
                        <div class="section-title">
                            <span class="step-badge">٣</span>
                            <span class="title-text">
                                <span class="step-label">عنوان المذكرة</span>
                                <span class="step-hint">(يتم تعيينه تلقائياً)</span>
                            </span>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-heading text-info me-1"></i>
                                    عنوان المذكرة <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="title" id="memoTitle" class="form-control" 
                                       placeholder="سيتم تعيين العنوان تلقائياً بعد اختيار الموظف" 
                                       required readonly>
                                <div class="help-text">
                                    <i class="fas fa-lock"></i>
                                    العنوان يتم تعيينه تلقائياً ولا يمكن تعديله
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== الخطوة 4: بيانات المذكرة ===== -->
                    <div id="memoFormContainer" style="display: none;">
                        <div class="form-section" style="border-right-color: #c9a84c;">
                            <div class="section-title">
                                <span class="step-badge active" style="background: #c9a84c;">٤</span>
                                <span class="title-text">
                                    <span class="step-label">بيانات المذكرة</span>
                                    <span class="step-hint">(أدخل التفاصيل المطلوبة)</span>
                                </span>
                            </div>
                            
                            <div id="memoFormFields">
                                <!-- سيتم ملؤها بواسطة JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- ===== ملاحظات ===== -->
                    <div class="form-section" id="notesSection" style="display: none; border-right-color: #a0aec0;">
                        <div class="section-title">
                            <span class="step-badge" style="background: #a0aec0;">٥</span>
                            <span class="title-text">
                                <span class="step-label">ملاحظات إضافية</span>
                                <span class="step-hint">(اختياري)</span>
                            </span>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-sticky-note text-secondary me-1"></i>
                                    ملاحظات
                                </label>
                                <textarea name="notes" class="form-control" rows="3" 
                                          placeholder="أضف أي ملاحظات إضافية هنا (اختياري)"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- ===== أزرار الإرسال ===== -->
                    <div class="row mt-4" id="submitSection" style="display: none;">
                        <div class="col-12 text-end">
                            <button type="button" class="btn-cancel" onclick="resetForm()">
                                <i class="fas fa-times me-2"></i> إلغاء
                            </button>
                            <button type="submit" class="btn-submit" id="submitBtn" disabled>
                                <i class="fas fa-save me-2"></i> حفظ المذكرة
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Tom Select JS --}}
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentEmployee = null;
    let selectedMemoType = null;
    let projectTomSelect = null;
    let employeeTomSelect = null;
    let overtimeType = 'days';

    // ===== حل مشكلة ظهور القائمة المنسدلة =====
    function fixTomSelectDropdown(wrapper) {
        if (!wrapper) return;
        const dropdown = wrapper.querySelector('.ts-dropdown');
        if (dropdown) {
            dropdown.style.zIndex = '99999';
            dropdown.style.position = 'absolute';
            dropdown.style.top = '100%';
            dropdown.style.left = '0';
            dropdown.style.width = '100%';
            dropdown.style.display = 'block';
            dropdown.style.maxHeight = '400px';
            dropdown.style.overflowY = 'auto';
            dropdown.classList.add('show');
        }
    }

    // ===== تهيئة Tom Select للمشروع =====
    projectTomSelect = new TomSelect('#projectSelect', {
        placeholder: '-- اختر المشروع --',
        allowEmptyOption: true,
        create: false,
        searchField: ['text'],
        maxItems: 1,
        onFocus: function() {
            const wrapper = this.wrapper;
            setTimeout(function() {
                fixTomSelectDropdown(wrapper);
            }, 50);
        },
        render: {
            option: function(data, escape) {
                return `<div class="option">${escape(data.text)}</div>`;
            },
            item: function(data, escape) {
                return `<div class="item">${escape(data.text)}</div>`;
            }
        }
    });

    // ===== تهيئة Tom Select للموظف مع تنسيق متقدم =====
    employeeTomSelect = new TomSelect('#employeeSelect', {
        placeholder: '-- اختر الموظف --',
        allowEmptyOption: true,
        create: false,
        searchField: ['text', 'employee_id', 'employee_code'],
        maxItems: 1,
        maxOptions: 9999,
        onFocus: function() {
            const wrapper = this.wrapper;
            setTimeout(function() {
                fixTomSelectDropdown(wrapper);
            }, 50);
        },
        render: {
            option: function(data, escape) {
                let statusBadge = '';
                if (data.is_active === false) {
                    statusBadge = `<span class="status-badge status-inactive">● غير نشط</span>`;
                } else if (data.is_active === true) {
                    statusBadge = `<span class="status-badge status-active">● نشط</span>`;
                }
                
                let projectDisplay = '';
                if (selectedMemoType === 'return_to_work' && data.project_name && data.project_name !== '-') {
                    projectDisplay = `<span class="project-badge"><i class="fas fa-folder-open"></i> ${escape(data.project_name)}</span>`;
                }
                
                // ✅ عرض الرقم الوظيفي بصيغة EMP-رقم_ID
                let employeeCodeDisplay = '';
                const empId = data.employee_id || data.value;
                if (empId) {
                    const empCode = 'EMP-' + empId;
                    employeeCodeDisplay = `<span class="employee-code" style="color: #1a5276; font-size: 13px; font-weight: 700; background: #e8edf2; padding: 3px 12px; border-radius: 12px; border: 1.5px solid #1a5276;">🆔 ${escape(empCode)}</span>`;
                }
                
                let displayText = data.text || '';
                let employeeName = displayText;
                let jobTitle = '';
                
                const nameParts = displayText.split('(');
                if (nameParts.length > 1) {
                    employeeName = nameParts[0].trim();
                    jobTitle = nameParts[1] ? nameParts[1].replace(')', '').trim() : '';
                } else {
                    employeeName = displayText.trim();
                }
                
                return `<div class="option" style="display: flex; align-items: center; gap: 10px; padding: 12px 18px; border-bottom: 1px solid #f0f0f0; flex-wrap: wrap;">
                    <span class="employee-name">${escape(employeeName)}</span>
                    ${jobTitle ? `<span class="employee-title">(${escape(jobTitle)})</span>` : ''}
                    ${employeeCodeDisplay}
                    <span style="flex: 1;"></span>
                    ${projectDisplay}
                    ${statusBadge}
                </div>`;
            },
            item: function(data, escape) {
                let projectDisplay = '';
                if (selectedMemoType === 'return_to_work' && data.project_name && data.project_name !== '-') {
                    projectDisplay = `<span class="project-badge-item"><i class="fas fa-folder-open"></i> ${escape(data.project_name)}</span>`;
                }
                
                let displayText = data.text || '';
                let employeeName = displayText.split('(')[0]?.trim() || displayText;
                
                // ✅ عرض الرقم الوظيفي بصيغة EMP-رقم_ID
                let employeeCodeDisplay = '';
                const empId = data.employee_id || data.value;
                if (empId) {
                    const empCode = 'EMP-' + empId;
                    employeeCodeDisplay = `<span style="background: #e8edf2; padding: 3px 12px; border-radius: 12px; border: 1.5px solid #1a5276; font-size: 12px; color: #1a5276; font-weight: 700;">🆔 ${escape(empCode)}</span>`;
                }
                
                return `<div class="item" style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-weight: 600; font-size: 15px;">${escape(employeeName)}</span>
                    ${employeeCodeDisplay}
                    ${projectDisplay}
                </div>`;
            }
        }
    });

    // ===== عند النقر على أي Tom Select =====
    $(document).on('click', '.ts-control', function() {
        const wrapper = $(this).closest('.ts-wrapper')[0];
        if (wrapper) {
            setTimeout(function() {
                fixTomSelectDropdown(wrapper);
            }, 50);
        }
    });

    // ===== عند النقر على السهم =====
    $(document).on('click', '.ts-control .caret', function(e) {
        e.stopPropagation();
        const wrapper = $(this).closest('.ts-wrapper')[0];
        if (wrapper) {
            const dropdown = wrapper.querySelector('.ts-dropdown');
            if (dropdown) {
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                    dropdown.style.display = 'none';
                } else {
                    fixTomSelectDropdown(wrapper);
                }
            }
        }
    });

    // ===== إغلاق القائمة عند النقر خارجها =====
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.ts-wrapper').length) {
            $('.ts-dropdown').removeClass('show').hide();
        }
    });

    // ===== اختيار نوع المذكرة =====
    $('.memo-type-btn').click(function() {
        $('.memo-type-btn').removeClass('active btn-primary').each(function() {
            $(this).addClass('btn-outline-' + $(this).data('color'));
        });
        $(this).removeClass('btn-outline-' + $(this).data('color')).addClass('active btn-primary');
        
        selectedMemoType = $(this).data('type');
        $('#memoType').val(selectedMemoType);
        
        $('#projectEmployeeSection').fadeIn(300);
        projectTomSelect.enable();
        
        employeeTomSelect.clear();
        employeeTomSelect.disable();
        employeeTomSelect.clearOptions();
        employeeTomSelect.addOption({ value: '', text: '-- اختر المشروع أولاً --' });
        
        $('#titleSection').hide();
        $('#memoFormContainer').hide();
        $('#memoFormFields').empty();
        $('#submitSection').hide();
        $('#submitBtn').prop('disabled', true);
        $('#memoTitle').val('');
        $('#employeeStatusWarning').hide();
        currentEmployee = null;
    });

    // ===== تحميل الموظفين عند اختيار المشروع =====
    projectTomSelect.on('change', function(value) {
        const projectId = value;
        
        employeeTomSelect.clear();
        employeeTomSelect.disable();
        employeeTomSelect.clearOptions();
        employeeTomSelect.addOption({ value: '', text: '⏳ جاري التحميل...' });
        $('#titleSection').hide();
        $('#memoFormContainer').hide();
        $('#memoFormFields').empty();
        $('#submitSection').hide();
        $('#submitBtn').prop('disabled', true);
        $('#memoTitle').val('');
        $('#employeeStatusWarning').hide();
        currentEmployee = null;
        
        if (!projectId || !selectedMemoType) {
            employeeTomSelect.clearOptions();
            employeeTomSelect.addOption({ value: '', text: '-- اختر المشروع أولاً --' });
            return;
        }
        
        let url = '{{ route("memos.api.employees") }}?project_id=' + projectId;
        
        if (selectedMemoType === 'return_to_work') {
            url += '&only_inactive=true';
        }
        
        $.get(url)
            .done(function(response) {
                if (response.success && response.employees.length > 0) {
                    employeeTomSelect.clearOptions();
                    employeeTomSelect.addOption({ value: '', text: '-- اختر الموظف --' });
                    
                    const sortedEmployees = response.employees.sort((a, b) => {
                        return (a.project_name || '').localeCompare(b.project_name || '');
                    });
                    
                    sortedEmployees.forEach(emp => {
                        if (selectedMemoType === 'return_to_work' && emp.is_active === true) {
                            return;
                        }
                        if (selectedMemoType !== 'return_to_work' && emp.is_active === false) {
                            return;
                        }
                        
                        let displayText = '';
                        if (selectedMemoType === 'return_to_work') {
                            displayText = `${emp.name} (${emp.job_title || 'بدون مسمى'})`;
                        } else {
                            displayText = `${emp.name} (${emp.job_title || 'بدون مسمى'}) - ${emp.department}`;
                        }
                        
                        employeeTomSelect.addOption({
                            value: emp.id,
                            text: displayText,
                            employee_id: emp.id,
                            employee_code: 'EMP-' + emp.id,
                            project_name: emp.project_name || '-',
                            salary: emp.base_salary || 0,
                            currency: emp.currency || 'LYD',
                            department: emp.department_id || '',
                            project: emp.project_id || '',
                            job_title: emp.job_title || '',
                            is_active: emp.is_active || false,
                            shift_id: emp.shift_id || null
                        });
                    });
                    
                    if (employeeTomSelect.options.length <= 1) {
                        employeeTomSelect.clearOptions();
                        let msg = selectedMemoType === 'return_to_work' 
                            ? '❌ لا يوجد موظفين غير نشطين' 
                            : '❌ لا يوجد موظفين نشطين في هذا المشروع';
                        employeeTomSelect.addOption({ value: '', text: msg });
                        employeeTomSelect.disable();
                    } else {
                        employeeTomSelect.enable();
                        setTimeout(function() {
                            const wrapper = employeeTomSelect.wrapper;
                            if (wrapper) {
                                fixTomSelectDropdown(wrapper);
                            }
                        }, 100);
                    }
                } else {
                    employeeTomSelect.clearOptions();
                    let msg = selectedMemoType === 'return_to_work' 
                        ? '❌ لا يوجد موظفين غير نشطين' 
                        : '❌ لا يوجد موظفين في هذا المشروع';
                    employeeTomSelect.addOption({ value: '', text: msg });
                    employeeTomSelect.disable();
                }
            })
            .fail(function() {
                employeeTomSelect.clearOptions();
                employeeTomSelect.addOption({ value: '', text: '⚠️ حدث خطأ، حاول مرة أخرى' });
                employeeTomSelect.disable();
            });
    });

    // ===== عند اختيار الموظف =====
    employeeTomSelect.on('change', function(value) {
        const employeeId = value;
        
        $('#titleSection').hide();
        $('#memoFormContainer').hide();
        $('#memoFormFields').empty();
        $('#submitSection').hide();
        $('#submitBtn').prop('disabled', true);
        $('#memoTitle').val('');
        $('#employeeStatusWarning').hide();
        
        if (!employeeId) {
            currentEmployee = null;
            return;
        }
        
        const data = employeeTomSelect.options[value];
        
        if (data) {
            currentEmployee = {
                id: employeeId,
                name: data.text.split('(')[0].trim(),
                employee_id: data.employee_id || data.value,
                salary: parseFloat(data.salary) || 0,
                currency: data.currency || 'LYD',
                department_id: data.department || '',
                project_id: data.project || '',
                project_name: data.project_name || '-',
                job_title: data.job_title || '',
                is_active: data.is_active || false,
                shift_id: data.shift_id || null
            };
        }
        
        // ===== التحقق من صحة الموظف حسب نوع المذكرة =====
        if (selectedMemoType === 'return_to_work' && currentEmployee.is_active) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ تنبيه',
                text: 'هذا الموظف لا يزال نشطاً، لا يمكن طلب العودة للعمل.',
                confirmButtonText: 'حسنًا'
            });
            employeeTomSelect.clear();
            return;
        }
        
        if (selectedMemoType !== 'return_to_work' && !currentEmployee.is_active) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ تنبيه',
                text: 'هذا الموظف غير نشط، يمكن فقط طلب "العودة للعمل" له.',
                confirmButtonText: 'حسنًا'
            });
            employeeTomSelect.clear();
            return;
        }
        
        // ===== إظهار العنوان مع الرقم الوظيفي =====
        const typeLabels = {
            'salary_increase': 'طلب زيادة راتب',
            'deduction': 'خصم',
            'termination': 'إنهاء خدمة',
            'bonus': 'مكافأة',
            'leave': 'إجازة سنوية',
            'transfer': 'نقل موظف',
            'return_to_work': 'طلب العودة للعمل',
            'change_shift': 'طلب تغيير الشيفت',
            'overtime': 'طلب إضافة أيام/ساعات'
        };
        
        let title = typeLabels[selectedMemoType] + ' - ' + currentEmployee.name;
        const empId = currentEmployee.employee_id || currentEmployee.id;
        if (empId) {
            const empCode = 'EMP-' + empId;
            title += ' (' + empCode + ')';
        }
        $('#memoTitle').val(title);
        $('#titleSection').fadeIn(300);
        
        // ===== إظهار حالة الموظف للعودة للعمل =====
        if (selectedMemoType === 'return_to_work') {
            $('#statusText').text('✅ هذا الموظف غير نشط ويمكن طلب عودته للعمل');
            $('#statusDetail').text(`آخر مشروع: ${currentEmployee.project_name} - تاريخ العودة سيكون تاريخ بدء العمل الجديد`);
            $('#employeeStatusWarning').css({
                'background': '#d4edda',
                'border-color': '#28a745'
            });
            $('#employeeStatusWarning .status-icon').text('✅');
            $('#employeeStatusWarning .status-text').css('color', '#155724');
            $('#employeeStatusWarning .status-detail').css('color', '#155724');
            $('#employeeStatusWarning').show();
        } else if (!currentEmployee.is_active) {
            $('#statusText').text('⚠️ تنبيه: هذا الموظف غير نشط');
            $('#statusDetail').text('يمكن فقط طلب "العودة للعمل" لهذا الموظف');
            $('#employeeStatusWarning').css({
                'background': '#fff3cd',
                'border-color': '#ffc107'
            });
            $('#employeeStatusWarning .status-icon').text('⚠️');
            $('#employeeStatusWarning .status-text').css('color', '#856404');
            $('#employeeStatusWarning .status-detail').css('color', '#856404');
            $('#employeeStatusWarning').show();
        } else {
            $('#employeeStatusWarning').hide();
        }
        
        // ===== تحميل قالب النموذج =====
        loadMemoTemplate(selectedMemoType, employeeId);
    });

    // ===== تحميل قالب النموذج =====
    function loadMemoTemplate(type, employeeId) {
        if (!type || !employeeId) {
            return;
        }
        
        $('#memoFormContainer').hide();
        $('#memoFormFields').html(`
            <div class="loading-spinner">
                <i class="fas fa-spinner fa-spin"></i>
                <p>جاري تحميل النموذج...</p>
            </div>
        `);
        
        $.get('{{ route("memos.api.template") }}', { memo_type: type, employee_id: employeeId })
            .done(function(response) {
                if (response.success) {
                    renderFormFields(response.template, type);
                    $('#memoFormContainer').fadeIn(300);
                    $('#submitSection').fadeIn(300);
                    $('#submitBtn').prop('disabled', false);
                    $('#notesSection').fadeIn(300);
                } else {
                    $('#memoFormFields').html('<div class="alert alert-danger">❌ حدث خطأ في تحميل النموذج</div>');
                }
            })
            .fail(function() {
                $('#memoFormFields').html('<div class="alert alert-danger">❌ حدث خطأ في تحميل النموذج</div>');
            });
    }

    // ===== تحميل الشيفتات =====
    function loadShiftsSelect($select) {
        $.get('{{ route("memos.api.shifts") }}')
            .done(function(response) {
                if (response.success) {
                    let options = '<option value="">-- اختر الشيفت --</option>';
                    response.shifts.forEach(shift => {
                        options += `<option value="${shift.id}">${shift.display_name}</option>`;
                    });
                    $select.html(options);
                }
            })
            .fail(function() {
                $select.html('<option value="">⚠️ خطأ في تحميل الشيفتات</option>');
            });
    }

    // ===== تحديث عنوان المذكرة للإضافة =====
    function updateOvertimeTitle() {
        if (!currentEmployee || selectedMemoType !== 'overtime') return;
        
        const type = $('input[name="data[overtime_type]"]:checked').val();
        let label = '';
        let baseTitle = 'طلب إضافة ';
        
        if (type === 'days') {
            label = 'أيام';
        } else {
            label = 'ساعات';
        }
        
        let title = baseTitle + label + ' - ' + currentEmployee.name;
        const empId = currentEmployee.employee_id || currentEmployee.id;
        if (empId) {
            const empCode = 'EMP-' + empId;
            title += ' (' + empCode + ')';
        }
        $('#memoTitle').val(title);
    }

    // ===== عرض حقول النموذج =====
    function renderFormFields(data, type) {
        const fields = getFieldsForType(type);
        let html = '';
        
        fields.forEach(field => {
            const value = data[field.name] !== undefined ? data[field.name] : '';
            
            switch (field.type) {
                case 'text':
                case 'number':
                    html += `
                        <div class="col-md-${field.col || 6} ${field.class || ''}">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <input type="${field.type}" name="data[${field.name}]" 
                                   class="form-control" value="${value}" 
                                   ${field.readonly ? 'readonly' : ''}
                                   ${field.required ? 'required' : ''}
                                   ${field.placeholder ? 'placeholder="'+field.placeholder+'"' : ''}
                                   ${field.min ? 'min="'+field.min+'"' : ''}
                                   ${field.max ? 'max="'+field.max+'"' : ''}>
                            ${field.suffix ? `<div class="help-text"><i class="fas fa-info-circle"></i> ${field.suffix}</div>` : ''}
                        </div>
                    `;
                    break;
                    
                case 'radio':
                    let radioOptions = '';
                    if (field.options) {
                        Object.entries(field.options).forEach(([key, label]) => {
                            const checked = value == key ? 'checked' : '';
                            radioOptions += `
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="data[${field.name}]" 
                                           id="${field.name}_${key}" value="${key}" ${checked} ${field.required ? 'required' : ''}>
                                    <label class="form-check-label" for="${field.name}_${key}">${label}</label>
                                </div>
                            `;
                        });
                    }
                    html += `
                        <div class="col-${field.col || 12} ${field.class || ''}">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <div class="d-flex flex-wrap gap-3" style="padding: 10px 0;">
                                ${radioOptions}
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'select':
                    let options = '';
                    if (field.options) {
                        Object.entries(field.options).forEach(([key, label]) => {
                            options += `<option value="${key}" ${value == key ? 'selected' : ''}>${label}</option>`;
                        });
                    }
                    html += `
                        <div class="col-md-${field.col || 6} ${field.class || ''}">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <select name="data[${field.name}]" class="form-select ${field.class || ''}" ${field.required ? 'required' : ''}>
                                ${options}
                            </select>
                        </div>
                    `;
                    break;
                    
                case 'shift_select':
                    html += `
                        <div class="col-md-${field.col || 6} ${field.class || ''}">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <select name="data[${field.name}]" class="form-select shift-select ${field.class || ''}" ${field.required ? 'required' : ''}>
                                <option value="">-- اختر الشيفت --</option>
                            </select>
                        </div>
                    `;
                    break;
                    
                case 'department_select':
                    html += `
                        <div class="col-md-${field.col || 6} ${field.class || ''}">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <select name="data[${field.name}]" class="form-select department-select ${field.class || ''}" ${field.required ? 'required' : ''}>
                                <option value="">-- اختر القسم --</option>
                            </select>
                        </div>
                    `;
                    break;
                    
                case 'project_select':
                    html += `
                        <div class="col-md-${field.col || 6} ${field.class || ''}">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <select name="data[${field.name}]" class="form-select project-select ${field.class || ''}" ${field.required ? 'required' : ''}>
                                <option value="">-- اختر المشروع --</option>
                            </select>
                        </div>
                    `;
                    break;
                    
                case 'textarea':
                    html += `
                        <div class="col-12">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <textarea name="data[${field.name}]" class="form-control" rows="3" ${field.required ? 'required' : ''} placeholder="${field.placeholder || ''}">${value}</textarea>
                        </div>
                    `;
                    break;
                    
                case 'date':
                    html += `
                        <div class="col-md-${field.col || 6}">
                            <label class="form-label">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                            <input type="date" name="data[${field.name}]" class="form-control" 
                                   value="${value}" ${field.required ? 'required' : ''}>
                        </div>
                    `;
                    break;
                    
                default:
                    html += `
                        <div class="col-12">
                            <div class="alert alert-warning">⚠️ نوع الحقل غير مدعوم: ${field.type}</div>
                        </div>
                    `;
            }
        });
        
        $('#memoFormFields').html(`<div class="row g-3">${html}</div>`);
        
        // ===== تحميل المشاريع =====
        $('.project-select').each(function() {
            loadProjectsSelect($(this));
        });
        
        // ===== تحميل الأقسام =====
        $('.department-select').each(function() {
            loadDepartmentsSelect($(this));
        });
        
        // ===== تحميل الشيفتات =====
        $('.shift-select').each(function() {
            loadShiftsSelect($(this));
        });
        
        // ===== معالجة النقل =====
        if (type === 'transfer') {
            $('.transfer-department-fields').hide();
            $('.transfer-project-fields').hide();
            
            $('select[name="data[transfer_type]"]').on('change', function() {
                const val = $(this).val();
                $('.transfer-department-fields').hide();
                $('.transfer-project-fields').hide();
                
                if (val === 'department') {
                    $('.transfer-department-fields').show();
                } else if (val === 'project') {
                    $('.transfer-project-fields').show();
                }
            }).trigger('change');
        }
        
        // ===== معالجة الخصم =====
        if (type === 'deduction') {
            $('select[name="data[deduction_type]"]').on('change', function() {
                const val = $(this).val();
                const $amountField = $('.field-amount').closest('.col-md-6');
                const $percentageField = $('.field-percentage').closest('.col-md-6');
                const $amountInput = $('.field-amount');
                const $percentageInput = $('.field-percentage');
                
                $amountInput.val('');
                $percentageInput.val('');
                $amountInput.removeClass('is-invalid');
                $amountInput.next('.invalid-feedback').remove();
                $percentageInput.removeClass('is-invalid');
                $percentageInput.next('.invalid-feedback').remove();
                
                if (val === 'amount' || val === 'salary_deduction') {
                    $amountField.show();
                    $percentageField.show();
                    $amountInput.prop('readonly', false);
                    $percentageInput.prop('readonly', true);
                    $percentageInput.attr('placeholder', 'سيتم حسابها تلقائياً');
                } else if (val === 'half_day' || val === 'one_day' || val === 'two_days' || val === 'three_days') {
                    $amountField.show(); 
                    $percentageField.show();
                    $amountInput.prop('readonly', true);
                    $percentageInput.prop('readonly', true);
                    $percentageInput.attr('placeholder', 'تم الحساب تلقائياً');
                    calculateDeductionByType(val);
                }
            }).trigger('change');
            
            $('input[name="data[amount]"]').on('input', function() {
                const amount = parseFloat($(this).val()) || 0;
                const salary = currentEmployee ? currentEmployee.salary : 0;
                
                if (salary > 0 && amount > 0) {
                    const percentage = (amount / salary) * 100;
                    $('input[name="data[percentage]"]').val(percentage.toFixed(2));
                    
                    if (amount >= salary) {
                        $(this).addClass('is-invalid');
                        $(this).next('.invalid-feedback').remove();
                        $('<div class="invalid-feedback">⚠️ قيمة الخصم (' + amount.toFixed(2) + ' د.ل) يجب أن تكون أقل من الراتب (' + salary.toFixed(2) + ' د.ل)</div>')
                            .insertAfter(this);
                    } else {
                        $(this).removeClass('is-invalid');
                        $(this).next('.invalid-feedback').remove();
                    }
                } else {
                    $('input[name="data[percentage]"]').val('');
                }
            });
        }
        
        // ===== حساب أيام الإجازة =====
        if (type === 'leave') {
            $('#memoFormFields input[name="data[start_date]"], #memoFormFields input[name="data[end_date]"]').on('change', calculateLeaveDays);
        }
        
        // ===== معالجة الإضافة (أيام/ساعات) =====
        if (type === 'overtime') {
            // إخفاء/إظهار الحقول حسب نوع الإضافة
            const $daysField = $('.overtime-days-field').closest('.col-md-6');
            const $hoursField = $('.overtime-hours-field').closest('.col-md-6');
            const $hoursTypeField = $('.overtime-hours-type-field').closest('.col-md-6');
            const $totalAmount = $('input[name="data[total_amount]"]');
            const $dailyRate = $('input[name="data[daily_rate]"]');
            const $hourlyRate = $('input[name="data[hourly_rate]"]');
            const $hoursInput = $('input[name="data[hours]"]');
            const $hoursTypeSelect = $('select[name="data[hours_type]"]');
            
            // إخفاء جميع الحقول مؤقتاً
            $daysField.hide();
            $hoursField.hide();
            $hoursTypeField.hide();
            $dailyRate.closest('.col-md-6').hide();
            $hourlyRate.closest('.col-md-6').hide();
            
            // عند تغيير نوع الإضافة
            $('input[name="data[overtime_type]"]').on('change', function() {
                const val = $(this).val();
                overtimeType = val;
                if (val === 'days') {
                    $daysField.show();
                    $hoursField.hide();
                    $hoursTypeField.hide();
                    $hoursInput.val('');
                    $dailyRate.closest('.col-md-6').show();
                    $hourlyRate.closest('.col-md-6').hide();
                    updateOvertimeTotal('days');
                } else if (val === 'hours') {
                    $hoursField.show();
                    $hoursTypeField.show();
                    $daysField.hide();
                    $daysField.find('input').val('');
                    $dailyRate.closest('.col-md-6').hide();
                    $hourlyRate.closest('.col-md-6').show();
                    updateOvertimeTotal('hours');
                }
                updateOvertimeTitle();
            });
            
            // عند تغيير نوع الساعة
            $hoursTypeSelect.on('change', function() {
                updateOvertimeTotal('hours');
            });
            
            // التحقق من صحة القيم
            $('input[name="data[days]"]').on('input', function() {
                const val = parseFloat($(this).val()) || 0;
                if (val > 30) {
                    $(this).addClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                    $('<div class="invalid-feedback">⚠️ الحد الأقصى للأيام الإضافية هو 30 يوم</div>')
                        .insertAfter(this);
                    $('input[name="data[total_amount]"]').val('');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                    updateOvertimeTotal('days');
                }
            });
            
            $('input[name="data[hours]"]').on('input', function() {
                const val = parseFloat($(this).val()) || 0;
                if (val > 100) {
                    $(this).addClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                    $('<div class="invalid-feedback">⚠️ الحد الأقصى للساعات الإضافية هو 100 ساعة</div>')
                        .insertAfter(this);
                    $('input[name="data[total_amount]"]').val('');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                    updateOvertimeTotal('hours');
                }
            });
            
            // دالة حساب الإجمالي
            function updateOvertimeTotal(type) {
                const salary = parseFloat($('input[name="data[salary]"]').val()) || 0;
                const dailyRate = salary > 0 ? (salary / 30) : 0;
                const hourlyRate = dailyRate > 0 ? (dailyRate / 8) : 0;
                
                $dailyRate.val(dailyRate.toFixed(2));
                $hourlyRate.val(hourlyRate.toFixed(2));
                
                let total = 0;
                if (type === 'days') {
                    const days = parseFloat($('input[name="data[days]"]').val()) || 0;
                    if (days > 0 && days <= 30) {
                        total = dailyRate * days;
                    }
                } else if (type === 'hours') {
                    const hours = parseFloat($('input[name="data[hours]"]').val()) || 0;
                    const hoursType = parseFloat($('select[name="data[hours_type]"]').val()) || 1;
                    if (hours > 0 && hours <= 100) {
                        total = (hourlyRate * hours) * hoursType;
                    }
                }
                $totalAmount.val(total.toFixed(2));
            }
            
            // تفعيل الزر الافتراضي
            const $selectedRadio = $('input[name="data[overtime_type]"]:checked');
            if ($selectedRadio.length) {
                $selectedRadio.trigger('change');
            } else {
                $('input[name="data[overtime_type]"][value="days"]').prop('checked', true).trigger('change');
            }
        }
    }

    // ===== تحميل المشاريع =====
    function loadProjectsSelect($select) {
        $.get('{{ route("memos.api.projects") }}')
            .done(function(response) {
                if (response.success) {
                    let options = '<option value="">-- اختر المشروع --</option>';
                    response.projects.forEach(project => {
                        options += `<option value="${project.id}">${project.name}</option>`;
                    });
                    $select.html(options);
                }
            })
            .fail(function() {
                $select.html('<option value="">⚠️ خطأ في تحميل المشاريع</option>');
            });
    }

    // ===== تحميل الأقسام =====
    function loadDepartmentsSelect($select) {
        $.get('{{ route("memos.api.departments") }}')
            .done(function(response) {
                if (response.success) {
                    let options = '<option value="">-- اختر القسم --</option>';
                    response.departments.forEach(dept => {
                        options += `<option value="${dept.id}">${dept.name}</option>`;
                    });
                    $select.html(options);
                }
            })
            .fail(function() {
                $select.html('<option value="">⚠️ خطأ في تحميل الأقسام</option>');
            });
    }

    // ===== حساب الخصم حسب النوع =====
    function calculateDeductionByType(type) {
        const salary = currentEmployee ? currentEmployee.salary : 0;
        let amount = 0;
        
        if (salary === 0) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ تنبيه',
                text: 'الموظف ليس لديه راتب مسجل، لا يمكن حساب الخصم',
                confirmButtonText: 'حسنًا'
            });
            return;
        }
        
        if (type === 'half_day') {
            amount = salary / 30 / 2;
        } else if (type === 'one_day') {
            amount = salary / 30;
        } else if (type === 'two_days') {
            amount = (salary / 30) * 2;
        } else if (type === 'three_days') {
            amount = (salary / 30) * 3;
        }
        
        if (salary > 0 && amount > 0) {
            const percentage = (amount / salary) * 100;
            $('input[name="data[amount]"]').val(amount.toFixed(2));
            $('input[name="data[percentage]"]').val(percentage.toFixed(2));
            
            if (amount >= salary) {
                $('.field-percentage').addClass('is-invalid');
                $('.field-percentage').next('.invalid-feedback').remove();
                $('<div class="invalid-feedback">⚠️ قيمة الخصم (' + amount.toFixed(2) + ' د.ل) يجب أن تكون أقل من الراتب (' + salary.toFixed(2) + ' د.ل)</div>')
                    .insertAfter('.field-percentage');
            } else {
                $('.field-percentage').removeClass('is-invalid');
                $('.field-percentage').next('.invalid-feedback').remove();
            }
        }
    }

    // ===== الحصول على حقول النموذج حسب النوع =====
    function getFieldsForType(type) {
        const fieldsMap = {
            'salary_increase': [
                { name: 'current_salary', label: 'الراتب الحالي', type: 'number', readonly: true, col: 6, suffix: 'د.ل' },
                { name: 'requested_salary', label: 'الراتب المطلوب', type: 'number', required: true, col: 6, suffix: 'د.ل' },
                { name: 'reason', label: 'سبب الطلب', type: 'textarea', required: true, placeholder: 'اكتب سبب طلب زيادة الراتب...' },
                { name: 'effective_date', label: 'تاريخ التفعيل', type: 'date', required: true, col: 6 },
            ],
            
            'deduction': [
                { 
                    name: 'deduction_type', 
                    label: 'نوع الخصم', 
                    type: 'select', 
                    required: true, 
                    options: {
                        'amount': '💰 مبلغ ثابت',
                        'half_day': '📅 نصف يوم',
                        'one_day': '📅 يوم كامل',
                        'two_days': '📅 يومين',
                        'three_days': '📅 ثلاثة أيام',
                    }, 
                    col: 6 
                },
                { 
                    name: 'amount', 
                    label: 'المبلغ (د.ل)', 
                    type: 'number', 
                    col: 6,
                    placeholder: 'أدخل المبلغ',
                    class: 'field-amount'
                },
                { 
                    name: 'percentage', 
                    label: 'نسبة الخصم (%)', 
                    type: 'number', 
                    readonly: true,
                    col: 6,
                    placeholder: 'سيتم حسابها تلقائياً',
                    class: 'field-percentage'
                },
                { name: 'reason', label: 'سبب الخصم', type: 'textarea', required: true, placeholder: 'اكتب سبب الخصم...' },
                { name: 'deduction_date', label: 'تاريخ الخصم', type: 'date', required: true, col: 6 },
            ],
            
            'termination': [
                { 
                    name: 'termination_type', 
                    label: 'نوع الإنهاء', 
                    type: 'select', 
                    required: true, 
                    options: {
                        'resignation': '📝 استقالة',
                        'termination': '⚖️ إنهاء تعاقد',
                    }, 
                    col: 6 
                },
                { name: 'last_working_date', label: 'آخر يوم عمل', type: 'date', required: true, col: 6 },
                { name: 'termination_reason', label: 'سبب الإنهاء', type: 'textarea', required: true, placeholder: 'اكتب سبب الإنهاء...' },
            ],
            
            'bonus': [
                { 
                    name: 'bonus_type', 
                    label: 'نوع المكافأة', 
                    type: 'select', 
                    required: true, 
                    options: {
                        'performance': '🏆 مكافأة أداء',
                        'special': '🎁 مكافأة خاصة',
                    }, 
                    col: 6 
                },
                { name: 'amount', label: 'المبلغ', type: 'number', required: true, col: 6 },
                { name: 'reason', label: 'سبب المكافأة', type: 'textarea', required: true, placeholder: 'اكتب سبب المكافأة...' },
                { name: 'bonus_date', label: 'تاريخ المكافأة', type: 'date', required: true, col: 6 },
            ],
            
            'leave': [
                { 
                    name: 'leave_type', 
                    label: 'نوع الإجازة', 
                    type: 'select', 
                    required: true, 
                    options: {
                        'annual': 'إجازة سنوية',
                        'sick': 'إجازة مرضية',
                        'emergency': 'إجازة طارئة',
                        'maternity': 'إجازة أمومة',
                        'unpaid': 'إجازة بدون راتب',
                    }, 
                    col: 6 
                },
                { name: 'start_date', label: 'تاريخ البداية', type: 'date', required: true, col: 3 },
                { name: 'end_date', label: 'تاريخ النهاية', type: 'date', required: true, col: 3 },
                { name: 'total_days', label: 'عدد الأيام', type: 'number', readonly: true, col: 4 },
                { name: 'leave_reason', label: 'سبب الإجازة', type: 'textarea', required: true, placeholder: 'اكتب سبب الإجازة...' },
            ],
            
            'transfer': [
                { 
                    name: 'transfer_type', 
                    label: 'نوع النقل', 
                    type: 'select', 
                    required: true, 
                    options: {
                        'department': '🏢 نقل قسم',
                        'project': '📁 نقل مشروع',
                    }, 
                    col: 6 
                },
                { 
                    name: 'from_department_name', 
                    label: 'القسم الحالي', 
                    type: 'text', 
                    readonly: true, 
                    col: 6,
                    class: 'transfer-department-fields'
                },
                { 
                    name: 'to_department_id', 
                    label: 'القسم الجديد', 
                    type: 'department_select', 
                    col: 6,
                    class: 'transfer-department-fields'
                },
                { 
                    name: 'from_project_name', 
                    label: 'المشروع الحالي', 
                    type: 'text', 
                    readonly: true, 
                    col: 6,
                    class: 'transfer-project-fields'
                },
                { 
                    name: 'to_project_id', 
                    label: 'المشروع الجديد', 
                    type: 'project_select', 
                    col: 6,
                    class: 'transfer-project-fields'
                },
                { name: 'transfer_reason', label: 'سبب النقل', type: 'textarea', required: true, placeholder: 'اكتب سبب النقل...' },
                { name: 'effective_date', label: 'تاريخ التفعيل', type: 'date', required: true, col: 6 },
            ],
            
            'return_to_work': [
                { 
                    name: 'return_date', 
                    label: '📅 تاريخ العودة للعمل', 
                    type: 'date', 
                    required: true, 
                    col: 6 
                },
                { 
                    name: 'old_salary', 
                    label: '💰 الراتب القديم', 
                    type: 'number', 
                    readonly: true,
                    col: 6,
                    suffix: 'د.ل (غير قابل للتعديل)'
                },
                { 
                    name: 'new_salary', 
                    label: '💰 الراتب الجديد بعد العودة', 
                    type: 'number', 
                    required: true, 
                    col: 6,
                    placeholder: 'أدخل الراتب الجديد',
                    suffix: 'د.ل'
                },
                { 
                    name: 'return_reason', 
                    label: '📝 سبب العودة للعمل', 
                    type: 'textarea', 
                    required: true, 
                    placeholder: 'اكتب سبب العودة للعمل...' 
                },
                { 
                    name: 'employee_status', 
                    label: '📊 حالة الموظف الحالية', 
                    type: 'text', 
                    readonly: true, 
                    col: 6,
                    suffix: '(غير نشط - سيتم تفعيله بعد العودة)'
                },
            ],
            
            'change_shift': [
                { 
                    name: 'current_shift', 
                    label: '🕐 الشيفت الحالي', 
                    type: 'text', 
                    readonly: true, 
                    col: 6,
                    suffix: 'شيفت الموظف الحالي (غير قابل للتعديل)'
                },
                { 
                    name: 'new_shift', 
                    label: '🕐 الشيفت الجديد', 
                    type: 'shift_select',
                    required: true, 
                    col: 6,
                },
                { 
                    name: 'shift_reason', 
                    label: '📝 سبب تغيير الشيفت', 
                    type: 'textarea', 
                    required: true, 
                    placeholder: 'اكتب سبب تغيير الشيفت...' 
                },
                { 
                    name: 'effective_date', 
                    label: '📅 تاريخ التفعيل', 
                    type: 'date', 
                    required: true, 
                    col: 6,
                },
            ],

            // ✅ النوع الجديد: إضافة أيام/ساعات
            'overtime': [
                { 
                    name: 'salary', 
                    label: '💰 الراتب الأساسي', 
                    type: 'number', 
                    readonly: true, 
                    col: 6,
                    suffix: 'د.ل (غير قابل للتعديل)'
                },
                { 
                    name: 'overtime_type', 
                    label: '📌 نوع الإضافة', 
                    type: 'radio', 
                    required: true, 
                    options: {
                        'days': '📅 أيام إضافية',
                        'hours': '🕐 ساعات إضافية',
                    }, 
                    col: 12 
                },
                { 
                    name: 'days', 
                    label: '📅 عدد الأيام الإضافية', 
                    type: 'number', 
                    col: 6,
                    placeholder: 'أدخل عدد الأيام (حد أقصى 30)',
                    class: 'overtime-days-field',
                    min: 1,
                    max: 30
                },
                { 
                    name: 'hours', 
                    label: '🕐 عدد الساعات الإضافية', 
                    type: 'number', 
                    col: 6,
                    placeholder: 'أدخل عدد الساعات (حد أقصى 100)',
                    class: 'overtime-hours-field',
                    min: 1,
                    max: 100
                },
                { 
                    name: 'hours_type', 
                    label: '🕐 نوع الساعة', 
                    type: 'select',
                    required: true,
                    options: {
                        '1': '١ ساعة',
                        '1.5': '١ ساعة ونصف',
                        '2': '٢ ساعة',
                    },
                    col: 6,
                    class: 'overtime-hours-type-field'
                },
                { 
                    name: 'daily_rate', 
                    label: '📊 قيمة اليوم الواحد', 
                    type: 'number', 
                    readonly: true, 
                    col: 6,
                    suffix: 'د.ل'
                },
                { 
                    name: 'hourly_rate', 
                    label: '📊 قيمة الساعة', 
                    type: 'number', 
                    readonly: true, 
                    col: 6,
                    suffix: 'د.ل'
                },
                { 
                    name: 'total_amount', 
                    label: '💰 إجمالي قيمة الإضافة', 
                    type: 'number', 
                    readonly: true, 
                    col: 6,
                    suffix: 'د.ل (سيتم حسابها تلقائياً)'
                },
                { 
                    name: 'overtime_reason', 
                    label: '📝 سبب الإضافة', 
                    type: 'textarea', 
                    required: true, 
                    placeholder: 'اكتب سبب إضافة الأيام/الساعات...' 
                },
                { 
                    name: 'effective_date', 
                    label: '📅 تاريخ الإضافة', 
                    type: 'date', 
                    required: true, 
                    col: 6,
                },
            ],
        };
        return fieldsMap[type] || [];
    }

    // ===== حساب أيام الإجازة =====
    function calculateLeaveDays() {
        const startDate = $('input[name="data[start_date]"]').val();
        const endDate = $('input[name="data[end_date]"]').val();
        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            const diffTime = end.getTime() - start.getTime();
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            if (diffDays > 0) {
                $('input[name="data[total_days]"]').val(diffDays);
            }
        }
    }

    // ===== إرسال النموذج =====
    $('#memoForm').submit(function(e) {
        e.preventDefault();
        
        const employeeId = employeeTomSelect.getValue();
        if (!employeeId) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ تنبيه',
                text: 'الرجاء اختيار الموظف',
                confirmButtonText: 'حسنًا'
            });
            return;
        }
        
        const memoType = $('#memoType').val();
        if (!memoType) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ تنبيه',
                text: 'الرجاء اختيار نوع المذكرة',
                confirmButtonText: 'حسنًا'
            });
            return;
        }
        
        // ===== تحقق إضافي =====
        if (memoType === 'return_to_work' && currentEmployee && currentEmployee.is_active) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ تنبيه',
                text: 'الموظف لا يزال نشطاً، لا يمكن طلب العودة للعمل.',
                confirmButtonText: 'حسنًا'
            });
            return;
        }
        
        if (memoType !== 'return_to_work' && currentEmployee && !currentEmployee.is_active) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ تنبيه',
                text: 'الموظف غير نشط، يمكن فقط طلب "العودة للعمل" لهذا الموظف.',
                confirmButtonText: 'حسنًا'
            });
            return;
        }
        
        const formData = new FormData(this);
        const projectId = (projectTomSelect && projectTomSelect.getValue()) || $('#projectSelect').val() || '';
        const dataFields = {};
        formData.forEach(function (value, key) {
            const match = key.match(/^data\[(.+)\]$/);
            if (match) {
                dataFields[match[1]] = value;
            }
        });

        const payload = {
            employee_id: employeeId,
            project_id: projectId,
            memo_type: memoType,
            title: $('#memoTitle').val() || '',
            notes: $('#memoForm [name="notes"]').val() || '',
            data: dataFields
        };

        function encodeMemoBundle(obj) {
            const json = JSON.stringify(obj);
            const bytes = new TextEncoder().encode(json);
            let binary = '';
            bytes.forEach(function (b) { binary += String.fromCharCode(b); });
            return btoa(binary);
        }
        
        $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> جاري الحفظ...');
        
        $.ajax({
            url: '{{ route("memos.save-entry") }}',
            method: 'POST',
            data: {
                _token: $('input[name="_token"]').val(),
                bundle: encodeMemoBundle(payload)
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val()
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '✅ تم الحفظ بنجاح',
                        text: response.message,
                        confirmButtonText: 'عرض المذكرة',
                        showCancelButton: true,
                        cancelButtonText: 'إنشاء أخرى',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '{{ route("memos.index") }}';
                        } else {
                            resetForm();
                        }
                    });
                }
            },
            error: function(xhr) {
                let errorMessage = 'تعذر حفظ المذكرة. حدّث الصفحة ثم حاول مرة أخرى.';
                const payload = xhr.responseJSON || {};
                if (payload.message) {
                    errorMessage = payload.message;
                } else if (payload.error) {
                    errorMessage = payload.error;
                } else if (payload.errors) {
                    errorMessage = Object.values(payload.errors).flat().join('\n');
                } else if (xhr.status === 401 || xhr.status === 419) {
                    errorMessage = 'انتهت صلاحية الجلسة. حدّث الصفحة ثم سجّل الدخول وأعد الحفظ.';
                } else if (xhr.status === 422) {
                    errorMessage = 'بعض الحقول ناقصة أو غير صحيحة. راجع البيانات ثم أعد الحفظ.';
                } else if (xhr.status === 403) {
                    errorMessage = 'تعذر حفظ المذكرة حالياً. حدّث الصفحة ثم حاول مرة أخرى.';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'تعذر الحفظ',
                    text: errorMessage,
                    confirmButtonText: 'حسنًا',
                });
                $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i> حفظ المذكرة');
            }
        });
    });

    // ===== إعادة تعيين النموذج =====
    window.resetForm = function() {
        $('#memoForm')[0].reset();
        $('#memoType').val('');
        $('#memoFormContainer').hide();
        $('#memoFormFields').empty();
        $('#submitBtn').prop('disabled', true);
        $('#submitSection').hide();
        $('#notesSection').hide();
        $('#titleSection').hide();
        $('#projectEmployeeSection').hide();
        $('#employeeStatusWarning').hide();
        $('.memo-type-btn').removeClass('active btn-primary').each(function() {
            $(this).addClass('btn-outline-' + $(this).data('color'));
        });
        
        employeeTomSelect.clear();
        employeeTomSelect.disable();
        employeeTomSelect.clearOptions();
        employeeTomSelect.addOption({ value: '', text: '-- اختر المشروع أولاً --' });
        
        projectTomSelect.clear();
        projectTomSelect.disable();
        
        $('#memoTitle').val('');
        currentEmployee = null;
        selectedMemoType = null;
        overtimeType = 'days';
    };
});
</script>
@endsection