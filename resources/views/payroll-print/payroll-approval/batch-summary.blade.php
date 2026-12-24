@extends('layouts.app')
@section('title', 'إجماليات المشاريع قبل الاعتماد')
@section('content')
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'إجماليات المشاريع المحددة',
        'subtitle' => 'المبالغ هي المتبقي غير المعتمد، للعرض على الإدارة قبل التنفيذ',
        'pills' => [\Carbon\Carbon::parse($month)->translatedFormat('F Y'), count($bundles).' مشروع'],
    ])
    <div class="d-flex gap-2 mb-3 no-print">
        <a class="btn btn-outline-secondary" href="{{ route('payroll.batch-approval.projects') }}">تغيير المشاريع</a>
        <a class="btn btn-primary" href="{{ route('payroll.batch-approval.employees') }}">اختيار الموظفين</a>
        <button class="btn btn-dark" type="button" onclick="printBatchTotals()">طباعة الإجماليات</button>
    </div>
    @include('payroll-print.payroll-approval.partials.batch-project-cards', [
        'projectTotals' => collect($bundles)->mapWithKeys(fn ($bundle) => [$bundle['project']->id => $bundle['card']])->all(),
        'month' => $month,
        'reportTitle' => 'إجمالي المتبقي قبل الاعتماد',
    ])
</div>
@endsection
