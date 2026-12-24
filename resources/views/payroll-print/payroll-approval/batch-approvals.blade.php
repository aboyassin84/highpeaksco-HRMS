@extends('layouts.app')
@section('title', 'اعتمادات الدفعات')
@section('content')
<style>
    .batch-filter { background: #fff; border: 1px solid #dbe4ea; border-radius: 16px; padding: 16px; margin-bottom: 16px; }
    .batch-filter label { display: block; font-weight: 800; margin-bottom: 6px; color: #134e4a; }
    .pick-card { border: 2px solid #e9ecef; border-radius: 12px; cursor: pointer; position: relative; height: 100%; background: #fff; display: block; margin: 0; }
    .pick-card:hover { border-color: #0f766e; }
    .pick-card.selected { border-color: #28a745; background: #f8fff9; }
    .pick-card input { position: absolute; top: 10px; left: 10px; transform: scale(1.2); }
    .pick-all { background: linear-gradient(135deg, #0f766e, #115e59); color: #fff; border-radius: 12px; cursor: pointer; }
</style>
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'اعتمادات الدفعات',
        'subtitle' => 'اختر الشهر والمشاريع ثم اعرض الاعتمادات لاختيار الدفعات',
        'pills' => $month ? [\Carbon\Carbon::parse($month . '-01')->translatedFormat('F Y')] : [],
    ])
    <form method="GET" action="{{ route('payroll.batch-approvals.batches') }}" class="batch-filter" id="batchFilterForm">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label>الشهر — الشهور التي بها اعتماد جزئي فقط</label>
                @if($months === [])
                    <div class="alert alert-info mb-0">لا يوجد شهر به اعتماد جزئي.</div>
                @else
                    <select name="month" class="form-select" required>
                        <option value="">اختر الشهر</option>
                        @foreach($months as $value => $label)
                            <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="col-md-8 d-flex gap-2">
                <button class="btn btn-primary" type="submit">عرض الاعتمادات</button>
            </div>
            <div class="col-12">
                <label>المشاريع — حدد المشاريع المطلوبة ثم اضغط عرض الاعتمادات</label>
                <div class="pick-all text-center py-2 mb-3" id="selectAllCard">تحديد / إلغاء تحديد كل المشاريع</div>
                <div class="row g-2">
                    @foreach($projects as $project)
                        @php $checked = in_array((int) $project->id, $projectIds, true); @endphp
                        <div class="col-md-4 col-lg-3">
                            <label class="pick-card p-3 text-center {{ $checked ? 'selected' : '' }}">
                                <input type="checkbox" class="project-check" name="project_ids[]" value="{{ $project->id }}" {{ $checked ? 'checked' : '' }}>
                                <i class="fas fa-building text-primary mb-1"></i>
                                <div class="fw-bold">{{ $project->name }}</div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>
<script>
function paintCards() {
    document.querySelectorAll('.pick-card').forEach(function (card) {
        var box = card.querySelector('.project-check');
        if (box) card.classList.toggle('selected', box.checked);
    });
}
document.querySelectorAll('.project-check').forEach(function (box) {
    box.addEventListener('change', paintCards);
});
var selectAll = document.getElementById('selectAllCard');
if (selectAll) {
    selectAll.addEventListener('click', function () {
        var boxes = [].slice.call(document.querySelectorAll('.project-check'));
        var allOn = boxes.length > 0 && boxes.every(function (box) { return box.checked; });
        boxes.forEach(function (box) { box.checked = !allOn; });
        paintCards();
    });
}
var form = document.getElementById('batchFilterForm');
if (form) {
    form.addEventListener('submit', function (event) {
        var any = document.querySelectorAll('.project-check:checked').length > 0;
        if (!any) {
            event.preventDefault();
            alert('حدد مشروعاً واحداً على الأقل.');
        }
    });
}
</script>
@endsection
