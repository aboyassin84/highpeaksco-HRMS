@extends('layouts.app')

@section('title', 'سجل تعديلات الموظف')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white text-center py-3">
            <h4 class="mb-0">📋 سجل تعديلات الموظف: {{ $employee->name }}</h4>
        </div>
        <div class="card-body p-4">
            
            <!-- ملخص الموظف -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="info-box bg-light p-3 rounded">
                        <span class="text-muted">القسم الحالي</span>
                        <h5 class="mb-0">{{ $employee->department->name ?? '-' }}</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box bg-light p-3 rounded">
                        <span class="text-muted">المشروع الحالي</span>
                        <h5 class="mb-0">{{ $employee->project->name ?? '-' }}</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box bg-light p-3 rounded">
                        <span class="text-muted">الراتب الحالي</span>
                        <h5 class="mb-0">{{ number_format($employee->base_salary, 2) }} {{ $employee->currency }}</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box bg-light p-3 rounded">
                        <span class="text-muted">الحالة</span>
                        <h5 class="mb-0">
                            @if($employee->is_active)
                                <span class="badge bg-success">نشط</span>
                            @else
                                <span class="badge bg-danger">غير نشط</span>
                            @endif
                        </h5>
                    </div>
                </div>
            </div>

            <!-- جدول التعديلات -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="changesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>تاريخ التعديل</th>
                            <th>نوع التعديل</th>
                            <th>الحقل</th>
                            <th>القيمة القديمة</th>
                            <th>القيمة الجديدة</th>
                            <th>سبب التعديل</th>
                            <th>المستخدم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($changes as $index => $change)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($change->change_date)->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $typeLabels = [
                                        'salary_change' => 'تغيير الراتب',
                                        'project_change' => 'تغيير المشروع',
                                        'department_change' => 'تغيير القسم',
                                        'shift_change' => 'تغيير الشيفت',
                                        'job_title_change' => 'تغيير المسمى',
                                        'status_change' => 'تغيير الحالة',
                                        'work_return' => 'العودة للعمل',
                                        'work_termination' => 'إنهاء العمل',
                                        'general_update' => 'تحديث عام',
                                    ];
                                @endphp
                                <span class="badge 
                                    @if($change->change_type == 'work_termination') bg-danger
                                    @elseif($change->change_type == 'work_return') bg-success
                                    @elseif($change->change_type == 'salary_change') bg-warning
                                    @else bg-secondary
                                    @endif">
                                    {{ $typeLabels[$change->change_type] ?? $change->change_type }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $fieldLabels = [
                                        'base_salary' => 'الراتب الأساسي',
                                        'currency' => 'العملة',
                                        'project_id' => 'المشروع',
                                        'department_id' => 'القسم',
                                        'shift_id' => 'الشيفت',
                                        'job_title' => 'المسمى الوظيفي',
                                        'is_active' => 'الحالة',
                                        'work_end_date' => 'تاريخ انتهاء العمل',
                                        'work_status' => 'نظام العمل',
                                    ];
                                @endphp
                                {{ $fieldLabels[$change->field_name] ?? $change->field_name }}
                            </td>
                            <td>
                                @if($change->field_name == 'project_id')
                                    {{ App\Models\Project::find($change->old_value)->name ?? $change->old_value }}
                                @elseif($change->field_name == 'department_id')
                                    {{ App\Models\Department::find($change->old_value)->name ?? $change->old_value }}
                                @elseif($change->field_name == 'is_active')
                                    {{ $change->old_value == '1' ? 'نشط' : 'غير نشط' }}
                                @else
                                    {{ $change->old_value }}
                                @endif
                            </td>
                            <td>
                                @if($change->field_name == 'project_id')
                                    {{ App\Models\Project::find($change->new_value)->name ?? $change->new_value }}
                                @elseif($change->field_name == 'department_id')
                                    {{ App\Models\Department::find($change->new_value)->name ?? $change->new_value }}
                                @elseif($change->field_name == 'is_active')
                                    {{ $change->new_value == '1' ? 'نشط' : 'غير نشط' }}
                                @else
                                    {{ $change->new_value }}
                                @endif
                            </td>
                            <td>{{ $change->reason ?? '-' }}</td>
                            <td>{{ $change->changer->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">لا توجد تعديلات مسجلة لهذا الموظف</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> رجوع للموظف
                </a>
                <a href="{{ route('employees.index') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> قائمة الموظفين
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#changesTable').DataTable({
        "pageLength": 25,
        "language": {
            "lengthMenu": "عرض _MENU_ سجل في الصفحة",
            "zeroRecords": "لا توجد سجلات",
            "info": "عرض _START_ إلى _END_ من _TOTAL_ سجل",
            "infoEmpty": "لا توجد سجلات متاحة",
            "paginate": {
                "first": "الأولى",
                "last": "الأخيرة",
                "next": "التالي",
                "previous": "السابق"
            },
            "search": "بحث:"
        },
        "order": [[1, "desc"]] // ترتيب حسب تاريخ التعديل تنازلياً
    });
});
</script>
@endsection