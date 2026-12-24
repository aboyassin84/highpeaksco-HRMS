@extends('layouts.app')
@section('title', 'إدارة مدراء الشركة')

@section('content')
<div class="container py-4">
    <div class="col-lg-12 mx-auto">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">👥 إدارة مدراء الشركة</h4>
            </div>

            <div class="card-body p-4" id="container">
                @include('partials.alerts')

                @can('إضافة')
                <button class="btn btn-success btn-lg w-100 mb-4 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#addBoardMemberModal">
                    إضافة مدير جديد
                </button>
                @endcan

                <div class="table-responsive rounded-3 shadow-sm">
                    <table class="table table-hover table-bordered text-center align-middle DataTable">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>المنصب</th>
                                <th>البريد</th>
                                <th>الهاتف</th>
                                <th>المشروع / الموقع</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($boardMembers as $member)
                            <tr class="fw-medium">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->position }}</td>
                                <td>{{ $member->email ?? '-' }}</td>
                                <td>{{ $member->phone ?? '-' }}</td>
                                <td>
                                    @if($member->project)
                                        <span class="badge bg-primary fs-6 px-3 py-2">مشروع: {{ $member->project->name }}</span>
                                    @elseif($member->site)
                                        <span class="badge bg-success fs-6 px-3 py-2">موقع: {{ $member->site->name }}</span>
                                    @else
                                        <span class="badge bg-secondary fs-6 px-3 py-2">غير مرتبط</span>
                                    @endif
                                </td>
                                <td>
                                    @can('تعديل')
                                    <button class="btn btn-warning btn-sm px-3" data-bs-toggle="modal"
                                        data-bs-target="#editBoardMemberModal{{ $member->id }}">
                                        تعديل
                                    </button>
                                    @endcan
                                    @can('حذف')
                                    <form action="{{ route('board-members.destroy', $member->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm px-3"
                                            onclick="return confirm('هل أنت متأكد من حذف {{ $member->name }}؟')">
                                            حذف
                                        </button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>

                            <!-- مودال التعديل المحسّن -->
                            <div class="modal fade" id="editBoardMemberModal{{ $member->id }}" tabindex="-1">
                                <div class="modal-dialog modal-md"> <!-- تغيير إلى modal-md لتقليل المساحة -->
                                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                        <div class="modal-header bg-warning text-dark border-0 py-3">
                                            <h6 class="modal-title fw-bold mb-0">تعديل: {{ $member->name }}</h6>
                                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-3">
                                            <form action="{{ route('board-members.update', $member->id) }}" method="POST">
                                                @csrf @method('PUT')

                                                <!-- البيانات الأساسية في صف واحد مضغوط -->
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <input type="text" name="name" class="form-control form-control-sm" 
                                                               value="{{ $member->name }}" placeholder="الاسم" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="text" name="position" class="form-control form-control-sm" 
                                                               value="{{ $member->position }}" placeholder="المنصب" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="email" name="email" class="form-control form-control-sm" 
                                                               value="{{ $member->email }}" placeholder="البريد">
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="text" name="phone" class="form-control form-control-sm" 
                                                               value="{{ $member->phone }}" placeholder="الهاتف">
                                                    </div>
                                                    <div class="col-12">
                                                        <textarea name="notes" class="form-control form-control-sm" rows="2" 
                                                                  placeholder="ملاحظات">{{ $member->notes }}</textarea>
                                                    </div>
                                                </div>

                                                <!-- المشاريع والمواقع في عمودين متجاورين مضغوطين -->
                                                <div class="border rounded-3 p-2 bg-light mb-3">
                                                    <div class="row g-2">
                                                        <!-- المشاريع -->
                                                        <div class="col-6">
                                                            <div class="bg-white rounded-2 p-2 border border-primary" style="max-height: 200px; overflow-y: auto;">
                                                                <small class="text-primary fw-bold d-block text-center mb-1">المشاريع</small>
                                                                <div class="d-flex flex-column gap-1">
                                                                    @foreach($projects as $project)
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="entity"
                                                                               value="project_{{ $project->id }}" id="ep{{ $member->id }}_{{ $project->id }}"
                                                                               {{ $member->project_id == $project->id ? 'checked' : '' }}>
                                                                        <label class="form-check-label small" for="ep{{ $member->id }}_{{ $project->id }}">
                                                                            {{ Str::limit($project->name, 25) }}
                                                                        </label>
                                                                    </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- المواقع -->
                                                        <div class="col-6">
                                                            <div class="bg-white rounded-2 p-2 border border-success" style="max-height: 200px; overflow-y: auto;">
                                                                <small class="text-success fw-bold d-block text-center mb-1">المواقع</small>
                                                                <div class="d-flex flex-column gap-1">
                                                                    @foreach($sites as $site)
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="entity"
                                                                               value="site_{{ $site->id }}" id="es{{ $member->id }}_{{ $site->id }}"
                                                                               {{ $member->site_id == $site->id ? 'checked' : '' }}>
                                                                        <label class="form-check-label small" for="es{{ $member->id }}_{{ $site->id }}">
                                                                            {{ Str::limit($site->name, 25) }}
                                                                        </label>
                                                                    </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="d-flex gap-2">
                                                    <button type="submit" class="btn btn-success btn-sm flex-fill py-2">حفظ التغييرات</button>
                                                    <button type="button" class="btn btn-secondary btn-sm flex-fill py-2" data-bs-dismiss="modal">إلغاء</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- مودال الإضافة المحسّن -->
<div class="modal fade" id="addBoardMemberModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white border-0 py-3">
                <h6 class="modal-title fw-bold mb-0">إضافة مدير جديد</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <form action="{{ route('board-members.store') }}" method="POST">
                    @csrf

                    <!-- البيانات الأساسية في صف واحد مضغوط -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="الاسم" required>
                        </div>
                        <div class="col-6">
                            <input type="text" name="position" class="form-control form-control-sm" placeholder="المنصب" required>
                        </div>
                        <div class="col-6">
                            <input type="email" name="email" class="form-control form-control-sm" placeholder="البريد">
                        </div>
                        <div class="col-6">
                            <input type="text" name="phone" class="form-control form-control-sm" placeholder="الهاتف">
                        </div>
                        <div class="col-12">
                            <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="ملاحظات"></textarea>
                        </div>
                    </div>

                    <!-- المشاريع والمواقع في عمودين متجاورين مضغوطين -->
                    <div class="border rounded-3 p-2 bg-light mb-3">
                        <div class="row g-2">
                            <!-- المشاريع -->
                            <div class="col-6">
                                <div class="bg-white rounded-2 p-2 border border-primary" style="max-height: 200px; overflow-y: auto;">
                                    <small class="text-primary fw-bold d-block text-center mb-1">المشاريع</small>
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($projects as $project)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="entity"
                                                   value="project_{{ $project->id }}" id="ap_{{ $project->id }}">
                                            <label class="form-check-label small" for="ap_{{ $project->id }}">
                                                {{ Str::limit($project->name, 25) }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <!-- المواقع -->
                            <div class="col-6">
                                <div class="bg-white rounded-2 p-2 border border-success" style="max-height: 200px; overflow-y: auto;">
                                    <small class="text-success fw-bold d-block text-center mb-1">المواقع</small>
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($sites as $site)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="entity"
                                                   value="site_{{ $site->id }}" id="as_{{ $site->id }}">
                                            <label class="form-check-label small" for="as_{{ $site->id }}">
                                                {{ Str::limit($site->name, 25) }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-sm flex-fill py-2">إضافة المدير</button>
                        <button type="button" class="btn btn-secondary btn-sm flex-fill py-2" data-bs-dismiss="modal">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* تحسينات التصميم المضغوط */
    .modal-md {
        max-width: 500px;
    }
    .modal-header {
        padding: 0.75rem 1rem;
    }
    .modal-body {
        padding: 1rem;
    }
    .form-control-sm {
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
        border-radius: 6px;
    }
    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        border-radius: 6px;
    }
    .form-check {
        margin-bottom: 0.25rem;
        padding-left: 0.5rem;
    }
    .form-check-input {
        margin-top: 0.25rem;
        margin-right: 0.5rem;
        transform: scale(0.9);
    }
    .form-check-label {
        font-size: 0.8rem;
        line-height: 1.2;
    }
    .border-primary, .border-success {
        border-width: 1.5px !important;
    }
    /* تحسين الـ scroll */
    .bg-white {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e0 #f7fafc;
    }
    .bg-white::-webkit-scrollbar {
        width: 4px;
    }
    .bg-white::-webkit-scrollbar-track {
        background: #f7fafc;
        border-radius: 2px;
    }
    .bg-white::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 2px;
    }
    /* تباعد أقل بين العناصر */
    .row.g-2 {
        --bs-gutter-x: 0.5rem;
        --bs-gutter-y: 0.5rem;
    }
    .d-flex.flex-column.gap-1 {
        gap: 0.25rem !important;
    }
</style>

<script>
// معالجة اختيار المشروع أو الموقع
document.addEventListener('DOMContentLoaded', function() {
    // للمودالات الحالية
    document.querySelectorAll('[id^="editBoardMemberModal"]').forEach(modal => {
        const form = modal.querySelector('form');
        const entityInputs = form.querySelectorAll('input[name="entity"]');
        
        entityInputs.forEach(input => {
            input.addEventListener('change', function() {
                // إلغاء required من جميع المدخلات الأخرى في هذه المجموعة
                entityInputs.forEach(inp => inp.removeAttribute('required'));
            });
        });
    });

    // لمودال الإضافة
    const addForm = document.querySelector('#addBoardMemberModal form');
    if (addForm) {
        const addEntityInputs = addForm.querySelectorAll('input[name="entity"]');
        
        addEntityInputs.forEach(input => {
            input.addEventListener('change', function() {
                addEntityInputs.forEach(inp => inp.removeAttribute('required'));
            });
        });
    }
});
</script>
@endsection