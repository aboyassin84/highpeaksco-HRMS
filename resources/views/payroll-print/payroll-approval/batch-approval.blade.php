@extends('layouts.app')

@section('title', 'اعتماد دفعة مرتبات')

@section('content')
<div class="container-fluid py-4" dir="rtl">
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header text-white" style="background: linear-gradient(135deg, #0f3d2e, #157347);">
            <h4 class="mb-0">اعتماد دفعة من موظفي المشروع</h4>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('payroll.batch-approval') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">المشروع</label>
                    <select name="project_id" class="form-select" required>
                        <option value="">اختر المشروع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (string) $projectId === (string) $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الشهر</label>
                    <input type="month" name="month" class="form-control" value="{{ $month }}" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">عرض الموظفين</button>
                </div>
            </form>
        </div>
    </div>

    @if($blockedMessage)
        <div class="alert alert-warning">{{ $blockedMessage }}</div>
    @elseif($projectId)
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <span class="badge bg-success fs-6">معتمد سابقاً: {{ $approvedCount }}</span>
                <span class="badge bg-secondary fs-6">المتبقي في هذه القائمة: {{ count($rows) }}</span>
                <span class="badge bg-dark fs-6">دفعات سابقة: {{ $batchCount }}</span>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('external-payroll.index', ['project_id' => $projectId, 'month' => $month]) }}">سجل صرف هذا المشروع</a>
        </div>

        @if(count($rows) === 0)
            <div class="alert alert-info">لا يوجد موظفون متبقون للاعتماد في هذا المشروع وهذا الشهر.</div>
        @else
            <form method="POST" action="{{ route('payroll.batch-approval.store') }}" id="batchForm">
                @csrf
                <input type="hidden" name="project_id" value="{{ $projectId }}">
                <input type="hidden" name="month" value="{{ $month }}">

                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body d-flex flex-wrap gap-2">
                        @foreach($departments as $department)
                            <label class="border rounded px-3 py-2 mb-0">
                                <input type="checkbox" class="form-check-input ms-2 dept-toggle" data-department="{{ $department }}">
                                {{ $department }}
                            </label>
                        @endforeach
                        <strong class="ms-auto align-self-center" id="selectedCount">المختار: 0</strong>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:48px;"></th>
                                    <th>الموظف</th>
                                    <th>القسم</th>
                                    <th>الحضور</th>
                                    <th>المرتب الصافي</th>
                                    <th>بدل الإعاشة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $row)
                                    @php $meal = \App\Support\MealAllowanceAmounts::fromRow($row); @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input emp-check" name="employee_ids[]" value="{{ $row['employee_id'] }}" data-department="{{ $row['department_name'] ?? '' }}">
                                        </td>
                                        <td>
                                            {{ $row['employee_name'] }}
                                            @if($row['excluded_from_payroll'] ?? false)
                                                <span class="badge bg-danger">ممنوع من الصرف</span>
                                            @endif
                                        </td>
                                        <td>{{ $row['department_name'] ?? '-' }}</td>
                                        <td>{{ $row['actual_working_days'] ?? 0 }}</td>
                                        <td><strong>{{ number_format($row['net_salary'] ?? 0, 2) }} {{ $row['currency'] ?? '' }}</strong></td>
                                        <td>
                                            @if(($meal['lyd'] + $meal['usd']) > 0)
                                                {{ number_format($meal['separate'] ? $meal['lyd'] : ($meal['usd'] > 0 ? $meal['usd'] : $meal['lyd']), 2) }}
                                                {{ $meal['separate'] || ($row['currency'] ?? '') !== 'USD' ? 'LYD' : $row['currency'] }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">ملاحظة الدفعة</label>
                    <input type="text" name="notes" class="form-control mb-3" maxlength="1000">
                    <button type="submit" class="btn btn-success btn-lg" id="approveBatch">اعتماد الموظفين المختارين</button>
                </div>
            </form>
        @endif
    @endif
</div>
<script>
document.querySelectorAll('.dept-toggle').forEach(function (box) {
    box.addEventListener('change', function () {
        document.querySelectorAll('.emp-check').forEach(function (emp) {
            if (emp.dataset.department === box.dataset.department) emp.checked = box.checked;
        });
        refreshCount();
    });
});
document.querySelectorAll('.emp-check').forEach(function (emp) {
    emp.addEventListener('change', refreshCount);
});
function refreshCount() {
    var count = document.querySelectorAll('.emp-check:checked').length;
    var label = document.getElementById('selectedCount');
    if (label) label.textContent = 'المختار: ' + count;
}
var form = document.getElementById('batchForm');
if (form) {
    form.addEventListener('submit', function (event) {
        var count = document.querySelectorAll('.emp-check:checked').length;
        if (count === 0) {
            event.preventDefault();
            alert('اختر موظفاً واحداً على الأقل');
            return;
        }
        if (!confirm('سيتم اعتماد ' + count + ' موظف في هذه الدفعة. المتابعة؟')) {
            event.preventDefault();
        }
    });
}
</script>
@endsection
