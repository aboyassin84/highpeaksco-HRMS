@extends('layouts.app')
@section('title', 'إجمالي الموظفين المختارين')
@section('content')
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => $pageTitle ?? 'إجمالي الموظفين المختارين قبل الاعتماد',
        'subtitle' => $pageSubtitle ?? 'تقرير عرض للادارة قبل الاعتماد',
        'pills' => [\Carbon\Carbon::parse($month)->translatedFormat('F Y')],
    ])
    <button class="btn btn-dark no-print mb-3" type="button" onclick="printBatchTotals()">طباعة الإجمالي</button>
    @include('payroll-print.payroll-approval.partials.batch-project-cards', [
        'projectTotals' => $projectTotals,
        'month' => $month,
        'reportTitle' => $reportTitle ?? 'تقرير عرض للادارة قبل الاعتماد',
    ])
</div>
@if(!empty($autoPrint))
<script>document.addEventListener('DOMContentLoaded', function () { if (window.printBatchTotals) printBatchTotals(); });</script>
@endif
@endsection
