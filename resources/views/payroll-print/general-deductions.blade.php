@extends('layouts.app')

@section('title', 'إدارة الخصومات العامة')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">📋 إدارة الخصومات العامة</h3>
        </div>
        
        <div class="card-body">
            <!-- فلتر الشهر -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">الشهر</label>
                    <input type="month" name="month" class="form-control" value="{{ $month }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">عرض</button>
                </div>
            </form>
            
            <!-- زر إضافة خصم جديد -->
            <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addDeductionModal">
                <i class="fas fa-plus"></i> إضافة خصم جديد
            </button>
            
            <!-- جدول الخصومات -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>#</th>
                            <th>اسم الخصم</th>
                            <th>المستهدف</th>
                            <th>نوع الخصم</th>
                            <th>القيمة</th>
                            <th>الشهر</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deductions as $index => $deduction)
                        <tr>
                            <td><input type="checkbox" class="deduction-checkbox" value="{{ $deduction->id }}"></td>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $deduction->name }}</td>
                            <td>
                                @if($deduction->target_type == 'all')
                                    <span class="badge bg-primary">كل الموظفين</span>
                                @elseif($deduction->target_type == 'project')
                                    <span class="badge bg-info">مشروع: {{ $deduction->target?->name ?? 'غير محدد' }}</span>
                                @elseif($deduction->target_type == 'department')
                                    <span class="badge bg-warning">قسم: {{ $deduction->target?->name ?? 'غير محدد' }}</span>
                                @else
                                    <span class="badge bg-secondary">موظف: {{ $deduction->target?->name ?? 'غير محدد' }}</span>
                                @endif
                            </td>
                            <td>{{ $deduction->deduction_type == 'percentage' ? 'نسبة مئوية' : 'قيمة ثابتة' }}</td>
                            <td>
                                @if($deduction->deduction_type == 'percentage')
                                    {{ $deduction->deduction_value }}%
                                @else
                                    {{ number_format($deduction->deduction_value, 2) }} 
                                    @if($deduction->target_type == 'project' && $deduction->target)
                                        {{ $deduction->target->currency ?? 'LYD' }}
                                    @else
                                        LYD
                                    @endif
                                @endif
                            </td>
                            <td>{{ $deduction->month }}</td>
                            <td>
                                <span class="badge {{ $deduction->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $deduction->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editDeduction({{ $deduction->id }}, '{{ $deduction->deduction_value }}', {{ $deduction->is_active ? 'true' : 'false' }}, '{{ $deduction->reason }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('general-deductions.destroy', $deduction->id) }}" method="POST" style="display:inline-block">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- زر حذف المحددين -->
            <form action="{{ route('general-deductions.bulk-delete') }}" method="POST" id="bulkDeleteForm">
                @csrf
                <input type="hidden" name="ids" id="selectedIds">
                <button type="button" class="btn btn-danger mt-3" onclick="bulkDelete()">
                    <i class="fas fa-trash-alt"></i> حذف المحددين
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal إضافة خصم -->
<div class="modal fade" id="addDeductionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('general-deductions.store') }}">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">إضافة خصم عام جديد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>اسم الخصم <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="مثال: خصم عطلة رسمية">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>الشهر <span class="text-danger">*</span></label>
                            <input type="month" name="month" class="form-control" value="{{ $month }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>نوع المستهدف <span class="text-danger">*</span></label>
                            <select name="target_type" id="target_type" class="form-control" required>
                                <option value="project">مشروع محدد</option>
                                <option value="department">قسم محدد</option>
                                <option value="employee">موظف محدد</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3" id="target_select_container" style="display:none;">
                            <label>اختر المستهدف <span class="text-danger">*</span></label>
                            <select name="target_id" id="target_id" class="form-control">
                                <option value="">-- اختر --</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>نوع الخصم <span class="text-danger">*</span></label>
                            <select name="deduction_type" id="deduction_type" class="form-control" required>
                                <option value="percentage">نسبة مئوية (%)</option>
                                <option value="fixed">قيمة ثابتة</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>القيمة <span class="text-danger">*</span></label>
                            <input type="number" name="deduction_value" id="deduction_value" class="form-control" step="0.01" required placeholder="مثال: 10 أو 100">
                            <small id="value_hint" class="text-muted">للنسبة: أدخل رقم (مثال: 10 = 10%)</small>
                        </div>
                        <div class="col-12 mb-3">
                            <label>سبب الخصم (اختياري)</label>
                            <textarea name="reason" class="form-control" rows="2" placeholder="سبب الخصم..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">حفظ الخصم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal تعديل خصم -->
<div class="modal fade" id="editDeductionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editForm">
                @csrf @method('PUT')
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">تعديل الخصم</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>القيمة</label>
                        <input type="number" name="deduction_value" id="edit_value" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label>سبب الخصم</label>
                        <textarea name="reason" id="edit_reason" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" id="edit_active" class="form-check-input" value="1">
                        <label class="form-check-label">نشط</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-warning">تحديث</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// عرض/إخفاء قائمة المستهدفين
document.getElementById('target_type').addEventListener('change', function() {
    const container = document.getElementById('target_select_container');
    const targetId = document.getElementById('target_id');
    
    if (this.value === 'all') {
        container.style.display = 'none';
        targetId.required = false;
    } else {
        container.style.display = 'block';
        targetId.required = true;
        
        // جلب البيانات حسب النوع
        let url = '';
        if (this.value === 'project') url = '{{ route("api.projects") }}';
        else if (this.value === 'department') url = '{{ route("api.departments") }}';
        else if (this.value === 'employee') url = '{{ route("api.employees") }}';
        
        if (url) {
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    targetId.innerHTML = '<option value="">-- اختر --</option>' + 
                        data.map(item => `<option value="${item.id}">${item.name}</option>`).join('');
                });
        }
    }
});

// تحديد الكل
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.deduction-checkbox').forEach(cb => cb.checked = this.checked);
});

// حذف مجموعة
function bulkDelete() {
    const ids = Array.from(document.querySelectorAll('.deduction-checkbox:checked')).map(cb => cb.value);
    if (ids.length === 0) {
        alert('الرجاء اختيار خصومات للحذف');
        return;
    }
    if (confirm(`هل أنت متأكد من حذف ${ids.length} خصم؟`)) {
        document.getElementById('selectedIds').value = JSON.stringify(ids);
        document.getElementById('bulkDeleteForm').submit();
    }
}

// تعديل خصم
function editDeduction(id, value, isActive, reason) {
    document.getElementById('editForm').action = `/general-deductions/${id}`;
    document.getElementById('edit_value').value = value;
    document.getElementById('edit_reason').value = reason || '';
    document.getElementById('edit_active').checked = isActive;
    new bootstrap.Modal(document.getElementById('editDeductionModal')).show();
}
</script>
@endsection