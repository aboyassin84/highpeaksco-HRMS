@extends('layouts.app')
@section('title', 'قائمة الاعتمادات')
@section('content')
<style>
    .approval-table th { white-space: nowrap; }
    .approval-table td { vertical-align: middle; }
    .scope-full { background: #ecfdf5; color: #065f46; }
    .scope-partial { background: #fff7ed; color: #9a3412; }
</style>
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'قائمة الاعتمادات',
        'subtitle' => 'كل الاعتمادات الكاملة والجزئية لمشاريعك',
    ])

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if($approvals->isEmpty())
        <div class="alert alert-info text-center">لا توجد اعتمادات ضمن مشاريعك.</div>
    @else
        <div class="table-responsive bg-white rounded-3 shadow-sm">
            <table class="table table-hover table-bordered text-center align-middle mb-0 approval-table">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>الشهر</th>
                        <th>المشروع</th>
                        <th>النوع</th>
                        <th>الموظفون</th>
                        <th>الصافي</th>
                        <th>تاريخ الاعتماد</th>
                        <th>بواسطة</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($approvals as $approval)
                        @php
                            $breakdown = is_array($approval->currency_breakdown) ? $approval->currency_breakdown : [];
                            $lyd = (float) ($breakdown['LYD'] ?? 0);
                            $usd = (float) ($breakdown['USD'] ?? 0);
                            $isPartial = ($approval->scope ?? 'full') === 'partial';
                        @endphp
                        <tr>
                            <td>{{ $approvals->firstItem() + $loop->index }}</td>
                            <td>{{ \Carbon\Carbon::parse($approval->month)->translatedFormat('F Y') }}</td>
                            <td class="fw-bold">{{ $approval->project->name ?? '-' }}</td>
                            <td>
                                @if($isPartial)
                                    <span class="badge scope-partial">دفعة {{ $approval->batch_no }}</span>
                                @else
                                    <span class="badge scope-full">اعتماد كامل</span>
                                @endif
                            </td>
                            <td>{{ (int) $approval->employee_count }}</td>
                            <td>
                                @if($lyd > 0)
                                    <div><bdi dir="ltr">{{ number_format($lyd, 2) }} LYD</bdi></div>
                                @endif
                                @if($usd > 0)
                                    <div><bdi dir="ltr">{{ number_format($usd, 2) }} USD</bdi></div>
                                @endif
                                @if($lyd == 0 && $usd == 0)
                                    <bdi dir="ltr">{{ number_format((float) $approval->net_salary, 2) }}</bdi>
                                @endif
                            </td>
                            <td>
                                @if($approval->approved_at)
                                    <bdi dir="ltr">{{ \Carbon\Carbon::parse($approval->approved_at)->format('Y-m-d H:i') }}</bdi>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $approval->approvedBy->name ?? '-' }}</td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('payroll.approval.show', $approval) }}">التفاصيل</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-center">
            {{ $approvals->links() }}
        </div>
    @endif
</div>
@endsection
