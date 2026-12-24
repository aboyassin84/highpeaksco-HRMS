@extends('layouts.app')

@section('title', 'طلبات بوابة الموظفين')

@section('content')
<div class="container">
    <div class="col-lg-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark mb-0">
                <h4 class="mb-0"><i class="fas fa-inbox me-2"></i>طلبات بوابة الموظفين</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="alert alert-info mb-3">
                    هذه الطلبات للاطلاع واتخاذ قرار فقط.
                    الموافقة أو الرفض <strong>لا تغيّر الحضور ولا الإجازة التشغيلية ولا الراتب</strong>.
                </div>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('portal-employee-requests.index', ['status' => 'pending']) }}"
                       class="btn btn-sm {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                        قيد المراجعة
                        <span class="badge bg-dark">{{ $pendingCount }}</span>
                    </a>
                    <a href="{{ route('portal-employee-requests.index', ['status' => 'approved']) }}"
                       class="btn btn-sm {{ $status === 'approved' ? 'btn-success' : 'btn-outline-success' }}">موافق</a>
                    <a href="{{ route('portal-employee-requests.index', ['status' => 'rejected']) }}"
                       class="btn btn-sm {{ $status === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">مرفوض</a>
                    <a href="{{ route('portal-employee-requests.index', ['status' => 'all']) }}"
                       class="btn btn-sm {{ $status === 'all' ? 'btn-secondary' : 'btn-outline-secondary' }}">الكل</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>الموظف</th>
                                <th>المشروع</th>
                                <th>النوع</th>
                                <th>من</th>
                                <th>إلى</th>
                                <th>الوقت</th>
                                <th>السبب</th>
                                <th>الحالة</th>
                                <th>القرار</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($requests as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->employee->name ?? '—' }}</td>
                                    <td>{{ $item->project->name ?? '—' }}</td>
                                    <td>
                                        {{ $item->categoryLabel() }}
                                        @if($item->leaveTypeLabel())
                                            <div class="small text-muted">{{ $item->leaveTypeLabel() }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $item->start_date?->format('Y-m-d') }}</td>
                                    <td>{{ $item->end_date?->format('Y-m-d') }}</td>
                                    <td>{{ $item->request_time ? substr($item->request_time, 0, 5) : '—' }}</td>
                                    <td class="text-start">{{ $item->reason }}</td>
                                    <td>
                                        @if($item->status === 'pending')
                                            <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                        @elseif($item->status === 'approved')
                                            <span class="badge bg-success">موافق</span>
                                        @else
                                            <span class="badge bg-danger">مرفوض</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status === 'pending')
                                            <form method="POST" action="{{ route('portal-employee-requests.decide', $item->id) }}" class="mb-1">
                                                @csrf
                                                <input type="hidden" name="decision" value="approved">
                                                <input type="text" name="decision_note" class="form-control form-control-sm mb-1" placeholder="ملاحظة (اختياري)">
                                                <button type="submit" class="btn btn-sm btn-success w-100">موافقة</button>
                                            </form>
                                            <form method="POST" action="{{ route('portal-employee-requests.decide', $item->id) }}">
                                                @csrf
                                                <input type="hidden" name="decision" value="rejected">
                                                <input type="text" name="decision_note" class="form-control form-control-sm mb-1" placeholder="سبب الرفض (اختياري)">
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">رفض</button>
                                            </form>
                                        @else
                                            <div class="small">{{ $item->decidedBy->name ?? '—' }}</div>
                                            <div class="small text-muted">{{ $item->decided_at?->format('Y-m-d H:i') }}</div>
                                            @if($item->decision_note)
                                                <div class="small mt-1">{{ $item->decision_note }}</div>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10">لا توجد طلبات في هذا التبويب.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
