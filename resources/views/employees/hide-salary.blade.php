@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h3 class="mb-0 fw-bold text-white">
                        <i class="fas fa-user-shield me-2"></i> إخفاء / إظهار الرواتب
                    </h3>
                </div>

                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-3">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm rounded-3">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    {{-- ====== الإحصائيات ====== --}}
                    <div class="row g-4 mb-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 text-center p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <h2 class="fw-bold text-white mb-0">{{ $totalEmployees }}</h2>
                                <p class="text-white-50 mb-0">إجمالي الموظفين</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 text-center p-3" style="background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);">
                                <h2 class="fw-bold text-white mb-0" id="visibleCount">{{ $visibleCount }}</h2>
                                <p class="text-white-50 mb-0">رواتب ظاهرة</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 text-center p-3" style="background: linear-gradient(135deg, #e17055 0%, #d63031 100%);">
                                <h2 class="fw-bold text-white mb-0" id="hiddenCount">{{ $hiddenCount }}</h2>
                                <p class="text-white-50 mb-0">رواتب مخفية</p>
                            </div>
                        </div>
                    </div>

                    {{-- ====== النموذج ====== --}}
                    <form action="{{ route('admin.hide-salary.update') }}" method="POST" id="hideSalaryForm">
                        @csrf

                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="card border-0 shadow-sm rounded-4">
                                    <div class="card-body p-4">
                                        {{-- اختيار الموظف - Tom Select --}}
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-user me-2"></i> اختر الموظف
                                            </label>
                                            <select name="employee_id" id="employeeSelect" class="form-control">
                                                <option value="">-- اختر موظف --</option>
                                                @foreach($employees as $employee)
                                                    <option value="{{ $employee->id }}" data-hide="{{ $employee->hide_salary }}">
                                                        {{ $employee->name }} 
                                                        ({{ $employee->project->name ?? 'بدون مشروع' }})
                                                        - {{ number_format($employee->base_salary) }} {{ $employee->currency }}
                                                        (EMP-{{ $employee->id }})
                                                        @if($employee->hide_salary == 1)
                                                            🔒 مخفي
                                                        @else
                                                            👁️ ظاهر
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- عرض الحالة الحالية --}}
                                        <div class="alert alert-info text-center" id="currentStatus">
                                            <i class="fas fa-info-circle me-2"></i>
                                            اختر موظفاً لعرض حالته الحالية
                                        </div>

                                        {{-- أزرار التحكم --}}
                                        <div class="d-flex gap-3 justify-content-center mt-4">
                                            <button type="submit" name="action" value="hide" class="btn btn-danger btn-lg px-5 rounded-pill shadow-lg" id="hideBtn" disabled>
                                                <i class="fas fa-eye-slash me-2"></i> إخفاء الراتب
                                            </button>
                                            
                                            <button type="submit" name="action" value="show" class="btn btn-success btn-lg px-5 rounded-pill shadow-lg" id="showBtn" disabled>
                                                <i class="fas fa-eye me-2"></i> إظهار الراتب
                                            </button>
                                        </div>

                                        <div class="text-center mt-4">
                                            <button type="button" class="btn btn-outline-secondary" onclick="resetAll()">
                                                <i class="fas fa-undo me-2"></i> إعادة تحميل الصفحة
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    {{-- ====== قائمة الموظفين المخفيين ====== --}}
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-header bg-dark text-white rounded-top-4 py-3">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user-secret me-2"></i>
                                        الموظفين المخفيين
                                        <span class="badge bg-danger ms-2" id="hiddenListCount">{{ $hiddenCount }}</span>
                                    </h5>
                                </div>
                                <div class="card-body" id="hiddenEmployeesList">
                                    @php $hiddenEmployees = $employees->where('hide_salary', 1); @endphp
                                    @if($hiddenEmployees->count() > 0)
                                        <div class="row g-3">
                                            @foreach($hiddenEmployees as $employee)
                                                <div class="col-md-3 col-lg-2">
                                                    <div class="card border-danger shadow-sm h-100">
                                                        <div class="card-body text-center p-3">
                                                            <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center mx-auto mb-2" 
                                                                 style="width: 50px; height: 50px; font-size: 20px; font-weight: bold;">
                                                                {{ $employee->name[0] }}
                                                            </div>
                                                            <h6 class="mb-1">{{ $employee->name }}</h6>
                                                            <small class="text-muted d-block">EMP-{{ $employee->id }}</small>
                                                            <span class="badge bg-danger mt-2">🔒 مخفي</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-center text-muted py-4">
                                            <i class="fas fa-user-check fa-2x d-block mb-2"></i>
                                            لا يوجد موظفين مخفيين
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ====== Styles ====== --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet" />

<style>
    .rounded-4 { border-radius: 1.5rem !important; }

    /* ====== Tom Select ====== */
    .ts-wrapper {
        width: 100% !important;
    }

    .ts-wrapper .ts-control {
        padding: 14px 20px !important;
        font-size: 16px !important;
        border-radius: 12px !important;
        border: 2px solid #e9ecef !important;
        min-height: 56px !important;
        background: #fafbfc !important;
        box-shadow: none !important;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .ts-wrapper .ts-control:focus {
        border-color: #667eea !important;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15) !important;
    }

    .ts-wrapper .ts-control .item {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        padding: 6px 16px !important;
        font-size: 14px !important;
        border-radius: 50px !important;
        margin: 3px !important;
        border: none !important;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3) !important;
    }

    .ts-wrapper .ts-control .item .remove {
        color: white !important;
        margin-right: 6px !important;
        font-weight: bold !important;
        opacity: 0.8;
    }

    .ts-wrapper .ts-control .item .remove:hover {
        opacity: 1;
        color: #ff6b6b !important;
    }

    .ts-wrapper .ts-control .input {
        font-size: 14px !important;
        color: #495057 !important;
        padding: 6px !important;
    }

    .ts-wrapper .ts-dropdown {
        border-radius: 12px !important;
        border: 2px solid #e9ecef !important;
        margin-top: 6px !important;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12) !important;
        overflow: hidden;
        z-index: 9999 !important;
    }

    .ts-wrapper .ts-dropdown .option {
        padding: 12px 18px !important;
        font-size: 14px !important;
        border-bottom: 1px solid #f1f3f5 !important;
        transition: background 0.2s ease;
        cursor: pointer;
    }

    .ts-wrapper .ts-dropdown .option:last-child {
        border-bottom: none;
    }

    .ts-wrapper .ts-dropdown .option.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
    }

    .ts-wrapper .ts-dropdown .option:hover {
        background-color: #f1f3f5 !important;
    }

    .ts-wrapper .ts-dropdown .no-results {
        padding: 15px;
        text-align: center;
        color: #6c757d;
        font-size: 14px;
    }

    /* ====== EMP-ID Badge ====== */
    .emp-id-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: white;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 50px;
        border: 2px solid #ff6b6b;
        box-shadow: 0 2px 8px rgba(238, 90, 36, 0.3);
        letter-spacing: 0.5px;
    }

    .ts-wrapper .ts-dropdown .option.active .emp-id-badge {
        background: rgba(255, 215, 0, 0.25) !important;
        border-color: #ffd700 !important;
        color: #ffd700 !important;
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.2);
    }

    .ts-wrapper .ts-control .item .emp-id-badge {
        background: rgba(255, 215, 0, 0.2) !important;
        border-color: rgba(255, 215, 0, 0.4) !important;
        color: #ffd700 !important;
        font-size: 10px !important;
        padding: 2px 10px !important;
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.1) !important;
    }

    /* ====== أزرار ====== */
    .btn-lg {
        padding: 12px 35px;
        font-size: 16px;
        border-radius: 50px;
        transition: all 0.3s ease;
        min-width: 180px;
    }

    .btn-lg:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .btn-lg:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
    }

    /* ====== شريط التمرير ====== */
    .ts-wrapper .ts-control::-webkit-scrollbar {
        width: 6px;
    }

    .ts-wrapper .ts-control::-webkit-scrollbar-track {
        background: #f1f3f5;
        border-radius: 10px;
    }

    .ts-wrapper .ts-control::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
    }

    /* ====== توافق مع الشاشات الصغيرة ====== */
    @media (max-width: 768px) {
        .ts-wrapper .ts-control {
            min-height: 48px !important;
            padding: 8px 12px !important;
            font-size: 14px !important;
        }
        
        .ts-wrapper .ts-control .item {
            font-size: 12px !important;
            padding: 4px 12px !important;
        }

        .btn-lg {
            padding: 10px 20px;
            font-size: 14px;
            min-width: 140px;
        }
    }
</style>

{{-- ====== JavaScript ====== --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script>
(function () {
    let tomSelect;

    $(document).ready(function () {

        // تهيئة Tom Select
        tomSelect = new TomSelect('#employeeSelect', {
            plugins: ['remove_button'],
            maxItems: 1,
            placeholder: '🔍 ابحث عن موظف...',
            searchField: ['text'],
            sortField: {
                field: 'text',
                direction: 'asc'
            },
            render: {
                no_results: function () {
                    return '<div class="no-results">⚠️ لا توجد نتائج</div>';
                }
            }
        });

        const hideBtn = $('#hideBtn');
        const showBtn = $('#showBtn');
        const statusDiv = $('#currentStatus');

        // عند اختيار موظف من Tom Select
        tomSelect.on('change', function (value) {

            // maxItems: 1 => القيمة String وليست Array
            const employeeId = value ? String(value) : '';

            console.log('🔄 الموظف:', employeeId);

            // لا يوجد اختيار
            if (!employeeId) {
                hideBtn.prop('disabled', true);
                showBtn.prop('disabled', true);

                statusDiv
                    .html('<i class="fas fa-info-circle me-2"></i> اختر موظفاً لعرض حالته الحالية')
                    .removeClass('alert-danger alert-success')
                    .addClass('alert-info');

                return;
            }

            // الحصول على option
            const selectedOption = document.querySelector(
                '#employeeSelect option[value="' + employeeId + '"]'
            );

            if (!selectedOption) {
                hideBtn.prop('disabled', true);
                showBtn.prop('disabled', true);
                return;
            }

            // قراءة الحالة بدون jQuery data cache
            const isHidden = String(selectedOption.getAttribute('data-hide')) === '1';

            // اسم الموظف
            const employeeName = selectedOption.textContent
                .split(' (')[0]
                .trim();

            // الموظف راتبه مخفي
            if (isHidden) {

                hideBtn.prop('disabled', true);
                showBtn.prop('disabled', false);

                statusDiv
                    .html(`
                        <i class="fas fa-lock me-2"></i>
                        <strong>${employeeName}</strong>
                        : الراتب
                        <strong class="text-danger">مخفي</strong> 🔒
                    `)
                    .removeClass('alert-info alert-success')
                    .addClass('alert-danger');

            } else {

                // الموظف راتبه ظاهر
                hideBtn.prop('disabled', false);
                showBtn.prop('disabled', true);

                statusDiv
                    .html(`
                        <i class="fas fa-eye me-2"></i>
                        <strong>${employeeName}</strong>
                        : الراتب
                        <strong class="text-success">ظاهر</strong> 👁️
                    `)
                    .removeClass('alert-info alert-danger')
                    .addClass('alert-success');
            }
        });


        // إرسال النموذج
        $('#hideSalaryForm').on('submit', function (e) {

            const employeeId = tomSelect.getValue();

            if (!employeeId) {
                e.preventDefault();
                alert('⚠️ الرجاء اختيار موظف أولاً');
                return false;
            }

            // الزر الذي تم الضغط عليه
            const submitter = e.originalEvent?.submitter;

            let action = submitter
                ? submitter.value
                : $(document.activeElement).val();

            if (!action) {
                e.preventDefault();
                alert('⚠️ حدث خطأ في تحديد الإجراء');
                return false;
            }

            const selectedOption = document.querySelector(
                '#employeeSelect option[value="' + employeeId + '"]'
            );

            if (!selectedOption) {
                e.preventDefault();
                return false;
            }

            const employeeName = selectedOption.textContent
                .split(' (')[0]
                .trim();

            const actionText = action === 'hide'
                ? 'إخفاء'
                : 'إظهار';

            if (!confirm(
                `⚠️ هل أنت متأكد من ${actionText} راتب الموظف: ${employeeName}؟`
            )) {
                e.preventDefault();
                return false;
            }

            return true;
        });
    });


    // إعادة تحميل الصفحة
    window.resetAll = function () {
        if (confirm('⚠️ هل تريد إعادة تحميل الصفحة؟')) {
            location.reload();
        }
    };

})();
</script>
@endsection