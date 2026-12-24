@extends('layouts.app')

@section('title', 'تسجيل أيام المهمة بالخارج')

@section('content')
@php
    // التأكد من وجود المتغيرات
    if (!isset($attendanceDays)) $attendanceDays = [];
    if (!isset($selectedDays)) $selectedDays = [];
@endphp

<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

<style>
    .day-box {
        display: inline-block;
        width: 45px;
        height: 50px;
        text-align: center;
        margin: 2px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        transition: all 0.2s ease;
        border: 2px solid #e0e0e0;
        background: #f8f9fa;
        user-select: none;
        position: relative;
        vertical-align: top;
        padding-top: 4px;
    }
    
    .day-box .day-number {
        display: block;
        font-size: 16px;
        line-height: 1.2;
    }
    
    .day-box .day-name {
        display: block;
        font-size: 8px;
        line-height: 1.2;
        opacity: 0.7;
    }
    
    .day-box:hover:not(.mission) {
        transform: scale(1.08);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .day-box.weekend {
        background: #f3e5f5;
        color: #6a1b9a;
        border-color: #ce93d8;
    }
    
    .day-box.absent {
        background: #fff8e1;
        color: #f57f17;
        border-color: #ffd54f;
    }
    
    .day-box.present {
        background: #e8f5e9;
        color: #2e7d32;
        border-color: #a5d6a7;
    }
    
    .day-box.mission {
        background: #fff3e0;
        color: #e65100;
        border-color: #ffcc80;
        cursor: default;
    }
    
    .day-box.selected {
        background: #1a237e !important;
        color: white !important;
        border-color: #1a237e !important;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(26, 35, 126, 0.3);
    }
    
    .day-box.selected .day-name {
        color: rgba(255,255,255,0.8);
    }
    
    .day-box .check-mark {
        position: absolute;
        top: -6px;
        right: -6px;
        background: #1a237e;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        line-height: 18px;
        text-align: center;
        display: none;
    }
    
    .day-box.selected .check-mark {
        display: block;
    }
    
    .day-box .mission-badge {
        position: absolute;
        bottom: -2px;
        left: 50%;
        transform: translateX(-50%);
        background: #e65100;
        color: white;
        font-size: 7px;
        padding: 1px 6px;
        border-radius: 8px;
        white-space: nowrap;
    }
    
    .selected-days-summary {
        background: linear-gradient(135deg, #e8f0fe 0%, #d4e0f7 100%);
        border: 2px solid #1a237e;
        border-radius: 12px;
        padding: 15px 20px;
        margin: 15px 0;
    }
    
    .day-tag {
        display: inline-block;
        background: #1a237e;
        color: white;
        padding: 4px 14px;
        border-radius: 20px;
        margin: 3px;
        font-size: 13px;
        font-weight: 500;
    }
    
    .legend-box {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 4px;
        margin-left: 5px;
        vertical-align: middle;
        border: 1px solid #ddd;
    }
    
    .legend-item {
        display: inline-block;
        margin-left: 15px;
        font-size: 13px;
    }
    
    .btn-mission {
        background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
        color: white;
        border: none;
        padding: 12px 40px;
        font-weight: bold;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 16px;
    }
    
    .btn-mission:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26, 35, 126, 0.4);
        color: white;
    }
    
    .btn-mission:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .btn-danger-mission {
        background: #c62828;
        color: white;
        border: none;
        padding: 2px 10px;
        border-radius: 4px;
        font-size: 11px;
        transition: all 0.2s ease;
    }
    
    .btn-danger-mission:hover {
        background: #b71c1c;
        color: white;
        transform: scale(1.05);
    }
    
    .bg-gradient-dark {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    }
    
    .filter-card {
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        background: #fafafa;
    }
    
    /* تنسيق Tom Select */
    .ts-control {
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        min-height: 42px !important;
        padding: 5px !important;
        font-family: 'Noto Sans Arabic', sans-serif !important;
    }
    
    .ts-control input {
        font-family: 'Noto Sans Arabic', sans-serif !important;
        font-size: 14px !important;
    }
    
    .ts-dropdown {
        border-radius: 8px !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
        border: 1px solid #e0e0e0 !important;
        font-family: 'Noto Sans Arabic', sans-serif !important;
    }
    
    .ts-dropdown .option {
        padding: 10px 15px !important;
        font-size: 14px !important;
        border-bottom: 1px solid #f0f0f0 !important;
    }
    
    .ts-dropdown .option:last-child {
        border-bottom: none !important;
    }
    
    .ts-dropdown .active {
        background: #1a237e !important;
        color: white !important;
    }
    
    .ts-dropdown .option:hover {
        background: #e8f0fe !important;
    }
    
    .ts-dropdown .option .highlight {
        background: #ffd54f !important;
        color: #1a237e !important;
    }
    
    .item {
        display: inline-flex !important;
        align-items: center !important;
        margin: 2px !important;
        font-size: 13px !important;
        background: #1a237e !important;
        color: white !important;
        border: none !important;
        border-radius: 20px !important;
        padding: 4px 12px !important;
    }
    
    .item .remove {
        margin-left: 5px !important;
        color: white !important;
        opacity: 0.8 !important;
        font-weight: bold !important;
        cursor: pointer !important;
    }
    
    .item .remove:hover {
        opacity: 1 !important;
        color: #ffd54f !important;
    }
    
    @media (max-width: 768px) {
        .day-box {
            width: 35px;
            height: 40px;
            font-size: 11px;
        }
        .day-box .day-number {
            font-size: 13px;
        }
        .day-box .day-name {
            font-size: 7px;
        }
        .day-box .check-mark {
            width: 14px;
            height: 14px;
            font-size: 8px;
            line-height: 14px;
            top: -4px;
            right: -4px;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-gradient-dark text-white py-3">
            <h4 class="mb-0 fw-bold text-center">
                <i class="fas fa-briefcase me-2"></i>
                تسجيل أيام المهمة بالخارج
            </h4>
            <p class="text-center text-white-50 mb-0 small">
                اختر الموظف ثم اختر الأيام التي كان فيها في مهمة بالخارج
            </p>
        </div>
        
        <div class="card-body">
            @include('partials.alerts')
            
            <!-- فلاتر البحث -->
            <div class="filter-card bg-light p-4 rounded-3 mb-4">
                <form method="GET" action="{{ route('mission-days.index') }}" id="filterForm">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">المشروع</label>
                            <select name="project_id" class="form-select" id="projectSelect">
                                <option value="">اختر مشروع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">القسم</label>
                            <select name="department_id" class="form-select" id="departmentSelect">
                                <option value="">كل الأقسام</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $selectedDepartmentId == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">الشهر</label>
                            <input type="month" name="month" class="form-control" 
                                   value="{{ $selectedMonth }}" 
                                   max="{{ now()->format('Y-m') }}">
                        </div>
                        
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i> عرض الموظفين
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- اختيار الموظف باستخدام Tom Select -->
            @if($selectedProjectId && $employees->isNotEmpty())
                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">اختر الموظف</label>
                        <select name="employee_id" class="form-select" id="employeeSelect">
                            <option value="">-- اختر موظف --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $selectedEmployeeId == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }} ({{ $emp->department->name ?? 'بدون قسم' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @elseif($selectedProjectId && $employees->isEmpty())
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    لا يوجد موظفين في هذا المشروع/القسم
                </div>
            @endif
            
            <!-- أيام الشهر -->
            @if($employee && !empty($attendanceDays))
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <h5 class="mb-0">
                                            <i class="fas fa-user-circle me-2 text-primary"></i>
                                            {{ $employee->name }}
                                            <span class="text-muted fs-6 fw-normal">
                                                ({{ $employee->department->name ?? 'بدون قسم' }})
                                            </span>
                                        </h5>
                                        <small class="text-muted">
                                            المشروع: {{ $employee->project->name ?? 'بدون مشروع' }}
                                        </small>
                                    </div>
                                    <div class="text-muted small">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ \Carbon\Carbon::parse($selectedMonth)->translatedFormat('F Y') }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <!-- Legend -->
                                <div class="mb-3 text-center">
                                    <span class="legend-item">
                                        <span class="legend-box" style="background:#e8f5e9;border-color:#a5d6a7;"></span>
                                        يوم حضور
                                    </span>
                                    <span class="legend-item">
                                        <span class="legend-box" style="background:#fff8e1;border-color:#ffd54f;"></span>
                                        غير حاضر
                                    </span>
                                    <span class="legend-item">
                                        <span class="legend-box" style="background:#f3e5f5;border-color:#ce93d8;"></span>
                                        عطلة (جمعة)
                                    </span>
                                    <span class="legend-item">
                                        <span class="legend-box" style="background:#fff3e0;border-color:#ffcc80;"></span>
                                        مهمة بالخارج
                                    </span>
                                    <span class="legend-item">
                                        <span class="legend-box" style="background:#1a237e;"></span>
                                        <span style="color:#1a237e;font-weight:bold;">محدد</span>
                                    </span>
                                </div>
                                
                                <!-- الأيام -->
                                <div class="text-center" id="daysContainer">
                                    @php
                                        // تجميع الأيام في صفوف (7 أيام لكل أسبوع)
                                        $weekDays = [];
                                        $currentWeek = [];
                                        
                                        // الحصول على أول يوم في الشهر
                                        $firstDay = \Carbon\Carbon::parse($selectedMonth . '-01');
                                        $firstDayOfWeek = $firstDay->dayOfWeek; // 0=الأحد, 1=الإثنين ...
                                        
                                        // إضافة أيام فارغة قبل أول يوم من الشهر
                                        for ($i = 0; $i < $firstDayOfWeek; $i++) {
                                            $currentWeek[] = null;
                                        }
                                        
                                        foreach ($attendanceDays as $day) {
                                            $currentWeek[] = $day;
                                            if (count($currentWeek) == 7) {
                                                $weekDays[] = $currentWeek;
                                                $currentWeek = [];
                                            }
                                        }
                                        
                                        // إضافة أيام فارغة في نهاية الأسبوع الأخير
                                        if (!empty($currentWeek)) {
                                            while (count($currentWeek) < 7) {
                                                $currentWeek[] = null;
                                            }
                                            $weekDays[] = $currentWeek;
                                        }
                                    @endphp
                                    
                                    <!-- أيام الأسبوع -->
                                    <div class="row g-1 mb-2">
                                        <div class="col"><strong>الأحد</strong></div>
                                        <div class="col"><strong>الإثنين</strong></div>
                                        <div class="col"><strong>الثلاثاء</strong></div>
                                        <div class="col"><strong>الأربعاء</strong></div>
                                        <div class="col"><strong>الخميس</strong></div>
                                        <div class="col"><strong>الجمعة</strong></div>
                                        <div class="col"><strong>السبت</strong></div>
                                    </div>
                                    
                                    <!-- أيام الشهر -->
                                    @foreach($weekDays as $week)
                                        <div class="row g-1 mb-1">
                                            @foreach($week as $day)
                                                <div class="col">
                                                    @if($day)
                                                        @php
                                                            $isSelected = in_array($day['date'], $selectedDays);
                                                            $isMission = $day['is_mission'] ?? false;
                                                            $isPresent = $day['is_present'] ?? false;
                                                            $isWeekend = $day['is_weekend'] ?? false;
                                                            $dayNumber = $day['day'] ?? '';
                                                            $dayName = $day['day_name'] ?? '';
                                                        @endphp
                                                        
                                                        @if($isMission)
                                                            <!-- مهمة بالخارج -->
                                                            <div class="day-box mission" 
                                                                 data-date="{{ $day['date'] }}">
                                                                <span class="day-number">{{ $dayNumber }}</span>
                                                                <span class="day-name">مهمة</span>
                                                                <span class="mission-badge">مهمة</span>
                                                            </div>
                                                            <div class="mt-1">
                                                                <button type="button" class="btn btn-danger-mission" 
                                                                        onclick="removeMission('{{ $day['date'] }}')">
                                                                    <i class="fas fa-times"></i> إلغاء
                                                                </button>
                                                            </div>
                                                        @elseif($isWeekend)
                                                            <!-- الجمعة - قابلة للتحديد كمهمة بالخارج -->
                                                            <div class="day-box weekend {{ $isSelected ? 'selected' : '' }}"
                                                                 data-date="{{ $day['date'] }}"
                                                                 onclick="toggleDay(this, '{{ $day['date'] }}')">
                                                                <span class="day-number">{{ $dayNumber }}</span>
                                                                <span class="day-name">جمعة</span>
                                                                <span class="check-mark">✓</span>
                                                            </div>
                                                        @elseif(!$isPresent)
                                                            <!-- غير حاضر - قابل للتحديد كمهمة بالخارج -->
                                                            <div class="day-box absent {{ $isSelected ? 'selected' : '' }}"
                                                                 data-date="{{ $day['date'] }}"
                                                                 onclick="toggleDay(this, '{{ $day['date'] }}')">
                                                                <span class="day-number">{{ $dayNumber }}</span>
                                                                <span class="day-name">{{ $dayName }}</span>
                                                                <span class="check-mark">✓</span>
                                                            </div>
                                                        @else
                                                            <!-- يوم حضور - قابل للتحديد -->
                                                            <div class="day-box present {{ $isSelected ? 'selected' : '' }}"
                                                                 data-date="{{ $day['date'] }}"
                                                                 onclick="toggleDay(this, '{{ $day['date'] }}')">
                                                                <span class="day-number">{{ $dayNumber }}</span>
                                                                <span class="day-name">{{ $dayName }}</span>
                                                                <span class="check-mark">✓</span>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div class="day-box" style="visibility:hidden;"></div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                
                                <!-- ملخص الأيام المحددة -->
                                <div class="selected-days-summary mt-4" id="selectedDaysSummary">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                        <div>
                                            <i class="fas fa-check-circle text-primary me-2"></i>
                                            <strong>الأيام المحددة:</strong>
                                            <span id="selectedDaysCount">0</span> يوم
                                        </div>
                                        <div id="selectedDaysList">
                                            <span class="text-muted">لم يتم اختيار أي يوم</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- زر الحفظ -->
                                <div class="text-center mt-4">
                                    <form method="POST" action="{{ route('mission-days.store') }}" id="missionForm">
                                        @csrf
                                        <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                        <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                        <input type="hidden" name="selected_days" id="selectedDaysInput" value="">
                                        <input type="hidden" name="notes" value="مهمة بالخارج">
                                        
                                        <button type="submit" class="btn btn-mission btn-lg px-5" id="saveButton" disabled>
                                            <i class="fas fa-save me-2"></i>
                                            حفظ أيام المهمة بالخارج
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal تأكيد -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-question-circle me-2"></i>
                    تأكيد تسجيل أيام المهمة بالخارج
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من تسجيل الأيام التالية كمهمة بالخارج للموظف <strong id="confirmEmployeeName"></strong>؟</p>
                <div id="confirmDaysList" class="mt-3"></div>
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    سيتم تحويل هذه الأيام إلى <strong>مهمة بالخارج</strong> في سجل الحضور
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary" id="confirmSave">
                    <i class="fas fa-check me-2"></i> تأكيد الحفظ
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let selectedDays = [];
    
    @if(!empty($selectedDays))
        selectedDays = @json($selectedDays);
        // ✅ التأكد من أنها مصفوفة
        if (!Array.isArray(selectedDays)) {
            selectedDays = [];
        }
    @endif
    
    // دالة تحديث واجهة المستخدم
    function updateSelectedDaysUI() {
        const count = selectedDays.length;
        const list = document.getElementById('selectedDaysList');
        const countSpan = document.getElementById('selectedDaysCount');
        const saveButton = document.getElementById('saveButton');
        const input = document.getElementById('selectedDaysInput');
        
        if (!list || !countSpan || !saveButton || !input) {
            return;
        }
        
        countSpan.textContent = count;
        
        // ✅ دائماً نرسل مصفوفة JSON
        if (count === 0) {
            input.value = JSON.stringify([]);
            list.innerHTML = '<span class="text-muted">لم يتم اختيار أي يوم</span>';
            saveButton.disabled = true;
        } else {
            const sortedDays = [...selectedDays].sort();
            // ✅ التأكد من أن القيمة مصفوفة JSON
            input.value = JSON.stringify(sortedDays);
            
            let html = '';
            sortedDays.forEach(day => {
                const date = new Date(day + 'T00:00:00');
                const dayName = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'][date.getDay()];
                html += `<span class="day-tag">${dayName} ${date.getDate()}</span>`;
            });
            list.innerHTML = html;
            saveButton.disabled = false;
        }
    }
    
    // تهيئة Tom Select
    $(document).ready(function() {
        // تهيئة Tom Select للموظفين
        if (typeof TomSelect !== 'undefined') {
            const employeeSelect = document.getElementById('employeeSelect');
            if (employeeSelect) {
                new TomSelect(employeeSelect, {
                    plugins: ['remove_button', 'dropdown_input'],
                    create: false,
                    maxItems: 1,
                    placeholder: '🔍 ابحث عن موظف...',
                    searchField: ['text'],
                    search: true,
                    render: {
                        option: function(data, escape) {
                            return '<div class="option py-2 border-bottom">' + 
                                   '<i class="fas fa-user-circle text-primary me-2"></i> ' + 
                                   escape(data.text) + 
                                   '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item bg-primary text-white rounded-pill px-3 py-1 m-1">' + 
                                   '<i class="fas fa-user me-1"></i> ' + 
                                   escape(data.text) + 
                                   '</div>';
                        },
                        no_results: function() {
                            return '<div class="no-results py-2 text-center text-muted">لا توجد نتائج</div>';
                        }
                    },
                    onItemAdd: function(value, item) {
                        const url = new URL(window.location.href);
                        url.searchParams.set('employee_id', value);
                        window.location.href = url.toString();
                    }
                });
            }
        }
        
        // ✅ تحديث واجهة الأيام المحددة
        if (document.getElementById('selectedDaysList')) {
            updateSelectedDaysUI();
        }
        
        // تغيير المشروع
        $('#projectSelect').on('change', function() {
            const projectId = $(this).val();
            const url = new URL(window.location.href);
            if (projectId) {
                url.searchParams.set('project_id', projectId);
            } else {
                url.searchParams.delete('project_id');
            }
            url.searchParams.delete('employee_id');
            window.location.href = url.toString();
        });
        
        // تغيير القسم
        $('#departmentSelect').on('change', function() {
            const form = document.getElementById('filterForm');
            if (form) {
                form.submit();
            }
        });
    });
    
    function toggleDay(element, date) {
        if ($(element).hasClass('mission')) {
            Swal.fire({
                icon: 'info',
                title: 'تنبيه',
                text: 'هذا اليوم مسجل بالفعل كمهمة بالخارج. يمكنك إلغاؤه من الزر الموجود أسفله.',
                timer: 2000,
                showConfirmButton: false,
                position: 'top'
            });
            return;
        }
        
        const index = selectedDays.indexOf(date);
        if (index > -1) {
            selectedDays.splice(index, 1);
            $(element).removeClass('selected');
            $(element).find('.check-mark').hide();
        } else {
            selectedDays.push(date);
            $(element).addClass('selected');
            $(element).find('.check-mark').show();
        }
        
        updateSelectedDaysUI();
    }
    
    function removeMission(date) {
        Swal.fire({
            title: 'تأكيد الإلغاء',
            text: 'هل أنت متأكد من إلغاء مهمة بالخارج لهذا اليوم؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم، إلغاء',
            cancelButtonText: 'إلغاء',
            confirmButtonColor: '#c62828'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("mission-days.destroy") }}';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';
                form.appendChild(method);
                
                const empId = document.createElement('input');
                empId.type = 'hidden';
                empId.name = 'employee_id';
                empId.value = '{{ $employee->id ?? "" }}';
                form.appendChild(empId);
                
                const day = document.createElement('input');
                day.type = 'hidden';
                day.name = 'date';
                day.value = date;
                form.appendChild(day);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
    
    // تأكيد الحفظ
    document.getElementById('saveButton')?.addEventListener('click', function(e) {
        e.preventDefault();
        
        if (selectedDays.length === 0) {
            Swal.fire('تنبيه', 'يرجى اختيار يوم واحد على الأقل', 'warning');
            return;
        }
        
        const sortedDays = [...selectedDays].sort();
        const employeeName = '{{ $employee->name ?? "" }}';
        document.getElementById('confirmEmployeeName').textContent = employeeName;
        
        let html = '<div class="d-flex flex-wrap gap-2">';
        sortedDays.forEach(day => {
            const date = new Date(day + 'T00:00:00');
            const dayName = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'][date.getDay()];
            html += `<span class="badge bg-primary p-2">${dayName} ${date.getDate()}</span>`;
        });
        html += '</div>';
        html += `<p class="mt-3"><strong>عدد الأيام:</strong> ${selectedDays.length} يوم</p>`;
        
        document.getElementById('confirmDaysList').innerHTML = html;
        $('#confirmModal').modal('show');
    });
    
    // تأكيد الحفظ من المودال
    document.getElementById('confirmSave')?.addEventListener('click', function() {
        $('#confirmModal').modal('hide');
        document.getElementById('missionForm').submit();
    });
</script>
@endsection