@extends('layouts.app')

@section('title', 'إدارة الرواتب')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">📂 إدارة الرواتب</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')
                    @can('إضافة')
                        <!-- زر إضافة راتب جديد -->
                        <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addSalaryModal">
                            ➕ إضافة راتب جديد
                        </button>
                    @endcan
                    <!-- جدول الرواتب -->
                    <div class="table-responsive">
                        <table id="salariesTable" class="table table-bordered table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>الموظف</th>
                                    <th>الراتب الأساسي</th>
                                    <th>أيام الحضور</th>
                                    <th>إجمالي الخصومات</th>
                                    <th>إجمالي المكافآت</th>
                                    <th>الراتب الصافي</th>
                                    <th>تاريخ الدفع</th>
                                    <th>الشهر</th>
                                    <th>ملاحظات</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($salaries as $salary)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $salary->employee->name }}</td>
                                        <td>{{ number_format($salary->base_salary, 2) }}</td>
                                        <td>{{ $salary->total_attendance_days }}</td>
                                        <td>{{ number_format($salary->total_deductions, 2) }}</td>
                                        <td>{{ number_format($salary->total_bonuses, 2) }}</td>
                                        <td>{{ number_format($salary->net_salary, 2) }}</td>
                                        <td>{{ $salary->payment_date }}</td>
                                        <td>{{ $salary->month }}</td>
                                        <td>{{ $salary->notes ?? '-' }}</td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editSalaryModal{{ $salary->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('salaries.destroy', $salary->id) }}" method="POST"
                                                    class="d-inline delete-salary-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف الراتب لـ: {{ $salary->employee->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال تعديل الراتب -->
                                    <div class="modal fade" id="editSalaryModal{{ $salary->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">✏ تعديل الراتب</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('salaries.update', $salary->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row mb-3">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">الموظف:</label>
                                                                <select name="employee_id" class="form-control" required>
                                                                    <option value="">اختر الموظف</option>
                                                                    @foreach ($employees as $emp)
                                                                        <option value="{{ $emp->id }}"
                                                                            {{ $salary->employee_id == $emp->id ? 'selected' : '' }}>
                                                                            {{ $emp->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">تاريخ الدفع:</label>
                                                                <input type="date" class="form-control"
                                                                    name="payment_date" value="{{ $salary->payment_date }}"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">الشهر:</label>
                                                                <input type="text" class="form-control" name="month"
                                                                    value="{{ $salary->month }}" required>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">ملاحظات:</label>
                                                                <textarea class="form-control" name="notes">{{ $salary->notes }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50">💾
                                                                حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50"
                                                                data-bs-dismiss="modal">❌ إغلاق</button>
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

    <!-- مودال إضافة راتب جديد -->
    <div class="modal fade" id="addSalaryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة راتب جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('salaries.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الموظف:</label>
                                <select name="employee_id" class="form-control" required>
                                    <option value="">اختر الموظف</option>
                                    @foreach ($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">تاريخ الدفع:</label>
                                <input type="date" class="form-control" name="payment_date" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الشهر:</label>
                                <input type="text" class="form-control" name="month" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">ملاحظات:</label>
                                <textarea class="form-control" name="notes"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌
                                إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#salariesTable').DataTable({
                "pageLength": 50,
                "lengthMenu": [10, 25, 50, 100],
                "language": {
                    "lengthMenu": "عرض _MENU_ بالصفحة",
                    "zeroRecords": "لا توجد سجلات متاحة",
                    "info": "عرض الصفحة _PAGE_ من _PAGES_",
                    "infoEmpty": "لا توجد سجلات متاحة",
                    "infoFiltered": "(تمت تصفيتها من _MAX_ سجل إجمالي)",
                    "paginate": {
                        "first": "الأولى",
                        "last": "الأخيرة",
                        "next": "التالية",
                        "previous": "السابقة"
                    },
                    "search": "بحث:"
                }
            });
        });
    </script>
@endsection
