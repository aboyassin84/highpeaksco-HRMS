@extends('layouts.app')

@section('title', 'إدارة طلبات الإجازات')

@section('content')
<div class="container">
    <div class="col-lg-12 col-md-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark position-relative">
                <!-- ✅ رابط الإجازات السنوية (يؤدي للصفحة الجديدة) -->
                <a href="{{ route('annual_leave.index') }}" 
                   class="btn btn-info position-absolute end-0 top-50 translate-middle-y me-3">
                    <i class="bi bi-calendar-week-fill me-1"></i>
                    الإجازات السنوية
                </a>
                
                <!-- العنوان في المنتصف -->
                <h4 class="mb-0">
                    <i class="bi bi-calendar-check-fill me-2"></i> إدارة طلبات الإجازات
                </h4>
            </div>
            <div class="card-body" id="container">

                @include('partials.alerts')
                @can('إضافة')
                    <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addLeaveRequestModal">
                        <i class="bi bi-plus-circle-fill me-1"></i> إضافة طلب إجازة جديد
                    </button>
                @endcan
                
                <!-- جدول طلبات الإجازات -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center DataTable">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center"><i class="bi bi-hash"></i> #</th>
                                <th class="text-center"><i class="bi bi-person-fill"></i> الموظف</th>
                                <th class="text-center"><i class="bi bi-tag-fill"></i> نوع الإجازة</th>
                                <th class="text-center"><i class="bi bi-calendar-plus-fill"></i> تاريخ البدء</th>
                                <th class="text-center"><i class="bi bi-calendar-minus-fill"></i> تاريخ الانتهاء</th>
                                <th class="text-center"><i class="bi bi-check-circle-fill"></i> الحالة</th>
                                <th class="text-center"><i class="bi bi-chat-text-fill"></i> السبب</th>
                                <th class="text-center"><i class="bi bi-gear-fill"></i> الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($leaveRequests as $leaveRequest)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <i class="bi bi-person-badge-fill text-primary me-1"></i>
                                        {{ $leaveRequest->employee->name }}
                                    </td>
                                    <td>
                                        @switch($leaveRequest->type)
                                            @case('sick')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-heart-pulse-fill me-1"></i> مرضية
                                                </span>
                                            @break
                                            @case('official')
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-building-fill me-1"></i> غياب بإذن
                                                </span>
                                            @break
                                            @case('other')
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-three-dots me-1"></i> أخرى
                                                </span>
                                            @break
                                            @case('unpaid')
                                                <span class="badge bg-dark">
                                                    <i class="bi bi-cash-coin me-1"></i> أجازة بدون مرتب
                                                </span>
                                            @break
                                            @default
                                                <span class="badge bg-secondary">{{ $leaveRequest->type }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar3 text-success me-1"></i>
                                        {{ $leaveRequest->start_date }}
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar3 text-danger me-1"></i>
                                        {{ $leaveRequest->end_date }}
                                    </td>
                                    <td>
                                        @switch($leaveRequest->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-clock-history me-1"></i> قيد الانتظار
                                                </span>
                                            @break
                                            @case('approved')
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check2-circle me-1"></i> مقبول
                                                </span>
                                            @break
                                            @case('rejected')
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle-fill me-1"></i> مرفوض
                                                </span>
                                            @break
                                        @endswitch
                                    </td>
                                    <td>{{ $leaveRequest->reason ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editLeaveRequestModal{{ $leaveRequest->id }}">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </button>
                                            @endcan
                                            <a href="{{ route('leave_requests.view_pdf', $leaveRequest->id) }}"
                                                class="btn btn-info btn-sm" target="_blank" title="معاينة">
                                                <i class="bi bi-file-pdf-fill"></i>
                                            </a>
                                            @can('حذف')
                                                <form action="{{ route('leave_requests.destroy', $leaveRequest->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف طلب الإجازة لـ: {{ $leaveRequest->employee->name }}؟')">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>

                                <!-- مودال تعديل طلب الإجازة -->
                                <div class="modal fade editLeaveRequestModal"
                                    id="editLeaveRequestModal{{ $leaveRequest->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning text-white">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-pencil-square me-2"></i> تعديل طلب الإجازة
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('leave_requests.update', $leaveRequest->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-bold">
                                                                <i class="bi bi-person-fill text-primary me-1"></i> الموظف:
                                                            </label>
                                                            <select name="employee_id" class="form-control select2_edit" required>
                                                                <option value="">اختر الموظف</option>
                                                                @foreach ($employees as $emp)
                                                                    <option value="{{ $emp->id }}"
                                                                        {{ $leaveRequest->employee_id == $emp->id ? 'selected' : '' }}>
                                                                        {{ $emp->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-bold">
                                                                <i class="bi bi-tag-fill text-primary me-1"></i> نوع الإجازة:
                                                            </label>
                                                            <select name="type" class="form-control" required>
                                                                <option value="sick" {{ $leaveRequest->type == 'sick' ? 'selected' : '' }}>
                                                                    <i class="bi bi-heart-pulse-fill"></i> مرضية
                                                                </option>
                                                                <option value="official" {{ $leaveRequest->type == 'official' ? 'selected' : '' }}>
                                                                    <i class="bi bi-building-fill"></i> غياب بإذن
                                                                </option>
                                                                <option value="other" {{ $leaveRequest->type == 'other' ? 'selected' : '' }}>
                                                                    <i class="bi bi-three-dots"></i> أخرى
                                                                </option>
                                                                <option value="unpaid" {{ $leaveRequest->type == 'unpaid' ? 'selected' : '' }}>
                                                                    أجازة بدون مرتب
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-bold">
                                                                <i class="bi bi-calendar-plus-fill text-primary me-1"></i> تاريخ البدء:
                                                            </label>
                                                            <input type="date" class="form-control" name="start_date"
                                                                value="{{ $leaveRequest->start_date }}" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-bold">
                                                                <i class="bi bi-calendar-minus-fill text-primary me-1"></i> تاريخ الانتهاء:
                                                            </label>
                                                            <input type="date" class="form-control" name="end_date"
                                                                value="{{ $leaveRequest->end_date }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-bold">
                                                                <i class="bi bi-check-circle-fill text-primary me-1"></i> الحالة:
                                                            </label>
                                                            <select name="status" class="form-control" required>
                                                                <option value="pending" {{ $leaveRequest->status == 'pending' ? 'selected' : '' }}>
                                                                    <i class="bi bi-clock-history"></i> قيد الانتظار
                                                                </option>
                                                                <option value="approved" {{ $leaveRequest->status == 'approved' ? 'selected' : '' }}>
                                                                    <i class="bi bi-check2-circle"></i> مقبول
                                                                </option>
                                                                <option value="rejected" {{ $leaveRequest->status == 'rejected' ? 'selected' : '' }}>
                                                                    <i class="bi bi-x-circle-fill"></i> مرفوض
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-bold">
                                                                <i class="bi bi-chat-text-fill text-primary me-1"></i> السبب:
                                                            </label>
                                                            <textarea class="form-control" name="reason" rows="3">{{ $leaveRequest->reason }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between gap-2">
                                                        <button type="submit" class="btn btn-success w-50">
                                                            <i class="bi bi-save-fill me-1"></i> حفظ
                                                        </button>
                                                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">
                                                            <i class="bi bi-x-circle-fill me-1"></i> إغلاق
                                                        </button>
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

<!-- مودال إضافة طلب إجازة جديد -->
<div class="modal fade" id="addLeaveRequestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle-fill me-2"></i> إضافة طلب إجازة جديد
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('leave_requests.store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="bi bi-person-fill text-danger me-1"></i> الموظف:
                            </label>
                            <select name="employee_id" id="employee_select_add" class="form-control select2" required>
                                <option value="">اختر الموظف</option>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp->id }}"
                                        data-name="{{ $emp->name }}"
                                        data-job="{{ $emp->job_number }}">
                                        {{ $emp->name }} {{ $emp->job_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="bi bi-tag-fill text-danger me-1"></i> نوع الإجازة:
                            </label>
                            <select name="type" id="leave_type_add" class="form-control" required>
                                <option value="sick"><i class="bi bi-heart-pulse-fill"></i> مرضية</option>
                                <option value="official"><i class="bi bi-building-fill"></i> غياب بإذن</option>
                                <option value="other"><i class="bi bi-three-dots"></i> أخرى</option>
                                <option value="unpaid">أجازة بدون مرتب</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="bi bi-calendar-plus-fill text-danger me-1"></i> تاريخ البدء:
                            </label>
                            <input type="date" class="form-control" name="start_date" id="start_date_add" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="bi bi-calendar-minus-fill text-danger me-1"></i> تاريخ الانتهاء:
                            </label>
                            <input type="date" class="form-control" name="end_date" id="end_date_add" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                <i class="bi bi-chat-text-fill text-danger me-1"></i> السبب:
                            </label>
                            <textarea class="form-control" name="reason" rows="3" placeholder="أدخل سبب الإجازة..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <button type="submit" class="btn btn-primary w-50">
                            <i class="bi bi-check-circle-fill me-1"></i> إضافة
                        </button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle-fill me-1"></i> إغلاق
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet">

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    body {
        font-family: 'Noto Sans Arabic', sans-serif;
        background-color: #f8fafc;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    .alert {
        border-radius: 0;
        margin-bottom: 0;
    }
    .form-label {
        color: #1f2a44;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .table th, .table td {
        vertical-align: middle;
        padding: 0.75rem;
    }
    .table thead th {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: white;
        font-weight: 600;
        border: none;
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }
    .badge {
        font-size: 0.85rem;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-weight: 500;
    }
    .select2-container--default .select2-selection--single {
        height: 46px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 44px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    .emp-opt {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
    }
    .emp-opt-name {
        color: #0f172a;
        font-weight: 700;
    }
    .emp-opt-job {
        color: #0f766e;
        font-weight: 700;
        background: #ccfbf1;
        border-radius: 999px;
        padding: 1px 8px;
        font-size: 0.82rem;
        white-space: nowrap;
    }
    .select2-container--default .select2-results__option--highlighted .emp-opt-name,
    .select2-container--default .select2-results__option--highlighted .emp-opt-job {
        color: #fff;
    }
    .select2-container--default .select2-results__option--highlighted .emp-opt-job {
        background: rgba(255, 255, 255, 0.18);
    }
    .modal-content {
        border-radius: 15px;
        overflow: hidden;
    }
    #addLeaveRequestModal .modal-content {
        overflow: visible;
    }
    #addLeaveRequestModal .select2-container--default .select2-selection--single .select2-selection__rendered {
        display: flex;
        align-items: center;
        line-height: normal;
    }
    .modal-header {
        border-bottom: none;
    }
    .btn-close-white {
        filter: brightness(0) invert(1);
    }
    i {
        vertical-align: middle;
    }
    .gap-1 {
        gap: 0.5rem !important;
    }
    .gap-2 {
        gap: 0.75rem !important;
    }
</style>

<script>
    $(document).ready(function() {
        // Select2 في مودال الإضافة
        function formatLeaveEmployee(state) {
            if (!state.id || !state.element) {
                return state.text;
            }
            var name = state.element.getAttribute('data-name') || state.text;
            var job = state.element.getAttribute('data-job') || '';
            var safeName = $('<div>').text(name).html();
            var safeJob = $('<div>').text(job).html();
            if (!job) {
                return '<span class="emp-opt-name">' + safeName + '</span>';
            }
            return '<span class="emp-opt"><span class="emp-opt-name">' + safeName + '</span><span class="emp-opt-job">' + safeJob + '</span></span>';
        }

        $('#addLeaveRequestModal').on('shown.bs.modal', function() {
            var select = $('#employee_select_add');
            if (select.hasClass('select2-hidden-accessible')) {
                select.select2('destroy');
            }
            select.select2({
                dropdownParent: $('#addLeaveRequestModal'),
                placeholder: 'اختر موظف',
                allowClear: true,
                dir: 'rtl',
                width: '100%',
                templateResult: formatLeaveEmployee,
                templateSelection: formatLeaveEmployee,
                escapeMarkup: function (markup) { return markup; }
            });
        });

        // Select2 في جميع مودالات التعديل
        $('.editLeaveRequestModal').on('shown.bs.modal', function() {
            var modal = $(this);
            modal.find('.select2_edit').select2({
                dropdownParent: modal.find('.modal-content'),
                placeholder: "اختر موظف",
                allowClear: true,
                dir: 'rtl',
                width: '100%'
            });
        });
    });
</script>
@endsection