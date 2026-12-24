@extends('layouts.app')
@section('title', 'تفاصيل كل الاعتمادات')
@section('content')
@include('payroll-print.payroll-approval.partials.approval-show-styles')
<style>
    .project-tabs { display: flex; flex-wrap: wrap; gap: 8px; background: #fff; border: 1px solid #dbe4ea; border-radius: 16px; padding: 12px; margin-bottom: 16px; }
    .project-tab { border: 2px solid #dbe4ea; background: #f8fafc; color: #134e4a; border-radius: 999px; padding: 8px 16px; font-weight: 800; text-decoration: none; }
    .project-tab:hover { border-color: #0f766e; color: #0f766e; }
    .project-tab.active { background: #0f766e; border-color: #0f766e; color: #fff; }
</style>
@php
    $reviewQuery = [
        'month' => $month,
        'project_ids' => $projectIds,
        'approval_ids' => $approvalIds,
    ];
    $tabQuery = $reviewQuery;
@endphp
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'تفاصيل الاعتمادات',
        'subtitle' => 'اختر مشروعاً لعرض دفعاته المختارة',
        'pills' => [\Carbon\Carbon::parse($month . '-01')->translatedFormat('F Y')],
    ])
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-outline-secondary" href="{{ route('payroll.batch-approvals.review', $reviewQuery) }}">رجوع للاعتمادات</a>
    </div>
    <div class="project-tabs no-print">
        @foreach($filterProjects as $project)
            @php $tabQuery['project'] = $project->id; @endphp
            <a class="project-tab {{ (string) $projectFilter === (string) $project->id ? 'active' : '' }}"
               href="{{ route('payroll.batch-approvals.details', $tabQuery) }}">{{ $project->name }}</a>
        @endforeach
    </div>
</div>
@forelse($blocks as $block)
    <div class="approval-block" data-project-id="{{ $block['approval']->project_id }}">
        @include('payroll-print.payroll-approval.partials.approval-show-body', [
            'approval' => $block['approval'],
            'snapshots' => $block['snapshots'],
            'project' => $block['project'],
            'approvedBy' => $block['approvedBy'],
            'availableDepartments' => $block['availableDepartments'],
            'reversal' => $block['reversal'],
            'combinedBatchDetails' => true,
            'showReversal' => $showReversal,
            'currencyFilter' => $currencyFilter,
            'departmentFilter' => $departmentFilter,
            'nationalityFilter' => $nationalityFilter,
            'currencyFilterOptions' => $currencyFilterOptions,
            'departmentFilterOptions' => $departmentFilterOptions,
            'nationalityFilterOptions' => $nationalityFilterOptions,
        ])
    </div>
@empty
    <div class="alert alert-warning text-center">لا توجد اعتمادات لهذا المشروع في الاختيار الحالي.</div>
@endforelse
<div class="modal fade" id="employeeDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">تفاصيل الموظف المحفوظة في الاعتماد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="employeeDetailsContent" style="max-height: 70vh; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-3">جاري تحميل تفاصيل الموظف...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@include('payroll-print.payroll-approval.partials.approval-show-scripts')
@endsection
