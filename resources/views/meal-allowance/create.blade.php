@extends('layouts.app')

@section('title', 'تسجيل بدل إعاشة')

@section('content')
<div class="container-fluid py-4">
    {{-- رأس الصفحة --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0" style="color: #2c3e50;">
                        <i class="fas fa-utensils me-2" style="color: #27ae60;"></i>
                        تسجيل بدل إعاشة
                    </h2>
                    <p class="text-muted mt-1">صرف بدل الإعاشة للموظفين بناءً على يوميات الحضور</p>
                </div>
                <div class="d-none d-sm-block">
                    <span class="badge bg-light text-dark p-3 shadow-sm">
                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                        {{ now()->format('Y/m/d') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- بطاقة المعلومات والإرشادات --}}
    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px; background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2"> 
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        معلومات هامة
                    </h5>
                    <ul class="list-unstyled mb-0">
                        
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            يتم عرض الموظفين الذين سجلوا حضوراً أو انصرافاً في اليوم المحدد
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            الموظف الذي سجل له بدل إعاشة لا يظهر مرة أخرى في نفس اليوم
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- بطاقة الفلترة --}}
    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <h5 class="mb-0" style="color: #2c3e50;">
                <i class="fas fa-filter me-2" style="color: #27ae60;"></i>
                تحديد معايير الصرف
            </h5>
        </div>
        <div class="card-body p-4">
            <form id="filterForm" method="GET" action="{{ route('meal-allowance.create') }}">
                @csrf
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-project-diagram me-1 text-primary"></i>
                            المشروع <span class="text-danger">*</span>
                        </label>
                        <select name="project_id" id="project_id" class="form-select form-select" required>
                            <option value="">-- اختر المشروع --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-building me-1 text-info"></i>
                            القسم (اختياري)
                        </label>
                        <select name="department_id" id="department_id" class="form-select form-select">
                            <option value="">-- كل الأقسام --</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ $selectedDepartmentId == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-calendar-day me-1 text-warning"></i>
                            التاريخ <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               name="date" 
                               id="date" 
                               class="form-control form-control" 
                               value="{{ $selectedDate }}"
                               min="{{ $minDate->format('Y-m-d') }}"
                               max="{{ $maxDate->format('Y-m-d') }}"
                               required>
                        
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary btn px-5" style="border-radius: 10px;">
                            <i class="fas fa-search me-2"></i>
                            عرض الموظفين
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedProjectId && isset($eligibleEmployees))
        {{-- بطاقة معلومات التسجيل --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 mb-2">آخر قيمة مدخلة</h6>
                                <h3 class="text-white mb-0">{{ number_format($lastAmount, 2) }} <small>دينار</small></h3>
                            </div>
                            <i class="fas fa-history fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #27ae60 0%, #229954 100%);">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 mb-2">عدد الموظفين المستحقين</h6>
                                <h3 class="text-white mb-0">{{ $eligibleEmployees->count() }}</h3>
                            </div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 mb-2">تم التسجيل مسبقاً</h6>
                                <h3 class="text-white mb-0">{{ $alreadyRegisteredCount }}</h3>
                            </div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($alreadyRegisteredCount > 0)
            <div class="alert alert-info alert-dismissible fade show shadow-sm" style="border-radius: 10px;">
                <i class="fas fa-info-circle me-2"></i>
                تم تسجيل بدل إعاشة لـ <strong>{{ $alreadyRegisteredCount }}</strong> موظف في هذا اليوم مسبقاً
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- نموذج التسجيل --}}
        @if($eligibleEmployees->isNotEmpty())
            <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #2c3e50;">
                            <i class="fas fa-list me-2" style="color: #27ae60;"></i>
                            قائمة الموظفين المستحقين
                        </h5>
                        <div>
                            <span class="badge bg-light text-dark p-3">
                                <i class="fas fa-check-circle text-success me-1"></i>
                                <span id="selectedCount">0</span> / {{ $eligibleEmployees->count() }} محدد
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form id="mealAllowanceForm">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                        <input type="hidden" name="department_id" value="{{ $selectedDepartmentId }}">
                        <input type="hidden" name="date" value="{{ $selectedDate }}">

                        {{-- إعدادات القيمة والملاحظات --}}
                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted mb-2">
                                    <i class="fas fa-money-bill-wave me-1 text-success"></i>
                                    قيمة بدل الإعاشة <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" 
                                           name="amount" 
                                           id="amount" 
                                           class="form-control form-control" 
                                           value="{{ $lastAmount }}"
                                           step="0.01"
                                           min="0"
                                           required>
                                    <span class="input-group-text bg-light">دينار</span>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-history me-1"></i>
                                    آخر قيمة: {{ number_format($lastAmount, 2) }} دينار
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted mb-2">
                                    <i class="fas fa-sticky-note me-1 text-info"></i>
                                    ملاحظات (اختياري)
                                </label>
                                <textarea name="notes" 
                                          class="form-control" 
                                          rows="2" 
                                          placeholder="أضف ملاحظات إن وجدت..."></textarea>
                            </div>
                        </div>

                        {{-- أزرار التحكم --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <button type="button" class="btn btn-outline-primary btn-sm me-2" id="selectAll">
                                    <i class="fas fa-check-double me-1"></i>
                                    تحديد الكل
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="deselectAll">
                                    <i class="fas fa-times me-1"></i>
                                    إلغاء الكل
                                </button>
                            </div>
                            <button type="button" class="btn btn-success btn" id="submitBtn">
                                <i class="fas fa-save me-2"></i>
                                تسجيل بدل الإعاشة للمحددين
                            </button>
                        </div>

                        {{-- جدول الموظفين --}}
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered align-middle datatable" id="employeesTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="masterCheck">
                                            </div>
                                        </th>
                                        <th class="text-center">#</th>
                                        <th class="text-center">الموظف</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">وقت الحضور</th>
                                        <th class="text-center">وقت الانصراف</th>
                                        <th class="text-center">الحالة البنكية</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($eligibleEmployees as $index => $employee)
                                        @php
                                            $attendance = $employee->attendances->first();
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                <div class="form-check">
                                                    <input class="form-check-input employee-checkbox" 
                                                           type="checkbox" 
                                                           name="employee_ids[]" 
                                                           value="{{ $employee->id }}"
                                                           data-has-bank="{{ $employee->has_bank_account ? 'yes' : 'no' }}">
                                                </div>
                                            </td>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle bg-primary text-white me-2">
                                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $employee->name }}</div>
                                                        <small class="text-muted">{{ $employee->job_title ?? '—' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $employee->department->name ?? '—' }}</td>
                                            <td class="text-center">
                                                @if($attendance && $attendance->check_in)
                                                    <span class="badge bg-success bg-opacity-10 text-success">
                                                        {{ substr($attendance->check_in, 0, 5) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">—</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($attendance && $attendance->check_out)
                                                    <span class="badge bg-info bg-opacity-10 text-info">
                                                        {{ substr($attendance->check_out, 0, 5) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">—</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($employee->has_bank_account)
                                                    <span class="badge bg-success" 
                                                          title="{{ $employee->bank_name }} - {{ $employee->account_number }}">
                                                        <i class="fas fa-university me-1"></i>
                                                        لديه حساب
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        لا يوجد حساب
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                <div class="card-body text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076478.png" alt="No data" style="width: 100px; opacity: 0.5;">
                    <h5 class="mt-4 text-muted">لا يوجد موظفين مستحقين لبدل الإعاشة</h5>
                    <p class="text-muted mb-0">
                        @if($alreadyRegisteredCount > 0)
                            جميع الموظفين الذين لديهم حضور تم تسجيل بدل إعاشة لهم بالفعل
                        @else
                            لا يوجد موظفين لديهم حضور في هذا اليوم
                        @endif
                    </p>
                </div>
            </div>
        @endif
    @endif
</div>

{{-- مودال النجاح --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-body text-center p-5">
                <div class="success-animation mb-4">
                    <i class="fas fa-check-circle text-success fa-5x"></i>
                </div>
                <h4 class="mb-3" id="successMessage">تم التسجيل بنجاح</h4>
                <p class="text-muted mb-4" id="successDetails"></p>
                <button type="button" class="btn btn-primary px-5" data-bs-dismiss="modal">
                    <i class="fas fa-check me-2"></i>
                    حسناً
                </button>
            </div>
        </div>
    </div>
</div>

{{-- مودال التأكيد --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">
                    <i class="fas fa-question-circle text-warning me-2"></i>
                    تأكيد التسجيل
                </h5>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-3">هل أنت متأكد من تسجيل بدل إعاشة لـ <span id="confirmCount" class="fw-bold text-primary">0</span> موظف؟</p>
                <div class="alert alert-info" id="bankWarning" style="display: none;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    يوجد <span id="noBankCount">0</span> موظف بدون حساب بنكي
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    إلغاء
                </button>
                <button type="button" class="btn btn-success" id="confirmSave">
                    <i class="fas fa-check me-2"></i>
                    تأكيد وحفظ
                </button>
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

    .opacity-50 {
        opacity: 0.5;
    }

    .success-animation {
        animation: bounceIn 0.6s;
    }

    @keyframes bounceIn {
        0% {
            transform: scale(0.3);
            opacity: 0;
        }
        50% {
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .form-check-input:checked {
        background-color: #27ae60;
        border-color: #27ae60;
    }

    .table thead th {
        background-color: #343a40 !important;
        color: #ffffff !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let selectedCount = 0;
    let employeesWithoutBank = 0;

    // تهيئة DataTable
    var table = $('#employeesTable').DataTable({
        "pageLength": 100,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "الكل"]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
        },
        "drawCallback": function(settings) {
            // إعادة ترقيم الصفوف
            let api = this.api();
            let startIndex = api.page.info().start;
            api.rows({ page: 'current' }).nodes().each(function(node, index) {
                $(node).find('td:eq(1)').html(startIndex + index + 1);
            });
        }
    });

    // تحديث عداد المحددين
    function updateSelectedCount() {
        selectedCount = $('.employee-checkbox:checked').length;
        employeesWithoutBank = $('.employee-checkbox:checked[data-has-bank="no"]').length;
        $('#selectedCount').text(selectedCount);
        
        // تحديث حالة master checkbox
        let totalCheckboxes = $('.employee-checkbox').length;
        let checkedCheckboxes = $('.employee-checkbox:checked').length;
        
        if (checkedCheckboxes === 0) {
            $('#masterCheck').prop('checked', false).prop('indeterminate', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#masterCheck').prop('checked', true).prop('indeterminate', false);
        } else {
            $('#masterCheck').prop('indeterminate', true);
        }
    }

    // Master checkbox
    $('#masterCheck').on('change', function() {
        let isChecked = $(this).prop('checked');
        $('.employee-checkbox').prop('checked', isChecked);
        updateSelectedCount();
    });

    // Individual checkboxes
    $(document).on('change', '.employee-checkbox', function() {
        updateSelectedCount();
    });

    // Select All button
    $('#selectAll').on('click', function() {
        $('.employee-checkbox').prop('checked', true);
        $('#masterCheck').prop('checked', true);
        updateSelectedCount();
    });

    // Deselect All button
    $('#deselectAll').on('click', function() {
        $('.employee-checkbox').prop('checked', false);
        $('#masterCheck').prop('checked', false);
        updateSelectedCount();
    });

    // Submit button click
    $('#submitBtn').on('click', function() {
        if (selectedCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'الرجاء اختيار موظف واحد على الأقل',
                confirmButtonColor: '#27ae60'
            });
            return false;
        }

        let amount = $('#amount').val();
        if (!amount || amount <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'الرجاء إدخال قيمة بدل الإعاشة',
                confirmButtonColor: '#27ae60'
            });
            return false;
        }

        // تحديث معلومات المودال
        $('#confirmCount').text(selectedCount);
        if (employeesWithoutBank > 0) {
            $('#noBankCount').text(employeesWithoutBank);
            $('#bankWarning').show();
        } else {
            $('#bankWarning').hide();
        }

        $('#confirmModal').modal('show');
    });

    // Confirm save
    $('#confirmSave').on('click', function() {
        $('#confirmModal').modal('hide');
        
        // جمع البيانات
        let formData = new FormData(document.getElementById('mealAllowanceForm'));
        
        // إضافة الموظفين المحددين فقط
        let selectedEmployees = [];
        $('.employee-checkbox:checked').each(function() {
            selectedEmployees.push($(this).val());
        });
        
        // حذف employee_ids القديمة وإضافة الجديدة
        formData.delete('employee_ids[]');
        selectedEmployees.forEach(id => {
            formData.append('employee_ids[]', id);
        });

        // عرض loader
        Swal.fire({
            title: 'جاري حفظ البيانات...',
            html: 'يرجى الانتظار',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // إرسال الطلب
        $.ajax({
            url: '{{ route("meal-allowance.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    $('#successMessage').text('تم التسجيل بنجاح');
                    $('#successDetails').text(`تم تسجيل بدل إعاشة لـ ${response.saved_count} موظف`);
                    $('#successModal').modal('show');
                    
                    // إعادة تحميل الصفحة بعد ثانيتين
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(xhr) {
                Swal.close();
                
                let message = 'حدث خطأ أثناء الحفظ';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: message,
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    });

    // Auto-submit filter when project or date changes
    $('#project_id, #date').on('change', function() {
        if ($('#project_id').val() && $('#date').val()) {
            $('#filterForm').submit();
        }
    });

    // تحديث الأقسام عند تغيير المشروع
    $('#project_id').on('change', function() {
        let projectId = $(this).val();
        let departmentSelect = $('#department_id');
        
        if (projectId) {
            $.ajax({
                url: '{{ route("shift-management.departments-by-project") }}',
                type: 'GET',
                data: { project_id: projectId },
                beforeSend: function() {
                    departmentSelect.html('<option value="">جاري التحميل...</option>');
                },
                success: function(data) {
                    let options = '<option value="">-- كل الأقسام --</option>';
                    $.each(data, function(key, department) {
                        options += `<option value="${department.id}">${department.name}</option>`;
                    });
                    departmentSelect.html(options);
                }
            });
        }
    });

    // التحقق من التاريخ
    $('#date').on('change', function() {
        let selectedDate = new Date($(this).val());
        let minDate = new Date('{{ $minDate->format('Y-m-d') }}');
        let maxDate = new Date('{{ $maxDate->format('Y-m-d') }}');
        
        if (selectedDate < minDate || selectedDate > maxDate) {
            Swal.fire({
                icon: 'warning',
                title: 'تاريخ غير مسموح',
                text: 'يمكنك التسجيل للأيام العشرة الأخيرة فقط',
                confirmButtonColor: '#27ae60'
            });
            $(this).val('{{ $maxDate->format('Y-m-d') }}');
        }
    });
});
</script>
@endsection
