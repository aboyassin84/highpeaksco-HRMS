@extends('layouts.app')
@section('title', 'اختيار المشاريع - طباعة المرتبات')
@section('content')
<style>
    .project-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 15px;
    }
    .project-card:hover {
        border-color: #007bff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,123,255,0.15);
    }
    .project-card.selected {
        border-color: #28a745;
        background-color: #f8fff9;
    }
    .project-checkbox {
        position: absolute;
        top: 10px;
        left: 10px;
        transform: scale(1.2);
    }
    .select-all-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
    }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-project-diagram me-2"></i>
                        اختيار المشاريع لطباعة المرتبات
                    </h4>
                    <p class="mb-0 mt-2">اختر مشروع واحد أو أكثر ثم انقر على "متابعة إلى الطباعة"</p>
                </div>

                <div class="card-body p-4">
                    <form id="projectsForm" action="{{ route('payroll.process-selected-projects') }}" method="POST">
                        @csrf
                        
                        <!-- بطاقة اختيار الكل -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card select-all-card py-3 text-center" onclick="toggleSelectAll()" style="cursor: pointer;">
                                    <div class="form-check d-inline-block">
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                        <label class="form-check-label fw-bold h5 mb-0" for="selectAll">
                                            تحديد / إلغاء تحديد جميع المشاريع
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- قائمة المشاريع -->
                        <div class="row" id="projectsContainer">
                            @foreach($projects as $project)
                                <div class="col-md-4 col-lg-3">
                                    <div class="card project-card position-relative p-3">
                                        <input type="checkbox" name="projects[]" 
                                               value="{{ $project->id }}" 
                                               id="project_{{ $project->id }}" 
                                               class="project-checkbox"
                                               {{ in_array($project->id, $selectedProjects) ? 'checked' : '' }}>
                                        <label for="project_{{ $project->id }}" class="stretched-label mb-0"></label>
                                        
                                        <div class="text-center">
                                            <i class="fas fa-building fa-2x text-primary mb-2"></i>
                                            <h6 class="fw-bold mb-1">{{ $project->name }}</h6>
                                            @if($project->code)
                                                <small class="text-muted">كود: {{ $project->code }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- أزرار التحكم -->
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-success btn-lg px-5 py-2" id="continueBtn">
                                    <i class="fas fa-arrow-right me-2"></i>
                                    متابعة إلى الطباعة
                                    <span id="selectedCount" class="badge bg-light text-dark ms-2">0</span>
                                </button>
                                
                                <a href="{{ route('payroll.index') }}" class="btn btn-secondary btn-lg px-5 py-2 ms-2">
                                    <i class="fas fa-arrow-right me-2"></i>
                                    رجوع
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    updateSelectedCount();
    
    // تحديث العداد عند تغيير الاختيارات
    document.querySelectorAll('.project-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    
    // منع إرسال النموذج إذا لم يتم اختيار أي مشروع
    document.getElementById('projectsForm').addEventListener('submit', function(e) {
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
});

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.project-checkbox');
    const isChecked = selectAll.checked;
    
    selectAll.checked = !isChecked;
    checkboxes.forEach(checkbox => {
        checkbox.checked = !isChecked;
    });
    
    updateSelectedCount();
}

function updateSelectedCount() {
    const selectedCount = document.querySelectorAll('.project-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = selectedCount;
    
    // تحديث حالة بطاقات المشاريع
    document.querySelectorAll('.project-card').forEach(card => {
        const checkbox = card.querySelector('.project-checkbox');
        if (checkbox.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    });
    
    // تحديث حالة "اختيار الكل"
    const totalCheckboxes = document.querySelectorAll('.project-checkbox').length;
    const selectedCheckboxes = document.querySelectorAll('.project-checkbox:checked').length;
    document.getElementById('selectAll').checked = selectedCheckboxes === totalCheckboxes;
}
</script>
@endsection