@extends('layouts.app')
@section('title', 'اختيار المشاريع المعتمدة')
@section('content')

<style>
    .month-selector {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 20px;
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
    
    .btn-multi-months {
        background: #17a2b8;
        color: white;
        padding: 10px 24px;
        font-size: 14px;
        font-weight: 500;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-multi-months:hover {
        background: #138496;
        transform: translateY(-1px);
        color: white;
    }
    
    .form-select {
        border-radius: 8px;
        font-size: 15px;
    }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h3 class="mb-2">
                        <i class="fas fa-file-certificate me-2"></i>
                        نظام الرواتب المعتمدة
                    </h3>
                    <p class="mb-0">اختر الشهر والمشاريع المعتمدة لعرضها</p>
                </div>
                
                <div class="card-body p-4">
                    <!-- فلترة الشهر -->
                    <div class="month-selector">
                        <form method="GET" action="{{ route('approved.payroll.select') }}" id="monthForm">
                            <div class="row align-items-end">
                                <div class="col-md-8">
                                    <label class="form-label h5 mb-2">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        اختر الشهر المعتمد
                                    </label>
                                    <select name="month" class="form-select" id="monthSelect">
                                        <option value="">اختر الشهر...</option>
                                        @foreach($monthsForDisplay as $month)
                                            <option value="{{ $month['value'] }}" 
                                                {{ $selectedMonth == $month['value'] ? 'selected' : '' }}>
                                                {{ $month['display'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 text-start text-md-end mt-3 mt-md-0">
                                    <button type="submit" class="btn-view-projects">
                                        <i class="fas fa-search me-2"></i>عرض المشاريع
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <!-- زر التحويل للشهور المتعددة -->
                    <div class="text-end mb-3">
                        <a href="{{ route('approved.payroll.select.multi') }}" class="btn-multi-months">
                            <i class="fas fa-calendar-alt me-1"></i>
                            شهور متعددة
                            <i class="fas fa-arrow-left me-1"></i>
                        </a>
                    </div>
                    
                    @if($selectedMonth)
                    <!-- رسالة المعلومات -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">الشهر المحدد: {{ \Carbon\Carbon::parse($selectedMonth)->translatedFormat('F Y') }}</h6>
                                <p class="mb-0">
                                    <span class="badge bg-success">{{ count($approvedProjects) }} مشروع معتمد</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- اختيار الكل -->
                    <div class="card select-all-card mb-4" onclick="toggleSelectAll()">
                        <div class="card-body text-center py-3">
                            <div class="form-check d-inline-block">
                                <input type="checkbox" id="selectAll" class="form-check-input" 
                                       {{ count($approvedProjects) > 0 ? '' : 'disabled' }}>
                                <label class="form-check-label fw-bold h5 mb-0" for="selectAll">
                                    <i class="fas fa-check-double me-2"></i>
                                    تحديد / إلغاء تحديد جميع المشاريع المعتمدة
                                </label>
                                <p class="mb-0 mt-2">({{ count($approvedProjects) }} مشروع معتمد متاح)</p>
                            </div>
                        </div>
                    </div>
                    
                    <form method="GET" action="{{ route('approved.payroll.summary') }}" id="projectsForm">
                        <input type="hidden" name="month" value="{{ $selectedMonth }}">
                        
                        <!-- المشاريع المعتمدة -->
                        @if(count($approvedProjects) > 0)
                        <div class="row mb-4">
                            @foreach($approvedProjects as $project)
                            <div class="col-md-4 col-lg-3 mb-3">
                                <div class="project-card p-3" onclick="toggleProject({{ $project['id'] }})">
                                    <input type="checkbox" name="projects[]" 
                                           value="{{ $project['id'] }}" 
                                           id="project_{{ $project['id'] }}" 
                                           class="form-check-input project-checkbox">
                                    
                                    <div class="text-center pt-4">
                                        <i class="fas fa-building fa-2x text-primary mb-3"></i>
                                        <h6 class="fw-bold mb-1">{{ $project['name'] }}</h6>
                                        @if($project['code'])
                                            <small class="text-muted">كود: {{ $project['code'] }}</small>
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
                        @else
                        <div class="alert alert-warning text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                            <h5>لا توجد مشاريع معتمدة</h5>
                            <p class="mb-0">لم يتم اعتماد أي مشروع في الشهر المحدد</p>
                        </div>
                        @endif
                        
                        <!-- أزرار التحكم -->
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-continue" id="continueBtn" disabled>
                                    <i class="fas fa-arrow-right me-2"></i>
                                    متابعة إلى التقرير
                                </button>
                            </div>
                        </div>
                    </form>
                    @else
                    <!-- إذا لم يتم اختيار شهر -->
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                        <h4>يرجى اختيار شهر أولاً</h4>
                        <p class="mb-0">اختر شهراً من القائمة أعلاه لعرض المشاريع المعتمدة فيه</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تحديث عند تغيير الشهر
    const monthSelect = document.getElementById('monthSelect');
    if (monthSelect) {
        monthSelect.addEventListener('change', function() {
            if (this.value) {
                document.getElementById('monthForm').submit();
            }
        });
    }
    
    // تحديث حالة الأزرار
    updateSelectedCount();
    
    // إضافة حدث لكل checkbox
    document.querySelectorAll('.project-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    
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
    if (!continueBtn) return;
    
    const selectedCount = document.querySelectorAll('.project-checkbox:checked').length;
    const totalCheckboxes = document.querySelectorAll('.project-checkbox').length;
    
    continueBtn.disabled = selectedCount === 0;
    
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.checked = selectedCount === totalCheckboxes && totalCheckboxes > 0;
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