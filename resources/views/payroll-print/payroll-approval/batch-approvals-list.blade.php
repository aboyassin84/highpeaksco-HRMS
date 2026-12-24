@extends('layouts.app')
@section('title', 'اختيار الدفعات')
@section('content')
<style>
    .batch-project { border: 1px solid #dbe4ea; border-radius: 16px; overflow: hidden; margin-bottom: 16px; background: #fff; }
    .batch-project-h { background: #0f766e; color: #fff; padding: 12px 16px; font-weight: 800; display: flex; justify-content: space-between; align-items: center; }
    .batch-row { display: grid; grid-template-columns: 44px 220px 1fr auto; gap: 12px; align-items: center; padding: 14px 16px; border-top: 1px solid #e2e8f0; }
    .batch-row.picked { background: #f8fff9; }
    .batch-row.claimed { background: #fef2f2; border-right: 6px solid #dc2626; }
    .batch-chip.claim { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
    .batch-date { background: #fff7ed; color: #9a3412; border: 1px solid #fdba74; border-radius: 12px; padding: 8px 10px; font-weight: 800; text-align: center; }
    .batch-date small, .batch-date bdi { display: block; font-weight: 700; color: #c2410c; }
    .batch-date bdi { color: #9a3412; font-size: 1.05rem; }
    .batch-meta { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .batch-chip { border-radius: 999px; padding: 6px 12px; font-weight: 800; background: #f8fafc; border: 1px solid #e2e8f0; }
    .batch-chip.lyd { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
    .batch-chip.usd { background: #eff6ff; color: #1e3a8a; border-color: #bfdbfe; }
    .batch-totals { display: flex; gap: 10px; margin-bottom: 14px; }
    .batch-totals div { flex: 1; background: #0f172a; color: #fff; border-radius: 14px; text-align: center; padding: 12px; }
    .batch-totals bdi { display: block; font-size: 1.25rem; font-weight: 900; color: #fde68a; }
    @media (max-width: 800px) { .batch-row { grid-template-columns: 44px 1fr; } }
</style>
@php
    $totalLyd = $approvals->sum(fn ($approval) => $approval->money['lyd']);
    $totalUsd = $approvals->sum(fn ($approval) => $approval->money['usd']);
@endphp
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'اختيار الدفعات',
        'subtitle' => 'علّم الدفعات التي تريد عرض تفاصيلها ثم اضغط عرض',
        'pills' => array_filter([
            \Carbon\Carbon::parse($month . '-01')->translatedFormat('F Y'),
            $selectedNames->count() . ' مشروع',
        ]),
    ])
    <div class="d-flex gap-2 mb-3">
        <a class="btn btn-outline-secondary" href="{{ route('payroll.batch-approvals', ['month' => $month, 'project_ids' => $projectIds]) }}">رجوع للمشاريع</a>
    </div>

    @if($approvals->isEmpty())
        <div class="alert alert-warning text-center">لا توجد اعتمادات في هذا الاختيار.</div>
    @else
        <form method="GET" action="{{ route('payroll.batch-approvals.review') }}" id="batchesForm">
            <input type="hidden" name="month" value="{{ $month }}">
            @foreach($projectIds as $projectId)
                <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
            @endforeach
            <div class="batch-totals">
                <div><span>الاعتمادات</span><bdi dir="ltr">{{ $approvals->count() }}</bdi></div>
                <div><span>إجمالي الدينار</span><bdi dir="ltr">{{ number_format($totalLyd, 2) }} LYD</bdi></div>
                <div><span>إجمالي الدولار</span><bdi dir="ltr">{{ number_format($totalUsd, 2) }} USD</bdi></div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <button class="btn btn-sm btn-outline-success" type="button" id="toggleAllBatches">تحديد / إلغاء كل الدفعات</button>
                <button class="btn btn-primary" type="submit">عرض</button>
            </div>
            @foreach($approvals->groupBy('project_id') as $projectApprovals)
                <section class="batch-project">
                    <div class="batch-project-h">
                        <span>{{ $projectApprovals->first()->project->name ?? 'مشروع' }}</span>
                        <span>{{ $projectApprovals->count() }} اعتماد</span>
                    </div>
                    @foreach($projectApprovals as $approval)
                        @php
                            $approvedAt = \Carbon\Carbon::parse($approval->approved_at ?? $approval->created_at);
                            $claimed = !empty($approval->financial_claim_at);
                        @endphp
                        <div class="batch-row {{ $claimed ? 'claimed' : '' }}">
                            <input type="checkbox" class="approval-check" name="approval_ids[]" value="{{ $approval->id }}" style="transform: scale(1.3);">
                            <div class="batch-date">
                                <small>تاريخ الاعتماد</small>
                                <bdi dir="ltr">{{ $approvedAt->format('Y-m-d') }}</bdi>
                                <bdi dir="ltr">{{ $approvedAt->format('H:i') }}</bdi>
                            </div>
                            <div class="batch-meta">
                                <span class="batch-chip">
                                    @if(($approval->scope ?? 'full') === 'partial')
                                        دفعة {{ $approval->batch_no }}
                                    @else
                                        اعتماد كامل
                                    @endif
                                </span>
                                <span class="batch-chip">{{ $approval->employee_count }} موظف</span>
                                <span class="batch-chip lyd"><bdi dir="ltr">{{ number_format($approval->money['lyd'], 2) }} LYD</bdi></span>
                                @if($approval->money['usd'] > 0)
                                    <span class="batch-chip usd"><bdi dir="ltr">{{ number_format($approval->money['usd'], 2) }} USD</bdi></span>
                                @endif
                                @if($claimed)
                                    <span class="batch-chip claim">تم عمل مطالبة مالية</span>
                                @endif
                            </div>
                            <div>
                                @if(!$claimed)
                                    <button class="btn btn-sm btn-outline-danger claim-btn" type="button"
                                        data-url="{{ route('payroll.batch-approvals.financial-claim', $approval) }}"
                                        data-project="{{ $approval->project->name ?? 'مشروع' }}"
                                        data-batch="{{ ($approval->scope ?? 'full') === 'partial' ? 'دفعة '.$approval->batch_no : 'اعتماد كامل' }}">
                                        مطالبة مالية
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </section>
            @endforeach
            <div class="text-center">
                <button class="btn btn-primary btn-lg" type="submit">عرض</button>
            </div>
        </form>
        <div class="modal fade" id="claimModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST" id="claimForm" style="border:0;border-radius:18px;overflow:hidden">
                    @csrf
                    <div class="modal-header text-white" style="background:#b91c1c">
                        <h5 class="modal-title fw-bold">تأكيد المطالبة المالية</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="mb-2 fw-bold" id="claimText"></p>
                        <p class="mb-0">بعد التأكيد سيتم تسجيل أن هذه الدفعة تم عمل مطالبة مالية لها.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button class="btn btn-danger fw-bold" type="submit">تمام</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
<script>
function paintRows() {
    document.querySelectorAll('.batch-row').forEach(function (row) {
        var box = row.querySelector('.approval-check');
        if (box) row.classList.toggle('picked', box.checked);
    });
}
document.querySelectorAll('.approval-check').forEach(function (box) {
    box.addEventListener('change', paintRows);
});
var toggleAll = document.getElementById('toggleAllBatches');
if (toggleAll) {
    toggleAll.addEventListener('click', function () {
        var boxes = [].slice.call(document.querySelectorAll('.approval-check'));
        var allOn = boxes.length > 0 && boxes.every(function (box) { return box.checked; });
        boxes.forEach(function (box) { box.checked = !allOn; });
        paintRows();
    });
}
var form = document.getElementById('batchesForm');
if (form) {
    form.addEventListener('submit', function (event) {
        if (event.submitter && event.submitter.classList.contains('claim-btn')) {
            event.preventDefault();
            return;
        }
        if (document.querySelectorAll('.approval-check:checked').length === 0) {
            event.preventDefault();
            alert('علّم دفعة واحدة على الأقل.');
        }
    });
}
document.querySelectorAll('.claim-btn').forEach(function (btn) {
    btn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        var claimForm = document.getElementById('claimForm');
        var claimText = document.getElementById('claimText');
        claimForm.action = btn.getAttribute('data-url');
        claimText.textContent = 'سيتم تسجيل مطالبة مالية لـ ' + btn.getAttribute('data-batch') + ' لمشروع ' + btn.getAttribute('data-project');
        var modal = new bootstrap.Modal(document.getElementById('claimModal'));
        modal.show();
    });
});
</script>
@endsection
