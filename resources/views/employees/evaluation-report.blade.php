@extends('layouts.app')
@section('title', 'تقرير تقييم الموظفين')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --critical: #dc3545;
        --critical-bg: #fde8ea;
        --important: #fd7e14;
        --important-bg: #fff0e0;
        --medium: #0d6efd;
        --medium-bg: #e7f0ff;
        --low: #6c757d;
        --low-bg: #f0f0f0;
        --unrated: #adb5bd;
        --unrated-bg: #f5f5f5;
    }

    .report-card { border-radius: 14px; overflow: hidden; }

    /* ====== كروت الفلاتر ====== */
    .filter-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border: 1px solid #eef0f3;
        transition: all .2s;
        height: 100%;
    }
    .filter-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
    .filter-card-header {
        padding: 10px 15px;
        color: white;
        font-weight: 600;
        font-size: .88rem;
        display: flex;
        align-items: center;
    }
    .filter-card-body { padding: 14px; }

    /* ====== كارت الإحصائيات ====== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
    }
    .stat-box {
        background: white;
        border-radius: 10px;
        padding: 16px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: 1px solid #eef0f3;
        transition: all .2s;
        position: relative;
        overflow: hidden;
    }
    .stat-box:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
    .stat-box::before {
        content: '';
        position: absolute;
        top: 0; right: 0; left: 0;
        height: 3px;
    }
    .stat-box.total::before { background: linear-gradient(90deg, #6f42c1, #4e2a8a); }
    .stat-box.critical::before { background: var(--critical); }
    .stat-box.important::before { background: var(--important); }
    .stat-box.medium::before { background: var(--medium); }
    .stat-box.low::before { background: var(--low); }
    .stat-box.unrated::before { background: var(--unrated); }
    .stat-box.rated::before { background: linear-gradient(90deg, #198754, #146c43); }

    .stat-num {
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 4px;
    }
    .stat-label { font-size: .8rem; color: #6c757d; font-weight: 500; }

    /* ====== ملخص الفلاتر ====== */
    .filters-summary {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        padding: 14px 20px;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(30,60,114,0.3);
    }

    /* ====== شريط البحث فوق الجدول ====== */
    .table-search-bar {
        background: white;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: 1px solid #eef0f3;
    }
    .table-search-input {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 10px 16px 10px 44px;
        font-size: .9rem;
        transition: all .2s;
        width: 100%;
        background: #fafbfc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'%3E%3C/circle%3E%3Cpath d='m21 21-4.35-4.35'%3E%3C/path%3E%3C/svg%3E") no-repeat 14px center;
    }
    .table-search-input:focus {
        outline: none;
        border-color: var(--medium);
        background-color: white;
        box-shadow: 0 0 0 4px rgba(13,110,253,.1);
    }
    .search-results-count {
        font-size: .82rem;
        color: #6c757d;
        font-weight: 500;
        white-space: nowrap;
    }
    .search-results-count strong { color: var(--medium); }

    /* ====== الجدول ====== */
    .evaluation-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: .88rem;
        background: white;
    }
    .evaluation-table thead th {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        font-weight: 600;
        padding: 12px 10px;
        text-align: center;
        border: none;
        font-size: .85rem;
    }
    .evaluation-table tbody td {
        padding: 12px 10px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .evaluation-table tbody tr {
        transition: all .2s;
    }
    .evaluation-table tbody tr:hover {
        background: #f8f9ff !important;
    }
    .evaluation-table tbody tr.hidden-by-search {
        display: none !important;
    }

    /* ====== صفوف ملوّنة حسب الأهمية ====== */
    .evaluation-table tbody tr.row-critical { border-right: 4px solid var(--critical); background: linear-gradient(90deg, var(--critical-bg) 0%, white 15%); }
    .evaluation-table tbody tr.row-important { border-right: 4px solid var(--important); background: linear-gradient(90deg, var(--important-bg) 0%, white 15%); }
    .evaluation-table tbody tr.row-medium { border-right: 4px solid var(--medium); background: linear-gradient(90deg, var(--medium-bg) 0%, white 15%); }
    .evaluation-table tbody tr.row-low { border-right: 4px solid var(--low); background: linear-gradient(90deg, var(--low-bg) 0%, white 15%); }
    .evaluation-table tbody tr.row-unrated { border-right: 4px solid var(--unrated); }

    /* ====== خلية الاسم ====== */
    .emp-name-cell {
        text-align: center !important;
        padding: 10px !important;
        min-width: 200px;
    }
    .emp-name {
        font-weight: 600;
        color: #212529;
        font-size: .92rem;
        display: block;
        margin-bottom: 3px;
    }
    .emp-meta {
        display: flex;
        gap: 10px;
        font-size: .75rem;
        color: #6c757d;
        flex-wrap: wrap;
        justify-content: center;
    }
    .emp-meta span {
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
    .emp-meta i { font-size: .7rem; }

    /* ====== شارات الوظيفة (مدير/مشرف) ====== */
    .role-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: .68rem;
        font-weight: 700;
        margin-right: 4px;
    }
    .role-manager {
        background: linear-gradient(135deg, #d4af37, #b8941f);
        color: white;
        box-shadow: 0 1px 3px rgba(212,175,55,.3);
    }
    .role-supervisor {
        background: linear-gradient(135deg, #6c5ce7, #4834d4);
        color: white;
        box-shadow: 0 1px 3px rgba(108,92,231,.3);
    }

    /* ====== أزرار الأهمية ====== */
    .importance-selector {
        display: inline-flex;
        gap: 4px;
        padding: 3px;
        background: #f1f3f5;
        border-radius: 8px;
    }
    .importance-btn {
        border: none;
        background: transparent;
        padding: 5px 10px;
        border-radius: 6px;
        cursor: pointer;
        font-size: .73rem;
        font-weight: 500;
        color: #6c757d;
        transition: all .2s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .importance-btn:hover { background: white; color: #333; }
    .importance-btn.active-critical { background: var(--critical); color: white; box-shadow: 0 2px 6px rgba(220,53,69,.35); }
    .importance-btn.active-important { background: var(--important); color: white; box-shadow: 0 2px 6px rgba(253,126,20,.35); }
    .importance-btn.active-medium { background: var(--medium); color: white; box-shadow: 0 2px 6px rgba(13,110,253,.35); }
    .importance-btn.active-low { background: var(--low); color: white; box-shadow: 0 2px 6px rgba(108,117,125,.35); }
    .importance-btn .badge-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: currentColor; opacity: .8;
    }

    /* ====== حقل الملاحظات ====== */
    .notes-input {
        width: 100%;
        min-width: 180px;
        border: 1px solid #e0e4e8;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: .82rem;
        resize: vertical;
        min-height: 38px;
        transition: all .2s;
        background: #fafbfc;
    }
    .notes-input:focus {
        outline: none;
        border-color: var(--medium);
        background: white;
        box-shadow: 0 0 0 3px rgba(13,110,253,.1);
    }

    /* ====== شارة القسم ====== */
    .dept-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: .75rem;
        background: #e9ecef;
        color: #495057;
        font-weight: 500;
    }

    /* ====== الراتب ====== */
    .salary-cell {
        font-weight: 600;
        font-size: .85rem;
        white-space: nowrap;
    }
    .salary-amount {
        color: #198754;
        font-weight: 700;
    }
    .salary-currency-badge {
        display: inline-block;
        background: linear-gradient(135deg, #495057, #343a40);
        color: white;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .5px;
        margin-right: 4px;
        vertical-align: middle;
    }
    .salary-currency-badge.usd {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
    }
    .salary-currency-badge.lyd {
        background: linear-gradient(135deg, #198754, #146c43);
    }
    .salary-hidden {
        color: #adb5bd;
        letter-spacing: 2px;
        font-weight: 700;
        cursor: not-allowed;
        user-select: none;
    }

    /* ====== زر الحفظ في الصف ====== */
    .row-save-btn {
        font-size: .72rem;
        padding: 5px 10px;
        white-space: nowrap;
        border-radius: 6px;
        transition: all .2s;
    }

    /* ====== بلوك القسم في الفيو ====== */
    .dept-section {
        margin-bottom: 24px;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
    }
    .dept-section-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        padding: 14px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    .dept-section-title {
        font-size: 1.05rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .dept-section-count {
        background: rgba(255,255,255,0.22);
        padding: 5px 16px;
        border-radius: 20px;
        font-size: .85rem;
        font-weight: 600;
        border: 1px solid rgba(255,255,255,0.3);
        white-space: nowrap;
    }
    .dept-section .evaluation-table thead th {
        background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
        font-size: .82rem;
        padding: 10px 8px;
    }
    .dept-section .evaluation-table thead th:first-child { border-top-right-radius: 0; }
    .dept-section .evaluation-table thead th:last-child { border-top-left-radius: 0; }

    /* ====== Tom Select ====== */
    .ts-control {
        min-height: 44px !important;
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        padding: 6px 10px !important;
        font-size: 14px !important;
    }
    .ts-control:focus-within {
        border-color: #007bff !important;
        box-shadow: 0 0 0 3px rgba(0,123,255,.1) !important;
    }
    .ts-control .item {
        background: #007bff !important;
        color: white !important;
        border-radius: 5px !important;
        padding: 3px 10px !important;
        margin: 2px 3px !important;
        font-size: 13px !important;
    }
    .ts-dropdown {
        border-radius: 0 0 8px 8px !important;
        max-height: 300px !important;
    }

    /* ====== Responsive ====== */
    @media (max-width: 992px) {
        .importance-selector { flex-wrap: wrap; }
        .importance-btn { font-size: .68rem; padding: 4px 7px; }
        .dept-section-header { padding: 12px 14px; }
        .dept-section-title { font-size: .92rem; }
    }
</style>

<div class="container-fluid py-4">

    {{-- ====== رأس الصفحة ====== --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="text-center w-100 mb-3">
            <h4 class="mb-1 fw-bold">
                <i class="fas fa-clipboard-check text-primary me-2"></i>
                تقرير تقييم الموظفين
            </h4>
            <p class="text-muted mb-0 small">قيّم أهمية كل موظف وأضف ملاحظاتك</p>
        </div>
        @if($selectedProjects->isNotEmpty())
        <div class="d-flex gap-2 w-100 justify-content-center">
            <button type="button" id="saveAllBtn" class="btn btn-success">
                <i class="fas fa-save me-1"></i>حفظ جميع التقييمات
            </button>
            <button type="button" id="printReportBtn" class="btn btn-dark">
                <i class="fas fa-print me-1"></i>طباعة
            </button>
        </div>
        @endif
    </div>

    {{-- ====== الفلاتر ====== --}}
    <div class="row g-3 mb-4">

        {{-- المشاريع --}}
        <div class="col-lg-4 col-md-6">
            <div class="filter-card">
                <div class="filter-card-header" style="background: linear-gradient(135deg,#667eea,#764ba2);">
                    <i class="fas fa-project-diagram me-2"></i>المشاريع
                </div>
                <div class="filter-card-body">
                    <form method="GET" action="{{ route('employees.evaluation-report') }}" id="projectForm">
                        <select name="project_ids[]" id="projectSelect" multiple>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ in_array($project->id, $selectedProjectIds) ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="d-flex gap-2 mt-3 flex-wrap">
                            <button type="button" id="selectAllProjects" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-check-double me-1"></i>الكل
                            </button>
                            <button type="button" id="deselectAllProjects" class="btn btn-sm btn-outline-secondary flex-fill">
                                <i class="fas fa-times-circle me-1"></i>إلغاء
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary flex-fill">
                                <i class="fas fa-filter me-1"></i>تطبيق
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- الأقسام --}}
        <div class="col-lg-4 col-md-6">
            <div class="filter-card">
                <div class="filter-card-header bg-secondary">
                    <i class="fas fa-building me-2"></i>الأقسام
                </div>
                <div class="filter-card-body">
                    <form method="GET" action="{{ route('employees.evaluation-report') }}" id="departmentForm">
                        @foreach($selectedProjectIds as $pid)
                            <input type="hidden" name="project_ids[]" value="{{ $pid }}">
                        @endforeach
                        <input type="hidden" name="search" value="{{ $searchTerm }}">
                        <input type="hidden" name="importance_filter" value="{{ $importanceFilter }}">
                        <input type="hidden" name="evaluation_status" value="{{ $evaluationStatus }}">

                        <select name="department_ids[]" id="departmentSelect" multiple>
                            <option value="all" {{ in_array('all', $selectedDepartmentIds) ? 'selected' : '' }}>
                                📋 جميع الأقسام ({{ $projectDepartments->sum('employees_count') }})
                            </option>
                            <option value="operational" {{ in_array('operational', $selectedDepartmentIds) ? 'selected' : '' }}>
                                ⚙️ القوى التشغيلية
                            </option>
                            <option value="non_operational" {{ in_array('non_operational', $selectedDepartmentIds) ? 'selected' : '' }}>
                                🏢 غير التشغيلية
                            </option>
                            <option disabled>──────────</option>
                            @foreach($projectDepartments as $dept)
                                <option value="{{ $dept->id }}"
                                    {{ in_array($dept->id, $selectedDepartmentIds) ? 'selected' : '' }}>
                                    {{ $dept->name }} ({{ $dept->employees_count }})
                                </option>
                            @endforeach
                        </select>

                        <div class="d-flex gap-2 mt-3 flex-wrap">
                            <button type="button" id="selectAllDepartments" class="btn btn-sm btn-outline-secondary flex-fill">
                                <i class="fas fa-check-double me-1"></i>الكل
                            </button>
                            <button type="button" id="deselectAllDepartments" class="btn btn-sm btn-outline-secondary flex-fill">
                                <i class="fas fa-times-circle me-1"></i>إلغاء
                            </button>
                            <button type="submit" class="btn btn-sm btn-secondary flex-fill">
                                <i class="fas fa-filter me-1"></i>تطبيق
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- البحث والفلاتر --}}
        <div class="col-lg-4 col-md-12">
            <div class="filter-card">
                <div class="filter-card-header bg-dark">
                    <i class="fas fa-search me-2"></i>البحث والفلاتر
                </div>
                <div class="filter-card-body">
                    <form method="GET" action="{{ route('employees.evaluation-report') }}" id="searchForm">
                        @foreach($selectedProjectIds as $pid)
                            <input type="hidden" name="project_ids[]" value="{{ $pid }}">
                        @endforeach
                        @foreach($selectedDepartmentIds as $did)
                            <input type="hidden" name="department_ids[]" value="{{ $did }}">
                        @endforeach

                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control"
                                   value="{{ $searchTerm }}">
                        </div>

                        <select name="importance_filter" class="form-select form-select-sm mb-2" onchange="this.form.submit()">
                            <option value="all" {{ $importanceFilter === 'all' ? 'selected' : '' }}>كل مستويات الأهمية</option>
                            <option value="critical" {{ $importanceFilter === 'critical' ? 'selected' : '' }}>🔴 بالغ الأهمية (لا يمكن الاستغناء عنه)</option>
                            <option value="important" {{ $importanceFilter === 'important' ? 'selected' : '' }}>🟠 مهم</option>
                            <option value="medium" {{ $importanceFilter === 'medium' ? 'selected' : '' }}>🔵 متوسط</option>
                            <option value="low" {{ $importanceFilter === 'low' ? 'selected' : '' }}>⚪ غير هام</option>
                            <option value="unrated" {{ $importanceFilter === 'unrated' ? 'selected' : '' }}>❔ بدون تقييم</option>
                        </select>

                        <select name="evaluation_status" class="form-select form-select-sm mb-2" onchange="this.form.submit()">
                            <option value="all" {{ $evaluationStatus === 'all' ? 'selected' : '' }}>جميع الموظفين</option>
                            <option value="rated" {{ $evaluationStatus === 'rated' ? 'selected' : '' }}>المُقيّمون فقط</option>
                            <option value="unrated" {{ $evaluationStatus === 'unrated' ? 'selected' : '' }}>بدون تقييم فقط</option>
                        </select>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-dark flex-fill">
                                <i class="fas fa-filter me-1"></i>تطبيق
                            </button>
                            @if($searchTerm || $importanceFilter !== 'all' || $evaluationStatus !== 'all')
                                <a href="{{ route('employees.evaluation-report', ['project_ids' => $selectedProjectIds, 'department_ids' => $selectedDepartmentIds]) }}"
                                   class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-eraser"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if($selectedProjects->isNotEmpty())

        {{-- ====== الإحصائيات ====== --}}
        <div class="stats-grid mb-4">
            <div class="stat-box total">
                <div class="stat-num text-primary">{{ $stats['total_employees'] }}</div>
                <div class="stat-label">إجمالي الموظفين</div>
            </div>
            <div class="stat-box critical">
                <div class="stat-num" style="color:var(--critical)">{{ $stats['critical'] }}</div>
                <div class="stat-label">بالغ الأهمية</div>
            </div>
            <div class="stat-box important">
                <div class="stat-num" style="color:var(--important)">{{ $stats['important'] }}</div>
                <div class="stat-label">مهم</div>
            </div>
            <div class="stat-box medium">
                <div class="stat-num" style="color:var(--medium)">{{ $stats['medium'] }}</div>
                <div class="stat-label">متوسط</div>
            </div>
            <div class="stat-box low">
                <div class="stat-num" style="color:var(--low)">{{ $stats['low'] }}</div>
                <div class="stat-label">غير هام</div>
            </div>
            <div class="stat-box unrated">
                <div class="stat-num" style="color:var(--unrated)">{{ $stats['unrated'] }}</div>
                <div class="stat-label">بدون تقييم</div>
            </div>
            <div class="stat-box rated">
                <div class="stat-num text-success">{{ $stats['rated'] }}</div>
                <div class="stat-label">تم تقييمهم</div>
            </div>
        </div>

        {{-- ====== ملخص الفلاتر ====== --}}
        <div class="filters-summary mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="fw-bold"><i class="fas fa-project-diagram me-1"></i>المشاريع:</span>
                    @foreach($selectedProjects as $p)
                        <span class="badge bg-light text-dark">{{ $p->name }}</span>
                    @endforeach
                    <span class="badge bg-dark">{{ $selectedProjects->count() }}</span>

                    @if(!empty($selectedDepartmentIds))
                        <span class="fw-bold ms-2"><i class="fas fa-building me-1"></i>الأقسام:</span>
                        @foreach($selectedDepartmentIds as $did)
                            @if($did == 'all')
                                <span class="badge bg-light text-dark">جميع الأقسام</span>
                            @elseif($did == 'operational')
                                <span class="badge bg-warning text-dark">القوى التشغيلية</span>
                            @elseif($did == 'non_operational')
                                <span class="badge bg-info text-dark">غير التشغيلية</span>
                            @else
                                @php $d = $allDepartments->firstWhere('id', $did); @endphp
                                @if($d)<span class="badge bg-light text-dark">{{ $d->name }}</span>@endif
                            @endif
                        @endforeach
                    @endif

                    @if($searchTerm)
                        <span class="badge bg-danger"><i class="fas fa-search"></i> {{ $searchTerm }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ====== الجدول ====== --}}
        @if($employees->isEmpty())
            <div class="alert alert-warning text-center py-5">
                <i class="fas fa-users-slash fa-3x mb-3"></i>
                <h5>لا يوجد موظفون مطابقون للفلاتر</h5>
                <p class="mb-0 small text-muted">جرّب تغيير المشاريع أو الأقسام أو إلغاء فلاتر البحث</p>
            </div>
        @else
            @php
                $showProjectCol = count($selectedProjectIds) > 1;
                $showDeptCol    = count($selectedDepartmentIds) > 1;
            @endphp

            {{-- ✅ شريط البحث فوق الجدول (بحث فوري) --}}
            <div class="table-search-bar">
                <div class="d-flex align-items-center gap-3 flex-wrap justify-content-center">
                    <div class="flex-grow-1" style="min-width: 240px;">
                        <input type="text"
                               id="tableSearchInput"
                               class="table-search-input"
                               placeholder="🔍 بحث فوري.."
                               autocomplete="off">
                    </div>
                    <div class="search-results-count">
                        <i class="fas fa-users me-1"></i>
                        <strong id="visibleCount">{{ $employees->count() }}</strong> من أصل {{ $employees->count() }} موظف
                    </div>
                    <button type="button" id="clearTableSearch" class="btn btn-sm btn-outline-secondary" style="display:none;">
                        <i class="fas fa-times"></i> مسح
                    </button>
                </div>
            </div>

            {{-- ✅ عرض الجدول --}}
            <div id="evaluationTableWrapper">
                @if($shouldGroupByDept && !empty($employeesGroupedByDept))

                    {{-- 🔹 عرض حسب الأقسام (كل قسم بجدول مستقل) --}}
                    @foreach($employeesGroupedByDept as $deptData)
                        <div class="dept-section" data-dept-section="{{ $deptData['name'] }}">
                            <div class="dept-section-header">
                                <span class="dept-section-title">
                                    <i class="fas fa-building"></i>
                                    {{ $deptData['name'] }}
                                </span>
                                <span class="dept-section-count">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $deptData['count'] }} موظف
                                </span>
                            </div>
                            <div class="table-responsive">
                                <table class="evaluation-table" id="evaluationTable-{{ $loop->index }}">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">#</th>
                                            <th>الموظف</th>
                                            @if($showDeptCol)
                                                <th>القسم</th>
                                            @endif
                                            @if($showProjectCol)
                                                <th>المشروع</th>
                                            @endif
                                            @if($canViewHiddenSalary)
                                                <th style="min-width: 130px;">الراتب</th>
                                            @endif
                                            <th style="min-width: 300px;">مستوى الأهمية</th>
                                            <th style="min-width: 240px;">الملاحظات / مهامه</th>
                                            <th style="width: 110px;">الحفظ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deptData['employees'] as $idx => $emp)
                                            @php
                                                $rowClass = match($emp->importance_level) {
                                                    'critical'  => 'row-critical',
                                                    'important' => 'row-important',
                                                    'medium'    => 'row-medium',
                                                    'low'       => 'row-low',
                                                    default     => 'row-unrated',
                                                };

                                                $isManager    = $emp->job_title && str_contains($emp->job_title, 'مدير');
                                                $isSupervisor = $emp->job_title && str_contains($emp->job_title, 'مشرف');

                                                $searchData = strtolower(trim(
                                                    $emp->name . ' ' .
                                                    ($emp->job_title ?? '') . ' ' .
                                                    'EMP-' . $emp->id . ' ' .
                                                    ($emp->department->name ?? '') . ' ' .
                                                    ($emp->project->name ?? '') . ' ' .
                                                    $deptData['name']
                                                ));
                                            @endphp
                                            <tr data-employee-id="{{ $emp->id }}"
                                                data-dirty="0"
                                                class="{{ $rowClass }}"
                                                data-search="{{ $searchData }}">
                                                <td class="fw-bold text-muted">{{ $idx + 1 }}</td>
                                                <td class="emp-name-cell">
                                                    <span class="emp-name">
                                                        @if($isManager)
                                                            <span class="role-badge role-manager">👑 مدير</span>
                                                        @elseif($isSupervisor)
                                                            <span class="role-badge role-supervisor">⭐ مشرف</span>
                                                        @endif
                                                        {{ $emp->name }}
                                                    </span>
                                                    <div class="emp-meta">
                                                        <span><i class="fas fa-id-badge"></i>EMP-{{ $emp->id }}</span>
                                                        @if($emp->job_title)
                                                            <span><i class="fas fa-briefcase"></i>{{ $emp->job_title }}</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                @if($showDeptCol)
                                                    <td>
                                                        <span class="dept-badge">{{ $emp->department->name ?? '-' }}</span>
                                                    </td>
                                                @endif
                                                @if($showProjectCol)
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $emp->project->name ?? '-' }}</span>
                                                    </td>
                                                @endif
                                                @if($canViewHiddenSalary)
                                                    <td class="salary-cell">
                                                        @if($emp->salary_hidden)
                                                            <span class="salary-hidden" title="راتب مخفي">{{ $emp->hidden_dots }}</span>
                                                        @else
                                                            <span class="salary-amount">{{ number_format($emp->base_salary, 2) }}</span>
                                                            @if($emp->currency === 'USD')
                                                                <span class="salary-currency-badge usd">USD</span>
                                                            @elseif($emp->currency === 'LYD')
                                                                <span class="salary-currency-badge lyd">LYD</span>
                                                            @else
                                                                <span class="salary-currency-badge">{{ $emp->currency }}</span>
                                                            @endif
                                                        @endif
                                                    </td>
                                                @endif
                                                <td>
                                                    <div class="importance-selector" data-emp="{{ $emp->id }}">
                                                        <button type="button"
                                                            class="importance-btn {{ $emp->importance_level === 'critical' ? 'active-critical' : '' }}"
                                                            data-level="critical" data-emp="{{ $emp->id }}">
                                                            <span class="badge-dot"></span>بالغ الأهمية
                                                        </button>
                                                        <button type="button"
                                                            class="importance-btn {{ $emp->importance_level === 'important' ? 'active-important' : '' }}"
                                                            data-level="important" data-emp="{{ $emp->id }}">
                                                            <span class="badge-dot"></span>مهم
                                                        </button>
                                                        <button type="button"
                                                            class="importance-btn {{ $emp->importance_level === 'medium' ? 'active-medium' : '' }}"
                                                            data-level="medium" data-emp="{{ $emp->id }}">
                                                            <span class="badge-dot"></span>متوسط
                                                        </button>
                                                        <button type="button"
                                                            class="importance-btn {{ $emp->importance_level === 'low' ? 'active-low' : '' }}"
                                                            data-level="low" data-emp="{{ $emp->id }}">
                                                            <span class="badge-dot"></span>غير هام
                                                        </button>
                                                    </div>
                                                </td>
                                                <td>
                                                    <textarea class="notes-input"
                                                        data-emp="{{ $emp->id }}"
                                                        rows="2"
                                                        placeholder="اكتب ملاحظاتك عن الموظف ومهامه...">{{ $emp->evaluation_notes }}</textarea>
                                                </td>
                                                <td style="width: 110px;">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-success row-save-btn"
                                                            data-emp="{{ $emp->id }}"
                                                            title="حفظ تقييم هذا الموظف">
                                                        <i class="fas fa-save me-1"></i>حفظ
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach

                @else

                    {{-- 🔹 عرض عادي (بدون تجميع) --}}
                    <div class="card shadow-sm border-0">
                        <div class="table-responsive">
                            <table class="evaluation-table" id="evaluationTable">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>الموظف</th>
                                        @if($showDeptCol)
                                            <th>القسم</th>
                                        @endif
                                        @if($showProjectCol)
                                            <th>المشروع</th>
                                        @endif
                                        @if($canViewHiddenSalary)
                                            <th style="min-width: 130px;">الراتب</th>
                                        @endif
                                        <th style="min-width: 300px;">مستوى الأهمية</th>
                                        <th style="min-width: 240px;">الملاحظات / مهامه</th>
                                        <th style="width: 110px;">الحفظ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($employees as $index => $emp)
                                        @php
                                            $rowClass = match($emp->importance_level) {
                                                'critical'  => 'row-critical',
                                                'important' => 'row-important',
                                                'medium'    => 'row-medium',
                                                'low'       => 'row-low',
                                                default     => 'row-unrated',
                                            };

                                            $isManager    = $emp->job_title && str_contains($emp->job_title, 'مدير');
                                            $isSupervisor = $emp->job_title && str_contains($emp->job_title, 'مشرف');

                                            $searchData = strtolower(trim(
                                                $emp->name . ' ' .
                                                ($emp->job_title ?? '') . ' ' .
                                                'EMP-' . $emp->id . ' ' .
                                                ($emp->department->name ?? '') . ' ' .
                                                ($emp->project->name ?? '')
                                            ));
                                        @endphp
                                        <tr data-employee-id="{{ $emp->id }}"
                                            data-dirty="0"
                                            class="{{ $rowClass }}"
                                            data-search="{{ $searchData }}">
                                            <td class="fw-bold text-muted">{{ $index + 1 }}</td>
                                            <td class="emp-name-cell">
                                                <span class="emp-name">
                                                    @if($isManager)
                                                        <span class="role-badge role-manager">👑 مدير</span>
                                                    @elseif($isSupervisor)
                                                        <span class="role-badge role-supervisor">⭐ مشرف</span>
                                                    @endif
                                                    {{ $emp->name }}
                                                </span>
                                                <div class="emp-meta">
                                                    <span><i class="fas fa-id-badge"></i>EMP-{{ $emp->id }}</span>
                                                    @if($emp->job_title)
                                                        <span><i class="fas fa-briefcase"></i>{{ $emp->job_title }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            @if($showDeptCol)
                                                <td>
                                                    <span class="dept-badge">{{ $emp->department->name ?? '-' }}</span>
                                                </td>
                                            @endif
                                            @if($showProjectCol)
                                                <td>
                                                    <span class="badge bg-secondary">{{ $emp->project->name ?? '-' }}</span>
                                                </td>
                                            @endif
                                            @if($canViewHiddenSalary)
                                                <td class="salary-cell">
                                                    @if($emp->salary_hidden)
                                                        <span class="salary-hidden" title="راتب مخفي">{{ $emp->hidden_dots }}</span>
                                                    @else
                                                        <span class="salary-amount">{{ number_format($emp->base_salary, 2) }}</span>
                                                        @if($emp->currency === 'USD')
                                                            <span class="salary-currency-badge usd">USD</span>
                                                        @elseif($emp->currency === 'LYD')
                                                            <span class="salary-currency-badge lyd">LYD</span>
                                                        @else
                                                            <span class="salary-currency-badge">{{ $emp->currency }}</span>
                                                        @endif
                                                    @endif
                                                </td>
                                            @endif
                                            <td>
                                                <div class="importance-selector" data-emp="{{ $emp->id }}">
                                                    <button type="button"
                                                        class="importance-btn {{ $emp->importance_level === 'critical' ? 'active-critical' : '' }}"
                                                        data-level="critical" data-emp="{{ $emp->id }}">
                                                        <span class="badge-dot"></span>بالغ الأهمية
                                                    </button>
                                                    <button type="button"
                                                        class="importance-btn {{ $emp->importance_level === 'important' ? 'active-important' : '' }}"
                                                        data-level="important" data-emp="{{ $emp->id }}">
                                                        <span class="badge-dot"></span>مهم
                                                    </button>
                                                    <button type="button"
                                                        class="importance-btn {{ $emp->importance_level === 'medium' ? 'active-medium' : '' }}"
                                                        data-level="medium" data-emp="{{ $emp->id }}">
                                                        <span class="badge-dot"></span>متوسط
                                                    </button>
                                                    <button type="button"
                                                        class="importance-btn {{ $emp->importance_level === 'low' ? 'active-low' : '' }}"
                                                        data-level="low" data-emp="{{ $emp->id }}">
                                                        <span class="badge-dot"></span>غير هام
                                                    </button>
                                                </div>
                                            </td>
                                            <td>
                                                <textarea class="notes-input"
                                                    data-emp="{{ $emp->id }}"
                                                    rows="2"
                                                    placeholder="اكتب ملاحظاتك عن الموظف ومهامه...">{{ $emp->evaluation_notes }}</textarea>
                                            </td>
                                            <td style="width: 110px;">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-success row-save-btn"
                                                        data-emp="{{ $emp->id }}"
                                                        title="حفظ تقييم هذا الموظف">
                                                    <i class="fas fa-save me-1"></i>حفظ
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                @endif
            </div>
        @endif

    @elseif(request()->has('project_ids'))
        <div class="alert alert-danger text-center py-5">
            <i class="fas fa-times-circle fa-3x mb-3"></i>
            <h5>المشاريع غير موجودة</h5>
            <p class="mb-0 small">المشاريع المحددة غير موجودة أو غير مصرح لك بالوصول إليها</p>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-hand-pointer fa-3x text-primary mb-3"></i>
            <h5 class="mb-2">اختر مشروعاً أو أكثر للبدء</h5>
            <p class="mb-0 small text-muted">سيظهر لك موظفو المشاريع المختارة لتقييمهم</p>
        </div>
    @endif

</div>

{{-- ====== تجهيز البيانات للـ JavaScript ====== --}}
@php
    $selectedProjectsNamesArray = $selectedProjects->pluck('name')->values()->toArray();

    $selectedDeptNamesArray = collect($selectedDepartmentIds)->map(function($id) use ($allDepartments) {
        if ($id === 'all') return 'جميع الأقسام';
        if ($id === 'operational') return 'القوى التشغيلية';
        if ($id === 'non_operational') return 'غير التشغيلية';
        $dept = $allDepartments->firstWhere('id', $id);
        return $dept ? $dept->name : (string) $id;
    })->values()->toArray();

    $employeesDataArray = $employees->map(function($e) use ($canViewHiddenSalary) {
        $salaryAmount   = null;
        $salaryCurrency = null;
        $salaryHidden   = false;

        if ($canViewHiddenSalary) {
            if ($e->salary_hidden) {
                $salaryHidden = true;
            } else {
                $salaryAmount   = number_format($e->base_salary, 2);
                $salaryCurrency = $e->currency;
            }
        }

        return [
            'id'               => $e->id,
            'name'             => $e->name,
            'project_name'     => $e->project->name ?? '-',
            'department_name'  => $e->department->name ?? '-',
            'job_title'        => $e->job_title ?? '-',
            'importance_level' => $e->importance_level,
            'evaluation_notes' => $e->evaluation_notes,
            'salary_amount'    => $salaryAmount,
            'salary_currency'  => $salaryCurrency,
            'salary_hidden'    => $salaryHidden,
        ];
    })->values()->toArray();

    $employeesGroupedByDeptForJs = [];
    foreach ($employeesGroupedByDept as $dept) {
        $deptEmployees = [];
        foreach ($dept['employees'] as $e) {
            $salaryAmount   = null;
            $salaryCurrency = null;
            $salaryHidden   = false;

            if ($canViewHiddenSalary) {
                if ($e->salary_hidden) {
                    $salaryHidden = true;
                } else {
                    $salaryAmount   = number_format($e->base_salary, 2);
                    $salaryCurrency = $e->currency;
                }
            }

            $deptEmployees[] = [
                'id'               => $e->id,
                'name'             => $e->name,
                'project_name'     => $e->project->name ?? '-',
                'department_name'  => $e->department->name ?? '-',
                'job_title'        => $e->job_title ?? '-',
                'importance_level' => $e->importance_level,
                'evaluation_notes' => $e->evaluation_notes,
                'salary_amount'    => $salaryAmount,
                'salary_currency'  => $salaryCurrency,
                'salary_hidden'    => $salaryHidden,
            ];
        }

        $employeesGroupedByDeptForJs[] = [
            'name'      => $dept['name'],
            'count'     => $dept['count'],
            'employees' => $deptEmployees,
        ];
    }

    $showProjectColBool = count($selectedProjectIds) > 1;
    $showDeptColBool    = count($selectedDepartmentIds) > 1;

    $updateUrlTpl = route('employees.update-evaluation', ':id');
@endphp

<script>
(function() {
    'use strict';

    // ========== بيانات من PHP ==========
    const EVAL_CSRF_TOKEN      = '{{ csrf_token() }}';
    const EVAL_UPDATE_URL_TPL  = '{{ $updateUrlTpl }}';
    const EVAL_BULK_UPDATE_URL = '{{ route("employees.bulk-update-evaluations") }}';

    const evalSelectedProjectsNames = @json($selectedProjectsNamesArray);
    const evalSelectedDeptNames     = @json($selectedDeptNamesArray);
    const evalEmployeesData         = @json($employeesDataArray);
    const evalEmployeesGroupedByDept = @json($employeesGroupedByDeptForJs);
    const evalShouldGroupByDept     = {{ $shouldGroupByDept ? 'true' : 'false' }};
    const evalStats                 = @json($stats);
    const evalShowProjectCol        = {{ $showProjectColBool ? 'true' : 'false' }};
    const evalShowDeptCol           = {{ $showDeptColBool ? 'true' : 'false' }};
    const evalCanViewHiddenSalary   = {{ $canViewHiddenSalary ? 'true' : 'false' }};
    const evalCompanyName           = @json(config('app.company_name', 'اسم الشركة'));
    const evalLogoUrl               = @json(asset('img/logoo.jpg'));

    // ========== Tom Select ==========
    document.addEventListener('DOMContentLoaded', function() {
        if (window.TomSelect) {
            if (document.getElementById('projectSelect')) {
                new TomSelect('#projectSelect', {
                    plugins: ['remove_button'],
                    maxItems: null,
                    placeholder: 'اختر المشاريع...',
                    hideSelected: true,
                    closeAfterSelect: false,
                    dropdownParent: 'body',
                });
            }

            if (document.getElementById('departmentSelect')) {
                new TomSelect('#departmentSelect', {
                    plugins: ['remove_button'],
                    maxItems: null,
                    placeholder: 'اختر الأقسام...',
                    hideSelected: true,
                    closeAfterSelect: false,
                    dropdownParent: 'body',
                });
            }
        }

        document.getElementById('selectAllProjects')?.addEventListener('click', function() {
            const sel = document.getElementById('projectSelect');
            if (!sel) return;
            Array.from(sel.options).forEach(o => o.selected = true);
            if (sel.tomselect) sel.tomselect.sync();
        });
        document.getElementById('deselectAllProjects')?.addEventListener('click', function() {
            const sel = document.getElementById('projectSelect');
            if (!sel) return;
            Array.from(sel.options).forEach(o => o.selected = false);
            if (sel.tomselect) sel.tomselect.sync();
        });

        document.getElementById('selectAllDepartments')?.addEventListener('click', function() {
            const sel = document.getElementById('departmentSelect');
            if (!sel) return;
            Array.from(sel.options).forEach(o => { if (!o.disabled) o.selected = true; });
            if (sel.tomselect) sel.tomselect.sync();
        });
        document.getElementById('deselectAllDepartments')?.addEventListener('click', function() {
            const sel = document.getElementById('departmentSelect');
            if (!sel) return;
            Array.from(sel.options).forEach(o => o.selected = false);
            if (sel.tomselect) sel.tomselect.sync();
        });
    });

    // ========== إدارة الأهمية ==========
    document.querySelectorAll('.importance-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const empId = this.dataset.emp;
            const level = this.dataset.level;
            const group = document.querySelector('.importance-selector[data-emp="' + empId + '"]');

            group.querySelectorAll('.importance-btn').forEach(b => {
                b.classList.remove('active-critical', 'active-important', 'active-medium', 'active-low');
            });

            this.classList.add('active-' + level);
            updateRowColor(empId, level);
            markRowDirty(empId);
        });
    });

    function updateRowColor(empId, level) {
        const row = document.querySelector('tr[data-employee-id="' + empId + '"]');
        if (!row) return;
        row.classList.remove('row-critical', 'row-important', 'row-medium', 'row-low', 'row-unrated');
        if (level) row.classList.add('row-' + level);
        else row.classList.add('row-unrated');
    }

    function markRowDirty(empId) {
        const row = document.querySelector('tr[data-employee-id="' + empId + '"]');
        if (!row) return;
        row.dataset.dirty = '1';

        const saveBtn = row.querySelector('.row-save-btn');
        if (saveBtn) {
            saveBtn.classList.remove('btn-outline-success');
            saveBtn.classList.add('btn-success');
            saveBtn.innerHTML = '<i class="fas fa-save me-1"></i>حفظ';
        }
    }

    function markRowClean(empId) {
        const row = document.querySelector('tr[data-employee-id="' + empId + '"]');
        if (!row) return;
        row.dataset.dirty = '0';

        const saveBtn = row.querySelector('.row-save-btn');
        if (saveBtn) {
            saveBtn.classList.remove('btn-success');
            saveBtn.classList.add('btn-outline-success');
            saveBtn.innerHTML = '<i class="fas fa-check me-1"></i>محفوظ';
            setTimeout(() => {
                saveBtn.innerHTML = '<i class="fas fa-save me-1"></i>حفظ';
            }, 1500);
        }
    }

    document.querySelectorAll('.notes-input').forEach(input => {
        input.addEventListener('input', function() {
            markRowDirty(this.dataset.emp);
        });
    });

    document.querySelectorAll('.row-save-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const empId = this.dataset.emp;
            saveSingleRow(empId, this);
        });
    });

    async function saveSingleRow(empId, buttonEl) {
        const row = document.querySelector('tr[data-employee-id="' + empId + '"]');
        if (!row) return;

        const activeBtn = row.querySelector('.importance-btn.active-critical, .importance-btn.active-important, .importance-btn.active-medium, .importance-btn.active-low');
        const notesField = row.querySelector('.notes-input');

        const level = activeBtn ? activeBtn.dataset.level : null;
        const notes = notesField ? notesField.value.trim() : '';

        const originalHtml = buttonEl.innerHTML;
        buttonEl.disabled = true;
        buttonEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        try {
            const url = EVAL_UPDATE_URL_TPL.replace(':id', empId);
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': EVAL_CSRF_TOKEN,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    importance_level: level,
                    evaluation_notes: notes,
                }),
            });

            const data = await res.json();

            if (data.success) {
                markRowClean(empId);
                showToast('success', data.message || '✅ تم الحفظ');
            } else {
                buttonEl.innerHTML = originalHtml;
                showToast('error', data.message || 'فشل الحفظ');
            }
        } catch (err) {
            console.error(err);
            buttonEl.innerHTML = originalHtml;
            showToast('error', 'فشل الاتصال بالسيرفر');
        } finally {
            buttonEl.disabled = false;
        }
    }

    // ========== حفظ الكل ==========
    document.getElementById('saveAllBtn')?.addEventListener('click', async function() {
        const btn = this;
        const originalHtml = btn.innerHTML;

        const dirtyRows = document.querySelectorAll('tr[data-employee-id][data-dirty="1"]');
        if (dirtyRows.length === 0) {
            showToast('info', 'ℹ️ لا توجد تغييرات غير محفوظة');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>جارٍ الحفظ...';

        const evaluations = [];
        dirtyRows.forEach(row => {
            const empId = row.dataset.employeeId;
            const activeBtn = row.querySelector('.importance-btn.active-critical, .importance-btn.active-important, .importance-btn.active-medium, .importance-btn.active-low');
            const notesField = row.querySelector('.notes-input');

            evaluations.push({
                id: empId,
                importance: activeBtn ? activeBtn.dataset.level : null,
                notes: notesField ? notesField.value.trim() : '',
            });
        });

        try {
            const res = await fetch(EVAL_BULK_UPDATE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': EVAL_CSRF_TOKEN,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ evaluations }),
            });

            const data = await res.json();

            if (data.success) {
                dirtyRows.forEach(row => markRowClean(row.dataset.employeeId));
                showToast('success', data.message);
            } else {
                showToast('error', data.message || 'فشل الحفظ');
            }
        } catch (err) {
            console.error(err);
            showToast('error', 'فشل الاتصال');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    });

    // ========== Toast ==========
    function showToast(type, message) {
        const colors = {
            success: 'linear-gradient(135deg,#198754,#146c43)',
            error:   'linear-gradient(135deg,#dc3545,#a71d2a)',
            info:    'linear-gradient(135deg,#0d6efd,#0a58ca)',
        };
        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            z-index: 99999; padding: 14px 24px; border-radius: 10px;
            color: white; font-weight: 500; font-size: .9rem;
            box-shadow: 0 6px 24px rgba(0,0,0,.2);
            background: ${colors[type] || colors.info};
            animation: evalSlideDown .3s ease;
        `;
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity .3s';
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    }

    const evalStyle = document.createElement('style');
    evalStyle.textContent = '@keyframes evalSlideDown { from { opacity:0; transform: translate(-50%,-20px); } to { opacity:1; transform: translate(-50%,0); } }';
    document.head.appendChild(evalStyle);

    // ========== تحذير عند مغادرة الصفحة ==========
    window.addEventListener('beforeunload', function(e) {
        const dirty = document.querySelectorAll('tr[data-employee-id][data-dirty="1"]');
        if (dirty.length > 0) {
            e.preventDefault();
            e.returnValue = 'لديك تغييرات غير محفوظة. هل تريد المغادرة؟';
        }
    });

    // ========== البحث الفوري ==========
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput    = document.getElementById('tableSearchInput');
        const clearBtn       = document.getElementById('clearTableSearch');
        const visibleCountEl = document.getElementById('visibleCount');
        const allRows        = document.querySelectorAll('tr[data-employee-id]');
        const deptSections   = document.querySelectorAll('.dept-section');

        if (!searchInput) return;

        function filterTable() {
            const term = searchInput.value.trim().toLowerCase();
            let visible = 0;

            // فلترة الصفوف
            allRows.forEach(row => {
                const data = row.dataset.search || '';
                if (!term || data.includes(term)) {
                    row.classList.remove('hidden-by-search');
                    visible++;
                } else {
                    row.classList.add('hidden-by-search');
                }
            });

            // إخفاء بلوك القسم لو مفيش موظفين ظاهرين فيه
            deptSections.forEach(section => {
                const visibleRows = section.querySelectorAll('tbody tr[data-employee-id]:not(.hidden-by-search)');
                if (visibleRows.length === 0) {
                    section.style.display = 'none';
                } else {
                    section.style.display = '';
                }
            });

            if (visibleCountEl) visibleCountEl.textContent = visible;
            if (clearBtn) clearBtn.style.display = term ? 'inline-flex' : 'none';
        }

        searchInput.addEventListener('input', filterTable);
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                searchInput.value = '';
                filterTable();
            }
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                filterTable();
                searchInput.focus();
            });
        }
    });

    // ========== الطباعة ==========
    document.getElementById('printReportBtn')?.addEventListener('click', function() {
        printReport();
    });

    function printReport() {
        if (!evalEmployeesData.length) {
            alert('لا يوجد بيانات للطباعة');
            return;
        }

        const printWindow = window.open('', '', 'width=1400,height=900');
        const today = new Date();
        const dateString = today.toLocaleDateString('ar-EG', { year: 'numeric', month: 'long', day: 'numeric' });

        const projectsText = evalSelectedProjectsNames.join('، ');
        const deptText = evalSelectedDeptNames.length ? evalSelectedDeptNames.join('، ') : 'جميع الأقسام';

        const levelLabel = {
            critical: 'بالغ الأهمية',
            important: 'مهم',
            medium: 'متوسط',
            low: 'غير هام',
        };
        const levelColor = {
            critical: '#dc3545',
            important: '#fd7e14',
            medium: '#0d6efd',
            low: '#6c757d',
        };

        // ✅ حساب عدد الأعمدة الفعلي
        let totalColumns = 4; // # + الموظف + الأهمية + الملاحظات
        if (evalShowDeptCol) totalColumns++;
        if (evalShowProjectCol) totalColumns++;
        if (evalCanViewHiddenSalary) totalColumns++;

        // ✅ دالة ترتيب الموظفين (التقييم الأعلى أولاً، ثم الدور، ثم الاسم)
        function sortEmployees(arr) {
            return [...arr].sort((a, b) => {
                const ord = { critical: 1, important: 2, medium: 3, low: 4 };
                const impA = ord[a.importance_level] || 5;
                const impB = ord[b.importance_level] || 5;
                if (impA !== impB) return impA - impB;

                const getRole = (emp) => {
                    const t = (emp.job_title || '').toLowerCase();
                    if (t.includes('مدير')) return 1;
                    if (t.includes('مشرف')) return 2;
                    return 3;
                };
                const rA = getRole(a), rB = getRole(b);
                if (rA !== rB) return rA - rB;

                return (a.name || '').localeCompare(b.name || '', 'ar');
            });
        }

        // ✅ بناء صف موظف
        function buildRow(emp, idx) {
            const lvl = emp.importance_level;
            const lvlText = lvl ? levelLabel[lvl] : 'بدون تقييم';
            const lvlClr = lvl ? levelColor[lvl] : '#adb5bd';

            const title = (emp.job_title || '').toLowerCase();
            let roleBadge = '';
            if (title.includes('مدير')) {
                roleBadge = '<span style="background:#d4af37;color:#fff;padding:2px 6px;border-radius:8px;font-size:9px;font-weight:700;margin-left:4px;display:inline-block;white-space:nowrap;">👑 مدير</span>';
            } else if (title.includes('مشرف')) {
                roleBadge = '<span style="background:#6c5ce7;color:#fff;padding:2px 6px;border-radius:8px;font-size:9px;font-weight:700;margin-left:4px;display:inline-block;white-space:nowrap;">⭐ مشرف</span>';
            }

            let salaryHtml = '';
            if (evalCanViewHiddenSalary) {
                if (emp.salary_hidden) {
                    salaryHtml = '<td style="text-align:center;font-weight:600;"><span style="color:#adb5bd;letter-spacing:1px;">••••••</span></td>';
                } else if (emp.salary_amount) {
                    const currBg = emp.salary_currency === 'USD' ? '#0d6efd' : '#198754';
                    salaryHtml = '<td style="text-align:center;font-weight:700;white-space:nowrap;">' +
                        '<span style="color:#198754;">' + emp.salary_amount + '</span> ' +
                        '<span style="background:' + currBg + ';color:#fff;padding:1px 5px;border-radius:4px;font-size:9px;font-weight:700;">' + emp.salary_currency + '</span>' +
                        '</td>';
                } else {
                    salaryHtml = '<td style="text-align:center;">—</td>';
                }
            }

            return `
            <tr>
                <td style="text-align:center;padding:6px 4px;font-weight:600;color:#6c757d;">${idx}</td>
                <td style="text-align:center;padding:6px 10px;">
                    <div style="line-height:1.4;">${roleBadge}<strong style="font-size:11px;color:#212529;">${emp.name}</strong></div>
                    <small style="color:#6c757d;font-size:9px;">EMP-${emp.id}${emp.job_title && emp.job_title !== '-' ? ' • ' + emp.job_title : ''}</small>
                </td>
                ${evalShowDeptCol ? '<td style="text-align:center;font-size:10.5px;">' + emp.department_name + '</td>' : ''}
                ${evalShowProjectCol ? '<td style="text-align:center;font-size:10px;">' + emp.project_name + '</td>' : ''}
                ${salaryHtml}
                <td style="text-align:center;">
                    <span style="background:${lvlClr};color:#fff;padding:3px 10px;border-radius:12px;font-size:10px;font-weight:700;white-space:nowrap;display:inline-block;">
                        ${lvlText}
                    </span>
                </td>
                <td style="text-align:center;padding:6px 10px;word-wrap:break-word;white-space:normal;font-size:10.5px;color:#495057;">
                    ${emp.evaluation_notes || '<span style="color:#adb5bd;">—</span>'}
                </td>
            </tr>`;
        }

        // ✅ بناء جدول قسم
        function buildDeptTable(dept) {
            const sortedEmps = sortEmployees(dept.employees);
            const rowsHtml = sortedEmps.map((emp, i) => buildRow(emp, i + 1)).join('');

            return `
            <div class="dept-block">
                <table class="dept-table">
                    <colgroup>
                        <col style="width: 4%;">
                        <col style="width: 28%;">
                        ${evalShowDeptCol ? '<col style="width: 15%;">' : ''}
                        ${evalShowProjectCol ? '<col style="width: 15%;">' : ''}
                        ${evalCanViewHiddenSalary ? '<col style="width: 10%;">' : ''}
                        <col style="width: 12%;">
                        <col>
                    </colgroup>
                    <thead>
                        <tr class="dept-title-row">
                            <th colspan="${totalColumns}" class="dept-title-cell">
                                <div class="dept-title-inner">
                                    <span class="dept-title-name">🏢 ${dept.name}</span>
                                    <span class="dept-title-count">
                                        <i class="fas fa-users"></i> ${sortedEmps.length} موظف
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr>
                            <th>#</th>
                            <th>الموظف</th>
                            ${evalShowDeptCol ? '<th>القسم</th>' : ''}
                            ${evalShowProjectCol ? '<th>المشروع</th>' : ''}
                            ${evalCanViewHiddenSalary ? '<th>الراتب</th>' : ''}
                            <th>مستوى الأهمية</th>
                            <th>الملاحظات / المهام</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${rowsHtml}
                    </tbody>
                </table>
            </div>`;
        }

        // ✅ بناء جسم الجدول
        let bodyHtml = '';

        if (evalShouldGroupByDept && evalEmployeesGroupedByDept.length > 0) {
            evalEmployeesGroupedByDept.forEach(dept => {
                bodyHtml += buildDeptTable(dept);
            });
        } else {
            const sorted = sortEmployees(evalEmployeesData);
            const rowsHtml = sorted.map((emp, i) => buildRow(emp, i + 1)).join('');

            bodyHtml = `
            <table class="single-table">
                <colgroup>
                    <col style="width: 4%;">
                    <col style="width: 28%;">
                    ${evalShowDeptCol ? '<col style="width: 15%;">' : ''}
                    ${evalShowProjectCol ? '<col style="width: 15%;">' : ''}
                    ${evalCanViewHiddenSalary ? '<col style="width: 10%;">' : ''}
                    <col style="width: 12%;">
                    <col>
                </colgroup>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الموظف</th>
                        ${evalShowDeptCol ? '<th>القسم</th>' : ''}
                        ${evalShowProjectCol ? '<th>المشروع</th>' : ''}
                        ${evalCanViewHiddenSalary ? '<th>الراتب</th>' : ''}
                        <th>مستوى الأهمية</th>
                        <th>الملاحظات / المهام</th>
                    </tr>
                </thead>
                <tbody>
                    ${rowsHtml}
                </tbody>
            </table>`;
        }

        const html = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تقرير تقييم الموظفين</title>
            <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body {
                    font-family: 'Tajawal', Arial, sans-serif;
                    direction: rtl;
                    background: #fff;
                    color: #212529;
                    padding: 15px 20px;
                    font-size: 12px;
                    line-height: 1.4;
                    text-align: center; /* ✅ توسيط كل النصوص */
                }

                /* ====== رأس التقرير ====== */
                .header {
                    text-align: center;
                    padding-bottom: 10px;
                    margin-bottom: 14px;
                    border-bottom: 2px solid #1e3c72;
                    position: relative;
                }
                .header::after {
                    content: '';
                    position: absolute;
                    bottom: -2px; right: 0; left: 0;
                    height: 2px;
                    background: linear-gradient(90deg, #1e3c72, #2a5298, #1e3c72);
                }
                .logo { height: 45px; margin: 0 auto 5px auto; display: block; }
                .company-name {
                    font-size: 18px;
                    font-weight: 900;
                    color: #1e3c72;
                    margin: 3px 0;
                    text-align: center;
                }
                .report-title {
                    font-size: 13px;
                    color: #495057;
                    font-weight: 700;
                    margin: 3px 0;
                    text-align: center;
                }
                .print-date {
                    font-size: 10px;
                    color: #7f8c8d;
                    text-align: center;
                }

                /* ====== شريط المعلومات ====== */
                .info-bar {
                    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
                    color: #fff;
                    padding: 8px 15px;
                    border-radius: 6px;
                    margin-bottom: 12px;
                    display: flex;
                    justify-content: space-around;
                    gap: 10px;
                    flex-wrap: wrap;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                    text-align: center;
                }
                .info-item { font-size: 10.5px; }
                .info-item strong { color: #ffd700; font-weight: 800; }

                /* ====== كروت الإحصائيات ====== */
                .stats-row {
                    display: grid;
                    grid-template-columns: repeat(6, 1fr);
                    gap: 6px;
                    margin-bottom: 14px;
                }
                .stat-card {
                    background: #fff;
                    border-radius: 6px;
                    padding: 6px 4px;
                    text-align: center;
                    border: 1.5px solid #e9ecef;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .stat-num {
                    font-size: 16px;
                    font-weight: 900;
                    line-height: 1;
                    margin-bottom: 2px;
                    text-align: center;
                }
                .stat-label {
                    font-size: 9px;
                    color: #6c757d;
                    font-weight: 700;
                    text-align: center;
                }

                /* ====== الجداول ====== */
                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 11px;
                    table-layout: fixed;
                    margin-bottom: 10px;
                }
                thead { display: table-header-group; }
                tbody tr { page-break-inside: avoid; }
                tbody td {
                    border: 1px solid #dee2e6;
                    padding: 6px 8px;
                    vertical-align: middle;
                    text-align: center;
                }

                /* ====== بلوك القسم ====== */
                .dept-block {
                    margin-bottom: 14px;
                    page-break-inside: auto;
                }
                .dept-block:last-child { margin-bottom: 0; }
                
                /* ✅ رأس عنوان القسم */
                .dept-title-row th.dept-title-cell {
                    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
                    color: #fff;
                    padding: 8px 15px;
                    font-size: 12px;
                    font-weight: 900;
                    text-align: center;
                    border: 1px solid #15294d;
                    border-bottom: none;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                    page-break-after: avoid;
                    break-after: avoid;
                }
                .dept-title-inner {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    width: 100%;
                }
                .dept-title-name { font-weight: 900; text-align: center; }
                .dept-title-count {
                    background: rgba(255,255,255,0.25);
                    padding: 2px 10px;
                    border-radius: 10px;
                    font-size: 10px;
                    font-weight: 700;
                    border: 1px solid rgba(255,255,255,0.3);
                    white-space: nowrap;
                }

                /* ✅ رؤوس أعمدة الجدول */
                .dept-table thead tr:not(.dept-title-row) th,
                .single-table thead th {
                    background: #2c3e50;
                    color: #fff;
                    padding: 6px 4px;
                    font-weight: 700;
                    font-size: 10px;
                    border: 1px solid #1a252f;
                    text-align: center;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                /* ====== الفوتر ====== */
                .footer {
                    margin-top: 15px;
                    padding-top: 10px;
                    border-top: 1.5px solid #dee2e6;
                    text-align: center;
                    font-size: 9px;
                    color: #7f8c8d;
                }
                .footer strong { color: #1e3c72; }

                @media print {
                    @page { size: A4 landscape; margin: 10mm 12mm; }
                    body { margin: 0; padding: 0; font-size: 10px; }
                    .dept-title-row { page-break-after: avoid; }
                }
            </style>
        </head>
        <body>

            <!-- رأس التقرير -->
            <div class="header">
                <img src="${evalLogoUrl}" class="logo" onerror="this.style.display='none'">
                <div class="company-name">${evalCompanyName}</div>
                <div class="report-title">تقرير تقييم الموظفين</div>
                <div class="print-date">📅 تاريخ الطباعة: ${dateString}</div>
            </div>

            <!-- شريط المعلومات -->
            <div class="info-bar">
                <div class="info-item"><strong>📁 المشاريع:</strong> ${projectsText}</div>
                <div class="info-item"><strong>🏢 الأقسام:</strong> ${deptText}</div>
                <div class="info-item"><strong>👥 إجمالي الموظفين:</strong> ${evalStats.total_employees}</div>
            </div>

            <!-- كروت الإحصائيات -->
            <div class="stats-row">
                <div class="stat-card"><div class="stat-num" style="color:#6f42c1;">${evalStats.total_employees}</div><div class="stat-label">الإجمالي</div></div>
                <div class="stat-card" style="border-color:${levelColor.critical};"><div class="stat-num" style="color:${levelColor.critical};">${evalStats.critical}</div><div class="stat-label">بالغ الأهمية</div></div>
                <div class="stat-card" style="border-color:${levelColor.important};"><div class="stat-num" style="color:${levelColor.important};">${evalStats.important}</div><div class="stat-label">مهم</div></div>
                <div class="stat-card" style="border-color:${levelColor.medium};"><div class="stat-num" style="color:${levelColor.medium};">${evalStats.medium}</div><div class="stat-label">متوسط</div></div>
                <div class="stat-card" style="border-color:${levelColor.low};"><div class="stat-num" style="color:${levelColor.low};">${evalStats.low}</div><div class="stat-label">غير هام</div></div>
                <div class="stat-card" style="border-color:#adb5bd;"><div class="stat-num" style="color:#adb5bd;">${evalStats.unrated}</div><div class="stat-label">بدون تقييم</div></div>
            </div>

            <!-- الجدول / الجداول -->
            ${bodyHtml}

            <!-- الفوتر -->
            <div class="footer">
                <div>تم إنشاء هذا التقرير تلقائياً من نظام إدارة الموظفين - ${evalCompanyName} © ${today.getFullYear()}</div>
            </div>

            <script>
                // ✅ إغلاق شاشة الطباعة تلقائياً بعد الانتهاء أو الإلغاء
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                        // إغلاق النافذة بعد فترة قصيرة من إغلاق نافذة الطباعة
                        setTimeout(function() { window.close(); }, 1000);
                    }, 500);
                };
            <\/script>
        </body>
        </html>`;

        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
    }
    
})();
</script>

@endsection