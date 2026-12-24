@extends('layouts.app')

@section('title', 'إعادة احتساب يوم')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h4 class="mb-0" style="color: #2c3e50;">
                        <i class="fas fa-calculator me-2" style="color: #3498db;"></i>
                        إعادة احتساب يوم
                    </h4>
                    <p class="text-muted mt-1">اختر المشروع والتاريخ ثم حدد الموظفين</p>
                </div>
                <div class="card-body px-4">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-lg" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow-lg" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- نموذج الفلترة --}}
                    <form method="GET" action="{{ route('attendance.recalculate.form') }}" class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-muted">المشروع</label>
                            <select name="project_id" class="form-select form-select" required>
                                <option value="">-- اختر المشروع --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-muted">التاريخ</label>
                            <input type="date" name="date" class="form-control form-control" 
                                   value="{{ $selectedDate }}" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-search me-2"></i>
                                عرض
                            </button>
                        </div>
                    </form>

                    @if($employeesWithAttendance->isNotEmpty())
                        <form method="POST" action="{{ route('attendance.recalculate.single-day') }}">
                            @csrf
                            <input type="hidden" name="target_date" value="{{ $selectedDate }}">
                            <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="fw-bold text-primary">
                                        <i class="fas fa-users me-2"></i>
                                        إجمالي الموظفين: {{ $employeesCount }}
                                    </span>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-primary btn-sm me-2" id="selectAll">
                                        <i class="fas fa-check-double me-1"></i> تحديد الكل
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="deselectAll">
                                        <i class="fas fa-times me-1"></i> إلغاء الكل
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered align-middle DataTable">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th>#</th>
                                            <th style="width: 50px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkAll">
                                                </div>
                                            </th>
                                            <th>الموظف</th>
                                            <th>القسم</th>
                                            <th>الشيفت الحالي</th>
                                            <th>وقت الحضور</th>
                                            <th>وقت الانصراف</th>
                                            <th>الحالة الحالية</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($employeesWithAttendance as $employee)
                                            @foreach($employee->attendances as $attendance)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input employee-checkbox" 
                                                               type="checkbox" 
                                                               name="employee_ids[]" 
                                                               value="{{ $employee->id }}"
                                                               checked>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-circle bg-primary text-white me-2">
                                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">{{ $employee->name }}</div>
                                                            <small class="text-muted">#{{ $employee->id_number ?? 'غير محدد' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $employee->department->name ?? '—' }}</td>
                                                <td>
                                                    <span class="badge bg-info p-2">
                                                        {{ $employee->shift->name ?? 'غير محدد' }}
                                                    </span>
                                                </td>
                                                <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '—' }}</td>
                                                <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '—' }}</td>
                                                <td>
                                                    @if($attendance->status == 'late')
                                                        <span class="badge bg-warning text-dark">متأخر</span>
                                                    @elseif($attendance->status == 'absent')
                                                        <span class="badge bg-danger">غائب</span>
                                                    @elseif($attendance->status == 'present')
                                                        <span class="badge bg-success">حاضر</span>
                                                    @else
                                                        <span class="badge bg-secondary">—</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4 text-center">
                                <button type="submit" class="btn btn-success btn-lg px-5" style="border-radius: 10px;">
                                    <i class="fas fa-sync-alt me-2"></i>
                                    إعادة احتساب اليوم
                                </button>
                            </div>
                        </form>
                    @elseif(request()->has('project_id') && request()->has('date'))
                        <div class="alert alert-info text-center py-4">
                            <i class="fas fa-info-circle fa-2x mb-3"></i>
                            <h5>لا يوجد موظفين لديهم حضور في هذا اليوم</h5>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
    }
</style>

<script>
    $(document).ready(function() {
        // تحديد الكل
        $('#checkAll, #selectAll').click(function() {
            $('.employee-checkbox').prop('checked', $(this).prop('checked'));
        });
        
        // إلغاء الكل
        $('#deselectAll').click(function() {
            $('.employee-checkbox').prop('checked', false);
            $('#checkAll').prop('checked', false);
        });
        
        // تحديث حالة checkAll عند تغيير أي checkbox
        $('.employee-checkbox').change(function() {
            let allChecked = true;
            $('.employee-checkbox').each(function() {
                if (!$(this).prop('checked')) {
                    allChecked = false;
                }
            });
            $('#checkAll').prop('checked', allChecked);
        });
    });
</script>
@endsection
