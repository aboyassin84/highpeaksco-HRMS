@extends('layouts.app')

@section('title', 'التقرير المتقدم - الخصومات والمكافآت')

@section('content')

<style>
:root {
    --primary: #2c5aa0;
    --primary-light: #e8eff7;
    --secondary: #6c757d;
    --success: #28a745;
    --danger: #dc3545;
    --warning: #ffc107;
    --light: #f8f9fa;
    --dark: #343a40;
    --border: #dee2e6;
}

.report-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f7fa;
    min-height: 100vh;
}

.report-header {
    background: linear-gradient(135deg, var(--primary) 0%, #1e3a8a 100%);
    color: white;
    padding: 1.5rem 0;
    margin-bottom: 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.report-title {
    font-weight: 600;
    margin: 0;
    font-size: 1.8rem;
}

.stats-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
}

.stats-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.stats-icon.penalties { background: #ffe6e6; color: var(--danger); }
.stats-icon.bonuses { background: #e6f7e6; color: var(--success); }
.stats-icon.employees { background: #e6f0ff; color: var(--primary); }

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stats-label {
    color: var(--secondary);
    font-size: 0.9rem;
    font-weight: 500;
}

.filter-section {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.filter-label {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.form-control-custom {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 0.75rem;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    width: 100%;
    height: auto;
}

.form-control-custom:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

/* تحسينات للقوائم المنسدلة */
.select-custom {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.75rem center;
    background-repeat: no-repeat;
    background-size: 16px 12px;
    padding-right: 2.5rem;
}

.select-custom:focus {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%232c5aa0' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
}

.report-tabs {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 1.5rem;
}

.nav-tabs-custom {
    border-bottom: 2px solid var(--primary-light);
    padding: 0 1rem;
}

.nav-tabs-custom .nav-link {
    border: none;
    padding: 1rem 1.5rem;
    font-weight: 600;
    color: var(--secondary);
    background: transparent;
    border-bottom: 3px solid transparent;
    transition: all 0.3s ease;
}

.nav-tabs-custom .nav-link:hover {
    color: var(--primary);
    background: var(--primary-light);
}

.nav-tabs-custom .nav-link.active {
    color: var(--primary);
    border-bottom-color: var(--primary);
    background: transparent;
}

.table-section {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.table-custom {
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
}

.table-custom thead th {
    background: var(--primary-light);
    color: var(--primary);
    font-weight: 600;
    padding: 1rem;
    border: none;
    font-size: 0.9rem;
    text-align: center;
}

.table-custom tbody td {
    padding: 1rem;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
    text-align: center;
}

.table-custom tbody tr:hover {
    background: #f8fafc;
}

.loading-state {
    display: none;
    text-align: center;
    padding: 3rem;
}

.loading-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid var(--primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 1rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.btn-primary-custom {
    background: var(--primary);
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    color: white;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    cursor: pointer;
}

.btn-primary-custom:hover {
    background: #254b8c;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(44, 90, 160, 0.3);
    color: white;
}

.alert-custom {
    border: none;
    border-radius: 12px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
}

.alert-success-custom {
    background: #e6f7e6;
    color: #155724;
    border-left: 4px solid var(--success);
}

.alert-error-custom {
    background: #ffe6e6;
    color: #721c24;
    border-left: 4px solid var(--danger);
}

.alert-warning-custom {
    background: #fff3cd;
    color: #856404;
    border-left: 4px solid var(--warning);
}

.record-type {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.record-type.penalty { background: #ffe6e6; color: var(--danger); }
.record-type.bonus { background: #e6f7e6; color: var(--success); }

.pagination-custom .page-link {
    border: none;
    color: var(--primary);
    padding: 0.75rem 1rem;
    margin: 0 0.25rem;
    border-radius: 8px;
    font-weight: 600;
}

.pagination-custom .page-item.active .page-link {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.pagination-custom .page-link:hover {
    background: var(--primary-light);
    color: var(--primary);
}

@media (max-width: 768px) {
    .report-title {
        font-size: 1.4rem;
    }
    
    .stats-card {
        padding: 1rem;
    }
    
    .stats-number {
        font-size: 1.5rem;
    }
    
    .table-custom thead th,
    .table-custom tbody td {
        padding: 0.75rem 0.5rem;
        font-size: 0.85rem;
    }
    
    .nav-tabs-custom .nav-link {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
    }
    
    .form-control-custom {
        padding: 0.6rem;
    }
}
</style>

<div class="report-container">
    <!-- الهيدر -->
    <div class="report-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="report-title">
                        📊 التقرير المتقدم - الخصومات والمكافآت
                    </h1>
                    <p class="mb-0 opacity-75">نظام متكامل لمتابعة الخصومات والمكافآت</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group">
                        <button class="btn btn-outline-light btn-sm" onclick="refreshData()">
                            🔄 تحديث
                        </button>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- رسائل الحالة -->
        <div id="alertContainer"></div>

        <!-- الإحصائيات السريعة -->
        <div class="row" id="quickStats">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon penalties">
                        💰
                    </div>
                    <div class="stats-number text-danger" id="totalPenalties">0.00</div>
                    <div class="stats-label">إجمالي الخصومات</div>
                    <small class="text-muted" id="penaltiesCount">0 سجل</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon bonuses">
                        🎁
                    </div>
                    <div class="stats-number text-success" id="totalBonuses">0.00</div>
                    <div class="stats-label">إجمالي المكافآت</div>
                    <small class="text-muted" id="bonusesCount">0 سجل</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon employees">
                        👥
                    </div>
                    <div class="stats-number text-primary" id="affectedEmployees">0</div>
                    <div class="stats-label">موظف متأثر</div>
                    <small class="text-muted">إجمالي المستفيدين</small>
                </div>
            </div>
        </div>

        <!-- فلاتر البحث -->
        <!-- في ملف الـ Blade - تحديث الـ select للمشروع -->
<div class="col-lg-3 col-md-6">
    <label class="filter-label">🏢 المشروع</label>
    <select class="form-control form-control-custom select-custom" id="projectSelect" name="project_id">
        <option value="">اختر المشروع</option>
        @foreach($projects as $project)
            <option value="{{ $project->id }}" 
                    {{ $selected_project_id == $project->id ? 'selected' : '' }}>
                {{ $project->name }}
            </option>
        @endforeach
    </select>
</div>

        <!-- حالة التحميل -->
        <div class="loading-state" id="loadingState">
            <div class="loading-spinner"></div>
            <p class="text-muted">جاري تحميل البيانات...</p>
        </div>

        <!-- محتوى التقرير -->
        <div id="reportContent">
            
            <!-- زر اعتماد مكافأة الساعات الإضافية -->
<div class="text-end mb-3" id="overtimeBonusSection" style="display: none;">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOvertimeBonusModal">
        <i class="fas fa-clock me-1"></i> اعتماد مكافآت الساعات الإضافية
    </button>
</div>
            <div class="report-tabs">
                <ul class="nav nav-tabs nav-tabs-custom" id="reportTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="summary-tab" data-bs-toggle="tab" 
                                data-bs-target="#summary" type="button" role="tab">
                            📈 ملخص إجمالي
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="penalties-tab" data-bs-toggle="tab" 
                                data-bs-target="#penalties" type="button" role="tab">
                            💰 تفاصيل الخصومات
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bonuses-tab" data-bs-toggle="tab" 
                                data-bs-target="#bonuses" type="button" role="tab">
                            🎁 تفاصيل المكافآت
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-4" id="reportTabContent">
                    <!-- تبويب الملخص -->
                    <div class="tab-pane fade show active" id="summary" role="tabpanel">
                        <div class="table-section">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>الموظف</th>
                                            <th>أيام التأخير</th>
                                            <th>أيام الغياب</th>
                                            <th>ساعات إضافية</th>
                                            <th>إجمالي الخصومات</th>
                                            <th>إجمالي المكافآت</th>
                                        </tr>
                                    </thead>
                                    <tbody id="summaryTableBody">
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                📭 يرجى اختيار مشروع أولاً
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top">
                                <nav id="summaryPagination">
                                    <!-- Pagination سيتم تعبئته -->
                                </nav>
                            </div>
                        </div>
                    </div>

                    <!-- تبويب الخصومات -->
                    <div class="tab-pane fade" id="penalties" role="tabpanel">
                        <div class="table-section">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>الموظف</th>
                                            <th>نوع الخصم</th>
                                            <th>المبلغ</th>
                                            <th>التاريخ</th>
                                            <th>الملاحظات</th>
                                        </tr>
                                    </thead>
                                    <tbody id="penaltiesTableBody">
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                📭 يرجى اختيار مشروع أولاً
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top">
                                <nav id="penaltiesPagination">
                                    <!-- Pagination سيتم تعبئته -->
                                </nav>
                            </div>
                        </div>
                    </div>

                    <!-- تبويب المكافآت -->
                    <div class="tab-pane fade" id="bonuses" role="tabpanel">
                        <div class="table-section">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>الموظف</th>
                                            <th>نوع المكافأة</th>
                                            <th>المبلغ</th>
                                            <th>التاريخ</th>
                                            <th>الملاحظات</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bonusesTableBody">
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                📭 يرجى اختيار مشروع أولاً
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top">
                                <nav id="bonusesPagination">
                                    <!-- Pagination سيتم تعبئته -->
                                </nav>
                            </div>
                        </div>
                    </div>
                    
                    <!-- مودال مكافأة الساعات الإضافية -->
<!-- مودال مكافأة الساعات الإضافية -->
<div class="modal fade" id="addOvertimeBonusModal" tabindex="-1" aria-labelledby="addOvertimeBonusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">⏰ مكافأة ساعات إضافية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="addOvertimeBonusForm" method="POST" action="{{ route('reports.addOvertimeBonus') }}">
                    @csrf
                    <input type="hidden" name="employee_id" id="overtime_employee_id">
                    <input type="hidden" name="month" id="overtime_month">
                    <input type="hidden" name="bonus_type" value="overtime">

                    <!-- معلومات الموظف -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">📋 معلومات الموظف</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">الموظف:</label>
                                    <input type="text" class="form-control" id="overtime_employee_name" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">الراتب الأساسي:</label>
                                    <input type="text" class="form-control" id="overtime_base_salary" disabled>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="form-label">ساعات الشيفت:</label>
                                    <input type="text" class="form-control" id="overtime_shift_hours" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">تاريخ التعيين:</label>
                                    <input type="text" class="form-control" id="overtime_hire_date" disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- تفاصيل المكافأة -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">💰 تفاصيل المكافأة</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">عدد ساعات العمل الإضافي:</label>
                                    <input type="number" class="form-control" id="overtime_hours" name="hours" 
                                           step="0.5" min="0.5" required placeholder="أدخل عدد الساعات">
                                    <small class="text-muted">يمكنك إدخال كسور مثل 1.5 أو 2.5</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">نسبة المكافأة:</label>
                                    <select class="form-control" id="overtime_percentage" name="percentage" required>
                                        <option value="1">100% - ساعات عادية</option>
                                        <option value="1.5">150% - ساعات ليلية</option>
                                        <option value="2">200% - أيام العطل</option>
                                        <option value="2.5">250% - أعياد رسمية</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label class="form-label">سعر الساعة:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="overtime_hourly_rate" disabled>
                                        <span class="input-group-text">LYD/ساعة</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">قيمة المكافأة:</label>
                                    <div class="alert alert-info text-center">
                                        <h4 class="mb-0">
                                            <span id="overtime_calculated_amount">0.00</span>
                                            <span> LYD</span>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- معلومات إضافية -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">📝 معلومات إضافية</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">الملاحظات:</label>
                                <textarea class="form-control" id="overtime_notes" name="notes" rows="3" 
                                          placeholder="أدخل وصفاً للمكافأة..."></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">تاريخ التطبيق:</label>
                                <input type="date" class="form-control" name="applied_date" id="overtime_applied_date" required>
                                <small class="text-muted">تاريخ تطبيق المكافأة على الراتب</small>
                            </div>
                        </div>
                    </div>

                    <!-- ملخص الحساب -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">🧮 ملخص الحساب</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <small class="text-muted d-block">الراتب الأساسي</small>
                                    <strong id="summary_base_salary">0.00 LYD</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">سعر الساعة</small>
                                    <strong id="summary_hourly_rate">0.00 LYD</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">الساعات × النسبة</small>
                                    <strong id="summary_hours_calc">0 × 100%</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">الإجمالي</small>
                                    <strong class="text-success" id="summary_total">0.00 LYD</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success w-50 me-2">
                            <i class="fas fa-save me-1"></i> 💾 حفظ المكافأة
                        </button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> ❌ إغلاق
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
// المتغيرات العامة
let currentPage = {
    summary: 1,
    penalties: 1,
    bonuses: 1
};

const perPage = 50;
let currentReportData = {};

// تحميل البيانات عند فتح الصفحة
$(document).ready(function() {
    console.log('Document ready - Initializing Advanced Report...');
    
    // إذا كان هناك مشروع محدد مسبقاً، تحميل البيانات تلقائياً
    const projectId = $('#projectSelect').val();
    if (projectId) {
        loadQuickStats();
        loadReportData();
    }
    
    // إعداد event listeners
    setupEventListeners();
});

// إعداد event listeners
function setupEventListeners() {
    // زر عرض التقرير
    $('#loadReportBtn').on('click', function() {
        loadReportData();
    });

    // Enter في أي حقل
    $('.form-control-custom, #monthSelect').on('keypress', function(e) {
        if (e.which === 13) {
            loadReportData();
        }
    });

    // عند تغيير المشروع - تحديث الأقسام والموظفين تلقائياً
    $('#projectSelect').on('change', function() {
        const projectId = $(this).val();
        console.log('Project changed:', projectId);
        
        if (projectId) {
            updateDepartmentsAndEmployees(projectId);
        } else {
            resetDepartmentsAndEmployees();
            clearReportTables();
        }
    });

    // عند تغيير القسم - تحديث الموظفين تلقائياً
    $('#departmentSelect').on('change', function() {
        const projectId = $('#projectSelect').val();
        const departmentId = $(this).val();
        
        if (projectId) {
            if (departmentId && departmentId !== 'all') {
                updateEmployees(projectId, departmentId);
            } else {
                updateEmployees(projectId, 'all');
            }
        }
    });

    // تغيير التبويبات
    $('#reportTabs button').on('click', function() {
        const target = $(this).data('bsTarget');
        const type = target.replace('#', '');
        if (currentReportData[type]) {
            // إذا كانت البيانات محملة مسبقاً، فقط اعرضها
            updateReportContent(currentReportData, type);
        } else if ($('#projectSelect').val()) {
            // إذا لم تكن محملة، حملها
            loadReportData(currentPage[type], type);
        }
    });
}

// تحديث الأقسام والموظفين عند تغيير المشروع
// تأكد من أن هذه الدالة تعمل بشكل صحيح
function updateDepartmentsAndEmployees(projectId) {
    console.log('Updating departments and employees for project:', projectId);
    showLoading();
    
    $.ajax({
        url: '{{ route("advanced_reports.dynamic_data") }}',
        type: 'GET',
        data: {
            project_id: projectId,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            hideLoading();
            console.log('Dynamic data response:', response);
            
            if (response.success) {
                // تحديث الأقسام
                const departmentSelect = $('#departmentSelect');
                departmentSelect.empty().append('<option value="all">جميع الأقسام</option>');
                
                if (response.data.departments && response.data.departments.length > 0) {
                    response.data.departments.forEach(function(dept) {
                        departmentSelect.append(new Option(dept.name, dept.id));
                    });
                }
                
                // تحديث الموظفين
                const employeeSelect = $('#employeeSelect');
                employeeSelect.empty().append('<option value="">كل الموظفين</option>');
                
                if (response.data.employees && response.data.employees.length > 0) {
                    response.data.employees.forEach(function(emp) {
                        const text = emp.job_number ? `${emp.name} - ${emp.job_number}` : emp.name;
                        const option = new Option(text, emp.id);
                        
                        // إضافة data attributes للمودال
                        $(option).data('base-salary', emp.base_salary || 0)
                                .data('shift-hours', emp.shift_hours || 8)
                                .data('currency', emp.currency || 'LYD')
                                .data('hire-date', emp.hire_date || '')
                                .data('employee-name', emp.name);
                        
                        employeeSelect.append(option);
                    });
                }
                
                // تحميل التقرير تلقائياً بعد تحديث البيانات
                console.log('Auto-loading report after department/employee update');
                setTimeout(() => {
                    loadReportData();
                }, 300);
                
            } else {
                console.error('Failed to load dynamic data:', response.message);
                showAlert('error', response.message || 'فشل في جلب البيانات');
            }
        },
        error: function(xhr, status, error) {
            hideLoading();
            console.error('AJAX Error:', error);
            showAlert('error', 'حدث خطأ في تحديث البيانات');
        }
    });
}
// تحديث الموظفين فقط عند تغيير القسم
function updateEmployees(projectId, departmentId) {
    $.ajax({
        url: '{{ route("advanced_reports.dynamic_data") }}',
        type: 'GET',
        data: {
            project_id: projectId,
            department_id: departmentId,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                const employeeSelect = $('#employeeSelect');
                const currentEmployeeId = employeeSelect.val();
                employeeSelect.empty().append('<option value="">كل الموظفين</option>');
                
                if (response.data.employees && response.data.employees.length > 0) {
                    response.data.employees.forEach(function(emp) {
                        const text = emp.job_number ? `${emp.name} - ${emp.job_number}` : emp.name;
                        employeeSelect.append(new Option(text, emp.id));
                    });
                    
                    // إعادة اختيار الموظف إذا كان موجوداً في القائمة الجديدة
                    if (currentEmployeeId && response.data.employees.some(emp => emp.id == currentEmployeeId)) {
                        employeeSelect.val(currentEmployeeId);
                    }
                }
                
                // تحميل التقرير تلقائياً
                loadReportData();
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            showAlert('error', 'حدث خطأ في تحديث الموظفين');
        }
    });
}

// إعادة تعيين الأقسام والموظفين
function resetDepartmentsAndEmployees() {
    $('#departmentSelect').empty().append('<option value="all">جميع الأقسام</option>');
    $('#employeeSelect').empty().append('<option value="">كل الموظفين</option>');
}

// الحصول على الفلاتر الحالية
function getCurrentFilters() {
    const projectId = $('#projectSelect').val();
    
    return {
        project_id: projectId || '',
        department_id: $('#departmentSelect').val(),
        employee_id: $('#employeeSelect').val(),
        month: $('#monthSelect').val(),
        _token: '{{ csrf_token() }}'
    };
}

// تحميل الإحصائيات السريعة
function loadQuickStats() {
    const filters = getCurrentFilters();
    
    if (!filters.project_id) {
        clearReportTables();
        return;
    }
    
    $.ajax({
        url: '{{ route("advanced_reports.penalties_bonuses.stats") }}',
        type: 'GET',
        data: filters,
        success: function(response) {
            if (response.success) {
                updateQuickStats(response.stats);
            } else {
                clearReportTables();
            }
        },
        error: function(xhr, status, error) {
            console.error('Stats AJAX Error:', error);
        }
    });
}

// تحديث الإحصائيات السريعة في الواجهة
function updateQuickStats(stats) {
    $('#totalPenalties').text(parseFloat(stats.total_penalties || 0).toFixed(2));
    $('#totalBonuses').text(parseFloat(stats.total_bonuses || 0).toFixed(2));
    $('#affectedEmployees').text(stats.affected_employees || 0);
    $('#penaltiesCount').text((stats.penalties_count || 0) + ' سجل');
    $('#bonusesCount').text((stats.bonuses_count || 0) + ' سجل');
}

// تحميل بيانات التقرير مع تحسينات الأداء
function loadReportData(page = 1, type = 'summary') {
    const filters = getCurrentFilters();
    
    if (!filters.project_id) {
        showAlert('warning', '⚠️ يرجى اختيار مشروع أولاً');
        clearReportTables();
        return;
    }
    
    showLoading();
    
    filters.page = page;
    filters.per_page = perPage;
    
    currentPage[type] = page;

    $.ajax({
        url: '{{ route("advanced_reports.penalties_bonuses.data") }}',
        type: 'GET',
        data: filters,
        success: function(response) {
            hideLoading();
            
            if (response.success) {
                // حفظ البيانات الحالية للاستخدام اللاحق
                currentReportData = response.data;
                updateReportContent(response.data, type);
                loadQuickStats(); // تحديث الإحصائيات بعد تحميل البيانات
                showAlert('success', 'تم تحميل البيانات بنجاح');
            } else {
                showAlert('error', response.message || 'حدث خطأ في جلب البيانات');
                clearReportTables();
            }
        },
        error: function(xhr, status, error) {
            hideLoading();
            console.error('Report AJAX Error:', error);
            showAlert('error', 'حدث خطأ في الاتصال بالخادم');
            clearReportTables();
        }
    });
}

// تحديث محتوى التقرير مع تحسينات العرض
function updateReportContent(data, type) {
    if (!data) {
        showAlert('error', 'لا توجد بيانات للعرض');
        return;
    }
    
    switch(type) {
        case 'summary':
            updateSummaryTable(data.summary);
            break;
        case 'penalties':
            updatePenaltiesTable(data.penalties);
            break;
        case 'bonuses':
            updateBonusesTable(data.bonuses);
            break;
    }
}

// تحديث جدول الملخص مع تحسينات الأداء
function updateSummaryTable(summaryData) {
    const tbody = $('#summaryTableBody');
    tbody.empty();
    
    if (!summaryData || !summaryData.data || summaryData.data.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    📭 لا توجد بيانات للعرض للفلاتر المحددة
                </td>
            </tr>
        `);
        return;
    }
    
    let totalLateDays = 0;
    let totalAbsenceDays = 0;
    let totalOvertimeHours = 0;
    let totalPenalties = 0;
    let totalBonuses = 0;
    
    summaryData.data.forEach((item, index) => {
        totalLateDays += item.total_late_days || 0;
        totalAbsenceDays += item.total_absence_days || 0;
        totalOvertimeHours += item.total_overtime_hours || 0;
        totalPenalties += item.total_penalties || 0;
        totalBonuses += item.total_bonuses || 0;
        
        const row = `
            <tr>
                <td>${(currentPage.summary - 1) * perPage + index + 1}</td>
                <td class="text-start">
                    <strong>${item.name || 'غير معروف'}</strong>
                    ${item.job_number ? `<br><small class="text-muted">${item.job_number}</small>` : ''}
                </td>
                <td>
                    ${item.total_late_days > 0 ? 
                        `<span class="badge bg-warning">${item.total_late_days}</span>` : 
                        '<span class="text-muted">-</span>'}
                </td>
                <td>
                    ${item.total_absence_days > 0 ? 
                        `<span class="badge bg-danger">${item.total_absence_days}</span>` : 
                        '<span class="text-muted">-</span>'}
                </td>
                <td>
                    ${item.total_overtime_hours > 0 ? 
                        `<span class="badge bg-success">${parseFloat(item.total_overtime_hours).toFixed(2)}</span>` : 
                        '<span class="text-muted">-</span>'}
                </td>
                <td class="fw-bold text-danger">
                    ${item.total_penalties > 0 ? parseFloat(item.total_penalties).toFixed(2) : '-'}
                </td>
                <td class="fw-bold text-success">
                    ${item.total_bonuses > 0 ? parseFloat(item.total_bonuses).toFixed(2) : '-'}
                </td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // إضافة صف المجموع
    tbody.append(`
        <tr class="table-active fw-bold">
            <td colspan="2" class="text-start">المجموع</td>
            <td>${totalLateDays}</td>
            <td>${totalAbsenceDays}</td>
            <td>${parseFloat(totalOvertimeHours).toFixed(2)}</td>
            <td class="text-danger">${parseFloat(totalPenalties).toFixed(2)}</td>
            <td class="text-success">${parseFloat(totalBonuses).toFixed(2)}</td>
        </tr>
    `);
    
    if (summaryData.pagination) {
        updatePagination('summaryPagination', summaryData.pagination, 'summary');
    }
}

// تحديث جدول الخصومات
function updatePenaltiesTable(penaltiesData) {
    const tbody = $('#penaltiesTableBody');
    tbody.empty();
    
    if (!penaltiesData || !penaltiesData.data || penaltiesData.data.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    📭 لا توجد خصومات للعرض للفلاتر المحددة
                </td>
            </tr>
        `);
        return;
    }
    
    let totalAmount = 0;
    
    penaltiesData.data.forEach((item, index) => {
        const penaltyType = getPenaltyType(item);
        const amount = parseFloat(item.amount || 0);
        totalAmount += amount;
        
        const row = `
            <tr>
                <td>${(currentPage.penalties - 1) * perPage + index + 1}</td>
                <td class="text-start">
                    <strong>${item.employee?.name || 'غير معروف'}</strong>
                    ${item.employee?.job_number ? `<br><small class="text-muted">${item.employee.job_number}</small>` : ''}
                </td>
                <td>
                    <span class="record-type penalty">${penaltyType}</span>
                </td>
                <td class="text-danger fw-bold">${amount.toFixed(2)}</td>
                <td>
                    <span class="badge bg-secondary">${formatDate(item.applied_date) || '-'}</span>
                </td>
                <td class="text-start">${item.notes || '-'}</td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // إضافة صف المجموع
    tbody.append(`
        <tr class="table-active fw-bold">
            <td colspan="3" class="text-start">المجموع</td>
            <td class="text-danger">${totalAmount.toFixed(2)}</td>
            <td colspan="2"></td>
        </tr>
    `);
    
    if (penaltiesData.pagination) {
        updatePagination('penaltiesPagination', penaltiesData.pagination, 'penalties');
    }
}

// تحديث جدول المكافآت
function updateBonusesTable(bonusesData) {
    const tbody = $('#bonusesTableBody');
    tbody.empty();
    
    if (!bonusesData || !bonusesData.data || bonusesData.data.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    📭 لا توجد مكافآت للعرض للفلاتر المحددة
                </td>
            </tr>
        `);
        return;
    }
    
    let totalAmount = 0;
    
    bonusesData.data.forEach((item, index) => {
        const bonusType = getBonusType(item.bonus_type);
        const amount = parseFloat(item.amount || 0);
        totalAmount += amount;
        
        const row = `
            <tr>
                <td>${(currentPage.bonuses - 1) * perPage + index + 1}</td>
                <td class="text-start">
                    <strong>${item.employee?.name || 'غير معروف'}</strong>
                    ${item.employee?.job_number ? `<br><small class="text-muted">${item.employee.job_number}</small>` : ''}
                </td>
                <td>
                    <span class="record-type bonus">${bonusType}</span>
                </td>
                <td class="text-success fw-bold">${amount.toFixed(2)}</td>
                <td>
                    <span class="badge bg-secondary">${formatDate(item.applied_date) || '-'}</span>
                </td>
                <td class="text-start">${item.notes || '-'}</td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // إضافة صف المجموع
    tbody.append(`
        <tr class="table-active fw-bold">
            <td colspan="3" class="text-start">المجموع</td>
            <td class="text-success">${totalAmount.toFixed(2)}</td>
            <td colspan="2"></td>
        </tr>
    `);
    
    if (bonusesData.pagination) {
        updatePagination('bonusesPagination', bonusesData.pagination, 'bonuses');
    }
}

// دالة مساعدة لتنسيق التاريخ
function formatDate(dateString) {
    if (!dateString) return null;
    const date = new Date(dateString);
    return date.toLocaleDateString('ar-EG');
}

// تحديد نوع الخصم
function getPenaltyType(penalty) {
    if (!penalty) return '_____';
    
    if (penalty.penalty && penalty.penalty.name) {
        return penalty.penalty.name;
    } else if (penalty.notes && penalty.notes.includes('غياب بخصم')) {
        return 'غياب';
    } else if (penalty.notes && penalty.notes.includes('انصراف مبكر')) {
        return 'انصراف مبكر';
    } else if (penalty.notes && penalty.notes.includes('تأخير')) {
        return 'تأخير';
    }
    return penalty.notes || 'أخرى';
}

// تحديد نوع المكافأة
function getBonusType(bonusType) {
    const types = {
        'overtime': 'عمل إضافي',
        'holiday': 'عمل في إجازة',
        'manual': 'مكافأة خاصة',
        'bonus': 'مكافأة'
    };
    return types[bonusType] || 'نوع غير معروف';
}

// تحديث Pagination مع تحسينات
function updatePagination(containerId, pagination, type) {
    const container = $('#' + containerId);
    container.empty();
    
    if (!pagination || pagination.last_page <= 1) return;
    
    let paginationHtml = `
        <ul class="pagination pagination-custom justify-content-center mb-0">
    `;
    
    // زر السابق
    if (pagination.current_page > 1) {
        paginationHtml += `
            <li class="page-item">
                <a class="page-link" href="javascript:void(0)" onclick="loadReportData(${pagination.current_page - 1}, '${type}')">
                    ‹ السابق
                </a>
            </li>
        `;
    }
    
    // أرقام الصفحات
    const startPage = Math.max(1, pagination.current_page - 2);
    const endPage = Math.min(pagination.last_page, pagination.current_page + 2);
    
    for (let i = startPage; i <= endPage; i++) {
        if (i === pagination.current_page) {
            paginationHtml += `
                <li class="page-item active">
                    <span class="page-link">${i}</span>
                </li>
            `;
        } else {
            paginationHtml += `
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="loadReportData(${i}, '${type}')">
                        ${i}
                    </a>
                </li>
            `;
        }
    }
    
    // زر التالي
    if (pagination.current_page < pagination.last_page) {
        paginationHtml += `
            <li class="page-item">
                <a class="page-link" href="javascript:void(0)" onclick="loadReportData(${pagination.current_page + 1}, '${type}')">
                    التالي ›
                </a>
            </li>
        `;
    }
    
    // معلومات الصفحة
    paginationHtml += `
        </ul>
        <div class="text-center mt-2 text-muted">
            عرض ${pagination.per_page} من أصل ${pagination.total} سجل
        </div>
    `;
    
    container.html(paginationHtml);
}

// دالة لتفريغ الجداول
function clearReportTables() {
    $('#summaryTableBody, #penaltiesTableBody, #bonusesTableBody').empty().append(`
        <tr>
            <td colspan="7" class="text-center text-muted py-4">
                📭 يرجى اختيار مشروع أولاً
            </td>
        </tr>
    `);
    
    // إعادة تعيين الإحصائيات
    updateQuickStats({
        total_penalties: 0,
        penalties_count: 0,
        total_bonuses: 0,
        bonuses_count: 0,
        affected_employees: 0
    });
    
    // إخفاء Pagination
    $('#summaryPagination, #penaltiesPagination, #bonusesPagination').empty();
}

// إظهار حالة التحميل
function showLoading() {
    $('#loadingState').show();
    $('#reportContent').hide();
}

// إخفاء حالة التحميل
function hideLoading() {
    $('#loadingState').hide();
    $('#reportContent').show();
}

// إظهار التنبيهات
function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success-custom' : 
                      type === 'warning' ? 'alert-warning-custom' : 'alert-error-custom';
    const icon = type === 'success' ? '✅' : 
                type === 'warning' ? '⚠️' : '❌';
    
    const alertHtml = `
        <div class="alert-custom ${alertClass}">
            <div class="d-flex align-items-center">
                <span class="me-2">${icon}</span>
                <span>${message}</span>
            </div>
        </div>
    `;
    
    $('#alertContainer').html(alertHtml);
    
    // إزالة التنبيه تلقائياً بعد 5 ثواني
    setTimeout(() => {
        $('#alertContainer').empty();
    }, 5000);
}

// تحديث البيانات
function refreshData() {
    const projectId = $('#projectSelect').val();
    if (!projectId) {
        showAlert('warning', '⚠️ يرجى اختيار مشروع أولاً');
        return;
    }
    
    loadQuickStats();
    const activeTab = $('.nav-tabs-custom .nav-link.active').attr('id');
    let type = 'summary';
    
    if (activeTab === 'penalties-tab') type = 'penalties';
    else if (activeTab === 'bonuses-tab') type = 'bonuses';
    
    loadReportData(currentPage[type], type);
    showAlert('success', 'تم تحديث البيانات بنجاح');
}


// تهيئة مودال مكافأة الساعات الإضافية مع البيانات الحقيقية
$('#addOvertimeBonusModal').on('show.bs.modal', function () {
    console.log('Modal opening...'); // للتتبع
    
    const selectedEmployeeId = $('#employeeSelect').val();
    const selectedOption = $('#employeeSelect option:selected');
    
    console.log('Selected Employee ID:', selectedEmployeeId);
    console.log('Selected Option:', selectedOption);
    
    if (!selectedEmployeeId) {
        console.log('No employee selected');
        showAlert('warning', '⚠️ يرجى اختيار موظف أولاً');
        return;
    }

    // جلب بيانات الموظف من الـ data attributes
    const baseSalary = parseFloat(selectedOption.data('base-salary')) || 0;
    const shiftHours = parseFloat(selectedOption.data('shift-hours')) || 8;
    const currency = selectedOption.data('currency') || 'LYD';
    const hireDate = selectedOption.data('hire-date') || '';
    const employeeName = selectedOption.data('employee-name') || selectedOption.text();
    const month = $('#monthSelect').val();

    console.log('Employee Data:', {
        baseSalary,
        shiftHours,
        currency,
        hireDate,
        employeeName,
        month
    });

    // تعبئة البيانات في المودال
    $('#overtime_employee_id').val(selectedEmployeeId);
    $('#overtime_employee_name').val(employeeName);
    $('#overtime_month').val(month);
    $('#overtime_base_salary').val(baseSalary.toFixed(2));
    $('#overtime_shift_hours').val(shiftHours);
    $('#overtime_hire_date').val(hireDate ? new Date(hireDate).toLocaleDateString('ar-EG') : 'غير محدد');

    // تعيين تاريخ اليوم كافتراضي مع التحقق من تاريخ التعيين
    const today = new Date().toISOString().split('T')[0];
    let minDate = today;
    
    if (hireDate) {
        minDate = hireDate;
    }
    
    $('#overtime_applied_date').val(today).attr('min', minDate);

    // إعادة تعيين الحقول
    $('#overtime_hours').val('1.0');
    $('#overtime_percentage').val('1');
    $('#overtime_notes').val('');

    // حساب القيم الأولية فوراً
    setTimeout(() => {
        calculateOvertimeBonus();
    }, 100);
});

// حساب مكافأة الساعات الإضافية مع التفاصيل
function calculateOvertimeBonus() {
    console.log('Calculating overtime bonus...');
    
    const baseSalary = parseFloat($('#overtime_base_salary').val()) || 0;
    const shiftHours = parseFloat($('#overtime_shift_hours').val()) || 8;
    const hours = parseFloat($('#overtime_hours').val()) || 0;
    const percentage = parseFloat($('#overtime_percentage').val()) || 1;

    console.log('Calculation inputs:', { baseSalary, shiftHours, hours, percentage });

    // حساب سعر الساعة
    let hourlyRate = 0;
    if (shiftHours > 0 && baseSalary > 0) {
        hourlyRate = baseSalary / (30 * shiftHours);
    }

    // حساب المبلغ الإجمالي
    const amount = hourlyRate * hours * percentage;

    console.log('Calculation results:', { hourlyRate, amount });

    // تحديث الواجهة
    $('#overtime_hourly_rate').val(hourlyRate.toFixed(3));
    $('#overtime_calculated_amount').text(amount.toFixed(2));

    // تحديث الملاحظات تلقائياً
    const percentageText = getPercentageText(percentage);
    const notesText = `مكافأة ساعات إضافية (${hours} ساعة) بنسبة ${percentageText}`;
    $('#overtime_notes').val(notesText);

    // تحديث ملخص الحساب
    updateCalculationSummary(baseSalary, hourlyRate, hours, percentage, amount);
}

// دالة مساعدة للحصول على نص النسبة
function getPercentageText(percentage) {
    const percentages = {
        1: '100% (ساعات عادية)',
        1.5: '150% (ساعات ليلية)',
        2: '200% (أيام العطل)',
        2.5: '250% (أعياد رسمية)'
    };
    return percentages[percentage] || `${percentage * 100}%`;
}

// تحديث ملخص الحساب
function updateCalculationSummary(baseSalary, hourlyRate, hours, percentage, total) {
    $('#summary_base_salary').text(baseSalary.toFixed(2) + ' LYD');
    $('#summary_hourly_rate').text(hourlyRate.toFixed(3) + ' LYD');
    $('#summary_hours_calc').text(`${hours} × ${percentage * 100}%`);
    $('#summary_total').text(total.toFixed(2) + ' LYD');
}

// ربط الأحداث للتحديث التلقائي
$(document).on('change input', '#overtime_hours, #overtime_percentage', function() {
    console.log('Input changed, recalculating...');
    calculateOvertimeBonus();
});

// التحقق من صحة البيانات قبل الإرسال
$('#addOvertimeBonusForm').on('submit', function(e) {
    e.preventDefault();
    
    const hours = parseFloat($('#overtime_hours').val());
    const appliedDate = $('#overtime_applied_date').val();
    const hireDate = $('#overtime_hire_date').val();

    // التحقق من صحة الساعات
    if (!hours || hours < 0.5) {
        showAlert('error', 'يرجى إدخال عدد ساعات صحيح (0.5 على الأقل)');
        $('#overtime_hours').focus();
        return;
    }

    // التحقق من تاريخ التطبيق
    if (hireDate && hireDate !== 'غير محدد') {
        const applied = new Date(appliedDate);
        const hire = new Date(hireDate);
        
        if (applied < hire) {
            showAlert('error', 'لا يمكن تطبيق المكافأة بتاريخ أقدم من تاريخ التعيين');
            return;
        }
    }

    // إذا كانت كل الشروط صحيحة، تابع الإرسال
    submitOvertimeBonus();
});

// إرسال المكافأة
function submitOvertimeBonus() {
    const form = $('#addOvertimeBonusForm');
    const formData = form.serialize();
    
    showLoading();
    
    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
        success: function(response) {
            hideLoading();
            
            if (response.success) {
                $('#addOvertimeBonusModal').modal('hide');
                showAlert('success', response.message || 'تم إضافة المكافأة بنجاح');
                
                // إعادة تحميل البيانات لتحديث الجداول
                setTimeout(() => {
                    loadReportData();
                    loadQuickStats();
                }, 1000);
            } else {
                showAlert('error', response.message || 'حدث خطأ في إضافة المكافأة');
            }
        },
        error: function(xhr) {
            hideLoading();
            const error = xhr.responseJSON?.error || xhr.responseJSON?.message || 'حدث خطأ أثناء إضافة المكافأة';
            showAlert('error', error);
        }
    });
}

// بعد تعريف الدوال، أضف هذا الكود للتحقق
// دالة لفحص البيانات - أضفها للتحقق
function debugEmployeeData() {
    console.log('=== 🔍 DEBUG EMPLOYEE DATA ===');
    
    const employeeSelect = $('#employeeSelect');
    const selectedOption = employeeSelect.find('option:selected');
    
    console.log('Selected Employee:', {
        text: selectedOption.text(),
        value: selectedOption.val(),
        baseSalary: selectedOption.data('base-salary'),
        shiftHours: selectedOption.data('shift-hours'),
        hireDate: selectedOption.data('hire-date'),
        currency: selectedOption.data('currency'),
        employeeName: selectedOption.data('employee-name')
    });
    
    console.log('Total employees in select:', employeeSelect.find('option').length);
    console.log('=== 🎯 END DEBUG ===');
}

// استدعاء التحقق عند فتح المودال
$('#addOvertimeBonusModal').on('show.bs.modal', function() {
    setTimeout(debugEmployeeData, 500);
});
// استدعاء التحقق عند فتح الصفحة
$(document).ready(function() {
    setTimeout(debugEmployeeData, 1000);
});
// إظهار/إخفاء زر اعتماد مكافآت الساعات
function toggleOvertimeBonusButton() {
    const employeeId = $('#employeeSelect').val();
    const overtimeBonusSection = $('#overtimeBonusSection');
    
    if (employeeId && employeeId !== '') {
        overtimeBonusSection.show();
    } else {
        overtimeBonusSection.hide();
    }
}

// تحديث زر اعتماد المكافآت عند تغيير الموظف
$('#employeeSelect').on('change', function() {
    toggleOvertimeBonusButton();
});

// تهيئة الزر عند تحميل الصفحة
$(document).ready(function() {
    toggleOvertimeBonusButton();
});
// تهيئة الصفحة عند التحميل
function initializePage() {
    console.log('Advanced Report System Initialized');
    
    // إذا كان هناك مشروع محدد في الرابط، تحميل البيانات
    const urlParams = new URLSearchParams(window.location.search);
    const projectId = urlParams.get('project_id');
    if (projectId) {
        $('#projectSelect').val(projectId).trigger('change');
    }
}

// استدعاء التهيئة
initializePage();
</script>
@endsection