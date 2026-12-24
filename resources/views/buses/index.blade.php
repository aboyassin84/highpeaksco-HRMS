@extends('layouts.app')

@section('title', 'إدارة إيجار الحافلات')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <!-- ملخص حسب المشروع -->
            <div class="row mb-4 g-3">
                @foreach($projects as $project)
                    @php
                        $hasExpiringSoon = \App\Models\BusContract::whereIn('id', function($query) {
                                $query->selectRaw('MAX(id)')
                                      ->from('bus_contracts')
                                      ->where('end_date', '>=', now())
                                      ->groupBy('name');
                            })
                            ->where('project_id', $project->id)
                            ->where('end_date', '<=', now()->addDays(60))
                            ->exists();
                    @endphp
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm {{ $hasExpiringSoon ? 'border-danger border-2' : '' }}">
                            <div class="card-body text-center">
                                <h5 class="card-title">
                                    {{ $project->name }}
                                    @if($hasExpiringSoon)
                                        <span class="text-danger ms-2">⚠️</span>
                                    @endif
                                </h5>
                                <p class="mb-1">
                                    <strong>عدد الحافلات:</strong> {{ $project->active_buses_count }}
                                </p>
                                @if($hasExpiringSoon)
                                    <small class="text-danger">تنبيه: عقد حافلة ينتهي خلال أقل من شهرين!</small>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- إجمالي الحافلات -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5 class="mb-0">
                            <i class="fas fa-bus me-2"></i>
                            إجمالي الحافلات النشطة: 
                            <span class="badge bg-primary fs-6">{{ $projects->sum('active_buses_count') }}</span>
                        </h5>
                    </div>
                </div>
            </div>

            <!-- جدول العقود -->
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <a href="{{ route('buses.archive') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        📁 الأرشيف
                    </a>
                    <h4 class="mb-0">🚌 إدارة عقود إيجار الحافلات (جميع العقود النشطة)</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')
                     @can('إضافة')
                    <div class="mb-3">
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addContractModal">
                            ➕ إضافة عقد حافلة جديد
                        </button>
                    </div>
                     @endcan
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>اسم الحافلة</th>
                                    <th>المشروع</th>
                                    <th>بيانات السائق</th>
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
        $statusClass = $remaining > 60 ? 'bg-success' : ($remaining > 0 ? 'bg-warning' : 'bg-danger');
        $statusText = $remaining > 60 ? 'نشط' : ($remaining > 0 ? 'ينتهي قريبًا' : 'منتهي');

        $start = $contract->start_date;
        $end = $contract->end_date;
        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }

        $latestContract = \App\Models\BusContract::where('name', $contract->name)
            ->where('end_date', '>=', now())
            ->orderBy('end_date', 'desc')
            ->first();
        $isLatestContract = $latestContract && $latestContract->id == $contract->id;

        $hasNewerContract = \App\Models\BusContract::where('name', $contract->name)
            ->where('id', '>', $contract->id)
            ->exists();

        $previousContractsCount = \App\Models\BusContract::where('name', $contract->name)
            ->where('id', '<', $contract->id)
            ->where('end_date', '>=', now())
            ->count();
    @endphp
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            {{ $contract->name }}
            @if($isLatestContract)
                @if($previousContractsCount > 0)
                    <br><small class="text-success">🔄 أحدث عقد (تم التجديد {{ $previousContractsCount + 1 }} مرة)</small>
                @else
                    <br><small class="text-info">🆕 عقد جديد</small>
                @endif
            @else
                <br><small class="text-warning">⏳ عقد قديم (لا يزال نشط)</small>
            @endif
        </td>
        <td>{{ $contract->project->name }}</td>
        <td>{{ $contract->driver_name ?? '---' }}<br>
        {{ $contract->driver_phone ?? '---' }}</td>
        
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
    @if($isLatestContract)
    @can('تعديل')
        <!-- زر التعديل -->
        <button class="btn btn-info btn-sm" data-bs-toggle="modal"
            data-bs-target="#editContractModal{{ $contract->id }}">
            ✏️ تعديل
        </button>
         @endcan
          @can('إضافة')
        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
            data-bs-target="#renewContractModal{{ $contract->id }}">
            🔄 تجديد
        </button>
    @else
        <button class="btn btn-outline-info btn-sm" disabled title="يمكن تعديل العقد الأحدث فقط">
            ✏️ تعديل
        </button>
        <button class="btn btn-outline-warning btn-sm" disabled title="يمكن تجديد العقد الأحدث فقط">
            🔄 تجديد
        </button>
    @endif
      @endcan
    @if(!$hasNewerContract)
    @can('حذف')
        <form action="{{ route('buses.destroy', $contract->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
                onclick="return confirm('هل أنت متأكد من حذف عقد الحافلة: {{ $contract->name }}؟')">
                🗑 حذف
            </button>
        </form>
    @else
        <button class="btn btn-outline-danger btn-sm" disabled title="لا يمكن حذف عقد تم تجديده">
            🗑 حذف
        </button>
    @endif
     @endcan
</td>
    </tr>

    <!-- مودال التجديد (فقط للعقد الأحدث) -->
    @if($isLatestContract)
    <div class="modal fade" id="renewContractModal{{ $contract->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">🔄 تجديد عقد الحافلة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('buses.renew', $contract->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم الحافلة:</label>
                            <input type="text" class="form-control" name="name" value="{{ $contract->name }}" readonly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">المشروع:</label>
                            <select class="form-control" name="project_id" required>
                                @foreach($projects as $proj)
                                    <option value="{{ $proj->id }}" {{ $proj->id == $contract->project_id ? 'selected' : '' }}>
                                        {{ $proj->name }}
                                    </option>
                                @endforeach
                            </select>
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
                            <label class="form-label">الإيجار الشهري:</label>
                            <input type="number" class="form-control" name="monthly_rent" step="0.01"
                                   value="{{ $contract->monthly_rent }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">اسم السائق:</label>
                            <input type="text" class="form-control" name="driver_name" 
                                   value="{{ $contract->driver_name }}" placeholder="اختياري">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">رقم الموبايل:</label>
                            <input type="text" class="form-control" name="driver_phone" 
                                   value="{{ $contract->driver_phone }}" placeholder="اختياري">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">عدد الأشهر:</label>
                            <input type="text" class="form-control renew-months" id="renewMonths{{ $contract->id }}" value="0" readonly>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success w-50">💾 حفظ التجديد</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- مودال التعديل (فقط للعقد الأحدث) -->
@if($isLatestContract)
<div class="modal fade" id="editContractModal{{ $contract->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✏️ تعديل عقد الحافلة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('buses.update', $contract->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">اسم الحافلة:</label>
                        <input type="text" class="form-control" name="name" value="{{ $contract->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">المشروع:</label>
                        <select class="form-control" name="project_id" required>
                            @foreach($projects as $proj)
                                <option value="{{ $proj->id }}" {{ $proj->id == $contract->project_id ? 'selected' : '' }}>
                                    {{ $proj->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">بداية العقد:</label>
                            <input type="date" class="form-control" name="start_date" 
                                   value="{{ $contract->start_date->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نهاية العقد:</label>
                            <input type="date" class="form-control" name="end_date" 
                                   value="{{ $contract->end_date->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الإيجار الشهري:</label>
                        <input type="number" class="form-control" name="monthly_rent" step="0.01"
                               value="{{ $contract->monthly_rent }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">اسم السائق:</label>
                        <input type="text" class="form-control" name="driver_name" 
                               value="{{ $contract->driver_name }}" placeholder="اختياري">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رقم الموبايل:</label>
                        <input type="text" class="form-control" name="driver_phone" 
                               value="{{ $contract->driver_phone }}" placeholder="اختياري">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عدد الأشهر:</label>
                        <input type="text" class="form-control edit-months" id="editMonths{{ $contract->id }}" 
                               value="{{ $start->diffInMonths($end, true) + ($start->copy()->addMonths($start->diffInMonths($end, true))->lt($end) ? 1 : 0) }}" readonly>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success w-50">💾 حفظ التعديلات</button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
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

    <!-- مودال إضافة جديد -->
    <div class="modal fade" id="addContractModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة عقد حافلة جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('buses.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم الحافلة:</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">المشروع:</label>
                            <select class="form-control" name="project_id" required>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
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
                            <label class="form-label">اسم السائق:</label>
                            <input type="text" class="form-control" name="driver_name" placeholder="اختياري">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">رقم الموبايل:</label>
                            <input type="text" class="form-control" name="driver_phone" placeholder="اختياري">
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
        .table th, .table td { vertical-align: middle; }
        .badge { font-size: 0.8rem; }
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
            if (temp < end) months++;
            document.getElementById(outputId).value = months;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const addStart = document.querySelector('#addContractModal input[name="start_date"]');
            const addEnd = document.querySelector('#addContractModal input[name="end_date"]');
            if (addStart && addEnd) {
                const update = () => calculateMonths(addStart.value, addEnd.value, 'addMonths');
                addStart.addEventListener('change', update);
                addEnd.addEventListener('change', update);
            }

            document.querySelectorAll('[id^="renewContractModal"]').forEach(modal => {
                const start = modal.querySelector('input[name="start_date"]');
                const end = modal.querySelector('input[name="end_date"]');
                const monthsInput = modal.querySelector('.renew-months');
                if (start && end && monthsInput) {
                    const update = () => calculateMonths(start.value, end.value, monthsInput.id);
                    start.addEventListener('change', update);
                    end.addEventListener('change', update);
                    modal.addEventListener('shown.bs.modal', update);
                }
            });
        });
        
        // إضافة دالة لحساب الأشهر في مودال التعديل
document.querySelectorAll('[id^="editContractModal"]').forEach(modal => {
    const start = modal.querySelector('input[name="start_date"]');
    const end = modal.querySelector('input[name="end_date"]');
    const monthsInput = modal.querySelector('.edit-months');
    if (start && end && monthsInput) {
        const update = () => calculateMonths(start.value, end.value, monthsInput.id);
        start.addEventListener('change', update);
        end.addEventListener('change', update);
        modal.addEventListener('shown.bs.modal', update);
    }
});
    </script>
@endsection