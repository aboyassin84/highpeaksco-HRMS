@extends('layouts.app')

@section('title', 'إدارة العلاوات والمكافآت')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">💰 إدارة العلاوات والمكافآت</h4>
                </div>
                <div class="card-body" id="container">

                    @can('إضافة')
                        <!-- زر إضافة علاوة/مكافأة جديدة -->
                        <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addAllowanceModal">
                            ➕ إضافة علاوة/مكافأة جديدة
                        </button>
                    @endcan

                    <!-- جدول العلاوات والمكافآت -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الموظف</th>
                                    <th class="text-center">نوع العلاوة</th>
                                    <th class="text-center">المبلغ</th>
                                    <th class="text-center">تاريخ البداية</th>
                                    <th class="text-center">تاريخ الإيقاف</th>
                                    <th class="text-center">الحالة</th>
                                    <th class="text-center">خاضعة للتأمينات</th>
                                    <th class="text-center">الملاحظات</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allowances as $allowance)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $allowance->employee->name }}</td>
                                        <td>{{ $allowance->type }}</td>
                                        <td>{{ number_format($allowance->amount, 2) }}</td>
                                        <td>{{ $allowance->date }}</td>
                                        <td>
                                            @if($allowance->end_date)
                                                <span class="text-danger fw-bold">{{ $allowance->end_date }}</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($allowance->end_date && \Carbon\Carbon::parse($allowance->end_date)->isPast())
                                                <span class="badge bg-danger">⏹ متوقفة</span>
                                            @elseif($allowance->end_date)
                                                <span class="badge bg-warning text-dark">
                                                    ⏳ ستتوقف في {{ \Carbon\Carbon::parse($allowance->end_date)->format('Y-m-d') }}
                                                </span>
                                            @else
                                                <span class="badge bg-success">✅ مستمرة</span>
                                            @endif
                                        </td>
                                        <td>{{ $allowance->is_insurable ? 'نعم' : 'لا' }}</td>
                                        <td>{{ $allowance->notes ?? '-' }}</td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editAllowanceModal{{ $allowance->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('allowances.destroy', $allowance->id) }}" method="POST"
                                                    class="d-inline delete-allowance-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف العلاوة لـ: {{ $allowance->employee->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Modals التعديل - خارج الـ foreach الرئيسي --}}
                    @foreach ($allowances as $allowance)
                        <div class="modal fade editAllowanceModal"
                            id="editAllowanceModal{{ $allowance->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">✏ تعديل العلاوة</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('allowances.update', $allowance->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="row mb-3">
                                                <div class="col-md-6 d-flex align-items-center">
                                                    <label class="form-label me-2">الموظف:</label>
                                                    <select name="employee_id" class="form-control select2_edit" required>
                                                        <option value="">اختر الموظف</option>
                                                        @foreach ($employees as $emp)
                                                            <option value="{{ $emp->id }}"
                                                                {{ $allowance->employee_id == $emp->id ? 'selected' : '' }}>
                                                                {{ $emp->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6 d-flex align-items-center">
                                                    <label class="form-label me-2">نوع العلاوة:</label>
                                                    <input type="text" name="type" class="form-control"
                                                        value="{{ $allowance->type }}" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6 d-flex align-items-center">
                                                    <label class="form-label me-2">المبلغ:</label>
                                                    <input type="number" step="0.01" class="form-control"
                                                        name="amount" value="{{ $allowance->amount }}" required>
                                                </div>
                                                <div class="col-md-6 d-flex align-items-center">
                                                    <label class="form-label me-2">تاريخ البداية:</label>
                                                    <input type="date" class="form-control"
                                                        name="date" value="{{ $allowance->date }}" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6 d-flex align-items-center">
                                                    <label class="form-label me-2">تاريخ الإيقاف:</label>
                                                    <input type="date" class="form-control"
                                                        name="end_date" value="{{ $allowance->end_date }}">
                                                    <small class="text-muted d-block mt-1">
                                                        اتركه فارغاً لتبقى العلاوة مستمرة
                                                    </small>
                                                </div>
                                                <div class="col-md-6 d-flex align-items-center">
                                                    <label class="form-label me-2">خاضعة للتأمينات:</label>
                                                    <select name="is_insurable" class="form-control" required>
                                                        <option value="0"
                                                            {{ !$allowance->is_insurable ? 'selected' : '' }}>لا</option>
                                                        <option value="1"
                                                            {{ $allowance->is_insurable ? 'selected' : '' }}>نعم</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-12 d-flex align-items-center">
                                                    <label class="form-label me-2">الملاحظات:</label>
                                                    <textarea class="form-control" name="notes">{{ $allowance->notes }}</textarea>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <button type="submit" class="btn btn-success w-50">💾 حفظ</button>
                                                <button type="button" class="btn btn-secondary w-50"
                                                    data-bs-dismiss="modal">❌ إغلاق</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة علاوة/مكافأة جديدة -->
    <div class="modal fade" id="addAllowanceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة علاوة/مكافأة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('allowances.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الموظف:</label>
                                <select name="employee_id" class="form-control select2" required>
                                    <option value="">اختر الموظف</option>
                                    @foreach ($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">نوع العلاوة:</label>
                                <input type="text" name="type" class="form-control" placeholder="أدخل نوع العلاوة" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">المبلغ:</label>
                                <input type="number" step="0.01" class="form-control" name="amount"
                                    placeholder="أدخل المبلغ" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">تاريخ البداية:</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">تاريخ الإيقاف:</label>
                                <input type="date" class="form-control" name="end_date">
                                <small class="text-muted d-block mt-1">
                                    اتركه فارغاً لتبقى العلاوة مستمرة شهرياً
                                </small>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">خاضعة للتأمينات:</label>
                                <select name="is_insurable" class="form-control" required>
                                    <option value="0">لا</option>
                                    <option value="1">نعم</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12 d-flex align-items-center">
                                <label class="form-label me-2">الملاحظات:</label>
                                <textarea class="form-control" name="notes" placeholder="أدخل ملاحظات (اختياري)"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            @can('إضافة')
                                <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            @endcan
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        body { font-family: 'Noto Sans Arabic', sans-serif; background-color: #f8fafc; }
        .card { border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); }
        .form-label { color: #1f2a44; font-weight: 500; }
        .form-control, .form-select { border-radius: 6px; border: 1px solid #e2e8f0; padding: 0.5rem; }
        .form-control:focus, .form-select:focus { border-color: #3b82f6; box-shadow: 0 0 5px rgba(59, 130, 246, 0.3); }
        .btn { border-radius: 6px; padding: 0.5rem 1rem; }
        .table th, .table td { vertical-align: middle; }
        .select2-container--default .select2-selection--single { height: 35px; border: 1px solid #e2e8f0; border-radius: 6px; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 35px; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px; }
        .select2-dropdown { border: 1px solid #e2e8f0; border-radius: 6px; }
    </style>

    <script>
        $(document).ready(function() {
            // Select2 في مودال الإضافة
            $('#addAllowanceModal').on('shown.bs.modal', function() {
                $(this).find('.select2').select2({
                    dropdownParent: $('#addAllowanceModal .modal-content'),
                    placeholder: "اختر موظف",
                    allowClear: true,
                    dir: 'rtl',
                    width: '100%'
                });
            });

            // Select2 في جميع مودالات التعديل
            $('.editAllowanceModal').on('shown.bs.modal', function() {
                $(this).find('.select2_edit').select2({
                    dropdownParent: $(this).find('.modal-content'),
                    placeholder: "اختر موظف",
                    allowClear: true,
                    dir: 'rtl',
                    width: '100%'
                });
            });
        });
    </script>
@endsection