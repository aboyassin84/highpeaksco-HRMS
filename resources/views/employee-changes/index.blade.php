@extends('layouts.app')

@section('title', 'إدارة التغييرات - الموظفين')

@section('content')
<style>
    /* تنسيقات عامة */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --danger-gradient: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        --warning-gradient: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%);
    }
    
    .change-tab {
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 16px;
        margin-bottom: 10px;
        border: 1px solid #e9ecef;
        background: white;
    }
    .change-tab:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
        border-color: #667eea;
    }
    .change-tab.active {
        background: var(--primary-gradient);
        color: white;
        border: none;
        box-shadow: 0 8px 20px rgba(102,126,234,0.4);
    }
    .change-tab.active i, .change-tab.active h6, .change-tab.active small {
        color: white !important;
    }
    
    /* تنسيق بطاقات الموظفين */
    .employee-card {
        cursor: pointer;
        transition: all 0.25s ease;
        border-radius: 12px;
        border-right: 3px solid transparent;
        margin-bottom: 2px;
    }
    .employee-card:hover {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        transform: translateX(-4px);
        border-right-color: #667eea;
    }
    .employee-card.selected {
        background: var(--primary-gradient);
        color: white;
        border-right-color: #ffd700;
    }
    .employee-card.selected .text-muted,
    .employee-card.selected .small,
    .employee-card.selected .employee-info-row {
        color: #e0e0e0 !important;
    }
    .employee-card.selected .badge {
        background-color: white !important;
        color: #667eea !important;
    }
    
    /* قائمة الموظفين */
    #employeesList {
        max-height: 550px;
        overflow-y: auto;
    }
    .search-box {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
        padding: 12px;
        border-bottom: 1px solid #e9ecef;
    }
    .employee-info-row {
        font-size: 0.75rem;
        line-height: 1.5;
    }
    
    /* مؤشر التحميل */
    .loading-spinner {
        display: none;
        text-align: center;
        padding: 50px;
    }
    
    /* تنسيق العهد */
    .assets-list-container {
        max-height: 400px;
        overflow-y: auto;
        text-align: right;
    }
    .asset-item {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 10px;
        border-right: 4px solid;
        transition: all 0.2s;
    }
    .asset-item.device { border-right-color: #2196f3; }
    .asset-item.vehicle { border-right-color: #4caf50; }
    .asset-item.sim_card { border-right-color: #ff9800; }
    .asset-item.census_card { border-right-color: #9c27b0; }
    .asset-item:hover {
        transform: translateX(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .term-assets-swal {
        width: min(520px, calc(100vw - 24px)) !important;
        padding: 0 !important;
        border-radius: 22px !important;
        overflow: hidden;
        direction: rtl;
        font-family: 'Cairo', 'Tajawal', sans-serif;
        box-shadow: 0 28px 80px rgba(10, 47, 82, 0.28) !important;
    }
    .term-assets-swal .swal2-html-container {
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible;
        text-align: right;
    }
    .term-assets-swal .swal2-actions {
        margin: 0 !important;
        padding: 14px 18px 18px;
        width: 100%;
        gap: 10px;
        background: #fff;
        border-top: 1px solid #e8eef5;
    }
    .term-assets-swal .swal2-styled {
        margin: 0 !important;
        flex: 1;
        min-height: 44px;
        border-radius: 12px !important;
        font-weight: 800;
        font-size: 15px;
    }
    .term-assets-btn-ok {
        background: #fff !important;
        color: #b91c1c !important;
        border: 1.5px solid #fecaca !important;
        box-shadow: none !important;
        order: 2;
    }
    .term-assets-btn-send {
        background: linear-gradient(135deg, #0a2f52, #1d4e89) !important;
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(10, 47, 82, 0.28) !important;
        order: 1;
    }
    .term-sheet { background: #f4f7fb; }
    .term-sheet-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 18px 16px;
        background: linear-gradient(135deg, #0a2f52 0%, #163a72 55%, #1d4e89 100%);
        color: #fff;
        text-align: right;
    }
    .term-sheet-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        flex: none;
        background: linear-gradient(180deg, #f5d78a, #d4a856);
        color: #1a1406;
        font-size: 18px;
    }
    .term-sheet-head h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.35;
    }
    .term-sheet-head p {
        margin: 4px 0 0;
        font-size: 13px;
        color: rgba(255,255,255,.78);
        line-height: 1.5;
    }
    .term-sheet-body {
        padding: 16px 18px 8px;
        max-height: min(52vh, 420px);
        overflow-y: auto;
        overflow-x: hidden;
    }
    .term-asset-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: #fff;
        border: 1px solid #e6edf5;
        border-right: 4px solid #38bdf8;
        border-radius: 14px;
        padding: 12px 14px;
        margin-bottom: 10px;
        text-align: right;
    }
    .term-asset-card.is-device { border-right-color: #38bdf8; }
    .term-asset-card.is-vehicle { border-right-color: #4ade80; }
    .term-asset-card.is-sim_card { border-right-color: #fb923c; }
    .term-asset-ico {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        flex: none;
        background: #eef6ff;
        color: #0a2f52;
    }
    .term-asset-copy { flex: 1; min-width: 0; }
    .term-asset-copy strong {
        display: block;
        font-size: 14px;
        color: #0f294d;
    }
    .term-asset-copy span {
        display: block;
        margin-top: 3px;
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.55;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .term-asset-badge {
        flex: none;
        background: #fee2e2;
        color: #b91c1c;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 800;
    }
    .term-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin: 4px 0 12px;
    }
    .term-stat {
        background: #fff;
        border: 1px solid #e6edf5;
        border-radius: 12px;
        padding: 10px 6px;
        text-align: center;
    }
    .term-stat b {
        display: block;
        font-size: 20px;
        color: #0a2f52;
        line-height: 1.1;
    }
    .term-stat small {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .term-stat.is-on { border-color: #f5d78a; background: #fffbeb; }
    .term-hint {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        border-radius: 14px;
        padding: 12px 14px;
        font-size: 13px;
        line-height: 1.65;
        text-align: right;
        overflow-wrap: anywhere;
    }
    .term-hint i { margin-top: 3px; flex: none; }
    .term-hint.is-send { background: #eef6ff; color: #0f294d; border: 1px solid #cfe3f8; }
    .term-hint.is-wait { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    
    /* أزرار */
    .btn-gradient {
        background: var(--primary-gradient);
        border: none;
        transition: all 0.3s;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102,126,234,0.4);
    }
    
    /* أنيميشن */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .fade-in-up {
        animation: fadeInUp 0.4s ease-out;
    }
    
    /* تحسينات إضافية */
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
    }
    
    /* تنسيق زر التاريخ */
    .history-btn {
        transition: all 0.3s ease;
    }
    .history-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    /* تنسيقات التحذير */
    .date-warning {
        background: #fff3cd;
        border: 1px solid #ffecb5;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.85rem;
    }
    .date-warning i {
        color: #856404;
    }
    .date-info {
        background: #d1ecf1;
        border: 1px solid #bee5eb;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.85rem;
    }
    .date-info i {
        color: #0c5460;
    }
    .date-valid {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.85rem;
    }
    .date-valid i {
        color: #155724;
    }
    .date-error {
        color: #dc3545;
        font-size: 0.8rem;
        margin-top: 5px;
        display: none;
    }
    
    /* تنسيق حقل التاريخ */
    .date-input-wrapper {
        position: relative;
    }
    .date-input-wrapper .form-control {
        padding-right: 40px;
    }
    .date-input-wrapper .calendar-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }
    .date-help-text {
        font-size: 0.8rem;
        margin-top: 5px;
    }
    
    /* تنسيق معلومات التاريخ المسموح */
    .allowed-dates-info {
        background: #e8f5e9;
        border: 1px solid #c8e6c9;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.85rem;
        text-align: center;
    }
    .allowed-dates-info i {
        color: #2e7d32;
    }

    /* تنبيه آخر تغيير */
    .last-change-alert {
        background: #fff3cd;
        border: 2px solid #ffc107;
        border-radius: 10px;
        padding: 12px 16px;
        margin-top: 10px;
        display: none;
        font-size: 0.9rem;
    }
    .last-change-alert i {
        color: #856404;
    }
    .last-change-alert .highlight-date {
        font-weight: bold;
        color: #d39e00;
        font-size: 1.1rem;
    }
    .last-change-alert .warning-icon {
        font-size: 1.5rem;
        margin-left: 10px;
    }
    /* ====== تنسيق الراتب المخفي (Blur + Dots) ====== */
.salary-blurred {
    filter: blur(4px);
    -webkit-filter: blur(4px);
    -moz-filter: blur(4px);
    -o-filter: blur(4px);
    -ms-filter: blur(4px);
    display: inline-block;
    font-weight: bold;
    font-size: 16px;
    letter-spacing: 2px;
    color: #6c757d;
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    cursor: not-allowed;
    animation: blurPulse 3s ease-in-out infinite;
}

@keyframes blurPulse {
    0% { filter: blur(3px); opacity: 0.8; }
    50% { filter: blur(6px); opacity: 1; letter-spacing: 3px; }
    100% { filter: blur(3px); opacity: 0.8; }
}

.salary-blurred:hover {
    filter: blur(8px) !important;
    -webkit-filter: blur(8px) !important;
    transition: filter 0.3s ease;
}

/* ====== أيقونة القفل للراتب المخفي ====== */
.salary-hidden-lock {
    color: #dc3545;
    font-size: 0.85rem;
    margin-right: 3px;
}
</style>

<div class="container py-4">
    <div class="card shadow-xl border-0 rounded-4 overflow-hidden">
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div style="width: 100px;"></div>
                <div>
                    <h3 class="mb-0 fw-bold">
                        <i class="fas fa-exchange-alt me-2"></i>
                        لوحة التحكم - التغييرات الوظيفية
                    </h3>
                    <p class="mb-0 mt-2 opacity-75 small">
                        <i class="fas fa-asterisk fa-xs text-warning"></i>
                        إدارة الرواتب - النقل بين المشاريع والأقسام - تغيير المسميات - إنهاء الخدمة والعودة للعمل
                    </p>
                </div>
                <div>
                    <a href="{{ route('employee-changes.history') }}" class="btn btn-light rounded-pill history-btn px-3 py-2" target="_blank">
                        <i class="fas fa-history me-2 text-primary"></i>
                        <span class="fw-bold">📋 سجل التغييرات</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4" style="background: #f8fafc;">
            
            <!-- خطوة 1: اختيار المشروع -->
            <div class="row mb-4 fade-in-up">
                <div class="col-md-6 mx-auto">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-building me-2 text-primary"></i>
                                📍 اختر المشروع
                            </label>
                            <select id="projectSelect" class="form-select form-select rounded-3 border-primary">
                                <option value="">-- اختر المشروع --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- خطوة 2: اختيار نوع التغيير -->
            <div class="row mb-4" id="tabsContainer" style="display: none;">
                <div class="col-12">
                    <h6 class="mb-3 fw-bold">
                        <i class="fas fa-tasks me-2 text-primary"></i>
                        🎯 اختر نوع التغيير:
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-2 col-6">
                            <div class="change-tab card text-center p-3 shadow-sm" data-tab="salary">
                                <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                                <h6 class="mb-0 fw-bold">تغيير الراتب</h6>
                                <small class="text-muted">تعديل الراتب</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="change-tab card text-center p-3 shadow-sm" data-tab="project">
                                <i class="fas fa-building fa-2x mb-2"></i>
                                <h6 class="mb-0 fw-bold">تغيير المشروع</h6>
                                <small class="text-muted">نقل موقع</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="change-tab card text-center p-3 shadow-sm" data-tab="department">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <h6 class="mb-0 fw-bold">تغيير القسم</h6>
                                <small class="text-muted">نقل إداري</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="change-tab card text-center p-3 shadow-sm" data-tab="jobtitle">
                                <i class="fas fa-briefcase fa-2x mb-2"></i>
                                <h6 class="mb-0 fw-bold">المسمى الوظيفي</h6>
                                <small class="text-muted">ترقية - تعديل</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="change-tab card text-center p-3 shadow-sm" data-tab="terminate">
                                <i class="fas fa-user-slash fa-2x mb-2"></i>
                                <h6 class="mb-0 fw-bold">إنهاء الخدمة</h6>
                                <small class="text-muted">فصل - استقالة</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="change-tab card text-center p-3 shadow-sm" data-tab="return">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <h6 class="mb-0 fw-bold">العودة للعمل</h6>
                                <small class="text-muted">إعادة تعيين</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- خطوة 3: قائمة الموظفين والنموذج -->
            <div id="contentArea" style="display: none;">
                <div class="loading-spinner" id="loadingSpinner">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-3 text-muted">جاري تحميل بيانات الموظفين...</p>
                </div>
                
                <div id="employeesSection" style="display: none;">
                    <div class="row g-4">
                        <!-- قائمة الموظفين -->
                        <div class="col-lg-5">
                            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                                <div class="card-header bg-white py-3 border-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 fw-bold">
                                            <i class="fas fa-users me-2 text-primary"></i>
                                            📋 قائمة الموظفين
                                        </h6>
                                        <span id="employeesCount" class="badge bg-primary rounded-pill px-3 py-2">0</span>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="search-box">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="fas fa-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchEmployee" class="form-control border-start-0" 
                                                   placeholder="🔍 بحث بالاسم أو الرقم الوظيفي...">
                                            <button type="button" id="clearSearchBtn" class="btn btn-outline-secondary border-start-0" style="display: none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="employeesList" class="list-group list-group-flush">
                                        <!-- سيتم تعبئتها -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- نموذج التغيير -->
                        <div class="col-lg-7">
                            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-bold" id="formTitle">
                                        <i class="fas fa-edit me-2 text-primary"></i>
                                        ✏️ تنفيذ التغيير
                                    </h6>
                                    <div id="historyBtnContainer" style="display: none;">
                                        <button type="button" id="viewHistoryBtn" class="btn btn-sm btn-outline-info rounded-pill">
                                            <i class="fas fa-history me-1"></i> سجل التغييرات
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-4" id="dynamicForm">
                                    <div class="text-center text-muted py-5">
                                        <i class="fas fa-hand-point-right fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-0">اختر نوع التغيير أولاً</p>
                                        <small class="text-muted">ثم اختر موظفاً من القائمة</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let selectedTab = null;
    let selectedEmployee = null;
    let currentProjectId = null;
    let employeesData = [];
    let currentEmployeeData = null;
    let lastChangeDate = null; // متغير لتخزين آخر تاريخ تغيير للموظف
    let lastChangeType = null; // متغير لتخزين نوع آخر تغيير
    const urlParams = new URLSearchParams(window.location.search);
    let presetEmployeeId = urlParams.get('employee_id');
    const presetProjectId = urlParams.get('project_id');
    const presetTab = urlParams.get('tab');
    
    // الحصول على تاريخ اليوم بشكل صحيح
    const today = new Date();
    const todayDate = today.getFullYear() + '-' + 
                      String(today.getMonth() + 1).padStart(2, '0') + '-' + 
                      String(today.getDate()).padStart(2, '0');
    
    // الحصول على أول يوم من الشهر السابق
    const firstDayPrevMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
    const minDate = firstDayPrevMonth.getFullYear() + '-' + 
                    String(firstDayPrevMonth.getMonth() + 1).padStart(2, '0') + '-' + 
                    String(firstDayPrevMonth.getDate()).padStart(2, '0');
    
    const currentMonth = String(today.getMonth() + 1).padStart(2, '0');
    const currentYear = today.getFullYear();
    const monthNames = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    const currentMonthName = monthNames[today.getMonth()];
    const prevMonthName = monthNames[today.getMonth() - 1] || monthNames[11];
    const prevMonthYear = today.getMonth() === 0 ? today.getFullYear() - 1 : today.getFullYear();
    
    // تغيير المشروع
    $('#projectSelect').on('change', function() {
        currentProjectId = $(this).val();
        if (currentProjectId) {
            $('#tabsContainer').fadeIn(300);
            $('#contentArea').fadeIn(300);
            resetAllSelections();
        } else {
            $('#tabsContainer').hide();
            $('#contentArea').hide();
        }
    });
    
    // اختيار تبويب
    $('.change-tab').on('click', function() {
        $('.change-tab').removeClass('active');
        $(this).addClass('active');
        selectedTab = $(this).data('tab');
        selectedEmployee = null;
        currentEmployeeData = null;
        lastChangeDate = null;
        lastChangeType = null;
        
        // إعادة تعيين حقل البحث عند تغيير التبويب
        $('#searchEmployee').val('');
        $('#clearSearchBtn').hide();
        $('#historyBtnContainer').hide();
        
        $('#dynamicForm').html(`
            <div class="text-center text-muted py-5">
                <i class="fas fa-user-search fa-3x mb-3 opacity-50"></i>
                <p>اختر موظفاً من القائمة لعرض نموذج التغيير</p>
            </div>
        `);
        
        loadEmployeesList();
    });
    
    // إعادة تعيين جميع الاختيارات
    function resetAllSelections() {
        selectedTab = null;
        selectedEmployee = null;
        currentEmployeeData = null;
        lastChangeDate = null;
        lastChangeType = null;
        $('.change-tab').removeClass('active');
        $('#employeesSection').hide();
        $('#searchEmployee').val('');
        $('#clearSearchBtn').hide();
        $('#historyBtnContainer').hide();
        $('#dynamicForm').html(`
            <div class="text-center text-muted py-5">
                <i class="fas fa-hand-point-right fa-3x mb-3 opacity-50"></i>
                <p>اختر نوع التغيير أولاً، ثم اختر موظفاً</p>
            </div>
        `);
    }
    
    // تحميل قائمة الموظفين
    function loadEmployeesList() {
        if (!currentProjectId || !selectedTab) return;
        
        $('#loadingSpinner').fadeIn(200);
        $('#employeesSection').hide();
        
        let url = selectedTab === 'return' 
            ? '{{ route("employee-changes.get-inactive") }}'
            : '{{ route("employee-changes.get-active") }}';
        
        $.ajax({
            url: url,
            type: 'GET',
            data: { project_id: currentProjectId },
            success: function(response) {
                $('#loadingSpinner').hide();
                
                if (response.employees.length === 0) {
                    $('#employeesList').html(`
                        <div class="text-center p-5 text-muted">
                            <i class="fas fa-user-slash fa-3x mb-3 opacity-50"></i>
                            <p>لا يوجد موظفين ${selectedTab === 'return' ? 'غير نشطين' : 'نشطين'} في هذا المشروع</p>
                        </div>
                    `);
                    $('#employeesCount').text('0');
                    employeesData = [];
                } else {
                    employeesData = response.employees;
                    renderEmployeesList(employeesData);
                    $('#employeesCount').text(response.total);
                    if (presetEmployeeId) {
                        const $card = $('.employee-card[data-employee-id="' + presetEmployeeId + '"]');
                        if ($card.length) {
                            $card.trigger('click');
                            const el = $card.get(0);
                            if (el && el.scrollIntoView) {
                                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        }
                        presetEmployeeId = null;
                    }
                }
                
                $('#employeesSection').fadeIn(300);
            },
            error: function() {
                $('#loadingSpinner').hide();
                Swal.fire('خطأ', 'حدث خطأ في تحميل البيانات', 'error');
            }
        });
    }
    
    // عرض قائمة الموظفين
    function renderEmployeesList(employees) {
        if (employees.length === 0) {
            $('#employeesList').html(`
                <div class="text-center p-5 text-muted">
                    <i class="fas fa-search fa-3x mb-3 opacity-50"></i>
                    <p>لا توجد نتائج مطابقة للبحث</p>
                </div>
            `);
            return;
        }
        
        let html = '';
        employees.forEach(emp => {
            html += `
                <div class="list-group-item employee-card p-3" 
                     data-employee-id="${emp.id}" 
                     data-employee-name="${emp.name}" 
                     data-employee-data='${JSON.stringify(emp)}'>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="fw-bold fs-6">${emp.name}</div>
                            <div class="employee-info-row mt-2">
                                <span class="badge bg-secondary">${emp.job_number}</span>
                                ${emp.job_title ? `<span class="badge bg-info text-white mx-1">${emp.job_title}</span>` : ''}
                                ${emp.nationality ? `<span class="badge bg-light text-dark border">${emp.nationality}</span>` : ''}
                            </div>
                            <div class="employee-info-row mt-2 text-muted">
                                <i class="fas fa-building fa-fw ms-1"></i> ${emp.department_name || '-'}
                                ${emp.base_salary ? `<span class="mx-2">|</span> <i class="fas fa-money-bill-wave fa-fw ms-1"></i> 
    ${emp.salary_hidden ? `<span class="salary-blurred">${emp.base_salary}</span> <i class="fas fa-lock salary-hidden-lock"></i>` : `${emp.base_salary} ${emp.currency}`}
` : ''}
                                ${emp.work_end_date ? `<span class="mx-2">|</span> <i class="fas fa-calendar-times fa-fw ms-1 text-danger"></i> انتهاء: ${emp.work_end_date}` : ''}
                            </div>
                        </div>
                        <div class="text-end">
                            <i class="fas fa-chevron-left text-muted"></i>
                        </div>
                    </div>
                </div>
            `;
        });
        $('#employeesList').html(html);
        
        // إضافة حدث اختيار الموظف
        $('.employee-card').off('click').on('click', function() {
            $('.employee-card').removeClass('selected');
            $(this).addClass('selected');
            selectedEmployee = $(this).data('employee-id');
            currentEmployeeData = $(this).data('employee-data');
            
            // جلب آخر تاريخ تغيير للموظف
            getLastChangeDate(selectedEmployee, selectedTab);
            
            // إظهار زر عرض التاريخ
            $('#historyBtnContainer').show();
            $('#viewHistoryBtn').off('click').on('click', function(e) {
                e.preventDefault();
                window.open('{{ route("employee-changes.history") }}?employee_id=' + selectedEmployee, '_blank');
            });
            
            loadFormByTab(selectedTab, $(this).data('employee-name'), currentEmployeeData);
        });
    }
    
    // 🔥 جلب آخر تاريخ تغيير للموظف في نفس النوع
    function getLastChangeDate(employeeId, changeType) {
        $.ajax({
            url: '{{ route("employee-changes.get-last-change") }}',
            type: 'GET',
            data: { 
                employee_id: employeeId,
                change_type: changeType
            },
            success: function(response) {
                if (response.has_last_change) {
                    lastChangeDate = response.last_change_date;
                    lastChangeType = response.last_change_type;
                    
                    // عرض التنبيه في النموذج
                    showLastChangeAlert(response);
                } else {
                    lastChangeDate = null;
                    lastChangeType = null;
                    $('#lastChangeAlert').hide();
                }
            },
            error: function() {
                lastChangeDate = null;
                lastChangeType = null;
            }
        });
    }
    
    // 🔥 عرض تنبيه آخر تغيير
    function showLastChangeAlert(data) {
        const alertHtml = `
            <div id="lastChangeAlert" class="last-change-alert" style="display: block;">
                <div class="d-flex align-items-start">
                    <div class="warning-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="flex-grow-1 me-2">
                        <strong>⚠️ تنبيه: آخر تغيير مسجل</strong>
                        <br>
                        تم تسجيل آخر تغيير للموظف بتاريخ 
                        <span class="highlight-date">${data.last_change_formatted}</span>
                        <br>
                        <small class="text-muted">
                            نوع التغيير: ${data.change_type_label}
                            <br>
                            ⚠️ يجب أن يكون التاريخ الجديد بعد هذا التاريخ
                        </small>
                    </div>
                </div>
            </div>
        `;
        
        // إضافة التنبيه بعد حقل التاريخ
        if ($('#lastChangeAlert').length > 0) {
            $('#lastChangeAlert').replaceWith(alertHtml);
        } else {
            $('#dateError').after(alertHtml);
        }
    }
    
    // البحث في الموظفين مع زر مسح
    const searchInput = $('#searchEmployee');
    const clearBtn = $('#clearSearchBtn');
    
    searchInput.on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase().trim();
        if (searchTerm === '') {
            clearBtn.hide();
            renderEmployeesList(employeesData);
        } else {
            clearBtn.show();
            const filtered = employeesData.filter(emp => 
                emp.name.toLowerCase().includes(searchTerm) ||
                (emp.job_number && emp.job_number.toLowerCase().includes(searchTerm)) ||
                (emp.job_title && emp.job_title.toLowerCase().includes(searchTerm))
            );
            renderEmployeesList(filtered);
        }
    });
    
    clearBtn.on('click', function() {
        searchInput.val('');
        clearBtn.hide();
        renderEmployeesList(employeesData);
    });
    
    // دالة التحقق من صحة التاريخ (تسمح بالشهر الحالي أو السابق)
    function validateChangeDate() {
        const dateInput = $('#changeDateInput');
        const dateError = $('#dateError');
        const selectedDate = dateInput.val();
        
        if (!selectedDate) {
            dateError.text('⚠️ يرجى اختيار تاريخ التغيير').show();
            return false;
        }
        
        // 🔥 الحصول على تاريخ اليوم بدون وقت
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
        const startOfPrevMonth = new Date(now.getFullYear(), now.getMonth() - 1, 1);
        const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);
        
        // 🔥 تحويل التاريخ المحدد إلى بداية اليوم
        const selected = new Date(selectedDate);
        selected.setHours(0, 0, 0, 0);
        
        // 🔥 التحقق من آخر تغيير مسجل
        if (lastChangeDate) {
            const lastDate = new Date(lastChangeDate);
            lastDate.setHours(0, 0, 0, 0);
            
            if (selected <= lastDate) {
                const formattedLastDate = formatDate(lastDate);
                dateError.html(`
                    ❌ لا يمكن تسجيل تغيير بتاريخ ${formatDate(selected)} 
                    لأنه يجب أن يكون بعد آخر تغيير مسجل للموظف بتاريخ <strong>${formattedLastDate}</strong>
                `).show();
                $('#lastChangeAlert').addClass('border-danger');
                return false;
            } else {
                $('#lastChangeAlert').removeClass('border-danger');
            }
        }
        
        // التحقق من عدم كونه مستقبلي
        if (selected > today) {
            dateError.text(`❌ لا يمكنك تحديد تاريخ مستقبلي. الحد الأقصى هو تاريخ اليوم (${formatDate(today)})`).show();
            return false;
        }
        
        // التحقق من كونه في الشهر الحالي أو السابق
        if (selected < startOfPrevMonth || selected > endOfMonth) {
            const monthNames = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
            const currentMonthName = monthNames[now.getMonth()];
            const prevMonthName = monthNames[now.getMonth() - 1] || monthNames[11];
            const prevMonthYear = now.getMonth() === 0 ? now.getFullYear() - 1 : now.getFullYear();
            
            dateError.text(`❌ يجب أن يكون التاريخ ضمن الشهر الحالي (${currentMonthName} ${now.getFullYear()}) أو الشهر السابق (${prevMonthName} ${prevMonthYear})`).show();
            return false;
        }
        
        dateError.hide();
        return true;
    }
    
    // دالة مساعدة لتنسيق التاريخ
    function formatDate(date) {
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }
    
    // جلب آخر تاريخ حضور للموظف
    function getLastAttendanceDate(employeeId, callback) {
        $.ajax({
            url: '{{ route("employee-changes.get-last-attendance") }}',
            type: 'GET',
            data: { employee_id: employeeId },
            success: function(response) {
                if (callback) callback(response);
            },
            error: function() {
                if (callback) callback({ has_attendance: false });
            }
        });
    }
    
    function showTerminationAssetsPopup(response, employeeId) {
        const assets = response.assets || [];
        const summary = response.summary || {};
        const devicesCount = summary.devices_count || assets.filter(function (asset) { return asset.type === 'device'; }).length;
        const vehiclesCount = summary.vehicles_count || assets.filter(function (asset) { return asset.type === 'vehicle'; }).length;
        const simsCount = summary.sim_cards_count || assets.filter(function (asset) { return asset.type === 'sim_card'; }).length;
        const openClearance = response.open_device_clearance;
        const employeeName = (response.employee && response.employee.name) ? response.employee.name : '';
        const icons = { device: 'fa-laptop', vehicle: 'fa-car', sim_card: 'fa-sim-card' };
        function esc(value) {
            return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
            });
        }

        let cardsHtml = '';
        assets.forEach(function (asset) {
            if (asset.type === 'census_card') return;
            const icon = icons[asset.type] || 'fa-box';
            cardsHtml += `
                <div class="term-asset-card is-${esc(asset.type || '')}">
                    <span class="term-asset-ico"><i class="fas ${icon}"></i></span>
                    <div class="term-asset-copy">
                        <strong>${esc(asset.type_name)}</strong>
                        <span>${esc(asset.name)}${asset.identifier ? ' · ' + esc(asset.identifier) : ''}</span>
                    </div>
                    <span class="term-asset-badge">مسلّم</span>
                </div>
            `;
        });

        let hintHtml = '';
        if (devicesCount > 0) {
            if (openClearance) {
                hintHtml = `<div class="term-hint is-wait"><i class="fas fa-clock"></i><div>تم إرسال طلب إخلاء العهدة بتاريخ <b>${esc(openClearance.created_at)}</b>. بانتظار استلام الأجهزة من مسؤولي الأجهزة الإلكترونية.</div></div>`;
            } else {
                hintHtml = `<div class="term-hint is-send"><i class="fas fa-paper-plane"></i><div>يمكن إرسال طلب إخلاء عهدة الأجهزة لمسؤولي الأجهزة الإلكترونية لاستلام العهد ثم الرد.</div></div>`;
            }
        }

        const assetsHtml = `
            <div class="term-sheet">
                <div class="term-sheet-head">
                    <span class="term-sheet-icon"><i class="fas fa-ban"></i></span>
                    <div>
                        <h3>لا يمكن إنهاء الخدمة</h3>
                        <p>${employeeName ? 'العهد المسجّلة باسم ' + esc(employeeName) + ' ما زالت مسلّمة ولم تُستلم بعد.' : 'العهد التالية ما زالت مسلّمة باسم الموظف ولم تُستلم بعد.'}</p>
                    </div>
                </div>
                <div class="term-sheet-body">
                    ${cardsHtml}
                    <div class="term-stats">
                        <div class="term-stat ${devicesCount ? 'is-on' : ''}"><b>${devicesCount}</b><small>أجهزة</small></div>
                        <div class="term-stat ${vehiclesCount ? 'is-on' : ''}"><b>${vehiclesCount}</b><small>سيارات</small></div>
                        <div class="term-stat ${simsCount ? 'is-on' : ''}"><b>${simsCount}</b><small>شرائح</small></div>
                    </div>
                    ${hintHtml}
                </div>
            </div>
        `;
        return Swal.fire({
            html: assetsHtml,
            showConfirmButton: true,
            confirmButtonText: 'فهمت',
            showDenyButton: devicesCount > 0 && !openClearance,
            denyButtonText: 'إرسال طلب إخلاء عهدة',
            reverseButtons: true,
            customClass: {
                popup: 'term-assets-swal',
                confirmButton: 'term-assets-btn-ok',
                denyButton: 'term-assets-btn-send'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.isDenied) {
                sendDeviceClearanceRequest(employeeId);
            }
        });
    }

    function sendDeviceClearanceRequest(employeeId) {
        Swal.fire({
            title: 'جاري إرسال الطلب...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
        $.ajax({
            url: '{{ route("employee-changes.request-device-clearance") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                employee_id: employeeId
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'تم إرسال الطلب',
                    text: response.message || 'تم توجيه الطلب لمسؤولي الأجهزة الإلكترونية'
                });
            },
            error: function(xhr) {
                Swal.fire('تعذر الإرسال', (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'حدث خطأ', 'error');
            }
        });
    }

    // التحقق من العهد (مع تجاهل بطاقة الحصر لمنع إنهاء الخدمة)
    function checkEmployeeAssets(employeeId, employeeName, callback) {
        Swal.fire({
            title: '🔍 جاري التحقق من العهد...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
        
        $.ajax({
            url: '{{ route("employee-changes.check-assets") }}',
            type: 'GET',
            data: { 
                employee_id: employeeId,
                ignore_census: true
            },
            success: function(response) {
                Swal.close();
                
                // ⚠️ تنبيه بطاقة الحصر (إذا كانت موجودة فقط)
                if (response.has_census_card && !response.has_assets) {
                    let statusText = response.census_card_expired ? 'منتهية الصلاحية' : 'سارية المفعول';
                    let statusColor = response.census_card_expired ? 'danger' : 'warning';
                    
                    Swal.fire({
                        title: '⚠️ تنبيه: بطاقة حصر',
                        html: `
                            <div class="text-end">
                                <div class="alert alert-${statusColor} rounded-3">
                                    <i class="fas fa-id-card fa-2x mb-2"></i>
                                    <p class="mb-0">
                                        الموظف <strong>${employeeName}</strong> لديه بطاقة حصر
                                        <span class="badge bg-${statusColor}">${statusText}</span>
                                    </p>
                                    <small class="text-muted">
                                        تاريخ الإصدار: ${response.census_card_expiry_date ? new Date(response.census_card_expiry_date).toLocaleDateString('ar-EG') : 'غير معروف'}
                                    </small>
                                </div>
                                <p class="text-muted small mb-0">
                                    ⚠️ هذا تنبيه فقط ولا يمنع إنهاء الخدمة
                                </p>
                            </div>
                        `,
                        icon: 'warning',
                        confirmButtonText: 'متابعة إنهاء الخدمة',
                        confirmButtonColor: '#d33',
                        showCancelButton: true,
                        cancelButtonText: 'إلغاء',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (callback) callback(true);
                        } else {
                            if (callback) callback(false);
                        }
                    });
                    return;
                }
                
                // ❌ منع إنهاء الخدمة للأجهزة/السيارات/الشرائح
                if (response.has_assets) {
                    showTerminationAssetsPopup(response, employeeId);
                    if (callback) callback(false);
                } else {
                    // ✅ لا يوجد عهد تمنع إنهاء الخدمة
                    if (callback) callback(true);
                }
            },
            error: function() {
                Swal.close();
                Swal.fire('خطأ', 'حدث خطأ في التحقق من العهد', 'error');
                if (callback) callback(false);
            }
        });
    }
    
    // تحميل النموذج حسب نوع التبويب
    function loadFormByTab(tab, employeeName, employeeData) {
        let formHtml = '';
        let formTitle = '';
        
        // حقل التاريخ المشترك لجميع النماذج (عدا إنهاء الخدمة والعودة للعمل)
        const dateFieldHtml = `
            <div class="mb-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-calendar-alt me-2 text-primary"></i>📅 تاريخ التغيير <span class="text-danger">*</span>
                </label>
                <div class="date-input-wrapper">
                    <input type="date" class="form-control text-center" 
                           name="change_date" 
                           id="changeDateInput" 
                           value="${todayDate}"
                           min="${minDate}"
                           max="${todayDate}"
                           required>
                </div>
                <div class="allowed-dates-info">
                    <i class="fas fa-info-circle me-2"></i>
                    ✅ مسموح بتحديد تاريخ من <strong>الشهر الحالي (${currentMonthName} ${currentYear})</strong> 
                    أو <strong>الشهر السابق (${prevMonthName} ${prevMonthYear})</strong>
                </div>
                <div id="dateError" class="date-error text-center"></div>
            </div>
        `;
        
        switch(tab) {
            case 'salary':
                formTitle = '💰 تغيير الراتب';
                formHtml = `
                    <form id="changeForm" class="fade-in-up">
                        <input type="hidden" name="employee_id" value="${selectedEmployee}">
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user me-2 text-primary"></i>الموظف
                            </label>
                            <input type="text" class="form-control bg-light text-center" value="${employeeName}" disabled>
                        </div>
                        ${dateFieldHtml}
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">💰 الراتب الجديد <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control text-center" name="new_salary" placeholder="أدخل الراتب الجديد" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">عملة</label>
                                <select class="form-control text-center" name="currency" required>
                                    <option value="LYD" ${employeeData.currency === 'LYD' ? 'selected' : ''}>🇱🇾 دينار ليبي</option>
                                    <option value="USD" ${employeeData.currency === 'USD' ? 'selected' : ''}>🇺🇸 دولار أمريكي</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4 mt-3">
                            <label class="form-label fw-bold">📝 سبب التغيير</label>
                            <textarea class="form-control" name="reason" rows="2" placeholder="مثال: ترقية سنوية - تعديل راتب - ..."></textarea>
                        </div>
                        <div class="alert alert-info rounded-3 text-center p-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 gap-sm-3">
                                <i class="fas fa-info-circle fa-2x"></i>
                                <div>
                                    <strong>الراتب الحالي:</strong> 
${employeeData.salary_hidden ? `
    <span class="badge bg-danger fs-6 mx-1">
        <span class="salary-blurred">${employeeData.base_salary}</span>
    </span>
    <span class="badge bg-secondary"><i class="fas fa-lock"></i> مخفي</span>
` : `
    <span class="badge bg-primary fs-6 mx-1">${employeeData.base_salary}</span>
    <span class="badge bg-secondary">${employeeData.currency}</span>
`}
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gradient btn-primary w-100 py-2 fw-bold rounded-3">
                            <i class="fas fa-save me-2"></i> تنفيذ التغيير
                        </button>
                    </form>
                `;
                break;
                
            case 'jobtitle':
    formTitle = '💼 تغيير المسمى الوظيفي';
    
    // بناء خيارات القائمة المنسدلة من jobTitles
    let jobTitleOptions = '';
    @foreach($jobTitles as $title)
        jobTitleOptions += `<option value="{{ $title }}">{{ $title }}</option>`;
    @endforeach
    
    formHtml = `
        <form id="changeForm" class="fade-in-up">
            <input type="hidden" name="employee_id" value="${selectedEmployee}">
            <div class="mb-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-user me-2 text-primary"></i>الموظف
                </label>
                <input type="text" class="form-control bg-light text-center" value="${employeeName}" disabled>
            </div>
            ${dateFieldHtml}
            <div class="mb-4">
                <label class="form-label fw-bold">💼 المسمى الوظيفي الجديد <span class="text-danger">*</span></label>
                <select class="form-control text-center" name="new_job_title" id="jobTitleSelect" required>
                    <option value="">-- اختر المسمى الوظيفي --</option>
                    ${jobTitleOptions}
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">📝 سبب التغيير</label>
                <textarea class="form-control" name="reason" rows="2" placeholder="مثال: ترقية - إعادة هيكلة - ..."></textarea>
            </div>
            <div class="alert alert-info rounded-3 text-center p-3">
                <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 gap-sm-3">
                    <i class="fas fa-info-circle fa-2x"></i>
                    <div>
                        <strong>المسمى الحالي:</strong> 
                        <span class="badge bg-primary fs-6 mx-1">${employeeData.job_title || 'بدون مسمى'}</span>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-gradient btn-primary w-100 py-2 fw-bold rounded-3">
                <i class="fas fa-save me-2"></i> تغيير المسمى
            </button>
        </form>
    `;
    break;
                
            case 'project':
                formTitle = '🏗️ تغيير المشروع';
                formHtml = `
                    <form id="changeForm" class="fade-in-up">
                        <input type="hidden" name="employee_id" value="${selectedEmployee}">
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user me-2 text-primary"></i>الموظف
                            </label>
                            <input type="text" class="form-control bg-light text-center" value="${employeeName}" disabled>
                        </div>
                        ${dateFieldHtml}
                        <div class="mb-4">
                            <label class="form-label fw-bold">🏢 المشروع الجديد <span class="text-danger">*</span></label>
                            <select class="form-control text-center" name="new_project_id" required>
                                <option value="">-- اختر المشروع --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" ${employeeData.project_id == {{ $project->id }} ? 'disabled' : ''}>
                                        {{ $project->name }}
                                        ${employeeData.project_id == {{ $project->id }} ? ' (المشروع الحالي)' : ''}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">📝 سبب النقل</label>
                            <textarea class="form-control" name="reason" rows="2" placeholder="مثال: نقل لموقع آخر - إعادة هيكلة - ..."></textarea>
                        </div>
                        <div class="alert alert-info rounded-3 text-center p-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 gap-sm-3">
                                <i class="fas fa-info-circle fa-2x"></i>
                                <div>
                                    <strong>المشروع الحالي:</strong> 
                                    <span class="badge bg-primary fs-6 mx-1">${employeeData.project_name || 'بدون مشروع'}</span>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gradient btn-primary w-100 py-2 fw-bold rounded-3">
                            <i class="fas fa-save me-2"></i> نقل الموظف
                        </button>
                    </form>
                `;
                break;
                
            case 'department':
                formTitle = '🏢 تغيير القسم';
                formHtml = `
                    <form id="changeForm" class="fade-in-up">
                        <input type="hidden" name="employee_id" value="${selectedEmployee}">
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user me-2 text-primary"></i>الموظف
                            </label>
                            <input type="text" class="form-control bg-light text-center" value="${employeeName}" disabled>
                        </div>
                        ${dateFieldHtml}
                        <div class="mb-4">
                            <label class="form-label fw-bold">🏛️ القسم الجديد <span class="text-danger">*</span></label>
                            <select class="form-control text-center" name="new_department_id" required>
                                <option value="">-- اختر القسم --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">📝 سبب التغيير</label>
                            <textarea class="form-control" name="reason" rows="2" placeholder="مثال: نقل داخلي - إعادة هيكلة - ..."></textarea>
                        </div>
                        <div class="alert alert-info rounded-3 text-center p-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 gap-sm-3">
                                <i class="fas fa-info-circle fa-2x"></i>
                                <div>
                                    <strong>القسم الحالي:</strong> 
                                    <span class="badge bg-primary fs-6 mx-1">${employeeData.department_name || 'بدون قسم'}</span>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gradient btn-primary w-100 py-2 fw-bold rounded-3">
                            <i class="fas fa-save me-2"></i> نقل القسم
                        </button>
                    </form>
                `;
                break;
                
            case 'terminate':
                formTitle = '🛑 إنهاء الخدمة';
                formHtml = `
                    <form id="changeForm" class="fade-in-up">
                        <input type="hidden" name="employee_id" value="${selectedEmployee}">
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user me-2 text-primary"></i>الموظف
                            </label>
                            <input type="text" class="form-control bg-light text-center" value="${employeeName}" disabled>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-danger">📅 تاريخ انتهاء العمل <span class="text-danger">*</span></label>
                            <input type="date" class="form-control text-center" id="workEndDate" name="work_end_date" value="${todayDate}" required>
                            <div id="lastAttendanceInfo" class="date-info" style="display: none;"></div>
                            <div id="dateWarning" class="date-warning" style="display: none;"></div>
                            <div id="validDatesInfo" class="date-valid" style="display: none;"></div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-danger">⚖️ سبب إنهاء الخدمة <span class="text-danger">*</span></label>
                            <select class="form-control text-center" name="termination_reason" required>
                                <option value="">-- اختر السبب --</option>
                                <option value="استقالة">📄 استقالة</option>
                                <option value="إنهاء عقد">⚖️ إنهاء عقد</option>
                                <option value="نهاية عقد">📅 نهاية عقد</option>
                                <option value="فصل">🚫 فصل</option>
                                <option value="نقل لمشروع آخر">🔄 نقل لمشروع آخر</option>
                                <option value="وفاة">💔 وفاة</option>
                                <option value="أخرى">❓ أخرى</option>
                            </select>
                        </div>
                        <div class="alert alert-danger rounded-3 text-center p-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 gap-sm-3">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                                <div>
                                    <strong>تحذير!</strong> هذا الإجراء نهائي ولا يمكن التراجع عنه.
                                    <br><small>سيتم تعطيل حساب الموظف بشكل كامل.</small>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold rounded-3" id="terminateBtn" disabled>
                            <i class="fas fa-user-slash me-2"></i> تأكيد إنهاء الخدمة
                        </button>
                    </form>
                `;
                
                $('#formTitle').html(`<i class="fas fa-edit me-2 text-primary"></i>✏️ ${formTitle}`);
                $('#dynamicForm').html(formHtml);
                $('#dynamicForm').addClass('fade-in-up');
                
                // 🔥 التحقق من تاريخ انتهاء العمل
                getLastAttendanceDate(selectedEmployee, function(response) {
                    const workEndDateInput = $('#workEndDate');
                    const lastAttendanceInfo = $('#lastAttendanceInfo');
                    const dateWarning = $('#dateWarning');
                    const validDatesInfo = $('#validDatesInfo');
                    const terminateBtn = $('#terminateBtn');
                    
                    if (response.has_attendance && response.last_attendance_date) {
                        const lastDate = response.last_attendance_date;
                        const lastDateFormatted = response.last_attendance_formatted;
                        const today = new Date().toISOString().split('T')[0];
                        
                        // عرض آخر يوم حضور
                        lastAttendanceInfo.html(`
                            <i class="fas fa-calendar-check me-2"></i>
                            📅 آخر يوم حضور للموظف: <strong>${lastDateFormatted}</strong>
                        `).show();
                        
                        // عرض التواريخ المسموحة
                        validDatesInfo.html(`
                            <i class="fas fa-check-circle me-2"></i>
                            ✅ مسموح بإنهاء العمل اعتباراً من تاريخ <strong>${lastDateFormatted}</strong> (نفس اليوم أو بعده)
                        `).show();
                        
                        // تعيين الحد الأدنى للتاريخ = آخر يوم حضور
                        workEndDateInput.attr('min', lastDate);
                        workEndDateInput.attr('max', today);
                        
                        // دالة التحقق من التاريخ
                        function validateTerminationDate() {
                            const selectedDate = workEndDateInput.val();
                            if (selectedDate) {
                                if (selectedDate < lastDate) {
                                    dateWarning.html(`
                                        <i class="fas fa-ban me-2"></i>
                                        ❌ لا يمكن إنهاء العمل بتاريخ ${selectedDate} لأنه قبل آخر يوم حضور (${lastDateFormatted})
                                        <br><small>✅ التاريخ المسموح به يبدأ من ${lastDateFormatted}</small>
                                    `);
                                    dateWarning.show();
                                    terminateBtn.prop('disabled', true);
                                    return false;
                                } else {
                                    dateWarning.hide();
                                    terminateBtn.prop('disabled', false);
                                    return true;
                                }
                            }
                            return false;
                        }
                        
                        // التحقق عند تغيير التاريخ
                        workEndDateInput.off('change').on('change', validateTerminationDate);
                        
                        // التحقق فوراً من القيمة الافتراضية
                        validateTerminationDate();
                        
                    } else {
                        // لا يوجد حضور مسجل
                        lastAttendanceInfo.html(`
                            <i class="fas fa-info-circle me-2"></i>
                            ℹ️ لا توجد سجلات حضور مسجلة للموظف
                        `).show();
                        validDatesInfo.html(`
                            <i class="fas fa-check-circle me-2"></i>
                            ✅ يمكن إنهاء العمل بأي تاريخ (مع مراعاة عدم كونه مستقبلياً)
                        `).show();
                        terminateBtn.prop('disabled', false);
                    }
                });
                
                $('#changeForm').on('submit', function(e) {
                    e.preventDefault();
                    submitChange(tab, $(this));
                });
                return;
                
            case 'return':
                formTitle = '🔄 العودة للعمل';
                formHtml = `
                    <form id="changeForm" class="fade-in-up">
                        <input type="hidden" name="employee_id" value="${selectedEmployee}">
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user me-2 text-primary"></i>الموظف
                            </label>
                            <input type="text" class="form-control bg-light text-center" value="${employeeName}" disabled>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">📅 تاريخ العودة <span class="text-danger">*</span></label>
                            <input type="date" class="form-control text-center" name="return_date" value="${todayDate}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">📝 سبب العودة</label>
                            <textarea class="form-control" name="return_reason" rows="2" placeholder="مثال: إعادة تعيين - إنهاء إيقاف - ..."></textarea>
                        </div>
                        <div class="alert alert-success rounded-3 text-center p-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 gap-sm-3">
                                <i class="fas fa-info-circle fa-2x"></i>
                                <div>
                                    <strong>تنبيه:</strong> سيتم إعادة تفعيل حساب الموظف.
                                    ${employeeData.work_end_date ? `<br><small>تاريخ انتهاء العمل السابق: ${employeeData.work_end_date}</small>` : ''}
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-3">
                            <i class="fas fa-user-check me-2"></i> تأكيد العودة للعمل
                        </button>
                    </form>
                `;
                break;
        }
        
        if (tab !== 'terminate' && tab !== 'return') {
            $('#formTitle').html(`<i class="fas fa-edit me-2 text-primary"></i>✏️ ${formTitle}`);
            $('#dynamicForm').html(formHtml);
            $('#dynamicForm').addClass('fade-in-up');
            
            // إضافة حدث التحقق من التاريخ
            $(document).on('change', '#changeDateInput', function() {
                validateChangeDate();
            });
            
            $('#changeForm').on('submit', function(e) {
                e.preventDefault();
                // التحقق من صحة التاريخ قبل الإرسال
                if (!validateChangeDate()) {
                    // إظهار تنبيه إضافي
                    Swal.fire({
                        title: '❌ تاريخ غير صحيح',
                        html: $('#dateError').html(),
                        icon: 'error',
                        confirmButtonText: 'حسناً',
                        confirmButtonColor: '#d33'
                    });
                    return;
                }
                submitChange(tab, $(this));
            });
        }
        
        if (tab === 'return') {
            $('#formTitle').html(`<i class="fas fa-edit me-2 text-primary"></i>✏️ ${formTitle}`);
            $('#dynamicForm').html(formHtml);
            $('#dynamicForm').addClass('fade-in-up');
            
            $('#changeForm').on('submit', function(e) {
                e.preventDefault();
                submitChange(tab, $(this));
            });
        }
        
        // تعطيل زر إنهاء الخدمة مؤقتاً للتحقق من العهد
        if (tab === 'terminate') {
            const terminateBtn = $('#terminateBtn');
            
            checkEmployeeAssets(selectedEmployee, employeeName, (canProceed) => {
                if (canProceed) {
                    const workEndDate = $('#workEndDate').val();
                    const minDate = $('#workEndDate').attr('min');
                    if (minDate && workEndDate < minDate) {
                        terminateBtn.prop('disabled', true);
                    } else {
                        terminateBtn.prop('disabled', false);
                    }
                } else {
                    terminateBtn.prop('disabled', true);
                }
            });
        }
    }
    
    // إرسال الطلب
    function submitChange(tab, form) {
        let url = '';
        let formData = form.serialize();
        
        switch(tab) {
            case 'salary': url = '{{ route("employee-changes.salary") }}'; break;
            case 'project': url = '{{ route("employee-changes.project") }}'; break;
            case 'department': url = '{{ route("employee-changes.department") }}'; break;
            case 'jobtitle': url = '{{ route("employee-changes.job-title") }}'; break;
            case 'terminate': url = '{{ route("employee-changes.terminate") }}'; break;
            case 'return': url = '{{ route("employee-changes.return") }}'; break;
        }
        
        let confirmOptions = {
            title: 'تأكيد التغيير',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'نعم، قم بالتغيير',
            cancelButtonText: 'إلغاء',
            reverseButtons: true
        };
        
        if (tab === 'terminate') {
            confirmOptions.title = '⚠️ إنهاء الخدمة';
            confirmOptions.text = 'هذا الإجراء نهائي ولا يمكن التراجع عنه. هل أنت متأكد؟';
            confirmOptions.confirmButtonColor = '#d33';
            confirmOptions.icon = 'warning';
        } else if (tab === 'return') {
            confirmOptions.title = '🔄 العودة للعمل';
            confirmOptions.text = 'هل أنت متأكد من إعادة هذا الموظف للعمل؟';
            confirmOptions.confirmButtonColor = '#28a745';
        } else {
            confirmOptions.text = 'هل أنت متأكد من تنفيذ هذا التغيير؟';
            confirmOptions.confirmButtonColor = '#667eea';
        }
        
        Swal.fire(confirmOptions).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'جاري التنفيذ...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(response) {
                        Swal.fire({
                            title: '✅ تم بنجاح!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'حسناً',
                            timer: 3000,
                            showConfirmButton: true
                        }).then(() => {
                            loadEmployeesList();
                            selectedEmployee = null;
                            currentEmployeeData = null;
                            lastChangeDate = null;
                            lastChangeType = null;
                            $('#historyBtnContainer').hide();
                            $('#dynamicForm').html(`
                                <div class="text-center text-muted py-5">
                                    <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                                    <p>تم التغيير بنجاح</p>
                                    <small>يمكنك اختيار موظف آخر</small>
                                </div>
                            `);
                        });
                    },
                    error: function(xhr) {
                        let errorMsg = 'حدث خطأ أثناء تنفيذ العملية';
                        let errorDetails = '';
                        const payload = xhr.responseJSON || {};
                        
                        if (payload.assets && payload.assets.length) {
                            showTerminationAssetsPopup(payload, selectedEmployee);
                            return;
                        }

                        if (payload.message) {
                            errorMsg = payload.message;
                            
                            // إذا كان الخطأ بسبب التاريخ، عرض تنبيه مميز
                            if (errorMsg.includes('يجب أن يكون بعد آخر تغيير')) {
                                errorDetails = `
                                    <div class="text-end mt-3 p-3 bg-warning bg-opacity-10 rounded-3 border border-warning">
                                        <i class="fas fa-exclamation-triangle text-warning fa-2x mb-2"></i>
                                        <p class="mb-0">${errorMsg}</p>
                                        <small class="text-muted">⚠️ يرجى اختيار تاريخ بعد آخر تغيير مسجل للموظف</small>
                                    </div>
                                `;
                            }
                        }
                        
                        Swal.fire({
                            title: '❌ خطأ!',
                            html: errorDetails || errorMsg,
                            icon: 'error',
                            confirmButtonText: 'حسناً',
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            }
        });
    }

    if (presetProjectId) {
        $('#projectSelect').val(presetProjectId).trigger('change');
        if (presetTab) {
            setTimeout(function () {
                const $tab = $('.change-tab[data-tab="' + presetTab + '"]');
                if ($tab.length) {
                    $tab.trigger('click');
                }
            }, 200);
        }
    }
});
</script>
@endsection