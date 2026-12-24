@extends('layouts.app')

@section('title', 'إدارة سكن الشركة')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <a href="{{ route('housing.archive') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        📁 الأرشيف
                    </a>
                    <h4 class="mb-0">🏠 إدارة سكن الشركة</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')
                    @can('إضافة')
                    <!-- زر إضافة عقد جديد -->
                    <div class="mb-3">
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addContractModal">
                            ➕ إضافة عقد سكن جديد
                        </button>
                    </div>
                    
                    @endcan
                    <!-- جدول عقود السكن النشطة -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>اسم السكن</th>
                                    <th>بداية العقد</th>
                                    <th>نهاية العقد</th>
                                    <th>الإيجار الشهري</th>
                                    <th>القيمة الإجمالية</th>
                                    <th>عدد الأشهر</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
@foreach ($contracts as $contract)
    @php
        $remaining = \Carbon\Carbon::now()->diffInDays($contract->end_date, false);
        $statusClass = $remaining > 30 ? 'bg-success' : ($remaining > 0 ? 'bg-warning' : 'bg-danger');
        $statusText = $remaining > 30 ? 'نشط' : ($remaining > 0 ? 'قريب الانتهاء' : 'منتهي');

        // حساب عدد الأشهر (بنفس منطق الكونترولر)
        $start = $contract->start_date;
        $end = $contract->end_date;
        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }

        // التحقق: هل هذا هو العقد الأحدث لهذا السكن؟
        $latestEndDate = \App\Models\HousingContract::where('name', $contract->name)->max('end_date');
        $isLatestContract = $contract->end_date->eq($latestEndDate);
        $canRenewOrDelete = $isLatestContract;
    @endphp
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            {{ $contract->name }}
            @if(!$isLatestContract)
                <br><small class="text-muted">⏳ عقد قديم</small>
            @endif
        </td>
        <td>{{ $contract->start_date->format('Y-m-d') }}</td>
        <td>{{ $contract->end_date->format('Y-m-d') }}</td>
        <td>{{ number_format($contract->monthly_rent, 2) }} دينار</td>
        <td>{{ number_format($contract->total_value, 2) }} دينار</td>
        <td>{{ $months }}</td>
        <td>
            <span class="badge {{ $statusClass }}">
                {{ $statusText }}
                @if($remaining > 0)
                    <br><small>(متبقي {{ $remaining }} يوم)</small>
                @endif
            </span>
        </td>
        <td>
            @if($canRenewOrDelete)
            @can('إضافة')
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#renewContractModal{{ $contract->id }}">
                    🔄 تجديد
                </button>
            @endcan
            @can('حذف')
                <form action="{{ route('housing.destroy', $contract->id) }}" method="POST"
                    class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('هل أنت متأكد من حذف عقد السكن: {{ $contract->name }}؟')">
                        🗑 حذف
                    </button>
                </form>
            @endcan
            @else
                <span class="text-muted">لا توجد إجراءات متاحة</span>
            @endif
        </td>
    </tr>

    <!-- مودال تجديد العقد -->
    @if($canRenewOrDelete)
    <div class="modal fade" id="renewContractModal{{ $contract->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">🔄 تجديد عقد السكن</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('housing.renew', $contract->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم السكن:</label>
                            <input type="text" class="form-control" name="name" 
                                   value="{{ $contract->name }}" required readonly>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">بداية العقد الجديد:</label>
                                <input type="date" class="form-control" name="start_date" 
                                       value="{{ $contract->end_date->addDay()->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">نهاية العقد الجديد:</label>
                                <input type="date" class="form-control" name="end_date" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الإيجار الشهري الجديد:</label>
                            <input type="number" class="form-control" name="monthly_rent" step="0.01"
                                   value="{{ $contract->monthly_rent }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">عدد الأشهر:</label>
                            <input type="text" class="form-control renew-months" 
                                   id="renewMonths{{ $contract->id }}" 
                                   value="0" readonly>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success w-50">💾 حفظ التجديد</button>
                            <button type="button" class="btn btn-secondary w-50" 
                                    data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة عقد جديد -->
    <div class="modal fade" id="addContractModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة عقد سكن جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('housing.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم السكن:</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">بداية العقد:</label>
                                <input type="date" class="form-control" name="start_date" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">نهاية العقد:</label>
                                <input type="date" class="form-control" name="end_date" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الإيجار الشهري:</label>
                            <input type="number" class="form-control" name="monthly_rent" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">عدد الأشهر:</label>
                            <input type="text" class="form-control" id="addMonths" value="0" readonly>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .table th, .table td {
            vertical-align: middle;
        }
        .badge {
            font-size: 0.8rem;
        }
    </style>

    <script>
        function calculateMonths(startDate, endDate, outputId) {
            if (!startDate || !endDate) {
                document.getElementById(outputId).value = '0';
                return;
            }
            const start = new Date(startDate);
            const end = new Date(endDate);
            if (end < start) {
                document.getElementById(outputId).value = '0';
                return;
            }

            let months = (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth());
            const temp = new Date(start);
            temp.setMonth(temp.getMonth() + months);
            if (temp < end) {
                months++;
            }
            document.getElementById(outputId).value = months;
        }

        document.addEventListener('DOMContentLoaded', function () {
            // مودال الإضافة
            const addStart = document.querySelector('#addContractModal input[name="start_date"]');
            const addEnd = document.querySelector('#addContractModal input[name="end_date"]');
            if (addStart && addEnd) {
                const updateAddMonths = () => calculateMonths(addStart.value, addEnd.value, 'addMonths');
                addStart.addEventListener('change', updateAddMonths);
                addEnd.addEventListener('change', updateAddMonths);
            }

            // مودالات التجديد (ديناميكية)
            document.querySelectorAll('[id^="renewContractModal"]').forEach(modal => {
                const modalId = modal.id;
                const id = modalId.replace('renewContractModal', '');
                const startInput = modal.querySelector('input[name="start_date"]');
                const endInput = modal.querySelector('input[name="end_date"]');
                const monthsInput = modal.querySelector('.renew-months');

                if (startInput && endInput && monthsInput) {
                    const updateRenewMonths = () => {
                        calculateMonths(startInput.value, endInput.value, monthsInput.id);
                    };
                    startInput.addEventListener('change', updateRenewMonths);
                    endInput.addEventListener('change', updateRenewMonths);

                    // تشغيل الحساب أول مرة عند فتح المودال
                    const modalEl = bootstrap.Modal.getOrCreateInstance(modal);
                    modal.addEventListener('shown.bs.modal', updateRenewMonths);
                }
            });
        });
    </script>
@endsection