@extends('layouts.app')
@section('title', 'التقارير الإدارية')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="fas fa-file-alt text-primary me-2"></i>التقارير الإدارية</h4>
            <small class="text-muted">قائمة بجميع التقارير</small>
        </div>
        <a href="{{ route('freeReports.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> تقرير جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>رقم التقرير</th>
                            <th>العنوان</th>
                            <th>المرسل إليه</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $report->report_number }}</strong></td>
                            <td>{{ $report->title }}</td>
                            <td>{{ $report->recipient ?? '-' }}</td>
                            <td>{{ $report->report_date->format('d/m/Y') }}</td>
                            <td>
                                @if($report->status == 'draft')
                                    <span class="badge bg-warning text-dark">📝 مسودة</span>
                                @elseif($report->status == 'final')
                                    <span class="badge bg-success">✅ نهائي</span>
                                @elseif($report->status == 'sent')
                                    <span class="badge bg-info">📨 مرسل</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('freeReports.show', $report->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('freeReports.print', $report->id) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a href="{{ route('freeReports.edit', $report->id) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('freeReports.destroy', $report->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('حذف التقرير؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-file-alt fa-2x d-block mb-2"></i>
                                لا توجد تقارير مسجلة
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</div>
@endsection