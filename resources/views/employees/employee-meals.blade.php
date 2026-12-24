@extends('layouts.app')

@section('title', 'إدارة وجبات الموظفين')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    /* ========== التنسيقات العامة ========== */
    .meal-management {
        background: #f8f9fa;
        min-height: calc(100vh - 100px);
    }
    
    /* تنسيق الأعمدة */
    .meal-column {
        background: #ffffff;
        border-radius: 12px;
        padding: 0;
        height: 650px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .employee-list {
        flex: 1;
        overflow-y: auto;
        padding: 15px;
        min-height: 500px;
    }
    
    .column-header {
        padding: 20px;
        background: #ffffff;
        border-radius: 12px 12px 0 0;
        border-bottom: 2px solid #e9ecef;
    }
    
    .column-header h3 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 600;
    }
    
    .column-count {
        display: inline-block;
        background: #18528d;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-top: 8px;
        color: white;
    }
    
    /* تنسيق البحث */
    .search-box {
        padding: 12px 15px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }
    
    .search-input-wrapper {
        position: relative;
        width: 100%;
    }
    
    .search-input-wrapper input {
        width: 100%;
        padding: 10px 35px 10px 40px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.2s;
        background: white;
    }
    
    .search-input-wrapper input:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
    }
    
    .search-input-wrapper .search-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        pointer-events: none;
    }
    
    .search-input-wrapper .clear-search {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #adb5bd;
        display: none;
    }
    
    .search-input-wrapper .clear-search:hover {
        color: #dc3545;
    }
    
    .search-result-count {
        font-size: 0.75rem;
        color: #6c757d;
        margin-top: 8px;
        text-align: center;
    }
    
    /* تنسيق بطاقة الموظف */
    .employee-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 10px;
        cursor: grab;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .employee-card:active {
        cursor: grabbing;
    }
    
    .employee-card.dragging {
        opacity: 0.5;
    }
    
    .employee-card:hover {
        transform: translateX(5px);
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        border-color: #dee2e6;
    }
    
    .employee-card.hidden {
        display: none;
    }
    
    .employee-name {
        font-weight: 600;
        font-size: 1rem;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    
    .employee-info {
        font-size: 0.8rem;
        color: #6c757d;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 5px;
    }
    
    .employee-info span {
        background: #f8f9fa;
        padding: 2px 8px;
        border-radius: 12px;
    }
    
    .badge-department {
        background: #e7f3ff;
        color: #0066cc;
    }
    
    .badge-project {
        background: #f0f0f0;
        color: #666;
    }
    
    .badge-currency {
        background: #fff3cd;
        color: #856404;
    }
    
    /* مناطق السحب والإفلات */
    .drop-zone {
        transition: all 0.2s ease;
    }
    
    .drop-zone.drag-over {
        background: #f0f9ff;
        border: 2px dashed #3498db;
    }
    
    /* تنسيق الفلاتر */
    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .filter-section .form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #495057;
    }
    
    /* كولابس سعر الوجبة */
    .meal-value-collapse {
        background: white;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .collapse-header {
        background: linear-gradient(135deg, #0b3a2e 0%, #157347 55%, #c2410c 100%);
        padding: 18px 52px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        position: relative;
        text-align: center;
        transition: filter 0.2s;
    }
    
    .collapse-header:hover {
        filter: brightness(1.08);
    }
    
    .collapse-header h4 {
        margin: 0;
        width: 100%;
        font-size: 1.35rem;
        font-weight: 800;
        text-align: center;
        letter-spacing: 0.2px;
    }
    
    .collapse-header #collapseIcon {
        position: absolute;
        left: 20px;
        top: 50%;
        margin-top: -8px;
        font-size: 1.1rem;
        transition: transform 0.3s;
    }
    
    .collapse-header #collapseIcon.rotated {
        transform: rotate(180deg);
    }
    
    .collapse-body {
        padding: 20px;
        display: none;
        background: #f8f9fa;
    }
    
    .collapse-body.show {
        display: block;
    }
    
    .meal-input-group {
        background: white;
        border-radius: 14px;
        padding: 22px 18px 16px;
        margin: 0 auto 16px;
        max-width: 460px;
        text-align: center;
        border: 2px solid #bbf7d0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .meal-input-group label {
        font-weight: 800;
        margin-bottom: 12px;
        display: block;
        color: #14532d;
        text-align: center;
        font-size: 1.05rem;
    }
    
    .meal-input-group .input-group {
        display: flex;
        align-items: stretch;
        justify-content: center;
        max-width: 280px;
        margin: 0 auto;
    }
    
    .meal-input-group .currency-symbol {
        background: #14532d;
        padding: 10px 16px;
        border-radius: 0 10px 10px 0;
        font-weight: 800;
        font-size: 1.15rem;
        color: #fff;
        display: flex;
        align-items: center;
    }
    
    .meal-input-group input {
        width: 180px;
        padding: 8px 10px;
        border: 2px solid #157347;
        border-radius: 10px 0 0 10px;
        font-size: 2rem;
        font-weight: 800;
        color: #14532d;
        direction: ltr;
        text-align: center;
    }
    
    .meal-input-group input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 2px rgba(102,126,234,0.1);
    }
    
    .btn-save-meal-value {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        padding: 12px 25px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s;
        width: 100%;
    }
    
    .btn-save-meal-value:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40,167,69,0.3);
    }
    
    /* الأزرار الرئيسية */
    .btn-save {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40,167,69,0.3);
    }
    
    .btn-print {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 10px;
        color: white;
    }
    
    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(23,162,184,0.3);
        color: white;
    }
    
    /* شريط التمرير */
    .employee-list::-webkit-scrollbar {
        width: 8px;
    }
    
    .employee-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .employee-list::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }
    
    /* مؤشر التحميل */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    
    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .empty-message {
        text-align: center;
        color: #6c757d;
        padding: 40px 20px;
        background: #f8f9fa;
        border-radius: 10px;
        margin: 10px;
    }
    
    .empty-message i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }
    
    /* ========== تنسيق الطباعة ========== */
    @media print {
        .filter-section, 
        .search-box, 
        .btn-save, 
        .btn-print, 
        #resetButton, 
        .loading-overlay, 
        .column-header .column-count,
        .meal-value-collapse {
            display: none !important;
        }
        
        .meal-column {
            height: auto !important;
            page-break-inside: avoid;
        }
        
        .employee-card {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        
        body {
            background: white;
        }
        
        .meal-management {
            background: white;
            padding: 0;
        }
        
        .column-header {
            background: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="meal-management py-4">
    <div class="container-fluid">
        <!-- فلتر القسم والمشروع -->
        <div class="row">
            <div class="col-12">
                <div class="filter-section">
                    <div class="row align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">
                                <i class="fas fa-building me-1"></i> اختيار القسم
                            </label>
                            <select name="department_id" id="departmentFilter" class="form-select select2">
                                <option value="">جميع الأقسام</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">
                                <i class="fas fa-project-diagram me-1"></i> اختيار المشروع
                            </label>
                            <select name="project_id" id="projectFilter" class="form-select select2">
                                <option value="">جميع المشاريع</option>
                                @foreach($projects as $proj)
                                    <option value="{{ $proj->id }}" {{ $projectId == $proj->id ? 'selected' : '' }}>
                                        {{ $proj->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex gap-2">
                                <button id="applyFilter" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-1"></i> عرض
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- كولابس سعر الوجبة (مقفول في البداية) -->
        <div class="row" id="mealValueRow" style="display: none;">
            <div class="col-12">
                <div class="meal-value-collapse">
                    <div class="collapse-header" id="collapseHeader">
                        <h4>
                            <i class="fas fa-money-bill-wave me-2"></i>
                            إعدادات بدل الوجبة للمشروع المختار
                        </h4>
                        <i class="fas fa-chevron-down" id="collapseIcon"></i>
                    </div>
                    <div class="collapse-body" id="collapseBody">
                        <div class="row justify-content-center">
                            <div class="col-12">
                                <div class="meal-input-group">
                                    <label>
                                        <i class="fas fa-coins me-1"></i> قيمة بدل الوجبة (دينار ليبي LYD) — تُطبَّق على كل الموظفين
                                    </label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" id="mealAmountLYD" class="form-control" placeholder="0.00" value="0">
                                        <span class="currency-symbol">LYD</span>
                                    </div>
                                    <small class="text-muted d-block mt-2">هذا المبلغ اليومي يُصرف بالدينار لموظفي الدينار وموظفي الدولار. لا يُضاف إلى صافي الراتب بالدولار.</small>
                                </div>
                            </div>
                            <div class="col-12">
                                <button id="saveMealValueBtn" class="btn btn-save-meal-value">
                                    <i class="fas fa-save me-2"></i> حفظ سعر الوجبة
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- أعمدة الموظفين -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="meal-column">
                    <div class="column-header text-center" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                        <h3 class="text-white">
                            <i class="fas fa-utensils me-2"></i>✅ لهم وجبة
                        </h3>
                        <div class="column-count text-white" id="hasMealCount">
                            {{ $hasMeal->count() }} موظف
                        </div>
                    </div>
                    
                    <div class="search-box">
                        <div class="search-input-wrapper">
                            <input type="text" id="searchHasMeal" placeholder="بحث عن موظف..." autocomplete="off">
                            <i class="fas fa-search search-icon"></i>
                            <i class="fas fa-times clear-search" id="clearSearchHasMeal"></i>
                        </div>
                        <div class="search-result-count" id="hasMealSearchCount"></div>
                    </div>
                    
                    <div class="employee-list drop-zone" id="hasMealList" data-type="has-meal">
                        @forelse($hasMeal as $emp)
                            <div class="employee-card" 
                                 data-id="{{ $emp->id }}" 
                                 data-name="{{ strtolower($emp->name) }}" 
                                 data-job="{{ $emp->job_title ?? '' }}" 
                                 data-department="{{ $emp->department->name ?? '' }}" 
                                 data-project="{{ $emp->project->name ?? '' }}"
                                 data-currency="{{ $emp->currency ?? '' }}">
                                <div class="employee-name">{{ $emp->name }}</div>
                                <div class="employee-info">
                                    @if($emp->job_title)
                                        <span><i class="fas fa-briefcase"></i> {{ $emp->job_title }}</span>
                                    @endif
                                    @if($emp->id)
                                        <span><i class="fas fa-id-card"></i> EMP-{{ $emp->id }}</span>
                                    @endif
                                    @if($emp->department)
                                        <span class="badge-department">
                                            <i class="fas fa-building"></i> {{ $emp->department->name }}
                                        </span>
                                    @endif
                                    @if($emp->project)
                                        <span class="badge-project">
                                            <i class="fas fa-project-diagram"></i> {{ $emp->project->name }}
                                        </span>
                                    @endif
                                    @if($emp->currency)
                                        <span class="badge-currency">
                                            <i class="fas fa-coins"></i> {{ $emp->currency }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-message">
                                <i class="fas fa-users-slash"></i>
                                <div>لا يوجد موظفين</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="meal-column">
                    <div class="column-header text-center" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                        <h3 class="text-white">
                            <i class="fas fa-utensils me-2"></i>❌ ليس لهم وجبة
                        </h3>
                        <div class="column-count text-white" id="noMealCount">
                            {{ $noMeal->count() }} موظف
                        </div>
                    </div>
                    
                    <div class="search-box">
                        <div class="search-input-wrapper">
                            <input type="text" id="searchNoMeal" placeholder="بحث عن موظف..." autocomplete="off">
                            <i class="fas fa-search search-icon"></i>
                            <i class="fas fa-times clear-search" id="clearSearchNoMeal"></i>
                        </div>
                        <div class="search-result-count" id="noMealSearchCount"></div>
                    </div>
                    
                    <div class="employee-list drop-zone" id="noMealList" data-type="no-meal">
                        @forelse($noMeal as $emp)
                            <div class="employee-card" 
                                 data-id="{{ $emp->id }}" 
                                 data-name="{{ strtolower($emp->name) }}" 
                                 data-job="{{ $emp->job_title ?? '' }}" 
                                 data-department="{{ $emp->department->name ?? '' }}" 
                                 data-project="{{ $emp->project->name ?? '' }}"
                                 data-currency="{{ $emp->currency ?? '' }}">
                                <div class="employee-name">{{ $emp->name }}</div>
                                <div class="employee-info">
                                    @if($emp->job_title)
                                        <span><i class="fas fa-briefcase"></i> {{ $emp->job_title }}</span>
                                    @endif
                                    @if($emp->id)
                                        <span><i class="fas fa-id-card"></i> EMP-{{ $emp->id }}</span>
                                    @endif
                                    @if($emp->department)
                                        <span class="badge-department">
                                            <i class="fas fa-building"></i> {{ $emp->department->name }}
                                        </span>
                                    @endif
                                    @if($emp->project)
                                        <span class="badge-project">
                                            <i class="fas fa-project-diagram"></i> {{ $emp->project->name }}
                                        </span>
                                    @endif
                                    @if($emp->currency)
                                        <span class="badge-currency">
                                            <i class="fas fa-coins"></i> {{ $emp->currency }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-message">
                                <i class="fas fa-users-slash"></i>
                                <div>لا يوجد موظفين</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- أزرار الحفظ والطباعة -->
        <div class="row">
            <div class="col-12 text-center">
                <button id="saveButton" class="btn btn-save btn-lg">
                    <i class="fas fa-save me-2"></i> حفظ التغييرات وتسجيل الوجبات
                </button>
                <button id="printReport" class="btn btn-print btn-lg ms-2">
                    <i class="fas fa-print me-2"></i> طباعة التقرير
                </button>
                <button id="resetButton" class="btn btn-secondary btn-lg ms-2">
                    <i class="fas fa-undo me-2"></i> إعادة تعيين
                </button>
            </div>
        </div>
    </div>
</div>

<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    let draggedItem = null;
    let originalData = null;
    let currentProjectId = null;
    
    // تهيئة Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        allowClear: true,
        language: { noResults: () => "لا توجد نتائج" }
    });
    
    // ========== كولابس سعر الوجبة ==========
    let isCollapsed = true; // البداية مقفول
    
    $('#collapseHeader').on('click', function() {
        if (isCollapsed) {
            $('#collapseBody').addClass('show');
            $('#collapseIcon').addClass('rotated');
            isCollapsed = false;
        } else {
            $('#collapseBody').removeClass('show');
            $('#collapseIcon').removeClass('rotated');
            isCollapsed = true;
        }
    });
    
    // ========== وظائف البحث ==========
    function setupSearch(searchInputId, listId, countSpanId, clearBtnId) {
        const searchInput = $(`#${searchInputId}`);
        const list = $(`#${listId}`);
        const clearBtn = $(`#${clearBtnId}`);
        
        function filterEmployees() {
            const searchTerm = searchInput.val().toLowerCase().trim();
            const cards = list.find('.employee-card');
            let visibleCount = 0;
            
            if (searchTerm === '') {
                cards.removeClass('hidden').show();
                visibleCount = cards.length;
                clearBtn.hide();
            } else {
                cards.each(function() {
                    const name = $(this).data('name') || '';
                    const job = $(this).data('job') || '';
                    const department = $(this).data('department') || '';
                    const project = $(this).data('project') || '';
                    
                    if (name.includes(searchTerm) || job.includes(searchTerm) || department.includes(searchTerm) || project.includes(searchTerm)) {
                        $(this).removeClass('hidden').show();
                        visibleCount++;
                    } else {
                        $(this).addClass('hidden').hide();
                    }
                });
                clearBtn.show();
            }
            
            const totalCards = cards.length;
            $(`#${countSpanId}`).html(searchTerm === '' ? '' : `🔍 تم العثور على ${visibleCount} من ${totalCards}`);
            
            const visibleCards = list.find('.employee-card:visible');
            const emptyMessage = list.find('.empty-message');
            
            if (visibleCards.length === 0 && searchTerm !== '') {
                if (emptyMessage.length === 0) {
                    list.append(`<div class="empty-message search-empty-message"><i class="fas fa-search"></i><div>لا توجد نتائج مطابقة لـ "${escapeHtml(searchTerm)}"</div></div>`);
                } else if (!emptyMessage.hasClass('search-empty-message')) {
                    emptyMessage.html(`<i class="fas fa-search"></i><div>لا توجد نتائج مطابقة لـ "${escapeHtml(searchTerm)}"</div>`).addClass('search-empty-message');
                }
            } else {
                list.find('.search-empty-message').remove();
                if (visibleCards.length === 0 && totalCards === 0 && list.find('.empty-message:not(.search-empty-message)').length === 0) {
                    list.append(`<div class="empty-message"><i class="fas fa-users-slash"></i><div>لا يوجد موظفين</div></div>`);
                }
            }
        }
        
        searchInput.on('input', filterEmployees);
        clearBtn.on('click', function(e) {
            e.stopPropagation();
            searchInput.val('').trigger('input');
            clearBtn.hide();
            searchInput.focus();
        });
        filterEmployees();
    }
    
    setupSearch('searchHasMeal', 'hasMealList', 'hasMealSearchCount', 'clearSearchHasMeal');
    setupSearch('searchNoMeal', 'noMealList', 'noMealSearchCount', 'clearSearchNoMeal');
    
    // حفظ البيانات الأصلية
    function saveOriginalData() {
        originalData = { hasMeal: [], noMeal: [] };
        $('#hasMealList .employee-card').each(function() { originalData.hasMeal.push($(this).data('id')); });
        $('#noMealList .employee-card').each(function() { originalData.noMeal.push($(this).data('id')); });
    }
    
    // تحديث الأعداد
    function updateCounts() {
        const hasMealCount = $('#hasMealList .employee-card').length;
        const noMealCount = $('#noMealList .employee-card').length;
        $('#hasMealCount').text(hasMealCount + ' موظف');
        $('#noMealCount').text(noMealCount + ' موظف');
        $('#searchHasMeal').trigger('input');
        $('#searchNoMeal').trigger('input');
    }
    
    // Drag & Drop
    function makeDraggable() {
        $('.employee-card').off('dragstart dragend').each(function() {
            this.setAttribute('draggable', 'true');
            $(this).on('dragstart', function(e) {
                draggedItem = this;
                $(this).addClass('dragging');
                e.originalEvent.dataTransfer.setData('text/plain', $(this).data('id'));
                e.originalEvent.dataTransfer.effectAllowed = 'move';
            }).on('dragend', function() {
                $(this).removeClass('dragging');
                draggedItem = null;
                $('.drop-zone').removeClass('drag-over');
            });
        });
    }
    
    function setupDropZones() {
        $('.drop-zone').off('dragover dragleave drop');
        $('.drop-zone').on('dragover', function(e) {
            e.preventDefault();
            e.originalEvent.dataTransfer.dropEffect = 'move';
            $(this).addClass('drag-over');
        }).on('dragleave', function() {
            $(this).removeClass('drag-over');
        }).on('drop', function(e) {
            e.preventDefault();
            $(this).removeClass('drag-over');
            if (!draggedItem) return;
            const targetList = $(this);
            const sourceList = $(draggedItem).parent();
            if (sourceList[0] === targetList[0]) return;
            targetList.append(draggedItem);
            removeEmptyMessages(targetList);
            checkAndAddEmptyMessage(sourceList);
            updateCounts();
        });
    }
    
    function removeEmptyMessages(list) { list.find('.empty-message').remove(); }
    function checkAndAddEmptyMessage(list) {
        if (list.children('.employee-card').length === 0 && list.find('.empty-message').length === 0) {
            list.append(`<div class="empty-message"><i class="fas fa-users-slash"></i><div>لا يوجد موظفين</div></div>`);
        }
    }
    
    function initDragAndDrop() { makeDraggable(); setupDropZones(); }
    
    function showLoading(show) { show ? $('#loadingOverlay').fadeIn(200) : $('#loadingOverlay').fadeOut(200); }
    
    function showMessage(message, type = 'success') {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
        const alert = $(`<div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 10000; min-width: 300px; box-shadow: 0 3px 10px rgba(0,0,0,0.2);"><i class="fas fa-${icon} me-2"></i>${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`);
        $('body').append(alert);
        setTimeout(() => alert.fadeOut(300, () => alert.remove()), 3000);
    }
    
    // تحميل أسعار الوجبة للمشروع المختار
    function loadMealValues(projectId) {
        if (!projectId) {
            $('#mealValueRow').hide();
            return;
        }
        
        $.ajax({
            url: '{{ route("employee-meals.get-meal-settings") }}',
            method: 'GET',
            data: { project_id: projectId },
            success: function(response) {
                if (response.settings) {
                    $('#mealAmountLYD').val(response.settings.LYD || 0);
                } else {
                    $('#mealAmountLYD').val(0);
                }
                $('#mealValueRow').show();
            },
            error: function() {
                $('#mealAmountLYD').val(0);
                $('#mealValueRow').show();
            }
        });
    }
    
    // حفظ أسعار الوجبة
    $('#saveMealValueBtn').on('click', function() {
        if (!currentProjectId) {
            showMessage('الرجاء اختيار مشروع أولاً', 'error');
            return;
        }
        
        const lydAmount = $('#mealAmountLYD').val();
        const settings = [];
        
        if (lydAmount && lydAmount > 0) {
            settings.push({ currency: 'LYD', amount: lydAmount });
        }
        
        showLoading(true);
        
        $.ajax({
            url: '{{ route("employee-meals.save-meal-settings") }}',
            method: 'POST',
            data: {
                project_id: currentProjectId,
                settings: settings,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showMessage('✅ تم حفظ أسعار بدل الوجبة بنجاح');
                }
            },
            error: function() {
                showMessage('❌ حدث خطأ أثناء حفظ الأسعار', 'error');
            },
            complete: function() { showLoading(false); }
        });
    });
    
    // حفظ التغييرات الرئيسية (توزيع الموظفين)
    $('#saveButton').on('click', function() {
        const hasMealIds = [];
        const noMealIds = [];
        
        $('#hasMealList .employee-card').each(function() { hasMealIds.push($(this).data('id')); });
        $('#noMealList .employee-card').each(function() { noMealIds.push($(this).data('id')); });
        
        if (!currentProjectId) {
            showMessage('⚠️ الرجاء اختيار المشروع أولاً', 'error');
            return;
        }
        
        showLoading(true);
        
        $.ajax({
            url: '{{ route("employee-meals.update") }}',
            method: 'POST',
            data: {
                employee_ids: hasMealIds,
                no_meal_ids: noMealIds,
                project_id: currentProjectId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showMessage('✅ تم حفظ التغييرات وتسجيل الوجبات بنجاح');
                    saveOriginalData();
                }
            },
            error: function() {
                showMessage('❌ حدث خطأ أثناء حفظ التغييرات', 'error');
            },
            complete: function() { showLoading(false); }
        });
    });
    
    function escapeHtml(text) { if (!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
    
    // تحميل الموظفين حسب الفلتر
    function loadEmployeesByFilter() {
        const departmentId = $('#departmentFilter').val();
        const projectId = $('#projectFilter').val();
        
        if (!projectId) {
            $('#mealValueRow').hide();
            currentProjectId = null;
        } else {
            currentProjectId = projectId;
            loadMealValues(projectId);
        }
        
        showLoading(true);
        
        $.ajax({
            url: '{{ route("employee-meals.filter") }}',
            method: 'GET',
            data: { department_id: departmentId, project_id: projectId },
            success: function(response) {
                updateEmployeeLists(response.hasMeal, response.noMeal);
                saveOriginalData();
                updateCounts();
                initDragAndDrop();
                $('#searchHasMeal').val('').trigger('input');
                $('#searchNoMeal').val('').trigger('input');
            },
            error: function() { showMessage('❌ حدث خطأ في تحميل البيانات', 'error'); },
            complete: function() { showLoading(false); }
        });
    }
    
    function updateEmployeeLists(hasMealEmployees, noMealEmployees) {
        $('#hasMealList').html(renderEmployeeCards(hasMealEmployees));
        $('#noMealList').html(renderEmployeeCards(noMealEmployees));
    }
    
    function renderEmployeeCards(employees) {
        if (!employees || employees.length === 0) {
            return `<div class="empty-message"><i class="fas fa-users-slash"></i><div>لا يوجد موظفين</div></div>`;
        }
        
        return employees.map(emp => `
            <div class="employee-card" 
                 data-id="${emp.id}" 
                 data-name="${escapeHtml(emp.name).toLowerCase()}" 
                 data-job="${escapeHtml(emp.job_title || '')}" 
                 data-department="${escapeHtml(emp.department?.name || '')}" 
                 data-project="${escapeHtml(emp.project?.name || '')}"
                 data-currency="${escapeHtml(emp.currency || '')}">
                <div class="employee-name">${escapeHtml(emp.name)}</div>
                <div class="employee-info">
                    ${emp.job_title ? `<span><i class="fas fa-briefcase"></i> ${escapeHtml(emp.job_title)}</span>` : ''}
                    ${emp.id ? `<span><i class="fas fa-id-card"></i> EMP-${emp.id}</span>` : ''}
                    ${emp.department ? `<span class="badge-department"><i class="fas fa-building"></i> ${escapeHtml(emp.department.name)}</span>` : ''}
                    ${emp.project ? `<span class="badge-project"><i class="fas fa-project-diagram"></i> ${escapeHtml(emp.project.name)}</span>` : ''}
                    ${emp.currency ? `<span class="badge-currency"><i class="fas fa-coins"></i> ${escapeHtml(emp.currency)}</span>` : ''}
                </div>
            </div>
        `).join('');
    }
    
    $('#applyFilter').on('click', function() { loadEmployeesByFilter(); });
    
    $('#resetButton').on('click', function() {
        if (confirm('هل أنت متأكد من إعادة تعيين التغييرات؟')) {
            loadEmployeesByFilter();
        }
    });
    
    // ========== طباعة التقرير ==========
    $('#printReport').on('click', function() {
        const departmentName = $('#departmentFilter option:selected').text() || 'جميع الأقسام';
        const projectName = $('#projectFilter option:selected').text() || 'جميع المشاريع';
        
        const hasMealEmployees = [], noMealEmployees = [];
        
        $('#hasMealList .employee-card').each(function() {
            hasMealEmployees.push({
                name: $(this).find('.employee-name').text(),
                id: $(this).data('id'),
                department: $(this).find('.badge-department').text().replace('🏢', '').trim() || '-',
                project: $(this).find('.badge-project').text().replace('📁', '').trim() || '-',
                currency: $(this).data('currency') || '-'
            });
        });
        
        $('#noMealList .employee-card').each(function() {
            noMealEmployees.push({
                name: $(this).find('.employee-name').text(),
                id: $(this).data('id'),
                department: $(this).find('.badge-department').text().replace('🏢', '').trim() || '-',
                project: $(this).find('.badge-project').text().replace('📁', '').trim() || '-',
                currency: $(this).data('currency') || '-'
            });
        });
        
        const lydValue = $('#mealAmountLYD').val() || 0;
        const currentDate = new Date().toLocaleDateString('ar-EG');
        
        const printWindow = window.open('', '_blank', 'width=1200,height=800');
        
        printWindow.document.write(`
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير وجبات الموظفين</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tajawal', 'Segoe UI', sans-serif; background: white; padding: 30px; color: #333; }
        .report-container { max-width: 1200px; margin: 0 auto; background: white; }
        .report-header { text-align: center; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 3px solid #28a745; }
        .company-name { font-size: 28px; font-weight: bold; color: #2c3e50; margin-bottom: 10px; }
        .report-title { font-size: 24px; color: #28a745; margin-bottom: 10px; }
        .report-date { color: #7f8c8d; font-size: 14px; }
        .filter-info { background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 30px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
        .filter-item { flex: 1; text-align: center; }
        .filter-label { font-weight: bold; color: #495057; margin-bottom: 5px; }
        .filter-value { color: #28a745; font-weight: 600; }
        .meal-values { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border-radius: 10px; margin-bottom: 30px; display: flex; justify-content: center; gap: 30px; }
        .meal-value-item { text-align: center; }
        .meal-value-item .currency { font-size: 14px; opacity: 0.9; }
        .meal-value-item .amount { font-size: 22px; font-weight: bold; }
        .summary-cards { display: flex; gap: 20px; margin-bottom: 40px; }
        .summary-card { flex: 1; color: white; padding: 20px; border-radius: 15px; text-align: center; }
        .summary-card.total { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .summary-card.has-meal { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .summary-card.no-meal { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }
        .summary-card h3 { font-size: 14px; margin-bottom: 10px; opacity: 0.9; }
        .summary-card .number { font-size: 36px; font-weight: bold; }
        .section-title { font-size: 20px; font-weight: bold; margin: 30px 0 20px; padding-right: 15px; border-right: 4px solid #28a745; }
        .employee-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .employee-table th { background: #f8f9fa; padding: 12px; text-align: center; border: 1px solid #dee2e6; font-weight: bold; }
        .employee-table td { padding: 10px; text-align: center; border: 1px solid #dee2e6; }
        .report-footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #dee2e6; text-align: center; color: #7f8c8d; font-size: 12px; }
        .signature { display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; }
        .signature-line { text-align: center; width: 200px; }
        .signature-line .line { border-top: 1px solid #333; margin-top: 30px; padding-top: 10px; }
        @media print { body { padding: 0; } }
    </style>
</head>
<body>
    <div class="report-container">
        <div class="report-header">
            <div class="company-name">{{ config('app.company_name', 'شركتك') }}</div>
            <div class="report-title">تقرير وجبات الموظفين</div>
            <div class="report-date">تاريخ التقرير: ${currentDate}</div>
        </div>
        
        <div class="filter-info">
            <div class="filter-item"><div class="filter-label">القسم:</div><div class="filter-value">${escapeHtml(departmentName)}</div></div>
            <div class="filter-item"><div class="filter-label">المشروع:</div><div class="filter-value">${escapeHtml(projectName)}</div></div>
            <div class="filter-item"><div class="filter-label">تاريخ الطباعة:</div><div class="filter-value">${currentDate}</div></div>
        </div>
        
        <div class="meal-values">
            <div class="meal-value-item"><div class="currency">بدل الوجبة لكل الموظفين (دينار ليبي)</div><div class="amount">${parseFloat(lydValue).toFixed(2)} LYD</div></div>
        </div>
        
        <div class="summary-cards">
            <div class="summary-card total"><h3>إجمالي الموظفين</h3><div class="number">${hasMealEmployees.length + noMealEmployees.length}</div></div>
            <div class="summary-card has-meal"><h3>✅ لهم وجبة</h3><div class="number">${hasMealEmployees.length}</div></div>
            <div class="summary-card no-meal"><h3>❌ ليس لهم وجبة</h3><div class="number">${noMealEmployees.length}</div></div>
        </div>
        
        <div class="section-title">✅ الموظفين الذين لهم وجبة</div>
        <table class="employee-table"><thead><tr><th>#</th><th>اسم الموظف</th><th>الرقم الوظيفي</th><th>القسم</th><th>المشروع</th><th>العملة</th></tr></thead><tbody>
            ${hasMealEmployees.map((emp, index) => `<tr><td>${index+1}</td><td>${escapeHtml(emp.name)}</td><td>EMP-${emp.id}</td><td>${escapeHtml(emp.department)}</td><td>${escapeHtml(emp.project)}</td><td>${escapeHtml(emp.currency)}</td></tr>`).join('')}
            ${hasMealEmployees.length === 0 ? '<tr><td colspan="6" style="text-align:center;">لا يوجد موظفين</td></tr>' : ''}
        </tbody></table>
        
        <div class="section-title">❌ الموظفين الذين ليس لهم وجبة</div>
        <table class="employee-table"><thead><tr><th>#</th><th>اسم الموظف</th><th>الرقم الوظيفي</th><th>القسم</th><th>المشروع</th><th>العملة</th></tr></thead><tbody>
            ${noMealEmployees.map((emp, index) => `<tr><td>${index+1}</td><td>${escapeHtml(emp.name)}</td><td>EMP-${emp.id}</td><td>${escapeHtml(emp.department)}</td><td>${escapeHtml(emp.project)}</td><td>${escapeHtml(emp.currency)}</td></tr>`).join('')}
            ${noMealEmployees.length === 0 ? '<tr><td colspan="6" style="text-align:center;">لا يوجد موظفين</td></tr>' : ''}
        </tbody></table>
        
        <div class="signature"><div class="signature-line"><div class="line">توقيع المدير</div></div><div class="signature-line"><div class="line">توقيع مسؤول الموارد البشرية</div></div></div>
        <div class="report-footer"><p>تم إنشاء هذا التقرير بواسطة نظام إدارة الموظفين</p><p>${new Date().toLocaleString('ar-EG')}</p></div>
    </div>
</body>
</html>
        `);
        
        printWindow.document.close();
        printWindow.onload = function() { printWindow.focus(); printWindow.print(); };
        printWindow.onafterprint = function() { printWindow.close(); };
        setTimeout(function() { printWindow.close(); }, 10000);
    });
    
    saveOriginalData();
    initDragAndDrop();
    $(document).on('dragend', () => $('.drop-zone').removeClass('drag-over'));
});
</script>
@endsection