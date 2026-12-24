@extends('layouts.app')
@section('title', 'اعتماد دفعة — اختيار الشهر')
@section('content')
<style>
    .month-select {
        width: 100%;
        min-height: 56px;
        border: 2px solid #0f766e;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 1.15rem;
        font-weight: 800;
        background: #f0fdfa;
        color: #134e4a;
        text-align: center;
    }
</style>
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'اختيار شهر الاعتماد الجزئي',
        'subtitle' => 'اختر الشهر ثم تابع إلى المشاريع',
    ])
    <form method="POST" action="{{ route('payroll.batch-approval.month') }}" class="mx-auto" style="max-width:520px">
        @csrf
        <label class="form-label fw-bold" for="batchMonth">شهر الاعتماد</label>
        <select class="month-select" id="batchMonth" name="month" required>
            @foreach($months as $value => $label)
                <option value="{{ $value }}" {{ (string) $value === (string) $selected ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @if(empty($months))
            <div class="alert alert-danger mt-3">لا توجد شهور للعرض. أعد تحميل الصفحة.</div>
        @endif
        <button class="btn btn-success btn-lg w-100 mt-4 fw-bold">متابعة إلى اختيار المشاريع</button>
    </form>
</div>
@endsection
