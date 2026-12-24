@extends('layouts.app')
@section('title', 'اختيار المشاريع المعتمدة - شهور متعددة')
@section('content')

<!-- Tom Select CSS و JS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<style>
    .month-selector {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
    }
    
    .project-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 15px;
        position: relative;
        overflow: hidden;
    }
    
    .project-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    
    .project-card.selected {
        border-color: #007bff;
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    }
    
    .project-checkbox {
        position: absolute;
        top: 15px;
        right: 15px;
        transform: scale(1.3);
        z-index: 10;
    }
    
    .select-all-card {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 12px;
    }
    
    .select-all-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(79, 172, 254, 0.3);
    }
    
    .selected-months-container {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #e0e0e0;
    }
    
    .selected-month-tag {
        display: inline-block;
        background: #007bff;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        margin: 3px;
        font-size: 13px;
    }
    
    /* تخصيص Tom Select */
    .ts-wrapper {
        background: white;
        border-radius: 8px;
        width: 100%;
    }
    
    .ts-control {
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 15px;
        min-height: 45px;
        border: 1px solid #ddd;
    }
    
    .ts-dropdown {
        border-radius: 8px;
        max-height: 250px;
        overflow-y: auto;
    }
    
    .ts-dropdown .option {
        padding: 8px 12px;
        border-bottom: 1px solid #eee;
    }
    
    .ts-dropdown .option.active {
        background: #007bff;
        color: white;
    }
    
    .ts-wrapper.multi .ts-control > div {
        background: #007bff;
        color: white;
        border-radius: 20px;
        padding: 3px 10px;
        margin: 2px;
    }
    
    .ts-wrapper.multi .ts-control > div .remove {
        border-left: 1px solid rgba(255,255,255,0.5);
        padding-left: 5px;
        margin-left: 5px;
    }
    
    .btn-view-projects {
        background: white;
        color: #667eea;
        border: none;
        padding: 10px 24px;
        font-size: 16px;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-view-projects:hover {
        background: #f0f0f0;
        transform: translateY(-1px);
    }
    
    .btn-continue {
        background: #28a745;
        color: white;
        padding: 12px 32px;
        font-size: 16px;
        font-weight: 500;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-continue:hover:not(:disabled) {
        background: #218838;
        transform: translateY(-1px);
    }
    
    .btn-continue:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .btn-back-single {
        background: #6c757d;
        color: white;
        padding: 12px 32px;
        font-size: 16px;
        font-weight: 500;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-back-single:hover {
        background: #5a6268;
        transform: translateY(-1px);
    }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h3 class="mb-2">
                        <i class="fas fa-calendar-alt me-2"></i>
                        نظام الرواتب المعتمدة - شهور متعددة
                    </h3>
                    <p class="mb-0">اختر أكثر من شهر والمشاريع المعتمدة لعرضها</p>
                </div>
                
                <div class="card-body p-4">
                    <!-- فلترة الشهور المتعددة -->
                    <div class="month-selector">
                        <form method="GET" action="{{ route('approved.payroll.select.multi') }}" id="monthForm">
                            <div class="row align-items-end">
                                <div class="col-md-9">
                                    <label class="form-label h5 mb-2">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        اختر الشهور المعتمدة
                                    </label>
                                    <select name="months[]" id="tom-select-months" multiple placeholder="اختر الشهور...">
                                        @foreach($monthsForDisplay as $month)
                                            <option value="{{ $month['value'] }}" 
                                                {{ in_array($month['value'], $selectedMonths) ? 'selected' : '' }}>
                                                {{ $month['display'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-white-50 mt-2 d-block">
                                        <i class="fas fa-info-circle"></i> يمكنك كتابة اسم الشهر للبحث أو اختيار أكثر من شهر
                                    </small>
                                </div>
                                <div class="col-md-3 text-start text-md-end mt-3 mt-md-0">
                                    <button type="submit" class="btn-view-projects">
                                        <i class="fas fa-search me-2"></i>عرض المشاريع
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    @if(!empty($selectedMonths))
                    <!-- الشهور المختارة -->
                    <div class="selected-months-container">
                        <h6 class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>الشهور المختارة:</h6>
                        <div>
                            @foreach($selectedMonths as $month)
                            <span class="selected-month-tag">
                                {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}
                            </span>
                            @endforeach
                        </div>
                        <p class="mt-2 mb-0 text-muted small">عدد الشهور المختارة: {{ count($selectedMonths) }}</p>
                    </div>
                    
                    <!-- رسالة المعلومات -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">عدد المشاريع المعتمدة في الشهور المختارة</h6>
                                <p class="mb-0">
                                    <span class="badge bg-success">{{ count($projects) }} مشروع</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- اختيار الكل -->
                    <div class="card select-all-card mb-4" onclick="toggleSelectAll()">
                        <div class="card-body text-center py-3">
                            <div class="form-check d-inline-block">
                                <input type="checkbox" id="selectAll" class="form-check-input" 
                                       {{ count($projects) > 0 ? '' : 'disabled' }}>
                                <label class="form-check-label fw-bold h5 mb-0" for="selectAll">
                                    <i class="fas fa-check-double me-2"></i>
                                    تحديد / إلغاء تحديد جميع المشاريع المعتمدة
                                </label>
                                <p class="mb-0 mt-2">({{ count($projects) }} مشروع معتمد متاح)</p>
                            </div>
                        </div>
                    </div>
                    
                    <form method="GET" action="{{ route('approved.payroll.summary.multi') }}" id="projectsForm">
                        @foreach($selectedMonths as $month)
                            <input type="hidden" name="months[]" value="{{ $month }}">
                        @endforeach
                        
                        @if(count($projects) > 0)
                        <div class="row mb-4">
                            @foreach($projects as $project)
                            <div class="col-md-4 col-lg-3 mb-3">
                                <div class="project-card p-3" onclick="toggleProject({{ $project->id }})">
                                    <input type="checkbox" name="projects[]" 
                                           value="{{ $project->id }}" 
                                           id="project_{{ $project->id }}" 
                                           class="form-check-input project-checkbox">
                                    
                                    <div class="text-center pt-4">
                                        <i class="fas fa-building fa-2x text-primary mb-3"></i>
                                        <h6 class="fw-bold mb-1">{{ $project->name }}</h6>
                                        @if($project->code)
                                            <small class="text-muted">كود: {{ $project->code }}</small>
                                        @endif
                                        <div class="mt-2">
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>معتمد
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- أزرار التحكم -->
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-continue" id="continueBtn" {{ count($projects) == 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-arrow-right me-2"></i>
                                    متابعة إلى التقرير
                                </button>
                                
                                <a href="{{ route('approved.payroll.select') }}" class="btn-back-single ms-3">
                                    <i class="fas fa-calendar-day me-2"></i>
                                    شهر واحد
                                </a>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-warning text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                            <h5>لا توجد مشاريع معتمدة</h5>
                            <p class="mb-0">لم يتم اعتماد أي مشروع في الشهور المحددة</p>
                        </div>
                        @endif
                    </form>
                    @elseif($monthsForDisplay->count() > 0)
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                        <h4>يرجى اختيار شهر أو أكثر أولاً</h4>
                        <p class="mb-0">اختر شهراً أو أكثر من القائمة أعلاه، ثم اضغط "عرض المشاريع"</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
      const tomSelectElement = document.getElementById('tom-select-months');
    if (tomSelectElement && typeof TomSelect !== 'undefined') {
        new TomSelect('#tom-select-months', {
            maxItems: null,
            plugins: ['remove_button'],
            create: false,
            persist: false,
            placeholder: 'اختر الشهور...',
            searchField: ['text'],
            sortField: '$order',  // تغيير مهم: استخدام $order بدلاً من text
            searchField: ['text'],
            render: {
                option: function(data, escape) {
                    return '<div>' + escape(data.text) + '</div>';
                }
            }
        });
    }
    
    // تحديث حالة الأزرار
    updateSelectedCount();
    
    // إضافة حدث لكل checkbox
    const checkboxes = document.querySelectorAll('.project-checkbox');
    if (checkboxes.length > 0) {
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedCount);
        });
    }
    
    // منع إرسال النموذج إذا لم يتم اختيار أي مشروع
    const projectsForm = document.getElementById('projectsForm');
    if (projectsForm) {
        projectsForm.addEventListener('submit', function(e) {
            const selectedProjects = document.querySelectorAll('.project-checkbox:checked');
            if (selectedProjects.length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'لم يتم اختيار أي مشروع',
                    text: 'يرجى اختيار مشروع واحد على الأقل للمتابعة',
                    confirmButtonText: 'حسناً'
                });
            }
        });
    }
});

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    if (!selectAll || selectAll.disabled) return;
    
    const isChecked = !selectAll.checked;
    selectAll.checked = isChecked;
    
    document.querySelectorAll('.project-checkbox').forEach(checkbox => {
        checkbox.checked = isChecked;
    });
    
    updateSelectedCount();
}

function toggleProject(projectId) {
    const checkbox = document.getElementById(`project_${projectId}`);
    if (checkbox && !checkbox.disabled) {
        checkbox.checked = !checkbox.checked;
        updateSelectedCount();
    }
}

function updateSelectedCount() {
    const continueBtn = document.getElementById('continueBtn');
    const selectAllCheckbox = document.getElementById('selectAll');
    
    if (!continueBtn) return;
    
    const selectedCount = document.querySelectorAll('.project-checkbox:checked').length;
    const totalCheckboxes = document.querySelectorAll('.project-checkbox').length;
    
    continueBtn.disabled = selectedCount === 0;
    
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = selectedCount === totalCheckboxes && totalCheckboxes > 0;
    }
    
    document.querySelectorAll('.project-card').forEach(card => {
        const checkbox = card.querySelector('.project-checkbox');
        if (checkbox && checkbox.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    });
}
</script>
@endsection