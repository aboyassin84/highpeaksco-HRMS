@extends('layouts.app')

@section('title', 'أذونات الانصراف')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        .card-custom {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .form-label-required:after {
            content: " *";
            color: #e74c3c;
            font-weight: bold;
        }
        .shift-hint {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        .select2-container .select2-selection--multiple {
            min-height: 42px !important;
            padding: 4px 8px;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #0d6efd;
            border-color: #0a58ca;
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #fff;
            margin-left: 5px;
            margin-right: 0;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            background-color: rgba(255,255,255,0.3);
            color: #fff;
        }
        .employees-info {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdef5 100%);
            border-right: 4px solid #3498db;
            padding: 12px 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 0.9rem;
        }
        .btn-submit {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .stat-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .progress-custom {
            height: 6px;
            border-radius: 3px;
            margin-top: 8px;
        }
    </style>

    <div class="container py-4" id="container">
        <div class="row g-4">
            <!-- قسم إصدار الأذن -->
            <div class="col-xl-7">
                <div class="card card-custom border-0">
                    <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-pen-alt me-2"></i> إصدار أذونات انصراف (متعدد الموظفين)
                        </h5>
                        <a href="{{ route('leave_passes.report_page') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-chart-line me-1"></i> عرض التقرير الكامل
                        </a>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>حدثت أخطاء:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('leave_passes.store') }}" method="POST" id="leavePassForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label form-label-required">
                                    <i class="fas fa-building me-1"></i> المشروع
                                </label>
                                <select name="project_id" class="form-control select2" id="projectSelect" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label form-label-required">
                                    <i class="fas fa-users me-1"></i> الموظفون
                                    <small class="text-muted fw-normal">(يمكنك اختيار أكثر من موظف)</small>
                                </label>
                                <select name="employee_ids[]" class="form-control select2-multiple" id="employeeSelect" multiple required disabled>
                                    {{-- يُملأ ديناميكياً --}}
                                </select>
                                <div id="employeesInfo" class="employees-info d-none">
                                    <i class="fas fa-info-circle me-1"></i>
                                    تم اختيار <strong id="selectedCount">0</strong> موظف.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label form-label-required">
                                    <i class="fas fa-user-tie me-1"></i> اسم مدير الإذن
                                </label>
                                <input type="text" name="manager_name" class="form-control" required
                                       value="{{ old('manager_name') }}" placeholder="أدخل اسم مدير الإذن">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label form-label-required">
                                        <i class="fas fa-play-circle me-1"></i> من الساعة
                                    </label>
                                    <input type="time" name="start_time" class="form-control" required value="{{ old('start_time') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label form-label-required">
                                        <i class="fas fa-stop-circle me-1"></i> إلى الساعة
                                    </label>
                                    <input type="time" name="end_time" class="form-control" required value="{{ old('end_time') }}">
                                </div>
                            </div>

                            <div class="mb-3 mt-3">
                                <label class="form-label form-label-required">
                                    <i class="fas fa-tag me-1"></i> نوع الأذن
                                </label>
                                <select name="leave_type" class="form-control select2" id="leaveTypeSelect" required>
                                    <option value="">اختر النوع</option>
                                    @foreach($leaveTypes as $key => $value)
                                        <option value="{{ $key }}" {{ old('leave_type') == $key ? 'selected' : '' }}>
                                            @if($key == 'mission') 📋 @elseif($key == 'early_departure') 🏃 @elseif($key == 'emergency') 🚨 @elseif($key == 'personal') 👤 @endif
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label form-label-required">
                                    <i class="fas fa-comment me-1"></i> السبب
                                </label>
                                <textarea name="reason" class="form-control" rows="3" required placeholder="اكتب سبب الانصراف...">{{ old('reason') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-sticky-note me-1"></i> ملاحظات (اختياري)
                                </label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="ملاحظات إضافية...">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 btn-submit" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i> إصدار الأذونات
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- قسم التقرير السريع -->
            <div class="col-xl-5">
                <div class="card card-custom border-0">
                    <div class="card-header bg-info text-white py-3">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-pie me-2"></i> تقرير سريع (هذا الشهر)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 mb-4">
                            <div class="col-4">
                                <div class="stat-card bg-light p-3 rounded text-center">
                                    <i class="fas fa-calendar-alt fs-4 text-primary mb-2 d-block"></i>
                                    <h4 class="mb-0">{{ $stats['total'] }}</h4>
                                    <small class="text-muted">إجمالي الأذونات</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-card bg-success text-white p-3 rounded text-center">
                                    <i class="fas fa-check-circle fs-4 mb-2 d-block"></i>
                                    <h4 class="mb-0">{{ $stats['committed'] }}</h4>
                                    <small>ملتزم</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-card bg-danger text-white p-3 rounded text-center">
                                    <i class="fas fa-times-circle fs-4 mb-2 d-block"></i>
                                    <h4 class="mb-0">{{ $stats['not_committed'] }}</h4>
                                    <small>غير ملتزم</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small><i class="fas fa-chart-line me-1"></i> نسبة الالتزام</small>
                                <small class="text-muted">{{ round(($stats['committed'] / max($stats['total'], 1)) * 100) }}%</small>
                            </div>
                            <div class="progress progress-custom">
                                <div class="progress-bar bg-success" style="width: {{ round(($stats['committed'] / max($stats['total'], 1)) * 100) }}%"></div>
                            </div>
                        </div>

                        @can('مدير الشؤون الادارية')
                            <a href="{{ route('leave_passes.report_page') }}" class="btn btn-outline-info w-100">
                                <i class="fas fa-chart-bar me-2"></i> عرض التقرير الكامل والتفصيلي
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة Select2 للعناصر المفردة
    $('.select2').select2({
        placeholder: "ابدأ الكتابة للبحث...",
        allowClear: true,
        width: '100%',
        dir: "rtl"
    });

    const projectSelect = $('#projectSelect');
    const employeeSelect = $('#employeeSelect');
    const employeesInfo = document.getElementById('employeesInfo');
    const selectedCountSpan = document.getElementById('selectedCount');
    const submitBtn = $('#submitBtn');

    // عند تغيير المشروع → جلب الموظفين
    projectSelect.on('change', function() {
        const projectId = this.value;

        if (!projectId) {
            resetEmployeeSelect();
            return;
        }

        employeeSelect.empty().html('<option value="">جاري تحميل الموظفين...</option>').prop('disabled', true);
        employeeSelect.trigger('change');

        fetch("{{ route('leave_passes.employees') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ project_id: projectId })
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            return response.json();
        })
        .then(data => {
            employeeSelect.empty().prop('disabled', false);
            data.forEach(emp => {
                const option = new Option(emp.name, emp.id, false, false);
                if (emp.shift) {
                    option.dataset.shiftStart = emp.shift.start_time;
                    option.dataset.shiftEnd = emp.shift.end_time;
                }
                employeeSelect.append(option);
            });

            // إعادة تهيئة Select2 متعدد
            employeeSelect.select2({
                placeholder: "اختر موظفاً أو أكثر...",
                allowClear: true,
                width: '100%',
                dir: "rtl",
                closeOnSelect: false
            });

            updateSelectionInfo();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('فشل جلب الموظفين!');
            resetEmployeeSelect();
        });
    });

    // تحديث عدّاد الموظفين المختارين
    employeeSelect.on('change', updateSelectionInfo);

    function updateSelectionInfo() {
        const count = employeeSelect.val() ? employeeSelect.val().length : 0;
        if (count > 0) {
            employeesInfo.classList.remove('d-none');
            selectedCountSpan.textContent = count;
        } else {
            employeesInfo.classList.add('d-none');
        }
    }

    function resetEmployeeSelect() {
        employeeSelect.empty().prop('disabled', true);
        employeeSelect.trigger('change');
        employeesInfo.classList.add('d-none');
    }

    // التحقق من صحة الوقت قبل الإرسال
    $('#leavePassForm').on('submit', function(e) {
        const startTime = $('input[name="start_time"]').val();
        const endTime = $('input[name="end_time"]').val();
        const selectedEmployees = employeeSelect.val();

        if (!selectedEmployees || selectedEmployees.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'لم تختر موظفاً',
                text: 'يجب اختيار موظف واحد على الأقل.',
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#f39c12'
            });
            return false;
        }

        if (startTime && endTime && startTime >= endTime) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'خطأ في الوقت',
                text: 'وقت الانصراف يجب أن يكون بعد وقت الحضور!',
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#e74c3c'
            });
            return false;
        }
    });
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection