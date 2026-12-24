@extends('layouts.app')
@section('title', 'اعتماد دفعة — اختيار المشاريع')
@section('content')
<style>
    .pick-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        cursor: pointer;
        position: relative;
        height: 100%;
        background: #fff;
        transition: .2s ease;
        display: block;
        margin: 0;
    }
    .pick-card:hover { border-color: #0f766e; transform: translateY(-2px); }
    .pick-card.selected { border-color: #28a745; background: #f8fff9; }
    .pick-card.locked { cursor: not-allowed; background: #fff7ed; border-color: #fdba74; opacity: .85; }
    .pick-card input { position: absolute; top: 12px; left: 12px; transform: scale(1.25); }
    .pick-all { background: linear-gradient(135deg, #0f766e, #115e59); color: #fff; border-radius: 12px; cursor: pointer; }
</style>
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'اختيار المشاريع',
        'subtitle' => 'انقر على الكارت لتحديد المشروع. المشروع المعتمد بالكامل لا يُختار',
        'pills' => [\Carbon\Carbon::parse($month)->translatedFormat('F Y')],
    ])
    <form method="POST" action="{{ route('payroll.batch-approval.projects.save') }}" id="projectsForm">
        @csrf
        <div class="pick-all text-center py-3 mb-3" id="selectAllCard">
            <strong>تحديد / إلغاء تحديد المشاريع المتاحة</strong>
            <div id="pickedCount">المحدد: 0</div>
        </div>
        <div class="row g-3">
            @foreach($projects as $project)
                @php
                    $approved = in_array($project->id, $fullApproved, true);
                    $checked = in_array($project->id, $selected, true);
                @endphp
                <div class="col-md-4 col-lg-3">
                    <label class="pick-card p-3 text-center {{ $approved ? 'locked' : '' }} {{ $checked ? 'selected' : '' }}">
                        <input type="checkbox" class="project-check" name="project_ids[]" value="{{ $project->id }}" {{ $approved ? 'disabled' : '' }} {{ $checked ? 'checked' : '' }}>
                        <i class="fas fa-building fa-2x {{ $approved ? 'text-warning' : 'text-primary' }} mb-2"></i>
                        <h6 class="fw-bold mb-1">{{ $project->name }}</h6>
                        @if($approved)
                            <span class="badge bg-warning text-dark">معتمد</span>
                        @endif
                    </label>
                </div>
            @endforeach
        </div>
        <div class="d-flex gap-2 mt-4">
            <a class="btn btn-outline-secondary" href="{{ route('payroll.batch-approval') }}">تغيير الشهر</a>
            <button class="btn btn-success fw-bold flex-grow-1" type="submit">عرض إجماليات المشاريع</button>
        </div>
    </form>
</div>
<script>
function paintCards() {
    var count = 0;
    document.querySelectorAll('.pick-card').forEach(function (card) {
        var box = card.querySelector('.project-check');
        if (!box || box.disabled) return;
        card.classList.toggle('selected', box.checked);
        if (box.checked) count++;
    });
    var label = document.getElementById('pickedCount');
    if (label) label.textContent = 'المحدد: ' + count;
}
document.querySelectorAll('.project-check').forEach(function (box) {
    box.addEventListener('change', paintCards);
});
document.getElementById('selectAllCard').addEventListener('click', function () {
    var boxes = [].slice.call(document.querySelectorAll('.project-check:not(:disabled)'));
    var allOn = boxes.length > 0 && boxes.every(function (box) { return box.checked; });
    boxes.forEach(function (box) { box.checked = !allOn; });
    paintCards();
});
document.getElementById('projectsForm').addEventListener('submit', function (event) {
    if (!document.querySelector('.project-check:checked')) {
        event.preventDefault();
        alert('اختر مشروعاً واحداً على الأقل');
    }
});
paintCards();
</script>
@endsection
