@extends('layouts.app')
@section('title', 'تفاصيل الاعتمادات')
@section('content')
<style>
    .batch-project { border: 1px solid #dbe4ea; border-radius: 16px; overflow: hidden; margin-bottom: 16px; background: #fff; }
    .batch-project-h { background: #0f766e; color: #fff; padding: 12px 16px; font-weight: 800; display: flex; justify-content: space-between; align-items: center; }
    .batch-row { display: grid; grid-template-columns: 220px 1fr auto; gap: 12px; align-items: center; padding: 14px 16px; border-top: 1px solid #e2e8f0; }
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
    .batch-filter { background: #fff; border: 1px solid #dbe4ea; border-radius: 16px; padding: 16px; margin-bottom: 16px; }
    .batch-filter label { display: block; font-weight: 800; margin-bottom: 6px; color: #134e4a; }
    @media (max-width: 800px) { .batch-row { grid-template-columns: 1fr; } }
</style>
@php
    $totalLyd = $approvals->sum(fn ($approval) => $approval->money['lyd']);
    $totalUsd = $approvals->sum(fn ($approval) => $approval->money['usd']);
    $printQuery = [
        'month' => $month,
        'approval_ids' => $approvalIds,
    ];
    $backQuery = [
        'month' => $month,
        'project_ids' => $projectIds,
    ];
    $detailsQuery = [
        'month' => $month,
        'project_ids' => $projectIds,
        'approval_ids' => $approvalIds,
    ];
@endphp
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'تفاصيل الاعتمادات',
        'subtitle' => 'الدفعات المختارة للشهر والمشاريع المحددة',
        'pills' => [\Carbon\Carbon::parse($month . '-01')->translatedFormat('F Y')],
    ])
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-outline-secondary" href="{{ route('payroll.batch-approvals.batches', $backQuery) }}">رجوع للدفعات</a>
        <a class="btn btn-primary" href="{{ route('payroll.batch-approvals.details', $detailsQuery) }}">تفاصيل كل الاعتمادات</a>
        @can('طباعة الاعتماد الجزئي')
            <a class="btn btn-dark" target="_blank" href="{{ route('payroll.batch-approvals.print', $printQuery) }}">طباعة الإجمالي</a>
        @endcan
    </div>
    <div class="batch-filter">
        <label>عرض المشاريع</label>
        <select id="projectFilter" class="form-select">
            <option value="all" selected>كل المشاريع</option>
            @foreach($filterProjects as $project)
                <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="batch-totals">
        <div><span>الاعتمادات</span><bdi dir="ltr" id="sumCount">{{ $approvals->count() }}</bdi></div>
        <div><span>إجمالي الدينار</span><bdi dir="ltr" id="sumLyd">{{ number_format($totalLyd, 2) }} LYD</bdi></div>
        <div><span>إجمالي الدولار</span><bdi dir="ltr" id="sumUsd">{{ number_format($totalUsd, 2) }} USD</bdi></div>
    </div>
    @foreach($approvals->groupBy('project_id') as $pid => $projectApprovals)
        @php
            $groupLyd = $projectApprovals->sum(fn ($approval) => $approval->money['lyd']);
            $groupUsd = $projectApprovals->sum(fn ($approval) => $approval->money['usd']);
        @endphp
        <section class="batch-project project-block" data-project-id="{{ $pid }}" data-count="{{ $projectApprovals->count() }}" data-lyd="{{ $groupLyd }}" data-usd="{{ $groupUsd }}">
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
                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('payroll.approval.show', $approval) }}">التفاصيل</a>
                        @if(!empty($approval->reversal['allowed']))
                            <button class="btn btn-sm btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#reverseModal{{ $approval->id }}">تراجع عن الاعتماد</button>
                        @endif
                        @can('طباعة الاعتماد الجزئي')
                            <a class="btn btn-sm btn-dark" target="_blank" href="{{ route('payroll.batch-approvals.print-one', $approval) }}">طباعة الإجمالي</a>
                        @endcan
                    </div>
                </div>
            @endforeach
        </section>
    @endforeach
    @foreach($approvals as $approval)
        @if(!empty($approval->reversal['allowed']))
        <div class="modal fade" id="reverseModal{{ $approval->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST" action="{{ route('payroll.approval.reverse', $approval) }}" style="border:0;border-radius:18px;overflow:hidden">
                    @csrf
                    <input type="hidden" name="return" value="batch-review">
                    <input type="hidden" name="month" value="{{ $month }}">
                    @foreach($projectIds as $projectId)
                        <input type="hidden" name="project_ids[]" value="{{ $projectId }}">
                    @endforeach
                    @foreach($approvalIds as $approvalId)
                        <input type="hidden" name="approval_ids[]" value="{{ $approvalId }}">
                    @endforeach
                    <div class="modal-header text-white" style="background:#b45309">
                        <h5 class="modal-title fw-bold">تأكيد التراجع عن الاعتماد</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="fw-bold mb-2">{{ $approval->project->name ?? 'مشروع' }}</div>
                        <div class="fw-bold mb-2">
                            @if(($approval->scope ?? 'full') === 'partial')
                                دفعة {{ $approval->batch_no }} — {{ $approval->employee_count }} موظف
                            @else
                                اعتماد كامل — {{ $approval->employee_count }} موظف
                            @endif
                        </div>
                        <p class="mb-2">{{ $approval->reversal['reason'] }}</p>
                        <p class="mb-0 text-danger fw-bold">التراجع يحذف هذا الاعتماد ويفك قفل موظفيه في هذا الشهر. لا يمكن التراجع عن هذا الإجراء بعد التنفيذ.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button class="btn btn-warning fw-bold" type="submit">تأكيد التراجع</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endforeach
</div>
<script>
function formatMoney(value) {
    return Number(value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function applyProjectFilter() {
    var selected = document.getElementById('projectFilter').value;
    var count = 0, lyd = 0, usd = 0;
    document.querySelectorAll('.project-block').forEach(function (block) {
        var show = selected === 'all' || String(block.getAttribute('data-project-id')) === String(selected);
        block.style.display = show ? '' : 'none';
        if (show) {
            count += Number(block.getAttribute('data-count') || 0);
            lyd += Number(block.getAttribute('data-lyd') || 0);
            usd += Number(block.getAttribute('data-usd') || 0);
        }
    });
    document.getElementById('sumCount').textContent = count;
    document.getElementById('sumLyd').textContent = formatMoney(lyd) + ' LYD';
    document.getElementById('sumUsd').textContent = formatMoney(usd) + ' USD';
}
var filter = document.getElementById('projectFilter');
if (filter) {
    filter.addEventListener('change', applyProjectFilter);
    applyProjectFilter();
}
</script>
@endsection
