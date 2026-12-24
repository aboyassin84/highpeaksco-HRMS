@extends('layouts.app')
@section('title', 'تقرير النواقص في ملفات الموظفين')

@section('content')
<style>
    .report-card {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
    }
    .report-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    .stat-number {
        font-size: 2.2rem;
        font-weight: bold;
        line-height: 1.2;
    }
    .stat-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 4px;
    }
    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.3;
        position: absolute;
        bottom: 10px;
        right: 15px;
    }
    .missing-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        margin: 2px;
        font-weight: 500;
    }
    .missing-badge.danger {
        background: #dc3545;
        color: #fff;
    }
    .missing-badge.warning {
        background: #ffc107;
        color: #333;
    }
    .missing-badge.info {
        background: #17a2b8;
        color: #fff;
    }
    .missing-badge.secondary {
        background: #6c757d;
        color: #fff;
    }
    .missing-badge.success {
        background: #28a745;
        color: #fff;
    }
    .progress-bar-custom {
        height: 6px;
        border-radius: 3px;
        background: #e9ecef;
        overflow: hidden;
        margin-top: 4px;
    }
    .progress-bar-custom .progress-fill {
        height: 100%;
        border-radius: 3px;
        transition: width 0.8s ease;
    }
    .filter-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        border: 1px solid #dee2e6;
    }
    .filter-section .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 6px;
    }
    .filter-section .form-select,
    .filter-section .form-check-input {
        cursor: pointer;
    }
    .table-missing {
        font-size: 0.9rem;
    }
    .table-missing thead th {
        background: #2d3436;
        color: #fff;
        font-weight: 600;
        border-bottom: none;
        white-space: nowrap;
        padding: 12px 10px;
    }
    .table-missing tbody td {
        vertical-align: middle;
        padding: 10px;
    }
    .table-missing tbody tr:hover {
        background: #f8f9fa;
    }
    .employee-name {
        font-weight: 600;
        color: #2d3436;
    }
    .employee-title {
        font-size: 0.8rem;
        color: #6c757d;
        display: block;
    }
    .badge-project {
        background: #0984e3;
        color: #fff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
    }
    .badge-department {
        background: #636e72;
        color: #fff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
    }
    .missing-fields-container {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        align-items: center;
    }
    .missing-docs-container {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        align-items: center;
    }
    .existing-docs {
        display: flex;
        flex-wrap: wrap;
        gap: 3px;
        margin-top: 4px;
    }
    .existing-docs .badge {
        font-size: 0.7rem;
        padding: 2px 8px;
    }
    .action-buttons {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
    }
    .action-buttons .btn {
        padding: 4px 10px;
        font-size: 0.8rem;
    }
    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }
    .empty-state .icon {
        font-size: 4rem;
        margin-bottom: 20px;
    }
    .stats-card {
        position: relative;
        overflow: hidden;
        padding: 20px;
    }
    .stats-card .stat-number {
        position: relative;
        z-index: 1;
    }
    .stats-card .stat-label {
        position: relative;
        z-index: 1;
    }
    .stats-card .stat-icon {
        position: absolute;
        bottom: -5px;
        right: -5px;
        font-size: 4rem;
        opacity: 0.1;
        z-index: 0;
    }
    .btn-export {
        padding: 10px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .card-header-custom {
        background: #2d3436;
        color: #fff;
        padding: 15px 20px;
        border-radius: 12px 12px 0 0 !important;
    }
    .card-header-custom h5 {
        margin: 0;
        font-weight: 600;
    }
    .card-body-custom {
        padding: 20px;
    }
    .badge-complete {
        background: #00b894;
        color: #fff;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
    }
    .badge-incomplete {
        background: #e17055;
        color: #fff;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
    }
    
    .row-missing-fields {
        background: #fff3cd !important;
    }
    .row-missing-docs {
        background: #f8d7da !important;
    }
    .row-missing-both {
        background: #f5c6cb !important;
    }
    .row-complete {
        background: #d4edda !important;
    }
    
    .btn-letter {
        background: #dc3545;
        color: #fff;
        transition: all 0.3s ease;
    }
    .btn-letter:hover {
        background: #c82333;
        color: #fff;
        transform: scale(1.05);
    }
    
    @media print {
        .filter-section,
        .btn-export,
        .action-buttons .btn {
            display: none !important;
        }
        .report-card {
            border: 1px solid #dee2e6 !important;
        }
        .table-missing thead th {
            background: #343a40 !important;
            color: #fff !important;
        }
    }
    
    @media (max-width: 768px) {
        .stat-number {
            font-size: 1.5rem;
        }
        .table-missing {
            font-size: 0.8rem;
        }
        .table-missing thead th,
        .table-missing tbody td {
            padding: 6px 4px;
        }
        .missing-badge {
            font-size: 0.65rem;
            padding: 2px 6px;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center py-3">
            <h4 class="mb-0">
                <i class="fas fa-exclamation-triangle me-2"></i>
                تقرير النواقص في ملفات الموظفين
            </h4>
            <small class="d-block mt-1 text-light">
                يعرض هذا التقرير الموظفين الناقصة لديهم بيانات أو مستندات
            </small>
        </div>
        <div class="card-body p-4">
            
            <!-- فلتر التقرير -->
            <div class="filter-section">
                <form method="GET" action="{{ route('employees.missing-data-report') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-project-diagram me-1"></i> المشروع
                        </label>
                        <select name="project_id" class="form-select">
                            <option value="">جميع المشاريع</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                    {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-sliders-h me-1"></i> خيارات
                        </label>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="exclude_operational" value="1" 
                                   id="excludeOperational" {{ request('exclude_operational') ? 'checked' : '' }}>
                            <label class="form-check-label" for="excludeOperational">
                                <i class="fas fa-user-slash me-1"></i> استبعاد القوى التشغيلية
                            </label>
                        </div>
                        <div class="form-check mt-1">
                            <input type="checkbox" class="form-check-input" name="show_only_missing" value="1" 
                                   id="showOnlyMissing" {{ request('show_only_missing', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="showOnlyMissing">
                                <i class="fas fa-eye-slash me-1"></i> عرض الموظفين الناقصة فقط
                            </label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-sort me-1"></i> ترتيب حسب
                        </label>
                        <select name="sort_by" class="form-select">
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>الاسم</option>
                            <option value="missing_count" {{ request('sort_by') == 'missing_count' ? 'selected' : '' }}>عدد النواقص</option>
                            <option value="project" {{ request('sort_by') == 'project' ? 'selected' : '' }}>المشروع</option>
                            <option value="department" {{ request('sort_by') == 'department' ? 'selected' : '' }}>القسم</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-filter me-2"></i> تطبيق
                            </button>
                            <a href="{{ route('employees.missing-data-report') }}" class="btn btn-secondary">
                                <i class="fas fa-undo"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- الإحصائيات -->
            <div class="row g-3 mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card report-card border-0 shadow-sm stats-card">
                        <div class="card-body text-center">
                            <div class="stat-number text-primary">{{ $stats['total_employees'] }}</div>
                            <div class="stat-label">إجمالي الموظفين</div>
                            <div class="stat-icon">
                                <i class="fas fa-users text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card report-card border-0 shadow-sm stats-card">
                        <div class="card-body text-center">
                            <div class="stat-number text-danger">{{ $stats['employees_with_missing'] }}</div>
                            <div class="stat-label">موظفين لديهم نواقص</div>
                            <div class="stat-icon">
                                <i class="fas fa-exclamation-circle text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card report-card border-0 shadow-sm stats-card">
                        <div class="card-body text-center">
                            <div class="stat-number text-warning">{{ $stats['employees_with_missing_fields'] }}</div>
                            <div class="stat-label">نواقص في البيانات</div>
                            <div class="stat-icon">
                                <i class="fas fa-edit text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card report-card border-0 shadow-sm stats-card">
                        <div class="card-body text-center">
                            <div class="stat-number text-info">{{ $stats['employees_with_missing_documents'] }}</div>
                            <div class="stat-label">نواقص في المستندات</div>
                            <div class="stat-icon">
                                <i class="fas fa-file-alt text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- قائمة الموظفين -->
            @if($missingData->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i> 
                            قائمة الموظفين
                            <span class="badge bg-light text-dark ms-2">{{ $missingData->count() }}</span>
                        </h5>
                        <div>
                            <span class="badge bg-warning me-1">⚠ نواقص بيانات</span>
                            <span class="badge bg-danger">📄 نواقص مستندات</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-missing mb-0 DataTable" id="missingDataTable">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;">#</th>
                                        <th style="min-width: 150px;">الموظف</th>
                                        <th style="min-width: 120px;">المشروع</th>
                                        <th style="min-width: 120px;">القسم</th>
                                        <th style="min-width: 200px;">
                                            <i class="fas fa-edit me-1"></i> البيانات المفقودة
                                        </th>
                                        <th style="min-width: 250px;">
                                            <i class="fas fa-file-alt me-1"></i> المستندات المفقودة
                                        </th>
                                        <th style="width: 180px;">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($missingData as $index => $item)
                                        @php
                                            $rowClass = '';
                                            if ($item['has_missing_fields'] && $item['has_missing_documents']) {
                                                $rowClass = 'row-missing-both';
                                            } elseif ($item['has_missing_fields']) {
                                                $rowClass = 'row-missing-fields';
                                            } elseif ($item['has_missing_documents']) {
                                                $rowClass = 'row-missing-docs';
                                            }
                                        @endphp
                                        <tr class="{{ $rowClass }}">
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                <span class="employee-name">{{ $item['employee']->name }}</span>
                                                @if($item['employee']->job_title)
                                                    <span class="employee-title">
                                                        <i class="fas fa-briefcase me-1"></i> {{ $item['employee']->job_title }}
                                                    </span>
                                                @endif
                                                @if(!$item['employee']->is_active)
                                                    <span class="badge bg-secondary">غير نشط</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item['employee']->project)
                                                    <span class="badge-project">
                                                        <i class="fas fa-building me-1"></i>
                                                        {{ $item['employee']->project->name }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">بدون مشروع</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item['employee']->department)
                                                    <span class="badge-department">
                                                        <i class="fas fa-sitemap me-1"></i>
                                                        {{ $item['employee']->department->name }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">بدون قسم</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(count($item['missing_fields']) > 0)
                                                    <div class="missing-fields-container">
                                                        @foreach($item['missing_fields'] as $field)
                                                            <span class="missing-badge warning">
                                                                <i class="fas fa-times-circle me-1"></i>
                                                                {{ $field }}
                                                            </span>
                                                        @endforeach
                                                        <span class="badge bg-warning text-dark ms-1">
                                                            {{ count($item['missing_fields']) }}
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="badge-complete">
                                                        <i class="fas fa-check-circle me-1"></i> جميع البيانات مكتملة
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(count($item['missing_documents']) > 0)
                                                    <div class="missing-docs-container">
                                                        @foreach($item['missing_documents'] as $doc)
                                                            <span class="missing-badge danger">
                                                                <i class="fas fa-file-alt me-1"></i>
                                                                {{ $doc }}
                                                            </span>
                                                        @endforeach
                                                        <span class="badge bg-danger ms-1">
                                                            {{ count($item['missing_documents']) }}
                                                        </span>
                                                    </div>
                                                    <div class="existing-docs">
                                                        <small class="text-muted me-1">الموجود:</small>
                                                        @foreach($item['existing_documents'] as $doc)
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check me-1"></i> {{ $doc }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="badge-complete">
                                                        <i class="fas fa-check-circle me-1"></i> جميع المستندات مكتملة
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="{{ route('employees.show', $item['employee']->id) }}" 
                                                       class="btn btn-sm btn-primary" target="_blank" title="عرض">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('employees.edit', $item['employee']->id) }}" 
                                                       class="btn btn-sm btn-warning" target="_blank" title="تعديل">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @if(count($item['missing_fields']) > 0 || count($item['missing_documents']) > 0)
                                                        <button type="button" class="btn btn-sm btn-letter" 
                                                                onclick="printEmployeeLetter(
                                                                    '{{ addslashes($item['employee']->name) }}',
                                                                    '{{ addslashes(json_encode($item['missing_fields'])) }}',
                                                                    '{{ addslashes(json_encode($item['missing_documents'])) }}'
                                                                )" 
                                                                title="طباعة خطاب تنبيه للموظف">
                                                            <i class="fas fa-print"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="empty-state">
                        <div class="icon text-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4 class="text-success">🎉 جميع الموظفين مكتملة بياناتهم ومستنداتهم</h4>
                        <p class="text-muted">لا توجد نواقص في ملفات الموظفين</p>
                    </div>
                </div>
            @endif

            <!-- أزرار التصدير -->
            <div class="mt-4 text-center">
                <button onclick="window.print()" class="btn btn-secondary btn-export me-2">
                    <i class="fas fa-print me-2"></i> طباعة التقرير
                </button>
            </div>
        </div>
    </div>
</div>
<script>
// دالة طباعة خطاب تنبيه للموظف مع تنسيق محسّن
function printEmployeeLetter(employeeName, missingFieldsJson, missingDocsJson) {
    try {
        // تحليل البيانات
        let missingFields = [];
        let missingDocs = [];
        
        try {
            missingFields = JSON.parse(missingFieldsJson);
            missingDocs = JSON.parse(missingDocsJson);
        } catch (e) {
            console.error('خطأ في تحليل البيانات:', e);
        }
        
        // تجهيز النواقص بتنسيق محسّن
        let missingFieldsList = '';
        let missingDocsList = '';
        
        if (missingFields && missingFields.length > 0) {
            missingFieldsList = missingFields.map(field => 
                `<span style="display: inline-block; background: #fff3cd; color: #856404; padding: 3px 10px; border-radius: 15px; margin: 2px 3px; font-weight: 600; font-size: 13px; border: 1px solid #ffc107;">
                    <i class="fas fa-times-circle" style="color: #dc3545; margin-left: 4px; font-size: 11px;"></i>
                    ${field}
                </span>`
            ).join('');
        }
        
        if (missingDocs && missingDocs.length > 0) {
            missingDocsList = missingDocs.map(doc => 
                `<span style="display: inline-block; background: #f8d7da; color: #721c24; padding: 3px 10px; border-radius: 15px; margin: 2px 3px; font-weight: 600; font-size: 13px; border: 1px solid #dc3545;">
                    <i class="fas fa-file-alt" style="color: #dc3545; margin-left: 4px; font-size: 11px;"></i>
                    ${doc}
                </span>`
            ).join('');
        }
        
        // التاريخ الحالي بالإنجليزية
        const currentDate = new Date().toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        // تأمين اسم الموظف
        const safeName = employeeName.replace(/[&<>"]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            if (m === '"') return '&quot;';
            return m;
        });
        
        // محتوى الخطاب مع تنسيق محسّن ومختصر
        const letterContent = `
            <div style="direction: rtl; font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 0; max-width: 950px; margin: 0 auto; background: #ffffff; border-radius: 0; box-shadow: 0 4px 30px rgba(0,0,0,0.1);">
                
                <!-- رأس الخطاب - مختصر -->
                <div style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); padding: 20px 35px; border-bottom: 4px solid #dc3545; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -50%; right: -10%; width: 250px; height: 250px; background: rgba(220, 53, 69, 0.05); border-radius: 50%;"></div>
                    <div style="position: absolute; bottom: -30%; left: -5%; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.03); border-radius: 50%;"></div>
                    
                    <div style="display: flex; align-items: center; justify-content: space-between; position: relative; z-index: 1; flex-wrap: wrap; gap: 15px;">
                        <!-- اللوجو -->
                        <div style="flex: 0 0 auto;">
                            <img src="{{ asset('img/logoo.jpg') }}" alt="{{ config('app.company_name', 'اسم الشركة') }}" 
                                 style="height: 65px; width: auto; max-width: 130px; object-fit: contain; filter: brightness(0) invert(1);" 
                                 onerror="this.style.display='none'">
                        </div>
                        
                        <!-- اسم الشركة -->
                        <div style="flex: 1; text-align: center; min-width: 150px;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 20px; font-weight: 700; letter-spacing: 0.5px; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                                {{ config('app.company_name', 'اسم الشركة') }}
                            </h1>
                            <p style="color: rgba(255,255,255,0.7); margin: 3px 0 0; font-size: 12px;">
                                <i class="fas fa-phone" style="margin-left: 4px;"></i> 
                                {{ config('app.company_phone', 'الهاتف') }}
                                <span style="margin: 0 8px; color: rgba(255,255,255,0.2);">|</span>
                                <i class="fas fa-envelope" style="margin-left: 4px;"></i> 
                                {{ config('app.company_email', 'البريد الإلكتروني') }}
                            </p>
                        </div>
                        
                        <!-- رقم المستند -->
                        <div style="flex: 0 0 auto; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding: 6px 15px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.1); text-align: center;">
                            <p style="margin: 0; font-size: 9px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1px;">رقم المستند</p>
                            <p style="margin: 0; font-size: 14px; font-weight: bold; color: #ffffff; direction: ltr;">
                                #{{ date('Y') }}-{{ str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- عنوان الخطاب - مختصر -->
                <div style="text-align: center; padding: 15px 35px 10px; background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                    <h2 style="color: #1a1a2e; margin: 0; font-size: 22px; font-weight: 700; position: relative; display: inline-block;">
                        خطاب تنبيه
                        <span style="display: block; width: 40px; height: 3px; background: #dc3545; margin: 5px auto 0; border-radius: 2px;"></span>
                    </h2>
                    <p style="color: #6c757d; margin: 5px 0 0; font-size: 14px;">بخصوص استكمال ملفك الوظيفي</p>
                </div>
                
                <!-- معلومات التاريخ - مختصرة -->
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 35px; background: #ffffff; border-bottom: 1px solid #e9ecef; flex-wrap: wrap; gap: 8px;">
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <div style="background: #f8f9fa; padding: 4px 14px; border-radius: 5px;">
                            <span style="color: #6c757d; font-size: 12px;">📅 التاريخ</span>
                            <span style="color: #1a1a2e; font-weight: 600; font-size: 13px; margin-right: 6px;">${currentDate}</span>
                        </div>
                        <div style="background: #f8f9fa; padding: 4px 14px; border-radius: 5px;">
                            <span style="color: #6c757d; font-size: 12px;">📋 المرجع</span>
                            <span style="color: #1a1a2e; font-weight: 600; font-size: 13px; margin-right: 6px;">إداري / ${new Date().getFullYear()} / {{ str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                    <div style="background: #e9ecef; padding: 4px 14px; border-radius: 5px;">
                        <span style="color: #6c757d; font-size: 12px;">👤 عدد النواقص</span>
                        <span style="color: #dc3545; font-weight: 700; font-size: 14px; margin-right: 6px;">${(missingFields ? missingFields.length : 0) + (missingDocs ? missingDocs.length : 0)}</span>
                    </div>
                </div>
                
                <!-- بيانات الموظف - مختصرة -->
                <div style="padding: 15px 35px; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); border-bottom: 1px solid #e9ecef;">
                    <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                        <div style="flex: 1;">
                            <p style="font-size: 13px; color: #6c757d; margin: 0 0 3px; font-weight: 600;">
                                <i class="fas fa-user" style="color: #dc3545; margin-left: 6px;"></i>
                                السيد/  
                                <span style="font-size: 20px; color: #1a1a2e; font-weight: 700; margin: 0; letter-spacing: 0.5px;">
                                ${safeName}
                            </span>
                            </p>
                            
                        </div>
                        <div style="background: #e9ecef; padding: 5px 16px; border-radius: 25px; border-right: 3px solid #dc3545;">
                            <span style="color: #6c757d; font-size: 12px;">🆔 رقم الموظف</span>
                            <span style="color: #1a1a2e; font-weight: 700; font-size: 14px; margin-right: 6px;">{{ str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- نص الخطاب - مختصر -->
                <div style="padding: 20px 35px;">
                    <div style="background: #ffffff; border-radius: 10px; padding: 5px 0;">
                        <p style="line-height: 1.8; font-size: 16px; color: #2d3436; text-align: justify; margin: 0 0 15px;">
                            <span style="font-weight: 700; color: #1a1a2e;">نفيدكم</span> بأن ملفكم الوظيفي ما زال يحتوي على بعض النواقص في البيانات والمستندات المطلوبة، وهي كالتالي:
                        </p>
                        
                        <!-- النواقص بتنسيق محسّن - مختصر -->
                        <div style="margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 10px; border: 1.5px dashed #dee2e6;">
                            
                            <!-- البيانات المفقودة -->
                            ${missingFields && missingFields.length > 0 ? `
                            <div style="margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 6px;">
                                    <span style="background: #ffc107; color: #856404; padding: 3px 12px; border-radius: 25px; font-size: 12px; font-weight: 700;">
                                        <i class="fas fa-edit" style="margin-left: 5px;"></i>
                                        البيانات المفقودة (${missingFields.length})
                                    </span>
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px; padding-right: 8px;">
                                    ${missingFieldsList}
                                </div>
                            </div>
                            ` : ''}
                            
                            <!-- المستندات المفقودة -->
                            ${missingDocs && missingDocs.length > 0 ? `
                            <div style="margin-bottom: 3px;">
                                <div style="display: flex; align-items: center; margin-bottom: 6px;">
                                    <span style="background: #dc3545; color: #ffffff; padding: 3px 12px; border-radius: 25px; font-size: 12px; font-weight: 700;">
                                        <i class="fas fa-file-alt" style="margin-left: 5px;"></i>
                                        المستندات المفقودة (${missingDocs.length})
                                    </span>
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px; padding-right: 8px;">
                                    ${missingDocsList}
                                </div>
                            </div>
                            ` : ''}
                            
                        </div>
                        
                        <!-- الإجراءات المطلوبة - مختصرة -->
                        <div style="background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%); border-right: 3px solid #dc3545; padding: 12px 16px; border-radius: 6px; margin: 15px 0;">
                            <p style="line-height: 1.8; font-size: 16px; color: #2d3436; margin: 0;">
                                <i class="fas fa-exclamation-triangle" style="color: #dc3545; margin-left: 8px;"></i>
                                يرجى منكم استكمال كافة المستندات والبيانات الناقصة خلال 
                                <span style="color: #dc3545; font-weight: 700; border-bottom: 2px solid #dc3545; padding-bottom: 1px;">هذا الأسبوع</span>،
                                وذلك حتى يتسنى للإدارة استكمال إجراءات ملفكم الوظيفي واعتماده.
                            </p>
                        </div>
                        
                        <div style="background: #e8f5e9; border-right: 3px solid #28a745; padding: 10px 16px; border-radius: 6px; margin: 12px 0;">
                            <p style="line-height: 1.6; font-size: 14px; color: #1a5e2a; margin: 0;">
                                <i class="fas fa-info-circle" style="color: #28a745; margin-left: 8px;"></i>
                                <strong>ملاحظة مهمة:</strong> يرجى الالتزام بالموعد المحدد والتعاون مع إدارة الشؤون الإدارية لاستيفاء المطلوب.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- تذييل الخطاب - مختصر -->
                <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 20px 35px 18px; border-top: 3px solid #dc3545; margin-top: 5px;">
                    <div style="text-align: center;">
                        <p style="font-size: 16px; color: #1a1a2e; font-weight: 600; margin: 0 0 3px;">
                            وتفضلوا بقبول فائق الاحترام والتقدير
                        </p>
                    </div>
                    
                    <div style="display: flex; justify-content: center; gap: 40px; margin-top: 25px; flex-wrap: wrap;">
                        <div style="text-align: center; min-width: 140px;">
                            <p style="color: #2d3436; font-weight: 700; margin: 0; font-size: 14px;">مدير إدارة الشؤون الإدارية</p>
                            <div style="border-bottom: 1.5px solid #2d3436; margin: 6px auto; width: 100px;"></div>
                            <p style="color: #6c757d; font-size: 11px; margin: 3px 0 0;">التوقيع</p>
                        </div>
                        <div style="text-align: center; min-width: 140px;">
                            <p style="color: #2d3436; font-weight: 700; margin: 0; font-size: 14px;">مدير المشروع</p>
                            <div style="border-bottom: 1.5px solid #2d3436; margin: 6px auto; width: 100px;"></div>
                            <p style="color: #6c757d; font-size: 11px; margin: 3px 0 0;">الاسم والتوقيع</p>
                        </div>
                    </div>
                    
                    <div style="text-align: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #dee2e6;">
                        <p style="color: #6c757d; font-size: 11px; margin: 0;">
                            <i class="fas fa-print" style="margin-left: 4px;"></i>
                            تم إنشاؤه بتاريخ: ${currentDate} 
                            <span style="margin: 0 8px; color: #dee2e6;">|</span>
                            هذا الخطاب إلكتروني
                        </p>
                    </div>
                </div>
            </div>
        `;
        
        // فتح نافذة جديدة للطباعة
        const printWindow = window.open('', '_blank', 'width=950,height=850,scrollbars=yes');
        if (!printWindow) {
            alert('الرجاء السماح للنوافذ المنبثقة في المتصفح');
            return;
        }
        
        printWindow.document.write(`
            <html>
                <head>
                    <title>خطاب تنبيه - ${safeName}</title>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
                    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
                    <style>
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                        }
                        body {
                            margin: 0;
                            padding: 20px;
                            background: #f0f2f5;
                            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        }
                        @media print {
                            body {
                                background: #ffffff;
                                padding: 0;
                            }
                            .no-print {
                                display: none !important;
                            }
                            .print-btn {
                                display: none !important;
                            }
                            .letter-container {
                                box-shadow: none !important;
                                border: none !important;
                                border-radius: 0 !important;
                            }
                            .letter-container img {
                                max-height: 55px !important;
                            }
                            .letter-container div[style*="background: linear-gradient"] {
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                            }
                            .letter-container span[style*="background"] {
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                            }
                            .letter-container div[style*="background-color"] {
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                            }
                        }
                        @page {
                            margin: 12mm;
                            size: A4;
                        }
                        .letter-container {
                            max-width: 950px;
                            margin: 0 auto;
                            background: #ffffff;
                            border-radius: 0;
                            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
                            overflow: hidden;
                        }
                        .print-btn {
                            display: inline-block;
                            margin: 12px 8px;
                            padding: 12px 30px;
                            background: #1a1a2e;
                            color: #ffffff;
                            border: none;
                            border-radius: 6px;
                            font-size: 16px;
                            font-weight: 600;
                            font-family: 'Cairo', sans-serif;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }
                        .print-btn:hover {
                            background: #dc3545;
                            transform: translateY(-2px);
                            box-shadow: 0 4px 20px rgba(220, 53, 69, 0.3);
                        }
                        .print-btn-close {
                            background: #6c757d;
                        }
                        .print-btn-close:hover {
                            background: #5a6268;
                            box-shadow: 0 4px 20px rgba(108, 117, 125, 0.3);
                        }
                        .button-container {
                            text-align: center;
                            padding: 15px;
                            background: #f8f9fa;
                            border-top: 1px solid #dee2e6;
                        }
                        @media print and (max-width: 768px) {
                            .letter-container {
                                padding: 0 !important;
                            }
                            .letter-container h1 {
                                font-size: 16px !important;
                            }
                            .letter-container h2 {
                                font-size: 18px !important;
                            }
                            .letter-container p {
                                font-size: 13px !important;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="letter-container">
                        ${letterContent}
                        <div class="no-print button-container">
                            <button onclick="window.print()" class="print-btn">
                                <i class="fas fa-print me-2"></i> طباعة الخطاب
                            </button>
                            <button onclick="window.close()" class="print-btn print-btn-close">
                                <i class="fas fa-times me-2"></i> إغلاق
                            </button>
                        </div>
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
        
    } catch (error) {
        console.error('خطأ في إنشاء الخطاب:', error);
        alert('حدث خطأ أثناء إنشاء الخطاب. يرجى المحاولة مرة أخرى.');
    }
}
</script>
@endsection