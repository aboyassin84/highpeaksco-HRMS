@extends('layouts.app')

@section('title', 'أذونات الغياب')

@section('content')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .card-custom {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .form-label-required:after {
        content: " *";
        color: #e74c3c;
    }
    .select2-container .select2-selection--single {
        height: 38px !important;
        padding: 6px 12px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
    }
    .days-count {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px 12px;
        font-weight: bold;
        color: #495057;
    }
    .pending-alert {
        background: linear-gradient(145deg, #f39c12, #e67e22);
        color: white;
        border: none;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
</style>

<div class="container py-4" id="container">
    
    <!-- ✅ عرض التنبيه إذا كان هناك طلبات معلقة -->
    @if(isset($pendingCount) && $pendingCount > 0)
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center pending-alert" role="alert">
                <div style="font-size: 2.5rem; margin-left: 1.2rem; padding: 0.5rem; background-color: rgba(255,255,255,0.3); border-radius: 50%;">
                    ⏳
                </div>
                <div>
                    <h5 class="mb-1" style="font-weight: bold; font-size: 1rem; line-height: 1.1;">طلبات إجازة معلقة</h5>
                    <p class="mb-0" style="font-size: 1.2rem; font-weight: 600; letter-spacing: 0.4px;">
                        {{ $pendingCount }} طلب معلق — بانتظار الموافقة
                    </p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @endif

    <div class="row g-4">
        <!-- قسم تقديم طلب الإجازة -->
        <div class="col-xl-7">
            <div class="card card-custom border-0">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📄 تقديم طلب إجازة جديد</h5>
                    @can('مدير الشؤون الادارية')

                            <a href="{{ route('absence_passes.report_page') }}" class="btn btn-light btn-sm">
                                📊 عرض التقرير الكامل
                            </a>
                    @endcan
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('absence_passes.store') }}" method="POST" id="absenceForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label form-label-required">المشروع</label>
                            <select name="project_id" class="form-control select2" id="projectSelect" required>
                                <option value="">اختر المشروع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-required">الموظف</label>
                            <select name="employee_id" class="form-control select2" id="employeeSelect" required disabled>
                                <option value="">اختر موظفًا</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-required">اسم مدير الإذن</label>
                            <input type="text" name="manager_name" class="form-control" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-required">من تاريخ</label>
                                <input type="date" name="start_date" class="form-control" id="startDate" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-required">إلى تاريخ</label>
                                <input type="date" name="end_date" class="form-control" id="endDate" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">عدد الأيام</label>
                            <div class="days-count" id="daysCount">1 يوم</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-required">نوع الإجازة</label>
                            <select name="absence_type" class="form-control select2" required>
                                <option value="">اختر نوع الإجازة</option>
                                @foreach($absenceTypes as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-required">السبب</label>
                            <textarea name="reason" class="form-control" rows="3" required placeholder="اكتب سبب الإجازة..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ملاحظات (اختياري)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="ملاحظات إضافية..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">
                            <i class="fas fa-paper-plane me-2"></i> تقديم طلب الإجازة
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- قسم التقرير السريع -->
        <div class="col-xl-5">
            <div class="card card-custom border-0">
                <div class="card-header bg-info text-white py-3">
                    <h5 class="mb-0">📊 تقرير سريع (هذا العام)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-3">
                            <div class="bg-light p-3 rounded text-center">
                                <h4 class="mb-0">{{ $stats['total'] ?? 0 }}</h4>
                                <small class="text-muted">إجمالي الطلبات</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-success text-white p-3 rounded text-center">
                                <h4 class="mb-0">{{ $stats['approved'] ?? 0 }}</h4>
                                <small>معتمدة</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-danger text-white p-3 rounded text-center">
                                <h4 class="mb-0">{{ $stats['rejected'] ?? 0 }}</h4>
                                <small>مرفوضة</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-warning text-white p-3 rounded text-center">
                                <h4 class="mb-0">{{ $stats['pending'] ?? 0 }}</h4>
                                <small>معلقة</small>
                            </div>
                        </div>
                    </div>
                    @can('مدير الشؤون الادارية')

                            <a href="{{ route('absence_passes.report_page') }}" class="btn btn-outline-info w-100">
                                👉 عرض التقرير الكامل والتفصيلي
                            </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // تهيئة Select2
        $('.select2').select2({
            placeholder: "ابدأ الكتابة للبحث...",
            allowClear: true,
            width: '100%',
            dir: "rtl"
        });

        const projectSelect = $('#projectSelect');
        const employeeSelect = $('#employeeSelect');
        const startDate = document.getElementById('startDate');
        const endDate = document.getElementById('endDate');
        const daysCount = document.getElementById('daysCount');

        // تعيين التاريخ الحالي كحد أدنى
        const today = new Date().toISOString().split('T')[0];
        startDate.min = today;
        endDate.min = today;

        // عند تغيير المشروع
        projectSelect.on('change', function() {
            const projectId = this.value;

            if (!projectId) {
                resetEmployeeSelect();
                return;
            }

            fetch("{{ route('absence_passes.employees') }}", {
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
                let options = '<option value="">اختر موظفًا</option>';
                data.forEach(emp => {
                    options += `<option value="${emp.id}">${emp.name}</option>`;
                });

                employeeSelect.empty().html(options).prop('disabled', false);
                employeeSelect.trigger('change');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('فشل جلب الموظفين!');
                resetEmployeeSelect();
            });
        });

        // حساب عدد الأيام
        function calculateDays() {
            if (startDate.value && endDate.value) {
                const start = new Date(startDate.value);
                const end = new Date(endDate.value);
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                daysCount.textContent = `${diffDays} يوم`;
            }
        }

        startDate.addEventListener('change', function() {
            endDate.min = this.value;
            calculateDays();
        });

        endDate.addEventListener('change', calculateDays);

        function resetEmployeeSelect() {
            employeeSelect.empty().html('<option value="">اختر موظفًا</option>').prop('disabled', true);
            employeeSelect.trigger('change');
        }
    });
</script>
@endsection