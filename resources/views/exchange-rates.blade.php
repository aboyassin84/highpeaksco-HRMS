@extends('layouts.app')

@section('title', 'إدارة أسعار الصرف للمشاريع')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <h4 class="mb-0">💱 إدارة أسعار الصرف للمشاريع</h4>
                </div>

                <div class="card-body" id="container">
                    @include('partials.alerts')

                    <!-- فلتر الشهر (أعلى الأزرار) -->
                    <div class="mb-3 d-flex align-items-center">
                        <label class="form-label me-2 mb-0 fw-bold text-dark">عرض أسعار الصرف لشهر:</label>
                        <form method="GET" class="d-flex">
                            <input type="month" name="month" class="form-control me-2"
                                   value="{{ $selectedMonth }}"
                                   onchange="this.form.submit()">
                        </form>
                    </div>

                    <!-- أزرار الإجراءات -->
                    <div class="mb-3 d-flex justify-content-between">
                        @can('إضافة')
                            <button class="btn btn-primary w-100 me-2" data-bs-toggle="modal" data-bs-target="#addRateModal">
                                ➕ إضافة سعر صرف
                            </button>
                        @endcan
                    </div>

                    <!-- جدول أسعار الصرف -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">المشروع</th>
                                    <th class="text-center">الشهر</th>
                                    <th class="text-center">سعر الصرف (LYD/USD)</th>
                                    <th class="text-center">ملاحظات</th>
                                    <th class="text-center">أُدخل بواسطة</th>
                                    <th class="text-center">في</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rates as $rate)
                                    <tr>
                                        <td>{{ $loop->iteration + ($rates->currentPage() - 1) * $rates->perPage() }}</td>
                                        <td>{{ $rate->project->name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($rate->month)->translatedFormat('F Y') }}</td>
                                        <td>
                                            <span class="badge bg-primary fs-6">
                                                {{ number_format($rate->exchange_rate, 2) }}
                                            </span>
                                        </td>
                                        <td>{{ $rate->notes ?? '-' }}</td>
                                        <td>{{ $rate->creator?->name ?? '—' }}</td>
                                        <td>{{ $rate->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editRateModal{{ $rate->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('exchange-rates.destroy', $rate->id) }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف سعر الصرف هذا؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال تعديل سعر الصرف -->
                                    @can('تعديل')
                                    <div class="modal fade" id="editRateModal{{ $rate->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">✏ تعديل سعر الصرف</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('exchange-rates.update', $rate->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="project_id" value="{{ $rate->project_id }}">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">المشروع:</label>
                                                                <input type="text" class="form-control" value="{{ $rate->project->name }}" disabled>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">الشهر:</label>
                                                                <input type="month" class="form-control" name="month"
                                                                       value="{{ $rate->month }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">سعر الصرف (LYD/USD):</label>
                                                                <input type="number" step="0.01" class="form-control" name="exchange_rate"
                                                                       value="{{ $rate->exchange_rate }}" min="0.01" required>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">ملاحظات:</label>
                                                                <textarea class="form-control" name="notes" rows="1">{{ $rate->notes }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50">💾 حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endcan
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- الترقيم -->
                    @if($rates->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $rates->withQueryString()->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة سعر صرف جديد -->
    @can('إضافة')
    <div class="modal fade" id="addRateModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة سعر صرف جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('exchange-rates.store') }}" method="POST" id="addExchangeRateForm">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">المشروع:</label>
                                <select name="project_id" class="form-control" id="projectSelect" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الشهر:</label>
                                <input type="month" class="form-control" name="month"
                                       value="{{ $selectedMonth }}" id="monthSelect" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">سعر الصرف (LYD/USD):</label>
                                <input type="number" step="0.01" class="form-control" name="exchange_rate"
                                       id="exchangeRateInput" min="0.01" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">ملاحظات:</label>
                                <textarea class="form-control" name="notes" rows="1"
                                          placeholder="مثال: سعر البنك المركزي"></textarea>
                            </div>
                        </div>
                        <div class="alert alert-warning d-none" id="duplicateWarning">
                            ⚠️ يوجد بالفعل سعر صرف لهذا المشروع في الشهر المحدد. يمكنك تعديل السعر الحالي.
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50" id="submitBtn">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endcan

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: 'Noto Sans Arabic', sans-serif;
            background-color: #f8fafc;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            color: #1f2a44;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            padding: 0.5rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.3);
        }

        .btn {
            border-radius: 6px;
            padding: 0.5rem 1rem;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 0.9rem;
            padding: 0.35rem 0.65rem;
        }
        
        .modal-header {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .modal-title {
            color: #1f2a44;
            font-weight: 600;
        }
        
        #duplicateWarning {
            border-right: 4px solid #f59e0b;
        }
    </style>

    <script>
        $(document).ready(function() {
            // تأكيد الحذف
            $(document).on('submit', '.delete-form', function(e) {
                if (!confirm('⚠️ هل أنت متأكد من حذف سعر الصرف هذا؟\nلا يمكن التراجع عن هذا الإجراء.')) {
                    e.preventDefault();
                }
            });

            // التحقق من التكرار عند الإضافة (Ajax)
            $('#addExchangeRateForm').on('submit', function(e) {
                e.preventDefault();
                
                const projectId = $('#projectSelect').val();
                const month = $('#monthSelect').val();
                const submitBtn = $('#submitBtn');
                const warningDiv = $('#duplicateWarning');
                
                // إعادة تمكين الزر وإخفاء التحذير
                submitBtn.prop('disabled', false);
                warningDiv.addClass('d-none');
                
                // التحقق من المدخلات الأساسية
                if (!projectId || !month) {
                    this.submit();
                    return;
                }
                
                // التحقق من التكرار عبر Ajax
                $.ajax({
                    url: '{{ route("exchange-rates.check-duplicate") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        project_id: projectId,
                        month: month
                    },
                    beforeSend: function() {
                        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> جاري التحقق...');
                    },
                    success: function(response) {
                        if (response.exists) {
                            // يوجد سعر صرف مكرر
                            warningDiv.removeClass('d-none');
                            submitBtn.prop('disabled', true).html('❌ إضافة (مكرر)');
                        } else {
                            // لا يوجد تكرار، تقديم النموذج
                            document.getElementById('addExchangeRateForm').submit();
                        }
                    },
                    error: function() {
                        alert('حدث خطأ أثناء التحقق. يرجى المحاولة مرة أخرى.');
                        submitBtn.prop('disabled', false).html('✅ إضافة');
                    },
                    complete: function() {
                        if (!warningDiv.hasClass('d-none')) {
                            submitBtn.html('✅ إضافة');
                        }
                    }
                });
            });
            
            // إعادة تعيين النموذج عند إغلاق المودال
            $('#addRateModal').on('hidden.bs.modal', function () {
                $('#duplicateWarning').addClass('d-none');
                $('#submitBtn').prop('disabled', false).html('✅ إضافة');
            });
            
            // تحقق عند تغيير المشروع أو الشهر
            $('#projectSelect, #monthSelect').on('change', function() {
                $('#duplicateWarning').addClass('d-none');
                $('#submitBtn').prop('disabled', false).html('✅ إضافة');
            });
            
         
        });
    </script>
@endsection